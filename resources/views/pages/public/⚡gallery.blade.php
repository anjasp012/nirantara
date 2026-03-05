<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\Gallery;

new class extends Component {
    use WithPagination;

    public $perPage = 10;

    public function loadMore()
    {
        $this->perPage += 10;
    }

    #[Computed]
    public function galleries()
    {
        return Gallery::orderBy('id', 'desc')->paginate($this->perPage);
    }
};
?>

@push('styles')
    <style>
        .gallery-item {
            animation: fadeInUp 0.4s ease both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loading-dots span {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--bs-primary, #2b639b);
            margin: 0 4px;
            animation: dotBounce 1.4s infinite ease-in-out;
        }

        @keyframes dotBounce {

            0%,
            80%,
            100% {
                transform: scale(0.5);
                opacity: 0.3;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
@endpush

<div>
    {{-- Static Lightbox --}}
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

    {{-- Hero --}}
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200" alt="Gallery Hero"
                class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50" wire:navigate>Home</a></li>
                    <li class="breadcrumb-item active text-white">Gallery</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Visual Stories</h1>
            <div class="mx-auto bg-primary mt-4" style="width:60px;height:2px;"></div>
        </div>
    </header>

    {{-- Grid --}}
    <section class="py-10" style="background:#fff;">
        <div class="container">
            <div class="gallery-grid" id="galleryGrid">
                @foreach ($this->galleries() as $gallery)
                    <div class="gallery-item" data-src="{{ $gallery->image }}" data-title="{{ $gallery->title }}"
                        data-cat="{{ $gallery->category }}" data-aos="zoom-in">
                        <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" loading="lazy">
                        <div class="gallery-overlay">
                            <div class="gallery-caption">
                                <h6>{{ $gallery->title }}</h6>
                                <span>{{ $gallery->category }}</span>
                            </div>
                        </div>
                        <div class="gallery-zoom"><i class="bi bi-zoom-in"></i></div>
                    </div>
                @endforeach
            </div>


            @if ($this->galleries()->hasMorePages())
                <div x-intersect="$wire.loadMore()" class="text-center pt-5">
                    <i class="bi bi-arrow-down text-primary fs-1"></i>
                </div>
            @else
                <div class="text-center pt-5">
                    <i class="bi bi-check text-primary fs-1"></i>
                </div>
            @endif

        </div>
    </section>

    {{-- CTA --}}
    <section class="section-consult py-7 position-relative overflow-hidden">
        <div class="consult-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1920&auto=format&fit=crop"
                alt="CTA" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="consult-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-4" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h6 class="text-primary text-uppercase ls-4 fw-bold mb-4 small">Begin Your Journey</h6>
                    <h2 class="display-4 font-tenor text-uppercase text-white mb-5">Talk to a Destination Expert</h2>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="{{ route('public.contact') }}" wire:navigate
                            class="btn btn-primary rounded-pill px-5 py-3 fw-black ls-2">REQUEST A QUOTE</a>
                        <a href="https://wa.me/62812345678" target="_blank"
                            class="btn btn-outline-light rounded-pill px-5 py-3 fw-black ls-2"><i
                                class="bi bi-whatsapp me-2"></i> CHAT</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
    <script>
        if (!window._glInited) {
            window._glInited = true;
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
            }, true); // Use capture phase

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
