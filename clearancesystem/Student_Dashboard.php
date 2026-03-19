    <?php
    session_start();

    if (!isset($_SESSION['student_id'])) {
        header("Location: student_loginpage.php");
        exit();
    }

    include "db_connection.php";

    function isFullyCleared($conn, $student_id) {

        $query = "SELECT student_id FROM students
                  WHERE student_id='$student_id'
                  AND requested='yes'
                  AND mathematics_status='cleared'
                  AND english_status='cleared'
                  AND kiswahili_status='cleared'
                  AND chemistry_status='cleared'
                  AND biology_status='cleared'
                  AND physics_status='cleared'
                  AND agriculture_status='cleared'
                  AND business_studies_status='cleared'
                  AND home_science_status='cleared'
                  AND computer_studies_status='cleared'
                  AND geography_status='cleared'
                  AND history_status='cleared'
                  AND cre_status='cleared'
                  AND library_status='cleared'
                  AND accounts_status='cleared'
                  AND boarding_status='cleared'";

        $result = mysqli_query($conn, $query);
        return mysqli_num_rows($result) === 1;
    }

    $student_id = $_SESSION['student_id'];

    /* 🔹 FETCH STUDENT DATA */
    $studentQuery = mysqli_query($conn,
        "SELECT * FROM students WHERE student_id='$student_id'"
    );
    $student = mysqli_fetch_assoc($studentQuery);

    /* 🔹 FINAL CLEARANCE CHECK */
    if (isFullyCleared($conn, $student_id)) {
        $final_status = "Cleared";

        mysqli_query($conn,
            "UPDATE students SET final_status='cleared'
             WHERE student_id='$student_id'"
        );
    } else {
        $final_status = "Pending";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Clearance Dashboard</title>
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

        <div class="header-right">
            <a href="profile.html" class="header-btn">Profile</a>
            <a href="student_logout.php" class="header-btn logout">Logout</a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="container">

        <div class="welcome">
            <h3>STUDENTS DASHBOARD</h3>
        </div>

<div class="student-info"
     style="
        display: flex;
        align-items: center;
        justify-content: space-between;
     ">

    <!-- LEFT: STUDENT DETAILS -->
    <div style="text-align:left;">
        <p><strong>Admission No:</strong> <?php echo $student['admission_no']; ?></p>
        <p><strong>KCSE Year:</strong> <?php echo $student['kcse_year']; ?></p>
        <p>
            <strong>Final Clearance Status:</strong>
            <span class="status <?php echo ($final_status === 'Cleared') ? 'cleared' : 'pending'; ?>">
                <?php echo $final_status; ?>
            </span>
        </p>
    </div>

    <!-- CENTER: REQUEST CLEARANCE BUTTON -->
    <div style="text-align:center; flex: 1;">
        <form action="request_clearance.php" method="post">
            <button type="submit"
                    class="btn <?php echo ($student['requested'] === 'yes') ? 'btn-disabled' : ''; ?>">
                <?php
                    echo ($student['requested'] === 'yes')
                        ? 'Clearance Requested'
                        : 'Request Clearance';
                ?>
            </button>
        </form>
    </div>

    <!-- RIGHT: DOWNLOAD CERTIFICATE BUTTON -->
    <div style="text-align:right;">
        <?php if ($final_status === 'Cleared'): ?>
            <a href="generate_clearance_pdf.php"
               class="btn"
               style="text-decoration:none;">
                Download Clearance Certificate
            </a>
        <?php endif; ?>
    </div>

</div>



        <!-- CLEARANCE TABLE -->
        <table>
            <?php if ($_SESSION['requested'] === 'yes'): ?>

                <!-- CLEARANCE TABLE -->
            <?php if ($student['requested'] === 'yes'): ?>

            <table>
                <thead>
                    <tr>
                        <th>Subject / Department</th>
                        <th>Status</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>Mathematics</td>
                        <td>
                            <span class="status <?php echo $student['mathematics_status']; ?>">
                                <?php echo ucfirst($student['mathematics_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['mathematics_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>English</td>
                        <td>
                            <span class="status <?php echo $student['english_status']; ?>">
                                <?php echo ucfirst($student['english_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['english_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Kiswahili</td>
                        <td>
                            <span class="status <?php echo $student['kiswahili_status']; ?>">
                                <?php echo ucfirst($student['kiswahili_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['kiswahili_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Chemistry</td>
                        <td>
                            <span class="status <?php echo $student['chemistry_status']; ?>">
                                <?php echo ucfirst($student['chemistry_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['chemistry_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Biology</td>
                        <td>
                            <span class="status <?php echo $student['biology_status']; ?>">
                                <?php echo ucfirst($student['biology_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['biology_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Physics</td>
                        <td>
                            <span class="status <?php echo $student['physics_status']; ?>">
                                <?php echo ucfirst($student['physics_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['physics_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Agriculture</td>
                        <td>
                            <span class="status <?php echo $student['agriculture_status']; ?>">
                                <?php echo ucfirst($student['agriculture_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['agriculture_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Business Studies</td>
                        <td>
                            <span class="status <?php echo $student['business_studies_status']; ?>">
                                <?php echo ucfirst($student['business_studies_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['business_studies_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Home Science</td>
                        <td>
                            <span class="status <?php echo $student['home_science_status']; ?>">
                                <?php echo ucfirst($student['home_science_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['home_science_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Computer Studies</td>
                        <td>
                            <span class="status <?php echo $student['computer_studies_status']; ?>">
                                <?php echo ucfirst($student['computer_studies_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['computer_studies_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Geography</td>
                        <td>
                            <span class="status <?php echo $student['geography_status']; ?>">
                                <?php echo ucfirst($student['geography_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['geography_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>History</td>
                        <td>
                            <span class="status <?php echo $student['history_status']; ?>">
                                <?php echo ucfirst($student['history_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['history_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>C.R.E</td>
                        <td>
                            <span class="status <?php echo $student['cre_status']; ?>">
                                <?php echo ucfirst($student['cre_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['cre_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Library</td>
                        <td>
                            <span class="status <?php echo $student['library_status']; ?>">
                                <?php echo ucfirst($student['library_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['library_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Accounts</td>
                        <td>
                            <span class="status <?php echo $student['accounts_status']; ?>">
                                <?php echo ucfirst($student['accounts_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['accounts_remark'] ?? '-'; ?></td>
                    </tr>

                    <tr>
                        <td>Boarding</td>
                        <td>
                            <span class="status <?php echo $student['boarding_status']; ?>">
                                <?php echo ucfirst($student['boarding_status']); ?>
                            </span>
                        </td>
                        <td><?php echo $student['boarding_remark'] ?? '-'; ?></td>
                    </tr>

                </tbody>
            </table>

            <?php else: ?>

            <div class="student-info" style="text-align:center;">
                <p style="color:#a70000; font-weight:600;">
                    Clearance has not been requested yet.
                </p>
                <p>Please click <strong>Request Clearance</strong> to begin.</p>
            </div>

            <?php endif; ?>


            <?php else: ?>

                <!-- MESSAGE WHEN NOT REQUESTED -->
                <div class="student-info" style="text-align:center;">
                    <p style="color:#a70000; font-weight:600;">
                        Clearance has not been requested yet.
                    </p>
                    <p>
                        Please click <strong>Request Clearance</strong> to begin the process.
                    </p>
                </div>

            <?php endif; ?>
    </div>

</body>
</html>
