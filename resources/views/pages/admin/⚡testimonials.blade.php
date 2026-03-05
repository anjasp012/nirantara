<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Website Content',
            'title' => 'Testimonials',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Client Reviews</h5>
        </div>
        <div class="p-4 text-center text-muted">
            What guests say about Nirantara Voyages.
        </div>
    </div>
</div>
