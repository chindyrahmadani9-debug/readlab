<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReadLab - Beri Ulasan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #3b6fa5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #1e293b;
        }
        .card {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 18px 50px rgba(0,0,0,.2);
        }
        .book-title { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .book-meta { color: #64748b; font-size: 13px; margin-bottom: 22px; }
        label { display: block; font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 8px; }
        select, textarea {
            width: 100%;
            border: 1.5px solid #dbe3ef;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            margin-bottom: 14px;
        }
        textarea { min-height: 130px; resize: vertical; }
        select:focus, textarea:focus { border-color: #3b6fa5; box-shadow: 0 0 0 3px rgba(59,111,165,.12); }
        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 6px; }
        .btn {
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        .btn-back { background: #f1f5f9; color: #475569; }
        .btn-submit { background: #3b6fa5; color: #fff; }
    </style>
</head>
<body>
    <div class="card">
        <div class="book-title">{{ $peminjaman->buku->judul ?? 'Buku' }}</div>
        <div class="book-meta">Berikan penilaian untuk buku yang sudah kamu kembalikan.</div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('ulasan.store') }}">
            @csrf
            <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

            <label>Rating</label>
            <select name="rating" required>
                <option value="">Pilih rating</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} / 5</option>
                @endfor
            </select>

            <label>Ulasan</label>
            <textarea name="isi_ulasan" required placeholder="Tulis pengalaman kamu membaca buku ini...">{{ old('isi_ulasan') }}</textarea>

            <div class="actions">
                <a href="{{ route('profile') }}" class="btn btn-back">Batal</a>
                <button type="submit" class="btn btn-submit">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</body>
</html>
