@extends('admin.layouts.app')

@section('title', 'Add Payment Gateway')
@section('page-title', 'Add Payment Gateway')

@section('content')
<div class="table-card">
    <form action="{{ route('admin.payment-gateways.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Gateway Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Razorpay">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Gateway Image</label>

                <input type="file"
                    name="image"
                    class="form-control">

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Gateway Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="razorpay">
                <small class="text-muted">Use unique code like razorpay, stripe, paypal</small>
                @error('code')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Mode</label>
                <select name="mode" class="form-select">
                    <option value="sandbox" {{ old('mode') == 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                    <option value="live" {{ old('mode') == 'live' ? 'selected' : '' }}>Live</option>
                </select>
                @error('mode')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                @error('sort_order')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Gateway description">{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Credentials JSON</label>
                <textarea name="credentials" rows="6" class="form-control" placeholder='{"key_id":"xxx","key_secret":"xxx"}'>{{ old('credentials') }}</textarea>
                <small class="text-muted">
                    Example:
                    <br>
                    Razorpay: {"key_id":"xxx","key_secret":"xxx"}
                    <br>
                    Stripe: {"publishable_key":"xxx","secret_key":"xxx"}
                    <br>
                    PayPal: {"client_id":"xxx","client_secret":"xxx"}
                </small>
            </div>

            <div class="col-md-6">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default" {{ old('is_default') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_default">
                        Default Gateway
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Gateway</button>
            <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection