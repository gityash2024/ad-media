<?php include("includes/header.php"); ?>
<?php include("includes/filters.php"); ?>

<?php
$tabs = ['Keywords', 'Negative keywords', 'URL inclusions', 'URL exclusions'];
$primaryMetric = 'Clicks';
$secondaryMetric = 'None';
$chartData = [
    'labels' => ['Sep 1, 2025', 'Sep 8, 2025', 'Sep 15, 2025', 'Sep 22, 2025', 'Sep 29, 2025'],
    'series' => [8200, 7900, 7100, 7000, 3200],
];
?>

<style>
    .kw-hero {
        padding: 92px 12px 24px;
        background: var(--bg-gray);
    }

    .kw-container {
        max-width: 1480px;
        margin: 0 auto;
    }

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

    .kw-chart-bar {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
        position: relative;
    }

    .kw-pill {
        border: 1px solid var(--bg-gray2);
        border-radius: 4px;
        padding: 12px 12px;
        /* background: var(--color-white); */
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 120px;
        cursor: pointer;
    }

    .kw-pill .dot-blue {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--color-third);
    }

    .kw-pill .dot-red {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--color-red);
    }

    .kw-pill .chevron {
        margin-left: auto;
        font-size: 11px;
        opacity: 0.6;
    }

    .kw-metric {
        position: relative;
        display: inline-block;
    }

    .kw-menu {
        position: absolute;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.16);
        padding: 8px 0;
        min-width: 420px;
        top: 48px;
        left: 0;
        z-index: 20;
        display: none;
    }

    .kw-menu.visible {
        display: block;
    }

    .kw-menu .kw-menu-search {
        padding: 8px 14px 12px;
        border-bottom: 1px solid var(--bg-gray2);
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--color-dark);
    }

    .kw-menu .kw-menu-search input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        font-size: 14px;
        color: var(--color-dark);
    }

    .kw-menu .kw-menu-columns {
        display: flex;
        align-items: stretch;
        min-height: 260px;
    }

    .kw-menu .kw-menu-cats {
        min-width: 180px;
        border-right: 1px solid var(--bg-gray2);
        max-height: 320px;
        overflow-y: auto;
    }

    .kw-menu .kw-menu-items {
        min-width: 220px;
        max-height: 320px;
        overflow-y: auto;
    }

    .kw-menu .kw-cat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        cursor: pointer;
        color: var(--color-first);
        transition: background-color 0.15s ease, color 0.15s ease;
        font-weight: 600;
    }

    .kw-menu .kw-cat:hover {
        background: var(--bg-gray);
    }

    .kw-menu .kw-cat.active {
        background: var(--color-active);
        color: var(--color-third);
        border-left: 3px solid var(--color-third);
        padding-left: 13px;
    }

    .kw-menu .kw-menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        cursor: pointer;
        color: var(--color-first);
        font-weight: 600;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .kw-menu .kw-menu-item:hover {
        background: var(--bg-gray);
        color: var(--color-third);
    }

    .kw-menu .kw-menu-item .kw-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        background: var(--color-third);
    }

    .kw-menu .kw-meta {
        font-size: 11px;
        color: var(--color-dark);
        margin-left: auto;
    }

    .kw-chart-type {
        position: relative;
    }

    .kw-chart-type-menu,
    .kw-adjust-menu {
        position: absolute;
        top: 44px;
        right: 0;
        min-width: 220px;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12);
        padding: 8px 0;
        display: none;
        z-index: 15;
    }

    .kw-chart-type-menu.visible,
    .kw-adjust-menu.visible {
        display: block;
    }

    .kw-chart-type-option,
    .kw-adjust-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        cursor: pointer;
        color: var(--color-first);
        font-weight: 600;
    }

    .kw-chart-type-option:hover,
    .kw-adjust-option:hover {
        background: var(--bg-gray);
    }

    .kw-chart-type-option.disabled,
    .kw-adjust-option.disabled {
        color: var(--color-dark);
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .kw-adjust-option.active {
        background: var(--color-active);
        color: var(--color-third);
    }

    .kw-card.expanded #kwChart {
        height: 420px;
    }

    .kw-icon-btn {
        display: flex;
        flex-direction: column;
        border: 0;
        border-radius: 2px;
        background: transparent;
        padding: 0 10px;
        align-items: center;
        cursor: pointer;
        font-size: 12px;
        line-height: 1.5;
        gap: 4px;
        font-weight: 600;
        color: gray;
    }

    .kw-icon-btn svg {
        color: #6c757d;
    }

    #kwChart {
        width: 100%;
        height: 260px;
    }

    /* Table Styles */
    .kw-table {
        background: var(--color-white);
        margin-top: 24px;
        overflow: hidden;
    }

    .kw-table-wrapper {
        position: relative;
        overflow-x: auto;
        max-width: 100%;
        background: #f8f9fa;
        padding: 0;
        border: 1px solid #dadce0;
        border-radius: 0;
    }

    .kw-table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .kw-table-wrapper::-webkit-scrollbar-track {
        background: var(--bg-gray);
    }

    .kw-table-wrapper::-webkit-scrollbar-thumb {
        background: var(--bg-gray2);
        border-radius: 4px;
    }

    .kw-table-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.5rem 1rem;
        border-bottom: 1px solid var(--bg-gray2);
        flex-wrap: wrap;
    }

    .kw-table-controls .add-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--color-third);
        border: none;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 20px;
    }

    .kw-table-controls .filter-btn {
        position: relative;
        background: transparent;
        border: none;
        cursor: pointer;
    }

    .kw-table-controls .filter-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        background: var(--color-third);
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }

    .kw-table-controls .status-pill {
        border: 1px solid var(--bg-gray2);
        border-radius: 18px;
        padding: 4px 12px;
        background: var(--color-white);
        font-size: 14px;
        cursor: pointer;
    }
    
    .kw-table-controls .active-filter-pill {
        border: 1px solid var(--bg-gray2);
        border-radius: 18px;
        padding: 4px 12px;
        background: var(--color-white);
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    
    .kw-table-controls .active-filter-pill:hover {
        background: var(--bg-gray);
    }
    
    .kw-table-controls .filter-pill-close {
        color: var(--color-dark);
        font-size: 16px;
        line-height: 1;
    }
    
    .kw-table-controls .filter-pill-close:hover {
        color: var(--color-red);
    }
    
    .kw-table-controls .active-filters-container {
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
    
    .kw-table-controls .add-filter-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: var(--color-first);
        font-weight: 600;
        transition: color 0.15s ease;
        padding: 0;
    }
    .kw-table-controls .add-filter-btn:hover {
        color: var(--color-third);
    }
    
    #kwAddFilterMenu .filter-item {
        transition: background-color 0.15s ease;
    }
    #kwAddFilterMenu .filter-item:hover {
        background-color: var(--bg-gray);
    }
    #kwAddFilterMenu .filter-recent {
        transition: background-color 0.15s ease;
    }
    #kwAddFilterMenu .filter-recent:hover {
        background-color: var(--color-hover) !important;
    }
    
    #kwAddFilterMenu {
        top: 44px;
        left: 0;
    }

    .kw-filter-menu.visible {
        display: block;
    }

    .kw-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px 8px;
    }

    .kw-filter-header h6 {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        color: var(--color-first);
    }

    .kw-filter-close {
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: var(--color-dark);
    }

    .kw-filter-search input {
        width: 100%;
        border: 1px solid var(--bg-gray2);
        border-radius: 6px;
        padding: 8px 10px;
        font-size: 13px;
    }

    .kw-filter-section {
        padding: 8px 0;
        border-top: 1px solid var(--bg-gray2);
    }

    .kw-filter-section-title {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--color-dark);
        padding: 0 12px 6px;
    }

    .kw-filter-option {
        padding: 10px 12px;
        cursor: pointer;
        font-weight: 600;
        color: var(--color-first);
    }

    .kw-filter-option:hover {
        background: var(--bg-gray);
    }

    .kw-filter-option.active {
        background: var(--color-active);
        color: var(--color-third);
    }

    .kw-table-controls .icon-group {
        display: flex;
        gap: 0;
        margin-left: auto;
    }

    #keywordsTable {
        min-width: 1400px;
        background: var(--color-white);
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #dadce0;
        width: 100%;
    }

    #keywordsTable thead th,
    #keywordsTable tbody td {
        border: 1px solid #dadce0 !important;
    }

    #keywordsTable thead th {
        background: var(--color-white);
        padding: 12px 10px;
        font-size: 14px;
        color: #202124;
        font-weight: 600;
        text-align: left;
    }

    #keywordsTable thead th:last-child,
    #keywordsTable tbody td:last-child {
        border-right: 1px solid #dadce0 !important;
    }

    #keywordsTable tbody td {
        padding: 12px 10px;
        font-size: 14px;
        color: var(--color-first);
    }

    #keywordsTable tbody tr:hover {
        background: #f8f9fa;
    }

    /* Sticky column styles for first and second column ONLY */
    #keywordsTable th.sticky-col-1,
    #keywordsTable td.sticky-col-1 {
        position: sticky;
        left: 0;
        z-index: 10;
        background: var(--color-white);
        border-left: 1px solid #dadce0 !important;
    }

    #keywordsTable th.sticky-col-2,
    #keywordsTable td.sticky-col-2 {
        position: sticky;
        left: 40px;
        z-index: 9;
        background: var(--color-white);
        min-width: 160px;
    }

    /* Raise z-index for header cells */
    #keywordsTable th.sticky-col-1 {
        z-index: 11 !important;
    }

    #keywordsTable th.sticky-col-2 {
        z-index: 10 !important;
    }

    #keywordsTable tbody tr.expanded-row {
        background: var(--bg-gray);
    }

    #keywordsTable tbody tr.expanded-row td {
        background: var(--bg-gray);
    }

    #keywordsTable tbody tr.row-selected {
        background: var(--color-active) !important;
    }

    #keywordsTable tbody tr.row-selected td {
        background: var(--color-active) !important;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-dot.green {
        background: #28a745;
    }

    .status-dot.gray {
        background: #6c757d;
    }

    .expand-icon {
        cursor: pointer;
        color: var(--color-dark);
        font-size: 16px;
        padding: 4px;
    }

    .link-blue {
        color: var(--color-third);
        text-decoration: none;
        cursor: pointer;
    }

    .link-blue:hover {
        text-decoration: underline;
    }

    .sort-icon {
        margin-left: 6px;
        font-size: 12px;
        opacity: 0.4;
    }

    .sort-icon.active {
        opacity: 1;
        color: var(--color-third);
    }

    th.sortable {
        cursor: pointer;
    }

    .table-footer {
        display: flex;
        justify-content: flex-end;
        padding: 12px 16px;
        border-top: 1px solid var(--bg-gray2);
        font-size: 14px;
        color: var(--color-dark);
    }

    /* Selection Bar Styles */
    .selection-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 16px;
        background: var(--color-first);
        color: var(--color-white) !important;
        border-radius: 0;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        position: sticky;
        top: 0;
        z-index: 30;
    }

    .selection-bar .selection-count {
        font-weight: 700;
        font-size: 15px;
        color: var(--color-white) !important;
    }

    .selection-bar .selection-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid var(--color-black);
        border-radius: 8px;
        background: transparent;
        color: var(--color-white) !important;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .selection-bar .selection-btn:hover {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.6);
    }

    .selection-bar .selection-close {
        border: none;
        background: transparent;
        color: var(--color-white);
        padding: 4px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .selection-bar .selection-close:hover {
        background: rgba(255, 255, 255, 0.14);
    }

    /* Flyout menus (segment / reports / more) */
    .kw-flyout {
        position: absolute;
        top: 44px;
        left: 0;
        min-width: 280px;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.14);
        padding: 6px 0;
        display: none;
        z-index: 25;
    }

    .kw-flyout.visible {
        display: block;
    }

    .kw-flyout ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .kw-flyout li {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 16px;
        cursor: pointer;
        font-weight: 600;
        color: var(--color-first);
        transition: background-color 0.12s ease, color 0.12s ease;
        white-space: nowrap;
    }

    .kw-flyout li:hover {
        background: var(--bg-gray);
    }

    .kw-flyout li .kw-chevron {
        font-size: 14px;
        color: var(--color-dark);
    }

    .kw-flyout .kw-submenu {
        position: absolute;
        top: 0;
        right: -12px;
        transform: translate(100%, 0);
        min-width: 240px;
        background: var(--color-white);
        border: 1px solid var(--bg-gray2);
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.14);
        padding: 6px 0;
        display: none;
        z-index: 30;
    }

    .kw-flyout li:hover>.kw-submenu {
        display: block;
    }

    .kw-flyout-header {
        padding: 8px 16px 6px;
        font-size: 12px;
        font-weight: 500;
        color: #5f6368;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--bg-gray2);
        margin-bottom: 4px;
    }

    .kw-flyout li.active {
        background: #e8f0fe;
        color: var(--ga-blue);
    }

    .kw-flyout li.active:hover {
        background: #e8f0fe;
    }

    /* Fullscreen table */
    .keywords-page.fullscreen-mode {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100vw;
        height: 100vh;
        z-index: 9999;
        background: var(--color-white);
        overflow: hidden;
        padding: 0;
        margin: 0;
    }

    .keywords-page.fullscreen-mode .container-fluid {
        max-width: 100%;
        padding: 20px;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .keywords-page.fullscreen-mode .kw-table {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .keywords-page.fullscreen-mode .kw-table-wrapper {
        flex: 1;
        overflow: auto;
        min-height: 0;
    }

    .keywords-page.fullscreen-mode .kw-table-controls {
        flex-shrink: 0;
    }

    body.no-scroll {
        overflow: hidden;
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
        background: #fff;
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
        border-bottom: 1px solid #e0e0e0;
    }

    .columns-modal-title {
        font-size: 20px;
        font-weight: 500;
        color: #202124;
        margin: 0;
    }

    .columns-modal-close {
        background: none;
        border: none;
        font-size: 28px;
        color: #5f6368;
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
        background: #f1f3f4;
    }

    .columns-modal-body {
        display: flex;
        flex: 1;
        overflow: hidden;
        min-height: 400px;
    }

    .columns-modal-left {
        width: 50%;
        border-right: 1px solid #e0e0e0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .columns-search-wrapper {
        position: relative;
        padding: 16px;
        border-bottom: 1px solid #e0e0e0;
    }

    .columns-search-input {
        width: 100%;
        padding: 8px 32px 8px 12px;
        border: 1px solid #dadce0;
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
        color: #5f6368;
        font-size: 20px;
        pointer-events: none;
    }

    .columns-categories {
        flex: 1;
        overflow-y: auto;
        padding: 8px 0;
    }

    .columns-category {
        border-bottom: 1px solid #f1f3f4;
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
        background: #f8f9fa;
    }

    .columns-category-title {
        font-size: 14px;
        font-weight: 500;
        color: #202124;
    }

    .columns-category-chevron {
        color: #5f6368;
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
        background: #f8f9fa;
    }

    .column-select-indicator {
        width: 18px;
        height: 18px;
        border: 2px solid #dadce0;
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
        color: #202124;
        position: relative;
    }

    .columns-category-item .column-name::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 1px;
        border-bottom: 1px dashed #dadce0;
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
        color: #202124;
        margin: 0;
        padding: 20px 24px 8px;
    }

    .columns-drag-instruction {
        font-size: 13px;
        color: #5f6368;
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
        background: #f8f9fa;
    }

    .columns-your-item.draggable:hover {
        background: #f1f3f4;
    }

    .columns-your-item.dragging {
        opacity: 0.5;
    }

    .columns-lock-icon,
    .columns-drag-icon,
    .columns-remove-icon {
        font-size: 18px;
        color: #5f6368;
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
        background: #e8eaed;
        color: #202124;
    }

    .columns-your-item .column-name {
        flex: 1;
    }

    .columns-your-item .column-name::after {
        display: none;
    }

    .columns-modal-footer {
        border-top: 1px solid #e0e0e0;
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
        color: #202124;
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
        background: #ccc;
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
        background: white;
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
        color: #202124;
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
        background: #1557b0;
        box-shadow: 0 2px 4px rgba(26, 115, 232, 0.3);
    }

    .columns-btn-cancel {
        background: white;
        color: var(--ga-blue);
        border: 1px solid #dadce0;
    }

    .columns-btn-cancel:hover {
        background: #f8f9fa;
    }
</style>

<section class="main-section d-flex w-100 pb-5 audiences-page keywords-page">
    <div class="container-fluid webContent position-relative">
        <?php $pageTitle = 'Keywords';
        include("includes/date-range.php"); ?>

        <div class="row mb-4">
            <div class="col-12 mb-2">
                <div class="kw-tabs" id="kwTabs">
                    <?php foreach ($tabs as $idx => $tab): ?>
                        <button class="kw-tab <?= $idx === 0 ? 'active' : '' ?>"
                            data-tab="<?= htmlspecialchars($tab); ?>"><?= htmlspecialchars($tab); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-12">
                <div class="kw-card">
                    <div class="kw-chart-bar">
                        <div class="kw-metric">
                            <div class="kw-pill kw-metric-trigger" data-menu="primaryMetricMenu">
                                <span class="dot-blue"></span>
                                <span id="primaryLabel"><?= htmlspecialchars($primaryMetric); ?></span>
                                <span class="chevron">▼</span>
                            </div>
                            <div class="kw-menu" id="primaryMetricMenu"></div>
                        </div>
                        <div class="kw-metric">
                            <div class="kw-pill kw-metric-trigger" data-menu="secondaryMetricMenu">
                                <span class="dot-red"></span>
                                <span id="secondaryLabel"><?= htmlspecialchars($secondaryMetric); ?></span>
                                <span class="chevron">▼</span>
                            </div>
                            <div class="kw-menu" id="secondaryMetricMenu"></div>
                        </div>
                        <div class="kw-chart-type">
                            <button class="kw-icon-btn" title="Chart type" id="kwChartTypeTrigger">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" data-iconid="489020" data-svgname="Line chart">
                                    <path d="M3 16.5L9 10L13 16L21 6.5" stroke="#6c757d" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span id="kwChartTypeLabel">Chart type</span>
                            </button>
                            <div class="kw-chart-type-menu" id="kwChartTypeMenu">
                                <div class="kw-chart-type-option" data-type="time">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M3 16.5L9 10L13 16L21 6.5"></path>
                                    </svg>
                                    <span>Time series chart</span>
                                </div>
                                <div class="kw-chart-type-option disabled" data-type="stacked">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M3 17l6-6 4 6 8-10"></path>
                                    </svg>
                                    <span>Stacked time series chart</span>
                                </div>
                                <div class="kw-chart-type-option" data-type="summary">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <rect x="3" y="12" width="4" height="8"></rect>
                                        <rect x="10" y="8" width="4" height="12"></rect>
                                        <rect x="17" y="5" width="4" height="15"></rect>
                                    </svg>
                                    <span>Summary chart</span>
                                </div>
                            </div>
                        </div>
                        <button class="kw-icon-btn" title="Expand" id="kwExpandToggle">
                            <span id="kwExpandIcon">
                                <svg width="18" height="18" viewBox="0 0 512 512" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    data-iconid="486678" data-svgname="Full screeen">
                                    <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="drop" fill="#6c757d" transform="translate(64.000000, 64.000000)">
                                            <path
                                                d="M42.6666667,-4.26325641e-14 L-4.26325641e-14,-4.26325641e-14 L-4.26325641e-14,42.6666667 L-4.26325641e-14,128 L42.6666667,128 L42.6666667,42.6666667 L128,42.6666667 L128,-4.26325641e-14 L42.6666667,-4.26325641e-14 Z M42.6666667,256 L-4.26325641e-14,256 L-4.26325641e-14,341.333333 L-4.26325641e-14,384 L42.6666667,384 L128,384 L128,341.333333 L42.6666667,341.333333 L42.6666667,256 Z M256,-4.26325641e-14 L256,42.6666667 L341.333333,42.6666667 L341.333333,128 L384,128 L384,42.6666667 L384,-4.26325641e-14 L341.333333,-4.26325641e-14 L256,-4.26325641e-14 Z M341.333333,341.333333 L256,341.333333 L256,384 L341.333333,384 L384,384 L384,341.333333 L384,256 L341.333333,256 L341.333333,341.333333 Z"
                                                id="Combined-Shape">
                                            </path>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                            <span id="kwExpandLabel">Expand</span>
                        </button>
                        <div class="kw-chart-type">
                            <button class="kw-icon-btn " title="Adjust" id="kwAdjustToggle">
                                <svg fill="#6c757d" width="18" height="18" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg" data-iconid="487003"
                                    data-svgname="Adjustment h lg">
                                    <path
                                        d="M1,4A1,1,0,0,1,2,3H12a1,1,0,0,1,0,2H2A1,1,0,0,1,1,4ZM22,3H17V2a1,1,0,0,0-2,0V6a1,1,0,0,0,2,0V5h5a1,1,0,0,0,0-2ZM2,13H8a1,1,0,0,0,0-2H2a1,1,0,0,0,0,2Zm20-2H13V10a1,1,0,0,0-2,0v4a1,1,0,0,0,2,0V13h9a1,1,0,0,0,0-2ZM2,21H15a1,1,0,0,0,0-2H2a1,1,0,0,0,0,2Zm20-2H20V18a1,1,0,0,0-2,0v4a1,1,0,0,0,2,0V21h2a1,1,0,0,0,0-2Z">
                                    </path>
                                </svg>
                                <span id="kwAdjustLabel">Adjust</span>
                            </button>
                            <div class="kw-adjust-menu" id="kwAdjustMenu">
                                <div class="kw-adjust-option active" data-interval="daily">Daily</div>
                                <div class="kw-adjust-option disabled" data-interval="weekly">Weekly</div>
                                <div class="kw-adjust-option disabled" data-interval="monthly">Monthly</div>
                                <div class="kw-adjust-option disabled" data-interval="quarterly">Quarterly</div>
                                <div class="kw-adjust-option disabled" data-interval="yearly">Yearly</div>
                            </div>
                        </div>
                    </div>
                    <div id="kwChart"></div>
                </div>
            </div>
        </div>

        <div class="kw-table">
            <div class="kw-table-controls" id="keywords-toolbar-actions">
                <div class="position-relative">
                    <button class="filter-btn" title="Filter" id="filterToggle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                        <span class="filter-badge" style="display: none;">0</span>
                    </button>
                    <div class="kw-filter-menu" id="filterMenu">
                        <div class="kw-filter-header">
                            <h6>Keyword status</h6>
                            <button class="kw-filter-close" aria-label="Close filters">&times;</button>
                        </div>
                        <div class="kw-filter-search">
                            <input type="text" placeholder="Search filters" aria-label="Search filters">
                        </div>
                        <div class="kw-filter-section">
                            <div class="kw-filter-option active" data-filter="all">All</div>
                            <div class="kw-filter-option" data-filter="enabled">Enabled</div>
                            <div class="kw-filter-option" data-filter="enabled_paused">Enabled, Paused</div>
                        </div>
                        <div class="kw-filter-section">
                            <div class="kw-filter-section-title">Saved filters</div>
                            <div class="kw-filter-option" data-filter="saved_low_bid">Keywords below first page bid
                            </div>
                            <div class="kw-filter-option" data-filter="saved_low_traffic">Good quality but low traffic
                                keywords</div>
                        </div>
                    </div>
                </div>
                <div class="active-filters-container" id="activeFiltersContainer" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;"></div>
                <div class="position-relative">
                    <button class="add-filter-btn" id="kwAddFilterBtn">Add filter</button>
                    <div class="kw-filter-menu" id="kwAddFilterMenu" style="min-width:340px;">
                        <div class="px-3 pb-2 pt-2">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" placeholder="Search" aria-label="Search filters" id="kwAddFilterSearchInput" style="border-radius:4px 0 0 4px; border:1px solid var(--bg-gray2);">
                                <button class="btn btn-outline-secondary" type="button" style="border-radius:0 4px 4px 0; border-left:0; border-color:var(--bg-gray2);">
                                    <span class="material-icons" style="font-size:18px;">search</span>
                                </button>
                            </div>
                        </div>
                        <div style="font-size:13px; color:#888; padding:3px 18px 3px 18px;">Recent filters</div>
                        <ul class="list-unstyled m-0" id="kwRecentFiltersList">
                            <li class="filter-recent px-3 py-2" style="cursor:pointer;background:#f6f7fa;">Clicks not equals 990</li>
                        </ul>
                        <div style="height:1px; background:#ededed; margin:0px 0 0 0;"></div>
                        <div class="px-0 py-2" style="max-height:240px;overflow-y:auto;">
                            <ul class="list-unstyled mb-0" id="kwAllFilterList">
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="keyword">Keyword</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="ad_group">Ad group</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="status">Status</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="final_url">Final URL</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="trueview_cpv">TrueView avg. CPV</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="impressions">Impr.</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="interactions">Interact</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="interaction_rate">Interaction rate</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="avg_cost">Avg. cost</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="clicks">Clicks</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="cost">Cost</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="ctr">CTR</li>
                                <li class="px-3 py-2 filter-item" style="cursor:pointer;" data-filter="avg_cpc">Avg. CPC</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="icon-group">
                    <div class="dropdown kw-filter-search">
                        <button class="kw-icon-btn" title="Search" class="form-control dropdown-toggle"
                            placeholder="Search filters" id="filterSearchInput" data-bs-toggle="dropdown"
                            aria-expanded="false" autocomplete="off">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                            Search
                        </button>


                        <!-- The dropdown menu -->
                        <div class="dropdown-menu p-2 w-100">

                            <!-- Search bar inside dropdown -->
                            <input style=":placeholder{color:#fff;}" type="text" class="form-control mb-2"
                                id="dropdownSearch" placeholder="Search...">


                        </div>
                    </div>

                    <div class="position-relative">
                        <button title="Segment" class="kw-icon-btn" type="button" id="segmentToggle" aria-haspopup="true" aria-expanded="false">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="8" y1="6" x2="21" y2="6"></line>
                                <line x1="8" y1="12" x2="21" y2="12"></line>
                                <line x1="8" y1="18" x2="21" y2="18"></line>
                                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                                <line x1="3" y1="18" x2="3.01" y2="18"></line>
                            </svg>
                            Segment
                        </button>
                        <div class="kw-flyout" id="segmentMenu">
                            <div class="kw-flyout-header">Segment</div>
                            <ul>
                                <li class="segment-option" data-segment="none">
                                    None
                                </li>
                                <li class="has-submenu">
                                    Time
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>Day</li>
                                        <li>Week</li>
                                        <li>Month</li>
                                        <li>Quarter</li>
                                        <li>Year</li>
                                        <li>Day of the week</li>
                                    </ul>
                                </li>
                                <li class="segment-option" data-segment="click-type">
                                    Click type
                                </li>
                                <li class="has-submenu">
                                    Conversions
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>Conversion action</li>
                                        <li>Conversion category</li>
                                        <li>Conversion name</li>
                                    </ul>
                                </li>
                                <li class="segment-option" data-segment="device">
                                    Device
                                </li>
                                <li class="segment-option" data-segment="network">
                                    Network (with search partners)
                                </li>
                                <li class="segment-option" data-segment="top-vs-other">
                                    Top vs. Other
                                </li>
                                <li class="segment-option" data-segment="match-type">
                                    Search terms match type
                                </li>
                                <li class="segment-option" data-segment="ad-destination">
                                    Ad destination
                                </li>
                            </ul>
                        </div>
                        <script>
                        // Handle Segment menu show/hide and submenu
                        (function() {
                            const btn = document.getElementById('segmentToggle');
                            const menu = document.getElementById('segmentMenu');
                            let currentSegment = 'none';
                            
                            // Close flyout when clicking outside
                            document.addEventListener('click', function(e){
                                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                                    menu.classList.remove('visible');
                                    btn.setAttribute('aria-expanded', 'false');
                                }
                            });
                            
                            btn.addEventListener('click', function(e){
                                e.stopPropagation();
                                const isVisible = menu.classList.contains('visible');
                                document.querySelectorAll('.kw-flyout.visible').forEach(m => m.classList.remove('visible'));
                                menu.classList.toggle('visible', !isVisible);
                                btn.setAttribute('aria-expanded', String(!isVisible));
                            });
                            
                            // Submenu handling
                            menu.querySelectorAll('.has-submenu').forEach(item => {
                                item.addEventListener('mouseenter', function() {
                                    menu.querySelectorAll('.has-submenu .kw-submenu').forEach(sm => sm.style.display = 'none');
                                    const submenu = this.querySelector('.kw-submenu');
                                    if(submenu) submenu.style.display = 'block';
                                });
                                item.addEventListener('mouseleave', function() {
                                    const submenu = this.querySelector('.kw-submenu');
                                    if(submenu) submenu.style.display = 'none';
                                });
                            });
                            
                            // Handle segment option selection
                            menu.querySelectorAll('.segment-option').forEach(option => {
                                option.addEventListener('click', function(e) {
                                    e.stopPropagation();
                                    // Remove active state from all options
                                    menu.querySelectorAll('.segment-option').forEach(opt => opt.classList.remove('active'));
                                    // Add active state to clicked option
                                    this.classList.add('active');
                                    currentSegment = this.getAttribute('data-segment');
                                    // You can add additional logic here to apply the segment
                                });
                            });
                            
                            // Handle submenu item clicks
                            menu.querySelectorAll('.kw-submenu li').forEach(item => {
                                item.addEventListener('click', function(e) {
                                    e.stopPropagation();
                                    // Remove active state from all options
                                    menu.querySelectorAll('.segment-option').forEach(opt => opt.classList.remove('active'));
                                    // You can add additional logic here to apply the segment
                                });
                            });
                            
                            // Set initial active state
                            const noneOption = menu.querySelector('[data-segment="none"]');
                            if(noneOption) noneOption.classList.add('active');
                        })();
                        </script>
                    </div>

                    <button class="kw-icon-btn" title="Columns" id="kwColumnsBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="3" x2="9" y2="21"></line>
                            <line x1="15" y1="3" x2="15" y2="21"></line>
                        </svg>
                        Columns
                    </button>
                    <div class="position-relative">
                        <button class="kw-icon-btn" title="Reports" id="reportsToggle" type="button" aria-haspopup="true" aria-expanded="false">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="3" y1="9" x2="21" y2="9"></line>
                                <line x1="9" y1="21" x2="9" y2="9"></line>
                            </svg>
                            Reports
                        </button>
                        <div class="kw-flyout" id="reportsMenu" style="min-width:290px;">
                            <ul>
                                <li class="has-submenu">
                                    Performance summary 
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>Campaign performance</li>
                                        <li>Ad group performance</li>
                                        <li>Search keyword</li>
                                        <li>Audiences</li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    Goals and conversions 
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>All conv. actions</li>
                                        <li>Individual conv. events</li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    When and where ads showed
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>By time</li>
                                        <li>By location</li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    Ads and assets
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>By creative</li>
                                        <li>By extension</li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    Billing
                                    <span class="kw-chevron">&#8250;</span>
                                    <ul class="kw-submenu">
                                        <li>Invoices</li>
                                        <li>Transaction history</li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <script>
                        // Minimal JS to handle "Reports" menu show/hide and submenu
                        (function() {
                            const btn = document.getElementById('reportsToggle');
                            const menu = document.getElementById('reportsMenu');
                            // Close flyout when clicking outside
                            document.addEventListener('click', function(e){
                                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                                    menu.classList.remove('visible');
                                    btn.setAttribute('aria-expanded', 'false');
                                }
                            });
                            btn.addEventListener('click', function(e){
                                e.stopPropagation();
                                const isVisible = menu.classList.contains('visible');
                                document.querySelectorAll('.kw-flyout.visible').forEach(m => m.classList.remove('visible'));
                                menu.classList.toggle('visible', !isVisible);
                                btn.setAttribute('aria-expanded', String(!isVisible));
                            });
                            // Submenu handling
                            menu.querySelectorAll('.has-submenu').forEach(item => {
                                item.addEventListener('mouseenter', function() {
                                    menu.querySelectorAll('.has-submenu .kw-submenu').forEach(sm => sm.style.display = 'none');
                                    const submenu = this.querySelector('.kw-submenu');
                                    if(submenu) submenu.style.display = 'block';
                                });
                                item.addEventListener('mouseleave', function() {
                                    const submenu = this.querySelector('.kw-submenu');
                                    if(submenu) submenu.style.display = 'none';
                                });
                            });
                        })();
                        </script>
                        <div class="kw-flyout" id="reportsMenu"></div>
                    </div>
                    <button class="kw-icon-btn" title="Download">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Download
                    </button>
                    <button class="kw-icon-btn" title="Expand table" id="kwTableExpand">
                        <svg width="18" height="18" viewBox="0 0 512 512" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <g fill="currentColor" transform="translate(64.000000, 64.000000)">
                                <path
                                    d="M42.6666667,-4.26325641e-14 L-4.26325641e-14,-4.26325641e-14 L-4.26325641e-14,42.6666667 L-4.26325641e-14,128 L42.6666667,128 L42.6666667,42.6666667 L128,42.6666667 L128,-4.26325641e-14 L42.6666667,-4.26325641e-14 Z M42.6666667,256 L-4.26325641e-14,256 L-4.26325641e-14,341.333333 L-4.26325641e-14,384 L42.6666667,384 L128,384 L128,341.333333 L42.6666667,341.333333 L42.6666667,256 Z M256,-4.26325641e-14 L256,42.6666667 L341.333333,42.6666667 L341.333333,128 L384,128 L384,42.6666667 L384,-4.26325641e-14 L341.333333,-4.26325641e-14 L256,-4.26325641e-14 Z M341.333333,341.333333 L256,341.333333 L256,384 L341.333333,384 L384,384 L384,341.333333 L384,256 L341.333333,256 L341.333333,341.333333 Z">
                                </path>
                            </g>
                        </svg>
                        <span id="kwTableExpandText" style="margin-left:4px;">Expand</span>
                    </button>
                    <div class="position-relative">
                        <button class="kw-icon-btn" title="More" id="kwMoreToggle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="1"></circle>
                                <circle cx="19" cy="12" r="1"></circle>
                                <circle cx="5" cy="12" r="1"></circle>
                            </svg>
                            More
                        </button>
                        <div class="kw-flyout" id="kwMoreMenu"></div>
                    </div>
                </div>
            </div>
            <div class="selection-bar d-none" id="selectionBar">
                <div class="selection-left d-flex align-items-center gap-3">
                    <span class="selection-count" id="selectionText">All 0 selected</span>
                    <div class="dropdown">
                        <button class="selection-btn material-icons-light dropdown-toggle" id="selectionEdit"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-icons-light">edit</span>
                        </button>
                        <ul class="dropdown-menu shadow" aria-labelledby="selectionEdit"
                            style="min-width:230px; padding:0;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center gap-2 py-2"
                                    style="color:#d32f2f; font-weight:500;">
                                    <span class="material-icons" style="font-size:20px;">cancel</span>
                                    Remove
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="selection-right d-flex align-items-center gap-4">
                    <button class="selection-close d-flex align-items-center justify-content-center button-with-icon"
                        id="selectionClose" aria-label="Clear selection">
                        <span class="material-icons-light material-icons">close</span>
                    </button>
                </div>
            </div>
            <div class="kw-table-wrapper">
                <table id="keywordsTable" class="display table mb-0 align-middle table-sticky mdc-data-table__table">
                    <thead>
                        <tr>
                            <th style="width:40px;" class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="selectAllKeywords">
                                </div>
                            </th>
                            <th style="width:160px;" class="small sticky-col-2 sticky-col">Keyword</th>
                            <th id="idHeader" class="sortable sticky-col-3 sticky-col">ID <span class="sort-icon"
                                    id="idSortIcon">▼</span></th>
                            <th></th>
                            <th>Ad group</th>
                            <th>Status</th>
                            <th>Final URL</th>
                            <th>TrueView avg. CPV</th>
                            <th>Impr.</th>
                            <th>Interact <span class="sort-icon">▼</span></th>
                            <th>Interaction rate</th>
                            <th>Avg. cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-keyword="adfasdf" class="data-row" data-id="11">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select adfasdf">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">adfasdf</td>
                            <td class="sticky-col-3 sticky-col">11</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 1</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>-</td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr class="total-row" data-parent="adfasdf" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: adfasdf</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword2" class="data-row" data-id="10">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select marketing campaign">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">marketing campaign</td>
                            <td class="sticky-col-3 sticky-col">10</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 2</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page1</td>
                            <td>$0.15</td>
                            <td>1,250</td>
                            <td>45</td>
                            <td>3.6%</td>
                            <td>$18.75</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword2" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: marketing campaign</strong> <svg width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword3" class="data-row" data-id="9">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select digital advertising">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">digital advertising</td>
                            <td class="sticky-col-3 sticky-col">9</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 3</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page2</td>
                            <td>$0.22</td>
                            <td>2,100</td>
                            <td>78</td>
                            <td>3.7%</td>
                            <td>$46.20</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword3" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: digital advertising</strong> <svg width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword4" class="data-row" data-id="8">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select online marketing">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">online marketing</td>
                            <td class="sticky-col-3 sticky-col">8</td>
                            <td><span class="status-dot gray"></span></td>
                            <td><a href="#" class="link-blue">Ad group 1</a></td>
                            <td><a href="#" class="link-blue">Paused</a></td>
                            <td>https://example.com/page3</td>
                            <td>$0.18</td>
                            <td>890</td>
                            <td>32</td>
                            <td>3.6%</td>
                            <td>$16.02</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword4" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: online marketing</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword5" class="data-row" data-id="7">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select social media ads">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">social media ads</td>
                            <td class="sticky-col-3 sticky-col">7</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 4</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page4</td>
                            <td>$0.12</td>
                            <td>3,450</td>
                            <td>125</td>
                            <td>3.6%</td>
                            <td>$41.40</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword5" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: social media ads</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword6" class="data-row" data-id="6">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select content marketing">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">content marketing</td>
                            <td class="sticky-col-3 sticky-col">6</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 2</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page5</td>
                            <td>$0.25</td>
                            <td>1,680</td>
                            <td>62</td>
                            <td>3.7%</td>
                            <td>$42.00</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword6" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: content marketing</strong> <svg width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword7" class="data-row" data-id="5">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select brand awareness">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">brand awareness</td>
                            <td class="sticky-col-3 sticky-col">5</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 3</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page6</td>
                            <td>$0.19</td>
                            <td>2,340</td>
                            <td>88</td>
                            <td>3.8%</td>
                            <td>$44.46</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword7" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: brand awareness</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword8" class="data-row" data-id="4">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select lead generation">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">lead generation</td>
                            <td class="sticky-col-3 sticky-col">4</td>
                            <td><span class="status-dot gray"></span></td>
                            <td><a href="#" class="link-blue">Ad group 1</a></td>
                            <td><a href="#" class="link-blue">Paused</a></td>
                            <td>https://example.com/page7</td>
                            <td>$0.28</td>
                            <td>1,520</td>
                            <td>56</td>
                            <td>3.7%</td>
                            <td>$42.56</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword8" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: lead generation</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword9" class="data-row" data-id="3">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select video advertising">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">video advertising</td>
                            <td class="sticky-col-3 sticky-col">3</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 4</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page8</td>
                            <td>$0.16</td>
                            <td>2,890</td>
                            <td>104</td>
                            <td>3.6%</td>
                            <td>$46.24</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword9" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: video advertising</strong> <svg width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword10" class="data-row" data-id="2">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select search engine optimization">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">search engine optimization</td>
                            <td class="sticky-col-3 sticky-col">2</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 2</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page9</td>
                            <td>$0.21</td>
                            <td>1,950</td>
                            <td>72</td>
                            <td>3.7%</td>
                            <td>$40.95</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword10" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: search engine optimization</strong> <svg width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr data-keyword="keyword11" class="data-row" data-id="1">
                            <td class="text-center sticky-col-1 sticky-col">
                                <div class="form-check mb-0">
                                    <input class="form-check-input keyword-row-checkbox" type="checkbox"
                                        aria-label="Select pay per click">
                                </div>
                            </td>
                            <td class="sticky-col-2 sticky-col">pay per click</td>
                            <td class="sticky-col-3 sticky-col">1</td>
                            <td><span class="status-dot green"></span></td>
                            <td><a href="#" class="link-blue">Ad group 3</a></td>
                            <td><a href="#" class="link-blue">Eligible</a></td>
                            <td>https://example.com/page10</td>
                            <td>$0.14</td>
                            <td>3,120</td>
                            <td>115</td>
                            <td>3.7%</td>
                            <td>$43.68</td>
                        </tr>
                        <tr class="total-row" data-parent="keyword11" style="display: none;">
                            <td class="sticky-col-1 sticky-col"></td>
                            <td class="sticky-col-2 sticky-col"></td>
                            <td class="sticky-col-3 sticky-col"></td>
                            <td><span class="expand-icon" data-expanded="false">▼</span></td>
                            <td><strong>Total: pay per click</strong> <svg width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    style="margin-left: 4px; vertical-align: middle; opacity: 0.6;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>-</td>
                            <td>0</td>
                            <td>0</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="table-footer">
                <span id="tableInfo">1-1 of 1</span>
            </div>
        </div>
    </div>
