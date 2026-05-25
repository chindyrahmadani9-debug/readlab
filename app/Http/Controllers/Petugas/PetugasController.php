<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $pengembalianSelesai = Peminjaman::where('status', 'selesai')->count();

        return view('petugas.dashboard.index', compact('totalBuku', 'totalPeminjaman', 'pengembalianSelesai'));
    }

    public function buku()
    {
        $bukus = Buku::with('kategori')->latest()->paginate(12);

        return view('petugas.buku.index', compact('bukus'));
    }

    public function createBuku()
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('petugas.buku.create', compact('kategoris'));
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'img' => 'nullable|file|max:10240',
        ]);

        $data = $request->except(['img', '_token']);
        $data['slug'] = Str::slug($request->judul) . '-' . time();
        $data['genre'] = $this->resolveGenre($request);
        $data['kode'] = $this->kodeDariJudul($request->judul);

        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('petugas.buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function editBuku(Buku $buku)
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('petugas.buku.edit', compact('buku', 'kategoris'));
    }

    public function updateBuku(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'img' => 'nullable|file|max:10240',
        ]);

        $data = $request->except(['img', '_token', '_method']);
        $data['slug'] = Str::slug($request->judul) . '-' . $buku->id;
        $data['genre'] = $this->resolveGenre($request);
        $data['kode'] = $this->kodeDariJudul($request->judul);

        if ($request->hasFile('img')) {
            if ($buku->img) {
                Storage::disk('public')->delete($buku->img);
            }
            $data['img'] = $request->file('img')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('petugas.buku.index')
            ->with('success', 'Buku berhasil diupdate.');
    }

    public function destroyBuku(Buku $buku)
    {
        if ($buku->img) {
            Storage::disk('public')->delete($buku->img);
        }

        $buku->delete();

        return redirect()->route('petugas.buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function peminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'buku.kategori', 'disetujuiOleh', 'disetujuiPetugas'])->latest()->paginate(10);

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function cetakBukti(Peminjaman $peminjaman)
    {
        $peminjaman->load(['buku.kategori', 'user', 'disetujuiOleh', 'disetujuiPetugas', 'dikembalikanOleh', 'dikembalikanPetugas']);

        return view('cetak-bukti', compact('peminjaman'));
    }

    public function setujui(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_persetujuan !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        if (!$peminjaman->buku || $peminjaman->buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }

        DB::transaction(function () use ($peminjaman) {
            $petugas = auth()->guard('petugas')->user();

            $peminjaman->buku->decrement('stok');
            $peminjaman->update([
                'status' => 'aktif',
                'status_persetujuan' => 'disetujui',
                'disetujui_petugas_id' => $petugas->id,
                'catatan_admin' => 'Disetujui oleh petugas ' . $petugas->name,
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_persetujuan !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update([
            'status_persetujuan' => 'ditolak',
            'catatan_admin' => 'Ditolak oleh petugas ' . auth()->guard('petugas')->user()->name,
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function pengembalian()
    {
        $pengembalian = Peminjaman::with(['user', 'buku', 'dikembalikanOleh', 'dikembalikanPetugas'])
            ->where('status_persetujuan', 'disetujui')
            ->latest()
            ->paginate(10);

        return view('petugas.pengembalian.index', compact('pengembalian'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'selesai') {
            return back()->with('error', 'Buku ini sudah ditandai dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $petugas = auth()->guard('petugas')->user();

            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->update([
                'status' => 'selesai',
                'tanggal_dikembalikan' => now()->toDateString(),
                'dikembalikan_petugas_id' => $petugas->id,
                'catatan_admin' => 'Dikembalikan oleh petugas ' . $petugas->name,
            ]);
        });

        return back()->with('success', 'Pengembalian berhasil dicatat.');
    }

    public function profile()
    {
        $petugas = auth()->guard('petugas')->user();

        return view('petugas.profile.index', compact('petugas'));
    }

    public function updateProfile(Request $request)
    {
        $petugas = auth()->guard('petugas')->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:petugas,email,' . $petugas->id,
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = $data['password'];
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('foto')) {
            if ($petugas->foto) {
                Storage::disk('public')->delete($petugas->foto);
            }
            $data['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        $petugas->update($data);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function laporan(Request $request)
    {
        $jenis = $request->query('jenis', 'buku');
        if (!in_array($jenis, ['buku', 'peminjaman', 'pengembalian'], true)) {
            $jenis = 'buku';
        }

        $statistik = [
            'totalBuku' => Buku::count(),
            'totalPeminjaman' => Peminjaman::count(),
            'pengembalianSelesai' => Peminjaman::where('status', 'selesai')->count(),
        ];

        $data = match ($jenis) {
            'peminjaman' => Peminjaman::with(['user', 'buku', 'disetujuiOleh', 'disetujuiPetugas'])->where('status_persetujuan', 'disetujui')->latest()->paginate(10)->withQueryString(),
            'pengembalian' => Peminjaman::with(['user', 'buku', 'dikembalikanOleh', 'dikembalikanPetugas'])->where('status', 'selesai')->latest()->paginate(10)->withQueryString(),
            default => Buku::with('kategori')->latest()->paginate(12)->withQueryString(),
        };

        return view('petugas.laporan.index', compact('statistik', 'jenis', 'data'));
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
