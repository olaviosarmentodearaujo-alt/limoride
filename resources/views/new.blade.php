blade@role('admin')
    <button>Delete User</button>
@endrole

@role('admin,manager')
    <a href="/reports">View Reports</a>
@endrole