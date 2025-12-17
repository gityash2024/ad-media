<?php include("includes/header.php"); ?>

<?php
$filterSelections = [
    'views' => ['label' => 'View (2 filters)', 'value' => 'All campaigns'],
    'campaigns' => ['label' => 'Campaigns (35)', 'value' => 'Select a campaign'],
    'pills' => ['Campaign status: All', 'Ad group status: All'],
];

$dateRanges = [
    ['label' => 'Last 7 days', 'value' => 'Sep 23 - 29, 2025'],
    ['label' => 'Last 28 days', 'value' => 'Sep 2 - 29, 2025'],
    ['label' => 'Custom', 'value' => 'Sep 16 - 25, 2025'],
];

$savedReports = [
    ['name' => 'Search keyword', 'owner' => 'Team', 'creation' => 'Sep 21, 2025', 'accessed' => 'Sep 30, 2025', 'range' => 'Custom', 'creator' => 'You', 'schedule' => 'None'],
    ['name' => 'Device performance', 'owner' => 'Analytics', 'creation' => 'Sep 10, 2025', 'accessed' => 'Sep 28, 2025', 'range' => 'Last 7 days', 'creator' => 'Alex', 'schedule' => 'Weekly'],
    ['name' => 'Geo by CPC', 'owner' => 'Marketing', 'creation' => 'Sep 4, 2025', 'accessed' => 'Sep 25, 2025', 'range' => 'Last 30 days', 'creator' => 'Sam', 'schedule' => 'Monthly'],
];

$frequentReports = [
    ['name' => 'Search keyword', 'created' => 'You'],
    ['name' => 'Brand terms', 'created' => 'You'],
];

$promptSuggestions = [
    'What are my top campaigns?',
    'Who are seeing my ads?',
    'How many disapprove my ads?',
    'Show conversions by device.',
    'Which keywords have low CTR?',
    'How much did I spend last week?',
];
?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<style>

    .main-page-section{
        padding-left:24px;
    }

