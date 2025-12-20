<?php
// logout.php - Simple Redirect Version

session_start();

// Log logout activity (optional)
require_once '../config/database.php';
require_once '../classes/Database.php';

try {
    $database = new Database();
    
    if (isset($_SESSION['admin_id'])) {
        $database->query("UPDATE admins SET last_logout = NOW() WHERE id = :id");
        $database->bind(':id', $_SESSION['admin_id']);
        $database->execute();
    }
} catch (Exception $e) {
    // Ignore database errors during logout
}

// Destroy session
session_destroy();

// Clear session cookie
setcookie(session_name(), '', time() - 3600, '/');

// Redirect to login page
header('Location: login.php');
exit();
?>