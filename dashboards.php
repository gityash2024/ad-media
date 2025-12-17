<?php include("includes/header.php"); ?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<?php
$dashboards = [
    ['name' => 'Dashboard', 'owner' => '8', 'description' => '', 'created' => 'Sep 24, 2025'],
    ['name' => 'Sample', 'owner' => '8', 'description' => '', 'created' => 'Sep 24, 2025'],
    ['name' => 'Starter Dashboard', 'owner' => '7', 'description' => '(this account)', 'created' => 'May 8, 2023'],
];

$scorecards = [
    ['label' => 'Cost', 'value' => '$2.69K'],
    ['label' => 'Interactions', 'value' => '701'],
    ['label' => 'Interaction rate', 'value' => '1.40%'],
    ['label' => 'Impr.', 'value' => '50.1K'],
];

$lineSeries = [
    'name' => 'Interactions',
    'data' => [120, 160, 140, 180, 150, 190, 170, 210, 180, 200, 220, 210, 230, 190],
];

$dailyCost = [
    ['date' => 'Sep 15', 'Mobile phones' => 45, 'Tablets' => 22, 'Desktop' => 30, 'Computers' => 18],
    ['date' => 'Sep 22', 'Mobile phones' => 60, 'Tablets' => 30, 'Desktop' => 40, 'Computers' => 22],
    ['date' => 'Sep 29', 'Mobile phones' => 80, 'Tablets' => 40, 'Desktop' => 50, 'Computers' => 28],
];

$interactionByDevice = [
    ['device' => 'Mobile phones', 'interactions' => 420, 'cost' => 1200],
    ['device' => 'Tablets', 'interactions' => 180, 'cost' => 600],
    ['device' => 'Desktop', 'interactions' => 95, 'cost' => 220],
    ['device' => 'Computers', 'interactions' => 65, 'cost' => 150],
];

$campaignPerformance = [
    ['name' => 'Exx13', 'ctr' => '3.04%', 'clicks' => 93, 'ctr2' => '3.06%', 'clicks2' => 22],
    ['name' => 'Exx32', 'ctr' => '5.21%', 'clicks' => 71, 'ctr2' => '6.00%', 'clicks2' => 23],
    ['name' => 'AJAX-PA', 'ctr' => '1.11%', 'clicks' => 29, 'ctr2' => '0.31%', 'clicks2' => 3],
    ['name' => 'Test-1', 'ctr' => '3.13%', 'clicks' => 12, 'ctr2' => '6.00%', 'clicks2' => 22],
];
?>

