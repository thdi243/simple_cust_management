<div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
    <h4 class="text-center">Cust Menu</h4>
    <ul class="nav flex-column mt-4">
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('dashboard.index') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('customers.index') }}">Customer</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('users.index') }}">User</a>
        </li>
    </ul>
</div>
