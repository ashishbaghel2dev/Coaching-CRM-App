<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
   


</head>
<body class="font">

@include('shared.toasts')

<div class="content-wrapper" id="layout">
   @include('admin.partials.sidebar')

    <div class="main">
           @include('admin.partials.navbar')
       <div class="p-3">
            @yield('content')
       </div>
    </div>
</div>



{{-- 
  @include('admin.partials.footer') --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el)
    });
});
</script>



<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const layout = document.getElementById('layout');

    if (toggleBtn && layout) {
        toggleBtn.addEventListener('click', () => {
            layout.classList.toggle('full-main');
        });
    }
</script>
<script>
    document.querySelectorAll('.accordion-header').forEach(button => {
        button.addEventListener('click', () => {
            const item = button.parentElement;

            // Close other accordions
            document.querySelectorAll('.accordion-item').forEach(i => {
                if (i !== item) i.classList.remove('active');
            });

            // Toggle current
            item.classList.toggle('active');
        });
    });
</script>


</body>
</html>