</section>

<!-- Columns Modal Overlay -->
<div class="columns-modal-overlay" id="kwColumnsModalOverlay" style="display: none;">
    <div class="columns-modal-container">
        <div class="columns-modal-header">
            <h2 class="columns-modal-title">Modify columns for keywords</h2>
            <button class="columns-modal-close" id="kwColumnsModalClose">&times;</button>
        </div>
        <div class="columns-modal-body">
            <div class="columns-modal-left">
                <div class="columns-search-wrapper">
                    <input type="text" class="columns-search-input" id="kwColumnsSearchInput" placeholder="Search columns">
                    <span class="material-icons columns-search-icon">search</span>
                </div>
                <div class="columns-categories" id="kwColumnsCategories">
                    <div class="columns-category" data-category="recommended">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Recommended columns</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="clicks">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">Clicks</span>
                            </div>
                            <div class="columns-category-item" data-column="cost">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">Cost</span>
                            </div>
                            <div class="columns-category-item" data-column="ctr">
                                <div class="column-select-indicator selected"></div>
                                <span class="column-name">CTR</span>
                            </div>
                        </div>
                    </div>
                    <div class="columns-category" data-category="performance">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Performance</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="impressions">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Impr.</span>
                            </div>
                            <div class="columns-category-item" data-column="interactions">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Interact</span>
                            </div>
                            <div class="columns-category-item" data-column="interaction_rate">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Interaction rate</span>
                            </div>
                            <div class="columns-category-item" data-column="avg_cost">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Avg. cost</span>
                            </div>
                            <div class="columns-category-item" data-column="clicks">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Clicks</span>
                            </div>
                            <div class="columns-category-item" data-column="cost">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Cost</span>
                            </div>
                            <div class="columns-category-item" data-column="ctr">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">CTR</span>
                            </div>
                            <div class="columns-category-item" data-column="avg_cpc">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Avg. CPC</span>
                            </div>
                        </div>
                    </div>
                    <div class="columns-category" data-category="details">
                        <div class="columns-category-header">
                            <span class="columns-category-title">Details</span>
                            <span class="columns-category-chevron">›</span>
                        </div>
                        <div class="columns-category-items" style="display: none;">
                            <div class="columns-category-item" data-column="ad_group">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Ad group</span>
                            </div>
                            <div class="columns-category-item" data-column="status">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Status</span>
                            </div>
                            <div class="columns-category-item" data-column="final_url">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">Final URL</span>
                            </div>
                            <div class="columns-category-item" data-column="trueview_cpv">
                                <div class="column-select-indicator"></div>
                                <span class="column-name">TrueView avg. CPV</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="columns-modal-right">
                <h3 class="columns-your-columns-title">Your columns</h3>
                <p class="columns-drag-instruction">Drag and drop to reorder</p>
                <div class="columns-your-list" id="kwColumnsYourList">
                    <div class="columns-your-item locked" data-column="keyword">
                        <span class="material-icons columns-lock-icon">lock</span>
                        <span class="column-name">Keyword</span>
                    </div>
                    <div class="columns-your-item locked" data-column="id">
                        <span class="material-icons columns-lock-icon">lock</span>
                        <span class="column-name">ID</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="ad_group">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">Ad group</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="status">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">Status</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                    <div class="columns-your-item draggable" data-column="final_url">
                        <span class="material-icons columns-drag-icon">drag_handle</span>
                        <span class="column-name">Final URL</span>
                        <span class="material-icons columns-remove-icon">close</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="columns-modal-footer">
            <div class="columns-footer-left">
                <label class="columns-save-checkbox">
                    <input type="checkbox" id="kwColumnsSaveCheckbox">
                    <span>Save your column set (name required)</span>
                </label>
            </div>
            <div class="columns-footer-right">
                <label class="columns-toggle-switch">
                    <input type="checkbox" id="kwColumnsShowRecommended" checked>
                    <span class="columns-toggle-slider"></span>
                    <span class="columns-toggle-label">Show recommended columns in your tables</span>
                </label>
            </div>
            <div class="columns-footer-buttons">
                <button class="columns-btn columns-btn-apply" id="kwColumnsApplyBtn">Apply</button>
                <button class="columns-btn columns-btn-cancel" id="kwColumnsCancelBtn">Cancel</button>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('#kwTabs .kw-tab');
        tabs.forEach(tab => tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        }));

        const primaryLabel = document.getElementById('primaryLabel');
        const secondaryLabel = document.getElementById('secondaryLabel');
        const metricCategories = [
            {
                title: 'Performance',
                items: ['Clicks', 'Cost', 'Impr.', 'CTR', 'Interactions', 'Interaction rate', 'Engagements', 'Engagement rate', 'Avg. CPC', 'Avg. cost', 'Avg. CPE', 'Avg. CPM']
            },
            {
                title: 'Viewability',
                items: ['TrueView avg. CPV', 'TrueView views', 'TrueView view rate']
            },
            { title: 'Conversions', items: ['Conversions'] },
            { title: 'Attribution', items: [] },
            { title: 'Competitive metrics', items: ['Impr. (Abs. Top) %', 'Impr. (Top) %'] },
        ];

        const metricMenus = [
            { trigger: document.querySelector('[data-menu="primaryMetricMenu"]'), menu: document.getElementById('primaryMetricMenu'), label: primaryLabel, color: 'var(--color-third)' },
            { trigger: document.querySelector('[data-menu="secondaryMetricMenu"]'), menu: document.getElementById('secondaryMetricMenu'), label: secondaryLabel, color: 'var(--color-red)' },
        ];

        const idHeader = document.getElementById('idHeader');
        const idSortIcon = document.getElementById('idSortIcon');
        const filterToggle = document.getElementById('filterToggle');
        const filterMenu = document.getElementById('filterMenu');
        const kwChartTypeTrigger = document.getElementById('kwChartTypeTrigger');
        const kwChartTypeMenu = document.getElementById('kwChartTypeMenu');
        const kwChartTypeLabel = document.getElementById('kwChartTypeLabel');
        const kwExpandToggle = document.getElementById('kwExpandToggle');
        const kwExpandLabel = document.getElementById('kwExpandLabel');
        const kwAdjustToggle = document.getElementById('kwAdjustToggle');
        const kwAdjustMenu = document.getElementById('kwAdjustMenu');
        const kwAdjustLabel = document.getElementById('kwAdjustLabel');
        const kwCard = document.querySelector('.kw-card');
        let kwChartType = 'time';
        let kwAdjustInterval = 'daily';
        let kwExpanded = false;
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

        function closeMetricMenus(exceptId) {
            metricMenus.forEach(({ menu }) => {
                if (!exceptId || menu.id !== exceptId) {
                    menu.classList.remove('visible');
                }
            });
        }

        function buildMenu(menuEl, labelEl, dotColor) {
            menuEl.innerHTML = '';
            const searchWrap = document.createElement('div');
            searchWrap.className = 'kw-menu-search';
            searchWrap.innerHTML = `<input type="text" placeholder="Search" aria-label="Search metrics"><span class="material-icons" style="font-size:18px;">search</span>`;

            const columns = document.createElement('div');
            columns.className = 'kw-menu-columns';
            const catsCol = document.createElement('div');
            catsCol.className = 'kw-menu-cats';
            const itemsCol = document.createElement('div');
            itemsCol.className = 'kw-menu-items';

            columns.appendChild(catsCol);
            columns.appendChild(itemsCol);
            menuEl.appendChild(searchWrap);
            menuEl.appendChild(columns);

            const searchInput = searchWrap.querySelector('input');
            let activeCategory = metricCategories.find(cat => cat.items.length) || metricCategories[0];

            function renderCats() {
                catsCol.innerHTML = '';
                metricCategories.forEach(cat => {
                    const catEl = document.createElement('div');
                    catEl.className = 'kw-cat' + (cat === activeCategory ? ' active' : '');
                    catEl.innerHTML = `<span>${cat.title}</span><span class="material-icons" style="font-size:16px;">chevron_right</span>`;
                    catEl.addEventListener('mouseenter', () => {
                        activeCategory = cat;
                        renderCats();
                        renderItems();
                    });
                    catEl.addEventListener('click', () => {
                        activeCategory = cat;
                        renderCats();
                        renderItems();
                    });
                    catsCol.appendChild(catEl);
                });
            }

            function renderItems() {
                const term = searchInput.value.trim().toLowerCase();
                itemsCol.innerHTML = '';
                const data = term
                    ? metricCategories.flatMap(cat => cat.items.map(item => ({ item, cat })))
                    : activeCategory.items.map(item => ({ item, cat: activeCategory }));

                const filtered = term
                    ? data.filter(({ item }) => item.toLowerCase().includes(term))
                    : data;

                filtered.forEach(({ item, cat }) => {
                    const row = document.createElement('div');
                    row.className = 'kw-menu-item';
                    row.dataset.metric = item;
                    row.innerHTML = `<span class="kw-dot" style="background:${dotColor};"></span><span>${item}</span>${term ? `<span class="kw-meta">${cat.title}</span>` : ''}`;
                    row.addEventListener('click', () => {
                        labelEl.textContent = item;
                        closeMetricMenus();
                    });
                    itemsCol.appendChild(row);
                });

                if (!filtered.length) {
                    const empty = document.createElement('div');
                    empty.className = 'kw-menu-item';
                    empty.style.cursor = 'default';
                    empty.innerHTML = '<span style="color: var(--color-dark);">No metrics found</span>';
                    itemsCol.appendChild(empty);
                }
            }

            searchInput.addEventListener('input', renderItems);
            menuEl.addEventListener('click', e => e.stopPropagation());

            renderCats();
            renderItems();
        }

        metricMenus.forEach(({ trigger, menu, label, color }) => {
            if (trigger && menu) {
                buildMenu(menu, label, color);
                trigger.addEventListener('click', e => {
                    e.stopPropagation();
                    const isOpen = menu.classList.contains('visible');
                    closeMetricMenus(menu.id);
                    menu.classList.toggle('visible', !isOpen);
                    const input = menu.querySelector('input');
                    if (!isOpen && input) {
                        input.value = '';
                        filterMenu(menu, '');
                        input.focus();
                    }
                });
            }
        });

        document.addEventListener('click', () => closeMetricMenus());

        const chartOptions = {
            chart: { type: 'line', height: 240, toolbar: { show: false } },
            series: [{
                name: 'Clicks',
                data: <?= json_encode($chartData['series']); ?>,
            }],
            xaxis: {
                categories: <?= json_encode($chartData['labels']); ?>,
                labels: { style: { colors: [<?= implode(',', array_fill(0, count($chartData['labels']), "'var(--color-dark)'")); ?>] } }
            },
            yaxis: {
                labels: { formatter: val => Math.round(val).toLocaleString() }
            },
            stroke: { width: 3, colors: ['var(--color-third)'] },
            markers: { size: 4, colors: ['var(--color-white)'], strokeColors: ['var(--color-third)'], strokeWidth: 2 },
            grid: {
                borderColor: 'var(--bg-gray2)',
                strokeDashArray: 0,
                xaxis: { lines: { show: false } }
            },
            tooltip: {
                enabled: true,
                shared: true,
                intersect: false,
                followCursor: true,
                x: {
                    show: true,
                    format: 'MMM d, yyyy'
                },
                y: {
                    formatter: function (val, { seriesIndex, dataPointIndex, w }) {
                        return val.toLocaleString();
                    },
                    title: {
                        formatter: function (seriesName) {
                            return seriesName + ':';
                        }
                    }
                },
                style: {
                    fontSize: '13px',
                    fontFamily: 'inherit'
                },
                theme: 'light',
                custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                    const date = w.globals.categoryLabels[dataPointIndex];
                    const value = series[seriesIndex][dataPointIndex];
                    const seriesName = w.globals.seriesNames[seriesIndex];

                    return `
                        <div style="padding: 8px 12px; background: #fff; border: 1px solid #dadce0; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 160px;">
                            <div style="font-size: 12px; color: #5f6368; margin-bottom: 6px; font-weight: 500;">
                                ${date}
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 10px; height: 10px; border-radius: 50%; background: var(--color-third);"></div>
                                <div style="font-size: 14px; color: #202124; font-weight: 600;">
                                    ${seriesName}: <span style="color: var(--color-third);">${value.toLocaleString()}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }
            },
            dataLabels: { enabled: false }
        };
        const chart = new ApexCharts(document.querySelector("#kwChart"), chartOptions);
        chart.render();

        // Initialize DataTable and selection state
        let kwStatusFilter = 'enabled_paused';
        const $selectAll = $('#selectAllKeywords');
        let $rowCheckboxes = $('.keyword-row-checkbox');
        const $selectionBar = $('#selectionBar');
        const $selectionText = $('#selectionText');
        const $toolbarActions = $('#keywords-toolbar-actions');

        function updateSelectionState() {
            const checked = $rowCheckboxes.filter(':checked');
            const total = $rowCheckboxes.length;
            $selectAll.prop('checked', checked.length === total && total > 0);
            $selectAll.prop('indeterminate', checked.length > 0 && checked.length < total);
            $selectionText.text("All " + checked.length + " selected");
            $selectionBar.toggleClass('d-none', checked.length === 0);
            $toolbarActions.toggleClass('d-none', checked.length > 0);
            $('.keyword-row-checkbox').each(function () {
                $(this).closest('tr.data-row').toggleClass('row-selected', $(this).is(':checked'));
            });
        }

        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            const statusText = (data[5] || '').toLowerCase();
            if (kwStatusFilter === 'all') return true;
            if (kwStatusFilter === 'enabled') return statusText.includes('eligible');
            if (kwStatusFilter === 'enabled_paused') return statusText.includes('eligible') || statusText.includes('paused');
            return true;
        });

        const keywordsTable = $('#keywordsTable').DataTable({
            searching: false,
            paging: true,
            info: false,
            lengthChange: false,
            ordering: true,
            order: [[2, 'desc']],
            pageLength: 10,
            autoWidth: false,
            dom: "t",
            columnDefs: [
                { orderable: false, targets: [0, 3] },
                { className: "text-center", targets: [0, 3] },
                { className: "text-end", targets: [8, 9, 10, 11] },
                // Make column 0 and 1 sticky
                { targets: 0, createdCell: function (td) { $(td).addClass('sticky-col-1 sticky-col'); } },
                { targets: 1, createdCell: function (td) { $(td).addClass('sticky-col-2 sticky-col'); } },
                { targets: 2, createdCell: function (td) { $(td).addClass('sticky-col-3 sticky-col'); } }
            ],
            language: {
                info: "_START_ - _END_ of _TOTAL_",
                paginate: {
                    previous: "<i class='material-icons'>chevron_left</i>",
                    next: "<i class='material-icons'>chevron_right</i>"
                }
            },
            createdRow: function (row, data, dataIndex) {
                if ($(row).hasClass('total-row')) {
                    $(row).addClass('dtr-control').attr('role', 'row');
                    return;
                }
            },
            rowCallback: function (row, data) {
                if ($(row).hasClass('total-row')) {
                    return;
                }
            },
            drawCallback: function () {
                const api = this.api();
                const info = api.page.info();
                const start = info.start + 1;
                const end = Math.min(info.start + info.length, info.recordsTotal);
                const total = info.recordsTotal;
                document.getElementById('tableInfo').textContent = `${start}-${end} of ${total}`;
                updateIdSortIcon(api);
                attachRowHandlers();
                // Reinitialize checkbox handlers after draw
                $rowCheckboxes = $('.keyword-row-checkbox');
                updateSelectionState();
            }
        });

        // Select all functionality
        $selectAll.on('change', function () {
            var checked = $(this).is(':checked');
            $rowCheckboxes.prop('checked', checked);
            updateSelectionState();
        });

        $(document).on('change', '.keyword-row-checkbox', function () {
            updateSelectionState();
        });

        $('#selectionClose').on('click', function () {
            $rowCheckboxes.prop('checked', false);
            $selectAll.prop('checked', false);
            updateSelectionState();
        });

        // Initial update
        updateSelectionState();

        function updateIdSortIcon(api = keywordsTable) {
            if (!api) return;
            const order = api.order();
            const dir = order.length && order[0][0] === 2 ? order[0][1] : 'desc';
            if (dir === 'asc') {
                idSortIcon.textContent = '▲';
                idSortIcon.classList.add('active');
            } else {
                idSortIcon.textContent = '▼';
                idSortIcon.classList.add('active');
            }
        }

        idHeader.addEventListener('click', () => {
            const order = keywordsTable.order();
            const dir = order.length && order[0][0] === 2 && order[0][1] === 'desc' ? 'asc' : 'desc';
            keywordsTable.order([2, dir]).draw();
        });

        // Filter Toggle: Opens add filter menu
        filterToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            // Close other menus
            filterMenu.classList.remove('visible');
            document.querySelectorAll('.kw-filter-menu').forEach(el => {
                if (el.id !== 'kwAddFilterMenu') el.classList.remove('visible');
            });
            
            // Toggle add filter menu
            const kwAddFilterMenu = document.getElementById('kwAddFilterMenu');
            if (kwAddFilterMenu) {
                const isOpen = kwAddFilterMenu.classList.contains('visible');
                kwAddFilterMenu.classList.toggle('visible', !isOpen);
                
                // Clear search and show all filters when opening
                const kwAddFilterSearchInput = document.getElementById('kwAddFilterSearchInput');
                if (kwAddFilterSearchInput) {
                    kwAddFilterSearchInput.value = '';
                    const kwAllFilterList = document.getElementById('kwAllFilterList');
                    if (kwAllFilterList) {
                        kwAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                            item.style.display = '';
                        });
                    }
                }
                
                // Focus search input
                setTimeout(() => {
                    if (kwAddFilterSearchInput) {
                        kwAddFilterSearchInput.focus();
                    }
                }, 100);
            }
        });

        if (kwChartTypeTrigger && kwChartTypeMenu) {
            kwChartTypeTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = kwChartTypeMenu.classList.contains('visible');
                document.querySelectorAll('.kw-chart-type-menu').forEach(m => m.classList.remove('visible'));
                kwChartTypeMenu.classList.toggle('visible', !isOpen);
            });

            kwChartTypeMenu.querySelectorAll('.kw-chart-type-option').forEach(option => {
                if (option.classList.contains('disabled')) return;
                option.addEventListener('click', (e) => {
                    e.stopPropagation();
                    kwChartType = option.dataset.type;
                    kwChartTypeLabel.textContent = option.querySelector('span').textContent;
                    kwChartTypeMenu.classList.remove('visible');
                });
            });
        }

        if (kwAdjustToggle && kwAdjustMenu) {
            kwAdjustToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = kwAdjustMenu.classList.contains('visible');
                document.querySelectorAll('.kw-adjust-menu').forEach(m => m.classList.remove('visible'));
                kwAdjustMenu.classList.toggle('visible', !isOpen);
            });

            kwAdjustMenu.querySelectorAll('.kw-adjust-option').forEach(option => {
                if (option.classList.contains('disabled')) return;
                option.addEventListener('click', (e) => {
                    e.stopPropagation();
                    kwAdjustInterval = option.dataset.interval;
                    kwAdjustMenu.querySelectorAll('.kw-adjust-option').forEach(o => o.classList.remove('active'));
                    option.classList.add('active');
                    kwAdjustLabel.textContent = option.textContent.trim();
                    kwAdjustMenu.classList.remove('visible');
                });
            });
        }

        if (kwCard && kwExpandToggle && typeof chart !== 'undefined') {
            kwExpandToggle.addEventListener('click', () => {
                kwExpanded = !kwExpanded;
                kwCard.classList.toggle('expanded', kwExpanded);
                if (kwExpandLabel) kwExpandLabel.textContent = kwExpanded ? 'Collapse' : 'Expand';
                const iconTarget = document.getElementById('kwExpandIcon');
                if (iconTarget) {
                    iconTarget.innerHTML = kwExpanded ? collapseIconSvg : expandIconSvg;
                }
                chart.updateOptions({ chart: { height: kwExpanded ? 420 : 240 } });
            });
        }

        // Add Filter dropdown functionality
        const kwAddFilterBtn = document.getElementById('kwAddFilterBtn');
        const kwAddFilterMenu = document.getElementById('kwAddFilterMenu');
        const kwAddFilterSearchInput = document.getElementById('kwAddFilterSearchInput');
        const kwAllFilterList = document.getElementById('kwAllFilterList');
        const kwRecentFiltersList = document.getElementById('kwRecentFiltersList');
        
        if (kwAddFilterBtn && kwAddFilterMenu) {
            kwAddFilterBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = kwAddFilterMenu.classList.contains('visible');
                // Close other menus
                filterMenu.classList.remove('visible');
                document.querySelectorAll('.kw-filter-menu').forEach(el => {
                    if (el.id !== 'kwAddFilterMenu') el.classList.remove('visible');
                });
                kwAddFilterMenu.classList.toggle('visible', !isOpen);
                
                // Clear search and show all filters when opening
                if (kwAddFilterSearchInput) {
                    kwAddFilterSearchInput.value = '';
                    if (kwAllFilterList) {
                        kwAllFilterList.querySelectorAll('.filter-item').forEach(item => {
                            item.style.display = '';
                        });
                    }
                }
                
                // Focus search input
                setTimeout(() => {
                    if (kwAddFilterSearchInput) {
                        kwAddFilterSearchInput.focus();
                    }
                }, 100);
            });
        }
        
        // Search functionality for add filter list
        if (kwAddFilterSearchInput && kwAllFilterList) {
            kwAddFilterSearchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const filterItems = kwAllFilterList.querySelectorAll('.filter-item');
                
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
        const filterBadge = document.querySelector('.filter-badge');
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
        
        if (kwAllFilterList) {
            kwAllFilterList.addEventListener('click', function(e) {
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
                    if (kwRecentFiltersList) {
                        const recentItems = kwRecentFiltersList.querySelectorAll('.filter-recent');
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
                            kwRecentFiltersList.insertBefore(newRecent, kwRecentFiltersList.firstChild);
                            
                            // Limit to 5 recent filters
                            while (kwRecentFiltersList.children.length > 5) {
                                kwRecentFiltersList.removeChild(kwRecentFiltersList.lastChild);
                            }
                        }
                    }
                    
                    // Close dropdown
                    if (kwAddFilterMenu) {
                        kwAddFilterMenu.classList.remove('visible');
                    }
                    
                    // Here you would apply the filter
                    console.log('Filter selected:', filterName, filterText);
                }
            });
        }
        
        // Handle recent filter click
        if (kwRecentFiltersList) {
            kwRecentFiltersList.addEventListener('click', function(e) {
                const recentItem = e.target.closest('.filter-recent');
                if (recentItem) {
                    const filterText = recentItem.textContent.trim();
                    
                    // Try to find the filter name from the text
                    const filterItem = Array.from(kwAllFilterList.querySelectorAll('.filter-item')).find(item => 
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
                    if (kwAddFilterMenu) {
                        kwAddFilterMenu.classList.remove('visible');
                    }
                    
                    // Apply the recent filter
                    console.log('Recent filter selected:', filterText);
                }
            });
        }
        
        // Prevent closing when clicking inside add filter menu
        if (kwAddFilterMenu) {
            kwAddFilterMenu.addEventListener('click', e => e.stopPropagation());
        }

        document.addEventListener('click', (e) => {
            // Don't close menus if clicking inside filter dropdown
            if (e.target.closest('.kw-filter-menu')) {
                return;
            }
            filterMenu.classList.remove('visible');
            if (kwAddFilterMenu) kwAddFilterMenu.classList.remove('visible');
            closeMetricMenus();
            if (kwChartTypeMenu) kwChartTypeMenu.classList.remove('visible');
            if (kwAdjustMenu) kwAdjustMenu.classList.remove('visible');
        });

        filterMenu.addEventListener('click', e => e.stopPropagation());
        if (kwAdjustMenu) kwAdjustMenu.addEventListener('click', e => e.stopPropagation());
        const filterClose = filterMenu.querySelector('.kw-filter-close');
        if (filterClose) {
            filterClose.addEventListener('click', () => filterMenu.classList.remove('visible'));
        }
        filterMenu.querySelectorAll('.kw-filter-option').forEach(opt => {
            opt.addEventListener('click', () => {
                const filterVal = opt.dataset.filter;
                if (!filterVal) return;
                kwStatusFilter = filterVal === 'saved_low_bid' || filterVal === 'saved_low_traffic' ? kwStatusFilter : filterVal;
                filterMenu.querySelectorAll('.kw-filter-option').forEach(o => o.classList.remove('active'));
                opt.classList.add('active');
                // Status pill removed - filter selection still works for table filtering
                keywordsTable.draw();
                filterMenu.classList.remove('visible');
            });
        });

        // Function to attach row handlers
        function attachRowHandlers() {
            // Expandable rows functionality
            $('#keywordsTable tbody').off('click', '.expand-icon').on('click', '.expand-icon', function (e) {
                e.stopPropagation();
                const $icon = $(this);
                const $row = $icon.closest('tr.total-row');
                const isExpanded = $icon.data('expanded') === true;

                if (isExpanded) {
                    // Collapse
                    $row.slideUp();
                    $icon.text('▼').data('expanded', false);
                } else {
                    // Expand
                    $row.slideDown();
                    $icon.text('▲').data('expanded', true);
                }
            });

            // Make data rows expandable on click (excluding checkboxes and links)
            $('#keywordsTable tbody').off('click', 'tr.data-row').on('click', 'tr.data-row', function (e) {
                if ($(e.target).is('input, a, .expand-icon, .form-check-input')) return;

                const $row = $(this);
                const keyword = $row.data('keyword');
                if (!keyword) return;

                // Find the next total row with matching parent
                let $totalRow = null;
                $row.nextAll('tr').each(function () {
                    if ($(this).hasClass('total-row') && $(this).data('parent') === keyword) {
                        $totalRow = $(this);
                        return false; // break
                    }
                    if ($(this).hasClass('data-row')) {
                        return false; // break - reached next data row
                    }
                });

                if ($totalRow && $totalRow.length) {
                    const $icon = $totalRow.find('.expand-icon');
                    const isExpanded = $icon.data('expanded') === true;

                    if (isExpanded) {
                        $totalRow.slideUp();
                        $icon.text('▼').data('expanded', false);
                    } else {
                        $totalRow.slideDown();
                        $icon.text('▲').data('expanded', true);
                    }
                }
            });
        }

        // Attach handlers initially
        attachRowHandlers();
        updateIdSortIcon();

        // Expand/Collapse fullscreen functionality for table
        const kwTableExpandBtn = document.getElementById('kwTableExpand');
        const kwTableExpandText = document.getElementById('kwTableExpandText');
        let isTableFullscreen = false;
        const expandTableIconSvg = `
            <svg width="18" height="18" viewBox="0 0 512 512" version="1.1"
                xmlns="http://www.w3.org/2000/svg">
                <g fill="currentColor" transform="translate(64.000000, 64.000000)">
                    <path
                        d="M42.6666667,-4.26325641e-14 L-4.26325641e-14,-4.26325641e-14 L-4.26325641e-14,42.6666667 L-4.26325641e-14,128 L42.6666667,128 L42.6666667,42.6666667 L128,42.6666667 L128,-4.26325641e-14 L42.6666667,-4.26325641e-14 Z M42.6666667,256 L-4.26325641e-14,256 L-4.26325641e-14,341.333333 L-4.26325641e-14,384 L42.6666667,384 L128,384 L128,341.333333 L42.6666667,341.333333 L42.6666667,256 Z M256,-4.26325641e-14 L256,42.6666667 L341.333333,42.6666667 L341.333333,128 L384,128 L384,42.6666667 L384,-4.26325641e-14 L341.333333,-4.26325641e-14 L256,-4.26325641e-14 Z M341.333333,341.333333 L256,341.333333 L256,384 L341.333333,384 L384,384 L384,341.333333 L384,256 L341.333333,256 L341.333333,341.333333 Z">
                    </path>
                </g>
            </svg>`;
        const collapseTableIconSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                <path fill="currentColor" fill-rule="evenodd"
                    d="M18.028 9.964a.75.75 0 0 0-.75-.75h-2.492V6.722a.75.75 0 0 0-1.5 0v3.242c0 .415.335.75.75.75h3.242a.75.75 0 0 0 .75-.75m-3.992 8.064a.75.75 0 0 0 .75-.75v-2.493h2.492a.75.75 0 0 0 0-1.5h-3.242a.75.75 0 0 0-.75.75v3.243c0 .414.335.75.75.75m-4.072 0a.75.75 0 0 1-.75-.75v-2.493H6.722a.75.75 0 0 1 0-1.5h3.242a.75.75 0 0 1 .75.75v3.243a.75.75 0 0 1-.75.75M5.972 9.964a.75.75 0 0 1 .75-.75h2.492V6.722a.75.75 0 0 1 1.5 0v3.242a.75.75 0 0 1-.75.75H6.722a.75.75 0 0 1-.75-.75"
                    clip-rule="evenodd" />
            </svg>`;

        if (kwTableExpandBtn) {
            kwTableExpandBtn.addEventListener('click', function () {
                const keywordsPage = document.querySelector('.keywords-page');
                const body = document.body;
                const iconContainer = kwTableExpandBtn.querySelector('svg').parentElement || kwTableExpandBtn;

                if (!isTableFullscreen) {
                    // Enter fullscreen
                    keywordsPage.classList.add('fullscreen-mode');
                    body.classList.add('no-scroll');
                    isTableFullscreen = true;

                    // Update icon
                    const svg = kwTableExpandBtn.querySelector('svg');
                    if (svg) {
                        svg.outerHTML = collapseTableIconSvg;
                    }

                    // Update text
                    if (kwTableExpandText) {
                        kwTableExpandText.textContent = 'Collapse';
                    }

                    // Adjust DataTable columns after a short delay
                    setTimeout(() => {
                        if (keywordsTable && keywordsTable.columns) {
                            keywordsTable.columns.adjust();
                        }
                    }, 100);
                } else {
                    // Exit fullscreen
                    keywordsPage.classList.remove('fullscreen-mode');
                    body.classList.remove('no-scroll');
                    isTableFullscreen = false;

                    // Update icon
                    const svg = kwTableExpandBtn.querySelector('svg');
                    if (svg) {
                        svg.outerHTML = expandTableIconSvg;
                    }

                    // Update text
                    if (kwTableExpandText) {
                        kwTableExpandText.textContent = 'Expand';
                    }

                    // Adjust DataTable columns after a short delay
                    setTimeout(() => {
                        if (keywordsTable && keywordsTable.columns) {
                            keywordsTable.columns.adjust();
                        }
                    }, 100);
                }
            });
        }

        // Columns Modal Functionality
        const kwColumnsModalOverlay = document.getElementById('kwColumnsModalOverlay');
        const kwColumnsBtn = document.getElementById('kwColumnsBtn');
        const kwColumnsModalClose = document.getElementById('kwColumnsModalClose');
        const kwColumnsApplyBtn = document.getElementById('kwColumnsApplyBtn');
        const kwColumnsCancelBtn = document.getElementById('kwColumnsCancelBtn');
        const kwColumnsYourList = document.getElementById('kwColumnsYourList');
        const kwColumnsSearchInput = document.getElementById('kwColumnsSearchInput');
        const kwColumnsCategories = document.getElementById('kwColumnsCategories');

        // Column data structure for keywords
        const kwColumnDefinitions = {
            'keyword': { name: 'Keyword', locked: true },
            'id': { name: 'ID', locked: true },
            'ad_group': { name: 'Ad group', locked: false },
            'status': { name: 'Status', locked: false },
            'final_url': { name: 'Final URL', locked: false },
            'trueview_cpv': { name: 'TrueView avg. CPV', locked: false },
            'impressions': { name: 'Impr.', locked: false },
            'interactions': { name: 'Interact', locked: false },
            'interaction_rate': { name: 'Interaction rate', locked: false },
            'avg_cost': { name: 'Avg. cost', locked: false },
            'clicks': { name: 'Clicks', locked: false },
            'cost': { name: 'Cost', locked: false },
            'ctr': { name: 'CTR', locked: false },
            'avg_cpc': { name: 'Avg. CPC', locked: false }
        };

        // Current selected columns order
        let kwSelectedColumns = ['keyword', 'id', 'ad_group', 'status', 'final_url'];

        // Open modal
        if (kwColumnsBtn) {
            kwColumnsBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                kwColumnsModalOverlay.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                updateKwColumnIndicators();
            });
        }

        // Close modal
        function closeKwColumnsModal() {
            kwColumnsModalOverlay.style.display = 'none';
            document.body.style.overflow = '';
        }

        if (kwColumnsModalClose) {
            kwColumnsModalClose.addEventListener('click', closeKwColumnsModal);
        }

        if (kwColumnsCancelBtn) {
            kwColumnsCancelBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeKwColumnsModal();
            });
        }

        // Close on overlay click
        if (kwColumnsModalOverlay) {
            kwColumnsModalOverlay.addEventListener('click', function(e) {
                if (e.target === kwColumnsModalOverlay) {
                    closeKwColumnsModal();
                }
            });
        }

        // Expand/Collapse categories
        if (kwColumnsCategories) {
            const kwCategoryHeaders = kwColumnsCategories.querySelectorAll('.columns-category-header');
            kwCategoryHeaders.forEach(header => {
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
        }

        // Search functionality
        if (kwColumnsSearchInput) {
            kwColumnsSearchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const categoryItems = document.querySelectorAll('#kwColumnsCategories .columns-category-item');
                
                categoryItems.forEach(item => {
                    const columnName = item.querySelector('.column-name').textContent.toLowerCase();
                    const category = item.closest('.columns-category');
                    
                    if (searchTerm === '') {
                        item.style.display = 'flex';
                    } else {
                        if (columnName.includes(searchTerm)) {
                            item.style.display = 'flex';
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
        if (kwColumnsCategories) {
            kwColumnsCategories.querySelectorAll('.columns-category-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    if (e.target.closest('.column-select-indicator')) {
                        const columnId = this.dataset.column;
                        const indicator = this.querySelector('.column-select-indicator');
                        const isSelected = indicator.classList.contains('selected');
                        
                        if (isSelected) {
                            removeKwColumn(columnId);
                        } else {
                            addKwColumn(columnId);
                        }
                    }
                });
            });
        }

        function addKwColumn(columnId) {
            if (kwSelectedColumns.includes(columnId)) return;
            
            kwSelectedColumns.push(columnId);
            updateKwYourColumnsList();
            updateKwColumnIndicators();
        }

        function removeKwColumn(columnId) {
            const columnDef = kwColumnDefinitions[columnId];
            if (columnDef && columnDef.locked) return;
            
            kwSelectedColumns = kwSelectedColumns.filter(id => id !== columnId);
            updateKwYourColumnsList();
            updateKwColumnIndicators();
        }

        function updateKwYourColumnsList() {
            if (!kwColumnsYourList) return;
            
            kwColumnsYourList.innerHTML = '';
            
            kwSelectedColumns.forEach(columnId => {
                const columnDef = kwColumnDefinitions[columnId];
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
                    
                    item.addEventListener('dragstart', handleKwDragStart);
                    item.addEventListener('dragover', handleKwDragOver);
                    item.addEventListener('dragend', handleKwDragEnd);
                    
                    const removeIcon = item.querySelector('.columns-remove-icon');
                    removeIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                        removeKwColumn(columnId);
                    });
                }
                
                kwColumnsYourList.appendChild(item);
            });
        }

        // Drag and Drop functionality
        let kwDraggedElement = null;

        function handleKwDragStart(e) {
            kwDraggedElement = this;
            this.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/html', this.innerHTML);
        }

        function handleKwDragOver(e) {
            if (e.preventDefault) {
                e.preventDefault();
            }
            
            if (this === kwDraggedElement || this.classList.contains('locked')) {
                return false;
            }
            
            e.dataTransfer.dropEffect = 'move';
            return false;
        }

        function handleKwDragEnd(e) {
            this.classList.remove('dragging');
        }

        // Add dragover and drop to the list container
        if (kwColumnsYourList) {
            kwColumnsYourList.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                
                if (!kwDraggedElement) return;
                
                const afterElement = getKwDragAfterElement(kwColumnsYourList, e.clientY);
                if (afterElement == null) {
                    kwColumnsYourList.appendChild(kwDraggedElement);
                } else {
                    kwColumnsYourList.insertBefore(kwDraggedElement, afterElement);
                }
            });
            
            kwColumnsYourList.addEventListener('drop', function(e) {
                e.preventDefault();
                if (kwDraggedElement) {
                    const newOrder = Array.from(kwColumnsYourList.querySelectorAll('.columns-your-item'))
                        .map(item => item.dataset.column);
                    kwSelectedColumns = newOrder;
                }
            });
        }

        function getKwDragAfterElement(container, y) {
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

        function updateKwColumnIndicators() {
            if (!kwColumnsCategories) return;
            
            kwColumnsCategories.querySelectorAll('.columns-category-item').forEach(item => {
                const columnId = item.dataset.column;
                const indicator = item.querySelector('.column-select-indicator');
                
                if (kwSelectedColumns.includes(columnId)) {
                    indicator.classList.add('selected');
                } else {
                    indicator.classList.remove('selected');
                }
            });
        }

        // Apply button
        if (kwColumnsApplyBtn) {
            kwColumnsApplyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                localStorage.setItem('keywordsColumns', JSON.stringify(kwSelectedColumns));
                
                const showRecommended = document.getElementById('kwColumnsShowRecommended').checked;
                localStorage.setItem('keywordsShowRecommended', showRecommended);
                
                console.log('Applied columns:', kwSelectedColumns);
                
                closeKwColumnsModal();
            });
        }

        // Load saved column configuration
        function loadKwSavedColumns() {
            const saved = localStorage.getItem('keywordsColumns');
            if (saved) {
                try {
                    const savedColumns = JSON.parse(saved);
                    if (Array.isArray(savedColumns) && savedColumns.length > 0) {
                        kwSelectedColumns = savedColumns;
                        updateKwYourColumnsList();
                        updateKwColumnIndicators();
                    }
                } catch (e) {
                    console.error('Error loading saved columns:', e);
                }
            }
            
            const showRecommended = localStorage.getItem('keywordsShowRecommended');
            if (showRecommended !== null) {
                const checkbox = document.getElementById('kwColumnsShowRecommended');
                if (checkbox) {
                    checkbox.checked = showRecommended === 'true';
                }
            }
        }

        // Initialize on page load
        loadKwSavedColumns();
    });
</script>