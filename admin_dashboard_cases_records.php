<?php
session_start();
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
    STEP 1: GENERATE PDF WHEN USER CLICKS "GENERATE NOW"
   ============================================================ */
if (isset($_POST['generate_csv'])) {
    $barangay_id = intval($_POST['barangay_id']);

    // Fetch barangay name
    $bq = $conn->query("SELECT name FROM barangay WHERE id = $barangay_id LIMIT 1");
    $barangay_name = ($bq->num_rows > 0) ? $bq->fetch_assoc()['name'] : "Unknown";

    // Fetch patients 
    $sql_pdf = "
        SELECT p.id, p.name, p.surname, p.birthday, p.previous_pregnancy, p.intellectual_disability, p.financial_status, p.created_at, b.name AS barangay_name
        FROM patients p
        LEFT JOIN barangay b ON p.barangay_id = b.id
        WHERE p.barangay_id = $barangay_id
        ORDER BY p.created_at DESC
    ";
    $result_pdf = $conn->query($sql_pdf);

    // Generate PDF
    $pdf = new FPDF('L','mm','A4'); // Landscape mode
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,"Barangay Report: $barangay_name",0,1,'C');
    $pdf->Ln(5);

    // Table Header (Widths adjusted for new columns)
    $pdf->SetFont('Arial','B',8); // Smaller font for many columns
    $pdf->SetFillColor(200,200,200);
    $header_widths = [8, 28, 28, 20, 10, 30, 20, 45, 45, 26]; // Total: 260mm (A4 Landscape usable area)
    
    $pdf->Cell($header_widths[0], 7, 'ID', 1, 0, 'C', true);
    $pdf->Cell($header_widths[1], 7, 'Name', 1, 0, 'C', true);
    $pdf->Cell($header_widths[2], 7, 'Surname', 1, 0, 'C', true);
    $pdf->Cell($header_widths[3], 7, 'Birthday', 1, 0, 'C', true);
    $pdf->Cell($header_widths[4], 7, 'Age', 1, 0, 'C', true);
    $pdf->Cell($header_widths[5], 7, 'Barangay', 1, 0, 'C', true);
    $pdf->Cell($header_widths[6], 7, 'Prev Preg', 1, 0, 'C', true);
    $pdf->Cell($header_widths[7], 7, 'Intellectual Disability', 1, 0, 'C', true); 
    $pdf->Cell($header_widths[8], 7, 'Financial Status', 1, 0, 'C', true); // NEW COLUMN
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
        $pdf->Cell($header_widths[5], 7, $row['barangay_name'], 1);
        $pdf->Cell($header_widths[6], 7, $row['previous_pregnancy'], 1, 0, 'C');
        $pdf->Cell($header_widths[7], 7, $row['intellectual_disability'], 1); // Display Intellectual Disability
        $pdf->Cell($header_widths[8], 7, $row['financial_status'], 1); // Display Financial Status
        $pdf->Cell($header_widths[9], 7, date('Y-m-d',strtotime($row['created_at'])), 1, 1);
    }

    $filename = "barangay_report_" . $barangay_name . "_" . date("Y-m-d") . ".pdf";
    $pdf->Output('D', $filename);
    exit;
}

/* ============================================================
    REST OF THE LOGIC
   ============================================================ */

$success = "";
$error = "";

// Check for session messages first
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// GET YEAR + QUARTER
$current_year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$current_quarter_label = isset($_GET['quarter']) ? strtoupper($_GET['quarter']) : 'Q' . ceil(date('n') / 3);
$redirect_page = "admin_dashboard_cases_records.php";

$quarter_map = [
    'Q1' => ['start' => 1, 'end' => 3],
    'Q2' => ['start' => 4, 'end' => 6],
    'Q3' => ['start' => 7, 'end' => 9],
    'Q4' => ['start' => 10, 'end' => 12]
];

if (!isset($quarter_map[$current_quarter_label])) {
    $current_quarter_label = 'Q' . ceil(date('n') / 3);
}

$start_month = $quarter_map[$current_quarter_label]['start'];
$end_month = $quarter_map[$current_quarter_label]['end'];

$start_date = "{$current_year}-" . str_pad($start_month, 2, '0', STR_PAD_LEFT) . "-01";
$end_date = "{$current_year}-" . str_pad($end_month, 2, '0', STR_PAD_LEFT) . "-" . date('t', strtotime("{$current_year}-{$end_month}-01"));


