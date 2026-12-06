//for core start

$(document).ready(function() {
    $("#datatable").DataTable({
        language: {
        paginate: {
            previous: "<i class='mdi mdi-chevron-left'>",
            next: "<i class='mdi mdi-chevron-right'>",
        },
        },
        drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        },
    });
   generateDatatable();
   function generateDatatable(data = {}) {
        var element = '#laravel_datatable';
        var url = getRunURL('list-users');
        var columns = [
            { data: '#', title: '#' },
            { data: 'service_name', title: 'Service Name' },
            { data: 'category', title: 'Category' },
            { data: 'rate', title: 'Rate' },
            { data: 'description', title: 'Description' },
            { data: 'remarks', title: 'Remarks' },
            { data: 'action', title: 'Action' },
        ];
        main.generateDatatable(element,url,columns,data);
   }
   $(document).on('change', '.filterby-category', function(event) {
        const categories = $('.filterby-category:checked')
            .map(function () {
                return this.value;
            })
            .get();

        generateDatatable({ category: categories });
   });
});


$(document).on('click', '#refrest-datatable', function() {
    var element = '#laravel_datatable';
    main.reloadDatatableAjax(element);
});
$(document).on('click', '#viewAccount', function() {
    var id = $(this).data('id');
    var data = $.param({
        id:id
    });
    var url = getRunURL('view-data-user');
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
       main.block_ui();
    });
    request.done(function(response) {
        $('#action-text').html(response.action);
        $('#modal-view .modal-body').html(response.body);
        $('#modal-view #footer-custom').html(response.footer);
        $('#modal-view').modal('show');
        $.unblockUI();
    });

   
});
$(document).on('click', '#addNewAccount', function() {
    var data = $.param({});
    var url = getRunURL('add-new-user');
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
       main.block_ui();
    });
    request.done(function(response) {
        $('#action-text').html(response.action);
        $('#modal-view .modal-body').html(response.body);
        $('#modal-view #footer-custom').html(response.footer);
        $('#modal-view').modal('show');
        $.unblockUI();
    });

   
});
$(document).on('submit', '#submit-form', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = getRunURL('crud-action');
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        main.block_ui();
    });
    request.done(function(response) {
        if (response.success) {
            main.msg(response.msg,'success');
            var element = '#laravel_datatable';
            main.reloadDatatableAjax(element);
            $('#modal-view').modal('hide');
        }else{
            if (response.exist) {
                main.msg(response.msg,'error');
            }else{
                main.msg(response.msg,'error');
            }
        }
        $.unblockUI();
    });
});


$(document).on('click', '#deleteData', function() {
    var title = 'Are you sure you want to Delete?';
    var id = $(this).data('id');
    main.confirmation(title,function () {
        var data = $.param({
            id:id
        });
        var url = getRunURL('delete-data-user');
        var request = main.form_ajax(url, data, 'POST', function(xhr) {
           main.block_ui('#div_laravel_datatable');
        });
        request.done(function(response) {
            if (response.success) {
                main.msg(response.msg,'success','');
            }else{
                main.msg('Error','close');
            }
            $('#div_laravel_datatable').unblock();
            var element = '#laravel_datatable';
            main.reloadDatatableAjax(element);
        });
    })
});
//for core end
$(document).on('click', '#acceptAccount', function() {
    var title = 'Are you sure you want to Accept?';
    var id = $(this).data('id');
    main.confirmation(title,function () {
        var data = $.param({
            id:id
        });
        var url = getRunURL('accept-user');
        var request = main.form_ajax(url, data, 'POST', function(xhr) {
           main.block_ui('#div_laravel_datatable');
        });
        request.done(function(response) {
            if (response.success) {
                main.notify(response.msg);
            }else{
                main.notify('Error','close');
            }
            $('#div_laravel_datatable').unblock();
            var element = '#laravel_datatable';
            main.reloadDatatableAjax(element);
        });
    })
});
$(document).on('click', '#declineAccount', function() {
    var title = 'Are you sure you want to Decline?';
    var id = $(this).data('id');
    main.confirmation(title,function () {
        var data = $.param({
            id:id
        });
        var url = getRunURL('decline-user');
        var request = main.form_ajax(url, data, 'POST', function(xhr) {
           main.block_ui('#div_laravel_datatable');
        });
        request.done(function(response) {
            if (response.success) {
                main.notify(response.msg,'close');
            }else{
                main.notify('Error','close');
            }
            $('#div_laravel_datatable').unblock();
            var element = '#laravel_datatable';
            main.reloadDatatableAjax(element);
        });
    })
});

