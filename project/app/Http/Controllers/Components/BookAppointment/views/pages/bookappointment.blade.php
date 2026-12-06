<style>
    /* Available appointment dates */
#appointment_date .available-date a,
.available-date a {
    background: #d1fae5 !important;
    border: 1px solid #16a34a !important;
    color: #166534 !important;
    font-weight: 600;
    border-radius: 50%;
}

/* Disabled calendar dates */
.ui-datepicker-unselectable {
    opacity: 0.45;
}
</style>
<main class="patient-main">

    <!-- BOOKING STEPS -->
<div class="booking-progress">

    <div class="booking-progress-step active" id="step1Indicator">
        <div class="step-circle">
            <i class="mdi mdi-check"></i>
        </div>

        <div class="step-content">
            <strong>Patient & Schedule</strong>
            <small>Appointment Details</small>
        </div>
    </div>

    <div class="booking-progress-line"></div>

    <div class="booking-progress-step " id="step2Indicator">
        <div class="step-circle">2</div>

        <div class="step-content">
            <strong>Review</strong>
            <small>Confirm Details</small>
        </div>
    </div>

</div>


    <!-- ========================= -->
    <!-- STEP 1: BOOKING DETAILS -->
    <!-- ========================= -->

    <div id="bookingStep1">

        <form id="appointmentForm">


            <!-- PATIENT SELECTION -->
            <div class="card module-card mb-3">
                <div class="card-body">

                    <h5 class="mb-1">Select Patient</h5>

                    <p class="text-muted small">
                        Choose which child needs a consultation.
                    </p>

                    <div class="row g-3">

                        @forelse($children as $child)

                            <?php
                                $birthDate = \Carbon\Carbon::parse($child->date_of_birth);
                                $age = $birthDate->diff(\Carbon\Carbon::now());
                                
                                $ageText = $age->y > 0
                                    ? $age->y . ' years old'
                                    : $age->m . ' months old';

                                $fullName = trim(
                                    $child->first_name . ' ' .
                                    ($child->middle_name ?? '') . ' ' .
                                    $child->last_name
                                );
                            ?>

                            <div class="col-md-6">

                                <label class="select-profile">

                                    <input
                                        type="radio"
                                        name="patient"
                                        value="{{ $child->child_id }}"
                                        data-name="{{ $fullName }}"
                                        data-age="{{ $ageText }}"
                                        data-gender="{{ $child->sex }}"
                                        required
                                    >

                                    <span class="child-avatar {{ strtolower($child->sex) === 'female' ? 'pink' : 'blue' }}">
                                        <i class="mdi mdi-account-child"></i>
                                    </span>

                                    <span>
                                        <strong>{{ $fullName }}</strong>
                                        <small>
                                            {{ $ageText }} · {{ $child->sex }}
                                        </small>
                                    </span>

                                </label>

                            </div>

                        @empty

                            <div class="col-12">

                                <div class="alert alert-warning mb-0">
                                    <i class="mdi mdi-alert-outline me-1"></i>
                                    You don't have any active child profiles yet.
                                    Please add a child profile before booking an appointment.
                                </div>

                            </div>

                        @endforelse

                    </div>

                </div>
            </div>



            <!-- DOCTOR AND SCHEDULE -->
            <div class="card module-card mb-3">

                <div class="card-body">

                    <h5 class="mb-1">Doctor & Schedule</h5>

                    <p class="text-muted small">
                        Select your preferred doctor and available consultation date.
                    </p>

                    <div class="row g-3">


                    <!-- DOCTOR -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Select Doctor <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select"
                            id="doctor_id"
                            required
                            disabled
                        >

                            <option value="">Loading doctors...</option>

                        </select>

                    </div>



                        <!-- DATE -->
                        <div class="col-md-4">

                            <label class="form-label">
                                Available Date <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <input
                                    type="text"
                                    class="form-control"
                                    id="appointment_date"
                                    placeholder="Select doctor first"
                                    autocomplete="off"
                                    readonly
                                    required
                                    disabled
                                >

                                <span class="input-group-text">
                                    <i class="mdi mdi-calendar"></i>
                                </span>

                            </div>
  
                        </div>


                        <!-- TIME -->
                        <div class="col-md-4">

                            <label class="form-label">
                                Available Time <span class="text-danger">*</span>
                            </label>

                            <select class="form-select"
                                    id="appointment_time"
                                    required
                                    disabled>

                                <option value="">Select date first</option>

                            </select>

                        </div>


                        <!-- REASON -->
                        <div class="col-md-12">

                            <label class="form-label">
                                Reason for Appointment
                                <span class="text-danger">*</span>
                            </label>

                            <textarea
                                class="form-control"
                                id="appointment_reason"
                                rows="3"
                                placeholder="Briefly describe the reason for consultation"
                                required
                            ></textarea>

                        </div>

                    </div>

                </div>

            </div>


            <!-- NEXT BUTTON -->
            <div class="text-end">

                <button type="submit"
                        class="btn btn-primary">

                    Review & Submit Request

                    <i class="mdi mdi-arrow-right ms-1"></i>

                </button>

            </div>

        </form>

    </div>


    <!-- ========================= -->
    <!-- STEP 2: REVIEW -->
    <!-- ========================= -->

    <div id="bookingReview" style="display:none;">

        <div class="card module-card mb-3">

            <div class="card-body">

                <div class="mb-4">

                    <h5 class="mb-1">Review Your Appointment</h5>

                    <p class="text-muted small mb-0">
                        Please review your appointment details before submitting.
                    </p>

                </div>


                <!-- PATIENT INFORMATION -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-account-child"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Patient Information</h6>
                        <small class="text-muted">
                            Selected child profile
                        </small>
                    </div>

                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <span class="review-label">Patient Name</span>

                        <p class="review-value" id="review_patient"></p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Age / Gender</span>

                        <p class="review-value" id="review_age_gender"></p>

                    </div>

                </div>


                <hr class="my-4">


                <!-- DOCTOR AND SCHEDULE -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-doctor"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Doctor & Schedule</h6>
                        <small class="text-muted">
                            Consultation details
                        </small>
                    </div>

                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <span class="review-label">Doctor</span>

                        <p class="review-value" id="review_doctor"></p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Specialization</span>

                        <p class="review-value" id="review_specialization"></p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Date</span>

                        <p class="review-value" id="review_date"></p>

                    </div>

                    <div class="col-md-6">

                        <span class="review-label">Appointment Time</span>

                        <p class="review-value" id="review_time"></p>

                    </div>

                </div>


                <hr class="my-4">


                <!-- REASON -->
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="review-icon">
                        <i class="mdi mdi-text-box-outline"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Reason for Appointment</h6>
                        <small class="text-muted">
                            Consultation reason
                        </small>
                    </div>

                </div>

                <div class="bg-light rounded p-3">

                    <p class="mb-0" id="review_reason"></p>

                </div>


                <!-- INFORMATION -->
                <div class="alert alert-info mt-4 mb-0">

                    <i class="mdi mdi-information-outline me-1"></i>

                    Please ensure all information is correct before confirming your appointment.

                </div>

            </div>

        </div>


        <!-- REVIEW BUTTONS -->
        <div class="d-flex justify-content-between align-items-center gap-2 review-actions">

            <button type="button"
                    class="btn btn-light"
                    id="backToBooking">

                <i class="mdi mdi-arrow-left me-1"></i>

                Back / Edit

            </button>

            <button type="button"
                    class="btn btn-primary"
                    id="confirmBooking">

                Confirm Appointment

                <i class="mdi mdi-check ms-1"></i>

            </button>

        </div>

    </div>

</main>