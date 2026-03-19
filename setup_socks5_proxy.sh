#!/usr/bin/env bash
###############################################################################
# Dante SOCKS5 Proxy Server — Full Automated Setup
# Target OS : Ubuntu 22.04 / 24.04
# Author    : Senior DevOps Engineer
# Run as    : sudo bash setup_socks5_proxy.sh
###############################################################################
set -euo pipefail

# ── Colour helpers ──────────────────────────────────────────────────────────
GREEN='\033[0;32m'; RED='\033[0;31m'; YELLOW='\033[1;33m'; NC='\033[0m'
info()  { echo -e "${GREEN}[INFO]${NC}  $*"; }
warn()  { echo -e "${YELLOW}[WARN]${NC}  $*"; }
err()   { echo -e "${RED}[ERROR]${NC} $*"; exit 1; }

# ── Pre-flight checks ──────────────────────────────────────────────────────
[[ $EUID -eq 0 ]] || err "This script must be run as root (use sudo)."

# ── Configurable variables ──────────────────────────────────────────────────
PROXY_PORT=1080
PROXY_USER="proxyuser"
PROXY_PASS="$(openssl rand -base64 16)"   # random 16-char password
LOG_FILE="/var/log/danted.log"

# ── 1. System update & essential packages ───────────────────────────────────
info "Updating system packages …"
export DEBIAN_FRONTEND=noninteractive
apt-get update -qq
apt-get upgrade -y -qq

info "Installing required packages …"
apt-get install -y -qq \
    dante-server \
    ufw \
    curl \
    openssl \
    net-tools \
    htop \
    iotop \
    sysstat \
    jq

# ── 2. Kernel tuning for high-concurrency networking ───────────────────────
info "Tuning kernel parameters …"
cat > /etc/sysctl.d/99-socks5-tuning.conf <<'SYSCTL'
# ── File descriptors & sockets ──
fs.file-max                        = 2097152
fs.nr_open                         = 2097152

# ── Ephemeral port range ──
net.ipv4.ip_local_port_range       = 1024 65535

# ── TCP keepalive (detect dead peers faster) ──
net.ipv4.tcp_keepalive_time        = 300
net.ipv4.tcp_keepalive_intvl       = 15
net.ipv4.tcp_keepalive_probes      = 5

# ── TCP buffers ──
net.core.rmem_max                  = 16777216
net.core.wmem_max                  = 16777216
net.ipv4.tcp_rmem                  = 4096 87380 16777216
net.ipv4.tcp_wmem                  = 4096 65536 16777216

# ── Connection backlog ──
net.core.somaxconn                 = 65535
net.core.netdev_max_backlog        = 65535
net.ipv4.tcp_max_syn_backlog       = 65535

# ── TIME-WAIT reuse ──
net.ipv4.tcp_tw_reuse              = 1
net.ipv4.tcp_fin_timeout           = 15

# ── Conntrack (if module loaded) ──
# net.netfilter.nf_conntrack_max   = 1048576
SYSCTL
sysctl --system -q

# ── Raise file-descriptor limits for danted ─────────────────────────────────
info "Setting file-descriptor limits …"
cat > /etc/security/limits.d/99-socks5.conf <<'LIMITS'
*    soft    nofile    1048576
*    hard    nofile    1048576
root soft    nofile    1048576
root hard    nofile    1048576
LIMITS

# Also patch the systemd unit so danted itself gets the limit
mkdir -p /etc/systemd/system/danted.service.d
cat > /etc/systemd/system/danted.service.d/override.conf <<'UNIT'
[Service]
LimitNOFILE=1048576
Restart=on-failure
RestartSec=5
UNIT

# ── 3. Detect primary network interface ────────────────────────────────────
PRIMARY_IF=$(ip -o route get 8.8.8.8 | awk '{print $5; exit}')
[[ -n "$PRIMARY_IF" ]] || err "Could not detect the primary network interface."
info "Primary network interface detected: ${PRIMARY_IF}"

# ── 4. Create dedicated proxy user (no shell) ──────────────────────────────
info "Creating proxy user '${PROXY_USER}' …"
if id "${PROXY_USER}" &>/dev/null; then
    warn "User '${PROXY_USER}' already exists — resetting password."
else
    useradd -r -s /usr/sbin/nologin -M "${PROXY_USER}"
fi
echo "${PROXY_USER}:${PROXY_PASS}" | chpasswd

# ── 5. Prepare log file ────────────────────────────────────────────────────
touch "${LOG_FILE}"
chown nobody:nogroup "${LOG_FILE}"
chmod 640 "${LOG_FILE}"

# ── Set up log rotation ────────────────────────────────────────────────────
cat > /etc/logrotate.d/danted <<LOGROTATE
${LOG_FILE} {
    daily
    rotate 14
    compress
    delaycompress
    missingok
    notifempty
    postrotate
        systemctl reload danted > /dev/null 2>&1 || true
    endscript
}
LOGROTATE

