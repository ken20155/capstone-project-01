
<style>
   .medical-records-main {
        margin-left: 0;
        padding: 100px 25px 35px;
        min-height: 100vh;
        width: 100%;
        background: #f4f7fa;
    }

    .medical-records-main .container-fluid {
        width: 100%;
        max-width: none;
        padding-left: 0;
        padding-right: 0;
    }

    .medical-records-main .page-title {
        color: #263248;
        font-size: 22px;
    }

    .medical-records-main .records-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(30, 45, 70, .035);
    }

    .medical-records-main .search-input {
        max-width: 350px;
    }

    .medical-records-main .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        padding: 14px;
        white-space: nowrap;
    }

    .medical-records-main .table tbody td {
        font-size: 13px;
        padding: 15px 14px;
        vertical-align: middle;
    }

    .medical-records-main .patient-name {
        font-weight: 600;
        color: #263248;
    }

    .medical-records-main .patient-subtitle {
        color: #8993a4;
        font-size: 12px;
    }

    .medical-records-main .patient-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #eaf2ff;
        color: #3674c9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .medical-records-main .btn-view-record {
        border-radius: 6px;
        font-size: 12px;
        padding: 7px 12px;
    }

    @media (max-width: 991px) {
        .medical-records-main {
            margin-left: 0;
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .medical-records-main {
            padding-top: 90px;
        }

        .medical-records-main .container-fluid {
            padding-left: 12px;
            padding-right: 12px;
        }
    }
</style>

<main class="medical-records-main">

    <div class="container-fluid px-4">

        <!-- PAGE HEADING -->
      

        <!-- PATIENT LIST -->
        <div class="records-card">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>
                    <h6 class="fw-bold mb-1">My Patients</h6>

                    <small class="text-muted">
                        Patients with appointment records assigned to you
                    </small>
                </div>

                <div class="search-input w-100">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="mdi mdi-magnify"></i>
                        </span>

                        <input type="text"
                               id="patient-search"
                               class="form-control"
                               placeholder="Search patient name...">
                    </div>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0"
                       id="patient-table">

                    <thead>
                        <tr>
                            <th>PATIENT</th>
                            <th>AGE</th>
                            <th>GENDER</th>
                            <th>BLOOD TYPE</th>
                            <th>LAST APPOINTMENT</th>
                            <th>STATUS</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($patients)): ?>

                            <?php foreach ($patients as $patient): ?>

                                <?php
                                    $full_name = trim(
                                        $patient->first_name . ' ' .
                                        ($patient->middle_name ?? '') . ' ' .
                                        $patient->last_name
                                    );

                                    $birth_date = new DateTime(
                                        $patient->date_of_birth
                                    );

                                    $today = new DateTime();

                                    $age = $birth_date->diff($today)->y;

                                    $initial = strtoupper(
                                        substr($patient->first_name, 0, 1)
                                    );
                                ?>

                                <tr class="patient-row">

                                    <td>
                                        <div class="d-flex align-items-center gap-3">

                                            <div class="patient-avatar">
                                                <?= htmlspecialchars($initial) ?>
                                            </div>

                                            <div>
                                                <div class="patient-name">
                                                    <?= htmlspecialchars($full_name) ?>
                                                </div>

                                                <div class="patient-subtitle">
                                                    Patient ID:
                                                    #<?= (int) $patient->child_id ?>
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        <?= $age ?> years old
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($patient->sex) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $patient->blood_type ?? 'Unknown'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= !empty($patient->last_appointment)
                                            ? date(
                                                'M d, Y',
                                                strtotime($patient->last_appointment)
                                            )
                                            : 'No record'
                                        ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success">
                                            <?= htmlspecialchars($patient->patient_status) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        
                                        <button type="button"
                                                class="btn btn-sm btn-primary btn-view-record"
                                                data-child-id="<?= (int) $patient->child_id ?>">

                                            <i class="mdi mdi-eye-outline me-1"></i>
                                            View Record

                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="mdi mdi-account-search-outline
                                              text-muted"
                                       style="font-size: 40px;"></i>

                                    <h6 class="mt-2 mb-1">
                                        No patients found
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Patients with appointments assigned to you
                                        will appear here.
                                    </p>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="text-muted small mt-3">
                Total Patients:
                <strong><?= count($patients ?? []) ?></strong>
            </div>

        </div>

    </div>

