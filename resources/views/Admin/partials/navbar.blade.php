<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <button id="toggleBtn"><i class="fa-solid fa-bars-staggered"></i></button>

        <ul class="navbar-nav ms-auto">
            @include('shared.notification-dropdown')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name ?? 'Admin' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}">Profile</a></li>
                    <li>
                        <form method="get" action="{{ route('logout') }}">
                            @csrf
                            @method('get')
                            <button class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
