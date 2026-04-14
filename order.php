<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – order Management</title>
  <link rel="stylesheet" href="assets/css/order.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

</head>
<body>
<!-- ═══════════════════════════════════
     SIDEBAR
════════════════════════════════════ -->
<aside class="sidebar" id="sidebar">

         <?php
    // Dynamically set the page title based on the current
    include 'partials/sidebar.php';
?>
</aside>

<!-- ═══════════════════════════════════
     MAIN WRAPPER
════════════════════════════════════ -->
<div class="main-wrapper">


  <header class="topbar" role="banner">
    
<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>
   
</header>

  <!-- ============================================================
       PAGE CONTENT
  ============================================================ -->
  <main class="page-content" role="main">

    <!-- ============================================================
         PAGE INTRO
    ============================================================ -->
    <section class="page-intro" aria-label="Page title and actions">
      <div>
        <h1 class="page-title">Oders</h1>
        <p class="page-subtitle">Manage your Orders and track their progress seamlessly to ensure fast and efficient delivery.</p>
      </div>
      <div class="page-actions">
     


        <!-- Logs -->
        <button class="btn btn-outline">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M14 2v6h6M16 13H8M16 17H8M10 9H8" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Logs
        </button>
      </div>
    </section>


  <!-- ─── CONTENT ─── -->
  <main class="content">

    <!-- Stats Row -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-icon blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div>
          <div class="stat-label">Total Orders</div>
          <div class="stat-value" id="stat-total">0</div>
          <div class="stat-sub">↑ 0% this month</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div class="stat-label">Pending</div>
          <div class="stat-value" id="stat-pending">0</div>
          <div class="stat-sub" style="color:#f59e0b;">Awaiting action</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon cyan">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div>
          <div class="stat-label">Shipped</div>
          <div class="stat-value" id="stat-shipped">0</div>
          <div class="stat-sub" style="color:#06b6d4;">In transit</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div>
          <div class="stat-label">Delivered</div>
          <div class="stat-value" id="stat-delivered">0</div>
          <div class="stat-sub">↑ 0% success rate</div>
        </div>
      </div>
    </div>

    <!-- Orders Card -->
    <div class="orders-card">

      <!-- Top Bar -->
      <div class="card-topbar">
        <div style="font-size:15px;font-weight:700;color:#0f172a;">All Orders</div>
        <div style="font-size:12.5px;color:#94a3b8;">Manage and track your customer orders</div>
      </div>

      <!-- Tabs -->
      <div class="tabs" id="tabs">
        <div class="tab active" data-tab="all"      onclick="switchTab(this)">All          <span class="tab-count" id="count-all">0</span></div>
        <div class="tab"        data-tab="pending"  onclick="switchTab(this)">Pending      <span class="tab-count" id="count-pending">0</span></div>
        <div class="tab"        data-tab="shipped"  onclick="switchTab(this)">Shipped      <span class="tab-count" id="count-shipped">0</span></div>
        <div class="tab"        data-tab="delivered"onclick="switchTab(this)">Delivered    <span class="tab-count" id="count-delivered">0</span></div>
        <div class="tab"        data-tab="cancelled"onclick="switchTab(this)">Cancelled    <span class="tab-count" id="count-cancelled">0</span></div>
      </div>

      <!-- Action Bar -->
      <div class="action-bar">
        <button class="btn btn-outline" onclick="bulkAction()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
          Bulk Actions
        </button>
        <button class="btn btn-outline-blue" onclick="importOrders()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          Import Orders
        </button>
        <button class="btn btn-outline-green" onclick="exportCSV()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Export CSV
        </button>
        <div class="action-bar-right">
          <select class="filter-select" onchange="filterStatus(this.value)">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
          </select>
          <select class="filter-select" onchange="filterDate(this.value)">
            <option value="">All Dates</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th class="checkbox-cell"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"/></th>
              <th>Order ID <span class="sort-icon">↕</span></th>
              <th>Customer <span class="sort-icon">↕</span></th>
              <th>Date <span class="sort-icon">↕</span></th>
              <th>Items</th>
              <th>Status <span class="sort-icon">↕</span></th>
              <th>Total <span class="sort-icon">↕</span></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="order-table-body">
            <!-- Rows injected by JS -->
          </tbody>
        </table>

        <!-- Empty State -->
        <div class="empty-state" id="empty-state">
          <div class="empty-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>
          </div>
          <div class="empty-title">No orders yet</div>
          <div class="empty-sub">Orders will appear here once customers start placing them.</div>
          <button class="empty-cta" onclick="handleNewOrder()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Create First Order
          </button>
        </div>
      </div>

      <!-- Pagination -->
      <div class="pagination-bar" id="pagination-bar" style="display:none;">
        <span id="pagination-info">Showing 0 of 0 orders</span>
        <div class="page-btns">
          <button class="page-btn" onclick="changePage(-1)" id="prev-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          </button>
          <button class="page-btn active" id="page-1">1</button>
          <button class="page-btn" id="page-2" style="display:none">2</button>
          <button class="page-btn" id="page-3" style="display:none">3</button>
          <button class="page-btn" onclick="changePage(1)" id="next-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>
      </div>

    </div>
  </main>
