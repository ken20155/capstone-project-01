$(function(){
  $('#sidebarToggle').on('click',function(){$('#patientSidebar').toggleClass('show');});

  // Front-end validation/demo only. Replace with AJAX calls to your backend.
  $('.demo-form').on('submit',function(e){
    e.preventDefault();
    if(!this.checkValidity()){this.reportValidity();return;}
    var message=$(this).data('success')||'Form validated (demo only).';
    if(window.swal){swal('Success',message,'success');}else{alert(message);}
  });

  // Filter appointment rows by status.
  $('.filter-btn').on('click',function(){
    var filter=$(this).data('filter');
    $('.filter-btn').removeClass('btn-primary').addClass('btn-light');
    $(this).removeClass('btn-light').addClass('btn-primary');
    $('.patient-table tbody tr').each(function(){
      var status=$(this).data('status');
      $(this).toggle(filter==='all'||status===filter);
    });
  });

  // Visual demo only: mark notification items as read.
  $('#markAllRead').on('click',function(){
    $('.notification-row').removeClass('unread');
    $('.unread-dot').remove();
    $(this).text('All caught up').prop('disabled',true);
  });
});