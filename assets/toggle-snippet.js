jQuery(document).ready(function($) {
    $('.toggle-switch').on('change', function() {
        var snippetId = $(this).data('id');
        var active = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: toggleSnippet.ajax_url,
            method: 'POST',
            data: {
                action: 'toggle_snippet',
                id: snippetId,
                active: active,
                _ajax_nonce: toggleSnippet.nonce
            },
            success: function(response) {
                if (!response.success) {
                    alert('Failed to update snippet');
                }
                alert('success');
            }
        });
    });
});
