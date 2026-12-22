<?php
declare(strict_types=1);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laundry Internal</title>
  <style>
    :root {
      --navy-950: #0a1d37;
      --navy-900: #0f2b4c;
      --navy-800: #14467a;
      --navy-700: #1d5ca0;
      --sky-200: #bfdbfe;
      --sky-100: #e8f1fb;
      --sky-50: #f3f8fe;
      --bg: #f1f5f9;
      --surface: #ffffff;
      --border: #e2e8f0;
      --border-strong: #cbd5e1;
      --text: #0f172a;
      --text-soft: #475569;
      --text-muted: #64748b;

      --ok-bg: #ecfdf5;
      --ok-border: #a7f3d0;
      --ok-text: #065f46;

      --warn-bg: #fffbeb;
      --warn-border: #fde68a;
      --warn-text: #92400e;

      --err-bg: #fef2f2;
      --err-border: #fecaca;
      --err-text: #991b1b;

      --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
      --shadow-md: 0 6px 20px rgba(15, 23, 42, 0.06), 0 2px 6px rgba(15, 23, 42, 0.04);
      --shadow-lg: 0 20px 44px rgba(15, 23, 42, 0.18);
      --radius: 14px;
      --radius-sm: 9px;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font: 14.5px/1.55 "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      -webkit-font-smoothing: antialiased;
    }

    body.modal-open { overflow: hidden; }

    /* Top Header */
    .topbar {
      background: linear-gradient(135deg, var(--navy-950) 0%, var(--navy-800) 100%);
      color: #fff;
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      position: sticky;
      top: 0;
      z-index: 40;
      box-shadow: 0 4px 16px rgba(10, 29, 55, 0.2);
    }

    .topbar-inner {
      max-width: 1240px;
      margin: 0 auto;
      padding: 13px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-icon {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.22), rgba(147, 197, 253, 0.16));
      border: 1px solid rgba(255, 255, 255, 0.28);
      display: grid;
      place-items: center;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
    }

    .brand h1 {
      margin: 0;
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.02em;
      line-height: 1.15;
    }

    .brand-sub {
      font-size: 12.5px;
      color: rgba(232, 241, 251, 0.86);
      margin-top: 2px;
    }

    .topbar-user {
      display: none;
      align-items: center;
      gap: 10px;
    }

    .user-pill {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.22);
      padding: 5px 12px 5px 6px;
      border-radius: 999px;
      font-size: 13px;
    }

    .user-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #fff;
      color: var(--navy-900);
      font-weight: 800;
      font-size: 12px;
      display: grid;
      place-items: center;
    }

    .user-meta strong { display: block; line-height: 1.15; font-size: 13px; }
    .user-meta span { font-size: 11px; color: rgba(232, 241, 251, 0.82); }

    .btn-logout {
      width: auto;
      margin: 0;
      padding: 8px 14px;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.14);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.28);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-logout:hover { background: rgba(255, 255, 255, 0.24); }

    /* Main Container */
    main {
      max-width: 1240px;
      margin: 22px auto 48px;
      padding: 0 20px;
    }

    /* Login Card */
    #loginBox {
      max-width: 430px;
      margin: 56px auto;
      padding: 0;
      overflow: hidden;
      box-shadow: var(--shadow-lg);
    }

    .login-banner {
      background: linear-gradient(135deg, var(--navy-900) 0%, var(--navy-700) 100%);
      color: #fff;
      padding: 24px 26px 20px;
    }

    .login-banner h2 { margin: 0; color: #fff; font-size: 20px; }
    .login-banner p { margin: 6px 0 0; font-size: 13px; color: rgba(232, 241, 251, 0.9); }
    .login-body { padding: 22px 26px 26px; }

    /* Action Bar */
    .action-bar {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 16px 20px;
      box-shadow: var(--shadow-sm);
      margin-bottom: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    .action-title h2 {
      margin: 0;
      font-size: 18px;
      font-weight: 800;
      color: var(--navy-900);
      letter-spacing: -0.015em;
    }

    .action-title p {
      margin: 3px 0 0;
      font-size: 13px;
      color: var(--text-muted);
    }

    .action-buttons {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    /* Stat Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }

    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-top: 3px solid var(--navy-800);
      border-radius: var(--radius);
      padding: 16px 18px;
      box-shadow: var(--shadow-sm);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .stat-card.accent-navy { border-top-color: var(--navy-800); }
    .stat-card.accent-kilat { border-top-color: #dc2626; }
    .stat-card.accent-reguler { border-top-color: #0284c7; }
    .stat-card.accent-proses { border-top-color: #16a34a; }

    .stat-label { font-size: 12.5px; font-weight: 600; color: var(--text-muted); margin-bottom: 4px; }
    .stat-value { font-size: 27px; font-weight: 800; color: var(--navy-900); line-height: 1.1; font-variant-numeric: tabular-nums; }
    .stat-foot { font-size: 11.5px; color: var(--text-muted); margin-top: 4px; }

    .stat-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .stat-icon.navy { background: var(--sky-100); color: var(--navy-800); }
    .stat-icon.kilat { background: #fee2e2; color: #b91c1c; }
    .stat-icon.reguler { background: #e0f2fe; color: #0369a1; }
    .stat-icon.proses { background: #dcfce7; color: #15803d; }

    /* Tab Navigation */
    .tabs-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }

    .tab-nav {
      display: inline-flex;
      background: #e2e8f0;
      padding: 4px;
      border-radius: 12px;
      gap: 4px;
      flex-wrap: wrap;
    }

    .tab-btn {
      width: auto;
      margin: 0;
      padding: 8px 16px;
      border-radius: 9px;
      background: transparent;
      color: var(--text-soft);
      border: none;
      font-size: 13.5px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .tab-btn:hover { background: rgba(255, 255, 255, 0.55); color: var(--navy-900); }

    .tab-btn.active {
      background: var(--surface);
      color: var(--navy-900);
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .tab-count {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 22px;
      height: 20px;
      padding: 0 6px;
      border-radius: 999px;
      font-size: 11.5px;
      font-weight: 800;
      background: var(--sky-100);
      color: var(--navy-800);
    }

    .tab-btn.active .tab-count {
      background: var(--navy-800);
      color: #fff;
    }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; animation: fadeIn 0.16s ease-out; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Card Surface */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 20px 22px;
      box-shadow: var(--shadow-md);
      margin-bottom: 18px;
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      padding-bottom: 14px;
      margin-bottom: 16px;
      border-bottom: 1px solid var(--border);
      flex-wrap: wrap;
    }

    .card-title-wrap {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .section-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: linear-gradient(145deg, #f0f7ff, #dcebfa);
      color: var(--navy-800);
      border: 1px solid #c9dff7;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    h2 { margin: 0; font-size: 17px; font-weight: 800; color: var(--navy-900); letter-spacing: -0.015em; }
    .card-subtitle { font-size: 12.5px; color: var(--text-muted); margin-top: 2px; }

    /* Buttons */
    button {
      font: inherit;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      width: 100%;
      padding: 10px 15px;
      border-radius: var(--radius-sm);
      border: 1px solid transparent;
      background: var(--navy-800);
      color: #fff;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
    }

    button:hover { background: var(--navy-900); }
    button:active { transform: translateY(1px); }
    button:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

    button.btn-cta {
      width: auto;
      padding: 10px 16px;
      font-size: 13.5px;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(20, 70, 122, 0.2);
    }

    button.btn-cta-soft {
      width: auto;
      padding: 10px 16px;
      font-size: 13.5px;
      font-weight: 700;
      background: var(--sky-50);
      color: var(--navy-800);
      border-color: var(--sky-200);
    }

    button.btn-cta-soft:hover { background: var(--sky-100); border-color: #93c5fd; }

    button.ai-btn {
      background: var(--sky-50);
      color: var(--navy-800);
      border-color: #93c5fd;
    }

    button.ai-btn:hover { background: var(--sky-100); }

    button.secondary {
      background: #f8fafc;
      color: var(--text);
      border-color: var(--border-strong);
    }

    button.secondary:hover { background: #eef2f7; }

    button.small {
      width: auto;
      padding: 6px 12px;
      font-size: 12.5px;
      border-radius: 7px;
    }

    /* Form Controls */
    .form-grid-2 {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
    }

    .field { margin-bottom: 12px; }

    label {
      display: block;
      font-weight: 600;
      margin: 0 0 5px;
      font-size: 13px;
      color: var(--text);
    }

    input, select, textarea {
      font: inherit;
      width: 100%;
      padding: 9px 11px;
      border: 1px solid var(--border-strong);
      border-radius: var(--radius-sm);
      background: #fff;
      color: var(--text);
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--navy-700);
      box-shadow: 0 0 0 3px rgba(29, 92, 160, 0.15);
    }

    textarea { min-height: 74px; resize: vertical; }
    .hint { font-size: 12px; color: var(--text-muted); margin: 6px 0 0; }

    .search-row { display: flex; gap: 8px; align-items: stretch; margin-bottom: 14px; }
    .search-row input { flex: 1; }
    .search-row button { width: auto; padding: 0 18px; white-space: nowrap; }

    /* Alerts */
    .message {
      padding: 10px 13px;
      border-radius: 9px;
      margin: 0 0 14px;
      display: none;
      font-size: 13.5px;
      font-weight: 500;
      border: 1px solid transparent;
    }

    .message.error { background: var(--err-bg); border-color: var(--err-border); color: var(--err-text); }
    .message.warning { background: var(--warn-bg); border-color: var(--warn-border); color: var(--warn-text); }
    .message.success { background: var(--ok-bg); border-color: var(--ok-border); color: var(--ok-text); }

    /* Pelanggan Tab Split View */
    .pelanggan-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
      gap: 18px;
      align-items: start;
    }

    .pelanggan-list {
      max-height: 440px;
      overflow-y: auto;
      border: 1px solid var(--border);
      border-radius: 10px;
      background: #fcfdff;
    }

    .pelanggan-item {
      padding: 12px 14px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      transition: background 0.12s ease;
    }

    .pelanggan-item:last-child { border-bottom: none; }
    .pelanggan-item:hover { background: var(--sky-50); }
    .pelanggan-item.selected { background: var(--sky-100); border-left: 3px solid var(--navy-800); }

    .pelanggan-name { font-weight: 700; color: var(--navy-900); font-size: 14px; }
    .pelanggan-hp { font-size: 12.5px; color: var(--navy-700); font-weight: 600; margin-left: 6px; }
    .pelanggan-addr { font-size: 12.5px; color: var(--text-muted); margin-top: 2px; }
    .pelanggan-actions { display: flex; gap: 6px; flex-shrink: 0; }

    .riwayat-placeholder {
      border: 1px dashed var(--border-strong);
      border-radius: 12px;
      padding: 36px 20px;
      text-align: center;
      background: #f8fafc;
      color: var(--text-muted);
    }

    .riwayat-panel {
      border: 1px solid #bfdbfe;
      border-radius: 12px;
      padding: 16px;
      background: var(--sky-50);
    }

    /* Guide Tab */
    .status-flow {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      padding: 16px;
      border-radius: 12px;
      background: var(--sky-50);
      border: 1px solid #d5e6fb;
      margin-bottom: 16px;
    }

    .flow-arrow { color: var(--navy-700); font-weight: 800; font-size: 15px; }

    .guide-cards {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin-top: 16px;
    }

    .guide-item {
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 16px;
    }

    .guide-item h3 {
      margin: 10px 0 6px;
      font-size: 14.5px;
      color: var(--navy-900);
    }

    .guide-item p {
      margin: 0;
      font-size: 13px;
      color: var(--text-soft);
      line-height: 1.5;
    }

    /* Badges */
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.02em;
      white-space: nowrap;
    }

    .badge::before {
      content: "";
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
    }

    .badge.paket-kilat { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; text-transform: uppercase; }
    .badge.paket-reguler { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; text-transform: uppercase; }
    .badge.kat-biasa { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
    .badge.kat-noda { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
    .badge.kat-rawan_luntur { background: #f3e8ff; color: #7e22ce; border: 1px solid #d8b4fe; }
    .badge.st-diterima { background: #dbeafe; color: #1d4ed8; }
    .badge.st-dicuci { background: #e0e7ff; color: #4338ca; }
    .badge.st-disetrika { background: #fef3c7; color: #b45309; }
    .badge.st-siap { background: #dcfce7; color: #15803d; }
    .badge.st-diambil { background: #e2e8f0; color: #334155; }
    .badge.st-batal { background: #fee2e2; color: #b91c1c; }

    /* Tables */
    .table-wrap {
      overflow-x: auto;
      border: 1px solid var(--border);
      border-radius: 10px;
      background: #fff;
    }

    table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    th, td { text-align: left; padding: 11px 12px; border-bottom: 1px solid var(--border); vertical-align: top; }
    thead th {
      background: #f8fafc;
      color: var(--navy-900);
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      white-space: nowrap;
    }

    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #f8fbff; }
    tbody tr.row-kilat { background: #fffafa; }
    tbody tr.row-kilat:hover { background: #fef2f2; }
    tbody tr.row-kilat td:first-child { box-shadow: inset 4px 0 0 #dc2626; }

    .order-id { font-weight: 800; color: var(--navy-800); font-variant-numeric: tabular-nums; white-space: nowrap; }
    .note-box { max-width: 260px; }
    .saran-chip {
      margin-top: 6px;
      padding: 6px 8px;
      border-radius: 6px;
      background: var(--sky-50);
      border-left: 3px solid var(--navy-700);
      font-size: 12px;
      color: var(--text-soft);
    }
    .cell-stack { display: flex; flex-direction: column; gap: 6px; align-items: flex-start; }
    .inline-select { min-width: 122px; padding: 6px 8px; font-size: 12.5px; border-radius: 7px; background: #fff; }
    .muted { color: var(--text-muted); font-size: 12.5px; }

    /* Empty Queue State */
    .empty-queue {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
      background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .empty-queue-illus {
      width: 68px;
      height: 68px;
      border-radius: 18px;
      background: var(--sky-100);
      border: 1px solid #c9dff7;
      display: grid;
      place-items: center;
      margin-bottom: 14px;
    }

    .empty-queue h3 { margin: 0 0 6px; font-size: 16.5px; color: var(--navy-900); }
    .empty-queue p { margin: 0 0 16px; max-width: 540px; font-size: 13.5px; color: var(--text-soft); }

    .empty-queue-rules {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      margin-bottom: 18px;
    }

    .rule-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      background: #fff;
      border: 1px solid var(--border-strong);
      font-size: 12px;
      color: var(--text-soft);
      font-weight: 600;
    }

    /* Modals / Drawers */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(10, 29, 55, 0.56);
      backdrop-filter: blur(3px);
      z-index: 80;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 18px;
    }

    .modal-backdrop.open { display: flex; animation: fadeIn 0.16s ease-out; }

    .modal-dialog {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      width: 100%;
      max-width: 620px;
      max-height: calc(100vh - 36px);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      animation: modalUp 0.18s ease-out;
    }

    .modal-dialog.modal-sm { max-width: 480px; }

    @keyframes modalUp {
      from { opacity: 0; transform: translateY(14px) scale(0.98); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
      background: linear-gradient(135deg, var(--navy-950) 0%, var(--navy-800) 100%);
      color: #fff;
      padding: 16px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    .modal-header h2 { color: #fff; font-size: 17px; }
    .modal-header p { margin: 2px 0 0; font-size: 12.5px; color: rgba(232, 241, 251, 0.85); }

    .modal-close {
      width: 34px;
      height: 34px;
      padding: 0;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.24);
      font-size: 20px;
      line-height: 1;
      flex-shrink: 0;
    }

    .modal-close:hover { background: rgba(255, 255, 255, 0.28); }

    .modal-body {
      padding: 18px 20px 20px;
      overflow-y: auto;
    }

    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 1px solid var(--border);
    }

    .modal-footer button { width: auto; padding: 10px 18px; }

    /* Sub-panels inside Pesanan Modal */
    .order-stack { display: flex; flex-direction: column; gap: 14px; }

    .sub-panel {
      background: #f8fafc;
      border: 1px solid var(--border-strong);
      border-radius: 12px;
      padding: 14px 15px;
    }

    .sub-panel-title {
      font-size: 12.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--navy-900);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
      padding-bottom: 8px;
      border-bottom: 1px solid var(--border);
    }

    .step-tag {
      display: inline-grid;
      place-items: center;
      width: 21px;
      height: 21px;
      border-radius: 6px;
      background: var(--navy-800);
      color: #fff;
      font-size: 11.5px;
      font-weight: 800;
      flex-shrink: 0;
    }

    .ai-box {
      background: var(--sky-50);
      border: 1.5px solid #bfd7f8;
      border-radius: 12px;
      padding: 14px 15px;
    }

    .ai-box-title {
      font-size: 12.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--navy-800);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
      padding-bottom: 8px;
      border-bottom: 1px solid #d5e6fb;
    }

    /* Visual Previews (Paket & Kategori) */
    .visual-preview {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 9px 11px;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: #fff;
      margin: 0 0 12px;
    }

    .visual-preview-thumb {
      width: 42px;
      height: 42px;
      border-radius: 9px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
      background: #fff;
      border: 1px solid rgba(15, 23, 42, 0.08);
    }

    .visual-preview-title { font-size: 13px; font-weight: 700; line-height: 1.25; }
    .visual-preview-desc { font-size: 12px; color: var(--text-soft); margin-top: 2px; line-height: 1.35; }

    .visual-preview.paket-reguler { background: #f0f9ff; border-color: #bae6fd; }
    .visual-preview.paket-reguler .visual-preview-title { color: #0369a1; }
    .visual-preview.paket-kilat { background: #fef2f2; border-color: #fecaca; }
    .visual-preview.paket-kilat .visual-preview-title { color: #b91c1c; }
    .visual-preview.kat-biasa { background: #f8fafc; border-color: #cbd5e1; }
    .visual-preview.kat-biasa .visual-preview-title { color: #1e293b; }
    .visual-preview.kat-noda { background: #fffbeb; border-color: #fde68a; }
    .visual-preview.kat-noda .visual-preview-title { color: #92400e; }
    .visual-preview.kat-rawan_luntur { background: #faf5ff; border-color: #e9d5ff; }
    .visual-preview.kat-rawan_luntur .visual-preview-title { color: #6b21a8; }

    /* Toast Notifications */
    .toast-container {
      position: fixed;
      top: 76px;
      right: 20px;
      z-index: 100;
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-width: 370px;
      width: calc(100% - 32px);
      pointer-events: none;
    }

    .toast {
      pointer-events: auto;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 10px;
      padding: 12px 14px;
      border-radius: 10px;
      border: 1px solid transparent;
      box-shadow: var(--shadow-lg);
      font-size: 13.5px;
      font-weight: 500;
      animation: toastIn 0.2s ease-out;
    }

    .toast.success { background: var(--ok-bg); border-color: var(--ok-border); color: var(--ok-text); }
    .toast.warning { background: var(--warn-bg); border-color: var(--warn-border); color: var(--warn-text); }
    .toast.error { background: var(--err-bg); border-color: var(--err-border); color: var(--err-text); }

    .toast-close {
      width: auto;
      padding: 0 4px;
      background: transparent;
      color: inherit;
      font-size: 16px;
      line-height: 1;
      opacity: 0.7;
    }

    .toast-close:hover { background: transparent; opacity: 1; }

    @keyframes toastIn {
      from { opacity: 0; transform: translateY(-8px); }
      to { opacity: 1; transform: translateY(0); }
    }

    #app { display: none; }

    /* Responsive */
    @media (max-width: 1024px) {
      .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .guide-cards { grid-template-columns: 1fr; }
    }

    @media (max-width: 860px) {
      .pelanggan-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
      main { padding: 0 12px; margin-top: 16px; }
      .card { padding: 16px; }
      .stats-grid { grid-template-columns: 1fr; }
      .form-grid-2 { grid-template-columns: 1fr; }
      .pelanggan-item { flex-direction: column; align-items: flex-start; }
      .topbar-inner { padding: 12px 14px; }
      .brand h1 { font-size: 20px; }
      .toast-container { right: 12px; top: 68px; }
      .modal-footer { flex-direction: column-reverse; }
      .modal-footer button { width: 100%; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <div class="brand-icon" aria-hidden="true">
          <svg width="34" height="34" viewBox="0 0 48 48" fill="none">
            <rect x="7" y="6" width="34" height="36" rx="6" fill="#E8F1FB" stroke="#FFFFFF" stroke-width="2"></rect>
            <path d="M7 15H41" stroke="#93C5FD" stroke-width="2"></path>
            <circle cx="14" cy="10.5" r="1.8" fill="#14467A"></circle>
            <circle cx="20" cy="10.5" r="1.8" fill="#3B82F6"></circle>
            <rect x="28" y="9" width="8" height="3" rx="1.5" fill="#14467A"></rect>
            <circle cx="24" cy="28" r="9.5" fill="#FFFFFF" stroke="#1D5CA0" stroke-width="2.2"></circle>
            <path d="M16.5 29C18.5 26.8 21.5 26.8 24 28.5C26.5 30.2 29.5 30.2 31.5 28C31.5 32.5 28.2 36 24 36C19.8 36 16.5 32.5 16.5 29Z" fill="#60A5FA"></path>
            <circle cx="38" cy="11" r="3" fill="#BAE6FD" fill-opacity="0.9"></circle>
            <circle cx="42" cy="17" r="2" fill="#E0F2FE" fill-opacity="0.9"></circle>
          </svg>
        </div>
        <div>
          <h1>Laundry Internal</h1>
          <div class="brand-sub">Studi Kasus 2 · Operasional Internal 4 Petugas</div>
        </div>
      </div>

      <div class="topbar-user" id="headerRight">
        <div class="user-pill">
          <div class="user-avatar" id="petugasInitials">P</div>
          <div class="user-meta">
            <strong id="petugasNama">-</strong>
            <span id="petugasUsername">@petugas</span>
          </div>
        </div>
        <button id="logoutBtn" class="btn-logout" type="button">Logout</button>
      </div>
    </div>
  </header>

  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <main>
    <!-- Login View -->
    <section id="loginBox" class="card">
      <div class="login-banner">
        <h2>Login Petugas Internal</h2>
        <p>Akses khusus 4 petugas laundry. Pelanggan tidak menggunakan aplikasi.</p>
      </div>
      <div class="login-body">
        <div id="loginMessage" class="message"></div>
        <form id="loginForm">
          <div class="field">
            <label for="loginUsername">Username</label>
            <input id="loginUsername" name="username" required autocomplete="username" placeholder="Contoh: petugas1">
          </div>
          <div class="field">
            <label for="loginPassword">Password</label>
            <input id="loginPassword" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
          </div>
          <button type="submit">Masuk ke Dashboard</button>
        </form>
      </div>
    </section>

    <!-- Main Dashboard -->
    <section id="app">
      <!-- Action Bar -->
      <div class="action-bar">
        <div class="action-title">
          <h2>Dashboard Operasional Laundry</h2>
          <p>Kelola antrean aktif, data pelanggan, riwayat pesanan, dan klasifikasi catatan AI OmniRoute.</p>
        </div>
        <div class="action-buttons">
          <button type="button" id="openPelangganModal" class="btn-cta-soft">+ Pelanggan Baru</button>
          <button type="button" id="openPesananModal" class="btn-cta">+ Pesanan Baru</button>
        </div>
      </div>

      <!-- 4 Summary Stat Cards -->
      <section class="stats-grid" aria-label="Ringkasan Antrean Aktif">
        <div class="stat-card accent-navy">
          <div>
            <div class="stat-label">Total Antrean Aktif</div>
            <div class="stat-value" id="statTotal">0</div>
            <div class="stat-foot">Selain diambil &amp; batal</div>
          </div>
          <div class="stat-icon navy" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
              <rect x="9" y="3" width="6" height="4" rx="1"></rect>
              <line x1="9" y1="12" x2="15" y2="12"></line>
              <line x1="9" y1="16" x2="13" y2="16"></line>
            </svg>
          </div>
        </div>

        <div class="stat-card accent-kilat">
          <div>
            <div class="stat-label">Paket Kilat</div>
            <div class="stat-value" id="statKilat">0</div>
            <div class="stat-foot">Prioritas paling atas</div>
          </div>
          <div class="stat-icon kilat" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
          </div>
        </div>

        <div class="stat-card accent-reguler">
          <div>
            <div class="stat-label">Paket Reguler</div>
            <div class="stat-value" id="statReguler">0</div>
            <div class="stat-foot">Urut waktu masuk</div>
          </div>
          <div class="stat-icon reguler" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9"></circle>
              <polyline points="12 7 12 12 15 15"></polyline>
            </svg>
          </div>
        </div>

        <div class="stat-card accent-proses">
          <div>
            <div class="stat-label">Dicuci / Siap</div>
            <div class="stat-value" id="statProses">0</div>
            <div class="stat-foot" id="statProsesDetail">Dicuci: 0 · Siap: 0</div>
          </div>
          <div class="stat-icon proses" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
          </div>
        </div>
      </section>

      <!-- Tab Navigation -->
      <div class="tabs-bar">
        <div class="tab-nav" role="tablist" aria-label="Navigasi Dashboard">
          <button type="button" class="tab-btn active" role="tab" aria-selected="true" data-tab="antrean">
            Antrean Aktif <span class="tab-count" id="tabCountAntrean">0</span>
          </button>
          <button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="pelanggan">
            Pelanggan &amp; Riwayat <span class="tab-count" id="tabCountPelanggan">0</span>
          </button>
          <button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="panduan">
            Panduan Status
          </button>
        </div>
      </div>

      <!-- TAB 1: Antrean Aktif (Default) -->
      <section id="tab-antrean" class="tab-panel active" role="tabpanel">
        <div class="card">
          <div class="card-header">
            <div class="card-title-wrap">
              <div class="section-icon" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 40 40" fill="none">
                  <rect x="6" y="7" width="28" height="26" rx="5" fill="#FFFFFF" stroke="#1D5CA0" stroke-width="2"></rect>
                  <line x1="12" y1="15" x2="28" y2="15" stroke="#DC2626" stroke-width="2.4" stroke-linecap="round"></line>
                  <line x1="12" y1="21" x2="26" y2="21" stroke="#3B82F6" stroke-width="2.2" stroke-linecap="round"></line>
                  <line x1="12" y1="27" x2="22" y2="27" stroke="#94A3B8" stroke-width="2.2" stroke-linecap="round"></line>
                </svg>
              </div>
              <div>
                <h2>Antrean Kerja Aktif</h2>
                <div class="card-subtitle">Paket <strong>Kilat</strong> paling atas, lalu waktu masuk terlama · Kecuali status <strong>diambil</strong> &amp; <strong>batal</strong></div>
              </div>
            </div>
            <div class="action-buttons">
              <button type="button" id="refreshAntrean" class="secondary small">Muat Ulang</button>
            </div>
          </div>

          <div id="antreanMessage" class="message"></div>
          <div id="antrean"></div>
        </div>
      </section>

      <!-- TAB 2: Pelanggan & Riwayat -->
      <section id="tab-pelanggan" class="tab-panel" role="tabpanel">
        <div class="card">
          <div class="card-header">
            <div class="card-title-wrap">
              <div class="section-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 40 40" fill="none">
                  <rect x="6" y="6" width="21" height="27" rx="4" fill="#FFFFFF" stroke="#1D5CA0" stroke-width="2"></rect>
                  <line x1="11" y1="13" x2="22" y2="13" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"></line>
                  <line x1="11" y1="18.5" x2="20" y2="18.5" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"></line>
                  <line x1="11" y1="24" x2="17" y2="24" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"></line>
                  <circle cx="27" cy="24" r="6.5" fill="#DBEAFE" stroke="#14467A" stroke-width="2"></circle>
                  <line x1="31.8" y1="28.8" x2="36" y2="33" stroke="#14467A" stroke-width="2.5" stroke-linecap="round"></line>
                </svg>
              </div>
              <div>
                <h2>Pelanggan &amp; Riwayat Pesanan</h2>
                <div class="card-subtitle">1 nomor HP = 1 pelanggan unik · Cari nama/no HP lalu cek riwayat atau langsung buat pesanan</div>
              </div>
            </div>
            <button type="button" id="openPelangganModalInline" class="btn-cta-soft small">+ Pelanggan Baru</button>
          </div>

          <div id="cariMessage" class="message"></div>

          <div class="pelanggan-grid">
            <div>
              <form id="cariForm" class="search-row">
                <input id="pelangganQuery" placeholder="Cari berdasarkan nama atau nomor HP...">
                <button type="submit">Cari</button>
              </form>
              <div id="hasilPelanggan"></div>
            </div>

            <div id="riwayatContainer">
              <div class="riwayat-placeholder">
                <svg width="42" height="42" viewBox="0 0 48 48" fill="none" aria-hidden="true" style="margin-bottom:8px">
                  <rect x="10" y="7" width="28" height="34" rx="5" fill="#FFFFFF" stroke="#94A3B8" stroke-width="2"></rect>
                  <line x1="16" y1="17" x2="32" y2="17" stroke="#CBD5E1" stroke-width="2.4" stroke-linecap="round"></line>
                  <line x1="16" y1="24" x2="28" y2="24" stroke="#CBD5E1" stroke-width="2.4" stroke-linecap="round"></line>
                  <line x1="16" y1="31" x2="24" y2="31" stroke="#CBD5E1" stroke-width="2.4" stroke-linecap="round"></line>
                </svg>
                <div style="font-weight:700; color:var(--navy-900); margin-bottom:4px">Detail Riwayat Pelanggan</div>
                <div style="font-size:13px">Klik tombol <strong>Riwayat</strong> pada salah satu pelanggan di sebelah kiri untuk melihat daftar tanggal, paket, kategori, dan status pesanannya.</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 3: Panduan Status -->
      <section id="tab-panduan" class="tab-panel" role="tabpanel">
        <div class="card">
          <div class="card-header">
            <div class="card-title-wrap">
              <div class="section-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 40 40" fill="none">
                  <rect x="6" y="5" width="28" height="30" rx="5" fill="#FFFFFF" stroke="#1D5CA0" stroke-width="2"></rect>
                  <path d="M13 14L15.5 16.5L20 12" stroke="#15803D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  <line x1="23" y1="14.5" x2="29" y2="14.5" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"></line>
                  <path d="M13 21.5L15.5 24L20 19.5" stroke="#15803D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  <line x1="23" y1="22" x2="29" y2="22" stroke="#CBD5E1" stroke-width="2.2" stroke-linecap="round"></line>
                  <circle cx="16.5" cy="29" r="2.2" fill="#14467A"></circle>
                  <line x1="23" y1="29" x2="28" y2="29" stroke="#CBD5E1" stroke-width="2.2" stroke-linecap="round"></line>
                </svg>
              </div>
              <div>
                <h2>Panduan Singkat Petugas &amp; Alur Status</h2>
                <div class="card-subtitle">Aturan kerja internal laundry sesuai kesepakatan operasional</div>
              </div>
            </div>
          </div>

          <div style="font-weight:700; font-size:13.5px; color:var(--navy-900); margin-bottom:8px">Alur Status Antrean Aktif</div>
          <div class="status-flow" aria-label="Alur status aktif pesanan">
            <span class="badge st-diterima">diterima</span>
            <span class="flow-arrow" aria-hidden="true">&rarr;</span>
            <span class="badge st-dicuci">dicuci</span>
            <span class="flow-arrow" aria-hidden="true">&rarr;</span>
            <span class="badge st-disetrika">disetrika</span>
            <span class="flow-arrow" aria-hidden="true">&rarr;</span>
            <span class="badge st-siap">siap</span>
          </div>

          <div style="padding:12px 14px; border-radius:10px; background:#f8fafc; border:1px solid var(--border); font-size:13.5px; color:var(--text-soft)">
            Status akhir <span class="badge st-diambil">diambil</span> dan <span class="badge st-batal">batal</span> otomatis dikeluarkan dari daftar <strong>Antrean Aktif</strong>, tetapi tetap tercatat pada <strong>Riwayat Pelanggan</strong>.
          </div>

          <div class="guide-cards">
            <div class="guide-item">
              <div class="section-icon" style="width:38px;height:38px" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 40 40" fill="none">
                  <rect x="6" y="7" width="24" height="26" rx="5" fill="#FFFFFF" stroke="#1D5CA0" stroke-width="2"></rect>
                  <circle cx="18" cy="16" r="4" fill="#93C5FD" stroke="#14467A" stroke-width="1.6"></circle>
                  <path d="M11 27C12 24 14.5 22.5 18 22.5C21.5 22.5 24 24 25 27" stroke="#14467A" stroke-width="1.8" stroke-linecap="round"></path>
                </svg>
              </div>
              <h3>1 Nomor HP = 1 Pelanggan</h3>
              <p>Nomor HP pelanggan bersifat unik (menolak duplikat HTTP <code>409</code>) untuk mencegah cucian tertukar antar nama yang sama. Alamat disimpan untuk pengantaran.</p>
            </div>

            <div class="guide-item">
              <div class="section-icon" style="width:38px;height:38px;background:#fee2e2;border-color:#fca5a5" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 40 40" fill="none">
                  <polygon points="22 7 11 22 19 22 17.5 33 29 18 21 18 22 7" fill="#DC2626" stroke="#991B1B" stroke-width="1.4" stroke-linejoin="round"></polygon>
                </svg>
              </div>
              <h3>Prioritas Paket Kilat</h3>
              <p>Pesanan dengan paket <strong>Kilat</strong> otomatis menempati urutan paling atas antrean aktif, kemudian diurutkan dari waktu masuk paling lama (<code>created_at ASC</code>).</p>
            </div>

            <div class="guide-item">
              <div class="section-icon" style="width:38px;height:38px" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#14467A" stroke-width="2">
                  <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"></path>
                </svg>
              </div>
              <h3>AI OmniRoute &amp; Fallback Manual</h3>
              <p>Keluaran AI mengklasifikasi <strong>biasa</strong>, <strong>noda</strong>, atau <strong>rawan_luntur</strong> tanpa menjanjikan noda pasti hilang. Jika AI gagal/lambat, petugas tetap bisa memilih kategori manual dan menyimpan pesanan.</p>
            </div>
          </div>
        </div>
      </section>
    </section>
  </main>

  <!-- MODAL 1: + Pelanggan Baru -->
  <div id="pelangganModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="pelangganModalTitle">
    <div class="modal-dialog modal-sm">
      <div class="modal-header">
        <div>
          <h2 id="pelangganModalTitle">Tambah Pelanggan Baru</h2>
          <p>1 nomor HP = 1 pelanggan unik · Alamat tercatat untuk pengantaran</p>
        </div>
        <button type="button" class="modal-close" data-close-modal="pelangganModal" aria-label="Tutup">&times;</button>
      </div>
      <div class="modal-body">
        <div id="pelangganMessage" class="message"></div>
        <form id="pelangganForm">
          <div class="field">
            <label for="pNama">Nama Pelanggan</label>
            <input id="pNama" name="nama" required maxlength="100" placeholder="Nama lengkap pelanggan">
          </div>
          <div class="field">
            <label for="pNoHp">No HP (Unik)</label>
            <input id="pNoHp" name="no_hp" required maxlength="20" placeholder="Contoh: 08123456789">
          </div>
          <div class="field">
            <label for="pAlamat">Alamat Pengantaran</label>
            <textarea id="pAlamat" name="alamat" required placeholder="Alamat lengkap pelanggan"></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="secondary" data-close-modal="pelangganModal">Batal</button>
            <button type="submit">Simpan Pelanggan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- MODAL 2: + Pesanan Baru -->
  <div id="pesananModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="pesananModalTitle">
    <div class="modal-dialog">
      <div class="modal-header">
        <div>
          <h2 id="pesananModalTitle">Buat Pesanan Baru</h2>
          <p>Catat cucian masuk, analisis catatan via AI OmniRoute, dan simpan ke antrean aktif</p>
        </div>
        <button type="button" class="modal-close" data-close-modal="pesananModal" aria-label="Tutup">&times;</button>
      </div>
      <div class="modal-body">
        <div id="pesananMessage" class="message"></div>

        <form id="pesananForm" class="order-stack">
          <!-- Step 1: Data Utama -->
          <div class="sub-panel">
            <div class="sub-panel-title">
              <span class="step-tag">1</span>
              Data Utama Pesanan
            </div>

            <div class="field">
              <label for="pelangganOrder">Pelanggan</label>
              <select id="pelangganOrder" name="pelanggan_id" required></select>
            </div>

            <div class="form-grid-2">
              <div class="field">
                <label for="beratKg">Berat (kg)</label>
                <input id="beratKg" name="berat_kg" type="number" min="0.01" step="0.01" required placeholder="Contoh: 3.5">
              </div>
              <div class="field">
                <label for="paketOrder">Paket Layanan</label>
                <select id="paketOrder" name="paket" required>
                  <option value="reguler">Reguler</option>
                  <option value="kilat">Kilat (Prioritas Antrean)</option>
                </select>
              </div>
            </div>

            <div id="paketPreview" class="visual-preview paket-reguler" aria-live="polite"></div>

            <div class="field" style="margin-bottom:0">
              <label for="catatan">Catatan Cucian</label>
              <textarea id="catatan" name="catatan" placeholder="Contoh: Kemeja putih kena kopi, ada batik baru rawan luntur"></textarea>
            </div>
          </div>

          <!-- Step 2: AI OmniRoute -->
          <div class="ai-box">
            <div class="ai-box-title">
              <span class="step-tag">2</span>
              Bantuan Klasifikasi AI OmniRoute
            </div>
            <button type="button" id="analisisAI" class="ai-btn">Analisis Catatan dengan AI OmniRoute</button>
            <p class="hint">Periksa keluaran AI terlebih dahulu sebelum disimpan. Jika AI gagal atau lambat, pilih kategori secara manual di bawah lalu tetap simpan pesanan.</p>
          </div>

          <!-- Step 3: Kategori & Saran -->
          <div class="sub-panel">
            <div class="sub-panel-title">
              <span class="step-tag">3</span>
              Kategori Cucian, Saran &amp; Simpan
            </div>

            <div class="field">
              <label for="kategoriAI">Kategori Cucian (dapat diubah manual)</label>
              <select id="kategoriAI" name="kategori_ai" required>
                <option value="biasa">Biasa</option>
                <option value="noda">Noda</option>
                <option value="rawan_luntur">Rawan Luntur</option>
              </select>
            </div>

            <div id="kategoriPreview" class="visual-preview kat-biasa" aria-live="polite"></div>

            <div class="field" style="margin-bottom:0">
              <label for="saranAI">Saran Penanganan AI (opsional, dapat disunting)</label>
              <textarea id="saranAI" name="saran_ai" placeholder="Saran penanganan singkat dari AI atau catatan petugas"></textarea>
            </div>
          </div>

          <div class="modal-footer" style="margin-top:0">
            <button type="button" class="secondary" data-close-modal="pesananModal">Batal</button>
            <button type="submit">Simpan Pesanan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    const $ = (selector) => document.querySelector(selector);
    const $$ = (selector) => Array.from(document.querySelectorAll(selector));

    const STATUS_LIST = ['diterima', 'dicuci', 'disetrika', 'siap', 'diambil', 'batal'];
    const KATEGORI_LIST = [
      { value: 'biasa', label: 'Biasa' },
      { value: 'noda', label: 'Noda' },
      { value: 'rawan_luntur', label: 'Rawan Luntur' }
    ];
    const KATEGORI_LABEL = {
      biasa: 'Biasa',
      noda: 'Noda',
      rawan_luntur: 'Rawan Luntur'
    };

    const PAKET_VISUAL = {
      reguler: {
        cls: 'paket-reguler',
        title: 'Paket Reguler — Antrean Normal',
        desc: 'Dikerjakan berurutan sesuai waktu pesanan masuk (FIFO).',
        svg: `<svg width="28" height="28" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <rect x="6" y="21" width="22" height="7" rx="3" fill="#BAE6FD" stroke="#0369A1" stroke-width="1.8"></rect>
          <rect x="8" y="13" width="18" height="7" rx="3" fill="#E0F2FE" stroke="#0369A1" stroke-width="1.8"></rect>
          <circle cx="29" cy="14" r="6.5" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.8"></circle>
          <polyline points="29 10.8 29 14.2 31.5 15.5" stroke="#0369A1" stroke-width="1.8" stroke-linecap="round"></polyline>
        </svg>`
      },
      kilat: {
        cls: 'paket-kilat',
        title: 'Paket Kilat — Prioritas Paling Atas',
        desc: 'Otomatis naik ke urutan teratas daftar antrean aktif.',
        svg: `<svg width="28" height="28" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <circle cx="20" cy="20" r="15" fill="#FEE2E2"></circle>
          <polygon points="22 7 11 22 19 22 17.5 33 29 18 21 18 22 7" fill="#DC2626" stroke="#991B1B" stroke-width="1.4" stroke-linejoin="round"></polygon>
        </svg>`
      }
    };

    const KATEGORI_VISUAL = {
      biasa: {
        cls: 'kat-biasa',
        title: 'Kategori: Biasa',
        desc: 'Cucian standar harian tanpa perlakuan pemisahan khusus.',
        svg: `<svg width="28" height="28" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <path d="M13 10L8 14L11 19L14 17V31H26V17L29 19L32 14L27 10H23C22.4 12 21.3 13 20 13C18.7 13 17.6 12 17 10H13Z" fill="#E2E8F0" stroke="#334155" stroke-width="1.8" stroke-linejoin="round"></path>
          <path d="M31 7L32 9.5L34.5 10.5L32 11.5L31 14L30 11.5L27.5 10.5L30 9.5L31 7Z" fill="#3B82F6"></path>
        </svg>`
      },
      noda: {
        cls: 'kat-noda',
        title: 'Kategori: Noda (Perlu Perhatian)',
        desc: 'Tangani area noda terlebih dahulu; hasil bergantung pada jenis noda & bahan kain.',
        svg: `<svg width="28" height="28" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <path d="M13 10L8 14L11 19L14 17V31H26V17L29 19L32 14L27 10H23C22.4 12 21.3 13 20 13C18.7 13 17.6 12 17 10H13Z" fill="#FEF3C7" stroke="#B45309" stroke-width="1.8" stroke-linejoin="round"></path>
          <path d="M21 19C21 19 24.5 22.8 24.5 25C24.5 26.9 22.9 28.5 21 28.5C19.1 28.5 17.5 26.9 17.5 25C17.5 22.8 21 19 21 19Z" fill="#D97706"></path>
        </svg>`
      },
      rawan_luntur: {
        cls: 'kat-rawan_luntur',
        title: 'Kategori: Rawan Luntur (Pisahkan)',
        desc: 'Cuci terpisah dari pakaian warna terang/putih agar warna tidak berpindah.',
        svg: `<svg width="28" height="28" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <rect x="6" y="10" width="13" height="20" rx="3" fill="#FFFFFF" stroke="#6B21A8" stroke-width="1.8"></rect>
          <rect x="21" y="10" width="13" height="20" rx="3" fill="#C084FC" stroke="#6B21A8" stroke-width="1.8"></rect>
          <path d="M19.5 7V33" stroke="#9333EA" stroke-width="2" stroke-dasharray="3 3" stroke-linecap="round"></path>
        </svg>`
      }
    };

    let activeRiwayatPelangganId = null;

    function escapeHtml(value) {
      const div = document.createElement('div');
      div.textContent = value == null ? '' : String(value);
      return div.innerHTML;
    }

    function showToast(text, type = 'success') {
      if (!text) return;
      const container = $('#toastContainer');
      const toast = document.createElement('div');
      toast.className = 'toast ' + type;
      toast.innerHTML = `<span>${escapeHtml(text)}</span><button type="button" class="toast-close" aria-label="Tutup">&times;</button>`;
      toast.querySelector('.toast-close').addEventListener('click', () => toast.remove());
      container.appendChild(toast);
      setTimeout(() => { if (toast.isConnected) toast.remove(); }, 4500);
    }

    function showMessage(el, text, type = 'success', withToast = true) {
      el.textContent = text || '';
      el.className = 'message ' + type;
      el.style.display = text ? 'block' : 'none';
      if (withToast && text) showToast(text, type);
    }

    function jsonReq(method, payload) {
      return {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      };
    }

    function renderPaketBadge(paket) {
      const safe = escapeHtml(paket);
      return `<span class="badge paket-${safe}">${safe}</span>`;
    }

    function renderKategoriBadge(kategori) {
      const safe = escapeHtml(kategori);
      const label = KATEGORI_LABEL[kategori] || safe;
      return `<span class="badge kat-${safe}">${escapeHtml(label)}</span>`;
    }

    function renderStatusBadge(status) {
      const safe = escapeHtml(status);
      return `<span class="badge st-${safe}">${safe}</span>`;
    }

    function updatePaketPreview() {
      const item = PAKET_VISUAL[$('#paketOrder').value] || PAKET_VISUAL.reguler;
      const el = $('#paketPreview');
      el.className = 'visual-preview ' + item.cls;
      el.innerHTML = `<div class="visual-preview-thumb">${item.svg}</div><div><div class="visual-preview-title">${escapeHtml(item.title)}</div><div class="visual-preview-desc">${escapeHtml(item.desc)}</div></div>`;
    }

    function updateKategoriPreview() {
      const item = KATEGORI_VISUAL[$('#kategoriAI').value] || KATEGORI_VISUAL.biasa;
      const el = $('#kategoriPreview');
      el.className = 'visual-preview ' + item.cls;
      el.innerHTML = `<div class="visual-preview-thumb">${item.svg}</div><div><div class="visual-preview-title">${escapeHtml(item.title)}</div><div class="visual-preview-desc">${escapeHtml(item.desc)}</div></div>`;
    }

    /* Tabs */
    function switchTab(tabName) {
      $$('.tab-btn').forEach((btn) => {
        const active = btn.dataset.tab === tabName;
        btn.classList.toggle('active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      $$('.tab-panel').forEach((panel) => {
        panel.classList.toggle('active', panel.id === 'tab-' + tabName);
      });
    }

    $$('.tab-btn').forEach((btn) => {
      btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    /* Modals */
    function openModal(id) {
      const modal = document.getElementById(id);
      if (!modal) return;
      modal.classList.add('open');
      document.body.classList.add('modal-open');
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      if (!modal) return;
      modal.classList.remove('open');
      if (!document.querySelector('.modal-backdrop.open')) {
        document.body.classList.remove('modal-open');
      }
    }

    function openPesananModalWith(pelangganId = '') {
      showMessage($('#pesananMessage'), '', 'success', false);
      if (pelangganId) {
        $('#pelangganOrder').value = String(pelangganId);
      }
      updatePaketPreview();
      updateKategoriPreview();
      openModal('pesananModal');
      setTimeout(() => $('#pelangganOrder').focus(), 60);
    }

    function openPelangganModalFresh() {
      showMessage($('#pelangganMessage'), '', 'success', false);
      openModal('pelangganModal');
      setTimeout(() => $('#pNama').focus(), 60);
    }

    $('#openPesananModal').addEventListener('click', () => openPesananModalWith());
    $('#openPelangganModal').addEventListener('click', openPelangganModalFresh);
    $('#openPelangganModalInline').addEventListener('click', openPelangganModalFresh);

    $$('[data-close-modal]').forEach((btn) => {
      btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    $$('.modal-backdrop').forEach((backdrop) => {
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal(backdrop.id);
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        $$('.modal-backdrop.open').forEach((m) => closeModal(m.id));
      }
    });

    /* Stats */
    function updateStats(rows) {
      const list = Array.isArray(rows) ? rows : [];
      const total = list.length;
      const kilat = list.filter((p) => p.paket === 'kilat').length;
      const reguler = list.filter((p) => p.paket === 'reguler').length;
      const dicuci = list.filter((p) => p.status === 'dicuci').length;
      const siap = list.filter((p) => p.status === 'siap').length;

      $('#statTotal').textContent = String(total);
      $('#statKilat').textContent = String(kilat);
      $('#statReguler').textContent = String(reguler);
      $('#statProses').textContent = String(dicuci + siap);
      $('#statProsesDetail').textContent = `Dicuci: ${dicuci} · Siap: ${siap}`;
      $('#tabCountAntrean').textContent = String(total);
    }

    /* API Helper */
    async function api(url, options = {}) {
      try {
        const res = await fetch(url, { credentials: 'same-origin', ...options });
        let data;
        try {
          data = await res.json();
        } catch {
          data = { success: false, error: 'Respons server bukan JSON valid (HTTP ' + res.status + ')' };
        }
        if (res.status === 401 && !url.includes('auth_login.php')) {
          setLoggedOut();
        }
        if (!res.ok && data.success !== false) data.success = false;
        data._status = res.status;
        return data;
      } catch {
        return { success: false, fallback: true, error: 'Gagal terhubung ke server.' };
      }
    }

    function setLoggedOut() {
      $$('.modal-backdrop.open').forEach((m) => closeModal(m.id));
      $('#loginBox').style.display = 'block';
      $('#app').style.display = 'none';
      $('#headerRight').style.display = 'none';
    }

    function getInitials(name) {
      const parts = String(name || 'P').trim().split(/\s+/);
      return ((parts[0]?.[0] || '') + (parts[1]?.[0] || '')).toUpperCase() || 'P';
    }

    async function checkAuth() {
      const data = await api('api/auth_login.php');
      if (data.authenticated && data.petugas) {
        $('#loginBox').style.display = 'none';
        $('#app').style.display = 'block';
        $('#headerRight').style.display = 'flex';
        $('#petugasNama').textContent = data.petugas.nama;
        $('#petugasUsername').textContent = '@' + data.petugas.username;
        $('#petugasInitials').textContent = getInitials(data.petugas.nama);
        await Promise.all([muatDaftarPelanggan(), cariPelanggan(''), muatAntrean()]);
      } else {
        setLoggedOut();
      }
    }

    /* Login / Logout */
    $('#loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(e.target));
      const res = await api('api/auth_login.php', jsonReq('POST', payload));
      if (!res.success) {
        return showMessage($('#loginMessage'), res.error || 'Login gagal', 'error');
      }
      showMessage($('#loginMessage'), '', 'success', false);
      showToast('Selamat datang, ' + (res.petugas?.nama || 'Petugas') + '.', 'success');
      e.target.reset();
      await checkAuth();
    });

    $('#logoutBtn').addEventListener('click', async () => {
      await api('api/auth_login.php', { method: 'DELETE' });
      setLoggedOut();
      showMessage($('#loginMessage'), 'Anda telah keluar dari sesi petugas.', 'success');
    });

    /* Pelanggan */
    async function muatDaftarPelanggan(selectedId = '') {
      const res = await api('api/pelanggan.php');
      const select = $('#pelangganOrder');
      const current = selectedId || select.value;
      select.innerHTML = '<option value="">-- Pilih Pelanggan --</option>';
      if (res.success && Array.isArray(res.data)) {
        $('#tabCountPelanggan').textContent = String(res.data.length);
        res.data.forEach((p) => {
          select.add(new Option(p.nama + ' — ' + p.no_hp, String(p.id)));
        });
        if (current) select.value = String(current);
      }
    }

    $('#pelangganForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(e.target));
      const res = await api('api/pelanggan.php', jsonReq('POST', payload));
      if (!res.success) {
        return showMessage($('#pelangganMessage'), res.error || 'Gagal menyimpan pelanggan', 'error');
      }
      showToast('Pelanggan baru berhasil disimpan.', 'success');
      e.target.reset();
      closeModal('pelangganModal');
      await Promise.all([muatDaftarPelanggan(res.id), cariPelanggan($('#pelangganQuery').value.trim())]);
    });

    $('#cariForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      await cariPelanggan($('#pelangganQuery').value.trim());
    });

    async function cariPelanggan(q) {
      showMessage($('#cariMessage'), '', 'success', false);
      const res = await api('api/pelanggan.php?q=' + encodeURIComponent(q));
      if (!res.success) {
        return showMessage($('#cariMessage'), res.error || 'Gagal memuat pelanggan', 'error');
      }
      const list = res.data || [];
      if (list.length === 0) {
        $('#hasilPelanggan').innerHTML = '<div class="riwayat-placeholder" style="padding:24px">Belum ada pelanggan yang cocok. Klik <strong>+ Pelanggan Baru</strong> untuk menambahkan.</div>';
        return;
      }
      $('#hasilPelanggan').innerHTML = `<div class="pelanggan-list">${list.map((p) => `
        <div class="pelanggan-item ${String(p.id) === String(activeRiwayatPelangganId) ? 'selected' : ''}" data-item-id="${p.id}">
          <div>
            <div>
              <span class="pelanggan-name">${escapeHtml(p.nama)}</span>
              <span class="pelanggan-hp">${escapeHtml(p.no_hp)}</span>
            </div>
            <div class="pelanggan-addr">${escapeHtml(p.alamat)}</div>
          </div>
          <div class="pelanggan-actions">
            <button type="button" class="small pilih-pelanggan" data-id="${p.id}">+ Pesanan</button>
            <button type="button" class="secondary small lihat-riwayat" data-id="${p.id}">Riwayat</button>
          </div>
        </div>
      `).join('')}</div>`;
    }

    async function muatRiwayatPelanggan(pelangganId) {
      activeRiwayatPelangganId = pelangganId;
      $$('.pelanggan-item').forEach((el) => {
        el.classList.toggle('selected', el.dataset.itemId === String(pelangganId));
      });
      const res = await api('api/pelanggan.php?id=' + encodeURIComponent(pelangganId));
      if (!res.success) {
        return showMessage($('#cariMessage'), res.error || 'Gagal memuat riwayat', 'error');
      }
      const p = res.pelanggan;
      const riwayat = res.riwayat || [];
      const rows = riwayat.length
        ? riwayat.map((r) => `
            <tr>
              <td>${escapeHtml(r.created_at)}</td>
              <td>${renderPaketBadge(r.paket)}</td>
              <td style="white-space:nowrap">${escapeHtml(r.berat_kg)} kg</td>
              <td>${renderKategoriBadge(r.kategori_ai)}</td>
              <td>${renderStatusBadge(r.status)}</td>
            </tr>
          `).join('')
        : '<tr><td colspan="5" style="text-align:center; padding:22px" class="muted">Pelanggan ini belum memiliki riwayat pesanan.</td></tr>';

      $('#riwayatContainer').innerHTML = `
        <div class="riwayat-panel">
          <div class="card-header" style="padding-bottom:10px; margin-bottom:12px">
            <div>
              <strong style="color:var(--navy-900); font-size:15px">${escapeHtml(p.nama)}</strong>
              <span class="pelanggan-hp">${escapeHtml(p.no_hp)}</span>
              <div class="muted" style="margin-top:2px">Alamat: ${escapeHtml(p.alamat)}</div>
            </div>
            <button type="button" class="small" data-order-for="${p.id}">+ Buat Pesanan</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Tanggal</th><th>Paket</th><th>Berat</th><th>Kategori</th><th>Status</th></tr></thead>
              <tbody>${rows}</tbody>
            </table>
          </div>
        </div>
      `;
    }

    $('#hasilPelanggan').addEventListener('click', async (e) => {
      const pilihBtn = e.target.closest('.pilih-pelanggan');
      if (pilihBtn) {
        openPesananModalWith(pilihBtn.dataset.id);
        return;
      }
      const riwayatBtn = e.target.closest('.lihat-riwayat');
      if (riwayatBtn) {
        await muatRiwayatPelanggan(riwayatBtn.dataset.id);
      }
    });

    $('#riwayatContainer').addEventListener('click', (e) => {
      const btn = e.target.closest('[data-order-for]');
      if (btn) openPesananModalWith(btn.dataset.orderFor);
    });

    /* AI OmniRoute & Pesanan */
    $('#paketOrder').addEventListener('change', updatePaketPreview);
    $('#kategoriAI').addEventListener('change', updateKategoriPreview);

    $('#analisisAI').addEventListener('click', async () => {
      const catatan = $('#catatan').value.trim();
      if (!catatan) {
        return showMessage($('#pesananMessage'), 'Isi catatan cucian terlebih dahulu sebelum analisis AI.', 'warning');
      }
      const btn = $('#analisisAI');
      btn.disabled = true;
      btn.textContent = 'Menganalisis catatan via OmniRoute...';
      showMessage($('#pesananMessage'), 'Menghubungi layanan AI OmniRoute...', 'warning', false);

      const res = await api('api/ai_analisis.php', jsonReq('POST', { catatan }));
      btn.disabled = false;
      btn.textContent = 'Analisis Catatan dengan AI OmniRoute';

      if (res.success && !res.fallback) {
        $('#kategoriAI').value = res.kategori_ai;
        $('#saranAI').value = res.saran_ai || '';
        updateKategoriPreview();
        showMessage(
          $('#pesananMessage'),
          res.pesan || 'Analisis AI selesai. Periksa hasil dan ubah kategori jika perlu sebelum menyimpan.',
          'success'
        );
      } else {
        showMessage(
          $('#pesananMessage'),
          res.error || 'Analisis AI gagal atau lambat. Silakan pilih kategori manual dan simpan pesanan.',
          'warning'
        );
      }
    });

    $('#pesananForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = Object.fromEntries(new FormData(e.target));
      const payload = {
        pelanggan_id: Number(fd.pelanggan_id),
        berat_kg: Number(fd.berat_kg),
        paket: fd.paket,
        catatan: fd.catatan,
        kategori_ai: fd.kategori_ai,
        saran_ai: fd.saran_ai
      };
      const res = await api('api/pesanan.php', jsonReq('POST', payload));
      if (!res.success) {
        return showMessage($('#pesananMessage'), res.error || 'Gagal menyimpan pesanan', 'error');
      }
      showToast('Pesanan #' + res.id + ' berhasil disimpan ke antrean aktif.', 'success');
      e.target.reset();
      updatePaketPreview();
      updateKategoriPreview();
      closeModal('pesananModal');
      await muatAntrean();
      if (activeRiwayatPelangganId && String(activeRiwayatPelangganId) === String(payload.pelanggan_id)) {
        await muatRiwayatPelanggan(activeRiwayatPelangganId);
      }
      switchTab('antrean');
    });

    /* Antrean Aktif */
    $('#refreshAntrean').addEventListener('click', async () => {
      await muatAntrean();
      showToast('Antrean aktif diperbarui.', 'success');
    });

    async function muatAntrean() {
      const res = await api('api/antrean.php');
      if (!res.success) {
        return showMessage($('#antreanMessage'), res.error || 'Gagal memuat antrean', 'error');
      }
      const rows = res.data || [];
      updateStats(rows);

      if (rows.length === 0) {
        $('#antrean').innerHTML = `
          <div class="table-wrap">
            <div class="empty-queue">
              <div class="empty-queue-illus" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 48 48" fill="none">
                  <path d="M9 21H39L36 37C35.6 39.2 33.7 40.8 31.4 40.8H16.6C14.3 40.8 12.4 39.2 12 37L9 21Z" fill="#FFFFFF" stroke="#14467A" stroke-width="2.2" stroke-linejoin="round"></path>
                  <path d="M16 21L21 11M32 21L27 11" stroke="#1D5CA0" stroke-width="2.2" stroke-linecap="round"></path>
                  <line x1="18" y1="27" x2="18" y2="34" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"></line>
                  <line x1="24" y1="27" x2="24" y2="34" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"></line>
                  <line x1="30" y1="27" x2="30" y2="34" stroke="#93C5FD" stroke-width="2.2" stroke-linecap="round"></line>
                  <path d="M38 9L39.2 12L42.2 13.2L39.2 14.4L38 17.4L36.8 14.4L33.8 13.2L36.8 12L38 9Z" fill="#3B82F6"></path>
                </svg>
              </div>
              <h3>Belum Ada Pesanan dalam Antrean Aktif</h3>
              <p>Semua cucian sudah selesai atau belum ada pesanan masuk. Klik tombol di bawah untuk mencatat pesanan baru.</p>
              <div class="empty-queue-rules">
                <span class="rule-pill"><span class="badge paket-kilat">kilat</span> Prioritas paling atas</span>
                <span class="rule-pill"><span class="badge paket-reguler">reguler</span> Urut waktu masuk terlama</span>
                <span class="rule-pill">Kecuali status <strong>diambil</strong> &amp; <strong>batal</strong></span>
              </div>
              <button type="button" id="btnEmptyPesanan" class="btn-cta">+ Pesanan Baru</button>
            </div>
          </div>
        `;
        return;
      }

      $('#antrean').innerHTML = `
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Pelanggan &amp; Alamat</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Catatan &amp; Saran AI</th>
                <th>Kategori (Override)</th>
                <th>Status</th>
                <th>Waktu Masuk</th>
              </tr>
            </thead>
            <tbody>
              ${rows.map((p) => `
                <tr class="${p.paket === 'kilat' ? 'row-kilat' : ''}">
                  <td class="order-id">#${p.id}</td>
                  <td>
                    <div class="pelanggan-name">${escapeHtml(p.pelanggan_nama)}</div>
                    <div class="muted">${escapeHtml(p.no_hp)}</div>
                    <div class="muted">${escapeHtml(p.alamat)}</div>
                  </td>
                  <td>${renderPaketBadge(p.paket)}</td>
                  <td style="white-space:nowrap; font-weight:600">${escapeHtml(p.berat_kg)} kg</td>
                  <td class="note-box">
                    <div>${p.catatan ? escapeHtml(p.catatan) : '<span class="muted">Tanpa catatan</span>'}</div>
                    ${p.saran_ai ? `<div class="saran-chip"><strong>Saran:</strong> ${escapeHtml(p.saran_ai)}</div>` : ''}
                  </td>
                  <td>
                    <div class="cell-stack">
                      ${renderKategoriBadge(p.kategori_ai)}
                      <select class="inline-select kategori-select" data-id="${p.id}" aria-label="Override kategori pesanan ${p.id}">
                        ${KATEGORI_LIST.map((k) => `<option value="${k.value}" ${k.value === p.kategori_ai ? 'selected' : ''}>${k.label}</option>`).join('')}
                      </select>
                    </div>
                  </td>
                  <td>
                    <div class="cell-stack">
                      ${renderStatusBadge(p.status)}
                      <select class="inline-select status-select" data-id="${p.id}" aria-label="Ubah status pesanan ${p.id}">
                        ${STATUS_LIST.map((s) => `<option value="${s}" ${s === p.status ? 'selected' : ''}>${s}</option>`).join('')}
                      </select>
                    </div>
                  </td>
                  <td style="white-space:nowrap" class="muted">${escapeHtml(p.created_at)}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    $('#antrean').addEventListener('click', (e) => {
      if (e.target.closest('#btnEmptyPesanan')) {
        openPesananModalWith();
      }
    });

    $('#antrean').addEventListener('change', async (e) => {
      if (e.target.matches('.status-select')) {
        const id = Number(e.target.dataset.id);
        const status = e.target.value;
        const res = await api('api/pesanan.php', jsonReq('PATCH', { id, status }));
        showMessage(
          $('#antreanMessage'),
          res.success ? `Status pesanan #${id} diubah ke "${status}".` : (res.error || 'Gagal memperbarui status'),
          res.success ? 'success' : 'error'
        );
        await muatAntrean();
        if (activeRiwayatPelangganId) {
          await muatRiwayatPelanggan(activeRiwayatPelangganId);
        }
      } else if (e.target.matches('.kategori-select')) {
        const id = Number(e.target.dataset.id);
        const kategori_ai = e.target.value;
        const res = await api('api/pesanan.php', jsonReq('PATCH', { id, kategori_ai }));
        showMessage(
          $('#antreanMessage'),
          res.success ? `Kategori pesanan #${id} diubah ke "${KATEGORI_LABEL[kategori_ai] || kategori_ai}".` : (res.error || 'Gagal memperbarui kategori'),
          res.success ? 'success' : 'error'
        );
        await muatAntrean();
        if (activeRiwayatPelangganId) {
          await muatRiwayatPelanggan(activeRiwayatPelangganId);
        }
      }
    });

    updatePaketPreview();
    updateKategoriPreview();
    checkAuth();
  </script>
</body>
</html>
