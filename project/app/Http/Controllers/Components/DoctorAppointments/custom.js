
$(document).ready(function () {

    var calendar = null;
    var currentAppointmentId = null;
    var currentAppointmentStatus = null;
    var modalElement = document.getElementById('appointment-details-modal');

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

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

    function showAppointmentModal() {

        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        } else {
            $('#appointment-details-modal').modal('show');
        }
    }

    function hideAppointmentModal() {

        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalElement).hide();
        } else {
            $('#appointment-details-modal').modal('hide');
        }
    }

    function formatDate(date) {

        if (!date) return '-';

        var parsed = new Date(date + 'T00:00:00');

        return parsed.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SUMMARY CARDS
    |--------------------------------------------------------------------------
    */

    function loadSummary() {

        ajaxRequest('getSummary', {}, function (response) {

            if (!response.success) {
                return;
            }

            var data = response.data;

            $('#count-pending').text(data.pending);
            $('#count-confirmed').text(data.confirmed);
            $('#count-completed').text(data.completed);
            $('#count-cancelled').text(data.cancelled);

        });
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENT DETAILS
    |--------------------------------------------------------------------------
    */

    function loadAppointmentDetails(appointmentId) {

        currentAppointmentId = appointmentId;

        $('#appointment-actions').empty();

        $('#modal-appointment-number').text('Loading appointment...');
        $('#modal-appointment-status').text('Loading...');

        showAppointmentModal();

        ajaxRequest('getAppointmentDetails', {
            appointment_id: appointmentId
        }, function (response) {

            if (!response.success) {
                hideAppointmentModal();

                main.msg(
                    response.msg || 'Unable to load appointment details.',
                    'error'
                );

                return;
            }

            var data = response.data;

            currentAppointmentId = data.appointment_id;
            currentAppointmentStatus = data.status;

            $('#modal-appointment-number').text(
                data.appointment_number || '-'
            );

            $('#modal-appointment-status')
                .text(data.status)
                .removeClass(
                    'bg-warning bg-success bg-primary bg-danger bg-secondary bg-dark'
                )
                .addClass(getStatusBadge(data.status));

            $('#modal-appointment-date').text(
                formatDate(data.appointment_date)
            );

            $('#modal-appointment-time').text(
                data.start_time + ' - ' + data.end_time
            );

            $('#modal-appointment-reason').text(
                data.reason || 'Not provided'
            );

            $('#modal-parent-name').text(
                data.parent_name || '-'
            );

            $('#modal-parent-email').text(
                data.parent_email || '-'
            );

            $('#modal-child-name').text(
                data.child_name || '-'
            );

            $('#modal-child-age').text(
                data.age != null ? data.age + ' years old' : '-'
            );

            $('#modal-child-dob').text(
                formatDate(data.date_of_birth)
            );

            $('#modal-child-sex').text(
                data.sex || '-'
            );

            $('#modal-child-blood').text(
                data.blood_type || '-'
            );

            $('#modal-child-allergies').text(
                data.allergies || 'None recorded'
            );

            $('#modal-child-medical-history').text(
                data.medical_history || 'None recorded'
            );

            $('#modal-doctor-remarks').val(
                data.remarks || ''
            );

            renderAppointmentActions(data.status);

        });
    }

    function getStatusBadge(status) {

        var badges = {
            'Pending': 'bg-warning',
            'Confirmed': 'bg-success',
            'Completed': 'bg-primary',
            'Cancelled': 'bg-danger',
            'Rejected': 'bg-secondary',
            'No Show': 'bg-dark'
        };

        return badges[status] || 'bg-secondary';
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENT ACTION BUTTONS
    |--------------------------------------------------------------------------
    */

    function renderAppointmentActions(status) {

        var html = '';

        if (status === 'Pending') {

            html += `
                <button type="button"
                        class="btn btn-success btn-update-appointment"
                        data-status="Confirmed">
                    <i class="mdi mdi-check me-1"></i>
                    Confirm
                </button>

                <button type="button"
                        class="btn btn-danger btn-update-appointment"
                        data-status="Rejected">
                    <i class="mdi mdi-close me-1"></i>
                    Reject
                </button>
            `;

        } else if (status === 'Confirmed') {

            html += `
                <button type="button"
                        class="btn btn-primary btn-update-appointment"
                        data-status="Completed">
                    <i class="mdi mdi-check-circle-outline me-1"></i>
                    Complete
                </button>

                <button type="button"
                        class="btn btn-danger btn-update-appointment"
                        data-status="Cancelled">
                    <i class="mdi mdi-calendar-remove me-1"></i>
                    Cancel
                </button>

                <button type="button"
                        class="btn btn-dark btn-update-appointment"
                        data-status="No Show">
                    <i class="mdi mdi-account-off-outline me-1"></i>
                    No Show
                </button>
            `;

        }

        $('#appointment-actions').html(html);

    }

    /*
    |--------------------------------------------------------------------------
    | FULLCALENDAR
    |--------------------------------------------------------------------------
    */

    function initializeCalendar() {

        var calendarElement = document.getElementById(
            'appointments-calendar'
        );

        calendar = new FullCalendar.Calendar(calendarElement, {

            plugins: [
                'bootstrap',
                'interaction',
                'dayGrid',
                'timeGrid',
                'list'
            ],

            themeSystem: 'bootstrap',

            defaultView: 'dayGridMonth',

            height: 'auto',

            editable: false,
            selectable: false,

            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },

            buttonText: {
                today: 'Today',
                month: 'Month',
                week: 'Week',
                day: 'Day',
                list: 'List'
            },

            events: function (fetchInfo, successCallback, failureCallback) {

                var filterStart = $('#appointment-start-date').val();
                var filterEnd = $('#appointment-end-date').val();

                var start = filterStart || fetchInfo.startStr.substring(0, 10);
                var end = filterEnd;

                if (!end) {
                    var calendarEnd = new Date(fetchInfo.endStr);
                    calendarEnd.setDate(calendarEnd.getDate() - 1);

                    end = calendarEnd.toISOString().substring(0, 10);
                }
                var status = $('#appointment-status-filter').val();

                ajaxRequest('getAppointments', {
                    start_date: start,
                    end_date: end,
                    status: status
                }, function (response) {

                    if (response.success) {
                        successCallback(response.data || []);
                    } else {
                        failureCallback();
                        main.msg(
                            response.msg || 'Unable to load appointments.',
                            'error'
                        );
                    }

                });
            },

            eventClick: function (info) {

                info.jsEvent.preventDefault();

                loadAppointmentDetails(info.event.id);

            },

            eventTimeFormat: {
                hour: 'numeric',
                minute: '2-digit',
                meridiem: 'short'
            },

            eventLimit: true,

            loading: function (isLoading) {

                if (isLoading) {
                    $('#refresh-appointments').prop('disabled', true);
                } else {
                    $('#refresh-appointments').prop('disabled', false);
                }

            }

        });

        calendar.render();

    }

    /*
    |--------------------------------------------------------------------------
    | FILTER APPOINTMENTS
    |--------------------------------------------------------------------------
    */

    $('#filter-appointments').on('click', function () {

        var start = $('#appointment-start-date').val();
        var end = $('#appointment-end-date').val();

        if ((start && !end) || (!start && end)) {
            main.msg(
                'Please select both start date and end date.',
                'error'
            );
            return;
        }

        if (start && end && end < start) {
            main.msg(
                'End date must not be earlier than start date.',
                'error'
            );
            return;
        }

        calendar.refetchEvents();

    });

    $('#clear-appointment-filters').on('click', function () {

        $('#appointment-start-date').val('');
        $('#appointment-end-date').val('');
        $('#appointment-status-filter').val('');

        calendar.refetchEvents();

    });

    $('#refresh-appointments').on('click', function () {

        calendar.refetchEvents();
        loadSummary();

    });

    /*
    |--------------------------------------------------------------------------
    | UPDATE APPOINTMENT STATUS
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.btn-update-appointment', function () {

        var button = $(this);

        var newStatus = button.data('status');

        var appointmentId = currentAppointmentId;

        var remarks = $('#modal-doctor-remarks').val().trim();

        var messages = {
            'Confirmed': 'Are you sure you want to confirm this appointment?',
            'Rejected': 'Are you sure you want to reject this appointment?',
            'Completed': 'Mark this appointment as completed?',
            'Cancelled': 'Are you sure you want to cancel this appointment?',
            'No Show': 'Mark this patient as No Show?'
        };

        main.confirmation(
            messages[newStatus],
            function () {

                button.prop('disabled', true);

                ajaxRequest('updateAppointmentStatus', {
                    appointment_id: appointmentId,
                    status: newStatus,
                    remarks: remarks
                }, function (response) {

                    if (response.success) {

                        main.msg(
                            response.msg || 'Appointment successfully updated.',
                            'success'
                        );

                        hideAppointmentModal();

                        calendar.refetchEvents();

                        loadSummary();

                    } else {

                        main.msg(
                            response.msg || 'Unable to update appointment.',
                            'error'
                        );

                        button.prop('disabled', false);

                    }

                });

            }
        );

    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    initializeCalendar();
    loadSummary();

});
