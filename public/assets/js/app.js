/*
 * Behaviour shared by all dashboard pages. No inline scripts are used anywhere
 * (see the Content-Security-Policy header in public/index.php).
 */
(function ($) {
    'use strict';

    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Send the CSRF token with every same-origin AJAX request.
    $.ajaxSetup({ headers: { 'X-CSRF-Token': csrfToken, 'Accept': 'application/json' } });

    $(function () {
        // Sortable, searchable tables (newest first).
        $('.js-datatable').each(function () {
            $(this).DataTable({
                order: [[0, 'desc']],
                pageLength: 10,
                autoWidth: false
            });
        });

        // Select boxes with search.
        if ($.fn.select2) {
            $('.select2').select2({ rtl: true, dir: 'rtl', width: '100%' });
        }

        // Opening the notification menu marks everything as read.
        $('.js-notifications-toggle').one('click', function () {
            var url = $(this).data('read-url');
            if (Number($('.js-unread-count').first().text()) === 0) {
                return;
            }
            $.post(url).done(function () {
                $('.js-unread-count').text('0');
            });
        });

        // Ask before destructive actions.
        $(document).on('click', '.js-confirm', function (event) {
            if (!window.confirm($(this).data('confirm') || 'آیا مطمئن هستید؟')) {
                event.preventDefault();
            }
        });

        // Flash messages fade out after a while.
        setTimeout(function () {
            $('.js-auto-dismiss').fadeOut(400);
        }, 10000);

        // Keep the support chat scrolled to the newest message.
        $('.js-chat').each(function () {
            this.scrollTop = this.scrollHeight;
        });

        // Prevent double submission of forms.
        $('form').on('submit', function () {
            var $buttons = $(this).find('button[type="submit"]');
            setTimeout(function () { $buttons.prop('disabled', true); }, 0);
        });
    });
})(jQuery);