</div>

<!-- ═══════════════════════════════════
     JAVASCRIPT
════════════════════════════════════ -->
<script>
  /* ── Sample Data ── */
  const ORDERS = [
    { id: '#ORD-00091', name: 'Alice Johnson',   email: 'alice@example.com',  date: 'Jul 10, 2025', items: 3, status: 'delivered',  total: '$128.00', color: '#8b5cf6' },
    { id: '#ORD-00090', name: 'Bob Martinez',    email: 'bob@example.com',    date: 'Jul 09, 2025', items: 1, status: 'shipped',    total: '$54.99',  color: '#3b82f6' },
    { id: '#ORD-00089', name: 'Carol White',     email: 'carol@example.com',  date: 'Jul 09, 2025', items: 5, status: 'pending',    total: '$312.50', color: '#06b6d4' },
    { id: '#ORD-00088', name: 'David Lee',       email: 'david@example.com',  date: 'Jul 08, 2025', items: 2, status: 'processing', total: '$89.00',  color: '#f59e0b' },
    { id: '#ORD-00087', name: 'Eva Torres',      email: 'eva@example.com',    date: 'Jul 07, 2025', items: 4, status: 'delivered',  total: '$245.00', color: '#ec4899' },
    { id: '#ORD-00086', name: 'Frank Kim',       email: 'frank@example.com',  date: 'Jul 07, 2025', items: 1, status: 'cancelled',  total: '$19.99',  color: '#ef4444' },
    { id: '#ORD-00085', name: 'Grace Patel',     email: 'grace@example.com',  date: 'Jul 06, 2025', items: 6, status: 'shipped',    total: '$178.40', color: '#22c55e' },
    { id: '#ORD-00084', name: 'Henry Brown',     email: 'henry@example.com',  date: 'Jul 05, 2025', items: 2, status: 'pending',    total: '$67.30',  color: '#0ea5e9' },
  ];

  let currentTab     = 'all';
  let currentPage    = 1;
  const PER_PAGE     = 8;

  /* ── Initial render ── */
  window.addEventListener('DOMContentLoaded', () => {
    updateCounts();
    renderTable();
  });

  /* ── Count badges ── */
  function updateCounts() {
    const filtered = (tab) => tab === 'all' ? ORDERS : ORDERS.filter(o => o.status === tab);
    ['all','pending','shipped','delivered','cancelled'].forEach(tab => {
      const el = document.getElementById(`count-${tab}`);
      if (el) el.textContent = filtered(tab).length;
    });
    document.getElementById('stat-total').textContent     = ORDERS.length;
    document.getElementById('stat-pending').textContent   = ORDERS.filter(o=>o.status==='pending').length;
    document.getElementById('stat-shipped').textContent   = ORDERS.filter(o=>o.status==='shipped').length;
    document.getElementById('stat-delivered').textContent = ORDERS.filter(o=>o.status==='delivered').length;
    document.getElementById('nav-badge') && (document.getElementById('nav-badge').textContent = ORDERS.length);
  }

  /* ── Render Table ── */
  function renderTable(filterStatus = '', filterDate = '') {
    let data = currentTab === 'all' ? ORDERS : ORDERS.filter(o => o.status === currentTab);
    if (filterStatus) data = data.filter(o => o.status === filterStatus);

    const tbody   = document.getElementById('order-table-body');
    const empty   = document.getElementById('empty-state');
    const pagBar  = document.getElementById('pagination-bar');
    const info    = document.getElementById('pagination-info');

    tbody.innerHTML = '';

    if (data.length === 0) {
      empty.style.display  = 'flex';
      pagBar.style.display = 'none';
      return;
    }

    empty.style.display = 'none';

    const start = (currentPage - 1) * PER_PAGE;
    const slice = data.slice(start, start + PER_PAGE);

    slice.forEach(order => {
      const initials = order.name.split(' ').map(n=>n[0]).join('').slice(0,2).toUpperCase();
      const statusClass = `status-${order.status}`;
      const statusLabel = order.status.charAt(0).toUpperCase() + order.status.slice(1);

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="checkbox-cell"><input type="checkbox" class="row-check"/></td>
        <td><span class="order-id">${order.id}</span></td>
        <td>
          <div class="customer-cell">
            <div class="cust-avatar" style="background:${order.color}">${initials}</div>
            <div>
              <div class="cust-name">${order.name}</div>
              <div class="cust-email">${order.email}</div>
            </div>
          </div>
        </td>
        <td>${order.date}</td>
        <td>${order.items} item${order.items !== 1 ? 's' : ''}</td>
        <td>
          <span class="status-badge ${statusClass}">
            <span class="status-dot"></span>
            ${statusLabel}
          </span>
        </td>
        <td><span class="total-val">${order.total}</span></td>
        <td>
          <div class="action-dots">
            <button class="action-btn" title="View" onclick="viewOrder('${order.id}')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
            <button class="action-btn" title="Edit" onclick="editOrder('${order.id}')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
            <button class="action-btn" title="Delete" onclick="deleteOrder('${order.id}')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            </button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    // Pagination info
    const total = data.length;
    const shown = Math.min(start + PER_PAGE, total);
    info.textContent = `Showing ${start + 1}–${shown} of ${total} order${total !== 1 ? 's' : ''}`;
    pagBar.style.display = total > 0 ? 'flex' : 'none';
  }

  /* ── Tab Switch ── */
  function switchTab(el) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    currentTab  = el.dataset.tab;
    currentPage = 1;
    renderTable();
  }

  /* ── Pagination ── */
  function changePage(dir) {
    const data  = currentTab === 'all' ? ORDERS : ORDERS.filter(o => o.status === currentTab);
    const total = Math.ceil(data.length / PER_PAGE);
    currentPage = Math.max(1, Math.min(currentPage + dir, total));
    renderTable();
  }

  /* ── Select All ── */
  function toggleAll(cb) {
    document.querySelectorAll('.row-check').forEach(c => c.checked = cb.checked);
  }

  /* ── Filter ── */
  function filterStatus(val)  { currentPage = 1; renderTable(val); }
  function filterDate(val)    { /* extend as needed */ }

  /* ── New Order Modal ── */
  function handleNewOrder() {
    document.getElementById('newOrderModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeNewOrderModal() {
    document.getElementById('newOrderModal').classList.remove('open');
    document.body.style.overflow = '';
    resetNewOrderForm();
  }

  function switchModalTab(tabName) {
    document.querySelectorAll('.modal-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.modal-tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelector(`.modal-tab[data-tab="${tabName}"]`).classList.add('active');
    document.getElementById(`panel-${tabName}`).classList.add('active');
    // sync bottom tab bar
    document.querySelectorAll('.modal-bottom-tab').forEach(t => {
      t.classList.toggle('active', t.dataset.tab === tabName);
    });
  }

  function resetNewOrderForm() {
    document.getElementById('newOrderForm').reset();
    switchModalTab('general');
    // clear order items
    document.getElementById('orderItemsList').innerHTML = '';
    addOrderItem();
  }

  function addOrderItem() {
    const list = document.getElementById('orderItemsList');
    const idx  = list.children.length + 1;
    const row  = document.createElement('div');
    row.className = 'oi-row';
    row.innerHTML = `
      <input class="modal-input" placeholder="Product name / SKU" style="flex:2" />
      <input class="modal-input" type="number" placeholder="Qty" min="1" value="1" style="flex:0.6;text-align:center" />
      <input class="modal-input" type="number" placeholder="Price" min="0" step="0.01" style="flex:1" />
      <span class="oi-total">$0.00</span>
      <button type="button" class="oi-remove" onclick="removeOrderItem(this)" title="Remove">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    `;
    // live total per row
    const qty   = row.querySelector('input[type=number]:nth-of-type(1)');
    const price = row.querySelector('input[type=number]:nth-of-type(2)');
    const tot   = row.querySelector('.oi-total');
    const calc  = () => { tot.textContent = '$' + ((+qty.value||0)*(+price.value||0)).toFixed(2); calcOrderTotal(); };
    qty.addEventListener('input', calc);
    price.addEventListener('input', calc);
    list.appendChild(row);
  }

  function removeOrderItem(btn) {
    const row = btn.closest('.oi-row');
    if (document.getElementById('orderItemsList').children.length > 1) {
      row.remove(); calcOrderTotal();
    }
  }

  function calcOrderTotal() {
    let sum = 0;
    document.querySelectorAll('.oi-row').forEach(row => {
      const inputs = row.querySelectorAll('input[type=number]');
      sum += (+inputs[0].value||0) * (+inputs[1].value||0);
    });
    document.getElementById('orderGrandTotal').textContent = '$' + sum.toFixed(2);
  }

  function saveAsDraft() {
    showToast('💾 Order saved as draft!');
    closeNewOrderModal();
  }

  function submitNewOrder() {
    const store = document.getElementById('selectStore').value;
    if (!store) { showToast('⚠️ Please select a store first'); return; }
    showToast('✅ Order created successfully!');
    closeNewOrderModal();
  }

  /* ── Close modal on backdrop click ── */
  document.addEventListener('click', function(e) {
    if (e.target.id === 'newOrderModal') closeNewOrderModal();
  });

  /* ── ESC to close ── */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeNewOrderModal();
  });

  /* ── Action Handlers ── */

  function viewOrder(id) { showToast(`👁 Viewing order ${id}`); }
  function editOrder(id) { showToast(`✏️ Editing order ${id}`); }
  function deleteOrder(id) {
    if (confirm(`Delete order ${id}?`)) showToast(`🗑 Order ${id} deleted`);
  }
  function bulkAction()   { showToast('📋 Select orders to apply bulk actions'); }
  function importOrders() { showToast('📤 Import feature coming soon!'); }
  function exportCSV()    { showToast('📥 Exporting orders to CSV…'); }

  function showToast(msg) {
    const toast = document.createElement('div');
    toast.style.cssText = `
      position:fixed;bottom:28px;right:28px;background:#1e293b;
      color:#f1f5f9;padding:13px 20px;border-radius:11px;font-size:13.5px;font-weight:500;
      box-shadow:0 8px 24px rgba(0,0,0,0.20);z-index:999;
      border-left:3px solid #3b82f6;
    `;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2800);
  }

  /* ── Keyframe for slide in ── */
  const style = document.createElement('style');
  style.textContent = `@keyframes slideIn { from { transform:translateY(14px); opacity:0; } to { transform:translateY(0); opacity:1; } }`;
  document.head.appendChild(style);

  /* ── Init first order item ── */
  addOrderItem();
