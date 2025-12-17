<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<?php
$tabs = ['Locations', 'Location exclusions', 'Locations of interest'];
$locationSummary = [
    'impressions' => 174741,
    'interactions' => 0,
    'interaction_rate' => '0.00%',
    'avg_cost' => '₹0.00',
    'cost' => '₹0.00',
    'conv_rate' => '0.00%',
    'conversions' => '0.00',
    'cost_per_conv' => '₹0.00',
];

$locationRows = [
    [
        'location' => 'India',
        'campaign' => 'Video views - 2025-11-11',
        'bid_adj' => null,
        'trueview_cpv' => null,
        'impressions' => 0,
        'interactions' => 0,
        'interaction_rate' => null,
        'avg_cost' => null,
        'cost' => '₹0.00',
        'conv_rate' => '0.00%',
        'conversions' => '0.00',
        'cost_per_conv' => '₹0.00',
    ],
    [
        'location' => 'India',
        'campaign' => 'Campaign #1',
        'bid_adj' => null,
        'trueview_cpv' => null,
        'impressions' => 0,
        'interactions' => 0,
        'interaction_rate' => null,
        'avg_cost' => null,
        'cost' => '₹0.00',
        'conv_rate' => '0.00%',
        'conversions' => '0.00',
        'cost_per_conv' => '₹0.00',
    ],
];
?>

<style>
/* ---- CORE NEEDED CSS ONLY: removed unwanted, redundant, and demo/unused styles ---- */

.locations-page { background: var(--bg-gray); }

.kw-tabs {
    display: flex;
    gap: 10px;
    border-bottom: 1px solid var(--bg-gray2);
    padding: 0 20px;
}
.kw-tab {
    border: none;
    background: transparent;
    padding: 10px 6px;
    font-weight: 500;
    color: var(--color-dark);
    border-bottom: 3px solid transparent;
    cursor: pointer;
}
.kw-tab.active {
    color: var(--color-third);
    border-bottom-color: var(--color-third);
}
.locations-page .quick-filters { display: flex; gap: 8px; flex-wrap: wrap; }
.locations-page .pill-btn {
    border: 1px solid var(--bg-gray2);
    background: var(--color-white);
    color: var(--color-first);
    border-radius: 20px;
    padding: 6px 12px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.locations-page .pill-btn.active {
    border-color: var(--color-third);
    color: var(--color-third);
    background: var(--color-active);
}
.locations-page .pill-btn:hover { background: var(--color-hover); }

.locations-page .date-range-trigger {
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 8px 12px;
    background: var(--color-white);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    min-height: 40px;
}
.locations-page .date-range-trigger .label { font-weight: 600; }

.locations-page .select {
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 8px 12px;
    background: var(--color-white);
    color: var(--color-first);
    cursor: pointer;
    min-width: 180px;
}
.locations-page .location-toolbar { border: 1px solid var(--bg-gray2); }
.locations-page .action-btn,
.locations-page .export-btn,
.locations-page .bid-btn {
    color: var(--color-first);
    border: none;
    background: var(--color-white);
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.locations-page .export-btn { font-weight: 600; }
.locations-page .bid-btn {
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 12px;
}
.locations-page .table-total-row { background: var(--bg-light-gray); font-weight: 600; }
.locations-page .row-selected { background: var(--color-active) !important; }

.locations-page .date-popover {
    position: fixed;
    background: var(--color-white);
    border: 1px solid var(--bg-gray2);
    border-radius: 10px;
    box-shadow: var(--shadow);
    padding: 12px;
    width: 260px;
    z-index: 30;
}
.locations-page .date-popover .actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 10px;
}
.locations-page .date-popover input[type="date"] {
    width: 100%;
    border: 1px solid var(--bg-gray2);
    border-radius: 6px;
    padding: 6px 8px;
    background: var(--color-white);
    color: var(--color-first);
}

/* ---- TABLE BORDERS: Add borders to all sides of th and td, not hide any border ---- */

.locations-page .table-shell { 
    overflow-x: auto;
    background: var(--ga-bg);
    padding: 0;
    border: 1px solid var(--ga-border);
    border-radius: 0;
}

.locations-page .table-sticky {
    min-width: 1400px;
    background: var(--ga-surface);
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid var(--ga-border);
}
.locations-page .table-sticky thead th,
.locations-page .table-sticky tbody td {
    border: 1px solid var(--ga-border) !important;
}
.locations-page .table-sticky thead th {
    background: var(--ga-surface);
    padding: 12px 10px;
    font-size: 14px;
    color: var(--ga-text);
    font-weight: 600;
    text-align: left;
}
.locations-page .table-sticky thead th:last-child,
.locations-page .table-sticky tbody td:last-child {
    border-right: 1px solid var(--ga-border) !important;
}
.locations-page .table-sticky tbody tr:hover {
    background: var(--ga-hover);
}

.locations-page .info-icon {
    display: inline-block;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--ga-text-muted);
    color: #fff;
    font-size: 10px;
    line-height: 14px;
    text-align: center;
    margin-left: 4px;
    vertical-align: middle;
    cursor: help;
}
.locations-page .chevron-icon {
    display: inline-block;
    margin-right: 4px;
    font-size: 14px;
    vertical-align: middle;
}
.locations-page th.sortable { user-select: none; }
.locations-page th.sortable:hover { background: var(--color-hover); }
.locations-page .header-dashed {
    border-bottom: 1px dashed var(--ga-border) !important;
    border-top: 1px solid var(--ga-border) !important;
    border-left: 1px solid var(--ga-border) !important;
    border-right: 1px solid var(--ga-border) !important;
    padding-bottom: 2px;
}

/* Sticky column styles for first and second column ONLY */
.locations-page .table-sticky th.sticky-col-1,
.locations-page .table-sticky td.sticky-col-1 {
    position: sticky;
    left: 0;
    z-index: 3;
    background: var(--ga-surface);
    border-left: 1px solid var(--ga-border) !important;
}

.locations-page .table-sticky th.sticky-col-2,
.locations-page .table-sticky td.sticky-col-2 {
    position: sticky;
    left: 40px;
    z-index: 2;
    background: var(--ga-surface);
    min-width: 160px;
}

/* Remove sticky, z-index for sticky-col-3 and others */
.locations-page .table-sticky th.sticky-col-3,
.locations-page .table-sticky td.sticky-col-3 {
    position: static !important;
    left: auto !important;
    z-index: 1 !important;
    background: var(--ga-surface);
    min-width: 234px;
}

/* Lower z-index for all non-sticky so only 0,1 are highest */
.locations-page .table-sticky th:not(.sticky-col-1):not(.sticky-col-2),
.locations-page .table-sticky td:not(.sticky-col-1):not(.sticky-col-2) {
    z-index: 1;
}

/* Raise z-index for header cells */
.locations-page .table-sticky th.sticky-col-1 { z-index: 4 !important; }
.locations-page .table-sticky th.sticky-col-2 { z-index: 3 !important; }

/* Remove sticky-col base style for sticky-col-3 in case applied */
.locations-page .table-sticky th.sticky-col-3.sticky-col,
.locations-page .table-sticky td.sticky-col-3.sticky-col {
    position: static !important;
    left: auto !important;
    z-index: 1 !important;
}

/* Material Design Pagination Styles (only core for pagination look) */
.mdc-data-table__pagination {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 12px 16px;
    border-top: 1px solid var(--ga-border);
    background: var(--ga-surface);
}
.mdc-data-table__pagination-trailing {
    display: flex;
    align-items: center;
    gap: 16px;
}
.mdc-data-table__pagination-rows-per-page {
    display: flex;
    align-items: center;
    gap: 8px;
}
.mdc-data-table__pagination-rows-per-page-label {
    font-size: 14px;
    color: var(--ga-text);
    white-space: nowrap;
}
.mdc-select-wrapper { position: relative; }
.mdc-data-table__pagination-rows-per-page-select {
    min-width: 80px;
    height: 40px;
    padding: 8px 32px 8px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    font-size: 14px;
    color: var(--ga-text);
    appearance: none;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='%235f6368' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 8px center;
    background-size: 20px;
}

.mdc-data-table__pagination-navigation {
    display: flex;
    align-items: center;
    gap: 8px;
}
.mdc-data-table__pagination-total {
    font-size: 14px;
    color: var(--ga-text);
    margin-right: 8px;
    white-space: nowrap;
}
.mdc-data-table__pagination-button {
    width: 40px;
    height: 40px;
    padding: 8px;
    color: var(--ga-text-muted);
    border: none;
    background: transparent;
    cursor: pointer;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease;
}
.mdc-data-table__pagination-button:hover:not(:disabled) {
    background-color: var(--ga-hover);
}
.mdc-data-table__pagination-button:disabled {
    color: var(--ga-text-muted);
    cursor: not-allowed;
}

