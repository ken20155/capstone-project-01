$(document).ready(function () {
    var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('referral-modal'));
    var saving = false;

    function request(method, data, callback) {
        var req = main.form_ajax(getRunURL(method), data, 'POST', function () { main.block_ui(); });
        req.done(function (res) { if (callback) callback(res); });
        req.fail(function (xhr) {
            main.msg((xhr.responseJSON && xhr.responseJSON.msg) || 'Something went wrong. Please try again.', 'error');
        });
        req.always(function () { $.unblockUI(); });
        return req;
    }

    function resetForm() {
        $('#referral-form')[0].reset();
        $('#referral-id').val('');
        $('#referral-modal-title').text('Create Referral');
        $('#referral-form').find('input, textarea, select').prop('disabled', false);
        $('#save-referral').show().prop('disabled', false);
        $('#referral-patient-context').text('Select a completed consultation to create a referral.');
    }

    $('#create-referral').on('click', function () { resetForm(); modal.show(); });

    $('#referral-form').on('submit', function (e) {
        e.preventDefault();
        if (saving) return;
        var data = {
            referral_id: $('#referral-id').val(),
            consultation_id: $('#referral-consultation').val(),
            referred_to: $('#referred-to').val().trim(),
            reason: $('#referral-reason').val().trim(),
            referral_date: $('#referral-date').val(),
            remarks: $('#referral-remarks').val().trim()
        };
        if (!data.consultation_id || !data.referred_to || !data.reason || !data.referral_date) {
            main.msg('Please complete all required fields.', 'warning'); return;
        }
        saving = true;
        $('#save-referral').prop('disabled', true);
        request('saveReferral', data, function (res) {
            if (!res.success) { main.msg(res.msg || 'Unable to save referral.', 'error'); return; }
            main.msg(res.msg, 'success');
            modal.hide();
            setTimeout(function () { location.reload(); }, 500);
        }).always(function () { saving = false; $('#save-referral').prop('disabled', false); });
    });

    $(document).on('click', '.btn-view-referral, .btn-edit-referral', function () {
        var id = Number($(this).data('referral-id'));
        var edit = $(this).hasClass('btn-edit-referral');
        if (!id) return;
        resetForm();
        request('getReferral', { referral_id: id }, function (res) {
            if (!res.success) { main.msg(res.msg || 'Unable to load referral.', 'error'); return; }
            var r = res.data.referral;
            var name = [r.first_name, r.middle_name, r.last_name].filter(Boolean).join(' ');
            $('#referral-patient-context').text(name + ' · ' + r.appointment_number + ' · Consultation #' + r.consultation_id);
            $('#referral-modal-title').text(edit ? 'Edit Referral' : 'Referral Details');
            $('#referral-id').val(r.referral_id);
            $('#referral-consultation').val(r.consultation_id).prop('disabled', true);
            $('#referred-to').val(r.referred_to);
            $('#referral-reason').val(r.reason);
            $('#referral-date').val(String(r.referral_date).replace(' ', 'T').substring(0, 16));
            $('#referral-remarks').val(r.remarks || '');
            if (!edit) {
                $('#referral-form').find('input, textarea, select').prop('disabled', true);
                $('#save-referral').hide();
            }
            modal.show();
        });
    });

    $(document).on('click', '.btn-delete-referral', function () {
        var id = Number($(this).data('referral-id'));
        if (!id) return;
        main.confirmation('Are you sure you want to delete this referral? This action cannot be undone.', function () {
            request('deleteReferral', { referral_id: id }, function (res) {
                if (!res.success) { main.msg(res.msg || 'Unable to delete referral.', 'error'); return; }
                main.msg(res.msg, 'success'); location.reload();
            });
        });
    });


    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char];
        });
    }

    function printReferral(r) {
        var patientName = [r.first_name, r.middle_name, r.last_name].filter(Boolean).join(' ');
        var doctorName = r.doctor_name || 'Doctor';
        var printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) {
            main.msg('Please allow pop-ups to print the referral.', 'warning');
            return;
        }

        var html = `<!DOCTYPE html><html><head><title>Referral #${escapeHtml(r.referral_id)}</title>
            <style>
                body{font-family:Arial,sans-serif;color:#222;margin:40px;line-height:1.5}
                .header{text-align:center;border-bottom:2px solid #333;padding-bottom:15px;margin-bottom:25px}
                h1{font-size:22px;margin:0 0 5px}.muted{color:#666;font-size:12px}
                h2{font-size:17px;margin:25px 0 10px}.row{margin:9px 0}.label{font-weight:bold;display:inline-block;min-width:170px}
                .content{white-space:pre-wrap;border:1px solid #ddd;padding:12px;min-height:45px}
                .signature{margin-top:65px;width:280px;border-top:1px solid #333;padding-top:8px;text-align:center}
                @media print{body{margin:20mm}}
            </style></head><body>
            <div class="header"><h1>MEDICAL REFERRAL</h1><div class="muted">CheckUp Connect</div></div>
            <div class="row"><span class="label">Referral No.:</span> ${escapeHtml(r.referral_id)}</div>
            <div class="row"><span class="label">Referral Date:</span> ${escapeHtml(r.referral_date)}</div>
            <h2>Patient Information</h2>
            <div class="row"><span class="label">Patient Name:</span> ${escapeHtml(patientName)}</div>
            <div class="row"><span class="label">Patient ID:</span> #${escapeHtml(r.child_id)}</div>
            <div class="row"><span class="label">Appointment No.:</span> ${escapeHtml(r.appointment_number)}</div>
            <div class="row"><span class="label">Consultation ID:</span> #${escapeHtml(r.consultation_id)}</div>
            <h2>Referral Details</h2>
            <div class="row"><span class="label">Referred To:</span> ${escapeHtml(r.referred_to)}</div>
            <div class="row"><span class="label">Reason for Referral:</span></div>
            <div class="content">${escapeHtml(r.reason)}</div>
            <div class="row" style="margin-top:15px"><span class="label">Additional Remarks:</span></div>
            <div class="content">${escapeHtml(r.remarks || 'None')}</div>
            <div class="signature"><strong>${escapeHtml(doctorName)}</strong><br><span class="muted">Doctor ID: #${escapeHtml(r.doctor_id)}</span><br>Referring Physician</div>
            <script>window.onload=function(){window.print();};<\/script>
            </body></html>`;

        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }

    $(document).on('click', '.btn-print-referral', function () {
        var id = Number($(this).data('referral-id'));
        if (!id) return;
        request('getReferral', { referral_id: id }, function (res) {
            if (!res.success) {
                main.msg(res.msg || 'Unable to load referral for printing.', 'error');
                return;
            }
            printReferral(res.data.referral);
        });
    });

    $('#referral-search').on('keyup', function () {
        var term = $(this).val().toLowerCase();
        $('#referral-table tbody tr.referral-row').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(term) !== -1);
        });
    });
    $('#referral-modal').on('hidden.bs.modal', resetForm);
});
