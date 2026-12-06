<style>
    /* DOCTOR MAIN CONTENT */
.doctor-main {
    margin-left: 0;
    padding: 30px 24px 40px;
    min-height: calc(100vh - 72px);
    width: 100%;
    background: #f4f7fa;
}

.doctor-main .container-fluid {
    width: 100%;
    max-width: none;
}

.doctor-main h4 {
    font-size: 22px;
    font-weight: 700;
    color: #263248;
}

.doctor-main .dashboard-card {
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 9px;
    padding: 20px;
    height: 100%;
    box-shadow: 0 2px 8px rgba(30, 45, 70, .035);
}
/* STATISTICS */
.doctor-main .stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 115px;
}

.doctor-main .stat-label {
    color: #7d899a;
    font-size: 12px;
    margin-bottom: 8px;
}

.doctor-main .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #263248;
    line-height: 1.2;
    margin-bottom: 5px;
}

.doctor-main .stat-note {
    color: #929dad;
    font-size: 11px;
}

.doctor-main .stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.doctor-main .icon-blue {
    background: #eaf2ff;
    color: #4785e9;
}

.doctor-main .icon-orange {
    background: #fff3e4;
    color: #f4a43a;
}

.doctor-main .icon-green {
    background: #e8f8ef;
    color: #28b879;
}

.doctor-main .icon-red {
    background: #fff0f0;
    color: #ed6262;
}

/* SECTION HEADINGS */
.doctor-main .card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.doctor-main .card-heading h6 {
    font-size: 14px;
    font-weight: 700;
    color: #263248;
    margin: 0;
}

.doctor-main .view-all {
    font-size: 12px;
    color: #13aaa5;
    font-weight: 600;
    text-decoration: none;
}

/* TABLE */
.doctor-main .table {
    margin-bottom: 0;
    white-space: nowrap;
}

.doctor-main .table thead th {
    background: #f7f9fb;
    color: #7d899a;
    font-size: 11px;
    font-weight: 600;
    padding: 13px 12px;
    border-bottom: 1px solid #edf0f4;
}

.doctor-main .table tbody td {
    color: #536174;
    font-size: 12px;
    padding: 14px 12px;
    border-color: #edf0f4;
    vertical-align: middle;
}

.doctor-main .patient-name {
    font-weight: 600;
    color: #29364c;
}

.doctor-main .patient-subtitle {
    font-size: 10px;
    color: #929dad;
    margin-top: 3px;
}

/* STATUS */
.doctor-main .status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.doctor-main .status-pending {
    background: #fff4df;
    color: #d99323;
}

.doctor-main .status-confirmed {
    background: #e7f8ef;
    color: #249e65;
}

.doctor-main .status-completed {
    background: #eaf2ff;
    color: #3977d2;
}

.doctor-main .status-cancelled {
    background: #fff0f0;
    color: #dc6262;
}

.doctor-main .status-rescheduled {
    background: #e7f7fa;
    color: #1595a8;
}

/* ACTION BUTTON */
.doctor-main .action-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #e9edf2;
    background: #fff;
    color: #657386;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.doctor-main .action-btn:hover {
    color: #109c96;
    border-color: #109c96;
}

/* UPCOMING APPOINTMENTS */
.doctor-main .appointment-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 0;
    border-bottom: 1px solid #edf0f4;
}

.doctor-main .appointment-item:last-child {
    border-bottom: none;
}

.doctor-main .appointment-time {
    min-width: 67px;
    font-size: 11px;
    font-weight: 700;
    color: #109c96;
}

.doctor-main .appointment-details {
    flex: 1;
    min-width: 0;
}

.doctor-main .appointment-details h6 {
    font-size: 12px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #29364c;
}

.doctor-main .appointment-details p {
    font-size: 10px;
    color: #929dad;
    margin: 0;
}

/* WEEKLY SCHEDULE */
.doctor-main .schedule-day {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 0;
    border-bottom: 1px solid #edf0f4;
    font-size: 12px;
}

.doctor-main .schedule-day:last-child {
    border-bottom: none;
}

.doctor-main .schedule-day strong {
    width: 90px;
    color: #344054;
}

.doctor-main .schedule-time {
    flex: 1;
    color: #7d899a;
}

