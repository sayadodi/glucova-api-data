<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HealthPrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    /**
     * Tampilan Beranda Dashboard Admin beserta CRUD User
     */
    public function index(Request $request)
    {
        // 1. Menghitung Statistik Ringkas
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_predictions' => HealthPrediction::count(),
            'avg_probability' => round(HealthPrediction::avg('probability_percent') ?? 0, 1),
        ];

        // 2. Query Daftar User dengan Fitur Pencarian & Pagination
        $search = $request->input('search');
        $query = User::withCount('healthPredictions');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        // Ambil user terbaru dengan pagination (10 data per halaman)
        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.dashboard', compact('stats', 'users', 'search'));
    }

    /**
     * Tampilan Halaman Dokumentasi & Test API Interaktif
     */
    public function apiDocs()
    {
        return view('admin.api-docs');
    }

    /**
     * Form untuk menambah user baru secara manual.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan data user baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Form untuk mengubah data user yang terpilih.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data user di database.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Hanya ubah password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Menghapus user dari database.
     */
    public function destroy(User $user)
    {
        // Pengaman: Jangan biarkan admin menghapus akunnya sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.dashboard')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus!');
    }
}
