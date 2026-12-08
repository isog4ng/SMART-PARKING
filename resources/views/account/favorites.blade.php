@extends('layouts.account')
@section('title', 'Favorit')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Lokasi Favorit</h1>
    <p class="page-sub">Akses cepat ke gedung parkir yang sering Anda kunjungi.</p>
  </div>
  <a href="{{ route('parking.search') }}" class="btn btn-soft">Jelajahi Peta</a>
</div>

@if($favoriteLots->isEmpty())
  <div class="empty-box" style="margin-bottom:22px;">
    <h3>Belum ada lokasi favorit</h3>
    <p>Klik ikon ❤️ di halaman peta atau tambahkan dari rekomendasi populer di bawah.</p>
    <a href="{{ route('parking.search') }}" class="btn btn-dark">Cari Lokasi Parkir</a>
  </div>
@else
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:14px;margin-bottom:24px;">
    @foreach($favoriteLots as $lot)
      <div class="card" style="margin-bottom:0;padding:16px;">
        <div style="display:flex;gap:12px;align-items:flex-start;">
          <img src="{{ $lot['photo'] }}" alt="{{ $lot['name'] }}" style="width:76px;height:70px;border-radius:9px;object-fit:cover;flex-shrink:0;"/>
          <div style="flex:1;min-width:0;">
            <div style="font-size:13.5px;font-weight:800;line-height:1.3;">{{ $lot['name'] }}</div>
            <div style="font-size:12px;color:#6b7280;margin-top:3px;">{{ $lot['entrance'] }}</div>
            <div style="font-size:12px;color:#111827;font-weight:700;margin-top:6px;">
              Rp{{ number_format($lot['hourly'], 0, ',', '.') }}/jam • Rp{{ number_format($lot['monthly'], 0, ',', '.') }}/bln
            </div>
          </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:14px;padding-top:12px;border-top:1px solid #f3f4f6;">
          <form action="{{ route('account.favorites.toggle') }}" method="POST" style="margin:0">
            @csrf
            <input type="hidden" name="parking_lot_id" value="{{ $lot['id'] }}"/>
            <button type="submit" class="btn btn-danger btn-sm">♥ Hapus</button>
          </form>
          <div style="display:flex;gap:6px;">
            <a href="{{ route('parking.search', ['q' => $lot['name']]) }}" class="btn btn-soft btn-sm">Peta</a>
            <a href="{{ route('parking.detail', ['id' => $lot['id']]) }}" class="btn btn-dark btn-sm">Pilih Slot</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif

@if($suggestions->isNotEmpty())
  <h2 style="font-size:16px;font-weight:800;margin-bottom:12px;">Tambahkan Lokasi Populer</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:12px;">
    @foreach($suggestions as $lot)
      <div class="card" style="margin-bottom:0;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <div style="min-width:0;">
          <div style="font-size:13px;font-weight:700;color:#111827;">{{ $lot['name'] }}</div>
          <div style="font-size:11.5px;color:#6b7280;margin-top:2px;">Rp{{ number_format($lot['hourly'], 0, ',', '.') }}/jam • {{ $lot['hours'] }}</div>
        </div>
        <form action="{{ route('account.favorites.toggle') }}" method="POST" style="margin:0;flex-shrink:0;">
          @csrf
          <input type="hidden" name="parking_lot_id" value="{{ $lot['id'] }}"/>
          <button type="submit" class="btn btn-soft btn-sm">♡ Simpan</button>
        </form>
      </div>
    @endforeach
  </div>
@endif
@endsection
