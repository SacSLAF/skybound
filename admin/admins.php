<?php
ob_start();
$page_title = 'Admin Management';
require_once 'includes/header.php';

// Check if user is superadmin
if ($admin_role != 'superadmin') {
    header('Location: dashboard.php');
    exit();
}

// Handle admin actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $admin_id = $_GET['id'] ?? 0;
    
    switch ($action) {
        case 'activate':
            $database->query("UPDATE admins SET is_active = 1 WHERE id = :id");
            $database->bind(':id', $admin_id);
            if ($database->execute()) {
                $_SESSION['success_message'] = "Admin activated successfully.";
            }
            header('Location: admins.php');
            exit();
            
        case 'deactivate':
            // Prevent deactivating self
            if ($admin_id == $_SESSION['admin_id']) {
                $_SESSION['error_message'] = "You cannot deactivate your own account.";
            } else {
                $database->query("UPDATE admins SET is_active = 0 WHERE id = :id");
                $database->bind(':id', $admin_id);
                if ($database->execute()) {
                    $_SESSION['success_message'] = "Admin deactivated successfully.";
                }
            }
            header('Location: admins.php');
            exit();
            
        case 'delete':
            // Prevent deleting self
            if ($admin_id == $_SESSION['admin_id']) {
                $_SESSION['error_message'] = "You cannot delete your own account.";
            } else {
                $database->query("DELETE FROM admins WHERE id = :id");
                $database->bind(':id', $admin_id);
                if ($database->execute()) {
                    $_SESSION['success_message'] = "Admin deleted successfully.";
                }
            }
            header('Location: admins.php');
            exit();
    }
}

// Handle new admin creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $errors = [];
    
    // Validate inputs
    if (empty($_POST['username'])) {
        $errors[] = "Username is required.";
    }
    
    if (empty($_POST['password'])) {
        $errors[] = "Password is required.";
    } elseif (strlen($_POST['password']) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = "Passwords do not match.";
    }
    
    // Check if username exists
    if (!empty($_POST['username'])) {
        $database->query("SELECT id FROM admins WHERE username = :username");
        $database->bind(':username', $_POST['username']);
        if ($database->single()) {
            $errors[] = "Username already exists.";
        }
    }
    
    if (empty($errors)) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $database->query("
            INSERT INTO admins (username, password_hash, email, camp_id, role, is_active)
            VALUES (:username, :password_hash, :email, :camp_id, :role, :is_active)
        ");
        
        $database->bind(':username', $_POST['username']);
        $database->bind(':password_hash', $password_hash);
        $database->bind(':email', $_POST['email'] ?? '');
        $database->bind(':camp_id', !empty($_POST['camp_id']) ? $_POST['camp_id'] : null);
        $database->bind(':role', $_POST['role']);
        $database->bind(':is_active', 1);
        
        if ($database->execute()) {
            $_SESSION['success_message'] = "Admin user created successfully.";
            header('Location: admins.php');
            exit();
        } else {
            $errors[] = "Failed to create admin user.";
        }
    }
}

