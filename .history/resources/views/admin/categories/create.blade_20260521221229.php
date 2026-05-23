@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1 fw-bold">Create Category</h2>
            <p class="text-muted mb-0">Add a new category for your product catalog.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name') }}" placeholder="Category name">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Slug</label>
                                <input type="text" name="slug" class="form-control form-control-lg" value="{{ old('slug') }}" placeholder="category-slug">
                                <small class="text-muted">Optional. Leave blank to generate automatically.</small>
                                @error('slug') <small class="text-danger d-block">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control form-control-lg" value="{{ old('sort_order', 0) }}">
                                @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold d-block">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" rows="6" class="form-control" placeholder="Category description">{{ old('description') }}</textarea>
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="upload-card h-100">
                            <label class="form-label fw-semibold">Category Image</label>

                            <div class="image-preview-box mb-3">
                                <img id="previewImage"
                                     src="{{ asset('image/image-not-found-icon.png') }}"
                                     alt="preview"
                                     class="img-fluid rounded-4"
                                     style="max-height: 240px; object-fit: contain;">
                            </div>

                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewCategoryImage(event)">
                            <small class="text-muted d-block mt-2">Recommended: square image, PNG or JPG.</small>
                            @error('image') <small class="text-danger d-block">{{ $message }}</small> @enderror

                            <div class="mt-4 p-3 rounded-4 bg-light border">
                                <div class="fw-semibold mb-2">Quick Tips</div>
                                <div class="text-muted small">Use short category names, clear images, and a proper slug for SEO-friendly URLs.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-save me-1"></i> Save Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewCategoryImage(event) {
    const input = event.target;
    const preview = document.getElementById('previewImage');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = "{{ asset('image/image-not-found-icon.png') }}";
    }
}
</script>

<style>
    .upload-card{
        background: #fff;
        border: 1px solid rgba(148,163,184,.25);
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 10px 30px rgba(15,23,42,.04);
    }
    .image-preview-box{
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 260px;
        border-radius: 20px;
        border: 1px dashed rgba(148,163,184,.45);
        background: #f8fafc;
        padding: 18px;
    }
</style>
@endsection