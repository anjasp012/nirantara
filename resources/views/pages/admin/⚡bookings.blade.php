<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Overview',
            'title' => 'Bookings',
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">Recent Bookings</h5>
        </div>
        <div class="table-responsive">
            <table class="table-listing">
                <thead>
                    <tr>
                        <th class="ps-4">Booking ID</th>
                        <th>Guest</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th class="pe-4 text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 text-muted small">#BK-0000</td>
                        <td colspan="4" class="text-center py-4">No bookings yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
