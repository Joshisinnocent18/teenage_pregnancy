<?php
// ---- DATABASE CONNECTION ----
$host = "localhost";
$user = "root";
$pass = "";
$db = "teenage_pregnancy";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$success = "";
$error = "";

// ---- FORM SUBMISSION ----
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $age = intval($_POST['age']);
    $barangay_id = intval($_POST['barangay_id']);

    if (!empty($name) && !empty($surname) && !empty($age) && !empty($barangay_id)) {

        // Validate age for teenage pregnancy (10-19)
        if ($age < 10 || $age > 19) {
            $error = "Teenage Pregnancy is ages between 10 - 19 only";
        } else {
            $stmt = $conn->prepare("INSERT INTO patients (name, surname, age, barangay_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssii", $name, $surname, $age, $barangay_id);

            if ($stmt->execute()) {
                $success = "Data Successfully Added";
            } else {
                $error = "Error inserting data: " . $stmt->error;
            }

            $stmt->close();
        }

    } else {
        $error = "All fields are required.";
    }
}

// ---- FETCH BARANGAYS ----
$barangays = [];
$result = $conn->query("SELECT id, name FROM barangay ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangays[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Patient Data</title>
    <link rel="stylesheet" href="staff_dashboard.css">
    <style>
        .form-container {
            width: 400px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .message {
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            text-align: center;
            transition: opacity 0.5s;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .back-btn {
            background: #444;
            color: #fff;
            text-decoration: none;
            padding: 10px 16px;
            display: inline-block;
            margin-top: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add Patient Data</h2>

    <?php if ($success): ?>
        <div class="message success" id="success-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>

        <label>Surname:</label>
        <input type="text" name="surname" value="<?= isset($surname) ? htmlspecialchars($surname) : '' ?>" required>

        <label>Age:</label>
        <input type="number" name="age" min="10" max="19" value="<?= isset($age) ? htmlspecialchars($age) : '' ?>" required>

        <label>Barangay:</label>
        <select name="barangay_id" required>
            <option value="">Select Barangay</option>
            <?php foreach ($barangays as $b): ?>
                <option value="<?= $b['id'] ?>" <?= (isset($barangay_id) && $barangay_id == $b['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Add Data</button>
    </form>

    <a href="staff_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<script>
    // Hide success message after 3 seconds
    window.addEventListener('DOMContentLoaded', () => {
        const successMsg = document.getElementById('success-message');
        if(successMsg){
            setTimeout(() => {
                successMsg.style.opacity = '0';
                setTimeout(() => successMsg.style.display = 'none', 500); // wait for fade out
            }, 3000); // 3 seconds
        }
    });
</script>

</body>
</html>
