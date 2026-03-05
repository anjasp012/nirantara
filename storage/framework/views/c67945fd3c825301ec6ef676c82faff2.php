<?php
use Livewire\Component;
use App\Models\Destination;
use App\Models\Package;
?>

<div>
    
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="<?php echo e($destination->image); ?>" alt="<?php echo e($destination->name); ?>" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.destinations')); ?>"
                            class="text-decoration-none text-white-50">Destinations</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?php echo e($destination->name); ?></li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4"><?php echo e($destination->name); ?></h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    
    <section class="section-desc py-7 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="font-tenor text-uppercase mb-4">Discover the Essence of <?php echo e($destination->name); ?></h2>
                    <p class="lead leading-relaxed text-secondary mb-0">
                        <?php echo e($destination->description); ?>

                    </p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="package-listing py-7 bg-light-soft">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary text-uppercase ls-3 fw-bold mb-2 small">Curated Experiences</h6>
                <h2 class="font-tenor text-uppercase">Packages in <?php echo e($destination->name); ?></h2>
            </div>

            <div class="row g-4 justify-content-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="card tour-card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                            <div class="position-relative">
                                <img src="<?php echo e(Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image)); ?>"
                                    class="card-img-top object-fit-cover" alt="<?php echo e($package->title); ?>"
                                    style="height: 250px;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($package->badge): ?>
                                    <span
                                        class="badge bg-primary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill"><?php echo e($package->badge); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title font-tenor text-uppercase fw-bold mb-3"><?php echo e($package->title); ?>

                                </h5>
                                <p class="card-text text-muted small mb-4 flex-grow-1">
                                    <?php echo e(Str::limit($package->short_description, 120)); ?>

                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <p class="text-muted small mb-0">Starting from</p>
                                        <h4 class="font-tenor fw-bold mb-0 text-primary">
                                            $<?php echo e(number_format($package->price, 0)); ?></h4>
                                    </div>
                                    <a href="<?php echo e(route('public.package-detail', $package->slug)); ?>"
                                        class="btn btn-outline-primary rounded-pill px-4" wire:navigate>View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-box-seam display-1 text-muted opacity-25 mb-4 d-block"></i>
                        <h3 class="font-tenor text-uppercase">No Packages found in this destination</h3>
                        <p class="text-muted">Explore our other collections for your perfect trip.</p>
                        <a href="<?php echo e(route('public.packages')); ?>"
                            class="btn btn-primary rounded-pill px-5 py-3 mt-3">View All Packages</a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/c98fcdf4.blade.php ENDPATH**/ ?>