<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login | Online Clearance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <header class="top-header">
        <div class="header-left">
            <img src="logo.png" alt="School Logo" class="school-logo">
            <div>
                <div class="school-name">AIC NYAYO GIRLS SECONDARY SCHOOL</div>
                <div class="system-name">Online Student Clearance System</div>
            </div>
        </div>
            <!-- RIGHT SIDE -->
        <div class="header-right">
            <a href="index.php" class="header-btn">
                ← Back to Home
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="container">

        <div class="welcome">
            <h3 style="text-align:center;">Student Login</h3>
        </div>

        <!-- LOGIN AREA -->
        <div class="student-info"
             style="
                max-width: 500px;
                margin: 30px auto;
                padding: 30px;
                border-radius: 6px;
             ">

            <form action="student_login.php" method="post">

                <p>
                    <label><strong>Admission Number</strong></label><br>
                    <input type="text"
                           name="admission_no"
                           placeholder="Enter Admission Number"
                           required
                           style="width:100%; padding:10px; margin-top:6px;">
                </p>

                <p>
                    <label><strong>KCSE Year</strong></label><br>
                    <input type="number"
                           name="kcse_year"
                           placeholder="e.g. 2025"
                           required
                           style="width:100%; padding:10px; margin-top:6px;">
                </p>

                <p>
                    <label><strong>Password</strong></label><br>
                    <input type="password"
                           name="password"
                           placeholder="Enter Password"
                           required
                           style="width:100%; padding:10px; margin-top:6px;">
                </p>
                                <p id="loginError"
                   style="
                      color:red;
                      font-weight:bold;
                      text-align:center;
                      margin-bottom:15px;
                   ">
                </p>
                <p style="text-align:center; margin-top:25px;">
                    <button type="submit" class="btn" style="width:60%;">
                        Login
                    </button>
                </p>

            </form>

        </div>

    </div>
            <script>
            document.querySelector("form").addEventListener("submit", function(e) {
                e.preventDefault();

                const errorBox = document.getElementById("loginError");
                errorBox.textContent = "";

                const formData = new FormData(this);

                fetch("student_login.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "error") {
                        errorBox.textContent = data.message;

                        // ⏱️ Hide error after 3 seconds
                        setTimeout(() => {
                            errorBox.textContent = "";
                        }, 3000);

                    } else {
                        window.location.href = "student_dashboard.php";
                    }
                })
                .catch(() => {
                    errorBox.textContent = "Unable to process request. Try again.";

                    setTimeout(() => {
                        errorBox.textContent = "";
                    }, 3000);
                });
            });
            </script>


</body>
</html>


