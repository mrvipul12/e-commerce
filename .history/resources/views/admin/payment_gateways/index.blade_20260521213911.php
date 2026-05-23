@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Payment Gateways</h2>
        <a href="{{ route('admin.payment-gateways.create') }}" class="btn btn-primary">Add Gateway</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Image</th>
                <th>Mode</th>
                <th>Active</th>
                <th>Default</th>
                <th>Order</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gateways as $gateway)
                <tr>
                    <td>{{ $gateway->name }}</td>
                    <td>
                        <img 
                            src="{{ $gateway->image 
                                ? asset('storage/' . $gateway->image) 
                                : asset('image/image-not-found-icon.png') }}"
                            width="50"
                            class="rounded border"
                        >
                    </td>
                    <td>{{ $gateway->mode }}</td>
                    <td>{{ $gateway->is_active ? 'Yes' : 'No' }}</td>
                    <td>{{ $gateway->is_default ? 'Yes' : 'No' }}</td>
                    <td>{{ $gateway->sort_order }}</td>
                    <td>
                        <a href="{{ route('admin.payment-gateways.edit', $gateway) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.payment-gateways.destroy', $gateway) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this gateway?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection