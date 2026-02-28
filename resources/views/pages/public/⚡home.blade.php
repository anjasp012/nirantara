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

    <!-- Section: Intro / Philosophy -->
    <section class="section-philosophy py-7 bg-white">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="pe-lg-5">
                        <h6 class="text-primary text-uppercase ls-3 fw-bold mb-3 small">Our Philosophy</h6>
                        <h2 class="display-4 font-tenor text-uppercase mb-4">The Art of <span
                                class="text-primary">Majestic</span> Travel</h2>
                        <p class="text-secondary leading-relaxed mb-4">
                            At Majestic Bali Trip, we believe that travel is a personal narrative. We specialize in
                            private, tailormade journeys that go beyond the surface, connecting you with the soul of
                            Bali through exclusive access and localized expertise.
                        </p>
                        <div class="d-flex align-items-center gap-3">
                            <span class="font-tenor text-uppercase ls-2 small fw-bold">Private</span>
                            <div class="bg-primary" style="width: 30px; height: 1px;"></div>
                            <span class="font-tenor text-uppercase ls-2 small fw-bold">Tailormade</span>
                            <div class="bg-primary" style="width: 30px; height: 1px;"></div>
                            <span class="font-tenor text-uppercase ls-2 small fw-bold">Exclusive</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1000&auto=format&fit=crop"
                            class="img-fluid rounded-4 shadow-lg" alt="Bali Philosophy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Featured Destinations -->
    <section class="section-destinations py-7 bg-light-soft">
        <div class="container">
            <div class="text-center mb-6" data-aos="fade-up">
                <h6 class="text-primary text-uppercase ls-3 fw-bold mb-2 small">Explore the Island</h6>
                <h2 class="h1 font-tenor text-uppercase">Iconic Destinations</h2>
                <div class="mx-auto bg-primary mt-3" style="width: 40px; height: 2px;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card-destination">
                        <div class="img-container">
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=800&auto=format&fit=crop"
                                alt="Ubud">
                        </div>
                        <div class="card-content p-4 text-center">
                            <h4 class="font-tenor text-uppercase mb-2">Ubud</h4>
                            <p class="small text-muted mb-0">Cultural Heart & Emerald Terraces</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-destination">
                        <div class="img-container">
                            <img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=800&auto=format&fit=crop"
                                alt="Uluwatu">
                        </div>
                        <div class="card-content p-4 text-center">
                            <h4 class="font-tenor text-uppercase mb-2">Uluwatu</h4>
                            <p class="small text-muted mb-0">Clifftop Temples & Azure Horizons</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-destination">
                        <div class="img-container">
                            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=800&auto=format&fit=crop"
                                alt="Nusa Penida">
                        </div>
                        <div class="card-content p-4 text-center">
                            <h4 class="font-tenor text-uppercase mb-2">Nusa Penida</h4>
                            <p class="small text-muted mb-0">Rugged Beauty & Pristine Bays</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Why Choose Us -->
    <section class="section-why py-7 bg-white">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <h6 class="text-primary text-uppercase ls-3 fw-bold mb-3 small">The Majestic Difference</h6>
                    <h2 class="h1 font-tenor text-uppercase mb-4">Why Travel With Us?</h2>
                    <p class="text-secondary mb-5">We go beyond the traditional tour to provide a service that is as
                        unique as your own signature.</p>

                    <div class="why-item d-flex gap-3 mb-4">
                        <div class="icon-box text-primary fs-4"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h5 class="font-tenor text-uppercase mb-2">Certified Expertise</h5>
                            <p class="small text-muted mb-0">Our guides are not just drivers, but certified destination
                                experts with deep local knowledge.</p>
                        </div>
                    </div>
                    <div class="why-item d-flex gap-3">
                        <div class="icon-box text-primary fs-4"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <h5 class="font-tenor text-uppercase mb-2">24/7 Support</h5>
                            <p class="small text-muted mb-0">Your peace of mind is our priority, with around-the-clock
                                assistance available for all clients.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mb-3 overflow-hidden rounded-4 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=600&auto=format&fit=crop"
                                    class="img-fluid hover-zoom" alt="Feature 1">
                            </div>
                            <div class="overflow-hidden rounded-4 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=600&auto=format&fit=crop"
                                    class="img-fluid hover-zoom" alt="Feature 3">
                            </div>
                        </div>
                        <div class="col-6 pt-5">
                            <div class="h-100 overflow-hidden rounded-4 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=600&auto=format&fit=crop"
                                    class="img-fluid h-100 object-fit-cover hover-zoom" alt="Feature 2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Curated Packages -->
    <section class="section-packages py-7 bg-light-soft border-top border-bottom">
        <div class="container">
            <div class="row justify-content-between align-items-center mb-3 mb-md-5" data-aos="fade-up">
                <div class="col-lg-6">
                    <h6 class="text-primary text-uppercase ls-3 fw-bold mb-2 small">Inspiration</h6>
                    <h2 class="h1 font-tenor text-uppercase">Curated Collections</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 fw-bold ls-1 btn-sm">View All
                        Packages</a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-up">
                    <div
                        class="package-horizontal rounded-4 bg-white shadow-sm overflow-hidden d-flex flex-column flex-md-row">
                        <div class="package-img col-md-5">
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=600&auto=format&fit=crop"
                                class="h-100 w-100 object-fit-cover" alt="Package 1">
                        </div>
                        <div class="package-body col-md-7 p-4 p-xl-5">
                            <span class="text-primary small fw-black ls-2 text-uppercase mb-2 d-block">Immersion</span>
                            <h4 class="font-tenor text-uppercase mb-3">Spiritual Heart</h4>
                            <p class="small text-muted mb-4 lead">A deep dive into Ubud and Sidemen's ancient temples.
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-dark fs-5">From $850</span>
                                <a href="#"
                                    class="text-primary text-decoration-none fw-black ls-1 small text-uppercase">Detail
                                    <i class="bi bi-chevron-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="package-horizontal rounded-4 bg-white shadow-sm overflow-hidden d-flex flex-column flex-md-row">
                        <div class="package-img col-md-5">
                            <img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=600&auto=format&fit=crop"
                                class="h-100 w-100 object-fit-cover" alt="Package 2">
                        </div>
                        <div class="package-body col-md-7 p-4 p-xl-5">
                            <span
                                class="text-primary small fw-black ls-2 text-uppercase mb-2 d-block">Refinement</span>
                            <h4 class="font-tenor text-uppercase mb-3">Azure Peaks</h4>
                            <p class="small text-muted mb-4 lead">Experience Uluwatu's luxury clifftop living.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-dark fs-5">From $1,200</span>
                                <a href="#"
                                    class="text-primary text-decoration-none fw-black ls-1 small text-uppercase">Detail
                                    <i class="bi bi-chevron-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Testimonial Slider -->
    <section class="section-testimonial py-7 bg-white">
        <div class="container">
            <div class="swiper swiper-testimonial" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide h-auto">
                        <div class="testimonial-card text-center px-lg-5">
                            <i class="bi bi-chat-left-quote text-primary fs-1 mb-4 d-block"></i>
                            <h3 class="font-tenor fst-italic leading-relaxed mb-5 h2 text-dark">
                                "The level of personalization was breathtaking. Every detail of our private trip was
                                handled
                                with elegance and care."
                            </h3>
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <img src="https://i.pravatar.cc/100?u=sarah" class="rounded-circle shadow-sm"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="text-start">
                                    <h6 class="mb-0 font-tenor text-uppercase ls-1 small">Eleanor & Arthur</h6>
                                    <span class="text-muted small ls-1 text-uppercase"
                                        style="font-size: 0.65rem;">London, United Kingdom</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide h-auto">
                        <div class="testimonial-card text-center px-lg-5">
                            <i class="bi bi-chat-left-quote text-primary fs-1 mb-4 d-block"></i>
                            <h3 class="font-tenor fst-italic leading-relaxed mb-5 h2 text-dark">
                                "Majestic Bali Trip turned our honeymoon into a dream. Their local knowledge of hidden
                                waterfalls was truly exceptional."
                            </h3>
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <img src="https://i.pravatar.cc/100?u=james" class="rounded-circle shadow-sm"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="text-start">
                                    <h6 class="mb-0 font-tenor text-uppercase ls-1 small">James & Sophia</h6>
                                    <span class="text-muted small ls-1 text-uppercase" style="font-size: 0.65rem;">New
                                        York, USA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="swiper-slide h-auto">
                        <div class="testimonial-card text-center px-lg-5">
                            <i class="bi bi-chat-left-quote text-primary fs-1 mb-4 d-block"></i>
                            <h3 class="font-tenor fst-italic leading-relaxed mb-5 h2 text-dark">
                                "A perfectly curated experience. From the private villa selection to the expert guides,
                                everything was top-tier."
                            </h3>
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <img src="https://i.pravatar.cc/100?u=oliver" class="rounded-circle shadow-sm"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="text-start">
                                    <h6 class="mb-0 font-tenor text-uppercase ls-1 small">Oliver & Isabella</h6>
                                    <span class="text-muted small ls-1 text-uppercase"
                                        style="font-size: 0.65rem;">Sydney, Australia</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination position-relative mt-5"></div>
            </div>
        </div>
    </section>

    <!-- Section: Consultation -->
    <section class="section-consult py-10 position-relative overflow-hidden">
        <div class="consult-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1920&auto=format&fit=crop"
                alt="Bali Landscape at Sunrise" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="consult-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-4" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h6 class="text-primary text-uppercase ls-4 fw-bold mb-4 small">Begin Your Journey</h6>
                    <h2 class="display-4 font-tenor text-uppercase text-white mb-5">Talk to a Destination Expert</h2>
                    <p class="text-white-50 mb-5 fs-5">Our experts are ready to curate your dream Bali narrative.
                        Experience travel that is exclusively yours.</p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-2">
                        <a href="#" class="btn btn-primary rounded-pill px-5 py-3 fw-black ls-2">REQUEST A
                            QUOTE</a>
                        <a href="tel:+62812345678"
                            class="btn btn-outline-light rounded-pill px-5 py-3 fw-black ls-2"><i
                                class="bi bi-whatsapp me-2"></i> CHAT WITH US</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            var el = $wire.$el;
            var swiperHeader, swiperNavigate, swiperInfo;

            // Swiper Initializations (Maintain header functionality)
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
                        if (!swiperNavigate || swiperNavigate.realIndex === this.realIndex) return;
                        swiperNavigate.slideToLoop(this.realIndex);
                    },
                },
            });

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
                allowTouchMove: false
            });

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

            swiperNavigate = new Swiper(el.querySelector('.swiper-header-navigate'), {
                slidesPerView: 2.3,
                spaceBetween: 20,
                loop: true,
                speed: 900,
                autoplay: {
                    delay: 3500,
                    disableOnInteraction: true
                },
                loopedSlides: 4,
                navigation: {
                    nextEl: el.querySelector('.btn-next'),
                    prevEl: el.querySelector('.btn-prev')
                },
                pagination: false,
                watchSlidesProgress: true,
                on: {
                    slideChange: function() {
                        updateNavNumbers(this.realIndex);
                        if (swiperHeader && swiperHeader.realIndex !== this.realIndex) swiperHeader.slideToLoop(this
                            .realIndex);
                        if (swiperInfo && swiperInfo.realIndex !== this.realIndex) swiperInfo.slideToLoop(this
                            .realIndex);
                    },
                },
            });

            new Swiper(el.querySelector('.swiper-testimonial'), {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                speed: 800,
                autoplay: {
                    delay: 5000,
                },
                pagination: {
                    el: el.querySelector('.swiper-pagination'),
                    clickable: true,
                },
            });

            updateNavNumbers(0);
            el.querySelectorAll('.nav-num').forEach((num) => {
                num.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    if (swiperNavigate) swiperNavigate.slideToLoop(index);
                });
            });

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
