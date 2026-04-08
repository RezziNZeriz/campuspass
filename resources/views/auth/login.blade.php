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
                <h2 class="text-xl font-bold text-white">Selamat Datang Kembali</h2>
                <p class="text-primary-100 text-sm mt-1">Masuk untuk mulai berbagi</p>
            </div>

            <div class="p-8">
                @if(session('success'))
                <div class="bg-primary-50 border border-primary-200 text-primary-700 p-4 rounded-2xl mb-6 text-sm flex items-center gap-3">
                    <i class="fas fa-check-circle text-primary-500"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl mb-6 text-sm flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    {{ $errors->first() }}
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Kampus</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="nama@mhs.univ.ac.id"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                            <input type="password" name="password" required
                                placeholder="Masukkan password"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-[0.98] text-sm">
                        <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                    </button>
                </form>

                <p class="text-center text-sm text-gray-500 mt-6">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-primary-600 font-bold hover:underline">Daftar Sekarang</a>
                </p>
                <div class="mt-4 text-center">
                    <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
