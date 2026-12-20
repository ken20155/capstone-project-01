<main class="patient-main">

    <div class="card module-card">
        <div class="card-body">

            <div class="section-title-row">
                <div>
                    <h5>Appointment History</h5>
                    <p>Track pending, confirmed, completed, and cancelled appointments.</p>
                </div>

                <a href="book-appointment" class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i>Book Appointment
                </a>
            </div>

            {{-- Appointment Filters --}}
            <div class="d-flex flex-wrap gap-2 mb-3">

                <button type="button"
                    class="btn btn-sm btn-primary filter-btn active"
                    data-filter="all">
                    All
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="Pending">
                    Pending
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="Confirmed">
                    Confirmed
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="Completed">
                    Completed
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="Cancelled">
                    Cancelled
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="Rejected">
                    Rejected
                </button>

                <button type="button"
                    class="btn btn-sm btn-light filter-btn"
                    data-filter="No Show">
                    No Show
                </button>

            </div>

            {{-- Appointment Table --}}
            <div class="table-responsive">

                <table class="table align-middle patient-table">

                    <thead>
                        <tr>
                            <th>Appointment</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody id="appointments-table-body">
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <span class="ms-2">Loading appointments...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</main>


{{-- APPOINTMENT DETAILS MODAL --}}
<div class="modal fade" id="appointmentModal" tabindex="-1"
    aria-labelledby="appointmentModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="appointmentModalLabel">
                        Appointment Details
                    </h5>
                    <small class="text-muted">
                        Review your appointment information
                    </small>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                {{-- Appointment Number and Status --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

                    <div>
                        <small class="text-muted d-block">Appointment Number</small>
                        <h6 class="mb-0" id="appointment-detail-number">-</h6>
                    </div>

                    <div id="appointment-detail-status"></div>

                </div>

                <div class="card border mb-3">
                    <div class="card-body">

                        <h6 class="mb-3">
                            <i class="mdi mdi-account-child-outline me-1"></i>
                            Patient Information
                        </h6>

                        <div class="mb-2">
                            <small class="text-muted d-block">Patient Name</small>
                            <strong id="appointment-detail-patient">-</strong>
                        </div>

                        <div>
                            <small class="text-muted d-block">Age / Gender</small>
                            <span id="appointment-detail-age-gender">-</span>
                        </div>

                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-body">

                        <h6 class="mb-3">
                            <i class="mdi mdi-doctor me-1"></i>
                            Doctor & Schedule
                        </h6>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <small class="text-muted d-block">Doctor</small>
                                <strong id="appointment-detail-doctor">-</strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block">Specialization</small>
                                <span id="appointment-detail-specialization">-</span>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block">Appointment Date</small>
                                <span id="appointment-detail-date">-</span>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block">Appointment Time</small>
                                <span id="appointment-detail-time">-</span>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-body">

                        <h6 class="mb-2">
                            <i class="mdi mdi-text-box-outline me-1"></i>
                            Reason for Consultation
                        </h6>

                        <p class="mb-0" id="appointment-detail-reason">
                            -
                        </p>

                    </div>
                </div>

                <div class="card border">
                    <div class="card-body">

                        <h6 class="mb-2">
                            <i class="mdi mdi-note-text-outline me-1"></i>
                            Doctor's Remarks
                        </h6>

                        <p class="mb-0" id="appointment-detail-remarks">
                            No remarks.
                        </p>

                    </div>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Confirmed appointments must be cancelled at least
                    24 hours before the scheduled appointment.
                </div>

                <!-- VIDEO CONSULTATION -->
                <div class="card border mt-3" id="parent-video-card" style="display:none;">
                    <div class="card-body">
                
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="mb-1">
                                    <i class="mdi mdi-video-outline me-1"></i>
                                    Video Consultation
                                </h6>
                                <small class="text-muted" id="parent-video-status">
                                    Waiting for doctor...
                                </small>
                            </div>
                
                            <span class="badge bg-success" id="parent-video-live"
                                style="display:none;">
                                Live
                            </span>
                        </div>
                
                        <div id="parent-video-panel" style="display:none;">
                
                            <div class="row g-3">
                
                                <div class="col-md-8">
                                    <div class="bg-dark rounded overflow-hidden"
                                        style="min-height:260px;">
                                        <div id="parent-remote-video"
                                            class="w-100 d-flex align-items-center justify-content-center"
                                            style="min-height:260px;">
                                            <span class="text-white-50">
                                                Waiting for doctor video...
                                            </span>
                                        </div>
                                    </div>
                                    <small class="text-muted">Doctor</small>
                                </div>
                
                                <div class="col-md-4">
                                    <div class="bg-dark rounded overflow-hidden"
                                        style="min-height:160px;">
                                        <div id="parent-local-video"
                                            class="w-100 d-flex align-items-center justify-content-center"
                                            style="min-height:160px;">
                                            <span class="text-white-50">Your camera</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">You</small>
                                </div>
                
                            </div>
                
                            <div class="d-flex flex-wrap gap-2 mt-3">
                
                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="parent-toggle-video" disabled>
                                    <i class="mdi mdi-video"></i> Camera
                                </button>
                
                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="parent-toggle-mic" disabled>
                                    <i class="mdi mdi-microphone"></i> Microphone
                                </button>
                
                                <button type="button"
                                    class="btn btn-danger"
                                    id="parent-end-video"
                                    style="display:none;">
                                    <i class="mdi mdi-phone-hangup me-1"></i>
                                    Leave Call
                                </button>
                
                            </div>
                
                        </div>
                
                        <button type="button"
                            class="btn btn-success w-100"
                            id="parent-join-video">
                            <i class="mdi mdi-video me-1"></i>
                            Join Video Consultation
                        </button>
                
                    </div>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-outline-danger me-auto"
                    id="appointment-cancel-btn"
                    style="display: none;">
                    <i class="mdi mdi-close-circle-outline me-1"></i>
                    Cancel Appointment
                </button>

                <button type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>
</div>