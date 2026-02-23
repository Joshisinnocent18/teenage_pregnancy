<?php
// Make sure to include the FPDF library
require('fpdf.php'); 

// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ============================================================
    STEP 1: GENERATE PDF LOGIC
    ============================================================ */
// Check if barangay_id is passed via GET (from the modal form)
if (isset($_GET['barangay_id'])) {
    $barangay_id = intval($_GET['barangay_id']);

    // Fetch barangay name
    $bq = $conn->query("SELECT name FROM barangay WHERE id = $barangay_id LIMIT 1");
    $barangay_name = ($bq->num_rows > 0) ? $bq->fetch_assoc()['name'] : "Unknown";

    // Prepare SQL query to fetch patients for the selected barangay.
    // NOTE: This query fetches ALL records for the barangay, not just for a specific quarter.
    // If you need to filter by quarter/year, you'll need to pass those via GET as well.
    $sql_pdf = "
        SELECT p.id, p.name, p.surname, p.birthday, p.previous_pregnancy, p.intellectual_disability, p.financial_status, p.created_at, b.name AS barangay_name
        FROM patients p
        LEFT JOIN barangay b ON p.barangay_id = b.id
        WHERE p.barangay_id = ?
        ORDER BY p.created_at DESC
    ";

    // Use prepared statements for security
    $stmt = $conn->prepare($sql_pdf);
    $stmt->bind_param("i", $barangay_id);
    $stmt->execute();
    $result_pdf = $stmt->get_result();

    // Generate PDF
    $pdf = new FPDF('L','mm','A4'); // Landscape mode
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,"Barangay Report: $barangay_name (All Records)",0,1,'C');
    $pdf->Ln(5);

    // Table Header (Widths adjusted for new columns)
    $pdf->SetFont('Arial','B',8); // Smaller font for many columns
    $pdf->SetFillColor(200,200,200);
    // Adjusted widths: ID(8), Name(28), Surname(28), Birthday(20), Age(10), Barangay(30), Prev Preg(20), Intellectual Disability(45), Financial Status(45), Date Added(26). Total: 260mm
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
        $pdf->Cell($header_widths[3], 7, $row['birthday'], 1); // Display Birthday
        $pdf->Cell($header_widths[4], 7, $calculated_age, 1, 0, 'C'); // Display Calculated Age
        // Note: $row['barangay_name'] is already set in the SQL
        $pdf->Cell($header_widths[5], 7, $row['barangay_name'], 1); 
        $pdf->Cell($header_widths[6], 7, $row['previous_pregnancy'], 1, 0, 'C');
        // Multicell for long text like 'Intellectual Disability' is complex, FPDF Cell is used for simplicity.
        $pdf->Cell($header_widths[7], 7, $row['intellectual_disability'], 1); 
        $pdf->Cell($header_widths[8], 7, $row['financial_status'], 1); 
        $pdf->Cell($header_widths[9], 7, date('Y-m-d',strtotime($row['created_at'])), 1, 1);
    }
    
    $stmt->close();
    $conn->close();

    $filename = "barangay_report_" . str_replace(" ", "_", $barangay_name) . "_" . date("Y-m-d") . ".pdf";
    $pdf->Output('D', $filename);
    exit;
} else {
    // Handle case where barangay_id is not provided
    header("Location: lgu_dashboard_reports_analytics.php");
    exit;
}
?>