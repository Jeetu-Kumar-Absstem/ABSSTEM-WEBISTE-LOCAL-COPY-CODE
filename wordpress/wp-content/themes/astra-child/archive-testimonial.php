<?php get_header(); ?>

<div class="testimonail-list-page">

    <div class="testimonial-page-header">
        <h1>What Our Clients Say About Absstem</h1>

        <p>
            Real Stories. Proven Performance. Trusted by Hospitals & Industries Across India.
            Across healthcare and industry, <b>Absstem Technologies</b> delivers reliable, on-site gas generation solutions.
            From <b>medical oxygen (MedO)</b> to <b>industrial oxygen (Idos)</b> and
            <b>nitrogen generator (nGEN / nGENX)</b>, our systems empower clients to achieve
            <b>independence, cost savings, and operational excellence</b>.
            <br><br>
            <b>300+ Installations &nbsp;&nbsp;&nbsp; 26 States & 5 UTs Served</b>
        </p>
    </div>

    <!-- ============================
         CATEGORY FILTER DROPDOWN
    ============================= -->
<div class="testimonial-filter">

    <form method="GET" id="testiFilterForm">
<!-- STATE FILTER -->
        <select name="testi_state" onchange="document.getElementById('testiFilterForm').submit();">
            <option value="">Select State</option>

            <?php
            $states = get_terms([
                'taxonomy'   => 'testimonial_state',
                'hide_empty' => false,
            ]);

            $selected_state = isset($_GET['testi_state']) ? $_GET['testi_state'] : '';

            if (!empty($states)) :
                foreach ($states as $state) : ?>
                    <option value="<?php echo $state->slug; ?>"
                        <?php selected($selected_state, $state->slug); ?>>
                        <?php echo $state->name; ?>
                    </option>
                <?php endforeach;
            endif;
            ?>
        </select>
		
        <!-- CATEGORY FILTER -->
        <select name="testi_cat" onchange="document.getElementById('testiFilterForm').submit();">
            <option value="">Select Category</option>

            <?php
            $terms = get_terms([
                'taxonomy'   => 'testimonial_category',
                'hide_empty' => true,
            ]);

            $selected_cat = isset($_GET['testi_cat']) ? $_GET['testi_cat'] : '';

            if (!empty($terms)) :
                foreach ($terms as $term) : ?>
                    <option value="<?php echo $term->slug; ?>"
                        <?php selected($selected_cat, $term->slug); ?>>
                        <?php echo $term->name; ?>
                    </option>
                <?php endforeach;
            endif;
            ?>
        </select>


    </form>
</div>

    <!-- ============================
         TESTIMONIAL GRID
    ============================= -->
    <div class="testimonial-grid">

    <?php
    // Modify query based on selected category
   $args = array(
    'post_type' => 'testimonial',
    'posts_per_page' => -1,
    'tax_query' => array(
        'relation' => 'AND',
    ),
);

if (!empty($_GET['testi_cat'])) {
    $args['tax_query'][] = array(
        'taxonomy' => 'testimonial_category',
        'field'    => 'slug',
        'terms'    => sanitize_text_field($_GET['testi_cat']),
    );
}

if (!empty($_GET['testi_state'])) {
    $args['tax_query'][] = array(
        'taxonomy' => 'testimonial_state',
        'field'    => 'slug',
        'terms'    => sanitize_text_field($_GET['testi_state']),
    );
}

    $loop = new WP_Query($args);

    if ($loop->have_posts()) :
        
        // ADD: Apply green background only when selected category is MedO
       if ($selected_cat === 'medical-oxygen-generator') {
    $extra_class = 'green-bg';
} elseif ($selected_cat === 'industrial-nitrogen-generator') {
    $extra_class = 'red-bg';
}elseif ($selected_cat === 'industrial-oxygen-generator') {
    $extra_class = 'orange-bg';
} 
		else {
    $extra_class = '';
}

        while ($loop->have_posts()) : $loop->the_post();

            $client_name   = get_post_meta(get_the_ID(), '_client_name', true);
            $client_logo   = get_post_meta(get_the_ID(), '_client_logo', true);
            $client_loc    = get_post_meta(get_the_ID(), '_client_location', true);
    ?>

        <!-- ADD CLASS HERE -->
        <div class="testimonial-card <?php echo $extra_class; ?>">

            <?php if($client_logo): ?>
                <div class="testimonial-logo">
                    <img src="<?php echo esc_url($client_logo); ?>" alt="<?php echo esc_attr($client_name); ?>">
                </div>
            <?php endif; ?>

            <div class="testimonial-text">
                <?php echo wp_trim_words(get_the_content(), 40); ?>
            </div>

            <?php if($client_name): ?>
                <div class="client-name"><?php echo $client_name; ?></div>
            <?php endif; ?>

            <?php if($client_loc): ?>
                <div class="client-location"><?php echo $client_loc; ?></div>
            <?php endif; ?>

        </div>
    
    <?php
        endwhile;
    else :
        echo "<p>No testimonials found.</p>";
    endif;

    wp_reset_postdata();
    ?>

    </div>

</div>

<?php get_footer(); ?>
