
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
        window.location.href = baseUrl + 'component/view/my-children?page=view-childred&id=11';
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


    // View Notifications
    $('#viewAllAppointments').on('click', function () {
        window.location.href = baseUrl + 'component/view/my-appointment';
    });

});
