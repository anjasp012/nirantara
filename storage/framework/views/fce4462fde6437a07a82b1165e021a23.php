<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use App\Models\Destination;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
?>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card-box border-0 shadow-sm">
                <div class="card-header-clean bg-white">
                    <h5 class="mb-0 fw-bold font-display">Edit Package</h5>
                    <a href="<?php echo e(route('admin.packages.index')); ?>" wire:navigate
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="p-4 pt-3">
                    <form wire:submit="save">
                        <div class="row g-4">
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Package
                                    Thumbnail</label>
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
                                            <p class="text-muted small mb-0">PNG, JPG or WEBP (Max. 2MB). Ideal aspect
                                                ratio 4:3 or 1:1.</p>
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
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Package
                                    Title</label>
                                <input type="text" wire:model.live="title"
                                    class="form-control rounded-3 py-2 bg-light border-0">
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
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Slug</label>
                                <input type="text" wire:model="slug"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Price
                                    (USD)</label>
                                <input type="number" step="0.01" wire:model="price"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Duration</label>
                                <input type="text" wire:model="duration"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Badge</label>
                                <input type="text" wire:model="badge"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Category / Travel
                                    Style</label>
                                <input type="text" wire:model="category"
                                    class="form-control bg-light border-0 rounded-3 py-2"
                                    placeholder="e.g. Signature Collection">
                            </div>

                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Short
                                    Description</label>
                                <textarea wire:model="short_description" class="form-control bg-light border-0 rounded-3 py-2" rows="2"></textarea>
                            </div>

                            <div class="col-md-12" wire:ignore>
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Full
                                    Description</label>
                                <div x-data="{ content: <?php if ((object) ('description') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'->value()); ?>')<?php echo e('description'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('description'); ?>')<?php endif; ?> }" x-init="tinymce.init({
                                    target: $refs.tinymce,
                                    plugins: 'image link lists media paste autoresize',
                                    toolbar: 'undo redo | bold italic | bullist numlist | link | removeformat',
                                    height: 300,
                                    setup: function(editor) {
                                        editor.on('blur change', function() { content = editor.getContent(); });
                                        editor.on('init', function() { if (content) editor.setContent(content); });
                                        $watch('content', value => { if (value !== editor.getContent()) editor.setContent(value || ''); });
                                    }
                                });">
                                    <textarea x-ref="tinymce" class="form-control bg-light border-0 rounded-3 py-2"></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">Gallery Highlights</h6>
                                    <button type="button" wire:click="addGallery"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Add Image
                                    </button>
                                </div>
                                <div class="row g-3">
                                    
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galleries_old; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $gal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="col-md-3">
                                            <div class="bg-light rounded-4 p-2 text-center position-relative border">
                                                <button type="button"
                                                    wire:click="removeGallery(<?php echo e($index); ?>, true)"
                                                    class="btn btn-link text-danger position-absolute top-0 end-0 p-1">
                                                    <i class="bi bi-trash small"></i>
                                                </button>
                                                <img src="<?php echo e(Str::startsWith($gal['image'], 'http') ? $gal['image'] : asset('storage/' . $gal['image'])); ?>"
                                                    class="rounded-3 w-100 object-fit-cover" style="height: 120px;">
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                    
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $gal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="col-md-3">
                                            <div class="bg-light rounded-4 p-2 text-center position-relative border">
                                                <button type="button" wire:click="removeGallery(<?php echo e($index); ?>)"
                                                    class="btn btn-link text-danger position-absolute top-0 end-0 p-1">
                                                    <i class="bi bi-x small"></i>
                                                </button>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_object($gal)): ?>
                                                    <img src="<?php echo e($gal->temporaryUrl()); ?>"
                                                        class="rounded-3 w-100 object-fit-cover"
                                                        style="height: 120px;">
                                                <?php else: ?>
                                                    <div class="py-4 position-relative">
                                                        <i class="bi bi-plus-square text-muted opacity-50 fs-4"></i>
                                                        <input type="file"
                                                            wire:model="galleries.<?php echo e($index); ?>"
                                                            class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer">
                                                    </div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>

                            <hr class="my-4">

                            
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">Itinerary (Destinations per Step)</h6>
                                    <button type="button" wire:click="addItinerary"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Add Day
                                    </button>
                                </div>
                                <div class="row g-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="col-12 p-3 bg-light rounded-4 position-relative">
                                            <button type="button" wire:click="removeItinerary(<?php echo e($index); ?>)"
                                                class="btn btn-link text-danger position-absolute top-0 end-0 m-1">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                            <div class="row g-3">
                                                <div class="col-md-2">
                                                    <label class="small text-muted fw-bold">Day</label>
                                                    <input type="number"
                                                        wire:model="itineraries.<?php echo e($index); ?>.day"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="small text-muted fw-bold">Destination</label>
                                                    <select
                                                        wire:model="itineraries.<?php echo e($index); ?>.destination_id"
                                                        class="form-select bg-white border-0 py-2">
                                                        <option value="">Select Destination</option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e($dest->id); ?>"><?php echo e($dest->name); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="small text-muted fw-bold">Time</label>
                                                    <input type="text"
                                                        wire:model="itineraries.<?php echo e($index); ?>.time"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="small text-muted fw-bold">Activity</label>
                                                    <input type="text"
                                                        wire:model="itineraries.<?php echo e($index); ?>.activity"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-12" wire:ignore>
                                                    <label class="small text-muted fw-bold">Description</label>
                                                    <div x-data="{ content: <?php if ((object) ('itineraries.' . $index . '.description') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('itineraries.' . $index . '.description'->value()); ?>')<?php echo e('itineraries.' . $index . '.description'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('itineraries.' . $index . '.description'); ?>')<?php endif; ?> }" x-init="tinymce.init({
                                                        target: $refs.tinymce_it,
                                                        plugins: 'image link lists media paste autoresize',
                                                        toolbar: 'bold italic | bullist numlist | link | removeformat',
                                                        height: 200,
                                                        setup: function(editor) {
                                                            editor.on('blur change', function() { content = editor.getContent(); });
                                                            editor.on('init', function() { if (content) editor.setContent(content); });
                                                            $watch('content', value => { if (value !== editor.getContent()) editor.setContent(value || ''); });
                                                        }
                                                    });">
                                                        <textarea x-ref="tinymce_it" class="form-control bg-white border-0"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>

                            <hr class="my-4">

                            
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">What's Included</h6>
                                    <button type="button" wire:click="addInclusion"
                                        class="btn btn-sm btn-link text-dark p-0">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $inclusions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $inc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="input-group mb-2">
                                        <input type="text" wire:model="inclusions.<?php echo e($index); ?>"
                                            class="form-control bg-light border-0 py-2">
                                        <button class="btn btn-light border-0" type="button"
                                            wire:click="removeInclusion(<?php echo e($index); ?>)">
                                            <i class="bi bi-dash-circle text-danger"></i>
                                        </button>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" wire:model="is_published"
                                        id="isPublished">
                                    <label class="form-check-label fw-bold small text-muted text-uppercase"
                                        for="isPublished">Set as Published</label>
                                </div>
                            </div>

                            <div class="col-md-12 pt-3">
                                <button type="submit"
                                    class="btn btn-dark rounded-pill px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-check2-circle me-2"></i> Update Package
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/366f5661.blade.php ENDPATH**/ ?>