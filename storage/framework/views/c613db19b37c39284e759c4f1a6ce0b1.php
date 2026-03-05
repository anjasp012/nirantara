<?php
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\Gallery;
?>

<?php $__env->startPush('styles'); ?>
    
<?php $__env->stopPush(); ?>

<div>
    
    <div wire:ignore class="gallery-lightbox" id="galleryLightbox">
        <button class="lightbox-close" id="lightboxClose"><i class="bi bi-x-lg"></i></button>
        <button class="lightbox-prev" id="lightboxPrev"><i class="bi bi-chevron-left"></i></button>
        <button class="lightbox-next" id="lightboxNext"><i class="bi bi-chevron-right"></i></button>
        <div>
            <img src="" id="lightboxImg" alt="Gallery Zoom">
            <div class="lightbox-caption">
                <h6 id="lightboxTitle"></h6>
                <span id="lightboxCat"></span>
            </div>
        </div>
    </div>

    
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200" alt="Gallery Hero"
                class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50" wire:navigate>Home</a></li>
                    <li class="breadcrumb-item active text-white">Gallery</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Visual Stories</h1>
            <div class="mx-auto bg-primary mt-4" style="width:60px;height:2px;"></div>
        </div>
    </header>

    
    <section class="py-10" style="background:#fff;">
        <div class="container">
            <div class="gallery-grid" id="galleryGrid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->galleries(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="gallery-item" data-src="<?php echo e($gallery->image); ?>" data-title="<?php echo e($gallery->title); ?>"
                        data-cat="<?php echo e($gallery->category); ?>" data-aos="zoom-in">
                        <img src="<?php echo e($gallery->image); ?>" alt="<?php echo e($gallery->title); ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <div class="gallery-caption">
                                <h6><?php echo e($gallery->title); ?></h6>
                                <span><?php echo e($gallery->category); ?></span>
                            </div>
                        </div>
                        <div class="gallery-zoom"><i class="bi bi-zoom-in"></i></div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->galleries()->hasMorePages()): ?>
                <div x-intersect="$wire.loadMore()" class="text-center pt-5">
                    <i class="bi bi-arrow-down text-primary fs-1"></i>
                </div>
            <?php else: ?>
                <div class="text-center pt-5">
                    <i class="bi bi-check text-primary fs-1"></i>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </section>

    
    <section class="section-consult py-7 position-relative overflow-hidden">
        <div class="consult-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1920&auto=format&fit=crop"
                alt="CTA" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="consult-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-4" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h6 class="text-primary text-uppercase ls-4 fw-bold mb-4 small">Begin Your Journey</h6>
                    <h2 class="display-4 font-tenor text-uppercase text-white mb-5">Talk to a Destination Expert</h2>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="<?php echo e(route('public.contact')); ?>" wire:navigate
                            class="btn btn-primary rounded-pill px-5 py-3 fw-black ls-2">REQUEST A QUOTE</a>
                        <a href="https://wa.me/62812345678" target="_blank"
                            class="btn btn-outline-light rounded-pill px-5 py-3 fw-black ls-2"><i
                                class="bi bi-whatsapp me-2"></i> CHAT</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
    
<?php $__env->stopPush(); ?><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/90e781e6.blade.php ENDPATH**/ ?>