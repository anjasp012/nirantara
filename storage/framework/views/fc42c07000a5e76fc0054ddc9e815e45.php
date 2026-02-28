<aside id="sidebar-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?php echo e(route('admin.dashboard')); ?>" wire:navigate class="sidebar-brand mb-0">Majestic.</a>
        <button class="btn btn-close d-lg-none" x-on:click="sidebarOpen = false"></button>
    </div>

    <nav class="nav flex-column mb-auto">
        <a href="<?php echo e(route('admin.dashboard')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
        </a>
        <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.bookings') ? 'active' : ''); ?>">
            <i class="bi bi-calendar-check"></i> <span>Bookings</span>
        </a>

        <div class="text-muted small fw-bold text-uppercase px-3 mt-4 mb-2"
            style="font-size: 0.7rem; letter-spacing: 0.05em;">Inventory</div>

        <a href="<?php echo e(route('admin.packages.index')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.packages.*') ? 'active' : ''); ?>">
            <i class="bi bi-box-seam"></i> <span>Packages</span>
        </a>
        <a href="<?php echo e(route('admin.destinations')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.destinations') ? 'active' : ''); ?>">
            <i class="bi bi-map"></i> <span>Destinations</span>
        </a>
        <a href="<?php echo e(route('admin.itineraries')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.itineraries') ? 'active' : ''); ?>">
            <i class="bi bi-journal-album"></i> <span>Itineraries</span>
        </a>
        <a href="<?php echo e(route('admin.addons')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.addons') ? 'active' : ''); ?>">
            <i class="bi bi-puzzle"></i> <span>Add-Ons</span>
        </a>

        <div class="text-muted small fw-bold text-uppercase px-3 mt-4 mb-2"
            style="font-size: 0.7rem; letter-spacing: 0.05em;">Website Content</div>

        <a href="<?php echo e(route('admin.pages')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.pages') ? 'active' : ''); ?>">
            <i class="bi bi-file-earmark-text"></i> <span>Pages & Policy</span>
        </a>
        <a href="<?php echo e(route('admin.gallery')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.gallery') ? 'active' : ''); ?>">
            <i class="bi bi-images"></i> <span>Gallery</span>
        </a>
        <a href="<?php echo e(route('admin.testimonials')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.testimonials') ? 'active' : ''); ?>">
            <i class="bi bi-chat-quote"></i> <span>Testimonials</span>
        </a>
        <a href="<?php echo e(route('admin.blog')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.blog') ? 'active' : ''); ?>">
            <i class="bi bi-pen"></i> <span>Blog</span>
        </a>
        <a href="<?php echo e(route('admin.faq')); ?>" wire:navigate
            class="nav-link <?php echo e(request()->routeIs('admin.faq') ? 'active' : ''); ?>">
            <i class="bi bi-question-circle"></i> <span>FAQ</span>
        </a>
    </nav>

    <div class="sidebar-footer dropup">
        <a href="#" class="user-mini dropdown-toggle text-decoration-none" data-bs-toggle="dropdown"
            aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name=Admin&background=111&color=fff" class="avatar me-3"
                alt="Admin">
            <div class="d-flex flex-column text-start flex-grow-1">
                <span class="fw-bold fs-7">Admin User</span>
                <span class="text-muted small" style="font-size: 0.75rem;">Manager</span>
            </div>
            <i class="bi bi-chevron-up small text-muted"></i>
        </a>
        <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2 w-100 mb-2">
            <li><a class="dropdown-item rounded-3 mb-1 small" href="#"><i class="bi bi-person me-2"></i> Profil
                    Saya</a></li>
            <li><a class="dropdown-item rounded-3 mb-1 small" href="#"><i class="bi bi-gear me-2"></i>
                    Pengaturan</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <button class="dropdown-item rounded-3 small text-danger" x-on:click="$dispatch('doLogout')">
                    <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                </button>
            </li>
        </ul>
    </div>
</aside>
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>