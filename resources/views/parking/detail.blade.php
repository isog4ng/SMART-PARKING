<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Area Parkir – {{ $lot['name'] }} | SmartParking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      min-height: 100%;
      font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
      font-size: 14px;
      color: #ffffff;
      background: #090d16;
      -webkit-font-smoothing: antialiased;
    }

    /* ══════════════════════════════════════════
       FULL-SCREEN GARAGE BACKGROUND
    ══════════════════════════════════════════ */
    .bg-layer {
      position: fixed; inset: 0; z-index: 0;
      background:
        url('https://images.unsplash.com/photo-1573348722427-f1d6819fdf98?w=1800&q=90')
        center / cover no-repeat;
      transform: scale(1.02);
    }
    .bg-overlay {
      position: fixed; inset: 0; z-index: 1;
      background: linear-gradient(
        to bottom,
        rgba(6, 9, 16, 0.88) 0%,
        rgba(6, 9, 16, 0.68) 42%,
        rgba(6, 9, 16, 0.78) 100%
      );
    }

    .page-wrap {
      position: relative; z-index: 5;
      min-height: 100vh;
      display: flex; flex-direction: column;
    }

    /* ══════════════════════════════════════════
       NAVBAR
    ══════════════════════════════════════════ */
    .navbar {
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 48px;
      gap: 20px;
    }
    .nav-logo {
      display: flex; align-items: center; gap: 11px;
      text-decoration: none; color: #fff; flex-shrink: 0;
    }
    .nav-logo .logo-box {
      width: 40px; height: 40px; border-radius: 11px;
      background: #fff;
      display: flex; align-items: center; justify-content: center;
      padding: 6px;
      box-shadow: 0 2px 14px rgba(0,0,0,.35);
    }
    .nav-logo .logo-box img { width: 100%; height: 100%; object-fit: contain; }
    .nav-logo span { font-size: 19px; font-weight: 800; letter-spacing: -.3px; }

    .nav-links {
      display: flex; align-items: center; gap: 28px; list-style: none;
    }
    .nav-links a {
      color: rgba(255,255,255,.82);
      font-size: 14px; font-weight: 500;
      text-decoration: none;
      transition: color .15s;
    }
    .nav-links a:hover,
    .nav-links a.active { color: #fff; }

    /* User Pill (Right) */
    .user-wrap { position: relative; flex-shrink: 0; }
    .user-pill {
      display: flex; align-items: center; gap: 10px;
      background: rgba(255,255,255,.07);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 12px;
      padding: 6px 14px 6px 8px;
      color: #fff; font-size: 13.5px; font-weight: 600;
      cursor: pointer; font-family: inherit;
      transition: background .15s, border-color .15s;
    }
    .user-pill:hover {
      background: rgba(255,255,255,.13);
      border-color: rgba(255,255,255,.28);
    }
    .avatar-circle {
      width: 28px; height: 28px; border-radius: 50%;
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      display: flex; align-items: center; justify-content: center;
      font-size: 12px; font-weight: 800; color: #fff;
    }
    .acc-dd {
      display: none;
      position: absolute; top: calc(100% + 10px); right: 0;
      background: #fff; color: #111827;
      border-radius: 12px; min-width: 215px;
      box-shadow: 0 12px 40px rgba(0,0,0,.35);
      overflow: hidden; z-index: 100;
    }
    .acc-dd.open { display: block; }
    .acc-item {
      display: flex; align-items: center; gap: 10px;
      padding: 11px 16px; font-size: 13.5px; font-weight: 500;
      color: #111827; text-decoration: none; cursor: pointer;
      border: none; background: none; width: 100%; text-align: left;
      font-family: inherit; transition: background .12s;
    }
    .acc-item:hover { background: #f3f4f6; }
    .acc-sep { height: 1px; background: #f3f4f6; }

    /* ══════════════════════════════════════════
       MAIN CONTENT
    ══════════════════════════════════════════ */
    .main-container {
      width: 100%;
      max-width: 920px;
      margin: 4px auto 44px;
      padding: 0 24px;
      animation: fadeUp .4s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Context Header Bar */
    .lot-header {
      display: flex; align-items: flex-end; justify-content: space-between;
      flex-wrap: wrap; gap: 14px;
      margin-bottom: 14px;
      padding-bottom: 14px;
      border-bottom: 1px solid rgba(255,255,255,.1);
    }
    .back-link {
      display: inline-flex; align-items: center; gap: 6px;
      color: #93c5fd; font-size: 12.5px; font-weight: 600;
      text-decoration: none; margin-bottom: 6px;
      transition: color .15s;
    }
    .back-link:hover { color: #bfdbfe; }
    .lot-title {
      font-size: 20px; font-weight: 800; color: #fff;
      letter-spacing: -.3px; line-height: 1.25;
    }
    .lot-sub {
      font-size: 12.5px; color: rgba(255,255,255,.65);
      margin-top: 4px;
      display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
    }
    .lot-badge {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 4px 10px; border-radius: 20px;
      background: rgba(255,255,255,.09);
      border: 1px solid rgba(255,255,255,.14);
      font-size: 12px; font-weight: 600; color: #fff;
    }

    /* Prompt & Legend Row */
    .prompt-row {
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px;
      margin-bottom: 18px;
    }
    .prompt-text {
      font-size: 13.5px; color: rgba(255,255,255,.72);
    }
    .legend {
      display: flex; align-items: center; gap: 14px;
      font-size: 12px; color: rgba(255,255,255,.78);
    }
    .legend-item { display: flex; align-items: center; gap: 6px; }
    .legend-swatch {
      width: 11px; height: 11px; border-radius: 3px; display: inline-block;
    }
    .sw-avail { background: #18b858; }
    .sw-sel   { background: #2563eb; }
    .sw-taken { background: #ef4444; }

    /* ══════════════════════════════════════════
       PARKING AREA SECTIONS
    ══════════════════════════════════════════ */
    .area-section {
      margin-bottom: 24px;
    }
    .area-title-row {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 10px;
    }
    .area-heading {
      display: flex; align-items: center; gap: 9px;
      font-size: 14.5px; font-weight: 700; color: #fff;
    }
    .area-dot {
      width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0;
    }
    .area-dot.north {
      background: #3b82f6;
      box-shadow: 0 0 10px rgba(59,130,246,.75);
    }
    .area-dot.south {
      background: #f97316;
      box-shadow: 0 0 10px rgba(249,115,22,.75);
    }
    .area-count {
      font-size: 12.5px; font-weight: 500; color: rgba(255,255,255,.55);
    }

    .area-box {
      background: rgba(10, 14, 24, 0.58);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.10);
      border-radius: 14px;
      padding: 16px 20px 18px;
      box-shadow: 0 10px 36px rgba(0,0,0,.35);
    }

    .row-caption {
      text-align: center;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 1px;
      color: rgba(255,255,255,.46);
      text-transform: uppercase;
      user-select: none;
    }
    .row-caption.top { margin-bottom: 10px; }
    .row-caption.bottom { margin-top: 10px; }

    .slot-row {
      display: grid;
      grid-template-columns: repeat(10, 1fr);
      gap: 9px;
    }

    .aisle {
      display: flex; align-items: center; justify-content: center;
      gap: 14px;
      margin: 14px 0;
      padding: 6px 0;
      border-top: 1px dashed rgba(255,255,255,.11);
      border-bottom: 1px dashed rgba(255,255,255,.11);
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 2.2px;
      color: rgba(255,255,255,.45);
      text-transform: uppercase;
      user-select: none;
    }

    /* Slot Tile */
    .slot-tile {
      height: 62px;
      border-radius: 9px;
      border: 1px solid rgba(255,255,255,.18);
      background: linear-gradient(180deg, #1cc45e 0%, #15a34d 100%);
      color: #fff;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 5px;
      cursor: pointer;
      font-family: inherit;
      box-shadow: 0 3px 10px rgba(0,0,0,.25), inset 0 1px 0 rgba(255,255,255,.22);
      transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
    }
    .slot-tile:hover {
      transform: translateY(-2px) scale(1.03);
      background: linear-gradient(180deg, #22d669 0%, #16b353 100%);
      box-shadow: 0 6px 18px rgba(22,196,94,.42);
      border-color: rgba(255,255,255,.45);
    }
    .slot-tile:active {
      transform: scale(.97);
    }
    .slot-tile.selected {
      background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
      border-color: #fff;
      box-shadow: 0 0 0 2px rgba(255,255,255,.8), 0 8px 20px rgba(37,99,235,.55);
    }
    .slot-tile.occupied {
      background: linear-gradient(180deg, rgba(220,38,38,.86) 0%, rgba(153,27,27,.92) 100%);
      border-color: rgba(252,165,165,.32);
      color: rgba(255,255,255,.88);
      cursor: not-allowed;
      box-shadow: 0 3px 10px rgba(0,0,0,.35);
    }
    .slot-tile.occupied:hover {
      transform: none;
      background: linear-gradient(180deg, rgba(220,38,38,.9) 0%, rgba(153,27,27,.95) 100%);
      box-shadow: 0 3px 10px rgba(0,0,0,.35);
      border-color: rgba(252,165,165,.45);
    }
    .slot-tile.booked {
      background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
      border-color: rgba(191,219,254,.8);
      box-shadow: 0 4px 14px rgba(37,99,235,.45);
      position: relative;
    }
    .slot-tile.booked:hover {
      background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
      box-shadow: 0 6px 18px rgba(37,99,235,.55);
    }
    .slot-sub {
      font-size: 9px;
      font-weight: 700;
      letter-spacing: .4px;
      text-transform: uppercase;
      opacity: .82;
      line-height: 1;
    }
    .slot-code {
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: .2px;
      line-height: 1;
    }

    /* Toast alert for occupied slot click */
    .slot-toast {
      position: fixed; bottom: 24px; left: 50%;
      transform: translateX(-50%) translateY(16px);
      background: rgba(17,24,39,.95);
      border: 1px solid rgba(239,68,68,.45);
      color: #fecaca;
      padding: 10px 18px; border-radius: 10px;
      font-size: 13px; font-weight: 600;
      box-shadow: 0 10px 30px rgba(0,0,0,.4);
      opacity: 0; pointer-events: none; z-index: 2500;
      transition: opacity .2s ease, transform .2s ease;
    }
    .slot-toast.show {
      opacity: 1; transform: translateX(-50%) translateY(0);
    }

    /* ══════════════════════════════════════════
       RESERVATION / TICKET MODAL
    ══════════════════════════════════════════ */
    .modal-backdrop {
      display: none;
      position: fixed; inset: 0; z-index: 2000;
      background: rgba(6, 9, 16, 0.72);
      backdrop-filter: blur(6px);
      align-items: center; justify-content: center;
      padding: 20px;
    }
    .modal-backdrop.open { display: flex; }
    .modal-card {
      background: #fff; color: #111827;
      border-radius: 16px;
      width: 100%; max-width: 470px;
      max-height: 92vh; overflow-y: auto;
      box-shadow: 0 24px 64px rgba(0,0,0,.45);
      animation: modalIn .2s ease;
    }
    @keyframes modalIn {
      from { opacity: 0; transform: translateY(14px) scale(.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .modal-head {
      padding: 18px 22px;
      border-bottom: 1px solid #e5e7eb;
      display: flex; align-items: center; justify-content: space-between;
      gap: 12px;
    }
    .slot-pill-tag {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 10px; border-radius: 20px;
      background: #dcfce7; color: #166534;
      font-size: 12px; font-weight: 700; margin-bottom: 4px;
    }
    .modal-close {
      border: none; background: #f3f4f6; color: #111827;
      width: 32px; height: 32px; border-radius: 50%;
      font-size: 18px; cursor: pointer; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
    }
    .modal-close:hover { background: #e5e7eb; }
    .modal-body { padding: 20px 22px 24px; }

    .f-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .f-grp { display: flex; flex-direction: column; gap: 5px; margin-bottom: 13px; }
    .f-grp label { font-size: 12px; font-weight: 600; color: #374151; }
    .f-grp input, .f-grp select {
      padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 8px;
      font-size: 13.5px; font-family: inherit; color: #111827; outline: none;
      width: 100%;
    }
    .f-grp input:focus, .f-grp select:focus {
      border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }

    .sum-box {
      background: #f9fafb; border: 1px solid #e5e7eb;
      border-radius: 10px; padding: 13px 14px; margin-bottom: 16px;
    }
    .sum-row {
      display: flex; justify-content: space-between; gap: 10px;
      font-size: 13px; color: #4b5563; margin-bottom: 6px;
    }
    .sum-row.total {
      border-top: 1px solid #e5e7eb; padding-top: 8px; margin-top: 8px; margin-bottom: 0;
      font-size: 15px; font-weight: 800; color: #111827;
    }

    .btn-primary {
      width: 100%; padding: 12px; border-radius: 9px;
      border: none; background: #16a34a; color: #fff;
      font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit;
      transition: background .15s;
    }
    .btn-primary:hover { background: #15803d; }
    .btn-dark {
      width: 100%; padding: 11px; border-radius: 9px;
      border: none; background: #111827; color: #fff;
      font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit;
    }
    .btn-dark:hover { background: #1f2937; }
    .btn-danger-outline {
      width: 100%; padding: 10px; border-radius: 9px; margin-top: 8px;
      border: 1px solid #fecaca; background: #fef2f2; color: #dc2626;
      font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit;
    }
    .btn-danger-outline:hover { background: #fee2e2; }

    /* Responsive */
    @media (max-width: 820px) {
      .navbar { padding: 16px 20px; }
      .nav-links { display: none; }
      .slot-row { grid-template-columns: repeat(5, 1fr); }
    }
    @media (max-width: 480px) {
      .slot-row { grid-template-columns: repeat(4, 1fr); }
      .f-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<div class="bg-layer"></div>
<div class="bg-overlay"></div>

<div class="page-wrap">
  {{-- ══ NAVBAR ══ --}}
  <nav class="navbar">
    <a href="{{ Auth::check() ? route('dashboard') : route('splash') }}" class="nav-logo">
      <div class="logo-box">
        <img src="{{ asset('logo.png') }}" alt="SmartParking"/>
      </div>
      <span>SmartParking</span>
    </a>

    <ul class="nav-links">
      <li><a href="{{ route('parking.search', ['q' => $query, 'mode' => $mode, 'masuk' => $masuk, 'keluar' => $keluar]) }}" class="active">Booking Parkir</a></li>
      <li><a href="{{ Auth::check() ? route('dashboard') : route('splash') }}">Tentang</a></li>
      <li><a href="#">FAQ</a></li>
      <li><a href="#">Kontak</a></li>
    </ul>

    <div class="user-wrap" id="userWrap">
      @auth
        <button type="button" class="user-pill" onclick="toggleUserDd()">
          <div class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
          <span>{{ Auth::user()->name }}</span>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="rgba(255,255,255,.7)"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="acc-dd" id="userDd">
          <a href="{{ route('account.sessions') }}" class="acc-item">Sesi Parkir</a>
          <a href="{{ route('account.monthly') }}" class="acc-item">Parkir Bulanan</a>
          <a href="{{ route('account.favorites') }}" class="acc-item">Favorit</a>
          <div class="acc-sep"></div>
          <a href="{{ route('account.profile') }}" class="acc-item">Profil</a>
          <a href="{{ route('account.payments') }}" class="acc-item">Metode Pembayaran</a>
          <a href="{{ route('account.vehicles') }}" class="acc-item">Kendaraan</a>
          <div class="acc-sep"></div>
          <form action="{{ route('logout') }}" method="POST" style="margin:0">
            @csrf
            <button type="submit" class="acc-item" style="color:#ef4444;">Keluar</button>
          </form>
        </div>
      @else
        <a href="{{ route('login') }}" class="user-pill" style="text-decoration:none;">
          Masuk / Daftar
        </a>
      @endauth
    </div>
  </nav>

  {{-- ══ MAIN CONTENT ══ --}}
  <main class="main-container">
    {{-- Lot Info Header --}}
    <div class="lot-header">
      <div>
        <a href="{{ route('parking.search', ['q' => $query, 'mode' => $mode, 'masuk' => $masuk, 'keluar' => $keluar]) }}" class="back-link">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
          Kembali ke Peta Parkir
        </a>
        <h1 class="lot-title">{{ $lot['name'] }}</h1>
        <div class="lot-sub">
          <span>{{ $lot['entrance'] }}</span>
          <span>•</span>
          <span>Jam Buka: {{ $lot['hours'] }}</span>
          <span>•</span>
          <span>Tinggi Maks: {{ $lot['height'] }}</span>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <button type="button" id="btnFavDetail" onclick="toggleDetailFav()" class="lot-badge"
          style="cursor:pointer;font-family:inherit;{{ !empty($isFavorited) ? 'background:rgba(239,68,68,.24);border-color:rgba(248,113,113,.5);color:#fecaca;' : '' }}">
          {{ !empty($isFavorited) ? '♥ Tersimpan' : '♡ Favorit' }}
        </button>
        <span class="lot-badge" id="priceBadge">Rp0</span>
        <span class="lot-badge" style="background:rgba(22,163,74,.22);border-color:rgba(74,222,128,.35);color:#86efac;" id="availBadge">40 / 40 tersedia</span>
      </div>
    </div>

    {{-- Instruction & Legend --}}
    <div class="prompt-row">
      <p class="prompt-text">Klik slot yang tersedia untuk membuat reservasi</p>
      <div class="legend">
        <span class="legend-item"><span class="legend-swatch sw-avail"></span> Tersedia</span>
        <span class="legend-item"><span class="legend-swatch sw-taken"></span> Terisi</span>
        <span class="legend-item"><span class="legend-swatch sw-sel"></span> Dipilih / Pesanan Anda</span>
      </div>
    </div>

    {{-- ══ AREA PARKIR UTARA (20 SLOT) ══ --}}
    <section class="area-section">
      <div class="area-title-row">
        <div class="area-heading">
          <span class="area-dot north"></span>
          <span>Area Parkir Utara</span>
          <span class="area-count" id="northCount">(20 slot)</span>
        </div>
      </div>

      <div class="area-box">
        <div class="row-caption top">▼ BARIS 1 — kap menghadap lorong ▼</div>
        <div class="slot-row" id="northRow1"></div>

        <div class="aisle">
          <span>◀ ◀</span>
          <span>LORONG JALAN</span>
          <span>▶ ▶</span>
        </div>

        <div class="slot-row" id="northRow2"></div>
        <div class="row-caption bottom">▲ BARIS 2 — kap menghadap lorong ▲</div>
      </div>
    </section>

    {{-- ══ AREA PARKIR SELATAN (20 SLOT) ══ --}}
    <section class="area-section">
      <div class="area-title-row">
        <div class="area-heading">
          <span class="area-dot south"></span>
          <span>Area Parkir Selatan</span>
          <span class="area-count" id="southCount">(20 slot)</span>
        </div>
      </div>

      <div class="area-box">
        <div class="row-caption top">▼ BARIS 1 — kap menghadap lorong ▼</div>
        <div class="slot-row" id="southRow1"></div>

        <div class="aisle">
          <span>◀ ◀</span>
          <span>LORONG JALAN</span>
          <span>▶ ▶</span>
        </div>

        <div class="slot-row" id="southRow2"></div>
        <div class="row-caption bottom">▲ BARIS 2 — kap menghadap lorong ▲</div>
      </div>
    </section>
  </main>
</div>

{{-- ══ MODAL RESERVASI / E-TIKET ══ --}}
<div class="modal-backdrop" id="slotModal" onclick="if(event.target===this)closeSlotModal()">
  <div class="modal-card" id="slotModalCard"></div>
</div>
<div class="slot-toast" id="slotToast"></div>

<script>
const LOT = @json($lot);
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
const IS_AUTH = @json(Auth::check());
const DEFAULT_VEHICLE = @json($defaultVehicle ?? null);
let isFav = @json(!empty($isFavorited));
const INITIAL_STATE = {
  mode: @json($mode),
  masuk: @json($masuk),
  keluar: @json($keluar),
};

let bookedSlots = @json($dbSlots ?? (object)[]);
let selectedSlotCode = null;
let toastTimer = null;

// Generate deterministic realistic occupied slots per parking building
function generateOccupiedSlots(lotId) {
  const occupied = new Set();
  const northPattern = [2, 4, 7, 12, 15, 19];
  const southPattern = [1, 5, 8, 13, 16, 18];
  const shift = (lotId - 1) % 5;

  northPattern.forEach(n => {
    const num = ((n + shift - 1) % 20) + 1;
    occupied.add('U-' + String(num).padStart(2, '0'));
  });
  southPattern.forEach(n => {
    const num = ((n + shift * 2 - 1) % 20) + 1;
    occupied.add('S-' + String(num).padStart(2, '0'));
  });
  return occupied;
}

const OCCUPIED_SLOTS = generateOccupiedSlots(LOT.id);

function showSlotToast(msg) {
  const el = document.getElementById('slotToast');
  el.textContent = msg;
  el.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
}

const CAR_SVG = `<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
  <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
</svg>`;

function escapeHtml(str) {
  return String(str ?? '').replace(/[&<>"']/g, m => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[m]));
}

function formatRp(n) {
  return 'Rp' + Number(n).toLocaleString('id-ID');
}

function getDurationHours(masukStr, keluarStr) {
  const d1 = new Date(masukStr);
  const d2 = new Date(keluarStr);
  if (isNaN(d1) || isNaN(d2) || d2 <= d1) return 2;
  return Math.max(1, Math.ceil((d2 - d1) / 3600000));
}

function computeTariff(masukStr, keluarStr) {
  if (INITIAL_STATE.mode === 'bulanan') {
    return { amount: LOT.monthly, label: 'Per bulan' };
  }
  const hrs = getDurationHours(masukStr, keluarStr);
  return { amount: LOT.hourly * hrs, label: `Untuk ${hrs} jam` };
}

function makeCodes(prefix, start, end) {
  const arr = [];
  for (let i = start; i <= end; i++) {
    arr.push(`${prefix}-${String(i).padStart(2, '0')}`);
  }
  return arr;
}

function renderSlots() {
  const north1 = makeCodes('U', 1, 10);
  const north2 = makeCodes('U', 11, 20);
  const south1 = makeCodes('S', 1, 10);
  const south2 = makeCodes('S', 11, 20);

  const renderRow = (elId, codes, areaName) => {
    const el = document.getElementById(elId);
    el.innerHTML = codes.map(code => {
      const booking = bookedSlots[code];
      const isMine = Boolean(booking && booking.isMine);
      const isOccupied = (booking && !booking.isMine) || (OCCUPIED_SLOTS.has(code) && !booking);
      const isSelected = selectedSlotCode === code;

      let cls = '';
      let title = `Klik untuk reservasi slot ${code} (${areaName})`;
      let sub = '';

      if (isMine) {
        cls = 'booked';
        title = `Slot ${code} pesanan Anda (${booking.plate}) — klik untuk lihat e-tiket`;
        sub = `<span class="slot-sub">Anda</span>`;
      } else if (isOccupied) {
        cls = 'occupied';
        title = `Slot ${code} sudah terisi`;
        sub = `<span class="slot-sub">Terisi</span>`;
      } else if (isSelected) {
        cls = 'selected';
      }

      return `
        <button type="button" class="slot-tile ${cls}" title="${escapeHtml(title)}"
          onclick="onSlotClick('${code}', '${areaName}')">
          ${CAR_SVG}
          <span class="slot-code">${code}</span>
          ${sub}
        </button>
      `;
    }).join('');
  };

  renderRow('northRow1', north1, 'Area Parkir Utara');
  renderRow('northRow2', north2, 'Area Parkir Utara');
  renderRow('southRow1', south1, 'Area Parkir Selatan');
  renderRow('southRow2', south2, 'Area Parkir Selatan');

  // Update counters
  const northTaken = [...north1, ...north2].filter(c => OCCUPIED_SLOTS.has(c) || bookedSlots[c]).length;
  const southTaken = [...south1, ...south2].filter(c => OCCUPIED_SLOTS.has(c) || bookedSlots[c]).length;
  const totalAvail = 40 - northTaken - southTaken;

  document.getElementById('northCount').textContent = `(${20 - northTaken} / 20 tersedia)`;
  document.getElementById('southCount').textContent = `(${20 - southTaken} / 20 tersedia)`;
  document.getElementById('availBadge').textContent = `${totalAvail} / 40 tersedia`;

  const tariff = computeTariff(INITIAL_STATE.masuk, INITIAL_STATE.keluar);
  document.getElementById('priceBadge').textContent = `${formatRp(tariff.amount)} • ${tariff.label}`;
}

function onSlotClick(code, areaName) {
  const existing = bookedSlots[code];
  if (existing && existing.isMine) {
    openTicketModal(code);
    return;
  }
  if ((existing && !existing.isMine) || OCCUPIED_SLOTS.has(code)) {
    showSlotToast(`Slot ${code} sudah terisi. Silakan pilih slot hijau yang tersedia.`);
    return;
  }
  selectedSlotCode = code;
  renderSlots();
  openBookingModal(code, areaName);
}

function openBookingModal(code, areaName) {
  const tariff = computeTariff(INITIAL_STATE.masuk, INITIAL_STATE.keluar);
  const adminFee = 2000;
  const total = tariff.amount + adminFee;

  document.getElementById('slotModalCard').innerHTML = `
    <div class="modal-head">
      <div>
        <div class="slot-pill-tag">${escapeHtml(areaName)} • Slot ${code}</div>
        <div style="font-size:16px;font-weight:800;color:#111827;">Reservasi Slot Parkir</div>
        <div style="font-size:12px;color:#6b7280;margin-top:2px;">${escapeHtml(LOT.name)}</div>
      </div>
      <button type="button" class="modal-close" onclick="closeSlotModal()">×</button>
    </div>

    <form class="modal-body" onsubmit="submitSlotBooking(event, '${code}', '${escapeHtml(areaName)}')">
      ${INITIAL_STATE.mode === 'reservasi' ? `
        <div class="f-grid">
          <div class="f-grp">
            <label>Waktu Masuk</label>
            <input type="datetime-local" id="mMasuk" value="${INITIAL_STATE.masuk}" onchange="recalcModalPrice()"/>
          </div>
          <div class="f-grp">
            <label>Waktu Keluar</label>
            <input type="datetime-local" id="mKeluar" value="${INITIAL_STATE.keluar}" onchange="recalcModalPrice()"/>
          </div>
        </div>
      ` : ''}

      <div class="f-grp">
        <label>Nomor Polisi Kendaraan</label>
        <input type="text" id="mPlate" value="${escapeHtml(DEFAULT_VEHICLE?.plate || '')}" placeholder="Contoh: L 1234 AB" required
          style="text-transform:uppercase;font-weight:700;letter-spacing:.5px;"/>
      </div>

      <div class="f-grid">
        <div class="f-grp">
          <label>Jenis Kendaraan</label>
          <select id="mVehicle">
            <option value="Mobil" ${DEFAULT_VEHICLE?.type === 'Mobil' ? 'selected' : ''}>Mobil</option>
            <option value="SUV / MPV" ${DEFAULT_VEHICLE?.type === 'SUV / MPV' ? 'selected' : ''}>SUV / MPV</option>
            <option value="Motor" ${DEFAULT_VEHICLE?.type === 'Motor' ? 'selected' : ''}>Motor</option>
          </select>
        </div>
        <div class="f-grp">
          <label>Metode Pembayaran</label>
          <select id="mPay">
            <option value="QRIS">QRIS (Instan)</option>
            <option value="GoPay / OVO">GoPay / OVO</option>
            <option value="Virtual Account">Virtual Account</option>
          </select>
        </div>
      </div>

      <div class="sum-box">
        <div class="sum-row"><span>Nomor Slot</span><b>${code} (${escapeHtml(areaName)})</b></div>
        <div class="sum-row"><span>Tarif Parkir (<span id="mDurLabel">${tariff.label}</span>)</span><span id="mTariffVal">${formatRp(tariff.amount)}</span></div>
        <div class="sum-row"><span>Biaya Layanan</span><span>${formatRp(adminFee)}</span></div>
        <div class="sum-row total"><span>Total Bayar</span><span id="mTotalVal">${formatRp(total)}</span></div>
      </div>

      <div id="slotFormErr" style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:8px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:12.5px;font-weight:500;"></div>
      <button type="submit" class="btn-primary" id="btnSubmitSlot">Konfirmasi & Booking Slot ${code}</button>
    </form>
  `;
  document.getElementById('slotModal').classList.add('open');
}

function recalcModalPrice() {
  const m1 = document.getElementById('mMasuk')?.value || INITIAL_STATE.masuk;
  const m2 = document.getElementById('mKeluar')?.value || INITIAL_STATE.keluar;
  INITIAL_STATE.masuk = m1;
  INITIAL_STATE.keluar = m2;
  const tariff = computeTariff(m1, m2);
  document.getElementById('mDurLabel').textContent = tariff.label;
  document.getElementById('mTariffVal').textContent = formatRp(tariff.amount);
  document.getElementById('mTotalVal').textContent = formatRp(tariff.amount + 2000);
}

async function submitSlotBooking(e, code, areaName) {
  e.preventDefault();
  const btn = document.getElementById('btnSubmitSlot');
  const errBox = document.getElementById('slotFormErr');
  if (errBox) errBox.style.display = 'none';
  if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan ke database...'; }

  const m1 = document.getElementById('mMasuk')?.value || INITIAL_STATE.masuk;
  const m2 = document.getElementById('mKeluar')?.value || INITIAL_STATE.keluar;
  const plate = document.getElementById('mPlate').value.trim().toUpperCase();
  const vehicle = document.getElementById('mVehicle').value;
  const pay = document.getElementById('mPay').value;

  try {
    const res = await fetch(`{{ route('reservations.store') }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
      },
      body: JSON.stringify({
        parking_lot_id: LOT.id,
        slot_code: code,
        area: areaName,
        booking_type: INITIAL_STATE.mode,
        plate_number: plate,
        vehicle_type: vehicle,
        payment_method: pay,
        check_in: m1,
        check_out: m2,
      }),
    });

    const data = await res.json();
    if (!res.ok) {
      throw new Error(data.message || 'Gagal menyimpan reservasi.');
    }

    bookedSlots[code] = data.reservation;
    selectedSlotCode = null;
    renderSlots();
    openTicketModal(code);
  } catch (err) {
    if (errBox) {
      errBox.textContent = err.message;
      errBox.style.display = 'block';
    } else {
      showSlotToast(err.message);
    }
    if (btn) { btn.disabled = false; btn.textContent = `Konfirmasi & Booking Slot ${code}`; }
  }
}

function openTicketModal(code) {
  const b = bookedSlots[code];
  if (!b) return;
  document.getElementById('slotModalCard').innerHTML = `
    <div class="modal-body" style="text-align:center;">
      <div style="width:52px;height:52px;border-radius:50%;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
      </div>
      <h2 style="font-size:19px;font-weight:800;color:#111827;margin-bottom:4px;">Slot ${escapeHtml(b.slot)} Terpesan!</h2>
      <p style="font-size:12.5px;color:#6b7280;margin-bottom:12px;">Tunjukkan QR / kode ini di gerbang masuk.</p>
      <div style="display:inline-block;padding:6px 14px;border-radius:20px;background:#dcfce7;color:#166534;font-size:13px;font-weight:800;letter-spacing:.5px;margin-bottom:14px;">${escapeHtml(b.code)}</div>

      <div style="width:120px;height:120px;margin:0 auto 16px;padding:10px;border:1px solid #e5e7eb;border-radius:12px;">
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

      <div class="sum-box" style="text-align:left;">
        <div class="sum-row"><span>Lokasi</span><b>${escapeHtml(b.lotName)}</b></div>
        <div class="sum-row"><span>Area / Slot</span><b>${escapeHtml(b.area)} • ${escapeHtml(b.slot)}</b></div>
        <div class="sum-row"><span>Kendaraan</span><b>${escapeHtml(b.plate)} (${escapeHtml(b.vehicle)})</b></div>
        <div class="sum-row"><span>Durasi</span><b>${escapeHtml(b.time)}</b></div>
        <div class="sum-row total"><span>Lunas (${escapeHtml(b.pay)})</span><span style="color:#16a34a;">${formatRp(b.total)}</span></div>
      </div>

      <button type="button" class="btn-dark" onclick="closeSlotModal()">Selesai</button>
      <button type="button" class="btn-danger-outline" onclick="cancelSlotBooking('${b.slot}')">Batalkan Reservasi Slot Ini</button>
    </div>
  `;
  document.getElementById('slotModal').classList.add('open');
}

async function cancelSlotBooking(code) {
  const b = bookedSlots[code];
  if (!b) return;
  try {
    const res = await fetch(`{{ url('/reservasi') }}/${encodeURIComponent(b.code)}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
      },
    });
    if (!res.ok) {
      const data = await res.json().catch(() => ({}));
      throw new Error(data.message || 'Gagal membatalkan reservasi.');
    }
    delete bookedSlots[code];
    closeSlotModal();
    renderSlots();
    showSlotToast(`Reservasi slot ${code} berhasil dibatalkan.`);
  } catch (err) {
    showSlotToast(err.message);
  }
}

function showAllTickets() {
  document.getElementById('userDd')?.classList.remove('open');
  const list = Object.values(bookedSlots).filter(b => b.isMine);
  document.getElementById('slotModalCard').innerHTML = `
    <div class="modal-head">
      <div style="font-size:16px;font-weight:800;color:#111827;">Reservasi di Lokasi Ini</div>
      <button type="button" class="modal-close" onclick="closeSlotModal()">×</button>
    </div>
    <div class="modal-body">
      ${list.length === 0
        ? `<p style="text-align:center;color:#6b7280;padding:20px 0;">Belum ada slot yang dipesan di gedung parkir ini. Klik slot hijau mana saja untuk memesan.</p>`
        : list.map(b => `
            <div class="sum-box" style="cursor:pointer;" onclick="openTicketModal('${b.slot}')">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                <b style="color:#111827;">Slot ${escapeHtml(b.slot)} — ${escapeHtml(b.area)}</b>
                <span style="background:#dcfce7;color:#166534;font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;">${escapeHtml(b.code)}</span>
              </div>
              <div style="font-size:12px;color:#6b7280;">${escapeHtml(b.plate)} • ${escapeHtml(b.vehicle)} • ${formatRp(b.total)}</div>
            </div>
          `).join('')
      }
      <button type="button" class="btn-dark" onclick="closeSlotModal()">Tutup</button>
    </div>
  `;
  document.getElementById('slotModal').classList.add('open');
}

function closeSlotModal() {
  selectedSlotCode = null;
  document.getElementById('slotModal').classList.remove('open');
  renderSlots();
}

async function toggleDetailFav() {
  if (!IS_AUTH) {
    window.location.href = `{{ route('login') }}`;
    return;
  }
  try {
    const res = await fetch(`{{ route('account.favorites.toggle') }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
      },
      body: JSON.stringify({ parking_lot_id: LOT.id }),
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Gagal memperbarui favorit.');
    isFav = Boolean(data.favorited);
    const btn = document.getElementById('btnFavDetail');
    if (btn) {
      btn.textContent = isFav ? '♥ Tersimpan' : '♡ Favorit';
      btn.style.background = isFav ? 'rgba(239,68,68,.24)' : 'rgba(255,255,255,.09)';
      btn.style.borderColor = isFav ? 'rgba(248,113,113,.5)' : 'rgba(255,255,255,.14)';
      btn.style.color = isFav ? '#fecaca' : '#fff';
    }
    showSlotToast(data.message);
  } catch (err) {
    showSlotToast(err.message);
  }
}

function toggleUserDd() {
  document.getElementById('userDd')?.classList.toggle('open');
}

document.addEventListener('click', e => {
  const uw = document.getElementById('userWrap');
  if (uw && !uw.contains(e.target)) {
    document.getElementById('userDd')?.classList.remove('open');
  }
});

renderSlots();
</script>
</body>
</html>
