<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<!-- Include Modals -->
<?php include("includes/modify-columns-modal.php"); ?>
<?php include("includes/campaign-settings-modal.php"); ?>

<?php
$deviceRows = [
    ['item' => 'Computers', 'category' => 'Device', 'bid_adj' => '—', 'clicks' => 0, 'impr' => 0, 'ctr' => '—', 'cost' => '₹0.00', 'conv' => 0, 'conv_rate' => '0.00%', 'cpa' => '₹0.00'],
    ['item' => 'Mobile phones', 'category' => 'Device', 'bid_adj' => '—', 'clicks' => 0, 'impr' => 0, 'ctr' => '—', 'cost' => '₹0.00', 'conv' => 0, 'conv_rate' => '0.00%', 'cpa' => '₹0.00'],
    ['item' => 'Tablets', 'category' => 'Device', 'bid_adj' => '—', 'clicks' => 0, 'impr' => 0, 'ctr' => '—', 'cost' => '₹0.00', 'conv' => 0, 'conv_rate' => '0.00%', 'cpa' => '₹0.00'],
];

$whenRows = [
    // Empty for now - will show "There are no statistics for the selected date range"
];

$whereRows = [
    // Empty for now - will show "You don't have any placements yet"
];

$matchedRows = [
    // Empty for now - will show "There are no statistics for the selected date range"
];

$summary = [
    'clicks' => 31011,
    'impressions' => 210809,
    'ctr' => '14.71%',
    'cost' => '$21,358.38',
    'conv_rate' => '2.42%',
    'conversions' => 749.00,
    'cpa' => '$28.52',
];

$chartSeries = [
    'clicks' => [4200, 5100, 4800, 5600, 5900, 6200, 6500],
    'impr' => [28000, 30000, 31000, 33000, 34500, 35500, 37000],
    'conv' => [120, 138, 145, 152, 160, 170, 180],
    'cost' => [2800, 3000, 3200, 3400, 3550, 3700, 3900],
];
?>

