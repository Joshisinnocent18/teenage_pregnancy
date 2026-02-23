<?php
include "db.php";

$name      = $_POST['name'];
$age       = $_POST['age'];
$barangay  = $_POST['barangay'];
$lat       = $_POST['latitude'];
$lon       = $_POST['longitude'];

$sql = "INSERT INTO patients (name, age, barangay, latitude, longitude)
        VALUES ('$name', '$age', '$barangay', '$lat', '$lon')";

if ($conn->query($sql)) {
    header("Location: index.php?success=1");
} else {
    echo "Error: " . $conn->error;
}
?>
