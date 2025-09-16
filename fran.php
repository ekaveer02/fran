<?php
echo "PHP is working<br>";

// Show PHP errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$host = "localhost";
$db = "tender";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Match these with input names from HTML
        $businessName = $_POST['businessName'] ?? '';
        $ownerName = $_POST['ownerName'] ?? '';
        $email = $_POST['email'] ?? '';
        $phoneNumber = $_POST['phoneNumber'] ?? '';
        $location = $_POST['location'] ?? '';
        $businessDescription = $_POST['businessDescription'] ?? '';
        $category = $_POST['category'] ?? '';
        $investment = $_POST['investment'] ?? '';
        $googleReview = $_POST['googleReview'] ?? '';

        // Debugging POST content
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";

        // Check required fields
        if ($businessName && $ownerName && $email && $phoneNumber && $location && $businessDescription && $category && $investment) {
            $sql = "INSERT INTO franchises 
                    (business_name, owner_name, email, phone_number, location, business_description, category, investment_required, google_review_link, status)
                    VALUES 
                    (:business_name, :owner_name, :email, :phone_number, :location, :business_description, :category, :investment, :google_review_link, 'pending')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':business_name' => $businessName,
                ':owner_name' => $ownerName,
                ':email' => $email,
                ':phone_number' => $phoneNumber,
                ':location' => $location,
                ':business_description' => $businessDescription,
                ':category' => $category,
                ':investment' => $investment,
                ':google_review_link' => $googleReview
            ]);

            echo "✅ Franchise details submitted successfully!";
        } else {
            echo "⚠️ Please fill in all required fields.";
        }
    }
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
?>
