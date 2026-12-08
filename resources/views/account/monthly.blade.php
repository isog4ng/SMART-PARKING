@extends('layouts.account')
@section('title', 'Parkir Bulanan')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Parkir Bulanan</h1>
    <p class="page-sub">Kelola langganan parkir bulanan aktif Anda atau mulai langganan baru.</p>
  </div>
  <a href="{{ route('parking.search', ['mode' => 'bulanan']) }}" class="btn btn-blue">+ Langganan Bulanan</a>
</div>

@if($passes->isEmpty())
  <div class="empty-box" style="margin-bottom:22px;">
    <h3>Belum ada langganan parkir bulanan</h3>
    <p>Hemat hingga 40% dengan paket parkir bulanan akses keluar-masuk bebas di gedung favorit Anda.</p>
    <a href="{{ route('parking.search', ['mode' => 'bulanan']) }}" class="btn btn-dark">Cari Paket Bulanan</a>
  </div>
@else
  @foreach($passes as $p)
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;">
        <div>
          <div style="display:flex;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
            <span class="badge {{ $p->status === 'active' ? 'badge-green' : 'badge-red' }}">
              {{ $p->status === 'active' ? 'Langganan Aktif' : 'Dibatalkan' }}
            </span>
            <span class="badge badge-gray">{{ $p->booking_code }}</span>
            @if($p->slot_code)
              <span class="badge badge-blue">Slot Tetap {{ $p->slot_code }}</span>
            @endif
          </div>
          <h3 style="font-size:16px;font-weight:800;">{{ $p->parking_lot_name }}</h3>
          <p style="font-size:13px;color:#6b7280;margin-top:3px;">{{ $p->entrance }}</p>
          <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:10px;font-size:12.5px;color:#374151;">
            <span>🚘 <b>{{ $p->plate_number }}</b> ({{ $p->vehicle_type }})</span>
            @if($p->check_in && $p->check_out)
              <span>📅 Berlaku {{ $p->check_in->format('d M Y') }} – {{ $p->check_out->format('d M Y') }}</span>
            @endif
          </div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:18px;font-weight:800;">Rp{{ number_format($p->total_price, 0, ',', '.') }}</div>
          <div style="font-size:11.5px;color:#6b7280;">Per 30 hari</div>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px;padding-top:12px;border-top:1px solid #f3f4f6;">
        <a href="{{ route('parking.detail', ['id' => $p->parking_lot_id, 'mode' => 'bulanan']) }}" class="btn btn-soft btn-sm">Lihat Area Parkir</a>
        @if($p->status === 'active')
          <form action="{{ route('account.sessions.cancel', $p->booking_code) }}" method="POST" style="margin:0"
                onsubmit="return confirm('Batalkan langganan bulanan {{ $p->booking_code }}?')">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Batalkan Langganan</button>
          </form>
        @endif
      </div>
    </div>
  @endforeach
@endif

{{-- Recommended Monthly Lots --}}
<h2 style="font-size:16px;font-weight:800;margin:22px 0 12px;">Rekomendasi Parkir Bulanan Surabaya</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:14px;">
  @foreach($recommended as $lot)
    <div class="card" style="margin-bottom:0;padding:16px;">
      <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px;">
        <img src="{{ $lot['photo'] }}" alt="{{ $lot['name'] }}" style="width:64px;height:60px;border-radius:8px;object-fit:cover;flex-shrink:0;"/>
        <div style="min-width:0;">
          <div style="font-size:13.5px;font-weight:700;color:#111827;line-height:1.3;">{{ $lot['name'] }}</div>
          <div style="font-size:12px;color:#6b7280;margin-top:2px;">{{ $lot['hours'] }}</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid #f3f4f6;">
        <div>
          <div style="font-size:15px;font-weight:800;">Rp{{ number_format($lot['monthly'], 0, ',', '.') }}</div>
          <div style="font-size:11px;color:#6b7280;">per bulan</div>
        </div>
        <a href="{{ route('parking.detail', ['id' => $lot['id'], 'mode' => 'bulanan']) }}" class="btn btn-dark btn-sm">Pilih Slot</a>
      </div>
    </div>
  @endforeach
</div>
@endsection
