<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$dbname = "tender";
$username = "root";
$password = "";

// DB connection
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'] ?? '';
    $categoryID = $_POST['categoryID'] ?? '';

    if (empty($category) || empty($categoryID) || !isset($_FILES['quotation'])) {
        echo "Please fill all fields and upload a file.";
        exit;
    }

    $file = $_FILES['quotation'];
    $fileName = basename($file["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileType !== "pdf") {
        echo "Only PDF files are allowed.";
        exit;
    }

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9_.]/", "", $fileName);
    $filePath = $uploadDir . $newFileName;

    if (move_uploaded_file($file["tmp_name"], $filePath)) {
        $stmt = $conn->prepare("INSERT INTO quotations (category, category_id, file_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $category, $categoryID, $filePath);

        if ($stmt->execute()) {
            echo "Quotation uploaded successfully!";
        } else {
            echo "Database error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Failed to upload file.";
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>
