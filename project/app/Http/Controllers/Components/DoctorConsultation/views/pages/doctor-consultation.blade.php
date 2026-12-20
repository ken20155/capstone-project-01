<style>
    .consultation-main {
        margin-left: 0;
        padding: 100px 25px 35px;
        min-height: 100vh;
        width: 100%;
        background: #f4f7fa;
    }

    .consultation-main .container-fluid {
        max-width: none;
    }

    .consultation-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(30, 45, 70, .035);
    }

    .consultation-main .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        padding: 14px;
        white-space: nowrap;
    }

    .consultation-main .table tbody td {
        font-size: 13px;
        padding: 15px 14px;
        vertical-align: middle;
    }

    .consultation-main .patient-name {
        font-weight: 600;
        color: #263248;
    }

    .consultation-main .patient-subtitle {
        color: #8993a4;
        font-size: 12px;
    }

    .consultation-main .search-input {
        max-width: 350px;
    }

    .consultation-section {
        border: 1px solid #e9edf2;
        border-radius: 9px;
        padding: 18px;
        margin-bottom: 18px;
    }

    .consultation-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 15px;
    }

    .consultation-section label {
        font-size: 12px;
        font-weight: 600;
        color: #526078;
        margin-bottom: 6px;
    }

    .consultation-section textarea {
        resize: vertical;
        min-height: 85px;
        font-size: 13px;
    }

    .consultation-section input,
    .consultation-section select {
        font-size: 13px;
    }

    .patient-info-box {
        background: #f8fafc;
        border-radius: 8px;
        padding: 15px;
    }

    .patient-info-label {
        color: #8993a4;
        font-size: 11px;
    }

    .patient-info-value {
        color: #263248;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .dynamic-row {
        background: #f8fafc;
        border: 1px solid #e9edf2;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .dynamic-row .form-control,
    .dynamic-row .form-select {
        font-size: 12px;
    }

    .consultation-total {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
    }

    @media (max-width: 576px) {
        .consultation-main {
            padding: 90px 12px 25px;
        }
    }
</style>

<main class="consultation-main">
    <div class="container-fluid px-4">

        <div class="consultation-card">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>
                    <h6 class="fw-bold mb-1">Consultation Management</h6>
                    <small class="text-muted">
                        Review appointments and manage patient consultations
                    </small>
                </div>

                <div class="search-input w-100">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="mdi mdi-magnify"></i>
                        </span>
                        <input type="text"
                               id="consultation-search"
                               class="form-control"
                               placeholder="Search patient or appointment...">
                    </div>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0"
                       id="consultation-table">

                    <thead>
                        <tr>
                            <th>PATIENT</th>
                            <th>APPOINTMENT NO.</th>
                            <th>DATE</th>
                            <th>TIME</th>
                            <th>APPOINTMENT STATUS</th>
                            <th>CONSULTATION</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($appointments)): ?>

                            <?php foreach ($appointments as $appointment): ?>

                                <?php
                                    $fullName = trim(
                                        $appointment->first_name . ' ' .
                                        ($appointment->middle_name ?? '') . ' ' .
                                        $appointment->last_name
                                    );

                                    $consultationStatus =
                                        $appointment->consultation_status ?? '';
                                ?>

                                <tr class="consultation-row">

                                    <td>
                                        <div class="patient-name">
                                            <?= htmlspecialchars($fullName) ?>
                                        </div>
                                        <div class="patient-subtitle">
                                            Patient ID: #<?= (int) $appointment->child_id ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($appointment->appointment_number) ?>
                                    </td>

                                    <td>
                                        <?= date(
                                            'M d, Y',
                                            strtotime($appointment->appointment_date)
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= date(
                                            'h:i A',
                                            strtotime($appointment->start_time)
                                        ) ?>
                                        -
                                        <?= date(
                                            'h:i A',
                                            strtotime($appointment->end_time)
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $appointment->appointment_status === 'Completed'
                                            ? 'bg-primary-subtle text-primary'
                                            : 'bg-success-subtle text-success' ?>">
                                            <?= htmlspecialchars($appointment->appointment_status) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($consultationStatus === 'Completed'): ?>
                                            <span class="badge bg-success-subtle text-success">
                                                Completed
                                            </span>
                                        <?php elseif ($consultationStatus === 'Draft'): ?>
                                            <span class="badge bg-warning-subtle text-warning">
                                                Draft
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary">
                                                Not Started
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-primary btn-open-consultation"
                                                data-appointment-id="<?= (int) $appointment->appointment_id ?>">

                                            <i class="mdi mdi-clipboard-text-outline me-1"></i>

                                            <?= $consultationStatus === 'Draft'
                                                ? 'Continue Draft'
                                                : ($consultationStatus === 'Completed'
                                                    ? 'View Consultation'
                                                    : 'Open Consultation') ?>
                                        </button>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="mdi mdi-calendar-check-outline text-muted"
                                       style="font-size: 40px;"></i>

                                    <h6 class="mt-2 mb-1">
                                        No appointments available
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Confirmed appointments assigned to you
                                        will appear here.
                                    </p>
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-3">
                Total Appointments:
                <strong><?= count($appointments ?? []) ?></strong>
            </div>

        </div>
    </div>
</main>


<!-- CONSULTATION MODAL -->
<div class="modal fade"
     id="consultation-modal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        Patient Consultation
                    </h5>
                    <small class="text-muted" id="consultation-modal-subtitle">
                        Consultation details
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="consultation-form">

                    <input type="hidden"
                           name="appointment_id"
                           id="consultation-appointment-id">

                    <!-- PATIENT INFORMATION -->
                    <div class="consultation-section">

                        <div class="consultation-section-title">
                            <i class="mdi mdi-account-outline me-1"></i>
                            Patient Information
                        </div>

                        <div class="patient-info-box">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="patient-info-label">Patient Name</div>
                                    <div class="patient-info-value" id="patient-name">-</div>
                                </div>

                                <div class="col-md-3">
                                    <div class="patient-info-label">Age / Gender</div>
                                    <div class="patient-info-value" id="patient-age-gender">-</div>
                                </div>

                                <div class="col-md-3">
                                    <div class="patient-info-label">Blood Type</div>
                                    <div class="patient-info-value" id="patient-blood-type">-</div>
                                </div>

                                <div class="col-md-4">
                                    <div class="patient-info-label">Appointment No.</div>
                                    <div class="patient-info-value" id="patient-appointment-number">-</div>
                                </div>

                                <div class="col-md-4">
                                    <div class="patient-info-label">Appointment Date</div>
                                    <div class="patient-info-value" id="patient-appointment-date">-</div>
                                </div>

                                <div class="col-md-4">
                                    <div class="patient-info-label">Appointment Time</div>
                                    <div class="patient-info-value" id="patient-appointment-time">-</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="patient-info-label">Parent / Guardian</div>
                                    <div class="patient-info-value" id="patient-parent">-</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="patient-info-label">Contact Number</div>
                                    <div class="patient-info-value" id="patient-parent-phone">-</div>
                                </div>

                            </div>
                        </div>

                        <div class="row g-3 mt-2">

                            <div class="col-md-6">
                                <label>Allergies</label>
                                <div class="form-control bg-light"
                                     id="patient-allergies">-</div>
                            </div>

                            <div class="col-md-6">
                                <label>Medical History</label>
                                <div class="form-control bg-light"
                                     id="patient-medical-history">-</div>
                            </div>

                            <div class="col-md-6">
                                <label>Family Medical History</label>
                                <div class="form-control bg-light"
                                     id="patient-family-history">-</div>
                            </div>

                            <div class="col-md-6">
                                <label>Current Medications</label>
                                <div class="form-control bg-light"
                                     id="patient-medications">-</div>
                            </div>

                        </div>
                    </div>


                    <!-- CONSULTATION NOTES -->
                    <div class="consultation-section">

                        <div class="consultation-section-title">
                            <i class="mdi mdi-notebook-outline me-1"></i>
                            Consultation Notes
                        </div>

                        <div class="mb-3">
                            <label for="chief-complaint">
                                Chief Complaint <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control"
                                      id="chief-complaint"
                                      name="chief_complaint"
                                      placeholder="Enter the patient's main concern..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="clinical-notes">Clinical Notes</label>
                            <textarea class="form-control"
                                      id="clinical-notes"
                                      name="clinical_notes"
                                      placeholder="Enter observations, symptoms, and examination findings..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="assessment">Assessment</label>
                            <textarea class="form-control"
                                      id="assessment"
                                      name="assessment"
                                      placeholder="Enter clinical assessment..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="treatment-plan">Treatment Plan</label>
                            <textarea class="form-control"
                                      id="treatment-plan"
                                      name="treatment_plan"
                                      placeholder="Enter the planned treatment..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="recommendations">Recommendations</label>
                            <textarea class="form-control"
                                      id="recommendations"
                                      name="recommendations"
                                      placeholder="Enter recommendations and instructions..."></textarea>
                        </div>

                        <div>
                            <label for="follow-up-date">Follow-up Date</label>
                            <input type="date"
                                   class="form-control"
                                   id="follow-up-date"
                                   name="follow_up_date">
                        </div>

                    </div>


                    <!-- DIAGNOSES -->
                    <div class="consultation-section">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

                            <div class="consultation-section-title mb-0">
                                <i class="mdi mdi-stethoscope me-1"></i>
                                Diagnosis
                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    id="add-diagnosis">
                                <i class="mdi mdi-plus me-1"></i>
                                Add Diagnosis
                            </button>

                        </div>

                        <div id="diagnosis-list"></div>

                        <div class="text-muted small" id="diagnosis-empty">
                            No diagnosis added.
                        </div>

                    </div>


                    <!-- SERVICES -->
                    <div class="consultation-section">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

                            <div class="consultation-section-title mb-0">
                                <i class="mdi mdi-medical-bag-outline me-1"></i>
                                Recommended Services
                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    id="add-service">
                                <i class="mdi mdi-plus me-1"></i>
                                Add Service
                            </button>

                        </div>

                        <div id="service-list"></div>

                        <div class="text-muted small" id="service-empty">
                            No service added.
                        </div>

                        <div class="text-end mt-3">
                            <span class="text-muted small me-2">
                                Estimated Total:
                            </span>
                            <span class="consultation-total"
                                  id="service-total">₱0.00</span>
                        </div>

                    </div>

                    <!-- PRESCRIPTION -->
                    <div class="consultation-section" id="prescription-section">

                        <div class="d-flex flex-wrap justify-content-between
                                    align-items-center gap-2 mb-3">

                            <div class="consultation-section-title mb-0">
                                <i class="mdi mdi-prescription me-1"></i>
                                Prescription
                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    id="add-prescription-item">
                                <i class="mdi mdi-plus me-1"></i>
                                Add Medicine
                            </button>

                        </div>

                        <div id="prescription-items-list"></div>

                        <div class="text-muted small"
                             id="prescription-items-empty">
                            No medicine added.
                        </div>

                        <div class="mt-3">
                            <label for="prescription-instructions">
                                General Prescription Instructions
                            </label>
                            <textarea class="form-control"
                                      id="prescription-instructions"
                                      rows="3"
                                      placeholder="Additional instructions for the parent or guardian..."></textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between
                                    align-items-center gap-2 mt-3">

                            <small class="text-muted"
                                   id="prescription-date-label">
                                No prescription saved yet.
                            </small>

                            <button type="button"
                                    class="btn btn-outline-success"
                                    id="save-prescription">
                                <i class="mdi mdi-content-save-outline me-1"></i>
                                Save Prescription
                            </button>

                        </div>

                    </div>

                    <div class="alert alert-info small mb-0">
                        <i class="mdi mdi-information-outline me-1"></i>
                        Saving as Draft allows you to continue this consultation
                        later. Completing the consultation will lock it from
                        further editing.
                    </div>

                </form>
                <!-- VIDEO CONSULTATION -->
                <div id="video-consultation-panel" class="mt-4" style="display:none;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">Video Consultation</h6>
                            <small id="video-call-status" class="text-muted">
                                Not connected
                            </small>
                        </div>
                        <span class="badge bg-success" id="video-call-indicator" style="display:none;">
                            Live
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="bg-dark rounded overflow-hidden position-relative"
                                style="min-height:300px;">
                                <div id="remote-video-container"
                                    class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <span class="text-white-50">
                                        Waiting for the other participant...
                                    </span>
                                </div>
                            </div>
                            <small class="text-muted">Other participant</small>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-dark rounded overflow-hidden"
                                style="min-height:180px;">
                                <div id="local-video-container"
                                    class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <span class="text-white-50">Your camera</span>
                                </div>
                            </div>
                            <small class="text-muted">You</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="btn btn-outline-secondary"
                                id="toggle-video" disabled>
                            <i class="mdi mdi-video"></i> Camera
                        </button>

                        <button type="button" class="btn btn-outline-secondary"
                                id="toggle-microphone" disabled>
                            <i class="mdi mdi-microphone"></i> Microphone
                        </button>

                        <button type="button" class="btn btn-danger"
                                id="end-video-call" style="display:none;">
                            <i class="mdi mdi-phone-hangup"></i> End Call
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">

                <div>
                    <span class="badge bg-secondary"
                          id="consultation-status-badge">
                        Not Started
                    </span>
                </div>

                <div class="d-flex gap-2">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="button"
                            class="btn btn-outline-primary"
                            id="save-consultation-draft">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        Save Draft
                    </button>

                    <button type="button"
                            class="btn btn-success"
                            id="start-video-consultation">
                        <i class="mdi mdi-video-outline me-1"></i>
                        Start Video Consultation
                    </button>

                    <button type="button"
                            class="btn btn-primary"
                            id="complete-consultation">
                        <i class="mdi mdi-check-circle-outline me-1"></i>
                        Complete Consultation
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>




<script>
    window.consultationServiceOptions = <?= json_encode(
        array_map(function ($service) {
            return [
                'services_id' => (int) $service->services_id,
                'service_name' => $service->service_name,
                'category' => $service->category,
                'rate' => (float) $service->rate
            ];
        }, $services ?? []),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;
</script>
