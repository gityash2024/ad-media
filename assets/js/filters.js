// // Campaign Filter JavaScript
// document.addEventListener('DOMContentLoaded', function() {
    
//     // Modal Elements
//     const viewModal = document.getElementById('viewModal');
//     const campaignModal = document.getElementById('campaignModal');
    
//     // Button Elements
//     const viewDropdownBtn = document.getElementById('viewDropdownBtn');
//     const campaignDropdownBtn = document.getElementById('campaignDropdownBtn');
    
//     // Close Button Elements
//     const closeViewModal = document.getElementById('closeViewModal');
//     const closeCampaignModal = document.getElementById('closeCampaignModal');
//     const cancelCampaign = document.getElementById('cancelCampaign');
    
//     // Open View Modal
//     if (viewDropdownBtn) {
//         viewDropdownBtn.addEventListener('click', function(e) {
//             e.stopPropagation();
//             openModal(viewModal);
//         });
//     }
    
//     // Open Campaign Modal
//     if (campaignDropdownBtn) {
//         campaignDropdownBtn.addEventListener('click', function(e) {
//             e.stopPropagation();
//             openModal(campaignModal);
//         });
//     }
    
//     // Close View Modal
//     if (closeViewModal) {
//         closeViewModal.addEventListener('click', function() {
//             closeModal(viewModal);
//         });
//     }
    
//     // Close Campaign Modal
//     if (closeCampaignModal) {
//         closeCampaignModal.addEventListener('click', function() {
//             closeModal(campaignModal);
//         });
//     }
    
//     if (cancelCampaign) {
//         cancelCampaign.addEventListener('click', function() {
//             closeModal(campaignModal);
//         });
//     }
    
//     // Close modal when clicking overlay
//     const overlays = document.querySelectorAll('.filter-modal-overlay');
//     overlays.forEach(overlay => {
//         overlay.addEventListener('click', function() {
//             const modal = this.parentElement;
//             closeModal(modal);
//         });
//     });
    
//     // Close modal on ESC key
//     document.addEventListener('keydown', function(e) {
//         if (e.key === 'Escape') {
//             if (viewModal.classList.contains('active')) {
//                 closeModal(viewModal);
//             }
//             if (campaignModal.classList.contains('active')) {
//                 closeModal(campaignModal);
//             }
//         }
//     });
    
//     // Handle View Item Selection
//     const viewItems = document.querySelectorAll('.view-item');
//     viewItems.forEach(item => {
//         item.addEventListener('click', function() {
//             // Remove active class from all items in the same section
//             const section = this.closest('.view-section');
//             section.querySelectorAll('.view-item').forEach(i => {
//                 i.classList.remove('active');
//             });
            
//             // Add active class to clicked item
//             this.classList.add('active');
            
//             // Update the dropdown button text
//             const selectedText = this.querySelector('span').textContent;
//             const filterValue = viewDropdownBtn.querySelector('.filter-value');
//             if (filterValue) {
//                 filterValue.textContent = selectedText;
//             }
            
//             // Close modal after short delay
//             setTimeout(() => {
//                 closeModal(viewModal);
//             }, 200);
//         });
//     });
    
//     // Handle Campaign Checkbox Selection
//     const campaignCheckboxes = document.querySelectorAll('.campaign-checkbox');
//     campaignCheckboxes.forEach(checkbox => {
//         checkbox.addEventListener('change', function() {
//             updateCampaignSelection();
//         });
//     });
    
//     // Apply Campaign Selection
//     const applyBtn = campaignModal?.querySelector('.btn-primary');
//     if (applyBtn) {
//         applyBtn.addEventListener('click', function() {
//             const selectedCount = document.querySelectorAll('.campaign-checkbox:checked').length;
//             const filterValue = campaignDropdownBtn.querySelector('.filter-value');
            
//             if (selectedCount === 0) {
//                 filterValue.textContent = 'Select a campaign';
//             } else if (selectedCount === 1) {
//                 const checkedCheckbox = document.querySelector('.campaign-checkbox:checked');
//                 const campaignName = checkedCheckbox.nextElementSibling.textContent;
//                 filterValue.textContent = campaignName;
//             } else {
//                 filterValue.textContent = `${selectedCount} campaigns selected`;
//             }
            
//             closeModal(campaignModal);
//         });
//     }
    
