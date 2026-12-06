
$(document).on('submit', '#submit-form', function(event) {

    event.preventDefault();
    event.stopPropagation();

    var form = $(this);
    var data = form.serialize();
    var url = getRunURL('manageChild');

    // Disable submit button
    var submitButton = form.find('button[type="submit"]');
    submitButton.prop('disabled', true);

    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        main.block_ui();
    });

    request.done(function(response) {

        if (response.success) {

            main.msg(response.msg || 'Child profile saved successfully.', 'success');

            // Redirect to My Children
            window.location.href = baseUrl + 'component/view/my-children';

        } else {

            main.msg(response.msg || 'Unable to save child profile.', 'error');

        }

    });

    request.fail(function(xhr) {

        main.msg('Something went wrong. Please try again.', 'error');

    });

    request.always(function() {

        $.unblockUI();

        submitButton.prop('disabled', false);

    });

});
