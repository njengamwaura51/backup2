<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login_page.php");
    exit();
}

include "db_connection.php";
require "fpdf/fpdf.php";

$student_id = $_SESSION['student_id'];

/* FETCH STUDENT (MUST BE FULLY CLEARED) */
$studentQ = mysqli_query($conn, "
    SELECT full_name, admission_no, kcse_year
    FROM students
    WHERE student_id='$student_id'
    AND final_status='cleared'
");

if (mysqli_num_rows($studentQ) !== 1) {
    die("Student not fully cleared.");
}

$student = mysqli_fetch_assoc($studentQ);

/* FETCH STAFF PER SECTION */
$staffQ = mysqli_query($conn, "SELECT section, full_name FROM staff");
$staffMap = [];
while ($row = mysqli_fetch_assoc($staffQ)) {
    $staffMap[$row['section']] = $row['full_name'];
}

/* SUBJECTS / DEPARTMENTS */
$subjects = [
    "Mathematics","English","Kiswahili","Chemistry","Biology","Physics",
    "Agriculture","Business Studies","Home Science","Computer Studies",
    "Geography","History","C.R.E","Library","Accounts","Boarding"
];

/* CREATE PDF */
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

/* COLORS */
$maroon = [167,0,0];
$grey   = [120,120,120];

/* HEADER BAR */
$pdf->SetFillColor($maroon[0], $maroon[1], $maroon[2]);
$pdf->Rect(0, 0, 210, 25, 'F');

$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(255,255,255);
$pdf->SetY(8);
$pdf->Cell(0,10,'AIC NYAYO GIRLS SECONDARY SCHOOL',0,1,'C');

$pdf->Ln(15);

/* TITLE */
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'STUDENT CLEARANCE FORM',0,1,'C');

$pdf->Ln(8);

/* STUDENT DETAILS */
$pdf->SetFont('Arial','',11);

$pdf->Cell(55,8,'Student Name:',0,0);
$pdf->Cell(0,8,$student['full_name'],0,1);

$pdf->Cell(55,8,'Admission Number:',0,0);
$pdf->Cell(0,8,$student['admission_no'],0,1);

$pdf->Cell(55,8,'KCSE Year:',0,0);
$pdf->Cell(0,8,$student['kcse_year'],0,1);

$pdf->Ln(10);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor($maroon[0], $maroon[1], $maroon[2]);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(70,8,'Subject / Department',1,0,'C',true);
$pdf->Cell(80,8,'Staff Name',1,0,'C',true);
$pdf->Cell(40,8,'Status',1,1,'C',true);

/* TABLE BODY */
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

foreach ($subjects as $subject) {
    $pdf->Cell(70,8,$subject,1);
    $pdf->Cell(80,8,$staffMap[$subject] ?? '—',1);
    $pdf->Cell(40,8,'CLEARED',1,1,'C');
}

$pdf->Ln(20);

/* SIGNATURE SECTION */
$pdf->Cell(90,8,'______________________________',0,0);
$pdf->Cell(20,8,'',0,0);
$pdf->Cell(80,8,'______________________________',0,1);

$pdf->Cell(90,8,'School Stamp',0,0);
$pdf->Cell(20,8,'',0,0);
$pdf->Cell(80,8,'Student Signature',0,1);

$pdf->Ln(15);

/* IMPORTANT NOTE */
$pdf->SetFont('Arial','B',11);
$pdf->SetTextColor($maroon[0], $maroon[1], $maroon[2]);
$pdf->MultiCell(0,8,
    "IMPORTANT: Print 2 copies of this form and carry when collecting your result slip or KCSE Certificate."
);

/* OUTPUT */
$pdf->Output('D','Student_Clearance_Form.pdf');
exit();
