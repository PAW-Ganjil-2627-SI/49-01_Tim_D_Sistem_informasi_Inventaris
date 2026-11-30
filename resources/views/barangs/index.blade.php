<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Inventaris Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f2f2f2; display: flex; flex-direction: column; align-items: center; }
        h1 { color: rgb(90, 0, 0); text-align: center; }
        table { border-collapse: collapse; background: white; width: 800px; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: rgb(90, 0, 0); color: white; }
        button { padding: 6px 12px; background-color: rgb(90, 0, 0); color: white; border: none; cursor: pointer; }
        .btn-tambah { margin-bottom: 15px; padding: 10px 20px; background-color: rgb(90, 0, 0); color: white; text-decoration: none; display: inline-block; }
        .alert { color: green; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Data Inventaris Barang</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div>
        <a href="{{ route('barangs.create') }}" class="btn-tambah">+ Tambah Barang</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $index => $barang)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->stok }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('barangs.edit', $barang->id) }}"><button type="button">Edit</button></a>
                    
                    <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>