<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Settings.php';

echo "<h2>Initializing System Settings</h2>";

try {
    $settings = new Settings();
    if ($settings->initializeSettings()) {
        echo "<p style='color: green;'>✓ Settings table initialized successfully!</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to initialize settings.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure the system_settings table exists.</p>";
}

echo "<br><a href='settings.php'>Go to Settings Page</a>";
?>