</script>

<!-- ══════════════════════════════════════════
     NEW ORDER MODAL
══════════════════════════════════════════ -->
<div id="newOrderModal" class="modal-overlay">
  <div class="modal-box">

    <!-- Modal Header -->
    <div class="modal-header">
      <div class="modal-title-row">
        <div class="modal-logo-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" width="18" height="18">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <path d="M16 10a4 4 0 0 1-8 0"/>
          </svg>
        </div>
        <h2 class="modal-title">New Order</h2>
      </div>
      <button class="modal-close" onclick="closeNewOrderModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- Top Tab Bar -->
    <div class="modal-tabs">
      <button class="modal-tab active" data-tab="general" onclick="switchModalTab('general')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        General
      </button>
      <button class="modal-tab" data-tab="payment" onclick="switchModalTab('payment')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        Payment Info
      </button>
      <button class="modal-tab" data-tab="items" onclick="switchModalTab('items')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        Order Items
      </button>
      <button class="modal-tab" data-tab="additional" onclick="switchModalTab('additional')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Additional Info
      </button>
    </div>

    <!-- Form -->
    <form id="newOrderForm" onsubmit="return false;">

      <!-- ── PANEL: General ── -->
      <div class="modal-tab-panel active" id="panel-general">
        <div class="modal-grid">

          <div class="modal-field">
            <label class="modal-label">Store</label>
            <div class="modal-select-wrap">
              <span class="field-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </span>
              <select id="selectStore" class="modal-select">
                <option value="">Select store...</option>
                <option value="store1">Main Store</option>
                <option value="store2">Online Store</option>
                <option value="store3">Wholesale</option>
              </select>
              <span class="select-arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg>
              </span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Order ID</label>
            <div class="modal-input-wrap">
              <span class="field-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
              </span>
              <input class="modal-input" type="text" placeholder="Auto with prefix" readonly style="background:#f8fafc;color:#94a3b8;cursor:not-allowed" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Customer</label>
            <div class="modal-input-wrap">
              <span class="field-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <input class="modal-input" type="text" placeholder="Search customer..." />
              <button type="button" class="inline-link-btn">Create Customer</button>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Order Date</label>
            <div class="modal-input-wrap">
              <span class="field-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              </span>
              <input class="modal-input" type="date" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Status</label>
            <div class="modal-select-wrap">
              <span class="field-icon status-pending">
                <svg viewBox="0 0 24 24" fill="currentColor" width="10" height="10"><circle cx="12" cy="12" r="6"/></svg>
              </span>
              <select class="modal-select">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
              </select>
              <span class="select-arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg>
              </span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Priority</label>
            <div class="modal-select-wrap">
              <span class="field-icon" style="color:#3b82f6">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
              </span>
              <select class="modal-select">
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
                <option value="low">Low</option>
              </select>
              <span class="select-arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg>
              </span>
            </div>
          </div>

        </div><!-- /modal-grid -->

        <div class="modal-field" style="margin-top:4px;">
          <label class="modal-label">Order Notes</label>
          <textarea class="modal-textarea" placeholder="Add any special instructions or notes for this order..."></textarea>
        </div>
      </div>

      <!-- ── PANEL: Payment Info ── -->
      <div class="modal-tab-panel" id="panel-payment">
        <div class="modal-grid">

          <div class="modal-field">
            <label class="modal-label">Payment Method</label>
            <div class="modal-select-wrap">
              <span class="field-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
              </span>
              <select class="modal-select">
                <option value="">Select method...</option>
                <option>Credit Card</option>
                <option>Debit Card</option>
                <option>Bank Transfer</option>
                <option>Cash on Delivery</option>
                <option>PayPal</option>
                <option>Stripe</option>
              </select>
              <span class="select-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg></span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Payment Status</label>
            <div class="modal-select-wrap">
              <span class="field-icon status-pending"><svg viewBox="0 0 24 24" fill="currentColor" width="10" height="10"><circle cx="12" cy="12" r="6"/></svg></span>
              <select class="modal-select">
                <option>Unpaid</option>
                <option>Paid</option>
                <option>Partial</option>
                <option>Refunded</option>
              </select>
              <span class="select-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg></span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Transaction ID</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></span>
              <input class="modal-input" type="text" placeholder="TXN-000000" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Currency</label>
            <div class="modal-select-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
              <select class="modal-select">
                <option>USD – US Dollar</option>
                <option>EUR – Euro</option>
                <option>GBP – British Pound</option>
                <option>PKR – Pakistani Rupee</option>
                <option>AED – UAE Dirham</option>
              </select>
              <span class="select-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg></span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Discount (%)</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
              <input class="modal-input" type="number" placeholder="0" min="0" max="100" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Tax (%)</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
              <input class="modal-input" type="number" placeholder="0" min="0" max="100" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Shipping Fee</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></span>
              <input class="modal-input" type="number" placeholder="0.00" min="0" step="0.01" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Billing Address</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
              <input class="modal-input" type="text" placeholder="Enter billing address" />
            </div>
          </div>

        </div>
      </div>

      <!-- ── PANEL: Order Items ── -->
      <div class="modal-tab-panel" id="panel-items">
        <div class="oi-header-row">
          <span style="flex:2">Product</span>
          <span style="flex:0.6;text-align:center">Qty</span>
          <span style="flex:1">Price</span>
          <span style="flex:0.8;text-align:right">Total</span>
          <span style="width:28px"></span>
        </div>
        <div id="orderItemsList"></div>
        <button type="button" class="add-item-btn" onclick="addOrderItem()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Item
        </button>
        <div class="oi-summary">
          <div class="oi-summary-row"><span>Subtotal</span><span id="orderGrandTotal">$0.00</span></div>
          <div class="oi-summary-row" style="font-weight:700;font-size:15px;color:#0f172a;border-top:1px solid #e2e8f0;padding-top:10px;margin-top:4px">
            <span>Grand Total</span><span id="orderGrandTotal2" style="color:#16a34a">$0.00</span>
          </div>
        </div>
      </div>

      <!-- ── PANEL: Additional Info ── -->
      <div class="modal-tab-panel" id="panel-additional">
        <div class="modal-grid">

          <div class="modal-field">
            <label class="modal-label">Courier / Shipping Partner</label>
            <div class="modal-select-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></span>
              <select class="modal-select">
                <option value="">Select courier...</option>
                <option>FedEx</option>
                <option>DHL</option>
                <option>UPS</option>
                <option>USPS</option>
                <option>TCS</option>
                <option>Leopards</option>
              </select>
              <span class="select-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg></span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Tracking Number</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></span>
              <input class="modal-input" type="text" placeholder="e.g. 1Z999AA10123456784" />
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Warehouse / Source</label>
            <div class="modal-select-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
              <select class="modal-select">
                <option value="">Select warehouse...</option>
                <option>Main Warehouse</option>
                <option>East Wing</option>
                <option>Dropship</option>
              </select>
              <span class="select-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><polyline points="6 9 12 15 18 9"/></svg></span>
            </div>
          </div>

          <div class="modal-field">
            <label class="modal-label">Estimated Delivery</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
              <input class="modal-input" type="date" />
            </div>
          </div>

          <div class="modal-field" style="grid-column:1/-1">
            <label class="modal-label">Tags</label>
            <div class="modal-input-wrap">
              <span class="field-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
              <input class="modal-input" type="text" placeholder="e.g. vip, wholesale, urgent (comma-separated)" />
            </div>
          </div>

        </div>

        <div class="modal-field" style="margin-top:4px">
          <label class="modal-label">Delivery Address</label>
          <textarea class="modal-textarea" placeholder="Enter full delivery address including city, state, ZIP, and country..."></textarea>
        </div>

        <div class="modal-field" style="margin-top:12px">
          <label class="modal-label">Internal Notes (Staff Only)</label>
          <textarea class="modal-textarea" placeholder="These notes are only visible to staff members..." style="height:70px"></textarea>
        </div>
      </div>

    </form><!-- /form -->

    <!-- Bottom Mini Tab Bar -->
    <div class="modal-bottom-tabs">
      <button class="modal-bottom-tab active" data-tab="general" onclick="switchModalTab('general')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        General
      </button>
      <button class="modal-bottom-tab" data-tab="payment" onclick="switchModalTab('payment')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        Payment Info
      </button>
      <button class="modal-bottom-tab" data-tab="items" onclick="switchModalTab('items')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        Order Items
      </button>
    </div>

    <!-- Footer -->
    <div class="modal-footer">
      <button type="button" class="modal-btn-cancel" onclick="closeNewOrderModal()">Cancel</button>
      <button type="button" class="modal-btn-draft" onclick="saveAsDraft()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Save as Draft
      </button>
      <button type="button" class="modal-btn-create" onclick="submitNewOrder()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
        Create Order
      </button>
    </div>

  </div><!-- /modal-box -->
