@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 fw-bold">Payment Gateways</h2>
            <p class="text-muted mb-0">Manage gateway settings, status, and default payment method.</p>
        </div>

        <a href="{{ route('admin.payment-gateways.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-1"></i> Add Gateway
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Gateway</th>
                            <th>Image</th>
                            <th>Mode</th>
                            <th>Active</th>
                            <th>Default</th>
                            <th>Order</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gateways as $gateway)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $gateway->name }}</h6>
                                            <small class="text-muted">{{ $gateway->code }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <img
                                        src="{{ $gateway->image ? asset('storage/' . $gateway->image) : asset('image/image-not-found-icon.png') }}"
                                        width="52"
                                        height="52"
                                        class="rounded-3 border bg-white p-1"
                                        style="object-fit: contain;"
                                    >
                                </td>

                                <td>
                                    <span class="badge {{ $gateway->mode === 'live' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ ucfirst($gateway->mode) }}
                                    </span>
                                </td>

                                <td>
                                    <form action="{{ route('admin.payment-gateways.toggle-active', $gateway->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="form-check form-switch m-0">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                id="active-{{ $gateway->id }}"
                                                {{ $gateway->is_active ? 'checked' : '' }}
                                                onchange="this.form.submit()"
                                            >
                                            <label class="form-check-label" for="active-{{ $gateway->id }}">
                                                {{ $gateway->is_active ? 'On' : 'Off' }}
                                            </label>
                                        </div>
                                    </form>
                                </td>

                                <td>
                                    @if($gateway->is_default)
                                        <span class="badge bg-primary">Default</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="fw-medium">{{ $gateway->sort_order }}</span>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.payment-gateways.edit', $gateway->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Settings / Edit">
                                            <i class="bi bi-gear-fill"></i>
                                        </a>

                                        <a href="{{ route('admin.payment-gateways.edit', $gateway->id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.payment-gateways.destroy', $gateway->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this gateway?')">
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
                                        <i class="bi bi-credit-card-2-front fs-1 d-block mb-2"></i>
                                        No payment gateways found.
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
@endsection