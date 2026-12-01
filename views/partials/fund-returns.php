<?php
/** Return figures for a fund. Expects $returns (label => percentage string or null). */
?>
<div class="row justify-content-evenly">
    <?php foreach ($returns as $label => $percent):
        $class = $percent === null ? '' : ((float) $percent > 0 ? 'text-success' : ((float) $percent < 0 ? 'text-danger' : ''));
        $text = $percent === null ? '-' : (((float) $percent > 0 ? '+' : '') . $percent . '%');
        ?>
        <div class="portlet box border text-center shadow m-b-20 col-lg-3 col-md-3">
            <h3><?= e($label) ?> : <span dir="ltr" class="font-weight-bold <?= $class ?>"><?= e($text) ?></span></h3>
        </div>
    <?php endforeach; ?>
</div>
