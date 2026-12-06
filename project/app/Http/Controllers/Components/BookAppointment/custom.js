
$(document).ready(function () {

    let availableDates = [];
    let selectedSlot = null;
    let isSubmitting = false;

    const doctorSelect = $('#doctor_id');
    const dateInput = $('#appointment_date');
    const timeSelect = $('#appointment_time');
    const bookingForm = $('#appointmentForm');
    const confirmButton = $('#confirmBooking');

    /*
    |--------------------------------------------------------------------------
    | AJAX HELPER
    |--------------------------------------------------------------------------
    */

    function ajaxRequest(method, data, callback) {

        const url = getRunURL(method);

        main.form_ajax(url, data, 'POST', function () {
            main.block_ui();
        })
        .done(function (response) {
            callback(response);
        })
        .fail(function (xhr) {
            const message = xhr.responseJSON?.msg
                || 'Unable to process your request. Please try again.';

            main.msg(message, 'error');
        })
        .always(function () {
            $.unblockUI();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | DATE HELPERS
    |--------------------------------------------------------------------------
    */

    function getISODate(displayDate) {

        if (!displayDate) return '';

        const parsed = $.datepicker.parseDate(
            'MM d, yy',
            displayDate
        );

        return $.datepicker.formatDate('yy-mm-dd', parsed);
    }

    function getDisplayDate(isoDate) {

        return $.datepicker.formatDate(
            'MM d, yy',
            $.datepicker.parseDate('yy-mm-dd', isoDate)
        );
    }

    function formatTime(time) {

        if (!time) return '';

        const parts = time.split(':');
        let hour = parseInt(parts[0], 10);
        const minute = parts[1];

        const period = hour >= 12 ? 'PM' : 'AM';

        hour = hour % 12 || 12;

        return String(hour).padStart(2, '0')
            + ':' + minute + ' ' + period;
    }

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE DATEPICKER
    |--------------------------------------------------------------------------
    */

    dateInput.datepicker({

        dateFormat: 'MM d, yy',

        minDate: 0,

        maxDate: '+3M',

        beforeShowDay: function (date) {

            const isoDate = $.datepicker.formatDate(
                'yy-mm-dd',
                date
            );

            const isAvailable = availableDates.includes(isoDate);

            return [
                isAvailable,
                isAvailable ? 'available-date' : '',
                isAvailable ? 'Available' : 'No available slots'
            ];
        },

        onSelect: function (selectedDate) {

            selectedSlot = null;

            timeSelect
                .html('<option value="">Loading available times...</option>')
                .prop('disabled', true);

            loadAvailableTimes(selectedDate);
        }

    });

    /*
    |--------------------------------------------------------------------------
    | LOAD DOCTORS
    |--------------------------------------------------------------------------
    */

    function loadDoctors() {

        doctorSelect.html(
            '<option value="">Loading doctors...</option>'
        ).prop('disabled', true);

        ajaxRequest('loadDoctors', {}, function (response) {

            doctorSelect.empty().append(
                '<option value="">Choose doctor</option>'
            );

            if (!response.success || !response.data.length) {

                doctorSelect.append(
                    '<option value="">No available doctors</option>'
                );

                return;
            }

            response.data.forEach(function (doctor) {

                const middleName = doctor.middle_name
                    ? ' ' + doctor.middle_name
                    : '';

                const fullName = 'Dr. '
                    + doctor.first_name
                    + middleName
                    + ' '
                    + doctor.last_name;

                const specialty = doctor.specialization || 'General Practice';

                doctorSelect.append(
                    $('<option>', {
                        value: doctor.user_id,
                        text: fullName + ' - ' + specialty
                    }).attr('data-name', fullName)
                      .attr('data-specialty', specialty)
                );

            });

            doctorSelect.prop('disabled', false);

        });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD AVAILABLE DATES
    |--------------------------------------------------------------------------
    */

    function loadAvailableDates(doctorId) {

        availableDates = [];

        dateInput
            .val('')
            .prop('disabled', true)
            .attr('placeholder', 'Loading available dates...');

        timeSelect
            .html('<option value="">Select date first</option>')
            .prop('disabled', true);

        ajaxRequest(
            'loadAvailableDates',
            { doctor_id: doctorId },
            function (response) {

                if (!response.success) {

                    main.msg(
                        response.msg || 'Unable to load available dates.',
                        'error'
                    );

                    return;
                }

                availableDates = response.data || [];

                dateInput
                    .prop('disabled', false)
                    .attr('placeholder', 'Select available date')
                    .datepicker('refresh');

                if (!availableDates.length) {

                    dateInput.attr(
                        'placeholder',
                        'No available dates'
                    );

                    main.msg(
                        'This doctor currently has no available appointment slots.',
                        'info'
                    );
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DOCTOR CHANGE
    |--------------------------------------------------------------------------
    */

    doctorSelect.on('change', function () {

        const doctorId = $(this).val();

        availableDates = [];
        selectedSlot = null;

        dateInput
            .val('')
            .prop('disabled', true)
            .attr('placeholder', 'Select doctor first')
            .datepicker('refresh');

        timeSelect
            .html('<option value="">Select date first</option>')
            .prop('disabled', true);

        if (!doctorId) return;

        loadAvailableDates(doctorId);
    });

    /*
    |--------------------------------------------------------------------------
    | LOAD AVAILABLE TIMES
    |--------------------------------------------------------------------------
    */

    function loadAvailableTimes(selectedDate) {

        const doctorId = doctorSelect.val();
        const isoDate = getISODate(selectedDate);

        ajaxRequest(
            'loadAvailableTimes',
            {
                doctor_id: doctorId,
                appointment_date: isoDate
            },
            function (response) {

                timeSelect.empty();

                timeSelect.append(
                    '<option value="">Choose available time</option>'
                );

                if (!response.success || !response.data.length) {

                    timeSelect
                        .append('<option value="">No available slots</option>')
                        .prop('disabled', true);

                    return;
                }

                response.data.forEach(function (slot) {

                    const start = formatTime(slot.start_time);
                    const end = formatTime(slot.end_time);

                    timeSelect.append(
                        $('<option>', {
                            value: slot.slot_id,
                            text: start + ' - ' + end
                        })
                        .attr('data-start', slot.start_time)
                        .attr('data-end', slot.end_time)
                    );

                });

                timeSelect.prop('disabled', false);

            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TIME CHANGE
    |--------------------------------------------------------------------------
    */

    timeSelect.on('change', function () {

        selectedSlot = $(this).val() || null;

    });

    /*
    |--------------------------------------------------------------------------
    | GET SELECTED CHILD
    |--------------------------------------------------------------------------
    */

    function getSelectedChild() {

        return $("input[name='patient']:checked");
    }

    /*
    |--------------------------------------------------------------------------
    | REVIEW APPOINTMENT
    |--------------------------------------------------------------------------
    */

    bookingForm.on('submit', function (e) {

        e.preventDefault();

        const child = getSelectedChild();
        const doctorOption = doctorSelect.find(':selected');
        const slotOption = timeSelect.find(':selected');

        const doctorId = doctorSelect.val();
        const appointmentDate = dateInput.val();
        const slotId = timeSelect.val();
        const reason = $('#appointment_reason').val().trim();

        if (!child.length) {
            main.msg('Please select a patient.', 'error');
            return;
        }

        if (!doctorId) {
            main.msg('Please select a doctor.', 'error');
            return;
        }

        if (!appointmentDate || !availableDates.includes(getISODate(appointmentDate))) {
            main.msg('Please select an available appointment date.', 'error');
            return;
        }

        if (!slotId) {
            main.msg('Please select an available time.', 'error');
            return;
        }

        if (!reason) {
            main.msg('Please enter the reason for your appointment.', 'error');
            return;
        }

        // Review patient details
        $('#review_patient').text(child.data('name'));

        $('#review_age_gender').text(
            child.data('age') + ' · ' + child.data('gender')
        );

        $('#review_doctor').text(
            doctorOption.attr('data-name')
        );

        $('#review_specialization').text(
            doctorOption.attr('data-specialty')
        );

        $('#review_date').text(appointmentDate);

        $('#review_time').text(slotOption.text());

        $('#review_reason').text(reason);

        selectedSlot = slotId;

        showReviewStep();

    });

    /*
    |--------------------------------------------------------------------------
    | REVIEW STEP
    |--------------------------------------------------------------------------
    */

    function showReviewStep() {

        $('#bookingStep1').hide();

        $('#bookingReview').show();

        $('#step1Indicator')
            .removeClass('active')
            .addClass('completed')
            .find('.step-circle')
            .html('<i class="mdi mdi-check"></i>');

        $('#step2Indicator').addClass('active');

        $('html, body').animate({
            scrollTop: $('.booking-progress').offset().top - 20
        }, 300);
    }

    /*
    |--------------------------------------------------------------------------
    | BACK TO BOOKING
    |--------------------------------------------------------------------------
    */

    $('#backToBooking').on('click', function () {

        showBookingStep();

    });

    function showBookingStep() {

        $('#bookingReview').hide();

        $('#bookingStep1').show();

        $('#step1Indicator')
            .removeClass('completed')
            .addClass('active')
            .find('.step-circle')
            .text('1');

        $('#step2Indicator').removeClass('active');

        $('html, body').animate({
            scrollTop: $('.booking-progress').offset().top - 20
        }, 300);
    }

    /*
    |--------------------------------------------------------------------------
    | CONFIRM BOOKING
    |--------------------------------------------------------------------------
    */

    confirmButton.on('click', function () {

        if (isSubmitting) return;

        const child = getSelectedChild();

        const slotId = selectedSlot;

        const reason = $('#appointment_reason').val().trim();

        if (!child.length || !slotId || !reason) {

            main.msg(
                'Please review your appointment details.',
                'error'
            );

            showBookingStep();

            return;
        }

        main.confirmation(
            'Are you sure you want to submit this appointment request?',
            function () {

                isSubmitting = true;

                confirmButton
                    .prop('disabled', true)
                    .html(
                        '<i class="mdi mdi-loading mdi-spin me-1"></i> Submitting...'
                    );

                ajaxRequest(
                    'submitBooking',
                    {
                        child_id: child.val(),
                        slot_id: slotId,
                        reason: reason
                    },
                    function (response) {

                        if (response.success) {

                            main.msg(
                                response.msg,
                                'success'
                            );

                            setTimeout(function () {

                                window.location.reload();

                            }, 2000);

                        } else {

                            main.msg(
                                response.msg || 'Unable to submit appointment.',
                                'error'
                            );

                            isSubmitting = false;

                            confirmButton
                                .prop('disabled', false)
                                .html(
                                    'Confirm Appointment <i class="mdi mdi-check ms-1"></i>'
                                );

                            // Refresh slots in case another patient booked it.
                            loadAvailableDates(doctorSelect.val());

                            timeSelect
                                .html('<option value="">Select date first</option>')
                                .prop('disabled', true);

                            selectedSlot = null;
                        }
                    }
                );
            }
        );
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    loadDoctors();

});
