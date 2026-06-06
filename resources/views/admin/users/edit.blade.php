@extends('admin.layouts.app')

@section('title', 'Ubah Profil User')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in duration-300">
    
    <!-- Link kembali -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center gap-2 text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition duration-150 py-1.5 px-3.5 rounded-lg bg-indigo-500/5 hover:bg-indigo-500/10 border border-indigo-500/10 hover:border-indigo-500/20">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
        <h3 class="font-outfit text-sm font-bold text-slate-400 uppercase tracking-widest">Portal Ubah User</h3>
    </div>

    <!-- Card Form Glassmorphic -->
    <div class="glass-panel rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="border-b border-slate-800/80 pb-4 mb-6 flex justify-between items-center">
            <div>
                <h3 class="font-outfit text-lg font-bold text-white"><i class="fa-regular fa-pen-to-square text-indigo-400 mr-2"></i> Ubah Profil Pengguna</h3>
                <p class="text-xs text-slate-400">Modifikasi informasi data profil user: <span class="text-indigo-300 font-semibold">{{ $user->name }}</span></p>
            </div>
            <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider bg-slate-950 px-2.5 py-1.5 border border-slate-800 rounded-lg">ID: #{{ $user->id }}</span>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Name Field -->
                <div class="space-y-2">
                    <label for="name" class="block text-slate-300 text-xs font-semibold uppercase tracking-wider">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full bg-slate-950/80 border border-slate-800 rounded-xl py-3 px-4 text-white text-xs placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 @error('name') border-rose-500 @enderror"
                           placeholder="Budi Santoso">
                    @error('name')
                        <p class="text-rose-400 text-[10px] mt-1 font-medium"><i class="fa-solid fa-circle-info"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="space-y-2">
                    <label for="email" class="block text-slate-300 text-xs font-semibold uppercase tracking-wider">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="w-full bg-slate-950/80 border border-slate-800 rounded-xl py-3 px-4 text-white text-xs placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 @error('email') border-rose-500 @enderror"
                           placeholder="budi@email.com">
                    @error('email')
                        <p class="text-rose-400 text-[10px] mt-1 font-medium"><i class="fa-solid fa-circle-info"></i> {{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Role Selection -->
                <div class="space-y-2">
                    <label for="role" class="block text-slate-300 text-xs font-semibold uppercase tracking-wider">Hak Akses (Role)</label>
                    <select name="role" id="role" required
                            class="w-full bg-slate-950/80 border border-slate-800 rounded-xl py-3 px-4 text-white text-xs focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 @error('role') border-rose-500 @enderror">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User Biasa (API Access)</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator (Dashboard & CRUD)</option>
                    </select>
                    @error('role')
                        <p class="text-rose-400 text-[10px] mt-1 font-medium"><i class="fa-solid fa-circle-info"></i> {{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Password Warning Panel -->
            <div class="bg-indigo-500/5 border border-indigo-500/10 rounded-2xl p-4 text-xs text-indigo-300 space-y-1">
                <p class="font-bold flex items-center gap-1.5"><i class="fa-solid fa-shield-halved"></i> Pengamanan Kata Sandi</p>
                <p class="text-slate-400 leading-normal">Biarkan kolom sandi di bawah ini <strong>kosong</strong> jika Anda tidak berniat untuk memperbarui password user saat ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Password Field -->
                <div class="space-y-2">
                    <label for="password" class="block text-slate-300 text-xs font-semibold uppercase tracking-wider">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" id="password"
                           class="w-full bg-slate-950/80 border border-slate-800 rounded-xl py-3 px-4 text-white text-xs placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 @error('password') border-rose-500 @enderror"
                           placeholder="Kosongkan jika tak diubah">
                    @error('password')
                        <p class="text-rose-400 text-[10px] mt-1 font-medium"><i class="fa-solid fa-circle-info"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation Field -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-slate-300 text-xs font-semibold uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full bg-slate-950/80 border border-slate-800 rounded-xl py-3 px-4 text-white text-xs placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200"
                           placeholder="Ulangi password di atas">
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800/40">
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-slate-800 hover:bg-slate-700/80 text-slate-300 hover:text-white font-semibold py-3 px-6 rounded-xl text-xs transition duration-150">
                    Batal
                </a>
                
                <button type="submit" 
                        class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-xl text-xs shadow-lg shadow-indigo-500/10 hover:shadow-indigo-500/25 transition duration-150 flex items-center gap-2">
                    <i class="fa-regular fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
