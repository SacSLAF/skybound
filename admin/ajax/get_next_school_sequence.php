<?php
session_start();
require_once '../../config/database.php';
require_once '../../classes/Database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit('Method Not Allowed');
}

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit('Unauthorized');
}

// Get camp code from POST data
$camp_code = $_POST['camp_code'] ?? '';

if (empty($camp_code)) {
    echo json_encode(['success' => false, 'message' => 'Camp code is required']);
    exit();
}

// Connect to database
$database = new Database();

// Find camp ID from camp code
$database->query("SELECT id FROM camps WHERE code = :code");
$database->bind(':code', $camp_code);
$camp = $database->single();

if (!$camp) {
    echo json_encode(['success' => false, 'message' => 'Camp not found']);
    exit();
}

$camp_id = $camp['id'];

// Get all existing school codes for this camp
$database->query("SELECT code FROM schools WHERE camp_id = :camp_id");
$database->bind(':camp_id', $camp_id);
$schools = $database->resultSet();

// Find the highest sequence number
$max_sequence = 0;
foreach ($schools as $school) {
    // Extract sequence from school code (last 3 digits)
    $sequence = substr($school['code'], -3);
    if (is_numeric($sequence)) {
        $sequence = intval($sequence);
        if ($sequence > $max_sequence) {
            $max_sequence = $sequence;
        }
    }
}

// Next sequence number
$next_sequence = $max_sequence + 1;

// Ensure it's within 1-999
if ($next_sequence > 999) {
    echo json_encode(['success' => false, 'message' => 'Maximum school limit reached for this camp']);
    exit();
}

// Format as 3-digit number
$formatted_sequence = str_pad($next_sequence, 3, '0', STR_PAD_LEFT);

echo json_encode([
    'success' => true,
    'next_sequence' => $next_sequence,
    'formatted_sequence' => $formatted_sequence,
    'suggested_code' => 'SCH' . $camp_code . $formatted_sequence
]);
?>