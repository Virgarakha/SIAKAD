// Helper functions for DataTable and general UI interactions

/**
 * Show page overlay (loading indicator)
 */
function showPageOverlay() {
    let overlay = document.getElementById('page-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'page-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        overlay.innerHTML = `
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        `;
        document.body.appendChild(overlay);
    } else {
        overlay.style.display = 'flex';
    }
}

/**
 * Hide page overlay
 */
function hidePageOverlay() {
    const overlay = document.getElementById('page-overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

/**
 * Handle AJAX errors
 */
function handleAjaxError(response) {
    hidePageOverlay();

    let errorMessage = 'Terjadi kesalahan pada server';
    let errorTitle = 'Error';

    if (response.responseJSON) {
        if (response.responseJSON.message) {
            errorMessage = response.responseJSON.message;
        }
        if (response.responseJSON.errors) {
            const errors = response.responseJSON.errors;
            errorMessage = Object.values(errors).flat().join('<br>');
        }
    } else if (response.statusText) {
        errorMessage = response.statusText;
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: errorTitle,
            html: errorMessage,
            icon: 'error',
            confirmButtonText: 'Tutup',
            customClass: {
                confirmButton: 'btn btn-primary',
            },
        });
    } else {
        alert(errorTitle + ': ' + errorMessage);
    }
}

/**
 * Fill form with data
 */
function fillForm(form, data, exceptFields = {}) {
    form.find('input, select, textarea').each(function() {
        const field = $(this);
        const name = field.attr('name');

        if (!name || exceptFields[name]) return;

        // Handle different input types
        if (field.is(':checkbox')) {
            field.prop('checked', data[name] == 1 || data[name] === true);
        } else if (field.is(':radio')) {
            field.prop('checked', field.val() == data[name]);
        } else if (field.is('select') && field.data('plugin') === 'select-2') {
            // Handle select2
            if (data[name]) {
                const option = new Option(data[name].label || data[name], data[name].value || data[name], true, true);
                field.append(option).trigger('change');
            }
        } else {
            field.val(data[name] || '');
        }
    });
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Format date from database (ISO string to readable format)
 */
function formatDateFromDatabase(dateString) {
    if (!dateString) return '-';

    const date = new Date(dateString);
    const options = {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };

    return date.toLocaleDateString('id-ID', options);
}

/**
 * Format date to database format
 */
function formatDateToDatabase(dateString) {
    if (!dateString) return null;

    const date = new Date(dateString);
    return date.toISOString().slice(0, 19).replace('T', ' ');
}

/**
 * Format number to Indonesian currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

/**
 * Format number with thousand separator
 */
function formatNumber(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}

// Export functions to global scope
window.showPageOverlay = showPageOverlay;
window.hidePageOverlay = hidePageOverlay;
window.handleAjaxError = handleAjaxError;
window.fillForm = fillForm;
window.debounce = debounce;
window.formatDateFromDatabase = formatDateFromDatabase;
window.formatDateToDatabase = formatDateToDatabase;
window.formatCurrency = formatCurrency;
window.formatNumber = formatNumber;