//     // Clear All Campaigns
//     const clearAllBtn = campaignModal?.querySelector('.btn-secondary:not(#cancelCampaign)');
//     if (clearAllBtn) {
//         clearAllBtn.addEventListener('click', function() {
//             campaignCheckboxes.forEach(checkbox => {
//                 checkbox.checked = false;
//             });
//             updateCampaignSelection();
//         });
//     }
    
//     // Search Campaigns
//     const searchInput = document.querySelector('.modal-search-input');
//     if (searchInput) {
//         searchInput.addEventListener('input', function() {
//             const searchTerm = this.value.toLowerCase();
//             const campaignItems = document.querySelectorAll('.campaign-item');
            
//             campaignItems.forEach(item => {
//                 const label = item.querySelector('label').textContent.toLowerCase();
//                 if (label.includes(searchTerm)) {
//                     item.style.display = 'flex';
//                 } else {
//                     item.style.display = 'none';
//                 }
//             });
//         });
//     }
    
//     // Helper Functions
//     function openModal(modal) {
//         if (modal) {
//             // Close any other open modals
//             document.querySelectorAll('.filter-modal.active').forEach(m => {
//                 if (m !== modal) {
//                     closeModal(m);
//                 }
//             });
            
//             modal.classList.add('active');
//             document.body.style.overflow = 'hidden';
//         }
//     }
    
//     function closeModal(modal) {
//         if (modal) {
//             modal.classList.remove('active');
//             document.body.style.overflow = '';
//         }
//     }
    
//     function updateCampaignSelection() {
//         const selectedCount = document.querySelectorAll('.campaign-checkbox:checked').length;
//         const filterLabel = campaignDropdownBtn.querySelector('.filter-label');
        
//         if (filterLabel) {
//             filterLabel.textContent = `Campaigns (${selectedCount} selected)`;
//         }
//     }
    
//     // Create View Button
//     const createViewBtn = document.querySelector('.create-view-btn');
//     if (createViewBtn) {
//         createViewBtn.addEventListener('click', function() {
//             alert('Create view functionality would be implemented here');
//         });
//     }
    
//     // Feedback Button
//     const feedbackBtn = document.querySelector('.btn-feedback');
//     if (feedbackBtn) {
//         feedbackBtn.addEventListener('click', function() {
//             alert('Feedback form would open here');
//         });
//     }
    
