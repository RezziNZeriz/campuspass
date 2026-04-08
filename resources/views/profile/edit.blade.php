@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-6">
            <h2 class="text-xl font-bold text-white">Edit Profil</h2>
            <p class="text-primary-100 text-sm mt-1">Perbarui informasi akun kamu</p>
        </div>

        <div class="p-8">
            @if(session('success'))
            <div class="bg-primary-50 border border-primary-200 text-primary-700 p-4 rounded-2xl mb-6 text-sm flex items-center gap-3">
                <i class="fas fa-check-circle text-primary-500"></i>
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Profile Avatar --}}
            <div class="flex items-center gap-4 mb-8 p-5 bg-gray-50 rounded-2xl border border-gray-100">
                <div class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-primary-500/20">
                    {{ strtoupper(substr($user->full_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">{{ $user->full_name }}</h3>
                    <p class="text-sm text-gray-500"><i class="fas fa-envelope mr-1"></i> {{ $user->email }}</p>
                    <p class="text-xs text-gray-400 mt-1"><i class="fas fa-lock mr-1"></i> Email tidak dapat diubah</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp</label>
                    <div class="relative">
                        <i class="fab fa-whatsapp absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kampus <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="relative">
                        <i class="fas fa-university absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                        <input type="text" name="campus_name" value="{{ old('campus_name', $user->campus_name) }}"
                            placeholder="Contoh: Universitas Negeri Medan"
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-[0.98] text-sm">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
