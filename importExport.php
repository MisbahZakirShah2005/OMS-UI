<!DOCTYPE html>
<html lang="en">
<head>
   <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>OMS Admin – Import / Export</title>
  <link rel="stylesheet" href="assets/css/importExport.css">

</head>
<body>

<div class="app-shell">

  <!-- ============================================================
       SIDEBAR
  ============================================================ -->
  <aside class="sidebar" id="sidebar">

<?php include 'partials/sidebar.php'; ?>
  </aside><!-- /sidebar -->

  <!-- Sidebar overlay for mobile -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- ============================================================
       MAIN AREA
  ============================================================ -->
  <div class="main-area">

    <!-- ============================================================
         TOP HEADER
    ============================================================ -->
    <header class="top-header">
    
<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>
    </header><!-- /top-header -->

    <!-- ============================================================
         PAGE CONTENT
    ============================================================ -->
    <main class="page-content">

      <!-- Page Heading -->
      <section class="page-heading" aria-label="Page title and actions">
        <div class="page-heading-left">
          <h1 class="h1">Import / Export</h1>
          <p class="subtitle">Import data into your OMS or export data for analysis and reporting.</p>
        </div>
        <div class="page-heading-right">
          <!-- <button class="btn btn-secondary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
              <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
            </svg>
            Import History
          </button> -->
          <button class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            New Import
          </button>
          <!-- <button class="btn btn-outline">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
              <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            New Export
          </button> -->
        </div>
      </section>

      <!-- ============================================================
           KPI CARDS ROW
      ============================================================ -->
      <section class="kpi-row" aria-label="Key performance indicators">

        <!-- Card 1: Imports MTD -->
        <article class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-icon-box blue">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/>
                <path d="M20.88 18.09A5 5 0 0018 9h-1.26A8 8 0 103 16.29"/>
              </svg>
            </div>
            <span class="badge badge-green">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
              +14.3%
            </span>
          </div>
          <div class="kpi-value">24</div>
          <div class="kpi-label">Imports (MTD)</div>
          <div class="kpi-helper">Last month: 21</div>
          <div class="kpi-bar blue"></div>
        </article>

        <!-- Card 2: Exports MTD -->
        <article class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-icon-box orange">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <polyline points="16 7 12 3 8 7"/><line x1="12" y1="3" x2="12" y2="12"/>
                <path d="M20.88 18.09A5 5 0 0018 9h-1.26A8 8 0 103 16.29"/>
              </svg>
            </div>
            <span class="badge badge-green">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="18 15 12 9 6 15"/></svg>
              +6.7%
            </span>
          </div>
          <div class="kpi-value">16</div>
          <div class="kpi-label">Exports (MTD)</div>
          <div class="kpi-helper">Last month: 15</div>
          <div class="kpi-bar orange"></div>
        </article>

        <!-- Card 3: Success Rate -->
        <article class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-icon-box green">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
            </div>
          </div>
          <div class="kpi-value">98.6%</div>
          <div class="kpi-label">Success Rate</div>
          <div class="kpi-helper green">Last month: 97.2%</div>
          <div class="kpi-bar green"></div>
        </article>

        <!-- Card 4: Failed Jobs -->
        <article class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-icon-box red">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
            </div>
            <span class="badge badge-red">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
              +1
            </span>
          </div>
          <div class="kpi-value">2</div>
          <div class="kpi-label">Failed Jobs</div>
          <div class="kpi-helper">Last month: 1</div>
          <div class="kpi-bar red"></div>
        </article>

        <!-- Card 5: Avg Job Time -->
        <article class="kpi-card">
          <div class="kpi-top">
            <div class="kpi-icon-box purple">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
            <span class="badge badge-orange">
              <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
              -8.1%
            </span>
          </div>
          <div class="kpi-value">12m 34s</div>
          <div class="kpi-label">Avg. Job Time</div>
          <div class="kpi-helper">Last month: 13m 29s</div>
          <div class="kpi-bar purple"></div>
        </article>

      </section><!-- /kpi-row -->

      <!-- ============================================================
           IMPORT & EXPORT CARDS (Two Columns)
      ============================================================ -->
      <section class="two-col" aria-label="Import and Export panels">

        <!-- IMPORT DATA CARD -->
        <div class="card">
          <div class="card-header">
            <div>
              <div class="card-title">
                <span style="display:inline-flex;align-items:center;gap:8px;">
                  <span style="display:inline-flex;width:28px;height:28px;background:var(--blue-50);border-radius:7px;align-items:center;justify-content:center;color:var(--blue-600);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                      <polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/>
                      <path d="M20.88 18.09A5 5 0 0018 9h-1.26A8 8 0 103 16.29"/>
                    </svg>
                  </span>
                  Import Data
                </span>
              </div>
              <div class="card-subtitle">Upload CSV, Excel, or XML files to import data into your system.</div>
            </div>
          </div>
          <div class="card-body">
            <div class="import-inner">
              <!-- Left: Features -->
              <div>
                <ul class="feature-list">
                  <li class="feature-item">
                    <div class="feat-icon blue">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Supports CSV, XLSX, XML</div>
                      <div class="feat-desc">Upload any standard data format</div>
                    </div>
                  </li>
                  <li class="feature-item">
                    <div class="feat-icon blue">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Auto-mapping &amp; validation</div>
                      <div class="feat-desc">Fields mapped automatically</div>
                    </div>
                  </li>
                  <li class="feature-item">
                    <div class="feat-icon blue">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Duplicate detection</div>
                      <div class="feat-desc">Prevents duplicate records</div>
                    </div>
                  </li>
                </ul>
              </div>

              <!-- Right: Upload Zone -->
              <div>
                <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
                  <div class="upload-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                      <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
                      <path d="M20.39 18.39A5 5 0 0018 9h-1.26A8 8 0 103 16.3"/>
                    </svg>
                  </div>
                  <div class="upload-text">Drag &amp; drop your file here</div>
                  <div class="upload-sub">or <a href="#" onclick="event.preventDefault();document.getElementById('fileInput').click()">click to browse</a></div>
                  <div class="upload-hint">Max file size: 20MB &nbsp;·&nbsp; CSV, XLSX, XML</div>
                </div>
                <input type="file" id="fileInput" accept=".csv,.xlsx,.xml" style="display:none" onchange="handleFileSelect(event)"/>
              </div>
            </div>
          </div>
        </div><!-- /import card -->

        <!-- EXPORT DATA CARD -->
        <div class="card">
          <div class="card-header">
            <div>
              <div class="card-title">
                <span style="display:inline-flex;align-items:center;gap:8px;">
                  <span style="display:inline-flex;width:28px;height:28px;background:var(--orange-50);border-radius:7px;align-items:center;justify-content:center;color:var(--orange-600);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                      <polyline points="16 7 12 3 8 7"/><line x1="12" y1="3" x2="12" y2="12"/>
                      <path d="M20.88 18.09A5 5 0 0018 9h-1.26A8 8 0 103 16.29"/>
                    </svg>
                  </span>
                  Export Data
                </span>
              </div>
              <div class="card-subtitle">Export your data in multiple formats for reporting or backup.</div>
            </div>
          </div>
          <div class="card-body">
            <div class="import-inner">
              <!-- Left: Features -->
              <div>
                <ul class="feature-list">
                  <li class="feature-item">
                    <div class="feat-icon yellow">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Multiple export formats</div>
                      <div class="feat-desc">XLSX, CSV, XML, PDF</div>
                    </div>
                  </li>
                  <li class="feature-item">
                    <div class="feat-icon yellow">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Advanced filtering</div>
                      <div class="feat-desc">Filter by date, status, type</div>
                    </div>
                  </li>
                  <li class="feature-item">
                    <div class="feat-icon yellow">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feat-text">
                      <div class="feat-title">Scheduled exports</div>
                      <div class="feat-desc">Automate recurring exports</div>
                    </div>
                  </li>
                </ul>
              </div>

              <!-- Right: Export Form -->
              <div>
                <div class="export-form">
                  <div class="form-group">
                    <label for="dataType">Select Data Type</label>
                    <select class="form-select" id="dataType">
                      <option value="" disabled selected>Select data to export</option>
                      <option>Products</option>
                      <option>Orders</option>
                      <option>Customers</option>
                      <option>Inventory</option>
                      <option>Shipments</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exportFormat">Format</label>
                    <select class="form-select" id="exportFormat">
                      <option selected>Excel (.xlsx)</option>
                      <option>CSV (.csv)</option>
                      <option>XML (.xml)</option>
                      <option>PDF (.pdf)</option>
                    </select>
                  </div>
                  <button class="btn btn-orange" onclick="handleExport()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                      <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                      <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Export Data
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div><!-- /export card -->

      </section><!-- /two-col -->

      <!-- ============================================================
           BOTTOM SECTION: Activity Table + Summary Card
      ============================================================ -->
      <div class="bottom-grid">

        <!-- ACTIVITY TABLE CARD -->
        <div class="card" aria-label="Recent import export activity">

          <div class="table-card-header">
            <div class="table-header-left">
              <div class="card-title">Recent Import / Export Activity</div>
              <div class="card-subtitle">View and manage your recent import and export jobs.</div>
            </div>
            <div class="table-header-right">
              <div class="filter-tabs">
                <div class="filter-tab active" onclick="filterTable('all', this)">All</div>
                <div class="filter-tab" onclick="filterTable('import', this)">Import</div>
                <div class="filter-tab" onclick="filterTable('export', this)">Export</div>
                <div class="filter-tab" onclick="filterTable('failed', this)">Failed</div>
              </div>
              <button class="search-icon-btn" aria-label="Search table">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                  <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
              </button>ass="pill-dot"></span>Completed</span></td>
                  <td><span class="started-at">Jun 27, 2025 11:08 AM</span></td>
                  <td><span class="duration">2m 02s</span></td>
                  <td><button class="action-btn action-dl">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                      <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Download
                  </button></td>
                </tr>

                <!-- Row 5 -->
                <tr data-type="import" data-status="completed">
                  <td><span class="job-id">IMP-2025-0626-005</span></td>
                  <td><span class="pill import"><span class="pill-dot"></span>Import</span></td>
                  <td>
                    <span class="file-name">
                      <span class="file-icon">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                          <polyline points="14 2 14 8 20 8"/>
                        </svg>
                      </span>
                      shipments.xml
                    </span>
                  </td>
                  <td><span class="records">3,421</span></td>
                  <td><span class="pill success"><span class="pill-dot"></span>Completed</span></td>
                  <td><span class="started-at">Jun 26, 2025 03:40 PM</span></td>
                  <td><span class="duration">3m 11s</span></td>
                  <td><button class="action-btn action-view">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                  </button></td>
                </tr>

                <!-- Row 6 -->
                <tr data-type="import" data-status="processing">
                  <td><span class="job-id">IMP-2025-0626-006</span></td>
                  <td><span class="pill import"><span class="pill-dot"></span>Import</span></td>
                  <td>
                    <span class="file-name">
                      <span class="file-icon">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                          <polyline points="14 2 14 8 20 8"/>
                        </svg>
                      </span>
                      order_items.xlsx
                    </span>
                  </td>
                  <td><span class="records">7,890</span></td>
                  <td><span class="pill processing"><span class="pill-dot"></span>Processing</span></td>
                  <td><span class="started-at">Jun 26, 2025 02:10 PM</span></td>
                  <td><span class="duration">1m 09s</span></td>
                  <td><button class="action-btn action-view">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                  </button></td>
                </tr>

              </tbody>
            </table>
          </div>

        </div><!-- /activity table card -->

        <!-- ============================================================
             SUMMARY SIDE CARD
        ============================================================ -->
        <div class="card summary-card">
          <div class="card-header" style="padding-bottom:16px;">
            <div>
              <div class="card-title">Import / Export Summary</div>
              <div class="card-subtitle">Last 30 Days</div>
            </div>
            <button class="dots-btn" aria-label="More options">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/>
              </svg>
            </button>
          </div>

          <div class="summary-body">
            <!-- Donut Chart (CSS-based) -->
            <div class="donut-wrap">
              <svg class="donut-svg" width="150" height="150" viewBox="0 0 150 150">
                <!-- background circle -->
                <circle cx="75" cy="75" r="55" fill="none" stroke="#f3f4f6" stroke-width="18"/>
                <!-- Successful: 90% = 345.4 of 345.4 circumference (2π×55=345.4) -->
                <!-- Green: 90% -->
                <circle cx="75" cy="75" r="55" fill="none" stroke="#22c55e" stroke-width="18"
                        stroke-dasharray="311.1 34.4" stroke-dashoffset="0" stroke-linecap="round"/>
                <!-- Failed: 5% -->
                <circle cx="75" cy="75" r="55" fill="none" stroke="#ef4444" stroke-width="18"
                        stroke-dasharray="17.3 328.1" stroke-dashoffset="-311.1" stroke-linecap="round"/>
                <!-- Processing: 5% -->
                <circle cx="75" cy="75" r="55" fill="none" stroke="#f97316" stroke-width="18"
                        stroke-dasharray="17.3 328.1" stroke-dashoffset="-328.4" stroke-linecap="round"/>
              </svg>
              <div class="donut-center">
                <div class="donut-val">40</div>
                <div class="donut-lbl">Total Jobs</div>
              </div>
            </div>

            <!-- Legend -->
            <div class="summary-legend">
              <div class="legend-item">
                <div class="legend-dot" style="background:#22c55e;"></div>
                <div class="legend-label">Successful</div>
                <div class="legend-val">36</div>
                <div class="legend-pct">(90.0%)</div>
              </div>
              <div class="legend-item">
                <div class="legend-dot" style="background:#ef4444;"></div>
                <div class="legend-label">Failed</div>
                <div class="legend-val">2</div>
                <div class="legend-pct">(5.0%)</div>
              </div>
              <div class="legend-item">
                <div class="legend-dot" style="background:#f97316;"></div>
                <div class="legend-label">Processing</div>
                <div class="legend-val">2</div>
                <div class="legend-pct">(5.0%)</div>
              </div>
            </div>

            <div class="section-divider"></div>

            <!-- Top Data Categories -->
            <div class="top-cats-title">Top Data Categories</div>

            <div class="cat-item">
              <div class="cat-label">Products</div>
              <div class="cat-bar-wrap">
                <div class="cat-bar" style="width:90%;background:linear-gradient(90deg,#2563eb,#60a5fa);"></div>
              </div>
              <div class="cat-val">18</div>
            </div>
            <div class="cat-item">
              <div class="cat-label">Orders</div>
              <div class="cat-bar-wrap">
                <div class="cat-bar" style="width:60%;background:linear-gradient(90deg,#7c3aed,#a78bfa);"></div>
              </div>
              <div class="cat-val">12</div>
            </div>
            <div class="cat-item">
              <div class="cat-label">Customers</div>
              <div class="cat-bar-wrap">
                <div class="cat-bar" style="width:30%;background:linear-gradient(90deg,#f97316,#fb923c);"></div>
              </div>
              <div class="cat-val">6</div>
            </div>
            <div class="cat-item">
              <div class="cat-label">Inventory</div>
              <div class="cat-bar-wrap">
                <div class="cat-bar" style="width:20%;background:linear-gradient(90deg,#22c55e,#4ade80);"></div>
              </div>
              <div class="cat-val">4</div>
            </div>

          </div><!-- /summary-body -->
        </div><!-- /summary card -->

      </div><!-- /bottom-grid -->

    </main><!-- /page-content -->
  </div><!-- /main-area -->

