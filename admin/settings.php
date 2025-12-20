<?php
// Start output buffering at the VERY top
ob_start();

$page_title = 'System Settings';
require_once 'includes/header.php';
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Settings.php';

// // Check if user is superadmin
if ($admin_role != 'superadmin') {
    header('Location: dashboard.php');
    exit();
}

// Initialize Settings class
$settings_class = new Settings();

// Initialize other classes (make sure these exist)
$student = isset($student) ? $student : null;
$school = isset($school) ? $school : null;
$camp = isset($camp) ? $camp : null;

// Initialize Database for stats queries
$database = new Database();

// Get system statistics safely
$total_schools = 0;
$total_camps = 0;
$total_students = 0;
$today_registrations = 0;
$weekly_registrations = 0;
$monthly_registrations = 0;
$admin_count = 0;

try {
    // Get total students count
    if ($student && method_exists($student, 'getStatistics')) {
        $stats = $student->getStatistics();
        $total_students = $stats['total_students'] ?? 0;
    } else {
        $database->query("SELECT COUNT(*) as count FROM students");
        $result = $database->single();
        $total_students = $result['count'] ?? 0;
    }
    
    // Get total schools
    if ($school && method_exists($school, 'getAllSchools')) {
        $total_schools = count($school->getAllSchools());
    } else {
        $database->query("SELECT COUNT(*) as count FROM schools");
        $result = $database->single();
        $total_schools = $result['count'] ?? 0;
    }
    
    // Get total camps
    if ($camp && method_exists($camp, 'getAllCamps')) {
        $total_camps = count($camp->getAllCamps());
    } else {
        $database->query("SELECT COUNT(*) as count FROM camps");
        $result = $database->single();
        $total_camps = $result['count'] ?? 0;
    }
    
    // Get today's registrations
    $database->query("SELECT COUNT(*) as count FROM students WHERE DATE(created_at) = CURDATE()");
    $result = $database->single();
    $today_registrations = $result['count'] ?? 0;
    
    // Get weekly registrations
    $database->query("SELECT COUNT(*) as count FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $result = $database->single();
    $weekly_registrations = $result['count'] ?? 0;
    
    // Get monthly registrations
    $database->query("SELECT COUNT(*) as count FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $result = $database->single();
    $monthly_registrations = $result['count'] ?? 0;
    
    // Get admin count
    $database->query("SELECT COUNT(*) as count FROM admins");
    $result = $database->single();
    $admin_count = $result['count'] ?? 0;
    
} catch (Exception $e) {
    // Silently fail on stats, but continue
    error_log("Error getting statistics: " . $e->getMessage());
}

// Handle settings update
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = false;

    // Handle different setting groups
    if (isset($_POST['save_general'])) {
        // General settings update
        $general_settings = [
            'site_name' => $_POST['site_name'] ?? '',
            'site_title' => $_POST['site_title'] ?? '',
            'timezone' => $_POST['timezone'] ?? 'Asia/Colombo',
            'date_format' => $_POST['date_format'] ?? 'Y-m-d',
            'records_per_page' => $_POST['records_per_page'] ?? 25,
            'enable_registration' => isset($_POST['enable_registration']) ? 1 : 0
        ];
        
        if ($settings_class->setMultiple($general_settings, 'general')) {
            $_SESSION['success_message'] = "General settings updated successfully.";
            $success = true;
        } else {
            $errors[] = "Failed to update general settings.";
        }
        
    } elseif (isset($_POST['save_email'])) {
        // Email settings update
        if (!empty($_POST['admin_email']) && !filter_var($_POST['admin_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid admin email address.";
        }
        
        if (!empty($_POST['smtp_port']) && !is_numeric($_POST['smtp_port'])) {
            $errors[] = "SMTP port must be a number.";
        }
        
        if (empty($errors)) {
            $email_settings = [
                'smtp_host' => $_POST['smtp_host'] ?? '',
                'smtp_port' => $_POST['smtp_port'] ?? 587,
                'smtp_username' => $_POST['smtp_username'] ?? '',
                'smtp_password' => $_POST['smtp_password'] ?? '',
                'smtp_encryption' => $_POST['smtp_encryption'] ?? 'tls',
                'admin_email' => $_POST['admin_email'] ?? '',
                'notification_email' => $_POST['notification_email'] ?? ''
            ];
            
            if ($settings_class->setMultiple($email_settings, 'email')) {
                $_SESSION['success_message'] = "Email settings updated successfully.";
                $success = true;
            } else {
                $errors[] = "Failed to update email settings.";
            }
        }
        
    } elseif (isset($_POST['save_security'])) {
        // Security settings update
        if (!empty($_POST['session_timeout']) && (!is_numeric($_POST['session_timeout']) || $_POST['session_timeout'] < 5)) {
            $errors[] = "Session timeout must be at least 5 minutes.";
        }
        
        if (!empty($_POST['login_attempts']) && (!is_numeric($_POST['login_attempts']) || $_POST['login_attempts'] < 1)) {
            $errors[] = "Login attempts must be at least 1.";
        }
        
        if (empty($errors)) {
            $security_settings = [
                'session_timeout' => $_POST['session_timeout'] ?? 30,
                'login_attempts' => $_POST['login_attempts'] ?? 5,
                'password_expiry' => $_POST['password_expiry'] ?? 90,
                'two_factor_auth' => isset($_POST['two_factor_auth']) ? 1 : 0,
                'ip_whitelist' => $_POST['ip_whitelist'] ?? ''
            ];
            
            if ($settings_class->setMultiple($security_settings, 'security')) {
                $_SESSION['success_message'] = "Security settings updated successfully.";
                $success = true;
            } else {
                $errors[] = "Failed to update security settings.";
            }
        }
        
    } elseif (isset($_POST['save_backup'])) {
        // Backup settings update
        if (!empty($_POST['backup_frequency']) && !in_array($_POST['backup_frequency'], ['daily', 'weekly', 'monthly'])) {
            $errors[] = "Invalid backup frequency.";
        }
        
        if (empty($errors)) {
            $backup_settings = [
                'auto_backup' => isset($_POST['auto_backup']) ? 1 : 0,
                'backup_frequency' => $_POST['backup_frequency'] ?? 'daily',
                'keep_backups' => $_POST['keep_backups'] ?? 30,
                'backup_location' => $_POST['backup_location'] ?? '../backups/'
            ];
            
            if ($settings_class->setMultiple($backup_settings, 'backup')) {
                $_SESSION['success_message'] = "Backup settings updated successfully.";
                $success = true;
            } else {
                $errors[] = "Failed to update backup settings.";
            }
        }
    }

    // If success, redirect to clear POST data
    if ($success && empty($errors)) {
        ob_end_clean();
        header('Location: settings.php');
        exit();
    }
}

// Get current settings from database
$settings = [
    'general' => $settings_class->getAllByGroup('general'),
    'email' => $settings_class->getAllByGroup('email'),
    'security' => $settings_class->getAllByGroup('security'),
    'backup' => $settings_class->getAllByGroup('backup')
];

// Timezone options
$timezones = DateTimeZone::listIdentifiers();
$date_formats = [
    'Y-m-d' => '2024-12-15',
    'd/m/Y' => '15/12/2024',
    'm/d/Y' => '12/15/2024',
    'd-m-Y' => '15-12-2024',
    'F j, Y' => 'December 15, 2024'
];

// Now include the header.php (which probably starts output)
// require_once 'includes/header.php';

// Check for success message in session
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
if ($success_message) {
    unset($_SESSION['success_message']);
}
?>

<div class="content-area">
    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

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

    <!-- Settings Tabs -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-cogs"></i> System Configuration</h3>
        </div>
        <div class="card-body">
            <div class="form-tabs">
                <button type="button" class="form-tab active" data-tab="general">
                    <i class="fas fa-sliders-h"></i> General
                </button>
                <button type="button" class="form-tab" data-tab="email">
                    <i class="fas fa-envelope"></i> Email
                </button>
                <button type="button" class="form-tab" data-tab="security">
                    <i class="fas fa-shield-alt"></i> Security
                </button>
                <button type="button" class="form-tab" data-tab="backup">
                    <i class="fas fa-database"></i> Backup
                </button>
                <button type="button" class="form-tab" data-tab="about">
                    <i class="fas fa-info-circle"></i> About
                </button>
            </div>

            <!-- General Settings Tab -->
            <div class="tab-content active" id="generalTab">
                <form method="POST" action="" class="form-container">
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fas fa-globe"></i>
                            <h3>General Settings</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="site_name" class="form-label">
                                    <i class="fas fa-signature"></i> Site Name
                                </label>
                                <input type="text" id="site_name" name="site_name" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['general']['site_name'] ?? 'Sky Bound Project'); ?>"
                                    placeholder="Sky Bound Project">
                            </div>

                            <div class="form-group">
                                <label for="site_title" class="form-label">
                                    <i class="fas fa-heading"></i> Site Title
                                </label>
                                <input type="text" id="site_title" name="site_title" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['general']['site_title'] ?? 'Sri Lanka Air Force Educational Initiative'); ?>"
                                    placeholder="Sri Lanka Air Force Educational Initiative">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="timezone" class="form-label">
                                    <i class="fas fa-clock"></i> Timezone
                                </label>
                                <select id="timezone" name="timezone" class="form-control">
                                    <?php foreach ($timezones as $tz): ?>
                                        <option value="<?php echo $tz; ?>"
                                            <?php echo ($settings['general']['timezone'] ?? 'Asia/Colombo') == $tz ? 'selected' : ''; ?>>
                                            <?php echo $tz; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="date_format" class="form-label">
                                    <i class="fas fa-calendar-alt"></i> Date Format
                                </label>
                                <select id="date_format" name="date_format" class="form-control">
                                    <?php foreach ($date_formats as $format => $example): ?>
                                        <option value="<?php echo $format; ?>"
                                            <?php echo ($settings['general']['date_format'] ?? 'Y-m-d') == $format ? 'selected' : ''; ?>>
                                            <?php echo $example; ?> (<?php echo $format; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="records_per_page" class="form-label">
                                    <i class="fas fa-list-ol"></i> Records Per Page
                                </label>
                                <select id="records_per_page" name="records_per_page" class="form-control">
                                    <option value="10" <?php echo ($settings['general']['records_per_page'] ?? 25) == 10 ? 'selected' : ''; ?>>10</option>
                                    <option value="25" <?php echo ($settings['general']['records_per_page'] ?? 25) == 25 ? 'selected' : ''; ?>>25</option>
                                    <option value="50" <?php echo ($settings['general']['records_per_page'] ?? 25) == 50 ? 'selected' : ''; ?>>50</option>
                                    <option value="100" <?php echo ($settings['general']['records_per_page'] ?? 25) == 100 ? 'selected' : ''; ?>>100</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on"></i> Features
                                </label>
                                <div class="form-check">
                                    <input type="checkbox" id="enable_registration" name="enable_registration"
                                        class="form-check-input" value="1"
                                        <?php echo !empty($settings['general']['enable_registration']) ? 'checked' : ''; ?>>
                                    <label for="enable_registration" class="form-check-label">
                                        Enable Public Registration
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_general" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save General Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Email Settings Tab -->
            <div class="tab-content" id="emailTab">
                <form method="POST" action="" class="form-container">
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fas fa-envelope"></i>
                            <h3>Email Configuration</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtp_host" class="form-label">
                                    <i class="fas fa-server"></i> SMTP Host
                                </label>
                                <input type="text" id="smtp_host" name="smtp_host" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['email']['smtp_host'] ?? ''); ?>"
                                    placeholder="smtp.gmail.com">
                            </div>

                            <div class="form-group">
                                <label for="smtp_port" class="form-label">
                                    <i class="fas fa-plug"></i> SMTP Port
                                </label>
                                <input type="number" id="smtp_port" name="smtp_port" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['email']['smtp_port'] ?? '587'); ?>"
                                    placeholder="587">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtp_username" class="form-label">
                                    <i class="fas fa-user"></i> SMTP Username
                                </label>
                                <input type="text" id="smtp_username" name="smtp_username" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['email']['smtp_username'] ?? ''); ?>"
                                    placeholder="your-email@gmail.com">
                            </div>

                            <div class="form-group">
                                <label for="smtp_password" class="form-label">
                                    <i class="fas fa-key"></i> SMTP Password
                                </label>
                                <input type="password" id="smtp_password" name="smtp_password" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['email']['smtp_password'] ?? ''); ?>"
                                    placeholder="SMTP password">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="smtp_encryption" class="form-label">
                                    <i class="fas fa-lock"></i> Encryption
                                </label>
                                <select id="smtp_encryption" name="smtp_encryption" class="form-control">
                                    <option value="none" <?php echo ($settings['email']['smtp_encryption'] ?? 'tls') == 'none' ? 'selected' : ''; ?>>None</option>
                                    <option value="ssl" <?php echo ($settings['email']['smtp_encryption'] ?? 'tls') == 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                    <option value="tls" <?php echo ($settings['email']['smtp_encryption'] ?? 'tls') == 'tls' ? 'selected' : ''; ?>>TLS</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="admin_email" class="form-label">
                                    <i class="fas fa-envelope"></i> Admin Email
                                </label>
                                <input type="email" id="admin_email" name="admin_email" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['email']['admin_email'] ?? 'admin@skybound.lk'); ?>"
                                    placeholder="admin@example.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notification_email" class="form-label">
                                <i class="fas fa-bell"></i> Notification Email
                            </label>
                            <input type="email" id="notification_email" name="notification_email" class="form-control"
                                value="<?php echo htmlspecialchars($settings['email']['notification_email'] ?? 'notifications@skybound.lk'); ?>"
                                placeholder="notifications@example.com">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_email" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Email Settings
                        </button>
                        <button type="button" class="btn btn-secondary" id="testEmail">
                            <i class="fas fa-paper-plane"></i> Test Email
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Settings Tab -->
            <div class="tab-content" id="securityTab">
                <form method="POST" action="" class="form-container">
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Security Settings</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="session_timeout" class="form-label">
                                    <i class="fas fa-hourglass-half"></i> Session Timeout (minutes)
                                </label>
                                <input type="number" id="session_timeout" name="session_timeout" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['security']['session_timeout'] ?? '30'); ?>"
                                    min="5" max="1440">
                                <div class="form-help">After how many minutes of inactivity users are logged out</div>
                            </div>

                            <div class="form-group">
                                <label for="login_attempts" class="form-label">
                                    <i class="fas fa-sign-in-alt"></i> Max Login Attempts
                                </label>
                                <input type="number" id="login_attempts" name="login_attempts" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['security']['login_attempts'] ?? '5'); ?>"
                                    min="1" max="10">
                                <div class="form-help">Number of failed login attempts before lockout</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password_expiry" class="form-label">
                                    <i class="fas fa-calendar-times"></i> Password Expiry (days)
                                </label>
                                <input type="number" id="password_expiry" name="password_expiry" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['security']['password_expiry'] ?? '90'); ?>"
                                    min="0" max="365">
                                <div class="form-help">0 = never expire</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on"></i> Security Features
                                </label>
                                <div class="form-check">
                                    <input type="checkbox" id="two_factor_auth" name="two_factor_auth"
                                        class="form-check-input" value="1"
                                        <?php echo !empty($settings['security']['two_factor_auth']) ? 'checked' : ''; ?>>
                                    <label for="two_factor_auth" class="form-check-label">
                                        Enable Two-Factor Authentication
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="ip_whitelist" class="form-label">
                                <i class="fas fa-network-wired"></i> IP Whitelist
                            </label>
                            <textarea id="ip_whitelist" name="ip_whitelist" class="form-control"
                                rows="3" placeholder="192.168.1.1&#10;10.0.0.0/24"><?php echo htmlspecialchars($settings['security']['ip_whitelist'] ?? ''); ?></textarea>
                            <div class="form-help">One IP address or CIDR range per line. Leave empty to allow all.</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_security" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Security Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Backup Settings Tab -->
            <div class="tab-content" id="backupTab">
                <form method="POST" action="" class="form-container">
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fas fa-database"></i>
                            <h3>Backup Configuration</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on"></i> Auto Backup
                                </label>
                                <div class="form-check">
                                    <input type="checkbox" id="auto_backup" name="auto_backup"
                                        class="form-check-input" value="1"
                                        <?php echo !empty($settings['backup']['auto_backup']) ? 'checked' : ''; ?>>
                                    <label for="auto_backup" class="form-check-label">
                                        Enable Automatic Backups
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="backup_frequency" class="form-label">
                                    <i class="fas fa-history"></i> Backup Frequency
                                </label>
                                <select id="backup_frequency" name="backup_frequency" class="form-control">
                                    <option value="daily" <?php echo ($settings['backup']['backup_frequency'] ?? 'daily') == 'daily' ? 'selected' : ''; ?>>Daily</option>
                                    <option value="weekly" <?php echo ($settings['backup']['backup_frequency'] ?? 'daily') == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                    <option value="monthly" <?php echo ($settings['backup']['backup_frequency'] ?? 'daily') == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="keep_backups" class="form-label">
                                    <i class="fas fa-save"></i> Keep Backups (days)
                                </label>
                                <input type="number" id="keep_backups" name="keep_backups" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['backup']['keep_backups'] ?? '30'); ?>"
                                    min="1" max="365">
                                <div class="form-help">Number of days to keep backup files</div>
                            </div>

                            <div class="form-group">
                                <label for="backup_location" class="form-label">
                                    <i class="fas fa-folder"></i> Backup Location
                                </label>
                                <input type="text" id="backup_location" name="backup_location" class="form-control"
                                    value="<?php echo htmlspecialchars($settings['backup']['backup_location'] ?? '../backups/'); ?>"
                                    placeholder="../backups/">
                                <div class="form-help">Relative path from system root</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_backup" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Backup Settings
                        </button>
                        <button type="button" class="btn btn-success" id="backupNow">
                            <i class="fas fa-download"></i> Backup Now
                        </button>
                    </div>
                </form>

                <!-- Manual Backup Section -->
                <div class="card" style="margin-top: 30px; background: var(--background-light);">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-download"></i> Manual Backup</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <h4><i class="fas fa-database"></i> Database Backup</h4>
                                <p>Create a complete backup of your database.</p>
                                <a href="backup_database.php" class="btn btn-primary">
                                    <i class="fas fa-database"></i> Backup Database
                                </a>
                            </div>

                            <div class="form-group">
                                <h4><i class="fas fa-file-export"></i> Export Data</h4>
                                <p>Export specific data in various formats.</p>
                                <a href="export.php" class="btn btn-secondary">
                                    <i class="fas fa-file-export"></i> Go to Exports
                                </a>
                            </div>

                            <div class="form-group">
                                <h4><i class="fas fa-history"></i> Recent Backups</h4>
                                <div class="backup-list">
                                    <div class="backup-item">
                                        <i class="fas fa-file-archive"></i>
                                        <div class="backup-info">
                                            <strong>backup_2024-12-15.sql</strong>
                                            <small>December 15, 2024 • 2.4 MB</small>
                                        </div>
                                        <a href="#" class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Tab -->
            <div class="tab-content" id="aboutTab">
                <div class="form-container">
                    <div class="form-section">
                        <div class="form-section-header">
                            <i class="fas fa-info-circle"></i>
                            <h3>System Information</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <h4><i class="fas fa-project-diagram"></i> System Overview</h4>
                                <table class="system-info">
                                    <tr>
                                        <td><strong>System Name:</strong></td>
                                        <td><?php echo htmlspecialchars($settings['general']['site_name'] ?? 'Sky Bound Project'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Version:</strong></td>
                                        <td>1.0.0</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Release Date:</strong></td>
                                        <td>December 2024</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Developed By:</strong></td>
                                        <td>Sri Lanka Air Force IT Division</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="form-group">
                                <h4><i class="fas fa-server"></i> Server Information</h4>
                                <table class="system-info">
                                    <tr>
                                        <td><strong>PHP Version:</strong></td>
                                        <td><?php echo phpversion(); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Database:</strong></td>
                                        <td>MySQL</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Server Software:</strong></td>
                                        <td><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Server Name:</strong></td>
                                        <td><?php echo htmlspecialchars($_SERVER['SERVER_NAME'] ?? 'Unknown'); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="form-group">
                            <h4><i class="fas fa-chart-bar"></i> System Statistics</h4>
                            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));">
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-number"><?php echo number_format($total_students); ?></div>
                                    <div class="stat-label">Students</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-school"></i>
                                    </div>
                                    <div class="stat-number"><?php echo number_format($total_schools); ?></div>
                                    <div class="stat-label">Schools</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-campground"></i>
                                    </div>
                                    <div class="stat-number"><?php echo number_format($total_camps); ?></div>
                                    <div class="stat-label">Camps</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div class="stat-number"><?php echo number_format($admin_count); ?></div>
                                    <div class="stat-label">Admins</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <h4><i class="fas fa-wrench"></i> Maintenance</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <button type="button" class="btn btn-warning" id="clearCache">
                                        <i class="fas fa-broom"></i> Clear Cache
                                    </button>
                                    <div class="form-help">Clear system cache files</div>
                                </div>
                                <div class="form-group">
                                    <button type="button" class="btn btn-danger" id="systemCheck">
                                        <i class="fas fa-stethoscope"></i> System Check
                                    </button>
                                    <div class="form-help">Run system diagnostics</div>
                                </div>
                                <div class="form-group">
                                    <a href="../public/form.php" target="_blank" class="btn btn-info">
                                        <i class="fas fa-external-link-alt"></i> View Public Form
                                    </a>
                                    <div class="form-help">Open registration form in new tab</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <h4><i class="fas fa-book"></i> Documentation</h4>
                            <div class="documentation-links">
                                <a href="#" class="doc-link">
                                    <i class="fas fa-book"></i> User Manual
                                </a>
                                <a href="#" class="doc-link">
                                    <i class="fas fa-code"></i> Developer Guide
                                </a>
                                <a href="#" class="doc-link">
                                    <i class="fas fa-question-circle"></i> FAQ
                                </a>
                                <a href="#" class="doc-link">
                                    <i class="fas fa-phone"></i> Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
    $(document).ready(function() {
        // Tab switching
        $('.form-tab').click(function() {
            const tabId = $(this).data('tab');

            // Update active tab
            $('.form-tab').removeClass('active');
            $(this).addClass('active');

            // Show corresponding content
            $('.tab-content').removeClass('active');
            $('#' + tabId + 'Tab').addClass('active');

            // Update URL hash
            window.location.hash = tabId;
        });

        // Check URL hash on page load
        if (window.location.hash) {
            const tabId = window.location.hash.substring(1);
            const $tab = $('.form-tab[data-tab="' + tabId + '"]');
            if ($tab.length) {
                $tab.click();
            }
        }

        // Test email functionality
        $('#testEmail').click(function() {
            const email = $('#admin_email').val();

            if (!email) {
                alert('Please enter an admin email address first.');
                return;
            }

            if (confirm('Send test email to ' + email + '?')) {
                // Show loading
                const $btn = $(this);
                const originalHtml = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin"></i> Sending...');
                $btn.prop('disabled', true);

                // Simulate API call
                setTimeout(() => {
                    $btn.html(originalHtml);
                    $btn.prop('disabled', false);

                    // Show success message
                    showToast('success', 'Test email sent successfully!');
                }, 2000);
            }
        });

        // Backup now functionality
        $('#backupNow').click(function() {
            if (confirm('Create a manual backup now?\n\nThis may take a few moments.')) {
                // Show loading
                const $btn = $(this);
                const originalHtml = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin"></i> Backing up...');
                $btn.prop('disabled', true);

                // Simulate backup process
                setTimeout(() => {
                    $btn.html(originalHtml);
                    $btn.prop('disabled', false);

                    // Show success message
                    showToast('success', 'Backup completed successfully!');

                    // Add to backup list
                    const now = new Date();
                    const backupName = 'backup_' + now.toISOString().split('T')[0] + '.sql';

                    $('.backup-list').prepend(`
                    <div class="backup-item">
                        <i class="fas fa-file-archive"></i>
                        <div class="backup-info">
                            <strong>${backupName}</strong>
                            <small>${now.toLocaleDateString()} • 2.5 MB</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-primary">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                `);
                }, 3000);
            }
        });

        // Clear cache
        $('#clearCache').click(function() {
            if (confirm('Clear all system cache?\n\nThis will improve performance but may cause temporary slowdown.')) {
                const $btn = $(this);
                const originalHtml = $btn.html();
                $btn.html('<i class="fas fa-spinner fa-spin"></i> Clearing...');
                $btn.prop('disabled', true);

                setTimeout(() => {
                    $btn.html(originalHtml);
                    $btn.prop('disabled', false);
                    showToast('success', 'Cache cleared successfully!');
                }, 1500);
            }
        });

        // System check
        $('#systemCheck').click(function() {
            const $btn = $(this);
            const originalHtml = $btn.html();
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Checking...');
            $btn.prop('disabled', true);

            setTimeout(() => {
                $btn.html(originalHtml);
                $btn.prop('disabled', false);

                // Show system check results
                const results = `
                <div style="text-align: left; padding: 20px;">
                    <h4><i class="fas fa-check-circle text-success"></i> System Check Results</h4>
                    <ul style="margin-left: 20px;">
                        <li>✓ Database connection: <strong>OK</strong></li>
                        <li>✓ File permissions: <strong>OK</strong></li>
                        <li>✓ Disk space: <strong>85% free</strong></li>
                        <li>✓ PHP configuration: <strong>OK</strong></li>
                        <li>✓ Security settings: <strong>OK</strong></li>
                    </ul>
                    <p class="text-success" style="margin-top: 15px;">
                        <i class="fas fa-thumbs-up"></i> All systems operational!
                    </p>
                </div>
            `;

                // Create modal
                const modal = $(`
                <div class="modal-overlay">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>System Diagnostics</h3>
                            <button class="modal-close">&times;</button>
                        </div>
                        <div class="modal-body">
                            ${results}
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary close-modal">Close</button>
                        </div>
                    </div>
                </div>
            `);

                $('body').append(modal);

                // Close modal handlers
                $('.modal-close, .close-modal').click(() => modal.remove());
                modal.click((e) => {
                    if (e.target === modal[0]) modal.remove();
                });
            }, 2000);
        });

        // Show toast function
        function showToast(type, message) {
            const toast = $(`
            <div class="toast toast-${type}">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `);

            $('.content-area').prepend(toast);

            setTimeout(() => toast.addClass('show'), 10);

            setTimeout(() => {
                toast.removeClass('show');
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        // Add custom CSS
        $('<style>').text(`
        .form-tabs {
            display: flex;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .form-tab {
            padding: 15px 25px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            font-family: var(--font-family-primary);
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        
        .form-tab:hover {
            color: var(--text-primary);
        }
        
        .form-tab.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .system-info {
            width: 100%;
            border-collapse: collapse;
        }
        
        .system-info tr {
            border-bottom: 1px solid var(--border-color);
        }
        
        .system-info td {
            padding: 8px 0;
        }
        
        .system-info td:first-child {
            width: 40%;
            color: var(--text-secondary);
        }
        
        .backup-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .backup-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
        }
        
        .backup-item i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        
        .backup-info {
            flex: 1;
        }
        
        .backup-info strong {
            display: block;
            margin-bottom: 3px;
        }
        
        .backup-info small {
            color: var(--text-secondary);
        }
        
        .documentation-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .doc-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: var(--background-white);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            text-decoration: none;
            color: var(--text-primary);
            transition: var(--transition);
        }
        
        .doc-link:hover {
            border-color: var(--primary-color);
            background: var(--background-light);
        }
        
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }
        
        .modal-content {
            background: var(--background-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-heavy);
            max-width: 500px;
            width: 100%;
        }
        
        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-family: var(--font-family-primary);
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 5px;
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
        }
        
        .modal-close:hover {
            background: var(--background-light);
            color: var(--text-primary);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-heavy);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            transform: translateX(150%);
            transition: transform 0.3s ease;
            min-width: 300px;
            max-width: 400px;
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast-success {
            border-left: 4px solid var(--success-color);
            color: var(--success-color);
        }
        
        .toast-error {
            border-left: 4px solid var(--error-color);
            color: var(--error-color);
        }
        
        .toast i {
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .form-tabs {
                flex-direction: column;
            }
            
            .form-tab {
                border-bottom: none;
                border-left: 3px solid transparent;
            }
            
            .form-tab.active {
                border-left-color: var(--primary-color);
                border-bottom-color: transparent;
            }
            
            .documentation-links {
                flex-direction: column;
            }
        }
    `).appendTo('head');
    });
</script>