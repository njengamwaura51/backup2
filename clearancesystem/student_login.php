<?php
session_start();
include "db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit();
}

$admission_no = mysqli_real_escape_string($conn, $_POST['admission_no'] ?? '');
$kcse_year    = mysqli_real_escape_string($conn, $_POST['kcse_year'] ?? '');
$password     = mysqli_real_escape_string($conn, $_POST['password'] ?? '');

$query = "SELECT * FROM students
          WHERE admission_no='$admission_no'
          AND kcse_year='$kcse_year'
          AND password='$password'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {

    $student = mysqli_fetch_assoc($result);

    /* Store ALL details in session */
    $_SESSION['student_id']   = $student['student_id'];
    $_SESSION['admission_no'] = $student['admission_no'];
    $_SESSION['student_name'] = $student['full_name'];
    $_SESSION['kcse_year']    = $student['kcse_year'];
    $_SESSION['requested']    = $student['requested'];
    $_SESSION['student_data'] = $student;

    echo json_encode([
        "status" => "success"
    ]);
    exit();

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid admission number, KCSE year or password"
    ]);
    exit();
}
