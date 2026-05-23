@extends('admin.layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Create Item</h2>
            <p class="text-muted mb-0">
                Add new product item.
            </p>
        </div>

        <a href="{{ route('admin.items.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4 p-lg-5">

            <form action="{{ route('admin.items.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    <div class="col-lg-8">

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Category
                                </label>

                                <select name="category_id"
                                        class="form-select form-select-lg">

                                    <option value="">Select Category</option>

                                    @foreach($categories as $category)

                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Name
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control form-control-lg"
                                       value="{{ old('name') }}">

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Slug
                                </label>

                                <input type="text"
                                       name="slug"
                                       class="form-control form-control-lg"
                                       value="{{ old('slug') }}">

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Price
                                </label>

                                <input type="number"
                                       step="0.01"
                                       name="price"
                                       class="form-control form-control-lg"
                                       value="{{ old('price') }}">

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Sort Order
                                </label>

                                <input type="number"
                                       name="sort_order"
                                       class="form-control form-control-lg"
                                       value="{{ old('sort_order', 0) }}">

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold d-block">
                                    Status
                                </label>

                                <div class="form-check form-switch mt-2">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_active"
                                           value="1"
                                           checked>

                                    <label class="form-check-label">
                                        Active
                                    </label>

                                </div>

                            </div>

                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea name="description"
                                          rows="6"
                                          class="form-control">{{ old('description') }}</textarea>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="upload-card">

                            <label class="form-label fw-semibold">
                                Item Image
                            </label>

                            <div class="image-preview-box mb-3">

                                <img id="previewImage"
                                     src="{{ asset('image/image-not-found-icon.png') }}"
                                     class="img-fluid rounded-4"
                                     style="max-height:240px;object-fit:contain;">

                            </div>

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*"
                                   onchange="previewItemImage(event)">

                        </div>

                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">

                    <button type="submit"
                            class="btn btn-primary btn-lg px-4">

                        <i class="bi bi-save me-1"></i>
                        Save Item

                    </button>

                    <a href="{{ route('admin.items.index') }}"
                       class="btn btn-outline-secondary btn-lg px-4">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function previewItemImage(event)
{
    const input = event.target;
    const preview = document.getElementById('previewImage');

    if(input.files && input.files[0])
    {
        const reader = new FileReader();

        reader.onload = function(e)
        {
            preview.src = e.target.result;
        }

        reader.readAsDataURL(input.files[0]);
    }
}

</script>

<style>

.upload-card{
    background: #fff;
    border: 1px solid rgba(148,163,184,.25);
    border-radius: 24px;
    padding: 22px;
}

.image-preview-box{
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:260px;
    border-radius:20px;
    border:1px dashed rgba(148,163,184,.45);
    background:#f8fafc;
    padding:18px;
}

</style>

@endsection