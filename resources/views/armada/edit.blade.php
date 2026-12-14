<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Armada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="mb-4">Edit Data Armada</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('armada.update', $armada->nomor_seri) }}" method="POST" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="form-label">Nomor Seri</label>
                        <input type="text" name="nomor_seri" value="{{ $armada->nomor_seri }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis</label>
                        <input type="text" name="jenis" value="{{ $armada->jenis }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Merk</label>
                        <input type="text" name="merk" value="{{ $armada->merk }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kondisi</label>
                        <input type="text" name="kondisi" value="{{ $armada->kondisi }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <input type="text" name="status" value="{{ $armada->status }}" class="form-control" required>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('armada.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>