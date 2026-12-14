<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="mb-4">Manajemen Data Armada</h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">Tambah Armada</div>
            <div class="card-body">
                <form action="{{ route('armada.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-2">
                        <input type="text" name="nomor_seri" class="form-control" placeholder="Nomor Seri" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="jenis" class="form-control" placeholder="Jenis" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="merk" class="form-control" placeholder="Merk" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="kondisi" class="form-control" placeholder="Kondisi" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="status" class="form-control" placeholder="Status" required>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <form action="{{ route('armada.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari berdasarkan nomor seri atau merk...">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nomor Seri</th>
                            <th>Jenis</th>
                            <th>Merk</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($armadas as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nomor_seri }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->merk }}</td>
                                <td>{{ $item->kondisi }}</td>
                                <td>{{ $item->status }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('armada.edit', $item->nomor_seri) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('armada.destroy', $item->nomor_seri) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">Belum ada data armada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>