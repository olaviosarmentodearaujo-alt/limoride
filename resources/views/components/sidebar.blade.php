<div class="w-52 bg-white border-r border-gray-200 flex flex-col p-4">
    <div class="flex items-center gap-2 mb-6 pb-4 border-b border-gray-200">
        <span class="font-semibold text-gray-800">Super Log in</span>
    </div>
    <nav class="space-y-1">
        <a href="/dashboard" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->is('dashboard') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            Dashboard
        </a>
        @role('admin,manager')
        <a href="/manager/reports" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->is('manager/reports') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            Reports
        </a>
        @endrole
        @role('admin')
        <a href="/admin/users" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->is('admin/users') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            Manage Users
        </a>
        @endrole
        <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->is('profile') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
            My Profile
        </a>
    </nav>
    <div class="mt-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-500 hover:bg-red-50">
                Logout
            </button>
        </form>
    </div>
</div>