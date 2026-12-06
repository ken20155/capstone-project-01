$(function () {
    const money = v => '₱' + Number(v || 0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
    const esc = v => $('<div>').text(v == null ? '' : v).html();
    const msg = (t,k) => { if (main.msg) main.msg(t,k || 'success'); };
    function post(method,data,callback) {
        const req=main.form_ajax(getRunURL(method),$.param(data || {}),'POST',function(){main.block_ui();});
        req.done(function(r){if(typeof r==='string'){try{r=JSON.parse(r);}catch(e){}} callback(r || {});});
        req.fail(function(){msg('Unable to process request. Please try again.','error');});
        req.always(function(){$.unblockUI();});
    }
    const badge = s => {
        const colors={Pending:'warning',Confirmed:'primary',Completed:'success',Cancelled:'secondary',Rejected:'danger','No Show':'dark',Paid:'success','Partially Paid':'warning',Unpaid:'danger',Recommended:'info',Requested:'primary'};
        return `<span class="badge bg-${colors[s] || 'secondary'}">${esc(s)}</span>`;
    };
    function dashboard(){
        post('getDashboard',{},r=>{
            if(!r.success)return msg(r.message,'error');
            const c=r.counts || {};
            $('#dashAppointments').text(c.appointments_today||0); $('#dashPending').text(c.pending_appointments||0);
            $('#dashPatients').text(c.total_patients||0); $('#dashUnpaid').text(c.unpaid_invoices||0);
            $('#dashCollections').text(money(c.today_collections));
            const a=r.appointments||[];
            $('#dashboardAppointmentRows').html(a.length?a.map(x=>`<tr><td>${esc(x.start_time)} - ${esc(x.end_time)}</td><td>${esc(x.appointment_number)}</td><td>${esc(x.first_name)} ${esc(x.last_name)}</td><td>${esc(x.doctor_name||'—')}</td><td>${badge(x.status)}</td></tr>`).join(''):'<tr><td colspan="5" class="text-center text-muted">No appointments today.</td></tr>');
        });
    }
    function appointments(){
        post('getAppointments',{appointment_date:$('#appointmentFilterDate').val(),status:$('#appointmentFilterStatus').val(),search:$('#appointmentSearch').val()},r=>{
            if(!r.success)return msg(r.message,'error');
            const a=r.appointments||[];
            $('#appointmentRows').html(a.length?a.map(x=>{
                let action=['Pending','Confirmed'].includes(x.status)?`<select class="form-select form-select-sm staff-appointment-status" data-id="${x.appointment_id}"><option value="">Update</option><option value="Confirmed">Confirm</option><option value="Cancelled">Cancel</option><option value="Rejected">Reject</option><option value="No Show">No Show</option></select>`:'—';
                return `<tr><td>${esc(x.appointment_date)}<br><small>${esc(x.start_time)} - ${esc(x.end_time)}</small></td><td>${esc(x.appointment_number)}</td><td>${esc(x.child_first_name)} ${esc(x.child_last_name)}</td><td>${esc(x.parent_name||'—')}</td><td>${esc(x.doctor_name||'—')}</td><td>${badge(x.status)}</td><td>${action}</td></tr>`;
            }).join(''):'<tr><td colspan="7" class="text-center text-muted">No appointments found.</td></tr>');
        });
    }
    function patients(){
        post('getPatients',{search:$('#patientSearch').val()},r=>{
            if(!r.success)return msg(r.message,'error');
            const a=r.patients||[];
            $('#patientRows').html(a.length?a.map(x=>`<tr><td>${esc(x.first_name)} ${esc(x.middle_name||'')} ${esc(x.last_name)}</td><td>${esc(x.date_of_birth)}</td><td>${esc(x.sex)}</td><td>${esc(x.blood_type||'Unknown')}</td><td>${esc(x.parent_name||'—')}</td><td>${esc(x.parent_phone||'—')}<br><small>${esc(x.parent_email||'')}</small></td><td>${esc(x.allergies||'—')}</td></tr>`).join(''):'<tr><td colspan="7" class="text-center text-muted">No patients found.</td></tr>');
        });
    }
    function services(){
        post('getServices',{},r=>{
            if(!r.success)return msg(r.message,'error');
            const a=r.services||[];
            $('#serviceRows').html(a.length?a.map(x=>{
                let action='—';
                if(x.status==='Recommended')action=`<select class="form-select form-select-sm staff-service-status" data-id="${x.consultation_service_id}"><option value="">Update</option><option value="Requested">Mark Requested</option><option value="Cancelled">Cancel</option></select>`;
                if(x.status==='Requested')action=`<select class="form-select form-select-sm staff-service-status" data-id="${x.consultation_service_id}"><option value="">Update</option><option value="Completed">Mark Completed</option><option value="Cancelled">Cancel</option></select>`;
                return `<tr><td>${esc(x.first_name)} ${esc(x.last_name)}</td><td>${esc(x.appointment_number)}</td><td>${esc(x.service_name)}</td><td>${esc(x.quantity)}</td><td>${money(x.total_amount)}</td><td>${badge(x.status)}</td><td>${action}</td></tr>`;
            }).join(''):'<tr><td colspan="7" class="text-center text-muted">No service requests.</td></tr>');
        });
    }
    function billing(){
        post('getBilling',{},r=>{
            if(!r.success)return msg(r.message,'error');
            const a=r.billing||[];
            $('#billingRows').html(a.length?a.map(x=>{
                const act=Number(x.balance)>0&&x.status!=='Cancelled'?`<button class="btn btn-sm btn-primary btn-record-payment" data-id="${x.billing_id}" data-invoice="${esc(x.invoice_number)}" data-balance="${x.balance}">Record Payment</button>`:'—';
                return `<tr><td>${esc(x.invoice_number)}</td><td>${esc(x.billing_date)}</td><td>${esc(x.first_name)} ${esc(x.last_name)}</td><td>${esc(x.parent_name)}</td><td>${money(x.total_amount)}</td><td>${money(x.amount_paid)}</td><td>${money(x.balance)}</td><td>${badge(x.status)}</td><td>${act}</td></tr>`;
            }).join(''):'<tr><td colspan="9" class="text-center text-muted">No invoices found.</td></tr>');
        });
    }
    function reports(){
        post('getReports',{date_from:$('#reportDateFrom').val(),date_to:$('#reportDateTo').val()},r=>{
            if(!r.success)return msg(r.message,'error');
            const a=r.appointments||[], c=r.collections||[];
            $('#reportAppointmentSummary').html(a.length?a.map(x=>`<span class="badge text-bg-light border me-2 mb-2">${esc(x.status)}: ${x.total}</span>`).join(''):'No appointments in selected period.');
            $('#reportTotalCollections').text(money(r.total_collections));
            $('#reportCollectionRows').html(c.length?c.map(x=>`<tr><td>${esc(x.payment_day)}</td><td class="text-end">${money(x.total)}</td></tr>`).join(''):'<tr><td colspan="2" class="text-center text-muted">No collections found.</td></tr>');
        });
    }
    $('#btnRefreshStaff').on('click',()=>{dashboard();appointments();patients();services();billing();});
    $('#btnSearchAppointments').on('click',appointments); $('#btnSearchPatients').on('click',patients); $('#btnLoadReports').on('click',reports);
    $(document).on('change','.staff-appointment-status',function(){
        const el=$(this); if(!el.val())return;
        post('updateAppointment',{appointment_id:el.data('id'),status:el.val()},r=>{msg(r.message,r.success?'success':'error');if(r.success){appointments();dashboard();}});
    });
    $(document).on('change','.staff-service-status',function(){
        const el=$(this);if(!el.val())return;
        post('updateServiceStatus',{consultation_service_id:el.data('id'),status:el.val()},r=>{msg(r.message,r.success?'success':'error');if(r.success)services();});
    });
    $(document).on('click','.btn-record-payment',function(){
        const b=$(this);$('#paymentBillingId').val(b.data('id'));$('#paymentInvoiceNumber').val(b.data('invoice'));
        $('#paymentBalance').val(money(b.data('balance')));$('#paymentAmount').val('').attr('max',b.data('balance'));
        $('#paymentMethod').val('Cash');$('#paymentReference,#paymentRemarks').val('');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('staffPaymentModal')).show();
    });
    $('#staffPaymentForm').on('submit',function(e){
        e.preventDefault();
        post('recordPayment',{billing_id:$('#paymentBillingId').val(),amount_paid:$('#paymentAmount').val(),payment_method:$('#paymentMethod').val(),payment_reference:$('#paymentReference').val(),remarks:$('#paymentRemarks').val()},r=>{
            msg(r.message,r.success?'success':'error');
            if(r.success){bootstrap.Modal.getOrCreateInstance(document.getElementById('staffPaymentModal')).hide();billing();dashboard();}
        });
    });
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab',function(e){
        const t=$(e.target).attr('data-bs-target');
        if(t==='#staffAppointments')appointments(); if(t==='#staffPatients')patients(); if(t==='#staffServices')services();
        if(t==='#staffBilling')billing(); if(t==='#staffReports')reports();
    });
    const today=new Date().toISOString().slice(0,10);
    $('#reportDateTo').val(today);$('#reportDateFrom').val(today.slice(0,8)+'01');
    dashboard();
});
