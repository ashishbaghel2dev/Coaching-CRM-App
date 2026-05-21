<header class="yg-header">
    <div class="yg-container yg-nav">
        <a href="{{ url('/') }}" class="yg-brand" aria-label="Youth Group home">
            <img src="{{ asset('logo.png') }}" alt="Youth Group">
            <span>Youth Group</span>
        </a>

        <nav class="yg-menu" aria-label="Primary navigation">
            <a href="{{ url('/') }}" class="active">Home</a>
            <a href="#programs">Programs</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
        </nav>

        <a href="{{ route('login') }}" class="yg-login">Login</a>
    </div>
</header>
