<!-- Modify Columns Modal -->
<div class="ga-columns-modal" id="modifyColumnsModal">
    <div class="ga-columns-modal-backdrop"></div>
    <div class="ga-columns-modal-content">
        <div class="ga-columns-modal-header">
            <h3 class="ga-columns-modal-title" id="columnsModalTitle">Modify columns for devices</h3>
            <button class="ga-columns-modal-close" id="closeColumnsModal">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div class="ga-columns-modal-body">
            <div class="ga-columns-search">
                <span class="material-icons">search</span>
                <input type="text" id="columnsSearchInput" placeholder="Search columns">
            </div>
            
            <div class="ga-columns-layout">
                <!-- Available Columns Panel -->
                <div class="ga-columns-available">
                    <div class="ga-columns-section" id="availableColumnsList">
                        <!-- Recommended columns -->
                        <div class="ga-columns-group" data-group="recommended">
                            <div class="ga-columns-group-header" data-group-toggle="recommended">
                                <span class="material-icons group-icon">remove</span>
                                <span class="group-title">Recommended columns</span>
                            </div>
                            <div class="ga-columns-group-content">
                                <label class="ga-column-item">
                                    <input type="checkbox" value="conv_rate" data-column="Conv. rate" checked>
                                    <span>Conv. rate</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="conversions" data-column="Conversions" checked>
                                    <span>Conversions</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="cost_conv" data-column="Cost / conv." checked>
                                    <span>Cost / conv.</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Performance -->
                        <div class="ga-columns-group" data-group="performance">
                            <div class="ga-columns-group-header" data-group-toggle="performance">
                                <span class="material-icons group-icon">remove</span>
                                <span class="group-title">Performance</span>
                            </div>
                            <div class="ga-columns-group-content">
                                <label class="ga-column-item">
                                    <input type="checkbox" value="clicks" data-column="Clicks" checked>
                                    <span>Clicks</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="impr" data-column="Impr." checked>
                                    <span>Impr.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="ctr" data-column="CTR" checked>
                                    <span>CTR</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="avg_cpc" data-column="Avg. CPC" checked>
                                    <span>Avg. CPC</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="cost" data-column="Cost" checked>
                                    <span>Cost</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="interactions" data-column="Interactions">
                                    <span>Interactions</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="interaction_rate" data-column="Interaction rate">
                                    <span>Interaction rate</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="impr_co_viewed" data-column="Impr. (co-viewed)">
                                    <span>Impr. (co-viewed) (Video only)</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="impr_abs_top" data-column="Impr. (Abs. Top) %">
                                    <span>Impr. (Abs. Top) %</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="avg_cost" data-column="Avg. cost">
                                    <span>Avg. cost</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="impr_top" data-column="Impr. (Top) %">
                                    <span>Impr. (Top) %</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Conversions -->
                        <div class="ga-columns-group" data-group="conversions">
                            <div class="ga-columns-group-header" data-group-toggle="conversions">
                                <span class="material-icons group-icon">remove</span>
                                <span class="group-title">Conversions</span>
                            </div>
                            <div class="ga-columns-group-content">
                                <label class="ga-column-item">
                                    <input type="checkbox" value="conv_value" data-column="Conv. value">
                                    <span>Conv. value</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="conv_value_cost" data-column="Conv. value / cost">
                                    <span>Conv. value / cost</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="conv_value_click" data-column="Conv. value / click">
                                    <span>Conv. value / click</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="value_conv" data-column="Value / conv.">
                                    <span>Value / conv.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="all_conv" data-column="All conv.">
                                    <span>All conv.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="cost_all_conv" data-column="Cost / all conv.">
                                    <span>Cost / all conv.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="all_conv_rate" data-column="All conv. rate">
                                    <span>All conv. rate</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="all_conv_value" data-column="All conv. value">
                                    <span>All conv. value</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="all_conv_value_cost" data-column="All conv. value / cost">
                                    <span>All conv. value / cost</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="all_conv_value_click" data-column="All conv. value / click">
                                    <span>All conv. value / click</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="value_all_conv" data-column="Value / all conv.">
                                    <span>Value / all conv.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="cross_device_conv" data-column="Cross-device conv.">
                                    <span>Cross-device conv.</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="cross_device_conv_value" data-column="Cross-device conv. value">
                                    <span>Cross-device conv. value</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="view_through_conv" data-column="View-through conv.">
                                    <span>View-through conv.</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Attributes -->
                        <div class="ga-columns-group" data-group="attributes">
                            <div class="ga-columns-group-header" data-group-toggle="attributes">
                                <span class="material-icons group-icon">remove</span>
                                <span class="group-title">Attributes</span>
                            </div>
                            <div class="ga-columns-group-content">
                                <label class="ga-column-item">
                                    <input type="checkbox" value="ad_group_bid_adj" data-column="Ad group bid adj." checked>
                                    <span>Ad group bid adj.</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Bid simulator -->
                        <div class="ga-columns-group" data-group="bid_simulator">
                            <div class="ga-columns-group-header" data-group-toggle="bid_simulator">
                                <span class="material-icons group-icon">remove</span>
                                <span class="group-title">Bid simulator</span>
                            </div>
                            <div class="ga-columns-group-content">
                                <label class="ga-column-item">
                                    <input type="checkbox" value="est_add_clicks_top" data-column="Est. add. clicks/wk (top page bid)">
                                    <span>Est. add. clicks/wk (top page bid)</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="est_add_conv_30" data-column="Est. add. conv./wk (+30% bid adj.)">
                                    <span>Est. add. conv./wk (+30% bid adj.)</span>
                                </label>
                                <label class="ga-column-item">
                                    <input type="checkbox" value="est_add_cost_30" data-column="Est. add. cost/wk (-30% bid adj.)">
                                    <span>Est. add. cost/wk (-30% bid adj.)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Your Columns Panel -->
                <div class="ga-columns-selected">
                    <div class="ga-columns-selected-header">
                        <h4>Your columns</h4>
                        <p class="ga-columns-hint">Drag and drop to reorder</p>
                    </div>
                    <div class="ga-columns-selected-list" id="selectedColumnsList">
                        <!-- Locked columns -->
                        <div class="ga-column-selected-item locked" data-column="device">
                            <span class="material-icons">lock</span>
                            <span>Device</span>
                        </div>
                        <div class="ga-column-selected-item locked" data-column="level">
                            <span class="material-icons">lock</span>
                            <span>Level</span>
                        </div>
                        <div class="ga-column-selected-item locked" data-column="added_to">
                            <span class="material-icons">lock</span>
                            <span>Added to</span>
                        </div>
                        <div class="ga-column-selected-item locked" data-column="bid_adj">
                            <span class="material-icons">lock</span>
                            <span>Bid adj.</span>
                        </div>
                        <!-- Removable columns -->
                        <div class="ga-column-selected-item removable" data-column="ad_group_bid_adj" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Ad group bid adj.</span>
                            <button class="remove-column" data-column="ad_group_bid_adj">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="clicks" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Clicks</span>
                            <button class="remove-column" data-column="clicks">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="impr" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Impr.</span>
                            <button class="remove-column" data-column="impr">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="ctr" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>CTR</span>
                            <button class="remove-column" data-column="ctr">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="avg_cpc" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Avg. CPC</span>
                            <button class="remove-column" data-column="avg_cpc">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="cost" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Cost</span>
                            <button class="remove-column" data-column="cost">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="conv_rate" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Conv. rate</span>
                            <button class="remove-column" data-column="conv_rate">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="conversions" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Conversions</span>
                            <button class="remove-column" data-column="conversions">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                        <div class="ga-column-selected-item removable" data-column="cost_conv" draggable="true">
                            <span class="material-icons drag-handle">drag_handle</span>
                            <span>Cost / conv.</span>
                            <button class="remove-column" data-column="cost_conv">
                                <span class="material-icons">close</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="ga-columns-modal-footer">
            <div class="ga-columns-footer-left">
                <label class="ga-save-column-set">
                    <input type="checkbox" id="saveColumnSet">
                    <span>Save your column set (name required)</span>
                </label>
                <input type="text" id="columnSetName" placeholder="Enter name" class="ga-column-set-name" style="display: none;">
            </div>
            <div class="ga-columns-footer-right">
                <label class="ga-recommended-toggle">
                    <input type="checkbox" id="showRecommendedColumns" checked>
                    <span>Show recommended columns in your tables</span>
                </label>
            </div>
            <div class="ga-columns-footer-actions">
                <button class="ga-btn-secondary" id="cancelColumnsModal">Cancel</button>
                <button class="ga-btn-primary" id="applyColumnsModal">Apply</button>
            </div>
        </div>
    </div>
