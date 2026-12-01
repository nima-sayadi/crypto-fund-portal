<?php
/** One-time flash messages set with redirect_with(). */

use App\Support\Session;

foreach (Session::pullFlashes() as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> fill text-center mb-4 font-weight-bold js-auto-dismiss" role="alert">
        <?= e($flash['message']) ?>
    </div>
<?php endforeach;
