<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

@push('styles')
    <style>
        .swiper-header-info .swiper-slide {
            opacity: 0 !important;
            visibility: hidden;
            transition: opacity 0.9s ease, visibility 0.9s ease;
        }

        .swiper-header-info .swiper-slide-active {
            opacity: 1 !important;
            visibility: visible;
        }

        /* Vertical Reveal: Enter Bottom, Exit Top */
        .section-title,
        .section-subtitle {
            overflow: hidden;
            display: block;
        }

        .swiper-header-info h1,
        .swiper-header-info p {
            transform: translateY(-110%);
            /* Exit Position (Top) */
            opacity: 0;
            transition: transform 0.9s cubic-bezier(0.2, 1, 0.3, 1);
            display: inline-block;
            width: 100%;
        }

        /* Current Active: Slide to Center */
        .swiper-header-info .swiper-slide-active h1,
        .swiper-header-info .swiper-slide-active p {
            transform: translateY(0);
            opacity: 1;
        }

        /* Next Slides (Coming from bottom): Reset position to bottom instantly */
        /* We target all slides that ARE NOT active to be ready at the bottom,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   EXCE            PT the ones that just exited (they stay at top for a moment) */
        .swiper-header-info .swiper-slide-next h1,
        .swiper-header-info .swiper-slide-next p {
            transform: translateY(110%) !important;
            opacity: 0 !important;
            transition: none !important;
        }

        /* Staggered Delay for Entrance */
        .swiper-header-info .swiper-slide-active h1 {
            transition-delay: 0.1s;
        }

        .swiper-header-info .swiper-slide-active p {
            transition-delay: 0.2s;
        }

        /* Style for Second Word */
        .section-title h1 span {
            color: transparent;
            -webkit-text-stroke: 2px #fff;
        }
    </style>
@endpush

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

@push('scripts')
    <script>
        var el = $wire.$el;
        var swiperHeader, swiperNavigate, swiperInfo;

        // swiperHeader diinit PERTAMA agar bisa direferensikan
        swiperHeader = new Swiper(el.querySelector('.swiper-header'), {
            spaceBetween: 30,
            effect: "fade",
            loop: true,
            speed: 900,
            loopedSlides: 4,
            navigation: false,
            pagination: false,
            on: {
                slideChange: function() {
                    // swiperHeader → gerakkan swiperNavigate (nanti chain ke swiperInfo)
                    if (!swiperNavigate || swiperNavigate.realIndex === this.realIndex) return;
                    swiperNavigate.slideToLoop(this.realIndex);
                },
            },
        });

        // swiperInfo: pure follower, tidak punya slideChange
        swiperInfo = new Swiper(el.querySelector('.swiper-header-info'), {
            spaceBetween: 30,
            effect: "fade",
            fadeEffect: {
                crossFade: true
            },
            autoHeight: true,
            loop: true,
            speed: 900,
            loopedSlides: 4,
            navigation: false,
            pagination: false,
            allowTouchMove: false,
            on: {
                // Manual reveal CSS logic handles this now
            }
        });

        // MASTER FUNCTION: Update left-side numbers
        function updateNavNumbers(index) {
            const navNums = el.querySelectorAll('.nav-num');
            navNums.forEach((num) => {
                const numIndex = parseInt(num.getAttribute('data-index'));
                if (numIndex === index) {
                    num.classList.add('active');
                } else {
                    num.classList.remove('active');
                }
            });
        }

        // swiperNavigate: master controller → gerakkan swiperHeader & swiperInfo
        swiperNavigate = new Swiper(el.querySelector('.swiper-header-navigate'), {
            slidesPerView: 2.3,
            spaceBetween: 20,
            loop: true,
            speed: 900,
            autoplay: {
                delay: 3500,
                disableOnInteraction: true,
            },
            loopedSlides: 4,
            navigation: {
                nextEl: el.querySelector('.btn-next'),
                prevEl: el.querySelector('.btn-prev'),
            },
            pagination: false,
            watchSlidesProgress: true,
            on: {
                slideChange: function() {
                    updateNavNumbers(this.realIndex);
                    if (swiperHeader && swiperHeader.realIndex !== this.realIndex) {
                        swiperHeader.slideToLoop(this.realIndex);
                    }
                    if (swiperInfo && swiperInfo.realIndex !== this.realIndex) {
                        swiperInfo.slideToLoop(this.realIndex);
                    }
                },
            },
        });

        // Set initial state for numbers
        updateNavNumbers(0);

        // Add click event listeners to navigation numbers
        el.querySelectorAll('.nav-num').forEach((num) => {
            num.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                if (swiperNavigate) {
                    swiperNavigate.slideToLoop(index);
                }
            });
        });

        // Detect and style second word of h1
        function styleSecondWord() {
            el.querySelectorAll('.section-title h1').forEach(h1 => {
                let words = h1.textContent.trim().split(' ');
                if (words.length > 1) {
                    words[1] = `<span>${words[1]}</span>`;
                    h1.innerHTML = words.join(' ');
                }
            });
        }
        styleSecondWord();
    </script>
@endpush
