@extends('Frontend.layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Wallet Balance</h5>
                <h3>₹{{ auth()->user()->wallet_balance ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
