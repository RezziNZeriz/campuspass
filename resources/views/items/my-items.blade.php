@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Barang Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola semua barang yang telah kamu posting</p>
        </div>
        <a href="{{ route('items.create') }}" class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-95 text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Posting Barang Baru
        </a>
    </div>

    @if($items->count() > 0)
    {{-- Desktop Table --}}
    <div class="hidden sm:block bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($items as $item)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <img class="h-14 w-14 rounded-xl object-cover border border-gray-100" src="{{ asset('uploads/' . $item->image) }}" alt="">
                            <div>
                                <a href="{{ route('items.show', $item) }}" class="text-sm font-bold text-gray-800 hover:text-primary-600 transition-colors">{{ $item->title }}</a>
                                <p class="text-xs text-gray-400 mt-0.5"><i class="{{ $item->category->icon ?? 'fas fa-tag' }} mr-1"></i> {{ $item->category->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold {{ $item->isFree() ? 'text-red-500' : 'text-gray-700' }}">
                            {{ $item->formatted_price }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->status == 'available')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 text-green-700 text-xs font-bold rounded-full border border-green-200">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Tersedia
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-500 text-xs font-bold rounded-full">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Terjual
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-xs text-gray-400">{{ $item->created_at->format('d M Y') }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if($item->status == 'available')
                            <a href="{{ route('items.edit', $item) }}" class="w-8 h-8 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center hover:bg-amber-100 transition-colors" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('items.sold', $item) }}" method="POST" class="inline" onsubmit="return confirm('Tandai barang ini sudah laku?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-colors" title="Tandai Terjual">
                                    <i class="fas fa-check text-xs"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus barang ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="sm:hidden space-y-4">
        @foreach($items as $item)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-start gap-4">
                <img src="{{ asset('uploads/' . $item->image) }}" class="w-20 h-20 rounded-xl object-cover border border-gray-100">
                <div class="flex-1 min-w-0">
                    <a href="{{ route('items.show', $item) }}" class="font-bold text-gray-800 text-sm block truncate hover:text-primary-600">{{ $item->title }}</a>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item->category->name }}</p>
                    <p class="font-bold text-sm mt-1 {{ $item->isFree() ? 'text-red-500' : 'text-gray-700' }}">{{ $item->formatted_price }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        @if($item->status == 'available')
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full border border-green-200">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Tersedia
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 text-xs font-bold rounded-full">Terjual</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                @if($item->status == 'available')
                <a href="{{ route('items.edit', $item) }}" class="flex-1 text-center py-2 bg-amber-50 text-amber-600 rounded-xl text-xs font-bold hover:bg-amber-100 transition-colors">
                    <i class="fas fa-pen mr-1"></i> Edit
                </a>
                <form action="{{ route('items.sold', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Tandai terjual?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="w-full py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition-colors">
                        <i class="fas fa-check mr-1"></i> Terjual
                    </button>
                </form>
                @endif
                <form action="{{ route('items.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin hapus?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition-colors">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-24 bg-white rounded-3xl border border-gray-100">
        <div class="w-24 h-24 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-box-open text-3xl text-primary-300"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Ada Barang</h3>
        <p class="text-gray-500 text-sm mb-6">Kamu belum memposting barang apapun.</p>
        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white rounded-2xl font-bold hover:bg-primary-700 transition-colors text-sm">
            <i class="fas fa-plus"></i> Mulai Jualan
        </a>
    </div>
    @endif
</div>
@endsection
