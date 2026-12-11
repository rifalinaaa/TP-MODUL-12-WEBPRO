<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan Baru</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('pegawai.index') }}">PT. Rangga</a>
    </nav>

    <div class="container-form">
        <div class="card">
            <div class="card-header">
                <h2>Tambah Karyawan Baru</h2>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert-success" style="margin-bottom: 16px;">
                        <ul style="margin-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pegawai.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Ex: Rangga Eldroda" required>
                    </div>

                    <div class="form-group">
                        <label for="posisi">Posisi / Jabatan</label>
                        <select id="posisi" name="posisi" class="form-control" required>
                            <option value="" disabled selected>Pilih Posisi</option>
                            <option value="Project Manager" {{ old('posisi') == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                            <option value="Staff IT" {{ old('posisi') == 'Staff IT' ? 'selected' : '' }}>Staff IT</option>
                            <option value="UI/UX Designer" {{ old('posisi') == 'UI/UX Designer' ? 'selected' : '' }}>UI/UX Designer</option>
                            <option value="Admin" {{ old('posisi') == 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="gaji">Gaji (IDR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="gaji" name="gaji" class="form-control" value="{{ old('gaji') }}" placeholder="Ex: 5000000" min="0" required>
                        </div>
                        <small class="form-text">Masukkan angka saja tanpa titik atau koma.</small>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-pink">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>