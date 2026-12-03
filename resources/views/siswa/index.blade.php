@php $data = collect($siswa ?? $siswas ?? []); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | DB Sekolah</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; min-height: 100vh; padding: 32px 16px; color: #e5e7eb; background: radial-gradient(circle at top left, #450a0a, #050505 55%); }
        .wrap { max-width: 880px; margin: auto; }
        header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        h1 { font-size: 30px; background: linear-gradient(90deg, #ffffff, #ef4444); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .sub { color: #94a3b8; font-size: 14px; }
        .btn { display: inline-block; border: 0; border-radius: 10px; padding: 11px 18px; font: 600 14px 'Segoe UI', sans-serif; color: #fff; text-decoration: none; cursor: pointer; background: linear-gradient(90deg, #dc2626, #7f1d1d); transition: .2s; }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .kecil { padding: 7px 13px; font-size: 13px; }
        .edit { background: #27272a; border: 1px solid #dc2626; }
        .hapus { background: #dc2626; }
        .alat { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .total, input { border: 1px solid rgba(239,68,68,.25); background: rgba(255,255,255,.06); border-radius: 12px; padding: 12px 16px; }
        input { flex: 1; min-width: 200px; color: #fff; font-size: 14px; outline: none; }
        input:focus { border-color: #ef4444; }
        .card { background: rgba(255,255,255,.05); border: 1px solid rgba(239,68,68,.25); border-radius: 18px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 18px; text-align: left; white-space: nowrap; }
        th { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #f87171; }
        td { border-top: 1px solid rgba(255,255,255,.08); }
        tbody tr:hover { background: rgba(255,255,255,.05); }
        .nama { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; background: linear-gradient(135deg, #dc2626, #7f1d1d); }
        .badge { background: rgba(220,38,38,.2); color: #fca5a5; padding: 4px 12px; border-radius: 20px; font-size: 13px; text-transform: uppercase; }
        form { display: inline; }
        .kosong { text-align: center; color: #94a3b8; }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        <div>
            <h1>🎓 Data Siswa</h1>
            <p class="sub">DB Sekolah · Daftar seluruh siswa</p>
        </div>
        <a href="{{ url('/siswa/create') }}" class="btn">+ Tambah Siswa</a>
    </header>

    <div class="alat">
        <div class="total">👥 Total: <b>{{ $data->count() }}</b> siswa</div>
        <input type="text" id="cari" placeholder="🔍 Cari nama, NIS, atau kelas...">
    </div>

    <div class="card">
        <table>
            <thead>
                <tr><th>No</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Aksi</th></tr>
            </thead>
            <tbody id="isi">
                @forelse ($data as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="nama">
                                <span class="avatar">{{ strtoupper(substr($s->nama, 0, 1)) }}</span>
                                {{ $s->nama }}
                            </div>
                        </td>
                        <td>{{ $s->nis }}</td>
                        <td><span class="badge">{{ $s->kelas }}</span></td>
                        <td>
                            <a href="{{ url('/siswa/' . $s->id . '/edit') }}" class="btn kecil edit">Edit</a>
                            <form action="{{ url('/siswa/' . $s->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn kecil hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
    document.getElementById('cari').addEventListener('input', function () {
        const kata = this.value.toLowerCase();
        document.querySelectorAll('#isi tr').forEach(function (baris) {
            baris.style.display = baris.textContent.toLowerCase().includes(kata) ? '' : 'none';
        });
    });
</script>
</body>
</html>
