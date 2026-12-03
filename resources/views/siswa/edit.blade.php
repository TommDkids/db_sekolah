<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 16px; color: #f4f4f5; background: radial-gradient(circle at 50% 0%, #3f0a0f, #070707 65%); }
        .card { width: 100%; max-width: 440px; padding: 40px 36px; border-radius: 22px; background: rgba(18,18,20,.92); border: 1px solid rgba(220,38,38,.28); box-shadow: 0 30px 70px rgba(0,0,0,.7), 0 0 60px rgba(185,28,28,.15); position: relative; overflow: hidden; animation: muncul .6s ease; }
        .card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent, #dc2626, transparent); }
        @keyframes muncul { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
        .ikon { width: 68px; height: 68px; margin: 0 auto 16px; display: grid; place-items: center; font-size: 30px; border-radius: 50%; border: 1px solid rgba(220,38,38,.5); background: rgba(220,38,38,.1); }
        h1 { text-align: center; font: 600 27px Georgia, serif; letter-spacing: .5px; }
        .sub { text-align: center; color: #a1a1aa; font-size: 14px; margin: 8px 0 28px; }
        .grup { margin-bottom: 18px; }
        label { display: block; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #f87171; margin-bottom: 8px; }
        input { width: 100%; padding: 13px 15px; font-size: 15px; color: #fff; background: #0c0c0e; border: 1px solid #2a2a2e; border-radius: 10px; outline: none; transition: .25s; }
        input::placeholder { color: #52525b; }
        input:focus { border-color: #dc2626; box-shadow: 0 0 0 4px rgba(220,38,38,.15); }
        .error { display: block; color: #fca5a5; font-size: 13px; margin-top: 6px; }
        button { width: 100%; margin-top: 10px; padding: 14px; border: 0; border-radius: 10px; font-size: 14px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #fff; background: linear-gradient(135deg, #dc2626, #7f1d1d); cursor: pointer; transition: .25s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(220,38,38,.35); }
        .kembali { display: block; text-align: center; margin-top: 20px; font-size: 14px; color: #a1a1aa; text-decoration: none; transition: .2s; }
        .kembali:hover { color: #f87171; }
    </style>
</head>
<body>
    <div class="card">
        <div class="ikon">✏️</div>
        <h1>Edit Data Siswa</h1>
        <p class="sub">Perbarui data siswa di bawah ini</p>

        <form action="{{ url('/siswa/' . $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grup">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" placeholder="Contoh: 12345" required>
                @error('nis') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="grup">
                <label for="nama">Nama Siswa</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" placeholder="Nama lengkap" required>
                @error('nama') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="grup">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: XI RPL 1" required>
                @error('kelas') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit">Update</button>
        </form>

        <a href="{{ url('/siswa') }}" class="kembali">← Kembali</a>
    </div>
</body>
</html>
