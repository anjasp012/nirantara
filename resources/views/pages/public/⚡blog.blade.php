<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

@push('styles')
    <style>
        .blog-hero {
            position: relative;
            background: #000;
            color: #fff;
            padding: 8rem 0 4rem;
        }

        .blog-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.6;
        }

        .blog-filter .nav-link {
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }

        .blog-filter .nav-link:hover,
        .blog-filter .nav-link.active {
            color: var(--bs-primary);
            border-color: var(--bs-primary);
            background: rgba(var(--bs-primary-rgb), 0.05);
        }

        .blog-card {
            border: none;
            border-radius: 0;
            background: transparent;
            transition: transform 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-thumbnail-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            aspect-ratio: 4/3;
            margin-bottom: 1.5rem;
        }

        .blog-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-card:hover .blog-thumbnail {
            transform: scale(1.05);
        }

        .blog-category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            backdrop-filter: blur(4px);
        }

        .featured-article {
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        .featured-article-img {
            width: 100%;
            height: 100%;
            min-height: 400px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .featured-article:hover .featured-article-img {
            transform: scale(1.03);
        }

        .featured-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.1));
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
        }

        @media (max-width: 768px) {
            .featured-overlay {
                padding: 1.5rem;
            }
        }
    </style>
@endpush

<div>
    {{-- Hero Section --}}
    <header class="header-gallery py-10 position-relative overflow-hidden" style="height: 50vh; min-height: 400px;">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1920" alt="Travel Blog Hero"
                class="w-100 h-100 object-fit-cover" style="filter: brightness(0.6);">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"
            style="background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));"></div>
        <div class="container position-relative z-1 text-center py-5 d-flex flex-column justify-content-center h-100"
            data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50" wire:navigate>Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Journal</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-3 ls-4">Travel Journal</h1>
            <p class="text-white-50 font-tenor fs-5 mb-0 mx-auto" style="max-width: 600px;">Curated stories, hidden
                gems, and travel inspirations from the Island of the Gods.</p>
        </div>
    </header>

    <section class="py-7 bg-light-soft">
        <div class="container">

            {{-- Featured Article --}}
            <div class="row mb-5" data-aos="fade-up">
                <div class="col-12">
                    <div class="featured-article shadow-lg">
                        <img src="https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1200&auto=format&fit=crop"
                            alt="Featured Article" class="featured-article-img">
                        <div class="featured-overlay text-white">
                            <div class="mb-3">
                                <span
                                    class="badge bg-primary text-uppercase ls-1 px-3 py-2 rounded-pill">Destinations</span>
                                <span class="ms-3 small text-white-50"><i class="bi bi-calendar3 me-2"></i> October 24,
                                    2026</span>
                            </div>
                            <h2 class="font-tenor h1 mb-3 text-white">The Ultimate Guide to Hiking Mount Batur at
                                Sunrise</h2>
                            <p class="lead text-white-50 mb-4 d-none d-md-block" style="max-width: 800px;">A
                                comprehensive, luxury-focused guide on preparing for Bali's most iconic volcano trek.
                                Discover hidden trails and private hot springs.</p>
                            <div>
                                <a href="#"
                                    class="btn btn-outline-light rounded-pill px-4 py-2 text-uppercase fw-bold ls-1"
                                    style="font-size: 0.8rem;">Read Story</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Article Grid --}}
            <div class="row g-4 g-lg-5">
                {{-- Article 1 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Luxury Living</span>
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 1">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>5 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">October 18, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">5 Private Villas in Ubud Overlooking the
                                    Jungle</a></h4>
                            <p class="text-muted small mb-4">Disconnect from the world and wake up to the sound of
                                nature in these hand-picked, ultra-luxurious private pool villas nestled deep within the
                                Ubud rainforest.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Article 2 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Culture</span>
                            <img src="https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 2">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>8 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">October 12, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">Understanding the Meaning Behind the Kecak
                                    Fire Dance</a></h4>
                            <p class="text-muted small mb-4">Before you visit Uluwatu Temple, uncover the rich Hindu
                                mythology and the mesmerizing trance-like chants that make the Kecak dance a globally
                                renowned performance.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Article 3 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Destinations</span>
                            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 3">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>4 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">September 29, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">A Day Trip to Nusa Penida: Escaping the
                                    Crowds</a></h4>
                            <p class="text-muted small mb-4">While Kelingking Beach is a must-see, the true beauty of
                                Nusa Penida lies in its hidden coves. Here is how to navigate the island to find
                                pristine, empty beaches.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Article 4 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Travel Tips</span>
                            <img src="https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 4">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>6 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">September 15, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">What to Pack for a Two-Week Balinese Luxury
                                    Retreat</a></h4>
                            <p class="text-muted small mb-4">From breathable linens for exploring temples to elegant
                                resort wear for fine dining in Seminyak, here is the ultimate packing list for the
                                sophisticated traveler.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Article 5 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Culture</span>
                            <img src="https://images.unsplash.com/photo-1604999333679-b86d54738315?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 5">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>7 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">September 02, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">The Significance of Balinese Canang Sari
                                    Offerings</a></h4>
                            <p class="text-muted small mb-4">Every morning in Bali begins with a delicate ritual. Learn
                                about the beautiful floral offerings you see on the streets and what they signify in
                                local spirituality.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Article 6 --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card blog-card h-100">
                        <div class="blog-thumbnail-wrapper shadow-sm">
                            <span class="blog-category-badge">Luxury Living</span>
                            <img src="https://images.unsplash.com/photo-1544550581-5f7ceaf7f992?q=80&w=800&auto=format&fit=crop"
                                class="blog-thumbnail" alt="Blog 6">
                        </div>
                        <div class="card-body px-0 pt-3 flex-column d-flex">
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i>5 min read</small>
                                <span class="mx-2 text-muted">&bull;</span>
                                <small class="text-muted">August 20, 2026</small>
                            </div>
                            <h4 class="font-tenor mb-3 flex-grow-1"><a href="#"
                                    class="text-dark text-decoration-none">Michelin-Star Equivalent Dining in
                                    Jimbaran</a></h4>
                            <p class="text-muted small mb-4">Elevate your palate with our curated list of Bali's finest
                                dining establishments, where world-class chefs blend local spices with international
                                haute cuisine.</p>
                            <a href="#"
                                class="text-primary text-uppercase fw-bold ls-1 small text-decoration-none mt-auto">Read
                                More <i class="bi bi-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pagination Placeholder --}}
            <div class="d-flex justify-content-center mt-5 pt-4 border-top" data-aos="fade-up">
                <nav aria-label="Blog pagination">
                    <ul class="pagination pagination-lg">
                        <li class="page-item disabled">
                            <a class="page-link text-uppercase fw-bold ls-1" href="#" tabindex="-1"
                                aria-disabled="true"
                                style="font-size: 0.8rem; border: none; background: transparent;">Prev</a>
                        </li>
                        <li class="page-item active" aria-current="page"><a
                                class="page-link rounded-circle text-center d-flex align-items-center justify-content-center mx-1"
                                style="width: 40px; height: 40px; border: none;" href="#">1</a></li>
                        <li class="page-item"><a
                                class="page-link rounded-circle text-center d-flex align-items-center justify-content-center mx-1 text-dark"
                                style="width: 40px; height: 40px; border: none; background: transparent;"
                                href="#">2</a></li>
                        <li class="page-item"><a
                                class="page-link rounded-circle text-center d-flex align-items-center justify-content-center mx-1 text-dark"
                                style="width: 40px; height: 40px; border: none; background: transparent;"
                                href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link text-uppercase fw-bold ls-1 text-primary" href="#"
                                style="font-size: 0.8rem; border: none; background: transparent;">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </section>
</div>
