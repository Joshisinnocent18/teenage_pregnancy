<?php
session_start();

// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables for immediate alerts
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


// --- GET CURRENT YEAR AND QUARTER ---
$current_year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$current_quarter_label = isset($_GET['quarter']) ? strtoupper($_GET['quarter']) : 'Q' . ceil(date('n') / 3);
$redirect_page = "admin_dashboard_barangays_manage.php";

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


// -------------------------------------------------
// ADD PATIENT
// -------------------------------------------------
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $birthday = $_POST['birthday'];
    $barangay_id = intval($_POST['barangay_id']);
    // Ensure previous_pregnancy is an integer/numeric type
    $previous_pregnancy = (int)($_POST['previous_pregnancy'] ?? 0); 
    // New fields
    $intellectual_disability = trim($_POST['intellectual_disability'] ?? '');
    $financial_status = trim($_POST['financial_status'] ?? ''); 

    // Calculate Age for Validation
    $today = new DateTime();
    $birthDate = new DateTime($birthday);
    $age = $today->diff($birthDate)->y;

    if (empty($name) || empty($surname) || empty($birthday) || empty($barangay_id)) {
        $error = "Name, Surname, Birthday, and Barangay are required.";
    }
    else if ($age < 10 || $age > 19) {
        $error = "Teenage Pregnancy is for ages 10 - 19 only. (Calculated Age: $age)";
    }
    else {
        $stmt = $conn->prepare("
            INSERT INTO patients 
            (name, surname, birthday, barangay_id, previous_pregnancy, intellectual_disability, financial_status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        // Types: s=string, s=string, s=string (date), i=int, i=int, s=string, s=string
        $stmt->bind_param("sssiiss", $name, $surname, $birthday, $barangay_id, $previous_pregnancy, $intellectual_disability, $financial_status);

        if ($stmt->execute()) {
            $success = "Patient Data Added Successfully";
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// -------------------------------------------------
// UPDATE PATIENT
// -------------------------------------------------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $birthday = $_POST['birthday'];
    $barangay_id = intval($_POST['barangay_id']);
    $previous_pregnancy = intval($_POST['previous_pregnancy'] ?? 0);
    $intellectual_disability = trim($_POST['intellectual_disability'] ?? '');
    $financial_status = trim($_POST['financial_status'] ?? '');

    $redirect_quarter = $_POST['redirect_quarter'];
    $redirect_year = $_POST['redirect_year'];

    $today = new DateTime();
    $birthDate = new DateTime($birthday);
    $age = $today->diff($birthDate)->y;

    if (empty($name) || empty($surname) || empty($birthday) || empty($barangay_id)) {
        $_SESSION['error'] = "All fields are required for the update.";
    }
    else if ($age < 10 || $age > 19) {
        $_SESSION['error'] = "Teenage Pregnancy age must be 10 - 19. (Calculated Age: $age)";
    }
    else {
        $stmt = $conn->prepare("
            UPDATE patients 
            SET name=?, surname=?, birthday=?, barangay_id=?, previous_pregnancy=?, intellectual_disability=?, financial_status=?
            WHERE id=?
        ");
        // Types: s=string, s=string, s=string(date), i=int, i=int, s=string, s=string, i=int
        $stmt->bind_param("sssiissi", $name, $surname, $birthday, $barangay_id, $previous_pregnancy, $intellectual_disability, $financial_status, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Patient Data Updated Successfully";
        } else {
            $_SESSION['error'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }

    header("Location: {$redirect_page}?quarter={$redirect_quarter}&year={$redirect_year}");
    exit;
}

// -------------------------------------------------
// DELETE PATIENT
// -------------------------------------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
    $stmt->bind_param("i", $id);

    $redirect_quarter = $_GET['quarter'] ?? $current_quarter_label;
    $redirect_year = $_GET['year'] ?? $current_year;

    if ($stmt->execute()) {
        $_SESSION['success'] = "Patient Data Deleted Successfully";
    } else {
        $_SESSION['error'] = "Database error: " . $stmt->error;
    }
    $stmt->close();

    header("Location: {$redirect_page}?quarter={$redirect_quarter}&year={$redirect_year}");
    exit;
}

// -------------------------------------------------
// FETCH DATA
// -------------------------------------------------
$sql = "
    SELECT p.id, p.name, p.surname, p.birthday,  -- Added p.birthday here 👈
           b.name AS barangay, b.id AS barangay_id,
           p.previous_pregnancy, p.intellectual_disability, p.financial_status,
           p.created_at
    FROM patients p
    LEFT JOIN barangay b ON p.barangay_id = b.id
    WHERE p.created_at >= '{$start_date} 00:00:00'
      AND p.created_at <= '{$end_date} 23:59:59'
    ORDER BY p.created_at DESC
";
$patients_result = $conn->query($sql);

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
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cases - <?= $current_quarter_label ?> <?= $current_year ?></title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.quarter-nav .nav-link.active {
    font-weight: bold;
    color: #fff !important;
    background-color: #0d6efd;
}
</style>
</head>

<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Teenage Pregnancy Cases - <?= $current_quarter_label ?> <?= $current_year ?></h2>
        <a href="admin_dashboard_barangays.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Case</button>

    <div class="mb-3 d-flex align-items-center">
        <label class="me-2 fw-bold">Select Year:</label>
        <select id="year-select" class="form-select w-auto"
            onchange="window.location.href='<?= $redirect_page ?>?quarter=<?= $current_quarter_label ?>&year=' + this.value">
            <?php foreach($available_years as $year): ?>
                <option value="<?= $year ?>" <?= ($year == $current_year) ? 'selected' : '' ?>>
                    <?= $year ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <nav class="mb-4">
        <div class="nav nav-tabs quarter-nav">
            <?php foreach (['Q1','Q2','Q3','Q4'] as $q): ?>
                <a class="nav-link <?= ($q == $current_quarter_label) ? 'active' : 'text-primary' ?>"
                    href="?quarter=<?= $q ?>&year=<?= $current_year ?>">
                    <?= $q ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>

    <h4>Records for <?= $current_quarter_label ?> of <?= $current_year ?></h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Name</th><th>Surname</th>
                    <th>Birthday</th>  <th>Age</th><th>Barangay</th><th>Previous Pregnancies</th>
                    <th>Intellectual Disability</th><th>Financial Status</th><th>Date Added</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($patients_result->num_rows > 0): ?>
                <?php while($row = $patients_result->fetch_assoc()): 
                    // Calculate age for display
                    $age = date_diff(date_create($row['birthday']), date_create('today'))->y;
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['surname']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['birthday'])) ?></td> <td><?= $age ?></td>
                        <td><?= htmlspecialchars($row['barangay']) ?></td>
                        <td><?= $row['previous_pregnancy'] ?></td>
                        <td><?= htmlspecialchars($row['intellectual_disability']) ?></td>
                        <td><?= htmlspecialchars($row['financial_status']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>

                            <a class="btn btn-danger btn-sm"
                               href="?delete=<?= $row['id'] ?>&quarter=<?= $current_quarter_label ?>&year=<?= $current_year ?>"
                               onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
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
                                <?php foreach($barangays as $brgy): ?>
                                  <option value="<?= $brgy['id'] ?>" <?= ($brgy['id'] == $row['barangay_id']) ? 'selected' : '' ?>>
                                      <?= $brgy['name'] ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>

                              <label class="mt-2">Previous Pregnancies</label>
                              <input type="number" name="previous_pregnancy" class="form-control" min="0" step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?= $row['previous_pregnancy'] ?>">

                              <label class="mt-2">Intellectual Disability</label>
                              <select name="intellectual_disability" class="form-control">
                                <option value="">Select Status</option>
                                <option value="Yes" <?= ($row['intellectual_disability'] == 'Yes') ? 'selected' : '' ?>>Yes</option>
                                <option value="No" <?= ($row['intellectual_disability'] == 'No') ? 'selected' : '' ?>>No</option>
                              </select>

                              <label class="mt-2">Financial Status</label>
                              <select name="financial_status" class="form-control">
                                <option value="">Select Income Status</option>
                                <?php $income_statuses = ['Low Income', 'Middle Income', 'High Income']; ?>
                                <?php foreach ($income_statuses as $status): ?>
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
                    <td colspan="11" class="text-center"> No patient records found for <?= $current_quarter_label ?> <?= $current_year ?>.
                    </td>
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
            <?php foreach($barangays as $brgy): ?>
              <option value="<?= $brgy['id'] ?>"><?= $brgy['name'] ?></option>
            <?php endforeach; ?>
          </select>

          <label class="mt-2">Previous Pregnancies</label>
          <input type="number" name="previous_pregnancy" class="form-control" min="0" step="1" value="0" oninput="this.value = this.value.replace(/[^0-9]/g, '')">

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (!empty($success)): ?>
<script>
Swal.fire({
    icon: "success",
    title: "Success",
    text: "<?= $success ?>",
    timer: 3000,
    showConfirmButton: false
});
</script>
<?php endif; ?>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Error",
    text: "<?= $error ?>",
    timer: 3500
});
</script>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
<script>
Swal.fire({
    icon: "success",
    title: "Success",
    text: "<?= $_SESSION['success'] ?>",
    timer: 3000,
    showConfirmButton: false
});
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Error",
    text: "<?= $_SESSION['error'] ?>",
    timer: 3500
});
</script>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

</body>
</html>