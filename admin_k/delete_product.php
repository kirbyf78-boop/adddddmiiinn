<?php
session_start();
require 'db_connection.php'; // Fixes the "Undefined variable $conn" error

// 1. Check Admin Auth
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// 2. Validate ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Use Prepared Statement for Security
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back with success message
        header("Location: products.php?deleted=1");
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
} else {
    header("Location: products.php");
}
$conn->close();
exit();
?>