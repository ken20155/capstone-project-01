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

    $('#referral-search').on('keyup', function () {
        var term = $(this).val().toLowerCase();
        $('#referral-table tbody tr.referral-row').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(term) !== -1);
        });
    });
    $('#referral-modal').on('hidden.bs.modal', resetForm);
});
