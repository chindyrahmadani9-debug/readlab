<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman - {{ $peminjaman->buku->judul ?? 'Buku' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #eef3f8;
            color: #172033;
            font-family: 'Poppins', sans-serif;
            padding: 28px;
        }
        .page { width: min(760px, 100%); margin: 0 auto; }
        .receipt {
            background: #fff;
            border: 1px solid #dce6f1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(30, 64, 105, 0.14);
        }
        .header {
            background: #345f8f;
            color: #fff;
            padding: 26px 30px;
            display: flex;
            justify-content: space-between;
            gap: 18px;
        }
        .brand { font-size: 13px; letter-spacing: 1.2px; text-transform: uppercase; opacity: .82; }
        h1 { font-size: 24px; margin-top: 6px; }
        .number {
            text-align: right;
            font-size: 13px;
            line-height: 1.7;
            white-space: nowrap;
        }
        .status {
            padding: 12px 30px;
            font-weight: 700;
            border-bottom: 1px solid #dce6f1;
        }
        .status.selesai { background: #dcfce7; color: #166534; }
        .status.terlambat { background: #fee2e2; color: #991b1b; }
        .status.aktif { background: #dbeafe; color: #1d4ed8; }
        .content { padding: 28px 30px 30px; }
        .section { margin-bottom: 24px; }
        .section-title {
            color: #345f8f;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .9px;
            text-transform: uppercase;
            border-bottom: 2px solid #e5edf6;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 22px;
        }
        .item {
            border: 1px solid #e5edf6;
            border-radius: 8px;
            padding: 12px;
            min-height: 66px;
        }
        .label { color: #64748b; font-size: 12px; margin-bottom: 5px; }
        .value { color: #172033; font-size: 14px; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
        .approval {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .sign-box {
            border: 1px dashed #aebed0;
            border-radius: 8px;
            min-height: 132px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }
        .sign-label { color: #64748b; font-size: 12px; }
        .sign-name {
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            font-size: 13px;
            font-weight: 700;
        }
        .footer {
            background: #f8fafc;
            border-top: 1px solid #dce6f1;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            padding: 14px 30px;
            text-align: center;
        }
        .print-btn {
            width: 100%;
            margin-top: 16px;
            border: 0;
            border-radius: 8px;
            padding: 13px 18px;
            background: #345f8f;
            color: #fff;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
        }
        .print-btn:hover { background: #264d78; }
        @media (max-width: 640px) {
            body { padding: 14px; }
            .header, .grid, .approval { grid-template-columns: 1fr; }
            .header { display: block; }
            .number { text-align: left; margin-top: 12px; }
        }
        @media print {
            body { background: #fff; padding: 0; }
            .page { width: 100%; }
            .receipt { border-radius: 0; box-shadow: none; border: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
@php
    $status = $peminjaman->status;
    $statusText = $status === 'selesai'
        ? 'Buku telah dikembalikan'
        : ($status === 'terlambat' ? 'Peminjaman terlambat' : 'Sedang dipinjam');
@endphp

<main class="page">
    <article class="receipt">
        <header class="header">
            <div>
                <div class="brand">ReadLab Perpustakaan</div>
                <h1>Bukti Peminjaman Buku</h1>
            </div>
            <div class="number">
                <div>No. Bukti: #{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
            </div>
        </header>

        <div class="status {{ $status }}">{{ $statusText }}</div>

        <div class="content">
            <section class="section">
                <div class="section-title">Data Peminjam</div>
                <div class="grid">
                    <div class="item"><div class="label">Nama</div><div class="value">{{ $peminjaman->user->nama ?? '-' }}</div></div>
                    <div class="item"><div class="label">Username</div><div class="value">{{ $peminjaman->user->username ?? '-' }}</div></div>
                    <div class="item"><div class="label">Email</div><div class="value">{{ $peminjaman->user->email ?? '-' }}</div></div>
                    <div class="item"><div class="label">Alamat</div><div class="value">{{ $peminjaman->user->kecamatan ?? '-' }}</div></div>
                </div>
            </section>

            <section class="section">
                <div class="section-title">Data Buku</div>
                <div class="grid">
                    <div class="item"><div class="label">Judul</div><div class="value">{{ $peminjaman->buku->judul ?? '-' }}</div></div>
                    <div class="item"><div class="label">Penulis</div><div class="value">{{ $peminjaman->buku->penulis ?? '-' }}</div></div>
                    <div class="item"><div class="label">Kategori</div><div class="value">{{ $peminjaman->buku->kategori->nama ?? $peminjaman->buku->genre ?? '-' }}</div></div>
                    <div class="item"><div class="label">Kode Buku</div><div class="value">{{ $peminjaman->buku->kode ?? '-' }}</div></div>
                </div>
            </section>

            <section class="section">
                <div class="section-title">Informasi Peminjaman</div>
                <div class="grid">
                    <div class="item"><div class="label">Tanggal Pinjam</div><div class="value">{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? '-' }}</div></div>
                    <div class="item"><div class="label">Batas Pengembalian</div><div class="value">{{ $peminjaman->tanggal_kembali?->format('d M Y') ?? '-' }}</div></div>
                    <div class="item"><div class="label">Tanggal Dikembalikan</div><div class="value">{{ $peminjaman->tanggal_dikembalikan?->format('d M Y') ?? '-' }}</div></div>
                    <div class="item"><div class="label">Petugas Persetujuan</div><div class="value">{{ $peminjaman->disetujuiOleh->name ?? $peminjaman->disetujuiPetugas->name ?? '-' }}</div></div>
                </div>
            </section>

            <section class="section">
                <div class="section-title">Tanda Tangan</div>
                <div class="approval">
                    <div class="sign-box">
                        <div class="sign-label">Peminjam</div>
                        <div class="sign-name">{{ $peminjaman->user->nama ?? '-' }}</div>
                    </div>
                    <div class="sign-box">
                        <div class="sign-label">Admin/Petugas</div>
                        <div class="sign-name">{{ $peminjaman->dikembalikanOleh->name ?? $peminjaman->dikembalikanPetugas->name ?? $peminjaman->disetujuiOleh->name ?? $peminjaman->disetujuiPetugas->name ?? 'Petugas Perpustakaan' }}</div>
                    </div>
                </div>
            </section>
        </div>

        <footer class="footer">
            Dokumen ini digunakan sebagai bukti transaksi peminjaman buku ReadLab.
        </footer>
    </article>

    <button class="print-btn" onclick="window.print()">Cetak atau Simpan PDF</button>
</main>
</body>
</html>
