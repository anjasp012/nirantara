<?php

use Livewire\Component;
use App\Models\Package;

new class extends Component {
    public $slug;
    public $package;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->package = Package::with(['itineraries.destination', 'inclusions', 'galleries'])
            ->where('slug', $slug)
            ->firstOrFail();
    }
};
?>

@push('styles')
    <style>
        .tour-mosaic {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 15rem;
            gap: 0.5rem;
        }

        .tour-mosaic-item {
            border-radius: 0.5rem;
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }

        .tour-mosaic-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .tour-mosaic-item:hover img {
            transform: scale(1.05);
        }

        /* Distinct Premium N-th Child Pattern for infinite layout */
        .tour-mosaic-item:nth-child(1) {
            grid-column: span 2;
            grid-row: span 2;
        }

        .tour-mosaic-item:nth-child(2),
        .tour-mosaic-item:nth-child(3) {
            grid-column: span 1;
            grid-row: span 1;
        }

        .tour-mosaic-item:nth-child(4) {
            grid-column: span 2;
            grid-row: span 1;
        }

        /* Hide items beyond the 4th item initially */
        .tour-mosaic-item:nth-child(n+5) {
            display: none;
        }

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .tour-mosaic {
                grid-template-columns: repeat(2, 1fr);
                grid-auto-rows: 10rem;
            }

            .tour-mosaic-item:nth-child(1) {
                grid-column: span 2;
                grid-row: span 2;
            }

            .tour-mosaic-item:nth-child(n+2) {
                grid-column: span 1;
                grid-row: span 1;
            }
        }

        .view-more-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
            transition: background 0.3s;
        }

        .tour-mosaic-item:hover .view-more-overlay {
            background: rgba(0, 0, 0, 0.7);
        }
    </style>
@endpush

<div>
    {{-- Static Lightbox container similar to gallery --}}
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
    {{-- Hero Section --}}
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="{{ Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}"
                alt="{{ $package->title }}" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.packages') }}"
                            class="text-decoration-none text-white-50">Packages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $package->title }}</li>
                </ol>
            </nav>
            @if ($package->badge)
                <span class="badge bg-primary text-white rounded-pill px-3 py-2 text-uppercase mb-3"
                    style="letter-spacing: 2px; font-size: 0.75rem;">{{ $package->badge }}</span>
            @endif
            <h1 class="display-3 font-tenor text-uppercase text-white mb-2 ls-4">{{ $package->title }}</h1>
            <div class="d-flex text-white gap-4 font-body mt-4 justify-content-center opacity-75">
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-clock me-2"></i>
                    {{ $package->duration ?? '1 Day' }}</span>
                <span class="fs-6 text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-tag me-2"></i>
                    {{ $package->category ?? 'Package' }}</span>
            </div>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    {{-- Main Content Section --}}
    <section class="tour-details py-5" style="background-color: #fafafa;">
        <div class="container pt-3">
            <div class="row g-5">
                {{-- Left Content: Long Scroll --}}
                <div class="col-lg-8 pe-lg-5" data-aos="fade-up" data-aos-duration="800">

                    {{-- Quick Facts Bar --}}
                    <div class="d-flex flex-wrap gap-4 py-4 border-bottom border-top border-dark-subtle mb-5">
                        <div class="d-flex align-items-center gap-3 pe-md-4 border-end-md">
                            <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 54px; height: 54px;">
                                <i class="bi bi-clock text-dark fs-5"></i>
                            </div>
                            <div>
                                <small class="text-uppercase text-muted d-block"
                                    style="letter-spacing: 2px; font-size: 0.65rem;">Duration</small>
                                <strong class="font-tenor fs-6">{{ $package->duration ?? '1 Day' }}</strong>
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
                                <strong class="font-tenor fs-6">{{ $package->category ?? 'Private Tour' }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Overview --}}
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">The Experience
                        </h3>
                        <p class="lead text-dark fs-5 font-tenor" style="line-height: 1.8;">
                            {{ $package->short_description }}
                        </p>
                        <div class="text-muted mt-4" style="line-height: 2;">
                            {!! $package->description !!}
                        </div>
                    </div>

                    {{-- Itinerary --}}
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Itinerary
                            Overview</h3>
                        <div
                            class="itinerary-timeline position-relative ps-4 border-start border-1 border-dark opacity-75">

                            @foreach ($package->itineraries as $item)
                                <div class="timeline-item position-relative mb-5">
                                    <span class="position-absolute bg-dark rounded-circle border border-white border-2"
                                        style="width: 14px; height: 14px; left: -1.5rem; transform: translateX(-50%); top: 6px;"></span>
                                    <h5 class="font-tenor mb-2 fs-5">
                                        {{ $item->time }} - {{ $item->activity }}
                                        @if ($item->destination)
                                            <span
                                                class="small opacity-50 fst-italic">({{ $item->destination->name }})</span>
                                        @endif
                                    </h5>
                                    <div class="text-muted mb-0 small" style="line-height: 1.8;">
                                        {!! $item->description !!}
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    {{-- Tour Gallery --}}
                    <div class="mb-5 border-bottom border-light">
                        <h3 class="font-tenor mb-4 text-uppercase fw-normal" style="letter-spacing: 2px;">Tour
                            Highlights
                            Gallery</h3>

                        <div class="tour-mosaic">
                            @foreach ($package->galleries as $index => $gallery)
                                @php
                                    $imgUrl = Str::startsWith($gallery->image, 'http')
                                        ? $gallery->image
                                        : asset('storage/' . $gallery->image);
                                @endphp
                                <div class="tour-mosaic-item gallery-item" data-src="{{ $imgUrl }}"
                                    data-title="Gallery Image {{ $index + 1 }}" data-cat="{{ $package->title }}"
                                    data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">

                                    <img src="{{ $imgUrl }}" alt="Gallery Highlights {{ $index + 1 }}">

                                    @if ($index === 3 && $package->galleries->count() > 4)
                                        <div class="view-more-overlay">
                                            <span
                                                class="text-white font-tenor fs-3">+{{ $package->galleries->count() - 4 }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>


                    {{-- Inclusions & Exclusions --}}
                    <div class="bg-white p-4 px-md-5 py-md-5 border shadow-sm">
                        <div class="row g-5">
                            <div class="col-md-12">
                                <h5 class="font-tenor text-uppercase mb-4 pb-2 border-bottom fw-normal">What's Included
                                </h5>
                                <div class="row">
                                    @foreach ($package->inclusions->chunk(ceil($package->inclusions->count() / 2)) as $chunk)
                                        <div class="col-md-6">
                                            <ul class="list-unstyled text-muted mb-0" style="line-height: 2.2;">
                                                @foreach ($chunk as $inc)
                                                    <li><i class="bi bi-check2 me-3 text-dark"></i>
                                                        {{ $inc->content }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Right Sidebar: Booking Widget --}}
                <div class="col-lg-4" data-aos="fade-left" data-aos-delay="200">
                    <div class="sticky-top" style="top: 120px;">
                        <div class="bg-white border p-3 p-md-4 shadow-sm">
                            <p class="text-uppercase text-muted mb-2"
                                style="letter-spacing: 2px; font-size: 0.70rem;">
                                Starting From</p>
                            <h2 class="font-tenor display-5 mb-4 text-dark">
                                ${{ number_format($package->price, 0) }}<span class="fs-6 text-muted font-body">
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

                            <a href="https://wa.me/6289529591732?text=Hello Majestic Bali, I am interested in the {{ $package->title }} package."
                                target="_blank"
                                class="btn btn-dark rounded-0 py-3 w-100 mb-3 text-uppercase fw-normal"
                                style="letter-spacing: 2px; font-size: 0.85rem; transition: all 0.3s ease;">
                                Book via WhatsApp
                            </a>

                            <a href="{{ route('public.contact') }}"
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

    {{-- Call to action / Related --}}
    <section class="py-5 bg-dark text-white text-center">
        <div class="container py-5 my-md-3">
            <h2 class="font-tenor mb-4 display-6">Not exactly what you're looking for?</h2>
            <p class="text-white-50 mb-5 mx-auto" style="max-width: 600px; line-height: 1.8;">We specialize in
                tailor-made itineraries. Let us know your preferences and we will curate the perfect Bali journey
                exclusively for you.</p>
            <a href="{{ route('public.contact') }}" class="btn btn-outline-light rounded-0 px-5 py-3 text-uppercase"
                style="letter-spacing: 2px; font-size: 0.85rem;" wire:navigate>Create Custom Trip</a>
        </div>
    </section>
