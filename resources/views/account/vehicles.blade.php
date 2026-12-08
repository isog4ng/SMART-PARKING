@extends('layouts.account')
@section('title', 'Kendaraan Saya')

@section('content')
<div class="page-head">
  <div>
    <h1 class="page-title">Kendaraan Saya</h1>
    <p class="page-sub">Simpan plat nomor kendaraan Anda — kendaraan utama otomatis terisi saat reservasi parkir.</p>
  </div>
</div>

{{-- Vehicle List --}}
@if($vehicles->isEmpty())
  <div class="empty-box" style="margin-bottom:20px;">
    <h3>Belum ada kendaraan tersimpan</h3>
    <p>Daftarkan mobil atau motor Anda agar tidak perlu mengetik plat nomor berulang kali.</p>
  </div>
@else
  <div style="margin-bottom:20px;">
    @foreach($vehicles as $v)
      <div class="card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:16px 20px;">
        <div style="display:flex;align-items:center;gap:14px;">
          <div style="padding:8px 14px;border-radius:8px;background:#111827;color:#fff;font-weight:800;font-size:14px;letter-spacing:1px;border:2px solid #374151;flex-shrink:0;">
            {{ $v->plate_number }}
          </div>
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span style="font-size:15px;font-weight:700;color:#111827;">{{ $v->brand_model ?: $v->vehicle_type }}</span>
              <span class="badge badge-gray">{{ $v->vehicle_type }}</span>
              @if($v->is_default)
                <span class="badge badge-blue">Kendaraan Utama</span>
              @endif
            </div>
            @if($v->color)
              <div style="font-size:12.5px;color:#6b7280;margin-top:3px;">Warna: {{ $v->color }}</div>
            @endif
          </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px;">
          @if(! $v->is_default)
            <form action="{{ route('account.vehicles.default', $v->id) }}" method="POST" style="margin:0">
              @csrf
              <button type="submit" class="btn btn-soft btn-sm">Jadikan Utama</button>
            </form>
          @endif
          <form action="{{ route('account.vehicles.destroy', $v->id) }}" method="POST" style="margin:0"
                onsubmit="return confirm('Hapus kendaraan {{ $v->plate_number }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endif

{{-- Add Vehicle Form --}}
<form action="{{ route('account.vehicles.store') }}" method="POST" class="card">
  @csrf
  <h2 class="card-title">Tambah Kendaraan Baru</h2>

  <div class="form-grid">
    <div class="f-group">
      <label for="v_plate">Nomor Polisi (Plat Nomor)</label>
      <input type="text" id="v_plate" name="plate_number" value="{{ old('plate_number') }}"
             placeholder="Contoh: L 1234 AB" required
             style="text-transform:uppercase;font-weight:700;letter-spacing:.6px;"/>
      @error('plate_number')<span class="f-err">{{ $message }}</span>@enderror
    </div>

    <div class="f-group">
      <label for="v_type">Jenis Kendaraan</label>
      <select id="v_type" name="vehicle_type" required>
        <option value="Mobil">Mobil</option>
        <option value="SUV / MPV">SUV / MPV</option>
        <option value="Motor">Motor</option>
      </select>
    </div>
  </div>

  <div class="form-grid">
    <div class="f-group">
      <label for="v_brand">Merek & Tipe <span style="font-weight:400;color:#9ca3af;">(opsional)</span></label>
      <input type="text" id="v_brand" name="brand_model" value="{{ old('brand_model') }}" placeholder="Contoh: Honda Brio, Toyota Innova, Vario 160"/>
    </div>

    <div class="f-group">
      <label for="v_color">Warna <span style="font-weight:400;color:#9ca3af;">(opsional)</span></label>
      <input type="text" id="v_color" name="color" value="{{ old('color') }}" placeholder="Contoh: Hitam Metalik, Putih"/>
    </div>
  </div>

  <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#374151;margin-bottom:16px;cursor:pointer;">
    <input type="checkbox" name="is_default" value="1" style="width:16px;height:16px;accent-color:#2563eb;"/>
    Jadikan sebagai kendaraan utama
  </label>

  <button type="submit" class="btn btn-dark">+ Simpan Kendaraan</button>
</form>
@endsection
