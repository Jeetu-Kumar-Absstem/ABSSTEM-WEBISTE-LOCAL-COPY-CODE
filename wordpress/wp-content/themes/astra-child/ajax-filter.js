jQuery(document).ready(function($) {
    $('#ajax-taxonomy-filter select').on('change', function() {
        $.ajax({
            url: taxFilterData.ajax_url,
            type: 'GET',
            data: $('#ajax-taxonomy-filter').serialize() + '&action=filter_posts_by_tax',
            beforeSend: function() {
                $('#filtered-posts').html('<p>Loading...</p>');
                $('#main').hide(); // Hide default posts
            },
            success: function(response) {
                $('#filtered-posts').html(response);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                $('#filtered-posts').html('<p>Error loading posts.</p>');
            }
        });
    });
});