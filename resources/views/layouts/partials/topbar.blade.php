<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom px-3">
    <div class="container-fluid d-flex justify-content-between">
        <a class="navbar-brand" href="#">Cust Management</a>

        @auth
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted">Hi, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('auth.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