<style>
    .dashboards-page .chip {
        background: var(--bg-gray);
        border-radius: 16px;
        padding: 6px 10px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .dashboards-page .action-btn {
        color: var(--color-first);
        border: 1px solid var(--bg-gray2);
        background: var(--color-white);
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 13px;
    }

    .dashboards-page .table-hover tbody tr:hover {
        background: var(--color-hover);
    }

    .dashboards-page .row-selected {
        background: var(--color-active) !important;
    }

    .dashboards-page .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }

    .dashboards-page .scorecard {
        border: 1px solid var(--bg-gray2);
        border-radius: 8px;
        padding: 12px;
        background: var(--color-white);
    }

    .dashboards-page .chart-card {
        border: 1px solid var(--bg-gray2);
        border-radius: 8px;
        background: var(--color-white);
    }

    .dashboards-page .toolbar {
        border: 1px solid var(--bg-gray2);
        border-radius: 8px;
    }

    .dashboards-page .icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid var(--bg-gray2);
        background: var(--color-white);
    }

    .dashboards-page .placeholder-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
    }

    .dashboards-page .placeholder-tile {
        background: var(--bg-gray1);
        border-radius: 6px;
        height: 120px;
    }

    .dashboards-page .dashboards-table-wrapper {
        overflow-x: auto;
        /* border: 1px solid var(--bg-gray2); */
        /* border-radius: 8px; */
        background: var(--color-white);
    }

    .dashboards-page .dashboards-table {
        min-width: 820px;
        border-collapse: collapse;
    }

    .dashboards-page .dashboards-table thead th {
        position: sticky;
        top: 0;
        background: var(--bg-light-gray);
        border-bottom: 1px solid var(--bg-gray2);
        font-weight: 600;
    }

    .dashboards-page .dashboards-table th,
    .dashboards-page .dashboards-table td {
        border-bottom: 1px solid var(--bg-gray2);
    }

    .dashboards-page .dashboards-table tbody tr:hover {
        background: var(--color-hover);
    }

    .dashboards-page .dashboards-table .row-selected {
        background: var(--color-active);
    }

    .dashboards-page .dashboards-table .form-check-input {
        border-color: var(--color-dark);
        cursor: pointer;
    }

    .dashboards-page .dashboards-table a {
        color: var(--color-third);
    }

    @media (max-width: 992px) {

        .dashboards-page .toolbar,
        .dashboards-page .header-title .d-flex {
            gap: 10px;
        }

        .dashboards-page .toolbar .btn,
        .dashboards-page .header-title .icon-btn {
            width: 36px;
            height: 36px;
        }

        .dashboards-page .card-grid {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .dashboards-page .chart-card,
        .dashboards-page .scorecard {
            width: 100%;
        }

        #dashboardDetailView .d-flex.flex-wrap {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 576px) {
        .dashboards-page .chip {
            width: 100%;
        }

        .dashboards-page .account-chip {
            width: 100%;
            justify-content: space-between;
        }

        .dashboards-page .card-grid {
            grid-template-columns: 1fr;
        }

        .dashboards-page .toolbar {
            flex-wrap: wrap;
        }

        #dashboardDetailView .d-flex.align-items-center.justify-content-between {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* extra css */
    .button-rep-container {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    /* left group */
    .button-rep-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* right group (buttons) */
    .button-rep-right {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Desktop → Move right group to the right side */
    @media (min-width: 992px) {
        .button-rep-container {
            justify-content: end;
        }
    }

    .button-rep-item {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        background: #f2f2f2;
        border-radius: 6px;
        border: 1px solid #ddd;
        cursor: pointer;
        font-size: 14px;
    }

    .button-rep-title {
        font-size: 18px;
        font-weight: 600;
        background: none !important;
        border: none !important;
        padding: 0 !important;
    }


    .edit-icon {
        cursor: pointer;
        background: none !important;
        border: none !important;
        padding: 0 !important;
    }

    .btn-cancel {
        background: #f8f9fa;
        border-color: #c1c1c1;
    }

    .btn-save {
        background: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }

    .btn-saveas {
        background: #e7f1ff;
        border-color: #0d6efd;
        color: #0652dd;
    }

    @media (max-width: 576px) {
        .button-rep-item {
            font-size: 13px;
            padding: 5px 10px;
        }
    }
</style>

<section class="main-section d-flex w-100 pb-5 dashboards-page">
    <div class="container-fluid webContent">
        <div class="row">
            <div class="col-12">
                <div class="header-title">
                    <div class="d-flex flex-wrap align-items-center justify-content-between py-3">
                        <div>
                            <h4 class="subHeading color-first mb-2">Dashboards</h4>
                        </div>
                    </div>
                </div>

                <!-- List view -->
                <div class="dashboards-table-wrapper table-shell mb-4" id="dashboardListView">
                    <div class="d-flex align-items-center p-2">
                        <button class="btn btn-first btn-dark d-flex align-items-center justify-content-center"
                            id="addDashboardBtn" style="width:40px; height:40px; border-radius:50%; padding:0;">
                            <span class="material-icons color-white">add</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dashboardsTable">
                            <thead>
                                <tr>
                                    <th style="width:40px;" class="text-center"></th>
                                    <th>Dashboard</th>
                                    <th class="text-start">Owner</th>
                                    <th>Description</th>
                                    <th class="text-start">Creation Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dashboards as $dash): ?>
                                    <tr>
                                        <td class="text-center">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input row-checkbox" type="checkbox"
                                                    aria-label="Select <?= htmlspecialchars($dash['name']) ?>">
                                            </div>
                                        </td>
                                        <td><a href="javascript:void(0)"
                                                class="text-decoration-none color-third dash-row-link"><?= htmlspecialchars($dash['name']) ?></a>
                                        </td>
                                        <td class="text-start"><?= htmlspecialchars($dash['owner']) ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($dash['description']) ?></td>
                                        <td class="text-start"><?= htmlspecialchars($dash['created']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Detail / view builder -->
                <div class="shadow bg-white p-3 mb-4 d-none" id="dashboardDetailView">
                    <div class="d-flex gap-2 mb-2 mb-lg-0">
                        <button class="button-rep-item icon-btn" id="backToList">
                            <span class="material-icons">arrow_back</span>
                        </button>
                        <h5 class="button-rep-item button-rep-title" id="detailTitle">Starter Dashboard</h5>
                        <span class="material-icons button-rep-item edit-icon">edit</span>
                    </div>
                    <div class="button-rep-container">
                        <button class="button-rep-item">Undo</button>
                        <button class="button-rep-item">Redo</button>
                        <button class="button-rep-item">Filter</button>

                        <button class="button-rep-item btn-cancel">Cancel</button>
                        <button class="button-rep-item btn-save">Save</button>
                        <button class="button-rep-item btn-saveas">Save as</button>
                    </div>



                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="chip">All time</div>
                        <div class="account-chip">
                            <span class="material-icons text-secondary">calendar_today</span>
                            <span>Mar 7, 2008 - Sep 30, 2025</span>
                            <span class="material-icons text-secondary">arrow_drop_down</span>
                        </div>
                    </div>

                    <!-- Scorecards -->
                    <div class="card-grid mb-3">
                        <?php foreach ($scorecards as $card): ?>
                            <div class="scorecard">
                                <div class="text-muted small mb-1"><?= htmlspecialchars($card['label']) ?></div>
                                <div class="fw-bold fs-5"><?= htmlspecialchars($card['value']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Charts row -->
                    <div class="row g-3 mb-3">
                        <div class="col-lg-6">
                            <div class="chart-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold text-secondary">Daily cost by device</div>
                                    <span class="text-muted small">Last 30 days</span>
                                </div>
                                <div id="dailyCostChart" style="height:240px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="chart-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold text-secondary">Note</div>
                                    <span class="text-muted small">Last 30 days</span>
                                </div>
                                <div class="text-muted small">We’ve built this starter dashboard for you! Create your
                                    own dashboard and add widgets like scorecards, tables, charts, and filters.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-lg-4">
                            <div class="chart-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold text-secondary">Interaction rate and cost by device</div>
                                    <span class="text-muted small">Last 30 days</span>
                                </div>
                                <div id="interactionRateChart" style="height:220px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold text-secondary">Interactions by device</div>
                                    <span class="text-muted small">Last 30 days</span>
                                </div>
                                <div id="interactionsPie" style="height:220px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold text-secondary">Interaction trend</div>
                                    <span class="text-muted small">Last 30 days</span>
                                </div>
                                <div id="interactionLine" style="height:220px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="chart-card p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-semibold text-secondary">Campaign performance by device</div>
                            <span class="text-muted small">Last 30 days</span>
                        </div>
                        <div class="table-responsive">
                            <div class="material-table">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Campaign</th>
                                            <th class="text-end">CTR</th>
                                            <th class="text-end">Clicks</th>
                                            <th class="text-end">CTR</th>
                                            <th class="text-end">Clicks</th>
                                            <th class="text-end">CTR</th>
                                            <th class="text-end">Clicks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($campaignPerformance as $row): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['name']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['ctr']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['clicks']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['ctr2']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['clicks2']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['ctr']) ?></td>
                                                <td class="text-end"><?= htmlspecialchars($row['clicks2']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr class="fw-semibold">
                                            <td>Total</td>
                                            <td class="text-end">3.2%</td>
                                            <td class="text-end">12</td>
                                            <td class="text-end">3.2%</td>
                                            <td class="text-end">467</td>
                                            <td class="text-end">6.6%</td>
                                            <td class="text-end">22</td>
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
</section>

<?php include("includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    $(document).ready(function () {
        function showToast(message) {
            var $toast = $('#dashToast');
            if (!$toast.length) {
                $toast = $('<div id="dashToast" class="position-fixed bg-dark text-white px-3 py-2 rounded" style="bottom:20px; right:20px; z-index:1055; opacity:0.92; display:none;"></div>');
                $('body').append($toast);
            }
            $toast.text(message).fadeIn(120);
            clearTimeout(window._dashToastTimer);
            window._dashToastTimer = setTimeout(function () { $toast.fadeOut(200); }, 1600);
        }

        function syncSelection() {
            var $rows = $('#dashboardsTable').find('.row-checkbox');
            var checked = $rows.filter(':checked').length;
            var total = $rows.length;
            $('#selectAllDashboards').prop('checked', total > 0 && checked === total);
            $('#selectAllDashboards').prop('indeterminate', checked > 0 && checked < total);
            $rows.each(function () {
                $(this).closest('tr').toggleClass('row-selected', $(this).is(':checked'));
            });
        }

        $(document).on('change', '#selectAllDashboards', function () {
            var state = $(this).is(':checked');
            $('#dashboardsTable').find('.row-checkbox').prop('checked', state);
            syncSelection();
        });



        var dashTable = $('#dashboardsTable').DataTable({
            searching: true,
            paging: true,
            info: true,
            lengthChange: true,
            pageLength: 10,
            order: [[4, 'desc']],
            dom: 't<"dt-bottom d-flex justify-content-end mt-2"i>',
            columnDefs: [
                { orderable: true, targets: 0 },
                { className: 'text-center', targets: [0] },
                { className: 'text-start', targets: [4] }
            ],
            language: {
                info: "_START_ - _END_ of _TOTAL_",
                // paginate: {
                //     previous: "<i class='material-icons'>chevron_left</i>",
                //     next: "<i class='material-icons'>chevron_right</i>"
                // }
            }
        });

        $(document).on('change', '.row-checkbox', function () {
            syncSelection();
        });

        $('#dashboardsTable tbody').on('click', 'tr', function (e) {
            if ($(e.target).is('input, a, button, .material-icons')) return;
            var $cb = $(this).find('.row-checkbox');
            $cb.prop('checked', !$cb.is(':checked'));
            syncSelection();
        });
        syncSelection();

        $('#addDashboardBtn').on('click', function () {
            window.location.href = "newmodal.php";
            // showToast('Add dashboard (dummy action).');
        });
        $('#addFilterBtn').on('click', function () {
            showToast('Add filter (dummy action).');
        });

        $(document).on('click', '.js-dash-action', function () {
            var action = $(this).data('action') || 'action';
            showToast(action.charAt(0).toUpperCase() + action.slice(1) + ' clicked.');
        });

        $('.dash-row-link').on('click', function () {
            $('#dashboardListView').addClass('d-none');
            $('#dashboardDetailView').removeClass('d-none');
            $('#detailTitle').text($(this).text());
        });
        $('#backToList').on('click', function () {
            $('#dashboardDetailView').addClass('d-none');
            $('#dashboardListView').removeClass('d-none');
        });

        // Charts
        var dailyCostSeries = [
            {
                name: 'Mobile phones',
                data: <?= json_encode(array_column($dailyCost, 'Mobile phones')) ?>
            },
            {
                name: 'Tablets',
                data: <?= json_encode(array_column($dailyCost, 'Tablets')) ?>
            },
            {
                name: 'Desktop',
                data: <?= json_encode(array_column($dailyCost, 'Desktop')) ?>
            },
            {
                name: 'Computers',
                data: <?= json_encode(array_column($dailyCost, 'Computers')) ?>
            }
        ];
        var dailyCostOptions = {
            chart: { type: 'line', height: 240, toolbar: { show: false } },
            series: dailyCostSeries,
            xaxis: { categories: <?= json_encode(array_column($dailyCost, 'date')) ?> },
            stroke: { width: 3 },
            markers: { size: 4 },
            legend: { position: 'top' }
        };
        new ApexCharts(document.querySelector("#dailyCostChart"), dailyCostOptions).render();

        var interactionRateOptions = {
            chart: { type: 'bar', height: 220, stacked: false, toolbar: { show: false } },
            series: [
                { name: 'Interaction rate', data: <?= json_encode(array_column($interactionByDevice, 'interactions')) ?> },
                { name: 'Cost', data: <?= json_encode(array_column($interactionByDevice, 'cost')) ?> }
            ],
            xaxis: { categories: <?= json_encode(array_column($interactionByDevice, 'device')) ?> },
            legend: { position: 'top' },
            dataLabels: { enabled: false }
        };
        new ApexCharts(document.querySelector("#interactionRateChart"), interactionRateOptions).render();

        var pieOptions = {
            chart: { type: 'donut', height: 220, toolbar: { show: false } },
            labels: <?= json_encode(array_column($interactionByDevice, 'device')) ?>,
            series: <?= json_encode(array_column($interactionByDevice, 'interactions')) ?>,
            legend: { position: 'right' },
            dataLabels: { enabled: false }
        };
        new ApexCharts(document.querySelector("#interactionsPie"), pieOptions).render();

        var interactionLineOptions = {
            chart: { type: 'line', height: 220, toolbar: { show: false } },
            series: [<?= json_encode($lineSeries) ?>],
            xaxis: { categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] },
            stroke: { width: 3 },
            dataLabels: { enabled: false },
            legend: { show: false }
        };
        new ApexCharts(document.querySelector("#interactionLine"), interactionLineOptions).render();
    });
</script>