</div><!-- /modal-overlay -->

<style>
/* ══════════════════════════════
   MODAL OVERLAY
══════════════════════════════ */
.modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  backdrop-filter: blur(4px);
  z-index: 1000;
  align-items: center;
  justify-content: center;
  padding: 20px;
  animation: fadeIn 0.2s ease;
}
.modal-overlay.open {
  display: flex;
}
@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

/* ══════════════════════════════
   MODAL BOX
══════════════════════════════ */
.modal-box {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 24px 80px rgba(0,0,0,0.22), 0 4px 20px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 660px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  animation: slideUp 0.28s cubic-bezier(0.34,1.56,0.64,1);
}
@keyframes slideUp {
  from { transform: translateY(30px) scale(0.97); opacity: 0; }
  to   { transform: translateY(0)    scale(1);    opacity: 1; }
}

/* ── Modal Header ── */
.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px 16px;
  border-bottom: 1px solid #f1f5f9;
  background: #fff;
  flex-shrink: 0;
}
.modal-title-row {
  display: flex;
  align-items: center;
  gap: 12px;
}
.modal-logo-icon {
  width: 38px;
  height: 38px;
  background: linear-gradient(135deg, #16a34a, #15803d);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(22,163,74,0.35);
}
.modal-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
  letter-spacing: -0.3px;
}
.modal-close {
  width: 32px;
  height: 32px;
  border: none;
  background: #f1f5f9;
  border-radius: 8px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #64748b;
  transition: background 0.15s, color 0.15s;
}
.modal-close:hover {
  background: #fee2e2;
  color: #dc2626;
}

