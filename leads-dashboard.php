<?php
/**
 * Web Optimizer - Executive Lead Intelligence & CRM Dashboard
 * Unlisted Admin Utility: Accessible directly at /leads-dashboard (noindex, nofollow)
 * Features:
 *   - Collapsible Left Dashboard Sidebar Navigation (Overview, Leads Pipeline, Analytics Report, Geographic Insights)
 *   - Interactive Chart.js Graphs (Lead Trend, Status Doughnut, Service Demand, Regional Split)
 *   - Visual Pipeline Conversion Funnel & Executive Report Infographics + Printable PDF Report
 *   - Live MySQL / PHP Server / Google Sheets Cloud Sync + Local Fallback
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
  <title>Executive Lead CRM &amp; Analytics Report | Web Optimizer</title>
  <link rel="icon" href="<?php echo htmlspecialchars($home_url); ?>assets/images/weboptimizer-icon.webp" sizes="32x32">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <style>
    :root {
      --bg-canvas: #04070e;
      --bg-sidebar: #080d1a;
      --bg-surface: #0f1629;
      --bg-surface-2: #121c33;
      --bg-elevated: #161f38;
      --bg-glass: rgba(15, 22, 41, 0.86);
      --border-subtle: rgba(148, 163, 184, 0.14);
      --border-strong: rgba(148, 163, 184, 0.24);
      --border-gold: rgba(212, 175, 55, 0.34);
      --gold: #d4af37;
      --gold-light: #f7d774;
      --gold-dim: rgba(212, 175, 55, 0.14);
      --text-white: #ffffff;
      --text-soft: #f1f5f9;
      --text-muted: #94a3b8;
      --text-dim: #64748b;
      --blue: #38bdf8;
      --amber: #f59e0b;
      --purple: #a78bfa;
      --indigo: #818cf8;
      --green: #10b981;
      --emerald-light: #34d399;
      --red: #f43f5e;
      --sidebar-w: 268px;
      --radius-lg: 18px;
      --radius-md: 14px;
      --radius-sm: 10px;
      --shadow-card: 0 12px 32px rgba(0, 0, 0, 0.34);
      --shadow-gold: 0 10px 30px rgba(212, 175, 55, 0.14);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      height: 100%;
    }

    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background:
        radial-gradient(ellipse 75% 50% at 85% 0%, rgba(212, 175, 55, 0.08), transparent 60%),
        radial-gradient(ellipse 60% 45% at 10% 100%, rgba(56, 189, 248, 0.06), transparent 60%),
        var(--bg-canvas);
      color: var(--text-white);
      min-height: 100vh;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 7px; height: 7px; }
    ::-webkit-scrollbar-track { background: #060a14; }
    ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.25); border-radius: 99px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(212, 175, 55, 0.45); }

    /* =========================================================================
       LOCK SCREEN
       ========================================================================= */
    .lock-screen {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow: hidden;
    }

    .lock-screen::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(212, 175, 55, 0.11) 1px, transparent 1px);
      background-size: 28px 28px;
      opacity: 0.35;
      pointer-events: none;
    }

    .lock-card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 440px;
      background: linear-gradient(165deg, rgba(16, 25, 48, 0.96), rgba(7, 11, 22, 0.98));
      border: 1px solid var(--border-gold);
      border-radius: 22px;
      padding: 36px 30px;
      box-shadow: 0 28px 70px rgba(0, 0, 0, 0.65), 0 0 40px rgba(212, 175, 55, 0.08);
    }

    .lock-brand-row {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 20px;
    }

    .lock-badge {
      width: 54px;
      height: 54px;
      border-radius: 16px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.05));
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: var(--gold-light);
      flex-shrink: 0;
      overflow: hidden;
    }

    .lock-badge img {
      width: 34px;
      height: 34px;
      object-fit: contain;
    }

    .lock-title {
      font-family: 'Cinzel', serif;
      font-size: 1.25rem;
      font-weight: 800;
      color: #fff;
      letter-spacing: 0.4px;
      line-height: 1.2;
    }

    .lock-kicker {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 1.3px;
      color: var(--gold);
      font-weight: 600;
      margin-top: 2px;
    }

    .lock-sub {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 22px;
      line-height: 1.55;
    }

    .field-label {
      display: block;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--gold-light);
      margin-bottom: 6px;
    }

    .input-wrap {
      position: relative;
    }

    .input-toggle-eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      padding: 4px 6px;
      font-size: 13px;
    }
    .input-toggle-eye:hover { color: var(--gold-light); }

    .ctrl-input, .ctrl-select, .ctrl-textarea {
      width: 100%;
      background: rgba(4, 7, 15, 0.85);
      border: 1px solid var(--border-subtle);
      color: var(--text-white);
      border-radius: 11px;
      padding: 10.5px 13px;
      font-size: 13.5px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .ctrl-input:focus, .ctrl-select:focus, .ctrl-textarea:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.14);
      background: rgba(6, 11, 22, 0.98);
    }

    .ctrl-select option {
      background: #0d1527;
      color: #f8fafc;
    }

    /* Buttons */
    .btn-gold {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: linear-gradient(135deg, #f3d778 0%, #d4af37 55%, #b68d1e 100%);
      color: #050811;
      border: none;
      border-radius: 11px;
      padding: 10px 18px;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
      text-decoration: none;
      transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
      white-space: nowrap;
    }

    .btn-gold:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 24px rgba(212, 175, 55, 0.34);
      filter: brightness(1.04);
    }

    .btn-gold:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

    .btn-ghost {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-white);
      border: 1px solid var(--border-subtle);
      border-radius: 10px;
      padding: 8.5px 13px;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .btn-ghost:hover {
      border-color: var(--border-gold);
      background: rgba(212, 175, 55, 0.1);
      color: var(--gold-light);
    }

    .btn-danger {
      border-color: rgba(244, 63, 94, 0.32);
      color: #fda4af;
    }

    .btn-danger:hover {
      background: rgba(244, 63, 94, 0.14);
      border-color: var(--red);
      color: #fecdd3;
    }

    /* =========================================================================
       DASHBOARD APP SHELL (LEFT SIDEBAR + MAIN EXECUTIVE WORKSPACE)
       ========================================================================= */
    .crm-shell {
      display: none;
      min-height: 100vh;
    }

    .crm-shell.active {
      display: flex;
    }

    /* Left Sidebar */
    .crm-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: var(--sidebar-w);
      background: linear-gradient(180deg, #080e1d 0%, #050914 100%);
      border-right: 1px solid var(--border-subtle);
      display: flex;
      flex-direction: column;
      z-index: 1200;
      transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
      overflow-y: auto;
    }

    .sidebar-brand {
      padding: 20px 18px 16px;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .sidebar-brand-left {
      display: flex;
      align-items: center;
      gap: 11px;
      min-width: 0;
    }

    .sidebar-logo {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.22), rgba(15, 22, 41, 0.9));
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 4px 14px rgba(212, 175, 55, 0.16);
    }

    .sidebar-logo img {
      width: 24px;
      height: 24px;
      object-fit: contain;
    }

    .sidebar-brand-title {
      font-family: 'Cinzel', serif;
      font-size: 14px;
      font-weight: 800;
      color: #fff;
      letter-spacing: 0.7px;
      line-height: 1.15;
    }

    .sidebar-brand-sub {
      font-family: 'JetBrains Mono', monospace;
      font-size: 9.5px;
      color: var(--gold);
      text-transform: uppercase;
      letter-spacing: 1.1px;
      margin-top: 2px;
    }

    .sidebar-close-mobile {
      display: none;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid var(--border-subtle);
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-muted);
      cursor: pointer;
      align-items: center;
      justify-content: center;
    }

    /* Live Sync Card inside Sidebar */
    .sidebar-sync-card {
      margin: 14px 14px 8px;
      padding: 11px 13px;
      border-radius: 13px;
      background: rgba(15, 23, 42, 0.75);
      border: 1px solid var(--border-subtle);
    }

    .sync-pill {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 11.5px;
      font-weight: 700;
      color: var(--text-soft);
    }

    .sync-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--gold);
      box-shadow: 0 0 10px var(--gold);
      animation: pulseDot 2s infinite;
    }

    .sync-pill.live { color: #6ee7b7; }
    .sync-pill.live .sync-dot { background: #10b981; box-shadow: 0 0 10px #10b981; }
    .sync-pill.warn { color: #fde68a; }
    .sync-pill.warn .sync-dot { background: #f59e0b; box-shadow: 0 0 10px #f59e0b; }

    @keyframes pulseDot {
      0%, 100% { opacity: 0.55; transform: scale(0.92); }
      50% { opacity: 1; transform: scale(1.18); }
    }

    .sync-meta {
      margin-top: 5px;
      font-size: 10.5px;
      color: var(--text-dim);
      font-family: 'JetBrains Mono', monospace;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* Sidebar Navigation Groups */
    .sidebar-section {
      padding: 10px 12px 4px;
    }

    .sidebar-label {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      color: var(--text-dim);
      padding: 4px 10px 7px;
    }

    .nav-item-btn {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 11px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--text-soft);
      font-size: 13px;
      font-weight: 600;
      font-family: inherit;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.18s ease;
      margin-bottom: 3px;
      text-align: left;
    }

    .nav-item-left {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .nav-item-left i {
      width: 18px;
      text-align: center;
      font-size: 13.5px;
      color: var(--text-muted);
      transition: color 0.18s ease;
    }

    .nav-item-btn:hover {
      background: rgba(255, 255, 255, 0.04);
      color: #fff;
    }

    .nav-item-btn:hover .nav-item-left i {
      color: var(--gold-light);
    }

    .nav-item-btn.active {
      background: linear-gradient(90deg, rgba(212, 175, 55, 0.16), rgba(212, 175, 55, 0.04));
      border-color: rgba(212, 175, 55, 0.32);
      color: var(--gold-light);
      box-shadow: inset 3px 0 0 var(--gold);
    }

    .nav-item-btn.active .nav-item-left i {
      color: var(--gold-light);
    }

    .nav-count-badge {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.12);
      color: var(--text-soft);
    }

    .nav-item-btn.active .nav-count-badge {
      background: rgba(212, 175, 55, 0.22);
      color: var(--gold-light);
    }

    .stage-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .sidebar-footer {
      margin-top: auto;
      padding: 12px;
      border-top: 1px solid var(--border-subtle);
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(2, 6, 15, 0.72);
      backdrop-filter: blur(4px);
      z-index: 1150;
    }

    .sidebar-backdrop.open { display: block; }

    /* Main Workspace Area */
    .crm-main {
      margin-left: var(--sidebar-w);
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }

    /* Sticky Executive Topbar */
    .crm-topbar {
      position: sticky;
      top: 0;
      z-index: 900;
      background: rgba(6, 10, 21, 0.86);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border-subtle);
      padding: 14px 26px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 14px;
      min-width: 0;
    }

    .mobile-menu-btn {
      display: none;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      border: 1px solid var(--border-gold);
      background: rgba(212, 175, 55, 0.1);
      color: var(--gold-light);
      font-size: 16px;
      cursor: pointer;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .topbar-title-group h1 {
      font-family: 'Cinzel', serif;
      font-size: 1.18rem;
      font-weight: 800;
      color: #fff;
      line-height: 1.2;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .topbar-title-group p {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .report-live-chip {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 3px 9px;
      border-radius: 999px;
      background: rgba(212, 175, 55, 0.14);
      border: 1px solid var(--border-gold);
      color: var(--gold-light);
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 9px;
      flex-wrap: wrap;
    }

    .date-range-wrap {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: rgba(15, 22, 41, 0.9);
      border: 1px solid var(--border-subtle);
      border-radius: 10px;
      padding: 0 10px;
    }

    .date-range-wrap i {
      color: var(--gold);
      font-size: 12px;
    }

    .date-range-select {
      background: transparent;
      border: none;
      color: #fff;
      font-size: 12.5px;
      font-weight: 600;
      font-family: inherit;
      padding: 8px 4px 8px 0;
      outline: none;
      cursor: pointer;
    }

    .date-range-select option {
      background: #0d1527;
      color: #fff;
    }

    /* Main Content Container */
    .crm-content {
      padding: 22px 26px 46px;
      max-width: 1540px;
      width: 100%;
      margin: 0 auto;
    }

    /* Setup Banner */
    .setup-banner {
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.12), rgba(15, 22, 41, 0.95));
      border: 1px dashed var(--border-gold);
      border-radius: var(--radius-md);
      padding: 14px 18px;
      margin-bottom: 20px;
      display: none;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      font-size: 13px;
    }

    /* =========================================================================
       EXECUTIVE REPORT BANNER & KPI CARDS (UPGRADED INFORMATION ARCHITECTURE)
       ========================================================================= */
    .report-header-strip {
      position: relative;
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.4fr);
      align-items: center;
      gap: 20px;
      background-color: var(--bg-sidebar);
      background-image:
        radial-gradient(rgba(212, 175, 55, 0.14) 1px, transparent 1px),
        linear-gradient(135deg, rgba(22, 31, 56, 0.82), rgba(8, 13, 26, 0.96));
      background-size: 24px 24px, 100% 100%;
      border: 1px solid var(--border-gold);
      border-radius: var(--radius-lg);
      padding: 20px 24px;
      margin-bottom: 20px;
      box-shadow: var(--shadow-gold);
      overflow: hidden;
    }

    .report-header-strip::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--gold-light), var(--gold), var(--blue));
    }

    .report-header-left {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }

    .report-emblem {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.24), rgba(56, 189, 248, 0.12));
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold-light);
      font-size: 19px;
      flex-shrink: 0;
    }

    .report-header-title {
      font-family: 'Cinzel', Georgia, serif;
      font-size: 1.05rem;
      font-weight: 800;
      color: #fff;
      line-height: 1.25;
      letter-spacing: 0.3px;
    }

    .report-header-meta {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 4px;
    }

    .report-health-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 9px;
      padding: 4px 10px;
      border-radius: 999px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 700;
      background: rgba(16, 185, 129, 0.14);
      border: 1px solid rgba(16, 185, 129, 0.36);
      color: #6ee7b7;
    }

    .report-health-pill.alert {
      background: rgba(245, 158, 11, 0.15);
      border-color: rgba(245, 158, 11, 0.42);
      color: #fcd34d;
    }

    .report-quick-stats {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 10px;
    }

    .report-mini-stat {
      background: rgba(4, 7, 14, 0.78);
      border: 1px solid rgba(148, 163, 184, 0.16);
      border-radius: 13px;
      padding: 12px 13px;
      text-align: left;
      transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .report-mini-stat:hover {
      border-color: var(--border-gold);
      transform: translateY(-2px);
    }

    .report-mini-label {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.75px;
      color: var(--text-muted);
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      margin-bottom: 5px;
    }

    .report-mini-val {
      font-family: 'JetBrains Mono', monospace;
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--gold-light);
      line-height: 1.15;
    }

    /* NEW: PRIORITY ACTION RADAR & INTELLIGENCE LAYER */
    .radar-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 22px;
    }

    .radar-card {
      background: linear-gradient(165deg, rgba(15, 22, 41, 0.94), rgba(8, 13, 26, 0.98));
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 18px 18px 16px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .radar-card.radar-urgent {
      border-color: rgba(56, 189, 248, 0.34);
    }

    .radar-card.radar-deals {
      border-color: rgba(212, 175, 55, 0.36);
    }

    .radar-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 13px;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    }

    .radar-title {
      font-size: 13.5px;
      font-weight: 800;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .radar-badge {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      background: rgba(212, 175, 55, 0.14);
      border: 1px solid var(--border-gold);
      color: var(--gold-light);
    }

    .radar-list {
      display: flex;
      flex-direction: column;
      gap: 9px;
      flex: 1;
    }

    .radar-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 9px 11px;
      border-radius: 11px;
      background: rgba(4, 7, 14, 0.72);
      border: 1px solid rgba(148, 163, 184, 0.12);
      transition: border-color 0.18s ease, transform 0.18s ease;
    }

    .radar-item:hover {
      border-color: var(--border-gold);
      transform: translateX(2px);
    }

    .radar-item-left {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .lead-avatar {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.24), rgba(22, 31, 56, 0.95));
      border: 1px solid rgba(212, 175, 55, 0.38);
      color: var(--gold-light);
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .radar-item-name {
      font-size: 12.5px;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .radar-item-meta {
      font-size: 11px;
      color: var(--text-muted);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .radar-insight-row {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 9px 11px;
      border-radius: 11px;
      background: rgba(4, 7, 14, 0.65);
      border: 1px solid rgba(148, 163, 184, 0.1);
      font-size: 12px;
      color: var(--text-soft);
      line-height: 1.45;
    }

    .radar-insight-row i {
      margin-top: 2px;
      flex-shrink: 0;
      font-size: 13px;
    }

    .age-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.12);
      color: var(--text-muted);
      margin-top: 4px;
    }

    .age-pill.fresh {
      background: rgba(16, 185, 129, 0.14);
      color: #6ee7b7;
    }

    .age-pill.stale {
      background: rgba(245, 158, 11, 0.16);
      color: #fcd34d;
    }

    /* VISUAL KANBAN PIPELINE BOARD */
    .kanban-board {
      display: none;
      grid-template-columns: repeat(6, minmax(230px, 1fr));
      gap: 12px;
      padding: 16px;
      overflow-x: auto;
      background: rgba(4, 7, 14, 0.52);
    }

    .kanban-board.active {
      display: grid;
    }

    .kanban-col {
      background: rgba(15, 22, 41, 0.72);
      border: 1px solid var(--border-subtle);
      border-radius: 14px;
      display: flex;
      flex-direction: column;
      max-height: 620px;
    }

    .kanban-col-head {
      padding: 11px 12px;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      border-top: 3px solid var(--col-accent, var(--gold));
      border-radius: 14px 14px 0 0;
    }

    .kanban-col-title {
      font-size: 12px;
      font-weight: 800;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .kanban-col-meta {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10.5px;
      color: var(--gold-light);
      font-weight: 700;
    }

    .kanban-col-body {
      padding: 10px;
      display: flex;
      flex-direction: column;
      gap: 9px;
      overflow-y: auto;
      flex: 1;
    }

    .kanban-card {
      background: rgba(4, 7, 14, 0.88);
      border: 1px solid rgba(148, 163, 184, 0.14);
      border-radius: 11px;
      padding: 11px;
      transition: border-color 0.18s ease, transform 0.18s ease;
    }

    .kanban-card:hover {
      border-color: var(--border-gold);
      transform: translateY(-2px);
    }

    .kanban-card-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 6px;
      margin-bottom: 6px;
    }

    .kanban-card-name {
      font-size: 13px;
      font-weight: 700;
      color: #fff;
      cursor: pointer;
    }

    .kanban-card-name:hover {
      color: var(--gold-light);
    }

    .kanban-card-svc {
      font-size: 11px;
      color: #bae6fd;
      background: rgba(56, 189, 248, 0.11);
      border: 1px solid rgba(56, 189, 248, 0.22);
      border-radius: 7px;
      padding: 3px 7px;
      margin-bottom: 7px;
      display: inline-block;
      max-width: 100%;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .kanban-card-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      margin-top: 8px;
      padding-top: 8px;
      border-top: 1px solid rgba(148, 163, 184, 0.1);
    }

    /* Executive KPI Grid */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(6, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }

    .kpi-card {
      position: relative;
      background: linear-gradient(160deg, rgba(16, 25, 48, 0.92), rgba(10, 16, 31, 0.96));
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 16px 16px 14px;
      cursor: pointer;
      transition: transform 0.18s ease, border-color 0.2s ease, box-shadow 0.2s ease;
      overflow: hidden;
    }

    .kpi-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--kpi-accent, var(--gold));
      opacity: 0.75;
    }

    .kpi-card:hover, .kpi-card.active {
      border-color: var(--border-gold);
      transform: translateY(-2px);
      box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
    }

    .kpi-card.active {
      background: linear-gradient(160deg, rgba(212, 175, 55, 0.12), rgba(10, 16, 31, 0.98));
    }

    .kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      margin-bottom: 10px;
    }

    .kpi-title {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.65px;
      color: var(--text-muted);
    }

    .kpi-icon-box {
      width: 30px;
      height: 30px;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
    }

    .kpi-val {
      font-size: 1.75rem;
      font-weight: 800;
      color: #fff;
      line-height: 1.05;
      font-variant-numeric: tabular-nums;
      letter-spacing: -0.5px;
    }

    .kpi-sub {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 7px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
    }

    .kpi-bar {
      height: 4px;
      border-radius: 99px;
      background: rgba(148, 163, 184, 0.12);
      margin-top: 10px;
      overflow: hidden;
    }

    .kpi-bar-fill {
      height: 100%;
      border-radius: 99px;
      background: var(--kpi-accent, var(--gold));
      transition: width 0.45s ease;
    }

    /* =========================================================================
       CHARTS & INFOGRAPHIC REPORT GRIDS
       ========================================================================= */
    .report-grid-primary {
      display: grid;
      grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
      gap: 18px;
      margin-bottom: 18px;
    }

    .report-grid-secondary {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin-bottom: 22px;
    }

    .report-card {
      background: linear-gradient(165deg, rgba(14, 22, 42, 0.94), rgba(9, 14, 28, 0.98));
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 20px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
    }

    .report-card-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 16px;
    }

    .report-card-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .report-card-title i {
      color: var(--gold);
      font-size: 14px;
    }

    .report-card-sub {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .seg-toggle {
      display: inline-flex;
      background: rgba(4, 7, 15, 0.75);
      border: 1px solid var(--border-subtle);
      border-radius: 9px;
      padding: 3px;
      gap: 2px;
    }

    .seg-btn {
      border: none;
      background: transparent;
      color: var(--text-muted);
      font-size: 11px;
      font-weight: 700;
      padding: 5px 9px;
      border-radius: 7px;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .seg-btn.active {
      background: rgba(212, 175, 55, 0.2);
      color: var(--gold-light);
    }

    .chart-canvas-wrap {
      position: relative;
      flex: 1;
      min-height: 255px;
      width: 100%;
    }

    .chart-canvas-wrap.doughnut-wrap {
      min-height: 210px;
      max-height: 230px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .doughnut-center {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      pointer-events: none;
    }

    .doughnut-center-val {
      font-size: 1.6rem;
      font-weight: 800;
      color: #fff;
      line-height: 1;
    }

    .doughnut-center-lbl {
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--text-muted);
      margin-top: 4px;
    }

    /* Pipeline Conversion Funnel Infographic */
    .funnel-stack {
      display: flex;
      flex-direction: column;
      gap: 11px;
      flex: 1;
      justify-content: center;
    }

    .funnel-row {
      background: rgba(4, 7, 15, 0.55);
      border: 1px solid rgba(148, 163, 184, 0.1);
      border-radius: 12px;
      padding: 10px 13px;
      cursor: pointer;
      transition: border-color 0.2s ease, transform 0.15s ease;
    }

    .funnel-row:hover {
      border-color: var(--border-gold);
      transform: translateX(2px);
    }

    .funnel-row-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 7px;
      font-size: 12.5px;
    }

    .funnel-stage-name {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-weight: 700;
      color: #f8fafc;
    }

    .funnel-stage-metrics {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
    }

    .funnel-count {
      font-weight: 800;
      color: #fff;
    }

    .funnel-pct {
      color: var(--text-muted);
      font-size: 11px;
    }

    .funnel-track {
      height: 9px;
      border-radius: 999px;
      background: rgba(148, 163, 184, 0.1);
      overflow: hidden;
    }

    .funnel-fill {
      height: 100%;
      border-radius: 999px;
      transition: width 0.55s cubic-bezier(0.16, 1, 0.3, 1);
      min-width: 4px;
    }

    .funnel-footer {
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12px;
      color: var(--text-muted);
    }

    /* Service & Geo Infographic Ranked Bars */
    .rank-list {
      display: flex;
      flex-direction: column;
      gap: 11px;
      flex: 1;
    }

    .rank-item {
      cursor: pointer;
      padding: 6px 8px;
      border-radius: 10px;
      transition: background 0.15s ease;
    }

    .rank-item:hover {
      background: rgba(255, 255, 255, 0.03);
    }

    .rank-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      font-size: 12.5px;
      margin-bottom: 5px;
    }

    .rank-name {
      color: #e2e8f0;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 72%;
    }

    .rank-val {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      font-weight: 700;
      color: var(--gold-light);
      flex-shrink: 0;
    }

    .rank-bar {
      height: 7px;
      border-radius: 99px;
      background: rgba(148, 163, 184, 0.11);
      overflow: hidden;
    }

    .rank-bar-fill {
      height: 100%;
      border-radius: 99px;
      background: linear-gradient(90deg, #d4af37, #f5d87e);
      transition: width 0.5s ease;
    }

    /* Status Legend Grid */
    .custom-legend {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 7px 10px;
      margin-top: 14px;
    }

    .legend-pill {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      padding: 5px 9px;
      border-radius: 8px;
      background: rgba(4, 7, 15, 0.55);
      border: 1px solid rgba(148, 163, 184, 0.1);
      font-size: 11.5px;
      cursor: pointer;
    }

    .legend-pill:hover { border-color: var(--border-gold); }

    .legend-left {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--text-soft);
      font-weight: 600;
    }

    .legend-val {
      font-family: 'JetBrains Mono', monospace;
      font-weight: 700;
      color: #fff;
      font-size: 11px;
    }

    /* Regional Infographic Split Cards */
    .geo-split-bar {
      display: flex;
      height: 12px;
      border-radius: 999px;
      overflow: hidden;
      background: rgba(148, 163, 184, 0.12);
      margin-bottom: 14px;
      gap: 2px;
    }

    .geo-split-seg {
      height: 100%;
      transition: width 0.5s ease;
    }

    .geo-cards-3 {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 8px;
      margin-bottom: 14px;
    }

    .geo-mini-card {
      background: rgba(4, 7, 15, 0.6);
      border: 1px solid rgba(148, 163, 184, 0.12);
      border-radius: 11px;
      padding: 10px;
      text-align: center;
      cursor: pointer;
      transition: border-color 0.2s ease, transform 0.15s ease;
    }

    .geo-mini-card:hover {
      border-color: var(--border-gold);
      transform: translateY(-1px);
    }

    .geo-mini-val {
      font-size: 1.25rem;
      font-weight: 800;
      line-height: 1.1;
    }

    .geo-mini-lbl {
      font-size: 10.5px;
      color: var(--text-muted);
      margin-top: 3px;
      font-weight: 600;
    }

    /* =========================================================================
       LOCATION CHIPS, FILTERS & LEADS DATA TABLE
       ========================================================================= */
    .loc-summary-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 7px;
      background: rgba(13, 21, 39, 0.8);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 11px 14px;
      margin-bottom: 14px;
    }

    .loc-summary-label {
      font-size: 11px;
      font-weight: 700;
      color: var(--gold-light);
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-right: 4px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .loc-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(4, 7, 15, 0.78);
      border: 1px solid var(--border-subtle);
      color: #cbd5e1;
      border-radius: 999px;
      padding: 5px 11px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.18s ease;
    }

    .loc-chip:hover, .loc-chip.active {
      border-color: var(--gold);
      color: var(--gold-light);
      background: rgba(212, 175, 55, 0.14);
    }

    .loc-chip.blr { border-color: rgba(16, 185, 129, 0.35); color: #6ee7b7; }
    .loc-chip.blr.active { background: rgba(16, 185, 129, 0.2); border-color: #10b981; color: #fff; }
    .loc-chip.odisha { border-color: rgba(56, 189, 248, 0.35); color: #7dd3fc; }
    .loc-chip.odisha.active { background: rgba(56, 189, 248, 0.2); border-color: #38bdf8; color: #fff; }

    .loc-chip-count {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      font-size: 10.5px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 999px;
      font-family: 'JetBrains Mono', monospace;
    }

    .toolbar-card {
      background: rgba(13, 21, 39, 0.9);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 13px 16px;
      margin-bottom: 16px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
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
      min-width: 165px;
    }

    /* Table Card */
    .table-card {
      background: linear-gradient(180deg, rgba(14, 22, 42, 0.95), rgba(9, 14, 28, 0.98));
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      overflow: hidden;
      box-shadow: var(--shadow-card);
    }

    .table-card-header {
      padding: 15px 18px;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .table-card-title {
      font-size: 14px;
      font-weight: 800;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .table-responsive {
      width: 100%;
      overflow-x: auto;
    }

    table.leads-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 1020px;
    }

    table.leads-table thead th {
      text-align: left;
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 0.75px;
      color: var(--gold-light);
      background: rgba(5, 9, 20, 0.85);
      padding: 13px 15px;
      border-bottom: 1px solid var(--border-subtle);
      white-space: nowrap;
      font-weight: 700;
    }

    table.leads-table tbody td {
      padding: 13px 15px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.08);
      vertical-align: top;
      font-size: 13px;
    }

    table.leads-table tbody tr {
      transition: background 0.15s ease;
    }

    table.leads-table tbody tr:hover {
      background: rgba(212, 175, 55, 0.045);
    }

    .ref-code {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--gold-light);
      background: rgba(212, 175, 55, 0.1);
      border: 1px solid rgba(212, 175, 55, 0.25);
      padding: 2px 7px;
      border-radius: 6px;
      display: inline-block;
      margin-bottom: 5px;
    }

    .lead-date {
      font-size: 11px;
      color: var(--text-muted);
    }

    .client-name {
      font-weight: 700;
      color: #fff;
      font-size: 13.5px;
      margin-bottom: 3px;
    }

    .client-contact {
      display: flex;
      flex-direction: column;
      gap: 3px;
      font-size: 12px;
      color: #cbd5e1;
    }

    .client-contact a {
      color: #cbd5e1;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .client-contact a:hover { color: var(--gold-light); }

    .loc-region-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 10.5px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      margin-bottom: 4px;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    .loc-region-Bangalore {
      background: rgba(16, 185, 129, 0.14);
      border: 1px solid rgba(16, 185, 129, 0.35);
      color: #6ee7b7;
    }

    .loc-region-Odisha {
      background: rgba(56, 189, 248, 0.14);
      border: 1px solid rgba(56, 189, 248, 0.35);
      color: #7dd3fc;
    }

    .loc-region-Other {
      background: rgba(148, 163, 184, 0.14);
      border: 1px solid rgba(148, 163, 184, 0.3);
      color: #cbd5e1;
    }

    .loc-area-name {
      font-weight: 700;
      color: #f8fafc;
      font-size: 12.5px;
      line-height: 1.3;
    }

    .loc-area-sub {
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .loc-source-link {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 10.5px;
      color: #93c5fd;
      text-decoration: none;
      margin-top: 4px;
      max-width: 195px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .loc-source-link:hover { text-decoration: underline; color: var(--gold-light); }

    .service-tag {
      display: inline-block;
      background: rgba(56, 189, 248, 0.12);
      border: 1px solid rgba(56, 189, 248, 0.25);
      color: #bae6fd;
      font-size: 11.5px;
      font-weight: 600;
      padding: 3px 9px;
      border-radius: 999px;
      margin-bottom: 6px;
    }

    .req-snippet {
      font-size: 12px;
      color: var(--text-muted);
      max-width: 245px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .status-select {
      font-size: 12px;
      font-weight: 700;
      border-radius: 999px;
      padding: 6px 12px;
      border: 1px solid transparent;
      cursor: pointer;
      outline: none;
      font-family: inherit;
    }

    .status-New { background: rgba(56, 189, 248, 0.16); color: #7dd3fc; border-color: rgba(56, 189, 248, 0.4); }
    .status-Contacted { background: rgba(245, 158, 11, 0.16); color: #fcd34d; border-color: rgba(245, 158, 11, 0.4); }
    .status-Proposal-Sent { background: rgba(167, 139, 250, 0.16); color: #ddd6fe; border-color: rgba(167, 139, 250, 0.4); }
    .status-Negotiation { background: rgba(129, 140, 248, 0.16); color: #c7d2fe; border-color: rgba(129, 140, 248, 0.4); }
    .status-Won { background: rgba(16, 185, 129, 0.18); color: #6ee7b7; border-color: rgba(16, 185, 129, 0.45); }
    .status-Lost { background: rgba(244, 63, 94, 0.16); color: #fda4af; border-color: rgba(244, 63, 94, 0.4); }

    .notes-preview {
      font-size: 12px;
      color: #e2e8f0;
      max-width: 195px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .action-btns {
      display: flex;
      gap: 6px;
      flex-wrap: nowrap;
    }

    .icon-btn {
      width: 32px;
      height: 32px;
      border-radius: 9px;
      border: 1px solid var(--border-subtle);
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-white);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.18s ease;
    }

    .icon-btn:hover { border-color: var(--gold); color: var(--gold-light); background: rgba(212, 175, 55, 0.12); }
    .icon-btn.wa { border-color: rgba(37, 211, 102, 0.35); color: #25d366; }
    .icon-btn.wa:hover { background: rgba(37, 211, 102, 0.16); border-color: #25d366; }
    .icon-btn.del { border-color: rgba(244, 63, 94, 0.3); color: #fda4af; }
    .icon-btn.del:hover { background: rgba(244, 63, 94, 0.16); border-color: var(--red); }

    .empty-state {
      text-align: center;
      padding: 52px 20px;
      color: var(--text-muted);
    }

    .empty-state i {
      font-size: 40px;
      color: rgba(212, 175, 55, 0.45);
      margin-bottom: 12px;
    }

    /* Monthly Executive Summary Table (Reports View) */
    .report-table-wrap {
      overflow-x: auto;
    }

    table.report-summary-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px;
    }

    table.report-summary-table th {
      text-align: left;
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: var(--gold-light);
      padding: 10px 12px;
      border-bottom: 1px solid var(--border-subtle);
      background: rgba(4, 7, 15, 0.6);
    }

    table.report-summary-table td {
      padding: 10px 12px;
      font-size: 12.5px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.08);
      color: var(--text-soft);
      font-variant-numeric: tabular-nums;
    }

    /* View Visibility Control */
    .view-section { display: block; }
    .view-section.hidden-view { display: none !important; }

    /* =========================================================================
       MODALS & TOAST
       ========================================================================= */
    .modal-backdrop-wo {
      position: fixed;
      inset: 0;
      background: rgba(2, 5, 14, 0.78);
      backdrop-filter: blur(6px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 18px;
      z-index: 9999;
    }

    .modal-backdrop-wo.open { display: flex; }

    .modal-box {
      width: 100%;
      max-width: 580px;
      max-height: 92vh;
      overflow-y: auto;
      background: linear-gradient(180deg, #0f172a, #080d1a);
      border: 1px solid var(--border-gold);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 28px 70px rgba(0, 0, 0, 0.7);
    }

    .modal-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--border-subtle);
    }

    .modal-head h3 {
      font-family: 'Cinzel', serif;
      font-size: 1.08rem;
      color: var(--gold-light);
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
    }

    .code-pre {
      background: #03060d;
      border: 1px solid var(--border-subtle);
      border-radius: 10px;
      padding: 12px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: #a5f3fc;
      overflow-x: auto;
      max-height: 220px;
      white-space: pre;
      margin-top: 8px;
    }

    .wo-toast {
      position: fixed;
      right: 22px;
      bottom: 22px;
      background: #0f172a;
      border: 1px solid var(--gold);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
      display: none;
      align-items: center;
      gap: 9px;
      z-index: 10050;
    }

    .wo-toast.show { display: flex; }

    /* =========================================================================
       RESPONSIVE BREAKPOINTS
       ========================================================================= */
    @media (max-width: 1320px) {
      .kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
      .report-grid-secondary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .report-header-strip { grid-template-columns: 1fr; }
      .radar-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 1040px) {
      .crm-sidebar {
        transform: translateX(-100%);
      }
      .crm-sidebar.mobile-open {
        transform: translateX(0);
      }
      .sidebar-close-mobile {
        display: inline-flex;
      }
      .crm-main {
        margin-left: 0;
      }
      .mobile-menu-btn {
        display: inline-flex;
      }
      .report-grid-primary {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .crm-topbar { padding: 12px 16px; }
      .crm-content { padding: 16px 14px 36px; }
      .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .report-grid-secondary { grid-template-columns: 1fr; }
      .form-grid-2 { grid-template-columns: 1fr; }
      .report-quick-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* =========================================================================
       EXECUTIVE PRINT / PDF REPORT MODE
       ========================================================================= */
    @media print {
      body {
        background: #ffffff !important;
        color: #0f172a !important;
      }
      .crm-sidebar, .sidebar-backdrop, .crm-topbar, .toolbar-card, .setup-banner, .action-btns, .loc-summary-bar, .modal-backdrop-wo, .wo-toast, .seg-toggle {
        display: none !important;
      }
      .crm-main { margin-left: 0 !important; }
      .crm-content { padding: 0 !important; max-width: 100% !important; }
      .view-section.hidden-view { display: block !important; }
      .report-header-strip, .kpi-card, .report-card, .table-card, .funnel-row, .geo-mini-card, .legend-pill {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        break-inside: avoid;
      }
      .kpi-val, .report-header-title, .report-card-title, .client-name, .funnel-stage-name, .funnel-count, .rank-name, .table-card-title {
        color: #0f172a !important;
      }
      .report-mini-val, .rank-val, .ref-code {
        color: #92400e !important;
      }
      table.leads-table { min-width: 0 !important; }
      table.leads-table thead th { background: #f1f5f9 !important; color: #0f172a !important; }
      table.leads-table tbody td { color: #1e293b !important; border-bottom-color: #e2e8f0 !important; }
    }
  </style>
</head>
<body>

  <!-- PASSCODE LOCK SCREEN -->
  <div id="lockScreen" class="lock-screen">
    <div class="lock-card">
      <div class="lock-brand-row">
        <div class="lock-badge">
          <img src="<?php echo htmlspecialchars($home_url); ?>assets/images/weboptimizer-icon.webp" alt="Web Optimizer" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-shield-halved\'></i>';">
        </div>
        <div>
          <h2 class="lock-title">Web Optimizer CRM</h2>
          <div class="lock-kicker">Executive Lead Intelligence</div>
        </div>
      </div>
      <p class="lock-sub">Sign in to access real-time lead analytics, visual pipeline reports, geographic insights, and client follow-up management.</p>

      <div id="lockError" style="display:none; background:rgba(244,63,94,0.14); border:1px solid #f43f5e; color:#fda4af; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:14px;"></div>
      <div id="lockSuccess" style="display:none; background:rgba(16,185,129,0.14); border:1px solid #10b981; color:#6ee7b7; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:14px;"></div>

      <!-- LOGIN PANEL -->
      <form id="unlockForm" onsubmit="unlockDashboard(event)">
        <div style="margin-bottom: 14px;">
          <label for="dashPinInput" class="field-label">Admin Password *</label>
          <div class="input-wrap">
            <input type="password" id="dashPinInput" class="ctrl-input" style="padding-right:38px;" placeholder="Enter your admin password" required autocomplete="current-password">
            <button type="button" class="input-toggle-eye" aria-label="Show password" onclick="togglePassVis('dashPinInput', this)"><i class="fa-regular fa-eye"></i></button>
          </div>
        </div>
        <div style="margin-bottom: 18px;">
          <label for="lockServerApiInput" class="field-label">PHP + MySQL Server URL</label>
          <input type="url" id="lockServerApiInput" class="ctrl-input" placeholder="https://api.weboptimizer.in">
        </div>
        <button type="submit" id="unlockBtn" class="btn-gold" style="width:100%; padding:12px 18px;">
          <i class="fa-solid fa-unlock-keyhole"></i> Sign In to Executive CRM
        </button>
        <div style="text-align:center; margin-top:14px;">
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

      <div style="margin-top: 20px; padding-top:14px; border-top:1px solid var(--border-subtle); display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--text-muted);">
        <a href="<?php echo htmlspecialchars($home_url); ?>" style="color:var(--gold-light); text-decoration:none;"><i class="fa-solid fa-arrow-left"></i> Back to Website</a>
        <span>Private &bull; Encrypted</span>
      </div>
    </div>
  </div>

  <!-- MAIN EXECUTIVE DASHBOARD SHELL -->
  <div id="dashboardApp" class="crm-shell">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

    <!-- LEFT DASHBOARD SIDEBAR -->
    <aside id="crmSidebar" class="crm-sidebar" aria-label="CRM Dashboard Navigation">
      <div class="sidebar-brand">
        <div class="sidebar-brand-left">
          <div class="sidebar-logo">
            <img src="<?php echo htmlspecialchars($home_url); ?>assets/images/weboptimizer-icon.webp" alt="Web Optimizer" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-chart-line\' style=\'color:#f5d87e;\'></i>';">
          </div>
          <div>
            <div class="sidebar-brand-title">WEB OPTIMIZER</div>
            <div class="sidebar-brand-sub">Executive CRM &amp; BI</div>
          </div>
        </div>
        <button type="button" class="sidebar-close-mobile" onclick="toggleSidebar(false)" aria-label="Close sidebar">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Live DB Connection Status Card -->
      <div class="sidebar-sync-card">
        <div id="syncModeBadge" class="sync-pill"><span class="sync-dot"></span><span>Connecting...</span></div>
        <div class="sync-meta">
          <span id="lastSyncedTime">Waiting sync</span>
          <button type="button" onclick="loadLeads(true)" style="background:none; border:none; color:var(--gold-light); cursor:pointer; font-size:11px;" title="Sync now">
            <i class="fa-solid fa-rotate"></i>
          </button>
        </div>
      </div>

      <!-- Primary Workspace Views -->
      <div class="sidebar-section">
        <div class="sidebar-label">Executive Workspace</div>
        <button type="button" class="nav-item-btn active" data-view-nav="overview" onclick="switchView('overview')">
          <span class="nav-item-left"><i class="fa-solid fa-gauge-high"></i><span>Executive Overview</span></span>
          <span class="nav-count-badge" id="navTotalBadge">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-view-nav="leads" onclick="switchView('leads')">
          <span class="nav-item-left"><i class="fa-solid fa-table-list"></i><span>Leads Pipeline</span></span>
          <span class="nav-count-badge" id="navActiveBadge">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-view-nav="reports" onclick="switchView('reports')">
          <span class="nav-item-left"><i class="fa-solid fa-chart-pie"></i><span>Analytics &amp; Reports</span></span>
          <span class="nav-count-badge" id="navConvBadge">0%</span>
        </button>
        <button type="button" class="nav-item-btn" data-view-nav="geo" onclick="switchView('geo')">
          <span class="nav-item-left"><i class="fa-solid fa-map-location-dot"></i><span>Geo Intelligence</span></span>
          <span class="nav-count-badge" id="navGeoBadge">2</span>
        </button>
      </div>

      <!-- Pipeline Stage Quick Filters -->
      <div class="sidebar-section">
        <div class="sidebar-label">Pipeline Stages</div>
        <button type="button" class="nav-item-btn" data-stage-nav="ALL" onclick="jumpToStage('ALL')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--gold);"></span><span>All Enquiries</span></span>
          <span class="nav-count-badge" id="sbCountAll">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="New" onclick="jumpToStage('New')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--blue);"></span><span>New Leads</span></span>
          <span class="nav-count-badge" id="sbCountNew">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="Contacted" onclick="jumpToStage('Contacted')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--amber);"></span><span>Contacted</span></span>
          <span class="nav-count-badge" id="sbCountContacted">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="Proposal Sent" onclick="jumpToStage('Proposal Sent')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--purple);"></span><span>Proposal Sent</span></span>
          <span class="nav-count-badge" id="sbCountProposal">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="Negotiation" onclick="jumpToStage('Negotiation')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--indigo);"></span><span>Negotiation</span></span>
          <span class="nav-count-badge" id="sbCountNegotiation">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="Won" onclick="jumpToStage('Won')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--green);"></span><span>Won Deals</span></span>
          <span class="nav-count-badge" id="sbCountWon">0</span>
        </button>
        <button type="button" class="nav-item-btn" data-stage-nav="Lost" onclick="jumpToStage('Lost')">
          <span class="nav-item-left"><span class="stage-dot" style="background:var(--red);"></span><span>Lost / Archived</span></span>
          <span class="nav-count-badge" id="sbCountLost">0</span>
        </button>
      </div>

      <!-- Reports & System Controls -->
      <div class="sidebar-section">
        <div class="sidebar-label">Actions &amp; Settings</div>
        <button type="button" class="nav-item-btn" onclick="printExecutiveReport()">
          <span class="nav-item-left"><i class="fa-solid fa-print"></i><span>Print / PDF Report</span></span>
        </button>
        <button type="button" class="nav-item-btn" onclick="exportLeadsCsv()">
          <span class="nav-item-left"><i class="fa-solid fa-file-csv"></i><span>Export CSV Data</span></span>
        </button>
        <button type="button" class="nav-item-btn" onclick="openSetupModal()">
          <span class="nav-item-left"><i class="fa-solid fa-database"></i><span>Server DB Setup</span></span>
        </button>
        <button type="button" class="nav-item-btn" onclick="openChangePinModal()">
          <span class="nav-item-left"><i class="fa-solid fa-key"></i><span>Change Password</span></span>
        </button>
        <a href="<?php echo htmlspecialchars($home_url); ?>" class="nav-item-btn">
          <span class="nav-item-left"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>Visit Live Website</span></span>
        </a>
      </div>

      <div class="sidebar-footer">
        <button type="button" class="btn-gold" style="width:100%;" onclick="openAddLeadModal()">
          <i class="fa-solid fa-plus"></i> Add New Lead
        </button>
        <button type="button" class="btn-ghost btn-danger" style="width:100%;" onclick="lockDashboard()">
          <i class="fa-solid fa-right-from-bracket"></i> Lock &amp; Log Out
        </button>
      </div>
    </aside>

    <!-- RIGHT WORKSPACE AREA -->
    <div class="crm-main">
      <!-- Top Command Header -->
      <header class="crm-topbar">
        <div class="topbar-left">
          <button type="button" class="mobile-menu-btn" onclick="toggleSidebar(true)" aria-label="Open navigation menu">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="topbar-title-group">
            <h1>
              <span id="viewHeadingText">Executive Overview &amp; Report</span>
              <span class="report-live-chip" id="reportPeriodChip">ALL TIME</span>
            </h1>
            <p id="viewSubtitleText">Real-time lead conversion analytics, sales pipeline funnel, and geographic intelligence.</p>
          </div>
        </div>
        <div class="topbar-right">
          <div class="date-range-wrap" title="Filter report period">
            <i class="fa-regular fa-calendar"></i>
            <select id="dateRangeFilter" class="date-range-select" onchange="refreshUI()">
              <option value="ALL">All Time Report</option>
              <option value="TODAY">Today</option>
              <option value="7D">Last 7 Days</option>
              <option value="30D">Last 30 Days</option>
              <option value="MONTH">This Month</option>
              <option value="90D">Last 90 Days</option>
            </select>
          </div>
          <button type="button" class="btn-ghost" onclick="loadLeads(true)" title="Sync live leads">
            <i class="fa-solid fa-rotate"></i> Sync
          </button>
          <button type="button" class="btn-ghost" onclick="printExecutiveReport()" title="Print or Save PDF Report">
            <i class="fa-solid fa-file-pdf"></i> PDF Report
          </button>
          <button type="button" class="btn-gold" onclick="openAddLeadModal()">
            <i class="fa-solid fa-plus"></i> Add Lead
          </button>
        </div>
      </header>

      <main class="crm-content">
        <!-- Server Database Setup Helper Banner -->
        <div id="cloudSetupBanner" class="setup-banner">
          <div>
            <strong style="color:var(--gold-light);"><i class="fa-solid fa-database"></i> Running in Local Browser Mode:</strong>
            <span style="color:#e2e8f0;">Connect your <strong>PHP + MySQL Server URL</strong> (or Google Sheets Sync) so all incoming website enquiries appear live in this report.</span>
          </div>
          <button type="button" class="btn-gold" style="padding:8px 14px; font-size:12.5px;" onclick="openSetupModal()">
            <i class="fa-solid fa-plug"></i> Connect Database
          </button>
        </div>

        <!-- EXECUTIVE REPORT SUMMARY STRIP (COMMAND HERO) -->
        <section id="secReportBanner" class="view-section report-header-strip" aria-label="Executive Report Summary">
          <div class="report-header-left">
            <div class="report-emblem"><i class="fa-solid fa-crown"></i></div>
            <div>
              <div class="report-header-title">Executive Lead &amp; Revenue Command</div>
              <div class="report-header-meta" id="reportGeneratedMeta">Generated dynamically from live CRM records &bull; Bhubaneswar HQ &amp; Bangalore Office</div>
              <div class="report-health-pill" id="reportHealthPill">
                <i class="fa-solid fa-circle-check"></i>
                <span id="reportHealthText">Pipeline Ready</span>
              </div>
            </div>
          </div>
          <div class="report-quick-stats">
            <div class="report-mini-stat">
              <div class="report-mini-label"><span>Won Revenue</span><i class="fa-solid fa-trophy" style="color:var(--emerald-light);"></i></div>
              <div class="report-mini-val" id="repWonRevenue" style="color:var(--emerald-light);">₹0</div>
            </div>
            <div class="report-mini-stat">
              <div class="report-mini-label"><span>Active Pipeline</span><i class="fa-solid fa-coins" style="color:var(--gold-light);"></i></div>
              <div class="report-mini-val" id="repPipelineValue">₹0</div>
            </div>
            <div class="report-mini-stat">
              <div class="report-mini-label"><span>Win Rate</span><i class="fa-solid fa-bullseye" style="color:var(--blue);"></i></div>
              <div class="report-mini-val" id="repWinRate" style="color:var(--blue);">0%</div>
            </div>
            <div class="report-mini-stat">
              <div class="report-mini-label"><span>Avg Deal Size</span><i class="fa-solid fa-chart-line" style="color:var(--purple);"></i></div>
              <div class="report-mini-val" id="repAvgDeal" style="color:#fff;">₹0</div>
            </div>
          </div>
        </section>

        <!-- EXECUTIVE KPI CARDS -->
        <section id="secKpis" class="view-section kpi-grid" aria-label="Lead Pipeline Summary">
          <div class="kpi-card active" style="--kpi-accent: var(--gold);" data-kpi-status="ALL" onclick="filterByKpi('ALL')">
            <div class="kpi-top">
              <span class="kpi-title">Total Leads</span>
              <span class="kpi-icon-box" style="color:var(--gold);"><i class="fa-solid fa-users"></i></span>
            </div>
            <div class="kpi-val" id="kpiTotal">0</div>
            <div class="kpi-sub"><span id="kpiTotalSub">0 today</span><span id="kpiTotalPct">100%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarTotal" style="width:100%;"></div></div>
          </div>

          <div class="kpi-card" style="--kpi-accent: var(--blue);" data-kpi-status="New" onclick="filterByKpi('New')">
            <div class="kpi-top">
              <span class="kpi-title">01 &bull; New Leads</span>
              <span class="kpi-icon-box" style="color:var(--blue);"><i class="fa-solid fa-bolt"></i></span>
            </div>
            <div class="kpi-val" id="kpiNew" style="color:var(--blue);">0</div>
            <div class="kpi-sub"><span>Action required</span><span id="kpiNewPct">0%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarNew" style="width:0%;"></div></div>
          </div>

          <div class="kpi-card" style="--kpi-accent: var(--amber);" data-kpi-status="Contacted" onclick="filterByKpi('Contacted')">
            <div class="kpi-top">
              <span class="kpi-title">02 &bull; Contacted</span>
              <span class="kpi-icon-box" style="color:var(--amber);"><i class="fa-solid fa-phone-volume"></i></span>
            </div>
            <div class="kpi-val" id="kpiContacted" style="color:var(--amber);">0</div>
            <div class="kpi-sub"><span>In discovery</span><span id="kpiContactedPct">0%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarContacted" style="width:0%;"></div></div>
          </div>

          <div class="kpi-card" style="--kpi-accent: var(--purple);" data-kpi-status="Proposal Sent" onclick="filterByKpi('Proposal Sent')">
            <div class="kpi-top">
              <span class="kpi-title">03 &bull; Proposals</span>
              <span class="kpi-icon-box" style="color:var(--purple);"><i class="fa-solid fa-file-invoice-dollar"></i></span>
            </div>
            <div class="kpi-val" id="kpiProposal" style="color:var(--purple);">0</div>
            <div class="kpi-sub"><span>Quotes shared</span><span id="kpiProposalPct">0%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarProposal" style="width:0%;"></div></div>
          </div>

          <div class="kpi-card" style="--kpi-accent: var(--indigo);" data-kpi-status="Negotiation" onclick="filterByKpi('Negotiation')">
            <div class="kpi-top">
              <span class="kpi-title">04 &bull; Negotiation</span>
              <span class="kpi-icon-box" style="color:var(--indigo);"><i class="fa-solid fa-handshake"></i></span>
            </div>
            <div class="kpi-val" id="kpiNegotiation" style="color:var(--indigo);">0</div>
            <div class="kpi-sub"><span>Closing stage</span><span id="kpiNegotiationPct">0%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarNegotiation" style="width:0%;"></div></div>
          </div>

          <div class="kpi-card" style="--kpi-accent: var(--green);" data-kpi-status="Won" onclick="filterByKpi('Won')">
            <div class="kpi-top">
              <span class="kpi-title">05 &bull; Won Deals</span>
              <span class="kpi-icon-box" style="color:var(--green);"><i class="fa-solid fa-trophy"></i></span>
            </div>
            <div class="kpi-val" id="kpiWon" style="color:var(--green);">0</div>
            <div class="kpi-sub"><span id="kpiWonSub">0% conv</span><span id="kpiWonPct">0%</span></div>
            <div class="kpi-bar"><div class="kpi-bar-fill" id="kpiBarWon" style="width:0%;"></div></div>
          </div>
        </section>

        <!-- PRIORITY ACTION RADAR (HIGH-SIGNAL DECISION LAYER) -->
        <section id="secActionRadar" class="view-section radar-grid" aria-label="Priority Follow-Up Radar and Insights">
          <!-- Card 1: Uncontacted New Leads Queue -->
          <div class="radar-card radar-urgent">
            <div class="radar-head">
              <div class="radar-title"><i class="fa-solid fa-bolt" style="color:var(--blue);"></i> Needs First Response</div>
              <span class="radar-badge" id="radarNewBadge" style="color:var(--blue); border-color:rgba(56,189,248,0.4); background:rgba(56,189,248,0.12);">0 waiting</span>
            </div>
            <div id="radarNewQueue" class="radar-list"></div>
          </div>

          <!-- Card 2: Closing Deals Focus -->
          <div class="radar-card radar-deals">
            <div class="radar-head">
              <div class="radar-title"><i class="fa-solid fa-fire" style="color:var(--gold-light);"></i> Hot Deals to Close</div>
              <span class="radar-badge" id="radarDealsBadge">₹0</span>
            </div>
            <div id="radarClosingQueue" class="radar-list"></div>
          </div>

          <!-- Card 3: Executive Intelligence Pulse -->
          <div class="radar-card">
            <div class="radar-head">
              <div class="radar-title"><i class="fa-solid fa-sparkles" style="color:var(--emerald-light);"></i> Executive Insights Pulse</div>
              <span class="radar-badge" style="color:#6ee7b7; border-color:rgba(16,185,129,0.35); background:rgba(16,185,129,0.12);">LIVE BI</span>
            </div>
            <div id="radarInsightsList" class="radar-list"></div>
          </div>
        </section>

        <!-- PRIMARY ANALYTICS ROW: LEAD ACQUISITION TREND + PIPELINE FUNNEL INFOGRAPHIC -->
        <section id="secChartsPrimary" class="view-section report-grid-primary" aria-label="Trend Chart and Conversion Funnel">
          <!-- Lead Acquisition & Won Trend Chart -->
          <div class="report-card">
            <div class="report-card-head">
              <div>
                <div class="report-card-title"><i class="fa-solid fa-chart-area"></i> Lead Volume &amp; Conversion Trend</div>
                <div class="report-card-sub">Incoming enquiries vs. closed-won deals over time</div>
              </div>
              <div class="seg-toggle" role="group" aria-label="Chart granularity">
                <button type="button" class="seg-btn active" data-trend-mode="daily" onclick="setTrendMode('daily')">Daily</button>
                <button type="button" class="seg-btn" data-trend-mode="weekly" onclick="setTrendMode('weekly')">Weekly</button>
                <button type="button" class="seg-btn" data-trend-mode="monthly" onclick="setTrendMode('monthly')">Monthly</button>
              </div>
            </div>
            <div class="chart-canvas-wrap">
              <canvas id="leadsTrendChart"></canvas>
            </div>
          </div>

          <!-- Sales Pipeline Conversion Funnel Infographic -->
          <div class="report-card">
            <div class="report-card-head">
              <div>
                <div class="report-card-title"><i class="fa-solid fa-filter-circle-dollar"></i> Sales Pipeline Funnel Infographic</div>
                <div class="report-card-sub">Stage progression, volume share &amp; estimated deal value</div>
              </div>
              <span class="report-live-chip" id="funnelHealthChip">ACTIVE</span>
            </div>
            <div id="pipelineFunnelBox" class="funnel-stack"></div>
            <div class="funnel-footer">
              <span id="funnelLostNote"><i class="fa-solid fa-circle-xmark" style="color:var(--red);"></i> Lost / Closed: <strong>0</strong></span>
              <span id="funnelActiveNote">Active Pipeline: <strong style="color:var(--gold-light);">0</strong></span>
            </div>
          </div>
        </section>

        <!-- SECONDARY INFOGRAPHICS ROW: STATUS DONUT + SERVICE DEMAND + REGIONAL GEOGRAPHY -->
        <section id="secChartsSecondary" class="view-section report-grid-secondary" aria-label="Status, Service, and Regional Infographics">
          <!-- Status Mix Donut Chart -->
          <div class="report-card">
            <div class="report-card-head">
              <div>
                <div class="report-card-title"><i class="fa-solid fa-chart-pie"></i> Pipeline Status Breakdown</div>
                <div class="report-card-sub">Distribution across all CRM stages</div>
              </div>
            </div>
            <div class="chart-canvas-wrap doughnut-wrap">
              <canvas id="statusDonutChart"></canvas>
              <div class="doughnut-center">
                <div class="doughnut-center-val" id="donutCenterTotal">0</div>
                <div class="doughnut-center-lbl">Total Leads</div>
              </div>
            </div>
            <div id="statusLegendGrid" class="custom-legend"></div>
          </div>

          <!-- Top Services Infographic -->
          <div class="report-card">
            <div class="report-card-head">
              <div>
                <div class="report-card-title"><i class="fa-solid fa-ranking-star"></i> Top Requested Services</div>
                <div class="report-card-sub">Click any service bar to filter the pipeline</div>
              </div>
            </div>
            <div id="serviceInfographicList" class="rank-list"></div>
          </div>

          <!-- Geographic Demand Infographic (Bangalore vs Odisha) -->
          <div class="report-card">
            <div class="report-card-head">
              <div>
                <div class="report-card-title"><i class="fa-solid fa-earth-asia"></i> Geographic Demand Split</div>
                <div class="report-card-sub">Bangalore 50-Area Belt vs. Odisha 50-City Belt</div>
              </div>
            </div>
            <div class="geo-split-bar" id="geoSplitBar">
              <div class="geo-split-seg" id="geoSegBlr" style="width:0%; background:var(--green);" title="Bangalore"></div>
              <div class="geo-split-seg" id="geoSegOdi" style="width:0%; background:var(--blue);" title="Odisha"></div>
              <div class="geo-split-seg" id="geoSegOth" style="width:0%; background:var(--gold);" title="General / Pan-India"></div>
            </div>
            <div class="geo-cards-3">
              <div class="geo-mini-card" onclick="filterByLocation('REGION:Bangalore')">
                <div class="geo-mini-val" id="geoBlrCount" style="color:var(--emerald-light);">0</div>
                <div class="geo-mini-lbl">Bangalore <span id="geoBlrPct">(0%)</span></div>
              </div>
              <div class="geo-mini-card" onclick="filterByLocation('REGION:Odisha')">
                <div class="geo-mini-val" id="geoOdiCount" style="color:var(--blue);">0</div>
                <div class="geo-mini-lbl">Odisha <span id="geoOdiPct">(0%)</span></div>
              </div>
              <div class="geo-mini-card" onclick="filterByLocation('REGION:Other')">
                <div class="geo-mini-val" id="geoOthCount" style="color:var(--gold-light);">0</div>
                <div class="geo-mini-lbl">General <span id="geoOthPct">(0%)</span></div>
              </div>
            </div>
            <div style="font-size:10.5px; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); font-weight:700; margin-bottom:8px;">Top Lead Hotspots</div>
            <div id="topAreasRankList" class="rank-list"></div>
          </div>
        </section>

        <!-- MONTHLY PERFORMANCE REPORT TABLE (SHOWN IN REPORTS & GEO VIEWS) -->
        <section id="secMonthlyReport" class="view-section report-card hidden-view" style="margin-bottom:22px;" aria-label="Monthly Executive Breakdown">
          <div class="report-card-head">
            <div>
              <div class="report-card-title"><i class="fa-solid fa-table-columns"></i> Monthly Performance Report Summary</div>
              <div class="report-card-sub">Month-by-month lead volume, regional split, won deals, win rate &amp; revenue</div>
            </div>
            <button type="button" class="btn-ghost" onclick="printExecutiveReport()"><i class="fa-solid fa-print"></i> Print Summary</button>
          </div>
          <div class="report-table-wrap">
            <table class="report-summary-table">
              <thead>
                <tr>
                  <th>Month</th>
                  <th>Total Leads</th>
                  <th>Bangalore</th>
                  <th>Odisha</th>
                  <th>Won Deals</th>
                  <th>Conversion Rate</th>
                  <th>Won Revenue (₹)</th>
                </tr>
              </thead>
              <tbody id="monthlyReportBody"></tbody>
            </table>
          </div>
        </section>

        <!-- LEADS PIPELINE SECTION (LOCATION CHIPS + FILTERS + DATA TABLE) -->
        <section id="secLeadsTable" class="view-section" aria-label="Leads Pipeline Directory">
          <!-- Leads by Area / Location Breakdown Strip -->
          <div id="locationSummaryBar" class="loc-summary-bar" aria-label="Leads by Location & Area">
            <span class="loc-summary-label"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> Leads by Location:</span>
            <span style="font-size:12px; color:var(--text-muted);">Loading area breakdown...</span>
          </div>

          <!-- Search & Filters -->
          <div class="toolbar-card">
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
            <button type="button" class="btn-ghost" onclick="resetAllFilters()" title="Reset filters"><i class="fa-solid fa-filter-circle-xmark"></i> Reset</button>
          </div>

          <!-- Leads Data Table & Kanban Pipeline Board -->
          <div class="table-card">
            <div class="table-card-header">
              <div class="table-card-title"><i class="fa-solid fa-address-book" style="color:var(--gold);"></i> Client Enquiries &amp; Follow-Up Pipeline</div>
              <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span id="visibleCountLabel" style="font-size:12px; color:var(--text-muted); font-weight:700; font-family:'JetBrains Mono', monospace;">0 leads</span>
                <div class="seg-toggle" role="group" aria-label="Pipeline display layout">
                  <button type="button" class="seg-btn active" data-layout-btn="table" onclick="setPipelineLayout('table')"><i class="fa-solid fa-table-list"></i> Table</button>
                  <button type="button" class="seg-btn" data-layout-btn="board" onclick="setPipelineLayout('board')"><i class="fa-solid fa-columns"></i> Board</button>
                </div>
              </div>
            </div>
            <div id="leadsTableWrap" class="table-responsive">
              <table class="leads-table">
                <thead>
                  <tr>
                    <th>Ref ID &amp; Age</th>
                    <th>Client Details</th>
                    <th>Location / Area</th>
                    <th>Service &amp; Requirement</th>
                    <th>Pipeline Stage</th>
                    <th>Value &amp; Notes</th>
                    <th>Quick Actions</th>
                  </tr>
                </thead>
                <tbody id="leadsTableBody"></tbody>
              </table>
            </div>
            <div id="leadsKanbanBoard" class="kanban-board" aria-label="Visual Pipeline Board"></div>
            <div id="emptyStateBox" class="empty-state" style="display:none;">
              <i class="fa-solid fa-inbox"></i>
              <h3 style="color:#fff; margin-bottom:6px;">No matching leads found</h3>
              <p style="font-size:13px; max-width:460px; margin:0 auto 16px;">
                Try adjusting your date range or filters, or click <strong>+ Add New Lead</strong> to log a phone/WhatsApp enquiry.
              </p>
              <button type="button" class="btn-gold" onclick="openAddLeadModal()"><i class="fa-solid fa-plus"></i> Add Lead</button>
            </div>
          </div>
        </section>
      </main>
    </div>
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
              <option value="Node.js Project Development & Maintenance">Node.js Project Development &amp; Maintenance</option>
              <option value="Custom LMS Application Development">Custom LMS Application Development</option>
              <option value="Paid Google Ads Service">Paid Google Ads Service</option>
              <option value="Meta Paid Ads (Facebook & Instagram)">Meta Paid Ads (Facebook &amp; Instagram)</option>
              <option value="Mobile Application Development Service">Mobile Application Development Service</option>
              <option value="Web Application Development Service">Web Application Development Service</option>
              <option value="CMS Application Development & Maintenance">CMS Application Development &amp; Maintenance</option>
              <option value="React.js Application Maintenance & Support">React.js Application Maintenance &amp; Support</option>
              <option value="Laravel Application Development & Maintenance">Laravel Application Development &amp; Maintenance</option>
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
          <li>If your site runs directly on that PHP server, leave the Server URL below blank. If your PHP+MySQL API runs on a dedicated subdomain (e.g. <code>https://api.weboptimizer.in</code>), paste that URL below.</li>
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
    // WEB OPTIMIZER EXECUTIVE LEAD CRM & ANALYTICS ENGINE
    // =========================================================================
    const BASE_URL = <?php echo json_encode($home_url); ?>;
    const DEFAULT_SERVER_API_BASE = 'https://api.weboptimizer.in';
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
    let activeMode = 'local';
    let allLeads = [];
    let activeView = 'overview'; // 'overview' | 'leads' | 'reports' | 'geo'
    let pipelineLayout = 'table'; // 'table' | 'board'
    let trendMode = 'daily'; // 'daily' | 'weekly' | 'monthly'
    let trendChartInstance = null;
    let statusChartInstance = null;

    function escHtml(str) {
      return String(str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function togglePassVis(inputId, btn) {
      const inp = document.getElementById(inputId);
      if (!inp) return;
      const isPass = inp.type === 'password';
      inp.type = isPass ? 'text' : 'password';
      btn.innerHTML = isPass ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
    }

    function toggleSidebar(open) {
      const sb = document.getElementById('crmSidebar');
      const bd = document.getElementById('sidebarBackdrop');
      if (!sb || !bd) return;
      sb.classList.toggle('mobile-open', !!open);
      bd.classList.toggle('open', !!open);
    }

    const VIEW_META = {
      overview: {
        title: 'Executive Overview & Report',
        sub: 'Real-time lead conversion analytics, sales pipeline funnel, and geographic intelligence.'
      },
      leads: {
        title: 'Leads Pipeline Management',
        sub: 'Search, qualify, contact on WhatsApp, and upgrade incoming enquiries across stages.'
      },
      reports: {
        title: 'Analytics & Executive Reports',
        sub: 'Visual performance graphs, funnel diagnostics, and printable monthly executive summary.'
      },
      geo: {
        title: 'Geographic Lead Intelligence',
        sub: 'Regional demand across Bangalore (50 Areas) and Odisha (50 Cities) commercial belts.'
      }
    };

    function switchView(viewName) {
      activeView = VIEW_META[viewName] ? viewName : 'overview';
      document.querySelectorAll('[data-view-nav]').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-view-nav') === activeView);
      });

      const meta = VIEW_META[activeView];
      document.getElementById('viewHeadingText').textContent = meta.title;
      document.getElementById('viewSubtitleText').textContent = meta.sub;

      const showMap = {
        overview: { secReportBanner: true, secKpis: true, secActionRadar: true, secChartsPrimary: true, secChartsSecondary: true, secMonthlyReport: false, secLeadsTable: true },
        leads:    { secReportBanner: false, secKpis: true, secActionRadar: true, secChartsPrimary: false, secChartsSecondary: false, secMonthlyReport: false, secLeadsTable: true },
        reports:  { secReportBanner: true, secKpis: true, secActionRadar: false, secChartsPrimary: true, secChartsSecondary: true, secMonthlyReport: true, secLeadsTable: false },
        geo:      { secReportBanner: true, secKpis: false, secActionRadar: false, secChartsPrimary: false, secChartsSecondary: true, secMonthlyReport: true, secLeadsTable: true }
      };

      const cfg = showMap[activeView];
      Object.keys(cfg).forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('hidden-view', !cfg[id]);
      });

      toggleSidebar(false);
      // Resize Chart.js canvases cleanly after becoming visible
      setTimeout(() => {
        if (trendChartInstance) trendChartInstance.resize();
        if (statusChartInstance) statusChartInstance.resize();
      }, 60);
    }

    function jumpToStage(status) {
      document.getElementById('statusFilter').value = status;
      syncKpiHighlight();
      if (activeView === 'reports') {
        switchView('leads');
      } else {
        toggleSidebar(false);
      }
      renderLeadsTable();
      const tbl = document.getElementById('secLeadsTable');
      if (tbl && !tbl.classList.contains('hidden-view')) {
        tbl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function resetAllFilters() {
      document.getElementById('searchInput').value = '';
      document.getElementById('statusFilter').value = 'ALL';
      document.getElementById('locationFilter').value = 'ALL';
      document.getElementById('serviceFilter').value = 'ALL';
      document.getElementById('dateRangeFilter').value = 'ALL';
      refreshUI();
      showToast('All filters reset.');
    }

    function printExecutiveReport() {
      toggleSidebar(false);
      window.print();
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
      try { localStorage.setItem(LOCAL_LEADS_KEY, JSON.stringify(leads)); } catch (e) {}
    }

    function setSyncBadge(mode) {
      activeMode = mode;
      const badge = document.getElementById('syncModeBadge');
      const banner = document.getElementById('cloudSetupBanner');
      const timeEl = document.getElementById('lastSyncedTime');
      if (timeEl) {
        timeEl.textContent = 'Synced ' + new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
      }
      if (mode === 'mysql') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<span class="sync-dot"></span><span>MySQL Database Live</span>';
        banner.style.display = 'none';
      } else if (mode === 'php') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<span class="sync-dot"></span><span>PHP Server Live</span>';
        banner.style.display = 'none';
      } else if (mode === 'cloud') {
        badge.className = 'sync-pill live';
        badge.innerHTML = '<span class="sync-dot"></span><span>Google Sheets Live</span>';
        banner.style.display = 'none';
      } else {
        badge.className = 'sync-pill warn';
        badge.innerHTML = '<span class="sync-dot"></span><span>Local Browser Mode</span>';
        banner.style.display = 'flex';
      }
    }

    async function unlockDashboard(e) {
      if (e) e.preventDefault();
      const pinVal = (document.getElementById('dashPinInput').value || '').trim();
      const serverVal = (document.getElementById('lockServerApiInput').value || '').trim();
      const errEl = document.getElementById('lockError');
      errEl.style.display = 'none';
      errEl.textContent = '';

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
      unlockBtn.innerHTML = '<i class="fa-solid fa-unlock-keyhole"></i> Sign In to Executive CRM';

      if (!ok) {
        if (!errEl.textContent) {
          errEl.textContent = 'Invalid passcode. Please check your admin passcode or use Forgot Password to reset via OTP.';
        }
        errEl.style.display = 'block';
        return;
      }

      try { sessionStorage.setItem(SESSION_PIN_KEY, currentPin); } catch (ex) {}
      document.getElementById('lockScreen').style.display = 'none';
      document.getElementById('dashboardApp').classList.add('active');
      refreshUI();
    }

    function lockDashboard() {
      currentPin = '';
      try { sessionStorage.removeItem(SESSION_PIN_KEY); } catch (e) {}
      document.getElementById('dashPinInput').value = '';
      document.getElementById('dashboardApp').classList.remove('active');
      document.getElementById('lockScreen').style.display = 'flex';
      toggleSidebar(false);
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
              showToast('Synced ' + allLeads.length + ' live leads from ' + (serverMode === 'mysql' ? 'MySQL Database.' : 'PHP Server.'));
            }
            return true;
          }
        }
      } catch (err) {
        // Fallback below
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

      // Priority 3: Local Browser Mode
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
      return String(slug || '').replace(/[-_]+/g, ' ').replace(/\b\w/g, c => c.toUpperCase()).trim();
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
      if (/\b(odisha|orissa|bhubaneswar|cuttack|rourkela|puri|sambalpur|berhampur|balasore|bhadrak|baripada|jharsuguda|angul|dhenkanal|jajpur|kendrapara|jagatsinghpur|paradip|paradeep|khordha|nayagarh|kendujhar|keonjhar|sundargarh|bargarh|balangir|kalahandi|bhawanipatna|koraput|jeypore|rayagada|nabarangpur|malkangiri|gajapati|paralakhemundi|kandhamal|phulbani|boudh|sonepur|subarnapur|deogarh|nuapada|mayurbhanj|75\d{4}|76\d{4})\b/.test(low)) {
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
        } catch (e) { path = urlPart; }
      } else if (urlPart.startsWith('/')) {
        path = urlPart.replace(/\/+$/, '') || '/';
        pageHref = 'https://www.weboptimizer.in' + path;
      }

      let region = '', area = '', sub = '';

      if (path === '/bangalore' || path.startsWith('/bangalore/')) {
        region = 'Bangalore';
        const segs = path.replace(/^\/+/, '').split('/');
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
      } else if (path.startsWith('/location/')) {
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

      if (explicitArea) {
        const detected = detectRegionFromText(explicitArea);
        if (detected) region = detected;
        const pageCtx = (urlPart === 'Manual Entry') ? 'Manual Entry' : (path && path !== '/' ? 'via ' + path : 'via Website');
        area = explicitArea;
        sub = region === 'Bangalore'
          ? ('Bangalore, KA • ' + pageCtx)
          : (region === 'Odisha' ? ('Odisha • ' + pageCtx) : pageCtx);
      } else if (region === 'Other') {
        const fallbackReg = detectRegionFromText((lead && lead.service) + ' ' + (lead && lead.requirement));
        if (fallbackReg) {
          region = fallbackReg;
          sub = fallbackReg === 'Bangalore' ? 'Mentioned Bangalore' : 'Mentioned Odisha';
        }
      }

      const regionLabel = region === 'Bangalore' ? 'Bangalore, KA' : (region === 'Odisha' ? 'Odisha' : 'General');
      return {
        region: region || 'Other',
        regionLabel: regionLabel,
        area: area || 'Website Enquiry',
        sub: sub || '',
        pageHref: pageHref,
        pagePath: path || (urlPart && urlPart !== 'Manual Entry' ? urlPart : '')
      };
    }

    // =========================================================================
    // DATE RANGE & ANALYTICS COMPUTATION ENGINE
    // =========================================================================
    function parseLeadDate(raw) {
      if (!raw) return null;
      const str = String(raw).trim();
      // Handle MySQL "YYYY-MM-DD HH:MM:SS" safely across Safari/Chrome
      const iso = /^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}/.test(str) ? str.replace(' ', 'T') : str;
      const d = new Date(iso);
      return isNaN(d.getTime()) ? null : d;
    }

    function parseDealAmount(val) {
      const n = parseFloat(String(val || '').replace(/[^\d.]/g, ''));
      return isNaN(n) ? 0 : n;
    }

    function formatInr(amount) {
      const n = Math.round(amount || 0);
      if (n >= 10000000) return '₹' + (n / 10000000).toFixed(2) + ' Cr';
      if (n >= 100000) return '₹' + (n / 100000).toFixed(2) + ' L';
      return '₹' + n.toLocaleString('en-IN');
    }

    function getDateScopedLeads() {
      const range = (document.getElementById('dateRangeFilter') || {}).value || 'ALL';
      const chip = document.getElementById('reportPeriodChip');
      const labels = {
        ALL: 'ALL TIME',
        TODAY: 'TODAY',
        '7D': 'LAST 7 DAYS',
        '30D': 'LAST 30 DAYS',
        MONTH: 'THIS MONTH',
        '90D': 'LAST 90 DAYS'
      };
      if (chip) chip.textContent = labels[range] || 'ALL TIME';

      if (range === 'ALL') return allLeads;

      const now = new Date();
      const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
      let cutoff = null;

      if (range === 'TODAY') cutoff = startOfToday;
      else if (range === '7D') cutoff = new Date(now.getTime() - 7 * 86400000);
      else if (range === '30D') cutoff = new Date(now.getTime() - 30 * 86400000);
      else if (range === '90D') cutoff = new Date(now.getTime() - 90 * 86400000);
      else if (range === 'MONTH') cutoff = new Date(now.getFullYear(), now.getMonth(), 1);

      return allLeads.filter(l => {
        const d = parseLeadDate(l.created_at);
        return d && cutoff && d >= cutoff;
      });
    }

    function setTrendMode(mode) {
      trendMode = mode;
      document.querySelectorAll('[data-trend-mode]').forEach(b => {
        b.classList.toggle('active', b.getAttribute('data-trend-mode') === mode);
      });
      renderTrendChart(getDateScopedLeads());
    }

    function refreshUI() {
      const scoped = getDateScopedLeads();
      updateKpisAndReportHeader(scoped);
      renderActionRadar(scoped);
      renderTrendChart(scoped);
      renderPipelineFunnel(scoped);
      renderStatusDonut(scoped);
      renderServiceInfographic(scoped);
      renderGeoInfographic(scoped);
      renderMonthlyReportTable(allLeads);
      renderLocationSummary(scoped);
      populateLocationFilter(scoped);
      populateServiceFilter(scoped);
      syncKpiHighlight();
      renderLeadsTable();
    }

    function updateKpisAndReportHeader(leads) {
      const counts = { New: 0, Contacted: 0, 'Proposal Sent': 0, Negotiation: 0, Won: 0, Lost: 0 };
      let wonRevenue = 0;
      let activePipelineVal = 0;
      let wonWithValueCount = 0;
      let todayCount = 0;
      const now = new Date();
      const todayKey = now.toISOString().slice(0, 10);

      leads.forEach(l => {
        const st = l.status || 'New';
        if (counts[st] !== undefined) counts[st]++;
        const amt = parseDealAmount(l.deal_value);
        if (st === 'Won') {
          wonRevenue += amt;
          if (amt > 0) wonWithValueCount++;
        } else if (st === 'Contacted' || st === 'Proposal Sent' || st === 'Negotiation') {
          activePipelineVal += amt;
        }
        const d = parseLeadDate(l.created_at);
        if (d && d.toISOString().slice(0, 10) === todayKey) todayCount++;
      });

      const total = leads.length;
      const activeCnt = counts.New + counts.Contacted + counts['Proposal Sent'] + counts.Negotiation;
      const conv = total > 0 ? Math.round((counts.Won / total) * 100) : 0;
      const avgDeal = wonWithValueCount > 0 ? (wonRevenue / wonWithValueCount) : (counts.Won > 0 ? wonRevenue / counts.Won : 0);

      const pct = n => total > 0 ? Math.round((n / total) * 100) : 0;

      // Top KPI Cards
      document.getElementById('kpiTotal').textContent = total;
      document.getElementById('kpiTotalSub').textContent = todayCount + ' received today';
      document.getElementById('kpiTotalPct').textContent = total > 0 ? '100%' : '0%';
      document.getElementById('kpiBarTotal').style.width = total > 0 ? '100%' : '0%';

      document.getElementById('kpiNew').textContent = counts.New;
      document.getElementById('kpiNewPct').textContent = pct(counts.New) + '%';
      document.getElementById('kpiBarNew').style.width = pct(counts.New) + '%';

      document.getElementById('kpiContacted').textContent = counts.Contacted;
      document.getElementById('kpiContactedPct').textContent = pct(counts.Contacted) + '%';
      document.getElementById('kpiBarContacted').style.width = pct(counts.Contacted) + '%';

      document.getElementById('kpiProposal').textContent = counts['Proposal Sent'];
      document.getElementById('kpiProposalPct').textContent = pct(counts['Proposal Sent']) + '%';
      document.getElementById('kpiBarProposal').style.width = pct(counts['Proposal Sent']) + '%';

      document.getElementById('kpiNegotiation').textContent = counts.Negotiation;
      document.getElementById('kpiNegotiationPct').textContent = pct(counts.Negotiation) + '%';
      document.getElementById('kpiBarNegotiation').style.width = pct(counts.Negotiation) + '%';

      document.getElementById('kpiWon').textContent = counts.Won;
      document.getElementById('kpiWonSub').textContent = wonRevenue > 0 ? formatInr(wonRevenue) : (conv + '% win rate');
      document.getElementById('kpiWonPct').textContent = conv + '%';
      document.getElementById('kpiBarWon').style.width = conv + '%';

      // Executive Report Strip
      document.getElementById('repWonRevenue').textContent = formatInr(wonRevenue);
      document.getElementById('repPipelineValue').textContent = formatInr(activePipelineVal);
      document.getElementById('repWinRate').textContent = conv + '%';
      document.getElementById('repAvgDeal').textContent = formatInr(avgDeal);
      document.getElementById('reportGeneratedMeta').textContent =
        'Updated ' + new Date().toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) +
        ' • Showing ' + total + ' leads';

      const healthPill = document.getElementById('reportHealthPill');
      const healthText = document.getElementById('reportHealthText');
      if (healthPill && healthText) {
        if (counts.New > 0) {
          healthPill.className = 'report-health-pill alert';
          healthPill.innerHTML = '<i class="fa-solid fa-bolt"></i><span>' + counts.New + ' New Lead' + (counts.New > 1 ? 's' : '') + ' Awaiting First Response</span>';
        } else if (total > 0) {
          healthPill.className = 'report-health-pill';
          healthPill.innerHTML = '<i class="fa-solid fa-circle-check"></i><span>All Incoming Leads Responded • ' + conv + '% Win Rate</span>';
        } else {
          healthPill.className = 'report-health-pill';
          healthPill.innerHTML = '<i class="fa-solid fa-signal"></i><span>Pipeline Ready for Incoming Enquiries</span>';
        }
      }

      // Sidebar Live Badges
      document.getElementById('navTotalBadge').textContent = total;
      document.getElementById('navActiveBadge').textContent = activeCnt;
      document.getElementById('navConvBadge').textContent = conv + '%';
      document.getElementById('sbCountAll').textContent = total;
      document.getElementById('sbCountNew').textContent = counts.New;
      document.getElementById('sbCountContacted').textContent = counts.Contacted;
      document.getElementById('sbCountProposal').textContent = counts['Proposal Sent'];
      document.getElementById('sbCountNegotiation').textContent = counts.Negotiation;
      document.getElementById('sbCountWon').textContent = counts.Won;
      document.getElementById('sbCountLost').textContent = counts.Lost;
    }

    function renderTrendChart(leads) {
      const canvas = document.getElementById('leadsTrendChart');
      if (!canvas || typeof Chart === 'undefined') return;

      const buckets = new Map();
      const now = new Date();

      if (trendMode === 'daily') {
        for (let i = 13; i >= 0; i--) {
          const d = new Date(now.getFullYear(), now.getMonth(), now.getDate() - i);
          const key = d.toISOString().slice(0, 10);
          const lbl = d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short' });
          buckets.set(key, { label: lbl, total: 0, won: 0 });
        }
        leads.forEach(l => {
          const d = parseLeadDate(l.created_at);
          if (!d) return;
          const key = d.toISOString().slice(0, 10);
          if (buckets.has(key)) {
            buckets.get(key).total++;
            if (l.status === 'Won') buckets.get(key).won++;
          }
        });
      } else if (trendMode === 'weekly') {
        for (let w = 7; w >= 0; w--) {
          const end = new Date(now.getFullYear(), now.getMonth(), now.getDate() - w * 7);
          const start = new Date(end.getTime() - 6 * 86400000);
          const key = 'W' + w;
          const lbl = start.toLocaleDateString('en-IN', { day: '2-digit', month: 'short' });
          buckets.set(key, { label: lbl, start, end: new Date(end.getTime() + 86399999), total: 0, won: 0 });
        }
        leads.forEach(l => {
          const d = parseLeadDate(l.created_at);
          if (!d) return;
          for (const b of buckets.values()) {
            if (d >= b.start && d <= b.end) {
              b.total++;
              if (l.status === 'Won') b.won++;
              break;
            }
          }
        });
      } else {
        for (let m = 5; m >= 0; m--) {
          const d = new Date(now.getFullYear(), now.getMonth() - m, 1);
          const key = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
          const lbl = d.toLocaleDateString('en-IN', { month: 'short', year: '2-digit' });
          buckets.set(key, { label: lbl, total: 0, won: 0 });
        }
        leads.forEach(l => {
          const d = parseLeadDate(l.created_at);
          if (!d) return;
          const key = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
          if (buckets.has(key)) {
            buckets.get(key).total++;
            if (l.status === 'Won') buckets.get(key).won++;
          }
        });
      }

      const labels = Array.from(buckets.values()).map(b => b.label);
      const totalData = Array.from(buckets.values()).map(b => b.total);
      const wonData = Array.from(buckets.values()).map(b => b.won);

      const ctx = canvas.getContext('2d');
      const goldGrad = ctx.createLinearGradient(0, 0, 0, 260);
      goldGrad.addColorStop(0, 'rgba(212, 175, 55, 0.36)');
      goldGrad.addColorStop(1, 'rgba(212, 175, 55, 0.01)');

      if (trendChartInstance) trendChartInstance.destroy();

      trendChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [
            {
              label: 'Incoming Leads',
              data: totalData,
              borderColor: '#f5d87e',
              backgroundColor: goldGrad,
              borderWidth: 2.5,
              fill: true,
              tension: 0.36,
              pointRadius: 3.5,
              pointHoverRadius: 6,
              pointBackgroundColor: '#d4af37',
              pointBorderColor: '#04070f',
              pointBorderWidth: 1.5
            },
            {
              label: 'Won Deals',
              data: wonData,
              borderColor: '#10b981',
              backgroundColor: 'rgba(16, 185, 129, 0.14)',
              borderWidth: 2.2,
              borderDash: [4, 4],
              fill: false,
              tension: 0.36,
              pointRadius: 3,
              pointHoverRadius: 5,
              pointBackgroundColor: '#34d399'
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: {
              position: 'top',
              align: 'end',
              labels: { color: '#cbd5e1', font: { family: 'Plus Jakarta Sans', size: 11.5, weight: '600' }, boxWidth: 12, usePointStyle: true }
            },
            tooltip: {
              backgroundColor: '#080e1d',
              borderColor: 'rgba(212, 175, 55, 0.45)',
              borderWidth: 1,
              titleColor: '#f5d87e',
              bodyColor: '#f8fafc',
              padding: 10,
              cornerRadius: 10
            }
          },
          scales: {
            x: {
              grid: { color: 'rgba(148, 163, 184, 0.06)' },
              ticks: { color: '#94a3b8', font: { size: 11 } }
            },
            y: {
              beginAtZero: true,
              grid: { color: 'rgba(148, 163, 184, 0.08)' },
              ticks: { color: '#94a3b8', precision: 0, font: { size: 11 } }
            }
          }
        }
      });
    }

    function renderPipelineFunnel(leads) {
      const box = document.getElementById('pipelineFunnelBox');
      if (!box) return;
      const stages = [
        { key: 'New', label: 'New Enquiries', color: '#38bdf8', grad: 'linear-gradient(90deg, #0284c7, #38bdf8)', icon: 'fa-bolt' },
        { key: 'Contacted', label: 'Contacted & Qualified', color: '#f59e0b', grad: 'linear-gradient(90deg, #d97706, #fbbf24)', icon: 'fa-phone-volume' },
        { key: 'Proposal Sent', label: 'Proposal / Quote Sent', color: '#a78bfa', grad: 'linear-gradient(90deg, #7c3aed, #a78bfa)', icon: 'fa-file-invoice' },
        { key: 'Negotiation', label: 'Final Negotiation', color: '#818cf8', grad: 'linear-gradient(90deg, #4f46e5, #818cf8)', icon: 'fa-handshake' },
        { key: 'Won', label: 'Closed Won Deals', color: '#10b981', grad: 'linear-gradient(90deg, #059669, #34d399)', icon: 'fa-trophy' }
      ];

      const total = leads.length;
      const counts = {};
      const values = {};
      let lostCnt = 0;

      leads.forEach(l => {
        const st = l.status || 'New';
        counts[st] = (counts[st] || 0) + 1;
        values[st] = (values[st] || 0) + parseDealAmount(l.deal_value);
        if (st === 'Lost') lostCnt++;
      });

      const maxCnt = Math.max(1, ...stages.map(s => counts[s.key] || 0));

      box.innerHTML = stages.map(s => {
        const c = counts[s.key] || 0;
        const pctTotal = total > 0 ? Math.round((c / total) * 100) : 0;
        const barW = total > 0 ? Math.max(c > 0 ? 10 : 0, Math.round((c / maxCnt) * 100)) : 0;
        const valText = values[s.key] > 0 ? ` • ${formatInr(values[s.key])}` : '';
        return `
          <div class="funnel-row" onclick="jumpToStage('${s.key}')">
            <div class="funnel-row-top">
              <span class="funnel-stage-name"><i class="fa-solid ${s.icon}" style="color:${s.color}; width:15px;"></i> ${s.label}</span>
              <span class="funnel-stage-metrics">
                <span class="funnel-count">${c}</span>
                <span class="funnel-pct">(${pctTotal}%${valText})</span>
              </span>
            </div>
            <div class="funnel-track">
              <div class="funnel-fill" style="width:${barW}%; background:${s.grad};"></div>
            </div>
          </div>`;
      }).join('');

      const activeTotal = (counts['New'] || 0) + (counts['Contacted'] || 0) + (counts['Proposal Sent'] || 0) + (counts['Negotiation'] || 0);
      document.getElementById('funnelLostNote').innerHTML = `<i class="fa-solid fa-circle-xmark" style="color:var(--red);"></i> Lost / Closed: <strong>${lostCnt}</strong>`;
      document.getElementById('funnelActiveNote').innerHTML = `Active Pipeline: <strong style="color:var(--gold-light);">${activeTotal}</strong>`;
      document.getElementById('funnelHealthChip').textContent = total > 0 ? (Math.round(((counts['Won'] || 0) / total) * 100) + '% WIN') : 'READY';
    }

    function renderStatusDonut(leads) {
      const canvas = document.getElementById('statusDonutChart');
      const legendEl = document.getElementById('statusLegendGrid');
      const centerEl = document.getElementById('donutCenterTotal');
      if (centerEl) centerEl.textContent = leads.length;

      const meta = [
        { key: 'New', color: '#38bdf8' },
        { key: 'Contacted', color: '#f59e0b' },
        { key: 'Proposal Sent', color: '#a78bfa' },
        { key: 'Negotiation', color: '#818cf8' },
        { key: 'Won', color: '#10b981' },
        { key: 'Lost', color: '#f43f5e' }
      ];
      const counts = meta.map(m => leads.filter(l => (l.status || 'New') === m.key).length);
      const total = leads.length;

      if (legendEl) {
        legendEl.innerHTML = meta.map((m, idx) => {
          const c = counts[idx];
          const p = total > 0 ? Math.round((c / total) * 100) : 0;
          return `
            <div class="legend-pill" onclick="jumpToStage('${m.key}')">
              <span class="legend-left"><span class="stage-dot" style="background:${m.color};"></span>${m.key}</span>
              <span class="legend-val">${c} <span style="color:var(--text-dim); font-weight:500;">(${p}%)</span></span>
            </div>`;
        }).join('');
      }

      if (!canvas || typeof Chart === 'undefined') return;
      if (statusChartInstance) statusChartInstance.destroy();

      const hasData = total > 0;
      statusChartInstance = new Chart(canvas.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: hasData ? meta.map(m => m.key) : ['No Leads Yet'],
          datasets: [{
            data: hasData ? counts : [1],
            backgroundColor: hasData ? meta.map(m => m.color) : ['rgba(148,163,184,0.16)'],
            borderColor: '#0b1224',
            borderWidth: 3,
            hoverOffset: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '70%',
          plugins: {
            legend: { display: false },
            tooltip: {
              enabled: hasData,
              backgroundColor: '#080e1d',
              borderColor: 'rgba(212, 175, 55, 0.45)',
              borderWidth: 1,
              titleColor: '#f5d87e',
              bodyColor: '#f8fafc'
            }
          }
        }
      });
    }

    function renderServiceInfographic(leads) {
      const box = document.getElementById('serviceInfographicList');
      if (!box) return;
      const map = {};
      leads.forEach(l => {
        const s = (l.service || 'General Consultation').trim();
        map[s] = (map[s] || 0) + 1;
      });
      const ranked = Object.entries(map).sort((a, b) => b[1] - a[1]).slice(0, 6);
      if (ranked.length === 0) {
        box.innerHTML = '<div style="color:var(--text-muted); font-size:12.5px; text-align:center; padding:34px 10px;">No service enquiries recorded in this period yet.</div>';
        return;
      }
      const total = leads.length;
      const maxVal = ranked[0][1];
      const colors = [
        'linear-gradient(90deg, #d4af37, #f5d87e)',
        'linear-gradient(90deg, #0284c7, #38bdf8)',
        'linear-gradient(90deg, #059669, #34d399)',
        'linear-gradient(90deg, #7c3aed, #a78bfa)',
        'linear-gradient(90deg, #d97706, #fbbf24)',
        'linear-gradient(90deg, #4f46e5, #818cf8)'
      ];
      box.innerHTML = ranked.map(([svc, cnt], idx) => {
        const w = Math.max(8, Math.round((cnt / maxVal) * 100));
        const share = Math.round((cnt / total) * 100);
        return `
          <div class="rank-item" onclick="filterByService('${escHtml(svc).replace(/'/g, "\\'")}')">
            <div class="rank-top">
              <span class="rank-name" title="${escHtml(svc)}">${idx + 1}. ${escHtml(svc)}</span>
              <span class="rank-val">${cnt} <span style="color:var(--text-dim); font-weight:500;">(${share}%)</span></span>
            </div>
            <div class="rank-bar">
              <div class="rank-bar-fill" style="width:${w}%; background:${colors[idx % colors.length]};"></div>
            </div>
          </div>`;
      }).join('');
    }

    function filterByService(svc) {
      const sel = document.getElementById('serviceFilter');
      if (sel) sel.value = svc;
      if (activeView === 'reports') switchView('leads');
      renderLeadsTable();
      const tbl = document.getElementById('secLeadsTable');
      if (tbl) tbl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function renderGeoInfographic(leads) {
      const regCounts = { Bangalore: 0, Odisha: 0, Other: 0 };
      const areaCounts = {};
      leads.forEach(l => {
        const loc = parseLeadLocation(l);
        if (regCounts[loc.region] !== undefined) regCounts[loc.region]++;
        else regCounts.Other++;
        if (loc.area) {
          if (!areaCounts[loc.area]) areaCounts[loc.area] = { count: 0, region: loc.region };
          areaCounts[loc.area].count++;
        }
      });

      const total = leads.length;
      const pct = n => total > 0 ? Math.round((n / total) * 100) : 0;

      document.getElementById('geoBlrCount').textContent = regCounts.Bangalore;
      document.getElementById('geoBlrPct').textContent = '(' + pct(regCounts.Bangalore) + '%)';
      document.getElementById('geoOdiCount').textContent = regCounts.Odisha;
      document.getElementById('geoOdiPct').textContent = '(' + pct(regCounts.Odisha) + '%)';
      document.getElementById('geoOthCount').textContent = regCounts.Other;
      document.getElementById('geoOthPct').textContent = '(' + pct(regCounts.Other) + '%)';

      document.getElementById('geoSegBlr').style.width = pct(regCounts.Bangalore) + '%';
      document.getElementById('geoSegOdi').style.width = pct(regCounts.Odisha) + '%';
      document.getElementById('geoSegOth').style.width = pct(regCounts.Other) + '%';

      const activeRegions = (regCounts.Bangalore > 0 ? 1 : 0) + (regCounts.Odisha > 0 ? 1 : 0) + (regCounts.Other > 0 ? 1 : 0);
      document.getElementById('navGeoBadge').textContent = Object.keys(areaCounts).length || activeRegions;

      const listEl = document.getElementById('topAreasRankList');
      if (!listEl) return;
      const top = Object.entries(areaCounts).sort((a, b) => b[1].count - a[1].count).slice(0, 4);
      if (top.length === 0) {
        listEl.innerHTML = '<div style="color:var(--text-muted); font-size:12px; text-align:center; padding:16px 0;">No location hotspots recorded yet.</div>';
        return;
      }
      const maxA = top[0][1].count;
      listEl.innerHTML = top.map(([area, info]) => {
        const w = Math.max(10, Math.round((info.count / maxA) * 100));
        const barBg = info.region === 'Bangalore'
          ? 'linear-gradient(90deg, #059669, #34d399)'
          : (info.region === 'Odisha' ? 'linear-gradient(90deg, #0284c7, #38bdf8)' : 'linear-gradient(90deg, #d4af37, #f5d87e)');
        return `
          <div class="rank-item" onclick="filterByLocation('AREA:${escHtml(area).replace(/'/g, "\\'")}')">
            <div class="rank-top">
              <span class="rank-name">${escHtml(area)}</span>
              <span class="rank-val">${info.count}</span>
            </div>
            <div class="rank-bar">
              <div class="rank-bar-fill" style="width:${w}%; background:${barBg};"></div>
            </div>
          </div>`;
      }).join('');
    }

    function renderMonthlyReportTable(leads) {
      const tbody = document.getElementById('monthlyReportBody');
      if (!tbody) return;
      const months = new Map();

      leads.forEach(l => {
        const d = parseLeadDate(l.created_at);
        const key = d ? (d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0')) : 'Unknown';
        const lbl = d ? d.toLocaleDateString('en-IN', { month: 'long', year: 'numeric' }) : 'Unknown Date';
        if (!months.has(key)) {
          months.set(key, { label: lbl, total: 0, blr: 0, odi: 0, won: 0, revenue: 0 });
        }
        const m = months.get(key);
        m.total++;
        const loc = parseLeadLocation(l);
        if (loc.region === 'Bangalore') m.blr++;
        else if (loc.region === 'Odisha') m.odi++;
        if (l.status === 'Won') {
          m.won++;
          m.revenue += parseDealAmount(l.deal_value);
        }
      });

      const sortedKeys = Array.from(months.keys()).sort((a, b) => b.localeCompare(a)).slice(0, 12);
      if (sortedKeys.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:24px; color:var(--text-muted);">No monthly performance data available yet.</td></tr>';
        return;
      }

      tbody.innerHTML = sortedKeys.map(k => {
        const m = months.get(k);
        const rate = m.total > 0 ? Math.round((m.won / m.total) * 100) : 0;
        return `
          <tr>
            <td style="font-weight:700; color:#fff;">${escHtml(m.label)}</td>
            <td style="font-weight:700;">${m.total}</td>
            <td style="color:var(--emerald-light);">${m.blr}</td>
            <td style="color:var(--blue);">${m.odi}</td>
            <td style="color:var(--green); font-weight:700;">${m.won}</td>
            <td>${rate}%</td>
            <td style="color:var(--gold-light); font-weight:700;">${formatInr(m.revenue)}</td>
          </tr>`;
      }).join('');
    }

    function renderLocationSummary(leads) {
      const bar = document.getElementById('locationSummaryBar');
      if (!bar) return;
      const regCounts = { Bangalore: 0, Odisha: 0, Other: 0 };
      const areaCounts = {};
      leads.forEach(l => {
        const loc = parseLeadLocation(l);
        if (regCounts[loc.region] !== undefined) regCounts[loc.region]++;
        else regCounts.Other++;
        if (loc.area) {
          if (!areaCounts[loc.area]) areaCounts[loc.area] = { count: 0, region: loc.region };
          areaCounts[loc.area].count++;
        }
      });

      const currentLoc = (document.getElementById('locationFilter') || {}).value || 'ALL';
      const topAreas = Object.keys(areaCounts)
        .map(k => ({ name: k, count: areaCounts[k].count, region: areaCounts[k].region }))
        .sort((a, b) => b.count - a.count)
        .slice(0, 8);

      let html = `<span class="loc-summary-label"><i class="fa-solid fa-location-dot" style="color:var(--gold);"></i> Filter Location:</span>`;
      html += `<button type="button" class="loc-chip ${currentLoc === 'ALL' ? 'active' : ''}" data-loc-val="ALL" onclick="filterByLocation('ALL')">All <span class="loc-chip-count">${leads.length}</span></button>`;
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

    function populateLocationFilter(leads) {
      const sel = document.getElementById('locationFilter');
      if (!sel) return;
      const prev = sel.value;
      const areaSet = new Map();
      leads.forEach(l => {
        const loc = parseLeadLocation(l);
        if (loc.area && !areaSet.has(loc.area)) areaSet.set(loc.area, loc.regionLabel);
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
      if (Array.from(sel.options).some(o => o.value === prev)) sel.value = prev;
    }

    function filterByLocation(val) {
      const sel = document.getElementById('locationFilter');
      if (sel) sel.value = val;
      if (activeView === 'reports') switchView('leads');
      syncLocationChips();
      renderLeadsTable();
    }

    function syncLocationChips() {
      const active = (document.getElementById('locationFilter') || {}).value || 'ALL';
      document.querySelectorAll('#locationSummaryBar .loc-chip').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-loc-val') === active);
      });
    }

    function populateServiceFilter(leads) {
      const sel = document.getElementById('serviceFilter');
      if (!sel) return;
      const prev = sel.value;
      const services = Array.from(new Set(leads.map(l => l.service).filter(Boolean))).sort();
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
      const active = (document.getElementById('statusFilter') || {}).value || 'ALL';
      document.querySelectorAll('.kpi-card').forEach(c => {
        c.classList.toggle('active', c.getAttribute('data-kpi-status') === active);
      });
      document.querySelectorAll('[data-stage-nav]').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-stage-nav') === active);
      });
    }

    function formatDate(iso) {
      if (!iso) return '—';
      const d = parseLeadDate(iso);
      if (!d) return iso;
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
      const scoped = getDateScopedLeads();
      const q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
      const st = document.getElementById('statusFilter').value;
      const svc = document.getElementById('serviceFilter').value;
      const locFilter = (document.getElementById('locationFilter') || {}).value || 'ALL';
      return scoped.filter(l => {
        if (st !== 'ALL' && (l.status || 'New') !== st) return false;
        if (svc !== 'ALL' && l.service !== svc) return false;
        const loc = parseLeadLocation(l);
        if (locFilter.startsWith('REGION:')) {
          if (loc.region !== locFilter.slice(7)) return false;
        } else if (locFilter.startsWith('AREA:')) {
          if (loc.area !== locFilter.slice(5)) return false;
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

    function getInitials(name) {
      const parts = String(name || 'WO').trim().split(/\s+/).filter(Boolean);
      if (parts.length === 0) return 'WO';
      if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
      return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function getRelativeAgeInfo(iso, status) {
      const d = parseLeadDate(iso);
      if (!d) return { label: '—', cls: '' };
      const diffMs = Date.now() - d.getTime();
      const mins = Math.max(0, Math.floor(diffMs / 60000));
      const hrs = Math.floor(mins / 60);
      const days = Math.floor(hrs / 24);
      let label = '';
      if (mins < 5) label = 'Just now';
      else if (mins < 60) label = mins + 'm ago';
      else if (hrs < 24) label = hrs + 'h ago';
      else label = days + 'd ago';

      let cls = '';
      if (hrs < 24) cls = 'fresh';
      else if ((status === 'New' || status === 'Contacted') && days >= 2) cls = 'stale';
      return { label, cls };
    }

    function renderActionRadar(leads) {
      const newBox = document.getElementById('radarNewQueue');
      const newBadge = document.getElementById('radarNewBadge');
      const closeBox = document.getElementById('radarClosingQueue');
      const dealsBadge = document.getElementById('radarDealsBadge');
      const insBox = document.getElementById('radarInsightsList');
      if (!newBox || !closeBox || !insBox) return;

      // 1. Uncontacted New Leads
      const newLeads = leads.filter(l => (l.status || 'New') === 'New');
      if (newBadge) newBadge.textContent = newLeads.length + ' waiting';
      if (newLeads.length === 0) {
        newBox.innerHTML = `
          <div class="radar-insight-row" style="border-color:rgba(16,185,129,0.28);">
            <i class="fa-solid fa-circle-check" style="color:var(--emerald-light);"></i>
            <div><strong>Zero uncontacted leads!</strong> Every enquiry in this period has been picked up by your team.</div>
          </div>`;
      } else {
        newBox.innerHTML = newLeads.slice(0, 3).map(l => {
          const age = getRelativeAgeInfo(l.created_at, 'New');
          const loc = parseLeadLocation(l);
          return `
            <div class="radar-item">
              <div class="radar-item-left">
                <span class="lead-avatar">${escHtml(getInitials(l.name))}</span>
                <div style="min-width:0;">
                  <div class="radar-item-name">${escHtml(l.name)} <span class="age-pill ${age.cls}" style="margin:0 0 0 4px;">${escHtml(age.label)}</span></div>
                  <div class="radar-item-meta">${escHtml(l.service || 'Enquiry')} &bull; ${escHtml(loc.area)}</div>
                </div>
              </div>
              <div style="display:flex; gap:5px; flex-shrink:0;">
                <a href="${escHtml(buildWhatsAppUrl(l))}" target="_blank" rel="noopener noreferrer" class="icon-btn wa" style="width:28px; height:28px; font-size:12px;" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <button type="button" class="icon-btn" style="width:28px; height:28px; font-size:11px;" title="Open Lead" onclick="openEditLeadModal('${escHtml(l.ref_id)}')"><i class="fa-solid fa-arrow-right"></i></button>
              </div>
            </div>`;
        }).join('');
      }

      // 2. Hot Closing Deals (Negotiation & Proposal Sent)
      const hotDeals = leads
        .filter(l => l.status === 'Negotiation' || l.status === 'Proposal Sent')
        .sort((a, b) => parseDealAmount(b.deal_value) - parseDealAmount(a.deal_value));
      const hotTotal = hotDeals.reduce((sum, l) => sum + parseDealAmount(l.deal_value), 0);
      if (dealsBadge) dealsBadge.textContent = hotDeals.length + ' • ' + formatInr(hotTotal);

      if (hotDeals.length === 0) {
        closeBox.innerHTML = `
          <div class="radar-insight-row">
            <i class="fa-solid fa-handshake" style="color:var(--gold-light);"></i>
            <div>No leads in <strong>Proposal Sent</strong> or <strong>Negotiation</strong> yet. Upgrade contacted leads to track closing value here.</div>
          </div>`;
      } else {
        closeBox.innerHTML = hotDeals.slice(0, 3).map(l => {
          const val = parseDealAmount(l.deal_value);
          return `
            <div class="radar-item" style="cursor:pointer;" onclick="openEditLeadModal('${escHtml(l.ref_id)}')">
              <div class="radar-item-left">
                <span class="lead-avatar" style="border-color:rgba(167,139,250,0.45); color:#ddd6fe;">${escHtml(getInitials(l.name))}</span>
                <div style="min-width:0;">
                  <div class="radar-item-name">${escHtml(l.name)}</div>
                  <div class="radar-item-meta">${escHtml(l.status)} &bull; ${escHtml(l.service || 'Project')}</div>
                </div>
              </div>
              <div style="font-family:'JetBrains Mono',monospace; font-size:12px; font-weight:800; color:var(--gold-light); flex-shrink:0;">
                ${val > 0 ? formatInr(val) : 'Add ₹'}
              </div>
            </div>`;
        }).join('');
      }

      // 3. Executive Insights Pulse (Auto-Computed Signals)
      const svcMap = {};
      const regMap = { Bangalore: 0, Odisha: 0, Other: 0 };
      let activeVal = 0;
      leads.forEach(l => {
        const s = (l.service || 'General Consultation').trim();
        svcMap[s] = (svcMap[s] || 0) + 1;
        const loc = parseLeadLocation(l);
        if (regMap[loc.region] !== undefined) regMap[loc.region]++; else regMap.Other++;
        if (['New', 'Contacted', 'Proposal Sent', 'Negotiation'].includes(l.status || 'New')) {
          activeVal += parseDealAmount(l.deal_value);
        }
      });
      const topSvc = Object.entries(svcMap).sort((a, b) => b[1] - a[1])[0];
      const topReg = Object.entries(regMap).sort((a, b) => b[1] - a[1])[0];
      const staleCnt = leads.filter(l => getRelativeAgeInfo(l.created_at, l.status || 'New').cls === 'stale').length;

      if (leads.length === 0) {
        insBox.innerHTML = `
          <div class="radar-insight-row">
            <i class="fa-solid fa-lightbulb" style="color:var(--gold-light);"></i>
            <div>Add your first enquiry or connect live MySQL sync to generate real-time service demand and regional velocity insights.</div>
          </div>`;
      } else {
        const topSvcPct = topSvc ? Math.round((topSvc[1] / leads.length) * 100) : 0;
        const topRegPct = topReg ? Math.round((topReg[1] / leads.length) * 100) : 0;
        insBox.innerHTML = `
          <div class="radar-insight-row">
            <i class="fa-solid fa-ranking-star" style="color:var(--gold-light);"></i>
            <div><strong>Top Demand:</strong> ${escHtml(topSvc ? topSvc[0] : 'General')} leads with <strong>${topSvcPct}%</strong> of all enquiries.</div>
          </div>
          <div class="radar-insight-row">
            <i class="fa-solid fa-earth-asia" style="color:var(--blue);"></i>
            <div><strong>Primary Market:</strong> ${escHtml(topReg ? topReg[0] : 'General')} drives <strong>${topRegPct}%</strong> (${topReg ? topReg[1] : 0} leads) of current pipeline.</div>
          </div>
          <div class="radar-insight-row">
            <i class="fa-solid ${staleCnt > 0 ? 'fa-clock' : 'fa-coins'}" style="color:${staleCnt > 0 ? 'var(--amber)' : 'var(--emerald-light)'};"></i>
            <div>${staleCnt > 0
              ? `<strong>Follow-Up Alert:</strong> ${staleCnt} open lead${staleCnt > 1 ? 's are' : ' is'} older than 48 hours without proposal progression.`
              : `<strong>Pipeline Potential:</strong> ${formatInr(activeVal)} in active opportunities ready to close.`}</div>
          </div>`;
      }
    }

    function setPipelineLayout(mode) {
      pipelineLayout = (mode === 'board') ? 'board' : 'table';
      document.querySelectorAll('[data-layout-btn]').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-layout-btn') === pipelineLayout);
      });
      renderLeadsTable();
    }

    function renderKanbanBoard(filtered) {
      const board = document.getElementById('leadsKanbanBoard');
      if (!board) return;
      const stages = [
        { key: 'New', color: '#38bdf8', icon: 'fa-bolt' },
        { key: 'Contacted', color: '#f59e0b', icon: 'fa-phone-volume' },
        { key: 'Proposal Sent', color: '#a78bfa', icon: 'fa-file-invoice-dollar' },
        { key: 'Negotiation', color: '#818cf8', icon: 'fa-handshake' },
        { key: 'Won', color: '#10b981', icon: 'fa-trophy' },
        { key: 'Lost', color: '#f43f5e', icon: 'fa-circle-xmark' }
      ];
      const statuses = stages.map(s => s.key);

      board.innerHTML = stages.map(st => {
        const items = filtered.filter(l => (l.status || 'New') === st.key);
        const colVal = items.reduce((s, l) => s + parseDealAmount(l.deal_value), 0);
        const cardsHtml = items.length === 0
          ? '<div style="text-align:center; font-size:11.5px; color:var(--text-dim); padding:18px 8px;">No leads in this stage</div>'
          : items.map(l => {
              const loc = parseLeadLocation(l);
              const age = getRelativeAgeInfo(l.created_at, st.key);
              const optsHtml = statuses.map(s => `<option value="${s}" ${s === st.key ? 'selected' : ''}>${s}</option>`).join('');
              return `
                <div class="kanban-card">
                  <div class="kanban-card-top">
                    <div class="kanban-card-name" onclick="openEditLeadModal('${escHtml(l.ref_id)}')">${escHtml(l.name)}</div>
                    <span class="age-pill ${age.cls}" style="margin:0;">${escHtml(age.label)}</span>
                  </div>
                  <div class="kanban-card-svc" title="${escHtml(l.service)}">${escHtml(l.service || 'General Consultation')}</div>
                  <div style="font-size:11.5px; color:var(--text-muted); display:flex; align-items:center; justify-content:space-between; gap:6px;">
                    <span><i class="fa-solid fa-location-dot" style="color:var(--gold); font-size:10px;"></i> ${escHtml(loc.area)}</span>
                    ${l.deal_value ? `<span style="font-family:'JetBrains Mono',monospace; font-weight:700; color:#6ee7b7;">₹${escHtml(l.deal_value)}</span>` : ''}
                  </div>
                  <div class="kanban-card-foot">
                    <select class="status-select ${statusCssClass(st.key)}" style="padding:3px 8px; font-size:11px; max-width:128px;" onchange="quickUpgradeStatus('${escHtml(l.ref_id)}', this)">
                      ${optsHtml}
                    </select>
                    <div style="display:flex; gap:4px;">
                      <a href="${escHtml(buildWhatsAppUrl(l))}" target="_blank" rel="noopener noreferrer" class="icon-btn wa" style="width:26px; height:26px; font-size:11px;" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                      <button type="button" class="icon-btn" style="width:26px; height:26px; font-size:11px;" title="Edit" onclick="openEditLeadModal('${escHtml(l.ref_id)}')"><i class="fa-solid fa-pen"></i></button>
                    </div>
                  </div>
                </div>`;
            }).join('');

        return `
          <div class="kanban-col">
            <div class="kanban-col-head" style="--col-accent:${st.color};">
              <div class="kanban-col-title"><i class="fa-solid ${st.icon}" style="color:${st.color};"></i> ${st.key}</div>
              <div class="kanban-col-meta">${items.length}${colVal > 0 ? ' • ' + formatInr(colVal) : ''}</div>
            </div>
            <div class="kanban-col-body">${cardsHtml}</div>
          </div>`;
      }).join('');
    }

    function renderLeadsTable() {
      const scoped = getDateScopedLeads();
      const filtered = getFilteredLeads();
      const tbody = document.getElementById('leadsTableBody');
      const tableWrap = document.getElementById('leadsTableWrap');
      const kanbanBoard = document.getElementById('leadsKanbanBoard');
      const emptyBox = document.getElementById('emptyStateBox');
      document.getElementById('visibleCountLabel').textContent = filtered.length + ' of ' + scoped.length + ' leads';

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        if (kanbanBoard) {
          kanbanBoard.innerHTML = '';
          kanbanBoard.classList.remove('active');
        }
        if (tableWrap) tableWrap.style.display = 'none';
        emptyBox.style.display = 'block';
        return;
      }

      emptyBox.style.display = 'none';

      if (pipelineLayout === 'board') {
        if (tableWrap) tableWrap.style.display = 'none';
        if (kanbanBoard) {
          kanbanBoard.classList.add('active');
          renderKanbanBoard(filtered);
        }
        return;
      }

      if (kanbanBoard) kanbanBoard.classList.remove('active');
      if (tableWrap) tableWrap.style.display = 'block';

      const statuses = ['New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'];

      tbody.innerHTML = filtered.map(l => {
        const st = l.status || 'New';
        const loc = parseLeadLocation(l);
        const age = getRelativeAgeInfo(l.created_at, st);
        const optsHtml = statuses.map(s => `<option value="${s}" ${s === st ? 'selected' : ''}>${s}</option>`).join('');
        const dealBadge = l.deal_value ? `<div style="font-weight:700; color:#6ee7b7; font-size:12.5px; margin-bottom:3px; font-family:'JetBrains Mono',monospace;">₹ ${escHtml(l.deal_value)}</div>` : '';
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
              <span class="age-pill ${age.cls}"><i class="fa-regular fa-clock" style="font-size:9px;"></i> ${escHtml(age.label)}</span>
            </td>
            <td>
              <div style="display:flex; align-items:flex-start; gap:10px;">
                <span class="lead-avatar">${escHtml(getInitials(l.name))}</span>
                <div>
                  <div class="client-name" style="cursor:pointer;" onclick="openEditLeadModal('${escHtml(l.ref_id)}')">${escHtml(l.name)}</div>
                  <div class="client-contact">
                    <a href="tel:${escHtml(String(l.phone || '').replace(/\s+/g,''))}"><i class="fa-solid fa-phone" style="color:var(--gold); font-size:11px;"></i> ${escHtml(l.phone)}</a>
                    ${l.email && l.email !== 'Not provided' ? `<a href="mailto:${escHtml(l.email)}"><i class="fa-regular fa-envelope" style="color:var(--blue); font-size:11px;"></i> ${escHtml(l.email)}</a>` : ''}
                  </div>
                </div>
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
      refreshUI();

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
      toggleSidebar(false);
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
      toggleSidebar(false);
      const rows = getFilteredLeads();
      if (rows.length === 0) {
        showToast('No leads to export.', true);
        return;
      }
      const cols = ['ref_id','created_at','name','phone','email','region','area_location','service','requirement','status','deal_value','notes','source_url'];
      const csv = [cols.join(',')].concat(rows.map(r => {
        const loc = parseLeadLocation(r);
        const enriched = Object.assign({}, r, { region: loc.regionLabel, area_location: loc.area });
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
      toggleSidebar(false);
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
        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify OTP & Reset Password';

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
        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify OTP & Reset Password';
        showLockAlert('error', 'Could not reach server to verify OTP.');
      }
    }

    function openChangePinModal() {
      toggleSidebar(false);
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

    // Close modals on Escape key or clicking backdrop
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.modal-backdrop-wo.open').forEach(m => m.classList.remove('open'));
        toggleSidebar(false);
      }
    });
    document.querySelectorAll('.modal-backdrop-wo').forEach(m => {
      m.addEventListener('click', function(e) {
        if (e.target === m) m.classList.remove('open');
      });
    });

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
          document.getElementById('dashboardApp').classList.add('active');
          refreshUI();
        }
      }
    });
  </script>
</body>
</html>
