/*
 * Buy / sell order forms: show the selected fund's price, deposit wallet,
 * sellable units and the order's estimated total.
 */
(function ($) {
    'use strict';

    var $form = $('.js-order-form');
    if (!$form.length) {
        return;
    }

    var isBuy = $form.data('type') === 'buy';
    var $units = $form.find('.js-units');

    function formatAmount(value) {
        var parts = value.toFixed(6).replace(/\.?0+$/, '').split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return parts.join('.');
    }

    function toLatinDigits(text) {
        return text.replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); });
    }

    function selected() {
        return $form.find('.js-fund-option:checked');
    }

    function update() {
        var $fund = selected();
        if (!$fund.length) {
            return;
        }

        var nav = parseFloat($fund.data('nav'));
        var units = parseInt(toLatinDigits(String($units.val())), 10);

        $form.find('.js-nav').text(isNaN(nav) ? '-' : formatAmount(nav));
        $form.find('.js-report-link').attr('href', $fund.data('report'));
        $form.find('.js-total').text(!isNaN(nav) && units > 0 ? formatAmount(nav * units) : '-');

        if (isBuy) {
            var available = String($fund.data('available')) === '1';
            $form.find('.js-unavailable').toggleClass('d-none', available);
            $form.find('.js-payment').toggleClass('d-none', !available);
            $form.find('.js-address').text($fund.data('address'));
            $form.find('.js-network').text($fund.data('network'));
        } else {
            $form.find('.js-holding').text($fund.data('holding'));
        }
    }

    // Allow digits only in the units field.
    $units.on('input', function () {
        this.value = toLatinDigits(this.value).replace(/[^0-9]/g, '');
        update();
    });

    // iCheck fires "ifChecked" instead of "change" on styled radios.
    $form.on('ifChecked change', '.js-fund-option', update);

    if (!selected().length) {
        $form.find('.js-fund-option').first().prop('checked', true);
    }
    $(update);
})(jQuery);