/* ── Top Tab Bar ── */
.modal-tabs {
  display: flex;
  gap: 0;
  padding: 0 20px;
  background: #fff;
  border-bottom: 2px solid #f1f5f9;
  flex-shrink: 0;
  overflow-x: auto;
}
.modal-tab {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 13px 16px;
  border: none;
  background: transparent;
  font-size: 13px;
  font-weight: 500;
  color: #94a3b8;
  cursor: pointer;
  border-bottom: 2.5px solid transparent;
  margin-bottom: -2px;
  white-space: nowrap;
  transition: color 0.15s, border-color 0.15s;
}
.modal-tab:hover {
  color: #475569;
}
.modal-tab.active {
  color: #16a34a;
  border-bottom-color: #16a34a;
  font-weight: 600;
}

/* ── Panel Content ── */
.modal-tab-panel {
  display: none;
  padding: 20px 24px;
  overflow-y: auto;
  flex: 1;
}
.modal-tab-panel.active {
  display: block;
}

/* ── Grid ── */
.modal-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

/* ── Field ── */
.modal-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.modal-label {
  font-size: 12.5px;
  font-weight: 600;
  color: #374151;
  letter-spacing: 0.01em;
}

/* ── Input Wrap ── */
.modal-input-wrap,
.modal-select-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.field-icon {
  position: absolute;
  left: 11px;
  color: #94a3b8;
  display: flex;
  align-items: center;
  pointer-events: none;
  z-index: 1;
}
.status-pending {
  color: #f59e0b;
}

