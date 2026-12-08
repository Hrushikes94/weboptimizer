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

      <form id="unlockForm" onsubmit="unlockDashboard(event)">
        <div style="margin-bottom: 14px;">
          <label for="dashPinInput" class="field-label">Admin Passcode *</label>
          <input type="password" id="dashPinInput" class="ctrl-input" placeholder="Enter dashboard passcode (Default: WO2026)" required autocomplete="current-password">
        </div>
        <div style="margin-bottom: 18px;">
          <label for="lockCloudUrlInput" class="field-label">Google Sheets Cloud Sync URL (Optional)</label>
          <input type="url" id="lockCloudUrlInput" class="ctrl-input" placeholder="https://script.google.com/macros/s/.../exec">
        </div>
        <button type="submit" id="unlockBtn" class="btn-gold" style="width:100%;">
          <i class="fa-solid fa-unlock-keyhole"></i> Open Lead Dashboard
        </button>
      </form>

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
        <button type="button" class="btn-ghost" onclick="openSetupModal()">
          <i class="fa-solid fa-cloud-arrow-up"></i> Cloud Sync Setup
        </button>
        <a href="<?php echo htmlspecialchars($home_url); ?>" class="btn-ghost">
          <i class="fa-solid fa-globe"></i> Website
        </a>
        <button type="button" class="btn-ghost btn-danger" onclick="lockDashboard()">
          <i class="fa-solid fa-lock"></i> Lock
        </button>
      </div>
    </header>

    <!-- Cloud Setup Helper Banner (Shown when running on GitHub Pages without Cloud URL connected yet) -->
    <div id="cloudSetupBanner" class="setup-banner">
      <div>
        <strong style="color:var(--gold-light);"><i class="fa-solid fa-bolt"></i> Running in Local Browser Mode:</strong>
        <span style="color:#e2e8f0;">Enquiries submitted from this browser appear here automatically. To see <strong>all customers' leads from any phone/laptop live on GitHub Pages</strong>, connect your free Google Sheets Sync (takes 2 minutes).</span>
      </div>
      <button type="button" class="btn-gold" style="padding:8px 14px; font-size:12.5px;" onclick="openSetupModal()">
        <i class="fa-brands fa-google"></i> Connect Google Sheets Live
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

    <!-- Search & Filters -->
    <section class="toolbar-card">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" class="ctrl-input" placeholder="Search by name, phone, email, Ref ID, service, or notes..." oninput="renderLeadsTable()">
      </div>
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
            <label class="field-label" for="addService">Service *</label>
            <select id="addService" class="ctrl-select">
              <option value="Website Design Service">Website Design Service</option>
              <option value="Digital Marketing Service">Digital Marketing Service</option>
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
        </div>
        <div class="form-grid-2" style="margin-bottom:12px;">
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
          <div>
            <label class="field-label" for="addValue">Est. Deal Value (₹)</label>
            <input type="text" id="addValue" class="ctrl-input" placeholder="e.g. 25000">
          </div>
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

  <!-- MODAL 3: GOOGLE SHEETS CLOUD SYNC SETUP (FOR LIVE GITHUB PAGES) -->
  <div id="setupModal" class="modal-backdrop-wo" role="dialog" aria-modal="true" aria-labelledby="setupModalTitle">
    <div class="modal-box" style="max-width:680px;">
      <div class="modal-head">
        <h3 id="setupModalTitle"><i class="fa-solid fa-cloud-arrow-up" style="color:var(--gold); margin-right:6px;"></i> Connect Live Cloud Sync (Free Google Sheets Backend)</h3>
        <button type="button" class="icon-btn" onclick="closeModal('setupModal')"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <p style="font-size:13px; color:#cbd5e1; margin-bottom:12px;">
        Because <strong>weboptimizer.in</strong> runs on fast static GitHub Pages, connecting a free Google Sheet lets <strong>every lead submitted from any visitor's phone</strong> appear live here AND sync status updates across all your devices.
      </p>
      <ol style="font-size:12.5px; color:#e2e8f0; padding-left:18px; margin-bottom:10px; line-height:1.7;">
        <li>Open <a href="https://sheets.new" target="_blank" rel="noopener noreferrer" style="color:var(--gold-light);">sheets.new</a> while signed into <code>weboptimizer.in@gmail.com</code> and name it <strong>Web Optimizer Leads</strong>.</li>
        <li>Click <strong>Extensions &rarr; Apps Script</strong>, delete existing code, paste the script below, and click <strong>Deploy &rarr; New deployment &rarr; Web app</strong> (Execute as: <em>Me</em>, Who has access: <em>Anyone</em>).</li>
        <li>Copy the generated <strong>Web App URL</strong> (`https://script.google.com/macros/s/.../exec`), paste it below, and also share it so we can wire it into your live site forms.</li>
      </ol>

      <div style="display:flex; justify-content:space-between; align-items:center;">
        <span class="field-label" style="margin:0;">Google Apps Script Code (Code.gs)</span>
        <button type="button" class="btn-ghost" style="padding:5px 10px; font-size:11.5px;" onclick="copyAppsScriptCode()">
          <i class="fa-regular fa-copy"></i> Copy Code
        </button>
      </div>
      <pre id="appsScriptCodeBlock" class="code-pre"></pre>

      <form onsubmit="saveCloudConfig(event)">
        <div style="margin-bottom:12px;">
          <label class="field-label" for="setupCloudUrl">Google Apps Script Web App URL</label>
          <input type="url" id="setupCloudUrl" class="ctrl-input" placeholder="https://script.google.com/macros/s/.../exec">
        </div>
        <div style="margin-bottom:14px;">
          <label class="field-label" for="setupPinInput">Dashboard Admin Passcode (Must match ADMIN_PIN in script)</label>
          <input type="text" id="setupPinInput" class="ctrl-input" placeholder="WO2026">
        </div>
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
          <button type="button" class="btn-ghost btn-danger" onclick="clearCloudConfig()">Disconnect Cloud</button>
          <div style="display:flex; gap:10px;">
            <button type="button" class="btn-ghost" onclick="closeModal('setupModal')">Close</button>
            <button type="submit" class="btn-gold"><i class="fa-solid fa-plug"></i> Save &amp; Sync Now</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- TOAST -->
  <div id="woToast" class="wo-toast"><i class="fa-solid fa-circle-check" style="color:var(--green);"></i><span id="woToastMsg"></span></div>

  <script>
    // =========================================================================
    // WEB OPTIMIZER LEAD CRM ENGINE (CLOUD SHEETS + PHP API + LOCAL FALLBACK)
    // =========================================================================
    const BASE_URL = <?php echo json_encode($home_url); ?>;
    const DEFAULT_CLOUD_API_URL = ''; // Paste your deployed Google Apps Script Web App URL here once ready
    const LOCAL_LEADS_KEY = 'wo_leads_local_v1';
    const CLOUD_URL_KEY = 'wo_leads_cloud_url';
    const SESSION_PIN_KEY = 'wo_dash_pin_session';

    const APPS_SCRIPT_TEMPLATE = `// Web Optimizer Live Leads CRM Backend (Google Apps Script)
const ADMIN_PIN = 'WO2026'; // Change this to your preferred private passcode
const SHEET_NAME = 'Leads';
const HEADERS = ['ref_id','created_at','updated_at','name','phone','email','service','requirement','source_url','status','notes','deal_value'];

function getLeadsSheet() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sh = ss.getSheetByName(SHEET_NAME);
  if (!sh) sh = ss.insertSheet(SHEET_NAME);
  if (sh.getLastRow() === 0) {
    sh.appendRow(HEADERS);
    sh.setFrozenRows(1);
  }
  return sh;
}

function jsonOut(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}

function doGet(e) {
  const pin = (e && e.parameter && e.parameter.pin) || '';
  if (pin !== ADMIN_PIN) return jsonOut({ status: 'error', message: 'Unauthorized passcode' });
  const sh = getLeadsSheet();
  const rows = sh.getDataRange().getValues();
  const leads = [];
  for (let i = rows.length - 1; i >= 1; i--) {
    const obj = {};
    HEADERS.forEach((h, idx) => obj[h] = String(rows[i][idx] || ''));
    if (obj.ref_id) leads.push(obj);
  }
  return jsonOut({ status: 'success', mode: 'cloud', leads: leads });
}

function doPost(e) {
  const payload = JSON.parse((e && e.postData && e.postData.contents) || '{}');
  const action = payload.action || 'capture';
  const sh = getLeadsSheet();

  // Public capture from weboptimizer.in enquiry forms
  if (action === 'capture') {
    const l = payload.lead || {};
    if (!l.name || !l.phone) return jsonOut({ status: 'error', message: 'Missing fields' });
    const now = new Date().toISOString();
    const row = [
      l.ref_id || ('WO-' + Utilities.formatDate(new Date(), 'GMT+5:30', 'yyyyMMdd') + '-' + Math.random().toString(36).slice(2,7).toUpperCase()),
      l.created_at || now, now, l.name, l.phone, l.email || 'Not provided',
      l.service || 'General Consultation', l.requirement || '', l.source_url || 'Website',
      l.status || 'New', l.notes || '', l.deal_value || ''
    ];
    sh.appendRow(row);
    return jsonOut({ status: 'success', ref_id: row[0] });
  }

  // Authenticated Admin Actions (create, update, delete)
  if (payload.pin !== ADMIN_PIN) return jsonOut({ status: 'error', message: 'Unauthorized passcode' });

  if (action === 'create') {
    const l = payload.lead || {};
    const now = new Date().toISOString();
    const refId = l.ref_id || ('WO-' + Utilities.formatDate(new Date(), 'GMT+5:30', 'yyyyMMdd') + '-' + Math.random().toString(36).slice(2,7).toUpperCase());
    sh.appendRow([refId, now, now, l.name || '', l.phone || '', l.email || 'Not provided', l.service || '', l.requirement || '', l.source_url || 'Manual Entry', l.status || 'New', l.notes || '', l.deal_value || '']);
    return jsonOut({ status: 'success', ref_id: refId });
  }

  const rows = sh.getDataRange().getValues();
  for (let i = 1; i < rows.length; i++) {
    if (String(rows[i][0]) === String(payload.ref_id)) {
      if (action === 'delete') {
        sh.deleteRow(i + 1);
        return jsonOut({ status: 'success' });
      }
      if (action === 'update') {
        const now = new Date().toISOString();
        sh.getRange(i + 1, 3).setValue(now);
        if (payload.service !== undefined) sh.getRange(i + 1, 7).setValue(payload.service);
        if (payload.status !== undefined) sh.getRange(i + 1, 10).setValue(payload.status);
        if (payload.notes !== undefined) sh.getRange(i + 1, 11).setValue(payload.notes);
        if (payload.deal_value !== undefined) sh.getRange(i + 1, 12).setValue(payload.deal_value);
        return jsonOut({ status: 'success' });
      }
    }
  }
  return jsonOut({ status: 'error', message: 'Lead not found' });
}`;

    let currentPin = '';
    let activeMode = 'local'; // 'cloud' | 'php' | 'local'
    let allLeads = [];

    function escHtml(str) {
      return String(str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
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
      if (mode === 'cloud') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<i class="fa-solid fa-cloud"></i> Cloud Live (Google Sheets)';
        banner.style.display = 'none';
      } else if (mode === 'php') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<i class="fa-solid fa-server"></i> PHP Server Live';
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
      const cloudVal = (document.getElementById('lockCloudUrlInput').value || '').trim();
      const errEl = document.getElementById('lockError');
      errEl.style.display = 'none';

      if (!pinVal) {
        errEl.textContent = 'Please enter your dashboard passcode.';
        errEl.style.display = 'block';
        return;
      }

      if (cloudVal) {
        localStorage.setItem(CLOUD_URL_KEY, cloudVal);
      }

      currentPin = pinVal;
      const unlockBtn = document.getElementById('unlockBtn');
      unlockBtn.disabled = true;
      unlockBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Verifying...';

      const ok = await loadLeads(false, true);
      unlockBtn.disabled = false;
      unlockBtn.innerHTML = '<i class="fa-solid fa-unlock-keyhole"></i> Open Lead Dashboard';

      if (!ok) {
        errEl.textContent = 'Invalid passcode. Default passcode is WO2026 (or your custom ADMIN_PIN in Google Apps Script).';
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
      const cloudUrl = getCloudUrl();

      // Priority 1: Cloud Google Sheets Apps Script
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
          if (notify) showToast('Could not reach Google Sheets URL; showing local cache.', true);
        }
      }

      // Priority 2: PHP Backend (api-leads.php on XAMPP / PHP Hosting)
      try {
        const res = await fetch(BASE_URL + 'api-leads.php?action=list&pin=' + encodeURIComponent(currentPin));
        if (res.status === 401) {
          return false;
        }
        const ct = (res.headers.get('content-type') || '').toLowerCase();
        if (res.ok && ct.includes('application/json')) {
          const data = await res.json();
          if (data && data.status === 'success' && Array.isArray(data.leads)) {
            allLeads = data.leads;
            writeLocalLeads(allLeads);
            setSyncBadge('php');
            refreshUI();
            if (notify) showToast('Loaded ' + allLeads.length + ' leads from PHP server.');
            return true;
          }
        }
      } catch (err) {
        // Static GitHub Pages host — fall back to Local Browser Mode
      }

      // Priority 3: Local Browser Mode (Verify passcode against default WO2026)
      if (isAuthCheck && currentPin !== 'WO2026') {
        return false;
      }

      allLeads = readLocalLeads();
      setSyncBadge('local');
      refreshUI();
      if (notify) showToast('Refreshed ' + allLeads.length + ' locally saved leads.');
      return true;
    }

    function refreshUI() {
      updateKpis();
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
      const msg = `Hello ${lead.name || ''}, thank you for contacting Web Optimizer regarding ${lead.service || 'your project'} (Ref: ${lead.ref_id}). How can we help you today?`;
      return `https://wa.me/${waNum}?text=${encodeURIComponent(msg)}`;
    }

    function getFilteredLeads() {
      const q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
      const st = document.getElementById('statusFilter').value;
      const svc = document.getElementById('serviceFilter').value;
      return allLeads.filter(l => {
        if (st !== 'ALL' && (l.status || 'New') !== st) return false;
        if (svc !== 'ALL' && l.service !== svc) return false;
        if (q) {
          const hay = [l.ref_id, l.name, l.phone, l.email, l.service, l.requirement, l.notes, l.status].join(' ').toLowerCase();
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
        const optsHtml = statuses.map(s => `<option value="${s}" ${s === st ? 'selected' : ''}>${s}</option>`).join('');
        const dealBadge = l.deal_value ? `<div style="font-weight:700; color:#6ee7b7; font-size:12.5px; margin-bottom:3px;">₹ ${escHtml(l.deal_value)}</div>` : '';
        const notesHtml = l.notes ? `<div class="notes-preview"><i class="fa-regular fa-note-sticky"></i> ${escHtml(l.notes)}</div>` : '<span style="font-size:11.5px; color:#64748b;">No notes yet</span>';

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
      if (activeMode === 'php') {
        const res = await fetch(BASE_URL + 'api-leads.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-Admin-Pin': currentPin },
          body: JSON.stringify(Object.assign({ action, pin: currentPin }, payload))
        });
        const data = await res.json();
        if (!res.ok || !data || data.status !== 'success') throw new Error((data && data.message) || 'Server save failed');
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
      const lead = {
        ref_id: refId,
        created_at: now.toISOString(),
        updated_at: now.toISOString(),
        name: document.getElementById('addName').value.trim(),
        phone: document.getElementById('addPhone').value.trim(),
        email: document.getElementById('addEmail').value.trim() || 'Not provided',
        service: document.getElementById('addService').value,
        requirement: document.getElementById('addRequirement').value.trim() || 'Direct phone / WhatsApp enquiry',
        source_url: 'Manual Entry',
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
        <div style="color:#94a3b8; font-size:12px; margin-bottom:6px;">
          <strong>Received:</strong> ${escHtml(formatDate(lead.created_at))} &nbsp;&bull;&nbsp;
          <strong>Source:</strong> ${escHtml(lead.source_url || 'Website')}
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
      const cols = ['ref_id','created_at','name','phone','email','service','requirement','status','deal_value','notes','source_url'];
      const csv = [cols.join(',')].concat(rows.map(r =>
        cols.map(c => '"' + String(r[c] || '').replace(/"/g, '""') + '"').join(',')
      )).join('\n');
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = 'weboptimizer-leads-' + new Date().toISOString().slice(0,10) + '.csv';
      link.click();
      showToast('Exported ' + rows.length + ' leads to CSV.');
    }

    function openSetupModal() {
      document.getElementById('appsScriptCodeBlock').textContent = APPS_SCRIPT_TEMPLATE;
      document.getElementById('setupCloudUrl').value = getCloudUrl();
      document.getElementById('setupPinInput').value = currentPin || 'WO2026';
      document.getElementById('setupModal').classList.add('open');
    }

    function copyAppsScriptCode() {
      navigator.clipboard.writeText(APPS_SCRIPT_TEMPLATE).then(() => {
        showToast('Google Apps Script copied to clipboard!');
      }).catch(() => {
        showToast('Please select and copy the code manually.', true);
      });
    }

    async function saveCloudConfig(e) {
      e.preventDefault();
      const url = document.getElementById('setupCloudUrl').value.trim();
      const pin = document.getElementById('setupPinInput').value.trim() || 'WO2026';
      if (url) localStorage.setItem(CLOUD_URL_KEY, url);
      else localStorage.removeItem(CLOUD_URL_KEY);
      currentPin = pin;
      try { sessionStorage.setItem(SESSION_PIN_KEY, pin); } catch (ex) {}
      closeModal('setupModal');
      await loadLeads(true, false);
    }

    async function clearCloudConfig() {
      localStorage.removeItem(CLOUD_URL_KEY);
      closeModal('setupModal');
      await loadLeads(true, false);
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('open');
    }

    // Auto-restore active session on refresh
    document.addEventListener('DOMContentLoaded', async function() {
      document.getElementById('lockCloudUrlInput').value = getCloudUrl();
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
