@extends('layouts.account')
@section('title', 'Profil Saya')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Profil Saya</h1>
    <p class="page-sub">Kelola informasi akun dan keamanan password Anda.</p>
  </div>
</div>

{{-- Quick Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;">
  <div class="card" style="margin-bottom:0;padding:16px 18px;">
    <div style="font-size:12px;font-weight:600;color:#6b7280;">Total Reservasi</div>
    <div style="font-size:24px;font-weight:800;color:#111827;margin-top:4px;">{{ $stats['reservations'] }}</div>
  </div>
  <div class="card" style="margin-bottom:0;padding:16px 18px;">
    <div style="font-size:12px;font-weight:600;color:#6b7280;">Lokasi Favorit</div>
    <div style="font-size:24px;font-weight:800;color:#111827;margin-top:4px;">{{ $stats['favorites'] }}</div>
  </div>
  <div class="card" style="margin-bottom:0;padding:16px 18px;">
    <div style="font-size:12px;font-weight:600;color:#6b7280;">Kendaraan Tersimpan</div>
    <div style="font-size:24px;font-weight:800;color:#111827;margin-top:4px;">{{ $stats['vehicles'] }}</div>
  </div>
</div>

<form action="{{ route('account.profile.update') }}" method="POST" class="card">
  @csrf
  <h2 class="card-title">Informasi Pribadi</h2>

  <div class="form-grid">
    <div class="f-group">
      <label for="p_name">Nama Lengkap</label>
      <input type="text" id="p_name" name="name" value="{{ old('name', $user->name) }}" required/>
      @error('name')<span class="f-err">{{ $message }}</span>@enderror
    </div>

    <div class="f-group">
      <label for="p_phone">Nomor HP / WhatsApp</label>
      <input type="text" id="p_phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812-3456-7890"/>
      @error('phone')<span class="f-err">{{ $message }}</span>@enderror
    </div>
  </div>

  <div class="f-group">
    <label for="p_email">Alamat Email</label>
    <input type="email" id="p_email" name="email" value="{{ old('email', $user->email) }}" required/>
    @error('email')<span class="f-err">{{ $message }}</span>@enderror
  </div>

  <div style="height:1px;background:#f3f4f6;margin:18px 0;"></div>

  <h2 class="card-title" style="margin-bottom:6px;">Ubah Password <span style="font-size:12px;font-weight:500;color:#6b7280;">(opsional)</span></h2>
  <p style="font-size:12.5px;color:#6b7280;margin-bottom:14px;">Kosongkan jika tidak ingin mengganti password saat ini.</p>

  <div class="form-grid">
    <div class="f-group">
      <label for="p_pw">Password Baru</label>
      <input type="password" id="p_pw" name="new_password" placeholder="Minimal 6 karakter"/>
      @error('new_password')<span class="f-err">{{ $message }}</span>@enderror
    </div>

    <div class="f-group">
      <label for="p_pw2">Konfirmasi Password Baru</label>
      <input type="password" id="p_pw2" name="new_password_confirmation" placeholder="Ulangi password baru"/>
    </div>
  </div>

  <div style="display:flex;justify-content:flex-end;margin-top:6px;">
    <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
  </div>
</form>
@endsection
