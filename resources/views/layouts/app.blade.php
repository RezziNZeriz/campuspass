<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CampusPass - Platform khusus mahasiswa untuk jual beli dan berbagi barang bekas. Aman, terverifikasi email kampus.">
    <title>{{ $title ?? 'CampusPass' }} - Student Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#ecfdf5', 100: '#d1fae5', 200: '#a7f3d0', 300: '#6ee7b7',
                            400: '#34d399', 500: '#10b981', 600: '#059669', 700: '#047857',
                            800: '#065f46', 900: '#064e3b',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .glass { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .gradient-text { background: linear-gradient(135deg, #059669, #10b981, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .bg-pattern { background-image: radial-gradient(circle at 1px 1px, rgba(5, 150, 105, 0.08) 1px, transparent 0); background-size: 40px 40px; }
        .toast { animation: slideIn 0.5s ease-out, fadeOut 0.5s ease-in 3s forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        .pulse-badge { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    {{-- Toast Notification --}}
    @if(session('success'))
    <div class="toast fixed top-6 right-6 z-[100] bg-primary-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 max-w-sm" onclick="this.remove()">
        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-check text-lg"></i>
        </div>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
    @endif

    {{-- Navbar --}}
    <nav class="glass sticky top-0 z-50 border-b border-gray-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/30 group-hover:shadow-primary-500/50 transition-all">
                        <i class="fas fa-graduation-cap text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-extrabold text-gray-800">Campus<span class="text-primary-600">Pass</span></span>
                </a>

                {{-- Search Bar --}}
                <form action="{{ route('dashboard') }}" method="GET" class="hidden md:block flex-1 max-w-lg mx-8">
                    <div class="relative">
                        <input type="text" name="s" placeholder="Cari buku, jas lab, atau alat kuliah..."
                            value="{{ request('s') }}"
                            class="w-full bg-gray-100/80 border-none rounded-2xl py-2.5 pl-12 pr-4 focus:ring-2 focus:ring-primary-500 focus:bg-white outline-none text-sm transition-all placeholder:text-gray-400">
                        <i class="fas fa-search absolute left-4 top-3 text-gray-400"></i>
                    </div>
                </form>

                {{-- Right Nav --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('my-items') }}" class="hidden sm:flex items-center gap-2 text-gray-500 hover:text-primary-600 transition-colors px-3 py-2 rounded-xl hover:bg-primary-50 text-sm font-medium">
                        <i class="fas fa-box-open"></i>
                        <span>Barang Saya</span>
                    </a>
                    <a href="{{ route('items.create') }}" class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-5 py-2.5 rounded-2xl text-sm font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-95 flex items-center gap-2">
                        <i class="fas fa-plus text-xs"></i>
                        <span class="hidden sm:inline">Jual</span>
                    </a>

                    {{-- Profile Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button onclick="this.parentElement.querySelector('.dropdown-menu').classList.toggle('hidden')" class="flex items-center gap-2 text-gray-600 hover:text-primary-600 transition-colors px-3 py-2 rounded-xl hover:bg-gray-100">
                            <div class="w-8 h-8 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->full_name, 0, 1)) }}
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-home w-4 text-center text-gray-400"></i> Dashboard
                            </a>
                            <a href="{{ route('my-items') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors sm:hidden">
                                <i class="fas fa-box-open w-4 text-center text-gray-400"></i> Barang Saya
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-user-edit w-4 text-center text-gray-400"></i> Edit Profil
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 w-full transition-colors">
                                    <i class="fas fa-sign-out-alt w-4 text-center"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Mobile Search --}}
    <div class="md:hidden px-4 pt-3">
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="relative">
                <input type="text" name="s" placeholder="Cari barang..."
                    value="{{ request('s') }}"
                    class="w-full bg-white border border-gray-200 rounded-2xl py-2.5 pl-10 pr-4 focus:ring-2 focus:ring-primary-500 outline-none text-sm">
                <i class="fas fa-search absolute left-4 top-3 text-gray-400 text-sm"></i>
            </div>
        </form>
    </div>

    {{-- Main Content --}}
    <main class="animate-fade-in">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-100 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-xs"></i>
                    </div>
                    <span class="font-bold text-gray-700">CampusPass</span>
                </div>
                <p class="text-sm text-gray-400">&copy; {{ date('Y') }} CampusPass. Platform Jual Beli Mahasiswa.</p>
            </div>
        </div>
    </footer>

    <script>
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                if (!menu.parentElement.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });
        });

        // Auto-hide toast after 3.5s
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(el => el.remove());
        }, 3500);
    </script>

    @stack('scripts')
</body>
</html>
