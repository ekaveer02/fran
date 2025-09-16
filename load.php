<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['quotationFile']) && $_FILES['quotationFile']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $fileTmp = $_FILES['quotationFile']['tmp_name'];
        $fileName = basename($_FILES['quotationFile']['name']);
        $destination = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmp, $destination)) {
            echo "File uploaded successfully!";
        } else {
            echo "Error moving file to destination.";
        }
    } else {
        echo "No file uploaded or upload error.";
    }
} else {
    echo "Invalid request.";
}
?>
