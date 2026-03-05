<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($title ?? config('app.name')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="app-page">
    
    <div class="custom-scrollbar-track" id="customScrollTrack">
        <div class="custom-scrollbar-thumb" id="customScrollThumb"></div>
    </div>
    <?php if (isset($component)) { $__componentOriginala5f0778b7952fba1b2aaf8a771fcd23b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5f0778b7952fba1b2aaf8a771fcd23b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala5f0778b7952fba1b2aaf8a771fcd23b)): ?>
<?php $attributes = $__attributesOriginala5f0778b7952fba1b2aaf8a771fcd23b; ?>
<?php unset($__attributesOriginala5f0778b7952fba1b2aaf8a771fcd23b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala5f0778b7952fba1b2aaf8a771fcd23b)): ?>
<?php $component = $__componentOriginala5f0778b7952fba1b2aaf8a771fcd23b; ?>
<?php unset($__componentOriginala5f0778b7952fba1b2aaf8a771fcd23b); ?>
<?php endif; ?>
    <?php echo e($slot); ?>

    <?php if (isset($component)) { $__componentOriginalbb84be681bbe94cc31d6257779433433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb84be681bbe94cc31d6257779433433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb84be681bbe94cc31d6257779433433)): ?>
<?php $attributes = $__attributesOriginalbb84be681bbe94cc31d6257779433433; ?>
<?php unset($__attributesOriginalbb84be681bbe94cc31d6257779433433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb84be681bbe94cc31d6257779433433)): ?>
<?php $component = $__componentOriginalbb84be681bbe94cc31d6257779433433; ?>
<?php unset($__componentOriginalbb84be681bbe94cc31d6257779433433); ?>
<?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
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
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/layouts/app.blade.php ENDPATH**/ ?>