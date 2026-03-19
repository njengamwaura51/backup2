<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['staff_id'])) {
    header("Location: staff_loginpage.php");
    exit();
}

$section    = $_SESSION['section'];
$student_id = $_POST['student_id'];
$action     = $_POST['action'];   // cleared or rejected
$remark     = mysqli_real_escape_string($conn, $_POST['remark'] ?? '');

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

$column = $sectionMap[$section];

/* Update ONLY this subject */
mysqli_query($conn, "
    UPDATE students SET
        {$column}_status = '$action',
        {$column}_remark = '$remark'
    WHERE student_id='$student_id'
");

// Fetch student name for message
$nameQuery = mysqli_query($conn,
    "SELECT full_name FROM students WHERE student_id='$student_id'"
);
$studentRow = mysqli_fetch_assoc($nameQuery);
$student_name = urlencode($studentRow['full_name']);


/* Redirect back */
if ($action === 'cleared') {
    header("Location: staff_dashboard.php?msg=cleared&name=$student_name");
} else {
    header("Location: staff_dashboard.php?msg=rejected&name=$student_name");
}
exit();