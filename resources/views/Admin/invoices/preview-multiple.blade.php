@extends('admin.layouts.app')

@section('title', 'Download Bills')

@section('content')



<div class="card">

    <div class="title">
        Generated Bills
    </div>

    <form action="{{ route('invoices.download-multiple') }}" method="POST">
    @csrf

    <table>
        <tr>
            <th>Invoice File</th>
            <th>Preview</th>
        </tr>

        @foreach($files as $file)
        <tr>
            <td>{{ $file }}</td>
            <td>
                <a href="{{ asset('storage/bills/'.$file) }}" target="_blank" class="fee-btn">
                    Preview
                </a>
            </td>
        </tr>

        <input type="hidden" name="files[]" value="{{ $file }}">
        @endforeach
    </table>

    <button type="submit" class="login-detail-btn">
        Download All Bills (ZIP)
    </button>

    </form>

</div>

@endsection
