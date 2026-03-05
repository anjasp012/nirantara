<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Package;
use App\Models\Destination;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component {
    use WithFileUploads;

    public Package $package;
    public $title;
    public $slug;
    public $duration;
    public $price;
    public $category;
    public $image;
    public $image_old;
    public $short_description;
    public $description;
    public $is_published;
    public $badge;

    // HasMany fields
    public $itineraries = [];
    public $inclusions = [];
    public $galleries = [];
    public $galleries_old = [];

    public function mount(Package $package)
    {
        $this->package = $package->load(['itineraries.destination', 'inclusions', 'galleries']);
        $this->title = $package->title;
        $this->slug = $package->slug;
        $this->duration = $package->duration;
        $this->price = $package->price;
        $this->category = $package->category;
        $this->image_old = $package->image;
        $this->short_description = $package->short_description;
        $this->description = $package->description;
        $this->is_published = $package->is_published;
        $this->badge = $package->badge;

        $this->itineraries = $package->itineraries->toArray();
        $this->inclusions = $package->inclusions->pluck('content')->toArray();
        $this->galleries_old = $package->galleries->toArray();
    }

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function addItinerary()
    {
        $this->itineraries[] = [
            'day' => count($this->itineraries) + 1,
            'time' => '',
            'activity' => '',
            'description' => '',
            'destination_id' => '',
        ];
    }

    public function removeItinerary($index)
    {
        unset($this->itineraries[$index]);
        $this->itineraries = array_values($this->itineraries);
    }

    public function addInclusion()
    {
        $this->inclusions[] = '';
    }

    public function removeInclusion($index)
    {
        unset($this->inclusions[$index]);
        $this->inclusions = array_values($this->inclusions);
    }

    public function addGallery()
    {
        $this->galleries[] = null;
    }

    public function removeGallery($index, $isOld = false)
    {
        if ($isOld) {
            $galleryId = $this->galleries_old[$index]['id'];
            \App\Models\PackageGallery::find($galleryId)->delete();
            unset($this->galleries_old[$index]);
            $this->galleries_old = array_values($this->galleries_old);
        } else {
            unset($this->galleries[$index]);
            $this->galleries = array_values($this->galleries);
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'slug' => 'required|unique:packages,slug,' . $this->package->id,
            'price' => 'required|numeric',
            'duration' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'duration' => $this->duration,
            'price' => $this->price,
            'category' => $this->category,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'is_published' => $this->is_published,
            'badge' => $this->badge,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('packages', 'public');
        }

        $this->package->update($data);

        // Update Itineraries (delete and recreate)
        $this->package->itineraries()->delete();
        foreach ($this->itineraries as $it) {
            if ($it['activity']) {
                $this->package->itineraries()->create($it);
            }
        }

        // Update Inclusions
        $this->package->inclusions()->delete();
        foreach ($this->inclusions as $inc) {
            if ($inc) {
                $this->package->inclusions()->create(['content' => $inc]);
            }
        }

        // Save New Galleries
        foreach ($this->galleries as $gal) {
            if ($gal) {
                $this->package->galleries()->create([
                    'image' => $gal->store('packages/gallery', 'public'),
                ]);
            }
        }

        session()->flash('toast', ['type' => 'success', 'message' => 'Package updated successfully.']);
        return $this->redirect(route('admin.packages.index'), navigate: true);
    }

    public function with()
    {
        return [
            'breadcrumb' => 'Inventory / Packages',
            'title' => 'Edit Package',
            'destinations' => Destination::all(),
        ];
    }
};
?>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card-box border-0 shadow-sm">
                <div class="card-header-clean bg-white">
                    <h5 class="mb-0 fw-bold font-display">Edit Package</h5>
                    <a href="{{ route('admin.packages.index') }}" wire:navigate
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="p-4 pt-3">
                    <form wire:submit="save">
                        <div class="row g-4">
                            {{-- Filament-style Thumbnail Upload --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Package
                                    Thumbnail</label>
                                <div class="position-relative">
                                    <div class="d-flex align-items-center gap-4 p-4 rounded-4 border-2 border-dashed bg-light"
                                        style="border-color: #cbd5e1 !important; transition: all 0.2s ease;"
                                        x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                        x-on:livewire-upload-finish="isUploading = false"
                                        x-on:livewire-upload-error="isUploading = false"
                                        x-on:livewire-upload-progress="progress = $event.detail.progress">

                                        {{-- Preview Circle --}}
                                        <div class="thumbnail-preview position-relative shadow-sm rounded-circle overflow-hidden bg-white border"
                                            style="width: 100px; height: 100px; flex-shrink: 0;">
                                            @if ($image)
                                                <img src="{{ $image->temporaryUrl() }}"
                                                    class="w-100 h-100 object-fit-cover">
                                            @elseif($image_old)
                                                <img src="{{ Str::startsWith($image_old, 'http') ? $image_old : asset('storage/' . $image_old) }}"
                                                    class="w-100 h-100 object-fit-cover">
                                            @else
                                                <div
                                                    class="w-100 h-100 d-flex align-items-center justify-content-center text-muted opacity-25">
                                                    <i class="bi bi-image fs-1"></i>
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

                                        {{-- Actions --}}
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <div class="position-relative overflow-hidden">
                                                    <button type="button"
                                                        class="btn btn-sm btn-dark rounded-pill px-3">
                                                        <i class="bi bi-upload me-1"></i>
                                                        {{ $image || $image_old ? 'Replace Image' : 'Select Image' }}
                                                    </button>
                                                    <input type="file" wire:model="image"
                                                        class="position-absolute top-0 start-0 opacity-0 w-100 h-100 cursor-pointer">
                                                </div>
                                                @if ($image)
                                                    <button type="button" wire:click="$set('image', null)"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                        <i class="bi bi-x me-1"></i> Cancel New
                                                    </button>
                                                @endif
                                            </div>
                                            <p class="text-muted small mb-0">PNG, JPG or WEBP (Max. 2MB). Ideal aspect
                                                ratio 4:3 or 1:1.</p>
                                        </div>
                                    </div>
                                </div>
                                @error('image')
                                    <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Title & Info --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Package
                                    Title</label>
                                <input type="text" wire:model.live="title"
                                    class="form-control rounded-3 py-2 bg-light border-0">
                                @error('title')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Slug</label>
                                <input type="text" wire:model="slug"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Price
                                    (USD)</label>
                                <input type="number" step="0.01" wire:model="price"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Duration</label>
                                <input type="text" wire:model="duration"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Badge</label>
                                <input type="text" wire:model="badge"
                                    class="form-control bg-light border-0 rounded-3 py-2">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Category / Travel
                                    Style</label>
                                <input type="text" wire:model="category"
                                    class="form-control bg-light border-0 rounded-3 py-2"
                                    placeholder="e.g. Signature Collection">
                            </div>

                            {{-- Description --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Short
                                    Description</label>
                                <textarea wire:model="short_description" class="form-control bg-light border-0 rounded-3 py-2" rows="2"></textarea>
                            </div>

                            <div class="col-md-12" wire:ignore>
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">Full
                                    Description</label>
                                <div x-data="{ content: @entangle('description') }" x-init="tinymce.init({
                                    target: $refs.tinymce,
                                    plugins: 'image link lists media paste autoresize',
                                    toolbar: 'undo redo | bold italic | bullist numlist | link | removeformat',
                                    height: 300,
                                    setup: function(editor) {
                                        editor.on('blur change', function() { content = editor.getContent(); });
                                        editor.on('init', function() { if (content) editor.setContent(content); });
                                        $watch('content', value => { if (value !== editor.getContent()) editor.setContent(value || ''); });
                                    }
                                });">
                                    <textarea x-ref="tinymce" class="form-control bg-light border-0 rounded-3 py-2"></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Gallery Section --}}
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">Gallery Highlights</h6>
                                    <button type="button" wire:click="addGallery"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Add Image
                                    </button>
                                </div>
                                <div class="row g-3">
                                    {{-- Old Galleries --}}
                                    @foreach ($galleries_old as $index => $gal)
                                        <div class="col-md-3">
                                            <div class="bg-light rounded-4 p-2 text-center position-relative border">
                                                <button type="button"
                                                    wire:click="removeGallery({{ $index }}, true)"
                                                    class="btn btn-link text-danger position-absolute top-0 end-0 p-1">
                                                    <i class="bi bi-trash small"></i>
                                                </button>
                                                <img src="{{ Str::startsWith($gal['image'], 'http') ? $gal['image'] : asset('storage/' . $gal['image']) }}"
                                                    class="rounded-3 w-100 object-fit-cover" style="height: 120px;">
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- New Galleries --}}
                                    @foreach ($galleries as $index => $gal)
                                        <div class="col-md-3">
                                            <div class="bg-light rounded-4 p-2 text-center position-relative border">
                                                <button type="button" wire:click="removeGallery({{ $index }})"
                                                    class="btn btn-link text-danger position-absolute top-0 end-0 p-1">
                                                    <i class="bi bi-x small"></i>
                                                </button>
                                                @if (is_object($gal))
                                                    <img src="{{ $gal->temporaryUrl() }}"
                                                        class="rounded-3 w-100 object-fit-cover"
                                                        style="height: 120px;">
                                                @else
                                                    <div class="py-4 position-relative">
                                                        <i class="bi bi-plus-square text-muted opacity-50 fs-4"></i>
                                                        <input type="file"
                                                            wire:model="galleries.{{ $index }}"
                                                            class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Itinerary Section --}}
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">Itinerary (Destinations per Step)</h6>
                                    <button type="button" wire:click="addItinerary"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Add Day
                                    </button>
                                </div>
                                <div class="row g-3">
                                    @foreach ($itineraries as $index => $item)
                                        <div class="col-12 p-3 bg-light rounded-4 position-relative">
                                            <button type="button" wire:click="removeItinerary({{ $index }})"
                                                class="btn btn-link text-danger position-absolute top-0 end-0 m-1">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                            <div class="row g-3">
                                                <div class="col-md-2">
                                                    <label class="small text-muted fw-bold">Day</label>
                                                    <input type="number"
                                                        wire:model="itineraries.{{ $index }}.day"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="small text-muted fw-bold">Destination</label>
                                                    <select
                                                        wire:model="itineraries.{{ $index }}.destination_id"
                                                        class="form-select bg-white border-0 py-2">
                                                        <option value="">Select Destination</option>
                                                        @foreach ($destinations as $dest)
                                                            <option value="{{ $dest->id }}">{{ $dest->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="small text-muted fw-bold">Time</label>
                                                    <input type="text"
                                                        wire:model="itineraries.{{ $index }}.time"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="small text-muted fw-bold">Activity</label>
                                                    <input type="text"
                                                        wire:model="itineraries.{{ $index }}.activity"
                                                        class="form-control bg-white border-0 py-2">
                                                </div>
                                                <div class="col-12" wire:ignore>
                                                    <label class="small text-muted fw-bold">Description</label>
                                                    <div x-data="{ content: @entangle('itineraries.' . $index . '.description') }" x-init="tinymce.init({
                                                        target: $refs.tinymce_it,
                                                        plugins: 'image link lists media paste autoresize',
                                                        toolbar: 'bold italic | bullist numlist | link | removeformat',
                                                        height: 200,
                                                        setup: function(editor) {
                                                            editor.on('blur change', function() { content = editor.getContent(); });
                                                            editor.on('init', function() { if (content) editor.setContent(content); });
                                                            $watch('content', value => { if (value !== editor.getContent()) editor.setContent(value || ''); });
                                                        }
                                                    });">
                                                        <textarea x-ref="tinymce_it" class="form-control bg-white border-0"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Inclusions --}}
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-uppercase ls-1">What's Included</h6>
                                    <button type="button" wire:click="addInclusion"
                                        class="btn btn-sm btn-link text-dark p-0">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                </div>
                                @foreach ($inclusions as $index => $inc)
                                    <div class="input-group mb-2">
                                        <input type="text" wire:model="inclusions.{{ $index }}"
                                            class="form-control bg-light border-0 py-2">
                                        <button class="btn btn-light border-0" type="button"
                                            wire:click="removeInclusion({{ $index }})">
                                            <i class="bi bi-dash-circle text-danger"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" wire:model="is_published"
                                        id="isPublished">
                                    <label class="form-check-label fw-bold small text-muted text-uppercase"
                                        for="isPublished">Set as Published</label>
                                </div>
                            </div>

                            <div class="col-md-12 pt-3">
                                <button type="submit"
                                    class="btn btn-dark rounded-pill px-5 py-2 fw-medium shadow-sm">
                                    <i class="bi bi-check2-circle me-2"></i> Update Package
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
