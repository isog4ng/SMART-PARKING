<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Akun Saya') – SmartParking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      color: #111827;
      background: #f8fafc;
      min-height: 100vh;
      -webkit-font-smoothing: antialiased;
    }

    /* TOPBAR */
    .topbar {
      height: 64px;
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 32px;
      position: sticky; top: 0; z-index: 100;
    }
    .brand {
      display: flex; align-items: center; gap: 9px;
      text-decoration: none; color: #111827;
    }
    .brand-box {
      width: 32px; height: 32px; border-radius: 8px;
      background: #2563eb;
      display: flex; align-items: center; justify-content: center;
      padding: 6px;
    }
    .brand-box img { width: 100%; height: 100%; object-fit: contain; filter: brightness(0) invert(1); }
    .brand-name { font-size: 17px; font-weight: 800; letter-spacing: -.4px; }

    .top-actions { display: flex; align-items: center; gap: 12px; }
    .btn-top-search {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 8px 16px; border-radius: 8px;
      background: #111827; color: #fff; text-decoration: none;
      font-size: 13px; font-weight: 600;
      transition: background .15s;
    }
    .btn-top-search:hover { background: #1f2937; }
    .btn-top-home {
      padding: 8px 14px; border-radius: 8px;
      border: 1px solid #e5e7eb; background: #fff; color: #374151;
      text-decoration: none; font-size: 13px; font-weight: 600;
      transition: background .15s;
    }
    .btn-top-home:hover { background: #f9fafb; }

    /* MAIN SHELL */
    .shell {
      max-width: 1120px;
      margin: 28px auto 56px;
      padding: 0 24px;
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 24px;
      align-items: start;
    }

    /* LEFT NAV */
    .acc-sidebar {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      overflow: hidden;
      position: sticky;
      top: 88px;
    }
    .acc-user-box {
      padding: 20px;
      border-bottom: 1px solid #f3f4f6;
      display: flex; align-items: center; gap: 12px;
    }
    .acc-avatar {
      width: 44px; height: 44px; border-radius: 50%;
      background: linear-gradient(135deg, #4f8ef7, #2563eb);
      color: #fff; font-size: 17px; font-weight: 800;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .acc-user-name { font-size: 15px; font-weight: 700; color: #111827; line-height: 1.25; }
    .acc-user-email {
      font-size: 12px; color: #6b7280; margin-top: 2px;
      word-break: break-all;
    }

    .acc-nav { padding: 8px; }
    .acc-link {
      display: flex; align-items: center; gap: 11px;
      padding: 10px 14px; border-radius: 9px;
      font-size: 13.5px; font-weight: 500; color: #374151;
      text-decoration: none;
      transition: background .12s, color .12s;
      margin-bottom: 2px;
    }
    .acc-link svg { color: #6b7280; flex-shrink: 0; }
    .acc-link:hover { background: #f3f4f6; color: #111827; }
    .acc-link.active {
      background: #eff6ff; color: #1d4ed8; font-weight: 700;
    }
    .acc-link.active svg { color: #2563eb; }

    .acc-divider { height: 1px; background: #f3f4f6; margin: 8px 6px; }
    .acc-logout-btn {
      width: 100%; display: flex; align-items: center; gap: 11px;
      padding: 10px 14px; border-radius: 9px;
      border: none; background: none; cursor: pointer;
      font-size: 13.5px; font-weight: 600; color: #dc2626;
      font-family: inherit; text-align: left;
      transition: background .12s;
    }
    .acc-logout-btn:hover { background: #fef2f2; }

    /* RIGHT CONTENT */
    .acc-main { min-width: 0; }
    .page-head {
      display: flex; align-items: flex-end; justify-content: space-between;
      flex-wrap: wrap; gap: 12px;
      margin-bottom: 20px;
    }
    .page-title { font-size: 24px; font-weight: 800; color: #111827; letter-spacing: -.5px; }
    .page-sub { font-size: 13.5px; color: #6b7280; margin-top: 4px; }

    /* ALERTS */
    .flash {
      padding: 12px 16px; border-radius: 10px;
      font-size: 13.5px; font-weight: 500; margin-bottom: 18px;
      display: flex; align-items: center; gap: 10px;
    }
    .flash-ok  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    .flash-err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

    /* CARDS & FORMS */
    .card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 20px 22px;
      margin-bottom: 16px;
    }
    .card-title { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 14px; }

    .badge {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 3px 10px; border-radius: 20px;
      font-size: 11.5px; font-weight: 700;
    }
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-red   { background: #fee2e2; color: #b91c1c; }
    .badge-blue  { background: #dbeafe; color: #1d4ed8; }
    .badge-gray  { background: #f3f4f6; color: #4b5563; }

    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 7px;
      padding: 9px 16px; border-radius: 8px;
      font-size: 13px; font-weight: 600; font-family: inherit;
      cursor: pointer; text-decoration: none; border: none;
      transition: background .15s, border-color .15s;
    }
    .btn-dark   { background: #111827; color: #fff; }
    .btn-dark:hover { background: #1f2937; }
    .btn-blue   { background: #2563eb; color: #fff; }
    .btn-blue:hover { background: #1d4ed8; }
    .btn-soft   { background: #f3f4f6; color: #111827; }
    .btn-soft:hover { background: #e5e7eb; }
    .btn-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .btn-danger:hover { background: #fee2e2; }
    .btn-sm     { padding: 6px 12px; font-size: 12px; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .f-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .f-group label { font-size: 12.5px; font-weight: 600; color: #374151; }
    .f-group input, .f-group select {
      padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;
      font-size: 13.5px; font-family: inherit; color: #111827; background: #fff; outline: none;
      transition: border-color .15s, box-shadow .15s;
    }
    .f-group input:focus, .f-group select:focus {
      border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }
    .f-err { font-size: 12px; color: #dc2626; margin-top: 2px; }

    .empty-box {
      text-align: center; padding: 44px 20px;
      background: #fff; border: 1px dashed #d1d5db; border-radius: 14px;
    }
    .empty-box h3 { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 6px; }
    .empty-box p  { font-size: 13.5px; color: #6b7280; margin-bottom: 16px; }

    /* MODAL */
    .modal-bg {
      display: none; position: fixed; inset: 0; z-index: 500;
      background: rgba(17,24,39,.55); backdrop-filter: blur(4px);
      align-items: center; justify-content: center; padding: 20px;
    }
    .modal-bg.open { display: flex; }
    .modal-card {
      background: #fff; border-radius: 16px; width: 100%; max-width: 440px;
      padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,.28);
    }

    @media (max-width: 820px) {
      .topbar { padding: 0 16px; }
      .shell { grid-template-columns: 1fr; padding: 0 16px; }
      .acc-sidebar { position: static; }
      .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  @stack('styles')
</head>
<body>

<header class="topbar">
  <a href="{{ route('dashboard') }}" class="brand">
    <div class="brand-box"><img src="{{ asset('logo.png') }}" alt="SP"/></div>
    <span class="brand-name">SmartParking</span>
  </a>

  <div class="top-actions">
    <a href="{{ route('dashboard') }}" class="btn-top-home">Beranda</a>
    <a href="{{ route('parking.search') }}" class="btn-top-search">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
      Cari Parkir
    </a>
  </div>
</header>

<div class="shell">
  {{-- LEFT ACCOUNT SIDEBAR --}}
  <aside class="acc-sidebar">
    <div class="acc-user-box">
      <div class="acc-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
      <div style="min-width:0;">
        <div class="acc-user-name">{{ Auth::user()->name }}</div>
        <div class="acc-user-email">{{ Auth::user()->email }}</div>
      </div>
    </div>

    <nav class="acc-nav">
      <a href="{{ route('account.sessions') }}" class="acc-link {{ request()->routeIs('account.sessions*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
        Sesi Parkir
      </a>
      <a href="{{ route('account.monthly') }}" class="acc-link {{ request()->routeIs('account.monthly*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
        Parkir Bulanan
      </a>
      <a href="{{ route('account.favorites') }}" class="acc-link {{ request()->routeIs('account.favorites*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        Favorit
      </a>

      <div class="acc-divider"></div>

      <a href="{{ route('account.profile') }}" class="acc-link {{ request()->routeIs('account.profile*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        Profil
      </a>
      <a href="{{ route('account.payments') }}" class="acc-link {{ request()->routeIs('account.payments*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
        Metode Pembayaran
      </a>
      <a href="{{ route('account.vehicles') }}" class="acc-link {{ request()->routeIs('account.vehicles*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
        Kendaraan
      </a>

      <div class="acc-divider"></div>

      <form action="{{ route('logout') }}" method="POST" style="margin:0">
        @csrf
        <button type="submit" class="acc-logout-btn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
          Keluar
        </button>
      </form>
    </nav>
  </aside>

  {{-- RIGHT MAIN CONTENT --}}
  <main class="acc-main">
    @if(session('success'))
      <div class="flash flash-ok">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="flash flash-err">! {{ session('error') }}</div>
    @endif

    @yield('content')
  </main>
</div>

@stack('scripts')
</body>
</html>
