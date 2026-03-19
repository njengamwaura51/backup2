<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login_page.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Check if already requested */
$check = mysqli_query($conn,
    "SELECT requested FROM students WHERE student_id='$student_id'"
);

$row = mysqli_fetch_assoc($check);

if ($row['requested'] === 'yes') {

    echo "<script>
            alert('You have already requested clearance.');
            window.location.href='student_dashboard.php';
          </script>";
    exit();
}

/* Update request status */
$update = mysqli_query($conn,
    "UPDATE students SET requested='yes' WHERE student_id='$student_id'"
);

if ($update) {
    $_SESSION['requested'] = 'yes';

    echo "<script>
            alert('Clearance request submitted successfully.');
            window.location.href='student_dashboard.php';
          </script>";
    exit();
} else {
    echo "<script>
            alert('Unable to submit request. Please try again.');
            window.location.href='student_dashboard.php';
          </script>";
    exit();
}