# ── 6. Configure Dante (/etc/danted.conf) ──────────────────────────────────
info "Writing Dante configuration …"
cat > /etc/danted.conf <<DANTED
# ── Logging ──
logoutput: ${LOG_FILE}
errorlog: ${LOG_FILE}

# ── Server addresses ──
internal: ${PRIMARY_IF} port = ${PROXY_PORT}
external: ${PRIMARY_IF}

# ── Authentication ──
socksmethod: username
clientmethod: none

# ── User privileges (run workers as unprivileged) ──
user.privileged: root
user.notprivileged: nobody

# ── Client access rules ──
# Allow connections from anywhere (authentication required below)
client pass {
    from: 0.0.0.0/0 to: 0.0.0.0/0
    log: error connect
}

# ── SOCKS rules ──
# Allow authenticated users to reach any destination
socks pass {
    from: 0.0.0.0/0 to: 0.0.0.0/0
    command: bind connect udpassociate
    log: error connect
    socksmethod: username
}

# ── Default deny ──
socks block {
    from: 0.0.0.0/0 to: 0.0.0.0/0
    log: connect error
}
DANTED

# ── 7. Firewall (UFW) ──────────────────────────────────────────────────────
info "Configuring UFW firewall …"
ufw --force reset        >/dev/null 2>&1
ufw default deny incoming >/dev/null 2>&1
ufw default allow outgoing >/dev/null 2>&1
ufw allow 22/tcp          >/dev/null 2>&1   # SSH
ufw allow ${PROXY_PORT}/tcp >/dev/null 2>&1 # SOCKS5
ufw --force enable        >/dev/null 2>&1
info "UFW active — allowed ports: 22 (SSH), ${PROXY_PORT} (SOCKS5)."

# ── 8. Enable & start Dante ────────────────────────────────────────────────
info "Starting Dante SOCKS5 proxy …"
systemctl daemon-reload
systemctl enable danted --now
sleep 2

if systemctl is-active --quiet danted; then
    info "danted is running ✓"
else
    err "danted failed to start. Check: journalctl -u danted -e"
fi

# ── 9. Summary ──────────────────────────────────────────────────────────────
SERVER_IP=$(ip -4 addr show "${PRIMARY_IF}" | grep -oP '(?<=inet\s)\d+(\.\d+){3}' | head -1)

echo ""
echo "╔══════════════════════════════════════════════════════════════╗"
echo "║           SOCKS5 PROXY SERVER — SETUP COMPLETE              ║"
echo "╠══════════════════════════════════════════════════════════════╣"
printf "║  Interface  : %-44s║\n" "${PRIMARY_IF}"
printf "║  Server IP  : %-44s║\n" "${SERVER_IP}"
printf "║  Port       : %-44s║\n" "${PROXY_PORT}"
printf "║  Username   : %-44s║\n" "${PROXY_USER}"
printf "║  Password   : %-44s║\n" "${PROXY_PASS}"
printf "║  Log file   : %-44s║\n" "${LOG_FILE}"
echo "╠══════════════════════════════════════════════════════════════╣"
echo "║  Test from a REMOTE machine:                                ║"
echo "║                                                             ║"
echo "║  curl -x socks5h://${PROXY_USER}:<PASS>@${SERVER_IP}:${PROXY_PORT} \\  ║"
echo "║       https://ifconfig.me                                   ║"
echo "║                                                             ║"
echo "║  (replace <PASS> with the password shown above)             ║"
echo "╠══════════════════════════════════════════════════════════════╣"
echo "║  Add more users:                                            ║"
echo "║    sudo useradd -r -s /usr/sbin/nologin -M newuser          ║"
echo "║    sudo passwd newuser                                      ║"
echo "╚══════════════════════════════════════════════════════════════╝"
echo ""

# ── Save credentials to a root-only file ───────────────────────────────────
CRED_FILE="/root/.socks5_credentials"
cat > "${CRED_FILE}" <<CREDS
# SOCKS5 Proxy Credentials — $(date -Iseconds)
PROXY_HOST=${SERVER_IP}
PROXY_PORT=${PROXY_PORT}
PROXY_USER=${PROXY_USER}
PROXY_PASS=${PROXY_PASS}

# Quick test:
# curl -x socks5h://${PROXY_USER}:${PROXY_PASS}@${SERVER_IP}:${PROXY_PORT} https://ifconfig.me
CREDS
chmod 600 "${CRED_FILE}"
info "Credentials saved to ${CRED_FILE} (root-only)."

echo ""
info "Done. Your SOCKS5 proxy is live on ${SERVER_IP}:${PROXY_PORT}"