</main>

<!-- PATIENT RECORD MODAL -->
<div class="modal fade" id="patient-record-modal" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        Patient Medical Record
                    </h5>
                    <small class="text-muted">
                        Patient profile and medical information
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <!-- PATIENT PROFILE -->
                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="patient-avatar"
                         style="width:55px;height:55px;font-size:20px;"
                         id="record-avatar">
                        -
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1" id="record-name">
                            Loading...
                        </h5>

                        <div class="text-muted small" id="record-subtitle">
                            Patient information
                        </div>
                    </div>

                </div>

                <hr>

                <!-- BASIC INFORMATION -->
                <h6 class="fw-bold mb-3">
                    <i class="mdi mdi-account-outline me-2"></i>
                    Patient Information
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <small class="text-muted">Date of Birth</small>
                        <div class="fw-semibold" id="record-dob">-</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Age / Gender</small>
                        <div class="fw-semibold" id="record-age-gender">-</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Blood Type</small>
                        <div class="fw-semibold" id="record-blood">-</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Patient Status</small>
                        <div class="fw-semibold" id="record-status">-</div>
                    </div>

                </div>

                <hr>

                <!-- PARENT INFORMATION -->
                <h6 class="fw-bold mb-3">
                    <i class="mdi mdi-account-group-outline me-2"></i>
                    Parent / Guardian Information
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <small class="text-muted">Parent Name</small>
                        <div class="fw-semibold" id="record-parent">-</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Email</small>
                        <div class="fw-semibold" id="record-email">-</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Contact Number</small>
                        <div class="fw-semibold" id="record-phone">-</div>
                    </div>

                </div>

                <hr>

                <!-- MEDICAL INFORMATION -->
                <h6 class="fw-bold mb-3">
                    <i class="mdi mdi-heart-pulse me-2"></i>
                    Medical Information
                </h6>

                <div class="mb-3">
                    <small class="text-muted">Allergies</small>
                    <div class="p-3 bg-light rounded mt-1"
                         id="record-allergies">
                        -
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Medical History</small>
                    <div class="p-3 bg-light rounded mt-1"
                         id="record-history">
                        -
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Family Medical History</small>
                    <div class="p-3 bg-light rounded mt-1"
                         id="record-family-history">
                        -
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Current Medications</small>
                    <div class="p-3 bg-light rounded mt-1"
                         id="record-medications">
                        -
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Additional Notes</small>
                    <div class="p-3 bg-light rounded mt-1"
                         id="record-notes">
                        -
                    </div>
                </div>

            </div>


            <div class="modal-footer d-flex justify-content-between">

                <div class="d-flex flex-wrap gap-2">
                    <button type="button"
                            class="btn btn-outline-primary"
                            id="btn-print-patient">
                        <i class="mdi mdi-printer-outline me-1"></i>
                        Print Patient Record
                    </button>

                    <button type="button"
                            class="btn btn-primary"
                            id="btn-print-all-records">
                        <i class="mdi mdi-file-pdf-box me-1"></i>
                        Print All Records
                    </button>
                </div>

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>


        </div>

    </div>

</div>

<script>
    $(document).ready(function () {

        $('#patient-search').on('keyup', function () {

            var search = $(this).val().toLowerCase();

            $('#patient-table tbody tr.patient-row').each(function () {

                var patientName = $(this).text().toLowerCase();

                $(this).toggle(
                    patientName.indexOf(search) !== -1
                );

            });

        });

    });
</script>