</div>

<style>
.ga-columns-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10000;
}

.ga-columns-modal.show {
    display: flex;
}

.ga-columns-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(2px);
}

.ga-columns-modal-content {
    position: relative;
    width: 90%;
    max-width: 1200px;
    max-height: 90vh;
    margin: auto;
    background: var(--ga-surface);
    border-radius: 12px;
    box-shadow: 0 8px 32px var(--ga-shadow);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ga-columns-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-bottom: 1px solid var(--ga-border);
}

.ga-columns-modal-title {
    font-size: 18px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0;
}

.ga-columns-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: var(--ga-text-muted);
    display: flex;
    align-items: center;
    justify-content: center;
}

.ga-columns-modal-close:hover {
    color: var(--ga-text);
    background: var(--ga-surface-hover);
    border-radius: 50%;
}

.ga-columns-modal-body {
    flex: 1;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.ga-columns-search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-bottom: 1px solid var(--ga-border);
}

.ga-columns-search .material-icons {
    color: var(--ga-text-muted);
    font-size: 20px;
}

.ga-columns-search input {
    flex: 1;
    border: none;
    background: transparent;
    color: var(--ga-text);
    font-size: 14px;
    outline: none;
}

.ga-columns-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    flex: 1;
    overflow: hidden;
}

.ga-columns-available,
.ga-columns-selected {
    overflow-y: auto;
    padding: 16px 24px;
    border-right: 1px solid var(--ga-border);
}

