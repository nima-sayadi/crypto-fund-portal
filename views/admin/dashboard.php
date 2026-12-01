<?php /** Admin home. Expects $pendingOrders, $unreadConversations, $funds. */ ?>
<div class="portlet box border text-center shadow m-auto m-b-20 col-md-6">
    <h1 class="font-weight-bold">مدیریت عزیز، به پنل مدیریتی خود خوش آمدید.</h1>
</div>

<div class="row justify-content-around m-t-40">
    <div class="portlet box border text-center shadow m-b-20 col-md-4">
        <h2 class="font-weight-bold">
            <a href="/admin/orders">درخواست های در انتظار</a> &nbsp;
            <span class="badge <?= $pendingOrders > 0 ? 'badge-danger' : 'badge-success' ?>"><?= (int) $pendingOrders ?></span>
        </h2>
    </div>
    <div class="portlet box border text-center shadow m-b-20 col-md-4">
        <h2 class="font-weight-bold">
            <a href="/admin/support">گفتگو های خوانده نشده</a> &nbsp;
            <span class="badge <?= $unreadConversations > 0 ? 'badge-danger' : 'badge-success' ?>"><?= (int) $unreadConversations ?></span>
        </h2>
    </div>
</div>

<div class="portlet box border shadow m-b-20">
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                <tr>
                    <th class="text-center">صندوق</th>
                    <th class="text-center">قیمت فعلی (NAV)</th>
                    <th class="text-center">هزینه ابطال هر واحد</th>
                    <th class="text-center">کیف پول دریافت</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($funds as $fund): ?>
                    <tr>
                        <td><a href="/funds/<?= (int) $fund['id'] ?>" target="_blank" rel="noopener"><?= e($fund['name']) ?></a></td>
                        <td><?= $fund['current_nav'] === null ? '<span class="text-danger">ثبت نشده</span>' : e(money($fund['current_nav'])) . ' تتر' ?></td>
                        <td><?= e(money($fund['redemption_fee'])) ?> تتر</td>
                        <td class="ltr break-all">
                            <?= $fund['deposit_address'] === null
                                ? '<span class="text-danger">ثبت نشده</span>'
                                : e($fund['deposit_address']) . ' (' . e($fund['deposit_network']) . ')' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="/admin/nav" class="btn btn-success btn-round">ثبت قیمت روزانه</a>
            <a href="/admin/funds" class="btn btn-info btn-round">تنظیمات صندوق ها</a>
        </div>
    </div>
</div>
