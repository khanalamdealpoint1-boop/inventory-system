<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Users ki list dikhayein
    public function index()
    {
        // ✅ Auth Facade Use Karein
        $currentUser = Auth::user();
        
        if (!$currentUser) {
            return redirect()->route('login');
        }

        // ✅ Admin Check
        if (!$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Unauthorized - Admin Access Required');
        }

        $users = User::with('role')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // Naya User add karein
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    // User save karein
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    // User edit karein
    public function edit($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Unauthorized - Admin Access Required');
        }

        $userToEdit = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('userToEdit', 'roles'));
    }

    // User update karein
    public function update(Request $request, $id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Unauthorized - Admin Access Required');
        }

        $userToEdit = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $userToEdit->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ]);

        if ($request->has('password') && $request->password !== '') {
            $userToEdit->password = Hash::make($request->password);
            $userToEdit->save();
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    // User delete karein
    public function destroy($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Unauthorized - Admin Access Required');
        }

        $userToDelete = User::findOrFail($id);
        $userToDelete->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }
}