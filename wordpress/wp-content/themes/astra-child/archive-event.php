<?php get_header(); ?>

<div class="event-archive-container">
    <?php if (have_posts()) : ?>
        <div class="event-grid">
            <?php while (have_posts()) : the_post(); ?>
                <div class="event-item">
                    <a href="<?php the_permalink(); ?>">
                        <div class="event-image-wrapper">
                            <?php the_post_thumbnail('large'); ?>
                            <div class="event-title-overlay">
                                <h2><?php the_title(); ?></h2>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>No events found.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
