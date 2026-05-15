@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<section class="dashboard-main">
    <h3>Dashboard</h3>

<div class="container">
    <div class="row mt-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Users</h6>
                <h4>1,245</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Payouts</h6>
                <h4>₹85,000</h4>
            </div>
        </div>
    </div>
</div>
</div>
</section>
@endsection
