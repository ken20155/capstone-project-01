(function ($) {
    'use strict';
    const root='#administrative-reports-content', esc=v=>$('<div>').text(v==null?'':String(v)).html();
    const money=v=>'₱'+Number(v||0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
    function generateReport(){
        const data={report_type:$('#report-type').val(),date_from:$('#report-date-from').val(),date_to:$('#report-date-to').val()};
        const req=main.form_ajax(getRunURL('get-report'),$.param(data),'GET',function(){if(main.block_ui)main.block_ui();});
        req.done(function(res){
            if(!res||!res.success){$(root).html('<div class="alert alert-danger">Unable to generate report.</div>');return;}
            const t=res.totals||{}, rows=res.rows||[], billing=res.report_type==='billing';
            let html=`<div class="d-flex flex-wrap justify-content-between align-items-center mb-3"><div><h5 class="mb-1">${billing?'Billing Report':'Appointment Report'}</h5><div class="small text-muted">${esc(res.date_from)} to ${esc(res.date_to)}</div></div><button class="btn btn-outline-secondary btn-sm" id="btn-print-report"><i class="ri-printer-line me-1"></i>Print</button></div>
            <div class="row g-3 mb-3"><div class="col-md-${billing?'6':'4'}"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Total Records</div><div class="fs-3 fw-bold">${t.records||0}</div></div></div></div>`;
            if(billing)html+=`<div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Total Billed</div><div class="fs-3 fw-bold">${money(t.amount)}</div></div></div></div>`;
            else html+=`<div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Completed</div><div class="fs-3 fw-bold">${t.completed||0}</div></div></div></div><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Cancelled</div><div class="fs-3 fw-bold">${t.cancelled||0}</div></div></div></div>`;
            html+='</div><div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr>';
            html+=billing?'<th>Invoice</th><th>Billing Date</th><th>Parent</th><th>Subtotal</th><th>Discount</th><th>Total</th><th>Status</th>':'<th>Appointment No.</th><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th>';
            html+='</tr></thead><tbody>';
            if(!rows.length)html+=`<tr><td colspan="${billing?7:6}" class="text-center text-muted py-4">No records found for this date range.</td></tr>`;
            rows.forEach(r=>{html+=billing?`<tr><td>${esc(r.invoice_number)}</td><td>${esc(r.billing_date)}</td><td>${esc(r.parent_name)}</td><td>${money(r.subtotal)}</td><td>${money(r.discount_amount)}</td><td class="fw-semibold">${money(r.total_amount)}</td><td>${esc(r.status)}</td></tr>`:`<tr><td>${esc(r.appointment_number)}</td><td>${esc(r.appointment_date)}</td><td>${esc(r.start_time)} - ${esc(r.end_time)}</td><td>${esc(r.patient_name)}</td><td>${esc(r.doctor_name)}</td><td>${esc(r.status)}</td></tr>`;});
            html+='</tbody></table></div></div>';$(root).html(html);
        }).fail(()=>$(root).html('<div class="alert alert-danger">Report request failed.</div>')).always(()=>{if($.unblockUI)$.unblockUI();});
    }
    $(document).ready(function(){$('#btn-generate-report').on('click',generateReport);$(document).on('click','#btn-print-report',function(){window.print();});});
})(jQuery);