</div><!-- /app-shell -->

<!-- Toast notification -->
<div id="toast" style="
  position:fixed; bottom:28px; right:28px;
  background:var(--gray-900); color:var(--white);
  padding:14px 20px; border-radius:12px;
  font-size:13.5px; font-weight:500;
  box-shadow:0 8px 28px rgba(0,0,0,.25);
  display:flex; align-items:center; gap:10px;
  transform:translateY(80px); opacity:0;
  transition:all .35s cubic-bezier(.4,0,.2,1);
  z-index:999; max-width:320px;
" aria-live="polite">
  <span id="toastIcon"></span>
  <span id="toastMsg"></span>
</div>

<!-- ============================================================
     JAVASCRIPT
============================================================ -->
<script>
  /* ---- Sidebar Toggle (mobile) ---- */
  const menuBtn        = document.getElementById('menuBtn');
  const sidebar        = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  menuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    sidebarOverlay.classList.toggle('show');
  });
  sidebarOverlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('show');
  });

  /* ---- Toast ---- */
  function showToast(msg, type = 'success') {
    const toast   = document.getElementById('toast');
    const toastMsg  = document.getElementById('toastMsg');
    const toastIcon = document.getElementById('toastIcon');

    const icons = {
      success: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>`,
      error:   `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
      info:    `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
    };

    toastIcon.innerHTML = icons[type] || icons.info;
    toastMsg.textContent = msg;
    toast.style.transform = 'translateY(0)';
    toast.style.opacity   = '1';

    setTimeout(() => {
      toast.style.transform = 'translateY(80px)';
      toast.style.opacity   = '0';
    }, 3500);
  }

  /* ---- Drag & Drop Upload ---- */
  const uploadZone = document.getElementById('uploadZone');

  function handleDragOver(e) {
    e.preventDefault();
    uploadZone.classList.add('drag-over');
  }
  function handleDragLeave(e) {
    uploadZone.classList.remove('drag-over');
  }
  function handleDrop(e) {
    e.preventDefault();
    uploadZone.classList.remove('drag-over');
    const files = e.dataTransfer.files;
    if (files.length) processFile(files[0]);
  }
  function handleFileSelect(e) {
    const files = e.target.files;
    if (files.length) processFile(files[0]);
  }
  function processFile(file) {
    const allowed = ['.csv', '.xlsx', '.xml'];
    const ext = '.' + file.name.split('.').pop().toLowerCase();
    if (!allowed.includes(ext)) {
      showToast('Unsupported file type. Please upload CSV, XLSX, or XML.', 'error');
      return;
    }
    if (file.size > 20 * 1024 * 1024) {
      showToast('File exceeds 20MB limit.', 'error');
      return;
    }
    showToast(`"${file.name}" uploaded successfully!`, 'success');
    // Update upload zone UI
    uploadZone.innerHTML = `
      <div class="upload-icon" style="background:linear-gradient(135deg,#dcfce7,#f0fdf4);color:#16a34a;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
      <div class="upload-text" style="color:#16a34a;">${file.name}</div>
      <div class="upload-sub" style="color:#6b7280;">File ready for import</div>
      <div class="upload-hint">${(file.size/1024).toFixed(1)} KB &nbsp;·&nbsp; ${file.name.split('.').pop().toUpperCase()}</div>
    `;
    uploadZone.style.borderColor = '#22c55e';
    uploadZone.style.background  = 'linear-gradient(135deg,#f0fdf4,#dcfce7)';
  }

  /* ---- Export Handler ---- */
  function handleExport() {
    const dataType = document.getElementById('dataType').value;
    const format   = document.getElementById('exportFormat').value;
    if (!dataType) {
      showToast('Please select a data type to export.', 'error');
      return;
    }
    showToast(`Exporting "${dataType}" as ${format}…`, 'info');
    setTimeout(() => showToast(`Export complete! "${dataType}" downloaded as ${format}.`, 'success'), 2000);
  }

  /* ---- Table Filter ---- */
  function filterTable(filter, el) {
    // Update active tab
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');

    const rows = document.querySelectorAll('#activityTable tbody tr');
    rows.forEach(row => {
      const type   = row.getAttribute('data-type');
      const status = row.getAttribute('data-status');
      let show = false;
      if (filter === 'all')        show = true;
      else if (filter === 'import') show = type === 'import';
      else if (filter === 'export') show = type === 'export';
      else if (filter === 'failed') show = status === 'failed';
      row.style.display = show ? '' : 'none';
    });
  }

  /* ---- Nav item click (visual only) ---- */
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });

  /* ---- Action button handlers ---- */
  document.querySelectorAll('.action-btn.action-view').forEach(btn => {
    btn.addEventListener('click', function() {
      const row = this.closest('tr');
      const jobId = row.querySelector('.job-id').textContent;
      showToast(`Viewing job ${jobId}`, 'info');
    });
  });
  document.querySelectorAll('.action-btn.action-dl').forEach(btn => {
    btn.addEventListener('click', function() {
      const row = this.closest('tr');
      const file = row.querySelector('.file-name').textContent.trim();
      showToast(`Downloading "${file}"…`, 'success');
    });
  });

  /* ---- Header Export button ---- */
  document.querySelector('.btn-export-hdr').addEventListener('click', () => {
    showToast('Generating export report…', 'info');
  });

  /* ---- Page heading buttons ---- */
  document.querySelector('.btn-secondary').addEventListener('click', () => showToast('Loading import history…', 'info'));
  document.querySelector('.btn-primary').addEventListener('click', () => {
    document.getElementById('fileInput').click();
  });
  document.querySelector('.btn-outline').addEventListener('click', () => {
    document.getElementById('dataType').focus();
    showToast('Select a data type and format to export.', 'info');
  });
</script>

</body>
</html>
