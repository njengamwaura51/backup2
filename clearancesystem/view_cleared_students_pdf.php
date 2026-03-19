<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    die("Unauthorized access");
}

include "db_connection.php";
require "fpdf/fpdf.php";

$section = $_SESSION['section'];

/* SECTION → COLUMN MAP */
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
    die("Invalid section");
}

$column = $sectionMap[$section];

/* FETCH CLEARED STUDENTS */
$query = mysqli_query($conn, "
    SELECT admission_no, full_name, kcse_year
    FROM students
    WHERE requested = 'yes'
    AND {$column}_status = 'cleared'
");

/* GET KCSE YEAR ONCE */
$kcseYear = '';
if (mysqli_num_rows($query) > 0) {
    $firstRow = mysqli_fetch_assoc($query);
    $kcseYear = $firstRow['kcse_year'];
    mysqli_data_seek($query, 0);
}

/* CREATE PDF */
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

/* MAROON COLOR */
$pdf->SetDrawColor(167,0,0);
$pdf->SetFillColor(167,0,0);

/* SCHOOL HEADER */
$pdf->SetFont('Arial','B',14);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,10,'AIC NYAYO GIRLS SECONDARY SCHOOL',0,1,'C',true);

$pdf->Ln(5);

/* TITLE */
$pdf->SetFont('Arial','B',13);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,8,$section . ' Department: Cleared Students',0,1,'C');

/* KCSE YEAR */
if ($kcseYear !== '') {
    $pdf->SetFont('Arial','',11);
    $pdf->Cell(0,8,'KCSE Year: ' . $kcseYear,0,1,'C');
}

$pdf->Ln(6);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(167,0,0);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(50,8,'Admission No',1,0,'C',true);
$pdf->Cell(90,8,'Student Name',1,0,'C',true);
$pdf->Cell(50,8,'KCSE Year',1,1,'C',true);

/* TABLE BODY */
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);

if (mysqli_num_rows($query) > 0) {

    while ($row = mysqli_fetch_assoc($query)) {

        $pdf->Cell(50,8,$row['admission_no'],1);
        $pdf->Cell(90,8,$row['full_name'],1);
        $pdf->Cell(50,8,$row['kcse_year'],1);
        $pdf->Ln();
    }

} else {

    $pdf->Cell(190,10,'No cleared students found.',1,1,'C');
}

/* FOOTER */
$pdf->Ln(10);
$pdf->SetFont('Arial','I',9);
$pdf->Cell(0,8,'Generated on: ' . date('d F Y'),0,1,'R');

/* OPEN IN NEW TAB */
$pdf->Output('I', 'Cleared_Students.pdf');
exit();