.ga-columns-selected {
    border-right: none;
    border-left: 1px solid var(--ga-border);
}

.ga-columns-group {
    margin-bottom: 16px;
}

.ga-columns-group-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 0;
    cursor: pointer;
    user-select: none;
}

.ga-columns-group-header .group-icon {
    font-size: 18px;
    color: var(--ga-text-muted);
    transition: transform 0.2s;
}

.ga-columns-group-header[data-collapsed="true"] .group-icon {
    transform: rotate(-90deg);
}

.ga-columns-group-header .group-title {
    font-size: 14px;
    font-weight: 500;
    color: var(--ga-text);
}

.ga-columns-group-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding-left: 26px;
    max-height: 500px;
    overflow-y: auto;
}

.ga-columns-group[data-collapsed="true"] .ga-columns-group-content {
    display: none;
}

.ga-column-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    cursor: pointer;
    border-radius: 4px;
    transition: background 0.15s;
}

.ga-column-item:hover {
    background: var(--ga-surface-hover);
}

.ga-column-item input[type="checkbox"] {
    cursor: pointer;
    width: 16px;
    height: 16px;
}

.ga-column-item span {
    font-size: 13px;
    color: var(--ga-text);
}

.ga-columns-selected-header {
    margin-bottom: 16px;
}

.ga-columns-selected-header h4 {
    font-size: 16px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0 0 4px 0;
}

.ga-columns-hint {
    font-size: 12px;
    color: var(--ga-text-muted);
    margin: 0;
}

.ga-columns-selected-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.ga-column-selected-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 4px;
    background: var(--ga-surface);
    border: 1px solid var(--ga-border);
    cursor: move;
    transition: background 0.15s;
}

.ga-column-selected-item.locked {
    cursor: default;
    background: var(--ga-surface-hover);
}

.ga-column-selected-item.removable:hover {
    background: var(--ga-surface-hover);
}

.ga-column-selected-item .material-icons {
    font-size: 18px;
    color: var(--ga-text-muted);
}

.ga-column-selected-item .drag-handle {
    cursor: grab;
}

.ga-column-selected-item .drag-handle:active {
    cursor: grabbing;
}

.ga-column-selected-item span:not(.material-icons) {
    flex: 1;
    font-size: 13px;
    color: var(--ga-text);
}

.ga-column-selected-item .remove-column {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: var(--ga-text-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    opacity: 0;
    transition: all 0.15s;
}

.ga-column-selected-item:hover .remove-column {
    opacity: 1;
}

.ga-column-selected-item .remove-column:hover {
    background: var(--ga-surface-hover);
    color: var(--ga-text);
}

.ga-column-selected-item.dragging {
    opacity: 0.5;
}

.ga-columns-modal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-top: 1px solid var(--ga-border);
    gap: 16px;
    flex-wrap: wrap;
}

.ga-columns-footer-left,
.ga-columns-footer-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ga-save-column-set,
.ga-recommended-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 13px;
    color: var(--ga-text);
}

.ga-save-column-set input,
.ga-recommended-toggle input {
    cursor: pointer;
}

.ga-column-set-name {
    padding: 6px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    color: var(--ga-text);
    font-size: 13px;
    outline: none;
    min-width: 200px;
}

.ga-column-set-name:focus {
    border-color: var(--ga-blue);
    box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.16);
}

.ga-columns-footer-actions {
    display: flex;
    gap: 8px;
    margin-left: auto;
}

.ga-btn-primary,
.ga-btn-secondary {
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.15s;
}

.ga-btn-primary {
    background: var(--ga-blue);
    color: #fff;
}

.ga-btn-primary:hover {
    background: #1765cc;
    box-shadow: 0 2px 4px rgba(26, 115, 232, 0.3);
}

.ga-btn-secondary {
    background: transparent;
    color: var(--ga-blue);
}

.ga-btn-secondary:hover {
    background: rgba(26, 115, 232, 0.08);
}

@media (max-width: 1024px) {
    .ga-columns-layout {
        grid-template-columns: 1fr;
    }
    
    .ga-columns-selected {
        border-left: none;
        border-top: 1px solid var(--ga-border);
    }
}
</style>

