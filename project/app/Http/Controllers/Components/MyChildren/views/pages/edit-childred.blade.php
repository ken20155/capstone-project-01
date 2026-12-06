
<?php
$child = $data;

// Helper for safe output
$first_name = htmlspecialchars($child->first_name ?? '', ENT_QUOTES, 'UTF-8');
$middle_name = htmlspecialchars($child->middle_name ?? '', ENT_QUOTES, 'UTF-8');
$last_name = htmlspecialchars($child->last_name ?? '', ENT_QUOTES, 'UTF-8');
$date_of_birth = htmlspecialchars($child->date_of_birth ?? '', ENT_QUOTES, 'UTF-8');
$sex = $child->sex ?? '';
$blood_type = $child->blood_type ?? 'Unknown';
$allergies = htmlspecialchars($child->allergies ?? '', ENT_QUOTES, 'UTF-8');
$medical_history = htmlspecialchars($child->medical_history ?? '', ENT_QUOTES, 'UTF-8');
?>

<main class="patient-main">

    <div class="card module-card">
        <div class="card-body">

            <div class="section-title-row mb-4">

                <div>
                    <h5>Update Child Information</h5>
                    <p>Update the selected patient's profile information.</p>
                </div>

                <a href="?page=all-my-childred" class="btn btn-light">
                    <i class="mdi mdi-arrow-left me-1"></i>
                    Back
                </a>

            </div>

            <form id="submit-form">

                <input type="hidden" name="action" value="edit-child">
                <input type="hidden" name="child_id" value="<?= (int) $child->child_id ?>">

                <h6 class="form-section-title">Basic Information</h6>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">First Name *</label>
                        <input type="text"
                               name="first_name"
                               class="form-control"
                               value="<?= $first_name ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Middle Name</label>
                        <input type="text"
                               name="middle_name"
                               class="form-control"
                               value="<?= $middle_name ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Last Name *</label>
                        <input type="text"
                               name="last_name"
                               class="form-control"
                               value="<?= $last_name ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Date of Birth *</label>
                        <input type="date"
                               name="date_of_birth"
                               class="form-control"
                               value="<?= $date_of_birth ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Sex *</label>
                        <select name="sex" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Male" <?= $sex === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= $sex === 'Female' ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Blood Type</label>
                        <select name="blood_type" class="form-select">
                            <option value="">Select blood type</option>
                            <?php
                            $blood_types = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'];

                            foreach ($blood_types as $type):
                            ?>
                                <option value="<?= $type ?>"
                                    <?= $blood_type === $type ? 'selected' : '' ?>>
                                    <?= $type ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
<div class="col-md-4">
    <label class="form-label">Profile Status *</label>
    <select name="status" class="form-select" required>
        <option value="Active"
            <?= ($child->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
            Active
        </option>

        <option value="Inactive"
            <?= ($child->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
            Inactive
        </option>
    </select>
</div>
                </div>

                <h6 class="form-section-title mt-4">
                    Additional Health Information
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Known Allergies</label>
                        <textarea name="allergies"
                                  class="form-control"
                                  rows="3"><?= $allergies ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Medical History</label>
                        <textarea name="medical_history"
                                  class="form-control"
                                  rows="3"><?= $medical_history ?></textarea>
                    </div>

                </div>

                <div class="form-note mt-3">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Only provide information you are authorized to share for this patient.
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="?page=all-my-childred" class="btn btn-light">
                        Cancel
                    </a>

                    <button class="btn btn-primary" type="submit">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>

</main>
