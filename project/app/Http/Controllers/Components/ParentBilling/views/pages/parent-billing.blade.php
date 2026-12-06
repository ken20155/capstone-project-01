
<div class="container-fluid py-3" id="parent-billing-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Billing Information</h4>
            <p class="text-muted mb-0">
                View your child's invoices, outstanding balance, and payment history.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <label for="billing-child-select" class="form-label fw-semibold">
                Select Child
            </label>

            <select class="form-select" id="billing-child-select">
                <option value="">Select a child</option>

                @foreach($children as $child)
                    <option value="{{ $child->child_id }}">
                        {{ trim($child->first_name . ' ' .
                            ($child->middle_name ? $child->middle_name . ' ' : '') .
                            $child->last_name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div id="billing-content" class="d-none">

        <!-- Billing summary -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Invoices</p>
                        <h4 class="mb-0" id="billing-total-invoices">0</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Paid</p>
                        <h4 class="mb-0 text-success" id="billing-total-paid">
                            ₱0.00
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Outstanding Balance</p>
                        <h4 class="mb-0 text-danger" id="billing-outstanding">
                            ₱0.00
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        <!-- Invoice list -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Billing History</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Invoice Number</th>
                                <th>Billing Date</th>
                                <th>Due Date</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="billing-list">
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Select a child to view billing records.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Invoice details modal -->
    <div class="modal fade" id="billing-details-modal"
         tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">Invoice Details</h5>
                        <small class="text-muted" id="invoice-child-name"></small>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="billing-details-content">
                    <div class="text-center py-4">
                        Loading invoice details...
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>
