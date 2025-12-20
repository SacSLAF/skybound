<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';

// Get statistics
$stats = $student->getStatistics();
$camps = $camp->getAllCamps();
$total_camps = count($camps);
$total_schools = count($school->getAllSchools());
$total_students = $stats['total_students'];

// Get today's registrations
$database->query("SELECT COUNT(*) as count FROM students WHERE DATE(created_at) = CURDATE()");
$today_registrations = $database->single()['count'];

// Get weekly registrations
$database->query("SELECT COUNT(*) as count FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$weekly_registrations = $database->single()['count'];

// Get monthly registrations
$database->query("SELECT COUNT(*) as count FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$monthly_registrations = $database->single()['count'];

// Get gender statistics
$gender_stats = [];
foreach ($stats['by_gender'] as $gender) {
    $gender_stats[$gender['gender']] = $gender['count'];
}

// Get camps with student counts
$camps_with_stats = [];
foreach ($camps as $camp_item) {
    $camp_schools = $camp->getSchoolsByCamp($camp_item['id']);
    $camp_students = $student->getStudentCountByCamp($camp_item['id']);
    $camps_with_stats[] = [
        'id' => $camp_item['id'],
        'name' => $camp_item['name'],
        'code' => $camp_item['code'],
        'location' => $camp_item['location'],
        'schools' => count($camp_schools),
        'students' => $camp_students
    ];
}

// Sort camps by student count (descending)
usort($camps_with_stats, function($a, $b) {
    return $b['students'] - $a['students'];
});

// Get top 5 camps
$top_camps = array_slice($camps_with_stats, 0, 5);
?>

<div class="content-area">
    <!-- Welcome Banner -->
    <div class="card" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white; margin-bottom: 30px;">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0; font-size: 2rem; font-weight: 600;">Welcome back, <?php echo htmlspecialchars($admin_name); ?>! 👋</h1>
                    <p style="margin: 10px 0 0 0; opacity: 0.9;">Here's what's happening with Sky Bound Project today.</p>
                </div>
                <div style="text-align: right;">
                    <div class="current-date" style="color: white; font-size: 1.1rem;">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo date('l, F j, Y'); ?></span>
                    </div>
                    <p style="margin: 5px 0 0 0; opacity: 0.8;">Last updated: <?php echo date('h:i A'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number"><?php echo number_format($total_students); ?></div>
            <div class="stat-label">Total Students</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span><?php echo $today_registrations; ?> today</span>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-school"></i>
            </div>
            <div class="stat-number"><?php echo number_format($total_schools); ?></div>
            <div class="stat-label">Total Schools</div>
            <div class="stat-change">
                <i class="fas fa-exchange-alt"></i>
                <span><?php echo round($total_students / ($total_schools ?: 1), 1); ?> avg/school</span>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-campground"></i>
            </div>
            <div class="stat-number"><?php echo number_format($total_camps); ?></div>
            <div class="stat-label">Total Camps</div>
            <div class="stat-change">
                <i class="fas fa-exchange-alt"></i>
                <span><?php echo round($total_students / ($total_camps ?: 1), 1); ?> avg/camp</span>
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number"><?php echo number_format($monthly_registrations); ?></div>
            <div class="stat-label">30-Day Registrations</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span><?php echo $weekly_registrations; ?> this week</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="form-row" style="gap: 20px; margin-bottom: 30px;">
        <div class="form-group" style="flex: 2;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar"></i> Students by Camp (Top 10)</h3>
                </div>
                <div class="card-body">
                    <canvas id="campChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="form-group" style="flex: 1;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie"></i> Gender Distribution</h3>
                </div>
                <div class="card-body">
                    <canvas id="genderChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity and Top Camps -->
    <div class="form-row" style="gap: 20px; margin-bottom: 30px;">
        <!-- Recent Registrations -->
        <div class="form-group" style="flex: 1;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history"></i> Recent Registrations</h3>
                    <a href="students.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php
                    $database->query("
                        SELECT s.id, s.full_name, s.age, s.gender, s.grade, 
                               sc.name as school_name, s.created_at
                        FROM students s
                        LEFT JOIN schools sc ON s.school_id = sc.id
                        ORDER BY s.created_at DESC
                        LIMIT 8
                    ");
                    $recent_students = $database->resultSet();
                    
                    if (empty($recent_students)): ?>
                        <div class="empty-state" style="padding: 20px;">
                            <i class="fas fa-users-slash"></i>
                            <p>No registrations yet</p>
                        </div>
                    <?php else: ?>
                        <div class="recent-list">
                            <?php foreach ($recent_students as $student_item): ?>
                            <div class="recent-item">
                                <div class="recent-avatar">
                                    <?php echo strtoupper(substr($student_item['full_name'], 0, 1)); ?>
                                </div>
                                <div class="recent-details">
                                    <strong><?php echo htmlspecialchars($student_item['full_name']); ?></strong>
                                    <div class="recent-meta">
                                        <span><?php echo $student_item['age']; ?> yrs • <?php echo $student_item['gender']; ?> • <?php echo $student_item['grade']; ?></span><br>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($student_item['school_name'] ?? 'Unknown School'); ?> • 
                                            <?php echo date('h:i A', strtotime($student_item['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Top Camps -->
        <div class="form-group" style="flex: 1;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-trophy"></i> Top Performing Camps</h3>
                    <a href="camps.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($top_camps)): ?>
                        <div class="empty-state" style="padding: 20px;">
                            <i class="fas fa-campground"></i>
                            <p>No camp data available</p>
                        </div>
                    <?php else: ?>
                        <div class="top-camps-list">
                            <?php foreach ($top_camps as $index => $camp_item): ?>
                            <div class="camp-item">
                                <div class="camp-rank">
                                    <span class="rank-badge">#<?php echo $index + 1; ?></span>
                                </div>
                                <div class="camp-details">
                                    <strong><?php echo htmlspecialchars($camp_item['name']); ?></strong>
                                    <div class="camp-meta">
                                        <span><?php echo $camp_item['code']; ?> • <?php echo $camp_item['location']; ?></span>
                                    </div>
                                    <div class="camp-stats">
                                        <div class="stat">
                                            <i class="fas fa-school"></i>
                                            <span><?php echo $camp_item['schools']; ?> schools</span>
                                        </div>
                                        <div class="stat">
                                            <i class="fas fa-users"></i>
                                            <span><?php echo $camp_item['students']; ?> students</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="camp-score">
                                    <div class="score-circle">
                                        <span><?php echo $camp_item['students']; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="students.php" class="quick-action">
                    <div class="action-icon" style="background: rgba(54, 162, 235, 0.1); color: var(--primary-color);">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="action-text">
                        <h4>Add Student</h4>
                        <p>Register new student</p>
                    </div>
                </a>
                
                <a href="add_school.php" class="quick-action">
                    <div class="action-icon" style="background: rgba(46, 125, 50, 0.1); color: var(--success-color);">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="action-text">
                        <h4>Add School</h4>
                        <p>Register new school</p>
                    </div>
                </a>
                
                <?php if ($admin_role == 'superadmin'): ?>
                <a href="add_camp.php" class="quick-action">
                    <div class="action-icon" style="background: rgba(249, 168, 37, 0.1); color: var(--warning-color);">
                        <i class="fas fa-campground"></i>
                    </div>
                    <div class="action-text">
                        <h4>Add Camp</h4>
                        <p>Register new camp</p>
                    </div>
                </a>
                <?php endif; ?>
                
                <a href="export.php" class="quick-action">
                    <div class="action-icon" style="background: rgba(198, 40, 40, 0.1); color: var(--error-color);">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <div class="action-text">
                        <h4>Export Data</h4>
                        <p>Export reports</p>
                    </div>
                </a>
                
                <a href="public/form.php" target="_blank" class="quick-action">
                    <div class="action-icon" style="background: rgba(155, 39, 176, 0.1); color: #9c27b0;">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="action-text">
                        <h4>Public Form</h4>
                        <p>View registration form</p>
                    </div>
                </a>
                
                <a href="#" class="quick-action">
                    <div class="action-icon" style="background: rgba(33, 150, 243, 0.1); color: #2196f3;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="action-text">
                        <h4>Reports</h4>
                        <p>View analytics</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Full Camp Statistics -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Camp Statistics</h3>
            <a href="camps.php" class="btn btn-sm btn-primary">View All Camps</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="data-table" id="campsTable">
                    <thead>
                        <tr>
                            <th>Camp Name</th>
                            <th>Code</th>
                            <th>Location</th>
                            <th>Schools</th>
                            <th>Students</th>
                            <th>Avg/School</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($camps_with_stats as $camp_item): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($camp_item['name']); ?></strong><br>
                                <small class="text-muted">ID: <?php echo $camp_item['id']; ?></small>
                            </td>
                            <td>
                                <span class="status-badge status-active"><?php echo $camp_item['code']; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($camp_item['location']); ?></td>
                            <td>
                                <div class="text-center">
                                    <div class="stat-number" style="font-size: 1.2rem; margin: 0;">
                                        <?php echo $camp_item['schools']; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <div class="stat-number" style="font-size: 1.2rem; margin: 0;">
                                        <?php echo $camp_item['students']; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <div class="stat-number" style="font-size: 1.2rem; margin: 0;">
                                        <?php echo $camp_item['schools'] > 0 ? round($camp_item['students'] / $camp_item['schools'], 1) : 0; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="schools.php?camp_id=<?php echo $camp_item['id']; ?>" 
                                       class="action-btn view" title="View Schools">
                                        <i class="fas fa-school"></i>
                                    </a>
                                    <a href="students.php?camp_id=<?php echo $camp_item['id']; ?>" 
                                       class="action-btn view" title="View Students">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <a href="view_camp.php?id=<?php echo $camp_item['id']; ?>" 
                                       class="action-btn view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Gender Statistics -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-venus-mars"></i> Gender Statistics</h3>
        </div>
        <div class="card-body">
            <div class="gender-stats">
                <?php 
                $total_gender = array_sum($gender_stats);
                foreach ($gender_stats as $gender => $count):
                    $percentage = $total_gender > 0 ? round(($count / $total_gender) * 100, 1) : 0;
                ?>
                <div class="gender-item">
                    <div class="gender-icon">
                        <i class="fas fa-<?php echo strtolower($gender) == 'male' ? 'mars' : (strtolower($gender) == 'female' ? 'venus' : 'transgender'); ?>"></i>
                    </div>
                    <div class="gender-details">
                        <h3><?php echo $gender; ?></h3>
                        <div class="stat-number"><?php echo number_format($count); ?></div>
                        <div class="gender-percentage"><?php echo $percentage; ?>%</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#campsTable').DataTable({
        "pageLength": 10,
        "order": [[4, 'desc']], // Sort by students descending
        "language": {
            "search": "Search camps:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "previous": "<i class='fas fa-chevron-left'></i>",
                "next": "<i class='fas fa-chevron-right'></i>"
            }
        }
    });
    
    // Prepare data for charts
    const campData = <?php echo json_encode($stats['by_camp']); ?>;
    const genderData = <?php echo json_encode($stats['by_gender']); ?>;
    
    // Camp Chart
    const campLabels = campData.map(camp => camp.name);
    const campCounts = campData.map(camp => camp.count);
    
    // Take top 10 for better visualization
    const topCampLabels = campLabels.slice(0, 10);
    const topCampCounts = campCounts.slice(0, 10);
    
    const campCtx = document.getElementById('campChart').getContext('2d');
    const campChart = new Chart(campCtx, {
        type: 'bar',
        data: {
            labels: topCampLabels,
            datasets: [{
                label: 'Number of Students',
                data: topCampCounts,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(199, 199, 199, 0.7)',
                    'rgba(83, 102, 255, 0.7)',
                    'rgba(40, 159, 64, 0.7)',
                    'rgba(210, 199, 199, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(199, 199, 199, 1)',
                    'rgba(83, 102, 255, 1)',
                    'rgba(40, 159, 64, 1)',
                    'rgba(210, 199, 199, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Students'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Camps'
                    },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
    
    // Gender Chart
    const genderLabels = genderData.map(g => g.gender);
    const genderCounts = genderData.map(g => g.count);
    const genderColors = genderLabels.map(g => {
        switch(g.toLowerCase()) {
            case 'male': return 'rgba(54, 162, 235, 0.7)';
            case 'female': return 'rgba(255, 99, 132, 0.7)';
            default: return 'rgba(255, 206, 86, 0.7)';
        }
    });
    
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    const genderChart = new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: genderLabels,
            datasets: [{
                data: genderCounts,
                backgroundColor: genderColors,
                borderColor: genderColors.map(c => c.replace('0.7', '1')),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Add custom CSS for dashboard
    $('<style>').text(`
        .recent-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .recent-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--background-light);
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
        }
        
        .recent-item:hover {
            background: #e8ecec;
        }
        
        .recent-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .recent-details {
            flex: 1;
        }
        
        .recent-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        
        .top-camps-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .camp-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--background-light);
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
        }
        
        .camp-item:hover {
            background: #e8ecec;
        }
        
        .camp-rank {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .rank-badge {
            background: var(--primary-color);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .camp-details {
            flex: 1;
        }
        
        .camp-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin: 4px 0;
        }
        
        .camp-stats {
            display: flex;
            gap: 15px;
            font-size: 0.8rem;
        }
        
        .camp-stats .stat {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-secondary);
        }
        
        .camp-score {
            width: 50px;
            height: 50px;
        }
        
        .score-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--success-light);
            color: var(--success-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .quick-action {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: var(--background-white);
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .quick-action:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-light);
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .action-text h4 {
            font-family: var(--font-family-primary);
            font-size: 1rem;
            margin: 0 0 5px 0;
            color: var(--text-primary);
        }
        
        .action-text p {
            font-size: 0.85rem;
            margin: 0;
            color: var(--text-secondary);
        }
        
        .gender-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .gender-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background: var(--background-light);
            border-radius: var(--border-radius);
        }
        
        .gender-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(54, 162, 235, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--primary-color);
        }
        
        .gender-details {
            flex: 1;
        }
        
        .gender-details h3 {
            font-family: var(--font-family-primary);
            font-size: 1rem;
            margin: 0 0 10px 0;
            color: var(--text-primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .gender-percentage {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .gender-stats {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                flex-direction: column;
            }
        }
    `).appendTo('head');
    
    // Auto-refresh dashboard every 2 minutes
    setTimeout(() => {
        location.reload();
    }, 120000);
});
</script>