<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2"><div><h3 class="fw-bold mb-1">Billing &amp; Transactions</h3><p class="text-muted mb-0">Review invoices, balances, and posted payments.</p></div><button class="btn btn-outline-primary" id="btn-refresh-billing"><i class="ri-refresh-line me-1"></i>Refresh</button></div>
    <div class="card border-0 shadow-sm mb-3"><div class="card-body"><div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Billing Date From</label><input type="date" class="form-control" id="bill-date-from"></div>
        <div class="col-md-3"><label class="form-label">Billing Date To</label><input type="date" class="form-control" id="bill-date-to"></div>
        <div class="col-md-3"><label class="form-label">Payment Status</label><select class="form-select" id="bill-status"><option value="">All statuses</option><option>Unpaid</option><option>Partially Paid</option><option>Paid</option><option>Cancelled</option></select></div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary" id="btn-filter-billing">Apply Filters</button></div>
    </div></div></div>
    <div id="billing-transactions-content"><div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading billing records...</div></div>
</div>
<div class="modal fade" id="billing-details-modal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Invoice Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="billing-details-body"></div></div></div></div>
