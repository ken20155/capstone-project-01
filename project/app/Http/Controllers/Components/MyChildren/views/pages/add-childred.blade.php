
<main class="patient-main">

    <div class="card module-card">
        <div class="card-body">

            <div class="section-title-row mb-4">
                <div>
                    <h5>Add Child Profile</h5>
                    <p>Create a patient profile for your child.</p>
                </div>

                <a href="my-children" class="btn btn-light">
                    <i class="mdi mdi-arrow-left me-1"></i>
                    Back
                </a>
            </div>

            <form id="submit-form">

                <input type="hidden" name="action" value="add-child">

                <h6 class="form-section-title">Basic Information</h6>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">First Name *</label>
                        <input type="text"
                               name="first_name"
                               class="form-control"
                               placeholder="Enter first name"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Middle Name</label>
                        <input type="text"
                               name="middle_name"
                               class="form-control"
                               placeholder="Optional">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Last Name *</label>
                        <input type="text"
                               name="last_name"
                               class="form-control"
                               placeholder="Enter last name"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Date of Birth *</label>
                        <input type="date"
                               name="date_of_birth"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Sex *</label>
                        <select name="sex" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Blood Type</label>
                        <select name="blood_type" class="form-select">
                            <option value="">Select blood type</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="Unknown">Unknown</option>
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
                                  rows="3"
                                  placeholder="Enter known allergies, if any"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Medical History</label>
                        <textarea name="medical_history"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Relevant medical history, if any"></textarea>
                    </div>

                </div>

                <div class="form-note mt-3">
                    <i class="mdi mdi-information-outline me-1"></i>
                    Only provide information you are authorized to share for this patient.
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="my-children" class="btn btn-light">
                        Cancel
                    </a>

                    <button class="btn btn-primary" type="submit">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        Save Child Profile
                    </button>

                </div>

            </form>

        </div>
    </div>

</main>
