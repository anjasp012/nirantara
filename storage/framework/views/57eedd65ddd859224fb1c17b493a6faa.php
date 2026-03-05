<nav class="navbar navbar-expand-xl fixed-top navbar-nirantara" id="mainNavbar" data-aos="fade-down"
    data-aos-duration="300">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('public.home')); ?>" wire:navigate>
            <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="Nirantara Voyages" style="height: 60px; width: auto;"
                class="me-2">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.home')]); ?>" href="<?php echo e(route('public.home')); ?>" wire:navigate>Home</a>
                </li>

                
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'nav-link',
                        'active' => request()->routeIs('public.packages'),
                    ]); ?>" href="<?php echo e(route('public.packages')); ?>" wire:navigate>Packages</a>
                </li>

                
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'nav-link',
                        'active' => request()->routeIs('public.destinations'),
                    ]); ?>" href="<?php echo e(route('public.destinations')); ?>"
                        wire:navigate>Destinations</a>
                </li>

                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Experience
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'dropdown-item',
                            'active' => request()->routeIs('public.gallery'),
                        ]); ?>" href="<?php echo e(route('public.gallery')); ?>"
                                wire:navigate>Gallery</a></li>
                        <li><a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'dropdown-item',
                            'active' => request()->routeIs('public.testimonials'),
                        ]); ?>" href="<?php echo e(route('public.testimonials')); ?>"
                                wire:navigate>Testimonials</a></li>
                        <li><a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'dropdown-item',
                            'active' => request()->routeIs('public.blog'),
                        ]); ?>" href="<?php echo e(route('public.blog')); ?>" wire:navigate>
                                Blog</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.about')]); ?>" href="<?php echo e(route('public.about')); ?>" wire:navigate>About</a>
                </li>
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.contact')]); ?>" href="<?php echo e(route('public.contact')); ?>" wire:navigate>Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo e(route('public.contact')); ?>" class="btn btn-nav-cta" wire:navigate>Plan Your Trip</a>
            </div>
        </div>
    </div>
</nav>

<script>
    (function() {
        const navCollapse = document.getElementById('navbarSupportedContent');
        if (navCollapse) {
            navCollapse.addEventListener('show.bs.collapse', function() {
                document.body.classList.add('no-scroll');
                document.documentElement.classList.add('no-scroll');
            });
            navCollapse.addEventListener('hide.bs.collapse', function() {
                document.body.classList.remove('no-scroll');
                document.documentElement.classList.remove('no-scroll');
            });
        }
    })();
</script>
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/components/public/navbar.blade.php ENDPATH**/ ?>