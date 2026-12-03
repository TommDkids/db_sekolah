<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #ff0000, #000000, #ff0000);
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, .25);
            animation: muncul .5s ease;
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .ikon { font-size: 42px; text-align: center; }
        h1 { text-align: center; font-size: 24px; color: #1f2937; margin-top: 6px; }
        .sub { text-align: center; color: #6b7280; font-size: 14px; margin: 4px 0 24px; }
        .grup { margin-bottom: 16px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: .2s;
        }
        input:focus { border-color: #080808; box-shadow: 0 0 0 4px rgba(255, 0, 0, 0.15); }
        .error { display: block; color: #dc2626; font-size: 13px; margin-top: 4px; }
        button {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, #000000, #ff0000);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79, 70, 229, .4); }
        .kembali { display: block; text-align: center; margin-top: 16px; color: #6366f1; text-decoration: none; font-size: 14px; }
        .kembali:hover { text-decoration: underline; }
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

            <button type="submit">🔄 Update</button>
        </form>

        <a href="{{ url('/siswa') }}" class="kembali">← Kembali</a>
    </div>
</body>
</html>
