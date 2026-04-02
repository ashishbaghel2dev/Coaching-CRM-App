<form method="POST" action="{{ route('login.post') }}">
    @csrf

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div style="color: red;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>
</form>
