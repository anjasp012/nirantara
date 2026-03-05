<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

new #[Layout('layouts.admin')] class extends Component {
    use WithFileUploads, WithPagination;

    public $image;
    public $title;
    public $category = 'Activities';

    public function updatedImage()
    {
        // Auto-fill title based on filename or just leave blank
        if (!$this->title && $this->image) {
            $this->title = 'Gallery Image';
        }
    }

    public function save()
    {
        $this->validate([
            'image' => 'required|image|max:2048',
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        $path = $this->image->store('galleries', 'public');

        Gallery::create([
            'image' => $path,
            'title' => $this->title,
            'category' => $this->category,
        ]);

        $this->reset(['image', 'title']);
        session()->flash('toast', ['type' => 'success', 'message' => 'Photo added successfully.']);
        return $this->redirect(route('admin.gallery'), navigate: true);
    }

    public function delete(Gallery $gallery)
    {
        if (Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Photo removed from gallery.']);
    }

    public function with()
    {
        return [
            'breadcrumb' => 'Website Content',
            'title' => 'Media Gallery',
            'galleries' => Gallery::latest()->paginate(12),
        ];
    }
};
?>

<div>
    <div class="row g-4">
        {{-- Upload Section --}}
        <div class="col-md-4">
            <div class="card-box sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-header-clean">
                    <h6 class="mb-0 fw-bold font-display"><i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Upload
                        Photo</h6>
                </div>
                <div class="p-4">
                    <form wire:submit="save">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Photo File</label>
                            <div class="position-relative">
                                <div class="d-flex flex-column align-items-center justify-content-center p-4 rounded-4 border-2 border-dashed bg-light text-center"
                                    style="border-color: #cbd5e1 !important; transition: all 0.2s ease; cursor: pointer;"
                                    x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress"
                                    onclick="document.getElementById('galleryImageUpload').click()">

                                    <div class="position-relative w-100 overflow-hidden rounded-3 mb-3"
                                        style="aspect-ratio: 4/3;">
                                        @if ($image)
                                            <img src="{{ $image->temporaryUrl() }}"
                                                class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div
                                                class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted opacity-50 bg-white">
                                                <i class="bi bi-display fs-1 mb-2"></i>
                                                <span class="small">Click to browse</span>
                                            </div>
                                        @endif

                                        {{-- Upload Progress Overlay --}}
                                        <div x-show="isUploading"
                                            class="position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center px-2">
                                            <div class="progress w-100" style="height: 4px;">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                    :style="'width: ' + progress + '%'"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-muted small">JPG, PNG, WEBP (Max 2MB)</span>
                                </div>
                                <input type="file" id="galleryImageUpload" wire:model="image" class="d-none">
                            </div>
                            @error('image')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Image Title</label>
                            <input type="text" wire:model="title"
                                class="form-control rounded-3 py-2 bg-light border-0" placeholder="E.g. Bali Sunset">
                            @error('title')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Category</label>
                            <select wire:model="category" class="form-select rounded-3 py-2 bg-light border-0">
                                <option value="Activities">Activities</option>
                                <option value="Destinations">Destinations</option>
                                <option value="Accommodations">Accommodations</option>
                                <option value="General">General / Other</option>
                            </select>
                            @error('category')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-medium"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save"><i class="bi bi-upload me-2"></i>Upload to
                                Gallery</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-2"
                                    role="status" aria-hidden="true"></span>Uploading...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Gallery Grid --}}
        <div class="col-md-8">
            <div class="card-box h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold font-display">Published Galleries</h6>
                    <span class="badge bg-light text-dark border">{{ $galleries->total() }} Photos</span>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        @forelse ($galleries as $gallery)
                            <div class="col-sm-6 col-lg-4">
                                <div class="position-relative rounded-4 overflow-hidden group shadow-sm border h-100 bg-white"
                                    style="transition: all 0.3s ease;">
                                    <div class="ratio ratio-4x3 bg-light">
                                        <img src="{{ asset('storage/' . $gallery->image) }}"
                                            class="object-fit-cover w-100 h-100" alt="{{ $gallery->title }}">
                                    </div>
                                    <div class="p-3">
                                        <div class="fw-bold fs-7 text-truncate" title="{{ $gallery->title }}">
                                            {{ $gallery->title }}</div>
                                        <div class="small text-muted">{{ $gallery->category }}</div>
                                    </div>
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <button wire:click="delete({{ $gallery->id }})"
                                            wire:confirm="Delete this photo definitively?"
                                            class="btn btn-sm btn-danger rounded-circle shadow-sm"
                                            style="width: 32px; height: 32px; padding: 0; line-height: 1;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-5 text-center text-muted border-2 border-dashed rounded-4">
                                <i class="bi bi-image fs-1 mb-2 d-block"></i>
                                <span class="fw-medium">No photos found.</span>
                                <div class="small mt-1">Upload on the left to start.</div>
                            </div>
                        @endforelse
                    </div>

                    @if ($galleries->hasPages())
                        <div class="mt-4">
                            {{ $galleries->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