// ADD PATIENT
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $birthday = $_POST['birthday'];
    $barangay_id = intval($_POST['barangay_id']);
    // Ensure previous_pregnancy is an integer/numeric type
    $previous_pregnancy = (int)$_POST['previous_pregnancy']; 
    // New fields
    $intellectual_disability = trim($_POST['intellectual_disability']);
    $financial_status = trim($_POST['financial_status']); // Now Low/Middle/High Income

    // Calculate Age for Validation
    $calc_age = date_diff(date_create($birthday), date_create('today'))->y;

    if (empty($name) || empty($surname) || empty($birthday) || empty($barangay_id)) {
        $error = "Name, Surname, Birthday, and Barangay are required.";
    }
    else if ($calc_age < 10 || $calc_age > 19) {
        $error = "Teenage Pregnancy is for ages 10 - 19 only. (Calculated Age: $calc_age)";
    }
    else {
        // Updated SQL to include new columns
        $stmt = $conn->prepare("
            INSERT INTO patients (name, surname, birthday, barangay_id, previous_pregnancy, intellectual_disability, financial_status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        // Types: s=string, s=string, s=string (date), i=int, i=int, s=string, s=string
        $stmt->bind_param("sssiiss", $name, $surname, $birthday, $barangay_id, $previous_pregnancy, $intellectual_disability, $financial_status);

        if ($stmt->execute()) {
            $success = "Data Added Successfully";
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $birthday = $_POST['birthday'];
    $barangay_id = intval($_POST['barangay_id']);
    // Ensure previous_pregnancy is an integer/numeric type
    $previous_pregnancy = (int)$_POST['previous_pregnancy']; 
    // New fields
    $intellectual_disability = trim($_POST['intellectual_disability']);
    $financial_status = trim($_POST['financial_status']); // Now Low/Middle/High Income

    $redirect_quarter = $_POST['redirect_quarter'];
    $redirect_year = $_POST['redirect_year'];

    // Calculate Age for Validation
    $calc_age = date_diff(date_create($birthday), date_create('today'))->y;

    if (empty($name) || empty($surname) || empty($birthday) || empty($barangay_id)) {
        $_SESSION['error'] = "Name, Surname, Birthday, and Barangay are required.";
    }
    else if ($calc_age < 10 || $calc_age > 19) {
        $_SESSION['error'] = "Teenage Pregnancy age must be 10 - 19. (Calculated Age: $calc_age)";
    }
    else {
        // Updated SQL to include new columns
        $stmt = $conn->prepare("
            UPDATE patients 
            SET name=?, surname=?, birthday=?, barangay_id=?, previous_pregnancy=?, intellectual_disability=?, financial_status=?
            WHERE id=?
        ");
        // Types: s=string, s=string, s=string(date), i=int, i=int, s=string, s=string, i=int
        $stmt->bind_param("sssiissi", $name, $surname, $birthday, $barangay_id, $previous_pregnancy, $intellectual_disability, $financial_status, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Teenage Pregnancy Data Updated Successfully";
        } else {
            $_SESSION['error'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }

    header("Location: {$redirect_page}?quarter={$redirect_quarter}&year={$redirect_year}");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
    $stmt->bind_param("i", $id);

    $redirect_quarter = $_GET['quarter'] ?? $current_quarter_label;
    $redirect_year = $_GET['year'] ?? $current_year;

    if ($stmt->execute()) {
        $_SESSION['success'] = "Data Deleted Successfully";
    } else {
        $_SESSION['error'] = "Database error: " . $stmt->error;
    }

    $stmt->close();
    header("Location: {$redirect_page}?quarter={$redirect_quarter}&year={$redirect_year}");
    exit;
}

// FETCH PATIENTS (Use birthday and new columns)
$sql = "
    SELECT p.id, p.name, p.surname, p.birthday,
           b.name AS barangay, b.id AS barangay_id, p.previous_pregnancy, 
           p.intellectual_disability, p.financial_status, p.created_at
    FROM patients p
    LEFT JOIN barangay b ON p.barangay_id = b.id
    WHERE p.created_at >= '{$start_date} 00:00:00'
      AND p.created_at <= '{$end_date} 23:59:59'
    ORDER BY p.created_at DESC
";
$patients_result = $conn->query($sql);

// FETCH BARANGAYS
$barangay_sql = "SELECT id, name FROM barangay ORDER BY name ASC";
$barangay_result = $conn->query($barangay_sql);
$barangays = $barangay_result->fetch_all(MYSQLI_ASSOC);

// YEARS
$year_sql = "SELECT DISTINCT YEAR(created_at) AS yr FROM patients ORDER BY yr DESC";
$year_result = $conn->query($year_sql);
$available_years = [];
while ($row = $year_result->fetch_assoc()) {
    $available_years[] = $row['yr'];
}
if (!in_array(date('Y'), $available_years)) {
    $available_years[] = date('Y');
    rsort($available_years);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teenage Pregnancy Cases - <?= $current_quarter_label ?> <?= $current_year ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
  body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h2, h4 {
    font-weight: 600;
    color: #2c3e50;
}

/* Container spacing */
.container-fluid {
    max-width: 95%;
}

/* Buttons */
.btn {
    border-radius: 6px;
    font-size: 14px;
    padding: 6px 14px;
}

.btn-primary {
    background-color: #0d6efd;
}

.btn-success {
    background-color: #198754;
}

.btn-warning {
    color: #000;
}

.btn-danger {
    background-color: #dc3545;
}

/* Quarter Tabs */
.quarter-nav .nav-link {
    color: #495057;
    font-weight: 500;
}

.quarter-nav .nav-link.active {
    background-color: #0d6efd;
    color: #fff !important;
    border-radius: 5px 5px 0 0;
}

/* Table styling */
.table {
    background-color: #fff;
    border-radius: 6px;
    overflow: hidden;
}

.table thead th {
    font-size: 13px;
    text-align: center;
    vertical-align: middle;
}

.table tbody td {
    font-size: 13px;
    vertical-align: middle;
}

.table tbody tr:hover {
    background-color: #f1f5ff;
}

/* Action buttons */
td .btn-sm {
    margin: 2px;
    padding: 4px 8px;
    font-size: 12px;
}

/* Forms */
label {
    font-weight: 500;
    margin-top: 6px;
    font-size: 13px;
}

input.form-control,
select.form-control {
    font-size: 14px;
    border-radius: 5px;
}

/* Modals */
.modal-content {
    border-radius: 8px;
}

.modal-header {
    background-color: #0d6efd;
    color: #fff;
    border-bottom: none;
}

.modal-title {
    font-size: 16px;
    font-weight: 600;
}

.modal-footer {
    border-top: none;
}

/* SweetAlert */
.swal2-popup {
    font-size: 14px !important;
    border-radius: 10px;
}

/* Year dropdown */
#year-select {
    border-radius: 6px;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    h2 {
        font-size: 20px;
    }

    .btn {
        font-size: 13px;
    }

    .table thead {
        font-size: 12px;
    }
}

    </style>
</head>

<body>

<div class="container-fluid mt-5"> <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Teenage Pregnancy Cases - <?= $current_quarter_label ?> <?= $current_year ?></h2>
        <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add Case</button>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#generateModal">Generate Report</button>
    </div>

    <div class="mb-3 d-flex align-items-center">
        <label class="me-2 fw-bold">Select Year:</label>
        <select id="year-select" class="form-select w-auto"
            onchange="window.location.href='<?= $redirect_page ?>?quarter=<?= $current_quarter_label ?>&year=' + this.value">
            <?php foreach ($available_years as $year): ?>
                <option value="<?= $year ?>" <?= ($year == $current_year) ? 'selected' : '' ?>>
                    <?= $year ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <nav class="mb-4">
        <div class="nav nav-tabs quarter-nav">
            <?php foreach (['Q1','Q2','Q3','Q4'] as $q): ?>
                <a class="nav-link <?= ($q == $current_quarter_label) ? 'active' : '' ?>"
                   href="?quarter=<?= $q ?>&year=<?= $current_year ?>"><?= $q ?></a>
            <?php endforeach; ?>
        </div>
    </nav>

    <h4>Records for <?= $current_quarter_label ?> of <?= $current_year ?></h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Name</th><th>Surname</th>
                    <th>Birthday</th><th>Age</th> <th>Barangay</th><th>Previous Pregnancy</th>
                    <th>Intellectual Disability</th><th>Financial Status</th> <th>Date Added</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($patients_result->num_rows > 0): ?>
                <?php while ($row = $patients_result->fetch_assoc()): 
                    // Calculate age for display
                    $display_age = date_diff(date_create($row['birthday']), date_create('today'))->y;
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['surname']) ?></td>
                        <td><?= $row['birthday'] ?></td>
                        <td><?= $display_age ?></td> 
                        <td><?= htmlspecialchars($row['barangay']) ?></td>
                        <td><?= htmlspecialchars($row['previous_pregnancy']) ?></td>
                        <td><?= htmlspecialchars($row['intellectual_disability']) ?></td> 
                        <td><?= htmlspecialchars($row['financial_status']) ?></td> <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                            <a class="btn btn-danger btn-sm" href="?delete=<?= $row['id'] ?>&quarter=<?= $current_quarter_label ?>&year=<?= $current_year ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Patient #<?= $row['id'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="redirect_quarter" value="<?= $current_quarter_label ?>">
                                        <input type="hidden" name="redirect_year" value="<?= $current_year ?>">

                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>

                                        <label class="mt-2">Surname</label>
                                        <input type="text" name="surname" class="form-control" value="<?= htmlspecialchars($row['surname']) ?>" required>

                                        <label class="mt-2">Birthday</label>
                                        <input type="date" name="birthday" class="form-control" value="<?= $row['birthday'] ?>" required>

                                        <label class="mt-2">Barangay</label>
                                        <select name="barangay_id" class="form-control" required>
                                            <?php foreach ($barangays as $brgy): ?>
                                                <option value="<?= $brgy['id'] ?>" <?= ($brgy['id'] == $row['barangay_id']) ? 'selected' : '' ?>><?= $brgy['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>

                                        <label class="mt-2">Previous Pregnancy (if any)</label>
                                        <input type="number" name="previous_pregnancy" class="form-control" 
                                               value="<?= htmlspecialchars($row['previous_pregnancy']) ?>" 
                                               min="0" step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>

                                        <label class="mt-2">Intellectual Disability</label>
                                        <select name="intellectual_disability" class="form-control">
                                            <option value="">Select Status</option>
                                            <option value="Yes" <?= ($row['intellectual_disability'] == 'Yes') ? 'selected' : '' ?>>Yes</option>
                                            <option value="No" <?= ($row['intellectual_disability'] == 'No') ? 'selected' : '' ?>>No</option>
                                        </select>

                                        <label class="mt-2">Financial Status</label>
                                        <select name="financial_status" class="form-control">
                                            <option value="">Select Income Status</option>
                                            <?php 
                                            $income_statuses = ['Low Income', 'Middle Income', 'High Income'];
                                            foreach ($income_statuses as $status):
                                            ?>
                                                <option value="<?= $status ?>" <?= ($row['financial_status'] == $status) ? 'selected' : '' ?>>
                                                    <?= $status ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="update" class="btn btn-success">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" class="text-center">No patient records found for <?= $current_quarter_label ?> <?= $current_year ?>.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Add New Case</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label>Name</label>
          <input type="text" name="name" class="form-control" required>
          
          <label class="mt-2">Surname</label>
          <input type="text" name="surname" class="form-control" required>

          <label class="mt-2">Birthday</label>
          <input type="date" name="birthday" class="form-control" required>

          <label class="mt-2">Barangay</label>
          <select name="barangay_id" class="form-control" required>
            <option value="">Select Barangay</option>
            <?php foreach ($barangays as $brgy): ?>
                <option value="<?= $brgy['id'] ?>"><?= $brgy['name'] ?></option>
            <?php endforeach; ?>
          </select>
          
          <label class="mt-2">Previous Pregnancy (if any)</label>
          <input type="number" name="previous_pregnancy" class="form-control" value="0" min="0" step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
          
          <label class="mt-2">Intellectual Disability</label>
          <select name="intellectual_disability" class="form-control">
            <option value="">Select Status</option>
            <option value="Yes">Yes</option>
            <option value="No" selected>No</option>
          </select>

          <label class="mt-2">Financial Status</label>
          <select name="financial_status" class="form-control">
            <option value="">Select Income Status</option>
            <option value="Low Income">Low Income</option>
            <option value="Middle Income">Middle Income</option>
            <option value="High Income">High Income</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add" class="btn btn-primary">Add</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="generateModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Generate Barangay Report</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label>Select Barangay:</label>
          <select name="barangay_id" class="form-control" required>
            <option value="">Select Barangay</option>
            <?php foreach ($barangays as $brgy): ?>
                <option value="<?= $brgy['id'] ?>"><?= $brgy['name'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="modal-footer">
          <button type="submit" name="generate_csv" class="btn btn-success">Generate Now</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if($success): ?>
<script>
    Swal.fire('Success', '<?= $success ?>', 'success');
</script>
<?php endif; ?>
<?php if($error): ?>
<script>
    Swal.fire('Error', '<?= $error ?>', 'error');
</script>
<?php endif; ?>

</body>
</html>