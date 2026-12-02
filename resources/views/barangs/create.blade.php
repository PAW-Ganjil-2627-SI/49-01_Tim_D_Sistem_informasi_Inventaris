@extends('layouts.app')

@section('title', 'Tambah Barang - Sistem Informasi Inventaris')

@section('content')
<div class="content-card" style="max-width: 640px; margin: 0 auto;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah data barang</h1>
            <p class="page-subtitle">Isi informasi barang baru yang akan disimpan ke gudang.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-box alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('barangs.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Contoh: Kardus Packing Besar" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Stok</label>
            <input type="number" name="stok" value="{{ old('stok') }}" placeholder="0" min="0" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga') }}" placeholder="0" min="0" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn-primary-blue">Simpan barang</button>
            <a href="{{ route('barangs.index') }}" class="btn-outline" style="padding:10px 16px; font-size:14px;">Kembali</a>
        </div>
    </form>
</div>
@endsection