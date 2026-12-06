
$(document).ready(function () {

    const $page = $('#parent-billing-page');
    const $childSelect = $('#billing-child-select');
    const $billingContent = $('#billing-content');

    if (!$page.length) {
        return;
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function formatCurrency(value) {
        return '₱' + Number(value || 0).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function formatDate(value) {
        if (!value) {
            return '—';
        }

        const date = new Date(value + 'T00:00:00');

        if (isNaN(date.getTime())) {
            return escapeHtml(value);
        }

        return date.toLocaleDateString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function statusBadge(status) {
        const classes = {
            'Paid': 'bg-success',
            'Partially Paid': 'bg-warning text-dark',
            'Unpaid': 'bg-danger',
            'Cancelled': 'bg-secondary'
        };

        const badgeClass = classes[status] || 'bg-secondary';

        return `<span class="badge ${badgeClass}">
                    ${escapeHtml(status || 'Unknown')}
                </span>`;
    }

    function showEmptyBilling(message) {
        $('#billing-list').html(`
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    ${escapeHtml(message)}
                </td>
            </tr>
        `);
    }

function loadBilling(childId) {

    if (!childId) {
        $billingContent.addClass('d-none');
        return;
    }

    var data = $.param({
        child_id: childId
    });

    var url = getRunURL('getBillingList');

    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        main.block_ui();
    });

    request.done(function(response) {

        if (!response || response.success !== true) {
            main.msg(
                response?.msg || 'Unable to retrieve billing records.',
                'warning'
            );

            $billingContent.addClass('d-none');
            return;
        }

        var data = response.data || {};
        var summary = data.summary || {};

        $('#billing-total-invoices').text(
            Number(summary.total_invoices || 0)
        );

        $('#billing-total-paid').text(
            formatCurrency(summary.total_paid)
        );

        $('#billing-outstanding').text(
            formatCurrency(summary.outstanding_balance)
        );

        renderBillingList(data.billings || []);

        $billingContent.removeClass('d-none');

    }).fail(function() {

        main.msg(
            'Something went wrong while loading billing records.',
            'error'
        );

    }).always(function() {
        $.unblockUI();
    });
}

    function renderBillingList(billings) {

        if (!billings.length) {
            showEmptyBilling('No billing records found for this child.');
            return;
        }

        let html = '';

        billings.forEach(function (billing) {

            html += `
                <tr>
                    <td class="fw-semibold">
                        ${escapeHtml(billing.invoice_number)}
                    </td>

                    <td>${formatDate(billing.billing_date)}</td>

                    <td>${formatDate(billing.due_date)}</td>

                    <td>${formatCurrency(billing.total_amount)}</td>

                    <td class="text-success">
                        ${formatCurrency(billing.total_paid)}
                    </td>

                    <td class="fw-semibold">
                        ${formatCurrency(billing.balance)}
                    </td>

                    <td>${statusBadge(billing.status)}</td>

                    <td>
                        <button type="button"
                            class="btn btn-sm btn-outline-primary btn-view-billing"
                            data-id="${Number(billing.billing_id)}">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </td>
                </tr>
            `;
        });

        $('#billing-list').html(html);
    }

function loadBillingDetails(billingId) {

    var data = $.param({
        billing_id: billingId
    });

    var url = getRunURL('getBillingDetails');

    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        main.block_ui();
    });

    request.done(function(response) {

        if (!response || response.success !== true) {
            main.msg(
                response?.msg || 'Unable to retrieve invoice details.',
                'warning'
            );
            return;
        }

        renderBillingDetails(response.data || {});

        $('#billing-details-modal').modal('show');

    }).fail(function() {

        main.msg(
            'Unable to load invoice details.',
            'error'
        );

    }).always(function() {
        $.unblockUI();
    });
}

    function renderBillingDetails(data) {

        const billing = data.billing || {};
        const items = data.items || [];
        const payments = data.payments || [];

        const childName = [
            billing.first_name,
            billing.middle_name,
            billing.last_name
        ].filter(Boolean).join(' ');

        $('#invoice-child-name').text(childName);

        let itemRows = '';

        if (items.length) {
            items.forEach(function (item) {
                itemRows += `
                    <tr>
                        <td>${escapeHtml(item.description)}</td>
                        <td class="text-center">${Number(item.quantity)}</td>
                        <td class="text-end">${formatCurrency(item.unit_price)}</td>
                        <td class="text-end">${formatCurrency(item.amount)}</td>
                    </tr>
                `;
            });
        } else {
            itemRows = `
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No billing items found.
                    </td>
                </tr>
            `;
        }

        let paymentRows = '';

        if (payments.length) {
            payments.forEach(function (payment) {
                paymentRows += `
                    <tr>
                        <td>${formatDate(payment.payment_date)}</td>
                        <td>${escapeHtml(payment.payment_method)}</td>
                        <td>${escapeHtml(payment.payment_reference || '—')}</td>
                        <td class="text-end">
                            ${formatCurrency(payment.amount_paid)}
                        </td>
                        <td>${statusBadge(payment.status)}</td>
                    </tr>
                `;
            });
        } else {
            paymentRows = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No payments recorded yet.
                    </td>
                </tr>
            `;
        }

        const html = `
            <div class="mb-4">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <small class="text-muted">Invoice Number</small>
                        <h6>${escapeHtml(billing.invoice_number)}</h6>
                    </div>

                    <div class="text-md-end">
                        ${statusBadge(billing.status)}
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <small class="text-muted">Billing Date</small>
                        <div>${formatDate(billing.billing_date)}</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Due Date</small>
                        <div>${formatDate(billing.due_date)}</div>
                    </div>
                </div>
            </div>

            <h6 class="fw-semibold mb-3">Billing Items</h6>

            <div class="table-responsive mb-4">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>${itemRows}</tbody>
                </table>
            </div>

            <div class="row justify-content-end mb-4">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>${formatCurrency(billing.subtotal)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <strong>${formatCurrency(billing.discount_amount)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Amount</span>
                        <strong>${formatCurrency(billing.total_amount)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Total Paid</span>
                        <strong>${formatCurrency(billing.total_paid)}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Outstanding Balance</strong>
                        <strong class="text-danger">
                            ${formatCurrency(billing.balance)}
                        </strong>
                    </div>
                </div>
            </div>

            <h6 class="fw-semibold mb-3">Payment History</h6>

            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>${paymentRows}</tbody>
                </table>
            </div>

            ${billing.remarks ? `
                <div class="mt-3">
                    <small class="text-muted">Remarks</small>
                    <p class="mb-0">${escapeHtml(billing.remarks)}</p>
                </div>
            ` : ''}
        `;

        $('#billing-details-content').html(html);
    }

    // Child selection
    $childSelect.on('change', function () {
        loadBilling($(this).val());
    });

    // View invoice
    $page.on('click', '.btn-view-billing', function () {
        const billingId = $(this).data('id');

        if (billingId) {
            loadBillingDetails(billingId);
        }
    });
function parseAjaxResponse(response) {
    if (response && response.responseJSON) {
        return response.responseJSON;
    }

    if (response && response.responseText) {
        try {
            return JSON.parse(response.responseText);
        } catch (error) {
            console.error('Unable to parse AJAX response:', error);
        }
    }

    // Fallback if the helper already returns parsed JSON.
    return response;
}
});