/* Fullscreen table styles */
.locations-page.fullscreen-mode {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    width: 100vw; height: 100vh; z-index: 9999;
    background: var(--ga-surface);
    overflow: hidden;
    padding: 0; margin: 0;
}
.locations-page.fullscreen-mode .container-fluid {
    max-width: 100%;
    padding: 20px;
    height: 100vh;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}
.locations-page.fullscreen-mode .location-card {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 0;
}
.locations-page.fullscreen-mode .table-shell {
    flex: 1;
    overflow: auto;
    min-height: 0;
}
.locations-page.fullscreen-mode .table-sticky { width: 100%; }
.locations-page.fullscreen-mode .location-toolbar { flex-shrink: 0; }
body.no-scroll { overflow: hidden; }

/* Filter Menu Styles - matching keywords.php */
.location-toolbar .active-filters-container {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

.kw-filter-menu {
    position: absolute;
    background: var(--color-white);
    border: 1px solid var(--bg-gray2);
    border-radius: 10px;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12);
    padding: 10px 0;
    min-width: 280px;
    top: 48px;
    left: 54px;
    z-index: 10;
    display: none;
}

.location-toolbar .add-filter-btn,
.location-table-actions .add-filter-btn {
    background: transparent !important;
    border: none !important;
    cursor: pointer;
    font-size: 14px;
    color: var(--color-first);
    font-weight: 600;
    transition: color 0.15s ease;
    padding: 0;
    box-shadow: none !important;
}

.location-toolbar .add-filter-btn:hover,
.location-table-actions .add-filter-btn:hover {
    color: var(--color-third);
    background: transparent !important;
}

#locAddFilterMenu .filter-item {
    transition: background-color 0.15s ease;
    color: var(--color-dark);
    font-size: 14px;
}

#locAddFilterMenu .filter-item:hover {
    background-color: var(--bg-gray);
}

#locAddFilterMenu .filter-recent {
    transition: background-color 0.15s ease;
}

#locAddFilterMenu .filter-recent:hover {
    background-color: var(--color-hover) !important;
}

#locAddFilterMenu {
    top: 44px;
    left: 0;
}

.kw-filter-menu.visible {
    display: block;
}

.status-pill {
    border: 1px solid var(--bg-gray2);
    border-radius: 18px;
    padding: 4px 12px;
    background: var(--color-white);
    font-size: 14px;
    cursor: pointer;
}

.active-filter-pill {
    border: 1px solid var(--bg-gray2);
    border-radius: 18px;
    padding: 4px 12px;
    background: var(--color-white);
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}

.active-filter-pill:hover {
    background: var(--bg-gray);
}

/* Columns Modal Styles */
.columns-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.columns-modal-container {
    background: var(--ga-surface);
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 900px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.columns-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--ga-border);
}

.columns-modal-title {
    font-size: 20px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0;
}

.columns-modal-close {
    background: none;
    border: none;
    font-size: 28px;
    color: var(--ga-text-muted);
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background 0.2s;
}

.columns-modal-close:hover {
    background: var(--ga-hover);
}

.columns-modal-body {
    display: flex;
    flex: 1;
    overflow: hidden;
    min-height: 400px;
}

.columns-modal-left {
    width: 50%;
    border-right: 1px solid var(--ga-border);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.columns-search-wrapper {
    position: relative;
    padding: 16px;
    border-bottom: 1px solid var(--ga-border);
}

.columns-search-input {
    width: 100%;
    padding: 8px 32px 8px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    font-size: 14px;
    outline: none;
}

.columns-search-input:focus {
    border-color: var(--ga-blue);
}

.columns-search-icon {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--ga-text-muted);
    font-size: 20px;
    pointer-events: none;
}

.columns-categories {
    flex: 1;
    overflow-y: auto;
    padding: 8px 0;
}

.columns-category {
    border-bottom: 1px solid var(--ga-border);
}

.columns-category-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    cursor: pointer;
    transition: background 0.2s;
}

.columns-category-header:hover {
    background: var(--ga-hover);
}

.columns-category-title {
    font-size: 14px;
    font-weight: 500;
    color: var(--ga-text);
}

.columns-category-chevron {
    color: var(--ga-text-muted);
    font-size: 18px;
    transition: transform 0.2s;
}

.columns-category.expanded .columns-category-chevron {
    transform: rotate(90deg);
}

.columns-category-items {
    padding: 8px 0;
}

.columns-category-item {
    display: flex;
    align-items: center;
    padding: 8px 16px 8px 40px;
    cursor: pointer;
    transition: background 0.2s;
}

.columns-category-item:hover {
    background: var(--ga-hover);
}

.column-select-indicator {
    width: 18px;
    height: 18px;
    border: 2px solid var(--ga-border);
    border-radius: 3px;
    margin-right: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s;
}

.column-select-indicator.selected {
    background: var(--ga-blue);
    border-color: var(--ga-blue);
}

.column-select-indicator.selected::after {
    content: '−';
    color: white;
    font-size: 14px;
    font-weight: bold;
    line-height: 1;
}

.column-name {
    font-size: 14px;
    color: var(--ga-text);
    position: relative;
}

.columns-category-item .column-name::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 1px;
    border-bottom: 1px dashed var(--ga-border);
}

.columns-modal-right {
    width: 50%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.columns-your-columns-title {
    font-size: 16px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0;
    padding: 20px 24px 8px;
}

.columns-drag-instruction {
    font-size: 13px;
    color: var(--ga-text-muted);
    margin: 0 0 12px;
    padding: 0 24px;
}

.columns-your-list {
    flex: 1;
    overflow-y: auto;
    padding: 0 16px 16px;
}

.columns-your-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    margin-bottom: 4px;
    border-radius: 4px;
    transition: background 0.2s;
    cursor: move;
}

.columns-your-item.locked {
    cursor: default;
    background: var(--ga-bg);
}

.columns-your-item.draggable:hover {
    background: var(--ga-hover);
}

.columns-your-item.dragging {
    opacity: 0.5;
}

.columns-lock-icon,
.columns-drag-icon,
.columns-remove-icon {
    font-size: 18px;
    color: var(--ga-text-muted);
    margin-right: 12px;
    flex-shrink: 0;
}

.columns-remove-icon {
    margin-left: auto;
    margin-right: 0;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    transition: background 0.2s;
}

.columns-remove-icon:hover {
    background: var(--ga-hover);
    color: var(--ga-text);
}

.columns-your-item .column-name {
    flex: 1;
}

.columns-your-item .column-name::after {
    display: none;
}

.columns-modal-footer {
    border-top: 1px solid var(--ga-border);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}

.columns-footer-left,
.columns-footer-right {
    display: flex;
    align-items: center;
}

.columns-save-checkbox {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 14px;
    color: var(--ga-text);
}

.columns-save-checkbox input {
    margin-right: 8px;
}

.columns-toggle-switch {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.columns-toggle-switch input {
    display: none;
}

.columns-toggle-slider {
    position: relative;
    width: 40px;
    height: 20px;
    background: var(--ga-border);
    border-radius: 20px;
    margin-right: 12px;
    transition: background 0.3s;
}

.columns-toggle-slider::before {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: var(--ga-surface);
    top: 2px;
    left: 2px;
    transition: transform 0.3s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.columns-toggle-switch input:checked + .columns-toggle-slider {
    background: var(--ga-blue);
}

.columns-toggle-switch input:checked + .columns-toggle-slider::before {
    transform: translateX(20px);
}

.columns-toggle-label {
    font-size: 14px;
    color: var(--ga-text);
}

.columns-footer-buttons {
    display: flex;
    gap: 12px;
    margin-left: auto;
}

.columns-btn {
    padding: 10px 24px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.columns-btn-apply {
    background: var(--ga-blue);
    color: white;
}

.columns-btn-apply:hover {
    background: var(--ga-blue);
    box-shadow: 0 2px 4px rgba(26, 115, 232, 0.3);
}

.columns-btn-cancel {
    background: var(--ga-surface);
    color: var(--ga-blue);
    border: 1px solid var(--ga-border);
}

.columns-btn-cancel:hover {
    background: var(--ga-hover);
}

/* Segment Dropdown Styles */
.segment-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    background: var(--ga-surface);
    border: 1px solid var(--ga-border);
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    min-width: 240px;
    z-index: 1050;
    overflow: hidden;
}

.segment-dropdown-header {
    padding: 12px 16px;
    font-size: 14px;
    font-weight: 600;
    color: var(--ga-text);
    border-bottom: 1px solid var(--ga-border);
    background: var(--ga-surface);
}

.segment-menu-item {
    position: relative;
    padding: 10px 16px;
    font-size: 14px;
    color: var(--ga-text);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: background-color 0.15s ease;
}

.segment-menu-item:hover {
    background: var(--ga-surface-selected);
}

.segment-menu-item.active {
    background: var(--ga-surface-selected);
    color: var(--ga-blue);
}

.segment-menu-item.has-submenu {
    padding-right: 12px;
}

.segment-arrow {
    font-size: 18px;
    color: var(--ga-text-muted);
    margin-left: auto;
    font-weight: normal;
}

.segment-submenu {
    position: absolute;
    left: calc(100% + 4px);
    top: 0;
    background: var(--ga-surface);
    border: 1px solid var(--ga-border);
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    min-width: 160px;
    z-index: 1051;
    display: none;
}

.segment-menu-item.has-submenu:hover .segment-submenu {
    display: block;
}

.segment-submenu-item {
    padding: 10px 16px;
    font-size: 14px;
    color: #202124;
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.segment-submenu-item:first-child {
    color: var(--ga-text-muted);
}

.segment-submenu-item.active {
    font-weight: 600;
}

.segment-submenu-item:hover {
    background: var(--ga-hover);
}

/* Filter Badge Styles */
.filter-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: var(--ga-blue);
    color: #fff;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    border: 2px solid var(--ga-surface);
}

/* Active Filter Tags Styles */
.active-filters-container {
    margin-left: 8px;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--ga-bg);
    border: 1px solid var(--ga-border);
    border-radius: 16px;
    padding: 4px 8px 4px 12px;
    font-size: 13px;
    color: var(--ga-text);
    white-space: nowrap;
}

.filter-tag-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    cursor: pointer;
    color: var(--ga-text-muted);
    font-size: 16px;
    line-height: 1;
    transition: background-color 0.15s ease;
}

