@extends('layouts.guest')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-primary-50 flex items-center justify-center p-4 bg-pattern">
    <div class="w-full max-w-md animate-fade-in">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/30">
                    <i class="fas fa-graduation-cap text-white"></i>
                </div>
                <span class="text-2xl font-extrabold text-gray-800">Campus<span class="text-primary-600">Pass</span></span>
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-6">
                <h2 class="text-xl font-bold text-white">Buat Akun Baru</h2>
                <p class="text-primary-100 text-sm mt-1">Daftar menggunakan email kampus kamu</p>
            </div>

            <div class="p-8">
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl mb-6 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                placeholder="Masukkan nama lengkap"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Kampus (.ac.id)</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="nama@mhs.univ.ac.id"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                        <p class="text-xs text-gray-400 mt-1.5 ml-1"><i class="fas fa-info-circle mr-1"></i> Wajib menggunakan email berakhiran .ac.id</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp</label>
                        <div class="flex">
                            <span class="inline-flex items-center px-4 rounded-l-2xl border border-r-0 border-gray-200 bg-gray-100 text-gray-500 text-sm font-medium">
                                +62
                            </span>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                placeholder="812xxxxxxxx"
                                class="flex-1 min-w-0 block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-r-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="password" name="password" required
                                placeholder="Minimal 6 karakter"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="password" name="password_confirmation" required
                                placeholder="Ulangi password"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-[0.98] text-sm mt-2">
                        <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                    </button>
                </form>

                <p class="text-center text-sm text-gray-500 mt-6">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary-600 font-bold hover:underline">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
