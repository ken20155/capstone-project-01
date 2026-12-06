<div class="container-fluid py-3" id="clinicStaffPage">
 <div class="d-flex justify-content-between align-items-center mb-4"><div><h4 class="mb-1">Clinic Staff</h4><div class="text-muted">Clinic operations and front-desk management</div></div><button class="btn btn-outline-primary" id="btnRefreshStaff">Refresh</button></div>
 <ul class="nav nav-tabs mb-3" role="tablist">
  <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#staffDashboard" type="button">Dashboard</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#staffAppointments" type="button">Appointments</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#staffPatients" type="button">Patients</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#staffServices" type="button">Services</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#staffBilling" type="button">Billing & Payments</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#staffReports" type="button">Reports</button></li>
 </ul>
 <div class="tab-content">
  <div class="tab-pane fade show active" id="staffDashboard">
   <div class="row g-3 mb-3">
    <div class="col-md"><div class="card"><div class="card-body"><small class="text-muted">Today's Appointments</small><h3 id="dashAppointments">0</h3></div></div></div>
    <div class="col-md"><div class="card"><div class="card-body"><small class="text-muted">Pending Appointments</small><h3 id="dashPending">0</h3></div></div></div>
    <div class="col-md"><div class="card"><div class="card-body"><small class="text-muted">Active Patients</small><h3 id="dashPatients">0</h3></div></div></div>
    <div class="col-md"><div class="card"><div class="card-body"><small class="text-muted">Unpaid Invoices</small><h3 id="dashUnpaid">0</h3></div></div></div>
    <div class="col-md"><div class="card"><div class="card-body"><small class="text-muted">Today's Collections</small><h3 id="dashCollections">₱0.00</h3></div></div></div>
   </div>
   <div class="card"><div class="card-header bg-white fw-semibold">Today's Appointments</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Time</th><th>Appointment #</th><th>Patient</th><th>Doctor</th><th>Status</th></tr></thead><tbody id="dashboardAppointmentRows"><tr><td colspan="5" class="text-center text-muted">Loading...</td></tr></tbody></table></div></div>
  </div>
  <div class="tab-pane fade" id="staffAppointments"><div class="card"><div class="card-body">
   <div class="row g-2 mb-3"><div class="col-md-3"><input type="date" class="form-control" id="appointmentFilterDate"></div><div class="col-md-3"><select class="form-select" id="appointmentFilterStatus"><option value="">All Statuses</option><option>Pending</option><option>Confirmed</option><option>Completed</option><option>Cancelled</option><option>Rejected</option><option>No Show</option></select></div><div class="col-md-4"><input class="form-control" id="appointmentSearch" placeholder="Search appointment, patient, parent"></div><div class="col-md-2 d-grid"><button class="btn btn-primary" id="btnSearchAppointments">Search</button></div></div>
   <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Date / Time</th><th>Appointment #</th><th>Patient</th><th>Parent</th><th>Doctor</th><th>Status</th><th>Action</th></tr></thead><tbody id="appointmentRows"><tr><td colspan="7" class="text-center text-muted">Load appointments.</td></tr></tbody></table></div>
  </div></div></div>
  <div class="tab-pane fade" id="staffPatients"><div class="card"><div class="card-body">
   <div class="row g-2 mb-3"><div class="col-md-9"><input class="form-control" id="patientSearch" placeholder="Search patient, parent, phone"></div><div class="col-md-3 d-grid"><button class="btn btn-primary" id="btnSearchPatients">Search Patients</button></div></div>
   <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Patient</th><th>Birth Date</th><th>Sex</th><th>Blood Type</th><th>Parent</th><th>Contact</th><th>Allergies</th></tr></thead><tbody id="patientRows"><tr><td colspan="7" class="text-center text-muted">Load patients.</td></tr></tbody></table></div>
  </div></div></div>
  <div class="tab-pane fade" id="staffServices"><div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Patient</th><th>Appointment #</th><th>Service</th><th>Qty</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead><tbody id="serviceRows"><tr><td colspan="7" class="text-center text-muted">Load services.</td></tr></tbody></table></div></div></div></div>
  <div class="tab-pane fade" id="staffBilling"><div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Invoice</th><th>Date</th><th>Patient</th><th>Parent</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Action</th></tr></thead><tbody id="billingRows"><tr><td colspan="9" class="text-center text-muted">Load invoices.</td></tr></tbody></table></div></div></div></div>
  <div class="tab-pane fade" id="staffReports"><div class="card"><div class="card-body">
   <div class="row g-2 mb-3"><div class="col-md-4"><label class="form-label">From</label><input type="date" class="form-control" id="reportDateFrom"></div><div class="col-md-4"><label class="form-label">To</label><input type="date" class="form-control" id="reportDateTo"></div><div class="col-md-4 d-flex align-items-end"><button class="btn btn-primary w-100" id="btnLoadReports">Generate Report</button></div></div>
   <h6>Appointment Summary</h6><div id="reportAppointmentSummary" class="mb-4 text-muted">Select a date range.</div><h6>Payment Collections</h6><p>Total: <strong id="reportTotalCollections">₱0.00</strong></p>
   <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th class="text-end">Collected</th></tr></thead><tbody id="reportCollectionRows"><tr><td colspan="2" class="text-center text-muted">No report loaded.</td></tr></tbody></table></div>
  </div></div></div>
 </div>
</div>
<div class="modal fade" id="staffPaymentModal" tabindex="-1"><div class="modal-dialog"><form class="modal-content" id="staffPaymentForm">
 <div class="modal-header"><h5 class="modal-title">Record Manual Payment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
 <div class="modal-body"><input type="hidden" id="paymentBillingId">
  <div class="mb-2"><label class="form-label">Invoice</label><input class="form-control" id="paymentInvoiceNumber" readonly></div>
  <div class="mb-2"><label class="form-label">Remaining Balance</label><input class="form-control" id="paymentBalance" readonly></div>
  <div class="mb-2"><label class="form-label">Amount Received</label><input type="number" min="0.01" step="0.01" class="form-control" id="paymentAmount" required></div>
  <div class="mb-2"><label class="form-label">Payment Method</label><select class="form-select" id="paymentMethod"><option>Cash</option><option>Bank Transfer</option><option>Other</option></select></div>
  <div class="mb-2"><label class="form-label">Reference (optional)</label><input class="form-control" id="paymentReference" maxlength="100"></div>
  <div><label class="form-label">Remarks</label><textarea class="form-control" id="paymentRemarks" rows="2"></textarea></div>
 </div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Payment</button></div>
</form></div></div>
