@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    {{-- Category Filter --}}
    <div class="flex overflow-x-auto pb-4 mb-6 gap-2 no-scrollbar">
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold whitespace-nowrap transition-all {{ !request('cat') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg shadow-primary-500/30' : 'bg-white text-gray-600 border border-gray-200 hover:border-primary-300 hover:text-primary-600' }}">
            <i class="fas fa-th-large text-xs"></i> Semua
        </a>
        @foreach($categories as $category)
        <a href="{{ route('dashboard', ['cat' => $category->id, 's' => request('s')]) }}"
            class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold whitespace-nowrap transition-all {{ request('cat') == $category->id ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg shadow-primary-500/30' : 'bg-white text-gray-600 border border-gray-200 hover:border-primary-300 hover:text-primary-600' }}">
            <i class="{{ $category->icon }} text-xs"></i> {{ $category->name }}
        </a>
        @endforeach
    </div>

    {{-- Search Result Info --}}
    @if(request('s'))
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">
            Hasil pencarian untuk: <span class="font-bold text-gray-700">"{{ request('s') }}"</span>
            <span class="text-gray-400">({{ $items->total() }} barang)</span>
        </p>
        <a href="{{ route('dashboard') }}" class="text-primary-600 text-sm font-medium hover:underline">
            <i class="fas fa-times mr-1"></i> Reset
        </a>
    </div>
    @endif

    {{-- Items Grid --}}
    @if($items->count() > 0)
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($items as $item)
        <a href="{{ route('items.show', $item) }}" class="card-hover group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden block">
            {{-- Image --}}
            <div class="aspect-square overflow-hidden bg-gray-100 relative">
                <img src="{{ asset('uploads/' . $item->image) }}" alt="{{ $item->title }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                {{-- Price Badge --}}
                <div class="absolute top-3 right-3">
                    @if($item->isFree())
                    <span class="bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg pulse-badge">
                        GRATIS
                    </span>
                    @else
                    <span class="glass text-primary-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg border border-white/50">
                        {{ $item->formatted_price }}
                    </span>
                    @endif
                </div>
            </div>
            {{-- Info --}}
            <div class="p-4">
                <div class="flex items-center gap-1.5 mb-1.5">
                    <i class="{{ $item->category->icon ?? 'fas fa-tag' }} text-primary-500" style="font-size:10px"></i>
                    <span class="text-xs text-primary-600 font-semibold uppercase tracking-wide">{{ $item->category->name }}</span>
                </div>
                <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 group-hover:text-primary-600 transition-colors">{{ $item->title }}</h3>
                <div class="flex items-center gap-1.5 mt-2.5 text-xs text-gray-400">
                    <div class="w-5 h-5 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white" style="font-size:8px">
                        {{ strtoupper(substr($item->user->full_name, 0, 1)) }}
                    </div>
                    <span>{{ $item->user->campus_name ?? $item->user->full_name }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-10">
        {{ $items->appends(request()->query())->links() }}
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-24">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-search text-3xl text-gray-300"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Barang tidak ditemukan</h3>
        <p class="text-gray-500 text-sm mb-6">Coba kata kunci lain atau reset pencarian.</p>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white rounded-2xl font-bold hover:bg-primary-700 transition-colors text-sm">
            <i class="fas fa-refresh"></i> Reset Pencarian
        </a>
    </div>
    @endif
</div>

<style>
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endsection
