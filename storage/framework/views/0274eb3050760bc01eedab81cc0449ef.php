<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use Livewire\WithPagination;
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">All Packages</h5>
            <a href="<?php echo e(route('admin.packages.tambah')); ?>" wire:navigate
                class="btn btn-sm btn-dark rounded-pill px-4 fw-medium">
                <i class="bi bi-plus-lg me-2"></i> Add New Package
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-listing">
                <thead>
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($package->image): ?>
                                        <img src="<?php echo e(Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image)); ?>"
                                            class="rounded-3 me-3"
                                            style="width: 45px; height: 45px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi bi-box-seam text-muted"></i>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div>
                                        <div class="fw-bold"><?php echo e($package->title); ?></div>
                                        <div class="small text-muted"><?php echo e($package->slug); ?></div>
                                    </div>
                                </div>
                            </td>

                            <td class="fw-bold text-dark">$<?php echo e(number_format($package->price, 0)); ?></td>
                            <td><?php echo e($package->duration); ?></td>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($package->is_published): ?>
                                    <span class="status-pill status-confirmed px-2 py-1 rounded-pill small"
                                        style="background-color: #e6fcf5; color: #0ca678;">Published</span>
                                <?php else: ?>
                                    <span class="status-pill status-pending text-muted px-2 py-1 rounded-pill small"
                                        style="background-color: #f8f9fa;">Draft</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?php echo e(route('admin.packages.ubah', $package)); ?>" wire:navigate
                                    class="btn btn-sm btn-light border rounded-pill px-3">
                                    <i class="bi bi-pencil-square small me-1"></i> Edit
                                </a>
                                <button wire:click="delete(<?php echo e($package->id); ?>)"
                                    wire:confirm="Are you sure you want to delete this package?"
                                    class="btn btn-sm btn-light border rounded-pill px-3 text-danger">
                                    <i class="bi bi-trash small me-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">No packages found.</div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($packages->hasPages()): ?>
            <div class="p-4 border-top">
                <?php echo e($packages->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/9537b2c4.blade.php ENDPATH**/ ?>