/* ── Input & Select ── */
.modal-input,
.modal-select {
  width: 100%;
  padding: 9px 12px 9px 34px;
  border: 1.5px solid #e2e8f0;
  border-radius: 9px;
  font-size: 13.5px;
  color: #1e293b;
  background: #fff;
  outline: none;
  appearance: none;
  transition: border-color 0.15s, box-shadow 0.15s;
  font-family: inherit;
}
.modal-input:focus,
.modal-select:focus {
  border-color: #16a34a;
  box-shadow: 0 0 0 3px rgba(22,163,74,0.12);
}
.modal-input::placeholder {
  color: #b0bec8;
}
.select-arrow {
  position: absolute;
  right: 10px;
  color: #94a3b8;
  pointer-events: none;
  display: flex;
  align-items: center;
}
.inline-link-btn {
  position: absolute;
  right: 10px;
  background: none;
  border: none;
  font-size: 12px;
  font-weight: 600;
  color: #16a34a;
  cursor: pointer;
  white-space: nowrap;
  padding: 2px 4px;
  border-radius: 4px;
  transition: background 0.15s;
}
.inline-link-btn:hover {
  background: #f0fdf4;
}

/* ── Textarea ── */
.modal-textarea {
  width: 100%;
  padding: 10px 13px;
  border: 1.5px solid #e2e8f0;
  border-radius: 9px;
  font-size: 13.5px;
  color: #1e293b;
  background: #fff;
  outline: none;
  resize: vertical;
  min-height: 80px;
  font-family: inherit;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.modal-textarea:focus {
  border-color: #16a34a;
  box-shadow: 0 0 0 3px rgba(22,163,74,0.12);
}
.modal-textarea::placeholder {
  color: #b0bec8;
}

/* ══ Order Items Panel ══ */
.oi-header-row {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 0 8px 8px;
  font-size: 11.5px;
  font-weight: 700;
  color: #94a3b8;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  border-bottom: 1px solid #f1f5f9;
  margin-bottom: 8px;
}
.oi-row {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 0;
  border-bottom: 1px solid #f8fafc;
  animation: slideIn 0.18s ease;
}
.oi-row .modal-input {
  padding-left: 12px;
}
.oi-total {
  flex: 0.8;
  text-align: right;
  font-size: 13px;
  font-weight: 600;
  color: #16a34a;
}
.oi-remove {
  width: 28px;
  height: 28px;
  border: none;
  background: #fef2f2;
  border-radius: 6px;
  cursor: pointer;
  color: #dc2626;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: background 0.15s;
}
.oi-remove:hover { background: #fee2e2; }

.add-item-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 12px;
  padding: 8px 14px;
  border: 1.5px dashed #16a34a;
  background: #f0fdf4;
  color: #16a34a;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s;
}
.add-item-btn:hover { background: #dcfce7; }

.oi-summary {
  margin-top: 16px;
  padding: 14px 16px;
  background: #f8fafc;
  border-radius: 10px;
  border: 1px solid #e2e8f0;
}
.oi-summary-row {
  display: flex;
  justify-content: space-between;
  font-size: 13.5px;
  color: #475569;
  padding: 3px 0;
}

/* ── Bottom Mini Tabs ── */
.modal-bottom-tabs {
  display: flex;
  gap: 0;
  padding: 0 20px;
  background: #f8fafc;
  border-top: 1px solid #f1f5f9;
  border-bottom: 1px solid #f1f5f9;
  flex-shrink: 0;
  overflow-x: auto;
}
.modal-bottom-tab {
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 10px 14px;
  border: none;
  background: transparent;
  font-size: 12px;
  font-weight: 500;
  color: #94a3b8;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  margin-bottom: -1px;
  white-space: nowrap;
  transition: color 0.15s;
}
.modal-bottom-tab.active {
  color: #16a34a;
  border-bottom-color: #16a34a;
  font-weight: 600;
}

/* ── Modal Footer ── */
.modal-footer {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  padding: 16px 24px;
  background: #fff;
  border-top: 1px solid #f1f5f9;
  flex-shrink: 0;
}
.modal-btn-cancel {
  padding: 9px 20px;
  border: 1.5px solid #e2e8f0;
  border-radius: 9px;
  background: #fff;
  font-size: 13.5px;
  font-weight: 600;
  color: #64748b;
  cursor: pointer;
  transition: border-color 0.15s, color 0.15s, background 0.15s;
}
.modal-btn-cancel:hover {
  border-color: #cbd5e1;
  background: #f8fafc;
  color: #374151;
}
.modal-btn-draft {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 9px 20px;
  border: 1.5px solid #e2e8f0;
  border-radius: 9px;
  background: #fff;
  font-size: 13.5px;
  font-weight: 600;
  color: #374151;
  cursor: pointer;
  transition: border-color 0.15s, background 0.15s;
}
.modal-btn-draft:hover {
  border-color: #16a34a;
  background: #f0fdf4;
  color: #16a34a;
}
.modal-btn-create {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 9px 22px;
  border: none;
  border-radius: 9px;
  background: linear-gradient(135deg, #16a34a, #15803d);
  color: #fff;
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(22,163,74,0.35);
  transition: transform 0.15s, box-shadow 0.15s;
}
.modal-btn-create:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(22,163,74,0.45);
}
.modal-btn-create:active {
  transform: translateY(0);
}
</style>
</body>
</html>
