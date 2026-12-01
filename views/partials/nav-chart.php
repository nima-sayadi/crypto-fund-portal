<?php
/**
 * NAV history chart (Highstock). Expects $history: list of [Y-m-d, nav].
 * Points are placed at 12:00 UTC so the date is the same in every timezone.
 */

\App\View::push('scripts', 'vendor/highcharts/highstock.js');
\App\View::push('scripts', 'vendor/highcharts/modules/accessibility.js');
\App\View::push('scripts', 'vendor/persian-date/persian-date.min.js');
\App\View::push('scripts', 'js/nav-chart.js');

$points = array_map(
    static fn (array $p): array => [strtotime($p[0] . ' 12:00:00 UTC') * 1000, (float) $p[1]],
    $history
);
?>
<div class="portlet box border text-center shadow m-auto col-12">
    <?php if ($points === []): ?>
        <p class="p-20">هنوز قیمتی برای این صندوق ثبت نشده است.</p>
    <?php else: ?>
        <div class="js-nav-chart nav-chart"></div>
        <script type="application/json" class="js-nav-chart-data"><?= json_encode($points) ?></script>
    <?php endif; ?>
</div>
