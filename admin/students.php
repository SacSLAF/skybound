<?php
$page_title = 'Students Management';
require_once 'includes/header.php';

// Get filters
$filters = [];
if ($camp_filter) {
    $filters['camp_id'] = $camp_filter;
}

// Handle student deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $student_id = intval($_GET['delete']);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
        $database->query("UPDATE students SET is_active = 0 WHERE id = :id");
        $database->bind(':id', $student_id);
        
        if ($database->execute()) {
            $_SESSION['success_message'] = "Student has been deactivated successfully.";
            header('Location: students.php');
            exit();
        }
    }
}

// Handle bulk actions
if (isset($_POST['bulk_action']) && !empty($_POST['selected_students'])) {
    $selected_ids = $_POST['selected_students'];
    $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
    
    switch ($_POST['bulk_action']) {
        case 'deactivate':
            $database->query("UPDATE students SET is_active = 0 WHERE id IN ($placeholders)");
            foreach ($selected_ids as $index => $id) {
                $database->bind($index + 1, $id);
            }
            if ($database->execute()) {
                $_SESSION['success_message'] = count($selected_ids) . " students have been deactivated.";
            }
            break;
            
        case 'activate':
            $database->query("UPDATE students SET is_active = 1 WHERE id IN ($placeholders)");
            foreach ($selected_ids as $index => $id) {
                $database->bind($index + 1, $id);
            }
            if ($database->execute()) {
                $_SESSION['success_message'] = count($selected_ids) . " students have been activated.";
            }
            break;
            
        case 'export_selected':
            // Store IDs in session for export
            $_SESSION['export_student_ids'] = $selected_ids;
            header('Location: export.php?type=selected_students');
            exit();
            break;
    }
    
    header('Location: students.php');
    exit();
}

// Get students with filters
$students = $student->getAllStudents($filters);

// Handle search
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
    $students = array_filter($students, function($student) use ($search) {
        return stripos($student['full_name'], $search) !== false ||
               stripos($student['parent_name'], $search) !== false ||
               stripos($student['parent_phone'], $search) !== false ||
               stripos($student['school_name'], $search) !== false;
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
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number"><?php echo count($students); ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <?php
            $active_count = count(array_filter($students, fn($s) => $s['is_active']));
            ?>
            <div class="stat-number"><?php echo $active_count; ?></div>
            <div class="stat-label">Active Students</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <?php
            $today = date('Y-m-d');
            $today_count = count(array_filter($students, fn($s) => $s['attendance_date'] == $today));
            ?>
            <div class="stat-number"><?php echo $today_count; ?></div>
            <div class="stat-label">Attending Today</div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-user-slash"></i>
            </div>
            <?php
            $inactive_count = count(array_filter($students, fn($s) => !$s['is_active']));
            ?>
            <div class="stat-number"><?php echo $inactive_count; ?></div>
            <div class="stat-label">Inactive Students</div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter"></i> Filters</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, parent, phone, or school..." 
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
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active" <?php echo isset($_GET['status']) && $_GET['status'] == 'active' ? 'selected' : ''; ?>>Active Only</option>
                        <option value="inactive" <?php echo isset($_GET['status']) && $_GET['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive Only</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="date" name="date_from" class="form-control" 
                           value="<?php echo $_GET['date_from'] ?? ''; ?>"
                           placeholder="From Date">
                </div>
                <div class="form-group">
                    <input type="date" name="date_to" class="form-control" 
                           value="<?php echo $_GET['date_to'] ?? ''; ?>"
                           placeholder="To Date">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="students.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Students Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Students List</h3>
            <div class="card-actions">
                <form method="POST" class="bulk-form" id="bulkForm" style="display: inline-block;">
                    <select name="bulk_action" class="form-control" style="width: auto; display: inline-block;">
                        <option value="">Bulk Actions</option>
                        <option value="activate">Activate Selected</option>
                        <option value="deactivate">Deactivate Selected</option>
                        <option value="export_selected">Export Selected</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-play"></i> Apply
                    </button>
                </form>
                <a href="export.php?type=all_students" class="btn btn-success">
                    <i class="fas fa-file-export"></i> Export All
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($students)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h3>No Students Found</h3>
                    <p>No students match your current filters. Try adjusting your search criteria.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="studentsTable">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Age/Gender</th>
                                <th>Grade</th>
                                <th>School</th>
                                <th>Camp</th>
                                <th>Parent Info</th>
                                <th>Attendance Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student_item): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_students[]" 
                                           value="<?php echo $student_item['id']; ?>" class="student-checkbox">
                                </td>
                                <td><?php echo $student_item['id']; ?></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div class="table-avatar">
                                            <?php echo strtoupper(substr($student_item['full_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($student_item['full_name']); ?></strong><br>
                                            <small class="text-muted"><?php echo substr($student_item['submission_token'], 0, 8); ?>...</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php echo $student_item['age']; ?> yrs<br>
                                    <small><?php echo $student_item['gender']; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($student_item['grade']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['school_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($student_item['camp_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($student_item['parent_name']); ?></strong><br>
                                    <?php echo htmlspecialchars($student_item['parent_phone']); ?><br>
                                    <?php if ($student_item['parent_email']): ?>
                                    <small><?php echo htmlspecialchars($student_item['parent_email']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($student_item['attendance_date'])); ?><br>
                                    <small>Registered: <?php echo date('M d', strtotime($student_item['created_at'])); ?></small>
                                </td>
                                <td>
                                    <?php if ($student_item['is_active']): ?>
                                    <span class="status-badge status-active">Active</span>
                                    <?php else: ?>
                                    <span class="status-badge status-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="view_student.php?id=<?php echo $student_item['id']; ?>" 
                                           class="action-btn view" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_student.php?id=<?php echo $student_item['id']; ?>" 
                                           class="action-btn edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $student_item['id']; ?>" 
                                           class="action-btn delete" title="Deactivate"
                                           onclick="return confirm('Are you sure you want to deactivate this student?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="pagination">
                    <button class="pagination-btn" disabled>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                    <span class="pagination-info">
                        Showing <?php echo count($students); ?> of <?php echo count($students); ?> entries
                    </span>
                    <button class="pagination-btn">
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#studentsTable').DataTable({
        "pageLength": 25,
        "order": [[1, 'desc']],
        "language": {
            "search": "Search students:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "previous": "<i class='fas fa-chevron-left'></i>",
                "next": "<i class='fas fa-chevron-right'></i>"
            }
        }
    });
    
    // Select All functionality
    $('#selectAll').click(function() {
        $('.student-checkbox').prop('checked', this.checked);
    });
    
    // Bulk form submission
    $('#bulkForm').submit(function(e) {
        if (!$('input[name="bulk_action"]').val()) {
            e.preventDefault();
            alert('Please select a bulk action');
            return false;
        }
        
        if (!$('.student-checkbox:checked').length) {
            e.preventDefault();
            alert('Please select at least one student');
            return false;
        }
        
        if ($('select[name="bulk_action"]').val() === 'deactivate') {
            if (!confirm('Are you sure you want to deactivate selected students?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>