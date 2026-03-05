<?php

use Livewire\Component;
use App\Models\Destination;

new class extends Component {
    public function with()
    {
        return [
            'destinations' => Destination::all(),
        ];
    }
};
?>

<div>
    {{-- Hero Section --}}
    <header class="header-gallery py-10 position-relative overflow-hidden">
        <div class="header-bg w-100 h-100 position-absolute top-0 start-0">
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200" alt="Bali Destinations"
                class="w-100 h-100 object-fit-cover">
        </div>
        <div class="header-overlay w-100 h-100 position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 text-center py-5" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}"
                            class="text-decoration-none text-white-50">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Destinations</li>
                </ol>
            </nav>
            <h1 class="display-3 font-tenor text-uppercase text-white mb-0 ls-4">Bali Destinations</h1>
            <div class="mx-auto bg-primary mt-4" style="width: 60px; height: 2px;"></div>
        </div>
    </header>

    {{-- Destinations Grid --}}
    <section class="section-destinations py-10 bg-white">
        <div class="container">
            <div class="row g-4">
                @foreach ($destinations as $index => $destination)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="card-destination">
                            <div class="img-container">
                                <img src="{{ $destination->image }}" alt="{{ $destination->name }}">
                            </div>
                            <a href="{{ route('public.destination-detail', $destination->slug) }}"
                                class="text-decoration-none" wire:navigate>
                                <div class="card-content p-4 text-center">
                                    <h4 class="font-tenor text-uppercase mb-2 text-dark">{{ $destination->name }}</h4>
                                    <p class="small text-muted mb-3">{{ $destination->short_description }}</p>
                                    <span class="btn btn-sm btn-outline-primary rounded-pill px-4">See Packages</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section class="py-10 bg-light-soft text-center" data-aos="fade-up">
        <div class="container py-4">
            <h2 class="font-tenor text-uppercase mb-4">Can't decide where to go?</h2>
            <p class="lead text-secondary mb-5 mx-auto" style="max-width: 600px;">
                Our destination experts can help you mix and match these iconic locations into a single, seamless
                journey.
            </p>
            <a href="{{ route('public.contact') }}"
                class="btn btn-dark rounded-pill px-5 py-3 text-uppercase fw-bold ls-2" wire:navigate>
                Consult an Expert
            </a>
        </div>
    </section>
</div>