// Get all admins
$database->query("
    SELECT a.*, c.name as camp_name 
    FROM admins a 
    LEFT JOIN camps c ON a.camp_id = c.id 
    ORDER BY a.role DESC, a.created_at DESC
");
$all_admins = $database->resultSet();

// Get all camps for dropdown
$all_camps = $camp->getAllCamps();
ob_flush();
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
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-number"><?php echo count($all_admins); ?></div>
            <div class="stat-label">Total Admins</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <?php
            $active_admins = array_filter($all_admins, fn($a) => $a['is_active']);
            ?>
            <div class="stat-number"><?php echo count($active_admins); ?></div>
            <div class="stat-label">Active Admins</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-user-crown"></i>
            </div>
            <?php
            $superadmins = array_filter($all_admins, fn($a) => $a['role'] == 'superadmin');
            ?>
            <div class="stat-number"><?php echo count($superadmins); ?></div>
            <div class="stat-label">Super Admins</div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-user-slash"></i>
            </div>
            <?php
            $inactive_admins = array_filter($all_admins, fn($a) => !$a['is_active']);
            ?>
            <div class="stat-number"><?php echo count($inactive_admins); ?></div>
            <div class="stat-label">Inactive Admins</div>
        </div>
    </div>
    
    <!-- Add New Admin Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-plus"></i> Add New Admin</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="" class="form-container">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="alert-content">
                            <strong>Error!</strong> Please fix the following issues:
                            <ul style="margin: 10px 0 0 20px;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="username" class="form-label required">
                            <i class="fas fa-user"></i> Username
                        </label>
                        <input type="text" id="username" name="username" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               placeholder="Enter username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               placeholder="admin@example.com">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label required">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Enter password" required>
                        <div class="form-help">Minimum 6 characters</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label required">
                            <i class="fas fa-lock"></i> Confirm Password
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               class="form-control" placeholder="Confirm password" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="role" class="form-label required">
                            <i class="fas fa-user-tag"></i> Role
                        </label>
                        <select id="role" name="role" class="form-control" required>
                            <option value="camp_admin">Camp Admin</option>
                            <option value="superadmin">Super Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="camp_id" class="form-label">
                            <i class="fas fa-campground"></i> Assigned Camp
                        </label>
                        <select id="camp_id" name="camp_id" class="form-control">
                            <option value="">None (Super Admin only)</option>
                            <?php foreach ($all_camps as $camp_item): ?>
                                <option value="<?php echo $camp_item['id']; ?>">
                                    <?php echo htmlspecialchars($camp_item['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-help">Only for Camp Admins</div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="add_admin" value="1" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Create Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Admins List -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users-cog"></i> All Admin Users</h3>
        </div>
        <div class="card-body">
            <?php if (empty($all_admins)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <h3>No Admins Found</h3>
                    <p>No admin users are currently registered.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="adminsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Camp</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_admins as $admin_item): 
                                $is_current_user = $admin_item['id'] == $_SESSION['admin_id'];
                            ?>
                            <tr class="<?php echo $is_current_user ? 'current-user' : ''; ?>">
                                <td><?php echo $admin_item['id']; ?></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div class="table-avatar" style="background: <?php echo $admin_item['role'] == 'superadmin' ? 'linear-gradient(135deg, #ff6b6b, #ff8e53)' : 'linear-gradient(135deg, var(--primary-color), var(--primary-light))'; ?>;">
                                            <?php echo strtoupper(substr($admin_item['username'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($admin_item['username']); ?></strong>
                                            <?php if ($is_current_user): ?>
                                                <span class="badge-current">(You)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($admin_item['email'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php if ($admin_item['role'] == 'superadmin'): ?>
                                        <span class="status-badge" style="background: rgba(255, 107, 107, 0.1); color: #ff6b6b;">
                                            <i class="fas fa-crown"></i> Super Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge" style="background: rgba(54, 162, 235, 0.1); color: var(--primary-color);">
                                            <i class="fas fa-user"></i> Camp Admin
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($admin_item['camp_name']): ?>
                                        <span class="text-muted"><?php echo htmlspecialchars($admin_item['camp_name']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($admin_item['is_active']): ?>
                                        <span class="status-badge status-active">Active</span>
                                    <?php else: ?>
                                        <span class="status-badge status-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($admin_item['last_login']): ?>
                                        <?php echo date('M d, Y', strtotime($admin_item['last_login'])); ?><br>
                                        <small><?php echo date('h:i A', strtotime($admin_item['last_login'])); ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($admin_item['created_at'])); ?>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <?php if ($is_current_user): ?>
                                            <span class="text-muted">Current User</span>
                                        <?php else: ?>
                                            <?php if ($admin_item['is_active']): ?>
                                                <a href="admins.php?action=deactivate&id=<?php echo $admin_item['id']; ?>" 
                                                   class="action-btn delete" title="Deactivate"
                                                   onclick="return confirm('Deactivate this admin?')">
                                                    <i class="fas fa-user-slash"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="admins.php?action=activate&id=<?php echo $admin_item['id']; ?>" 
                                                   class="action-btn success" title="Activate"
                                                   onclick="return confirm('Activate this admin?')">
                                                    <i class="fas fa-user-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="edit_admin.php?id=<?php echo $admin_item['id']; ?>" 
                                               class="action-btn edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <a href="admins.php?action=delete&id=<?php echo $admin_item['id']; ?>" 
                                               class="action-btn delete" title="Delete"
                                               onclick="return confirm('Permanently delete this admin?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Security Notes -->
    <div class="card" style="background: var(--background-light);">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-shield-alt"></i> Security Guidelines</h3>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <h4><i class="fas fa-exclamation-triangle text-warning"></i> Important Notes</h4>
                    <ul style="margin-left: 20px;">
                        <li>Super Admins have full access to all system features</li>
                        <li>Camp Admins can only access data from their assigned camp</li>
                        <li>Never share admin credentials via email or messaging apps</li>
                        <li>Deactivated admins cannot log in but their data is preserved</li>
                        <li>Deleted admins are permanently removed from the system</li>
                    </ul>
                </div>
                <div class="form-group">
                    <h4><i class="fas fa-check-circle text-success"></i> Best Practices</h4>
                    <ul style="margin-left: 20px;">
                        <li>Use strong passwords (minimum 12 characters)</li>
                        <li>Assign minimal necessary permissions</li>
                        <li>Regularly review admin access</li>
                        <li>Deactivate unused accounts</li>
                        <li>Monitor last login times</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php';
ob_end
?>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#adminsTable').DataTable({
        "pageLength": 25,
        "order": [[0, 'desc']],
        "language": {
            "search": "Search admins:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "previous": "<i class='fas fa-chevron-left'></i>",
                "next": "<i class='fas fa-chevron-right'></i>"
            }
        }
    });
    
    // Show/hide camp field based on role
    $('#role').change(function() {
        const role = $(this).val();
        const $campField = $('#camp_id').closest('.form-group');
        
        if (role === 'superadmin') {
            $campField.hide();
            $('#camp_id').val('');
        } else {
            $campField.show();
        }
    });
    
    // Trigger change on page load
    $('#role').trigger('change');
    
    // Password strength indicator
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = checkPasswordStrength(password);
        
        // Update indicator
        const $indicator = $('#password').closest('.form-group').find('.password-strength');
        if (!$indicator.length) {
            $('<div class="password-strength" style="margin-top: 5px;"></div>')
                .insertAfter($(this));
        }
        
        updateStrengthIndicator(strength);
    });
    
    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        
        // Character variety checks
        if (/[a-z]/.test(password)) strength++; // lowercase
        if (/[A-Z]/.test(password)) strength++; // uppercase
        if (/[0-9]/.test(password)) strength++; // numbers
        if (/[^a-zA-Z0-9]/.test(password)) strength++; // special chars
        
        return Math.min(strength, 5); // Cap at 5
    }
    
    function updateStrengthIndicator(strength) {
        const $indicator = $('.password-strength');
        const colors = ['#c62828', '#f57c00', '#fbc02d', '#7cb342', '#388e3c'];
        const labels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
        
        let bars = '';
        for (let i = 0; i < 5; i++) {
            const active = i < strength;
            bars += `<div class="strength-bar ${active ? 'active' : ''}" 
                         style="background: ${active ? colors[strength - 1] : '#e0e0e0'}"></div>`;
        }
        
        $indicator.html(`
            <div style="display: flex; gap: 3px; margin-bottom: 5px;">
                ${bars}
            </div>
            <small style="color: ${colors[strength - 1] || '#757575'}">
                ${labels[strength - 1] || 'Very Weak'}
            </small>
        `);
    }
    
    // Add custom CSS
    $('<style>').text(`
        .current-user {
            background: rgba(255, 193, 7, 0.05) !important;
        }
        
        .badge-current {
            display: inline-block;
            padding: 2px 6px;
            background: #ffc107;
            color: #000;
            border-radius: 3px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 5px;
        }
        
        .table-actions .action-btn.success {
            background: rgba(46, 125, 50, 0.1);
            color: var(--success-color);
        }
        
        .table-actions .action-btn.success:hover {
            background: rgba(46, 125, 50, 0.2);
        }
        
        .strength-bar {
            height: 4px;
            flex: 1;
            border-radius: 2px;
            transition: background 0.3s ease;
        }
        
        .strength-bar.active {
            animation: pulse 1s infinite alternate;
        }
        
        @keyframes pulse {
            from { opacity: 1; }
            to { opacity: 0.7; }
        }
    `).appendTo('head');
});
</script>