@extends('layouts.account')
@section('title', 'Metode Pembayaran')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Metode Pembayaran</h1>
    <p class="page-sub">Simpan e-wallet, kartu, atau rekening untuk checkout reservasi lebih cepat.</p>
  </div>
</div>

{{-- Saved Payment Methods --}}
@if($methods->isEmpty())
  <div class="empty-box" style="margin-bottom:20px;">
    <h3>Belum ada metode pembayaran tersimpan</h3>
    <p>Tambahkan QRIS, GoPay, OVO, DANA, Virtual Account, atau kartu debit/kredit di bawah ini.</p>
  </div>
@else
  <div style="margin-bottom:20px;">
    @foreach($methods as $m)
      <div class="card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:16px 20px;">
        <div style="display:flex;align-items:center;gap:14px;">
          <div style="width:44px;height:44px;border-radius:11px;background:{{ $m->is_default ? '#eff6ff' : '#f3f4f6' }};color:{{ $m->is_default ? '#2563eb' : '#4b5563' }};display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0;">
            {{ strtoupper(substr($m->provider, 0, 3)) }}
          </div>
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span style="font-size:15px;font-weight:700;color:#111827;">{{ $m->provider }}</span>
              <span class="badge badge-gray">{{ $m->type }}</span>
              @if($m->is_default)
                <span class="badge badge-blue">Utama</span>
              @endif
            </div>
            <div style="font-size:13px;color:#6b7280;margin-top:3px;">
              {{ $m->label }} • <b style="color:#374151;">{{ $m->account_number }}</b>
            </div>
          </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px;">
          @if(! $m->is_default)
            <form action="{{ route('account.payments.default', $m->id) }}" method="POST" style="margin:0">
              @csrf
              <button type="submit" class="btn btn-soft btn-sm">Jadikan Utama</button>
            </form>
          @endif
          <form action="{{ route('account.payments.destroy', $m->id) }}" method="POST" style="margin:0"
                onsubmit="return confirm('Hapus metode pembayaran {{ $m->provider }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endif

{{-- Add Payment Form --}}
<form action="{{ route('account.payments.store') }}" method="POST" class="card">
  @csrf
  <h2 class="card-title">Tambah Metode Pembayaran Baru</h2>

  <div class="form-grid">
    <div class="f-group">
      <label for="pm_type">Tipe Pembayaran</label>
      <select id="pm_type" name="type" required>
        <option value="E-Wallet">E-Wallet</option>
        <option value="QRIS">QRIS</option>
        <option value="Virtual Account">Virtual Account</option>
        <option value="Kartu Debit / Kredit">Kartu Debit / Kredit</option>
      </select>
    </div>

    <div class="f-group">
      <label for="pm_provider">Penyedia / Bank</label>
      <select id="pm_provider" name="provider" required>
        <option value="GoPay">GoPay</option>
        <option value="OVO">OVO</option>
        <option value="DANA">DANA</option>
        <option value="ShopeePay">ShopeePay</option>
        <option value="QRIS Instan">QRIS Instan</option>
        <option value="BCA">BCA</option>
        <option value="Mandiri">Mandiri</option>
        <option value="BRI">BRI</option>
        <option value="BNI">BNI</option>
        <option value="Visa / Mastercard">Visa / Mastercard</option>
      </select>
      @error('provider')<span class="f-err">{{ $message }}</span>@enderror
    </div>
  </div>

  <div class="form-grid">
    <div class="f-group">
      <label for="pm_label">Nama Pemilik / Label</label>
      <input type="text" id="pm_label" name="label" value="{{ old('label', Auth::user()->name) }}" placeholder="Nama akun / pemilik kartu" required/>
      @error('label')<span class="f-err">{{ $message }}</span>@enderror
    </div>

    <div class="f-group">
      <label for="pm_number">Nomor HP / Rekening / 4 Digit Terakhir Kartu</label>
      <input type="text" id="pm_number" name="account_number" value="{{ old('account_number') }}" placeholder="Contoh: 0812-3456-7890 atau •••• 4242" required/>
      @error('account_number')<span class="f-err">{{ $message }}</span>@enderror
    </div>
  </div>

  <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#374151;margin-bottom:16px;cursor:pointer;">
    <input type="checkbox" name="is_default" value="1" style="width:16px;height:16px;accent-color:#2563eb;"/>
    Jadikan sebagai metode pembayaran utama
  </label>

  <button type="submit" class="btn btn-dark">+ Simpan Metode Pembayaran</button>
</form>
@endsection
