<nav class="navbar navbar-expand-xl fixed-top navbar-majestic" id="mainNavbar" data-aos="fade-down" data-aos-duration="300">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo e(route('public.home')); ?>" wire:navigate>Majestic</a>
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
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.about')]); ?>" href="<?php echo e(route('public.about')); ?>" wire:navigate>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Destinations</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Tours
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Packages</a></li>
                        <li><a class="dropdown-item" href="#">Itinerary</a></li>
                        <li><a class="dropdown-item" href="#">Add-Ons</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.gallery')]); ?>" href="<?php echo e(route('public.gallery')); ?>" wire:navigate>Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Blog</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Explore
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">FAQ</a></li>
                        <li><a class="dropdown-item" href="#">Policy</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs('public.contact')]); ?>" href="<?php echo e(route('public.contact')); ?>" wire:navigate>Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="#" class="btn btn-nav-cta" wire:navigate>Booking</a>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/components/public/navbar.blade.php ENDPATH**/ ?>