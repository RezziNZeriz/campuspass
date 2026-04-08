<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'user'])
            ->where('status', 'available');

        if ($request->filled('s')) {
            $query->where('title', 'like', '%' . $request->s . '%');
        }

        if ($request->filled('cat')) {
            $query->where('category_id', $request->cat);
        }

        $items = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga tidak boleh negatif.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.required' => 'Foto barang wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format file harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('uploads'), $imageName);

        Item::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName,
        ]);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil ditayangkan!');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'user']);

        $waMessage = "Halo, saya tertarik dengan barang *{$item->title}* yang ada di CampusPass.";
        $waLink = "https://wa.me/{$item->user->phone}?text=" . urlencode($waMessage);

        $relatedItems = Item::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('status', 'available')
            ->latest()
            ->take(4)
            ->get();

        return view('items.show', compact('item', 'waLink', 'relatedItems'));
    }

    public function myItems()
    {
        $items = Item::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('items.my-items', compact('items'));
    }

    public function edit(Item $item)
    {
        if (!$item->isOwnedBy(Auth::id())) {
            abort(403);
        }

        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        if (!$item->isOwnedBy(Auth::id())) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.mimes' => 'Format file harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $data = $request->only(['title', 'category_id', 'price', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image
            $oldImagePath = public_path('uploads/' . $item->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads'), $imageName);
            $data['image'] = $imageName;
        }

        $item->update($data);

        return redirect()->route('my-items')->with('success', 'Barang berhasil diperbarui!');
    }

    public function markAsSold(Item $item)
    {
        if (!$item->isOwnedBy(Auth::id())) {
            abort(403);
        }

        $item->update(['status' => 'sold']);

        return redirect()->route('my-items')->with('success', 'Status barang diubah menjadi Terjual.');
    }

    public function destroy(Item $item)
    {
        if (!$item->isOwnedBy(Auth::id())) {
            abort(403);
        }

        // Delete image file
        $imagePath = public_path('uploads/' . $item->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $item->delete();

        return redirect()->route('my-items')->with('success', 'Barang berhasil dihapus.');
    }
}
