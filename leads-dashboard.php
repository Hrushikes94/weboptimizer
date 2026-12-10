<?php
/**
 * Web Optimizer - Private Lead Management Dashboard (Mini CRM)
 * Unlisted Admin Utility: Accessible directly at /leads-dashboard (noindex, nofollow)
 * Supports:
 *   1. Cloud Live Sync (Google Sheets Apps Script — works live on GitHub Pages across all devices)
 *   2. PHP Server Mode (api-leads.php + protected data/leads.json — works on XAMPP / cPanel)
 *   3. Local Browser Mode (instant local testing & manual lead tracking)
 */
$script_dir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$clean_dir = str_replace('\\', '/', $script_dir);
$home_url = ($clean_dir === '/' || $clean_dir === '.' || $clean_dir === '') ? '/' : rtrim($clean_dir, '/') . '/';

if (file_exists(__DIR__ . '/includes/bangalore-data.php')) {
    require_once __DIR__ . '/includes/bangalore-data.php';
}
if (file_exists(__DIR__ . '/includes/locations-data.php')) {
    require_once __DIR__ . '/includes/locations-data.php';
}

$dash_blr_areas = [];
if (!empty($bangalore_locations) && is_array($bangalore_locations)) {
    foreach ($bangalore_locations as $slug => $loc) {
        $dash_blr_areas[$slug] = [
            'name' => $loc['name'] ?? ucwords(str_replace('-', ' ', $slug)),
            'zone' => $loc['zone'] ?? 'Bengaluru'
        ];
    }
}

