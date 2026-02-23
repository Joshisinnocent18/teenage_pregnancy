<?php
// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "teenage_pregnancy";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ===============================
   ALLOWED YEARS: 2025 & 2026 ONLY
================================ */
$allowedYears = [2025, 2026];

$year = (isset($_GET['year']) && in_array((int)$_GET['year'], $allowedYears))
    ? (int)$_GET['year']
    : 2025;

// Determine quarter (1-4)
$quarter = isset($_GET['quarter']) && in_array($_GET['quarter'], [1,2,3,4])
    ? (int)$_GET['quarter']
    : 1;

// Map quarter to start and end months
$quarterMonths = [
    1 => [1, 3],
    2 => [4, 6],
    3 => [7, 9],
    4 => [10, 12]
];

$startMonth = $quarterMonths[$quarter][0];
$endMonth   = $quarterMonths[$quarter][1];

// SQL query
$sql = "
    SELECT b.name AS barangay_name, COUNT(p.id) AS total_patients
    FROM patients p
    INNER JOIN barangay b ON p.barangay_id = b.id
    WHERE MONTH(p.created_at) BETWEEN $startMonth AND $endMonth
      AND YEAR(p.created_at) = $year
    GROUP BY p.barangay_id
    ORDER BY b.name ASC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quarterly Report - LGU Dashboard</title>
    <link rel="stylesheet" href="lgu_dashboard_reports_analytics.css">
</head>
<body>

<div class="container">

    <!-- Header -->
    <div class="top-header">
        <h1 class="dashboard-title">Quarterly Report</h1>
        <a href="lgu_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>

    <!-- YEAR SELECTION -->
    <div style="margin-bottom:15px;">
        <strong>Select Year:</strong>
        <?php foreach ($allowedYears as $y): ?>
            <a href="?year=<?= $y ?>&quarter=<?= $quarter ?>"
               style="
                    margin-right:10px;
                    padding:6px 12px;
                    border-radius:5px;
                    text-decoration:none;
                    background:<?= $year == $y ? '#0d6efd' : '#e0e0e0' ?>;
                    color:<?= $year == $y ? '#fff' : '#000' ?>;
               ">
                <?= $y ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- QUARTER SELECTION -->
    <div class="quarter-selection" style="display:flex; align-items:center; gap:15px;">
        <?php for ($q=1; $q<=4; $q++): ?>
            <a href="?year=<?= $year ?>&quarter=<?= $q ?>"
               class="<?= $quarter==$q?'active':'' ?>">
               Quarter <?= $q ?>
            </a>
        <?php endfor; ?>

        <button id="openModalBtn" style="
            padding:8px 14px;
            background:#4CAF50;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;">
            Generate Report
        </button>
    </div>

    <!-- FILTER INFO -->
    <div class="filter-info">
        <p>Year: <?= $year ?> | Quarter: <?= $quarter ?></p>
    </div>

    <!-- TABLE -->
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Barangay</th>
                    <th>Total Cases</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['barangay_name']) ?></td>
                            <td><?= htmlspecialchars($row['total_patients']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">No data available for this quarter</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL -->
<div id="reportModal" style="
    display:none;
    position:fixed;
    z-index:1000;
    left:0; top:0; width:100%; height:100%;
    background:rgba(0,0,0,0.5);
">
    <div style="
        background:#fff;
        padding:20px;
        width:400px;
        margin:10% auto;
        border-radius:8px;
    ">
        <h2>Select Barangay</h2>

        <form action="lgu_generate.php" method="GET">
            <label>What Barangay would you like to generate a report?</label>

            <select name="barangay_id" required style="width:100%; padding:8px; margin-top:8px;">
                <?php
                $bResult = $conn->query("SELECT id, name FROM barangay ORDER BY name ASC");
                while ($b = $bResult->fetch_assoc()):
                ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                <?php endwhile; ?>
            </select>

            <br><br>
            <button type="submit" style="
                padding:10px 15px;
                background:#2196F3;
                color:white;
                border:none;
                border-radius:5px;
                cursor:pointer;
                width:100%;
            ">Generate Now</button>
        </form>

        <br>
        <button id="closeModalBtn" style="
            background:#f44336;
            color:white;
            border:none;
            padding:8px 12px;
            border-radius:5px;
            width:100%;
            cursor:pointer;
        ">Cancel</button>
    </div>
</div>

<script>
document.getElementById("openModalBtn").onclick = () => {
    document.getElementById("reportModal").style.display = "block";
};
document.getElementById("closeModalBtn").onclick = () => {
    document.getElementById("reportModal").style.display = "none";
};
window.onclick = function(e){
    if (e.target === document.getElementById("reportModal")) {
        document.getElementById("reportModal").style.display = "none";
    }
};
</script>

</body>
</html>

<?php $conn->close(); ?>
