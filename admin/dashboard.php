<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Student.php';
require_once '../classes/Camp.php';
require_once '../classes/School.php';

// Authentication check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$student = new Student($database);
$camp = new Camp($database);
$school = new School($database);

// Get statistics
$stats = $student->getStatistics();
$camps = $camp->getAllCamps();
$total_camps = count($camps);
$total_schools = count($school->getAllSchools());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bound Admin Dashboard</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .dashboard { max-width: 1400px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card h3 { margin: 0 0 10px 0; color: #666; font-size: 14px; text-transform: uppercase; }
        .stat-number { font-size: 32px; font-weight: bold; color: #2c3e50; margin: 10px 0; }
        .chart-container { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .camp-list { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .menu { display: flex; gap: 10px; margin-bottom: 20px; }
        .menu a { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .menu a:hover { background: #0056b3; }
        .gender-stats { display: flex; gap: 20px; margin-top: 20px; }
        .gender-item { text-align: center; padding: 10px; }
        .export-btn { background: #28a745; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 15px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1>Sky Bound Project Dashboard</h1>
            <p>Welcome, <?php echo $_SESSION['admin_name']; ?> | 
               <a href="logout.php">Logout</a></p>
        </div>
        
        <div class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="students.php">Students</a>
            <a href="schools.php">Schools</a>
            <a href="camps.php">Camps</a>
            <a href="export.php">Export Data</a>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="stat-number"><?php echo number_format($stats['total_students']); ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Camps</h3>
                <div class="stat-number"><?php echo $total_camps; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Schools</h3>
                <div class="stat-number"><?php echo $total_schools; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Avg Students per Camp</h3>
                <div class="stat-number"><?php echo $total_camps > 0 ? number_format($stats['total_students'] / $total_camps, 1) : 0; ?></div>
            </div>
        </div>
        
        <div class="chart-container">
            <h2>Students by Camp</h2>
            <canvas id="campChart" height="100"></canvas>
        </div>
        
        <div class="camp-list">
            <h2>Camp Statistics</h2>
            <table>
                <thead>
                    <tr>
                        <th>Camp Name</th>
                        <th>Code</th>
                        <th>Location</th>
                        <th>Schools</th>
                        <th>Students</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($camps as $camp_item): 
                        $camp_schools = $camp->getSchoolsByCamp($camp_item['id']);
                        $camp_students = $student->getStudentCountByCamp($camp_item['id']);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($camp_item['name']); ?></td>
                        <td><?php echo htmlspecialchars($camp_item['code']); ?></td>
                        <td><?php echo htmlspecialchars($camp_item['location']); ?></td>
                        <td><?php echo count($camp_schools); ?></td>
                        <td><?php echo $camp_students; ?></td>
                        <td>
                            <a href="camp_details.php?id=<?php echo $camp_item['id']; ?>">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="gender-stats">
            <?php foreach ($stats['by_gender'] as $gender): ?>
            <div class="gender-item">
                <h3><?php echo $gender['gender']; ?></h3>
                <div class="stat-number"><?php echo $gender['count']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
        // Camp Chart
        const campCtx = document.getElementById('campChart').getContext('2d');
        const campChart = new Chart(campCtx, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($c) { return "'" . addslashes($c['name']) . "'"; }, $stats['by_camp'])); ?>],
                datasets: [{
                    label: 'Number of Students',
                    data: [<?php echo implode(',', array_column($stats['by_camp'], 'count')); ?>],
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>