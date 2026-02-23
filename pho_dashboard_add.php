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

// ---- FETCH BARANGAYS ----
$barangays = [];
$result = $conn->query("SELECT id, name FROM barangay ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangays[] = $row;
    }
}

// Prepare variables for sticky form
$name = '';
$surname = '';
$birthday = '';
$barangay_id = '';
$previous_pregnancy = 0; // The numeric value to store in DB
$intellectual_disability = 'No';
$financial_status = '';


// ---- FORM SUBMISSION ----
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    // CHANGE: Use birthday instead of age
    $birthday = $_POST['birthday']; 
    $barangay_id = intval($_POST['barangay_id']);
    // CHANGE: Get previous_pregnancy directly from form (as number)
    $previous_pregnancy = (int)$_POST['previous_pregnancy']; 
    // NEW FIELDS
    $intellectual_disability = trim($_POST['intellectual_disability']);
    $financial_status = trim($_POST['financial_status']);

    // Calculate Age for Validation (Copied logic from admin file)
    $calc_age = date_diff(date_create($birthday), date_create('today'))->y;

    // CHANGE: Validation logic updated
    if (empty($name) || empty($surname) || empty($birthday) || empty($barangay_id) || empty($intellectual_disability) || empty($financial_status)) {
        $error = "All fields (Name, Surname, Birthday, Barangay, Disability, Financial Status) are required.";
    }
    else if ($calc_age < 10 || $calc_age > 19) {
        $error = "Teenage Pregnancy is for ages 10 - 19 only. (Calculated Age: $calc_age)";
    }
    else {
        // NEW: SQL statement now includes all new and existing columns
        $stmt = $conn->prepare("
            INSERT INTO patients (name, surname, birthday, barangay_id, previous_pregnancy, intellectual_disability, financial_status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        // Types: s=string, s=string, s=string (date), i=int, i=int, s=string, s=string
        $stmt->bind_param("sssiiss", $name, $surname, $birthday, $barangay_id, $previous_pregnancy, $intellectual_disability, $financial_status);

        if ($stmt->execute()) {
            $success = "Data Added Successfully";
            // Clear variables after successful insert
            $name = $surname = $birthday = $barangay_id = $financial_status = '';
            $previous_pregnancy = 0;
            $intellectual_disability = 'No';
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Patient Data</title>
    <link rel="stylesheet" href="staff_dashboard.css">
    <style>
        /* Keep your existing styles */
        .form-container {
            width: 400px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input[type=text], input[type=date], input[type=number], select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box; /* Crucial for padding/border not affecting width */
        }
        button {
             background: #007bff; /* Primary color for button */
             color: white;
             border: none;
             cursor: pointer;
        }
        button:hover {
            background: #0056b3;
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
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

        <label>Surname:</label>
        <input type="text" name="surname" value="<?= htmlspecialchars($surname) ?>" required>

        <label>Birthday:</label>
        <input type="date" name="birthday" value="<?= htmlspecialchars($birthday) ?>" required>

        <label>Barangay:</label>
        <select name="barangay_id" required>
            <option value="">Select Barangay</option>
            <?php foreach ($barangays as $b): ?>
                <option value="<?= $b['id'] ?>" <?= ($barangay_id == $b['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Previous Pregnancy (Number of times):</label>
        <input type="number" name="previous_pregnancy" min="0" step="1" 
               value="<?= htmlspecialchars($previous_pregnancy) ?>" required 
               oninput="this.value = this.value.replace(/[^0-9]/g, '')">

        <label>Intellectual Disability:</label>
        <select name="intellectual_disability" required>
            <option value="">Select Status</option>
            <option value="Yes" <?= ($intellectual_disability == 'Yes') ? 'selected' : '' ?>>Yes</option>
            <option value="No" <?= ($intellectual_disability == 'No') ? 'selected' : '' ?>>No</option>
        </select>

        <label>Financial Status:</label>
        <select name="financial_status" required>
            <option value="">Select Income Status</option>
            <?php 
            $income_statuses = ['Low Income', 'Middle Income', 'High Income'];
            foreach ($income_statuses as $status):
            ?>
                <option value="<?= $status ?>" <?= ($financial_status == $status) ? 'selected' : '' ?>>
                    <?= $status ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit">Add Data</button>
    </form>

    <a href="pho_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<script>
    // Hide success message after 3 seconds
    const successMsg = document.getElementById('success-message');
    if(successMsg){
        setTimeout(() => {
            successMsg.style.opacity = '0';
            setTimeout(() => successMsg.style.display = 'none', 500);
        }, 3000);
    }
</script>

</body>
</html>