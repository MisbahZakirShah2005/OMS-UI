<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – Shipment Management</title>
  <link rel="stylesheet" href="assets/css/shipment.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

</head>
<body>

<!-- ============================================================
     SIDEBAR OVERLAY (mobile)
============================================================ -->
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ============================================================
     LEFT SIDEBAR
============================================================ -->
<aside class="sidebar" id="sidebar" role="navigation" aria-label="Main navigation">

 <?php include 'partials/sidebar.php'; ?>  

</aside>

<!-- ============================================================
     MAIN WRAPPER
============================================================ -->
<div class="main-wrapper">

  <!-- ============================================================
       TOP HEADER
  ============================================================ -->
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
        <h1 class="page-title">Shipments</h1>
        <p class="page-subtitle">Manage your shipments and track their progress seamlessly to ensure fast and efficient delivery.</p>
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

    <!-- ============================================================
         KPI CARDS ROW
    ============================================================ -->
    <section class="kpi-row" aria-label="Key performance indicators">

      <!-- Card 1: Total Shipments -->
      <article class="kpi-card blue" aria-label="Total Shipments">
        <div class="kpi-top">
          <div class="kpi-icon blue">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M1 3h15v13H1z" fill="none" stroke="#2563eb" stroke-width="2" stroke-linejoin="round"/>
              <path d="M16 8h4l3 4v4h-7V8z" fill="none" stroke="#2563eb" stroke-width="2" stroke-linejoin="round"/>
              <circle cx="5.5" cy="18.5" r="2.5" fill="none" stroke="#2563eb" stroke-width="2"/>
              <circle cx="18.5" cy="18.5" r="2.5" fill="none" stroke="#2563eb" stroke-width="2"/>
            </svg>
          </div>
          <span class="kpi-badge badge-green">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7" stroke="#059669" stroke-width="2.5" stroke-linecap="round"/></svg>
            +8.4%
          </span>
        </div>
        <div class="kpi-metric">128</div>
        <div class="kpi-label">Total Shipments</div>
        <div class="kpi-divider"></div>
        <div class="kpi-footer">Last month: <strong>118</strong></div>
      </article>

      <!-- Card 2: In Transit -->
      <article class="kpi-card orange" aria-label="In Transit">
        <div class="kpi-top">
          <div class="kpi-icon orange">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" stroke="#f59e0b" stroke-width="2"/>
              <path d="M12 6v6l4 2" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </div>
          <span class="kpi-badge badge-orange">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7" stroke="#d97706" stroke-width="2.5" stroke-linecap="round"/></svg>
            +2.4%
          </span>
        </div>
        <div class="kpi-metric">42</div>
        <div class="kpi-label">In Transit</div>
        <div class="kpi-divider"></div>
        <div class="kpi-footer">Last month: <strong>41</strong></div>
      </article>

      <!-- Card 3: Delivered -->
      <article class="kpi-card green" aria-label="Delivered">
        <div class="kpi-top">
          <div class="kpi-icon green">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="#10b981" stroke-width="2" stroke-linecap="round"/>
              <path d="M22 4L12 14.01l-3-3" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="kpi-badge badge-green">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7" stroke="#059669" stroke-width="2.5" stroke-linecap="round"/></svg>
            +9.5%
          </span>
        </div>
        <div class="kpi-metric">69</div>
        <div class="kpi-label">Delivered</div>
        <div class="kpi-divider"></div>
        <div class="kpi-footer">Last month: <strong>63</strong></div>
      </article>

      <!-- Card 4: Exception -->
      <article class="kpi-card red" aria-label="Exception">
        <div class="kpi-top">
          <div class="kpi-icon red">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="#ef4444" stroke-width="2" stroke-linejoin="round"/>
              <path d="M12 9v4M12 17h.01" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </div>
          <span class="kpi-badge badge-red">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/></svg>
            +13.3%
          </span>
        </div>
        <div class="kpi-metric">17</div>
        <div class="kpi-label">Exception</div>
        <div class="kpi-divider"></div>
        <div class="kpi-footer">Last month: <strong>15</strong></div>
      </article>

      <!-- Card 5: Refund Rate -->
      <article class="kpi-card purple" aria-label="Refund Rate">
        <div class="kpi-top">
          <div class="kpi-icon purple">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M3 10h10a8 8 0 018 8v2M3 10l6-6M3 10l6 6" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="kpi-badge badge-red">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/></svg>
            +3.4%
          </span>
        </div>
        <div class="kpi-metric">4.2%</div>
        <div class="kpi-label">Refund Rate</div>
        <div class="kpi-divider"></div>
        <div class="kpi-footer">Last month: <strong>15</strong></div>
      </article>

    </section>

    <!-- ============================================================
         MAIN LOWER SECTION
    ============================================================ -->
    <div class="main-lower">

      <!-- ============================================================
           SHIPMENT OVERVIEW TABLE CARD
      ============================================================ -->
      <section class="card" aria-label="Shipment overview table">
        <div class="card-header">
          <div class="card-header-top">
            <div>
              <div class="card-title">Shipment Overview</div>
              <div class="card-subtitle">128 Shipments</div>
            </div>
          </div>
          <!-- Tabs + Search -->
          <div class="table-controls" style="padding-bottom: 0; margin-bottom: 0;">
            <div class="tab-group" role="tablist" aria-label="Shipment status filter">
              <button class="tab-btn active" role="tab" aria-selected="true" onclick="switchTab(this, 'all')">All</button>
              <button class="tab-btn" role="tab" aria-selected="false" onclick="switchTab(this, 'transit')">In Transit</button>
              <button class="tab-btn" role="tab" aria-selected="false" onclick="switchTab(this, 'delivered')">Delivered</button>
              <button class="tab-btn" role="tab" aria-selected="false" onclick="switchTab(this, 'exception')">Exception</button>
            </div>
            <div class="table-search">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8" stroke="#94a3b8" stroke-width="2"/>
                <path d="M21 21l-4.35-4.35" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
              </svg>
              <input type="text" id="tableSearch" placeholder="Search shipments..." oninput="filterTable()" aria-label="Search table" />
            </div>
          </div>
          <!-- tab underline spacer -->
          <div style="height: 0; border-bottom: 1px solid transparent;"></div>
        </div>

        <!-- Table -->
        <div class="table-wrap">
          <table id="shipmentTable" aria-label="Shipments list">
            <thead>
              <tr>
                <th style="width:36px;"><input type="checkbox" class="custom-check" id="selectAll" onchange="toggleAll(this)" aria-label="Select all" /></th>
                <th>Shipment ID</th>
                <th>Tracking ID</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Courier</th>
                <th>Status</th>
                <th>Action</th>
                <th>View</th>
              </tr>
            </thead>
            <tbody id="tableBody">

              <!-- Row 1 -->
              <tr data-status="delivered">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1021</span></td>
                <td><span class="td-track-id">TRK-TCS-908721</span></td>
                <td><span class="td-order-id">OD##-7291</span></td>
                <td><span class="td-customer">Emma Thompson</span></td>
                <td><span class="td-courier courier-tcs">TCS</span></td>
                <td><span class="status-pill pill-delivered">Delivered</span></td>
                <td><button class="action-track">Track</button></td>
                <td><a class="view-link" href="#">View</a></td>
              </tr>

              <!-- Row 2 -->
              <tr data-status="transit">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1019</span></td>
                <td><span class="td-track-id">TRK-LPD-775431</span></td>
                <td><span class="td-order-id">OD##-7289</span></td>
                <td><span class="td-customer">Liam Johnson</span></td>
                <td><span class="td-courier courier-leopard">Leopard</span></td>
                <td><span class="status-pill pill-transit">In Transit</span></td>
                <td><button class="action-track">Track</button></td>
                <td><a class="view-link" href="#">View</a></td>
              </tr>

              <!-- Row 3 -->
              <tr data-status="exception">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1017</span></td>
                <td><span class="td-track-id">TRK-TCS-662314</span></td>
                <td><span class="td-order-id">OD##-7294</span></td>
                <td><span class="td-customer">Sofia Martinez</span></td>
                <td><span class="td-courier courier-tcs">TCS</span></td>
                <td><span class="status-pill pill-exception">Exception</span></td>
                <td><button class="action-view">View</button></td>
                <td><button class="more-btn" title="More options">···</button></td>
              </tr>

              <!-- Row 4 -->
              <tr data-status="delivered">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1013</span></td>
                <td><span class="td-track-id">TRK-DRZ-451908</span></td>
                <td><span class="td-order-id">OD##-7277</span></td>
                <td><span class="td-customer">Olivia Chen</span></td>
                <td><span class="td-courier courier-daraz">Daraz</span></td>
                <td><span class="status-pill pill-delivered">Delivered</span></td>
                <td><button class="action-track">Track</button></td>
                <td><a class="view-link" href="#">View</a></td>
              </tr>

              <!-- Row 5 -->
              <tr data-status="exception">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1009</span></td>
                <td><span class="td-track-id">TRK-LPD-118234</span></td>
                <td><span class="td-order-id">OD##-7271</span></td>
                <td><span class="td-customer">Ahsan Iqbal</span></td>
                <td><span class="td-courier courier-leopard">Leopard</span></td>
                <td><span class="status-pill pill-exception">Exception</span></td>
                <td><button class="action-view">View</button></td>
                <td><a class="view-link" href="#">View</a></td>
              </tr>

              <!-- Row 6 -->
              <tr data-status="transit">
                <td><input type="checkbox" class="custom-check row-check" aria-label="Select row" /></td>
                <td><span class="td-ship-id">SHP##-1004</span></td>
                <td><span class="td-track-id">TRK-TCS-332891</span></td>
                <td><span class="td-order-id">OD##-7267</span></td>
                <td><span class="td-customer">James Wilson</span></td>
                <td><span class="td-courier courier-tcs">TCS</span></td>
                <td><span class="status-pill pill-transit">In Transit</span></td>
                <td><button class="action-track">Track</button></td>
                <td><a class="view-link" href="#">View</a></td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Footer / Pagination -->
        <div class="card-footer">
          <div class="pagination-info">Showing <strong>6</strong> of <strong>128</strong> shipments</div>
          <div class="pagination-btns">
            <button class="page-btn" aria-label="Previous page">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn" aria-label="Next page">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
          </div>
        </div>
      </section>

      <!-- ============================================================
           RIGHT PANEL
      ============================================================ -->
      <aside class="right-panel" aria-label="Analytics and exceptions">

        <!-- ============================================================
             ANALYTICS CARD
        ============================================================ -->
        <div class="card analytics-card">
          <div class="analytics-header">
            <div>
              <div class="card-title">Shipment Status</div>
              <div class="card-subtitle">Last 30 Days</div>
            </div>
            <a class="view-all-link" href="#">View All</a>
          </div>

          <!-- Donut Chart -->
          <div class="donut-section">
            <div class="donut-wrap">
              <svg class="donut-svg" viewBox="0 0 100 100" aria-label="Donut chart">
                <!-- background ring -->
                <circle class="donut-bg" cx="50" cy="50" r="38"/>
                <!-- delivered segment (69/128 = 53.9%) -->
                <circle class="donut-delivered" cx="50" cy="50" r="38"
                  stroke-dasharray="238.76"
                  stroke-dashoffset="110"/>
                <!-- in transit segment (42/128 = 32.8%) offset after delivered -->
                <circle class="donut-transit" cx="50" cy="50" r="38"
                  stroke-dasharray="238.76"
                  stroke-dashoffset="160.6"
                  style="transform: rotate(calc(-90deg + 53.9% * 360deg / 100)); transform-origin: 50px 50px;"/>
                <!-- exception segment (17/128 = 13.3%) -->
                <circle class="donut-exception" cx="50" cy="50" r="38"
                  stroke-dasharray="238.76"
                  stroke-dashoffset="207"
                  style="transform: rotate(calc(-90deg + 86.7% * 360deg / 100)); transform-origin: 50px 50px;"/>
              </svg>
              <div class="donut-center">
                <div class="donut-pct">54%</div>
                <div class="donut-lbl">Delivered</div>
              </div>
            </div>

            <!-- Legend -->
            <div class="donut-legend">
              <div class="legend-item">
                <div class="legend-left">
                  <div class="legend-dot" style="background:#10b981;"></div>
                  <span class="legend-name">Delivered</span>
                </div>
                <span class="legend-count">69</span>
              </div>
              <div class="legend-item">
                <div class="legend-left">
                  <div class="legend-dot" style="background:#3b82f6;"></div>
                  <span class="legend-name">In Transit</span>
                </div>
                <span class="legend-count">42</span>
              </div>
              <div class="legend-item">
                <div class="legend-left">
                  <div class="legend-dot" style="background:#ef4444;"></div>
                  <span class="legend-name">Exception</span>
                </div>
                <span class="legend-count">17</span>
              </div>
            </div>
          </div>

          <!-- Divider -->
          <div style="height:1px; background: var(--gray-100); margin: 0 -22px;"></div>

          <!-- Delivery Performance -->
          <div class="perf-section">
            <div class="perf-title">Delivery Performance</div>

            <div class="perf-item">
              <div class="perf-row">
                <span class="perf-label">On Time</span>
                <span class="perf-value">17 <span style="color:var(--gray-400);font-weight:400;">(52%)</span></span>
              </div>
              <div class="perf-bar-bg">
                <div class="perf-bar bar-green" style="width: 52%;"></div>
              </div>
            </div>

            <div class="perf-item">
              <div class="perf-row">
                <span class="perf-label">Delayed</span>
                <span class="perf-value">16 <span style="color:var(--gray-400);font-weight:400;">(48%)</span></span>
              </div>
              <div class="perf-bar-bg">
                <div class="perf-bar bar-orange" style="width: 48%;"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- ============================================================
             RECENT EXCEPTIONS CARD
        ============================================================ -->
        <div class="card exceptions-card">
          <div class="exc-header">
            <div>
              <div class="card-title">Recent Exceptions</div>
              <div class="card-subtitle" style="margin-top:2px;">Active issues</div>
            </div>
            <a class="view-all-link" href="#">View All</a>
          </div>

          <!-- Exception 1 -->
          <div class="exc-item">
            <div class="exc-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="#ef4444" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9v4M12 17h.01" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="exc-body">
              <div class="exc-name">Ahmed Qureshi</div>
              <div class="exc-desc">Tracking issue. Please update tracking info.</div>
              <div class="exc-time">
                <svg width="10" height="10" fill="none" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" stroke="#94a3b8" stroke-width="2"/>
                  <path d="M12 6v6l4 2" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Jun 29, 2025, 11:03 PM
              </div>
            </div>
          </div>

          <!-- Exception 2 -->
          <div class="exc-item">
            <div class="exc-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="#ef4444" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9v4M12 17h.01" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="exc-body">
              <div class="exc-name">Sofia Martinez</div>
              <div class="exc-desc">Delivery has incorrect address.</div>
              <div class="exc-time">
                <svg width="10" height="10" fill="none" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" stroke="#94a3b8" stroke-width="2"/>
                  <path d="M12 6v6l4 2" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Jun 28, 2025, 11:15 PM
              </div>
            </div>
          </div>

          <!-- Exception 3 -->
          <div class="exc-item">
            <div class="exc-icon">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="#ef4444" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9v4M12 17h.01" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="exc-body">
              <div class="exc-name">Ahsan Iqbal</div>
              <div class="exc-desc">Shipment returned to sender.</div>
              <div class="exc-time">
                <svg width="10" height="10" fill="none" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" stroke="#94a3b8" stroke-width="2"/>
                  <path d="M12 6v6l4 2" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Jun 28, 2025, 10:45 PM
              </div>
            </div>
          </div>

        </div><!-- /exceptions-card -->

      </aside><!-- /right-panel -->

    </div><!-- /main-lower -->

  </main><!-- /page-content -->
