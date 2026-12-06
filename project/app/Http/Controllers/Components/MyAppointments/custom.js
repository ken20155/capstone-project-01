
$(document).ready(function () {

    var appointmentModal = null;
    var currentAppointmentId = null;
    var currentAppointmentStatus = null;

    var modalElement = document.getElementById('appointmentModal');

    if (window.bootstrap && bootstrap.Modal && modalElement) {
        appointmentModal = bootstrap.Modal.getOrCreateInstance(modalElement);
    }

    // ==========================================
    // HELPERS
    // ==========================================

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
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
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
            $('#appointmentModal').modal('show');
        }
    }

    function hideAppointmentModal() {

        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalElement).hide();
        } else {
            $('#appointmentModal').modal('hide');
        }
    }

    function fullName(first, middle, last) {

        return [first, middle, last]
            .filter(function (value) {
                return value && String(value).trim() !== '';
            })
            .join(' ');
    }

    function formatDate(date) {

        if (!date) return '-';

        var parsed = new Date(date + 'T00:00:00');

        return parsed.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatTime(time) {

        if (!time) return '-';

        var parts = String(time).split(':');

        var hours = Number(parts[0]);
        var minutes = parts[1] || '00';

        var suffix = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12;
        hours = hours ? hours : 12;

        return hours + ':' + minutes + ' ' + suffix;
    }

    function calculateAge(dateOfBirth) {

        if (!dateOfBirth) return 'Age not specified';

        var birthDate = new Date(dateOfBirth + 'T00:00:00');
        var today = new Date();

        var age = today.getFullYear() - birthDate.getFullYear();

        var monthDifference = today.getMonth() - birthDate.getMonth();

        if (
            monthDifference < 0 ||
            (monthDifference === 0 && today.getDate() < birthDate.getDate())
        ) {
            age--;
        }

        return age + (age === 1 ? ' year old' : ' years old');
    }

    function getStatusBadge(status) {

        var badges = {
            'Pending': 'bg-warning text-dark',
            'Confirmed': 'bg-success',
            'Completed': 'bg-primary',
            'Cancelled': 'bg-secondary',
            'Rejected': 'bg-danger',
            'No Show': 'bg-dark'
        };

        return badges[status] || 'bg-secondary';
    }

    function statusBadge(status) {

        return `
            <span class="badge ${getStatusBadge(status)}">
                ${escapeHtml(status || 'Unknown')}
            </span>
        `;
    }

    // ==========================================
    // LOAD APPOINTMENTS
    // ==========================================

    function loadAppointments() {

        $('#appointments-table-body').html(`
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary"></div>
                    <span class="ms-2">Loading appointments...</span>
                </td>
            </tr>
        `);

        ajaxRequest('getAppointments', {}, function (response) {

            if (!response.success) {

                showTableMessage(
                    response.msg || 'Unable to load appointments.'
                );

                return;
            }

            renderAppointments(response.data || []);

            applyFilter(
                $('.filter-btn.active').data('filter') || 'all'
            );

        });
    }

    function renderAppointments(appointments) {

        var html = '';

        if (!appointments.length) {
            showTableMessage('You do not have any appointments yet.');
            return;
        }

        appointments.forEach(function (appointment) {

            var childName = fullName(
                appointment.child_first_name,
                appointment.child_middle_name,
                appointment.child_last_name
            );

            var doctorName = fullName(
                appointment.doctor_first_name,
                appointment.doctor_middle_name,
                appointment.doctor_last_name
            );

            html += `
                <tr data-status="${escapeHtml(appointment.status)}">

                    <td>
                        <div class="fw-semibold">
                            ${escapeHtml(appointment.appointment_number)}
                        </div>
                        <small class="text-muted">Appointment</small>
                    </td>

                    <td>
                        ${escapeHtml(childName)}
                    </td>

                    <td>
                        <div>${escapeHtml(doctorName)}</div>
                        <small class="text-muted">
                            ${escapeHtml(appointment.specialization || 'General')}
                        </small>
                    </td>

                    <td>
                        <div>${formatDate(appointment.appointment_date)}</div>
                        <small class="text-muted">
                            ${formatTime(appointment.start_time)}
                            -
                            ${formatTime(appointment.end_time)}
                        </small>
                    </td>

                    <td>
                        ${statusBadge(appointment.status)}
                    </td>

                    <td class="text-end">
                        <button type="button"
                            class="btn btn-sm btn-light view-appointment"
                            data-id="${Number(appointment.appointment_id)}">

                            <i class="mdi mdi-eye-outline me-1"></i>
                            View

                        </button>
                    </td>

                </tr>
            `;
        });

        $('#appointments-table-body').html(html);
    }

    function showTableMessage(message) {

        $('#appointments-table-body').html(`
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    ${escapeHtml(message)}
                </td>
            </tr>
        `);
    }

    // ==========================================
    // FILTER APPOINTMENTS
    // ==========================================

    $(document).on('click', '.filter-btn', function () {

        $('.filter-btn')
            .removeClass('btn-primary active')
            .addClass('btn-light');

        $(this)
            .removeClass('btn-light')
            .addClass('btn-primary active');

        applyFilter($(this).data('filter'));
    });

    function applyFilter(filter) {

        $('#appointments-table-body tr[data-status]').each(function () {

            var status = $(this).data('status');

            if (filter === 'all' || status === filter) {
                $(this).show();
            } else {
                $(this).hide();
            }

        });
    }

    // ==========================================
    // APPOINTMENT DETAILS
    // ==========================================

    $(document).on('click', '.view-appointment', function () {

        var appointmentId = Number($(this).data('id'));

        if (!appointmentId) return;

        currentAppointmentId = appointmentId;
        currentAppointmentStatus = null;

        $('#appointment-detail-number').text('Loading appointment...');
        $('#appointment-detail-status').html('');

        $('#appointment-detail-patient').text('Loading...');
        $('#appointment-detail-age-gender').text('');

        $('#appointment-detail-doctor').text('Loading...');
        $('#appointment-detail-specialization').text('Loading...');

        $('#appointment-detail-date').text('Loading...');
        $('#appointment-detail-time').text('Loading...');

        $('#appointment-detail-reason').text('Loading...');
        $('#appointment-detail-remarks').text('Loading...');

        $('#appointment-cancel-btn').hide();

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

            var childName = fullName(
                data.child_first_name,
                data.child_middle_name,
                data.child_last_name
            );

            var doctorName = fullName(
                data.doctor_first_name,
                data.doctor_middle_name,
                data.doctor_last_name
            );

            $('#appointment-detail-number').text(
                data.appointment_number || '-'
            );

            $('#appointment-detail-status').html(
                statusBadge(data.status)
            );

            $('#appointment-detail-patient').text(
                childName || '-'
            );

            $('#appointment-detail-age-gender').text(
                calculateAge(data.date_of_birth) +
                ' · ' +
                (data.sex || 'Not specified')
            );

            $('#appointment-detail-doctor').text(
                doctorName || '-'
            );

            $('#appointment-detail-specialization').text(
                data.specialization || 'General'
            );

            $('#appointment-detail-date').text(
                formatDate(data.appointment_date)
            );

            $('#appointment-detail-time').text(
                formatTime(data.start_time) +
                ' - ' +
                formatTime(data.end_time)
            );

            $('#appointment-detail-reason').text(
                data.reason || 'Not provided'
            );

            $('#appointment-detail-remarks').text(
                data.remarks || 'No remarks.'
            );

            // Show cancellation button only when allowed.
            if (data.can_cancel) {
                $('#appointment-cancel-btn').show();
            } else {
                $('#appointment-cancel-btn').hide();
            }

        });

    });

    // ==========================================
    // CANCEL APPOINTMENT
    // ==========================================

    $('#appointment-cancel-btn').on('click', function () {

        if (!currentAppointmentId) return;

        var appointmentId = currentAppointmentId;

        main.confirmation(
            'Are you sure you want to cancel this appointment?',
            function () {

                var button = $('#appointment-cancel-btn');

                button.prop('disabled', true);

                ajaxRequest('cancelAppointment', {
                    appointment_id: appointmentId

                }, function (response) {

                    if (response.success) {

                        main.msg(
                            response.msg || 'Appointment successfully cancelled.',
                            'success'
                        );

                        currentAppointmentId = null;
                        currentAppointmentStatus = null;

                        hideAppointmentModal();

                        loadAppointments();

                    } else {

                        main.msg(
                            response.msg || 'Unable to cancel appointment.',
                            'error'
                        );

                        button.prop('disabled', false);

                    }

                }).always(function () {
                    button.prop('disabled', false);
                });

            }
        );

    });

    // ==========================================
    // INITIALIZE
    // ==========================================

    loadAppointments();

});
