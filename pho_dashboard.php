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

// TOTAL CASES
$sql_total = "SELECT COUNT(*) AS total FROM patients";
$result_total = $conn->query($sql_total);
$row_total = $result_total->fetch_assoc();
$total_cases = number_format($row_total['total']);

// THIS MONTH CASES
$sql_month = "
    SELECT COUNT(*) AS month_total 
    FROM patients
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
";
$result_month = $conn->query($sql_month);
$row_month = $result_month->fetch_assoc();
$this_month = number_format($row_month['month_total']);

// BARANGAY DATA FOR MAP
$sql_map = "
    SELECT b.name, b.latitude, b.longitude, COUNT(p.id) AS patient_count
    FROM barangay b
    LEFT JOIN patients p ON b.id = p.barangay_id
    GROUP BY b.id
";
$result_map = $conn->query($sql_map);

$barangay_data = [];
while ($row = $result_map->fetch_assoc()) {
    $barangay_data[] = $row;
}
$barangay_json = json_encode($barangay_data);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHO Dashboard</title>

    <link rel="stylesheet" href="pho_dashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        .map-wrapper {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        #map {
            flex: 3;
            height: 450px;
            border-radius: 8px;
        }

        .map-legend-box {
            flex: 1;
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .legend-color {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            margin-right: 10px;
        }

        .green {
            background: #198754;
        }

        .yellow {
            background: #ffc107;
        }

        .red {
            background: #dc3545;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Header -->
        <div class="top-header">
            <h1 class="dashboard-title">PHO Dashboard</h1>
            <form action="login.php" method="POST">
                <button class="logout-btn">Logout</button>
            </form>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="value"><?= $total_cases ?></div>
                <div class="label">TOTAL CASES</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $this_month ?></div>
                <div class="label">THIS MONTH</div>
            </div>
        </div>

        <!-- MAP + LEGEND -->
        <div class="card big">
            <h2>Geomapping View</h2>
            <p>Teenage Pregnancy cases per barangay</p>

            <div class="map-wrapper">
                <div id="map"></div>

                <div class="map-legend-box">
                    <h3>Legend (Cases)</h3>

                    <div class="legend-item">
                        <div class="legend-color green"></div>
                        Low (&lt; 50 cases)
                    </div>

                    <div class="legend-item">
                        <div class="legend-color yellow"></div>
                        Medium (50–99 cases)
                    </div>

                    <div class="legend-item">
                        <div class="legend-color red"></div>
                        High (≥ 100 cases)
                    </div>

                    <hr>
                    <small>
                        Threshold based on <strong>100 cases</strong> per barangay.
                    </small>
                </div>
            </div>
        </div>

        <!-- DATA MANAGEMENT & REPORTS (BOTTOM OF MAP) -->
        <div class="grid" style="margin-top:20px;">
            <div class="card">
                <h2>Data Management</h2>
                <p>Add New Data (Name, Surname, Birthday, Barangay, etc.)</p>
                <a href="pho_dashboard_add.php" class="btn">Add Data</a>
            </div>

            <div class="card">
                <h2>Reports & Analytics</h2>
                <p>View Teenage Pregnancy Cases per Barangay</p>
                <a href="pho_dashboard_view.php" class="btn">View Reports</a>
            </div>
        </div>

    </div>

    <script>
        var barangays = <?= $barangay_json ?>;

        var map = L.map('map').setView([11.5601, 124.3977], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // THRESHOLD = 100
        function getColor(count) {
            if (count >= 100) return "#dc3545";
            if (count >= 50) return "#ffc107";
            return "#198754";
        }

        barangays.forEach(brgy => {
            if (brgy.latitude && brgy.longitude) {
                L.circleMarker([brgy.latitude, brgy.longitude], {
                        radius: 6 + brgy.patient_count * 0.3,
                        color: getColor(brgy.patient_count),
                        fillColor: getColor(brgy.patient_count),
                        fillOpacity: 0.7
                    }).addTo(map)
                    .bindPopup(`<b>${brgy.name}</b><br>Cases: ${brgy.patient_count}`);
            }
        });

        L.marker([11.5601, 124.3977]).addTo(map)
            .bindPopup("Municipality Center");
    </script>

</body>

</html>

<?php $conn->close(); ?>