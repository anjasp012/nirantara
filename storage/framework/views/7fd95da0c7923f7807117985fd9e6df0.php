<?php
use Livewire\Component;
use App\Models\Package;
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
            <img src="<?php echo e(Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image)); ?>"
                alt="<?php echo e($package->title); ?>" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.packages')); ?>"
                            class="text-decoration-none text-white-50">Packages</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($package->title); ?></li>
                </ol>
            </nav>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($package->badge): ?>
                <span class="badge bg-primary text-white rounded-pill px-3 py-2 text-uppercase mb-3"
                    style="letter-spacing: 2px; font-size: 0.75rem;"><?php echo e($package->badge); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-2 ls-4"><?php echo e($package->title); ?></h1>
            <div class="d-flex text-white gap-4 font-body mt-4 justify-content-center opacity-75">
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-clock me-2"></i>
                    <?php echo e($package->duration ?? '1 Day'); ?></span>
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-tag me-2"></i>
                    <?php echo e($package->category ?? 'Package'); ?></span>
            </div>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    
    <section class="tour-details py-5" style="background-color: #fafafa;">
        <div class="container pt-3">
            <div class="row g-5">
                
                <div class="col-lg-8 pe-lg-5" data-aos="fade-up" data-aos-duration="800">

                    
                    <div class="d-flex flex-wrap gap-4 py-4 border-bottom border-top border-dark-subtle mb-5">
                        <div class="d-flex align-items-center gap-3 pe-md-4 border-end-md">
                            <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 54px; height: 54px;">
                                <i class="bi bi-clock text-dark fs-5"></i>
                            </div>
                            <div>
                                <small class="text-uppercase text-muted d-block"
                                    style="letter-spacing: 2px; font-size: 0.65rem;">Duration</small>
                                <strong class="font-tenor fs-6"><?php echo e($package->duration ?? '1 Day'); ?></strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 54px; height: 54px;">
                                <i class="bi bi-tag text-dark fs-5"></i>
                            </div>
                            <div>
                                <small class="text-uppercase text-muted d-block"
                                    style="letter-spacing: 2px; font-size: 0.65rem;">Style</small>
                                <strong class="font-tenor fs-6"><?php echo e($package->category ?? 'Private Tour'); ?></strong>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">The Experience
                        </h3>
                        <p class="lead text-dark fs-5 font-tenor" style="line-height: 1.8;">
                            <?php echo e($package->short_description); ?>

                        </p>
                        <div class="text-muted mt-4" style="line-height: 2;">
                            <?php echo $package->description; ?>

                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Itinerary
                            Overview</h3>
                        <div
                            class="itinerary-timeline position-relative ps-4 border-start border-1 border-dark opacity-75">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $package->itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="timeline-item position-relative mb-5">
                                    <span class="position-absolute bg-dark rounded-circle border border-white border-2"
                                        style="width: 14px; height: 14px; left: -1.5rem; transform: translateX(-50%); top: 6px;"></span>
                                    <h5 class="font-tenor mb-2 fs-5">
                                        <?php echo e($item->time); ?> - <?php echo e($item->activity); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->destination): ?>
                                            <span
                                                class="small opacity-50 fst-italic">(<?php echo e($item->destination->name); ?>)</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </h5>
                                    <div class="text-muted mb-0 small" style="line-height: 1.8;">
                                        <?php echo $item->description; ?>

                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Tour
                            Highlights
                            Gallery</h3>

                        <div class="tour-mosaic">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $package->galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <?php
                                    $imgUrl = Str::startsWith($gallery->image, 'http')
                                        ? $gallery->image
                                        : asset('storage/' . $gallery->image);
                                ?>
                                <div class="tour-mosaic-item gallery-item" data-src="<?php echo e($imgUrl); ?>"
                                    data-title="Gallery Image <?php echo e($index + 1); ?>" data-cat="<?php echo e($package->title); ?>"
                                    data-aos="fade-up" data-aos-delay="<?php echo e($index * 50); ?>">

                                    <img src="<?php echo e($imgUrl); ?>" alt="Gallery Highlights <?php echo e($index + 1); ?>">

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index === 3 && $package->galleries->count() > 4): ?>
                                        <div class="view-more-overlay">
                                            <span
                                                class="text-white font-tenor fs-3">+<?php echo e($package->galleries->count() - 4); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>


                    
                    <div class="bg-white p-4 px-md-5 py-md-5 border shadow-sm">
                        <div class="row g-5">
                            <div class="col-md-12">
                                <h5 class="font-tenor text-uppercase mb-4 pb-2 border-bottom fw-normal">What's Included
                                </h5>
                                <div class="row">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $package->inclusions->chunk(ceil($package->inclusions->count() / 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="col-md-6">
                                            <ul class="list-unstyled text-muted mb-0" style="line-height: 2.2;">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <li><i class="bi bi-check2 me-3 text-dark"></i>
                                                        <?php echo e($inc->content); ?></li>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </ul>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                
                <div class="col-lg-4" data-aos="fade-left" data-aos-delay="200">
                    <div class="sticky-top" style="top: 120px;">
                        <div class="bg-white border p-3 p-md-4 shadow-sm">
                            <p class="text-uppercase text-muted mb-2"
                                style="letter-spacing: 2px; font-size: 0.70rem;">
                                Starting From</p>
                            <h2 class="font-tenor display-5 mb-4 text-dark">
                                $<?php echo e(number_format($package->price, 0)); ?><span class="fs-6 text-muted font-body">
                                    / person</span></h2>

                            <div class="mx-auto bg-dark mb-4" style="width: 40px; height: 1px;"></div>

                            <div class="mb-5">
                                <h6 class="text-uppercase mb-4 font-tenor text-dark fw-normal"
                                    style="letter-spacing: 2px; font-size: 0.85rem;">Booking Details</h6>
                                <ul class="list-unstyled text-muted small mb-0" style="line-height: 2.5;">
                                    <li class="d-flex justify-content-between border-bottom border-light pb-2 mb-2">
                                        <span class="text-uppercase"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Tour
                                            Type</span>
                                        <strong class="text-dark font-tenor">Private</strong>
                                    </li>
                                    <li class="d-flex justify-content-between border-bottom border-light pb-2 mb-2">
                                        <span class="text-uppercase"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Price Status</span>
                                        <strong class="text-dark font-tenor">Net</strong>
                                    </li>
                                    <li class="d-flex justify-content-between pb-2">
                                        <span class="text-uppercase"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Guarantee</span>
                                        <strong class="text-dark font-tenor">Best Price</strong>
                                    </li>
                                </ul>
                            </div>

                            <a href="https://wa.me/6289529591732?text=Hello Majestic Bali, I am interested in the <?php echo e($package->title); ?> package."
                                target="_blank"
                                class="btn btn-dark rounded-0 py-3 w-100 mb-3 text-uppercase fw-normal"
                                style="letter-spacing: 2px; font-size: 0.85rem; transition: all 0.3s ease;">
                                Book via WhatsApp
                            </a>

                            <a href="<?php echo e(route('public.contact')); ?>"
                                class="btn btn-outline-dark rounded-0 py-3 w-100 text-uppercase d-flex align-items-center justify-content-center fw-normal"
                                style="letter-spacing: 2px; font-size: 0.85rem; transition: all 0.3s ease;"
                                wire:navigate>
                                Inquire Customize
                            </a>

                            <div class="text-center mt-4 pt-3 border-top border-light">
                                <p class="text-muted mb-0" style="font-size: 0.75rem; letter-spacing: 0.5px;"><i
                                        class="bi bi-shield-check me-1"></i> Secure & direct communication</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-5 bg-dark text-white text-center">
        <div class="container py-5 my-md-3">
            <h2 class="font-tenor mb-4 display-6">Not exactly what you're looking for?</h2>
            <p class="text-white-50 mb-5 mx-auto" style="max-width: 600px; line-height: 1.8;">We specialize in
                tailor-made itineraries. Let us know your preferences and we will curate the perfect Bali journey
                exclusively for you.</p>
            <a href="<?php echo e(route('public.contact')); ?>" class="btn btn-outline-light rounded-0 px-5 py-3 text-uppercase"
                style="letter-spacing: 2px; font-size: 0.85rem;" wire:navigate>Create Custom Trip</a>
        </div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
    
<?php $__env->stopPush(); ?><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/ed2ee951.blade.php ENDPATH**/ ?>