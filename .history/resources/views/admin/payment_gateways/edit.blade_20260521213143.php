@extends('admin.layouts.app')

@section('title', 'Edit Payment Gateway')
@section('page-title', 'Edit Payment Gateway')

@section('content')
<div class="table-card">
    <form action="{{ route('admin.payment-gateways.update', $gateway->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Gateway Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $gateway->name) }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">

                <label class="form-label">Gateway Image</label>

                <input type="file"
                    name="image"
                    class="form-control">

                @if($gateway->image)

                    <div class="mt-2">

                        <img src="{{ asset('storage/' . $gateway->image) }}"
                            width="80"
                            class="rounded border">

                    </div>

                @endif

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="col-md-6">
                <label class="form-label">Gateway Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $gateway->code) }}">
                @error('code')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Mode</label>
                <select name="mode" class="form-select">
                    <option value="sandbox" {{ old('mode', $gateway->mode) == 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                    <option value="live" {{ old('mode', $gateway->mode) == 'live' ? 'selected' : '' }}>Live</option>
                </select>
                @error('mode')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $gateway->sort_order) }}">
                @error('sort_order')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $gateway->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Credentials JSON</label>
                <textarea name="credentials" rows="6" class="form-control">{{ old('credentials', json_encode($gateway->credentials, JSON_PRETTY_PRINT)) }}</textarea>
            </div>

            <div class="col-md-6">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $gateway->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default" {{ old('is_default', $gateway->is_default) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_default">Default Gateway</label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Gateway</button>
            <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection