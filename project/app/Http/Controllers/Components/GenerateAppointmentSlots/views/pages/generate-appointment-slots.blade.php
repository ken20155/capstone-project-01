<style>

/* Generation Information Step Icons */
.step-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #e8f4fd;
    color: #159be8;
    border-radius: 8px;
    font-size: 21px;
}

</style>
<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    {{-- <h5 class="mb-1 fw-bold">GENERATE APPOINTMENT SLOTS</h5> --}}
                    <p class="text-muted mb-0">
                        Generate available appointment slots based on your saved schedule.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- SLOT SUMMARY -->
    <div class="row mb-4">

        <div class="col-xl-4 col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Available Slots</p>
                            <h3 class="mb-0 fw-bold text-success" id="available-slots">
                                0
                            </h3>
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

        <div class="col-xl-4 col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Booked Slots</p>
                            <h3 class="mb-0 fw-bold text-primary" id="booked-slots">
                                0
                            </h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-primary-subtle text-primary rounded">
                                <i class="mdi mdi-calendar-clock font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Total Generated Slots</p>
                            <h3 class="mb-0 fw-bold text-dark" id="total-slots">
                                0
                            </h3>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-dark rounded">
                                <i class="mdi mdi-calendar-multiple font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- GENERATE SLOTS -->
    <div class="row">

        <!-- GENERATION FORM -->
        <div class="col-xl-5 col-lg-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-calendar-plus text-primary me-1"></i>
                        Generate New Slots
                    </h5>
                </div>

                <div class="card-body">

                    <div class="alert alert-info" role="alert">
                        <i class="mdi mdi-information-outline me-1"></i>
                        Appointment slots will automatically follow your
                        saved working days, working hours, breaks, and slot duration.
                    </div>

                    <form id="generate-slots-form">

                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date"
                                   class="form-control"
                                   name="start_date"
                                   id="start-date"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date"
                                   class="form-control"
                                   name="end_date"
                                   id="end-date"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Appointment Duration</label>
                            <input type="text"
                                   class="form-control"
                                   id="slot-duration"
                                   value="Based on your saved schedule"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Schedule Information</label>

                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Working Days</span>
                                    <strong id="working-days">-</strong>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Working Hours</span>
                                    <strong id="working-hours">-</strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Schedule Status</span>
                                    <span class="badge bg-success" id="schedule-status">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning small">
                            <i class="mdi mdi-alert-outline me-1"></i>
                            Existing booked slots will not be overwritten.
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset"
                                    class="btn btn-light"
                                    id="reset-generation">
                                Reset
                            </button>

                            <button type="submit"
                                    class="btn btn-primary"
                                    id="generate-slots">
                                <i class="mdi mdi-calendar-plus me-1"></i>
                                Generate Slots
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>


        <!-- GENERATION INFORMATION -->
        <div class="col-xl-7 col-lg-7 mb-4">
            <div class="card shadow-sm h-100">

                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-information-outline text-primary me-1"></i>
                        How Slot Generation Works
                    </h5>
                </div>

                <div class="card-body">

                    <!-- STEP 1 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="step-icon me-3">
                            <i class="mdi mdi-calendar-range"></i>
                        </div>

                        <div>
                            <h6 class="mb-1">Select Date Range</h6>
                            <p class="text-muted mb-0">
                                Choose the start and end dates for your appointment availability.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="step-icon me-3">
                            <i class="mdi mdi-clock-time-four-outline"></i>
                        </div>

                        <div>
                            <h6 class="mb-1">Follow Saved Schedule</h6>
                            <p class="text-muted mb-0">
                                The system uses your configured working days,
                                working hours, breaks, and appointment duration.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="step-icon me-3">
                            <i class="mdi mdi-calendar-plus"></i>
                        </div>

                        <div>
                            <h6 class="mb-1">Generate Appointment Slots</h6>
                            <p class="text-muted mb-0">
                                The system automatically creates individual
                                appointment slots within your selected date range.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 4 -->
                    <div class="d-flex align-items-start">
                        <div class="step-icon me-3">
                            <i class="mdi mdi-account-check-outline"></i>
                        </div>

                        <div>
                            <h6 class="mb-1">Accept Patient Bookings</h6>
                            <p class="text-muted mb-0">
                                Generated available slots can now be used by
                                patients when booking appointments.
                            </p>
                        </div>
                    </div>

                    <hr>

                    <!-- SLOT STATUS LEGEND -->
                    <h6 class="mb-3">Slot Status Legend</h6>

                    <div class="d-flex flex-wrap gap-3">

                        <span>
                            <i class="mdi mdi-circle text-success me-1"></i>
                            Available
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-primary me-1"></i>
                            Booked
                        </span>

                        <span>
                            <i class="mdi mdi-circle text-secondary me-1"></i>
                            Unavailable
                        </span>

                    </div>

                </div>
            </div>
        </div>


    </div>

</div>

<!-- GENERATED APPOINTMENT SLOTS -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">

            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="card-title mb-1">
                            <i class="mdi mdi-calendar-clock text-primary me-1"></i>
                            Generated Appointment Slots
                        </h5>
                        <p class="text-muted mb-0">
                            View your generated appointment availability.
                        </p>
                    </div>

                    <button type="button"
                            class="btn btn-light btn-sm"
                            id="refresh-slots">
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
                               id="filter-start-date">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">End Date</label>
                        <input type="date"
                               class="form-control form-control-sm"
                               id="filter-end-date">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">Status</label>
                        <select class="form-select form-select-sm" id="filter-slot-status">
                            <option value="">All Status</option>
                            <option value="Available">Available</option>
                            <option value="Booked">Booked</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-2 d-flex align-items-end gap-2">
                        <button type="button"
                                class="btn btn-primary btn-sm"
                                id="filter-slots">
                            <i class="mdi mdi-filter-outline me-1"></i>
                            Filter
                        </button>

                        <button type="button"
                                class="btn btn-light btn-sm"
                                id="clear-slot-filters">
                            Clear
                        </button>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Appointment Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody id="generated-slots-list">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="mdi mdi-loading mdi-spin me-1"></i>
                                    Loading appointment slots...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted" id="slots-count">
                        Showing 0 slots
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>
