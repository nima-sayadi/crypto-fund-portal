/*
 * Passwordless login: step 1 asks for the email and requests a code,
 * step 2 sends the code (plus name/phone for new accounts) and redirects.
 */
(function () {
    'use strict';

    var form = document.getElementById('login-form');
    if (!form) {
        return;
    }

    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var submit = document.getElementById('login-submit');
    var label = submit.querySelector('.ladda-label');
    var errorBox = document.getElementById('login-error');
    var ladda = Ladda.create(submit);
    var step = 'email';
    var isNewUser = false;

    function show(name, visible) {
        form.querySelectorAll('[data-step="' + name + '"]').forEach(function (el) {
            el.classList.toggle('d-none', !visible);
        });
    }

    function goTo(nextStep) {
        step = nextStep;
        show('email', step === 'email');
        show('code', step === 'code');
        show('register', step === 'code' && isNewUser);
        label.textContent = label.getAttribute('data-label-' + step);
        (step === 'email' ? document.getElementById('login-email') : document.getElementById(isNewUser ? 'login-name' : 'login-code')).focus();
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }

    function post(url, data) {
        var body = new URLSearchParams(data);
        body.append('_token', csrfToken);

        return fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            body: body
        }).then(function (response) {
            return response.json().catch(function () {
                return { ok: false, message: 'خطای نامشخص. لطفا دوباره تلاش کنید.' };
            });
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        errorBox.classList.add('d-none');
        ladda.start();

        var email = document.getElementById('login-email').value.trim();
        var request = step === 'email'
            ? post('/auth/code', { email: email })
            : post('/auth/verify', {
                email: email,
                code: document.getElementById('login-code').value.trim(),
                name: document.getElementById('login-name').value.trim(),
                phone: document.getElementById('login-phone').value.trim()
            });

        request.then(function (result) {
            if (!result.ok) {
                ladda.stop();
                showError(result.message);
                return;
            }
            if (step === 'email') {
                ladda.stop();
                isNewUser = result.new_user;
                goTo('code');
            } else {
                window.location.assign(result.redirect);
            }
        }).catch(function () {
            ladda.stop();
            showError('ارتباط با سرور برقرار نشد. اتصال اینترنت خود را بررسی کنید.');
        });
    });

    document.getElementById('login-restart').addEventListener('click', function () {
        errorBox.classList.add('d-none');
        document.getElementById('login-code').value = '';
        goTo('email');
    });
})();
