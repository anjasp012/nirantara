<?php
use Livewire\Component;
?>

<?php $__env->startPush('styles'); ?>
    
<?php $__env->stopPush(); ?>

<div>

    <header>
        <div class="swiper mySwiper swiper-header">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img
                        src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=1920&auto=format&fit=crop" />
                </div>
                <div class="swiper-slide">
                    <img
                        src="https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1632&auto=format&fit=crop" />
                </div>
                <div class="swiper-slide">
                    <img
                        src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1920&auto=format&fit=crop" />
                </div>
                <div class="swiper-slide">
                    <img
                        src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=1920&auto=format&fit=crop" />
                </div>
            </div>
        </div>
        <div class="header-overlay"></div>
        <div class="container-fluid">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-12 col-lg-7">
                    <div class="d-flex gap-3 gap-lg-5 align-items-center">
                        <div class="position-relative nav-pagination-wrapper" style="min-width: 30px">
                            <div class="progress-bar position-absolute top-50 start-50 translate-middle"></div>
                            <div class="swiper-header-info-pagination d-flex flex-column justify-content-between align-items-center py-5"
                                style="min-height: 70vh">
                                <div class="nav-num d-flex align-items-center justify-content-center rounded-circle"
                                    data-index="0">
                                    <span class="text-white">1</span>
                                </div>
                                <div class="nav-num d-flex align-items-center justify-content-center rounded-circle"
                                    data-index="1">
                                    <span class="text-white">2</span>
                                </div>
                                <div class="nav-num d-flex align-items-center justify-content-center rounded-circle"
                                    data-index="2">
                                    <span class="text-white">3</span>
                                </div>
                                <div class="nav-num d-flex align-items-center justify-content-center rounded-circle"
                                    data-index="3">
                                    <span class="text-white">4</span>
                                </div>
                            </div>
                        </div>
                        <div class="swiper mySwiper swiper-header-info">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="section-title">
                                        <h1 class="text-white">Uluwatu</h1>
                                    </div>
                                    <div class="section-subtitle">
                                        <p class='text-white'>
                                            Experience the magic of Bali's south coast. Witness the iconic Kecak
                                            fire
                                            dance set against a breathtaking clifftop sunset overlooking the vast
                                            Indian
                                            Ocean.</p>
                                    </div>


                                    <a href="" class="btn btn-lg btn-primary btn-explore fw-bold py-3 px-5">
                                        <span>Explore</span>
                                        <i class="bi bi-arrow-right ms-3"></i>
                                    </a>

                                </div>
                                <div class="swiper-slide">
                                    <div class="section-title">
                                        <h1 class="text-white">Mount Batur</h1>
                                    </div>
                                    <div class="section-subtitle">
                                        <p class='text-white'>
                                            Embark on an unforgettable sunrise trek to the summit of an active
                                            volcano.
                                            Stand above the clouds and watch the world wake up in a spectacular
                                            golden
                                            glow.</p>
                                    </div>


                                    <a href="" class="btn btn-lg btn-primary btn-explore fw-bold py-3 px-5">
                                        <span>Explore</span>
                                        <i class="bi bi-arrow-right ms-3"></i>
                                    </a>

                                </div>
                                <div class="swiper-slide">
                                    <div class="section-title">
                                        <h1 class="text-white">Monkey Forest</h1>
                                    </div>
                                    <div class="section-subtitle">
                                        <p class='text-white'>
                                            Dive into the heart of Ubud's spiritual and natural charm. Wandered
                                            through
                                            lush ancient jungles inhabited by playful monkeys and discover hidden
                                            forest
                                            temples.</p>
                                    </div>


                                    <a href="" class="btn btn-lg btn-primary btn-explore fw-bold py-3 px-5">
                                        <span>Explore</span>
                                        <i class="bi bi-arrow-right ms-3"></i>
                                    </a>

                                </div>
                                <div class="swiper-slide">
                                    <div class="section-title">
                                        <h1 class="text-white">Kelingking Beach</h1>
                                    </div>
                                    <div class="section-subtitle">
                                        <p class='text-white'>
                                            Discover the rugged beauty of Nusa Penida's most iconic coastal gem.
                                            Marvel
                                            at the T-Rex shaped cliff and the pristine turquoise waters of the
                                            hidden
                                            bay below.</p>
                                    </div>


                                    <a href="" class="btn btn-lg btn-primary btn-explore fw-bold py-3 px-5">
                                        <span>Explore</span>
                                        <i class="bi bi-arrow-right ms-3"></i>
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="swiper mySwiper swiper-header-navigate">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <h5>Uluwatu</h5>
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                </div>
                                <div class="position-relative">
                                    <img
                                        src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=400&auto=format&fit=crop" />
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <a href=""
                                            class="btn btn-light d-flex align-items-center justify-content-center rounded-circle text-secondary"
                                            style="width: 50px; height: 50px;"><i class="bi bi-bookmark-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <h5>Mount Batur</h5>
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                </div>
                                <div class="position-relative">
                                    <img
                                        src="https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1632&auto=format&fit=crop" />
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <a href=""
                                            class="btn btn-light d-flex align-items-center justify-content-center rounded-circle text-secondary"
                                            style="width: 50px; height: 50px;"><i
                                                class="bi bi-bookmark-fill text-warning"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <h5>Monkey Forest</h5>
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                </div>
                                <div class="position-relative">
                                    <img
                                        src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=400&auto=format&fit=crop" />
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <a href=""
                                            class="btn btn-light d-flex align-items-center justify-content-center rounded-circle text-secondary"
                                            style="width: 50px; height: 50px;"><i class="bi bi-bookmark-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <h5>Kelingking Beach</h5>
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                    <i class="bi bi-star-fill text-white opacity-50"></i>
                                </div>
                                <div class="position-relative">
                                    <img
                                        src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=400&auto=format&fit=crop" />
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <a href=""
                                            class="btn btn-light d-flex align-items-center justify-content-center rounded-circle text-secondary"
                                            style="width: 50px; height: 50px;"><i class="bi bi-bookmark-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="d-flex gap-2 justify-content-center mb-n5 button-swiper-navigate">
                <button href="" class="btn btn-light rounded-circle btn-prev">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button href="" class="btn btn-light rounded-circle btn-next">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </header>
    </header>

</div>

<?php $__env->startPush('scripts'); ?>
    
<?php $__env->stopPush(); ?><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/014ffd23.blade.php ENDPATH**/ ?>