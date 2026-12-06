(function ($) {
    'use strict';
    const esc=v=>$('<div>').text(v==null?'':String(v)).html(), money=v=>'₱'+Number(v||0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
    function stat(title,value,icon){return `<div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">${title}</div><div class="d-flex align-items-center justify-content-between mt-2"><div class="fs-3 fw-bold">${value||0}</div><i class="${icon} fs-3 text-primary"></i></div></div></div></div>`;}
    function loadOperations(){
        const req=main.form_ajax(getRunURL('get-operations-overview'),{},'GET',function(){if(main.block_ui)main.block_ui();});
        req.done(function(res){
            if(!res||!res.success){$('#clinic-operations-content').html('<div class="alert alert-danger">Unable to load operations overview.</div>');return;}
            const a=res.appointments||{},q=res.queue||{},c=res.consultations||{},docs=res.doctor_schedules||[];
            let html=`<div class="mb-3"><span class="badge bg-primary-subtle text-primary">Today's Overview</span></div><h5 class="mb-3">Appointments</h5><div class="row g-3 mb-4">
                ${stat('Total Appointments',a.total,'ri-calendar-event-line')}${stat('Pending',a.pending,'ri-time-line')}${stat('Confirmed',a.confirmed,'ri-calendar-check-line')}${stat('Completed',a.completed,'ri-check-double-line')}${stat('Cancelled',a.cancelled,'ri-close-circle-line')}${stat('No Show',a.no_show,'ri-user-unfollow-line')}</div>
                <h5 class="mb-3">Queue</h5><div class="row g-3 mb-4">${stat('Total Queue Entries',q.total,'ri-list-ordered')}${stat('Waiting',q.waiting,'ri-hourglass-line')}${stat('In Consultation',q.in_consultation,'ri-stethoscope-line')}${stat('Queue Completed',q.completed,'ri-checkbox-circle-line')}</div>
                <div class="row g-3 mb-4"><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Consultations Today</div><div class="fs-3 fw-bold">${c.total||0}</div><div class="small text-muted">Draft: ${c.draft||0} · Completed: ${c.completed||0}</div></div></div></div><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Today's Collections</div><div class="fs-3 fw-bold">${money(res.today_collections)}</div><div class="small text-muted">Posted payments</div></div></div></div><div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Queue Exceptions</div><div class="fs-3 fw-bold">${Number(q.skipped||0)+Number(q.cancelled||0)}</div><div class="small text-muted">Skipped: ${q.skipped||0} · Cancelled: ${q.cancelled||0}</div></div></div></div></div>
                <div class="card border-0 shadow-sm"><div class="card-header bg-white"><h5 class="mb-0">Doctor Schedule Utilization</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Doctor</th><th>Total Slots</th><th>Booked</th><th>Available</th><th>Utilization</th></tr></thead><tbody>`;
            if(!docs.length)html+='<tr><td colspan="5" class="text-center text-muted py-4">No doctor schedule slots found for today.</td></tr>';
            docs.forEach(d=>{const total=Number(d.total_slots||0),booked=Number(d.booked_slots||0),pct=total?Math.round(booked/total*100):0;html+=`<tr><td class="fw-semibold">${esc(d.doctor_name)}</td><td>${total}</td><td>${booked}</td><td>${d.available_slots||0}</td><td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:8px"><div class="progress-bar" role="progressbar" style="width:${pct}%"></div></div><small>${pct}%</small></div></td></tr>`;});
            html+='</tbody></table></div></div>';$('#clinic-operations-content').html(html);
        }).fail(()=>$('#clinic-operations-content').html('<div class="alert alert-danger">Operations request failed.</div>')).always(()=>{if($.unblockUI)$.unblockUI();});
    }
    $(document).ready(function(){loadOperations();$('#btn-refresh-operations').on('click',loadOperations);});
})(jQuery);