<style>
.when-where-page {
    --ww-surface: var(--color-white);
    --ww-border: var(--bg-gray2);
    --ww-accent: var(--color-third);
    --ww-success: var(--color-success);
    --ww-warning: var(--color-warning);
    --ww-danger: var(--color-red);
    --ww-muted: var(--color-dark);
    --ww-shadow: var(--shadow);
    background: var(--bg-gray);
}
.when-where-page .hero {
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: var(--ww-surface);
    border: 1px solid var(--ww-border);
    border-radius: 12px;
    box-shadow: var(--ww-shadow);
    padding: 16px;
}
.when-where-page .hero-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    flex-wrap: wrap;
}
.when-where-page .hero-subtitle { color: var(--ww-muted); }
.when-where-page .hero-controls { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.when-where-page .quick-filters { display: flex; gap: 8px; flex-wrap: wrap; }
.when-where-page .pill-btn {
    border: 1px solid var(--ww-border);
    background: var(--ww-surface);
    color: var(--color-first);
    border-radius: 20px;
    padding: 6px 12px;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.when-where-page .pill-btn.active { border-color: var(--ww-accent); color: var(--ww-accent); background: var(--color-active); }
.when-where-page .pill-btn:hover { background: var(--color-hover); }
.when-where-page .date-range-trigger {
    border: 1px solid var(--ww-border);
    border-radius: 8px;
    padding: 8px 12px;
    background: var(--ww-surface);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    min-height: 40px;
}
.when-where-page .date-range-trigger .label { font-weight: 600; }
.when-where-page .select {
    border: 1px solid var(--ww-border);
    border-radius: 8px;
    padding: 8px 12px;
    background: var(--ww-surface);
    color: var(--color-first);
    cursor: pointer;
    min-width: 180px;
}
.when-where-page .toolbar {
    border: 1px solid var(--ww-border);
    border-radius: 8px;
}
.when-where-page .action-btn,
.when-where-page .export-btn,
.when-where-page .bid-btn {
    color: var(--color-first);
    border: 1px solid var(--ww-border);
    background: var(--ww-surface);
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.when-where-page .action-btn:hover,
.when-where-page .export-btn:hover,
.when-where-page .bid-btn:hover { background: var(--color-hover); }
.when-where-page .bid-btn { padding: 4px 8px; border-radius: 20px; font-size: 12px; }
.when-where-page .trend-card {
    background: var(--ww-surface);
    border: 1px solid var(--ww-border);
    border-radius: 12px;
    box-shadow: var(--ww-shadow);
}
.when-where-page .chart-controls { color: var(--ww-muted); cursor: pointer; display: inline-flex; align-items: center; gap: 6px; padding: 4px 6px; border-radius: 6px; transition: background-color 0.15s ease, color 0.15s ease; }
.when-where-page .chart-controls:hover { background: var(--color-hover); color: var(--color-first); }
.when-where-page .chart-footer { border-top: 1px solid var(--ww-border); padding-top: 10px; }
.when-where-page .tabs { display: flex; gap: 8px; border-bottom: 1px solid var(--ww-border); margin-bottom: 12px; }
.when-where-page .tab-btn { padding: 10px 14px; border: none; background: transparent; color: var(--ww-muted); border-bottom: 2px solid transparent; cursor: pointer; font-weight: 600; transition: color 0.15s ease, border-color 0.15s ease; }
.when-where-page .tab-btn.active { border-bottom-color: var(--ww-accent); color: var(--ww-accent); }
/* Use campaigns page table styles */
.when-where-page .ga-table-container {
    border: 1px solid var(--ga-border);
    border-radius: 0;
    overflow-x: auto;
    background: var(--ga-surface);
}

.when-where-page .ga-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    table-layout: fixed;
}

.when-where-page .ga-table th, 
.when-where-page .ga-table td {
    border-right: 1px solid var(--ga-border);
    border-bottom: 1px solid var(--ga-border);
    padding: 8px 12px;
    vertical-align: middle;
    color: var(--ga-text);
}

.when-where-page .ga-table th:last-child, 
.when-where-page .ga-table td:last-child {
    border-right: none;
}

.when-where-page .ga-table th {
    font-weight: 500;
    color: var(--ga-text-muted);
    white-space: normal;
    height: 40px;
    vertical-align: bottom;
    padding-bottom: 8px;
}

.when-where-page .ga-table th.sortable:hover { 
    background: var(--ga-hover); 
    cursor: pointer; 
}

.when-where-page .ga-table tr:hover td { 
    background: var(--ga-hover); 
}

.when-where-page .ga-table .num-col { 
    text-align: right; 
}

.when-where-page .ga-table .center-col {
    text-align: center;
    padding: 8px 4px;
    white-space: nowrap;
    overflow: visible;
}

.when-where-page .ga-total-row td {
    font-weight: 500;
    border-top: 2px solid var(--ga-border);
}

.when-where-page .ga-checkbox {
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

.when-where-page .ga-checkbox:checked {
    background-color: var(--ga-blue);
    border-color: var(--ga-blue);
}

.when-where-page .ga-checkbox:checked::after {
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

.when-where-page .ga-icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 6px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    color: var(--ga-text);
    cursor: pointer;
    font-size: 13px;
    transition: all 0.15s;
}

.when-where-page .ga-icon-btn:hover {
    background: var(--ga-hover);
    border-color: var(--ga-border);
}

.when-where-page .row-selected td { 
    background: var(--ga-surface-selected) !important; 
}

/* Column widths matching campaigns page */
.when-where-page .col-checkbox { 
    width: 40px; 
    min-width: 40px;
    text-align: center; 
    padding: 8px 4px;
}

.when-where-page .col-campaign { 
    width: 280px; 
}

.when-where-page .col-type { 
    width: 120px; 
}

.when-where-page .col-metrics { 
    width: 90px; 
}

.when-where-page .col-cost { 
    width: 100px; 
}

.when-where-page .ga-table-wrapper {
    overflow-x: auto;
}

.when-where-page .ga-table td {
    vertical-align: middle;
    word-wrap: break-word;
    font-size: 12px;
}

.when-where-page .date-popover {
    position: fixed;
    background: var(--ww-surface);
    border: 1px solid var(--ww-border);
    border-radius: 10px;
    box-shadow: var(--ww-shadow);
    padding: 12px;
    width: 260px;
    z-index: 30;
}
.when-where-page .date-popover .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 10px; }
.when-where-page .date-popover input[type="date"] {
    width: 100%;
    border: 1px solid var(--ww-border);
    border-radius: 6px;
    padding: 6px 8px;
    background: var(--ww-surface);
    color: var(--color-first);
}
.when-where-page .shadow.bg-white {
    background: var(--ww-surface) !important;
    border: 1px solid var(--ww-border);
    border-radius: 12px;
    box-shadow: var(--ww-shadow);
}
.when-where-page .fullscreen-card {
    position: fixed;
    inset: 16px;
    z-index: 1060;
    overflow: auto;
    background: var(--bg-gray);
}
.when-where-page .history-list { max-height: 240px; overflow-y: auto; }

/* Dark theme support */
[data-bs-theme="dark"] .when-where-page {
    --ww-surface: var(--ga-surface);
    --ww-border: var(--ga-border);
    --ww-accent: var(--ga-blue);
    --ww-muted: var(--ga-text-muted);
    --ww-shadow: var(--ga-shadow);
    background: var(--ga-bg);
}

[data-bs-theme="dark"] .when-where-page .hero,
[data-bs-theme="dark"] .when-where-page .trend-card,
[data-bs-theme="dark"] .when-where-page .shadow.bg-white {
    background: var(--ga-surface);
    border-color: var(--ga-border);
}

[data-bs-theme="dark"] .when-where-page .pill-btn,
[data-bs-theme="dark"] .when-where-page .date-range-trigger,
[data-bs-theme="dark"] .when-where-page .select,
[data-bs-theme="dark"] .when-where-page .action-btn,
[data-bs-theme="dark"] .when-where-page .export-btn,
[data-bs-theme="dark"] .when-where-page .bid-btn {
    background: var(--ga-surface);
    border-color: var(--ga-border);
    color: var(--ga-text);
}

[data-bs-theme="dark"] .when-where-page .pill-btn.active {
    background: var(--ga-surface-selected);
    border-color: var(--ga-blue);
    color: var(--ga-blue);
}

[data-bs-theme="dark"] .when-where-page .pill-btn:hover,
[data-bs-theme="dark"] .when-where-page .action-btn:hover,
[data-bs-theme="dark"] .when-where-page .export-btn:hover,
[data-bs-theme="dark"] .when-where-page .bid-btn:hover {
    background: var(--ga-surface-hover);
}
</style>

<!-- Main Content Section -->
<section class="main-section d-flex w-100 pb-5 when-where-page">
    <div class="container-fluid webContent position-relative">
        <div class="hero mb-3">
            <div class="hero-header">
                <div>
                    <h4 class="subHeading color-first mb-1">When and where ads showed</h4>
                    <p class="hero-subtitle mb-0">Analyze performance by device, time, and location. Adjust bids confidently.</p>
                </div>
                <div class="hero-controls">
                    <div class="quick-filters">
                        <button class="pill-btn" data-quick="7">Last 7 days</button>
                        <button class="pill-btn" data-quick="30">Last 30 days</button>
                        <button class="pill-btn" data-quick="90">Last 90 days</button>
                        <button class="pill-btn" data-quick="365">Last 1Y</button>
                    </div>
                    <div class="date-range-trigger" id="ww-date-trigger">
                        <span class="material-icons color-dark">calendar_today</span>
                        <span class="label" id="ww-date-label">Sep 1 - 30, 2025</span>
                        <span class="material-icons color-dark">arrow_drop_down</span>
                    </div>
                    <select class="select" id="ww-campaign-select">
                        <option>All campaigns</option>
                        <option>Search - Brand</option>
                        <option>Search - Generic</option>
                        <option>Display - Retargeting</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="trend-card p-3 mb-3" id="trendCard">
            <div class="d-flex justify-content-between flex-wrap gap-2 align-items-center mb-3">
                <div>
                    <div class="fw-semibold color-first">Performance overview</div>
                    <div class="text-muted small" id="ww-banner">Showing all campaigns | Sep 1 - 30, 2025</div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="bid-btn" id="primaryMetricBtn"><span class="material-icons" style="font-size:16px;">show_chart</span> Clicks</button>
                    <button class="bid-btn" id="secondaryMetricBtn"><span class="material-icons" style="font-size:16px;">bar_chart</span> Impressions</button>
                    <div class="chart-controls" id="wwChartType">
                        <span class="material-icons">stacked_line_chart</span><span>Line</span>
                    </div>
                    <div class="chart-controls" id="wwExpand">
                        <span class="material-icons">open_in_full</span><span>Expand</span>
                    </div>
                    <div class="chart-controls" id="wwCollapse">
                        <span class="material-icons">unfold_less</span><span>Collapse</span>
                    </div>
                </div>
            </div>
            <div id="wwChart" style="height:260px;"></div>
            <div class="chart-footer d-flex justify-content-between align-items-center mt-2">
                <div class="text-muted small">Toggle metrics to compare trends.</div>
                <div class="text-muted small">CTR: <?= htmlspecialchars($summary['ctr']) ?> | CPA: <?= htmlspecialchars($summary['cpa']) ?></div>
            </div>
        </div>

        <div class="ga-table-container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2" style="padding: 12px 16px; border-bottom: 1px solid var(--ga-border);">
                <div class="tabs" style="border-bottom: none; margin: 0;">
                    <button class="tab-btn active" data-tab="devices" style="padding: 8px 16px; font-size: 13px; font-weight: 500;">Devices</button>
                    <button class="tab-btn" data-tab="when" style="padding: 8px 16px; font-size: 13px; font-weight: 500;">When ads showed</button>
                    <button class="tab-btn" data-tab="where" style="padding: 8px 16px; font-size: 13px; font-weight: 500;">Where ads showed</button>
                    <button class="tab-btn" data-tab="matched" style="padding: 8px 16px; font-size: 13px; font-weight: 500;">Matched locations</button>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="ga-icon-btn" id="wwSegmentBtn" title="Segment">
                        <span class="material-icons">timeline</span>
                    </button>
                    <button class="ga-icon-btn" id="wwColumnsBtn" title="Modify columns">
                        <span class="material-icons">view_column</span>
                    </button>
                    <button class="ga-icon-btn" id="wwDownloadBtn" title="Download">
                        <span class="material-icons">file_download</span>
                    </button>
                    <button class="ga-icon-btn" id="wwExpandBtn" title="Expand">
                        <span class="material-icons">open_in_full</span>
                    </button>
                    <button class="ga-icon-btn" id="wwCampaignSettingsBtn" title="Campaign settings">
                        <span class="material-icons">settings</span>
                    </button>
                </div>
            </div>

            <!-- Filter and Level Bar -->
            <div class="d-flex align-items-center gap-2" style="padding: 8px 16px; border-bottom: 1px solid var(--ga-border);">
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size: 13px; color: var(--ga-text-muted);">Level: Campaign</span>
                    <button class="ga-icon-btn" id="wwAddFilterBtn" style="font-size: 13px; padding: 4px 8px;">
                        <span class="material-icons" style="font-size:18px;">filter_list</span>
                        <span style="margin-left: 4px;">Add filter</span>
                    </button>
                </div>
            </div>

            <div class="ga-table-wrapper">
                <table class="ga-table" id="wwTable">
                    <thead>
                        <tr id="wwTableHead">
                            <th class="col-checkbox"><input type="checkbox" class="ga-checkbox" id="select-all-ww"></th>
                            <th class="col-campaign sortable">Device</th>
                            <th class="col-type">Level</th>
                            <th class="col-campaign">Added to</th>
                            <th class="center-col">Bid adj.</th>
                            <th class="col-type center-col">Ad group bid adj.</th>
                            <th class="col-metrics num-col sortable">Clicks</th>
                            <th class="col-metrics num-col sortable">Impr.</th>
                            <th class="col-metrics num-col sortable">CTR</th>
                            <th class="col-metrics num-col sortable">Avg. CPC</th>
                            <th class="col-cost num-col sortable">Cost</th>
                            <th class="col-metrics num-col sortable">Conv. rate</th>
                            <th class="col-metrics num-col sortable">Conversions</th>
                            <th class="col-cost num-col sortable">Cost / conv.</th>
                        </tr>
                    </thead>
                    <tbody id="wwTableBody"></tbody>
                </table>
            </div>
            <!-- Pagination Info -->
            <div class="ga-table-footer" style="padding: 12px 16px; border-top: 1px solid var(--ga-border); display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--ga-text-muted);">
                <div id="wwTableInfo">1-3 of 3</div>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <button class="ga-icon-btn" id="wwTablePrev" style="padding: 4px 8px;" disabled>
                        <span class="material-icons" style="font-size: 18px;">chevron_left</span>
                    </button>
                    <button class="ga-icon-btn" id="wwTableNext" style="padding: 4px 8px;">
                        <span class="material-icons" style="font-size: 18px;">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>

        <div id="ww-date-popover" class="date-popover d-none">
            <div class="mb-2">
                <label class="text-muted small">From</label>
                <input type="date" id="ww-date-from" value="2025-09-01">
            </div>
            <div class="mb-2">
                <label class="text-muted small">To</label>
                <input type="date" id="ww-date-to" value="2025-09-30">
            </div>
            <div class="actions">
                <button class="btn btn-sm btn-light" id="ww-date-cancel">Cancel</button>
                <button class="btn btn-sm btn-primary" id="ww-date-apply">Apply</button>
            </div>
        </div>

        <div class="modal fade" id="wwBidModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Adjust bid</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="wwBidForm">
                            <div class="mb-3">
                                <label class="form-label">Target</label>
                                <input type="text" class="form-control" id="wwBidTarget" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="wwBidCategory">
                                    <option>Device</option>
                                    <option>Time</option>
                                    <option>Location</option>
                                </select>
                            </div>
                            <div class="mb-3 d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="wwBidType" id="wwBidPercent" value="percent" checked>
                                    <label class="form-check-label" for="wwBidPercent">Percentage</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="wwBidType" id="wwBidAmount" value="amount">
                                    <label class="form-check-label" for="wwBidAmount">Amount</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Adjustment</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" class="form-control" id="wwBidValue" placeholder="e.g. 10">
                                    <span class="input-group-text" id="wwBidSuffix">%</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reason (required)</label>
                                <textarea class="form-control" id="wwBidReason" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">History</label>
                                <div class="border rounded p-2 history-list" id="wwBidHistory">
                                    <div class="text-muted small">No history yet.</div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="wwBidSave">Save adjustment</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="assets/js/when-where-columns.js"></script>
<script>
$(document).ready(function () {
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

    const datasets = {
        devices: <?php echo json_encode($deviceRows); ?>,
        when: <?php echo json_encode($whenRows); ?>,
        where: <?php echo json_encode($whereRows); ?>,
        matched: <?php echo json_encode($matchedRows); ?>
    };

    const chartData = <?php echo json_encode($chartSeries); ?>;

    const state = {
        tab: 'devices',
        start: '2025-09-01',
        end: '2025-09-30',
        primaryMetric: 'clicks',
        secondaryMetric: 'impr',
        chartType: 'line'
    };

    const $quickBtns = $('.pill-btn');
    const $popover = $('#ww-date-popover');
    const $dateLabel = $('#ww-date-label');
    const $banner = $('#ww-banner');
    const $tableBody = $('#wwTableBody');
    const $table = $('#wwTable');
    const $tableHead = $('#wwTableHead');
    const $primaryBtn = $('#primaryMetricBtn');
    const $secondaryBtn = $('#secondaryMetricBtn');
    const $chartTypeToggle = $('#wwChartType');
    const $expandToggle = $('#wwExpand');
    const $collapseToggle = $('#wwCollapse');
    let wwTable;

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function updateDateUI() {
        const startLabel = formatDate(state.start);
        const endLabel = formatDate(state.end);
        $dateLabel.text(startLabel.replace(/, \d{4}/, '') + ' - ' + endLabel);
        $banner.text(`Showing all campaigns | ${startLabel} - ${endLabel}`);
        $('#ww-date-from').val(state.start);
        $('#ww-date-to').val(state.end);
    }

    function setQuick(days) {
        const endDate = new Date(state.end);
        const startDate = new Date(endDate);
        startDate.setDate(endDate.getDate() - (days - 1));
        state.start = startDate.toISOString().slice(0,10);
        $quickBtns.removeClass('active');
        $quickBtns.filter('[data-quick="'+days+'"]').addClass('active');
        updateDateUI();
    }

    // Chart
    const wwChart = new ApexCharts(document.querySelector("#wwChart"), {
        chart: { type: 'line', height: 260, toolbar: { show: false } },
        series: [],
        stroke: { width: 3, curve: 'smooth' },
        dataLabels: { enabled: false },
        legend: { position: 'top' },
        xaxis: { categories: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] }
    });
    wwChart.render();

    const metricLabels = { clicks: 'Clicks', impr: 'Impr.', conv: 'Conversions', cost: 'Cost' };
    const metricColors = () => {
        const t = themeTokens();
        return { clicks: t.accent, impr: t.success, conv: t.danger, cost: t.warning };
    };

    function refreshChart() {
        const tokens = themeTokens();
        const colors = metricColors();
        const primary = state.primaryMetric;
        const secondary = state.secondaryMetric;
        const series = [
            { name: metricLabels[primary], data: chartData[primary], color: colors[primary] }
        ];
        if (secondary && secondary !== 'none') {
            series.push({ name: metricLabels[secondary], data: chartData[secondary], color: colors[secondary] });
        }
        wwChart.updateOptions({
            chart: { type: state.chartType },
            colors: series.map(s => s.color),
            grid: { borderColor: tokens.border },
            xaxis: { categories: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], labels: { style: { colors: tokens.muted } } },
            yaxis: { labels: { style: { colors: tokens.muted } } },
            legend: { labels: { colors: tokens.text } },
            tooltip: { theme: tokens.mode },
            theme: { mode: tokens.mode }
        });
        wwChart.updateSeries(series.map(s => ({ name: s.name, data: s.data })));
        $primaryBtn.find('span:last').text(metricLabels[primary]);
        $secondaryBtn.find('span:last').text(metricLabels[secondary]);
        $chartTypeToggle.find('span:last').text(state.chartType === 'line' ? 'Line' : 'Bar');
    }

    // Pagination state
    let currentPage = 1;
    const pageSize = 10;
    
    function updatePaginationInfo() {
        const rows = datasets[state.tab] || [];
        const total = rows.length;
        const start = total === 0 ? 0 : ((currentPage - 1) * pageSize) + 1;
        const end = Math.min(currentPage * pageSize, total);
        $('#wwTableInfo').text(total === 0 ? '0' : `${start}-${end} of ${total}`);
        
        $('#wwTablePrev').prop('disabled', currentPage === 1);
        $('#wwTableNext').prop('disabled', end >= total);
    }
    
    function buildTableData(tab) {
        const rows = datasets[tab] || [];
        let html = '';
        
        if (rows.length === 0) {
            // Show empty state message
            const messages = {
                'when': 'There are no statistics for the selected date range. Please select a different date range.',
                'where': 'You don\'t have any placements yet.',
                'matched': 'There are no statistics for the selected date range. Please select a different date range.'
            };
            const message = messages[tab] || 'No data available.';
            const colCount = $tableHead.find('th').length;
            html = `<tr><td colspan="${colCount}" style="text-align: center; padding: 40px 16px; color: var(--ga-text-muted);">${message}</td></tr>`;
            currentPage = 1;
        } else {
            // Paginate rows (but show all if less than pageSize)
            const start = (currentPage - 1) * pageSize;
            const end = start + pageSize;
            const paginatedRows = rows.length <= pageSize ? rows : rows.slice(start, end);
            paginatedRows.forEach((row, idx) => {
                const level = 'Campaign';
                const addedTo = 'Search campaign - Tbs Studio@3 oct';
                const bidAdj = row.bid_adj || '—';
                const adGroupBidAdj = tab === 'devices' ? 'None' : '—';
                const hasData = row.clicks > 0 || row.impr > 0;
                
                html += `
                <tr onclick="if(!event.target.closest('td.center-col')) selectRow(this)" data-item="${row.item}">
                    <td class="center-col" onclick="event.stopPropagation();">
                        <input type="checkbox" class="ga-checkbox row-checkbox" onclick="event.stopPropagation();" onchange="updateSelectAllState();">
                    </td>
                    <td>${row.item}</td>
                    <td>${level}</td>
                    <td>${addedTo}</td>
                    <td class="center-col">
                        ${bidAdj !== '—' && hasData ? `<button class="ga-icon-btn" style="padding: 4px 8px; font-size: 12px; border: 1px solid var(--ga-border);" data-target="${row.item}" data-category="${row.category}" data-current="${bidAdj}">Adjust</button>` : ''}
                        <div style="font-size: 12px; color: var(--ga-text-muted); margin-top: 4px;">${bidAdj}</div>
                    </td>
                    <td class="center-col">${adGroupBidAdj}</td>
                    <td class="num-col">${hasData ? Number(row.clicks).toLocaleString() : '0'}</td>
                    <td class="num-col">${hasData ? Number(row.impr).toLocaleString() : '0'}</td>
                    <td class="num-col">${hasData ? row.ctr : '—'}</td>
                    <td class="num-col">${hasData ? (row.cost ? row.cost.replace('$', '₹').replace('$', '') : '—') : '—'}</td>
                    <td class="num-col">${hasData ? row.cost : '₹0.00'}</td>
                    <td class="num-col">${hasData ? row.conv_rate : '0.00%'}</td>
                    <td class="num-col">${hasData ? Number(row.conv).toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:2}) : '0.00'}</td>
                    <td class="num-col">${hasData ? row.cpa : '₹0.00'}</td>
                </tr>`;
            });
            
        }
        
        $tableBody.html(html);
        
        // Add total row after all rows (not paginated)
        if (rows.length > 0) {
            const totalClicks = rows.reduce((sum, r) => sum + (r.clicks || 0), 0);
            const totalImpr = rows.reduce((sum, r) => sum + (r.impr || 0), 0);
            const totalCost = rows.reduce((sum, r) => {
                const cost = parseFloat((r.cost || '0').replace(/[₹$,]/g, ''));
                return sum + cost;
            }, 0);
            const totalConv = rows.reduce((sum, r) => sum + (r.conv || 0), 0);
            
            const totalRow = `
                <tr class="ga-total-row">
                    <td class="center-col"></td>
                    <td style="font-weight: 500;">Total: Campai...</td>
                    <td></td>
                    <td></td>
                    <td class="center-col"></td>
                    <td class="center-col"></td>
                    <td class="num-col" style="font-weight: 500;">${totalClicks.toLocaleString()}</td>
                    <td class="num-col" style="font-weight: 500;">${totalImpr.toLocaleString()}</td>
                    <td class="num-col">—</td>
                    <td class="num-col">—</td>
                    <td class="num-col" style="font-weight: 500;">₹${totalCost.toFixed(2)}</td>
                    <td class="num-col">${totalClicks > 0 ? ((totalConv / totalClicks) * 100).toFixed(2) + '%' : '0.00%'}</td>
                    <td class="num-col" style="font-weight: 500;">${totalConv.toLocaleString(undefined,{minimumFractionDigits:0,maximumFractionDigits:2})}</td>
                    <td class="num-col">${totalConv > 0 ? '₹' + (totalCost / totalConv).toFixed(2) : '₹0.00'}</td>
                </tr>`;
            $tableBody.append(totalRow);
        }
        
        updatePaginationInfo();
    }
    
    // Pagination handlers
    $('#wwTablePrev').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            buildTableData(state.tab);
        }
    });
    
    $('#wwTableNext').on('click', function() {
        const rows = datasets[state.tab] || [];
        const totalPages = Math.ceil(rows.length / pageSize);
        if (currentPage < totalPages) {
            currentPage++;
            buildTableData(state.tab);
        }
    });
    
    function selectRow(row) {
        // Row selection functionality
        $(row).toggleClass('row-selected');
    }
    
    function updateSelectAllState() {
        const $checkboxes = $('.row-checkbox');
        const checked = $checkboxes.filter(':checked').length;
        const total = $checkboxes.length;
        $('#select-all-ww').prop('checked', total > 0 && checked === total);
        $('#select-all-ww').prop('indeterminate', checked > 0 && checked < total);
    }

    function initTable() {
        // No DataTable needed - using native table with campaigns page styling
        // Sorting will be handled manually if needed
    }
    
    // Manual sorting function
    function sortTable(columnIndex, tableId) {
        const $table = $('#' + tableId);
        const $tbody = $table.find('tbody');
        const $rows = $tbody.find('tr:not(.ga-total-row)').toArray();
        
        $rows.sort((a, b) => {
            const aVal = $(a).find('td').eq(columnIndex).text().trim();
            const bVal = $(b).find('td').eq(columnIndex).text().trim();
            
            // Try to parse as number
            const aNum = parseFloat(aVal.replace(/[₹$,%]/g, ''));
            const bNum = parseFloat(bVal.replace(/[₹$,%]/g, ''));
            
            if (!isNaN(aNum) && !isNaN(bNum)) {
                return aNum - bNum;
            }
            
            return aVal.localeCompare(bVal);
        });
        
        $tbody.empty().append($rows);
        $tbody.append($table.find('.ga-total-row'));
    }

    function exportTable(format) {
        const headers = [];
        $tableHead.find('th').each(function(idx){
            if (idx === 0) return;
            headers.push($(this).text().trim().replace(/\n/g, ' '));
        });
        const rows = [];
        $tableBody.find('tr:not(.ga-total-row)').each(function(){
            const $cells = $(this).find('td');
            const row = [];
            $cells.each(function(idx){
                if (idx === 0) return;
                row.push($(this).text().trim().replace(/\s+/g,' '));
            });
            rows.push(row);
        });
        const csv = [headers.join(',')].concat(rows.map(r => r.join(','))).join('\n');
        const mime = format === 'excel' ? 'application/vnd.ms-excel' : 'text/csv';
        const blob = new Blob([csv], { type: mime });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = format === 'excel' ? 'when-where.xls' : 'when-where.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    // Quick filters
    $quickBtns.on('click', function(){
        const days = parseInt($(this).data('quick'),10);
        state.end = state.end; // keep end date
        setQuick(days);
    });

    $('#ww-date-trigger').on('click', function(){
        const trigger = $(this);
        const offset = trigger.offset();
        $popover.toggleClass('d-none');
        if (!$popover.hasClass('d-none')) {
            $popover.css({ top: offset.top + trigger.outerHeight() + 6, left: offset.left });
        }
    });
    $('#ww-date-cancel').on('click', function(){ $popover.addClass('d-none'); });
    $('#ww-date-apply').on('click', function(){
        const from = $('#ww-date-from').val();
        const to = $('#ww-date-to').val();
        if (from && to && new Date(from) <= new Date(to)) {
            state.start = from;
            state.end = to;
            $quickBtns.removeClass('active');
            updateDateUI();
        }
        $popover.addClass('d-none');
    });
    $(document).on('click', function(e){
        if (!$(e.target).closest('#ww-date-trigger, #ww-date-popover').length) {
            $popover.addClass('d-none');
        }
    });

    // Tab switching
    $('.tab-btn').on('click', function(){
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        state.tab = $(this).data('tab');
        currentPage = 1; // Reset to first page on tab change
        updateTableHeadersForTab(state.tab);
        buildTableData(state.tab);
        initTable();
    });

    // Update table headers based on tab
    function updateTableHeadersForTab(tab) {
        const headers = {
            'devices': [
                { text: '', class: 'col-checkbox' },
                { text: 'Device', class: 'col-campaign sortable', onclick: "sortTable(1, 'wwTable')" },
                { text: 'Level', class: 'col-type' },
                { text: 'Added to', class: 'col-campaign' },
                { text: 'Bid adj.', class: 'center-col' },
                { text: 'Ad group bid adj.', class: 'col-type center-col' },
                { text: 'Clicks', class: 'col-metrics num-col sortable', onclick: "sortTable(6, 'wwTable')" },
                { text: 'Impr.', class: 'col-metrics num-col sortable', onclick: "sortTable(7, 'wwTable')" },
                { text: 'CTR', class: 'col-metrics num-col sortable', onclick: "sortTable(8, 'wwTable')" },
                { text: 'Avg. CPC', class: 'col-metrics num-col sortable', onclick: "sortTable(9, 'wwTable')" },
                { text: 'Cost', class: 'col-cost num-col sortable', onclick: "sortTable(10, 'wwTable')" },
                { text: 'Conv. rate', class: 'col-metrics num-col sortable', onclick: "sortTable(11, 'wwTable')" },
                { text: 'Conversions', class: 'col-metrics num-col sortable', onclick: "sortTable(12, 'wwTable')" },
                { text: 'Cost / conv.', class: 'col-cost num-col sortable', onclick: "sortTable(13, 'wwTable')" }
            ],
            'when': [
                { text: '', class: 'col-checkbox' },
                { text: 'Day', class: 'col-campaign sortable', onclick: "sortTable(1, 'wwTable')" },
                { text: 'Hour', class: 'col-type' },
                { text: 'Level', class: 'col-type' },
                { text: 'Added to', class: 'col-campaign' },
                { text: 'Bid adj.', class: 'center-col' },
                { text: 'Clicks', class: 'col-metrics num-col sortable', onclick: "sortTable(6, 'wwTable')" },
                { text: 'Impr.', class: 'col-metrics num-col sortable', onclick: "sortTable(7, 'wwTable')" },
                { text: 'CTR', class: 'col-metrics num-col sortable', onclick: "sortTable(8, 'wwTable')" },
                { text: 'Avg. CPC', class: 'col-metrics num-col sortable', onclick: "sortTable(9, 'wwTable')" },
                { text: 'Cost', class: 'col-cost num-col sortable', onclick: "sortTable(10, 'wwTable')" },
                { text: 'Conv. rate', class: 'col-metrics num-col sortable', onclick: "sortTable(11, 'wwTable')" },
                { text: 'Conversions', class: 'col-metrics num-col sortable', onclick: "sortTable(12, 'wwTable')" },
                { text: 'Cost / conv.', class: 'col-cost num-col sortable', onclick: "sortTable(13, 'wwTable')" }
            ],
            'where': [
                { text: '', class: 'col-checkbox' },
                { text: 'Placement', class: 'col-campaign sortable', onclick: "sortTable(1, 'wwTable')" },
                { text: 'Type', class: 'col-type' },
                { text: 'Ad group', class: 'col-campaign' },
                { text: 'Level', class: 'col-type' },
                { text: 'Added to', class: 'col-campaign' },
                { text: 'Clicks', class: 'col-metrics num-col sortable', onclick: "sortTable(6, 'wwTable')" },
                { text: 'Impr.', class: 'col-metrics num-col sortable', onclick: "sortTable(7, 'wwTable')" },
                { text: 'CTR', class: 'col-metrics num-col sortable', onclick: "sortTable(8, 'wwTable')" },
                { text: 'Avg. CPC', class: 'col-metrics num-col sortable', onclick: "sortTable(9, 'wwTable')" },
                { text: 'Cost', class: 'col-cost num-col sortable', onclick: "sortTable(10, 'wwTable')" },
                { text: 'Conv. rate', class: 'col-metrics num-col sortable', onclick: "sortTable(11, 'wwTable')" },
                { text: 'Conversions', class: 'col-metrics num-col sortable', onclick: "sortTable(12, 'wwTable')" },
                { text: 'Cost / conv.', class: 'col-cost num-col sortable', onclick: "sortTable(13, 'wwTable')" }
            ],
            'matched': [
                { text: '', class: 'col-checkbox' },
                { text: 'Matched location', class: 'col-campaign sortable', onclick: "sortTable(1, 'wwTable')" },
                { text: 'Level', class: 'col-type' },
                { text: 'Added to', class: 'col-campaign' },
                { text: 'Bid adj.', class: 'center-col' },
                { text: 'Added/Excluded', class: 'col-type center-col' },
                { text: 'Clicks', class: 'col-metrics num-col sortable', onclick: "sortTable(6, 'wwTable')" },
                { text: 'Impr.', class: 'col-metrics num-col sortable', onclick: "sortTable(7, 'wwTable')" },
                { text: 'CTR', class: 'col-metrics num-col sortable', onclick: "sortTable(8, 'wwTable')" },
                { text: 'Avg. CPC', class: 'col-metrics num-col sortable', onclick: "sortTable(9, 'wwTable')" },
                { text: 'Cost', class: 'col-cost num-col sortable', onclick: "sortTable(10, 'wwTable')" },
                { text: 'Conv. rate', class: 'col-metrics num-col sortable', onclick: "sortTable(11, 'wwTable')" },
                { text: 'Conversions', class: 'col-metrics num-col sortable', onclick: "sortTable(12, 'wwTable')" },
                { text: 'Cost / conv.', class: 'col-cost num-col sortable', onclick: "sortTable(13, 'wwTable')" }
            ]
        };
        
        const tabHeaders = headers[tab] || headers['devices'];
        $tableHead.empty();
        
        tabHeaders.forEach((header, idx) => {
            if (idx === 0) {
                $tableHead.append(`<th class="${header.class}"><input type="checkbox" class="ga-checkbox" id="select-all-ww"></th>`);
            } else {
                const onclick = header.onclick ? `onclick="${header.onclick}"` : '';
                $tableHead.append(`<th class="${header.class}" ${onclick}>${header.text}</th>`);
            }
        });
    }

    // Metrics toggles
    function cycleMetric(current) {
        const order = ['clicks','impr','conv','cost'];
        const idx = order.indexOf(current);
        return order[(idx + 1) % order.length];
    }
    $primaryBtn.on('click', function(){
        state.primaryMetric = cycleMetric(state.primaryMetric);
        refreshChart();
    });
    $secondaryBtn.on('click', function(){
        state.secondaryMetric = cycleMetric(state.secondaryMetric);
        if (state.secondaryMetric === state.primaryMetric) {
            state.secondaryMetric = cycleMetric(state.secondaryMetric);
        }
        refreshChart();
    });

    $chartTypeToggle.on('click', function(){
        state.chartType = state.chartType === 'line' ? 'bar' : 'line';
        refreshChart();
    });
    $expandToggle.on('click', function(){
        $('#trendCard').toggleClass('fullscreen-card');
    });
    $collapseToggle.on('click', function(){
        $('#trendCard').toggleClass('d-none');
    });

    // Bid modal
    const bidModal = new bootstrap.Modal(document.getElementById('wwBidModal'));
    const $history = $('#wwBidHistory');

    function appendHistory(target, value, type, reason, category) {
        const time = new Date().toLocaleString();
        if ($history.find('.text-muted').length) $history.empty();
        $history.prepend(`<div class="small mb-2"><strong>${target}</strong> (${category}): ${value} (${type}) - ${reason}<br><span class="text-muted">${time}</span></div>`);
    }

    $(document).on('click', '.ga-icon-btn[data-target]', function(e){
        e.stopPropagation();
        const target = $(this).data('target');
        const category = $(this).data('category');
        const current = $(this).data('current') || '0%';
        $('#wwBidTarget').val(target);
        $('#wwBidCategory').val(category);
        $('#wwBidValue').val(parseFloat(current) || '');
        $('#wwBidPercent').prop('checked', true);
        $('#wwBidSuffix').text('%');
        $('#wwBidReason').val('');
        $('#wwBidSave').data('row', $(this).closest('tr'));
        bidModal.show();
    });
    
    // Make sortable headers clickable
    $(document).on('click', '.ga-table th.sortable', function() {
        const columnIndex = $(this).index();
        sortTable(columnIndex, 'wwTable');
    });

    $('input[name="wwBidType"]').on('change', function(){
        $('#wwBidSuffix').text(this.value === 'percent' ? '%' : '$');
    });

    $('#wwBidSave').on('click', function(){
        const value = $('#wwBidValue').val();
        const reason = $('#wwBidReason').val().trim();
        if (!reason) { $('#wwBidReason')[0].reportValidity(); return; }
        const type = $('input[name="wwBidType"]:checked').val();
        const suffix = type === 'percent' ? '%' : '$';
        const display = (value || 0) + suffix;
        const category = $('#wwBidCategory').val();
        const $row = $(this).data('row');
        if ($row && $row.length) {
            $row.find('.ga-icon-btn[data-target]').data('current', display);
            $row.find('td.center-col').eq(0).find('div').last().text(display);
        }
        appendHistory($('#wwBidTarget').val(), display, type, reason, category);
        bidModal.hide();
    });

    // Row selection
    function syncSelection() {
        const $rows = $tableBody.find('.row-checkbox');
        const checked = $rows.filter(':checked').length;
        const total = $rows.length;
        $('#select-all-ww').prop('checked', total > 0 && checked === total);
        $('#select-all-ww').prop('indeterminate', checked > 0 && checked < total);
        $rows.each(function () {
            $(this).closest('tr').toggleClass('row-selected', $(this).is(':checked'));
        });
    }
    $(document).on('change', '#select-all-ww', function () {
        const state = $(this).is(':checked');
        $tableBody.find('.row-checkbox').prop('checked', state);
        $tableBody.find('tr:not(.ga-total-row)').each(function() {
            if (state) {
                $(this).addClass('row-selected');
            } else {
                $(this).removeClass('row-selected');
            }
        });
        syncSelection();
    });
    $(document).on('change', '.row-checkbox', function () { 
        syncSelection();
        updateSelectAllState();
    });

    // Export
    $('#wwDownloadBtn').on('click', function(){ exportTable('csv'); });

    // Modals
    $('#wwColumnsBtn').on('click', function(){
        const tabTitles = {
            devices: 'Modify columns for devices',
            when: 'Modify columns for when ads showed',
            where: 'Modify columns for where ads showed',
            matched: 'Modify columns for matched locations'
        };
        $('#columnsModalTitle').text(tabTitles[state.tab] || 'Modify columns');
        $('#modifyColumnsModal').addClass('show');
    });

    $('#closeColumnsModal, #cancelColumnsModal').on('click', function(){
        $('#modifyColumnsModal').removeClass('show');
    });

    $('#applyColumnsModal').on('click', function(){
        // Apply column changes here
        $('#modifyColumnsModal').removeClass('show');
    });

    $('#wwCampaignSettingsBtn').on('click', function(){
        $('#campaignSettingsModal').addClass('show');
    });

    $('#closeCampaignSettings, #cancelCampaignSettings').on('click', function(){
        $('#campaignSettingsModal').removeClass('show');
    });

    $('#saveCampaignSettings').on('click', function(){
        // Save campaign settings here
        $('#campaignSettingsModal').removeClass('show');
    });

    // Close modals on backdrop click
    $('.ga-columns-modal-backdrop, .ga-campaign-settings-backdrop').on('click', function(){
        $(this).closest('.ga-columns-modal, .ga-campaign-settings-modal').removeClass('show');
    });


    // Init
    setQuick(30);
    updateTableHeadersForTab(state.tab);
    buildTableData(state.tab);
    initTable();
    refreshChart();
    syncSelection();
});
</script>




