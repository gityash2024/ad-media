/**
 * Column Modification Functionality for When and Where Ads Showed
 * Separate file to avoid re-rendering issues
 */

(function() {
    'use strict';

    // Column state management
    const columnState = {
        selectedColumns: ['device', 'level', 'added_to', 'bid_adj', 'ad_group_bid_adj', 'clicks', 'impr', 'ctr', 'avg_cpc', 'cost', 'conv_rate', 'conversions', 'cost_conv'],
        lockedColumns: ['device', 'level', 'added_to', 'bid_adj'],
        availableColumns: {},
        currentTab: 'devices'
    };

    // Initialize column modification
    function initColumnModification() {
        const $modal = $('#modifyColumnsModal');
        if (!$modal.length) return;

        // Group toggle functionality
        $('[data-group-toggle]').on('click', function() {
            const group = $(this).data('group-toggle');
            const $group = $(`[data-group="${group}"]`);
            const $content = $group.find('.ga-columns-group-content');
            const $icon = $(this).find('.group-icon');
            const isCollapsed = $group.attr('data-collapsed') === 'true';
            
            if (isCollapsed) {
                $content.slideDown(200);
                $icon.text('remove');
                $group.attr('data-collapsed', 'false');
                $(this).attr('data-collapsed', 'false');
            } else {
                $content.slideUp(200);
                $icon.text('add');
                $group.attr('data-collapsed', 'true');
                $(this).attr('data-collapsed', 'true');
            }
        });

        // Column checkbox change
        $('.ga-column-item input[type="checkbox"]').on('change', function() {
            const $item = $(this).closest('.ga-column-item');
            const columnValue = $(this).val();
            const columnName = $(this).data('column');
            const isChecked = $(this).is(':checked');

            if (isChecked) {
                addColumnToSelected(columnValue, columnName);
            } else {
                removeColumnFromSelected(columnValue);
            }
        });

        // Remove column button
        $(document).on('click', '.remove-column', function(e) {
            e.stopPropagation();
            const columnValue = $(this).data('column');
            removeColumnFromSelected(columnValue);
            // Uncheck in available columns
            $(`.ga-column-item input[value="${columnValue}"]`).prop('checked', false);
        });

        // Column search
        $('#columnsSearchInput').on('input', function() {
            const search = $(this).val().toLowerCase();
            $('.ga-column-item').each(function() {
                const text = $(this).text().toLowerCase();
                const $group = $(this).closest('.ga-columns-group');
                $(this).toggle(text.includes(search));
                
                // Show/hide group if no visible items
                const visibleItems = $group.find('.ga-column-item:visible').length;
                if (visibleItems === 0 && search) {
                    $group.hide();
                } else {
                    $group.show();
                }
            });
        });

        // Save column set toggle
        $('#saveColumnSet').on('change', function() {
            const $nameInput = $('#columnSetName');
            if ($(this).is(':checked')) {
                $nameInput.show().focus();
            } else {
                $nameInput.hide();
            }
        });

        // Drag and drop for column reordering
        initDragAndDrop();
    }

    // Add column to selected list
    function addColumnToSelected(columnValue, columnName) {
        if (columnState.lockedColumns.includes(columnValue)) {
            return; // Don't add locked columns
        }

        if (columnState.selectedColumns.includes(columnValue)) {
            return; // Already added
        }

        // Find position after locked columns
        const lockedCount = columnState.lockedColumns.length;
        const insertIndex = lockedCount + (columnState.selectedColumns.length - lockedCount);

        columnState.selectedColumns.splice(insertIndex, 0, columnValue);
        renderSelectedColumns();
    }

    // Remove column from selected list
    function removeColumnFromSelected(columnValue) {
        if (columnState.lockedColumns.includes(columnValue)) {
            return; // Can't remove locked columns
        }

        const index = columnState.selectedColumns.indexOf(columnValue);
        if (index > -1) {
            columnState.selectedColumns.splice(index, 1);
            renderSelectedColumns();
        }
    }

    // Render selected columns list
    function renderSelectedColumns() {
        const $list = $('#selectedColumnsList');
        if (!$list.length) return;

        let html = '';

        // Render locked columns first
        columnState.lockedColumns.forEach(col => {
            const colName = getColumnDisplayName(col);
            html += `
                <div class="ga-column-selected-item locked" data-column="${col}">
                    <span class="material-icons">lock</span>
                    <span>${colName}</span>
                </div>`;
        });

        // Render removable columns
        columnState.selectedColumns.forEach(col => {
            if (columnState.lockedColumns.includes(col)) return;
            
            const colName = getColumnDisplayName(col);
            html += `
                <div class="ga-column-selected-item removable" data-column="${col}" draggable="true">
                    <span class="material-icons drag-handle">drag_handle</span>
                    <span>${colName}</span>
                    <button class="remove-column" data-column="${col}">
                        <span class="material-icons">close</span>
                    </button>
                </div>`;
        });

        $list.html(html);
        initDragAndDrop();
    }

    // Get column display name
    function getColumnDisplayName(columnValue) {
        const names = {
            'device': 'Device',
            'level': 'Level',
            'added_to': 'Added to',
            'bid_adj': 'Bid adj.',
            'ad_group_bid_adj': 'Ad group bid adj.',
            'clicks': 'Clicks',
            'impr': 'Impr.',
            'ctr': 'CTR',
            'avg_cpc': 'Avg. CPC',
            'cost': 'Cost',
            'conv_rate': 'Conv. rate',
            'conversions': 'Conversions',
            'cost_conv': 'Cost / conv.'
        };
        return names[columnValue] || columnValue;
    }

    // Initialize drag and drop
    function initDragAndDrop() {
        const $items = $('.ga-column-selected-item.removable');
        
        $items.each(function() {
            $(this).off('dragstart dragend dragover drop');
            
            $(this).on('dragstart', function(e) {
                $(this).addClass('dragging');
                e.originalEvent.dataTransfer.effectAllowed = 'move';
                e.originalEvent.dataTransfer.setData('text/html', $(this).html());
            });

            $(this).on('dragend', function() {
                $(this).removeClass('dragging');
            });

            $(this).on('dragover', function(e) {
                e.preventDefault();
                e.originalEvent.dataTransfer.dropEffect = 'move';
                
                const $dragging = $('.dragging');
                if ($dragging.length && !$(this).hasClass('locked')) {
                    const afterElement = getDragAfterElement(this, e.clientY);
                    if (afterElement == null) {
                        $(this).closest('#selectedColumnsList').append($dragging);
                    } else {
                        $(afterElement).before($dragging);
                    }
                }
            });

            $(this).on('drop', function(e) {
                e.preventDefault();
                updateColumnOrder();
            });
        });
    }

    // Get element after which to insert dragged element
    function getDragAfterElement(container, y) {
        const draggableElements = [...$(container).closest('#selectedColumnsList').find('.ga-column-selected-item.removable:not(.dragging)')];
        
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

    // Update column order from DOM
    function updateColumnOrder() {
        const newOrder = [];
        
        // Keep locked columns first
        columnState.lockedColumns.forEach(col => {
            newOrder.push(col);
        });
        
        // Add removable columns in their current order
        $('#selectedColumnsList .ga-column-selected-item.removable').each(function() {
            const col = $(this).data('column');
            if (col && !columnState.lockedColumns.includes(col)) {
                newOrder.push(col);
            }
        });
        
        columnState.selectedColumns = newOrder;
    }

    // Apply column changes to table
    function applyColumnChanges() {
        // This would update the actual table columns
        // For now, just log the state
        console.log('Applied columns:', columnState.selectedColumns);
        
        // Update table headers based on selected columns
        updateTableHeaders();
    }

    // Update table headers
    function updateTableHeaders() {
        // Implementation would update the DataTable columns
        // This is a placeholder for the actual implementation
    }

    // Initialize when DOM is ready
    $(document).ready(function() {
        initColumnModification();
        renderSelectedColumns();
        
        // Apply button handler
        $('#applyColumnsModal').on('click', function() {
            updateColumnOrder();
            applyColumnChanges();
            $('#modifyColumnsModal').removeClass('show');
        });
    });

})();

