<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Petugas;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OperasionalController extends Controller
{
    public function peminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'buku.kategori'])
            ->latest()
            ->paginate(10);

        return view('admin.peminjaman.index', compact('peminjaman'));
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
            $admin = auth()->guard('admin')->user();

            $peminjaman->buku->decrement('stok');
            $peminjaman->update([
                'status' => 'aktif',
                'status_persetujuan' => 'disetujui',
                'disetujui_oleh' => $admin->id,
                'catatan_admin' => 'Disetujui oleh ' . $admin->name,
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
            'catatan_admin' => 'Ditolak oleh ' . auth()->guard('admin')->user()->name,
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function pengembalian()
    {
        $pengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status_persetujuan', 'disetujui')
            ->latest()
            ->paginate(10);

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'selesai') {
            return back()->with('error', 'Buku ini sudah ditandai dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $admin = auth()->guard('admin')->user();

            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->update([
                'status' => 'selesai',
                'tanggal_dikembalikan' => now()->toDateString(),
                'dikembalikan_oleh' => $admin->id,
                'catatan_admin' => 'Dikembalikan oleh ' . $admin->name,
            ]);
        });

        return back()->with('success', 'Pengembalian berhasil dicatat.');
    }

    public function ulasan()
    {
        $ulasan = Ulasan::with(['user', 'buku'])
            ->latest()
            ->paginate(10);

        return view('admin.ulasan.index', compact('ulasan'));
    }

    public function destroyUlasan(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('success', 'Ulasan pengguna berhasil dihapus.');
    }

    public function pengguna()
    {
        $pengguna = User::withCount('peminjaman')
            ->latest()
            ->paginate(10);

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function updateStatusPengguna(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pengguna->update($data);

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function destroyPengguna(User $pengguna)
    {
        $pengguna->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function petugas()
    {
        $petugas = Petugas::latest()->paginate(10);

        return view('admin.petugas.index', compact('petugas'));
    }

    public function createPetugas()
    {
        return view('admin.petugas.create');
    }

    public function storePetugas(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:petugas,email',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        Petugas::create($data);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function editPetugas(Petugas $petugas)
    {
        return view('admin.petugas.edit', compact('petugas'));
    }

    public function updatePetugas(Request $request, Petugas $petugas)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:petugas,email,' . $petugas->id,
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($request->hasFile('foto')) {
            if ($petugas->foto) {
                Storage::disk('public')->delete($petugas->foto);
            }
            $data['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        $petugas->update($data);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroyPetugas(Petugas $petugas)
    {
        if ($petugas->foto) {
            Storage::disk('public')->delete($petugas->foto);
        }

        $petugas->delete();

        return back()->with('success', 'Petugas berhasil dihapus.');
    }

    public function profile()
    {
        $admin = auth()->guard('admin')->user();

        return view('admin.profile.index', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($request->hasFile('foto')) {
            if ($admin->foto) {
                Storage::disk('public')->delete($admin->foto);
            }
            $data['foto'] = $request->file('foto')->store('admin', 'public');
        }

        $admin->update($data);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function destroyProfileFoto()
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->foto) {
            Storage::disk('public')->delete($admin->foto);
            $admin->update(['foto' => null]);
        }

        return back()->with('success', 'Foto profile berhasil dihapus.');
    }

    public function laporan(Request $request)
    {
        $jenis = $request->query('jenis', 'buku');
        $statistik = [
            'totalBuku' => Buku::count(),
            'totalPengguna' => User::count(),
            'totalPeminjaman' => Peminjaman::count(),
            'pengembalianSelesai' => Peminjaman::where('status', 'selesai')->count(),
        ];

        $data = match ($jenis) {
            'peminjaman' => Peminjaman::with(['user', 'buku', 'disetujuiOleh', 'disetujuiPetugas'])->where('status_persetujuan', 'disetujui')->latest()->paginate(10)->withQueryString(),
            'pengembalian' => Peminjaman::with(['user', 'buku', 'dikembalikanOleh', 'dikembalikanPetugas'])->where('status', 'selesai')->latest()->paginate(10)->withQueryString(),
            'user' => User::withCount('peminjaman')->latest()->paginate(10)->withQueryString(),
            default => Buku::with('kategori')->latest()->paginate(12)->withQueryString(),
        };

        return view('admin.laporan.index', compact('statistik', 'jenis', 'data'));
    }
}
