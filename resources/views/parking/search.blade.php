<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Cari Parkir – {{ $query }} | SmartParking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      height: 100%;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      font-size: 14px;
      color: #111827;
      background: #fff;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* ══════════════════════════════════════════
       TOP NAVBAR
    ══════════════════════════════════════════ */
    .topbar {
      height: 64px;
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      gap: 16px;
      position: relative;
      z-index: 1000;
    }

    .brand {
      display: flex; align-items: center; gap: 9px;
      text-decoration: none; color: #111827; flex-shrink: 0;
    }
    .brand-box {
      width: 32px; height: 32px; border-radius: 8px;
      background: #2563eb;
      display: flex; align-items: center; justify-content: center;
      padding: 6px;
    }
    .brand-box img {
      width: 100%; height: 100%; object-fit: contain;
      filter: brightness(0) invert(1);
    }
    .brand-name {
      font-size: 17px; font-weight: 800; letter-spacing: -.4px;
    }

    /* Center Search Controls */
    .top-center {
      display: flex; align-items: center; gap: 10px;
      flex: 1; max-width: 720px; justify-content: center;
    }

    .mode-switch {
      display: flex; align-items: center;
      background: #f3f4f6;
      border-radius: 8px;
      padding: 3px;
      flex-shrink: 0;
    }
    .mode-btn {
      border: none; background: transparent;
      padding: 7px 14px; border-radius: 6px;
      font-size: 13px; font-weight: 600; color: #6b7280;
      cursor: pointer; font-family: inherit;
      transition: background .15s, color .15s, box-shadow .15s;
    }
    .mode-btn.active {
      background: #fff; color: #111827;
      box-shadow: 0 1px 3px rgba(0,0,0,.1);
    }

    .search-pill {
      display: flex; align-items: center;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      background: #fff;
      height: 40px;
      flex: 1;
      max-width: 530px;
      position: relative;
      transition: border-color .15s, box-shadow .15s;
    }
    .search-pill:focus-within {
      border-color: #111827;
      box-shadow: 0 0 0 2px rgba(17,24,39,.08);
    }

    .search-loc-wrap {
      display: flex; align-items: center; gap: 8px;
      padding: 0 12px; flex: 1; min-width: 0;
      position: relative;
    }
    .search-loc-wrap input {
      border: none; outline: none; background: transparent;
      font-size: 13.5px; font-weight: 500; color: #111827;
      width: 100%; font-family: inherit;
      text-overflow: ellipsis;
    }
    .search-loc-wrap input::placeholder { color: #9ca3af; }

    .search-clear {
      border: none; background: none; cursor: pointer;
      color: #9ca3af; display: none; padding: 2px;
      align-items: center; justify-content: center;
    }
    .search-clear:hover { color: #374151; }
    .search-clear.visible { display: flex; }

    .pill-divider {
      width: 1px; height: 22px; background: #e5e7eb; flex-shrink: 0;
    }

    .time-trigger {
      display: flex; align-items: center; gap: 6px;
      padding: 0 12px; height: 100%;
      border: none; background: transparent; cursor: pointer;
      font-size: 12.5px; font-weight: 500; color: #374151;
      white-space: nowrap; font-family: inherit;
      border-radius: 0 8px 8px 0;
      transition: background .15s;
    }
    .time-trigger:hover { background: #f9fafb; }

    /* Top Autocomplete Dropdown */
    .top-dd {
      display: none;
      position: absolute; top: calc(100% + 8px); left: 0;
      width: 380px; max-width: 90vw;
      background: #fff; border-radius: 12px;
      box-shadow: 0 10px 36px rgba(0,0,0,.18);
      border: 1px solid #e5e7eb;
      overflow: hidden; z-index: 1200;
    }
    .top-dd.open { display: block; }
    .dd-row {
      display: flex; align-items: center; gap: 12px;
      padding: 11px 16px; cursor: pointer;
      transition: background .1s;
    }
    .dd-row:hover, .dd-row.hl { background: #f3f4f6; }
    .dd-icon {
      width: 34px; height: 34px; border-radius: 50%;
      background: #f3f4f6; display: flex; align-items: center; justify-content: center;
      font-size: 16px; flex-shrink: 0;
    }
    .dd-icon.dark { background: #111827; color: #fff; }

    /* Time Picker Popover */
    .time-popover {
      display: none;
      position: absolute; top: calc(100% + 8px); right: 0;
      width: 310px;
      background: #fff; border-radius: 12px;
      box-shadow: 0 10px 36px rgba(0,0,0,.18);
      border: 1px solid #e5e7eb;
      padding: 16px; z-index: 1200;
    }
    .time-popover.open { display: block; }
    .tp-field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    .tp-field label { font-size: 12px; font-weight: 600; color: #4b5563; }
    .tp-field input {
      padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 7px;
      font-size: 13px; font-family: inherit; color: #111827; outline: none;
    }
    .tp-field input:focus { border-color: #2563eb; }
    .tp-apply {
      width: 100%; padding: 9px; border-radius: 7px;
      border: none; background: #111827; color: #fff;
      font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit;
    }
    .tp-apply:hover { background: #1f2937; }

    /* Top Right */
    .top-right {
      display: flex; align-items: center; gap: 12px; flex-shrink: 0;
    }
    .auth-link {
      display: flex; align-items: center; gap: 7px;
      text-decoration: none; color: #111827;
      font-size: 13.5px; font-weight: 600;
      padding: 7px 12px; border-radius: 8px;
      transition: background .15s;
    }
    .auth-link:hover { background: #f3f4f6; }

    .user-trigger {
      display: flex; align-items: center; gap: 8px;
      border: 1px solid #e5e7eb; background: #fff;
      border-radius: 10px; padding: 5px 11px 5px 7px;
      cursor: pointer; font-family: inherit;
      font-size: 13.5px; font-weight: 600; color: #111827;
      transition: background .15s, border-color .15s;
    }
    .user-trigger:hover { background: #f9fafb; border-color: #d1d5db; }
    .user-avatar {
      width: 28px; height: 28px; border-radius: 50%;
      background: linear-gradient(135deg,#4f8ef7,#2563eb);
      color: #fff; font-size: 12px; font-weight: 800;
      display: flex; align-items: center; justify-content: center;
    }
    .account-dd {
      display: none;
      position: absolute; top: calc(100% + 8px); right: 0;
      background: #fff; border-radius: 12px; min-width: 215px;
      box-shadow: 0 10px 36px rgba(0,0,0,.16);
      border: 1px solid #e5e7eb; overflow: hidden; z-index: 1200;
    }
    .account-dd.open { display: block; }
    .acc-item {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 16px; font-size: 13.5px; font-weight: 500;
      color: #111827; text-decoration: none; cursor: pointer;
      border: none; background: none; width: 100%; text-align: left;
      font-family: inherit; transition: background .12s;
    }
    .acc-item:hover { background: #f9fafb; }
    .acc-sep { height: 1px; background: #f3f4f6; }

    .menu-btn {
      width: 36px; height: 36px; border-radius: 8px;
      border: none; background: transparent; cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      color: #111827; transition: background .15s;
    }
    .menu-btn:hover { background: #f3f4f6; }

    /* ══════════════════════════════════════════
       MAIN SPLIT LAYOUT
    ══════════════════════════════════════════ */
    .workspace {
      display: flex;
      height: calc(100vh - 64px);
      width: 100vw;
      position: relative;
      overflow: hidden;
    }

    /* LEFT SIDEBAR */
    .sidebar {
      width: 400px;
      min-width: 400px;
      height: 100%;
      background: #fff;
      border-right: 1px solid #e5e7eb;
      display: flex;
      flex-direction: column;
      z-index: 20;
      transition: margin-left .28s cubic-bezier(.4,0,.2,1);
    }
    .sidebar.collapsed {
      margin-left: -400px;
    }

    .sidebar-head {
      padding: 16px 20px 12px;
      border-bottom: 1px solid #e5e7eb;
      flex-shrink: 0;
    }
    .sb-title-row {
      display: flex; align-items: center; justify-content: space-between;
      gap: 8px; margin-bottom: 12px;
    }
    .sb-title {
      font-size: 16px; font-weight: 700; color: #111827;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
      letter-spacing: -.2px;
    }
    .info-dot {
      width: 18px; height: 18px; border-radius: 50%;
      background: #9ca3af; color: #fff;
      font-size: 11px; font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0; cursor: help;
    }

    .filter-bar {
      display: flex; align-items: center; gap: 8px;
      margin-bottom: 12px;
    }
    .filter-btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 6px 14px; border-radius: 20px;
      border: 1px solid #d1d5db; background: #fff;
      font-size: 13px; font-weight: 600; color: #111827;
      cursor: pointer; font-family: inherit;
      transition: background .15s, border-color .15s;
    }
    .filter-btn:hover { background: #f9fafb; border-color: #9ca3af; }
    .filter-btn.has-active {
      background: #111827; color: #fff; border-color: #111827;
    }
    .filter-count {
      background: #2563eb; color: #fff;
      font-size: 11px; font-weight: 700;
      padding: 1px 6px; border-radius: 10px;
    }

    .filter-chips {
      display: none; flex-wrap: wrap; gap: 6px;
      margin-bottom: 12px; padding-top: 2px;
    }
    .filter-chips.open { display: flex; }
    .chip {
      padding: 5px 11px; border-radius: 16px;
      border: 1px solid #d1d5db; background: #fff;
      font-size: 12px; font-weight: 500; color: #374151;
      cursor: pointer; font-family: inherit;
      transition: all .15s;
    }
    .chip:hover { border-color: #111827; }
    .chip.active {
      background: #111827; color: #fff; border-color: #111827;
    }

    .sb-meta {
      display: flex; align-items: center; justify-content: space-between;
      font-size: 12.5px; color: #6b7280;
    }
    .sort-select {
      border: none; background: transparent; outline: none;
      font-size: 12.5px; font-weight: 600; color: #111827;
      cursor: pointer; font-family: inherit;
      padding-right: 4px;
    }

    /* LIST BODY */
    .lot-list {
      flex: 1;
      overflow-y: auto;
      scrollbar-width: thin;
      scrollbar-color: #d1d5db transparent;
    }
    .lot-list::-webkit-scrollbar { width: 6px; }
    .lot-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 6px; }

    .lot-card {
      padding: 16px 20px;
      border-bottom: 1px solid #e5e7eb;
      cursor: pointer;
      transition: background .15s;
      position: relative;
    }
    .lot-card:hover { background: #f9fafb; }
    .lot-card.active {
      background: #f0f6ff;
      box-shadow: inset 3px 0 0 #111827;
    }

    .lot-top {
      display: flex; align-items: flex-start; gap: 13px;
    }
    .lot-thumb {
      width: 82px; height: 74px; border-radius: 8px;
      object-fit: cover; flex-shrink: 0;
      background: #e5e7eb;
    }
    .lot-info {
      flex: 1; min-width: 0;
    }
    .lot-name {
      font-size: 13.5px; font-weight: 700; color: #111827;
      line-height: 1.3; margin-bottom: 4px;
      letter-spacing: -.1px;
    }
    .lot-addr {
      font-size: 12px; color: #6b7280; line-height: 1.4;
      display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .lot-submeta {
      display: flex; align-items: center; gap: 8px;
      margin-top: 6px; font-size: 11.5px; color: #4b5563; font-weight: 500;
    }
    .slot-dot {
      width: 7px; height: 7px; border-radius: 50%; display: inline-block;
    }
    .slot-ok { background: #16a34a; }
    .slot-low { background: #f59e0b; }

    .lot-price-col {
      text-align: right; flex-shrink: 0; padding-left: 4px;
    }
    .lot-price {
      font-size: 15.5px; font-weight: 800; color: #111827;
      letter-spacing: -.3px; white-space: nowrap;
    }
    .lot-dur {
      font-size: 11.5px; color: #6b7280; margin-top: 2px; white-space: nowrap;
    }
    .driveup-badge {
      display: inline-flex; align-items: center; gap: 4px;
      font-size: 12px; font-weight: 600; color: #6b7280;
      white-space: nowrap;
    }

    .lot-actions {
      display: flex; align-items: center; justify-content: flex-end;
      gap: 8px; margin-top: 12px;
    }
    .btn-detail {
      padding: 8px 18px; border-radius: 6px;
      border: none; background: #f3f4f6; color: #111827;
      font-size: 12.5px; font-weight: 600; cursor: pointer;
      font-family: inherit; transition: background .15s;
    }
    .btn-detail:hover { background: #e5e7eb; }
    .btn-reserve {
      padding: 8px 18px; border-radius: 6px;
      border: none; background: #111827; color: #fff;
      font-size: 12.5px; font-weight: 600; cursor: pointer;
      font-family: inherit; transition: background .15s, transform .1s;
    }
    .btn-reserve:hover { background: #1f2937; }
    .btn-reserve:active { transform: scale(.98); }

    .empty-state {
      padding: 48px 24px; text-align: center; color: #6b7280;
    }
    .empty-state h3 { font-size: 15px; color: #111827; margin-bottom: 6px; }
    .empty-state p { font-size: 13px; margin-bottom: 14px; }

    /* ══════════════════════════════════════════
       RIGHT MAP PANEL
    ══════════════════════════════════════════ */
    .map-stage {
      flex: 1;
      height: 100%;
      position: relative;
      background: #e9eef2;
    }
    #map {
      width: 100%;
      height: 100%;
      z-index: 1;
    }

    /* Collapse Sidebar Floating Button */
    .sb-toggle {
      position: absolute; top: 14px; left: 14px; z-index: 500;
      width: 36px; height: 36px; border-radius: 8px;
      background: #fff; border: 1px solid rgba(0,0,0,.1);
      box-shadow: 0 2px 10px rgba(0,0,0,.14);
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; color: #111827;
      transition: background .15s, transform .15s;
    }
    .sb-toggle:hover { background: #f9fafb; }
    .sb-toggle svg { transition: transform .25s; }
    .sb-toggle.is-collapsed svg { transform: rotate(180deg); }

    /* Custom Zoom & Recenter Stack */
    .map-controls {
      position: absolute; top: 14px; right: 14px; z-index: 500;
      display: flex; flex-direction: column; gap: 8px;
    }
    .zoom-box {
      background: #fff; border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,.14);
      border: 1px solid rgba(0,0,0,.08);
      overflow: hidden;
      display: flex; flex-direction: column;
    }
    .map-ctrl-btn {
      width: 36px; height: 36px;
      border: none; background: #fff; cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; font-weight: 500; color: #111827;
      transition: background .15s;
    }
    .map-ctrl-btn:hover { background: #f3f4f6; }
    .zoom-sep { height: 1px; background: #e5e7eb; }

    /* Price Pill Markers on Leaflet Map */
    .leaflet-marker-icon.price-marker-wrap {
      background: transparent;
      border: none;
    }
    .price-pill {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 5px 11px;
      background: #fff;
      color: #111827;
      border-radius: 20px;
      font-family: 'Inter', sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      white-space: nowrap;
      box-shadow: 0 2px 8px rgba(0,0,0,.22), 0 0 0 1px rgba(0,0,0,.07);
      transition: transform .15s, background .15s, color .15s, box-shadow .15s;
      cursor: pointer;
      transform: translate(-50%, -50%);
    }
    .price-pill:hover,
    .price-pill.highlighted {
      background: #111827;
      color: #fff;
      transform: translate(-50%, -50%) scale(1.12);
      box-shadow: 0 4px 16px rgba(0,0,0,.35);
    }
    .price-pill.driveup {
      color: #9ca3af;
      font-weight: 700;
      padding: 5px 10px;
    }
    .price-pill.driveup:hover,
    .price-pill.driveup.highlighted {
      background: #374151;
      color: #fff;
    }

    /* Destination Center Pin */
    .dest-pin-wrap { background: transparent; border: none; pointer-events: none; }
    .dest-pin {
      width: 28px; height: 28px;
      background: #2563eb;
      border: 2.5px solid #fff;
      border-radius: 50% 50% 50% 0;
      transform: translate(-50%, -165%) rotate(-45deg);
      box-shadow: 0 4px 12px rgba(37,99,235,.45);
      display: flex; align-items: center; justify-content: center;
    }
    .dest-pin::after {
      content: ''; width: 8px; height: 8px;
      background: #fff; border-radius: 50%;
    }
    .leaflet-tile-pane {
      filter: saturate(0.95) brightness(1.02);
    }

    /* Leaflet & Google Maps Custom Popup */
    .leaflet-popup-content-wrapper {
      border-radius: 12px !important;
      padding: 0 !important;
      box-shadow: 0 10px 30px rgba(0,0,0,.2) !important;
      overflow: hidden;
    }
    .leaflet-popup-content {
      margin: 0 !important;
      width: 260px !important;
      font-family: 'Inter', sans-serif;
    }
    .gm-style .gm-style-iw-c {
      padding: 0 !important;
      border-radius: 12px !important;
      box-shadow: 0 10px 30px rgba(0,0,0,.22) !important;
    }
    .gm-style .gm-style-iw-d {
      overflow: hidden !important;
      padding: 0 !important;
    }
    .gm-style .gm-style-iw-chr {
      position: absolute !important;
      top: 4px; right: 4px;
      height: auto !important;
      z-index: 2;
    }
    .gm-style .gm-style-iw-chr .gm-ui-hover-effect {
      width: 28px !important; height: 28px !important;
      background: rgba(255,255,255,.9) !important;
      border-radius: 50% !important;
    }
    .pop-card { padding: 14px; width: 260px; font-family: 'Inter', sans-serif; }
    .pop-title { font-size: 13.5px; font-weight: 700; color: #111827; margin-bottom: 3px; padding-right: 22px; }
    .pop-addr { font-size: 12px; color: #6b7280; margin-bottom: 10px; line-height: 1.4; }
    .pop-foot {
      display: flex; align-items: center; justify-content: space-between;
      border-top: 1px solid #f3f4f6; padding-top: 10px;
    }
    .pop-price { font-size: 15px; font-weight: 800; color: #111827; }
    .pop-btn {
      padding: 6px 14px; border-radius: 6px; border: none;
      background: #111827; color: #fff; font-size: 12px; font-weight: 600;
      cursor: pointer; font-family: inherit;
    }
    .pop-btn:hover { background: #1f2937; }

    /* Fallback notification banner */
    .map-fallback-toast {
      display: none;
      position: absolute; bottom: 16px; left: 16px; z-index: 600;
      background: rgba(17,24,39,.9); color: #fff;
      font-size: 12px; font-weight: 500;
      padding: 9px 14px; border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,.22);
      align-items: center; gap: 10px; max-width: 380px;
    }
    .map-fallback-toast.show { display: flex; }
    .map-fallback-toast button {
      border: none; background: rgba(255,255,255,.16); color: #fff;
      width: 20px; height: 20px; border-radius: 50%; cursor: pointer;
      font-size: 13px; line-height: 1; flex-shrink: 0;
    }

    /* ══════════════════════════════════════════
       MODALS (Detail & Reservasi)
    ══════════════════════════════════════════ */
    .modal-backdrop {
      display: none;
      position: fixed; inset: 0; z-index: 2000;
      background: rgba(17,24,39,.55);
      backdrop-filter: blur(4px);
      align-items: center; justify-content: center;
      padding: 20px;
    }
    .modal-backdrop.open { display: flex; }
    .modal-box {
      background: #fff; border-radius: 16px;
      width: 100%; max-width: 500px;
      max-height: 90vh; overflow-y: auto;
      box-shadow: 0 20px 60px rgba(0,0,0,.28);
      animation: modalIn .2s ease;
    }
    @keyframes modalIn {
      from { opacity: 0; transform: translateY(14px) scale(.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .modal-hero {
      position: relative; height: 180px; background: #111827; overflow: hidden;
    }
    .modal-hero img { width: 100%; height: 100%; object-fit: cover; opacity: .92; }
    .modal-close {
      position: absolute; top: 12px; right: 12px;
      width: 32px; height: 32px; border-radius: 50%;
      border: none; background: rgba(255,255,255,.92); color: #111827;
      font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center;
      box-shadow: 0 2px 8px rgba(0,0,0,.2);
    }
    .modal-body { padding: 20px 24px 24px; }
    .modal-title { font-size: 19px; font-weight: 800; color: #111827; margin-bottom: 4px; }
    .modal-addr { font-size: 13px; color: #6b7280; margin-bottom: 16px; }
    .info-grid {
      display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px;
    }
    .info-tile {
      background: #f9fafb; border: 1px solid #f3f4f6;
      border-radius: 10px; padding: 10px 12px;
    }
    .info-tile-lbl { font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; }
    .info-tile-val { font-size: 14px; font-weight: 700; color: #111827; margin-top: 2px; }

    .tag-list { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 18px; }
    .fac-tag {
      padding: 4px 10px; border-radius: 6px;
      background: #eff6ff; color: #1d4ed8;
      font-size: 12px; font-weight: 600;
    }

    .form-grp { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .form-grp label { font-size: 12.5px; font-weight: 600; color: #374151; }
    .form-grp input, .form-grp select {
      padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;
      font-size: 14px; font-family: inherit; color: #111827; outline: none;
    }
    .form-grp input:focus, .form-grp select:focus {
      border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }
    .summary-box {
      background: #f9fafb; border: 1px solid #e5e7eb;
      border-radius: 10px; padding: 14px; margin-bottom: 18px;
    }
    .sum-row {
      display: flex; justify-content: space-between; font-size: 13px;
      color: #4b5563; margin-bottom: 6px;
    }
    .sum-row.total {
      border-top: 1px solid #e5e7eb; padding-top: 8px; margin-top: 8px; margin-bottom: 0;
      font-size: 15px; font-weight: 800; color: #111827;
    }
    .modal-cta {
      width: 100%; padding: 12px; border-radius: 8px;
      border: none; background: #111827; color: #fff;
      font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit;
      transition: background .15s;
    }
    .modal-cta:hover { background: #1f2937; }
    .modal-cta.blue { background: #2563eb; }
    .modal-cta.blue:hover { background: #1d4ed8; }

    .ticket-box {
      text-align: center; padding: 8px 0;
    }
    .ticket-code {
      display: inline-block; padding: 6px 14px; border-radius: 20px;
      background: #dcfce7; color: #166534; font-size: 13px; font-weight: 800;
      letter-spacing: .5px; margin-bottom: 14px;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .sidebar { width: 320px; min-width: 320px; }
      .sidebar.collapsed { margin-left: -320px; }
      .time-trigger { display: none; }
      .pill-divider { display: none; }
    }
    @media (max-width: 680px) {
      .mode-switch { display: none; }
      .sidebar {
        position: absolute; left: 0; top: 0; bottom: 0;
        width: 88vw; min-width: 0;
        box-shadow: 6px 0 24px rgba(0,0,0,.18);
      }
      .sidebar.collapsed { margin-left: -88vw; }
    }
  </style>
</head>
<body>

{{-- ══════════════════════════════════════════
     TOP NAVBAR
══════════════════════════════════════════ --}}
<header class="topbar">
  {{-- Brand --}}
  <a href="{{ Auth::check() ? route('dashboard') : route('splash') }}" class="brand">
    <div class="brand-box">
      <img src="{{ asset('logo.png') }}" alt="SP"/>
    </div>
    <span class="brand-name">SmartParking</span>
  </a>

  {{-- Center: Mode Toggle + Search Pill --}}
  <div class="top-center">
    <div class="mode-switch">
      <button type="button" class="mode-btn {{ $mode === 'reservasi' ? 'active' : '' }}" id="btnModeRes" onclick="switchMode('reservasi')">Reservasi</button>
      <button type="button" class="mode-btn {{ $mode === 'bulanan' ? 'active' : '' }}" id="btnModeBul" onclick="switchMode('bulanan')">Bulanan</button>
    </div>

    <div class="search-pill" id="searchPill">
      <div class="search-loc-wrap">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="#6b7280" style="flex-shrink:0">
          <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
        </svg>
        <input type="text" id="topSearchInput" value="{{ $query }}" placeholder="Cari mall, alamat, atau lokasi..." autocomplete="off"/>
        <button type="button" class="search-clear" id="btnClearSearch" onclick="clearTopSearch()" title="Hapus">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
        </button>

        {{-- Autocomplete Dropdown --}}
        <div class="top-dd" id="topDropdown"></div>
      </div>

      <div class="pill-divider" id="pillDivider" style="{{ $mode === 'bulanan' ? 'display:none' : '' }}"></div>

      <button type="button" class="time-trigger" id="timeTrigger" onclick="toggleTimePopover()" style="{{ $mode === 'bulanan' ? 'display:none' : '' }}">
        <span id="timeRangeText">Hari ini</span>
      </button>

      {{-- Time Picker Popover --}}
      <div class="time-popover" id="timePopover">
        <div class="tp-field">
          <label>Waktu Masuk</label>
          <input type="datetime-local" id="inpMasuk" value="{{ $masuk }}"/>
        </div>
        <div class="tp-field">
          <label>Waktu Keluar</label>
          <input type="datetime-local" id="inpKeluar" value="{{ $keluar }}"/>
        </div>
        <button type="button" class="tp-apply" onclick="applyTimeRange()">Terapkan Waktu</button>
      </div>
    </div>
  </div>

  {{-- Right: Auth / Profile --}}
  <div class="top-right">
    @auth
      <div style="position:relative" id="accWrap">
        <button type="button" class="user-trigger" onclick="toggleAccMenu()">
          <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
          <span>{{ Auth::user()->name }}</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="#6b7280"><path d="M7 10l5 5 5-5z"/></svg>
        </button>
        <div class="account-dd" id="accDd">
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
      </div>
    @else
      <a href="{{ route('login') }}" class="auth-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        Masuk atau Daftar
      </a>
    @endauth

    <a href="{{ Auth::check() ? route('dashboard') : route('splash') }}" class="menu-btn" title="Kembali ke Beranda">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
    </a>
  </div>
</header>

{{-- ══════════════════════════════════════════
     MAIN SPLIT WORKSPACE
══════════════════════════════════════════ --}}
<main class="workspace">
  {{-- LEFT PANEL: PARKING LIST --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-head">
      <div class="sb-title-row">
        <h1 class="sb-title" id="sbTitle">Parkir dekat {{ $query }}</h1>
        <span class="info-dot" title="Harga & ketersediaan slot diperbarui secara real-time untuk area Surabaya & Sidoarjo">i</span>
      </div>

      <div class="filter-bar">
        <button type="button" class="filter-btn" id="btnToggleFilters" onclick="toggleFilters()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17v2h6v-2H3zM3 5v2h10V5H3zm10 16v-2h8v-2h-8v-2h-2v6h2zM7 9v2H3v2h4v2h2V9H7zm14 4v-2H11v2h10zm-6-4h2V7h4V5h-4V3h-2v6z"/></svg>
          Filter
          <span class="filter-count" id="filterCount" style="display:none">0</span>
        </button>
      </div>

      <div class="filter-chips" id="filterChips">
        <button type="button" class="chip" data-filter="tertutup" onclick="toggleChip(this)">Parkir Tertutup</button>
        <button type="button" class="chip" data-filter="24jam" onclick="toggleChip(this)">24 Jam</button>
        <button type="button" class="chip" data-filter="ev" onclick="toggleChip(this)">EV Charger</button>
        <button type="button" class="chip" data-filter="valet" onclick="toggleChip(this)">Valet</button>
        <button type="button" class="chip" data-filter="reservable" onclick="toggleChip(this)">Bisa Reservasi</button>
      </div>

      <div class="sb-meta">
        <span id="listingCount">Menampilkan 0 dari 0 lokasi</span>
        <label style="display:flex;align-items:center;gap:4px;">
          <span style="color:#6b7280;">Urutkan:</span>
          <select id="sortSelect" class="sort-select" onchange="renderAll()">
            <option value="distance">Jarak Terdekat</option>
            <option value="price_asc">Harga Terendah</option>
            <option value="price_desc">Harga Tertinggi</option>
            <option value="slots">Slot Terbanyak</option>
          </select>
        </label>
      </div>
    </div>

    <div class="lot-list" id="lotList"></div>
  </aside>

  {{-- RIGHT PANEL: INTERACTIVE MAP --}}
  <section class="map-stage">
    <button type="button" class="sb-toggle" id="sbToggle" onclick="toggleSidebar()" title="Tampilkan / Sembunyikan Daftar">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
    </button>

    <div class="map-controls">
      <div class="zoom-box">
        <button type="button" class="map-ctrl-btn" onclick="zoomMapIn()" title="Perbesar">+</button>
        <div class="zoom-sep"></div>
        <button type="button" class="map-ctrl-btn" onclick="zoomMapOut()" title="Perkecil">−</button>
      </div>
      <div class="zoom-box">
        <button type="button" class="map-ctrl-btn" onclick="recenterMap()" title="Pusatkan ke Lokasi">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/></svg>
        </button>
      </div>
    </div>

    <div id="map"></div>
    <div class="map-fallback-toast" id="mapFallbackToast">
      <span id="mapFallbackMsg"></span>
      <button type="button" onclick="this.parentElement.classList.remove('show')" title="Tutup">×</button>
    </div>
  </section>
</main>

{{-- ══════════════════════════════════════════
     DETAIL MODAL
══════════════════════════════════════════ --}}
<div class="modal-backdrop" id="detailModal" onclick="if(event.target===this)closeModal('detailModal')">
  <div class="modal-box" id="detailModalContent"></div>
</div>

{{-- ══════════════════════════════════════════
     RESERVATION MODAL
══════════════════════════════════════════ --}}
<div class="modal-backdrop" id="reserveModal" onclick="if(event.target===this)closeModal('reserveModal')">
  <div class="modal-box" id="reserveModalContent"></div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
// ══════════════════════════════════════════════════════════════
// 1. MASTER LOCATIONS (SURABAYA & SIDOARJO LANDMARKS)
// ══════════════════════════════════════════════════════════════
const DESTINATIONS = [
  { name: 'Tunjungan Plaza 1-6', area: 'Surabaya Pusat', icon: '🏬', lat: -7.2624, lng: 112.7388 },
  { name: 'Tunjungan Center', area: 'Surabaya Pusat', icon: '🏢', lat: -7.2602, lng: 112.7381 },
  { name: 'Grand City Mall', area: 'Surabaya Pusat', icon: '🏬', lat: -7.2618, lng: 112.7486 },
  { name: 'Plaza Surabaya (Delta)', area: 'Surabaya Pusat', icon: '🏬', lat: -7.2649, lng: 112.7484 },
  { name: 'WTC Surabaya', area: 'Surabaya Pusat', icon: '🏢', lat: -7.2647, lng: 112.7463 },
  { name: 'BG Junction', area: 'Surabaya Pusat', icon: '🏬', lat: -7.2535, lng: 112.7347 },
  { name: 'Bubutan Park', area: 'Surabaya Pusat', icon: '🏢', lat: -7.2522, lng: 112.7340 },
  { name: 'Hotel Sheraton Surabaya', area: 'Surabaya Pusat', icon: '🏨', lat: -7.2621, lng: 112.7374 },
  { name: 'Hotel JW Marriott Surabaya', area: 'Surabaya Pusat', icon: '🏨', lat: -7.2615, lng: 112.7351 },
  { name: 'Stasiun Surabaya Gubeng', area: 'Surabaya Pusat', icon: '🚉', lat: -7.2654, lng: 112.7520 },
  { name: 'Stasiun Pasar Turi', area: 'Surabaya Pusat', icon: '🚉', lat: -7.2485, lng: 112.7312 },
  { name: 'Rumah Sakit Dr. Soetomo', area: 'Surabaya Pusat', icon: '🏥', lat: -7.2683, lng: 112.7582 },
  { name: 'RSUD Dr. Sutomo Parkir Timur', area: 'Surabaya Pusat', icon: '🏥', lat: -7.2688, lng: 112.7595 },
  { name: 'Galaxy Mall', area: 'Surabaya Timur', icon: '🏬', lat: -7.2756, lng: 112.7808 },
  { name: 'Pakuwon City Mall', area: 'Surabaya Timur', icon: '🏬', lat: -7.2768, lng: 112.8065 },
  { name: 'Eastcoast Center', area: 'Surabaya Timur', icon: '🏢', lat: -7.2758, lng: 112.8054 },
  { name: 'Pakuwon Mall', area: 'Surabaya Barat', icon: '🏬', lat: -7.2892, lng: 112.6757 },
  { name: 'Supermal Pakuwon Indah', area: 'Surabaya Barat', icon: '🏬', lat: -7.2889, lng: 112.6763 },
  { name: 'Pakuwon Trade Center', area: 'Surabaya Barat', icon: '🏢', lat: -7.2882, lng: 112.6775 },
  { name: 'Lenmarc Mall', area: 'Surabaya Barat', icon: '🏬', lat: -7.2869, lng: 112.6795 },
  { name: 'Ciputra World Surabaya', area: 'Surabaya Selatan', icon: '🏬', lat: -7.2932, lng: 112.7204 },
  { name: 'Royal Plaza', area: 'Surabaya Selatan', icon: '🏬', lat: -7.3089, lng: 112.7343 },
  { name: 'Surabaya Town Square (SUTOS)', area: 'Surabaya Selatan', icon: '🏬', lat: -7.2958, lng: 112.7310 },
  { name: 'Jembatan Merah Plaza', area: 'Surabaya Utara', icon: '🏬', lat: -7.2359, lng: 112.7375 },
  { name: 'Bandara Juanda', area: 'Surabaya / Sidoarjo', icon: '✈️', lat: -7.3798, lng: 112.7869 },
  { name: 'Lippo Plaza Sidoarjo', area: 'Sidoarjo Kota', icon: '🏬', lat: -7.4488, lng: 112.7037 },
  { name: 'Sun City Mall Sidoarjo', area: 'Sidoarjo Kota', icon: '🏬', lat: -7.4482, lng: 112.7115 },
  { name: 'Transmart Carrefour Sidoarjo', area: 'Sidoarjo Kota', icon: '🛒', lat: -7.4501, lng: 112.7145 },
  { name: 'Alun-Alun Sidoarjo', area: 'Sidoarjo Kota', icon: '🌳', lat: -7.4465, lng: 112.7180 },
  { name: 'RSUD Sidoarjo', area: 'Sidoarjo Kota', icon: '🏥', lat: -7.4655, lng: 112.7160 },
  { name: 'Stasiun Sidoarjo', area: 'Sidoarjo Kota', icon: '🚉', lat: -7.4483, lng: 112.7195 },
  { name: 'Sidoarjo Town Square', area: 'Sidoarjo Kota', icon: '🏬', lat: -7.4494, lng: 112.7068 },
  { name: 'Pasar Larangan Sidoarjo', area: 'Sidoarjo', icon: '🛒', lat: -7.4628, lng: 112.7141 },
  { name: 'Waru Business Center', area: 'Sidoarjo (Waru)', icon: '🏢', lat: -7.3526, lng: 112.7252 },
  { name: 'Giant Sidoarjo', area: 'Sidoarjo Kota', icon: '🛒', lat: -7.4472, lng: 112.7128 },
];

// Garage stock photos
const PHOTOS = [
  'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?w=400&q=75',
  'https://images.unsplash.com/photo-1573348722427-f1d6819fdf98?w=400&q=75',
  'https://images.unsplash.com/photo-1590674899484-d5640e854abe?w=400&q=75',
  'https://images.unsplash.com/photo-1545179605-1296651e9d43?w=400&q=75',
  'https://images.unsplash.com/photo-1470224114660-3f6686c562eb?w=400&q=75',
];

// ══════════════════════════════════════════════════════════════
// 2. REALISTIC PARKING LOTS ACROSS SURABAYA & SIDOARJO
// ══════════════════════════════════════════════════════════════
const PARKING_LOTS = [
  // ── SURABAYA PUSAT / TUNJUNGAN ──
  {
    id: 1, name: 'GEDUNG PARKIR TP 1–3 (BASUKI RAHMAT)',
    entrance: 'Pintu Masuk: Jl. Jend. Basuki Rachmat No. 8–12',
    lat: -7.2633, lng: 112.7393, hourly: 7000, monthly: 550000,
    slots: 64, capacity: 320, hours: '07:00 – 23:00', height: '2.1 m',
    tags: ['tertutup', 'valet', 'reservable'], features: ['Parkir Bertingkat Tertutup', 'Akses Langsung TP 1–3', 'CCTV 24 Jam', 'Layanan Valet'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 2, name: 'BASEMENT PARKIR TP 4–5 (EMBONG MALANG)',
    entrance: 'Pintu Masuk: Jl. Embong Malang No. 1–5',
    lat: -7.2618, lng: 112.7381, hourly: 8000, monthly: 600000,
    slots: 42, capacity: 250, hours: '08:00 – 23:00', height: '2.0 m',
    tags: ['tertutup', 'ev', 'valet', 'reservable'], features: ['Basement Sejuk', 'SPKLU / EV Charger', 'Akses Lift Sogo & TP 5', 'Pembayaran Cashless'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 3, name: 'GEDUNG PARKIR TP 6 & PAKUWON TOWER',
    entrance: 'Pintu Masuk: Jl. Embong Malang No. 32–36',
    lat: -7.2609, lng: 112.7397, hourly: 9000, monthly: 650000,
    slots: 88, capacity: 400, hours: '24 Jam', height: '2.2 m',
    tags: ['tertutup', '24jam', 'ev', 'valet', 'reservable'], features: ['Buka 24 Jam', 'EV Fast Charging', 'CCTV & Security', 'Sensor Slot Digital'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 4, name: 'PARKIR SHERATON SURABAYA & FOUR POINTS',
    entrance: 'Pintu Masuk: Jl. Embong Malang No. 25–31',
    lat: -7.2623, lng: 112.7369, hourly: 10000, monthly: 700000,
    slots: 29, capacity: 150, hours: '24 Jam', height: '2.1 m',
    tags: ['tertutup', '24jam', 'valet', 'reservable'], features: ['Buka 24 Jam', 'Valet Premium', 'Akses Koneksi Tunjungan Plaza', 'Keamanan Hotel'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 5, name: 'PARKIR TUNJUNGAN CENTER',
    entrance: 'Pintu Masuk: Jl. Tunjungan No. 53, Genteng',
    lat: -7.2601, lng: 112.7382, hourly: 5000, monthly: 350000,
    slots: 18, capacity: 90, hours: '07:00 – 22:00', height: '2.0 m',
    tags: ['tertutup'], features: ['Parkir Langsung (Drive-up)', 'Dekat Koridor Jl. Tunjungan', 'Tarif Terjangkau'],
    driveUp: true, photo: PHOTOS[4]
  },
  {
    id: 6, name: 'GEDUNG PARKIR SIOLA (KORIDOR TUNJUNGAN)',
    entrance: 'Pintu Masuk: Jl. Tunjungan No. 1–3, Genteng',
    lat: -7.2564, lng: 112.7376, hourly: 5000, monthly: 300000,
    slots: 53, capacity: 200, hours: '06:00 – 23:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Tarif Ekonomis', 'Dekat Wisata Jl. Tunjungan', 'Parkir Mobil & Motor'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 7, name: 'PARKIR HOTEL MAJAPAHIT & TUNJUNGAN',
    entrance: 'Pintu Masuk: Jl. Tunjungan No. 65, Genteng',
    lat: -7.2591, lng: 112.7393, hourly: 8000, monthly: 520000,
    slots: 24, capacity: 80, hours: '24 Jam', height: '2.3 m',
    tags: ['24jam', 'valet', 'reservable'], features: ['Buka 24 Jam', 'Area Terjaga', 'Valet Tersedia'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 8, name: 'PARKIR HOTEL JW MARRIOTT SURABAYA',
    entrance: 'Pintu Masuk: Jl. Embong Malang No. 85–89',
    lat: -7.2615, lng: 112.7351, hourly: 12000, monthly: 750000,
    slots: 37, capacity: 160, hours: '24 Jam', height: '2.2 m',
    tags: ['tertutup', '24jam', 'ev', 'valet', 'reservable'], features: ['Buka 24 Jam', 'EV Charger', 'Valet VIP', 'CCTV 24 Jam'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 9, name: 'PARKIR GEDUNG BRI & BASUKI RAHMAT',
    entrance: 'Pintu Masuk: Jl. Jend. Basuki Rachmat No. 122',
    lat: -7.2654, lng: 112.7410, hourly: 6000, monthly: 420000,
    slots: 31, capacity: 140, hours: '06:00 – 22:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Gedung Parkir Tertutup', 'Dekat Kantor & Bank', 'Akses Cepat'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 10, name: 'PARKIR BALAI PEMUDA & ALUN-ALUN SURABAYA',
    entrance: 'Pintu Masuk: Jl. Gubernur Suryo No. 15',
    lat: -7.2638, lng: 112.7453, hourly: 5000, monthly: 320000,
    slots: 45, capacity: 180, hours: '06:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'reservable'], features: ['Basement Alun-Alun', 'Tarif Murah', 'Dekat Jl. Pemuda'],
    driveUp: false, photo: PHOTOS[4]
  },
  {
    id: 11, name: 'PARKIR WTC E-MALL SURABAYA',
    entrance: 'Pintu Masuk: Jl. Pemuda No. 27–31, Embong Kaliasin',
    lat: -7.2647, lng: 112.7463, hourly: 6000, monthly: 400000,
    slots: 72, capacity: 280, hours: '08:00 – 22:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Bertingkat Luas', 'CCTV 24 Jam', 'Akses Galeria & WTC'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 12, name: 'PARKIR PLAZA SURABAYA (DELTA PLAZA)',
    entrance: 'Pintu Masuk: Jl. Pemuda No. 33–37',
    lat: -7.2649, lng: 112.7484, hourly: 6000, monthly: 420000,
    slots: 58, capacity: 260, hours: '08:00 – 22:30', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Gedung & Outdoor', 'Dekat Monkasel & Stasiun Gubeng', 'Pembayaran QRIS'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 13, name: 'GEDUNG PARKIR GRAND CITY MALL',
    entrance: 'Pintu Masuk: Jl. Walikota Mustajab No. 1',
    lat: -7.2618, lng: 112.7486, hourly: 7000, monthly: 480000,
    slots: 94, capacity: 380, hours: '08:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'ev', 'valet', 'reservable'], features: ['Gedung Parkir Modern', 'EV Charging Bay', 'Akses Exhibition Hall'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 14, name: 'GEDUNG PARKIR BG JUNCTION MALL',
    entrance: 'Pintu Masuk: Jl. Bubutan No. 1–7',
    lat: -7.2535, lng: 112.7347, hourly: 6000, monthly: 380000,
    slots: 67, capacity: 300, hours: '09:00 – 22:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Bertingkat Luas', 'Dekat Pusat Grosir & Tugu Pahlawan', 'CCTV'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 15, name: 'PARKIR STASIUN SURABAYA GUBENG BARU',
    entrance: 'Pintu Masuk: Jl. Gubeng Masjid / Stasiun Timur',
    lat: -7.2654, lng: 112.7520, hourly: 5000, monthly: 350000,
    slots: 81, capacity: 350, hours: '24 Jam', height: '2.5 m',
    tags: ['24jam', 'reservable'], features: ['Buka 24 Jam', 'Bisa Parkir Inap', 'Akses Langsung Peron Stasiun'],
    driveUp: false, photo: PHOTOS[4]
  },
  {
    id: 16, name: 'PARKIR RSUD DR. SOETOMO (GEDUNG PARKIR TIMUR)',
    entrance: 'Pintu Masuk: Jl. Mayjen Prof. Dr. Moestopo No. 6–8',
    lat: -7.2683, lng: 112.7582, hourly: 4000, monthly: 280000,
    slots: 49, capacity: 240, hours: '24 Jam', height: '2.2 m',
    tags: ['tertutup', '24jam', 'reservable'], features: ['Buka 24 Jam', 'Dekat IGD & Rawat Jalan', 'Tarif Rumah Sakit'],
    driveUp: false, photo: PHOTOS[0]
  },

  // ── SURABAYA BARAT ──
  {
    id: 17, name: 'GEDUNG PARKIR PAKUWON MALL WEST WING',
    entrance: 'Pintu Masuk: Jl. Mayjen Jonosewojo No. 2',
    lat: -7.2896, lng: 112.6746, hourly: 8000, monthly: 550000,
    slots: 120, capacity: 500, hours: '08:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'ev', 'valet', 'reservable'], features: ['Kapasitas Besar', 'EV Charger', 'Valet & VIP Parking', 'Sensor Slot LED'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 18, name: 'PARKIR SUPERMAL PAKUWON INDAH (SPI)',
    entrance: 'Pintu Masuk: Jl. Puncak Indah Lontar No. 2',
    lat: -7.2889, lng: 112.6763, hourly: 7000, monthly: 500000,
    slots: 85, capacity: 420, hours: '08:00 – 23:00', height: '2.1 m',
    tags: ['tertutup', 'valet', 'reservable'], features: ['Parkir Basement & Bertingkat', 'Akses Langsung Atrium', 'CCTV 24 Jam'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 19, name: 'PARKIR PAKUWON TRADE CENTER (PTC)',
    entrance: 'Pintu Masuk: Jl. Raya Lontar, Babatan',
    lat: -7.2882, lng: 112.6775, hourly: 6000, monthly: 400000,
    slots: 62, capacity: 310, hours: '08:00 – 22:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Luas', 'Tarif Hemat', 'Terhubung Pakuwon Mall'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 20, name: 'BASEMENT PARKIR LENMARC MALL',
    entrance: 'Pintu Masuk: Jl. Mayjen Yono Suwoyo No. 9',
    lat: -7.2868, lng: 112.6795, hourly: 7000, monthly: 480000,
    slots: 54, capacity: 220, hours: '09:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'valet', 'reservable'], features: ['Basement Nyaman', 'Valet Tersedia', 'Akses Langsung Lift Mall'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 21, name: 'PARKIR SPAZIO BUILDING SURABAYA',
    entrance: 'Pintu Masuk: Jl. Mayjen Yono Suwoyo Kav. 3',
    lat: -7.2856, lng: 112.6815, hourly: 6000, monthly: 450000,
    slots: 33, capacity: 130, hours: '06:00 – 23:00', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Area Perkantoran & Kafe', 'Keamanan 24 Jam', 'Cashless'],
    driveUp: false, photo: PHOTOS[4]
  },

  // ── SURABAYA TIMUR ──
  {
    id: 22, name: 'GEDUNG PARKIR GALAXY MALL 1 & 2',
    entrance: 'Pintu Masuk: Jl. Dharmahusada Indah Timur No. 35–37',
    lat: -7.2756, lng: 112.7805, hourly: 7000, monthly: 520000,
    slots: 76, capacity: 340, hours: '08:00 – 23:00', height: '2.1 m',
    tags: ['tertutup', 'valet', 'reservable'], features: ['Gedung Parkir Bertingkat', 'Akses Langsung GM 1 & 2', 'Valet Parking'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 23, name: 'GEDUNG PARKIR GALAXY MALL 3 (NEW WING)',
    entrance: 'Pintu Masuk: Jl. Dr. Ir. H. Soekarno (MERR)',
    lat: -7.2762, lng: 112.7819, hourly: 8000, monthly: 560000,
    slots: 91, capacity: 360, hours: '08:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'ev', 'valet', 'reservable'], features: ['EV Charging Station', 'Jalur MERR Langsung', 'Sensor Slot Digital'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 24, name: 'PARKIR PAKUWON CITY MALL (EAST COAST)',
    entrance: 'Pintu Masuk: Jl. Raya Laguna KJW Putih Tambak No. 2',
    lat: -7.2768, lng: 112.8065, hourly: 7000, monthly: 480000,
    slots: 105, capacity: 420, hours: '08:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'ev', 'reservable'], features: ['Parkir Luas & Modern', 'EV Charger', 'Akses Food Festival'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 25, name: 'PARKIR EASTCOAST CENTER & FOOD FESTIVAL',
    entrance: 'Pintu Masuk: Jl. Kejawan Putih Mutiara',
    lat: -7.2758, lng: 112.8054, hourly: 5000, monthly: 350000,
    slots: 47, capacity: 200, hours: '08:00 – 23:00', height: '2.5 m',
    tags: ['reservable'], features: ['Parkir Terbuka Luas', 'Dekat Area Kuliner', 'Tarif Hemat'],
    driveUp: false, photo: PHOTOS[4]
  },

  // ── SURABAYA SELATAN ──
  {
    id: 26, name: 'GEDUNG PARKIR CIPUTRA WORLD SURABAYA',
    entrance: 'Pintu Masuk: Jl. Mayjen Sungkono No. 89',
    lat: -7.2932, lng: 112.7204, hourly: 8000, monthly: 580000,
    slots: 98, capacity: 450, hours: '08:00 – 23:00', height: '2.2 m',
    tags: ['tertutup', 'ev', 'valet', 'reservable'], features: ['Gedung Parkir Premium', 'SPKLU EV Charger', 'Valet & VIP Lot'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 27, name: 'PARKIR SURABAYA TOWN SQUARE (SUTOS)',
    entrance: 'Pintu Masuk: Jl. Hayam Wuruk No. 6, Sawunggaling',
    lat: -7.2958, lng: 112.7310, hourly: 7000, monthly: 460000,
    slots: 44, capacity: 210, hours: '24 Jam', height: '2.1 m',
    tags: ['tertutup', '24jam', 'valet', 'reservable'], features: ['Buka 24 Jam', 'Basement & Outdoor', 'Dekat Area Kuliner Malam'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 28, name: 'GEDUNG PARKIR ROYAL PLAZA SURABAYA',
    entrance: 'Pintu Masuk: Jl. Ahmad Yani No. 16–18, Wonokromo',
    lat: -7.3089, lng: 112.7343, hourly: 6000, monthly: 390000,
    slots: 79, capacity: 380, hours: '08:00 – 22:30', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Bertingkat 7 Lantai', 'Akses Langsung Jl. A. Yani', 'CCTV 24 Jam'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 29, name: 'PARKIR DARMO TRADE CENTER (DTC WONOKROMO)',
    entrance: 'Pintu Masuk: Jl. Wonokromo Raya No. 1',
    lat: -7.3055, lng: 112.7376, hourly: 5000, monthly: 300000,
    slots: 52, capacity: 260, hours: '07:00 – 21:00', height: '2.1 m',
    tags: ['tertutup'], features: ['Parkir Drive-up', 'Tarif Ekonomis', 'Dekat Stasiun Wonokromo'],
    driveUp: true, photo: PHOTOS[4]
  },

  // ── SURABAYA UTARA ──
  {
    id: 30, name: 'GEDUNG PARKIR JEMBATAN MERAH PLAZA (JMP)',
    entrance: 'Pintu Masuk: Jl. Taman Jayengrono No. 2–4',
    lat: -7.2359, lng: 112.7375, hourly: 5000, monthly: 340000,
    slots: 61, capacity: 290, hours: '08:00 – 21:30', height: '2.1 m',
    tags: ['tertutup', 'reservable'], features: ['Parkir Gedung Aman', 'Dekat Kota Lama Surabaya', 'CCTV'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 31, name: 'PARKIR STASIUN SURABAYA PASAR TURI',
    entrance: 'Pintu Masuk: Jl. Semarang No. 1, Tembok Dukuh',
    lat: -7.2485, lng: 112.7312, hourly: 5000, monthly: 350000,
    slots: 74, capacity: 320, hours: '24 Jam', height: '2.5 m',
    tags: ['24jam', 'reservable'], features: ['Buka 24 Jam', 'Parkir Inap Tersedia', 'Akses Langsung Stasiun'],
    driveUp: false, photo: PHOTOS[4]
  },

  // ── BANDARA JUANDA ──
  {
    id: 32, name: 'GEDUNG PARKIR BERTINGKAT TERMINAL 1 JUANDA',
    entrance: 'Pintu Masuk: Jl. Ir. H. Juanda, Sedati (Terminal 1)',
    lat: -7.3765, lng: 112.7878, hourly: 10000, monthly: 850000,
    slots: 140, capacity: 600, hours: '24 Jam', height: '2.2 m',
    tags: ['tertutup', '24jam', 'ev', 'reservable'], features: ['Buka 24 Jam', 'Parkir Inap Aman', 'Terhubung Skybridge T1'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 33, name: 'PARKIR TERMINAL 2 INTERNASIONAL JUANDA',
    entrance: 'Pintu Masuk: Jl. Raya Bandara Juanda (Terminal 2)',
    lat: -7.3834, lng: 112.7905, hourly: 10000, monthly: 850000,
    slots: 89, capacity: 380, hours: '24 Jam', height: '2.3 m',
    tags: ['24jam', 'valet', 'reservable'], features: ['Buka 24 Jam', 'Akses Keberangkatan T2', 'Valet & Parkir Inap'],
    driveUp: false, photo: PHOTOS[3]
  },

  // ── SIDOARJO ──
  {
    id: 34, name: 'GEDUNG PARKIR LIPPO PLAZA SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Jati Raya No. 1, Pagerwojo',
    lat: -7.4488, lng: 112.7037, hourly: 5000, monthly: 350000,
    slots: 84, capacity: 350, hours: '08:00 – 22:30', height: '2.2 m',
    tags: ['tertutup', 'reservable'], features: ['Akses Exit Tol Sidoarjo', 'Parkir Gedung & Terbuka', 'CCTV 24 Jam'],
    driveUp: false, photo: PHOTOS[0]
  },
  {
    id: 35, name: 'PARKIR SUN CITY MALL & WATERPARK SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Pahlawan No. 1, Sidokumpul',
    lat: -7.4482, lng: 112.7115, hourly: 5000, monthly: 330000,
    slots: 92, capacity: 400, hours: '08:00 – 22:30', height: '2.3 m',
    tags: ['tertutup', 'reservable'], features: ['Area Luas & Nyaman', 'Dekat Hotel Sun City', 'Pembayaran Cashless'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 36, name: 'PARKIR TRANSMART CARREFOUR SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Raya Taman Tiara No. 35',
    lat: -7.4501, lng: 112.7145, hourly: 4000, monthly: 280000,
    slots: 63, capacity: 250, hours: '09:00 – 22:00', height: '2.2 m',
    tags: ['tertutup', 'reservable'], features: ['Basement Sejuk', 'Akses Lift Belanja', 'Tarif Ekonomis'],
    driveUp: false, photo: PHOTOS[1]
  },
  {
    id: 37, name: 'PARKIR ALUN-ALUN KOTA SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Ahmad Yani, Sidokumpul',
    lat: -7.4465, lng: 112.7180, hourly: 3000, monthly: 220000,
    slots: 38, capacity: 160, hours: '06:00 – 23:00', height: '3.0 m',
    tags: ['reservable'], features: ['Pusat Kota Sidoarjo', 'Tarif Sangat Hemat', 'Dekat Masjid Agung'],
    driveUp: false, photo: PHOTOS[4]
  },
  {
    id: 38, name: 'PARKIR STASIUN SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Diponegoro No. 1, Lemahputro',
    lat: -7.4483, lng: 112.7195, hourly: 4000, monthly: 260000,
    slots: 46, capacity: 180, hours: '24 Jam', height: '2.5 m',
    tags: ['24jam', 'reservable'], features: ['Buka 24 Jam', 'Parkir Inap Komuter', 'CCTV'],
    driveUp: false, photo: PHOTOS[3]
  },
  {
    id: 39, name: 'PARKIR SIDOARJO TOWN SQUARE (SITOS)',
    entrance: 'Pintu Masuk: Jl. Pahlawan, Lemahputro',
    lat: -7.4494, lng: 112.7068, hourly: 5000, monthly: 320000,
    slots: 55, capacity: 220, hours: '08:00 – 22:00', height: '2.2 m',
    tags: ['tertutup'], features: ['Parkir Drive-up', 'Dekat Tol Sidoarjo', 'Akses Cepat'],
    driveUp: true, photo: PHOTOS[0]
  },
  {
    id: 40, name: 'PARKIR RSUD R.T. NOTOPURO SIDOARJO',
    entrance: 'Pintu Masuk: Jl. Mojopahit No. 667, Sidowayah',
    lat: -7.4655, lng: 112.7160, hourly: 3000, monthly: 220000,
    slots: 51, capacity: 230, hours: '24 Jam', height: '2.3 m',
    tags: ['tertutup', '24jam', 'reservable'], features: ['Buka 24 Jam', 'Dekat Poliklinik & IGD', 'Parkir Aman'],
    driveUp: false, photo: PHOTOS[2]
  },
  {
    id: 41, name: 'PARKIR WARU BUSINESS CENTER & BUNGURASIH',
    entrance: 'Pintu Masuk: Jl. Letjend Sutoyo No. 140, Waru',
    lat: -7.3526, lng: 112.7252, hourly: 5000, monthly: 340000,
    slots: 69, capacity: 280, hours: '24 Jam', height: '2.4 m',
    tags: ['24jam', 'reservable'], features: ['Buka 24 Jam', 'Dekat Terminal Purabaya', 'Akses Tol Waru'],
    driveUp: false, photo: PHOTOS[4]
  },
];

// ══════════════════════════════════════════════════════════════
// 3. STATE
// ══════════════════════════════════════════════════════════════
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
const IS_AUTH = @json(Auth::check());
const DEFAULT_VEHICLE = @json($defaultVehicle ?? null);
const FAVORITE_IDS = new Set(@json($favoriteIds ?? []));
const SERVER_LOTS = @json($lots ?? []);
if (Array.isArray(SERVER_LOTS) && SERVER_LOTS.length > 0) {
  SERVER_LOTS.forEach(sl => {
    const local = PARKING_LOTS.find(l => l.id === sl.id);
    if (local) local.slots = sl.slots;
  });
}

let state = {
  query: @json($query),
  mode: @json($mode),
  masuk: @json($masuk),
  keluar: @json($keluar),
  centerLat: @json($lat),
  centerLng: @json($lng),
  activeFilters: new Set(),
  selectedLotId: null,
  ddHighlight: -1,
  ddFiltered: [],
  bookings: @json($myReservations ?? []),
};

const GOOGLE_MAPS_KEY = @json($googleMapsKey ?? '');
let mapProvider = null; // 'google' | 'leaflet'
let mapReady = false;
let map = null, gmap = null, gInfoWindow = null, destMarker = null;
let lotMarkers = {};
let gMapsTimeout = null;

// ══════════════════════════════════════════════════════════════
// 4. HELPERS (GEO, PRICE, DURATION)
// ══════════════════════════════════════════════════════════════
function escapeHtml(str) {
  return String(str ?? '').replace(/[&<>"']/g, m => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[m]));
}

function haversineMeters(lat1, lon1, lat2, lon2) {
  const R = 6371000;
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function formatDistance(m) {
  return m < 1000 ? `${Math.round(m)} m` : `${(m / 1000).toFixed(1)} km`;
}

function getDurationHours() {
  const d1 = new Date(state.masuk);
  const d2 = new Date(state.keluar);
  if (isNaN(d1) || isNaN(d2) || d2 <= d1) return 2;
  const hrs = (d2 - d1) / 3600000;
  return Math.max(0.5, Math.round(hrs * 2) / 2);
}

function formatDurationLabel(hrs) {
  if (state.mode === 'bulanan') return 'Per bulan';
  if (hrs >= 24) {
    const days = Math.round((hrs / 24) * 10) / 10;
    return `Untuk ${days} hari`;
  }
  return `Untuk ${hrs % 1 === 0 ? hrs : hrs.toFixed(1)} jam`;
}

function computeLotPrice(lot) {
  if (state.mode === 'bulanan') return lot.monthly;
  const hrs = getDurationHours();
  // First hour full, subsequent hours slight discount, capped daily
  const billableHours = Math.ceil(hrs);
  return lot.hourly * billableHours;
}

function formatRp(num) {
  return 'Rp' + Number(num).toLocaleString('id-ID');
}

function formatPillPrice(lot) {
  if (lot.driveUp) return 'P+';
  const price = computeLotPrice(lot);
  if (price >= 1000000) return 'Rp' + (price / 1000000).toFixed(1).replace('.0','') + 'jt';
  return 'Rp' + Math.round(price / 1000) + 'rb';
}

function formatShortDate(dtStr) {
  const d = new Date(dtStr);
  if (isNaN(d)) return '';
  const now = new Date();
  const isToday = d.toDateString() === now.toDateString();
  const tom = new Date(now); tom.setDate(now.getDate() + 1);
  const isTom = d.toDateString() === tom.toDateString();
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const dayLbl = isToday ? 'Hari ini' : (isTom ? 'Besok' : `${d.getDate()} ${months[d.getMonth()]}`);
  const hh = String(d.getHours()).padStart(2, '0');
  const mm = String(d.getMinutes()).padStart(2, '0');
  return `${dayLbl}, ${hh}:${mm}`;
}

function updateTimeDisplay() {
  const el = document.getElementById('timeRangeText');
  if (el) el.textContent = `${formatShortDate(state.masuk)} – ${formatShortDate(state.keluar)}`;
}

function resolveCenter(query) {
  const q = (query || '').trim().toLowerCase();
  if (state.centerLat && state.centerLng && q === 'lokasi saya') {
    return { lat: state.centerLat, lng: state.centerLng, name: 'Lokasi Saya' };
  }
  // Exact or partial match in DESTINATIONS
  let found = DESTINATIONS.find(d => d.name.toLowerCase() === q);
  if (!found && q) {
    found = DESTINATIONS.find(d => d.name.toLowerCase().includes(q) || q.includes(d.name.toLowerCase()));
  }
  if (!found && q) {
    found = DESTINATIONS.find(d => d.area.toLowerCase().includes(q));
  }
  // Keyword fallback for Sidoarjo vs Surabaya
  if (!found) {
    if (q.includes('sidoarjo')) return { lat: -7.4482, lng: 112.7115, name: query };
    if (q.includes('juanda') || q.includes('bandara')) return { lat: -7.3798, lng: 112.7869, name: query };
    if (q.includes('barat') || q.includes('pakuwon')) return { lat: -7.2892, lng: 112.6757, name: query };
    if (q.includes('timur') || q.includes('galaxy')) return { lat: -7.2756, lng: 112.7808, name: query };
    if (q.includes('selatan') || q.includes('royal') || q.includes('ciputra')) return { lat: -7.2958, lng: 112.7310, name: query };
    return { lat: -7.2624, lng: 112.7388, name: query || 'Tunjungan Plaza 1-6' };
  }
  return { lat: found.lat, lng: found.lng, name: found.name };
}

function getNearbyLots() {
  const center = resolveCenter(state.query);
  const withDist = PARKING_LOTS.map(lot => ({
    ...lot,
    distance: haversineMeters(center.lat, center.lng, lot.lat, lot.lng),
    computedPrice: computeLotPrice(lot),
  }));

  // Take lots within 6 km, or closest 12 lots if sparse
  let nearby = withDist.filter(l => l.distance <= 6000);
  if (nearby.length < 8) {
    nearby = [...withDist].sort((a, b) => a.distance - b.distance).slice(0, 12);
  }

  const totalNearby = nearby.length;

  // Apply active filters
  let filtered = nearby.filter(l => {
    for (const f of state.activeFilters) {
      if (!l.tags.includes(f)) return false;
    }
    return true;
  });

  // Sort
  const sort = document.getElementById('sortSelect').value;
  if (sort === 'distance') filtered.sort((a, b) => a.distance - b.distance);
  else if (sort === 'price_asc') filtered.sort((a, b) => a.computedPrice - b.computedPrice);
  else if (sort === 'price_desc') filtered.sort((a, b) => b.computedPrice - a.computedPrice);
  else if (sort === 'slots') filtered.sort((a, b) => b.slots - a.slots);

  return { center, filtered, totalNearby };
}

// ══════════════════════════════════════════════════════════════
// 5. MAP ENGINE (GOOGLE MAPS JS API + LEAFLET FALLBACK)
// ══════════════════════════════════════════════════════════════
function showFallbackNotice(msg) {
  const toast = document.getElementById('mapFallbackToast');
  const txt   = document.getElementById('mapFallbackMsg');
  if (toast && txt) {
    txt.textContent = msg;
    toast.classList.add('show');
  }
}

function initMapEngine() {
  if (GOOGLE_MAPS_KEY) {
    loadGoogleMapsScript();
  } else {
    initLeafletMap();
  }
}

function loadGoogleMapsScript() {
  // Handle invalid API key / billing not enabled gracefully
  window.gm_authFailure = function() {
    fallbackToLeaflet('Google Maps API key belum aktif / billing belum diaktifkan — menampilkan peta cadangan.');
  };

  window.__initGoogleMaps = function() {
    clearTimeout(gMapsTimeout);
    if (mapProvider === 'leaflet') return; // already fell back
    try {
      initGoogleMap();
    } catch (err) {
      fallbackToLeaflet('Gagal memuat Google Maps — beralih ke peta cadangan.');
    }
  };

  const script = document.createElement('script');
  script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(GOOGLE_MAPS_KEY)}&v=weekly&language=id&region=ID&callback=__initGoogleMaps`;
  script.async = true;
  script.defer = true;
  script.onerror = function() {
    clearTimeout(gMapsTimeout);
    fallbackToLeaflet('Gagal menghubungi Google Maps API — menampilkan peta cadangan.');
  };
  document.head.appendChild(script);

  // Safety timeout if script hangs
  gMapsTimeout = setTimeout(() => {
    if (!mapReady) {
      fallbackToLeaflet('Google Maps lambat merespons — beralih ke peta cadangan.');
    }
  }, 8000);
}

function fallbackToLeaflet(reason) {
  if (mapProvider === 'leaflet' && mapReady) return;
  clearTimeout(gMapsTimeout);
  gmap = null;
  gInfoWindow = null;
  destMarker = null;
  lotMarkers = {};

  // Replace #map DOM node cleanly to remove Google Maps listeners
  const oldEl = document.getElementById('map');
  if (oldEl) {
    const freshEl = document.createElement('div');
    freshEl.id = 'map';
    oldEl.replaceWith(freshEl);
  }

  initLeafletMap();
  renderAll(true);
  if (reason) showFallbackNotice(reason);
}

function initGoogleMap() {
  const center = resolveCenter(state.query);
  mapProvider = 'google';
  gmap = new google.maps.Map(document.getElementById('map'), {
    center: { lat: center.lat, lng: center.lng },
    zoom: 15,
    disableDefaultUI: true,
    clickableIcons: false,
    gestureHandling: 'greedy',
  });
  gInfoWindow = new google.maps.InfoWindow();
  gmap.addListener('click', () => gInfoWindow.close());
  mapReady = true;
  renderAll(true);
}

function createGoogleHtmlOverlay(lat, lng, html, zIndex, onClick) {
  class HtmlOverlay extends google.maps.OverlayView {
    constructor() {
      super();
      this.position = new google.maps.LatLng(lat, lng);
      this.div = null;
      this.zIndex = zIndex || 500;
    }
    onAdd() {
      this.div = document.createElement('div');
      this.div.style.position = 'absolute';
      this.div.style.zIndex = String(this.zIndex);
      this.div.innerHTML = html;
      if (google.maps.OverlayView.preventMapHitsAndGesturesFrom) {
        google.maps.OverlayView.preventMapHitsAndGesturesFrom(this.div);
      }
      if (onClick) {
        this.div.addEventListener('click', e => {
          e.stopPropagation();
          onClick();
        });
      }
      const panes = this.getPanes();
      if (panes && panes.overlayMouseTarget) {
        panes.overlayMouseTarget.appendChild(this.div);
      }
    }
    draw() {
      if (!this.div) return;
      const projection = this.getProjection();
      if (!projection) return;
      const pt = projection.fromLatLngToDivPixel(this.position);
      if (pt) {
        this.div.style.left = pt.x + 'px';
        this.div.style.top  = pt.y + 'px';
      }
    }
    onRemove() {
      if (this.div && this.div.parentNode) {
        this.div.parentNode.removeChild(this.div);
      }
      this.div = null;
    }
    setZ(z) {
      this.zIndex = z;
      if (this.div) this.div.style.zIndex = String(z);
    }
  }
  const ov = new HtmlOverlay();
  ov.setMap(gmap);
  return ov;
}

function initLeafletMap() {
  const center = resolveCenter(state.query);
  mapProvider = 'leaflet';
  map = L.map('map', {
    center: [center.lat, center.lng],
    zoom: 15,
    zoomControl: false,
  });

  // OpenStreetMap standard tiles (100% gratis, tanpa API key)
  const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19,
  }).addTo(map);

  // Fallback to Esri World Street Map if OSM tiles fail
  osm.on('tileerror', function() {
    if (!map._esriFallback) {
      map._esriFallback = true;
      L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri',
        maxZoom: 19,
      }).addTo(map);
    }
  });
  mapReady = true;
}

function zoomMapIn() {
  if (!mapReady) return;
  if (mapProvider === 'google' && gmap) gmap.setZoom((gmap.getZoom() || 15) + 1);
  else if (map) map.zoomIn();
}

function zoomMapOut() {
  if (!mapReady) return;
  if (mapProvider === 'google' && gmap) gmap.setZoom((gmap.getZoom() || 15) - 1);
  else if (map) map.zoomOut();
}

function resizeMap() {
  if (!mapReady) return;
  if (mapProvider === 'google' && gmap) {
    google.maps.event.trigger(gmap, 'resize');
  } else if (map) {
    map.invalidateSize();
  }
}

// ══════════════════════════════════════════════════════════════
// 6. RENDER LIST + MAP MARKERS
// ══════════════════════════════════════════════════════════════
function renderAll(panToCenter = false) {
  const { center, filtered, totalNearby } = getNearbyLots();
  const durLabel = formatDurationLabel(getDurationHours());

  // Update titles & counters
  document.getElementById('sbTitle').textContent = `Parkir dekat ${state.query}`;
  document.getElementById('listingCount').textContent = `Menampilkan ${filtered.length} dari ${totalNearby} lokasi`;
  document.title = `Cari Parkir – ${state.query} | SmartParking`;

  // Update URL bar cleanly without reload
  const params = new URLSearchParams({
    q: state.query,
    mode: state.mode,
    masuk: state.masuk,
    keluar: state.keluar,
  });
  history.replaceState(null, '', `${window.location.pathname}?${params.toString()}`);

  // Render Sidebar List
  const listEl = document.getElementById('lotList');
  if (filtered.length === 0) {
    listEl.innerHTML = `
      <div class="empty-state">
        <h3>Tidak ada lokasi yang cocok</h3>
        <p>Coba hapus beberapa filter untuk melihat semua tempat parkir di sekitar ${escapeHtml(state.query)}.</p>
        <button type="button" class="btn-reserve" onclick="clearFilters()">Reset Filter</button>
      </div>
    `;
  } else {
    listEl.innerHTML = filtered.map(lot => {
      const isSelected = state.selectedLotId === lot.id;
      const slotClass = lot.slots > 20 ? 'slot-ok' : 'slot-low';
      return `
        <div class="lot-card ${isSelected ? 'active' : ''}" id="card-${lot.id}"
          onmouseenter="highlightMarker(${lot.id}, true)"
          onmouseleave="highlightMarker(${lot.id}, false)"
          onclick="selectLot(${lot.id}, true)">
          <div class="lot-top">
            <img src="${lot.photo}" alt="${lot.name}" class="lot-thumb" loading="lazy"/>
            <div class="lot-info">
              <div class="lot-name">${lot.name}</div>
              <div class="lot-addr">${lot.entrance}</div>
              <div class="lot-submeta">
                <span>${formatDistance(lot.distance)}</span>
                <span>•</span>
                <span><span class="slot-dot ${slotClass}"></span> ${lot.slots} slot</span>
              </div>
            </div>
            <div class="lot-price-col">
              ${lot.driveUp
                ? `<div class="driveup-badge">P+ Drive-up</div>`
                : `<div class="lot-price">${formatRp(lot.computedPrice)}</div>
                   <div class="lot-dur">${durLabel}</div>`
              }
            </div>
          </div>
          <div class="lot-actions">
            <button type="button" class="btn-detail" style="padding:8px 11px;margin-right:auto;color:${FAVORITE_IDS.has(lot.id) ? '#ef4444' : '#6b7280'};"
              title="${FAVORITE_IDS.has(lot.id) ? 'Hapus dari Favorit' : 'Simpan ke Favorit'}"
              onclick="event.stopPropagation();toggleFavLot(${lot.id}, this)">
              ${FAVORITE_IDS.has(lot.id) ? '♥' : '♡'}
            </button>
            <button type="button" class="btn-detail" onclick="event.stopPropagation();openDetail(${lot.id})">Detail</button>
            ${lot.driveUp ? '' : `<button type="button" class="btn-reserve" onclick="event.stopPropagation();openReserve(${lot.id})">Reservasi</button>`}
          </div>
        </div>
      `;
    }).join('');
  }

  if (!mapReady) return;

  // Clear existing map markers
  if (mapProvider === 'google') {
    if (gInfoWindow) gInfoWindow.close();
    Object.values(lotMarkers).forEach(m => m.instance.setMap(null));
    if (destMarker) destMarker.setMap(null);
  } else {
    Object.values(lotMarkers).forEach(m => map.removeLayer(m.instance));
    if (destMarker) map.removeLayer(destMarker);
  }
  lotMarkers = {};

  // Add Destination Center Pin
  const destHtml = `<div class="dest-pin" title="${escapeHtml(state.query)}"></div>`;
  if (mapProvider === 'google') {
    destMarker = createGoogleHtmlOverlay(center.lat, center.lng, destHtml, 900, null);
  } else {
    destMarker = L.marker([center.lat, center.lng], {
      icon: L.divIcon({ className: 'dest-pin-wrap', html: destHtml, iconSize: [0, 0] }),
      zIndexOffset: 900,
    }).addTo(map).bindTooltip(escapeHtml(state.query), { direction: 'top', offset: [0, -34] });
  }

  // Add Parking Price Pill Markers
  const boundsPts = [[center.lat, center.lng]];
  filtered.forEach(lot => {
    const isSel = state.selectedLotId === lot.id;
    const pillClass = `price-pill ${lot.driveUp ? 'driveup' : ''} ${isSel ? 'highlighted' : ''}`;
    const pillHtml  = `<div class="${pillClass}" id="pill-${lot.id}">${formatPillPrice(lot)}</div>`;
    const zIdx      = isSel ? 1200 : (lot.driveUp ? 100 : 500);
    const popupHtml = `
      <div class="pop-card">
        <div class="pop-title">${lot.name}</div>
        <div class="pop-addr">${lot.entrance}<br><b>${formatDistance(lot.distance)}</b> • ${lot.slots} slot tersedia</div>
        <div class="pop-foot">
          <div>
            <div class="pop-price">${lot.driveUp ? 'Drive-up' : formatRp(lot.computedPrice)}</div>
            <div style="font-size:11px;color:#6b7280">${lot.driveUp ? 'Bayar di tempat' : durLabel}</div>
          </div>
          <div style="display:flex;gap:6px;">
            <button type="button" class="pop-btn" style="background:#f3f4f6;color:#111827;" onclick="openDetail(${lot.id})">Detail</button>
            ${lot.driveUp ? '' : `<button type="button" class="pop-btn" onclick="openReserve(${lot.id})">Reservasi</button>`}
          </div>
        </div>
      </div>
    `;

    if (mapProvider === 'google') {
      const ov = createGoogleHtmlOverlay(lot.lat, lot.lng, pillHtml, zIdx, () => {
        selectLot(lot.id, false);
        openLotPopup(lot.id);
      });
      lotMarkers[lot.id] = { lat: lot.lat, lng: lot.lng, popupHtml, instance: ov };
    } else {
      const marker = L.marker([lot.lat, lot.lng], {
        icon: L.divIcon({ className: 'price-marker-wrap', html: pillHtml, iconSize: [0, 0] }),
        zIndexOffset: zIdx,
      }).addTo(map);
      marker.bindPopup(popupHtml, { closeButton: true, offset: [0, -14] });
      marker.on('click', () => selectLot(lot.id, false));
      lotMarkers[lot.id] = { lat: lot.lat, lng: lot.lng, popupHtml, instance: marker };
    }

    if (lot.distance <= 2500) boundsPts.push([lot.lat, lot.lng]);
  });

  if (panToCenter) {
    if (mapProvider === 'google') {
      if (boundsPts.length > 1) {
        const bounds = new google.maps.LatLngBounds();
        boundsPts.forEach(([la, ln]) => bounds.extend({ lat: la, lng: ln }));
        gmap.fitBounds(bounds, 60);
        google.maps.event.addListenerOnce(gmap, 'idle', () => {
          if (gmap && gmap.getZoom() > 16) gmap.setZoom(16);
        });
      } else {
        gmap.setCenter({ lat: center.lat, lng: center.lng });
        gmap.setZoom(15);
      }
    } else {
      if (boundsPts.length > 1) {
        map.fitBounds(boundsPts, { padding: [60, 60], maxZoom: 16 });
      } else {
        map.setView([center.lat, center.lng], 15);
      }
    }
  }
}

function openLotPopup(lotId) {
  const entry = lotMarkers[lotId];
  if (!entry) return;
  if (mapProvider === 'google' && gmap && gInfoWindow) {
    gInfoWindow.setContent(entry.popupHtml);
    gInfoWindow.setPosition({ lat: entry.lat, lng: entry.lng });
    gInfoWindow.setOptions({ pixelOffset: new google.maps.Size(0, -18) });
    gInfoWindow.open(gmap);
  } else if (entry.instance && entry.instance.openPopup) {
    entry.instance.openPopup();
  }
}

function highlightMarker(lotId, on) {
  const pill  = document.getElementById('pill-' + lotId);
  const entry = lotMarkers[lotId];
  if (!pill || !entry) return;
  const active = on || state.selectedLotId === lotId;
  pill.classList.toggle('highlighted', active);
  const z = active ? 1300 : 500;
  if (mapProvider === 'google') {
    entry.instance.setZ(z);
  } else {
    entry.instance.setZIndexOffset(z);
  }
}

function selectLot(lotId, panMap = true) {
  const prev = state.selectedLotId;
  state.selectedLotId = lotId;

  if (prev && prev !== lotId) {
    document.getElementById('card-' + prev)?.classList.remove('active');
    highlightMarker(prev, false);
  }

  const card = document.getElementById('card-' + lotId);
  if (card) {
    card.classList.add('active');
    if (!panMap) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  highlightMarker(lotId, true);

  const entry = lotMarkers[lotId];
  if (entry && panMap && mapReady) {
    if (mapProvider === 'google' && gmap) {
      gmap.panTo({ lat: entry.lat, lng: entry.lng });
    } else if (map) {
      map.panTo([entry.lat, entry.lng], { animate: true, duration: 0.45 });
    }
    openLotPopup(lotId);
  }
}

function recenterMap() {
  if (!mapReady) return;
  const center = resolveCenter(state.query);
  if (mapProvider === 'google' && gmap) {
    gmap.panTo({ lat: center.lat, lng: center.lng });
    gmap.setZoom(15);
  } else if (map) {
    map.flyTo([center.lat, center.lng], 15, { duration: 0.5 });
  }
}

// ══════════════════════════════════════════════════════════════
// 7. TOP SEARCH BAR AUTOCOMPLETE & CONTROLS
// ══════════════════════════════════════════════════════════════
const topInput = document.getElementById('topSearchInput');
const topDd    = document.getElementById('topDropdown');
const btnClear = document.getElementById('btnClearSearch');

function syncClearBtn() {
  btnClear.classList.toggle('visible', topInput.value.trim().length > 0);
}

function clearTopSearch() {
  topInput.value = '';
  syncClearBtn();
  topInput.focus();
  renderTopDropdown();
}

function renderTopDropdown() {
  const q = topInput.value.trim().toLowerCase();
  if (!q) {
    state.ddFiltered = [];
    topDd.innerHTML = `
      <div class="dd-row" onmousedown="useGeoLocation()">
        <div class="dd-icon dark">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="white"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
        </div>
        <div>
          <div style="font-size:13.5px;font-weight:700;color:#111827;">Gunakan lokasi saya saat ini</div>
          <div style="font-size:12px;color:#6b7280;">Temukan tempat parkir terdekat dari posisi Anda</div>
        </div>
      </div>
      ${DESTINATIONS.slice(0, 5).map((d, i) => `
        <div class="dd-row" onmousedown="pickDestination('${d.name.replace(/'/g,"\\'")}', ${d.lat}, ${d.lng})">
          <div class="dd-icon">${d.icon}</div>
          <div>
            <div style="font-size:13.5px;font-weight:600;color:#111827;">${d.name}</div>
            <div style="font-size:12px;color:#9ca3af;">${d.area}</div>
          </div>
        </div>
      `).join('')}
    `;
    topDd.classList.add('open');
    return;
  }

  const matches = DESTINATIONS.filter(d =>
    d.name.toLowerCase().includes(q) || d.area.toLowerCase().includes(q)
  ).slice(0, 7);

  state.ddFiltered = matches;
  state.ddHighlight = -1;

  if (matches.length === 0) {
    topDd.innerHTML = `<div style="padding:14px 16px;font-size:13px;color:#6b7280;">Tekan Enter untuk cari area "<b>${escapeHtml(topInput.value)}</b>"</div>`;
  } else {
    const re = new RegExp(`(${q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')})`, 'gi');
    topDd.innerHTML = matches.map((d, i) => `
      <div class="dd-row" data-i="${i}" onmousedown="pickDestination('${d.name.replace(/'/g,"\\'")}', ${d.lat}, ${d.lng})">
        <div class="dd-icon">${d.icon}</div>
        <div>
          <div style="font-size:13.5px;font-weight:600;color:#111827;">${d.name.replace(re, '<mark style="background:#fef08a;padding:0 1px;border-radius:2px;">$1</mark>')}</div>
          <div style="font-size:12px;color:#9ca3af;">${d.area}</div>
        </div>
      </div>
    `).join('');
  }
  topDd.classList.add('open');
}

function pickDestination(name, lat = null, lng = null) {
  state.query = name;
  state.centerLat = lat;
  state.centerLng = lng;
  state.selectedLotId = null;
  topInput.value = name;
  syncClearBtn();
  topDd.classList.remove('open');
  renderAll(true);
}

function useGeoLocation() {
  topDd.classList.remove('open');
  if (!navigator.geolocation) {
    pickDestination('Tunjungan Plaza 1-6', -7.2624, 112.7388);
    return;
  }
  navigator.geolocation.getCurrentPosition(
    pos => pickDestination('Lokasi Saya', pos.coords.latitude, pos.coords.longitude),
    ()  => pickDestination('Tunjungan Plaza 1-6', -7.2624, 112.7388),
    { timeout: 5000 }
  );
}

topInput.addEventListener('focus', () => { syncClearBtn(); renderTopDropdown(); });
topInput.addEventListener('input', () => { syncClearBtn(); renderTopDropdown(); });
topInput.addEventListener('keydown', e => {
  const rows = topDd.querySelectorAll('.dd-row[data-i]');
  if (e.key === 'ArrowDown') {
    e.preventDefault();
    state.ddHighlight = Math.min(state.ddHighlight + 1, rows.length - 1);
    rows.forEach((r, i) => r.classList.toggle('hl', i === state.ddHighlight));
  } else if (e.key === 'ArrowUp') {
    e.preventDefault();
    state.ddHighlight = Math.max(state.ddHighlight - 1, 0);
    rows.forEach((r, i) => r.classList.toggle('hl', i === state.ddHighlight));
  } else if (e.key === 'Enter') {
    e.preventDefault();
    if (state.ddHighlight >= 0 && state.ddFiltered[state.ddHighlight]) {
      const d = state.ddFiltered[state.ddHighlight];
      pickDestination(d.name, d.lat, d.lng);
    } else if (state.ddFiltered.length > 0) {
      const d = state.ddFiltered[0];
      pickDestination(d.name, d.lat, d.lng);
    } else if (topInput.value.trim()) {
      pickDestination(topInput.value.trim());
    }
  } else if (e.key === 'Escape') {
    topDd.classList.remove('open');
  }
});

// Mode switch
function switchMode(mode) {
  state.mode = mode;
  document.getElementById('btnModeRes').classList.toggle('active', mode === 'reservasi');
  document.getElementById('btnModeBul').classList.toggle('active', mode === 'bulanan');
  const showTime = mode === 'reservasi';
  document.getElementById('pillDivider').style.display = showTime ? '' : 'none';
  document.getElementById('timeTrigger').style.display = showTime ? '' : 'none';
  document.getElementById('timePopover').classList.remove('open');
  renderAll(false);
}

// Time popover
function toggleTimePopover() {
  document.getElementById('timePopover').classList.toggle('open');
}
function applyTimeRange() {
  state.masuk = document.getElementById('inpMasuk').value;
  state.keluar = document.getElementById('inpKeluar').value;
  updateTimeDisplay();
  document.getElementById('timePopover').classList.remove('open');
  renderAll(false);
}

// Filters
function toggleFilters() {
  document.getElementById('filterChips').classList.toggle('open');
}
function toggleChip(btn) {
  const key = btn.dataset.filter;
  if (state.activeFilters.has(key)) {
    state.activeFilters.delete(key);
    btn.classList.remove('active');
  } else {
    state.activeFilters.add(key);
    btn.classList.add('active');
  }
  updateFilterBadge();
  renderAll(false);
}
function clearFilters() {
  state.activeFilters.clear();
  document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
  updateFilterBadge();
  renderAll(false);
}
function updateFilterBadge() {
  const n = state.activeFilters.size;
  const badge = document.getElementById('filterCount');
  const btn = document.getElementById('btnToggleFilters');
  badge.textContent = n;
  badge.style.display = n > 0 ? 'inline-block' : 'none';
  btn.classList.toggle('has-active', n > 0);
}

// Sidebar collapse
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const btn = document.getElementById('sbToggle');
  sb.classList.toggle('collapsed');
  btn.classList.toggle('is-collapsed');
  setTimeout(() => resizeMap(), 300);
}

// Account dropdown
function toggleAccMenu() {
  document.getElementById('accDd')?.classList.toggle('open');
}

// Outside clicks close popovers
document.addEventListener('click', e => {
  if (!document.getElementById('searchPill').contains(e.target)) {
    topDd.classList.remove('open');
    document.getElementById('timePopover').classList.remove('open');
  }
  const acc = document.getElementById('accWrap');
  if (acc && !acc.contains(e.target)) {
    document.getElementById('accDd')?.classList.remove('open');
  }
});

// ══════════════════════════════════════════════════════════════
// 8. DETAIL & RESERVATION MODALS
// ══════════════════════════════════════════════════════════════
async function toggleFavLot(lotId, btn) {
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
      body: JSON.stringify({ parking_lot_id: lotId }),
    });
    if (!res.ok) return;
    const data = await res.json();
    if (data.favorited) FAVORITE_IDS.add(lotId);
    else FAVORITE_IDS.delete(lotId);
    if (btn) {
      btn.textContent = data.favorited ? '♥' : '♡';
      btn.style.color = data.favorited ? '#ef4444' : '#6b7280';
      btn.title = data.favorited ? 'Hapus dari Favorit' : 'Simpan ke Favorit';
    }
  } catch (e) {}
}

function openDetail(lotId) {
  const params = new URLSearchParams({
    q: state.query,
    mode: state.mode,
    masuk: state.masuk,
    keluar: state.keluar,
  });
  window.location.href = `{{ url('/parkir') }}/${lotId}?${params.toString()}`;
}

function openReserve(lotId) {
  const lot = PARKING_LOTS.find(l => l.id === lotId);
  if (!lot) return;
  const price = computeLotPrice(lot);
  const adminFee = 2000;
  const total = price + adminFee;
  const dur = formatDurationLabel(getDurationHours());

  document.getElementById('reserveModalContent').innerHTML = `
    <div style="padding:18px 24px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
      <div>
        <div style="font-size:16px;font-weight:800;color:#111827;">Konfirmasi Reservasi Parkir</div>
        <div style="font-size:12px;color:#6b7280;margin-top:2px;">${lot.name}</div>
      </div>
      <button type="button" style="border:none;background:#f3f4f6;width:30px;height:30px;border-radius:50%;font-size:18px;cursor:pointer;" onclick="closeModal('reserveModal')">×</button>
    </div>
    <form class="modal-body" onsubmit="confirmBooking(event, ${lot.id})">
      <div class="form-grp">
        <label>Nomor Polisi Kendaraan</label>
        <input type="text" id="bkPlate" value="${escapeHtml(DEFAULT_VEHICLE?.plate || '')}" placeholder="Contoh: L 1234 AB" required style="text-transform:uppercase;font-weight:700;letter-spacing:.5px;"/>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-grp">
          <label>Jenis Kendaraan</label>
          <select id="bkVehicle">
            <option value="Mobil" ${DEFAULT_VEHICLE?.type === 'Mobil' ? 'selected' : ''}>Mobil</option>
            <option value="SUV / MPV" ${DEFAULT_VEHICLE?.type === 'SUV / MPV' ? 'selected' : ''}>SUV / MPV</option>
            <option value="Motor" ${DEFAULT_VEHICLE?.type === 'Motor' ? 'selected' : ''}>Motor</option>
          </select>
        </div>
        <div class="form-grp">
          <label>Pembayaran</label>
          <select id="bkPay">
            <option value="QRIS">QRIS (Instan)</option>
            <option value="GoPay / OVO">GoPay / OVO</option>
            <option value="Virtual Account">Virtual Account</option>
          </select>
        </div>
      </div>

      <div class="summary-box">
        <div class="sum-row"><span>Tipe Paket</span><b>${state.mode === 'bulanan' ? 'Parkir Bulanan' : 'Reservasi Harian'}</b></div>
        ${state.mode === 'reservasi' ? `
          <div class="sum-row"><span>Waktu Masuk</span><b>${formatShortDate(state.masuk)}</b></div>
          <div class="sum-row"><span>Waktu Keluar</span><b>${formatShortDate(state.keluar)}</b></div>
        ` : ''}
        <div class="sum-row"><span>Tarif Parkir (${dur})</span><span>${formatRp(price)}</span></div>
        <div class="sum-row"><span>Biaya Layanan</span><span>${formatRp(adminFee)}</span></div>
        <div class="sum-row total"><span>Total Bayar</span><span>${formatRp(total)}</span></div>
      </div>

      <div id="bkFormErr" style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:8px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:12.5px;font-weight:500;"></div>
      <button type="submit" class="modal-cta blue" id="btnConfirmBk">Bayar & Konfirmasi Reservasi</button>
    </form>
  `;
  document.getElementById('reserveModal').classList.add('open');
}

async function confirmBooking(e, lotId) {
  e.preventDefault();
  const lot = PARKING_LOTS.find(l => l.id === lotId);
  const btn = document.getElementById('btnConfirmBk');
  const errBox = document.getElementById('bkFormErr');
  if (errBox) errBox.style.display = 'none';
  if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan ke database...'; }

  const plate = document.getElementById('bkPlate').value.trim().toUpperCase();
  const vehicle = document.getElementById('bkVehicle').value;
  const pay = document.getElementById('bkPay').value;

  try {
    const res = await fetch(`{{ route('reservations.store') }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
      },
      body: JSON.stringify({
        parking_lot_id: lotId,
        booking_type: state.mode,
        plate_number: plate,
        vehicle_type: vehicle,
        payment_method: pay,
        check_in: state.masuk,
        check_out: state.keluar,
      }),
    });
    const data = await res.json();
    if (!res.ok) {
      throw new Error(data.message || 'Gagal menyimpan reservasi.');
    }

    const r = data.reservation;
    if (lot && lot.slots > 0) lot.slots -= 1;
    state.bookings.unshift(r);
    renderAll(false);

    document.getElementById('reserveModalContent').innerHTML = `
      <div class="modal-body ticket-box">
        <div style="width:52px;height:52px;border-radius:50%;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
        </div>
        <h2 class="modal-title">Reservasi Berhasil!</h2>
        <p class="modal-addr" style="margin-bottom:12px;">Tersimpan di database. Tunjukkan kode ini saat masuk gate.</p>
        <div class="ticket-code">${escapeHtml(r.code)}</div>

        <div style="width:124px;height:124px;margin:0 auto 16px;padding:10px;border:1px solid #e5e7eb;border-radius:12px;background:#fff;">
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

        <div class="summary-box" style="text-align:left;">
          <div class="sum-row"><span>Lokasi</span><b>${escapeHtml(r.lotName)}</b></div>
          ${r.slot ? `<div class="sum-row"><span>Area / Slot</span><b>${escapeHtml(r.area || 'Utama')} • ${escapeHtml(r.slot)}</b></div>` : ''}
          <div class="sum-row"><span>Kendaraan</span><b>${escapeHtml(r.plate)} (${escapeHtml(r.vehicle)})</b></div>
          <div class="sum-row"><span>Durasi</span><b>${escapeHtml(r.time)}</b></div>
          <div class="sum-row total"><span>Lunas (${escapeHtml(r.pay)})</span><span style="color:#16a34a;">${formatRp(r.total)}</span></div>
        </div>

        <button type="button" class="modal-cta" onclick="closeModal('reserveModal')">Selesai</button>
      </div>
    `;
  } catch (err) {
    if (errBox) {
      errBox.textContent = err.message;
      errBox.style.display = 'block';
    }
    if (btn) { btn.disabled = false; btn.textContent = 'Bayar & Konfirmasi Reservasi'; }
  }
}

async function cancelFromList(code) {
  try {
    const res = await fetch(`{{ url('/reservasi') }}/${encodeURIComponent(code)}`, {
      method: 'DELETE',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
    });
    if (!res.ok) return;
    const removed = state.bookings.find(b => b.code === code);
    state.bookings = state.bookings.filter(b => b.code !== code);
    if (removed) {
      const lot = PARKING_LOTS.find(l => l.id === removed.lotId);
      if (lot) lot.slots += 1;
      renderAll(false);
    }
    renderMyBookingsModal();
  } catch (e) {}
}

function showMyBookings(e) {
  e.preventDefault();
  toggleAccMenu();
  renderMyBookingsModal();
}

function renderMyBookingsModal() {
  const list = state.bookings;
  document.getElementById('detailModalContent').innerHTML = `
    <div style="padding:18px 24px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
      <div style="font-size:16px;font-weight:800;color:#111827;">Sesi Parkir Saya</div>
      <button type="button" style="border:none;background:#f3f4f6;width:30px;height:30px;border-radius:50%;font-size:18px;cursor:pointer;" onclick="closeModal('detailModal')">×</button>
    </div>
    <div class="modal-body">
      ${list.length === 0
        ? `<p style="color:#6b7280;text-align:center;padding:24px 0;">Belum ada reservasi aktif. Pilih lokasi parkir lalu klik <b>Reservasi</b>.</p>`
        : list.map(b => `
            <div class="summary-box" style="margin-bottom:10px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;gap:8px;">
                <b style="font-size:13.5px;color:#111827;">${escapeHtml(b.lotName)}</b>
                <span style="background:#dcfce7;color:#166534;font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;flex-shrink:0;">${escapeHtml(b.code)}</span>
              </div>
              <div style="font-size:12px;color:#6b7280;">${b.slot ? `Slot <b>${escapeHtml(b.slot)}</b> • ` : ''}${escapeHtml(b.plate)} • ${escapeHtml(b.vehicle)} • ${escapeHtml(b.time)}</div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                <span style="font-size:13px;font-weight:700;color:#111827;">${formatRp(b.total)} (${escapeHtml(b.pay)})</span>
                <button type="button" onclick="cancelFromList('${escapeHtml(b.code)}')" style="border:none;background:#fee2e2;color:#dc2626;padding:4px 10px;border-radius:6px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:inherit;">Batalkan</button>
              </div>
            </div>
          `).join('')
      }
      <button type="button" class="modal-cta" onclick="closeModal('detailModal')">Tutup</button>
    </div>
  `;
  document.getElementById('detailModal').classList.add('open');
}

function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

// ══════════════════════════════════════════════════════════════
// 9. BOOTSTRAP
// ══════════════════════════════════════════════════════════════
syncClearBtn();
updateTimeDisplay();
renderAll(false);
initMapEngine();
if (mapReady) renderAll(true);
</script>
</body>
</html>
