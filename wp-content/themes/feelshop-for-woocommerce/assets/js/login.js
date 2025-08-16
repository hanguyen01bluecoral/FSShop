jQuery(document).ready(function ($) {
    $('body').on('click', '.modal-login .button', function() {
        var button = $(this);
        var form = button.closest('.modal-form');
        var emailInput = form.find('[name=signin_email]');
        var passwordInput = form.find('[name=signin_password]');
        var email = emailInput.val() || '';
        var pwd = passwordInput.val() || '';
        var remember = form.find('[name=remember]').prop('checked') || false;
        var nonce = form.find('[name=_signin_nonce]').val() || '';
        var referer = form.find('[name=_wp_http_referer]').val() || '';
    
        form.find('.error').hide();
        form.find('.modal-form-item').removeClass('error-field');
    
        var hasError = false;
    
        if (!email || !validateEmail(email)) {
            emailInput.siblings('.error').show();
            emailInput.closest('.modal-form-item').addClass('error-field');
            hasError = true;
        }
    
        if (!pwd) {
            passwordInput.siblings('.error').show();
            passwordInput.closest('.modal-form-item').addClass('error-field');
            hasError = true;
        }
    
        if (hasError) {
            return;
        }
    
        if (button.hasClass('loading')) {
            return;
        }
    
        var form_data = {
            action: 'fsfw_signin',
            email: email,
            password: pwd,
            remember: remember,
            referer: referer,
            _nonce: nonce,
        };
    
        if (typeof fsfw_signin.recaptcha !== 'undefined') {
            if (typeof grecaptcha === 'undefined') {
                return;
            }
            button.addClass('loading');
            grecaptcha.execute(fsfw_signin.recaptcha, { action: 'submit' }).then(function(token) {
                form_data.captcha_token = token;
                return bc_do_signin(form_data, button);
            });
        } else {
            return bc_do_signin(form_data, button);
        }
    });
    
    function validateEmail(email) {
        var re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        return re.test(email);
    }
    
    function bc_do_signin(data, button) {
        button.addClass('loading');
        return $.ajax({
            type: 'POST',
            dataType: 'json',
            url: fsfw_signin.ajax_url,
            data: data,
            success: function(res) {
                button.removeClass('loading');
                if (res.success) {
                    if (typeof res.referer !== 'undefined') {
                        window.location.href = res.referer;
                    }
                } else {
                    // if (typeof res.message !== 'undefined') {
                    //     alert(res.message);
                    // }
                    $('.label-info').removeClass('hidden');
                }
            }
        });
    }
    
    $('.pwd-eye').on('click', function () {
        var input = $('#signin_password');
        input.attr('type', 'text');
        $(this).hide();
        $('.pwd-eye-open').show();
    });

    $('.pwd-eye-open').on('click', function () {
        var input = $('#signin_password');
        input.attr('type', 'password');
        $(this).hide();
        $('.pwd-eye').show();
    });

    //sign up
    $('body').on('click', '.modal-register .button', function() {
        var button = $(this);
        var form = button.closest('.modal-form');
        var emailInput = form.find('[name=signup_email]');
        var passwordInput = form.find('[name=signup_password]');
        var confirmPasswordInput = form.find('[name=signup_password2]');
        var phoneInput = form.find('[name=signup_phone]');
        var email = emailInput.val() || '';
        var password = passwordInput.val() || '';
        var confirm_password = confirmPasswordInput.val() || '';
        var phone = phoneInput.val() || '';
        var nonce = form.find('[name=_signup_nonce]').val() || '';
        var referer = form.find('[name=_wp_http_referer]').val() || '';

        form.find('.error').hide();
        form.find('.modal-form-item').removeClass('error-field');
    
        var hasError = false;

        if (!email || !validateEmail(email)) {
            emailInput.siblings('.error').show();
            emailInput.closest('.modal-form-item').addClass('error-field');
            hasError = true;
        }

        if (!password) {
            passwordInput.siblings('.error').show();
            passwordInput.closest('.modal-form-item').addClass('error-field');
            hasError = true;
        }

        if (password !== confirm_password) {
            confirmPasswordInput.siblings('.error').show();
            confirmPasswordInput.closest('.modal-form-item').addClass('error-field'); // Thêm lớp lỗi cho ô input
            hasError = true;
        }

        if (hasError) {
            return;
        }
    
        if (button.hasClass('loading')) {
            return;
        }
    
        var form_data = {
            action: 'fsfw_signup',
            email: email,
            password: password,
            password2: confirm_password,
            phone: phone,
            referer: referer,
            _nonce: nonce,
        };
    
        if (typeof fsfw_signin.recaptcha !== 'undefined') {
            if (typeof grecaptcha === 'undefined') {
                return;
            }
            button.addClass('loading');
            grecaptcha.execute(fsfw_signin.recaptcha, { action: 'submit' }).then(function(token) {
                form_data.captcha_token = token;
                return bc_do_signup(form_data, button);
            });
        } else {
            return bc_do_signup(form_data, button);
        }
    });
    
    function validateEmail(email) {
        var re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        return re.test(email);
    }
    
    function bc_do_signup(data, button) {
        button.addClass('loading');
        var email = data.email;
        return $.ajax({
            type: 'POST',
            dataType: 'json',
            url: fsfw_signin.ajax_url,
            data: data,
            success: function(res) {
                button.removeClass('loading');
                $('.modal-register').addClass('hidden');
                $('.thankyou').removeClass('hidden');
                $('.thank-email').text(email);
                if (res.success) {
                    if (typeof res.referer !== 'undefined') {
                        window.location.href = res.referer;
                    }
                } else {
                    if (typeof res.message !== 'undefined') {
                        alert(res.message);
                    }
                }
            }
        });
    }    
});
