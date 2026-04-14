

<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – Returns Management</title>
  <link rel="stylesheet" href="assets/css/return.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

</head>
<body>



<!-- =============================================
     LAYOUT WRAPPER
============================================= -->
<div class="layout">

  <!-- =============================================
       SIDEBAR
  ============================================= -->
  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Main Navigation">

 e
  </aside>

  <!-- Sidebar overlay (mobile) -->
  <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

  <!-- =============================================
       MAIN CONTENT
  ============================================= -->
  <main class="main" id="mainContent">

    <!-- TOP HEADER -->
    <header class="top-header" role="banner">

        
<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>

    </header>

    <!-- PAGE CONTENT -->
    <div class="page-content">

      <!-- PAGE HEADER -->
      <section class="page-header" aria-labelledby="pageTitle">
        <div class="page-title-block">
          <h1 class="page-title" id="pageTitle">Returns</h1>
          <p class="page-subtitle">Manage and monitor customer return requests and statuses.</p>
        </div>
        <div class="page-actions">
          <button class="btn btn-outline" id="exportBtn" aria-label="Export returns">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="7 10 12 15 17 10"/>
              <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export
          </button>
          <button class="btn btn-primary" id="createReturnBtn" aria-label="Create new return">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="5" x2="12" y2="19"/>
              <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Create Return
          </button>
        </div>
      </section>

      <!-- FILTER / TABS BAR -->
      <div class="filter-bar" role="toolbar" aria-label="Filter returns">

        <!-- Tabs -->
        <div class="tabs-group" role="tablist">
          <button class="tab-btn active" role="tab" aria-selected="true" data-tab="all">All</button>
          <button class="tab-btn" role="tab" aria-selected="false" data-tab="completed">Completed</button>
          <button class="tab-btn" role="tab" aria-selected="false" data-tab="pending">Pending</button>
          <button class="tab-btn" role="tab" aria-selected="false" data-tab="in-review">In Review</button>
          <button class="tab-btn" role="tab" aria-selected="false" data-tab="declined">Declined</button>
        </div>

        <!-- Filter controls -->
        <div class="filter-controls">
          <select class="filter-select" id="statusFilter" aria-label="Filter by status">
            <option value="">All Status</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="in-review">In Review</option>
            <option value="declined">Declined</option>
          </select>
          <select class="filter-select" id="warehouseFilter" aria-label="Filter by warehouse">
            <option value="">All Warehouses</option>
            <option value="main">Main Warehouse</option>
            <option value="karachi">Karachi Warehouse</option>
            <option value="lahore">Lahore Warehouse</option>
            <option value="islamabad">Islamabad Warehouse</option>
          </select>
          <button class="btn-apply" id="applyFiltersBtn">Apply Changes</button>
        </div>

      </div>

      <!-- STATS CARDS -->
      <section class="stats-grid" aria-label="Returns summary statistics">

        <!-- Card 1: Completed -->
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon-wrap green" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
            </div>
            <span class="stat-badge up" aria-label="Growth positive 5.2 percent">+5.2%</span>
          </div>
          <div class="stat-value">38</div>
          <div class="stat-label">Completed Returns</div>
          <div class="stat-divider green"></div>
        </div>

        <!-- Card 2: Pending -->
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon-wrap orange" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
            <span class="stat-badge up" aria-label="Growth positive 3.1 percent">+3.1%</span>
          </div>
          <div class="stat-value">21</div>
          <div class="stat-label">Pending Returns</div>
          <div class="stat-divider orange"></div>
        </div>

        <!-- Card 3: In Review -->
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon-wrap purple" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              </svg>
            </div>
            <span class="stat-badge down" aria-label="Growth negative 1.2 percent">-1.2%</span>
          </div>
          <div class="stat-value">8</div>
          <div class="stat-label">In Review Returns</div>
          <div class="stat-divider purple"></div>
        </div>

        <!-- Card 4: Declined -->
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon-wrap red" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
              </svg>
            </div>
            <span class="stat-badge down" aria-label="Growth negative 0.8 percent">-0.8%</span>
          </div>
          <div class="stat-value">7</div>
          <div class="stat-label">Declined Returns</div>
          <div class="stat-divider red"></div>
        </div>

      </section>

      <!-- RETURNS TABLE CARD -->
      <section class="table-card" aria-labelledby="tableTitle">

        <!-- Table card header -->
        <div class="table-card-header">
          <div class="table-mini-tabs" role="tablist" aria-label="Table filter tabs">
            <button class="mini-tab active" role="tab" aria-selected="true" data-mini-tab="return-id">Return ID</button>
            <button class="mini-tab" role="tab" aria-selected="false" data-mini-tab="customer">Customer</button>
            <button class="mini-tab" role="tab" aria-selected="false" data-mini-tab="pending">Pending</button>
            <button class="mini-tab" role="tab" aria-selected="false" data-mini-tab="in-review">In Review</button>
            <button class="mini-tab" role="tab" aria-selected="false" data-mini-tab="declined">Declined</button>
          </div>
          <div class="table-header-actions">
            <select class="filter-select" id="userFilter" aria-label="Filter by user">
              <option value="">All Users</option>
              <option value="michael-lee">Michael Lee</option>
              <option value="sarah-patel">Sarah Patel</option>
              <option value="john-doe">John Doe</option>
              <option value="sarah-anderson">Sarah Anderson</option>
              <option value="ethan-davis">Ethan Davis</option>
            </select>
            <button class="btn-apply" id="applyTableFiltersBtn">Apply Changes</button>
          </div>
        </div>

        <!-- Table wrapper -->
        <div class="table-wrap" role="region" aria-label="Returns data table" tabindex="0">
          <table id="returnsTable">
            <caption class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;">Returns list table</caption>
            <thead>
              <tr>
                <th scope="col">Return ID</th>
                <th scope="col">Customer</th>
                <th scope="col">Product</th>
                <th scope="col">Return Reason</th>
                <th scope="col">Status</th>
                <th scope="col">Date</th>
              </tr>
            </thead>
            <tbody id="tableBody">

              <!-- Row 1 -->
              <tr data-status="completed" data-customer="michael lee" data-id="ret-0010">
                <td><span class="td-return-id">RET-0010</span></td>
                <td>
                  <div class="td-customer">
                    <div class="cust-avatar" aria-hidden="true">ML</div>
                    <span class="cust-name">Michael Lee</span>
                  </div>
                </td>
                <td><span class="td-product" title="Smartwatch Model S">Smartwatch Model S</span></td>
                <td><span class="td-reason" title="Defective product">Defective product</span></td>
                <td><span class="badge badge-completed">Completed</span></td>
                <td><span class="td-date">June 28, 2025</span></td>
              </tr>

              <!-- Row 2 -->
              <tr data-status="pending" data-customer="sarah patel" data-id="ret-0009">
                <td><span class="td-return-id">RET-0009</span></td>
                <td>
                  <div class="td-customer">
                    <div class="cust-avatar" aria-hidden="true" style="background: linear-gradient(135deg,#f59e0b,#f97316);">SP</div>
                    <span class="cust-name">Sarah Patel</span>
                  </div>
                </td>
                <td><span class="td-product" title="Laptop Pro 15-inch">Laptop Pro 15-inch</span></td>
                <td><span class="td-reason" title="Wrong item received">Wrong item received</span></td>
                <td><span class="badge badge-pending">Pending</span></td>
                <td><span class="td-date">June 27, 2025</span></td>
              </tr>

              <!-- Row 3 -->
              <tr data-status="in-review" data-customer="john doe" data-id="ret-0008">
                <td><span class="td-return-id">RET-0008</span></td>
                <td>
                  <div class="td-customer">
                    <div class="cust-avatar" aria-hidden="true" style="background: linear-gradient(135deg,#8b5cf6,#7c3aed);">JD</div>
                    <span class="cust-name">John Doe</span>
                  </div>
                </td>
                <td><span class="td-product" title="Wireless Headphones">Wireless Headphones</span></td>
                <td><span class="td-reason" title="Performance issues">Performance issues</span></td>
                <td><span class="badge badge-review">In Review</span></td>
                <td><span class="td-date">June 25, 2025</span></td>
              </tr>

              <!-- Row 4 -->
              <tr data-status="declined" data-customer="sarah anderson" data-id="ret-0007">
                <td><span class="td-return-id">RET-0007</span></td>
                <td>
                  <div class="td-customer">
                    <div class="cust-avatar" aria-hidden="true" style="background: linear-gradient(135deg,#ef4444,#dc2626);">SA</div>
                    <span class="cust-name">Sarah Anderson</span>
                  </div>
                </td>
                <td><span class="td-product" title="Smartphone Model A">Smartphone Model A</span></td>
                <td><span class="td-reason" title="Damaged in transit">Damaged in transit</span></td>
                <td><span class="badge badge-declined">Declined</span></td>
                <td><span class="td-date">June 24, 2025</span></td>
              </tr>

              <!-- Row 5 -->
              <tr data-status="completed" data-customer="ethan davis" data-id="ret-0005">
                <td><span class="td-return-id">RET-0005</span></td>
                <td>
                  <div class="td-customer">
                    <div class="cust-avatar" aria-hidden="true" style="background: linear-gradient(135deg,#22c55e,#16a34a);">ED</div>
                    <span class="cust-name">Ethan Davis</span>
                  </div>
                </td>
                <td><span class="td-product" title="Bluetooth Speaker X3">Bluetooth Speaker X3</span></td>
                <td><span class="td-reason" title="Changed mind">Changed mind</span></td>
                <td><span class="badge badge-completed">Completed</span></td>
                <td><span class="td-date">June 20, 2025</span></td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Table footer / pagination -->
        <div class="table-footer">
          <div class="table-showing" aria-live="polite">
            Showing <span>1 to 5</span> of <span>82</span> returns
          </div>
          <nav class="pagination" aria-label="Table pagination">
            <button class="page-btn" aria-label="First page" id="pgFirst" disabled>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
            </button>
            <button class="page-btn" aria-label="Previous page" id="pgPrev" disabled>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button class="page-btn active" aria-label="Page 1" aria-current="page" data-page="1">1</button>
            <button class="page-btn" aria-label="Page 2" data-page="2">2</button>
            <button class="page-btn" aria-label="Page 3" data-page="3">3</button>
            <button class="page-btn" aria-label="Next page" id="pgNext">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
            <button class="page-btn" aria-label="Last page" id="pgLast">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
            </button>
          </nav>
        </div>

      </section>
      <!-- end table card -->

    </div>
    <!-- end page-content -->

  </main>
  <!-- end main -->

