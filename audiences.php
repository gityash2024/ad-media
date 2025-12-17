<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<?php
$demoAge = [
    ['group' => '18-24', 'clicks' => 120, 'impressions' => 2400, 'ctr' => '5.0%', 'cost' => '$120', 'conversions' => 14, 'conv_rate' => '1.2%', 'cpa' => '$8.57'],
    ['group' => '25-34', 'clicks' => 210, 'impressions' => 4200, 'ctr' => '5.0%', 'cost' => '$195', 'conversions' => 28, 'conv_rate' => '1.3%', 'cpa' => '$6.96'],
    ['group' => '35-44', 'clicks' => 185, 'impressions' => 3600, 'ctr' => '5.1%', 'cost' => '$178', 'conversions' => 23, 'conv_rate' => '1.1%', 'cpa' => '$7.73'],
    ['group' => '45-54', 'clicks' => 140, 'impressions' => 3000, 'ctr' => '4.7%', 'cost' => '$142', 'conversions' => 19, 'conv_rate' => '1.0%', 'cpa' => '$7.47'],
    ['group' => '55-64', 'clicks' => 96, 'impressions' => 2100, 'ctr' => '4.6%', 'cost' => '$101', 'conversions' => 12, 'conv_rate' => '0.9%', 'cpa' => '$8.41'],
    ['group' => '65+', 'clicks' => 64, 'impressions' => 1600, 'ctr' => '4.0%', 'cost' => '$72', 'conversions' => 8, 'conv_rate' => '0.7%', 'cpa' => '$9.00'],
];

$demoGender = [
    ['group' => 'Male', 'clicks' => 320, 'impressions' => 6200, 'ctr' => '5.2%', 'cost' => '$320', 'conversions' => 38, 'conv_rate' => '1.2%', 'cpa' => '$8.42'],
    ['group' => 'Female', 'clicks' => 270, 'impressions' => 5200, 'ctr' => '5.2%', 'cost' => '$278', 'conversions' => 31, 'conv_rate' => '1.0%', 'cpa' => '$8.97'],
    ['group' => 'Unknown', 'clicks' => 125, 'impressions' => 2500, 'ctr' => '5.0%', 'cost' => '$130', 'conversions' => 15, 'conv_rate' => '0.9%', 'cpa' => '$8.67'],
];
?>

