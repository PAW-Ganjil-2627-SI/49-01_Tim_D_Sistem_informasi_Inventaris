<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f2f2f2; display: flex; flex-direction: column; align-items: center; }
        h1 { color: rgb(90, 0, 0); text-align: center; }
        form { background: white; padding: 25px; border: 1px solid black; width: 450px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; }
        button { padding: 10px 20px; background-color: rgb(90, 0, 0); color: white; border: none; cursor: pointer; }
        .btn-kembali { padding: 10px 20px; background-color: #555; color: white; text-decoration: none; display: inline-block; margin-left: 5px; }
    </style>
</head>
<body>

    <h1>Edit Data Barang</h1>

    <form action="{{ route('barangs.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" required>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" step="0.01" name="harga" value="{{ old('harga', $barang->harga) }}" required>
        </div>
        <button type="submit">Update</button>
        <a href="{{ route('barangs.index') }}" class="btn-kembali">Kembali</a>
    </form>

</body>
</html>