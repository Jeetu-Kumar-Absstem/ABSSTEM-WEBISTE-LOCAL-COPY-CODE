<?php get_header(); ?>

<div class="single-event-container">
    <div class="event-header">
        <h1 class="event-title"><?php the_title(); ?></h1>
    </div>

    <div class="event-gallery">
        <?php
        $gallery = get_post_meta(get_the_ID(), '_event_gallery', true);
        if (!empty($gallery)) {
            echo '<div class="gallery-grid">';
            foreach ($gallery as $image_id) {
                $img_url = wp_get_attachment_image_url($image_id, 'large');
                echo '<div class="gallery-item"><img src="' . esc_url($img_url) . '" alt=""></div>';
            }
            echo '</div>';
        } else {
            echo '<p>No gallery images available for this event.</p>';
        }
        ?>
    </div>
</div>

<?php get_footer(); ?>