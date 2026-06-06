<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Centralized Backend</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .sidebar-active {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.1) 100%);
            border-left: 4px solid #6366f1;
            color: #ffffff;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #090d16;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
    @yield('styles')
</head>
<body class="h-full font-sans flex overflow-hidden bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-slate-950">

    <!-- Sidebar Left -->
    <aside class="hidden md:flex md:flex-col md:w-64 bg-slate-900/80 border-r border-slate-800/80 h-full relative z-20 shrink-0">
        <!-- Brand -->
        <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-800/60">
            <div class="w-8 h-8 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center shadow shadow-indigo-500/20">
                <i class="fa-solid fa-server text-white text-sm"></i>
            </div>
            <div>
                <span class="font-outfit text-base font-bold text-white tracking-wider">API BACKEND</span>
                <p class="text-[9px] text-indigo-400 font-bold uppercase tracking-widest leading-none">Console</p>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 py-6 px-4 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 mb-2">Main Menu</div>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm font-medium {{ Request::routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-chart-pie text-base w-5"></i>
                <span>Dashboard</span>
            </a>

            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 pt-6 mb-2">Manajemen User</div>

            <a href="{{ route('admin.users.create') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm font-medium {{ Request::routeIs('admin.users.create') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-user-plus text-base w-5"></i>
                <span>Tambah User</span>
            </a>

            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 pt-6 mb-2">Dokumentasi API</div>
            
            <a href="{{ route('admin.api-docs') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm font-medium {{ Request::routeIs('admin.api-docs') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-book-open text-base w-5"></i>
                <span>Dokumentasi & Test API</span>
            </a>
        </nav>

        <!-- Current Admin User Badge info -->
        <div class="p-4 border-t border-slate-800/60 bg-slate-950/30 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center text-indigo-300 font-semibold font-outfit uppercase">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-semibold text-white truncate w-28">{{ auth()->user()->name }}</p>
                    <span class="text-[9px] font-bold text-emerald-400 uppercase tracking-widest">Admin</span>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" id="logoutForm">
                @csrf
                <button type="submit" title="Keluar" class="text-slate-500 hover:text-rose-400 transition-colors p-2 rounded-lg hover:bg-slate-800/60">
                    <i class="fa-solid fa-power-off text-sm"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper (Top header + content page) -->
    <div class="flex-1 flex flex-col min-w-0 relative z-10 overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-16 flex items-center justify-between px-6 bg-slate-900/35 border-b border-slate-800/40 relative z-10 shrink-0">
            <!-- Left Header -->
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-400 hover:text-white" id="mobileMenuBtn">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h2 class="font-outfit text-lg font-bold text-white tracking-wide">@yield('page_title', 'Overview')</h2>
            </div>

            <!-- Right Header Info -->
            <div class="flex items-center gap-4">
                <!-- Server Status Indicator -->
                <div class="hidden sm:flex items-center gap-2 py-1.5 px-3 bg-emerald-500/10 border border-emerald-500/20 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest">API Server Live</span>
                </div>
                
                <!-- Quick links -->
                <span class="text-slate-600">|</span>
                
                <span class="text-xs text-slate-400 hidden sm:inline">{{ date('d F Y') }}</span>
            </div>
        </header>

        <!-- Main Scrollable Content Area -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            <!-- Toast notification for operations -->
            @if(session('success'))
                <div id="toastSuccess" class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-sm flex items-center justify-between shadow-lg shadow-emerald-500/5 animate-fade-in duration-300">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="document.getElementById('toastSuccess').remove()" class="text-slate-400 hover:text-white transition-colors">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div id="toastError" class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/25 text-rose-400 text-sm flex items-center justify-between shadow-lg shadow-rose-500/5 animate-fade-in duration-300">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="document.getElementById('toastError').remove()" class="text-slate-400 hover:text-white transition-colors">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            <!-- Actual Blade content -->
            @yield('content')
        </main>
    </div>

    <!-- Mobile Navigation Sidebar Overlay (Hidden by default) -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-30 hidden" id="mobileOverlay"></div>
    <div class="fixed inset-y-0 left-0 w-64 bg-slate-900 border-r border-slate-800/80 z-40 transform -translate-x-full transition-transform duration-300 ease-in-out hidden flex flex-col" id="mobileSidebar">
        <!-- Brand -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800/60">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-server text-white text-sm"></i>
                </div>
                <span class="font-outfit text-base font-bold text-white">API BACKEND</span>
            </div>
            <button class="text-slate-400 hover:text-white" id="closeMobileMenuBtn">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <nav class="flex-1 py-6 px-4 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 mb-2">Main Menu</div>
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm {{ Request::routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-chart-pie text-base w-5"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 pt-4 mb-2">Manajemen User</div>
            <a href="{{ route('admin.users.create') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm {{ Request::routeIs('admin.users.create') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-user-plus text-base w-5"></i>
                <span>Tambah User</span>
            </a>

            <div class="text-[10px] uppercase font-bold text-slate-500 tracking-widest px-3 pt-4 mb-2">Dokumentasi API</div>
            <a href="{{ route('admin.api-docs') }}" 
               class="flex items-center gap-3.5 py-3 px-3.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition duration-150 text-sm {{ Request::routeIs('admin.api-docs') ? 'sidebar-active' : '' }}">
                <i class="fa-solid fa-book-open text-base w-5"></i>
                <span>Dokumentasi & Test API</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800/60 bg-slate-950/30 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center text-indigo-300 text-xs font-semibold uppercase">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-semibold text-white truncate w-24">{{ auth()->user()->name }}</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-slate-500 hover:text-rose-400 transition-colors p-2">
                    <i class="fa-solid fa-power-off text-sm"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Script for mobile drawer -->
    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeMobileMenuBtn = document.getElementById('closeMobileMenuBtn');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mobileSidebar = document.getElementById('mobileSidebar');

        function toggleMobileMenu() {
            mobileSidebar.classList.toggle('hidden');
            mobileOverlay.classList.toggle('hidden');
            setTimeout(() => {
                mobileSidebar.classList.toggle('-translate-x-full');
            }, 10);
        }

        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        closeMobileMenuBtn.addEventListener('click', toggleMobileMenu);
        mobileOverlay.addEventListener('click', toggleMobileMenu);

        // Auto remove toasts after 4 seconds
        setTimeout(() => {
            const tSuccess = document.getElementById('toastSuccess');
            const tError = document.getElementById('toastError');
            if(tSuccess) tSuccess.remove();
            if(tError) tError.remove();
        }, 4000);
    </script>
    @yield('scripts')
</body>
</html>
