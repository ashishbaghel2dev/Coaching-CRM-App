@extends('admin.layouts.app')

@section('title', 'Create Teacher')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Add Teacher</h4>
            <p class="breadcrum">Dashboard / Teachers / Add</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="login-detail-btn">Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('teachers.store') }}">
        @csrf
        @include('admin.teachers.form', ['teacher' => null])
    </form>
</div>
@endsection
