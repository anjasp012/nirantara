<?php
use Livewire\Component;
use App\Models\Tour;
?>

<div>
    
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200" alt="Bali Tours Hero"
                class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Destinations</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Bali Destinations</h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>



    
    <section class="tour-listing py-10">
        <div class="container">
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $tours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="card tour-card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                            <div class="position-relative">
                                <img src="<?php echo e($tour->image ?? 'https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=600'); ?>"
                                    class="card-img-top object-fit-cover" alt="<?php echo e($tour->title); ?>"
                                    style="height: 250px;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tour->badge): ?>
                                    <span
                                        class="badge bg-primary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill"><?php echo e($tour->badge); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="position-absolute bottom-0 start-0 w-100 p-3 pt-5"
                                    style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                    <div class="d-flex text-white gap-3 font-body small">
                                        <span><i class="bi bi-geo-alt me-1"></i> <?php echo e($tour->location ?? 'Bali'); ?></span>
                                        <span><i class="bi bi-clock me-1"></i> <?php echo e($tour->duration ?? '1 Day'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title font-tenor text-uppercase fw-bold mb-3"><?php echo e($tour->title); ?></h5>
                                <p class="card-text text-muted small mb-4 flex-grow-1">
                                    <?php echo e(Str::limit($tour->short_description ?? 'Experience the best of Bali with our curated tour package. Enjoy stunning views and incredible activities.', 120)); ?>

                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <p class="text-muted small mb-0">Starting from</p>
                                        <h4 class="font-tenor fw-bold mb-0 text-primary">
                                            $<?php echo e(number_format($tour->price ?? 99.0, 0)); ?></h4>
                                    </div>
                                    <a href="<?php echo e(route('public.tour-detail', $tour->slug)); ?>"
                                        class="btn btn-outline-primary rounded-pill px-4" wire:navigate>View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-map display-1 text-muted opacity-25 mb-4 d-block"></i>
                        <h3 class="font-tenor text-uppercase">No Tours Found</h3>
                        <p class="text-muted">Try adjusting your filters to discover amazing Bali trips.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/b6f3ef92.blade.php ENDPATH**/ ?>