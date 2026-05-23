@extends('admin.layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Items</h2>
            <p class="text-muted mb-0">
                Manage product items and category mapping.
            </p>
        </div>

        <a href="{{ route('admin.items.create') }}"
           class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-1"></i>
            Add Item
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th class="ps-4">Item</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($items as $item)

                            <tr>

                                <td class="ps-4">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="avatar-box">
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="fw-semibold">
                                                {{ $item->name }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $item->slug }}
                                            </small>
                                        </div>

                                    </div>

                                </td>

                                <td>

                                    <img
                                        src="{{ $item->image ? asset('storage/' . $item->image) : asset('image/image-not-found-icon.png') }}"
                                        width="55"
                                        height="55"
                                        class="rounded-3 border bg-white p-1"
                                        style="object-fit: contain;"
                                    >

                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ $item->category->name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-bold text-success">
                                        ₹{{ number_format($item->price, 2) }}
                                    </span>
                                </td>

                                <td>

                                    @if($item->is_active)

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
                                    {{ $item->sort_order }}
                                </td>

                                <td class="text-end pe-4">

                                    <div class="btn-group">

                                        <a href="{{ route('admin.items.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-primary">

                                            <i class="bi bi-gear-fill"></i>

                                        </a>

                                        <a href="{{ route('admin.items.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-warning">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <form action="{{ route('admin.items.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this item?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                <i class="bi bi-trash3-fill"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-5">

                                    <div class="text-muted">

                                        <i class="bi bi-bag-x fs-1 d-block mb-2"></i>

                                        No items found.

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
    background: linear-gradient(135deg, #10b981, #047857);
    color: #fff;
    font-weight: 700;
}

</style>

@endsection