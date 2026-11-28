@php $role = auth()->user()->role; @endphp

<nav>
    {{-- Common for all roles --}}
    <!-- <a href="/dashboard">Home</a>
    <a href="/profile">My Profile</a>

    {{-- Manager + Admin --}}
    @if(in_array($role, ['admin', 'manager']))
        <a href="/manager/dashboard">Manager Panel</a>
        <a href="/manager/reports">Reports</a>
    @endif

    {{-- Admin only --}}
    @if($role === 'admin')
        <a href="/admin/dashboard">Admin Panel</a>
        <a href="/admin/users">Manage Users</a> -->
    @endif
</nav>