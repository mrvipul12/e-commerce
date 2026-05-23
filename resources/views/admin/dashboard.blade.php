@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="row g-4">

    <div class="col-md-3">
        <div class="dashboard-card bg-primary-custom">
            <div class="card-title">Total Orders</div>
            <div class="card-value">150</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-success-custom">
            <div class="card-title">Total Revenue</div>
            <div class="card-value">₹50K</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-warning-custom">
            <div class="card-title">Customers</div>
            <div class="card-value">80</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-danger-custom">
            <div class="card-title">Products</div>
            <div class="card-value">45</div>
        </div>
    </div>

</div>

<div class="table-card mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h5>Recent Orders</h5>

        <button class="btn btn-primary">
            View All
        </button>
    </div>

    <table class="table table-bordered align-middle">

        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>Vipul</td>
                <td>₹1,500</td>
                <td>
                    <span class="badge bg-success">
                        Paid
                    </span>
                </td>
            </tr>

        </tbody>

    </table>

</div>

@endsection