<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ isset($title) ? $title . ' | ' . config('app.name', 'Laravel') : config('app.name', 'Laravel') }}</title>

    <!-- Styles / Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js" data-navigate-track></script>
</head>

<body class="admin-page" x-data="{ sidebarOpen: false }" :class="sidebarOpen ? 'sb-toggled' : ''">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" x-on:click="sidebarOpen = false"></div>

    <x-admin.sidebar />

    <!-- Main Content -->
    <main id="page-content-wrapper">
        <!-- Sticky Header -->
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <!-- Mobile Toggle Button -->
                <button class="btn btn-light d-lg-none" x-on:click="sidebarOpen = true">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div>
                    <div class="breadcrumb-custom">{{ $breadcrumb ?? 'Overview' }}</div>
                    <h1 class="page-title">{{ $title ?? 'Dashboard' }}</h1>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="user-mini dropdown-toggle text-decoration-none" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=c5a059&color=fff"
                            class="avatar me-2" alt="Admin" style="width: 32px; height: 32px;">
                        <div class="d-none d-md-flex flex-column text-start me-2">
                            <span class="fw-bold fs-7 lh-sm text-dark">Admin User</span>
                        </div>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2"
                        style="min-width: 200px;">
                        <li><a class="dropdown-item rounded-3 mb-1 small" href="#"><i
                                    class="bi bi-person me-2"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item rounded-3 mb-1 small" href="#"><i class="bi bi-gear me-2"></i>
                                Pengaturan</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <button class="dropdown-item rounded-3 small text-danger"
                                x-on:click="$dispatch('doLogout')">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="content-container">
            {{ $slot }}
        </div>
        <x-admin.toast />
    </main>

    @livewireScripts
    @stack('scripts')
</body>

</html>
