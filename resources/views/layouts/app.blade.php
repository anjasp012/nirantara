<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @stack('styles')
</head>

<body class="app-page">
    {{-- Custom Floating Scrollbar --}}
    <div class="custom-scrollbar-track" id="customScrollTrack">
        <div class="custom-scrollbar-thumb" id="customScrollThumb"></div>
    </div>
    <x-public.navbar />
    {{ $slot }}
    <x-public.footer />
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    @livewireScripts
    @stack('scripts')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 600,
            offset: 0,
            once: true,
            easing: 'ease-out-quad',
        });

        // Truly Custom Scrollbar Logic
        (function() {
            const track = document.getElementById('customScrollTrack');
            const thumb = document.getElementById('customScrollThumb');
            if (!track || !thumb) return;

            let isDragging = false;
            let startY, startScrollTop;

            function updateThumb() {
                const scrollTotal = document.documentElement.scrollHeight - window.innerHeight;
                const trackHeight = track.clientHeight;
                const thumbHeight = Math.max(40, (window.innerHeight / document.documentElement.scrollHeight) *
                    trackHeight) / 2;

                thumb.style.height = `${thumbHeight}px`;

                if (scrollTotal > 0) {
                    const scrollProgress = window.pageYOffset / scrollTotal;
                    const thumbTop = scrollProgress * (trackHeight - thumbHeight);
                    thumb.style.transform = `translateY(${thumbTop}px)`;
                    track.style.opacity = '1';
                } else {
                    track.style.opacity = '0';
                }
            }

            // Sync on scroll
            window.addEventListener('scroll', updateThumb, {
                passive: true
            });
            window.addEventListener('resize', updateThumb);

            // Drag logic
            thumb.addEventListener('mousedown', (e) => {
                isDragging = true;
                startY = e.clientY;
                startScrollTop = window.pageYOffset;
                document.body.classList.add('user-select-none');
                e.preventDefault();
            });

            window.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                const deltaY = e.clientY - startY;
                const scrollTotal = document.documentElement.scrollHeight - window.innerHeight;
                const trackHeight = track.clientHeight;
                const thumbHeight = thumb.clientHeight;

                const scrollPerPx = scrollTotal / (trackHeight - thumbHeight);
                window.scrollTo(0, startScrollTop + deltaY * scrollPerPx);
            });

            window.addEventListener('mouseup', () => {
                isDragging = false;
                document.body.classList.remove('user-select-none');
            });

            // Click on track logic
            track.addEventListener('click', (e) => {
                if (e.target === thumb) return;
                const clickPos = (e.clientY - track.getBoundingClientRect().top) / track.clientHeight;
                const scrollTotal = document.documentElement.scrollHeight - window.innerHeight;
                window.scrollTo({
                    top: clickPos * document.documentElement.scrollHeight - window.innerHeight / 2,
                    behavior: 'smooth'
                });
            });

            // Initial call
            setTimeout(updateThumb, 500);

            // Re-init on Livewire navigate
            document.addEventListener('livewire:navigated', () => {
                setTimeout(updateThumb, 100);
            });
        })();
    </script>
</body>

</html>
