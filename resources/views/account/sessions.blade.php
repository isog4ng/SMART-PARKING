@extends('layouts.account')
@section('title', 'Sesi Parkir')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Sesi Parkir</h1>
    <p class="page-sub">Kelola reservasi parkir harian aktif dan riwayat parkir Anda.</p>
  </div>
  <a href="{{ route('parking.search') }}" class="btn btn-blue">+ Reservasi Baru</a>
</div>

{{-- Filter Tabs --}}
<div style="display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap;">
  <a href="{{ route('account.sessions', ['status' => 'all']) }}"
     class="btn btn-sm {{ $filter === 'all' ? 'btn-dark' : 'btn-soft' }}">
    Semua ({{ $counts['all'] }})
  </a>
  <a href="{{ route('account.sessions', ['status' => 'active']) }}"
     class="btn btn-sm {{ $filter === 'active' ? 'btn-dark' : 'btn-soft' }}">
    Aktif ({{ $counts['active'] }})
  </a>
  <a href="{{ route('account.sessions', ['status' => 'cancelled']) }}"
     class="btn btn-sm {{ $filter === 'cancelled' ? 'btn-dark' : 'btn-soft' }}">
    Dibatalkan ({{ $counts['cancelled'] }})
  </a>
</div>

@if($sessions->isEmpty())
  <div class="empty-box">
    <h3>Belum ada sesi parkir</h3>
    <p>Reservasi tempat parkir di sekitar Surabaya & Sidoarjo untuk langsung muncul di sini.</p>
    <a href="{{ route('parking.search') }}" class="btn btn-dark">Cari Lokasi Parkir</a>
  </div>
@else
  @foreach($sessions as $s)
    <div class="card">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap;">
        <div>
          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
            <span class="badge {{ $s->status === 'active' ? 'badge-green' : 'badge-red' }}">
              {{ $s->status === 'active' ? 'Aktif' : 'Dibatalkan' }}
            </span>
            <span class="badge badge-gray">{{ $s->booking_code }}</span>
            @if($s->slot_code)
              <span class="badge badge-blue">{{ $s->area }} • Slot {{ $s->slot_code }}</span>
            @endif
          </div>
          <h3 style="font-size:16px;font-weight:800;color:#111827;">{{ $s->parking_lot_name }}</h3>
          <p style="font-size:13px;color:#6b7280;margin-top:3px;">{{ $s->entrance }}</p>
          <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:10px;font-size:12.5px;color:#374151;">
            <span>🚘 <b>{{ $s->plate_number }}</b> ({{ $s->vehicle_type }})</span>
            <span>⏱ {{ $s->duration_label }}</span>
            @if($s->check_in)
              <span>📅 {{ $s->check_in->format('d M Y, H:i') }}</span>
            @endif
            <span>💳 {{ $s->payment_method }}</span>
          </div>
        </div>

        <div style="text-align:right;">
          <div style="font-size:18px;font-weight:800;color:#111827;">Rp{{ number_format($s->total_price, 0, ',', '.') }}</div>
          <div style="font-size:11.5px;color:#6b7280;margin-top:2px;">Termasuk biaya layanan</div>
        </div>
      </div>

      <div style="display:flex;align-items:center;justify-content:flex-end;gap:8px;margin-top:14px;padding-top:12px;border-top:1px solid #f3f4f6;flex-wrap:wrap;">
        <a href="{{ route('parking.detail', ['id' => $s->parking_lot_id]) }}" class="btn btn-soft btn-sm">Lihat Area Slot</a>
        @if($s->status === 'active')
          <button type="button" class="btn btn-dark btn-sm"
            onclick="openQr('{{ $s->booking_code }}','{{ addslashes($s->parking_lot_name) }}','{{ $s->slot_code }}','{{ $s->plate_number }}')">
            Tampilkan E-Tiket QR
          </button>
          <form action="{{ route('account.sessions.cancel', $s->booking_code) }}" method="POST" style="margin:0"
                onsubmit="return confirm('Batalkan reservasi {{ $s->booking_code }}?')">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
          </form>
        @endif
      </div>
    </div>
  @endforeach
@endif

{{-- QR Ticket Modal --}}
<div class="modal-bg" id="qrModal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-card" style="text-align:center;">
    <h3 style="font-size:18px;font-weight:800;margin-bottom:4px;">E-Tiket Parkir</h3>
    <p id="qrLot" style="font-size:12.5px;color:#6b7280;margin-bottom:12px;"></p>
    <div id="qrCodeBadge" class="badge badge-green" style="font-size:14px;padding:6px 14px;margin-bottom:14px;"></div>
    <div style="width:140px;height:140px;margin:0 auto 14px;padding:10px;border:1px solid #e5e7eb;border-radius:12px;">
      <svg viewBox="0 0 100 100" width="100%" height="100%" fill="#111827">
        <rect x="6" y="6" width="26" height="26" rx="3" fill="none" stroke="#111827" stroke-width="6"/><rect x="13" y="13" width="12" height="12"/>
        <rect x="68" y="6" width="26" height="26" rx="3" fill="none" stroke="#111827" stroke-width="6"/><rect x="75" y="13" width="12" height="12"/>
        <rect x="6" y="68" width="26" height="26" rx="3" fill="none" stroke="#111827" stroke-width="6"/><rect x="13" y="75" width="12" height="12"/>
        <rect x="42" y="10" width="8" height="8"/><rect x="54" y="18" width="8" height="8"/><rect x="42" y="30" width="16" height="8"/>
        <rect x="10" y="42" width="14" height="8"/><rect x="30" y="44" width="12" height="12"/><rect x="50" y="46" width="10" height="10"/>
        <rect x="68" y="42" width="24" height="8"/><rect x="44" y="64" width="12" height="12"/><rect x="64" y="64" width="14" height="8"/>
        <rect x="82" y="68" width="10" height="22"/><rect x="44" y="84" width="28" height="8"/>
      </svg>
    </div>
    <p id="qrMeta" style="font-size:13px;color:#374151;margin-bottom:16px;"></p>
    <button type="button" class="btn btn-dark" style="width:100%;" onclick="document.getElementById('qrModal').classList.remove('open')">Tutup</button>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openQr(code, lot, slot, plate) {
  document.getElementById('qrCodeBadge').textContent = code;
  document.getElementById('qrLot').textContent = lot;
  document.getElementById('qrMeta').textContent = (slot ? `Slot ${slot} • ` : '') + `Plat ${plate}`;
  document.getElementById('qrModal').classList.add('open');
}
</script>
@endpush
