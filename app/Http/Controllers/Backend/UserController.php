<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Tambahan fitur filter role jika ada request
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Fitur pencarian nama/email
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->get();

        // Statistik untuk card
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalMember = User::where('role', 'member')->count();
        $totalAll = User::count();

        return view('pages.backend.user.index', compact('users', 'totalAdmin', 'totalPetugas', 'totalMember', 'totalAll'));
    }

    // PINDAH KE HALAMAN TAMBAH
    public function create()
    {
        return view('pages.backend.user.create');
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
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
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

        return redirect()->route('user.index')->with('success', 'User ' . $request->name . ' berhasil ditambahkan!');
    }

    // PINDAH KE HALAMAN EDIT
    public function edit(User $user)
    {
        return view('pages.backend.user.edit', compact('user'));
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

        return redirect()->route('user.index')->with('success', 'Data user ' . $user->name . ' berhasil diperbarui!');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('pages.backend.user.profile', compact('user'));
    }


    public function destroy(User $user)
    {
        if (Auth::id() == $user->id) {
            return back()->with('error', 'Gagal! Anda tidak diperbolehkan menghapus akun sendiri.');
        }

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
