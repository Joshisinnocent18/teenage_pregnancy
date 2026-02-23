<?php
// =====================
// CSV PROCESSING
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: application/json");

    if (!isset($_FILES['csv_file'])) {
        echo json_encode(["message" => "No file received"]);
        exit;
    }

    $file = $_FILES['csv_file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(["message" => "Upload failed"]);
        exit;
    }

    if (!str_ends_with($file['name'], ".csv")) {
        echo json_encode(["message" => "Invalid file type"]);
        exit;
    }

    $csvData = [];
    $fp = fopen($file["tmp_name"], "r");

    while (($row = fgetcsv($fp, 1000, ",")) !== false) {
        $csvData[] = $row;
    }
    fclose($fp);

    echo json_encode([
        "message" => "CSV uploaded successfully",
        "data" => $csvData
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CSV Upload</title>

<style>
body {
    font-family: Arial, sans-serif;
    padding: 40px;
    background: #f4f7fb;
}

/* Drop area styling */
#drop-area {
    width: 100%;
    max-width: 480px;
    margin: 60px auto;
    padding: 40px;
    text-align: center;
    border: 2px dashed #0d6efd;
    border-radius: 10px;
    background: #f8faff;
    transition: 0.2s;
}

#drop-area:hover {
    background: #e9f2ff;
}

#drop-area.dragover {
    background: #d8e9ff;
    border-style: solid;
}

/* Hidden input */
#fileInput {
    display: none;
}

/* Result box */
#result {
    margin-top: 30px;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,.08);
}
</style>

</head>
<body>

<h2>CSV Drag & Drop Upload</h2>

<div id="drop-area">
    <h3>📁 Drag & Drop CSV</h3>
    <p>or click to select</p>
    <input type="file" id="fileInput" accept=".csv">
</div>

<div id="result"></div>

<script>
const dropArea   = document.getElementById("drop-area");
const fileInput  = document.getElementById("fileInput");
const resultBox  = document.getElementById("result");

// click → open file explorer
dropArea.onclick = () => fileInput.click();

// highlight on dragover
dropArea.addEventListener("dragover", e => {
    e.preventDefault();
    dropArea.classList.add("dragover");
});

dropArea.addEventListener("dragleave", () => {
    dropArea.classList.remove("dragover");
});

// drop handler
dropArea.addEventListener("drop", e => {
    e.preventDefault();
    dropArea.classList.remove("dragover");
    handleFile(e.dataTransfer.files[0]);
});

// input handler
fileInput.addEventListener("change", () => {
    handleFile(fileInput.files[0]);
});

function handleFile(file) {
    if (!file.name.endsWith(".csv")) {
        alert("Only CSV files allowed.");
        return;
    }

    const formData = new FormData();
    formData.append("csv_file", file);

    fetch("", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        displayData(data);
    })
    .catch(() => {
        alert("Upload failed.");
    });
}

function displayData(data) {
    if (data.message) {
        resultBox.innerHTML = `<strong>${data.message}</strong>`;
    }

    if (!data.data) return;

    let html = "<table border='1' cellpadding='6' style='margin-top:10px;border-collapse:collapse;'>";

    data.data.forEach(row => {
        html += "<tr>";
        row.forEach(cell => {
            html += `<td>${cell}</td>`;
        });
        html += "</tr>";
    });

    html += "</table>";
    resultBox.innerHTML += html;
}
</script>

</body>
</html>
