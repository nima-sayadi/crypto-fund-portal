<?php /** Add an admin (super admin only). */ ?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title"><h1 class="title text-center font-weight-bold">افزودن مدیر جدید</h1></div>
        </div>
        <div class="portlet-body">
            <p class="text-center">مدیر جدید با کد یک بار مصرفی که به ایمیلش ارسال می شود وارد پنل می شود.</p>
            <form action="/admin/team" method="post">
                <?= csrf_field() ?>
                <div class="form-group text-center">
                    <label class="font-weight-bold" for="name">نام و نام خانوادگی *</label>
                    <input type="text" id="name" name="name" class="form-control text-center" maxlength="100" value="<?= e(old('name')) ?>" required>
                </div>
                <div class="form-group text-center">
                    <label class="font-weight-bold" for="email">ایمیل *</label>
                    <input type="email" id="email" name="email" class="form-control text-center ltr" maxlength="255" value="<?= e(old('email')) ?>" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-lg btn-success btn-round"><i class="icon-check"></i> افزودن مدیر</button>
                </div>
            </form>
        </div>
    </div>
</div>
