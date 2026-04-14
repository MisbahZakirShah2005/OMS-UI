<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – Categories</title>
  <link rel="stylesheet" href="assets/css/catogries.css">
  <link rel="stylesheet" href="assets/css/topbar.css">

</head>
<body>

<!-- =========================================
     SIDEBAR
========================================= -->
<aside class="sidebar" id="sidebar">

         <?php
    // Dynamically set the page title based on the current
    include 'partials/sidebar.php';
?>
</aside>

<!-- =========================================
     MAIN CONTENT
========================================= -->
<div class="main">

  <!-- TOP HEADER -->
  <header class="topbar">
      
<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>
  </header>

  <!-- CONTENT -->
  <main class="content">

    <!-- PAGE HEADER -->
    <div class="page-header">
      <div class="page-header-left">
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Manage and organize your product categories efficiently.</p>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline" onclick="showToast('Importing file…')">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          Import
        </button>
        <button class="btn btn-outline" onclick="showToast('Exporting categories…')">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
          </svg>
          Export
        </button>
        <button class="btn btn-primary" onclick="openModal()">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
          </svg>
          Add Category
        </button>
      </div>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">

      <!-- Total Categories -->
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon stat-icon-blue">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          <span class="stat-badge badge-up">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width:10px;height:10px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
            </svg>
            +6.2%
          </span>
        </div>
        <div>
          <div class="stat-value">48</div>
          <div class="stat-label">Total Categories</div>
        </div>
      </div>

      <!-- Active -->
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon stat-icon-green">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <span class="stat-badge badge-up">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width:10px;height:10px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
            </svg>
            +4.1%
          </span>
        </div>
        <div>
          <div class="stat-value">42</div>
          <div class="stat-label">Active Categories</div>
        </div>
      </div>

      <!-- Products Assigned -->
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon stat-icon-amber">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
          </div>
          <span class="stat-badge badge-up">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width:10px;height:10px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
            </svg>
            +10.5%
          </span>
        </div>
        <div>
          <div class="stat-value">8,932</div>
          <div class="stat-label">Products Assigned</div>
        </div>
      </div>

      <!-- Top Category -->
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon stat-icon-purple">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
          </div>
          <span class="stat-badge badge-special">52% share</span>
        </div>
        <div>
          <div class="stat-value" style="font-size:1.35rem">Electronics</div>
          <div class="stat-label">Top Category</div>
        </div>
      </div>

    </div><!-- /stats-grid -->

    <!-- MAIN LAYOUT -->
    <div class="main-layout">

      <!-- LEFT: Categories Section -->
      <div class="section-card">
        <div class="section-header">
          <div class="section-title-group">
            <div class="section-title">All Categories</div>
            <div class="section-subtitle">48 categories · 42 active · 6 inactive</div>
          </div>

          <div class="section-controls">
            <select class="filter-select" onchange="filterByStatus(this.value)">
              <option value="all">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>

            <!-- View toggle -->
            <div class="view-toggle">
              <button class="toggle-btn active" id="gridBtn" onclick="switchView('grid')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                  <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Grid
              </button>
              <button class="toggle-btn" id="listBtn" onclick="switchView('list')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                List
              </button>
            </div>
          </div>
        </div>

        <!-- GRID VIEW -->
        <div class="cat-grid" id="gridView">

          <!-- 1. Electronics -->
          <div class="cat-card" data-status="active" data-name="Electronics">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-blue">💻</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd1')">
                <svg fill="currentColor" viewBox="0 0 24 24">
                  <circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/>
                </svg>
                <div class="dropdown-menu" id="dd1">
                  <div class="dd-item" onclick="showToast('Editing Electronics…')">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                  </div>
                  <div class="dd-item" onclick="showToast('Duplicating…')">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Duplicate
                  </div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete
                  </div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Electronics</div>
              <div class="cat-count">589 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- 2. Apparel -->
          <div class="cat-card" data-status="active" data-name="Apparel">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-violet">👗</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd2')">
                <svg fill="currentColor" viewBox="0 0 24 24">
                  <circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/>
                </svg>
                <div class="dropdown-menu" id="dd2">
                  <div class="dd-item" onclick="showToast('Editing Apparel…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Apparel</div>
              <div class="cat-count">452 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 3. Home & Living -->
          <div class="cat-card" data-status="active" data-name="Home & Living">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-teal">🏡</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd3')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd3">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Home & Living</div>
              <div class="cat-count">321 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 4. Health & Beauty -->
          <div class="cat-card" data-status="active" data-name="Health & Beauty">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-pink">💊</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd4')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd4">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Health & Beauty</div>
              <div class="cat-count">276 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 5. Sports & Outdoors -->
          <div class="cat-card" data-status="active" data-name="Sports & Outdoors">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-green">⚽</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd5')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd5">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Sports & Outdoors</div>
              <div class="cat-count">198 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 6. Toys & Games -->
          <div class="cat-card" data-status="active" data-name="Toys & Games">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-amber">🎮</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd6')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd6">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Toys & Games</div>
              <div class="cat-count">145 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 7. Automotive -->
          <div class="cat-card" data-status="inactive" data-name="Automotive">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-red">🚗</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd7')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd7">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Automotive</div>
              <div class="cat-count">132 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-inactive">Inactive</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

          <!-- 8. Groceries -->
          <div class="cat-card" data-status="active" data-name="Groceries">
            <div class="cat-card-top">
              <div class="cat-icon cat-icon-cyan">🛒</div>
              <div class="three-dot" onclick="toggleDropdown(event, 'dd8')">
                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                <div class="dropdown-menu" id="dd8">
                  <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
                  <div class="dd-item" onclick="showToast('Duplicating…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>Duplicate</div>
                  <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
                </div>
              </div>
            </div>
            <div class="cat-info">
              <div class="cat-name">Groceries</div>
              <div class="cat-count">98 Products</div>
            </div>
            <div class="cat-footer">
              <span class="status-pill status-active">Active</span>
              <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
          </div>

        </div><!-- /cat-grid -->

        <!-- LIST VIEW -->
        <div class="table-wrap hidden" id="listView">
          <table>
            <thead>
              <tr>
                <th>Category Name</th>
                <th>Parent Category</th>
                <th>Products Count</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr data-status="active" data-name="Electronics">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-blue" style="font-size:.9rem">💻</div>
                    <span class="td-name-text">Electronics</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>589</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Jun 20, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing Electronics…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Apparel">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-violet" style="font-size:.9rem">👗</div>
                    <span class="td-name-text">Apparel</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>452</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">May 14, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing Apparel…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Home & Living">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-teal" style="font-size:.9rem">🏡</div>
                    <span class="td-name-text">Home & Living</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>321</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Apr 08, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Health & Beauty">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-pink" style="font-size:.9rem">💊</div>
                    <span class="td-name-text">Health & Beauty</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>276</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Mar 22, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Sports & Outdoors">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-green" style="font-size:.9rem">⚽</div>
                    <span class="td-name-text">Sports & Outdoors</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>198</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Feb 11, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Toys & Games">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-amber" style="font-size:.9rem">🎮</div>
                    <span class="td-name-text">Toys & Games</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>145</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Jan 30, 2025</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="inactive" data-name="Automotive">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-red" style="font-size:.9rem">🚗</div>
                    <span class="td-name-text">Automotive</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>132</strong></td>
                <td><span class="status-pill status-inactive">Inactive</span></td>
                <td class="td-muted">Dec 05, 2024</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-status="active" data-name="Groceries">
                <td>
                  <div class="td-name">
                    <div class="td-icon cat-icon-cyan" style="font-size:.9rem">🛒</div>
                    <span class="td-name-text">Groceries</span>
                  </div>
                </td>
                <td class="td-muted">Root</td>
                <td><strong>98</strong></td>
                <td><span class="status-pill status-active">Active</span></td>
                <td class="td-muted">Nov 18, 2024</td>
                <td>
                  <div class="td-actions">
                    <button class="action-btn" onclick="showToast('Editing…')">Edit</button>
                    <button class="action-btn del" onclick="showToast('Category deleted.')">Delete</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div><!-- /listView -->

      </div><!-- /section-card -->

      <!-- RIGHT: Analytics Sidebar -->
      <div style="display:flex; flex-direction:column; gap:18px;">

        <!-- Top Categories card -->
        <div class="analytics-card">
          <div class="analytics-header">
            <div class="analytics-title">Top Categories</div>
            <div class="analytics-subtitle">Based on product volume</div>
          </div>

          <div class="analytics-body">
            <!-- Donut chart -->
            <div class="donut-wrap">
              <div class="donut">
                <div class="donut-hole">
                  <div class="dh-val">8.9K</div>
                  <div class="dh-lab">Products</div>
                </div>
              </div>
            </div>

            <!-- Legend + progress bars -->
            <div class="prog-list">

              <div class="prog-item">
                <div class="prog-top">
                  <div class="prog-label-wrap">
                    <div class="prog-dot" style="background:#3b82f6"></div>
                    <div>
                      <div class="prog-name">Electronics</div>
                      <div class="prog-sub">589 products</div>
                    </div>
                  </div>
                  <div class="prog-pct">52%</div>
                </div>
                <div class="prog-bar-bg">
                  <div class="prog-bar-fill" style="width:52%; background:linear-gradient(90deg,#3b82f6,#6366f1)"></div>
                </div>
              </div>

              <div class="prog-item">
                <div class="prog-top">
                  <div class="prog-label-wrap">
                    <div class="prog-dot" style="background:#10b981"></div>
                    <div>
                      <div class="prog-name">Apparel</div>
                      <div class="prog-sub">452 products</div>
                    </div>
                  </div>
                  <div class="prog-pct">24%</div>
                </div>
                <div class="prog-bar-bg">
                  <div class="prog-bar-fill" style="width:24%; background:linear-gradient(90deg,#10b981,#14b8a6)"></div>
                </div>
              </div>

              <div class="prog-item">
                <div class="prog-top">
                  <div class="prog-label-wrap">
                    <div class="prog-dot" style="background:#f59e0b"></div>
                    <div>
                      <div class="prog-name">Home & Living</div>
                      <div class="prog-sub">321 products</div>
                    </div>
                  </div>
                  <div class="prog-pct">14%</div>
                </div>
                <div class="prog-bar-bg">
                  <div class="prog-bar-fill" style="width:14%; background:linear-gradient(90deg,#f59e0b,#f97316)"></div>
                </div>
              </div>

              <div class="prog-item">
                <div class="prog-top">
                  <div class="prog-label-wrap">
                    <div class="prog-dot" style="background:#e2e8f0"></div>
                    <div>
                      <div class="prog-name">Others</div>
                      <div class="prog-sub">851 products</div>
                    </div>
                  </div>
                  <div class="prog-pct">10%</div>
                </div>
                <div class="prog-bar-bg">
                  <div class="prog-bar-fill" style="width:10%; background:#cbd5e1"></div>
                </div>
              </div>

            </div><!-- /prog-list -->
          </div><!-- /analytics-body -->

          <div class="analytics-divider"></div>

          <!-- Quick Actions -->
          <div class="quick-actions">
            <div class="quick-title">Quick Actions</div>

            <button class="quick-btn" onclick="openModal()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              <span>Add New Category</span>
              <svg class="qb-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </button>

            <button class="quick-btn" onclick="showToast('Bulk import started…')">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
              </svg>
              <span>Bulk Import CSV</span>
              <svg class="qb-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </button>

            <button class="quick-btn" onclick="showToast('Generating report…')">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <span>Generate Report</span>
              <svg class="qb-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </button>
          </div>

        </div><!-- /analytics-card -->

        <!-- Recent Activity -->
        <div class="analytics-card">
          <div class="analytics-header">
            <div class="analytics-title">Recent Activity</div>
            <div class="analytics-subtitle">Latest category changes</div>
          </div>

          <div class="activity-wrap" style="padding-top:18px">

            <div class="activity-item">
              <div class="activity-dot ad-blue">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
              </div>
              <div class="activity-text">
                <div class="at-msg"><strong>Electronics</strong> category updated with 12 new products</div>
                <div class="at-time">2 hours ago</div>
              </div>
            </div>

            <div class="activity-item">
              <div class="activity-dot ad-green">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                </svg>
              </div>
              <div class="activity-text">
                <div class="at-msg"><strong>Apparel</strong> status changed to Active</div>
                <div class="at-time">5 hours ago</div>
              </div>
            </div>

            <div class="activity-item">
              <div class="activity-dot ad-amber">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </div>
              <div class="activity-text">
                <div class="at-msg"><strong>Groceries</strong> category was edited by Admin</div>
                <div class="at-time">Yesterday, 3:20 PM</div>
              </div>
            </div>

            <div class="activity-item">
              <div class="activity-dot ad-blue">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
              </div>
              <div class="activity-text">
                <div class="at-msg">New category <strong>Wearables</strong> was created</div>
                <div class="at-time">2 days ago</div>
              </div>
            </div>

          </div>
        </div><!-- /activity card -->

      </div><!-- /right col -->

    </div><!-- /main-layout -->

  </main><!-- /content -->
