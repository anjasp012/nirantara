<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Website Content',
            'title' => 'Pages & Policy',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Static Pages</h5>
        </div>
        <div class="p-4 text-center text-muted">
            Manage terms, privacy, and about us pages.
        </div>
    </div>
</div>
