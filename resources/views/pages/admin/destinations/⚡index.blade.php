<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Destination;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] class extends Component {
    use WithPagination;

    public function delete(Destination $destination)
    {
        $destination->delete();
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Destination deleted successfully.']);
    }

    public function with()
    {
        return [
            'breadcrumb' => 'Inventory',
            'title' => 'Destinations',
            'destinations' => Destination::latest()->paginate(10),
        ];
    }
};
?>

<div>
    <div class="card-box">
        <div class="card-header-clean">
            <h5 class="mb-0 fw-bold font-display">All Destinations</h5>
            <a href="{{ route('admin.destinations.tambah') }}" wire:navigate
                class="btn btn-sm btn-dark rounded-pill px-4 fw-medium">
                <i class="bi bi-plus-lg me-2"></i> Add Destination
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-listing">
                <thead>
                    <tr>
                        <th class="ps-4">Destination</th>
                        <th>Short Description</th>
                        <th>Packages</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destinations as $destination)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if ($destination->image)
                                        <img src="{{ Str::startsWith($destination->image, 'http') ? $destination->image : asset('storage/' . $destination->image) }}"
                                            class="rounded-3 me-3"
                                            style="width: 45px; height: 45px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi bi-map text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold">{{ $destination->name }}</div>
                                        <div class="small text-muted">{{ $destination->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span
                                    class="text-muted small">{{ Str::limit($destination->short_description, 50) }}</span>
                            </td>
                            <td>
                                <span
                                    class="badge bg-light text-dark border">{{ $destination->itineraries()->distinct('package_id')->count('package_id') }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.destinations.ubah', $destination) }}" wire:navigate
                                    class="btn btn-sm btn-light border rounded-pill px-3">
                                    <i class="bi bi-pencil-square small me-1"></i> Edit
                                </a>
                                <button wire:click="delete({{ $destination->id }})"
                                    wire:confirm="Are you sure you want to delete this destination?"
                                    class="btn btn-sm btn-light border rounded-pill px-3 text-danger">
                                    <i class="bi bi-trash small me-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">No destinations found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($destinations->hasPages())
            <div class="p-4 border-top">
                {{ $destinations->links() }}
            </div>
        @endif
    </div>
</div>