</div><!-- /main -->

<!-- =========================================
     ADD CATEGORY MODAL
========================================= -->
<div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add New Category</div>
      <button class="modal-close" onclick="closeModal()">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <div class="modal-body">
      <div class="form-group">
        <label class="form-label">Category Name *</label>
        <input class="form-input" type="text" placeholder="e.g. Electronics" id="catNameInput"/>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Parent Category</label>
          <select class="form-input filter-select" style="width:100%">
            <option>Root (No parent)</option>
            <option>Electronics</option>
            <option>Apparel</option>
            <option>Home & Living</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-input filter-select" style="width:100%">
            <option>Active</option>
            <option>Inactive</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea class="form-input" rows="3" placeholder="Short description of this category…" style="resize:vertical"></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Choose Icon</label>
        <div class="icon-grid" id="iconGrid">
          <div class="icon-pick selected" onclick="selectIcon(this)">💻</div>
          <div class="icon-pick" onclick="selectIcon(this)">👗</div>
          <div class="icon-pick" onclick="selectIcon(this)">🏡</div>
          <div class="icon-pick" onclick="selectIcon(this)">💊</div>
          <div class="icon-pick" onclick="selectIcon(this)">⚽</div>
          <div class="icon-pick" onclick="selectIcon(this)">🎮</div>
          <div class="icon-pick" onclick="selectIcon(this)">🚗</div>
          <div class="icon-pick" onclick="selectIcon(this)">🛒</div>
          <div class="icon-pick" onclick="selectIcon(this)">📱</div>
          <div class="icon-pick" onclick="selectIcon(this)">🎵</div>
          <div class="icon-pick" onclick="selectIcon(this)">📚</div>
          <div class="icon-pick" onclick="selectIcon(this)">🌿</div>
          <div class="icon-pick" onclick="selectIcon(this)">✈️</div>
          <div class="icon-pick" onclick="selectIcon(this)">🍕</div>
          <div class="icon-pick" onclick="selectIcon(this)">🔧</div>
          <div class="icon-pick" onclick="selectIcon(this)">💄</div>
        </div>
      </div>

      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Category Color</label>
        <div class="color-grid">
          <div class="color-pick selected" style="background:#3b82f6; color:#3b82f6" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#10b981; color:#10b981" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#f59e0b; color:#f59e0b" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#8b5cf6; color:#8b5cf6" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#ec4899; color:#ec4899" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#14b8a6; color:#14b8a6" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#f97316; color:#f97316" onclick="selectColor(this)"></div>
          <div class="color-pick" style="background:#ef4444; color:#ef4444" onclick="selectColor(this)"></div>
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="addCategory()">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Create Category
      </button>
    </div>
  </div>