// });
// Campaign Filter jQuery
$(document).ready(function () {
    const filterOptions = {
        'Campaign status': {
            operators: ['is'],
            values: ['Enabled', 'Paused', 'Removed', 'Eligible']
        },
        'Ad group status': {
            operators: ['is'],
            values: ['Enabled', 'Paused', 'Removed', 'Eligible']
        },
        'Ad type': {
            operators: ['contains any', 'contains all', 'contains none'],
            values: ['Search', 'Display', 'Video', 'Performance Max', 'Shopping', 'App', 'Smart', 'Hotel', 'Demand Gen', 'Local']
        },
        'Device': {
            operators: ['contains any', 'contains none'],
            values: ['Mobile', 'Desktop', 'Tablet', 'TV', 'Other']
        },
        'Campaign label': {
            operators: ['contains any', 'contains all', 'contains none'],
            values: ['Sale', 'Brand', 'Remarketing', 'Seasonal', 'Holiday', 'Promotion']
        },
        'Account name': {
            operators: ['contains', 'does not contain', 'contains (case sensitive)', 'does not contain (case sensitive)', 'equals (case sensitive)', 'starts with'],
            values: []
        },
        'Accounts': {
            operators: ['is'],
            values: ['Tbs Studio', 'colladome it network solutions pvt ltd']
        },
        'Bid strategy name': {
            operators: ['contains', 'does not contain', 'contains (case sensitive)', 'does not contain (case sensitive)', 'equals (case sensitive)', 'starts with'],
            values: []
        },
        'Bid strategy type': {
            operators: ['is'],
            values: ['Target CPA', 'Target CPC', 'Target ROAS', 'Maximize clicks', 'Target CPV', 'Maximize conversions', 'Maximize conversion value', 'Target search page location', 'Target outranking share', 'Enhanced CPC', 'Fixed CPM']
        },
        'Campaign': {
            operators: ['is'],
            values: ['Campaign #1', 'Performance Max-2', 'Search campaign - Tbs Studio@3 oct', 'Search-2', 'Video views - 2025-10-11']
        },
        'Campaign name': {
            operators: ['contains', 'does not contain', 'contains (case sensitive)', 'does not contain (case sensitive)', 'equals (case sensitive)', 'starts with'],
            values: []
        },
        'Campaign type': {
            operators: ['is'],
            values: ['Search', 'Display', 'Shopping', 'Video', 'App', 'Smart', 'Hotel', 'Demand Gen', 'Local', 'Performance Max']
        }
    };
    let filterState = [
        { type: 'Campaign status', operator: 'is', values: ['Enabled', 'Paused'] },
        { type: 'Ad group status', operator: 'is', values: ['Enabled', 'Paused'] }
    ];
    let activeFilterType = null;

    // Modal Elements
    const $viewModal = $('#viewModal');
    const $campaignModal = $('#campaignModal');
    const $addFilterModal = $('#addFilterModal');

    // Buttons
    const $viewDropdownBtn = $('#viewDropdownBtn');
    const $campaignDropdownBtn = $('#campaignDropdownBtn');
    const $addFilterBtn = $('#addFilterBtn');

    // Close Buttons
    const $closeViewModal = $('#closeViewModal');
    const $closeCampaignModal = $('#closeCampaignModal');
    const $cancelCampaign = $('#cancelCampaign');
    const $closeAddFilter = $('#closeAddFilter');
    const $cancelAddFilter = $('#cancelAddFilter');
    const $clearAddFilter = $('#clearAddFilter');
    const $applyAddFilter = $('#applyAddFilter');
    const $filterValueList = $('#filterValueList');
    const $filterOperatorSelect = $('#filterOperatorSelect');
    const $filterSearchInput = $('#filterSearchInput');
    const $filterMenu = $('#filterMenu');
    const $addFilterTitle = $('#addFilterTitle');
    const $filterPills = $('#filterPills');

    // -------- OPEN MODALS --------
    $viewDropdownBtn.on('click', function (e) {
        e.stopPropagation();
        openModal($viewModal, $viewDropdownBtn);
    });

    $campaignDropdownBtn.on('click', function (e) {
        e.stopPropagation();
        openModal($campaignModal, $campaignDropdownBtn);
    });

    $addFilterBtn.on('click', function (e) {
        e.stopPropagation();
        toggleFilterMenu();
    });

    // -------- CLOSE MODALS --------
    $closeViewModal.on('click', function () {
        closeModal($viewModal);
    });

    $closeCampaignModal.on('click', function () {
        closeModal($campaignModal);
    });

    $cancelCampaign.on('click', function () {
        closeModal($campaignModal);
    });

    $closeAddFilter.on('click', function () { closeModal($addFilterModal); });
    $cancelAddFilter.on('click', function () { closeModal($addFilterModal); });
    $applyAddFilter.on('click', function () {
        const operator = $filterOperatorSelect.val();
        const selectedValues = [];
        $filterValueList.find('input[type="checkbox"]:checked').each(function () {
            selectedValues.push($(this).val());
        });
        if (!activeFilterType || selectedValues.length === 0) {
            closeModal($addFilterModal);
            return;
        }
        const existingIdx = filterState.findIndex(f => f.type === activeFilterType);
        if (existingIdx >= 0) {
            filterState[existingIdx].values = selectedValues;
            filterState[existingIdx].operator = operator;
        } else {
            filterState.push({ type: activeFilterType, operator, values: selectedValues });
        }
        renderPills();
        applyFilters();
        closeModal($addFilterModal);
        
        // Trigger custom event for campaigns.js
        if (typeof $ !== 'undefined') {
            $(document).trigger('filtersApplied');
        }
    });

    $filterSearchInput.on('input', function () {
        renderValueList(activeFilterType, $(this).val());
    });

    $filterPills.on('click', '.remove-filter', function () {
        const type = $(this).closest('.filter-pill').data('type');
        removeFilterByType(type);
    });
    
    // Function to remove filter by type (can be called from outside)
    function removeFilterByType(type) {
        filterState = filterState.filter(f => f.type !== type);
        renderPills();
        applyFilters();
        
        // Trigger custom event for campaigns.js
        if (typeof $ !== 'undefined') {
            $(document).trigger('filtersApplied');
        }
    }
    
    // Function to update filter state (can be called from outside)
    function updateFilterState(type, operator, values) {
        const existingIdx = filterState.findIndex(f => f.type === type);
        if (existingIdx >= 0) {
            filterState[existingIdx].values = values;
            filterState[existingIdx].operator = operator;
        } else {
            filterState.push({ type: type, operator: operator, values: values });
        }
        renderPills();
        applyFilters();
        
        // Trigger custom event for campaigns.js
        if (typeof $ !== 'undefined') {
            $(document).trigger('filtersApplied');
        }
    }
    
    // Expose functions globally
    window.updateFilterState = updateFilterState;
    window.removeFilterByType = removeFilterByType;
    
    // Listen for removeFilter event from campaigns.php
    $(document).on('removeFilter', function(e, filterType) {
        removeFilterByType(filterType);
    });

    // Close on ESC key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });

    // -------- VIEW ITEM SELECTION --------
    $('.view-item').on('click', function () {

        $('.view-item').removeClass('active');
        $(this).addClass('active');

        const selectedText = $(this).find('span').text();
        $viewDropdownBtn.find('.filter-value').text(selectedText);

        setTimeout(() => closeModal($viewModal), 200);
    });

    // -------- CAMPAIGN CHECKBOX SELECTION --------
    $('.campaign-checkbox').on('change', function () {
        updateCampaignSelection();
    });

    // Apply button
    $campaignModal.find('.btn-primary').on('click', function () {

        const checked = $('.campaign-checkbox:checked');
        const count = checked.length;

        const $filterValue = $campaignDropdownBtn.find('.filter-value');

        if (count === 0) {
            $filterValue.text('Select a campaign');
        } else if (count === 1) {
            $filterValue.text(checked.next('label').text());
        } else {
            $filterValue.text(`${count} campaigns selected`);
        }

        applyFilters();
        closeModal($campaignModal);
        
        // Trigger custom event for campaigns.js
        if (typeof $ !== 'undefined') {
            $(document).trigger('filtersApplied');
        }
    });

    // Clear All button
    $campaignModal.find('.btn-secondary').not('#cancelCampaign').on('click', function () {
        $('.campaign-checkbox').prop('checked', false);
        updateCampaignSelection();
        applyFilters();
    });

    // -------- SEARCH CAMPAIGNS --------
    $('.modal-search-input').on('input', function () {
        const search = $(this).val().toLowerCase();

        $('.campaign-item').each(function () {
            const label = $(this).find('label').text().toLowerCase();

            $(this).toggle(label.includes(search));
        });
    });

    // -------- HELPER FUNCTIONS --------
    function setTriggerState($trigger, isOpen) {
        if (!$trigger || !$trigger.length) return;
        $trigger.toggleClass('is-open', isOpen);
        $trigger.attr('aria-expanded', isOpen);
    }

    function positionModal($modal) {
        const $content = $modal.find('.filter-modal-content');
        const triggerSelector = $modal.data('trigger');
        const $trigger = triggerSelector ? $(triggerSelector) : null;
        if (!$content.length || !$trigger || !$trigger.length) return;

        const offset = $trigger.offset();
        if (!offset) return;

        const scrollTop = $(window).scrollTop();
        const scrollLeft = $(window).scrollLeft();

        const top = offset.top - scrollTop + $trigger.outerHeight() + 8;
        const modalWidth = $content.outerWidth();
        const availableWidth = $(window).width() - 24;
        let left = offset.left - scrollLeft;

        if (left + modalWidth > availableWidth) {
            left = Math.max(16, availableWidth - modalWidth);
        }

        $content.css({ top, left });
    }

    function closeModal($modal) {
        if (!$modal || !$modal.length) return;
        const triggerSelector = $modal.data('trigger');
        const $trigger = triggerSelector ? $(triggerSelector) : null;
        $modal.removeClass('active');
        setTriggerState($trigger, false);
        $('body').css('overflow', '');
    }

    function closeAllModals() {
        closeModal($viewModal);
        closeModal($campaignModal);
        closeModal($addFilterModal);
    }

    function openModal($modal, $trigger) {
        $('.filter-modal.active').not($modal).each(function () {
            closeModal($(this));
        });
        setTriggerState($trigger, true);
        if (!$modal.hasClass('active')) {
            $modal.addClass('active');
        }
        positionModal($modal);
        $('body').css('overflow', 'hidden');
    }

    $('.filter-modal').on('mousedown', function (e) {
        if ($(e.target).is('.filter-modal-backdrop')) {
            closeModal($(this));
        }
    });

    $(document).on('mousedown', function (e) {
        const $target = $(e.target);
        const insideModal = $target.closest('.filter-modal-content').length;
        const isTrigger = $target.closest('.filter-dropdown-btn').length || $target.closest('#filterMenu').length;
        const isFilterMenuButton = $target.closest('#filterMenu').length;
        if (!insideModal && !isTrigger) {
            closeAllModals();
            closeFilterMenu();
        }
        if (!isFilterMenuButton && !$target.is('#addFilterBtn')) {
            closeFilterMenu();
        }
    });

    $(window).on('resize scroll', function () {
        $('.filter-modal.active').each(function () {
            positionModal($(this));
        });
    });

    $filterMenu.on('click', 'button', function () {
        const type = $(this).data('filter');
        closeFilterMenu();
        hydrateFilterModal(type);
        openModal($addFilterModal, $addFilterBtn);
    });

    function updateCampaignSelection() {
        const count = $('.campaign-checkbox:checked').length;
        $campaignDropdownBtn.find('.filter-label').text(`Campaigns (${count} selected)`);
    }

    function renderPills() {
        $filterPills.empty();
        
        // Also update the static filter pills in campaigns.php
        const staticPills = document.querySelectorAll('.ga-nav-2 .ga-filter-pill');
        staticPills.forEach(pill => pill.remove());
        
        filterState.forEach(({ type, values, operator }) => {
            const label = `${type}: ${values.join(', ')}${operator ? ` (${operator})` : ''}`;
            $filterPills.append(`<div class="filter-pill" data-type="${type}">${label}<button class="remove-filter" aria-label="Remove filter ${type}">&times;</button></div>`);
            
            // Also create/update static filter pill in campaigns.php
            const nav2 = document.querySelector('.ga-nav-2');
            if (nav2) {
                const pill = document.createElement('div');
                pill.className = 'ga-filter-pill';
                pill.setAttribute('data-filter-type', type);
                const closeIcon = document.createElement('span');
                closeIcon.className = 'material-icons close-icon';
                closeIcon.textContent = 'close';
                closeIcon.setAttribute('onclick', 'removeFilterFromPill(this, event)');
                pill.innerHTML = label;
                pill.appendChild(closeIcon);
                const filterInput = nav2.querySelector('.ga-filter-input');
                if (filterInput) {
                    nav2.insertBefore(pill, filterInput);
                }
            }
        });
        
        if (!filterState.length) {
            $filterPills.append('<span class="text-muted small">No filters applied</span>');
        }
        // Apply filters after rendering pills
        applyFilters();
    }

    // Function to apply filters to campaign table rows
    function applyFilters() {
        const $rows = $('#campaigns-table tbody tr').not('.ga-drafts-row, .ga-total-row');
        const selectedCampaigns = [];
        $('.campaign-checkbox:checked').each(function() {
            selectedCampaigns.push($(this).val());
        });

        // If no filters and no selected campaigns, show all rows
        if (filterState.length === 0 && selectedCampaigns.length === 0) {
            $rows.show();
            updateTotalRows();
            return;
        }

        $rows.each(function() {
            const $row = $(this);
            const campaignName = $row.data('campaign');
            let showRow = true;

            // Filter by selected campaigns
            if (selectedCampaigns.length > 0) {
                if (!selectedCampaigns.includes(campaignName)) {
                    showRow = false;
                }
            }

            // Apply other filters only if filterState is not empty
            if (filterState.length > 0) {
                filterState.forEach(filter => {
                    if (!showRow) return; // Skip if already filtered out

                    const filterType = filter.type;
                    const filterValues = filter.values;
                    const operator = filter.operator;

                    if (filterType === 'Campaign status') {
                        let rowStatus = $row.data('status') || '';
                        // Map "Eligible" to "Enabled" for filtering
                        if (rowStatus === 'Eligible') {
                            rowStatus = 'Enabled';
                        }
                        if (operator === 'is') {
                            if (!filterValues.includes(rowStatus)) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Ad group status') {
                        let rowStatus = $row.data('ad-group-status') || $row.data('status') || '';
                        if (rowStatus === 'Eligible') {
                            rowStatus = 'Enabled';
                        }
                        if (operator === 'is') {
                            if (!filterValues.includes(rowStatus)) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Ad type') {
                        const rowType = $row.data('type') || '';
                        if (operator === 'contains any') {
                            if (!filterValues.some(val => rowType.includes(val))) {
                                showRow = false;
                            }
                        } else if (operator === 'contains all') {
                            if (!filterValues.every(val => rowType.includes(val))) {
                                showRow = false;
                            }
                        } else if (operator === 'contains none') {
                            if (filterValues.some(val => rowType.includes(val))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Device') {
                        const rowDevices = ($row.data('device') || '').split(',').map(d => d.trim());
                        if (operator === 'contains any') {
                            if (!filterValues.some(val => rowDevices.includes(val))) {
                                showRow = false;
                            }
                        } else if (operator === 'contains none') {
                            if (filterValues.some(val => rowDevices.includes(val))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Campaign label') {
                        const rowLabel = $row.data('label') || '';
                        if (operator === 'contains any') {
                            if (!filterValues.some(val => rowLabel.includes(val))) {
                                showRow = false;
                            }
                        } else if (operator === 'contains all') {
                            if (!filterValues.every(val => rowLabel.includes(val))) {
                                showRow = false;
                            }
                        } else if (operator === 'contains none') {
                            if (filterValues.some(val => rowLabel.includes(val))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Account name') {
                        // Filter by account name - text-based filter
                        const rowAccount = ($row.data('account') || '').toLowerCase();
                        const caseSensitive = operator.includes('case sensitive');
                        const searchText = caseSensitive ? ($row.data('account') || '') : rowAccount;
                        
                        if (filterValues.length > 0) {
                            let matches = false;
                            filterValues.forEach(val => {
                                const searchVal = caseSensitive ? val : val.toLowerCase();
                                if (operator === 'contains' || operator === 'contains (case sensitive)') {
                                    if (searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'does not contain' || operator === 'does not contain (case sensitive)') {
                                    if (!searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'equals (case sensitive)') {
                                    if (searchText === searchVal) matches = true;
                                } else if (operator === 'starts with') {
                                    if (searchText.startsWith(searchVal)) matches = true;
                                }
                            });
                            if (!matches) showRow = false;
                        }
                    } else if (filterType === 'Accounts') {
                        // Filter by accounts - checkbox-based filter
                        const rowAccount = ($row.data('account') || '').toLowerCase();
                        if (operator === 'is') {
                            if (!filterValues.some(val => rowAccount.includes(val.toLowerCase()))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Campaign name') {
                        // Filter by campaign name - text-based filter
                        const rowCampaign = ($row.data('campaign') || '').toLowerCase();
                        const caseSensitive = operator.includes('case sensitive');
                        const searchText = caseSensitive ? ($row.data('campaign') || '') : rowCampaign;
                        
                        if (filterValues.length > 0) {
                            let matches = false;
                            filterValues.forEach(val => {
                                const searchVal = caseSensitive ? val : val.toLowerCase();
                                if (operator === 'contains' || operator === 'contains (case sensitive)') {
                                    if (searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'does not contain' || operator === 'does not contain (case sensitive)') {
                                    if (!searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'equals (case sensitive)') {
                                    if (searchText === searchVal) matches = true;
                                } else if (operator === 'starts with') {
                                    if (searchText.startsWith(searchVal)) matches = true;
                                }
                            });
                            if (!matches) showRow = false;
                        }
                    } else if (filterType === 'Campaign type') {
                        // Filter by campaign type
                        const rowType = ($row.data('type') || '').toLowerCase();
                        if (operator === 'is') {
                            if (!filterValues.some(val => rowType.includes(val.toLowerCase()))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Bid strategy type') {
                        // Filter by bid strategy type
                        const rowBidStrategy = ($row.data('bid-strategy') || '').toLowerCase();
                        if (operator === 'is') {
                            if (!filterValues.some(val => rowBidStrategy.includes(val.toLowerCase()))) {
                                showRow = false;
                            }
                        }
                    } else if (filterType === 'Bid strategy name') {
                        // Filter by bid strategy name - text-based filter
                        const rowBidStrategyName = ($row.data('bid-strategy-name') || '').toLowerCase();
                        const caseSensitive = operator.includes('case sensitive');
                        const searchText = caseSensitive ? ($row.data('bid-strategy-name') || '') : rowBidStrategyName;
                        
                        if (filterValues.length > 0) {
                            let matches = false;
                            filterValues.forEach(val => {
                                const searchVal = caseSensitive ? val : val.toLowerCase();
                                if (operator === 'contains' || operator === 'contains (case sensitive)') {
                                    if (searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'does not contain' || operator === 'does not contain (case sensitive)') {
                                    if (!searchText.includes(searchVal)) matches = true;
                                } else if (operator === 'equals (case sensitive)') {
                                    if (searchText === searchVal) matches = true;
                                } else if (operator === 'starts with') {
                                    if (searchText.startsWith(searchVal)) matches = true;
                                }
                            });
                            if (!matches) showRow = false;
                        }
                    } else if (filterType === 'Campaign') {
                        // Filter by selected campaigns - checkbox-based filter
                        if (operator === 'is' && filterValues.length > 0) {
                            const rowCampaign = $row.data('campaign') || '';
                            if (!filterValues.includes(rowCampaign)) {
                                showRow = false;
                            }
                        }
                    }
                });
            }

            // Show or hide row
            $row.toggle(showRow);
        });

        // Update total rows visibility
        updateTotalRows();
    }

    function updateTotalRows() {
        const visibleRows = $('#campaigns-table tbody tr').not('.ga-drafts-row, .ga-total-row').filter(':visible').length;
        const totalRows = $('#campaigns-table tbody tr').not('.ga-drafts-row, .ga-total-row').length;
        
        // Update pagination info
        const $paginationInfo = $('#campaign-pagination-info');
        if ($paginationInfo.length) {
            $paginationInfo.text(`1-${visibleRows} of ${totalRows}`);
        }
    }

    function renderValueList(type, search = '') {
        if (!type) return;
        const config = filterOptions[type] || { values: [] };
        const current = filterState.find(f => f.type === type);
        const selectedValues = current ? current.values : [];
        const values = config.values || [];
        const filtered = values.filter(val => val.toLowerCase().includes(search.toLowerCase()));
        if (!filtered.length) {
            $filterValueList.html('<div class="filter-empty">No results</div>');
            return;
        }
        const items = filtered.map(val => {
            const checked = selectedValues.includes(val) ? 'checked' : '';
            const safeId = `filter-${type.replace(/\s+/g, '-').toLowerCase()}-${val.replace(/\s+/g, '-').toLowerCase()}`;
            return `<div class="form-check"><input class="form-check-input" type="checkbox" value="${val}" id="${safeId}" ${checked}><label class="form-check-label" for="${safeId}">${val}</label></div>`;
        }).join('');
        $filterValueList.html(`<div class="filter-value-list">${items}</div>`);
    }

    function hydrateFilterModal(type) {
        activeFilterType = type;
        const config = filterOptions[type] || { operators: [], values: [] };
        const current = filterState.find(f => f.type === type);
        $addFilterTitle.text(type);
        $filterOperatorSelect.empty();
        (config.operators || []).forEach(op => {
            const sel = current && current.operator === op ? 'selected' : '';
            $filterOperatorSelect.append(`<option value="${op}" ${sel}>${op}</option>`);
        });
        if (config.operators && config.operators.length && !$filterOperatorSelect.val()) {
            $filterOperatorSelect.val(config.operators[0]);
        }
        $filterSearchInput.val('');
        renderValueList(type);
    }

    function toggleFilterMenu() {
        if ($filterMenu.hasClass('active')) {
            closeFilterMenu();
            return;
        }
        buildFilterMenu();
        const btnOffset = $addFilterBtn.offset();
        const wrapOffset = $filterMenu.parent().offset();
        const btnWidth = $addFilterBtn.outerWidth();
        if (btnOffset && wrapOffset) {
            $filterMenu.css({
                top: btnOffset.top - wrapOffset.top + $addFilterBtn.outerHeight() + 6,
                left: btnOffset.left - wrapOffset.left,
                minWidth: Math.max(220, btnWidth)
            });
        }
        $filterMenu.addClass('active');
        $addFilterBtn.attr('aria-expanded', 'true');
    }

    function closeFilterMenu() {
        $filterMenu.removeClass('active');
        $addFilterBtn.attr('aria-expanded', 'false');
    }

    function buildFilterMenu() {
        const items = Object.keys(filterOptions).map(key => {
            return `<button type="button" data-filter="${key}">${key}</button>`;
        }).join('');
        $filterMenu.html(items);
    }

    // -------- OTHER BUTTONS --------
    $('.create-view-btn').on('click', function () {
        closeAllModals();
    });

    $('.btn-feedback').on('click', function () {
        closeAllModals();
    });

    renderPills();
    
    // Initialize filters on page load
    applyFilters();
    
    // Trigger initial event
    $(document).trigger('filtersApplied');
});
