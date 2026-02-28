<?php

$lines = file('home.blade.php');

// Find where header ends (around line 305)
$header_end = 0;
foreach ($lines as $index => $line) {
    if (strpos($line, '</header>') !== false) {
        $header_end = $index;
        // There are two closing headers in the file (see step 1091 lines 304 and 305)
        // Find the second one
        if (strpos($lines[$index + 1], '</header>') !== false) {
            $header_end = $index + 1;
        }
        break;
    }
}

// Keep everything up to the end of header
$new_content_raw = implode("", array_slice($lines, 0, $header_end + 1));

// Add the old sections from step 1091, but mix in Stats and Parallax
$mix_html = <<<'HTML'

    <!-- ===================== STATS BAR (NEW) ===================== -->
    <section class="stats-bar">
        <div class="container">
            <div class="row text-center">
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="0">
                    <h3 class="stats-number">5,000+</h3>
                    <p class="stats-label">Happy Travelers</p>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="stats-number">150+</h3>
                    <p class="stats-label">Destinations</p>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="stats-number">4.9</h3>
                    <p class="stats-label">Average Rating</p>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="stats-number">8+</h3>
                    <p class="stats-label">Years Experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION (ORIGINAL) -->
    <section id="about" class="position-relative d-flex align-items-center" style="min-height: 100vh;">
        <!-- Background -->
        <div class="position-absolute w-100 h-100 top-0 start-0" style="z-index: 0;">
            <img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=2070&auto=format&fit=crop"
                class="w-100 h-100 object-fit-cover" alt="Uluwatu Sunset Background">
            <div class="position-absolute w-100 h-100 top-0 start-0"
                style="background: linear-gradient(135deg, rgba(8,8,8,0.95) 0%, rgba(8,8,8,0.6) 100%);"></div>
        </div>

        <div class="container position-relative py-5 my-5" style="z-index: 1;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="section-title mb-4">
                        <span class="text-uppercase tracking-wider text-primary fw-bold d-block mb-3"
                            style="letter-spacing: 3px; font-size: 0.9rem;">The Journey Begins</span>
                        <h2 class="display-4 text-white fw-bold mt-3 mb-0" style="line-height: 1.1;">Discover the True
                            <br><span class="text-transparent"
                                style="-webkit-text-stroke: 1px #fff; color: transparent;">Essence of Bali</span>
                        </h2>
                    </div>
                    <p class="text-white-50 lead mb-5" style="font-size: 1.1rem; line-height: 1.8;">
                        Majestic Bali Trip curates unforgettable luxury experiences across the Island of the Gods. From
                        hidden pristine beaches to ancient spiritual temples, our expert guides ensure every moment is
                        crafted to perfection.
                    </p>
                    <div class="d-flex gap-4 align-items-center flex-wrap">
                        <a href="#" class="btn btn-lg btn-primary btn-explore fw-bold py-3 px-5">
                            <span>Read Our Story</span>
                            <i class="bi bi-arrow-right ms-3"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="glass-feature-card p-4 rounded-4 h-100">
                                <div class="icon-box mb-4 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.1);">
                                    <i class="bi bi-compass text-white fs-3"></i>
                                </div>
                                <h4 class="text-white fw-bold mb-3">Expert Guides</h4>
                                <p class="text-white-50 mb-0">Local professionals deeply passionate about sharing
                                    Bali's hidden treasures.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="glass-feature-card p-4 rounded-4 h-100">
                                <div class="icon-box mb-4 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.1);">
                                    <i class="bi bi-shield-check text-white fs-3"></i>
                                </div>
                                <h4 class="text-white fw-bold mb-3">Safe & Secure</h4>
                                <p class="text-white-50 mb-0">Premium transport and meticulously vetted experiences for
                                    your peace of mind.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="glass-feature-card p-4 rounded-4 h-100">
                                <div class="icon-box mb-4 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.1);">
                                    <i class="bi bi-gem text-white fs-3"></i>
                                </div>
                                <h4 class="text-white fw-bold mb-3">Luxury Touch</h4>
                                <p class="text-white-50 mb-0">From accommodations to dining, experience the finest
                                    quality of service.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="glass-feature-card p-4 rounded-4 h-100">
                                <div class="icon-box mb-4 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.1);">
                                    <i class="bi bi-heart text-white fs-3"></i>
                                </div>
                                <h4 class="text-white fw-bold mb-3">Custom Routes</h4>
                                <p class="text-white-50 mb-0">Tailor-made itineraries crafted specifically to match
                                    your desires.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINATIONS SECTION (ORIGINAL) -->
    <section id="destinations" class="py-5 position-relative bg-light">
        <div class="container py-5 my-5">
            <div class="row mb-5 align-items-end" data-aos="fade-up">
                <div class="col-lg-8">
                    <div class="section-title">
                        <span class="text-uppercase tracking-wider text-primary fw-bold d-block mb-3"
                            style="letter-spacing: 3px; font-size: 0.9rem;">Destinations</span>
                        <h2 class="display-4 text-dark fw-bold mb-0">Unveiling Bali's <br><span
                                class="text-transparent"
                                style="-webkit-text-stroke: 1px #1a1a1a; color: transparent;">Finest</span></h2>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="#" class="btn btn-outline-dark rounded-pill px-4 py-3 text-uppercase fw-bold"
                        style="letter-spacing: 1px; font-size: 0.8rem;">View All Destinations</a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <a href="#" class="text-decoration-none">
                        <div class="destination-card position-relative overflow-hidden rounded-4">
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=600&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Ubud">
                            <div class="card-overlay position-absolute top-0 start-0 w-100 h-100"></div>

                            <div class="card-content position-absolute bottom-0 start-0 w-100 p-4">
                                <div class="d-flex justify-content-between align-items-end">
                                    <div>
                                        <h3 class="text-white fw-bold mb-1">Ubud</h3>
                                        <p class="text-white-50 mb-0 d-flex align-items-center gap-2"><i
                                                class="bi bi-geo-alt"></i> Central Bali</p>
                                    </div>
                                    <div
                                        class="icon-circle rounded-circle bg-white d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-up-right text-dark fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <a href="#" class="text-decoration-none">
                        <div class="destination-card position-relative overflow-hidden rounded-4">
                            <img src="https://images.unsplash.com/photo-1577717903315-1691ae25ab3f?q=80&w=2070&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Nusa Penida">
                            <div class="card-overlay position-absolute top-0 start-0 w-100 h-100"></div>

                            <div class="card-content position-absolute bottom-0 start-0 w-100 p-4">
                                <div class="d-flex justify-content-between align-items-end">
                                    <div>
                                        <h3 class="text-white fw-bold mb-1">Nusa Penida</h3>
                                        <p class="text-white-50 mb-0 d-flex align-items-center gap-2"><i
                                                class="bi bi-geo-alt"></i> Southeast Islands</p>
                                    </div>
                                    <div
                                        class="icon-circle rounded-circle bg-white d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-up-right text-dark fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                    <a href="#" class="text-decoration-none">
                        <div class="destination-card position-relative overflow-hidden rounded-4">
                            <img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?q=80&w=2070&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Seminyak">
                            <div class="card-overlay position-absolute top-0 start-0 w-100 h-100"></div>

                            <div class="card-content position-absolute bottom-0 start-0 w-100 p-4">
                                <div class="d-flex justify-content-between align-items-end">
                                    <div>
                                        <h3 class="text-white fw-bold mb-1">Seminyak</h3>
                                        <p class="text-white-50 mb-0 d-flex align-items-center gap-2"><i
                                                class="bi bi-geo-alt"></i> South Coast</p>
                                    </div>
                                    <div
                                        class="icon-circle rounded-circle bg-white d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-up-right text-dark fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES SECTION (ORIGINAL) -->
    <section id="packages" class="py-5 position-relative bg-white">
        <div class="container py-5 my-lg-5">
            <div class="text-center mb-5 pb-3" data-aos="fade-up">
                <span class="text-uppercase tracking-wider text-primary fw-bold d-block mb-3"
                    style="letter-spacing: 3px; font-size: 0.9rem;">Curated Experiences</span>
                <h2 class="display-4 text-dark fw-bold mb-0">Featured <span class="text-transparent"
                        style="-webkit-text-stroke: 1px #1a1a1a; color: transparent;">Packages</span></h2>
            </div>

            <div class="row g-4">
                <!-- Package Card 1 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="package-card h-100 rounded-4 overflow-hidden position-relative">
                        <div class="position-relative overflow-hidden" style="height: 250px;">
                            <img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?q=80&w=600&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Honeymoon Package">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-primary text-white fw-medium px-3 py-2 rounded-pill"
                                    style="backdrop-filter: blur(5px); background: rgba(var(--bs-primary-rgb), 0.8) !important;">Best
                                    Seller</span>
                            </div>
                        </div>
                        <div class="p-4 card-body-glass"
                            style="z-index: 2; position: relative; background: rgba(255,255,255,0.95); border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 -10px 30px rgba(0,0,0,0.05);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><i
                                        class="bi bi-clock me-1"></i> 5D / 4N</span>
                                <div class="d-flex text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <h3 class="text-dark fw-bold h4 mb-3">Romantic Bali Getaway</h3>
                            <p class="text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6;">Experience
                                the
                                ultimate romantic escape with private villa stays, candlelit dinners, and couples spa
                                treatments.</p>
                            <div class="d-flex justify-content-between align-items-center pt-3"
                                style="border-top: 1px solid rgba(0,0,0,0.1);">
                                <div>
                                    <span class="text-secondary d-block" style="font-size: 0.8rem;">Starting
                                        from</span>
                                    <span class="text-dark fw-bold fs-5">$899</span>
                                </div>
                                <a href="#"
                                    class="btn btn-outline-dark rounded-pill px-4 py-2 btn-sm fw-bold">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Package Card 2 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="package-card h-100 rounded-4 overflow-hidden position-relative">
                        <div class="position-relative overflow-hidden" style="height: 250px;">
                            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=600&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Adventure Package">
                        </div>
                        <div class="p-4 card-body-glass"
                            style="z-index: 2; position: relative; background: rgba(255,255,255,0.95); border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 -10px 30px rgba(0,0,0,0.05);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><i
                                        class="bi bi-clock me-1"></i> 7D / 6N</span>
                                <div class="d-flex text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-half"></i>
                                </div>
                            </div>
                            <h3 class="text-dark fw-bold h4 mb-3">Adrenaline Explorer</h3>
                            <p class="text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6;">Fuel your
                                adventurous spirit with volcano trekking, white water rafting, and hidden waterfall
                                discoveries.</p>
                            <div class="d-flex justify-content-between align-items-center pt-3"
                                style="border-top: 1px solid rgba(0,0,0,0.1);">
                                <div>
                                    <span class="text-secondary d-block" style="font-size: 0.8rem;">Starting
                                        from</span>
                                    <span class="text-dark fw-bold fs-5">$649</span>
                                </div>
                                <a href="#"
                                    class="btn btn-outline-dark rounded-pill px-4 py-2 btn-sm fw-bold">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Package Card 3 -->
                <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                    <div class="package-card h-100 rounded-4 overflow-hidden position-relative">
                        <div class="position-relative overflow-hidden" style="height: 250px;">
                            <img src="https://images.unsplash.com/photo-1544644181-1484b3f8c85e?q=80&w=600&auto=format&fit=crop"
                                class="w-100 h-100 object-fit-cover card-img" alt="Cultural Package">
                        </div>
                        <div class="p-4 card-body-glass"
                            style="z-index: 2; position: relative; background: rgba(255,255,255,0.95); border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 -10px 30px rgba(0,0,0,0.05);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><i
                                        class="bi bi-clock me-1"></i> 4D / 3N</span>
                                <div class="d-flex text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <h3 class="text-dark fw-bold h4 mb-3">Immersive Culture</h3>
                            <p class="text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6;">Deep dive
                                into
                                Balinese heritage through traditional cooking classes, temple ceremonies, and artisan
                                crafts.</p>
                            <div class="d-flex justify-content-between align-items-center pt-3"
                                style="border-top: 1px solid rgba(0,0,0,0.1);">
                                <div>
                                    <span class="text-secondary d-block" style="font-size: 0.8rem;">Starting
                                        from</span>
                                    <span class="text-dark fw-bold fs-5">$499</span>
                                </div>
                                <a href="#"
                                    class="btn btn-outline-dark rounded-pill px-4 py-2 btn-sm fw-bold">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== PARALLAX CTA (NEW) ===================== -->
    <section class="parallax-cta">
        <div class="parallax-cta-overlay"></div>
        <div class="container position-relative z-1 text-center text-white" data-aos="zoom-in">
            <i class="bi bi-quote display-4 opacity-50"></i>
            <h2 class="display-5 fw-light fst-italic my-4 px-lg-5">"Bali is not just a place, it's a mood, it's magical. It's a tropical state of mind."</h2>
            <p class="lead opacity-75">— Anonymous Traveler</p>
        </div>
    </section>

    <!-- ===================== GALLERY STRIP (NEW) ===================== -->
    <section class="py-6 overflow-hidden bg-white">
        <div class="container-fluid p-0">
            <div class="text-center mb-5">
                <span class="section-label" data-aos="fade-up">Moments</span>
                <h2 class="section-heading" data-aos="fade-up" data-aos-delay="100">Captured Memories</h2>
            </div>
            <div class="gallery-strip">
                <div class="gallery-track">
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1577717903315-1691ae25ab3f?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1518548419970-58e3b4079bdc?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1544644181-1484b3f8c85e?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <!-- Duplicated for seamless loop -->
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1577717903315-1691ae25ab3f?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&q=80&w=400&h=500" alt=""></div>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFITS SECTION (RECONSTRUCTED) -->
    <section id="benefits" class="py-5 bg-white">
        <div class="container py-5 my-5">
            <div class="text-center mb-5 pb-3">
                <span class="text-uppercase tracking-wider text-primary fw-bold d-block mb-3"
                    style="letter-spacing: 3px; font-size: 0.9rem;">Why Choose Us</span>
                <h2 class="display-4 text-dark fw-bold mb-0">Our <span class="text-transparent"
                        style="-webkit-text-stroke: 1px #1a1a1a; color: transparent;">Benefits</span></h2>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4 benefit-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded-circle mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Safe & Reliable</h4>
                    <p class="text-muted pb-0">Experienced guides and premium transports ensuring your safety.</p>
                </div>
                <div class="col-md-4 benefit-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded-circle mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-badge fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Expert Guides</h4>
                    <p class="text-muted mb-0">Local professionals sharing rich cultural stories and hidden spots.</p>
                </div>
                <div class="col-md-4 benefit-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded-circle mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-star fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Luxury Touch</h4>
                    <p class="text-muted mb-0">Curated high-end experiences offering unmatched comfort and elegance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION (ORIGINAL RECONSTRUCTED) -->
    <section class="py-5 bg-light" id="testimonials">
        <div class="container py-5 my-lg-5">
            <div class="text-center mb-5">
                <span class="section-label" data-aos="fade-up">Testimonials</span>
                <h2 class="section-heading" data-aos="fade-up" data-aos-delay="100">What Travelers Say</h2>
            </div>

            <div class="row position-relative">
                <div class="col-12">
                    <div class="swiper swiper-testimonials overflow-hidden py-4 px-2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide h-auto">
                                <div class="testimonial-card">
                                    <div class="testimonial-stars mb-3">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                    </div>
                                    <p class="mb-4">"An absolutely magical experience! The team arranged everything perfectly. The sunrise trek was breathtaking."</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=random&size=48" class="rounded-circle" alt="">
                                        <div>
                                            <h6 class="mb-0">Sarah Johnson</h6>
                                            <small class="text-muted">Australia</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide h-auto">
                                <div class="testimonial-card">
                                    <div class="testimonial-stars mb-3">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                    </div>
                                    <p class="mb-4">"Best travel agency we've used. The private villa and custom itinerary made our honeymoon truly special."</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name=Michael+Chen&background=random&size=48" class="rounded-circle" alt="">
                                        <div>
                                            <h6 class="mb-0">Michael Chen</h6>
                                            <small class="text-muted">Singapore</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide h-auto">
                                <div class="testimonial-card">
                                    <div class="testimonial-stars mb-3">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                    </div>
                                    <p class="mb-4">"From start to finish, everything was handled with care and attention to detail. Can't recommend enough!"</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name=Emma+Wilson&background=random&size=48" class="rounded-circle" alt="">
                                        <div>
                                            <h6 class="mb-0">Emma Wilson</h6>
                                            <small class="text-muted">United Kingdom</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="swiper-slide h-auto">
                                <div class="testimonial-card">
                                    <div class="testimonial-stars mb-3">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                    </div>
                                    <p class="mb-4">"Absolutely stunning destinations curated uniquely for us. They showed us parts of Bali we had never seen."</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name=Lisa+Wang&background=random&size=48" class="rounded-circle" alt="">
                                        <div>
                                            <h6 class="mb-0">Lisa Wang</h6>
                                            <small class="text-muted">Canada</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination position-relative mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER (ORIGINAL RECONSTRUCTED) -->
    <footer class="bg-white border-top">
        <div class="container">
            <div class="row g-4 mb-5 pt-5 pb-3">
                <div class="col-lg-4">
                    <h3 class="fw-bold fs-4 mb-3">Majestic<span class="text-primary">.</span></h3>
                    <p class="text-secondary small lh-lg mb-4">
                        Majestic Bali trip is a distinguished travel agency committed to delivering unparalleled, bespoke travel experiences designed to exceed the expectations of discerning travelers.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-dark border-0 bg-light rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-dark border-0 bg-light rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-dark border-0 bg-light rounded-circle" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="text-dark fw-bold mb-4">Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">About Us</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Destinations</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Tour Packages</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Our Benefits</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Testimonials</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="text-dark fw-bold mb-4">Support</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Contact Us</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">FAQs</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Booking Policy</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Privacy Policy</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none footer-link">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5 class="text-dark fw-bold mb-4">Contact Info</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-geo-alt text-primary mt-1"></i>
                            <span class="text-secondary">Jl. Sunset Road No. 88, Seminyak, Bali</span>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <i class="bi bi-envelope text-primary"></i>
                            <a href="mailto:info@majesticbalitrip.com" class="text-secondary text-decoration-none footer-link">info@majesticbalitrip.com</a>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <i class="bi bi-telephone text-primary"></i>
                            <a href="tel:+6281234567890" class="text-secondary text-decoration-none footer-link">+62 812 3456 7890</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container border-top border-light-subtle">
            <div class="py-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <p class="text-secondary mb-0 small">© {{ date('Y') }} Majestic Bali Trip. All rights reserved.</p>
                <p class="text-secondary mb-0 small mt-2 mt-md-0 d-flex align-items-center gap-1">
                    Crafted with <i class="bi bi-heart-fill text-danger fs-6"></i> in Bali
                </p>
            </div>
        </div>
    </footer>
HTML;

// In blade, the JS scripts start with @push('scripts')
// Find scripts
$scripts_start = count($lines);
foreach ($lines as $index => $line) {
    if (strpos($line, '@push(\'scripts\')') !== false) {
        $scripts_start = $index;
        break;
    }
}

$scripts_content = implode("", array_slice($lines, $scripts_start));

$final_html = $new_content_raw . $mix_html . "\n</div>\n\n" . $scripts_content;

file_put_contents('c:/laragon/www/majesticbalitrip/resources/views/pages/public/⚡home.blade.php', $final_html);

echo "Successfully combined original sections with new style sections.";
