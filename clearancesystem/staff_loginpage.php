<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Login | Online Clearance System</title>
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
            <h3 style="text-align:center;">Staff Login</h3>
        </div>

        <!-- LOGIN AREA -->
        <div class="student-info"
             style="
                max-width: 500px;
                margin: 30px auto;
                padding: 30px;
                border-radius: 6px;
             ">

            <form action="staff_login.php" method="post">

                <p>
                    <label><strong>Staff ID / Username</strong></label><br>
                    <input type="text"
                           name="staff_username"
                           placeholder="Enter Staff ID or Username"
                           required
                           style="width:100%; padding:10px; margin-top:6px;">
                </p>

                <p>
                    <label><strong>Section</strong></label><br>
                    <select name="section"
                            required
                            style="width:100%; padding:10px; margin-top:6px;">
                        <option value="">-- Select Section --</option>
                        <option>Mathematics</option>
                        <option>English</option>
                        <option>Kiswahili</option>
                        <option>Chemistry</option>
                        <option>Biology</option>
                        <option>Physics</option>
                        <option>Agriculture</option>
                        <option>Business Studies</option>
                        <option>Home Science</option>
                        <option>Computer Studies</option>
                        <option>Geography</option>
                        <option>History</option>
                        <option>C.R.E</option>
                        <option>Library</option>
                        <option>Accounts</option>
                        <option>Boarding</option>
                    </select>
                </p>

                <p>
                    <label><strong>Password</strong></label><br>
                    <input type="password"
                           name="password"
                           placeholder="Enter Password"
                           required
                           style="width:100%; padding:10px; margin-top:6px;">
                </p>

                <p style="text-align:center; margin-top:25px;">
                    <button type="submit" class="btn" style="width:60%;">
                        Login
                    </button>
                </p>

            </form>

        </div>

    </div>

</body>
</html>
