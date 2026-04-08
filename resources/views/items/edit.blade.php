@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-6 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-white">Edit Barang</h2>
                <p class="text-amber-100 text-sm mt-1">Perbarui detail barang kamu</p>
            </div>
            <a href="{{ route('my-items') }}" class="text-white/70 hover:text-white transition-colors">
                <i class="fas fa-times text-lg"></i>
            </a>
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

            <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Barang</label>
                    <input type="text" name="title" value="{{ old('title', $item->title) }}" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent focus:bg-white transition-all text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm appearance-none">
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $item->price) }}" required min="0"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white text-sm">
                        <p class="text-xs text-gray-400 mt-1.5">
                            <i class="fas fa-heart text-red-400 mr-1"></i> Isi 0 untuk menghibahkan (Gratis)
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Kondisi</label>
                    <textarea name="description" rows="4" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white resize-none text-sm">{{ old('description', $item->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Barang</label>
                    {{-- Current Image --}}
                    <div class="mb-3 flex items-center gap-3 bg-gray-50 p-3 rounded-2xl border border-gray-200">
                        <img src="{{ asset('uploads/' . $item->image) }}" class="w-16 h-16 object-cover rounded-xl" alt="Current">
                        <div>
                            <p class="text-xs font-medium text-gray-600">Foto saat ini</p>
                            <p class="text-xs text-gray-400">Unggah foto baru untuk mengganti</p>
                        </div>
                    </div>
                    <div class="relative border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-amber-400 transition-colors cursor-pointer bg-gray-50">
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="image-input">
                        <div id="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt text-xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">Klik untuk upload foto baru (opsional)</p>
                            <p class="text-xs text-gray-400">JPG, PNG, WEBP • Maks 2MB</p>
                        </div>
                        <div id="upload-preview" class="hidden">
                            <img id="preview-img" src="" class="max-h-32 mx-auto rounded-xl object-contain">
                            <p id="preview-name" class="text-sm text-gray-600 mt-2"></p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 text-white py-4 rounded-2xl font-bold hover:shadow-lg hover:shadow-amber-500/30 transition-all active:scale-[0.98] text-sm">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('preview-name').textContent = file.name;
                document.getElementById('upload-placeholder').classList.add('hidden');
                document.getElementById('upload-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection
