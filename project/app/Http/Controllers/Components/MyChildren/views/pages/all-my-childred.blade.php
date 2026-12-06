
<main class="patient-main">

    <div class="card module-card">
        <div class="card-body">

            <div class="section-title-row">

                <div>
                    <h5>Patient Profiles</h5>
                    <p>View and manage children linked to your account.</p>
                </div>

                <a href="?page=add-childred" class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i>
                    Add Child Profile
                </a>

            </div>

            <div class="row g-3">

                <?php if (!empty($children)): ?>

                    <?php foreach ($children as $child): ?>

                        <?php
                            $birthDate = new DateTime($child->date_of_birth);
                            $today = new DateTime();
                            $age = $birthDate->diff($today);

                            $ageText = $age->y > 0
                                ? $age->y . ' years old'
                                : $age->m . ' months old';

                            $avatarClass = $child->sex === 'Female'
                                ? 'pink'
                                : 'blue';
                        ?>

                        <div class="col-md-6 col-xl-4">

                            <div class="profile-card">

                                <div class="d-flex align-items-center mb-3">

                                    <div class="child-avatar lg <?= $avatarClass ?>">
                                        <i class="mdi mdi-account-child"></i>
                                    </div>

                                    <div class="ms-3">

                                        <h6>
                                            <?= htmlspecialchars(
                                                $child->first_name . ' ' .
                                                ($child->middle_name ? $child->middle_name . ' ' : '') .
                                                $child->last_name
                                            ) ?>
                                        </h6>

                                        <small class="text-muted">
                                            <?= $ageText ?> ·
                                            <?= htmlspecialchars($child->sex) ?>
                                        </small>

                                    </div>

                                </div>

                                <div class="profile-meta">
                                    <span>Blood Type</span>
                                    <strong>
                                        <?= htmlspecialchars($child->blood_type ?? 'Unknown') ?>
                                    </strong>
                                </div>

                                <div class="profile-meta">
                                    <span>Status</span>
                                    <span class="badge-soft  <?= $child->status == 'Active' ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($child->status) ?>
                                    </span>
                                </div>

                                <div class="d-flex gap-2 mt-3">

                                    <a href="?page=view-childred&id=<?= (int)$child->child_id ?>"
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        View Profile
                                    </a>
                                    <a href="parent-medical-records"
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        View Medical Record
                                    </a>

                                    <a href="?page=edit-childred&id=<?= (int)$child->child_id ?>"
                                       class="btn btn-light btn-sm">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i class="mdi mdi-account-child-outline"
                               style="font-size: 48px; color: #94a3b8;"></i>

                            <h6 class="mt-3">No Patient Profiles Yet</h6>

                            <p class="text-muted">
                                Add your child's profile to get started.
                            </p>

                            <a href="?page=add-childred"
                               class="btn btn-primary">
                                <i class="mdi mdi-plus me-1"></i>
                                Add Child Profile
                            </a>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>

</main>
