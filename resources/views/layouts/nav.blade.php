<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand fs-2" href="{{ route('home') }}">Mysic</a>
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            @auth
                @if (Auth::user()->role == 'admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.index') }}" class="nav-link">Admin</a>
                    </li>
                @endif
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Đăng xuất</button>
                    </form>
                </li>
            @endauth
            @guest
                <li class="nav-item">
                    <a href="{{ route('signin') }}" class="btn btn-primary">Đăng nhập</a>
                </li>
            @endguest
        </ul>
    </div>
</nav>
