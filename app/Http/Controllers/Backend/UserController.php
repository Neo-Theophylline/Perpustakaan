<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // Tambahkan ini

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalMember = User::where('role', 'member')->count();
        $totalAll = User::count();

        return view('pages.user.index', compact('users', 'totalAdmin', 'totalPetugas', 'totalMember', 'totalAll'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,petugas,member',
            'phone'    => 'nullable|string|max:15',
            'address'  => 'nullable|string',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Maks 2MB
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'phone'    => $request->phone,
            'address'  => $request->address,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('users', 'public');
        }

        User::create($data);

        // Alert sukses untuk create
        return redirect()->route('user.index')->with('success', 'User ' . $request->name . ' berhasil ditambahkan ke sistem!');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role'    => 'required|in:admin,petugas,member',
            'phone'   => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'    => $request->name,
            'email'   => $request->email,
            'role'    => $request->role,
            'phone'   => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('users', 'public');
        }

        $user->update($data);

        // Alert sukses untuk update
        return redirect()->route('user.index')->with('success', 'Data user ' . $user->name . ' berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if (Auth::id() == $user->id) {
            // Alert error jika hapus diri sendiri
            return back()->with('error', 'Gagal! Anda tidak diperbolehkan menghapus akun yang sedang digunakan.');
        }

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        // Alert sukses untuk delete
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus dari database.');
    }

}
