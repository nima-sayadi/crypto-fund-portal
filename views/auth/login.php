<?php
/** Passwordless login / sign-up. Behaviour lives in public/assets/js/login.js. */

\App\View::push('scripts', 'vendor/ladda/spin.min.js');
\App\View::push('scripts', 'vendor/ladda/ladda.min.js');
\App\View::push('scripts', 'js/login.js');
?>
<div class="logo-con m-t-10 m-b-10">
    <img src="<?= e(asset('images/logo-dark.png')) ?>" class="dark-logo center-block img-responsive" alt="<?= e(config('name')) ?>">
    <img src="<?= e(asset('images/logo.png')) ?>" class="light-logo center-block img-responsive" alt="<?= e(config('name')) ?>">
</div>
<hr>

<form id="login-form" novalidate>
    <h2 class="text-center m-b-20" data-step="email">برای ورود یا ثبت نام ایمیل خود را وارد نمایید</h2>
    <h2 class="text-center m-b-20 d-none" data-step="code">کد تایید ارسال شده به ایمیل خود را وارد نمایید</h2>
    <h4 class="text-center m-b-20 d-none" data-step="code">(پوشه اسپم ایمیل خود را هم بررسی کنید)</h4>

    <div class="alert alert-danger fill text-center d-none" id="login-error" role="alert"></div>

    <div class="form-group" data-step="email">
        <hr class="m-b-10">
        <div class="input-group round">
            <span class="input-group-addon"><i class="icon-envelope"></i></span>
            <input type="email" class="form-control ltr text-left normal" name="email" id="login-email"
                   placeholder="example@example.com" autocomplete="email" required>
        </div>
    </div>

    <div class="d-none" data-step="register">
        <hr>
        <div class="form-group">
            <div class="input-group round">
                <span class="input-group-addon"><i class="icon-user"></i></span>
                <input class="form-control normal" name="name" id="login-name" placeholder="* نام و نام خانوادگی" autocomplete="name" maxlength="100">
            </div>
        </div>
        <div class="form-group">
            <div class="input-group round">
                <span class="input-group-addon"><i class="icon-phone"></i></span>
                <input class="form-control ltr text-left normal" name="phone" id="login-phone" placeholder="شماره موبایل - اختیاری" autocomplete="tel" maxlength="20">
            </div>
        </div>
    </div>

    <div class="d-none" data-step="code">
        <hr>
        <input class="form-control text-center ltr normal" name="code" id="login-code" placeholder="** کد ارسال شده **"
               inputmode="numeric" autocomplete="one-time-code" maxlength="6">
    </div>

    <button type="submit" class="btn btn-info btn-round btn-block ladda-button m-t-20" data-style="slide-right" id="login-submit">
        <span class="ladda-label" data-label-email="ورود | ثبت نام" data-label-code="تایید">ورود | ثبت نام</span>
        <span class="ladda-spinner"></span>
    </button>
    <button type="button" class="btn btn-link btn-block m-t-10 d-none" id="login-restart" data-step="code">
        تغییر ایمیل یا ارسال دوباره کد
    </button>
</form>
