<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->role)   $query->where('role', $request->role);
        if ($request->search) $query->where('name','like','%'.$request->search.'%')
            ->orWhere('email','like','%'.$request->search.'%');
        $users = $query->latest()->paginate(15)->withQueryString();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'role'     => 'required|in:admin,kasir,pelanggan,dapur',
            'password' => 'required|min:6|confirmed',
        ]);
        User::create([
            'name' => $request->name, 'email' => $request->email,
            'role' => $request->role, 'password' => Hash::make($request->password),
        ]);
        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,'.$id,
            'role'     => 'required|in:admin,kasir,pelanggan,dapur',
            'password' => 'nullable|min:6|confirmed',
        ]);
        $data = ['name' => $request->name, 'email' => $request->email, 'role' => $request->role];
        if ($request->filled('password')) $data['password'] = Hash::make($request->password);
        $user->update($data);
        return back()->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User dihapus.');
    }
}