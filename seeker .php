<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database credentials
$host = 'localhost';
$dbname = 'tender';
$username = 'root';
$password = ''; // Update this if your MySQL has a password

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle form POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $business = $_POST['business'] ?? '';
        $info = $_POST['info'] ?? '';

        // Validate required fields
        if (!empty($name) && !empty($email) && !empty($phone) && !empty($business)) {

            // Prepare insert query
            $sql = "INSERT INTO seekers (name, email, phone, business_type, additional_info) 
                    VALUES (:name, :email, :phone, :business, :info)";
            $stmt = $pdo->prepare($sql);

            // Bind values
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':business', $business);
            $stmt->bindParam(':info', $info);

            // Execute query
            $stmt->execute();

            echo "Signup successful!";
        } else {
            echo "Please fill in all required fields.";
        }
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
