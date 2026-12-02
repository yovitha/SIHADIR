@extends('layouts.app')

@section('judul', 'Isi Absen Kegiatan')
@section('remah', 'Masukkan kode kegiatan untuk melakukan presensi')

@section('konten')
<div style="max-width: 600px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <h2 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 10px;">Form Presensi Kegiatan</h2>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 25px;">Silakan masukkan kode atau token kegiatan yang diberikan oleh penyelenggara untuk mencatat kehadiran Anda.</p>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('pegawai.absen.proses') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; font-size: 14px; color: #334155; margin-bottom: 8px;">Kode / Token Kegiatan</label>
            <input type="text" name="kode" placeholder="Contoh: KGT-XXXXX" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px;" required autofocus>
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: #0f4c4a; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer;">
            Lanjutkan ke Absensi
        </button>
    </form>
</div>
@endsection
