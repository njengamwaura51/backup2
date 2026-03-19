<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Started | AIC Nyayo Girls Clearance System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrap {
            width: 100%;
            max-width: 1040px;
            margin: 24px auto 40px;
            padding: 0 16px;
            flex: 1;
        }

        .chooser-card {
            background: #ffffff;
            border-radius: 10px;
            border-top: 6px solid var(--maroon);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 28px 24px;
        }

        .chooser-header {
            text-align: center;
            margin-bottom: 22px;
        }

        .chooser-header h1 {
            margin: 0 0 10px;
            color: var(--maroon);
            font-size: 28px;
        }

        .chooser-header p {
            margin: 0 auto;
            max-width: 620px;
            color: #444;
            line-height: 1.55;
        }

        .role-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 18px;
        }

        .role-option {
            background: #fafafa;
            border: 1px solid #e6e6e6;
            border-left: 5px solid var(--maroon);
            border-radius: 8px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .role-option h2 {
            margin: 0;
            color: var(--maroon);
            font-size: 22px;
        }

        .role-option p {
            margin: 0;
            color: #444;
            line-height: 1.5;
            font-size: 14px;
            min-height: 44px;
        }

        .role-actions {
            margin-top: auto;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .role-btn {
            display: inline-block;
            text-decoration: none;
            border-radius: 6px;
            padding: 10px 14px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.2s ease;
        }

        .role-btn-primary {
            background: var(--maroon);
            color: #fff;
            border: 1px solid var(--maroon);
        }

        .role-btn-primary:hover {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
        }

        .role-btn-secondary {
            background: #fff;
            color: var(--maroon);
            border: 1px solid var(--maroon);
        }

        .role-btn-secondary:hover {
            background: #fff5f5;
        }

        .back-link {
            margin-top: 18px;
            text-align: center;
        }

        .back-link a {
            color: var(--maroon);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .page-wrap {
                margin-top: 14px;
                padding: 0 10px;
            }

            .chooser-card {
                padding: 18px 14px;
            }

            .chooser-header h1 {
                font-size: 22px;
            }

            .chooser-header p {
                font-size: 14px;
            }

            .role-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .role-option {
                padding: 14px;
            }

            .role-option h2 {
                font-size: 18px;
            }

            .role-option p {
                min-height: 0;
                font-size: 13px;
            }

            .role-actions {
                gap: 8px;
            }

            .role-btn {
                width: 100%;
                text-align: center;
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>

<header class="top-header">
    <div class="header-left">
        <img src="logo.png" alt="School Logo" class="school-logo">
        <div>
            <div class="school-name">AIC NYAYO GIRLS SECONDARY SCHOOL</div>
            <div class="system-name">Online Student Clearance System</div>
        </div>
    </div>

    <div class="header-right">
        <a href="student_loginpage.php" class="header-btn">Student Login</a>
        <a href="staff_loginpage.php" class="header-btn">Staff Login</a>
    </div>
</header>

<main class="page-wrap">
    <section class="chooser-card">
        <div class="chooser-header">
            <h1>Choose Login Portal</h1>
            <p>
                Continue to the correct login page for your role. Students can check and complete clearance,
                while staff can review and approve requests for their department.
            </p>
        </div>

        <div class="role-grid">
            <article class="role-option">
                <h2>Student Portal</h2>
                <p>Sign in with your admission number, KCSE year, and password to access your clearance dashboard.</p>
                <div class="role-actions">
                    <a href="student_loginpage.php" class="role-btn role-btn-primary">Continue as Student</a>
                </div>
            </article>

            <article class="role-option">
                <h2>Staff Portal</h2>
                <p>Sign in with your staff details to review and manage student clearance requests in your department.</p>
                <div class="role-actions">
                    <a href="staff_loginpage.php" class="role-btn role-btn-primary">Continue as Staff</a>
                </div>
            </article>
        </div>

        <div class="back-link">
            <a href="index.php">Back to Home</a>
        </div>
    </section>
</main>

</body>
</html>
