<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $produk = Produk::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_produk', 'like', "%{$keyword}%");
            })
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-produk', compact('produk', 'keyword'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $produk = new Produk();

        return view('admin.produk.create', compact('kategori', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori');

        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('kategori', 'produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:150',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'min' => ':attribute kurang dari batas yang diizinkan.',
            'exists' => 'Kategori yang dipilih tidak valid.',
            'image' => 'Gambar harus berupa file gambar (jpg, jpeg, png).',
            'mimes' => 'Gambar harus berformat jpg, jpeg, atau png.',
        ], [
            'kategori_id' => 'Kategori',
            'nama_produk' => 'Nama produk',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar produk',
        ]);
    }
}
