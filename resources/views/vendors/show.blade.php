@extends('layouts.app')

@section('title', 'Detail Vendor - Sistem Informasi Inventaris')

@section('content')
<div class="content-card" style="max-width: 640px; margin: 0 auto;">
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail supplier</h1>
            <p class="page-subtitle">Informasi lengkap vendor yang terdaftar di sistem.</p>
        </div>
        <span class="pill-badge {{ $vendor->status == 'Aktif' ? 'pill-blue' : '' }}">
            {{ $vendor->status }}
        </span>
    </div>

    <table class="table-clean" style="margin-bottom: 24px;">
        <tbody>
            <tr>
                <th style="width: 180px;">Kode Vendor</th>
                <td><strong>{{ $vendor->kode }}</strong></td>
            </tr>
            <tr>
                <th>Nama Vendor</th>
                <td>{{ $vendor->nama }}</td>
            </tr>
            <tr>
                <th>Kota</th>
                <td>{{ $vendor->kota }}</td>
            </tr>
            <tr>
                <th>Penanggung Jawab (PIC)</th>
                <td>{{ $vendor->pic }}</td>
            </tr>
        </tbody>
    </table>

    <div style="display:flex; gap:10px; align-items:center;">
        <a href="{{ route('vendors.index') }}" class="btn-outline" style="padding:10px 16px; font-size:14px;">Kembali</a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('vendors.edit', $vendor) }}" class="btn-primary-blue">Edit vendor</a>
        @endif
    </div>
</div>
@endsection