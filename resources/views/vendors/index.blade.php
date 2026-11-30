@extends('layouts.app')

@section('title', 'Daftar Supplier - Sistem Informasi Inventaris')

@section('content')
<div class="content-card">
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar supplier</h1>
            <p class="page-subtitle">Data vendor yang bekerja sama dengan perusahaan.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('vendors.create') }}" class="btn-primary-blue">
                Tambah vendor
            </a>
        @endif
    </div>

    <table class="table-clean">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama vendor</th>
                <th>Kota</th>
                <th>PIC</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($vendors as $vendor)
            <tr>
                <td><strong>{{ $vendor->kode }}</strong></td>
                <td>{{ $vendor->nama }}</td>
                <td>{{ $vendor->kota }}</td>
                <td>{{ $vendor->pic }}</td>
                <td>
                    <span class="pill-badge {{ $vendor->status == 'Aktif' ? 'pill-blue' : '' }}">
                        {{ $vendor->status }}
                    </span>
                </td>
                <td>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <a href="{{ route('vendors.show', $vendor) }}" class="btn-outline">Detail</a>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('vendors.edit', $vendor) }}" class="btn-outline">Edit</a>
                            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-sm" onclick="return confirm('Yakin ingin menghapus vendor ini?')">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#9ca3af; padding:24px;">
                    Belum ada data vendor.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection