<?php
$viewFilters = [
    ['label' => 'View (2 filters)', 'value' => 'All campaigns'],
    ['label' => 'Campaigns (35)', 'value' => 'Select a campaign'],
];

$filterPills = [
    'Campaign status: All',
    'Ad group status: Enabled, Paused',
];

$attentionCampaigns = [
    [
        'id' => '15881',
        'status' => 'Eligible (Limited)',
        'issue' => 'Your website is missing a Google tag, +4 more issues',
    ],
    [
        'id' => '15881',
        'status' => 'Eligible (Limited)',
        'issue' => 'Your website is missing a Google tag, +4 more issues',
    ],
    [
        'id' => '15881_1',
        'status' => 'Eligible (Limited)',
        'issue' => 'Your website is missing a Google tag, +4 more issues',
    ],
];

$ranges = [
    'last7' => [
        'label' => 'Last 7 days',
        'period' => 'Sep 23 - 29, 2025',
        'compare' => 'Sep 16 - 22, 2025',
        'metrics' => [
            'conversions' => ['change' => -1.91, 'total' => 280.51],
            'cost' => ['change' => -25.39, 'total' => 7870],
            'cpa' => ['value' => 28.06, 'currentTarget' => '--', 'averageTarget' => '--'],
        ],
    ],
    'last28' => [
        'label' => 'Last 28 days',
        'period' => 'Sep 2 - 29, 2025',
        'compare' => 'Aug 5 - Sep 1, 2025',
        'metrics' => [
            'conversions' => ['change' => 2.45, 'total' => 1085.12],
            'cost' => ['change' => -12.8, 'total' => 31340],
            'cpa' => ['value' => 29.14, 'currentTarget' => '--', 'averageTarget' => '--'],
        ],
    ],
];

$chartData = [
    'last7' => [
        'labels' => [
            'Sep 16, 2025',
            'Sep 17, 2025',
            'Sep 18, 2025',
            'Sep 19, 2025',
            'Sep 20, 2025',
            'Sep 21, 2025',
            'Sep 22, 2025',
            'Sep 23, 2025',
            'Sep 24, 2025',
            'Sep 25, 2025',
            'Sep 26, 2025',
            'Sep 27, 2025',
            'Sep 28, 2025',
            'Sep 29, 2025',
        ],
        'conversions' => [34, 31, 29, 27, 25.73, 28, 30, 31, 34, 29, 33, 32, 30, 28],
        'cost' => [32, 29, 27, 25, 24, 22, 24.5, 26, 25, 27.5, 23, 21.5, 22.5, 21.5],
    ],
    'last28' => [
        'labels' => [
            'Sep 2, 2025',
            'Sep 5, 2025',
            'Sep 8, 2025',
            'Sep 11, 2025',
            'Sep 14, 2025',
            'Sep 17, 2025',
            'Sep 20, 2025',
            'Sep 23, 2025',
            'Sep 26, 2025',
            'Sep 29, 2025',
        ],
        'conversions' => [28, 29, 27, 24, 26, 25, 27, 30, 31, 32],
        'cost' => [23, 22, 21, 20, 19, 20, 19.5, 20.5, 21, 20],
    ],
];

$performanceHighlights = [
    'campaigns' => [
        'topPerformers' => [
            ['name' => '15881', 'value' => 98.00],
            ['name' => '15881', 'value' => 88.00],
            ['name' => '15881', 'value' => 57.00],
        ],
        'increases' => [
            ['name' => '15881', 'change' => '+35%', 'delta' => '+32.14', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => '15881', 'change' => '-10%', 'delta' => '-11.71', 'note' => 'incl. projected'],
            ['name' => '15881', 'change' => '-6%', 'delta' => '-4.62', 'note' => 'incl. projected'],
        ],
    ],
    'portfolios' => [
        'topPerformers' => [
            ['name' => 'Beauty - North', 'value' => 41.15],
            ['name' => 'Wellness Push', 'value' => 33.70],
            ['name' => 'Holiday Mix', 'value' => 18.30],
        ],
        'increases' => [
            ['name' => 'Beauty - North', 'change' => '+22%', 'delta' => '+8.11', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => 'Wellness Push', 'change' => '-7%', 'delta' => '-3.20', 'note' => 'incl. projected'],
        ],
    ],
    'conversionGoals' => [
        'topPerformers' => [
            ['name' => 'Purchases', 'value' => 188.4],
            ['name' => 'Sign ups', 'value' => 132.2],
            ['name' => 'Add to cart', 'value' => 89.6],
        ],
        'increases' => [
            ['name' => 'Sign ups', 'change' => '+12%', 'delta' => '+14.22', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => 'Add to cart', 'change' => '-8%', 'delta' => '-6.20', 'note' => 'incl. projected'],
        ],
    ],
    'landingPages' => [
        'topPerformers' => [
            ['name' => '/collections/sale', 'value' => 72.11],
            ['name' => '/collections/new', 'value' => 66.02],
            ['name' => '/products/skin-care', 'value' => 40.88],
        ],
        'increases' => [
            ['name' => '/collections/sale', 'change' => '+18%', 'delta' => '+10.03', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => '/products/skin-care', 'change' => '-5%', 'delta' => '-2.10', 'note' => 'incl. projected'],
        ],
    ],
    'targetedLocations' => [
        'topPerformers' => [
            ['name' => 'California', 'value' => 58.01],
            ['name' => 'Texas', 'value' => 41.22],
            ['name' => 'Florida', 'value' => 38.14],
        ],
        'increases' => [
            ['name' => 'California', 'change' => '+9%', 'delta' => '+5.41', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => 'Florida', 'change' => '-4%', 'delta' => '-1.51', 'note' => 'incl. projected'],
        ],
    ],
    'whenAdsShowed' => [
        'topPerformers' => [
            ['name' => 'Weekdays', 'value' => 122.5],
            ['name' => 'Weekends', 'value' => 64.2],
            ['name' => 'Evening', 'value' => 38.9],
        ],
        'increases' => [
            ['name' => 'Evening', 'change' => '+6%', 'delta' => '+3.10', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => 'Weekends', 'change' => '-3%', 'delta' => '-1.90', 'note' => 'incl. projected'],
        ],
    ],
    'devices' => [
        'topPerformers' => [
            ['name' => 'Mobile', 'value' => 141.3],
            ['name' => 'Desktop', 'value' => 91.8],
            ['name' => 'Tablet', 'value' => 28.4],
        ],
        'increases' => [
            ['name' => 'Desktop', 'change' => '+15%', 'delta' => '+12.02', 'note' => 'incl. projected'],
        ],
        'decreases' => [
            ['name' => 'Mobile', 'change' => '-6%', 'delta' => '-9.14', 'note' => 'incl. projected'],
        ],
    ],
];

$recommendations = [
    [
        'title' => 'Add new keywords',
        'desc' => 'Show your ads more often to people searching for what your business offers',
        'impact' => '+4.7%',
        'cta' => 'Apply',
    ],
    [
        'title' => 'Fix conversion tracking',
        'desc' => 'Enable enhanced conversions to improve bidding accuracy and see full-funnel performance',
        'impact' => '+12.2%',
        'cta' => 'Review',
    ],
    [
        'title' => 'Raise daily budgets',
        'desc' => 'Avoid limited performance by aligning your budget with recent traffic patterns',
        'impact' => '+8.1%',
        'cta' => 'Adjust budget',
    ],
    [
        'title' => 'Improve landing page speed',
        'desc' => 'Faster pages can lift conversions. Address Core Web Vitals suggestions for top URLs',
        'impact' => '+6.4%',
        'cta' => 'View fixes',
    ],
    [
        'title' => 'Enable broad match',
        'desc' => 'Reach more relevant searches while Smart Bidding optimizes for your goals',
        'impact' => '+5.3%',
        'cta' => 'Apply',
    ],
    [
        'title' => 'Refresh ad creatives',
        'desc' => 'Add two new responsive search ads per ad group to improve ad strength',
        'impact' => '+3.2%',
        'cta' => 'Add ads',
    ],
];

$audienceSegments = [
    'conversions' => [
        ['segment' => 'Bath & Body Products', 'type' => 'In-market', 'share' => '67.8%', 'index' => '9.1x'],
        ['segment' => 'Face Lotions & Moisturizers', 'type' => 'In-market', 'share' => '9.3%', 'index' => '8.4x'],
        ['segment' => 'Tanning & Sun Care Products', 'type' => 'In-market', 'share' => '7.4%', 'index' => '7.5x'],
        ['segment' => 'Skin Care Products', 'type' => 'In-market', 'share' => '13.4%', 'index' => '5.6x'],
    ],
    'clicks' => [
        ['segment' => 'Face Lotions & Moisturizers', 'type' => 'In-market', 'share' => '22.4%', 'index' => '6.2x'],
        ['segment' => 'Beauty Enthusiasts', 'type' => 'Affinity', 'share' => '16.3%', 'index' => '5.1x'],
        ['segment' => 'Luxury Shoppers', 'type' => 'In-market', 'share' => '11.9%', 'index' => '3.8x'],
        ['segment' => 'Wellness', 'type' => 'Affinity', 'share' => '9.4%', 'index' => '3.1x'],
    ],
    'impressions' => [
        ['segment' => 'Beauty & Fitness', 'type' => 'Affinity', 'share' => '38.5%', 'index' => '4.4x'],
        ['segment' => 'Skincare Researchers', 'type' => 'In-market', 'share' => '24.1%', 'index' => '3.9x'],
        ['segment' => 'Organic Products', 'type' => 'In-market', 'share' => '18.2%', 'index' => '3.4x'],
        ['segment' => 'Mobile App Users', 'type' => 'Affinity', 'share' => '15.8%', 'index' => '2.9x'],
    ],
];

$attentionCampaigns = [
    [
        'id' => '12345',
        'icon' => 'error',  // red circle
        'status' => "Ads can't run",
        'issue' => 'Campaign has no keywords'
    ],
    [
        'id' => '12346',
        'icon' => 'warning', // yellow triangle
        'status' => 'Limited by budget',
        'issue' => 'Conversion tracking setup is incomplete'
    ],
    [
        'id' => '12347',
        'icon' => 'warning', // yellow triangle
        'status' => 'Low impressions',
        'issue' => 'Budget too low to show ads consistently'
    ]
];


$metricsJson = htmlspecialchars(json_encode($ranges, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8');
$chartJson = htmlspecialchars(json_encode($chartData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8');
$highlightsJson = htmlspecialchars(json_encode($performanceHighlights, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8');
$recommendationsJson = htmlspecialchars(json_encode($recommendations, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8');
$audienceJson = htmlspecialchars(json_encode($audienceSegments, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS), ENT_QUOTES, 'UTF-8');
?>



 <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Map local variables to global theme variables */
            --color-primary: var(--ga-text); /* Was black */
            --color-primary-hover: var(--ga-text); /* Was rgba(0,0,0,0.8) */
            --color-secondary: var(--ga-text-muted); /* Was #5f6368 */
            --color-dark: var(--ga-text); /* Was #202124 */
            --color-light: var(--ga-text-muted); /* Was #5f6368 */
            --color-border: var(--ga-border); /* Was #dadce0 */
            --color-bg: var(--ga-bg); /* Was #f8f9fa */
            --color-white: var(--ga-surface); /* Was #ffffff */
            --color-success: var(--ga-green); /* Was #1e8e3e */
            --color-warning: var(--color-warning); /* Was #f9ab00 */
            --color-error: var(--color-red); /* Was #d93025 */
            --color-conv: var(--ga-blue); /* Was #1a73e8 */
            --color-cost: var(--color-cost, #ea4335); /* Keep red or use var */
            --shadow-sm: var(--ga-shadow);
            --shadow-md: var(--ga-shadow);
        }

        body {
            font-family: var(--font-family-primary), 'Segoe UI', Arial;
            background-color: var(--color-bg);
            color: var(--color-dark);
            line-height: 1.5;
        }

        .insightpage {
            min-height: 100vh;
            padding: 24px;
        }

        .page-shell {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 400;
            color: var(--color-dark);
        }


        .filter-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .filter-button {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: var(--color-white);
            border: 1px solid var(--color-border);
            border-radius: 4px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.2s;
        }

        .filter-button:hover {
            background: var(--color-bg);
            border-color: var(--color-secondary);
        }

        .filter-label {
            font-size: 12px;
            color: var(--color-light);
            margin-bottom: 2px;
        }

        .filter-value {
            font-size: 14px;
            color: var(--color-dark);
            font-weight: 500;
        }

        .compare-note {
            font-size: 12px;
            color: var(--color-light);
        }

        .filter-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pill {
            padding: 4px 12px;
            background: #e8f0fe;
            color: var(--color-primary);
            border-radius: 16px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
        }

        .pill.add {
            background: transparent;
            border: 1px dashed var(--color-border);
            color: var(--color-secondary);
            cursor: pointer;
        }

        .section-card {
            background: var(--color-white);
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 16px;
        }

        .section-head h2 {
            font-size: 18px;
            font-weight: 400;
            color: var(--color-dark);
            margin-bottom: 4px;
        }

        .section-sub {
            font-size: 13px;
            color: var(--color-light);
        }

        .attention-nav-buttons,
        .recommendation-nav {
            display: flex;
            gap: 8px;
        }

        .icon-button {
            width: 32px;
            height: 32px;
            border: 1px solid var(--color-border);
            background: var(--color-white);
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-secondary);
            transition: all 0.2s;
        }

        .icon-button:hover {
            background: var(--color-bg);
            border-color: var(--color-secondary);
        }

        .attention-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }

        .attention-card {
            border: 1px solid var(--color-border);
            border-radius: 8px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .attention-top {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .attention-id {
            font-size: 14px;
            color: var(--color-dark);
            font-weight: 500;
        }

        .attention-status {
            display: inline-flex;
            padding: 4px 8px;
            background: #fef7e0;
            color: #f9ab00;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            width: fit-content;
        }

        .attention-issue {
            font-size: 13px;
            color: var(--color-dark);
        }

        .primary-btn {
            padding: 8px 24px;
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .primary-btn:hover {
            background: var(--color-primary-hover);
            box-shadow: var(--shadow-sm);
        }

        .secondary-btn {
            padding: 8px 24px;
            background: var(--color-white);
            color: var(--color-primary);
            border: 1px solid var(--color-border);
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .secondary-btn:hover {
            background: var(--color-bg);
            border-color: var(--color-primary);
        }

        .radio-group {
            display: flex;
            gap: 8px;
            background: var(--color-bg);
            padding: 4px;
            border-radius: 8px;
        }

        .radio-chip {
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            background: transparent;
        }

        .radio-chip input {
            display: none;
        }

        .radio-chip.active {
            background: var(--color-white);
            box-shadow: var(--shadow-sm);
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .metric-card {
            padding: 16px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
        }

        .metric-label {
            font-size: 13px;
            color: var(--color-light);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .legend-dot.legend-conv {
            background: var(--color-conv);
        }

        .legend-dot.legend-cost {
            background: var(--color-cost);
        }

        .metric-value {
            font-size: 28px;
            color: var(--color-dark);
            font-weight: 400;
            margin-bottom: 4px;
        }

        .metric-sub {
            font-size: 12px;
            color: var(--color-light);
        }

        .chart-wrapper {
            margin-top: 24px;
            position: relative;
        }

        .chart-legend {
            display: flex;
            gap: 20px;
            align-items: center;
            font-size: 13px;
            color: var(--color-light);
            margin-bottom: 16px;
        }

        canvas {
            max-width: 100%;
            height: 300px;
        }

        .highlights-tabs,
        .audience-tabs {
            display: flex;
            gap: 2px;
            border-bottom: 1px solid var(--color-border);
            margin-bottom: 20px;
            overflow-x: auto;
        }

        .highlights-tab,
        .audience-tab {
            padding: 12px 16px;
            background: transparent;
            border: none;
            color: var(--color-secondary);
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            white-space: nowrap;
            font-family: inherit;
        }

        .highlights-tab:hover,
        .audience-tab:hover {
            color: var(--color-dark);
        }

        .highlights-tab.active,
        .audience-tab.active {
            color: var(--color-primary);
            border-bottom-color: var(--color-primary);
        }

        .highlights-columns {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .highlight-block {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .block-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--color-dark);
        }

        .block-desc {
            font-size: 12px;
            color: var(--color-light);
            margin-bottom: 8px;
        }

        .highlight-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            background: var(--color-bg);
            border-radius: 4px;
            font-size: 13px;
            gap: 12px;
        }

        .highlight-item span:first-child {
            flex: 1;
            color: var(--color-dark);
        }

        .highlight-item .delta {
            color: var(--color-success);
            font-weight: 500;
            text-align: right;
        }

        .highlight-item .delta.negative {
            color: var(--color-error);
        }

        .recommendation {
            border: 1px solid var(--color-border);
            border-radius: 8px;
            padding: 16px;
        }

        .recommendation-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .recommendation-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge-impact {
            padding: 4px 8px;
            background: #e6f4ea;
            color: var(--color-success);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .audience-table {
            width: 100%;
            border-collapse: collapse;
        }

        .audience-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 500;
            color: var(--color-light);
            border-bottom: 1px solid var(--color-border);
        }

        .audience-table td {
            padding: 16px;
            font-size: 13px;
            color: var(--color-dark);
            border-bottom: 1px solid var(--color-border);
        }

        .audience-table tr:hover {
            background: var(--color-bg);
        }

        @media (max-width: 768px) {
            .insightpage {
                padding: 16px;
            }

            .section-card {
                padding: 16px;
            }

            .section-head {
                flex-direction: column;
            }

            .metrics-grid {
                grid-template-columns: 1fr;
            }

            .highlights-columns {
                grid-template-columns: 1fr;
            }

            .attention-row {
                grid-template-columns: 1fr;
            }
        }

        .chart-tooltip {
        position: absolute;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        pointer-events: none;
        display: none;
        transform: translateX(-50%) translateY(-100%);
        white-space: nowrap;
        z-index: 100;
    }

    .chart-tooltip strong {
        display: block;
        margin-bottom: 4px;
    }


    /* BACKDROP */
.drawer-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.32);
  opacity: 0;
  pointer-events: none;
  transition: opacity 240ms ease;
  z-index: 999998 !important;
}

/* DRAWER */
.right-drawer {
  position: fixed;
  top: 0;
  right: 0;
  height: 100vh;
  width: 640px;               /* google uses wide drawer */
  max-width: 100%;
  background: var(--color-white, #fff);
  box-shadow: -20px 0 40px rgba(20,20,20,0.12);
  transform: translateX(100%);
  transition: transform 260ms cubic-bezier(.2,.9,.2,1);
  z-index: 999998 !important;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* when open */
.drawer-open .drawer-backdrop { opacity: 1; pointer-events: auto; }
.drawer-open .right-drawer { transform: translateX(0); }

/* header */
.drawer-header {
  display:flex;
  align-items:center;
  gap:12px;
  padding: 18px 20px;
  border-bottom: 1px solid var(--color-border, #eee);
}
.drawer-header h3 { font-size: 18px; font-weight: 500; margin: 0; }

/* content */
.drawer-content {
  padding: 20px;
  overflow: auto;
  flex: 1;
}

/* meta line */
.drawer-meta {
  display:flex;
  gap:18px;
  align-items:center;
  margin-bottom: 14px;
  color: var(--color-dark, #202124);
}
.drawer-campaign-id { font-weight: 600; }
.drawer-status span { color: var(--color-error, #d93025); }

/* issue card (accordion style) */
.issue-card {
  border: 1px solid var(--color-border, #e6e6e6);
  border-radius: 8px;
  padding: 16px;
  margin-bottom: 12px;
  background: var(--color-white, #fff);
}
.issue-card .issue-head {
  display:flex;
  justify-content:space-between;
  gap:12px;
  align-items:center;
}
.issue-title { font-weight: 600; }
.issue-desc { margin-top:10px; color: var(--color-light, #5f6368); }

/* collapse arrow */
.issue-toggle {
  background: transparent;
  border: none;
  cursor: pointer;
  width: 36px;
  height: 36px;
  display:flex;
  align-items:center;
  justify-content:center;
}

/* footer */
.drawer-footer { padding: 16px 20px; border-top:1px solid var(--color-border, #eee); }

/* small helper */
.icon-button { border: none; background: transparent; cursor: pointer; padding:6px; border-radius:6px; }
.icon-button:hover { background: rgba(0,0,0,0.04); }

/* responsive */
@media (max-width: 720px) {
  .right-drawer { width: 100%; }
}

    </style>



    <div class="insightpage">
        <div class="page-shell">
            <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h1 class="page-title">Insights</h1>

                <div style="display:flex; align-items:center; gap:12px;">
                    <span class="filter-label">Last 7 days</span>
                    <button class="filter-button" type="button">
                        <div class="filter-value">5 - 11 Dec 2025</div>
                    </button>
                    <span class="compare-note">Compared: 28 Nov - 4 Dec 2025</span>
                </div>
            </div>


            <!-- <div class="filter-bar">
                <div class="filter-row">
                    <button class="filter-button" type="button">
                        <div>
                            <div class="filter-label">Account</div>
                            <div class="filter-value">All campaigns</div>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <button class="filter-button" type="button">
                        <div>
                            <div class="filter-label">Campaign type</div>
                            <div class="filter-value">All types</div>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div style="margin-left:auto; display:flex; align-items:center; gap:12px; flex-wrap: wrap;">
                        <span class="filter-label">Last 7 days</span>
                        <button class="filter-button" type="button" style="min-width:200px;">
                            <div class="filter-value">5 - 11 Dec 2025</div>
                        </button>
                        <span class="compare-note">Compared: 28 Nov - 4 Dec 2025</span>
                    </div>
                </div>
                <div class="filter-pills">
                    <span class="pill">Status: Enabled</span>
                    <span class="pill">Budget: > $1000</span>
                    <span class="pill add">+ Add filter</span>
                </div>
            </div> -->

            <div class="section-card">
                <div class="section-head">
                    <div>
                        <h2>A few recent campaigns need attention</h2>
                    </div>
                    <div class="attention-nav-buttons">
                        <button class="icon-button attention-nav" data-dir="prev" aria-label="Previous campaign">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button class="icon-button attention-nav" data-dir="next" aria-label="Next campaign">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="attention-row">
                    <?php foreach ($attentionCampaigns as $c): ?>
                        <div class="attention-card">
                            
                            <div class="attention-top">
                                <?php if ($c['icon'] === 'error'): ?>
                                    <!-- Red Error Circle -->
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-error)" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                <?php else: ?>
                                    <!-- Yellow Warning Triangle -->
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-warning)" stroke-width="2">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                        <line x1="12" y1="9" x2="12" y2="13"></line>
                                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                    </svg>
                                <?php endif; ?>

                                <span class="attention-id">Campaign #<?= $c['id'] ?></span>
                            </div>

                            <div class="attention-status"><?= $c['status'] ?></div>
                            <div class="attention-issue"><?= $c['issue'] ?></div>

                            <button class="primary-btn view-details" data-campaign-id="<?= $c['id'] ?>">View details</button>

                        </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <div class="section-card">
                <div class="section-head">
                    <div>
                        <h2>Overall performance across campaigns</h2>
                        <div class="section-sub">Compared: 28 Nov - 4 Dec 2025</div>
                    </div>
                    <div class="performance-meta">
                        <div class="radio-group">
                            <label class="radio-chip active">
                                <input type="radio" name="range" value="last7" checked>
                                <div>
                                    <div class="filter-label">Last 7 days</div>
                                    <div class="filter-value">5 - 11 Dec 2025</div>
                                </div>
                            </label>
                            <label class="radio-chip">
                                <input type="radio" name="range" value="last28">
                                <div class="filter-value">Last 28 days</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="metrics-grid" id="metricsData" data-metrics='{"last7":{"label":"Last 7 days","period":"Sep 23 - 29, 2025","compare":"Sep 16 - 22, 2025","metrics":{"conversions":{"change":-1.91,"total":280.51},"cost":{"change":-25.39,"total":7870},"cpa":{"value":28.06,"currentTarget":"--","averageTarget":"--"}}},"last28":{"label":"Last 28 days","period":"Sep 2 - 29, 2025","compare":"Aug 5 - Sep 1, 2025","metrics":{"conversions":{"change":2.45,"total":1085.12},"cost":{"change":-12.8,"total":31340},"cpa":{"value":29.14,"currentTarget":"--","averageTarget":"--"}}}}'>
                    <div class="metric-card" data-metric="conversions">
                        <div class="metric-label">
                            <span class="legend-dot legend-conv"></span>
                            Conversions (incl. projected)
                        </div>
                        <div class="metric-value" data-field="change">-1.91%</div>
                        <div class="metric-sub">Total: <span data-field="total">280.51</span></div>
                    </div>
                    <div class="metric-card" data-metric="cost">
                        <div class="metric-label">
                            <span class="legend-dot legend-cost"></span>
                            Cost
                        </div>
                        <div class="metric-value" data-field="change">-25.39%</div>
                        <div class="metric-sub">Total: $<span data-field="total">7.87K</span></div>
                    </div>
                    <div class="metric-card" data-metric="cpa">
                        <div class="metric-label">CPA (incl. projected)</div>
                        <div class="metric-value" data-field="value">$28.06</div>
                        <div class="metric-sub">
                            Current target: <span data-field="currentTarget">--</span><br>
                            Average target: <span data-field="averageTarget">--</span>
                        </div>
                    </div>
                </div>

                <div class="chart-wrapper">
                    <div class="chart-legend">
                        <span><span class="legend-dot legend-conv"></span> Conversions (incl. projected)</span>
                        <span><span class="legend-dot legend-cost"></span> Cost</span>
                    </div>
                    <canvas id="insightsTrend" data-chart='{"last7":{"labels":["Sep 16, 2025","Sep 17, 2025","Sep 18, 2025","Sep 19, 2025","Sep 20, 2025","Sep 21, 2025","Sep 22, 2025","Sep 23, 2025","Sep 24, 2025","Sep 25, 2025","Sep 26, 2025","Sep 27, 2025","Sep 28, 2025","Sep 29, 2025"],"conversions":[34,31,29,27,25.73,28,30,31,34,29,33,32,30,28],"cost":[32,29,27,25,24,22,24.5,26,25,27.5,23,21.5,22.5,21.5]},"last28":{"labels":["Sep 2, 2025","Sep 5, 2025","Sep 8, 2025","Sep 11, 2025","Sep 14, 2025","Sep 17, 2025","Sep 20, 2025","Sep 23, 2025","Sep 26, 2025","Sep 29, 2025"],"conversions":[28,29,27,24,26,25,27,30,31,32],"cost":[23,22,21,20,19,20,19.5,20.5,21,20]}}'></canvas>
                </div>
            </div>

            <div class="section-card" id="highlightData" data-highlight='<?php echo $highlightsJson; ?>' >
                <div class="section-head">
                    <div>
                        <h2>Performance highlights in your account</h2>
                        <div class="section-sub">View top performers and significant performance changes in your account</div>
                    </div>
                    <div class="filter-label">Last 7 days</div>
                </div>
                <div class="highlights-tabs">
                    <button class="highlights-tab active" data-tab="campaigns">Campaigns</button>
                    <button class="highlights-tab" data-tab="portfolios">Portfolios</button>
                    <button class="highlights-tab" data-tab="conversionGoals">Conversion goals</button>
                    <button class="highlights-tab" data-tab="landingPages">Landing pages</button>
                    <button class="highlights-tab" data-tab="targetedLocations">Targeted locations</button>
                    <button class="highlights-tab" data-tab="whenAdsShowed">When your ads showed</button>
                    <button class="highlights-tab" data-tab="devices">Devices</button>
                </div>
                <div id="highlightColumns" class="highlights-columns">
                    <div class="highlight-block" data-block="topPerformers">
                        <div class="block-title">Top performing</div>
                        <div class="block-desc">5 - 11 Dec 2025</div>
                        <div class="highlight-item">
                            <span>Holiday Campaign 2025</span>
                            <span>1,245</span>
                        </div>
                        <div class="highlight-item">
                            <span>Black Friday Sale</span>
                            <span>987</span>
                        </div>
                        <div class="highlight-item">
                            <span>Winter Collection Launch</span>
                            <span>756</span>
                        </div>
                    </div>
                    <div class="highlight-block" data-block="increases">
                        <div class="block-title">Significant increases</div>
                        <div class="block-desc">5 - 11 Dec 2025 compared to 28 Nov - 4 Dec 2025</div>
                        <div class="highlight-item">
                            <span>Spring Preview Campaign</span>
                            <span class="delta">+45.2% (+156) <span style="color:var(--color-dark); font-weight:400;">(Conversions)</span></span>
                        </div>
                        <div class="highlight-item">
                            <span>Brand Awareness Q4</span>
                            <span class="delta">+32.8% (+89) <span style="color:var(--color-dark); font-weight:400;">(Clicks)</span></span>
                        </div>
                    </div>
                    <div class="highlight-block" data-block="decreases">
                        <div class="block-title">Significant decreases</div>
                        <div class="block-desc">5 - 11 Dec 2025 compared to 28 Nov - 4 Dec 2025</div>
                        <div class="highlight-item">
                            <span>Summer Clearance</span>
                            <span class="delta negative">-23.4% (-67) <span style="color:var(--color-dark); font-weight:400;">(Impressions)</span></span>
                        </div>
                        <div class="highlight-item">
                            <span>Mobile App Downloads</span>
                            <span class="delta negative">-18.6% (-42) <span style="color:var(--color-dark); font-weight:400;">(Conversions)</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card" id="recommendationCard" class="recommendation" data-recommendations='<?php echo $recommendationsJson; ?>'>
                <div class="section-head">
                    <div>
                        <h2>Recommendations</h2>
                        <div class="section-sub">1 / 6</div>
                    </div>
                    <div class="recommendation-nav">
                        <button class="icon-button rec-nav" data-dir="prev" aria-label="Previous recommendation">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button class="icon-button rec-nav" data-dir="next" aria-label="Next recommendation">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="recommendation">
                    <div class="recommendation-row">
                        <div style="display:flex; align-items:center; gap:8px; flex:1;">
                            <span style="font-size: 20px;">💡</span>
                            <div>
                                <div class="filter-label">Add new keywords</div>
                                <div class="filter-value">Show your ads more often to people searching for what your business offers</div>
                            </div>
                        </div>
                        <div class="recommendation-actions">
                            <span class="badge-impact">+4.7%</span>
                            <button class="secondary-btn" type="button">View</button>
                            <button class="primary-btn" type="button">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="chartTooltip" class="chart-tooltip"></div>
            <div class="section-card">
                <div class="section-head">
                    <div>
                        <h2>Audience insight</h2>
                        <div class="section-sub">Understand your top audience segments, their performance, and how unique they are for you</div>
                    </div>
                    <div class="filter-label">Last 7 days</div>
                </div>
                <div class="audience-tabs" id="audienceTabs" data-audience='{"conversions":[{"segment":"Bath & Body Products","type":"In-market","share":"67.8%","index":"9.1x"},{"segment":"Face Lotions & Moisturizers","type":"In-market","share":"9.3%","index":"8.4x"},{"segment":"Tanning & Sun Care Products","type":"In-market","share":"7.4%","index":"7.5x"},{"segment":"Skin Care Products","type":"In-market","share":"13.4%","index":"5.6x"}],"clicks":[{"segment":"Face Lotions & Moisturizers","type":"In-market","share":"22.4%","index":"6.2x"},{"segment":"Beauty Enthusiasts","type":"Affinity","share":"16.3%","index":"5.1x"},{"segment":"Luxury Shoppers","type":"In-market","share":"11.9%","index":"3.8x"},{"segment":"Wellness","type":"Affinity","share":"9.4%","index":"3.1x"}],"impressions":[{"segment":"Beauty & Fitness","type":"Affinity","share":"38.5%","index":"4.4x"},{"segment":"Skincare Researchers","type":"In-market","share":"24.1%","index":"3.9x"},{"segment":"Organic Products","type":"In-market","share":"18.2%","index":"3.4x"},{"segment":"Mobile App Users","type":"Affinity","share":"15.8%","index":"2.9x"}]}'>
                    <button class="audience-tab active" data-tab="conversions">Conversions</button>
                    <button class="audience-tab" data-tab="clicks">Clicks</button>
                    <button class="audience-tab" data-tab="impressions">Impressions</button>
                </div>
                <div class="section-sub" style="margin-bottom:12px;">Top audiences can provide inspiration for your campaigns and business by revealing who your customers are and what they are interested in.</div>
                <div class="table-responsive">
                    <table id="audienceTable" class="audience-table">
                        <thead>
                            <tr>
                                <th>Audience segment</th>
                                <th>Type</th>
                                <th>Share of conversions</th>
                                <th>Index</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Home & Garden Enthusiasts</td>
                                <td>Affinity</td>
                                <td>24.5%</td>
                                <td>1.8x</td>
                            </tr>
                            <tr>
                                <td>Tech Early Adopters</td>
                                <td>In-market</td>
                                <td>18.3%</td>
                                <td>2.1x</td>
                            </tr>
                            <tr>
                                <td>Fitness & Wellness</td>
                                <td>Affinity</td>
                                <td>15.7%</td>
                                <td>1.5x</td>
                            </tr>
                            <tr>
                                <td>Luxury Shoppers</td>
                                <td>In-market</td>
                                <td>12.9%</td>
                                <td>2.3x</td>
                            </tr>
                            <tr>
                                <td>Business Professionals</td>
                                <td>Affinity</td>
                                <td>10.6%</td>
                                <td>1.2x</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Drawer backdrop -->



<!-- <script>
document.addEventListener('DOMContentLoaded', () => {
    const metricsDataEl = document.getElementById('metricsData');
    const metricsData = JSON.parse(metricsDataEl.dataset.metrics);
    const chartCanvas = document.getElementById('insightsTrend');
    const chartData = JSON.parse(chartCanvas.dataset.chart);
    const tooltip = document.getElementById('chartTooltip');
    const highlightStore = JSON.parse(document.getElementById('highlightData').dataset.highlight);
    const recCard = document.getElementById('recommendationCard');
    const recList = JSON.parse(recCard.dataset.recommendations);
    const recCounter = recCard.closest('.section-card').querySelector('.section-sub');
    const audienceTabsWrapper = document.getElementById('audienceTabs');
    const audienceData = JSON.parse(audienceTabsWrapper.dataset.audience);
    let recIndex = 0;
    let activeRange = 'last7';
    let chartPoints = [];

    const formatCurrencyK = (value) => '$' + value.toFixed(2) + 'K';
    const formatNumber = (value) => (Math.round(value * 100) / 100).toLocaleString();

    function renderMetrics(range) {
        const data = metricsData[range].metrics;
        document.querySelectorAll('.metric-card').forEach(card => {
            const key = card.dataset.metric;
            if (!data[key]) return;
            if (key === 'cpa') {
                card.querySelector('[data-field="value"]').textContent = '$' + formatNumber(data[key].value);
                card.querySelector('[data-field="currentTarget"]').textContent = data[key].currentTarget;
                card.querySelector('[data-field="averageTarget"]').textContent = data[key].averageTarget;
            } else {
                card.querySelector('[data-field="change"]').textContent = data[key].change + '%';
                const formattedTotal = key === 'cost'
                    ? formatNumber(data[key].total / 1000) + 'K'
                    : formatNumber(data[key].total);
                card.querySelector('[data-field="total"]').textContent = formattedTotal;
            }
        });
    }

    function renderChart(range) {
        const ctx = chartCanvas.getContext('2d');
        const { labels, conversions, cost } = chartData[range];
        const width = chartCanvas.width = chartCanvas.clientWidth;
        const height = chartCanvas.height = chartCanvas.clientHeight;
        ctx.clearRect(0, 0, width, height);

        const allValues = conversions.concat(cost);
        const minValue = Math.min(...allValues) * 0.9;
        const maxValue = Math.max(...allValues) * 1.1;
        const leftPad = 40;
        const rightPad = 16;
        const topPad = 20;
        const bottomPad = 30;
        const plotWidth = width - leftPad - rightPad;
        const plotHeight = height - topPad - bottomPad;

        ctx.strokeStyle = getComputedStyle(document.documentElement).getPropertyValue('--bg-gray').trim() || 'var(--bg-light-gray)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        [0.25, 0.5, 0.75, 1].forEach(step => {
            const y = topPad + plotHeight * step;
            ctx.moveTo(leftPad, y);
            ctx.lineTo(width - rightPad, y);
        });
        ctx.stroke();

        const mapPoint = (value, index, total) => {
            const x = leftPad + (plotWidth / Math.max(total - 1, 1)) * index;
            const y = topPad + plotHeight * (1 - (value - minValue) / (maxValue - minValue));
            return { x, y };
        };

        const drawLine = (values, color) => {
            ctx.beginPath();
            values.forEach((val, idx) => {
                const { x, y } = mapPoint(val, idx, values.length);
                if (idx === 0) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            });
            ctx.strokeStyle = color;
            ctx.lineWidth = 2;
            ctx.stroke();
        };

        drawLine(conversions, getComputedStyle(document.documentElement).getPropertyValue('--bg-gray1').trim() || 'var(--bg-gray1)');
        drawLine(cost, getComputedStyle(document.documentElement).getPropertyValue('--color-red').trim() || 'var(--color-red)');

        ctx.fillStyle = getComputedStyle(document.documentElement).getPropertyValue('--color-white').trim() || 'var(--color-white)';
        ctx.strokeStyle = getComputedStyle(document.documentElement).getPropertyValue('--color-red').trim() || 'var(--color-red)';
        cost.forEach((val, idx) => {
            const { x, y } = mapPoint(val, idx, cost.length);
            ctx.beginPath();
            ctx.arc(x, y, 4, 0, Math.PI * 2);
            ctx.fill();
            ctx.stroke();
        });

        chartPoints = labels.map((label, idx) => ({
            label,
            conversions: conversions[idx],
            cost: cost[idx],
            x: mapPoint(conversions[idx], idx, labels.length).x,
            yConv: mapPoint(conversions[idx], idx, labels.length).y,
            yCost: mapPoint(cost[idx], idx, labels.length).y,
        }));
    }

    function handleTooltip(event) {
        const rect = chartCanvas.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const closest = chartPoints.reduce((prev, point) => {
            const distance = Math.abs(point.x - x);
            return distance < prev.distance ? { ...point, distance } : prev;
        }, { distance: Infinity });

        if (!closest.label || closest.distance > 40) {
            tooltip.style.display = 'none';
            return;
        }

        tooltip.innerHTML = `
            <strong>${closest.label}</strong>
            <div>Conversions (incl. projected): ${formatNumber(closest.conversions)}</div>
            <div>Cost: ${formatCurrencyK(closest.cost)}</div>
        `;
        tooltip.style.display = 'block';
        tooltip.style.left = `${closest.x}px`;
        tooltip.style.top = `${Math.min(closest.yCost, closest.yConv) - 12}px`;
    }

    chartCanvas.addEventListener('mousemove', handleTooltip);
    chartCanvas.addEventListener('mouseleave', () => tooltip.style.display = 'none');

    document.querySelectorAll('input[name="range"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.radio-chip').forEach(chip => chip.classList.remove('active'));
            radio.closest('.radio-chip').classList.add('active');
            activeRange = radio.value;
            renderMetrics(activeRange);
            renderChart(activeRange);
        });
    });

    const attentionRow = document.querySelector('.attention-row');
    document.querySelectorAll('.attention-nav').forEach(btn => {
        btn.addEventListener('click', () => {
            const dir = btn.dataset.dir === 'next' ? 1 : -1;
            attentionRow.scrollBy({ left: dir * 320, behavior: 'smooth' });
        });
    });

    const highlightTabs = document.querySelectorAll('#highlightTabs .highlights-tab');
    const highlightColumns = document.getElementById('highlightColumns');
    const renderHighlights = (tabKey) => {
        const data = highlightStore[tabKey];
        if (!data) return;
        const blocks = {
            topPerformers: data.topPerformers,
            increases: data.increases,
            decreases: data.decreases,
        };

        Object.keys(blocks).forEach(blockKey => {
            const blockEl = highlightColumns.querySelector(`[data-block="${blockKey}"]`);
            blockEl.querySelectorAll('.highlight-item').forEach(item => item.remove());
            blocks[blockKey].forEach(item => {
                const row = document.createElement('div');
                row.className = 'highlight-item';
                const label = document.createElement('span');
                label.textContent = item.name;
                const value = document.createElement('span');
                if (blockKey === 'topPerformers') {
                    value.textContent = Number(item.value).toFixed(2);
                } else {
                    value.innerHTML = `<span class="delta ${item.change.startsWith('-') ? 'negative' : ''}">${item.change} (${item.delta}) <span style="color:var(--color-dark); font-weight:400;">(${item.note})</span></span>`;
                }
                row.appendChild(label);
                row.appendChild(value);
                blockEl.appendChild(row);
            });
        });
    };

    highlightTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            highlightTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            renderHighlights(tab.dataset.tab);
        });
    });

    const updateRecommendation = () => {
        const rec = recList[recIndex];
        recCounter.textContent = `${recIndex + 1} / ${recList.length}`;
        recCard.querySelector('.filter-label').textContent = rec.title;
        recCard.querySelector('.filter-value').textContent = rec.desc;
        recCard.querySelector('.badge-impact').textContent = rec.impact;
        recCard.querySelector('.primary-btn').textContent = rec.cta;
    };

    document.querySelectorAll('.rec-nav').forEach(btn => {
        btn.addEventListener('click', () => {
            recIndex = (recIndex + (btn.dataset.dir === 'next' ? 1 : recList.length - 1)) % recList.length;
            updateRecommendation();
        });
    });

    const audienceTableBody = document.querySelector('#audienceTable tbody');
    const renderAudience = (key) => {
        audienceTableBody.innerHTML = '';
        audienceData[key].forEach(row => {
            const tr = document.createElement('tr');
            ['segment', 'type', 'share', 'index'].forEach(field => {
                const td = document.createElement('td');
                td.textContent = row[field];
                tr.appendChild(td);
            });
            audienceTableBody.appendChild(tr);
        });
    };

    audienceTabsWrapper.querySelectorAll('.audience-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            audienceTabsWrapper.querySelectorAll('.audience-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            renderAudience(tab.dataset.tab);
        });
    });

    renderMetrics(activeRange);
    renderChart(activeRange);
    renderHighlights('campaigns');
    updateRecommendation();

});
if (key === "cost") {
    card.querySelector('[data-field="total"]').textContent =
        "$" + (data[key].total / 1000).toFixed(2) + "K";
}

const convColor = getComputedStyle(document.documentElement).getPropertyValue('--color-conv');
const costColor = getComputedStyle(document.documentElement).getPropertyValue('--color-cost');

drawLine(conversions, convColor);
drawLine(cost, costColor);
   // Simple chart initialization (placeholder - you'd use a real charting library)
        const canvas = document.getElementById('insightsTrend');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            canvas.width = canvas.offsetWidth;
            canvas.height = 300;
            
            // Draw a simple flat line to represent the zero data state
            ctx.strokeStyle = '#ea4335';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(0, canvas.height - 20);
            ctx.lineTo(canvas.width, canvas.height - 20);
            ctx.stroke();
        }

        // Tab switching
        document.querySelectorAll('.highlights-tab, .audience-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const parent = this.parentElement;
                parent.querySelectorAll('.highlights-tab, .audience-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Radio group handling
        document.querySelectorAll('.radio-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                const parent = this.closest('.radio-group');
                parent.querySelectorAll('.radio-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                this.querySelector('input').checked = true;
            });
        });
</script> -->



<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ==========================
       BASIC DOM REFERENCES
    ========================== */

    const metricsDataEl = document.getElementById("metricsData");
    const metricsData = JSON.parse(metricsDataEl.dataset.metrics);

    const chartCanvas = document.getElementById("insightsTrend");
    const chartData = JSON.parse(chartCanvas.dataset.chart);

    const highlightDataEl = document.getElementById("highlightData");
    const highlightStore = JSON.parse(highlightDataEl.dataset.highlight);

    const recCard = document.getElementById("recommendationCard");
    const recList = JSON.parse(recCard.dataset.recommendations);
    const recCounter = recCard.closest(".section-card").querySelector(".section-sub");

    const audienceTabsWrapper = document.getElementById("audienceTabs");
    const audienceData = JSON.parse(audienceTabsWrapper.dataset.audience);
    const audienceTableBody = document.querySelector("#audienceTable tbody");

    /* ==========================
       STATE
    ========================== */
    let activeRange = "last7";
    let recIndex = 0;
    let chartPoints = [];


    /* ==========================
       HELPERS
    ========================== */

    const convColor = getComputedStyle(document.documentElement).getPropertyValue('--color-conv').trim();
    const costColor = getComputedStyle(document.documentElement).getPropertyValue('--color-cost').trim();

    const formatNumber = (v) => Number(v).toLocaleString();
    const formatCost = (v) => "$" + (v / 1000).toFixed(2) + "K";


    /* ==========================
       METRICS RENDERER
    ========================== */
    function renderMetrics(range) {
        const data = metricsData[range].metrics;

        document.querySelectorAll(".metric-card").forEach(card => {
            const key = card.dataset.metric;

            if (key === "cpa") {
                card.querySelector('[data-field="value"]').textContent = "$" + data[key].value;
                card.querySelector('[data-field="currentTarget"]').textContent = data[key].currentTarget;
                card.querySelector('[data-field="averageTarget"]').textContent = data[key].averageTarget;
            } else {
                // Update % change
                card.querySelector('[data-field="change"]').textContent = data[key].change + "%";

                // Update TOTAL
                if (key === "cost") {
                    card.querySelector('[data-field="total"]').textContent = (data[key].total / 1000).toFixed(2) + "K";
                } else {
                    card.querySelector('[data-field="total"]').textContent = data[key].total;
                }
            }
        });
    }


    /* ==========================
       CHART RENDERER (Canvas)
    ========================== */
    function renderChart(range) {
        const ctx = chartCanvas.getContext("2d");
        const { labels, conversions, cost } = chartData[range];

        const width = chartCanvas.width = chartCanvas.clientWidth;
        const height = chartCanvas.height = 320;

        ctx.clearRect(0, 0, width, height);

        const all = [...conversions, ...cost];
        const minV = Math.min(...all) * 0.9;
        const maxV = Math.max(...all) * 1.1;

        const leftPad = 40, rightPad = 20, topPad = 20, bottomPad = 30;
        const plotWidth = width - leftPad - rightPad;
        const plotHeight = height - topPad - bottomPad;

        const mapPoint = (value, idx, arr) => {
            const x = leftPad + (plotWidth / (arr.length - 1)) * idx;
            const y = topPad + plotHeight * (1 - (value - minV) / (maxV - minV));
            return { x, y };
        };

        // Draw Conversions line
        ctx.beginPath();
        ctx.strokeStyle = convColor;
        ctx.lineWidth = 2;

        conversions.forEach((v, i) => {
            const { x, y } = mapPoint(v, i, conversions);
            i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
        });
        ctx.stroke();

        // Draw Cost line
        ctx.beginPath();
        ctx.strokeStyle = costColor;
        ctx.lineWidth = 2;

        cost.forEach((v, i) => {
            const { x, y } = mapPoint(v, i, cost);
            i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
        });
        ctx.stroke();

        // Store points for tooltip
        chartPoints = labels.map((label, idx) => ({
            label,
            conversions: conversions[idx],
            cost: cost[idx],
            ...mapPoint(conversions[idx], idx, conversions),
            yCost: mapPoint(cost[idx], idx, cost).y
        }));
    }


    /* ==========================
       RECOMMENDATIONS
    ========================== */
    function updateRecommendation() {
        const rec = recList[recIndex];

        recCounter.textContent = `${recIndex + 1} / ${recList.length}`;

        recCard.querySelector(".filter-label").textContent = rec.title;
        recCard.querySelector(".filter-value").textContent = rec.desc;
        recCard.querySelector(".badge-impact").textContent = rec.impact;
        recCard.querySelector(".primary-btn").textContent = rec.cta;
    }

    document.querySelectorAll(".rec-nav").forEach(btn => {
        btn.addEventListener("click", () => {
            recIndex = (recIndex + (btn.dataset.dir === "next" ? 1 : -1) + recList.length) % recList.length;
            updateRecommendation();
        });
    });


    /* ==========================
       HIGHLIGHTS SWITCH
    ========================== */
    function renderHighlights(tabKey) {
        const blocks = highlightStore[tabKey];
        const wrapper = document.getElementById("highlightColumns");

        ["topPerformers", "increases", "decreases"].forEach(key => {
            const block = wrapper.querySelector(`[data-block="${key}"]`);

            // Remove old rows
            block.querySelectorAll(".highlight-item").forEach(e => e.remove());

            // Add new rows
            blocks[key].forEach(item => {
                const row = document.createElement("div");
                row.classList.add("highlight-item");

                if (key === "topPerformers") {
                    row.innerHTML = `<span>${item.name}</span><span>${item.value}</span>`;
                } else {
                    row.innerHTML = `
                        <span>${item.name}</span>
                        <span class="delta ${item.change.startsWith('-') ? "negative" : ""}">
                            ${item.change} (${item.delta}) 
                            <span style="color:#444;">(${item.note})</span>
                        </span>`;
                }

                block.appendChild(row);
            });
        });
    }

    document.querySelectorAll(".highlights-tab").forEach(tab => {
        tab.addEventListener("click", () => {
            document.querySelectorAll(".highlights-tab").forEach(t => t.classList.remove("active"));
            tab.classList.add("active");
            renderHighlights(tab.dataset.tab);
        });
    });


    /* ==========================
       AUDIENCE SWITCHER
    ========================== */
    function renderAudience(key) {
        audienceTableBody.innerHTML = "";

        audienceData[key].forEach(item => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${item.segment}</td>
                <td>${item.type}</td>
                <td>${item.share}</td>
                <td>${item.index}</td>`;
            audienceTableBody.appendChild(tr);
        });
    }

    document.querySelectorAll(".audience-tab").forEach(tab => {
        tab.addEventListener("click", () => {
            document.querySelectorAll(".audience-tab").forEach(t => t.classList.remove("active"));
            tab.classList.add("active");
            renderAudience(tab.dataset.tab);
        });
    });


    /* ==========================
       RANGE SWITCH (Last 7 / Last 28)
    ========================== */
    document.querySelectorAll('input[name="range"]').forEach(radio => {
        radio.addEventListener("change", () => {
            activeRange = radio.value;

            document.querySelectorAll(".radio-chip").forEach(c => c.classList.remove("active"));
            radio.closest(".radio-chip").classList.add("active");

            renderMetrics(activeRange);
            renderChart(activeRange);
        });
    });


    /* ==========================
       ATTENTION CARDS SLIDER
    ========================== */
    const attentionRow = document.querySelector(".attention-row");
    document.querySelectorAll(".attention-nav").forEach(btn => {
        btn.addEventListener("click", () => {
            const dir = btn.dataset.dir === "next" ? 1 : -1;
            attentionRow.scrollBy({ left: 320 * dir, behavior: "smooth" });
        });
    });


    /* ==========================
        INIT EVERYTHING
    ========================== */

    renderMetrics(activeRange);
    renderChart(activeRange);
    renderHighlights("campaigns");
    updateRecommendation();
    renderAudience("conversions");



    // SAMPLE data — reuse your attentionCampaigns data (or server-side)
const attentionCampaigns = [
  { id: "12345", status: "Not eligible", issues: [
      { id: "i1", level: "error", title: "Campaign has no keywords", detail: "This campaign is missing keywords. To run ads, add some keywords.", action: { text: "Add keywords", href: "#" } }
    ]
  },
  { id: "12346", status: "Limited by budget", issues: [
      { id: "i2", level: "warning", title: "Conversion tracking setup is incomplete", detail: "Enable conversion tracking to improve bidding accuracy.", action: { text: "Review setup", href: "#" } }
    ]
  },
  // add more...
];

// DOM refs
const body = document.body;
const drawer = document.getElementById('rightDrawer');
const backdrop = document.getElementById('drawerBackdrop');
const drawerClose = document.getElementById('drawerClose');
const drawerContent = document.getElementById('drawerContent');
const drawerCampaignId = document.getElementById('drawerCampaignId');
const drawerCampaignStatus = document.getElementById('drawerCampaignStatus');
const drawerIssues = document.getElementById('drawerIssues');

// utility: open drawer with campaign id
function openDrawerForCampaign(campaignId) {
  const cam = attentionCampaigns.find(c => c.id === campaignId);
  if (!cam) return console.warn('campaign not found', campaignId);

  // populate meta
  drawerCampaignId.textContent = cam.id;
  drawerCampaignStatus.textContent = cam.status;

  // populate issues (accordion style)
  drawerIssues.innerHTML = '';
  cam.issues.forEach(issue => {
    const card = document.createElement('div');
    card.className = 'issue-card';
    card.innerHTML = `
      <div class="issue-head">
        <div style="display:flex; gap:12px; align-items:center;">
          ${issue.level === 'error' ? `
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-error)" stroke-width="2">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>` :
            `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-warning)" stroke-width="2">
              <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
              <line x1="12" y1="9" x2="12" y2="13"></line>
            </svg>`
          }
          <div>
            <div class="issue-title">${issue.title}</div>
            <div class="issue-desc">${issue.detail}</div>
          </div>
        </div>

        <div style="display:flex; gap:8px; align-items:center;">
          ${issue.action ? `<a class="secondary-btn" href="${issue.action.href}">${issue.action.text}</a>` : ''}
          <button class="issue-toggle" aria-expanded="false" aria-controls="${issue.id}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
        </div>
      </div>

      <div id="${issue.id}" class="issue-body" style="display:none; margin-top:12px; color:var(--color-light);">
        Additional details or tips can go here.
      </div>
    `;

    // toggle expand
    const toggleBtn = card.querySelector('.issue-toggle');
    const bodyEl = card.querySelector('.issue-body');
    toggleBtn.addEventListener('click', () => {
      const open = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', (!open).toString());
      bodyEl.style.display = open ? 'none' : 'block';
    });

    drawerIssues.appendChild(card);
  });

  // show drawer
  body.classList.add('drawer-open');
  drawer.removeAttribute('hidden');
  backdrop.setAttribute('aria-hidden', 'false');

  // scroll lock
  document.documentElement.style.overflow = 'hidden';

  // move focus inside
  setTimeout(() => drawerContent.focus(), 160);
}

// close
function closeDrawer() {
  body.classList.remove('drawer-open');
  backdrop.setAttribute('aria-hidden', 'true');
  drawer.setAttribute('hidden', 'true');

  // restore scroll
  document.documentElement.style.overflow = '';

  // return focus to last active element (optional)
  if (lastTrigger) lastTrigger.focus();
}

// click handlers
backdrop.addEventListener('click', closeDrawer);
drawerClose.addEventListener('click', closeDrawer);
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeDrawer();
});

// hook up "View details" buttons:
// add data attribute: <button class="primary-btn view-details" data-campaign-id="12345">
let lastTrigger = null;
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.view-details');
  if (!btn) return;
  const id = btn.dataset.campaignId;
  if (!id) return;
  lastTrigger = btn;
  openDrawerForCampaign(id);
});

});
</script>



