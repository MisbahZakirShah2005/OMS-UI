<!DOCTYPE html>
<html lang="en">

<head>
  <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin — Packing List</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/packlist.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

  <style>
    /* =========================================================
       NEW PACKING MODAL UI
    ========================================================= */
    .modal-overlay{
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.38);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      opacity: 0;
      visibility: hidden;
      transition: all .25s ease;
      z-index: 9999;
    }

    .modal-overlay.open{
      opacity: 1;
      visibility: visible;
    }

    .packing-modal{
      width: 100%;
      max-width: 720px;
      background: #fff;
      border-radius: 26px;
      box-shadow: 0 30px 90px rgba(15, 23, 42, 0.25);
      overflow: hidden;
      transform: translateY(18px) scale(.98);
      transition: all .28s ease;
    }

    .modal-overlay.open .packing-modal{
      transform: translateY(0) scale(1);
    }

    .packing-modal-head{
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 24px 28px;
      border-bottom: 1px solid #edf1f7;
    }

    .packing-modal-title{
      margin: 0;
      font-size: 20px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -.3px;
    }

    .packing-close-btn{
      width: 42px;
      height: 42px;
      border: 0;
      background: #f3f6fb;
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #667085;
      transition: all .2s ease;
    }

    .packing-close-btn:hover{
      background: #e9eef7;
      color: #111827;
    }

    .packing-modal-body{
      padding: 24px 28px 18px;
    }

    .packing-form-grid{
      display: grid;
      grid-template-columns: 1fr;
      gap: 22px;
    }

    .packing-form-group{
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .packing-form-group.full{
      grid-column: 1 / -1;
    }

    .packing-label{
      font-size: 15px;
      font-weight: 700;
      color: #1f2937;
      line-height: 1.2;
    }

    .req{
      color: #ef4444;
    }

    .packing-control{
      width: 100%;
      height: 56px;
      border: 1.5px solid #dbe3ef;
      border-radius: 16px;
      padding: 0 16px;
      background: #fff;
      font-size: 16px;
      color: #111827;
      outline: none;
      transition: all .2s ease;
      box-sizing: border-box;
    }

    .packing-control::placeholder{
      color: #98a2b3;
    }

    .packing-control:focus{
      border-color: #4f6ef7;
      box-shadow: 0 0 0 4px rgba(79, 110, 247, .10);
    }

    .select-wrap{
      position: relative;
    }

    .select-wrap select{
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      padding-right: 48px;
    }

    .field-icon.right{
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: #667085;
      pointer-events: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .input-icon-wrap{
      position: relative;
    }

    .input-icon-wrap .packing-control{
      padding-right: 66px;
    }

    .inline-search-btn{
      position: absolute;
      top: 50%;
      right: 0;
      transform: translateY(-50%);
      width: 58px;
      height: 56px;
      border: 0;
      border-left: 1px solid #dbe3ef;
      background: transparent;
      color: #111827;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 0 16px 16px 0;
      cursor: pointer;
    }

    .inline-search-btn:hover{
      background: #f8fafc;
    }

    .packing-textarea{
      min-height: 124px;
      height: 124px;
      resize: vertical;
      padding: 16px;
      line-height: 1.5;
    }

    .packing-modal-foot{
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 12px;
      padding: 20px 28px 26px;
      border-top: 1px solid #edf1f7;
    }

    .packing-cancel-btn{
      min-width: 110px;
      height: 48px;
      border-radius: 14px;
      font-weight: 700;
    }

    .packing-create-btn{
      min-width: 210px;
      height: 48px;
      border-radius: 14px;
      font-weight: 700;
      box-shadow: 0 10px 25px rgba(79, 110, 247, .18);
    }

    .field-error{
      border-color: #ef4444 !important;
      box-shadow: 0 0 0 4px rgba(239, 68, 68, .08) !important;
    }

    @media (max-width: 768px){
      .modal-overlay{
        padding: 14px;
        align-items: flex-start;
        overflow-y: auto;
      }

      .packing-modal{
        margin-top: 24px;
        max-width: 100%;
        border-radius: 20px;
      }

      .packing-modal-head,
      .packing-modal-body,
      .packing-modal-foot{
        padding-left: 18px;
        padding-right: 18px;
      }

      .packing-modal-foot{
        flex-direction: column-reverse;
        align-items: stretch;
      }

      .packing-cancel-btn,
      .packing-create-btn{
        width: 100%;
        min-width: 100%;
      }
    }
  </style>
</head>
<body>

<!-- ================================================================
     SIDEBAR OVERLAY (mobile)
================================================================ -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ================================================================
     SIDEBAR
================================================================ -->
<aside class="sidebar" id="sidebar">
  <?php include 'partials/sidebar.php'; ?>
</aside>

<!-- ================================================================
     MAIN WRAPPER
================================================================ -->
<div class="main-wrapper">

  <!-- HEADER -->
  <header class="header">
    <main class="main">
      <header class="topbar">
        <header class="top-header">
          <?php include 'partials/topbar.php'; ?>
        </header>
      </header>
    </main>
  </header>

  <!-- MAIN CONTENT -->
  <main class="content">

    <!-- ACTION BAR -->
    <div class="action-bar">
      <button class="btn btn-outline" id="exportBtn">
        <span class="material-symbols-rounded">upload</span>
        Export
      </button>
      <button class="btn btn-outline" id="importBtn">
        <span class="material-symbols-rounded">download</span>
        Import
      </button>
      <button class="btn btn-primary" id="openModalBtn">
        <span class="material-symbols-rounded">add</span>
        Create Packing List
      </button>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">

      <div class="stat-card">
        <div class="stat-icon-wrap blue">
          <span class="material-symbols-rounded">package_2</span>
        </div>
        <div class="stat-info">
          <div class="stat-value" data-target="248">0</div>
          <div class="stat-label">Total Packing Lists</div>
          <div class="stat-trend up">
            <span class="material-symbols-rounded">trending_up</span>
            12.4% this month
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrap green">
          <span class="material-symbols-rounded">check_circle</span>
        </div>
        <div class="stat-info">
          <div class="stat-value" data-target="183">0</div>
          <div class="stat-label">Packed Orders</div>
          <div class="stat-trend up">
            <span class="material-symbols-rounded">trending_up</span>
            8.7% this month
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrap orange">
          <span class="material-symbols-rounded">hourglass_top</span>
        </div>
        <div class="stat-info">
          <div class="stat-value" data-target="41">0</div>
          <div class="stat-label">Pending Items</div>
          <div class="stat-trend down">
            <span class="material-symbols-rounded">trending_down</span>
            3.2% this month
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrap purple">
          <span class="material-symbols-rounded">ads_click</span>
        </div>
        <div class="stat-info">
          <div class="stat-value" data-target="1620">0</div>
          <div class="stat-label">Picked Items</div>
          <div class="stat-trend up">
            <span class="material-symbols-rounded">trending_up</span>
            21.0% this month
          </div>
        </div>
      </div>

    </div>

    <!-- TABLE CARD -->
    <div class="table-card">

      <div class="table-header">
        <div class="table-title">Packing List Overview</div>

        <div class="table-controls">
          <div class="view-toggle">
            <button class="view-btn active" id="listViewBtn">
              <span class="material-symbols-rounded">view_list</span> List
            </button>
            <button class="view-btn" id="gridViewBtn">
              <span class="material-symbols-rounded">grid_view</span> Grid
            </button>
          </div>

          <select class="filter-select" id="statusFilter">
            <option value="">All Status</option>
            <option value="packed">Packed</option>
            <option value="pending">Pending</option>
            <option value="in-progress">In Progress</option>
          </select>

          <div class="table-search-wrap">
            <span class="ts-icon"><span class="material-symbols-rounded">search</span></span>
            <input type="text" placeholder="Search…" id="tableSearch" />
          </div>
        </div>
      </div>

      <div class="table-wrap">
        <table id="mainTable">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAll" /></th>
              <th class="sortable">Packing List # <span class="sort-icon"><span class="material-symbols-rounded">unfold_more</span></span></th>
              <th class="sortable">Order ID <span class="sort-icon"><span class="material-symbols-rounded">unfold_more</span></span></th>
              <th>Warehouse</th>
              <th class="sortable">Items <span class="sort-icon"><span class="material-symbols-rounded">unfold_more</span></span></th>
              <th>Picker Name</th>
              <th class="sortable">Packed At <span class="sort-icon"><span class="material-symbols-rounded">unfold_more</span></span></th>
              <th>Status</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <!-- Rows injected by JS -->
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        <div class="table-info" id="tableInfo">Showing 1–8 of 24 results</div>
        <div class="pagination">
          <button class="page-btn" id="prevPage" disabled>
            <span class="material-symbols-rounded">chevron_left</span>
          </button>
          <button class="page-btn active" data-page="1">1</button>
          <button class="page-btn" data-page="2">2</button>
          <button class="page-btn" data-page="3">3</button>
          <button class="page-btn" id="nextPage">
            <span class="material-symbols-rounded">chevron_right</span>
          </button>
        </div>
      </div>

    </div>

  </main>
</div>

<!-- ================================================================
     MODAL OVERLAY
================================================================ -->
<div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="packing-modal" id="modal">

    <div class="packing-modal-head">
      <div>
        <h2 class="packing-modal-title" id="modalTitle">New Packing List</h2>
      </div>
      <button class="packing-close-btn" id="modalClose" aria-label="Close modal" type="button">
        <span class="material-symbols-rounded">close</span>
      </button>
    </div>

    <div class="packing-modal-body">
      <form id="packingForm" novalidate>
        <div class="packing-form-grid">

          <div class="packing-form-group full">
            <label class="packing-label" for="fieldWarehouse">
              Warehouse <span class="req">*</span>
            </label>
            <div class="select-wrap">
              <select id="fieldWarehouse" class="packing-control">
                <option value="">Select Warehouse</option>
                <option value="Warehouse A">Warehouse A</option>
                <option value="Warehouse B">Warehouse B</option>
                <option value="Warehouse C">Warehouse C</option>
                <option value="Warehouse D">Warehouse D</option>
                <option value="Warehouse E">Warehouse E</option>
              </select>
              <span class="field-icon right">
                <span class="material-symbols-rounded">expand_more</span>
              </span>
            </div>
          </div>

          <div class="packing-form-group full">
            <label class="packing-label" for="fieldOrderId">
              Order Number <span class="req">*</span>
            </label>
            <div class="input-icon-wrap">
              <input
                type="text"
                id="fieldOrderId"
                class="packing-control"
                placeholder="Order Number"
              />
              <button type="button" class="inline-search-btn" id="searchOrderBtn" tabindex="-1">
                <span class="material-symbols-rounded">search</span>
              </button>
            </div>
          </div>

          <div class="packing-form-group full">
            <label class="packing-label" for="fieldPicker">
              Picker Name <span class="req">*</span>
            </label>
            <div class="select-wrap">
              <select id="fieldPicker" class="packing-control">
                <option value="">Select Picker</option>
                <option value="James Miller">James Miller</option>
                <option value="Emily Chen">Emily Chen</option>
                <option value="Robert Davis">Robert Davis</option>
                <option value="Anna Williams">Anna Williams</option>
                <option value="Carlos Reyes">Carlos Reyes</option>
                <option value="Linda Kim">Linda Kim</option>
                <option value="Tom Bradley">Tom Bradley</option>
                <option value="Mia Foster">Mia Foster</option>
              </select>
              <span class="field-icon right">
                <span class="material-symbols-rounded">expand_more</span>
              </span>
            </div>
          </div>

          <div class="packing-form-group full">
            <label class="packing-label" for="fieldWhatToPack">
              What to Pack <span class="req">*</span>
            </label>
            <textarea
              id="fieldWhatToPack"
              class="packing-control packing-textarea"
              placeholder="List the items to be included in the packing list..."
            ></textarea>
          </div>

          <input type="hidden" id="fieldPlId" value="">
        </div>
      </form>
    </div>

    <div class="packing-modal-foot">
      <button class="btn btn-ghost packing-cancel-btn" id="cancelBtn" type="button">Cancel</button>
      <button class="btn btn-primary packing-create-btn" id="createBtn" type="button">
        Create Packing List
      </button>
    </div>

  </div>
</div>

<!-- ================================================================
     TOAST
================================================================ -->
<div class="toast" id="toast"></div>

<!-- ================================================================
     JAVASCRIPT
================================================================ -->
<script>
  const PACKING_DATA = [
    { id: 'PL-20250001', orderId: 'ORD-100124', warehouse: 'Warehouse A', items: 18, picker: 'James Miller', packedAt: '2025-06-01 09:14', status: 'packed', whatToPack: 'Item A\nItem B' },
    { id: 'PL-20250002', orderId: 'ORD-100125', warehouse: 'Warehouse B', items: 7, picker: 'Emily Chen', packedAt: '2025-06-01 10:32', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250003', orderId: 'ORD-100126', warehouse: 'Warehouse C', items: 24, picker: 'Robert Davis', packedAt: '2025-06-02 08:05', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250004', orderId: 'ORD-100127', warehouse: 'Warehouse A', items: 11, picker: 'Anna Williams', packedAt: '2025-06-02 11:48', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250005', orderId: 'ORD-100128', warehouse: 'Warehouse D', items: 5, picker: 'Carlos Reyes', packedAt: '2025-06-03 14:20', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250006', orderId: 'ORD-100129', warehouse: 'Warehouse B', items: 33, picker: 'Linda Kim', packedAt: '2025-06-03 15:55', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250007', orderId: 'ORD-100130', warehouse: 'Warehouse E', items: 9, picker: 'Tom Bradley', packedAt: '2025-06-04 09:10', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250008', orderId: 'ORD-100131', warehouse: 'Warehouse C', items: 14, picker: 'Mia Foster', packedAt: '2025-06-04 13:42', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250009', orderId: 'ORD-100132', warehouse: 'Warehouse A', items: 22, picker: 'James Miller', packedAt: '2025-06-05 08:30', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250010', orderId: 'ORD-100133', warehouse: 'Warehouse B', items: 6, picker: 'Emily Chen', packedAt: '2025-06-05 12:15', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250011', orderId: 'ORD-100134', warehouse: 'Warehouse D', items: 15, picker: 'Robert Davis', packedAt: '2025-06-06 09:00', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250012', orderId: 'ORD-100135', warehouse: 'Warehouse C', items: 8, picker: 'Anna Williams', packedAt: '2025-06-06 16:20', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250013', orderId: 'ORD-100136', warehouse: 'Warehouse A', items: 27, picker: 'Carlos Reyes', packedAt: '2025-06-07 10:05', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250014', orderId: 'ORD-100137', warehouse: 'Warehouse E', items: 19, picker: 'Linda Kim', packedAt: '2025-06-07 14:50', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250015', orderId: 'ORD-100138', warehouse: 'Warehouse B', items: 3, picker: 'Tom Bradley', packedAt: '2025-06-08 08:45', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250016', orderId: 'ORD-100139', warehouse: 'Warehouse A', items: 41, picker: 'Mia Foster', packedAt: '2025-06-08 11:30', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250017', orderId: 'ORD-100140', warehouse: 'Warehouse D', items: 10, picker: 'James Miller', packedAt: '2025-06-09 09:55', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250018', orderId: 'ORD-100141', warehouse: 'Warehouse C', items: 16, picker: 'Emily Chen', packedAt: '2025-06-09 13:10', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250019', orderId: 'ORD-100142', warehouse: 'Warehouse B', items: 2, picker: 'Robert Davis', packedAt: '2025-06-10 10:20', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250020', orderId: 'ORD-100143', warehouse: 'Warehouse E', items: 30, picker: 'Anna Williams', packedAt: '2025-06-10 15:00', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250021', orderId: 'ORD-100144', warehouse: 'Warehouse A', items: 13, picker: 'Carlos Reyes', packedAt: '2025-06-11 09:30', status: 'in-progress', whatToPack: 'Item A' },
    { id: 'PL-20250022', orderId: 'ORD-100145', warehouse: 'Warehouse D', items: 21, picker: 'Linda Kim', packedAt: '2025-06-11 14:00', status: 'packed', whatToPack: 'Item A' },
    { id: 'PL-20250023', orderId: 'ORD-100146', warehouse: 'Warehouse C', items: 4, picker: 'Tom Bradley', packedAt: '2025-06-12 08:15', status: 'pending', whatToPack: 'Item A' },
    { id: 'PL-20250024', orderId: 'ORD-100147', warehouse: 'Warehouse B', items: 38, picker: 'Mia Foster', packedAt: '2025-06-12 12:45', status: 'in-progress', whatToPack: 'Item A' },
  ];

  let tableData = [...PACKING_DATA];
  let currentPage = 1;
  const PAGE_SIZE = 8;

  function getInitials(name) {
    return String(name).split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
  }

  function avatarColor(name) {
    const colors = [
      'linear-gradient(135deg,#667eea,#764ba2)',
      'linear-gradient(135deg,#f093fb,#f5576c)',
      'linear-gradient(135deg,#4facfe,#00f2fe)',
      'linear-gradient(135deg,#43e97b,#38f9d7)',
      'linear-gradient(135deg,#fa709a,#fee140)',
      'linear-gradient(135deg,#a18cd1,#fbc2eb)',
      'linear-gradient(135deg,#ffecd2,#fcb69f)',
      'linear-gradient(135deg,#ff9a9e,#fecfef)',
    ];

    let hash = 0;
    for (let c of String(name)) {
      hash = c.charCodeAt(0) + ((hash << 5) - hash);
    }
    return colors[Math.abs(hash) % colors.length];
  }

  function statusBadge(status) {
    const map = {
      'packed': 'Packed',
      'pending': 'Pending',
      'in-progress': 'In Progress',
    };
    return `<span class="badge ${status}">${map[status] || status}</span>`;
  }

  function generatePlId() {
    const allIds = tableData.map(item => {
      const parts = String(item.id || '').split('-');
      return parseInt(parts[1], 10) || 0;
    });

    const maxId = allIds.length ? Math.max(...allIds) : 20250000;
    return `PL-${String(maxId + 1).padStart(8, '0')}`;
  }

  function renderTable() {
    const statusFilterEl = document.getElementById('statusFilter');
    const tableSearchEl = document.getElementById('tableSearch');
    const headerSearchEl = document.getElementById('headerSearch');

    const filter = statusFilterEl ? statusFilterEl.value.toLowerCase() : '';
    const search = tableSearchEl ? tableSearchEl.value.toLowerCase() : '';
    const hSearch = headerSearchEl ? headerSearchEl.value.toLowerCase() : '';
    const query = search || hSearch;

    let filtered = tableData.filter(row => {
      const matchStatus = !filter || row.status === filter;
      const matchSearch = !query ||
        String(row.id).toLowerCase().includes(query) ||
        String(row.orderId).toLowerCase().includes(query) ||
        String(row.warehouse).toLowerCase().includes(query) ||
        String(row.picker).toLowerCase().includes(query);

      return matchStatus && matchSearch;
    });

    const total = filtered.length;
    const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));

    if (currentPage > pages) currentPage = pages;

    const start = (currentPage - 1) * PAGE_SIZE;
    const slice = filtered.slice(start, start + PAGE_SIZE);

    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';

    if (slice.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="9" style="text-align:center;padding:52px;color:var(--text-sub);">
            <div class="empty-icon" style="margin-bottom:10px;">
              <span class="material-symbols-rounded" style="font-size:42px;color:#c4cbdc;font-variation-settings:'FILL' 0,'wght' 300,'GRAD' 0,'opsz' 40;">search_off</span>
            </div>
            <div style="font-weight:600;font-size:.9rem;">No results found</div>
            <div style="font-size:.75rem;margin-top:4px;">Try adjusting your search or filter</div>
          </td>
        </tr>`;
    } else {
      slice.forEach(row => {
        const initials = getInitials(row.picker);
        const bg = avatarColor(row.picker);

        const tr = document.createElement('tr');
        tr.setAttribute('data-id', row.id);
        tr.innerHTML = `
          <td><input type="checkbox" class="row-check" /></td>
          <td><span class="pl-number">${row.id}</span></td>
          <td><span class="order-id">${row.orderId}</span></td>
          <td><span class="warehouse-badge">${row.warehouse}</span></td>
          <td><span class="items-count">${row.items}</span></td>
          <td>
            <div class="picker-cell">
              <div class="picker-mini-avatar" style="background:${bg}">${initials}</div>
              <span class="picker-name">${row.picker}</span>
            </div>
          </td>
          <td><span class="packed-date">${row.packedAt}</span></td>
          <td>${statusBadge(row.status)}</td>
          <td class="text-right">
            <div class="row-actions" style="justify-content:flex-end">
              <button class="action-btn" title="View" onclick="handleView('${row.id}')">
                <span class="material-symbols-rounded">visibility</span>
              </button>
              <button class="action-btn" title="Edit" onclick="handleEdit('${row.id}')">
                <span class="material-symbols-rounded">edit</span>
              </button>
              <button class="action-btn del" title="Delete" onclick="handleDelete('${row.id}')">
                <span class="material-symbols-rounded">delete</span>
              </button>
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    document.getElementById('tableInfo').textContent =
      total === 0
        ? 'No results'
        : `Showing ${start + 1}–${Math.min(start + PAGE_SIZE, total)} of ${total} results`;

    renderPagination(pages);
  }

  function renderPagination(pages) {
    const pag = document.querySelector('.pagination');
    const prev = document.getElementById('prevPage');
    const next = document.getElementById('nextPage');

    const oldBtns = pag.querySelectorAll('[data-page]');
    oldBtns.forEach(b => b.remove());

    prev.disabled = currentPage === 1;
    next.disabled = currentPage === pages;

    const maxVisible = 5;
    let startP = Math.max(1, currentPage - 2);
    let endP = Math.min(pages, startP + maxVisible - 1);

    if (endP - startP < maxVisible - 1) {
      startP = Math.max(1, endP - maxVisible + 1);
    }

    for (let p = startP; p <= endP; p++) {
      const btn = document.createElement('button');
      btn.className = 'page-btn' + (p === currentPage ? ' active' : '');
      btn.dataset.page = p;
      btn.textContent = p;
      btn.addEventListener('click', () => {
        currentPage = p;
        renderTable();
      });
      next.before(btn);
    }
  }

  const selectAllEl = document.getElementById('selectAll');
  if (selectAllEl) {
    selectAllEl.addEventListener('change', function () {
      document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
    });
  }

  const statusFilterEl = document.getElementById('statusFilter');
  const tableSearchEl = document.getElementById('tableSearch');
  const headerSearchEl = document.getElementById('headerSearch');

  if (statusFilterEl) {
    statusFilterEl.addEventListener('change', () => {
      currentPage = 1;
      renderTable();
    });
  }

  if (tableSearchEl) {
    tableSearchEl.addEventListener('input', () => {
      currentPage = 1;
      renderTable();
    });
  }

  if (headerSearchEl) {
    headerSearchEl.addEventListener('input', () => {
      currentPage = 1;
      renderTable();
    });
  }

  document.getElementById('prevPage').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      renderTable();
    }
  });

  document.getElementById('nextPage').addEventListener('click', () => {
    currentPage++;
    renderTable();
  });

  document.getElementById('listViewBtn').addEventListener('click', function () {
    this.classList.add('active');
    document.getElementById('gridViewBtn').classList.remove('active');
  });

  document.getElementById('gridViewBtn').addEventListener('click', function () {
    this.classList.add('active');
    document.getElementById('listViewBtn').classList.remove('active');
    showToast('Grid view coming soon!', 'info');
  });

  function handleView(id) {
    const row = tableData.find(r => r.id === id);
    if (!row) return;
    showToast(`Viewing ${id} | ${row.orderId}`, 'info');
  }

  function handleEdit(id) {
    showToast(`Editing ${id} — feature coming soon`, 'info');
  }

  function handleDelete(id) {
    if (!confirm(`Delete ${id}?`)) return;
    tableData = tableData.filter(r => r.id !== id);
    renderTable();
    showToast(`${id} deleted successfully`, 'success');
  }

  document.getElementById('exportBtn').addEventListener('click', () => {
    const headers = ['Packing List #','Order ID','Warehouse','Items','Picker Name','Packed At','Status','What To Pack'];
    const rows = tableData.map(r => [
      r.id,
      r.orderId,
      r.warehouse,
      r.items,
      r.picker,
      r.packedAt,
      r.status,
      `"${String(r.whatToPack || '').replace(/"/g, '""')}"`
    ]);

    const csv = [headers, ...rows].map(r => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'packing_list_export.csv';
    a.click();

    showToast('Export successful!', 'success');
  });

  document.getElementById('importBtn').addEventListener('click', () => {
    showToast('Import feature coming soon!', 'info');
  });

  const overlay = document.getElementById('modalOverlay');
  const modal = document.getElementById('modal');
  const openBtn = document.getElementById('openModalBtn');
  const closeBtn = document.getElementById('modalClose');
  const cancelBtn = document.getElementById('cancelBtn');
  const createBtn = document.getElementById('createBtn');
  const plIdField = document.getElementById('fieldPlId');

  function setFieldError(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('field-error');
  }

  function clearFieldErrors() {
    document.querySelectorAll('.field-error').forEach(el => {
      el.classList.remove('field-error');
    });
  }

  function openModal() {
    plIdField.value = generatePlId();
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';

    setTimeout(() => {
      const orderField = document.getElementById('fieldOrderId');
      if (orderField) orderField.focus();
    }, 180);
  }

  function closeModal() {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    document.getElementById('packingForm').reset();
    plIdField.value = '';
    clearFieldErrors();
  }

  openBtn.addEventListener('click', openModal);
  closeBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closeModal();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('open')) {
      closeModal();
    }
  });

  document.getElementById('searchOrderBtn').addEventListener('click', () => {
    const orderId = document.getElementById('fieldOrderId').value.trim();

    if (!orderId) {
      showToast('Please enter order number first', 'info');
      document.getElementById('fieldOrderId').focus();
      return;
    }

    showToast(`Searching ${orderId}...`, 'info');
  });

  createBtn.addEventListener('click', () => {
    clearFieldErrors();

    const orderId = document.getElementById('fieldOrderId').value.trim();
    const warehouse = document.getElementById('fieldWarehouse').value.trim();
    const picker = document.getElementById('fieldPicker').value.trim();
    const whatToPack = document.getElementById('fieldWhatToPack').value.trim();

    let hasError = false;

    if (!warehouse) {
      setFieldError('fieldWarehouse');
      hasError = true;
    }

    if (!orderId) {
      setFieldError('fieldOrderId');
      hasError = true;
    }

    if (!picker) {
      setFieldError('fieldPicker');
      hasError = true;
    }

    if (!whatToPack) {
      setFieldError('fieldWhatToPack');
      hasError = true;
    }

    if (hasError) {
      shakeModal();
      showToast('Please fill in all required fields', 'error');
      return;
    }

    const itemCount = whatToPack
      .split('\n')
      .map(i => i.trim())
      .filter(Boolean).length || 1;

    const now = new Date();
    const pad = n => String(n).padStart(2, '0');
    const dateStr = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}`;

    const newRow = {
      id: plIdField.value,
      orderId: orderId,
      warehouse: warehouse,
      items: itemCount,
      picker: picker,
      packedAt: dateStr,
      status: 'pending',
      whatToPack: whatToPack
    };

    tableData.unshift(newRow);
    currentPage = 1;
    renderTable();
    closeModal();
    showToast(`Packing List ${newRow.id} created successfully`, 'success');
  });

  function shakeModal() {
    modal.style.animation = 'none';
    modal.style.transform = 'translateX(-8px)';
    setTimeout(() => {
      modal.style.transition = 'transform .08s ease';
      modal.style.transform = 'translateX(8px)';
      setTimeout(() => {
        modal.style.transform = 'translateX(-6px)';
        setTimeout(() => {
          modal.style.transform = 'translateX(0)';
        }, 80);
      }, 80);
    }, 80);
  }

  let toastTimer;
  function showToast(msg, type = 'info') {
    const toast = document.getElementById('toast');
    const icons = {
      success: '<span class="material-symbols-rounded">check_circle</span>',
      error: '<span class="material-symbols-rounded">error</span>',
      info: '<span class="material-symbols-rounded">info</span>'
    };

    toast.className = `toast ${type === 'info' ? '' : type}`.trim();
    toast.innerHTML = `${icons[type]}<span>${msg}</span>`;
    toast.classList.add('show');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 3500);
  }

  const sidebar = document.getElementById('sidebar');
  const hamburger = document.getElementById('hamburger');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
  }

  if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
    });
  }

  function animateCounters() {
    document.querySelectorAll('[data-target]').forEach(el => {
      const target = parseInt(el.dataset.target);
      const duration = 1200;
      const step = 16;
      const increment = target / (duration / step);
      let current = 0;

      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = Math.floor(current).toLocaleString();
      }, step);
    });
  }

  renderTable();
  animateCounters();
</script>

</body>
</html>