</div>

@push('scripts')
    <script>
        if (!window._glInitedTour) {
            window._glInitedTour = true;
            let lbItems = [];
            let lbCurrent = 0;

            function _lbUpdate() {
                const item = lbItems[lbCurrent];
                if (!item) return;
                document.getElementById('lightboxImg').src = item.dataset.src;
                document.getElementById('lightboxTitle').textContent = item.dataset.title;
                document.getElementById('lightboxCat').textContent = item.dataset.cat;
            }

            document.addEventListener('click', function(e) {
                const lb = document.getElementById('galleryLightbox');
                if (!lb) return;

                // Open logic
                const gItem = e.target.closest('.gallery-item');
                if (gItem) {
                    lbItems = Array.from(document.querySelectorAll('.gallery-item'));
                    lbCurrent = lbItems.indexOf(gItem);
                    _lbUpdate();
                    lb.classList.add('open');
                    document.body.classList.add('no-scroll');
                    document.documentElement.classList.add('no-scroll');
                    return;
                }

                // Close logic
                if (e.target.closest('#lightboxClose') || e.target === lb) {
                    lb.classList.remove('open');
                    document.body.classList.remove('no-scroll');
                    document.documentElement.classList.remove('no-scroll');
                    return;
                }

                // Nav logic
                if (e.target.closest('#lightboxPrev')) {
                    lbCurrent = (lbCurrent - 1 + lbItems.length) % lbItems.length;
                    _lbUpdate();
                    return;
                }
                if (e.target.closest('#lightboxNext')) {
                    lbCurrent = (lbCurrent + 1) % lbItems.length;
                    _lbUpdate();
                    return;
                }
            }, true);

            document.addEventListener('keydown', function(e) {
                const lb = document.getElementById('galleryLightbox');
                if (!lb || !lb.classList.contains('open')) return;
                if (e.key === 'Escape') {
                    lb.classList.remove('open');
                    document.body.classList.remove('no-scroll');
                    document.documentElement.classList.remove('no-scroll');
                }
                if (e.key === 'ArrowLeft') {
                    lbCurrent = (lbCurrent - 1 + lbItems.length) % lbItems.length;
                    _lbUpdate();
                }
                if (e.key === 'ArrowRight') {
                    lbCurrent = (lbCurrent + 1) % lbItems.length;
                    _lbUpdate();
                }
            });
        }
    </script>
@endpush
