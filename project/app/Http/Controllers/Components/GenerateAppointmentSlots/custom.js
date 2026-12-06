
$(document).ready(function () {

    var form = $('#generate-slots-form');
    var startDate = $('#start-date');
    var endDate = $('#end-date');
    var generateButton = $('#generate-slots');

    /*
    |--------------------------------------------------------------------------
    | AJAX Helper
    |--------------------------------------------------------------------------
    */

    function ajaxRequest(method, data, callback) {
        var url = getRunURL(method);

        var request = main.form_ajax(
            url,
            data,
            'POST',
            function () {
                main.block_ui();
            }
        );

        request.done(function (response) {
            callback(response);
        });

        request.fail(function (xhr) {
            var message = 'Something went wrong. Please try again.';

            if (xhr.responseJSON && xhr.responseJSON.msg) {
                message = xhr.responseJSON.msg;
            }

            main.msg(message, 'error');
        });

        request.always(function () {
            $.unblockUI();
        });

        return request;
    }

    /*
    |--------------------------------------------------------------------------
    | Load Schedule Information
    |--------------------------------------------------------------------------
    */

    function loadScheduleInfo() {

        ajaxRequest('loadScheduleInfo', {}, function (response) {

            if (!response.success) {
                main.msg(response.msg || 'Unable to load schedule information.', 'error');
                return;
            }

            var data = response.data;

            $('#working-days').text(
                data.working_days.length
                    ? data.working_days.join(', ')
                    : '-'
            );

            $('#working-hours').text(
                data.working_hours.length
                    ? data.working_hours.join(', ')
                    : '-'
            );

            $('#slot-duration').val(
                data.slot_duration
                    ? data.slot_duration + ' minutes'
                    : 'Varies by working day'
            );

            var status = $('#schedule-status');

            status.text(data.schedule_status);

            status.removeClass('bg-success bg-danger')
                .addClass(
                    data.schedule_status === 'Active'
                        ? 'bg-success'
                        : 'bg-danger'
                );

            if (data.schedule_status !== 'Active') {
                generateButton.prop('disabled', true);
            } else {
                generateButton.prop('disabled', false);
            }

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Load Slot Summary
    |--------------------------------------------------------------------------
    */

    function loadSlotSummary() {

        ajaxRequest('getSlotSummary', {}, function (response) {

            if (!response.success) {
                return;
            }

            var data = response.data;

            $('#available-slots').text(data.available_slots);
            $('#booked-slots').text(data.booked_slots);
            $('#total-slots').text(data.total_slots);

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Generation Preview
    |--------------------------------------------------------------------------
    */

    function createPreviewContainer() {

        if ($('#generation-preview').length) {
            return;
        }

        var html = `
            <div class="alert alert-info mt-3 mb-3"
                 id="generation-preview"
                 style="display:none;">

                <h6 class="mb-2">
                    <i class="mdi mdi-eye-outline me-1"></i>
                    Generation Preview
                </h6>

                <div class="d-flex justify-content-between mb-1">
                    <span>Estimated Slots</span>
                    <strong id="preview-total">0</strong>
                </div>

                <div class="d-flex justify-content-between mb-1">
                    <span>New Slots to Generate</span>
                    <strong id="preview-new">0</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Existing Slots</span>
                    <strong id="preview-existing">0</strong>
                </div>

            </div>
        `;

        $('#generate-slots').closest('.d-flex').before(html);
    }

    function validateDates() {

        var start = startDate.val();
        var end = endDate.val();

        if (!start || !end) {
            return false;
        }

        if (end < start) {
            main.msg('End date must not be earlier than start date.', 'error');
            return false;
        }

        var selectedStart = new Date(start + 'T00:00:00');
        var selectedEnd = new Date(end + 'T00:00:00');

        var today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedStart < today) {
            main.msg('Start date cannot be in the past.', 'error');
            return false;
        }

        var difference = Math.floor(
            (selectedEnd - selectedStart) / (1000 * 60 * 60 * 24)
        );

        if (difference > 90) {
            main.msg('You can only generate slots for up to 90 days at a time.', 'error');
            return false;
        }

        return true;
    }

    function previewSlots() {

        if (!validateDates()) {
            $('#generation-preview').hide();
            return;
        }

        var data = {
            start_date: startDate.val(),
            end_date: endDate.val()
        };

        ajaxRequest('previewSlots', data, function (response) {

            if (!response.success) {
                $('#generation-preview').hide();
                main.msg(response.msg || 'Unable to preview slots.', 'error');
                return;
            }

            var preview = response.data;

            $('#preview-total').text(preview.total_slots);
            $('#preview-new').text(preview.new_slots);
            $('#preview-existing').text(preview.existing_slots);

            $('#generation-preview').show();

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Appointment Slots
    |--------------------------------------------------------------------------
    */

    form.on('submit', function (e) {

        e.preventDefault();

        if (!validateDates()) {
            return;
        }

        var data = {
            start_date: startDate.val(),
            end_date: endDate.val()
        };

        main.confirmation(
            'Are you sure you want to generate appointment slots for the selected date range?',
            function () {

                generateButton.prop('disabled', true);

                var originalText = generateButton.html();

                generateButton.html(
                    '<i class="mdi mdi-loading mdi-spin me-1"></i> Generating...'
                );

                ajaxRequest('generateSlots', data, function (response) {

                    if (response.success) {

                        main.msg(
                            response.msg || 'Appointment slots generated successfully.',
                            'success'
                        );

                        $('#generation-preview').hide();

                        loadSlotSummary();
                        loadGeneratedSlots();
                        setTimeout(function () {
                            generateButton.prop('disabled', false);
                            generateButton.html(originalText);
                        }, 1000);

                    } else {

                        main.msg(
                            response.msg || 'Unable to generate appointment slots.',
                            'error'
                        );

                        generateButton.prop('disabled', false);
                        generateButton.html(originalText);

                    }

                }).fail(function () {

                    generateButton.prop('disabled', false);
                    generateButton.html(originalText);

                });

            }
        );

    });

    /*
    |--------------------------------------------------------------------------
    | Date Change Events
    |--------------------------------------------------------------------------
    */

    startDate.add(endDate).on('change', function () {
        previewSlots();
    });

    /*
    |--------------------------------------------------------------------------
    | Reset Form
    |--------------------------------------------------------------------------
    */

    $('#reset-generation').on('click', function (e) {

        e.preventDefault();

        main.confirmation(
            'Are you sure you want to reset the selected dates?',
            function () {
                form[0].reset();
                $('#generation-preview').hide();
            }
        );

    });



/*
|--------------------------------------------------------------------------
| Load Generated Appointment Slots
|--------------------------------------------------------------------------
*/

function escapeHtml(value) {
    return $('<div>').text(value == null ? '' : String(value)).html();
}

function loadGeneratedSlots() {

    var tbody = $('#generated-slots-list');

    tbody.html(`
        <tr>
            <td colspan="6" class="text-center text-muted py-4">
                <i class="mdi mdi-loading mdi-spin me-1"></i>
                Loading appointment slots...
            </td>
        </tr>
    `);

    var data = {
        start_date: $('#filter-start-date').val(),
        end_date: $('#filter-end-date').val(),
        status: $('#filter-slot-status').val()
    };

    ajaxRequest('getGeneratedSlots', data, function(response) {

        if (!response.success) {
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">
                        Unable to load appointment slots.
                    </td>
                </tr>
            `);

            $('#slots-count').text('Unable to load slots');
            return;
        }

        var slots = response.data || [];

        if (slots.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="mdi mdi-calendar-blank-outline font-size-24 d-block mb-2"></i>
                        No appointment slots found.
                    </td>
                </tr>
            `);

            $('#slots-count').text('Showing 0 slots');
            return;
        }

        var html = '';

        slots.forEach(function(slot) {

            var badgeClass = 'bg-secondary';
            var actionButton = '';

            if (slot.status === 'Available') {

                badgeClass = 'bg-success';

                actionButton = `
                    <button type="button"
                            class="btn btn-sm btn-outline-danger btn-slot-status"
                            data-id="${escapeHtml(slot.slot_id)}"
                            data-status="Unavailable">
                        <i class="mdi mdi-calendar-remove-outline me-1"></i>
                        Block
                    </button>
                `;

            } else if (slot.status === 'Booked') {

                badgeClass = 'bg-primary';

                actionButton = `
                    <span class="text-muted small">
                        <i class="mdi mdi-lock-outline me-1"></i>
                        Reserved
                    </span>
                `;

            } else if (slot.status === 'Unavailable') {

                badgeClass = 'bg-secondary';

                actionButton = `
                    <button type="button"
                            class="btn btn-sm btn-outline-success btn-slot-status"
                            data-id="${escapeHtml(slot.slot_id)}"
                            data-status="Available">
                        <i class="mdi mdi-calendar-check-outline me-1"></i>
                        Restore
                    </button>
                `;
            }

            var date = new Date(slot.appointment_date + 'T00:00:00');

            var formattedDate = date.toLocaleDateString('en-US', {
                month: 'short',
                day: '2-digit',
                year: 'numeric'
            });

            html += `
                <tr>
                    <td>${escapeHtml(formattedDate)}</td>
                    <td>${escapeHtml(slot.start_time)}</td>
                    <td>${escapeHtml(slot.end_time)}</td>
                    <td>${escapeHtml(slot.duration)} minutes</td>
                    <td>
                        <span class="badge ${badgeClass}">
                            ${escapeHtml(slot.status)}
                        </span>
                    </td>
                    <td class="text-center">
                        ${actionButton}
                    </td>
                </tr>
            `;
        });

        tbody.html(html);

        $('#slots-count').text(
            'Showing ' + slots.length + ' of ' + response.total + ' slots'
        );

    });
}


/*
|--------------------------------------------------------------------------
| Filter Slots
|--------------------------------------------------------------------------
*/

$('#filter-slots').on('click', function() {

    var start = $('#filter-start-date').val();
    var end = $('#filter-end-date').val();

    if ((start && !end) || (!start && end)) {
        main.msg('Please select both start date and end date.', 'error');
        return;
    }

    if (start && end && end < start) {
        main.msg('End date must not be earlier than start date.', 'error');
        return;
    }

    loadGeneratedSlots();
});

/*
|--------------------------------------------------------------------------
| Clear Filters
|--------------------------------------------------------------------------
*/

$('#clear-slot-filters').on('click', function() {

    $('#filter-start-date').val('');
    $('#filter-end-date').val('');
    $('#filter-slot-status').val('');

    loadGeneratedSlots();

});

/*
|--------------------------------------------------------------------------
| Refresh Slots
|--------------------------------------------------------------------------
*/

$('#refresh-slots').on('click', function() {
    loadGeneratedSlots();
});

/*
|--------------------------------------------------------------------------
| Block / Restore Appointment Slot
|--------------------------------------------------------------------------
*/

$(document).on('click', '.btn-slot-status', function() {

    var button = $(this);

    var slotId = button.data('id');
    var newStatus = button.data('status');

    var isBlocking = newStatus === 'Unavailable';

    var title = isBlocking
        ? 'Are you sure you want to block this appointment slot?'
        : 'Are you sure you want to restore this appointment slot?';

    var successMessage = isBlocking
        ? 'Appointment slot successfully blocked.'
        : 'Appointment slot successfully restored.';

    main.confirmation(title, function() {

        button.prop('disabled', true);

        ajaxRequest('updateSlotStatus', {
            slot_id: slotId,
            status: newStatus
        }, function(response) {

            if (response.success) {

                main.msg(
                    response.msg || successMessage,
                    'success'
                );

                // Refresh generated slots table.
                loadGeneratedSlots();

                // Refresh summary cards.
                loadSlotSummary();

            } else {

                main.msg(
                    response.msg || 'Unable to update appointment slot.',
                    'error'
                );

                button.prop('disabled', false);
            }

        });

    });

});


    /*
    |--------------------------------------------------------------------------
    | Initialize
    |--------------------------------------------------------------------------
    */

    createPreviewContainer();
    loadScheduleInfo();
    loadSlotSummary();
    loadGeneratedSlots();


    
});
