
$(document).ready(function () {

    let currentChildId = 0;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function displayValue(value) {
        return value && String(value).trim() !== ''
            ? escapeHtml(value)
            : 'Not recorded';
    }

    function formatDate(value) {
        if (!value) return 'Not recorded';

        const date = new Date(value.replace(' ', 'T'));

        if (isNaN(date.getTime())) {
            return escapeHtml(value);
        }

        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    function formatDateTime(value) {
        if (!value) return 'Not recorded';

        const date = new Date(value.replace(' ', 'T'));

        if (isNaN(date.getTime())) {
            return escapeHtml(value);
        }

        return date.toLocaleString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function renderEmpty(message) {
        return `
            <div class="text-center text-muted py-4">
                <i class="mdi mdi-file-document-outline"
                   style="font-size:35px;"></i>
                <p class="mb-0 mt-2">${escapeHtml(message)}</p>
            </div>
        `;
    }

    function renderConsultations(consultations) {

        if (!consultations || !consultations.length) {
            return renderEmpty('No completed consultations found.');
        }

        let html = '';

        consultations.forEach(function (item) {

            let diagnoses = '';

            (item.diagnoses || []).forEach(function (diagnosis) {
                diagnoses += `
                    <li>
                        <strong>${displayValue(diagnosis.diagnosis_name)}</strong>
                        ${diagnosis.diagnosis_type
                            ? `<span class="text-muted">(${escapeHtml(diagnosis.diagnosis_type)})</span>`
                            : ''}
                        ${diagnosis.remarks
                            ? `<div class="small text-muted">${escapeHtml(diagnosis.remarks)}</div>`
                            : ''}
                    </li>
                `;
            });

            let services = '';

            (item.services || []).forEach(function (service) {
                services += `
                    <tr>
                        <td>${displayValue(service.service_name)}</td>
                        <td>${displayValue(service.quantity)}</td>
                        <td>₱${Number(service.total_amount || 0).toLocaleString('en-PH', {
                            minimumFractionDigits: 2
                        })}</td>
                        <td>${displayValue(service.status)}</td>
                    </tr>
                `;
            });

            html += `
                <div class="record-entry">

                    <div class="d-flex justify-content-between flex-wrap">
                        <div>
                            <h6>Consultation</h6>
                            <small class="text-muted">
                                ${formatDateTime(item.consultation_date)}
                            </small>
                        </div>

                        <span class="badge bg-success align-self-start">
                            Completed
                        </span>
                    </div>

                    <hr>

                    <p class="mb-2">
                        <strong>Doctor:</strong>
                        ${displayValue(item.doctor_name)}
                    </p>

                    <p class="mb-2">
                        <strong>Chief Complaint:</strong><br>
                        ${displayValue(item.chief_complaint)}
                    </p>

                    <p class="mb-2">
                        <strong>Clinical Notes:</strong><br>
                        ${displayValue(item.clinical_notes)}
                    </p>

                    <p class="mb-2">
                        <strong>Assessment:</strong><br>
                        ${displayValue(item.assessment)}
                    </p>

                    <p class="mb-2">
                        <strong>Treatment Plan:</strong><br>
                        ${displayValue(item.treatment_plan)}
                    </p>

                    <p class="mb-2">
                        <strong>Recommendations:</strong><br>
                        ${displayValue(item.recommendations)}
                    </p>

                    <p class="mb-3">
                        <strong>Follow-up Date:</strong>
                        ${formatDate(item.follow_up_date)}
                    </p>

                    <h6 class="mt-3">Diagnoses</h6>

                    ${
                        diagnoses
                            ? `<ul>${diagnoses}</ul>`
                            : '<p class="text-muted">No diagnoses recorded.</p>'
                    }

                    ${
                        services
                            ? `
                                <h6 class="mt-3">Consultation Services</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Service</th>
                                                <th>Qty</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>${services}</tbody>
                                    </table>
                                </div>
                            `
                            : ''
                    }

                </div>
            `;
        });

        return html;
    }

    function renderPrescriptions(consultations) {

        let html = '';

        (consultations || []).forEach(function (consultation) {

            const prescription = consultation.prescription;

            if (!prescription) return;

            let items = '';

            (prescription.items || []).forEach(function (item) {
                items += `
                    <tr>
                        <td>${displayValue(item.medicine_name)}</td>
                        <td>${displayValue(item.dosage)}</td>
                        <td>${displayValue(item.frequency)}</td>
                        <td>${displayValue(item.duration)}</td>
                        <td>${displayValue(item.quantity)}</td>
                        <td>${displayValue(item.instructions)}</td>
                    </tr>
                `;
            });

            html += `
                <div class="record-entry">

                    <div class="d-flex justify-content-between flex-wrap">
                        <h6>Prescription</h6>
                        <small class="text-muted">
                            ${formatDateTime(prescription.prescription_date)}
                        </small>
                    </div>

                    <p class="mb-2">
                        <strong>Doctor:</strong>
                        ${displayValue(consultation.doctor_name)}
                    </p>

                    <p>
                        <strong>General Instructions:</strong><br>
                        ${displayValue(prescription.instructions)}
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Duration</th>
                                    <th>Quantity</th>
                                    <th>Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${
                                    items ||
                                    '<tr><td colspan="6" class="text-center text-muted">No prescription items recorded.</td></tr>'
                                }
                            </tbody>
                        </table>
                    </div>

                </div>
            `;
        });

        return html || renderEmpty('No prescriptions found.');
    }

    function renderReferrals(referrals) {

        if (!referrals || !referrals.length) {
            return renderEmpty('No referrals found.');
        }

        let html = '';

        referrals.forEach(function (item) {

            html += `
                <div class="record-entry">

                    <div class="d-flex justify-content-between flex-wrap">
                        <h6>Referral</h6>
                        <small class="text-muted">
                            ${formatDateTime(item.referral_date)}
                        </small>
                    </div>

                    <hr>

                    <p>
                        <strong>Referred To:</strong><br>
                        ${displayValue(item.referred_to)}
                    </p>

                    <p>
                        <strong>Reason:</strong><br>
                        ${displayValue(item.reason)}
                    </p>

                    <p>
                        <strong>Referring Doctor:</strong><br>
                        ${displayValue(item.referring_doctor)}
                    </p>

                    <p>
                        <strong>Specialization:</strong><br>
                        ${displayValue(item.doctor_specialization)}
                    </p>

                    <p class="mb-0">
                        <strong>Remarks:</strong><br>
                        ${displayValue(item.remarks)}
                    </p>

                </div>
            `;
        });

        return html;
    }

    function renderPatientRecord(data) {

        const patient = data.patient;
        const consultations = data.consultations || [];
        const referrals = data.referrals || [];

        const fullName = [
            patient.first_name,
            patient.middle_name,
            patient.last_name
        ].filter(Boolean).join(' ');

        $('#record-child-name').text(fullName);

        $('#record-child-info').text(
            formatDate(patient.date_of_birth) +
            ' · ' +
            (patient.age ?? '-') +
            ' years old · ' +
            (patient.sex || '-')
        );

        $('#record-child-status').text(patient.status || 'Active');

        $('#record-blood-type').text(patient.blood_type || 'Unknown');
        $('#record-allergies').text(patient.allergies || 'None recorded');
        $('#record-medical-history').text(
            patient.medical_history || 'None recorded'
        );

        $('#record-family-history').text(
            patient.family_medical_history || 'No information recorded.'
        );

        $('#record-current-medications').text(
            patient.current_medications || 'No information recorded.'
        );

        $('#record-additional-notes').text(
            patient.additional_notes || 'No information recorded.'
        );

        $('#record-consultations').html(
            renderConsultations(consultations)
        );

        $('#record-prescriptions').html(
            renderPrescriptions(consultations)
        );

        $('#record-referrals').html(
            renderReferrals(referrals)
        );

        $('#medical-record-details').slideDown(200);

        // Return to the Overview tab whenever another child is selected.
        const overviewTab = document.querySelector(
            '[data-bs-target="#tab-overview"]'
        );

        if (overviewTab && window.bootstrap) {
            bootstrap.Tab.getOrCreateInstance(overviewTab).show();
        }
    }

    // Select child and load medical records.
    $(document).on('click', '.child-record-card', function () {

        const childId = parseInt($(this).data('child-id'), 10);

        if (!childId || childId === currentChildId) {
            return;
        }

        currentChildId = childId;

        $('.child-record-card').removeClass('active');
        $(this).addClass('active');

        $('#medical-record-details').hide();

        main.block_ui();

        const request = main.form_ajax(
            getRunURL('getPatientRecord'),
            {
                child_id: childId
            },
            'POST'
        );

        request.done(function (response) {

            if (!response.success) {

                currentChildId = 0;

                main.msg(
                    response.msg || 'Unable to load medical records.',
                    'error'
                );

                return;
            }

            renderPatientRecord(response.data);

        });

        request.fail(function () {

            currentChildId = 0;

            main.msg(
                'Unable to load medical records. Please try again.',
                'error'
            );

        });

        request.always(function () {
            $.unblockUI();
        });

    });

});
