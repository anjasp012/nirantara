<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

@push('styles')
    <style>
        .testimonial-masonry {
            column-count: 3;
            column-gap: 2rem;
            padding: 2rem 0;
        }

        @media (max-width: 991px) {
            .testimonial-masonry {
                column-count: 2;
            }
        }

        @media (max-width: 768px) {
            .testimonial-masonry {
                column-count: 1;
            }
        }

        .testimonial-card {
            break-inside: avoid;
            margin-bottom: 2rem;
            background: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.02);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.06);
        }

        .quote-icon {
            font-size: 4rem;
            color: rgba(var(--bs-primary-rgb), 0.1);
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            line-height: 1;
            font-family: serif;
            z-index: 0;
        }

        .testimonial-content {
            position: relative;
            z-index: 1;
        }

        .star-rating i {
            color: #d4af37;
            /* Luxury Gold */
            font-size: 0.9rem;
            margin-right: 0.1rem;
        }
    </style>
@endpush

<div>
    {{-- Hero Section --}}
    <header class="header-gallery py-10 position-relative overflow-hidden" style="height: 50vh; min-height: 400px;">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1200" alt="Testimonials Hero"
                class="w-100 h-100 object-fit-cover" style="filter: brightness(0.7);">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"
            style="background: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(0,0,0,0.8));"></div>
        <div class="container position-relative z-1 text-center py-5 d-flex flex-column justify-content-center h-100"
            data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50" wire:navigate>Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Testimonials</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-3 ls-4">Guest Stories</h1>
            <p class="text-white-50 font-tenor fs-5 mb-0 mx-auto" style="max-width: 600px;">Read about the unforgettable
                journeys and curated experiences from our esteemed guests.</p>
        </div>
    </header>

    {{-- Testimonials Section --}}
    <section class="py-10" style="background-color: #fafafa;">
        <div class="container py-5">
            {{-- Analytics / Social Proof --}}
            <div class="row text-center mb-5 pb-4 border-bottom border-dark-subtle" data-aos="fade-up">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h2 class="display-4 font-tenor fw-normal text-primary mb-2">4.9/5</h2>
                    <div class="star-rating mb-2">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.75rem;">Average Rating
                    </p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 border-start border-end border-dark-subtle">
                    <h2 class="display-4 font-tenor fw-normal text-primary mb-2">1,200+</h2>
                    <i class="bi bi-emoji-smile fs-4 text-muted d-block mb-2"></i>
                    <p class="text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.75rem;">Happy
                        Travelers</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-4 font-tenor fw-normal text-primary mb-2">10+</h2>
                    <i class="bi bi-award fs-4 text-muted d-block mb-2"></i>
                    <p class="text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.75rem;">Years of
                        Excellence</p>
                </div>
            </div>

            <div class="testimonial-masonry">
                {{-- Testimonial 1 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">Exceeded all expectations</h5>
                        <p class="text-muted" style="line-height: 1.8;">"Nirantara Voyages curated the perfect
                            itinerary for our honeymoon. Every detail was flawlessly executed, from the private villas
                            to the secluded beach dinners. Our guide, Wayan, was incredibly knowledgeable. Truly a
                            5-star experience."</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Sarah+Jenkins&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">Sarah & Mark Jenkins</h6>
                                <small class="text-muted">From United Kingdom</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 2 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">A deeply spiritual journey</h5>
                        <p class="text-muted" style="line-height: 1.8;">"As a solo traveler seeking a cultural reset, I
                            was blown away by the depth of experiences offered. Visiting the Besakih Temple and
                            partaking in a private water blessing changed how I view the world."</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Elena+Rostova&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">Elena Rostova</h6>
                                <small class="text-muted">From Germany</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 3 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-half"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">Perfect balance of adventure and luxury</h5>
                        <p class="text-muted" style="line-height: 1.8;">"We wanted to hike Mount Batur but without the
                            typical crowded tourist feel. Nirantara ensured we had a private guide, an alternate route,
                            and a luxurious hot spring session afterwards. Highly recommended for those who want luxury
                            adventure!"</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=David+Chen&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">David Chen Family</h6>
                                <small class="text-muted">From Singapore</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 4 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">Unparalleled Service</h5>
                        <p class="text-muted" style="line-height: 1.8;">"I've used many luxury tour operators
                            globally, and Nirantara Voyages ranks among the very best. From the VIP airport fast-track
                            to the seamless transfers in luxury SUVs, everything felt effortless."</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Michael+A&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">Michael Anderson</h6>
                                <small class="text-muted">From United States</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 5 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">Stunning Nusa Penida</h5>
                        <p class="text-muted" style="line-height: 1.8;">"Nusa Penida was the highlight of our trip.
                            Our guide knew all the secret spots to avoid the large crowds at Kelingking Beach. They even
                            took amazing drone shots for us. An unforgettable day."</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Sofia+M&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">Sofia Martinez</h6>
                                <small class="text-muted">From Spain</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Testimonial 6 --}}
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="quote-icon">"</div>
                    <div class="testimonial-content">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="font-tenor mb-3 fw-normal">Magical Uluwatu Sunset</h5>
                        <p class="text-muted" style="line-height: 1.8;">"The VIP seating arranged for the Kecak Dance
                            allowed us to experience the performance without the stress of fighting for spots. We ended
                            the evening eating fresh seafood on the beach. Perfection."</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Hiroshi+T&background=random&color=fff"
                                alt="Avatar" class="rounded-circle" width="45" height="45">
                            <div>
                                <h6 class="mb-0 font-tenor text-uppercase"
                                    style="font-size: 0.85rem; letter-spacing: 1px;">Hiroshi Tanaka</h6>
                                <small class="text-muted">From Japan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('public.packages') }}"
                    class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold text-uppercase"
                    style="letter-spacing: 2px; font-size: 0.85rem;" wire:navigate>
                    Discover Our Packages
                </a>
            </div>
        </div>
    </section>
</div>
