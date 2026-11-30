@extends('layouts.app')

@section('title', 'Zonasi & Rak - Sistem Informasi Inventaris')

@section('content')
<div class="content-card">
    <div class="page-header">
        <div>
            <h1 class="page-title">Zonasi & rak gudang</h1>
            <p class="page-subtitle">Pengaturan lokasi penyimpanan, lorong, nomor rak, dan kapasitas beban.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('raks.create') }}" class="btn-primary-blue">
                Tambah rak
            </a>
        @endif
    </div>

    <table class="table-clean">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Gudang</th>
                <th>Nama Zona</th>
                <th>Nomor Lorong</th>
                <th>Nomor Rak</th>
                <th>Kapasitas Rak</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($raks as $index => $rak)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $rak->namaGudang }}</strong></td>
                <td><span class="pill-badge pill-blue">{{ ucfirst($rak->namaZona) }}</span></td>
                <td>{{ $rak->nomorLorong }}</td>
                <td>{{ $rak->nomorRak }}</td>
                <td>{{ $rak->kapasitas }} kg</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <a href="{{ route('raks.edit', $rak->id) }}" class="btn-outline">Edit</a>

                        <form action="{{ route('raks.destroy', $rak->id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-sm" onclick="return confirm('Yakin ingin menghapus rak ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" style="text-align:center; color:#9ca3af; padding:24px;">
                    Belum ada data rak gudang.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection