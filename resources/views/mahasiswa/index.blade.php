<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Eloquent ORM</title>
    <style>
        body { font-family: sans-serif; margin: 16px; background: #f0f6ff; color: #1e3a5f; }
        h2 { color: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #1d4ed8; color: white; }
        form.inline { display: inline; }
        input, select { padding: 6px; margin: 2px; border: 1px solid #94a3b8; border-radius: 4px; }
        button { padding: 6px 12px; cursor: pointer; background: #1d4ed8; color: white; border: none; border-radius: 4px; }
        .btn-hapus { background: #dc2626; }
        .alert { background: #dcfce7; color: #166534; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>CRUD Data Mahasiswa (Eloquent ORM)</h2>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @php
        $daftarProdi = ['Informatika', 'Sistem Informasi', 'Bisnis Digital', 'Teknik Komputer'];
    @endphp

    <form action="/mahasiswa" method="POST">
        @csrf
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <select name="prodi" required>
            <option value="" disabled selected>-- Pilih Prodi --</option>
            @foreach($daftarProdi as $prodi)
                <option value="{{ $prodi }}">{{ $prodi }}</option>
            @endforeach
        </select>
        <input type="number" name="angkatan" placeholder="Angkatan" min="2000" max="2030" value="2025" style="width: 85px;" required>
        <button type="submit">Tambah</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Angkatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa as $index => $mhs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->prodi }}</td>
                    <td>{{ $mhs->angkatan }}</td>
                    <td>
                        <form class="inline" action="/mahasiswa/{{ $mhs->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nim" value="{{ $mhs->nim }}" size="10" required>
                            <input type="text" name="nama" value="{{ $mhs->nama }}" size="12" required>
                            <select name="prodi" required>
                                @foreach($daftarProdi as $prodi)
                                    <option value="{{ $prodi }}" {{ $mhs->prodi == $prodi ? 'selected' : '' }}>
                                        {{ $prodi }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="angkatan" value="{{ $mhs->angkatan }}" min="2000" max="2030" style="width: 70px;" required>
                            <button type="submit">Update</button>
                        </form>
                        <form class="inline" action="/mahasiswa/{{ $mhs->id }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
