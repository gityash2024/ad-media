        </div>
        <!-- End Main Content Wrapper -->
    </div>
    <!-- End Main Layout Container -->
    
    <footer class="bg-dark-color py-2 fixed-bottom bg-color-white">
            <div class="container textWhite">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <p class="text-center text-sm color-first">Copyright &copy; 2025 AdMedia.com All Rights Reserved</p>
                    </div>
                </div>
            </div>
        </footer>
        <div class="clearfix"></div>
        <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script> -->
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.97.0/js/materialize.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/material-components-web/14.0.0/material-components-web.min.js"></script>
        <script src="https://cdn.datatables.net/2.3.5/js/dataTables.material.js"></script>
        <script src="assets/js/side-menu.js"></script>
        <script src="assets/js/filters.js"></script>
        <script src="assets/js/active-menu.js"></script>
        <script>
          $(function() {
            const $datePicker = $('#location-date-range');
            if (!$datePicker.length) return;

            // Default to the sample range shown in the mock
            const defaultStart = moment('2025-11-11');
            const defaultEnd = moment('2025-11-29');
            let pickerInstance;

            const formatRangeLabel = (start, end) => {
              const sameYear = start.year() === end.year();
              const sameMonth = start.month() === end.month();

              if (sameYear && sameMonth) {
                return `${start.format('MMM D')} - ${end.format('D, YYYY')}`;
              }

              if (sameYear) {
                return `${start.format('MMM D')} - ${end.format('MMM D, YYYY')}`;
              }

              return `${start.format('MMM D, YYYY')} - ${end.format('MMM D, YYYY')}`;
            };

            const matchesRange = (start, end, targetStart, targetEnd) => {
              return start.clone().startOf('day').isSame(targetStart.startOf('day')) &&
                     end.clone().startOf('day').isSame(targetEnd.startOf('day'));
            };

            const updateLabel = (start, end, label) => {
              $('#date-range-label').text(formatRangeLabel(start, end));
              let quickLabel = label && label.trim() ? label : 'Custom';

              const last30Start = moment().subtract(29, 'days');
              const today = moment();
              if (matchesRange(start, end, last30Start, today)) {
                quickLabel = 'Last 30 days';
              }

              $('#quick-range-label').text(quickLabel);
            };

            const syncHeader = picker => {
              if (!picker || !picker.container) return;
              const $header = picker.container.find('.drp-header');
              if (!$header.length) return;

              $header.find('.drp-input-start').val(picker.startDate.format('MM/DD/YYYY'));
              $header.find('.drp-input-end').val(picker.endDate.format('MMM D, YYYY'));
            };

            const ensureHeader = picker => {
              if (!picker || !picker.container) return;
              if (picker.container.find('.drp-header').length) return;

              const header = $(`
                <div class="drp-header">
                  <div class="drp-field">
                    <label>Start date*</label>
                    <input type="text" class="drp-input drp-input-start" readonly />
                  </div>
                  <div class="drp-separator">-</div>
                  <div class="drp-field">
                    <label>End date*</label>
                    <input type="text" class="drp-input drp-input-end" readonly />
                  </div>
                </div>
              `);

              header.insertAfter(picker.container.find('.ranges'));
              syncHeader(picker);
            };

            const handleRangeChange = (start, end, label = 'Custom') => {
              updateLabel(start, end, label);
              const picker = pickerInstance || $datePicker.data('daterangepicker');
              syncHeader(picker);
              $datePicker.trigger('admedia:range-change', {
                start: start.format('YYYY-MM-DD'),
                end: end.format('YYYY-MM-DD'),
                label: label || 'Custom'
              });
            };

            $datePicker.daterangepicker(
              {
                startDate: defaultStart,
                endDate: defaultEnd,
                alwaysShowCalendars: true,
                autoUpdateInput: false,
                showCustomRangeLabel: true,
                linkedCalendars: false,
                opens: 'center',
                drops: 'auto',
                showDropdowns: true,
                singleDatePicker: false,
                locale: {
                  format: 'MM/DD/YYYY',
                  separator: ' - ',
                  applyLabel: 'Apply',
                  cancelLabel: 'Cancel',
                  weekLabel: 'W',
                  customRangeLabel: 'Custom',
                  daysOfWeek: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
                  monthNames: [
                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun',
                    'Jul',
                    'Aug',
                    'Sep',
                    'Oct',
                    'Nov',
                    'Dec'
                  ],
                  firstDay: 0
                },
                ranges: {
                  'Today': [moment(), moment()],
                  'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                  'This week (Sun - Today)': [moment().startOf('week'), moment()],
                  'Last 7 days': [moment().subtract(6, 'days'), moment()],
                  'Last week (Sun - Sat)': [
                    moment().subtract(1, 'week').startOf('week'),
                    moment().subtract(1, 'week').endOf('week')
                  ],
                  'Last 14 days': [moment().subtract(13, 'days'), moment()],
                  'This month': [moment().startOf('month'), moment().endOf('month')],
                  'Last 30 days': [moment().subtract(29, 'days'), moment()],
                  'Last month': [
                    moment().subtract(1, 'month').startOf('month'),
                    moment().subtract(1, 'month').endOf('month')
                  ],
                  'All time': [moment('2010-01-01'), moment()]
                }
              },
              handleRangeChange
            );

            pickerInstance = $datePicker.data('daterangepicker');
            ensureHeader(pickerInstance);

            const renderMonthCalendar = (monthDate, picker) => {
              const startOfMonth = monthDate.clone().startOf('month');
              const endOfMonth = monthDate.clone().endOf('month');
              const startDate = picker.startDate;
              const endDate = picker.endDate;
              
              let html = '<div class="drp-calendar month-view">';
              html += '<table class="calendar-table">';
              html += '<thead><tr>';
              html += '<th colspan="7" class="month">';
              html += '<div class="month-header">';
              html += '<div class="month-year-dropdown">';
              html += '<select class="month-year-select">';
              // Generate options for current month and surrounding months
              const currentMoment = moment();
              for (let i = -12; i <= 12; i++) {
                const m = currentMoment.clone().add(i, 'months');
                const isSelected = m.month() === monthDate.month() && m.year() === monthDate.year();
                html += `<option value="${m.format('YYYY-MM')}" ${isSelected ? 'selected' : ''}>${m.format('MMM YYYY').toUpperCase()}</option>`;
              }
              html += '</select>';
              html += '<span class="dropdown-arrow month-arrow"></span>';
              html += '</div>';
              html += '<div class="nav-arrows">';
              html += '<span class="prev available"><span></span></span>';
              html += '<span class="next available"><span></span></span>';
              html += '</div>';
              html += '</div>';
              html += '</th></tr>';
              html += '<tr><th>S</th><th>M</th><th>T</th><th>W</th><th>T</th><th>F</th><th>S</th></tr>';
              html += '</thead><tbody>';
              
              // Get first day of month and start from Sunday
              let currentDay = startOfMonth.clone().startOf('week');
              const lastDay = endOfMonth.clone().endOf('week');
              
              while (currentDay.isSameOrBefore(lastDay)) {
                if (currentDay.day() === 0) html += '<tr>';
                
                const isOff = currentDay.month() !== monthDate.month();
                const isStart = currentDay.isSame(startDate, 'day');
                const isEnd = currentDay.isSame(endDate, 'day');
                const isInRange = currentDay.isAfter(startDate, 'day') && currentDay.isBefore(endDate, 'day');
                const isAvailable = !isOff;
                
                let classes = 'available';
                if (isOff) classes += ' off';
                if (isInRange) classes += ' in-range';
                if (isStart) classes += ' start-date active';
                if (isEnd) classes += ' end-date';
                if (isStart && isEnd) classes = 'available active';
                
                html += `<td class="${classes}" data-date="${currentDay.format('YYYY-MM-DD')}">${currentDay.date()}</td>`;
                
                if (currentDay.day() === 6) html += '</tr>';
                currentDay.add(1, 'day');
              }
              
              html += '</tbody></table></div>';
              return html;
            };

            const setupScrollableCalendar = (picker) => {
              if (!picker || !picker.container) return;
              
              // Hide the right calendar
              const $rightCalendar = picker.container.find('.drp-calendar.right');
              $rightCalendar.hide();
              
              // Hide the original left calendar
              const $leftCalendar = picker.container.find('.drp-calendar.left');
              $leftCalendar.hide();
              
              let $wrapper = picker.container.find('.calendar-scroll-wrapper');
              
              if (!$wrapper.length) {
                // Create scrollable wrapper and insert it where the calendar should be
                $wrapper = $('<div class="calendar-scroll-wrapper"></div>');
                $leftCalendar.after($wrapper);
              } else {
                // Clear existing months
                $wrapper.find('.month-view').remove();
              }
              
              // Get current month from picker - show a vertical list of upcoming months
              const currentMonth = picker.startDate.clone().startOf('month');
              
              // Render the next 6 months for a scrollable experience
              for (let i = 0; i < 6; i++) {
                const monthDate = currentMonth.clone().add(i, 'months');
                const monthHtml = renderMonthCalendar(monthDate, picker);
                $wrapper.append(monthHtml);
              }
              
              // No need to scroll since we only show 2 months
              
              // Attach click handlers for date selection
              $wrapper.on('click', '.available:not(.off)', function() {
                const dateStr = $(this).data('date');
                if (!dateStr) return;
                
                const clickedDate = moment(dateStr);
                
                if (!picker.startDate || (picker.startDate && picker.endDate && clickedDate.isBefore(picker.startDate))) {
                  picker.setStartDate(clickedDate);
                  picker.setEndDate(clickedDate);
                } else if (!picker.endDate || clickedDate.isAfter(picker.startDate)) {
                  picker.setEndDate(clickedDate);
                } else {
                  picker.setStartDate(clickedDate);
                  picker.setEndDate(clickedDate);
                }
                
                // Re-render to update highlights
                setupScrollableCalendar(picker);
                syncHeader(picker);
              });
              
              // Handle month/year dropdown changes
              $wrapper.on('change', 'select.month-year-select', function() {
                const $monthView = $(this).closest('.month-view');
                const value = $(this).val();
                const [year, month] = value.split('-');
                const newMonth = moment().year(parseInt(year)).month(parseInt(month));
                
                // Update this month view
                setupScrollableCalendar(picker);
                syncHeader(picker);
              });
              
              // Handle prev/next navigation
              $wrapper.on('click', '.prev, .next', function() {
                const $monthView = $(this).closest('.month-view');
                const currentIndex = $wrapper.find('.month-view').index($monthView);
                const isNext = $(this).hasClass('next');
                const targetIndex = isNext ? currentIndex + 1 : currentIndex - 1;
                const $targetMonth = $wrapper.find('.month-view').eq(targetIndex);
                
                if ($targetMonth.length) {
                  const scrollPos = $targetMonth.position().top + $wrapper.scrollTop() - 20;
                  $wrapper.animate({ scrollTop: scrollPos }, 300);
                }
              });
            };

            $datePicker.on('show.daterangepicker', function(ev, picker) {
              if (!picker || !picker.container) return;
              picker.container.addClass('is-open');
              ensureHeader(picker);
              syncHeader(picker);
              $datePicker.addClass('is-open');
              
              // Setup scrollable calendar
              setTimeout(() => {
                setupScrollableCalendar(picker);
                
                // Ensure Custom is highlighted when no preset range matches
                const $ranges = picker.container.find('.ranges li');
                let hasActive = false;
                $ranges.each(function() {
                  if ($(this).hasClass('active')) {
                    hasActive = true;
                    return false;
                  }
                });
                if (!hasActive) {
                  $ranges.first().addClass('active');
                }
              }, 100);
            });
            
            // Handle month navigation to maintain scroll position
            $(document).on('click', '.daterangepicker .prev, .daterangepicker .next', function() {
              setTimeout(() => {
                setupScrollableCalendar(pickerInstance);
                if (pickerInstance) {
                  syncHeader(pickerInstance);
                }
              }, 50);
            });
            
            // Handle month/year dropdown changes
            $(document).on('change', '.daterangepicker select.monthselect, .daterangepicker select.yearselect', function() {
              setTimeout(() => {
                setupScrollableCalendar(pickerInstance);
                if (pickerInstance) {
                  syncHeader(pickerInstance);
                }
              }, 50);
            });

            $datePicker.on('hide.daterangepicker', function(ev, picker) {
              if (!picker || !picker.container) return;
              picker.container.removeClass('is-open');
              $datePicker.removeClass('is-open');
            });

            $datePicker.on('apply.daterangepicker', function(ev, picker) {
              handleRangeChange(picker.startDate, picker.endDate, picker.chosenLabel || 'Custom');
              // Mark Custom as active after applying
              setTimeout(() => {
                const $ranges = picker.container.find('.ranges li');
                $ranges.removeClass('active');
                $ranges.first().addClass('active');
              }, 50);
            });
            
            // Handle range selection clicks
            $(document).on('click', '.daterangepicker .ranges li', function() {
              $(this).siblings().removeClass('active');
              $(this).addClass('active');
            });

            // Ensure clicking the chip always opens the picker
            $datePicker.on('click', function(e) {
              e.preventDefault();
              if (!pickerInstance) return;
              pickerInstance.show();
            });

            $('#showLast30').on('click', function(e) {
              e.preventDefault();
              if (!pickerInstance) return;
              pickerInstance.setStartDate(moment().subtract(29, 'days'));
              pickerInstance.setEndDate(moment());
              handleRangeChange(pickerInstance.startDate, pickerInstance.endDate, 'Last 30 days');
            });

            const shiftRange = direction => {
              if (!pickerInstance) return;
              const diff = pickerInstance.endDate.diff(pickerInstance.startDate, 'days') + 1;
              const delta = direction === 'prev' ? -diff : diff;
              const newStart = pickerInstance.startDate.clone().add(delta, 'days');
              const newEnd = pickerInstance.endDate.clone().add(delta, 'days');
              pickerInstance.setStartDate(newStart);
              pickerInstance.setEndDate(newEnd);
              handleRangeChange(newStart, newEnd);
            };

            $('#rangePrev').on('click', function() { shiftRange('prev'); });
            $('#rangeNext').on('click', function() { shiftRange('next'); });

            updateLabel(defaultStart, defaultEnd, 'Custom');
            syncHeader(pickerInstance);
          });
        </script>
    </body>
</html>
