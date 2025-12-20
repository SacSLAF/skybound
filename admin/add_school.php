<?php
ob_start();
$page_title = 'Add New School';
require_once 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $success = false;

    // Validate form data
    $required_fields = ['name', 'code', 'camp_id'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required.";
        }
    }

    // Check if school code already exists
    if (!empty($_POST['code'])) {
        $existing_school = $school->getSchoolByCode($_POST['code']);
        if ($existing_school) {
            $errors[] = "School code already exists. Please use a different code.";
        }
    }

    // Validate camp exists
    if (!empty($_POST['camp_id'])) {
        $camp_data = $camp->getCampById($_POST['camp_id']);
        if (!$camp_data) {
            $errors[] = "Selected camp does not exist.";
        }
    }

    // If no errors, proceed with creation
    if (empty($errors)) {
        $school_data = [
            'camp_id' => $_POST['camp_id'],
            'name' => htmlspecialchars($_POST['name']),
            'code' => strtoupper($_POST['code']),
            'address' => htmlspecialchars($_POST['address'] ?? ''),
            'principal_name' => htmlspecialchars($_POST['principal_name'] ?? ''),
            'principal_phone' => htmlspecialchars($_POST['principal_phone'] ?? ''),
            'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL)
        ];

        // Create school
        if ($school->create($school_data)) {
            $success = true;
            $_SESSION['success_message'] = "School added successfully!";

            // Clear form if needed
            if (!isset($_POST['add_another'])) {
                header('Location: schools.php');
                exit();
            } else {
                // Clear POST data for adding another
                $_POST = [];
            }
        } else {
            $errors[] = "Failed to add school. Please try again.";
        }
    }
}

// Get all camps for dropdown
$all_camps = $camp->getAllCamps();
?>

