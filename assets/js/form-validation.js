$(document).ready(function() {
    // Initialize toastr
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "5000",
        "extendedTimeOut": "2000"
    };

    // Phone validation pattern
    const phonePattern = /^[\+]?[0-9\s\-\(\)]{10,}$/;
    
    // Email validation pattern
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Real-time validation
    $('#parent_phone, #emergency_contact').on('input', function() {
        validatePhoneField($(this));
    });

    $('#parent_email').on('input', function() {
        validateEmailField($(this));
    });

    // Clear form button
    $('#clearBtn').on('click', function() {
        if (confirm('Are you sure you want to clear all form data?')) {
            $('#registrationForm')[0].reset();
            resetValidationIcons();
            toastr.info('Form cleared successfully.');
        }
    });

    // Form submission validation
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            // Show loading state
            const submitBtn = $(this).find('button[type="submit"]');
            submitBtn.addClass('loading').prop('disabled', true);
            
            // Submit form after short delay for UX
            setTimeout(() => {
                this.submit();
            }, 1000);
        }
    });

    // Set minimum date for attendance
    const today = new Date().toISOString().split('T')[0];
    $('#attendance_date').attr('min', today);

    // Functions
    function validatePhoneField($field) {
        const value = $field.val().trim();
        const $validIcon = $field.siblings('.input-validation').find('.valid-icon');
        const $invalidIcon = $field.siblings('.input-validation').find('.invalid-icon');
        
        if (!value) {
            resetValidationIcons($field);
            return false;
        }
        
        if (phonePattern.test(value)) {
            $validIcon.css('opacity', '1');
            $invalidIcon.css('opacity', '0');
            $field.removeClass('invalid').addClass('valid');
            return true;
        } else {
            $validIcon.css('opacity', '0');
            $invalidIcon.css('opacity', '1');
            $field.removeClass('valid').addClass('invalid');
            return false;
        }
    }

    function validateEmailField($field) {
        const value = $field.val().trim();
        const $validIcon = $field.siblings('.input-validation').find('.valid-icon');
        const $invalidIcon = $field.siblings('.input-validation').find('.invalid-icon');
        
        if (!value) {
            resetValidationIcons($field);
            return true; // Email is optional
        }
        
        if (emailPattern.test(value)) {
            $validIcon.css('opacity', '1');
            $invalidIcon.css('opacity', '0');
            $field.removeClass('invalid').addClass('valid');
            return true;
        } else {
            $validIcon.css('opacity', '0');
            $invalidIcon.css('opacity', '1');
            $field.removeClass('valid').addClass('invalid');
            return false;
        }
    }

    function validateForm() {
        let isValid = true;
        const errors = [];

        // Validate required fields
        const requiredFields = [
            { id: 'school_code', name: 'School Code' },
            { id: 'full_name', name: 'Full Name' },
            { id: 'age', name: 'Age' },
            { id: 'gender', name: 'Gender' },
            { id: 'grade', name: 'Grade' },
            { id: 'parent_name', name: 'Parent Name' },
            { id: 'parent_phone', name: 'Phone Number' },
            { id: 'emergency_contact', name: 'Emergency Contact' },
            { id: 'attendance_date', name: 'Attendance Date' }
        ];

        requiredFields.forEach(field => {
            const $field = $('#' + field.id);
            const value = $field.val().trim();
            
            if (!value) {
                isValid = false;
                errors.push(`${field.name} is required`);
                $field.addClass('invalid');
                shakeField($field);
            } else {
                $field.removeClass('invalid');
            }
        });

        // Validate age range
        const age = parseInt($('#age').val());
        if (age < 5 || age > 18) {
            isValid = false;
            errors.push('Age must be between 5 and 18 years');
            shakeField($('#age'));
        }

        // Validate phone numbers
        if (!validatePhoneField($('#parent_phone'))) {
            isValid = false;
            errors.push('Please enter a valid phone number');
        }

        if (!validatePhoneField($('#emergency_contact'))) {
            isValid = false;
            errors.push('Please enter a valid emergency contact number');
        }

        // Validate email if provided
        const emailValue = $('#parent_email').val().trim();
        if (emailValue && !validateEmailField($('#parent_email'))) {
            isValid = false;
            errors.push('Please enter a valid email address');
        }

        // Show errors if any
        if (!isValid) {
            const errorMessage = errors.join('<br>');
            toastr.error(errorMessage, 'Please fix the following errors:');
            
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.invalid').first().offset().top - 100
            }, 500);
        }

        return isValid;
    }

    function resetValidationIcons($field = null) {
        if ($field) {
            $field.siblings('.input-validation').find('.validation-icon').css('opacity', '0');
            $field.removeClass('valid invalid');
        } else {
            $('.validation-icon').css('opacity', '0');
            $('input, select, textarea').removeClass('valid invalid');
        }
    }

    function shakeField($field) {
        $field.css('animation', 'none');
        setTimeout(() => {
            $field.css('animation', 'shake 0.5s ease-in-out');
        }, 10);
        
        setTimeout(() => {
            $field.css('animation', '');
        }, 600);
    }

    // Add shake animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .invalid {
            border-color: #c62828 !important;
            background-color: #ffebee;
        }
        .valid {
            border-color: #2e7d32 !important;
        }
    `;
    document.head.appendChild(style);

    // Auto-format phone numbers
    $('input[type="tel"]').on('input', function() {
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

    // Focus on first field
    $('#school_code').focus();
});