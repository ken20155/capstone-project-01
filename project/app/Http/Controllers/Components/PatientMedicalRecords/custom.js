
$(document).ready(function () {

    var currentPatient = null;

    function ajaxRequest(method, data, callback) {

        var request = main.form_ajax(
            getRunURL(method),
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
            var message = 'Unable to process the request.';

            if (xhr.responseJSON && xhr.responseJSON.msg) {
                message = xhr.responseJSON.msg;
            }

            main.msg(message, 'error');
        });

        request.always(function () {
            $.unblockUI();
        });

    }

    function setText(selector, value) {
        $(selector).text(
            value !== null && value !== undefined && value !== ''
                ? value
                : 'Not recorded'
        );
    }

    function formatDate(date) {

        if (!date) return 'Not recorded';

        var parts = String(date).substring(0, 10).split('-');

        if (parts.length !== 3) return date;

        var months = [
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];

        return months[Number(parts[1]) - 1]
            + ' ' + Number(parts[2])
            + ', ' + parts[0];
    }

    function formatDateTime(date) {

        if (!date) return 'Not recorded';

        var parsed = new Date(String(date).replace(' ', 'T'));

        if (isNaN(parsed.getTime())) return date;

        return parsed.toLocaleString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function escapeHtml(value) {

        return String(value === null || value === undefined || value === ''
            ? 'Not recorded'
            : value
        ).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function valueBlock(label, value) {
        return `
            <div class="field">
                <div class="field-label">${escapeHtml(label)}</div>
                <div class="field-value">${escapeHtml(value)}</div>
            </div>
        `;
    }

    function section(title, content) {
        return `
            <section class="report-section">
                <h2>${escapeHtml(title)}</h2>
                ${content || '<p class="muted">No records available.</p>'}
            </section>
        `;
    }

    function patientName(patient) {
        return [
            patient.first_name,
            patient.middle_name,
            patient.last_name
        ].filter(Boolean).join(' ');
    }

    function buildPatientProfile(patient) {

        return section('Patient Information', `
            <div class="grid">
                ${valueBlock('Patient Name', patientName(patient))}
                ${valueBlock('Patient ID', '#' + patient.child_id)}
                ${valueBlock('Date of Birth', formatDate(patient.date_of_birth))}
                ${valueBlock('Age', patient.age ? patient.age + ' years old' : '')}
                ${valueBlock('Sex', patient.sex)}
                ${valueBlock('Blood Type', patient.blood_type)}
                ${valueBlock('Parent / Guardian', patient.parent_name)}
                ${valueBlock('Email', patient.parent_email)}
                ${valueBlock('Contact Number', patient.parent_phone)}
                ${valueBlock('Patient Status', patient.patient_status)}
            </div>
        `) + section('Medical Information', `
            ${valueBlock('Allergies', patient.allergies)}
            ${valueBlock('Medical History', patient.medical_history)}
            ${valueBlock('Family Medical History', patient.family_medical_history)}
            ${valueBlock('Current Medications', patient.current_medications)}
            ${valueBlock('Additional Notes', patient.additional_notes)}
        `);
    }

    function buildConsultations(consultations) {

        if (!consultations || !consultations.length) {
            return section('Consultation History', '');
        }

        var html = '';

        consultations.forEach(function (consultation, index) {

            var diagnoses = (consultation.diagnoses || []).map(function (item) {
                return `
                    <li>
                        <strong>${escapeHtml(item.diagnosis_name)}</strong>
                        <span class="muted">
                            ${escapeHtml(item.diagnosis_type || '')}
                        </span>
                        <div>${escapeHtml(item.remarks)}</div>
                    </li>
                `;
            }).join('');

            var services = (consultation.services || []).map(function (item) {
                return `
                    <tr>
                        <td>${escapeHtml(item.service_name)}</td>
                        <td>${escapeHtml(item.quantity)}</td>
                        <td>${escapeHtml(item.status)}</td>
                        <td>${escapeHtml(item.remarks)}</td>
                    </tr>
                `;
            }).join('');

            html += `
                <div class="record-card">
                    <h3>Consultation ${index + 1}</h3>

                    <div class="grid">
                        ${valueBlock('Consultation Date', formatDateTime(consultation.consultation_date))}
                        ${valueBlock('Appointment Number', consultation.appointment_number)}
                        ${valueBlock('Chief Complaint', consultation.chief_complaint)}
                        ${valueBlock('Clinical Notes', consultation.clinical_notes)}
                        ${valueBlock('Assessment', consultation.assessment)}
                        ${valueBlock('Treatment Plan', consultation.treatment_plan)}
                        ${valueBlock('Recommendations', consultation.recommendations)}
                        ${valueBlock('Follow-up Date', formatDate(consultation.follow_up_date))}
                    </div>

                    <h4>Diagnoses</h4>
                    ${diagnoses
                        ? '<ul>' + diagnoses + '</ul>'
                        : '<p class="muted">No diagnoses recorded.</p>'}

                    <h4>Consultation Services</h4>
                    ${services ? `
                        <table>
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>${services}</tbody>
                        </table>
                    ` : '<p class="muted">No services recorded.</p>'}

                    ${buildPrescriptions(consultation.prescriptions || [])}
                </div>
            `;
        });

        return section('Consultation History', html);
    }

    function buildPrescriptions(prescriptions) {

        if (!prescriptions.length) {
            return `
                <h4>Prescriptions</h4>
                <p class="muted">No prescriptions recorded.</p>
            `;
        }

        var html = '<h4>Prescriptions</h4>';

        prescriptions.forEach(function (prescription, index) {

            var items = (prescription.items || []).map(function (item) {
                return `
                    <tr>
                        <td>${escapeHtml(item.medicine_name)}</td>
                        <td>${escapeHtml(item.dosage)}</td>
                        <td>${escapeHtml(item.frequency)}</td>
                        <td>${escapeHtml(item.duration)}</td>
                        <td>${escapeHtml(item.quantity)}</td>
                        <td>${escapeHtml(item.instructions)}</td>
                    </tr>
                `;
            }).join('');

            html += `
                <div class="sub-record">
                    <strong>Prescription ${index + 1}</strong>
                    <p class="muted">
                        Date: ${escapeHtml(formatDateTime(prescription.prescription_date))}
                    </p>

                    <table>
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
                            ${items || '<tr><td colspan="6">No medicine items recorded.</td></tr>'}
                        </tbody>
                    </table>

                    ${valueBlock('Prescription Instructions', prescription.instructions)}
                </div>
            `;
        });

        return html;
    }

    function buildReferrals(referrals) {

        if (!referrals || !referrals.length) {
            return section('Referral History', '');
        }

        var rows = referrals.map(function (referral) {
            return `
                <tr>
                    <td>${escapeHtml(formatDateTime(referral.referral_date))}</td>
                    <td>${escapeHtml(referral.referred_to)}</td>
                    <td>${escapeHtml(referral.reason)}</td>
                    <td>${escapeHtml(referral.remarks)}</td>
                </tr>
            `;
        }).join('');

        return section('Referral History', `
            <table>
                <thead>
                    <tr>
                        <th>Referral Date</th>
                        <th>Referred To</th>
                        <th>Reason</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        `);
    }

    function openPrintWindow(title, content, doctor) {

        var printWindow = window.open('', '_blank');

        if (!printWindow) {
            main.msg(
                'Please allow pop-ups to print the patient record.',
                'error'
            );
            return;
        }

        var doctorName = doctor && doctor.fullname
            ? doctor.fullname
            : 'Not recorded';

        var specialization = doctor && doctor.specialization
            ? doctor.specialization
            : '';

        var credentials = doctor && doctor.credentials
            ? doctor.credentials
            : '';

        printWindow.document.open();

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>${escapeHtml(title)}</title>
                <meta charset="UTF-8">

                <style>
                    * {
                        box-sizing: border-box;
                    }

                    body {
                        font-family: Arial, sans-serif;
                        color: #263248;
                        font-size: 12px;
                        line-height: 1.5;
                        margin: 30px;
                    }

                    h1 {
                        font-size: 22px;
                        margin: 0 0 5px;
                    }

                    h2 {
                        font-size: 15px;
                        border-bottom: 1px solid #cbd5e1;
                        padding-bottom: 7px;
                        margin: 22px 0 12px;
                    }

                    h3 {
                        font-size: 14px;
                        margin: 16px 0 10px;
                    }

                    h4 {
                        font-size: 12px;
                        margin: 14px 0 8px;
                    }

                    .header {
                        border-bottom: 2px solid #263248;
                        padding-bottom: 15px;
                        margin-bottom: 18px;
                    }

                    .muted {
                        color: #64748b;
                    }

                    .grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 10px 20px;
                    }

                    .field {
                        margin-bottom: 9px;
                        break-inside: avoid;
                    }

                    .field-label {
                        color: #64748b;
                        font-size: 10px;
                        text-transform: uppercase;
                        font-weight: bold;
                        margin-bottom: 2px;
                    }

                    .field-value {
                        white-space: pre-wrap;
                        overflow-wrap: anywhere;
                    }

                    .record-card {
                        border: 1px solid #dbe2ea;
                        border-radius: 6px;
                        padding: 12px;
                        margin: 12px 0;
                        break-inside: avoid;
                    }

                    .sub-record {
                        margin: 12px 0;
                        break-inside: avoid;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 8px 0 14px;
                    }

                    th, td {
                        border: 1px solid #dbe2ea;
                        padding: 7px;
                        text-align: left;
                        vertical-align: top;
                    }

                    th {
                        background: #f1f5f9;
                    }

                    .footer {
                        border-top: 1px solid #cbd5e1;
                        margin-top: 30px;
                        padding-top: 10px;
                        font-size: 10px;
                        color: #64748b;
                    }

                    @media print {
                        body {
                            margin: 15mm;
                        }

                        .report-section,
                        .record-card,
                        .sub-record {
                            break-inside: auto;
                        }

                        table, tr, .field {
                            break-inside: avoid;
                        }
                    }
                </style>
            </head>

            <body>
                <div class="header">
                    <h1>CheckUp Connect</h1>
                    <div class="muted">${escapeHtml(title)}</div>
                    <p>
                        <strong>Attending Doctor:</strong>
                        ${escapeHtml(doctorName)}
                        ${escapeHtml(credentials)}
                        <br>
                        <strong>Specialization:</strong>
                        ${escapeHtml(specialization)}
                    </p>
                </div>

                ${content}

                <div class="footer">
                    Generated on ${escapeHtml(new Date().toLocaleString())}.
                    This document contains confidential patient information.
                </div>

                <script>
                    window.onload = function () {
                        window.focus();
                        window.print();
                    };
                <\/script>
            </body>
            </html>
        `);

        printWindow.document.close();
    }

    // Search patients
    $('#patient-search').on('keyup', function () {

        var search = $(this).val().toLowerCase();

        $('#patient-table tbody tr.patient-row').each(function () {
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(search) !== -1
            );
        });

    });

    // View patient record
    $(document).on('click', '.btn-view-record', function () {

        var childId = Number($(this).data('child-id'));

        if (!childId) {
            main.msg('Invalid patient selected.', 'error');
            return;
        }

        var modalElement = document.getElementById(
            'patient-record-modal'
        );

        var modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        currentPatient = null;

        $('#record-name').text('Loading patient...');
        $('#record-subtitle').text('Please wait...');
        $('#record-avatar').text('-');

        modal.show();

        ajaxRequest('getPatientRecord', {
            child_id: childId
        }, function (response) {

            if (!response.success) {
                modal.hide();
                main.msg(
                    response.msg || 'Unable to load patient record.',
                    'error'
                );
                return;
            }

            var patient = response.data;
            currentPatient = patient;

            var fullName = patientName(patient);

            $('#record-name').text(fullName);

            $('#record-avatar').text(
                patient.first_name.charAt(0).toUpperCase()
            );

            $('#record-subtitle').text(
                'Patient ID: #' + patient.child_id
            );

            setText('#record-dob', formatDate(patient.date_of_birth));

            setText(
                '#record-age-gender',
                patient.age + ' years old · ' + patient.sex
            );

            setText('#record-blood', patient.blood_type);
            setText('#record-status', patient.patient_status);
            setText('#record-parent', patient.parent_name);
            setText('#record-email', patient.parent_email);
            setText('#record-phone', patient.parent_phone);
            setText('#record-allergies', patient.allergies);
            setText('#record-history', patient.medical_history);
            setText('#record-family-history', patient.family_medical_history);
            setText('#record-medications', patient.current_medications);
            setText('#record-notes', patient.additional_notes);

        });

    });

    // Individual patient profile print
    $('#btn-print-patient').on('click', function () {

        if (!currentPatient) {
            main.msg('Please open a patient record first.', 'error');
            return;
        }

        openPrintWindow(
            'Patient Medical Record',
            buildPatientProfile(currentPatient),
            null
        );

    });

    // Complete patient record print
    $('#btn-print-all-records').on('click', function () {

        if (!currentPatient || !currentPatient.child_id) {
            main.msg('Please open a patient record first.', 'error');
            return;
        }

        var childId = Number(currentPatient.child_id);

        // Open the window immediately to avoid popup blocking.
        var printWindow = window.open('', '_blank');

        if (!printWindow) {
            main.msg(
                'Please allow pop-ups to print the patient record.',
                'error'
            );
            return;
        }

        printWindow.document.write(
            '<p style="font-family:Arial;padding:30px;">Preparing patient records...</p>'
        );

        ajaxRequest('getPrintablePatientRecord', {
            child_id: childId
        }, function (response) {

            if (!response.success) {
                printWindow.close();

                main.msg(
                    response.msg || 'Unable to generate patient records.',
                    'error'
                );

                return;
            }

            var data = response.data;

            var content = buildPatientProfile(data.patient);

            content += buildConsultations(data.consultations || []);

            content += buildReferrals(data.referrals || []);

            // Replace the temporary window with the print-ready document.
            printWindow.document.open();

            var doctor = data.doctor || {};

            var doctorName = doctor.fullname || 'Not recorded';
            var specialization = doctor.specialization || '';
            var credentials = doctor.credentials || '';

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Complete Patient Medical Records</title>
                    <meta charset="UTF-8">
                    <style>
                        * { box-sizing: border-box; }
                        body {
                            font-family: Arial, sans-serif;
                            color: #263248;
                            font-size: 12px;
                            line-height: 1.5;
                            margin: 30px;
                        }
                        h1 { font-size: 22px; margin: 0 0 5px; }
                        h2 {
                            font-size: 15px;
                            border-bottom: 1px solid #cbd5e1;
                            padding-bottom: 7px;
                            margin: 22px 0 12px;
                        }
                        h3 { font-size: 14px; margin: 16px 0 10px; }
                        h4 { font-size: 12px; margin: 14px 0 8px; }
                        .header {
                            border-bottom: 2px solid #263248;
                            padding-bottom: 15px;
                            margin-bottom: 18px;
                        }
                        .muted { color: #64748b; }
                        .grid {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                            gap: 10px 20px;
                        }
                        .field {
                            margin-bottom: 9px;
                            break-inside: avoid;
                        }
                        .field-label {
                            color: #64748b;
                            font-size: 10px;
                            text-transform: uppercase;
                            font-weight: bold;
                            margin-bottom: 2px;
                        }
                        .field-value {
                            white-space: pre-wrap;
                            overflow-wrap: anywhere;
                        }
                        .record-card {
                            border: 1px solid #dbe2ea;
                            border-radius: 6px;
                            padding: 12px;
                            margin: 12px 0;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin: 8px 0 14px;
                        }
                        th, td {
                            border: 1px solid #dbe2ea;
                            padding: 7px;
                            text-align: left;
                            vertical-align: top;
                        }
                        th { background: #f1f5f9; }
                        .footer {
                            border-top: 1px solid #cbd5e1;
                            margin-top: 30px;
                            padding-top: 10px;
                            font-size: 10px;
                            color: #64748b;
                        }
                        @media print {
                            body { margin: 15mm; }
                            table, tr, .field, .record-card {
                                break-inside: avoid;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>CheckUp Connect</h1>
                        <div class="muted">Complete Patient Medical Records</div>
                        <p>
                            <strong>Attending Doctor:</strong>
                            ${escapeHtml(doctorName)}
                            ${escapeHtml(credentials)}
                            <br>
                            <strong>Specialization:</strong>
                            ${escapeHtml(specialization)}
                        </p>
                    </div>

                    ${content}

                    <div class="footer">
                        Generated on ${escapeHtml(new Date().toLocaleString())}.
                        This document contains confidential patient information.
                    </div>

                    <script>
                        window.onload = function () {
                            window.focus();
                            window.print();
                        };
                    <\/script>
                </body>
                </html>
            `);

            printWindow.document.close();

        });

    });

});
