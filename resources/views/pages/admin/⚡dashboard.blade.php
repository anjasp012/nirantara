<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.admin')] class extends Component {
    public function with()
    {
        return [
            'breadcrumb' => 'Overview',
            'title' => 'Dashboard',
        ];
    }
};
?>

<div>
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">342<span class="fs-4 text-muted fw-normal">m</span></div>
            <div class="d-flex align-items-center text-success small fw-medium">
                <i class="bi bi-arrow-up-right me-1"></i> 12.5% vs last month
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Bookings</div>
            <div class="stat-value">1,248</div>
            <div class="d-flex align-items-center text-success small fw-medium">
                <i class="bi bi-arrow-up-right me-1"></i> 8.2% vs last month
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Experiences</div>
            <div class="stat-value">24</div>
            <div class="d-flex align-items-center text-muted small fw-medium">
                Across 5 regions
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Client Satisfaction</div>
            <div class="stat-value">4.9</div>
            <div class="d-flex align-items-center text-warning small fw-medium">
                <i class="bi bi-star-fill me-1"></i> Based on 850 reviews
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Requests -->
        <div class="col-lg-12 col-xl-8">
            <div class="card-box h-100">
                <div class="card-header-clean">
                    <h5 class="mb-0 fw-bold font-display">Recent Requests</h5>
                    <a href="#" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table-listing">
                        <thead>
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th style="min-width: 150px;">Guest</th>
                                <th style="min-width: 150px;">Experience</th>
                                <th>Amount</th>
                                <th class="pe-4 text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 font-monospace text-muted small">#ORD-9821</td>
                                <td>
                                    <div class="fw-medium">John Doe</div>
                                </td>
                                <td>Nusa Penida Trip</td>
                                <td class="fw-bold text-dark">@money(150, 'USD', true)</td>
                                <td class="pe-4 text-end"><span class="status-pill status-confirmed">Confirmed</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 font-monospace text-muted small">#ORD-9822</td>
                                <td>
                                    <div class="fw-medium">Sarah Smith</div>
                                </td>
                                <td>Ubud Cultural</td>
                                <td class="fw-bold text-dark">@money(210, 'USD', true)</td>
                                <td class="pe-4 text-end"><span class="status-pill status-pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 font-monospace text-muted small">#ORD-9823</td>
                                <td>
                                    <div class="fw-medium">Michael Ross</div>
                                </td>
                                <td>Kintamani Trek</td>
                                <td class="fw-bold text-dark">@money(85, 'USD', true)</td>
                                <td class="pe-4 text-end"><span class="status-pill status-confirmed">Confirmed</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Trending -->
        <div class="col-lg-12 col-xl-4">
            <div class="card-box h-100">
                <div class="card-header-clean">
                    <h5 class="mb-0 fw-bold font-display">Trending</h5>
                </div>
                <div class="p-0">
                    <a href="#"
                        class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark hover-bg-light">
                        <div class="fw-bold text-muted fs-4 me-3" style="width: 24px;">01</div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">Nusa Penida West</div>
                            <div class="small text-muted">482 views this week</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                    <a href="#"
                        class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark hover-bg-light">
                        <div class="fw-bold text-muted fs-4 me-3" style="width: 24px;">02</div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">Mount Batur Sunrise</div>
                            <div class="small text-muted">350 views this week</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
