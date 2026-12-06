<div class="container-fluid clinic-queue-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div><h4 class="mb-1">Patient Queue</h4><div class="text-muted small">Check in arrived patients and manage today's queue.</div></div>
        <div class="d-flex align-items-center gap-2"><span class="badge bg-light text-dark border" id="queue-date-label"></span><button type="button" class="btn btn-outline-primary btn-sm" id="btn-refresh-queue">Refresh</button></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Waiting</div><h3 id="queue-count-waiting" class="mb-0">0</h3></div></div></div>
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">In Consultation</div><h3 id="queue-count-consulting" class="mb-0">0</h3></div></div></div>
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Skipped</div><h3 id="queue-count-skipped" class="mb-0">0</h3></div></div></div>
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Completed</div><h3 id="queue-count-completed" class="mb-0">0</h3></div></div></div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><div><h6 class="mb-0">Arrived Appointments</h6><small class="text-muted">Only confirmed appointments scheduled today appear here.</small></div><button type="button" class="btn btn-primary btn-sm" id="btn-refresh-eligible">Refresh Appointments</button></div>
        <div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Appointment No.</th><th>Patient</th><th>Parent</th><th>Doctor</th><th>Schedule</th><th></th></tr></thead><tbody id="eligible-appointments-body"><tr><td colspan="6" class="text-center text-muted py-4">Loading appointments...</td></tr></tbody></table></div></div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-header bg-white"><h6 class="mb-0">Today's Queue</h6><small class="text-muted">Queue number reuses the existing appointment number.</small></div><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Queue No.</th><th>Patient</th><th>Doctor</th><th>Appointment</th><th>Checked In</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody id="clinic-queue-body"><tr><td colspan="7" class="text-center text-muted py-4">Loading queue...</td></tr></tbody></table></div></div></div>
</div>
<script>window.clinicQueuePage = true;</script>
