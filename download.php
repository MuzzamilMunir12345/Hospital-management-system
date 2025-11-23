<?php
require('fpdf/fpdf.php'); 

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "appointment";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM patient WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    die("Invalid Appointment ID");
}

// PDF generation
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Title
$pdf->Cell(0,10,'Appointment Receipt',0,1,'C');
$pdf->Ln(10);

// Data
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,'Name:',0,0); 
$pdf->Cell(0,10,$appointment['name'],0,1);

$pdf->Cell(50,10,'Email:',0,0);
$pdf->Cell(0,10,$appointment['email'],0,1);

$pdf->Cell(50,10,'Phone:',0,0);
$pdf->Cell(0,10,$appointment['phone'],0,1);

$pdf->Cell(50,10,'Address:',0,0);
$pdf->Cell(0,10,$appointment['address'],0,1);

$pdf->Cell(50,10,'Department:',0,0);
$pdf->Cell(0,10,ucfirst($appointment['department']),0,1);

$pdf->Cell(50,10,'Doctor:',0,0);

