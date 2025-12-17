// Campaigns Page Functionality
// This file handles all campaigns page interactions including filters, date picker, tables, and modals

(function() {
    'use strict';

    // ========== DATE RANGE PICKER ==========
    let currentMonth1 = new Date();
    let currentMonth2 = new Date();
    currentMonth2.setMonth(currentMonth2.getMonth() + 1);
    
    let selectedStartDate = null;
    let selectedEndDate = null;
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                       'July', 'August', 'September', 'October', 'November', 'December'];
    const monthNamesShort = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const dayNames = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];

    function formatDate(date) {
        if (!date) return '';
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const year = date.getFullYear();
        return `${month}/${day}/${year}`;
    }

    function formatDisplayDate(date) {
        if (!date) return '';
        return `${monthNamesShort[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
    }

    function getDaysInMonth(year, month) {
        return new Date(year, month + 1, 0).getDate();
    }

    function getFirstDayOfMonth(year, month) {
        return new Date(year, month, 1).getDay();
    }

    function isSameDate(date1, date2) {
        if (!date1 || !date2) return false;
        return date1.getFullYear() === date2.getFullYear() &&
               date1.getMonth() === date2.getMonth() &&
               date1.getDate() === date2.getDate();
    }

    function renderCalendar(calendarId, month, year) {
        const grid = document.getElementById(calendarId);
        if (!grid) return;
        
        const calendarContainer = grid.closest('.ga-calendar');
        if (calendarContainer) {
            const monthYearEl = calendarContainer.querySelector('.ga-cal-month-year');
            if (monthYearEl) {
                monthYearEl.textContent = `${monthNames[month]} ${year}`;
            }
        }
        
        grid.innerHTML = '';
        
        // Add day headers
        dayNames.forEach(day => {
            const header = document.createElement('div');
            header.className = 'ga-cal-day-header';
            header.textContent = day;
            grid.appendChild(header);
        });
        
        const daysInMonth = getDaysInMonth(year, month);
        const firstDay = getFirstDayOfMonth(year, month);
        
        // Add empty cells for days before month starts
        for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement('div');
            empty.className = 'ga-cal-day empty';
            grid.appendChild(empty);
        }
        
        // Add days of the month
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        for (let day = 1; day <= daysInMonth; day++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'ga-cal-day';
            dayEl.textContent = day;
            dayEl.dataset.date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
            const currentDate = new Date(year, month, day);
            
            // Check if date is selected
            if (selectedStartDate && isSameDate(currentDate, selectedStartDate)) {
                dayEl.classList.add('selected', 'start-date');
            }
            if (selectedEndDate && isSameDate(currentDate, selectedEndDate)) {
                dayEl.classList.add('selected', 'end-date');
            }
            
            // Check if date is in range
            if (selectedStartDate && selectedEndDate) {
                if (currentDate >= selectedStartDate && currentDate <= selectedEndDate) {
                    dayEl.classList.add('in-range');
                }
            }
            
            // Disable future dates
            if (currentDate > today) {
                dayEl.style.opacity = '0.3';
                dayEl.style.cursor = 'not-allowed';
                dayEl.style.pointerEvents = 'none';
            } else {
                dayEl.style.cursor = 'pointer';
                dayEl.addEventListener('click', () => handleDateClick(currentDate));
            }
            
            // Style for today
            if (isSameDate(currentDate, today)) {
                dayEl.classList.add('today');
            }
            
            grid.appendChild(dayEl);
        }
    }

    function handleDateClick(date) {
        if (!selectedStartDate || (selectedStartDate && selectedEndDate)) {
            selectedStartDate = new Date(date);
            selectedEndDate = null;
        } else {
            if (date < selectedStartDate) {
                selectedEndDate = new Date(selectedStartDate);
                selectedStartDate = new Date(date);
            } else {
                selectedEndDate = new Date(date);
            }
        }
        
        updateDateDisplay();
        renderCalendars();
    }

    function updateDateDisplay() {
        const startDisplay = document.getElementById('dp-start-date');
        const endDisplay = document.getElementById('dp-end-date');
        
        if (startDisplay) {
            startDisplay.textContent = selectedStartDate ? formatDisplayDate(selectedStartDate) : '';
        }
        if (endDisplay) {
            endDisplay.textContent = selectedEndDate ? formatDisplayDate(selectedEndDate) : '';
        }
        
        // Update bid report date displays
        const bidReportStart = document.getElementById('dp-start-date-bid-report');
        const bidReportEnd = document.getElementById('dp-end-date-bid-report');
        const bidReportHeaderStart = document.getElementById('dp-start-date-bid-report-header');
        const bidReportHeaderEnd = document.getElementById('dp-end-date-bid-report-header');
        
        if (bidReportStart && selectedStartDate) {
            bidReportStart.textContent = formatDisplayDate(selectedStartDate);
        }
        if (bidReportEnd && selectedEndDate) {
            bidReportEnd.textContent = formatDisplayDate(selectedEndDate);
        }
        if (bidReportHeaderStart && selectedStartDate) {
            bidReportHeaderStart.textContent = formatDisplayDate(selectedStartDate);
        }
        if (bidReportHeaderEnd && selectedEndDate) {
            bidReportHeaderEnd.textContent = formatDisplayDate(selectedEndDate);
        }
        
        // Update date range display in all date range elements
        document.querySelectorAll('.ga-date-range span:first-child').forEach(dateRangeDisplay => {
            if (selectedStartDate && selectedEndDate) {
                const displayText = `${monthNamesShort[selectedStartDate.getMonth()]} ${selectedStartDate.getDate()} - ${selectedEndDate.getDate()}, ${selectedEndDate.getFullYear()}`;
                dateRangeDisplay.textContent = displayText;
            }
        });
    }

    function renderCalendars() {
        // Render main calendars
        renderCalendar('cal-grid-1', currentMonth1.getMonth(), currentMonth1.getFullYear());
        renderCalendar('cal-grid-2', currentMonth2.getMonth(), currentMonth2.getFullYear());
        
        // Render bid report calendars if they exist
        renderCalendar('cal-grid-1-bid-report', currentMonth1.getMonth(), currentMonth1.getFullYear());
        renderCalendar('cal-grid-2-bid-report', currentMonth2.getMonth(), currentMonth2.getFullYear());
        renderCalendar('cal-grid-1-bid-report-header', currentMonth1.getMonth(), currentMonth1.getFullYear());
        renderCalendar('cal-grid-2-bid-report-header', currentMonth2.getMonth(), currentMonth2.getFullYear());
    }

    function setQuickRange(range) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let start, end;
        
        switch(range) {
            case 'today':
                start = new Date(today);
                end = new Date(today);
                break;
            case 'yesterday':
                start = new Date(today);
                start.setDate(start.getDate() - 1);
                end = new Date(start);
                break;
            case 'this-week':
                const dayOfWeek = today.getDay();
                start = new Date(today);
                start.setDate(today.getDate() - dayOfWeek);
                end = new Date(today);
                break;
            case 'last-7':
                start = new Date(today);
                start.setDate(start.getDate() - 6);
                end = new Date(today);
                break;
            case 'last-week':
                const lastWeekEnd = new Date(today);
                lastWeekEnd.setDate(today.getDate() - today.getDay() - 1);
                start = new Date(lastWeekEnd);
                start.setDate(start.getDate() - 6);
                end = new Date(lastWeekEnd);
                break;
            case 'last-14':
                start = new Date(today);
                start.setDate(start.getDate() - 13);
                end = new Date(today);
                break;
            case 'this-month':
                start = new Date(today.getFullYear(), today.getMonth(), 1);
                end = new Date(today);
                break;
            case 'last-30':
                start = new Date(today);
                start.setDate(start.getDate() - 29);
                end = new Date(today);
                break;
            case 'last-month':
                start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                end = new Date(today.getFullYear(), today.getMonth(), 0);
                break;
            case 'all-time':
                start = new Date(2020, 0, 1);
                end = new Date(today);
                break;
            default:
                return;
        }
        
        selectedStartDate = start;
        selectedEndDate = end;
        updateDateDisplay();
        renderCalendars();
        
        // Update active sidebar item
        document.querySelectorAll('.ga-dp-item').forEach(item => {
            item.classList.remove('active');
            if (item.dataset.range === range) {
                item.classList.add('active');
            }
        });
    }

    // Initialize date picker
    function initDatePicker() {
        // Set default dates (Dec 12-13, 2025)
        selectedStartDate = new Date(2025, 11, 12);
        selectedEndDate = new Date(2025, 11, 13);
        currentMonth1 = new Date(2025, 10, 1);
        currentMonth2 = new Date(2025, 11, 1);
        
        renderCalendars();
        updateDateDisplay();
        
        // Month navigation - handle all calendar instances
        document.querySelectorAll('.ga-cal-prev').forEach(btn => {
            if (!btn.hasAttribute('data-cal-initialized')) {
                btn.setAttribute('data-cal-initialized', 'true');
                btn.addEventListener('click', function() {
                    currentMonth1.setMonth(currentMonth1.getMonth() - 1);
                    currentMonth2.setMonth(currentMonth2.getMonth() - 1);
                    renderCalendars();
                });
            }
        });
        
        document.querySelectorAll('.ga-cal-next').forEach(btn => {
            if (!btn.hasAttribute('data-cal-initialized')) {
                btn.setAttribute('data-cal-initialized', 'true');
                btn.addEventListener('click', function() {
                    currentMonth1.setMonth(currentMonth1.getMonth() + 1);
                    currentMonth2.setMonth(currentMonth2.getMonth() + 1);
                    renderCalendars();
                });
            }
        });
        
        // Quick range selection
        document.querySelectorAll('.ga-dp-item').forEach(item => {
            item.addEventListener('click', function() {
                const range = this.dataset.range;
                if (range) {
                    setQuickRange(range);
                }
            });
        });
        
        // Apply button - handle all datepicker instances
        document.querySelectorAll('.ga-dp-apply').forEach(applyBtn => {
            applyBtn.addEventListener('click', function() {
                if (selectedStartDate && selectedEndDate) {
                    updateDateDisplay();
                    // Close all datepicker dropdowns
                    document.querySelectorAll('.ga-date-picker-menu').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                }
            });
        });
        
        // Cancel button - handle all datepicker instances
        document.querySelectorAll('.ga-dp-cancel').forEach(cancelBtn => {
            cancelBtn.addEventListener('click', function() {
                // Close all datepicker dropdowns
                document.querySelectorAll('.ga-date-picker-menu').forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            });
        });
    }

    // ========== BID STRATEGY REPORT PAGE VIEW ==========
    function openBidStrategyReport(campaignName, bidStrategyType) {
        // Hide all other views
        const campaignsView = document.getElementById('view-campaigns');
        const draftsView = document.getElementById('view-drafts');
        const settingsView = document.getElementById('view-settings');
        const assetGroupsView = document.getElementById('view-asset-groups');
        
        if (campaignsView) campaignsView.style.display = 'none';
        if (draftsView) draftsView.style.display = 'none';
        if (settingsView) settingsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        
        // Show bid strategy report view
        const reportView = document.getElementById('view-bid-strategy-report');
        if (reportView) {
            reportView.style.display = 'block';
            reportView.classList.add('show');
            
            // Populate with data
            populateBidStrategyReport(reportView, campaignName, bidStrategyType);
            initBidReportFilters();
        }
    }


    function populateBidStrategyReport(view, campaignName, bidStrategyType) {
        const typeNameEl = view.querySelector('#bid-strategy-report-title');
        if (typeNameEl && bidStrategyType) {
            typeNameEl.textContent = bidStrategyType;
        }
        
        const campaignSelect = view.querySelector('#bid-report-campaign-select');
        if (campaignSelect && campaignName) {
            campaignSelect.value = campaignName;
        }
        
        // Initialize filters and update data
        setTimeout(() => {
            initBidReportFilters();
            applyBidReportFilters();
            updateBidReportData();
        }, 100);
    }

    function closeBidStrategyReport() {
        const reportView = document.getElementById('view-bid-strategy-report');
        if (reportView) {
            reportView.style.display = 'none';
            reportView.classList.remove('show');
        }
        
        // Show settings view again (since we came from settings table)
        const settingsView = document.getElementById('view-settings');
        if (settingsView) {
            settingsView.style.display = 'block';
            settingsView.classList.add('show');
        }
    }
    
    // ========== BID STRATEGY REPORT FILTERS ==========
    let bidReportFilters = [
        { type: 'Campaign status', operator: 'is', values: ['Enabled', 'Paused'] },
        { type: 'Ad group status', operator: 'is', values: ['Enabled', 'Paused'] }
    ];
    
    function removeBidReportFilter(closeBtn) {
        const pill = closeBtn.closest('.ga-filter-pill');
        if (pill) {
            const filterType = pill.getAttribute('data-filter-type');
            bidReportFilters = bidReportFilters.filter(f => f.type !== filterType);
            pill.remove();
            applyBidReportFilters();
        }
    }
    
    function showBidReportFilterModal() {
        // Use the existing filter modal system
        if (typeof showFilterModal === 'function') {
            const event = new Event('click');
            showFilterModal('modal-bid-strategy-type', event);
        } else if (typeof $ !== 'undefined' && $('#addFilterModal').length) {
            // Use jQuery filter modal if available
            $('#addFilterModal').addClass('active');
            $('body').css('overflow', 'hidden');
        }
    }
    
    function applyBidReportFilters() {
        // Filter campaigns based on selected filters
        const campaignList = document.getElementById('bid-report-campaign-list');
        if (!campaignList) return;
        
        const checkboxes = campaignList.querySelectorAll('input[type="checkbox"]');
        const mockCampaignData = {
            'Video views - 2025-10-11': { status: 'Paused', adGroupStatus: 'Paused' },
            'Search-2': { status: 'Enabled', adGroupStatus: 'Enabled' },
            'Search campign - Tbs Studio': { status: 'Enabled', adGroupStatus: 'Enabled' },
            'Performance Max-2': { status: 'Enabled', adGroupStatus: 'Paused' },
            'Campaign #1': { status: 'Enabled', adGroupStatus: 'Enabled' }
        };
        
        checkboxes.forEach(checkbox => {
            const label = checkbox.closest('label');
            if (!label) return;
            
            const campaignName = label.querySelector('span')?.textContent.trim();
            if (!campaignName || campaignName === 'Campaign') return;
            
            const campaignData = mockCampaignData[campaignName];
            if (!campaignData) return;
            
            let shouldShow = true;
            
            bidReportFilters.forEach(filter => {
                if (filter.type === 'Campaign status') {
                    if (!filter.values.includes(campaignData.status)) {
                        shouldShow = false;
                    }
                } else if (filter.type === 'Ad group status') {
                    if (!filter.values.includes(campaignData.adGroupStatus)) {
                        shouldShow = false;
                    }
                }
            });
            
            label.style.display = shouldShow ? 'flex' : 'none';
        });
    }
    
    function initBidReportFilters() {
        // Initialize search functionality
        const searchInput = document.getElementById('bid-report-search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const campaignList = document.getElementById('bid-report-campaign-list');
                if (!campaignList) return;
                
                const labels = campaignList.querySelectorAll('label');
                labels.forEach(label => {
                    const text = label.textContent.toLowerCase();
                    if (!searchTerm || text.includes(searchTerm)) {
                        label.style.display = 'flex';
                    } else {
                        label.style.display = 'none';
                    }
                });
            });
        }
        
        // Initialize checkbox functionality
        const campaignList = document.getElementById('bid-report-campaign-list');
        if (campaignList) {
            campaignList.addEventListener('change', function(e) {
                if (e.target.type === 'checkbox') {
                    // Update report based on selected campaigns
                    updateBidReportData();
                }
            });
        }
    }
    
    function updateBidReportData() {
        // Update report metrics based on selected campaigns
        const selectedCampaigns = [];
        const checkboxes = document.querySelectorAll('#bid-report-campaign-list input[type="checkbox"]:checked');
        checkboxes.forEach(cb => {
            const label = cb.closest('label');
            if (label) {
                const name = label.querySelector('span')?.textContent.trim();
                if (name && name !== 'Campaign') {
                    selectedCampaigns.push(name);
                }
            }
        });
        
        // Mock data update based on selected campaigns
        const mockMetrics = {
            'Video views - 2025-10-11': { cost: '₹500.00', clicks: 25, cpc: '₹20.00', ctr: '2.5%' },
            'Search-2': { cost: '₹1,200.00', clicks: 80, cpc: '₹15.00', ctr: '3.2%' },
            'Search campign - Tbs Studio': { cost: '₹800.00', clicks: 50, cpc: '₹16.00', ctr: '2.8%' },
            'Performance Max-2': { cost: '₹2,000.00', clicks: 120, cpc: '₹16.67', ctr: '4.1%' },
            'Campaign #1': { cost: '₹1,500.00', clicks: 90, cpc: '₹16.67', ctr: '3.5%' }
        };
        
        let totalCost = 0;
        let totalClicks = 0;
        let totalCpc = 0;
        let totalCtr = 0;
        
        selectedCampaigns.forEach(name => {
            const metrics = mockMetrics[name];
            if (metrics) {
                totalCost += parseFloat(metrics.cost.replace('₹', '').replace(',', ''));
                totalClicks += metrics.clicks;
                totalCpc += parseFloat(metrics.cpc.replace('₹', '').replace(',', ''));
                totalCtr += parseFloat(metrics.ctr.replace('%', ''));
            }
        });
        
        const avgCpc = selectedCampaigns.length > 0 ? (totalCpc / selectedCampaigns.length).toFixed(2) : 0;
        const avgCtr = selectedCampaigns.length > 0 ? (totalCtr / selectedCampaigns.length).toFixed(1) : 0;
        
        // Update performance history section
        const costEl = document.querySelector('#view-bid-strategy-report [style*="Cost"]');
        const clicksEl = document.querySelector('#view-bid-strategy-report [style*="Clicks"]');
        const cpcEl = document.querySelector('#view-bid-strategy-report [style*="Avg. CPC"]');
        const ctrEl = document.querySelector('#view-bid-strategy-report [style*="CTR"]');
        
        // Find the actual metric divs
        const performanceSection = document.querySelector('#view-bid-strategy-report [style*="Performance history"]')?.parentElement;
        if (performanceSection) {
            const metrics = performanceSection.querySelectorAll('div[style*="font-size: 18px"]');
            if (metrics.length >= 4) {
                metrics[0].textContent = `₹${totalCost.toFixed(2)}`;
                metrics[1].textContent = totalClicks.toString();
                metrics[2].textContent = avgCpc > 0 ? `₹${avgCpc}` : '--';
                metrics[3].textContent = avgCtr > 0 ? `${avgCtr}%` : '--';
            }
        }
    }
    
    // Make functions globally available
    window.removeBidReportFilter = removeBidReportFilter;
    window.showBidReportFilterModal = showBidReportFilterModal;

    // Make function globally available
    window.openBidStrategyReport = openBidStrategyReport;
    window.closeBidStrategyReport = closeBidStrategyReport;

    // ========== TABLE ACCORDION FUNCTIONALITY ==========
    function initTableAccordion() {
        // Handle bid strategy clicks using event delegation
        document.addEventListener('click', function(e) {
            const bidStrategyCell = e.target.closest('.bid-strategy-clickable');
            if (bidStrategyCell) {
                e.stopPropagation();
                e.preventDefault();
                const bidStrategyType = bidStrategyCell.getAttribute('data-bid-strategy') || bidStrategyCell.textContent.trim();
                const campaignName = bidStrategyCell.getAttribute('data-campaign') || '';
                openBidStrategyReport(campaignName, bidStrategyType);
            }
        });
        
        // Handle accordion columns in settings table (for cells without the class)
        const settingsTable = document.getElementById('settings-table');
        if (settingsTable) {
            // Use event delegation for all bid strategy cells
            settingsTable.addEventListener('click', function(e) {
                const cell = e.target.closest('td');
                if (cell && cell.cellIndex === 6) { // 7th column (0-indexed = 6)
                    const header = settingsTable.querySelector('thead th:nth-child(7)');
                    if (header && header.textContent.trim().includes('Bid strategy type')) {
                        e.stopPropagation();
                        const bidStrategyType = cell.textContent.trim();
                        const row = cell.closest('tr');
                        const campaignName = row.querySelector('td:nth-child(2) a')?.textContent.trim() || '';
                        if (bidStrategyType && bidStrategyType !== '--') {
                            openBidStrategyReport(campaignName, bidStrategyType);
                        }
                    }
                }
            });
        }
    }

    // ========== CHECKBOX FUNCTIONALITY ==========
    function initCheckboxes() {
        // Select all checkbox
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row) .row-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                    const row = cb.closest('tr');
                    if (this.checked) {
                        row.classList.add('row-selected');
                    } else {
                        row.classList.remove('row-selected');
                    }
                });
                updateSelectAllState();
            });
        }

        // Individual row checkboxes - use event delegation for dynamically added rows
        const table = document.getElementById('campaigns-table');
        if (table) {
            table.addEventListener('change', function(e) {
                if (e.target.classList.contains('row-checkbox')) {
                    const row = e.target.closest('tr');
                    if (e.target.checked) {
                        row.classList.add('row-selected');
                    } else {
                        row.classList.remove('row-selected');
                    }
                    updateSelectAllState();
                }
            });
        }
    }

    function updateSelectAllState() {
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        if (!selectAllCheckbox) return;
        
        const checkboxes = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row) .row-checkbox');
        const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
        
        if (checkedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedCount === checkboxes.length) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
        
        // Update selection toolbar
        updateSelectionToolbar();
    }
    
    // ========== SELECTION TOOLBAR ==========
    function updateSelectionToolbar() {
        const checkboxes = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row) .row-checkbox:checked');
        const checkedCount = checkboxes.length;
        const toolbar = document.getElementById('selection-toolbar');
        const countEl = document.getElementById('selection-count');
        
        if (toolbar && countEl) {
            if (checkedCount > 0) {
                toolbar.classList.add('show');
                countEl.textContent = checkedCount === 1 ? '1 selected' : `All ${checkedCount} selected`;
            } else {
                toolbar.classList.remove('show');
            }
        }
    }
    
    function closeSelectionToolbar(event) {
        if (event) {
            event.stopPropagation();
        }
        
        // Uncheck all checkboxes
        const checkboxes = document.querySelectorAll('#campaigns-table tbody tr .row-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = false;
            const row = cb.closest('tr');
            if (row) {
                row.classList.remove('row-selected');
            }
        });
        
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        }
        
        updateSelectAllState();
    }
    
    // ========== EDIT DROPDOWN ==========
    function toggleEditDropdown(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
            event.stopImmediatePropagation();
        }
        const dropdown = document.getElementById('edit-dropdown-menu');
        const labelDropdown = document.getElementById('label-dropdown-menu');
        
        // Close label dropdown if open
        if (labelDropdown && (labelDropdown.style.display === 'block' || labelDropdown.classList.contains('show'))) {
            labelDropdown.style.display = 'none';
            labelDropdown.classList.remove('show');
        }
        
        if (dropdown) {
            const isVisible = dropdown.style.display === 'block' || dropdown.classList.contains('show');
            if (!isVisible) {
                dropdown.style.display = 'block';
                dropdown.classList.add('show');
                // Position dropdown correctly
                const button = event ? event.target.closest('button') : document.querySelector('.ga-selection-action-dropdown button');
                if (button) {
                    const rect = button.getBoundingClientRect();
                    dropdown.style.top = (rect.bottom + 4) + 'px';
                    dropdown.style.left = rect.left + 'px';
                }
            } else {
                dropdown.style.display = 'none';
                dropdown.classList.remove('show');
            }
        }
    }
    
    function toggleEditTargetingDropdown(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
            event.stopImmediatePropagation();
        }
        const submenu = document.getElementById('edit-targeting-submenu');
        if (submenu) {
            const isVisible = submenu.style.display === 'block' || submenu.classList.contains('show');
            if (!isVisible) {
                submenu.style.display = 'block';
                submenu.classList.add('show');
            } else {
                submenu.style.display = 'none';
                submenu.classList.remove('show');
            }
        }
    }
    
    function copySelectedCampaigns(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Copy campaigns:', selected);
        closeEditDropdown();
    }
    
    function cutSelectedCampaigns(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Cut campaigns:', selected);
        closeEditDropdown();
    }
    
    function pasteSelectedCampaigns(event) {
        if (event) event.stopPropagation();
        console.log('Paste campaigns');
        closeEditDropdown();
    }
    
    function enableSelectedCampaigns(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Enable campaigns:', selected);
        
        // Update table rows with mock data
        selected.forEach(campaignName => {
            const row = document.querySelector(`#campaigns-table tbody tr[data-campaign="${campaignName}"]`);
            if (row) {
                // Update status icon
                const statusIcon = row.querySelector('.status-icon');
                if (statusIcon) {
                    statusIcon.className = 'material-icons status-icon status-enabled';
                    statusIcon.textContent = 'check_circle';
                }
                
                // Update status text
                const statusCell = row.querySelector('td:nth-child(5)');
                if (statusCell) {
                    statusCell.textContent = 'Eligible';
                }
                
                // Update data attribute
                row.setAttribute('data-status', 'Eligible');
            }
        });
        
        closeEditDropdown();
    }
    
    function pauseSelectedCampaigns(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Pause campaigns:', selected);
        
        // Update table rows with mock data
        selected.forEach(campaignName => {
            const row = document.querySelector(`#campaigns-table tbody tr[data-campaign="${campaignName}"]`);
            if (row) {
                // Update status icon
                const statusIcon = row.querySelector('.status-icon');
                if (statusIcon) {
                    statusIcon.className = 'material-icons status-icon status-paused';
                    statusIcon.textContent = 'pause_circle';
                }
                
                // Update status text
                const statusCell = row.querySelector('td:nth-child(5)');
                if (statusCell) {
                    statusCell.textContent = 'Paused';
                }
                
                // Update data attribute
                row.setAttribute('data-status', 'Paused');
            }
        });
        
        closeEditDropdown();
    }
    
    function removeSelectedCampaigns(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Remove campaigns:', selected);
        
        // Remove rows from table
        selected.forEach(campaignName => {
            const row = document.querySelector(`#campaigns-table tbody tr[data-campaign="${campaignName}"]`);
            if (row) {
                row.remove();
            }
        });
        
        // Update selection state
        if (typeof window.updateSelectAllState === 'function') {
            window.updateSelectAllState();
        }
        
        closeEditDropdown();
    }
    
    function changeBudgets(event) {
        if (event) event.stopPropagation();
        console.log('Change budgets');
        
        // Mock budget data
        const mockBudgets = {
            'Search campaign - Tbs Studio@3 oct': '₹150.00/day',
            'Search-2': '₹1,000.00/day',
            'Video views - 2025-10-11': '₹1,200.00/day',
            'Performance Max-2': '₹200.00/day',
            'Campaign #1': '₹1,500.00/day'
        };
        
        const selected = getSelectedCampaigns();
        selected.forEach(campaignName => {
            const row = document.querySelector(`#campaigns-table tbody tr[data-campaign="${campaignName}"]`);
            if (row) {
                const budgetCell = row.querySelector('td.col-budget');
                if (budgetCell) {
                    const budgetSpan = budgetCell.querySelector('span:not(.ga-budget-hover-icon span)');
                    if (budgetSpan) {
                        budgetSpan.textContent = mockBudgets[campaignName] || '₹500.00/day';
                    }
                }
            }
        });
        
        closeEditDropdown();
    }
    
    function changeBidStrategy(event) {
        if (event) event.stopPropagation();
        console.log('Change bid strategy');
        closeEditDropdown();
    }
    
    function updateConversionGoals(event) {
        if (event) event.stopPropagation();
        console.log('Update conversion goals');
        closeEditDropdown();
    }
    
    function updateCustomerAcquisition(event) {
        if (event) event.stopPropagation();
        console.log('Update customer acquisition');
        closeEditDropdown();
    }
    
    function addToCampaignGroup(event) {
        if (event) event.stopPropagation();
        console.log('Add to campaign group');
        closeEditDropdown();
    }
    
    function confirmEUSettings(event) {
        if (event) event.stopPropagation();
        console.log('Confirm EU settings');
        closeEditDropdown();
    }
    
    function createAutomatedRule(event) {
        if (event) event.stopPropagation();
        console.log('Create automated rule');
        closeEditDropdown();
    }
    
    function removeCountryOfSale(event) {
        if (event) event.stopPropagation();
        console.log('Remove country of sale');
        closeEditDropdown();
    }
    
    function editNegativeKeywordLists(event) {
        if (event) event.stopPropagation();
        console.log('Edit negative keyword lists');
        closeEditDropdown();
    }
    
    function editPlacementExclusionLists(event) {
        if (event) event.stopPropagation();
        console.log('Edit placement exclusion lists');
        closeEditDropdown();
    }
    
    function closeEditDropdown() {
        const dropdown = document.getElementById('edit-dropdown-menu');
        const submenu = document.getElementById('edit-targeting-submenu');
        if (dropdown) {
            dropdown.style.display = 'none';
            dropdown.classList.remove('show');
        }
        if (submenu) {
            submenu.style.display = 'none';
        }
    }
    
    // ========== LABEL DROPDOWN ==========
    function toggleLabelDropdown(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
            event.stopImmediatePropagation();
        }
        const dropdown = document.getElementById('label-dropdown-menu');
        const editDropdown = document.getElementById('edit-dropdown-menu');
        
        // Close edit dropdown if open
        if (editDropdown && (editDropdown.style.display === 'block' || editDropdown.classList.contains('show'))) {
            editDropdown.style.display = 'none';
            editDropdown.classList.remove('show');
        }
        
        if (dropdown) {
            const isVisible = dropdown.style.display === 'block' || dropdown.classList.contains('show');
            if (!isVisible) {
                dropdown.style.display = 'block';
                dropdown.classList.add('show');
                
                // Position dropdown correctly
                const button = event ? event.target.closest('button') : document.querySelectorAll('.ga-selection-action-dropdown button')[1];
                if (button) {
                    const rect = button.getBoundingClientRect();
                    dropdown.style.top = (rect.bottom + 4) + 'px';
                    dropdown.style.left = rect.left + 'px';
                }
                
                // Initialize label list if empty
                const labelList = document.getElementById('label-list');
                if (labelList && labelList.innerHTML.trim() === '<div style="padding: 16px; text-align: center; color: var(--ga-text-muted); font-size: 13px;">No results</div>') {
                    searchLabels({ target: { value: '' } });
                }
            } else {
                dropdown.style.display = 'none';
                dropdown.classList.remove('show');
            }
        }
    }
    
    function searchLabels(event) {
        const searchTerm = event.target ? event.target.value.toLowerCase() : '';
        const labelList = document.getElementById('label-list');
        // Mock label data
        const labels = [
            { name: 'High Priority', color: '#ff5252' },
            { name: 'Low Budget', color: '#ff9800' },
            { name: 'Test Campaign', color: '#2196f3' },
            { name: 'Active Campaigns', color: '#4caf50' },
            { name: 'Paused Campaigns', color: '#9e9e9e' },
            { name: 'Performance Max', color: '#9c27b0' },
            { name: 'Search Campaigns', color: '#00bcd4' },
            { name: 'Video Campaigns', color: '#f44336' },
            { name: 'Display Campaigns', color: '#ff9800' },
            { name: 'Shopping Campaigns', color: '#795548' }
        ];
        
        if (labelList) {
            labelList.innerHTML = '';
            const filtered = labels.filter(label => label.name.toLowerCase().includes(searchTerm));
            
            if (filtered.length === 0) {
                labelList.innerHTML = '<div style="padding: 16px; text-align: center; color: var(--ga-text-muted); font-size: 13px;">No results</div>';
            } else {
                filtered.forEach(label => {
                    const item = document.createElement('div');
                    item.className = 'ga-dd-item';
                    item.style.display = 'flex';
                    item.style.alignItems = 'center';
                    item.style.gap = '12px';
                    item.innerHTML = `
                        <span style="width: 16px; height: 16px; border-radius: 50%; background: ${label.color};"></span>
                        <span>${label.name}</span>
                    `;
                    item.onclick = (e) => {
                        e.stopPropagation();
                        toggleLabelSelection(item);
                    };
                    labelList.appendChild(item);
                });
            }
        }
    }
    
    function toggleLabelSelection(item) {
        item.classList.toggle('selected');
    }
    
    function createNewLabel(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        // Close label dropdown
        closeLabelDropdown();
        
        // Open create label modal
        const modal = document.getElementById('modal-new-label');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.add('show');
            
            // Reset form
            document.getElementById('new-label-name-input').value = '';
            document.getElementById('new-label-description-input').value = '';
            document.getElementById('new-label-owner-select').value = 'colladome';
            document.getElementById('label-name-char-count').textContent = '0';
            document.getElementById('label-description-char-count').textContent = '0';
            document.getElementById('create-label-btn').disabled = true;
            
            // Select default color (light blue/teal)
            const defaultColor = document.querySelector('.label-color-option[data-color="#00bcd4"]');
            if (defaultColor) {
                selectLabelColor(defaultColor, '#00bcd4');
            }
            
            // Update owner info
            updateLabelOwnerInfo();
        }
        
        if (backdrop) {
            backdrop.style.display = 'block';
        }
    }
    
    function closeNewLabelModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        const modal = document.getElementById('modal-new-label');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        
        // Only hide backdrop if no other modals are open
        const editNameModal = document.getElementById('modal-edit-campaign-name');
        const editBudgetModal = document.getElementById('modal-edit-campaign-budget');
        const addNoteModal = document.getElementById('modal-add-note');
        const settingsModal = document.getElementById('campaign-settings-modal');
        
        const isEditNameOpen = editNameModal && editNameModal.classList.contains('show');
        const isEditBudgetOpen = editBudgetModal && editBudgetModal.classList.contains('show');
        const isAddNoteOpen = addNoteModal && addNoteModal.classList.contains('show');
        const isSettingsOpen = settingsModal && settingsModal.classList.contains('show');
        
        if (backdrop && !isEditNameOpen && !isEditBudgetOpen && !isAddNoteOpen && !isSettingsOpen) {
            backdrop.style.display = 'none';
        }
    }
    
    function selectLabelColor(element, color) {
        // Remove selected state from all color options
        document.querySelectorAll('.label-color-option').forEach(opt => {
            opt.style.borderColor = 'var(--ga-border)';
            const checkIcon = opt.querySelector('.material-icons');
            if (checkIcon) {
                checkIcon.style.display = 'none';
            }
        });
        
        // Add selected state to clicked option
        element.style.borderColor = color;
        element.style.borderWidth = '3px';
        let checkIcon = element.querySelector('.material-icons');
        if (!checkIcon) {
            checkIcon = document.createElement('span');
            checkIcon.className = 'material-icons';
            checkIcon.style.cssText = 'position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 18px; color: #fff;';
            checkIcon.textContent = 'check';
            element.appendChild(checkIcon);
        }
        checkIcon.style.display = 'block';
        
        // Store selected color
        element.setAttribute('data-selected', 'true');
    }
    
    function updateLabelNameCounter() {
        const input = document.getElementById('new-label-name-input');
        const counter = document.getElementById('label-name-char-count');
        const createBtn = document.getElementById('create-label-btn');
        
        if (input && counter) {
            const length = input.value.length;
            counter.textContent = length;
            
            // Enable/disable create button based on name length
            if (createBtn) {
                createBtn.disabled = length === 0;
            }
        }
    }
    
    function updateLabelDescriptionCounter() {
        const input = document.getElementById('new-label-description-input');
        const counter = document.getElementById('label-description-char-count');
        
        if (input && counter) {
            counter.textContent = input.value.length;
        }
    }
    
    function updateLabelOwnerInfo() {
        const ownerSelect = document.getElementById('new-label-owner-select');
        const ownerName1 = document.getElementById('label-owner-name');
        const ownerName2 = document.getElementById('label-owner-name-2');
        
        if (ownerSelect && ownerName1 && ownerName2) {
            const selectedText = ownerSelect.options[ownerSelect.selectedIndex].text;
            ownerName1.textContent = selectedText;
            ownerName2.textContent = selectedText;
        }
    }
    
    function createLabel() {
        const nameInput = document.getElementById('new-label-name-input');
        const descriptionInput = document.getElementById('new-label-description-input');
        const ownerSelect = document.getElementById('new-label-owner-select');
        const selectedColorOption = document.querySelector('.label-color-option[data-selected="true"]');
        
        if (!nameInput || !nameInput.value.trim()) {
            alert('Please enter a label name');
            return;
        }
        
        const name = nameInput.value.trim();
        const description = descriptionInput ? descriptionInput.value.trim() : '';
        const owner = ownerSelect ? ownerSelect.value : 'colladome';
        const ownerText = ownerSelect ? ownerSelect.options[ownerSelect.selectedIndex].text : 'colladome it network solutions pvt ltd';
        const color = selectedColorOption ? selectedColorOption.getAttribute('data-color') : '#00bcd4';
        
        // Create the label object
        const newLabel = {
            name: name,
            description: description,
            owner: owner,
            ownerText: ownerText,
            color: color
        };
        
        console.log('Created label:', newLabel);
        
        // Add to labels list (you can extend this to actually save the label)
        // For now, just close the modal
        closeNewLabelModal();
        
        // Show success message or update UI
        alert('Label "' + name + '" created successfully!');
    }
    
    window.updateLabelOwnerInfo = updateLabelOwnerInfo;
    
    function applyLabels(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        
        if (selected.length === 0) {
            alert('Please select at least one campaign');
            return;
        }
        
        // Get selected labels from dropdown
        const labelList = document.getElementById('label-list');
        const selectedLabels = [];
        if (labelList) {
            const selectedItems = labelList.querySelectorAll('.ga-dd-item.selected');
            selectedItems.forEach(item => {
                const labelName = item.querySelector('span:last-child')?.textContent.trim();
                if (labelName) {
                    selectedLabels.push(labelName);
                }
            });
        }
        
        if (selectedLabels.length === 0) {
            alert('Please select at least one label');
            return;
        }
        
        console.log('Apply labels to:', selected, 'Labels:', selectedLabels);
        
        // Apply labels to selected campaigns in table
        selected.forEach(campaignName => {
            const row = document.querySelector(`#campaigns-table tbody tr[data-campaign="${campaignName}"]`);
            if (row) {
                // Update data-label attribute
                const currentLabels = row.getAttribute('data-label') || '';
                const labelsArray = currentLabels ? currentLabels.split(',').map(l => l.trim()) : [];
                
                // Add new labels (avoid duplicates)
                selectedLabels.forEach(label => {
                    if (!labelsArray.includes(label)) {
                        labelsArray.push(label);
                    }
                });
                
                row.setAttribute('data-label', labelsArray.join(','));
                
                // Add visual label indicators to campaign cell (optional)
                const campaignCell = row.querySelector('td.col-campaign');
                if (campaignCell) {
                    // Remove existing label indicators
                    const existingLabels = campaignCell.querySelectorAll('.campaign-label-badge');
                    existingLabels.forEach(badge => badge.remove());
                    
                    // Add new label indicators
                    labelsArray.forEach(label => {
                        const badge = document.createElement('span');
                        badge.className = 'campaign-label-badge';
                        badge.style.cssText = 'display: inline-flex; align-items: center; padding: 2px 6px; background: var(--ga-hover); border-radius: 12px; font-size: 11px; color: var(--ga-text); margin-left: 6px;';
                        badge.textContent = label;
                        const link = campaignCell.querySelector('.campaign-link');
                        if (link && link.parentNode) {
                            link.parentNode.insertBefore(badge, link.nextSibling);
                        }
                    });
                }
            }
        });
        
        // Clear label selections
        if (labelList) {
            labelList.querySelectorAll('.ga-dd-item.selected').forEach(item => {
                item.classList.remove('selected');
            });
        }
        
        closeLabelDropdown();
    }
    
    function closeLabelDropdown() {
        const dropdown = document.getElementById('label-dropdown-menu');
        if (dropdown) {
            dropdown.style.display = 'none';
            dropdown.classList.remove('show');
        }
    }
    
    function filterViewToSelected(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        console.log('Filter view to selected:', selected);
        // Implement filter view functionality
    }
    
    function addNoteToSelected(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        const selected = getSelectedCampaigns();
        
        if (selected.length === 0) {
            alert('Please select at least one campaign');
            return;
        }
        
        // Close any open dropdowns
        const editDropdown = document.getElementById('edit-dropdown-menu');
        const labelDropdown = document.getElementById('label-dropdown-menu');
        if (editDropdown && (editDropdown.style.display === 'block' || editDropdown.classList.contains('show'))) {
            editDropdown.style.display = 'none';
            editDropdown.classList.remove('show');
        }
        if (labelDropdown && (labelDropdown.style.display === 'block' || labelDropdown.classList.contains('show'))) {
            labelDropdown.style.display = 'none';
            labelDropdown.classList.remove('show');
        }
        
        const modal = document.getElementById('modal-add-note');
        const countEl = document.getElementById('add-note-campaign-count');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            if (countEl) {
                countEl.textContent = selected.length;
            }
            
            modal.style.display = 'flex';
            modal.classList.add('show');
            
            if (backdrop) {
                backdrop.style.display = 'block';
                backdrop.style.zIndex = '10048';
            }
            
            // Focus textarea after modal opens
            const textarea = document.getElementById('add-note-textarea');
            if (textarea) {
                setTimeout(() => {
                    textarea.focus();
                }, 100);
            }
        }
        
        console.log('Add note to:', selected);
    }
    
    // ========== AUCTION INSIGHTS ==========
    function showAuctionInsights(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        
        // Keep campaigns view visible, but hide the table wrapper
        const campaignsView = document.getElementById('view-campaigns');
        const tableWrapper = campaignsView ? campaignsView.querySelector('.ga-table-wrapper') : null;
        
        // Hide other views
        const draftsView = document.getElementById('view-drafts');
        const settingsView = document.getElementById('view-settings');
        const assetGroupsView = document.getElementById('view-asset-groups');
        const bidReportView = document.getElementById('view-bid-strategy-report');
        const changeHistoryView = document.getElementById('view-change-history');
        const columnsModal = document.getElementById('modal-modify-columns');
        const customColumnModal = document.getElementById('modal-custom-column');
        
        if (draftsView) draftsView.style.display = 'none';
        if (settingsView) settingsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        if (bidReportView) bidReportView.style.display = 'none';
        if (changeHistoryView) {
            changeHistoryView.style.display = 'none';
            changeHistoryView.classList.remove('show');
        }
        if (columnsModal) {
            columnsModal.style.display = 'none';
            columnsModal.classList.remove('show');
        }
        if (customColumnModal) {
            customColumnModal.style.display = 'none';
            customColumnModal.classList.remove('show');
        }
        
        // Hide table wrapper in campaigns view
        if (tableWrapper) {
            tableWrapper.style.display = 'none';
        }
        
        // Show campaigns view if hidden
        if (campaignsView) {
            campaignsView.style.display = 'block';
        }
        
        // Show auction insights view inside campaigns view
        const insightsView = document.getElementById('view-auction-insights');
        if (insightsView && campaignsView) {
            // Move insights view into campaigns view if not already there
            if (insightsView.parentElement !== campaignsView) {
                campaignsView.appendChild(insightsView);
            }
            insightsView.style.display = 'block';
            insightsView.style.width = '100%';
            insightsView.classList.add('show');
        }
        
        console.log('Auction insights for:', selected);
    }
    
    function closeAuctionInsights() {
        const insightsView = document.getElementById('view-auction-insights');
        if (insightsView) {
            insightsView.style.display = 'none';
            insightsView.classList.remove('show');
        }
        
        // Show table wrapper in campaigns view
        const campaignsView = document.getElementById('view-campaigns');
        if (campaignsView) {
            const tableWrapper = campaignsView.querySelector('.ga-table-wrapper');
            if (tableWrapper) {
                tableWrapper.style.display = 'block';
            }
            campaignsView.style.display = 'block';
        }
    }
    
    // ========== CHANGE HISTORY ==========
    function showChangeHistory(event) {
        if (event) event.stopPropagation();
        const selected = getSelectedCampaigns();
        
        // Keep campaigns view visible, but hide the table wrapper
        const campaignsView = document.getElementById('view-campaigns');
        const tableWrapper = campaignsView ? campaignsView.querySelector('.ga-table-wrapper') : null;
        
        // Hide other views
        const draftsView = document.getElementById('view-drafts');
        const settingsView = document.getElementById('view-settings');
        const assetGroupsView = document.getElementById('view-asset-groups');
        const bidReportView = document.getElementById('view-bid-strategy-report');
        const insightsView = document.getElementById('view-auction-insights');
        const columnsModal = document.getElementById('modal-modify-columns');
        const customColumnModal = document.getElementById('modal-custom-column');
        
        if (draftsView) draftsView.style.display = 'none';
        if (settingsView) settingsView.style.display = 'none';
        if (assetGroupsView) assetGroupsView.style.display = 'none';
        if (bidReportView) bidReportView.style.display = 'none';
        if (insightsView) {
            insightsView.style.display = 'none';
            insightsView.classList.remove('show');
        }
        if (columnsModal) {
            columnsModal.style.display = 'none';
            columnsModal.classList.remove('show');
        }
        if (customColumnModal) {
            customColumnModal.style.display = 'none';
            customColumnModal.classList.remove('show');
        }
        
        // Hide table wrapper in campaigns view
        if (tableWrapper) {
            tableWrapper.style.display = 'none';
        }
        
        // Show campaigns view if hidden
        if (campaignsView) {
            campaignsView.style.display = 'block';
        }
        
        // Show change history view inside campaigns view
        const historyView = document.getElementById('view-change-history');
        if (historyView && campaignsView) {
            // Move history view into campaigns view if not already there
            if (historyView.parentElement !== campaignsView) {
                campaignsView.appendChild(historyView);
            }
            historyView.style.display = 'block';
            historyView.style.width = '100%';
            historyView.classList.add('show');
        }
        
        console.log('Change history for:', selected);
    }
    
    function closeChangeHistory() {
        const historyView = document.getElementById('view-change-history');
        if (historyView) {
            historyView.style.display = 'none';
            historyView.classList.remove('show');
        }
        
        // Show table wrapper in campaigns view
        const campaignsView = document.getElementById('view-campaigns');
        if (campaignsView) {
            const tableWrapper = campaignsView.querySelector('.ga-table-wrapper');
            if (tableWrapper) {
                tableWrapper.style.display = 'block';
            }
            campaignsView.style.display = 'block';
        }
    }
    
    function selectTimePeriod(period, element) {
        console.log('Select time period:', period);
        const dropdown = document.getElementById('dropdown-time-period');
        if (dropdown) {
            dropdown.style.display = 'none';
        }
    }
    
    function removeFilterPill(element) {
        if (element && element.parentElement) {
            element.parentElement.remove();
        }
    }
    
    // Legacy function names for compatibility
    function editSelectedCampaigns(event) {
        toggleEditDropdown(event);
    }
    
    function labelSelectedCampaigns(event) {
        toggleLabelDropdown(event);
    }
    
    function getSelectedCampaigns() {
        const checkboxes = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row) .row-checkbox:checked');
        const campaigns = [];
        checkboxes.forEach(cb => {
            const row = cb.closest('tr');
            if (row) {
                const campaignName = row.getAttribute('data-campaign');
                if (campaignName) {
                    campaigns.push(campaignName);
                }
            }
        });
        return campaigns;
    }
    
    // ========== CAMPAIGN HOVER ICONS ==========
    function initCampaignHoverIcons() {
        // Add hover icons to all campaign rows that don't have them
        const rows = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row)');
        rows.forEach(row => {
            const campaignCell = row.querySelector('td.col-campaign') || row.querySelector('td:nth-child(3)');
            const budgetCell = row.querySelector('td.col-budget') || row.querySelector('td:nth-child(4)');
            const campaignName = row.getAttribute('data-campaign');
            
            if (campaignCell && campaignName && !campaignCell.querySelector('.ga-campaign-hover-icons')) {
                const link = campaignCell.querySelector('.campaign-link');
                if (link) {
                    const hoverIcons = document.createElement('div');
                    hoverIcons.className = 'ga-campaign-hover-icons';
                    
                    const editIcon = document.createElement('span');
                    editIcon.className = 'material-icons';
                    editIcon.setAttribute('title', 'Edit name');
                    editIcon.textContent = 'edit';
                    editIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        if (typeof window.editCampaignName === 'function') {
                            window.editCampaignName(campaignName, e);
                        } else if (typeof editCampaignName === 'function') {
                            editCampaignName(campaignName, e);
                        }
                        return false;
                    }, { capture: false, once: false });
                    
                    const settingsIcon = document.createElement('span');
                    settingsIcon.className = 'material-icons';
                    settingsIcon.setAttribute('title', 'Edit settings');
                    settingsIcon.textContent = 'settings';
                    settingsIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        if (typeof window.showCampaignSettings === 'function') {
                            window.showCampaignSettings(campaignName, e);
                        } else if (typeof showCampaignSettings === 'function') {
                            showCampaignSettings(campaignName, e);
                        }
                        return false;
                    }, { capture: false, once: false });
                    
                    hoverIcons.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                    
                    hoverIcons.appendChild(editIcon);
                    hoverIcons.appendChild(settingsIcon);
                    link.parentElement.appendChild(hoverIcons);
                }
            }
            
            if (budgetCell && campaignName && !budgetCell.querySelector('.ga-budget-hover-icon')) {
                const budgetDiv = budgetCell.querySelector('div');
                if (budgetDiv) {
                    const hoverIcon = document.createElement('span');
                    hoverIcon.className = 'ga-budget-hover-icon';
                    
                    const editIcon = document.createElement('span');
                    editIcon.className = 'material-icons';
                    editIcon.setAttribute('title', 'Edit budget');
                    editIcon.textContent = 'edit';
                    editIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        if (typeof window.editCampaignBudget === 'function') {
                            window.editCampaignBudget(campaignName, e);
                        } else if (typeof editCampaignBudget === 'function') {
                            editCampaignBudget(campaignName, e);
                        }
                        return false;
                    }, { capture: false, once: false });
                    
                    hoverIcon.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                    
                    hoverIcon.appendChild(editIcon);
                    budgetDiv.appendChild(hoverIcon);
                }
            }
        });
    }
    
    // ========== EDIT CAMPAIGN FUNCTIONS ==========
    function editCampaignName(campaignName, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Close settings modal if open
        const settingsModal = document.getElementById('campaign-settings-modal');
        if (settingsModal && (settingsModal.style.display === 'flex' || settingsModal.classList.contains('show'))) {
            if (typeof closeCampaignSettingsModal === 'function') {
                closeCampaignSettingsModal();
            }
        }
        
        // Close edit budget modal if open
        const editBudgetModal = document.getElementById('modal-edit-campaign-budget');
        if (editBudgetModal && (editBudgetModal.style.display === 'flex' || editBudgetModal.classList.contains('show'))) {
            closeEditCampaignBudgetModal();
        }
        
        const modal = document.getElementById('modal-edit-campaign-name');
        const input = document.getElementById('edit-campaign-name-input');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal && input) {
            input.value = campaignName || '';
            modal.style.display = 'flex';
            modal.classList.add('show');
            
            if (backdrop) {
                backdrop.style.display = 'block';
                backdrop.style.zIndex = '10048';
            }
            
            // Focus input after modal opens
            setTimeout(() => {
                input.focus();
                input.select();
            }, 100);
        }
    }
    
    function closeEditCampaignNameModal(event) {
        if (event) event.stopPropagation();
        
        const modal = document.getElementById('modal-edit-campaign-name');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        
        if (backdrop) {
            backdrop.style.display = 'none';
        }
    }
    
    function saveCampaignName() {
        const input = document.getElementById('edit-campaign-name-input');
        const campaignName = input ? input.value.trim() : '';
        
        if (!campaignName) {
            alert('Please enter a campaign name');
            return;
        }
        
        console.log('Save campaign name:', campaignName);
        // Implement save logic here
        
        closeEditCampaignNameModal();
        alert('Campaign name saved successfully!');
    }
    
    function editCampaignBudget(campaignName, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Close settings modal if open
        const settingsModal = document.getElementById('campaign-settings-modal');
        if (settingsModal && (settingsModal.style.display === 'flex' || settingsModal.classList.contains('show'))) {
            if (typeof closeCampaignSettingsModal === 'function') {
                closeCampaignSettingsModal();
            }
        }
        
        // Close edit name modal if open
        const editNameModal = document.getElementById('modal-edit-campaign-name');
        if (editNameModal && (editNameModal.style.display === 'flex' || editNameModal.classList.contains('show'))) {
            closeEditCampaignNameModal();
        }
        
        const modal = document.getElementById('modal-edit-campaign-budget');
        const input = document.getElementById('edit-campaign-budget-input');
        const backdrop = document.getElementById('modal-backdrop');
        
        // Get current budget from the row
        let currentBudget = '';
        if (campaignName) {
            const rows = document.querySelectorAll('#campaigns-table tbody tr');
            rows.forEach(row => {
                if (row.getAttribute('data-campaign') === campaignName) {
                    const budgetCell = row.querySelector('td.col-budget');
                    if (budgetCell) {
                        const budgetText = budgetCell.textContent.trim();
                        currentBudget = budgetText;
                    }
                }
            });
        }
        
        if (modal && input) {
            input.value = currentBudget;
            modal.style.display = 'flex';
            modal.classList.add('show');
            
            if (backdrop) {
                backdrop.style.display = 'block';
                backdrop.style.zIndex = '10048';
            }
            
            // Focus input after modal opens
            setTimeout(() => {
                input.focus();
                input.select();
            }, 100);
        }
    }
    
    function closeEditCampaignBudgetModal(event) {
        if (event) event.stopPropagation();
        
        const modal = document.getElementById('modal-edit-campaign-budget');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        
        if (backdrop) {
            backdrop.style.display = 'none';
        }
    }
    
    function saveCampaignBudget() {
        const input = document.getElementById('edit-campaign-budget-input');
        const budget = input ? input.value.trim() : '';
        
        if (!budget) {
            alert('Please enter a budget');
            return;
        }
        
        console.log('Save campaign budget:', budget);
        // Implement save logic here
        
        closeEditCampaignBudgetModal();
        alert('Campaign budget saved successfully!');
    }
    
    function showCampaignSettings(campaignName, event) {
        if (event) event.stopPropagation();
        
        // Close edit modals if open
        const editNameModal = document.getElementById('modal-edit-campaign-name');
        const editBudgetModal = document.getElementById('modal-edit-campaign-budget');
        
        if (editNameModal && (editNameModal.style.display === 'flex' || editNameModal.classList.contains('show'))) {
            closeEditCampaignNameModal();
        }
        if (editBudgetModal && (editBudgetModal.style.display === 'flex' || editBudgetModal.classList.contains('show'))) {
            closeEditCampaignBudgetModal();
        }
        
        // Call the existing showCampaignSettingsModal function
        if (typeof window.showCampaignSettingsModal === 'function') {
            window.showCampaignSettingsModal(campaignName);
        } else if (typeof showCampaignSettingsModal === 'function') {
            showCampaignSettingsModal(campaignName);
        } else {
            console.log('Show campaign settings for:', campaignName);
        }
    }
    
    // ========== EXPANDABLE ACCOUNT TYPE ROWS ==========
    function toggleAccountTypeRows(iconElement) {
        const row = iconElement.closest('.ga-expandable-row');
        if (!row) return;
        
        const isExpanded = row.getAttribute('data-expanded') === 'true';
        const childRows = row.parentElement.querySelectorAll('.ga-expanded-child');
        
        if (isExpanded) {
            // Collapse
            row.setAttribute('data-expanded', 'false');
            childRows.forEach(child => {
                child.style.display = 'none';
            });
        } else {
            // Expand
            row.setAttribute('data-expanded', 'true');
            childRows.forEach(child => {
                child.style.display = '';
            });
        }
    }
    
    // Make functions globally available
    window.editCampaignName = editCampaignName;
    window.editCampaignBudget = editCampaignBudget;
    window.showCampaignSettings = showCampaignSettings;
    window.closeEditCampaignNameModal = closeEditCampaignNameModal;
    window.closeEditCampaignBudgetModal = closeEditCampaignBudgetModal;
    window.saveCampaignName = saveCampaignName;
    window.saveCampaignBudget = saveCampaignBudget;
    window.closeSelectionToolbar = closeSelectionToolbar;
    window.editSelectedCampaigns = editSelectedCampaigns;
    window.labelSelectedCampaigns = labelSelectedCampaigns;
    window.filterViewToSelected = filterViewToSelected;
    window.addNoteToSelected = addNoteToSelected;
    window.showAuctionInsights = showAuctionInsights;
    window.showChangeHistory = showChangeHistory;
    window.toggleAccountTypeRows = toggleAccountTypeRows;
    window.toggleEditDropdown = toggleEditDropdown;
    window.toggleLabelDropdown = toggleLabelDropdown;
    window.openSettingsDropdown = openSettingsDropdown;
    window.selectSettingsValue = selectSettingsValue;
    window.saveSettingsValue = saveSettingsValue;
    window.closeSettingsDropdown = closeSettingsDropdown;
    window.createValueRule = createValueRule;
    window.addBrandGuideline = addBrandGuideline;
    window.toggleAssetOptimization = toggleAssetOptimization;
    window.closeAuctionInsights = closeAuctionInsights;
    window.closeChangeHistory = closeChangeHistory;
    window.selectTimePeriod = selectTimePeriod;
    window.removeFilterPill = removeFilterPill;
    window.toggleEditTargetingDropdown = toggleEditTargetingDropdown;
    window.copySelectedCampaigns = copySelectedCampaigns;
    window.cutSelectedCampaigns = cutSelectedCampaigns;
    window.pasteSelectedCampaigns = pasteSelectedCampaigns;
    window.enableSelectedCampaigns = enableSelectedCampaigns;
    window.pauseSelectedCampaigns = pauseSelectedCampaigns;
    window.removeSelectedCampaigns = removeSelectedCampaigns;
    window.changeBudgets = changeBudgets;
    window.changeBidStrategy = changeBidStrategy;
    window.updateConversionGoals = updateConversionGoals;
    window.updateCustomerAcquisition = updateCustomerAcquisition;
    window.addToCampaignGroup = addToCampaignGroup;
    window.confirmEUSettings = confirmEUSettings;
    window.createAutomatedRule = createAutomatedRule;
    window.removeCountryOfSale = removeCountryOfSale;
    window.editNegativeKeywordLists = editNegativeKeywordLists;
    window.editPlacementExclusionLists = editPlacementExclusionLists;
    window.searchLabels = searchLabels;
    window.createNewLabel = createNewLabel;
    window.closeNewLabelModal = closeNewLabelModal;
    window.selectLabelColor = selectLabelColor;
    window.updateLabelNameCounter = updateLabelNameCounter;
    window.updateLabelDescriptionCounter = updateLabelDescriptionCounter;
    window.createLabel = createLabel;
    window.applyLabels = applyLabels;

    // Make functions globally available
    window.updateSelectAllState = updateSelectAllState;
    window.filterCampaignsBySearch = filterCampaignsBySearch;
    window.filterRecentCampaigns = filterRecentCampaigns;

    // ========== FILTER INTEGRATION ==========
    function initFilters() {
        // Ensure filters.js is loaded and working
        // The filters.js file handles most filter functionality
        // We just need to ensure it applies to the campaigns table
        
        // Listen for filter changes from filters.js
        if (typeof $ !== 'undefined') {
            $(document).on('filtersApplied', function() {
                // Filters have been applied, update table display
                updateTableAfterFilters();
            });
        }
    }
    
    function updateTableAfterFilters() {
        // This will be called after filters are applied
        // The filters.js already handles this, but we can add additional logic here if needed
        const visibleRows = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row):not([style*="display: none"])');
        const totalRows = document.querySelectorAll('#campaigns-table tbody tr:not(.ga-drafts-row):not(.ga-total-row)');
        
        // Update pagination
        const paginationInfo = document.getElementById('campaign-pagination-info');
        if (paginationInfo) {
            paginationInfo.textContent = `1-${visibleRows.length} of ${totalRows.length}`;
        }
    }

    // ========== SEARCH FUNCTIONALITY ==========
    function initSearch() {
        const searchInput = document.getElementById('toolbar-search-input');
        if (searchInput) {
            // Check if event listeners are already attached (to avoid duplicates)
            if (searchInput.hasAttribute('data-search-initialized')) {
                return;
            }
            searchInput.setAttribute('data-search-initialized', 'true');
            
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchTerm = this.value.toLowerCase().trim();
                searchTimeout = setTimeout(() => {
                    filterCampaignsBySearch(searchTerm);
                    filterRecentCampaigns(searchTerm);
                }, 300);
            });
            
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Escape' || this.value === '') {
                    this.value = '';
                    filterCampaignsBySearch('');
                    filterRecentCampaigns('');
                }
            });
        }
    }
    
    function filterCampaignsBySearch(searchTerm) {
        const allRows = document.querySelectorAll('#campaigns-table tbody tr');
        const rows = Array.from(allRows).filter(r => 
            !r.classList.contains('ga-drafts-row') && 
            !r.classList.contains('ga-total-row')
        );
        let visibleCount = 0;
        
        rows.forEach(row => {
            const campaignName = row.getAttribute('data-campaign') || '';
            const campaignText = row.textContent.toLowerCase();
            
            if (!searchTerm || campaignName.toLowerCase().includes(searchTerm) || campaignText.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update pagination
        const totalRows = rows.length;
        const paginationInfo = document.getElementById('campaign-pagination-info');
        if (paginationInfo) {
            paginationInfo.textContent = `1-${visibleCount} of ${totalRows}`;
        }
        
        // Show message if no results
        if (visibleCount === 0 && searchTerm) {
            // Could add a "No results" message in the table if needed
        }
    }
    
    function filterRecentCampaigns(searchTerm) {
        const recentItems = document.querySelectorAll('#dropdown-search-toolbar .ga-nested-item');
        recentItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (!searchTerm || text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // ========== EDIT FUNCTIONALITY ==========
    function initEdit() {
        // Make editable cells work
        document.addEventListener('dblclick', function(e) {
            const cell = e.target.closest('td');
            if (cell && cell.classList.contains('editable')) {
                makeCellEditable(cell);
            }
        });
        
        // Make budget cells editable
        const budgetCells = document.querySelectorAll('#campaigns-table tbody tr td.col-budget');
        budgetCells.forEach(cell => {
            if (!cell.hasAttribute('data-editable-initialized')) {
                cell.classList.add('editable');
                cell.setAttribute('data-editable-initialized', 'true');
            }
        });
    }
    
    function makeCellEditable(cell) {
        const originalValue = cell.textContent.trim();
        const input = document.createElement('input');
        input.type = 'text';
        input.value = originalValue;
        input.className = 'ga-form-input';
        input.style.cssText = 'width: 100%; border: 1px solid var(--ga-blue); padding: 4px 8px;';
        
        cell.innerHTML = '';
        cell.appendChild(input);
        input.focus();
        input.select();
        
        const saveEdit = function() {
            const newValue = input.value.trim();
            cell.textContent = newValue || originalValue;
            cell.classList.remove('editing');
        };
        
        input.addEventListener('blur', saveEdit);
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                saveEdit();
            } else if (e.key === 'Escape') {
                cell.textContent = originalValue;
                cell.classList.remove('editing');
            }
        });
        
        cell.classList.add('editing');
    }

    // ========== DRAG AND DROP FUNCTIONALITY ==========
    function initDragAndDrop() {
        const table = document.getElementById('campaigns-table');
        if (!table) return;
        
        const tbody = table.querySelector('tbody');
        if (!tbody) return;
        
        let draggedRow = null;
        
        // Make rows draggable (except drafts and totals)
        const rows = tbody.querySelectorAll('tr:not(.ga-drafts-row):not(.ga-total-row)');
        rows.forEach((row, index) => {
            row.draggable = true;
            row.dataset.rowIndex = index;
            
            row.addEventListener('dragstart', function(e) {
                draggedRow = this;
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', this.innerHTML);
            });
            
            row.addEventListener('dragend', function() {
                this.classList.remove('dragging');
                tbody.querySelectorAll('tr').forEach(r => r.classList.remove('drag-over'));
            });
            
            row.addEventListener('dragover', function(e) {
                if (e.preventDefault) {
                    e.preventDefault();
                }
                e.dataTransfer.dropEffect = 'move';
                
                if (this !== draggedRow && !this.classList.contains('ga-drafts-row') && !this.classList.contains('ga-total-row')) {
                    this.classList.add('drag-over');
                }
                return false;
            });
            
            row.addEventListener('dragleave', function() {
                this.classList.remove('drag-over');
            });
            
            row.addEventListener('drop', function(e) {
                if (e.stopPropagation) {
                    e.stopPropagation();
                }
                
                if (draggedRow !== this && !this.classList.contains('ga-drafts-row') && !this.classList.contains('ga-total-row')) {
                    tbody.insertBefore(draggedRow, this);
                    
                    // Update row indices
                    const allRows = tbody.querySelectorAll('tr:not(.ga-drafts-row):not(.ga-total-row)');
                    allRows.forEach((r, idx) => {
                        r.dataset.rowIndex = idx;
                    });
                }
                
                this.classList.remove('drag-over');
                return false;
            });
        });
    }

    // ========== SORTABLE COLUMNS IN MODIFY COLUMNS MODAL ==========
    function initSortableColumns() {
        // Check if Sortable is available
        if (typeof Sortable === 'undefined') {
            console.warn('Sortable.js is not loaded');
            return;
        }
        
        // Initialize for modify columns modal
        const columnsList = document.querySelector('#modal-modify-columns .ga-col-your-list');
        if (columnsList) {
            // Destroy existing Sortable instance if any
            if (columnsList.sortableInstance) {
                columnsList.sortableInstance.destroy();
                columnsList.sortableInstance = null;
            }
            
            // Get all draggable items (those with drag_indicator icon, not lock icon)
            const draggableItems = columnsList.querySelectorAll('.ga-col-your-item');
            draggableItems.forEach(item => {
                const dragHandle = item.querySelector('.ga-drag-handle');
                if (dragHandle && dragHandle.classList.contains('material-icons-outlined')) {
                    // Locked item - make it non-draggable
                    item.setAttribute('data-sortable-disabled', 'true');
                } else {
                    // Draggable item
                    item.removeAttribute('data-sortable-disabled');
                }
            });
            
            // Only make items with drag_indicator icon sortable (not locked items with material-icons-outlined)
            columnsList.sortableInstance = new Sortable(columnsList, {
                handle: '.ga-drag-handle',
                draggable: '.ga-col-your-item:not([data-sortable-disabled="true"])',
                filter: '.ga-col-your-item[data-sortable-disabled="true"]',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                forceFallback: false,
                fallbackOnBody: true,
                swapThreshold: 0.65,
                onEnd: function(evt) {
                    // Column order changed
                    console.log('Column order updated');
                }
            });
            
            console.log('Sortable initialized for columns modal', columnsList.sortableInstance);
        }
        
        // Initialize for modify metrics modal
        const metricsList = document.querySelector('#modal-modify-metrics .ga-col-your-list');
        if (metricsList) {
            // Destroy existing Sortable instance if any
            if (metricsList.sortableInstance) {
                metricsList.sortableInstance.destroy();
                metricsList.sortableInstance = null;
            }
            
            // In modify metrics modal, all items should be draggable (they all have drag_indicator icon)
            // Check if there are any items to make sortable
            const items = metricsList.querySelectorAll('.ga-col-your-item');
            if (items.length > 0) {
                // Get all draggable items (those with drag_indicator icon, not lock icon)
                items.forEach(item => {
                    const dragHandle = item.querySelector('.ga-drag-handle');
                    if (dragHandle && dragHandle.classList.contains('material-icons-outlined')) {
                        // Locked item - make it non-draggable
                        item.setAttribute('data-sortable-disabled', 'true');
                    } else {
                        // Draggable item
                        item.removeAttribute('data-sortable-disabled');
                    }
                });
                
                metricsList.sortableInstance = new Sortable(metricsList, {
                    handle: '.ga-drag-handle',
                    draggable: '.ga-col-your-item:not([data-sortable-disabled="true"])',
                    filter: '.ga-col-your-item[data-sortable-disabled="true"]',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',
                    forceFallback: false,
                    fallbackOnBody: true,
                    swapThreshold: 0.65,
                    onEnd: function(evt) {
                        // Metric order changed
                        console.log('Metric order updated');
                    }
                });
                
                console.log('Sortable initialized for metrics modal', metricsList.sortableInstance);
            }
        }
    }
    
    // ========== FILTER PILL REMOVAL ==========
    function removeFilterFromPill(closeBtn, event) {
        if (event) {
            event.stopPropagation();
        }
        
        const pill = closeBtn.closest('.ga-filter-pill');
        if (!pill) return;
        
        const filterType = pill.getAttribute('data-filter-type');
        if (!filterType) return;
        
        // Remove filter using the global function from filters.js
        if (typeof window.removeFilterByType === 'function') {
            window.removeFilterByType(filterType);
        }
    }
    
    // ========== APPLY FILTER FROM MODAL ==========
    function applyFilterFromModal(modalId, filterType, event) {
        if (event) {
            event.stopPropagation();
        }
        
        const modal = document.getElementById(modalId);
        if (!modal) return;
        
        let operator = 'contains any';
        let values = [];
        
        // Check if this is a checkbox-based modal or text-input-based modal
        const checkboxes = modal.querySelectorAll('input[type="checkbox"]:checked');
        const valueInput = modal.querySelector('.ga-text-input');
        const operatorSelect = modal.querySelector('.ga-select-input');
        
        if (checkboxes.length > 0) {
            // This is a checkbox-based modal (e.g., Bid strategy type, Campaign type, Accounts, Campaign)
            checkboxes.forEach(checkbox => {
                // Skip "select all" checkboxes
                if (checkbox.id === 'select-all-campaigns' || checkbox.closest('label')?.textContent.trim().match(/^\d+\s+(account|campaign)/i)) {
                    return;
                }
                
                // Get the value from the label text
                const label = checkbox.closest('label');
                if (label) {
                    const labelText = label.textContent.trim();
                    // Extract the actual value (e.g., "Target CPA" from the label)
                    // For campaign/account modals, get the campaign/account name
                    if (modalId === 'modal-campaign' || modalId === 'modal-accounts') {
                        const nameElement = label.querySelector('div[style*="font-weight:500"]') || 
                                          label.querySelector('div:first-child');
                        if (nameElement) {
                            const nameText = nameElement.textContent.trim();
                            // Remove icon text if present
                            const cleanName = nameText.replace(/^[^\w]+/, '').trim();
                            if (cleanName) {
                                values.push(cleanName);
                            }
                        }
                    } else {
                        // For other checkbox modals, use the label text directly
                        // Remove "Matches any:" or similar prefixes
                        const cleanText = labelText.replace(/^(Matches\s+(any|all|none):\s*)?/i, '').trim();
                        if (cleanText && !cleanText.match(/^\d+\s+(account|campaign)/i)) {
                            values.push(cleanText);
                        }
                    }
                }
            });
            
            // For checkbox modals, operator is usually "contains any"
            operator = 'contains any';
        } else if (valueInput && valueInput.value.trim()) {
            // This is a text-input-based modal (e.g., Account name, Campaign name)
            if (operatorSelect) {
                const opValue = operatorSelect.value || 'contains';
                // Map operator to filters.js format
                if (opValue === 'contains') operator = 'contains any';
                else if (opValue === 'does not contain') operator = 'contains none';
                else if (opValue === 'contains (case sensitive)') operator = 'contains any';
                else if (opValue === 'does not contain (case sensitive)') operator = 'contains none';
                else if (opValue === 'equals (case sensitive)') operator = 'contains any';
                else if (opValue === 'starts with') operator = 'contains any';
            }
            
            // Split by newlines and filter empty values
            values = valueInput.value.split('\n')
                .map(v => v.trim())
                .filter(v => v.length > 0);
        }
        
        // If no values, just close the modal
        if (values.length === 0) {
            const closeBtn = modal.querySelector('.close-btn');
            if (closeBtn && closeBtn.onclick) {
                closeBtn.onclick(event);
            } else {
                modal.classList.remove('show');
            }
            return;
        }
        
        // Update filterState using the global function from filters.js
        if (typeof window.updateFilterState === 'function') {
            window.updateFilterState(filterType, operator, values);
        }
        
        // Close modal
        const closeBtn = modal.querySelector('.close-btn');
        if (closeBtn && closeBtn.onclick) {
            closeBtn.onclick(event);
        } else {
            modal.classList.remove('show');
        }
    }
    
    // Make functions globally available
    window.removeFilterFromPill = removeFilterFromPill;
    window.applyFilterFromModal = applyFilterFromModal;

    // ========== INITIALIZE ON DOM READY ==========
    document.addEventListener('DOMContentLoaded', function() {
        initDatePicker();
        initTableAccordion();
        initCheckboxes();
        initFilters();
        initSearch();
        initEdit();
        initDragAndDrop();
        initSortableColumns();
        initBidReportFilters();
        initCampaignHoverIcons();
        
        // Initialize selection toolbar on page load
        updateSelectionToolbar();
        
        // Re-initialize hover icons when table updates
        const tableObserver = new MutationObserver(function() {
            initCampaignHoverIcons();
        });
        const campaignsTable = document.getElementById('campaigns-table');
        if (campaignsTable) {
            tableObserver.observe(campaignsTable, { childList: true, subtree: true });
        }
        
        // Listen for checkbox changes using event delegation
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('row-checkbox') || e.target.id === 'select-all-checkbox') {
                setTimeout(() => {
                    updateSelectAllState();
                }, 10);
            }
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            const editDropdown = document.getElementById('edit-dropdown-menu');
            const labelDropdown = document.getElementById('label-dropdown-menu');
            
            // Don't close if clicking on the button or inside the dropdown
            const editButton = e.target.closest('.ga-selection-action-dropdown button');
            const labelButton = e.target.closest('.ga-selection-action-dropdown button');
            const isEditButton = editButton && editButton.parentElement.querySelector('#edit-dropdown-menu');
            const isLabelButton = labelButton && labelButton.parentElement.querySelector('#label-dropdown-menu');
            
            // Check if click is outside edit dropdown
            if (editDropdown && (editDropdown.style.display === 'block' || editDropdown.classList.contains('show'))) {
                if (!isEditButton && !editDropdown.contains(e.target)) {
                    editDropdown.style.display = 'none';
                    editDropdown.classList.remove('show');
                }
            }
            
            // Check if click is outside label dropdown
            if (labelDropdown && (labelDropdown.style.display === 'block' || labelDropdown.classList.contains('show'))) {
                if (!isLabelButton && !labelDropdown.contains(e.target)) {
                    labelDropdown.style.display = 'none';
                    labelDropdown.classList.remove('show');
                }
            }
        });
        
        // Initialize sortable columns when modify columns modal opens
        const modifyColumnsModal = document.getElementById('modal-modify-columns');
        if (modifyColumnsModal) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        if (modifyColumnsModal.classList.contains('show')) {
                            // Re-initialize sortable when modal opens
                            setTimeout(() => {
                                initSortableColumns();
                            }, 100);
                        }
                    }
                });
            });
            observer.observe(modifyColumnsModal, { attributes: true, attributeFilter: ['class'] });
        }
        
        // Initialize sortable metrics when modify metrics modal opens
        const modifyMetricsModal = document.getElementById('modal-modify-metrics');
        if (modifyMetricsModal) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        if (modifyMetricsModal.classList.contains('show')) {
                            // Re-initialize sortable when modal opens
                            setTimeout(() => {
                                initSortableColumns();
                            }, 100);
                        }
                    }
                });
            });
            observer.observe(modifyMetricsModal, { attributes: true, attributeFilter: ['class'] });
            
            // Also initialize immediately if modal is already visible
            if (modifyMetricsModal.classList.contains('show')) {
                setTimeout(() => {
                    initSortableColumns();
                }, 100);
            }
        }
        
        // Also re-initialize when modal visibility changes via display property
        const observeModalDisplay = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                const displayObserver = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'attributes' && (mutation.attributeName === 'style' || mutation.attributeName === 'class')) {
                            const isVisible = modal.classList.contains('show') || 
                                            (modal.style.display && modal.style.display !== 'none') ||
                                            window.getComputedStyle(modal).display !== 'none';
                            if (isVisible) {
                                setTimeout(() => {
                                    initSortableColumns();
                                }, 100);
                            }
                        }
                    });
                });
                displayObserver.observe(modal, { 
                    attributes: true, 
                    attributeFilter: ['class', 'style'],
                    subtree: false 
                });
            }
        };
        
        observeModalDisplay('modal-modify-columns');
        observeModalDisplay('modal-modify-metrics');
        
        // Close modals on backdrop click
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('filter-modal-backdrop')) {
                const modal = e.target.closest('.ga-filter-modal');
                if (modal) {
                    modal.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
        });
        
        // Date picker is handled by toggleDropdown function in campaigns.php
        // We just need to ensure calendars render when dropdown opens
        const datePickerDropdown = document.getElementById('dropdown-datepicker');
        if (datePickerDropdown) {
            // Use MutationObserver to detect when dropdown opens
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        if (datePickerDropdown.classList.contains('show')) {
                            // Re-render calendars when dropdown opens
                            setTimeout(() => {
                                renderCalendars();
                            }, 100);
                        }
                    }
                });
            });
            observer.observe(datePickerDropdown, { attributes: true, attributeFilter: ['class'] });
            
            // Also listen for direct show class addition
            const checkInterval = setInterval(() => {
                if (datePickerDropdown.classList.contains('show')) {
                    const grids = datePickerDropdown.querySelectorAll('#cal-grid-1, #cal-grid-2');
                    if (grids.length === 2 && grids[0].children.length === 0) {
                        renderCalendars();
                    }
                }
            }, 500);
            
            // Clean up interval after 30 seconds
            setTimeout(() => clearInterval(checkInterval), 30000);
        }
        
        // Ensure "Last 7 days" is active by default
        const last7DaysItem = document.querySelector('.ga-dp-item[data-range="last-7"]');
        if (last7DaysItem && !last7DaysItem.classList.contains('active')) {
            last7DaysItem.classList.add('active');
        }
    });

    // ========== CREATE VIEW MODAL ==========
    function openCreateViewModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('modal-create-view');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal && backdrop) {
            // Close other modals
            document.querySelectorAll('.ga-filter-modal').forEach(m => {
                if (m.id !== 'modal-create-view') {
                    m.style.display = 'none';
                    m.classList.remove('show');
                }
            });
            
            modal.style.display = 'flex';
            modal.classList.add('show');
            backdrop.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeCreateViewModal(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const modal = document.getElementById('modal-create-view');
        const backdrop = document.getElementById('modal-backdrop');
        
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        
        if (backdrop) {
            backdrop.style.display = 'none';
        }
        
        document.body.style.overflow = '';
    }
    
    function filterCreateViewCampaigns(searchTerm) {
        const campaignList = document.getElementById('create-view-campaign-list');
        if (!campaignList) return;
        
        const items = campaignList.querySelectorAll('.ga-create-view-campaign-item');
        const term = searchTerm.toLowerCase();
        
        items.forEach(item => {
            const campaignName = item.getAttribute('data-campaign') || '';
            const text = item.textContent.toLowerCase();
            
            if (text.includes(term) || campaignName.toLowerCase().includes(term)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    function removeCreateViewFilter(filterType, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const filterContainer = document.getElementById('create-view-filters');
        if (!filterContainer) return;
        
        const filterPill = event.target.closest('.ga-filter-pill');
        if (filterPill) {
            filterPill.remove();
        }
    }
    
    function openCreateViewFilterMenu(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        // Use the existing filter menu functionality
        if (typeof toggleFilterMenuClick === 'function') {
            toggleFilterMenuClick(event);
        } else {
            // Fallback: show alert
            alert('Filter menu will open here');
        }
    }
    
    function saveCreateView(event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        
        const campaignList = document.getElementById('create-view-campaign-list');
        if (!campaignList) return;
        
        const selectedCheckboxes = campaignList.querySelectorAll('input[type="checkbox"]:checked');
        const selectedCampaigns = Array.from(selectedCheckboxes).map(cb => cb.value);
        
        console.log('Saving view with campaigns:', selectedCampaigns);
        
        // TODO: Implement actual save functionality
        alert('View saved with ' + selectedCampaigns.length + ' campaigns');
        
        closeCreateViewModal(event);
    }
    
    // Make functions globally available
    window.openCreateViewModal = openCreateViewModal;
    window.closeCreateViewModal = closeCreateViewModal;
    window.filterCreateViewCampaigns = filterCreateViewCampaigns;
    window.removeCreateViewFilter = removeCreateViewFilter;
    window.openCreateViewFilterMenu = openCreateViewFilterMenu;
    window.saveCreateView = saveCreateView;

})();

