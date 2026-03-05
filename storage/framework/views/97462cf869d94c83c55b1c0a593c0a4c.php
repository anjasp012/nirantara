<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Destination;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
?>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card-box border-0 shadow-sm">
                <div class="card-header-clean bg-white">
                    <h5 class="mb-0 fw-bold font-display">Edit Destination</h5>
                    <a href="<?php echo e(route('admin.destinations.index')); ?>" wire:navigate
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="p-4 pt-3">
                    <form wire:submit="save">
                        <div class="row g-4">
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Destination
                                    Image</label>
                                <div class="position-relative">
                                    <div class="d-flex align-items-center gap-4 p-4 rounded-4 border-2 border-dashed bg-light"
                                        style="border-color: #cbd5e1 !important; transition: all 0.2s ease;"
                                        x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                        x-on:livewire-upload-finish="isUploading = false"
                                        x-on:livewire-upload-error="isUploading = false"
                                        x-on:livewire-upload-progress="progress = $event.detail.progress">

                                        
                                        <div class="thumbnail-preview position-relative shadow-sm rounded-circle overflow-hidden bg-white border"
                                            style="width: 100px; height: 100px; flex-shrink: 0;">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image): ?>
                                                <img src="<?php echo e($image->temporaryUrl()); ?>"
                                                    class="w-100 h-100 object-fit-cover">
                                            <?php elseif($image_old): ?>
                                                <img src="<?php echo e(Str::startsWith($image_old, 'http') ? $image_old : asset('storage/' . $image_old)); ?>"
                                                    class="w-100 h-100 object-fit-cover">
                                            <?php else: ?>
                                                <div
                                                    class="w-100 h-100 d-flex align-items-center justify-content-center text-muted opacity-25">
                                                    <i class="bi bi-image fs-1"></i>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <div x-show="isUploading"
                                                class="position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center px-2">
                                                <div class="progress w-100" style="height: 4px;">
                                                    <div class="progress-bar bg-primary" role="progressbar"
                                                        :style="'width: ' + progress + '%'"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <div class="position-relative overflow-hidden">
                                                    <button type="button"
                                                        class="btn btn-sm btn-dark rounded-pill px-3">
                                                        <i class="bi bi-upload me-1"></i>
                                                        <?php echo e($image || $image_old ? 'Replace Image' : 'Select Image'); ?>

                                                    </button>
                                                    <input type="file" wire:model="image"
                                                        class="position-absolute top-0 start-0 opacity-0 w-100 h-100 cursor-pointer">
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image): ?>
                                                    <button type="button" wire:click="$set('image', null)"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                        <i class="bi bi-x me-1"></i> Cancel New
                                                    </button>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <p class="text-muted small mb-0">PNG, JPG or WEBP (Max. 2MB). Landscape
                                                ratio recommended.</p>
                                        </div>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger small mt-1 d-block"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Destination
                                    Name</label>
                                <input type="text" wire:model.live="name"
                                    class="form-control rounded-3 py-2 bg-light border-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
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
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Slug</label>
                                <input type="text" wire:model="slug"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Short
                                    Description</label>
                                <input type="text" wire:model="short_description"
                                    class="form-control bg-light border-0 rounded-3 py-2" maxlength="255">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['short_description'];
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
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Full
                                    Description</label>
                                <div x-data="{ content: <?php if ((object) ('description') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'->value()); ?>')<?php echo e('description'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'); ?>')<?php endif; ?> }" x-init="tinymce.init({
                                    target: $refs.tinymce,
                                    plugins: 'image link lists media paste autoresize',
                                    toolbar: 'undo redo | bold italic | bullist numlist | link | removeformat',
                                    height: 250,
                                    setup: function(editor) {
                                        editor.on('blur change', function() { content = editor.getContent(); });
                                        editor.on('init', function() { if (content) editor.setContent(content); });
                                        $watch('content', value => { if (value !== editor.getContent()) editor.setContent(value || ''); });
                                    }
                                });">
                                    <textarea x-ref="tinymce" class="form-control bg-light border-0 rounded-3 py-2"></textarea>
                                </div>
                            </div>

                            <div class="col-md-12 pt-3">
                                <button type="submit" class="btn btn-dark rounded-pill px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-check2-circle me-2"></i> Update Destination
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/03995ce2.blade.php ENDPATH**/ ?>