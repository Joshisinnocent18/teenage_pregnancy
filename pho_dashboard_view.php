<?php
// preserve which app opened this page (e.g. ?source=pho)
$source = isset($_GET['source']) ? $_GET['source'] : null;

// -------------------- DATABASE CONNECTION --------------------
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// -------------------- FETCH CASE COUNTS --------------------
$sql = "
    SELECT b.id,
           b.name AS barangay_name,
           COALESCE(COUNT(p.id), 0) AS number_of_cases,
           MAX(p.created_at) AS last_reported
    FROM barangay b
    LEFT JOIN patients p ON p.barangay_id = b.id
    GROUP BY b.id, b.name
    ORDER BY b.name ASC
";
$stmt = $pdo->query($sql);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch barangays for the dropdown (modal)
$barangayList = $pdo->query("SELECT id, name FROM barangay ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Barangay Teenage Pregnancy Cases</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

<?php if ($source === 'pho'): ?>
    <a href="pho_dashboard.php" class="btn btn-secondary mb-3">← Back to PHO Dashboard</a>
<?php else: ?>
    <a href="pho_dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
<?php endif; ?>

    <h2 class="mb-4">Teenage Pregnancy Cases per Barangay</h2>

    

    <!-- TABLE -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Barangay</th>
                <th>No. of Cases</th>
                <th>Last Reported</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['barangay_name']); ?></td>
                <td><?= htmlspecialchars($row['number_of_cases']); ?></td>
                <td><?= $row['last_reported'] ? htmlspecialchars($row['last_reported']) : '-' ; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Buttons Row -->
    <div class="d-flex gap-3">
        <a href="pho_dashboard_view_manage.php" class="btn btn-primary">Manage Cases</a>

        <!-- Generate Report Button -->
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#reportModal">
            Generate Report
        </button>
    </div>

</div>

<!-- ========================= -->
<!--     BOOTSTRAP MODAL       -->
<!-- ========================= -->
<div class="modal fade" id="reportModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Generate Barangay Report</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form action="pho_generate.php" method="GET">

            <label class="form-label">What Barangay would you like to generate a report for?</label>
            <select name="barangay_id" class="form-select" required>
                <?php foreach ($barangayList as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary mt-3 w-100">Generate Now</button>
        </form>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
