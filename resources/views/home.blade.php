<!DOCTYPE html>
<html>
<head>
    <title>PT. Rangga - Daftar Karyawan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #f5f7fa;">
    <div class="bg-dark text-white py-3 mb-4">
        <h4 class="text-center m-0">PT. Rangga</h4>
    </div>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card p-3 shadow-sm">
            <div class="d-flex justify-content-between mb-2">
                <h5>Daftar Karyawan</h5>
                <a href="/tambah" class="btn btn-primary">Tambah</a>
            </div>

            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $item->posisi }}</span>
                            </td>
                            <td>Rp {{ number_format($item->gaji, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>