
$(document).ready(function () {

    // ==========================================
    // TIME CONVERSION
    // ==========================================

    function toMinutes(time) {

        if (!time) return 0;

        var parts = time.split(':');

        return (parseInt(parts[0]) * 60) +
               parseInt(parts[1]);
    }


    // ==========================================
    // UPDATE SCHEDULE SUMMARY
    // ==========================================

    function updateScheduleSummary() {

        var activeDays = 0;
        var weeklyMinutes = 0;

        // Get all break periods
        var breaks = [];

        $('#break-container .break-item').each(function () {

            var start = $(this)
                .find('input[name$="[start_time]"]')
                .val();

            var end = $(this)
                .find('input[name$="[end_time]"]')
                .val();

            if (start && end) {

                var startMinutes = toMinutes(start);
                var endMinutes = toMinutes(end);

                if (endMinutes > startMinutes) {

                    breaks.push({
                        start: startMinutes,
                        end: endMinutes
                    });

                }
            }

        });

        // Sort breaks by start time
        breaks.sort(function (a, b) {
            return a.start - b.start;
        });

        // Calculate each enabled day
        $('.day-row').each(function () {

            var row = $(this);

            var toggle = row.find('.day-toggle');

            if (!toggle.is(':checked')) {
                return;
            }

            var start = row
                .find('input[name$="[start_time]"]')
                .val();

            var end = row
                .find('input[name$="[end_time]"]')
                .val();

            if (!start || !end) return;

            var startMinutes = toMinutes(start);
            var endMinutes = toMinutes(end);

            if (endMinutes <= startMinutes) return;

            activeDays++;

            var dailyMinutes = endMinutes - startMinutes;

            // Deduct all overlapping break periods
            breaks.forEach(function (breakPeriod) {

                var overlapStart = Math.max(
                    startMinutes,
                    breakPeriod.start
                );

                var overlapEnd = Math.min(
                    endMinutes,
                    breakPeriod.end
                );

                if (overlapEnd > overlapStart) {

                    dailyMinutes -= overlapEnd - overlapStart;

                }

            });

            weeklyMinutes += Math.max(0, dailyMinutes);

        });

        // Update summary display
        $('#active-days').text(activeDays);

        $('#weekly-hours').text(
            (weeklyMinutes / 60).toFixed(1)
        );

    }


    // ==========================================
    // ENABLE / DISABLE WORKING TIME INPUTS
    // ==========================================

    $(document).on('change', '.day-toggle', function () {

        var row = $(this).closest('.day-row');

        var enabled = $(this).is(':checked');

        row.find('.day-time').prop('disabled', !enabled);

        updateScheduleSummary();

    });


    // ==========================================
    // UPDATE SUMMARY WHEN TIME CHANGES
    // ==========================================

    $(document).on(
        'change',
        '.day-time, .break-time',
        function () {

            updateScheduleSummary();

        }
    );


    // ==========================================
    // ADD BREAK
    // ==========================================

    $(document).on('click', '#add-break', function () {

        var container = $('#break-container');

        var index = container.find('.break-item').length;

        var html = `
            <div class="break-item border rounded p-3 mb-2">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <span class="fw-semibold small break-label">
                        Break ${index + 1}
                    </span>

                    <button
                        type="button"
                        class="btn btn-sm btn-link text-danger remove-break p-0"
                        title="Remove Break"
                    >
                        <i class="mdi mdi-delete-outline fs-5"></i>
                    </button>

                </div>

                <div class="row g-2">

                    <div class="col-6">

                        <label class="form-label small">
                            Break Start
                        </label>

                        <input
                            type="time"
                            class="form-control break-time"
                            name="breaks[${index}][start_time]"
                            required
                        >

                    </div>

                    <div class="col-6">

                        <label class="form-label small">
                            Break End
                        </label>

                        <input
                            type="time"
                            class="form-control break-time"
                            name="breaks[${index}][end_time]"
                            required
                        >

                    </div>

                </div>

            </div>
        `;

        container.append(html);

        updateBreakLabels();

        updateScheduleSummary();

    });


    // ==========================================
    // REMOVE BREAK
    // ==========================================

    $(document).on('click', '.remove-break', function () {

        var container = $('#break-container');

        // Keep at least one break row
        if (container.find('.break-item').length <= 1) {

            main.msg(
                'At least one break period is required.',
                'error'
            );

            return;
        }

        $(this).closest('.break-item').remove();

        updateBreakLabels();

        updateScheduleSummary();

    });


    // ==========================================
    // UPDATE BREAK LABELS AND INDEXES
    // ==========================================

    function updateBreakLabels() {

        $('#break-container .break-item').each(function (index) {

            var item = $(this);

            item.find('.break-label')
                .text('Break ' + (index + 1));

            item.find('input[name$="[start_time]"]')
                .attr(
                    'name',
                    'breaks[' + index + '][start_time]'
                );

            item.find('input[name$="[end_time]"]')
                .attr(
                    'name',
                    'breaks[' + index + '][end_time]'
                );

        });

    }


    // ==========================================
    // SAVE SCHEDULE - AJAX
    // ==========================================

    $(document).on('submit', '#submit-form', function (event) {

        event.preventDefault();
        event.stopPropagation();

        var form = $(this);

        var data = form.serialize();

        var url = getRunURL('saveSchedule');

        var submitButton = form.find('button[type="submit"]');

        submitButton.prop('disabled', true);

        var request = main.form_ajax(
            url,
            data,
            'POST',
            function (xhr) {
                main.block_ui();
            }
        );

        request.done(function (response) {

            if (response.success) {

                main.msg(
                    response.msg || 'Schedule successfully saved! Reloading page...',
                    'success'
                );

                setTimeout(function () {

                    window.location.reload();

                }, 3000);

            } else {

                main.msg(
                    response.msg || 'Unable to save schedule.',
                    'error'
                );

            }

        });

        request.fail(function (xhr) {

            main.msg(
                'Something went wrong. Please try again.',
                'error'
            );

        });

        request.always(function () {

            $.unblockUI();

            submitButton.prop('disabled', false);

        });

    });


    // ==========================================
    // INITIAL SUMMARY
    // ==========================================

    updateScheduleSummary();

});
$(document).on('click', '#reset-all', function(event) {

    event.preventDefault();
    event.stopPropagation();

    main.confirmation(
        'Are you sure you want to reset the schedule?',
        function() {

            window.location.reload();

        }
    );

});
