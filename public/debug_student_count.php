<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/School.php';
require_once '../classes/Student.php';

$database = new Database();
$school = new School($database);
$student = new Student($database);

echo "<h2>Debug Student Count Issue</h2>";

// Check total students
$database->query("SELECT COUNT(*) as total_students FROM students");
$total_students = $database->single()['total_students'];
echo "Total Students in database: " . $total_students . "<br><br>";

// Check schools and their student counts
$database->query("SELECT s.id, s.name, s.code, s.student_count, 
                 (SELECT COUNT(*) FROM students st WHERE st.school_id = s.id) as actual_count
                 FROM schools s");
$schools = $database->resultSet();

echo "<h3>Schools Student Count Comparison</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr>
        <th>School ID</th>
        <th>School Name</th>
        <th>School Code</th>
        <th>Stored Count</th>
        <th>Actual Count</th>
        <th>Difference</th>
      </tr>";

foreach ($schools as $school) {
    $difference = $school['actual_count'] - $school['student_count'];
    $color = ($difference == 0) ? 'green' : 'red';
    
    echo "<tr>
            <td>{$school['id']}</td>
            <td>{$school['name']}</td>
            <td>{$school['code']}</td>
            <td>{$school['student_count']}</td>
            <td>{$school['actual_count']}</td>
            <td style='color: {$color}; font-weight: bold;'>{$difference}</td>
          </tr>";
}
echo "</table>";

// Test update function
echo "<h3>Test Update Function</h3>";
if (isset($_GET['test_school_id'])) {
    $test_school_id = intval($_GET['test_school_id']);
    echo "Testing update for school ID: {$test_school_id}<br>";
    
    // Get before count
    $database->query("SELECT student_count FROM schools WHERE id = :id");
    $database->bind(':id', $test_school_id);
    $before = $database->single();
    echo "Before count: " . $before['student_count'] . "<br>";
    
    // Update
    $school->updateStudentCount($test_school_id);
    
    // Get after count
    $database->query("SELECT student_count FROM schools WHERE id = :id");
    $database->bind(':id', $test_school_id);
    $after = $database->single();
    echo "After count: " . $after['student_count'] . "<br>";
    
    echo "Update " . ($after['student_count'] > $before['student_count'] ? "SUCCESSFUL" : "FAILED") . "<br>";
}

echo "<h3>Manual Update All Schools</h3>";
echo '<a href="?update_all=1">Click here to update all school counts manually</a><br>';

if (isset($_GET['update_all'])) {
    // Update all schools
    $database->query("SELECT id FROM schools");
    $all_schools = $database->resultSet();
    
    $updated = 0;
    foreach ($all_schools as $sch) {
        $school->updateStudentCount($sch['id']);
        $updated++;
    }
    
    echo "Updated {$updated} schools. <a href='debug_student_count.php'>Refresh to see changes</a>";
}

// Show test links
echo "<h3>Test Individual Schools</h3>";
foreach ($schools as $sch) {
    echo "<a href='?test_school_id={$sch['id']}'>Test School: {$sch['name']} (ID: {$sch['id']})</a><br>";
}
?>