<style>
    .audiences-page {
        --aud-surface: var(--color-white);
        --aud-surface-alt: var(--bg-light-gray);
        --aud-border: var(--bg-gray2);
        --aud-accent: var(--color-third);
        --aud-danger: var(--color-red);
        --aud-hover: var(--color-hover);
        --aud-active: var(--color-active);
        --aud-muted: var(--color-dark);
        --aud-shadow: var(--shadow);
        background: var(--bg-gray);
        color: var(--color-first);
    }

    .audiences-page .hero,
    .audiences-page .aud-card,
    .audiences-page .demo-card {
        background: var(--aud-surface);
        border: 1px solid var(--aud-border);
        border-radius: 12px;
        box-shadow: var(--aud-shadow);
    }

    .audiences-page .demo-card {
        border-radius: 10px;
    }

    .audiences-page .hero {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px;
    }

    .audiences-page .hero-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
    }

    .audiences-page .hero-subtitle {
        color: var(--aud-muted);
        font-size: 0.95rem;
    }

    .audiences-page .hero-controls,
    .audiences-page .quick-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .audiences-page .quick-filters {
        gap: 8px;
    }

    .audiences-page .pill-btn {
        border: 1px solid var(--aud-border);
        background: var(--aud-surface);
        color: var(--color-first);
        border-radius: 20px;
        padding: 6px 12px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .audiences-page .pill-btn:hover {
        background: var(--aud-hover);
    }

    .audiences-page .pill-btn.active {
        border-color: var(--aud-accent);
        color: var(--aud-accent);
        background: var(--aud-active);
    }

    .audiences-page .select,
    .audiences-page .date-range-trigger {
        border: 1px solid var(--aud-border);
        border-radius: 8px;
        padding: 8px 12px;
        background: var(--aud-surface);
        color: var(--color-first);
        cursor: pointer;
        min-height: 40px;
    }

    .audiences-page .select {
        min-width: 180px;
    }

    .audiences-page .date-range-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .audiences-page .date-range-trigger .label {
        font-weight: 600;
    }

    .audiences-page .aud-banner {
        border: 1px solid var(--aud-accent);
        border-radius: 10px;
        padding: 10px 14px;
        color: var(--color-first);
    }

    .audiences-page .aud-banner i {
        color: var(--aud-accent);
        margin-right: 6px;
    }

    .audiences-page .aud-toolbar {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .audiences-page .metric-btn {
        border: 1px solid var(--bg-gray2);
        border-radius: 4px;
        padding: 12px;
        background: var(--color-white);
        gap: 10px;
        min-width: 140px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12);
        transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .audiences-page .metric-btn:hover {
        background: var(--color-hover);
        border-color: #cfd4dc;
    }

    .audiences-page .metric-btn .metric-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .audiences-page .aud-chevron {
        margin-left: auto;
        font-size: 12px;
        opacity: 0.7;
    }

    .audiences-page .chart-controls {
        color: #6c757d;
        cursor: pointer;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid transparent;
        min-width: 82px;
        font-weight: 600;
        font-size: 12px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .audiences-page .chart-controls svg {
        color: #6c757d;
    }

    .audiences-page .chart-controls:hover {
        background: var(--color-hover);
        border-color: #e0e4eb;
        color: var(--color-first);
    }

    .audiences-page .aud-metric,
    .audiences-page .aud-control {
        position: relative;
    }

    .audiences-page .aud-menu {
        position: absolute;
        top: 44px;
        right: 0;
        min-width: 320px;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.16);
        padding: 6px 0;
        display: none;
        z-index: 20;
    }

    .audiences-page .aud-menu.visible {
        display: block;
    }

    .audiences-page .aud-menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        cursor: pointer;
        font-weight: 600;
        color: var(--color-first);
    }

    .audiences-page .aud-menu-item:hover {
        background: var(--bg-gray);
    }

    .audiences-page .aud-menu-item.disabled {
        color: var(--color-dark);
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .audiences-page .aud-menu-item.active {
        background: var(--color-active);
        color: var(--color-third);
    }

    .audiences-page .aud-card.expanded #audienceTrendChart {
        height: 420px !important;
    }

    .audiences-page .aud-table-toggle {
        font-weight: 600;
        color: var(--color-first);
    }

    .audiences-page .aud-table-shell table thead th {
        position: sticky;
        top: 0;
        background: var(--color-white);
        z-index: 1;
        border-bottom: 1px solid var(--bg-gray2);
    }

    .audiences-page .aud-table-shell table tbody td {
        border-bottom: 1px solid var(--bg-gray2);
        font-size: 14px;
    }

    .audiences-page .aud-table-shell .status-dot {
        width: 10px;
        height: 10px;
        display: inline-block;
        border-radius: 50%;
        margin-right: 6px;
    }

    .audiences-page .aud-table-shell .status-dot.green { background: #1e8e3e; }
    .audiences-page .aud-table-shell .status-dot.gray { background: #5f6368; }

    /* Demo section */
    .demo-card {
        margin-top: 16px;
    }
    .demo-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 14px;
    }
    .demo-tab {
        border: none;
        background: transparent;
        padding: 10px 16px;
        font-weight: 500;
        color: var(--color-dark);
        border-bottom: 2px solid transparent;
        cursor: pointer;
    }
    .demo-tab.active {
        color: var(--color-third);
        border-bottom-color: var(--color-third);
    }
    .demo-banner {
        border: 1px solid var(--color-third);
        border-radius: 10px;
        padding: 10px 14px;
        color: var(--color-first);
    }
    .demo-banner .material-icons {
        color: var(--color-third);
    }
    .audiences-page .chart-footer {
        border-top: 1px solid var(--aud-border);
        padding: 12px;
    }

    .audiences-page .bottom-link {
        color: var(--aud-muted);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .audiences-page .bottom-link:hover {
        color: var(--color-first);
    }

    .audiences-page .tabs {
        display: flex;
        gap: 8px;
        border-bottom: 1px solid var(--aud-border);
        margin-bottom: 12px;
    }

    .audiences-page .tab-btn {
        padding: 10px 14px;
        border: none;
        background: transparent;
        color: var(--aud-muted);
        border-bottom: 2px solid transparent;
        cursor: pointer;
        font-weight: 600;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .audiences-page .tab-btn.active {
        border-bottom-color: var(--aud-accent);
        color: var(--aud-accent);
    }

    .audiences-page .demo-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .audiences-page .download-btn {
        border: 1px solid var(--aud-border);
        background: var(--aud-surface);
        color: var(--color-first);
        border-radius: 8px;
        padding: 8px 12px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .audiences-page .download-btn:hover {
        background: var(--aud-hover);
    }

    .audiences-page .demo-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
        background: var(--aud-surface);
    }

    .audiences-page .demo-table th,
    .audiences-page .demo-table td {
        padding: 10px 12px;
        border-bottom: 1px solid var(--aud-border);
        text-align: left;
        white-space: nowrap;
        font-size: 0.95rem;
    }

    .audiences-page .demo-table th {
        background: var(--aud-surface-alt);
        color: var(--color-first);
        font-weight: 600;
    }

    .audiences-page .demo-table tbody tr:hover {
        background: var(--aud-hover);
    }

    .audiences-page .aud-card.fullscreen-card {
        position: fixed;
        inset: 16px;
        z-index: 1060;
        overflow: auto;
        background: var(--bg-gray);
        max-width: 1200px;
        margin: 0 auto;
    }

    /* ---- TABLE BORDERS: Add borders to all sides of th and td, not hide any border ---- */
    .audiences-page .table-shell { 
        overflow-x: auto;
        background: #f8f9fa;
        padding: 0;
        border: 1px solid #dadce0;
        border-radius: 0;
    }
    .audiences-page .table-sticky {
        min-width: 1200px;
        background: var(--color-white);
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #dadce0;
    }
    .audiences-page .table-sticky thead th,
    .audiences-page .table-sticky tbody td {
        border: 1px solid #dadce0 !important;
    }
    .audiences-page .table-sticky thead th {
        position: sticky;
        top: 0;
        background: var(--color-white);
        padding: 12px 10px;
        font-size: 14px;
        color: #202124;
        font-weight: 600;
        text-align: left;
        z-index: 5;
    }
    .audiences-page .table-sticky thead th:last-child,
    .audiences-page .table-sticky tbody td:last-child {
        border-right: 1px solid #dadce0 !important;
    }
    .audiences-page .table-sticky tbody tr:hover {
        background: #f8f9fa;
    }
    .audiences-page .row-selected { background: var(--color-active) !important; }

    .audiences-page .date-popover {
        position: fixed;
        background: var(--aud-surface);
        border: 1px solid var(--aud-border);
        border-radius: 10px;
        box-shadow: var(--aud-shadow);
        padding: 12px;
        width: 260px;
        z-index: 30;
    }

    .audiences-page .date-popover .actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 10px;
    }

    .audiences-page .date-popover input[type="date"] {
        width: 100%;
        border: 1px solid var(--aud-border);
        border-radius: 6px;
        padding: 6px 8px;
        background: var(--aud-surface);
        color: var(--color-first);
    }

    @media (max-width: 576px) {
        .audiences-page .hero-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }


    /* extra css */

    .top-actions-wrapper {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 10px 0;
    }

    .ad-btn {
        background: #f8f9fa;
        border: 1px solid #ddd;
        padding: 6px 14px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        font-size: 14px;
        cursor: pointer;
        color: #444;
        gap: 5px;
    }

    .ad-btn:hover {
        background: #eee;
    }

    .divider {
        width: 1px;
        height: 32px;
        background: #d0d0d0;
    }

    .top-actions {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .action-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        color: #5f6368;
        font-size: 14px;
    }

    .action-item .material-icons {
        font-size: 22px;
        margin-bottom: 3px;
        color: #5f6368;
    }

    .action-item:hover {
        color: #202124;
    }

    .action-item:hover .material-icons {
        color: #202124;
    }


    .someextra {
        width: 100% !important;
    }

    .dropdown-menu .list-group-item {
        cursor: pointer;
    }

    .dropdown-menu .list-group-item:hover {
        background: #f8f9fa;
    }

    /* Filter menu improvements */
    .aud-filter-item, .demo-filter-item {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .aud-filter-item:hover, .demo-filter-item:hover {
        background-color: #f8f9fa;
    }

    .aud-column-toggle, .demo-column-toggle {
        cursor: pointer;
    }

    .aud-column-toggle:hover, .demo-column-toggle:hover {
        background-color: #f8f9fa;
    }

    .aud-column-toggle .form-check,
    .demo-column-toggle .form-check {
        margin: 0;
        padding: 4px 0;
        cursor: pointer;
    }

    .aud-column-toggle .form-check-input,
    .demo-column-toggle .form-check-input {
        cursor: pointer;
        margin-top: 0.25rem;
    }

    .aud-column-toggle .form-check-label,
    .demo-column-toggle .form-check-label {
        cursor: pointer;
        margin-left: 0.5rem;
    }

    .aud-view-option, .aud-segment-option,
    .demo-segment-option {
        cursor: pointer;
    }

    .aud-view-option:hover, .aud-segment-option:hover,
    .demo-segment-option:hover {
        background-color: #f8f9fa;
    }
    
    /* Filter functionality styles */
    .audiences-page .filter-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        position: relative;
    }
    
    .audiences-page .filter-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        background: var(--color-third);
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }
    
    .audiences-page .add-filter-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: var(--color-first);
        font-weight: 600;
        transition: color 0.15s ease;
    }
    
    .audiences-page .add-filter-btn:hover {
        color: var(--color-third);
    }
    
    .audiences-page .kw-filter-menu {
        position: absolute;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12);
        padding: 10px 0;
        min-width: 280px;
        top: 44px;
        left: 0;
        z-index: 10;
        display: none;
    }
    
    .audiences-page .kw-filter-menu.visible {
        display: block;
    }
    
    .audiences-page #audAddFilterMenu .filter-item,
    .audiences-page #demoAddFilterMenu .filter-item {
        transition: background-color 0.15s ease;
    }
    
    .audiences-page #audAddFilterMenu .filter-item:hover,
    .audiences-page #demoAddFilterMenu .filter-item:hover {
        background-color: var(--bg-gray);
    }
    
    .audiences-page #audAddFilterMenu .filter-recent,
    .audiences-page #demoAddFilterMenu .filter-recent {
        transition: background-color 0.15s ease;
    }
    
    .audiences-page #audAddFilterMenu .filter-recent:hover,
    .audiences-page #demoAddFilterMenu .filter-recent:hover {
        background-color: var(--color-hover) !important;
    }
    
    .audiences-page .active-filters-container {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .audiences-page .status-pill {
        border: 1px solid var(--bg-gray2);
        border-radius: 18px;
        padding: 4px 12px;
        background: var(--color-white);
        font-size: 14px;
        cursor: pointer;
    }
    
    .audiences-page .active-filter-pill {
        border: 1px solid var(--bg-gray2);
        border-radius: 18px;
        padding: 4px 12px;
        background: var(--color-white);
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    
    .audiences-page .active-filter-pill:hover {
        background: var(--bg-gray);
    }
    
    .audiences-page .filter-pill-close {
        color: var(--color-dark);
        font-size: 16px;
        line-height: 1;
        margin-left: 6px;
        cursor: pointer;
        font-weight: bold;
    }
    
    .audiences-page .filter-pill-close:hover {
        color: var(--color-red);
    }
</style>

<!-- Main Content Section -->
<section class="main-section w-100 pb-5 audiences-page">
    <div class="container-fluid webContent position-relative">
        <?php $pageTitle = 'Audiences'; $dateRowClass = 'row mb-4'; include("includes/date-range.php"); ?>        
    </div>
    
    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="aud-card mb-4">

                    <div class="px-3 pt-3">
                        <h5 class="mb-4 color-first fw-medium">Audience performance</h5>
                        <div class="d-flex justify-content-between align-items-center aud-banner mb-4 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-icons">info</span>
                                <span id="aud-banner-text">You are viewing data between 2025-11-24 and 2025-11-27</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <a href="#" class="text-decoration-none color-third fw-500" id="aud-change-range">Change date
                                    range</a>
                                <a href="#" class="text-decoration-none color-third fw-500" id="aud-dismiss">Dismiss</a>
                            </div>
                        </div>
                    </div>
            
                    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap justify-content-end aud-toolbar">
                        <div class="aud-metric">
                            <button class="metric-btn d-flex align-items-center" id="metric-primary">
                                <span class="metric-dot bg-color-third"></span>
                                <span class="color-first" id="metricPrimaryLabel">Clicks</span>
                                <span class="aud-chevron material-icons">expand_more</span>
                            </button>
                            <div class="aud-menu" id="audPrimaryMenu"></div>
                        </div>
                        <div class="aud-metric">
                            <button class="metric-btn d-flex align-items-center" id="metric-secondary">
                                <span class="metric-dot bg-color-red"></span>
                                <span class="color-first" id="metricSecondaryLabel">None</span>
                                <span class="aud-chevron material-icons">expand_more</span>
                            </button>
                            <div class="aud-menu" id="audSecondaryMenu"></div>
                        </div>
                        <div class="aud-control">
                            <div class="chart-controls" id="chartTypeToggle">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 16.5L9 10L13 16L21 6.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span id="audChartTypeLabel">Chart type</span>
                            </div>
                            <div class="aud-menu aud-chart-type-menu" id="audChartTypeMenu">
                                <div class="aud-menu-item" data-type="line">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 16.5L9 10L13 16L21 6.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Time series chart</span>
                                </div>
                                <div class="aud-menu-item disabled" data-type="stacked">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 17l6-6 4 6 8-10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Stacked time series chart</span>
                                </div>
                                <div class="aud-menu-item" data-type="bar">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="12" width="4" height="8"></rect>
                                        <rect x="10" y="8" width="4" height="12"></rect>
                                        <rect x="17" y="5" width="4" height="15"></rect>
                                    </svg>
                                    <span>Summary chart</span>
                                </div>
                            </div>
                        </div>
                        <div class="aud-control">
                            <div class="chart-controls" id="expandToggle">
                                <span id="audExpandIcon">
                                    <svg width="18" height="18" viewBox="0 0 512 512" version="1.1"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <g fill="#6c757d" transform="translate(64.000000, 64.000000)">
                                                <path d="M42.6666667,0 L0,0 L0,42.6666667 L0,128 L42.6666667,128 L42.6666667,42.6666667 L128,42.6666667 L128,0 L42.6666667,0 Z M42.6666667,256 L0,256 L0,341.333333 L0,384 L42.6666667,384 L128,384 L128,341.333333 L42.6666667,341.333333 L42.6666667,256 Z M256,0 L256,42.6666667 L341.333333,42.6666667 L341.333333,128 L384,128 L384,42.6666667 L384,0 L341.333333,0 L256,0 Z M341.333333,341.333333 L256,341.333333 L256,384 L341.333333,384 L384,384 L384,341.333333 L384,256 L341.333333,256 L341.333333,341.333333 Z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                                <span id="audExpandLabel">Expand</span>
                            </div>
                        </div>
                        <div class="aud-control">
                            <div class="chart-controls" id="adjustToggle">
                                <svg fill="#6c757d" width="18" height="18" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1,4A1,1,0,0,1,2,3H12a1,1,0,0,1,0,2H2A1,1,0,0,1,1,4ZM22,3H17V2a1,1,0,0,0-2,0V6a1,1,0,0,0,2,0V5h5a1,1,0,0,0,0-2ZM2,13H8a1,1,0,0,0,0-2H2a1,1,0,0,0,0,2Zm20-2H13V10a1,1,0,0,0-2,0v4a1,1,0,0,0,2,0V13h9a1,1,0,0,0,0-2ZM2,21H15a1,1,0,0,0,0-2H2a1,1,0,0,0,0,2Zm20-2H20V18a1,1,0,0,0-2,0v4a1,1,0,0,0,2,0V21h2a1,1,0,0,0,0-2Z">
                                    </path>
                                </svg>
                                <span id="audAdjustLabel">Adjust</span>
                            </div>
                            <div class="aud-menu aud-adjust-menu" id="audAdjustMenu">
                                <div class="aud-menu-item active" data-interval="daily">Daily</div>
                                <div class="aud-menu-item disabled" data-interval="weekly">Weekly</div>
                                <div class="aud-menu-item disabled" data-interval="monthly">Monthly</div>
                                <div class="aud-menu-item disabled" data-interval="quarterly">Quarterly</div>
                                <div class="aud-menu-item disabled" data-interval="yearly">Yearly</div>
                            </div>
                        </div>
                    </div>
            
                    <div id="audienceTrendChart" style="height:280px;"></div>
            
                    <div class="chart-footer d-flex justify-content-between align-items-center mt-3">
                        <button class="aud-table-toggle d-flex align-items-center gap-1 no-bg-btn" id="audTableToggle">
                            <span class="material-icons" id="audTableIcon">expand_more</span>
                            <span id="audTableText">Show table</span>
                        </button>
                        <a href="#" class="text-decoration-none color-third">Edit audience</a>
                    </div>
                    
                    <div id="aud-table-placeholder" class="d-none">
                        <div class="aud-table-toolbar d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2 px-2">
                            <div class="d-flex align-items-center justify-content-between gap-3 mb-2 px-2">
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <div class="position-relative">
                                        <button class="filter-btn" title="Filter" id="audFilterToggle" style="background: transparent; border: none; cursor: pointer; position: relative;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                            </svg>
                                            <span class="filter-badge" style="position: absolute; top: -6px; right: -6px; background: var(--color-third); color: white; border-radius: 50%; width: 18px; height: 18px; display: none; align-items: center; justify-content: center; font-size: 10px;">0</span>
                                        </button>
                                    </div>
                                    <div class="active-filters-container" id="audActiveFiltersContainer" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;"></div>
                                    <div class="position-relative">
                                        <button class="add-filter-btn" id="audAddFilterBtn" style="background: transparent; border: none; cursor: pointer; font-size: 14px; color: var(--color-first); font-weight: 600;">Add filter</button>
                                        <div class="kw-filter-menu" id="audAddFilterMenu" style="position: absolute; background: var(--color-white); border: 1px solid var(--bg-gray2); border-radius: 10px; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12); padding: 10px 0; min-width: 340px; top: 44px; left: 0; z-index: 10; display: none;">
                                            <div class="px-3 pb-2 pt-2">
                                                <div class="input-group mb-2">
                                                    <input type="text" class="form-control" placeholder="Search" aria-label="Search filters" id="audAddFilterSearchInput" style="border-radius:4px 0 0 4px; border:1px solid var(--bg-gray2);">
                                                    <button class="btn btn-outline-secondary" type="button" style="border-radius:0 4px 4px 0; border-left:0; border-color:var(--bg-gray2);">
                                                        <span class="material-icons" style="font-size:18px;">search</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div style="font-size:13px; color:#888; padding:3px 18px 3px 18px;">Recent filters</div>
                                            <ul class="list-unstyled m-0" id="audRecentFiltersList">
                                                <li class="filter-recent px-3 py-2" style="cursor:pointer;background:#f6f7fa;">Clicks not equals 990</li>
                                            </ul>
                                            <div style="height:1px; background:#ededed; margin:0px 0 0 0;"></div>
                                            <div class="px-0 py-2" style="max-height:240px;overflow-y:auto;">
                                                <ul class="list-unstyled mb-0" id="audAllFilterList">
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="targeted_location">Targeted location</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="campaign">Campaign</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="bid_adj">Bid adj.</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="clicks">Clicks</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="impressions">Impr.</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="ctr">CTR</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cost">Cost</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="conversions">Conv.</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="conv_rate">Conv. rate</li>
                                                    <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cpa">CPA</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
            
                                <div class="top-actions-wrapper">
                                    <div class="dropdown">
                                        <button class="btn btn-light border dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" id="audViewDropdown">
                                            Ad group view
                                        </button>
                                        <ul class="dropdown-menu" id="audViewMenu">
                                            <li><a class="dropdown-item aud-view-option" href="#" data-value="all">All ad groups</a></li>
                                            <li><a class="dropdown-item aud-view-option" href="#" data-value="enabled">Enabled ad groups</a></li>
                                            <li><a class="dropdown-item aud-view-option" href="#" data-value="paused">Paused ad groups</a></li>
                                            <li><a class="dropdown-item aud-view-option" href="#" data-value="removed">Removed ad groups</a></li>
                                        </ul>
                                    </div>
            
                                    <div class="divider"></div>
                                    <div class="top-actions">
                                        <div class="dropdown">
                                            <div class="action-item" data-bs-toggle="dropdown" style="cursor:pointer;" id="audSegmentTrigger">
                                                <span class="material-icons">segment</span>
                                                <span class="label">Segment</span>
                                            </div>
            
                                            <ul class="dropdown-menu" id="audSegmentMenu">
                                                <li><a class="dropdown-item aud-segment-option" href="#" data-segment="device">Device</a></li>
                                                <li><a class="dropdown-item aud-segment-option" href="#" data-segment="location">Location</a></li>
                                                <li><a class="dropdown-item aud-segment-option" href="#" data-segment="time">Time</a></li>
                                                <li><a class="dropdown-item aud-segment-option" href="#" data-segment="audience">Audience</a></li>
                                                <li><a class="dropdown-item aud-segment-option" href="#" data-segment="conversions">Conversions</a></li>
                                            </ul>
                                        </div>
            
                                        <div class="dropdown">
                                            <div class="action-item" data-bs-toggle="dropdown" style="cursor:pointer;" id="audColumnsTrigger">
                                                <span class="material-icons">view_week</span>
                                                <span class="label">Columns</span>
                                            </div>
            
                                            <ul class="dropdown-menu" id="audColumnsMenu">
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="1">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="1">
                                                        <label class="form-check-label">Targeted location</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="2">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="2">
                                                        <label class="form-check-label">Campaign</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="3">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="3">
                                                        <label class="form-check-label">Bid adj.</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="4">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="4">
                                                        <label class="form-check-label">Clicks</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="5">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="5">
                                                        <label class="form-check-label">Impr.</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="6">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="6">
                                                        <label class="form-check-label">CTR</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="7">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="7">
                                                        <label class="form-check-label">Cost</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="8">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="8">
                                                        <label class="form-check-label">Conv.</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="9">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="9">
                                                        <label class="form-check-label">Conv. rate</label>
                                                    </span>
                                                </a></li>
                                                <li><a class="dropdown-item aud-column-toggle" href="#" data-column="10">
                                                    <span class="form-check">
                                                        <input class="form-check-input" type="checkbox" checked data-column-index="10">
                                                        <label class="form-check-label">CPA</label>
                                                    </span>
                                                </a></li>
                                            </ul>
                                        </div>
            
            
                                        <div class="dropdown">
                                            <div class="action-item" data-bs-toggle="dropdown" style="cursor:pointer;">
                                                <span class="material-icons">more_vert</span>
                                                <span class="label">More</span>
                                            </div>
            
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" id="audExportData">Export data</a></li>
                                                <li><a class="dropdown-item" href="#" id="audDownloadReport">Download report</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
            
            
                            </div>
            
                            <div class=" location-card">
            
                                <div class="table-responsive table-shell">
                                    <div class="material-table">
                                        <table id="myTable" class="display table mb-0 align-middle table-sticky someextra">
                                            <thead>
                                                <tr>
                                                    <th style=";" class="text-center ">
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="selectAllLocations">
                                                        </div>
                                                    </th>
                                                    <th class="">1 Targeted location</th>
                                                    <th>10 Campaign</th>
                                                    <th class="text-center">2 Bid adj.</th>
                                                    <th class="text-end">3 Clicks</th>
                                                    <th class="text-end">4 Impr.</th>
                                                    <th class="text-end">5 CTR</th>
                                                    <th class="text-end">6 Cost</th>
                                                    <th class="text-end">7 Conv.</th>
                                                    <th class="text-end">8 Conv. rate</th>
                                                    <th class="text-end">9 CPA</th>
                                                </tr>
                                            </thead>
            
                                            <tbody>
            
                                                <!-- TOTAL Row -->
                                                <tr class="table-total-row">
                                                    <td class=""></td>
                                                    <td class="text-muted ">1 Total: Locations</td>
                                                    <td>2</td>
                                                    <td class="text-center text-muted">3</td>
                                                    <td class="text-end">4</td>
                                                    <td class="text-end">5</td>
                                                    <td class="text-end">6</td>
                                                    <td class="text-end">7</td>
                                                    <td class="text-end">8</td>
                                                    <td class="text-end">9</td>
                                                    <td class="text-end">10</td>
                                                </tr>
            
                                                <!-- EXAMPLE ROW 1 -->
                                                <tr>
                                                    <td class="text-center sticky-col sticky-col-1">
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input location-row-checkbox"
                                                                type="checkbox">
                                                        </div>
                                                    </td>
                                                    <td class="sticky-col sticky-col-2"><a href="#">New York</a></td>
                                                    <td><a href="#">Campaign A</a></td>
                                                    <td class="text-center">
                                                        <button class="bid-btn">Adjust</button>
                                                        <div class="text-muted small">10%</div>
                                                    </td>
                                                    <td class="text-end">150</td>
                                                    <td class="text-end">2,500</td>
                                                    <td class="text-end">6.0%</td>
                                                    <td class="text-end">$45</td>
                                                    <td class="text-end">3.2</td>
                                                    <td class="text-end">2.5%</td>
                                                    <td class="text-end">$14</td>
                                                </tr>
            
                                                <!-- EXAMPLE ROW 2 -->
                                                <tr>
                                                    <td class="text-center sticky-col sticky-col-1">
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input location-row-checkbox"
                                                                type="checkbox">
                                                        </div>
                                                    </td>
                                                    <td class="sticky-col sticky-col-2"><a href="#">California</a></td>
                                                    <td><a href="#">Campaign B</a></td>
                                                    <td class="text-center">
                                                        <button class="bid-btn">Adjust</button>
                                                        <div class="text-muted small">—</div>
                                                    </td>
                                                    <td class="text-end">200</td>
                                                    <td class="text-end">5,000</td>
                                                    <td class="text-end">4.0%</td>
                                                    <td class="text-end">$55</td>
                                                    <td class="text-end">4.0</td>
                                                    <td class="text-end">3.8%</td>
                                                    <td class="text-end">$13</td>
                                                </tr>
            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
            
                        </div>
                    </div>
            
                </div>            
            </div>

            <div class="col-12">
                <div class="demo-card">
                    
                    <div class="">
                        <h5 class="mb-0 color-first p-3">Demographics</h5>
                        <div class="demo-tabs">
                            <button class="demo-tab active" data-tab="age">Age</button>
                            <button class="demo-tab" data-tab="gender">Gender</button>
                            <button class="demo-tab" data-tab="household">Household income</button>
                            <button class="demo-tab" data-tab="parental">Parental status</button>
                        </div>
                    </div>

                    <div class="px-3">

                        <div class="demo-banner d-flex align-items-center justify-content-between flex-wrap gap-2" id="demo-banner">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-icons">info</span>
                                <span id="demo-banner-text">You are viewing data between 2025-11-15 and 2025-12-12</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <a href="#" class="text-decoration-none color-third fw-500" id="demo-change-range">Change date range</a>
                                <a href="#" class="text-decoration-none color-third fw-500" id="demo-dismiss">Dismiss</a>
                            </div>
                        </div>
    
                        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end my-2">
                            <div class="aud-metric">
                                <button class="metric-btn d-flex align-items-center" id="demoPrimaryBtn">
                                    <span class="metric-dot bg-color-third"></span>
                                    <span class="color-first" id="demoPrimaryLabel">Clicks</span>
                                    <span class="aud-chevron material-icons">expand_more</span>
                                </button>
                                <div class="aud-menu" id="demoPrimaryMenu"></div>
                            </div>
                            <div class="aud-metric">
                                <button class="metric-btn d-flex align-items-center" id="demoSecondaryBtn">
                                    <span class="metric-dot bg-color-red"></span>
                                    <span class="color-first" id="demoSecondaryLabel">None</span>
                                    <span class="aud-chevron material-icons">expand_more</span>
                                </button>
                                <div class="aud-menu" id="demoSecondaryMenu"></div>
                            </div>
                            <div class="aud-control">
                                <div class="chart-controls" id="demoChartTypeToggle">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 16.5L9 10L13 16L21 6.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span id="demoChartTypeLabel">Chart type</span>
                                </div>
                                <div class="aud-menu aud-chart-type-menu" id="demoChartTypeMenu">
                                    <div class="aud-menu-item" data-type="line">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 16.5L9 10L13 16L21 6.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <span>Time series chart</span>
                                    </div>
                                    <div class="aud-menu-item disabled" data-type="stacked">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 17l6-6 4 6 8-10" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <span>Stacked time series chart</span>
                                    </div>
                                    <div class="aud-menu-item" data-type="bar">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="12" width="4" height="8"></rect>
                                            <rect x="10" y="8" width="4" height="12"></rect>
                                            <rect x="17" y="5" width="4" height="15"></rect>
                                        </svg>
                                        <span>Summary chart</span>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div id="demoChart" style="height:240px;"></div>
                        
                    </div>

                    <div class="chart-footer d-flex justify-content-between align-items-center mt-3">
                        <button class="aud-table-toggle d-flex align-items-center gap-1 no-bg-btn" id="demoTableToggle">
                            <span class="material-icons" id="demoTableIcon">expand_more</span>
                            <span id="demoTableText">Show table</span>
                        </button>
                        <a href="#" class="text-decoration-none color-third">Edit demographics</a>
                        
                    </div>

                    <div id="demo-table-wrap" class="d-none">
                        <div class="aud-table-toolbar d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2 px-2">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <div class="position-relative">
                                    <button class="filter-btn" title="Filter" id="demoFilterToggle" style="background: transparent; border: none; cursor: pointer; position: relative;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                        </svg>
                                        <span class="filter-badge" style="position: absolute; top: -6px; right: -6px; background: var(--color-third); color: white; border-radius: 50%; width: 18px; height: 18px; display: none; align-items: center; justify-content: center; font-size: 10px;">0</span>
                                    </button>
                                </div>
                                <div class="active-filters-container" id="demoActiveFiltersContainer" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;"></div>
                                <div class="position-relative">
                                    <button class="add-filter-btn" id="demoAddFilterBtn" style="background: transparent; border: none; cursor: pointer; font-size: 14px; color: var(--color-first); font-weight: 600;">Add filter</button>
                                    <div class="kw-filter-menu" id="demoAddFilterMenu" style="position: absolute; background: var(--color-white); border: 1px solid var(--bg-gray2); border-radius: 10px; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12); padding: 10px 0; min-width: 340px; top: 44px; left: 0; z-index: 10; display: none;">
                                        <div class="px-3 pb-2 pt-2">
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" placeholder="Search" aria-label="Search filters" id="demoAddFilterSearchInput" style="border-radius:4px 0 0 4px; border:1px solid var(--bg-gray2);">
                                                <button class="btn btn-outline-secondary" type="button" style="border-radius:0 4px 4px 0; border-left:0; border-color:var(--bg-gray2);">
                                                    <span class="material-icons" style="font-size:18px;">search</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div style="font-size:13px; color:#888; padding:3px 18px 3px 18px;">Recent filters</div>
                                        <ul class="list-unstyled m-0" id="demoRecentFiltersList">
                                            <li class="filter-recent px-3 py-2" style="cursor:pointer;background:#f6f7fa;">Clicks not equals 990</li>
                                        </ul>
                                        <div style="height:1px; background:#ededed; margin:0px 0 0 0;"></div>
                                        <div class="px-0 py-2" style="max-height:240px;overflow-y:auto;">
                                            <ul class="list-unstyled mb-0" id="demoAllFilterList">
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="group">Group</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="clicks">Clicks</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="impressions">Impr.</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="ctr">CTR</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cost">Cost</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="conversions">Conv.</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="conv_rate">Conv. rate</li>
                                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cpa">CPA</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 toolbar-icons">
                                <div class="dropdown">
                                    <button class="no-bg-btn d-flex flex-column align-items-center gap-1 color-dark" data-bs-toggle="dropdown" id="demoSegmentTrigger">
                                        <span class="material-icons">segment</span>
                                        <span class="text-xs">Segment</span>
                                    </button>
                                    <ul class="dropdown-menu" id="demoSegmentMenu">
                                        <li><a class="dropdown-item demo-segment-option" href="#" data-segment="age">Age</a></li>
                                        <li><a class="dropdown-item demo-segment-option" href="#" data-segment="gender">Gender</a></li>
                                        <li><a class="dropdown-item demo-segment-option" href="#" data-segment="household">Household income</a></li>
                                        <li><a class="dropdown-item demo-segment-option" href="#" data-segment="parental">Parental status</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown">
                                    <button class="no-bg-btn d-flex flex-column align-items-center gap-1 color-dark" data-bs-toggle="dropdown" id="demoColumnsTrigger">
                                        <span class="material-icons">view_week</span>
                                        <span class="text-xs">Columns</span>
                                    </button>
                                    <ul class="dropdown-menu" id="demoColumnsMenu">
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="0">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="0">
                                                <label class="form-check-label">Group</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="1">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="1">
                                                <label class="form-check-label">Clicks</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="2">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="2">
                                                <label class="form-check-label">Impr.</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="3">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="3">
                                                <label class="form-check-label">CTR</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="4">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="4">
                                                <label class="form-check-label">Cost</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="5">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="5">
                                                <label class="form-check-label">Conv.</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="6">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="6">
                                                <label class="form-check-label">Conv. rate</label>
                                            </span>
                                        </a></li>
                                        <li><a class="dropdown-item demo-column-toggle" href="#" data-column="7">
                                            <span class="form-check">
                                                <input class="form-check-input" type="checkbox" checked data-column-index="7">
                                                <label class="form-check-label">CPA</label>
                                            </span>
                                        </a></li>
                                    </ul>
                                </div>
                                <div class="dropdown">
                                    <button class="no-bg-btn d-flex flex-column align-items-center gap-1 color-dark" data-bs-toggle="dropdown">
                                        <span class="material-icons">more_vert</span>
                                        <span class="text-xs">More</span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" id="demoExportData">Export data</a></li>
                                        <li><a class="dropdown-item" href="#" id="demoDownloadReport">Download report</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" style="max-height:420px; overflow-y:auto;">
                            <table class="demo-table">
                                <thead>
                                    <tr>
                                        <th>Group</th>
                                        <th>Clicks</th>
                                        <th>Impr.</th>
                                        <th>CTR</th>
                                        <th>Cost</th>
                                        <th>Conv.</th>
                                        <th>Conv. rate</th>
                                        <th>CPA</th>
                                    </tr>
                                </thead>
                                <tbody id="demoTableBody"></tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        
            <div class="col-12">
                <div id="aud-date-popover" class="date-popover d-none">
                    <div class="mb-2">
                        <label class="text-muted small">From</label>
                        <input type="date" id="aud-date-from" value="2025-11-11">
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small">To</label>
                        <input type="date" id="aud-date-to" value="2025-11-29">
                    </div>
                    <div class="actions">
                        <button class="btn btn-sm btn-light" id="aud-date-cancel">Cancel</button>
                        <button class="btn btn-sm btn-primary" id="aud-date-apply">Apply</button>
                    </div>
                </div>
                
                <div id="demo-date-popover" class="date-popover d-none">
                    <div class="mb-2">
                        <label class="text-muted small">From</label>
                        <input type="date" id="demo-date-from" value="2025-11-15">
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small">To</label>
                        <input type="date" id="demo-date-to" value="2025-12-12">
                    </div>
                    <div class="actions">
                        <button class="btn btn-sm btn-light" id="demo-date-cancel">Cancel</button>
                        <button class="btn btn-sm btn-primary" id="demo-date-apply">Apply</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    $(document).ready(function () {
        const demoDataRaw = {
            age: <?php echo json_encode($demoAge); ?>,
            gender: <?php echo json_encode($demoGender); ?>,
            household: [
                { group: 'Top 10%', clicks: 10, impressions: 120, ctr: '8.3%', cost: '$12', conversions: 1, conv_rate: '0.8%', cpa: '$12.00' },
                { group: '11-20%', clicks: 8, impressions: 100, ctr: '8.0%', cost: '$10', conversions: 1, conv_rate: '1.0%', cpa: '$10.00' },
                { group: '21-30%', clicks: 6, impressions: 90, ctr: '6.7%', cost: '$8', conversions: 0, conv_rate: '0.0%', cpa: '$0.00' },
                { group: '31-40%', clicks: 5, impressions: 80, ctr: '6.3%', cost: '$7', conversions: 0, conv_rate: '0.0%', cpa: '$0.00' },
            ],
            parental: [
                { group: 'Parent', clicks: 22, impressions: 260, ctr: '8.5%', cost: '$22', conversions: 2, conv_rate: '0.8%', cpa: '$11.00' },
                { group: 'Not a parent', clicks: 18, impressions: 240, ctr: '7.5%', cost: '$18', conversions: 1, conv_rate: '0.4%', cpa: '$18.00' },
                { group: 'Unknown', clicks: 12, impressions: 210, ctr: '5.7%', cost: '$12', conversions: 0, conv_rate: '0.0%', cpa: '$0.00' },
            ]
        };
        const demoData = demoDataRaw && typeof demoDataRaw === 'object' ? demoDataRaw : { age: [], gender: [], household: [], parental: [] };

        const state = {
            start: '2025-11-11',
            end: '2025-11-29',
            activeQuick: null,
            demoStart: '2025-11-15',
            demoEnd: '2025-12-12',
            demoTab: 'age',
            demoMetric: 'clicks',
            demoSecondaryMetric: 'None',
            primaryMetric: 'Clicks',
            secondaryMetric: 'None',
            chartType: 'line',
            chartInterval: 'daily',
            expanded: false,
            audBannerDismissed: false,
            demoBannerDismissed: false
        };

        const getCssVar = (name, fallback = '') => {
            const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
            return value || fallback;
        };

        const uiTokens = () => ({
            accent: getCssVar('--color-third', '#3a86ff'),
            success: getCssVar('--color-second', '#6c5b7b'),
            danger: getCssVar('--color-red', '#DA0000'),
            border: getCssVar('--bg-gray2', '#cecdcd'),
            surface: getCssVar('--color-white', '#ffffff'),
            surfaceAlt: getCssVar('--bg-light-gray', '#ecf0f1'),
            text: getCssVar('--color-first', '#202124'),
            muted: getCssVar('--color-dark', '#5f6368'),
            mode: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light'
        });

        const metricColor = (metric) => {
            const tokens = uiTokens();
            const map = {
                'Clicks': tokens.accent,
                'Impressions': tokens.success,
                'Conversions': tokens.danger,
                'None': tokens.border
            };
            return map[metric] || tokens.accent;
        };

        const $dateLabel = $('#date-range-label');
        const $bannerText = $('#aud-banner-text');
        const $audBanner = $('.aud-banner');
        const $popover = $('#aud-date-popover');
        const $demoBannerText = $('#demo-banner-text');
        const $demoBanner = $('#demo-banner');
        const $demoPopover = $('#demo-date-popover');
        const $quickBtns = $('.pill-btn');
        const $metricPrimary = $('#metric-primary');
        const $metricSecondary = $('#metric-secondary');
        const $metricPrimaryLabel = $('#metricPrimaryLabel');
        const $metricSecondaryLabel = $('#metricSecondaryLabel');
        const $chartTypeToggle = $('#chartTypeToggle');
        const $chartTypeMenu = $('#audChartTypeMenu');
        const $chartTypeLabel = $('#audChartTypeLabel');
        const $expandToggle = $('#expandToggle');
        const $expandIcon = $('#audExpandIcon');
        const $expandLabel = $('#audExpandLabel');
        const $tableToggle = $('#audTableToggle');
        const $tableIcon = $('#audTableIcon');
        const $tableText = $('#audTableText');
        const $adjustToggle = $('#adjustToggle');
        const $adjustMenu = $('#audAdjustMenu');
        const $adjustLabel = $('#audAdjustLabel');
        const $primaryMenu = $('#audPrimaryMenu');
        const $secondaryMenu = $('#audSecondaryMenu');
        const $demoTableToggle = $('#demoTableToggle');
        const $demoTableIcon = $('#demoTableIcon');
        const $demoTableText = $('#demoTableText');
        const $demoPrimaryBtn = $('#demoPrimaryBtn');
        const $demoSecondaryBtn = $('#demoSecondaryBtn');
        const $demoPrimaryLabel = $('#demoPrimaryLabel');
        const $demoSecondaryLabel = $('#demoSecondaryLabel');
        const $demoPrimaryMenu = $('#demoPrimaryMenu');
        const $demoSecondaryMenu = $('#demoSecondaryMenu');
        const $demoChartTypeToggle = $('#demoChartTypeToggle');
        const $demoChartTypeLabel = $('#demoChartTypeLabel');
        const $demoChartTypeMenu = $('#demoChartTypeMenu');
        const expandIconSvg = `
            <svg width="18" height="18" viewBox="0 0 512 512" version="1.1"
                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g fill="#6c757d" transform="translate(64.000000, 64.000000)">
                        <path d="M42.6666667,0 L0,0 L0,42.6666667 L0,128 L42.6666667,128 L42.6666667,42.6666667 L128,42.6666667 L128,0 L42.6666667,0 Z M42.6666667,256 L0,256 L0,341.333333 L0,384 L42.6666667,384 L128,384 L128,341.333333 L42.6666667,341.333333 L42.6666667,256 Z M256,0 L256,42.6666667 L341.333333,42.6666667 L341.333333,128 L384,128 L384,42.6666667 L384,0 L341.333333,0 L256,0 Z M341.333333,341.333333 L256,341.333333 L256,384 L341.333333,384 L384,384 L384,341.333333 L384,256 L341.333333,256 L341.333333,341.333333 Z"></path>
                    </g>
                </g>
            </svg>`;
        const collapseIconSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                <path fill="currentColor" fill-rule="evenodd"
                    d="M18.028 9.964a.75.75 0 0 0-.75-.75h-2.492V6.722a.75.75 0 0 0-1.5 0v3.242c0 .415.335.75.75.75h3.242a.75.75 0 0 0 .75-.75m-3.992 8.064a.75.75 0 0 0 .75-.75v-2.493h2.492a.75.75 0 0 0 0-1.5h-3.242a.75.75 0 0 0-.75.75v3.243c0 .414.335.75.75.75m-4.072 0a.75.75 0 0 1-.75-.75v-2.493H6.722a.75.75 0 0 1 0-1.5h3.242a.75.75 0 0 1 .75.75v3.243a.75.75 0 0 1-.75.75M5.972 9.964a.75.75 0 0 1 .75-.75h2.492V6.722a.75.75 0 0 1 1.5 0v3.242a.75.75 0 0 1-.75.75H6.722a.75.75 0 0 1-.75-.75"
                    clip-rule="evenodd" />
            </svg>`;

        function formatRangeLabel(start, end) {
            const startMoment = moment(start);
            const endMoment = moment(end);

            if (!startMoment.isValid() || !endMoment.isValid()) {
                return `${start} - ${end}`;
            }

            const sameYear = startMoment.year() === endMoment.year();
            const sameMonth = startMoment.month() === endMoment.month();

            if (sameYear && sameMonth) {
                return `${startMoment.format('MMM D')} - ${endMoment.format('D, YYYY')}`;
            }

            if (sameYear) {
                return `${startMoment.format('MMM D')} - ${endMoment.format('MMM D, YYYY')}`;
            }

            return `${startMoment.format('MMM D, YYYY')} - ${endMoment.format('MMM D, YYYY')}`;
        }

        function updateRangeUI() {
            $dateLabel.text(formatRangeLabel(state.start, state.end));
            if ($audBanner.length && !$audBanner.hasClass('d-none')) {
                $bannerText.text(`You are viewing data between ${state.start} and ${state.end}`);
            }
            $('#aud-date-from').val(state.start);
            $('#aud-date-to').val(state.end);
            refreshAudienceChart();
        }

        function updateDemoRangeUI() {
            if ($demoBanner.length && !$demoBanner.hasClass('d-none')) {
                $demoBannerText.text(`You are viewing data between ${state.demoStart} and ${state.demoEnd}`);
            }
            $('#demo-date-from').val(state.demoStart);
            $('#demo-date-to').val(state.demoEnd);
        }

        function setQuick(days) {
            const endDate = new Date(state.end);
            const startDate = new Date(endDate);
            startDate.setDate(endDate.getDate() - (days - 1));
            state.start = startDate.toISOString().slice(0, 10);
            state.activeQuick = days;
            $quickBtns.removeClass('active');
            $quickBtns.filter(`[data-quick="${days}"]`).addClass('active');
            updateRangeUI();
        }

        function getDateArray(start, end) {
            const dates = [];
            const startDate = new Date(start);
            const endDate = new Date(end);
            let cur = new Date(startDate);
            while (cur <= endDate) {
                dates.push(new Date(cur));
                cur.setDate(cur.getDate() + 1);
            }
            return dates;
        }

        function seriesFromDates(dates, base) {
            return dates.map((d, idx) => Math.max(0, Math.round(base + Math.sin(idx / 2) * 5 + idx)));
        }

        const baseTokens = uiTokens();
        const audienceChart = new ApexCharts(document.querySelector("#audienceTrendChart"), {
            chart: { type: 'line', height: 280, toolbar: { show: false } },
            series: [],
            stroke: { width: 3, curve: 'smooth' },
            colors: [baseTokens.accent, baseTokens.danger],
            dataLabels: { enabled: false },
            legend: { position: 'top', labels: { colors: baseTokens.text } },
            grid: { borderColor: baseTokens.border },
            xaxis: { categories: [], labels: { style: { colors: baseTokens.muted } } },
            yaxis: { labels: { style: { colors: baseTokens.muted } } },
            tooltip: { theme: baseTokens.mode },
            theme: { mode: baseTokens.mode }
        });
        audienceChart.render();

        function refreshAudienceChart() {
            const dates = getDateArray(state.start, state.end);
            const categories = dates.map(d => d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
            const tokens = uiTokens();
            const metricMap = {
                'Clicks': { base: 8, color: tokens.accent },
                'Impressions': { base: 120, color: tokens.success },
                'Conversions': { base: 2, color: tokens.danger }
            };
            const primary = metricMap[state.primaryMetric];
            const secondary = state.secondaryMetric !== 'None' ? metricMap[state.secondaryMetric] : null;
            const series = [
                { name: state.primaryMetric, data: seriesFromDates(dates, primary.base), color: primary.color }
            ];
            if (secondary) {
                const mult = state.secondaryMetric === 'Impressions' ? 10 : 1;
                const data = seriesFromDates(dates, secondary.base).map(v => Math.round(v * mult));
                series.push({ name: state.secondaryMetric, data, color: secondary.color });
            }
            const colors = series.map(s => s.color || tokens.accent);
            audienceChart.updateOptions({
                xaxis: { categories, labels: { style: { colors: tokens.muted } } },
                yaxis: { labels: { style: { colors: tokens.muted } } },
                chart: { type: state.chartType },
                colors,
                grid: { borderColor: tokens.border },
                theme: { mode: tokens.mode },
                tooltip: { theme: tokens.mode },
                legend: { labels: { colors: tokens.text } }
            });
            audienceChart.updateSeries(series.map(s => ({ name: s.name, data: s.data })));
        }

        function setMetricButton($btn, label, color) {
            $btn.find('.color-first').text(label);
            $btn.find('.metric-dot').css('background', color);
        }

        function buildMetricMenu($menu, target, isPrimary = true) {
            const options = ['Clicks', 'Impressions', 'Conversions', 'None'];
            $menu.empty();
            options.forEach(opt => {
                const $item = $('<div class="aud-menu-item"></div>').text(opt);
                if (opt === 'None' && isPrimary) $item.addClass('disabled');
                $item.on('click', (e) => {
                    e.stopPropagation();
                    if ($item.hasClass('disabled')) return;
                    if (isPrimary) {
                        state.primaryMetric = opt;
                        setMetricButton($metricPrimary, opt, metricColor(opt));
                    } else {
                        state.secondaryMetric = opt;
                        setMetricButton($metricSecondary, opt, metricColor(opt));
                    }
                    $menu.removeClass('visible');
                    refreshAudienceChart();
                });
                $menu.append($item);
            });
        }

        function cycleMetric(current, options) {
            const idx = options.indexOf(current);
            return options[(idx + 1) % options.length];
        }

        function buildDemoMetricMenu($menu, isPrimary = true) {
            const options = ['clicks', 'impressions', 'conversions', 'None'];
            $menu.empty();
            options.forEach(opt => {
                const displayText = opt === 'None' ? 'None' : opt.charAt(0).toUpperCase() + opt.slice(1);
                const $item = $('<div class="aud-menu-item"></div>').text(displayText);
                if (opt === 'None' && isPrimary) $item.addClass('disabled');
                $item.on('click', (e) => {
                    e.stopPropagation();
                    if ($item.hasClass('disabled')) return;
                    const tokens = uiTokens();
                    if (isPrimary) {
                        state.demoMetric = opt;
                        const color = opt === 'conversions' ? tokens.danger : tokens.accent;
                        setMetricButton($demoPrimaryBtn, displayText, color);
                    } else {
                        state.demoSecondaryMetric = opt;
                        let color;
                        if (opt === 'None') {
                            color = tokens.border;
                        } else if (opt === 'conversions') {
                            color = tokens.danger;
                        } else {
                            color = tokens.success;
                        }
                        setMetricButton($demoSecondaryBtn, displayText, color);
                    }
                    $menu.removeClass('visible');
                    refreshDemoChart();
                });
                $menu.append($item);
            });
        }

        const demoChart = new ApexCharts(document.querySelector("#demoChart"), {
            chart: { type: 'bar', height: 260, toolbar: { show: false } },
            plotOptions: { bar: { columnWidth: '45%', borderRadius: 4 } },
            dataLabels: { enabled: false },
            xaxis: { categories: [], labels: { style: { colors: baseTokens.muted } } },
            yaxis: { labels: { formatter: val => Math.round(val), style: { colors: baseTokens.muted } } },
            grid: { borderColor: baseTokens.border },
            colors: [baseTokens.accent],
            theme: { mode: baseTokens.mode },
            tooltip: { theme: baseTokens.mode }
        });
        demoChart.render();

        function renderDemoTable(tab, metric) {
            const rows = demoData[tab];
            const $tbody = $('#demoTableBody');
            $tbody.empty();
            if (!Array.isArray(rows)) return;
            rows.forEach(row => {
                $tbody.append(`
                <tr>
                    <td>${row.group}</td>
                    <td>${row.clicks}</td>
                    <td>${row.impressions}</td>
                    <td>${row.ctr}</td>
                    <td>${row.cost}</td>
                    <td>${row.conversions}</td>
                    <td>${row.conv_rate}</td>
                    <td>${row.cpa}</td>
                </tr>
            `);
            });
        }

        function refreshDemoChart() {
            const rows = demoData[state.demoTab];
            if (!Array.isArray(rows) || !rows.length) {
                return;
            }
            const categories = rows.map(r => r.group);
            const primaryData = rows.map(r => r[state.demoMetric]);
            const secondaryData = state.demoSecondaryMetric !== 'None' ? rows.map(r => r[state.demoSecondaryMetric]) : null;
            const tokens = uiTokens();
            const primaryColor = state.demoMetric === 'conversions' ? tokens.danger : tokens.accent;
            const secondaryColor = state.demoSecondaryMetric === 'conversions' ? tokens.danger : tokens.success;
            const series = [
                { name: state.demoMetric.charAt(0).toUpperCase() + state.demoMetric.slice(1), data: primaryData }
            ];
            const colors = [primaryColor];
            if (secondaryData) {
                series.push({ name: state.demoSecondaryMetric.charAt(0).toUpperCase() + state.demoSecondaryMetric.slice(1), data: secondaryData });
                colors.push(secondaryColor);
            }
            demoChart.updateOptions({
                xaxis: { categories, labels: { style: { colors: tokens.muted } } },
                yaxis: { labels: { formatter: val => Math.round(val), style: { colors: tokens.muted } } },
                grid: { borderColor: tokens.border },
                colors,
                theme: { mode: tokens.mode },
                tooltip: { theme: tokens.mode },
                chart: { type: state.chartType }
            });
            demoChart.updateSeries(series);
            renderDemoTable(state.demoTab, state.demoMetric);
        }

        $quickBtns.on('click', function () {
            const days = parseInt($(this).data('quick'), 10);
            setQuick(days);
        });

        buildMetricMenu($primaryMenu, $metricPrimary, true);
        buildMetricMenu($secondaryMenu, $metricSecondary, false);

        $metricPrimary.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $primaryMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $primaryMenu.toggleClass('visible', !isOpen);
        });
        // Ensure table toggle works even if bound late
        if ($tableToggle.length) {
            $tableToggle.on('click', function () {
                const isHidden = $('#aud-table-placeholder').hasClass('d-none');
                $('#aud-table-placeholder').toggleClass('d-none');
                $tableIcon.text(isHidden ? 'expand_less' : 'expand_more');
                $tableText.text(isHidden ? 'Hide table' : 'Show table');
            });
        }

        $metricSecondary.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $secondaryMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $secondaryMenu.toggleClass('visible', !isOpen);
        });

        $chartTypeToggle.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $chartTypeMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $chartTypeMenu.toggleClass('visible', !isOpen);
        });

        $chartTypeMenu.find('.aud-menu-item').not('.disabled').on('click', function (e) {
            e.stopPropagation();
            const type = $(this).data('type');
            if (!type) return;
            state.chartType = type;
            $chartTypeLabel.text($(this).text());
            $chartTypeMenu.removeClass('visible');
            refreshAudienceChart();
        });

        $expandToggle.on('click', function (e) {
            e.stopPropagation();
            state.expanded = !state.expanded;
            $expandIcon.html(state.expanded ? collapseIconSvg : expandIconSvg);
            $expandLabel.text(state.expanded ? 'Collapse' : 'Expand');
            $('.aud-card').first().toggleClass('expanded', state.expanded);
            $('#audienceTrendChart').css('height', state.expanded ? '420px' : '280px');
            refreshAudienceChart();
        });

        $adjustToggle.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $adjustMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $adjustMenu.toggleClass('visible', !isOpen);
        });

        $adjustMenu.find('.aud-menu-item').not('.disabled').on('click', function (e) {
            e.stopPropagation();
            state.chartInterval = $(this).data('interval');
            $adjustMenu.find('.aud-menu-item').removeClass('active');
            $(this).addClass('active');
            $adjustLabel.text($(this).text());
            $adjustMenu.removeClass('visible');
        });

        $(document).on('click', () => {
            $('.aud-menu').removeClass('visible');
        });

        $tableToggle.on('click', function () {
            const isHidden = $('#aud-table-placeholder').hasClass('d-none');
            $('#aud-table-placeholder').toggleClass('d-none');
            $tableIcon.text(isHidden ? 'expand_less' : 'expand_more');
            $tableText.text(isHidden ? 'Hide table' : 'Show table');
        });

        $('#aud-campaign-select').on('change', function () {
            refreshAudienceChart();
        });

        $('#aud-change-range, #aud-date-trigger').on('click', function (e) {
            e.preventDefault();
            const trigger = $('#aud-date-trigger');
            const offset = trigger.offset();
            $popover.toggleClass('d-none');
            if (!$popover.hasClass('d-none')) {
                $popover.css({ top: offset.top + trigger.outerHeight() + 6, left: offset.left });
            }
        });

        $('#aud-date-apply').on('click', function () {
            const from = $('#aud-date-from').val();
            const to = $('#aud-date-to').val();
            if (from && to && new Date(from) <= new Date(to)) {
                state.start = from;
                state.end = to;
                state.activeQuick = null;
                $quickBtns.removeClass('active');
                updateRangeUI();
            }
            $popover.addClass('d-none');
        });

        $('#aud-date-cancel').on('click', function () {
            $popover.addClass('d-none');
        });

        // Dismiss functionality for first card banner
        $('#aud-dismiss').on('click', function (e) {
            e.preventDefault();
            state.audBannerDismissed = true;
            $audBanner.addClass('d-none');
        });

        // Demo date range change handler
        $('#demo-change-range').on('click', function (e) {
            e.preventDefault();
            const trigger = $(this);
            const offset = trigger.offset();
            $demoPopover.toggleClass('d-none');
            if (!$demoPopover.hasClass('d-none')) {
                $demoPopover.css({ top: offset.top + trigger.outerHeight() + 6, left: offset.left });
            }
        });

        $('#demo-date-apply').on('click', function () {
            const from = $('#demo-date-from').val();
            const to = $('#demo-date-to').val();
            if (from && to && new Date(from) <= new Date(to)) {
                state.demoStart = from;
                state.demoEnd = to;
                updateDemoRangeUI();
            }
            $demoPopover.addClass('d-none');
        });

        $('#demo-date-cancel').on('click', function () {
            $demoPopover.addClass('d-none');
        });

        // Dismiss functionality for demo card banner
        $('#demo-dismiss').on('click', function (e) {
            e.preventDefault();
            state.demoBannerDismissed = true;
            $demoBanner.addClass('d-none');
        });

        $('#location-date-range').on('admedia:range-change', function (event, payload) {
            if (!payload || !payload.start || !payload.end) return;
            state.start = payload.start;
            state.end = payload.end;
            state.activeQuick = null;
            $quickBtns.removeClass('active');
            updateRangeUI();
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#aud-date-trigger, #aud-date-popover, #aud-change-range').length) {
                $popover.addClass('d-none');
            }
            if (!$(e.target).closest('#demo-change-range, #demo-date-popover').length) {
                $demoPopover.addClass('d-none');
            }
        });

        $('.demo-tab').on('click', function () {
            $('.demo-tab').removeClass('active');
            $(this).addClass('active');
            state.demoTab = $(this).data('tab');
            refreshDemoChart();
        });

        buildDemoMetricMenu($demoPrimaryMenu, true);
        buildDemoMetricMenu($demoSecondaryMenu, false);

        $demoPrimaryBtn.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $demoPrimaryMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $demoPrimaryMenu.toggleClass('visible', !isOpen);
        });

        $demoSecondaryBtn.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $demoSecondaryMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $demoSecondaryMenu.toggleClass('visible', !isOpen);
        });

        $demoChartTypeToggle.on('click', function (e) {
            e.stopPropagation();
            const isOpen = $demoChartTypeMenu.hasClass('visible');
            $('.aud-menu').removeClass('visible');
            $demoChartTypeMenu.toggleClass('visible', !isOpen);
        });

        $demoChartTypeMenu.find('.aud-menu-item').not('.disabled').on('click', function (e) {
            e.stopPropagation();
            const type = $(this).data('type');
            if (!type) return;
            state.chartType = type;
            $demoChartTypeLabel.text($(this).find('span').text());
            $demoChartTypeMenu.removeClass('visible');
            refreshDemoChart();
        });

        $demoTableToggle.on('click', function () {
            const hidden = $('#demo-table-wrap').hasClass('d-none');
            $('#demo-table-wrap').toggleClass('d-none');
            $demoTableIcon.text(hidden ? 'expand_less' : 'expand_more');
            $demoTableText.text(hidden ? 'Hide table' : 'Show table');
            
            // Initialize demo table DataTable when shown
            if (!hidden) {
                setTimeout(initDemoTable, 100);
            }
        });

        const themeObserver = new MutationObserver(() => {
            setMetricButton($metricPrimary, state.primaryMetric, metricColor(state.primaryMetric));
            setMetricButton($metricSecondary, state.secondaryMetric, metricColor(state.secondaryMetric));
            const tokens = uiTokens();
            const demoPrimaryColor = state.demoMetric === 'conversions' ? tokens.danger : tokens.accent;
            const demoPrimaryLabel = state.demoMetric.charAt(0).toUpperCase() + state.demoMetric.slice(1);
            setMetricButton($demoPrimaryBtn, demoPrimaryLabel, demoPrimaryColor);
            let demoSecondaryColor;
            if (state.demoSecondaryMetric === 'None') {
                demoSecondaryColor = tokens.border;
            } else if (state.demoSecondaryMetric === 'conversions') {
                demoSecondaryColor = tokens.danger;
            } else {
                demoSecondaryColor = tokens.success;
            }
            const demoSecondaryLabel = state.demoSecondaryMetric === 'None' ? 'None' : state.demoSecondaryMetric.charAt(0).toUpperCase() + state.demoSecondaryMetric.slice(1);
            setMetricButton($demoSecondaryBtn, demoSecondaryLabel, demoSecondaryColor);
            refreshAudienceChart();
            refreshDemoChart();
        });
        themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });

        // Download demographics CSV
        $('.download-btn').on('click', function () {
            const rows = demoData[state.demoTab];
            const headers = ['Group', 'Clicks', 'Impr.', 'CTR', 'Cost', 'Conv.', 'Conv. rate', 'CPA'];
            const csv = [headers.join(',')].concat(rows.map(r => [r.group, r.clicks, r.impressions, r.ctr, r.cost, r.conversions, r.conv_rate, r.cpa].join(','))).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `demographics-${state.demoTab}.csv`;
            link.click();
            URL.revokeObjectURL(url);
        });

        // ========== TABLE FILTER FUNCTIONALITY ==========

        // View dropdown handler for first table
        $('#audViewMenu .aud-view-option').on('click', function(e) {
            e.preventDefault();
            const value = $(this).data('value');
            $('#audViewDropdown').text($(this).text().trim());
            
            if (audTable) {
                // Filter by status/view type
                if (value === 'all') {
                    audTable.search('').draw();
                } else {
                    // Adjust column index based on your table structure
                    // This is a placeholder - adjust according to your actual table structure
                    audTable.column(2).search(value).draw();
                }
            }
        });

        // Column visibility toggles for first table
        $('#audColumnsMenu .aud-column-toggle').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const checkbox = $(this).find('input[type="checkbox"]');
            checkbox.prop('checked', !checkbox.is(':checked'));
            const columnIndex = parseInt(checkbox.data('column-index'));
            const isChecked = checkbox.is(':checked');
            
            if (audTable) {
                const column = audTable.column(columnIndex);
                column.visible(isChecked);
            }
        });

        $('#audColumnsMenu .aud-column-toggle input[type="checkbox"]').on('change', function(e) {
            e.stopPropagation();
        });

        // Segment handlers for first table
        $('#audSegmentMenu .aud-segment-option').on('click', function(e) {
            e.preventDefault();
            const segment = $(this).data('segment');
            console.log('Segment selected:', segment);
            // Implement segment functionality here
            // This would typically add a new dimension to the table view
        });

        // Column visibility toggles for demo table
        $('#demoColumnsMenu .demo-column-toggle').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const checkbox = $(this).find('input[type="checkbox"]');
            checkbox.prop('checked', !checkbox.is(':checked'));
            const columnIndex = parseInt(checkbox.data('column-index'));
            const isChecked = checkbox.is(':checked');
            
            if (demoTable) {
                const column = demoTable.column(columnIndex);
                column.visible(isChecked);
            }
        });

        $('#demoColumnsMenu .demo-column-toggle input[type="checkbox"]').on('change', function(e) {
            e.stopPropagation();
        });

        // Segment handlers for demo table
        $('#demoSegmentMenu .demo-segment-option').on('click', function(e) {
            e.preventDefault();
            const segment = $(this).data('segment');
            
            // Switch the active tab and refresh the demo chart/table
            $('.demo-tab').removeClass('active');
            $(`.demo-tab[data-tab="${segment}"]`).addClass('active');
            state.demoTab = segment;
            refreshDemoChart();
            
            // If demo table is visible, reinitialize it with new data
            if (! $('#demo-table-wrap').hasClass('d-none')) {
                if (demoTable) {
                    demoTable.destroy();
                    demoTable = null;
                }
                // Re-render table with new data after chart refresh
                setTimeout(initDemoTable, 150);
            }
        });

        // Export handlers
        $('#audExportData, #audDownloadReport').on('click', function(e) {
            e.preventDefault();
            if (audTable) {
                const data = audTable.data().toArray();
                // Implement export functionality
                console.log('Exporting data:', data);
            }
        });

        $('#demoExportData, #demoDownloadReport').on('click', function(e) {
            e.preventDefault();
            const rows = demoData[state.demoTab];
            const headers = ['Group', 'Clicks', 'Impr.', 'CTR', 'Cost', 'Conv.', 'Conv. rate', 'CPA'];
            const csv = [headers.join(',')].concat(
                rows.map(r => [r.group, r.clicks, r.impressions, r.ctr, r.cost, r.conversions, r.conv_rate, r.cpa].join(','))
            ).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `demographics-${state.demoTab}-${Date.now()}.csv`;
            link.click();
            URL.revokeObjectURL(url);
        });

        // Prevent dropdown from closing when clicking inside
        $('#audColumnsMenu, #demoColumnsMenu').on('click', function(e) {
            e.stopPropagation();
        });

        // Select all checkbox functionality for first table
        $('#selectAllLocations').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.location-row-checkbox').prop('checked', isChecked);
            $('.location-row-checkbox').each(function() {
                $(this).closest('tr').toggleClass('row-selected', isChecked);
            });
        });

        // Individual row checkbox functionality for first table
        $(document).on('change', '.location-row-checkbox', function() {
            const isChecked = $(this).is(':checked');
            $(this).closest('tr').toggleClass('row-selected', isChecked);
            
            // Update select all checkbox state
            const totalCheckboxes = $('.location-row-checkbox').length;
            const checkedCount = $('.location-row-checkbox:checked').length;
            $('#selectAllLocations').prop('checked', checkedCount === totalCheckboxes);
            $('#selectAllLocations').prop('indeterminate', checkedCount > 0 && checkedCount < totalCheckboxes);
        });

        // Initialize demo table DataTable when table is first shown
        const initDemoTable = function() {
            if (!demoTable && $('#demoTableBody').closest('table').length && !$('#demo-table-wrap').hasClass('d-none')) {
                demoTable = $('#demoTableBody').closest('table').DataTable({
                    searching: true,
                    paging: false,
                    info: false,
                    ordering: true,
                    lengthChange: false,
                    order: [],
                    columnDefs: [
                        { className: 'text-end', targets: [1, 2, 3, 4, 5, 6, 7] }
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search groups..."
                    },
                    dom: 'rt'
                });
            }
        };

        // ========== END TABLE FILTER FUNCTIONALITY ==========
        
        // ========== ADD FILTER FUNCTIONALITY FOR BOTH TABLES ==========
        
        // First table (audience performance table) filter functionality
        let audActiveFilters = [];
        let demoActiveFilters = [];
        
        function initAudFilterFunctionality() {
            const audFilterToggle = document.getElementById('audFilterToggle');
            const audAddFilterBtn = document.getElementById('audAddFilterBtn');
            const audAddFilterMenu = document.getElementById('audAddFilterMenu');
            const audAddFilterSearchInput = document.getElementById('audAddFilterSearchInput');
            const audAllFilterList = document.getElementById('audAllFilterList');
            const audRecentFiltersList = document.getElementById('audRecentFiltersList');
            const audActiveFiltersContainer = document.getElementById('audActiveFiltersContainer');
            const audFilterBadge = audFilterToggle ? audFilterToggle.querySelector('.filter-badge') : null;
            
            function updateAudFilterBadge() {
                if (audFilterBadge) {
                    const totalFilters = audActiveFilters.length;
                    audFilterBadge.textContent = totalFilters;
                    if (totalFilters > 0) {
                        audFilterBadge.style.display = 'flex';
                    } else {
                        audFilterBadge.style.display = 'none';
                    }
                }
            }
            
            function createAudFilterPill(filterName, filterText) {
                const pill = document.createElement('button');
                pill.className = 'status-pill active-filter-pill';
                pill.setAttribute('data-filter-name', filterName);
                pill.innerHTML = `${filterText} <span class="filter-pill-close">×</span>`;
                
                pill.addEventListener('click', function(e) {
                    if (e.target.classList.contains('filter-pill-close') || e.target.closest('.filter-pill-close')) {
                        e.stopPropagation();
                        const filterNameToRemove = pill.getAttribute('data-filter-name');
                        audActiveFilters = audActiveFilters.filter(f => f.name !== filterNameToRemove);
                        pill.remove();
                        updateAudFilterBadge();
                    }
                });
                
                return pill;
            }
            
            // Filter toggle opens add filter menu
            if (audFilterToggle && audAddFilterMenu) {
                audFilterToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = audAddFilterMenu.style.display === 'block';
                    audAddFilterMenu.style.display = isOpen ? 'none' : 'block';
                    audAddFilterMenu.classList.toggle('visible', !isOpen);
                    
                    if (!isOpen) {
                        if (audAddFilterSearchInput) {
                            audAddFilterSearchInput.value = '';
                            if (audAllFilterList) {
                                audAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                                    item.style.display = '';
                                });
                            }
                        }
                        setTimeout(() => {
                            if (audAddFilterSearchInput) {
                                audAddFilterSearchInput.focus();
                            }
                        }, 100);
                    }
                });
            }
            
            // Add filter button
            if (audAddFilterBtn && audAddFilterMenu) {
                audAddFilterBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = audAddFilterMenu.style.display === 'block';
                    audAddFilterMenu.style.display = isOpen ? 'none' : 'block';
                    audAddFilterMenu.classList.toggle('visible', !isOpen);
                    
                    if (!isOpen) {
                        if (audAddFilterSearchInput) {
                            audAddFilterSearchInput.value = '';
                            if (audAllFilterList) {
                                audAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                                    item.style.display = '';
                                });
                            }
                        }
                        setTimeout(() => {
                            if (audAddFilterSearchInput) {
                                audAddFilterSearchInput.focus();
                            }
                        }, 100);
                    }
                });
            }
            
            // Search functionality
            if (audAddFilterSearchInput && audAllFilterList) {
                audAddFilterSearchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    const filterItems = audAllFilterList.querySelectorAll('.filter-item');
                    
                    filterItems.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
            
            // Handle filter item selection
            if (audAllFilterList) {
                audAllFilterList.addEventListener('click', function(e) {
                    const filterItem = e.target.closest('.filter-item');
                    if (filterItem) {
                        const filterName = filterItem.dataset.filter;
                        const filterText = filterItem.textContent.trim();
                        
                        const exists = audActiveFilters.some(f => f.name === filterName);
                        if (!exists) {
                            audActiveFilters.push({ name: filterName, text: filterText });
                            
                            if (audActiveFiltersContainer) {
                                const pill = createAudFilterPill(filterName, filterText);
                                audActiveFiltersContainer.appendChild(pill);
                            }
                            
                            updateAudFilterBadge();
                        }
                        
                        // Add to recent filters
                        if (audRecentFiltersList) {
                            const recentItems = audRecentFiltersList.querySelectorAll('.filter-recent');
                            let alreadyExists = false;
                            recentItems.forEach(item => {
                                if (item.textContent.trim() === filterText) {
                                    alreadyExists = true;
                                }
                            });
                            
                            if (!alreadyExists) {
                                const newRecent = document.createElement('li');
                                newRecent.className = 'filter-recent px-3 py-2';
                                newRecent.style.cssText = 'cursor:pointer;background:#f6f7fa;';
                                newRecent.textContent = filterText;
                                audRecentFiltersList.insertBefore(newRecent, audRecentFiltersList.firstChild);
                                
                                while (audRecentFiltersList.children.length > 5) {
                                    audRecentFiltersList.removeChild(audRecentFiltersList.lastChild);
                                }
                            }
                        }
                        
                    if (audAddFilterMenu) {
                        audAddFilterMenu.style.display = 'none';
                        audAddFilterMenu.classList.remove('visible');
                    }
                        
                        console.log('Aud filter selected:', filterName, filterText);
                    }
                });
            }
            
            // Handle recent filter click
            if (audRecentFiltersList) {
                audRecentFiltersList.addEventListener('click', function(e) {
                    const recentItem = e.target.closest('.filter-recent');
                    if (recentItem) {
                        const filterText = recentItem.textContent.trim();
                        
                        const filterItem = Array.from(audAllFilterList.querySelectorAll('.filter-item')).find(item => 
                            item.textContent.trim() === filterText
                        );
                        
                        if (filterItem) {
                            const filterName = filterItem.dataset.filter;
                            const exists = audActiveFilters.some(f => f.name === filterName);
                            if (!exists) {
                                audActiveFilters.push({ name: filterName, text: filterText });
                                
                                if (audActiveFiltersContainer) {
                                    const pill = createAudFilterPill(filterName, filterText);
                                    audActiveFiltersContainer.appendChild(pill);
                                }
                                
                                updateAudFilterBadge();
                            }
                        }
                        
                    if (audAddFilterMenu) {
                        audAddFilterMenu.style.display = 'none';
                        audAddFilterMenu.classList.remove('visible');
                    }
                    }
                });
            }
            
            if (audAddFilterMenu) {
                audAddFilterMenu.addEventListener('click', e => e.stopPropagation());
            }
            
            // Initialize badge
            updateAudFilterBadge();
        }
        
        function initDemoFilterFunctionality() {
            const demoFilterToggle = document.getElementById('demoFilterToggle');
            const demoAddFilterBtn = document.getElementById('demoAddFilterBtn');
            const demoAddFilterMenu = document.getElementById('demoAddFilterMenu');
            const demoAddFilterSearchInput = document.getElementById('demoAddFilterSearchInput');
            const demoAllFilterList = document.getElementById('demoAllFilterList');
            const demoRecentFiltersList = document.getElementById('demoRecentFiltersList');
            const demoActiveFiltersContainer = document.getElementById('demoActiveFiltersContainer');
            const demoFilterBadge = demoFilterToggle ? demoFilterToggle.querySelector('.filter-badge') : null;
            
            function updateDemoFilterBadge() {
                if (demoFilterBadge) {
                    const totalFilters = demoActiveFilters.length;
                    demoFilterBadge.textContent = totalFilters;
                    if (totalFilters > 0) {
                        demoFilterBadge.style.display = 'flex';
                    } else {
                        demoFilterBadge.style.display = 'none';
                    }
                }
            }
            
            function createDemoFilterPill(filterName, filterText) {
                const pill = document.createElement('button');
                pill.className = 'status-pill active-filter-pill';
                pill.setAttribute('data-filter-name', filterName);
                pill.innerHTML = `${filterText} <span class="filter-pill-close">×</span>`;
                
                pill.addEventListener('click', function(e) {
                    if (e.target.classList.contains('filter-pill-close') || e.target.closest('.filter-pill-close')) {
                        e.stopPropagation();
                        const filterNameToRemove = pill.getAttribute('data-filter-name');
                        demoActiveFilters = demoActiveFilters.filter(f => f.name !== filterNameToRemove);
                        pill.remove();
                        updateDemoFilterBadge();
                    }
                });
                
                return pill;
            }
            
            // Demo filter toggle opens add filter menu
            if (demoFilterToggle && demoAddFilterMenu) {
                demoFilterToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = demoAddFilterMenu.style.display === 'block';
                    demoAddFilterMenu.style.display = isOpen ? 'none' : 'block';
                    demoAddFilterMenu.classList.toggle('visible', !isOpen);
                    
                    if (!isOpen) {
                        if (demoAddFilterSearchInput) {
                            demoAddFilterSearchInput.value = '';
                            if (demoAllFilterList) {
                                demoAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                                    item.style.display = '';
                                });
                            }
                        }
                        setTimeout(() => {
                            if (demoAddFilterSearchInput) {
                                demoAddFilterSearchInput.focus();
                            }
                        }, 100);
                    }
                });
            }
            
            // Demo add filter button
            if (demoAddFilterBtn && demoAddFilterMenu) {
                demoAddFilterBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = demoAddFilterMenu.style.display === 'block';
                    demoAddFilterMenu.style.display = isOpen ? 'none' : 'block';
                    demoAddFilterMenu.classList.toggle('visible', !isOpen);
                    
                    if (!isOpen) {
                        if (demoAddFilterSearchInput) {
                            demoAddFilterSearchInput.value = '';
                            if (demoAllFilterList) {
                                demoAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                                    item.style.display = '';
                                });
                            }
                        }
                        setTimeout(() => {
                            if (demoAddFilterSearchInput) {
                                demoAddFilterSearchInput.focus();
                            }
                        }, 100);
                    }
                });
            }
            
            // Demo search functionality
            if (demoAddFilterSearchInput && demoAllFilterList) {
                demoAddFilterSearchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    const filterItems = demoAllFilterList.querySelectorAll('.filter-item');
                    
                    filterItems.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
            
            // Handle demo filter item selection
            if (demoAllFilterList) {
                demoAllFilterList.addEventListener('click', function(e) {
                    const filterItem = e.target.closest('.filter-item');
                    if (filterItem) {
                        const filterName = filterItem.dataset.filter;
                        const filterText = filterItem.textContent.trim();
                        
                        const exists = demoActiveFilters.some(f => f.name === filterName);
                        if (!exists) {
                            demoActiveFilters.push({ name: filterName, text: filterText });
                            
                            if (demoActiveFiltersContainer) {
                                const pill = createDemoFilterPill(filterName, filterText);
                                demoActiveFiltersContainer.appendChild(pill);
                            }
                            
                            updateDemoFilterBadge();
                        }
                        
                        // Add to recent filters
                        if (demoRecentFiltersList) {
                            const recentItems = demoRecentFiltersList.querySelectorAll('.filter-recent');
                            let alreadyExists = false;
                            recentItems.forEach(item => {
                                if (item.textContent.trim() === filterText) {
                                    alreadyExists = true;
                                }
                            });
                            
                            if (!alreadyExists) {
                                const newRecent = document.createElement('li');
                                newRecent.className = 'filter-recent px-3 py-2';
                                newRecent.style.cssText = 'cursor:pointer;background:#f6f7fa;';
                                newRecent.textContent = filterText;
                                demoRecentFiltersList.insertBefore(newRecent, demoRecentFiltersList.firstChild);
                                
                                while (demoRecentFiltersList.children.length > 5) {
                                    demoRecentFiltersList.removeChild(demoRecentFiltersList.lastChild);
                                }
                            }
                        }
                        
                        if (demoAddFilterMenu) {
                            demoAddFilterMenu.style.display = 'none';
                            demoAddFilterMenu.classList.remove('visible');
                        }
                        
                        console.log('Demo filter selected:', filterName, filterText);
                    }
                });
            }
            
            // Handle demo recent filter click
            if (demoRecentFiltersList) {
                demoRecentFiltersList.addEventListener('click', function(e) {
                    const recentItem = e.target.closest('.filter-recent');
                    if (recentItem) {
                        const filterText = recentItem.textContent.trim();
                        
                        const filterItem = Array.from(demoAllFilterList.querySelectorAll('.filter-item')).find(item => 
                            item.textContent.trim() === filterText
                        );
                        
                        if (filterItem) {
                            const filterName = filterItem.dataset.filter;
                            const exists = demoActiveFilters.some(f => f.name === filterName);
                            if (!exists) {
                                demoActiveFilters.push({ name: filterName, text: filterText });
                                
                                if (demoActiveFiltersContainer) {
                                    const pill = createDemoFilterPill(filterName, filterText);
                                    demoActiveFiltersContainer.appendChild(pill);
                                }
                                
                                updateDemoFilterBadge();
                            }
                        }
                        
                        if (demoAddFilterMenu) {
                            demoAddFilterMenu.style.display = 'none';
                            demoAddFilterMenu.classList.remove('visible');
                        }
                    }
                });
            }
            
            if (demoAddFilterMenu) {
                demoAddFilterMenu.addEventListener('click', e => e.stopPropagation());
            }
            
            // Initialize badge
            updateDemoFilterBadge();
        }
        
        // Initialize filter functionality
        initAudFilterFunctionality();
        initDemoFilterFunctionality();
        
        // Close menus when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.kw-filter-menu') && !e.target.closest('.filter-btn') && !e.target.closest('.add-filter-btn')) {
                const audAddFilterMenu = document.getElementById('audAddFilterMenu');
                const demoAddFilterMenu = document.getElementById('demoAddFilterMenu');
                if (audAddFilterMenu) {
                    audAddFilterMenu.style.display = 'none';
                    audAddFilterMenu.classList.remove('visible');
                }
                if (demoAddFilterMenu) {
                    demoAddFilterMenu.style.display = 'none';
                    demoAddFilterMenu.classList.remove('visible');
                }
            }
        });
        
        // ========== END ADD FILTER FUNCTIONALITY ==========

        // Initialize
        setMetricButton($metricPrimary, state.primaryMetric, metricColor(state.primaryMetric));
        setMetricButton($metricSecondary, state.secondaryMetric, metricColor(state.secondaryMetric));
        updateRangeUI();
        
        // Initialize demo buttons
        const tokens = uiTokens();
        const demoPrimaryColor = state.demoMetric === 'conversions' ? tokens.danger : tokens.accent;
        const demoPrimaryLabel = state.demoMetric.charAt(0).toUpperCase() + state.demoMetric.slice(1);
        setMetricButton($demoPrimaryBtn, demoPrimaryLabel, demoPrimaryColor);
        
        let demoSecondaryColor;
        if (state.demoSecondaryMetric === 'None') {
            demoSecondaryColor = tokens.border;
        } else if (state.demoSecondaryMetric === 'conversions') {
            demoSecondaryColor = tokens.danger;
        } else {
            demoSecondaryColor = tokens.success;
        }
        const demoSecondaryLabel = state.demoSecondaryMetric === 'None' ? 'None' : state.demoSecondaryMetric.charAt(0).toUpperCase() + state.demoSecondaryMetric.slice(1);
        setMetricButton($demoSecondaryBtn, demoSecondaryLabel, demoSecondaryColor);
        
        // Initialize demo date range UI
        updateDemoRangeUI();
        
        // Hide banners if they were dismissed
        if (state.audBannerDismissed) {
            $audBanner.addClass('d-none');
        }
        if (state.demoBannerDismissed) {
            $demoBanner.addClass('d-none');
        }
        
        refreshDemoChart();
        // Ensure demo table starts hidden with correct label
        $demoTableIcon.text('expand_more');
        $demoTableText.text('Show table');
    });
    // Initialize DataTables with proper filtering
    let audTable = null;
    let demoTable = null;

    $(document).ready(function () {
        // Initialize first table (audience performance table)
        if ($('#myTable').length) {
            audTable = $('#myTable').DataTable({
                searching: true,
                paging: false,
                info: false,
                ordering: true,
                lengthChange: false,
                order: [],
                columnDefs: [
                    { orderable: false, targets: [0] }, // Checkbox column
                    { className: 'text-center', targets: [0, 3] },
                    { className: 'text-end', targets: [4, 5, 6, 7, 8, 9, 10] }
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Search locations..."
                },
                dom: 'rt'
            });
        }
    });
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('audTableToggle');
        const icon = document.getElementById('audTableIcon');
        const text = document.getElementById('audTableText');
        const tableWrap = document.getElementById('aud-table-placeholder');
        if (toggle && tableWrap) {
            toggle.addEventListener('click', () => {
                const hidden = tableWrap.classList.contains('d-none');
                tableWrap.classList.toggle('d-none');
                if (icon) icon.textContent = hidden ? 'expand_less' : 'expand_more';
                if (text) text.textContent = hidden ? 'Hide table' : 'Show table';
            });
        }
    });
</script>
