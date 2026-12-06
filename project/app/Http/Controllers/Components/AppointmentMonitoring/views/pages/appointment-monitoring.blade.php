<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2"><div><h3 class="fw-bold mb-1">Appointment Monitoring</h3><p class="text-muted mb-0">View and filter clinic appointment schedules.</p></div><button class="btn btn-outline-primary" id="btn-refresh-appointments"><i class="ri-refresh-line me-1"></i>Refresh</button></div>
    <div class="card border-0 shadow-sm mb-3"><div class="card-body"><div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Date From</label><input type="date" class="form-control" id="appt-date-from"></div>
        <div class="col-md-3"><label class="form-label">Date To</label><input type="date" class="form-control" id="appt-date-to"></div>
        <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" id="appt-status"><option value="">All statuses</option><option>Pending</option><option>Confirmed</option><option>Completed</option><option>Cancelled</option><option>Rejected</option><option>No Show</option></select></div>
        <div class="col-md-3"><label class="form-label">Doctor</label><select class="form-select" id="appt-doctor"><option value="">All doctors</option></select></div>
        <div class="col-md-1 d-grid"><button class="btn btn-primary" id="btn-filter-appointments">Apply</button></div>
    </div></div></div>
    <div id="appointment-monitoring-content"><div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading appointments...</div></div>
</div>
