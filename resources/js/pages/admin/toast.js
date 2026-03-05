window.showToast = function(type, message) {
    var toastEl = document.getElementById('liveToast');
    if (!toastEl) return;

    var toastIconContainer = document.getElementById('toastIconContainer');
    var toastIcon = document.getElementById('toastIcon');
    var toastTitle = document.getElementById('toastTitle');
    var toastBody = document.getElementById('toastBody');

    // Admin theme styling for toast
    // Clean white background with left border accent
    var styles = {
        success: { border: '4px solid #10B981', iconBg: '#ECFDF5', icon: 'bi-check-circle-fill', iconColor: '#10B981', title: 'Success' },
        error: { border: '4px solid #EF4444', iconBg: '#FEF2F2', icon: 'bi-x-circle-fill', iconColor: '#EF4444', title: 'Error' },
        warning: { border: '4px solid #F59E0B', iconBg: '#FFFBEB', icon: 'bi-exclamation-triangle-fill', iconColor: '#F59E0B', title: 'Warning' },
        info: { border: '4px solid #3B82F6', iconBg: '#EFF6FF', icon: 'bi-info-circle-fill', iconColor: '#3B82F6', title: 'Information' }
    };

    var style = styles[type] || styles.info;

    toastEl.style.borderLeft = style.border;
    toastEl.style.backgroundColor = '#ffffff';
    toastIconContainer.style.backgroundColor = style.iconBg;
    toastIconContainer.style.color = style.iconColor;

    // Reset classes and apply new
    toastIcon.className = 'bi ' + style.icon + ' fs-4';

    toastTitle.style.color = '#1f2937';
    toastTitle.textContent = style.title;

    toastBody.style.color = '#6b7280';
    toastBody.textContent = message;

    var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 5000 });
    toast.show();
};

document.addEventListener('livewire:initialized', () => {
    Livewire.on('toast', (event) => {
        let payload = event;
        if (Array.isArray(event)) {
            payload = event[0];
        }

        if (payload && payload.message) {
            window.showToast(payload.type || 'success', payload.message);
        }
    });
});
