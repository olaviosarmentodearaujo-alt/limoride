<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboard', [
            'role'  => 'admin',
            'stats' => ['total_users' => User::count()],
        ]);
    }
    public function manager()
    {
        return view('dashboard', [
            'role'  => 'manager',
            'stats' => [],
        ]);
    }
    public function user()
    {
        return view('dashboard', [
            'role'  => 'user',
            'stats' => [],
        ]);
    }
    public function manageUsers()
    {
        return view('admin.users', ['users' => User::paginate(20)]);
    }
    public function createUser()
    {
        return view('admin.users-create');
    }
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,manager,user',
        ]);
        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => $request->role,
            'email_verified_at' => now(),
        ]);
        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }
    public function editUser(User $user)
    {
        return view('admin.users-edit', ['user' => $user]);
    }
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role'  => 'required|in:admin,manager,user',
        ]);
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }
        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }
    public function reports()
    {
        return view('manager.reports');
    }
}