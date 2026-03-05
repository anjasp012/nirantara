<div class="toast-container position-fixed bottom-0 end-0 p-4" style="z-index: 2000">
    <div id="liveToast" class="toast border-0 rounded-4 shadow-lg overflow-hidden" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex align-items-center p-3" id="toastContent">
            <div class="flex-shrink-0 me-3">
                <div id="toastIconContainer" class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;">
                    <i id="toastIcon" class="bi"></i>
                </div>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold fs-6 mb-0" id="toastTitle">Notification</div>
                <div class="small fw-medium" id="toastBody"></div>
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@push('scripts')
    @if (session('toast'))
        <script data-navigate-once>
            document.addEventListener('livewire:navigated', () => {
                setTimeout(() => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('{{ session('toast')['type'] }}', '{{ session('toast')['message'] }}');
                    }
                }, 100);
            }, {
                once: true
            });

            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('{{ session('toast')['type'] }}', '{{ session('toast')['message'] }}');
                    }
                }, 100);
            });
        </script>
    @endif
@endpush
