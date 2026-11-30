@extends('layouts.app')

@section('title', 'Daftar Barang - Sistem Informasi Inventaris')

@section('content')
<div class="content-card">
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar barang</h1>
            <p class="page-subtitle">Data stok dan harga barang yang tersedia di gudang.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('barangs.create') }}" class="btn-primary-blue">
                Tambah barang
            </a>
        @endif
    </div>

    <table class="table-clean">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $index => $barang)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $barang->nama_barang }}</strong></td>
                <td><span class="pill-badge">{{ $barang->stok }} unit</span></td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <a href="{{ route('barangs.edit', $barang->id) }}" class="btn-outline">Edit</a>

                        <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-sm" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" style="text-align:center; color:#9ca3af; padding:24px;">
                    Belum ada data barang.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection