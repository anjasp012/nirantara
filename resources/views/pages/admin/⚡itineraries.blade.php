<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Inventory',
            'title' => 'Itineraries',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Itinerary Builder</h5>
        </div>
        <div class="p-4 text-center text-muted">
            Define day-by-day plans for your packages.
        </div>
    </div>
</div>
