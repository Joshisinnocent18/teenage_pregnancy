<?php
// Set a default value for $source in case it's not present
$source = isset($_GET['source']) ? $_GET['source'] : null;

// -------------------- DATABASE CONNECTION --------------------
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

try {
    // Using MySQLi for consistency with the other provided files
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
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
$records_result = $conn->query($sql);
$records = $records_result->fetch_all(MYSQLI_ASSOC);


// -------------------- FETCH BARANGAYS FOR DROPDOWN --------------------
$barangayList_result = $conn->query("SELECT id, name FROM barangay ORDER BY name ASC");
$barangayList = $barangayList_result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Teenage Pregnancy Cases</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">
        ← Back to <?= ($source === 'pho') ? 'Admin Dashboard' : 'Dashboard'; ?>
    </a>

    <h2 class="mb-4">Teenage Pregnancy Cases per Barangay</h2>

    <div class="table-responsive">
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
                <?php if (!empty($records)): ?>
                    <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']); ?></td>
                        <td><?= htmlspecialchars($row['barangay_name']); ?></td>
                        <td>
                            <span class="badge bg-primary rounded-pill">
                                <?= htmlspecialchars($row['number_of_cases']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            echo $row['last_reported'] 
                                ? date('M d, Y', strtotime($row['last_reported'])) 
                                : '<span class="text-muted">No cases yet</span>'; 
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No barangay data available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex gap-3 mt-4">
        <a href="admin_dashboard_barangays_manage.php" class="btn btn-primary">Manage/View Records</a>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#reportModal">
            Generate Report
        </button>
    </div>

</div>

<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Generate Barangay Report (PDF)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="admin_dashboard_barangays_generate.php" method="GET">

                    <label class="form-label">Select Barangay:</label>
                    <select name="barangay_id" class="form-select" required>
                        <option value="" disabled selected>--- Select Barangay ---</option>
                        <?php foreach ($barangayList as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn btn-success mt-3 w-100">
                        <i class="fas fa-file-pdf"></i> Generate PDF
                    </button>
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