.report-shell {
    max-width: 1440px;
    margin: 0 auto;
}
.report-toolbar {
    background: var(--color-white);
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}
.report-toolbar .filter-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    background: var(--color-white);
    cursor: pointer;
    min-width: 200px;
}
.report-toolbar .pill {
    padding: 8px 12px;
    background: var(--color-active);
    border: 1px solid var(--color-active);
    color: var(--color-third);
    border-radius: 16px;
    font-size: 13px;
}
.report-toolbar .icon-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid var(--bg-gray2);
    background: var(--color-white);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.report-section {
    background: var(--color-white);
    border: 1px solid var(--bg-gray2);
    border-radius: 10px;
    padding: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    margin-bottom: 14px;
}
.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}
.primary-btn {
    background: var(--color-third);
    color: var(--color-white);
    border: none;
    border-radius: 6px;
    padding: 10px 16px;
    font-size: 14px;
    cursor: pointer;
}
.ghost-btn {
    background: var(--color-white);
    border: 1px solid var(--bg-gray2);
    color: var(--color-first);
    border-radius: 6px;
    padding: 10px 14px;
    cursor: pointer;
}
.report-panel {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 12px;
}
.table-card {
    border: 1px solid var(--bg-gray2);
    border-radius: 10px;
    overflow: hidden;
}
.table-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px;
    border-bottom: 1px solid var(--bg-gray2);
}
.table-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.table-search {
    flex: 1;
    max-width: 340px;
    display: flex;
    align-items: center;
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 8px 12px;
    gap: 8px;
}
.table-search input {
    border: none;
    outline: none;
    flex: 1;
    font-size: 14px;
}
.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.data-table th, .data-table td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--bg-light-gray);
    white-space: nowrap;
}
.data-table th {
    background: var(--bg-light-gray);
    font-weight: 600;
    color: var(--color-dark);
    position: sticky;
    top: 0;
    z-index: 1;
}
.data-table tbody tr:hover {
    background: var(--color-hover);
}
.table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    font-size: 13px;
    color: var(--color-dark);
    background: var(--bg-light-gray);
    border-top: 1px solid var(--bg-gray2);
}
.field-builder {
    border: 1px solid var(--bg-gray2);
    border-radius: 10px;
    overflow: hidden;
}
.builder-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    border-bottom: 1px solid var(--bg-gray2);
    background: var(--bg-light-gray);
}
.builder-row {
    padding: 10px 12px;
    border-bottom: 1px solid var(--bg-light-gray);
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.builder-row:last-child { border-bottom: none; }
.pill-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.field-pill {
    background: var(--color-active);
    border: 1px solid var(--color-active);
    color: var(--color-third);
    border-radius: 14px;
    padding: 6px 10px;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.field-pill .remove {
    cursor: pointer;
    color: var(--color-dark);
}
.library {
    padding: 8px 12px 12px;
}
.lib-item {
    border-bottom: 1px solid var(--bg-light-gray);
    padding: 10px 0;
}
.lib-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-weight: 600;
    color: var(--color-first);
}
.lib-list {
    display: none;
    margin-top: 8px;
    padding-left: 4px;
    gap: 6px;
    flex-wrap: wrap;
}
.lib-list.active { display: flex; }
.chip {
    padding: 6px 10px;
    border: 1px solid var(--bg-gray2);
    border-radius: 12px;
    background: var(--color-white);
    cursor: pointer;
    font-size: 12px;
}
.chip.selected {
    border-color: var(--color-third);
    background: var(--color-active);
    color: var(--color-third);
}
.saved-section table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.saved-section th, .saved-section td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--bg-light-gray);
}
.saved-section th {
    text-align: left;
    color: var(--color-dark);
    font-weight: 600;
}
.inline-icon {
    width: 16px;
    height: 16px;
    display: inline-block;
}
.gen-card {
    border: 1px solid var(--bg-gray2);
}
.gen-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}
.gen-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 16px;
    font-weight: 600;
    color: var(--color-first);
}
.gen-beta {
    color: var(--color-third);
    font-size: 11px;
    font-weight: 700;
    background: var(--color-active);
    padding: 2px 6px;
    border-radius: 6px;
}
.gen-toggle {
    background: transparent;
    border: none;
    cursor: pointer;
    color: var(--color-dark);
}
.gen-body {
    margin-top: 14px;
    display: grid;
    gap: 12px;
}
.gen-row {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 10px;
    align-items: center;
}
.gen-input {
    width: 100%;
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 14px;
}
.gen-btn {
    background: var(--bg-gray2);
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 11px 16px;
    color: var(--color-dark);
    cursor: not-allowed;
    min-width: 100px;
}
.gen-btn.active {
    background: var(--color-third);
    color: var(--color-white);
    border-color: var(--color-third);
    cursor: pointer;
}
.gen-refresh {
    background: transparent;
    border: none;
    color: var(--color-third);
    font-weight: 600;
    cursor: pointer;
}
.gen-suggestions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 10px;
    align-items: center;
}
.gen-chip {
    border: 1px solid var(--bg-gray2);
    border-radius: 8px;
    padding: 12px 14px;
    background: var(--color-white);
    font-weight: 600;
    color: var(--color-first);
    text-align: center;
    cursor: pointer;
}
.gen-next {
    justify-self: start;
    border: 1px solid var(--bg-gray2);
    background: var(--color-white);
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.gen-note {
    font-size: 13px;
    color: var(--color-dark);
    line-height: 1.5;
}
@media (max-width: 1100px) {
    .report-panel { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .report-toolbar { flex-direction: column; align-items: stretch; }
    .report-header { flex-direction: column; align-items: flex-start; }
}
</style>

<section class="main-page-section">
    <div>
         <h4 style="margin:0;">Report editor</h4>
    </div>
    <div class="report-shell">
        <div class="report-section">
            <div class="report-header">
                <div style="display:flex; align-items:center; gap:10px;">
                   
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <button class="primary-btn" id="createReportBtn">+ Create report</button>
                    <button class="ghost-btn" type="button">Save</button>
                </div>
            </div>
        </div>

        <div class="report-section gen-card">
            <div class="gen-header">
                <div class="gen-title">
                    <span class="inline-icon">&#128202;</span>
                    Generate report <span class="gen-beta">BETA</span>
                </div>
                <button class="gen-toggle" id="genToggle" aria-label="Collapse">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-dark)" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>
                </button>
            </div>
            <div class="gen-body" id="genBody">
                <div class="gen-row">
                    <input type="text" id="genInput" class="gen-input" placeholder="Describe the report you want to generate">
                    <button id="genBtn" class="gen-btn" disabled>Generate</button>
                    <button class="gen-refresh" id="genRefresh">Refresh suggestions</button>
                </div>
                <div class="gen-suggestions" id="genSuggestions" data-suggestions="<?php echo htmlspecialchars(json_encode($promptSuggestions), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php foreach (array_slice($promptSuggestions, 0, 3) as $suggestion): ?>
                        <div class="gen-chip"><?php echo htmlspecialchars($suggestion); ?></div>
                    <?php endforeach; ?>
                    <button class="gen-next" id="genNext" title="Next suggestions">&#8250;</button>
                </div>
                <p class="gen-note">
                    Review the automatically selected rows and columns to ensure the generated report represents what you asked for.
                    Do not share personal, confidential, or sensitive information. Learn more about Google's
                    <a href="#" style="color:var(--color-third);">Terms of Service</a>.
                </p>
            </div>
        </div>

        <div class="report-section">
            <h5 style="margin:0 0 12px;">Frequently used reports</h5>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <?php foreach ($frequentReports as $card): ?>
                    <div style="border:1px solid var(--bg-gray2); border-radius:10px; padding:14px; min-width:220px; background:var(--color-white);">
                        <div style="font-size:12px; color:var(--color-dark);">Saved report</div>
                        <div style="font-weight:600; margin:4px 0;"><?php echo htmlspecialchars($card['name']); ?></div>
                        <div style="font-size:12px; color:var(--color-dark);">Created by <?php echo htmlspecialchars($card['created']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="report-section saved-section">
            <div class="report-header" style="margin-bottom:12px;">
                <h5 style="margin:0;">Saved reports</h5>
                <button class="ghost-btn" type="button">Add filter</button>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width:30px;"><input type="checkbox" id="selectAllReports"></th>
                            <th>Reports</th>
                            <th>Owner</th>
                            <th>Creation date</th>
                            <th>Last accessed</th>
                            <th>Date range</th>
                            <th>Created by</th>
                            <th>Schedule</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($savedReports as $report): ?>
                            <tr>
                                <td><input type="checkbox" class="report-row"></td>
                                <td><?php echo htmlspecialchars($report['name']); ?></td>
                                <td><?php echo htmlspecialchars($report['owner']); ?></td>
                                <td><?php echo htmlspecialchars($report['creation']); ?></td>
                                <td><?php echo htmlspecialchars($report['accessed']); ?></td>
                                <td><?php echo htmlspecialchars($report['range']); ?></td>
                                <td><?php echo htmlspecialchars($report['creator']); ?></td>
                                <td><?php echo htmlspecialchars($report['schedule']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const genInput = document.getElementById('genInput');
    const genBtn = document.getElementById('genBtn');
    const genRefresh = document.getElementById('genRefresh');
    const genNext = document.getElementById('genNext');
    const genBody = document.getElementById('genBody');
    const genToggle = document.getElementById('genToggle');
    const genSuggestionsWrap = document.getElementById('genSuggestions');
    const suggestions = genSuggestionsWrap ? JSON.parse(genSuggestionsWrap.dataset.suggestions || '[]') : [];
    let offset = 0;

    const renderChips = () => {
        if (!genSuggestionsWrap || !suggestions.length) return;
        const chips = genSuggestionsWrap.querySelectorAll('.gen-chip');
        chips.forEach((chip, idx) => {
            const value = suggestions[(offset + idx) % suggestions.length] || '';
            chip.textContent = value;
        });
    };

    const syncButton = () => {
        const hasText = genInput && genInput.value.trim().length > 0;
        genBtn.disabled = !hasText;
        genBtn.classList.toggle('active', hasText);
    };

    if (genInput) {
        genInput.addEventListener('input', syncButton);
    }

    if (genBtn && genInput) {
        genBtn.addEventListener('click', () => {
            alert(`Generate requested: ${genInput.value}`);
        });
    }

    if (genRefresh) {
        genRefresh.addEventListener('click', () => {
            if (!suggestions.length) return;
            suggestions.sort(() => Math.random() - 0.5);
            offset = 0;
            renderChips();
        });
    }

    if (genNext) {
        genNext.addEventListener('click', () => {
            if (!suggestions.length) return;
            offset = (offset + 1) % suggestions.length;
            renderChips();
        });
    }

    if (genSuggestionsWrap) {
        genSuggestionsWrap.querySelectorAll('.gen-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                genInput.value = chip.textContent;
                syncButton();
            });
        });
        renderChips();
    }

    if (genToggle && genBody) {
        genToggle.addEventListener('click', () => {
            const isHidden = genBody.style.display === 'none';
            genBody.style.display = isHidden ? '' : 'none';
            genToggle.innerHTML = isHidden
                ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-dark)" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>'
                : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-dark)" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>';
        });
    }

    const selectAll = document.getElementById('selectAllReports');
    if (selectAll) {
        selectAll.addEventListener('change', () => {
            document.querySelectorAll('.report-row').forEach(cb => cb.checked = selectAll.checked);
        });
    }

    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', () => {
            const action = btn.dataset.action;
            alert(`${action.charAt(0).toUpperCase()}${action.slice(1)} clicked (dummy action).`);
        });
    });

    const createBtn = document.getElementById('createReportBtn');
    if (createBtn) {
        createBtn.addEventListener('click', () => alert('Create report (dummy action).'));
    }
});
</script>

