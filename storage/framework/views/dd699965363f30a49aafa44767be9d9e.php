<?php

use Livewire\Attributes\Layout;
use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component {
    use WithFileUploads;

    // General Settings
    public $website_name;
    public $website_description;
    public $whatsapp_number;
    public $footer_text;
    public $logo;
    public $current_logo;

    // Tripay Settings
    public $tripay_merchant_code;
    public $tripay_api_key;
    public $tripay_private_key;
    public $tripay_mode = 'sandbox';

    // WhaCenter Settings
    public $whacenter_api_key;
    public $whacenter_device_id;

    public function mount()
    {
        // General
        $this->website_name = Setting::get('website_name', 'Inisiatif Kebaikan');
        $this->website_description = Setting::get('website_description', 'Platform donasi terpercaya.');
        $this->whatsapp_number = Setting::get('whatsapp_number', '628123456789');
        $this->footer_text = Setting::get('footer_text', '© 2024 Inisiatif Kebaikan. All rights reserved.');
        $this->current_logo = Setting::get('logo');

        // Tripay
        $this->tripay_merchant_code = Setting::get('tripay_merchant_code');
        $this->tripay_api_key = Setting::get('tripay_api_key');
        $this->tripay_private_key = Setting::get('tripay_private_key');
        $this->tripay_mode = Setting::get('tripay_mode', 'sandbox');

        // WhaCenter
        $this->whacenter_api_key = Setting::get('whacenter_api_key');
        $this->whacenter_device_id = Setting::get('whacenter_device_id');
    }

    public function save()
    {
        // General
        Setting::set('website_name', $this->website_name);
        Setting::set('website_description', $this->website_description);
        Setting::set('whatsapp_number', $this->whatsapp_number);
        Setting::set('footer_text', $this->footer_text);

        // Tripay
        Setting::set('tripay_merchant_code', $this->tripay_merchant_code);
        Setting::set('tripay_api_key', $this->tripay_api_key);
        Setting::set('tripay_private_key', $this->tripay_private_key);
        Setting::set('tripay_mode', $this->tripay_mode);

        // WhaCenter
        Setting::set('whacenter_api_key', $this->whacenter_api_key);
        Setting::set('whacenter_device_id', $this->whacenter_device_id);

        if ($this->logo) {
            $path = $this->logo->store('settings', 'public');
            Setting::set('logo', $path);
            $this->current_logo = $path;
        }

        $this->dispatch('toast', type: 'success', message: 'Pengaturan berhasil disimpan ✅');
    }

    public function render()
    {
        return view('pages.admin.settings.⚡index');
    }
};
?>

<div>
    <div class="card card-dashboard border-0">
        <div class="card-body p-0">
            <ul class="nav nav-pills p-3 bg-white border-bottom gap-2" id="settingsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 fw-bold" id="general-tab" data-bs-toggle="tab"
                        data-bs-target="#general" type="button" role="tab">
                        <i class="bi bi-gear me-2"></i>Umum
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-bold" id="tripay-tab" data-bs-toggle="tab"
                        data-bs-target="#tripay" type="button" role="tab">
                        <i class="bi bi-credit-card me-2"></i>Tripay (Payment)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 fw-bold" id="whatsapp-tab" data-bs-toggle="tab"
                        data-bs-target="#whatsapp" type="button" role="tab">
                        <i class="bi bi-whatsapp me-2"></i>WhaCenter (Notif)
                    </button>
                </li>
            </ul>

            <form wire:submit.prevent="save">
                <div class="tab-content p-4" id="settingsTabContent">
                    <!-- General Settings -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Logo Website</label>
                                <div class="d-flex align-items-center gap-4 border p-3 rounded-4 mb-2 bg-light">
                                    <img src="<?php echo e($current_logo ? asset('storage/' . $current_logo) : asset('assets/images/logo.png')); ?>"
                                        class="rounded bg-white p-2" style="max-height: 50px;">
                                    <input type="file" wire:model="logo"
                                        class="form-control form-control-sm border-0 bg-transparent">
                                </div>
                                <small class="text-muted">Rekomendasi ukuran: 200x50px (PNG Transparan)</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Nama Website</label>
                                <input type="text" wire:model="website_name" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Nomor WhatsApp (CS)</label>
                                <input type="text" wire:model="whatsapp_number" class="form-control"
                                    placeholder="628xxx">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Deskripsi Meta (SEO)</label>
                                <textarea wire:model="website_description" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Teks Footer</label>
                                <input type="text" wire:model="footer_text" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Tripay Settings -->
                    <div class="tab-pane fade" id="tripay" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Merchant Code</label>
                                <input type="text" wire:model="tripay_merchant_code" class="form-control"
                                    placeholder="Txxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Mode Environment</label>
                                <select wire:model="tripay_mode" class="form-select">
                                    <option value="sandbox">Sandbox (Testing)</option>
                                    <option value="production">Production (Live)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">API Key</label>
                                <input type="password" wire:model="tripay_api_key" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Private Key</label>
                                <input type="password" wire:model="tripay_private_key" class="form-control">
                            </div>
                        </div>
                        <div class="alert alert-info mt-4 border-0 bg-opacity-10 mb-0">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Dapatkan kredensial di dashboard Tripay Anda pada menu <strong>Akun > Pengaturan
                                API</strong>.
                        </div>
                    </div>

                    <!-- WhaCenter Settings -->
                    <div class="tab-pane fade" id="whatsapp" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">API Key WhaCenter</label>
                                <input type="password" wire:model="whacenter_api_key" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Device ID</label>
                                <input type="text" wire:model="whacenter_device_id" class="form-control"
                                    placeholder="Masukan Device ID Aktif">
                            </div>
                        </div>
                        <div class="alert alert-success mt-4 border-0 bg-opacity-10 mb-0">
                            <i class="bi bi-whatsapp me-2"></i>
                            Gunakan WhaCenter untuk mengirim notifikasi otomatis ke donatur maupun admin.
                        </div>
                    </div>
                </div>

                <div
                    class="card-footer bg-white border-top p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check me-1"></i> Data sensitif disimpan dengan aman di database.
                    </div>
                    <button type="submit" class="btn btn-primary px-5 fw-bold">
                        <span wire:loading.remove><i class="bi bi-save me-2"></i> Simpan Semua Pengaturan</span>
                        <span wire:loading>
                            <div class="spinner-border spinner-border-sm me-2"></div>Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0  mt-4 border-start border-4 border-info">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Informasi Sistem</h6>
                <p class="small text-muted mb-0">Versi: 1.0.0-beta | Lisensi: Enterprise Edition | Support:
                    support@inisiatif.org</p>
            </div>
            <i class="bi bi-cpu fs-2 text-info opacity-25"></i>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\inisiatif\resources\views/pages/admin/settings/⚡index.blade.php ENDPATH**/ ?>