<?php
$page_title = 'Camps Management';
require_once 'includes/header.php';

// Handle camp deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $camp_id = intval($_GET['delete']);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
        // Check if camp has schools
        $database->query("SELECT COUNT(*) as school_count FROM schools WHERE camp_id = :camp_id");
        $database->bind(':camp_id', $camp_id);
        $result = $database->single();
        
        if ($result['school_count'] > 0) {
            $_SESSION['error_message'] = "Cannot delete camp with associated schools. Please reassign schools first.";
            header('Location: camps.php');
            exit();
        }
        
        $database->query("DELETE FROM camps WHERE id = :id");
        $database->bind(':id', $camp_id);
        
        if ($database->execute()) {
            $_SESSION['success_message'] = "Camp has been deleted successfully.";
            header('Location: camps.php');
            exit();
        }
    }
}

// Get all camps
$camps_list = $camp->getAllCamps();

// Calculate statistics for each camp
foreach ($camps_list as &$camp_item) {
    $camp_item['school_count'] = count($camp->getSchoolsByCamp($camp_item['id']));
    $camp_item['student_count'] = $student->getStudentCountByCamp($camp_item['id']);
}
unset($camp_item);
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
                <i class="fas fa-campground"></i>
            </div>
            <div class="stat-number"><?php echo count($camps_list); ?></div>
            <div class="stat-label">Total Camps</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-school"></i>
            </div>
            <?php
            $total_schools = array_sum(array_column($camps_list, 'school_count'));
            ?>
            <div class="stat-number"><?php echo $total_schools; ?></div>
            <div class="stat-label">Total Schools</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <?php
            $total_students = array_sum(array_column($camps_list, 'student_count'));
            ?>
            <div class="stat-number"><?php echo $total_students; ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-chart-pie"></i>
            </div>
            <?php
            $avg_per_camp = count($camps_list) > 0 ? round($total_students / count($camps_list), 1) : 0;
            ?>
            <div class="stat-number"><?php echo $avg_per_camp; ?></div>
            <div class="stat-label">Avg Students/Camp</div>
        </div>
    </div>
    
    <!-- Actions Section -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Camps Overview</h3>
            <div class="card-actions">
                <?php if ($admin_role == 'superadmin'): ?>
                <a href="add_camp.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Camp
                </a>
                <?php endif; ?>
                <a href="export.php?type=camps" class="btn btn-success">
                    <i class="fas fa-file-export"></i> Export Camps
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>Camps are Sri Lanka Air Force bases where the Sky Bound Project is conducted. Each camp hosts multiple schools.</p>
            
            <?php if ($admin_role == 'superadmin'): ?>
            <!-- Filter Form -->
            <form method="GET" class="filter-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search camp by name, code, or location..." 
                               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="camps.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Camps Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> All Camps (23 SLAF Bases)</h3>
        </div>
        <div class="card-body">
            <?php if (empty($camps_list)): ?>
                <div class="empty-state">
                    <i class="fas fa-campground"></i>
                    <h3>No Camps Found</h3>
                    <p>No camps are currently registered in the system.</p>
                    <?php if ($admin_role == 'superadmin'): ?>
                    <a href="add_camp.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Camp
                    </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="campsTable">
                        <thead>
                            <tr>
                                <th>Camp Name</th>
                                <th>Code</th>
                                <th>Location</th>
                                <th>Coordinator</th>
                                <th>Contact</th>
                                <th>Statistics</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($camps_list as $camp_item): ?>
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
                                    <?php if ($camp_item['coordinator_name']): ?>
                                    <strong><?php echo htmlspecialchars($camp_item['coordinator_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($camp_item['email'] ?? 'No email'); ?></small>
                                    <?php else: ?>
                                    <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($camp_item['coordinator_phone']): ?>
                                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($camp_item['coordinator_phone']); ?><br>
                                    <?php endif; ?>
                                    <?php if ($camp_item['email']): ?>
                                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($camp_item['email']); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="stats-mini">
                                        <div class="stat-item">
                                            <span class="stat-label">Schools:</span>
                                            <span class="stat-value"><?php echo $camp_item['school_count']; ?></span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-label">Students:</span>
                                            <span class="stat-value"><?php echo $camp_item['student_count']; ?></span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-label">Avg/School:</span>
                                            <span class="stat-value">
                                                <?php echo $camp_item['school_count'] > 0 ? round($camp_item['student_count'] / $camp_item['school_count'], 1) : 0; ?>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="view_camp.php?id=<?php echo $camp_item['id']; ?>" 
                                           class="action-btn view" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($admin_role == 'superadmin'): ?>
                                        <a href="edit_camp.php?id=<?php echo $camp_item['id']; ?>" 
                                           class="action-btn edit" title="Edit Camp">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $camp_item['id']; ?>" 
                                           class="action-btn delete" title="Delete Camp"
                                           onclick="return confirm('Are you sure you want to delete this camp?\n\nNote: Camps with schools cannot be deleted.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <?php endif; ?>
                                        <a href="schools.php?camp_id=<?php echo $camp_item['id']; ?>" 
                                           class="action-btn view" title="View Schools">
                                            <i class="fas fa-school"></i>
                                        </a>
                                        <a href="students.php?camp_id=<?php echo $camp_item['id']; ?>" 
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
                                <h4>Total Camps</h4>
                                <div class="stat-number"><?php echo count($camps_list); ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Total Schools</h4>
                                <div class="stat-number"><?php echo $total_schools; ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Total Students</h4>
                                <div class="stat-number"><?php echo $total_students; ?></div>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <h4>Avg Students per Camp</h4>
                                <div class="stat-number"><?php echo $avg_per_camp; ?></div>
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
    $('#campsTable').DataTable({
        "pageLength": 25,
        "order": [[0, 'asc']],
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
    
    // Add CSS for mini stats
    $('<style>').text(`
        .stats-mini {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .stat-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
        }
        .stat-label {
            color: var(--text-secondary);
        }
        .stat-value {
            font-weight: 600;
            color: var(--primary-color);
        }
    `).appendTo('head');
});
</script>