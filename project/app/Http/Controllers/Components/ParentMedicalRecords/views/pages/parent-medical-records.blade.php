
<main class="container-fluid parent-medical-records">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="mb-1">Medical Records</h4>
            <p class="text-muted mb-0">
                View your children's medical history, consultations, prescriptions, and referrals.
            </p>
        </div>
    </div>

    <!-- CHILD SELECTION -->
    <div class="card module-card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Select a Child</h5>

            <div class="row g-3">

                <?php if (!empty($children)): ?>

                    <?php foreach ($children as $child): ?>

                        <?php
                            $fullName = trim(
                                $child->first_name . ' ' .
                                ($child->middle_name ? $child->middle_name . ' ' : '') .
                                $child->last_name
                            );

                            $birthDate = new DateTime($child->date_of_birth);
                            $today = new DateTime();
                            $age = $birthDate->diff($today);

                            $ageText = $age->y > 0
                                ? $age->y . ' years old'
                                : $age->m . ' months old';

                            $avatarClass = $child->sex === 'Female'
                                ? 'bg-danger-subtle text-danger'
                                : 'bg-primary-subtle text-primary';
                        ?>

                        <div class="col-md-6 col-xl-4">

                            <button
                                type="button"
                                class="child-record-card w-100 text-start"
                                data-child-id="<?= (int) $child->child_id ?>"
                            >

                                <div class="d-flex align-items-center">

                                    <div class="child-record-avatar <?= $avatarClass ?>">
                                        <i class="mdi mdi-account-child"></i>
                                    </div>

                                    <div class="ms-3">
                                        <h6 class="mb-1">
                                            <?= htmlspecialchars($fullName) ?>
                                        </h6>

                                        <small class="text-muted">
                                            <?= htmlspecialchars($ageText) ?>
                                            ·
                                            <?= htmlspecialchars($child->sex) ?>
                                        </small>
                                    </div>

                                    <i class="mdi mdi-chevron-right ms-auto text-muted"></i>

                                </div>

                                <div class="mt-3 d-flex justify-content-between">
                                    <small class="text-muted">Blood Type</small>
                                    <strong>
                                        <?= htmlspecialchars($child->blood_type ?? 'Unknown') ?>
                                    </strong>
                                </div>

                            </button>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12 text-center py-4">
                        <i class="mdi mdi-account-child-outline"
                           style="font-size: 45px;"></i>

                        <h6 class="mt-2">No Active Child Profiles</h6>

                        <p class="text-muted mb-0">
                            Add a child profile first to view medical records.
                        </p>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- RECORD DETAILS -->
    <div id="medical-record-details" style="display:none;">

        <div class="card module-card mb-4">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <span class="text-muted small">Selected Patient</span>
                        <h4 class="mb-1" id="record-child-name">-</h4>
                        <p class="text-muted mb-0" id="record-child-info">-</p>
                    </div>

                    <span class="badge bg-success" id="record-child-status">
                        Active
                    </span>
                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-4">
                        <small class="text-muted">Blood Type</small>
                        <h6 id="record-blood-type">-</h6>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Allergies</small>
                        <h6 id="record-allergies">-</h6>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Medical History</small>
                        <h6 id="record-medical-history">-</h6>
                    </div>

                </div>

            </div>
        </div>

        <!-- MEDICAL RECORD TABS -->
        <div class="card module-card">

            <div class="card-body">

                <ul class="nav nav-tabs mb-4" id="parentMedicalTabs">

                    <li class="nav-item">
                        <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-overview"
                                type="button">
                            Overview
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-consultations"
                                type="button">
                            Consultations
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-prescriptions"
                                type="button">
                            Prescriptions
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-referrals"
                                type="button">
                            Referrals
                        </button>
                    </li>

                </ul>

                <div class="tab-content">

                    <!-- OVERVIEW -->
                    <div class="tab-pane fade show active" id="tab-overview">

                        <div class="row g-3">

                            <div class="col-lg-6">
                                <div class="record-info-box">
                                    <h6>Family Medical History</h6>
                                    <p id="record-family-history">No information recorded.</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="record-info-box">
                                    <h6>Current Medications</h6>
                                    <p id="record-current-medications">No information recorded.</p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="record-info-box">
                                    <h6>Additional Notes</h6>
                                    <p id="record-additional-notes">No information recorded.</p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- CONSULTATIONS -->
                    <div class="tab-pane fade" id="tab-consultations">

                        <div id="record-consultations">
                            <p class="text-muted">No completed consultations found.</p>
                        </div>

                    </div>

                    <!-- PRESCRIPTIONS -->
                    <div class="tab-pane fade" id="tab-prescriptions">

                        <div id="record-prescriptions">
                            <p class="text-muted">No prescriptions found.</p>
                        </div>

                    </div>

                    <!-- REFERRALS -->
                    <div class="tab-pane fade" id="tab-referrals">

                        <div id="record-referrals">
                            <p class="text-muted">No referrals found.</p>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

</main>

<style>
    .child-record-card {
        display: block;
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        transition: .2s ease;
        cursor: pointer;
    }

    .child-record-card:hover,
    .child-record-card.active {
        border-color: #556ee6;
        background: #f8faff;
    }

    .child-record-avatar {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 25px;
    }

    .record-info-box {
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        height: 100%;
    }

    .record-info-box p {
        color: #6c757d;
        margin-bottom: 0;
        white-space: pre-line;
    }

    .record-entry {
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .record-entry:last-child {
        margin-bottom: 0;
    }

    .record-entry h6 {
        font-weight: 600;
    }

    .record-entry p {
        white-space: pre-line;
    }
</style>