</div>

<!-- =========================================
     TOAST CONTAINER
========================================= -->
<div class="toast-wrap" id="toastWrap"></div>

<!-- =========================================
     JAVASCRIPT
========================================= -->
<script>
  /* =========================================
     VIEW TOGGLE — Grid / List
  ========================================= */
  function switchView(mode) {
    const grid = document.getElementById('gridView');
    const list = document.getElementById('listView');
    const gridBtn = document.getElementById('gridBtn');
    const listBtn = document.getElementById('listBtn');

    if (mode === 'grid') {
      grid.classList.remove('hidden');
      list.classList.add('hidden');
      gridBtn.classList.add('active');
      listBtn.classList.remove('active');
    } else {
      list.classList.remove('hidden');
      grid.classList.add('hidden');
      listBtn.classList.add('active');
      gridBtn.classList.remove('active');
    }
  }

  /* =========================================
     SIDEBAR TOGGLE (mobile)
  ========================================= */
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
  }

  /* =========================================
     DROPDOWN MENUS
  ========================================= */
  function toggleDropdown(e, id) {
    e.stopPropagation();
    // close all others
    document.querySelectorAll('.dropdown-menu').forEach(d => {
      if (d.id !== id) d.classList.remove('open');
    });
    document.getElementById(id).classList.toggle('open');
  }

  // Close dropdowns on outside click
  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu').forEach(d => d.classList.remove('open'));
  });

  /* =========================================
     SEARCH / FILTER
  ========================================= */
  function filterCards() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    // Grid cards
    document.querySelectorAll('#gridView .cat-card').forEach(card => {
      const name = card.dataset.name.toLowerCase();
      card.style.display = name.includes(q) ? '' : 'none';
    });
    // Table rows
    document.querySelectorAll('#listView tbody tr').forEach(row => {
      const name = row.dataset.name.toLowerCase();
      row.style.display = name.includes(q) ? '' : 'none';
    });
  }

  function filterByStatus(val) {
    // Grid cards
    document.querySelectorAll('#gridView .cat-card').forEach(card => {
      if (val === 'all' || card.dataset.status === val) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
    // Table rows
    document.querySelectorAll('#listView tbody tr').forEach(row => {
      if (val === 'all' || row.dataset.status === val) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  /* =========================================
     MODAL
  ========================================= */
  function openModal() {
    document.getElementById('modalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.body.style.overflow = '';
  }

  function handleOverlayClick(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
  }

  /* =========================================
     ICON / COLOR PICKER
  ========================================= */
  function selectIcon(el) {
    document.querySelectorAll('.icon-pick').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');
  }

  function selectColor(el) {
    document.querySelectorAll('.color-pick').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
  }

  /* =========================================
     ADD CATEGORY (UI only)
  ========================================= */
  function addCategory() {
    const name = document.getElementById('catNameInput').value.trim();
    if (!name) {
      document.getElementById('catNameInput').style.borderColor = '#ef4444';
      document.getElementById('catNameInput').focus();
      setTimeout(() => {
        document.getElementById('catNameInput').style.borderColor = '';
      }, 2000);
      return;
    }

    const selectedIcon = document.querySelector('.icon-pick.selected')?.textContent || '📦';

    // Add card to grid
    const grid = document.getElementById('gridView');
    const ddId = 'dd_' + Date.now();

    const card = document.createElement('div');
    card.className = 'cat-card';
    card.dataset.status = 'active';
    card.dataset.name = name;
    card.innerHTML = `
      <div class="cat-card-top">
        <div class="cat-icon cat-icon-blue">${selectedIcon}</div>
        <div class="three-dot" onclick="toggleDropdown(event, '${ddId}')">
          <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
          <div class="dropdown-menu" id="${ddId}">
            <div class="dd-item" onclick="showToast('Editing…')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</div>
            <div class="dd-item red" onclick="showToast('Category deleted.')"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</div>
          </div>
        </div>
      </div>
      <div class="cat-info">
        <div class="cat-name">${name}</div>
        <div class="cat-count">0 Products</div>
      </div>
      <div class="cat-footer">
        <span class="status-pill status-active">Active</span>
        <div class="cat-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
      </div>
    `;
    grid.appendChild(card);

    closeModal();
    document.getElementById('catNameInput').value = '';
    showToast(`Category "${name}" created successfully!`);
  }

  /* =========================================
     TOAST NOTIFICATION
  ========================================= */
  function showToast(msg) {
    const wrap = document.getElementById('toastWrap');
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      ${msg}
    `;
    wrap.appendChild(toast);
    setTimeout(() => {
      toast.style.transition = 'opacity .3s, transform .3s';
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(40px)';
      setTimeout(() => toast.remove(), 350);
    }, 3000);
  }

  /* =========================================
     ANIMATE PROGRESS BARS ON LOAD
  ========================================= */
  window.addEventListener('load', () => {
    // Temporarily set widths to 0 then animate to final
    document.querySelectorAll('.prog-bar-fill').forEach(bar => {
      const target = bar.style.width;
      bar.style.width = '0';
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          bar.style.width = target;
        });
      });
    });
  });

  /* =========================================
     KEYBOARD: ESC closes modal
  ========================================= */
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
  });
</script>
</body>
</html>
