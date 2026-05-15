@extends('admin.layouts.app')

@section('title', 'Edit Teacher')

@section('content')
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4>Edit Teacher</h4>
            <p class="breadcrum">Dashboard / Teachers / {{ $teacher->name }}</p>
        </div>
        <a href="{{ route('teachers.show', $teacher) }}" class="login-detail-btn">Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('teachers.update', $teacher) }}">
        @csrf
        @method('PUT')
        @include('admin.teachers.form', ['teacher' => $teacher])
    </form>
</div>
@endsection
