@extends('layouts.app')

@section('title', 'Daftar Armada - Sistem Informasi Inventaris')

@section('content')
<div class="content-card">
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar armada</h1>
            <p class="page-subtitle">Data kendaraan logistik yang beroperasi di gudang.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <button onclick="document.getElementById('formTambahArmada').style.display='block'" class="btn-primary-blue">
                Tambah armada
            </button>
        @endif
    </div>

    @if(auth()->user()->role === 'admin')
    <div id="formTambahArmada" style="display:none; background:#f9fafb; padding:18px; border-radius:10px; margin-bottom:22px; border:1px solid #e5e7eb;">
        <form action="{{ route('armada.store') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:12px; align-items:end;">
            @csrf
            <div>
                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Nomor Seri</label>
                <input type="text" name="nomor_seri" placeholder="D-1234-ABC" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
            </div>
            <div>
                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Jenis</label>
                <select name="jenis" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                    <option value="Truk Box">Truk Box</option>
                    <option value="Pickup">Pickup</option>
                    <option value="Van">Van</option>
                    <option value="Forklift">Forklift</option>
                </select>
            </div>
            <div>
                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Merk</label>
                <input type="text" name="merk" placeholder="Mitsubishi" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
            </div>
            <div>
                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Kondisi</label>
                <select name="kondisi" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                    <option value="Baik">Baik</option>
                    <option value="Perlu Servis">Perlu Servis</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>
            <div>
                <label style="font-size:12px; font-weight:600; display:block; margin-bottom:4px;">Status</label>
                <select name="status" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Beroperasi">Beroperasi</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn-primary-blue">Simpan</button>
                <button type="button" onclick="document.getElementById('formTambahArmada').style.display='none'" class="btn-outline">Batal</button>
            </div>
        </form>
    </div>
    @endif

    <table class="table-clean">
        <thead>
            <tr>
                <th>Nomor Seri</th>
                <th>Jenis</th>
                <th>Merk</th>
                <th>Kondisi</th>
                <th>Status</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($armadas as $item)
            <tr>
                <td><strong>{{ $item->nomor_seri }}</strong></td>
                <td>{{ $item->jenis }}</td>
                <td>{{ $item->merk }}</td>
                <td>{{ $item->kondisi }}</td>
                <td><span class="pill-badge">{{ $item->status }}</span></td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <form action="{{ route('armada.destroy', $item->nomor_seri) }}" method="POST" onsubmit="return confirm('Hapus armada ini?')" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger-sm">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" style="text-align:center; color:#9ca3af; padding:24px;">Belum ada data armada.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection