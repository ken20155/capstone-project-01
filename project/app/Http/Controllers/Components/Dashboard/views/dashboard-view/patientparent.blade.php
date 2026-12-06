
<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="mb-1">Good morning, Test User!</h4>
                    <p class="text-muted mb-0">
                        Welcome to CheckUp Connect. Manage your child's healthcare here.
                    </p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="javascript:void(0)"
                       class="btn btn-primary"
                       id="btnBookAppointment">
                        <i class="mdi mdi-calendar-plus me-1"></i>
                        Book Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-blue">
                            <i class="mdi mdi-account-group"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Registered Children</p>
                            <h4 class="mb-0">02</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-green">
                            <i class="mdi mdi-calendar-check"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Upcoming Appointments</p>
                            <h4 class="mb-0">01</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-orange">
                            <i class="mdi mdi-clock-outline"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Pending Requests</p>
                            <h4 class="mb-0">01</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-purple">
                            <i class="mdi mdi-file-document-outline"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Medical Records</p>
                            <h4 class="mb-0">05</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Children and Appointments -->
    <div class="row">

        <!-- Child Profiles -->
        <div class="col-xl-7 col-lg-7">

            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="card-title mb-1">My Children</h5>
                            <p class="text-muted mb-0 font-size-13">
                                Manage your registered patient profiles.
                            </p>
                        </div>

                        <a href="javascript:void(0)"
                           class="btn btn-sm btn-primary"
                           id="btnAddChild">
                            <i class="mdi mdi-plus me-1"></i>
                            Add Child
                        </a>
                    </div>

                    <!-- Child 1 -->
                    <div class="child-profile-item">
                        <div class="d-flex align-items-center">
                            <div class="child-avatar child-avatar-blue">
                                <i class="mdi mdi-account-child"></i>
                            </div>

                            <div class="ms-3">
                                <h6 class="mb-1">Lucas Tan</h6>
                                <p class="text-muted mb-0 font-size-13">
                                    4 years old &nbsp; | &nbsp; Male
                                </p>
                            </div>

                            <div class="ms-auto">
                                <a href="javascript:void(0)"
                                   class="btn btn-light btn-sm btnViewChildren"
                                   title="View Profile" >
                                    <i class="mdi mdi-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Child 2 -->
                    <div class="child-profile-item">
                        <div class="d-flex align-items-center">
                            <div class="child-avatar child-avatar-pink">
                                <i class="mdi mdi-account-child"></i>
                            </div>

                            <div class="ms-3">
                                <h6 class="mb-1">Sofia Tan</h6>
                                <p class="text-muted mb-0 font-size-13">
                                    2 years old &nbsp; | &nbsp; Female
                                </p>
                            </div>

                            <div class="ms-auto">
                                <a href="javascript:void(0)"
                                   class="btn btn-light btn-sm btnViewChildren"
                                   title="View Profile" >
                                    <i class="mdi mdi-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center pt-2">
                        <a href="javascript:void(0)"
                           class="text-primary fw-medium"
                           id="btnAllViewChildren">
                            View All Children
                            <i class="mdi mdi-arrow-right ms-1"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Upcoming Appointment -->
        <div class="col-xl-5 col-lg-5">

            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="card-title mb-1">Upcoming Appointment</h5>
                            <p class="text-muted mb-0 font-size-13">
                                Your next scheduled consultation.
                            </p>
                        </div>
                        <i class="mdi mdi-calendar-clock text-primary font-size-24"></i>
                    </div>

                    <div class="appointment-info">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted font-size-13">
                                Appointment #001
                            </span>
                            <span class="badge bg-success">
                                Confirmed
                            </span>
                        </div>

                        <h5 class="mb-1">Lucas Tan</h5>
                        <p class="text-muted mb-3 font-size-13">
                            Patient
                        </p>

                        <div class="appointment-detail">
                            <i class="mdi mdi-doctor text-primary"></i>
                            <span>Dr. Maria Santos</span>
                        </div>

                        <div class="appointment-detail">
                            <i class="mdi mdi-calendar text-primary"></i>
                            <span>November 25, 2026</span>
                        </div>

                        <div class="appointment-detail">
                            <i class="mdi mdi-clock-outline text-primary"></i>
                            <span>10:00 AM</span>
                        </div>

                        <hr>

                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#appointmentModal"
                         id="viewAppointmentDetails"
                           class="btn btn-outline-primary btn-sm w-100">
                            View Appointment Details
                        </a>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="javascript:void(0)"
                        id="viewAllAppointments"
                           class="text-primary font-size-13">
                            View All Appointments
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>

    <!-- Quick Actions -->
    <div class="row">

        <div class="col-12">
            <h5 class="mb-3">Quick Actions</h5>
        </div>

        <div class="col-md-4">
            <a href="javascript:void(0)" class="quick-action-card" id="quickBook">
                <div class="quick-action-icon bg-primary-subtle text-primary">
                    <i class="mdi mdi-calendar-plus"></i>
                </div>
                <div>
                    <h6>Book Appointment</h6>
                    <p class="text-muted mb-0 font-size-13">
                        Schedule a consultation for your child.
                    </p>
                </div>
                <i class="mdi mdi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>

        <div class="col-md-4">
            <a href="javascript:void(0)" class="quick-action-card" id="quickRecords">
                <div class="quick-action-icon bg-success-subtle text-success">
                    <i class="mdi mdi-file-document-outline"></i>
                </div>
                <div>
                    <h6>Medical Records</h6>
                    <p class="text-muted mb-0 font-size-13">
                        View your child's medical history.
                    </p>
                </div>
                <i class="mdi mdi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>

        <div class="col-md-4">
            <a href="javascript:void(0)" class="quick-action-card" id="quickNotifications">
                <div class="quick-action-icon bg-warning-subtle text-warning">
                    <i class="mdi mdi-bell-outline"></i>
                </div>
                <div>
                    <h6>Notifications</h6>
                    <p class="text-muted mb-0 font-size-13">
                        Check your latest updates.
                    </p>
                </div>
                <i class="mdi mdi-chevron-right ms-auto text-muted"></i>
            </a>
        </div>

    </div>

