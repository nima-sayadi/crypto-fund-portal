<?php
/**
 * Support conversation, seen from the investor ($viewer = user) or from support
 * ($viewer = support). Expects $messages, $investor, $viewer, $formAction.
 */

$faqUrl = (string) config('faq_url');
$maxKb = (int) config('uploads.max_kb');
?>
<div class="portlet box border shadow">
    <div class="portlet-heading">
        <div class="portlet-title">
            <h3 class="title">
                <i class="icon-support"></i>
                <?= $viewer === 'user' ? 'پشتیبانی' : 'گفتگو با «' . e($investor['name']) . '» (' . e($investor['email']) . ')' ?>
            </h3>
        </div>
    </div>
    <div class="portlet-body">
        <div class="row">
            <?php if ($viewer === 'user' && $faqUrl !== ''): ?>
                <div class="text-center mb-4 mt-2">
                    <a href="<?= e($faqUrl) ?>" target="_blank" rel="noopener" class="btn btn-lg btn-primary">برای مشاهده سوالات متداول کلیک کنید.</a>
                </div>
            <?php endif; ?>
            <div class="col-md-8 offset-md-2 chat-box">
                <ul class="chat js-chat">
                    <li class="<?= $viewer === 'user' ? 'other' : 'self' ?>">
                        <div class="message">
                            <div class="content">درود بر شما، <br> شما می توانید در این بخش با ما ارتباط برقرار کنید.</div>
                            <hr>
                            <span class="sender-name">پشتیبانی</span>
                        </div>
                    </li>
                    <?php foreach ($messages as $message):
                        $mine = $message['sender'] === $viewer;
                        ?>
                        <li class="<?= $mine ? 'self' : 'other' ?>">
                            <div class="message">
                                <div class="content"><?= nl2br(e($message['body'])) ?></div>
                                <hr>
                                <?php if ($message['attachment'] !== null): ?>
                                    <a href="/files/attachments/<?= e($message['attachment']) ?>" class="btn btn-round btn-success btn-md w-100" target="_blank" rel="noopener">
                                        دانلود فایل ضمیمه (<?= e($message['attachment_name']) ?>)
                                    </a>
                                <?php endif; ?>
                                <span class="sender-name"><?= $message['sender'] === 'user' ? e($investor['name']) : 'پشتیبانی' ?></span>
                                <time>، <?= e(jdate($message['created_at'], true)) ?></time>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <hr class="text-primary">
                <form class="center-block" action="<?= e($formAction) ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-speech"></i></span>
                            <textarea class="form-control" rows="5" name="body" maxlength="5000" required placeholder="پیام خود را اینجا بنویسید ..."><?= e(old('body')) ?></textarea>
                        </div>
                        <div class="mt-3">
                            <label for="attachment" class="font-weight-bold">ضمیمه (اختیاری - تصویر، PDF، TXT یا ZIP، حداکثر <?= $maxKb ?> کیلوبایت)</label>
                            <input type="file" id="attachment" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf,.txt,.zip">
                        </div>
                        <p class="m-t-20">
                            <button class="btn btn-info btn-block" type="submit">ارسال پیام</button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
