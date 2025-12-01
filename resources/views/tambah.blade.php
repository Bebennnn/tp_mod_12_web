<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pegawai</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3 class="text-center mb-4">Tambah Karyawan Baru</h3>
        
        <div class="card p-4 shadow-sm">
            <form action="/tambah" method="POST">
                @csrf
                
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
                
                <label class="mt-3">Posisi / Jabatan</label>
                <input type="text" name="posisi" class="form-control" required>
                
                <label class="mt-3">Gaji (IDR)</label>
                <input type="number" name="gaji" class="form-control" required>
                
                <div class="mt-4 d-flex justify-content-between">
                    <a href="/" class="btn btn-secondary">Batal</a>
                    <button class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>