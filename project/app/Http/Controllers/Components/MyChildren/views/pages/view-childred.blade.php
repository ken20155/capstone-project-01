
<?php
$child = $data;

$birthDate = new DateTime($child->date_of_birth);
$today = new DateTime();
$age = $birthDate->diff($today);

$ageText = $age->y > 0
    ? $age->y . ' years old'
    : $age->m . ' months old';

$fullName = implode(' ', array_filter([
    $child->first_name,
    $child->middle_name,
    $child->last_name
]));

$avatarClass = $child->sex === 'Female' ? 'pink' : 'blue';
?>

<main class="patient-main">

    <div class="page-heading">

        <div>
            <h4>Child Profile</h4>
        </div>

        <a href="?page=all-my-childred" class="btn btn-light">
            <i class="mdi mdi-arrow-left me-1"></i>
            Back
        </a>

    </div>

    <div class="card module-card">

        <div class="card-body">

            <div class="section-title-row">

                <div class="d-flex align-items-center">

                    <div class="child-avatar lg <?= $avatarClass ?>">
                        <i class="mdi mdi-account-child"></i>
                    </div>

                    <div class="ms-3">

                        <h5 class="mb-1">
                            <?= htmlspecialchars($fullName) ?>
                        </h5>

                        <p class="mb-0">
                            Patient profile ·
                            <?= htmlspecialchars($child->status) ?>
                        </p>

                    </div>

                </div>

                <a href="?page=edit-childred&id=<?= (int)$child->child_id ?>"
                   class="btn btn-outline-primary">

                    <i class="mdi mdi-pencil me-1"></i>
                    Edit Profile

                </a>

            </div>

            <div class="row g-3 mt-2">

                <div class="col-md-3">
                    <div class="data-field">
                        <small>First Name</small>
                        <strong><?= htmlspecialchars($child->first_name) ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Middle Name</small>
                        <strong>
                            <?= htmlspecialchars($child->middle_name ?: 'N/A') ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Last Name</small>
                        <strong><?= htmlspecialchars($child->last_name) ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Date of Birth</small>
                        <strong>
                            <?= date('F d, Y', strtotime($child->date_of_birth)) ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Age</small>
                        <strong><?= $ageText ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Sex</small>
                        <strong><?= htmlspecialchars($child->sex) ?></strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Blood Type</small>
                        <strong>
                            <?= htmlspecialchars($child->blood_type ?? 'Unknown') ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="data-field">
                        <small>Parent / Guardian</small>
                        <strong>
                            <?= htmlspecialchars($child->guardian_name ?? 'N/A') ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="data-field">
                        <small>Known Allergies</small>
                        <strong>
                            <?= htmlspecialchars($child->allergies ?: 'None recorded') ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="data-field">
                        <small>Medical History</small>
                        <strong>
                            <?= htmlspecialchars($child->medical_history ?: 'No information recorded') ?>
                        </strong>
                    </div>
                </div>

            </div>

            <div class="form-note mt-4">
                <i class="mdi mdi-information-outline me-1"></i>
                Medical information is only accessible to an authorized guardian.
            </div>

        </div>

    </div>

</main>
