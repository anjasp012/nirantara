<?php
use Livewire\Component;
?>

<div>
    <!-- Section: About Hero -->
    <header class="header-about py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1920&auto=format&fit=crop"
                alt="Bali Sunset" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.home')); ?>"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">The Majestic Soul</h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    <!-- Section: Our Story -->
    <section class="section-story py-10 bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="story-image-overlap">
                        <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1000&auto=format&fit=crop"
                            class="main-img img-fluid shadow-lg" alt="Majestic Bali View">
                        <img src="https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=600&auto=format&fit=crop"
                            class="sub-img shadow-sm" alt="Bali Traditional">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="ps-lg-5">
                        <h6 class="text-primary text-uppercase ls-3 fw-bold mb-3 small">Our Legacy</h6>
                        <h2 class="h1 font-tenor text-uppercase mb-4">A Journey Beyond the Ordinary</h2>
                        <p class="text-secondary leading-relaxed mb-4">
                            Founded by a group of passionate Bali enthusiasts and local experts, Majestic Bali Trip was
                            born from a shared vision: to redefine luxury travel as a deeply personal and soul-stirring
                            experience. We believe that true luxury isn't just about five-star stays, but about the
                            rarity of
                            the moments you share and the authenticity of the places you discover.
                        </p>
                        <p class="text-secondary leading-relaxed mb-5">
                            Our team of certified destination experts works tirelessly to peel back the layers of the
                            island, offering our guests exclusive access to Bali's most sacred temples, hidden natural
                            wonders, and artistic treasures that remain untouched by mass tourism.
                        </p>
                        <div class="row g-4 border-top pt-5">
                            <div class="col-6">
                                <h4 class="font-tenor h2 text-primary mb-1">12+</h4>
                                <p class="text-muted small ls-1 text-uppercase">Years Expertise</p>
                            </div>
                            <div class="col-6">
                                <h4 class="font-tenor h2 text-primary mb-1">500+</h4>
                                <p class="text-muted small ls-1 text-uppercase">Curated Tours</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Core Values -->
    <section class="section-values py-10 bg-light-soft border-top border-bottom">
        <div class="container">
            <div class="text-center mb-10" data-aos="fade-up">
                <h6 class="text-primary text-uppercase ls-3 fw-bold mb-2 small">What We Stand For</h6>
                <h2 class="h1 font-tenor text-uppercase">Our Core Philosophies</h2>
                <div class="mx-auto bg-primary mt-3" style="width: 40px; height: 2px;"></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="value-card h-100">
                        <div class="icon-box"><i class="bi bi-heart-pulse"></i></div>
                        <h4 class="font-tenor text-uppercase mb-3">Authentic Connection</h4>
                        <p class="text-muted mb-0">We prioritize genuine interactions with local communities and
                            rituals,
                            ensuring your journey respects and celebrates Balinese culture.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="value-card h-100">
                        <div class="icon-box"><i class="bi bi-gem"></i></div>
                        <h4 class="font-tenor text-uppercase mb-3">Uncompromising Luxury</h4>
                        <p class="text-muted mb-0">From private villa selections to expert-led guides, every logistical
                            detail is refined to the highest standard of elegance and comfort.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="value-card h-100">
                        <div class="icon-box"><i class="bi bi-leaf"></i></div>
                        <h4 class="font-tenor text-uppercase mb-3">Mindful Stewardship</h4>
                        <p class="text-muted mb-0">We are committed to sustainable travel practices that preserve Bali's
                            natural beauty and cultural integrity for generations to come.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Consultation (Re-usable Premium CTA) -->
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
                        <a href="tel:+62812345678" class="btn btn-outline-light rounded-pill px-5 py-3 fw-black ls-2"><i
                                class="bi bi-whatsapp me-2"></i> CHAT WITH US</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div><?php /**PATH C:\laragon\www\majesticbalitrip\storage\framework/views/livewire/views/3bb758b7.blade.php ENDPATH**/ ?>