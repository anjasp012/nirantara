document.addEventListener('livewire:initialized', () => {
    window.showToast = function(type, message) {
        var toastEl = document.getElementById('liveToast');
        var toastIconContainer = document.getElementById('toastIconContainer');
        var toastIcon = document.getElementById('toastIcon');
        var toastTitle = document.getElementById('toastTitle');
        var toastBody = document.getElementById('toastBody');

        // Define Styles
        var styles = {
            success: { bg: '#ECFDF5', iconBg: '#10B981', icon: 'bi-check-lg', color: '#047857', title: 'Success' },
            error: { bg: '#FEF2F2', iconBg: '#EF4444', icon: 'bi-x-lg', color: '#991B1B', title: 'Error' },
            warning: { bg: '#FFFBEB', iconBg: '#F59E0B', icon: 'bi-exclamation-triangle', color: '#92400E', title: 'Warning' },
            info: { bg: '#EFF6FF', iconBg: '#3B82F6', icon: 'bi-info-circle', color: '#1E40AF', title: 'Information' }
        };

        var style = styles[type] || styles.info;

        toastEl.style.backgroundColor = style.bg;
        toastIconContainer.style.backgroundColor = style.iconBg;
        toastIcon.className = 'bi ' + style.icon + ' text-white';
        toastTitle.style.color = style.color;
        toastTitle.textContent = style.title;
        toastBody.textContent = message;

        var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 5000 });
        toast.show();
    };

    Livewire.on('toast', ({ type, message }) => {
        window.showToast(type, message);
    });
});
