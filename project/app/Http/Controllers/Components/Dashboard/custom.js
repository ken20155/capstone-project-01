
$(document).ready(function () {

    // Add Child Profile
    $('#btnAddChild').on('click', function () {
        // Replace with your actual module URL
        window.location.href = baseUrl + 'component/view/my-children?page=add-childred';
    });

    // View All Children
    $('#btnAllViewChildren').on('click', function () {
        window.location.href = baseUrl + 'component/view/my-children';
    });

    $('.btnViewChildren').on('click', function () {
        var childId = $(this).data('child-id');
        window.location.href = baseUrl + 'component/view/my-children?page=view-childred&id=' + encodeURIComponent(childId);
    });

    // Book Appointment
    $('#btnBookAppointment, #quickBook').on('click', function () {
        window.location.href = baseUrl + 'component/view/book-appointment';
    });

    // View Medical Records
    $('#quickRecords').on('click', function () {
        window.location.href = baseUrl + 'patient/medical-records';
    });

    // View Notifications
    $('#quickNotifications').on('click', function () {
        window.location.href = baseUrl + 'patient/notifications';
    });



    // Populate appointment details modal from the next appointment card
    $('#viewAppointmentDetails').on('click', function () {
        var appointment = $(this);
        $('#review_patient').text(appointment.data('patient') || '—');
        $('#review_age_gender').text(appointment.data('age-gender') || '—');
        $('#review_doctor').text(appointment.data('doctor') || '—');
        $('#review_specialization').text(appointment.data('specialization') || '—');
        $('#review_date').text(appointment.data('date') || '—');
        $('#review_time').text(appointment.data('time') || '—');
        $('#review_reason').text(appointment.data('reason') || 'Not provided');
    });

    // View All Appointments
    $('#viewAllAppointments').on('click', function () {
        window.location.href = baseUrl + 'component/view/my-appointment';
    });

});
