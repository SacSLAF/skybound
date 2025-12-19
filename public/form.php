<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/School.php';
require_once '../classes/Camp.php';
require_once '../classes/Student.php';

$database = new Database();
$school = new School($database);
$camp = new Camp($database);
$student = new Student($database);

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation (simplified - in production use proper CSRF tokens)
    session_start();

    // Validate school code
    $school_data = $school->getSchoolByCode($_POST['school_code']);

    if (!$school_data) {
        $error = "Invalid school code. Please check and try again.";
    } else {
        // Prepare student data
        $student_data = [
            'school_id' => $school_data['id'],
            'camp_id' => $school_data['camp_id'],
            'full_name' => htmlspecialchars($_POST['full_name']),
            'age' => intval($_POST['age']),
            'gender' => $_POST['gender'],
            'grade' => htmlspecialchars($_POST['grade']),
            'parent_name' => htmlspecialchars($_POST['parent_name']),
            'parent_phone' => htmlspecialchars($_POST['parent_phone']),
            'parent_email' => filter_var($_POST['parent_email'], FILTER_SANITIZE_EMAIL),
            'medical_info' => htmlspecialchars($_POST['medical_info']),
            'emergency_contact' => htmlspecialchars($_POST['emergency_contact']),
            'attendance_date' => $_POST['attendance_date']
        ];

        // Create student record
        $token = $student->create($student_data);

        if ($token) {
            $success = "Registration successful! Your submission ID: " . substr($token, 0, 10);
            // Clear form
            $_POST = [];
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"> 

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bound Project - Student Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-plane"></i>
                <h1>Sky Bound Project</h1>
            </div>
            <div class="tagline">Sri Lanka Air Force Educational Initiative</div>
        </div>

        <div class="form-wrapper">
            <div class="form-header">
                <h2><i class="fas fa-user-graduate"></i> Student Registration Form</h2>
                <p>Fill in the details below to register for the Sky Bound Project</p>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div class="alert-content">
                        <strong>Success!</strong> <?php echo $success; ?>
                        <div class="alert-subtext">Please keep your submission ID for future reference.</div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div class="alert-content">
                        <strong>Error!</strong> <?php echo $error; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="registrationForm">
                <div class="form-section">
                    <h3><i class="fas fa-school"></i> School Information</h3>
                    <div class="form-group">
                        <label for="school_code" class="required">
                            <i class="fas fa-code"></i> School Code
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-building input-icon"></i>
                            <input type="text" id="school_code" name="school_code" required
                                placeholder="Enter your assigned school code (e.g., SCH001001)"
                                value="<?php echo isset($_POST['school_code']) ? htmlspecialchars($_POST['school_code']) : ''; ?>">
                        </div>
                        <div class="input-hint">Check with your school coordinator for the correct code</div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Student Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name" class="required">
                                <i class="fas fa-user-circle"></i> Full Name
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-signature input-icon"></i>
                                <input type="text" id="full_name" name="full_name" required
                                    value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                    placeholder="Enter student's full name">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="age" class="required">
                                <i class="fas fa-birthday-cake"></i> Age
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-calendar-alt input-icon"></i>
                                <input type="number" id="age" name="age" min="5" max="18" required
                                    value="<?php echo isset($_POST['age']) ? $_POST['age'] : ''; ?>"
                                    placeholder="5-18 years">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender" class="required">
                                <i class="fas fa-venus-mars"></i> Gender
                            </label>
                            <div class="select-wrapper">
                                <i class="fas fa-user-friends input-icon"></i>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="grade" class="required">
                                <i class="fas fa-graduation-cap"></i> Grade/Class
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-chalkboard-teacher input-icon"></i>
                                <input type="text" id="grade" name="grade" required
                                    placeholder="e.g., Grade 10, Class 5"
                                    value="<?php echo isset($_POST['grade']) ? htmlspecialchars($_POST['grade']) : ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-users"></i> Parent/Guardian Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_name" class="required">
                                <i class="fas fa-user-tie"></i> Parent/Guardian Name
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="parent_name" name="parent_name" required
                                    value="<?php echo isset($_POST['parent_name']) ? htmlspecialchars($_POST['parent_name']) : ''; ?>"
                                    placeholder="Full name of parent/guardian">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="parent_phone" class="required">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-mobile-alt input-icon"></i>
                                <input type="tel" id="parent_phone" name="parent_phone" required
                                    value="<?php echo isset($_POST['parent_phone']) ? htmlspecialchars($_POST['parent_phone']) : ''; ?>"
                                    placeholder="07X XXX XXXX">
                                <div class="input-validation">
                                    <i class="fas fa-check validation-icon valid-icon"></i>
                                    <i class="fas fa-times validation-icon invalid-icon"></i>
                                </div>
                            </div>
                            <div class="input-hint">Format: 07X XXX XXXX</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_email">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-at input-icon"></i>
                                <input type="email" id="parent_email" name="parent_email"
                                    value="<?php echo isset($_POST['parent_email']) ? htmlspecialchars($_POST['parent_email']) : ''; ?>"
                                    placeholder="parent@example.com">
                                <div class="input-validation">
                                    <i class="fas fa-check validation-icon valid-icon"></i>
                                    <i class="fas fa-times validation-icon invalid-icon"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="emergency_contact" class="required">
                                <i class="fas fa-phone-alt"></i> Emergency Contact
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-exclamation-triangle input-icon"></i>
                                <input type="tel" id="emergency_contact" name="emergency_contact" required
                                    value="<?php echo isset($_POST['emergency_contact']) ? htmlspecialchars($_POST['emergency_contact']) : ''; ?>"
                                    placeholder="Emergency contact number">
                                <div class="input-validation">
                                    <i class="fas fa-check validation-icon valid-icon"></i>
                                    <i class="fas fa-times validation-icon invalid-icon"></i>
                                </div>
                            </div>
                            <div class="input-hint">Different from parent's number if possible</div>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-heartbeat"></i> Health & Safety Information</h3>
                    <div class="form-group">
                        <label for="medical_info">
                            <i class="fas fa-first-aid"></i> Medical Information
                        </label>
                        <div class="textarea-wrapper">
                            <i class="fas fa-file-medical-alt input-icon"></i>
                            <textarea id="medical_info" name="medical_info" rows="4"
                                placeholder="Any allergies, medical conditions, special needs, or medications (if none, leave blank)"><?php echo isset($_POST['medical_info']) ? htmlspecialchars($_POST['medical_info']) : ''; ?></textarea>
                        </div>
                        <div class="input-hint">Please include any information important for emergency situations</div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-calendar-check"></i> Program Details</h3>
                    <div class="form-group">
                        <label for="attendance_date" class="required">
                            <i class="fas fa-calendar-day"></i> Expected Attendance Date
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-calendar input-icon"></i>
                            <input type="date" id="attendance_date" name="attendance_date" required
                                value="<?php echo isset($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d'); ?>"
                                min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="input-hint">Select the date you plan to attend the program</div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="clearBtn">
                        <i class="fas fa-redo"></i> Clear Form
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Registration
                    </button>
                </div>

                <div class="form-footer">
                    <p><i class="fas fa-info-circle"></i> All fields marked with <span class="required-star">*</span> are required.</p>
                    <p><i class="fas fa-shield-alt"></i> Your information is protected and will only be used for program purposes.</p>
                </div>
            </form>
        </div>

        <div class="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-question-circle"></i> Need Help?</h4>
                    <p>Contact your school coordinator or call: <strong>011-123-4567</strong></p>
                </div>
                <div class="footer-section">
                    <h4><i class="fas fa-clock"></i> Support Hours</h4>
                    <p>Monday - Friday: 8:00 AM - 4:00 PM</p>
                </div>
                <div class="footer-section">
                    <h4><i class="fas fa-copyright"></i> Sky Bound Project 2025</h4>
                    <p>Sri Lanka Air Force Educational Initiative</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="assets/js/form-validation.js"></script>
</body>

</html>