<?php
ob_start();
$page_title = 'Export Data';
require_once 'includes/header.php';

// Handle export requests
if (isset($_GET['type'])) {
    $export_type = $_GET['type'];
    
    switch ($export_type) {
        case 'all_students':
            $student->exportToCSV([]);
            break;
            
        case 'active_students':
            $student->exportToCSV(['is_active' => 1]);
            break;
            
        case 'selected_students':
            if (isset($_SESSION['export_student_ids'])) {
                $student->exportToCSV(['ids' => $_SESSION['export_student_ids']]);
                unset($_SESSION['export_student_ids']);
            }
            break;
            
        case 'schools':
            exportSchoolsToCSV();
            break;
            
        case 'camps':
            exportCampsToCSV();
            break;
            
        case 'camp_report':
            if (isset($_GET['camp_id'])) {
                exportCampReport($_GET['camp_id']);
            }
            break;
            
        case 'school_report':
            if (isset($_GET['school_id'])) {
                exportSchoolReport($_GET['school_id']);
            }
            break;
            
        case 'daily_registrations':
            exportDailyRegistrations();
            break;
    }
    exit();
}

// Export functions
function exportSchoolsToCSV() {
    global $database, $camp;
    
    $database->query("
        SELECT 
            s.id,
            s.code,
            s.name,
            s.address,
            s.principal_name,
            s.principal_phone,
            s.email,
            s.student_count,
            c.name as camp_name,
            c.code as camp_code,
            s.created_at
        FROM schools s
        LEFT JOIN camps c ON s.camp_id = c.id
        ORDER BY s.name
    ");
    $schools = $database->resultSet();
    
    $filename = "schools_export_" . date('Y-m-d_H-i-s') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Header
    fputcsv($output, [
        'School ID', 'School Code', 'School Name', 'Address',
        'Principal Name', 'Principal Phone', 'Email',
        'Student Count', 'Camp Name', 'Camp Code', 'Created Date'
    ]);
    
    // Data
    foreach ($schools as $school) {
        fputcsv($output, [
            $school['id'],
            $school['code'],
            $school['name'],
            $school['address'],
            $school['principal_name'],
            $school['principal_phone'],
            $school['email'],
            $school['student_count'],
            $school['camp_name'],
            $school['camp_code'],
            $school['created_at']
        ]);
    }
    
    fclose($output);
    exit();
}

function exportCampsToCSV() {
    global $database, $camp, $student;
    
    $camps = $camp->getAllCamps();
    
    $filename = "camps_export_" . date('Y-m-d_H-i-s') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Header
    fputcsv($output, [
        'Camp ID', 'Camp Name', 'Camp Code', 'Location',
        'Coordinator Name', 'Coordinator Phone', 'Email',
        'School Count', 'Student Count', 'Average Students per School', 'Created Date'
    ]);
    
    // Data
    foreach ($camps as $camp_item) {
        $school_count = count($camp->getSchoolsByCamp($camp_item['id']));
        $student_count = $student->getStudentCountByCamp($camp_item['id']);
        $avg_students = $school_count > 0 ? round($student_count / $school_count, 2) : 0;
        
        fputcsv($output, [
            $camp_item['id'],
            $camp_item['name'],
            $camp_item['code'],
            $camp_item['location'],
            $camp_item['coordinator_name'],
            $camp_item['coordinator_phone'],
            $camp_item['email'],
            $school_count,
            $student_count,
            $avg_students,
            $camp_item['created_at']
        ]);
    }
    
    fclose($output);
    exit();
}

function exportCampReport($camp_id) {
    global $database, $camp, $student;
    
    $camp_data = $camp->getCampById($camp_id);
    $schools = $camp->getSchoolsByCamp($camp_id);
    
    $filename = "camp_report_" . $camp_data['code'] . "_" . date('Y-m-d_H-i-s') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Header with camp info
    fputcsv($output, ["Camp Report: " . $camp_data['name']]);
    fputcsv($output, ["Generated: " . date('F j, Y H:i:s')]);
    fputcsv($output, []);
    
    // Camp Summary
    fputcsv($output, ["CAMP SUMMARY"]);
    fputcsv($output, ["Name:", $camp_data['name']]);
    fputcsv($output, ["Code:", $camp_data['code']]);
    fputcsv($output, ["Location:", $camp_data['location']]);
    fputcsv($output, ["Coordinator:", $camp_data['coordinator_name']]);
    fputcsv($output, ["Contact:", $camp_data['coordinator_phone']]);
    fputcsv($output, []);
    
    // Schools Summary
    fputcsv($output, ["SCHOOLS (" . count($schools) . ")"]);
    fputcsv($output, ['School Code', 'School Name', 'Principal', 'Phone', 'Students']);
    
    $total_students = 0;
    foreach ($schools as $school) {
        fputcsv($output, [
            $school['code'],
            $school['name'],
            $school['principal_name'],
            $school['principal_phone'],
            $school['student_count']
        ]);
        $total_students += $school['student_count'];
    }
    
    fputcsv($output, []);
    fputcsv($output, ["Total Schools:", count($schools)]);
    fputcsv($output, ["Total Students:", $total_students]);
    fputcsv($output, ["Average per School:", count($schools) > 0 ? round($total_students / count($schools), 2) : 0]);
    
    fclose($output);
    exit();
}

function exportDailyRegistrations() {
    global $database;
    
    $database->query("
        SELECT 
            DATE(created_at) as date,
            COUNT(*) as registrations,
            SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male,
            SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female,
            AVG(age) as avg_age
        FROM students 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date DESC
    ");
    $data = $database->resultSet();
    
    $filename = "daily_registrations_" . date('Y-m-d_H-i-s') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    fputcsv($output, ['Date', 'Total Registrations', 'Male', 'Female', 'Average Age']);
    
    foreach ($data as $row) {
        fputcsv($output, [
            $row['date'],
            $row['registrations'],
            $row['male'],
            $row['female'],
            round($row['avg_age'], 1)
        ]);
    }
    
    fclose($output);
    exit();
}

ob_flush();
?>

<div class="content-area">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-file-export"></i>
            </div>
            <div class="stat-number">6</div>
            <div class="stat-label">Export Types</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <?php
            $total_students = $student->getAllStudents();
            ?>
            <div class="stat-number"><?php echo count($total_students); ?></div>
            <div class="stat-label">Students Available</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-school"></i>
            </div>
            <?php
            $total_schools = $school->getAllSchools();
            ?>
            <div class="stat-number"><?php echo count($total_schools); ?></div>
            <div class="stat-label">Schools Available</div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-campground"></i>
            </div>
            <?php
            $total_camps = $camp->getAllCamps();
            ?>
            <div class="stat-number"><?php echo count($total_camps); ?></div>
            <div class="stat-label">Camps Available</div>
        </div>
    </div>
    
    <!-- Export Options -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-download"></i> Export Options</h3>
            <div class="card-actions">
                <a href="export.php?type=daily_registrations" class="btn btn-primary">
                    <i class="fas fa-calendar-day"></i> Daily Report
                </a>
            </div>
        </div>
        <div class="card-body">
            <p class="text-muted" style="margin-bottom: 25px;">
                Select the type of data you want to export. All exports are in CSV format compatible with Excel.
            </p>
            
            <div class="export-options">
                <!-- Students Export -->
                <a href="export.php?type=all_students" class="export-option">
                    <div class="export-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="export-info">
                        <h4>All Students</h4>
                        <p>Export complete list of all registered students with all details.</p>
                        <small><strong><?php echo count($total_students); ?></strong> records available</small>
                    </div>
                </a>
                
                <!-- Active Students Export -->
                <a href="export.php?type=active_students" class="export-option">
                    <div class="export-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="export-info">
                        <h4>Active Students Only</h4>
                        <p>Export only currently active student records.</p>
                        <small>Filters out deactivated students</small>
                    </div>
                </a>
                
                <!-- Schools Export -->
                <a href="export.php?type=schools" class="export-option">
                    <div class="export-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="export-info">
                        <h4>All Schools</h4>
                        <p>Export complete list of schools with their statistics.</p>
                        <small><strong><?php echo count($total_schools); ?></strong> schools available</small>
                    </div>
                </a>
                
                <!-- Camps Export -->
                <a href="export.php?type=camps" class="export-option">
                    <div class="export-icon">
                        <i class="fas fa-campground"></i>
                    </div>
                    <div class="export-info">
                        <h4>All Camps</h4>
                        <p>Export complete list of camps with detailed statistics.</p>
                        <small><strong><?php echo count($total_camps); ?></strong> camps available</small>
                    </div>
                </a>
                
                <!-- Camp Reports -->
                <?php if ($admin_role == 'superadmin'): ?>
                <div class="export-option" onclick="showCampSelector()" style="cursor: pointer;">
                    <div class="export-icon">
                        <i class="fas fa-flag"></i>
                    </div>
                    <div class="export-info">
                        <h4>Camp Report</h4>
                        <p>Generate detailed report for a specific camp with all schools.</p>
                        <small>Select camp from dropdown</small>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- School Reports -->
                <div class="export-option" onclick="showSchoolSelector()" style="cursor: pointer;">
                    <div class="export-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="export-info">
                        <h4>School Report</h4>
                        <p>Generate detailed report for a specific school.</p>
                        <small>Select school from dropdown</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Advanced Export -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-cogs"></i> Advanced Export</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="export.php" class="filter-form">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Data Type</label>
                        <select name="type" class="form-control" required>
                            <option value="">Select Data Type</option>
                            <option value="students">Students</option>
                            <option value="schools">Schools</option>
                            <option value="camps">Camps</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Date Range</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="date" name="date_from" class="form-control" placeholder="From">
                            <input type="date" name="date_to" class="form-control" placeholder="To">
                        </div>
                    </div>
                    
                    <?php if ($admin_role == 'superadmin'): ?>
                    <div class="form-group">
                        <label class="form-label">Camp Filter</label>
                        <select name="camp_id" class="form-control">
                            <option value="">All Camps</option>
                            <?php foreach ($total_camps as $camp_item): ?>
                            <option value="<?php echo $camp_item['id']; ?>">
                                <?php echo htmlspecialchars($camp_item['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label">Format</label>
                        <select name="format" class="form-control">
                            <option value="csv">CSV (Excel)</option>
                            <option value="pdf" disabled>PDF (Coming Soon)</option>
                            <option value="excel" disabled>Excel (Coming Soon)</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-download"></i> Generate Export
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Export History -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history"></i> Recent Exports</h3>
        </div>
        <div class="card-body">
            <div class="empty-state">
                <i class="fas fa-clock"></i>
                <h3>No Export History</h3>
                <p>Export history tracking will be available in the next update.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function showCampSelector() {
    const camps = <?php echo json_encode($total_camps); ?>;
    let options = '<option value="">Select a Camp</option>';
    
    camps.forEach(camp => {
        options += `<option value="${camp.id}">${camp.name} (${camp.code})</option>`;
    });
    
    const selected = prompt('Select camp for report:\n\n' + 
        camps.map(c => `${c.id}. ${c.name}`).join('\n') + 
        '\n\nEnter camp ID:');
    
    if (selected && !isNaN(selected)) {
        window.location.href = `export.php?type=camp_report&camp_id=${selected}`;
    }
}

function showSchoolSelector() {
    const schools = <?php echo json_encode($total_schools); ?>;
    let options = '<option value="">Select a School</option>';
    
    // Limit to 50 schools for display
    const displaySchools = schools.slice(0, 50);
    
    displaySchools.forEach(school => {
        options += `<option value="${school.id}">${school.name} (${school.code})</option>`;
    });
    
    if (schools.length > 50) {
        alert(`Too many schools to display (${schools.length}). Please use the schools page to find the specific school.`);
        return;
    }
    
    const selected = prompt('Select school for report:\n\n' + 
        displaySchools.map(s => `${s.id}. ${s.name}`).join('\n') + 
        '\n\nEnter school ID:');
    
    if (selected && !isNaN(selected)) {
        window.location.href = `export.php?type=school_report&school_id=${selected}`;
    }
}

// Add CSS for export options
$(document).ready(function() {
    $('<style>').text(`
        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .export-options {
                grid-template-columns: 1fr;
            }
        }
    `).appendTo('head');
});
</script>