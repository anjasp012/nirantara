<?php

use Livewire\Attributes\Layout;
use App\Models\Distribution;
use App\Models\Campaign;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component {
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';

    public $campaign_id;
    public $amount;
    public $recipient_name;
    public $distribution_date;
    public $description;
    public $file_path;

    public $search;
    public $selectedDistribution;

    public function destroy(Distribution $distribution): void
    {
        if ($distribution->file_path && file_exists(public_path('storage/' . $distribution->file_path))) {
            unlink(public_path('storage/' . $distribution->file_path));
        }

        $distribution->delete();

        $this->dispatch('toast', type: 'success', message: 'Laporan penyaluran berhasil dihapus ✅');
    }

    public function showDistribution(Distribution $distribution)
    {
        $this->selectedDistribution = $distribution;
        $this->dispatch('open-modal', id: 'modalDetail');
    }

    public function store()
    {
        $this->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'amount' => 'required|numeric',
            'recipient_name' => 'required|string',
            'distribution_date' => 'required|date',
            'description' => 'required|string',
            'file_path' => 'required|image|max:2048',
        ]);

        $path = $this->file_path->store('distributions', 'public');

        Distribution::create([
            'campaign_id' => $this->campaign_id,
            'amount' => $this->amount,
            'recipient_name' => $this->recipient_name,
            'distribution_date' => $this->distribution_date,
            'description' => $this->description,
            'file_path' => $path,
        ]);

        $this->reset(['campaign_id', 'amount', 'recipient_name', 'distribution_date', 'description', 'file_path']);
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Laporan penyaluran berhasil ditambahkan ✅']);
    }

    public function render()
    {
        $distributions = Distribution::with('campaign')
            ->when($this->search, function ($q) {
                $q->whereHas('campaign', function ($c) {
                    $c->where('title', 'like', '%' . $this->search . '%');
                })->orWhere('recipient_name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('distribution_date', 'desc')
            ->paginate(10);

        return view('pages.admin.distribusi.⚡index', [
            'distributions' => $distributions,
            'campaigns' => Campaign::where('status', 'active')->get(),
        ]);
    }
};
?>

<div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-dashboard  mb-4">
                <div class="card-body border-bottom">
                    <h6 class="fw-bold mb-0">Input Penyaluran Dana</h6>
                </div>
                <div class="card-body bg-light bg-opacity-50">
                    <form wire:submit.prevent="store">
                        <div class="mb-3" wire:ignore>
                            <label class="form-label small fw-bold text-uppercase opacity-75">Program Campaign</label>
                            <select wire:model="campaign_id"
                                class="form-select <?php $__errorArgs = ['campaign_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" x-init="new TomSelect($el, {
                                    plugins: ['dropdown_input'],
                                    placeholder: '-- Pilih Campaign --',
                                    allowEmptyOption: false,
                                })">
                                <option value="">-- Pilih Campaign --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <option value="<?php echo e($campaign->id); ?>"><?php echo e($campaign->title); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['campaign_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Nominal Disalurkan</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-end-0">Rp</span>
                                <input type="number" wire:model="amount"
                                    class="form-control border-start-0 <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="0">
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback text-danger d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Penerima Manfaat</label>
                            <input type="text" wire:model="recipient_name"
                                class="form-control rounded-3 <?php $__errorArgs = ['recipient_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Contoh: Warga Terdampak Banjir">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['recipient_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Tanggal Penyaluran</label>
                            <input type="date" wire:model="distribution_date"
                                class="form-control rounded-3 <?php $__errorArgs = ['distribution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['distribution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Kabar Terbaru</label>
                            <textarea wire:model="description" class="form-control rounded-3 <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                rows="4" placeholder="Ceritakan proses penyaluran dana..."></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Foto Dokumentasi</label>
                            <div class="p-3 bg-white rounded-3 border">
                                <input type="file" wire:model="file_path"
                                    class="form-control form-control-sm <?php $__errorArgs = ['file_path'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['file_path'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($file_path): ?>
                                    <div class="mt-3 text-center border p-2 rounded bg-light">
                                        <img src="<?php echo e($file_path->temporaryUrl()); ?>" class="img-fluid rounded"
                                            style="max-height: 120px;">
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div wire:loading wire:target="file_path" class="text-primary x-small mt-2">
                                    <div class="spinner-border spinner-border-sm me-1"></div> Mengunggah...
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-2 fw-bold rounded-pill shadow-sm">
                                <i class="bi bi-send-fill me-2 text-white"></i> Publikasikan Kabar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-dashboard">
                <div class="card-body border-bottom">
                    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3">
                        <div>
                            <h5 class="fw-bold mb-1">Riwayat Penyaluran</h5>
                            <p class="text-muted small mb-0">Daftar kabar terbaru penyaluran dana ke penerima manfaat.
                            </p>
                        </div>

                        <div class="position-relative">
                            <input type="text" class="form-control ps-5" placeholder="Cari penyaluran..."
                                wire:model.live.debounce.300ms="search" style="min-width: 250px;">
                            <i
                                class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-uppercase x-small fw-bold text-muted">
                                <th class="ps-4" style="width: 50px;">No</th>
                                <th>Program & Penerima</th>
                                <th class="text-end">Nominal</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <tr>
                                    <td class="ps-4 text-center text-muted small">
                                        <?php echo e($distributions->firstItem() + $index); ?>

                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark small"><?php echo e($dist->campaign->title); ?></div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dist->campaign->category): ?>
                                                <span
                                                    class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 border border-primary border-opacity-10"
                                                    style="font-size: 9px; font-weight: 600;">
                                                    <i class="bi bi-tag-fill me-1"></i>
                                                    <?php echo e($dist->campaign->category->name); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <div class="text-muted x-small">Penerima: <?php echo e($dist->recipient_name); ?></div>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        Rp <?php echo e(number_format($dist->amount, 0, ',', '.')); ?>

                                    </td>
                                    <td class="text-center small">
                                        <div class="fw-medium">
                                            <?php echo e(Carbon\Carbon::parse($dist->distribution_date)->translatedFormat('d M Y')); ?>

                                        </div>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button wire:click="showDistribution(<?php echo e($dist->id); ?>)"
                                                class="btn btn-sm btn-info text-white" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button wire:click="destroy(<?php echo e($dist->id); ?>)"
                                                wire:confirm="Anda yakin ingin menghapus data ini?"
                                                class="btn btn-sm btn-danger text-white" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                            Belum ada kabar penyaluran dana.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            Menampilkan <strong><?php echo e($distributions->firstItem()); ?></strong> -
                            <strong><?php echo e($distributions->lastItem()); ?></strong> dari
                            <strong><?php echo e($distributions->total()); ?></strong> penyaluran
                        </div>
                        <div>
                            <?php echo e($distributions->links()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedDistribution): ?>
                    <div class="modal-header border-bottom p-4">
                        <h5 class="modal-title fw-bold">Detail Penyaluran Dana</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-5">
                                <label class="form-label x-small fw-bold text-uppercase text-muted">Foto
                                    Dokumentasi</label>
                                <img src="<?php echo e($selectedDistribution->file_url); ?>"
                                    class="img-fluid rounded shadow-sm border" alt="Dokumentasi">
                            </div>
                            <div class="col-md-7">
                                <div class="mb-3">
                                    <label class="form-label x-small fw-bold text-uppercase text-muted">Nama
                                        Campaign</label>
                                    <h6 class="fw-bold mb-1 text-primary"><?php echo e($selectedDistribution->campaign->title); ?>

                                    </h6>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedDistribution->campaign->category): ?>
                                        <span
                                            class="badge bg-primary bg-opacity-10 text-primary x-small border border-primary border-opacity-10">
                                            <?php echo e($selectedDistribution->campaign->category->name); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label
                                            class="form-label x-small fw-bold text-uppercase text-muted">Penerima</label>
                                        <div class="fw-bold"><?php echo e($selectedDistribution->recipient_name); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <label
                                            class="form-label x-small fw-bold text-uppercase text-muted">Tanggal</label>
                                        <div class="fw-bold">
                                            <?php echo e(Carbon\Carbon::parse($selectedDistribution->distribution_date)->translatedFormat('d M Y')); ?>

                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label x-small fw-bold text-uppercase text-muted">Total
                                            Disalurkan</label>
                                        <h5 class="fw-bold text-primary mb-0">
                                            Rp <?php echo e(number_format($selectedDistribution->amount, 0, ',', '.')); ?>

                                        </h5>
                                    </div>
                                </div>

                                <label class="form-label x-small fw-bold text-uppercase text-muted">Keterangan /
                                    Kabar</label>
                                <div class="p-3 bg-light rounded border small">
                                    <?php echo nl2br(e($selectedDistribution->description)); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        .x-small {
            font-size: 0.7rem;
        }

        .object-fit-cover {
            object-fit: cover;
        }
    </style>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('open-modal', (event) => {
                    var modal = new bootstrap.Modal(document.getElementById(event.id));
                    modal.show();
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
</div>
<?php /**PATH C:\laragon\www\inisiatif\resources\views/pages/admin/distribusi/⚡index.blade.php ENDPATH**/ ?>