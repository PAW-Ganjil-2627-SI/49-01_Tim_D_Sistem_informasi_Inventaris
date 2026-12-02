@extends('layouts.app')

@section('title', 'Tambah Rak - Sistem Informasi Inventaris')

@section('content')
<div class="content-card" style="max-width: 640px; margin: 0 auto;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah rak baru</h1>
            <p class="page-subtitle">Atur penempatan gudang, zona penyimpanan, dan kapasitas beban rak.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-box alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('raks.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nama Gudang</label>
            <input type="text" name="namaGudang" value="{{ old('namaGudang') }}" placeholder="Contoh: Gudang Utama A" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nama Zona</label>
            <select name="namaZona" required style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; background:#fff;">
                <option value="">Pilih Zona</option>
                <option value="elektronik" {{ old('namaZona') == 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="makanan" {{ old('namaZona') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="kimia" {{ old('namaZona') == 'kimia' ? 'selected' : '' }}>Kimia</option>
                <option value="umum" {{ old('namaZona') == 'umum' ? 'selected' : '' }}>Umum</option>
            </select>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom: 16px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nomor Lorong</label>
                <input type="text" name="nomorLorong" value="{{ old('nomorLorong') }}" placeholder="Contoh: L-01" required
                       style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Nomor Rak</label>
                <input type="text" name="nomorRak" value="{{ old('nomorRak') }}" placeholder="Contoh: R-05" required
                       style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#374151;">Kapasitas Rak (kg)</label>
            <input type="number" name="kapasitas" value="{{ old('kapasitas') }}" placeholder="Contoh: 500" min="1" required
                   style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn-primary-blue">Simpan rak</button>
            <a href="{{ route('raks.index') }}" class="btn-outline" style="padding:10px 16px; font-size:14px;">Kembali</a>
        </div>
    </form>
</div>
@endsection