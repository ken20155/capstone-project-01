<div class="container-fluid py-3">
    <div class="mb-3"><h3 class="fw-bold mb-1">Administrative Reports</h3><p class="text-muted mb-0">Generate appointment and billing reports for a selected date range.</p></div>
    <div class="card border-0 shadow-sm mb-3"><div class="card-body"><div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Report Type</label><select class="form-select" id="report-type"><option value="appointments">Appointment Report</option><option value="billing">Billing Report</option></select></div>
        <div class="col-md-3"><label class="form-label">Date From</label><input type="date" class="form-control" id="report-date-from"></div>
        <div class="col-md-3"><label class="form-label">Date To</label><input type="date" class="form-control" id="report-date-to"></div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary" id="btn-generate-report"><i class="ri-file-chart-line me-1"></i>Generate Report</button></div>
    </div></div></div>
    <div id="administrative-reports-content"><div class="text-center py-5 text-muted">Select report filters and click Generate Report.</div></div>
</div>
