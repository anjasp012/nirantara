<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

new class extends Component {
    use WithPagination;

    public array $allImages = [
        ['id' => 1, 'src' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200', 'title' => 'Sacred Monkey Forest', 'cat_label' => 'Nature'],
        ['id' => 2, 'src' => 'https://plus.unsplash.com/premium_photo-1661852023400-336338e3a890?q=80&w=1200', 'title' => 'Kelingking Beach Bali', 'cat_label' => 'Beach'],
        ['id' => 3, 'src' => 'https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?q=80&w=1200', 'title' => 'Uluwatu Temple', 'cat_label' => 'Temple'],
        ['id' => 4, 'src' => 'https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1200', 'title' => 'Mount Batur Sunrise', 'cat_label' => 'Nature'],
        ['id' => 5, 'src' => 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1200', 'title' => 'Tegalalang Rice Field', 'cat_label' => 'Culture'],
        ['id' => 6, 'src' => 'https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1200', 'title' => 'Bali Coastline High', 'cat_label' => 'Beach'],
        ['id' => 7, 'src' => 'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?q=80&w=1200', 'title' => 'Traditional Ceremony', 'cat_label' => 'Culture'],
        ['id' => 8, 'src' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=1200', 'title' => 'Tanah Lot Temple', 'cat_label' => 'Temple'],
        ['id' => 9, 'src' => 'https://images.unsplash.com/photo-1570789210967-2cac24afeb00?q=80&w=1200', 'title' => 'Seminyak Sunset', 'cat_label' => 'Beach'],
        ['id' => 10, 'src' => 'https://images.unsplash.com/photo-1581889470536-467bdbe30cd0?q=80&w=1200', 'title' => 'Water Palace Bali', 'cat_label' => 'Temple'],
        ['id' => 11, 'src' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?q=80&w=1200', 'title' => 'Nusa Penida Secret', 'cat_label' => 'Nature'],
        ['id' => 12, 'src' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?q=80&w=1200', 'title' => 'Kecak Dance Show', 'cat_label' => 'Culture'],
        ['id' => 13, 'src' => 'https://images.unsplash.com/photo-1573790387438-4da905039392?q=80&w=1200', 'title' => 'Ubud Rice Terrace', 'cat_label' => 'Nature'],
        ['id' => 14, 'src' => 'https://images.unsplash.com/photo-1503917988258-f87a78e3c995?q=80&w=1200', 'title' => 'Hidden Temple Bali', 'cat_label' => 'Temple'],
        ['id' => 15, 'src' => 'https://images.unsplash.com/photo-1531778272849-d1dd22444c06?q=80&w=1200', 'title' => 'Nusa Dua Luxury', 'cat_label' => 'Beach'],
        ['id' => 16, 'src' => 'https://images.unsplash.com/photo-1620835488765-eb5dab1f39e2?q=80&w=1200', 'title' => 'Local Balinese Dancer', 'cat_label' => 'Culture'],
        ['id' => 17, 'src' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=1200', 'title' => 'Agung Volcano View', 'cat_label' => 'Nature'],
        ['id' => 18, 'src' => 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?q=80&w=1200', 'title' => 'Besakih Mother Temple', 'cat_label' => 'Temple'],
        ['id' => 19, 'src' => 'https://images.unsplash.com/photo-1471243826064-e53f63889c7b?q=80&w=1200', 'title' => 'Jimbaran Seafood Dinner', 'cat_label' => 'Beach'],
        ['id' => 20, 'src' => 'https://images.unsplash.com/photo-1592364395653-83e648b20cc2?q=80&w=1200', 'title' => 'Balinese Offering Art', 'cat_label' => 'Culture'],
        ['id' => 21, 'src' => 'https://images.unsplash.com/photo-1622460895588-0da0b93ce9ce?q=80&w=1200', 'title' => 'Gate of Heaven Lempuyang', 'cat_label' => 'Temple'],
        ['id' => 22, 'src' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?q=80&w=1200', 'title' => 'Morning Tropical Forest', 'cat_label' => 'Nature'],
        ['id' => 23, 'src' => 'https://images.unsplash.com/photo-1548032885-b5e38734688a?q=80&w=1200', 'title' => 'Sanur Sunrise Walk', 'cat_label' => 'Beach'],
        ['id' => 24, 'src' => 'https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200', 'title' => 'Batik Craft Session', 'cat_label' => 'Culture'],
    ];

    #[Computed]
    public function galleries()
    {
        $images = (object) $this->allImages;
        return $images::paginate(9);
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
        <img src="" id="lightboxImg" alt="Gallery Zoom">
        <div class="lightbox-caption">
            <h6 id="lightboxTitle"></h6>
            <span id="lightboxCat"></span>
        </div>
    </div>

    {{-- Hero --}}
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1623091411395-09e79fdbfcf5?q=80&w=1920&auto=format&fit=crop"
                alt="Gallery Hero" class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-white-50"
                            wire:navigate>Home</a></li>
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
                    <div class="gallery-item" data-src="{{ $gallery['src'] }}" data-title="{{ $gallery['title'] }}"
                        data-cat="{{ $gallery['cat_label'] }}">
                        <img src="{{ $gallery['src'] }}" alt="{{ $gallery['title'] }}" loading="lazy">
                        <div class="gallery-overlay">
                            <div class="gallery-caption">
                                <h6>{{ $img['title'] }}</h6>
                                <span>{{ $img['cat_label'] }}</span>
                            </div>
                        </div>
                        <div class="gallery-zoom"><i class="bi bi-zoom-in"></i></div>
                    </div>
                @endforeach
            </div>

            {{-- @if ($this->hasMore())
                <div id="loadMoreSentinel"
                    style="height:120px;display:flex;align-items:center;justify-content:center;margin-top:3rem;">
                    <div class="loading-dots"><span></span><span></span><span></span></div>
                </div>
            @endif --}}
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
                    document.body.style.overflow = 'hidden';
                    return;
                }

                // Close logic
                if (e.target.closest('#lightboxClose') || e.target === lb) {
                    lb.classList.remove('open');
                    document.body.style.overflow = '';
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
                    document.body.style.overflow = '';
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

@script
    <script>
        let obs = null;
        let busy = false;

        function _init() {
            if (obs) obs.disconnect();
            const sen = document.getElementById('loadMoreSentinel');
            if (!sen) return;

            obs = new IntersectionObserver((es) => {
                if (es[0].isIntersecting && !busy) {
                    busy = true;
                    $wire.loadMore().then(() => {
                        busy = false;
                        setTimeout(_init, 400); // Re-init after DOM settlers
                    }).catch(() => {
                        busy = false;
                        setTimeout(_init, 1000);
                    });
                }
            }, {
                rootMargin: '120px',
                threshold: 0.1
            });
            obs.observe(sen);
        }
        _init();
    </script>
@endscript
