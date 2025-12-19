// Admin Panel JavaScript
$(document).ready(function() {
    // Sidebar toggle
    $('.sidebar-toggle').click(function() {
        $('.sidebar').toggleClass('active');
        $('.main-content').toggleClass('sidebar-active');
    });
    
    // Close sidebar when clicking outside on mobile
    $(document).click(function(event) {
        if ($(window).width() <= 992) {
            if (!$(event.target).closest('.sidebar').length && 
                !$(event.target).closest('.sidebar-toggle').length && 
                $('.sidebar').hasClass('active')) {
                $('.sidebar').removeClass('active');
            }
        }
    });
    
    // Update page title based on active menu
    function updatePageTitle() {
        const activeLink = $('.sidebar-nav a.active');
        if (activeLink.length) {
            const pageTitle = activeLink.find('span').text();
            $('#page-title').text(pageTitle);
        }
    }
    updatePageTitle();
    
    // Notification bell click
    $('.btn-notification').click(function() {
        alert('Notifications feature will be available in the next update.');
    });
    
    // Form validation
    $('form').submit(function() {
        const requiredFields = $(this).find('.required');
        let valid = true;
        
        requiredFields.each(function() {
            const $field = $(this).find('input, select, textarea');
            if ($field.length && !$field.val().trim()) {
                $field.addClass('invalid');
                shakeElement($field);
                valid = false;
            } else {
                $field.removeClass('invalid');
            }
        });
        
        if (!valid) {
            showToast('error', 'Please fill in all required fields.');
            return false;
        }
        
        // Show loading state
        $(this).find('button[type="submit"]').addClass('loading');
        return true;
    });
    
    // Real-time form validation
    $('.form-control').on('blur', function() {
        if ($(this).hasClass('required') && !$(this).val().trim()) {
            $(this).addClass('invalid');
        } else {
            $(this).removeClass('invalid');
            if ($(this).val().trim()) {
                $(this).addClass('valid');
            }
        }
    });
    
    // Phone number formatting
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
    
    // Confirmation for delete actions
    $('a[href*="delete"], .action-btn.delete').click(function(e) {
        if (!confirm('Are you sure you want to delete this item?\nThis action cannot be undone.')) {
            e.preventDefault();
            return false;
        }
    });
    
    // Bulk actions confirmation
    $('.bulk-form').submit(function(e) {
        const action = $(this).find('select[name="bulk_action"]').val();
        const selectedCount = $(this).find('input[name="selected_students[]"]:checked').length;
        
        if (!action) {
            e.preventDefault();
            showToast('error', 'Please select a bulk action.');
            return false;
        }
        
        if (selectedCount === 0) {
            e.preventDefault();
            showToast('error', 'Please select at least one item.');
            return false;
        }
        
        if (action === 'deactivate' || action === 'delete') {
            if (!confirm(`Are you sure you want to ${action} ${selectedCount} item(s)?`)) {
                e.preventDefault();
                return false;
            }
        }
    });
    
    // Select all checkbox
    $('#selectAll').click(function() {
        $('.student-checkbox').prop('checked', this.checked);
    });
    
    // Tooltips
    $('[title]').tooltip({
        placement: 'top',
        trigger: 'hover'
    });
    
    // Auto-refresh dashboard every 5 minutes
    if ($('#page-title').text() === 'Dashboard') {
        setTimeout(() => {
            location.reload();
        }, 300000); // 5 minutes
    }
});

// Utility Functions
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

function shakeElement(element) {
    element.css('animation', 'none');
    setTimeout(() => {
        element.css('animation', 'shake 0.5s ease-in-out');
    }, 10);
    
    setTimeout(() => {
        element.css('animation', '');
    }, 600);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Add CSS for toast notifications
$('<style>').text(`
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
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
`).appendTo('head');