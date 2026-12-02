@extends('layouts.app')

@section('title', 'Tambah Vendor - Sistem Informasi Inventaris')

@section('content')
<div class="content-card" style="max-width: 640px; margin: 0 auto;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah vendor</h1>
            <p class="page-subtitle">Isi data supplier baru. Semua kolom wajib diisi.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-box alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('vendors.store') }}" method="POST">
        @csrf
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom: 16px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Kode Vendor</label>
                <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: V03" required
                       style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Status</label>
                <select name="status" required style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; background:#fff;">
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nama Vendor</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: PT. Logistik Nusantara" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Kota</label>
            <input type="text" name="kota" value="{{ old('kota') }}" placeholder="Contoh: Bandung" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Penanggung Jawab (PIC)</label>
            <input type="text" name="pic" value="{{ old('pic') }}" placeholder="Nama lengkap PIC" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn-primary-blue">Simpan vendor</button>
            <a href="{{ route('vendors.index') }}" class="btn-outline" style="padding:10px 16px; font-size:14px;">Batal</a>
        </div>
    </form>
</div>
@endsection