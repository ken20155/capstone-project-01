(function ($) {
    'use strict';
    const root = '#appointment-monitoring-content';
    const esc = v => $('<div>').text(v == null ? '' : String(v)).html();
    function loadAppointments() {
        const data = {date_from:$('#appt-date-from').val(),date_to:$('#appt-date-to').val(),status:$('#appt-status').val(),doctor_id:$('#appt-doctor').val()};
        const req = main.form_ajax(getRunURL('get-appointments'), $.param(data), 'GET', function () { if (main.block_ui) main.block_ui(); });
        req.done(function (res) {
            if (!res || !res.success) { $(root).html('<div class="alert alert-danger">Unable to load appointments.</div>'); return; }
            const $doctor = $('#appt-doctor'), selected = $doctor.val();
            if ($doctor.children().length <= 1) (res.doctors || []).forEach(d => $doctor.append(`<option value="${esc(d.user_id)}">${esc(d.fullname)}</option>`));
            if (selected) $doctor.val(selected);
            const p = res.appointments || {}, rows = p.data || [];
            let html = `<div class="card border-0 shadow-sm"><div class="card-header bg-white d-flex justify-content-between"><h5 class="mb-0">Appointment Schedule</h5><span class="text-muted small">${p.total || 0} record(s)</span></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Appointment No.</th><th>Date</th><th>Time</th><th>Patient</th><th>Parent</th><th>Doctor</th><th>Appointment Status</th><th>Queue Status</th></tr></thead><tbody>`;
            if (!rows.length) html += '<tr><td colspan="8" class="text-center text-muted py-4">No appointments match your filters.</td></tr>';
            rows.forEach(r => html += `<tr><td class="fw-semibold">${esc(r.appointment_number)}</td><td>${esc(r.appointment_date)}</td><td>${esc(r.start_time)} - ${esc(r.end_time)}</td><td>${esc((r.child_first_name||'')+' '+(r.child_last_name||''))}</td><td>${esc(r.parent_name)}</td><td>${esc(r.doctor_name)}</td><td><span class="badge bg-light text-dark">${esc(r.status)}</span></td><td>${r.queue_status ? `<span class="badge bg-info-subtle text-info">${esc(r.queue_status)}</span>` : '—'}</td></tr>`);
            html += '</tbody></table></div>';
            if (p.last_page > 1) html += `<div class="card-footer bg-white small text-muted">Page ${p.current_page} of ${p.last_page} · Showing ${p.from || 0}-${p.to || 0} of ${p.total}</div>`;
            html += '</div>'; $(root).html(html);
        }).fail(() => $(root).html('<div class="alert alert-danger">Request failed while loading appointments.</div>'))
          .always(() => { if ($.unblockUI) $.unblockUI(); });
    }
    $(document).ready(function () { loadAppointments(); $('#btn-filter-appointments,#btn-refresh-appointments').on('click',loadAppointments); });
})(jQuery);