<div class="content-area">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> Add New School</h3>
            <a href="schools.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Schools
            </a>
        </div>

        <div class="card-body">
            <?php if (isset($success) && $success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div class="alert-content">
                        <strong>Success!</strong> School has been added successfully.
                    </div>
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

            <form method="POST" action="" id="addSchoolForm" class="form-container">
                <!-- School Information Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <i class="fas fa-school"></i>
                        <h3>School Information</h3>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label required">
                                <i class="fas fa-building"></i> School Name
                            </label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                placeholder="Enter full school name" required>
                            <div class="form-help">Official name of the school as per records</div>
                        </div>

                        <div class="form-group">
                            <label for="code" class="form-label required">
                                <i class="fas fa-code"></i> School Code
                            </label>
                            <input type="text" id="code" name="code" class="form-control"
                                value="<?php echo htmlspecialchars($_POST['code'] ?? ''); ?>"
                                placeholder="e.g., SCH001001" required maxlength="20">
                            <div class="form-help">
                                Unique identifier for the school. Format: SCH + camp code + sequence (e.g., SCH001001)
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="camp_id" class="form-label required">
                            <i class="fas fa-campground"></i> Associated Camp
                        </label>
                        <select id="camp_id" name="camp_id" class="form-control" required>
                            <option value="">Select Camp</option>
                            <?php foreach ($all_camps as $camp_item): ?>
                                <option value="<?php echo $camp_item['id']; ?>"
                                    <?php echo ($_POST['camp_id'] ?? '') == $camp_item['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($camp_item['name']); ?> (<?php echo $camp_item['code']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-help">Select the Air Force camp where this school is located</div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Address
                        </label>
                        <textarea id="address" name="address" class="form-control"
                            placeholder="Full school address" rows="3"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        <div class="form-help">Complete address including city and district</div>
                    </div>
                </div>

                <!-- Principal Information Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <i class="fas fa-user-tie"></i>
                        <h3>Principal Information</h3>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="principal_name" class="form-label">
                                <i class="fas fa-user"></i> Principal Name
                            </label>
                            <input type="text" id="principal_name" name="principal_name" class="form-control"
                                value="<?php echo htmlspecialchars($_POST['principal_name'] ?? ''); ?>"
                                placeholder="Full name of principal">
                        </div>

                        <div class="form-group">
                            <label for="principal_phone" class="form-label">
                                <i class="fas fa-phone"></i> Principal Phone
                            </label>
                            <input type="tel" id="principal_phone" name="principal_phone" class="form-control"
                                value="<?php echo htmlspecialchars($_POST['principal_phone'] ?? ''); ?>"
                                placeholder="Phone number">
                            <div class="form-help">Format: 07X XXX XXXX</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> School Email
                        </label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            placeholder="school@example.com">
                        <div class="form-help">Official email address of the school</div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" name="add_another" value="1" class="btn btn-secondary">
                        <i class="fas fa-plus-circle"></i> Save & Add Another
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save School
                    </button>
                    <a href="schools.php" class="btn btn-danger">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>

            <!-- School Code Generator -->
            <div class="card" style="margin-top: 30px; background: var(--background-light);">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-lightbulb"></i> School Code Generator</h3>
                </div>
                <div class="card-body">
                    <p>Need help generating a school code? Use our automatic code generator.</p>

                    <div class="form-row" style="margin-bottom: 15px;">
                        <div class="form-group">
                            <label class="form-label">Select Camp</label>
                            <select id="campSelect" class="form-control">
                                <option value="">Select a camp</option>
                                <?php foreach ($all_camps as $camp_item): ?>
                                    <option value="<?php echo $camp_item['code']; ?>">
                                        <?php echo htmlspecialchars($camp_item['name']); ?> (<?php echo $camp_item['code']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Sequence Number</label>
                            <input type="number" id="sequenceNumber" class="form-control" value="1" min="1" max="999">
                            <div class="form-help">Number within the camp (1-999)</div>
                        </div>

                        <div class="form-group" style="align-self: flex-end;">
                            <button type="button" id="generateCode" class="btn btn-primary">
                                <i class="fas fa-cogs"></i> Generate Code
                            </button>
                        </div>
                    </div>

                    <div id="codeResult" style="display: none;">
                        <div class="alert alert-success" style="margin: 0;">
                            <i class="fas fa-check-circle"></i>
                            <div class="alert-content">
                                <strong>Generated Code:</strong>
                                <div style="font-family: monospace; font-size: 1.2rem; margin: 5px 0;">
                                    <span id="generatedCode"></span>
                                </div>
                                <small>Copy this code to the School Code field above.</small>
                            </div>
                            <button type="button" id="copyCode" class="btn btn-sm btn-success">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                    </div>

                    <div class="form-help" style="margin-top: 15px;">
                        <strong>School Code Format:</strong> SCH + Camp Code + 3-digit sequence number<br>
                        <strong>Example:</strong> For camp code "CBY" and sequence 1 → "SCHCBY001"
                    </div>
                </div>
            </div>

            <!-- Recent Schools -->
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history"></i> Recently Added Schools</h3>
                </div>
                <div class="card-body">
                    <?php
                    // Get 5 most recent schools
                    $database->query("
                        SELECT s.*, c.name as camp_name 
                        FROM schools s 
                        LEFT JOIN camps c ON s.camp_id = c.id 
                        ORDER BY s.created_at DESC 
                        LIMIT 5
                    ");
                    $recent_schools = $database->resultSet();

                    if (empty($recent_schools)): ?>
                        <div class="empty-state">
                            <i class="fas fa-school-circle-exclamation"></i>
                            <p>No schools have been added yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>School Name</th>
                                        <th>Code</th>
                                        <th>Camp</th>
                                        <th>Principal</th>
                                        <th>Students</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_schools as $recent): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($recent['name']); ?></strong><br>
                                                <small class="text-muted">ID: <?php echo $recent['id']; ?></small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-active"><?php echo $recent['code']; ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($recent['camp_name']); ?></td>
                                            <td><?php echo htmlspecialchars($recent['principal_name'] ?? 'N/A'); ?></td>
                                            <td>
                                                <div class="text-center">
                                                    <span class="stat-number" style="font-size: 1rem;">
                                                        <?php echo $recent['student_count']; ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($recent['created_at'])); ?><br>
                                                <small><?php echo date('h:i A', strtotime($recent['created_at'])); ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="schools.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-list"></i> View All Schools
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php';
ob_end_flush();
?>

<script>
    $(document).ready(function() {
        // School code generator
        $('#generateCode').click(function() {
            const campCode = $('#campSelect').val();
            const sequence = $('#sequenceNumber').val();

            if (!campCode) {
                alert('Please select a camp first.');
                $('#campSelect').focus();
                return;
            }

            if (!sequence || sequence < 1 || sequence > 999) {
                alert('Please enter a valid sequence number between 1 and 999.');
                $('#sequenceNumber').focus();
                return;
            }

            // Format sequence as 3-digit number
            const formattedSequence = sequence.toString().padStart(3, '0');
            const generatedCode = 'SCH' + campCode + formattedSequence;

            // Display result
            $('#generatedCode').text(generatedCode);
            $('#codeResult').show();

            // Auto-scroll to result
            $('html, body').animate({
                scrollTop: $('#codeResult').offset().top - 100
            }, 500);
        });

        // Copy code to clipboard
        $('#copyCode').click(function() {
            const code = $('#generatedCode').text();
            navigator.clipboard.writeText(code).then(() => {
                const $btn = $(this);
                const originalHtml = $btn.html();

                $btn.html('<i class="fas fa-check"></i> Copied!');
                $btn.prop('disabled', true);

                setTimeout(() => {
                    $btn.html(originalHtml);
                    $btn.prop('disabled', false);
                }, 2000);
            }).catch(err => {
                alert('Failed to copy code: ' + err);
            });
        });

        // Auto-fill school code field when clicking generated code
        $(document).on('click', '#generatedCode', function() {
            const code = $(this).text();
            $('#code').val(code);

            // Show success message
            const $alert = $('<div class="alert alert-success" style="margin-top: 10px;">' +
                '<i class="fas fa-check-circle"></i> ' +
                '<strong>Code applied!</strong> The generated code has been copied to the School Code field.' +
                '</div>');

            $('#code').after($alert);
            setTimeout(() => $alert.fadeOut().remove(), 3000);
        });

        // Auto-generate code when camp is selected in main form
        $('#camp_id').change(function() {
            if ($(this).val() && !$('#code').val()) {
                const selectedCamp = $(this).find('option:selected').text();
                const campCodeMatch = selectedCamp.match(/\(([A-Z]+)\)/);

                if (campCodeMatch) {
                    const campCode = campCodeMatch[1];

                    // Get next available sequence for this camp
                    $.ajax({
                        url: 'ajax/get_next_school_sequence.php',
                        method: 'POST',
                        data: {
                            camp_code: campCode
                        },
                        success: function(response) {
                            try {
                                const data = JSON.parse(response);
                                if (data.success && data.next_sequence) {
                                    const nextCode = 'SCH' + campCode + data.next_sequence.toString().padStart(3, '0');
                                    $('#code').val(nextCode);
                                    $('#sequenceNumber').val(data.next_sequence);
                                    $('#campSelect').val(campCode);
                                }
                            } catch (e) {
                                console.error('Error parsing response:', e);
                            }
                        },
                        error: function() {
                            console.log('Could not fetch next sequence. Using default.');
                        }
                    });
                }
            }
        });

        // Form validation
        $('#addSchoolForm').submit(function(e) {
            let valid = true;
            const $form = $(this);

            // Check required fields
            $form.find('.required').each(function() {
                const $input = $(this).find('input, select, textarea');
                if ($input.length && !$input.val().trim()) {
                    $input.addClass('invalid');
                    shakeElement($input);
                    valid = false;
                } else {
                    $input.removeClass('invalid');
                }
            });

            // Validate school code format
            const schoolCode = $('#code').val();
            if (schoolCode && !/^SCH[A-Z]{3}\d{3}$/.test(schoolCode)) {
                $('#code').addClass('invalid');
                showToast('error', 'School code should be in format: SCH + 3 letters + 3 digits (e.g., SCHCBY001)');
                valid = false;
            }

            // Validate email if provided
            const email = $('#email').val();
            if (email && !isValidEmail(email)) {
                $('#email').addClass('invalid');
                showToast('error', 'Please enter a valid email address.');
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                showToast('error', 'Please fix the errors in the form.');
                return false;
            }

            // Show loading state
            $form.find('button[type="submit"]').addClass('loading');
            return true;
        });

        // Phone number formatting
        $('#principal_phone').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');

            if (value.length > 0) {
                if (value.length <= 3) {
                    value = value;
                } else if (value.length <= 6) {
                    value = value.slice(0, 3) + ' ' + value.slice(3);
                } else if (value.length <= 10) {
                    value = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6);
                } else {
                    value = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
                }
            }

            $(this).val(value);
        });

        // Helper functions
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function shakeElement(element) {
            element.css('animation', 'none');
            setTimeout(() => {
                element.css('animation', 'shake 0.5s ease-in-out');
            }, 10);

            setTimeout(() => {
                element.css('animation', '');
            }, 600);
        }

        function showToast(type, message) {
            // Create toast element
            const toast = $(`
            <div class="toast toast-${type}">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `);

            // Add to page
            $('.content-area').prepend(toast);

            // Animate in
            setTimeout(() => toast.addClass('show'), 10);

            // Remove after 5 seconds
            setTimeout(() => {
                toast.removeClass('show');
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        // Add shake animation
        $('<style>').text(`
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .invalid {
            border-color: #c62828 !important;
            background-color: #ffebee;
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
    `).appendTo('head');
    });
</script>