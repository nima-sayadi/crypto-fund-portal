/*
 * NAV entry page: a Jalali date picker. Picking a date reloads the page for that
 * date (?date=YYYY-MM-DD, Gregorian) so the stored values for it are shown.
 */
(function ($) {
    'use strict';

    var $input = $('.js-nav-date');
    if (!$input.length) {
        return;
    }

    function toGregorian(timestamp) {
        var date = new Date(timestamp);
        var pad = function (n) { return (n < 10 ? '0' : '') + n; };
        return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
    }

    function fromGregorian(value) {
        var parts = value.split('-').map(Number);
        return new Date(parts[0], parts[1] - 1, parts[2]).getTime();
    }

    var current = $input.data('date');
    var initialized = false;

    var picker = $input.pDatepicker({
        format: 'DD MMMM YYYY',
        autoClose: true,
        initialValue: true,
        maxDate: fromGregorian($input.data('max-date')),
        onSelect: function (unix) {
            if (!initialized) {
                return;
            }
            var picked = toGregorian(unix);
            if (picked !== current) {
                window.location.assign('/admin/nav?date=' + picked);
            }
        }
    });
    picker.setDate(fromGregorian(current));
    initialized = true;
})(jQuery);
