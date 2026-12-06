
<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="mb-1">APPOINTMENTS</h4>
                    <p class="text-muted mb-0">
                        Manage and monitor your patient appointments.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pending</p>
                            <h3 class="mb-0 text-warning" id="count-pending">0</h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-warning-subtle text-warning rounded">
                                <i class="mdi mdi-clock-outline font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Confirmed</p>
                            <h3 class="mb-0 text-success" id="count-confirmed">0</h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-success-subtle text-success rounded">
                                <i class="mdi mdi-calendar-check font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Completed</p>
                            <h3 class="mb-0 text-primary" id="count-completed">0</h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-primary-subtle text-primary rounded">
                                <i class="mdi mdi-check-circle-outline font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Cancelled</p>
                            <h3 class="mb-0 text-danger" id="count-cancelled">0</h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-danger-subtle text-danger rounded">
                                <i class="mdi mdi-calendar-remove font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- CALENDAR AND FILTERS -->
    <div class="row mb-4">

        <div class="col-12">
            <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="card-title mb-1">
                                <i class="mdi mdi-calendar-month text-primary me-1"></i>
                                Appointment Calendar
                            </h5>
                            <p class="text-muted mb-0">
                                Click an appointment to view its details.
                            </p>
                        </div>

                        <button type="button"
                                class="btn btn-light btn-sm"
                                id="refresh-appointments">
                            <i class="mdi mdi-refresh me-1"></i>
                            Refresh
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <!-- FILTERS -->
                    <div class="row mb-3">

                        <div class="col-md-3 mb-2">
                            <label class="form-label">Start Date</label>
                            <input type="date"
                                   class="form-control form-control-sm"
                                   id="appointment-start-date">
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="form-label">End Date</label>
                            <input type="date"
                                   class="form-control form-control-sm"
                                   id="appointment-end-date">
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="form-label">Appointment Status</label>
                            <select class="form-select form-select-sm"
                                    id="appointment-status-filter">
                                <option value="">All Status</option>
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                                <option value="Rejected">Rejected</option>
                                <option value="No Show">No Show</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-2 d-flex align-items-end gap-2">
                            <button type="button"
                                    class="btn btn-primary btn-sm"
                                    id="filter-appointments">
                                <i class="mdi mdi-filter-outline me-1"></i>
                                Filter
                            </button>

                            <button type="button"
                                    class="btn btn-light btn-sm"
                                    id="clear-appointment-filters">
                                Clear
                            </button>
                        </div>

                    </div>

                    <!-- CALENDAR -->
                    <div id="appointments-calendar"></div>

                    <hr>

                    <!-- LEGEND -->
                    <div class="d-flex flex-wrap gap-3">

                        <span>
                            <i class="mdi mdi-circle text-warning me-1"></i>
                            Pending
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-success me-1"></i>
                            Confirmed
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-primary me-1"></i>
                            Completed
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-danger me-1"></i>
                            Cancelled
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-secondary me-1"></i>
                            Rejected
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-dark me-1"></i>
                            No Show
                        </span>

                    </div>

                </div>
            </div>
        </div>

    </div>

</div>


<!-- APPOINTMENT DETAILS MODAL -->
<div class="modal fade"
     id="appointment-details-modal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1">
                        Appointment Details
                    </h5>

                    <small class="text-muted" id="modal-appointment-number">
                        -
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <!-- APPOINTMENT STATUS -->
                <div class="mb-3">
                    <span class="badge bg-warning"
                          id="modal-appointment-status">
                        Pending
                    </span>
                </div>

                <!-- APPOINTMENT INFORMATION -->
                <h6 class="text-primary mb-3">
                    <i class="mdi mdi-calendar-clock me-1"></i>
                    Appointment Information
                </h6>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Appointment Date</small>
                        <div class="fw-medium" id="modal-appointment-date">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Appointment Time</small>
                        <div class="fw-medium" id="modal-appointment-time">-</div>
                    </div>

                    <div class="col-12 mb-3">
                        <small class="text-muted">Reason for Consultation</small>
                        <div id="modal-appointment-reason">-</div>
                    </div>

                </div>

                <hr>

                <!-- PARENT INFORMATION -->
                <h6 class="text-primary mb-3">
                    <i class="mdi mdi-account-outline me-1"></i>
                    Parent / Guardian Information
                </h6>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Full Name</small>
                        <div class="fw-medium" id="modal-parent-name">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Email Address</small>
                        <div class="fw-medium" id="modal-parent-email">-</div>
                    </div>

                </div>

                <hr>

                <!-- CHILD INFORMATION -->
                <h6 class="text-primary mb-3">
                    <i class="mdi mdi-account-child-outline me-1"></i>
                    Patient / Child Information
                </h6>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Patient Name</small>
                        <div class="fw-medium" id="modal-child-name">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Age</small>
                        <div class="fw-medium" id="modal-child-age">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Date of Birth</small>
                        <div class="fw-medium" id="modal-child-dob">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Sex</small>
                        <div class="fw-medium" id="modal-child-sex">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Blood Type</small>
                        <div class="fw-medium" id="modal-child-blood">-</div>
                    </div>

                    <div class="col-12 mb-3">
                        <small class="text-muted">Allergies</small>
                        <div id="modal-child-allergies">-</div>
                    </div>

                    <div class="col-12 mb-3">
                        <small class="text-muted">Medical History</small>
                        <div id="modal-child-medical-history">-</div>
                    </div>

                </div>

                <hr>

                <!-- DOCTOR REMARKS -->
                <div class="mb-3">
                    <label class="form-label">
                        Doctor's Remarks
                    </label>

                    <textarea class="form-control"
                              id="modal-doctor-remarks"
                              rows="3"
                              maxlength="5000"
                              placeholder="Enter consultation remarks...">
                    </textarea>
                </div>

                <div class="alert alert-info mb-0">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Booked appointment slots will only be released when an appointment is rejected or cancelled.
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                    Close
                </button>

                <div id="appointment-actions" class="d-flex flex-wrap gap-2">
                </div>

            </div>

        </div>

    </div>
</div>
