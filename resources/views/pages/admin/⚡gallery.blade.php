<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Website Content',
            'title' => 'Gallery',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Media Gallery</h5>
        </div>
        <div class="p-4 text-center text-muted">
            Upload and manage photos of Bali trips.
        </div>
    </div>
</div>