.filter-tag-remove:hover {
    background: var(--ga-hover);
    color: var(--ga-text);
}

.filter-actions {
    margin-left: auto;
}

.filter-actions button {
    transition: opacity 0.15s ease;
}

.filter-actions button:hover {
    opacity: 0.7;
}
</style>

<!-- Main Content Section -->
<section class="main-section d-flex w-100 pb-5 locations-page">
    <div class="container-fluid webContent position-relative">
        <?php $pageTitle = 'Locations'; $dateRowClass = 'row'; include("includes/date-range.php"); ?>
        <div class="row mb-4">
            <div class="col-12 mb-2">
                <div class="kw-tabs" id="locTabs">
                    <?php foreach ($tabs as $idx => $tab): ?>
                        <button class="kw-tab <?= $idx === 0 ? 'active' : '' ?>"
                            data-tab="<?= htmlspecialchars($tab); ?>"><?= htmlspecialchars($tab); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="location-toolbar location-table-actions shadow-sm bg-color-white mb-3">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2 px-2 flex-wrap" id="location-toolbar-actions">
                    <div class="d-flex gap-3 align-items-center">
                        <!-- <button class="btn btn-primary filter-btn  d-flex align-items-center justify-content-center">
                            <span class="material-icons text-light">edit</span>
                        </button> -->
                        <button class="btn  d-flex align-items-center justify-content-center position-relative" id="toggleFilters">
                            <span class="material-icons" style="font-size:18px;">filter_alt</span>
                            <span class="filter-badge" id="filterBadge" style="display:none;">0</span>
                        </button>
                        <div class="active-filters-container d-flex align-items-center gap-2 flex-wrap" id="activeFiltersContainer" style="display:none;">
                            <!-- Filter tags will be added here dynamically -->
                        </div>
                        <div class="position-relative">
                            <button class="add-filter-btn" id="locAddFilterBtn">Add filter</button>
                            <div class="kw-filter-menu" id="locAddFilterMenu" style="min-width:340px;">
                                <div class="px-3 pb-2 pt-2">
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" placeholder="Search" aria-label="Search filters" id="locAddFilterSearchInput" style="border-radius:4px 0 0 4px; border:1px solid var(--ga-border);">
                                        <button class="btn btn-outline-secondary" type="button" style="border-radius:0 4px 4px 0; border-left:0; border-color:var(--ga-border);">
                                            <span class="material-icons" style="font-size:18px;">search</span>
                                        </button>
                                    </div>
                                </div>
                                <div style="font-size:13px; color:var(--ga-text-muted); padding:3px 18px 3px 18px;">Recent filters</div>
                                <ul class="list-unstyled m-0" id="locRecentFiltersList">
                                    <li class="filter-recent px-3 py-2" style="cursor:pointer;background:var(--ga-bg);">Clicks not equals 990</li>
                                </ul>
                                <div style="height:1px; background:var(--ga-border); margin:0px 0 0 0;"></div>
                                <div class="px-0 py-2" style="max-height:240px;overflow-y:auto;">
                                    <ul class="list-unstyled mb-0" id="locAllFilterList">
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="clicks">Clicks</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cost">Cost</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="impressions">Impr.</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="ctr">CTR</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="interactions">Interactions</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="interaction_rate">Interaction rate</li>
                                        <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="avg_cpc">Avg. CPC</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Active Filters Display -->
                      
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- Filter Actions -->
                            <div style="position: relative;">
                                <button class="action-btn d-flex align-items-center gap-1 button-with-icon" id="segmentBtn">
                                    <span class="material-symbols-outlined">
                                        segment
                                    </span>
                                    Segment
                                </button>
                                
                                <!-- Segment Dropdown Menu -->
                                <div class="segment-dropdown" id="segmentDropdown" style="display: none;">
                                    <div class="segment-dropdown-header">Segment</div>
                                    <div class="segment-menu-item" data-segment="none">
                                        None
                                    </div>
                                    <div class="segment-menu-item has-submenu" data-segment="time">
                                        Time
                                        <span class="segment-arrow">›</span>
                                        <!-- Time Sub-menu -->
                                        <div class="segment-submenu" id="timeSubmenu">
                                            <div class="segment-submenu-item" data-time="day">Day</div>
                                            <div class="segment-submenu-item" data-time="week">Week</div>
                                            <div class="segment-submenu-item active" data-time="month">Month</div>
                                            <div class="segment-submenu-item" data-time="quarter">Quarter</div>
                                            <div class="segment-submenu-item" data-time="year">Year</div>
                                        </div>
                                    </div>
                                    <div class="segment-menu-item has-submenu" data-segment="conversions">
                                        Conversions
                                        <span class="segment-arrow">›</span>
                                    </div>
                                    <div class="segment-menu-item" data-segment="device">
                                        Device
                                    </div>
                                    <div class="segment-menu-item" data-segment="network">
                                        Network (with search partners)
                                    </div>
                                </div>
                            </div>
                            <button class="action-btn d-flex align-items-center gap-1 button-with-icon" id="columnsBtn">
                                <span class="material-icons" style="font-size:18px;">view_column</span> Columns
                            </button>
                            <button class="export-btn d-flex align-items-center gap-1 button-with-icon" id="exportCsv">
                                <svg xmlns="http://www.w3.org/2000/svg" height="22" width="22" viewBox="0 0 24 24" fill="none" style="vertical-align:middle; margin-top:-3px;">
                                    <path d="M5 20h14v-2H5v2zm7-18v12.17l3.59-3.58L17 13l-5 5-5-5 1.41-1.41L11 14.17V2h2z" fill="#616161"/>
                                </svg> Download
                            </button>
                           
                            <button class="action-btn d-flex align-items-center gap-1 button-with-icon" id="expandTableBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" height="22" width="22" viewBox="0 0 24 24" style="vertical-align:middle;" id="expandIcon" fill="#616161">
                                    <path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/>
                                </svg>
                                <span style="margin-left:4px;" id="expandText">Expand</span>
                            </button>
                            <div class="dropdown" style="position:relative;">
                                <button class="action-btn d-flex align-items-center gap-1 button-with-icon" id="moreMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="material-icons" style="font-size:18px;">more_vert</span> More
                                </button>
                                <ul class="dropdown-menu shadow" aria-labelledby="moreMenuBtn" style="min-width:180px; padding:0; display:none; position:absolute; z-index:1000; margin-top:8px;right:0;">
                                    <li>
                                        <button class="dropdown-item d-flex align-items-center gap-2 py-3" type="button" style="font-size:16px;">
                                            <span class="material-icons" style="font-size:22px;">file_upload</span>
                                            Upload
                                        </button>
                                    </li>
                                </ul>
                            </div>
                           
                        </div>
                </div>

                <div class=" location-card">
                    <div class="selection-bar d-none" id="selectionBar">
                        <div class="selection-left d-flex align-items-center gap-3">
                            <span class="selection-count" id="selectionText">All 0 selected</span>
                            <div class="dropdown">
                                <button class="selection-btn material-icons-light dropdown-toggle" id="selectionEdit" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="material-icons-light">edit</span>
                                </button>
                                <ul class="dropdown-menu shadow" aria-labelledby="selectionEdit" style="min-width:230px; padding:0;">
                                    <li>
                                        <button class="dropdown-item d-flex align-items-center gap-2 py-2" style="color:#d32f2f; font-weight:500;">
                                            <span class="material-icons" style="font-size:20px;">cancel</span>
                                            Remove
                                        </button>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider m-0">
                                    </li>
                                    <li>
                                        <button class="dropdown-item py-3" type="button" style="font-size:16px;">
                                            Change bid adjustments
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item py-3" type="button" style="font-size:16px;">
                                            Exclude
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="dropdown" style="position:relative;">
                                <button class="selection-btn material-icons-light d-flex align-items-center gap-2" id="selectionNarrow" data-bs-toggle="dropdown" aria-expanded="false" style="min-width:120px;">
                                    <span class="material-icons-light">Narrow by</span>
                                    <span class="material-icons material-icons-light">arrow_drop_down</span>
                                </button>
                                <ul class="dropdown-menu show shadow" aria-labelledby="selectionNarrow" style="min-width:250px; padding:0; display:none; position:absolute; z-index:1000;">
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Regions</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Territories</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">States</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Union territories</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Municipalities</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Cities</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Postal codes</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Departments</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">City regions</button></li>
                                    <li><button class="dropdown-item py-2" type="button" style="font-size:15px;">Neighborhoods</button></li>
                                </ul>
                            </div>
                        </div>
                        <div class="selection-right d-flex align-items-center gap-4">
                            <button class="selection-close d-flex align-items-center justify-content-center button-with-icon " id="selectionClose" aria-label="Clear selection">
                                <span class="material-icons-light material-icons">close</span>
                                <span class="material-icons-light">close</span>
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive table-shell" id="tableShell">
                        <div class="material-table w-100">
                            <table id="locationsTable" class="display table mb-0 align-middle table-sticky mdc-data-table__table">
                                <thead>
                                   
                                    <tr>
                                        <th style="width:40px;" class="text-center sticky-col-1 sticky-col">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="checkbox" id="selectAllLocations">
                                            </div>
                                        </th>
                                        <th style="width:160px;" class="small sticky-col-2 sticky-col">Targeted location</th>
                                        <th class="sortable sticky-col-3 sticky-col" data-column="campaign" style="width:234px;">
                                            Campaign
                                        </th>
                                        <th class="text-center">Bid adj.</th>
                                        <th class="text-center">TrueView avg. CPV</th>
                                        <th class="text-center">Impr.</th>
                                        <th class="text-center">Interactions</th>
                                        <th class="text-center">Interaction rate</th>
                                        <th class="text-center">Avg. cost</th>
                                        <th class="text-end">Cost</th>
                                        <th class="text-end header-dashed">Conv. rate</th>
                                        <th class="text-end header-dashed">Conversions</th>
                                        <th class="text-end header-dashed">Cost / conv.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-total-row">
                                        <td class="sticky-col-1 sticky-col"></td>
                                        <td class="sticky-col-2 sticky-col">
                                            Total: Locations
                                            <span class="info-icon" title="Total for all locations">(?)</span>
                                        </td>
                                        <td class="sticky-col-3 sticky-col"></td>
                                        <td class="text-center text-muted">&mdash;</td>
                                        <td class="text-center text-muted">&mdash;</td>
                                        <td class="text-center"><?= number_format($locationSummary['impressions']) ?></td>
                                        <td class="text-center"><?= number_format($locationSummary['interactions']) ?></td>
                                        <td class="text-center"><?= htmlspecialchars($locationSummary['interaction_rate']) ?></td>
                                        <td class="text-center"><?= htmlspecialchars($locationSummary['avg_cost']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['cost']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['conv_rate']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['conversions']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['cost_per_conv']) ?></td>
                                    </tr>
                                    <?php foreach ($locationRows as $i => $row): ?>
                                        <tr data-id="<?= $i + 1 ?>">
                                            <td class="text-center sticky-col-1 sticky-col">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input location-row-checkbox" type="checkbox" aria-label="Select <?= htmlspecialchars($row['location']) ?>">
                                                </div>
                                            </td>
                                            <td class="sticky-col-2 sticky-col"><?= htmlspecialchars($row['location']) ?></td>
                                            <td class="sticky-col-3 sticky-col"><a href="#" style="color: var(--ga-blue); text-decoration: underline;"><?= htmlspecialchars($row['campaign']) ?></a></td>
                                            <td class="text-center text-muted"><?= $row['bid_adj'] === null ? '&mdash;' : htmlspecialchars($row['bid_adj']) ?></td>
                                            <td class="text-center text-muted"><?= $row['trueview_cpv'] === null ? '&mdash;' : htmlspecialchars($row['trueview_cpv']) ?></td>
                                            <td class="text-center"><?= number_format($row['impressions']) ?></td>
                                            <td class="text-center"><?= number_format($row['interactions']) ?></td>
                                            <td class="text-center text-muted"><?= $row['interaction_rate'] === null ? '&mdash;' : htmlspecialchars($row['interaction_rate']) ?></td>
                                            <td class="text-center text-muted"><?= $row['avg_cost'] === null ? '&mdash;' : htmlspecialchars($row['avg_cost']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($row['cost']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($row['conv_rate']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($row['conversions']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($row['cost_per_conv']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-total-row">
                                        <td class="sticky-col-1 sticky-col"></td>
                                        <td class="sticky-col-2 sticky-col">
                                            <span class="chevron-icon" style="color: #5f6368;">∨</span>
                                            Total: Account
                                            <span class="info-icon" title="Total for account">(?)</span>
                                        </td>
                                        <td class="sticky-col-3 sticky-col"></td>
                                        <td class="text-center text-muted">&mdash;</td>
                                        <td class="text-center text-muted">&mdash;</td>
                                        <td class="text-center"><?= number_format($locationSummary['impressions']) ?></td>
                                        <td class="text-center"><?= number_format($locationSummary['interactions']) ?></td>
                                        <td class="text-center"><?= htmlspecialchars($locationSummary['interaction_rate']) ?></td>
                                        <td class="text-center"><?= htmlspecialchars($locationSummary['avg_cost']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['cost']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['conv_rate']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['conversions']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($locationSummary['cost_per_conv']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Material Design Pagination -->
                    <div class="mdc-data-table__pagination">
                        <div class="mdc-data-table__pagination-trailing">
                            <div class="mdc-data-table__pagination-rows-per-page">
                                <div class="mdc-data-table__pagination-rows-per-page-label">Rows per page:</div>
                                <div class="mdc-select-wrapper">
                                    <select class="mdc-select mdc-data-table__pagination-rows-per-page-select" id="rowsPerPageSelect">
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mdc-data-table__pagination-navigation">
                                <div class="mdc-data-table__pagination-total">
                                    <span id="paginationInfo">1 - 2 of 2</span>
                                </div>
                                <button class="mdc-icon-button mdc-data-table__pagination-button" id="firstPageBtn" aria-label="First page" disabled>
                                    <i class="material-icons">first_page</i>
                                </button>
                                <button class="mdc-icon-button mdc-data-table__pagination-button" id="prevPageBtn" aria-label="Previous page" disabled>
                                    <i class="material-icons">chevron_left</i>
                                </button>
                                <button class="mdc-icon-button mdc-data-table__pagination-button" id="nextPageBtn" aria-label="Next page">
                                    <i class="material-icons">chevron_right</i>
                                </button>
                                <button class="mdc-icon-button mdc-data-table__pagination-button" id="lastPageBtn" aria-label="Last page">
                                    <i class="material-icons">last_page</i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-3" id="tabPlaceholder" style="display:none;">
                        <div class="alert alert-light border text-muted mb-0">
                            Content for this tab is not available with dummy data yet. Switch back to Locations to view the table.
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div id="loc-date-popover" class="date-popover d-none">
            <div class="mb-2">
                <label class="text-muted small">From</label>
                <input type="date" id="loc-date-from" value="2025-09-01">
            </div>
            <div class="mb-2">
                <label class="text-muted small">To</label>
                <input type="date" id="loc-date-to" value="2025-09-30">
            </div>
            <div class="actions">
                <button class="btn btn-sm btn-light" id="loc-date-cancel">Cancel</button>
                <button class="btn btn-sm btn-primary" id="loc-date-apply">Apply</button>
            </div>
        </div>

        <div class="modal fade" id="bidModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Adjust bid</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="bidForm">
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" id="bidLocation" readonly>
                            </div>
                            <div class="mb-3 d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bidType" id="bidPercent" value="percent" checked>
                                    <label class="form-check-label" for="bidPercent">Percentage</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bidType" id="bidAmount" value="amount">
                                    <label class="form-check-label" for="bidAmount">Amount</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Adjustment</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" class="form-control" id="bidAdjustInput" placeholder="e.g. 10">
                                    <span class="input-group-text" id="bidSuffix">%</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason (required)</label>
                                <textarea class="form-control" id="bidReason" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">History</label>
                                <div class="border rounded p-2 history-list" id="bidHistory">
                                    <div class="text-muted small">No history yet.</div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveBid">Save adjustment</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Columns Modal Overlay -->
<div class="columns-modal-overlay" id="columnsModalOverlay" style="display: none;">
    <div class="columns-modal-container">
        <div class="columns-modal-header">
            <h2 class="columns-modal-title">Modify columns for locations</h2>
            <button class="columns-modal-close" id="columnsModalClose">&times;</button>
        </div>
        <div class="columns-modal-body">
            <div class="columns-modal-left">
                <div class="columns-search-wrapper">
                    <input type="text" class="columns-search-input" id="columnsSearchInput" placeholder="Search columns">
                    <span class="material-icons columns-search-icon">search</span>
                </div>
                <div class="columns-categories" id="columnsCategories">
                    <div class="columns-category" data-category="recommended">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Recommended columns</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="conv_rate">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">Conv. rate</span>
                            </div>
                            <div class="columns-category-item" data-column="conversions">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">Conversions</span>
                            </div>
                            <div class="columns-category-item" data-column="cost_per_conv">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">Cost / conv.</span>
                            </div>
                        </div>
                    </div>
                    <div class="columns-category" data-category="performance">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Performance</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="clicks">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Clicks</span>
                            </div>
                            <div class="columns-category-item" data-column="impressions">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Impr.</span>
                            </div>
                            <div class="columns-category-item" data-column="ctr">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">CTR</span>
                            </div>
                            <div class="columns-category-item" data-column="interactions">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Interactions</span>
                            </div>
                            <div class="columns-category-item" data-column="interaction_rate">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Interaction rate</span>
                            </div>
                            <div class="columns-category-item" data-column="avg_cost">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Avg. cost</span>
                            </div>
                            <div class="columns-category-item" data-column="cost">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Cost</span>
                            </div>
                            <div class="columns-category-item" data-column="avg_cpc">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Avg. CPC</span>
                            </div>
                        </div>
                    </div>
                    <div class="columns-category" data-category="conversions">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Conversions</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="conv_rate">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Conv. rate</span>
                            </div>
                            <div class="columns-category-item" data-column="conversions">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Conversions</span>
                            </div>
                            <div class="columns-category-item" data-column="cost_per_conv">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Cost / conv.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="columns-modal-right">
                <h3 class="columns-your-columns-title">Your columns</h3>
                <p class="columns-drag-instruction">Drag and drop to reorder</p>
                <div class="columns-your-list" id="columnsYourList">
                    <div class="columns-your-item locked" data-column="targeted_location">
                        <span class="material-icons columns-lock-icon">lock</span>
                        <span class="column-name">Targeted location</span>
                    </div>
                    <div class="columns-your-item locked" data-column="bid_adj">
                        <span class="material-icons columns-lock-icon">lock</span>
                        <span class="column-name">Bid adj.</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="clicks">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">Clicks</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="impressions">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">Impr.</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="ctr">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">CTR</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="columns-modal-footer">
            <div class="columns-footer-left">
                <label class="columns-save-checkbox">
                    <input type="checkbox" id="columnsSaveCheckbox">
                    <span>Save your column set (name required)</span>
                </label>
            </div>
            <div class="columns-footer-right">
                <label class="columns-toggle-switch">
                    <input type="checkbox" id="columnsShowRecommended" checked>
                    <span class="columns-toggle-slider"></span>
                    <span class="columns-toggle-label">Show recommended columns in your tables</span>
                </label>
            </div>
            <div class="columns-footer-buttons">
                <button class="columns-btn columns-btn-apply" id="columnsApplyBtn">Apply</button>
                <button class="columns-btn columns-btn-cancel" id="columnsCancelBtn">Cancel</button>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script>
// Only functionality JS. Kept code clean; no demo/sample/duplicate/uninvoked handlers.
$(document).ready(function () {
    var dataTableInitOptions = {
        searching: false,
        paging: true,
        info: false,
        lengthChange: false,
        lengthMenu: [[10,25,50,100],[10,25,50,100]],
        ordering: true,
        pageLength: 10,
        autoWidth: false,
        sortable: true,
        scrollX: true,
        dom: "rt",
        pagingType: "simple",
        columnDefs: [
            { orderable: false, targets: '_all' },
            { className: "text-end", targets: [9, 10, 11, 12] },
            { className: "text-center", targets: [0, 3, 4, 5, 6, 7, 8] },
            // Only make column 0 and 1 sticky
            { targets: 0, createdCell: function(td) { $(td).addClass('sticky-col-1 sticky-col'); } },
            { targets: 1, createdCell: function(td) { $(td).addClass('sticky-col-2 sticky-col'); } }
            // Do NOT add sticky class to column 2 or others
        ]
    };

    var table = $('#locationsTable').DataTable(dataTableInitOptions);

    function scrollToCampaignColumn() {
        var $tableShell = $('#tableShell');
        if ($tableShell.length) {
            $tableShell.scrollLeft(180);
        }
    }
    setTimeout(scrollToCampaignColumn, 200);
    table.on('draw', function() {
        setTimeout(scrollToCampaignColumn, 50);
    });

    function updateMaterialPagination() {
        var info = table.page.info();
        var start = info.start + 1;
        var end = Math.min(info.start + info.length, info.recordsTotal);
        var total = info.recordsTotal;
        var currentPage = info.page;
        var totalPages = info.pages;
        $('#paginationInfo').text(start + '-' + end + ' of ' + total);
        $('#rowsPerPageSelect').val(info.length);
        $('#firstPageBtn').prop('disabled', currentPage === 0);
        $('#prevPageBtn').prop('disabled', currentPage === 0);
        $('#nextPageBtn').prop('disabled', currentPage >= totalPages - 1);
        $('#lastPageBtn').prop('disabled', currentPage >= totalPages - 1);
    }

    $('#firstPageBtn').on('click', function() { table.page('first').draw('page'); });
    $('#prevPageBtn').on('click', function() { table.page('previous').draw('page'); });
    $('#nextPageBtn').on('click', function() { table.page('next').draw('page'); });
    $('#lastPageBtn').on('click', function() { table.page('last').draw('page'); });
    $('#rowsPerPageSelect').on('change', function() {
        var rowsPerPage = parseInt($(this).val());
        table.page.len(rowsPerPage).draw();
    });

    updateMaterialPagination();

    var $selectAll = $('#selectAllLocations');
    var $rowCheckboxes = $('.location-row-checkbox');
    var $selectionBar = $('#selectionBar');
    var $selectionText = $('#selectionText');
    var $toolbarActions = $('#location-toolbar-actions');

    function updateSelectionState() {
        var checked = $rowCheckboxes.filter(':checked');
        var total = $rowCheckboxes.length;
        $selectAll.prop('checked', checked.length === total && total > 0);
        $selectionText.text("All " + checked.length + " selected");
        $selectionBar.toggleClass('d-none', checked.length === 0);
        $toolbarActions.toggleClass('d-none', checked.length > 0);
        $('.location-row-checkbox').each(function () {
            $(this).closest('tr').toggleClass('row-selected', $(this).is(':checked'));
        });
    }
    $selectAll.on('change', function () {
        var checked = $(this).is(':checked');
        $rowCheckboxes.prop('checked', checked);
        updateSelectionState();
    });
    $rowCheckboxes.on('change', function () {
        updateSelectionState();
    });
    $('#selectionClose').on('click', function () {
        $rowCheckboxes.prop('checked', false);
        $selectAll.prop('checked', false);
        updateSelectionState();
    });

    // Quick filters and date range (minimal for interactivity)
    var locState = {
        start: '2025-09-01',
        end: '2025-09-30',
        activeQuick: null
    };
    var $quickBtns = $('.pill-btn');
    var $popover = $('#loc-date-popover');
    var $dateLabel = $('#loc-date-label');
    function formatDate(dateStr) {
        var d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }
    function updateDateLabel() {
        var startLabel = formatDate(locState.start);
        var endLabel = formatDate(locState.end);
        $dateLabel.text(startLabel.replace(/, \d{4}/, '') + ' - ' + endLabel);
        $('#loc-date-from').val(locState.start);
        $('#loc-date-to').val(locState.end);
    }
    function setQuick(days) {
        var endDate = new Date(locState.end);
        var startDate = new Date(endDate);
        startDate.setDate(endDate.getDate() - (days - 1));
        locState.start = startDate.toISOString().slice(0,10);
        locState.activeQuick = days;
        $quickBtns.removeClass('active');
        $quickBtns.filter('[data-quick="'+days+'"]').addClass('active');
        updateDateLabel();
    }
    $quickBtns.on('click', function(){
        var days = parseInt($(this).data('quick'),10);
        setQuick(days);
    });
    $('#loc-date-trigger').on('click', function(){
        var trigger = $(this);
        var offset = trigger.offset();
        $popover.toggleClass('d-none');
        if (!$popover.hasClass('d-none')) {
            $popover.css({ top: offset.top + trigger.outerHeight() + 6, left: offset.left });
        }
    });
    $('#loc-date-cancel').on('click', function(){ $popover.addClass('d-none'); });
    $('#loc-date-apply').on('click', function(){
        var from = $('#loc-date-from').val();
        var to = $('#loc-date-to').val();
        if (from && to && new Date(from) <= new Date(to)) {
            locState.start = from;
            locState.end = to;
            locState.activeQuick = null;
            $quickBtns.removeClass('active');
            updateDateLabel();
        }
        $popover.addClass('d-none');
    });
    $(document).on('click', function(e){
        if (!$(e.target).closest('#loc-date-trigger, #loc-date-popover').length) {
            $popover.addClass('d-none');
        }
    });

    // Export helpers
    function exportTable(format) {
        var headers = [];
        $('#locationsTable thead th').each(function(){
            headers.push($(this).text().trim());
        });
        var rows = [];
        table.rows({ search: 'applied' }).every(function(){
            var $cells = $(this.node()).find('td');
            var row = [];
            $cells.each(function(index){
                if (index === 0) return;
                row.push($(this).text().trim().replace(/\s+/g,' '));
            });
            rows.push(row);
        });
        var csv = [headers.slice(1).join(',')].concat(rows.map(r => r.join(','))).join('\n');
        var mime = format === 'excel' ? 'application/vnd.ms-excel' : 'text/csv';
        var blob = new Blob([csv], {type: mime});
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = format === 'excel' ? 'locations.xls' : 'locations.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
    $('#exportCsv').on('click', function(){ exportTable('csv'); });
    $('#exportExcel').on('click', function(){ exportTable('excel'); });

    // Bid modal functionality
    var bidModal = new bootstrap.Modal(document.getElementById('bidModal'));
    var $history = $('#bidHistory');
    function appendHistory(location, value, type, reason) {
        var time = new Date().toLocaleString();
        if ($history.find('.text-muted').length) $history.empty();
        $history.prepend('<div class="small mb-2"><strong>'+location+'</strong>: '+value+' ('+type+') - '+reason+'<br><span class="text-muted">'+time+'</span></div>');
    }
    $(document).on('click', '.bid-btn', function(){
        var loc = $(this).data('location');
        var current = $(this).data('current') || '0%';
        $('#bidLocation').val(loc);
        $('#bidAdjustInput').val(parseFloat(current) || '');
        $('#bidPercent').prop('checked', true);
        $('#bidSuffix').text('%');
        $('#bidReason').val('');
        bidModal.show();
        $('#saveBid').data('targetRow', $(this).closest('tr'));
    });
    $('input[name="bidType"]').on('change', function(){
        $('#bidSuffix').text(this.value === 'percent' ? '%' : '$');
    });
    $('#saveBid').on('click', function(){
        var value = $('#bidAdjustInput').val();
        var reason = $('#bidReason').val().trim();
        if (!reason) { $('#bidReason')[0].reportValidity(); return; }
        var type = $('input[name="bidType"]:checked').val();
        var suffix = type === 'percent' ? '%' : '$';
        var display = (value || 0) + suffix;
        var $row = $(this).data('targetRow');
        if ($row && $row.length) {
            $row.find('.bid-btn').data('current', display);
            $row.find('.bid-btn').next('.text-muted').text(display);
        }
        appendHistory($('#bidLocation').val(), display, type, reason);
        bidModal.hide();
    });

    setQuick(30);
    updateDateLabel();

    // Expand/Collapse fullscreen functionality
    var isFullscreen = false;
    var expandIconSvg = '<path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/>';
    var collapseIconSvg = '<path d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/>';
    $('#expandTableBtn').on('click', function () {
        var $page = $('.locations-page');
        var $icon = $('#expandIcon');
        var $text = $('#expandText');
        var $body = $('body');
        if (!isFullscreen) {
            $page.addClass('fullscreen-mode');
            $body.addClass('no-scroll');
            isFullscreen = true;
            $icon.html(collapseIconSvg);
            $text.text('Collapse');
            setTimeout(function() { table.columns.adjust(); }, 100);
        } else {
            $page.removeClass('fullscreen-mode');
            $body.removeClass('no-scroll');
            isFullscreen = false;
            $icon.html(expandIconSvg);
            $text.text('Expand');
            setTimeout(function() { table.columns.adjust(); }, 100);
        }
    });

    // Tab switching
    const locTabs = document.querySelectorAll('#locTabs .kw-tab');
    locTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            locTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const target = tab.dataset.tab;
            if (target === 'Locations') {
                $('#locationsTable_wrapper').show();
                $('#tabPlaceholder').hide();
            } else {
                $('#locationsTable_wrapper').hide();
                $('#tabPlaceholder').show();
            }
        });
    });

    $('#toggleFilters').on('click', function () {
        $('.filter-bar-section').toggleClass('d-none');
    });

    // Add Filter dropdown functionality - matching keywords.php
    const locAddFilterBtn = document.getElementById('locAddFilterBtn');
    const locAddFilterMenu = document.getElementById('locAddFilterMenu');
    const locAddFilterSearchInput = document.getElementById('locAddFilterSearchInput');
    const locAllFilterList = document.getElementById('locAllFilterList');
    const locRecentFiltersList = document.getElementById('locRecentFiltersList');
    
    if (locAddFilterBtn && locAddFilterMenu) {
        locAddFilterBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = locAddFilterMenu.classList.contains('visible');
            // Close other menus
            document.querySelectorAll('.kw-filter-menu').forEach(el => {
                if (el.id !== 'locAddFilterMenu') el.classList.remove('visible');
            });
            locAddFilterMenu.classList.toggle('visible', !isOpen);
            
            // Clear search and show all filters when opening
            if (locAddFilterSearchInput) {
                locAddFilterSearchInput.value = '';
                if (locAllFilterList) {
                    locAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                        item.style.display = '';
                    });
                }
            }
            
            // Focus search input
            setTimeout(() => {
                if (locAddFilterSearchInput) {
                    locAddFilterSearchInput.focus();
                }
            }, 100);
        });
    }
    
    // Search functionality for add filter list
    if (locAddFilterSearchInput && locAllFilterList) {
        locAddFilterSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const filterItems = locAllFilterList.querySelectorAll('.filter-item');
            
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
    const activeFiltersContainer = document.getElementById('activeFiltersContainer');
    const filterBadge = document.getElementById('filterBadge');
    let activeFilters = [];
    
    function updateFilterBadge() {
        if (filterBadge) {
            const totalFilters = activeFilters.length;
            filterBadge.textContent = totalFilters;
            if (totalFilters > 0) {
                filterBadge.style.display = 'flex';
            } else {
                filterBadge.style.display = 'none';
            }
        }
        // Show/hide active filters container
        if (activeFiltersContainer) {
            if (activeFilters.length > 0) {
                activeFiltersContainer.style.display = 'flex';
            } else {
                activeFiltersContainer.style.display = 'none';
            }
        }
    }
    
    // Initialize badge on page load
    updateFilterBadge();
    
    function createFilterPill(filterName, filterText) {
        const pill = document.createElement('button');
        pill.className = 'status-pill active-filter-pill';
        pill.setAttribute('data-filter-name', filterName);
        pill.innerHTML = `${filterText} <span class="filter-pill-close" style="margin-left: 6px; cursor: pointer; font-weight: bold;">×</span>`;
        
        // Add remove functionality
        pill.addEventListener('click', function(e) {
            if (e.target.classList.contains('filter-pill-close') || e.target.closest('.filter-pill-close')) {
                e.stopPropagation();
                const filterNameToRemove = pill.getAttribute('data-filter-name');
                activeFilters = activeFilters.filter(f => f.name !== filterNameToRemove);
                pill.remove();
                updateFilterBadge();
            }
        });
        
        return pill;
    }
    
    if (locAllFilterList) {
        locAllFilterList.addEventListener('click', function(e) {
            const filterItem = e.target.closest('.filter-item');
            if (filterItem) {
                const filterName = filterItem.dataset.filter;
                const filterText = filterItem.textContent.trim();
                
                // Check if filter already exists
                const exists = activeFilters.some(f => f.name === filterName);
                if (!exists) {
                    // Add to active filters
                    activeFilters.push({ name: filterName, text: filterText });
                    
                    // Create and add pill
                    if (activeFiltersContainer) {
                        const pill = createFilterPill(filterName, filterText);
                        activeFiltersContainer.appendChild(pill);
                    }
                    
                    // Update badge
                    updateFilterBadge();
                }
                
                // Add to recent filters if not already there
                if (locRecentFiltersList) {
                    const recentItems = locRecentFiltersList.querySelectorAll('.filter-recent');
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
                        locRecentFiltersList.insertBefore(newRecent, locRecentFiltersList.firstChild);
                        
                        // Limit to 5 recent filters
                        while (locRecentFiltersList.children.length > 5) {
                            locRecentFiltersList.removeChild(locRecentFiltersList.lastChild);
                        }
                    }
                }
                
                // Close dropdown
                if (locAddFilterMenu) {
                    locAddFilterMenu.classList.remove('visible');
                }
                
                // Here you would apply the filter
                console.log('Filter selected:', filterName, filterText);
            }
        });
    }
    
    // Handle recent filter click
    if (locRecentFiltersList) {
        locRecentFiltersList.addEventListener('click', function(e) {
            const recentItem = e.target.closest('.filter-recent');
            if (recentItem) {
                const filterText = recentItem.textContent.trim();
                
                // Try to find the filter name from the text
                const filterItem = Array.from(locAllFilterList.querySelectorAll('.filter-item')).find(item => 
                    item.textContent.trim() === filterText
                );
                
                if (filterItem) {
                    const filterName = filterItem.dataset.filter;
                    
                    // Check if filter already exists
                    const exists = activeFilters.some(f => f.name === filterName);
                    if (!exists) {
                        // Add to active filters
                        activeFilters.push({ name: filterName, text: filterText });
                        
                        // Create and add pill
                        if (activeFiltersContainer) {
                            const pill = createFilterPill(filterName, filterText);
                            activeFiltersContainer.appendChild(pill);
                        }
                        
                        // Update badge
                        updateFilterBadge();
                    }
                }
                
                // Close dropdown
                if (locAddFilterMenu) {
                    locAddFilterMenu.classList.remove('visible');
                }
                
                // Apply the recent filter
                console.log('Recent filter selected:', filterText);
            }
        });
    }
    
    // Prevent closing when clicking inside add filter menu
    if (locAddFilterMenu) {
        locAddFilterMenu.addEventListener('click', e => e.stopPropagation());
    }
    
    // Close filter menu when clicking outside
    document.addEventListener('click', (e) => {
        // Don't close menus if clicking inside filter dropdown
        if (e.target.closest('.kw-filter-menu')) {
            return;
        }
        if (locAddFilterMenu) locAddFilterMenu.classList.remove('visible');
    });
    
    // Clear all filters
    $('#clearFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        clearAllFilters();
    });
    
    // Save filters (you can implement saving logic here)
    $('#saveFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        // Save filters to localStorage or send to server
        localStorage.setItem('savedFilters', JSON.stringify(activeFilters));
        console.log('Filters saved:', activeFilters);
        // You can add a toast notification here
    });
    
    // Close filters (hide the filter display)
    $('#closeFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#activeFiltersContainer').hide();
        $('#filterActions').hide();
        // Note: This doesn't clear filters, just hides the display
        // If you want to clear filters on close, call clearAllFilters() instead
    });
    
    // Load saved filters on page load
    $(document).ready(function() {
        var savedFilters = localStorage.getItem('savedFilters');
        if (savedFilters) {
            try {
                activeFilters = JSON.parse(savedFilters);
                updateFilterDisplay();
            } catch (e) {
                console.error('Error loading saved filters:', e);
            }
        }
    });

    // Narrow by menu
    $('#selectionNarrow').on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        var $dropdown = $(this).siblings('.dropdown-menu');
        $('.dropdown-menu[aria-labelledby="selectionNarrow"]').not($dropdown).hide();
        $dropdown.toggle();
    });
    $(document).on('click', function(){
        $('.dropdown-menu[aria-labelledby="selectionNarrow"]').hide();
    });

    // More action menu
    $('#moreMenuBtn').on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        var $dropdown = $(this).siblings('.dropdown-menu');
        $('.dropdown-menu[aria-labelledby="moreMenuBtn"]').not($dropdown).hide();
        $dropdown.css('right', 0).toggle();
    });
    $(document).on('click', function(){
        $('.dropdown-menu[aria-labelledby="moreMenuBtn"]').hide();
    });

    // Segment Dropdown functionality
    var $segmentBtn = $('#segmentBtn');
    var $segmentDropdown = $('#segmentDropdown');
    var $segmentMenuItems = $('.segment-menu-item');
    var $segmentSubmenuItems = $('.segment-submenu-item');
    var selectedSegment = null;
    var selectedTime = 'month'; // Default to Month

    // Toggle dropdown on button click
    $segmentBtn.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Hide other dropdowns
        if (locAddFilterMenu) locAddFilterMenu.classList.remove('visible');
        $('.dropdown-menu').hide();
        
        var isVisible = $segmentDropdown.is(':visible');
        
        // Close all submenus when toggling main dropdown
        $('.segment-submenu').hide();
        if (submenuTimeout) {
            clearTimeout(submenuTimeout);
            submenuTimeout = null;
        }
        
        // Toggle segment dropdown
        $segmentDropdown.toggle();
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#segmentBtn, #segmentDropdown').length) {
            $segmentDropdown.hide();
            $('.segment-submenu').hide();
            if (submenuTimeout) {
                clearTimeout(submenuTimeout);
                submenuTimeout = null;
            }
        }
    });

    // Handle segment menu item clicks
    $segmentMenuItems.on('click', function(e) {
        e.stopPropagation();
        var segment = $(this).data('segment');
        var $this = $(this);
        var $submenu = $this.find('.segment-submenu');
        
        if (segment === 'time' || segment === 'conversions') {
            // Items with submenus - submenu opens on hover, click just ensures it stays open
            if ($submenu.length) {
                // Hide all other submenus
                $('.segment-submenu').not($submenu).hide();
                // Ensure this submenu is visible (in case hover didn't trigger)
                $submenu.show();
            }
            return;
        }
        
        // Remove active state from all items
        $segmentMenuItems.removeClass('active');
        $segmentSubmenuItems.removeClass('active');
        $this.addClass('active');
        
        // Hide all submenus
        $('.segment-submenu').hide();
        
        selectedSegment = segment;
        selectedTime = null;
        console.log('Segment selected:', segment);
        
        // Close dropdown after selection
        $segmentDropdown.hide();
    });

    // Handle time submenu item clicks
    $segmentSubmenuItems.on('click', function(e) {
        e.stopPropagation();
        
        // Remove active state from all time items
        $segmentSubmenuItems.removeClass('active');
        $(this).addClass('active');
        
        selectedTime = $(this).data('time');
        selectedSegment = 'time';
        console.log('Time segment selected:', selectedTime);
        
        // Update parent menu item to show selection
        $segmentMenuItems.filter('[data-segment="time"]').addClass('active');
        
        // Close dropdown after selection
        $segmentDropdown.hide();
    });

    // Handle hover behavior for submenus
    var submenuTimeout = null;
    
    $('.segment-menu-item.has-submenu').on('mouseenter', function() {
        var $submenu = $(this).find('.segment-submenu');
        if ($submenu.length) {
            // Clear any pending hide timeout
            if (submenuTimeout) {
                clearTimeout(submenuTimeout);
                submenuTimeout = null;
            }
            // Hide all other submenus
            $('.segment-submenu').not($submenu).hide();
            // Show this submenu
            $submenu.show();
        }
    });
    
    $('.segment-menu-item.has-submenu').on('mouseleave', function(e) {
        var $submenu = $(this).find('.segment-submenu');
        var relatedTarget = e.relatedTarget;
        
        // Check if mouse is moving to the submenu
        if ($(relatedTarget).closest('.segment-submenu').length) {
            return; // Don't hide if moving to submenu
        }
        
        // Delay hiding to allow smooth transition
        var $this = $(this);
        submenuTimeout = setTimeout(function() {
            if (!$submenu.is(':hover') && !$this.is(':hover')) {
                $submenu.hide();
            }
        }, 150);
    });
    
    // Keep submenu open when hovering over it
    $('.segment-submenu').on('mouseenter', function() {
        if (submenuTimeout) {
            clearTimeout(submenuTimeout);
            submenuTimeout = null;
        }
        $(this).show();
    });
    
    $('.segment-submenu').on('mouseleave', function() {
        var $this = $(this);
        submenuTimeout = setTimeout(function() {
            $this.hide();
        }, 150);
    });
    
    // Close submenu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.segment-menu-item.has-submenu, .segment-submenu').length) {
            $('.segment-submenu').hide();
        }
    });

    // Reinitialize DataTable on #menu-btn, update selection
    $('#menu-btn').on('click', function() {
        if ( $.fn.DataTable.isDataTable('#locationsTable') ) {
            table.destroy();
        }
        $('#locationsTable').removeClass('dataTable no-footer');
        $('#locationsTable').show();
        table = $('#locationsTable').DataTable(dataTableInitOptions);
        $selectAll = $('#selectAllLocations');
        $rowCheckboxes = $('.location-row-checkbox');
        $toolbarActions = $('#location-toolbar-actions');
        $selectAll.off('change').on('change', function () {
            var checked = $(this).is(':checked');
            $rowCheckboxes.prop('checked', checked);
            updateSelectionState();
        });
        $rowCheckboxes.off('change').on('change', function () {
            updateSelectionState();
        });
        updateSelectionState();
    });
    });

    // Columns Modal Functionality
    const columnsModalOverlay = document.getElementById('columnsModalOverlay');
    const columnsBtn = document.getElementById('columnsBtn');
    const columnsModalClose = document.getElementById('columnsModalClose');
    const columnsApplyBtn = document.getElementById('columnsApplyBtn');
    const columnsCancelBtn = document.getElementById('columnsCancelBtn');
    const columnsYourList = document.getElementById('columnsYourList');
    const columnsSearchInput = document.getElementById('columnsSearchInput');
    const columnsCategories = document.getElementById('columnsCategories');

    // Column data structure
    const columnDefinitions = {
        'targeted_location': { name: 'Targeted location', locked: true },
        'bid_adj': { name: 'Bid adj.', locked: true },
        'clicks': { name: 'Clicks', locked: false },
        'impressions': { name: 'Impr.', locked: false },
        'ctr': { name: 'CTR', locked: false },
        'interactions': { name: 'Interactions', locked: false },
        'interaction_rate': { name: 'Interaction rate', locked: false },
        'avg_cost': { name: 'Avg. cost', locked: false },
        'cost': { name: 'Cost', locked: false },
        'avg_cpc': { name: 'Avg. CPC', locked: false },
        'conv_rate': { name: 'Conv. rate', locked: false },
        'conversions': { name: 'Conversions', locked: false },
        'cost_per_conv': { name: 'Cost / conv.', locked: false }
    };

    // Current selected columns order
    let selectedColumns = ['targeted_location', 'bid_adj', 'clicks', 'impressions', 'ctr'];

    // Open modal
    if (columnsBtn) {
        columnsBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            columnsModalOverlay.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            updateColumnIndicators();
        });
    }

    // Close modal
    function closeColumnsModal() {
        columnsModalOverlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    if (columnsModalClose) {
        columnsModalClose.addEventListener('click', closeColumnsModal);
    }

    if (columnsCancelBtn) {
        columnsCancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeColumnsModal();
        });
    }

    // Close on overlay click
    columnsModalOverlay.addEventListener('click', function(e) {
        if (e.target === columnsModalOverlay) {
            closeColumnsModal();
        }
    });

    // Expand/Collapse categories
    const categoryHeaders = document.querySelectorAll('.columns-category-header');
    categoryHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const category = this.closest('.columns-category');
            const items = category.querySelector('.columns-category-items');
            const isExpanded = category.classList.contains('expanded');
            
            if (isExpanded) {
                category.classList.remove('expanded');
                items.style.display = 'none';
            } else {
                category.classList.add('expanded');
                items.style.display = 'block';
            }
        });
    });

    // Search functionality
    if (columnsSearchInput) {
        columnsSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const categoryItems = document.querySelectorAll('.columns-category-item');
            
            categoryItems.forEach(item => {
                const columnName = item.querySelector('.column-name').textContent.toLowerCase();
                const category = item.closest('.columns-category');
                
                if (searchTerm === '') {
                    item.style.display = 'flex';
                    // Don't auto-expand on empty search
                } else {
                    if (columnName.includes(searchTerm)) {
                        item.style.display = 'flex';
                        // Auto-expand category when search matches
                        category.classList.add('expanded');
                        category.querySelector('.columns-category-items').style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        });
    }

    // Add/Remove columns from category items
    document.querySelectorAll('.columns-category-item').forEach(item => {
        item.addEventListener('click', function(e) {
            if (e.target.closest('.column-select-indicator')) {
                const columnId = this.dataset.column;
                const indicator = this.querySelector('.column-select-indicator');
                const isSelected = indicator.classList.contains('selected');
                
                if (isSelected) {
                    // Remove column
                    removeColumn(columnId);
                } else {
                    // Add column
                    addColumn(columnId);
                }
            }
        });
    });

    // Remove column from your list
    document.querySelectorAll('.columns-remove-icon').forEach(icon => {
        icon.addEventListener('click', function(e) {
            e.stopPropagation();
            const item = this.closest('.columns-your-item');
            const columnId = item.dataset.column;
            removeColumn(columnId);
        });
    });

    function addColumn(columnId) {
        if (selectedColumns.includes(columnId)) return;
        
        selectedColumns.push(columnId);
        updateYourColumnsList();
        updateColumnIndicators();
    }

    function removeColumn(columnId) {
        const columnDef = columnDefinitions[columnId];
        if (columnDef && columnDef.locked) return; // Can't remove locked columns
        
        selectedColumns = selectedColumns.filter(id => id !== columnId);
        updateYourColumnsList();
        updateColumnIndicators();
    }

    function updateYourColumnsList() {
        if (!columnsYourList) return;
        
        columnsYourList.innerHTML = '';
        
        selectedColumns.forEach(columnId => {
            const columnDef = columnDefinitions[columnId];
            if (!columnDef) return;
            
            const item = document.createElement('div');
            item.className = 'columns-your-item';
            item.dataset.column = columnId;
            
            if (columnDef.locked) {
                item.classList.add('locked');
                item.innerHTML = `
                    <span class="material-icons columns-lock-icon">lock</span>
                    <span class="column-name">${columnDef.name}</span>
                `;
            } else {
                item.classList.add('draggable');
                item.draggable = true;
                item.innerHTML = `
                    <span class="material-icons columns-drag-icon">drag_handle</span>
                    <span class="column-name">${columnDef.name}</span>
                    <span class="material-icons columns-remove-icon">close</span>
                `;
                
                // Add drag event listeners
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragover', handleDragOver);
                item.addEventListener('dragend', handleDragEnd);
                
                // Add remove listener
                const removeIcon = item.querySelector('.columns-remove-icon');
                removeIcon.addEventListener('click', function(e) {
                    e.stopPropagation();
                    removeColumn(columnId);
                });
            }
            
            columnsYourList.appendChild(item);
        });
    }

    // Drag and Drop functionality
    let draggedElement = null;
    let draggedIndex = null;

    function handleDragStart(e) {
        draggedElement = this;
        draggedIndex = Array.from(columnsYourList.children).indexOf(this);
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', this.innerHTML);
    }

    function handleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault();
        }
        
        if (this === draggedElement || this.classList.contains('locked')) {
            return false;
        }
        
        e.dataTransfer.dropEffect = 'move';
        return false;
    }


    function handleDragEnd(e) {
        this.classList.remove('dragging');
    }

    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.columns-your-item:not(.dragging):not(.locked)')];
        
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    // Add dragover and drop to the list container for better UX
    if (columnsYourList) {
        columnsYourList.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            
            if (!draggedElement) return;
            
            const afterElement = getDragAfterElement(columnsYourList, e.clientY);
            if (afterElement == null) {
                columnsYourList.appendChild(draggedElement);
            } else {
                columnsYourList.insertBefore(draggedElement, afterElement);
            }
        });
        
        columnsYourList.addEventListener('drop', function(e) {
            e.preventDefault();
            if (draggedElement) {
                // Update selectedColumns array based on new order
                const newOrder = Array.from(columnsYourList.querySelectorAll('.columns-your-item'))
                    .map(item => item.dataset.column);
                selectedColumns = newOrder;
            }
        });
    }

    function updateColumnIndicators() {
        document.querySelectorAll('.columns-category-item').forEach(item => {
            const columnId = item.dataset.column;
            const indicator = item.querySelector('.column-select-indicator');
            
            if (selectedColumns.includes(columnId)) {
                indicator.classList.add('selected');
            } else {
                indicator.classList.remove('selected');
            }
        });
    }

    // Apply button
    if (columnsApplyBtn) {
        columnsApplyBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Save column configuration
            localStorage.setItem('locationsColumns', JSON.stringify(selectedColumns));
            
            // Apply columns to table (you can implement table column visibility here)
            console.log('Applied columns:', selectedColumns);
            
            // Show recommended columns toggle
            const showRecommended = document.getElementById('columnsShowRecommended').checked;
            localStorage.setItem('locationsShowRecommended', showRecommended);
            
            closeColumnsModal();
            
            // You can add a toast notification here
            // alert('Column configuration saved!');
        });
    }

    // Load saved column configuration
    function loadSavedColumns() {
        const saved = localStorage.getItem('locationsColumns');
        if (saved) {
            try {
                const savedColumns = JSON.parse(saved);
                // Only use saved columns if they're valid
                if (Array.isArray(savedColumns) && savedColumns.length > 0) {
                    selectedColumns = savedColumns;
                    updateYourColumnsList();
                    updateColumnIndicators();
                }
            } catch (e) {
                console.error('Error loading saved columns:', e);
            }
        }
        
        const showRecommended = localStorage.getItem('locationsShowRecommended');
        if (showRecommended !== null) {
            document.getElementById('columnsShowRecommended').checked = showRecommended === 'true';
        }
    }

    // Initialize on page load
    loadSavedColumns();
</script>