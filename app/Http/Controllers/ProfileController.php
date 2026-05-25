<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ProfileController extends Controller
{
    private array $alamatBogor = [
        'Bogor Barat',
        'Bogor Selatan',
        'Bogor Tengah',
        'Bogor Timur',
        'Bogor Utara',
        'Tanah Sareal',
        'Babakan Madang',
        'Bojong Gede',
        'Caringin',
        'Cariu',
        'Ciampea',
        'Ciawi',
        'Cibinong',
        'Cibungbulang',
        'Cigombong',
        'Cigudeg',
        'Cijeruk',
        'Cileungsi',
        'Ciomas',
        'Cisarua',
        'Citeureup',
        'Dramaga',
        'Gunung Putri',
        'Gunung Sindur',
        'Jasinga',
        'Jonggol',
        'Kemang',
        'Klapanunggal',
        'Leuwiliang',
        'Leuwisadeng',
        'Megamendung',
        'Nanggung',
        'Pamijahan',
        'Parung',
        'Parung Panjang',
        'Rancabungur',
        'Rumpin',
        'Sukajaya',
        'Sukamakmur',
        'Sukaraja',
        'Tajurhalang',
        'Tamansari',
        'Tanjungsari',
        'Tenjo',
        'Tenjolaya',
    ];

    public function index()
    {
        $user = Auth::user();

        // Koleksi favorit beserta data buku
        $favorit = Favorit::with('buku')
             ->where('user_id', $user->id)
             ->latest()
             ->get();
             
        // Riwayat peminjaman + auto-update status terlambat
        $peminjaman = Peminjaman::with(['buku', 'ulasan', 'disetujuiOleh', 'disetujuiPetugas', 'dikembalikanOleh', 'dikembalikanPetugas'])
            ->where('user_id', $user->id)
            ->latest('tanggal_pinjam')
            ->get()
            ->map(function ($item) {
                if ($item->status === 'aktif' && Carbon::parse($item->tanggal_kembali)->isPast()) {
                    $item->update(['status' => 'terlambat']);
                    $item->status = 'terlambat';
                }
                return $item;
            });

        $totalPinjam    = $peminjaman->count();
        $sedangDipinjam = $peminjaman->whereIn('status', ['aktif', 'terlambat'])->count();
        $sudahKembali   = $peminjaman->where('status', 'selesai')->count();
        $terlambat      = $peminjaman->where('status', 'terlambat')->count();
        $alamatBogor    = $this->alamatBogor;
        $peringatanKembali = $peminjaman->filter(function ($item) {
            return $item->status_persetujuan === 'disetujui'
                && in_array($item->status, ['aktif', 'terlambat'], true)
                && (Carbon::parse($item->tanggal_kembali)->isToday() || Carbon::parse($item->tanggal_kembali)->isPast());
        });

        return view('profile', compact(
            'user',
            'favorit',
            'peminjaman',
            'totalPinjam',
            'sedangDipinjam',
            'sudahKembali',
            'terlambat',
            'alamatBogor',
            'peringatanKembali'
        ));
    }

    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'user', 'disetujuiOleh', 'disetujuiPetugas', 'dikembalikanOleh', 'dikembalikanPetugas'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('cetak-bukti', compact('peminjaman'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'kecamatan' => ['required', Rule::in($this->alamatBogor)],
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('users', 'public');
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function destroyFoto()
    {
        $user = Auth::user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
            $user->update(['foto' => null]);
        }

        return back()->with('success', 'Foto profile berhasil dihapus.');
    }

    public function ajukanPengembalian(Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->user_id === Auth::id(), 403);

        if ($peminjaman->status_persetujuan !== 'disetujui' || !in_array($peminjaman->status, ['aktif', 'terlambat'], true)) {
            return back()->withErrors(['pengembalian' => 'Pengembalian hanya bisa diajukan untuk peminjaman yang aktif dan sudah disetujui.']);
        }

        $peminjaman->update([
            'catatan_admin' => 'User mengajukan pengembalian pada ' . now()->format('d M Y H:i'),
        ]);

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Silakan serahkan buku ke petugas.');
    }
}
