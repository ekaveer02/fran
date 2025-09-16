<?php
$conn = new mysqli("localhost", "root", "", "tender");
$id = $_GET['id'];
$conn->query("UPDATE franchises SET status='rejected' WHERE id=$id");
header("Location: admin.php");
?>
