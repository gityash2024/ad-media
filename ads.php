<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<?php
$ads = [
    ['name' => 'Summer Sale | Free Shipping', 'ad_group' => 'Brand Core', 'type' => 'Responsive', 'status' => 'Enabled', 'impr' => 94000, 'clicks' => 8200, 'ctr' => '8.7%', 'conv' => 260, 'cost' => '$6,560.00', 'cpc' => '$0.80', 'url' => 'example.com/summer-sale', 'headline' => 'Summer Sale is Live', 'desc' => 'Up to 40% off with free shipping on all orders.'],
    ['name' => 'New Arrivals', 'ad_group' => 'Generic High Intent', 'type' => 'Text', 'status' => 'Paused', 'impr' => 38000, 'clicks' => 2100, 'ctr' => '5.5%', 'conv' => 60, 'cost' => '$1,680.00', 'cpc' => '$0.80', 'url' => 'example.com/new', 'headline' => 'Fresh Styles Dropped', 'desc' => 'Check the latest arrivals for this season.'],
    ['name' => 'Retargeting Banner', 'ad_group' => 'DSA Retargeting', 'type' => 'Image', 'status' => 'Enabled', 'impr' => 52000, 'clicks' => 2600, 'ctr' => '5.0%', 'conv' => 85, 'cost' => '$1,820.00', 'cpc' => '$0.70', 'url' => 'example.com/retarget', 'headline' => 'Still interested?', 'desc' => 'Come back and complete your purchase today.'],
    ['name' => 'Competitor Conquest', 'ad_group' => 'Competitors', 'type' => 'Text', 'status' => 'Under Review', 'impr' => 18000, 'clicks' => 760, 'ctr' => '4.2%', 'conv' => 18, 'cost' => '$720.00', 'cpc' => '$0.95', 'url' => 'example.com/compare', 'headline' => 'Better than the rest', 'desc' => 'Switch and save with our latest plans.'],
    ['name' => 'Video Prospecting', 'ad_group' => 'Video - Prospecting', 'type' => 'Video', 'status' => 'Enabled', 'impr' => 26000, 'clicks' => 1300, 'ctr' => '5.0%', 'conv' => 42, 'cost' => '$1,430.00', 'cpc' => '$1.10', 'url' => 'example.com/video', 'headline' => 'Watch how it works', 'desc' => 'See the product in action in 30 seconds.'],
];

$chartSeries = [
    'clicks' => [1600, 1700, 1650, 1800, 1900, 2000, 2100],
    'cost' => [950, 1000, 980, 1050, 1100, 1180, 1250],
    'conv' => [52, 55, 58, 60, 64, 68, 72],
];
?>