$dash_odisha_areas = [];
if (!empty($odisha_locations) && is_array($odisha_locations)) {
    foreach ($odisha_locations as $slug => $loc) {
        $dash_odisha_areas[$slug] = [
            'name'   => $loc['name'] ?? ucwords(str_replace('-', ' ', $slug)),
            'region' => $loc['region'] ?? 'Odisha'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Lead Management Dashboard | Web Optimizer CRM</title>
  <link rel="icon" href="<?php echo htmlspecialchars($home_url); ?>assets/images/weboptimizer-icon.webp" sizes="32x32">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    :root {
      --bg-black: #04070e;
      --bg-midnight: #080d1a;
      --bg-surface: #0f1629;
      --bg-elevated: #16203a;
      --border-subtle: rgba(148, 163, 184, 0.16);
      --border-gold: rgba(212, 175, 55, 0.35);
      --gold: #d4af37;
      --gold-light: #f3d778;
      --text-white: #f8fafc;
      --text-muted: #94a3b8;
      --blue: #38bdf8;
      --amber: #f59e0b;
      --purple: #a78bfa;
      --indigo: #818cf8;
      --green: #10b981;
      --red: #f43f5e;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.08), transparent 45%), var(--bg-black);
      color: var(--text-white);
      min-height: 100vh;
      line-height: 1.5;
    }

    /* LOCK SCREEN */
    .lock-screen {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .lock-card {
      width: 100%;
      max-width: 430px;
      background: linear-gradient(180deg, rgba(15, 22, 41, 0.96), rgba(8, 13, 26, 0.98));
      border: 1px solid var(--border-gold);
      border-radius: 20px;
      padding: 34px 28px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
    }

    .lock-badge {
      width: 56px;
      height: 56px;
      border-radius: 16px;
      background: rgba(212, 175, 55, 0.14);
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--gold);
      margin-bottom: 18px;
    }

    .lock-title {
      font-family: 'Cinzel', serif;
      font-size: 1.35rem;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .lock-sub {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 22px;
    }

    .field-label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: var(--gold-light);
      margin-bottom: 6px;
    }

    .ctrl-input, .ctrl-select, .ctrl-textarea {
      width: 100%;
      background: rgba(4, 7, 14, 0.85);
      border: 1px solid var(--border-subtle);
      color: var(--text-white);
      border-radius: 10px;
      padding: 11px 13px;
      font-size: 13.5px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ctrl-input:focus, .ctrl-select:focus, .ctrl-textarea:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.14);
    }

    .btn-gold {
      background: linear-gradient(135deg, #d4af37, #b88b1e);
      color: #04070e;
      border: none;
      border-radius: 10px;
      padding: 11px 18px;
      font-weight: 700;
      font-size: 13.5px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      transition: transform 0.15s ease, filter 0.15s ease;
    }

    .btn-gold:hover { filter: brightness(1.08); transform: translateY(-1px); }

    .btn-ghost {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-white);
      border: 1px solid var(--border-subtle);
      border-radius: 10px;
      padding: 9px 14px;
      font-weight: 600;
      font-size: 13px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      text-decoration: none;
      transition: border-color 0.15s ease, background 0.15s ease;
    }

    .btn-ghost:hover { border-color: var(--border-gold); background: rgba(212, 175, 55, 0.09); }

    .btn-danger {
      background: rgba(244, 63, 94, 0.12);
      color: #fda4af;
      border: 1px solid rgba(244, 63, 94, 0.35);
    }
    .btn-danger:hover { background: rgba(244, 63, 94, 0.22); border-color: #f43f5e; }

    /* DASHBOARD SHELL */
    .dash-wrap {
      display: none;
      max-width: 1440px;
      margin: 0 auto;
      padding: 20px 20px 60px;
    }

    .dash-topbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      padding: 16px 22px;
      background: rgba(15, 22, 41, 0.9);
      border: 1px solid var(--border-gold);
      border-radius: 16px;
      margin-bottom: 20px;
    }

    .brand-group {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: rgba(212, 175, 55, 0.14);
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold);
      font-size: 18px;
      flex-shrink: 0;
    }

    .brand-group h1 {
      font-family: 'Cinzel', serif;
      font-size: 1.15rem;
      font-weight: 700;
      margin: 0;
    }

    .brand-group p {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .sync-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 700;
      padding: 5px 11px;
      border-radius: 999px;
      border: 1px solid rgba(56, 189, 248, 0.35);
      background: rgba(56, 189, 248, 0.12);
      color: #7dd3fc;
    }

    .sync-pill.live {
      border-color: rgba(16, 185, 129, 0.45);
      background: rgba(16, 185, 129, 0.14);
      color: #6ee7b7;
    }

    .sync-pill.warn {
      border-color: rgba(245, 158, 11, 0.45);
      background: rgba(245, 158, 11, 0.14);
      color: #fcd34d;
    }

    .topbar-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
    }

    /* KPI GRID */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 12px;
      margin-bottom: 18px;
    }

    .kpi-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 14px;
      padding: 15px 16px;
      cursor: pointer;
      transition: transform 0.15s ease, border-color 0.15s ease;
    }

    .kpi-card:hover, .kpi-card.active {
      transform: translateY(-2px);
      border-color: var(--gold);
    }

    .kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--text-muted);
      font-weight: 700;
      margin-bottom: 8px;
    }

    .kpi-val {
      font-size: 1.7rem;
      font-weight: 800;
      line-height: 1.1;
    }

    .kpi-sub {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 4px;
    }

    /* FILTER TOOLBAR */
    .toolbar-card {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 14px;
      padding: 14px 16px;
      margin-bottom: 18px;
    }

    .search-box {
      position: relative;
      flex: 1 1 260px;
    }

    .search-box i {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 13px;
    }

    .search-box input {
      padding-left: 36px;
    }

    .filter-select {
      width: auto;
      min-width: 170px;
    }

    /* CLOUD NOTICE BANNER */
    .setup-banner {
      display: none;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      background: linear-gradient(90deg, rgba(212, 175, 55, 0.12), rgba(56, 189, 248, 0.08));
      border: 1px solid var(--border-gold);
      border-radius: 14px;
      padding: 13px 18px;
      margin-bottom: 18px;
      font-size: 13px;
    }

    /* TABLE CARD */
    .table-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 16px;
      overflow: hidden;
    }

    .table-responsive {
      overflow-x: auto;
    }

    table.leads-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 960px;
    }

    table.leads-table thead th {
      text-align: left;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: var(--gold-light);
      background: rgba(4, 7, 14, 0.75);
      padding: 13px 14px;
      border-bottom: 1px solid var(--border-subtle);
      white-space: nowrap;
    }

    table.leads-table tbody td {
      padding: 14px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.1);
      vertical-align: top;
      font-size: 13px;
    }

    table.leads-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.025);
    }

    .ref-code {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      color: var(--gold-light);
      font-weight: 600;
    }

    .lead-date {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 3px;
    }

    .client-name {
      font-weight: 700;
      font-size: 14px;
      color: #fff;
      margin-bottom: 3px;
    }

    .client-contact {
      display: flex;
      flex-direction: column;
      gap: 2px;
      font-size: 12.5px;
    }

    .client-contact a {
      color: #cbd5e1;
      text-decoration: none;
    }
    .client-contact a:hover { color: var(--gold-light); }

    .service-tag {
      display: inline-block;
      font-size: 11.5px;
      font-weight: 600;
      padding: 4px 9px;
      border-radius: 7px;
      background: rgba(212, 175, 55, 0.12);
      border: 1px solid rgba(212, 175, 55, 0.28);
      color: var(--gold-light);
      margin-bottom: 5px;
    }

    .req-snippet {
      font-size: 12.5px;
      color: #cbd5e1;
      max-width: 280px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .notes-preview {
      font-size: 11.5px;
      color: #93c5fd;
      margin-top: 5px;
      max-width: 240px;
    }

    /* LOCATION / AREA BADGES & SUMMARY STRIP */
    .loc-summary-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      margin-bottom: 14px;
      padding: 11px 14px;
      background: rgba(15, 22, 41, 0.78);
      border: 1px solid var(--border-subtle);
      border-radius: 14px;
    }

    .loc-summary-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: var(--text-muted);
      font-weight: 700;
      margin-right: 4px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .loc-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 11px;
      border-radius: 999px;
      border: 1px solid var(--border-subtle);
      background: rgba(255, 255, 255, 0.03);
      color: #cbd5e1;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .loc-chip:hover {
      border-color: var(--gold);
      color: #fff;
    }

    .loc-chip.active {
      background: rgba(212, 175, 55, 0.18);
      border-color: var(--gold);
      color: var(--gold-light);
    }

    .loc-chip.blr.active, .loc-chip.blr:hover {
      background: rgba(16, 185, 129, 0.16);
      border-color: rgba(16, 185, 129, 0.55);
      color: #6ee7b7;
    }

    .loc-chip.odisha.active, .loc-chip.odisha:hover {
      background: rgba(245, 158, 11, 0.16);
      border-color: rgba(245, 158, 11, 0.55);
      color: #fcd34d;
    }

    .loc-chip-count {
      font-size: 11px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.08);
    }

    .loc-region-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.45px;
      padding: 3px 8px;
      border-radius: 999px;
      margin-bottom: 5px;
    }

    .loc-region-Bangalore {
      background: rgba(16, 185, 129, 0.16);
      border: 1px solid rgba(16, 185, 129, 0.42);
      color: #6ee7b7;
    }

    .loc-region-Odisha {
      background: rgba(245, 158, 11, 0.16);
      border: 1px solid rgba(245, 158, 11, 0.42);
      color: #fcd34d;
    }

    .loc-region-Other {
      background: rgba(56, 189, 248, 0.14);
      border: 1px solid rgba(56, 189, 248, 0.36);
      color: #7dd3fc;
    }

    .loc-area-name {
      font-weight: 700;
      font-size: 13px;
      color: #f8fafc;
      line-height: 1.3;
    }

    .loc-area-sub {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .loc-source-link {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      color: #93c5fd;
      text-decoration: none;
      margin-top: 4px;
      max-width: 210px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .loc-source-link:hover {
      color: var(--gold-light);
      text-decoration: underline;
    }

    /* INLINE STATUS UPGRADE SELECT */
    .status-select {
      font-family: inherit;
      font-size: 12px;
      font-weight: 700;
      padding: 6px 10px;
      border-radius: 8px;
      border: 1px solid transparent;
      cursor: pointer;
      outline: none;
      min-width: 138px;
    }

    .status-New { background: rgba(56, 189, 248, 0.16); color: #7dd3fc; border-color: rgba(56, 189, 248, 0.45); }
    .status-Contacted { background: rgba(245, 158, 11, 0.16); color: #fcd34d; border-color: rgba(245, 158, 11, 0.45); }
    .status-Proposal-Sent { background: rgba(167, 139, 250, 0.18); color: #c4b5fd; border-color: rgba(167, 139, 250, 0.45); }
    .status-Negotiation { background: rgba(129, 140, 248, 0.18); color: #a5b4fc; border-color: rgba(129, 140, 248, 0.45); }
    .status-Won { background: rgba(16, 185, 129, 0.18); color: #6ee7b7; border-color: rgba(16, 185, 129, 0.5); }
    .status-Lost { background: rgba(244, 63, 94, 0.16); color: #fda4af; border-color: rgba(244, 63, 94, 0.45); }

    .status-select option {
      background: #0f1629;
      color: #f8fafc;
    }

    .action-btns {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: nowrap;
    }

    .icon-btn {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid var(--border-subtle);
      background: rgba(255, 255, 255, 0.04);
      color: #e2e8f0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.15s ease;
    }
    .icon-btn:hover { border-color: var(--gold); color: var(--gold-light); }
    .icon-btn.wa { border-color: rgba(37, 211, 102, 0.35); color: #25d366; background: rgba(37, 211, 102, 0.1); }
    .icon-btn.wa:hover { background: rgba(37, 211, 102, 0.22); }
    .icon-btn.del:hover { border-color: #f43f5e; color: #fda4af; background: rgba(244, 63, 94, 0.14); }

    .empty-state {
      text-align: center;
      padding: 52px 20px;
      color: var(--text-muted);
    }

    .empty-state i {
      font-size: 38px;
      color: var(--gold);
      opacity: 0.65;
      margin-bottom: 12px;
    }

    /* MODALS */
    .modal-backdrop-wo {
      position: fixed;
      inset: 0;
      background: rgba(2, 6, 15, 0.78);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 9999;
    }

    .modal-backdrop-wo.open { display: flex; }

    .modal-box {
      width: 100%;
      max-width: 580px;
      max-height: 92vh;
      overflow-y: auto;
      background: #0d1426;
      border: 1px solid var(--border-gold);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 24px 64px rgba(0, 0, 0, 0.65);
    }

    .modal-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--border-subtle);
    }

    .modal-head h3 {
      font-family: 'Cinzel', serif;
      font-size: 1.08rem;
      margin: 0;
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .code-pre {
      background: #04070e;
      border: 1px solid var(--border-subtle);
      border-radius: 10px;
      padding: 12px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      color: #cbd5e1;
      max-height: 210px;
      overflow: auto;
      white-space: pre;
      margin: 8px 0 12px;
    }

    /* TOAST */
    .wo-toast {
      position: fixed;
      right: 20px;
      bottom: 20px;
      background: #0f172a;
      border: 1px solid var(--gold);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
      display: none;
      align-items: center;
      gap: 9px;
      z-index: 10050;
    }

    .wo-toast.show { display: flex; }

    @media (max-width: 1100px) {
      .kpi-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 640px) {
      .kpi-grid { grid-template-columns: repeat(2, 1fr); }
      .form-grid-2 { grid-template-columns: 1fr; }
      .dash-topbar { padding: 14px; }
    }
  </style>
</head>
<body>

  <!-- PASSCODE LOCK SCREEN -->
  <div id="lockScreen" class="lock-screen">
    <div class="lock-card">
      <div class="lock-badge"><i class="fa-solid fa-shield-halved"></i></div>
      <h1 class="lock-title">Web Optimizer Lead CRM</h1>
      <p class="lock-sub">Private executive dashboard to view incoming enquiries, track follow-ups, and upgrade lead statuses.</p>

      <div id="lockError" style="display:none; background:rgba(244,63,94,0.14); border:1px solid #f43f5e; color:#fda4af; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:14px;"></div>
      <div id="lockSuccess" style="display:none; background:rgba(16,185,129,0.14); border:1px solid #10b981; color:#6ee7b7; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:14px;"></div>

      <!-- LOGIN PANEL -->
      <form id="unlockForm" onsubmit="unlockDashboard(event)">
        <div style="margin-bottom: 14px;">
          <label for="dashPinInput" class="field-label">Admin Password *</label>
          <input type="password" id="dashPinInput" class="ctrl-input" placeholder="Enter your dashboard password" required autocomplete="current-password">
        </div>
        <div style="margin-bottom: 18px;">
          <label for="lockServerApiInput" class="field-label">PHP + MySQL Server URL</label>
          <input type="url" id="lockServerApiInput" class="ctrl-input" placeholder="https://api.weboptimizer.in">
        </div>
        <button type="submit" id="unlockBtn" class="btn-gold" style="width:100%;">
          <i class="fa-solid fa-unlock-keyhole"></i> Sign In to Dashboard
        </button>
        <div style="text-align:center; margin-top:12px;">
          <button type="button" onclick="showForgotPinPanel()" style="background:none; border:none; color:var(--gold-light); font-size:12.5px; font-weight:600; cursor:pointer; text-decoration:underline;">
            <i class="fa-solid fa-key"></i> Forgot Password? Reset via Email OTP
          </button>
        </div>
      </form>

      <!-- FORGOT PASSWORD (2-STEP EMAIL OTP VERIFICATION PANEL) -->
      <div id="forgotPinPanel" style="display:none;">
        <div id="otpStep1Box">
          <p style="font-size:12.5px; color:#cbd5e1; margin-bottom:12px;">
            Enter your registered Admin Email to receive a <strong>6-digit verification OTP</strong> (valid for 10 minutes).
          </p>
          <form onsubmit="requestResetOtp(event)">
            <div style="margin-bottom:14px;">
              <label for="otpAdminEmail" class="field-label">Registered Admin Email *</label>
              <input type="email" id="otpAdminEmail" class="ctrl-input" placeholder="weboptimizer.in@gmail.com" value="weboptimizer.in@gmail.com" required>
            </div>
            <button type="submit" id="sendOtpBtn" class="btn-gold" style="width:100%;">
              <i class="fa-solid fa-paper-plane"></i> Send 6-Digit OTP to Email
            </button>
          </form>
        </div>

        <div id="otpStep2Box" style="display:none; margin-top:14px; padding-top:14px; border-top:1px solid var(--border-subtle);">
          <form onsubmit="verifyOtpAndResetPin(event)">
            <div style="margin-bottom:12px;">
              <label for="otpCodeInput" class="field-label">Enter 6-Digit Email OTP *</label>
              <input type="text" id="otpCodeInput" class="ctrl-input" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="e.g. 482910" required style="letter-spacing:4px; font-weight:700; font-family:'JetBrains Mono', monospace; text-align:center; font-size:16px;">
            </div>
            <div style="margin-bottom:12px;">
              <label for="otpNewPinInput" class="field-label">New Password (Min 6 characters) *</label>
              <input type="password" id="otpNewPinInput" class="ctrl-input" minlength="6" maxlength="64" placeholder="Enter new strong password" required>
            </div>
            <div style="margin-bottom:14px;">
              <label for="otpConfirmPinInput" class="field-label">Confirm New Password *</label>
              <input type="password" id="otpConfirmPinInput" class="ctrl-input" minlength="6" maxlength="64" placeholder="Re-enter new password" required>
            </div>
            <button type="submit" id="verifyOtpBtn" class="btn-gold" style="width:100%;">
              <i class="fa-solid fa-circle-check"></i> Verify OTP &amp; Reset Password
            </button>
          </form>
        </div>

        <div style="text-align:center; margin-top:12px;">
          <button type="button" onclick="showLoginPanel()" style="background:none; border:none; color:var(--text-muted); font-size:12.5px; font-weight:600; cursor:pointer;">
            <i class="fa-solid fa-arrow-left"></i> Back to Sign In
          </button>
        </div>
      </div>

      <div style="margin-top: 16px; display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--text-muted);">
        <a href="<?php echo htmlspecialchars($home_url); ?>" style="color:var(--gold-light); text-decoration:none;"><i class="fa-solid fa-arrow-left"></i> Back to Website</a>
        <span>Private &bull; NoIndex</span>
      </div>
    </div>
  </div>

  <!-- MAIN DASHBOARD -->
  <div id="dashboardApp" class="dash-wrap">
    <!-- Top Header -->
    <header class="dash-topbar">
      <div class="brand-group">
        <div class="brand-icon"><i class="fa-solid fa-chart-line"></i></div>
        <div>
          <h1>Web Optimizer &mdash; Lead Management Dashboard</h1>
          <p>Track all incoming website enquiries, contact clients on WhatsApp, and upgrade lead statuses.</p>
        </div>
        <span id="syncModeBadge" class="sync-pill"><i class="fa-solid fa-database"></i> Connecting...</span>
      </div>
      <div class="topbar-actions">
        <button type="button" class="btn-gold" onclick="openAddLeadModal()">
          <i class="fa-solid fa-plus"></i> Add Lead
        </button>
        <button type="button" class="btn-ghost" onclick="loadLeads(true)">
          <i class="fa-solid fa-rotate"></i> Refresh
        </button>
        <button type="button" class="btn-ghost" onclick="exportLeadsCsv()">
          <i class="fa-solid fa-file-csv"></i> Export CSV
        </button>
        <button type="button" class="btn-ghost" onclick="openChangePinModal()">
          <i class="fa-solid fa-key"></i> Change Password
        </button>
        <button type="button" class="btn-ghost" onclick="openSetupModal()">
          <i class="fa-solid fa-database"></i> Server DB Setup
        </button>
        <a href="<?php echo htmlspecialchars($home_url); ?>" class="btn-ghost">
          <i class="fa-solid fa-globe"></i> Website
        </a>
        <button type="button" class="btn-ghost btn-danger" onclick="lockDashboard()">
          <i class="fa-solid fa-right-from-bracket"></i> Log Out
        </button>
      </div>
    </header>

    <!-- Server Database Setup Helper Banner (Shown when running on static GitHub Pages without Server/Cloud connected) -->
    <div id="cloudSetupBanner" class="setup-banner">
      <div>
        <strong style="color:var(--gold-light);"><i class="fa-solid fa-database"></i> Running in Local Browser Mode:</strong>
        <span style="color:#e2e8f0;">Static GitHub Pages does not run PHP/MySQL. Connect your <strong>PHP + MySQL Server URL</strong> (cPanel / Hostinger / VPS / XAMPP) or Google Sheets Sync so all customers' leads appear live here.</span>
      </div>
      <button type="button" class="btn-gold" style="padding:8px 14px; font-size:12.5px;" onclick="openSetupModal()">
        <i class="fa-solid fa-plug"></i> Connect Server Database
      </button>
    </div>

    <!-- KPI Pipeline Summary Cards -->
    <section class="kpi-grid" aria-label="Lead Pipeline Summary">
      <div class="kpi-card active" data-kpi-status="ALL" onclick="filterByKpi('ALL')">
        <div class="kpi-top"><span>Total Leads</span><i class="fa-solid fa-users" style="color:var(--gold);"></i></div>
        <div class="kpi-val" id="kpiTotal">0</div>
        <div class="kpi-sub">All recorded enquiries</div>
      </div>
      <div class="kpi-card" data-kpi-status="New" onclick="filterByKpi('New')">
        <div class="kpi-top"><span>New</span><i class="fa-solid fa-sparkles" style="color:var(--blue);"></i></div>
        <div class="kpi-val" id="kpiNew" style="color:var(--blue);">0</div>
        <div class="kpi-sub">Needs quick call / WA</div>
      </div>
      <div class="kpi-card" data-kpi-status="Contacted" onclick="filterByKpi('Contacted')">
        <div class="kpi-top"><span>Contacted</span><i class="fa-solid fa-phone-volume" style="color:var(--amber);"></i></div>
        <div class="kpi-val" id="kpiContacted" style="color:var(--amber);">0</div>
        <div class="kpi-sub">Initial discussion done</div>
      </div>
      <div class="kpi-card" data-kpi-status="Proposal Sent" onclick="filterByKpi('Proposal Sent')">
        <div class="kpi-top"><span>Proposal Sent</span><i class="fa-solid fa-file-invoice" style="color:var(--purple);"></i></div>
        <div class="kpi-val" id="kpiProposal" style="color:var(--purple);">0</div>
        <div class="kpi-sub">Quotation shared</div>
      </div>
      <div class="kpi-card" data-kpi-status="Negotiation" onclick="filterByKpi('Negotiation')">
        <div class="kpi-top"><span>Negotiation</span><i class="fa-solid fa-handshake" style="color:var(--indigo);"></i></div>
        <div class="kpi-val" id="kpiNegotiation" style="color:var(--indigo);">0</div>
        <div class="kpi-sub">Finalizing scope</div>
      </div>
      <div class="kpi-card" data-kpi-status="Won" onclick="filterByKpi('Won')">
        <div class="kpi-top"><span>Won / Closed</span><i class="fa-solid fa-trophy" style="color:var(--green);"></i></div>
        <div class="kpi-val" id="kpiWon" style="color:var(--green);">0</div>
        <div class="kpi-sub" id="kpiWonSub">0% conversion</div>
      </div>
    </section>

    <!-- Leads by Area / Location Breakdown Strip -->
    <section id="locationSummaryBar" class="loc-summary-bar" aria-label="Leads by Location & Area">
      <span class="loc-summary-label"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> Leads by Location:</span>
      <span style="font-size:12px; color:var(--text-muted);">Loading area breakdown...</span>
    </section>

    <!-- Search & Filters -->
    <section class="toolbar-card">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" class="ctrl-input" placeholder="Search by name, phone, email, area/location, Ref ID, service, or notes..." oninput="renderLeadsTable()">
      </div>
      <select id="locationFilter" class="ctrl-select filter-select" onchange="syncLocationChips(); renderLeadsTable();">
        <option value="ALL">All Locations / Areas</option>
        <option value="REGION:Bangalore">Bangalore (All Areas)</option>
        <option value="REGION:Odisha">Odisha (All Cities)</option>
        <option value="REGION:Other">General / Other</option>
      </select>
      <select id="statusFilter" class="ctrl-select filter-select" onchange="syncKpiHighlight(); renderLeadsTable();">
        <option value="ALL">All Statuses</option>
        <option value="New">New</option>
        <option value="Contacted">Contacted</option>
        <option value="Proposal Sent">Proposal Sent</option>
        <option value="Negotiation">Negotiation</option>
        <option value="Won">Won</option>
        <option value="Lost">Lost</option>
      </select>
      <select id="serviceFilter" class="ctrl-select filter-select" onchange="renderLeadsTable()">
        <option value="ALL">All Services</option>
      </select>
      <span id="visibleCountLabel" style="font-size:12.5px; color:var(--text-muted); font-weight:600; white-space:nowrap;">0 leads</span>
    </section>

    <!-- Leads Data Table -->
    <section class="table-card">
      <div class="table-responsive">
        <table class="leads-table">
          <thead>
            <tr>
              <th>Ref ID &amp; Date</th>
              <th>Client Details</th>
              <th>Location / Area</th>
              <th>Service &amp; Requirement</th>
              <th>Upgrade Status</th>
              <th>Value &amp; Notes</th>
              <th>Quick Actions</th>
            </tr>
          </thead>
          <tbody id="leadsTableBody"></tbody>
        </table>
      </div>
      <div id="emptyStateBox" class="empty-state" style="display:none;">
        <i class="fa-solid fa-inbox"></i>
        <h3 style="color:#fff; margin-bottom:6px;">No leads found yet</h3>
        <p style="font-size:13px; max-width:460px; margin:0 auto 16px;">
          Submit a test enquiry on your website, click <strong>+ Add Lead</strong> to record a phone/WhatsApp enquiry, or connect your live Google Sheets Sync.
        </p>
        <button type="button" class="btn-gold" onclick="openAddLeadModal()"><i class="fa-solid fa-plus"></i> Add Your First Lead</button>
      </div>
    </section>
  </div>

  <!-- SHARED BANGALORE & ODISHA AREA SUGGESTIONS FOR CRM -->
  <datalist id="dashLocationSuggestions">
    <?php foreach ($dash_blr_areas as $slug => $info): ?>
      <option value="<?php echo htmlspecialchars($info['name'] . ', Bangalore'); ?>"></option>
    <?php endforeach; ?>
    <?php foreach ($dash_odisha_areas as $slug => $info): ?>
      <option value="<?php echo htmlspecialchars($info['name'] . ', Odisha'); ?>"></option>
    <?php endforeach; ?>
  </datalist>

  <!-- MODAL 1: ADD MANUAL LEAD -->
  <div id="addLeadModal" class="modal-backdrop-wo" role="dialog" aria-modal="true" aria-labelledby="addLeadTitle">
    <div class="modal-box">
      <div class="modal-head">
        <h3 id="addLeadTitle"><i class="fa-solid fa-user-plus" style="color:var(--gold); margin-right:6px;"></i> Add New Lead Manually</h3>
        <button type="button" class="icon-btn" onclick="closeModal('addLeadModal')"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form id="addLeadForm" onsubmit="submitNewLead(event)">
        <div class="form-grid-2" style="margin-bottom:12px;">
          <div>
            <label class="field-label" for="addName">Client Name *</label>
            <input type="text" id="addName" class="ctrl-input" placeholder="Full Name" required>
          </div>
          <div>
            <label class="field-label" for="addPhone">Phone / WhatsApp *</label>
            <input type="tel" id="addPhone" class="ctrl-input" placeholder="+91 9876543210" required>
          </div>
        </div>
        <div class="form-grid-2" style="margin-bottom:12px;">
          <div>
            <label class="field-label" for="addEmail">Email ID</label>
            <input type="email" id="addEmail" class="ctrl-input" placeholder="client@gmail.com">
          </div>
          <div>
            <label class="field-label" for="addLocation">Location / Area</label>
            <input type="text" id="addLocation" list="dashLocationSuggestions" class="ctrl-input" placeholder="e.g. Whitefield, Bangalore or Bhubaneswar, Odisha">
          </div>
        </div>
        <div class="form-grid-2" style="margin-bottom:12px;">
          <div>
            <label class="field-label" for="addService">Service *</label>
            <select id="addService" class="ctrl-select">
              <option value="Website Design Service">Website Design Service</option>
              <option value="Digital Marketing Service">Digital Marketing Service</option>
              <option value="AI SEO & Local SEO Service">AI SEO &amp; Local SEO Service</option>
              <option value="Social Media Marketing (SMM)">Social Media Marketing (SMM)</option>
              <option value="Performance Marketing & Google Ads">Performance Marketing &amp; Google Ads</option>
              <option value="Hospital & Doctor Appointment Booking with Payment">Hospital &amp; Doctor Appointment Booking with Payment</option>
              <option value="School Website Design & Maintenance">School Website Design &amp; Maintenance</option>
              <option value="Quotation & Billing Application Service">Quotation &amp; Billing Application Service</option>
              <option value="Paid Google Ads Service">Paid Google Ads Service</option>
              <option value="Meta Paid Ads (Facebook & Instagram)">Meta Paid Ads (Facebook &amp; Instagram)</option>
              <option value="Mobile Application Development Service">Mobile Application Development Service</option>
              <option value="Web Application Development Service">Web Application Development Service</option>
              <option value="SEO & Google Maps Ranking Service">SEO &amp; Google Maps Ranking Service</option>
              <option value="Other Custom Service / Consultation">Other Custom Service / Consultation</option>
            </select>
          </div>
          <div>
            <label class="field-label" for="addStatus">Initial Status</label>
            <select id="addStatus" class="ctrl-select">
              <option value="New">New</option>
              <option value="Contacted">Contacted</option>
              <option value="Proposal Sent">Proposal Sent</option>
              <option value="Negotiation">Negotiation</option>
              <option value="Won">Won</option>
              <option value="Lost">Lost</option>
            </select>
          </div>
        </div>
        <div style="margin-bottom:12px;">
          <label class="field-label" for="addValue">Est. Deal Value (₹)</label>
          <input type="text" id="addValue" class="ctrl-input" placeholder="e.g. 25000">
        </div>
        <div style="margin-bottom:12px;">
          <label class="field-label" for="addRequirement">Requirement Details</label>
          <textarea id="addRequirement" rows="2" class="ctrl-textarea" placeholder="What does the client need?"></textarea>
        </div>
        <div style="margin-bottom:16px;">
          <label class="field-label" for="addNotes">Internal Follow-Up Notes</label>
          <textarea id="addNotes" rows="2" class="ctrl-textarea" placeholder="Next call date, quote shared, budget notes..."></textarea>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:10px;">
          <button type="button" class="btn-ghost" onclick="closeModal('addLeadModal')">Cancel</button>
          <button type="submit" class="btn-gold"><i class="fa-solid fa-check"></i> Save Lead</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL 2: VIEW / EDIT LEAD DETAILS & UPGRADE STATUS -->
  <div id="editLeadModal" class="modal-backdrop-wo" role="dialog" aria-modal="true" aria-labelledby="editLeadTitle">
    <div class="modal-box">
      <div class="modal-head">
        <h3 id="editLeadTitle"><i class="fa-solid fa-pen-to-square" style="color:var(--gold); margin-right:6px;"></i> Lead Details &amp; Status Upgrade</h3>
        <button type="button" class="icon-btn" onclick="closeModal('editLeadModal')"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div id="editLeadSummary" style="background:rgba(4,7,14,0.65); border:1px solid var(--border-subtle); border-radius:12px; padding:14px; margin-bottom:14px; font-size:13px;"></div>
      <form id="editLeadForm" onsubmit="saveLeadDetails(event)">
        <input type="hidden" id="editRefId">
        <div class="form-grid-2" style="margin-bottom:12px;">
          <div>
            <label class="field-label" for="editStatus">Upgrade Status *</label>
            <select id="editStatus" class="ctrl-select">
              <option value="New">New</option>
              <option value="Contacted">Contacted</option>
              <option value="Proposal Sent">Proposal Sent</option>
              <option value="Negotiation">Negotiation</option>
              <option value="Won">Won</option>
              <option value="Lost">Lost</option>
            </select>
          </div>
          <div>
            <label class="field-label" for="editDealValue">Estimated / Final Deal Value (₹)</label>
            <input type="text" id="editDealValue" class="ctrl-input" placeholder="e.g. 35000">
          </div>
        </div>
        <div style="margin-bottom:12px;">
          <label class="field-label" for="editService">Service</label>
          <input type="text" id="editService" class="ctrl-input">
        </div>
        <div style="margin-bottom:16px;">
          <label class="field-label" for="editNotes">Follow-Up Notes / Call Summary</label>
          <textarea id="editNotes" rows="3" class="ctrl-textarea" placeholder="Add call summary, quotation amount, next follow-up date..."></textarea>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <a id="editWaBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-ghost" style="border-color:rgba(37,211,102,0.45); color:#25d366;">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp Client
          </a>
          <div style="display:flex; gap:10px;">
            <button type="button" class="btn-ghost" onclick="closeModal('editLeadModal')">Cancel</button>
            <button type="submit" class="btn-gold"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL 3: SERVER MYSQL DATABASE & CLOUD SYNC SETUP -->
  <div id="setupModal" class="modal-backdrop-wo" role="dialog" aria-modal="true" aria-labelledby="setupModalTitle">
    <div class="modal-box" style="max-width:680px;">
      <div class="modal-head">
        <h3 id="setupModalTitle"><i class="fa-solid fa-database" style="color:var(--gold); margin-right:6px;"></i> Server MySQL Database Connection Setup</h3>
        <button type="button" class="icon-btn" onclick="closeModal('setupModal')"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div style="background:rgba(16,185,129,0.08); border:1px solid rgba(16,185,129,0.35); border-radius:12px; padding:12px 14px; margin-bottom:14px; font-size:12.5px; color:#d1fae5;">
        <strong>MySQL Server Setup (cPanel / Hostinger / VPS / XAMPP):</strong>
        <ol style="margin:6px 0 0 18px; line-height:1.65;">
          <li>Create a MySQL database (e.g. <code>weboptimizer_leads</code>) and import <code>database/schema.sql</code> in phpMyAdmin (or let <code>includes/db.php</code> auto-create the <code>wo_leads</code> table).</li>
          <li>Configure your server database credentials and admin passcode in your private server configuration (or environment variables).</li>
          <li>If your site runs directly on that PHP server, leave the Server URL below blank. If your frontend stays on GitHub Pages and your PHP+MySQL API is on another server/subdomain (e.g. <code>https://api.weboptimizer.in</code>), paste that URL below.</li>
        </ol>
      </div>

      <form onsubmit="saveCloudConfig(event)">
        <div style="margin-bottom:12px;">
          <label class="field-label" for="setupServerApiUrl">PHP + MySQL Server API Base URL (Optional)</label>
          <input type="url" id="setupServerApiUrl" class="ctrl-input" placeholder="Leave blank for same server, or e.g. https://api.weboptimizer.in">
        </div>
        <div style="margin-bottom:12px;">
          <label class="field-label" for="setupCloudUrl">Alternative: Google Sheets Apps Script URL (Optional)</label>
          <input type="url" id="setupCloudUrl" class="ctrl-input" placeholder="https://script.google.com/macros/s/.../exec">
        </div>
        <div style="margin-bottom:14px;">
          <label class="field-label" for="setupPinInput">Dashboard Admin Passcode</label>
          <input type="password" id="setupPinInput" class="ctrl-input" placeholder="Enter your admin passcode" autocomplete="off">
        </div>
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
          <button type="button" class="btn-ghost btn-danger" onclick="clearCloudConfig()">Reset Custom URLs</button>
          <div style="display:flex; gap:10px;">
            <button type="button" class="btn-ghost" onclick="closeModal('setupModal')">Close</button>
            <button type="submit" class="btn-gold"><i class="fa-solid fa-plug"></i> Save &amp; Connect Database</button>
          </div>
        </div>
      </form>

      <details style="border-top:1px solid var(--border-subtle); padding-top:10px;">
        <summary style="cursor:pointer; font-size:12px; color:var(--gold-light); font-weight:600;">View MySQL Table Schema (database/schema.sql)</summary>
        <div style="display:flex; justify-content:flex-end; margin-top:8px;">
          <button type="button" class="btn-ghost" style="padding:5px 10px; font-size:11.5px;" onclick="copySqlSchema()">
            <i class="fa-regular fa-copy"></i> Copy SQL Schema
          </button>
        </div>
        <pre id="sqlSchemaBlock" class="code-pre"></pre>
      </details>
    </div>
  </div>

  <!-- MODAL 4: CHANGE DASHBOARD PASSWORD -->
  <div id="changePinModal" class="modal-backdrop-wo" role="dialog" aria-modal="true" aria-labelledby="changePinTitle">
    <div class="modal-box" style="max-width:440px;">
      <div class="modal-head">
        <h3 id="changePinTitle"><i class="fa-solid fa-key" style="color:var(--gold); margin-right:6px;"></i> Change Admin Password</h3>
        <button type="button" class="icon-btn" onclick="closeModal('changePinModal')"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form id="changePinForm" onsubmit="submitChangePin(event)">
        <div style="margin-bottom:12px;">
          <label class="field-label" for="newPinInput">New Password (Min 6 characters) *</label>
          <input type="password" id="newPinInput" class="ctrl-input" minlength="6" maxlength="64" placeholder="Enter new strong password" required>
        </div>
        <div style="margin-bottom:16px;">
          <label class="field-label" for="confirmNewPinInput">Confirm New Password *</label>
          <input type="password" id="confirmNewPinInput" class="ctrl-input" minlength="6" maxlength="64" placeholder="Re-enter new password" required>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <button type="button" onclick="closeModal('changePinModal'); lockDashboard(); showForgotPinPanel();" style="background:none; border:none; color:var(--gold-light); font-size:12px; font-weight:600; cursor:pointer; text-decoration:underline;">
            Reset via Email OTP
          </button>
          <div style="display:flex; gap:10px;">
            <button type="button" class="btn-ghost" onclick="closeModal('changePinModal')">Cancel</button>
            <button type="submit" id="saveNewPinBtn" class="btn-gold"><i class="fa-solid fa-check"></i> Update Password</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- TOAST -->
  <div id="woToast" class="wo-toast"><i class="fa-solid fa-circle-check" style="color:var(--green);"></i><span id="woToastMsg"></span></div>

  <script>
    // =========================================================================
    // WEB OPTIMIZER LEAD CRM ENGINE (MYSQL SERVER + CLOUD SHEETS + LOCAL)
    // =========================================================================
    const BASE_URL = <?php echo json_encode($home_url); ?>;
    const DEFAULT_SERVER_API_BASE = 'https://api.weboptimizer.in'; // Live Hostinger PHP + MySQL API Server
    const DEFAULT_CLOUD_API_URL = '';
    const LOCAL_LEADS_KEY = 'wo_leads_local_v1';
    const SERVER_API_KEY = 'wo_server_api_base';
    const CLOUD_URL_KEY = 'wo_leads_cloud_url';
    const SESSION_PIN_KEY = 'wo_dash_pin_session';

    const SQL_SCHEMA_TEMPLATE = `CREATE TABLE IF NOT EXISTS wo_leads (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ref_id VARCHAR(40) NOT NULL,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(32) NOT NULL,
  email VARCHAR(160) NOT NULL DEFAULT 'Not provided',
  service VARCHAR(160) NOT NULL DEFAULT 'General Service Enquiry',
  requirement TEXT NULL,
  source_url VARCHAR(255) NOT NULL DEFAULT '',
  client_ip VARCHAR(64) NOT NULL DEFAULT '',
  status ENUM('New','Contacted','Proposal Sent','Negotiation','Won','Lost') NOT NULL DEFAULT 'New',
  deal_value VARCHAR(40) NOT NULL DEFAULT '',
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_ref_id (ref_id),
  KEY idx_status (status),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;`;

    let currentPin = '';
    let activeMode = 'local'; // 'mysql' | 'php' | 'cloud' | 'local'
    let allLeads = [];

    function escHtml(str) {
      return String(str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function getServerApiBase() {
      return (localStorage.getItem(SERVER_API_KEY) || DEFAULT_SERVER_API_BASE || '').trim().replace(/\/+$/, '');
    }

    function getPhpApiUrl() {
      const customBase = getServerApiBase();
      return customBase ? (customBase + '/api-leads.php') : (BASE_URL + 'api-leads.php');
    }

    function getCloudUrl() {
      return (localStorage.getItem(CLOUD_URL_KEY) || DEFAULT_CLOUD_API_URL || '').trim();
    }

    function showToast(msg, isError) {
      const toast = document.getElementById('woToast');
      const icon = toast.querySelector('i');
      document.getElementById('woToastMsg').textContent = msg;
      icon.className = isError ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
      icon.style.color = isError ? '#f43f5e' : '#10b981';
      toast.classList.add('show');
      clearTimeout(window._woToastT);
      window._woToastT = setTimeout(() => toast.classList.remove('show'), 3200);
    }

    function readLocalLeads() {
      try {
        const raw = localStorage.getItem(LOCAL_LEADS_KEY);
        const arr = raw ? JSON.parse(raw) : [];
        return Array.isArray(arr) ? arr : [];
      } catch (e) { return []; }
    }

    function writeLocalLeads(leads) {
      try {
        localStorage.setItem(LOCAL_LEADS_KEY, JSON.stringify(leads));
      } catch (e) {}
    }

    function setSyncBadge(mode) {
      activeMode = mode;
      const badge = document.getElementById('syncModeBadge');
      const banner = document.getElementById('cloudSetupBanner');
      if (mode === 'mysql') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<i class="fa-solid fa-database"></i> MySQL Database Live';
        banner.style.display = 'none';
      } else if (mode === 'php') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<i class="fa-solid fa-server"></i> PHP Server Live (JSON)';
        banner.style.display = 'none';
      } else if (mode === 'cloud') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<i class="fa-solid fa-cloud"></i> Cloud Live (Google Sheets)';
        banner.style.display = 'none';
      } else {
        badge.className = 'sync-pill warn';
        badge.innerHTML = '<i class="fa-solid fa-laptop"></i> Local Browser Mode';
        banner.style.display = 'flex';
      }
    }

    async function unlockDashboard(e) {
      if (e) e.preventDefault();
      const pinVal = (document.getElementById('dashPinInput').value || '').trim();
      const serverVal = (document.getElementById('lockServerApiInput').value || '').trim();
      const errEl = document.getElementById('lockError');
      errEl.style.display = 'none';

      if (!pinVal) {
        errEl.textContent = 'Please enter your dashboard passcode.';
        errEl.style.display = 'block';
        return;
      }

      if (serverVal) {
        localStorage.setItem(SERVER_API_KEY, serverVal);
      }

      currentPin = pinVal;
      const unlockBtn = document.getElementById('unlockBtn');
      unlockBtn.disabled = true;
      unlockBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Verifying...';

      const ok = await loadLeads(false, true);
      unlockBtn.disabled = false;
      unlockBtn.innerHTML = '<i class="fa-solid fa-unlock-keyhole"></i> Open Lead Dashboard';

      if (!ok) {
        if (!errEl.textContent) {
          errEl.textContent = 'Invalid passcode. Please check your admin passcode or use Forgot Passcode to reset via OTP.';
        }
        errEl.style.display = 'block';
        return;
      }

      try { sessionStorage.setItem(SESSION_PIN_KEY, currentPin); } catch (ex) {}
      document.getElementById('lockScreen').style.display = 'none';
      document.getElementById('dashboardApp').style.display = 'block';
    }

    function lockDashboard() {
      currentPin = '';
      try { sessionStorage.removeItem(SESSION_PIN_KEY); } catch (e) {}
      document.getElementById('dashPinInput').value = '';
      document.getElementById('dashboardApp').style.display = 'none';
      document.getElementById('lockScreen').style.display = 'flex';
    }

    async function loadLeads(notify, isAuthCheck) {
      // Priority 1: PHP + MySQL Server Backend (api-leads.php)
      try {
        const res = await fetch(getPhpApiUrl() + '?action=list', {
          method: 'GET',
          headers: { 'X-Admin-Pin': currentPin, 'Accept': 'application/json' }
        });
        if (res.status === 429) {
          const errData = await res.json().catch(() => ({}));
          const errEl = document.getElementById('lockError');
          if (errEl) errEl.textContent = errData.message || 'Too many failed attempts. Please wait before trying again.';
          return false;
        }
        if (res.status === 401) {
          return false;
        }
        const ct = (res.headers.get('content-type') || '').toLowerCase();
        if (res.ok && ct.includes('application/json')) {
          const data = await res.json();
          if (data && data.status === 'success' && Array.isArray(data.leads)) {
            allLeads = data.leads;
            writeLocalLeads(allLeads);
            const serverMode = data.mode === 'mysql' ? 'mysql' : 'php';
            setSyncBadge(serverMode);
            refreshUI();
            if (notify) {
              showToast('Loaded ' + allLeads.length + ' live leads from ' + (serverMode === 'mysql' ? 'MySQL Database.' : 'PHP Server.'));
            }
            return true;
          }
        }
      } catch (err) {
        // Static host without external PHP server — try Cloud or Local below
      }

      // Priority 2: Optional Google Sheets Cloud Sync
      const cloudUrl = getCloudUrl();
      if (cloudUrl) {
        try {
          const res = await fetch(cloudUrl + '?action=list&pin=' + encodeURIComponent(currentPin));
          const data = await res.json();
          if (data && data.status === 'success' && Array.isArray(data.leads)) {
            allLeads = data.leads;
            writeLocalLeads(allLeads);
            setSyncBadge('cloud');
            refreshUI();
            if (notify) showToast('Synced ' + allLeads.length + ' live leads from Google Sheets.');
            return true;
          } else if (data && data.status === 'error') {
            if (isAuthCheck) return false;
            showToast(data.message || 'Cloud sync unauthorized.', true);
            return false;
          }
        } catch (err) {
          if (notify) showToast('Could not reach Cloud Sync URL; showing local cache.', true);
        }
      }

      // Priority 3: Local Browser Mode (Only when no live server API responded)
      if (isAuthCheck && currentPin.length < 4) {
        return false;
      }

      allLeads = readLocalLeads();
      setSyncBadge('local');
      refreshUI();
      if (notify) showToast('Refreshed ' + allLeads.length + ' locally saved leads.');
      return true;
    }

    // =========================================================================
    // LOCATION & AREA INTELLIGENCE ENGINE (50 BANGALORE AREAS + 50 ODISHA CITIES)
    // =========================================================================
    const BANGALORE_AREA_MAP = <?php echo json_encode($dash_blr_areas, JSON_UNESCAPED_UNICODE); ?>;
    const ODISHA_AREA_MAP = <?php echo json_encode($dash_odisha_areas, JSON_UNESCAPED_UNICODE); ?>;

    function titleCaseSlug(slug) {
      return String(slug || '')
        .replace(/[-_]+/g, ' ')
        .replace(/\b\w/g, c => c.toUpperCase())
        .trim();
    }

    function detectRegionFromText(text) {
      const low = String(text || '').toLowerCase();
      if (!low) return '';
      if (/\b(bangalore|bengaluru|karnataka|kr\s*puram|krishnarajapuram|kodigehalli|whitefield|koramangala|indiranagar|hsr|btm|electronic\s*city|marathahalli|bellandur|sarjapur|hebbal|yelahanka|jayanagar|jp\s*nagar|malleshwaram|rajajinagar|banashankari|mahadevapura|hoodi|brookefield|kalyan\s*nagar|ramamurthy\s*nagar|hennur|thanisandra|jakkur|devanahalli|hoskote|anekal|bommasandra|kengeri|peenya|yeswanthpur|vijayanagar|mg\s*road|ulsoor|domlur|ejipura|madiwala|silk\s*board|varthur|panathur|kadugodi|horamavu|banaswadi|sahakarnagar|vidyaranyapura|bannerghatta|kanakapura|rr\s*nagar|nagarbhavi|attibele|jigani|nelamangala|bidadi|dodballapur|560\d{3})\b/.test(low)) {
        return 'Bangalore';
      }
      for (const slug in BANGALORE_AREA_MAP) {
        const nm = (BANGALORE_AREA_MAP[slug].name || '').toLowerCase();
        if (nm && low.includes(nm)) return 'Bangalore';
      }
      if (/\b(odisha|orissa|bhubaneswar|cuttack|rourkela|puri|sambalpur|berhampur|balasore|bhadrak|baripada|jharsuguda|angul|dhenkanal|jajpur|kendrapara|jagatsinghpur|paradip|khordha|nayagarh|kendujhar|keonjhar|sundargarh|bargarh|balangir|kalahandi|bhawanipatna|koraput|jeypore|rayagada|nabarangpur|malkangiri|gajapati|paralakhemundi|kandhamal|phulbani|boudh|sonepur|subarnapur|deogarh|nuapada|mayurbhanj|75\d{4}|76\d{4})\b/.test(low)) {
        return 'Odisha';
      }
      for (const slug in ODISHA_AREA_MAP) {
        const nm = (ODISHA_AREA_MAP[slug].name || '').toLowerCase();
        if (nm && low.includes(nm)) return 'Odisha';
      }
      return '';
    }

    function parseLeadLocation(lead) {
      const rawSrc = String((lead && lead.source_url) || '').trim();
      let urlPart = rawSrc;
      let explicitArea = '';

      // Extract explicit "| Area: ..." suffix if captured from form or manual entry
      const areaMatch = rawSrc.match(/\|\s*Area:\s*(.+)$/i);
      if (areaMatch) {
        explicitArea = areaMatch[1].trim();
        urlPart = rawSrc.slice(0, areaMatch.index).trim();
      } else if (/^Manual Entry\s*[-:|]\s*(.+)$/i.test(rawSrc)) {
        explicitArea = rawSrc.replace(/^Manual Entry\s*[-:|]\s*/i, '').trim();
        urlPart = 'Manual Entry';
      }

      let path = '';
      let pageHref = '';
      if (/^https?:\/\//i.test(urlPart)) {
        pageHref = urlPart;
        try {
          const u = new URL(urlPart);
          path = (u.pathname || '/').replace(/\/+$/, '') || '/';
        } catch (e) {
          path = urlPart;
        }
      } else if (urlPart.startsWith('/')) {
        path = urlPart.replace(/\/+$/, '') || '/';
        pageHref = 'https://www.weboptimizer.in' + path;
      }

      let region = '';
      let area = '';
      let sub = '';

      // 1. Parse /bangalore/... silo paths
      if (path === '/bangalore' || path.startsWith('/bangalore/')) {
        region = 'Bangalore';
        const segs = path.replace(/^\/+/, '').split('/');
        // /bangalore/service/{service-slug}/{area-slug}
        if (segs[1] === 'service' && segs[3]) {
          const aSlug = segs[3].toLowerCase();
          const meta = BANGALORE_AREA_MAP[aSlug];
          area = meta ? meta.name : titleCaseSlug(aSlug);
          sub = (meta && meta.zone ? meta.zone + ' • ' : '') + 'Bangalore, KA';
        } else if (segs[1] === 'location' && segs[2]) {
          const aSlug = segs[2].toLowerCase();
          const meta = BANGALORE_AREA_MAP[aSlug];
          area = meta ? meta.name : titleCaseSlug(aSlug);
          sub = (meta && meta.zone ? meta.zone + ' • ' : '') + 'Bangalore, KA';
        } else if (segs[1] === 'contact') {
          area = 'Bangalore Office / Contact';
          sub = 'KR Puram, Bengaluru 560067';
        } else if (segs[1] === 'blog') {
          area = 'Bangalore Blog';
          sub = 'Bengaluru, Karnataka';
        } else if (segs[1] === 'services' || segs[1] === 'service') {
          area = 'Bangalore Services';
          sub = 'Bengaluru, Karnataka';
        } else {
          area = 'Bangalore Hub';
          sub = 'Bengaluru, Karnataka';
        }
      }
      // 2. Parse Odisha location & service+location paths
      else if (path.startsWith('/location/')) {
        const cSlug = path.split('/')[2] ? path.split('/')[2].toLowerCase() : '';
        const meta = ODISHA_AREA_MAP[cSlug];
        region = 'Odisha';
        area = meta ? meta.name : titleCaseSlug(cSlug || 'Odisha');
        sub = (meta && meta.region ? meta.region + ' • ' : '') + 'Odisha';
      } else if (/^\/service\/[^\/]+\/[^\/]+/.test(path)) {
        const segs = path.replace(/^\/+/, '').split('/');
        const cSlug = (segs[2] || '').toLowerCase();
        if (ODISHA_AREA_MAP[cSlug]) {
          region = 'Odisha';
          area = ODISHA_AREA_MAP[cSlug].name;
          sub = (ODISHA_AREA_MAP[cSlug].region ? ODISHA_AREA_MAP[cSlug].region + ' • ' : '') + 'Odisha';
        } else {
          region = 'Odisha';
          area = titleCaseSlug(cSlug);
          sub = 'Odisha Service Page';
        }
      } else if (path === '/contact') {
        region = 'Odisha';
        area = 'Main Contact Page';
        sub = 'Bhubaneswar HQ, Odisha';
      } else if (path === '/' || path === '/index.php') {
        region = 'Other';
        area = 'Website Homepage';
        sub = 'General Website';
      } else if (path.startsWith('/service/')) {
        region = 'Other';
        area = 'Service Page';
        sub = 'Pan-India / General';
      } else if (path.startsWith('/blog')) {
        region = 'Other';
        area = 'Blog Article';
        sub = 'Organic Search';
      } else if (urlPart === 'Manual Entry') {
        region = 'Other';
        area = 'Manual Entry';
        sub = 'Direct Call / WhatsApp';
      } else {
        region = 'Other';
        area = urlPart ? urlPart.slice(0, 40) : 'Website Enquiry';
        sub = 'General Website';
      }

      // 3. If customer or admin entered an explicit Area / City, prioritize it!
      if (explicitArea) {
        const detected = detectRegionFromText(explicitArea);
        if (detected) region = detected;
        const pageCtx = (urlPart === 'Manual Entry') ? 'Manual Entry' : (path && path !== '/' ? 'via ' + path : 'via Website');
        area = explicitArea;
        sub = region === 'Bangalore'
          ? ('Bangalore, KA • ' + pageCtx)
          : (region === 'Odisha' ? ('Odisha • ' + pageCtx) : pageCtx);
      } else if (region === 'Other') {
        // Fallback check on service label / requirement text
        const fallbackReg = detectRegionFromText((lead && lead.service) + ' ' + (lead && lead.requirement));
        if (fallbackReg) {
          region = fallbackReg;
          sub = fallbackReg === 'Bangalore' ? 'Mentioned Bangalore' : 'Mentioned Odisha';
        }
      }

      const regionLabel = region === 'Bangalore'
        ? 'Bangalore, KA'
        : (region === 'Odisha' ? 'Odisha' : 'General');

      return {
        region: region || 'Other',
        regionLabel: regionLabel,
        area: area || 'Website Enquiry',
        sub: sub || '',
        pageHref: pageHref,
        pagePath: path || (urlPart && urlPart !== 'Manual Entry' ? urlPart : '')
      };
    }

    function refreshUI() {
      updateKpis();
      renderLocationSummary();
      populateLocationFilter();
      populateServiceFilter();
      renderLeadsTable();
    }

    function updateKpis() {
      const counts = { New: 0, Contacted: 0, 'Proposal Sent': 0, Negotiation: 0, Won: 0, Lost: 0 };
      let wonRevenue = 0;
      allLeads.forEach(l => {
        const st = l.status || 'New';
        if (counts[st] !== undefined) counts[st]++;
        if (st === 'Won') {
          const num = parseFloat(String(l.deal_value || '').replace(/[^\d.]/g, ''));
          if (!isNaN(num)) wonRevenue += num;
        }
      });
      const total = allLeads.length;
      const conv = total > 0 ? Math.round((counts.Won / total) * 100) : 0;

      document.getElementById('kpiTotal').textContent = total;
      document.getElementById('kpiNew').textContent = counts.New;
      document.getElementById('kpiContacted').textContent = counts.Contacted;
      document.getElementById('kpiProposal').textContent = counts['Proposal Sent'];
      document.getElementById('kpiNegotiation').textContent = counts.Negotiation;
      document.getElementById('kpiWon').textContent = counts.Won;
      document.getElementById('kpiWonSub').textContent = wonRevenue > 0
        ? (conv + '% conv • ₹' + wonRevenue.toLocaleString('en-IN'))
        : (conv + '% conversion');
    }

    function renderLocationSummary() {
      const bar = document.getElementById('locationSummaryBar');
      if (!bar) return;
      const regCounts = { Bangalore: 0, Odisha: 0, Other: 0 };
      const areaCounts = {};
      allLeads.forEach(l => {
        const loc = parseLeadLocation(l);
        if (regCounts[loc.region] !== undefined) regCounts[loc.region]++;
        else regCounts.Other++;
        const key = loc.area;
        if (key) {
          if (!areaCounts[key]) areaCounts[key] = { count: 0, region: loc.region };
          areaCounts[key].count++;
        }
      });

      const currentLoc = (document.getElementById('locationFilter') || {}).value || 'ALL';
      const topAreas = Object.keys(areaCounts)
        .map(k => ({ name: k, count: areaCounts[k].count, region: areaCounts[k].region }))
        .sort((a, b) => b.count - a.count)
        .slice(0, 8);

      let html = `<span class="loc-summary-label"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> Leads by Location:</span>`;
      html += `<button type="button" class="loc-chip ${currentLoc === 'ALL' ? 'active' : ''}" data-loc-val="ALL" onclick="filterByLocation('ALL')">All <span class="loc-chip-count">${allLeads.length}</span></button>`;
      html += `<button type="button" class="loc-chip blr ${currentLoc === 'REGION:Bangalore' ? 'active' : ''}" data-loc-val="REGION:Bangalore" onclick="filterByLocation('REGION:Bangalore')"><i class="fa-solid fa-city" style="font-size:11px;"></i> Bangalore <span class="loc-chip-count">${regCounts.Bangalore}</span></button>`;
      html += `<button type="button" class="loc-chip odisha ${currentLoc === 'REGION:Odisha' ? 'active' : ''}" data-loc-val="REGION:Odisha" onclick="filterByLocation('REGION:Odisha')"><i class="fa-solid fa-landmark" style="font-size:11px;"></i> Odisha <span class="loc-chip-count">${regCounts.Odisha}</span></button>`;
      html += `<button type="button" class="loc-chip ${currentLoc === 'REGION:Other' ? 'active' : ''}" data-loc-val="REGION:Other" onclick="filterByLocation('REGION:Other')"><i class="fa-solid fa-globe" style="font-size:11px;"></i> General <span class="loc-chip-count">${regCounts.Other}</span></button>`;

      if (topAreas.length > 0) {
        html += `<span style="color:rgba(148,163,184,0.35); margin:0 2px;">|</span>`;
        topAreas.forEach(a => {
          const val = 'AREA:' + a.name;
          const extraCls = a.region === 'Bangalore' ? 'blr' : (a.region === 'Odisha' ? 'odisha' : '');
          html += `<button type="button" class="loc-chip ${extraCls} ${currentLoc === val ? 'active' : ''}" data-loc-val="${escHtml(val)}" onclick="filterByLocation('${escHtml(val).replace(/'/g, "\\'")}')">${escHtml(a.name)} <span class="loc-chip-count">${a.count}</span></button>`;
        });
      }

      bar.innerHTML = html;
    }

    function populateLocationFilter() {
      const sel = document.getElementById('locationFilter');
      if (!sel) return;
      const prev = sel.value;
      const areaSet = new Map();
      allLeads.forEach(l => {
        const loc = parseLeadLocation(l);
        if (loc.area && !areaSet.has(loc.area)) {
          areaSet.set(loc.area, loc.regionLabel);
        }
      });
      const areaOptions = Array.from(areaSet.entries())
        .sort((a, b) => a[0].localeCompare(b[0]))
        .map(([area, regLbl]) => `<option value="${escHtml('AREA:' + area)}">Area: ${escHtml(area)} (${escHtml(regLbl)})</option>`)
        .join('');

      sel.innerHTML = `
        <option value="ALL">All Locations / Areas</option>
        <option value="REGION:Bangalore">Bangalore (All Areas)</option>
        <option value="REGION:Odisha">Odisha (All Cities)</option>
        <option value="REGION:Other">General / Other</option>
        ${areaOptions ? '<optgroup label="Specific Lead Areas">' + areaOptions + '</optgroup>' : ''}
      `;
      if (Array.from(sel.options).some(o => o.value === prev)) {
        sel.value = prev;
      }
    }

    function filterByLocation(val) {
      const sel = document.getElementById('locationFilter');
      if (sel) sel.value = val;
      syncLocationChips();
      renderLeadsTable();
    }

    function syncLocationChips() {
      const active = (document.getElementById('locationFilter') || {}).value || 'ALL';
      document.querySelectorAll('#locationSummaryBar .loc-chip').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-loc-val') === active);
      });
    }

    function populateServiceFilter() {
      const sel = document.getElementById('serviceFilter');
      const prev = sel.value;
      const services = Array.from(new Set(allLeads.map(l => l.service).filter(Boolean))).sort();
      sel.innerHTML = '<option value="ALL">All Services</option>' +
        services.map(s => `<option value="${escHtml(s)}">${escHtml(s)}</option>`).join('');
      if (services.includes(prev)) sel.value = prev;
    }

    function filterByKpi(status) {
      document.getElementById('statusFilter').value = status;
      syncKpiHighlight();
      renderLeadsTable();
    }

    function syncKpiHighlight() {
      const active = document.getElementById('statusFilter').value;
      document.querySelectorAll('.kpi-card').forEach(c => {
        c.classList.toggle('active', c.getAttribute('data-kpi-status') === active);
      });
    }

    function formatDate(iso) {
      if (!iso) return '—';
      const d = new Date(iso);
      if (isNaN(d.getTime())) return iso;
      return d.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    function buildWhatsAppUrl(lead) {
      const digits = String(lead.phone || '').replace(/\D+/g, '');
      const waNum = digits.length === 10 ? ('91' + digits) : digits;
      const loc = parseLeadLocation(lead);
      const areaNote = (loc.area && loc.area !== 'Website Homepage' && loc.area !== 'Website Enquiry') ? ` in ${loc.area}` : '';
      const msg = `Hello ${lead.name || ''}, thank you for contacting Web Optimizer regarding ${lead.service || 'your project'}${areaNote} (Ref: ${lead.ref_id}). How can we help you today?`;
      return `https://wa.me/${waNum}?text=${encodeURIComponent(msg)}`;
    }

    function getFilteredLeads() {
      const q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
      const st = document.getElementById('statusFilter').value;
      const svc = document.getElementById('serviceFilter').value;
      const locFilter = (document.getElementById('locationFilter') || {}).value || 'ALL';
      return allLeads.filter(l => {
        if (st !== 'ALL' && (l.status || 'New') !== st) return false;
        if (svc !== 'ALL' && l.service !== svc) return false;
        const loc = parseLeadLocation(l);
        if (locFilter.startsWith('REGION:')) {
          const targetReg = locFilter.slice(7);
          if (loc.region !== targetReg) return false;
        } else if (locFilter.startsWith('AREA:')) {
          const targetArea = locFilter.slice(5);
          if (loc.area !== targetArea) return false;
        }
        if (q) {
          const hay = [l.ref_id, l.name, l.phone, l.email, l.service, l.requirement, l.notes, l.status, l.source_url, loc.region, loc.regionLabel, loc.area, loc.sub].join(' ').toLowerCase();
          if (!hay.includes(q)) return false;
        }
        return true;
      });
    }

    function statusCssClass(status) {
      return 'status-' + String(status || 'New').replace(/\s+/g, '-');
    }

    function renderLeadsTable() {
      const filtered = getFilteredLeads();
      const tbody = document.getElementById('leadsTableBody');
      const emptyBox = document.getElementById('emptyStateBox');
      document.getElementById('visibleCountLabel').textContent = filtered.length + ' of ' + allLeads.length + ' leads';

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        emptyBox.style.display = 'block';
        return;
      }

      emptyBox.style.display = 'none';
      const statuses = ['New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'];

      tbody.innerHTML = filtered.map(l => {
        const st = l.status || 'New';
        const loc = parseLeadLocation(l);
        const optsHtml = statuses.map(s => `<option value="${s}" ${s === st ? 'selected' : ''}>${s}</option>`).join('');
        const dealBadge = l.deal_value ? `<div style="font-weight:700; color:#6ee7b7; font-size:12.5px; margin-bottom:3px;">₹ ${escHtml(l.deal_value)}</div>` : '';
        const notesHtml = l.notes ? `<div class="notes-preview"><i class="fa-regular fa-note-sticky"></i> ${escHtml(l.notes)}</div>` : '<span style="font-size:11.5px; color:#64748b;">No notes yet</span>';
        const locIcon = loc.region === 'Other' ? 'fa-globe' : 'fa-location-dot';
        const srcLinkHtml = loc.pageHref
          ? `<a href="${escHtml(loc.pageHref)}" target="_blank" rel="noopener noreferrer" class="loc-source-link" title="Open source page: ${escHtml(loc.pageHref)}"><i class="fa-solid fa-arrow-up-right-from-square" style="font-size:9.5px;"></i> ${escHtml(loc.pagePath || '/')}</a>`
          : '';

        return `
          <tr>
            <td>
              <div class="ref-code">${escHtml(l.ref_id)}</div>
              <div class="lead-date">${escHtml(formatDate(l.created_at))}</div>
            </td>
            <td>
              <div class="client-name">${escHtml(l.name)}</div>
              <div class="client-contact">
                <a href="tel:${escHtml(String(l.phone || '').replace(/\s+/g,''))}"><i class="fa-solid fa-phone" style="color:var(--gold); font-size:11px;"></i> ${escHtml(l.phone)}</a>
                ${l.email && l.email !== 'Not provided' ? `<a href="mailto:${escHtml(l.email)}"><i class="fa-regular fa-envelope" style="color:var(--blue); font-size:11px;"></i> ${escHtml(l.email)}</a>` : ''}
              </div>
            </td>
            <td>
              <div class="loc-region-pill loc-region-${escHtml(loc.region)}">
                <i class="fa-solid ${locIcon}"></i> ${escHtml(loc.regionLabel)}
              </div>
              <div class="loc-area-name">${escHtml(loc.area)}</div>
              ${loc.sub ? `<div class="loc-area-sub">${escHtml(loc.sub)}</div>` : ''}
              ${srcLinkHtml}
            </td>
            <td>
              <div class="service-tag">${escHtml(l.service || 'General Consultation')}</div>
              <div class="req-snippet" title="${escHtml(l.requirement)}">${escHtml(l.requirement || 'Requested callback')}</div>
            </td>
            <td>
              <select class="status-select ${statusCssClass(st)}" aria-label="Change lead status" onchange="quickUpgradeStatus('${escHtml(l.ref_id)}', this)">
                ${optsHtml}
              </select>
            </td>
            <td>
              ${dealBadge}
              ${notesHtml}
            </td>
            <td>
              <div class="action-btns">
                <a href="${escHtml(buildWhatsAppUrl(l))}" target="_blank" rel="noopener noreferrer" class="icon-btn wa" title="WhatsApp Client"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="tel:${escHtml(String(l.phone || '').replace(/\s+/g,''))}" class="icon-btn" title="Call Client"><i class="fa-solid fa-phone"></i></a>
                <button type="button" class="icon-btn" title="View Details &amp; Edit Notes" onclick="openEditLeadModal('${escHtml(l.ref_id)}')"><i class="fa-solid fa-pen"></i></button>
                <button type="button" class="icon-btn del" title="Delete Lead" onclick="deleteLead('${escHtml(l.ref_id)}')"><i class="fa-solid fa-trash"></i></button>
              </div>
            </td>
          </tr>`;
      }).join('');
    }

    async function persistMutation(action, payload) {
      const cloudUrl = getCloudUrl();
      if (activeMode === 'cloud' && cloudUrl) {
        const res = await fetch(cloudUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'text/plain;charset=utf-8' },
          body: JSON.stringify(Object.assign({ action, pin: currentPin }, payload))
        });
        const data = await res.json();
        if (!data || data.status !== 'success') throw new Error((data && data.message) || 'Cloud save failed');
        return data;
      }
      if (activeMode === 'mysql' || activeMode === 'php') {
        const res = await fetch(getPhpApiUrl(), {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-Admin-Pin': currentPin },
          body: JSON.stringify(Object.assign({ action, pin: currentPin }, payload))
        });
        const data = await res.json();
        if (!res.ok || !data || data.status !== 'success') throw new Error((data && data.message) || 'Database save failed');
        return data;
      }
      return { status: 'success' };
    }

    async function quickUpgradeStatus(refId, selectEl) {
      const newStatus = selectEl.value;
      selectEl.className = 'status-select ' + statusCssClass(newStatus);
      const lead = allLeads.find(l => l.ref_id === refId);
      if (!lead) return;
      const oldStatus = lead.status;
      lead.status = newStatus;
      lead.updated_at = new Date().toISOString();
      writeLocalLeads(allLeads);
      updateKpis();

      try {
        await persistMutation('update', { ref_id: refId, status: newStatus });
        showToast('Upgraded ' + lead.name + ' to "' + newStatus + '"');
      } catch (err) {
        lead.status = oldStatus;
        writeLocalLeads(allLeads);
        refreshUI();
        showToast('Failed to save status: ' + err.message, true);
      }
    }

    function openAddLeadModal() {
      document.getElementById('addLeadForm').reset();
      document.getElementById('addLeadModal').classList.add('open');
    }

    async function submitNewLead(e) {
      e.preventDefault();
      const now = new Date();
      const refId = 'WO-' + now.toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.random().toString(36).substring(2,7).toUpperCase();
      const manualLoc = (document.getElementById('addLocation') ? document.getElementById('addLocation').value : '').trim();
      const sourceWithLoc = manualLoc ? ('Manual Entry | Area: ' + manualLoc).slice(0, 245) : 'Manual Entry';

      const lead = {
        ref_id: refId,
        created_at: now.toISOString(),
        updated_at: now.toISOString(),
        name: document.getElementById('addName').value.trim(),
        phone: document.getElementById('addPhone').value.trim(),
        email: document.getElementById('addEmail').value.trim() || 'Not provided',
        service: document.getElementById('addService').value,
        requirement: document.getElementById('addRequirement').value.trim() || 'Direct phone / WhatsApp enquiry',
        source_url: sourceWithLoc,
        status: document.getElementById('addStatus').value,
        notes: document.getElementById('addNotes').value.trim(),
        deal_value: document.getElementById('addValue').value.trim()
      };

      try {
        await persistMutation('create', activeMode === 'cloud' ? { lead } : lead);
        allLeads.unshift(lead);
        writeLocalLeads(allLeads);
        refreshUI();
        closeModal('addLeadModal');
        showToast('Lead added: ' + lead.name + ' (' + lead.ref_id + ')');
      } catch (err) {
        showToast('Could not save lead: ' + err.message, true);
      }
    }

    function openEditLeadModal(refId) {
      const lead = allLeads.find(l => l.ref_id === refId);
      if (!lead) return;
      const loc = parseLeadLocation(lead);
      document.getElementById('editRefId').value = lead.ref_id;
      document.getElementById('editStatus').value = lead.status || 'New';
      document.getElementById('editDealValue').value = lead.deal_value || '';
      document.getElementById('editService').value = lead.service || '';
      document.getElementById('editNotes').value = lead.notes || '';
      document.getElementById('editWaBtn').href = buildWhatsAppUrl(lead);
      document.getElementById('editLeadSummary').innerHTML = `
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
          <strong style="color:#fff; font-size:15px;">${escHtml(lead.name)}</strong>
          <span class="ref-code">${escHtml(lead.ref_id)}</span>
        </div>
        <div style="color:#cbd5e1; margin-bottom:6px;">
          <i class="fa-solid fa-phone" style="color:var(--gold);"></i> ${escHtml(lead.phone)} &nbsp;&bull;&nbsp;
          <i class="fa-regular fa-envelope" style="color:var(--blue);"></i> ${escHtml(lead.email || 'Not provided')}
        </div>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-bottom:8px;">
          <span class="loc-region-pill loc-region-${escHtml(loc.region)}" style="margin-bottom:0;">
            <i class="fa-solid fa-location-dot"></i> ${escHtml(loc.regionLabel)}
          </span>
          <strong style="color:#f8fafc; font-size:13px;">${escHtml(loc.area)}</strong>
          ${loc.sub ? `<span style="color:#94a3b8; font-size:12px;">(${escHtml(loc.sub)})</span>` : ''}
        </div>
        <div style="color:#94a3b8; font-size:12px; margin-bottom:6px;">
          <strong>Received:</strong> ${escHtml(formatDate(lead.created_at))} &nbsp;&bull;&nbsp;
          <strong>Source Page:</strong> ${loc.pageHref ? `<a href="${escHtml(loc.pageHref)}" target="_blank" rel="noopener noreferrer" style="color:#93c5fd;">${escHtml(loc.pageHref)}</a>` : escHtml(lead.source_url || 'Website')}
        </div>
        <div style="color:#e2e8f0; background:rgba(255,255,255,0.03); padding:8px 10px; border-radius:8px;">
          <strong style="color:var(--gold-light);">Requirement:</strong> ${escHtml(lead.requirement || 'No details provided')}
        </div>`;
      document.getElementById('editLeadModal').classList.add('open');
    }

    async function saveLeadDetails(e) {
      e.preventDefault();
      const refId = document.getElementById('editRefId').value;
      const lead = allLeads.find(l => l.ref_id === refId);
      if (!lead) return;

      const patch = {
        ref_id: refId,
        status: document.getElementById('editStatus').value,
        deal_value: document.getElementById('editDealValue').value.trim(),
        service: document.getElementById('editService').value.trim(),
        notes: document.getElementById('editNotes').value.trim()
      };

      try {
        await persistMutation('update', patch);
        Object.assign(lead, patch, { updated_at: new Date().toISOString() });
        writeLocalLeads(allLeads);
        refreshUI();
        closeModal('editLeadModal');
        showToast('Lead updated successfully!');
      } catch (err) {
        showToast('Update failed: ' + err.message, true);
      }
    }

    async function deleteLead(refId) {
      if (!confirm('Are you sure you want to permanently delete lead ' + refId + '?')) return;
      try {
        await persistMutation('delete', { ref_id: refId });
        allLeads = allLeads.filter(l => l.ref_id !== refId);
        writeLocalLeads(allLeads);
        refreshUI();
        showToast('Lead deleted.');
      } catch (err) {
        showToast('Delete failed: ' + err.message, true);
      }
    }

    function exportLeadsCsv() {
      const rows = getFilteredLeads();
      if (rows.length === 0) {
        showToast('No leads to export.', true);
        return;
      }
      const cols = ['ref_id','created_at','name','phone','email','region','area_location','service','requirement','status','deal_value','notes','source_url'];
      const csv = [cols.join(',')].concat(rows.map(r => {
        const loc = parseLeadLocation(r);
        const enriched = Object.assign({}, r, {
          region: loc.regionLabel,
          area_location: loc.area
        });
        return cols.map(c => '"' + String(enriched[c] || '').replace(/"/g, '""') + '"').join(',');
      })).join('\n');
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = 'weboptimizer-leads-' + new Date().toISOString().slice(0,10) + '.csv';
      link.click();
      showToast('Exported ' + rows.length + ' leads to CSV.');
    }

    function openSetupModal() {
      const sqlEl = document.getElementById('sqlSchemaBlock');
      if (sqlEl) sqlEl.textContent = SQL_SCHEMA_TEMPLATE;
      document.getElementById('setupServerApiUrl').value = getServerApiBase();
      document.getElementById('setupCloudUrl').value = getCloudUrl();
      document.getElementById('setupPinInput').value = currentPin || '';
      document.getElementById('setupModal').classList.add('open');
    }

    function copySqlSchema() {
      navigator.clipboard.writeText(SQL_SCHEMA_TEMPLATE).then(() => {
        showToast('MySQL schema copied to clipboard!');
      }).catch(() => {
        showToast('Please select and copy the SQL manually.', true);
      });
    }

    async function saveCloudConfig(e) {
      e.preventDefault();
      const serverUrl = document.getElementById('setupServerApiUrl').value.trim();
      const cloudUrl = document.getElementById('setupCloudUrl').value.trim();
      const pin = document.getElementById('setupPinInput').value.trim() || currentPin;
      if (serverUrl) localStorage.setItem(SERVER_API_KEY, serverUrl);
      else localStorage.removeItem(SERVER_API_KEY);
      if (cloudUrl) localStorage.setItem(CLOUD_URL_KEY, cloudUrl);
      else localStorage.removeItem(CLOUD_URL_KEY);
      currentPin = pin;
      try { sessionStorage.setItem(SESSION_PIN_KEY, pin); } catch (ex) {}
      closeModal('setupModal');
      await loadLeads(true, false);
    }

    async function clearCloudConfig() {
      localStorage.removeItem(SERVER_API_KEY);
      localStorage.removeItem(CLOUD_URL_KEY);
      closeModal('setupModal');
      await loadLeads(true, false);
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('open');
    }

    // =========================================================================
    // FORGOT PASSCODE (6-DIGIT EMAIL OTP VERIFICATION) & CHANGE PASSCODE
    // =========================================================================
    let otpCooldownTimer = null;

    function clearLockAlerts() {
      const errEl = document.getElementById('lockError');
      const okEl = document.getElementById('lockSuccess');
      if (errEl) { errEl.style.display = 'none'; errEl.textContent = ''; }
      if (okEl) { okEl.style.display = 'none'; okEl.textContent = ''; }
    }

    function showLockAlert(type, msg) {
      clearLockAlerts();
      const target = document.getElementById(type === 'success' ? 'lockSuccess' : 'lockError');
      if (target) {
        target.textContent = msg;
        target.style.display = 'block';
      }
    }

    function showForgotPinPanel() {
      clearLockAlerts();
      document.getElementById('unlockForm').style.display = 'none';
      document.getElementById('forgotPinPanel').style.display = 'block';
    }

    function showLoginPanel(successMsg) {
      clearLockAlerts();
      document.getElementById('forgotPinPanel').style.display = 'none';
      document.getElementById('unlockForm').style.display = 'block';
      if (successMsg) showLockAlert('success', successMsg);
    }

    function startOtpCooldown(seconds) {
      const btn = document.getElementById('sendOtpBtn');
      if (!btn) return;
      let left = seconds;
      clearInterval(otpCooldownTimer);
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-clock"></i> Resend OTP in ' + left + 's';
      otpCooldownTimer = setInterval(function() {
        left--;
        if (left <= 0) {
          clearInterval(otpCooldownTimer);
          btn.disabled = false;
          btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Resend 6-Digit OTP';
        } else {
          btn.innerHTML = '<i class="fa-solid fa-clock"></i> Resend OTP in ' + left + 's';
        }
      }, 1000);
    }

    async function requestResetOtp(e) {
      if (e) e.preventDefault();
      clearLockAlerts();
      const email = (document.getElementById('otpAdminEmail').value || '').trim().toLowerCase();
      const serverVal = (document.getElementById('lockServerApiInput').value || '').trim();
      if (serverVal) localStorage.setItem(SERVER_API_KEY, serverVal);

      const btn = document.getElementById('sendOtpBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Sending OTP...';

      try {
        const res = await fetch(getPhpApiUrl(), {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'request_otp', email: email })
        });
        const data = await res.json();
        if (!res.ok || !data || data.status !== 'success') {
          btn.disabled = false;
          btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send 6-Digit OTP to Email';
          showLockAlert('error', (data && data.message) || 'Could not send OTP. Please check your registered Admin email.');
          return;
        }
        showLockAlert('success', data.message || '6-digit OTP sent to your Admin email!');
        document.getElementById('otpStep2Box').style.display = 'block';
        document.getElementById('otpCodeInput').focus();
        startOtpCooldown(60);
      } catch (err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send 6-Digit OTP to Email';
        showLockAlert('error', 'Could not connect to server API (' + getPhpApiUrl() + ').');
      }
    }

    async function verifyOtpAndResetPin(e) {
      if (e) e.preventDefault();
      clearLockAlerts();
      const otp = (document.getElementById('otpCodeInput').value || '').replace(/\D+/g, '');
      const newPin = (document.getElementById('otpNewPinInput').value || '').trim();
      const confirmPin = (document.getElementById('otpConfirmPinInput').value || '').trim();

      if (otp.length !== 6) {
        showLockAlert('error', 'Please enter the exact 6-digit OTP from your email.');
        return;
      }
      if (newPin.length < 6) {
        showLockAlert('error', 'New passcode must be at least 6 characters.');
        return;
      }
      if (newPin !== confirmPin) {
        showLockAlert('error', 'New passcode and Confirm passcode do not match.');
        return;
      }

      const btn = document.getElementById('verifyOtpBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Verifying OTP...';

      try {
        const res = await fetch(getPhpApiUrl(), {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'reset_pin_with_otp', otp: otp, new_pin: newPin })
        });
        const data = await res.json();
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify OTP & Update Passcode';

        if (!res.ok || !data || data.status !== 'success') {
          showLockAlert('error', (data && data.message) || 'Invalid or expired OTP.');
          return;
        }

        document.getElementById('otpCodeInput').value = '';
        document.getElementById('otpNewPinInput').value = '';
        document.getElementById('otpConfirmPinInput').value = '';
        document.getElementById('otpStep2Box').style.display = 'none';
        document.getElementById('dashPinInput').value = '';
        showLoginPanel(data.message || 'Passcode updated! Sign in with your new passcode.');
      } catch (err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify OTP & Update Passcode';
        showLockAlert('error', 'Could not reach server to verify OTP.');
      }
    }

    function openChangePinModal() {
      document.getElementById('changePinForm').reset();
      document.getElementById('changePinModal').classList.add('open');
    }

    async function submitChangePin(e) {
      e.preventDefault();
      const newPin = (document.getElementById('newPinInput').value || '').trim();
      const confirmPin = (document.getElementById('confirmNewPinInput').value || '').trim();
      if (newPin.length < 6) {
        showToast('New passcode must be at least 6 characters.', true);
        return;
      }
      if (newPin !== confirmPin) {
        showToast('Passcodes do not match.', true);
        return;
      }
      if (activeMode !== 'mysql') {
        showToast('Passcode update requires live MySQL Server connection.', true);
        return;
      }

      const btn = document.getElementById('saveNewPinBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Saving...';
      try {
        await persistMutation('change_pin', { new_pin: newPin });
        currentPin = newPin;
        try { sessionStorage.setItem(SESSION_PIN_KEY, newPin); } catch (ex) {}
        closeModal('changePinModal');
        showToast('Admin passcode updated in MySQL database!');
      } catch (err) {
        showToast('Failed to change passcode: ' + err.message, true);
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Update Passcode';
      }
    }

    // Auto-restore active session on refresh
    document.addEventListener('DOMContentLoaded', async function() {
      const lockServerEl = document.getElementById('lockServerApiInput');
      if (lockServerEl) lockServerEl.value = getServerApiBase();
      let savedPin = '';
      try { savedPin = sessionStorage.getItem(SESSION_PIN_KEY) || ''; } catch (e) {}
      if (savedPin) {
        currentPin = savedPin;
        const ok = await loadLeads(false, true);
        if (ok) {
          document.getElementById('lockScreen').style.display = 'none';
          document.getElementById('dashboardApp').style.display = 'block';
        }
      }
    });
  </script>
</body>
</html>
