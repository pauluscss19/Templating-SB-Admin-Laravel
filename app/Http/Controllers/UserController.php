<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Method untuk Dashboard
    public function dashboard()
    {
        // Jumlah user aktif
        $activeUsers = User::where('status', 'active')->count();
        
        // Jumlah admin
        $totalAdmins = User::where('role', 'admin')->count();
        
        // 5 user terbaru
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        
        // Total semua user
        $totalUsers = User::count();

        return view('dashboard', compact('totalUsers', 'activeUsers', 'totalAdmins', 'recentUsers'));
    }

    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|min:3',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
            'role'      => 'required|in:user,admin',
            'nomor_hp'  => 'nullable|numeric',
            'alamat'    => 'nullable',
            'status'    => 'required|in:active,suspended'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'nomor_hp'  => $request->nomor_hp,
            'alamat'    => $request->alamat,
            'status'    => $request->status
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|min:3',
            'email'     => 'required|email|unique:users,email,'.$user->id,
            'role'      => 'required|in:user,admin',
            'nomor_hp'  => 'nullable|numeric',
            'alamat'    => 'nullable',
            'status'    => 'required|in:active,suspended'
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'nomor_hp'  => $request->nomor_hp,
            'alamat'    => $request->alamat,
            'status'    => $request->status
        ];

        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }
}
