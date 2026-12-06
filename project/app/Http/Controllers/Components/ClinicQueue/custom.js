$(document).ready(function () {
    function formatTime(time) {
        if (!time) return '';

        var parts = String(time).split(':');
        var hours = parseInt(parts[0], 10);
        var minutes = parts[1] || '00';

        if (isNaN(hours)) return time;

        var period = hours >= 12 ? 'PM' : 'AM';
        var formattedHours = hours % 12 || 12;

        return formattedHours + ':' + minutes + ' ' + period;
    }
    function formatDateTime(dateTime) {
        if (!dateTime) return '—';

        var date = new Date(String(dateTime).replace(' ', 'T'));

        if (isNaN(date.getTime())) return esc(dateTime);

        return date.toLocaleString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }
    if (!window.clinicQueuePage) return;
    
    function esc(value) { return $('<div>').text(value == null ? '' : String(value)).html(); }

    function postAction(method, payload) {
        var request = main.form_ajax(getRunURL(method), $.param(payload), 'POST', function () { main.block_ui(); });
        request.done(function (response) {
            if (response && response.success) {
                main.msg(response.msg || 'Successfully updated.', 'success');
                loadEligibleAppointments();
                loadQueue();
            } else {
                main.msg((response && response.msg) || 'Unable to process request.', 'error');
            }
        });
        request.fail(function () { main.msg('Something went wrong. Please try again.', 'error'); });
        request.always(function () { $.unblockUI(); });
    }

    function loadEligibleAppointments() {
        var request = main.form_ajax(getRunURL('getEligibleAppointments'), '', 'POST', function () {
            $('#eligible-appointments-body').html('<tr><td colspan="6" class="text-center py-4">Loading...</td></tr>');
        });
        request.done(function (response) {
            var rows = response && response.data ? response.data.appointments : [];
            if (!response || !response.success || !rows || !rows.length) {
                $('#eligible-appointments-body').html('<tr><td colspan="6" class="text-center text-muted py-4">No confirmed appointments available for check-in today.</td></tr>');
                return;
            }
            var html = '';
            rows.forEach(function (row) {
                var patient = [row.first_name, row.middle_name, row.last_name].filter(Boolean).join(' ');
                html += '<tr><td><strong>' + esc(row.appointment_number) + '</strong></td><td>' + esc(patient) + '</td><td>' + esc(row.parent_name || '—') + '</td><td>' + esc(row.doctor_name || '—') + '</td><td>' + esc(formatTime(row.start_time)) + ' - ' + esc(formatTime(row.end_time)) +  '</td><td class="text-end"><button class="btn btn-sm btn-primary btn-check-in" data-id="' + Number(row.appointment_id) + '">Check In</button></td></tr>';
            });
            $('#eligible-appointments-body').html(html);
        });
        request.fail(function () { $('#eligible-appointments-body').html('<tr><td colspan="6" class="text-center text-danger py-4">Unable to load appointments.</td></tr>'); });
    }

    function badge(status) {
        var colors = {'Waiting':'bg-primary','Pending':'bg-info text-dark','Skipped':'bg-warning text-dark','In Consultation':'bg-success','Completed':'bg-secondary','Cancelled':'bg-danger'};
        return '<span class="badge ' + (colors[status] || 'bg-light text-dark') + '">' + esc(status) + '</span>';
    }

    function loadQueue() {
        var request = main.form_ajax(getRunURL('getQueue'), '', 'POST', function () {
            $('#clinic-queue-body').html('<tr><td colspan="7" class="text-center py-4">Loading queue...</td></tr>');
        });
        request.done(function (response) {
            var data = response && response.data ? response.data : {};
            var rows = data.queue || [];
            $('#queue-date-label').text(data.queue_date || '');
            var counts = {'Waiting':0,'Pending':0,'Skipped':0,'In Consultation':0,'Completed':0};
            rows.forEach(function (row) { if (counts[row.status] !== undefined) counts[row.status]++; });
            $('#queue-count-waiting').text(counts.Waiting + counts.Pending);
            $('#queue-count-consulting').text(counts['In Consultation']);
            $('#queue-count-skipped').text(counts.Skipped);
            $('#queue-count-completed').text(counts.Completed);
            if (!response || !response.success || !rows.length) {
                $('#clinic-queue-body').html('<tr><td colspan="7" class="text-center text-muted py-4">No patients have been checked in today.</td></tr>');
                return;
            }
            var html = '';
            rows.forEach(function (row) {
                var patient = [row.first_name, row.middle_name, row.last_name].filter(Boolean).join(' ');
                var actions = '';
                if (['Waiting','Pending'].indexOf(row.status) !== -1) {
                    actions += '<button class="btn btn-sm btn-success me-1 btn-queue-action" data-action="call" data-id="' + Number(row.queue_id) + '">Call</button>';
                    actions += '<button class="btn btn-sm btn-warning me-1 btn-queue-action" data-action="skip" data-id="' + Number(row.queue_id) + '">Skip</button>';
                    actions += '<button class="btn btn-sm btn-outline-danger btn-queue-action" data-action="cancel" data-id="' + Number(row.queue_id) + '">Cancel</button>';
                } else if (row.status === 'Skipped') {
                    actions += '<button class="btn btn-sm btn-outline-primary btn-queue-action" data-action="requeue" data-id="' + Number(row.queue_id) + '">Return to Queue</button>';
                    actions += '<button class="btn btn-sm btn-outline-danger ms-1 btn-queue-action" data-action="cancel" data-id="' + Number(row.queue_id) + '">Cancel</button>';
                } else { actions = '<span class="text-muted small">—</span>'; }
                html += '<tr><td><strong>' + esc(row.appointment_number) + '</strong><div class="small text-muted">Order #' + Number(row.queue_order) + '</div></td><td>' + esc(patient) + '</td><td>' + esc(row.doctor_name || '—') + '</td><td>' + esc(formatTime(row.start_time)) + '</td><td>' + formatDateTime(row.checked_in_at) + '</td><td>' + badge(row.status) + '</td><td class="text-end text-nowrap">' + actions + '</td></tr>';
            });
            $('#clinic-queue-body').html(html);
        });
        request.fail(function () { $('#clinic-queue-body').html('<tr><td colspan="7" class="text-center text-danger py-4">Unable to load queue.</td></tr>'); });
    }

    $(document).on('click', '.btn-check-in', function () {
        postAction('checkIn', {appointment_id: $(this).data('id')});
    });

    $(document).on('click', '.btn-queue-action', function () {
        var action = $(this).data('action');
        var messages = {
            call: 'Call this patient and mark the queue as In Consultation?',
            skip: 'Skip this patient for now?',
            requeue: 'Return this patient to the end of the queue?',
            cancel: 'Cancel this queue entry? This will not delete the appointment.'
        };
        main.confirmation(messages[action], function () {
            postAction('updateQueueStatus', {queue_id: $(this).data('id'), action: action});
        }.bind(this));
    });

    $('#btn-refresh-queue, #btn-refresh-eligible').on('click', function () { loadEligibleAppointments(); loadQueue(); });
    loadEligibleAppointments();
    loadQueue();
        // Auto-refresh queue every 3 minutes
    setInterval(function () {
        loadEligibleAppointments();
        loadQueue();
    }, 180000);
});
