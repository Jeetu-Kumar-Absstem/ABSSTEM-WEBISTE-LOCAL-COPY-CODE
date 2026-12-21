<?php
$client_name = get_post_meta(get_the_ID(), '_client_name', true);
$client_logo = get_post_meta(get_the_ID(), '_client_logo', true);
$client_loc  = get_post_meta(get_the_ID(), '_client_location', true);
?>

<div class="testimonial-card">

    <?php if($client_logo): ?>
        <div class="testimonial-logo">
            <img src="<?php echo esc_url($client_logo); ?>" alt="<?php echo esc_attr($client_name); ?>">
        </div>
    <?php endif; ?>

    <div class="testimonial-text">
        "<?php echo wp_trim_words(get_the_content(), 40); ?>"
    </div>

    <?php if($client_name): ?>
        <div class="client-name"><?php echo esc_html($client_name); ?></div>
    <?php endif; ?>

    <?php if($client_loc): ?>
        <div class="client-location"><?php echo esc_html($client_loc); ?></div>
    <?php endif; ?>

</div>
