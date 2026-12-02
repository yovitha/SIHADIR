@extends('layouts.app')

@section('judul', 'Isi Absen Kegiatan')
@section('remah', 'Masukkan kode kegiatan untuk melakukan presensi')

@section('konten')
<div style="display: flex; justify-content: center; align-items: center; min-height: 60vh;">
    <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); width: 100%; max-width: 600px;">
        <h3 style="margin-bottom: 10px; font-weight: bold;">Form Presensi Kegiatan</h3>
        <p style="color: #666; margin-bottom: 20px;">Silakan masukkan kode atau token kegiatan yang diberikan oleh penyelenggara untuk mencatat kehadiran Anda.</p>

        <form action="{{ route('presensi.kode') }}" method="GET">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Kode / Token Kegiatan</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: T4YB9XNKN3" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: #0b4f34; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">Lanjutkan ke Absensi</button>
        </form>
    </div>
</div>
@endsection
