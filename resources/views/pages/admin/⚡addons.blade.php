<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Inventory',
            'title' => 'Add-Ons',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Extra Services</h5>
        </div>
        <div class="p-4 text-center text-muted">
            Manage extra services like Photographers, Transport, etc.
        </div>
    </div>
</div>
