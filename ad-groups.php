<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<?php
$adGroups = [
    ['name' => 'Brand Core', 'campaign' => 'Search - Brand', 'status' => 'Enabled', 'bid' => '$2.50', 'clicks' => 12400, 'impr' => 210000, 'ctr' => '5.9%', 'cpc' => '$1.10', 'cost' => '$13,640.00', 'conv' => 420, 'conv_rate' => '3.4%'],
    ['name' => 'Competitors', 'campaign' => 'Search - Brand', 'status' => 'Paused', 'bid' => '$1.80', 'clicks' => 4200, 'impr' => 88000, 'ctr' => '4.8%', 'cpc' => '$0.95', 'cost' => '$3,990.00', 'conv' => 95, 'conv_rate' => '2.3%'],
    ['name' => 'Generic High Intent', 'campaign' => 'Search - Generic', 'status' => 'Enabled', 'bid' => '$3.10', 'clicks' => 6800, 'impr' => 150000, 'ctr' => '4.5%', 'cpc' => '$1.20', 'cost' => '$8,160.00', 'conv' => 180, 'conv_rate' => '2.6%'],
    ['name' => 'DSA Retargeting', 'campaign' => 'Performance Max', 'status' => 'Enabled', 'bid' => '$2.00', 'clicks' => 5200, 'impr' => 96000, 'ctr' => '5.4%', 'cpc' => '$0.88', 'cost' => '$4,576.00', 'conv' => 160, 'conv_rate' => '3.1%'],
];

$chartSeries = [
    'clicks' => [2400, 2600, 2550, 2700, 2850, 3000, 3150],
    'cost' => [1600, 1720, 1680, 1800, 1900, 2000, 2100],
    'conv' => [70, 75, 72, 80, 85, 88, 92],
];
?>

