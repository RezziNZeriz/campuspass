@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('dashboard') }}" class="hover:text-primary-600 transition-colors">Dashboard</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-600 font-medium">{{ $item->category->name }}</span>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-600 font-medium truncate max-w-xs">{{ $item->title }}</span>
    </div>

    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="flex flex-col lg:flex-row">
            {{-- Image --}}
            <div class="lg:w-1/2 bg-gray-50 relative">
                <img src="{{ asset('uploads/' . $item->image) }}" class="w-full h-full object-contain max-h-[550px] p-4" alt="{{ $item->title }}">
                @if($item->isFree())
                <div class="absolute top-6 left-6">
                    <span class="bg-red-500 text-white text-sm font-bold px-5 py-2 rounded-full shadow-lg">GRATIS / HIBAH</span>
                </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="lg:w-1/2 p-8 lg:p-10 flex flex-col">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-primary-50 text-primary-600 text-xs font-bold px-3 py-1.5 rounded-full border border-primary-100">
                        <i class="{{ $item->category->icon ?? 'fas fa-tag' }} mr-1"></i> {{ $item->category->name }}
                    </span>
                    <span class="text-xs text-gray-400">
                        <i class="far fa-clock mr-1"></i> {{ $item->created_at->diffForHumans() }}
                    </span>
                </div>

                <h1 class="text-2xl lg:text-3xl font-black text-gray-900 mb-4 leading-tight">{{ $item->title }}</h1>

                @if($item->isFree())
                <div class="text-3xl font-black text-red-500 mb-6">GRATIS / HIBAH</div>
                @else
                <div class="text-3xl font-black text-gray-800 mb-6">{{ $item->formatted_price }}</div>
                @endif

                {{-- Description --}}
                <div class="border-t border-gray-100 pt-5 mb-6 flex-grow">
                    <h3 class="font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-align-left text-sm text-gray-400"></i> Deskripsi Barang
                    </h3>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line text-sm">{{ $item->description }}</p>
                </div>

                {{-- Seller Info & CTA --}}
                <div class="bg-gradient-to-r from-primary-50 to-emerald-50 p-5 rounded-2xl border border-primary-100">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-primary-500/20">
                                {{ strtoupper(substr($item->user->full_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Penjual</p>
                                <p class="font-bold text-gray-800">{{ $item->user->full_name }}</p>
                                @if($item->user->campus_name)
                                <p class="text-xs text-gray-500"><i class="fas fa-university mr-1"></i> {{ $item->user->campus_name }}</p>
                                @endif
                            </div>
                        </div>
                        <a href="{{ $waLink }}" target="_blank"
                            class="bg-green-500 hover:bg-green-600 text-white px-6 py-3.5 rounded-2xl font-bold transition-all flex items-center gap-2 shadow-lg shadow-green-500/20 hover:shadow-green-500/40 active:scale-95 text-sm">
                            <i class="fab fa-whatsapp text-xl"></i>
                            Hubungi Penjual
                        </a>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-4 text-center flex items-center justify-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    Pastikan bertemu di area kampus yang aman (Kantin/Perpustakaan).
                </p>
            </div>
        </div>
    </div>

    {{-- Related Items --}}
    @if($relatedItems->count() > 0)
    <div class="mt-12">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Barang Serupa</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($relatedItems as $related)
            <a href="{{ route('items.show', $related) }}" class="card-hover group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden block">
                <div class="aspect-square overflow-hidden bg-gray-100">
                    <img src="{{ asset('uploads/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-3">
                    <h3 class="font-bold text-gray-800 text-sm line-clamp-1">{{ $related->title }}</h3>
                    <p class="text-primary-600 font-bold text-sm mt-1">{{ $related->formatted_price }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endsection