</div>
<!-- end layout -->

<!-- =============================================
     CREATE RETURN MODAL
============================================= -->
<div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal" id="modal">

    <!-- Modal Header -->
    <div class="modal-header">
      <div class="modal-title-wrap">
        <h2 class="modal-title" id="modalTitle">Create New Return</h2>
        <p class="modal-subtitle">Fill in the details to create a return request.</p>
      </div>
      <button class="modal-close-btn" id="modalCloseBtn" aria-label="Close modal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- Modal Body / Form -->
    <div class="modal-body">
      <form id="createReturnForm" novalidate>
        <div class="form-grid">

          <!-- Return ID -->
          <div class="form-group">
            <label class="form-label" for="fReturnId">Return ID<span class="req">*</span></label>
            <input type="text" class="form-input" id="fReturnId" name="returnId" placeholder="Enter return ID" autocomplete="off"/>
            <span class="field-error" id="errReturnId">Return ID is required.</span>
          </div>

          <!-- Customer Name -->
          <div class="form-group">
            <label class="form-label" for="fCustomer">Customer Name<span class="req">*</span></label>
            <input type="text" class="form-input" id="fCustomer" name="customer" placeholder="Enter customer name" autocomplete="off"/>
            <span class="field-error" id="errCustomer">Customer name is required.</span>
          </div>

          <!-- Product -->
          <div class="form-group">
            <label class="form-label" for="fProduct">Product<span class="req">*</span></label>
            <input type="text" class="form-input" id="fProduct" name="product" placeholder="Enter product name" autocomplete="off"/>
            <span class="field-error" id="errProduct">Product name is required.</span>
          </div>

          <!-- Order ID -->
          <div class="form-group">
            <label class="form-label" for="fOrderId">Order ID<span class="req">*</span></label>
            <input type="text" class="form-input" id="fOrderId" name="orderId" placeholder="Enter order ID" autocomplete="off"/>
            <span class="field-error" id="errOrderId">Order ID is required.</span>
          </div>

          <!-- Return Reason -->
          <div class="form-group">
            <label class="form-label" for="fReason">Return Reason<span class="req">*</span></label>
            <select class="form-select" id="fReason" name="reason">
              <option value="">Select a reason</option>
              <option value="defective-product">Defective Product</option>
              <option value="wrong-item">Wrong Item Received</option>
              <option value="damaged-transit">Damaged in Transit</option>
              <option value="performance-issues">Performance Issues</option>
              <option value="changed-mind">Changed Mind</option>
              <option value="other">Other</option>
            </select>
            <span class="field-error" id="errReason">Return reason is required.</span>
          </div>

          <!-- Status -->
          <div class="form-group">
            <label class="form-label" for="fStatus">Status<span class="req">*</span></label>
            <select class="form-select" id="fStatus" name="status">
              <option value="">Select status</option>
              <option value="pending">Pending</option>
              <option value="in-review">In Review</option>
              <option value="completed">Completed</option>
              <option value="declined">Declined</option>
            </select>
            <span class="field-error" id="errStatus">Status is required.</span>
          </div>

          <!-- Warehouse -->
          <div class="form-group">
            <label class="form-label" for="fWarehouse">Warehouse<span class="req">*</span></label>
            <select class="form-select" id="fWarehouse" name="warehouse">
              <option value="">Select warehouse</option>
              <option value="main">Main Warehouse</option>
              <option value="karachi">Karachi Warehouse</option>
              <option value="lahore">Lahore Warehouse</option>
              <option value="islamabad">Islamabad Warehouse</option>
            </select>
            <span class="field-error" id="errWarehouse">Warehouse is required.</span>
          </div>

          <!-- Return Date -->
          <div class="form-group">
            <label class="form-label" for="fDate">Return Date<span class="req">*</span></label>
            <input type="date" class="form-input" id="fDate" name="date"/>
            <span class="field-error" id="errDate">Return date is required.</span>
          </div>

          <!-- Notes (full width) -->
          <div class="form-group full">
            <label class="form-label" for="fNotes">Notes</label>
            <textarea class="form-textarea" id="fNotes" name="notes" placeholder="Additional notes..."></textarea>
          </div>

        </div>
      </form>
    </div>

    <!-- Modal Footer -->
    <div class="modal-footer">
      <button class="btn-cancel" id="modalCancelBtn">Cancel</button>
      <button class="btn-submit" id="modalSubmitBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
          <line x1="12" y1="22.08" x2="12" y2="12"/>
        </svg>
        Create Return
      </button>
    </div>

  </div>
