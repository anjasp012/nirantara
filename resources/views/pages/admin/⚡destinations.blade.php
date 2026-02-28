<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Inventory',
            'title' => 'Destinations',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Manage Destinations</h5>
            <button class="btn btn-dark rounded-pill px-3 fw-medium">Add Destination</button>
        </div>
        <div class="p-4 text-center text-muted">
            Management for Bali destinations (Ubud, Canggu, etc.)
        </div>
    </div>
</div>
