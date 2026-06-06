@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard & Manajemen User')

@section('content')
<div class="space-y-8 animate-fade-in duration-500">
    
    <!-- 1. STATS METRIC WIDGETS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total User -->
        <div class="glass-panel rounded-2xl p-5 flex items-center justify-between shadow-lg hover:border-slate-700/50 hover:shadow-indigo-500/5 transition duration-300">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total User</span>
                <h3 class="font-outfit text-3xl font-extrabold text-white">{{ number_format($stats['total_users']) }}</h3>
                <p class="text-[10px] text-slate-500">Terdaftar di server</p>
            </div>
            <div class="w-12 h-12 bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Card 2: Total Admin -->
        <div class="glass-panel rounded-2xl p-5 flex items-center justify-between shadow-lg hover:border-slate-700/50 hover:shadow-purple-500/5 transition duration-300">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Administrator</span>
                <h3 class="font-outfit text-3xl font-extrabold text-white">{{ number_format($stats['total_admins']) }}</h3>
                <p class="text-[10px] text-slate-500">Pengelola sistem</p>
            </div>
            <div class="w-12 h-12 bg-purple-500/10 border border-purple-500/20 text-purple-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-shield"></i>
            </div>
        </div>

        <!-- Card 3: Total Prediksi -->
        <div class="glass-panel rounded-2xl p-5 flex items-center justify-between shadow-lg hover:border-slate-700/50 hover:shadow-blue-500/5 transition duration-300">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Prediksi</span>
                <h3 class="font-outfit text-3xl font-extrabold text-white">{{ number_format($stats['total_predictions']) }}</h3>
                <p class="text-[10px] text-slate-500">Hasil prediksi tersimpan</p>
            </div>
            <div class="w-12 h-12 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>
        </div>

        <!-- Card 4: Rata-rata Probabilitas -->
        <div class="glass-panel rounded-2xl p-5 flex items-center justify-between shadow-lg hover:border-slate-700/50 hover:shadow-rose-500/5 transition duration-300">
            <div class="space-y-1">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Avg Probability</span>
                <h3 class="font-outfit text-3xl font-extrabold text-white">{{ $stats['avg_probability'] }}%</h3>
                <p class="text-[10px] text-slate-500">Rerata tingkat risiko diabetes</p>
            </div>
            <div class="w-12 h-12 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
    </div>

    <!-- 2. DATA TABLE & CONTROL BAR -->
    <div class="glass-panel rounded-3xl p-6 shadow-xl relative overflow-hidden">
        
        <!-- HEADER CONTROL BAR -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h3 class="font-outfit text-lg font-bold text-white">Daftar Pengguna Sistem</h3>
                <p class="text-xs text-slate-400">Total data user saat ini terdaftar di database terpusat</p>
            </div>
            
            <!-- Controls (Search + Add User) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Search bar -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="relative">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari user (nama/email)..."
                           class="w-full sm:w-64 bg-slate-900 border border-slate-700/60 rounded-xl py-2 px-4 pl-10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-150">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                </form>

                <!-- Add User Button -->
                <a href="{{ route('admin.users.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-xl text-xs shadow-lg shadow-indigo-600/15 hover:shadow-indigo-600/30 transition duration-150 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Tambah User</span>
                </a>
            </div>
        </div>

        <!-- TABLE WORKER -->
        <div class="overflow-x-auto w-full border border-slate-800/60 rounded-2xl bg-slate-900/20">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800/80 bg-slate-900/55 text-slate-300 font-semibold select-none">
                        <th class="py-4 px-5">ID</th>
                        <th class="py-4 px-5">Profil User</th>
                        <th class="py-4 px-5">Role</th>
                        <th class="py-4 px-5 text-center">Prediksi Dibuat</th>
                        <th class="py-4 px-5">Terdaftar Pada</th>
                        <th class="py-4 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/40 text-slate-300 font-medium">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-800/30 transition duration-150">
                            <!-- ID Column -->
                            <td class="py-4 px-5 text-slate-500 font-mono">#{{ $user->id }}</td>
                            
                            <!-- Profile (Name & Email) -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-slate-400 font-outfit select-none uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="text-white font-semibold">{{ $user->name }}</h4>
                                        <p class="text-[10px] text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Role Badge -->
                            <td class="py-4 px-5">
                                @if($user->isAdmin())
                                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full bg-purple-500/10 border border-purple-500/25 text-purple-400 text-[10px] font-bold uppercase tracking-wider">
                                        <span class="w-1 h-1 rounded-full bg-purple-400"></span>
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full bg-indigo-500/10 border border-indigo-500/25 text-indigo-400 text-[10px] font-bold uppercase tracking-wider">
                                        <span class="w-1 h-1 rounded-full bg-indigo-400"></span>
                                        User API
                                    </span>
                                @endif
                            </td>

                            <!-- Health Predictions Count -->
                            <td class="py-4 px-5 text-center font-semibold">
                                <span class="py-1 px-2.5 bg-slate-800 text-slate-300 rounded-lg border border-slate-700/50">
                                    {{ $user->health_predictions_count }}
                                </span>
                            </td>

                            <!-- Registration Date -->
                            <td class="py-4 px-5 text-slate-400">{{ $user->created_at->format('d M Y, H:i') }}</td>

                            <!-- Action Buttons CRUD -->
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                                       title="Ubah Profil User"
                                       class="w-8 h-8 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 hover:bg-indigo-500 hover:text-white flex items-center justify-center transition-colors">
                                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $user->name }} beserta seluruh riwayat prediksinya? Tindakan ini tidak bisa dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus User"
                                                    class="w-8 h-8 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-colors">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <!-- Disabled button for self-delete protection -->
                                        <button disabled title="Anda tidak bisa menghapus diri sendiri"
                                                class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-800 text-slate-600 cursor-not-allowed flex items-center justify-center">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-5 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <i class="fa-solid fa-users-slash text-3xl text-slate-600"></i>
                                    <span>Tidak ada pengguna terdaftar yang ditemukan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 3. PAGINATION RENDERER -->
        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-t border-slate-800/40 pt-6">
            <span class="text-xs text-slate-400">
                Menampilkan data {{ $users->firstItem() ?? 0 }} sampai {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} user terdaftar.
            </span>
            
            <div class="pagination-custom text-xs">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
