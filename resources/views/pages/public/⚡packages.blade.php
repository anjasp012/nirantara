<?php

use Livewire\Component;
use App\Models\Package;

new class extends Component {
    public function with()
    {
        return [
            'packages' => Package::with('destinations')->where('is_published', true)->get(),
        ];
    }
};
?>

<div>
    {{-- Hero Section --}}
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200" alt="Bali Packages Hero"
                class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Packages</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Curated Packages</h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    {{-- Package Grid --}}
    <section class="package-listing py-10">
        <div class="container">
            <div class="row g-4">
                @forelse($packages as $index => $package)
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ $index * 200 }}">
                        <div
                            class="package-horizontal rounded-4 bg-white shadow-sm overflow-hidden d-flex flex-column flex-md-row">
                            <div class="package-img col-md-5">
                                <img src="{{ Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}"
                                    class="h-100 w-100 object-fit-cover" alt="{{ $package->title }}">
                            </div>
                            <div class="package-body col-md-7 p-4 p-xl-5">
                                <span
                                    class="text-primary small fw-black ls-2 text-uppercase mb-2 d-block">{{ $package->category ?? 'Premium Package' }}</span>
                                <h4 class="font-tenor text-uppercase mb-3">{{ $package->title }}</h4>
                                <p class="small text-muted mb-4 lead">
                                    {{ Str::limit($package->short_description, 80) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fw-bold text-dark fs-5">From
                                        ${{ number_format($package->price, 0) }}</span>
                                    <a href="{{ route('public.package-detail', $package->slug) }}" wire:navigate
                                        class="text-primary text-decoration-none fw-black ls-1 small text-uppercase">Detail
                                        <i class="bi bi-chevron-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-box-seam display-1 text-muted opacity-25 mb-4 d-block"></i>
                        <h3 class="font-tenor text-uppercase">No Packages Found</h3>
                        <p class="text-muted">Explore our other collections for your perfect trip.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
