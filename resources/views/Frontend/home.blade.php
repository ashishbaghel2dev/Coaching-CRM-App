@extends('Frontend.layouts.app')

@section('title', 'Youth Group')

@section('content')
    @include('Frontend.components.hero')
    @include('Frontend.components.services')
    @include('Frontend.components.cta')
@endsection
