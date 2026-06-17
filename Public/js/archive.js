(function ($) {
    'use strict';

    $(document).on('click', '.archive-toggle', function () {
        var $b = $(this);
        $b.prop('disabled', true);
        $.ajax({
            url: $b.data('url'), method: 'POST',
            data: { _token: $b.data('csrf') }, dataType: 'json'
        }).done(function () { location.reload(); })
          .fail(function () { alert('Error'); $b.prop('disabled', false); });
    });

    $(document).on('click', '.conv-archive-bulk', function () {
        var ids = $('input.conv-checkbox:checked').map(function () { return $(this).val(); }).get();
        if (!ids.length) { return; }
        var $b = $(this);
        $b.prop('disabled', true);
        $.ajax({
            url: $b.data('url'), method: 'POST',
            data: { _token: $b.data('csrf'), conversation_ids: ids }, dataType: 'json'
        }).done(function () { location.reload(); })
          .fail(function () { alert('Error'); $b.prop('disabled', false); });
    });
})(jQuery);
