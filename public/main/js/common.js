$(window).on('load', function() {
    $('#preloader').fadeOut('slow', function() {
        $(this).remove();
    });
    checkDevice()
});
function checkDevice() {
  $('#isMobileApp').val(navigator.userAgent.toLowerCase().includes('median'));
}
$(function () {
    var lastSegment = window.location.pathname.split('/').filter(Boolean).pop();
    var id = $('.'+lastSegment).data('id');
    var father = $('.'+lastSegment).data('father');
    var first_father = $('#li-' + father).data('father');
    $('#li-' + first_father).addClass('active');
    $('#li-' + father).addClass('active');
    $('#submenu-' + first_father).addClass('show');
    $('#submenu-' + father).addClass('show');
    $('#li-' + id).addClass('active');
    $('#li-' + father + ' .second-menu').attr('style', 'color: white !important;');
});
$(document).on('submit', '#login-form', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/signin';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('#btn-login').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...`).prop('disabled',true);
        $('.submit-button').prop('disabled',true);
    });
    request.done(function(response) {
        if (response.msg) {
            window.location.href = baseUrl + 'component/view/dashboard';
        }else{
            if (response.is_verify_phone) {
                window.location.href = baseUrl + 'auth/view/verify-phone-number?phoneNumber=' + response.phoneNumber;
            }else{
                $('#btn-login').html('Login').prop('disabled',false);
                main.msg('Invalid Username or Password','error');
            }
        }
        $('.submit-button').prop('disabled',false);
    });
});

$(document).on('submit', '#register-form', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/signup';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('#btn-register').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...`).prop('disabled',true);
    });
    request.done(function(response) {
        if (response.success) {
            //main.msg(response.msg,'success','');
            window.location.href = response.redirect; 
        }else{
            if (response.exist) {
                main.msg(response.msg,'error');
            }else{
                main.msg('Error on Submit! Please try again','error');
            }
        }
       $('#btn-register').html(`Register`).prop('disabled',false);
    });
});
$(document).on('submit', '#loginForm', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/signin';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('#btn-login').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...`).prop('disabled',true);
        $('.submit-button').prop('disabled',true);
    });
    request.done(function(response) {
        if (response.msg) {
            window.location.href = baseUrl + 'component/view/dashboard';
        }else{
            if (response.is_verify_phone) {
                showOtpPanel(response.phoneNumber);
            }else{
                $('#btn-login').html('Login').prop('disabled',false);
                main.msg('Invalid Username or Password','error');
            }
        }
        $('.submit-button').prop('disabled',false);
    });
});
$(document).on('submit', '#registerForm', function(event) {
    event.preventDefault();
    event.stopPropagation();

    const form2 = event.currentTarget;
    if (!form2.reportValidity()) return;
    const formData = new FormData(form2);
    const phoneNumber = String(formData.get('phone_number') || '').trim();
    // Demo flow only. Request and send the real OTP securely from your backend.

    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/signup';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('.submit-button').prop('disabled',true);
    });
    request.done(function(response) {
        if (response.success) {
            showOtpPanel(phoneNumber);
        }else{
            if (response.exist) {
                main.msg(response.msg,'error');
            }else{
                main.msg('Error on Submit! Please try again','error');
            }
        }
       $('.submit-button').prop('disabled',false);
    });
});
$(document).on('submit', '#otpForm', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/confirmOtp';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('.submit-button').prop('disabled',true);
    });
    request.done(function(response) {
        if (response.success) {
            main.msg('Confirmation Success! You can now login','success','');
            showLoginPanel()
        }else{
            main.msg('Invalid OTP','error');
        }
        $('.submit-button').prop('disabled',false);
    });
});
function showOtpPanel(phoneNumber) {
  loginPanel.hidden = true;
  registerPanel.hidden = true;
  otpPanel.hidden = false;
  otpPhoneDisplay.textContent = phoneNumber;
  otpPhoneValue.value = phoneNumber;
  document.getElementById('otpCode').focus();
}
function showLoginPanel() {
  loginPanel.hidden = false;
  registerPanel.hidden = true;
  otpPanel.hidden = true;
}
$(document).on('submit', '#verify-phone-number-form', function(event) {
    event.preventDefault();
    event.stopPropagation();
    var form = $(this);
    var data = form.serialize();
    var url = baseUrl + 'auth/run/confirmOtp';
    var request = main.form_ajax(url, data, 'POST', function(xhr) {
        $('#btn-login').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...`).prop('disabled',true);
    });
    request.done(function(response) {
        if (response.success) {
            main.msg('Confirmation Success! Redirecting To Login...','success','');
            setTimeout(function () {
                window.location.href = baseUrl + 'auth/view/sign-in';
            }, 3000);
        }else{
            main.msg('Error on Submit! Please try again','error');
        }
        $('#btn-login').prop('disabled',false);
    });
});

function getRunURL(params) {
    return  baseUrl + "component/run/"+myModule+"/" + params;
}



$(document).on('click', '#showTermsAndCon', function() {
    var modal = $("#showTermsAndConModal");
    modal.modal('show');
    
});

$(document).on('click', '#closeTermsCon', function() {
    $("#showTermsAndConModal").modal('hide');
});