<style>
.adgroups-page {
    --ag-surface: var(--color-white);
    --ag-border: var(--bg-gray2);
    --ag-accent: var(--color-third);
    --ag-success: var(--color-success);
    --ag-warning: var(--color-warning);
    --ag-danger: var(--color-red);
    --ag-muted: var(--color-dark);
    --ag-shadow: var(--shadow);
    background: var(--bg-gray);
}
.adgroups-page .hero {
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: var(--ag-surface);
    border: 1px solid var(--ag-border);
    border-radius: 12px;
    box-shadow: var(--ag-shadow);
    padding: 16px;
}
.adgroups-page .hero-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
.adgroups-page .hero-subtitle { color: var(--ag-muted); }
.adgroups-page .hero-controls { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.adgroups-page .quick-filters { display: flex; gap: 8px; flex-wrap: wrap; }
.adgroups-page .pill-btn { border: 1px solid var(--ag-border); background: var(--ag-surface); color: var(--color-first); border-radius: 20px; padding: 6px 12px; cursor: pointer; transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease; }
.adgroups-page .pill-btn.active { border-color: var(--ag-accent); color: var(--ag-accent); background: var(--color-active); }
.adgroups-page .pill-btn:hover { background: var(--color-hover); }
.adgroups-page .date-range-trigger { border: 1px solid var(--ag-border); border-radius: 8px; padding: 8px 12px; background: var(--ag-surface); display: inline-flex; align-items: center; gap: 8px; cursor: pointer; min-height: 40px; }
.adgroups-page .date-range-trigger .label { font-weight: 600; }
.adgroups-page .select { border: 1px solid var(--ag-border); border-radius: 8px; padding: 8px 12px; background: var(--ag-surface); color: var(--color-first); cursor: pointer; min-width: 180px; }
.adgroups-page .summary-card { background: var(--ag-surface); border: 1px solid var(--ag-border); border-radius: 10px; padding: 12px; box-shadow: var(--ag-shadow); }
.adgroups-page .summary-value { font-size: 1.2rem; font-weight: 700; }
.adgroups-page .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
.adgroups-page .status-enabled { background: color-mix(in srgb, var(--ag-accent) 16%, transparent); color: var(--ag-accent); }
.adgroups-page .status-paused { background: color-mix(in srgb, var(--ag-warning) 18%, transparent); color: var(--ag-warning); }
.adgroups-page .status-removed { background: color-mix(in srgb, var(--ag-danger) 18%, transparent); color: var(--ag-danger); }
.adgroups-page .action-btn, .adgroups-page .export-btn { color: var(--color-first); border: 1px solid var(--ag-border); background: var(--ag-surface); border-radius: 6px; padding: 6px 10px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; transition: background-color 0.15s ease, border-color 0.15s ease; }
.adgroups-page .action-btn:hover, .adgroups-page .export-btn:hover { background: var(--color-hover); }
.adgroups-page .create-btn { display: inline-flex; align-items: center; gap: 6px; border-radius: 24px; padding: 8px 14px; background: var(--ag-accent); color: var(--color-white); border: 1px solid var(--ag-accent); font-weight: 600; box-shadow: var(--ag-shadow); }
/* ---- TABLE BORDERS: Add borders to all sides of th and td, not hide any border ---- */
.adgroups-page .table-shell { 
    overflow-x: auto;
    background: #f8f9fa;
    padding: 0;
    border: 1px solid #dadce0;
    border-radius: 0;
}
.adgroups-page .table-sticky {
    min-width: 1200px;
    background: var(--color-white);
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid #dadce0;
}
.adgroups-page .table-sticky thead th,
.adgroups-page .table-sticky tbody td {
    border: 1px solid #dadce0 !important;
}
.adgroups-page .table-sticky thead th {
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
.adgroups-page .table-sticky thead th:last-child,
.adgroups-page .table-sticky tbody td:last-child {
    border-right: 1px solid #dadce0 !important;
}
.adgroups-page .table-sticky tbody tr:hover {
    background: #f8f9fa;
}
.adgroups-page .row-selected { background: var(--color-active) !important; }
.adgroups-page .date-popover { position: fixed; background: var(--ag-surface); border: 1px solid var(--ag-border); border-radius: 10px; box-shadow: var(--ag-shadow); padding: 12px; width: 260px; z-index: 30; }
.adgroups-page .date-popover .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 10px; }
.adgroups-page .date-popover input[type="date"] { width: 100%; border: 1px solid var(--ag-border); border-radius: 6px; padding: 6px 8px; background: var(--ag-surface); color: var(--color-first); }
.adgroups-page .shadow.bg-white { background: var(--ag-surface) !important; border: 1px solid var(--ag-border); border-radius: 12px; box-shadow: var(--ag-shadow); }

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
.adgroups-page .selection-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: var(--color-active);
    border-bottom: 1px solid var(--ag-border);
}
.adgroups-page .selection-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.adgroups-page .selection-count {
    font-weight: 600;
    color: var(--color-first);
}
.adgroups-page .selection-btn {
    border: none;
    background: transparent;
    padding: 6px 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--color-first);
}
.adgroups-page .selection-close {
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
.adgroups-page .selection-close:hover {
    background: rgba(0, 0, 0, 0.04);
}
</style>

<!-- Main Content Section -->
<section class="main-section d-flex w-100 pb-5 adgroups-page">
    <div class="container-fluid webContent position-relative">
        <div class="hero mb-3">
            <div class="hero-header">
                <div>
                    <h4 class="subHeading color-first mb-1">Ad groups</h4>
                    <p class="hero-subtitle mb-0">Inspect performance by ad group and act in bulk.</p>
                </div>
                <div class="hero-controls">
                    <div class="quick-filters">
                        <button class="pill-btn" data-quick="7">Last 7 days</button>
                        <button class="pill-btn" data-quick="30">Last 30 days</button>
                        <button class="pill-btn" data-quick="90">Last 90 days</button>
                        <button class="pill-btn" data-quick="365">Last 1Y</button>
                    </div>
                    <div class="date-range-trigger" id="ag-date-trigger">
                        <span class="material-icons color-dark">calendar_today</span>
                        <span class="label" id="ag-date-label">Sep 1 - 30, 2025</span>
                        <span class="material-icons color-dark">arrow_drop_down</span>
                    </div>
                    <select class="select" id="ag-campaign-filter">
                        <option value="">All campaigns</option>
                        <option value="Search - Brand">Search - Brand</option>
                        <option value="Search - Generic">Search - Generic</option>
                        <option value="Performance Max">Performance Max</option>
                    </select>
                    <button class="create-btn">
                        <span class="material-icons" style="font-size:18px;">add</span> Create New Ad Group
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Cost</div><div class="summary-value color-first">$30,366.00</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Clicks</div><div class="summary-value color-first">29,600</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Conversions</div><div class="summary-value color-first">855</div></div></div>
            <div class="col-md-3 col-sm-6"><div class="summary-card"><div class="text-muted small">Avg. CPC</div><div class="summary-value color-first">$1.03</div></div></div>
        </div>

        <div class="shadow bg-white p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <div class="d-flex gap-2 flex-wrap">
                    <button class="action-btn" id="agEdit"><span class="material-icons" style="font-size:18px;">edit</span> Edit</button>
                    <button class="action-btn" id="agPause"><span class="material-icons" style="font-size:18px;">pause</span> Pause</button>
                    <button class="action-btn" id="agEnable"><span class="material-icons" style="font-size:18px;">play_arrow</span> Enable</button>
                    <button class="action-btn" id="agRemove"><span class="material-icons" style="font-size:18px;">delete</span> Remove</button>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="export-btn" id="agExportCsv"><span class="material-icons" style="font-size:18px;">file_download</span> CSV</button>
                    <button class="export-btn" id="agExportExcel"><span class="material-icons" style="font-size:18px;">table_view</span> Excel</button>
                </div>
            </div>
            <div id="agChart" style="height:200px;"></div>
        </div>

        <div class="shadow bg-white p-3">
            <div class="selection-bar d-none" id="agSelectionBar">
                <div class="selection-left d-flex align-items-center gap-3">
                    <span class="selection-count" id="agSelectionText">All 0 selected</span>
                    <div class="dropdown">
                        <button class="selection-btn material-icons-light dropdown-toggle" id="agSelectionEdit" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-icons-light">edit</span>
                        </button>
                        <ul class="dropdown-menu shadow" aria-labelledby="agSelectionEdit" style="min-width:230px; padding:0;">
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
                    <button class="selection-close d-flex align-items-center justify-content-center button-with-icon" id="agSelectionClose" aria-label="Clear selection">
                        <span class="material-icons-light material-icons">close</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive table-shell">
                <table id="adGroupsTable" class="display table mb-0 align-middle table-sticky">
                    <thead>
                        <tr>
                            <th style="width:40px;" class="text-center">
                                <div class="form-check mb-0"><input class="form-check-input" type="checkbox" id="agSelectAll"></div>
                            </th>
                            <th>Ad group</th>
                            <th>Campaign</th>
                            <th>Status</th>
                            <th class="text-end">Default bid/CPA</th>
                            <th class="text-end">Impr.</th>
                            <th class="text-end">Clicks</th>
                            <th class="text-end">CTR</th>
                            <th class="text-end">Avg. CPC</th>
                            <th class="text-end">Cost</th>
                            <th class="text-end">Conv.</th>
                            <th class="text-end">Conv. rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adGroups as $row): ?>
                            <tr data-campaign="<?= htmlspecialchars($row['campaign']) ?>" data-status="<?= htmlspecialchars($row['status']) ?>">
                                <td class="text-center"><div class="form-check mb-0"><input class="form-check-input row-checkbox" type="checkbox"></div></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['campaign']) ?></td>
                                <td>
                                    <span class="status-badge <?= $row['status']==='Enabled' ? 'status-enabled' : ($row['status']==='Paused' ? 'status-paused' : 'status-removed') ?>"><?= htmlspecialchars($row['status']) ?></span>
                                </td>
                                <td class="text-end"><?= htmlspecialchars($row['bid']) ?></td>
                                <td class="text-end"><?= number_format($row['impr']) ?></td>
                                <td class="text-end"><?= number_format($row['clicks']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['ctr']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['cpc']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['cost']) ?></td>
                                <td class="text-end"><?= number_format($row['conv']) ?></td>
                                <td class="text-end"><?= htmlspecialchars($row['conv_rate']) ?></td>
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
                            <select class="mdc-select mdc-data-table__pagination-rows-per-page-select" id="agRowsPerPageSelect">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="mdc-data-table__pagination-navigation">
                        <div class="mdc-data-table__pagination-total">
                            <span id="agPaginationInfo">1 - 10 of 4</span>
                        </div>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="agFirstPageBtn" aria-label="First page" disabled>
                            <i class="material-icons">first_page</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="agPrevPageBtn" aria-label="Previous page" disabled>
                            <i class="material-icons">chevron_left</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="agNextPageBtn" aria-label="Next page">
                            <i class="material-icons">chevron_right</i>
                        </button>
                        <button class="mdc-icon-button mdc-data-table__pagination-button" id="agLastPageBtn" aria-label="Last page">
                            <i class="material-icons">last_page</i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="ag-date-popover" class="date-popover d-none">
            <div class="mb-2"><label class="text-muted small">From</label><input type="date" id="ag-date-from" value="2025-09-01"></div>
            <div class="mb-2"><label class="text-muted small">To</label><input type="date" id="ag-date-to" value="2025-09-30"></div>
            <div class="actions">
                <button class="btn btn-sm btn-light" id="ag-date-cancel">Cancel</button>
                <button class="btn btn-sm btn-primary" id="ag-date-apply">Apply</button>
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

    const state = { start: '2025-09-01', end: '2025-09-30' };
    const $quickBtns = $('.pill-btn');
    const $popover = $('#ag-date-popover');
    const $dateLabel = $('#ag-date-label');

    function formatDate(str){ const d=new Date(str); return d.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}); }
    function updateDate(){ const s=formatDate(state.start), e=formatDate(state.end); $dateLabel.text(s.replace(/, \d{4}/,'')+' - '+e); $('#ag-date-from').val(state.start); $('#ag-date-to').val(state.end); }
    function setQuick(days){ const end=new Date(state.end); const start=new Date(end); start.setDate(end.getDate()-(days-1)); state.start=start.toISOString().slice(0,10); $quickBtns.removeClass('active'); $quickBtns.filter('[data-quick="'+days+'"]').addClass('active'); updateDate(); }
    $quickBtns.on('click', function(){ setQuick(parseInt($(this).data('quick'),10)); });
    $('#ag-date-trigger').on('click', function(){ const t=$(this), o=t.offset(); $popover.toggleClass('d-none'); if(!$popover.hasClass('d-none')) $popover.css({top:o.top+t.outerHeight()+6,left:o.left}); });
    $('#ag-date-cancel').on('click', ()=> $popover.addClass('d-none'));
    $('#ag-date-apply').on('click', function(){ const f=$('#ag-date-from').val(), to=$('#ag-date-to').val(); if(f && to && new Date(f)<=new Date(to)){ state.start=f; state.end=to; $quickBtns.removeClass('active'); updateDate(); } $popover.addClass('d-none'); });
    $(document).on('click', function(e){ if(!$(e.target).closest('#ag-date-trigger,#ag-date-popover').length) $popover.addClass('d-none'); });

    const chartSeries = <?php echo json_encode($chartSeries); ?>;
    const agChart = new ApexCharts(document.querySelector("#agChart"), {
        chart: { type:'line', height:200, toolbar:{show:false}},
        series: [
            { name:'Clicks', data: chartSeries.clicks },
            { name:'Cost', data: chartSeries.cost },
            { name:'Conversions', data: chartSeries.conv }
        ],
        stroke:{ width:3, curve:'smooth' },
        dataLabels:{ enabled:false },
        legend:{ position:'top' },
        xaxis:{ categories:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] }
    });
    agChart.render();

    const applyChartTheme = () => {
        const tokens = themeTokens();
        agChart.updateOptions({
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

    let agTable = $('#adGroupsTable').DataTable({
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
            { className:'text-end', targets:[4,5,6,7,8,9,10,11] },
            { className:'text-center', targets:[0] }
        ]
    });

    // Material Design Pagination
    function updateAgMaterialPagination() {
        var info = agTable.page.info();
        var start = info.start + 1;
        var end = Math.min(info.start + info.length, info.recordsTotal);
        var total = info.recordsTotal;
        var currentPage = info.page;
        var totalPages = info.pages;
        $('#agPaginationInfo').text(start + '-' + end + ' of ' + total);
        $('#agRowsPerPageSelect').val(info.length);
        $('#agFirstPageBtn').prop('disabled', currentPage === 0);
        $('#agPrevPageBtn').prop('disabled', currentPage === 0);
        $('#agNextPageBtn').prop('disabled', currentPage >= totalPages - 1);
        $('#agLastPageBtn').prop('disabled', currentPage >= totalPages - 1);
    }
    $('#agFirstPageBtn').on('click', function() { agTable.page('first').draw('page'); });
    $('#agPrevPageBtn').on('click', function() { agTable.page('previous').draw('page'); });
    $('#agNextPageBtn').on('click', function() { agTable.page('next').draw('page'); });
    $('#agLastPageBtn').on('click', function() { agTable.page('last').draw('page'); });
    $('#agRowsPerPageSelect').on('change', function() {
        var rowsPerPage = parseInt($(this).val());
        agTable.page.len(rowsPerPage).draw();
    });
    agTable.on('draw', function() {
        updateAgMaterialPagination();
    });
    updateAgMaterialPagination();

    // Filters
    $('#ag-campaign-filter').on('change', function(){
        const val=$(this).val();
        if(val){ agTable.column(2).search('^'+val+'$', true, false).draw(); } else { agTable.column(2).search('').draw(); }
    });

    // Selection
    var $agSelectAll = $('#agSelectAll');
    var $agRowCheckboxes = $('.row-checkbox');
    var $agSelectionBar = $('#agSelectionBar');
    var $agSelectionText = $('#agSelectionText');
    var $agToolbarActions = $('.shadow.bg-white.p-3').first().find('.d-flex.justify-content-between');

    function syncAgSelection(){
        const $rows=$('#adGroupsTable').find('.row-checkbox');
        const checked=$rows.filter(':checked').length;
        const total=$rows.length;
        $agSelectAll.prop('checked', total>0 && checked===total);
        $agSelectAll.prop('indeterminate', checked>0 && checked<total);
        $rows.each(function(){ $(this).closest('tr').toggleClass('row-selected', $(this).is(':checked')); });
        $agSelectionText.text("All " + checked + " selected");
        $agSelectionBar.toggleClass('d-none', checked === 0);
        if ($agToolbarActions.length) {
            $agToolbarActions.toggleClass('d-none', checked > 0);
        }
    }
    $('#agSelectAll').on('change', function(){ const s=$(this).is(':checked'); $('#adGroupsTable').find('.row-checkbox').prop('checked', s); syncAgSelection(); });
    $(document).on('change', '.row-checkbox', syncAgSelection);
    $('#adGroupsTable tbody').on('click', 'tr', function(e){ if($(e.target).is('input,a,button,.material-icons')) return; const $cb=$(this).find('.row-checkbox'); $cb.prop('checked', !$cb.is(':checked')); syncAgSelection(); });
    $('#agSelectionClose').on('click', function () {
        $agRowCheckboxes.prop('checked', false);
        $agSelectAll.prop('checked', false);
        syncAgSelection();
    });
    syncAgSelection();

    function exportTable(format){
        const headers=[]; $('#adGroupsTable thead th').each(function(idx){ if(idx===0) return; headers.push($(this).text().trim()); });
        const rows=[]; agTable.rows({search:'applied'}).every(function(){ const $cells=$(this.node()).find('td'); const row=[]; $cells.each(function(idx){ if(idx===0) return; row.push($(this).text().trim().replace(/\\s+/g,' ')); }); rows.push(row); });
        const csv=[headers.join(',')].concat(rows.map(r=>r.join(','))).join('\\n');
        const mime=format==='excel'?'application/vnd.ms-excel':'text/csv'; const blob=new Blob([csv],{type:mime}); const url=URL.createObjectURL(blob); const a=document.createElement('a'); a.href=url; a.download=format==='excel'?'ad-groups.xls':'ad-groups.csv'; document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
    }
    $('#agExportCsv').on('click', ()=>exportTable('csv'));
    $('#agExportExcel').on('click', ()=>exportTable('excel'));

    function toast(msg){ let $t=$('#agToast'); if(!$t.length){ $t=$('<div id="agToast" class="position-fixed bg-dark text-white px-3 py-2 rounded" style="bottom:20px; right:20px; z-index:1055; opacity:0.92; display:none;"></div>'); $('body').append($t); } $t.text(msg).fadeIn(120); clearTimeout(window._agToastTimer); window._agToastTimer=setTimeout(()=>{$t.fadeOut(200);},1400); }
    $('#agEdit').on('click', ()=>toast('Edit ad groups (placeholder).'));
    $('#agPause').on('click', ()=>toast('Paused selected (placeholder).'));
    $('#agEnable').on('click', ()=>toast('Enabled selected (placeholder).'));
    $('#agRemove').on('click', ()=>toast('Removed selected (placeholder).'));

    const themeObserver = new MutationObserver(applyChartTheme);
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });

    setQuick(30); updateDate();
});
</script>
