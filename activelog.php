<!DOCTYPE html>
<html lang="en">

<head>
  <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – Activity Logs</title>
  <link rel="stylesheet" href="assets/css/activelog.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

</head>

<body>
  <!-- ============================================================
     SIDEBAR OVERLAY (mobile)
============================================================ -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

  <!-- ============================================================
     APP SHELL
============================================================ -->
  <div class="app-shell">

    <!-- ==================== SIDEBAR ==================== -->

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
    <div class="main-content" id="mainContent">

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

      <!-- END SIDEBAR -->

      <!-- ==================== MAIN CONTENT ==================== -->


      <!-- END TOP HEADER -->

      <!-- PAGE CONTENT -->
      <main class="page-content">

        <!-- PAGE TITLE SECTION -->
        <section class="page-title-section">
          <div class="page-title-left">
            <h1>Activity Logs</h1>
            <p>Keep track of all user activities and system events.</p>
          </div>
          <div class="page-title-right">
            <button class="btn btn-outline" onclick="exportLogs()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
              </svg>
              Export
            </button>
            <button class="btn btn-primary" onclick="toggleFilterPanel()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="4" y1="6" x2="20" y2="6" />
                <line x1="8" y1="12" x2="16" y2="12" />
                <line x1="11" y1="18" x2="13" y2="18" />
              </svg>
              Filter
            </button>
          </div>
        </section>

        <!-- STATS STRIP -->
        <section class="stats-strip">
          <div class="stat-card">
            <div class="stat-icon blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                <polyline points="14 2 14 8 20 8" />
              </svg>
            </div>
            <div class="stat-info">
              <div class="stat-value" id="totalLogsCount">124</div>
              <div class="stat-label">Total Logs</div>
              <div class="stat-trend up">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="18 15 12 9 6 15" />
                </svg>
                +18 today
              </div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon green">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                <circle cx="12" cy="7" r="4" />
              </svg>
            </div>
            <div class="stat-info">
              <div class="stat-value">89</div>
              <div class="stat-label">User Activities</div>
              <div class="stat-trend up">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="18 15 12 9 6 15" />
                </svg>
                +12 today
              </div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon orange">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <line x1="8" y1="21" x2="16" y2="21" />
                <line x1="12" y1="17" x2="12" y2="21" />
              </svg>
            </div>
            <div class="stat-info">
              <div class="stat-value">35</div>
              <div class="stat-label">System Events</div>
              <div class="stat-trend neutral">
                — 6 automated
              </div>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon red">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
              </svg>
            </div>
            <div class="stat-info">
              <div class="stat-value">4</div>
              <div class="stat-label">Critical Actions</div>
              <div class="stat-trend up" style="color: var(--danger);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
                Needs review
              </div>
            </div>
          </div>
        </section>

        <!-- FILTER BAR -->
        <div class="filter-bar" id="filterBar">

          <!-- Tabs -->
          <div class="tab-group">
            <button class="tab-btn active" data-tab="all" onclick="switchTab(this, 'all')">All</button>
            <button class="tab-btn" data-tab="user" onclick="switchTab(this, 'user')">User Activities</button>
            <button class="tab-btn" data-tab="system" onclick="switchTab(this, 'system')">System Activities</button>
          </div>

          <div class="filter-divider"></div>

          <!-- Dropdown Filters -->
          <div class="filter-dropdowns">
            <div class="filter-select-wrap">
              <select class="filter-select" id="userFilter" onchange="applyFilters()">
                <option value="all">All Users</option>
                <option value="sarah-anderson">Sarah Anderson</option>
                <option value="sarah-patel">Sarah Patel</option>
                <option value="john-doe">John Doe</option>
                <option value="michael-lee">Michael Lee</option>
              </select>
              <svg class="select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </div>

            <div class="filter-select-wrap">
              <select class="filter-select" id="moduleFilter" onchange="applyFilters()">
                <option value="all">All Modules</option>
                <option value="orders">Orders</option>
                <option value="inventory">Inventory</option>
                <option value="users">Users</option>
                <option value="reports">Reports</option>
                <option value="products">Products</option>
              </select>
              <svg class="select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </div>
          </div>

          <!-- Right -->
          <div class="filter-bar-right">
            <span class="results-count">Showing <strong id="resultsShowing">10</strong> of <strong
                id="resultsTotal">124</strong> logs</span>
            <button class="apply-btn" onclick="applyFilters()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Apply Changes
            </button>
          </div>

        </div>

        <!-- LOG LIST CARD -->
        <div class="log-card">

          <!-- Card Header -->
          <div class="log-card-header">
            <div class="log-card-header-left">
              <span class="log-card-title">Recent Activity</span>
              <span class="log-count-badge" id="visibleBadge">10 entries</span>
            </div>
            <div class="log-card-header-right">
              <button class="sort-btn" onclick="toggleSort()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                  <line x1="3" y1="6" x2="21" y2="6" />
                  <line x1="6" y1="12" x2="18" y2="12" />
                  <line x1="9" y1="18" x2="15" y2="18" />
                </svg>
                Newest First
              </button>
              <div class="view-toggle">
                <button class="view-toggle-btn active" data-tooltip="List view">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="8" y1="6" x2="21" y2="6" />
                    <line x1="8" y1="12" x2="21" y2="12" />
                    <line x1="8" y1="18" x2="21" y2="18" />
                    <line x1="3" y1="6" x2="3.01" y2="6" />
                    <line x1="3" y1="12" x2="3.01" y2="12" />
                    <line x1="3" y1="18" x2="3.01" y2="18" />
                  </svg>
                </button>
                <button class="view-toggle-btn" data-tooltip="Compact view">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Log List -->
          <div class="log-list" id="logList"></div>

          <!-- Empty State -->
          <div class="empty-state" id="emptyState">
            <div class="empty-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
              </svg>
            </div>
            <h3>No logs found</h3>
            <p>Try adjusting your search terms or filters to find what you're looking for.</p>
            <button class="btn btn-outline" onclick="resetFilters()" style="margin-top:6px;">Clear Filters</button>
          </div>

          <!-- Pagination -->
          <div class="pagination-wrapper">
            <div class="pagination-info">
              Showing <strong>1</strong> to <strong id="paginationEnd">10</strong> of <strong
                id="paginationTotal">124</strong> logs
            </div>
            <div class="pagination-controls" id="paginationControls"></div>
          </div>

        </div>
        <!-- END LOG CARD -->

      </main>
      <!-- END PAGE CONTENT -->

    </div>
    <!-- END MAIN CONTENT -->

  </div>
  <!-- END APP SHELL -->


  <!-- ============================================================
     JAVASCRIPT
