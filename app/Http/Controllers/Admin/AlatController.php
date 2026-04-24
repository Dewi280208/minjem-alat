<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input pencarian
        $search = $request->input('search');
        $kategoriId = $request->input('id_kategori');

        // Query alat dengan relasi kategori
        $alat = Alat::with('kategori')
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%");
            })
            ->when($kategoriId, function ($query, $kategoriId) {
                return $query->where('id_kategori', $kategoriId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Agar keyword pencarian tidak hilang saat pindah halaman

        $kategoris = Kategori::all();
        $dipinjam = 0;

        return view('admin.alat.index', compact('alat', 'kategoris', 'dipinjam'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('admin.alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required',
            'stok' => 'required|numeric|min:0',
            'status' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('assets/alat', 'public');
        }

        Alat::create($data);

        return redirect()->route('admin.alat.index')->with('success', 'Alat baru berhasil ditambahkan!');
    }

    public function edit($id)
    {

        $alat = Alat::where('id_alat', $id)->firstOrFail();
        $kategoris = Kategori::all();

        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::where('id_alat', $id)->firstOrFail();

        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required',
            'stok' => 'required|numeric|min:0',
            'status' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('assets/alat', 'public');
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $alat = Alat::where('id_alat', $id)->firstOrFail();

        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil dihapus!');
    }
}