</div>


<div class="modal fade" id="appointmentModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Appointment Details</h5><button class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    
<div id="bookingReview" style="">

        <div class="card module-card mb-3">

            <div class="card-body">



                <!-- PATIENT INFORMATION -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-account-child"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Patient Information</h6>
                        <small class="text-muted">
                            Selected child profile
                        </small>
                    </div>

                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <span class="review-label">Patient Name</span>

                        <p class="review-value" id="review_patient">Lucas Tan</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Age / Gender</span>

                        <p class="review-value" id="review_age_gender">4 years old · Male</p>

                    </div>

                </div>


                <hr class="my-4">


                <!-- DOCTOR AND SCHEDULE -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-doctor"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Doctor &amp; Schedule</h6>
                        <small class="text-muted">
                            Consultation details
                        </small>
                    </div>

                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <span class="review-label">Doctor</span>

                        <p class="review-value" id="review_doctor">Dr. Maria Santos</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Specialization</span>

                        <p class="review-value" id="review_specialization">Pediatrician</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Date</span>

                        <p class="review-value" id="review_date">November 25, 2026</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Time</span>

                        <p class="review-value" id="review_time">09:00 AM</p>

                    </div>

                </div>


                <hr class="my-4">


                <!-- REASON -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-text-box-outline"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Reason for Appointment</h6>
                        <small class="text-muted">
                            Consultation reason
                        </small>
                    </div>

                </div>

                <div class="bg-light rounded p-3">

                    <p class="mb-0" id="review_reason">awdawd</p>

                </div>




            </div>

        </div>



    </div>

</div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div></div></div></div>

