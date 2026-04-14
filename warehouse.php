<!DOCTYPE html>
<html lang="en">
<head>
   <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Warehouse Management — OMS Admin</title>
  <link rel="stylesheet" href="assets/css/warehouse.css">

</head>
<body>

<!-- =========================================================
     SIDEBAR
========================================================= -->
<aside class="sidebar" id="sidebar">
 <?php include 'partials/sidebar.php'; ?>

</aside>

<!--  ========================================================= 
     SIDEBAR OVERLAY (mobile)  -->


<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>

<!-- =========================================================
       PAGE CONTENT
  ========================================================= -->
  <main class="page-content">

    <!-- Page Header -->
    <div class="page-header">
      <div class="page-header-left">
        <h2>Warehouses</h2>
        <p>Manage and monitor your warehouse locations and stock distribution.</p>
      </div>
      <div class="page-header-actions">
        <button class="btn btn-outline" onclick="showToast('Export started successfully!', 'success')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="stroke:currentColor;">
            <path d="M21 15V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V15"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
          </svg>
          Export
        </button>
        <button class="btn btn-outline" onclick="showToast('Import panel opening...', 'warning')">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="stroke:currentColor;">
            <path d="M21 15V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V15"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
          Import
        </button>
        <button class="btn btn-primary" onclick="openModal()">
          <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Add Warehouse
        </button>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card" style="--accent:#3563e9; --icon-bg:#eef2ff; --icon-color:#3563e9;">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
            <path d="M1 22V11L12 2L23 11V22H16V16H8V22H1Z" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="stat-body">
          <div class="stat-value">6</div>
          <div class="stat-label">Total Warehouses</div>
          <div class="stat-growth up">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
            +2.1%
          </div>
        </div>
      </div>
      <div class="stat-card" style="--accent:#8b5cf6; --icon-bg:#f3eeff; --icon-color:#8b5cf6;">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
            <path d="M20 7H4C2.895 7 2 7.895 2 9V19C2 20.105 2.895 21 4 21H20C21.105 21 22 20.105 22 19V9C22 7.895 21.105 7 20 7Z"/>
            <path d="M16 7V5C16 3.895 15.105 3 14 3H10C8.895 3 8 3.895 8 5V7"/>
          </svg>
        </div>
        <div class="stat-body">
          <div class="stat-value">12,340</div>
          <div class="stat-label">Total Stock Items</div>
          <div class="stat-growth up">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
            +8.5%
          </div>
        </div>
      </div>
      <div class="stat-card" style="--accent:#10b981; --icon-bg:#d1fae5; --icon-color:#10b981;">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
        </div>
        <div class="stat-body">
          <div class="stat-value">5</div>
          <div class="stat-label">Active Warehouses</div>
          <div class="stat-growth up">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
            +1.2%
          </div>
        </div>
      </div>
      <div class="stat-card" style="--accent:#f59e0b; --icon-bg:#fef3c7; --icon-color:#d97706;">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
            <path d="M5 12H19M19 12L13 6M19 12L13 18"/>
          </svg>
        </div>
        <div class="stat-body">
          <div class="stat-value">324</div>
          <div class="stat-label">Stock Transfers</div>
          <div class="stat-growth up">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
            +6.7%
          </div>
        </div>
      </div>
    </div>

    <!-- Content Layout -->
    <div class="content-layout">

      <!-- LEFT: Warehouse Grid + Table -->
      <div>
        <div class="section-card">
          <div class="section-card-header">
            <div>
              <div class="section-card-title">Warehouse Locations</div>
              <div class="section-card-sub" id="whCount">Showing 5 warehouses</div>
            </div>
            <div class="view-toggle">
              <button class="toggle-btn active" id="gridToggle" onclick="setView('grid')">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                  <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                  <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Grid View
              </button>
              <button class="toggle-btn" id="listToggle" onclick="setView('list')">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                  <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                List View
              </button>
            </div>
          </div>

          <!-- GRID VIEW -->
          <div class="warehouse-grid" id="warehouseGrid">

            <!-- Card 1: Central Warehouse -->
            <div class="wh-card" data-name="Central Warehouse" data-loc="Karachi, Pakistan">
              <div class="wh-card-image">
                <div class="wh-bg" style="background:linear-gradient(135deg,#1a2f72,#3563e9);">🏭</div>
                <div class="wh-overlay"></div>
                <div class="wh-status-badge active">● Active</div>
                <div class="wh-card-menu" onclick="toggleDropdown(event,'dd1')">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  <div class="dropdown" id="dd1">
                    <div class="dropdown-item" onclick="showToast('Opening Central Warehouse...','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> View
                    </div>
                    <div class="dropdown-item" onclick="showToast('Edit mode opened','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </div>
                    <div class="dropdown-item danger" onclick="showToast('Item deleted','warning')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                    </div>
                  </div>
                </div>
              </div>
              <div class="wh-card-body">
                <div class="wh-card-name">Central Warehouse</div>
                <div class="wh-card-loc">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  Karachi, Pakistan
                </div>
                <div class="wh-stats-row">
                  <div class="wh-stat">
                    <div class="wh-stat-val">2,763</div>
                    <div class="wh-stat-lbl">Stock Items</div>
                  </div>
                  <div class="wh-stat">
                    <div class="wh-stat-val">15</div>
                    <div class="wh-stat-lbl">Transfers</div>
                  </div>
                </div>
                <div class="wh-card-footer">
                  <div class="wh-progress-wrap">
                    <div class="wh-progress-label"><span>Capacity</span><span>82%</span></div>
                    <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:82%;"></div></div>
                  </div>
                  <button class="wh-manage-btn" onclick="showToast('Managing Central Warehouse...','success')">Manage</button>
                </div>
              </div>
            </div>

            <!-- Card 2: North Warehouse -->
            <div class="wh-card" data-name="North Warehouse" data-loc="Lahore, Pakistan">
              <div class="wh-card-image">
                <div class="wh-bg" style="background:linear-gradient(135deg,#134e4a,#0d9488);">🏗️</div>
                <div class="wh-overlay"></div>
                <div class="wh-status-badge active">● Active</div>
                <div class="wh-card-menu" onclick="toggleDropdown(event,'dd2')">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  <div class="dropdown" id="dd2">
                    <div class="dropdown-item" onclick="showToast('Opening North Warehouse...','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> View
                    </div>
                    <div class="dropdown-item" onclick="showToast('Edit mode opened','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </div>
                    <div class="dropdown-item danger" onclick="showToast('Item deleted','warning')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                    </div>
                  </div>
                </div>
              </div>
              <div class="wh-card-body">
                <div class="wh-card-name">North Warehouse</div>
                <div class="wh-card-loc">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  Lahore, Pakistan
                </div>
                <div class="wh-stats-row">
                  <div class="wh-stat">
                    <div class="wh-stat-val">1,982</div>
                    <div class="wh-stat-lbl">Stock Items</div>
                  </div>
                  <div class="wh-stat">
                    <div class="wh-stat-val">10</div>
                    <div class="wh-stat-lbl">Transfers</div>
                  </div>
                </div>
                <div class="wh-card-footer">
                  <div class="wh-progress-wrap">
                    <div class="wh-progress-label"><span>Capacity</span><span>77%</span></div>
                    <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:77%;background:linear-gradient(90deg,#0d9488,#14b8a6);"></div></div>
                  </div>
                  <button class="wh-manage-btn" style="background:linear-gradient(135deg,#0d9488,#14b8a6);" onclick="showToast('Managing North Warehouse...','success')">Manage</button>
                </div>
              </div>
            </div>

            <!-- Card 3: South Warehouse -->
            <div class="wh-card" data-name="South Warehouse" data-loc="Islamabad, Pakistan">
              <div class="wh-card-image">
                <div class="wh-bg" style="background:linear-gradient(135deg,#4a1d96,#7c3aed);">🏢</div>
                <div class="wh-overlay"></div>
                <div class="wh-status-badge active">● Active</div>
                <div class="wh-card-menu" onclick="toggleDropdown(event,'dd3')">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  <div class="dropdown" id="dd3">
                    <div class="dropdown-item" onclick="showToast('Opening South Warehouse...','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> View
                    </div>
                    <div class="dropdown-item" onclick="showToast('Edit mode opened','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </div>
                    <div class="dropdown-item danger" onclick="showToast('Item deleted','warning')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                    </div>
                  </div>
                </div>
              </div>
              <div class="wh-card-body">
                <div class="wh-card-name">South Warehouse</div>
                <div class="wh-card-loc">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  Islamabad, Pakistan
                </div>
                <div class="wh-stats-row">
                  <div class="wh-stat">
                    <div class="wh-stat-val">823</div>
                    <div class="wh-stat-lbl">Stock Items</div>
                  </div>
                  <div class="wh-stat">
                    <div class="wh-stat-val">8</div>
                    <div class="wh-stat-lbl">Transfers</div>
                  </div>
                </div>
                <div class="wh-card-footer">
                  <div class="wh-progress-wrap">
                    <div class="wh-progress-label"><span>Capacity</span><span>63%</span></div>
                    <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:63%;background:linear-gradient(90deg,#7c3aed,#a855f7);"></div></div>
                  </div>
                  <button class="wh-manage-btn" style="background:linear-gradient(135deg,#7c3aed,#a855f7);" onclick="showToast('Managing South Warehouse...','success')">Manage</button>
                </div>
              </div>
            </div>

            <!-- Card 4: East Warehouse -->
            <div class="wh-card" data-name="East Warehouse" data-loc="Faisalabad, Pakistan">
              <div class="wh-card-image">
                <div class="wh-bg" style="background:linear-gradient(135deg,#92400e,#f59e0b);">🏬</div>
                <div class="wh-overlay"></div>
                <div class="wh-status-badge active">● Active</div>
                <div class="wh-card-menu" onclick="toggleDropdown(event,'dd4')">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  <div class="dropdown" id="dd4">
                    <div class="dropdown-item" onclick="showToast('Opening East Warehouse...','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> View
                    </div>
                    <div class="dropdown-item" onclick="showToast('Edit mode opened','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </div>
                    <div class="dropdown-item danger" onclick="showToast('Item deleted','warning')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                    </div>
                  </div>
                </div>
              </div>
              <div class="wh-card-body">
                <div class="wh-card-name">East Warehouse</div>
                <div class="wh-card-loc">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  Faisalabad, Pakistan
                </div>
                <div class="wh-stats-row">
                  <div class="wh-stat">
                    <div class="wh-stat-val">1,240</div>
                    <div class="wh-stat-lbl">Stock Items</div>
                  </div>
                  <div class="wh-stat">
                    <div class="wh-stat-val">12</div>
                    <div class="wh-stat-lbl">Transfers</div>
                  </div>
                </div>
                <div class="wh-card-footer">
                  <div class="wh-progress-wrap">
                    <div class="wh-progress-label"><span>Capacity</span><span>71%</span></div>
                    <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:71%;background:linear-gradient(90deg,#d97706,#f59e0b);"></div></div>
                  </div>
                  <button class="wh-manage-btn" style="background:linear-gradient(135deg,#d97706,#f59e0b);" onclick="showToast('Managing East Warehouse...','success')">Manage</button>
                </div>
              </div>
            </div>

            <!-- Card 5: West Warehouse -->
            <div class="wh-card" data-name="West Warehouse" data-loc="Multan, Pakistan">
              <div class="wh-card-image">
                <div class="wh-bg" style="background:linear-gradient(135deg,#7f1d1d,#ef4444);">🏪</div>
                <div class="wh-overlay"></div>
                <div class="wh-status-badge inactive">○ Inactive</div>
                <div class="wh-card-menu" onclick="toggleDropdown(event,'dd5')">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                  <div class="dropdown" id="dd5">
                    <div class="dropdown-item" onclick="showToast('Opening West Warehouse...','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> View
                    </div>
                    <div class="dropdown-item" onclick="showToast('Edit mode opened','success')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit
                    </div>
                    <div class="dropdown-item danger" onclick="showToast('Item deleted','warning')">
                      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg> Delete
                    </div>
                  </div>
                </div>
              </div>
              <div class="wh-card-body">
                <div class="wh-card-name">West Warehouse</div>
                <div class="wh-card-loc">
                  <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  Multan, Pakistan
                </div>
                <div class="wh-stats-row">
                  <div class="wh-stat">
                    <div class="wh-stat-val">920</div>
                    <div class="wh-stat-lbl">Stock Items</div>
                  </div>
                  <div class="wh-stat">
                    <div class="wh-stat-val">6</div>
                    <div class="wh-stat-lbl">Transfers</div>
                  </div>
                </div>
                <div class="wh-card-footer">
                  <div class="wh-progress-wrap">
                    <div class="wh-progress-label"><span>Capacity</span><span>44%</span></div>
                    <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:44%;background:linear-gradient(90deg,#dc2626,#ef4444);"></div></div>
                  </div>
                  <button class="wh-manage-btn" style="background:linear-gradient(135deg,#dc2626,#ef4444);" onclick="showToast('Managing West Warehouse...','success')">Manage</button>
                </div>
              </div>
            </div>

          </div>
          <!-- /GRID VIEW -->

          <!-- TABLE VIEW -->
          <div class="warehouse-table-wrap" id="warehouseTable">
            <table class="warehouse-table">
              <thead>
                <tr>
                  <th>Warehouse Name</th>
                  <th>Location</th>
                  <th>Stock Items</th>
                  <th>Transfers</th>
                  <th>Status</th>
                  <th>Manager</th>
                  <th>Created Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="tableBody">
                <tr>
                  <td>
                    <div class="tbl-wh-name">
                      <div class="tbl-wh-icon" style="background:#eef2ff;">🏭</div>
                      <div>
                        <div class="tbl-name">Central Warehouse</div>
                        <div class="tbl-loc">Karachi, PK</div>
                      </div>
                    </div>
                  </td>
                  <td>Karachi, Pakistan</td>
                  <td><strong>2,763</strong></td>
                  <td>15</td>
                  <td><span class="status-pill active">Active</span></td>
                  <td>
                    <div class="tbl-manager">
                      <div class="tbl-avatar" style="background:linear-gradient(135deg,#3563e9,#4f80ff);">AK</div>
                      Ali Khan
                    </div>
                  </td>
                  <td>Jun 20, 2025</td>
                  <td>
                    <div class="tbl-actions">
                      <button class="tbl-btn manage" onclick="showToast('Managing Central Warehouse...','success')">Manage</button>
                      <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
                      <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="tbl-wh-name">
                      <div class="tbl-wh-icon" style="background:#d1fae5;">🏗️</div>
                      <div>
                        <div class="tbl-name">North Warehouse</div>
                        <div class="tbl-loc">Lahore, PK</div>
                      </div>
                    </div>
                  </td>
                  <td>Lahore, Pakistan</td>
                  <td><strong>1,982</strong></td>
                  <td>10</td>
                  <td><span class="status-pill active">Active</span></td>
                  <td>
                    <div class="tbl-manager">
                      <div class="tbl-avatar" style="background:linear-gradient(135deg,#0d9488,#14b8a6);">FM</div>
                      Fatima Malik
                    </div>
                  </td>
                  <td>Mar 12, 2025</td>
                  <td>
                    <div class="tbl-actions">
                      <button class="tbl-btn manage" onclick="showToast('Managing North Warehouse...','success')">Manage</button>
                      <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
                      <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="tbl-wh-name">
                      <div class="tbl-wh-icon" style="background:#f3eeff;">🏢</div>
                      <div>
                        <div class="tbl-name">South Warehouse</div>
                        <div class="tbl-loc">Islamabad, PK</div>
                      </div>
                    </div>
                  </td>
                  <td>Islamabad, Pakistan</td>
                  <td><strong>823</strong></td>
                  <td>8</td>
                  <td><span class="status-pill active">Active</span></td>
                  <td>
                    <div class="tbl-manager">
                      <div class="tbl-avatar" style="background:linear-gradient(135deg,#7c3aed,#a855f7);">UH</div>
                      Umar Hafeez
                    </div>
                  </td>
                  <td>Jan 5, 2025</td>
                  <td>
                    <div class="tbl-actions">
                      <button class="tbl-btn manage" onclick="showToast('Managing South Warehouse...','success')">Manage</button>
                      <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
                      <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="tbl-wh-name">
                      <div class="tbl-wh-icon" style="background:#fef3c7;">🏬</div>
                      <div>
                        <div class="tbl-name">East Warehouse</div>
                        <div class="tbl-loc">Faisalabad, PK</div>
                      </div>
                    </div>
                  </td>
                  <td>Faisalabad, Pakistan</td>
                  <td><strong>1,240</strong></td>
                  <td>12</td>
                  <td><span class="status-pill active">Active</span></td>
                  <td>
                    <div class="tbl-manager">
                      <div class="tbl-avatar" style="background:linear-gradient(135deg,#d97706,#f59e0b);">ZA</div>
                      Zara Ahmed
                    </div>
                  </td>
                  <td>Feb 18, 2025</td>
                  <td>
                    <div class="tbl-actions">
                      <button class="tbl-btn manage" onclick="showToast('Managing East Warehouse...','success')">Manage</button>
                      <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
                      <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="tbl-wh-name">
                      <div class="tbl-wh-icon" style="background:#fee2e2;">🏪</div>
                      <div>
                        <div class="tbl-name">West Warehouse</div>
                        <div class="tbl-loc">Multan, PK</div>
                      </div>
                    </div>
                  </td>
                  <td>Multan, Pakistan</td>
                  <td><strong>920</strong></td>
                  <td>6</td>
                  <td><span class="status-pill inactive">Inactive</span></td>
                  <td>
                    <div class="tbl-manager">
                      <div class="tbl-avatar" style="background:linear-gradient(135deg,#dc2626,#ef4444);">BI</div>
                      Bilal Iqbal
                    </div>
                  </td>
                  <td>Apr 30, 2025</td>
                  <td>
                    <div class="tbl-actions">
                      <button class="tbl-btn manage" onclick="showToast('Managing West Warehouse...','success')">Manage</button>
                      <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
                      <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- /TABLE VIEW -->

        </div>
      </div>
      <!-- /LEFT -->

      <!-- RIGHT: Analytics Panel -->
      <div class="analytics-panel">

        <!-- Donut Chart Card -->
        <div class="donut-card">
          <div class="analytics-title">Warehouse Performance</div>
          <div class="analytics-sub">Stock Distribution Overview</div>

          <div class="donut-wrap">
            <div class="donut-chart">
              <svg class="donut-svg" viewBox="0 0 36 36">
                <circle class="donut-bg" cx="18" cy="18" r="15.915"/>
                <!-- Total circumference ~= 100 -->
                <!-- Central: 82% of 100.53 ≈ 82.4 | gap=0.5 -->
                <circle class="donut-seg" cx="18" cy="18" r="15.915"
                  stroke="#3563e9"
                  stroke-dasharray="32.8 67.2"
                  stroke-dashoffset="0"/>
                <circle class="donut-seg" cx="18" cy="18" r="15.915"
                  stroke="#0d9488"
                  stroke-dasharray="25.2 74.8"
                  stroke-dashoffset="-33.3"/>
                <circle class="donut-seg" cx="18" cy="18" r="15.915"
                  stroke="#7c3aed"
                  stroke-dasharray="16.8 83.2"
                  stroke-dashoffset="-59"/>
                <circle class="donut-seg" cx="18" cy="18" r="15.915"
                  stroke="#f59e0b"
                  stroke-dasharray="12 88"
                  stroke-dashoffset="-76.3"/>
                <circle class="donut-seg" cx="18" cy="18" r="15.915"
                  stroke="#ef4444"
                  stroke-dasharray="10 90"
                  stroke-dashoffset="-89"/>
              </svg>
              <div class="donut-center">
                <span class="donut-pct">82%</span>
                <span class="donut-lbl">Utilization</span>
              </div>
            </div>
          </div>

          <!-- Distribution List -->
          <div class="dist-list">
            <div class="dist-item">
              <div class="dist-info">
                <div class="dist-name">
                  <span class="dist-dot" style="background:#3563e9;"></span>
                  Central Warehouse
                </div>
                <div class="dist-pct">82%</div>
              </div>
              <div class="dist-bar">
                <div class="dist-fill" style="width:82%;background:linear-gradient(90deg,#3563e9,#4f80ff);"></div>
              </div>
            </div>
            <div class="dist-item">
              <div class="dist-info">
                <div class="dist-name">
                  <span class="dist-dot" style="background:#0d9488;"></span>
                  North Warehouse
                </div>
                <div class="dist-pct">77%</div>
              </div>
              <div class="dist-bar">
                <div class="dist-fill" style="width:77%;background:linear-gradient(90deg,#0d9488,#14b8a6);"></div>
              </div>
            </div>
            <div class="dist-item">
              <div class="dist-info">
                <div class="dist-name">
                  <span class="dist-dot" style="background:#7c3aed;"></span>
                  South Warehouse
                </div>
                <div class="dist-pct">63%</div>
              </div>
              <div class="dist-bar">
                <div class="dist-fill" style="width:63%;background:linear-gradient(90deg,#7c3aed,#a855f7);"></div>
              </div>
            </div>
            <div class="dist-item">
              <div class="dist-info">
                <div class="dist-name">
                  <span class="dist-dot" style="background:#f59e0b;"></span>
                  East Warehouse
                </div>
                <div class="dist-pct">71%</div>
              </div>
              <div class="dist-bar">
                <div class="dist-fill" style="width:71%;background:linear-gradient(90deg,#d97706,#f59e0b);"></div>
              </div>
            </div>
            <div class="dist-item">
              <div class="dist-info">
                <div class="dist-name">
                  <span class="dist-dot" style="background:#ef4444;"></span>
                  West Warehouse
                </div>
                <div class="dist-pct">44%</div>
              </div>
              <div class="dist-bar">
                <div class="dist-fill" style="width:44%;background:linear-gradient(90deg,#dc2626,#ef4444);"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="alerts-card">
          <div class="alerts-header">
            <div>
              <div class="analytics-title">Low Stock Alerts</div>
              <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">Requires immediate attention</div>
            </div>
            <span class="alert-badge-count">3 Alerts</span>
          </div>

          <div class="alert-item">
            <div class="alert-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="alert-text">
              <div class="alert-wh">Central Warehouse</div>
              <div class="alert-msg">Low stock on Electronics</div>
            </div>
            <div class="alert-arrow" onclick="showToast('Viewing alert details...','warning')">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
          </div>

          <div class="alert-item">
            <div class="alert-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="alert-text">
              <div class="alert-wh">North Warehouse</div>
              <div class="alert-msg">Low stock on Apparel</div>
            </div>
            <div class="alert-arrow" onclick="showToast('Viewing alert details...','warning')">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
          </div>

          <div class="alert-item">
            <div class="alert-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="alert-text">
              <div class="alert-wh">South Warehouse</div>
              <div class="alert-msg">Low stock on Groceries</div>
            </div>
            <div class="alert-arrow" onclick="showToast('Viewing alert details...','warning')">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
          </div>
        </div>

        <!-- Quick Stats (dark card) -->
        <div class="quick-stats-card">
          <div class="quick-stats-title">Monthly Overview</div>
          <div class="quick-stats-sub">Jun 2025 performance</div>

          <div class="quick-stat-row">
            <div class="quick-stat-name">
              <span class="quick-stat-dot" style="background:#4f80ff;"></span>
              Inbound Shipments
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span class="quick-stat-val">148</span>
              <span class="quick-stat-change up">+12%</span>
            </div>
          </div>
          <div class="quick-stat-row">
            <div class="quick-stat-name">
              <span class="quick-stat-dot" style="background:#14b8a6;"></span>
              Outbound Orders
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span class="quick-stat-val">312</span>
              <span class="quick-stat-change up">+8%</span>
            </div>
          </div>
          <div class="quick-stat-row">
            <div class="quick-stat-name">
              <span class="quick-stat-dot" style="background:#f59e0b;"></span>
              Returns Processed
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span class="quick-stat-val">24</span>
              <span class="quick-stat-change down">-3%</span>
            </div>
          </div>
          <div class="quick-stat-row">
            <div class="quick-stat-name">
              <span class="quick-stat-dot" style="background:#ef4444;"></span>
              Discrepancies
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span class="quick-stat-val">7</span>
              <span class="quick-stat-change down">+2</span>
            </div>
          </div>
        </div>

      </div>
      <!-- /RIGHT -->

    </div>
    <!-- /content-layout -->

  </main>
</div>
<!-- /main-wrapper -->

<!-- =========================================================
     ADD WAREHOUSE MODAL
========================================================= -->
<div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
  <div class="modal-box" id="modalBox">
    <div class="modal-header">
      <h3>Add New Warehouse</h3>
      <button class="modal-close" onclick="closeModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="form-group">
      <label class="form-label">Warehouse Name *</label>
      <input class="form-input" type="text" placeholder="e.g. West Hub Warehouse" id="whName"/>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">City *</label>
        <input class="form-input" type="text" placeholder="e.g. Karachi" id="whCity"/>
      </div>
      <div class="form-group">
        <label class="form-label">Country *</label>
        <input class="form-input" type="text" placeholder="e.g. Pakistan" id="whCountry"/>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Manager Name</label>
        <input class="form-input" type="text" placeholder="Full name" id="whManager"/>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select class="form-select" id="whStatus">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Capacity (sq ft)</label>
      <input class="form-input" type="number" placeholder="e.g. 50000" id="whCapacity"/>
    </div>
    <div class="form-group">
      <label class="form-label">Notes</label>
      <input class="form-input" type="text" placeholder="Optional notes about this warehouse" id="whNotes"/>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="addWarehouse()">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Warehouse
      </button>
    </div>
  </div>
</div>

<!-- =========================================================
     TOAST NOTIFICATIONS
========================================================= -->
<div class="toast-wrap" id="toastWrap"></div>

<!-- =========================================================
     JAVASCRIPT
========================================================= -->
<script>
  /* =========================================================
     SIDEBAR TOGGLE
  ========================================================= */
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('open');
    overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
  }
  function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.remove('open');
    overlay.style.display = 'none';
  }

  /* =========================================================
     VIEW TOGGLE (Grid / List)
  ========================================================= */
  function setView(view) {
    const grid = document.getElementById('warehouseGrid');
    const table = document.getElementById('warehouseTable');
    const gridBtn = document.getElementById('gridToggle');
    const listBtn = document.getElementById('listToggle');

    if (view === 'grid') {
      grid.style.display = 'grid';
      table.style.display = 'none';
      gridBtn.classList.add('active');
      listBtn.classList.remove('active');
    } else {
      grid.style.display = 'none';
      table.style.display = 'block';
      gridBtn.classList.remove('active');
      listBtn.classList.add('active');
    }
  }

  /* =========================================================
     SEARCH / FILTER
  ========================================================= */
  function filterWarehouses() {
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    const cards = document.querySelectorAll('#warehouseGrid .wh-card');
    const rows = document.querySelectorAll('#tableBody tr');
    let visible = 0;

    cards.forEach(card => {
      const name = (card.dataset.name || '').toLowerCase();
      const loc  = (card.dataset.loc  || '').toLowerCase();
      const match = name.includes(query) || loc.includes(query);
      card.style.display = match ? '' : 'none';
      if (match) visible++;
    });

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(query) ? '' : 'none';
    });

    document.getElementById('whCount').textContent =
      query ? `Showing ${visible} of 5 warehouses` : 'Showing 5 warehouses';
  }

  /* =========================================================
     3-DOT DROPDOWN
  ========================================================= */
  function toggleDropdown(event, id) {
    event.stopPropagation();
    // Close all dropdowns first
    document.querySelectorAll('.dropdown').forEach(d => {
      if (d.id !== id) d.classList.remove('show');
    });
    document.getElementById(id).classList.toggle('show');
  }

  // Close dropdowns on outside click
  document.addEventListener('click', function() {
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
  });

  /* =========================================================
     MODAL
  ========================================================= */
  function openModal() {
    document.getElementById('modalOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    document.getElementById('modalOverlay').classList.remove('show');
    document.body.style.overflow = '';
  }
  function handleOverlayClick(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
  }

  function addWarehouse() {
    const name = document.getElementById('whName').value.trim();
    const city = document.getElementById('whCity').value.trim();
    const country = document.getElementById('whCountry').value.trim();

    if (!name || !city || !country) {
      showToast('Please fill all required fields!', 'warning');
      return;
    }

    // Add to grid
    const grid = document.getElementById('warehouseGrid');
    const colors = [
      ['#1a3a5c','#2563eb'],['#134e4a','#0d9488'],
      ['#4a1d96','#7c3aed'],['#92400e','#f59e0b'],['#7f1d1d','#ef4444']
    ];
    const emojis = ['🏭','🏗️','🏢','🏬','🏪','🏦'];
    const c = colors[Math.floor(Math.random() * colors.length)];
    const emoji = emojis[Math.floor(Math.random() * emojis.length)];
    const status = document.getElementById('whStatus').value;
    const manager = document.getElementById('whManager').value || 'TBD';

    const card = document.createElement('div');
    card.className = 'wh-card';
    card.dataset.name = name;
    card.dataset.loc = `${city}, ${country}`;
    card.innerHTML = `
      <div class="wh-card-image">
        <div class="wh-bg" style="background:linear-gradient(135deg,${c[0]},${c[1]});">${emoji}</div>
        <div class="wh-overlay"></div>
        <div class="wh-status-badge ${status}">${status === 'active' ? '● Active' : '○ Inactive'}</div>
        <div class="wh-card-menu">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
        </div>
      </div>
      <div class="wh-card-body">
        <div class="wh-card-name">${name}</div>
        <div class="wh-card-loc">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          ${city}, ${country}
        </div>
        <div class="wh-stats-row">
          <div class="wh-stat"><div class="wh-stat-val">0</div><div class="wh-stat-lbl">Stock Items</div></div>
          <div class="wh-stat"><div class="wh-stat-val">0</div><div class="wh-stat-lbl">Transfers</div></div>
        </div>
        <div class="wh-card-footer">
          <div class="wh-progress-wrap">
            <div class="wh-progress-label"><span>Capacity</span><span>0%</span></div>
            <div class="wh-progress-bar"><div class="wh-progress-fill" style="width:0%;background:linear-gradient(90deg,${c[0]},${c[1]});"></div></div>
          </div>
          <button class="wh-manage-btn" style="background:linear-gradient(135deg,${c[0]},${c[1]});" onclick="showToast('Managing ${name}...','success')">Manage</button>
        </div>
      </div>
    `;
    grid.appendChild(card);

    // Add to table
    const tbody = document.getElementById('tableBody');
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>
        <div class="tbl-wh-name">
          <div class="tbl-wh-icon" style="background:${c[0]}20;">${emoji}</div>
          <div>
            <div class="tbl-name">${name}</div>
            <div class="tbl-loc">${city}, ${country.substring(0,2).toUpperCase()}</div>
          </div>
        </div>
      </td>
      <td>${city}, ${country}</td>
      <td><strong>0</strong></td>
      <td>0</td>
      <td><span class="status-pill ${status}">${status.charAt(0).toUpperCase()+status.slice(1)}</span></td>
      <td>
        <div class="tbl-manager">
          <div class="tbl-avatar" style="background:linear-gradient(135deg,${c[0]},${c[1]});">${manager.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase()}</div>
          ${manager}
        </div>
      </td>
      <td>Jun 30, 2025</td>
      <td>
        <div class="tbl-actions">
          <button class="tbl-btn manage" onclick="showToast('Managing ${name}...','success')">Manage</button>
          <button class="tbl-btn edit" onclick="showToast('Edit opened','success')">Edit</button>
          <button class="tbl-btn delete" onclick="showToast('Deleted','warning')">Delete</button>
        </div>
      </td>
    `;
    tbody.appendChild(row);

    // Clear fields
    ['whName','whCity','whCountry','whManager','whCapacity','whNotes'].forEach(id => {
      document.getElementById(id).value = '';
    });

    // Update count
    const total = document.querySelectorAll('#warehouseGrid .wh-card').length;
    document.getElementById('whCount').textContent = `Showing ${total} warehouses`;

    closeModal();
    showToast(`"${name}" added successfully!`, 'success');
  }

  /* =========================================================
     TOAST NOTIFICATIONS
  ========================================================= */
  function showToast(message, type = 'success') {
    const wrap = document.getElementById('toastWrap');
    const toast = document.createElement('div');
    toast.className = 'toast';

    const iconSvg = type === 'success'
      ? `<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`
      : `<svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;

    toast.innerHTML = `
      <div class="toast-icon ${type}">${iconSvg}</div>
      <span class="toast-msg">${message}</span>
    `;

    wrap.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(20px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  }

  /* =========================================================
     INIT
  ========================================================= */
  document.addEventListener('DOMContentLoaded', function() {
    // Animate stat values
    const stats = [
      { el: document.querySelectorAll('.stat-value')[0], target: 6, duration: 800 },
      { el: document.querySelectorAll('.stat-value')[1], target: 12340, duration: 1200 },
      { el: document.querySelectorAll('.stat-value')[2], target: 5, duration: 800 },
      { el: document.querySelectorAll('.stat-value')[3], target: 324, duration: 1000 },
    ];

    stats.forEach(({ el, target, duration }) => {
      if (!el) return;
      let start = 0;
      const step = target / (duration / 16);
      const timer = setInterval(() => {
        start = Math.min(start + step, target);
        el.textContent = start >= 1000
          ? Math.floor(start).toLocaleString()
          : Math.floor(start);
        if (start >= target) clearInterval(timer);
      }, 16);
    });

    // Animate progress bars
    setTimeout(() => {
      document.querySelectorAll('.wh-progress-fill, .dist-fill').forEach(bar => {
        const target = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => { bar.style.width = target; }, 100);
      });
    }, 200);
  });
</script>

</body>
</html>
