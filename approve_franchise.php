<?php
$conn = new mysqli("localhost", "root", "", "tender");
$id = $_GET['id'];
$conn->query("UPDATE franchises SET status='approved' WHERE id=$id");
header("Location: admin.php");
?>
