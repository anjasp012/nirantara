<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component {
    use WithFileUploads;

    public $title;
    public $slug;
    public $description;
    public $price;
    public $duration;
    public $thumbnail;
    public $is_active = true;

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'slug' => 'required|unique:packages,slug',
            'price' => 'required|numeric',
            'duration' => 'required',
            'thumbnail' => 'nullable|image|max:1024',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'duration' => $this->duration,
            'is_active' => $this->is_active,
        ];

        if ($this->thumbnail) {
            $data['thumbnail'] = $this->thumbnail->store('packages', 'public');
        }

        Package::create($data);

        session()->flash('toast', ['type' => 'success', 'message' => 'Package created successfully.']);
        return $this->redirect(route('admin.packages.index'), navigate: true);
    }

    public function with()
    {
        return [
            'breadcrumb' => 'Inventory / Packages',
            'title' => 'Add New Package',
        ];
    }
};
?>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card-box border-0 shadow-sm">
                <div class="card-header-clean bg-white">
                    <h5 class="mb-0 fw-bold font-display">Add Package</h5>
                    <a href="{{ route('admin.packages.index') }}" wire:navigate
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="p-4 pt-3">
                    <form wire:submit="save">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Thumbnail</label>
                                <div class="upload-zone position-relative border-2 border-dashed rounded-4 p-4 text-center bg-light"
                                    style="border-color: #E2E8F0 !important;">

                                    @if ($thumbnail)
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ $thumbnail->temporaryUrl() }}" class="rounded-3 shadow-sm"
                                                style="max-height: 200px; width: 100%; object-fit: cover;">
                                            <button type="button" x-on:click="$wire.set('thumbnail', null)"
                                                class="btn btn-danger btn-sm rounded-circle position-absolute top-0 start-100 translate-middle shadow">
                                                <i class="bi bi-x small"></i>
                                            </button>
                                        </div>
                                    @else
                                        <div class="py-4" x-data="{ isUploading: false, progress: 0 }"
                                            x-on:livewire-upload-start="isUploading = true"
                                            x-on:livewire-upload-finish="isUploading = false"
                                            x-on:livewire-upload-error="isUploading = false"
                                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                                            <i class="bi bi-images fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                            <div class="fw-bold mb-1">Drop your image here</div>
                                            <div class="small text-muted mb-3">PNG, JPG up to 1MB</div>
                                            <input type="file" wire:model="thumbnail"
                                                class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer"
                                                style="cursor: pointer;">
                                            <span class="btn btn-dark rounded-pill px-4 btn-sm">Browse Files</span>
                                            <!-- Progress Bar -->
                                            <div x-show="isUploading" class="progress mt-3" style="height: 6px;">
                                                <div class="progress-bar bg-dark" role="progressbar"
                                                    :style="'width: ' + progress + '%'"></div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @error('thumbnail')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Package
                                    Title</label>
                                <input type="text" wire:model.live="title"
                                    class="form-control rounded-3 py-2 bg-light border-0"
                                    placeholder="e.g. Nusa Penida Exclusive Trip">
                                @error('title')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">URL /
                                    Permalink</label>
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-light border-0 rounded-start-3 small text-muted pe-0">{{ rtrim(config('app.url'), '/') }}/packages/</span>
                                    <input type="text" wire:model="slug"
                                        class="form-control bg-light border-0 rounded-end-3 py-2 ps-1"
                                        placeholder="slug-url">
                                </div>
                                <div class="mt-1 small text-muted opacity-75">Your package will be accessible at: <span
                                        class="text-dark">{{ rtrim(config('app.url'), '/') }}/packages/<span
                                            class="fw-bold">{{ $slug ?: '...' }}</span></span></div>
                                @error('slug')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Price
                                    (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-3">$</span>
                                    <input type="number" step="0.01" wire:model="price"
                                        class="form-control bg-light border-0 rounded-end-3 py-2" placeholder="0.00">
                                </div>
                                @error('price')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Duration</label>
                                <input type="text" wire:model="duration"
                                    class="form-control bg-light border-0 rounded-3 py-2"
                                    placeholder="e.g. 3 Days 2 Nights">
                                @error('duration')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12" wire:ignore>
                                <label
                                    class="form-label fw-bold small text-muted text-uppercase mb-1">Description</label>
                                <div x-data="{ content: @entangle('description') }" x-init="tinymce.init({
                                    target: $refs.tinymce,
                                    plugins: 'image link lists media paste autoresize',
                                    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image | removeformat',
                                    paste_data_images: true,
                                    height: 400,
                                    image_advtab: true,
                                    image_title: true,
                                    automatic_uploads: true,
                                    file_picker_types: 'image',
                                    setup: function(editor) {
                                        editor.on('blur change', function(e) {
                                            content = editor.getContent();
                                        });
                                        editor.on('init', function(e) {
                                            if (content) {
                                                editor.setContent(content);
                                            }
                                        });
                                        $watch('content', function(newValue) {
                                            if (newValue !== editor.getContent()) {
                                                editor.setContent(newValue || '');
                                            }
                                        });
                                    }
                                });">
                                    <textarea x-ref="tinymce" class="form-control bg-light border-0 rounded-3 py-2"></textarea>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" wire:model="is_active"
                                        id="isActive">
                                    <label class="form-check-label fw-bold small text-muted text-uppercase"
                                        for="isActive">Set as Active</label>
                                </div>
                            </div>

                            <div class="col-md-12 pt-3">
                                <button type="submit" class="btn btn-dark rounded-pill px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-plus-lg me-2"></i> Save Package
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
