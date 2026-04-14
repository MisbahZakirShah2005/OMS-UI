<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pick Lists Dashboard</title>
  <style>
    /* ============================================================
       CSS RESET & BASE
    ============================================================ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { font-size: 14px; }
    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: #f0f2f7;
      color: #1e293b;
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ============================================================
       SCROLLBAR
    ============================================================ */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* ============================================================
       SIDEBAR
    ============================================================ */
    .sidebar {
      width: 240px;
      min-width: 240px;
      background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      z-index: 200;
      transition: transform 0.3s ease, width 0.3s ease;
      overflow-y: auto;
      overflow-x: hidden;
    }
    .sidebar.collapsed { transform: translateX(-240px); }

    /* Brand */
    .sidebar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 20px 18px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, #3b82f6, #1d4ed8);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; color: #fff;
      flex-shrink: 0;
    }
    .brand-text { color: #f8fafc; font-weight: 700; font-size: 15px; line-height: 1.2; }
    .brand-sub { color: #64748b; font-size: 10px; font-weight: 400; }

    /* Nav */
    .sidebar-nav { padding: 14px 0; flex: 1; }
    .nav-section-label {
      color: #475569;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      padding: 12px 18px 6px;
    }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 10px 18px;
      color: #94a3b8;
      cursor: pointer;
      border-radius: 0;
      transition: all 0.2s ease;
      font-size: 13px;
      font-weight: 500;
      position: relative;
      text-decoration: none;
      border-left: 3px solid transparent;
      margin: 1px 0;
    }
    .nav-item:hover { background: rgba(255,255,255,0.05); color: #e2e8f0; }
    .nav-item.active {
      background: rgba(59,130,246,0.15);
      color: #60a5fa;
      border-left-color: #3b82f6;
    }
    .nav-item .nav-icon {
      font-size: 16px;
      width: 20px;
      text-align: center;
      flex-shrink: 0;
    }
    .nav-badge {
      margin-left: auto;
      background: #ef4444;
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 10px;
    }
    .nav-badge.blue { background: #3b82f6; }

    /* Sidebar footer */
    .sidebar-footer {
      padding: 14px 18px;
      border-top: 1px solid rgba(255,255,255,0.07);
    }
    .sidebar-user {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
    }
    .sidebar-avatar {
      width: 34px; height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-weight: 700; font-size: 13px;
      flex-shrink: 0;
    }
    .sidebar-user-info { flex: 1; overflow: hidden; }
    .sidebar-user-name { color: #e2e8f0; font-size: 12px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar-user-role { color: #64748b; font-size: 10px; }

    /* ============================================================
       MAIN CONTENT
    ============================================================ */
    .main-content {
      flex: 1;
      margin-left: 240px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      transition: margin-left 0.3s ease;
    }
    .main-content.expanded { margin-left: 0; }

    /* ============================================================
       TOP HEADER
    ============================================================ */
    .top-header {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      padding: 0 24px;
      height: 64px;
      display: flex;
      align-items: center;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .hamburger-btn {
      background: none; border: none;
      cursor: pointer; color: #64748b;
      font-size: 20px; padding: 6px;
      border-radius: 6px;
      transition: background 0.2s;
      flex-shrink: 0;
    }
    .hamburger-btn:hover { background: #f1f5f9; color: #1e293b; }

    .header-title-area { flex: 0 0 auto; }
    .header-page-title { font-size: 18px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .header-breadcrumb { font-size: 11px; color: #94a3b8; margin-top: 1px; }
    .header-breadcrumb span { color: #3b82f6; }

    .header-search {
      flex: 1;
      max-width: 320px;
      position: relative;
      margin-left: 8px;
    }
    .header-search input {
      width: 100%;
      padding: 8px 12px 8px 36px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 13px;
      color: #1e293b;
      background: #f8fafc;
      outline: none;
      transition: border 0.2s, box-shadow 0.2s;
    }
    .header-search input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); background: #fff; }
    .header-search .search-icon {
      position: absolute; left: 11px; top: 50%;
      transform: translateY(-50%);
      color: #94a3b8; font-size: 14px;
    }

    .header-date-filter {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 7px 12px;
      font-size: 12px;
      color: #475569;
      background: #f8fafc;
      cursor: pointer;
      outline: none;
      transition: border 0.2s;
    }
    .header-date-filter:focus { border-color: #3b82f6; }

    .header-actions { display: flex; align-items: center; gap: 10px; margin-left: auto; }

    .notif-btn {
      width: 36px; height: 36px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      color: #64748b;
      font-size: 16px;
      position: relative;
      transition: all 0.2s;
    }
    .notif-btn:hover { background: #f1f5f9; color: #1e293b; }
    .notif-dot {
      position: absolute; top: 6px; right: 6px;
      width: 7px; height: 7px;
      background: #ef4444; border-radius: 50%;
      border: 1.5px solid #fff;
    }

    .export-header-btn {
      display: flex; align-items: center; gap: 6px;
      background: #1e293b; color: #fff;
      border: none; border-radius: 8px;
      padding: 8px 14px;
      font-size: 12px; font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }
    .export-header-btn:hover { background: #0f172a; }

    .user-profile {
      display: flex; align-items: center; gap: 8px;
      cursor: pointer; padding: 4px 8px;
      border-radius: 8px;
      transition: background 0.2s;
    }
    .user-profile:hover { background: #f1f5f9; }
    .user-avatar-header {
      width: 34px; height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-weight: 700; font-size: 13px;
    }
    .user-info-header { line-height: 1.3; }
    .user-name-header { font-size: 12px; font-weight: 600; color: #1e293b; }
    .user-role-header { font-size: 10px; color: #94a3b8; }

    /* ============================================================
       PAGE BODY
    ============================================================ */
    .page-body { padding: 24px; flex: 1; }

    /* ============================================================
       ACTION BUTTONS ROW
    ============================================================ */
    .action-row {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 22px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 9px 16px;
      border-radius: 8px;
      font-size: 13px; font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .btn-primary {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: #fff;
      box-shadow: 0 2px 8px rgba(59,130,246,0.3);
    }
    .btn-primary:hover { background: linear-gradient(135deg, #2563eb, #1d4ed8); box-shadow: 0 4px 12px rgba(59,130,246,0.4); transform: translateY(-1px); }
    .btn-secondary {
      background: #fff; color: #374151;
      border: 1px solid #e2e8f0;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; transform: translateY(-1px); }
    .btn-outline-green {
      background: rgba(16,185,129,0.08); color: #059669;
      border: 1px solid rgba(16,185,129,0.3);
    }
    .btn-outline-green:hover { background: rgba(16,185,129,0.15); }

    /* ============================================================
       STATS CARDS
    ============================================================ */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: #fff;
      border-radius: 14px;
      padding: 18px 20px;
      border: 1px solid #e8edf5;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      transition: all 0.25s ease;
      position: relative;
      overflow: hidden;
    }
    .stat-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0;
      height: 3px;
      background: var(--card-accent, #3b82f6);
      border-radius: 14px 14px 0 0;
    }
    .stat-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.1); transform: translateY(-3px); }
    .stat-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
    .stat-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
    }
    .stat-trend { font-size: 11px; font-weight: 600; display: flex; align-items: center; gap: 3px; }
    .stat-trend.up { color: #10b981; }
    .stat-trend.down { color: #ef4444; }
    .stat-number { font-size: 28px; font-weight: 800; color: #0f172a; line-height: 1; margin-bottom: 4px; }
    .stat-title { font-size: 12px; color: #64748b; font-weight: 500; margin-bottom: 2px; }
    .stat-sub { font-size: 11px; color: #94a3b8; }

    /* ============================================================
       FILTER BUTTONS ROW (Packing Slip, Invoices, etc.)
    ============================================================ */
    .segment-row {
      display: flex;
      align-items: center;
      gap: 0;
      margin-bottom: 0;
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
      display: inline-flex;
      box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }
    .segment-btn {
      padding: 9px 18px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      background: #fff;
      color: #64748b;
      border-right: 1px solid #e2e8f0;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .segment-btn:last-child { border-right: none; }
    .segment-btn:hover { background: #f1f5f9; color: #1e293b; }
    .segment-btn.active {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: #fff;
    }

    .filter-row-1 {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* ============================================================
       STATUS TABS ROW
    ============================================================ */
    .status-tabs-wrapper {
      display: flex;
      align-items: center;
      gap: 4px;
      background: #f1f5f9;
      border-radius: 10px;
      padding: 4px;
      display: inline-flex;
    }
    .status-tab {
      padding: 7px 14px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      border-radius: 7px;
      border: none;
      background: transparent;
      color: #64748b;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .status-tab:hover { background: #fff; color: #1e293b; }
    .status-tab.active { background: #fff; color: #1e293b; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
    .status-tab.active.blue { color: #3b82f6; }

    .filter-row-2 {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .filter-row-2-actions { display: flex; align-items: center; gap: 8px; }

    /* ============================================================
       SEARCH BAR
    ============================================================ */
    .table-search-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }
    .table-search-wrap {
      position: relative;
      flex: 1;
      min-width: 200px;
      max-width: 380px;
    }
    .table-search-wrap input {
      width: 100%;
      padding: 9px 12px 9px 36px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 13px;
      color: #1e293b;
      background: #fff;
      outline: none;
      transition: border 0.2s, box-shadow 0.2s;
    }
    .table-search-wrap input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
    .table-search-wrap .si { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
    .selected-count {
      font-size: 12px;
      color: #3b82f6;
      font-weight: 600;
      padding: 6px 12px;
      background: rgba(59,130,246,0.08);
      border-radius: 6px;
      border: 1px solid rgba(59,130,246,0.2);
      display: none;
    }
    .selected-count.visible { display: block; }

    /* ============================================================
       MAIN TABLE CARD
    ============================================================ */
    .table-card {
      background: #fff;
      border-radius: 14px;
      border: 1px solid #e8edf5;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      overflow: hidden;
      margin-bottom: 20px;
    }
    .table-header {
      padding: 16px 20px;
      border-bottom: 1px solid #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .table-title {
      font-size: 14px;
      font-weight: 700;
      color: #0f172a;
    }
    .table-subtitle { font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .table-scroll { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }
    thead th {
      background: #f8fafc;
      padding: 12px 14px;
      text-align: left;
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 1px solid #e8edf5;
      white-space: nowrap;
    }
    thead th:first-child { padding-left: 18px; border-radius: 0; }
    tbody tr {
      border-bottom: 1px solid #f1f5f9;
      transition: background 0.15s ease;
    }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #f8fafc; }
    tbody tr.selected { background: rgba(59,130,246,0.04); }
    tbody td { padding: 13px 14px; vertical-align: middle; }
    tbody td:first-child { padding-left: 18px; }

    /* Checkbox */
    .cb {
      width: 16px; height: 16px;
      accent-color: #3b82f6;
      cursor: pointer;
    }

    /* Pick List ID */
    .pick-id {
      font-weight: 700;
      color: #3b82f6;
      font-size: 12px;
      font-family: 'Courier New', monospace;
    }

    /* Product thumb */
    .prod-thumb {
      width: 44px; height: 44px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #e2e8f0;
      display: block;
      background: #f1f5f9;
    }

    /* Order ID */
    .order-id { font-weight: 600; color: #475569; font-size: 12px; }

    /* Customer */
    .customer-cell { display: flex; align-items: center; gap: 8px; }
    .cust-avatar {
      width: 30px; height: 30px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; font-weight: 700; color: #fff;
      flex-shrink: 0;
    }
    .cust-name { font-size: 12px; font-weight: 600; color: #1e293b; }
    .cust-email { font-size: 10px; color: #94a3b8; }

    /* Warehouse */
    .warehouse-badge {
      display: inline-flex; align-items: center; gap: 4px;
      font-size: 11px; font-weight: 600;
      padding: 3px 8px;
      border-radius: 5px;
      background: #f1f5f9;
      color: #475569;
    }

    /* Picker */
    .picker-cell { display: flex; align-items: center; gap: 6px; }
    .picker-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #10b981;
      flex-shrink: 0;
    }

    /* Status Badge */
    .status-badge {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
    }
    .status-badge::before {
      content: '';
      width: 5px; height: 5px;
      border-radius: 50%;
      background: currentColor;
    }
    .status-badge.pending { background: rgba(245,158,11,0.1); color: #d97706; }
    .status-badge.picking { background: rgba(59,130,246,0.1); color: #2563eb; }
    .status-badge.packed { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .status-badge.shipped { background: rgba(16,185,129,0.1); color: #059669; }

    /* Date */
    .date-cell { font-size: 11px; color: #64748b; white-space: nowrap; }
    .date-cell .time { color: #94a3b8; font-size: 10px; display: block; margin-top: 1px; }

    /* Action Dropdown */
    .action-wrap { position: relative; }
    .action-btn {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 6px 12px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 7px;
      font-size: 11px; font-weight: 600;
      color: #475569;
      cursor: pointer;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .action-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .dropdown-menu {
      position: absolute;
      right: 0; top: calc(100% + 4px);
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
      z-index: 300;
      min-width: 200px;
      overflow: hidden;
      display: none;
      animation: fadeIn 0.15s ease;
    }
    .dropdown-menu.open { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
    .dropdown-item {
      display: flex; align-items: center; gap: 9px;
      padding: 10px 14px;
      font-size: 12px; font-weight: 500;
      color: #374151;
      cursor: pointer;
      transition: background 0.15s;
      border: none; background: none; width: 100%; text-align: left;
    }
    .dropdown-item:hover { background: #f8fafc; color: #1e293b; }
    .dropdown-item .di-icon { font-size: 14px; width: 18px; text-align: center; }
    .dropdown-divider { height: 1px; background: #f1f5f9; margin: 4px 0; }
    .dropdown-item.danger { color: #ef4444; }
    .dropdown-item.danger:hover { background: rgba(239,68,68,0.05); }
    .dropdown-item.success { color: #10b981; }
    .dropdown-item.success:hover { background: rgba(16,185,129,0.05); }

    /* ============================================================
       PAGINATION
    ============================================================ */
    .pagination-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      border-top: 1px solid #f1f5f9;
      flex-wrap: wrap;
      gap: 10px;
    }
    .page-info { font-size: 12px; color: #64748b; }
    .pagination { display: flex; align-items: center; gap: 4px; }
    .page-btn {
      width: 32px; height: 32px;
      border-radius: 7px;
      border: 1px solid #e2e8f0;
      background: #fff;
      color: #374151;
      font-size: 12px; font-weight: 600;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
    }
    .page-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .page-btn.active { background: #3b82f6; border-color: #3b82f6; color: #fff; }
    .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    /* ============================================================
       MODAL
    ============================================================ */
    .modal-overlay {
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(4px);
      z-index: 500;
      display: flex; align-items: center; justify-content: center;
      padding: 20px;
      opacity: 0; visibility: hidden;
      transition: all 0.25s ease;
    }
    .modal-overlay.open { opacity: 1; visibility: visible; }
    .modal-box {
      background: #fff;
      border-radius: 16px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.2);
      transform: scale(0.95) translateY(10px);
      transition: transform 0.25s ease;
      overflow: hidden;
    }
    .modal-overlay.open .modal-box { transform: scale(1) translateY(0); }
    .modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid #f1f5f9;
      display: flex; align-items: center; justify-content: space-between;
    }
    .modal-title { font-size: 16px; font-weight: 700; color: #0f172a; }
    .modal-subtitle { font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .modal-close {
      width: 30px; height: 30px;
      border-radius: 7px; border: 1px solid #e2e8f0;
      background: #f8fafc; cursor: pointer;
      font-size: 16px; color: #64748b;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
    }
    .modal-close:hover { background: #fee2e2; color: #ef4444; border-color: #fca5a5; }
    .modal-body { padding: 24px; }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-label span { color: #ef4444; }
    .form-input, .form-select, .form-textarea {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 13px;
      color: #1e293b;
      background: #fff;
      outline: none;
      transition: border 0.2s, box-shadow 0.2s;
      font-family: inherit;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    .form-textarea { resize: vertical; min-height: 80px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .modal-footer {
      padding: 16px 24px;
      border-top: 1px solid #f1f5f9;
      display: flex; align-items: center; justify-content: flex-end;
      gap: 10px;
    }

    /* ============================================================
       TOAST NOTIFICATIONS
    ============================================================ */
    .toast-container {
      position: fixed;
      top: 80px; right: 20px;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      gap: 8px;
      pointer-events: none;
    }
    .toast {
      background: #fff;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      padding: 14px 18px;
      min-width: 280px;
      max-width: 360px;
      display: flex; align-items: flex-start; gap: 12px;
      pointer-events: all;
      animation: toastIn 0.35s cubic-bezier(0.34,1.56,0.64,1);
      position: relative;
      overflow: hidden;
    }
    @keyframes toastIn {
      from { opacity: 0; transform: translateX(40px) scale(0.9); }
      to { opacity: 1; transform: translateX(0) scale(1); }
    }
    .toast.removing {
      animation: toastOut 0.25s ease forwards;
    }
    @keyframes toastOut {
      to { opacity: 0; transform: translateX(40px); max-height: 0; padding: 0; margin: 0; }
    }
    .toast-bar {
      position: absolute; left: 0; top: 0; bottom: 0;
      width: 4px;
    }
    .toast-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
    .toast-content { flex: 1; }
    .toast-title { font-size: 13px; font-weight: 700; color: #1e293b; }
    .toast-msg { font-size: 11px; color: #64748b; margin-top: 2px; }
    .toast-close-btn {
      background: none; border: none; cursor: pointer;
      color: #94a3b8; font-size: 16px; padding: 0;
      flex-shrink: 0; margin-top: 1px; line-height: 1;
    }
    .toast-close-btn:hover { color: #64748b; }
    .toast.success .toast-bar { background: #10b981; }
    .toast.error .toast-bar { background: #ef4444; }
    .toast.info .toast-bar { background: #3b82f6; }
    .toast.warning .toast-bar { background: #f59e0b; }

    /* ============================================================
       ACTION DROPDOWN (General) - header area
    ============================================================ */
    .relative { position: relative; }
    .action-dropdown-menu {
      position: absolute; right: 0; top: calc(100% + 4px);
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      z-index: 300;
      min-width: 160px;
      overflow: hidden;
      display: none;
    }
    .action-dropdown-menu.open { display: block; }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 1200px) {
      .stats-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 900px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .sidebar { transform: translateX(-240px); }
      .sidebar.open { transform: translateX(0); }
      .main-content { margin-left: 0; }
      .header-date-filter { display: none; }
      .user-info-header { display: none; }
    }
    @media (max-width: 600px) {
      .stats-grid { grid-template-columns: 1fr; }
      .action-row { gap: 6px; }
      .page-body { padding: 14px; }
      .top-header { padding: 0 14px; }
      .filter-row-1, .filter-row-2 { flex-direction: column; align-items: flex-start; }
      .form-row { grid-template-columns: 1fr; }
    }

    /* Overlay for mobile sidebar */
    .sidebar-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 199;
    }
    @media (max-width: 900px) {
      .sidebar-overlay.visible { display: block; }
    }

    /* ============================================================
       EMPTY STATE
    ============================================================ */
    .empty-state {
      padding: 50px 20px;
      text-align: center;
      color: #94a3b8;
    }
    .empty-state-icon { font-size: 40px; margin-bottom: 12px; }
    .empty-state-text { font-size: 14px; font-weight: 600; color: #64748b; }
    .empty-state-sub { font-size: 12px; margin-top: 4px; }
  </style>
</head>
<body>

<!-- ============================================================
     SIDEBAR OVERLAY (mobile)
============================================================ -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ============================================================
     SIDEBAR
============================================================ -->
<aside class="sidebar" id="sidebar">

          <?php
      // Dynamically set the page title based on the current
      include 'partials/sidebar.php';
    ?>
</aside>

<!-- ============================================================
     MAIN CONTENT
============================================================ -->
<div class="main-content" id="mainContent">

  <!-- TOP HEADER -->
  <header class="top-header">
          <?php include 'partials/topbar.php'; ?>
  </header>

  <!-- PAGE BODY -->
  <div class="page-body">

    <!-- ACTION BUTTONS ROW -->
    <div class="action-row">
      <button class="btn btn-primary" onclick="openModal()">
        ➕ Generate Pick List
      </button>
      <button class="btn btn-secondary" onclick="printAction()">
        🖨️ Print Pick List
      </button>
      <button class="btn btn-outline-green" onclick="exportAction()">
        ⬇️ Export
      </button>
      <button class="btn btn-secondary" onclick="importAction()" style="margin-left:auto;">
        ⬆️ Import
      </button>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">
      <!-- Card 1 -->
      <div class="stat-card" style="--card-accent:#3b82f6;">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(59,130,246,0.1);">📋</div>
          <div class="stat-trend up">▲ 12%</div>
        </div>
        <div class="stat-number" id="statTotal">142</div>
        <div class="stat-title">Total Pick Lists</div>
        <div class="stat-sub">↗ +18 this week</div>
      </div>
      <!-- Card 2 -->
      <div class="stat-card" style="--card-accent:#f59e0b;">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(245,158,11,0.1);">⏳</div>
          <div class="stat-trend down">▼ 3%</div>
        </div>
        <div class="stat-number">34</div>
        <div class="stat-title">Pending Picking</div>
        <div class="stat-sub">Needs immediate action</div>
      </div>
      <!-- Card 3 -->
      <div class="stat-card" style="--card-accent:#8b5cf6;">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(139,92,246,0.1);">📦</div>
          <div class="stat-trend up">▲ 8%</div>
        </div>
        <div class="stat-number">57</div>
        <div class="stat-title">Packed Orders</div>
        <div class="stat-sub">Ready for dispatch</div>
      </div>
      <!-- Card 4 -->
      <div class="stat-card" style="--card-accent:#10b981;">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(16,185,129,0.1);">🚚</div>
          <div class="stat-trend up">▲ 21%</div>
        </div>
        <div class="stat-number">89</div>
        <div class="stat-title">Shipped</div>
        <div class="stat-sub">Delivered this month</div>
      </div>
      <!-- Card 5 -->
      <div class="stat-card" style="--card-accent:#ef4444;">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(239,68,68,0.1);">📤</div>
          <div class="stat-trend up">▲ 5%</div>
        </div>
        <div class="stat-number">23</div>
        <div class="stat-title">Exported Orders</div>
        <div class="stat-sub">Synced to ERP</div>
      </div>
    </div>

    <!-- FILTER ROW 1: Segment Buttons -->
    <div class="filter-row-1">
      <div class="segment-row" id="segmentRow">
        <button class="segment-btn active" onclick="segmentClick(this)">📄 Packing Slip</button>
        <button class="segment-btn" onclick="segmentClick(this)">🧾 Invoices</button>
        <button class="segment-btn" onclick="segmentClick(this)">📌 Pick List</button>
        <button class="segment-btn" onclick="segmentClick(this)">🔍 Scan N</button>
      </div>
      <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#64748b;">
        <span>Showing</span>
        <select style="border:1px solid #e2e8f0;border-radius:6px;padding:5px 10px;font-size:12px;color:#374151;background:#fff;outline:none;cursor:pointer;" onchange="changeRowsPerPage(this.value)">
          <option value="10">10 rows</option>
          <option value="25">25 rows</option>
          <option value="50">50 rows</option>
        </select>
      </div>
    </div>

    <!-- FILTER ROW 2: Status Tabs + Action Buttons -->
    <div class="filter-row-2">
      <div class="status-tabs-wrapper" id="statusTabs">
        <button class="status-tab active blue" data-status="all" onclick="filterByStatus(this)">All <span style="background:#3b82f6;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:4px;">10</span></button>
        <button class="status-tab" data-status="pending" onclick="filterByStatus(this)">Pending <span style="background:#f59e0b;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:4px;">3</span></button>
        <button class="status-tab" data-status="picking" onclick="filterByStatus(this)">Picking <span style="background:#3b82f6;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:4px;">2</span></button>
        <button class="status-tab" data-status="packed" onclick="filterByStatus(this)">Packed <span style="background:#8b5cf6;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:4px;">3</span></button>
        <button class="status-tab" data-status="shipped" onclick="filterByStatus(this)">Shipped <span style="background:#10b981;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:4px;">2</span></button>
        <button class="status-tab" data-status="order" onclick="filterByStatus(this)">Order</button>
        <button class="status-tab" data-status="fulfillment" onclick="filterByStatus(this)">Fulfillment Status</button>
      </div>

      <div class="filter-row-2-actions">
        <button class="btn btn-secondary" style="padding:7px 12px;font-size:11px;" onclick="importAction()">⬆️ Import</button>
        <button class="btn btn-secondary" style="padding:7px 12px;font-size:11px;" onclick="exportAction()">⬇️ Export</button>
        <div class="relative">
          <button class="btn btn-secondary" style="padding:7px 12px;font-size:11px;" onclick="toggleActionDropdown(event,'headerActionMenu')">
            Actions ▾
          </button>
          <div class="action-dropdown-menu" id="headerActionMenu">
            <button class="dropdown-item" onclick="bulkAction('Mark All as Packed')">📦 Mark All as Packed</button>
            <button class="dropdown-item" onclick="bulkAction('Mark All as Shipped')">🚚 Mark All as Shipped</button>
            <div class="dropdown-divider"></div>
            <button class="dropdown-item" onclick="bulkAction('Delete Selected')">🗑️ Delete Selected</button>
          </div>
        </div>
      </div>
    </div>

    <!-- SEARCH + FILTER BAR -->
    <div class="table-search-bar">
      <div class="table-search-wrap">
        <span class="si">🔍</span>
        <input type="text" id="tableSearchInput"
          placeholder="Search by product, order ID, SKU, barcode, customer..."
          oninput="liveSearch(this.value)" />
      </div>
      <span class="selected-count" id="selectedCount">0 rows selected</span>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">
      <div class="table-header">
        <div>
          <div class="table-title">Pick Lists Overview</div>
          <div class="table-subtitle">Manage and track all warehouse pick list operations</div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <span style="font-size:11px;color:#94a3b8;">Last updated: Just now</span>
          <button class="btn btn-secondary" style="padding:6px 10px;font-size:11px;" onclick="refreshTable()">🔄 Refresh</button>
        </div>
      </div>

      <!-- TABLE SCROLL WRAPPER -->
      <div class="table-scroll">
        <table id="pickTable">
          <thead>
            <tr>
              <th><input type="checkbox" class="cb" id="selectAllCb" onchange="selectAll(this)" title="Select All"/></th>
              <th>Pick List ID</th>
              <th>Product</th>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Warehouse</th>
              <th>Picker</th>
              <th>Status</th>
              <th>Created Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <!-- Rows injected by JS -->
          </tbody>
        </table>
        <div class="empty-state" id="emptyState" style="display:none;">
          <div class="empty-state-icon">📭</div>
          <div class="empty-state-text">No results found</div>
          <div class="empty-state-sub">Try adjusting your search or filter criteria</div>
        </div>
      </div>

      <!-- PAGINATION -->
      <div class="pagination-row">
        <div class="page-info" id="pageInfo">Showing 1–10 of 10 entries</div>
        <div class="pagination">
          <button class="page-btn" id="prevBtn" onclick="changePage(-1)" disabled>‹</button>
          <button class="page-btn active" onclick="setPage(1,this)" id="pg1">1</button>
          <button class="page-btn" onclick="setPage(2,this)" id="pg2">2</button>
          <button class="page-btn" onclick="setPage(3,this)" id="pg3">3</button>
          <button class="page-btn" id="nextBtn" onclick="changePage(1)">›</button>
        </div>
      </div>
    </div>

  </div><!-- /page-body -->
</div><!-- /main-content -->

<!-- ============================================================
     GENERATE PICK LIST MODAL
============================================================ -->
<div class="modal-overlay" id="generateModal" onclick="closeModalOutside(event)">
  <div class="modal-box">
    <div class="modal-header">
      <div>
        <div class="modal-title">📌 Generate Pick List</div>
        <div class="modal-subtitle">Create a new pick list for warehouse operations</div>
      </div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label class="form-label">Pick List Title <span>*</span></label>
        <input type="text" class="form-input" id="modalTitle" placeholder="e.g. Morning Batch — Zone A" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Warehouse <span>*</span></label>
          <select class="form-select" id="modalWarehouse">
            <option value="">Select Warehouse</option>
            <option>WH-01 Main Depot</option>
            <option>WH-02 North Hub</option>
            <option>WH-03 South Wing</option>
            <option>WH-04 East Zone</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Assign Picker <span>*</span></label>
          <select class="form-select" id="modalPicker">
            <option value="">Select Picker</option>
            <option>John Martinez</option>
            <option>Sarah Chen</option>
            <option>Mike Johnson</option>
            <option>Emma Davis</option>
            <option>Tom Harris</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Order Range From</label>
          <input type="text" class="form-input" placeholder="e.g. ORD-1001" />
        </div>
        <div class="form-group">
          <label class="form-label">Order Range To</label>
          <input type="text" class="form-input" placeholder="e.g. ORD-1050" />
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Batch / Zone</label>
        <input type="text" class="form-input" placeholder="e.g. Zone A — Morning Run" />
      </div>
      <div class="form-group">
        <label class="form-label">Notes</label>
        <textarea class="form-textarea" placeholder="Add any special instructions or notes for the picker..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="generatePickList()">📌 Generate Pick List</button>
    </div>
  </div>
</div>

<!-- ============================================================
     TOAST CONTAINER
============================================================ -->
<div class="toast-container" id="toastContainer"></div>

<!-- ============================================================
     JAVASCRIPT
============================================================ -->
<script>
  /* ============================================================
     DATA: Demo pick list rows
  ============================================================ */
  const pickListData = [
    {
      id: 'PL-2401',
      product: 'Wireless Headphones Pro',
      sku: 'SKU-WHP-001',
      image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=80&h=80&fit=crop',
      orderId: 'ORD-10041',
      customer: { name: 'James Anderson', email: 'james@example.com', avatar: '#3b82f6', initials: 'JA' },
      warehouse: 'WH-01 Main',
      picker: 'John Martinez',
      status: 'pending',
      date: 'Jan 15, 2025', time: '09:32 AM'
    },
    {
      id: 'PL-2402',
      product: 'Smart Watch Series X',
      sku: 'SKU-SWX-002',
      image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=80&h=80&fit=crop',
      orderId: 'ORD-10042',
      customer: { name: 'Emily Carter', email: 'emily@example.com', avatar: '#8b5cf6', initials: 'EC' },
      warehouse: 'WH-02 North',
      picker: 'Sarah Chen',
      status: 'picking',
      date: 'Jan 15, 2025', time: '10:15 AM'
    },
    {
      id: 'PL-2403',
      product: 'Running Shoes Nike Air',
      sku: 'SKU-RNA-003',
      image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=80&h=80&fit=crop',
      orderId: 'ORD-10043',
      customer: { name: 'Michael Torres', email: 'mtorres@example.com', avatar: '#10b981', initials: 'MT' },
      warehouse: 'WH-01 Main',
      picker: 'Mike Johnson',
      status: 'packed',
      date: 'Jan 14, 2025', time: '02:45 PM'
    },
    {
      id: 'PL-2404',
      product: 'Laptop Stand Aluminum',
      sku: 'SKU-LSA-004',
      image: 'https://images.unsplash.com/photo-1611186871525-31e5f1e5f1e5?w=80&h=80&fit=crop',
      orderId: 'ORD-10044',
      customer: { name: 'Sophia Lee', email: 'sophia@example.com', avatar: '#ef4444', initials: 'SL' },
      warehouse: 'WH-03 South',
      picker: 'Emma Davis',
      status: 'shipped',
      date: 'Jan 14, 2025', time: '11:00 AM'
    },
    {
      id: 'PL-2405',
      product: 'Coffee Maker Deluxe',
      sku: 'SKU-CMD-005',
      image: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=80&h=80&fit=crop',
      orderId: 'ORD-10045',
      customer: { name: 'David Kim', email: 'dkim@example.com', avatar: '#f59e0b', initials: 'DK' },
      warehouse: 'WH-02 North',
      picker: 'Tom Harris',
      status: 'pending',
      date: 'Jan 13, 2025', time: '08:20 AM'
    },
    {
      id: 'PL-2406',
      product: 'Yoga Mat Premium',
      sku: 'SKU-YMP-006',
      image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=80&h=80&fit=crop',
      orderId: 'ORD-10046',
      customer: { name: 'Rachel Green', email: 'rachel@example.com', avatar: '#06b6d4', initials: 'RG' },
      warehouse: 'WH-04 East',
      picker: 'John Martinez',
      status: 'picking',
      date: 'Jan 13, 2025', time: '03:10 PM'
    },
    {
      id: 'PL-2407',
      product: 'Backpack Travel Pro',
      sku: 'SKU-BTP-007',
      image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=80&h=80&fit=crop',
      orderId: 'ORD-10047',
      customer: { name: 'Kevin Park', email: 'kevin@example.com', avatar: '#ec4899', initials: 'KP' },
      warehouse: 'WH-01 Main',
      picker: 'Sarah Chen',
      status: 'packed',
      date: 'Jan 12, 2025', time: '01:30 PM'
    },
    {
      id: 'PL-2408',
      product: 'Sunglasses Aviator',
      sku: 'SKU-SAV-008',
      image: 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=80&h=80&fit=crop',
      orderId: 'ORD-10048',
      customer: { name: 'Olivia Brown', email: 'olivia@example.com', avatar: '#84cc16', initials: 'OB' },
      warehouse: 'WH-02 North',
      picker: 'Mike Johnson',
      status: 'shipped',
      date: 'Jan 12, 2025', time: '04:55 PM'
    },
    {
      id: 'PL-2409',
      product: 'Mechanical Keyboard RGB',
      sku: 'SKU-MKR-009',
      image: 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=80&h=80&fit=crop',
      orderId: 'ORD-10049',
      customer: { name: 'Nathan White', email: 'nwhite@example.com', avatar: '#6366f1', initials: 'NW' },
      warehouse: 'WH-03 South',
      picker: 'Emma Davis',
      status: 'pending',
      date: 'Jan 11, 2025', time: '07:45 AM'
    },
    {
      id: 'PL-2410',
      product: 'Water Bottle Insulated',
      sku: 'SKU-WBI-010',
      image: 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=80&h=80&fit=crop',
      orderId: 'ORD-10050',
      customer: { name: 'Lisa Morgan', email: 'lmorgan@example.com', avatar: '#f43f5e', initials: 'LM' },
      warehouse: 'WH-04 East',
      picker: 'Tom Harris',
      status: 'packed',
      date: 'Jan 11, 2025', time: '12:20 PM'
    }
  ];

  /* ============================================================
     STATE
  ============================================================ */
  let currentStatus = 'all';
  let currentSearch = '';
  let currentPage = 1;
  let selectedRows = new Set();
  let tableData = [...pickListData]; // mutable copy

  /* ============================================================
     RENDER TABLE
  ============================================================ */
  function renderTable() {
    const tbody = document.getElementById('tableBody');
    const emptyState = document.getElementById('emptyState');

    // Filter by status
    let filtered = tableData.filter(row => {
      const matchStatus = currentStatus === 'all' || currentStatus === 'order' || currentStatus === 'fulfillment'
        ? true
        : row.status === currentStatus;

      // Search
      const q = currentSearch.toLowerCase();
      const matchSearch = q === '' || [
        row.id, row.product, row.sku, row.orderId,
        row.customer.name, row.customer.email, row.warehouse, row.picker
      ].some(f => f.toLowerCase().includes(q));

      return matchStatus && matchSearch;
    });

    if (filtered.length === 0) {
      tbody.innerHTML = '';
      emptyState.style.display = 'block';
      document.getElementById('pageInfo').textContent = 'No entries found';
      return;
    }
    emptyState.style.display = 'none';
    document.getElementById('pageInfo').textContent = `Showing 1–${filtered.length} of ${filtered.length} entries`;

    tbody.innerHTML = filtered.map(row => buildRow(row)).join('');
  }

  function buildRow(row) {
    const checked = selectedRows.has(row.id) ? 'checked' : '';
    const statusClass = row.status; // pending | picking | packed | shipped
    const statusLabel = row.status.charAt(0).toUpperCase() + row.status.slice(1);

    return `
      <tr data-id="${row.id}" data-status="${row.status}" class="${selectedRows.has(row.id) ? 'selected' : ''}"
          data-product="${row.product}" data-sku="${row.sku}"
          data-order="${row.orderId}" data-customer="${row.customer.name}"
          data-warehouse="${row.warehouse}" data-picker="${row.picker}">
        <td><input type="checkbox" class="cb row-cb" ${checked} onchange="toggleRow('${row.id}',this)" /></td>
        <td><span class="pick-id">${row.id}</span></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px;">
            <img src="${row.image}" alt="${row.product}" class="prod-thumb"
                 onerror="this.src='https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=80&h=80&fit=crop'" />
            <div>
              <div style="font-weight:600;color:#1e293b;font-size:12px;">${row.product}</div>
              <div style="font-size:10px;color:#94a3b8;font-family:'Courier New',monospace;">${row.sku}</div>
            </div>
          </div>
        </td>
        <td><span class="order-id">${row.orderId}</span></td>
        <td>
          <div class="customer-cell">
            <div class="cust-avatar" style="background:${row.customer.avatar};">${row.customer.initials}</div>
            <div>
              <div class="cust-name">${row.customer.name}</div>
              <div class="cust-email">${row.customer.email}</div>
            </div>
          </div>
        </td>
        <td><span class="warehouse-badge">🏭 ${row.warehouse}</span></td>
        <td>
          <div class="picker-cell">
            <div class="picker-dot"></div>
            <span style="font-size:12px;color:#374151;font-weight:500;">${row.picker}</span>
          </div>
        </td>
        <td><span class="status-badge ${statusClass}" id="status-${row.id}">${statusLabel}</span></td>
        <td>
          <div class="date-cell">
            ${row.date}
            <span class="time">${row.time}</span>
          </div>
        </td>
        <td>
          <div class="action-wrap">
            <button class="action-btn" onclick="toggleRowDropdown(event,'dd-${row.id}')">
              Actions ▾
            </button>
            <div class="dropdown-menu" id="dd-${row.id}">
              <button class="dropdown-item" onclick="rowAction('view','${row.id}')">
                <span class="di-icon">👁️</span> View Pick List
              </button>
              <button class="dropdown-item" onclick="rowAction('print','${row.id}')">
                <span class="di-icon">🖨️</span> Print Pick List
              </button>
              <button class="dropdown-item" onclick="rowAction('packing','${row.id}')">
                <span class="di-icon">📄</span> Generate Packing Slip
              </button>
              <div class="dropdown-divider"></div>
              <button class="dropdown-item success" onclick="rowAction('packed','${row.id}')">
                <span class="di-icon">📦</span> Mark as Packed
              </button>
              <button class="dropdown-item success" onclick="rowAction('shipped','${row.id}')">
                <span class="di-icon">🚚</span> Mark as Shipped
              </button>
              <div class="dropdown-divider"></div>
              <button class="dropdown-item" onclick="rowAction('invoice','${row.id}')">
                <span class="di-icon">🧾</span> Download Invoice
              </button>
            </div>
          </div>
        </td>
      </tr>
    `;
  }

  /* ============================================================
     ROW ACTIONS
  ============================================================ */
  function rowAction(action, id) {
    closeAllDropdowns();
    const row = tableData.find(r => r.id === id);
    if (!row) return;

    switch (action) {
      case 'view':
        showToast('info', 'View Pick List', `Opening pick list ${id} for ${row.product}`);
        break;
      case 'print':
        showToast('info', 'Print Pick List', `Sending ${id} to printer queue...`);
        break;
      case 'packing':
        showToast('info', 'Packing Slip', `Generating packing slip for ${id}`);
        break;
      case 'packed':
        updateRowStatus(id, 'packed');
        showToast('success', 'Status Updated', `${id} marked as Packed ✔`);
        break;
      case 'shipped':
        updateRowStatus(id, 'shipped');
        showToast('success', 'Status Updated', `${id} marked as Shipped 🚚`);
        break;
      case 'invoice':
        showToast('success', 'Invoice Downloaded', `Invoice for ${id} downloaded successfully`);
        break;
    }
  }

  function updateRowStatus(id, newStatus) {
    // Update data source
    const row = tableData.find(r => r.id === id);
    if (row) row.status = newStatus;
    // Update DOM directly for immediate feedback
    const statusEl = document.getElementById('status-' + id);
    if (statusEl) {
      statusEl.className = 'status-badge ' + newStatus;
      statusEl.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
    }
    const tr = document.querySelector(`tr[data-id="${id}"]`);
    if (tr) tr.dataset.status = newStatus;
  }

  /* ============================================================
     SIDEBAR TOGGLE
  ============================================================ */
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const overlay = document.getElementById('sidebarOverlay');
    const isMobile = window.innerWidth <= 900;
    if (isMobile) {
      sidebar.classList.toggle('open');
      overlay.classList.toggle('visible');
    } else {
      if (sidebar.classList.contains('collapsed')) {
        sidebar.classList.remove('collapsed');
        main.classList.remove('expanded');
      } else {
        sidebar.classList.add('collapsed');
        main.classList.add('expanded');
      }
    }
  }
  function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('visible');
  }

  /* ============================================================
     NAV ITEM CLICK
  ============================================================ */
  function navClick(el) {
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    el.classList.add('active');
  }

  /* ============================================================
     SEGMENT FILTER BUTTONS
  ============================================================ */
  function segmentClick(btn) {
    document.querySelectorAll('.segment-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    showToast('info', 'Filter Applied', `Viewing: ${btn.textContent.trim()}`);
  }

  /* ============================================================
     STATUS TABS FILTER
  ============================================================ */
  function filterByStatus(btn) {
    document.querySelectorAll('.status-tab').forEach(t => {
      t.classList.remove('active', 'blue');
    });
    btn.classList.add('active', 'blue');
    currentStatus = btn.dataset.status;
    renderTable();
  }

  /* ============================================================
     LIVE SEARCH
  ============================================================ */
  function liveSearch(val) {
    currentSearch = val;
    renderTable();
  }
  function headerSearch(val) {
    // Sync with table search
    document.getElementById('tableSearchInput').value = val;
    currentSearch = val;
    renderTable();
  }

  /* ============================================================
     CHECKBOXES
  ============================================================ */
  function selectAll(cb) {
    const rows = document.querySelectorAll('.row-cb');
    rows.forEach(r => {
      r.checked = cb.checked;
      const id = r.closest('tr').dataset.id;
      if (cb.checked) selectedRows.add(id);
      else selectedRows.delete(id);
      r.closest('tr').classList.toggle('selected', cb.checked);
    });
    updateSelectedCount();
  }

  function toggleRow(id, cb) {
    if (cb.checked) {
      selectedRows.add(id);
      cb.closest('tr').classList.add('selected');
    } else {
      selectedRows.delete(id);
      cb.closest('tr').classList.remove('selected');
      document.getElementById('selectAllCb').checked = false;
    }
    updateSelectedCount();
  }

  function updateSelectedCount() {
    const el = document.getElementById('selectedCount');
    const count = selectedRows.size;
    if (count > 0) {
      el.textContent = `${count} row${count > 1 ? 's' : ''} selected`;
      el.classList.add('visible');
    } else {
      el.classList.remove('visible');
    }
  }

  /* ============================================================
     DROPDOWN MENUS
  ============================================================ */
  function toggleRowDropdown(event, id) {
    event.stopPropagation();
    const menu = document.getElementById(id);
    const isOpen = menu.classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) menu.classList.add('open');
  }

  function toggleActionDropdown(event, id) {
    event.stopPropagation();
    const menu = document.getElementById(id);
    const isOpen = menu.classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) menu.classList.add('open');
  }

  function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu, .action-dropdown-menu').forEach(m => m.classList.remove('open'));
  }

  // Close on outside click
  document.addEventListener('click', function() {
    closeAllDropdowns();
  });

  /* ============================================================
     BULK ACTIONS
  ============================================================ */
  function bulkAction(action) {
    closeAllDropdowns();
    if (selectedRows.size === 0) {
      showToast('warning', 'No Selection', 'Please select at least one row first');
      return;
    }
    if (action === 'Mark All as Packed') {
      selectedRows.forEach(id => updateRowStatus(id, 'packed'));
      showToast('success', 'Bulk Update', `${selectedRows.size} items marked as Packed`);
    } else if (action === 'Mark All as Shipped') {
      selectedRows.forEach(id => updateRowStatus(id, 'shipped'));
      showToast('success', 'Bulk Update', `${selectedRows.size} items marked as Shipped`);
    } else if (action === 'Delete Selected') {
      showToast('warning', 'Delete Action', `Would delete ${selectedRows.size} items (demo mode)`);
    }
  }

  /* ============================================================
     MODAL
  ============================================================ */
  function openModal() {
    document.getElementById('generateModal').classList.add('open');
  }
  function closeModal() {
    document.getElementById('generateModal').classList.remove('open');
  }
  function closeModalOutside(e) {
    if (e.target === document.getElementById('generateModal')) closeModal();
  }

  function generatePickList() {
    const title = document.getElementById('modalTitle').value.trim();
    const warehouse = document.getElementById('modalWarehouse').value;
    const picker = document.getElementById('modalPicker').value;

    if (!title) {
      showToast('error', 'Validation Error', 'Pick List Title is required');
      return;
    }
    if (!warehouse) {
      showToast('error', 'Validation Error', 'Please select a Warehouse');
      return;
    }
    if (!picker) {
      showToast('error', 'Validation Error', 'Please assign a Picker');
      return;
    }

    // Generate a new row
    const newId = 'PL-' + (2400 + tableData.length + 1);
    const avatarColors = ['#3b82f6','#8b5cf6','#10b981','#ef4444','#f59e0b','#06b6d4'];
    const newRow = {
      id: newId,
      product: 'New Product Item',
      sku: 'SKU-NEW-' + String(tableData.length + 1).padStart(3,'0'),
      image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=80&h=80&fit=crop',
      orderId: 'ORD-' + (10050 + tableData.length + 1),
      customer: { name: 'New Customer', email: 'new@example.com', avatar: avatarColors[tableData.length % avatarColors.length], initials: 'NC' },
      warehouse: warehouse.replace('WH-01 Main Depot', 'WH-01 Main').replace('WH-02 North Hub', 'WH-02 North').replace('WH-03 South Wing', 'WH-03 South').replace('WH-04 East Zone', 'WH-04 East'),
      picker: picker,
      status: 'pending',
      date: new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
      time: new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
    };
    tableData.unshift(newRow);

    // Update stat card
    const totalEl = document.getElementById('statTotal');
    totalEl.textContent = parseInt(totalEl.textContent) + 1;

    closeModal();
    currentStatus = 'all';
    document.querySelectorAll('.status-tab').forEach(t => { t.classList.remove('active','blue'); });
    document.querySelector('.status-tab[data-status="all"]').classList.add('active','blue');
    renderTable();
    showToast('success', 'Pick List Generated!', `${newId} — "${title}" created successfully`);

    // Reset form
    document.getElementById('modalTitle').value = '';
    document.getElementById('modalWarehouse').value = '';
    document.getElementById('modalPicker').value = '';
  }

  /* ============================================================
     BUTTON ACTIONS
  ============================================================ */
  function printAction() {
    showToast('info', 'Print Queue', 'Pick list sent to printer queue...');
  }
  function exportAction() {
    showToast('success', 'Export Started', 'Generating CSV export, download will begin shortly');
  }
  function importAction() {
    showToast('info', 'Import', 'Import wizard coming soon — upload your CSV file');
  }
  function refreshTable() {
    renderTable();
    showToast('success', 'Refreshed', 'Table data refreshed successfully');
  }
  function changeRowsPerPage(val) {
    showToast('info', 'Rows Per Page', `Showing ${val} rows per page`);
  }

  /* ============================================================
     PAGINATION
  ============================================================ */
  let activePage = 1;
  function setPage(num, btn) {
    activePage = num;
    document.querySelectorAll('.page-btn').forEach(b => {
      if (!['prevBtn','nextBtn'].includes(b.id)) b.classList.remove('active');
    });
    btn.classList.add('active');
    document.getElementById('prevBtn').disabled = num === 1;
    document.getElementById('nextBtn').disabled = num === 3;
    showToast('info', 'Page Navigation', `Navigated to page ${num}`);
  }
  function changePage(dir) {
    const newPage = activePage + dir;
    if (newPage < 1 || newPage > 3) return;
    const btn = document.getElementById('pg' + newPage);
    setPage(newPage, btn);
  }

  /* ============================================================
     TOAST NOTIFICATION SYSTEM
  ============================================================ */
  const toastIcons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };

  function showToast(type, title, message, duration = 4000) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
      <div class="toast-bar"></div>
      <div class="toast-icon">${toastIcons[type] || 'ℹ️'}</div>
      <div class="toast-content">
        <div class="toast-title">${title}</div>
        <div class="toast-msg">${message}</div>
      </div>
      <button class="toast-close-btn" onclick="removeToast(this.parentElement)">✕</button>
    `;
    container.appendChild(toast);
    // Auto remove
    setTimeout(() => removeToast(toast), duration);
  }

  function removeToast(toast) {
    if (!toast || toast.classList.contains('removing')) return;
    toast.classList.add('removing');
    setTimeout(() => { if (toast.parentElement) toast.parentElement.removeChild(toast); }, 300);
  }

  /* ============================================================
     INIT
  ============================================================ */
  document.addEventListener('DOMContentLoaded', function () {
    renderTable();
    // Welcome toast
    setTimeout(() => {
      showToast('success', 'Dashboard Ready', 'Welcome back, Alex! You have 3 pending pick lists.');
    }, 600);
  });
</script>
</body>
</html>
