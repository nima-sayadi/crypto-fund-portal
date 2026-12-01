<?php
/** Investor profile questionnaire. Expects $user, $questions, $answers. */

$value = static fn (string $id): string => old($id, $answers[$id]);
?>
<div class="col-lg-8 col-md-12 col-sm-12 mx-auto">
    <div class="portlet box border shadow">
        <div class="portlet-heading">
            <div class="portlet-title"><h1 class="title text-center font-weight-bold">ویرایش پروفایل کاربری</h1></div>
        </div>
        <div class="portlet-body">
            <form action="/dashboard/profile" method="post">
                <?= csrf_field() ?>
                <?php foreach ($questions as $id => $question): ?>
                    <?php if ($question['type'] === 'choice'): ?>
                        <h2 class="text-center mb-3 mt-4 font-weight-bold"><?= e($question['label']) ?></h2>
                        <div class="input-group text-center flex-column profile-choices">
                            <?php foreach ($question['options'] as $option): ?>
                                <label class="cursor-pointer mt-2">
                                    <input type="radio" name="<?= e($id) ?>" value="<?= e($option) ?>" <?= $value($id) === $option ? 'checked' : '' ?>>
                                    <?= e($option) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="form-group text-center">
                            <label class="font-weight-bold" for="q-<?= e($id) ?>"><?= e($question['label']) ?></label>
                            <input type="text" id="q-<?= e($id) ?>" name="<?= e($id) ?>" value="<?= e($value($id)) ?>"
                                   class="form-control text-center" maxlength="100" placeholder="<?= e($question['placeholder']) ?>"
                                <?= $question['type'] === 'text' ? '' : 'inputmode="numeric"' ?>>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <hr>
                <div class="form-group text-center mb-4">
                    <label for="phone" class="font-weight-bold">شماره موبایل</label>
                    <input dir="ltr" id="phone" type="tel" name="phone" class="form-control text-center" maxlength="20"
                           value="<?= e(old('phone', (string) $user['phone'])) ?>" placeholder="09xxxxxxxxx">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-lg btn-info btn-round"><i class="icon-check"></i> ذخیره</button>
                </div>
            </form>
        </div>
    </div>
</div>
