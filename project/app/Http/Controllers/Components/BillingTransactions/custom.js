(function ($) {
    'use strict';
    const root = '#billing-transactions-content', esc = v => $('<div>').text(v == null ? '' : String(v)).html();
    const money = v => '₱' + Number(v || 0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
    function loadBilling() {
        const data = {date_from:$('#bill-date-from').val(),date_to:$('#bill-date-to').val(),status:$('#bill-status').val()};
        const req = main.form_ajax(getRunURL('get-billing-records'), $.param(data), 'GET', function () { if (main.block_ui) main.block_ui(); });
        req.done(function(res) {
            if (!res || !res.success) { $(root).html('<div class="alert alert-danger">Unable to load billing records.</div>'); return; }
            const p=res.records||{}, rows=p.data||[], t=res.totals||{};
            let html=`<div class="row g-3 mb-3"><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Total Invoices</div><div class="fs-3 fw-bold">${t.invoice_count||0}</div></div></div></div><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Total Billed</div><div class="fs-3 fw-bold">${money(t.billed_total)}</div></div></div></div><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Total Posted Collections</div><div class="fs-3 fw-bold">${money(res.total_collected)}</div></div></div></div></div>
            <div class="card border-0 shadow-sm"><div class="card-header bg-white d-flex justify-content-between"><h5 class="mb-0">Billing Records</h5><span class="small text-muted">${p.total||0} record(s)</span></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Invoice</th><th>Billing Date</th><th>Patient</th><th>Parent</th><th>Doctor</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th></th></tr></thead><tbody>`;
            if(!rows.length) html+='<tr><td colspan="10" class="text-center text-muted py-4">No billing records found.</td></tr>';
            rows.forEach(r=>html+=`<tr><td class="fw-semibold">${esc(r.invoice_number)}</td><td>${esc(r.billing_date)}</td><td>${esc((r.child_first_name||'')+' '+(r.child_last_name||''))}</td><td>${esc(r.parent_name)}</td><td>${esc(r.doctor_name||'—')}</td><td>${money(r.total_amount)}</td><td>${money(r.amount_paid)}</td><td class="fw-semibold">${money(r.balance)}</td><td><span class="badge bg-light text-dark">${esc(r.status)}</span></td><td><button class="btn btn-sm btn-outline-primary btn-view-invoice" data-id="${esc(r.billing_id)}">View</button></td></tr>`);
            html+='</tbody></table></div>';
            if(p.last_page>1) html+=`<div class="card-footer bg-white small text-muted">Page ${p.current_page} of ${p.last_page} · ${p.total} total</div>`;
            html+='</div>'; $(root).html(html);
        }).fail(()=>$(root).html('<div class="alert alert-danger">Request failed while loading billing records.</div>'))
          .always(()=>{if($.unblockUI)$.unblockUI();});
    }
    function viewInvoice(id) {
        const req=main.form_ajax(getRunURL('get-billing-details'),$.param({billing_id:id}),'GET',function(){if(main.block_ui)main.block_ui();});
        req.done(function(res){
            if(!res||!res.success){$('#billing-details-body').html('<div class="alert alert-danger">Unable to load invoice details.</div>');return;}
            const inv=res.invoice||{}, items=res.items||[], pays=res.payments||[];
            let html=`<div class="row mb-3"><div class="col-sm-6"><div class="text-muted small">Invoice Number</div><strong>${esc(inv.invoice_number)}</strong></div><div class="col-sm-6"><div class="text-muted small">Billing Date</div><strong>${esc(inv.billing_date)}</strong></div></div><h6>Invoice Items</h6><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Description</th><th>Qty</th><th>Unit Price</th><th>Amount</th></tr></thead><tbody>`;
            if(!items.length)html+='<tr><td colspan="4" class="text-muted">No invoice items.</td></tr>';
            items.forEach(i=>html+=`<tr><td>${esc(i.description)}</td><td>${esc(i.quantity)}</td><td>${money(i.unit_price)}</td><td>${money(i.amount)}</td></tr>`);
            html+=`</tbody></table></div><h6 class="mt-4">Payment History</h6><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Reference</th><th>Method</th><th>Amount</th><th>Status</th><th>Received By</th></tr></thead><tbody>`;
            if(!pays.length)html+='<tr><td colspan="6" class="text-muted">No payment records.</td></tr>';
            pays.forEach(p=>html+=`<tr><td>${esc(p.payment_date)}</td><td>${esc(p.payment_reference||'—')}</td><td>${esc(p.payment_method)}</td><td>${money(p.amount_paid)}</td><td>${esc(p.status)}</td><td>${esc(p.received_by_name||'—')}</td></tr>`);
            html+='</tbody></table></div>'; $('#billing-details-body').html(html);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('billing-details-modal')).show();
        }).fail(()=>$('#billing-details-body').html('<div class="alert alert-danger">Unable to retrieve invoice details.</div>'))
          .always(()=>{if($.unblockUI)$.unblockUI();});
    }
    $(document).ready(function(){loadBilling();$('#btn-filter-billing,#btn-refresh-billing').on('click',loadBilling);$(document).on('click','.btn-view-invoice',function(){viewInvoice($(this).data('id'));});});
})(jQuery);
