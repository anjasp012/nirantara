<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Destination;
use Livewire\WithPagination;
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">All Destinations</h5>
            <a href="<?php echo e(route('admin.destinations.tambah')); ?>" wire:navigate
                class="btn btn-sm btn-dark rounded-pill px-4 fw-medium">
                <i class="bi bi-plus-lg me-2"></i> Add Destination
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-listing">
                <thead>
                    <tr>
                        <th class="ps-4">Destination</th>
                        <th>Short Description</th>
                        <th>Packages</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($destination->image): ?>
                                        <img src="<?php echo e(Str::startsWith($destination->image, 'http') ? $destination->image : asset('storage/' . $destination->image)); ?>"
                                            class="rounded-3 me-3"
                                            style="width: 45px; height: 45px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi bi-map text-muted"></i>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div>
                                        <div class="fw-bold"><?php echo e($destination->name); ?></div>
                                        <div class="small text-muted"><?php echo e($destination->slug); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span
                                    class="text-muted small"><?php echo e(Str::limit($destination->short_description, 50)); ?></span>
                            </td>
                            <td>
                                <span
                                    class="badge bg-light text-dark border"><?php echo e($destination->itineraries()->distinct('package_id')->count('package_id')); ?></span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?php echo e(route('admin.destinations.ubah', $destination)); ?>" wire:navigate
                                    class="btn btn-sm btn-light border rounded-pill px-3">
                                    <i class="bi bi-pencil-square small me-1"></i> Edit
                                </a>
                                <button wire:click="delete(<?php echo e($destination->id); ?>)"
                                    wire:confirm="Are you sure you want to delete this destination?"
                                    class="btn btn-sm btn-light border rounded-pill px-3 text-danger">
                                    <i class="bi bi-trash small me-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">No destinations found.</div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($destinations->hasPages()): ?>
            <div class="p-4 border-top">
                <?php echo e($destinations->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/b7980440.blade.php ENDPATH**/ ?>