@extends('admin.layouts.app')

@section('title', 'Students List')

@section('content')

<section>
    <div class="container">

        <div class="box-btn">
            <h4>Students</h4>
            <div class="header-btn-box">
                
                <a href="{{ route('bills.download', $id) }}" class="donwlaod-btn">
                    Download PDF
                </a>

                <a href="{{ url()->previous() }}" class="fee-btn">Cancel</a>
            </div>
        </div>

        <!-- Loader -->
        <div id="loader" class="loader-box">
            <div class="spinner"></div>
            <p>Loading Invoice...</p>
        </div>

        <!-- Iframe -->
        <iframe 
            src="{{ route('bills.preview', $id) }}" 
            class="invoice-frame"
            id="invoiceFrame"
            onload="hideLoader()">
        </iframe>

    </div>
</section>

@endsection


<script>
    function hideLoader() {
        document.getElementById('loader').style.display = 'none';
        document.getElementById('invoiceFrame').style.display = 'block';
    }
    setTimeout(() => {
    hideLoader();
}, 5000);
</script>
