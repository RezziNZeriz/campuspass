@extends('layouts.guest')
@section('content')
<div class="min-h-screen relative overflow-hidden">
    {{-- Background decorations --}}
    <div class="absolute inset-0 bg-pattern"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-200/30 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-300/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    {{-- Navbar --}}
    <nav class="relative z-10 glass border-b border-gray-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/30">
                    <i class="fas fa-graduation-cap text-white text-sm"></i>
                </div>
                <span class="text-xl font-extrabold text-gray-800">Campus<span class="text-primary-600">Pass</span></span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary-600 font-medium px-4 py-2 rounded-xl hover:bg-primary-50 transition-all text-sm">Masuk</a>
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-6 py-2.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-95 text-sm">Daftar</a>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 pt-16 pb-24">
        <div class="flex flex-col-reverse lg:flex-row items-center gap-12">
            {{-- Left --}}
            <div class="lg:w-1/2 text-center lg:text-left animate-fade-in">
                <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-semibold mb-6 border border-primary-100">
                    <i class="fas fa-sparkles"></i>
                    Platform Eksklusif Mahasiswa
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 leading-tight mb-6">
                    Jual, Beli & Berbagi
                    <span class="block gradient-text">Sesama Mahasiswa</span>
                </h1>
                <p class="text-lg text-gray-500 mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Platform khusus mahasiswa untuk jual beli buku bekas, alat praktikum, hingga barang asrama. 
                    <strong class="text-gray-700">Aman, terverifikasi email kampus, dan hemat biaya.</strong>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="group px-8 py-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white font-bold rounded-2xl shadow-xl shadow-primary-500/30 hover:shadow-primary-500/50 transition-all active:scale-95 text-center">
                        Mulai Sekarang
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white text-primary-600 border-2 border-primary-200 font-bold rounded-2xl hover:bg-primary-50 transition-all text-center">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 mt-12 justify-center lg:justify-start">
                    <div>
                        <p class="text-2xl font-black text-gray-800">100%</p>
                        <p class="text-sm text-gray-500">Aman</p>
                    </div>
                    <div class="w-px bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-black text-gray-800">Email</p>
                        <p class="text-sm text-gray-500">Terverifikasi</p>
                    </div>
                    <div class="w-px bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-black text-gray-800">Gratis</p>
                        <p class="text-sm text-gray-500">Tanpa Biaya</p>
                    </div>
                </div>
            </div>

            {{-- Right (Illustration) --}}
            <div class="lg:w-1/2 flex justify-center animate-float">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-primary-200 to-primary-400 rounded-3xl blur-2xl opacity-30"></div>
                    <div class="relative bg-white p-8 rounded-3xl shadow-2xl border border-gray-100">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-primary-50 p-6 rounded-2xl text-center">
                                <i class="fas fa-book text-3xl text-primary-500 mb-2"></i>
                                <p class="text-xs font-medium text-gray-600">Buku & Modul</p>
                            </div>
                            <div class="bg-amber-50 p-6 rounded-2xl text-center">
                                <i class="fas fa-flask text-3xl text-amber-500 mb-2"></i>
                                <p class="text-xs font-medium text-gray-600">Alat Lab</p>
                            </div>
                            <div class="bg-blue-50 p-6 rounded-2xl text-center">
                                <i class="fas fa-laptop text-3xl text-blue-500 mb-2"></i>
                                <p class="text-xs font-medium text-gray-600">Elektronik</p>
                            </div>
                            <div class="bg-purple-50 p-6 rounded-2xl text-center">
                                <i class="fas fa-couch text-3xl text-purple-500 mb-2"></i>
                                <p class="text-xs font-medium text-gray-600">Perabot</p>
                            </div>
                        </div>
                        <div class="mt-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white p-4 rounded-2xl text-center">
                            <p class="font-bold text-sm"><i class="fas fa-shield-alt mr-1"></i> Terverifikasi Email Kampus</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Features Section --}}
    <section id="features" class="relative z-10 bg-white py-20 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black text-gray-900 mb-4">Kenapa CampusPass?</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Platform yang dirancang khusus untuk memenuhi kebutuhan mahasiswa.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-primary-200 hover:bg-primary-50/30 transition-all">
                    <div class="w-14 h-14 bg-primary-100 text-primary-600 rounded-2xl flex items-center justify-center text-xl mb-5 group-hover:bg-primary-500 group-hover:text-white transition-all">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Aman & Terverifikasi</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Registrasi hanya dengan email kampus (.ac.id) untuk menjamin keamanan identitas pengguna.</p>
                </div>
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-primary-200 hover:bg-primary-50/30 transition-all">
                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-xl mb-5 group-hover:bg-amber-500 group-hover:text-white transition-all">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Jual & Hibah</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Jual barang bekas atau hibahkan secara gratis. Dukung budaya berbagi antar mahasiswa.</p>
                </div>
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-primary-200 hover:bg-primary-50/30 transition-all">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl mb-5 group-hover:bg-blue-500 group-hover:text-white transition-all">
                        <i class="fab fa-whatsapp text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Kontak Langsung</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Hubungi penjual langsung via WhatsApp. Tidak ada perantara, tidak ada biaya tambahan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="relative z-10 py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl p-12 shadow-2xl shadow-primary-500/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
                <h2 class="text-3xl font-black text-white mb-4 relative z-10">Siap Mulai Berbagi?</h2>
                <p class="text-primary-100 mb-8 relative z-10">Daftar sekarang dan bergabung dengan komunitas mahasiswa yang saling membantu.</p>
                <a href="{{ route('register') }}" class="relative z-10 inline-flex items-center gap-2 px-8 py-4 bg-white text-primary-700 font-bold rounded-2xl hover:shadow-xl transition-all active:scale-95">
                    <i class="fas fa-user-plus"></i>
                    Buat Akun Gratis
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="relative z-10 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-xs"></i>
                    </div>
                    <span class="font-bold text-gray-700">CampusPass</span>
                </div>
                <p class="text-sm text-gray-400">&copy; {{ date('Y') }} CampusPass. Kelompok 3 RPL - Universitas Negeri Medan.</p>
            </div>
        </div>
    </footer>
</div>
@endsection
