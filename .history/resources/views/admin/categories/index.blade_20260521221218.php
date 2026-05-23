@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1 fw-bold">Categories</h2>
            <p class="text-muted mb-0">Manage category image, status, and ordering.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-1"></i> Add Category
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Categories</div>
                        <div class="fs-3 fw-bold">{{ $categories->count() }}</div>
                    </div>
                    <div class="fs-1 text-primary">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Active Categories</div>
                        <div class="fs-3 fw-bold">{{ $categories->where('is_active', 1)->count() }}</div>
                    </div>
                    <div class="fs-1 text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Inactive Categories</div>
                        <div class="fs-3 fw-bold">{{ $categories->where('is_active', 0)->count() }}</div>
                    </div>
                    <div class="fs-1 text-warning">
                        <i class="bi bi-pause-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Category</th>
                            <th>Image</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-box">
                                            {{ strtoupper(substr($category->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $category->name }}</div>
                                            <small class="text-muted">ID: {{ $category->id }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <img
                                        src="{{ $category->image ? asset('storage/' . $category->image) : asset('image/image-not-found-icon.png') }}"
                                        width="54"
                                        height="54"
                                        class="rounded-3 border bg-white p-1"
                                        style="object-fit: contain;"
                                    >
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">{{ $category->slug }}</span>
                                </td>

                                <td style="max-width: 280px;">
                                    <div class="text-muted text-truncate">
                                        {{ $category->description ?: 'No description added.' }}
                                    </div>
                                </td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="fw-semibold">{{ $category->sort_order }}</span>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-gear-fill"></i>
                                        </a>

                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Update">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this category?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                        No categories found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-box{
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(59,130,246,.20);
        flex: 0 0 auto;
    }
</style>
@endsection