</div>

<!-- =============================================
     TOAST CONTAINER
============================================= -->
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

<!-- =============================================
     JAVASCRIPT
============================================= -->
<script>
  /* =============================================
     SIDEBAR TOGGLE (mobile)
  ============================================= */
  const sidebar        = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const hamburgerBtn   = document.getElementById('hamburgerBtn');

  function openSidebar() {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('open');
    hamburgerBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('open');
    hamburgerBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  hamburgerBtn.addEventListener('click', () => {
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
  });

  sidebarOverlay.addEventListener('click', closeSidebar);

  /* =============================================
     NAV ITEM CLICK HIGHLIGHT
  ============================================= */
  const navItems = document.querySelectorAll('.nav-item');
  navItems.forEach(item => {
    item.addEventListener('click', () => {
      navItems.forEach(n => n.classList.remove('active'));
      item.classList.add('active');
    });
    item.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        item.click();
      }
    });
  });

  /* =============================================
     MAIN TABS (filter bar)
  ============================================= */
  const tabBtns = document.querySelectorAll('.tab-btn');
  const tableRows = document.querySelectorAll('#tableBody tr');

  function filterTableByStatus(status) {
    let visibleCount = 0;
    tableRows.forEach(row => {
      const rowStatus = row.getAttribute('data-status');
      const show = (status === 'all' || rowStatus === status);
      row.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });
    updateShowingText(visibleCount);
  }

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => {
        b.classList.remove('active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');

      const tab = btn.getAttribute('data-tab');
      filterTableByStatus(tab);
    });
  });

  /* =============================================
     MINI TABS (table header)
  ============================================= */
  const miniTabs = document.querySelectorAll('.mini-tab');
  miniTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      miniTabs.forEach(t => {
        t.classList.remove('active');
        t.setAttribute('aria-selected', 'false');
      });
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');
    });
  });

  /* =============================================
     SEARCH FILTERING
  ============================================= */
  const searchInput = document.getElementById('searchInput');
  searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim().toLowerCase();
    let count = 0;
    tableRows.forEach(row => {
      const text = row.innerText.toLowerCase();
      const match = text.includes(query);
      row.style.display = match ? '' : 'none';
      if (match) count++;
    });
    updateShowingText(count);
  });

  /* =============================================
     STATUS FILTER
  ============================================= */
  function applyDropdownFilters() {
    const status = document.getElementById('statusFilter').value;
    const user   = document.getElementById('userFilter').value;

    let count = 0;
    tableRows.forEach(row => {
      const rowStatus   = row.getAttribute('data-status');
      const rowCustomer = row.getAttribute('data-customer');

      const statusMatch = !status || rowStatus === status;
      const userMatch   = !user || rowCustomer.replace(/\s+/g, '-') === user;
      const show = statusMatch && userMatch;

      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    updateShowingText(count);
    showToast('Filters applied successfully.', 'success');
  }

  document.getElementById('applyFiltersBtn').addEventListener('click', applyDropdownFilters);
  document.getElementById('applyTableFiltersBtn').addEventListener('click', applyDropdownFilters);

  /* =============================================
     SHOWING TEXT HELPER
  ============================================= */
  function updateShowingText(visible) {
    const el = document.querySelector('.table-showing');
    if (el) {
      el.innerHTML = `Showing <span>1 to ${visible}</span> of <span>82</span> returns`;
    }
  }

  /* =============================================
     EXPORT BUTTON
  ============================================= */
  document.getElementById('exportBtn').addEventListener('click', () => {
    showToast('Export initiated. Your file will be ready shortly.', 'success');
  });

  /* =============================================
     PAGINATION
  ============================================= */
  let currentPage = 1;
  const totalPages = 17;
  const pageBtns = document.querySelectorAll('.page-btn[data-page]');

  pageBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      pageBtns.forEach(b => {
        b.classList.remove('active');
        b.removeAttribute('aria-current');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-current', 'page');
      currentPage = parseInt(btn.getAttribute('data-page'), 10);
      updatePaginationControls();
    });
  });

  document.getElementById('pgPrev').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      updatePaginationControls();
    }
  });

  document.getElementById('pgNext').addEventListener('click', () => {
    if (currentPage < totalPages) {
      currentPage++;
      updatePaginationControls();
    }
  });

  document.getElementById('pgFirst').addEventListener('click', () => {
    currentPage = 1;
    updatePaginationControls();
  });

  document.getElementById('pgLast').addEventListener('click', () => {
    currentPage = totalPages;
    updatePaginationControls();
  });

  function updatePaginationControls() {
    document.getElementById('pgFirst').disabled = currentPage === 1;
    document.getElementById('pgPrev').disabled  = currentPage === 1;
    document.getElementById('pgNext').disabled  = currentPage === totalPages;
    document.getElementById('pgLast').disabled  = currentPage === totalPages;

    pageBtns.forEach(btn => {
      const pg = parseInt(btn.getAttribute('data-page'), 10);
      btn.classList.toggle('active', pg === currentPage);
      if (pg === currentPage) btn.setAttribute('aria-current', 'page');
      else btn.removeAttribute('aria-current');
    });
  }

  /* =============================================
     MODAL OPEN / CLOSE
  ============================================= */
  const modalOverlay  = document.getElementById('modalOverlay');
  const modal         = document.getElementById('modal');
  const createReturnBtn = document.getElementById('createReturnBtn');
  const modalCloseBtn   = document.getElementById('modalCloseBtn');
  const modalCancelBtn  = document.getElementById('modalCancelBtn');

  function openModal() {
    modalOverlay.classList.add('open');
    modalOverlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    // Focus first input
    setTimeout(() => {
      const firstInput = modal.querySelector('input, select, textarea');
      if (firstInput) firstInput.focus();
    }, 280);
  }

  function closeModal() {
    modalOverlay.classList.remove('open');
    modalOverlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    resetForm();
  }

  createReturnBtn.addEventListener('click', openModal);
  modalCloseBtn.addEventListener('click', closeModal);
  modalCancelBtn.addEventListener('click', closeModal);

  // Close on overlay click (not on modal itself)
  modalOverlay.addEventListener('click', (e) => {
    if (e.target === modalOverlay) closeModal();
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modalOverlay.classList.contains('open')) {
      closeModal();
    }
  });

  /* =============================================
     FORM VALIDATION & SUBMIT
  ============================================= */
  const requiredFields = [
    { id: 'fReturnId',  errId: 'errReturnId',  msg: 'Return ID is required.' },
    { id: 'fCustomer',  errId: 'errCustomer',   msg: 'Customer name is required.' },
    { id: 'fProduct',   errId: 'errProduct',    msg: 'Product name is required.' },
    { id: 'fOrderId',   errId: 'errOrderId',    msg: 'Order ID is required.' },
    { id: 'fReason',    errId: 'errReason',     msg: 'Return reason is required.' },
    { id: 'fStatus',    errId: 'errStatus',     msg: 'Status is required.' },
    { id: 'fWarehouse', errId: 'errWarehouse',  msg: 'Warehouse is required.' },
    { id: 'fDate',      errId: 'errDate',       msg: 'Return date is required.' },
  ];

  // Real-time error clearing on input
  requiredFields.forEach(({ id, errId }) => {
    const el = document.getElementById(id);
    el.addEventListener('input', () => clearFieldError(id, errId));
    el.addEventListener('change', () => clearFieldError(id, errId));
  });

  function clearFieldError(fieldId, errId) {
    const field = document.getElementById(fieldId);
    const err   = document.getElementById(errId);
    field.classList.remove('error');
    if (err) err.classList.remove('visible');
  }

  function validateForm() {
    let valid = true;
    requiredFields.forEach(({ id, errId, msg }) => {
      const el  = document.getElementById(id);
      const err = document.getElementById(errId);
      if (!el.value.trim()) {
        el.classList.add('error');
        if (err) { err.textContent = msg; err.classList.add('visible'); }
        valid = false;
      } else {
        el.classList.remove('error');
        if (err) err.classList.remove('visible');
      }
    });
    return valid;
  }

  function resetForm() {
    document.getElementById('createReturnForm').reset();
    requiredFields.forEach(({ id, errId }) => {
      const el  = document.getElementById(id);
      const err = document.getElementById(errId);
      el.classList.remove('error');
      if (err) err.classList.remove('visible');
    });
  }

  document.getElementById('modalSubmitBtn').addEventListener('click', () => {
    if (validateForm()) {
      closeModal();
      showToast('Return created successfully!', 'success');
    }
  });

  /* =============================================
     TOAST NOTIFICATION
  ============================================= */
  function showToast(message, type = 'success', duration = 3500) {
    const container = document.getElementById('toastContainer');

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    // Icon
    const iconSvg = type === 'success'
      ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`
      : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;

    toast.innerHTML = iconSvg + `<span>${message}</span>`;
    container.appendChild(toast);

    // Trigger animation
    requestAnimationFrame(() => {
      requestAnimationFrame(() => toast.classList.add('show'));
    });

    // Auto remove
    setTimeout(() => {
      toast.classList.remove('show');
      toast.classList.add('hide');
      setTimeout(() => toast.remove(), 400);
    }, duration);
  }

  /* =============================================
     KEYBOARD ACCESSIBILITY (nav items)
  ============================================= */
  document.querySelectorAll('.nav-item, .logout-btn, .header-avatar').forEach(el => {
    el.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        el.click();
      }
    });
  });

  /* =============================================
     INIT: set today's date as default in modal
  ============================================= */
  (function initDateField() {
    const dateEl = document.getElementById('fDate');
    const today = new Date().toISOString().split('T')[0];
    dateEl.value = today;
    dateEl.max = today;
  })();

</script>
</body>
</html>
