@extends('Admin.layouts.app')

@section('title', 'Students List')

@section('content')

<div style="padding:10px; background:#f1f1f1; text-align:right;">
    <a href="{{ route('bill.download', $id) }}" 
       style="padding:8px 15px; background:green; color:white; text-decoration:none;">
       Download PDF
    </a>
        <a href="{{ url()->previous() }}" class="btn cancel">Cancel</a>
</div>

<iframe src="{{ route('bill.preview', $id) }}" 
        style="width:100%; height:90vh; border:none;">
</iframe>

@endsection

