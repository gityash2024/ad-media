

<?php include("includes/header.php"); ?>

<!-- Ensure Material Icons Outlined is loaded -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    /* Local :root removed, using global variables from header.php */

    body {
        background-color: var(--ga-bg);
        font-family: var(--ga-font-family);
        color: var(--ga-text);
        font-size: 13px;
    }

    .ga-container {
        display: flex;
        flex-direction: column;
        width: 100%;
        padding: 0;
    }

    /* --- Top Nav Bar 1 --- */
    .ga-nav-1 {
        display: flex;
    align-items: center;
        padding: 10px 16px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        gap: 12px;
        height: 56px;
        position: relative;
        z-index: 100;
    }

    .ga-nav-dropdown-trigger {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0 12px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        cursor: pointer;
        background: var(--ga-surface);
        min-width: 180px;
        height: 36px;
        position: relative;
        user-select: none;
    }
    .ga-nav-dropdown-trigger:hover { background-color: var(--ga-surface-hover); }
    .ga-nav-dropdown-trigger.active { border-color: var(--ga-blue); background-color: var(--ga-focus); }
    
    .ga-nav-label { font-size: 10px; color: var(--ga-text-muted); margin-bottom: 0; line-height: 1; margin-top: 4px; }
    .ga-nav-value { font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 6px; white-space: nowrap; color: var(--ga-text); line-height: 1.2; }

    /* --- Dropdown Menus --- */
    .ga-dropdown-menu {
        position: fixed !important;
        top: auto;
        left: auto;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow), 0 1px 2px 0 var(--ga-shadow);
        z-index: 10053 !important;
        display: none;
        flex-direction: column;
        padding: 8px 0;
        cursor: default;
    }
    .ga-dropdown-menu.show { 
        display: flex !important;
        z-index: 10053 !important;
    }

    /* Select View Dropdown Specifics */
    #dropdown-view {
        width: 320px;
        left: 16px;
        z-index: 10053 !important;
        position: fixed !important;
    }
    #dropdown-view.show {
        z-index: 10053 !important;
        position: fixed !important;
    }
    
    .ga-dd-header {
    display: flex;
        justify-content: space-between;
    align-items: center;
        padding: 8px 16px;
        border-bottom: 1px solid transparent;
}
    .ga-dd-title { font-size: 16px; font-weight: 400; }
    .ga-dd-feedback { 
        display: flex; 
        flex-direction: column; 
        align-items: center; 
        color: var(--ga-text-muted); 
        font-size: 11px; 
        cursor: pointer; 
        transition: color 0.2s;
    }
    .ga-dd-feedback:hover {
        color: var(--ga-text);
    }
    .ga-dd-feedback .material-icons-outlined { font-size: 18px; }
    
    /* Feedback Modal - Hover Dropdown */
    .ga-feedback-modal {
        position: fixed;
        z-index: 10060 !important;
        display: none;
        pointer-events: none;
    }
    .ga-feedback-modal.show {
        display: block;
        pointer-events: auto;
    }
    .ga-feedback-popup {
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 8px 2px rgba(60, 64, 67, 0.15), 0 1px 2px 0 rgba(60, 64, 67, 0.3);
        padding: 16px;
        min-width: 280px;
        max-width: 320px;
        position: fixed;
        pointer-events: auto;
    }
    .ga-feedback-popup-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }
    .ga-feedback-popup-title {
        font-size: 14px;
        font-weight: 400;
        color: var(--ga-text);
        margin: 0;
        line-height: 1.4;
        flex: 1;
        padding-right: 8px;
    }
    .ga-feedback-popup-close {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 4px;
        color: var(--ga-text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background-color 0.2s;
        flex-shrink: 0;
    }
    .ga-feedback-popup-close:hover {
        background: var(--ga-hover);
        color: var(--ga-text);
    }
    .ga-feedback-popup-close .material-icons {
        font-size: 18px;
    }
    .ga-feedback-popup-buttons {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }
    .ga-feedback-btn {
        flex: 1;
        padding: 8px 16px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        background: var(--ga-surface);
        color: var(--ga-text);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ga-feedback-btn:hover {
        background: var(--ga-hover);
        border-color: var(--ga-border);
    }
    .ga-feedback-btn.yes {
        background: var(--ga-blue);
        color: #fff;
        border-color: var(--ga-blue);
    }
    .ga-feedback-btn.yes:hover {
        background: #1557b0;
        border-color: #1557b0;
    }

    .ga-dd-section-label {
        font-size: 11px;
    font-weight: 500;
        color: var(--ga-text-muted);
        padding: 8px 16px 4px;
        text-transform: uppercase;
    }

    .ga-dd-item {
        display: flex;
    align-items: center;
        padding: 10px 16px;
        cursor: pointer;
        gap: 12px;
        color: var(--ga-text);
        font-size: 13px;
    }
    .ga-dd-item:hover { background-color: var(--ga-surface-hover); }
    .ga-dd-item.selected { background-color: var(--ga-surface-selected); }
    .ga-dd-item.selected:hover { background-color: var(--ga-surface-selected); }

    .ga-dd-item-icon { color: var(--ga-text-muted); font-size: 20px; }
    .ga-dd-item-content { display: flex; flex-direction: column; flex: 1; }
    .ga-dd-item-title { font-weight: 500; }
    .ga-dd-item-subtitle { font-size: 12px; color: var(--ga-text-muted); }
    
    .ga-dd-actions { display: flex; gap: 8px; color: var(--ga-text-muted); }
    .ga-dd-actions .material-icons { font-size: 18px; cursor: pointer; }

    .ga-dd-footer {
        padding: 8px 16px;
        border-top: 1px solid var(--ga-border);
        margin-top: 8px;
    }
    .ga-create-view-btn {
    display: flex;
    align-items: center;
        gap: 8px;
        color: var(--ga-blue);
        font-weight: 500;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
        font-size: 13px;
    }

    /* Select Campaign Dropdown Specifics */
    #dropdown-campaign {
        width: 400px;
        max-height: calc(100vh - 100px);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .ga-dd-search-box {
        padding: 8px 16px;
        border-bottom: 1px solid var(--ga-border);
    display: flex;
    align-items: center;
        gap: 8px;
}
    .ga-dd-search-input {
    border: none;
        outline: none;
        flex: 1;
        font-size: 13px;
    }
    .ga-dd-sort-btn {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
    font-weight: 500;
        color: var(--ga-text);
    cursor: pointer;
    }

    .ga-dd-list-header {
        padding: 12px 16px 8px;
        font-size: 12px;
        color: var(--ga-text-muted);
        background: var(--ga-gray-bg);
        border-bottom: 1px solid var(--ga-border);
    }

    .ga-campaign-item {
        display: flex;
        align-items: center;
    padding: 8px 16px;
    cursor: pointer;
        gap: 12px;
        border-bottom: 1px solid transparent;
    }
    .ga-campaign-item:hover { background-color: var(--ga-surface-hover); }
    
    .ga-status-dot { width: 8px; height: 8px; border-radius: 50%; }
    .ga-status-dot.green { background-color: var(--ga-green); }
    .ga-status-dot.grey { background-color: var(--ga-text-muted); }

    /* --- Top Nav Bar 2 - Filter Bar --- */
    .ga-nav-2 {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        padding: 8px 16px;
        min-height: 48px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        font-size: 13px;
        color: var(--ga-text);
        gap: 8px 12px;
        position: relative;
        row-gap: 8px;
    }

    .ga-filter-label { 
        font-weight: 500; 
        color: var(--ga-text); 
        margin-right: 4px; 
        flex-shrink: 0;
        white-space: nowrap;
    }

    .ga-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--ga-surface-hover);
        padding: 4px 8px 4px 12px;
        border-radius: 16px;
        border: 1px solid var(--ga-border);
        font-size: 13px;
        color: var(--ga-text);
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ga-filter-pill:hover { background: var(--ga-border); }
    .ga-filter-pill .close-icon { font-size: 16px; color: var(--ga-text-muted); }

    .ga-filter-input {
    border: none;
        outline: none;
        font-size: 13px;
        color: var(--ga-text-muted);
        padding: 4px;
        width: 100px;
        min-width: 100px;
        pointer-events: auto;
        cursor: pointer;
        background: transparent;
        flex-shrink: 0;
    }
    .ga-filter-input:focus { 
        color: var(--ga-text); 
        outline: none;
    }
    .ga-filter-input:hover {
        color: var(--ga-text);
    }

    .ga-save-btn {
        margin-left: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        color: var(--ga-text-muted);
    cursor: pointer;
        font-size: 10px;
        gap: 2px;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .ga-save-btn:hover { color: var(--ga-text); }

    /* --- Filter Menu & Modals --- */
    .ga-filter-menu {
        position: fixed;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow), 0 1px 2px 0 var(--ga-shadow);
        z-index: 2000;
        display: none;
        flex-direction: column;
        padding: 8px 0;
        width: 200px;
        max-height: 400px;
        overflow-y: auto;
        pointer-events: auto;
    }
    .ga-filter-menu.show { display: flex; }

    .ga-filter-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        pointer-events: auto;
        user-select: none;
    }
    .ga-filter-item:hover { background-color: var(--ga-surface-hover); }
    .ga-filter-item:active { background-color: var(--ga-surface-selected); }

    .ga-filter-modal {
        position: fixed;
        z-index: 10050 !important;
        display: none;
        pointer-events: auto;
        opacity: 1;
        visibility: visible;
        background: transparent !important;
    }
    .ga-filter-modal.show { 
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        background: transparent !important;
    }
    .ga-filter-modal-content {
        position: relative;
        background: var(--ga-surface) !important;
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow), 0 1px 2px 0 var(--ga-shadow);
        display: flex;
        flex-direction: column;
        max-width: 500px;
        width: 90%;
        pointer-events: auto;
        opacity: 1 !important;
        visibility: visible !important;
        z-index: 10051 !important;
    }
    
    /* Combined Filter Modal Layout */
    .ga-filter-modal-wrapper {
        position: fixed;
        z-index: 10050 !important;
        display: none;
        pointer-events: auto;
        background: transparent !important;
    }
    .ga-filter-modal-wrapper.show {
        display: flex !important;
    }
    .ga-filter-modal-container {
        background: var(--ga-surface) !important;
        border-radius: 8px;
        box-shadow: 0 2px 8px 2px rgba(60, 64, 67, 0.15), 0 1px 2px 0 rgba(60, 64, 67, 0.3);
        display: flex;
        width: 800px;
        max-width: 90vw;
        max-height: 80vh;
        overflow: hidden;
        pointer-events: auto;
    }
    .ga-filter-modal-left {
        width: 240px;
        border-right: 1px solid var(--ga-border);
        display: flex;
        flex-direction: column;
        background: var(--ga-surface) !important;
        overflow-y: auto;
    }
    .ga-filter-modal-left-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--ga-surface) !important;
    }
    .ga-filter-modal-left-title {
        font-size: 14px;
        font-weight: 500;
        color: var(--ga-text) !important;
    }
    .ga-filter-modal-left-close {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 4px;
        color: var(--ga-text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background-color 0.2s;
    }
    .ga-filter-modal-left-close:hover {
        background: var(--ga-hover);
        color: var(--ga-text);
    }
    .ga-filter-modal-left-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text) !important;
        background: var(--ga-surface) !important;
        border-bottom: 1px solid transparent;
        transition: background-color 0.2s;
    }
    .ga-filter-modal-left-item:hover {
        background: var(--ga-hover) !important;
    }
    .ga-filter-modal-left-item.active {
        background: var(--ga-focus) !important;
        color: var(--ga-blue) !important;
        font-weight: 500;
    }
    .ga-filter-modal-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: var(--ga-surface) !important;
        min-width: 0;
        overflow: hidden;
    }
    .ga-filter-modal-right .ga-modal-header,
    .ga-filter-modal-right .ga-modal-body,
    .ga-filter-modal-right .ga-modal-footer {
        background: var(--ga-surface) !important;
        opacity: 1 !important;
        visibility: visible !important;
        color: var(--ga-text) !important;
    }
    .ga-filter-modal-right .ga-modal-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
    }
    .ga-filter-modal-right .ga-modal-body {
        padding: 16px;
        max-height: calc(80vh - 120px);
        overflow-y: auto;
        flex: 1;
    }
    .ga-filter-modal-right .ga-modal-footer {
        padding: 12px 16px;
        border-top: 1px solid var(--ga-border);
        display: flex;
        justify-content: flex-end;
        flex-shrink: 0;
    }
    .ga-filter-modal-right .ga-modal-label,
    .ga-filter-modal-right .ga-select-input,
    .ga-filter-modal-right .ga-text-input,
    .ga-filter-modal-right .ga-checkbox-row,
    .ga-filter-modal-right .small,
    .ga-filter-modal-right label,
    .ga-filter-modal-right span,
    .ga-filter-modal-right div {
        color: var(--ga-text) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    .ga-filter-modal-right .ga-select-input,
    .ga-filter-modal-right .ga-text-input {
        background: var(--ga-surface) !important;
        border: 1px solid var(--ga-border) !important;
        width: 100%;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 13px;
    }
    
    /* Label Color Picker */
    /* Label Color Picker */
    .label-color-option {
        transition: all 0.2s;
        box-sizing: border-box;
    }
    .label-color-option:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .label-color-option[data-selected="true"] {
        border-width: 3px !important;
        border-color: var(--ga-border) !important;
    }
    .label-color-option .material-icons {
        pointer-events: none;
    }
    
    /* Add Note Modal Specific Styles */
    #modal-add-note {
        position: fixed !important;
        top: 64px !important; /* Below header */
        right: 0 !important;
        left: auto !important;
        bottom: 0 !important;
        width: 400px !important;
        height: calc(100vh - 64px) !important;
        transform: translateX(100%) !important;
        z-index: 99999 !important;
        background: var(--ga-surface) !important;
        border-radius: 0 !important;
        box-shadow: -2px 0 8px rgba(0,0,0,0.1) !important;
        display: flex !important;
        flex-direction: column !important;
        transition: transform 0.3s ease-in-out !important;
    }
    #modal-add-note.show {
        transform: translateX(0) !important;
    }

    #modal-add-note .ga-filter-modal-content {
        width: 100% !important;
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }
    
    #modal-edit-campaign-name,
    #modal-edit-campaign-budget {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 10052 !important;
        background: rgba(0,0,0,0.5) !important;
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        pointer-events: auto !important;
    }
    #modal-edit-campaign-name.show,
    #modal-edit-campaign-budget.show {
        display: flex !important;
    }
    #modal-edit-campaign-name .ga-filter-modal-content,
    #modal-edit-campaign-budget .ga-filter-modal-content,
    #modal-new-label .ga-filter-modal-content {
        background: var(--ga-surface) !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.2) !important;
        pointer-events: auto !important;
    }

    .ga-modal-header {
    display: flex;
        justify-content: space-between;
    align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        font-size: 16px;
        font-weight: 400;
        background: var(--ga-surface) !important;
        color: var(--ga-text) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    .ga-modal-header .close-btn { 
        cursor: pointer; 
        color: var(--ga-text-muted); 
        font-size: 20px; 
        pointer-events: auto;
        user-select: none;
        padding: 4px;
        border-radius: 4px;
        transition: background-color 0.2s;
        opacity: 1 !important;
        visibility: visible !important;
    }
    .ga-modal-header .close-btn:hover { 
        background-color: var(--ga-surface-hover);
        color: var(--ga-text);
    }

    .ga-modal-body { 
        padding: 16px; 
        max-height: 300px; 
        overflow-y: auto;
        background: var(--ga-surface) !important;
        color: var(--ga-text) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .ga-modal-label { font-size: 12px; color: var(--ga-text-muted); margin-bottom: 8px; }
    
    .ga-checkbox-row {
        display: flex;
    align-items: center;
        padding: 8px 0;
    cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        transition: background-color 0.2s;
        user-select: none;
    }
    .ga-checkbox-row:hover {
        background-color: var(--ga-hover);
        margin-left: -24px;
        margin-right: -24px;
        padding-left: 24px;
        padding-right: 24px;
    }
    .ga-checkbox-row input { 
        margin-right: 12px; 
        cursor: pointer;
        pointer-events: auto;
        width: 16px;
        height: 16px;
    }
    .ga-checkbox-row input:checked {
        accent-color: var(--ga-blue);
    }
    #modal-modify-metrics .ga-checkbox-row {
        padding: 6px 0;
        margin: 0;
        white-space: nowrap;
        width: 100%;
    }
    #modal-modify-metrics .ga-checkbox-row:hover {
        background-color: transparent;
    }
    #modal-modify-metrics .ga-checkbox-row input {
        flex-shrink: 0;
        margin-right: 8px;
    }
    #modal-modify-metrics .ga-col-sub-list .ga-checkbox-row {
        padding: 4px 0;
    }
    
    .ga-modal-footer {
        background: var(--ga-surface) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    /* Ensure all filter modal elements are visible */
    .ga-filter-modal.show .ga-filter-modal-content,
    .ga-filter-modal.show .ga-modal-header,
    .ga-filter-modal.show .ga-modal-body,
    .ga-filter-modal.show .ga-modal-footer {
        opacity: 1 !important;
        visibility: visible !important;
        background: var(--ga-surface) !important;
    }
    
    /* Ensure all text and form elements in filter modals are visible */
    .ga-filter-modal.show * {
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .ga-filter-modal.show input,
    .ga-filter-modal.show select,
    .ga-filter-modal.show label,
    .ga-filter-modal.show span,
    .ga-filter-modal.show button,
    .ga-filter-modal.show div {
        /* color: var(--ga-text) !important; */
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .ga-filter-modal.show .ga-text-input,
    .ga-filter-modal.show .ga-select-input {
        background: var(--ga-surface) !important;
        border: 1px solid var(--ga-border) !important;
        color: var(--ga-text) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .ga-modal-footer {
        padding: 8px 16px;
        border-top: 1px solid var(--ga-border);
        display: flex;
        justify-content: flex-end;
    }
    
    .ga-apply-btn {
    background: transparent;
        color: var(--ga-blue);
    border: none;
        font-weight: 500;
    cursor: pointer;
        font-size: 14px;
    }
    .ga-apply-btn:hover { background: var(--ga-focus); border-radius: 4px; }

    .ga-search-row {
        display: flex;
    align-items: center;
        padding: 8px 16px;
        border-bottom: 1px solid var(--ga-border);
        gap: 8px;
    }
    .ga-search-row input { border: none; outline: none; flex: 1; font-size: 13px; }
    .ga-search-row .material-icons { color: var(--ga-text-muted); }

    .ga-account-list { padding: 0 16px; }
    
    .ga-select-input {
        width: 100%;
        padding: 8px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        margin-bottom: 8px;
        font-size: 13px;
        color: var(--ga-text);
        outline: none;
    }
    .ga-text-input {
        width: 100%;
        padding: 8px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        font-size: 13px;
        color: var(--ga-text);
        outline: none;
    }
    .ga-text-input:focus { border-color: var(--ga-blue); }

    /* --- Main Content --- */
    .ga-main { padding: 20px 24px; }

    .ga-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ga-page-title { font-size: 22px; font-weight: 400; margin: 0; color: var(--ga-text); }
    
    .ga-date-controls { display: flex; align-items: center; gap: 12px; }
    .ga-date-range {
        display: flex;
        align-items: center;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        padding: 0 10px;
        height: 36px;
        cursor: pointer;
        background: var(--ga-surface);
        font-weight: 500;
        font-size: 13px;
    }
    .ga-date-range:hover { background: var(--ga-hover); }
    .ga-date-nav-btn { color: var(--ga-text-muted); cursor: pointer; user-select: none; }
    .ga-date-nav-btn:hover { color: var(--ga-text); }

    /* --- Tabs --- */
    .ga-tabs {
        display: flex;
        border-bottom: 1px solid var(--ga-border);
        margin-bottom: 0;
        position: relative;
        z-index: 10;
    }
    .ga-tab {
        padding: 0 24px;
        height: 48px;
        display: flex;
        align-items: center;
        font-weight: 500;
        color: var(--ga-text-muted);
        cursor: pointer;
        border-bottom: 2px solid transparent;
    font-size: 14px;
        text-transform: uppercase;
        pointer-events: auto;
        user-select: none;
        position: relative;
        z-index: 10;
    }
    .ga-tab.active { color: var(--ga-blue); border-bottom-color: var(--ga-blue); }
    .ga-tab:hover:not(.active) { color: var(--ga-text); }
    .ga-tab:active { opacity: 0.8; }

    /* --- Alert Bar --- */
    .ga-alert-bar {
        background-color: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-top: none; 
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        margin-bottom: 0;
    }
    .ga-alert-icon { color: var(--ga-blue); }
    .ga-alert-btn {
        background: var(--ga-blue);
        color: var(--color-white);
        border: none;
        border-radius: 4px;
        padding: 6px 16px;
        font-weight: 500;
        margin-left: auto;
    }
    [data-theme="dark"] .ga-alert-btn {
        color: var(--color-black);
        cursor: pointer;
    }
    .ga-view-btn-inline {
        color: var(--color-white);
    }
    [data-theme="dark"] .ga-view-btn-inline {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-view-btn-inline span,
    [data-theme="dark"] .ga-view-btn-inline * {
        color: var(--ga-text) !important;
    }
    .ga-beta-badge {
        color: var(--color-white);
    }
    [data-theme="dark"] .ga-beta-badge {
        color: var(--color-black);
    }

    /* --- Toolbar --- */
    .ga-toolbar {
    display: flex;
        justify-content: space-between;
    align-items: center;
        padding: 8px 0;
        min-height: 60px;
    }
    .ga-toolbar-left { display: flex; align-items: center; gap: 16px; }
    .ga-toolbar-right { display: flex; align-items: center; gap: 12px; }

    .ga-fab {
    width: 40px;
    height: 40px;
        border-radius: 50%;
        background: var(--ga-blue);
        color: #fff;
        border: none;
        display: flex;
    align-items: center;
    justify-content: center;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,0.3), 0 1px 3px 1px rgba(60,64,67,0.15);
    cursor: pointer;
        transition: box-shadow 0.2s;
        pointer-events: auto;
        z-index: 1;
        position: relative;
    }
    .ga-fab:hover { box-shadow: 0 1px 3px 0 rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); }
    .ga-fab:active { transform: scale(0.95); }
    .ga-fab .material-icons {
        color: var(--color-white) !important;
    }
    [data-theme="dark"] .ga-fab {
        background: var(--ga-blue);
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-fab .material-icons {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-fab * {
        color: var(--ga-text) !important;
    }

    .ga-filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--ga-text-muted);
        font-weight: 500;
        cursor: pointer;
        font-size: 14px;
        pointer-events: auto;
        user-select: none;
        position: relative;
        z-index: 1;
    }
    .ga-filter-bar:hover {
        color: var(--ga-text);
    }
    .ga-filter-bar:active {
        opacity: 0.8;
    }
    .ga-filter-bar * {
        pointer-events: none;
    }

    .ga-icon-btn {
        border: none;
        background: transparent;
        color: var(--ga-text-muted);
        padding: 4px 8px;
        border-radius: 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        font-size: 10px;
        cursor: pointer;
        min-width: 48px;
        font-weight: 500;
        height: 48px;
    }
    .ga-icon-btn:hover { background: var(--ga-hover); color: var(--ga-text); }
    .ga-icon-btn .material-icons,
    .ga-icon-btn .material-icons-outlined { font-size: 20px; margin-bottom: 2px; }

    /* --- Table --- */
    .ga-table-container {
        border: 1px solid var(--ga-border);
        border-radius: 0;
        /* background: #ffffff; */
    overflow-x: auto;
}
    .ga-table {
    width: 100%;
    border-collapse: collapse;
        font-size: 12px;
        table-layout: fixed;
    }
    
    .ga-table th, .ga-table td {
        border-right: 1px solid var(--ga-border);
        border-bottom: 1px solid var(--ga-border);
        padding: 8px 12px;
        vertical-align: middle;
        color: var(--ga-text);
        /* background: #ffffff; */
    }
    .ga-table th:last-child, .ga-table td:last-child {
        border-right: none;
    }

    .ga-table th {
        /* background: #ffffff; */
    font-weight: 500;
        color: var(--ga-text-muted);
        white-space: normal;
        height: 40px;
        vertical-align: bottom;
        padding-bottom: 8px;
    }
    
    .ga-table th.sortable:hover { background: var(--ga-hover); cursor: pointer; }

    .ga-table tr:hover td { background: var(--ga-hover); }
    
    .ga-table .num-col { text-align: right; }
    .ga-table .center-col { text-align: center; }
    
    .ga-drafts-row {
        /* background-color: #ffffff !important; */
        cursor: pointer;
    }
    .ga-drafts-row td { 
        font-weight: 500; 
        border-bottom: 1px solid var(--ga-border);
        color: var(--ga-text);
        padding: 8px 12px;
        /* background: #ffffff; */
    }
    /* Removed hover effect as per user request */

    .ga-total-row td {
        /* background: #ffffff; */
        font-weight: 500;
        border-top: 2px solid var(--ga-border);
    }

    .status-icon { font-size: 16px; margin-right: 8px; vertical-align: middle; color: var(--ga-text-muted); }
    .status-enabled { color: var(--ga-green); }
    .status-paused { color: var(--ga-text-muted); }
    
    .campaign-link { color: var(--ga-blue); text-decoration: none; font-weight: 500; font-size: 13px; }
    .campaign-link:hover { text-decoration: underline; }
    
    /* Campaign column hover icons */
    .ga-table tbody tr td.col-campaign,
    .ga-table tbody tr td:nth-child(3) {
        position: relative;
    }
    .ga-campaign-hover-icons {
        display: none;
        align-items: center;
        gap: 8px;
        margin-left: 8px;
    }
    .ga-table tbody tr:hover .ga-campaign-hover-icons {
        display: flex;
    }
    .ga-campaign-hover-icons .material-icons {
        font-size: 18px;
        color: var(--ga-text-muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        pointer-events: auto;
        position: relative;
        z-index: 10;
    }
    .ga-campaign-hover-icons .material-icons:hover {
        background: var(--ga-hover);
        color: var(--ga-text);
    }
    .ga-campaign-hover-icons {
        pointer-events: auto;
        position: relative;
        z-index: 10;
    }
    
    /* Budget column hover icon */
    .ga-table tbody tr td.col-budget,
    .ga-table tbody tr td:nth-child(4) {
        position: relative;
    }
    .ga-budget-hover-icon {
        display: none;
        margin-left: 8px;
    }
    .ga-table tbody tr:hover .ga-budget-hover-icon {
        display: inline-flex;
        align-items: center;
    }
    .ga-budget-hover-icon .material-icons {
        font-size: 18px;
        color: var(--ga-text-muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        pointer-events: auto;
        position: relative;
        z-index: 10;
    }
    .ga-budget-hover-icon .material-icons:hover {
        background: var(--ga-hover);
        color: var(--ga-text);
    }
    .ga-budget-hover-icon {
        pointer-events: auto;
        position: relative;
        z-index: 10;
    }
    
    /* Settings table edit icons */
    #view-settings .ga-settings-edit-icon {
        display: none;
        margin-left: 8px;
        align-items: center;
    }
    #view-settings .ga-table tbody tr:hover .ga-settings-edit-icon {
        display: inline-flex;
    }
    #view-settings .ga-settings-edit-icon .material-icons {
        font-size: 18px;
        color: var(--ga-text-muted);
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        pointer-events: auto;
        position: relative;
        z-index: 10;
    }
    #view-settings .ga-settings-edit-icon .material-icons:hover {
        background: var(--ga-hover);
        color: var(--ga-text);
    }
    #view-settings .ga-table tbody tr td.col-campaign,
    #view-settings .ga-table tbody tr td.col-budget,
    #view-settings .ga-table tbody tr td.col-ad-rotation,
    #view-settings .ga-table tbody tr td.col-start-date {
        position: relative;
    }
    
    /* Settings selection toolbar */
    #view-settings .ga-selection-toolbar {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #e8f0fe;
        border-bottom: 1px solid var(--ga-border);
        position: sticky;
        top: 0;
        z-index: 100;
        min-height: 48px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    #view-settings .ga-selection-toolbar.show {
        display: flex;
    }
    
    /* Selection Toolbar */
    .ga-selection-toolbar {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #e8f0fe;
        border-bottom: 1px solid var(--ga-border);
        position: sticky;
        top: 0;
        z-index: 100;
        min-height: 48px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    .ga-selection-toolbar.show {
        display: flex;
    }
    .ga-selection-toolbar .ga-selection-count {
        font-size: 13px;
        font-weight: 500;
        color: var(--ga-text);
        margin-right: 8px;
        white-space: nowrap;
    }
    .ga-selection-toolbar .ga-selection-action {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        font-size: 13px;
        color: var(--ga-text);
        background: transparent;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.2s;
        white-space: nowrap;
    }
    .ga-selection-toolbar .ga-selection-action:hover {
        background: var(--ga-hover);
    }
    .ga-selection-toolbar .ga-selection-action .material-icons {
        font-size: 18px;
    }
    .ga-selection-toolbar .ga-selection-divider {
        width: 1px;
        height: 20px;
        background: var(--ga-border);
        margin: 0 4px;
    }
    .ga-selection-action-dropdown {
        position: relative;
    }
    .ga-selection-action-dropdown {
        position: relative;
    }
    .ga-selection-action-dropdown .ga-dropdown-menu {
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        padding: 4px 0;
        max-height: 400px;
        overflow-y: auto;
        z-index: 10054 !important;
        position: fixed !important;
        display: none;
    }
    .ga-selection-action-dropdown .ga-dropdown-menu.show {
        display: block !important;
    }
    .ga-dd-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 16px;
        font-size: 13px;
        color: var(--ga-text);
        cursor: pointer;
        transition: background-color 0.2s;
        position: relative;
    }
    .ga-dd-item:hover {
        background: var(--ga-hover);
    }
    .ga-dd-item.remove {
        color: #d93025;
    }
    .ga-dd-item.remove:hover {
        background: rgba(217, 48, 37, 0.1);
    }
    .ga-dd-divider {
        height: 1px;
        background: var(--ga-border);
        margin: 4px 0;
    }
    .ga-dd-submenu {
        position: absolute;
        left: 100%;
        top: 0;
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        min-width: 200px;
        margin-left: 4px;
        z-index: 10055 !important;
    }
    .ga-dd-item {
        position: relative;
    }
    #view-auction-insights,
    #view-change-history,
    #modal-modify-columns {
        display: none;
        width: 100%;
        position: relative;
    }
    #view-auction-insights.show,
    #view-auction-insights[style*="display: block"],
    #view-change-history.show,
    #view-change-history[style*="display: block"],
    #modal-modify-columns.show,
    #modal-modify-columns[style*="display: flex"] {
        display: block !important;
        width: 100% !important;
    }
    #modal-modify-columns[style*="display: flex"] {
        display: flex !important;
        width: 100% !important;
    }
    #view-campaigns,
    #view-drafts,
    #view-settings,
    #view-asset-groups,
    #view-bid-strategy-report,
    #view-auction-insights,
    #view-change-history,
    #modal-modify-columns {
        width: 100%;
        flex: 1;
    }
    /* When views are inside campaigns view, they should take full width and appear below toolbar */
    #view-campaigns #view-auction-insights,
    #view-campaigns #view-change-history,
    #view-campaigns #modal-modify-columns {
        width: 100% !important;
        margin-top: 0;
        border: none;
        border-top: 1px solid var(--ga-border);
    }
    #view-campaigns #view-auction-insights > div:first-child,
    #view-campaigns #view-change-history > div:first-child {
        padding: 20px 24px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-surface);
    }
    #view-campaigns #modal-modify-columns .ga-modal-header {
        padding: 20px 24px !important;
        border-bottom: 1px solid var(--ga-border) !important;
        background: var(--ga-surface) !important;
        flex-shrink: 0 !important;
    }
    /* Column modal styling when inside campaigns view */
    #view-campaigns #modal-modify-columns {
        background: var(--ga-surface) !important;
        border: none !important;
        box-shadow: none !important;
        height: 100% !important;
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
    }
    #view-campaigns #modal-modify-columns .ga-columns-modal-content {
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 0 !important;
    }
    #view-campaigns #modal-modify-columns .ga-col-modal-body {
        flex: 1 !important;
        min-height: 0 !important;
        overflow: hidden !important;
    }
    
    /* Button styling for auction insights and change history views */
    #view-auction-insights .ga-btn-primary,
    #view-change-history .ga-btn-primary {
        background: var(--ga-blue) !important;
        color: #fff !important;
        border: none !important;
        padding: 6px 12px !important;
        border-radius: 4px !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        transition: background-color 0.2s !important;
    }
    #view-auction-insights .ga-btn-primary:hover,
    #view-change-history .ga-btn-primary:hover {
        background: #1765cc !important;
    }
    #view-auction-insights .ga-btn-secondary,
    #view-change-history .ga-btn-secondary {
        background: transparent !important;
        color: var(--ga-blue) !important;
        border: none !important;
        padding: 6px 12px !important;
        border-radius: 4px !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        transition: background-color 0.2s !important;
    }
    #view-auction-insights .ga-btn-secondary:hover,
    #view-change-history .ga-btn-secondary:hover {
        background: var(--ga-hover) !important;
    }
    #view-auction-insights .ga-icon-btn,
    #view-change-history .ga-icon-btn {
        background: transparent !important;
        border: none !important;
        color: var(--ga-text-muted) !important;
        padding: 4px !important;
        border-radius: 4px !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.2s !important;
        min-width: 32px !important;
        height: 32px !important;
    }
    #view-auction-insights .ga-icon-btn:hover,
    #view-change-history .ga-icon-btn:hover {
        background: var(--ga-hover) !important;
        color: var(--ga-text) !important;
    }
    #view-auction-insights .ga-btn-secondary .material-icons,
    #view-change-history .ga-btn-secondary .material-icons,
    #view-auction-insights .ga-btn-primary .material-icons,
    #view-change-history .ga-btn-primary .material-icons {
        font-size: 18px !important;
        vertical-align: middle !important;
    }
    /* Close button specific styling */
    #view-auction-insights .ga-btn-secondary:has(.material-icons:contains("close")),
    #view-change-history .ga-btn-secondary:has(.material-icons:contains("close")) {
        padding: 8px 16px !important;
        font-size: 14px !important;
    }
    
    /* Filter pill buttons styling */
    #view-auction-insights .ga-filter-pill,
    #view-change-history .ga-filter-pill {
        background: #e8f0fe !important;
        color: var(--ga-text) !important;
        border: none !important;
        padding: 4px 12px !important;
        border-radius: 16px !important;
        font-size: 13px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        cursor: pointer !important;
        font-weight: 400 !important;
    }
    #view-auction-insights .ga-filter-pill:hover,
    #view-change-history .ga-filter-pill:hover {
        background: #d2e3fc !important;
    }
    #view-auction-insights .ga-filter-pill .material-icons,
    #view-change-history .ga-filter-pill .material-icons {
        font-size: 16px !important;
        color: #1a73e8 !important;
    }
    
    /* Tab buttons styling */
    #view-change-history .ga-tab {
        padding: 12px 0 !important;
        border-bottom: 2px solid transparent !important;
        background: transparent !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        font-size: 14px !important;
        color: var(--ga-text-muted) !important;
        cursor: pointer !important;
        font-weight: 400 !important;
        margin-right: 24px !important;
    }
    #view-change-history .ga-tab.active {
        color: var(--ga-blue) !important;
        border-bottom-color: var(--ga-blue) !important;
        font-weight: 500 !important;
    }
    #view-change-history .ga-tab:hover:not(.active) {
        color: var(--ga-text) !important;
    }
    
    /* Form inputs styling */
    #view-auction-insights .ga-form-input,
    #view-change-history .ga-form-input {
        background: var(--ga-surface) !important;
        border: 1px solid var(--ga-border) !important;
        color: var(--ga-text) !important;
        padding: 6px 12px !important;
        border-radius: 4px !important;
        font-size: 13px !important;
        outline: none !important;
    }
    #view-auction-insights .ga-form-input:focus,
    #view-change-history .ga-form-input:focus {
        border-color: var(--ga-blue) !important;
        box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.1) !important;
    }
    
    /* Links styling */
    #view-auction-insights a,
    #view-change-history a {
        color: var(--ga-blue) !important;
        font-size: 13px !important;
        text-decoration: none !important;
    }
    #view-auction-insights a:hover,
    #view-change-history a:hover {
        text-decoration: underline !important;
    }
    
    /* Expandable rows */
    .ga-expandable-row .ga-expand-icon {
        transition: transform 0.2s;
    }
    .ga-expandable-row[data-expanded="true"] .ga-expand-icon {
        transform: rotate(90deg);
    }
    .ga-expanded-child {
        background: var(--ga-surface-hover);
    }

    .help-icon { font-size: 14px; color: var(--ga-text-muted); vertical-align: middle; margin-left: 4px; cursor: help; }
    
    .ga-checkbox {
        width: 18px;
        height: 18px;
        min-width: 18px;
        min-height: 18px;
        border: 2px solid #757575;
        border-radius: 2px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        outline: none;
        position: relative;
    vertical-align: middle;
        margin: 0;
        padding: 0;
        flex-shrink: 0;
        box-sizing: border-box;
}
    .ga-checkbox:checked {
        background-color: var(--ga-blue);
        border-color: var(--ga-blue);
    }
    .ga-checkbox:checked::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* Column Widths */
    .col-checkbox { 
        position: relative;
        z-index: 1; 
        width: 40px; 
        min-width: 40px;
        text-align: center; 
        padding: 8px 4px;
    }
    .col-status-icon { 
        width: 40px; 
        min-width: 40px;
        text-align: center; 
        padding: 8px 4px;
    }
    .center-col {
        text-align: center;
        padding: 8px 4px;
        white-space: nowrap;
        overflow: visible;
    }
    .ga-table td {
        vertical-align: middle;
        word-wrap: break-word;
    }
    .ga-table td.center-col {
        vertical-align: middle;
    }
    .col-campaign { width: 280px; }
    .col-budget { width: 140px; }
    .col-status { width: 100px; }
    .col-opt-score { width: 100px; }
    .col-type { width: 120px; }
    .col-metrics { width: 90px; }
    .col-cost { width: 100px; }

    /* Metrics Dashboard */
    .ga-metrics-dashboard {
        background: var(--ga-bg);
        border-bottom: 1px solid var(--ga-border);
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ga-metrics-top {
        display: flex;
        align-items: stretch;
        height: 80px;
    }
    .ga-metrics-cards {
        display: flex;
        flex: 1;
        border: 1px solid var(--ga-border);
        border-right: none;
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
        overflow: hidden;
    }
    .ga-metric-card {
        flex: 1;
        padding: 12px 16px;
        border-right: 1px solid var(--ga-border);
        background: var(--ga-surface);
        position: relative;
        min-width: 150px; /* Increased min-width to prevent cutting */
    }
    .ga-metric-card.active { background: var(--ga-surface-selected); border-bottom: 2px solid var(--ga-blue); }
    .ga-metric-title { font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px; font-weight: 500; white-space: normal; line-height: 1.4; height: 34px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .ga-metric-value { font-size: 20px; color: var(--ga-text); font-family: var(--font-family-secondary), var(--font-family-primary); margin-bottom: 2px; }
    .ga-metric-sub { font-size: 11px; color: var(--ga-text-muted); display: flex; align-items: center; gap: 4px; }
    
    .ga-metrics-scroll-btn {
        width: 24px;
    display: flex;
    align-items: center;
        justify-content: center;
        border: 1px solid var(--ga-border);
        border-left: none;
        background: var(--ga-surface);
        cursor: pointer;
        color: var(--ga-text-muted);
    }
    .ga-metrics-scroll-btn:hover { background: var(--ga-surface-hover); color: var(--ga-text); }
    
    .ga-metrics-actions {
        display: flex;
    align-items: center;
        gap: 16px;
        padding-left: 24px;
    }
    .ga-metric-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        background: none;
        border: none;
        cursor: pointer;
        color: var(--ga-text-muted);
        font-size: 11px;
        padding: 0 4px;
    }
    .ga-metric-action-btn:hover { color: var(--ga-text); }
    .ga-metric-action-btn .material-icons, .ga-metric-action-btn .material-icons-outlined { font-size: 20px; }
    
    .ga-chart-section-wrapper {
        position: relative;
    }
    .ga-chart-section-wrapper.expanded {
        position: fixed;
        top: 76px;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        background: var(--ga-bg);
        overflow-y: auto;
    }
    .ga-chart-section-wrapper.expanded .ga-chart-area {
        height: calc(100vh - 200px);
        min-height: 600px;
    }
    .ga-chart-expand-header {
        display: none;
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1001;
        background: var(--ga-nav-bg);
        border-bottom: 1px solid var(--ga-border);
        padding: 12px 24px;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .ga-chart-section-wrapper.expanded .ga-chart-expand-header {
        display: flex;
    }
    .ga-chart-expand-title {
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
    }
    .ga-chart-expand-close {
        cursor: pointer;
        color: var(--ga-text-muted);
        font-size: 24px;
        padding: 4px;
        border-radius: 4px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ga-chart-expand-close:hover {
        background: var(--ga-surface-hover);
        color: var(--ga-text);
    }
    .ga-chart-area {
        height: 200px;
        border-bottom: 1px solid var(--ga-border);
        position: relative;
        display: flex;
        align-items: flex-end;
        padding-bottom: 20px;
    }
    .ga-chart-line {
        width: 100%;
        height: 1px;
        background: var(--ga-border);
        position: absolute;
        bottom: 20px;
        opacity: 0.5; /* Faint lines */
    }
    .ga-chart-label-x {
        position: absolute;
        bottom: 0;
        font-size: 11px;
        color: var(--ga-text-muted);
    }

    /* Download & More Dropdowns */
    .ga-download-dropdown, .ga-more-dropdown {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow);
        z-index: 3000;
        display: none;
        flex-direction: column;
        width: 220px;
        padding: 8px 0;
    }
    .ga-metrics-actions .ga-download-dropdown {
        top: 50px;
    }
    .ga-download-dropdown.show, .ga-more-dropdown.show { display: flex; }
    
    .ga-dd-header-item {
        padding: 10px 16px;
        font-size: 13px;
        color: var(--ga-text);
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-dd-header-item:hover { background: var(--ga-hover); }

    /* Search Dropdown */
    .ga-search-dropdown {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        z-index: 3000;
        display: none;
        flex-direction: column;
        width: 320px;
        padding-bottom: 8px;
    }
    .ga-search-dropdown.show { display: flex; }
    .ga-search-header { padding: 12px 16px 8px; border-bottom: 1px solid var(--ga-border); display: flex; align-items: center; gap: 8px; }
    .ga-search-header input { flex: 1; border: none; outline: none; font-size: 13px; }
    .ga-recent-header { padding: 12px 16px 4px; font-size: 12px; color: var(--ga-text-muted); font-weight: 500; }

    /* Nested Dropdowns (Segment) */
    .ga-nested-dropdown {
        position: absolute;
        top: 40px;
        left: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        z-index: 3000;
        display: none;
        flex-direction: column;
        width: 260px;
        padding: 8px 0;
    }
    .ga-nested-dropdown.show { display: flex; }
    
    .ga-nested-item {
        padding: 10px 16px;
        cursor: pointer;
    font-size: 13px;
        color: var(--ga-text);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }
    .ga-nested-item:hover { background: var(--ga-hover); }
    .ga-nested-item.has-submenu:hover > .ga-submenu { display: flex; }
    .ga-nested-item.selected {
        background: var(--ga-focus);
        color: var(--ga-blue);
        font-weight: 500;
    }
    .ga-nested-item.selected:hover {
        background: var(--ga-focus);
    }
    
    .ga-submenu {
        display: none;
        position: absolute;
        left: 100%;
        top: -8px;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        width: 220px;
        flex-direction: column;
        padding: 8px 0;
        margin-left: 2px;
    }

    /* Reports Dropdown */
    .ga-reports-dropdown {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        z-index: 3000;
        display: none;
        flex-direction: column;
        width: 240px;
        padding: 8px 0;
    }
    .ga-reports-dropdown.show { display: flex; }

    /* Modify Columns Modal */
    .ga-columns-modal {
        display: none;
        position: relative;
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 0;
        box-shadow: none;
        width: 100%;
        overflow: hidden;
    }
    .ga-columns-modal.show { 
        display: flex !important; 
        flex-direction: column;
    }
    .ga-columns-modal-content {
        position: relative;
        background: var(--ga-surface);
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        overflow: hidden;
        min-height: 500px;
    }
    
    .ga-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-modal-header span:first-child {
        font-size: 18px;
        font-weight: 500;
        color: var(--ga-text);
    }
    .ga-col-modal-body { 
        display: flex; 
        flex: 1; 
        overflow: hidden; 
        min-height: 0;
    }
    .ga-col-left { 
        width: 65%; 
        border-right: 1px solid var(--ga-border); 
        display: flex; 
        flex-direction: column; 
        overflow: hidden;
    }
    .ga-col-right { 
        width: 35%; 
        display: flex; 
        flex-direction: column; 
        background: var(--ga-surface); 
        overflow: hidden;
    }
    
    .ga-col-search-bar { 
        padding: 12px 24px; 
        border-bottom: 1px solid var(--ga-border); 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        background: var(--ga-surface);
    }
    .ga-col-search-bar input { 
        border: none; 
        outline: none; 
        font-size: 14px; 
        flex: 1; 
        background: transparent;
        color: var(--ga-text);
    }
    .ga-col-search-bar input::placeholder {
        color: var(--ga-text-muted);
    }
    
    .ga-col-categories { flex: 1; overflow-y: auto; padding: 0; }
    .ga-col-cat-item { 
        cursor: pointer; 
        display: flex; 
        flex-direction: column;
        border-bottom: 1px solid transparent; 
        position: relative; 
    }
    .ga-col-cat-header {
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
    }
    .ga-col-cat-item:hover .ga-col-cat-header { background: var(--ga-hover); }
    .ga-col-cat-item.expanded .ga-col-cat-header { 
        background: var(--ga-surface-selected); 
        color: var(--ga-blue); 
        font-weight: 500; 
    }
    .ga-col-cat-item.expanded .ga-col-cat-header .material-icons { transform: rotate(180deg); }
    .ga-col-sub-list { 
        display: none; 
        background: var(--ga-surface); 
        padding: 8px 24px 16px; 
    }
    .ga-col-sub-list.show { 
        display: grid; 
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
        column-gap: 24px;
    }
    #modal-modify-metrics .ga-col-sub-list {
        display: none;
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
        column-gap: 24px;
        padding: 8px 24px 16px;
    }
    #modal-modify-metrics .ga-col-sub-list.show {
        display: grid;
    }
    
    .ga-col-your-header { padding: 16px; font-weight: 500; color: var(--ga-text); border-bottom: 1px solid var(--ga-border); font-size: 14px; }
    .ga-col-your-list { flex: 1; overflow-y: auto; padding: 8px 0; }
    .ga-col-your-item { padding: 8px 16px; display: flex; align-items: center; gap: 12px; font-size: 13px; background: var(--ga-surface); margin-bottom: 1px; }
    .ga-col-your-item:hover { background: var(--ga-hover); }
    
    .ga-drag-handle { 
        color: var(--ga-text-muted); 
        cursor: grab; 
        user-select: none;
        pointer-events: auto;
    }
    .ga-drag-handle:active {
        cursor: grabbing;
    }
    .ga-col-your-item {
        cursor: default;
        user-select: none;
    }
    .ga-col-your-item .ga-drag-handle {
        cursor: grab;
    }
    .ga-col-your-item .ga-drag-handle:active {
        cursor: grabbing;
    }
    .ga-drag-handle:active { cursor: grabbing; }
    .ga-col-remove { color: var(--ga-text-muted); cursor: pointer; margin-left: auto; }
    .ga-col-remove:hover { color: var(--ga-text); }
    
    /* Sortable styles */
    .sortable-ghost {
        opacity: 0.4;
        background: var(--ga-hover);
    }
    .sortable-chosen {
        background: var(--ga-focus);
    }
    .sortable-drag {
        opacity: 0.8;
    }

    /* Custom Column Modal */
    .ga-custom-column-modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(60,64,67,0.2);
        z-index: 10060 !important;
        display: none;
        flex-direction: column;
        width: 90%;
        max-width: 1200px;
        max-height: 90vh;
        overflow: hidden;
    }
    .ga-custom-column-modal.show { display: flex; }
    
    .ga-custom-col-body {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
    }
    
    .ga-custom-col-owner-section {
        margin-bottom: 24px;
    }
    
    .ga-custom-col-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .ga-custom-col-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .ga-custom-col-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--ga-text);
    }
    
    .ga-custom-col-input,
    .ga-custom-col-select {
        padding: 8px 12px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        font-size: 14px;
        background: var(--ga-surface);
        color: var(--ga-text);
        outline: none;
        width: 100%;
        box-sizing: border-box;
    }
    
    .ga-custom-col-select {
        position: relative;
        overflow: visible;
    }
    
    .ga-custom-col-select select {
        position: relative;
        z-index: 10;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 32px;
    }
    
    .ga-custom-col-input:focus,
    .ga-custom-col-select:focus,
    .ga-custom-col-select select:focus {
        border-color: var(--ga-blue);
        box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.1);
    }
    
    /* Ensure dropdown doesn't overflow modal */
    .ga-custom-column-modal {
        overflow: visible;
    }
    
    .ga-custom-column-modal select {
        max-width: 100%;
    }
    
    /* Ensure select dropdown options stay within modal */
    .ga-custom-column-modal select option {
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .ga-custom-col-char-count {
        font-size: 12px;
        color: var(--ga-text-muted);
        text-align: right;
    }
    
    .ga-custom-col-info {
        display: flex;
        gap: 8px;
        align-items: flex-start;
        margin-top: 12px;
        padding: 12px;
        background: var(--ga-focus);
        border-radius: 4px;
    }
    
    .ga-custom-col-formula-section {
        border-top: 1px solid var(--ga-border);
        padding-top: 24px;
    }
    
    .ga-custom-col-formula-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .ga-custom-col-formula-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .ga-formula-btn {
        padding: 6px 12px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        background: var(--ga-surface);
        color: var(--ga-text);
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .ga-formula-btn:hover {
        background: var(--ga-hover);
        border-color: var(--ga-blue);
    }
    
    .ga-custom-col-view-toggle {
        display: flex;
        gap: 0;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        overflow: hidden;
    }
    
    .ga-view-toggle-btn {
        padding: 6px 12px;
        border: none;
        background: var(--ga-surface);
        color: var(--ga-text-muted);
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }
    
    .ga-view-toggle-btn.active {
        background: var(--ga-blue);
        color: #fff;
    }
    
    .ga-view-toggle-btn:not(.active):hover {
        background: var(--ga-hover);
    }
    
    .ga-custom-col-formula-content {
        display: flex;
        gap: 16px;
        min-height: 400px;
    }
    
    .ga-custom-col-left-panel {
        width: 280px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        overflow-y: auto;
        max-height: 500px;
        background: var(--ga-surface);
        flex-shrink: 0;
    }
    
    .ga-custom-col-categories {
        padding: 8px 0;
    }
    
    .ga-custom-col-cat-item {
        padding: 10px 16px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: var(--ga-text);
        transition: background 0.2s;
    }
    
    .ga-custom-col-cat-item:hover {
        background: var(--ga-hover);
    }
    
    .ga-custom-col-cat-item.expanded {
        background: var(--ga-surface-selected);
        color: var(--ga-blue);
        font-weight: 500;
    }
    
    .ga-custom-col-cat-item.expanded .material-icons {
        transform: rotate(180deg);
    }
    
    .ga-custom-col-sub-list {
        display: none;
        flex-direction: column;
        background: var(--ga-bg);
    }
    
    .ga-custom-col-sub-list.show {
        display: flex;
    }
    
    .ga-custom-col-item {
        padding: 8px 16px 8px 32px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        transition: background 0.2s;
    }
    
    .ga-custom-col-item:hover {
        background: var(--ga-hover);
    }
    
    .ga-custom-col-center-panel {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .ga-custom-col-formula-input-container {
        min-height: 200px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        padding: 16px;
        background: var(--ga-surface);
        position: relative;
    }
    
    .ga-custom-col-formula-placeholder {
        color: var(--ga-text-muted);
        font-size: 14px;
        pointer-events: none;
    }
    
    .ga-custom-col-formula-display {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    
    .ga-custom-col-formula-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: var(--ga-focus);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        font-size: 13px;
        color: var(--ga-text);
    }
    
    .ga-custom-col-formula-chip .material-icons {
        font-size: 16px;
        cursor: pointer;
        color: var(--ga-text-muted);
    }
    
    .ga-custom-col-formula-chip .material-icons:hover {
        color: var(--ga-text);
    }
    
    .ga-custom-col-formula-textarea {
        width: 100%;
        min-height: 200px;
        border: none;
        outline: none;
        font-size: 14px;
        font-family: 'Roboto Mono', monospace;
        background: transparent;
        color: var(--ga-text);
        resize: none;
    }
    
    .ga-custom-col-error {
        color: #ea4335;
        font-size: 13px;
        padding: 8px 0;
    }
    
    .ga-custom-col-right-panel {
        width: 320px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        padding: 16px;
        background: var(--ga-bg);
        overflow-y: auto;
        max-height: 500px;
        flex-shrink: 0;
    }
    
    .ga-custom-col-formula-ideas {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .ga-formula-idea-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .ga-formula-idea-header {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .ga-formula-insert-btn {
        margin-left: auto;
        padding: 4px 12px;
        border: 1px solid var(--ga-blue);
        border-radius: 4px;
        background: transparent;
        color: var(--ga-blue);
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .ga-formula-insert-btn:hover {
        background: var(--ga-blue);
        color: #fff;
    }
    
    .ga-formula-idea-formula {
        font-size: 12px;
        color: var(--ga-text-muted);
        font-family: 'Roboto Mono', monospace;
        padding: 8px;
        background: var(--ga-surface);
        border-radius: 4px;
        word-break: break-all;
    }

    /* Date Picker */
    .ga-date-picker-menu {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        z-index: 10000 !important;
        display: none;
        width: 650px;
        max-width: calc(100vw - 40px);
        flex-direction: column;
        left: auto;
    }
    
    #view-bid-strategy-report .ga-date-picker-menu {
        z-index: 10051 !important;
        position: absolute !important;
        max-width: calc(100vw - 40px) !important;
    }
    
    #view-bid-strategy-report .ga-date-range {
        position: relative;
    }
    .ga-date-picker-menu.show { display: flex; }
    .ga-dp-body { 
        display: flex; 
        border-bottom: 1px solid var(--ga-border); 
        background: var(--ga-surface);
        overflow: hidden;
    }
    .ga-dp-sidebar { 
        width: 180px; 
        border-right: 1px solid var(--ga-border); 
        padding: 8px 0; 
        max-height: 400px; 
        overflow-y: auto; 
        background: var(--ga-surface);
        flex-shrink: 0;
    }
    .ga-dp-item { 
        padding: 10px 16px; 
        cursor: pointer; 
        font-size: 13px; 
        color: var(--ga-text);
        background: transparent;
    }
    .ga-dp-item:hover { background: var(--ga-hover); }
    .ga-dp-item.active { background: var(--ga-focus); color: var(--ga-blue); font-weight: 500; }
    .ga-dp-main { 
        flex: 1; 
        padding: 16px; 
        background: var(--ga-surface);
        overflow: hidden;
        min-width: 0;
    }
    .ga-dp-inputs { display: flex; gap: 16px; margin-bottom: 16px; }
    .ga-dp-input-group { border-bottom: 1px solid var(--ga-blue); flex: 1; padding-bottom: 4px; }
    .ga-dp-label { font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px; }
    .ga-dp-date-display { font-size: 14px; color: var(--ga-text); }
    .ga-dp-calendars { 
        display: flex; 
        gap: 24px; 
        background: var(--ga-surface);
        overflow: hidden;
    }
    .ga-calendar { 
        flex: 1; 
        background: var(--ga-surface);
        min-width: 0;
        overflow: hidden;
    }
    .ga-cal-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        margin-bottom: 12px; 
        font-weight: 500; 
        font-size: 14px;
        color: var(--ga-text);
        position: relative;
        width: 100%;
    }
    
    .ga-cal-header .ga-cal-prev,
    .ga-cal-header .ga-cal-next {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .ga-cal-header .ga-cal-month-year {
        flex: 1;
        text-align: center;
        font-weight: 500;
        font-size: 14px;
        color: var(--ga-text);
    }
    
    .ga-cal-header span:empty {
        display: none;
    }
    .ga-cal-grid { 
        display: grid; 
        grid-template-columns: repeat(7, 1fr); 
        gap: 2px; 
        text-align: center; 
        font-size: 12px;
        background: var(--ga-surface);
    }
    .ga-cal-day { 
        padding: 6px; 
        cursor: pointer; 
        border-radius: 50%; 
        width: 28px; 
        height: 28px; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        color: var(--ga-text);
        background: transparent;
        box-sizing: border-box;
    }
    .ga-cal-day:hover { background: var(--ga-hover); }
    .ga-cal-day.selected { background: var(--ga-blue); color: #fff; }
    .ga-cal-day.range { background: var(--ga-surface-selected); border-radius: 0; width: 100%; }
    .ga-dp-footer { 
        padding: 8px 16px; 
        display: flex; 
        align-items: center; 
        justify-content: flex-end; 
        gap: 12px;
        background: var(--ga-surface);
        border-top: 1px solid var(--ga-border);
    }

    /* Columns Menu */
    .ga-columns-menu {
        position: absolute;
        top: 40px;
        right: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px rgba(60,64,67,0.15);
        z-index: 3000;
        display: none;
        width: 240px;
        flex-direction: column;
        padding: 8px 0;
        max-height: 500px;
        overflow-y: auto;
    }
    .ga-columns-menu.show { display: flex; }
    .ga-col-search { padding: 8px 16px; border-bottom: 1px solid var(--ga-border); margin-bottom: 4px; }
    .ga-col-search input { border: none; outline: none; width: 100%; font-size: 13px; }
    .ga-col-item { padding: 10px 16px; cursor: pointer; font-size: 13px; display: flex; justify-content: space-between; align-items: center; }
    .ga-col-item:hover { background: var(--ga-hover); }

    /* Drafts View */
    #view-drafts { 
        display: none; 
        background: var(--ga-surface); 
        border: 1px solid var(--ga-border); 
        border-top: none; 
    }
    #view-drafts[style*="display: block"],
    #view-drafts.show { 
        display: block !important; 
    }
    #view-campaigns.hidden { display: none; }
    .ga-empty-state-title { font-size: 14px; color: var(--ga-text); margin-bottom: 8px; }
    
    /* Draft Form Container */
    .ga-draft-form-container {
        background: var(--ga-surface);
        border-top: 1px solid var(--ga-border);
        border-bottom: 1px solid var(--ga-border);
        max-width: 800px;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    
    #view-drafts .ga-table-container {
        max-width: 100%;
    }
    
    #view-drafts .ga-draft-form-container {
        max-width: 800px !important;
        width: auto !important;
        margin: 0;
    }
    
    #view-drafts .ga-draft-form-body {
        max-width: 800px;
    }
    
    #view-drafts .ga-draft-form-fields {
        max-width: 800px;
    }
    
    .ga-draft-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid var(--ga-border);
    }
    
    .ga-draft-form-title {
        font-size: 18px;
        font-weight: 500;
        color: var(--ga-text);
        margin: 0;
    }
    
    .ga-draft-collapse-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--ga-text-muted);
        transition: all 0.2s;
    }
    
    .ga-draft-collapse-btn:hover {
        background: var(--ga-surface-hover);
        color: var(--ga-text);
    }
    
    .ga-draft-form-body {
        padding: 16px 24px 20px 24px;
    }
    
    .ga-draft-form-description {
        font-size: 13px;
        color: var(--ga-text);
        margin: 0 0 20px 0;
        line-height: 1.5;
    }
    
    .ga-draft-form-fields {
        margin-bottom: 0;
    }
    
    .ga-draft-form-fields .ga-form-field {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
        padding: 0;
        max-width: 100%;
    }
    
    .ga-draft-form-fields .ga-form-field:last-child {
        margin-bottom: 0;
    }
    
    .ga-draft-form-fields .ga-form-label {
        font-size: 13px;
        font-weight: 400;
        color: var(--ga-text);
        margin: 0;
        padding-top: 10px;
        min-width: 160px;
        max-width: 160px;
        flex-shrink: 0;
        text-align: left;
    }
    
    .ga-draft-form-fields .ga-form-field > .ga-form-input,
    .ga-draft-form-fields .ga-form-field > select.ga-form-input,
    .ga-draft-form-fields .ga-form-field > div {
        flex: 1;
        min-width: 0;
        margin: 0;
        max-width: 500px;
    }
    
    .ga-draft-form-fields .ga-form-field > textarea.ga-form-input {
        flex: 1;
        min-width: 0;
        margin: 0;
        max-width: 100%;
    }
    
    .ga-draft-form-fields .ga-form-field > div > textarea.ga-form-input {
        max-width: 100%;
        width: 100%;
    }
    
    .ga-form-label-optional {
        font-weight: 400;
        color: var(--ga-text-muted);
        font-size: 11px;
    }
    
    .ga-form-textarea {
        min-height: 80px;
        resize: vertical;
        font-family: inherit;
        line-height: 1.5;
    }
    
    .ga-form-char-count {
        font-size: 11px;
        color: var(--ga-text-muted);
        margin-top: 6px;
        text-align: right;
    }
    
    /* Responsive: Stack on very small screens */
    @media (max-width: 600px) {
        .ga-draft-form-fields .ga-form-field {
            flex-direction: column;
            gap: 8px;
        }
        
        .ga-draft-form-fields .ga-form-label {
            min-width: auto;
            max-width: none;
            padding-top: 0;
            margin-bottom: 4px;
        }
    }
    
    .ga-draft-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px 24px;
        margin-top: 0;
        border-top: 1px solid var(--ga-border);
        background: var(--ga-surface);
    }
    
    .ga-draft-form-actions .ga-btn-secondary {
        background: transparent;
        color: var(--ga-text);
        border: 1px solid var(--ga-border);
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: 400;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .ga-draft-form-actions .ga-btn-secondary:hover {
        background: var(--ga-hover);
        border-color: var(--ga-border);
    }
    
    .ga-draft-form-actions .ga-btn-primary {
        background: var(--ga-blue);
        color: #fff;
        border: none;
        padding: 8px 24px;
        border-radius: 4px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .ga-draft-form-actions .ga-btn-primary:hover {
        background: #1765cc;
    }
    
    /* Ensure last form field has no bottom margin to reduce gap */
    #draft-form-content .ga-draft-form-fields .ga-form-field:last-child {
        margin-bottom: 0 !important;
    }
    
    /* Reduce spacing between fields container and actions */
    #draft-form-content .ga-draft-form-fields + .ga-draft-form-actions {
        margin-top: 16px;
    }
    
    /* Remove duplicate form field margin rule if exists */
    .ga-draft-form-fields .ga-form-field:last-child {
        margin-bottom: 0 !important;
    }
    
    .ga-draft-header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        background: var(--ga-surface);
        border-bottom: 1px solid var(--ga-border);
    }
    
    .ga-draft-header-title {
        font-size: 18px;
        font-weight: 400;
        color: var(--ga-text);
        margin: 0;
    }
    
    .ga-draft-section-title {
        font-size: 18px;
        font-weight: 500;
        color: var(--ga-text);
        margin: 0;
    }
    
    .ga-draft-add-btn {
        width: 36px;
        height: 36px;
        font-size: 20px;
    }
    
    .ga-new-draft-btn { 
        color: var(--ga-blue); 
        font-weight: 500; 
        cursor: pointer; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        gap: 4px; 
    }
    
    /* Row Selection */
    .ga-table tbody tr {
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .ga-table tbody tr:hover {
        background: var(--ga-hover);
    }
    .ga-table tbody tr.row-selected {
        background: var(--ga-focus) !important;
        border-left: 3px solid var(--ga-blue);
    }
    .ga-table tbody tr.row-selected:hover {
        background: var(--ga-focus) !important;
    }

    /* Expand/Collapse Full Screen - Keep header, sidebar, footer */
    body.table-expanded,
    body.chart-expanded {
        overflow: hidden;
    }
    
    /* When expanded, the table container fills available space */
    .ga-table-container.expanded {
        position: fixed;
        top: 76px; /* Header height */
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        background: var(--ga-bg);
        border: none;
        border-radius: 0;
        margin: 0 !important;
        padding: 0;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    
    /* Adjust left position based on sidebar state - will be set by JavaScript */
    @media screen and (max-width: 991px) {
        .ga-table-container.expanded {
            left: 0 !important;
        }
    }
    
    /* Collapsible bar at top of expanded table */
    .ga-table-container.expanded .ga-expand-header {
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1001;
        background: var(--ga-nav-bg);
        border-bottom: 1px solid var(--ga-border);
        padding: 12px 24px;
        display: flex !important;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .ga-expand-title {
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
    }
    
    .ga-expand-close {
        cursor: pointer;
        color: var(--ga-text-muted);
        font-size: 20px;
        padding: 4px;
        border-radius: 4px;
        transition: all 0.2s;
    }
    
    .ga-expand-close:hover {
        background: var(--ga-surface-hover);
        color: var(--ga-text);
    }
    
    /* Table takes remaining space */
    .ga-table-container.expanded .ga-table-wrapper {
        flex: 1;
        overflow-y: auto;
        overflow-x: auto;
        padding: 0 24px 24px;
    }
    
    .ga-table-container.expanded .ga-table {
        height: auto;
    }
    .ga-expand-header {
        display: none;
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        position: sticky;
        top: 0;
        z-index: 10001;
    }
    .ga-table-container.expanded .ga-expand-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    }
    .ga-expand-title { font-size: 16px; font-weight: 500; color: var(--ga-text); }
    .ga-expand-close { cursor: pointer; color: var(--ga-text-muted); }
    .ga-expand-close:hover { color: var(--ga-text); }

    /* Status Indicators */
    .ga-status-indicators {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        font-size: 13px;
        flex-wrap: wrap;
    }
    .ga-status-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ga-status-indicator-label { color: var(--ga-text-muted); }
    .ga-status-indicator-value { color: var(--ga-text); font-weight: 500; }
    .ga-status-indicator-value.red { color: #d93025; }
    .ga-status-indicator-value.green { color: var(--ga-green); }
    .ga-status-action-link {
        color: var(--ga-text);
        flex-shrink: 0;
        white-space: nowrap;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 13px;
        padding: 4px 8px;
        border-radius: 4px;
    }
    .ga-status-action-link:hover { background: var(--ga-hover); }
    .ga-status-action-link .material-icons { font-size: 18px; color: var(--ga-text-muted); }
    .ga-back-link {
        color: var(--ga-blue);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    display: inline-flex;
    align-items: center;
        gap: 4px;
    }
    .ga-back-link:hover { text-decoration: underline; }
    .ga-ad-group-tab {
        color: var(--ga-blue);
    cursor: pointer;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 4px;
    }
    .ga-ad-group-tab:hover { background: var(--ga-hover); }

    /* Enable Hover Dropdown */
    .ga-enable-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow);
        z-index: 10002 !important;
        display: none;
        flex-direction: column;
        min-width: 180px;
        padding: 8px 0;
        margin-top: 4px;
        pointer-events: auto;
    }
    .ga-enable-dropdown.show { display: flex; }
    .ga-enable-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        display: flex;
    align-items: center;
        gap: 12px;
    }
    .ga-enable-item:hover { background: var(--ga-surface-hover); }
    .ga-enable-item .status-dot {
        width: 8px;
        height: 8px;
    border-radius: 50%;
    }
    .ga-enable-item .status-dot.green { background: var(--ga-green); }
    .ga-enable-item .status-dot.grey { background: var(--ga-text-muted); }
    .ga-enable-item.remove { color: #d93025; }

    /* Campaign Settings Modal */
    .ga-campaign-settings-modal {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        width: 600px;
        max-width: 100vw;
        background: var(--ga-surface);
        box-shadow: -2px 0 8px rgba(60,64,67,0.15);
        z-index: 10051 !important;
        display: none;
        flex-direction: column;
        overflow: hidden;
        pointer-events: auto;
    }
    .ga-campaign-settings-modal.show { 
        display: flex !important;
        z-index: 10051 !important;
    }
    .ga-campaign-settings-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        position: sticky;
        top: 0;
        z-index: 10003 !important;
        pointer-events: auto;
        flex-shrink: 0;
    }
    .ga-campaign-settings-body {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 24px;
        min-height: 0;
    }
    .ga-campaign-settings-footer {
        flex-shrink: 0;
    }
    .ga-campaign-settings-title {
        font-size: 20px;
        font-weight: 400;
        color: var(--ga-text);
        margin-bottom: 8px;
    }
    .ga-campaign-settings-subtitle {
        font-size: 13px;
        color: var(--ga-text-muted);
        display: flex;
    align-items: center;
        gap: 8px;
    }
    .ga-campaign-settings-body {
        padding: 24px;
        flex: 1;
        pointer-events: auto;
        position: relative;
        z-index: 10002 !important;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
    }
    .ga-campaign-settings-footer {
        flex-shrink: 0;
        background: var(--ga-nav-bg);
    }
    .ga-settings-section {
        margin-bottom: 32px;
    }
    .ga-settings-section.collapsed {
        margin-bottom: 16px;
    }
    .ga-settings-section-title {
        cursor: pointer;
        user-select: none;
        position: relative;
        padding-right: 24px;
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-settings-section-title::after {
        content: 'chevron_right';
        font-family: 'Material Icons';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        transition: transform 0.2s;
        font-size: 20px;
        color: var(--ga-text-muted);
    }
    .ga-settings-section:not(.collapsed) .ga-settings-section-title::after {
        transform: translateY(-50%) rotate(90deg);
    }
    .ga-settings-rows {
        display: none;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    .ga-settings-section:not(.collapsed) .ga-settings-rows {
        display: block;
    }
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-settings-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-settings-row:last-child {
        border-bottom: none;
    }
    .ga-settings-label {
        font-size: 13px;
        color: var(--ga-text);
        flex: 1;
    }
    .ga-settings-value {
        font-size: 13px;
        color: var(--ga-text);
        text-align: right;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }
    .ga-settings-dropdown-menu {
        position: absolute;
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        z-index: 10056 !important;
    }
    .ga-settings-row:hover {
        background: var(--ga-hover);
    }
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .ga-settings-value .status-dot {
        width: 8px;
        height: 8px;
    border-radius: 50%;
        background: var(--ga-green);
    }
    .ga-settings-value .material-icons {
        font-size: 18px;
        color: var(--ga-text-muted);
    cursor: pointer;
    }
    .ga-settings-info-text {
    font-size: 12px;
        color: var(--ga-text-muted);
        margin-top: 4px;
    }
    .ga-settings-link {
        color: var(--ga-blue);
        text-decoration: none;
        font-size: 13px;
    }
    .ga-settings-link:hover {
        text-decoration: underline;
    }

    /* Ad Group Settings Modal */
    .ga-ad-group-modal {
        z-index: 10051 !important;
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: auto;
        transform: none;
        background: var(--ga-surface);
        border-radius: 0;
        box-shadow: -2px 0 8px rgba(60,64,67,0.15);
        z-index: 10051 !important;
        display: none !important;
        flex-direction: column;
        width: 600px;
        max-height: 100vh;
        overflow-y: auto;
        pointer-events: auto;
        animation: slideInRight 0.3s ease-out;
    }
    @keyframes slideInRight {
        from { transform: translateX(100%); }
        to { transform: translateX(0); }
    }
    .ga-ad-group-modal.show { 
        display: flex !important; 
        visibility: visible !important;
        opacity: 1 !important;
        z-index: 10051 !important;
    }
    .ga-ad-group-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid var(--ga-border);
        position: relative;
        z-index: 10003 !important;
        pointer-events: auto;
    }
    .ga-ad-group-modal-title {
        font-size: 20px;
        font-weight: 400;
        color: var(--ga-text);
    }
    .ga-ad-group-modal-close {
        cursor: pointer;
        color: var(--ga-text-muted);
        font-size: 24px;
        pointer-events: auto;
        position: relative;
        z-index: 10003 !important;
    }
    .ga-ad-group-modal-body {
        padding: 24px;
        pointer-events: auto;
        position: relative;
        z-index: 10002 !important;
    }
    .ga-ad-group-section {
        margin-bottom: 24px;
    }
    .ga-ad-group-section-title {
        font-size: 14px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 16px;
    }
    .ga-ad-group-field {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-ad-group-field-label {
        font-size: 13px;
        color: var(--ga-text);
    }
    .ga-ad-group-field-value {
        font-size: 13px;
        color: var(--ga-text);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ga-ad-group-field-value .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--ga-green);
    }
    .ga-ad-group-info-banner {
        background: var(--ga-focus);
        border: 1px solid var(--ga-blue);
        border-radius: 4px;
        padding: 12px 16px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: var(--ga-text);
    }
    .ga-ad-group-info-btn {
        background: var(--ga-blue);
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 6px 16px;
        font-weight: 500;
        cursor: pointer;
        font-size: 13px;
    }
    .ga-ad-group-dropdown {
        position: relative;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: var(--ga-text);
    }
    .ga-ad-group-dropdown-arrow {
        font-size: 18px;
        color: var(--ga-text-muted);
        margin-left: auto;
        transition: transform 0.2s;
    }
    .ga-ad-group-dropdown.active .ga-ad-group-dropdown-arrow {
        transform: rotate(180deg);
    }
    .ga-ad-group-dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10005 !important;
        display: none;
        flex-direction: column;
        max-height: 300px;
        overflow-y: auto;
        margin-top: 4px;
        pointer-events: auto;
    }
    .ga-ad-group-dropdown-menu.show {
        display: flex;
    }
    .ga-ad-group-dropdown-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        border-bottom: 1px solid var(--ga-border);
    }
    .ga-ad-group-dropdown-item:last-child {
        border-bottom: none;
    }
    .ga-ad-group-dropdown-item:hover {
        background: var(--ga-hover);
    }
    .ga-ad-group-dropdown-text {
        flex: 1;
    }

    /* Play/Pause Icon with Dropdown */
    .ga-status-action-cell {
        position: relative;
        display: flex;
    align-items: center;
    justify-content: center;
        gap: 4px;
        min-width: 40px;
        width: 40px;
    }
    .status-icon {
        cursor: pointer;
        font-size: 16px;
        transition: opacity 0.2s;
    }
    .ga-status-action-icon {
    cursor: pointer;
        color: var(--ga-text-muted);
        font-size: 18px;
        opacity: 0;
        transition: opacity 0.2s;
    }
    tr:hover .ga-status-action-icon {
        opacity: 1;
    }
    /* Show dropdown on status icon hover */
    .ga-status-action-cell:hover .ga-status-action-dropdown,
    .ga-status-action-dropdown:hover {
        display: flex;
    }
    .ga-status-action-dropdown {
        position: fixed !important;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow);
        z-index: 99999 !important;
        display: none;
        flex-direction: column;
        min-width: 200px;
        padding: 8px 0;
        margin-top: 4px;
    }
    .ga-status-action-cell {
        position: relative;
        z-index: 100;
    }
    /* Ensure table doesn't clip dropdowns */
    .ga-table-container,
    .ga-table-wrapper {
        overflow: visible !important;
        position: relative;
    }
    .ga-table {
        overflow: visible !important;
    }
    /* Fix click-menu-panel blocking table buttons - ensure it has lower z-index */
    .click-menu-panel-wrapper {
        z-index: 1 !important;
    }
    .click-menu-panel-wrapper.menu-open {
        z-index: 1 !important;
    }
    .click-menu-panel {
        z-index: 1 !important;
        pointer-events: auto;
    }
    /* Ensure table buttons and interactive elements are above click menu */
    .ga-table-container button,
    .ga-table-container .ga-btn-secondary,
    .ga-table-container .ga-btn-primary,
    .ga-table-container input,
    .ga-table-container select,
    .ga-table-container .ga-filter-input {
        position: relative;
        z-index: 1;
    }
    
    /* Ensure toolbar buttons are below dropdowns and modals */
    .ga-toolbar-left button,
    .ga-toolbar-right button,
    .ga-toolbar .ga-icon-btn,
    .ga-toolbar .ga-fab,
    .ga-toolbar .ga-filter-bar {
        position: relative;
        z-index: 1 !important;
    }
    
    /* Date picker must be above all toolbar elements */
    .ga-date-picker-menu.show {
        z-index: 10000 !important;
    }
    /* Ensure table rows and cells can have dropdowns above click menu */
    .ga-table tbody tr {
        position: relative;
        z-index: 10;
    }
    .ga-table tbody tr:hover {
        z-index: 11;
    }
    .ga-status-action-dropdown.show { display: flex; }
    .ga-status-action-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ga-status-action-item:hover { background: var(--ga-surface-hover); }
    .ga-status-action-item .material-icons {
        font-size: 18px;
        color: var(--ga-text-muted);
    }
    .ga-status-action-item.remove { color: #d93025; }

    /* Settings Tab */
    #view-settings { 
        display: none; 
        /* background: #ffffff; */
        border: 1px solid var(--ga-border);
    }
    
    #view-bid-strategy-report {
        display: none;
    }
    
    #view-bid-strategy-report.show,
    #view-bid-strategy-report[style*="display: block"] {
        display: block !important;
    }
    
    #view-bid-strategy-report .ga-filter-pill {
        user-select: none;
    }
    
    #view-bid-strategy-report .ga-date-picker-menu {
        z-index: 10051 !important;
        position: absolute !important;
    }
    
    #view-bid-strategy-report .ga-date-range {
        position: relative;
    }
    
    #view-bid-strategy-report .bid-report-container {
        display: flex;
        background: var(--ga-bg);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        overflow: hidden;
        min-height: 600px;
    }
    
    #view-bid-strategy-report .bid-report-left-panel {
        width: 300px;
        min-width: 300px;
        border-right: 1px solid var(--ga-border);
        background: var(--ga-surface);
        overflow-y: auto;
        flex-shrink: 0;
    }
    
    #view-bid-strategy-report .bid-report-right-panel {
        flex: 1;
        overflow-y: auto;
        background: var(--ga-bg);
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    #view-settings.show,
    #view-settings[style*="display: block"] { 
        display: block !important; 
    }
    /* Settings table wrapper - same as campaigns */
    #view-settings .ga-table-wrapper {
        overflow-x: auto !important; /* Override the visible !important rule */
        overflow-y: auto !important;
        width: 100%;
        min-width: 100%;
    }
    #view-settings .ga-table {
        min-width: max-content; /* Let table determine its natural width based on content */
        width: auto;
        table-layout: auto;
    }
    /* Settings table expanded state - same as campaigns */
    #view-settings.expanded {
        position: fixed;
        top: 76px; /* Header height */
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        /* background: #ffffff; */
        border: none;
        border-radius: 0;
        margin: 0 !important;
        padding: 0;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        height: auto !important;
    }
    #view-settings.expanded .ga-table-wrapper {
        flex: 1;
        overflow-y: auto;
        overflow-x: auto;
        padding: 0 24px 24px;
    }
    #view-settings.expanded .ga-table {
        height: auto;
    }
    #view-settings .ga-table th,
    #view-settings .ga-table td {
        white-space: nowrap;
        padding: 8px 12px;
        font-size: 13px;
        line-height: 1.5;
        vertical-align: middle;
        height: auto;
        min-height: 36px;
        /* background: #ffffff; */
    }
    #view-settings .ga-table th {
        position: sticky;
        top: 0;
        /* background: #ffffff; */
        z-index: 10;
        border-bottom: 2px solid var(--ga-border);
        font-weight: 500;
        font-size: 13px;
    }
    #view-settings .ga-table tbody tr {
        height: auto;
    }
    #view-settings .ga-table .col-campaign {
        font-size: 13px;
        font-weight: 400;
        color: var(--ga-text);
    }
    #view-settings .ga-table .col-campaign a {
        font-size: 13px;
        font-weight: 400;
    }

    /* New Campaign Flow */
    .ga-new-campaign-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--ga-bg);
        z-index: 10051 !important;
        display: none !important;
        flex-direction: column;
        overflow-y: auto;
        pointer-events: auto;
    }
    .ga-new-campaign-modal.show { 
        display: flex !important; 
        z-index: 10051 !important; 
    }
    .ga-new-campaign-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ga-new-campaign-body {
        flex: 1;
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }
    .ga-objective-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 16px;
        margin-top: 24px;
    }
    .ga-objective-card {
        border: 2px solid var(--ga-border);
        border-radius: 8px;
        padding: 24px;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--ga-surface);
    }
    .ga-objective-card:hover {
        border-color: var(--ga-blue);
        box-shadow: 0 2px 8px rgba(26,115,232,0.15);
    }
    .ga-objective-card.selected {
        border-color: var(--ga-blue);
        background: var(--ga-focus);
    }
    .ga-objective-card-icon {
        font-size: 48px;
        color: var(--ga-text-muted);
        margin-bottom: 16px;
    }
    .ga-objective-card-title {
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 8px;
    }
    .ga-objective-card-desc {
        font-size: 13px;
        color: var(--ga-text-muted);
    }
    .ga-campaign-type-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 24px;
    }
    .ga-campaign-type-card {
        border: 2px solid var(--ga-border);
        border-radius: 8px;
        padding: 24px;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--ga-surface);
        position: relative;
    }
    .ga-campaign-type-card:hover {
        border-color: var(--ga-blue);
    }
    .ga-campaign-type-card.selected {
        border-color: var(--ga-blue);
        background: var(--ga-focus);
    }
    .ga-campaign-type-card.selected::after {
        content: '✓';
        position: absolute;
        top: 12px;
        right: 12px;
        width: 24px;
        height: 24px;
        background: var(--ga-blue);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        border-radius: 50%;
        display: flex;
    align-items: center;
    justify-content: center;
        font-size: 16px;
        font-weight: bold;
    }
    .ga-campaign-type-icon {
        font-size: 48px;
        color: var(--ga-text-muted);
        margin-bottom: 16px;
    }
    .ga-campaign-type-title {
        font-size: 16px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 8px;
    }
    .ga-campaign-type-desc {
        font-size: 13px;
        color: var(--ga-text-muted);
    }
    .ga-form-field {
        margin-bottom: 20px;
    }
    .ga-draft-form-fields .ga-form-field:last-child {
        margin-bottom: 0;
    }
    .ga-form-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--ga-text);
        margin-bottom: 8px;
        display: block;
    }
    .ga-form-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        font-size: 13px;
        color: var(--ga-text);
        background: var(--ga-surface);
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .ga-form-input:hover {
        border-color: var(--ga-text-muted);
    }
    .ga-form-input:focus {
        outline: none;
        border-color: var(--ga-blue);
        box-shadow: 0 0 0 2px rgba(26,115,232,0.1);
    }
    .ga-form-input::placeholder {
        color: var(--ga-text-muted);
    }
    .ga-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px 24px;
        border-top: 1px solid var(--ga-border);
        background: var(--ga-nav-bg);
    }
    .ga-modal-actions .ga-btn-secondary {
        background: transparent !important;
        color: var(--ga-blue) !important;
        border: none !important;
        padding: 8px 16px !important;
        border-radius: 4px !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        font-size: 14px !important;
    }
    .ga-modal-actions .ga-btn-secondary:hover {
        background: var(--ga-hover) !important;
    }
    [data-theme="dark"] .ga-modal-actions .ga-btn-secondary {
        color: var(--ga-blue) !important;
        border: 1px solid var(--ga-border) !important;
    }
    [data-theme="dark"] .ga-modal-actions .ga-btn-secondary:hover {
        background: var(--ga-surface-hover) !important;
        color: var(--ga-blue) !important;
    }
    .ga-radio-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px;
        border: 1px solid var(--ga-border);
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--ga-surface);
    }
    .ga-radio-option:hover {
        border-color: var(--ga-blue);
        background: var(--ga-focus);
    }
    .ga-radio-option input[type="radio"] {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        cursor: pointer;
        accent-color: var(--ga-blue);
        flex-shrink: 0;
    }
    .ga-conversion-goals-table {
        border: 1px solid var(--ga-border);
        border-radius: 8px;
        overflow: hidden;
    }
    .ga-conversion-goals-header {
        display: flex;
        padding: 12px 16px;
        background: var(--ga-nav-bg);
        border-bottom: 1px solid var(--ga-border);
        font-size: 13px;
        font-weight: 500;
        color: var(--ga-text-muted);
    }
    .ga-conversion-goals-row {
        display: flex;
        padding: 12px 16px;
        border-bottom: 1px solid var(--ga-border);
        font-size: 13px;
        color: var(--ga-text);
        align-items: center;
    }
    .ga-conversion-goals-row:last-child {
        border-bottom: none;
    }
    .ga-conversion-goals-row:hover {
        background: var(--ga-hover);
    }
    .ga-conversion-goals-row {
        position: relative;
    }
    .ga-conversion-goals-dropdown {
        position: fixed;
        background: var(--ga-surface);
        border-radius: 8px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow), 0 1px 2px 0 var(--ga-shadow);
        z-index: 10054;
        display: none;
        flex-direction: column;
        padding: 8px 0;
        min-width: 180px;
        cursor: default;
    }
    .ga-conversion-goals-dropdown.show {
        display: flex !important;
    }
    .ga-conversion-goals-dropdown .ga-dd-item {
        display: flex;
        align-items: center;
        padding: 10px 16px;
        cursor: pointer;
        gap: 12px;
        color: var(--ga-text);
        font-size: 13px;
    }
    .ga-conversion-goals-dropdown     .ga-dd-item:hover {
        background-color: var(--ga-surface-hover);
    }
    .ga-dd-item.selected {
        background-color: var(--ga-focus);
    }
    .ga-dd-item.selected:hover {
        background-color: var(--ga-focus);
    }
    .ga-conversion-goals-dropdown .ga-dd-item.remove {
        color: #d93025;
    }
    .ga-conversion-goals-dropdown .ga-dd-item.remove:hover {
        background-color: rgba(217, 48, 37, 0.1);
    }
        background: var(--ga-nav-bg);
    }
    .ga-btn-secondary {
        background: transparent;
        color: var(--ga-blue);
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: 500;
    cursor: pointer;
        font-size: 14px;
    }
    .ga-btn-primary {
        background: var(--ga-blue);
        color: #fff;
        border: none;
        padding: 8px 24px;
        border-radius: 4px;
        font-weight: 500;
        cursor: pointer;
        font-size: 14px;
    }
    .ga-btn-secondary:hover {
        background: var(--ga-hover);
    }
    .ga-btn-primary:hover {
        background: #1765cc;
    }
    [data-theme="dark"] .ga-btn-primary {
        background: var(--ga-blue);
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-primary:hover {
        background: var(--ga-blue);
        opacity: 0.9;
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-primary span,
    [data-theme="dark"] .ga-btn-primary .material-icons,
    [data-theme="dark"] .ga-btn-primary .material-icons-outlined {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-secondary {
        color: var(--ga-blue) !important;
        border: 1px solid var(--ga-border);
    }
    [data-theme="dark"] .ga-btn-secondary:hover {
        background: var(--ga-surface-hover);
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-apply-btn {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-apply-btn:hover {
        background: var(--ga-focus);
        color: var(--ga-blue) !important;
    }
    /* Ensure all button text is visible in dark mode */
    [data-theme="dark"] button {
        color: var(--ga-text);
    }
    [data-theme="dark"] .ga-btn-primary,
    [data-theme="dark"] .ga-btn-primary * {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-secondary,
    [data-theme="dark"] .ga-btn-secondary * {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-apply-btn,
    [data-theme="dark"] .ga-apply-btn * {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] button.ga-btn-primary,
    [data-theme="dark"] button.ga-btn-secondary,
    [data-theme="dark"] button.ga-apply-btn {
        color: inherit !important;
    }
    [data-theme="dark"] button.ga-btn-primary span,
    [data-theme="dark"] button.ga-btn-secondary span,
    [data-theme="dark"] button.ga-apply-btn span {
        color: inherit !important;
    }
    [data-theme="dark"] .ga-icon-btn {
        color: var(--ga-text);
    }
    [data-theme="dark"] .ga-icon-btn:hover {
        color: var(--ga-text);
    }
    [data-theme="dark"] .ga-icon-btn .material-icons,
    [data-theme="dark"] .ga-icon-btn .material-icons-outlined {
        color: var(--ga-text);
    }
    [data-theme="dark"] .material-icons,
    [data-theme="dark"] .material-icons-outlined {
        color: var(--ga-text);
    }
    [data-theme="dark"] button .material-icons,
    [data-theme="dark"] button .material-icons-outlined {
        color: inherit;
    }
    [data-theme="dark"] .ga-btn-primary .material-icons,
    [data-theme="dark"] .ga-btn-primary .material-icons-outlined {
        color: var(--ga-text);
    }
    [data-theme="dark"] .ga-btn-secondary .material-icons,
    [data-theme="dark"] .ga-btn-secondary .material-icons-outlined {
        color: var(--ga-blue);
    }
    /* Force button text visibility in dark mode */
    [data-theme="dark"] button,
    [data-theme="dark"] button * {
        color: inherit;
    }
    [data-theme="dark"] .ga-btn-primary {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-primary * {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-btn-secondary {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-btn-secondary * {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-apply-btn {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-apply-btn * {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] .ga-save-btn {
        color: var(--ga-text-muted) !important;
    }
    [data-theme="dark"] .ga-save-btn:hover {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-save-btn * {
        color: inherit !important;
    }
    [data-theme="dark"] .ga-fab {
        background: var(--ga-blue) !important;
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-fab * {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] .ga-fab .material-icons,
    [data-theme="dark"] .ga-fab .material-icons-outlined {
        color: var(--ga-text) !important;
    }
    /* Global button text visibility in dark mode */
    [data-theme="dark"] button {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] button.ga-btn-primary {
        color: var(--ga-text) !important;
    }
    [data-theme="dark"] button.ga-btn-secondary {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] button.ga-apply-btn {
        color: var(--ga-blue) !important;
    }
    [data-theme="dark"] button span,
    [data-theme="dark"] button .material-icons,
    [data-theme="dark"] button .material-icons-outlined {
        color: inherit !important;
    }

    /* Checkbox Fix */
    .ga-table tbody tr {
        cursor: pointer;
        position: relative;
    }
    .ga-table tbody tr td:first-child {
        cursor: default;
        pointer-events: auto !important;
        position: relative;
        /* z-index: 100; */
    }
    .ga-table tbody tr td:first-child input,
    .ga-table tbody tr td.center-col input {
        cursor: pointer !important;
        pointer-events: auto !important;
        position: relative;
        z-index: 101;
        -webkit-appearance: checkbox;
        -moz-appearance: checkbox;
        appearance: checkbox;
    }
    .ga-table tbody tr td.center-col {
        pointer-events: auto !important;
        position: relative;
        z-index: 100;
    }
    /* Prevent row click when clicking checkbox */
    .ga-table tbody tr td:first-child input:checked,
    .ga-table tbody tr td:first-child input:focus,
    .ga-table tbody tr td.center-col input:checked,
    .ga-table tbody tr td.center-col input:focus {
        pointer-events: auto !important;
        z-index: 102;
    }

</style>

<div class="ga-container">
    <!-- Nav 1 -->
    <div class="ga-nav-1">
        <!-- View Dropdown Trigger -->
        <div class="ga-nav-dropdown-trigger" onclick="toggleDropdown('dropdown-view', this)">
            <div class="ga-nav-label">View (2 filters)</div>
            <div class="ga-nav-value">
                <span class="material-icons-outlined" style="font-size:16px; margin-right:4px;">home</span>
                All campaigns
                <span class="material-icons" style="font-size:16px; margin-left:auto;">arrow_drop_down</span>
            </div>
        </div>

        <!-- View Dropdown Content -->
        <div id="dropdown-view" class="ga-dropdown-menu">
            <div class="ga-dd-header">
                <div class="ga-dd-title">Select view</div>
                <div class="ga-dd-feedback" onmouseenter="showFeedbackModal(event)" onmouseleave="hideFeedbackModal(event)">
                    <span class="material-icons-outlined">chat_bubble_outline</span>
                    Feedback
                </div>
            </div>
            
            <div class="ga-dd-section-label">Views</div>
            
            <div class="ga-dd-item selected">
                <span class="material-icons-outlined ga-dd-item-icon">filter_alt</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title">asd</div>
                    <div class="ga-dd-item-subtitle">colladome it network solutions pvt ltd (148-644-0441)</div>
                </div>
                <div class="ga-dd-actions">
                    <span class="material-icons-outlined">edit</span>
                    <span class="material-icons-outlined">more_vert</span>
                </div>
            </div>

            <div class="ga-dd-section-label">Campaign types</div>
            
            <div class="ga-dd-item" onclick="selectNavView('All campaigns', this)">
                <span class="material-icons-outlined ga-dd-item-icon">home</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title">All campaigns</div>
                </div>
            </div>
            <div class="ga-dd-item" onclick="selectNavView('Search campaigns', this)">
                <span class="material-icons-outlined ga-dd-item-icon">search</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title">Search campaigns</div>
                </div>
            </div>
            <div class="ga-dd-item" onclick="selectNavView('Performance Max campaigns', this)">
                <span class="material-icons-outlined ga-dd-item-icon">show_chart</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title">Performance Max campaigns</div>
                </div>
            </div>
            <div class="ga-dd-item" onclick="selectNavView('Video campaigns', this)">
                <span class="material-icons-outlined ga-dd-item-icon">movie</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title">Video campaigns</div>
                </div>
            </div>

            <div class="ga-dd-footer">
                <button class="ga-create-view-btn" onclick="openCreateViewModal(event); return false;">
                    <span class="material-icons" style="font-size:18px;">add_circle</span>
                    Create view
                </button>
            </div>
        </div>

        <!-- Campaign Dropdown Trigger -->
        <div class="ga-nav-dropdown-trigger" onclick="toggleDropdown('dropdown-campaign', this)">
            <div class="ga-nav-label">Campaigns (2)</div>
            <div class="ga-nav-value">
                Select a campaign
                <span class="material-icons" style="font-size:16px; margin-left:auto;">arrow_drop_down</span>
            </div>
        </div>

        <!-- Campaign Dropdown Content -->
        <div id="dropdown-campaign" class="ga-dropdown-menu">
            <div class="ga-dd-search-box">
                <span class="material-icons" style="color:var(--ga-text-muted);">search</span>
                <input type="text" class="ga-dd-search-input" placeholder="Search 5 campaigns">
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); cursor:pointer;">filter_list</span>
                <div class="ga-dd-sort-btn">
                    <span class="material-icons" style="font-size:16px;">sort_by_alpha</span>
                    Alphabetical
                    <span class="material-icons" style="font-size:16px;">arrow_drop_down</span>
                </div>
            </div>
            
            <div class="ga-dd-list-header">
                View all 5 campaigns in this view
            </div>

            <div class="ga-dd-list-content" style="max-height: calc(100vh - 250px); overflow-y: auto; overflow-x: hidden;">
            <div class="ga-campaign-item" onclick="selectNavCampaign('Campaign #1', this)">
                <div class="ga-status-dot green"></div>
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px;">show_chart</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title" style="font-size:13px;">Campaign #1</div>
                    <div class="ga-dd-item-subtitle" style="font-size:11px;">Tbs Studio (884-829-8011)</div>
                </div>
            </div>
            
            <div class="ga-campaign-item" onclick="selectNavCampaign('Performance Max-2', this)">
                <div class="ga-status-dot green"></div>
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px;">show_chart</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title" style="font-size:13px;">Performance Max-2</div>
                    <div class="ga-dd-item-subtitle" style="font-size:11px;">Tbs Studio (884-829-8011)</div>
                </div>
            </div>

            <div class="ga-campaign-item" onclick="selectNavCampaign('Search campaign - Tbs Studio@3 oct', this)">
                <div class="ga-status-dot grey"></div>
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px;">search</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title" style="font-size:13px;">Search campaign - Tbs Studio@3 oct</div>
                    <div class="ga-dd-item-subtitle" style="font-size:11px;">Tbs Studio (884-829-8011)</div>
                </div>
            </div>

            <div class="ga-campaign-item" onclick="selectNavCampaign('Search-2', this)">
                <div class="ga-status-dot green"></div>
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px;">search</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title" style="font-size:13px;">Search-2</div>
                    <div class="ga-dd-item-subtitle" style="font-size:11px;">Tbs Studio (884-829-8011)</div>
                </div>
            </div>

            <div class="ga-campaign-item" onclick="selectNavCampaign('Video views - 2025-10-11', this)">
                <div class="ga-status-dot grey"></div>
                <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px;">movie</span>
                <div class="ga-dd-item-content">
                    <div class="ga-dd-item-title" style="font-size:13px;">Video views - 2025-10-11</div>
                    <div class="ga-dd-item-subtitle" style="font-size:11px;">Tbs Studio (884-829-8011)</div>
                </div>
                </div>
            </div>
            
            <div style="padding: 8px 16px; border-top: 1px solid var(--ga-border); margin-top: 4px; display:flex; justify-content:flex-end; flex-shrink: 0;">
                <button class="ga-view-btn-inline" style="background:var(--ga-blue); border:none; border-radius:4px; padding:6px 16px; font-weight:500; cursor:pointer;">View</button>
            </div>
        </div>
    </div>

    <!-- Status Indicators -->
    <div class="ga-status-indicators" id="status-indicators" style="display: none;">
        <a href="#" class="ga-back-link" id="back-to-all-campaigns" onclick="return showAllCampaigns(event);" style="display: none;">
            <span class="material-icons" style="font-size:18px;">arrow_back</span>
                Back to All campaigns
            </a>
        <div class="ga-status-indicator">
            <span class="ga-status-indicator-label">Enabled</span>
            <div style="position: relative;">
                <span class="ga-status-indicator-value green" id="enable-status" onmouseenter="showEnableDropdown(event)" onmouseleave="hideEnableDropdown()">Enabled</span>
                <div class="ga-enable-dropdown" id="enable-dropdown" onmouseenter="showEnableDropdown(event)" onmouseleave="hideEnableDropdown()">
                    <div class="ga-enable-item" onclick="setStatus('enabled')">
                        <span class="status-dot green"></span>
                        Enable
        </div>
                    <div class="ga-enable-item" onclick="setStatus('paused')">
                        <span class="status-dot grey"></span>
                        Pause
                </div>
                    <div class="ga-enable-item remove" onclick="setStatus('remove')">
                        <span class="material-icons" style="font-size:18px;">close</span>
                        Remove
                </div>
                </div>
                </div>
        </div>
        <div class="ga-status-indicator">
            <span class="ga-status-indicator-label">Status:</span>
            <span class="ga-status-indicator-value green" id="campaign-status-value">Eligible</span>
        </div>
        <div class="ga-status-indicator">
            <span class="ga-status-indicator-label">Type:</span>
            <span class="ga-status-indicator-value" id="campaign-type-value">Performance Max</span>
        </div>
        <div class="ga-status-indicator">
            <span class="ga-status-indicator-label">Budget:</span>
            <span class="ga-status-indicator-value" id="campaign-budget-value">₹1,100.00/day</span>
        </div>
        <div class="ga-status-indicator">
            <span class="ga-status-indicator-label">Optimization score:</span>
            <span class="ga-status-indicator-value" id="campaign-opt-score">-</span>
        </div>
        <div class="ga-status-action-link" onclick="showSimulateModal()">
            <span class="material-icons">trending_up</span>
            Simulate campaign changes
        </div>
        <div class="ga-status-action-link" onclick="showCampaignSettingsModal(); event.stopPropagation(); return false;">
            <span class="material-icons">settings</span>
            Campaign settings
        </div>
        </div>

    <!-- Nav 2 (Filter Bar) -->
    <div class="ga-nav-2">
        <div class="ga-filter-label">Filters</div>
        <div class="ga-filter-pill" data-filter-type="Campaign status">
            Campaign status: Enabled, Paused (is)
            <span class="material-icons close-icon" onclick="removeFilterFromPill(this, event)">close</span>
        </div>
        <div class="ga-filter-pill" data-filter-type="Ad group status">
            Ad group status: Enabled, Paused (is)
            <span class="material-icons close-icon" onclick="removeFilterFromPill(this, event)">close</span>
        </div>
        <input type="text" class="ga-filter-input" placeholder="Add filter" onclick="toggleFilterMenuClick(event)" readonly style="cursor: pointer;">
        
        <div class="ga-status-action-link" onclick="showAdGroupSettings(event); return false;" style="margin-left: 8px; white-space: nowrap;">
            <span class="material-icons-outlined" style="font-size:18px;">settings</span>
            Ad group settings
        </div>

        <button class="ga-save-btn" onclick="showSaveFiltersModal()">
            <span class="material-icons">save</span>
            Save
        </button>

        <!-- Add Filter Dropdown -->
        <div id="filter-menu" class="ga-filter-menu">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 16px; border-bottom: 1px solid var(--ga-border);">
                <span style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Filters</span>
                <span class="material-icons ga-filter-menu-close" onclick="closeFilterMenu(event); return false;" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer; padding: 4px;">close</span>
            </div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-account-name', 'Account name', event)">Account name</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-accounts', 'Accounts', event)">Accounts</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-bid-strategy-name', 'Bid strategy name', event)">Bid strategy name</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-bid-strategy-type', 'Bid strategy type', event)">Bid strategy type</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-campaign', 'Campaign', event)">Campaign</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-campaign-label', 'Campaign label', event)">Campaign label</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-campaign-name', 'Campaign name', event)">Campaign name</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-campaign-type', 'Campaign type', event)">Campaign type</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-campaign-status', 'Campaign status', event)">Campaign status</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-ad-group-status', 'Ad group status', event)">Ad group status</div>
            <div class="ga-filter-item" onclick="showCombinedFilterModal('modal-device', 'Device', event)">Device</div>
        </div>
        
        <!-- Combined Filter Modal Wrapper -->
        <div id="combined-filter-modal" class="ga-filter-modal-wrapper">
            <div class="ga-filter-modal-container">
                <div class="ga-filter-modal-left">
                    <div class="ga-filter-modal-left-header">
                        <span class="ga-filter-modal-left-title">Filters</span>
                        <button class="ga-filter-modal-left-close" onclick="closeCombinedFilterModal(event)">
                            <span class="material-icons">close</span>
                        </button>
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-account-name" onclick="switchFilterView('modal-account-name', 'Account name', this)">
                        Account name
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-accounts" onclick="switchFilterView('modal-accounts', 'Accounts', this)">
                        Accounts
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-bid-strategy-name" onclick="switchFilterView('modal-bid-strategy-name', 'Bid strategy name', this)">
                        Bid strategy name
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-bid-strategy-type" onclick="switchFilterView('modal-bid-strategy-type', 'Bid strategy type', this)">
                        Bid strategy type
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-campaign" onclick="switchFilterView('modal-campaign', 'Campaign', this)">
                        Campaign
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-campaign-label" onclick="switchFilterView('modal-campaign-label', 'Campaign label', this)">
                        Campaign label
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-campaign-name" onclick="switchFilterView('modal-campaign-name', 'Campaign name', this)">
                        Campaign name
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-campaign-type" onclick="switchFilterView('modal-campaign-type', 'Campaign type', this)">
                        Campaign type
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-campaign-status" onclick="switchFilterView('modal-campaign-status', 'Campaign status', this)">
                        Campaign status
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-ad-group-status" onclick="switchFilterView('modal-ad-group-status', 'Ad group status', this)">
                        Ad group status
                    </div>
                    <div class="ga-filter-modal-left-item" data-filter="modal-device" onclick="switchFilterView('modal-device', 'Device', this)">
                        Device
                    </div>
                </div>
                <div class="ga-filter-modal-right" id="combined-filter-right-content">
                    <!-- Filter form content will be dynamically inserted here -->
                </div>
            </div>
        </div>

        <!-- Bid Strategy Type Modal -->
        <div id="modal-bid-strategy-type" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Bid strategy type</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-bid-strategy-type', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <div class="ga-modal-label">Matches any:</div>
                <label class="ga-checkbox-row"><input type="checkbox"> Target CPA</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Target CPC</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Target ROAS</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Maximize clicks</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Target CPV</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Maximize conversions</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Maximize conversion value</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Target search page location</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Target outranking share</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Enhanced CPC</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Fixed CPM</label>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-bid-strategy-type', 'Bid strategy type', event)">Apply</button>
            </div>
        </div>

        <!-- Accounts Modal -->
        <div id="modal-accounts" class="ga-filter-modal" style="width: 400px;">
            <div class="ga-modal-header">
                <span>Accounts</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-accounts', event)">close</span>
            </div>
            <div class="ga-modal-body" style="padding:0;">
                <div class="ga-search-row">
                    <span class="material-icons">search</span>
                    <input type="text" placeholder="Search">
                    <span style="margin-left:auto; font-size:12px; color:var(--ga-text-muted);">None selected</span>
                </div>
                <div class="ga-account-list">
                    <label class="ga-checkbox-row" style="border-bottom:1px solid var(--ga-border);">
                        <input type="checkbox" id="select-all-accounts" onclick="toggleAllAccounts(this)"> 2 accounts
                    </label>
                    <label class="ga-checkbox-row" style="align-items:flex-start; padding-top:8px;">
                        <input type="checkbox" class="account-checkbox" value="Tbs Studio" style="margin-top:4px;"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500;">Tbs Studio</div>
                            <div class="small text-muted" style="font-size:11px;">Managed by: colladome it network solutions pvt ltd (148-644-0441)</div>
                            <div style="font-size:11px; color:var(--ga-text-muted); margin-top:2px;">884-829-8011</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                    <label class="ga-checkbox-row" style="align-items:flex-start; padding-top:8px;">
                        <input type="checkbox" class="account-checkbox" value="colladome it network solutions pvt ltd" style="margin-top:4px;"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500;">colladome it network solutions pvt ltd</div>
                            <div class="small text-muted" style="font-size:11px;">Managed by: colladome it network solutions pvt ltd (148-644-0441)</div>
                            <div style="font-size:11px; color:var(--ga-text-muted); margin-top:2px;">148-644-0441</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                </div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-accounts', 'Accounts', event)">Apply</button>
            </div>
        </div>

        <!-- Campaign Type Modal -->
        <div id="modal-campaign-type" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Campaign type</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-campaign-type', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <div class="ga-modal-label">Matches any:</div>
                <label class="ga-checkbox-row"><input type="checkbox"> Search</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Display</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Shopping</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Video</label>
                <label class="ga-checkbox-row"><input type="checkbox"> App</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Smart</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Hotel</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Demand Gen</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Local</label>
                <label class="ga-checkbox-row"><input type="checkbox"> Performance Max</label>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-campaign-type', 'Campaign type', event)">Apply</button>
            </div>
        </div>

        <!-- Account Name Modal -->
        <div id="modal-account-name" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Account name</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-account-name', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <select class="ga-select-input">
                    <option>contains</option>
                    <option>does not contain</option>
                    <option>contains (case sensitive)</option>
                    <option>does not contain (case sensitive)</option>
                    <option>equals (case sensitive)</option>
                    <option>starts with</option>
                </select>
                <div class="ga-modal-label" style="margin-top:12px;">Any of the following values</div>
                <input type="text" class="ga-text-input" placeholder="Value">
                <div class="small text-muted" style="margin-top:4px;">Enter one value per line</div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-account-name', 'Account name', event)">Apply</button>
            </div>
        </div>

        <!-- Campaign Name Modal -->
        <div id="modal-campaign-name" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Campaign name</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-campaign-name', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <select class="ga-select-input">
                    <option>contains</option>
                    <option>does not contain</option>
                    <option>contains (case sensitive)</option>
                    <option>does not contain (case sensitive)</option>
                    <option>equals (case sensitive)</option>
                    <option>starts with</option>
                </select>
                <div class="ga-modal-label" style="margin-top:12px;">Any of the following values</div>
                <input type="text" class="ga-text-input" placeholder="Value">
                <div class="small text-muted" style="margin-top:4px;">Enter one value per line</div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-campaign-name', 'Campaign name', event)">Apply</button>
            </div>
        </div>

        <!-- Bid Strategy Name Modal -->
        <div id="modal-bid-strategy-name" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Bid strategy name</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-bid-strategy-name', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <select class="ga-select-input">
                    <option>contains</option>
                    <option>does not contain</option>
                    <option>contains (case sensitive)</option>
                    <option>does not contain (case sensitive)</option>
                    <option>equals (case sensitive)</option>
                    <option>starts with</option>
                </select>
                <div class="ga-modal-label" style="margin-top:12px;">Any of the following values</div>
                <input type="text" class="ga-text-input" placeholder="Value">
                <div class="small text-muted" style="margin-top:4px;">Enter one value per line</div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-bid-strategy-name', 'Bid strategy name', event)">Apply</button>
            </div>
        </div>

        <!-- Campaign Modal -->
        <div id="modal-campaign" class="ga-filter-modal" style="width: 400px;">
            <div class="ga-modal-header">
                <span>Campaign</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-campaign', event)">close</span>
            </div>
            <div class="ga-modal-body" style="padding:0;">
                <div class="ga-search-row">
                    <span class="material-icons">search</span>
                    <input type="text" placeholder="Search 5 campaigns">
                    <span style="margin-left:auto; font-size:12px; color:var(--ga-text-muted);">None selected</span>
                </div>
                <div style="padding: 8px 16px; border-bottom: 1px solid var(--ga-border); display: flex; align-items: center; gap: 8px;">
                    <label class="ga-checkbox-row" style="margin:0; flex:1;">
                        <input type="checkbox" id="select-all-campaigns" onclick="toggleAllCampaigns(this)"> 
                        <span>5 campaigns</span>
                    </label>
                </div>
                <div class="ga-account-list" style="max-height: 300px; overflow-y: auto;">
                    <label class="ga-checkbox-row campaign-filter-item" style="align-items:flex-start; padding:8px 16px;" onclick="updateCampaignFilterSelection()">
                        <input type="checkbox" class="campaign-checkbox" style="margin-top:4px;" onchange="updateCampaignFilterSelection()"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500; display:flex; align-items:center; gap:8px;">
                                <span class="material-icons-outlined" style="font-size:18px; color:var(--ga-text-muted);">show_chart</span>
                                Campaign #1
                            </div>
                            <div class="small text-muted" style="font-size:11px; margin-top:2px;">Tbs Studio (884-829-8011)</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                    <label class="ga-checkbox-row campaign-filter-item" style="align-items:flex-start; padding:8px 16px;" onclick="updateCampaignFilterSelection()">
                        <input type="checkbox" class="campaign-checkbox" style="margin-top:4px;" onchange="updateCampaignFilterSelection()"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500; display:flex; align-items:center; gap:8px;">
                                <span class="material-icons-outlined" style="font-size:18px; color:var(--ga-text-muted);">show_chart</span>
                                Performance Max-2
                            </div>
                            <div class="small text-muted" style="font-size:11px; margin-top:2px;">Tbs Studio (884-829-8011)</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                    <label class="ga-checkbox-row campaign-filter-item" style="align-items:flex-start; padding:8px 16px;" onclick="updateCampaignFilterSelection()">
                        <input type="checkbox" class="campaign-checkbox" style="margin-top:4px;" onchange="updateCampaignFilterSelection()"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500; display:flex; align-items:center; gap:8px;">
                                <span class="material-icons-outlined" style="font-size:18px; color:var(--ga-text-muted);">search</span>
                                Search campaign - Tbs Studio@3 oct
                            </div>
                            <div class="small text-muted" style="font-size:11px; margin-top:2px;">Tbs Studio (884-829-8011)</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                    <label class="ga-checkbox-row campaign-filter-item" style="align-items:flex-start; padding:8px 16px;" onclick="updateCampaignFilterSelection()">
                        <input type="checkbox" class="campaign-checkbox" style="margin-top:4px;" onchange="updateCampaignFilterSelection()"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500; display:flex; align-items:center; gap:8px;">
                                <span class="material-icons-outlined" style="font-size:18px; color:var(--ga-text-muted);">search</span>
                                Search-2
                            </div>
                            <div class="small text-muted" style="font-size:11px; margin-top:2px;">Tbs Studio (884-829-8011)</div>
                        </div>
                        <span class="ga-status-dot green" style="margin-top:6px;"></span>
                    </label>
                    <label class="ga-checkbox-row campaign-filter-item" style="align-items:flex-start; padding:8px 16px;" onclick="updateCampaignFilterSelection()">
                        <input type="checkbox" class="campaign-checkbox" style="margin-top:4px;" onchange="updateCampaignFilterSelection()"> 
                        <div style="margin-left:8px; flex:1;">
                            <div style="font-weight:500; display:flex; align-items:center; gap:8px;">
                                <span class="material-icons-outlined" style="font-size:18px; color:var(--ga-text-muted);">movie</span>
                                Video views - 2025-10-11
                            </div>
                            <div class="small text-muted" style="font-size:11px; margin-top:2px;">Tbs Studio (884-829-8011)</div>
                        </div>
                        <span class="ga-status-dot grey" style="margin-top:6px;"></span>
                    </label>
                </div>
                <div style="padding: 8px 16px; border-top: 1px solid var(--ga-border); font-size: 12px; color: var(--ga-text-muted);">
                    Select campaigns to filter by
                </div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-campaign', 'Campaign', event)">Apply</button>
            </div>
        </div>

        <!-- Campaign Label Modal -->
        <div id="modal-campaign-label" class="ga-filter-modal" style="width: 350px;">
            <div class="ga-modal-header">
                <span>Campaign label</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-campaign-label', event)">close</span>
            </div>
            <div class="ga-modal-body" style="padding:0;">
                <div class="ga-search-row">
                    <span class="material-icons">search</span>
                    <input type="text" placeholder="Search" id="campaign-label-search">
                </div>
                <div class="ga-account-list" style="max-height: 300px; overflow-y: auto; padding: 8px 0;">
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Sale"> Sale
                    </label>
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Brand"> Brand
                    </label>
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Remarketing"> Remarketing
                    </label>
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Seasonal"> Seasonal
                    </label>
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Holiday"> Holiday
                    </label>
                    <label class="ga-checkbox-row" style="padding: 8px 16px;">
                        <input type="checkbox" value="Promotion"> Promotion
                    </label>
                </div>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-campaign-label', 'Campaign label', event)">Apply</button>
            </div>
        </div>

        <!-- Campaign Status Modal -->
        <div id="modal-campaign-status" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Campaign status</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-campaign-status', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <div class="ga-modal-label">Matches any:</div>
                <label class="ga-checkbox-row"><input type="checkbox" value="Enabled"> Enabled</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Paused"> Paused</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Removed"> Removed</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Eligible"> Eligible</label>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-campaign-status', 'Campaign status', event)">Apply</button>
            </div>
        </div>

        <!-- Ad Group Status Modal -->
        <div id="modal-ad-group-status" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Ad group status</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-ad-group-status', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <div class="ga-modal-label">Matches any:</div>
                <label class="ga-checkbox-row"><input type="checkbox" value="Enabled"> Enabled</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Paused"> Paused</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Removed"> Removed</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Eligible"> Eligible</label>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-ad-group-status', 'Ad group status', event)">Apply</button>
            </div>
        </div>

        <!-- Device Modal -->
        <div id="modal-device" class="ga-filter-modal">
            <div class="ga-modal-header">
                <span>Device</span>
                <span class="material-icons close-btn" onclick="closeFilterModal('modal-device', event)">close</span>
            </div>
            <div class="ga-modal-body">
                <div class="ga-modal-label">Matches any:</div>
                <label class="ga-checkbox-row"><input type="checkbox" value="Mobile"> Mobile</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Desktop"> Desktop</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Tablet"> Tablet</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="TV"> TV</label>
                <label class="ga-checkbox-row"><input type="checkbox" value="Other"> Other</label>
            </div>
            <div class="ga-modal-footer">
                <button class="ga-apply-btn" onclick="applyFilterModal('modal-device', 'Device', event)">Apply</button>
            </div>
        </div>

        <!-- Feedback Modal -->
        <div id="feedback-modal" class="ga-feedback-modal" onmouseenter="showFeedbackModal(event)" onmouseleave="hideFeedbackModal(event)">
            <div class="ga-feedback-popup">
                <div class="ga-feedback-popup-header">
                    <h3 class="ga-feedback-popup-title">Is the navigation menu easy to use?</h3>
                    <button class="ga-feedback-popup-close" onclick="closeFeedbackModal(event)">
                        <span class="material-icons">close</span>
                    </button>
                </div>
                <div class="ga-feedback-popup-buttons">
                    <button class="ga-feedback-btn yes" onclick="submitFeedback('yes', event)">Yes</button>
                    <button class="ga-feedback-btn" onclick="submitFeedback('no', event)">No</button>
                </div>
            </div>
        </div>

        <!-- Modify Columns Modal -->
        <div id="modal-modify-columns" class="ga-table-container ga-columns-modal">
            <div class="ga-columns-modal-content">
            <div class="ga-modal-header">
                <span>Modify columns for campaigns</span>
                    <span class="material-icons close-btn" onclick="closeColumnsModal()" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;">close</span>
            </div>
            <div class="ga-col-modal-body">
                <div class="ga-col-left">
                    <div class="ga-col-search-bar">
                            <span class="material-icons" style="color:var(--ga-text-muted); font-size: 20px;">search</span>
                            <input type="text" placeholder="Search columns" id="columns-search-input">
                            <div style="color:var(--ga-blue); font-weight:500; font-size:13px; cursor:pointer; white-space: nowrap;" onclick="openCustomColumnModal(event)">+ Custom column</div>
                    </div>
                    <div class="ga-col-categories">
                        <div class="ga-col-cat-item expanded">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Recommended columns</span>
                            <span class="material-icons" style="font-size:20px;">expand_less</span>
                        </div>
                            <div class="ga-col-sub-list show" onclick="event.stopPropagation();">
                            <label class="ga-checkbox-row"><input type="checkbox" checked> Optimization score</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Clicks</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Avg. CPC</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Bid strategy type</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Conv. rate</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Conversions</label>
                            <label class="ga-checkbox-row"><input type="checkbox"> Cost / conv.</label>
                            </div>
                        </div>
                        
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Performance</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> CTR</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conversion rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Quality score</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search impression share</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Engagement rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Invalid Interaction rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> General invalid click rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. target CPA</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> YouTube public views</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Video played to: 25%, 50%, 75%, 100% (Video only)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Unique search categories with clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Invalid clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. CPC</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. CPE</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. target ROAS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> TrueView view rate: In-stream, In-feed, Shorts</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Impr. (co-viewed) (Video only)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Unique search categories with conversions</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Invalid click rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> General invalid clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. CPM</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. target cost per in-app action</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Watch time</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Impr. (Abs. Top) %</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Unique search categories with impressions</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All video ad seq. impr. (Video only)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Engagements</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Invalid Interactions</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> TrueView views</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. watch time / impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Impr. (Top) %</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Setup <span class="badge bg-success" style="font-size:10px; margin-left:8px;">NEW</span></span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible ads</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of disapproved ads</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible keywords</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of disapproved keywords</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible ad groups</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible responsive search ads</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Ad strength details</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible sitelinks (legacy)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible sitelinks (upgraded)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible images (legacy)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Number of eligible images (upgraded)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Results</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Results</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Results value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Add to cart</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Begin checkout</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Page view</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Purchase</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Viewability</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Viewable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Non-viewable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Measurable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Non-measurable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Measurable cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Measurable rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. viewable CPM</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Viewable CTR</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Viewable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Non-viewable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Non-measurable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Viewable rate</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Conversions</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Conversions</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Cost / conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Original conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value / cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value / click</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value adjustment</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> New customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Win-back customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conversions (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / conv. (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Cost / all conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. value / cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. value / click</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / all conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All value adjustment</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All new customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All win-back customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> All conv. value (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / all conv. (by conv. time)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Budget simulator</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Recommended budget</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Est. add. interactions/wk (rec. budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Est. add. cost/wk (rec. budget)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Attribution</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Conversions (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Cost / conv. (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. rate (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / conv. (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value / click (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value / cost (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conversions (current model, by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Conv. value (current model, by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Value / conv. (current model, by conv. time)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Attributes</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox"> Campaign ID</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Campaign type</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Campaign subtype</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Bid strategy type</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> EU political ads</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Optimization score</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Bid strategy</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Target ROAS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Location Goal for Target IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Target Impression Share</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Target CPA</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Label</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Campaign group</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Account optimization headroom</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Max CPC Bid Limit for Target IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Impression Pixel</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Feed types</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Goals</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Competitive metrics <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost top IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost abs. top IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost top IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search lost abs. top IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search exact match IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Display impr. share</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Display lost IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Display lost IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Click share</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search impr. share</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search top IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Search abs. top IS</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Google Analytics <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> % Engaged sessions (GA4)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Events / session (GA4)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. engagement duration per session (seconds) (GA4)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Call details <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> Phone calls</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Phone impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> PTR</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Message details <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> Chats</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Message impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Chat rate</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            YouTube Earned actions <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> Earned likes</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Earned playlist additions</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Earned shares</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Earned views</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Earned subscribers</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Reach metrics <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list">
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. impr. freq. / user</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Unique users</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. impr. freq. / user (7 days) (Video only)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Avg. impr. freq. / user (30 days) (Video only)</label>
                                <label class="ga-checkbox-row"><input type="checkbox"> Frequency distribution 1+, 2+, 3+, 4+, 5+, 10+ (Video only)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Ad customizer attributes <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list" style="padding: 8px 24px 16px;">
                                <div style="font-size: 13px; color: var(--ga-text-muted);">You don't have any customizer attributes yet</div>
                            </div>
                        </div>
                        <div class="ga-col-cat-item" onclick="toggleMetricsCategory(this)">
                            Custom columns <span class="material-icons" style="font-size:20px;">expand_more</span>
                            <div class="ga-col-sub-list" style="padding: 8px 24px 16px;">
                                <div style="color:var(--ga-blue); font-weight:500; font-size:13px; cursor:pointer; margin-bottom: 8px;" onclick="openCustomColumnModal(event)">+ Custom column</div>
                                <div style="font-size: 13px; color: var(--ga-text-muted);">You don't have any custom columns yet</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ga-col-right">
                    <div class="ga-col-your-header">
                        Your columns
                        <div class="small text-muted" style="font-weight:400; margin-top:4px;">Drag and drop to reorder</div>
                    </div>
                    <div class="ga-col-your-list">
                        <div class="ga-col-your-item">
                            <span class="material-icons-outlined ga-drag-handle">lock</span>
                            Campaign
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons-outlined ga-drag-handle">lock</span>
                            Budget
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons-outlined ga-drag-handle">lock</span>
                            Status
                        </div>
                        <div style="height:1px; background:var(--ga-border); margin:8px 0;"></div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Campaign type
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            TrueView avg. CPV (Video only)
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Impr.
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Interactions
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Interaction rate
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Avg. cost
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Cost
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                    </div>
                </div>
            </div>
                </div>
                <div class="ga-modal-footer" style="justify-content: space-between; align-items: center; padding: 12px 24px; border-top: 1px solid var(--ga-border);">
                    <label class="ga-checkbox-row" style="display: flex; align-items: center; gap: 8px; margin: 0;">
                        <input type="checkbox" id="save-column-set-checkbox" onchange="toggleColumnSetName(this)">
                        <span style="font-size: 13px; color: var(--ga-text);">Save your column set (name required)</span>
                        <input type="text" id="column-set-name-input" placeholder="Enter name" style="display: none; margin-left: 8px; padding: 4px 8px; border: 1px solid var(--ga-border); border-radius: 4px; font-size: 13px; width: 200px;">
                    </label>
                <div style="display:flex; gap:12px;">
                        <button class="ga-btn-primary" onclick="applyColumnsModal()" style="padding: 8px 24px; font-size: 13px; font-weight: 500;">Apply</button>
                        <button class="ga-btn-secondary" onclick="closeColumnsModal()" style="padding: 8px 24px; font-size: 13px; font-weight: 500;">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modify Metrics Modal -->
        <div id="modal-modify-metrics" class="ga-columns-modal">
            <div class="ga-modal-header">
                <span>Modify metrics</span>
                <span class="material-icons close-btn" onclick="closeMetricsModal()" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;">close</span>
            </div>
            <div class="ga-col-modal-body">
                <div class="ga-col-left">
                    <div style="padding: 16px 24px; font-size: 14px; color: var(--ga-text); font-weight: 400;">Select metrics to add to the graph</div>
                    <div class="ga-col-search-bar">
                        <span class="material-icons" style="color:var(--ga-text-muted);">search</span>
                        <input type="text" placeholder="Search metrics" id="metrics-search-input">
                    </div>
                    <div class="ga-col-categories">
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Recommended columns</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Clicks')"> Clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. CPC')"> Avg. CPC</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost')"> Cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. target CPA')"> Avg. target CPA</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Impr.')"> Impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conversions')"> Conversions</label>
                            </div>
                        </div>
                        
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Performance</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Clicks')"> Clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'CTR')"> CTR</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Engagements')"> Engagements</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Invalid click rate')"> Invalid click rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. CPC')"> Avg. CPC</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'General invalid click rate')"> General invalid click rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'TrueView avg. CPV')"> TrueView avg. CPV</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. target cost per in-app action')"> Avg. target cost per in-app action</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'TrueView view rate (In-stream)')" checked> TrueView view rate (In-stream)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Impr. (Abs. Top) %')"> Impr. (Abs. Top) %</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost')"> Cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Interactions')"> Interactions</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Engagement rate')"> Engagement rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Invalid Interactions')"> Invalid Interactions</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'General invalid clicks')"> General invalid clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. CPE')"> Avg. CPE</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. target CPA')"> Avg. target CPA</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'TrueView views')"> TrueView views</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'TrueView view rate (In-feed)')"> TrueView view rate (In-feed)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Impr. (Top) %')"> Impr. (Top) %</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Impr.')"> Impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Interaction rate')"> Interaction rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Invalid clicks')"> Invalid clicks</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Invalid Interaction rate')"> Invalid Interaction rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. cost')"> Avg. cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. CPM')"> Avg. CPM</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. target ROAS')"> Avg. target ROAS</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'YouTube public views')"> YouTube public views</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'TrueView view rate (Shorts)')" checked> TrueView view rate (Shorts)</label>
                        </div>
                            </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Results</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                        </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Results')"> Results</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Results value')"> Results value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Add to cart')"> Add to cart</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Begin checkout')"> Begin checkout</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Page view')"> Page view</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Purchase')"> Purchase</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Viewability</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Viewable impr.')"> Viewable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Non-viewable impr.')"> Non-viewable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Measurable impr.')"> Measurable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Non-measurable impr.')"> Non-measurable impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Measurable cost')"> Measurable cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Measurable rate')"> Measurable rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. viewable CPM')"> Avg. viewable CPM</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Viewable CTR')"> Viewable CTR</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Viewable impr. distrib.')"> Viewable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Non-measurable impr. distrib.')"> Non-measurable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Non-viewable impr. distrib.')"> Non-viewable impr. distrib.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Viewable rate')"> Viewable rate</label>
                        </div>
                            </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Conversions</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                        </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conversions')"> Conversions</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost / conv.')"> Cost / conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. rate')"> Conv. rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value')"> Conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / cost')"> Conv. value / cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / click')"> Conv. value / click</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Value / conv.')"> Value / conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Value adjustment')" checked> Value adjustment</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'New customer lifetime value')"> New customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Win-back customer lifetime value')"> Win-back customer lifetime value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conversions (by conv. time)')"> Conversions (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value (by conv. time)')"> Conv. value (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Value / conv. (by conv. time)')"> Value / conv. (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost / all conv.')"> Cost / all conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'All conv. rate')"> All conv. rate</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'All conv.')"> All conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'All conv. value')"> All conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'All conv. value / cost')"> All conv. value / cost</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'All value adjustment')" checked> All value adjustment</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Attribution</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <div style="font-size: 12px; font-weight: 500; color: var(--ga-text-muted); padding: 8px 0 4px 0; text-transform: uppercase; letter-spacing: 0.5px;">Platform Comparable</div>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. (Platform Comparable)')"> Conv. (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value (Platform Comparable)')"> Conv. value (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / Conversions (Platform Comparable)')"> Conv. value / Conversions (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / Conversions (Platform comparable and by conv. time)')" checked> Conv. value / Conversions (Platform comparable and by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost / Conv. (Platform Comparable)')"> Cost / Conv. (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / Cost (Platform Comparable)')"> Conv. value / Cost (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. (Platform comparable and by conv. time)')"> Conv. (Platform comparable and by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. rate (Platform Comparable)')"> Conv. rate (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / click (Platform Comparable)')"> Conv. value / click (Platform Comparable)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value (Platform comparable and by conv. time)')"> Conv. value (Platform comparable and by conv. time)</label>
                                <div style="font-size: 12px; font-weight: 500; color: var(--ga-text-muted); padding: 16px 0 4px 0; text-transform: uppercase; letter-spacing: 0.5px;">Attribution</div>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conversions (current model)')"> Conversions (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cost / conv. (current model)')"> Cost / conv. (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. rate (current model)')"> Conv. rate (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value (current model)')"> Conv. value (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Value / conv. (current model)')"> Value / conv. (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / click (current model)')" checked> Conv. value / click (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value / cost (current model)')"> Conv. value / cost (current model)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conversions (current model, by conv. time)')"> Conversions (current model, by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Conv. value (current model, by conv. time)')"> Conv. value (current model, by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Value / conv. (current model, by conv. time)')"> Value / conv. (current model, by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cross-device conv.')"> Cross-device conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cross-device conv. value')"> Cross-device conv. value</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cross-device conv. (by conv. time)')"> Cross-device conv. (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Cross-device conv. value (by conv. time)')"> Cross-device conv. value (by conv. time)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'View-through conv.')"> View-through conv.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Customer acquisition cost')"> Customer acquisition cost</label>
                        </div>
                            </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Competitive metrics</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                        </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search impr. share')"> Search impr. share</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search top IS')"> Search top IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search lost IS (rank)')"> Search lost IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search lost top IS (rank)')"> Search lost top IS (rank)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search lost IS (budget)')"> Search lost IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Search exact match IS')"> Search exact match IS</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Display impr. share')"> Display impr. share</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Click share')"> Click share</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Display lost IS (budget)')"> Display lost IS (budget)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Display lost IS (rank)')"> Display lost IS (rank)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Google Analytics</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, '% Engaged sessions (GA4)')"> % Engaged sessions (GA4)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Events / session (GA4)')"> Events / session (GA4)</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Avg. engagement duration per session (seconds) (GA4)')"> Avg. engagement duration per session (seconds) (GA4)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Call details</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Phone calls')"> Phone calls</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Phone impr.')"> Phone impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'PTR (Phone-through rate)')"> PTR (Phone-through rate)</label>
                            </div>
                        </div>
                        <div class="ga-col-cat-item">
                            <div class="ga-col-cat-header" onclick="toggleMetricsCategory(this.closest('.ga-col-cat-item'), event)">
                                <span>Message details</span>
                                <span class="material-icons" style="font-size:20px;">expand_more</span>
                            </div>
                            <div class="ga-col-sub-list" onclick="event.stopPropagation();">
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Chats')"> Chats</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Message impr.')"> Message impr.</label>
                                <label class="ga-checkbox-row"><input type="checkbox" onchange="handleMetricCheckbox(this, 'Chat rate')"> Chat rate</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ga-col-right">
                    <div class="ga-col-your-header">
                        Your columns
                        <div class="small text-muted" style="font-weight:400; margin-top:4px;">Drag and drop to reorder</div>
                    </div>
                    <div class="ga-col-your-list">
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            TrueView view rate (In-stream)
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Value adjustment
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            All value adjustment
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            TrueView view rate (Shorts)
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Conv. value / Conversions (Platform comparable and by conv. time)
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                        <div class="ga-col-your-item">
                            <span class="material-icons ga-drag-handle">drag_indicator</span>
                            Conv. value / click (current model)
                            <span class="material-icons-outlined ga-col-remove">cancel</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ga-modal-footer" style="justify-content: flex-end;">
                <div style="display:flex; gap:12px;">
                    <button class="ga-apply-btn" onclick="applyMetricsFilters()">Apply</button>
                    <button class="ga-apply-btn" style="color:var(--ga-text);" onclick="closeMetricsModal()">Cancel</button>
                </div>
            </div>
        </div>

        <!-- Create Custom Column Modal -->
        <div id="modal-custom-column" class="ga-custom-column-modal">
            <div class="ga-modal-header">
                <span>Create a custom column</span>
                <span class="material-icons close-btn" onclick="closeCustomColumnModal(event)">close</span>
            </div>
            <div class="ga-custom-col-body">
                <!-- Owner Section -->
                <div class="ga-custom-col-owner-section">
                    <div class="ga-custom-col-field" style="width: 25%;">
                        <label class="ga-custom-col-label">Owner</label>
                        <select class="ga-custom-col-select" id="custom-col-owner" style="width: 100%;">
                            <option>colladome it network solutions pvt ltd (148-644-0441)</option>
                            <option>Tbs Studio 884-829-8011</option>
                        </select>
                    </div>
                    <div class="ga-custom-col-info">
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-blue);">info</span>
                        <span style="font-size: 13px; color: var(--ga-text);">This custom column will be available to all users of account colladome it network solutions pvt ltd (148-644-0441) and its manager accounts. When creating this custom column, you may reference custom columns owned by colladome it network solutions pvt ltd (148-644-0441).</span>
                    </div>
                </div>

                <!-- Name and Description Section -->
                <div class="ga-custom-col-form-row">
                    <div class="ga-custom-col-field">
                        <label class="ga-custom-col-label">Name*</label>
                        <input type="text" class="ga-custom-col-input" id="custom-col-name" placeholder="Enter a name" maxlength="40">
                        <div class="ga-custom-col-char-count">
                            <span id="custom-col-name-count">0</span>/40
                        </div>
                    </div>
                    <div class="ga-custom-col-field">
                        <label class="ga-custom-col-label">
                            Description (optional)
                            <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted); vertical-align: middle; margin-left: 4px;">info</span>
                        </label>
                        <input type="text" class="ga-custom-col-input" id="custom-col-desc" placeholder="Enter description" maxlength="180">
                        <div class="ga-custom-col-char-count">
                            <span id="custom-col-desc-count">0</span>/180
                        </div>
                    </div>
                    <div class="ga-custom-col-field">
                        <label class="ga-custom-col-label">Data format</label>
                        <select class="ga-custom-col-select" id="custom-col-format">
                            <option>Number (123)</option>
                            <option>Percent (%)</option>
                            <option>Money (₹)</option>
                            <option>Text (abc)</option>
                            <option>True/False</option>
                            <option>Date</option>
                        </select>
                    </div>
                </div>

                <!-- Formula Builder Section -->
                <div class="ga-custom-col-formula-section">
                    <div class="ga-custom-col-formula-header">
                        <div class="ga-custom-col-formula-buttons">
                            <button class="ga-formula-btn" onclick="addToFormula('column')">+ Column</button>
                            <button class="ga-formula-btn" onclick="addToFormula('function')">+ Function</button>
                            <button class="ga-formula-btn" onclick="addToFormula('(')">(</button>
                            <button class="ga-formula-btn" onclick="addToFormula(')')">)</button>
                            <button class="ga-formula-btn" onclick="addToFormula('+')">+</button>
                            <button class="ga-formula-btn" onclick="addToFormula('-')">-</button>
                            <button class="ga-formula-btn" onclick="addToFormula('*')">×</button>
                            <button class="ga-formula-btn" onclick="addToFormula('/')">÷</button>
                        </div>
                        <div class="ga-custom-col-view-toggle">
                            <button class="ga-view-toggle-btn active" id="toggle-visual" onclick="toggleFormulaView('visual')">
                                <span class="material-icons" style="font-size: 18px;">view_list</span>
                                Visual
                            </button>
                            <button class="ga-view-toggle-btn" id="toggle-text" onclick="toggleFormulaView('text')">
                                <span class="material-icons" style="font-size: 18px;">code</span>
                                Text
                            </button>
                        </div>
                    </div>

                    <div class="ga-custom-col-formula-content">
                        <!-- Left Panel - Columns/Functions -->
                        <div class="ga-custom-col-left-panel">
                            <div class="ga-custom-col-categories">
                                <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                    <span>Columns</span>
                                    <span class="material-icons">expand_more</span>
                                </div>
                                <div class="ga-custom-col-sub-list">
                                    <div class="ga-custom-col-cat-item expanded" onclick="toggleCustomColCategory(this)">
                                        <span>Performance</span>
                                        <span class="material-icons">expand_less</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list show">
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Clicks')">Clicks</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('CTR')">CTR</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Impr.')">Impr.</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Cost')">Cost</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Avg. CPM')">Avg. CPM</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Conversions</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Cost / conv.')">Cost / conv.</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Conversion rate')">Conversion rate</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Conversions (by conv. time)')">Conversions (by conv. time)</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Conversions')">Conversions</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Brand Lift</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Competitive metrics</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Display impr. share')">Display impr. share</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Click share')">Click share</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Search impr. share')">Search impr. share</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Search Lost IS (budget)')">Search Lost IS (budget)</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Display Lost IS (budget)')">Display Lost IS (budget)</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Search Lost IS (rank)')">Search Lost IS (rank)</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Call details</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Phone calls')">Phone calls</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Phone impr.')">Phone impr.</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('PTR')">PTR</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Attributes</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Campaign name')">Campaign name</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Ad group name')">Ad group name</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Daily Budget')">Daily Budget</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Keyword')">Keyword</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Max. CPC')">Max. CPC</div>
                                        <div class="ga-custom-col-item" onclick="addColumnToFormula('Campaign status')">Campaign status</div>
                                    </div>
                                </div>
                                <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                    <span>Functions</span>
                                    <span class="material-icons">expand_more</span>
                                </div>
                                <div class="ga-custom-col-sub-list">
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Logic</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('if')">if(condition, if_true, if_false)</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('and')">and</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('or')">or</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Text</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('concat')">concat</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('is_empty')">is_empty("text")</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('trim')">trim</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('starts_with')">starts_with</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Arithmetic</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('round')">round</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('ceiling')">ceiling(x)</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('floor')">floor</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Conversion</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('to_text')">to_text</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('to_number')">to_number(value)</div>
                                    </div>
                                    <div class="ga-custom-col-cat-item" onclick="toggleCustomColCategory(this)">
                                        <span>Date</span>
                                        <span class="material-icons">expand_more</span>
                                    </div>
                                    <div class="ga-custom-col-sub-list">
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('date')">date</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('day')">day</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('month')">month(date)</div>
                                        <div class="ga-custom-col-item" onclick="addFunctionToFormula('quarter')">quarter</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Center Panel - Formula Input -->
                        <div class="ga-custom-col-center-panel">
                            <div class="ga-custom-col-formula-input-container">
                                <div class="ga-custom-col-formula-placeholder" id="formula-placeholder">To build a formula, add columns and functions, or start typing</div>
                                <div class="ga-custom-col-formula-display" id="formula-display" style="display: none;"></div>
                                <textarea class="ga-custom-col-formula-textarea" id="formula-textarea" style="display: none;" placeholder="To build a formula, add columns and functions, or start typing"></textarea>
                            </div>
                            <div class="ga-custom-col-error" id="formula-error" style="display: none;">To save your custom column, enter a valid formula</div>
                        </div>

                        <!-- Right Panel - Formula Ideas -->
                        <div class="ga-custom-col-right-panel">
                            <div class="ga-custom-col-formula-ideas">
                                <div class="ga-formula-idea-item">
                                    <div class="ga-formula-idea-header">
                                        <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted);">info</span>
                                        <span style="font-weight: 500; font-size: 13px;">Lost impr. share due to budget</span>
                                        <button class="ga-formula-insert-btn" onclick="insertFormulaIdea('lost_impression')">Insert</button>
                                    </div>
                                    <div class="ga-formula-idea-formula">
                                        if(or( Search Lost IS (budget) > 0, Display Lost IS (budget) > 0), "Impr. limited by budget", "No lost impr. share due to budget")
                                    </div>
                                </div>
                                <div class="ga-formula-idea-item">
                                    <div class="ga-formula-idea-header">
                                        <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted);">info</span>
                                        <span style="font-weight: 500; font-size: 13px;">Device click summary</span>
                                        <button class="ga-formula-insert-btn" onclick="insertFormulaIdea('device_click')">Insert</button>
                                    </div>
                                    <div class="ga-formula-idea-formula">
                                        concat("Mobile: ", to_text( Clicks: Mobile phones ), "Desktop: ", to_text( Clicks: Computers ))
                                    </div>
                                </div>
                                <div class="ga-formula-idea-item">
                                    <div class="ga-formula-idea-header">
                                        <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted);">info</span>
                                        <span style="font-weight: 500; font-size: 13px;">Avg. daily cost (last 7 days)</span>
                                        <button class="ga-formula-insert-btn" onclick="insertFormulaIdea('avg_daily_cost')">Insert</button>
                                    </div>
                                    <div class="ga-formula-idea-formula">
                                        Cost: Last 7 days / 7
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ga-modal-footer" style="justify-content: space-between;">
                <label class="ga-checkbox-row"><input type="checkbox" id="save-column-set"> Save your column set (name required)</label>
                <div style="display:flex; gap:12px;">
                    <button class="ga-apply-btn" style="color:var(--ga-text);" onclick="closeCustomColumnModal(event)">Cancel</button>
                    <button class="ga-apply-btn" id="save-custom-col-btn" onclick="saveCustomColumn()">Save</button>
                </div>
            </div>
        </div>

    </div>

    <!-- Main -->
    <div class="ga-main">
        <div class="ga-page-header">
            <h1 class="ga-page-title">Campaigns</h1>
            <div class="ga-date-controls" style="position: relative;">
                <div class="text-muted small" style="font-size:13px;">Custom</div>
                <div class="ga-date-range" onclick="toggleDropdown('dropdown-datepicker', this)">
                    <span>Dec 12 - 13, 2025</span>
                    <span class="material-icons" style="font-size:18px; margin-left:8px;">arrow_drop_down</span>
                </div>
                
                <!-- Date Picker Dropdown -->
                <div id="dropdown-datepicker" class="ga-date-picker-menu">
                    <div class="ga-dp-body">
                        <div class="ga-dp-sidebar">
                            <div class="ga-dp-item" data-range="today">Today</div>
                            <div class="ga-dp-item" data-range="yesterday">Yesterday</div>
                            <div class="ga-dp-item" data-range="this-week">This week (Sun - Today)</div>
                            <div class="ga-dp-item" data-range="last-7">Last 7 days</div>
                            <div class="ga-dp-item" data-range="last-week">Last week (Sun - Sat)</div>
                            <div class="ga-dp-item" data-range="last-14">Last 14 days</div>
                            <div class="ga-dp-item" data-range="this-month">This month</div>
                            <div class="ga-dp-item" data-range="last-30">Last 30 days</div>
                            <div class="ga-dp-item" data-range="last-month">Last month</div>
                            <div class="ga-dp-item" data-range="all-time">All time</div>
                        </div>
                        <div class="ga-dp-main">
                            <div class="ga-dp-inputs">
                                <div class="ga-dp-input-group">
                                    <div class="ga-dp-label">Start date</div>
                                    <div class="ga-dp-date-display" id="dp-start-date">12/12/2025</div>
                                </div>
                                <div class="ga-dp-input-group">
                                    <div class="ga-dp-label">End date</div>
                                    <div class="ga-dp-date-display" id="dp-end-date">13/12/2025</div>
                                </div>
                            </div>
                            <div class="ga-dp-calendars">
                                <div class="ga-calendar" id="calendar-1">
                                    <div class="ga-cal-header">
                                        <span class="material-icons ga-cal-prev" style="font-size:16px; cursor:pointer;">chevron_left</span>
                                        <span class="ga-cal-month-year"></span>
                                        <span style="width: 24px; flex-shrink: 0;"></span>
                                    </div>
                                    <div class="ga-cal-grid" id="cal-grid-1"></div>
                                    </div>
                                <div class="ga-calendar" id="calendar-2">
                                    <div class="ga-cal-header">
                                        <span style="width: 24px; flex-shrink: 0;"></span>
                                        <span class="ga-cal-month-year"></span>
                                        <span class="material-icons ga-cal-next" style="font-size:16px; cursor:pointer;">chevron_right</span>
                                    </div>
                                    <div class="ga-cal-grid" id="cal-grid-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ga-dp-footer">
                        <div style="margin-right:auto; display:flex; align-items:center; gap:8px;">
                            <span style="font-size:13px;">Compare</span>
                            <span class="material-icons ga-compare-toggle" style="color:#bdc1c6; font-size:24px; cursor:pointer;">toggle_off</span>
                        </div>
                        <button class="ga-apply-btn ga-dp-cancel" style="color:var(--ga-text);">Cancel</button>
                        <button class="ga-apply-btn ga-dp-apply">Apply</button>
                    </div>
                </div>

                <span class="material-icons ga-date-nav-btn" style="font-size:20px;">chevron_left</span>
                <span class="material-icons ga-date-nav-btn" style="font-size:20px;">chevron_right</span>
                <a href="#" style="font-size:13px; text-decoration:none; color:var(--ga-blue); font-weight:500;">Show last 30 days</a>
            </div>
        </div>

        <div class="ga-tabs">
            <div class="ga-tab active" onclick="switchTab('campaigns', this, event)">CAMPAIGNS</div>
            <div class="ga-tab" onclick="switchTab('drafts', this, event)">DRAFTS</div>
            <div class="ga-tab" onclick="switchTab('settings', this, event)">SETTINGS</div>
        </div>
        
        <!-- Metrics Dashboard -->
        <div id="metrics-dashboard" class="ga-metrics-dashboard" style="display:none;">
            <div class="ga-metrics-top">
                <div class="ga-metrics-cards" id="metrics-cards-container">
                    <!-- Set 1 -->
                    <div class="ga-metric-card active">
                        <div class="ga-metric-title">TrueView view rate (In-stream)</div>
                        <div class="ga-metric-value">&mdash;</div>
                        <div class="ga-metric-sub">&mdash;</div>
                    </div>
                    <div class="ga-metric-card">
                        <div class="ga-metric-title">Value adjustment</div>
                        <div class="ga-metric-value">0.00</div>
                        <div class="ga-metric-sub"><span class="material-icons ga-metric-arrow-up">arrow_upward</span> 0.00</div>
                    </div>
                    <div class="ga-metric-card">
                        <div class="ga-metric-title">All value adjustment</div>
                        <div class="ga-metric-value">0.00</div>
                        <div class="ga-metric-sub"><span class="material-icons ga-metric-arrow-up">arrow_upward</span> 0.00</div>
                    </div>
                    <div class="ga-metric-card">
                        <div class="ga-metric-title">TrueView view rate (Shorts)</div>
                        <div class="ga-metric-value">&mdash;</div>
                        <div class="ga-metric-sub">&mdash;</div>
                    </div>
                    <div class="ga-metric-card">
                        <div class="ga-metric-title">Conv. value / Conversions (Platform comparable and by conv. time)</div>
                        <div class="ga-metric-value">0.00</div>
                        <div class="ga-metric-sub"><span class="material-icons ga-metric-arrow-up">arrow_upward</span> 0.00</div>
                    </div>
                </div>
                
                <!-- Extra Card (Hidden by default) -->
                <div class="ga-metric-card" id="extra-metric-card" style="display:none; background: #d93025; color: white; border-bottom: 2px solid #d93025; min-width: 200px;">
                    <div class="ga-metric-title" style="color: white;">Conv. value / click (current model)</div>
                    <div class="ga-metric-value" style="color: white;">0.00</div>
                    <div class="ga-metric-sub" style="color: white;">&mdash;</div>
                </div>

                <div class="ga-metrics-scroll-btn" onclick="toggleExtraMetrics()">
                    <span class="material-icons">chevron_right</span>
                </div>
                <div class="ga-metrics-actions">
                    <button class="ga-metric-action-btn" onclick="showMetricsModal()">
                        <span class="material-icons-outlined">tune</span>
                        Metrics
                </button>
                    <div style="position:relative;">
                        <button class="ga-metric-action-btn" onclick="toggleDropdown('dropdown-adjust', this)">
                            <span class="material-icons-outlined">tune</span>
                            Adjust
                        </button>
                        <!-- Adjust Dropdown -->
                        <div id="dropdown-adjust" class="ga-nested-dropdown" style="left:auto; right:0; width:280px;">
                            <div class="ga-dd-section-label">Adjust</div>
                            <div class="ga-nested-item" onclick="toggleAdjustOption(this, 'date-range')">
                                <span class="material-icons adjust-check-icon" style="font-size:16px; margin-right:8px; color:var(--ga-blue);">check</span>
                                Date range
                </div>
                            <div class="ga-nested-item" onclick="toggleAdjustOption(this, 'compare')">
                                <span class="material-icons adjust-check-icon" style="font-size:16px; margin-right:8px; color:var(--ga-blue);">check</span>
                                Compare
                            </div>
                            <div class="ga-nested-item" onclick="toggleAdjustOption(this, 'conversion-delay')">
                                <span class="material-icons adjust-check-icon" style="font-size:16px; margin-right:8px; color:var(--ga-blue);">check</span>
                                Conversion delay
                            </div>
                            <div class="ga-nested-item" onclick="toggleAdjustOption(this, 'performance-anomaly')">
                                <span class="material-icons adjust-check-icon" style="font-size:16px; margin-right:8px; color:var(--ga-blue);">check</span>
                                Performance anomaly insights
                            </div>
                            <div class="ga-nested-item" onclick="toggleAdjustOption(this, 'notes')">
                                <span class="material-icons adjust-check-icon" style="font-size:16px; margin-right:8px; color:var(--ga-blue);">check</span>
                                Notes
                            </div>
                            <div style="height:1px; background:var(--ga-border); margin:4px 0;"></div>
                            <div class="ga-nested-item has-submenu" onmouseenter="showAdjustSubmenu(this, 'time-period')" onmouseleave="hideAdjustSubmenu(this, 'time-period')">
                                <span id="time-period-label">Time period</span>
                                <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                                <div class="ga-submenu" id="submenu-time-period" style="left:-100%; margin-left:-4px; display:none;">
                                    <div class="ga-nested-item" onclick="selectTimePeriod('Daily', this)">Daily</div>
                                    <div class="ga-nested-item" onclick="selectTimePeriod('Weekly', this)">Weekly</div>
                                    <div class="ga-nested-item" onclick="selectTimePeriod('Monthly', this)">Monthly</div>
                                    <div class="ga-nested-item" onclick="selectTimePeriod('Quarterly', this)">Quarterly</div>
                                    <div class="ga-nested-item" onclick="selectTimePeriod('Yearly', this)">Yearly</div>
                                </div>
                            </div>
                            <div class="ga-nested-item has-submenu" onmouseenter="showAdjustSubmenu(this, 'chart-type')" onmouseleave="hideAdjustSubmenu(this, 'chart-type')">
                                <span id="chart-type-label">Chart type</span>
                                <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                                <div class="ga-submenu" id="submenu-chart-type" style="left:-100%; margin-left:-4px; display:none;">
                                    <div class="ga-nested-item" onclick="selectChartType('Line', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">show_chart</span>
                                        Line
                            </div>
                                    <div class="ga-nested-item" onclick="selectChartType('Bar', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">bar_chart</span>
                                        Bar
                        </div>
                                    <div class="ga-nested-item" onclick="selectChartType('Area', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">area_chart</span>
                                        Area
                    </div>
                                    <div class="ga-nested-item" onclick="selectChartType('Column', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">stacked_bar_chart</span>
                                        Column
                                    </div>
                                    <div class="ga-nested-item" onclick="selectChartType('Pie', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">pie_chart</span>
                                        Pie
                                    </div>
                                    <div class="ga-nested-item" onclick="selectChartType('Scatter', this)">
                                        <span class="material-icons" style="font-size:16px; margin-right:8px; color:var(--ga-text-muted);">scatter_plot</span>
                                        Scatter
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="position:relative;">
                        <button class="ga-metric-action-btn" onclick="toggleDropdown('dropdown-chart-download', this)">
                        <span class="material-icons-outlined">download</span>
                        Download
                </button>
                        <!-- Download Dropdown -->
                        <div id="dropdown-chart-download" class="ga-download-dropdown">
                            <div class="ga-dd-header-item">
                                <span class="material-icons-outlined">open_in_new</span>
                                Open in Report Editor
                            </div>
                            <div class="ga-nested-item">Excel .csv</div>
                            <div class="ga-nested-item">.csv</div>
                            <div class="ga-nested-item">.tsv</div>
                            <div class="ga-nested-item">.pdf</div>
                            <div class="ga-nested-item">.xlsx</div>
                            <div class="ga-nested-item">.xml</div>
                            <div class="ga-nested-item">Google Sheets</div>
                            <div class="ga-nested-item">Email now</div>
                            <div class="ga-nested-item">Schedule</div>
                            <div class="ga-nested-item">More options</div>
                        </div>
                    </div>
                    <button class="ga-metric-action-btn" onclick="toggleChartExpand()">
                        <span class="material-icons-outlined">fullscreen</span>
                        Expand
                    </button>
            </div>
        </div>
            <div id="chart-section-wrapper" class="ga-chart-section-wrapper">
            <div class="ga-chart-expand-header">
                <div class="ga-chart-expand-title">Chart</div>
                <span class="material-icons ga-chart-expand-close" onclick="toggleChartExpand()">close</span>
        </div>
            <div class="ga-chart-area" style="position:relative;">
                <div class="ga-chart-line" style="bottom:20px; opacity:1; background:var(--ga-border);"></div>
                
                <div style="position:absolute; left:10px; top:10px; font-size:11px; color:var(--ga-text-muted);">100.00%</div>
                <div style="position:absolute; left:10px; top:90px; font-size:11px; color:var(--ga-text-muted);">50.00%</div>
                <div style="position:absolute; left:10px; bottom:25px; font-size:11px; color:var(--ga-text-muted);">0.00%</div>
                
                <div class="ga-chart-label-x" style="left:20px;">Dec 12, 2025</div>
                <div class="ga-chart-label-x" style="right:20px;">Dec 13, 2025</div>
                
                <div style="position:absolute; bottom:20px; left:0; right:0; height:2px; background:#d93025;"></div>

                <!-- Chart Tooltip Trigger Point -->
                <div class="ga-chart-point" style="position:absolute; bottom:20px; left:50%; width:8px; height:8px; background:#d93025; border-radius:50%; transform:translate(-50%, 4px); cursor:pointer; z-index:10;" onmouseover="showChartTooltip()" onmouseout="hideChartTooltip()" onclick="openAddNoteModal(); event.stopPropagation();"></div>
                <div class="ga-chart-vline" style="position:absolute; bottom:20px; left:50%; width:1px; height:180px; border-left:1px dashed #d93025; display:none; pointer-events:none;"></div>

                <!-- Chart Tooltip -->
                <div id="ga-chart-tooltip" style="position:absolute; top:40px; left:52%; background:var(--ga-surface); border:1px solid var(--ga-border); box-shadow:0 2px 6px rgba(0,0,0,0.15); padding:16px; border-radius:8px; z-index:20; display:none; width:280px; min-width:280px;">
                    <div style="font-weight:500; margin-bottom:12px; font-size:14px; color:var(--ga-text);">Thu, Dec 11, 2025</div>
                    <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:12px; height:2px; background:#1a73e8; border-radius:1px;"></div>
                            <span style="color:var(--ga-text);">Shorts</span>
            </div>
                        <span style="color:var(--ga-text-muted);">--</span>
            </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:12px; height:2px; background:#d93025; border-radius:1px;"></div>
                            <span style="color:var(--ga-text);">Conv. value / Conversions (Platform comparable and by conv. time)</span>
                        </div>
                        <span style="color:var(--ga-text-muted);">0.00</span>
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:12px; height:2px; background:#ff9800; border-radius:1px;"></div>
                            <span style="color:var(--ga-text);">In-stream</span>
                        </div>
                        <span style="color:var(--ga-text-muted);">--</span>
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px; margin-bottom:12px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:12px; height:2px; background:#34a853; border-radius:1px;"></div>
                            <span style="color:var(--ga-text);">All value adjustment</span>
                        </div>
                        <span style="color:var(--ga-text-muted);">0.00</span>
                    </div>
                    <div style="font-size:12px; color:var(--ga-text-muted); margin-bottom:8px; padding-top:8px; border-top:1px solid var(--ga-border);">To add a note, <strong>click</strong> on the chart</div>
                    <a href="#" onclick="openAddNoteModal(); event.stopPropagation(); return false;" style="font-size:13px; color:var(--ga-blue); text-decoration:none; font-weight:500; cursor: pointer;">Add note</a>
            </div>
            </div>
            </div>
            </div>

        <!-- Alert Bar -->
        <div class="ga-alert-bar">
            <span class="material-icons-outlined ga-alert-icon">info</span>
            <div style="flex:1;">
                <strong>Improve your Performance Max asset groups:</strong> Get more conversions by adding or improving your assets
                <span class="material-icons-outlined help-icon">help_outline</span>
            </div>
            <button class="ga-alert-btn">View</button>
            <span class="material-icons" style="color:var(--ga-text-muted); cursor:pointer;">more_vert</span>
        </div>

        <div class="ga-toolbar">
            <div class="ga-toolbar-left">
                <button class="ga-fab" onclick="handleNewButtonClick(event); return false;">
                    <span class="material-icons">add</span>
                </button>
                <div class="ga-filter-bar" onclick="toggleFilterMenuClick(event)" style="cursor: pointer;" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){toggleFilterMenuClick(event);}">
                    <span class="material-icons-outlined" style="font-size:20px; pointer-events: none;">filter_list</span>
                    <span style="pointer-events: none;">Add filter</span>
                </div>
            </div>
            <div class="ga-toolbar-right">
                 <div style="position:relative;">
                    <button class="ga-icon-btn" onclick="toggleDropdown('dropdown-search-toolbar', this)">
                        <span class="material-icons">search</span>
                        Search
                    </button>
                    <!-- Search Dropdown -->
                    <div id="dropdown-search-toolbar" class="ga-search-dropdown">
                        <div class="ga-search-header">
                            <span class="material-icons" style="color:var(--ga-text-muted);">search</span>
                            <input type="text" placeholder="Find campaigns" id="toolbar-search-input">
                        </div>
                        <div class="ga-recent-header">Recent campaigns</div>
                        <div class="ga-nested-item" data-campaign="Video views - 2025-10-11">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">movie</span>
                            Video views - 2025-10-11
                        </div>
                        <div class="ga-nested-item" data-campaign="Campaign #1">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">show_chart</span>
                            Campaign #1
                        </div>
                        <div class="ga-nested-item" data-campaign="Search campaign - Tbs Studio@3 oct">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">search</span>
                            Search campaign - Tbs Studio@3 oct
                        </div>
                        <div class="ga-nested-item" data-campaign="Performance Max-2">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">show_chart</span>
                            Performance Max-2
                        </div>
                        <div class="ga-nested-item" data-campaign="Search-2">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">search</span>
                            Search-2
                        </div>
                        <div class="ga-nested-item" data-campaign="Summer Sale 2025">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">search</span>
                            Summer Sale 2025
                        </div>
                        <div class="ga-nested-item" data-campaign="Brand Awareness Campaign">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">image</span>
                            Brand Awareness Campaign
                        </div>
                        <div class="ga-nested-item" data-campaign="Holiday Shopping 2025">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">show_chart</span>
                            Holiday Shopping 2025
                        </div>
                        <div class="ga-nested-item" data-campaign="Product Launch Video">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">movie</span>
                            Product Launch Video
                        </div>
                        <div class="ga-nested-item" data-campaign="Remarketing - Cart Abandoners">
                            <span class="material-icons-outlined" style="margin-right:12px; color:var(--ga-text-muted);">image</span>
                            Remarketing - Cart Abandoners
                        </div>
                    </div>
                </div>
                <div style="position:relative;">
                    <button class="ga-icon-btn" onclick="toggleDropdown('dropdown-segment', this)">
                        <span class="material-icons">segment</span>
                        Segment
                    </button>
                    <!-- Segment Dropdown -->
                    <div id="dropdown-segment" class="ga-nested-dropdown">
                        <div class="ga-dd-section-label">Segment</div>
                        <div class="ga-nested-item">None</div>
                        <div class="ga-nested-item has-submenu">
                            Time
                            <span class="material-icons" style="font-size:16px;">arrow_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Hour of the day</div>
                                <div class="ga-nested-item">Day</div>
                                <div class="ga-nested-item">Week</div>
                                <div class="ga-nested-item">Month</div>
                                <div class="ga-nested-item">Quarter</div>
                                <div class="ga-nested-item">Year</div>
                                <div class="ga-nested-item">Day of the week</div>
                            </div>
                        </div>
                        <div class="ga-nested-item">Click type</div>
                        <div class="ga-nested-item has-submenu">
                            Conversions
                            <span class="material-icons" style="font-size:16px;">arrow_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Conversion action</div>
                                <div class="ga-nested-item">Conversion category</div>
                                <div class="ga-nested-item">Conversion source</div>
                                <div class="ga-nested-item">Ad event type</div>
                                <div class="ga-nested-item">Conversion adjustment</div>
                                <div class="ga-nested-item">Days to conversion</div>
                                <div class="ga-nested-item">Days to conversion or adjustment</div>
                                <div class="ga-nested-item">New vs. returning customers</div>
                                <div class="ga-nested-item">Value rule adjustment</div>
                                <div class="ga-nested-item">Custom variables</div>
                            </div>
                        </div>
                        <div class="ga-nested-item">Device</div>
                        <div class="ga-nested-item">Network (with search partners)</div>
                        <div class="ga-nested-item">Top vs. Other</div>
                        <div class="ga-nested-item">Ad destination</div>
                        <div class="ga-nested-item">Ad format</div>
            </div>
        </div>

                <button class="ga-icon-btn" onclick="showColumnsModal()">
                    <span class="material-icons-outlined">view_column</span>
                    Columns
                </button>
                
                <div style="position:relative;">
                    <button class="ga-icon-btn" onclick="toggleDropdown('dropdown-reports', this)">
                        <span class="material-icons-outlined">insert_chart_outlined</span>
                        Reports
                    </button>
                    <!-- Reports Dropdown -->
                    <div id="dropdown-reports" class="ga-reports-dropdown">
                        <div class="ga-nested-item has-submenu">
                            Performance summary
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Campaigns</div>
                                <div class="ga-nested-item">Ad groups</div>
                                <div class="ga-nested-item">Search keywords</div>
                                <div class="ga-nested-item">Search terms</div>
                            </div>
                        </div>
                        
                        <div class="ga-nested-item has-submenu">
                            Goals and conversions
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Conversions</div>
                                <div class="ga-nested-item">Conversion action</div>
                                <div class="ga-nested-item">Conversion category</div>
                                <div class="ga-nested-item">Conversion source</div>
                            </div>
                        </div>
                        
                        <div class="ga-nested-item has-submenu">
                            When and where ads showed
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Locations</div>
                                <div class="ga-nested-item">Ad schedule</div>
                                <div class="ga-nested-item">Devices</div>
                            </div>
                        </div>
                        
                        <div class="ga-nested-item has-submenu">
                            Competitive visibility
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Auction insights - search</div>
                                <div class="ga-nested-item">Auction insights - shopping</div>
                            </div>
                        </div>
                        
                        <div class="ga-nested-item has-submenu">
                            Ads and assets 
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Ads performance</div>
                                <div class="ga-nested-item">Call details</div>
                                <div class="ga-nested-item">Video viewability</div>
                                <div class="ga-nested-item">Landing pages</div>
                                <div class="ga-nested-item">Message details</div>
                                <div class="ga-nested-item">Legacy assets</div>
                                <div class="ga-nested-item">Upgraded assets</div>
                            </div>
                        </div>
                        
                        <div class="ga-nested-item has-submenu">
                            Billing 
                            <span class="material-icons" style="font-size:16px; margin-left:auto; color:var(--ga-text-muted);">chevron_right</span>
                            <div class="ga-submenu">
                                <div class="ga-nested-item">Billed cost</div>
                                <div class="ga-nested-item">Free clicks</div>
                            </div>
                        </div>
                    </div>
                </div>
               
                <div style="position:relative;">
                    <button class="ga-icon-btn" onclick="toggleDropdown('dropdown-download', this)">
                        <span class="material-icons-outlined">download</span>
                        Download
                    </button>
                    <!-- Download Dropdown -->
                    <div id="dropdown-download" class="ga-download-dropdown">
                        <div class="ga-dd-header-item">
                            <span class="material-icons-outlined">open_in_new</span>
                            Open in Report Editor
                        </div>
                        <div class="ga-nested-item">Excel .csv</div>
                        <div class="ga-nested-item">.csv</div>
                        <div class="ga-nested-item">.tsv</div>
                        <div class="ga-nested-item">.pdf</div>
                        <div class="ga-nested-item">.xlsx</div>
                        <div class="ga-nested-item">.xml</div>
                        <div class="ga-nested-item">Google Sheets</div>
                        <div class="ga-nested-item">Email now</div>
                        <div class="ga-nested-item">Schedule</div>
                        <div class="ga-nested-item">More options</div>
                    </div>
                </div>

                <button class="ga-icon-btn" onclick="toggleTableExpand()">
                    <span class="material-icons-outlined" id="expand-icon" style="font-size: 15px;">open_in_full</span>
                    <span id="expand-text" style="font-size: 10px;">Expand</span>
                </button>
                
                <div style="position:relative;">
                    <button class="ga-icon-btn" onclick="toggleDropdown('dropdown-more', this)">
                        <span class="material-icons-outlined">more_vert</span>
                        More
                    </button>
                    <!-- More Dropdown -->
                    <div id="dropdown-more" class="ga-more-dropdown">
                        <div class="ga-nested-item">
                            <span class="material-icons-outlined" style="font-size:18px; margin-right:12px;">content_paste</span>
                            Paste
                            <span style="margin-left:auto; font-size:11px; color:var(--ga-text-muted);">⌘+V</span>
                        </div>
                        <div class="ga-nested-item" onclick="window.location.href='automated-rules.php'">Create an automated rule</div>
                        <div class="ga-nested-item" onclick="openAddNoteModal(event); return false;">Open notes panel</div>
                        <div class="ga-nested-item">
                            <span class="material-icons-outlined" style="font-size:18px; margin-right:12px;">upload</span>
                            Upload
                        </div>
                    </div>
                </div>

                <div style="width:1px; height:24px; background:var(--ga-border); margin:0 8px;"></div>

                <button class="ga-icon-btn" style="min-width:32px; padding:0 8px;" onclick="toggleMetrics(this)">
                    <span class="material-icons">expand_more</span>
                </button>
            </div>
        </div>

        <!-- Asset Groups View (shown when campaign is selected) -->
        <div id="view-asset-groups" class="ga-table-container" style="display: none; padding: 24px;">
            <!-- Asset Groups Title and Toolbar -->
            <div style="font-size: 18px; font-weight: 400; color: var(--ga-text); margin-bottom: 16px;">Asset groups</div>
            <div class="ga-asset-groups-toolbar" style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding: 8px 0;">
                <button class="ga-btn-primary" style="padding: 8px 16px; border-radius: 4px;">
                    <span class="material-icons" style="font-size:18px; margin-right:4px;">add</span>
                    Add asset group
                </button>
                <select class="ga-form-input" style="width: auto; padding: 6px 12px;">
                    <option>Asset group status: All but removed</option>
                    <option>Enabled</option>
                    <option>Paused</option>
                    <option>Removed</option>
                </select>
                <button class="ga-btn-secondary" style="padding: 6px 12px;" onclick="toggleFilterMenuClick(event)">Add filter</button>
            </div>
            
            <!-- Asset Groups Tabs -->
            <div class="ga-tabs" style="margin-bottom: 16px;">
                <div class="ga-tab active" onclick="switchAssetGroupTab('summary', this)">Summary</div>
                <div class="ga-tab" onclick="switchAssetGroupTab('table', this)">Table</div>
            </div>
            
            <!-- Summary View -->
            <div id="asset-groups-summary" class="ga-asset-groups-summary">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <!-- Asset Group 1 Card -->
                    <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                            <div style="font-size: 16px; font-weight: 500; color: var(--ga-text);">Asset Group 1</div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <span class="status-dot green"></span>
                                <span style="font-size: 12px; color: var(--ga-green);">Enabled</span>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); margin-bottom: 12px;">
                            3 images, 15 headlines, 5 long headlines, and 5 descriptions added to this asset group
                        </div>
                        <div style="position: relative; margin-bottom: 12px;">
                            <div style="width: 100%; height: 120px; background: var(--ga-hover); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                <span class="material-icons" style="font-size: 48px; color: var(--ga-text-muted);">image</span>
                            </div>
                            <div style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.6); color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 11px;">+2 images</div>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 12px;">
                            <span style="background: var(--ga-hover); padding: 4px 8px; border-radius: 4px; font-size: 11px; color: var(--ga-text);">Thermal Printers...</span>
                            <span style="background: var(--ga-hover); padding: 4px 8px; border-radius: 4px; font-size: 11px; color: var(--ga-text);">High Quality Ther...</span>
                            <span style="background: var(--ga-hover); padding: 4px 8px; border-radius: 4px; font-size: 11px; color: var(--ga-text);">BluPrints Printers</span>
                            <span style="background: var(--ga-hover); padding: 4px 8px; border-radius: 4px; font-size: 11px; color: var(--ga-text);">High-Performance...</span>
                            <span style="background: var(--ga-hover); padding: 4px 8px; border-radius: 4px; font-size: 11px; color: var(--ga-text);">+21</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px; font-size: 12px;">
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span class="status-dot green"></span>
                                <span>Enabled</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <div style="width: 16px; height: 16px; border-radius: 50%; border: 2px solid var(--ga-text-muted); border-top-color: var(--ga-blue); transform: rotate(-90deg);"></div>
                                <span>Ad strength: Incomplete</span>
                            </div>
                            <span style="color: var(--ga-green);">Status: Eligible</span>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <a href="#" style="color: var(--ga-blue); font-size: 12px; text-decoration: none;">Edit assets</a>
                            <span style="color: var(--ga-border);">|</span>
                            <a href="#" style="color: var(--ga-blue); font-size: 12px; text-decoration: none;">View details</a>
                        </div>
                    </div>
                    
                    <!-- Signals Card -->
                    <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px;">
                        <div style="font-size: 16px; font-weight: 500; color: var(--ga-text); margin-bottom: 16px;">Signals</div>
                        <div style="display: flex; align-items: center; gap: 8px; padding: 12px; background: var(--ga-hover); border-radius: 4px;">
                            <span class="material-icons" style="font-size: 20px; color: var(--ga-text-muted);">favorite</span>
                            <div>
                                <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Audience signal</div>
                                <div style="font-size: 12px; color: var(--ga-text-muted);">Interests and detailed demographics</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
                    <select class="ga-form-input" style="width: auto; padding: 6px 12px;">
                        <option>Show asset groups: 5</option>
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                    <div class="ga-pagination" style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 12px 16px; border-top: 1px solid var(--ga-border);">
                        <span style="font-size: 12px; color: var(--ga-text-muted);">1-1 of 1</span>
                        <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_left</span></button>
                        <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_right</span></button>
                    </div>
                </div>
            </div>
            
            <!-- Table View -->
            <div id="asset-groups-table-view" class="ga-asset-groups-table-view" style="display: none;">
            <table class="ga-table" id="asset-groups-table">
                <thead>
                    <tr>
                        <th class="col-checkbox"><input type="checkbox" class="ga-checkbox"></th>
                        <th class="col-campaign sortable">Asset Group</th>
                        <th class="col-type">Assets</th>
                        <th class="col-type">Ad Strength</th>
                        <th class="col-status">Status</th>
                        <th class="col-type">Audience signal</th>
                        <th class="col-type">Search themes</th>
                        <th class="col-clicks num-col">Clicks</th>
                        <th class="col-impressions num-col">Impr.</th>
                        <th class="col-ctr num-col">CTR</th>
                        <th class="col-cpc num-col">Avg. CPC</th>
                        <th class="col-cost num-col">Cost</th>
                        <th class="col-conversions num-col">Conv.</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="center-col"><input type="checkbox" class="ga-checkbox"></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">-</td>
                        <td class="num-col">-</td>
                        <td class="num-col">₹0.00</td>
                        <td class="num-col"></td>
                    </tr>
                    <tr>
                        <td class="center-col"><input type="checkbox" class="ga-checkbox"></td>
                        <td>Asset Group 1</td>
                        <td>
                            <div style="font-size: 12px; color: var(--ga-text); margin-bottom: 4px;">Thermal Pri... +14 more</div>
                            <div style="font-size: 12px; color: var(--ga-text); margin-bottom: 4px;">Top-Notch P... +4 more</div>
                            <div style="font-size: 12px; color: var(--ga-text); margin-bottom: 4px;">Boost your b... +4 more</div>
                            <div style="margin-top: 8px;">
                                <button class="ga-btn-secondary" style="padding: 4px 8px; font-size: 11px; margin-right: 8px;">+2 images</button>
                                <a href="#" style="color: var(--ga-blue); font-size: 12px;">View asset details</a>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--ga-text-muted); border-top-color: var(--ga-blue); transform: rotate(-90deg);"></div>
                                <span style="font-size: 12px; color: var(--ga-text-muted);">Incomplete</span>
                            </div>
                            <a href="#" style="color: var(--ga-blue); font-size: 12px; margin-top: 4px; display: block;">Edit asset group</a>
                        </td>
                        <td><span style="color: var(--ga-green);">Eligible</span></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted);">favorite</span>
                                <span style="font-size: 12px;">Interests and detailed demographics</span>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 12px; color: var(--ga-text-muted);">No search themes provided. Working to find you the best performing search themes for your goal.</div>
                        </td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">-</td>
                        <td class="num-col">-</td>
                        <td class="num-col">₹0.00</td>
                        <td class="num-col"></td>
                    </tr>
                    <tr class="ga-total-row">
                        <td colspan="7" style="font-weight: 500; padding: 12px 16px;">Total: Asset groups</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">-</td>
                        <td class="num-col">-</td>
                        <td class="num-col">₹0.00</td>
                        <td class="num-col"></td>
                    </tr>
                    <tr class="ga-total-row">
                        <td colspan="7" style="font-weight: 500; padding: 12px 16px;">Total: Campaign</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">-</td>
                        <td class="num-col">-</td>
                        <td class="num-col">₹0.00</td>
                        <td class="num-col"></td>
                    </tr>
                </tbody>
            </table>
            <div class="ga-pagination" style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 12px 16px; border-top: 1px solid var(--ga-border);">
                <span style="font-size: 12px; color: var(--ga-text-muted);">1-1 of 1</span>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_left</span></button>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_right</span></button>
            </div>
            </div>
        </div>

        <div id="view-campaigns" class="ga-table-container">
            <div class="ga-expand-header" style="display: none;">
                <div class="ga-expand-title">Campaigns</div>
                <span class="material-icons ga-expand-close" onclick="toggleTableExpand()">close</span>
            </div>
            
            <!-- Selection Toolbar -->
            <div class="ga-selection-toolbar" id="selection-toolbar">
                <span class="ga-selection-count" id="selection-count">All 0 selected</span>
                <div class="ga-selection-action-dropdown" style="position: relative;">
                    <button class="ga-selection-action" onclick="toggleEditDropdown(event)">
                        <span class="material-icons">edit</span>
                        <span>Edit</span>
                        <span class="material-icons" style="font-size: 16px; margin-left: 4px;">arrow_drop_down</span>
                    </button>
                    <div id="edit-dropdown-menu" class="ga-dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; margin-top: 4px; min-width: 240px; z-index: 10054;">
                        <div class="ga-dd-item" onclick="copySelectedCampaigns(event)">
                            <span>Copy</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+C</span>
                        </div>
                        <div class="ga-dd-item" onclick="cutSelectedCampaigns(event)">
                            <span>Cut</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+X</span>
                        </div>
                        <div class="ga-dd-item" onclick="pasteSelectedCampaigns(event)">
                            <span>Paste</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+V</span>
                        </div>
                        <div class="ga-dd-divider"></div>
                        <div class="ga-dd-item" onclick="enableSelectedCampaigns(event)">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-green);">play_circle</span>
                            <span>Enable</span>
                        </div>
                        <div class="ga-dd-item" onclick="pauseSelectedCampaigns(event)">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">pause_circle</span>
                            <span>Pause</span>
                        </div>
                        <div class="ga-dd-item remove" onclick="removeSelectedCampaigns(event)">
                            <span class="material-icons" style="font-size: 18px; color: #d93025;">close</span>
                            <span>Remove</span>
                        </div>
                        <div class="ga-dd-divider"></div>
                        <div class="ga-dd-item" onclick="changeBudgets(event)">
                            <span>Change budgets</span>
                        </div>
                        <div class="ga-dd-item" onclick="changeBidStrategy(event)">
                            <span>Change bid strategy</span>
                        </div>
                        <div class="ga-dd-item" onclick="updateConversionGoals(event)">
                            <span>Update conversion goals</span>
                        </div>
                        <div class="ga-dd-item" onclick="updateCustomerAcquisition(event)">
                            <span>Update customer acquisition</span>
                        </div>
                        <div class="ga-dd-item" onclick="addToCampaignGroup(event)">
                            <span>Add to campaign group</span>
                        </div>
                        <div class="ga-dd-item" onclick="confirmEUSettings(event)">
                            <span>Confirm EU settings</span>
                        </div>
                        <div class="ga-dd-item" onclick="createAutomatedRule(event)">
                            <span>Create an automated rule</span>
                        </div>
                        <div class="ga-dd-item" onclick="removeCountryOfSale(event)">
                            <span>Remove country of sale</span>
                        </div>
                        <div class="ga-dd-item" onclick="toggleEditTargetingDropdown(event)">
                            <span>Edit targeting</span>
                            <span class="material-icons" style="font-size: 16px; margin-left: auto;">chevron_right</span>
                            <div id="edit-targeting-submenu" class="ga-dd-submenu" style="display: none;">
                                <div class="ga-dd-item" onclick="editNegativeKeywordLists(event)">
                                    <span>Negative keyword lists</span>
                                </div>
                                <div class="ga-dd-item" onclick="editPlacementExclusionLists(event)">
                                    <span>Placement exclusion lists</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ga-selection-action-dropdown" style="position: relative;">
                    <button class="ga-selection-action" onclick="toggleLabelDropdown(event)">
                        <span class="material-icons">label</span>
                        <span>Label</span>
                        <span class="material-icons" style="font-size: 16px; margin-left: 4px;">arrow_drop_down</span>
                    </button>
                    <div id="label-dropdown-menu" class="ga-dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; margin-top: 4px; min-width: 300px; z-index: 10054;">
                        <div style="padding: 8px;">
                            <input type="text" id="label-search-input" class="ga-search-input" placeholder="Search" style="width: 100%; padding: 8px 12px; border: 1px solid var(--ga-border); border-radius: 4px; font-size: 13px;" onkeyup="searchLabels(event)">
                        </div>
                        <div id="label-list" style="max-height: 300px; overflow-y: auto;">
                            <div style="padding: 16px; text-align: center; color: var(--ga-text-muted); font-size: 13px;">No results</div>
                        </div>
                        <div class="ga-dd-divider"></div>
                        <div class="ga-dd-item" onclick="createNewLabel(event)" style="font-weight: 500;">
                            <span class="material-icons" style="font-size: 18px;">add</span>
                            <span>Create label</span>
                        </div>
                        <div class="ga-dd-item" onclick="applyLabels(event)" style="font-weight: 500;">
                            <span>Apply</span>
                        </div>
                    </div>
                </div>
                <button class="ga-selection-action" onclick="filterViewToSelected(event)">
                    <span class="material-icons">filter_list</span>
                    <span>Filter view to selected campaigns</span>
                </button>
                <button class="ga-selection-action" onclick="addNoteToSelected(event)">
                    <span class="material-icons">note_add</span>
                    <span>Add note</span>
                </button>
                <button class="ga-selection-action" onclick="showAuctionInsights(event)">
                    <span class="material-icons">insights</span>
                    <span>Auction insights</span>
                </button>
                <button class="ga-selection-action" onclick="showChangeHistory(event)">
                    <span class="material-icons">history</span>
                    <span>Change History</span>
                </button>
                <div class="ga-selection-divider"></div>
                <button class="ga-selection-action" onclick="closeSelectionToolbar(event)" style="margin-left: auto;">
                    <span class="material-icons">close</span>
                </button>
            </div>
            
            <div class="ga-table-wrapper">
            <table class="ga-table" id="campaigns-table">
                <thead>
                    <tr>
                        <th class="col-checkbox"><input type="checkbox" class="ga-checkbox" id="select-all-checkbox" onclick="toggleSelectAll(this)"></th>
                        <th class="col-status-icon"></th>
                        <th class="col-campaign sortable" onclick="sortTable(2, 'campaigns-table')">Campaign</th>
                        <th class="col-budget num-col sortable" onclick="sortTable(3, 'campaigns-table')">Budget</th>
                        <th class="col-status sortable" onclick="sortTable(4, 'campaigns-table')">Status</th>
                        <th class="col-opt-score num-col sortable" onclick="sortTable(5, 'campaigns-table')">Optimization<br>score</th>
                        <th class="col-type sortable" onclick="sortTable(6, 'campaigns-table')">Campaign<br>type</th>
                        <th class="col-metrics num-col sortable" onclick="sortTable(7, 'campaigns-table')">Impr.</th>
                        <th class="col-metrics num-col sortable" onclick="sortTable(8, 'campaigns-table')">Interaction</th>
                        <th class="col-metrics num-col sortable" onclick="sortTable(9, 'campaigns-table')">Interaction<br>rate</th>
                        <th class="col-metrics num-col sortable" onclick="sortTable(10, 'campaigns-table')">Avg. cost</th>
                        <th class="col-cost num-col sortable" onclick="sortTable(11, 'campaigns-table')">Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Drafts Row -->
                    <tr class="ga-drafts-row">
                        <td colspan="12">
                            <div class="d-flex align-items-center" style="padding-left: 8px;">
                                <span class="material-icons" style="font-size:20px; color:var(--ga-text-muted); margin-right:16px;">keyboard_arrow_down</span>
                                <span class="material-icons" style="font-size:20px; color:var(--ga-text-muted); margin-right:12px;">folder</span>
                                <span>Drafts in progress: 0</span>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Row 1 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Search campaign - Tbs Studio@3 oct', this)" data-campaign="Search campaign - Tbs Studio@3 oct" data-status="Paused" data-type="Search" data-device="Mobile,Desktop,Tablet" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-paused">pause_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">search</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Search campaign - Tbs Studio@3 oct', this.closest('tr')); return false;">Search campaign - Tbs Studio@3 oct</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Search campaign - Tbs Studio@3 oct', event); return false;" >edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Search campaign - Tbs Studio@3 oct', event); return false;">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹100.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Search campaign - Tbs Studio@3 oct', event); return false;">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Paused</td>
                        <td class="num-col">--</td>
                        <td>Search</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>

                    <!-- Row 2 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Search-2', this)" data-campaign="Search-2" data-status="Eligible" data-type="Search" data-device="Mobile,Desktop" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">search</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Search-2', this.closest('tr')); return false;">Search-2</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Search-2', event); return false;" >edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Search-2', event); return false;" >settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹800.00/day</span>
                                <span class="ga-budget-hover-icon">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Search-2', event); return false;" >edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">--</td>
                        <td>Search</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>

                    <!-- Row 3 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Video views - 2025-10-11', this)" data-campaign="Video views - 2025-10-11" data-status="Paused" data-type="Video" data-device="Mobile,Desktop,Tablet" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-paused">pause_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">movie</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Video views - 2025-10-11', this.closest('tr')); return false;">Video views - 2025-10-11</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Video views - 2025-10-11', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Video views - 2025-10-11', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                            <div class="small text-muted" style="margin-left:24px; font-size:11px; margin-top:2px;">Oct 11, 2025 - Oct 25, 2...</div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <div>
                            <div>₹800.00 (total)</div>
                            <div class="small text-muted" style="font-size:11px;">Oct 11, 2025 - Oct 25, 2...</div>
                                </div>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Video views - 2025-10-11', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Paused</td>
                        <td class="num-col">--</td>
                        <td>Video</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>

                    <!-- Row 4 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Performance Max-2', this)" data-campaign="Performance Max-2" data-status="Eligible" data-type="Performance Max" data-device="Mobile,Desktop,Tablet" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">show_chart</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Performance Max-2', this.closest('tr')); return false;">Performance Max-2</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Performance Max-2', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Performance Max-2', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹150.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Performance Max-2', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">--</td>
                        <td>Performance<br>Max</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>
                    
                    <!-- Row 5 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Campaign #1', this)" data-campaign="Campaign #1" data-status="Eligible" data-type="Performance Max" data-device="Mobile,Desktop,Tablet" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">show_chart</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Campaign #1', this.closest('tr')); return false;">Campaign #1</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Campaign #1', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Campaign #1', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹1,100.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Campaign #1', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">--</td>
                        <td>Performance<br>Max</td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>

                    <!-- Row 6 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Summer Sale 2025', this)" data-campaign="Summer Sale 2025" data-status="Enabled" data-type="Search" data-device="Mobile,Desktop" data-label="Sale">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">search</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Summer Sale 2025', this.closest('tr')); return false;">Summer Sale 2025</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Summer Sale 2025', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Summer Sale 2025', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹2,500.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Summer Sale 2025', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">85</td>
                        <td>Search</td>
                        <td class="num-col">125,430</td>
                        <td class="num-col">8,920</td>
                        <td class="num-col">7.1%</td>
                        <td class="num-col">₹0.45</td>
                        <td class="num-col">₹4,014.00</td>
                    </tr>

                    <!-- Row 7 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Brand Awareness Campaign', this)" data-campaign="Brand Awareness Campaign" data-status="Enabled" data-type="Display" data-device="Desktop,Tablet" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">image</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Brand Awareness Campaign', this.closest('tr')); return false;">Brand Awareness Campaign</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Brand Awareness Campaign', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Brand Awareness Campaign', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹1,800.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Brand Awareness Campaign', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">92</td>
                        <td>Display</td>
                        <td class="num-col">98,560</td>
                        <td class="num-col">3,240</td>
                        <td class="num-col">3.3%</td>
                        <td class="num-col">₹0.38</td>
                        <td class="num-col">₹1,231.20</td>
                    </tr>

                    <!-- Row 8 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Holiday Shopping 2025', this)" data-campaign="Holiday Shopping 2025" data-status="Paused" data-type="Performance Max" data-device="Mobile,Desktop,Tablet" data-label="Seasonal">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-paused">pause_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">show_chart</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Holiday Shopping 2025', this.closest('tr')); return false;">Holiday Shopping 2025</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Holiday Shopping 2025', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Holiday Shopping 2025', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹3,200.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Holiday Shopping 2025', event); return false;" title="Edit budget">edit</span>o
                                </span>
                            </div>
                        </td>
                        <td>Paused</td>
                        <td class="num-col">78</td>
                        <td>Performance<br>Max</td>
                        <td class="num-col">245,890</td>
                        <td class="num-col">12,450</td>
                        <td class="num-col">5.1%</td>
                        <td class="num-col">₹0.52</td>
                        <td class="num-col">₹6,474.00</td>
                    </tr>

                    <!-- Row 9 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Product Launch Video', this)" data-campaign="Product Launch Video" data-status="Enabled" data-type="Video" data-device="Mobile,Desktop" data-label="Brand">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">movie</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Product Launch Video', this.closest('tr')); return false;">Product Launch Video</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Product Launch Video', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Product Launch Video', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹950.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Product Launch Video', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">88</td>
                        <td>Video</td>
                        <td class="num-col">67,230</td>
                        <td class="num-col">4,120</td>
                        <td class="num-col">6.1%</td>
                        <td class="num-col">₹0.68</td>
                        <td class="num-col">₹2,801.60</td>
                    </tr>

                    <!-- Row 10 -->
                    <tr onclick="if(!event.target.closest('td.center-col, .ga-status-action-cell, .ga-campaign-hover-icons, .ga-budget-hover-icon')) selectCampaign('Remarketing - Cart Abandoners', this)" data-campaign="Remarketing - Cart Abandoners" data-status="Enabled" data-type="Display" data-device="Mobile,Desktop,Tablet" data-label="Remarketing">
                        <td class="center-col" onclick="event.stopPropagation(); return false;">
                            <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="if(typeof window.updateSelectAllState === 'function') { window.updateSelectAllState(); } else { updateSelectAllState(); }">
                        </td>
                        <td class="center-col ga-status-action-cell" onmouseenter="showStatusDropdownOnHover(this)" onmouseleave="hideStatusDropdownOnHover(this)">
                            <span class="material-icons status-icon status-enabled">check_circle</span>
                            <div class="ga-status-action-dropdown" onclick="event.stopPropagation();">
                                <div class="ga-status-action-item" onclick="setRowStatus('enabled', this)">
                                    <span class="material-icons">play_circle</span>
                                    Enable
                                </div>
                                <div class="ga-status-action-item" onclick="setRowStatus('paused', this)">
                                    <span class="material-icons">pause_circle</span>
                                    Pause
                                </div>
                                <div class="ga-status-action-item remove" onclick="setRowStatus('remove', this)">
                                    <span class="material-icons">close</span>
                                    Remove
                                </div>
                            </div>
                        </td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">image</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); selectCampaign('Remarketing - Cart Abandoners', this.closest('tr')); return false;">Remarketing - Cart Abandoners</a>
                                <div class="ga-campaign-hover-icons" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignName === 'function' ? window.editCampaignName : editCampaignName)('Remarketing - Cart Abandoners', event); return false;" title="Edit name">edit</span>
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.showCampaignSettings === 'function' ? window.showCampaignSettings : showCampaignSettings)('Remarketing - Cart Abandoners', event); return false;" title="Edit settings">settings</span>
                                </div>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹1,450.00/day</span>
                                <span class="ga-budget-hover-icon" onclick="event.stopPropagation();">
                                    <span class="material-icons" onclick="event.stopPropagation(); event.preventDefault(); (typeof window.editCampaignBudget === 'function' ? window.editCampaignBudget : editCampaignBudget)('Remarketing - Cart Abandoners', event); return false;" title="Edit budget">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">95</td>
                        <td>Display</td>
                        <td class="num-col">156,780</td>
                        <td class="num-col">9,870</td>
                        <td class="num-col">6.3%</td>
                        <td class="num-col">₹0.42</td>
                        <td class="num-col">₹4,145.40</td>
                    </tr>

                    <!-- Total Row 1 -->
                    <tr class="ga-total-row">
                        <td colspan="3" style="text-align: right; padding-right: 24px;">
                            Total: All but removed campaigns in your ... 
                            <span class="material-icons help-icon">help_outline</span>
                        </td>
                        <td class="num-col"></td>
                        <td></td>
                        <td class="num-col">--</td>
                        <td></td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>

                    <!-- Total Row 2 -->
                    <tr class="ga-total-row ga-expandable-row" data-expanded="false">
                        <td colspan="3" style="text-align: right; padding-right: 24px;">
                            <span class="material-icons ga-expand-icon" onclick="event.stopPropagation(); toggleAccountTypeRows(this);" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer; vertical-align: middle; margin-right: 4px;">keyboard_arrow_right</span>
                            Total: Account 
                            <span class="material-icons help-icon">help_outline</span>
                        </td>
                        <td class="num-col">₹2,050.00/day</td>
                        <td></td>
                        <td class="num-col">--</td>
                        <td></td>
                        <td class="num-col">0</td>
                        <td class="num-col">0</td>
                        <td class="num-col">--</td>
                        <td class="num-col">--</td>
                        <td class="num-col">₹0.00</td>
                    </tr>
                    
                    <!-- Expanded Account Type Rows (Hidden by default) -->
                    <tr class="ga-total-row ga-expanded-child" style="display: none;">
                        <td colspan="3" style="text-align: right; padding-right: 24px; padding-left: 40px;">
                            Total: Search campaigns
                        </td>
                        <td class="num-col">₹1,900.00/day</td>
                        <td></td>
                        <td class="num-col">--</td>
                        <td></td>
                        <td class="num-col">125,430</td>
                        <td class="num-col">8,920</td>
                        <td class="num-col">7.1%</td>
                        <td class="num-col">₹0.45</td>
                        <td class="num-col">₹4,014.00</td>
                    </tr>
                    <tr class="ga-total-row ga-expanded-child" style="display: none;">
                        <td colspan="3" style="text-align: right; padding-right: 24px; padding-left: 40px;">
                            Total: Video campaigns
                        </td>
                        <td class="num-col">₹1,750.00/day</td>
                        <td></td>
                        <td class="num-col">--</td>
                        <td></td>
                        <td class="num-col">67,230</td>
                        <td class="num-col">4,120</td>
                        <td class="num-col">6.1%</td>
                        <td class="num-col">₹0.68</td>
                        <td class="num-col">₹2,801.60</td>
                    </tr>
                    <tr class="ga-total-row ga-expanded-child" style="display: none;">
                        <td colspan="3" style="text-align: right; padding-right: 24px; padding-left: 40px;">
                            Total: Performance Max campaigns
                        </td>
                        <td class="num-col">₹4,450.00/day</td>
                        <td></td>
                        <td class="num-col">--</td>
                        <td></td>
                        <td class="num-col">245,890</td>
                        <td class="num-col">12,450</td>
                        <td class="num-col">5.1%</td>
                        <td class="num-col">₹0.52</td>
                        <td class="num-col">₹6,474.00</td>
                    </tr>
                </tbody>
            </table>
        </div>

            <div class="ga-pagination" style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 12px 16px; border-top: 1px solid var(--ga-border);">
                <span style="font-size: 12px; color: var(--ga-text-muted);" id="campaign-pagination-info">1-20 of 20</span>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_left</span></button>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_right</span></button>
            </div>
        </div>

        <div id="view-drafts">
            <!-- Drafts Table Container -->
        <div class="ga-table-container">
            <!-- Draft Form Section (Moved inside container for expanded view support) -->
            <div id="draft-form-section" class="ga-draft-form-container" style="display: none;">
                <div class="ga-draft-header-section">
                    <div class="ga-draft-header-title">New draft</div>
                </div>
                
                <div class="ga-draft-form-body">
                    <div class="ga-draft-form-description">
                        A draft lets you prepare multiple changes to your campaign.
                    </div>
                    
                    <div class="ga-draft-form-fields">
                        <div class="ga-form-field">
                            <div class="ga-form-label">Select a campaign</div>
                            <div style="flex: 1; max-width: 500px;">
                                <select class="ga-form-input" id="draft-campaign-select" style="width: 100%; max-width: 100%;">
                                    <option value="">Select a campaign</option>
                                    <option value="Search campaign - Tbs Studio@3 oct">Search campaign - Tbs Studio@3 oct</option>
                                    <option value="Search-2">Search-2</option>
                                    <option value="Video views - 2025-10-11">Video views - 2025-10-11</option>
                                    <option value="Performance Max-2">Performance Max-2</option>
                                    <option value="Campaign #1">Campaign #1</option>
                            </select>
                            </div>
                        </div>
                        
                        <div class="ga-form-field">
                            <div class="ga-form-label">Draft name</div>
                            <div style="flex: 1; max-width: 500px;">
                                <input type="text" class="ga-form-input" id="draft-name" placeholder="Enter draft name" style="width: 100%; max-width: 100%;">
                            </div>
                        </div>
                        
                        <div class="ga-form-field">
                            <div class="ga-form-label">Description (optional)</div>
                            <div style="flex: 1; max-width: 500px;">
                                <textarea class="ga-form-input" id="draft-description" placeholder="Enter description" style="height: 80px; resize: vertical; width: 100%; min-height: 80px; max-width: 100%;" maxlength="2048"></textarea>
                                <div class="ga-char-counter" id="draft-char-counter" style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px; text-align: right;">0/2048</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="ga-draft-form-actions">
                    <button class="ga-btn-secondary" onclick="closeDraftForm()">Cancel</button>
                    <button class="ga-btn-primary" onclick="saveDraft()">Save</button>
                </div>
            </div>


            <div class="ga-expand-header" style="display: none;">
                <div class="ga-expand-title">Drafts</div>
                <span class="material-icons ga-expand-close" onclick="toggleTableExpand()">close</span>
            </div>
            
            <table class="ga-table" style="border-top: 1px solid var(--ga-border);">
                <thead>
                    <tr>
                        <th class="col-campaign sortable">Draft</th>
                        <th class="col-campaign">Campaign</th>
                        <th class="col-status">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 60px 0;">
                            <div class="ga-empty-state-title">You don't have any drafts yet</div>
                            <div class="ga-new-draft-btn" onclick="toggleDraftForm()" style="margin-top: 16px;">
                                <span class="material-icons" style="font-size:18px;">add</span>
                                New draft
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        </div>

        <!-- Campaign Settings Page View (shown when campaign is clicked from settings table) -->
        <div id="view-campaign-settings-page" class="ga-table-container" style="display: none; padding: 24px;">
            <div style="margin-bottom: 24px;">
                <a href="#" onclick="goBackToSettingsTable(); return false;" style="color: var(--ga-blue); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 4px;">
                    <span class="material-icons" style="font-size:18px;">arrow_back</span>
                    Back to Settings
                </a>
            </div>
            
            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 400; color: var(--ga-text); margin: 0 0 8px 0;" id="settings-page-campaign-name">Campaign Settings</h2>
                <div style="font-size: 13px; color: var(--ga-text-muted);" id="settings-page-campaign-info">
                    Status: Eligible | Type: Performance Max | Optimization score: -
                </div>
            </div>
            
            <div style="display: flex; gap: 12px; margin-bottom: 24px; border-bottom: 1px solid var(--ga-border);">
                <div class="ga-tab" onclick="switchSettingsPageTab('campaigns', this)" style="border-bottom: 2px solid transparent; padding: 8px 0; cursor: pointer;">Campaigns</div>
                <div class="ga-tab active" onclick="switchSettingsPageTab('settings', this)" style="border-bottom: 2px solid var(--ga-blue); padding: 8px 0; cursor: pointer; color: var(--ga-blue);">Settings</div>
            </div>
            
            <!-- Settings Form with Accordion -->
            <div id="campaign-settings-form" style="max-width: 1200px;">
                <!-- Campaign name -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Campaign name</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <input type="text" class="ga-form-input" id="settings-form-campaign-name" value="Video views - 2025-10-11" style="width: 100%; max-width: 500px;">
                        <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px;">
                            <span id="settings-form-char-count">24</span>/256
                        </div>
                    </div>
                </div>
                
                <!-- Campaign status -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Campaign status</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="display: flex; gap: 16px; align-items: center;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="campaign-status" value="enabled" checked>
                                <span>Enabled</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="campaign-status" value="paused">
                                <span>Paused</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Marketing objective -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Marketing objective</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <select class="ga-form-input" style="width: 100%; max-width: 500px;">
                            <option>No marketing objective selected</option>
                            <option>Sales</option>
                            <option>Leads</option>
                            <option>Website traffic</option>
                            <option>Product and brand consideration</option>
                            <option>Brand awareness and reach</option>
                        </select>
                    </div>
                </div>
                
                <!-- Ad formats -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Ad formats</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">
                            Using all available formats can help you get up to 40% more views, 40% more consideration lift, and 25% more search lift.
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" checked>
                                <span>Skippable in-stream ads</span>
                                <span class="material-icons" style="font-size:16px; color: var(--ga-text-muted); margin-left: 4px;">help_outline</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" checked>
                                <span>In-feed ads</span>
                                <span class="material-icons" style="font-size:16px; color: var(--ga-text-muted); margin-left: 4px;">help_outline</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" checked>
                                <span>Shorts ads</span>
                                <span class="material-icons" style="font-size:16px; color: var(--ga-text-muted); margin-left: 4px;">help_outline</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Budget and dates -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Budget and dates</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Enter budget type and amount</label>
                            <select class="ga-form-input" style="width: 200px; margin-bottom: 8px;">
                                <option>Campaign total</option>
                                <option>Daily</option>
                            </select>
                            <input type="text" class="ga-form-input" value="₹800.00" style="width: 200px;">
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 8px;">Amount spent so far: ₹759.24</div>
                        </div>
                        <div style="display: flex; gap: 16px; margin-bottom: 12px;">
                            <div>
                                <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 4px;">Start</label>
                                <input type="text" class="ga-form-input" value="10/11/2025 9:32 AM" style="width: 200px;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 4px;">End</label>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="text" class="ga-form-input" value="10/25/2025 11:59 PM" style="width: 200px;">
                                    <button class="ga-btn-secondary" style="padding: 6px 12px; color: inherit;">Edit</button>
                                </div>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); background: var(--ga-hover); padding: 12px; border-radius: 4px;">
                            Campaign total budget represents your total spend for the duration of the campaign. You must schedule an end date for the campaign. <a href="#" style="color: var(--ga-blue);">Learn more</a>
                        </div>
                    </div>
                </div>
                
                <!-- Networks -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Networks</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">YouTube & Google</div>
                            <label style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                                <input type="checkbox" checked style="margin-top: 4px;">
                                <div>
                                    <div style="font-size: 13px; color: var(--ga-text);">YouTube</div>
                                    <div style="font-size: 12px; color: var(--ga-text-muted);">Ads can appear on YouTube videos and channels, YouTube home, and in YouTube search results.</div>
                                </div>
                            </label>
                            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                                <input type="checkbox" style="margin-top: 4px;">
                                <div>
                                    <div style="font-size: 13px; color: var(--ga-text);">Google TV</div>
                                    <div style="font-size: 12px; color: var(--ga-text-muted);">Ads can appear in video-streaming apps available with Google TV. The Google TV network is only available for campaigns running in the United States <a href="#" style="color: var(--ga-blue);">Learn more</a>.</div>
                                </div>
                            </label>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Google partners</div>
                            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                                <input type="checkbox" checked style="margin-top: 4px;">
                                <div>
                                    <div style="font-size: 13px; color: var(--ga-text);">Video partners on the Google Display Network</div>
                                    <div style="font-size: 12px; color: var(--ga-text-muted);">Video partners extend the reach of video ads to a collection of sites and apps in the Google Display Network. <a href="#" style="color: var(--ga-blue);">Learn more</a>.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Languages -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Languages</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Select the languages your customers speak.</div>
                        <input type="text" class="ga-form-input" placeholder="Start typing or select a language" style="width: 100%; max-width: 500px; margin-bottom: 12px;">
                        <button class="ga-btn-secondary" style="padding: 6px 12px; color: inherit;">All languages</button>
                    </div>
                </div>
                
                <!-- Locations -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Locations</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Select locations for this campaign.</div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; cursor: pointer;">
                                <input type="radio" name="location-type" value="all">
                                <span>All countries and territories</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; cursor: pointer;">
                                <input type="radio" name="location-type" value="india">
                                <span>India</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="location-type" value="custom" checked>
                                <span>Enter another location</span>
                            </label>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <div style="font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Locations (1)</div>
                            <div style="display: flex; align-items: center; gap: 8px; padding: 8px; background: var(--ga-hover); border-radius: 4px; margin-bottom: 8px;">
                                <span style="font-size: 13px; color: var(--ga-text);">20 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi radius</span>
                                <span style="font-size: 12px; color: var(--ga-text-muted);">Reach</span>
                                <span class="material-icons" style="font-size:18px; color: var(--ga-text-muted); cursor: pointer; margin-left: auto;">close</span>
                            </div>
                        </div>
                        <input type="text" class="ga-form-input" placeholder="Enter a location to include or exclude" style="width: 100%; max-width: 500px; margin-bottom: 8px;">
                        <a href="#" style="color: var(--ga-blue); font-size: 13px;">Advanced search</a>
                    </div>
                </div>
                
                <!-- EU political ads -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">EU political ads</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Does your campaign have European Union political ads?</div>
                        <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="eu-political" value="yes">
                                <span>Yes, this campaign has EU political ads</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="eu-political" value="no" checked>
                                <span>No, this campaign doesn't have EU political ads</span>
                            </label>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); background: var(--ga-hover); padding: 12px; border-radius: 4px;">
                            EU regulation requires Google to ask this question <a href="#" style="color: var(--ga-blue);">Learn how an EU political ad is defined</a>
                        </div>
                    </div>
                </div>
                
                <!-- Bid strategy -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Bid strategy</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Select your bid strategy</label>
                            <select class="ga-form-input" style="width: 100%; max-width: 500px;">
                                <option>Target CPV</option>
                                <option>Maximum CPV</option>
                                <option>Target CPM</option>
                                <option>Viewable CPM</option>
                            </select>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); background: var(--ga-hover); padding: 12px; border-radius: 4px;">
                            <div style="font-weight: 500; margin-bottom: 4px;">With TrueView target cost-per-view</div>
                            <div>Sets the average amount you're willing to pay for TrueView views. Google Ads optimizes your bids to help you get as many views as possible at or below your target CPV.</div>
                        </div>
                    </div>
                </div>
                
                <!-- Related videos -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Related videos</div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Add videos related to your video ads to help increase engagement.</div>
                        <button class="ga-btn-primary" style="padding: 8px 16px;">+ Related videos</button>
                        <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 12px;">
                            Related videos appear below your video ad and offer an immersive video experience to help reinforce and extend your ad's message. <a href="#" style="color: var(--ga-blue);">Learn more</a>
                        </div>
                    </div>
                </div>
                
                <!-- Additional settings -->
                <div class="ga-settings-accordion-item" style="border-bottom: 1px solid var(--ga-border); padding: 16px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleAccordionItem(this)">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); display: flex; align-items: center; gap: 8px;">
                            <span class="material-icons" style="font-size:18px; color: var(--ga-green);">check</span>
                            Additional settings
                        </div>
                        <span class="material-icons" style="font-size:20px; color: var(--ga-text-muted); transform: rotate(0deg); transition: transform 0.2s;">expand_more</span>
                    </div>
                    <div class="ga-accordion-content" style="display: none; margin-top: 12px;">
                        <!-- Goals -->
                        <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--ga-border);">
                            <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Goals</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Conversion goals are used for reporting</div>
                            <select class="ga-form-input" style="width: 100%; max-width: 500px; margin-bottom: 12px;">
                                <option>Account-default</option>
                                <option>Using account goal settings</option>
                            </select>
                            <div style="font-size: 12px; color: var(--ga-text-muted);">
                                You can manage your account-default conversion goals from the <a href="#" style="color: var(--ga-blue);">Conversions Summary</a>. <a href="#" style="color: var(--ga-blue);">Learn more about account-default conversion goals</a>
                            </div>
                        </div>
                        
                        <!-- Devices -->
                        <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--ga-border);">
                            <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); margin-bottom: 12px;">Devices</div>
                            <div style="display: flex; gap: 16px;">
                                <div style="flex: 1;">
                                    <label style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="devices" value="all" checked style="margin-top: 4px;">
                                        <div>
                                            <div style="font-size: 13px; color: var(--ga-text);">Show on all eligible devices (computers, mobile, tablet, and TV screens)</div>
                                        </div>
                                    </label>
                                    <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                                        <input type="radio" name="devices" value="specific" style="margin-top: 4px;">
                                        <div>
                                            <div style="font-size: 13px; color: var(--ga-text);">Set specific targeting for devices</div>
                                        </div>
                                    </label>
                                </div>
                                <div style="flex: 1; font-size: 12px; color: var(--ga-text-muted);">
                                    Showing ads on all devices helps expand your reach. To focus your reach on specific devices, set device targeting. <a href="#" style="color: var(--ga-blue);">Learn more</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Frequency capping -->
                        <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--ga-border);">
                            <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Frequency capping</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Limit how many times that ads in this campaign can show to the same person</div>
                            <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                                <input type="checkbox">
                                <span style="font-size: 13px; color: var(--ga-text);">Cap impression frequency</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox">
                                <span style="font-size: 13px; color: var(--ga-text);">Cap view frequency</span>
                            </label>
                        </div>
                        
                        <!-- Third-party measurement -->
                        <div>
                            <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Third-party measurement</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Add vendors to let them see measurement data for this campaign. Only vendors that have already been added to your account can be used for new campaigns.</div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); background: var(--ga-hover); padding: 12px; border-radius: 4px; display: flex; align-items: center; gap: 8px;">
                                <span class="material-icons" style="font-size:18px;">info</span>
                                <span>There are no available vendors for this campaign. You can add new vendors in your account settings.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--ga-border);">
                <button class="ga-btn-secondary" onclick="goBackToSettingsTable()" style="color: inherit;">Cancel</button>
                <button class="ga-btn-primary" onclick="saveCampaignSettings()">Save</button>
            </div>
        </div>

        <!-- Settings View -->
        <div id="view-settings" class="ga-table-container">
            <div class="ga-expand-header" style="display: none;">
                <div class="ga-expand-title">Settings</div>
                <span class="material-icons ga-expand-close" onclick="toggleTableExpand()">close</span>
            </div>
            <div class="ga-selection-toolbar" id="settings-selection-toolbar">
                <span class="ga-selection-count" id="settings-selection-count">0 selected</span>
                <div class="ga-selection-action-dropdown" style="position: relative;">
                    <button class="ga-selection-action" onclick="toggleSettingsEditDropdown(event)">
                        <span class="material-icons">edit</span>
                        <span>Edit</span>
                        <span class="material-icons" style="font-size: 16px; margin-left: 4px;">arrow_drop_down</span>
                    </button>
                    <div id="settings-edit-dropdown-menu" class="ga-dropdown-menu" style="display: none; position: fixed; min-width: 240px; z-index: 10054;">
                        <div class="ga-dd-item" onclick="copySelectedSettings(event)">
                            <span>Copy</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+C</span>
                        </div>
                        <div class="ga-dd-item" onclick="cutSelectedSettings(event)">
                            <span>Cut</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+X</span>
                        </div>
                        <div class="ga-dd-item" onclick="pasteSelectedSettings(event)">
                            <span>Paste</span>
                            <span style="font-size: 11px; color: var(--ga-text-muted);">⌘+V</span>
                        </div>
                        <div class="ga-dd-divider"></div>
                        <div class="ga-dd-item" onclick="enableSelectedSettings(event)">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-green);">play_circle</span>
                            <span>Enable</span>
                        </div>
                        <div class="ga-dd-item" onclick="pauseSelectedSettings(event)">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">pause_circle</span>
                            <span>Pause</span>
                        </div>
                        <div class="ga-dd-item remove" onclick="removeSelectedSettings(event)">
                            <span class="material-icons" style="font-size: 18px; color: #d93025;">close</span>
                            <span>Remove</span>
                        </div>
                        <div class="ga-dd-divider"></div>
                        <div class="ga-dd-item" onclick="changeSettingsBudgets(event)">
                            <span>Change budgets</span>
                        </div>
                        <div class="ga-dd-item" onclick="changeSettingsBidStrategy(event)">
                            <span>Change bid strategy</span>
                        </div>
                        <div class="ga-dd-item" onclick="updateSettingsConversionGoals(event)">
                            <span>Update conversion goals</span>
                        </div>
                        <div class="ga-dd-item" onclick="updateSettingsCustomerAcquisition(event)">
                            <span>Update customer acquisition</span>
                        </div>
                        <div class="ga-dd-item" onclick="addSettingsToCampaignGroup(event)">
                            <span>Add to campaign group</span>
                        </div>
                        <div class="ga-dd-item" onclick="confirmSettingsEUSettings(event)">
                            <span>Confirm EU settings</span>
                        </div>
                        <div class="ga-dd-item" onclick="createSettingsAutomatedRule(event)">
                            <span>Create an automated rule</span>
                        </div>
                        <div class="ga-dd-item" onclick="removeSettingsCountryOfSale(event)">
                            <span>Remove country of sale</span>
                        </div>
                        <div class="ga-dd-item" onclick="toggleSettingsEditTargetingDropdown(event)">
                            <span>Edit targeting</span>
                            <span class="material-icons" style="font-size: 16px; margin-left: auto;">chevron_right</span>
                            <div id="settings-edit-targeting-submenu" class="ga-dd-submenu" style="display: none;">
                                <div class="ga-dd-item" onclick="editSettingsLocations(event)">
                                    <span>Locations</span>
                                </div>
                                <div class="ga-dd-item" onclick="editSettingsLanguages(event)">
                                    <span>Languages</span>
                                </div>
                                <div class="ga-dd-item" onclick="editSettingsAdSchedule(event)">
                                    <span>Ad schedule</span>
                                </div>
                                <div class="ga-dd-item" onclick="editSettingsDevices(event)">
                                    <span>Devices</span>
                                </div>
                                <div class="ga-dd-item" onclick="editSettingsAudienceSegments(event)">
                                    <span>Audience segments</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ga-table-wrapper">
            <table class="ga-table" id="settings-table">
                <thead>
                    <tr>
                        <th class="col-checkbox"><input type="checkbox" class="ga-checkbox" id="settings-select-all-checkbox" onclick="toggleSettingsSelectAll(this)"></th>
                        <th class="col-campaign sortable">Campaign</th>
                        <th class="col-budget num-col">Budget</th>
                        <th class="col-status">Status</th>
                        <th class="col-opt-score num-col">Target CPA</th>
                        <th class="col-type">Campaign type</th>
                        <th class="col-type">Bid strategy type</th>
                        <th class="col-type">Networks</th>
                        <th class="col-type">Ad rotation</th>
                        <th class="col-type">Campaign start date</th>
                        <th class="col-type">Campaign end date</th>
                        <th class="col-type">Language</th>
                        <th class="col-type">Location</th>
                        <th class="col-type">Ad schedule</th>
                        <th class="col-type">Active adj</th>
                        <th class="col-type">Devices</th>
                        <th class="col-type">Audience segment</th>
                        <th class="col-type">Commission</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="center-col" onclick="event.stopPropagation(); return false;"><input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="updateSettingsSelectionState()"></td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">movie</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); openCampaignSettingsPage('Video views - 2025-10-11'); return false;">Video views - 2025-10-11</a>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Video views - 2025-10-11', 'campaign', event)" title="Edit campaign">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹800.00 (total)</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Video views - 2025-10-11', 'budget', event)" title="Edit budget">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Paused</td>
                        <td class="num-col">--</td>
                        <td>Video</td>
                        <td class="bid-strategy-clickable" data-bid-strategy="Target CPV" data-campaign="Video views - 2025-10-11">Target CPV</td>
                        <td>YouTube; Display Network</td>
                        <td class="col-ad-rotation">
                            <div class="d-flex align-items-center">
                                <span>Optimize: Prefer best performing ads</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Video views - 2025-10-11', 'ad-rotation', event)" title="Edit ad rotation">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="col-start-date">
                            <div class="d-flex align-items-center">
                                <span>Oct 11, 2025</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Video views - 2025-10-11', 'start-date', event)" title="Edit campaign start date">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Oct 25, 2025</td>
                        <td>All languages</td>
                        <td>20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi</td>
                        <td>All day</td>
                        <td>None</td>
                        <td>All</td>
                        <td>--</td>
                        <td>--</td>
                    </tr>
                    <tr>
                        <td class="center-col" onclick="event.stopPropagation(); return false;"><input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="updateSettingsSelectionState()"></td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">search</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); openCampaignSettingsPage('Search-2'); return false;">Search-2</a>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search-2', 'campaign', event)" title="Edit campaign">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹800.00/day</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search-2', 'budget', event)" title="Edit budget">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">--</td>
                        <td>Search</td>
                        <td class="bid-strategy-clickable" data-bid-strategy="Maximize clicks" data-campaign="Search-2">Maximize clicks</td>
                        <td>Google search; Search partners; Display Network</td>
                        <td class="col-ad-rotation">
                            <div class="d-flex align-items-center">
                                <span>Optimize: Prefer best performing ads</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search-2', 'ad-rotation', event)" title="Edit ad rotation">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="col-start-date">
                            <div class="d-flex align-items-center">
                                <span>Oct 31, 2025</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search-2', 'start-date', event)" title="Edit campaign start date">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>--</td>
                        <td>English</td>
                        <td>New Delhi</td>
                        <td>All day</td>
                        <td>None</td>
                        <td>All</td>
                        <td>--</td>
                        <td>--</td>
                    </tr>
                    <tr>
                        <td class="center-col" onclick="event.stopPropagation(); return false;"><input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="updateSettingsSelectionState()"></td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">search</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); openCampaignSettingsPage('Search campign - Tbs Studio@3 oct'); return false;">Search campign - Tbs Studio@3 oct</a>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search campign - Tbs Studio@3 oct', 'campaign', event)" title="Edit campaign">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹100.00/day</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search campign - Tbs Studio@3 oct', 'budget', event)" title="Edit budget">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Paused</td>
                        <td class="num-col">--</td>
                        <td>Search</td>
                        <td class="bid-strategy-clickable" data-bid-strategy="Maximize clicks" data-campaign="Search campign - Tbs Studio@3 oct">Maximize clicks</td>
                        <td>Google search</td>
                        <td class="col-ad-rotation">
                            <div class="d-flex align-items-center">
                                <span>Optimize: Prefer best performing ads</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search campign - Tbs Studio@3 oct', 'ad-rotation', event)" title="Edit ad rotation">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="col-start-date">
                            <div class="d-flex align-items-center">
                                <span>Oct 4, 2025</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Search campign - Tbs Studio@3 oct', 'start-date', event)" title="Edit campaign start date">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>--</td>
                        <td>English</td>
                        <td>20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi</td>
                        <td>All day</td>
                        <td>None</td>
                        <td>All</td>
                        <td>All Users of TBS.Studio - GA4, Beauty & Wellness, + 3 more</td>
                        <td>--</td>
                    </tr>
                    <tr>
                        <td class="center-col" onclick="event.stopPropagation(); return false;"><input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="updateSettingsSelectionState()"></td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">show_chart</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); openCampaignSettingsPage('Performance Max-2'); return false;">Performance Max-2</a>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Performance Max-2', 'campaign', event)" title="Edit campaign">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹150.00/day</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Performance Max-2', 'budget', event)" title="Edit budget">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">₹4.00</td>
                        <td>Performance Max</td>
                        <td class="bid-strategy-clickable" data-bid-strategy="Maximize conversions (Target CPA)" data-campaign="Performance Max-2">Maximize conversions (Target CPA)</td>
                        <td>Cross-network</td>
                        <td class="col-ad-rotation">
                            <div class="d-flex align-items-center">
                                <span>Optimize: Prefer best performing ads</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Performance Max-2', 'ad-rotation', event)" title="Edit ad rotation">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="col-start-date">
                            <div class="d-flex align-items-center">
                                <span>Oct 7, 2025</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Performance Max-2', 'start-date', event)" title="Edit campaign start date">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>--</td>
                        <td>English</td>
                        <td>20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi</td>
                        <td>All day</td>
                        <td>None</td>
                        <td>All</td>
                        <td>--</td>
                        <td>--</td>
                    </tr>
                    <tr>
                        <td class="center-col" onclick="event.stopPropagation(); return false;"><input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation(); event.cancelBubble = true;" onchange="updateSettingsSelectionState()"></td>
                        <td class="col-campaign">
                            <div class="d-flex align-items-center">
                                <span class="material-icons" style="font-size:16px; color:var(--ga-text-muted); margin-right:8px;">show_chart</span>
                                <a href="#" class="campaign-link" onclick="event.stopPropagation(); openCampaignSettingsPage('Campaign #1'); return false;">Campaign #1</a>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Campaign #1', 'campaign', event)" title="Edit campaign">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="num-col col-budget">
                            <div class="d-flex align-items-center">
                                <span>₹1,100.00/day</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Campaign #1', 'budget', event)" title="Edit budget">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>Eligible</td>
                        <td class="num-col">₹5.00</td>
                        <td>Performance Max</td>
                        <td class="bid-strategy-clickable" data-bid-strategy="Maximize conversions (Target CPA)" data-campaign="Campaign #1">Maximize conversions (Target CPA)</td>
                        <td>Cross-network</td>
                        <td class="col-ad-rotation">
                            <div class="d-flex align-items-center">
                                <span>Optimize: Prefer best performing ads</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Campaign #1', 'ad-rotation', event)" title="Edit ad rotation">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td class="col-start-date">
                            <div class="d-flex align-items-center">
                                <span>Oct 25, 2025</span>
                                <span class="ga-settings-edit-icon" onclick="event.stopPropagation(); editSettingsField('Campaign #1', 'start-date', event)" title="Edit campaign start date">
                                    <span class="material-icons">edit</span>
                                </span>
                            </div>
                        </td>
                        <td>--</td>
                        <td>All languages</td>
                        <td>New Delhi</td>
                        <td>All day</td>
                        <td>None</td>
                        <td>All</td>
                        <td>--</td>
                        <td>--</td>
                    </tr>
                </tbody>
            </table>
            </div>
            <div class="ga-pagination" style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 12px 16px; border-top: 1px solid var(--ga-border);">
                <span style="font-size: 12px; color: var(--ga-text-muted);">1 - 5 of 5</span>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_left</span></button>
                <button class="ga-icon-btn" style="padding: 4px;" disabled><span class="material-icons" style="font-size:18px;">chevron_right</span></button>
            </div>
        </div>
    </div>
</div>

<!-- Simulate Campaign Changes Modal -->
<div class="ga-campaign-settings-modal" id="simulate-modal">
    <div class="ga-modal-header">
        <span>Simulate campaign changes</span>
        <span class="material-icons close-btn" onclick="closeSimulateModal()">close</span>
    </div>
    <div class="ga-campaign-settings-body" style="padding: 24px;">
        <div style="margin-bottom: 20px;">
            <p style="color: var(--ga-text); font-size: 14px; line-height: 1.6;">
                Use this tool to simulate how changes to your campaign settings might affect performance metrics.
            </p>
        </div>
        <div class="ga-form-field" style="margin-bottom: 16px;">
            <label class="ga-form-label">Campaign</label>
            <select class="ga-form-input" style="width: 100%;">
                <option>Select a campaign</option>
                <option>Video views - 2025-10-11</option>
                <option>Search-2</option>
                <option>Search campaign - Tbs Studio@3 oct</option>
                <option>Performance Max-2</option>
                <option>Campaign #1</option>
            </select>
        </div>
        <div class="ga-form-field" style="margin-bottom: 16px;">
            <label class="ga-form-label">Budget change</label>
            <input type="text" class="ga-form-input" placeholder="Enter new budget (e.g., ₹500.00/day)">
        </div>
        <div class="ga-form-field" style="margin-bottom: 16px;">
            <label class="ga-form-label">Bid strategy</label>
            <select class="ga-form-input" style="width: 100%;">
                <option>Maximize clicks</option>
                <option>Maximize conversions</option>
                <option>Target CPA</option>
                <option>Target ROAS</option>
            </select>
        </div>
        <div class="ga-form-field" style="margin-bottom: 20px;">
            <label class="ga-form-label">Target CPA (if applicable)</label>
            <input type="text" class="ga-form-input" placeholder="Enter target CPA">
        </div>
        <div style="background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px; margin-bottom: 20px;">
            <div style="font-weight: 500; margin-bottom: 8px; color: var(--ga-text);">Simulated Results</div>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                <div>
                    <div style="font-size: 12px; color: var(--ga-text-muted);">Estimated Clicks</div>
                    <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--ga-text-muted);">Estimated Conversions</div>
                    <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--ga-text-muted);">Estimated Cost</div>
                    <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--ga-text-muted);">Estimated CPA</div>
                    <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                </div>
            </div>
        </div>
    </div>
    <div class="ga-modal-footer" style="justify-content: flex-end;">
        <div style="display:flex; gap:12px;">
            <button class="ga-btn-primary" onclick="closeSimulateModal()">Run Simulation</button>
            <button class="ga-btn-secondary" onclick="closeSimulateModal()" style="color: inherit;">Cancel</button>
        </div>
    </div>
</div>

        <!-- Bid Strategy Report View -->
        <div id="view-bid-strategy-report" class="ga-table-container" style="display: none;">
            <div class="ga-expand-header" style="display: none;">
                <div class="ga-expand-title">Bid Strategy Report</div>
                <span class="material-icons ga-expand-close" onclick="toggleTableExpand()">close</span>
            </div>
            <div class="bid-report-container">
                <!-- Left Panel: Campaign List -->
                <div class="bid-report-left-panel" style="position: relative;">
            <div style="padding: 16px; border-bottom: 1px solid var(--ga-border);">
                <button class="ga-btn-primary" onclick="toggleFilterMenuClick(event)" style="width: 100%; justify-content: center; display: flex; align-items: center; padding: 8px 16px;">
                    <span class="material-icons" style="font-size:18px; margin-right:8px;">add</span>
                    Add filter
                </button>
                <!-- Add Filter Dropdown -->
                <div id="filter-menu-bid-report" class="ga-filter-menu" style="position: absolute; top: 60px; left: 16px; right: 16px; z-index: 10002;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 16px; border-bottom: 1px solid var(--ga-border);">
                        <span style="font-size: 14px; font-weight: 500; color: var(--ga-text);">Filters</span>
                        <span class="material-icons ga-filter-menu-close" onclick="closeFilterMenu(event); return false;" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer; padding: 4px;">close</span>
                    </div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-account-name', event)">Account name</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-accounts', event)">Accounts</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-bid-strategy-name', event)">Bid strategy name</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-bid-strategy-type', event)">Bid strategy type</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-campaign', event)">Campaign</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-campaign-label', event)">Campaign label</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-campaign-name', event)">Campaign name</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-campaign-type', event)">Campaign type</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-campaign-status', event)">Campaign status</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-ad-group-status', event)">Ad group status</div>
                    <div class="ga-filter-item" onclick="showFilterModal('modal-device', event)">Device</div>
                </div>
            </div>
            <div style="padding: 16px;">
                <input type="text" placeholder="Search campaigns" class="ga-form-input" id="bid-report-search" style="width: 100%; margin-bottom: 16px; padding: 8px 12px;">
                <div id="bid-report-campaign-list">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Campaign</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Video views - 2025-10-11</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Search-2</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Search campign - Tbs Studio</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Performance Max-2</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 0; cursor: pointer;">
                        <input type="checkbox" class="ga-checkbox" checked>
                        <span style="font-size: 13px;">Campaign #1</span>
                    </label>
                </div>
            </div>
                </div>
                
                <!-- Right Panel: Report Content -->
                <div class="bid-report-right-panel">
            <!-- Header -->
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--ga-border); background: var(--ga-surface);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h1 style="font-size: 20px; font-weight: 400; margin: 0; color: var(--ga-text);">
                        Bid strategy report (<span id="bid-strategy-report-title">Target CPV</span>)
                    </h1>
                    <button class="ga-btn-secondary" onclick="closeBidStrategyReport()" style="padding: 8px 16px; font-size: 14px; font-weight: 500;">Close</button>
                </div>
                
                <!-- Filters and Date -->
                <div id="bid-report-filters" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <div id="bid-report-filter-pills" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="ga-filter-pill" data-filter-type="Campaign status" style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px; background: var(--ga-hover); border-radius: 16px; font-size: 12px;">
                            Campaign status: Enabled, Paused (is)
                            <span class="material-icons remove-filter-pill" style="font-size:16px; cursor:pointer;" onclick="removeBidReportFilter(this)">close</span>
                        </span>
                        <span class="ga-filter-pill" data-filter-type="Ad group status" style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px; background: var(--ga-hover); border-radius: 16px; font-size: 12px;">
                            Ad group status: Enabled, Paused (is)
                            <span class="material-icons remove-filter-pill" style="font-size:16px; cursor:pointer;" onclick="removeBidReportFilter(this)">close</span>
                        </span>
                    </div>
                    <button class="ga-btn-secondary" onclick="toggleFilterMenuClick(event)" style="padding: 4px 12px; font-size: 13px;">Add filter</button>
                    <a href="#" onclick="showAdGroupSettings(event); return false;" style="color: var(--ga-blue); font-size: 13px; text-decoration: none; cursor: pointer;">Ad group settings</a>
                    <div style="margin-left: auto; display: flex; align-items: center; gap: 8px; position: relative;">
                        <div style="font-size: 13px; color: var(--ga-text-muted);">Custom</div>
                        <div class="ga-date-range" onclick="toggleDropdown('dropdown-datepicker-bid-report-header', this)" style="min-width: 150px; padding: 4px 8px; cursor: pointer; position: relative;">
                            <span>Dec 12 - 13, 2025</span>
                            <span class="material-icons" style="font-size:16px; margin-left:4px; vertical-align: middle;">arrow_drop_down</span>
                        </div>
                        <a href="#" style="color: var(--ga-blue); font-size: 13px; text-decoration: none; margin-left: 8px;">Show last 30 days</a>
                        <!-- Date Picker Dropdown for Bid Report Header -->
                        <div id="dropdown-datepicker-bid-report-header" class="ga-date-picker-menu">
                            <div class="ga-dp-body">
                                <div class="ga-dp-sidebar">
                                    <div class="ga-dp-item" data-range="today">Today</div>
                                    <div class="ga-dp-item" data-range="yesterday">Yesterday</div>
                                    <div class="ga-dp-item" data-range="this-week">This week (Sun - Today)</div>
                                    <div class="ga-dp-item" data-range="last-7">Last 7 days</div>
                                    <div class="ga-dp-item" data-range="last-week">Last week (Sun - Sat)</div>
                                    <div class="ga-dp-item" data-range="last-14">Last 14 days</div>
                                    <div class="ga-dp-item" data-range="this-month">This month</div>
                                    <div class="ga-dp-item" data-range="last-30">Last 30 days</div>
                                    <div class="ga-dp-item" data-range="last-month">Last month</div>
                                    <div class="ga-dp-item" data-range="all-time">All time</div>
                                </div>
                                <div class="ga-dp-main">
                                    <div class="ga-dp-inputs">
                                        <div class="ga-dp-input-group">
                                            <div class="ga-dp-label">Start date</div>
                                            <div class="ga-dp-date-display" id="dp-start-date-bid-report-header">12/12/2025</div>
                                        </div>
                                        <div class="ga-dp-input-group">
                                            <div class="ga-dp-label">End date</div>
                                            <div class="ga-dp-date-display" id="dp-end-date-bid-report-header">13/12/2025</div>
                                        </div>
                                    </div>
                                    <div class="ga-dp-calendars">
                                        <div class="ga-calendar" id="calendar-1-bid-report-header">
                                            <div class="ga-cal-header">
                                                <span class="material-icons ga-cal-prev" style="font-size:16px; cursor:pointer;">chevron_left</span>
                                                <span class="ga-cal-month-year"></span>
                                                <span style="width: 24px; flex-shrink: 0;"></span>
                                            </div>
                                            <div class="ga-cal-grid" id="cal-grid-1-bid-report-header"></div>
                                        </div>
                                        <div class="ga-calendar" id="calendar-2-bid-report-header">
                                            <div class="ga-cal-header">
                                                <span style="width: 24px; flex-shrink: 0;"></span>
                                                <span class="ga-cal-month-year"></span>
                                                <span class="material-icons ga-cal-next" style="font-size:16px; cursor:pointer;">chevron_right</span>
                                            </div>
                                            <div class="ga-cal-grid" id="cal-grid-2-bid-report-header"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ga-dp-footer">
                                <div style="margin-right:auto; display:flex; align-items:center; gap:8px;">
                                    <span style="font-size:13px;">Compare</span>
                                    <span class="material-icons ga-compare-toggle" style="color:#bdc1c6; font-size:24px; cursor:pointer;">toggle_off</span>
                                </div>
                                <button class="ga-apply-btn ga-dp-cancel" style="color:var(--ga-text);">Cancel</button>
                                <button class="ga-apply-btn ga-dp-apply">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div style="padding: 24px;">
                <!-- Campaign and Date Selection -->
                <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <label style="font-size: 13px; color: var(--ga-text-muted);">Campaign:</label>
                        <select id="bid-report-campaign-select" class="ga-form-input" style="min-width: 200px;">
                            <option>Video views - 2025-10-11</option>
                            <option>Search-2</option>
                            <option>Search campaign - Tbs Studio@3 oct</option>
                            <option>Performance Max-2</option>
                            <option>Campaign #1</option>
                        </select>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; position: relative;">
                        <span style="font-size: 13px; color: var(--ga-text-muted);">Yesterday</span>
                        <div class="ga-date-range" onclick="toggleDropdown('dropdown-datepicker-bid-report', this)" style="min-width: 150px; padding: 4px 8px; cursor: pointer; position: relative;">
                            <span>Dec 14, 2025</span>
                            <span class="material-icons" style="font-size:16px; margin-left:4px; vertical-align: middle;">arrow_drop_down</span>
                        </div>
                        <!-- Date Picker Dropdown for Bid Report -->
                        <div id="dropdown-datepicker-bid-report" class="ga-date-picker-menu">
                            <div class="ga-dp-body">
                                <div class="ga-dp-sidebar">
                                    <div class="ga-dp-item" data-range="today">Today</div>
                                    <div class="ga-dp-item" data-range="yesterday">Yesterday</div>
                                    <div class="ga-dp-item" data-range="this-week">This week (Sun - Today)</div>
                                    <div class="ga-dp-item" data-range="last-7">Last 7 days</div>
                                    <div class="ga-dp-item" data-range="last-week">Last week (Sun - Sat)</div>
                                    <div class="ga-dp-item" data-range="last-14">Last 14 days</div>
                                    <div class="ga-dp-item" data-range="this-month">This month</div>
                                    <div class="ga-dp-item" data-range="last-30">Last 30 days</div>
                                    <div class="ga-dp-item" data-range="last-month">Last month</div>
                                    <div class="ga-dp-item" data-range="all-time">All time</div>
                                </div>
                                <div class="ga-dp-main">
                                    <div class="ga-dp-inputs">
                                        <div class="ga-dp-input-group">
                                            <div class="ga-dp-label">Start date</div>
                                            <div class="ga-dp-date-display" id="dp-start-date-bid-report">12/12/2025</div>
                                        </div>
                                        <div class="ga-dp-input-group">
                                            <div class="ga-dp-label">End date</div>
                                            <div class="ga-dp-date-display" id="dp-end-date-bid-report">13/12/2025</div>
                                        </div>
                                    </div>
                                    <div class="ga-dp-calendars">
                                        <div class="ga-calendar" id="calendar-1-bid-report">
                                            <div class="ga-cal-header">
                                                <span class="material-icons ga-cal-prev" style="font-size:16px; cursor:pointer;">chevron_left</span>
                                                <span class="ga-cal-month-year"></span>
                                                <span style="width: 24px; flex-shrink: 0;"></span>
                                            </div>
                                            <div class="ga-cal-grid" id="cal-grid-1-bid-report"></div>
                                        </div>
                                        <div class="ga-calendar" id="calendar-2-bid-report">
                                            <div class="ga-cal-header">
                                                <span style="width: 24px; flex-shrink: 0;"></span>
                                                <span class="ga-cal-month-year"></span>
                                                <span class="material-icons ga-cal-next" style="font-size:16px; cursor:pointer;">chevron_right</span>
                                            </div>
                                            <div class="ga-cal-grid" id="cal-grid-2-bid-report"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ga-dp-footer">
                                <div style="margin-right:auto; display:flex; align-items:center; gap:8px;">
                                    <span style="font-size:13px;">Compare</span>
                                    <span class="material-icons ga-compare-toggle" style="color:#bdc1c6; font-size:24px; cursor:pointer;">toggle_off</span>
                                </div>
                                <button class="ga-apply-btn ga-dp-cancel" style="color:var(--ga-text);">Cancel</button>
                                <button class="ga-apply-btn ga-dp-apply">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Strategy Status -->
                <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
                    <h4 style="font-size: 16px; font-weight: 500; margin: 0 0 8px 0; color: var(--ga-text);">Strategy status</h4>
                    <p style="font-size: 13px; color: var(--ga-text-muted); margin: 0 0 16px 0;">Get current status of your bid strategy and actions that may improve performance</p>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <span class="material-icons" style="color: var(--ga-green); font-size: 20px;">check_circle</span>
                        <span style="font-weight: 500; color: var(--ga-green); font-size: 14px;">Active</span>
                    </div>
                    <p style="font-size: 13px; color: var(--ga-text-muted); margin: 0;">The bid strategy is setting bids to optimize performance. No changes are needed at this time.</p>
                </div>
                
                <!-- Performance History -->
                <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
                    <h4 style="font-size: 16px; font-weight: 500; margin: 0 0 8px 0; color: var(--ga-text);">Performance history</h4>
                    <p style="font-size: 13px; color: var(--ga-text-muted); margin: 0 0 16px 0;">Review past performance and compare metrics</p>
                    <div style="display: flex; gap: 24px; margin-bottom: 16px; flex-wrap: wrap;">
                        <div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px;">Cost</div>
                            <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">₹0.00</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px;">Clicks</div>
                            <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">0</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px;">Avg. CPC</div>
                            <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-bottom: 4px;">CTR</div>
                            <div style="font-size: 18px; font-weight: 500; color: var(--ga-text);">--</div>
                        </div>
                    </div>
                    <div style="height: 200px; border: 1px solid var(--ga-border); border-radius: 4px; display: flex; align-items: center; justify-content: center; background: var(--ga-bg);">
                        <span style="color: var(--ga-text-muted); font-size: 13px;">No data available for the selected period</span>
                    </div>
                </div>
                
                <!-- Ad Rotation -->
                <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 8px; padding: 20px;">
                    <h4 style="font-size: 16px; font-weight: 500; margin: 0 0 16px 0; color: var(--ga-text);">Ad rotation</h4>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="font-size: 13px; color: var(--ga-text);">Optimize: Prefer best performing</div>
                        <div style="font-size: 13px; color: var(--ga-text);">Optimize: Prefer best performing</div>
                        <div style="font-size: 13px; color: var(--ga-text);">Optimize: Prefer best performing</div>
                        <div style="font-size: 13px; color: var(--ga-text);">Optimize: Prefer best performing</div>
                        <div style="font-size: 13px; color: var(--ga-text);">Optimize: Prefer best performing</div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--ga-border);">
                    <span style="font-size: 12px; color: var(--ga-text-muted);">1-5 of 5</span>
                    <button class="ga-icon-btn" disabled style="padding: 4px;">
                        <span class="material-icons" style="font-size:18px;">chevron_left</span>
                    </button>
                    <button class="ga-icon-btn" disabled style="padding: 4px;">
                        <span class="material-icons" style="font-size:18px;">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Auction Insights View -->
        <div id="view-auction-insights" class="ga-table-container" style="display: none;">
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--ga-border); background: var(--ga-surface);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h1 style="font-size: 20px; font-weight: 400; margin: 0; color: var(--ga-text); display: flex; align-items: center; gap: 8px;">
                        Auction insights
                        <span class="material-icons help-icon" style="font-size: 18px;">info_outline</span>
                    </h1>
                    <button class="ga-btn-secondary" onclick="closeAuctionInsights()">
                        <span class="material-icons">close</span>
                    </button>
                </div>
                
                <!-- Filters and Date -->
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px;">
                    <div class="ga-filter-pill" style="background: #e8f0fe; border: none;">
                        <span class="material-icons">flag</span>
                        <span>Campaign: Campaign #1, Search-2, + 3 more</span>
                        <span class="material-icons" style="cursor: pointer;" onclick="removeFilterPill(this)">close</span>
                    </div>
                    <button class="ga-btn-secondary" onclick="toggleFilterMenuClick(event)">
                        <span class="material-icons">add</span>
                        Add filter
                    </button>
                </div>
                
                <!-- Date Range -->
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div class="ga-date-range" style="position: relative;">
                        <button class="ga-btn-secondary" onclick="toggleDropdown('dropdown-datepicker-auction', this)">
                            <span>Custom</span>
                            <span id="date-range-display-auction" style="margin: 0 8px;">Dec 1 - 16, 2025</span>
                            <span class="material-icons">arrow_drop_down</span>
                        </button>
                        <!-- Date picker dropdown will be inserted here -->
                    </div>
                    <button class="ga-icon-btn">
                        <span class="material-icons">chevron_left</span>
                    </button>
                    <button class="ga-icon-btn">
                        <span class="material-icons">chevron_right</span>
                    </button>
                    <a href="#" style="color: var(--ga-blue); font-size: 13px; text-decoration: none;">Show last 30 days</a>
                    <div style="margin-left: auto; display: flex; gap: 8px;">
                        <button class="ga-btn-secondary">Reset</button>
                        <button class="ga-btn-primary">Save</button>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div style="padding: 24px;">
                <!-- Action Buttons -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;">
                    <button class="ga-btn-secondary">
                        <span class="material-icons">search</span>
                        Search
                    </button>
                    <button class="ga-btn-secondary">
                        <span class="material-icons">view_column</span>
                        Segment
                    </button>
                    <button class="ga-btn-secondary">
                        <span class="material-icons">view_column</span>
                        Columns
                    </button>
                    <button class="ga-btn-secondary">
                        <span class="material-icons">download</span>
                        Download
                    </button>
                    <button class="ga-btn-secondary">
                        <span class="material-icons">open_in_full</span>
                        Expand
                    </button>
                </div>
                
                <!-- Table -->
                <div style="border: 1px solid var(--ga-border); border-radius: 4px; overflow: hidden;">
                    <table class="ga-table" style="margin: 0;">
                        <thead>
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Display URL domain</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right; cursor: pointer;">
                                    Impression share
                                    <span class="material-icons" style="font-size: 16px; vertical-align: middle;">arrow_drop_down</span>
                                </th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right;">Overlap rate</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right;">Position above rate</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right;">Top of page rate</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right;">Abs. Top of page rate</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: right;">Outranking share</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 80px 24px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 16px;">
                                        <span class="material-icons" style="font-size: 64px; color: var(--ga-text-muted); transform: rotate(180deg);">filter_alt</span>
                                        <div style="font-size: 14px; color: var(--ga-text); font-weight: 500;">Not enough activity to create an auction insights report.</div>
                                        <div style="font-size: 13px; color: var(--ga-text-muted);">Change the date range or adjust your selection.</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Change History View -->
        <div id="view-change-history" class="ga-table-container" style="display: none;">
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--ga-border); background: var(--ga-surface);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h1 style="font-size: 20px; font-weight: 400; margin: 0; color: var(--ga-text);">Change history</h1>
                    <button class="ga-btn-secondary" onclick="closeChangeHistory()">
                        <span class="material-icons">close</span>
                    </button>
                </div>
                
                <!-- Date Range -->
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div class="ga-date-range" style="position: relative;">
                        <button class="ga-btn-secondary" onclick="toggleDropdown('dropdown-datepicker-history', this)">
                            <span>Custom</span>
                            <span id="date-range-display-history" style="margin: 0 8px;">Dec 1 - 16, 2025</span>
                            <span class="material-icons">arrow_drop_down</span>
                        </button>
                        <!-- Date picker dropdown will be inserted here -->
                    </div>
                    <button class="ga-icon-btn">
                        <span class="material-icons">chevron_left</span>
                    </button>
                    <button class="ga-icon-btn">
                        <span class="material-icons">chevron_right</span>
                    </button>
                    <a href="#" style="color: var(--ga-blue); font-size: 13px; text-decoration: none;">Show last 30 days</a>
                    <div style="margin-left: auto; display: flex; gap: 8px;">
                        <button class="ga-btn-secondary">Reset</button>
                        <button class="ga-btn-primary">Save</button>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div style="padding: 24px;">
                <!-- Change Overview Tabs -->
                <div style="display: flex; gap: 24px; border-bottom: 1px solid var(--ga-border); margin-bottom: 24px;">
                    <button class="ga-tab">By user</button>
                    <button class="ga-tab">By campaign</button>
                    <button class="ga-tab active">Performance</button>
                </div>
                
                <!-- Performance Graph -->
                <div style="background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 4px; padding: 20px; margin-bottom: 24px;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                        <select class="ga-form-input" style="min-width: 120px; padding: 6px 12px; font-size: 13px;">
                            <option>Clicks</option>
                        </select>
                        <select class="ga-form-input" style="min-width: 120px; padding: 6px 12px; font-size: 13px;">
                            <option>None</option>
                        </select>
                        <button class="ga-btn-secondary">Adjust</button>
                        <div style="margin-left: auto; position: relative;">
                            <button class="ga-btn-secondary" onclick="toggleDropdown('dropdown-time-period', this)">
                                Time period
                                <span class="material-icons">arrow_drop_down</span>
                            </button>
                            <div id="dropdown-time-period" class="ga-dropdown-menu" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 4px; min-width: 150px; z-index: 10054;">
                                <div class="ga-dd-item" onclick="selectTimePeriod('Daily', this)">Daily</div>
                                <div class="ga-dd-item" onclick="selectTimePeriod('Weekly', this)">Weekly</div>
                                <div class="ga-dd-item" onclick="selectTimePeriod('Monthly', this)">Monthly</div>
                                <div class="ga-dd-item" onclick="selectTimePeriod('Quarterly', this)">Quarterly</div>
                                <div class="ga-dd-item" onclick="selectTimePeriod('Yearly', this)">Yearly</div>
                            </div>
                        </div>
                    </div>
                    <div style="height: 200px; border: 1px solid var(--ga-border); border-radius: 4px; display: flex; align-items: center; justify-content: center; background: var(--ga-bg); position: relative;">
                        <!-- Simple line chart representation -->
                        <svg width="100%" height="100%" style="position: absolute; top: 0; left: 0;">
                            <line x1="0" y1="200" x2="100%" y2="0" stroke="#1a73e8" stroke-width="2" fill="none"/>
                            <polygon points="0,200 1000,0 1000,200 0,200" fill="rgba(26, 115, 232, 0.1)"/>
                        </svg>
                        <div style="position: relative; z-index: 1; text-align: center;">
                            <div style="font-size: 12px; color: var(--ga-text-muted);">Y-axis: 0, 1, 2</div>
                            <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 8px;">Dec 1, 2025 - Dec 16, 2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Tabs -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
                    <button class="ga-filter-pill" style="background: #e8f0fe; border: none;">
                        <span class="material-icons" style="font-size: 16px; color: #1a73e8;">check</span>
                        All changes
                    </button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Budget</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Bidding</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Audience</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Location</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Language</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Conversion</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Asset</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Status</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Feed</button>
                    <button class="ga-btn-secondary" style="border-radius: 16px;">Other</button>
                    <div class="ga-filter-pill" style="background: #e8f0fe; border: none;">
                        <span>Campaign: Campaign #1, Search-2, + 3 more</span>
                        <span class="material-icons" style="font-size: 16px; cursor: pointer; color: #1a73e8;" onclick="removeFilterPill(this)">close</span>
                    </div>
                    <button class="ga-btn-secondary" onclick="toggleFilterMenuClick(event)">
                        <span class="material-icons">add</span>
                        Add filter
                    </button>
                </div>
                
                <!-- Change Log Table -->
                <div style="border: 1px solid var(--ga-border); border-radius: 4px; overflow: hidden;">
                    <table class="ga-table" style="margin: 0;">
                        <thead>
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">User / Date & Time</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Tool</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Change</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Campaign</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Ad group</th>
                                <th style="padding: 12px 16px; font-weight: 500; font-size: 13px; text-align: left;">Asset group</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 80px 24px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 16px;">
                                        <span class="material-icons" style="font-size: 64px; color: var(--ga-text-muted);">filter_alt</span>
                                        <div style="font-size: 14px; color: var(--ga-text); font-weight: 500;">You don't have any changes that match your dates or filters</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
        </div>
    </div>
</div>

<!-- Campaign Settings Modal -->
<div class="ga-campaign-settings-modal" id="campaign-settings-modal">
    <div class="ga-campaign-settings-header">
        <div class="ga-campaign-settings-title">Campaign settings</div>
        <div class="ga-campaign-settings-subtitle">
            <span id="settings-status">Status: Eligible</span>
            <span>|</span>
            <span id="settings-type">Type: Performance Max</span>
            <span>|</span>
            <span id="settings-opt-score">Optimization score: -</span>
        </div>
        <span class="material-icons ga-ad-group-modal-close" onclick="closeCampaignSettingsModal()" style="position: absolute; top: 16px; right: 24px; cursor: pointer;">close</span>
    </div>
    <div class="ga-campaign-settings-body">
        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">General settings</div>
            <div class="ga-settings-rows">
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'campaign-name')">
                <div class="ga-settings-label">Campaign name</div>
                <div class="ga-settings-value" id="settings-campaign-name" style="display: flex; align-items: center; gap: 8px;">
                    <span>Campaign #1</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'campaign-status')">
                <div class="ga-settings-label">Campaign status</div>
                <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                    <span class="status-dot"></span>
                    <span>Enabled</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                </div>
            </div>
            <div class="ga-settings-row">
                <div class="ga-settings-label">Merchant and Comparison Shopping Service</div>
                <div class="ga-settings-value">
                    <span style="color: var(--ga-text-muted);">Not set up: </span>
                    <a href="#" class="ga-settings-link">Add a Merchant Center account to advertise products and drive more sales</a>
                </div>
            </div>
            <div class="ga-settings-row">
                <div class="ga-settings-label">Store locations</div>
                <div class="ga-settings-value">All locations</div>
            </div>
            <div class="ga-settings-row">
                <div class="ga-settings-label">Dynamic ads feed</div>
                <div class="ga-settings-value">No data feed</div>
            </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Budget and bidding optimization</div>
            <div class="ga-settings-rows">
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'budget')">
                <div class="ga-settings-label">Budget</div>
                <div class="ga-settings-value" id="settings-budget" style="display: flex; align-items: center; gap: 8px;">
                    <span>₹1,100.00/day</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'conversion-goals')">
                <div class="ga-settings-label">Conversion goals</div>
                <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                    <span>Account-default</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'bidding')">
                <div class="ga-settings-label">Bidding</div>
                <div class="ga-settings-value" id="settings-bidding" style="display: flex; align-items: center; gap: 8px;">
                    <span>Maximize conversions (Target CPA - ₹5.00)</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'customer-acquisition')">
                <div class="ga-settings-label">Customer acquisition</div>
                <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                    <span>Bid equally for new and existing customers</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'customer-retention')">
                <div class="ga-settings-label">Customer retention</div>
                <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                    <span>Do not adjust bidding to re-engage lapsed customers</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
            </div>
            <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'value-rules')">
                <div class="ga-settings-label">Value rules</div>
                <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                    <span>No rule set</span>
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                </div>
            </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Locations</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'locations')">
                <div class="ga-settings-label">Locations</div>
                    <div class="ga-settings-value" id="settings-location" style="display: flex; align-items: center; gap: 8px;">
                        <span>New Delhi, Delhi, India (city)</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Languages</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'languages')">
                <div class="ga-settings-label">Languages</div>
                    <div class="ga-settings-value" id="settings-language" style="display: flex; align-items: center; gap: 8px;">
                        <span>All languages</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">EU political ads</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'eu-political-ads')">
                <div class="ga-settings-label">EU political ads</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>Doesn't have EU political ads</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Start and end dates</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'start-end-dates')">
                <div class="ga-settings-label">Start and end dates</div>
                    <div class="ga-settings-value" id="settings-dates" style="display: flex; align-items: center; gap: 8px;">
                        <span>Start date: October 25, 2025<br>End date: Not set</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Brand guidelines</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'brand-guidelines')">
                <div class="ga-settings-label">Brand guidelines</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>Tbs Studio, 1 logo</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Asset optimization</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'asset-optimization')">
                <div class="ga-settings-label">Asset optimization</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>Text customization, final URL expansion, and 2 more are turned on</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
            </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Campaign URL options</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'campaign-url-options')">
                    <div class="ga-settings-label">Campaign URL options</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>No options set</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Page feeds</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'page-feeds')">
                    <div class="ga-settings-label">Page feeds</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>Add page feeds to your campaign</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Devices</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'devices')">
                    <div class="ga-settings-label">Devices</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>Ads will show on computers, mobile phones, tablets, and TV screens</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Brand exclusions</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'brand-exclusions')">
                    <div class="ga-settings-label">Brand exclusions</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>No brand lists excluded</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Demographic exclusions</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'demographic-exclusions')">
                    <div class="ga-settings-label">Demographic exclusions</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>No demographic exclusions</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-settings-section collapsed">
            <div class="ga-settings-section-title" onclick="toggleSettingsSection(this)">Third-party measurement</div>
            <div class="ga-settings-rows">
                <div class="ga-settings-row" style="cursor: pointer;" onclick="openSettingsDropdown(this, 'third-party-measurement')">
                    <div class="ga-settings-label">Third-party measurement</div>
                    <div class="ga-settings-value" style="display: flex; align-items: center; gap: 8px;">
                        <span>None</span>
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ga-campaign-settings-footer" style="padding: 16px 24px; border-top: 1px solid var(--ga-border); background: var(--ga-nav-bg); position: sticky; bottom: 0; z-index: 10003; flex-shrink: 0;">
        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            <button class="ga-btn-secondary" onclick="closeCampaignSettingsModal()" style="padding: 8px 16px; font-size: 13px; color: inherit;">Cancel</button>
            <button class="ga-btn-primary" onclick="saveCampaignSettings()" style="padding: 8px 24px; font-size: 13px;">Save</button>
        </div>
    </div>
</div>

<!-- Ad Group Settings Modal -->
<div class="ga-ad-group-modal" id="ad-group-modal">
    <div class="ga-ad-group-modal-header">
        <div>
            <div class="ga-ad-group-modal-title">Ad group settings</div>
            <div style="font-size: 13px; color: var(--ga-text-muted); margin-top: 4px;">
                <span style="color: #d93025;">Status: Not eligible</span> | <span>Type: Standard</span>
            </div>
        </div>
        <span class="material-icons ga-ad-group-modal-close" onclick="closeAdGroupModal()">close</span>
    </div>
    <div class="ga-ad-group-modal-body">
        <div class="ga-ad-group-section">
            <div class="ga-ad-group-section-title">Overview</div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Ad group name</div>
                <div class="ga-ad-group-field-value">Ad group 1</div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Ad group status</div>
                <div class="ga-ad-group-field-value">
                    <span class="status-dot"></span>
                    Enabled
                </div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Ad group type</div>
                <div class="ga-ad-group-field-value">Standard</div>
            </div>
        </div>

        <div class="ga-ad-group-section">
            <div class="ga-ad-group-section-title">Budget and bidding optimization</div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Bidding</div>
                <div class="ga-ad-group-field-value">Maximize clicks</div>
            </div>
        </div>

        <div class="ga-ad-group-section">
            <div class="ga-ad-group-section-title">Ad group settings for AI Max</div>
            <div class="ga-ad-group-info-banner">
                <div>Turn on AI Max in your campaign to use these ad group level settings</div>
                <button class="ga-ad-group-info-btn">Go to campaign settings</button>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Search term matching <span class="ga-beta-badge" style="font-size: 11px; background: var(--ga-blue); padding: 2px 6px; border-radius: 3px; margin-left: 4px;">BETA</span></div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'search-term', event)">
                    <span class="ga-ad-group-dropdown-text">Using only your keywords and match types</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-search-term">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'search-term', 'Using only your keywords and match types', event)">Using only your keywords and match types</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'search-term', 'Using all search terms', event)">Using all search terms</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'search-term', 'Using broad match keywords only', event)">Using broad match keywords only</div>
                    </div>
                </div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Brand inclusions</div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'brand-inclusions', event)">
                    <span class="ga-ad-group-dropdown-text">Limiting to: 0 brand lists</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-brand-inclusions">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'brand-inclusions', 'Limiting to: 0 brand lists', event)">Limiting to: 0 brand lists</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'brand-inclusions', 'Limiting to: 1 brand list', event)">Limiting to: 1 brand list</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'brand-inclusions', 'Limiting to: 2 brand lists', event)">Limiting to: 2 brand lists</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'brand-inclusions', 'No brand restrictions', event)">No brand restrictions</div>
                    </div>
                </div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Locations of interest</div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'locations', event)">
                    <span class="ga-ad-group-dropdown-text">Add locations of interest</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-locations">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'locations', 'Add locations of interest', event)">Add locations of interest</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'locations', 'New Delhi, India', event)">New Delhi, India</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'locations', 'Mumbai, India', event)">Mumbai, India</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'locations', 'Bangalore, India', event)">Bangalore, India</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'locations', 'No locations set', event)">No locations set</div>
                    </div>
                </div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">URL inclusions</div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'url-inclusions', event)">
                    <span class="ga-ad-group-dropdown-text">No URL inclusions</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-url-inclusions">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-inclusions', 'No URL inclusions', event)">No URL inclusions</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-inclusions', 'Include: example.com', event)">Include: example.com</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-inclusions', 'Include: mysite.com', event)">Include: mysite.com</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-ad-group-section">
            <div class="ga-ad-group-section-title">Other settings</div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Ad group URL options</div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'url-options', event)">
                    <span class="ga-ad-group-dropdown-text">No options set</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-url-options">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-options', 'No options set', event)">No options set</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-options', 'Final URL suffix', event)">Final URL suffix</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'url-options', 'Tracking template', event)">Tracking template</div>
                    </div>
                </div>
            </div>
            <div class="ga-ad-group-field">
                <div class="ga-ad-group-field-label">Ad rotation</div>
                <div class="ga-ad-group-dropdown" onclick="toggleAdGroupDropdown(this, 'ad-rotation', event)">
                    <span class="ga-ad-group-dropdown-text">Use campaign setting</span>
                    <span class="material-icons ga-ad-group-dropdown-arrow">arrow_drop_down</span>
                    <div class="ga-ad-group-dropdown-menu" id="dropdown-ad-rotation">
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'ad-rotation', 'Use campaign setting', event)">Use campaign setting</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'ad-rotation', 'Optimize: Prefer best performing ads', event)">Optimize: Prefer best performing ads</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'ad-rotation', 'Rotate indefinitely', event)">Rotate indefinitely</div>
                        <div class="ga-ad-group-dropdown-item" onclick="selectAdGroupOption(this, 'ad-rotation', 'Rotate evenly for 90 days', event)">Rotate evenly for 90 days</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Campaign Modal -->
<div class="ga-new-campaign-modal" id="new-campaign-modal">
    <div class="ga-new-campaign-header">
        <div style="font-size: 20px; font-weight: 400; color: var(--ga-text);">New campaign</div>
        <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted);" onclick="closeNewCampaignModal(event); return false;">close</span>
    </div>
    <div class="ga-new-campaign-body" id="new-campaign-body">
        <!-- Content will be dynamically loaded -->
    </div>
</div>

<!-- New Draft Modal -->
<div class="ga-filter-modal" id="new-draft-modal" style="width: 500px;">
    <div class="ga-modal-header">
        <span>New draft</span>
        <span class="material-icons close-btn" onclick="closeNewDraftModal()">close</span>
    </div>
    <div class="ga-modal-body">
        <div style="margin-bottom: 16px; font-size: 13px; color: var(--ga-text);">
            A draft lets you prepare multiple changes to your campaign.
        </div>
        <div class="ga-form-field">
            <div class="ga-form-label">Select a campaign</div>
            <select class="ga-form-input">
                <option>Search campaign - Tbs Studio@3 oct</option>
                <option>Search-2</option>
                <option>Video views - 2025-10-11</option>
                <option>Performance Max-2</option>
                <option>Campaign #1</option>
            </select>
        </div>
        <div class="ga-form-field">
            <div class="ga-form-label">Draft name</div>
            <input type="text" class="ga-form-input" placeholder="Enter draft name">
        </div>
        <div class="ga-form-field">
            <div class="ga-form-label">Description (optional)</div>
            <textarea class="ga-form-input" style="height: 80px; resize: vertical;" placeholder="Enter description"></textarea>
            <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px;">0/2048</div>
        </div>
    </div>
    <div class="ga-modal-footer">
        <button class="ga-btn-secondary" onclick="closeNewDraftModal()" style="color: inherit;">Cancel</button>
        <button class="ga-btn-primary" onclick="saveNewDraft()">Save</button>
    </div>
</div>


    <!-- Add Note Modal -->
    <div id="modal-add-note" class="ga-filter-modal">
        <div class="ga-filter-modal-content">
            <div style="padding:16px 24px; border-bottom:1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size:20px; font-weight:400; color: var(--ga-text);">Add note (<span id="add-note-campaign-count">0</span> campaigns selected)</div>
                <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;" onclick="closeAddNoteModal(event); return false;">close</span>
            </div>
            <div style="padding:16px 24px;">
                <div style="margin-bottom:16px;">
                    <div style="border:1px solid var(--ga-border); border-radius:4px; padding:10px 12px; display:flex; align-items:center; justify-content:space-between; cursor:pointer; background: var(--ga-surface);" onclick="openDatePicker()">
                        <span style="color: var(--ga-text); font-size: 14px;">Dec 12, 2025</span>
                        <span class="material-icons" style="font-size:18px; color:var(--ga-text-muted);">arrow_drop_down</span>
                    </div>
                </div>
                <div style="font-size:13px; color:var(--ga-text-muted); margin-bottom:8px;">
                    Account
                </div>
                <div style="margin-bottom:16px;">
                    <textarea id="add-note-textarea" class="ga-form-input" style="width:100%; min-height:100px; resize:vertical; padding:10px 12px; border: 2px solid var(--ga-blue);" placeholder="Note"></textarea>
                </div>
                <div style="font-size:12px; color:var(--ga-text-muted);">
                    This note will be owned by and visible to Account: Tbs Studio
                </div>
            </div>
            <div style="padding:16px 24px; border-top:1px solid var(--ga-border); display:flex; justify-content:flex-end; gap:12px; background: var(--ga-nav-bg);">
                <button class="ga-btn-secondary" onclick="closeAddNoteModal(event); return false;" style="color: inherit;">Cancel</button>
                <button class="ga-btn-primary" onclick="saveNote()">Save</button>
            </div>
        </div>
    </div>
    
    <!-- Edit Campaign Name Modal -->
    <div id="modal-edit-campaign-name" class="ga-filter-modal" style="display: none;">
        <div class="ga-filter-modal-content" style="max-width: 500px; width: 90%;">
            <div style="padding:16px 24px; border-bottom:1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size:20px; font-weight:400; color: var(--ga-text);">Campaign</div>
                <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;" onclick="closeEditCampaignNameModal(event); return false;">close</span>
            </div>
            <div style="padding:16px 24px;">
                <div style="margin-bottom:16px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Campaign name</label>
                    <input type="text" id="edit-campaign-name-input" class="ga-form-input" style="width:100%; padding:10px 12px;" placeholder="Enter campaign name">
                </div>
            </div>
            <div style="padding:16px 24px; border-top:1px solid var(--ga-border); display:flex; justify-content:flex-end; gap:12px; background: var(--ga-nav-bg);">
                <button class="ga-btn-secondary" onclick="closeEditCampaignNameModal(event); return false;" style="color: inherit;">Cancel</button>
                <button class="ga-btn-primary" onclick="saveCampaignName()">Save</button>
            </div>
        </div>
    </div>
    
    <!-- Edit Campaign Budget Modal -->
    <div id="modal-edit-campaign-budget" class="ga-filter-modal" style="display: none;">
        <div class="ga-filter-modal-content" style="max-width: 500px; width: 90%;">
            <div style="padding:16px 24px; border-bottom:1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size:20px; font-weight:400; color: var(--ga-text);">Budget</div>
                <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;" onclick="closeEditCampaignBudgetModal(event); return false;">close</span>
            </div>
            <div style="padding:16px 24px;">
                <div style="margin-bottom:16px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Budget</label>
                    <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 8px;">Set your average daily budget for this campaign</div>
                    <input type="text" id="edit-campaign-budget-input" class="ga-form-input" style="width:100%; padding:10px 12px;" placeholder="Enter budget (e.g., ₹100.00/day)">
                </div>
                <div style="background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px; margin-top: 16px;">
                    <div style="font-size: 13px; color: var(--ga-text); line-height: 1.6;">
                        For the month, you won't pay more than your daily budget times the average number of days in a month. Some days you might spend less than your daily budget, and on others you might spend up to twice as much.
                        <a href="#" style="color: var(--ga-blue); text-decoration: none;">Learn more about average daily budget</a>
                    </div>
                </div>
            </div>
            <div style="padding:16px 24px; border-top:1px solid var(--ga-border); display:flex; justify-content:flex-end; gap:12px; background: var(--ga-nav-bg);">
                <button class="ga-btn-secondary" onclick="closeEditCampaignBudgetModal(event); return false;" style="color: inherit;">Cancel</button>
                <button class="ga-btn-primary" onclick="saveCampaignBudget()">Save</button>
            </div>
        </div>
    </div>
    
    <!-- New Label Modal -->
    <div id="modal-new-label" class="ga-filter-modal" style="display: none;">
        <div class="ga-filter-modal-content" style="max-width: 500px; width: 90%;">
            <div style="padding:16px 24px; border-bottom:1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size:20px; font-weight:400; color: var(--ga-text);">New label</div>
                <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;" onclick="closeNewLabelModal(event); return false;">close</span>
            </div>
            <div style="padding:24px;">
                <!-- Color Selector -->
                <div style="margin-bottom:24px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 12px;">Color</label>
                    <div id="label-color-picker" style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <div class="label-color-option" data-color="#00bcd4" style="width: 32px; height: 32px; border-radius: 50%; background: #00bcd4; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#00bcd4')">
                            <span class="material-icons" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 18px; color: #fff; display: block;">check</span>
                        </div>
                        <div class="label-color-option" data-color="#ff5252" style="width: 32px; height: 32px; border-radius: 50%; background: #ff5252; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#ff5252')"></div>
                        <div class="label-color-option" data-color="#ff9800" style="width: 32px; height: 32px; border-radius: 50%; background: #ff9800; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#ff9800')"></div>
                        <div class="label-color-option" data-color="#795548" style="width: 32px; height: 32px; border-radius: 50%; background: #795548; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#795548')"></div>
                        <div class="label-color-option" data-color="#4caf50" style="width: 32px; height: 32px; border-radius: 50%; background: #4caf50; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#4caf50')"></div>
                        <div class="label-color-option" data-color="#9c27b0" style="width: 32px; height: 32px; border-radius: 50%; background: #9c27b0; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#9c27b0')"></div>
                        <div class="label-color-option" data-color="#1a73e8" style="width: 32px; height: 32px; border-radius: 50%; background: #1a73e8; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#1a73e8')"></div>
                        <div class="label-color-option" data-color="#f44336" style="width: 32px; height: 32px; border-radius: 50%; background: #f44336; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#f44336')"></div>
                        <div class="label-color-option" data-color="#2e7d32" style="width: 32px; height: 32px; border-radius: 50%; background: #2e7d32; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#2e7d32')"></div>
                        <div class="label-color-option" data-color="#607d8b" style="width: 32px; height: 32px; border-radius: 50%; background: #607d8b; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#607d8b')"></div>
                        <div class="label-color-option" data-color="#bdbdbd" style="width: 32px; height: 32px; border-radius: 50%; background: #bdbdbd; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#bdbdbd')"></div>
                        <div class="label-color-option" data-color="#424242" style="width: 32px; height: 32px; border-radius: 50%; background: #424242; cursor: pointer; border: 2px solid var(--ga-border); position: relative;" onclick="selectLabelColor(this, '#424242')"></div>
                    </div>
                </div>
                
                <!-- Name Input -->
                <div style="margin-bottom:24px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Name<span style="color: #d93025;">*</span></label>
                    <input type="text" id="new-label-name-input" class="ga-form-input" style="width:100%; padding:10px 12px;" placeholder="Enter label name" maxlength="80" onkeyup="updateLabelNameCounter()">
                    <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px;">
                        <span id="label-name-char-count">0</span> / 80
                    </div>
                </div>
                
                <!-- Description Input -->
                <div style="margin-bottom:24px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Description (optional)</label>
                    <textarea id="new-label-description-input" class="ga-form-input" style="width:100%; padding:10px 12px; min-height: 80px; resize: vertical; font-family: inherit;" placeholder="Enter description" maxlength="200" onkeyup="updateLabelDescriptionCounter()"></textarea>
                    <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px;">
                        <span id="label-description-char-count">0</span> / 200
                    </div>
                </div>
                
                <!-- Owner Dropdown -->
                <div style="margin-bottom:24px;">
                    <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">Owner</label>
                    <select id="new-label-owner-select" class="ga-form-input" style="width:100%; padding:10px 12px;" onchange="updateLabelOwnerInfo()">
                        <option value="colladome">colladome it network solutions pvt ltd</option>
                        <option value="tbs-studio">Tbs Studio</option>
                        <option value="account-1">Account 1</option>
                        <option value="account-2">Account 2</option>
                    </select>
                </div>
                
                <!-- Information Text -->
                <div style="background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px; margin-bottom: 24px;">
                    <div style="font-size: 13px; color: var(--ga-text); line-height: 1.6;">
                        Everyone with access to <span id="label-owner-name">colladome it network solutions pvt ltd</span> will be able to manage this label and apply it to accounts under <span id="label-owner-name-2">colladome it network solutions pvt ltd</span>.
                    </div>
                </div>
            </div>
            <div style="padding:16px 24px; border-top:1px solid var(--ga-border); display:flex; justify-content:flex-end; gap:12px; background: var(--ga-nav-bg);">
                <button class="ga-btn-secondary" onclick="closeNewLabelModal(event); return false;" style="color: inherit;">Cancel</button>
                <button class="ga-btn-primary" onclick="createLabel()" id="create-label-btn" disabled>Create</button>
            </div>
        </div>
    </div>
    
    <!-- Create View Modal -->
    <div id="modal-create-view" class="ga-filter-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 10051 !important; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; pointer-events: auto;">
        <div class="ga-filter-modal-content" style="width: 600px; max-width: 90%; max-height: 90vh; display: flex; flex-direction: column; background: var(--ga-surface); border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2);" onclick="event.stopPropagation();">
            <!-- Header -->
            <div style="padding: 16px 24px; border-bottom: 1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span class="material-icons" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;" onclick="closeCreateViewModal(event); return false;">arrow_back</span>
                    <div style="font-size: 20px; font-weight: 400; color: var(--ga-text);">Create view</div>
                </div>
                <button style="background: transparent; border: none; color: var(--ga-blue); font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 8px;">Feedback</button>
            </div>
            
            <!-- Body -->
            <div style="flex: 1; overflow-y: auto; padding: 16px 24px; min-height: 0;">
                <!-- Search Box -->
                <div style="margin-bottom: 16px;">
                    <div class="ga-dd-search-box" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--ga-border); border-radius: 4px; background: var(--ga-surface);">
                        <span class="material-icons" style="color:var(--ga-text-muted); font-size:20px;">search</span>
                        <input type="text" class="ga-dd-search-input" id="create-view-search" placeholder="Search 5 campaigns" style="flex: 1; border: none; outline: none; background: transparent; font-size: 13px; color: var(--ga-text);" onkeyup="filterCreateViewCampaigns(this.value)">
                    </div>
                </div>
                
                <!-- Filter Pills -->
                <div id="create-view-filters" style="margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    <div class="ga-filter-pill" style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 16px; font-size: 12px;">
                        <span style="color: var(--ga-text-muted);">Campaign status:</span>
                        <span style="color: var(--ga-text);">Enabled, Paused</span>
                        <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted); cursor: pointer;" onclick="removeCreateViewFilter('campaign-status', event)">close</span>
                    </div>
                    <div class="ga-filter-pill" style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 16px; font-size: 12px;">
                        <span style="color: var(--ga-text-muted);">Ad group status:</span>
                        <span style="color: var(--ga-text);">Enabled, Paused</span>
                        <span class="material-icons" style="font-size: 16px; color: var(--ga-text-muted); cursor: pointer;" onclick="removeCreateViewFilter('ad-group-status', event)">close</span>
                    </div>
                    <button onclick="openCreateViewFilterMenu(event); return false;" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; background: transparent; border: 1px solid var(--ga-border); border-radius: 16px; font-size: 12px; color: var(--ga-blue); cursor: pointer;">
                        <span class="material-icons" style="font-size: 16px;">add</span>
                        Add filter
                    </button>
                </div>
                
                <!-- Campaign List Header -->
                <div style="margin-bottom: 8px; font-size: 12px; color: var(--ga-text-muted);">
                    View all 5 campaigns in this view
                </div>
                
                <!-- Campaign List -->
                <div id="create-view-campaign-list" style="max-height: 400px; overflow-y: auto;">
                    <div class="ga-create-view-campaign-item" data-campaign="Campaign #1" style="display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" class="ga-checkbox" style="margin: 0;" value="Campaign #1">
                        <div class="ga-status-dot green" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></div>
                        <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px; flex-shrink: 0;">show_chart</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 13px; color: var(--ga-text); font-weight: 400;">Campaign #1</div>
                            <div style="font-size: 11px; color: var(--ga-text-muted);">Tbs Studio (884-829-8011)</div>
                        </div>
                    </div>
                    
                    <div class="ga-create-view-campaign-item" data-campaign="Performance Max-2" style="display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" class="ga-checkbox" style="margin: 0;" value="Performance Max-2">
                        <div class="ga-status-dot green" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></div>
                        <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px; flex-shrink: 0;">show_chart</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 13px; color: var(--ga-text); font-weight: 400;">Performance Max-2</div>
                            <div style="font-size: 11px; color: var(--ga-text-muted);">Tbs Studio (884-829-8011)</div>
                        </div>
                    </div>
                    
                    <div class="ga-create-view-campaign-item" data-campaign="Search campaign - Tbs Studio@3 oct" style="display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" class="ga-checkbox" style="margin: 0;" value="Search campaign - Tbs Studio@3 oct">
                        <div class="ga-status-dot grey" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></div>
                        <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px; flex-shrink: 0;">search</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 13px; color: var(--ga-text); font-weight: 400;">Search campaign - Tbs Studio@3 oct</div>
                            <div style="font-size: 11px; color: var(--ga-text-muted);">Tbs Studio (884-829-8011)</div>
                        </div>
                    </div>
                    
                    <div class="ga-create-view-campaign-item" data-campaign="Search-2" style="display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" class="ga-checkbox" style="margin: 0;" value="Search-2">
                        <div class="ga-status-dot green" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></div>
                        <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px; flex-shrink: 0;">search</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 13px; color: var(--ga-text); font-weight: 400;">Search-2</div>
                            <div style="font-size: 11px; color: var(--ga-text-muted);">Tbs Studio (884-829-8011)</div>
                        </div>
                    </div>
                    
                    <div class="ga-create-view-campaign-item" data-campaign="Video views - 2025-10-11" style="display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" class="ga-checkbox" style="margin: 0;" value="Video views - 2025-10-11">
                        <div class="ga-status-dot grey" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></div>
                        <span class="material-icons-outlined" style="color:var(--ga-text-muted); font-size:18px; flex-shrink: 0;">movie</span>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 13px; color: var(--ga-text); font-weight: 400;">Video views - 2025-10-11</div>
                            <div style="font-size: 11px; color: var(--ga-text-muted);">Tbs Studio (884-829-8011)</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div style="padding: 16px 24px; border-top: 1px solid var(--ga-border); display: flex; justify-content: flex-end; gap: 12px; flex-shrink: 0; background: var(--ga-nav-bg);">
                <button class="ga-btn-secondary" onclick="closeCreateViewModal(event); return false;" style="background: transparent; color: var(--ga-blue); border: 1px solid var(--ga-blue); padding: 8px 16px; border-radius: 4px; font-size: 13px; font-weight: 400; cursor: pointer;">Cancel</button>
                <button class="ga-btn-primary" onclick="saveCreateView(event); return false;" style="background: var(--ga-blue); color: #fff; border: none; padding: 8px 24px; border-radius: 4px; font-size: 13px; font-weight: 500; cursor: pointer;">Save</button>
            </div>
        </div>
    </div>
    
    <!-- Modal Backdrop -->
    <div id="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 10049 !important; pointer-events: auto;" onclick="closeAllModals(event)"></div>

<!-- Save Filters as New Custom View Modal -->
<div class="ga-filter-modal" id="save-filters-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 10052 !important; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; pointer-events: auto;">
    <div style=" border-radius: 8px; padding: 24px; width: 480px; max-width: 90%; box-shadow: 0 4px 16px rgba(0,0,0,0.2); pointer-events: auto;" onclick="event.stopPropagation();">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 500; color: var(--ga-text);">Save filters as new custom view</h3>
            <span class="material-icons" onclick="closeSaveFiltersModal()" style="cursor: pointer; color: var(--ga-text-muted); font-size: 24px;">close</span>
        </div>
        <div style="margin-bottom: 16px; font-size: 13px; color: var(--ga-text-muted);">
            <span id="save-filters-count">1</span> filter
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 500; color: var(--ga-text); margin-bottom: 8px;">View name</label>
            <input type="text" id="save-filters-view-name" class="ga-form-input" placeholder="Enter view name" maxlength="255" style="width: 100%;">
            <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 4px;">
                <span id="save-filters-char-count">0</span>/255
            </div>
        </div>
        <div style="margin-bottom: 24px;">
            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--ga-text); cursor: pointer;">
                <input type="checkbox" id="save-filters-default" style="cursor: pointer;">
                Make this your default view
            </label>
        </div>
        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            <button class="ga-btn-secondary" onclick="closeSaveFiltersModal()" style="color: inherit;">Cancel</button>
            <button class="ga-btn-primary" onclick="saveFiltersAsView()">Save & apply</button>
        </div>
    </div>
</div>


<script>
    function toggleDropdown(id, trigger) {
        // Close all other dropdowns
        document.querySelectorAll('.ga-dropdown-menu').forEach(el => {
            if(el.id !== id) el.classList.remove('show');
        });
        document.querySelectorAll('.ga-date-picker-menu').forEach(el => {
            if(el.id !== id) el.classList.remove('show');
        });
        document.querySelectorAll('.ga-nav-dropdown-trigger').forEach(el => {
            if(el !== trigger) el.classList.remove('active');
        });

        // Toggle current
        const menu = document.getElementById(id);
        if (!menu) {
            console.error('Dropdown not found:', id);
            return;
        }
        
        // For dropdown-view, position it using fixed positioning
        if (id === 'dropdown-view' && trigger) {
            const rect = trigger.getBoundingClientRect();
            menu.style.position = 'fixed';
            menu.style.top = (rect.bottom + 4) + 'px';
            menu.style.left = rect.left + 'px';
            menu.style.zIndex = '10053';
            menu.style.width = '320px';
        }
        
        // For dropdown-campaign, position it using fixed positioning below the trigger
        if (id === 'dropdown-campaign' && trigger) {
            const rect = trigger.getBoundingClientRect();
            const viewportHeight = window.innerHeight;
            const viewportWidth = window.innerWidth;
            const dropdownWidth = 400;
            const minSpaceFromTop = 20;
            const minSpaceFromBottom = 20;
            
            menu.style.position = 'fixed';
            menu.style.zIndex = '10053';
            menu.style.width = dropdownWidth + 'px';
            menu.style.maxHeight = (viewportHeight - minSpaceFromTop - minSpaceFromBottom) + 'px';
            
            // Always position below the trigger
            menu.style.top = (rect.bottom + 4) + 'px';
            menu.style.bottom = 'auto';
            
            // Position horizontally aligned with trigger
            let leftPosition = rect.left;
            
            // Ensure dropdown doesn't go off screen horizontally
            if (leftPosition + dropdownWidth > viewportWidth - 20) {
                leftPosition = viewportWidth - dropdownWidth - 20;
            }
            if (leftPosition < 20) {
                leftPosition = 20;
            }
            
            menu.style.left = leftPosition + 'px';
            
            // If dropdown would go below viewport, adjust max-height
            const spaceBelow = viewportHeight - rect.bottom - 4;
            if (spaceBelow < 200) {
                menu.style.maxHeight = (spaceBelow - 20) + 'px';
            }
        }
        
        // For datepicker, ensure it's positioned correctly
        if (id.includes('dropdown-datepicker') && trigger) {
            const rect = trigger.getBoundingClientRect();
            const isInBidReport = trigger.closest('#view-bid-strategy-report');
            
            // Calculate menu dimensions
            const menuWidth = 650;
            const viewportWidth = window.innerWidth;
            const padding = 20;
            
            if (isInBidReport) {
                // Position relative to trigger in bid report view
                menu.style.position = 'absolute';
                menu.style.top = (rect.bottom - rect.top + 4) + 'px';
                menu.style.zIndex = '10001';
                
                // Check if menu would overflow right side
                const triggerRight = rect.right;
                const availableSpace = viewportWidth - triggerRight - padding;
                
                if (availableSpace >= menuWidth) {
                    // Enough space on right, align to left of trigger
                    menu.style.left = '0';
                    menu.style.right = 'auto';
                } else {
                    // Not enough space on right, align to right of trigger
                    menu.style.right = '0';
                    menu.style.left = 'auto';
                }
                
                // Ensure menu doesn't go off screen
                setTimeout(() => {
                    const menuRect = menu.getBoundingClientRect();
                    if (menuRect.right > viewportWidth - padding) {
                        menu.style.right = padding + 'px';
                        menu.style.left = 'auto';
                    }
                    if (menuRect.left < padding) {
                        menu.style.left = padding + 'px';
                        menu.style.right = 'auto';
                    }
                }, 10);
                
                // Initialize calendars if not already rendered
                setTimeout(() => {
                    const grid1 = menu.querySelector('#cal-grid-1-bid-report, #cal-grid-1-bid-report-header');
                    const grid2 = menu.querySelector('#cal-grid-2-bid-report, #cal-grid-2-bid-report-header');
                    if (grid1 && grid1.children.length === 0) {
                        // Use the same calendar rendering logic
                        if (typeof renderCalendars === 'function') {
                            renderCalendars();
                        }
                    }
                }, 100);
            } else {
                // Default positioning - check for overflow
                menu.style.position = 'absolute';
                menu.style.top = '40px';
                
                // Check if menu would overflow right side
                const triggerRight = rect.right;
                const availableSpace = viewportWidth - triggerRight - padding;
                
                if (availableSpace >= menuWidth) {
                    // Enough space, align to right of trigger
                    menu.style.right = '0';
                    menu.style.left = 'auto';
                } else {
                    // Not enough space, align to left
                    menu.style.left = '0';
                    menu.style.right = 'auto';
                }
                
                // Ensure menu doesn't go off screen
                setTimeout(() => {
                    const menuRect = menu.getBoundingClientRect();
                    if (menuRect.right > viewportWidth - padding) {
                        menu.style.right = padding + 'px';
                        menu.style.left = 'auto';
                    }
                    if (menuRect.left < padding) {
                        menu.style.left = padding + 'px';
                        menu.style.right = 'auto';
                    }
                }, 10);
            }
        }
        
        menu.classList.toggle('show');
        if (trigger) {
        trigger.classList.toggle('active');
        }
    }

    // Filter Menu Click Functions
    function closeFilterMenu(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        // Close both filter menus
        const menu = document.getElementById('filter-menu');
        const bidReportMenu = document.getElementById('filter-menu-bid-report');
        if (menu) {
            menu.classList.remove('show');
            menu.style.display = 'none';
        }
        if (bidReportMenu) {
            bidReportMenu.classList.remove('show');
            bidReportMenu.style.display = 'none';
        }
        // Also remove active state from trigger
        const trigger = document.querySelector('.ga-filter-input[onclick*="toggleFilterMenuClick"]') ||
                       document.querySelector('.ga-filter-bar[onclick*="toggleFilterMenuClick"]') ||
                       document.querySelector('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]');
        if (trigger) {
            trigger.classList.remove('active');
        }
        return false;
    }
    
    function toggleFilterMenuClick(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Check if we're in bid strategy report
        const isInBidReport = event && event.target && event.target.closest('#view-bid-strategy-report');
        const menuId = isInBidReport ? 'filter-menu-bid-report' : 'filter-menu';
        const menu = document.getElementById(menuId);
        if (!menu) return;
        
        const isOpen = menu.classList.contains('show');
        
        // Close all other filter menus and modals first
        document.querySelectorAll('.ga-filter-menu').forEach(el => el.classList.remove('show'));
        document.querySelectorAll('.ga-filter-modal').forEach(el => el.classList.remove('show'));
        
        if (!isOpen) {
            // Find the trigger element (could be input, button, or filter-bar)
            // Try currentTarget first, then closest, then direct query
            let trigger = null;
            if (event) {
                if (event.currentTarget && (event.currentTarget.classList.contains('ga-filter-input') || 
                    event.currentTarget.classList.contains('ga-filter-bar') || 
                    event.currentTarget.classList.contains('ga-btn-secondary'))) {
                    trigger = event.currentTarget;
                } else if (event.target) {
                    trigger = event.target.closest('.ga-filter-input, .ga-filter-bar, .ga-btn-secondary');
                }
            }
            
            // Fallback: find the filter bar in toolbar or any filter button
            if (!trigger) {
                trigger = document.querySelector('.ga-toolbar-left .ga-filter-bar') || 
                         document.querySelector('.ga-filter-bar[onclick*="toggleFilterMenuClick"]') ||
                         document.querySelector('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]') ||
                         document.querySelector('.ga-filter-input[onclick*="toggleFilterMenuClick"]');
            }
            
            if (trigger) {
                // Position menu relative to trigger element - align to right side
            const triggerRect = trigger.getBoundingClientRect();
                
                // Use requestAnimationFrame to ensure menu is rendered before measuring
                requestAnimationFrame(() => {
                    // Temporarily show menu to measure its actual dimensions
                    menu.style.visibility = 'hidden';
                    menu.style.display = 'flex';
            menu.style.position = 'fixed';
                    menu.style.top = '0px';
                    menu.style.left = '0px';
                    menu.style.opacity = '0';
                    
                    const menuRect = menu.getBoundingClientRect();
                    const menuWidth = menuRect.width || 200;
                    const menuHeight = Math.min(menuRect.height || 400, 400); // Use actual height or max
                    
                    const viewportWidth = window.innerWidth;
                    const viewportHeight = window.innerHeight;
                    const padding = 8; // Padding from edges
                    
                    // Calculate position - align to right side of trigger
                    let left = triggerRect.right + 4; // Right edge of trigger with small gap
                    let top = triggerRect.bottom + 4; // Below trigger with small gap
                    
                    // Check if menu would overflow right edge of viewport
                    if (left + menuWidth > viewportWidth - padding) {
                        // Position to the left of trigger instead
                        left = triggerRect.left - menuWidth - 4;
                        // If still overflows, align to right edge of viewport
                        if (left < padding) {
                            left = viewportWidth - menuWidth - padding;
                        }
                    }
                    
                    // Ensure menu doesn't go off left edge (account for sidebar)
                    if (left < padding) {
                        left = padding;
                    }
                    
                    // Check if menu would overflow bottom of viewport
                    if (top + menuHeight > viewportHeight - padding) {
                        // Position above trigger instead
                        top = triggerRect.top - menuHeight - 4;
                        // If still overflows, align to top edge
                        if (top < padding) {
                            top = padding;
                        }
                    }
                    
                    // Ensure menu doesn't go below viewport
                    if (top + menuHeight > viewportHeight - padding) {
                        top = Math.max(padding, viewportHeight - menuHeight - padding);
                    }
                    
                    // Apply final position and make visible
                    menu.style.top = top + 'px';
                    menu.style.left = left + 'px';
                    menu.style.visibility = 'visible';
                    menu.style.opacity = '1';
                    menu.classList.add('show');
                });
            }
        }
    }
    
    // Legacy function for backward compatibility
    function toggleFilterMenu() {
        const menu = document.getElementById('filter-menu');
        if (menu) {
            const isOpen = menu.classList.contains('show');
            if (isOpen) {
                menu.classList.remove('show');
            } else {
                // Find trigger element
                const filterInput = document.querySelector('.ga-filter-input');
                const filterBar = document.querySelector('.ga-filter-bar');
                const filterButton = document.querySelector('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]');
                const trigger = filterInput || filterBar || filterButton;
                
                if (trigger) {
                    const triggerRect = trigger.getBoundingClientRect();
                    
                    // Temporarily show menu to measure its actual dimensions
                    menu.style.visibility = 'hidden';
                    menu.style.display = 'flex';
                    menu.style.position = 'fixed';
                    menu.style.top = '0px';
                    menu.style.left = '0px';
                    
                    const menuRect = menu.getBoundingClientRect();
                    const menuWidth = menuRect.width || 200;
                    const menuHeight = Math.min(menuRect.height || 400, 400); // Use actual height or max
                    
                    const viewportWidth = window.innerWidth;
                    const viewportHeight = window.innerHeight;
                    const padding = 8; // Padding from edges
                    
                    // Calculate position - align to right side of trigger
                    let left = triggerRect.right + 4; // Right edge of trigger with small gap
                    let top = triggerRect.bottom + 4; // Below trigger with small gap
                    
                    // Check if menu would overflow right edge of viewport
                    if (left + menuWidth > viewportWidth - padding) {
                        // Position to the left of trigger instead
                        left = triggerRect.left - menuWidth - 4;
                        // If still overflows, align to right edge of viewport
                        if (left < padding) {
                            left = viewportWidth - menuWidth - padding;
                        }
                    }
                    
                    // Ensure menu doesn't go off left edge (account for sidebar)
                    if (left < padding) {
                        left = padding;
                    }
                    
                    // Check if menu would overflow bottom of viewport
                    if (top + menuHeight > viewportHeight - padding) {
                        // Position above trigger instead
                        top = triggerRect.top - menuHeight - 4;
                        // If still overflows, align to top edge
                        if (top < padding) {
                            top = padding;
                        }
                    }
                    
                    // Ensure menu doesn't go below viewport
                    if (top + menuHeight > viewportHeight - padding) {
                        top = Math.max(padding, viewportHeight - menuHeight - padding);
                    }
                    
                    // Apply final position
                    menu.style.visibility = 'visible';
                    menu.style.top = top + 'px';
                    menu.style.left = left + 'px';
                    menu.classList.add('show');
                }
            }
        }
    }

    function showFilterModal(id, event) {
        if (event) {
            event.stopPropagation();
        }
        // Close main filter menu
        const filterMenu = document.getElementById('filter-menu');
        if (filterMenu) filterMenu.classList.remove('show');
        // Close other modals
        document.querySelectorAll('.ga-filter-modal').forEach(el => {
            el.classList.remove('show');
            el.style.display = 'none';
            el.style.opacity = '0';
            el.style.visibility = 'hidden';
        });
        // Show target modal
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('show');
            modal.style.display = 'flex';
            modal.style.opacity = '1';
            modal.style.visibility = 'visible';
            
            // Ensure modal content is visible
            const modalContent = modal.querySelector('.ga-filter-modal-content');
            if (modalContent) {
                modalContent.style.opacity = '1';
                modalContent.style.visibility = 'visible';
                modalContent.style.background = 'var(--ga-surface)';
                modalContent.style.display = 'flex';
            }
            
            // Ensure all child elements are visible
            const header = modal.querySelector('.ga-modal-header');
            const body = modal.querySelector('.ga-modal-body');
            const footer = modal.querySelector('.ga-modal-footer');
            if (header) {
                header.style.opacity = '1';
                header.style.visibility = 'visible';
                header.style.background = 'var(--ga-surface)';
            }
            if (body) {
                body.style.opacity = '1';
                body.style.visibility = 'visible';
                body.style.background = 'var(--ga-surface)';
            }
            if (footer) {
                footer.style.opacity = '1';
                footer.style.visibility = 'visible';
                footer.style.background = 'var(--ga-surface)';
            }
            
            // Position modal relative to the clicked filter item (event.target) or filter menu
            let trigger = null;
            if (event && event.target) {
                // Try to find the clicked filter item
                const clickedItem = event.target.closest('.ga-filter-item');
                if (clickedItem) {
                    trigger = clickedItem;
                } else if (filterMenu && filterMenu.classList.contains('show')) {
                    // Use filter menu position if item not found
                    trigger = filterMenu;
                }
            }
            
            // Fallback to filter input/button if no event or item found
            if (!trigger) {
            const filterInput = document.querySelector('.ga-filter-input');
                const filterButton = document.querySelector('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]');
                const filterBar = document.querySelector('.ga-filter-bar[onclick*="toggleFilterMenuClick"]');
                trigger = filterInput || filterButton || filterBar || filterMenu;
            }
            
            if (trigger) {
                const triggerRect = trigger.getBoundingClientRect();
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
                
                // Calculate position - try to position below the trigger, or adjust if near bottom of screen
                const viewportHeight = window.innerHeight;
                const modalHeight = modal.offsetHeight || 300; // Estimate if not rendered yet
                const spaceBelow = viewportHeight - triggerRect.bottom;
                
                modal.style.position = 'fixed';
                modal.style.transform = 'none';
                
                if (spaceBelow > modalHeight) {
                    // Position below trigger
                modal.style.top = (triggerRect.bottom + scrollTop + 4) + 'px';
                } else {
                    // Position above trigger if not enough space below
                    modal.style.top = (triggerRect.top + scrollTop - modalHeight - 4) + 'px';
                }
                
                // Position horizontally - align with trigger, but keep within viewport
                const viewportWidth = window.innerWidth;
                const modalWidth = modal.offsetWidth || 300;
                let leftPos = triggerRect.left + scrollLeft;
                
                // Adjust if modal would go off screen
                if (leftPos + modalWidth > viewportWidth + scrollLeft) {
                    leftPos = viewportWidth + scrollLeft - modalWidth - 16; // 16px margin
                }
                if (leftPos < scrollLeft) {
                    leftPos = scrollLeft + 16; // 16px margin
                }
                
                modal.style.left = leftPos + 'px';
            } else {
                // Fallback positioning
                modal.style.position = 'fixed';
                modal.style.top = '50%';
                modal.style.left = '50%';
                modal.style.transform = 'translate(-50%, -50%)';
            }
        }
    }

    function closeFilterModal(id, event) {
        if (event) {
            event.stopPropagation();
        }
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.style.opacity = '0';
            modal.style.visibility = 'hidden';
        }
    }
    
    // Combined Filter Modal Functions
    function showCombinedFilterModal(modalId, filterName, event) {
        if (event) {
            event.stopPropagation();
        }
        
        // Close filter menu
        const filterMenu = document.getElementById('filter-menu');
        if (filterMenu) filterMenu.classList.remove('show');
        
        // Close old modals
        document.querySelectorAll('.ga-filter-modal.show, .ga-filter-modal-wrapper.show').forEach(el => {
            el.classList.remove('show');
        });
        
        // Show combined modal
        const combinedModal = document.getElementById('combined-filter-modal');
        if (!combinedModal) return;
        
        combinedModal.classList.add('show');
        
        // Position modal
        const filterInput = document.querySelector('.ga-filter-input');
        const filterButton = document.querySelector('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]');
        const trigger = filterInput || filterButton;
        
        if (trigger) {
            const rect = trigger.getBoundingClientRect();
            const container = combinedModal.querySelector('.ga-filter-modal-container');
            if (container) {
                container.style.position = 'fixed';
                container.style.top = (rect.bottom + 8) + 'px';
                container.style.left = Math.max(16, rect.left) + 'px';
            }
        }
        
        // Switch to selected filter
        switchFilterView(modalId, filterName);
    }
    
    function switchFilterView(modalId, filterName, itemElement) {
        // Update active state in left menu
        document.querySelectorAll('.ga-filter-modal-left-item').forEach(item => {
            item.classList.remove('active');
        });
        if (itemElement) {
            itemElement.classList.add('active');
        } else {
            const leftItem = document.querySelector(`.ga-filter-modal-left-item[data-filter="${modalId}"]`);
            if (leftItem) {
                leftItem.classList.add('active');
            }
        }
        
        // Get the original modal content
        const originalModal = document.getElementById(modalId);
        if (!originalModal) return;
        
        // Clone the modal content (header, body, footer)
        const header = originalModal.querySelector('.ga-modal-header');
        const body = originalModal.querySelector('.ga-modal-body');
        const footer = originalModal.querySelector('.ga-modal-footer');
        
        const rightContent = document.getElementById('combined-filter-right-content');
        if (!rightContent) return;
        
        // Clear and populate right content
        rightContent.innerHTML = '';
        
        if (header) {
            const headerClone = header.cloneNode(true);
            // Update close button to close combined modal
            const closeBtn = headerClone.querySelector('.close-btn');
            if (closeBtn) {
                closeBtn.setAttribute('onclick', 'closeCombinedFilterModal(event)');
                closeBtn.onclick = function(e) {
                    e.stopPropagation();
                    closeCombinedFilterModal(e);
                };
            }
            rightContent.appendChild(headerClone);
        }
        
        if (body) {
            const bodyClone = body.cloneNode(true);
            rightContent.appendChild(bodyClone);
        }
        
        if (footer) {
            const footerClone = footer.cloneNode(true);
            // Update Apply button to close combined modal after applying
            const applyBtn = footerClone.querySelector('.ga-apply-btn');
            if (applyBtn) {
                const originalOnclick = applyBtn.getAttribute('onclick');
                applyBtn.setAttribute('onclick', originalOnclick + '; closeCombinedFilterModal(event);');
            }
            rightContent.appendChild(footerClone);
        }
    }
    
    function closeCombinedFilterModal(event) {
        if (event) {
            event.stopPropagation();
        }
        const combinedModal = document.getElementById('combined-filter-modal');
        if (combinedModal) {
            combinedModal.classList.remove('show');
        }
    }
    
    // Feedback Modal Functions
    let feedbackModalTimeout = null;
    
    function showFeedbackModal(event) {
        if (event) {
            event.stopPropagation();
        }
        
        // Clear any pending hide timeout
        if (feedbackModalTimeout) {
            clearTimeout(feedbackModalTimeout);
            feedbackModalTimeout = null;
        }
        
        const modal = document.getElementById('feedback-modal');
        if (!modal) return;
        
        // Show feedback modal
        modal.classList.add('show');
        
        // Position modal near the feedback button
        const feedbackBtn = event ? event.target.closest('.ga-dd-feedback') : document.querySelector('.ga-dd-feedback');
        if (feedbackBtn) {
            const rect = feedbackBtn.getBoundingClientRect();
            const popup = modal.querySelector('.ga-feedback-popup');
            if (popup) {
                // Position below the feedback button, aligned to the right
                const viewportWidth = window.innerWidth;
                const viewportHeight = window.innerHeight;
                const popupWidth = 320;
                const popupHeight = 120; // Approximate height
                
                let leftPos = rect.right - popupWidth;
                let topPos = rect.bottom + 8;
                
                // If popup would go off right edge, align to left edge of button
                if (leftPos < 16) {
                    leftPos = rect.left;
                }
                
                // If popup would go off bottom, position above button
                if (topPos + popupHeight > viewportHeight - 16) {
                    topPos = rect.top - popupHeight - 8;
                }
                
                // Ensure it doesn't go off screen
                if (leftPos < 16) leftPos = 16;
                if (leftPos + popupWidth > viewportWidth - 16) {
                    leftPos = viewportWidth - popupWidth - 16;
                }
                if (topPos < 16) topPos = 16;
                
                popup.style.position = 'fixed';
                popup.style.top = topPos + 'px';
                popup.style.left = leftPos + 'px';
            }
        }
    }
    
    function hideFeedbackModal(event) {
        if (event) {
            event.stopPropagation();
        }
        
        // Add delay to allow moving mouse to modal
        feedbackModalTimeout = setTimeout(() => {
            const modal = document.getElementById('feedback-modal');
            if (modal) {
                modal.classList.remove('show');
            }
            feedbackModalTimeout = null;
        }, 200);
    }
    
    function closeFeedbackModal(event) {
        if (event) {
            event.stopPropagation();
        }
        if (feedbackModalTimeout) {
            clearTimeout(feedbackModalTimeout);
            feedbackModalTimeout = null;
        }
        const modal = document.getElementById('feedback-modal');
        if (modal) {
            modal.classList.remove('show');
        }
    }
    
    function submitFeedback(response, event) {
        if (event) {
            event.stopPropagation();
        }
        
        console.log('Feedback submitted:', response);
        // You can add API call here to submit feedback
        
        // Close modal after short delay
        setTimeout(() => {
            closeFeedbackModal();
        }, 300);
    }
    
    // Close feedback modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('feedback-modal');
        if (modal && modal.classList.contains('show')) {
            const popup = modal.querySelector('.ga-feedback-popup');
            if (popup && !popup.contains(e.target) && !e.target.closest('.ga-dd-feedback')) {
                closeFeedbackModal();
            }
        }
    });
    
    // Apply filter from modal (wrapper for campaigns.js function)
    function applyFilterModal(modalId, filterType, event) {
        // Use the function from campaigns.js if available
        if (typeof window.applyFilterFromModal === 'function') {
            window.applyFilterFromModal(modalId, filterType, event);
        } else {
            // Fallback implementation
            if (event) {
                event.stopPropagation();
            }
            
            const modal = document.getElementById(modalId);
            if (!modal) return;
            
            // Get operator and values from modal
            const operatorSelect = modal.querySelector('.ga-select-input');
            const valueInput = modal.querySelector('.ga-text-input');
            
            let operator = 'contains';
            let values = [];
            
            if (operatorSelect) {
                operator = operatorSelect.value || 'contains';
            }
            
            if (valueInput && valueInput.value.trim()) {
                // Split by newlines and filter empty values
                values = valueInput.value.split('\n')
                    .map(v => v.trim())
                    .filter(v => v.length > 0);
            }
            
            // If no values, just close the modal
            if (values.length === 0) {
                closeFilterModal(modalId, event);
                return;
            }
            
            // Update filterState using the global function from filters.js
            if (typeof window.updateFilterState === 'function') {
                // Map operator to filters.js format
                let jsOperator = 'contains any';
                if (operator === 'contains') jsOperator = 'contains any';
                else if (operator === 'does not contain') jsOperator = 'contains none';
                else if (operator === 'contains (case sensitive)') jsOperator = 'contains any';
                else if (operator === 'does not contain (case sensitive)') jsOperator = 'contains none';
                else if (operator === 'equals (case sensitive)') jsOperator = 'contains any';
                else if (operator === 'starts with') jsOperator = 'contains any';
                
                window.updateFilterState(filterType, jsOperator, values);
            }
            
            // Close modal
            closeFilterModal(modalId, event);
        }
    }
    
    // Close filter modals when clicking outside
    document.addEventListener('click', function(event) {
        // Close filter menu if clicking outside
        if (!event.target.closest('.ga-filter-menu') && 
            !event.target.closest('.ga-filter-input') && 
            !event.target.closest('.ga-filter-bar') &&
            !event.target.closest('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]')) {
            document.querySelectorAll('.ga-filter-menu').forEach(el => el.classList.remove('show'));
        }
        
        // Close filter modals if clicking outside
        if (!event.target.closest('.ga-filter-modal') && 
            !event.target.closest('.ga-filter-item') &&
            !event.target.closest('.ga-filter-menu')) {
            // Don't close if clicking on the trigger buttons
            if (!event.target.closest('.ga-filter-input') && 
                !event.target.closest('.ga-filter-bar') &&
                !event.target.closest('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]')) {
                document.querySelectorAll('.ga-filter-modal').forEach(el => el.classList.remove('show'));
            }
        }
    });

    function toggleAllCampaigns(checkbox) {
        const campaignCheckboxes = document.querySelectorAll('#modal-campaign .campaign-checkbox');
        campaignCheckboxes.forEach(cb => {
            cb.checked = checkbox.checked;
        });
        updateCampaignFilterSelection();
    }

    function updateCampaignFilterSelection() {
        const checked = document.querySelectorAll('#modal-campaign .campaign-checkbox:checked');
        const countSpan = document.querySelector('#modal-campaign .ga-search-row span:last-child');
        if (countSpan) {
            if (checked.length === 0) {
                countSpan.textContent = 'None selected';
            } else if (checked.length === 1) {
                const label = checked[0].closest('label').querySelector('div > div').textContent.trim();
                countSpan.textContent = label;
            } else {
                countSpan.textContent = checked.length + ' selected';
            }
        }
    }

    function switchTab(tabName, tabElement, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Update tab styles
        document.querySelectorAll('.ga-tab').forEach(el => el.classList.remove('active'));
        if (tabElement) {
        tabElement.classList.add('active');
        }

        // Hide all views
        const campaignsView = document.getElementById('view-campaigns');
        const assetGroupsView = document.getElementById('view-asset-groups');
        const draftsView = document.getElementById('view-drafts');
        const settingsView = document.getElementById('view-settings');
        const statusIndicators = document.getElementById('status-indicators');
        
        if (campaignsView) campaignsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        if (draftsView) draftsView.style.display = 'none';
        if (settingsView) settingsView.style.display = 'none';
        if (statusIndicators) statusIndicators.style.display = 'none';

        if (tabName === 'drafts') {
            if (draftsView) {
                draftsView.style.display = 'block';
            }
            // Hide campaigns view when showing drafts
            if (campaignsView) campaignsView.style.display = 'none';
        } else if (tabName === 'settings') {
            if (settingsView) {
                settingsView.style.display = 'block';
            }
            // Hide campaigns view when showing settings
            if (campaignsView) campaignsView.style.display = 'none';
        } else {
            // Campaigns tab - show campaigns view if no campaign selected, otherwise show asset groups
            if (selectedCampaign && assetGroupsView) {
                assetGroupsView.style.display = 'block';
                if (statusIndicators) statusIndicators.style.display = 'flex';
            } else {
                if (campaignsView) campaignsView.style.display = 'block';
            }
        }
    }

    function showColumnsModal() {
        // Keep campaigns view visible, but hide the table wrapper
        const campaignsView = document.getElementById('view-campaigns');
        const tableWrapper = campaignsView ? campaignsView.querySelector('.ga-table-wrapper') : null;
        
        // Hide other views
        const draftsView = document.getElementById('view-drafts');
        const settingsView = document.getElementById('view-settings');
        const assetGroupsView = document.getElementById('view-asset-groups');
        const bidReportView = document.getElementById('view-bid-strategy-report');
        const changeHistoryView = document.getElementById('view-change-history');
        const insightsView = document.getElementById('view-auction-insights');
        const customColumnModal = document.getElementById('modal-custom-column');
        
        if (draftsView) draftsView.style.display = 'none';
        if (settingsView) settingsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        if (bidReportView) bidReportView.style.display = 'none';
        if (changeHistoryView) {
            changeHistoryView.style.display = 'none';
            changeHistoryView.classList.remove('show');
        }
        if (insightsView) {
            insightsView.style.display = 'none';
            insightsView.classList.remove('show');
        }
        if (customColumnModal) {
            customColumnModal.style.display = 'none';
            customColumnModal.classList.remove('show');
        }
        
        // Hide table wrapper in campaigns view
        if (tableWrapper) {
            tableWrapper.style.display = 'none';
        }
        
        // Show campaigns view if hidden
        if (campaignsView) {
            campaignsView.style.display = 'block';
        }
        
        // Show columns modal inside campaigns view
        const modal = document.getElementById('modal-modify-columns');
        if (modal && campaignsView) {
            // Move modal into campaigns view if not already there
            if (modal.parentElement !== campaignsView) {
                campaignsView.appendChild(modal);
            }
            modal.style.display = 'flex';
            modal.style.width = '100%';
            modal.classList.add('show');
        }
    }

    function closeColumnsModal() {
        const modal = document.getElementById('modal-modify-columns');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        
        // Show table wrapper in campaigns view
        const campaignsView = document.getElementById('view-campaigns');
        if (campaignsView) {
            const tableWrapper = campaignsView.querySelector('.ga-table-wrapper');
            if (tableWrapper) {
                tableWrapper.style.display = 'block';
            }
            campaignsView.style.display = 'block';
        }
    }
    
    function toggleColumnSetName(checkbox) {
        const nameInput = document.getElementById('column-set-name-input');
        if (nameInput) {
            if (checkbox.checked) {
                nameInput.style.display = 'inline-block';
                nameInput.focus();
            } else {
                nameInput.style.display = 'none';
                nameInput.value = '';
            }
        }
    }
    
    function applyColumnsModal() {
        const modal = document.getElementById('modal-modify-columns');
        if (!modal) return;
        
        // Get selected columns from "Your columns" list
        const yourColumnsList = modal.querySelector('.ga-col-your-list');
        const selectedColumns = [];
        
        if (yourColumnsList) {
            const items = yourColumnsList.querySelectorAll('.ga-col-your-item');
            items.forEach(item => {
                const clone = item.cloneNode(true);
                const dragHandle = clone.querySelector('.ga-drag-handle');
                const removeBtn = clone.querySelector('.ga-col-remove');
                if (dragHandle) dragHandle.remove();
                if (removeBtn) removeBtn.remove();
                const columnText = clone.textContent.trim();
                if (columnText) {
                    selectedColumns.push(columnText);
                }
            });
        }
        
        // Check if save column set is checked
        const saveCheckbox = document.getElementById('save-column-set-checkbox');
        const nameInput = document.getElementById('column-set-name-input');
        if (saveCheckbox && saveCheckbox.checked && nameInput) {
            const setName = nameInput.value.trim();
            if (!setName) {
                alert('Please enter a name for your column set');
                return;
            }
            console.log('Saving column set:', setName, 'with columns:', selectedColumns);
        }
        
        // Apply columns to table (mock data - update table columns based on selectedColumns)
        console.log('Applied columns:', selectedColumns);
        
        // Close modal
        closeColumnsModal();
    }

    function showMetricsModal() {
        const modal = document.getElementById('modal-modify-metrics');
        if (modal) {
            modal.classList.add('show');
            
            // Re-initialize checkbox handlers when modal opens
            setTimeout(() => {
                // Sync checkbox states with "Your columns" list
                const yourColumnsList = modal.querySelector('.ga-col-your-list');
                if (yourColumnsList) {
                    const existingItems = yourColumnsList.querySelectorAll('.ga-col-your-item');
                    const existingMetrics = [];
                    
                    existingItems.forEach(item => {
                        const clone = item.cloneNode(true);
                        const dragHandle = clone.querySelector('.ga-drag-handle');
                        const removeBtn = clone.querySelector('.ga-col-remove');
                        if (dragHandle) dragHandle.remove();
                        if (removeBtn) removeBtn.remove();
                        const metricName = clone.textContent.trim();
                        existingMetrics.push(metricName);
                    });
                    
                    // Check checkboxes that match existing metrics
                    const checkboxes = modal.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(cb => {
                        const label = cb.closest('label');
                        if (label) {
                            const labelClone = label.cloneNode(true);
                            const checkboxClone = labelClone.querySelector('input');
                            if (checkboxClone) checkboxClone.remove();
                            const labelText = labelClone.textContent.trim();
                            cb.checked = existingMetrics.includes(labelText);
                        }
                    });
                }
            }, 100);
        }
    }

    function closeMetricsModal() {
        document.getElementById('modal-modify-metrics').classList.remove('show');
    }
    
    function applyMetricsFilters() {
        // Get all selected metrics from "Your columns" list
        const yourColumnsList = document.querySelector('#modal-modify-metrics .ga-col-your-list');
        const selectedMetrics = [];
        
        if (yourColumnsList) {
            const items = yourColumnsList.querySelectorAll('.ga-col-your-item');
            items.forEach(item => {
                // Clone the item to work with
                const clone = item.cloneNode(true);
                // Remove drag handle and remove button
                const dragHandle = clone.querySelector('.ga-drag-handle');
                const removeBtn = clone.querySelector('.ga-col-remove');
                if (dragHandle) dragHandle.remove();
                if (removeBtn) removeBtn.remove();
                
                // Get the text content
                const metricText = clone.textContent.trim();
                
                if (metricText) {
                    selectedMetrics.push(metricText);
                }
            });
        }
        
        // Update metrics cards in dashboard
        const metricsContainer = document.getElementById('metrics-cards-container');
        if (metricsContainer) {
            // Clear existing cards (keep structure but update content)
            const existingCards = metricsContainer.querySelectorAll('.ga-metric-card');
            
            // Remove all cards except keep the container structure
            existingCards.forEach((card, index) => {
                if (index < selectedMetrics.length) {
                    // Update existing card
                    const title = card.querySelector('.ga-metric-title');
                    if (title) {
                        title.textContent = selectedMetrics[index];
                    }
                    // Update active state
                    if (index === 0) {
                        card.classList.add('active');
                    } else {
                        card.classList.remove('active');
                    }
                } else {
                    // Remove extra cards
                    card.remove();
                }
            });
            
            // Add new cards if we have more metrics than existing cards
            const currentCardCount = metricsContainer.querySelectorAll('.ga-metric-card').length;
            if (selectedMetrics.length > currentCardCount) {
                for (let i = currentCardCount; i < selectedMetrics.length; i++) {
                    const card = document.createElement('div');
                    card.className = 'ga-metric-card';
                    if (i === 0) {
                        card.classList.add('active');
                    }
                    card.innerHTML = `
                        <div class="ga-metric-title">${selectedMetrics[i]}</div>
                        <div class="ga-metric-value">0.00</div>
                        <div class="ga-metric-sub"><span class="material-icons ga-metric-arrow-up">arrow_upward</span> 0.00</div>
                    `;
                    metricsContainer.appendChild(card);
                }
            }
        }
        
        // Close modal
        closeMetricsModal();
        
        console.log('Metrics applied:', selectedMetrics);
    }
    
    // Custom Column Modal Functions
    let customColumnFormula = [];
    let formulaViewMode = 'visual';
    
    function openCustomColumnModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('modal-custom-column');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (!modal) {
            console.error('Custom column modal not found!');
            return;
        }
        
        // Reset form
        customColumnFormula = [];
        formulaViewMode = 'visual';
        const nameInput = document.getElementById('custom-col-name');
        const descInput = document.getElementById('custom-col-desc');
        const formatSelect = document.getElementById('custom-col-format');
        
        if (nameInput) nameInput.value = '';
        if (descInput) descInput.value = '';
        if (formatSelect) formatSelect.value = 'Number (123)';
        
        const nameCount = document.getElementById('custom-col-name-count');
        const descCount = document.getElementById('custom-col-desc-count');
        if (nameCount) nameCount.textContent = '0';
        if (descCount) descCount.textContent = '0';
        
        const errorEl = document.getElementById('formula-error');
        if (errorEl) errorEl.style.display = 'none';
        
        const saveSet = document.getElementById('save-column-set');
        if (saveSet) saveSet.checked = false;
        
        if (typeof updateFormulaDisplay === 'function') {
        updateFormulaDisplay();
        }
        if (typeof toggleFormulaView === 'function') {
        toggleFormulaView('visual');
        }
        
        // Show backdrop
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.style.zIndex = '10059';
        }
        
        // Close any other open modals first
        const columnsModal = document.getElementById('modal-modify-columns');
        if (columnsModal && columnsModal.classList.contains('show')) {
            closeColumnsModal();
        }
        
        // Show modal
        modal.classList.add('show');
        modal.style.zIndex = '10060';
        modal.style.display = 'flex';
    }
    
    function closeCustomColumnModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('modal-custom-column');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
        }
        
        // Hide backdrop if no other modals are open
        if (backdrop) {
            const otherModals = document.querySelectorAll('.ga-columns-modal.show, .ga-filter-modal.show, .ga-campaign-settings-modal.show, .ga-ad-group-modal.show, .ga-new-campaign-modal.show, .ga-custom-column-modal.show');
            if (otherModals.length === 0) {
                backdrop.style.display = 'none';
            }
        }
    }
    
    function toggleCustomColCategory(element) {
        const subList = element.nextElementSibling;
        const icon = element.querySelector('.material-icons');
        
        if (subList && subList.classList.contains('ga-custom-col-sub-list')) {
            subList.classList.toggle('show');
            element.classList.toggle('expanded');
            if (icon) {
                icon.textContent = subList.classList.contains('show') ? 'expand_less' : 'expand_more';
            }
        }
    }
    
    function addToFormula(type) {
        if (type === 'column') {
            // This will be handled by addColumnToFormula
            return;
        } else if (type === 'function') {
            // This will be handled by addFunctionToFormula
            return;
        } else {
            // Add operator
            customColumnFormula.push({ type: 'operator', value: type });
            updateFormulaDisplay();
        }
    }
    
    function addColumnToFormula(columnName) {
        customColumnFormula.push({ type: 'column', value: columnName });
        updateFormulaDisplay();
        validateFormula();
    }
    
    function addFunctionToFormula(functionName) {
        customColumnFormula.push({ type: 'function', value: functionName });
        updateFormulaDisplay();
        validateFormula();
    }
    
    function removeFromFormula(index) {
        customColumnFormula.splice(index, 1);
        updateFormulaDisplay();
        validateFormula();
    }
    
    function updateFormulaDisplay() {
        const placeholder = document.getElementById('formula-placeholder');
        const display = document.getElementById('formula-display');
        const textarea = document.getElementById('formula-textarea');
        
        if (formulaViewMode === 'visual') {
            if (customColumnFormula.length === 0) {
                placeholder.style.display = 'block';
                display.style.display = 'none';
            } else {
                placeholder.style.display = 'none';
                display.style.display = 'flex';
                display.innerHTML = '';
                
                customColumnFormula.forEach((item, index) => {
                    const chip = document.createElement('div');
                    chip.className = 'ga-custom-col-formula-chip';
                    
                    if (item.type === 'column' || item.type === 'function') {
                        chip.innerHTML = `
                            <span>${item.value}</span>
                            <span class="material-icons" onclick="removeFromFormula(${index})">close</span>
                        `;
                    } else {
                        chip.innerHTML = `<span>${item.value}</span>`;
                    }
                    
                    display.appendChild(chip);
                });
            }
            textarea.style.display = 'none';
        } else {
            placeholder.style.display = 'none';
            display.style.display = 'none';
            textarea.style.display = 'block';
            
            // Convert formula array to text
            const formulaText = customColumnFormula.map(item => item.value).join(' ');
            textarea.value = formulaText;
        }
    }
    
    function toggleFormulaView(mode) {
        formulaViewMode = mode;
        
        document.getElementById('toggle-visual').classList.toggle('active', mode === 'visual');
        document.getElementById('toggle-text').classList.toggle('active', mode === 'text');
        
        updateFormulaDisplay();
    }
    
    function insertFormulaIdea(type) {
        customColumnFormula = [];
        
        if (type === 'lost_impression') {
            customColumnFormula = [
                { type: 'function', value: 'if' },
                { type: 'operator', value: '(' },
                { type: 'function', value: 'or' },
                { type: 'operator', value: '(' },
                { type: 'column', value: 'Search Lost IS (budget)' },
                { type: 'operator', value: '>' },
                { type: 'operator', value: '0' },
                { type: 'operator', value: ',' },
                { type: 'column', value: 'Display Lost IS (budget)' },
                { type: 'operator', value: '>' },
                { type: 'operator', value: '0' },
                { type: 'operator', value: ')' },
                { type: 'operator', value: ',' },
                { type: 'operator', value: '"Impr. limited by budget"' },
                { type: 'operator', value: ',' },
                { type: 'operator', value: '"No lost impr. share due to budget"' },
                { type: 'operator', value: ')' }
            ];
        } else if (type === 'device_click') {
            customColumnFormula = [
                { type: 'function', value: 'concat' },
                { type: 'operator', value: '(' },
                { type: 'operator', value: '"Mobile: "' },
                { type: 'operator', value: ',' },
                { type: 'function', value: 'to_text' },
                { type: 'operator', value: '(' },
                { type: 'column', value: 'Clicks: Mobile phones' },
                { type: 'operator', value: ')' },
                { type: 'operator', value: ',' },
                { type: 'operator', value: '"Desktop: "' },
                { type: 'operator', value: ',' },
                { type: 'function', value: 'to_text' },
                { type: 'operator', value: '(' },
                { type: 'column', value: 'Clicks: Computers' },
                { type: 'operator', value: ')' },
                { type: 'operator', value: ')' }
            ];
        } else if (type === 'avg_daily_cost') {
            customColumnFormula = [
                { type: 'column', value: 'Cost: Last 7 days' },
                { type: 'operator', value: '/' },
                { type: 'operator', value: '7' }
            ];
        }
        
        updateFormulaDisplay();
        validateFormula();
    }
    
    function validateFormula() {
        const errorEl = document.getElementById('formula-error');
        const saveBtn = document.getElementById('save-custom-col-btn');
        
        if (customColumnFormula.length === 0) {
            errorEl.style.display = 'block';
            saveBtn.disabled = true;
            saveBtn.style.opacity = '0.5';
            saveBtn.style.cursor = 'not-allowed';
        } else {
            errorEl.style.display = 'none';
            saveBtn.disabled = false;
            saveBtn.style.opacity = '1';
            saveBtn.style.cursor = 'pointer';
        }
    }
    
    function saveCustomColumn() {
        const name = document.getElementById('custom-col-name').value.trim();
        const desc = document.getElementById('custom-col-desc').value.trim();
        const format = document.getElementById('custom-col-format').value;
        const saveSet = document.getElementById('save-column-set').checked;
        
        if (!name) {
            alert('Please enter a name for the custom column');
            return;
        }
        
        if (customColumnFormula.length === 0) {
            alert('Please enter a valid formula');
            return;
        }
        
        // Build formula string
        const formula = customColumnFormula.map(item => item.value).join(' ');
        
        console.log('Saving custom column:', {
            name,
            description: desc,
            dataFormat: format,
            formula,
            saveColumnSet: saveSet
        });
        
        // Here you would typically send this to the server
        // For now, just close the modal
        alert('Custom column saved successfully!');
        closeCustomColumnModal();
    }
    
    // Character counter handlers
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('custom-col-name');
        const descInput = document.getElementById('custom-col-desc');
        
        if (nameInput) {
            nameInput.addEventListener('input', function() {
                document.getElementById('custom-col-name-count').textContent = this.value.length;
            });
        }
        
        if (descInput) {
            descInput.addEventListener('input', function() {
                document.getElementById('custom-col-desc-count').textContent = this.value.length;
            });
        }
        
        // Handle textarea input in text mode
        const formulaTextarea = document.getElementById('formula-textarea');
        if (formulaTextarea) {
            formulaTextarea.addEventListener('input', function() {
                // Parse text back to formula array (simplified)
                const text = this.value.trim();
                if (text) {
                    // Simple parsing - split by spaces
                    const parts = text.split(/\s+/);
                    customColumnFormula = parts.map(part => {
                        // Determine type based on content
                        if (['+', '-', '*', '/', '×', '÷', '(', ')', '>', '<', '>=', '<=', '==', '!='].includes(part)) {
                            return { type: 'operator', value: part };
                        } else if (part.match(/^[0-9]+$/)) {
                            return { type: 'operator', value: part };
                        } else if (part.startsWith('"') && part.endsWith('"')) {
                            return { type: 'operator', value: part };
                        } else {
                            // Check if it's a known function
                            const functions = ['if', 'or', 'and', 'concat', 'to_text', 'to_number', 'round', 'ceiling', 'floor', 'date', 'day', 'month', 'quarter'];
                            if (functions.includes(part.toLowerCase())) {
                                return { type: 'function', value: part };
                            } else {
                                return { type: 'column', value: part };
                            }
                        }
                    });
                    validateFormula();
                } else {
                    customColumnFormula = [];
                    validateFormula();
                }
            });
        }
    });
    
    function toggleMetricsCategory(element, event) {
        if (event) {
            event.stopPropagation();
        }
        // Don't toggle if clicking on checkbox or label inside
        if (event && (event.target.type === 'checkbox' || event.target.closest('label'))) {
            return;
        }
        const subList = element.querySelector('.ga-col-sub-list');
        const icon = element.querySelector('.material-icons');
        
        if (subList) {
            const isExpanded = subList.classList.contains('show');
            if (isExpanded) {
                subList.classList.remove('show');
                element.classList.remove('expanded');
            if (icon) {
                    icon.textContent = 'expand_more';
                }
            } else {
                subList.classList.add('show');
                element.classList.add('expanded');
                if (icon) {
                    icon.textContent = 'expand_less';
                }
            }
        }
    }
    
    // Initialize metrics modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Make metrics search functional
        const metricsSearch = document.querySelector('#modal-modify-metrics .ga-col-search-bar input');
        if (metricsSearch) {
            metricsSearch.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const items = document.querySelectorAll('#modal-modify-metrics .ga-col-cat-item, #modal-modify-metrics .ga-checkbox-row');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        item.style.display = '';
                        // Show parent category if item matches
                        const category = item.closest('.ga-col-cat-item');
                        if (category && !category.classList.contains('expanded')) {
                            category.classList.add('expanded');
                            const subList = category.querySelector('.ga-col-sub-list');
                            if (subList) subList.classList.add('show');
                            const icon = category.querySelector('.material-icons');
                            if (icon) icon.textContent = 'expand_less';
                        }
                    } else {
                        // Only hide if it's a checkbox row, not category
                        if (item.classList.contains('ga-checkbox-row')) {
                            item.style.display = 'none';
                        }
                    }
                });
            });
        }
        
        // Make remove buttons functional
        document.querySelectorAll('#modal-modify-metrics .ga-col-remove').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const item = this.closest('.ga-col-your-item');
                if (item) {
                    const metricText = item.textContent.trim()
                        .replace(/drag_indicator/g, '')
                        .replace(/cancel/g, '')
                        .trim();
                    
                    // Uncheck corresponding checkbox
                    const checkboxes = document.querySelectorAll('#modal-modify-metrics input[type="checkbox"]');
                    checkboxes.forEach(cb => {
                        const label = cb.closest('label');
                        if (label && label.textContent.trim() === metricText) {
                            cb.checked = false;
                        }
                    });
                    
                    item.remove();
                }
            });
        });
        
        // Add checkbox change handlers - use event delegation for dynamically added checkboxes
        const metricsModal = document.getElementById('modal-modify-metrics');
        if (metricsModal) {
            // Use event delegation on the modal itself
            metricsModal.addEventListener('change', function(e) {
                if (e.target.type === 'checkbox' && e.target.closest('#modal-modify-metrics')) {
                    const checkbox = e.target;
                    const label = checkbox.closest('label');
                    if (label) {
                        // Get text from label excluding checkbox
                        const labelClone = label.cloneNode(true);
                        const checkboxClone = labelClone.querySelector('input');
                        if (checkboxClone) checkboxClone.remove();
                        const metricName = labelClone.textContent.trim();
                        
                        if (checkbox.checked) {
                            addMetricToYourColumns(metricName);
                        } else {
                            removeMetricFromYourColumns(metricName);
                        }
                    }
                }
            });
            
            // Also handle label clicks - but stop propagation to prevent accordion toggle
            metricsModal.addEventListener('click', function(e) {
                if (e.target.closest('.ga-checkbox-row') && !e.target.type) {
                    e.stopPropagation();
                    const label = e.target.closest('.ga-checkbox-row');
                    const checkbox = label.querySelector('input[type="checkbox"]');
                    if (checkbox) {
                        checkbox.checked = !checkbox.checked;
                        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
                // Stop propagation for checkbox clicks too
                if (e.target.type === 'checkbox') {
                    e.stopPropagation();
                }
            });
        }
        
        // Sync initial checkbox states with "Your columns" list
        const yourColumnsList = document.querySelector('#modal-modify-metrics .ga-col-your-list');
        if (yourColumnsList) {
            const existingItems = yourColumnsList.querySelectorAll('.ga-col-your-item');
            existingItems.forEach(item => {
                // Get metric name from item
                const clone = item.cloneNode(true);
                const dragHandle = clone.querySelector('.ga-drag-handle');
                const removeBtn = clone.querySelector('.ga-col-remove');
                if (dragHandle) dragHandle.remove();
                if (removeBtn) removeBtn.remove();
                const metricName = clone.textContent.trim();
                
                // Find and check corresponding checkbox
                const checkboxes = document.querySelectorAll('#modal-modify-metrics input[type="checkbox"]');
                checkboxes.forEach(cb => {
                    const label = cb.closest('label');
                    if (label) {
                        const labelClone = label.cloneNode(true);
                        const checkboxClone = labelClone.querySelector('input');
                        if (checkboxClone) checkboxClone.remove();
                        const labelText = labelClone.textContent.trim();
                        if (labelText === metricName) {
                            cb.checked = true;
                        }
                    }
                });
            });
        }
    });
    
    function handleMetricCheckbox(checkbox, metricName) {
        if (event) {
            event.stopPropagation();
        }
        if (checkbox.checked) {
            addMetricToYourColumns(metricName);
        } else {
            removeMetricFromYourColumns(metricName);
        }
    }
    
    function addMetricToYourColumns(metricName) {
        const yourColumnsList = document.querySelector('#modal-modify-metrics .ga-col-your-list');
        if (!yourColumnsList) return;
        
        // Check if already exists
        const existingItems = yourColumnsList.querySelectorAll('.ga-col-your-item');
        for (let item of existingItems) {
            // Get text content excluding icons
            const clone = item.cloneNode(true);
            const dragHandle = clone.querySelector('.ga-drag-handle');
            const removeBtn = clone.querySelector('.ga-col-remove');
            if (dragHandle) dragHandle.remove();
            if (removeBtn) removeBtn.remove();
            const text = clone.textContent.trim();
            
            if (text === metricName) {
                return; // Already exists
            }
        }
        
        // Create new item
        const newItem = document.createElement('div');
        newItem.className = 'ga-col-your-item';
        newItem.setAttribute('data-metric', metricName);
        newItem.innerHTML = `
            <span class="material-icons ga-drag-handle">drag_indicator</span>
            ${metricName}
            <span class="material-icons-outlined ga-col-remove">cancel</span>
        `;
        
        // Add remove handler
        const removeBtn = newItem.querySelector('.ga-col-remove');
        if (removeBtn) {
            removeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                // Find and uncheck the corresponding checkbox
                const checkboxes = document.querySelectorAll('#modal-modify-metrics input[type="checkbox"]');
                checkboxes.forEach(cb => {
                    const label = cb.closest('label');
                    if (label) {
                        // Get text from label excluding checkbox
                        const labelClone = label.cloneNode(true);
                        const checkboxClone = labelClone.querySelector('input');
                        if (checkboxClone) checkboxClone.remove();
                        const labelText = labelClone.textContent.trim();
                        if (labelText === metricName) {
                            cb.checked = false;
                        }
                    }
                });
                newItem.remove();
            });
        }
        
        yourColumnsList.appendChild(newItem);
    }
    
    function removeMetricFromYourColumns(metricName) {
        const yourColumnsList = document.querySelector('#modal-modify-metrics .ga-col-your-list');
        if (!yourColumnsList) return;
        
        const items = yourColumnsList.querySelectorAll('.ga-col-your-item');
        items.forEach(item => {
            // Get text content excluding icons
            const clone = item.cloneNode(true);
            const dragHandle = clone.querySelector('.ga-drag-handle');
            const removeBtn = clone.querySelector('.ga-col-remove');
            if (dragHandle) dragHandle.remove();
            if (removeBtn) removeBtn.remove();
            const text = clone.textContent.trim();
            
            if (text === metricName) {
                item.remove();
            }
        });
    }
    
    // Make functions globally accessible
    window.handleMetricCheckbox = handleMetricCheckbox;
    window.addMetricToYourColumns = addMetricToYourColumns;
    window.removeMetricFromYourColumns = removeMetricFromYourColumns;
    window.applyMetricsFilters = applyMetricsFilters;
    window.toggleMetricsCategory = toggleMetricsCategory;

    // Close when clicking outside
    document.addEventListener('click', function(event) {
        // Close dropdowns
        if (!event.target.closest('.ga-nav-dropdown-trigger') && !event.target.closest('.ga-dropdown-menu')) {
            document.querySelectorAll('.ga-dropdown-menu').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.ga-nav-dropdown-trigger').forEach(el => el.classList.remove('active'));
        }
        
        // Close filter menu if clicking outside input, button, menu, and modals
        const clickedFilterBar = event.target.closest('.ga-filter-bar');
        const clickedFilterInput = event.target.closest('.ga-filter-input');
        // Check for any button that triggers the filter menu
        const clickedFilterButton = event.target.closest('button[onclick*="toggleFilterMenuClick"]') || 
                                   event.target.closest('.ga-btn-secondary[onclick*="toggleFilterMenuClick"]');
        const clickedFilterMenu = event.target.closest('.ga-filter-menu');
        const clickedFilterModal = event.target.closest('.ga-filter-modal');
        const clickedFilterItem = event.target.closest('.ga-filter-item');
        const clickedModalBackdrop = event.target.id === 'modal-backdrop';
        // Check if clicking on close button inside filter menu
        const clickedCloseButton = event.target.closest('.ga-filter-menu-close') || 
                                   (event.target.classList.contains('material-icons') && event.target.textContent.trim() === 'close' && clickedFilterMenu);
        
        // If clicking on close button, close the menu
        if (clickedCloseButton) {
            closeFilterMenu(event);
            return; // Exit early to prevent other handlers
        }
        
        // If click is NOT on any of these elements, close the menu and modals
        // Also close if clicking on modal backdrop
        if (clickedModalBackdrop || (!clickedFilterInput && 
            !clickedFilterBar &&
            !clickedFilterButton &&
            !clickedFilterMenu && 
            !clickedFilterModal && 
            !clickedFilterItem)) {
            
            const filterMenu = document.getElementById('filter-menu');
            if (filterMenu && filterMenu.classList.contains('show')) {
                filterMenu.classList.remove('show');
            }
            
            // Also close filter modals (but only if clicking outside, not on backdrop)
            if (!clickedModalBackdrop) {
                document.querySelectorAll('.ga-filter-modal').forEach(el => {
                    // Don't close the main modals (campaign settings, ad group settings, etc)
                    // Only close the small filter modals
                    if (!el.classList.contains('ga-campaign-settings-modal') && 
                        !el.classList.contains('ga-ad-group-modal') && 
                        el.id !== 'modal-add-note' && 
                        el.id !== 'simulate-modal' &&
                        el.id !== 'save-filters-modal' && 
                        el.id !== 'new-draft-modal') {
                        el.classList.remove('show');
                    }
                });
            }
        }

        // Close nested dropdowns
        if (!event.target.closest('.ga-icon-btn') && !event.target.closest('.ga-metric-action-btn') && !event.target.closest('.ga-nested-dropdown') && !event.target.closest('.ga-reports-dropdown') && !event.target.closest('.ga-search-dropdown') && !event.target.closest('.ga-download-dropdown') && !event.target.closest('.ga-more-dropdown')) {
            document.querySelectorAll('.ga-nested-dropdown').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.ga-reports-dropdown').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.ga-search-dropdown').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.ga-download-dropdown').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.ga-more-dropdown').forEach(el => el.classList.remove('show'));
        }
        
        // Close ad group dropdowns
        if (!event.target.closest('.ga-ad-group-dropdown')) {
            document.querySelectorAll('.ga-ad-group-dropdown-menu').forEach(el => el.classList.remove('show'));
        }
        
        // Close status action dropdowns
        if (!event.target.closest('.ga-status-action-cell')) {
            document.querySelectorAll('.ga-status-action-dropdown').forEach(d => d.classList.remove('show'));
        }
        
        // Close enable dropdown
        if (!event.target.closest('#enable-status') && !event.target.closest('#enable-dropdown')) {
            document.getElementById('enable-dropdown')?.classList.remove('show');
        }
        
        // Close backdrop if clicking it directly
        if (event.target.id === 'modal-backdrop') {
            // Close filter menu when clicking on backdrop
            const filterMenu = document.getElementById('filter-menu');
            if (filterMenu && filterMenu.classList.contains('show')) {
                filterMenu.classList.remove('show');
            }
            closeAllModals(event);
        }
    });

    function toggleMetrics(btn) {
        const dashboard = document.getElementById('metrics-dashboard');
        const icon = btn.querySelector('.material-icons');
        
        if (dashboard.style.display === 'none') {
            dashboard.style.display = 'flex';
            icon.textContent = 'expand_less';
        } else {
            dashboard.style.display = 'none';
            icon.textContent = 'expand_more';
        }
    }

    function toggleDashboardExpansion(btn) {
        const dashboard = document.getElementById('metrics-dashboard');
        const icon = btn.querySelector('.material-icons-outlined');
        const text = btn.childNodes[2]; // "Expand" text node
        
        if (dashboard.style.display === 'none') {
            dashboard.style.display = 'flex';
            icon.textContent = 'close_fullscreen'; // Or similar icon for collapse
            // text.textContent = ' Collapse'; // Keeping text as Expand based on user request "on expand both need to be wokrs fine" - wait, screenshot 2 shows "Collapse"
             btn.innerHTML = '<span class="material-icons-outlined">close_fullscreen</span> Collapse';
        } else {
            dashboard.style.display = 'none';
            // icon.textContent = 'open_in_full';
            // text.textContent = ' Expand';
             btn.innerHTML = '<span class="material-icons-outlined">open_in_full</span> Expand';
        }
    }

    function showAdGroupsView() {
        document.getElementById('view-campaigns').style.display = 'none';
        document.getElementById('view-adgroups').style.display = 'block';
        // Hide metrics dashboard if open? Or keep it? Usually it stays.
    }

    function showCampaignsView() {
        document.getElementById('view-campaigns').style.display = 'block';
        document.getElementById('view-adgroups').style.display = 'none';
    }

    function sortTable(n, tableId) {
        var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
        table = document.getElementById(tableId);
        switching = true;
        // Set the sorting direction to ascending:
        dir = "asc";
        /* Make a loop that will continue until
        no switching has been done: */
        while (switching) {
            // Start by saying: no switching is done:
            switching = false;
            rows = table.rows;
            /* Loop through all table rows (except the
            first, which contains table headers): */
            // Skip header (0) and Drafts row (1) if in campaigns table
            let startRow = 1;
            if (tableId === 'campaigns-table') {
                 // Check if row 1 is drafts row
                 if (rows[1].classList.contains('ga-drafts-row')) {
                     startRow = 2;
                 }
            }
            
            for (i = startRow; i < (rows.length - 1); i++) {
                // Start by saying there should be no switching:
                shouldSwitch = false;
                /* Get the two elements you want to compare,
                one from current row and one from the next: */
                x = rows[i].getElementsByTagName("TD")[n];
                y = rows[i + 1].getElementsByTagName("TD")[n];
                
                // Skip total row if it exists at bottom
                if (rows[i+1].classList.contains('ga-total-row')) continue;

                /* Check if the two rows should switch place,
                based on the direction, asc or desc: */
                let xContent = x.textContent.trim().toLowerCase();
                let yContent = y.textContent.trim().toLowerCase();
                
                // Handle numeric sorting
                let xNum = parseFloat(xContent.replace(/[^0-9.-]+/g,""));
                let yNum = parseFloat(yContent.replace(/[^0-9.-]+/g,""));
                
                let isNumeric = !isNaN(xNum) && !isNaN(yNum) && xContent.match(/[0-9]/);

                if (dir == "asc") {
                    if (isNumeric) {
                        if (xNum > yNum) { shouldSwitch = true; break; }
                    } else {
                        if (xContent > yContent) { shouldSwitch = true; break; }
                    }
                } else {
                    if (isNumeric) {
                        if (xNum < yNum) { shouldSwitch = true; break; }
                    } else {
                        if (xContent < yContent) { shouldSwitch = true; break; }
                    }
                }
            }
            if (shouldSwitch) {
                /* If a switch has been marked, make the switch
                and mark that a switch has been done: */
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
                // Each time a switch is done, increase this count by 1:
                switchcount ++;
            } else {
                /* If no switching has been done AND the direction is "asc",
                set the direction to "desc" and run the while loop again. */
                if (switchcount == 0 && dir == "asc") {
                    dir = "desc";
                    switching = true;
                }
            }
        }
    }

    function toggleExtraMetrics() {
        const extraCard = document.getElementById('extra-metric-card');
        const cardsContainer = document.getElementById('metrics-cards-container');
        
        if (extraCard.style.display === 'none') {
            extraCard.style.display = 'block';
            // Optionally hide one of the existing cards to simulate scrolling/replacement
            // cardsContainer.children[0].style.display = 'none'; 
        } else {
            extraCard.style.display = 'none';
            // cardsContainer.children[0].style.display = 'block';
        }
    }

    function showChartTooltip() {
        document.getElementById('ga-chart-tooltip').style.display = 'block';
        document.querySelector('.ga-chart-vline').style.display = 'block';
    }

    function hideChartTooltip() {
        // Keep it open if hovering the tooltip itself? 
        // For simplicity, let's keep it open until clicked elsewhere or mouseout of area?
        // The user request implies hovering shows it.
        // Let's add a small delay or check if moving to tooltip.
    }
    
    function toggleChartExpand() {
        const chartWrapper = document.getElementById('chart-section-wrapper');
        if (!chartWrapper) {
            console.error('Chart section wrapper not found');
            return;
        }
        
        const isExpanded = chartWrapper.classList.contains('expanded');
        
        if (isExpanded) {
            // Collapse
            chartWrapper.classList.remove('expanded');
            document.body.classList.remove('chart-expanded');
        } else {
            // Expand
            chartWrapper.classList.add('expanded');
            document.body.classList.add('chart-expanded');
            
            // Calculate left position based on sidebar state
            const sidebar = document.querySelector('.side-fixed-menu');
            if (sidebar) {
                const sidebarWidth = sidebar.offsetWidth || 240;
                chartWrapper.style.left = sidebarWidth + 'px';
            } else {
                chartWrapper.style.left = '0';
            }
        }
        // For now, simple hover.
    }
    
    // Adjust Dropdown Functions
    function toggleAdjustOption(element, optionId) {
        const icon = element.querySelector('.adjust-check-icon');
        if (icon) {
            if (icon.style.display === 'none' || icon.style.opacity === '0') {
                icon.style.display = 'inline-block';
                icon.style.opacity = '1';
                icon.style.color = 'var(--ga-blue)';
            } else {
                icon.style.display = 'none';
                icon.style.opacity = '0';
            }
        }
        console.log('Adjust option toggled:', optionId);
    }
    
    function showAdjustSubmenu(element, submenuId) {
        const submenu = element.querySelector('#submenu-' + submenuId);
        if (submenu) {
            submenu.style.display = 'block';
        }
    }
    
    function hideAdjustSubmenu(element, submenuId) {
        setTimeout(() => {
            const submenu = element.querySelector('#submenu-' + submenuId);
            const parentItem = element;
            if (submenu) {
                const isHovering = parentItem.matches(':hover') || submenu.matches(':hover');
                if (!isHovering) {
                    submenu.style.display = 'none';
                }
            }
        }, 200);
    }
    
    function selectTimePeriod(period, element) {
        // Update label
        const label = document.getElementById('time-period-label');
        if (label) {
            label.textContent = period;
        }
        
        // Remove selected from all items
        const submenu = element.closest('.ga-submenu');
        if (submenu) {
            submenu.querySelectorAll('.ga-nested-item').forEach(item => {
                item.classList.remove('selected');
            });
        }
        
        // Add selected to clicked item
        element.classList.add('selected');
        
        // Hide submenu
        if (submenu) {
            submenu.style.display = 'none';
        }
        
        console.log('Time period selected:', period);
    }
    
    function selectChartType(chartType, element) {
        // Update label
        const label = document.getElementById('chart-type-label');
        if (label) {
            label.textContent = chartType;
        }
        
        // Remove selected from all items
        const submenu = element.closest('.ga-submenu');
        if (submenu) {
            submenu.querySelectorAll('.ga-nested-item').forEach(item => {
                item.classList.remove('selected');
            });
        }
        
        // Add selected to clicked item
        element.classList.add('selected');
        
        // Hide submenu
        if (submenu) {
            submenu.style.display = 'none';
        }
        
        console.log('Chart type selected:', chartType);
    }
    
    // Improved tooltip handling
    const tooltip = document.getElementById('ga-chart-tooltip');
    const chartPoint = document.querySelector('.ga-chart-point');
    
    chartPoint.addEventListener('mouseenter', () => {
        tooltip.style.display = 'block';
        document.querySelector('.ga-chart-vline').style.display = 'block';
    });
    
    // Hide when leaving chart area, but allow hovering tooltip
    // This is a bit complex for simple JS without a library. 
    // Let's just toggle on click for stability if hover is tricky? 
    // User said "on graph hower show modal".
    // Let's stick to mouseover on point.

    function openAddNoteModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Close other modals
        closeCampaignSettingsModal();
        closeAdGroupModal();
        closeSimulateModal();
        closeSaveFiltersModal();
        closeNewCampaignModal();
        
        const modal = document.getElementById('modal-add-note');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (!modal) {
            console.error('Add note modal not found!');
            return false;
        }
        
        // Move modal to body if it's not already there (to avoid parent hiding issues)
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        
        // Check and fix parent elements that might be hiding the modal
        let parent = modal.parentElement;
        let depth = 0;
        while (parent && parent !== document.body && depth < 5) {
            const parentStyle = window.getComputedStyle(parent);
            if (parentStyle.display === 'none' || parentStyle.visibility === 'hidden') {
                parent.style.setProperty('display', 'block', 'important');
                parent.style.setProperty('visibility', 'visible', 'important');
            }
            parent = parent.parentElement;
            depth++;
        }
        
        // Show backdrop
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.style.zIndex = '10049';
            backdrop.style.right = '400px'; // Adjust backdrop to not cover the modal area
        }
        
        // Show modal - force display
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.classList.add('show');
        modal.style.zIndex = '10051';
        modal.style.pointerEvents = 'auto';
        
        // Force transform to slide in
        setTimeout(() => {
            modal.style.setProperty('transform', 'translateX(0)', 'important');
            const computed = window.getComputedStyle(modal);
            console.log('Add note modal - Display:', computed.display, 'Transform:', computed.transform);
        }, 10);
        
        // Hide tooltip if it exists
        const tooltip = document.getElementById('ga-chart-tooltip');
        if (tooltip) tooltip.style.display = 'none';
        const vline = document.querySelector('.ga-chart-vline');
        if (vline) vline.style.display = 'none';
        
        console.log('Add note modal opened');
        
        return false;
    }

    function closeAddNoteModal(event) {
        // Allow closing when clicking close button or cancel button
        // Only prevent closing if clicking on backdrop (handled by closeAllModals)
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('modal-add-note');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
            modal.style.removeProperty('visibility');
            modal.style.removeProperty('opacity');
            modal.style.removeProperty('transform');
        }
        
        // Check if any other modal is open
        const backdrop = document.getElementById('modal-backdrop');
        const isSettingsOpen = document.getElementById('campaign-settings-modal')?.classList.contains('show');
        const isAdGroupOpen = document.getElementById('ad-group-modal')?.classList.contains('show');
        const isSimulateOpen = document.getElementById('simulate-modal')?.classList.contains('show');
        const isSaveFiltersOpen = document.getElementById('save-filters-modal')?.classList.contains('show');
        const isNewCampaignOpen = document.getElementById('new-campaign-modal')?.classList.contains('show');
        
        if (backdrop && !isSettingsOpen && !isAdGroupOpen && !isSimulateOpen && !isSaveFiltersOpen && !isNewCampaignOpen) {
            backdrop.style.display = 'none';
            backdrop.style.right = '0';
        }
        
        return false;
    }
    
    // Close all modals function
    function closeAllModals(event) {
        // Don't close if clicking inside any modal
        if (event && (event.target.closest('.ga-campaign-settings-modal') || 
                      event.target.closest('.ga-ad-group-modal') || 
                      event.target.closest('#modal-add-note') ||
                      event.target.closest('#new-campaign-modal') ||
                      event.target.closest('#modal-custom-column'))) {
            return;
        }
        // Only close if clicking directly on backdrop
        if (event && event.target.id === 'modal-backdrop') {
            // Close all modals
            closeCampaignSettingsModal();
            closeAdGroupModal();
            closeNewCampaignModal();
            closeCustomColumnModal();
            if (event) {
                closeAddNoteModal(event);
            } else {
                closeAddNoteModal();
            }
        }
    }
    
    // Close modals when clicking backdrop
    document.addEventListener('click', function(event) {
        const backdrop = document.getElementById('modal-backdrop');
        if (event.target === backdrop) {
            closeAllModals(event);
        }
    });
    
    function saveNote() {
        const noteText = document.querySelector('#modal-add-note textarea').value;
        if (noteText.trim()) {
            // Save note logic here
            alert('Note saved successfully!');
            closeAddNoteModal();
        } else {
            alert('Please enter a note');
        }
    }
    
    function openDatePicker() {
        // Date picker functionality can be added here
        // For now, just show an alert or use a date input
        alert('Date picker will open here');
    }

    // Expand/Collapse Table - Keep header, sidebar, footer
    function toggleTableExpand() {
        const container = document.getElementById('view-campaigns');
        const assetGroupsContainer = document.getElementById('view-asset-groups');
        const draftsContainer = document.getElementById('view-drafts');
        const settingsContainer = document.getElementById('view-settings');
        const icon = document.getElementById('expand-icon');
        const text = document.getElementById('expand-text');
        
        // Determine which container is currently visible
        let activeContainer = null;
        if (container && container.style.display !== 'none' && !container.classList.contains('hidden')) {
            activeContainer = container;
        } else if (assetGroupsContainer && assetGroupsContainer.style.display !== 'none') {
            activeContainer = assetGroupsContainer;
        } else if (draftsContainer && draftsContainer.style.display !== 'none') {
            const tableContainer = draftsContainer.querySelector('.ga-table-container');
            if (tableContainer) {
                activeContainer = tableContainer;
            } else {
                activeContainer = draftsContainer;
            }
        } else if (settingsContainer && settingsContainer.style.display !== 'none') {
            activeContainer = settingsContainer;
        }
        
        if (!activeContainer) {
            console.error('No active table container found');
            return;
        }
        
        const isExpanded = activeContainer.classList.contains('expanded');
        const expandHeader = activeContainer.querySelector('.ga-expand-header');
        
        if (isExpanded) {
            // Collapse
            activeContainer.classList.remove('expanded');
            document.body.classList.remove('table-expanded');
            if (expandHeader) expandHeader.style.display = 'none';
            if (icon) {
                icon.textContent = 'open_in_full';
                icon.className = 'material-icons-outlined';
            }
            if (text) text.textContent = 'Expand';
        } else {
            // Expand
            activeContainer.classList.add('expanded');
            document.body.classList.add('table-expanded');
            if (expandHeader) expandHeader.style.display = 'flex';
            
            // Calculate left position based on sidebar state
            const mainContentWrapper = document.querySelector('.main-content-wrapper');
            if (mainContentWrapper && mainContentWrapper.classList.contains('has-slide-menu')) {
                const sidebarWidth = window.innerWidth <= 1200 ? 340 : 360;
                activeContainer.style.left = sidebarWidth + 'px';
            } else {
                const sidebarWidth = 100;
                activeContainer.style.left = sidebarWidth + 'px';
            }
            
            if (icon) {
                icon.textContent = 'close_fullscreen';
                icon.className = 'material-icons-outlined';
            }
            if (text) text.textContent = 'Collapse';
        }
    }

    // Campaign Data
    const campaignData = {
        'Search campaign - Tbs Studio@3 oct': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Search',
            budget: '₹100.00/day',
            optScore: '-',
            bidding: 'Maximize clicks',
            location: '20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi',
            language: 'English',
            startDate: 'October 4, 2025',
            endDate: 'Not set'
        },
        'Search-2': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Search',
            budget: '₹800.00/day',
            optScore: '-',
            bidding: 'Maximize clicks',
            location: 'New Delhi',
            language: 'English',
            startDate: 'October 31, 2025',
            endDate: 'Not set'
        },
        'Video views - 2025-10-11': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Video',
            budget: '₹800.00 (total)',
            optScore: '-',
            bidding: 'Target CPV',
            location: '20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi',
            language: 'All languages',
            startDate: 'October 11, 2025',
            endDate: 'October 25, 2025'
        },
        'Performance Max-2': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Performance Max',
            budget: '₹150.00/day',
            optScore: '-',
            bidding: 'Maximize conversions (Target CPA - ₹4.00)',
            location: '20.0 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi',
            language: 'English',
            startDate: 'October 7, 2025',
            endDate: 'Not set'
        },
        'Campaign #1': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Performance Max',
            budget: '₹1,100.00/day',
            optScore: '-',
            bidding: 'Maximize conversions (Target CPA - ₹5.00)',
            location: 'New Delhi, Delhi, India (city)',
            language: 'All languages',
            startDate: 'October 25, 2025',
            endDate: 'Not set'
        },
        'Summer Sale 2025': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Search',
            budget: '₹2,500.00/day',
            optScore: '85',
            bidding: 'Maximize conversions (Target CPA - ₹3.50)',
            location: 'India',
            language: 'English, Hindi',
            startDate: 'June 1, 2025',
            endDate: 'August 31, 2025'
        },
        'Brand Awareness Campaign': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Display',
            budget: '₹1,800.00/day',
            optScore: '92',
            bidding: 'Target CPA',
            location: 'Mumbai, Delhi, Bangalore',
            language: 'English',
            startDate: 'January 15, 2025',
            endDate: 'Not set'
        },
        'Holiday Shopping 2025': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Performance Max',
            budget: '₹3,200.00/day',
            optScore: '78',
            bidding: 'Maximize conversions',
            location: 'All India',
            language: 'All languages',
            startDate: 'November 1, 2025',
            endDate: 'December 31, 2025'
        },
        'Product Launch Video': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Video',
            budget: '₹950.00/day',
            optScore: '88',
            bidding: 'Target CPV',
            location: 'India',
            language: 'English',
            startDate: 'March 10, 2025',
            endDate: 'Not set'
        },
        'Remarketing - Cart Abandoners': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Display',
            budget: '₹1,450.00/day',
            optScore: '95',
            bidding: 'Target CPA',
            location: 'India',
            language: 'English, Hindi',
            startDate: 'February 1, 2025',
            endDate: 'Not set'
        },
        'Black Friday Sale': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Search',
            budget: '₹4,500.00/day',
            optScore: '82',
            bidding: 'Maximize conversions',
            location: 'All India',
            language: 'All languages',
            startDate: 'November 25, 2025',
            endDate: 'November 30, 2025'
        },
        'Mobile App Install': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Performance Max',
            budget: '₹650.00/day',
            optScore: '90',
            bidding: 'Maximize conversions',
            location: 'India',
            language: 'English, Hindi',
            startDate: 'April 1, 2025',
            endDate: 'Not set'
        },
        'Spring Collection 2025': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Display',
            budget: '₹1,200.00/day',
            optScore: '87',
            bidding: 'Target CPA',
            location: 'Delhi, Mumbai, Bangalore',
            language: 'English',
            startDate: 'March 1, 2025',
            endDate: 'May 31, 2025'
        },
        'YouTube Brand Story': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Video',
            budget: '₹2,100.00/day',
            optScore: '91',
            bidding: 'Target CPV',
            location: 'India',
            language: 'English, Hindi',
            startDate: 'January 1, 2025',
            endDate: 'Not set'
        },
        'Retargeting - Website Visitors': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Display',
            budget: '₹850.00/day',
            optScore: '76',
            bidding: 'Target CPA',
            location: 'India',
            language: 'English',
            startDate: 'May 1, 2025',
            endDate: 'Not set'
        },
        'New Year Promotion': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Search',
            budget: '₹1,750.00/day',
            optScore: '89',
            bidding: 'Maximize conversions',
            location: 'All India',
            language: 'All languages',
            startDate: 'December 20, 2025',
            endDate: 'January 10, 2026'
        },
        'Desktop Only Campaign': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Performance Max',
            budget: '₹550.00/day',
            optScore: '84',
            bidding: 'Maximize conversions',
            location: 'India',
            language: 'English',
            startDate: 'June 1, 2025',
            endDate: 'Not set'
        },
        'End of Season Clearance': {
            status: 'Paused',
            statusColor: 'red',
            type: 'Search',
            budget: '₹980.00/day',
            optScore: '73',
            bidding: 'Maximize clicks',
            location: 'India',
            language: 'English, Hindi',
            startDate: 'September 1, 2025',
            endDate: 'September 30, 2025'
        },
        'Tablet Optimized Display': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Display',
            budget: '₹420.00/day',
            optScore: '86',
            bidding: 'Target CPA',
            location: 'Delhi, Mumbai',
            language: 'English',
            startDate: 'July 1, 2025',
            endDate: 'Not set'
        },
        'Multi-Device Video Campaign': {
            status: 'Eligible',
            statusColor: 'green',
            type: 'Video',
            budget: '₹1,350.00/day',
            optScore: '93',
            bidding: 'Target CPV',
            location: 'All India',
            language: 'All languages',
            startDate: 'August 1, 2025',
            endDate: 'Not set'
        }
    };

    // Campaign Selection
    let selectedCampaign = null;
    function selectCampaign(campaignName, row) {
        if (!campaignName) {
            console.error('Campaign name is required');
            return;
        }
        
        selectedCampaign = campaignName;
        const data = campaignData[campaignName] || campaignData['Campaign #1'];
        
        console.log('Selecting campaign:', campaignName, data);
        
        // Update campaign dropdown
        const campaignDropdown = document.querySelector('#dropdown-campaign .ga-nav-value');
        if (campaignDropdown) {
            campaignDropdown.innerHTML = campaignName + ' <span class="material-icons" style="font-size:16px; margin-left:auto;">arrow_drop_down</span>';
        }
        
        // Show status indicators
        const statusIndicators = document.getElementById('status-indicators');
        const backLink = document.getElementById('back-to-all-campaigns');
        if (statusIndicators) {
            statusIndicators.style.display = 'flex';
            if (backLink) backLink.style.display = 'inline-flex';
            
            // Update status indicator values
            const statusValue = document.getElementById('campaign-status-value');
            const typeValue = document.getElementById('campaign-type-value');
            const budgetValue = document.getElementById('campaign-budget-value');
            const optScore = document.getElementById('campaign-opt-score');
            
            if (statusValue) {
                statusValue.textContent = data.status;
                statusValue.className = 'ga-status-indicator-value ' + data.statusColor;
            }
            if (typeValue) typeValue.textContent = data.type;
            if (budgetValue) budgetValue.textContent = data.budget;
            if (optScore) optScore.textContent = data.optScore;
        }
        
        // Show asset groups view instead of campaigns table
        const campaignsView = document.getElementById('view-campaigns');
        const assetGroupsView = document.getElementById('view-asset-groups');
        if (campaignsView) campaignsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'block';
        
        // Filter table to show only selected campaign (for when we go back)
        const rows = document.querySelectorAll('#campaigns-table tbody tr');
        rows.forEach(r => {
            if (r.classList.contains('ga-drafts-row') || r.classList.contains('ga-total-row')) {
                return; // Keep drafts and total rows
            }
            const campaign = r.getAttribute('data-campaign');
            if (campaign === campaignName) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
        
        // Highlight selected row
        document.querySelectorAll('#campaigns-table tbody tr').forEach(r => {
            r.classList.remove('row-selected');
        });
        if (row) {
            row.classList.add('row-selected');
            // Scroll to row if needed
            row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        // Close any open dropdowns
        document.querySelectorAll('.ga-dropdown-menu').forEach(el => el.classList.remove('show'));
    }

    function showAllCampaigns(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        selectedCampaign = null;
        const statusIndicators = document.getElementById('status-indicators');
        const backLink = document.getElementById('back-to-all-campaigns');
        if (statusIndicators) statusIndicators.style.display = 'none';
        if (backLink) backLink.style.display = 'none';
        
        // Reset campaign dropdown
        const campaignDropdown = document.querySelector('#dropdown-campaign .ga-nav-value');
        if (campaignDropdown) {
            campaignDropdown.innerHTML = 'Select a campaign <span class="material-icons" style="font-size:16px; margin-left:auto;">arrow_drop_down</span>';
        }
        
        // Show campaigns view, hide asset groups view
        const campaignsView = document.getElementById('view-campaigns');
        const assetGroupsView = document.getElementById('view-asset-groups');
        if (campaignsView) {
            campaignsView.style.display = 'block';
            campaignsView.classList.remove('hidden');
        }
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        
        // Show all campaigns
        const rows = document.querySelectorAll('#campaigns-table tbody tr');
        rows.forEach(r => {
            r.style.display = '';
            r.classList.remove('row-selected');
        });
        
        // Make sure we're on the campaigns tab
        const campaignsTab = document.querySelector('.ga-tab[onclick*="campaigns"]');
        if (campaignsTab) {
            switchTab('campaigns', campaignsTab, null);
        }
        
        return false;
    }

    function switchAssetGroupTab(tabName, tabElement) {
        // Remove active class from all tabs
        document.querySelectorAll('#view-asset-groups .ga-tab').forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tabElement.classList.add('active');
        
        // Show/hide views
        const summaryView = document.getElementById('asset-groups-summary');
        const tableView = document.getElementById('asset-groups-table-view');
        
        if (tabName === 'summary') {
            if (summaryView) summaryView.style.display = 'block';
            if (tableView) tableView.style.display = 'none';
        } else {
            if (summaryView) summaryView.style.display = 'none';
            if (tableView) tableView.style.display = 'block';
        }
    }

    // Enable Dropdown
    let enableDropdownTimeout;
    function showEnableDropdown(event) {
        clearTimeout(enableDropdownTimeout);
        const dropdown = document.getElementById('enable-dropdown');
        const trigger = document.getElementById('enable-status');
        if (dropdown && trigger) {
            dropdown.classList.add('show');
            // Position relative to the trigger element
            const triggerRect = trigger.getBoundingClientRect();
            const dropdownRect = dropdown.getBoundingClientRect();
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
            
            dropdown.style.position = 'fixed';
            dropdown.style.left = triggerRect.left + scrollLeft + 'px';
            dropdown.style.top = (triggerRect.bottom + scrollTop + 4) + 'px';
            dropdown.style.right = 'auto';
        }
    }
    function hideEnableDropdown() {
        enableDropdownTimeout = setTimeout(() => {
            const dropdown = document.getElementById('enable-dropdown');
            if (dropdown) dropdown.classList.remove('show');
        }, 200);
    }
    function setStatus(status) {
        const statusEl = document.getElementById('enable-status');
        if (status === 'enabled') {
            statusEl.textContent = 'Enabled';
            statusEl.className = 'ga-status-indicator-value green';
        } else if (status === 'paused') {
            statusEl.textContent = 'Paused';
            statusEl.className = 'ga-status-indicator-value';
        }
        hideEnableDropdown();
    }

    // Status Action Dropdown
    function showStatusDropdownOnHover(cell) {
        const dropdown = cell.querySelector('.ga-status-action-dropdown');
        if (dropdown) {
            // Close all other dropdowns and filter menus
            document.querySelectorAll('.ga-status-action-dropdown').forEach(d => {
                if (d !== dropdown) d.classList.remove('show');
            });
            document.querySelectorAll('.ga-filter-menu').forEach(m => m.classList.remove('show'));
            
            // Calculate position relative to viewport
            const cellRect = cell.getBoundingClientRect();
            dropdown.style.position = 'fixed';
            dropdown.style.top = (cellRect.bottom + 4) + 'px';
            dropdown.style.left = (cellRect.left + (cellRect.width / 2)) + 'px';
            dropdown.style.transform = 'translateX(-50%)';
            dropdown.style.zIndex = '10000';
            
            dropdown.classList.add('show');
        }
    }
    
    function hideStatusDropdownOnHover(cell) {
        // Small delay to allow moving to dropdown
        setTimeout(() => {
            const dropdown = cell.querySelector('.ga-status-action-dropdown');
            if (dropdown) {
                // Check if mouse is still over cell or dropdown
                const isHovering = cell.matches(':hover') || dropdown.matches(':hover');
                if (!isHovering) {
                    dropdown.classList.remove('show');
                }
            }
        }, 150);
    }
    
    function showStatusActionDropdown(event, icon) {
        event.stopPropagation();
        // Close all other dropdowns
        document.querySelectorAll('.ga-status-action-dropdown').forEach(d => d.classList.remove('show'));
        
        const dropdown = icon.nextElementSibling;
        if (dropdown) {
            dropdown.classList.add('show');
            // Position dropdown
            const rect = icon.getBoundingClientRect();
            dropdown.style.left = rect.left + 'px';
            dropdown.style.top = (rect.bottom + 4) + 'px';
        }
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.ga-status-action-cell')) {
            document.querySelectorAll('.ga-status-action-dropdown').forEach(d => d.classList.remove('show'));
        }
        if (!event.target.closest('#enable-status') && !event.target.closest('#enable-dropdown')) {
            document.getElementById('enable-dropdown')?.classList.remove('show');
        }
    });

    function setRowStatus(status, item) {
        const row = item.closest('tr');
        const statusIcon = row.querySelector('.status-icon');
        const dropdown = item.closest('.ga-status-action-dropdown');
        
        if (status === 'enabled') {
            statusIcon.textContent = 'check_circle';
            statusIcon.className = 'material-icons status-icon status-enabled';
        } else if (status === 'paused') {
            statusIcon.textContent = 'pause_circle';
            statusIcon.className = 'material-icons status-icon status-paused';
        } else if (status === 'remove') {
            row.style.display = 'none';
        }
        
        if (dropdown) dropdown.classList.remove('show');
    }

    // Campaign Settings Modal
    function showCampaignSettingsModal(campaignName) {
        // Close edit modals if open
        const editNameModal = document.getElementById('modal-edit-campaign-name');
        const editBudgetModal = document.getElementById('modal-edit-campaign-budget');
        if (editNameModal && (editNameModal.style.display === 'flex' || editNameModal.classList.contains('show'))) {
            editNameModal.style.display = 'none';
            editNameModal.classList.remove('show');
        }
        if (editBudgetModal && (editBudgetModal.style.display === 'flex' || editBudgetModal.classList.contains('show'))) {
            editBudgetModal.style.display = 'none';
            editBudgetModal.classList.remove('show');
        }
        
        // Close other modals
        const adGroupModal = document.getElementById('ad-group-modal');
        if (adGroupModal) {
            adGroupModal.classList.remove('show');
            adGroupModal.style.removeProperty('display');
        }
        
        const simulateModal = document.getElementById('simulate-modal');
        if (simulateModal) {
            simulateModal.classList.remove('show');
            simulateModal.style.removeProperty('display');
        }
        
        const newCampaignModal = document.getElementById('new-campaign-modal');
        if (newCampaignModal) {
            newCampaignModal.classList.remove('show');
            newCampaignModal.style.removeProperty('display');
        }

        closeSaveFiltersModal();
        
        // Update campaign data if provided
        if (campaignName) {
            const nameEl = document.getElementById('settings-campaign-name');
            if (nameEl) {
                const textNode = nameEl.querySelector('span:not(.material-icons)');
                if (textNode) {
                    textNode.textContent = campaignName;
                } else {
                    nameEl.innerHTML = campaignName + '<span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>';
                }
            }
        }
        
        if (!selectedCampaign) {
            selectedCampaign = 'Campaign #1'; // Default
        }
        const data = campaignData[selectedCampaign] || campaignData['Campaign #1'];
        
        // Update modal with campaign data
        const nameEl = document.getElementById('settings-campaign-name');
        const statusEl = document.getElementById('settings-status');
        const typeEl = document.getElementById('settings-type');
        const optScoreEl = document.getElementById('settings-opt-score');
        const budgetEl = document.getElementById('settings-budget');
        const biddingEl = document.getElementById('settings-bidding');
        const locationEl = document.getElementById('settings-location');
        const languageEl = document.getElementById('settings-language');
        const datesEl = document.getElementById('settings-dates');
        
        if (nameEl) nameEl.textContent = selectedCampaign;
        if (statusEl) statusEl.textContent = 'Status: ' + data.status;
        if (typeEl) typeEl.textContent = 'Type: ' + data.type;
        if (optScoreEl) optScoreEl.textContent = 'Optimization score: ' + data.optScore;
        if (budgetEl) budgetEl.textContent = data.budget;
        if (biddingEl) biddingEl.textContent = data.bidding;
        if (locationEl) locationEl.textContent = data.location;
        if (languageEl) languageEl.textContent = data.language;
        if (datesEl) datesEl.innerHTML = 'Start date: ' + data.startDate + '<br>End date: ' + data.endDate;
        
        // Open campaign settings modal
        const modal = document.getElementById('campaign-settings-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.style.zIndex = '10049';
            backdrop.style.right = '600px'; // Leave space for modal on right
        }
        
        if (modal) {
            modal.style.removeProperty('display'); // Remove inline display to let CSS class take over
            modal.classList.add('show');
            modal.style.zIndex = '10051';
            modal.style.pointerEvents = 'auto';
            
            // Ensure all interactive elements are clickable
            const modalHeader = modal.querySelector('.ga-campaign-settings-header');
            const modalBody = modal.querySelector('.ga-campaign-settings-body');
            const closeBtn = modal.querySelector('.ga-ad-group-modal-close');
            
            if (modalHeader) {
                modalHeader.style.pointerEvents = 'auto';
                modalHeader.style.zIndex = '10003';
            }
            if (modalBody) {
                modalBody.style.pointerEvents = 'auto';
                modalBody.style.zIndex = '10002';
            }
            if (closeBtn) {
                closeBtn.style.pointerEvents = 'auto';
                closeBtn.style.zIndex = '10004';
                closeBtn.style.cursor = 'pointer';
            }
        }
    }
    function closeCampaignSettingsModal() {
        const modal = document.getElementById('campaign-settings-modal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
        }
        
        // Only hide backdrop if no other modals are open
        const adGroupModal = document.getElementById('ad-group-modal');
        const simulateModal = document.getElementById('simulate-modal');
        const saveFiltersModal = document.getElementById('save-filters-modal');
        const newCampaignModal = document.getElementById('new-campaign-modal');
        
        const isAdGroupOpen = adGroupModal && adGroupModal.classList.contains('show');
        const isSimulateOpen = simulateModal && simulateModal.classList.contains('show');
        const isSaveFiltersOpen = saveFiltersModal && saveFiltersModal.classList.contains('show');
        const isNewCampaignOpen = newCampaignModal && newCampaignModal.classList.contains('show');
        
        if (!isAdGroupOpen && !isSimulateOpen && !isSaveFiltersOpen && !isNewCampaignOpen) {
            const backdrop = document.getElementById('modal-backdrop');
            if (backdrop) {
                backdrop.style.display = 'none';
                backdrop.style.right = '0'; // Reset right position
            }
        }
    }

    // Simulate Modal
    function showSimulateModal() {
        // Close other modals
        closeCampaignSettingsModal();
        closeAdGroupModal();
        closeSaveFiltersModal();

        const modal = document.getElementById('simulate-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.removeProperty('display');
            modal.classList.add('show');
        }
        
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.style.right = '0'; // Full width for simulate modal
        }
    }
    
    function closeSimulateModal() {
        const modal = document.getElementById('simulate-modal');
        const backdrop = document.getElementById('modal-backdrop');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
        }
        
        // Check if any other modal is open
        const isAdGroupOpen = document.getElementById('ad-group-modal')?.classList.contains('show');
        const isSettingsOpen = document.getElementById('campaign-settings-modal')?.classList.contains('show');
        const isNoteOpen = document.getElementById('modal-add-note')?.classList.contains('show');
        const isSaveFiltersOpen = document.getElementById('save-filters-modal')?.classList.contains('show');
        
        if (backdrop && !isAdGroupOpen && !isSettingsOpen && !isNoteOpen && !isSaveFiltersOpen) {
            backdrop.style.display = 'none';
        }
    }
    
    function toggleSettingsSection(element) {
        if (event) event.stopPropagation();
        const section = element.closest('.ga-settings-section');
        if (!section) return;
        
        // Toggle current section
        section.classList.toggle('collapsed');
    }
    
    function openSettingsDropdown(rowElement, settingType) {
        const event = window.event || arguments[0];
        if (event) event.stopPropagation();
        
        // Make function globally available
        window.openSettingsDropdown = openSettingsDropdown;
        
        // Close any other open dropdowns
        const existingDropdowns = document.querySelectorAll('.ga-settings-dropdown-menu');
        existingDropdowns.forEach(dd => dd.remove());
        
        const row = rowElement;
        const rect = row.getBoundingClientRect();
        const modal = document.getElementById('campaign-settings-modal');
        const modalRect = modal ? modal.getBoundingClientRect() : null;
        
        // Create dropdown menu
        const dropdown = document.createElement('div');
        dropdown.className = 'ga-settings-dropdown-menu';
        dropdown.style.cssText = `
            position: absolute;
            top: ${rect.bottom - (modalRect ? modalRect.top : 0) + 4}px;
            right: ${modalRect ? modalRect.right - rect.right : 16}px;
            background: var(--ga-surface);
            border: 1px solid var(--ga-border);
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            padding: 4px 0;
            min-width: 300px;
            max-width: 400px;
            z-index: 10056;
            max-height: 400px;
            overflow-y: auto;
        `;
        
        // Add content based on setting type
        let content = '';
        switch(settingType) {
            case 'campaign-name':
                content = `
                    <div style="padding: 8px 16px; font-size: 13px; color: var(--ga-text-muted);">Campaign name</div>
                    <div style="padding: 8px 16px;">
                        <input type="text" class="ga-form-input" value="Campaign #1" style="width: 100%; padding: 8px 12px;">
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('campaign-name', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'campaign-status':
                content = `
                    <div style="padding: 8px 16px;">
                        <input type="text" class="ga-form-input" placeholder="Filter status..." style="width: 100%; padding: 8px 12px; margin-bottom: 8px;" onkeyup="filterStatusOptions(this.value, 'status-list')">
                    </div>
                    <div id="status-list" style="max-height: 300px; overflow-y: auto;">
                        <div class="ga-dd-item" onclick="selectSettingsValue(this, 'campaign-status', 'Enabled')">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-green);">play_circle</span>
                            <span>Enabled</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectSettingsValue(this, 'campaign-status', 'Paused')">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">pause_circle</span>
                            <span>Paused</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectSettingsValue(this, 'campaign-status', 'Eligible')">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-green);">check_circle</span>
                            <span>Eligible</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectSettingsValue(this, 'campaign-status', 'Not eligible')">
                            <span class="material-icons" style="font-size: 18px; color: #d93025;">cancel</span>
                            <span>Not eligible</span>
                        </div>
                        <div class="ga-dd-item remove" onclick="selectSettingsValue(this, 'campaign-status', 'Removed')">
                            <span class="material-icons" style="font-size: 18px; color: #d93025;">close</span>
                            <span>Removed</span>
                        </div>
                    </div>
                `;
                break;
            case 'budget':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 8px;">Set your average daily budget for this campaign</div>
                        <input type="text" id="settings-budget-input" class="ga-form-input" value="₹1,100.00/day" style="width: 100%; padding: 8px 12px;">
                        <div style="background: var(--ga-focus); border: 1px solid var(--ga-border); border-radius: 8px; padding: 12px; margin-top: 12px; font-size: 13px; color: var(--ga-text); line-height: 1.6;">
                            For the month, you won't pay more than your daily budget times the average number of days in a month. Some days you might spend less than your daily budget, and on others you might spend up to twice as much.
                            <a href="#" style="color: var(--ga-blue); text-decoration: none;">Learn more about average daily budget</a>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('budget', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'conversion-goals':
                content = `
                    <div style="padding: 8px 16px; font-size: 13px; color: var(--ga-text-muted);">Conversion goals are used for reporting</div>
                    <div style="padding: 8px 16px;">
                        <input type="text" class="ga-form-input" placeholder="Search conversion goals..." style="width: 100%; padding: 8px 12px; margin-bottom: 8px;" onkeyup="filterConversionGoals(this.value)">
                    </div>
                    <div id="conversion-goals-list" style="max-height: 250px; overflow-y: auto; padding: 0 8px;">
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Account-default')">
                            <span>Account-default</span>
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-green); margin-left: auto;">check</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Purchases')">
                            <span>Purchases</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Add to cart')">
                            <span>Add to cart</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Begin checkout')">
                            <span>Begin checkout</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Page views')">
                            <span>Page views</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Sign-ups')">
                            <span>Sign-ups</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Downloads')">
                            <span>Downloads</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'Phone calls')">
                            <span>Phone calls</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectConversionGoal(this, 'App installs')">
                            <span>App installs</span>
                        </div>
                    </div>
                    <div style="padding: 8px 16px; font-size: 12px; color: var(--ga-text-muted);">
                        You can manage your account-default conversion goals from the Conversions Summary. <a href="#" style="color: var(--ga-blue);">Learn more about account-default conversion goals</a>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('conversion-goals', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'bidding':
                content = `
                    <div style="padding: 8px 16px;">
                        <input type="text" class="ga-form-input" placeholder="Search bidding strategy..." style="width: 100%; padding: 8px 12px; margin-bottom: 8px;" onkeyup="filterBiddingOptions(this.value)">
                    </div>
                    <div id="bidding-list" style="max-height: 250px; overflow-y: auto; padding: 0 8px;">
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Maximize clicks')">
                            <span>Maximize clicks</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Recommended for traffic</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Maximize conversions')">
                            <span>Maximize conversions</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Recommended for conversions</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Maximize conversion value')">
                            <span>Maximize conversion value</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Recommended for revenue</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Target CPA')">
                            <span>Target CPA</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Set target cost per action</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Target ROAS')">
                            <span>Target ROAS</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Set target return on ad spend</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Target impression share')">
                            <span>Target impression share</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Control ad visibility</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Manual CPC')">
                            <span>Manual CPC</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Set bids manually</span>
                        </div>
                        <div class="ga-dd-item" onclick="selectBiddingStrategy(this, 'Enhanced CPC')">
                            <span>Enhanced CPC</span>
                            <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Automatically adjust manual bids</span>
                        </div>
                    </div>
                    <div style="padding: 8px 16px; margin-top: 12px;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                            <input type="checkbox" class="ga-checkbox" id="max-cpc-checkbox">
                            <span>Set a maximum cost per click bid limit</span>
                        </label>
                        <div style="margin-top: 8px; display: none;" id="max-cpc-input-container">
                            <input type="text" class="ga-form-input" placeholder="Maximum CPC bid limit (e.g., ₹50.00)" style="width: 100%; padding: 8px 12px;">
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('bidding', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'customer-acquisition':
                content = `
                    <div style="padding: 8px 16px; font-size: 13px; color: var(--ga-text-muted); margin-bottom: 8px;">Choose how to bid for new vs existing customers</div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-acquisition', 'Bid equally for new and existing customers')">
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-green); margin-right: 8px;">check</span>
                        <span>Bid equally for new and existing customers</span>
                    </div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-acquisition', 'Adjust your bidding to help acquire new customers')">
                        <span>Adjust your bidding to help acquire new customers</span>
                        <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Increase bids for new customers</span>
                    </div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-acquisition', 'Focus on existing customers')">
                        <span>Focus on existing customers</span>
                        <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Decrease bids for new customers</span>
                    </div>
                `;
                break;
            case 'customer-retention':
                content = `
                    <div style="padding: 8px 16px; font-size: 13px; color: var(--ga-text-muted); margin-bottom: 8px;">Choose how to bid for lapsed customers</div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-retention', 'Do not adjust bidding to re-engage lapsed customers')">
                        <span class="material-icons" style="font-size: 18px; color: var(--ga-green); margin-right: 8px;">check</span>
                        <span>Do not adjust bidding to re-engage lapsed customers</span>
                    </div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-retention', 'Adjust bidding to re-engage lapsed customers')">
                        <span>Adjust bidding to re-engage lapsed customers</span>
                        <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Increase bids for lapsed customers</span>
                    </div>
                    <div class="ga-dd-item" onclick="selectSettingsValue(this, 'customer-retention', 'Focus on active customers only')">
                        <span>Focus on active customers only</span>
                        <span style="font-size: 12px; color: var(--ga-text-muted); margin-left: auto;">Decrease bids for lapsed customers</span>
                    </div>
                `;
                break;
            case 'value-rules':
                content = `
                    <div style="padding: 16px; font-size: 13px; color: var(--ga-text);">
                        Conversion value rules allow you to set conditions, such as audience or location, to adjust conversion values based on your customers' attributes and their relative value to your business. Only one rule can execute for each conversion event. <a href="#" style="color: var(--ga-blue);">Learn more</a>
                    </div>
                    <div style="padding: 12px 16px;">
                        <button class="ga-btn-primary" onclick="createValueRule()" style="padding: 8px 16px; font-size: 13px; width: 100%;">+ Create Google Ads Value Rule</button>
                    </div>
                `;
                break;
            case 'locations':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 14px; font-weight: 500; color: var(--ga-text); margin-bottom: 16px;">Select locations for this campaign</div>
                        <div style="margin-bottom: 16px; border: 1px solid var(--ga-border); border-radius: 8px; padding: 8px; background: var(--ga-surface);">
                            <label style="display: flex; align-items: center; gap: 12px; font-size: 13px; cursor: pointer; padding: 10px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                                <input type="radio" name="location-option" value="all" checked style="margin: 0;">
                                <span style="flex: 1;">All countries and territories</span>
                                <span style="font-size: 11px; color: var(--ga-text-muted);">Recommended</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; font-size: 13px; cursor: pointer; padding: 10px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                                <input type="radio" name="location-option" value="india" style="margin: 0;">
                                <span style="flex: 1;">India</span>
                                <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">public</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; font-size: 13px; cursor: pointer; padding: 10px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                                <input type="radio" name="location-option" value="usa" style="margin: 0;">
                                <span style="flex: 1;">United States</span>
                                <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">public</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; font-size: 13px; cursor: pointer; padding: 10px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                                <input type="radio" name="location-option" value="uk" style="margin: 0;">
                                <span style="flex: 1;">United Kingdom</span>
                                <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">public</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; font-size: 13px; cursor: pointer; padding: 10px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='var(--ga-hover)'" onmouseout="this.style.background='transparent'">
                                <input type="radio" name="location-option" value="custom" style="margin: 0;">
                                <span style="flex: 1;">Enter another location</span>
                                <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">add_location</span>
                            </label>
                        </div>
                        <div style="border: 1px solid var(--ga-border); border-radius: 8px; padding: 12px; margin-top: 12px; background: var(--ga-nav-bg);">
                            <div style="font-size: 12px; font-weight: 500; color: var(--ga-text-muted); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Selected Locations</div>
                            <div id="selected-locations-container" style="max-height: 150px; overflow-y: auto;">
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px; background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 6px; margin-bottom: 8px;">
                                    <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                                        <span class="material-icons" style="font-size: 18px; color: var(--ga-blue);">place</span>
                                        <div style="flex: 1;">
                                            <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">20 km around Sultanpur Metro Station</div>
                                            <div style="font-size: 11px; color: var(--ga-text-muted);">Sultanpur, New Delhi, Delhi, India (radius)</div>
                            </div>
                        </div>
                                    <span class="material-icons" style="font-size: 18px; cursor: pointer; color: var(--ga-text-muted); padding: 4px; border-radius: 4px; transition: all 0.2s;" onmouseover="this.style.background='var(--ga-hover)'; this.style.color='#d93025'" onmouseout="this.style.background='transparent'; this.style.color='var(--ga-text-muted)'" onclick="removeLocation(this)">close</span>
                                </div>
                            </div>
                            <div style="font-size: 11px; color: var(--ga-text-muted); margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--ga-border);">
                                <span id="location-count">1</span> location selected
                            </div>
                        </div>
                        <div style="margin-top: 16px;">
                            <div style="position: relative; margin-bottom: 8px;">
                                <span class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 18px; color: var(--ga-text-muted); pointer-events: none;">search</span>
                                <input type="text" id="location-search-input" class="ga-form-input" placeholder="Search for a location (city, region, country)" style="width: 100%; padding: 10px 12px 10px 40px; border: 1px solid var(--ga-border); border-radius: 6px;" onkeyup="searchLocations(this.value)" onfocus="this.style.borderColor='var(--ga-blue)'" onblur="this.style.borderColor='var(--ga-border)'">
                            </div>
                            <div id="location-suggestions" style="margin-top: 8px; max-height: 250px; overflow-y: auto; border: 1px solid var(--ga-border); border-radius: 6px; background: var(--ga-surface); display: none;">
                                <div class="ga-dd-item" onclick="addLocation(this, 'Mumbai, Maharashtra, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Mumbai</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">Maharashtra, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Bangalore, Karnataka, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Bangalore</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">Karnataka, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Delhi, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Delhi</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">National Capital Territory, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Chennai, Tamil Nadu, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Chennai</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">Tamil Nadu, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Kolkata, West Bengal, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Kolkata</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">West Bengal, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Hyderabad, Telangana, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Hyderabad</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">Telangana, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'Pune, Maharashtra, India')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">Pune</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">Maharashtra, India</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'New York, NY, United States')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">New York</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">NY, United States</div>
                                    </div>
                                </div>
                                <div class="ga-dd-item" onclick="addLocation(this, 'London, England, United Kingdom')" style="padding: 12px 16px;">
                                    <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); margin-right: 12px;">location_city</span>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">London</div>
                                        <div style="font-size: 11px; color: var(--ga-text-muted);">England, United Kingdom</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px; background: var(--ga-nav-bg);">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('locations', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'languages':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Select the languages your customers speak.</div>
                        <input type="text" id="language-search-input" class="ga-form-input" placeholder="Start typing or select a language" style="width: 100%; padding: 8px 12px; margin-bottom: 12px;" onkeyup="filterLanguages(this.value)">
                        <div id="language-list" style="max-height: 250px; overflow-y: auto; margin-bottom: 12px;">
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'English')">English</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Hindi')">Hindi</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Spanish')">Spanish</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'French')">French</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'German')">German</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Italian')">Italian</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Portuguese')">Portuguese</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Chinese')">Chinese</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Japanese')">Japanese</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Korean')">Korean</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Arabic')">Arabic</div>
                            <div class="ga-dd-item" onclick="selectLanguage(this, 'Russian')">Russian</div>
                        </div>
                        <div id="selected-languages" style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px;">
                            <div style="border: 1px solid var(--ga-border); border-radius: 4px; padding: 8px; background: var(--ga-hover); display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 13px;">English</span>
                                <span class="material-icons" style="font-size: 18px; cursor: pointer; color: var(--ga-text-muted);" onclick="removeLanguage(this, 'English')">close</span>
                            </div>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('languages', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'eu-political-ads':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Does your campaign have European Union political ads? <span style="color: #d93025;">Required</span></div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="radio" name="eu-political" value="yes">
                                <span>Yes, this campaign has EU political ads</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="radio" name="eu-political" value="no" checked>
                                <span>No, this campaign doesn't have EU political ads</span>
                            </label>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted);">
                            EU regulation requires Google to ask this question <a href="#" style="color: var(--ga-blue);">Learn how an EU political ad is defined</a>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('eu-political-ads', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'start-end-dates':
                content = `
                    <div style="padding: 16px;">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; color: var(--ga-text); margin-bottom: 8px;">Start date</label>
                            <input type="text" class="ga-form-input" value="Oct 4, 2025" style="width: 100%; padding: 8px 12px;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; color: var(--ga-text); margin-bottom: 8px;">End date</label>
                            <div style="margin-bottom: 8px;">
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                    <input type="radio" name="end-date" value="none" checked>
                                    <span>None</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                    <input type="radio" name="end-date" value="select">
                                    <span>Select a date</span>
                                    <input type="text" class="ga-form-input" placeholder="Select date" style="width: 150px; padding: 6px 8px; margin-left: 8px;">
                                </label>
                            </div>
                            <div style="font-size: 12px; color: var(--ga-text-muted);">
                                Your ads will continue to run unless you specify an end date.
                            </div>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('start-end-dates', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'brand-guidelines':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Tbs Studio, 1 logo</div>
                        <button class="ga-btn-secondary" onclick="addBrandGuideline()" style="padding: 8px 16px; font-size: 13px; width: 100%;">+ Add brand guidelines</button>
                    </div>
                `;
                break;
            case 'asset-optimization':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Text customization and Final URL expansion turned off</div>
                        <div class="ga-dd-item" onclick="toggleAssetOptimization(this, 'text-customization')">
                            <span>Text customization</span>
                            <span class="material-icons" style="font-size: 18px; margin-left: auto;">toggle_off</span>
                        </div>
                        <div class="ga-dd-item" onclick="toggleAssetOptimization(this, 'final-url-expansion')">
                            <span>Final URL expansion</span>
                            <span class="material-icons" style="font-size: 18px; margin-left: auto;">toggle_off</span>
                        </div>
                    </div>
                `;
                break;
            case 'campaign-url-options':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Set URL options for all ads in this campaign</div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Final URL suffix</span>
                            </label>
                            <div style="margin-left: 28px; margin-top: 8px;">
                                <input type="text" class="ga-form-input" placeholder="e.g., ?source=google" style="width: 100%; padding: 8px 12px;">
                            </div>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Tracking template</span>
                            </label>
                            <div style="margin-left: 28px; margin-top: 8px;">
                                <input type="text" class="ga-form-input" placeholder="Enter tracking template" style="width: 100%; padding: 8px 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('campaign-url-options', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'page-feeds':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Page feeds let you automatically create ads from your website pages</div>
                        <div style="margin-bottom: 12px;">
                            <button class="ga-btn-primary" onclick="addPageFeed()" style="padding: 8px 16px; font-size: 13px; width: 100%;">+ Add page feed</button>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted);">
                            No page feeds added yet. <a href="#" style="color: var(--ga-blue);">Learn more about page feeds</a>
                        </div>
                    </div>
                `;
                break;
            case 'devices':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Choose which devices your ads can show on</div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox" checked>
                                <span>Computers</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox" checked>
                                <span>Mobile phones</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox" checked>
                                <span>Tablets</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox" checked>
                                <span>TV screens</span>
                            </label>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 12px;">
                            Your ads will show on all selected devices. <a href="#" style="color: var(--ga-blue);">Learn more about device targeting</a>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('devices', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'brand-exclusions':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Exclude specific brands from showing in your ads</div>
                        <div style="margin-bottom: 12px;">
                            <button class="ga-btn-secondary" onclick="addBrandExclusion()" style="padding: 8px 16px; font-size: 13px; width: 100%;">+ Add brand exclusion list</button>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted);">
                            No brand lists excluded. <a href="#" style="color: var(--ga-blue);">Learn more about brand exclusions</a>
                        </div>
                    </div>
                `;
                break;
            case 'demographic-exclusions':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text); margin-bottom: 12px;">Exclude specific demographics from seeing your ads</div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Age</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Gender</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Parental status</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; padding: 8px;">
                                <input type="checkbox" class="ga-checkbox">
                                <span>Household income</span>
                            </label>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted);">
                            No demographic exclusions set. <a href="#" style="color: var(--ga-blue);">Learn more about demographic exclusions</a>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('demographic-exclusions', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            case 'third-party-measurement':
                content = `
                    <div style="padding: 16px;">
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 12px;">Third-party measurement partners can track your campaign performance</div>
                        <input type="text" class="ga-form-input" placeholder="Search measurement partners..." style="width: 100%; padding: 8px 12px; margin-bottom: 8px;" onkeyup="filterMeasurementPartners(this.value)">
                        <div id="measurement-partners-list" style="max-height: 250px; overflow-y: auto;">
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'None')">
                                <span>None</span>
                                <span class="material-icons" style="font-size: 18px; color: var(--ga-green); margin-left: auto;">check</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'DoubleClick Campaign Manager')">
                                <span>DoubleClick Campaign Manager</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Adobe Analytics')">
                                <span>Adobe Analytics</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Kenshoo')">
                                <span>Kenshoo</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Marin Software')">
                                <span>Marin Software</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Sizmek')">
                                <span>Sizmek</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'AppsFlyer')">
                                <span>AppsFlyer</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Adjust')">
                                <span>Adjust</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Branch')">
                                <span>Branch</span>
                            </div>
                            <div class="ga-dd-item" onclick="selectMeasurementPartner(this, 'Kochava')">
                                <span>Kochava</span>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 12px;">
                            <a href="#" style="color: var(--ga-blue);">Learn more about third-party measurement</a>
                        </div>
                    </div>
                    <div class="ga-dd-divider"></div>
                    <div style="padding: 12px 16px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button class="ga-btn-secondary" onclick="closeSettingsDropdown(this)" style="padding: 6px 12px; font-size: 13px;">Cancel</button>
                        <button class="ga-btn-primary" onclick="saveSettingsValue('third-party-measurement', this)" style="padding: 6px 12px; font-size: 13px;">Save</button>
                    </div>
                `;
                break;
            default:
                content = '<div style="padding: 16px; font-size: 13px; color: var(--ga-text-muted);">No options available</div>';
        }
        
        dropdown.innerHTML = content;
        
        // Append to modal body
        const modalBody = document.querySelector('.ga-campaign-settings-body');
        if (modalBody) {
            modalBody.style.position = 'relative';
            modalBody.appendChild(dropdown);
        }
        
        // Close dropdown when clicking outside
        setTimeout(() => {
            document.addEventListener('click', function closeDropdownHandler(e) {
                if (!dropdown.contains(e.target) && !row.contains(e.target)) {
                    dropdown.remove();
                    document.removeEventListener('click', closeDropdownHandler);
                }
            });
        }, 10);
    }
    
    function selectSettingsValue(element, settingType, value) {
        const event = window.event || arguments[0];
        if (event) event.stopPropagation();
        
        // Make function globally available
        window.selectSettingsValue = selectSettingsValue;
        
        // Update the display value
        const settingId = 'settings-' + settingType.replace(/-/g, '-');
        const displayEl = document.getElementById(settingId);
        if (displayEl) {
            const textNode = displayEl.querySelector('span:not(.material-icons)');
            if (textNode) {
                textNode.textContent = value;
            } else {
                displayEl.innerHTML = value + '<span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted);">arrow_drop_down</span>';
            }
        }
        
        // Close dropdown
        const dropdown = element.closest('.ga-settings-dropdown-menu');
        if (dropdown) {
            dropdown.remove();
        }
        
        console.log('Settings value selected:', settingType, value);
    }
    
    function saveSettingsValue(settingType, button) {
        const event = window.event || arguments[0];
        if (event) event.stopPropagation();
        
        // Make function globally available
        window.saveSettingsValue = saveSettingsValue;
        
        const dropdown = button.closest('.ga-settings-dropdown-menu');
        let value = '';
        
        // Get value based on setting type
        switch(settingType) {
            case 'campaign-name':
                const nameInput = dropdown.querySelector('input');
                value = nameInput ? nameInput.value : '';
                if (value) {
                    const displayEl = document.getElementById('settings-campaign-name');
                    if (displayEl) {
                        const textNode = displayEl.querySelector('span:not(.material-icons)');
                        if (textNode) {
                            textNode.textContent = value;
                        }
                    }
                }
                break;
            case 'budget':
                const budgetInput = dropdown.querySelector('#settings-budget-input');
                value = budgetInput ? budgetInput.value : '';
                if (value) {
                    const displayEl = document.getElementById('settings-budget');
                    if (displayEl) {
                        const textNode = displayEl.querySelector('span:not(.material-icons)');
                        if (textNode) {
                            textNode.textContent = value;
                        }
                    }
                }
                break;
            // Add more cases as needed
        }
        
        // Close dropdown
        if (dropdown) {
            dropdown.remove();
        }
        
        console.log('Settings value saved:', settingType, value);
    }
    
    function closeSettingsDropdown(button) {
        const event = window.event || arguments[0];
        if (event) event.stopPropagation();
        const dropdown = button.closest('.ga-settings-dropdown-menu');
        if (dropdown) {
            dropdown.remove();
        }
    }
    
    // Make settings functions globally available
    window.openSettingsDropdown = openSettingsDropdown;
    window.selectSettingsValue = selectSettingsValue;
    window.saveSettingsValue = saveSettingsValue;
    window.closeSettingsDropdown = closeSettingsDropdown;
    window.toggleSettingsSection = toggleSettingsSection;
    window.createValueRule = createValueRule;
    window.addBrandGuideline = addBrandGuideline;
    window.toggleAssetOptimization = toggleAssetOptimization;
    window.addPageFeed = function() {
        console.log('Add page feed');
        alert('Add page feed functionality - to be implemented');
    };
    window.addBrandExclusion = function() {
        console.log('Add brand exclusion');
        alert('Add brand exclusion functionality - to be implemented');
    };
    
    // Language selection functions
    const selectedLanguages = ['English'];
    function selectLanguage(element, language) {
        if (!selectedLanguages.includes(language)) {
            selectedLanguages.push(language);
            const container = document.getElementById('selected-languages');
            if (container) {
                const langTag = document.createElement('div');
                langTag.style.cssText = 'border: 1px solid var(--ga-border); border-radius: 4px; padding: 8px; background: var(--ga-hover); display: flex; align-items: center; gap: 8px;';
                langTag.innerHTML = `
                    <span style="font-size: 13px;">${language}</span>
                    <span class="material-icons" style="font-size: 18px; cursor: pointer; color: var(--ga-text-muted);" onclick="removeLanguage(this, '${language}')">close</span>
                `;
                container.appendChild(langTag);
            }
        }
    }
    function removeLanguage(element, language) {
        const index = selectedLanguages.indexOf(language);
        if (index > -1) {
            selectedLanguages.splice(index, 1);
            element.closest('div').remove();
        }
    }
    function filterLanguages(searchTerm) {
        const items = document.querySelectorAll('#language-list .ga-dd-item');
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm.toLowerCase())) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    // Location functions
    function searchLocations(searchTerm) {
        const suggestions = document.getElementById('location-suggestions');
        if (suggestions) {
            if (searchTerm && searchTerm.length > 0) {
                suggestions.style.display = 'block';
                const items = suggestions.querySelectorAll('.ga-dd-item');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm.toLowerCase())) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            } else {
                suggestions.style.display = 'none';
            }
        }
    }
    function addLocation(element, location) {
        const dropdown = element.closest('.ga-settings-dropdown-menu');
        const container = dropdown ? dropdown.querySelector('#selected-locations-container') : null;
        const countEl = dropdown ? dropdown.querySelector('#location-count') : null;
        
        if (container) {
            // Parse location string to get city and details
            const parts = location.split(', ');
            const city = parts[0];
            const details = parts.slice(1).join(', ');
            
            // Check if location already exists
            const existingLocations = container.querySelectorAll('[data-location]');
            for (let loc of existingLocations) {
                if (loc.getAttribute('data-location') === location) {
                    return; // Location already added
                }
            }
            
                const newLocation = document.createElement('div');
            newLocation.setAttribute('data-location', location);
            newLocation.style.cssText = 'display: flex; align-items: center; justify-content: space-between; padding: 10px; background: var(--ga-surface); border: 1px solid var(--ga-border); border-radius: 6px; margin-bottom: 8px;';
                newLocation.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
                    <span class="material-icons" style="font-size: 18px; color: var(--ga-blue);">place</span>
                    <div style="flex: 1;">
                        <div style="font-size: 13px; font-weight: 500; color: var(--ga-text);">${city}</div>
                        <div style="font-size: 11px; color: var(--ga-text-muted);">${details || 'Location'}</div>
                    </div>
                </div>
                <span class="material-icons" style="font-size: 18px; cursor: pointer; color: var(--ga-text-muted); padding: 4px; border-radius: 4px; transition: all 0.2s;" onmouseover="this.style.background='var(--ga-hover)'; this.style.color='#d93025'" onmouseout="this.style.background='transparent'; this.style.color='var(--ga-text-muted)'" onclick="removeLocation(this)">close</span>
                `;
            container.appendChild(newLocation);
            
            // Update count
            if (countEl) {
                const currentCount = parseInt(countEl.textContent) || 0;
                countEl.textContent = currentCount + 1;
            }
        }
        
        const searchInput = document.getElementById('location-search-input');
        if (searchInput) searchInput.value = '';
        const suggestions = document.getElementById('location-suggestions');
        if (suggestions) suggestions.style.display = 'none';
    }
    function removeLocation(element) {
        const locationDiv = element.closest('[data-location]');
        const dropdown = element.closest('.ga-settings-dropdown-menu');
        const countEl = dropdown ? dropdown.querySelector('#location-count') : null;
        
        if (locationDiv) {
            locationDiv.remove();
            
            // Update count
        if (countEl) {
                const currentCount = parseInt(countEl.textContent) || 0;
            const newCount = Math.max(0, currentCount - 1);
                countEl.textContent = newCount;
            }
        }
    }
    
    window.selectLanguage = selectLanguage;
    window.removeLanguage = removeLanguage;
    window.filterLanguages = filterLanguages;
    window.searchLocations = searchLocations;
    window.addLocation = addLocation;
    window.removeLocation = removeLocation;
    
    // Filter functions for dropdowns
    function filterStatusOptions(searchTerm, listId) {
        const items = document.querySelectorAll('#' + listId + ' .ga-dd-item');
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm.toLowerCase())) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    function filterConversionGoals(searchTerm) {
        const items = document.querySelectorAll('#conversion-goals-list .ga-dd-item');
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm.toLowerCase())) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    function selectConversionGoal(element, goal) {
        // Remove check from all items
        document.querySelectorAll('#conversion-goals-list .ga-dd-item .material-icons').forEach(icon => {
            icon.remove();
        });
        // Add check to selected item
        const checkIcon = document.createElement('span');
        checkIcon.className = 'material-icons';
        checkIcon.style.cssText = 'font-size: 18px; color: var(--ga-green); margin-left: auto;';
        checkIcon.textContent = 'check';
        element.appendChild(checkIcon);
        
        // Update display value
        const displayEl = document.querySelector('[onclick*="conversion-goals"]');
        if (displayEl) {
            const valueEl = displayEl.querySelector('.ga-settings-value span:not(.material-icons)');
            if (valueEl) {
                valueEl.textContent = goal;
            }
        }
    }
    
    function filterBiddingOptions(searchTerm) {
        const items = document.querySelectorAll('#bidding-list .ga-dd-item');
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm.toLowerCase())) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    function selectBiddingStrategy(element, strategy) {
        // Update display value
        const displayEl = document.getElementById('settings-bidding');
        if (displayEl) {
            const valueEl = displayEl.querySelector('span:not(.material-icons)');
            if (valueEl) {
                valueEl.textContent = strategy;
            }
        }
        
        // Show/hide max CPC input based on strategy
        const maxCpcCheckbox = document.getElementById('max-cpc-checkbox');
        const maxCpcContainer = document.getElementById('max-cpc-input-container');
        if (maxCpcCheckbox && maxCpcContainer) {
            maxCpcCheckbox.addEventListener('change', function() {
                maxCpcContainer.style.display = this.checked ? 'block' : 'none';
            });
        }
        
        // Close dropdown after selection
        const dropdown = element.closest('.ga-settings-dropdown-menu');
        if (dropdown) {
            setTimeout(() => {
                dropdown.remove();
            }, 300);
        }
    }
    
    window.filterStatusOptions = filterStatusOptions;
    window.filterConversionGoals = filterConversionGoals;
    window.selectConversionGoal = selectConversionGoal;
    window.filterBiddingOptions = filterBiddingOptions;
    window.selectBiddingStrategy = selectBiddingStrategy;
    
    function filterMeasurementPartners(searchTerm) {
        const items = document.querySelectorAll('#measurement-partners-list .ga-dd-item');
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm.toLowerCase())) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    function selectMeasurementPartner(element, partner) {
        // Remove check from all items
        document.querySelectorAll('#measurement-partners-list .ga-dd-item .material-icons').forEach(icon => {
            icon.remove();
        });
        // Add check to selected item
        const checkIcon = document.createElement('span');
        checkIcon.className = 'material-icons';
        checkIcon.style.cssText = 'font-size: 18px; color: var(--ga-green); margin-left: auto;';
        checkIcon.textContent = 'check';
        element.appendChild(checkIcon);
        
        // Update display value
        const displayEl = document.querySelector('[onclick*="third-party-measurement"]');
        if (displayEl) {
            const valueEl = displayEl.querySelector('.ga-settings-value span:not(.material-icons)');
            if (valueEl) {
                valueEl.textContent = partner;
            }
        }
    }
    
    window.filterMeasurementPartners = filterMeasurementPartners;
    window.selectMeasurementPartner = selectMeasurementPartner;
    
    function createValueRule() {
        console.log('Create value rule');
        alert('Create value rule functionality - to be implemented');
    }
    
    function addBrandGuideline() {
        console.log('Add brand guideline');
        alert('Add brand guideline functionality - to be implemented');
    }
    
    function toggleAssetOptimization(element, type) {
        const icon = element.querySelector('.material-icons');
        if (icon) {
            if (icon.textContent === 'toggle_off') {
                icon.textContent = 'toggle_on';
                icon.style.color = 'var(--ga-blue)';
            } else {
                icon.textContent = 'toggle_off';
                icon.style.color = 'var(--ga-text-muted)';
            }
        }
    }

    // Ad Group Settings Modal
    function showAdGroupSettings(event) {
        console.log('showAdGroupSettings called', event);
        
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // Close campaign settings modal if open
        const campaignModal = document.getElementById('campaign-settings-modal');
        if (campaignModal) {
            campaignModal.classList.remove('show');
            campaignModal.style.removeProperty('display');
        }
        
        // Close simulate modal if open
        const simulateModal = document.getElementById('simulate-modal');
        if (simulateModal) {
            simulateModal.classList.remove('show');
            simulateModal.style.removeProperty('display');
        }

        closeSaveFiltersModal();
        
        // Open ad group modal
        const modal = document.getElementById('ad-group-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (!modal) {
            console.error('Ad group modal not found!');
            alert('Ad group modal element not found!');
            return false;
        }
        
        if (!backdrop) {
            console.error('Modal backdrop not found!');
            alert('Modal backdrop element not found!');
            return false;
        }
        
        console.log('Modal and backdrop found, opening...');
        
        // Show backdrop first with proper z-index
        backdrop.style.display = 'block';
        backdrop.style.zIndex = '10049';
        backdrop.style.right = '600px'; // Adjust backdrop to not cover the modal area
        
        // Ensure modal is in body (not hidden by parent)
        if (modal.parentElement && modal.parentElement !== document.body) {
            console.log('Moving modal to body');
            document.body.appendChild(modal);
        }
        
        // Show modal immediately with higher z-index
        // Add show class first which has display: flex !important in CSS
        modal.classList.add('show');
        
        // Force display with inline style using setProperty with important
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        
        // Ensure z-index and pointer events
        modal.style.setProperty('z-index', '10001', 'important');
        modal.style.pointerEvents = 'auto';
        
        // Ensure positioning is correct for right-side modal
        modal.style.setProperty('position', 'fixed', 'important');
        modal.style.setProperty('top', '0', 'important');
        modal.style.setProperty('right', '0', 'important');
        modal.style.setProperty('bottom', '0', 'important');
        modal.style.setProperty('left', 'auto', 'important');
        modal.style.setProperty('transform', 'none', 'important');
        modal.style.setProperty('width', '600px', 'important');
        
        // Ensure all interactive elements are clickable
        const modalHeader = modal.querySelector('.ga-ad-group-modal-header');
        const modalBody = modal.querySelector('.ga-ad-group-modal-body');
        const closeBtn = modal.querySelector('.ga-ad-group-modal-close');
        
        if (modalHeader) {
            modalHeader.style.pointerEvents = 'auto';
            modalHeader.style.zIndex = '10003';
        }
        if (modalBody) {
            modalBody.style.pointerEvents = 'auto';
            modalBody.style.zIndex = '10002';
        }
        if (closeBtn) {
            closeBtn.style.pointerEvents = 'auto';
            closeBtn.style.zIndex = '10004';
            closeBtn.style.cursor = 'pointer';
        }
        
        // Verify it's visible
        const computedStyle = window.getComputedStyle(modal);
        console.log('Modal display:', computedStyle.display);
        console.log('Modal visibility:', computedStyle.visibility);
        console.log('Modal has show class:', modal.classList.contains('show'));
        console.log('Ad group modal should be visible now');
        
        // Force a reflow
        void modal.offsetHeight;
        
        // Final check after a brief delay to ensure visibility
        setTimeout(function() {
            const finalCheck = window.getComputedStyle(modal);
            const finalRect = modal.getBoundingClientRect();
            console.log('Final check - Display:', finalCheck.display);
            console.log('Final check - Rect width:', finalRect.width, 'height:', finalRect.height);
            console.log('Final check - Rect top:', finalRect.top, 'right:', finalRect.right);
            
            if (finalCheck.display === 'none' || finalRect.width === 0) {
                console.error('Modal still not visible! Forcing all properties with cssText...');
                
                // Check parent elements first
                let parent = modal.parentElement;
                let depth = 0;
                while (parent && depth < 5) {
                    const parentStyle = window.getComputedStyle(parent);
                    console.log('Parent', depth, 'tag:', parent.tagName, 'display:', parentStyle.display, 'visibility:', parentStyle.visibility, 'overflow:', parentStyle.overflow);
                    if (parentStyle.display === 'none') {
                        console.warn('Parent element has display:none! Fixing...');
                        parent.style.setProperty('display', 'block', 'important');
                    }
                    if (parentStyle.visibility === 'hidden') {
                        console.warn('Parent element has visibility:hidden! Fixing...');
                        parent.style.setProperty('visibility', 'visible', 'important');
                    }
                    parent = parent.parentElement;
                    depth++;
                }
                
                // Use cssText to completely override everything - this should work
                const originalCssText = modal.style.cssText;
                modal.style.cssText = '';
                modal.style.cssText = 'display: flex !important; visibility: visible !important; opacity: 1 !important; position: fixed !important; top: 0 !important; right: 0 !important; bottom: 0 !important; left: auto !important; transform: none !important; z-index: 10001 !important; width: 600px !important; background: var(--ga-surface) !important; flex-direction: column !important; overflow-y: auto !important; box-shadow: -2px 0 8px rgba(60,64,67,0.15) !important;';
                
                // Force a reflow
                void modal.offsetHeight;
                
                // Verify again
                const afterCheck = window.getComputedStyle(modal);
                const afterRect = modal.getBoundingClientRect();
                console.log('After cssText - Display:', afterCheck.display, 'Width:', afterRect.width);
            }
        }, 10);
        
        return false;
    }
    
    function closeAdGroupModal() {
        const modal = document.getElementById('ad-group-modal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
        }
        const backdrop = document.getElementById('modal-backdrop');
        
        // Check if any other modal is open
        const isSettingsOpen = document.getElementById('campaign-settings-modal')?.classList.contains('show');
        const isSimulateOpen = document.getElementById('simulate-modal')?.classList.contains('show');
        const isNoteOpen = document.getElementById('modal-add-note')?.classList.contains('show');
        
        if (backdrop && !isSettingsOpen && !isSimulateOpen && !isNoteOpen) {
            backdrop.style.display = 'none';
            backdrop.style.right = '0'; // Reset backdrop to full width
        }
        // Close all dropdowns
        document.querySelectorAll('.ga-ad-group-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
        document.querySelectorAll('.ga-ad-group-dropdown').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
    }
    
    
    // Ad Group Dropdown Functions
    function toggleAdGroupDropdown(element, id, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Close all other dropdowns
        document.querySelectorAll('.ga-ad-group-dropdown-menu').forEach(menu => {
            if (menu.id !== 'dropdown-' + id) {
                menu.classList.remove('show');
            }
        });
        document.querySelectorAll('.ga-ad-group-dropdown').forEach(dropdown => {
            if (dropdown !== element) {
                dropdown.classList.remove('active');
            }
        });
        
        // Toggle current dropdown
        const menu = element.querySelector('.ga-ad-group-dropdown-menu');
        if (menu) {
            const isOpen = menu.classList.contains('show');
            if (isOpen) {
                menu.classList.remove('show');
                element.classList.remove('active');
            } else {
                menu.classList.add('show');
                element.classList.add('active');
            }
        }
        
        return false;
    }
    
    function selectAdGroupOption(element, id, text, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Update dropdown text
        const dropdown = element.closest('.ga-ad-group-dropdown');
        if (dropdown) {
            const textSpan = dropdown.querySelector('.ga-ad-group-dropdown-text');
            if (textSpan) {
                textSpan.textContent = text;
            }
        }
        
        // Close dropdown
        const menu = document.getElementById('dropdown-' + id);
        if (menu) {
            menu.classList.remove('show');
        }
        if (dropdown) {
            dropdown.classList.remove('active');
        }
        
        return false;
    }
    
    // Close ad group dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.ga-ad-group-dropdown')) {
            document.querySelectorAll('.ga-ad-group-dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
            document.querySelectorAll('.ga-ad-group-dropdown').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });

    // Checkbox Selection
    function toggleSelectAll(checkbox) {
        const rowCheckboxes = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row) .row-checkbox');
        rowCheckboxes.forEach(cb => {
            cb.checked = checkbox.checked;
            const row = cb.closest('tr');
            if (checkbox.checked) {
                row.classList.add('row-selected');
            } else {
                row.classList.remove('row-selected');
            }
        });
        // Call the update function from campaigns.js which also updates the toolbar
        if (typeof window.updateSelectAllState === 'function') {
            window.updateSelectAllState();
        } else {
            // Fallback if campaigns.js hasn't loaded yet
            setTimeout(() => {
                if (typeof window.updateSelectAllState === 'function') {
                    window.updateSelectAllState();
                }
            }, 100);
        }
    }
    
    // Settings table select all
    function toggleSettingsSelectAll(checkbox) {
        const rowCheckboxes = document.querySelectorAll('#settings-table tbody tr .row-checkbox');
        rowCheckboxes.forEach(cb => {
            cb.checked = checkbox.checked;
            const row = cb.closest('tr');
            if (checkbox.checked) {
                row.classList.add('row-selected');
            } else {
                row.classList.remove('row-selected');
            }
        });
        updateSettingsSelectionState();
    }
    
    // Update settings selection state and toolbar
    function updateSettingsSelectionState() {
        const rowCheckboxes = document.querySelectorAll('#settings-table tbody tr .row-checkbox');
        const checkedBoxes = document.querySelectorAll('#settings-table tbody tr .row-checkbox:checked');
        const selectAllCheckbox = document.getElementById('settings-select-all-checkbox');
        const toolbar = document.getElementById('settings-selection-toolbar');
        const countElement = document.getElementById('settings-selection-count');
        
        // Update select all checkbox state
        if (selectAllCheckbox) {
            if (checkedBoxes.length === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            } else if (checkedBoxes.length === rowCheckboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            }
        }
        
        // Update row selected state
        rowCheckboxes.forEach(cb => {
            const row = cb.closest('tr');
            if (cb.checked) {
                row.classList.add('row-selected');
            } else {
                row.classList.remove('row-selected');
            }
        });
        
        // Show/hide toolbar
        if (toolbar) {
            if (checkedBoxes.length > 0) {
                toolbar.classList.add('show');
                if (countElement) {
                    countElement.textContent = checkedBoxes.length + ' selected';
                }
            } else {
                toolbar.classList.remove('show');
            }
        }
    }
    
    // Toggle settings edit dropdown
    function toggleSettingsEditDropdown(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Close other dropdowns first
        const labelDropdown = document.getElementById('label-dropdown-menu');
        if (labelDropdown) {
            labelDropdown.style.display = 'none';
            labelDropdown.classList.remove('show');
        }
        
        const dropdown = document.getElementById('settings-edit-dropdown-menu');
        if (dropdown) {
            const isVisible = dropdown.style.display === 'block' || dropdown.classList.contains('show');
            if (!isVisible) {
                dropdown.style.display = 'block';
                dropdown.classList.add('show');
                // Position dropdown correctly
                const button = event ? event.target.closest('button') : document.querySelector('#settings-selection-toolbar .ga-selection-action-dropdown button');
                if (button) {
                    const rect = button.getBoundingClientRect();
                    dropdown.style.top = (rect.bottom + 4) + 'px';
                    dropdown.style.left = rect.left + 'px';
                }
            } else {
                dropdown.style.display = 'none';
                dropdown.classList.remove('show');
            }
        }
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#settings-selection-toolbar .ga-selection-action-dropdown')) {
            const dropdown = document.getElementById('settings-edit-dropdown-menu');
            if (dropdown) {
                dropdown.style.display = 'none';
                dropdown.classList.remove('show');
            }
        }
    });
    
    // Settings edit dropdown actions (same as campaigns table)
    function copySelectedSettings(event) { if (event) event.stopPropagation(); console.log('Copy selected settings'); }
    function cutSelectedSettings(event) { if (event) event.stopPropagation(); console.log('Cut selected settings'); }
    function pasteSelectedSettings(event) { if (event) event.stopPropagation(); console.log('Paste selected settings'); }
    function enableSelectedSettings(event) { if (event) event.stopPropagation(); console.log('Enable selected settings'); }
    function pauseSelectedSettings(event) { if (event) event.stopPropagation(); console.log('Pause selected settings'); }
    function removeSelectedSettings(event) { if (event) event.stopPropagation(); console.log('Remove selected settings'); }
    function changeSettingsBudgets(event) { if (event) event.stopPropagation(); console.log('Change settings budgets'); }
    function changeSettingsBidStrategy(event) { if (event) event.stopPropagation(); console.log('Change settings bid strategy'); }
    function updateSettingsConversionGoals(event) { if (event) event.stopPropagation(); console.log('Update settings conversion goals'); }
    function updateSettingsCustomerAcquisition(event) { if (event) event.stopPropagation(); console.log('Update settings customer acquisition'); }
    function addSettingsToCampaignGroup(event) { if (event) event.stopPropagation(); console.log('Add settings to campaign group'); }
    function confirmSettingsEUSettings(event) { if (event) event.stopPropagation(); console.log('Confirm settings EU settings'); }
    function createSettingsAutomatedRule(event) { if (event) event.stopPropagation(); console.log('Create settings automated rule'); }
    function removeSettingsCountryOfSale(event) { if (event) event.stopPropagation(); console.log('Remove settings country of sale'); }
    function toggleSettingsEditTargetingDropdown(event) {
        if (event) event.stopPropagation();
        const submenu = document.getElementById('settings-edit-targeting-submenu');
        if (submenu) {
            submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }
    }
    function editSettingsLocations(event) { if (event) event.stopPropagation(); console.log('Edit settings locations'); }
    function editSettingsLanguages(event) { if (event) event.stopPropagation(); console.log('Edit settings languages'); }
    function editSettingsAdSchedule(event) { if (event) event.stopPropagation(); console.log('Edit settings ad schedule'); }
    function editSettingsDevices(event) { if (event) event.stopPropagation(); console.log('Edit settings devices'); }
    function editSettingsAudienceSegments(event) { if (event) event.stopPropagation(); console.log('Edit settings audience segments'); }
    
    // Edit individual settings field - make column editable inline
    function editSettingsField(campaignName, fieldType, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Find the row and cell based on field type
        const rows = document.querySelectorAll('#settings-table tbody tr');
        let targetCell = null;
        let originalHTML = '';
        let currentValue = '';
        let iconType = '';
        
        rows.forEach(row => {
            const campaignLink = row.querySelector('.campaign-link');
            if (campaignLink && campaignLink.textContent.trim() === campaignName) {
                if (fieldType === 'campaign') {
                    targetCell = row.querySelector('td.col-campaign');
                    if (targetCell) {
                        originalHTML = targetCell.innerHTML;
                        const link = targetCell.querySelector('.campaign-link');
                        currentValue = link ? link.textContent.trim() : '';
                        // Get icon from the first material-icons span (not the edit icon)
                        const icons = targetCell.querySelectorAll('.material-icons');
                        if (icons.length > 0) {
                            iconType = icons[0].textContent.trim();
                        } else {
                            iconType = 'movie';
                        }
                    }
                } else if (fieldType === 'budget') {
                    targetCell = row.querySelector('td.col-budget');
                    if (targetCell) {
                        originalHTML = targetCell.innerHTML;
                        const div = targetCell.querySelector('div');
                        if (div) {
                            const spans = div.querySelectorAll('span:not(.ga-settings-edit-icon span)');
                            currentValue = spans.length > 0 ? spans[0].textContent.trim() : '';
                        }
                    }
                } else if (fieldType === 'ad-rotation') {
                    targetCell = row.querySelector('td.col-ad-rotation');
                    if (targetCell) {
                        originalHTML = targetCell.innerHTML;
                        const div = targetCell.querySelector('div');
                        if (div) {
                            const spans = div.querySelectorAll('span:not(.ga-settings-edit-icon span)');
                            currentValue = spans.length > 0 ? spans[0].textContent.trim() : '';
                        }
                    }
                } else if (fieldType === 'start-date') {
                    targetCell = row.querySelector('td.col-start-date');
                    if (targetCell) {
                        originalHTML = targetCell.innerHTML;
                        const div = targetCell.querySelector('div');
                        if (div) {
                            const spans = div.querySelectorAll('span:not(.ga-settings-edit-icon span)');
                            currentValue = spans.length > 0 ? spans[0].textContent.trim() : '';
                        }
                    }
                }
            }
        });
        
        if (!targetCell) return;
        
        // Create input field
        const input = document.createElement('input');
        input.type = 'text';
        input.value = currentValue;
        input.className = 'ga-form-input';
        input.style.cssText = 'width: 100%; border: 2px solid var(--ga-blue); padding: 6px 10px; font-size: 13px; border-radius: 4px;';
        
        // Store edit icon HTML
        const editIconHTML = targetCell.querySelector('.ga-settings-edit-icon') ? targetCell.querySelector('.ga-settings-edit-icon').outerHTML : '';
        
        // Replace cell content with input
        if (fieldType === 'campaign') {
            const icon = document.createElement('span');
            icon.className = 'material-icons';
            icon.style.cssText = 'font-size:16px; color:var(--ga-text-muted); margin-right:8px;';
            icon.textContent = iconType;
            const div = document.createElement('div');
            div.className = 'd-flex align-items-center';
            div.appendChild(icon);
            div.appendChild(input);
            if (editIconHTML) {
                div.insertAdjacentHTML('beforeend', editIconHTML);
            }
            targetCell.innerHTML = '';
            targetCell.appendChild(div);
        } else {
            const div = document.createElement('div');
            div.className = 'd-flex align-items-center';
            div.appendChild(input);
            if (editIconHTML) {
                div.insertAdjacentHTML('beforeend', editIconHTML);
            }
            targetCell.innerHTML = '';
            targetCell.appendChild(div);
        }
        
        input.focus();
        input.select();
        
        // Save on blur or Enter
        const saveEdit = function() {
            const newValue = input.value.trim();
            if (newValue && newValue !== currentValue) {
                // Restore structure with new value
                if (fieldType === 'campaign') {
                    const icon = document.createElement('span');
                    icon.className = 'material-icons';
                    icon.style.cssText = 'font-size:16px; color:var(--ga-text-muted); margin-right:8px;';
                    icon.textContent = iconType;
                    const link = document.createElement('a');
                    link.href = '#';
                    link.className = 'campaign-link';
                    link.textContent = newValue;
                    link.onclick = function(e) {
                        e.stopPropagation();
                        openCampaignSettingsPage(newValue);
                        return false;
                    };
                    const div = document.createElement('div');
                    div.className = 'd-flex align-items-center';
                    div.appendChild(icon);
                    div.appendChild(link);
                    if (editIconHTML) {
                        div.insertAdjacentHTML('beforeend', editIconHTML);
                    }
                    targetCell.innerHTML = '';
                    targetCell.appendChild(div);
                } else {
                    const span = document.createElement('span');
                    span.textContent = newValue;
                    const div = document.createElement('div');
                    div.className = 'd-flex align-items-center';
                    div.appendChild(span);
                    if (editIconHTML) {
                        div.insertAdjacentHTML('beforeend', editIconHTML);
                    }
                    targetCell.innerHTML = '';
                    targetCell.appendChild(div);
                }
            } else {
                // Restore original if empty or unchanged
                targetCell.innerHTML = originalHTML;
            }
            targetCell.classList.remove('editing');
        };
        
        input.addEventListener('blur', saveEdit);
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                saveEdit();
            } else if (e.key === 'Escape') {
                targetCell.innerHTML = originalHTML;
                targetCell.classList.remove('editing');
            }
        });
        
        targetCell.classList.add('editing');
    }


    // New Campaign Flow - Complete Multi-Step Wizard
    let campaignWizardState = {
        step: 'objective',
        objective: null,
        campaignType: null,
        campaignSubtype: null,
        platform: null,
        appLookup: '',
        campaignName: '',
        finalUrl: '',
        addProducts: false,
        auctionType: 'auction',
        awarenessGoal: null
    };
    
    function handleNewButtonClick(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // Check which tab is active
        const activeTab = document.querySelector('.ga-tab.active');
        const draftsView = document.getElementById('view-drafts');
        const isDraftsTabActive = activeTab && activeTab.textContent.trim() === 'DRAFTS';
        const isDraftsViewVisible = draftsView && (draftsView.style.display === 'block' || draftsView.classList.contains('show'));
        
        if (isDraftsTabActive || isDraftsViewVisible) {
            // If drafts tab is active, open draft form
            toggleDraftForm();
        } else {
            // Otherwise, open new campaign modal
            showNewCampaignModal(event);
        }
    }
    
    function showNewCampaignModal(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // Close other modals
        closeCampaignSettingsModal();
        closeAdGroupModal();
        closeSimulateModal();
        closeSaveFiltersModal();
        
        // Reset wizard state
        campaignWizardState = {
            step: 'objective',
            objective: null,
            campaignType: null,
            campaignSubtype: null,
            platform: null,
            appLookup: '',
            campaignName: '',
            finalUrl: '',
            addProducts: false,
            auctionType: 'auction',
            awarenessGoal: null
        };
        
        const modal = document.getElementById('new-campaign-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (!modal) {
            console.error('New campaign modal not found!');
            return false;
        }
        
        // Move modal to body if it's not already there
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        
        // Show backdrop
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.style.zIndex = '10049';
            backdrop.style.right = '0';
        }
        
        // Show modal
        modal.classList.add('show');
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.style.zIndex = '10051';
        modal.style.pointerEvents = 'auto';
        
        showCampaignObjective();
        
        return false;
    }
    
    function closeNewCampaignModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('new-campaign-modal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
            modal.style.removeProperty('visibility');
            modal.style.removeProperty('opacity');
        }
        
        // Check if any other modal is open before hiding backdrop
        const backdrop = document.getElementById('modal-backdrop');
        const isSettingsOpen = document.getElementById('campaign-settings-modal')?.classList.contains('show');
        const isAdGroupOpen = document.getElementById('ad-group-modal')?.classList.contains('show');
        const isSimulateOpen = document.getElementById('simulate-modal')?.classList.contains('show');
        const isSaveFiltersOpen = document.getElementById('save-filters-modal')?.classList.contains('show');
        const isNoteOpen = document.getElementById('modal-add-note')?.classList.contains('show');
        
        if (backdrop && !isSettingsOpen && !isAdGroupOpen && !isSimulateOpen && !isSaveFiltersOpen && !isNoteOpen) {
            backdrop.style.display = 'none';
            backdrop.style.right = '0';
        }
        
        return false;
    }
    
    // Conversion Goals Dropdown Menu Functions
    let conversionGoalMenuTimeout = null;
    
    function showConversionGoalMenu(event, goalId) {
        if (conversionGoalMenuTimeout) {
            clearTimeout(conversionGoalMenuTimeout);
            conversionGoalMenuTimeout = null;
        }
        
        const dropdown = document.getElementById('dropdown-' + goalId);
        if (dropdown) {
            // Close all other dropdowns
            document.querySelectorAll('.ga-conversion-goals-dropdown').forEach(d => {
                if (d !== dropdown) d.classList.remove('show');
            });
            
            // Position dropdown
            const row = event.currentTarget.closest('.ga-conversion-goals-row');
            if (row) {
                const iconContainer = row.querySelector('[style*="position: relative"]');
                if (iconContainer) {
                    const iconRect = iconContainer.getBoundingClientRect();
                    dropdown.style.position = 'fixed';
                    dropdown.style.top = (iconRect.bottom + 4) + 'px';
                    dropdown.style.left = (iconRect.right - 180) + 'px';
                    dropdown.style.right = 'auto';
                    dropdown.style.transform = 'none';
                }
            }
            
            dropdown.classList.add('show');
        }
    }
    
    function hideConversionGoalMenu(event, goalId) {
        conversionGoalMenuTimeout = setTimeout(() => {
            const dropdown = document.getElementById('dropdown-' + goalId);
            if (dropdown) {
                // Check if mouse is still over row or dropdown
                const row = event.currentTarget.closest('.ga-conversion-goals-row');
                const isHovering = (row && row.matches(':hover')) || dropdown.matches(':hover');
                if (!isHovering) {
                    dropdown.classList.remove('show');
                }
            }
        }, 150);
    }
    
    function removeConversionGoal(goalName, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Find the row and remove it
        const row = event.target.closest('.ga-conversion-goals-row');
        if (row) {
            row.remove();
        }
        
        // Close dropdown
        document.querySelectorAll('.ga-conversion-goals-dropdown').forEach(d => {
            d.classList.remove('show');
        });
        
        return false;
    }
    
    // Close conversion goals dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.ga-conversion-goals-row') && !event.target.closest('.ga-conversion-goals-dropdown')) {
            document.querySelectorAll('.ga-conversion-goals-dropdown').forEach(d => {
                d.classList.remove('show');
            });
        }
    });
    
    // Step 1: Campaign Objective Selection
    function showCampaignObjective() {
        campaignWizardState.step = 'objective';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 8px;">What's your campaign objective?</h2>
            <p style="font-size: 14px; color: var(--ga-text-muted); margin-bottom: 24px;">Choose your objective.</p>
            <p style="font-size: 13px; color: var(--ga-text); margin-bottom: 32px;">Select an objective to tailor your experience to the goals and settings that will work best for your campaign.</p>
            <div class="ga-objective-grid">
                <div class="ga-objective-card" onclick="selectObjective('sales', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">shopping_bag</span>
                    </div>
                    <div class="ga-objective-card-title">Sales</div>
                    <div class="ga-objective-card-desc">Drive sales online, in app, by phone, or in store.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('leads', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">people</span>
                    </div>
                    <div class="ga-objective-card-title">Leads</div>
                    <div class="ga-objective-card-desc">Get leads and other conversions by encouraging customers to take action.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('traffic', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">trending_up</span>
                    </div>
                    <div class="ga-objective-card-title">Website traffic</div>
                    <div class="ga-objective-card-desc">Get the right people to visit your website.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('app', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">phone_android</span>
                    </div>
                    <div class="ga-objective-card-title">App promotion</div>
                    <div class="ga-objective-card-desc">Get more installs, engagement and pre-registration for your app.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('awareness', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">campaign</span>
                    </div>
                    <div class="ga-objective-card-title">Awareness and consideration</div>
                    <div class="ga-objective-card-desc">Reach a broad audience and build interest in your products or brand.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('local', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">place</span>
                    </div>
                    <div class="ga-objective-card-title">Local store visits and promotions</div>
                    <div class="ga-objective-card-desc">Drive visits to local stores, including restaurants and dealerships.</div>
                </div>
                <div class="ga-objective-card" onclick="selectObjective('none', this)">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">settings</span>
                    </div>
                    <div class="ga-objective-card-title">Create a campaign without guidance</div>
                    <div class="ga-objective-card-desc">You'll choose a campaign next.</div>
                </div>
            </div>
            <div id="conversion-goals-section" style="display: none; margin-top: 32px; padding: 24px; background: var(--ga-surface); border-radius: 8px; border: 1px solid var(--ga-border);">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 8px;" id="conversion-goals-title"></h3>
                <p style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 16px;">Conversion goals labeled as account default will use data from all of your campaigns to improve your bid strategy and campaign performance, even if they don't seem directly related to <span id="conversion-goals-objective"></span>.</p>
                <div class="ga-conversion-goals-table">
                    <div class="ga-conversion-goals-header">
                        <div style="flex: 1;">Conversion Goals</div>
                        <div style="flex: 1;">Conversion Source</div>
                        <div style="flex: 1;">Conversion Actions</div>
                        <div style="width: 40px;"></div>
                    </div>
                    <div class="ga-conversion-goals-row" onmouseenter="showConversionGoalMenu(event, 'add-to-cart')" onmouseleave="hideConversionGoalMenu(event, 'add-to-cart')">
                        <div style="flex: 1;">Add to cart (account default)</div>
                        <div style="flex: 1;">Website</div>
                        <div style="flex: 1; display: flex; align-items: center; gap: 4px;">
                            <span class="material-icons" style="font-size: 16px; color: #f29900;">warning</span>
                            1 action
                        </div>
                        <div style="width: 40px; text-align: center; position: relative;">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer;">more_vert</span>
                            <div class="ga-conversion-goals-dropdown" id="dropdown-add-to-cart" onmouseenter="showConversionGoalMenu(event, 'add-to-cart')" onmouseleave="hideConversionGoalMenu(event, 'add-to-cart')">
                                <div class="ga-dd-item remove" onclick="removeConversionGoal('Add to cart', event)">
                                    <span class="material-icons" style="font-size: 18px;">delete</span>
                                    <span>Remove 'Add to cart' goal</span>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="ga-conversion-goals-row" onmouseenter="showConversionGoalMenu(event, 'begin-checkout')" onmouseleave="hideConversionGoalMenu(event, 'begin-checkout')">
                        <div style="flex: 1;">Begin checkout (account default)</div>
                        <div style="flex: 1;">Website</div>
                        <div style="flex: 1; display: flex; align-items: center; gap: 4px;">
                            <span class="material-icons" style="font-size: 16px; color: #f29900;">warning</span>
                            1 action
                        </div>
                        <div style="width: 40px; text-align: center; position: relative;">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer;">more_vert</span>
                            <div class="ga-conversion-goals-dropdown" id="dropdown-begin-checkout" onmouseenter="showConversionGoalMenu(event, 'begin-checkout')" onmouseleave="hideConversionGoalMenu(event, 'begin-checkout')">
                                <div class="ga-dd-item remove" onclick="removeConversionGoal('Begin checkout', event)">
                                    <span class="material-icons" style="font-size: 18px;">delete</span>
                                    <span>Remove 'Begin checkout' goal</span>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="ga-conversion-goals-row" onmouseenter="showConversionGoalMenu(event, 'page-views')" onmouseleave="hideConversionGoalMenu(event, 'page-views')">
                        <div style="flex: 1;">Page views (account default)</div>
                        <div style="flex: 1;">Website</div>
                        <div style="flex: 1;">1 action</div>
                        <div style="width: 40px; text-align: center; position: relative;">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer;">more_vert</span>
                            <div class="ga-conversion-goals-dropdown" id="dropdown-page-views" onmouseenter="showConversionGoalMenu(event, 'page-views')" onmouseleave="hideConversionGoalMenu(event, 'page-views')">
                                <div class="ga-dd-item remove" onclick="removeConversionGoal('Page views', event)">
                                    <span class="material-icons" style="font-size: 18px;">delete</span>
                                    <span>Remove 'Page views' goal</span>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="ga-conversion-goals-row" onmouseenter="showConversionGoalMenu(event, 'purchases')" onmouseleave="hideConversionGoalMenu(event, 'purchases')">
                        <div style="flex: 1;">Purchases (account default)</div>
                        <div style="flex: 1;">Website</div>
                        <div style="flex: 1; display: flex; align-items: center; gap: 4px;">
                            <span class="material-icons" style="font-size: 16px; color: #f29900;">warning</span>
                            1 action
                        </div>
                        <div style="width: 40px; text-align: center; position: relative;">
                            <span class="material-icons" style="font-size: 18px; color: var(--ga-text-muted); cursor: pointer;">more_vert</span>
                            <div class="ga-conversion-goals-dropdown" id="dropdown-purchases" onmouseenter="showConversionGoalMenu(event, 'purchases')" onmouseleave="hideConversionGoalMenu(event, 'purchases')">
                                <div class="ga-dd-item remove" onclick="removeConversionGoal('Purchases', event)">
                                    <span class="material-icons" style="font-size: 18px;">delete</span>
                                    <span>Remove 'Purchases' goal</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="closeNewCampaignModal(event); return false;">Cancel</button>
                <button class="ga-btn-primary" id="continue-objective-btn" onclick="continueFromObjective()" disabled>Continue</button>
            </div>
        `;
    }
    
    function selectObjective(objective, card) {
        document.querySelectorAll('.ga-objective-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        campaignWizardState.objective = objective;
        
        // Show conversion goals for specific objectives
        const conversionSection = document.getElementById('conversion-goals-section');
        const continueBtn = document.getElementById('continue-objective-btn');
        
        if (continueBtn) continueBtn.disabled = false;
        
        if (conversionSection && ['sales', 'leads', 'traffic'].includes(objective)) {
            const objectiveNames = {
                'sales': 'Sales',
                'leads': 'Leads',
                'traffic': 'Website traffic'
            };
            document.getElementById('conversion-goals-title').textContent = `Use these conversion goals to improve ${objectiveNames[objective]}`;
            document.getElementById('conversion-goals-objective').textContent = objectiveNames[objective];
            conversionSection.style.display = 'block';
        } else if (conversionSection) {
            conversionSection.style.display = 'none';
        }
    }
    
    function continueFromObjective() {
        if (!campaignWizardState.objective) return;
        
        if (campaignWizardState.objective === 'app') {
            showAppCampaignType();
        } else if (campaignWizardState.objective === 'none') {
            showCampaignTypeSelection();
        } else if (campaignWizardState.objective === 'awareness') {
            showAwarenessGoalSelection();
        } else if (campaignWizardState.objective === 'local') {
            showLocalCampaignType();
        } else {
            // For sales, leads, traffic - show campaign type selection
            showCampaignTypeSelection();
        }
    }
    
    // Step 2: Campaign Type Selection (for "Create a campaign without guidance")
    function showCampaignTypeSelection() {
        campaignWizardState.step = 'campaign-type';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Select a campaign type</h2>
            <div class="ga-campaign-type-grid">
                <div class="ga-campaign-type-card" onclick="selectCampaignType('search', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">search</span>
                    </div>
                    <div class="ga-campaign-type-title">Search</div>
                    <div class="ga-campaign-type-desc">Drive action on Google Search with text ads</div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('performance', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">show_chart</span>
                    </div>
                    <div class="ga-campaign-type-title">Performance Max</div>
                    <div class="ga-campaign-type-desc">Reach the right people wherever they're browsing with ads on Google Search, YouTube, Display, and more <a href="#" style="color: var(--ga-blue); text-decoration: none;">See how it works</a></div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('demand', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">campaign</span>
                    </div>
                    <div class="ga-campaign-type-title">Demand Gen</div>
                    <div class="ga-campaign-type-desc">Drive demand and conversions on YouTube, Google Display Network, and more with image and video ads</div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('display', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">view_module</span>
                    </div>
                    <div class="ga-campaign-type-title">Display</div>
                    <div class="ga-campaign-type-desc">Reach potential customers across 3 million sites and apps with your creative</div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('shopping', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">shopping_cart</span>
                    </div>
                    <div class="ga-campaign-type-title">Shopping</div>
                    <div class="ga-campaign-type-desc">Promote your products from Merchant Center on Google Search with Shopping ads</div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('video', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">play_circle</span>
                    </div>
                    <div class="ga-campaign-type-title">Video</div>
                    <div class="ga-campaign-type-desc">Drive action on YouTube with your video ads</div>
                </div>
                <div class="ga-campaign-type-card" onclick="selectCampaignType('app', this)">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">phone_android</span>
                    </div>
                    <div class="ga-campaign-type-title">App</div>
                    <div class="ga-campaign-type-desc">Promote your Android or iOS app on Google Search, Play, YouTube and partner sites with app ads</div>
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignObjective()">Back</button>
                <button class="ga-btn-primary" id="continue-type-btn" onclick="continueFromCampaignType()" disabled>Continue</button>
            </div>
        `;
    }
    
    function selectCampaignType(type, card) {
        document.querySelectorAll('.ga-campaign-type-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        campaignWizardState.campaignType = type;
        const continueBtn = document.getElementById('continue-type-btn');
        if (continueBtn) continueBtn.disabled = false;
    }
    
    function continueFromCampaignType() {
        if (!campaignWizardState.campaignType) return;
        
        if (campaignWizardState.campaignType === 'app') {
            showAppCampaignSubtype();
        } else if (campaignWizardState.campaignType === 'performance') {
            showPerformanceMaxSettings();
        } else {
            showCampaignNameStep();
        }
    }
    
    // Step 3: App Campaign Subtype
    function showAppCampaignSubtype() {
        campaignWizardState.step = 'app-subtype';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <div style="padding: 16px; background: #e8f0fe; border-radius: 8px; margin-bottom: 24px; border: 1px solid #1a73e8;">
                <div style="font-size: 14px; color: var(--ga-text);">Promote your Android or iOS app on Google Search, Play, YouTube and partner sites with app ads</div>
            </div>
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 8px;">Select a campaign subtype</h2>
            <a href="#" style="color: var(--ga-blue); text-decoration: none; font-size: 14px; margin-bottom: 24px; display: inline-block;">Learn more</a>
            <div style="margin-top: 24px;">
                <div class="ga-radio-option" onclick="selectAppSubtype('installs', this)">
                    <input type="radio" name="app-subtype" value="installs" id="subtype-installs">
                    <label for="subtype-installs" style="flex: 1; cursor: pointer;">
                        <div style="font-weight: 500; margin-bottom: 4px;">App installs</div>
                        <div style="font-size: 13px; color: var(--ga-text-muted);">Get new people to install your app</div>
                    </label>
                </div>
                <div class="ga-radio-option" onclick="selectAppSubtype('engagement', this)">
                    <input type="radio" name="app-subtype" value="engagement" id="subtype-engagement">
                    <label for="subtype-engagement" style="flex: 1; cursor: pointer;">
                        <div style="font-weight: 500; margin-bottom: 4px;">App engagement</div>
                        <div style="font-size: 13px; color: var(--ga-text-muted);">Get existing users to take actions in your app (Minimum 50K installs required)</div>
                    </label>
                </div>
                <div class="ga-radio-option" onclick="selectAppSubtype('preregistration', this)">
                    <input type="radio" name="app-subtype" value="preregistration" id="subtype-preregistration">
                    <label for="subtype-preregistration" style="flex: 1; cursor: pointer;">
                        <div style="font-weight: 500; margin-bottom: 4px;">App pre-registration (Android only)</div>
                        <div style="font-size: 13px; color: var(--ga-text-muted);">Get new users to pre-register for your app before launch</div>
                    </label>
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="campaignWizardState.objective === 'app' ? showAppCampaignType() : showCampaignTypeSelection()">Back</button>
                <button class="ga-btn-primary" id="continue-subtype-btn" onclick="continueFromAppSubtype()" disabled>Continue</button>
            </div>
        `;
    }
    
    function selectAppSubtype(subtype, element) {
        document.querySelectorAll('.ga-radio-option input[type="radio"]').forEach(r => r.checked = false);
        element.querySelector('input[type="radio"]').checked = true;
        campaignWizardState.campaignSubtype = subtype;
        const continueBtn = document.getElementById('continue-subtype-btn');
        if (continueBtn) continueBtn.disabled = false;
    }
    
    function continueFromAppSubtype() {
        if (!campaignWizardState.campaignSubtype) return;
        showAppPlatformSelection();
    }
    
    // Step 4: App Platform Selection
    function showAppPlatformSelection() {
        campaignWizardState.step = 'app-platform';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Select a campaign type</h2>
            <div class="ga-campaign-type-grid" style="grid-template-columns: 1fr;">
                <div class="ga-campaign-type-card selected">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">phone_android</span>
                    </div>
                    <div class="ga-campaign-type-title">App</div>
                    <div class="ga-campaign-type-desc">Promote your Android or iOS app on Google Search, Play, YouTube and partner sites with app ads</div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Select a campaign subtype</h3>
                <a href="#" style="color: var(--ga-blue); text-decoration: none; font-size: 14px; margin-bottom: 16px; display: inline-block;">Learn more</a>
                <div style="margin-top: 16px;">
                    <div class="ga-radio-option" onclick="selectAppSubtype('installs', this)">
                        <input type="radio" name="app-subtype" value="installs" id="subtype-installs-2" checked>
                        <label for="subtype-installs-2" style="flex: 1; cursor: pointer;">
                            <div style="font-weight: 500; margin-bottom: 4px;">App installs</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted);">Get new people to install your app</div>
                        </label>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Select your mobile app's platform</h3>
                <div style="margin-top: 16px;">
                    <div class="ga-radio-option" onclick="selectAppPlatform('android', this)">
                        <input type="radio" name="app-platform" value="android" id="platform-android">
                        <label for="platform-android" style="flex: 1; cursor: pointer; font-weight: 500;">Android</label>
                    </div>
                    <div class="ga-radio-option" onclick="selectAppPlatform('ios', this)">
                        <input type="radio" name="app-platform" value="ios" id="platform-ios">
                        <label for="platform-ios" style="flex: 1; cursor: pointer; font-weight: 500;">iOS</label>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Look up your app</h3>
                <div class="ga-form-field">
                    <div style="position: relative;">
                        <span class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ga-text-muted); pointer-events: none;">search</span>
                        <input type="text" class="ga-form-input" id="app-lookup-input" placeholder="Enter the app name, package name, publisher, or Play Store URL" style="padding-left: 40px;" oninput="campaignWizardState.appLookup = this.value">
                    </div>
                </div>
                <div style="font-size: 13px; color: var(--ga-text-muted); margin-top: 8px;">
                    If you cannot find your app, please see <a href="#" style="color: var(--ga-blue);">these steps</a>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Campaign name</h3>
                <div class="ga-form-field">
                    <input type="text" class="ga-form-input" id="app-campaign-name-input" placeholder="App promotion-App-1" value="App promotion-App-1" oninput="campaignWizardState.campaignName = this.value">
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showAppCampaignSubtype()">Back</button>
                <button class="ga-btn-primary" onclick="continueFromAppPlatform()">Continue</button>
            </div>
        `;
        campaignWizardState.campaignSubtype = 'installs';
    }
    
    function selectAppPlatform(platform, element) {
        document.querySelectorAll('.ga-radio-option input[name="app-platform"]').forEach(r => r.checked = false);
        element.querySelector('input[type="radio"]').checked = true;
        campaignWizardState.platform = platform;
    }
    
    function continueFromAppPlatform() {
        const nameInput = document.getElementById('app-campaign-name-input');
        if (nameInput) campaignWizardState.campaignName = nameInput.value || 'App promotion-App-1';
        
        alert('Campaign creation flow completed! In a real implementation, this would create the campaign.');
        closeNewCampaignModal();
    }
    
    // App Campaign Type Selection (when App promotion objective is selected)
    function showAppCampaignType() {
        campaignWizardState.step = 'app-campaign-type';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Select a campaign type</h2>
            <div class="ga-campaign-type-grid" style="grid-template-columns: 1fr;">
                <div class="ga-campaign-type-card selected">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">phone_android</span>
                    </div>
                    <div class="ga-campaign-type-title">App</div>
                    <div class="ga-campaign-type-desc">Promote your Android or iOS app on Google Search, Play, YouTube and partner sites with app ads</div>
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignObjective()">Back</button>
                <button class="ga-btn-primary" onclick="showAppCampaignSubtype()">Continue</button>
            </div>
        `;
        campaignWizardState.campaignType = 'app';
    }
    
    // Awareness Goal Selection
    function showAwarenessGoalSelection() {
        campaignWizardState.step = 'awareness-goal';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 8px;">What's your campaign objective?</h2>
            <p style="font-size: 14px; color: var(--ga-text-muted); margin-bottom: 24px;">Choose your objective.</p>
            <div class="ga-objective-grid" style="grid-template-columns: repeat(3, 1fr);">
                <div class="ga-objective-card selected">
                    <div class="ga-objective-card-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">campaign</span>
                    </div>
                    <div class="ga-objective-card-title">Awareness and consideration</div>
                    <div class="ga-objective-card-desc">Reach a broad audience and build interest in your products or brand.</div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Select how you want to buy ads</h3>
                <div style="margin-top: 16px;">
                    <div class="ga-radio-option" onclick="selectAuctionType('auction', this)">
                        <input type="radio" name="auction-type" value="auction" id="auction-auction" checked>
                        <label for="auction-auction" style="flex: 1; cursor: pointer;">
                            <div style="font-weight: 500; margin-bottom: 4px;">Auction</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted);">Buy cost-effective ads by bidding in the Google Ads auction.</div>
                        </label>
                    </div>
                    <div class="ga-radio-option" onclick="selectAuctionType('reservation', this)">
                        <input type="radio" name="auction-type" value="reservation" id="auction-reservation">
                        <label for="auction-reservation" style="flex: 1; cursor: pointer;">
                            <div style="font-weight: 500; margin-bottom: 4px;">Reservation</div>
                            <div style="font-size: 13px; color: var(--ga-text-muted);">Buy a targeted number of impressions at a fixed CPM. Includes YouTube Select lineups and Masthead. <a href="#" style="color: var(--ga-blue);">Learn more</a></div>
                        </label>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Choose an awareness and consideration goal</h3>
                <p style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 16px;">Different campaigns are optimized for different goals. Select the goal that's most important for the success of your campaign.</p>
                <div style="margin-top: 16px;">
                    <div class="ga-radio-option" onclick="selectAwarenessGoal('reach', this)">
                        <input type="radio" name="awareness-goal" value="reach" id="goal-reach">
                        <label for="goal-reach" style="flex: 1; cursor: pointer; font-weight: 500;">Reach</label>
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-top: 4px; margin-left: 32px;">Reach the maximum number of people</div>
                    </div>
                    <div class="ga-radio-option" onclick="selectAwarenessGoal('video-views', this)">
                        <input type="radio" name="awareness-goal" value="video-views" id="goal-video-views">
                        <label for="goal-video-views" style="flex: 1; cursor: pointer; font-weight: 500;">Video views</label>
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-top: 4px; margin-left: 32px;">Get people to watch your video ads</div>
                    </div>
                    <div class="ga-radio-option" onclick="selectAwarenessGoal('youtube-engagement', this)">
                        <input type="radio" name="awareness-goal" value="youtube-engagement" id="goal-youtube">
                        <label for="goal-youtube" style="flex: 1; cursor: pointer; font-weight: 500;">YouTube subscriptions and engagements</label>
                        <div style="font-size: 13px; color: var(--ga-text-muted); margin-top: 4px; margin-left: 32px;">Get people to subscribe and engage with your YouTube channel</div>
                    </div>
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignObjective()">Back</button>
                <button class="ga-btn-primary" id="continue-awareness-btn" onclick="continueFromAwareness()" disabled>Continue</button>
            </div>
        `;
        campaignWizardState.auctionType = 'auction';
    }
    
    function selectAuctionType(type, element) {
        document.querySelectorAll('.ga-radio-option input[name="auction-type"]').forEach(r => r.checked = false);
        element.querySelector('input[type="radio"]').checked = true;
        campaignWizardState.auctionType = type;
    }
    
    function selectAwarenessGoal(goal, element) {
        document.querySelectorAll('.ga-radio-option input[name="awareness-goal"]').forEach(r => r.checked = false);
        element.querySelector('input[type="radio"]').checked = true;
        campaignWizardState.awarenessGoal = goal;
        const continueBtn = document.getElementById('continue-awareness-btn');
        if (continueBtn) continueBtn.disabled = false;
    }
    
    function continueFromAwareness() {
        if (!campaignWizardState.awarenessGoal) return;
        showCampaignTypeSelection();
    }
    
    // Local Campaign Type (Performance Max)
    function showLocalCampaignType() {
        campaignWizardState.step = 'local-campaign-type';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Select a campaign type</h2>
            <div class="ga-campaign-type-grid" style="grid-template-columns: 1fr;">
                <div class="ga-campaign-type-card selected">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">show_chart</span>
                    </div>
                    <div class="ga-campaign-type-title">Performance Max</div>
                    <div class="ga-campaign-type-desc">Reach the right people wherever they're browsing with ads on Google Search, YouTube, Display, and more <a href="#" style="color: var(--ga-blue); text-decoration: none;">See how it works</a></div>
                </div>
            </div>
            <div style="margin-top: 24px; padding: 16px; background: #e8f0fe; border-radius: 8px; border: 1px solid #1a73e8;">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <span class="material-icons" style="color: #1a73e8; font-size: 20px; flex-shrink: 0;">info</span>
                    <div style="font-size: 14px; color: var(--ga-text);">
                        Performance Max has replaced Local campaigns. Performance Max brings you the same optimization benefits, including store visits, call clicks, and directions to help you meet your offline goals. <a href="#" style="color: var(--ga-blue);">Learn more</a>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <div class="ga-form-field" style="border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 500;">Add products to this campaign</h3>
                        <span class="material-icons" style="color: var(--ga-text-muted); cursor: pointer;" onclick="toggleProductsSection()">expand_less</span>
                    </div>
                    <div id="products-section-content">
                        <label class="ga-checkbox-row">
                            <input type="checkbox" id="add-products-checkbox" onchange="campaignWizardState.addProducts = this.checked">
                            <span>Advertise products from a Merchant Center account</span>
                        </label>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 8px;">Where should people go after clicking your ads?</h3>
                <p style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 16px;">Think about the product or service you want to sell and enter the URL you want people to see after clicking your ads. This might be your homepage or a more specific page on your website.</p>
                <div class="ga-form-field">
                    <label class="ga-form-label">Final URL</label>
                    <div style="position: relative;">
                        <span class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ga-text-muted); pointer-events: none;">link</span>
                        <input type="url" class="ga-form-input" id="final-url-input" placeholder="https://example.com" style="padding-left: 40px;" oninput="campaignWizardState.finalUrl = this.value">
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Campaign name</h3>
                <div class="ga-form-field">
                    <input type="text" class="ga-form-input" id="local-campaign-name-input" placeholder="Local store visits and promotions-Performance M" value="Local store visits and promotions-Performance M" oninput="campaignWizardState.campaignName = this.value">
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignObjective()">Back</button>
                <button class="ga-btn-primary" onclick="continueFromLocalCampaign()">Continue</button>
            </div>
        `;
        campaignWizardState.campaignType = 'performance';
    }
    
    function toggleProductsSection() {
        const content = document.getElementById('products-section-content');
        const icon = event.target;
        if (content.style.display === 'none') {
            content.style.display = 'block';
            icon.textContent = 'expand_less';
        } else {
            content.style.display = 'none';
            icon.textContent = 'expand_more';
        }
    }
    
    function continueFromLocalCampaign() {
        const nameInput = document.getElementById('local-campaign-name-input');
        if (nameInput) campaignWizardState.campaignName = nameInput.value;
        const urlInput = document.getElementById('final-url-input');
        if (urlInput) campaignWizardState.finalUrl = urlInput.value;
        
        alert('Campaign creation flow completed! In a real implementation, this would create the campaign.');
        closeNewCampaignModal();
    }
    
    // Performance Max Settings
    function showPerformanceMaxSettings() {
        campaignWizardState.step = 'performance-max';
        const body = document.getElementById('new-campaign-body');
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Select a campaign type</h2>
            <div class="ga-campaign-type-grid" style="grid-template-columns: 1fr;">
                <div class="ga-campaign-type-card selected">
                    <div class="ga-campaign-type-icon">
                        <span class="material-icons" style="font-size: 40px; color: var(--ga-text-muted);">show_chart</span>
                    </div>
                    <div class="ga-campaign-type-title">Performance Max</div>
                    <div class="ga-campaign-type-desc">Reach the right people wherever they're browsing with ads on Google Search, YouTube, Display, and more <a href="#" style="color: var(--ga-blue); text-decoration: none;">See how it works</a></div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <div class="ga-form-field" style="border: 1px solid var(--ga-border); border-radius: 8px; padding: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 500;">Add products to this campaign</h3>
                        <span class="material-icons" style="color: var(--ga-text-muted); cursor: pointer;" onclick="toggleProductsSection()">expand_less</span>
                    </div>
                    <div id="products-section-content">
                        <label class="ga-checkbox-row">
                            <input type="checkbox" id="add-products-checkbox-2" onchange="campaignWizardState.addProducts = this.checked">
                            <span>Advertise products from a Merchant Center account</span>
                        </label>
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 8px;">Where should people go after clicking your ads?</h3>
                <p style="font-size: 13px; color: var(--ga-text-muted); margin-bottom: 16px;">Think about the product or service you want to sell and enter the URL you want people to see after clicking your ads. This might be your homepage or a more specific page on your website.</p>
                <div class="ga-form-field">
                    <label class="ga-form-label">Final URL</label>
                    <div style="position: relative;">
                        <span class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ga-text-muted); pointer-events: none;">link</span>
                        <input type="url" class="ga-form-input" id="final-url-input-2" placeholder="https://example.com" style="padding-left: 40px;" oninput="campaignWizardState.finalUrl = this.value">
                    </div>
                </div>
            </div>
            <div style="margin-top: 32px;">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 16px;">Campaign name</h3>
                <div class="ga-form-field">
                    <input type="text" class="ga-form-input" id="performance-campaign-name-input" placeholder="Performance Max-1" value="Performance Max-1" oninput="campaignWizardState.campaignName = this.value">
                </div>
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignTypeSelection()">Back</button>
                <button class="ga-btn-primary" onclick="continueFromPerformanceMax()">Continue</button>
            </div>
        `;
    }
    
    function continueFromPerformanceMax() {
        const nameInput = document.getElementById('performance-campaign-name-input');
        if (nameInput) campaignWizardState.campaignName = nameInput.value;
        const urlInput = document.getElementById('final-url-input-2');
        if (urlInput) campaignWizardState.finalUrl = urlInput.value;
        
        alert('Campaign creation flow completed! In a real implementation, this would create the campaign.');
        closeNewCampaignModal();
    }
    
    // Campaign Name Step (for other campaign types)
    function showCampaignNameStep() {
        campaignWizardState.step = 'campaign-name';
        const body = document.getElementById('new-campaign-body');
        const campaignTypeNames = {
            'search': 'Search',
            'display': 'Display',
            'video': 'Video',
            'shopping': 'Shopping',
            'demand': 'Demand Gen'
        };
        const typeName = campaignTypeNames[campaignWizardState.campaignType] || 'Campaign';
        const defaultName = `${campaignWizardState.objective ? campaignWizardState.objective.charAt(0).toUpperCase() + campaignWizardState.objective.slice(1) : typeName}-${typeName}-1`;
        
        body.innerHTML = `
            <h2 style="font-size: 24px; font-weight: 400; margin-bottom: 32px;">Campaign name</h2>
            <div class="ga-form-field">
                <input type="text" class="ga-form-input" id="campaign-name-input" placeholder="${defaultName}" value="${defaultName}" oninput="campaignWizardState.campaignName = this.value">
            </div>
            <div class="ga-modal-actions">
                <button class="ga-btn-secondary" onclick="showCampaignTypeSelection()">Back</button>
                <button class="ga-btn-primary" onclick="finishCampaignCreation()">Continue</button>
            </div>
        `;
    }
    
    function finishCampaignCreation() {
        const nameInput = document.getElementById('campaign-name-input');
        if (nameInput) campaignWizardState.campaignName = nameInput.value;
        
        alert('Campaign creation flow completed! In a real implementation, this would create the campaign with the following data:\n\n' + JSON.stringify(campaignWizardState, null, 2));
        closeNewCampaignModal();
    }

    // New Draft Modal
    // Draft Form Toggle
    function toggleDraftForm() {
        const formSection = document.getElementById('draft-form-section');
        const formContent = document.getElementById('draft-form-content');
        const toggleIcon = document.getElementById('draft-form-toggle-icon');
        
        if (formSection) {
            const isVisible = formSection.style.display !== 'none' && formSection.style.display !== '';
            
            if (isVisible) {
                // Collapse
                formSection.style.display = 'none';
            } else {
                // Expand
                formSection.style.display = 'block';
                if (toggleIcon) toggleIcon.textContent = 'expand_less';
                // Focus on first input
                const firstInput = formSection.querySelector('input, select, textarea');
                if (firstInput) {
                    setTimeout(() => firstInput.focus(), 100);
                }
            }
        }
    }
    
    function showNewDraftModal() {
        // Show the inline form instead of modal
        toggleDraftForm();
    }
    function closeNewDraftModal() {
        document.getElementById('new-draft-modal').classList.remove('show');
    }
    function saveNewDraft() {
        // Save draft logic here
        closeNewDraftModal();
        alert('Draft saved successfully!');
    }
    
    // Save Filters as New Custom View Modal
    function showSaveFiltersModal() {
        // Close other modals
        closeCampaignSettingsModal();
        closeAdGroupModal();
        closeSimulateModal();

        const modal = document.getElementById('save-filters-modal');
        if (modal) {
            modal.style.removeProperty('display');
            modal.classList.add('show');
            // Count active filters
            const filterPills = document.querySelectorAll('.ga-filter-pill');
            const filterCount = filterPills.length;
            const countEl = document.getElementById('save-filters-count');
            if (countEl) countEl.textContent = filterCount;
            
            // Focus on input
            const input = document.getElementById('save-filters-view-name');
            if (input) {
                input.value = '';
                input.focus();
                // Update character count on input
                const updateCharCount = function() {
                    const countEl = document.getElementById('save-filters-char-count');
                    if (countEl) countEl.textContent = input.value.length;
                };
                input.removeEventListener('input', updateCharCount); // Remove old listener
                input.addEventListener('input', updateCharCount);
                updateCharCount(); // Initial count
            }
        }
    }
    
    function closeSaveFiltersModal() {
        const modal = document.getElementById('save-filters-modal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.removeProperty('display');
        }
    }
    
    function saveFiltersAsView() {
        const viewName = document.getElementById('save-filters-view-name');
        const makeDefault = document.getElementById('save-filters-default');
        
        if (!viewName || !viewName.value.trim()) {
            alert('Please enter a view name');
            return;
        }
        
        // Save logic here
        console.log('Saving view:', {
            name: viewName.value,
            default: makeDefault ? makeDefault.checked : false
        });
        
        // Close modal
        closeSaveFiltersModal();
        
        // Optionally show success message
        // alert('View saved successfully!');
    }
    
    // Close draft form (used by Cancel button)
    function closeDraftForm() {
        const formSection = document.getElementById('draft-form-section');
        const buttonSection = document.getElementById('add-draft-button-section');
        
        if (formSection && buttonSection) {
            // Clear form fields
            const campaignSelect = document.getElementById('draft-campaign-select');
            const draftName = document.getElementById('draft-name');
            const draftDescription = document.getElementById('draft-description');
            const charCounter = document.getElementById('draft-char-counter');
            
            if (campaignSelect) campaignSelect.selectedIndex = 0;
            if (draftName) draftName.value = '';
            if (draftDescription) {
                draftDescription.value = '';
                if (charCounter) charCounter.textContent = '0/2048';
            }
            
            // Hide form and show button
            formSection.style.display = 'none';
            buttonSection.style.display = 'flex';
        }
    }
    
    // Save draft (used by Save draft button)
    function saveDraft() {
        const campaignSelect = document.getElementById('draft-campaign-select');
        const draftName = document.getElementById('draft-name');
        const draftDescription = document.getElementById('draft-description');
        
        // Basic validation
        if (!campaignSelect || !campaignSelect.value) {
            alert('Please select a campaign');
            return;
        }
        
        if (!draftName || !draftName.value.trim()) {
            alert('Please enter a draft name');
            return;
        }
        
        // Save draft logic here (you can add API call or data storage)
        console.log('Saving draft:', {
            campaign: campaignSelect.value,
            draftName: draftName.value,
            description: draftDescription ? draftDescription.value : ''
        });
        
        // Close the form after saving
        closeDraftForm();
        
        // Show success message
        alert('Draft saved successfully!');
        
        // Optionally show success message
        // alert('Draft saved successfully!');
    }
    
    function clearDraftForm() {
        const nameInput = document.getElementById('draft-name-input');
        const descriptionTextarea = document.getElementById('draft-description-textarea');
        const campaignSelect = document.getElementById('draft-campaign-select');
        
        if (nameInput) nameInput.value = '';
        if (descriptionTextarea) {
            descriptionTextarea.value = '';
            updateDraftCharCount();
        }
        if (campaignSelect) campaignSelect.selectedIndex = 0;
        
        // Also clear modal form if it exists
        document.querySelectorAll('#new-draft-modal input, #new-draft-modal textarea, #new-draft-modal select').forEach(el => {
            if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            } else {
                el.value = '';
            }
        });
        
        // Close the form after clearing
        toggleDraftForm();
    }
    function saveDraftFromView() {
        const draftName = document.getElementById('draft-name-input');
        if (!draftName || !draftName.value.trim()) {
            alert('Please enter a draft name');
            return;
        }
        alert('Draft saved successfully!');
        clearDraftForm();
        toggleDraftForm(); // Collapse form after saving
    }
    function updateDraftCharCount() {
        const textarea = document.getElementById('draft-description-textarea');
        const charCount = document.getElementById('draft-char-count');
        if (textarea && charCount) {
            const count = textarea.value.length;
            charCount.textContent = count + '/2048';
        }
    }

    // Date Picker Calendar Functionality
    (function() {
        let currentMonth1 = new Date();
        let currentMonth2 = new Date();
        currentMonth2.setMonth(currentMonth2.getMonth() + 1);
        
        let selectedStartDate = null;
        let selectedEndDate = null;
        let isSelectingStart = true;
        let dateRangeDisplay = document.querySelector('.ga-date-range span');
        
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                           'July', 'August', 'September', 'October', 'November', 'December'];
        const dayNames = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        
        function formatDate(date) {
            if (!date) return '';
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const year = date.getFullYear();
            return `${month}/${day}/${year}`;
        }
        
        function formatDisplayDate(date) {
            if (!date) return '';
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const year = date.getFullYear();
            return `${month}/${day}/${year}`;
        }
        
        function getDaysInMonth(year, month) {
            return new Date(year, month + 1, 0).getDate();
        }
        
        function getFirstDayOfMonth(year, month) {
            return new Date(year, month, 1).getDay();
        }
        
        function renderCalendar(calendarId, month, year) {
            const grid = document.getElementById(calendarId);
            const monthYear = grid.closest('.ga-calendar').querySelector('.ga-cal-month-year');
            
            if (!grid) return;
            
            monthYear.textContent = `${monthNames[month]} ${year}`;
            
            // Clear grid
            grid.innerHTML = '';
            
            // Add day headers
            dayNames.forEach(day => {
                const header = document.createElement('div');
                header.textContent = day;
                header.style.fontWeight = '500';
                grid.appendChild(header);
            });
            
            const daysInMonth = getDaysInMonth(year, month);
            const firstDay = getFirstDayOfMonth(year, month);
            
            // Add empty cells for days before month starts
            for (let i = 0; i < firstDay; i++) {
                const empty = document.createElement('div');
                empty.className = 'ga-cal-day';
                grid.appendChild(empty);
            }
            
            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayEl = document.createElement('div');
                dayEl.className = 'ga-cal-day';
                dayEl.textContent = day;
                dayEl.dataset.date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                
                const currentDate = new Date(year, month, day);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                // Check if date is selected
                if (selectedStartDate && isSameDate(currentDate, selectedStartDate)) {
                    dayEl.classList.add('selected');
                }
                if (selectedEndDate && isSameDate(currentDate, selectedEndDate)) {
                    dayEl.classList.add('selected');
                }
                
                // Check if date is in range
                if (selectedStartDate && selectedEndDate) {
                    if (currentDate >= selectedStartDate && currentDate <= selectedEndDate) {
                        dayEl.classList.add('range');
                    }
                }
                
                // Disable future dates
                if (currentDate > today) {
                    dayEl.style.opacity = '0.3';
                    dayEl.style.cursor = 'not-allowed';
                } else {
                    dayEl.addEventListener('click', () => handleDateClick(currentDate));
                }
                
                grid.appendChild(dayEl);
            }
        }
        
        function isSameDate(date1, date2) {
            return date1.getFullYear() === date2.getFullYear() &&
                   date1.getMonth() === date2.getMonth() &&
                   date1.getDate() === date2.getDate();
        }
        
        function handleDateClick(date) {
            if (!selectedStartDate || (selectedStartDate && selectedEndDate)) {
                // Start new selection
                selectedStartDate = new Date(date);
                selectedEndDate = null;
                isSelectingStart = false;
            } else {
                // Select end date
                if (date < selectedStartDate) {
                    // Swap if end is before start
                    selectedEndDate = new Date(selectedStartDate);
                    selectedStartDate = new Date(date);
                } else {
                    selectedEndDate = new Date(date);
                }
            }
            
            updateDateDisplay();
            renderCalendars();
        }
        
        function updateDateDisplay() {
            const startDisplay = document.getElementById('dp-start-date');
            const endDisplay = document.getElementById('dp-end-date');
            
            if (startDisplay) {
                startDisplay.textContent = selectedStartDate ? formatDisplayDate(selectedStartDate) : '';
            }
            if (endDisplay) {
                endDisplay.textContent = selectedEndDate ? formatDisplayDate(selectedEndDate) : '';
            }
        }
        
        function renderCalendars() {
            renderCalendar('cal-grid-1', currentMonth1.getMonth(), currentMonth1.getFullYear());
            renderCalendar('cal-grid-2', currentMonth2.getMonth(), currentMonth2.getFullYear());
        }
        
        function setQuickRange(range) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            let start, end;
            
            switch(range) {
                case 'today':
                    start = new Date(today);
                    end = new Date(today);
                    break;
                case 'yesterday':
                    start = new Date(today);
                    start.setDate(start.getDate() - 1);
                    end = new Date(start);
                    break;
                case 'this-week':
                    const dayOfWeek = today.getDay();
                    start = new Date(today);
                    start.setDate(today.getDate() - dayOfWeek);
                    end = new Date(today);
                    break;
                case 'last-7':
                    start = new Date(today);
                    start.setDate(start.getDate() - 6);
                    end = new Date(today);
                    break;
                case 'last-week':
                    const lastWeekEnd = new Date(today);
                    lastWeekEnd.setDate(today.getDate() - today.getDay() - 1);
                    start = new Date(lastWeekEnd);
                    start.setDate(start.getDate() - 6);
                    end = new Date(lastWeekEnd);
                    break;
                case 'last-14':
                    start = new Date(today);
                    start.setDate(start.getDate() - 13);
                    end = new Date(today);
                    break;
                case 'this-month':
                    start = new Date(today.getFullYear(), today.getMonth(), 1);
                    end = new Date(today);
                    break;
                case 'last-30':
                    start = new Date(today);
                    start.setDate(start.getDate() - 29);
                    end = new Date(today);
                    break;
                case 'last-month':
                    start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    end = new Date(today.getFullYear(), today.getMonth(), 0);
                    break;
                case 'all-time':
                    start = new Date(2020, 0, 1);
                    end = new Date(today);
                    break;
                default:
                    return;
            }
            
            selectedStartDate = start;
            selectedEndDate = end;
            updateDateDisplay();
            renderCalendars();
            
            // Update active sidebar item
            document.querySelectorAll('.ga-dp-item').forEach(item => {
                item.classList.remove('active');
                if (item.dataset.range === range) {
                    item.classList.add('active');
                }
            });
        }
        
        // Initialize calendars
        document.addEventListener('DOMContentLoaded', function() {
            // Set default dates (Dec 12-13, 2025)
            selectedStartDate = new Date(2025, 11, 12);
            selectedEndDate = new Date(2025, 11, 13);
            currentMonth1 = new Date(2025, 10, 1); // November 2025
            currentMonth2 = new Date(2025, 11, 1); // December 2025
            
            renderCalendars();
            updateDateDisplay();
            
            // Month navigation
            document.querySelectorAll('.ga-cal-prev').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentMonth1.setMonth(currentMonth1.getMonth() - 1);
                    currentMonth2.setMonth(currentMonth2.getMonth() - 1);
                    renderCalendars();
                });
            });
            
            document.querySelectorAll('.ga-cal-next').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentMonth1.setMonth(currentMonth1.getMonth() + 1);
                    currentMonth2.setMonth(currentMonth2.getMonth() + 1);
                    renderCalendars();
                });
            });
            
            // Quick range selection
            document.querySelectorAll('.ga-dp-item').forEach(item => {
                item.addEventListener('click', function() {
                    const range = this.dataset.range;
                    if (range) {
                        setQuickRange(range);
                    }
                });
            });
            
            // Apply button
            const applyBtn = document.querySelector('.ga-dp-apply');
            if (applyBtn) {
                applyBtn.addEventListener('click', function() {
                    if (selectedStartDate && selectedEndDate) {
                        const startStr = formatDate(selectedStartDate);
                        const endStr = formatDate(selectedEndDate);
                        const monthNamesShort = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                                                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                        const displayText = `${monthNamesShort[selectedStartDate.getMonth()]} ${selectedStartDate.getDate()} - ${selectedEndDate.getDate()}, ${selectedEndDate.getFullYear()}`;
                        
                        if (dateRangeDisplay) {
                            dateRangeDisplay.textContent = displayText;
                        }
                        
                        // Close dropdown
                        const dropdown = document.getElementById('dropdown-datepicker');
                        if (dropdown) {
                            dropdown.classList.remove('show');
                        }
                    }
                });
            }
            
            // Cancel button
            const cancelBtn = document.querySelector('.ga-dp-cancel');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    const dropdown = document.getElementById('dropdown-datepicker');
                    if (dropdown) {
                        dropdown.classList.remove('show');
                    }
                });
            }
            
            // Compare toggle
            const compareToggle = document.querySelector('.ga-compare-toggle');
            if (compareToggle) {
                compareToggle.addEventListener('click', function() {
                    if (this.textContent === 'toggle_off') {
                        this.textContent = 'toggle_on';
                        this.style.color = 'var(--ga-blue)';
                    } else {
                        this.textContent = 'toggle_off';
                        this.style.color = '#bdc1c6';
                    }
                });
            }
        });
    })();
    function selectNavView(viewName, element) {
        // Update the trigger label
        const trigger = document.querySelector('.ga-nav-dropdown-trigger[onclick*="dropdown-view"] .ga-nav-value');
        if (trigger) {
            // Keep the icon
            const icon = trigger.querySelector('.material-icons-outlined') || trigger.querySelector('.material-icons');
            const arrow = trigger.querySelector('.material-icons:last-child');
            
            // Reconstruct content
            trigger.innerHTML = '';
            if (icon) trigger.appendChild(icon);
            trigger.appendChild(document.createTextNode(' ' + viewName + ' '));
            if (arrow) trigger.appendChild(arrow);
        }

        // Update selected state
        const items = document.querySelectorAll('#dropdown-view .ga-dd-item');
        items.forEach(item => item.classList.remove('selected'));
        if (element) element.classList.add('selected');

        // Close dropdown
        const dropdown = document.getElementById('dropdown-view');
        if (dropdown) dropdown.classList.remove('show');
    }

    function selectNavCampaign(campaignName, element) {
        // Update the trigger label
        const trigger = document.querySelector('.ga-nav-dropdown-trigger[onclick*="dropdown-campaign"] .ga-nav-value');
        if (trigger) {
            const arrow = trigger.querySelector('.material-icons:last-child');
            trigger.innerHTML = campaignName + ' ';
            if (arrow) trigger.appendChild(arrow);
        }

        // Update selected state
        const items = document.querySelectorAll('#dropdown-campaign .ga-campaign-item');
        items.forEach(item => item.classList.remove('selected')); // Assuming there is a selected style for campaign items
        // If not, we can add a checkmark or similar, but for now just close it

        // Close dropdown
        const dropdown = document.getElementById('dropdown-campaign');
        if (dropdown) dropdown.classList.remove('show');
    }
    
    // Campaign Settings Page Functions
    function openCampaignSettingsPage(campaignName) {
        // Hide settings table view
        const settingsView = document.getElementById('view-settings');
        if (settingsView) settingsView.style.display = 'none';
        
        // Show settings page view
        const settingsPage = document.getElementById('view-campaign-settings-page');
        if (settingsPage) {
            settingsPage.style.display = 'block';
            
            // Update campaign name and info
            const nameEl = document.getElementById('settings-page-campaign-name');
            const infoEl = document.getElementById('settings-page-campaign-info');
            const formNameEl = document.getElementById('settings-form-campaign-name');
            
            if (nameEl) nameEl.textContent = campaignName;
            if (formNameEl) {
                formNameEl.value = campaignName;
                updateCharCount();
            }
            
            // Get campaign data if available
            const data = campaignData[campaignName] || {};
            if (infoEl) {
                const status = data.status || 'Eligible';
                const type = data.type || 'Video';
                const optScore = data.optScore || '-';
                infoEl.textContent = `Status: ${status} | Type: ${type} | Optimization score: ${optScore}`;
            }
        }
    }
    
    function goBackToSettingsTable() {
        // Hide settings page
        const settingsPage = document.getElementById('view-campaign-settings-page');
        if (settingsPage) settingsPage.style.display = 'none';
        
        // Show settings table
        const settingsView = document.getElementById('view-settings');
        if (settingsView) settingsView.style.display = 'block';
    }
    
    function toggleAccordionItem(element) {
        const accordionItem = element.closest('.ga-settings-accordion-item');
        const content = accordionItem.querySelector('.ga-accordion-content');
        const icon = element.querySelector('.material-icons');
        
        if (content) {
            const isExpanded = content.style.display !== 'none';
            if (isExpanded) {
                content.style.display = 'none';
                if (icon) icon.style.transform = 'rotate(0deg)';
            } else {
                content.style.display = 'block';
                if (icon) icon.style.transform = 'rotate(180deg)';
            }
        }
    }
    
    function saveCampaignSettings() {
        const campaignName = document.getElementById('settings-form-campaign-name')?.value;
        if (!campaignName) {
            alert('Please enter a campaign name');
            return;
        }
        
        // Save logic here
        console.log('Saving campaign settings:', campaignName);
        alert('Campaign settings saved successfully!');
        goBackToSettingsTable();
    }
    
    function updateCharCount() {
        const input = document.getElementById('settings-form-campaign-name');
        const countEl = document.getElementById('settings-form-char-count');
        if (input && countEl) {
            input.addEventListener('input', function() {
                countEl.textContent = this.value.length;
            });
            countEl.textContent = input.value.length;
        }
    }
    
    function switchSettingsPageTab(tab, element) {
        // Remove active class from all tabs
        const tabs = element.parentElement.querySelectorAll('.ga-tab');
        tabs.forEach(t => {
            t.classList.remove('active');
            t.style.borderBottom = '2px solid transparent';
            t.style.color = '';
        });
        
        // Add active class to clicked tab
        element.classList.add('active');
        element.style.borderBottom = '2px solid var(--ga-blue)';
        element.style.color = 'var(--ga-blue)';
        
        // Handle tab switching logic here if needed
    }

    // ========== TOOLBAR BUTTONS FUNCTIONALITY ==========
    
    // Search Functionality
    let searchTimeout;
    let originalSearchTerm = '';
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('toolbar-search-input') || 
                           document.querySelector('#dropdown-search-toolbar .ga-search-header input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchTerm = this.value.toLowerCase().trim();
                originalSearchTerm = searchTerm;
                searchTimeout = setTimeout(() => {
                    filterCampaignsBySearch(searchTerm);
                    filterRecentCampaigns(searchTerm);
                }, 300);
            });

            // Clear search when input is cleared
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Escape' || this.value === '') {
                    this.value = '';
                    filterCampaignsBySearch('');
                    filterRecentCampaigns('');
                }
            });
        }

        // Character counter for draft description
        const draftDescription = document.getElementById('draft-description');
        const draftCharCounter = document.getElementById('draft-char-counter');
        if (draftDescription && draftCharCounter) {
            draftDescription.addEventListener('input', function() {
                const length = this.value.length;
                draftCharCounter.textContent = `${length}/2048`;
            });
        }

        // Make recent campaign items clickable
        document.querySelectorAll('#dropdown-search-toolbar .ga-nested-item').forEach(item => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', function() {
                const campaignName = this.getAttribute('data-campaign') || this.textContent.trim();
                const row = document.querySelector(`tr[data-campaign="${campaignName}"]`);
                if (row && typeof selectCampaign === 'function') {
                    selectCampaign(campaignName, row);
                    document.getElementById('dropdown-search-toolbar').classList.remove('show');
                    // Clear search
                    const searchInput = document.getElementById('toolbar-search-input');
                    if (searchInput) {
                        searchInput.value = '';
                        filterCampaignsBySearch('');
                    }
                }
            });
        });
    });

    function filterCampaignsBySearch(searchTerm) {
        const allRows = document.querySelectorAll('#campaigns-table tbody tr');
        const rows = Array.from(allRows).filter(r => 
            !r.classList.contains('ga-drafts-row') && 
            !r.classList.contains('ga-total-row')
        );
        let visibleCount = 0;
        
        rows.forEach(row => {
            const campaignName = row.getAttribute('data-campaign') || '';
            const campaignText = row.textContent.toLowerCase();
            
            if (!searchTerm || campaignName.toLowerCase().includes(searchTerm) || campaignText.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update pagination
        const totalRows = rows.length;
        const paginationInfo = document.getElementById('campaign-pagination-info');
        if (paginationInfo) {
            paginationInfo.textContent = `1-${visibleCount} of ${totalRows}`;
        }

        // Show message if no results
        if (visibleCount === 0 && searchTerm) {
            showSearchNoResults();
        }
    }

    function filterRecentCampaigns(searchTerm) {
        const recentItems = document.querySelectorAll('#dropdown-search-toolbar .ga-nested-item');
        recentItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (!searchTerm || text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function showSearchNoResults() {
        // Could add a "No results" message in the table
    }

    // Segment Functionality
    let currentSegment = null;
    document.addEventListener('DOMContentLoaded', function() {
        // Make segment items clickable
        document.querySelectorAll('#dropdown-segment .ga-nested-item').forEach(item => {
            if (!item.classList.contains('has-submenu')) {
                item.style.cursor = 'pointer';
                item.addEventListener('click', function() {
                    const segmentName = this.textContent.trim();
                    applySegment(segmentName, this);
                });
            }
        });

        // Make submenu items clickable
        document.querySelectorAll('#dropdown-segment .ga-submenu .ga-nested-item').forEach(item => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const segmentName = this.textContent.trim();
                const parentName = this.closest('.has-submenu').querySelector('.ga-nested-item').textContent.trim();
                applySegment(`${parentName} - ${segmentName}`, this);
            });
        });
    });

    function applySegment(segmentName, element) {
        currentSegment = segmentName;
        
        // Update button text to show active segment
        const segmentButton = document.querySelector('button[onclick*="dropdown-segment"]');
        if (segmentButton) {
            const icon = segmentButton.querySelector('.material-icons');
            const text = segmentButton.childNodes[segmentButton.childNodes.length - 1];
            if (text && text.nodeType === 3) {
                text.textContent = segmentName === 'None' ? 'Segment' : `Segment: ${segmentName}`;
            }
        }

        // Apply segmentation to table
        if (segmentName === 'None') {
            removeSegmentation();
        } else {
            applySegmentationToTable(segmentName);
        }

        // Close dropdown
        document.getElementById('dropdown-segment').classList.remove('show');
        
        // Show visual feedback
        showSegmentApplied(segmentName);
    }

    function applySegmentationToTable(segmentName) {
        const allRows = document.querySelectorAll('#campaigns-table tbody tr');
        const rows = Array.from(allRows).filter(r => 
            !r.classList.contains('ga-drafts-row') && 
            !r.classList.contains('ga-total-row')
        );
        
        // Group rows by segment criteria
        if (segmentName.includes('Device')) {
            groupByDevice(rows);
        } else if (segmentName.includes('Time') || segmentName.includes('Day') || segmentName.includes('Week') || segmentName.includes('Month')) {
            groupByTime(rows, segmentName);
        } else {
            // Default: just show all rows with segment indicator
            rows.forEach(row => {
                row.style.display = '';
                row.setAttribute('data-segment', segmentName);
            });
        }
    }

    function groupByDevice(rows) {
        const deviceGroups = {
            'Mobile': [],
            'Desktop': [],
            'Tablet': []
        };

        rows.forEach(row => {
            const devices = (row.getAttribute('data-device') || '').split(',').map(d => d.trim());
            devices.forEach(device => {
                if (deviceGroups[device]) {
                    deviceGroups[device].push(row);
                }
            });
        });

        // Add group headers and show rows
        let insertPoint = rows[0]?.parentElement;
        if (!insertPoint) return;

        // Clear existing segment headers
        document.querySelectorAll('.ga-segment-header').forEach(h => h.remove());

        Object.keys(deviceGroups).forEach(device => {
            if (deviceGroups[device].length > 0) {
                const header = document.createElement('tr');
                header.className = 'ga-segment-header';
                header.innerHTML = `<td colspan="12" style="background: var(--ga-surface-hover); padding: 12px 16px; font-weight: 600; color: var(--ga-text);">${device}: ${deviceGroups[device].length} campaigns</td>`;
                insertPoint.insertBefore(header, deviceGroups[device][0]);
                
                deviceGroups[device].forEach(row => {
                    row.style.display = '';
                    row.setAttribute('data-segment', device);
                });
            }
        });
    }

    function groupByTime(rows, segmentName) {
        // For demo, just show all rows with time segment indicator
        rows.forEach(row => {
            row.style.display = '';
            row.setAttribute('data-segment', segmentName);
        });
    }

    function removeSegmentation() {
        document.querySelectorAll('.ga-segment-header').forEach(h => h.remove());
        const allRows = document.querySelectorAll('#campaigns-table tbody tr');
        const rows = Array.from(allRows).filter(r => 
            !r.classList.contains('ga-drafts-row') && 
            !r.classList.contains('ga-total-row')
        );
        rows.forEach(row => {
            row.style.display = '';
            row.removeAttribute('data-segment');
        });
    }

    function showSegmentApplied(segmentName) {
        // Show a brief notification or visual indicator
        const button = document.querySelector('button[onclick*="dropdown-segment"]');
        if (button && segmentName !== 'None') {
            button.style.backgroundColor = 'var(--ga-focus)';
            setTimeout(() => {
                button.style.backgroundColor = '';
            }, 2000);
        }
    }

    // Filter Pill Close Handler
    document.addEventListener('DOMContentLoaded', function() {
        // Handle filter pill close icon clicks
        document.addEventListener('click', function(e) {
            const closeIcon = e.target.closest('.ga-filter-pill .close-icon');
            if (closeIcon) {
                // If the close icon already has an onclick handler, let it handle it
                if (closeIcon.hasAttribute('onclick')) {
                    return; // Let the onclick handler take precedence
                }
                
                const filterPill = closeIcon.closest('.ga-filter-pill');
                
                if (filterPill) {
                    e.stopPropagation();
                    e.preventDefault();
                    
                    // Try to get filter type from data attribute first
                    let filterType = filterPill.getAttribute('data-filter-type');
                    
                    // If not found, extract from pill text (fallback)
                    if (!filterType) {
                        const pillText = filterPill.textContent.trim();
                        
                        // Extract filter type from pill text
                        if (pillText.includes('Campaign status:')) {
                            filterType = 'Campaign status';
                        } else if (pillText.includes('Ad group status:')) {
                            filterType = 'Ad group status';
                        } else if (pillText.includes('Ad type:')) {
                            filterType = 'Ad type';
                        } else if (pillText.includes('Device:')) {
                            filterType = 'Device';
                        } else if (pillText.includes('Campaign label:')) {
                            filterType = 'Campaign label';
                        }
                    }
                    
                    // Use the global function if available
                    if (filterType && typeof window.removeFilterFromPill === 'function') {
                        window.removeFilterFromPill(closeIcon, e);
                        return;
                    }
                    
                    // Remove filter using jQuery filters.js (fallback)
                    if (typeof $ !== 'undefined' && filterType) {
                        // Trigger the remove-filter click on the corresponding pill in filters.js
                        const $filterPills = $('#filterPills');
                        if ($filterPills.length) {
                            $filterPills.find('.filter-pill').each(function() {
                                const $pill = $(this);
                                if ($pill.data('type') === filterType) {
                                    $pill.find('.remove-filter').trigger('click');
                                    return false; // break
                                }
                            });
                        } else {
                            // If filterPills doesn't exist, directly trigger filter removal
                            $(document).trigger('removeFilter', [filterType]);
                        }
                    }
                }
            }
        });
        
        // Listen for removeFilter event
        if (typeof $ !== 'undefined') {
            $(document).on('removeFilter', function(e, filterType) {
                // This will be handled by filters.js if it listens to this event
                // Otherwise, we'll handle it here as fallback
                console.log('Remove filter:', filterType);
            });
        }
    });

    // Columns Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const columnCheckboxes = document.querySelectorAll('#modal-modify-columns .ga-checkbox-row input[type="checkbox"]');
        const columnMap = {
            'Optimization score': 5,
            'Clicks': 8,
            'Avg. CPC': 10,
            'Bid strategy type': 6,
            'Conv. rate': 9,
            'Conversions': 8,
            'Cost / conv.': 11,
            'CTR': 9,
            'Conversion rate': 9,
            'Quality score': 5,
            'Search impression share': 7,
            'Campaign type': 6,
            'Bid strategy': 6,
            'Networks': 6
        };

        columnCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const label = this.closest('.ga-checkbox-row').textContent.trim();
                const colIndex = columnMap[label] || findColumnIndex(label);
                if (colIndex) {
                    toggleColumn(colIndex, this.checked);
                }
            });
        });

        // Apply button in columns modal
        const applyColumnsBtn = document.querySelector('#modal-modify-columns .ga-apply-btn');
        if (applyColumnsBtn) {
            applyColumnsBtn.addEventListener('click', function() {
                applyColumnChanges();
                closeColumnsModal();
            });
        }
    });

    function findColumnIndex(columnName) {
        const headers = document.querySelectorAll('#campaigns-table thead th');
        for (let i = 0; i < headers.length; i++) {
            if (headers[i].textContent.toLowerCase().includes(columnName.toLowerCase())) {
                return i;
            }
        }
        return null;
    }

    function toggleColumn(colIndex, show) {
        const header = document.querySelectorAll('#campaigns-table thead th')[colIndex];
        const cells = document.querySelectorAll(`#campaigns-table tbody tr td:nth-child(${colIndex + 1})`);
        
        if (header) {
            header.style.display = show ? '' : 'none';
        }
        cells.forEach(cell => {
            cell.style.display = show ? '' : 'none';
        });
    }

    function applyColumnChanges() {
        // Column visibility is already applied via event listeners
        // This function can be used for additional logic
        showColumnsApplied();
    }

    function showColumnsApplied() {
        const button = document.querySelector('button[onclick*="showColumnsModal"]');
        if (button) {
            button.style.backgroundColor = 'var(--ga-focus)';
            setTimeout(() => {
                button.style.backgroundColor = '';
            }, 2000);
        }
    }

    // Reports Functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#dropdown-reports .ga-nested-item').forEach(item => {
            if (!item.classList.contains('has-submenu')) {
                item.style.cursor = 'pointer';
                item.addEventListener('click', function() {
                    const reportName = this.textContent.trim();
                    showReport(reportName);
                });
            }
        });

        document.querySelectorAll('#dropdown-reports .ga-submenu .ga-nested-item').forEach(item => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const reportName = this.textContent.trim();
                const parentName = this.closest('.has-submenu').querySelector('.ga-nested-item').textContent.trim();
                showReport(`${parentName} - ${reportName}`);
            });
        });
    });

    function showReport(reportName) {
        // Create or show report modal
        let reportModal = document.getElementById('report-modal');
        if (!reportModal) {
            reportModal = createReportModal();
            document.body.appendChild(reportModal);
        }

        const reportData = generateMockReportData(reportName);
        
        // Populate modal with report data
        const reportBody = reportModal.querySelector('.report-modal-body');
        if (reportBody) {
            reportBody.innerHTML = reportData.html;
        }

        const reportTitle = reportModal.querySelector('.report-modal-title');
        if (reportTitle) {
            reportTitle.textContent = reportName;
        }

        // Show modal
        reportModal.classList.add('show');
        document.getElementById('modal-backdrop').style.display = 'block';

        // Close dropdown
        document.getElementById('dropdown-reports').classList.remove('show');
    }

    function createReportModal() {
        const modal = document.createElement('div');
        modal.id = 'report-modal';
        modal.className = 'ga-filter-modal';
        modal.innerHTML = `
            <div class="ga-filter-modal-content" style="width: 90%; max-width: 1200px; max-height: 90vh;">
                <div class="ga-modal-header">
                    <h3 class="report-modal-title">Report</h3>
                    <span class="material-icons close-btn" onclick="closeReportModal()" style="cursor: pointer;">close</span>
                </div>
                <div class="report-modal-body" style="padding: 24px; overflow-y: auto; max-height: calc(90vh - 120px);">
                    <!-- Report content will be inserted here -->
                </div>
                <div class="ga-modal-footer">
                    <button class="ga-btn-secondary" onclick="closeReportModal()">Close</button>
                    <button class="ga-btn-primary" onclick="downloadReport()">Download</button>
                </div>
            </div>
        `;
        return modal;
    }

    function generateMockReportData(reportName) {
        const campaigns = [
            { name: 'Summer Sale 2025', impressions: 125430, clicks: 8920, ctr: '7.1%', cost: '₹4,014.00', conversions: 156 },
            { name: 'Brand Awareness Campaign', impressions: 98560, clicks: 3240, ctr: '3.3%', cost: '₹1,231.20', conversions: 89 },
            { name: 'Holiday Shopping 2025', impressions: 245890, clicks: 12450, ctr: '5.1%', cost: '₹6,474.00', conversions: 312 },
            { name: 'Product Launch Video', impressions: 67230, clicks: 4120, ctr: '6.1%', cost: '₹2,801.60', conversions: 98 },
            { name: 'Remarketing - Cart Abandoners', impressions: 156780, clicks: 9870, ctr: '6.3%', cost: '₹4,145.40', conversions: 234 }
        ];

        let html = '<table class="ga-table" style="width: 100%;">';
        html += '<thead><tr>';
        
        if (reportName.includes('Performance') || reportName.includes('Campaigns')) {
            html += '<th>Campaign</th><th>Impressions</th><th>Clicks</th><th>CTR</th><th>Cost</th><th>Conversions</th><th>Conv. Rate</th>';
        } else if (reportName.includes('Conversions')) {
            html += '<th>Campaign</th><th>Conversions</th><th>Conv. Value</th><th>Cost/Conv.</th><th>Conv. Rate</th>';
        } else {
            html += '<th>Campaign</th><th>Metric 1</th><th>Metric 2</th><th>Metric 3</th>';
        }
        
        html += '</tr></thead><tbody>';
        
        campaigns.forEach(campaign => {
            html += '<tr>';
            html += `<td>${campaign.name}</td>`;
            if (reportName.includes('Performance') || reportName.includes('Campaigns')) {
                html += `<td>${campaign.impressions.toLocaleString()}</td>`;
                html += `<td>${campaign.clicks.toLocaleString()}</td>`;
                html += `<td>${campaign.ctr}</td>`;
                html += `<td>${campaign.cost}</td>`;
                html += `<td>${campaign.conversions}</td>`;
                html += `<td>${(campaign.conversions / campaign.clicks * 100).toFixed(2)}%</td>`;
            } else if (reportName.includes('Conversions')) {
                html += `<td>${campaign.conversions}</td>`;
                html += `<td>₹${(campaign.conversions * 150).toLocaleString()}</td>`;
                html += `<td>₹${(parseFloat(campaign.cost.replace(/[₹,]/g, '')) / campaign.conversions).toFixed(2)}</td>`;
                html += `<td>${(campaign.conversions / campaign.clicks * 100).toFixed(2)}%</td>`;
            } else {
                html += `<td>${Math.floor(Math.random() * 10000)}</td>`;
                html += `<td>${Math.floor(Math.random() * 5000)}</td>`;
                html += `<td>${(Math.random() * 100).toFixed(2)}%</td>`;
            }
            html += '</tr>';
        });
        
        html += '</tbody></table>';
        
        return { html };
    }

    function closeReportModal() {
        const modal = document.getElementById('report-modal');
        if (modal) {
            modal.classList.remove('show');
        }
        document.getElementById('modal-backdrop').style.display = 'none';
    }

    function downloadReport() {
        // Trigger download of current report
        alert('Report download functionality - would export current report data');
    }

    // Download Functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#dropdown-download .ga-nested-item, #dropdown-download .ga-dd-header-item').forEach(item => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', function() {
                const option = this.textContent.trim();
                if (option === 'Open in Report Editor') {
                    window.open('report-editor.php', '_blank');
                } else {
                    downloadTableData(option);
                }
                document.getElementById('dropdown-download').classList.remove('show');
            });
        });
    });

    function downloadTableData(format) {
        const table = document.getElementById('campaigns-table');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(r => 
            !r.classList.contains('ga-drafts-row') && 
            !r.classList.contains('ga-total-row') &&
            r.style.display !== 'none'
        );

        let csvContent = '';
        
        // Get headers
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim().replace(/\n/g, ' '));
        csvContent += headers.join(',') + '\n';

        // Get row data
        rows.forEach(row => {
            const cells = Array.from(row.querySelectorAll('td')).map(td => {
                let text = td.textContent.trim().replace(/\n/g, ' ');
                // Escape quotes and wrap in quotes if contains comma
                if (text.includes(',') || text.includes('"')) {
                    text = '"' + text.replace(/"/g, '""') + '"';
                }
                return text;
            });
            csvContent += cells.join(',') + '\n';
        });

        // Create download
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        
        let filename = 'campaigns_export';
        if (format.includes('Excel') || format.includes('.xlsx')) {
            filename += '.xlsx';
            // For demo, still use CSV but with .xlsx extension
        } else if (format.includes('.csv')) {
            filename += '.csv';
        } else if (format.includes('.tsv')) {
            filename += '.tsv';
            csvContent = csvContent.replace(/,/g, '\t');
            const tsvBlob = new Blob([csvContent], { type: 'text/tab-separated-values;charset=utf-8;' });
            link.setAttribute('href', URL.createObjectURL(tsvBlob));
        } else if (format.includes('.pdf')) {
            filename += '.pdf';
            alert('PDF export would be generated here. For demo, downloading as CSV.');
        } else if (format.includes('.xml')) {
            filename += '.xml';
            const xmlContent = generateXML(rows, headers);
            const xmlBlob = new Blob([xmlContent], { type: 'application/xml;charset=utf-8;' });
            link.setAttribute('href', URL.createObjectURL(xmlBlob));
        } else {
            filename += '.csv';
        }
        
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Show success message
        showDownloadSuccess(format);
    }

    function generateXML(rows, headers) {
        let xml = '<' + '?xml version="1.0" encoding="UTF-8"?>\n<campaigns>\n';
        rows.forEach(row => {
            const cells = Array.from(row.querySelectorAll('td'));
            xml += '  <campaign>\n';
            headers.forEach((header, i) => {
                if (cells[i]) {
                    const value = cells[i].textContent.trim().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    const tagName = header.toLowerCase().replace(/[^a-z0-9]/g, '_');
                    xml += `    <${tagName}>${value}</${tagName}>\n`;
                }
            });
            xml += '  </campaign>\n';
        });
        xml += '</campaigns>';
        return xml;
    }

    function showDownloadSuccess(format) {
        const button = document.querySelector('button[onclick*="dropdown-download"]');
        if (button) {
            const originalBg = button.style.backgroundColor;
            button.style.backgroundColor = 'var(--ga-green-bg)';
            setTimeout(() => {
                button.style.backgroundColor = originalBg;
            }, 2000);
        }
    }
</script>

<!-- Sortable.js for drag and drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- Campaigns Page JavaScript -->
<script src="assets/js/campaigns.js"></script>

<style>
    /* Bid Strategy Clickable Cell Styles */
    .bid-strategy-clickable {
        cursor: pointer;
        color: var(--ga-blue) !important;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    
    .bid-strategy-clickable:hover {
        background-color: var(--ga-surface-hover);
        text-decoration: underline;
    }
    
    /* Date Picker Calendar Day Styles */
    .ga-cal-day {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        font-size: 13px;
        color: var(--ga-text);
        transition: all 0.15s ease;
        position: relative;
    }
    
    .ga-cal-day:not(.empty):not([style*="pointer-events: none"]):hover {
        background-color: var(--ga-surface-hover);
    }
    
    .ga-cal-day.selected {
        background-color: var(--ga-blue) !important;
        color: #fff !important;
        font-weight: 500;
    }
    
    .ga-cal-day.in-range {
        background-color: rgba(26, 115, 232, 0.12);
        color: var(--ga-blue);
        border-radius: 0;
    }
    
    .ga-cal-day.start-date.in-range {
        border-radius: 20px 0 0 20px;
    }
    
    .ga-cal-day.end-date.in-range {
        border-radius: 0 20px 20px 0;
    }
    
    .ga-cal-day.start-date.end-date {
        border-radius: 20px !important;
    }
    
    .ga-cal-day.today {
        border: 1px solid var(--ga-blue);
    }
    
    .ga-cal-day-header {
        font-weight: 500;
        font-size: 12px;
        color: var(--ga-text-muted);
        text-align: center;
        padding: 4px;
    }
    
    /* Checkbox Indeterminate State */
    .ga-checkbox:indeterminate {
        background-color: var(--ga-blue);
        border-color: var(--ga-blue);
    }
    
    .ga-checkbox:indeterminate::after {
        content: '';
        position: absolute;
        left: 3px;
        top: 7px;
        width: 10px;
        height: 2px;
        border: solid white;
        border-width: 0 0 2px 0;
        transform: none;
    }
    
    /* Calendar Grid Styles */
    .ga-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        padding: 8px;
    }
    
    .ga-calendar {
        padding: 12px;
    }
    
    .ga-cal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        margin-bottom: 8px;
    }
    
    .ga-cal-month-year {
        font-size: 14px;
        font-weight: 400;
        color: var(--ga-text);
    }
    
    .ga-dp-calendars {
        display: flex;
        gap: 24px;
        padding: 12px;
    }
    
    .ga-dp-inputs {
        display: flex;
        gap: 16px;
        padding: 16px;
        border-bottom: 1px solid var(--ga-border);
    }
    
    .ga-dp-input-group {
        flex: 1;
    }
    
    .ga-dp-label {
        font-size: 12px;
        color: var(--ga-text-muted);
        margin-bottom: 8px;
    }
    
    .ga-dp-date-display {
        font-size: 14px;
        color: var(--ga-text);
        padding: 8px 12px;
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        background: var(--ga-surface);
    }
    
    .ga-dp-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-top: 1px solid var(--ga-border);
    }
    
    .ga-dp-item.active {
        background-color: var(--ga-blue);
        color: #fff;
        font-weight: 500;
    }
    
    .ga-dp-item {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        transition: background-color 0.15s ease;
    }
    
    .ga-dp-item:hover {
        background-color: var(--ga-surface-hover);
    }
    
    .ga-dp-item.active:hover {
        background-color: var(--ga-blue);
    }
    
    /* Google Ads Pixel-Perfect Styles */
    .ga-date-picker-menu {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 8px;
        z-index: 1000;
    }
    
    .ga-date-picker-menu.show {
        display: flex !important;
    }
    
    /* Filter Modal Positioning */
    .filter-modal-content {
        max-width: 520px;
    }
    
    .filter-modal.campaign-modal .filter-modal-content {
        max-width: 480px;
    }
    
    .filter-modal.add-filter-modal .filter-modal-content {
        max-width: 460px;
    }
    
    /* Table Row Selection */
    .ga-table tbody tr.row-selected {
        background-color: var(--ga-surface-selected) !important;
    }
    
    .ga-table tbody tr.row-selected td {
        background-color: var(--ga-surface-selected) !important;
    }
    
    /* Search Icon Styles */
    .ga-icon-btn[onclick*="dropdown-search"] {
        position: relative;
    }
    
    /* Edit Functionality */
    .ga-table td.editable {
        cursor: text;
    }
    
    .ga-table td.editing {
        padding: 0 !important;
    }
    
    .ga-table td.editing input {
        width: 100%;
        height: 100%;
        border: 2px solid var(--ga-blue);
        padding: 6px 10px;
        font-size: 13px;
    }
    
    /* Drag and Drop Styles */
    .ga-table tbody tr[draggable="true"] {
        cursor: move;
    }
    
    .ga-table tbody tr.dragging {
        opacity: 0.5;
    }
    
    .ga-table tbody tr.drag-over {
        border-top: 2px solid var(--ga-blue);
    }
    
    /* Additional Google Ads Pixel-Perfect Styles */
    .ga-table th.sortable {
        position: relative;
        padding-right: 24px;
    }
    
    .ga-table th.sortable::after {
        content: '';
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 4px solid var(--ga-text-muted);
        opacity: 0.5;
    }
    
    /* Filter Pills Exact Styling */
    .ga-filter-pill {
        height: 28px;
        line-height: 28px;
        font-size: 13px;
        padding: 0 12px 0 16px;
    }
    
    .ga-filter-pill .close-icon {
        margin-left: 8px;
        cursor: pointer;
        padding: 2px;
        border-radius: 50%;
        transition: background-color 0.15s ease;
    }
    
    .ga-filter-pill .close-icon:hover {
        background-color: rgba(0, 0, 0, 0.1);
    }
    
    /* Modal Exact Positioning */
    .filter-modal.active .filter-modal-content {
        animation: fadeInScale 0.2s ease-out;
    }
    
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    /* Date Range Chip Exact Styling */
    .ga-date-range {
        min-width: 180px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px;
    }
    
    .ga-date-range span:first-child {
        font-weight: 500;
        font-size: 13px;
    }
    
    /* Table Checkbox Exact Styling */
    .ga-checkbox {
        cursor: pointer;
        transition: all 0.15s ease;
    }
    
    .ga-checkbox:hover {
        border-color: var(--ga-blue);
    }
    
    /* Status Icon Hover */
    .ga-status-action-cell:hover .ga-status-action-dropdown {
        display: block;
    }
    
    .ga-status-action-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        margin-top: 4px;
        background: var(--ga-surface);
        border: 1px solid var(--ga-border);
        border-radius: 4px;
        box-shadow: 0 2px 6px 2px var(--ga-shadow);
        z-index: 1000;
        min-width: 120px;
        padding: 4px 0;
    }
    
    .ga-status-action-item {
        padding: 8px 16px;
        cursor: pointer;
        font-size: 13px;
        color: var(--ga-text);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .ga-status-action-item:hover {
        background-color: var(--ga-surface-hover);
    }
    
    .ga-status-action-item.remove {
        color: var(--color-red);
    }
    
    .ga-status-action-item.remove:hover {
        background-color: rgba(218, 0, 0, 0.1);
    }
    
    /* Campaign Link Hover */
    .campaign-link {
        transition: text-decoration 0.15s ease;
    }
    
    /* Toolbar Icons Exact Spacing */
    .ga-toolbar-right {
        gap: 8px;
    }
    
    .ga-icon-btn {
        min-width: 40px;
        height: 40px;
    }
    
    /* Pagination Exact Styling */
    .ga-pagination {
        font-size: 12px;
    }
    
    .ga-pagination button:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
    
    /* Settings Table Bid Strategy Column */
    #settings-table tbody tr td:nth-child(7) {
        cursor: pointer;
        color: var(--ga-blue);
        text-decoration: none;
    }
    
    #settings-table tbody tr td:nth-child(7):hover {
        text-decoration: underline;
        background-color: var(--ga-surface-hover);
    }
</style>

<?php include("includes/footer.php"); ?>
