<?php
session_start();
include "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['staff_username']);
    $section  = mysqli_real_escape_string($conn, $_POST['section']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM staff 
              WHERE staff_username='$username' 
              AND section='$section' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $staff = mysqli_fetch_assoc($result);

        // Store session data
        $_SESSION['staff_id']   = $staff['staff_id'];
        $_SESSION['staff_name'] = $staff['full_name'];
        $_SESSION['section']    = $staff['section'];

        // Redirect to dashboard
        header("Location: staff_dashboard.php");
        exit();

    } else {
        echo "<script>
                alert('Invalid login details');
                window.location.href='staff_loginpage.php';
              </script>";
    }
}
?>
