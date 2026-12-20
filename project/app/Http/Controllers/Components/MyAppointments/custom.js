
$(document).ready(function () {

    var parentLiveKitRoom = null;
    var parentCameraEnabled = true;
    var parentMicrophoneEnabled = true;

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

$(document).on('click', '.view-appointment', async function () {

        var appointmentId = Number($(this).data('id'));

        if (!appointmentId) return;
        // Disconnect an existing call before switching appointments.
        if (parentLiveKitRoom) {
            await leaveParentVideoCall();
        }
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
        $('#parent-video-card').hide();
        resetParentVideoUI();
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
            // Reset previous appointment video state.
            resetParentVideoUI();

            // Show video consultation only for confirmed appointments.
            if (data.status === 'Confirmed') {
                $('#parent-video-card').show();
            } else {
                $('#parent-video-card').hide();
            }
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


    // ==========================================
    // PARENT LIVEKIT VIDEO CONSULTATION
    // ==========================================

    function resetParentVideoUI() {
        parentCameraEnabled = true;
        parentMicrophoneEnabled = true;

        $('#parent-toggle-video')
            .removeClass('active')
            .html('<i class="mdi mdi-video"></i> Camera');

        $('#parent-toggle-mic')
            .removeClass('active')
            .html('<i class="mdi mdi-microphone"></i> Microphone');


        $('#parent-video-panel').hide();
        $('#parent-video-live').hide();

        $('#parent-join-video').show().prop('disabled', false);
        $('#parent-end-video').hide();

        $('#parent-toggle-video, #parent-toggle-mic').prop('disabled', true);

        $('#parent-video-status').text('Waiting for doctor...');

        $('#parent-local-video').html(
            '<span class="text-white-50">Your camera</span>'
        );

        $('#parent-remote-video').html(
            '<span class="text-white-50">Waiting for doctor video...</span>'
        );
    }


    function attachParentTrack(track, isLocal) {

        var element = track.attach();

        element.autoplay = true;
        element.playsInline = true;

        if (track.kind === 'audio') {
            element.autoplay = true;
            element.muted = false;
            element.volume = 1;

            document.body.appendChild(element);

            element.play().catch(function (error) {
                console.error('Audio playback error:', error);
            });

            return;
        }

        element.style.width = '100%';
        element.style.height = '100%';
        element.style.objectFit = 'cover';

        var target = isLocal
            ? '#parent-local-video'
            : '#parent-remote-video';

        $(target).find('video').remove();
        $(target).empty().append(element);
    }


    function attachParentExistingTracks() {

        if (!parentLiveKitRoom) return;

        parentLiveKitRoom.remoteParticipants.forEach(function (participant) {

            participant.trackPublications.forEach(function (publication) {

                if (publication.isSubscribed && publication.track) {
                    attachParentTrack(publication.track, false);
                }

            });

        });
    }

    async function leaveParentVideoCall() {

        if (parentLiveKitRoom) {
            await parentLiveKitRoom.disconnect();
            parentLiveKitRoom = null;
        }

        resetParentVideoUI();
    }

    async function joinParentVideoCall() {

        if (!currentAppointmentId) {
            main.msg('Invalid appointment.', 'error');
            return;
        }

        if (typeof LivekitClient === 'undefined') {
            main.msg('LiveKit SDK failed to load. Please refresh the page.', 'error');
            return;
        }

        if (parentLiveKitRoom) {
            main.msg('You are already connected.', 'info');
            return;
        }

        $('#parent-join-video').prop('disabled', true);
        $('#parent-video-status').text('Connecting to video consultation...');

        ajaxRequest(
            'generateParentVideoToken',
            {
                appointment_id: currentAppointmentId
            },
            async function (response) {

                if (!response || !response.success || !response.data) {

                    $('#parent-join-video').prop('disabled', false);

                    $('#parent-video-status').text(
                        response && response.msg
                            ? response.msg
                            : 'Video consultation is not available.'
                    );

                    main.msg(
                        response && response.msg
                            ? response.msg
                            : 'Unable to join video consultation.',
                        'warning'
                    );

                    return;
                }


            var callData = response.data;
            var connectionStage = 'Room initialization';

            try {
                if (!window.isSecureContext || !navigator.mediaDevices) {
                    throw new Error(
                        'Camera and microphone access requires HTTPS.'
                    );
                }

                console.log('LiveKit server:', callData.server_url);
                console.log('LiveKit room:', callData.room_name);

                connectionStage = 'Room initialization';

                parentLiveKitRoom = new LivekitClient.Room({
                    adaptiveStream: true,
                    dynacast: true
                });

                parentLiveKitRoom.on(
                    LivekitClient.RoomEvent.TrackSubscribed,
                    function (track) {
                        attachParentTrack(track, false);
                    }
                );

                parentLiveKitRoom.on(
                    LivekitClient.RoomEvent.TrackUnsubscribed,
                    function (track) {
                        track.detach().forEach(function (element) {
                            element.remove();
                        });
                    }
                );

                parentLiveKitRoom.on(
                    LivekitClient.RoomEvent.Disconnected,
                    function () {
                        parentLiveKitRoom = null;
                        resetParentVideoUI();
                    }
                );

                connectionStage = 'Connecting to LiveKit server';

                await parentLiveKitRoom.connect(
                    callData.server_url,
                    callData.token
                );

                console.log('Successfully connected to LiveKit.');

                connectionStage = 'Enabling camera';

                try {
                    await parentLiveKitRoom.localParticipant.setCameraEnabled(true, {
                            resolution: {
                                width: 640,
                                height: 360,
                                frameRate: 15
                            }
                        });

                    var localCamera = parentLiveKitRoom.localParticipant.getTrackPublication(
                        LivekitClient.Track.Source.Camera
                    );

                    if (localCamera && localCamera.videoTrack) {
                        attachParentTrack(localCamera.videoTrack, true);
                    }
                } catch (cameraError) {
                    console.error('Camera error:', cameraError);
                    main.msg('Camera unavailable. You can continue without video.', 'warning');
                }

                connectionStage = 'Enabling microphone';

                try {
                    await parentLiveKitRoom.localParticipant.setMicrophoneEnabled(true);
                } catch (microphoneError) {
                    console.error('Microphone error:', microphoneError);
                    main.msg('Microphone unavailable. Please check your microphone permission.', 'warning');
                }

                attachParentExistingTracks();

                $('#parent-video-panel').show();
                $('#parent-video-live').show();

                $('#parent-video-status').text('Connected to consultation.');

                $('#parent-join-video').hide();
                $('#parent-end-video').show();

                $('#parent-toggle-video, #parent-toggle-mic').prop('disabled', false);

                main.msg('You joined the video consultation.', 'success');

            } catch (error) {
                console.error('Parent LiveKit failed at:', connectionStage);
                console.error('LiveKit error details:', error);

                if (parentLiveKitRoom) {
                    await parentLiveKitRoom.disconnect();
                    parentLiveKitRoom = null;
                }

                resetParentVideoUI();

                main.msg(
                    'Unable to connect during: ' + connectionStage +
                    '. Please check your internet connection and browser permissions.',
                    'error'
                );
            }


            }
        ).fail(function () {

            $('#parent-join-video').prop('disabled', false);
            $('#parent-video-status').text('Unable to join video consultation.');

        });
    }

    $('#parent-join-video').on('click', function () {
        joinParentVideoCall();
    });

    $('#parent-end-video').on('click', function () {
        leaveParentVideoCall();
    });

    $('#parent-toggle-video').on('click', async function () {

        if (!parentLiveKitRoom) return;

        try {

            parentCameraEnabled = !parentCameraEnabled;

            await parentLiveKitRoom.localParticipant.setCameraEnabled(
                parentCameraEnabled
            );

            $(this).html(
                parentCameraEnabled
                    ? '<i class="mdi mdi-video"></i> Camera'
                    : '<i class="mdi mdi-video-off"></i> Camera Off'
            );

        } catch (error) {

            console.error(error);
            main.msg('Unable to change camera state.', 'error');

        }

    });

    $('#parent-toggle-mic').on('click', async function () {

        if (!parentLiveKitRoom) return;

        try {

            parentMicrophoneEnabled = !parentMicrophoneEnabled;

            await parentLiveKitRoom.localParticipant.setMicrophoneEnabled(
                parentMicrophoneEnabled
            );

            $(this).html(
                parentMicrophoneEnabled
                    ? '<i class="mdi mdi-microphone"></i> Microphone'
                    : '<i class="mdi mdi-microphone-off"></i> Muted'
            );

        } catch (error) {

            console.error(error);
            main.msg('Unable to change microphone state.', 'error');

        }

    });

    $('#appointmentModal').on('hidden.bs.modal', function () {

        if (parentLiveKitRoom) {
            leaveParentVideoCall();
        }

        resetParentVideoUI();

    });


});
