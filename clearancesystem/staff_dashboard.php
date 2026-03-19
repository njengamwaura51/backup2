<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: staff_login_page.php");
    exit();
}

include "db_connection.php";

$section = $_SESSION['section'];

$sectionMap = [
    "Mathematics" => "mathematics",
    "English" => "english",
    "Kiswahili" => "kiswahili",
    "Chemistry" => "chemistry",
    "Biology" => "biology",
    "Physics" => "physics",
    "Agriculture" => "agriculture",
    "Business Studies" => "business_studies",
    "Home Science" => "home_science",
    "Computer Studies" => "computer_studies",
    "Geography" => "geography",
    "History" => "history",
    "C.R.E" => "cre",
    "Library" => "library",
    "Accounts" => "accounts",
    "Boarding" => "boarding"
];

if (!isset($sectionMap[$section])) {
    die("Unauthorized section");
}

$column = $sectionMap[$section];

            $studentsQuery = mysqli_query($conn, "
                SELECT student_id, admission_no, full_name, {$column}_status, {$column}_remark
                FROM students
                WHERE requested = 'yes'
                AND {$column}_status = 'pending'
            ");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Clearance Dashboard</title>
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
            <a href="staff_logout.php" class="header-btn logout">Logout</a>
        </div>
    </header>

        <?php if (isset($_GET['msg']) && isset($_GET['name'])): ?>
            <div id="popupMsg"
                 style="
                    width: 100%;
                    text-align: center;
                    padding: 12px;
                    font-weight: bold;
                    color: #ffffff;
                    background-color: <?php
                        echo ($_GET['msg'] === 'rejected') ? '#b71c1c' : '#2e7d32';
                    ?>;
                 ">
                <?php
                    $studentName = htmlspecialchars($_GET['name']);

                    if ($_GET['msg'] === 'rejected') {
                        echo $studentName . " has been rejected.";
                    } else {
                        echo $studentName . " has been cleared successfully.";
                    }
                ?>
            </div>
        <?php endif; ?>



    <!-- MAIN CONTENT -->
    <div class="container">

        <div class="welcome">
            <h3>Staff Dashboard</h3>
        </div>

        <!-- STAFF INFO -->
        <div class="student-info">
            <p>Welcome <strong><?php echo htmlspecialchars($_SESSION['staff_name']); ?></strong></p>
            <p>Section:<strong><?php echo htmlspecialchars($_SESSION['section']); ?></strong></p>
        </div>
        <div style="text-align:right; margin-bottom:20px;">
        <a href="view_cleared_students_pdf.php"
           target="_blank"
           class="btn"
           style="text-decoration:none;">
            View Cleared Students
        </a>

        </div>


        <!-- =========================
             PENDING STUDENTS
        ========================== -->
            <h3 style="color:#a70000; text-align:center;">
                <?php echo $section; ?> Clearance – Pending Students
            </h3>

            <table>
                <thead>
                    <tr>
                        <th>Admission No</th>
                        <th>Student Name</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($studentsQuery) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($studentsQuery)): ?>
                        <tr>

                            <td><?php echo $row['admission_no']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>

                            <!-- ✅ FORM STARTS HERE -->
                            <td colspan="2">
                                <form action="process_clearance.php" method="post">

                                    <input type="hidden" name="student_id"
                                           value="<?php echo $row['student_id']; ?>">

                                    <textarea name="remark"
                                              placeholder="Optional remark"
                                              style="width:50%; padding:8px;"></textarea>

                                    

                                    <button class="btn" name="action" value="cleared">
                                        Clear
                                    </button>

                                    <button class="btn" name="action" value="rejected">
                                        Reject
                                    </button>

                                </form>
                            </td>
                            <!-- ✅ FORM ENDS HERE -->

                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No pending clearance requests for this section.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>


        

    </div>

</body>
        <script>
        const popup = document.getElementById("popupMsg");
        if (popup) {
            setTimeout(() => {
                popup.style.display = "none";
            }, 3000);
        }
        </script>

</html>