</div><!-- /main-wrapper -->

<!-- ============================================================
     JAVASCRIPT
============================================================ -->
<script>
  /* ============================================================
     SIDEBAR TOGGLE (mobile)
  ============================================================ */
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
  }

  /* ============================================================
     TAB FILTER
  ============================================================ */
  function switchTab(btn, filter) {
    // update tab active state
    const tabs = btn.closest('.tab-group').querySelectorAll('.tab-btn');
    tabs.forEach(t => {
      t.classList.remove('active');
      t.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');

    // filter rows
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(row => {
      const status = row.getAttribute('data-status');
      if (filter === 'all') {
        row.style.display = '';
      } else if (filter === 'transit' && status === 'transit') {
        row.style.display = '';
      } else if (filter === 'delivered' && status === 'delivered') {
        row.style.display = '';
      } else if (filter === 'exception' && status === 'exception') {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });

    updatePaginationInfo();
  }

  /* ============================================================
     TABLE SEARCH FILTER
  ============================================================ */
  function filterTable() {
    const query = document.getElementById('tableSearch').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(query) ? '' : 'none';
    });
    updatePaginationInfo();
  }

  /* ============================================================
     UPDATE PAGINATION INFO
  ============================================================ */
  function updatePaginationInfo() {
    const visible = Array.from(document.querySelectorAll('#tableBody tr')).filter(r => r.style.display !== 'none').length;
    const info = document.querySelector('.pagination-info');
    if (info) {
      info.innerHTML = `Showing <strong>${visible}</strong> of <strong>128</strong> shipments`;
    }
  }

  /* ============================================================
     SELECT ALL CHECKBOX
  ============================================================ */
  function toggleAll(masterCb) {
    const checks = document.querySelectorAll('.row-check');
    checks.forEach(cb => { cb.checked = masterCb.checked; });
  }

  /* keep master checkbox in sync with row checks */
  document.querySelectorAll('.row-check').forEach(cb => {
    cb.addEventListener('change', () => {
      const all = document.querySelectorAll('.row-check');
      const checked = document.querySelectorAll('.row-check:checked');
      const master = document.getElementById('selectAll');
      master.indeterminate = checked.length > 0 && checked.length < all.length;
      master.checked = checked.length === all.length;
    });
  });

  /* ============================================================
     PAGINATION BUTTON HIGHLIGHT
  ============================================================ */
  document.querySelectorAll('.page-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const group = document.querySelectorAll('.page-btn');
      group.forEach(b => b.classList.remove('active'));
      if (!this.querySelector('svg')) {
        this.classList.add('active');
      }
    });
  });

  /* ============================================================
     NAV ITEM CLICK (highlight switching)
  ============================================================ */
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', function () {
      document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });

  /* ============================================================
     CLOSE SIDEBAR ON RESIZE
  ============================================================ */
  window.addEventListener('resize', () => {
    if (window.innerWidth > 900) {
      document.getElementById('sidebar').classList.remove('open');
      document.getElementById('overlay').classList.remove('show');
    }
  });
</script>

</body>
</html>
