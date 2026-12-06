(function ($) {
    'use strict';
    function loadAuditLogs(){
        const req=main.form_ajax(getRunURL('get-audit-logs'),{},'GET',function(){if(main.block_ui)main.block_ui();});
        req.done(function(res){
            if(!res||!res.success){$('#audit-logs-content').html('<div class="alert alert-danger">Unable to check audit log status.</div>');return;}
            if(res.available!==true){
                $('#audit-logs-content').html(`<div class="card border-0 shadow-sm"><div class="card-body py-5 text-center"><div class="display-5 text-muted mb-3"><i class="ri-history-line"></i></div><h5>Audit History Is Not Yet Available</h5><p class="text-muted mx-auto" style="max-width:680px">${$('<div>').text(res.message||'The current database does not have an audit log source.').html()}</p><span class="badge bg-warning-subtle text-warning">Audit log table required</span></div></div>`);return;
            }
            const logs=res.logs||[];
            if(!logs.length){$('#audit-logs-content').html('<div class="alert alert-info">No audit events have been recorded yet.</div>');return;}
            let html='<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Date &amp; Time</th><th>User</th><th>Activity</th><th>Module</th><th>Description</th></tr></thead><tbody>';
            logs.forEach(l=>html+=`<tr><td>${$('<div>').text(l.created_at||'').html()}</td><td>${$('<div>').text(l.user_name||'').html()}</td><td>${$('<div>').text(l.action||'').html()}</td><td>${$('<div>').text(l.module||'').html()}</td><td>${$('<div>').text(l.description||'').html()}</td></tr>`);
            html+='</tbody></table></div></div>';$('#audit-logs-content').html(html);
        }).fail(()=>$('#audit-logs-content').html('<div class="alert alert-danger">Audit log request failed.</div>')).always(()=>{if($.unblockUI)$.unblockUI();});
    }
    $(document).ready(loadAuditLogs);
})(jQuery);
