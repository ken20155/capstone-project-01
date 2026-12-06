
<style>
    .schedule-main {
        padding: 25px 24px 110px;
        background: #f4f7fa;
        min-height: calc(100vh - 72px);
    }

    .schedule-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(30,45,70,.035);
        height: auto;
    }

    .schedule-title {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 5px;
    }

    .schedule-description {
        font-size: 12px;
        color: #8994a5;
        margin-bottom: 20px;
    }

    .day-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .day-row:last-child {
        border-bottom: 0;
    }

    .day-name {
        font-size: 13px;
        font-weight: 600;
        color: #344054;
        min-width: 100px;
    }

    .day-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }

    .day-controls .form-control {
        max-width: 145px;
        font-size: 12px;
        padding: 8px 10px;
    }

    .day-off {
        font-size: 11px;
        color: #a0a8b5;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #536174;
    }

    .form-control, .form-select {
        border-color: #e3e8ef;
        border-radius: 6px;
        font-size: 13px;
        min-height: 40px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #16b8b0;
        box-shadow: 0 0 0 .15rem rgba(22,184,176,.12);
    }

    .schedule-badge {
        font-size: 10px;
        padding: 5px 9px;
        border-radius: 20px;
        font-weight: 600;
    }

    .schedule-active {
        color: #249e65;
        background: #e7f8ef;
    }

    .schedule-inactive {
        color: #dc6262;
        background: #fff0f0;
    }

    .schedule-summary {
        background: #f0faf9;
        border: 1px solid #d9f1ef;
        border-radius: 8px;
        padding: 16px;
    }

    .summary-number {
        font-size: 22px;
        font-weight: 700;
        color: #109c96;
    }

    .summary-label {
        font-size: 11px;
        color: #7d899a;
    }

    .btn-schedule {
        background: #16b8b0;
        color: #fff;
        border: 1px solid #16b8b0;
        border-radius: 6px;
        padding: 9px 18px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-schedule:hover {
        background: #109c96;
        color: #fff;
    }

    .btn-cancel {
        background: #fff;
        color: #667085;
        border: 1px solid #e3e8ef;
        border-radius: 6px;
        padding: 9px 18px;
        font-size: 12px;
    }

    .schedule-note {
        font-size: 11px;
        color: #8490a3;
        line-height: 1.6;
    }

    @media(max-width: 767px) {
        .schedule-main {
            padding: 20px 12px;
        }

        .day-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .day-controls {
            width: 100%;
            flex-wrap: wrap;
        }

        .day-controls .form-control {
            flex: 1;
            min-width: 110px;
        }
    }
</style>


<?php

// ==========================================
// PREPARE SAVED SCHEDULE DATA
// ==========================================

$schedule_days = [];

$schedules = $schedules ?: [];

foreach ($schedules as $schedule) {
    $schedule_days[$schedule->day_of_week] = $schedule;
}

$settings = $settings ?: null;

// Default values
$slot_duration = 30;
$break_start = '';
$break_end = '';
$schedule_status = 'Active';

// Load saved settings
if ($settings) {
    $break_start = $settings->break_start ?? '';
    $break_end = $settings->break_end ?? '';
}

// Load appointment duration and schedule status
if (!empty($schedules)) {

    $slot_duration = $schedules[0]->slot_duration ?? 30;

    // Overall status: Active if at least one day is Active
    $schedule_status = 'Inactive';

    foreach ($schedules as $schedule) {
        if ($schedule->status === 'Active') {
            $schedule_status = 'Active';
            break;
        }
    }
}

// Weekdays
$weekdays = [
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday',
    7 => 'Sunday'
];

// ==========================================
// PREPARE BREAK PERIODS
// ==========================================

$breaks = $breaks ?: [];

// Convert database objects or arrays into consistent objects
$breaks = array_map(function ($break) {
    return is_array($break) ? (object) $break : $break;
}, $breaks);

// Compatibility with old single-break settings
if (empty($breaks) && $settings) {

    if (!empty($settings->break_start) && !empty($settings->break_end)) {

        $breaks[] = (object) [
            'break_start' => $settings->break_start,
            'break_end' => $settings->break_end
        ];
    }
}

// Show one empty break row if no saved breaks exist
if (empty($breaks)) {

    $breaks[] = (object) [
        'break_start' => '',
        'break_end' => ''
    ];
}

?>

<main class="schedule-main">

    <div class="container-fluid px-0">

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h4 class="fw-bold mb-1">Manage My Schedule</h4>

                <p class="text-muted small mb-0">
                    Set your weekly availability and appointment hours.
                </p>
            </div>

        </div>

        <form id="submit-form">

            <div class="row g-3">

                <!-- LEFT: WEEKLY SCHEDULE -->
                <div class="col-xl-8">

                    <div class="schedule-card">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <div>
                                <h6 class="schedule-title">Weekly Availability</h6>

                                <p class="schedule-description mb-0">
                                    Select the days and hours you are available.
                                </p>
                            </div>

                            <span class="schedule-badge schedule-active">
                                <i class="mdi mdi-check-circle-outline me-1"></i>
                                Weekly Schedule
                            </span>

                        </div>

                        <!-- MONDAY TO SUNDAY -->
                        <?php foreach ($weekdays as $day_number => $day_name): ?>

                            <?php

                                $day_schedule = $schedule_days[$day_number] ?? null;

                                $is_enabled = (
                                    $day_schedule &&
                                    $day_schedule->status === 'Active'
                                );

                                $start_time = $day_schedule->start_time ?? '09:00';
                                $end_time = $day_schedule->end_time ?? '17:00';

                            ?>

                            <div class="day-row">

                                <div class="day-name">
                                    <?= htmlspecialchars($day_name) ?>
                                </div>

                                <div class="day-controls">

                                    <!-- DAY TOGGLE -->
                                    <div class="form-check form-switch mb-0">

                                        <input
                                            class="form-check-input day-toggle"
                                            type="checkbox"
                                            name="days[<?= $day_number ?>][enabled]"
                                            value="1"
                                            <?= $is_enabled ? 'checked' : '' ?>
                                        >

                                    </div>

                                    <!-- START TIME -->
                                    <input
                                        type="time"
                                        class="form-control day-time"
                                        name="days[<?= $day_number ?>][start_time]"
                                        value="<?= htmlspecialchars(substr((string) $start_time, 0, 5)) ?>"
                                        <?= !$is_enabled ? 'disabled' : '' ?>
                                    >

                                    <span class="text-muted small">to</span>

                                    <!-- END TIME -->
                                    <input
                                        type="time"
                                        class="form-control day-time"
                                        name="days[<?= $day_number ?>][end_time]"
                                        value="<?= htmlspecialchars(substr((string) $end_time, 0, 5)) ?>"
                                        <?= !$is_enabled ? 'disabled' : '' ?>
                                    >

                                </div>

                            </div>

                        <?php endforeach; ?>

                        <div class="schedule-note mt-3">
                            <i class="mdi mdi-information-outline me-1"></i>
                            Toggle a day on to make it available for patient appointments.
                        </div>

                    </div>

                </div>

                <!-- RIGHT: APPOINTMENT SETTINGS -->
                <div class="col-xl-4">

                    <div class="schedule-card mb-3">

                        <h6 class="schedule-title">Appointment Settings</h6>

                        <p class="schedule-description">
                            Configure how patients can book your available hours.
                        </p>

                        <!-- APPOINTMENT DURATION -->
                        <div class="mb-3">

                            <label class="form-label">
                                Appointment Duration
                            </label>

                            <select name="slot_duration" class="form-select">

                                <?php foreach ([15, 30, 45, 60] as $duration): ?>

                                    <option
                                        value="<?= $duration ?>"
                                        <?= ((int) $slot_duration === $duration) ? 'selected' : '' ?>
                                    >
                                        <?= $duration ?> Minutes
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <hr>

                        <!-- BREAK PERIODS -->
                        <div class="mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <div>
                                    <label class="form-label fw-semibold mb-0">
                                        Break Periods
                                    </label>

                                    <small class="text-muted d-block">
                                        Add your unavailable hours.
                                    </small>
                                </div>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    id="add-break"
                                >
                                    <i class="mdi mdi-plus me-1"></i>
                                    Add Break
                                </button>

                            </div>

                            <div id="break-container">

                                <?php foreach ($breaks as $index => $break): ?>

                                    <div class="break-item border rounded p-3 mb-2">

                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                            <span class="fw-semibold small break-label">
                                                Break <?= $index + 1 ?>
                                            </span>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-link text-danger remove-break p-0"
                                                title="Remove Break"
                                            >
                                                <i class="mdi mdi-delete-outline fs-5"></i>
                                            </button>

                                        </div>

                                        <div class="row g-2">

                                            <div class="col-6">

                                                <label class="form-label small">
                                                    Break Start
                                                </label>

                                                <input
                                                    type="time"
                                                    class="form-control break-time"
                                                    name="breaks[<?= $index ?>][start_time]"
                                                    value="<?= htmlspecialchars(substr((string) ($break->break_start ?? ''), 0, 5)) ?>"
                                                    required
                                                >

                                            </div>

                                            <div class="col-6">

                                                <label class="form-label small">
                                                    Break End
                                                </label>

                                                <input
                                                    type="time"
                                                    class="form-control break-time"
                                                    name="breaks[<?= $index ?>][end_time]"
                                                    value="<?= htmlspecialchars(substr((string) ($break->break_end ?? ''), 0, 5)) ?>"
                                                    required
                                                >

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <small class="text-muted">
                                Break periods apply to all available days.
                            </small>

                        </div>

                        <hr>

                        <!-- SCHEDULE STATUS -->
                        <div class="mb-3">

                            <label class="form-label">
                                Schedule Status
                            </label>

                            <select name="status" class="form-select">

                                <option
                                    value="Active"
                                    <?= $schedule_status === 'Active' ? 'selected' : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="Inactive"
                                    <?= $schedule_status === 'Inactive' ? 'selected' : '' ?>
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- SCHEDULE SUMMARY -->
                    <div class="schedule-summary">

                        <h6 class="schedule-title mb-3">
                            Schedule Summary
                        </h6>

                        <div class="row g-3">

                            <div class="col-6">

                                <div class="summary-number" id="active-days">
                                    0
                                </div>

                                <div class="summary-label">
                                    Available Days
                                </div>

                            </div>

                            <div class="col-6">

                                <div class="summary-number" id="weekly-hours">
                                    0
                                </div>

                                <div class="summary-label">
                                    Weekly Hours
                                </div>

                            </div>

                        </div>

                        <hr style="border-color:#d9efed;">

                        <div class="schedule-note">
                            <i class="mdi mdi-calendar-check me-1"></i>
                            Your schedule will be used to generate available appointment slots.
                        </div>

                    </div>

                </div>

            </div>

            <!-- ACTION BUTTONS -->
            <div class="d-flex justify-content-end gap-2 mt-4">

                <button type="button" id = "reset-all" class="btn-cancel">
                    Reset
                </button>

                <button type="submit" class="btn-schedule">
                    <i class="mdi mdi-content-save-outline me-1"></i>
                    Save Schedule
                </button>

            </div>

        </form>

    </div>

</main>
