<?php
$page_title = 'Schools Management';
require_once 'includes/header.php';

// Handle school deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $school_id = intval($_GET['delete']);
    $school_data = $school->getSchoolById($school_id);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
        // Check if school has students
        $database->query("SELECT COUNT(*) as student_count FROM students WHERE school_id = :school_id");
        $database->bind(':school_id', $school_id);
        $result = $database->single();
        
        if ($result['student_count'] > 0) {
            $_SESSION['error_message'] = "Cannot delete school with registered students. Please deactivate instead.";
            header('Location: schools.php');
            exit();
        }
        
        $database->query("DELETE FROM schools WHERE id = :id");
        $database->bind(':id', $school_id);
        
        if ($database->execute()) {
            $_SESSION['success_message'] = "School has been deleted successfully.";
            header('Location: schools.php');
            exit();
        }
    }
}

// Get all schools
$schools = $school->getAllSchools();
if ($camp_filter) {
    $schools = array_filter($schools, function($sch) use ($camp_filter) {
        return $sch['camp_id'] == $camp_filter;
    });
}

// Handle search
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
    $schools = array_filter($schools, function($sch) use ($search) {
        return stripos($sch['name'], $search) !== false ||
               stripos($sch['code'], $search) !== false ||
               stripos($sch['principal_name'], $search) !== false;
    });
}
?>

<div class="content-area">
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-school"></i>
            </div>
            <div class="stat-number"><?php echo count($schools); ?></div>
            <div class="stat-label">Total Schools</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <?php
            $total_students = array_sum(array_column($schools, 'student_count'));
            ?>
            <div class="stat-number"><?php echo $total_students; ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <?php
            $avg_students = count($schools) > 0 ? round($total_students / count($schools), 1) : 0;
            ?>
            <div class="stat-number"><?php echo $avg_students; ?></div>
            <div class="stat-label">Avg Students/School</div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-school-circle-exclamation"></i>
            </div>
            <?php
            $no_students = count(array_filter($schools, fn($s) => $s['student_count'] == 0));
            ?>
            <div class="stat-number"><?php echo $no_students; ?></div>
            <div class="stat-label">Schools with No Students</div>
        </div>
    </div>
    
    <!-- Actions Section -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-cogs"></i> School Management</h3>
            <div class="card-actions">
                <a href="add_school.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New School
                </a>
                <a href="export.php?type=schools" class="btn btn-success">
                    <i class="fas fa-file-export"></i> Export Schools
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" class="filter-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by school name, code, or principal..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <?php if ($admin_role == 'superadmin'): ?>
                    <div class="form-group">
                        <select name="camp_id" class="form-control">
                            <option value="">All Camps</option>
                            <?php
                            $camps_list = $camp->getAllCamps();
                            foreach ($camps_list as $c):
                            ?>
                            <option value="<?php echo $c['id']; ?>" 
                                <?php echo isset($_GET['camp_id']) && $_GET['camp_id'] == $c['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <select name="student_count" class="form-control">
                            <option value="">Any Student Count</option>
                            <option value="0" <?php echo isset($_GET['student_count']) && $_GET['student_count'] == '0' ? 'selected' : ''; ?>>No Students</option>
                            <option value="1-10" <?php echo isset($_GET['student_count']) && $_GET['student_count'] == '1-10' ? 'selected' : ''; ?>>1-10 Students</option>
                            <option value="10+" <?php echo isset($_GET['student_count']) && $_GET['student_count'] == '10+' ? 'selected' : ''; ?>>10+ Students</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="schools.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Schools Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Schools List</h3>
        </div>
        <div class="card-body">
            <?php if (empty($schools)): ?>
                <div class="empty-state">
                    <i class="fas fa-school-circle-exclamation"></i>
                    <h3>No Schools Found</h3>
                    <p>No schools match your current filters. Try adjusting your search criteria.</p>
                    <a href="add_school.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First School
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="schoolsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>School Name</th>
                                <th>School Code</th>
                                <th>Camp</th>
                                <th>Principal</th>
                                <th>Contact</th>
                                <th>Students</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schools as $school_item): ?>
                            <tr>
                                <td><?php echo $school_item['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($school_item['name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($school_item['address'] ?? 'No address'); ?></small>
                                </td>
                                <td>
                                    <span class="status-badge status-active"><?php echo $school_item['code']; ?></span>
                                </td>
                                <td>
                                    <?php if ($school_item['camp_name']): ?>
                                    <span class="status-badge" style="background: rgba(26, 35, 126, 0.1); color: var(--primary-color);">
                                        <?php echo htmlspecialchars($school_item['camp_name']); ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">No Camp</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($school_item['principal_name'] ?? 'N/A'); ?></strong><br>
                                    <small><?php echo htmlspecialchars($school_item['email'] ?? 'No email'); ?></small>
                                </td>
                                <td>
                                    <?php if ($school_item['principal_phone']): ?>
                                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($school_item['principal_phone']); ?><br>
                                    <?php endif; ?>
                                    <?php if ($school_item['email']): ?>
                                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($school_item['email']); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="stat-number" style="font-size: 1.5rem; margin: 0;">
                                            <?php echo $school_item['student_count']; ?>
                                        </div>
                                        <small>students</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="view_school.php?id=<?php echo $school_item['id']; ?>" 
                                           class="action-btn view" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_school.php?id=<?php echo $school_item['id']; ?>" 
                                           class="action-btn edit" title="Edit School">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $school_item['id']; ?>" 
                                           class="action-btn delete" title="Delete School"
                                           onclick="return confirm('Are you sure you want to delete this school?\n\nNote: Schools with students cannot be deleted.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <a href="students.php?school_id=<?php echo $school_item['id']; ?>" 
                                           class="action-btn view" title="View Students">
                                            <i class="fas fa-users"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Summary Stats -->
                <div class="card" style="margin-top: 20px; background: var(--background-light);">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group" style="text-align: center;">
                                <h4>Total Schools</h4>
                                <div class="stat-number"><?php echo count($schools); ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Total Students</h4>
                                <div class="stat-number"><?php echo $total_students; ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Average per School</h4>
                                <div class="stat-number"><?php echo $avg_students; ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Max Students</h4>
                                <div class="stat-number">
                                    <?php echo max(array_column($schools, 'student_count')); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#schoolsTable').DataTable({
        "pageLength": 25,
        "order": [[0, 'desc']],
        "language": {
            "search": "Search schools:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "previous": "<i class='fas fa-chevron-left'></i>",
                "next": "<i class='fas fa-chevron-right'></i>"
            }
        }
    });
});
</script>