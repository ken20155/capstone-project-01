$(document).ready(function () {

    var modalElement = document.getElementById('consultation-modal');
    var consultationModal = bootstrap.Modal.getOrCreateInstance(modalElement);
    var serviceOptions = window.consultationServiceOptions || [];
    var isReadOnly = false;
    var isSaving = false;

    /*
    |----------------------------------------------------------------------
    | AJAX
    |----------------------------------------------------------------------
    */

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
    |----------------------------------------------------------------------
    | HELPERS
    |----------------------------------------------------------------------
    */

    function safeValue(value) {
        return value !== null && value !== undefined && value !== ''
            ? value
            : 'Not recorded';
    }

    function formatDate(value) {

        if (!value) return '-';

        var parts = String(value).substring(0, 10).split('-');

        if (parts.length !== 3) return value;

        var months = [
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];

        return months[Number(parts[1]) - 1]
            + ' ' + Number(parts[2])
            + ', ' + parts[0];
    }

    function formatTime(value) {

        if (!value) return '-';

        var parts = value.split(':');
        var hours = Number(parts[0]);
        var minutes = parts[1];

        var suffix = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12;
        hours = hours ? hours : 12;

        return hours + ':' + minutes + ' ' + suffix;
    }

    function setText(selector, value) {
        $(selector).text(safeValue(value));
    }

    function setStatusBadge(status) {

        var badge = $('#consultation-status-badge');

        badge.removeClass(
            'bg-secondary bg-warning bg-success'
        );

        if (status === 'Completed') {
            badge.addClass('bg-success').text('Completed');
        } else if (status === 'Draft') {
            badge.addClass('bg-warning').text('Draft');
        } else {
            badge.addClass('bg-secondary').text('Not Started');
        }
    }


    /*
    |----------------------------------------------------------------------
    | RESET FORM
    |----------------------------------------------------------------------
    */

    function resetForm() {

        $('#consultation-form')[0].reset();

        $('#consultation-appointment-id').val('');
        currentConsultationId = null;

        $('#diagnosis-list').empty();
        $('#service-list').empty();
        $('#prescription-items-list').empty();
        $('#prescription-instructions').val('');
        $('#prescription-date-label').text('No prescription saved yet.');
        $('#prescription-items-empty').show();
        $('#save-prescription').prop('disabled', false).show();

        $('#diagnosis-empty').show();
        $('#service-empty').show();

        $('#service-total').text('₱0.00');

        $('#patient-name').text('-');
        $('#patient-age-gender').text('-');
        $('#patient-blood-type').text('-');
        $('#patient-appointment-number').text('-');
        $('#patient-appointment-date').text('-');
        $('#patient-appointment-time').text('-');
        $('#patient-parent').text('-');
        $('#patient-parent-phone').text('-');

        $('#patient-allergies').text('-');
        $('#patient-medical-history').text('-');
        $('#patient-family-history').text('-');
        $('#patient-medications').text('-');

        isReadOnly = false;

        setStatusBadge('');

        $('#save-consultation-draft').show().prop('disabled', false);
        $('#complete-consultation').show().prop('disabled', false);

        $('#consultation-form')
            .find('input, textarea, select')
            .prop('disabled', false);

        $('#add-prescription-item').prop('disabled', false);
    }


    /*
    |----------------------------------------------------------------------
    | PATIENT INFORMATION
    |----------------------------------------------------------------------
    */

    function renderPatientInformation(data) {

        var fullName = [
            data.first_name,
            data.middle_name,
            data.last_name
        ].filter(Boolean).join(' ');

        $('#patient-name').text(fullName || '-');

        $('#patient-age-gender').text(
            (data.age !== null ? data.age + ' years old' : '-') +
            ' · ' + (data.sex || '-')
        );

        setText('#patient-blood-type', data.blood_type);

        setText(
            '#patient-appointment-number',
            data.appointment_number
        );

        $('#patient-appointment-date').text(
            formatDate(data.appointment_date)
        );

        $('#patient-appointment-time').text(
            formatTime(data.start_time) +
            ' - ' +
            formatTime(data.end_time)
        );

        setText('#patient-parent', data.parent_name);
        setText('#patient-parent-phone', data.parent_phone);

        setText('#patient-allergies', data.allergies);
        setText('#patient-medical-history', data.medical_history);

        setText(
            '#patient-family-history',
            data.family_medical_history
        );

        setText(
            '#patient-medications',
            data.current_medications
        );

        $('#consultation-modal-subtitle').text(
            'Appointment ' + data.appointment_number
        );
    }


    /*
    |----------------------------------------------------------------------
    | DIAGNOSIS ROWS
    |----------------------------------------------------------------------
    */

    function addDiagnosisRow(data) {

        data = data || {};

        var row = $('<div>', {
            class: 'dynamic-row diagnosis-row'
        });

        var rowContent = $('<div>', {
            class: 'row g-2 align-items-end'
        });

        var nameCol = $('<div>', {
            class: 'col-md-5'
        });

        nameCol.append(
            $('<label>').text('Diagnosis')
        );

        nameCol.append(
            $('<input>', {
                type: 'text',
                class: 'form-control diagnosis-name',
                maxlength: 255,
                placeholder: 'Enter diagnosis'
            }).val(data.diagnosis_name || '')
        );

        var typeCol = $('<div>', {
            class: 'col-md-3'
        });

        typeCol.append(
            $('<label>').text('Type')
        );

        typeCol.append(
            $('<input>', {
                type: 'text',
                class: 'form-control diagnosis-type',
                maxlength: 100,
                placeholder: 'e.g. Primary'
            }).val(data.diagnosis_type || '')
        );

        var remarksCol = $('<div>', {
            class: 'col-md-3'
        });

        remarksCol.append(
            $('<label>').text('Remarks')
        );

        remarksCol.append(
            $('<input>', {
                type: 'text',
                class: 'form-control diagnosis-remarks',
                placeholder: 'Optional remarks'
            }).val(data.remarks || '')
        );

        var actionCol = $('<div>', {
            class: 'col-md-1 text-end'
        });

        actionCol.append(
            $('<button>', {
                type: 'button',
                class: 'btn btn-outline-danger btn-sm remove-diagnosis',
                html: '<i class="mdi mdi-delete-outline"></i>'
            })
        );

        rowContent.append(
            nameCol,
            typeCol,
            remarksCol,
            actionCol
        );

        row.append(rowContent);

        $('#diagnosis-list').append(row);

        $('#diagnosis-empty').hide();
    }

    $('#add-diagnosis').on('click', function () {

        if (isReadOnly) return;

        addDiagnosisRow();
    });

    $(document).on('click', '.remove-diagnosis', function () {

        if (isReadOnly) return;

        $(this).closest('.diagnosis-row').remove();

        if (!$('#diagnosis-list .diagnosis-row').length) {
            $('#diagnosis-empty').show();
        }
    });


    /*
    |----------------------------------------------------------------------
    | SERVICE ROWS
    |----------------------------------------------------------------------
    */

    function buildServiceOptions(selectedId) {

        var select = $('<select>', {
            class: 'form-select service-select'
        });

        select.append(
            $('<option>', {
                value: '',
                text: 'Select service'
            })
        );

        serviceOptions.forEach(function (service) {

            var option = $('<option>', {
                value: service.services_id,
                text: service.service_name +
                    ' - ₱' +
                    Number(service.rate).toFixed(2)
            });

            option.attr('data-rate', service.rate);
            option.attr('data-category', service.category || '');

            if (Number(selectedId) === Number(service.services_id)) {
                option.prop('selected', true);
            }

            select.append(option);
        });

        return select;
    }

    function addServiceRow(data) {

        data = data || {};

        var row = $('<div>', {
            class: 'dynamic-row service-row'
        });

        var rowContent = $('<div>', {
            class: 'row g-2 align-items-end'
        });

        var serviceCol = $('<div>', {
            class: 'col-md-4'
        });

        serviceCol.append(
            $('<label>').text('Service')
        );

        serviceCol.append(
            buildServiceOptions(data.services_id)
        );

        var quantityCol = $('<div>', {
            class: 'col-md-2'
        });

        quantityCol.append(
            $('<label>').text('Quantity')
        );

        quantityCol.append(
            $('<input>', {
                type: 'number',
                class: 'form-control service-quantity',
                min: 1,
                max: 1000,
                value: data.quantity || 1
            })
        );

        var statusCol = $('<div>', {
            class: 'col-md-2'
        });

        statusCol.append(
            $('<label>').text('Status')
        );

        var statusSelect = $('<select>', {
            class: 'form-select service-status'
        });

        statusSelect.append(
            $('<option>', {
                value: 'Recommended',
                text: 'Recommended'
            }),
            $('<option>', {
                value: 'Requested',
                text: 'Requested'
            })
        );

        statusSelect.val(data.status || 'Recommended');

        statusCol.append(statusSelect);

        var remarksCol = $('<div>', {
            class: 'col-md-3'
        });

        remarksCol.append(
            $('<label>').text('Remarks')
        );

        remarksCol.append(
            $('<input>', {
                type: 'text',
                class: 'form-control service-remarks',
                placeholder: 'Optional remarks'
            }).val(data.remarks || '')
        );

        var actionCol = $('<div>', {
            class: 'col-md-1 text-end'
        });

        actionCol.append(
            $('<button>', {
                type: 'button',
                class: 'btn btn-outline-danger btn-sm remove-service',
                html: '<i class="mdi mdi-delete-outline"></i>'
            })
        );

        rowContent.append(
            serviceCol,
            quantityCol,
            statusCol,
            remarksCol,
            actionCol
        );

        row.append(rowContent);

        $('#service-list').append(row);

        $('#service-empty').hide();

        updateServiceTotal();
    }

    $('#add-service').on('click', function () {

        if (isReadOnly) return;

        if (!serviceOptions.length) {
            main.msg('No active services are available.', 'warning');
            return;
        }

        addServiceRow();
    });

    $(document).on('click', '.remove-service', function () {

        if (isReadOnly) return;

        $(this).closest('.service-row').remove();

        if (!$('#service-list .service-row').length) {
            $('#service-empty').show();
        }

        updateServiceTotal();
    });

    function updateServiceTotal() {

        var total = 0;

        $('#service-list .service-row').each(function () {

            var row = $(this);

            var rate = Number(
                row.find('.service-select option:selected').attr('data-rate') || 0
            );

            var quantity = Number(
                row.find('.service-quantity').val() || 0
            );

            total += rate * quantity;
        });

        $('#service-total').text(
            '₱' + total.toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
        );
    }

    $(document).on(
        'change input',
        '.service-select, .service-quantity',
        updateServiceTotal
    );


    /*
    |----------------------------------------------------------------------
    | PRESCRIPTION MEDICINES
    |----------------------------------------------------------------------
    */

    function addPrescriptionItem(data) {

        data = data || {};

        var row = $('<div>', {
            class: 'dynamic-row prescription-item-row'
        });

        var content = $('<div>', {
            class: 'row g-2 align-items-end'
        });

        function makeField(label, className, placeholder, value, width, maxLength) {
            var col = $('<div>', { class: width });
            col.append($('<label>').text(label));
            col.append($('<input>', {
                type: 'text',
                class: 'form-control ' + className,
                placeholder: placeholder,
                maxlength: maxLength || 255
            }).val(value || ''));
            return col;
        }

        content.append(
            makeField('Medicine Name', 'prescription-medicine', 'e.g. Paracetamol', data.medicine_name, 'col-md-3', 255),
            makeField('Dosage', 'prescription-dosage', 'e.g. 250 mg', data.dosage, 'col-md-2', 100),
            makeField('Frequency', 'prescription-frequency', 'e.g. Every 6 hours', data.frequency, 'col-md-2', 100),
            makeField('Duration', 'prescription-duration', 'e.g. 5 days', data.duration, 'col-md-2', 100),
            makeField('Quantity', 'prescription-quantity', 'e.g. 10 tablets', data.quantity, 'col-md-2', 100)
        );

        var instructionCol = $('<div>', { class: 'col-md-10 mt-2' });
        instructionCol.append($('<label>').text('Medicine Instructions'));
        instructionCol.append($('<input>', {
            type: 'text',
            class: 'form-control prescription-item-instructions',
            placeholder: 'e.g. Take after meals'
        }).val(data.instructions || ''));

        var actionCol = $('<div>', { class: 'col-md-2 mt-2 text-end' });
        actionCol.append($('<button>', {
            type: 'button',
            class: 'btn btn-outline-danger btn-sm remove-prescription-item',
            html: '<i class="mdi mdi-delete-outline me-1"></i>Remove'
        }));

        content.append(instructionCol, actionCol);
        row.append(content);
        $('#prescription-items-list').append(row);
        $('#prescription-items-empty').hide();

        // Prescription entries remain editable even when consultation notes
        // are locked after completion.
    }

    $('#add-prescription-item').on('click', function () {
        addPrescriptionItem();
    });

    $(document).on('click', '.remove-prescription-item', function () {
        $(this).closest('.prescription-item-row').remove();

        if (!$('#prescription-items-list .prescription-item-row').length) {
            $('#prescription-items-empty').show();
        }
    });

    function renderPrescription(prescription, items) {

        $('#prescription-items-list').empty();

        if (items && items.length) {
            items.forEach(function (item) {
                addPrescriptionItem(item);
            });
        } else {
            $('#prescription-items-empty').show();
        }

        $('#prescription-instructions').val(
            prescription ? (prescription.instructions || '') : ''
        );

        if (prescription && prescription.prescription_date) {
            $('#prescription-date-label').text(
                'Last saved: ' + prescription.prescription_date
            );
        } else {
            $('#prescription-date-label').text('No prescription saved yet.');
        }
    }

    function collectPrescriptionData() {

        var items = [];

        $('#prescription-items-list .prescription-item-row').each(function () {

            var row = $(this);

            items.push({
                medicine_name: row.find('.prescription-medicine').val().trim(),
                dosage: row.find('.prescription-dosage').val().trim(),
                frequency: row.find('.prescription-frequency').val().trim(),
                duration: row.find('.prescription-duration').val().trim(),
                quantity: row.find('.prescription-quantity').val().trim(),
                instructions: row.find('.prescription-item-instructions').val().trim()
            });
        });

        return {
            consultation_id: currentConsultationId,
            instructions: $('#prescription-instructions').val().trim(),
            items: items
        };
    }

    var currentConsultationId = null;

    function savePrescription() {

        if (isSaving) return;

        if (!currentConsultationId) {
            main.msg('Save the consultation as a Draft or complete it before creating a prescription.', 'warning');
            return;
        }

        var data = collectPrescriptionData();

        if (!data.items.length) {
            main.msg('Please add at least one medicine.', 'warning');
            return;
        }

        var hasMedicineName = data.items.every(function (item) {
            return item.medicine_name !== '';
        });

        if (!hasMedicineName) {
            main.msg('Please enter a medicine name for every medicine row.', 'warning');
            return;
        }

        isSaving = true;
        $('#save-prescription').prop('disabled', true);

        ajaxRequest('savePrescription', data, function (response) {

            if (!response.success) {
                main.msg(response.msg || 'Unable to save prescription.', 'error');
                return;
            }

            main.msg(response.msg || 'Prescription saved successfully.', 'success');
            $('#prescription-date-label').text('Saved just now.');
        }).always(function () {
            isSaving = false;
            $('#save-prescription').prop('disabled', false);
        });
    }

    $('#save-prescription').on('click', savePrescription);


    /*
    |----------------------------------------------------------------------
    | LOAD EXISTING DIAGNOSES AND SERVICES
    |----------------------------------------------------------------------
    */

    function renderDiagnoses(diagnoses) {

        $('#diagnosis-list').empty();

        if (!diagnoses || !diagnoses.length) {
            $('#diagnosis-empty').show();
            return;
        }

        $('#diagnosis-empty').hide();

        diagnoses.forEach(function (diagnosis) {
            addDiagnosisRow(diagnosis);
        });
    }

    function renderServices(services) {

        $('#service-list').empty();

        if (!services || !services.length) {
            $('#service-empty').show();
            updateServiceTotal();
            return;
        }

        $('#service-empty').hide();

        services.forEach(function (service) {
            addServiceRow(service);
        });

        updateServiceTotal();
    }


    /*
    |----------------------------------------------------------------------
    | READ-ONLY MODE
    |----------------------------------------------------------------------
    */

    function setReadOnlyMode(readOnly) {

        isReadOnly = readOnly;

        $('#consultation-form')
            .find('input, textarea, select')
            .not('#prescription-section input, #prescription-section textarea, #prescription-section select')
            .prop('disabled', readOnly);

        $('#add-diagnosis, #add-service').prop('disabled', readOnly);

        $('#add-prescription-item, #save-prescription')
            .prop('disabled', false)
            .show();

        $('.remove-diagnosis, .remove-service')
            .prop('disabled', readOnly);

        $('.remove-prescription-item').prop('disabled', false);

        if (readOnly) {

            $('#save-consultation-draft').hide();
            $('#complete-consultation').hide();

            main.msg(
                'This consultation has already been completed and is view-only.',
                'info'
            );

        } else {

            $('#save-consultation-draft').show();
            $('#complete-consultation').show();
        }
    }


    /*
    |----------------------------------------------------------------------
    | OPEN CONSULTATION
    |----------------------------------------------------------------------
    */

    $(document).on('click', '.btn-open-consultation', function () {

        var appointmentId = Number(
            $(this).data('appointment-id')
        );

        if (!appointmentId) {
            main.msg('Invalid appointment selected.', 'error');
            return;
        }

        resetForm();

        $('#consultation-appointment-id').val(appointmentId);

        $('#patient-name').text('Loading patient...');
        $('#consultation-modal-subtitle').text('Loading consultation...');

        consultationModal.show();

        ajaxRequest(
            'getConsultation',
            {
                appointment_id: appointmentId
            },
            function (response) {

                if (!response.success) {

                    consultationModal.hide();

                    main.msg(
                        response.msg || 'Unable to load consultation.',
                        'error'
                    );

                    return;
                }

                var data = response.data;
                var appointment = data.appointment;

                renderPatientInformation(appointment);

                var hasConsultation = !!appointment.consultation_id;

                // Keep the consultation ID available to Prescription Management.
                currentConsultationId = hasConsultation
                    ? Number(appointment.consultation_id)
                    : null;

                $('#chief-complaint').val(
                    hasConsultation
                        ? (appointment.chief_complaint || '')
                        : (appointment.reason || '')
                );

                $('#clinical-notes').val(
                    appointment.clinical_notes || ''
                );

                $('#assessment').val(
                    appointment.assessment || ''
                );

                $('#treatment-plan').val(
                    appointment.treatment_plan || ''
                );

                $('#recommendations').val(
                    appointment.recommendations || ''
                );

                $('#follow-up-date').val(
                    appointment.follow_up_date || ''
                );

                renderDiagnoses(data.diagnoses);
                renderServices(data.services);
                renderPrescription(
                    data.prescription || null,
                    data.prescription_items || []
                );

                var status = appointment.consultation_status || '';

                setStatusBadge(status);

                setReadOnlyMode(status === 'Completed');
            }
        );
    });


    /*
    |----------------------------------------------------------------------
    | COLLECT FORM DATA
    |----------------------------------------------------------------------
    */

    function collectConsultationData(status) {

        var diagnoses = [];
        var services = [];

        $('#diagnosis-list .diagnosis-row').each(function () {

            var row = $(this);

            diagnoses.push({
                diagnosis_name: row.find('.diagnosis-name').val().trim(),
                diagnosis_type: row.find('.diagnosis-type').val().trim(),
                remarks: row.find('.diagnosis-remarks').val().trim()
            });
        });

        $('#service-list .service-row').each(function () {

            var row = $(this);

            services.push({
                services_id: row.find('.service-select').val(),
                quantity: row.find('.service-quantity').val(),
                status: row.find('.service-status').val(),
                remarks: row.find('.service-remarks').val().trim()
            });
        });

        return {
            appointment_id: $('#consultation-appointment-id').val(),
            chief_complaint: $('#chief-complaint').val().trim(),
            clinical_notes: $('#clinical-notes').val().trim(),
            assessment: $('#assessment').val().trim(),
            treatment_plan: $('#treatment-plan').val().trim(),
            recommendations: $('#recommendations').val().trim(),
            follow_up_date: $('#follow-up-date').val(),
            diagnoses: diagnoses,
            services: services,
            status: status
        };
    }


    /*
    |----------------------------------------------------------------------
    | SAVE CONSULTATION
    |----------------------------------------------------------------------
    */

    function saveConsultation(status) {

        if (isSaving || isReadOnly) return;

        var data = collectConsultationData(status);

        if (!data.appointment_id) {
            main.msg('Invalid appointment selected.', 'error');
            return;
        }

        if (status === 'Completed' && !data.chief_complaint) {
            main.msg(
                'Please enter the chief complaint before completing the consultation.',
                'warning'
            );
            $('#chief-complaint').trigger('focus');
            return;
        }

        isSaving = true;

        var draftButton = $('#save-consultation-draft');
        var completeButton = $('#complete-consultation');

        draftButton.prop('disabled', true);
        completeButton.prop('disabled', true);

        ajaxRequest(
            'saveConsultation',
            data,
            function (response) {

                if (!response.success) {

                    main.msg(
                        response.msg || 'Unable to save consultation.',
                        'error'
                    );

                    return;
                }

                main.msg(response.msg, 'success');

                // The server returns the persisted consultation ID.
                // Assign it immediately so Prescription Management can save
                // without requiring the doctor to close and reopen the modal.
                currentConsultationId = Number(response.data.consultation_id);

                setStatusBadge(response.data.status);

                if (response.data.status === 'Completed') {
                    setReadOnlyMode(true);
                }
            }
        ).always(function () {

            isSaving = false;

            draftButton.prop('disabled', false);
            completeButton.prop('disabled', false);
        });
    }

    $('#save-consultation-draft').on('click', function () {
        saveConsultation('Draft');
    });

    $('#complete-consultation').on('click', function () {

        main.confirmation(
            'Are you sure you want to complete this consultation? You will no longer be able to edit it.',
            function () {
                saveConsultation('Completed');
            }
        );
    });


    /*
    |----------------------------------------------------------------------
    | SEARCH
    |----------------------------------------------------------------------
    */

    $('#consultation-search').on('keyup', function () {

        var search = $(this).val().toLowerCase();

        $('#consultation-table tbody tr.consultation-row').each(function () {

            var rowText = $(this).text().toLowerCase();

            $(this).toggle(
                rowText.indexOf(search) !== -1
            );
        });
    });



    /*
    |--------------------------------------------------------------------------
    | LIVEKIT VIDEO CONSULTATION
    |--------------------------------------------------------------------------
    */

    var liveKitRoom = null;
    var isCameraEnabled = true;
    var isMicrophoneEnabled = true;

    function setVideoCallStatus(message) {
        $('#video-call-status').text(message);
    }

    function clearVideoContainer(selector) {
        $(selector).empty();
    }

    function attachVideoTrack(track, participant, isLocal) {
        var element = track.attach();

        element.autoplay = true;
        element.playsInline = true;

        if (track.kind === 'video') {
            element.style.width = '100%';
            element.style.height = '100%';
            element.style.objectFit = 'cover';
        }

        var container = isLocal
            ? '#local-video-container'
            : '#remote-video-container';

        $(container).find('[data-track-sid="' + track.sid + '"]').remove();

        $(element).attr('data-track-sid', track.sid);

        $(container).append(element);
    }

    function attachExistingRemoteTracks() {
        if (!liveKitRoom) return;

        liveKitRoom.remoteParticipants.forEach(function (participant) {
            participant.trackPublications.forEach(function (publication) {
                if (publication.isSubscribed && publication.track) {
                    attachVideoTrack(publication.track, participant, false);
                }
            });
        });
    }

    function resetVideoCallUI() {
        clearVideoContainer('#local-video-container');
        clearVideoContainer('#remote-video-container');

        $('#local-video-container').html(
            '<span class="text-white-50">Your camera</span>'
        );

        $('#remote-video-container').html(
            '<span class="text-white-50">Waiting for the other participant...</span>'
        );

        $('#video-call-indicator').hide();
        $('#end-video-call').hide();
        $('#toggle-video, #toggle-microphone').prop('disabled', true);

        $('#start-video-consultation').prop('disabled', false);

        setVideoCallStatus('Not connected');
    }

    async function endLiveKitCall() {
        if (liveKitRoom) {
            await liveKitRoom.disconnect();
            liveKitRoom = null;
        }

        resetVideoCallUI();
    }

    async function startDoctorVideoCall() {
        if (!currentConsultationId) {
            main.msg(
                'Please save the consultation as Draft first.',
                'warning'
            );
            return;
        }

        if (typeof LivekitClient === 'undefined') {
            main.msg('LiveKit SDK failed to load. Please refresh the page.', 'error');
            return;
        }

        if (liveKitRoom) {
            main.msg('You are already connected to the video call.', 'info');
            return;
        }

        $('#start-video-consultation').prop('disabled', true);
        $('#video-consultation-panel').show();

        setVideoCallStatus('Preparing video call...');

        ajaxRequest(
            'generateVideoToken',
            {
                consultation_id: currentConsultationId
            },
            async function (response) {

                if (!response || !response.success || !response.data) {
                    $('#start-video-consultation').prop('disabled', false);

                    setVideoCallStatus('Unable to start call');

                    main.msg(
                        response && response.msg
                            ? response.msg
                            : 'Unable to generate video call token.',
                        'error'
                    );

                    return;
                }

                var callData = response.data;

                if (!callData.server_url || !callData.token) {
                    $('#start-video-consultation').prop('disabled', false);
                    setVideoCallStatus('Invalid video call credentials.');
                    main.msg('The server returned incomplete LiveKit credentials.', 'error');
                    return;
                }

                try {
                    liveKitRoom = new LivekitClient.Room({
                        adaptiveStream: true,
                        dynacast: true
                    });

                    liveKitRoom.on(
                        LivekitClient.RoomEvent.TrackSubscribed,
                        function (track, publication, participant) {
                            attachVideoTrack(track, participant, false);
                        }
                    );

                    liveKitRoom.on(
                        LivekitClient.RoomEvent.TrackUnsubscribed,
                        function (track) {
                            track.detach().forEach(function (element) {
                                element.remove();
                            });
                        }
                    );

                    liveKitRoom.on(
                        LivekitClient.RoomEvent.Disconnected,
                        function () {
                            liveKitRoom = null;
                            resetVideoCallUI();
                        }
                    );

                    setVideoCallStatus('Connecting to LiveKit...');

                    await liveKitRoom.connect(
                        callData.server_url,
                        callData.token
                    );

                    await liveKitRoom.localParticipant.setCameraEnabled(true, {
                        resolution: {
                            width: 640,
                            height: 360,
                            frameRate: 15
                        }
                    });

                    await liveKitRoom.localParticipant.setMicrophoneEnabled(true);
                    var localCamera = liveKitRoom.localParticipant.getTrackPublication(
                        LivekitClient.Track.Source.Camera
                    );

                    if (localCamera && localCamera.videoTrack) {
                        attachVideoTrack(
                            localCamera.videoTrack,
                            liveKitRoom.localParticipant,
                            true
                        );
                    }

                    // Attach microphone track so the local audio is published.
                    // Do not attach it to the local video container.

                    attachExistingRemoteTracks();

                    $('#video-call-indicator').show();
                    $('#end-video-call').show();
                    $('#toggle-video, #toggle-microphone').prop('disabled', false);

                    setVideoCallStatus('Connected. Waiting for the parent to join...');

                    main.msg('Connected to the video consultation.', 'success');

                } catch (error) {
                    console.error('LiveKit connection error:', error);

                    if (liveKitRoom) {
                        await liveKitRoom.disconnect();
                        liveKitRoom = null;
                    }

                    resetVideoCallUI();

                    main.msg(
                        'Unable to connect to the video call. Check your camera, microphone and internet connection.',
                        'error'
                    );
                }
            }
        ).fail(function () {
            $('#start-video-consultation').prop('disabled', false);
            setVideoCallStatus('Unable to start call');
        });
    }

    $('#start-video-consultation').on('click', function () {
        startDoctorVideoCall();
    });

    $('#end-video-call').on('click', function () {
        endLiveKitCall();
    });

    $('#toggle-video').on('click', async function () {
        if (!liveKitRoom) return;

        try {
            isCameraEnabled = !isCameraEnabled;

            await liveKitRoom.localParticipant.setCameraEnabled(
                isCameraEnabled, {
                    resolution: {
                        width: 640,
                        height: 360,
                        frameRate: 15
                    }
                }
            );

            $(this).toggleClass('active', !isCameraEnabled);
            $(this).html(
                isCameraEnabled
                    ? '<i class="mdi mdi-video"></i> Camera'
                    : '<i class="mdi mdi-video-off"></i> Camera Off'
            );
        } catch (error) {
            console.error(error);
            main.msg('Unable to change camera state.', 'error');
        }
    });

    $('#toggle-microphone').on('click', async function () {
        if (!liveKitRoom) return;

        try {
            isMicrophoneEnabled = !isMicrophoneEnabled;

            await liveKitRoom.localParticipant.setMicrophoneEnabled(
                isMicrophoneEnabled
            );

            $(this).toggleClass('active', !isMicrophoneEnabled);
            $(this).html(
                isMicrophoneEnabled
                    ? '<i class="mdi mdi-microphone"></i> Microphone'
                    : '<i class="mdi mdi-microphone-off"></i> Muted'
            );
        } catch (error) {
            console.error(error);
            main.msg('Unable to change microphone state.', 'error');
        }
    });

    // Reset call UI when the consultation modal is closed.
    modalElement.addEventListener('hidden.bs.modal', function () {
        if (liveKitRoom) {
            endLiveKitCall();
        }

        $('#video-consultation-panel').hide();
    });



});
