<x-app-layout>
    <div class="flex min-h-screen bg-gray-50">

        <x-sidebar />

        <div class="flex-1 p-6">

            {{-- Top Bar --}}
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-semibold text-gray-800">Manage Users</h1>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
                    <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="flex gap-4 mb-6">
                <div class="flex-1 bg-white border border-gray-200 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-1">Total users</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\User::count() }}</p>
                    <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">All roles</span>
                </div>
                <div class="flex-1 bg-white border border-gray-200 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-1">Admins</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\User::where('role','admin')->count() }}</p>
                    <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Full access</span>
                </div>
                <div class="flex-1 bg-white border border-gray-200 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-1">Managers</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\User::where('role','manager')->count() }}</p>
                    <span class="text-xs bg-green-50 text-green-600 px-2 py-0.5 rounded-full">Reports</span>
                </div>
                <div class="flex-1 bg-white border border-gray-200 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-1">Users</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\User::where('role','user')->count() }}</p>
                    <span class="text-xs bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full">Basic</span>
                </div>
            </div>

            {{-- Users Table --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-sm font-semibold text-gray-700">All users</h2>
                    <a href="{{ route('admin.users.create') }}" class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700">+ Add User</a>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs text-gray-400 font-medium">Name</th>
                            <th class="text-left px-4 py-3 text-xs text-gray-400 font-medium">Email</th>
                            <th class="text-left px-4 py-3 text-xs text-gray-400 font-medium">Role</th>
                            <th class="text-left px-4 py-3 text-xs text-gray-400 font-medium">Joined</th>
                            <th class="text-left px-4 py-3 text-xs text-gray-400 font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $u)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                        {{ $u->role === 'admin' ? 'bg-indigo-50 text-indigo-600' : ($u->role === 'manager' ? 'bg-blue-50 text-blue-600' : 'bg-green-50 text-green-600') }}">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <span class="text-gray-800">{{ $u->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($u->role) {
                                        'admin'   => 'bg-indigo-50 text-indigo-600',
                                        'manager' => 'bg-blue-50 text-blue-600',
                                        default   => 'bg-green-50 text-green-600',
                                    };
                                @endphp
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $badge }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-400 text-xs">{{ $u->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.users.edit', $u) }}" class="text-xs border border-gray-200 px-3 py-1 rounded-lg text-gray-500 hover:bg-gray-50 mr-1">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs border border-red-200 px-3 py-1 rounded-lg text-red-500 hover:bg-red-50">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>