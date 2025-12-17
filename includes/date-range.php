<?php $dateRowClass = isset($dateRowClass) ? $dateRowClass : 'row mb-2'; ?>
<div class="<?= htmlspecialchars($dateRowClass); ?>">
    <div class="col-md-6 col-12">
        <h4 class="subHeading color-first"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Keywords'; ?></h4>
    </div>
    <div class="col-md-6 col-12">
        <div class="d-flex align-items-center justify-content-end gap-2">
            <span class="text-sm" id="quick-range-label">Custom</span>
            <div class="date-chip d-flex align-items-center gap-2 custom-date-range" id="location-date-range" style="cursor:pointer;">
                <span id="date-range-label">Nov 11 - 29, 2025</span>
                <span class="material-icons">arrow_drop_down</span>
            </div>
            <button class="btn btn-sm border-0 shadow-none align-self-center" type="button" id="rangePrev">
                <span class="material-icons">chevron_left</span>
            </button>
            <button class="btn btn-sm border-0 shadow-none align-self-center" type="button" id="rangeNext">
                <span class="material-icons">chevron_right</span>
            </button>
            <a href="#" class="text-sm" id="showLast30">Show last 30 days</a>
        </div>
    </div>
</div>
