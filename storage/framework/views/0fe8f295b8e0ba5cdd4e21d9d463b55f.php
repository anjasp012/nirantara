<?php
use Livewire\Component;
use App\Models\Tour;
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
            <img src="<?php echo e($tour->image ?? 'https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200'); ?>"
                alt="<?php echo e($tour->title); ?>" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.tours')); ?>"
                            class="text-decoration-none text-white-50">Destinations</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($tour->title); ?></li>
                </ol>
            </nav>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tour->badge): ?>
                <span class="badge bg-primary text-white rounded-pill px-3 py-2 text-uppercase mb-3"
                    style="letter-spacing: 2px; font-size: 0.75rem;"><?php echo e($tour->badge); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-2 ls-4"><?php echo e($tour->title); ?></h1>
            <div class="d-flex text-white gap-4 font-body mt-4 justify-content-center opacity-75">
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-geo-alt me-2"></i>
                    <?php echo e($tour->location ?? 'Bali'); ?></span>
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-clock me-2"></i>
                    <?php echo e($tour->duration ?? '1 Day'); ?></span>
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-tag me-2"></i>
                    <?php echo e($tour->category ?? 'Tour'); ?></span>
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
                                <strong class="font-tenor fs-6"><?php echo e($tour->duration ?? '1 Day'); ?></strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 pe-md-4 border-end-md">
                            <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 54px; height: 54px;">
                                <i class="bi bi-geo-alt text-dark fs-5"></i>
                            </div>
                            <div>
                                <small class="text-uppercase text-muted d-block"
                                    style="letter-spacing: 2px; font-size: 0.65rem;">Location</small>
                                <strong class="font-tenor fs-6"><?php echo e($tour->location ?? 'Bali'); ?></strong>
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
                                <strong class="font-tenor fs-6"><?php echo e($tour->category ?? 'Private Tour'); ?></strong>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">The Experience
                        </h3>
                        <p class="lead text-dark fs-5 font-tenor" style="line-height: 1.8;">
                            <?php echo e($tour->short_description ?? 'This carefully crafted Bali tour is designed to give you an unforgettable experience, blending culture, nature, and comfort.'); ?>

                        </p>
                        <div class="text-muted mt-4" style="line-height: 2;">
                            <?php echo $tour->description ??
                                '<p>Bali is a destination that offers something for everyone. This exclusive private trip ensures that you get to see the best locations without the hassle of large groups. Our experienced local guides will take you behind the scenes of Bali\'s most iconic spots.</p><p>Experience authentic traditions, breathtaking landscapes, and premium comfort throughout the journey.</p>'; ?>

                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Itinerary
                            Overview</h3>
                        <div
                            class="itinerary-timeline position-relative ps-4 border-start border-1 border-dark opacity-75">

                            
                            <div class="timeline-item position-relative mb-5">
                                <span class="position-absolute bg-dark rounded-circle border border-white border-2"
                                    style="width: 14px; height: 14px; left: -1.5rem; transform: translateX(-50%); top: 6px;"></span>
                                <h5 class="font-tenor mb-2 fs-5">08:00 AM - Morning Pick Up</h5>
                                <p class="text-muted mb-0" style="line-height: 1.8;">Your personal driver will pick you
                                    up from your hotel in a comfortable, air-conditioned vehicle. We start the day early
                                    to beat the crowds and enjoy the fresh morning breeze.</p>
                            </div>

                            
                            <div class="timeline-item position-relative mb-5">
                                <span class="position-absolute bg-dark rounded-circle border border-white border-2"
                                    style="width: 14px; height: 14px; left: -1.5rem; transform: translateX(-50%); top: 6px;"></span>
                                <h5 class="font-tenor mb-2 fs-5">10:30 AM - Iconic Sightseeing</h5>
                                <p class="text-muted mb-0" style="line-height: 1.8;">Immerse yourself in the main
                                    attractions. Enjoy ample time to take photos, learn about the local culture from
                                    your guide, and experience the unique vibe of the location.</p>
                            </div>

                            
                            <div class="timeline-item position-relative mb-0">
                                <span class="position-absolute bg-dark rounded-circle border border-white border-2"
                                    style="width: 14px; height: 14px; left: -1.5rem; transform: translateX(-50%); top: 6px;"></span>
                                <h5 class="font-tenor mb-2 fs-5">02:00 PM - Authentic Lunch & Return</h5>
                                <p class="text-muted mb-0" style="line-height: 1.8;">Savor an authentic Balinese lunch
                                    with a stunning view before we comfortably transfer you back to your accommodation.
                                </p>
                            </div>

                        </div>
                    </div>

                    
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Tour
                            Highlights
                            Gallery</h3>

                        <div class="tour-mosaic">
                            <?php
                                // Mockup Data to simulate "Many Images"
                                $galleryImages = [
                                    'https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=800',
                                    'https://images.unsplash.com/photo-1559628233-100c798642d4?q=80&w=400',
                                    'https://images.unsplash.com/photo-1596773282216-95afcc7aaea4?q=80&w=400',
                                    'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=800',
                                    'https://images.unsplash.com/photo-1579782501061-0f7823f03b5f?q=80&w=400',
                                    'https://images.unsplash.com/photo-1620861514332-61dd83a9de06?q=80&w=400',
                                    'https://images.unsplash.com/photo-1530268729831-4b0b9e170218?q=80&w=400',
                                ];
                                $totalImages = count($galleryImages);
                            ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $imgUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="tour-mosaic-item gallery-item" data-src="<?php echo e($imgUrl); ?>"
                                    data-title="Tour Spotlight <?php echo e($index + 1); ?>" data-cat="<?php echo e($tour->title); ?>"
                                    data-aos="fade-up" data-aos-delay="<?php echo e($index * 50); ?>">

                                    <img src="<?php echo e($imgUrl); ?>" alt="Tour Documentation <?php echo e($index + 1); ?>">

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index === 3 && $totalImages > 4): ?>
                                        <div class="view-more-overlay">
                                            <span class="text-white font-tenor fs-3">+<?php echo e($totalImages - 4); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>


                    
                    <div class="bg-white p-4 px-md-5 py-md-5 border shadow-sm">
                        <div class="row g-5">
                            <div class="col-md-6">
                                <h5 class="font-tenor text-uppercase mb-4 pb-2 border-bottom fw-normal">Included</h5>
                                <ul class="list-unstyled text-muted mb-0" style="line-height: 2.2;">
                                    <li><i class="bi bi-check2 me-3 text-dark"></i> Private Air-Conditioned Car</li>
                                    <li><i class="bi bi-check2 me-3 text-dark"></i> English Speaking Guide</li>
                                    <li><i class="bi bi-check2 me-3 text-dark"></i> All Entrance Tickets</li>
                                    <li><i class="bi bi-check2 me-3 text-dark"></i> Bottled Water</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="font-tenor text-uppercase mb-4 pb-2 border-bottom fw-normal text-muted">Not
                                    Included</h5>
                                <ul class="list-unstyled text-muted mb-0" style="line-height: 2.2;">
                                    <li><i class="bi bi-x me-3 opacity-50"></i> Personal Expenses</li>
                                    <li><i class="bi bi-x me-3 opacity-50"></i> Meals (unless stated)</li>
                                    <li><i class="bi bi-x me-3 opacity-50"></i> Gratuities</li>
                                </ul>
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
                                $<?php echo e(number_format($tour->price ?? 99.0, 0)); ?><span class="fs-6 text-muted font-body">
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
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Guide</span>
                                        <strong class="text-dark font-tenor">English</strong>
                                    </li>
                                    <li class="d-flex justify-content-between pb-2">
                                        <span class="text-uppercase"
                                            style="font-size: 0.75rem; letter-spacing: 1px;">Guarantee</span>
                                        <strong class="text-dark font-tenor">Best Price</strong>
                                    </li>
                                </ul>
                            </div>

                            <a href="https://wa.me/6289529591732?text=Hello Nirantara Voyages, I am interested in the <?php echo e($tour->title); ?> tour."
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
    
<?php $__env->stopPush(); ?><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/2938d226.blade.php ENDPATH**/ ?>