/* ANNOUNCEMENTS */
.doctor-main .announcement-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #edf0f4;
}

.doctor-main .announcement-item:last-child {
    border-bottom: none;
}

.doctor-main .announcement-icon {
    min-width: 36px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.doctor-main .announcement-item h6 {
    font-size: 12px;
    font-weight: 600;
    color: #29364c;
    margin-bottom: 5px;
}

.doctor-main .announcement-item p {
    font-size: 10px;
    color: #929dad;
    margin-bottom: 4px;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .doctor-main {
        padding: 25px 15px;
    }
}

@media (max-width: 576px) {
    .doctor-main {
        padding: 20px 10px;
    }

    .doctor-main .stat-card {
        min-height: 100px;
    }

    .doctor-main .schedule-day {
        flex-wrap: wrap;
    }

    .doctor-main .schedule-day strong {
        width: 75px;
    }
}
</style>

<main class="doctor-main">

    <div class="container-fluid px-4">

        <!-- Page Heading -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Doctor Dashboard</h4>
                <p class="text-muted mb-0">
                    Welcome back,
                    <?= htmlspecialchars($doctor->fullname ?? 'Doctor', ENT_QUOTES, 'UTF-8') ?>!
                </p>
            </div>

            <div class="text-muted small">
                Dashboard / Overview
            </div>
        </div>

    <!-- STATISTICS -->
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div>
                    <div class="stat-label">Today's Appointments</div>
                    <div class="stat-value"><?= number_format($stats['todays_appointments'] ?? 0) ?></div>
                    <div class="stat-note">Scheduled for today</div>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="mdi mdi-calendar-check"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div>
                    <div class="stat-label">Pending Bookings</div>
                    <div class="stat-value"><?= number_format($stats['pending_bookings'] ?? 0) ?></div>
                    <div class="stat-note">Awaiting confirmation</div>
                </div>
                <div class="stat-icon icon-orange">
                    <i class="mdi mdi-clock-outline"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-value"><?= number_format($stats['completed_this_month'] ?? 0) ?></div>
                    <div class="stat-note">This month</div>
                </div>
                <div class="stat-icon icon-green">
                    <i class="mdi mdi-check-circle-outline"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div>
                    <div class="stat-label">Cancelled</div>
                    <div class="stat-value"><?= number_format($stats['cancelled_this_month'] ?? 0) ?></div>
                    <div class="stat-note">This month</div>
                </div>
                <div class="stat-icon icon-red">
                    <i class="mdi mdi-calendar-remove-outline"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- APPOINTMENTS AND UPCOMING -->
    <div class="row g-3 mb-4">

        <!-- RECENT APPOINTMENTS -->
        <div class="col-xl-8">
            <div class="dashboard-card">

                <div class="card-heading">
                    <h6>New / Pending Bookings</h6>
                    <a href="doctor-appointments" class="view-all">
                        View All <i class="mdi mdi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Service</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($pending_appointments)): ?>
                                <?php foreach ($pending_appointments as $appointment): ?>
                                    <?php
                                        $patient_name = trim(
                                            ($appointment->first_name ?? '') . ' ' .
                                            ($appointment->middle_name ?? '') . ' ' .
                                            ($appointment->last_name ?? '')
                                        );
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="patient-name"><?= htmlspecialchars($patient_name, ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="patient-subtitle">Child Patient</div>
                                        </td>
                                        <td><?= htmlspecialchars($appointment->reason ?: 'General Consultation', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?= date('F d, Y', strtotime($appointment->appointment_date)) ?>
                                            <div class="patient-subtitle"><?= date('h:i A', strtotime($appointment->start_time)) ?></div>
                                        </td>
                                        <td><span class="status status-pending"><?= htmlspecialchars($appointment->status, ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td>
                                            <button type="button" class="action-btn" title="View Appointment" disabled>
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No pending bookings found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <!-- UPCOMING APPOINTMENTS -->
        <div class="col-xl-4">
            <div class="dashboard-card">

                <div class="card-heading">
                    <h6>Upcoming Appointments</h6>
                    {{-- <a href="doctor-calendar" class="view-all">Calendar</a> --}}
                </div>

                <?php if (!empty($upcoming_appointments)): ?>
                    <?php foreach ($upcoming_appointments as $appointment): ?>
                        <?php
                            $patient_name = trim(
                                ($appointment->first_name ?? '') . ' ' .
                                ($appointment->middle_name ?? '') . ' ' .
                                ($appointment->last_name ?? '')
                            );
                        ?>
                        <div class="appointment-item">
                            <div class="appointment-time">
                                <?= date('h:i A', strtotime($appointment->start_time)) ?>
                            </div>
                            <div class="appointment-details">
                                <h6><?= htmlspecialchars($patient_name, ENT_QUOTES, 'UTF-8') ?></h6>
                                <p><?= date('F d, Y', strtotime($appointment->appointment_date)) ?></p>
                            </div>
                            <span class="status status-confirmed">Confirmed</span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        No upcoming confirmed appointments.
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- SCHEDULE AND ANNOUNCEMENTS -->
    <div class="row g-3">


    <!-- MY WEEKLY SCHEDULE -->
    <div class="col-xl-6">
        <div class="dashboard-card">

            <div class="card-heading">
                <h6>My Weekly Schedule</h6>
                <a href="manage-schedule" class="view-all">
                    Manage Schedule
                </a>
            </div>

            <?php
                // Database day_of_week mapping
                $days = [
                    1 => 'Monday',
                    2 => 'Tuesday',
                    3 => 'Wednesday',
                    4 => 'Thursday',
                    5 => 'Friday',
                    6 => 'Saturday',
                    7 => 'Sunday'
                ];

                $schedule_days = [];

                foreach (($schedules ?? []) as $schedule) {
                    $schedule_days[(int) $schedule->day_of_week] = $schedule;
                }
            ?>

            <?php foreach ($days as $day_number => $day): ?>
                <?php
                    $schedule = $schedule_days[$day_number] ?? null;

                    $is_active = $schedule &&
                        strtolower($schedule->status) === 'active';
                ?>

                <div class="schedule-day">
                    <strong><?= htmlspecialchars($day) ?></strong>

                    <?php if ($is_active): ?>
                        <span class="schedule-time">
                            <?= date('h:i A', strtotime($schedule->start_time)) ?>
                            -
                            <?= date('h:i A', strtotime($schedule->end_time)) ?>
                        </span>

                        <span class="status status-confirmed">
                            Active
                        </span>
                    <?php else: ?>
                        <span class="schedule-time">
                            Not Available
                        </span>

                        <span class="status status-cancelled">
                            Off
                        </span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        </div>
    </div>


        <!-- ANNOUNCEMENTS -->
        <div class="col-xl-6">
            <div class="dashboard-card">

                <div class="card-heading">
                    <h6>Announcements</h6>
                    <a href="doctor-announcements" class="view-all">
                        View All
                    </a>
                </div>

                <div class="announcement-item">
                    <div class="announcement-icon"
                         style="background:#fff0f0;color:#ed6262;">
                        <i class="mdi mdi-alert-circle-outline"></i>
                    </div>
                    <div>
                        <h6>Clinic Closed on Independence Day</h6>
                        <p>Advisory • All Users</p>
                        <p>June 12, 2026</p>
                    </div>
                </div>

                <div class="announcement-item">
                    <div class="announcement-icon"
                         style="background:#e7f8ef;color:#28b879;">
                        <i class="mdi mdi-heart-pulse"></i>
                    </div>
                    <div>
                        <h6>Free Blood Pressure Screening</h6>
                        <p>Promotion • Patients</p>
                        <p>June 05, 2026</p>
                    </div>
                </div>

                <div class="announcement-item">
                    <div class="announcement-icon"
                         style="background:#eaf2ff;color:#4785e9;">
                        <i class="mdi mdi-information-outline"></i>
                    </div>
                    <div>
                        <h6>New Pediatric Specialist Available</h6>
                        <p>Information • Patients</p>
                        <p>June 01, 2026</p>
                    </div>
                </div>

                <div class="announcement-item">
                    <div class="announcement-icon"
                         style="background:#fff3e4;color:#f4a43a;">
                        <i class="mdi mdi-calendar"></i>
                    </div>
                    <div>
                        <h6>Annual Medical Mission</h6>
                        <p>Event • All Users</p>
                        <p>July 01, 2026</p>
                    </div>
                </div>

            </div>
        </div>

    </div>

    </div>

</main>