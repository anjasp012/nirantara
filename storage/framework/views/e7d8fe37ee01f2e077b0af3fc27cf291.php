<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;
?>

<div>
    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card-box sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-header-clean">
                    <h6 class="mb-0 fw-bold font-display"><i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Upload
                        Photo</h6>
                </div>
                <div class="p-4">
                    <form wire:submit="save">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Photo File</label>
                            <div class="position-relative">
                                <div class="d-flex flex-column align-items-center justify-content-center p-4 rounded-4 border-2 border-dashed bg-light text-center"
                                    style="border-color: #cbd5e1 !important; transition: all 0.2s ease; cursor: pointer;"
                                    x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress"
                                    onclick="document.getElementById('galleryImageUpload').click()">

                                    <div class="position-relative w-100 overflow-hidden rounded-3 mb-3"
                                        style="aspect-ratio: 4/3;">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image): ?>
                                            <img src="<?php echo e($image->temporaryUrl()); ?>"
                                                class="w-100 h-100 object-fit-cover">
                                        <?php else: ?>
                                            <div
                                                class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted opacity-50 bg-white">
                                                <i class="bi bi-display fs-1 mb-2"></i>
                                                <span class="small">Click to browse</span>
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
                                    <span class="text-muted small">JPG, PNG, WEBP (Max 2MB)</span>
                                </div>
                                <input type="file" id="galleryImageUpload" wire:model="image" class="d-none">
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

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Image Title</label>
                            <input type="text" wire:model="title"
                                class="form-control rounded-3 py-2 bg-light border-0" placeholder="E.g. Bali Sunset">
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

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Category</label>
                            <select wire:model="category" class="form-select rounded-3 py-2 bg-light border-0">
                                <option value="Activities">Activities</option>
                                <option value="Destinations">Destinations</option>
                                <option value="Accommodations">Accommodations</option>
                                <option value="General">General / Other</option>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['category'];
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

                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-medium"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save"><i class="bi bi-upload me-2"></i>Upload to
                                Gallery</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-2"
                                    role="status" aria-hidden="true"></span>Uploading...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="col-md-8">
            <div class="card-box h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold font-display">Published Galleries</h6>
                    <span class="badge bg-light text-dark border"><?php echo e($galleries->total()); ?> Photos</span>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="col-sm-6 col-lg-4">
                                <div class="position-relative rounded-4 overflow-hidden group shadow-sm border h-100 bg-white"
                                    style="transition: all 0.3s ease;">
                                    <div class="ratio ratio-4x3 bg-light">
                                        <img src="<?php echo e(asset('storage/' . $gallery->image)); ?>"
                                            class="object-fit-cover w-100 h-100" alt="<?php echo e($gallery->title); ?>">
                                    </div>
                                    <div class="p-3">
                                        <div class="fw-bold fs-7 text-truncate" title="<?php echo e($gallery->title); ?>">
                                            <?php echo e($gallery->title); ?></div>
                                        <div class="small text-muted"><?php echo e($gallery->category); ?></div>
                                    </div>
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <button wire:click="delete(<?php echo e($gallery->id); ?>)"
                                            wire:confirm="Delete this photo definitively?"
                                            class="btn btn-sm btn-danger rounded-circle shadow-sm"
                                            style="width: 32px; height: 32px; padding: 0; line-height: 1;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="col-12 py-5 text-center text-muted border-2 border-dashed rounded-4">
                                <i class="bi bi-image fs-1 mb-2 d-block"></i>
                                <span class="fw-medium">No photos found.</span>
                                <div class="small mt-1">Upload on the left to start.</div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleries->hasPages()): ?>
                        <div class="mt-4">
                            <?php echo e($galleries->links()); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/a918c7c7.blade.php ENDPATH**/ ?>