@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-6 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-white">Jual / Hibah Barang</h2>
                <p class="text-primary-100 text-sm mt-1">Isi detail barang yang ingin kamu tawarkan</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-white/70 hover:text-white transition-colors">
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

            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Barang</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                        placeholder="Contoh: Buku Kalkulus Edisi 5"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:bg-white transition-all text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm appearance-none">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', 0) }}" required min="0"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white text-sm">
                        <p class="text-xs text-gray-400 mt-1.5">
                            <i class="fas fa-heart text-red-400 mr-1"></i> Isi 0 untuk menghibahkan (Gratis)
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Kondisi</label>
                    <textarea name="description" rows="4" required
                        placeholder="Jelaskan kondisi barang (baru/bekas, ada cacat atau tidak, dll)"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white resize-none text-sm">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Barang</label>
                    <div id="upload-area" class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-primary-400 transition-colors cursor-pointer bg-gray-50">
                        <input type="file" name="image" required accept="image/jpeg,image/png,image/webp"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="image-input">
                        <div id="upload-placeholder">
                            <div class="w-14 h-14 bg-primary-100 text-primary-500 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-cloud-upload-alt text-xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Klik atau drag foto ke sini</p>
                            <p class="text-xs text-gray-400">JPG, PNG, WEBP • Maks 2MB</p>
                        </div>
                        <div id="upload-preview" class="hidden">
                            <img id="preview-img" src="" class="max-h-48 mx-auto rounded-xl object-contain">
                            <p id="preview-name" class="text-sm text-gray-600 mt-2"></p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-4 rounded-2xl font-bold hover:shadow-lg hover:shadow-primary-500/30 transition-all active:scale-[0.98] text-sm">
                    <i class="fas fa-paper-plane mr-2"></i> Tayangkan Sekarang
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
