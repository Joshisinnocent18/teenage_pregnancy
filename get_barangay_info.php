<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teenage_pregnancy";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection error"]));
}

$barangay_id = intval($_GET['barangay_id']);

// Fetch barangay data
$barangayQuery = $conn->query("SELECT * FROM barangays WHERE id = $barangay_id");
if (!$barangayQuery) {
    die(json_encode(["error" => "Barangay query failed: " . $conn->error]));
}

$barangay = $barangayQuery->fetch_assoc();
if (!$barangay) {
    die(json_encode(["error" => "Barangay not found"]));
}

// Fetch patient count
$patientQuery = $conn->query("
    SELECT COUNT(*) AS total_patients 
    FROM patients
    WHERE barangay_id = $barangay_id
");

if (!$patientQuery) {
    die(json_encode(["error" => "Patient query failed: " . $conn->error]));
}

$patientData = $patientQuery->fetch_assoc();

// Prepare JSON response
$response = [
    "name" => $barangay['name'],
    "population" => $barangay['population'],
    "other_info" => $barangay['other_info'],
    "total_patients" => $patientData['total_patients']
];

echo json_encode($response);
?>
