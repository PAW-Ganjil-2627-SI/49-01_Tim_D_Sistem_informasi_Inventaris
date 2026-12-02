@extends('layouts.app')

@section('title', 'Edit Vendor - Sistem Informasi Inventaris')

@section('content')
<div class="content-card" style="max-width: 640px; margin: 0 auto;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit vendor</h1>
            <p class="page-subtitle">Perbarui informasi supplier yang bekerja sama dengan perusahaan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-box alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('vendors.update', $vendor) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom: 16px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Kode Vendor</label>
                <input type="text" name="kode" value="{{ old('kode', $vendor->kode) }}" required
                       style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Status</label>
                <select name="status" required style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; background:#fff;">
                    <option value="Aktif" {{ old('status', $vendor->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status', $vendor->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nama Vendor</label>
            <input type="text" name="nama" value="{{ old('nama', $vendor->nama) }}" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Kota</label>
            <input type="text" name="kota" value="{{ old('kota', $vendor->kota) }}" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Penanggung Jawab (PIC)</label>
            <input type="text" name="pic" value="{{ old('pic', $vendor->pic) }}" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn-primary-blue">Simpan perubahan</button>
            <a href="{{ route('vendors.index') }}" class="btn-outline" style="padding:10px 16px; font-size:14px;">Batal</a>
        </div>
    </form>
</div>
@endsection