<style>
.ads-page {
    --ads-surface: var(--color-white);
    --ads-border: var(--bg-gray2);
    --ads-accent: var(--color-third);
    --ads-success: var(--color-success);
    --ads-warning: var(--color-warning);
    --ads-danger: var(--color-red);
    --ads-muted: var(--color-dark);
    --ads-shadow: var(--shadow);
    background: var(--bg-gray);
}
.ads-page .hero { display: flex; flex-direction: column; gap: 12px; background: var(--ads-surface); border: 1px solid var(--ads-border); border-radius: 12px; box-shadow: var(--ads-shadow); padding: 16px; }
.ads-page .hero-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
.ads-page .hero-subtitle { color: var(--ads-muted); }
.ads-page .hero-controls { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.ads-page .quick-filters { display: flex; gap: 8px; flex-wrap: wrap; }
.ads-page .pill-btn { border: 1px solid var(--ads-border); background: var(--ads-surface); color: var(--color-first); border-radius: 20px; padding: 6px 12px; cursor: pointer; transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease; }
.ads-page .pill-btn.active { border-color: var(--ads-accent); color: var(--ads-accent); background: var(--color-active); }
.ads-page .pill-btn:hover { background: var(--color-hover); }
.ads-page .date-range-trigger { border: 1px solid var(--ads-border); border-radius: 8px; padding: 8px 12px; background: var(--ads-surface); display: inline-flex; align-items: center; gap: 8px; cursor: pointer; min-height: 40px; }
.ads-page .date-range-trigger .label { font-weight: 600; }
.ads-page .select { border: 1px solid var(--ads-border); border-radius: 8px; padding: 8px 12px; background: var(--ads-surface); color: var(--color-first); cursor: pointer; min-width: 180px; }
.ads-page .summary-card { background: var(--ads-surface); border: 1px solid var(--ads-border); border-radius: 10px; padding: 12px; box-shadow: var(--ads-shadow); }
.ads-page .summary-value { font-size: 1.2rem; font-weight: 700; }
.ads-page .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
.ads-page .status-enabled { background: color-mix(in srgb, var(--ads-accent) 16%, transparent); color: var(--ads-accent); }
.ads-page .status-paused { background: color-mix(in srgb, var(--ads-warning) 18%, transparent); color: var(--ads-warning); }
.ads-page .status-review { background: color-mix(in srgb, var(--ads-warning) 14%, transparent); color: var(--ads-warning); }
.ads-page .status-disapproved { background: color-mix(in srgb, var(--ads-danger) 18%, transparent); color: var(--ads-danger); }
.ads-page .action-btn, .ads-page .export-btn { color: var(--color-first); border: 1px solid var(--ads-border); background: var(--ads-surface); border-radius: 6px; padding: 6px 10px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; transition: background-color 0.15s ease, border-color 0.15s ease; }
.ads-page .action-btn:hover, .ads-page .export-btn:hover { background: var(--color-hover); }
.ads-page .create-btn { display: inline-flex; align-items: center; gap: 6px; border-radius: 24px; padding: 8px 14px; background: var(--ads-accent); color: var(--color-white); border: 1px solid var(--ads-accent); font-weight: 600; box-shadow: var(--ads-shadow); }
/* ---- TABLE BORDERS: Add borders to all sides of th and td, not hide any border ---- */
.ads-page .table-shell { 
    overflow-x: auto;
    background: #f8f9fa;
    padding: 0;
    border: 1px solid #dadce0;
    border-radius: 0;
}
.ads-page .table-sticky {
    min-width: 1200px;
    background: var(--color-white);
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid #dadce0;
}
.ads-page .table-sticky thead th,
.ads-page .table-sticky tbody td {
    border: 1px solid #dadce0 !important;
}
.ads-page .table-sticky thead th {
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
.ads-page .table-sticky thead th:last-child,
.ads-page .table-sticky tbody td:last-child {
    border-right: 1px solid #dadce0 !important;
}
.ads-page .table-sticky tbody tr:hover {
    background: #f8f9fa;
}
.ads-page .row-selected { background: var(--color-active) !important; }
.ads-page .ad-preview { max-width: 280px; }
.ads-page .ad-preview .headline { font-weight: 700; color: var(--color-first); }
.ads-page .ad-preview .desc { color: var(--ads-muted); font-size: 13px; }
.ads-page .date-popover { position: fixed; background: var(--ads-surface); border: 1px solid var(--ads-border); border-radius: 10px; box-shadow: var(--ads-shadow); padding: 12px; width: 260px; z-index: 30; }
.ads-page .date-popover .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 10px; }
.ads-page .date-popover input[type="date"] { width: 100%; border: 1px solid var(--ads-border); border-radius: 6px; padding: 6px 8px; background: var(--ads-surface); color: var(--color-first); }
.ads-page .shadow.bg-white { background: var(--ads-surface) !important; border: 1px solid var(--ads-border); border-radius: 12px; box-shadow: var(--ads-shadow); }

/* Material Design Pagination Styles */
.mdc-data-table__pagination {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 12px 16px;
    border-top: 1px solid #e0e0e0;
    background: var(--color-white);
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
    color: rgba(0, 0, 0, 0.87);
    white-space: nowrap;
}
.mdc-select-wrapper { position: relative; }
.mdc-data-table__pagination-rows-per-page-select {
    min-width: 80px;
    height: 40px;
    padding: 8px 32px 8px 12px;
    border: 1px solid rgba(0, 0, 0, 0.38);
    border-radius: 4px;
    background: var(--color-white);
    font-size: 14px;
    color: rgba(0, 0, 0, 0.87);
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
    color: rgba(0, 0, 0, 0.87);
    margin-right: 8px;
    white-space: nowrap;
}
.mdc-data-table__pagination-button {
    width: 40px;
    height: 40px;
    padding: 8px;
    color: rgba(0, 0, 0, 0.54);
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
    background-color: rgba(0, 0, 0, 0.04);
}
.mdc-data-table__pagination-button:disabled {
    color: rgba(0, 0, 0, 0.26);
    cursor: not-allowed;
}

/* Selection Bar Styles */
.ads-page .selection-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: var(--color-active);
    border-bottom: 1px solid var(--ads-border);
}
.ads-page .selection-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ads-page .selection-count {
    font-weight: 600;
    color: var(--color-first);
}
.ads-page .selection-btn {
    border: none;
    background: transparent;
    padding: 6px 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--color-first);
}
.ads-page .selection-close {
    border: none;
    background: transparent;
    padding: 6px;
    cursor: pointer;
    color: var(--color-first);
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.ads-page .selection-close:hover {
    background: rgba(0, 0, 0, 0.04);
}
</style>

<!-- Main Content Section -->
<section class="main-section d-flex w-100 pb-5 ads-page">
    <div class="container-fluid webContent position-relative">
        <div class="hero mb-3">
            <div class="hero-header">
                <div>
                    <h4 class="subHeading color-first mb-1">Ads</h4>
                    <p class="hero-subtitle mb-0">Review creatives, preview content, and manage status.</p>
                </div>
                <div class="hero-controls">
                    <div class="quick-filters">
                        <button class="pill-btn" data-quick="7">Last 7 days</button>
                        <button class="pill-btn" data-quick="30">Last 30 days</button>
                        <button class="pill-btn" data-quick="90">Last 90 days</button>
                        <button class="pill-btn" data-quick="365">Last 1Y</button>
                    </div>
                    <div class="date-range-trigger" id="ads-date-trigger">
                        <span class="material-icons color-dark">calendar_today</span>
                        <span class="label" id="ads-date-label">Sep 1 - 30, 2025</span>
                        <span class="material-icons color-dark">arrow_drop_down</span>
                    </div>
                    <select class="select" id="ads-filter-status">
                        <option value="">All statuses</option>
                        <option value="Enabled">Enabled</option>
                        <option value="Paused">Paused</option>
                        <option value="Under Review">Under Review</option>
                    </select>
                    <select class="select" id="ads-filter-type">
                        <option value="">All ad types</option>
                        <option value="Text">Text</option>
                        <option value="Responsive">Responsive</option>
                        <option value="Image">Image</option>
                        <option value="Video">Video</option>
                    </select>
                    <button class="create-btn">
                        <span class="material-icons" style="font-size:18px;">add</span> Create New Ad
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Cost</div><div class="summary-value color-first">$12,510.00</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Clicks</div><div class="summary-value color-first">14,960</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Conversions</div><div class="summary-value color-first">465</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Avg. CPC</div><div class="summary-value color-first">$0.84</div></div></div>
        </div>

        <div class="shadow bg-white p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <div class="d-flex gap-2 flex-wrap">
                    <button class="action-btn" id="adsEdit"><span class="material-icons" style="font-size:18px;">edit</span> Edit</button>
                    <button class="action-btn" id="adsPause"><span class="material-icons" style="font-size:18px;">pause</span> Pause</button>
                    <button class="action-btn" id="adsEnable"><span class="material-icons" style="font-size:18px;">play_arrow</span> Enable</button>
                    <button class="action-btn" id="adsRemove"><span class="material-icons" style="font-size:18px;">delete</span> Remove</button>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="export-btn" id="adsExportCsv"><span class="material-icons" style="font-size:18px;">file_download</span> CSV</button>
                    <button class="export-btn" id="adsExportExcel"><span class="material-icons" style="font-size:18px;">table_view</span> Excel</button>
                </div>
            </div>
            <div id="adsChart" style="height:200px;"></div>
        </div>

        <div class="shadow bg-white p-3">
            <div class="selection-bar d-none" id="adsSelectionBar">
                <div class="selection-left d-flex align-items-center gap-3">
                    <span class="selection-count" id="adsSelectionText">All 0 selected</span>
                    <div class="dropdown">
                        <button class="selection-btn material-icons-light dropdown-toggle" id="adsSelectionEdit" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-icons-light">edit</span>
                        </button>
                        <ul class="dropdown-menu shadow" aria-labelledby="adsSelectionEdit" style="min-width:230px; padding:0;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center gap-2 py-2" style="color:#d32f2f; font-weight:500;">
                                    <span class="material-icons" style="font-size:20px;">cancel</span>
                                    Remove
                                </button>
                            </li>
                            <li><hr class="dropdown-divider m-0"></li>
                            <li>
                                <button class="dropdown-item py-3" type="button" style="font-size:16px;">
                                    Pause selected
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item py-3" type="button" style="font-size:16px;">
                                    Enable selected
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="selection-right d-flex align-items-center gap-4">
                    <button class="selection-close d-flex align-items-center justify-content-center button-with-icon" id="adsSelectionClose" aria-label="Clear selection">
                        <span class="material-icons-light material-icons">close</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive table-shell">
                <table id="adsTable" class="display table mb-0 align-middle table-sticky">
                    <thead>
                        <tr>
                            <th style="width:40px;" class="text-center">
                                <div class="form-check mb-0"><input class="form-check-input" type="checkbox" id="adsSelectAll"></div>
                            </th>
                            <th>Ad</th>
                            <th>Ad group</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Impr.</th>
                            <th class="text-end">Clicks</th>
                            <th class="text-end">CTR</th>
                            <th class="text-end">Conv.</th>
                            <th class="text-end">Cost</th>
                            <th class="text-end">Avg. CPC</th>
                            <th>Final URL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ads as $row): ?>
                            <tr data-status="<?= htmlspecialchars($row['status']) ?>" data-type="<?= htmlspecialchars($row['type']) ?>">
                                <td class="text-center"><div class="form-check mb-0"><input class="form-check-input row-checkbox" type="checkbox"></div></td>
                                <td>
                                    <div class="ad-preview">
                                        <div class="headline"><?= htmlspecialchars($row['headline']) ?></div>
                                        <div class="desc"><?= htmlspecialchars($row['desc']) ?></div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($row['ad_group']) ?></td>
                                <td><?= htmlspecialchars($row['type']) ?></td>
                                <td>
                                    <?php
                                        $statusClass = 'status-enabled';
                                        if ($row['status'] === 'Paused') $statusClass = 'status-paused';
                                        if ($row['status'] === 'Under Review') $statusClass = 'status-review';
                                        if ($row['status'] === 'Disapproved') $statusClass = 'status-disapproved';
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></span>
                                </td>
                                <td class="text-end"><?= number_format($row['impr']) ?></td>
                                <td class="text-end"><?= number_format($row['clicks']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['ctr']) ?></td>
                                <td class="text-end"><?= number_format($row['conv']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['cost']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['cpc']) ?></td>
                                <td><?= htmlspecialchars($row['url']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Material Design Pagination -->
            <div class="mdc-data-table__pagination">
                <div class="mdc-data-table__pagination-trailing">
                    <div class="mdc-data-table__pagination-rows-per-page">
                        <div class="mdc-data-table__pagination-rows-per-page-label">Rows per page:</div>
                        <div class="mdc-select-wrapper">
                            <select class="mdc-select mdc-data-table__pagination-rows-per-page-select" id="adsRowsPerPageSelect">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="mdc-data-table__pagination-navigation">
                        <div class="mdc-data-table__pagination-total">
                            <span id="adsPaginationInfo">1 - 10 of 5</span>
                        </div>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="adsFirstPageBtn" aria-label="First page" disabled>
                            <i class="material-icons">first_page</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="adsPrevPageBtn" aria-label="Previous page" disabled>
                            <i class="material-icons">chevron_left</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="adsNextPageBtn" aria-label="Next page">
                            <i class="material-icons">chevron_right</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="adsLastPageBtn" aria-label="Last page">
                            <i class="material-icons">last_page</i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="ads-date-popover" class="date-popover d-none">
            <div class="mb-2"><label class="text-muted small">From</label><input type="date" id="ads-date-from" value="2025-09-01"></div>
            <div class="mb-2"><label class="text-muted small">To</label><input type="date" id="ads-date-to" value="2025-09-30"></div>
            <div class="actions">
                <button class="btn btn-sm btn-light" id="ads-date-cancel">Cancel</button>
                <button class="btn btn-sm btn-primary" id="ads-date-apply">Apply</button>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
$(document).ready(function(){
    const cssVar = (name, fallback) => getComputedStyle(document.documentElement).getPropertyValue(name).trim() || fallback;
    const themeTokens = () => ({
        accent: cssVar('--color-third', '#3a86ff'),
        success: cssVar('--color-success', '#34a853'),
        warning: cssVar('--color-warning', '#f29900'),
        danger: cssVar('--color-red', '#DA0000'),
        border: cssVar('--bg-gray2', '#cecdcd'),
        muted: cssVar('--color-dark', '#5f6368'),
        text: cssVar('--color-first', '#202124'),
        surface: cssVar('--color-white', '#ffffff'),
        mode: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light'
    });

    const state = { start:'2025-09-01', end:'2025-09-30' };
    const $quickBtns = $('.pill-btn');
    const $popover = $('#ads-date-popover');
    const $dateLabel = $('#ads-date-label');

    function formatDate(str){ const d=new Date(str); return d.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}); }
    function updateDate(){ const s=formatDate(state.start), e=formatDate(state.end); $dateLabel.text(s.replace(/, \\d{4}/,'')+' - '+e); $('#ads-date-from').val(state.start); $('#ads-date-to').val(state.end); }
    function setQuick(days){ const end=new Date(state.end); const start=new Date(end); start.setDate(end.getDate()-(days-1)); state.start=start.toISOString().slice(0,10); $quickBtns.removeClass('active'); $quickBtns.filter('[data-quick=\"'+days+'\"]').addClass('active'); updateDate(); }
    $quickBtns.on('click', function(){ setQuick(parseInt($(this).data('quick'),10)); });
    $('#ads-date-trigger').on('click', function(){ const t=$(this), o=t.offset(); $popover.toggleClass('d-none'); if(!$popover.hasClass('d-none')) $popover.css({top:o.top+t.outerHeight()+6,left:o.left}); });
    $('#ads-date-cancel').on('click', ()=> $popover.addClass('d-none'));
    $('#ads-date-apply').on('click', function(){ const f=$('#ads-date-from').val(), to=$('#ads-date-to').val(); if(f && to && new Date(f)<=new Date(to)){ state.start=f; state.end=to; $quickBtns.removeClass('active'); updateDate(); } $popover.addClass('d-none'); });
    $(document).on('click', function(e){ if(!$(e.target).closest('#ads-date-trigger,#ads-date-popover').length) $popover.addClass('d-none'); });

    const chartSeries = <?php echo json_encode($chartSeries); ?>;
    const adsChart = new ApexCharts(document.querySelector("#adsChart"), {
        chart:{ type:'line', height:200, toolbar:{show:false}},
        series:[
            { name:'Clicks', data: chartSeries.clicks },
            { name:'Cost', data: chartSeries.cost },
            { name:'Conversions', data: chartSeries.conv }
        ],
        stroke:{ width:3, curve:'smooth' },
        dataLabels:{ enabled:false },
        legend:{ position:'top' },
        xaxis:{ categories:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] }
    });
    adsChart.render();

    const applyChartTheme = () => {
        const tokens = themeTokens();
        adsChart.updateOptions({
            colors: [tokens.accent, tokens.danger, tokens.success],
            grid:{ borderColor: tokens.border },
            xaxis:{ categories:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], labels:{ style:{ colors: tokens.muted } } },
            yaxis:{ labels:{ style:{ colors: tokens.muted } } },
            legend:{ labels:{ colors: tokens.text } },
            tooltip:{ theme: tokens.mode },
            theme:{ mode: tokens.mode }
        });
    };
    applyChartTheme();

    let adsTable = $('#adsTable').DataTable({
        searching: true,
        paging: true,
        info: false,
        lengthChange: false,
        lengthMenu: [[10,25,50,100],[10,25,50,100]],
        ordering: true,
        pageLength: 10,
        autoWidth: false,
        dom: "rt",
        pagingType: "simple",
        columnDefs: [
            { orderable:false, targets:0 },
            { className:'text-end', targets:[5,6,7,8,9,10] },
            { className:'text-center', targets:[0] }
        ]
    });

    // Material Design Pagination
    function updateAdsMaterialPagination() {
        var info = adsTable.page.info();
        var start = info.start + 1;
        var end = Math.min(info.start + info.length, info.recordsTotal);
        var total = info.recordsTotal;
        var currentPage = info.page;
        var totalPages = info.pages;
        $('#adsPaginationInfo').text(start + '-' + end + ' of ' + total);
        $('#adsRowsPerPageSelect').val(info.length);
        $('#adsFirstPageBtn').prop('disabled', currentPage === 0);
        $('#adsPrevPageBtn').prop('disabled', currentPage === 0);
        $('#adsNextPageBtn').prop('disabled', currentPage >= totalPages - 1);
        $('#adsLastPageBtn').prop('disabled', currentPage >= totalPages - 1);
    }
    $('#adsFirstPageBtn').on('click', function() { adsTable.page('first').draw('page'); });
    $('#adsPrevPageBtn').on('click', function() { adsTable.page('previous').draw('page'); });
    $('#adsNextPageBtn').on('click', function() { adsTable.page('next').draw('page'); });
    $('#adsLastPageBtn').on('click', function() { adsTable.page('last').draw('page'); });
    $('#adsRowsPerPageSelect').on('change', function() {
        var rowsPerPage = parseInt($(this).val());
        adsTable.page.len(rowsPerPage).draw();
    });
    adsTable.on('draw', function() {
        updateAdsMaterialPagination();
    });
    updateAdsMaterialPagination();

    // Filters
    $('#ads-filter-status').on('change', function(){ const val=$(this).val(); if(val){ adsTable.column(4).search(val, true, false).draw(); } else { adsTable.column(4).search('').draw(); } });
    $('#ads-filter-type').on('change', function(){ const val=$(this).val(); if(val){ adsTable.column(3).search(val, true, false).draw(); } else { adsTable.column(3).search('').draw(); } });

    // Selection
    var $adsSelectAll = $('#adsSelectAll');
    var $adsRowCheckboxes = $('.row-checkbox');
    var $adsSelectionBar = $('#adsSelectionBar');
    var $adsSelectionText = $('#adsSelectionText');
    var $adsToolbarActions = $('.shadow.bg-white.p-3').first().find('.d-flex.justify-content-between');

    function syncAdsSelection(){ 
        const $rows=$('#adsTable').find('.row-checkbox'); 
        const checked=$rows.filter(':checked').length; 
        const total=$rows.length; 
        $adsSelectAll.prop('checked', total>0 && checked===total); 
        $adsSelectAll.prop('indeterminate', checked>0 && checked<total); 
        $rows.each(function(){ $(this).closest('tr').toggleClass('row-selected', $(this).is(':checked')); }); 
        $adsSelectionText.text("All " + checked + " selected");
        $adsSelectionBar.toggleClass('d-none', checked === 0);
        if ($adsToolbarActions.length) {
            $adsToolbarActions.toggleClass('d-none', checked > 0);
        }
    }
    $('#adsSelectAll').on('change', function(){ const s=$(this).is(':checked'); $('#adsTable').find('.row-checkbox').prop('checked', s); syncAdsSelection(); });
    $(document).on('change', '.row-checkbox', syncAdsSelection);
    $('#adsTable tbody').on('click', 'tr', function(e){ if($(e.target).is('input,a,button,.material-icons')) return; const $cb=$(this).find('.row-checkbox'); $cb.prop('checked', !$cb.is(':checked')); syncAdsSelection(); });
    $('#adsSelectionClose').on('click', function () {
        $adsRowCheckboxes.prop('checked', false);
        $adsSelectAll.prop('checked', false);
        syncAdsSelection();
    });
    syncAdsSelection();

    function exportTable(format){ const headers=[]; $('#adsTable thead th').each(function(idx){ if(idx===0) return; headers.push($(this).text().trim()); }); const rows=[]; adsTable.rows({search:'applied'}).every(function(){ const $cells=$(this.node()).find('td'); const row=[]; $cells.each(function(idx){ if(idx===0) return; row.push($(this).text().trim().replace(/\\s+/g,' ')); }); rows.push(row); }); const csv=[headers.join(',')].concat(rows.map(r=>r.join(','))).join('\\n'); const mime=format==='excel'?'application/vnd.ms-excel':'text/csv'; const blob=new Blob([csv],{type:mime}); const url=URL.createObjectURL(blob); const a=document.createElement('a'); a.href=url; a.download=format==='excel'?'ads.xls':'ads.csv'; document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url); }
    $('#adsExportCsv').on('click', ()=>exportTable('csv'));
    $('#adsExportExcel').on('click', ()=>exportTable('excel'));

    function toast(msg){ let $t=$('#adsToast'); if(!$t.length){ $t=$('<div id="adsToast" class="position-fixed bg-dark text-white px-3 py-2 rounded" style="bottom:20px; right:20px; z-index:1055; opacity:0.92; display:none;"></div>'); $('body').append($t); } $t.text(msg).fadeIn(120); clearTimeout(window._adsToastTimer); window._adsToastTimer=setTimeout(()=>{$t.fadeOut(200);},1400); }
    $('#adsEdit').on('click', ()=>toast('Edit ads (placeholder).'));
    $('#adsPause').on('click', ()=>toast('Paused selected (placeholder).'));
    $('#adsEnable').on('click', ()=>toast('Enabled selected (placeholder).'));
    $('#adsRemove').on('click', ()=>toast('Removed selected (placeholder).'));

    const themeObserver = new MutationObserver(applyChartTheme);
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });

    setQuick(30); updateDate();
});
</script>
