<?php
// Start session (as requested, though its data may not be used here)
session_start();

// Include the FPDF library
require('fpdf.php'); 

// -------------------- DATABASE CONNECTION --------------------
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    // Stop execution and show error if connection fails
    die("Connection failed: " . $conn->connect_error);
}

/* ============================================================
    STEP 1: GENERATE PDF REPORT
    ============================================================ */
if (isset($_GET['barangay_id'])) {
    $barangay_id = intval($_GET['barangay_id']);

    // --- 1. Fetch barangay name ---
    $stmt_brgy = $conn->prepare("SELECT name FROM barangay WHERE id = ? LIMIT 1");
    $stmt_brgy->bind_param("i", $barangay_id);
    $stmt_brgy->execute();
    $result_brgy = $stmt_brgy->get_result();
    $barangay_name = ($result_brgy->num_rows > 0) ? $result_brgy->fetch_assoc()['name'] : "Unknown";
    $stmt_brgy->close();

    // --- 2. Fetch patients ---
    $sql_pdf = "
        SELECT p.id, p.name, p.surname, p.birthday, p.previous_pregnancy, p.intellectual_disability, p.financial_status, p.created_at, b.name AS barangay_name
        FROM patients p
        LEFT JOIN barangay b ON p.barangay_id = b.id
        WHERE p.barangay_id = ?
        ORDER BY p.created_at DESC
    ";
    $stmt_pdf = $conn->prepare($sql_pdf);
    $stmt_pdf->bind_param("i", $barangay_id);
    $stmt_pdf->execute();
    $result_pdf = $stmt_pdf->get_result();

    // --- 3. Generate PDF ---
    $pdf = new FPDF('L','mm','A4'); // Landscape mode
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,"Barangay Report: $barangay_name",0,1,'C');
    $pdf->Ln(5);

    // Table Header 
    $pdf->SetFont('Arial','B',8); 
    $pdf->SetFillColor(200,200,200);
    // [ID, Name, Surname, Birthday, Age, Barangay, Prev Preg, Int. Disability, Fin. Status, Date Added]
    $header_widths = [8, 28, 28, 20, 10, 30, 20, 45, 45, 26]; 
    
    $pdf->Cell($header_widths[0], 7, 'ID', 1, 0, 'C', true);
    $pdf->Cell($header_widths[1], 7, 'Name', 1, 0, 'C', true);
    $pdf->Cell($header_widths[2], 7, 'Surname', 1, 0, 'C', true);
    $pdf->Cell($header_widths[3], 7, 'Birthday', 1, 0, 'C', true);
    $pdf->Cell($header_widths[4], 7, 'Age', 1, 0, 'C', true);
    $pdf->Cell($header_widths[5], 7, 'Barangay', 1, 0, 'C', true);
    $pdf->Cell($header_widths[6], 7, 'Prev Preg', 1, 0, 'C', true);
    $pdf->Cell($header_widths[7], 7, 'Intellectual Disability', 1, 0, 'C', true); 
    $pdf->Cell($header_widths[8], 7, 'Financial Status', 1, 0, 'C', true); 
    $pdf->Cell($header_widths[9], 7, 'Date Added', 1, 1, 'C', true); // Line break

    // Table Rows
    $pdf->SetFont('Arial','',8);
    while($row = $result_pdf->fetch_assoc()){
        // Calculate Age from Birthday
        $bday = new DateTime($row['birthday']);
        $today = new DateTime();
        $diff = $today->diff($bday);
        $calculated_age = $diff->y;

        $pdf->Cell($header_widths[0], 7, $row['id'], 1);
        $pdf->Cell($header_widths[1], 7, $row['name'], 1);
        $pdf->Cell($header_widths[2], 7, $row['surname'], 1);
        $pdf->Cell($header_widths[3], 7, $row['birthday'], 1); 
        $pdf->Cell($header_widths[4], 7, $calculated_age, 1, 0, 'C'); 
        $pdf->Cell($header_widths[5], 7, $row['barangay_name'], 1);
        $pdf->Cell($header_widths[6], 7, $row['previous_pregnancy'], 1, 0, 'C');
        $pdf->Cell($header_widths[7], 7, $row['intellectual_disability'], 1); 
        $pdf->Cell($header_widths[8], 7, $row['financial_status'], 1); 
        $pdf->Cell($header_widths[9], 7, date('Y-m-d',strtotime($row['created_at'])), 1, 1);
    }

    $stmt_pdf->close();
    
    // Output the PDF for download
    $filename = "barangay_report_" . str_replace(' ', '_', $barangay_name) . "_" . date("Y-m-d") . ".pdf";
    $pdf->Output('D', $filename);
    
    exit;

} else {
    // Redirect if accessed directly without a barangay_id
    header("Location: admin_dashboard_barangays.php"); 
    exit;
}