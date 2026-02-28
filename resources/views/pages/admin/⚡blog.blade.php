<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Website Content',
            'title' => 'Blog',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Articles</h5>
            <button class="btn btn-dark rounded-pill px-3 fw-medium">New Post</button>
        </div>
        <div class="p-4 text-center text-muted">
            Share Bali travel tips and stories.
        </div>
    </div>
</div>
