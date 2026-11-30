@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi Inventaris')

@section('content')
<div class="content-card">
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard Inventaris</h1>
            <p class="page-subtitle">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Anda masuk sebagai
                <span class="pill-badge pill-blue">{{ strtoupper(auth()->user()->role) }}</span>
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin-top: 12px;">
        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
            <h3 style="margin: 0 0 6px; font-size: 18px; color: #111827;">Katalog Barang</h3>
            <p style="margin: 0 0 18px; font-size: 13px; color: #6b7280;">Kelola stok, kategori, dan data barang masuk gudang.</p>
            <a href="{{ route('barangs.index') }}" class="btn-primary-blue">Buka Modul Barang</a>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
            <h3 style="margin: 0 0 6px; font-size: 18px; color: #111827;">Zonasi & Rak</h3>
            <p style="margin: 0 0 18px; font-size: 13px; color: #6b7280;">Atur lokasi penyimpanan, kode rak, dan kapasitas zona.</p>
            <a href="{{ route('raks.index') }}" class="btn-primary-blue">Buka Modul Rak</a>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
            <h3 style="margin: 0 0 6px; font-size: 18px; color: #111827;">Daftar Supplier</h3>
            <p style="margin: 0 0 18px; font-size: 13px; color: #6b7280;">Data vendor pemasok barang yang bekerja sama dengan perusahaan.</p>
            <a href="{{ route('vendors.index') }}" class="btn-primary-blue">Buka Modul Vendor</a>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
            <h3 style="margin: 0 0 6px; font-size: 18px; color: #111827;">Armada Logistik</h3>
            <p style="margin: 0 0 18px; font-size: 13px; color: #6b7280;">Monitoring kendaraan operasional, kondisi, dan status armada.</p>
            <a href="{{ route('armada.index') }}" class="btn-primary-blue">Buka Modul Armada</a>
        </div>
    </div>
</div>
@endsection