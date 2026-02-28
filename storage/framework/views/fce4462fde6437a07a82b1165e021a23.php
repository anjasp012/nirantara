<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
?>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card-box border-0 shadow-sm">
                <div class="card-header-clean bg-white">
                    <h5 class="mb-0 fw-bold font-display">Edit Package </h5>
                    <a href="<?php echo e(route('admin.packages.index')); ?>" wire:navigate
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="p-4 pt-3">
                    <form wire:submit="save">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Thumbnail</label>
                                <div class="upload-zone position-relative border-2 border-dashed rounded-4 p-4 text-center bg-light"
                                    style="border-color: #E2E8F0 !important;">

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($newThumbnail): ?>
                                        <div class="position-relative d-inline-block">
                                            <img src="<?php echo e($newThumbnail->temporaryUrl()); ?>" class="rounded-3 shadow-sm"
                                                style="max-height: 200px; width: 100%; object-fit: cover;">
                                            <button type="button" x-on:click="$wire.set('newThumbnail', null)"
                                                class="btn btn-danger btn-sm rounded-circle position-absolute top-0 start-100 translate-middle shadow">
                                                <i class="bi bi-x small"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($thumbnail): ?>
                                            <div class="position-relative d-inline-block">
                                                <img src="<?php echo e(asset('storage/' . $thumbnail)); ?>"
                                                    class="rounded-3 shadow-sm"
                                                    style="max-height: 200px; width: 100%; object-fit: cover;">
                                                <div class="small text-muted mt-2">Current Image</div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="py-3" x-data="{ isUploading: false, progress: 0 }"
                                            x-on:livewire-upload-start="isUploading = true"
                                            x-on:livewire-upload-finish="isUploading = false"
                                            x-on:livewire-upload-error="isUploading = false"
                                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                                            <i class="bi bi-images fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                            <div class="fw-bold mb-1">Replace Image</div>
                                            <div class="small text-muted mb-3">PNG, JPG up to 1MB</div>
                                            <input type="file" wire:model="newThumbnail"
                                                class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer"
                                                style="cursor: pointer;">
                                            <span class="btn btn-dark rounded-pill px-4 btn-sm">Browse Files</span>
                                            <!-- Progress Bar -->
                                            <div x-show="isUploading" class="progress mt-3" style="height: 6px;">
                                                <div class="progress-bar bg-dark" role="progressbar"
                                                    :style="'width: ' + progress + '%'"></div>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['newThumbnail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Package
                                    Title</label>
                                <input type="text" wire:model.live="title"
                                    class="form-control rounded-3 py-2 bg-light border-0"
                                    placeholder="e.g. Nusa Penida Exclusive Trip">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">URL /
                                    Permalink</label>
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-light border-0 rounded-start-3 small text-muted pe-0"><?php echo e(rtrim(config('app.url'), '/')); ?>/packages/</span>
                                    <input type="text" wire:model="slug"
                                        class="form-control bg-light border-0 rounded-end-3 py-2 ps-1"
                                        placeholder="slug-url">
                                </div>
                                <div class="mt-1 small text-muted opacity-75">Your package is accessible at: <span
                                        class="text-dark"><?php echo e(rtrim(config('app.url'), '/')); ?>/packages/<span
                                            class="fw-bold"><?php echo e($slug ?: '...'); ?></span></span></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Price
                                    (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-3">$</span>
                                    <input type="number" step="0.01" wire:model="price"
                                        class="form-control bg-light border-0 rounded-end-3 py-2" placeholder="0.00">
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Duration</label>
                                <input type="text" wire:model="duration"
                                    class="form-control bg-light border-0 rounded-3 py-2"
                                    placeholder="e.g. 3 Days 2 Nights">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['duration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-12" wire:ignore>
                                <label
                                    class="form-label fw-bold small text-muted text-uppercase mb-1">Description</label>
                                <div x-data="{ content: <?php if ((object) ('description') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'->value()); ?>')<?php echo e('description'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'); ?>')<?php endif; ?> }" x-init="tinymce.init({
                                    target: $refs.tinymce,
                                    plugins: 'image link lists media paste autoresize',
                                    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image | removeformat',
                                    paste_data_images: true,
                                    height: 400,
                                    image_advtab: true,
                                    image_title: true,
                                    automatic_uploads: true,
                                    file_picker_types: 'image',
                                    setup: function(editor) {
                                        editor.on('blur change', function(e) {
                                            content = editor.getContent();
                                        });
                                        editor.on('init', function(e) {
                                            if (content) {
                                                editor.setContent(content);
                                            }
                                        });
                                        $watch('content', function(newValue) {
                                            if (newValue !== editor.getContent()) {
                                                editor.setContent(newValue || '');
                                            }
                                        });
                                    }
                                });">
                                    <textarea x-ref="tinymce" class="form-control bg-light border-0 rounded-3 py-2"></textarea>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" wire:model="is_active"
                                        id="isActive">
                                    <label class="form-check-label fw-bold small text-muted text-uppercase"
                                        for="isActive">Set as Active</label>
                                </div>
                            </div>

                            <div class="col-md-12 pt-3">
                                <button type="submit" class="btn btn-dark rounded-pill px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-gear me-2"></i> Update Package
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/366f5661.blade.php ENDPATH**/ ?>