
<div class="container-fluid">

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="mb-1">Good day, {{ $parent->first_name ?? 'Parent' }}!</h4>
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

        <div class="col-xl-4 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-blue">
                            <i class="mdi mdi-account-group"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Registered Children</p>
                            <h4 class="mb-0">{{ $stats['registered_children'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-green">
                            <i class="mdi mdi-calendar-check"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Upcoming Appointments</p>
                            <h4 class="mb-0">{{ $stats['upcoming_appointments'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-orange">
                            <i class="mdi mdi-clock-outline"></i>
                        </div>
                        <div class="ms-3">
                            <p class="text-muted mb-1">Pending Requests</p>
                            <h4 class="mb-0">{{ $stats['pending_requests'] }}</h4>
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

                    @forelse ($children as $child)
                        <div class="child-profile-item">
                            <div class="d-flex align-items-center">
                                <div class="child-avatar child-avatar-blue">
                                    <i class="mdi mdi-account-child"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">{{ trim(($child->first_name ?? '') . ' ' . ($child->middle_name ?? '') . ' ' . ($child->last_name ?? '')) }}</h6>
                                    <p class="text-muted mb-0 font-size-13">
                                        @if (!empty($child->date_of_birth))
                                            {{ \Carbon\Carbon::parse($child->date_of_birth)->age }} years old
                                        @else
                                            Age not available
                                        @endif
                                        &nbsp; | &nbsp; {{ $child->sex ?? 'Not specified' }}
                                    </p>
                                </div>
                                <div class="ms-auto">
                                    <a href="javascript:void(0)" class="btn btn-light btn-sm btnViewChildren" data-child-id="{{ $child->child_id }}" title="View Profile">
                                        <i class="mdi mdi-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @if (!$loop->last)<hr>@endif
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="mdi mdi-account-child-outline font-size-24"></i>
                            <p class="mb-0">No registered children yet.</p>
                        </div>
                    @endforelse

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

                    @if ($upcoming_appointment)
                        <div class="appointment-info">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted font-size-13">
                                    Appointment #{{ $upcoming_appointment->appointment_number }}
                                </span>
                                <span class="badge {{ $upcoming_appointment->status === 'Confirmed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $upcoming_appointment->status }}
                                </span>
                            </div>
                            <h5 class="mb-1">{{ trim(($upcoming_appointment->child_first_name ?? '') . ' ' . ($upcoming_appointment->child_last_name ?? '')) }}</h5>
                            <p class="text-muted mb-3 font-size-13">Patient</p>
                            <div class="appointment-detail">
                                <i class="mdi mdi-doctor text-primary"></i>
                                <span>{{ $upcoming_appointment->doctor_name ?? 'Doctor not assigned' }}</span>
                            </div>
                            <div class="appointment-detail">
                                <i class="mdi mdi-calendar text-primary"></i>
                                <span>{{ \Carbon\Carbon::parse($upcoming_appointment->appointment_date)->format('F d, Y') }}</span>
                            </div>
                            <div class="appointment-detail">
                                <i class="mdi mdi-clock-outline text-primary"></i>
                                <span>{{ date('h:i A', strtotime($upcoming_appointment->start_time)) }}</span>
                            </div>
                            <hr>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#appointmentModal"
                               id="viewAppointmentDetails" class="btn btn-outline-primary btn-sm w-100"
                               data-appointment-id="{{ $upcoming_appointment->appointment_id }}"
                               data-appointment-number="{{ $upcoming_appointment->appointment_number }}"
                               data-status="{{ $upcoming_appointment->status }}"
                               data-patient="{{ trim(($upcoming_appointment->child_first_name ?? '') . ' ' . ($upcoming_appointment->child_last_name ?? '')) }}"
                               data-age-gender="—"
                               data-doctor="{{ $upcoming_appointment->doctor_name ?? 'Doctor not assigned' }}"
                               data-specialization="{{ $upcoming_appointment->specialization ?? 'Not specified' }}"
                               data-date="{{ \Carbon\Carbon::parse($upcoming_appointment->appointment_date)->format('F d, Y') }}"
                               data-time="{{ date('h:i A', strtotime($upcoming_appointment->start_time)) }}"
                               data-reason="{{ $upcoming_appointment->reason ?? 'Not provided' }}">
                                View Appointment Details
                            </a>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="mdi mdi-calendar-blank-outline font-size-24"></i>
                            <p class="mb-0">No upcoming appointments.</p>
                        </div>
                    @endif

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

        <div class="col-md-6">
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

        <div class="col-md-6">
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

                        <p class="review-value" id="review_patient">—</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Age / Gender</span>

                        <p class="review-value" id="review_age_gender">—</p>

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

                        <p class="review-value" id="review_doctor">—</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Specialization</span>

                        <p class="review-value" id="review_specialization">—</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Date</span>

                        <p class="review-value" id="review_date">—</p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Time</span>

                        <p class="review-value" id="review_time">—</p>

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

                    <p class="mb-0" id="review_reason">—</p>

                </div>




            </div>

        </div>



    </div>

</div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div></div></div></div>