============================================================ -->
  <script>

    /* ============================================================
       DATA — Activity Logs
    ============================================================ */
    const ALL_LOGS = [
      {
        id: 1,
        initials: 'SA',
        avatarClass: 'user',
        dotClass: 'create',
        user: 'Sarah Anderson',
        type: 'user',
        module: 'reports',
        tag: 'Report',
        tagClass: 'report-tag',
        text: '<strong>Sarah Anderson</strong> created a new report named <span class="log-highlight">"Weekly Sales Analysis"</span>.',
        time: '30 minutes ago',
        device: 'Desktop',
        browser: 'Chrome',
        ip: '192.168.0.20',
        deviceIcon: 'desktop',
      },
      {
        id: 2,
        initials: 'SYS',
        avatarClass: 'system',
        dotClass: 'system',
        user: 'system',
        type: 'system',
        module: 'orders',
        tag: 'System',
        tagClass: 'system-tag',
        text: '<span class="log-system">System</span> automatically marked order <span class="log-highlight">#1045</span> as fulfilled.',
        time: '45 minutes ago',
        device: 'Server',
        browser: 'Auto',
        ip: '10.0.0.1',
        deviceIcon: 'server',
      },
      {
        id: 3,
        initials: 'SP',
        avatarClass: 'info',
        dotClass: 'user',
        user: 'Sarah Patel',
        type: 'user',
        module: 'orders',
        tag: 'Update',
        tagClass: 'update-tag',
        text: '<strong>Sarah Patel</strong> updated order status to <span class="log-success">Shipped</span> for order <span class="log-highlight">#1025</span>.',
        time: '1 hour ago',
        device: 'Mobile',
        browser: 'Safari',
        ip: '192.168.0.50',
        deviceIcon: 'mobile',
      },
      {
        id: 4,
        initials: 'SA',
        avatarClass: 'user',
        dotClass: 'delete',
        user: 'Sarah Anderson',
        type: 'user',
        module: 'orders',
        tag: 'Delete',
        tagClass: 'delete-tag',
        text: '<strong>Sarah Anderson</strong> <span class="log-warn">permanently deleted</span> order <span class="log-highlight">#1045</span>.',
        time: '3 hours ago',
        device: 'Desktop',
        browser: 'Chrome',
        ip: '192.168.0.20',
        deviceIcon: 'desktop',
      },
      {
        id: 5,
        initials: 'JD',
        avatarClass: 'info',
        dotClass: 'create',
        user: 'John Doe',
        type: 'user',
        module: 'inventory',
        tag: 'Report',
        tagClass: 'report-tag',
        text: '<strong>John Doe</strong> logged a new <span class="log-highlight">inventory report</span> for Q2 2025.',
        time: '5 hours ago',
        device: 'Desktop',
        browser: 'Edge',
        ip: '192.168.0.30',
        deviceIcon: 'desktop',
      },
      {
        id: 6,
        initials: 'SYS',
        avatarClass: 'system',
        dotClass: 'system',
        user: 'system',
        type: 'system',
        module: 'inventory',
        tag: 'System',
        tagClass: 'system-tag',
        text: '<span class="log-system">System</span> automatically exported the <span class="log-highlight">inventory report</span> to cloud storage.',
        time: '6 hours ago',
        device: 'Server',
        browser: 'Auto',
        ip: '10.0.0.1',
        deviceIcon: 'server',
      },
      {
        id: 7,
        initials: 'SA',
        avatarClass: 'user',
        dotClass: 'user',
        user: 'Sarah Anderson',
        type: 'user',
        module: 'users',
        tag: 'Update',
        tagClass: 'update-tag',
        text: '<strong>Sarah Anderson</strong> edited the user profile of <span class="log-highlight">John Doe</span> (role updated).',
        time: '1 day ago',
        device: 'Desktop',
        browser: 'Chrome',
        ip: '192.168.0.20',
        deviceIcon: 'desktop',
      },
      {
        id: 8,
        initials: 'ML',
        avatarClass: 'warn',
        dotClass: 'create',
        user: 'Michael Lee',
        type: 'user',
        module: 'products',
        tag: 'Create',
        tagClass: 'create-tag',
        text: '<strong>Michael Lee</strong> created a new product <span class="log-highlight">"Smartwatch Model S"</span> in the catalog.',
        time: '1 day ago',
        device: 'Mobile',
        browser: 'Safari',
        ip: '192.168.0.55',
        deviceIcon: 'mobile',
      },
      {
        id: 9,
        initials: 'JD',
        avatarClass: 'info',
        dotClass: 'user',
        user: 'John Doe',
        type: 'user',
        module: 'users',
        tag: 'Login',
        tagClass: 'login-tag',
        text: '<strong>John Doe</strong> logged in from a new device — <span class="log-highlight">MacBook Pro</span>.',
        time: '2 days ago',
        device: 'Desktop',
        browser: 'Firefox',
        ip: '192.168.1.10',
        deviceIcon: 'desktop',
      },
      {
        id: 10,
        initials: 'SYS',
        avatarClass: 'system',
        dotClass: 'system',
        user: 'system',
        type: 'system',
        module: 'orders',
        tag: 'System',
        tagClass: 'system-tag',
        text: '<span class="log-system">System</span> sent automated <span class="log-highlight">low stock alert</span> for SKU-8821 (Qty: 3 remaining).',
        time: '2 days ago',
        device: 'Server',
        browser: 'Auto',
        ip: '10.0.0.2',
        deviceIcon: 'server',
      },
      {
        id: 11,
        initials: 'SP',
        avatarClass: 'info',
        dotClass: 'create',
        user: 'Sarah Patel',
        type: 'user',
        module: 'orders',
        tag: 'Create',
        tagClass: 'create-tag',
        text: '<strong>Sarah Patel</strong> created order <span class="log-highlight">#1062</span> for customer <span class="log-highlight">James Carter</span>.',
        time: '3 days ago',
        device: 'Desktop',
        browser: 'Chrome',
        ip: '192.168.0.50',
        deviceIcon: 'desktop',
      },
      {
        id: 12,
        initials: 'ML',
        avatarClass: 'warn',
        dotClass: 'delete',
        user: 'Michael Lee',
        type: 'user',
        module: 'inventory',
        tag: 'Delete',
        tagClass: 'delete-tag',
        text: '<strong>Michael Lee</strong> <span class="log-warn">removed</span> discontinued product <span class="log-highlight">"Legacy Tablet X"</span> from inventory.',
        time: '3 days ago',
        device: 'Mobile',
        browser: 'Chrome',
        ip: '192.168.0.55',
        deviceIcon: 'mobile',
      },
      {
        id: 13,
        initials: 'SA',
        avatarClass: 'user',
        dotClass: 'create',
        user: 'Sarah Anderson',
        type: 'user',
        module: 'reports',
        tag: 'Report',
        tagClass: 'report-tag',
        text: '<strong>Sarah Anderson</strong> generated the <span class="log-highlight">Monthly Revenue Report</span> for May 2025.',
        time: '4 days ago',
        device: 'Desktop',
        browser: 'Edge',
        ip: '192.168.0.20',
        deviceIcon: 'desktop',
      },
      {
        id: 14,
        initials: 'SYS',
        avatarClass: 'system',
        dotClass: 'system',
        user: 'system',
        type: 'system',
        module: 'orders',
        tag: 'System',
        tagClass: 'system-tag',
        text: '<span class="log-system">System</span> performed scheduled <span class="log-highlight">database backup</span> at 02:00 AM UTC.',
        time: '4 days ago',
        device: 'Server',
        browser: 'Auto',
        ip: '10.0.0.1',
        deviceIcon: 'server',
      },
      {
        id: 15,
        initials: 'JD',
        avatarClass: 'info',
        dotClass: 'update',
        user: 'John Doe',
        type: 'user',
        module: 'inventory',
        tag: 'Update',
        tagClass: 'update-tag',
        text: '<strong>John Doe</strong> updated stock quantity for <span class="log-highlight">SKU-4421</span> from 50 to 120 units.',
        time: '5 days ago',
        device: 'Desktop',
        browser: 'Chrome',
        ip: '192.168.0.30',
        deviceIcon: 'desktop',
      },
    ];

    /* ============================================================
       STATE
    ============================================================ */
    let state = {
      currentTab: 'all',
      searchQuery: '',
      userFilter: 'all',
      moduleFilter: 'all',
      currentPage: 1,
      pageSize: 10,
      sortAsc: false,
      filteredLogs: [...ALL_LOGS],
    };

    /* ============================================================
       ICONS
    ============================================================ */
    const deviceIcons = {
      desktop: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>`,
      mobile: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>`,
      server: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>`,
    };

    const timeIcon = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;

    /* ============================================================
       RENDER LOG ITEM
    ============================================================ */
    function renderLogItem(log, idx) {
      const animDelay = `animation-delay: ${idx * 0.04}s`;
      return `
      <article class="log-item" style="${animDelay}" data-id="${log.id}" data-type="${log.type}" data-user="${log.user.toLowerCase().replace(/\s/g, '-')}" data-module="${log.module}">

        <!-- Avatar -->
        <div class="log-avatar ${log.avatarClass}">
          ${log.initials}
          <span class="log-type-dot ${log.dotClass}"></span>
        </div>

        <!-- Body -->
        <div class="log-body">
          <div class="log-text">${log.text}</div>
          <div class="log-meta">
            <span class="log-time">${timeIcon} ${log.time}</span>
            <span class="log-tag ${log.tagClass}">${log.tag}</span>
          </div>
        </div>

        <!-- Device Info -->
        <div class="log-device">
          <div class="device-info">
            ${deviceIcons[log.deviceIcon]}
            ${log.device}
            <span class="device-separator">·</span>
            ${log.browser}
          </div>
          <div class="ip-text">${log.ip}</div>
        </div>

      </article>
    `;
    }

    /* ============================================================
       FILTER & RENDER
    ============================================================ */
    function getFilteredLogs() {
      return ALL_LOGS.filter(log => {
        const matchTab = state.currentTab === 'all' || log.type === state.currentTab;
        const matchUser = state.userFilter === 'all' ||
          log.user.toLowerCase().replace(/\s/g, '-') === state.userFilter ||
          (state.userFilter === 'system' && log.type === 'system');
        const matchModule = state.moduleFilter === 'all' || log.module === state.moduleFilter;
        const q = state.searchQuery.toLowerCase();
        const matchSearch = !q ||
          log.text.replace(/<[^>]+>/g, '').toLowerCase().includes(q) ||
          log.user.toLowerCase().includes(q) ||
          log.ip.includes(q) ||
          log.device.toLowerCase().includes(q) ||
          log.browser.toLowerCase().includes(q) ||
          log.module.toLowerCase().includes(q);
        return matchTab && matchUser && matchModule && matchSearch;
      });
    }

    function renderLogs() {
      const filtered = getFilteredLogs();

      // Sort
      if (state.sortAsc) filtered.reverse();

      state.filteredLogs = filtered;

      const total = filtered.length;
      const totalPages = Math.ceil(total / state.pageSize);
      if (state.currentPage > totalPages) state.currentPage = Math.max(1, totalPages);

      const start = (state.currentPage - 1) * state.pageSize;
      const pageItems = filtered.slice(start, start + state.pageSize);

      const listEl = document.getElementById('logList');
      const emptyEl = document.getElementById('emptyState');
      const badgeEl = document.getElementById('visibleBadge');

      if (pageItems.length === 0) {
        listEl.innerHTML = '';
        emptyEl.classList.add('visible');
        badgeEl.textContent = '0 entries';
      } else {
        emptyEl.classList.remove('visible');
        listEl.innerHTML = pageItems.map((log, i) => renderLogItem(log, i)).join('');
        badgeEl.textContent = `${pageItems.length} ${pageItems.length === 1 ? 'entry' : 'entries'}`;
      }

      // Update counts
      document.getElementById('resultsShowing').textContent = pageItems.length;
      document.getElementById('resultsTotal').textContent = total;
      document.getElementById('totalLogsCount').textContent = total;
      document.getElementById('paginationEnd').textContent = Math.min(start + state.pageSize, total);
      document.getElementById('paginationTotal').textContent = total;

      renderPagination(totalPages);
    }

    /* ============================================================
       PAGINATION
    ============================================================ */
    function renderPagination(totalPages) {
      const ctrl = document.getElementById('paginationControls');
      const cp = state.currentPage;
      let html = '';

      const prevDisabled = cp === 1 ? 'disabled' : '';
      const nextDisabled = cp === totalPages || totalPages === 0 ? 'disabled' : '';

      html += `<button class="page-btn" onclick="goPage(1)" ${prevDisabled} title="First">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
    </button>`;
      html += `<button class="page-btn" onclick="goPage(${cp - 1})" ${prevDisabled} title="Previous">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </button>`;

      // Page buttons logic
      const pages = getPageRange(cp, totalPages);
      pages.forEach(p => {
        if (p === '...') {
          html += `<div class="page-dots">···</div>`;
        } else {
          html += `<button class="page-btn ${p === cp ? 'active' : ''}" onclick="goPage(${p})">${p}</button>`;
        }
      });

      html += `<button class="page-btn" onclick="goPage(${cp + 1})" ${nextDisabled} title="Next">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </button>`;
      html += `<button class="page-btn" onclick="goPage(${totalPages})" ${nextDisabled} title="Last">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
    </button>`;

      ctrl.innerHTML = html;
    }

    function getPageRange(current, total) {
      if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
      if (current <= 3) return [1, 2, 3, '...', total];
      if (current >= total - 2) return [1, '...', total - 2, total - 1, total];
      return [1, '...', current - 1, current, current + 1, '...', total];
    }

    function goPage(p) {
      const total = state.filteredLogs.length;
      const totalPages = Math.ceil(total / state.pageSize);
      if (p < 1 || p > totalPages) return;
      state.currentPage = p;
      renderLogs();
      document.querySelector('.log-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* ============================================================
       TAB SWITCHING
    ============================================================ */
    function switchTab(btn, tab) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      state.currentTab = tab;
      state.currentPage = 1;
      renderLogs();
    }

    /* ============================================================
       SEARCH
    ============================================================ */
    let searchTimeout;
    function handleHeaderSearch(val) {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        state.searchQuery = val.trim();
        state.currentPage = 1;
        renderLogs();
      }, 280);
    }

    /* ============================================================
       DROPDOWN FILTERS
    ============================================================ */
    function applyFilters() {
      state.userFilter = document.getElementById('userFilter').value;
      state.moduleFilter = document.getElementById('moduleFilter').value;
      state.currentPage = 1;
      renderLogs();

      // Button feedback
      const btn = document.querySelector('.apply-btn');
      btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Applied!`;
      btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
      setTimeout(() => {
        btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Apply Changes`;
        btn.style.background = '';
      }, 1600);
    }

    /* ============================================================
       RESET FILTERS
    ============================================================ */
    function resetFilters() {
      state.searchQuery = '';
      state.currentTab = 'all';
      state.userFilter = 'all';
      state.moduleFilter = 'all';
      state.currentPage = 1;
      document.getElementById('headerSearch').value = '';
      document.getElementById('userFilter').value = 'all';
      document.getElementById('moduleFilter').value = 'all';
      document.querySelectorAll('.tab-btn').forEach((b, i) => b.classList.toggle('active', i === 0));
      renderLogs();
    }

    /* ============================================================
       SORT TOGGLE
    ============================================================ */
    function toggleSort() {
      state.sortAsc = !state.sortAsc;
      const btn = document.querySelector('.sort-btn');
      btn.innerHTML = state.sortAsc
        ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="6" y1="12" x2="18" y2="12"/><line x1="9" y1="18" x2="15" y2="18"/></svg> Oldest First`
        : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="6" y1="12" x2="18" y2="12"/><line x1="9" y1="18" x2="15" y2="18"/></svg> Newest First`;
      renderLogs();
    }

    /* ============================================================
       SIDEBAR TOGGLE
    ============================================================ */
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      sidebar.classList.toggle('open');
      overlay.classList.toggle('visible');
    }

    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('open');
      document.getElementById('sidebarOverlay').classList.remove('visible');
    }

    /* ============================================================
       FILTER PANEL TOGGLE (button feedback)
    ============================================================ */
    function toggleFilterPanel() {
      const fb = document.getElementById('filterBar');
      fb.style.transition = 'all 0.25s ease';
      if (fb.style.opacity === '0' || fb.style.display === 'none') {
        fb.style.display = 'flex';
        fb.style.opacity = '1';
      } else {
        // Just scroll to it
        fb.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        fb.style.boxShadow = '0 0 0 3px rgba(79,124,255,0.3)';
        setTimeout(() => { fb.style.boxShadow = ''; }, 900);
      }
    }

    /* ============================================================
       EXPORT (simulated)
    ============================================================ */
    function exportLogs() {
      const btn = document.querySelector('.btn-outline');
      const original = btn.innerHTML;
      btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Exporting…`;
      btn.disabled = true;
      btn.style.opacity = '0.7';
      setTimeout(() => {
        btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Exported!`;
        btn.style.background = '#d1fae5';
        btn.style.color = '#059669';
        btn.style.borderColor = '#6ee7b7';
        setTimeout(() => {
          btn.innerHTML = original;
          btn.disabled = false;
          btn.style.opacity = '';
          btn.style.background = '';
          btn.style.color = '';
          btn.style.borderColor = '';
        }, 1800);
      }, 1200);
    }

    /* ============================================================
       DATE PICKER (simulated)
    ============================================================ */
    function showDatePicker() {
      const ranges = [
        'Today', 'Last 7 Days', 'Last 30 Days',
        'Jun 1 – Jun 30, 2025', 'May 1 – May 31, 2025', 'All Time'
      ];
      const current = document.querySelector('.date-range-btn');
      // Cycle through ranges for demo
      const currentText = current.querySelector('span') ? current.querySelector('span').textContent : 'Jun 1 – Jun 30, 2025';
      const idx = ranges.indexOf(currentText);
      const next = ranges[(idx + 1) % ranges.length];
      // Update button text (between the two SVGs)
      const svgs = current.querySelectorAll('svg');
      current.textContent = '';
      current.appendChild(svgs[0]);
      current.append(' ' + next + ' ');
      current.appendChild(svgs[1]);
    }

    /* ============================================================
       VIEW TOGGLE
    ============================================================ */
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.view-toggle-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.view-toggle-btn').forEach(b => b.classList.remove('active'));
          this.classList.add('active');
        });
      });
    });

    /* ============================================================
       KEYBOARD SHORTCUT: ESC closes sidebar
    ============================================================ */
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeSidebar();
    });

    /* ============================================================
       RESPONSIVE: close sidebar when resizing up
    ============================================================ */
    window.addEventListener('resize', () => {
      if (window.innerWidth > 992) closeSidebar();
    });

    /* ============================================================
       INIT
    ============================================================ */
    document.addEventListener('DOMContentLoaded', () => {
      renderLogs();
    });

  </script>
</body>

</html>