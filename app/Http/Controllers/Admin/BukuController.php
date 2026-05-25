<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::with('kategori')->latest()->paginate(12);
        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.buku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok'    => 'required|integer|min:0',
            'img'     => 'nullable|file|max:10240',
        ]);

        $data = $request->except(['img', '_token']);
        $data['slug'] = Str::slug($request->judul) . '-' . time();
        $data['genre'] = $this->resolveGenre($request);
        $data['kode'] = $this->kodeDariJudul($request->judul);

        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok'    => 'required|integer|min:0',
            'img'     => 'nullable|file|max:10240',
        ]);

        $data = $request->except(['img', '_token', '_method']);
        $data['slug'] = Str::slug($request->judul) . '-' . $buku->id;
        $data['genre'] = $this->resolveGenre($request);
        $data['kode'] = $this->kodeDariJudul($request->judul);

        if ($request->hasFile('img')) {
            if ($buku->img) Storage::disk('public')->delete($buku->img);
            $data['img'] = $request->file('img')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->img) Storage::disk('public')->delete($buku->img);
        $buku->delete();
        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    private function resolveGenre(Request $request): string
    {
        if ($request->filled('genre')) {
            return $request->genre;
        }

        if ($request->filled('kategori_id')) {
            return Kategori::find($request->kategori_id)->nama ?? 'Umum';
        }

        return 'Umum';
    }

    private function kodeDariJudul(string $judul): string
    {
        $inisial = collect(preg_split('/\s+/', trim($judul)))
            ->filter()
            ->map(fn ($kata) => Str::upper(Str::substr($kata, 0, 1)))
            ->implode('');

        return $inisial ?: Str::upper(Str::substr(Str::slug($judul, ''), 0, 3));
    }
}
