<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] class extends Component {
    use WithPagination;

    public function delete(Package $package)
    {
        $package->delete();
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Package deleted successfully.']);
    }

    public function with()
    {
        return [
            'breadcrumb' => 'Inventory',
            'title' => 'Packages',
            'packages' => Package::latest()->paginate(10),
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">All Packages</h5>
            <a href="{{ route('admin.packages.tambah') }}" wire:navigate
                class="btn btn-sm btn-dark rounded-pill px-4 fw-medium">
                <i class="bi bi-plus-lg me-2"></i> Add New Package
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-listing">
                <thead>
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if ($package->image)
                                        <img src="{{ Str::startsWith($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}"
                                            class="rounded-3 me-3"
                                            style="width: 45px; height: 45px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi bi-box-seam text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold">{{ $package->title }}</div>
                                        <div class="small text-muted">{{ $package->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="fw-bold text-dark">${{ number_format($package->price, 0) }}</td>
                            <td>{{ $package->duration }}</td>
                            <td>
                                @if ($package->is_published)
                                    <span class="status-pill status-confirmed px-2 py-1 rounded-pill small"
                                        style="background-color: #e6fcf5; color: #0ca678;">Published</span>
                                @else
                                    <span class="status-pill status-pending text-muted px-2 py-1 rounded-pill small"
                                        style="background-color: #f8f9fa;">Draft</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.packages.ubah', $package) }}" wire:navigate
                                    class="btn btn-sm btn-light border rounded-pill px-3">
                                    <i class="bi bi-pencil-square small me-1"></i> Edit
                                </a>
                                <button wire:click="delete({{ $package->id }})"
                                    wire:confirm="Are you sure you want to delete this package?"
                                    class="btn btn-sm btn-light border rounded-pill px-3 text-danger">
                                    <i class="bi bi-trash small me-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">No packages found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($packages->hasPages())
            <div class="p-4 border-top">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</div>
