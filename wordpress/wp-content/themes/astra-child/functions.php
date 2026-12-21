<?php
/**
 * Astra Child Theme Functions
 *
 * @package Astra Child
 */

/**
 * Enqueue Parent and Child Styles
 */
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );
function astra_child_enqueue_styles() {
    // Load parent theme stylesheet
    wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );

//     // Load child theme stylesheet
//     wp_enqueue_style( 'astra-child-style', get_stylesheet_directory_uri() . '/style.css', array('astra-parent-style'), '1.0.0' );
}

/**
 * ------------------------------------------------
 * ✅ Custom Code Section – Add all custom snippets here
 * ------------------------------------------------
 */

/**
 * Allow SVG uploads safely
 */
add_filter( 'upload_mimes', 'astra_child_enable_svg_uploads' );
function astra_child_enable_svg_uploads( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

add_filter( 'wp_check_filetype_and_ext', 'astra_child_sanitize_svg', 10, 4 );
function astra_child_sanitize_svg( $data, $file, $filename, $mimes ) {
    $filetype = wp_check_filetype( $filename, $mimes );

    if ( $filetype['ext'] === 'svg' ) {
        $data['ext']  = 'svg';
        $data['type'] = 'image/svg+xml';
    }

    return $data;
}
function custom_iframe_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'src' => 'https://14600401.sibforms.com/serve/MUIFAEYrzG3UtyzYBDDbL_BpMnw5xkPfIgi8wQWr8hSpHSdSzeld0oNnhMFNsi_3zHAzY5y7_mv9qybNi8M3FT1lNKyWRfYqKKd8IvOTirW_ogC7g6uotNLbyqMT5SmM9emCUOUYgninqrsifm46Qug-j7EVvsCRTbpLdrbugh07coQeSUgbCijYnC8-squLO9an2-afCve4QC0w', 
            'width' => '600', 
            'height' => '320'
        ), 
        $atts, 
        'iframe'
    );

    return '<iframe src="' . esc_url($atts['src']) . '" width="' . esc_attr($atts['width']) . '" height="' . esc_attr($atts['height']) . '"></iframe>';
}
add_shortcode('iframe', 'custom_iframe_shortcode');
wp_enqueue_style('theme-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
function custom_timeline_script_on_specific_page() {
  // Only load on page ID 123
  if (is_page('about-us')) {
    ?>
   <script>
  const section = document.querySelector(".custom-timeline-section");

  const storyInner = section.querySelector("#storyInner");
  const timeline = section.querySelector("#timeline");
  const prevNavDate = section.querySelector("#prevNavDate");
  const prevNavTitle = section.querySelector("#prevNavTitle");
  const nextNavDate = section.querySelector("#nextNavDate");
  const nextNavTitle = section.querySelector("#nextNavTitle");

  let currentIndex = 1;
  let autoplayInterval;

  const events = [
    {
      title: "Started Journey",
      date: "2017",
      text: "Entered the gas separation industry with a vision to innovate and build high-efficiency solutions.",
      image: "/wp-content/uploads/2025/04/timeline_2017.webp"
    },
    {
      title: "Launched MedO",
      date: "2018",
      text: "Launched our flagship Medical Oxygen Generator (MedO), introducing a game-changing product.",
      image: "/wp-content/uploads/2025/06/absstem-timeline-2018.webp"
    },
    {
      title: "10+ units across 6 states",
      date: "2019",
      text: "Successfully installed 10+ units across 6 states.",
      image: "/wp-content/uploads/2025/06/absstem-timeline-2019.webp"
    },
    {
      title: "Got listed in India’s COVID Taskforce",
      date: "2020",
      text: "Recognized among India’s Top 25 Startup Solutions for COVID-19, playing a key role in medical oxygen supply.",
      image: "/wp-content/uploads/2025/06/Covid-taskforce2025.webp"
    },
    {
      title: "130+ medical oxygen generators nationwide",
      date: "2021",
      text: "Became a preferred supplier for CMSS, delivering 130+ medical oxygen generators nationwide.",
      image: "/wp-content/uploads/2025/06/timeline-2021-img.webp"
    },
    {
      title: "Launched Idos and nGEN",
      date: "2022",
      text: "Expanded into industrial gas markets, launching Idos (Industrial Oxygen) and nGEN (Nitrogen Generators) for diverse applications.",
      image: "/wp-content/uploads/2025/04/timeline_2022.webp"
    },
    {
      title: "Introduced nGENX",
      date: "2023",
      text: "Introduced nGENX, a next-gen nitrogen generator designed for food packaging & pharma industries",
      image: "/wp-content/uploads/2025/06/absstem-timeline-2023.webp"
    },
    {
      title: "Redefining the industry",
      date: "2024",
      text: "Redefining the industry with MedO C, Idos C, and nGENX, launched under NMO, setting new benchmarks in gas technology.",
      image: "/wp-content/uploads/2025/06/Absstem-all-Products.webp"
    }
  ];

  function renderSlides() {
    const slides = [];

    const createSlide = (event) => {
      const div = document.createElement("div");
      div.className = "story-slide";
      div.innerHTML = `
        <div class="story-image">
          <img src="${event.image}" alt="Slide Image">
        </div>
        <div class="story-content">
          <h5><strong>${event.date}</strong></h5>
          <h3>${event.title}</h3>
          <p>${event.text}</p>
        </div>
      `;
      return div;
    };

    // Clone last, all, and first
    slides.push(createSlide(events[events.length - 1]));
    events.forEach(event => slides.push(createSlide(event)));
    slides.push(createSlide(events[0]));

    slides.forEach(slide => storyInner.appendChild(slide));
    storyInner.style.transform = `translateX(-${currentIndex * 100}%)`;
  }

  function renderTimeline() {
    timeline.innerHTML = '';
    events.forEach((event, i) => {
      const div = document.createElement("div");
      div.className = "timeline-event";
      div.textContent = event.date;
      div.onclick = () => {
        jumpToSlide(i + 1);
        restartAutoplay();
      };
      if (i === currentIndex - 1) div.classList.add("active");
      timeline.appendChild(div);
    });
  }

  function updateSlide(animate = true) {
    storyInner.style.transition = animate ? "transform 0.6s ease-in-out" : "none";
    storyInner.style.transform = `translateX(-${currentIndex * 100}%)`;
    renderTimeline();
    updateNav();
  }

  function jumpToSlide(index) {
    currentIndex = index;
    updateSlide();
  }

  function navigate(dir) {
    currentIndex += dir;
    updateSlide();
    restartAutoplay();
  }

  function updateNav() {
    const prev = (currentIndex - 2 + events.length) % events.length;
    const next = (currentIndex % events.length);
    prevNavDate.textContent = events[prev].date;
    prevNavTitle.textContent = events[prev].title;
    nextNavDate.textContent = events[next].date;
    nextNavTitle.textContent = events[next].title;
  }

  storyInner.addEventListener("transitionend", () => {
    if (currentIndex === 0) {
      currentIndex = events.length;
      updateSlide(false);
    } else if (currentIndex === events.length + 1) {
      currentIndex = 1;
      updateSlide(false);
    }
  });

  function startAutoplay() {
    autoplayInterval = setInterval(() => {
      currentIndex++;
      updateSlide();
    }, 5000); // Every 5 seconds
  }

  function restartAutoplay() {
    clearInterval(autoplayInterval);
    startAutoplay();
  }

  // Init
  renderSlides();
  updateSlide();
  startAutoplay();
</script>
    <?php
  }
}
add_action('wp_footer', 'custom_timeline_script_on_specific_page');
// Custom excerpt function - limit by character length
function custom_excerpt_60_chars($text) {
    $raw_excerpt = $text;
    $text = strip_shortcodes($text);
    $text = apply_filters('the_content', $text);
    $text = str_replace(']]>', ']]&gt;', $text);
    $text = wp_strip_all_tags($text);

    if (strlen($text) > 60) {
        $excerpt = substr($text, 0, 90);
        $excerpt = rtrim($excerpt) . '...';
    } else {
        $excerpt = $text;
    }

    return $excerpt;
}

// Apply on archive pages
function modify_archive_excerpt($excerpt) {
    if (is_archive() || is_home()) {
        return custom_excerpt_60_chars($excerpt);
    }
    return $excerpt;
}
add_filter('get_the_excerpt', 'modify_archive_excerpt');

// Register Custom Post Type: Press Releases
function register_press_releases_cpt() {
    $labels = array(
        'name'                  => 'Press Releases',
        'singular_name'         => 'Press Release',
        'menu_name'             => 'Press Releases',
        'name_admin_bar'        => 'Press Release',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Press Release',
        'new_item'              => 'New Press Release',
        'edit_item'             => 'Edit Press Release',
        'view_item'             => 'View Press Release',
        'all_items'             => 'All Press Releases',
        'search_items'          => 'Search Press Releases',
        'not_found'             => 'No press releases found.',
        'not_found_in_trash'    => 'No press releases found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'description'        => 'Post type for company press releases',
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'press-releases'),
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-megaphone',
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions'),
        'taxonomies'         => array('press_release_category'),
        'show_in_rest'       => true,
        'hierarchical'       => false,
    );

    register_post_type('press_release', $args);
}
add_action('init', 'register_press_releases_cpt');

// Register Custom Taxonomy: Press Release Categories
function register_press_release_taxonomy() {
    $labels = array(
        'name'              => 'Press Release Categories',
        'singular_name'     => 'Press Release Category',
        'search_items'      => 'Search Categories',
        'all_items'         => 'All Categories',
        'parent_item'       => 'Parent Category',
        'parent_item_colon' => 'Parent Category:',
        'edit_item'         => 'Edit Category',
        'update_item'       => 'Update Category',
        'add_new_item'      => 'Add New Category',
        'new_item_name'     => 'New Category Name',
        'menu_name'         => 'Categories',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'press-release-category'),
    );

    register_taxonomy('press_release_category', array('press_release'), $args);
}
add_action('init', 'register_press_release_taxonomy');

function register_events_post_type() {
    $labels = array(
        'name'               => 'Events',
        'singular_name'      => 'Event',
        'menu_name'          => 'Events',
        'name_admin_bar'     => 'Event',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Event',
        'new_item'           => 'New Event',
        'edit_item'          => 'Edit Event',
        'view_item'          => 'View Event',
        'all_items'          => 'All Events',
        'search_items'       => 'Search Events',
        'parent_item_colon'  => 'Parent Events:',
        'not_found'          => 'No events found.',
        'not_found_in_trash' => 'No events found in Trash.'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'events'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields')
    );

    register_post_type('event', $args);
}
add_action('init', 'register_events_post_type');
function add_event_gallery_metabox() {
    add_meta_box(
        'event_gallery',
        'Event Gallery',
        'render_event_gallery_metabox',
        'event',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'add_event_gallery_metabox');

function render_event_gallery_metabox($post) {
    wp_nonce_field(basename(__FILE__), 'event_gallery_nonce');
    $gallery = get_post_meta($post->ID, '_event_gallery', true);
    ?>
    <div>
        <a href="#" class="button" id="upload_gallery_button">Add Gallery Images</a>
        <ul id="event_gallery_preview">
            <?php if (!empty($gallery)) {
                foreach ($gallery as $image_id) {
                    $img_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                    echo '<li style="display:inline-block;margin:5px;"><img src="' . esc_url($img_url) . '" width="100"></li>';
                }
            } ?>
        </ul>
        <input type="hidden" name="event_gallery" id="event_gallery_input" value="<?php echo esc_attr(implode(',', (array)$gallery)); ?>">
    </div>
    <script>
        jQuery(document).ready(function($){
            var file_frame;
            $('#upload_gallery_button').on('click', function(e){
                e.preventDefault();
                if (file_frame) {
                    file_frame.open();
                    return;
                }
                file_frame = wp.media({
                    title: 'Select Images',
                    button: {
                        text: 'Add to gallery'
                    },
                    multiple: true
                });
                file_frame.on('select', function(){
                    var selection = file_frame.state().get('selection');
                    var ids = [];
                    var preview = '';
                    selection.map(function(attachment){
                        attachment = attachment.toJSON();
                        ids.push(attachment.id);
                        preview += '<li style="display:inline-block;margin:5px;"><img src="' + attachment.sizes.thumbnail.url + '" width="100"></li>';
                    });
                    $('#event_gallery_input').val(ids.join(','));
                    $('#event_gallery_preview').html(preview);
                });
                file_frame.open();
            });
        });
    </script>
    <?php
}
function save_event_gallery_meta($post_id) {
    if (!isset($_POST['event_gallery_nonce']) || !wp_verify_nonce($_POST['event_gallery_nonce'], basename(__FILE__))) {
        return $post_id;
    }

    $gallery_ids = isset($_POST['event_gallery']) ? explode(',', sanitize_text_field($_POST['event_gallery'])) : [];

    update_post_meta($post_id, '_event_gallery', $gallery_ids);
}
add_action('save_post', 'save_event_gallery_meta');
function custom_post_taxonomies() {

    // Taxonomy 1
    register_taxonomy('Solution', 'post', array(
        'label' => __('Solution'),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
    'show_in_rest' => true, // ✅ required for block editor
        'rewrite' => array('slug' => 'solution'),
    ));

    // Taxonomy 2
    register_taxonomy('Industries', 'post', array(
        'label' => __('Industries'),
        'hierarchical' => true, // like tags
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
    'show_in_rest' => true, // ✅ required for block editor
        'rewrite' => array('slug' => 'industries'),
    ));

    // Taxonomy 3
    register_taxonomy('Insights', 'post', array(
        'label' => __('Insights'),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
    'show_in_rest' => true, // ✅ required for block editor
        'rewrite' => array('slug' => 'insights'),
    ));
}
add_action('init', 'custom_post_taxonomies');
// Register the shortcode to show the filter form
add_shortcode('taxonomy_filter_form', 'custom_taxonomy_filters_form');

function custom_taxonomy_filters_form() {
    if ((!is_home() && !is_archive()) || (is_post_type_archive() && get_post_type() !== 'post')) {
        return '';
    }

    ob_start(); ?>
    <form id="ajax-taxonomy-filter" class="taxonomy-filter-form" style="margin-bottom: 20px;">
        <select name="category" id="filter-category">
            <option value="">All Categories</option>
            <?php foreach (get_categories() as $cat): ?>
                <option value="<?= esc_attr($cat->slug); ?>"><?= esc_html($cat->name); ?></option>
            <?php endforeach; ?>
        </select>

        <select name="solution" id="filter-solution">
            <option value="">All Solutions</option>
            <?php foreach (get_terms(['taxonomy' => 'Solution', 'hide_empty' => false]) as $term): ?>
                <option value="<?= esc_attr($term->slug); ?>"><?= esc_html($term->name); ?></option>
            <?php endforeach; ?>
        </select>

        <select name="insights" id="filter-insights">
            <option value="">All Insights</option>
            <?php foreach (get_terms(['taxonomy' => 'Insights', 'hide_empty' => false]) as $term): ?>
                <option value="<?= esc_attr($term->slug); ?>"><?= esc_html($term->name); ?></option>
            <?php endforeach; ?>
        </select>

        <select name="industries" id="filter-industries">
            <option value="">All Industries</option>
            <?php foreach (get_terms(['taxonomy' => 'Industries', 'hide_empty' => false]) as $term): ?>
                <option value="<?= esc_attr($term->slug); ?>"><?= esc_html($term->name); ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php return ob_get_clean();
}

// Placeholder div for filtered posts
add_action('astra_primary_content_top', 'ajax_filtered_posts_placeholder', 20);
function ajax_filtered_posts_placeholder() {
    if ((is_home() || is_archive()) && !is_post_type_archive()) {
		echo'<h1 class="cpt-archive-title">Absstem Blog: PSA Oxygen &amp; Nitrogen Insights</h1>';
        echo '<div id="filtered-posts"></div>';
    }
}

// AJAX handlers
add_action('wp_ajax_filter_posts_by_tax', 'filter_posts_by_tax');
add_action('wp_ajax_nopriv_filter_posts_by_tax', 'filter_posts_by_tax');

function filter_posts_by_tax() {
    $args = [
        'post_type' => 'post',
        'posts_per_page' => 10,
        'tax_query' => ['relation' => 'AND'],
    ];

    if (!empty($_GET['category'])) {
        $args['tax_query'][] = [
            'taxonomy' => 'category',
            'field' => 'slug',
            'terms' => sanitize_text_field($_GET['category']),
        ];
    }

    if (!empty($_GET['solution'])) {
        $args['tax_query'][] = [
            'taxonomy' => 'Solution',
            'field' => 'slug',
            'terms' => sanitize_text_field($_GET['solution']),
        ];
    }

    if (!empty($_GET['insights'])) {
        $args['tax_query'][] = [
            'taxonomy' => 'Insights',
            'field' => 'slug',
            'terms' => sanitize_text_field($_GET['insights']),
        ];
    }

    if (!empty($_GET['industries'])) {
        $args['tax_query'][] = [
            'taxonomy' => 'Industries',
            'field' => 'slug',
            'terms' => sanitize_text_field($_GET['industries']),
        ];
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        ob_start();
        echo '<div class="ast-blog-layout-4-grid"><div class="ast-row">';
        while ($query->have_posts()) : $query->the_post(); ?>
            <article class="ast-col-md-4 ast-article-post ast-post format-standard ast-grid-common-col">
                <div <?php astra_blog_layout_class('blog-layout-4'); ?>>
                    <div class="post-content <?php echo wp_kses_post(astra_attr('ast-grid-common-col')); ?>">
                        <?php astra_blog_post_thumbnail_and_title_order(); ?>
                        <div class="entry-content clear" <?php echo wp_kses_post(astra_attr('article-entry-content-blog-layout', ['class' => ''])); ?>>
<?php
astra_entry_content_before();

// Get excerpt and trim to 60 characters
$excerpt = get_the_excerpt();
$trimmed_excerpt = mb_strimwidth($excerpt, 0, 60, '...');
echo '<p style="text-align:center;">' . esc_html($trimmed_excerpt) . '</p>';

astra_entry_content_after();

wp_link_pages([
    'before' => '<div class="page-links">' . esc_html(astra_default_strings('string-blog-page-links-before', false)),
    'after' => '</div>',
    'link_before' => '<span class="page-link">',
    'link_after' => '</span>',
]);
?>


                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile;
        echo '</div></div>';
        wp_reset_postdata();
        echo ob_get_clean();
    } else {
        echo '<p>No posts found.</p>';
    }

    wp_die();
}

// Enqueue JS
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('ajax-tax-filter', get_stylesheet_directory_uri() . '/ajax-filter.js', ['jquery'], null, true);
    wp_localize_script('ajax-tax-filter', 'taxFilterData', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
});
add_filter('the_title', 'limit_post_title_on_listings_only', 10, 2);
function limit_post_title_on_listings_only($title, $post_id) {
    if (is_admin() || is_singular()) {
        return $title; // Skip admin and single post page
    }

    $max_chars = 70; // Character limit

    if (mb_strlen($title) > $max_chars) {
        $title = mb_substr($title, 0, $max_chars) . '…';
    }

    return $title;
}
function trimmed_title_shortcode($atts) {
    $atts = shortcode_atts([
        'max' => 90,
        'tag' => 'h4',
        'class' => 'custom-loop-title',
    ], $atts);

    $title = get_the_title();
    $permalink = get_permalink();

    if (mb_strlen($title) > $atts['max']) {
        $title = mb_substr($title, 0, $atts['max']) . '…';
    }

    $title_link = '<a href="' . esc_url($permalink) . '">' . esc_html($title) . '</a>';

    return '<' . $atts['tag'] . ' class="' . esc_attr($atts['class']) . '">' . $title_link . '</' . $atts['tag'] . '>';
}
add_shortcode('trimmed_title', 'trimmed_title_shortcode');

/**
 * Trim post excerpts to 60 characters only on archive pages for posts.
 */
add_filter('get_the_excerpt', 'custom_trim_excerpt_to_60_chars_on_post_archive', 20, 2);
function custom_trim_excerpt_to_60_chars_on_post_archive($excerpt, $post) {
    // Only modify on the front-end
    if (is_admin()) {
        return $excerpt;
    }

    // Only apply on main blog page, category, tag, or post type archive of 'post'
    if ((is_home() || is_category() || is_tag() || is_archive()) && $post->post_type === 'post') {
        $excerpt = strip_tags($excerpt); // Optional: Remove HTML tags
        $excerpt = mb_strimwidth($excerpt, 0, 60, '...');
    }

    return $excerpt;
}
add_action('elementor/query/query_args', function( $query ) {
    if ( isset($query['tax_query']) && is_array($query['tax_query']) ) {
        // Set the global relation to OR for multiple terms in the same taxonomy
        $query['tax_query']['relation'] = 'OR';
    }
    return $query;
});
add_action('wp_head', 'custom_schema_markup');
function custom_schema_markup() {
	 if ( is_front_page() ) {
       echo'<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "ABSSTEM TECHNOLOGIES LLP",
  "alternateName": "Absstem",
  "url": "https://absstem.com/",
  "logo": "https://absstem.com/wp-content/uploads/2025/03/Absstem_logo.svg",
  "description": "Absstem is an India-based manufacturer and turnkey provider of on-site PSA oxygen and nitrogen plants, delivering design, manufacturing, installation, commissioning, and long-term support for healthcare and industrial applications.",
  "foundingDate": "2017-01-17",
  "founder": [
    {
      "@type": "Person",
      "name": "Pradeep Sati"
    },
    {
      "@type": "Person",
      "name": "Mohit Sharma"
    }
  ],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Plot No. 591, Sector 8, Phase IV, IMT Manesar",
    "addressLocality": "Gurugram",
    "addressRegion": "Haryana",
    "postalCode": "122052",
    "addressCountry": "IN"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-1800-3010-3394",
    "contactType": "customer support",
    "availableLanguage": [
      "English",
      "Hindi",
      "Telugu",
      "Tamil",
      "Malayalam"
    ],
    "hoursAvailable": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday"
      ],
      "opens": "09:00",
      "closes": "18:00"
    }
  },
  "email": "info@absstem.com",
  "areaServed": {
    "@type": "Country",
    "name": "India"
  },
  "sameAs": [
    "https://www.linkedin.com/company/absstem/",
    "https://www.linkedin.com/company/absstem_industrial/",
    "https://www.facebook.com/absstem/",
    "https://www.facebook.com/absstemindustrial/",
    "https://www.instagram.com/absstem_industrial/",
    "https://x.com/absstem",
    "https://www.youtube.com/@AbsstemTechnologiesLLP",
    "https://primeinsights.in/absstem-industrial-solutions-pvt-ltd/",
    "https://theprint.in/ani-press-releases/delivering-oxygen-to-indias-remotest-parts-the-story-of-absstem/787393/"
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "On-Site PSA Oxygen and Nitrogen Plants",
  "serviceType": "Turnkey PSA Gas Generation Plants",
  "provider": {
    "@type": "Organization",
    "name": "Absstem",
    "url": "https://absstem.com/"
  },
  "description": "End-to-end turnkey delivery of on-site PSA oxygen and nitrogen plants in India, covering system design, manufacturing, installation, commissioning, and long-term operational support for healthcare and industrial facilities.",
  "areaServed": {
    "@type": "Country",
    "name": "India"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "@id": "https://absstem.com/#key-psa-solutions",
  "name": "Absstem Key PSA Plant Solutions",
  "itemListOrder": "https://schema.org/ItemListUnordered",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "item": {
        "@type": "Service",
        "name": "MedO – PSA Medical Oxygen Generator",
        "url": "https://absstem.com/psa-medical-oxygen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 2,
      "item": {
        "@type": "Service",
        "name": "Idos – PSA Industrial Oxygen Generator",
        "url": "https://absstem.com/psa-industrial-oxygen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 3,
      "item": {
        "@type": "Service",
        "name": "nGEN – PSA Industrial Nitrogen Generator",
        "url": "https://absstem.com/psa-industrial-nitrogen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 4,
      "item": {
        "@type": "Service",
        "name": "nGENX – Compact PSA Industrial Nitrogen Generator",
        "url": "https://absstem.com/compact-psa-nitrogen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 5,
      "item": {
        "@type": "Service",
        "name": "Idos C – Custom PSA Industrial Oxygen Generator",
        "url": "https://absstem.com/custom-psa-industrial-oxygen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 6,
      "item": {
        "@type": "Service",
        "name": "MedO C – Custom PSA Medical Oxygen Generator",
        "url": "https://absstem.com/custom-psa-medical-oxygen-generator/"
      }
    },
    {
      "@type": "ListItem",
      "position": 7,
      "item": {
        "@type": "Service",
        "name": "Absstem Shield – AMC & CMC Support Services",
        "url": "https://absstem.com/shield/"
      }
    }
  ]
}
</script>
';
    }
    if (is_page('psa-medical-oxygen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "MedO – Medical Oxygen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "MedO – PSA Medical Oxygen Generator",
  "image": [
    "https://absstem.com/wp-content/uploads/2026/05/absstem-medo-plant-front.webp"
  ],
  "description": "MedO is Absstem ISO 13485-certified PSA medical oxygen generator for hospitals, nursing homes, and healthcare facilities. Produces 93–96% medical-grade oxygen compliant with Indian Pharmacopoeia, WHO, USP, and BP. Available from 100 LPM to 60,000+ LPM with IIoT remote monitoring* and 10-year molecular sieve warranty.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Absstem Technologies LLP",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Manesar, Gurugram",
      "addressRegion": "Haryana",
      "addressCountry": "IN"
    }
  },
  "countryOfOrigin": {
    "@type": "Country",
    "name": "India"
  },
  "model": "MedO Series",
  "category": "Medical Oxygen Generator",
  "keywords": "PSA medical oxygen generator, hospital oxygen plant, on-site oxygen generator, ISO 13485 oxygen generator India",
  "url": "https://absstem.com/psa-medical-oxygen-generator/",
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Technology",
      "value": "Pressure Swing Adsorption (PSA)"
    },
    {
      "@type": "PropertyValue",
      "name": "Oxygen Purity",
      "value": "93–96% (Indian Pharmacopoeia, WHO, USP, BP compliant)"
    },
    {
      "@type": "PropertyValue",
      "name": "Flow Range",
      "value": "100 LPM to 60,000+ LPM"
    },
    {
      "@type": "PropertyValue",
      "name": "Delivery Pressure",
      "value": "5.5 barg standard"
    },
    {
      "@type": "PropertyValue",
      "name": "Operation",
      "value": "Continuous 24×7 | Auto idle mode | Auto-restart"
    },
    {
      "@type": "PropertyValue",
      "name": "Monitoring",
      "value": "IIoT-enabled remote monitoring* (add on-cost)"
    },
    {
      "@type": "PropertyValue",
      "name": "Sieve Warranty",
      "value": "10-year molecular sieve performance warranty"
    },
    {
      "@type": "PropertyValue",
      "name": "Manufacturing Certification",
      "value": "ISO 13485:2016 by TÜV Nord"
    },
    {
      "@type": "PropertyValue",
      "name": "Country of Manufacture",
      "value": "India (Manesar, Gurugram, Haryana)"
    },
    {
      "@type": "PropertyValue",
      "name": "PESO Licence",
      "value": "Not required – PSA generators are exempt"
    }
  ],
  "hasCertification": [
    {
      "@type": "Certification",
      "name": "ISO 13485:2016",
      "issuedBy": {
        "@type": "Organization",
        "name": "TÜV Nord"
      }
    },
    {
      "@type": "Certification",
      "name": "ISO 9001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 14001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 45001:2018"
    }
  ],
  "offers": {
    "@type": "Offer",
    "url": "https://absstem.com/psa-medical-oxygen-generator/",
    "priceCurrency": "INR",
    "price": "0",
    "priceSpecification": {
      "@type": "PriceSpecification",
      "description": "Price on request – varies by capacity (LPM) and configuration"
    },
    "availability": "https://schema.org/InStock",
    "seller": {
      "@type": "Organization",
      "name": "Absstem Technologies LLP"
    },
    "areaServed": {
      "@type": "Country",
      "name": "India"
    }
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "197",
    "bestRating": "5",
    "worstRating": "1"
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Geetanjali Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Hisar",
          "addressRegion": "Haryana"
        }
      },
      "reviewBody": "We are absolutely satisfied with MedO and the team that has been guiding us throughout the process of installation and service.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Apex Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Varanasi",
          "addressRegion": "Uttar Pradesh"
        }
      },
      "reviewBody": "The MedO 425 LPM oxygen plant operates flawlessly. Absstem has delivered a product and service that we trust.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "General Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Morbi",
          "addressRegion": "Gujarat"
        }
      },
      "reviewBody": "Installed the MedO 6 100 LPM plant and we are fully satisfied with its performance. Service support is prompt.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Community Health Centre",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Panna",
          "addressRegion": "Madhya Pradesh"
        }
      },
      "reviewBody": "Our MedO 6 100 LPM oxygen plant works perfectly. The purity is maintained well, and we are happy with Absstem service quality.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "General Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Yellapura",
          "addressRegion": "Karnataka"
        }
      },
      "reviewBody": "The MedO 6 100 LPM unit performs reliably and consistently. We are satisfied with the plant and support team of Absstem.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Meher Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Dehradun",
          "addressRegion": "Uttarakhand"
        }
      },
      "reviewBody": "We installed the MedO 425 LPM plant, and it has been functioning smoothly. The consistent purity and dependable support from Absstem are commendable.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Rahman Hospital Pvt. Ltd.",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Guwahati",
          "addressRegion": "Assam"
        }
      },
      "reviewBody": "The MedO 15 250 LPM plant runs efficiently and provides the required oxygen purity. We appreciate Absstem team ongoing service assistance.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "SDH Kupwara",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Kupwara",
          "addressRegion": "Jammu & Kashmir"
        }
      },
      "reviewBody": "Our MedO 6 100 LPM plant is operational and reliable. Oxygen purity is stable and the support team is responsive.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Government General Hospital",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Mahe",
          "addressRegion": "Puducherry"
        }
      },
      "reviewBody": "The MedO 12 200 LPM plant is running well. We are pleased with its consistency and Absstem support.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is a medical oxygen generator?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A medical oxygen generator is a PSA-based system that produces medical-grade oxygen on-site from atmospheric air. It replaces cylinders and liquid oxygen by delivering continuous hospital-grade oxygen directly into the medical gas pipeline network. MedO is Absstem hospital-grade PSA medical oxygen generator designed for 24×7 healthcare facilities."
      }
    },
    {
      "@type": "Question",
      "name": "How does a PSA medical oxygen generator work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A PSA medical oxygen generator separates oxygen from atmospheric air using zeolite molecular sieves. Compressed and dried air passes through twin adsorption vessels where nitrogen is retained while oxygen passes through at 93–96% purity. One vessel generates oxygen while the other regenerates, ensuring continuous oxygen supply."
      }
    },
    {
      "@type": "Question",
      "name": "Is oxygen produced by MedO safe for patient use?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO produces oxygen at 93±3% purity in compliance with the Indian Pharmacopoeia, WHO, USP and British Pharmacopoeia standards. The system continuously monitors oxygen purity and automatically diverts off-spec gas while switching to backup if purity falls below the required level."
      }
    },
    {
      "@type": "Question",
      "name": "Can MedO replace oxygen cylinders completely in hospitals?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO is designed to serve as the primary oxygen source for hospitals by connecting directly to the Medical Gas Pipeline System (MGPS). Oxygen cylinders can be retained only as an emergency backup for additional safety."
      }
    },
    {
      "@type": "Question",
      "name": "How do hospitals select the right MedO capacity?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The appropriate MedO capacity depends on hospital bed count, ICU and operation theatre demand, MGPS load, oxygen consumption and peak usage. Absstem engineers assess these requirements and recommend the right system configuration."
      }
    },
    {
      "@type": "Question",
      "name": "Is ISO 13485 certification required for a medical oxygen plant in India?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ISO 13485 is the international quality management standard for medical device manufacturers. Although it is not currently mandatory for PSA oxygen plant manufacturers in India, it is increasingly preferred by NABH-accredited hospitals and government procurement agencies. Absstem is ISO 13485:2016 certified by TÜV Nord."
      }
    },
    {
      "@type": "Question",
      "name": "What maintenance does MedO need?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Routine maintenance includes monthly air filter replacement, quarterly compressor servicing, annual desiccant dryer inspection and continuous IIoT-based monitoring* of zeolite molecular sieve performance. The molecular sieve carries a 10-year performance warranty under normal operating conditions, with AMC and CMC support available through Absstem Shield."
      }
    }
  ]
}
</script>


';
    }
	if (is_page('custom-psa-medical-oxygen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "MedO C – Custom Medical Oxygen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "MedO C – Affordable PSA Medical Oxygen Generator for Small Hospitals & Nursing Homes",
"image": [
    "https://absstem.com/wp-content/uploads/2026/07/medo-custom-img.webp"
  ],
  "description": "MedO C is Absstem economical, compact PSA medical oxygen generator for small hospitals (up to ~100 beds), nursing homes, community health centres, and rural healthcare facilities. Launched in 2024, it delivers 93–96% pharmacopoeia-compliant oxygen with IIoT monitoring* and 10-year sieve warranty – at a significantly lower investment than full-scale MedO.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Absstem Technologies LLP",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Manesar, Gurugram",
      "addressRegion": "Haryana",
      "addressCountry": "IN"
    }
  },
  "model": "MedO C Series",
  "category": "Compact PSA Medical Oxygen Generator",
  "url": "https://absstem.com/custom-psa-medical-oxygen-generator/",
  "countryOfOrigin": {
    "@type": "Country",
    "name": "India"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Technology",
      "value": "Pressure Swing Adsorption (PSA)"
    },
    {
      "@type": "PropertyValue",
      "name": "Oxygen Purity",
      "value": "93–96% (Indian Pharmacopoeia, WHO, USP, BP compliant)"
    },
    {
      "@type": "PropertyValue",
      "name": "Flow Range",
      "value": "50 LPM to 150 LPM"
    },
    {
      "@type": "PropertyValue",
      "name": "Typical Facility Size",
      "value": "Up to ~100 beds – nursing homes, small hospitals, CHCs"
    },
    {
      "@type": "PropertyValue",
      "name": "Delivery Pressure",
      "value": "5.5 barg standard"
    },
    {
      "@type": "PropertyValue",
      "name": "Operation",
      "value": "Continuous 24×7 | Auto idle mode | Auto-restart"
    },
    {
      "@type": "PropertyValue",
      "name": "Monitoring",
      "value": "IIoT-enabled remote monitoring* – add-on facility "
    },
    {
      "@type": "PropertyValue",
      "name": "Sieve Warranty",
      "value": "10-year molecular sieve performance warranty"
    },
    {
      "@type": "PropertyValue",
      "name": "Manufacturing Certification",
      "value": "ISO 13485:2016 by TÜV Nord"
    },
    {
      "@type": "PropertyValue",
      "name": "Format",
      "value": "Compact, modular – faster installation, smaller footprint"
    },
    {
      "@type": "PropertyValue",
      "name": "PESO Licence",
      "value": "Not required – PSA generators are exempt"
    },
    {
      "@type": "PropertyValue",
      "name": "Launched",
      "value": "2024"
    }
  ],
  "hasCertification": [
    {
      "@type": "Certification",
      "name": "ISO 13485:2016",
      "issuedBy": {
        "@type": "Organization",
        "name": "TÜV Nord"
      }
    },
    {
      "@type": "Certification",
      "name": "ISO 9001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 14001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 45001:2018"
    }
  ],
  "offers": {
    "@type": "Offer",
    "url": "https://absstem.com/custom-psa-medical-oxygen-generator/",
    "priceCurrency": "INR",
    "price": "0",
    "priceSpecification": {
      "@type": "PriceSpecification",
      "description": "Price on request – varies by capacity (LPM) and configuration"
    },
    "availability": "https://schema.org/InStock",
    "seller": {
      "@type": "Organization",
      "name": "Absstem Technologies LLP"
    },
    "areaServed": {
      "@type": "Country",
      "name": "India"
    }
  },
  "isRelatedTo": {
    "@type": "Product",
    "name": "MedO – PSA Medical Oxygen Generator for Hospitals",
    "url": "https://absstem.com/psa-medical-oxygen-generator/"
  },
"aggregateRating": {
"@type": "AggregateRating",
"ratingValue": "4.9",
"reviewCount": "150"
},
"review": [
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "Geetanjali Hospital",
"address": {
"@type": "PostalAddress",
"addressLocality": "Hisar",
"addressRegion": "Haryana"
}
},
"reviewBody": "We are absolutely satisfied with MedO and the team that has been guiding us throughout the process of installation and service.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "Apex Hospital",
"address": {
"@type": "PostalAddress",
"addressLocality": "Varanasi",
"addressRegion": "Uttar Pradesh"
}
},
"reviewBody": "The MedO 425 LPM oxygen plant operates flawlessly. Absstem has delivered a product and service that we trust.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "General Hospital",
"address": {
"@type": "PostalAddress",
"addressLocality": "Morbi",
"addressRegion": "Gujarat"
}
},
"reviewBody": "Installed the MedO 6 100 LPM plant and we are fully satisfied with its performance. Service support is prompt.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "Community Health Centre",
"address": {
"@type": "PostalAddress",
"addressLocality": "Panna",
"addressRegion": "Madhya Pradesh"
}
},
"reviewBody": "Our MedO 6 100 LPM oxygen plant works perfectly. The purity is maintained well, and we’re happy with Absstem’s service quality.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "General Hospital",
"address": {
"@type": "PostalAddress",
"addressLocality": "Yellapura",
"addressRegion": "Karnataka"
}
},
"reviewBody": "The MedO 6 100 LPM unit performs reliably and consistently. We are satisfied with the plant and Absstem’s support team.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "Meher Hospital",
"address": {
"@type": "PostalAddress",
"addressLocality": "Dehradun",
"addressRegion": "Uttarakhand"
}
},
"reviewBody": "We installed the MedO 425 LPM plant, and it has been functioning smoothly. The consistent purity and dependable support from Absstem are commendable.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
},
{
"@type": "Review",
"author": {
"@type": "Organization",
"name": "Rahman Hospital Pvt. Ltd.",
"address": {
"@type": "PostalAddress",
"addressLocality": "Guwahati",
"addressRegion": "Assam"
}
},
"reviewBody": "The MedO 15 250 LPM plant runs efficiently and provides the required oxygen purity. We appreciate Absstem’s ongoing service assistance.",
"reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
}
] 
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the MedO C Series?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MedO C is Absstem economical, compact medical oxygen generator for small hospitals, nursing homes, and rural healthcare facilities. Launched in 2024, it delivers all core MedO performance benefits – 90–96% IP/WHO/USP purity, IIoT monitoring*, 10-year sieve warranty – at a significantly lower investment. Designed for facilities up to ~150 beds where cost-efficiency is a priority."
      }
    },
    {
      "@type": "Question",
      "name": "What is the difference between MedO C and MedO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MedO C is Absstem economical, compact series for small hospitals and nursing homes (up to ~100 beds, 50–150 LPM). MedO is the full-scale custom-engineered medical oxygen generator for hospitals of all sizes (100 to 1,000+ beds). Both share the same purity standard, ISO 13485 manufacturing, IIoT monitoring*, and 10-year sieve warranty. For larger hospitals, MedO is recommended."
      }
    },
    {
      "@type": "Question",
      "name": "Is MedO C purity safe for patients?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO C produces oxygen at 93±3% purity – compliant with Indian Pharmacopoeia, WHO, USP, and British Pharmacopoeia for all medical applications. This is the same purity standard as MedO and is accepted for ICU, OT, NICU, emergency, and general ward use. Clinical evidence confirms PSA oxygen at 93% is medically equivalent to 99.5% cryogenic oxygen for all applications."
      }
    },
    {
      "@type": "Question",
      "name": "Can MedO C replace oxygen cylinders completely?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO C is designed to act as the primary oxygen source for small hospitals and clinics. It eliminates cylinder refilling delays, storage risks, and supply disruptions while ensuring uninterrupted 24×7 oxygen availability."
      }
    },
    {
      "@type": "Question",
      "name": "Can MedO C support an ICU or operation theatre?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO C produces 93–96% purity oxygen – the same pharmacopoeia-compliant standard as any medical oxygen system. It connects to the hospital MGPS and supplies all ward types including ICU, OT, emergency, and general wards. The system automated purity monitoring ensures continuous compliance with medical oxygen standards."
      }
    },
    {
      "@type": "Question",
      "name": "Is MedO C available for government hospitals and CHCs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO C is specifically designed for community health centres, sub-district hospitals, rural government healthcare facilities, and budget-constrained institutions. Absstem has installed MedO systems across government healthcare facilities in 25+ states. ISO 13485 manufacturing documentation supports government procurement compliance."
      }
    }
  ]
}
</script>
';
    }
	if (is_page('psa-industrial-oxygen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Idos – Industrial Oxygen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">

{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "Idos – PSA Industrial Oxygen Generator for Manufacturing & Process Industries",
  "image": [
    "https://absstem.com/wp-content/uploads/2026/08/industrial-oxygen-generator.webp"
  ],
  "description": "Idos is Absstem PSA industrial oxygen generator for manufacturing and process industries. Delivers 90–96% purity oxygen at 1 to 5,000 Nm³/hr for steel & metal processing, aquaculture, wastewater treatment, pulp & paper, and ozone generation. Fully engineered, installed, and commissioned on-site. 10-year zeolite molecular sieve warranty. PESO licence not required.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Absstem Technologies LLP",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Plot no. 591, Sector 8, Phase IV IMT Manesar",
      "addressLocality": "Gurugram",
      "addressRegion": "Haryana",
      "postalCode": "122052",
      "addressCountry": "IN"
    }
  },
  "model": "Idos Series",
  "category": "PSA Industrial Oxygen Generator",
  "url": "https://absstem.com/psa-industrial-oxygen-generator/",
  "countryOfOrigin": {
    "@type": "Country",
    "name": "India"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Technology",
      "value": "Pressure Swing Adsorption (PSA) with Zeolite Molecular Sieves"
    },
    {
      "@type": "PropertyValue",
      "name": "Oxygen Purity",
      "value": "90–96% (configurable per application)"
    },
    {
      "@type": "PropertyValue",
      "name": "Flow Range",
      "value": "1 to 5,000 Nm³/hr"
    },
    {
      "@type": "PropertyValue",
      "name": "Delivery Pressure",
      "value": "5.5 barg standard (higher pressures available on demand)"
    },
    {
      "@type": "PropertyValue",
      "name": "Operation",
      "value": "Continuous 24×7 | Automatic idle mode | Auto start/stop"
    },
    {
      "@type": "PropertyValue",
      "name": "Control System",
      "value": "HD touchscreen HMI with PLC automation"
    },
    {
      "@type": "PropertyValue",
      "name": "Monitoring",
      "value": "IIoT-enabled remote monitoring* – add-on facility"
    },
    {
      "@type": "PropertyValue",
      "name": "Sieve Warranty",
      "value": "10-year zeolite molecular sieve performance warranty"
    },
    {
      "@type": "PropertyValue",
      "name": "Air-to-Oxygen Ratio",
      "value": "Industry-leading – lowest in class"
    },
    {
      "@type": "PropertyValue",
      "name": "Manufacturing Certification",
      "value": "ISO 13485:2016 by TÜV Nord | ISO 9001:2015 | ISO 14001:2015 | ISO 45001:2018"
    },
    {
      "@type": "PropertyValue",
      "name": "PESO Licence",
      "value": "Not required – PSA generators are exempt under Gas Cylinders Rules 2016"
    },
    {
      "@type": "PropertyValue",
      "name": "Recognition",
      "value": "DIPP Recognised – Startup India"
    },
    {
      "@type": "PropertyValue",
      "name": "Country of Manufacture",
      "value": "India – Plot 591, Sector 8, Phase IV IMT Manesar, Gurugram, Haryana"
    }
  ],
  "hasCertification": [
    {
      "@type": "Certification",
      "name": "ISO 13485:2016",
      "issuedBy": {
        "@type": "Organization",
        "name": "TÜV Nord"
      }
    },
    {
      "@type": "Certification",
      "name": "ISO 9001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 14001:2015"
    },
    {
      "@type": "Certification",
      "name": "ISO 45001:2018"
    },
    {
      "@type": "Certification",
      "name": "DIPP Startup India Recognition"
    }
  ],
  "offers": {
    "@type": "Offer",
    "url": "https://absstem.com/psa-industrial-oxygen-generator/",
    "priceCurrency": "INR",
    "price": "0",
    "priceSpecification": {
      "@type": "PriceSpecification",
      "description": "Price on request – varies by flow capacity (Nm³/hr), purity, and application"
    },
    "availability": "https://schema.org/InStock",
    "seller": {
      "@type": "Organization",
      "name": "Absstem Technologies LLP"
    },
    "areaServed": {
      "@type": "Country",
      "name": "India"
    }
  },
  "isRelatedTo": [
    {
      "@type": "Product",
      "name": "Idos C – Affordable PSA Industrial Oxygen Generator for SMEs",
      "url": "https://absstem.com/custom-psa-industrial-oxygen-generator/"
    },
    {
      "@type": "Product",
      "name": "MedO – PSA Medical Oxygen Generator for Hospitals",
      "url": "https://absstem.com/psa-medical-oxygen-generator/"
    }
  ],
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Sandhar Technologies",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Haridwar",
          "addressRegion": "Uttarakhand"
        }
      },
      "reviewBody": "We have installed Oxygen Generator supplied from M/s Absstem Industrial Solutions Pvt Limited at our plant. We are extremely satisfied with the performance of the supplied equipment and have been able to realize significant monetary savings on our overall process and operational costs. We appreciate their proactive after sales support provided at our site.",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      }
    }
  ]
}


</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the difference between a PSA oxygen generator and a PSA oxygen plant?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "There is no technical difference between a PSA oxygen generator and a PSA oxygen plant. Both use PSA technology to generate oxygen on-site from atmospheric air. The term generator refers to the oxygen separation unit, while plant means the complete on-site system including compressors, storage, controls, installation, and commissioning. At Absstem, every PSA oxygen generator is delivered as a fully installed PSA oxygen plant."
      }
    },
    {
      "@type": "Question",
      "name": "What is an industrial oxygen generator used for?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "An industrial oxygen generator is used to produce oxygen on-site for industrial processes such as steel and metal processing, aquaculture, wastewater treatment, pulp & paper, and ozone generation. It provides a continuous and reliable oxygen supply without dependence on cylinders or liquid oxygen."
      }
    },
    {
      "@type": "Question",
      "name": "How does a PSA oxygen generator work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A PSA oxygen generator works by separating oxygen from compressed atmospheric air using zeolite molecular sieves. Nitrogen is adsorbed under pressure while oxygen passes through and is collected in storage tanks. The system operates in automated cycles to deliver continuous, on-site oxygen at the required purity, pressure, and flow for industrial applications."
      }
    },
    {
      "@type": "Question",
      "name": "Can Idos replace oxygen cylinders and liquid oxygen completely?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Idos is designed to act as the primary oxygen source for industrial operations. It eliminates cylinder handling, storage risks, transport delays, and dependency on external oxygen suppliers while ensuring uninterrupted 24×7 oxygen availability."
      }
    },
    {
      "@type": "Question",
      "name": "What oxygen purity and flow does Idos provide?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos delivers standard oxygen purity of 90–96%. Flow capacities range from 1 to 5,000 Nm³/hr, and each system is engineered based on actual process requirements."
      }
    },
    {
      "@type": "Question",
      "name": "How do industries select the right Idos capacity?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos capacity is selected based on oxygen flow demand, purity requirement, operating hours, and peak process load. Absstem engineers evaluate these parameters and design a customised PSA oxygen system to ensure stable purity, pressure, and long-term operational reliability."
      }
    },
    {
      "@type": "Question",
      "name": "What is the difference between Idos and MedO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos is an industrial PSA oxygen generator for steel, aquaculture, wastewater treatment, and ozone generation. MedO is Absstem ISO 13485-certified medical oxygen generator for hospitals, with pharmacopoeia-compliant purity and MGPS integration. For hospital oxygen requirements, MedO is recommended."
      }
    },
    {
      "@type": "Question",
      "name": "What maintenance does Idos need?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos requires monthly filter checks, quarterly compressor servicing, and an annual dryer inspection. The zeolite molecular sieve is continuously monitored via IIoT* and carries a 10-year performance warranty. Ongoing AMC and CMC support is available through Absstem Shield."
      }
    }
  ]
}
</script>
';
    }
	if (is_page('custom-psa-industrial-oxygen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Idos C – Custom Industrial Oxygen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "Idos C – Custom Industrial Oxygen Generator",
  "image": "https://absstem.com/wp-content/uploads/2025/05/idos-custom.webp",
  "description": "Idos C is a custom PSA-based industrial oxygen generator by Absstem Technologies LLP, delivered as a complete on-site oxygen generation system for SMEs, OEMs, and small-to-mid scale industries. Designed for low-to-medium oxygen demand, Idos C delivers stable 90-96% oxygen purity with fast commissioning, compact installation, and reliable 24×7 operation for applications such as steel processing, aquaculture, wastewater treatment, pulp and paper, ozone generation, and OEM integrations.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },

"additionalProperty": [
  {
    "@type": "PropertyValue",
    "name": "Technology type",
    "value": "Pressure Swing Adsorption (PSA)"
  },
  {
    "@type": "PropertyValue",
    "name": "Oxygen purity range",
    "value": "90-96%"
  },
  {
    "@type": "PropertyValue",
    "name": "Oxygen flow range",
    "value": "1 to 100 Nm³/hr"
  },
  {
    "@type": "PropertyValue",
    "name": "Delivery pressure",
    "value": "5.5 barg (higher pressures available on demand)"
  },
  {
    "@type": "PropertyValue",
    "name": "Duty cycle",
    "value": "Continuous 24×7 operation"
  },
  {
    "@type": "PropertyValue",
    "name": "On-site generation",
    "value": "Yes"
  },
  {
    "@type": "PropertyValue",
    "name": "Monitoring",
    "value": "IIoT-enabled remote monitoring"
  },
  {
    "@type": "PropertyValue",
    "name": "Installation scope",
    "value": "Complete on-site system with installation and commissioning within 60 minutes"
  }
],


  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "150"
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Sandhar",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Haridwar",
          "addressRegion": "Uttarakhand"
        }
      },
      "reviewBody": "This is to inform that we have installed Oxygen Generator supplied from M/s Absstem Industrial Solutions Pvt Limited at our plant on 20/01/2022. We wish to certify that we are extremely satisfied with the performance of the supplied equipment and have been able to realize significant monetary savings on our overall process and operational costs. We have developed a great partnership with M/s Absstem Industrial Solutions Pvt Limited and especially appreciate their proactive after sales support provided at our site. We would recommend other industry users to collaborate with M/s Absstem Industrial Solutions for their requirements.",
   
   "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    }
     ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How is Idos C different from the standard Idos industrial oxygen generator?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos C is designed for low-to-medium oxygen flow requirements and compact installations, while Idos is used for large industrial plants with higher flow demands. Idos C offers faster commissioning, lower capital investment, and flexible sizing for SMEs and OEMs."
      }
    },
    {
      "@type": "Question",
      "name": "Is Idos C a generator or a complete oxygen plant?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos C is a PSA oxygen generator delivered as a complete on-site oxygen system. It includes air preparation, oxygen generation, storage, controls, installation, and commissioning."
      }
    },
    {
      "@type": "Question",
      "name": "How quickly can an Idos C oxygen system be commissioned?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos C systems are pre-engineered and modular, allowing on-site commissioning within 60 minutes, subject to site readiness and power availability."
      }
    },
    {
      "@type": "Question",
      "name": "Do SMEs need special licences to install Idos C?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. On-site PSA oxygen systems like Idos C do not require PESO or pollution licences, making them easy to install for SMEs, MSMEs, and OEMs."
      }
    },
    {
      "@type": "Question",
      "name": "What industries are best suited for Idos C?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Idos C is ideal for SMEs, OEMs, and small factories in steel processing, aquaculture, pulp and paper, wastewater treatment, ozone generation, and machinery integration where stable oxygen supply is required at controlled capacity."
      }
    }
  ]
}
</script>

';
    }
	if (is_page('psa-industrial-nitrogen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "nGEN – Industrial Nitrogen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "nGEN – Industrial Nitrogen Generator",
  "image": "https://absstem.com/wp-content/uploads/2025/05/ngen-right-view.webp",
  "description": "nGEN is a PSA-based industrial nitrogen generator by Absstem Technologies LLP, delivered as a complete on-site nitrogen generation system. It produces high-purity nitrogen from 95% up to 99.9995% for continuous industrial applications and is engineered, installed, and commissioned for 24×7 manufacturing operations.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Technology type",
      "value": "Pressure Swing Adsorption (PSA)"
    },
    {
      "@type": "PropertyValue",
      "name": "Nitrogen purity range",
      "value": "95% to 99.9995%"
    },
    {
      "@type": "PropertyValue",
      "name": "Nitrogen flow range",
      "value": "Up to 3000 Nm³/hr"
    },
    {
      "@type": "PropertyValue",
      "name": "Delivery pressure",
      "value": "Up to 350 kg/cm²g (with booster compressors)"
    },
    {
      "@type": "PropertyValue",
      "name": "Duty cycle",
      "value": "Continuous 24×7 operation"
    },
    {
      "@type": "PropertyValue",
      "name": "On-site generation",
      "value": "Yes"
    },
    {
      "@type": "PropertyValue",
      "name": "Monitoring",
      "value": "IIoT-enabled remote monitoring"
    },
    {
      "@type": "PropertyValue",
      "name": "Installation scope",
      "value": "Complete on-site nitrogen system with installation and commissioning"
    }
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "150"
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "SRD Winpack Pvt Ltd",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Assam",
          "addressCountry": "IN"
        }
      },
      "reviewBody": "We are pleased to inform you that the PSA Nitrogen Generator commissioned at our facility on 09.03.2025 is operating smoothly. The system has been consistently delivering a nitrogen purity of 99.90% during operation, which aligns well with our process requirements. We appreciate the support provided during the installation and commissioning phases. So far, the performance has been stable, and we are satisfied with the results. Should there be any further observations or concerns, we will not hesitate to reach out. Thank you once again for your service and support.",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "JNS Instruments Limited",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Gujrat",
          "addressCountry": "IN"
        }
      },
      "reviewBody": "Both installed equipment at our Gujarat site fulfill our requirement as per flow and purity level committed by your side as per our requirement. We appreciate performance of the equipment’s as well as service providing by your team with quick response. We wish same service & expectations for the future.",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    },
{
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Mauria Udyog Limited",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Faridabad",
          "addressRegion": "Haryana"
        }
      },
      "reviewBody": "I am writing to acknowledge the excellent work we have been doing to ensure our nitrogen plant is running smoothly and efficiently. Your dedication to maintaining the system is greatly appreciated, and we are seeing positive results in terms of production and reliability. Lets keep up the great work and continue to ensure our nitrogen plant is a reliable and efficient asset for our company",
      "reviewRating": { "@type": "Rating", "ratingValue": "5", "bestRating": "5" }
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Is nGEN a nitrogen generator or a nitrogen plant?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGEN is a PSA nitrogen generator delivered as a complete on-site nitrogen plant. It includes air compressors, PSA nitrogen generation modules, storage tanks, control systems, installation, and commissioning. At Absstem, nGEN is supplied as a fully engineered nitrogen system, not just standalone equipment."
      }
    },
{
      "@type": "Question",
      "name": "How does a PSA nitrogen generator work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A PSA nitrogen generator works by separating nitrogen from compressed atmospheric air using carbon molecular sieves. Oxygen and trace gases are adsorbed, while nitrogen passes through and is collected in storage tanks. The system operates automatically in cycles to deliver continuous, on-site nitrogen at the required purity, pressure, and flow for industrial processes."
      }
    },

    {
      "@type": "Question",
      "name": "Can nGEN replace nitrogen cylinders and liquid nitrogen completely?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. nGEN is designed to act as the primary nitrogen source for industrial operations. It eliminates cylinder handling, refilling delays, storage risks, and dependence on external nitrogen suppliers while ensuring uninterrupted 24×7 nitrogen availability."
      }
    },
    {
      "@type": "Question",
      "name": "What nitrogen purity and flow can nGEN deliver?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGEN can deliver nitrogen purity ranging from 95% up to 99.9995%, with flow capacities up to 3000 Nm³/hr. Each system is engineered based on actual process demand to maintain stable purity, pressure, and flow."
      }
    },
    {
      "@type": "Question",
      "name": "Which industries are best suited for nGEN industrial nitrogen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGEN industrial nitrogen generator is widely used in food processing, pharmaceuticals, electronics, semiconductor manufacturing, metal fabrication, laser cutting, chemical plants, oil and gas, power plants, and tyre manufacturing where nitrogen quality, uptime, and cost control are critical."
      }
    },
    {
      "@type": "Question",
      "name": "How is nGEN different from compact or packaged nitrogen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Unlike compact or packaged nitrogen generators, nGEN is delivered as a fully installed and commissioned PSA nitrogen system. It is designed for continuous industrial duty, higher flow rates, scalable capacity, and long-term reliability, making it suitable for large manufacturing plants."
      }
    }
  ]
}
</script>
';
    }
	if (is_page('compact-psa-nitrogen-generator')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://absstem.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "nGENX – Compact Nitrogen Generator"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "nGENX – Compact Nitrogen Generator",
  "image": "https://absstem.com/wp-content/uploads/2025/05/ngenx-right-view.webp",
  "description": "nGENX is a compact, plug-and-play PSA nitrogen generator by Absstem Technologies LLP, designed for SMEs, MSMEs, and small manufacturing plants. It is especially popular in food and beverage packaging applications such as MAP and nitrogen flushing, while also supporting pharmaceuticals, electronics, and light industrial processes. nGENX delivers on-site nitrogen purity from 95% up to 99.9% with fast installation, low operating cost, and reliable 24×7 performance.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem Technologies LLP"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Technology type",
      "value": "Pressure Swing Adsorption (PSA)"
    },
    {
      "@type": "PropertyValue",
      "name": "Nitrogen purity range",
      "value": "95% to 99.9%"
    },
    {
      "@type": "PropertyValue",
      "name": "Nitrogen flow range",
      "value": "1 to 100 Nm³/hr"
    },
    {
      "@type": "PropertyValue",
      "name": "Delivery pressure",
      "value": "5.5 barg (higher pressures available on demand)"
    },
    {
      "@type": "PropertyValue",
      "name": "Duty cycle",
      "value": "Continuous 24×7 operation"
    },
    {
      "@type": "PropertyValue",
      "name": "System type",
      "value": "Compact, plug-and-play on-site nitrogen generator"
    },
    {
      "@type": "PropertyValue",
      "name": "Monitoring",
      "value": "PLC & HMI with optional IIoT-enabled monitoring"
    },
    {
      "@type": "PropertyValue",
      "name": "Installation scope",
      "value": "Pre-engineered system with on-site installation and commissioning within 60 minutes"
    }
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "150"
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "SRD Winpack Pvt Ltd",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Assam",
          "addressCountry": "IN"
        }
      },
      "reviewBody": "We are pleased to inform you that the PSA Nitrogen Generator commissioned at our facility on 09.03.2025 is operating smoothly. The system has been consistently delivering a nitrogen purity of 99.90% during operation, which aligns well with our process requirements. We appreciate the support provided during the installation and commissioning phases. So far, the performance has been stable, and we are satisfied with the results. Should there be any further observations or concerns, we will not hesitate to reach out. Thank you once again for your service and support.",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      }
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "Karamhans Foods Pvt. Ltd.",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Jammu & Kashmir",
          "addressCountry": "IN"
        }
      },
      "reviewBody": "This is to inform that we have installed Nitrogen generation plant supplied from M/s Absstem Industrial Solutions Pvt Limited at our plant on 15/06/2024. We wish to certify that we are extremely satisfied with the performance of the supplied equipment and have been able to realize significant monetary savings on our overall process and operational costs. We have developed a great partnership with M/s Absstem Industrial Solutions Pvt Limited and especially appreciate their proactive after sales support provided at our site. We would recommend other industry users to collaborate with M/s Absstem Industrial Solutions for their requirements.",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      }
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How is nGENX different from nGEN industrial nitrogen generator?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGENX is a compact, plug-and-play nitrogen generator designed for SMEs and small manufacturing plants, while nGEN is built for large industrial facilities with high nitrogen demand. nGENX focuses on space efficiency, fast installation, and lower investment."
      }
    },
    {
      "@type": "Question",
      "name": "Is nGENX mainly used for food packaging?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. nGENX is especially popular in food and beverage packaging applications such as MAP and nitrogen flushing due to its compact size, stable purity, and low operating cost. It can also be used in other light manufacturing industries."
      }
    },
    {
      "@type": "Question",
      "name": "Can nGENX replace nitrogen cylinders completely?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. nGENX generates nitrogen on-site, eliminating cylinder handling, refilling delays, storage risks, and recurring rental costs."
      }
    },
    {
      "@type": "Question",
      "name": "What purity and flow range does nGENX provide?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGENX delivers nitrogen purity from 95% up to 99.9%, with flow rates from 1 to 100 Nm³/hr, making it suitable for food packaging, electronics, pharmaceuticals, and light manufacturing applications."
      }
    },
    {
      "@type": "Question",
      "name": "How quickly can nGENX be installed?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "nGENX is a pre-engineered, plug-and-play system that can be installed and commissioned within 60 minutes, subject to site readiness and power availability."
      }
    }
  ]
}
</script>
';
    }
	if (is_page('shield')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Shield",
  "image": "https://absstem.com/wp-content/uploads/2025/06/absstem-shield-thumb.webp",
  "description": "Shield by Absstem is a comprehensive AMC/CMC service plan for PSA-based oxygen and nitrogen generators. Covering systems from any manufacturer, Shield ensures optimal uptime, preventive maintenance, and priority on-site support for industrial gas generation units post-installation and beyond warranty.",
  "brand": {
    "@type": "Brand",
    "name": "Absstem"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Absstem"
  },
  "url": "https://absstem.com/shield/",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "INR",
    "price": "0.00",
    "availability": "InStock",
 "itemCondition": "NewCondition"
  }
}
</script>
';
    }
	if (is_page('faq')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is PSA technology in oxygen and nitrogen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA (Pressure Swing Adsorption) uses molecular sieves to selectively absorb nitrogen or oxygen from compressed air, producing high-purity gas on-site in a cost-effective and energy-efficient manner."
      }
    },
    {
      "@type": "Question",
      "name": "Can MedO (Medical Oxygen Generator) and Idos (Industrial Oxygen Generator) systems be customized?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. MedO (Medical Oxygen Generator) Customs and Idos (Industrial Oxygen Generator) Customs are fully customizable PSA solutions, tailored for specific flow rates, purity requirements, space constraints, and integration needs of healthcare and industrial facilities."
      }
    },
    {
      "@type": "Question",
      "name": "What purity levels are available for industrial generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our industrial generators deliver nitrogen and oxygen with up to 99.999% purity for nitrogen and 96% for oxygen, suitable for industries like aquaculture, manufacturing, ozone generation, and electronics."
      }
    },
    {
      "@type": "Question",
      "name": "How quickly can I expect to see a return on investment (ROI) on a PSA gas generator?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most installations achieve return on investment (ROI) within 6 to 18 months, thanks to major savings over cylinder or liquid-gas procurement and reduced logistics and energy costs."
      }
    },
    {
      "@type": "Question",
      "name": "What support does Absstem Shield provide?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absstem Shield offers full-service AMC/CMC support, including preventive maintenance, priority on-site repairs, remote monitoring support, and coverage for PSA generators of any brand."
      }
    }
  ]
}
</script>

';
    }			
		if (is_page('oxygen-generator-steel-metal-industry')) {
        echo '<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How does PSA oxygen improve steel making processes?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide high-purity oxygen that accelerates chemical reactions in steel making, enhancing production speed, improving steel quality, and reducing fuel consumption."
      }
    },
    {
      "@type": "Question",
      "name": "How does oxygen help in metal cutting and welding operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "High-purity oxygen from PSA generators ensures cleaner combustion, higher cutting temperatures, and precise welding, leading to improved efficiency and better product quality."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for different steel and metal applications?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, they can be tailored to provide the required oxygen purity and flow rates for applications such as furnaces, converters, and cutting operations, ensuring optimal performance."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can steel and metal manufacturers achieve with PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site oxygen generation reduces dependence on bulk oxygen deliveries, cutting costs for purchase, storage, and transportation. ROI is typically realized within 1–2 years."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all sizes of steel and metal operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, they are scalable and can be configured for small, medium, or large industrial operations, providing consistent oxygen supply across different production volumes."
      }
    },
    {
      "@type": "Question",
      "name": "What environmental benefits do PSA oxygen generators offer to the steel and metal industry?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Using on-site PSA oxygen reduces transportation emissions, lowers energy consumption, and minimizes the carbon footprint of steel and metal production, promoting sustainability."
      }
    }
  ]
}

</script>
';
    }
			if (is_page('oxygen-generator-ozone-generation')) {
        echo '<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How does PSA oxygen improve ozone generation efficiency?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide high-purity oxygen (up to 95%) with low moisture content, enhancing ozone production efficiency and reducing maintenance needs."
      }
    },
    {
      "@type": "Question",
      "name": "What are the benefits of using PSA oxygen for ozone generation?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Benefits include increased ozone output, reduced nitrogen contamination, lower energy consumption, and minimized maintenance costs."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for specific ozone applications?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators can be tailored to meet the specific oxygen purity and flow rate requirements of various ozone generation applications."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can be achieved by using PSA oxygen generators for ozone production?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site PSA oxygen generation eliminates the need for bulk oxygen deliveries, reducing transportation and storage costs, leading to significant savings."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all ozone generation scales?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators are scalable and can be configured to meet the needs of small, medium, or large-scale ozone generation operations."
      }
    },
    {
      "@type": "Question",
      "name": "What environmental benefits do PSA oxygen generators offer in ozone generation?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Using PSA oxygen generators reduces the carbon footprint by eliminating the need for oxygen cylinder transportation and minimizing energy consumption."
      }
    }
  ]
}
</script>
';
    }
				if (is_page('oxygen-generator-wastewater-treatment')) {
        echo '<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do PSA oxygen generators enhance wastewater treatment?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide a continuous supply of high-purity oxygen, boosting microbial activity, accelerating organic matter breakdown, and improving overall treatment efficiency."
      }
    },
    {
      "@type": "Question",
      "name": "What are the environmental benefits of using PSA oxygen generators in wastewater treatment?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "By eliminating the need for bulk oxygen deliveries, PSA systems reduce transportation emissions and minimize the carbon footprint of wastewater treatment processes."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for specific wastewater treatment needs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators can be tailored to meet the required oxygen purity levels and flow rates for various wastewater treatment applications, ensuring optimal performance."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can wastewater treatment facilities achieve with PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site oxygen generation reduces costs associated with purchasing and transporting bulk oxygen. The return on investment is typically realized within one to two years, depending on usage and system size."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all sizes of wastewater treatment operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators are scalable and can be configured to meet the needs of both small-scale and large-scale wastewater treatment operations, providing flexibility and efficiency."
      }
    },
    {
      "@type": "Question",
      "name": "What operational benefits do PSA oxygen generators offer in wastewater treatment?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA systems ensure a reliable and continuous oxygen supply, enhancing treatment consistency, reducing downtime, and improving overall system reliability."
      }
    }
  ]
}

</script>
';
    }
					if (is_page('oxygen-generator-pulp-paper-industry')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do PSA oxygen generators enhance pulp and paper manufacturing?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide high-purity oxygen, accelerating delignification and improving bleaching efficiency, leading to higher paper brightness and reduced chemical usage."
      }
    },
    {
      "@type": "Question",
      "name": "What environmental benefits do PSA oxygen generators offer in the pulp and paper industry?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "By reducing the need for chlorine-based chemicals, PSA oxygen generators lower the environmental impact of bleaching processes, contributing to more sustainable paper production."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for specific pulp and paper applications?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators can be tailored to meet the required oxygen purity levels and flow rates for various pulp and paper applications, ensuring optimal performance."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can pulp and paper manufacturers achieve with PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site oxygen generation reduces costs associated with purchasing and transporting bulk oxygen, with a typical return on investment realized within one to two years, depending on usage and system size."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all sizes of pulp and paper operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators are scalable and can be configured to meet the needs of both small-scale and large-scale pulp and paper operations, providing flexibility and efficiency."
      }
    }
  ]
}

</script>
';
    }
						if (is_page('oxygen-generator-aquaculture')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do PSA oxygen generators enhance aquaculture operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide a continuous supply of high-purity oxygen, improving dissolved oxygen levels in water, which leads to enhanced fish health, growth, and productivity."
      }
    },
    {
      "@type": "Question",
      "name": "What are the environmental benefits of using PSA oxygen generators in aquaculture?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "By reducing the need for liquid oxygen deliveries, PSA oxygen generators lower transportation emissions and minimize the carbon footprint of fish farming, and aquaculture operations."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for specific fish farming, and aquaculture applications?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators can be tailored to meet the required oxygen purity levels and flow rates for various aquaculture applications, ensuring optimal performance."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can aquaculture businesses achieve with PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site oxygen generation reduces costs associated with purchasing and transporting bulk oxygen, with a typical return on investment realized within one to two years, depending on usage and system size."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all sizes of aquaculture operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators are scalable and can be configured to meet the needs of both small-scale and large-scale fish farming, or aquaculture operations, providing flexibility and efficiency."
      }
    }
  ]
}
</script>
';
    }
						if (is_page('psa-oxygen-generator-healthcare')) {
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do PSA oxygen generators benefit hospitals, and healthcare facilities?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators provide a continuous and on-demand supply of high-purity oxygen, reducing dependency on external suppliers and enhancing patient care."
      }
    },
    {
      "@type": "Question",
      "name": "What is the technology behind PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PSA oxygen generators use pressure swing adsorption technology to separate oxygen from ambient air, delivering oxygen with purities up to 95%."
      }
    },
    {
      "@type": "Question",
      "name": "Can PSA oxygen generators be customized for specific healthcare needs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators can be tailored to meet the required oxygen purity levels and flow rates for various healthcare applications, ensuring optimal performance."
      }
    },
    {
      "@type": "Question",
      "name": "What cost savings can healthcare facilities achieve with PSA oxygen generators?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On-site oxygen generation reduces costs associated with purchasing and transporting bulk oxygen, with a typical return on investment realized within one to two years, depending on usage and system size."
      }
    },
    {
      "@type": "Question",
      "name": "Are PSA oxygen generators suitable for all sizes of hospitals, clinics, medical colleges, and healthcare operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PSA oxygen generators are scalable and can be configured to meet the needs of both small-scale clinics and large hospitals, providing flexibility and efficiency."
      }
    }
  ]
}

</script>
';
    }
}
function add_twitter_card_meta_from_yoast() {
    if (is_singular(['post', 'page'])) {
        global $post;

        $site_twitter = 'https://absstem.com/'; // Replace with your Twitter handle
        $default_image = 'https://absstem.com/wp-content/uploads/2025/03/Absstem_logo.svg'; // Fallback image

        // Get Yoast SEO meta fields
        $yoast_title = get_post_meta($post->ID, '_yoast_wpseo_title', true);
        $yoast_description = get_post_meta($post->ID, '_yoast_wpseo_metadesc', true);
        $yoast_image_id = get_post_meta($post->ID, '_yoast_wpseo_primary_image_id', true);
        $yoast_image = get_post_meta($post->ID, '_yoast_wpseo_opengraph-image', true);

        // Use og:image from Yoast if available, else fallback
        $image = !empty($yoast_image) ? $yoast_image : $default_image;

        // Fallbacks if Yoast meta is empty
        $title = !empty($yoast_title) ? $yoast_title : get_the_title($post->ID);
        $description = !empty($yoast_description) ? $yoast_description : get_the_excerpt($post->ID);
        $description = wp_strip_all_tags($description);
        $description = mb_substr($description, 0, 160);

        $url = get_permalink($post->ID);

        // Output Twitter Card meta tags
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:site" content="' . esc_attr($site_twitter) . '" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($image) . '" />' . "\n";
        echo '<meta name="twitter:url" content="' . esc_url($url) . '" />' . "\n";
    }
}
add_action('wp_head', 'add_twitter_card_meta_from_yoast', 15);

add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_scripts' );
function astra_child_enqueue_scripts() {
    // Load child JS in footer
    wp_enqueue_script(
        'astra-child-script', // Handle
        get_stylesheet_directory_uri() . '/custom_script.js', // Path (you can change filename/folder)
        array('jquery'), // Dependencies (remove if not needed)
        filemtime( get_stylesheet_directory() . '/custom_script.js' ), // Version = file modified time
        true // Load in footer
    );
}

function load_fontawesome_for_astra() {
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
        array(),
        '6.5.2'
    );
}
add_action('wp_enqueue_scripts', 'load_fontawesome_for_astra');
function custom_login_logo() { 
    ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url('/wp-content/uploads/2025/03/Absstem_logo.svg'); 
            height: 62px;
            width: 250px;
            background-size: contain;
            background-repeat: no-repeat;
            padding-bottom: 10px;
        }
    </style>
    <?php 
}
add_action( 'login_enqueue_scripts', 'custom_login_logo' );

// Change logo URL to homepage
function custom_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'custom_login_logo_url' );

// Change logo title text
function custom_login_logo_url_title() {
    return get_bloginfo('name');
}
add_filter( 'login_headertitle', 'custom_login_logo_url_title' );
// Hide admin bar for subscribers
function hide_admin_bar_for_subscribers() {
    if ( current_user_can('subscriber') ) {
        show_admin_bar(false);
    }
}
add_action('after_setup_theme', 'hide_admin_bar_for_subscribers');
// Remove Register link from wp-login.php
add_filter( 'register', '__return_empty_string' );

// Remove Register link from Lost Password page footer
add_filter( 'login_footer', function( $html ) {
    return str_replace( '<a href="' . esc_url( wp_registration_url() ) . '">Register</a>', '', $html );
});
function redirect_subscribers_to_homepage( $redirect_to, $request, $user ) {
    // Check if user object is valid
    if ( isset($user->roles) && is_array($user->roles) ) {
        // If user is a subscriber
        if ( in_array( 'subscriber', $user->roles ) ) {
            return home_url(); // Redirect to homepage
        }
    }
    return $redirect_to; // Default redirect for other roles
}
add_filter( 'login_redirect', 'redirect_subscribers_to_homepage', 10, 3 );
// Add title attribute to all images in post/page content
function add_title_to_all_images( $content ) {

    if ( empty( $content ) ) {
        return $content;
    }

    $content = preg_replace_callback(
        '/<img\b[^>]*>/i',
        function ( $matches ) {

            $img = $matches[0];

            // Skip if HTML title already exists
            if ( preg_match( '/\btitle\s*=\s*["\'][^"\']*["\']/i', $img ) ) {
                return $img;
            }

            // Get image src
            preg_match(
                '/\bsrc\s*=\s*["\']([^"\']+)["\']/i',
                $img,
                $src_match
            );

            if ( empty( $src_match[1] ) ) {
                return $img;
            }

            $image_url = $src_match[1];

            // Remove image size suffix
            $image_url = preg_replace(
                '/-\d+x\d+(?=\.(jpg|jpeg|png|gif|webp)$)/i',
                '',
                $image_url
            );

            // Get attachment ID from image URL
            $attachment_id = attachment_url_to_postid( $image_url );

            if ( ! $attachment_id ) {
                return $img;
            }

            // Get actual Media Library title
            $title = get_the_title( $attachment_id );

            if ( empty( $title ) ) {
                return $img;
            }

            // Add Media Library title
            $img = preg_replace(
                '/<img\b/i',
                '<img title="' . esc_attr( $title ) . '"',
                $img,
                1
            );

            return $img;
        },
        $content
    );

    return $content;
}

add_filter( 'the_content', 'add_title_to_all_images', 20 );


function add_head_custom() {
    ?>

    <meta name="google-site-verification" content="eNVyNKjb0iy2_vtwqV8Nh1Mous8fFbP8AnIn3EyIHeE" />

    <?php if ( ! is_user_logged_in() ) : ?>

        <!-- Google Tag Manager -->
        <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;
        f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-TGFHDW5');
        </script>
        <!-- End Google Tag Manager -->

    <?php endif; ?>

    <link rel="preload" as="image" href="https://absstem.com/wp-content/uploads/2026/01/On-Site-Oxygen-Nitrogen-PSA-Plant.webp" fetchpriority="high">

    <!-- Start cookieyes banner -->
    <script id="cookieyes" type="text/javascript" src="https://cdn-cookieyes.com/client_data/1d2b8cc078ba4cfb1dc5b752/script.js"></script>
    <!-- End cookieyes banner -->

    <?php
}
add_action( 'wp_head', 'add_head_custom' );
// ===============================
// Register Testimonial Custom Post Type
// ===============================
function create_testimonial_cpt() {

    $labels = array(
        'name'                  => _x( 'Testimonials', 'Post Type General Name', 'textdomain' ),
        'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'textdomain' ),
        'menu_name'             => __( 'Testimonials', 'textdomain' ),
        'name_admin_bar'        => __( 'Testimonial', 'textdomain' ),
        'add_new_item'          => __( 'Add New Testimonial', 'textdomain' ),
        'edit_item'             => __( 'Edit Testimonial', 'textdomain' ),
        'new_item'              => __( 'New Testimonial', 'textdomain' ),
        'view_item'             => __( 'View Testimonial', 'textdomain' ),
    );

    $args = array(
        'label'                 => __( 'Testimonial', 'textdomain' ),
        'description'           => __( 'Customer Testimonials', 'textdomain' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'public'                => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-testimonial',
        'rewrite'               => array( 'slug' => 'testimonials' ),
        'has_archive'           => true,
        'show_in_rest'          => true, // Enable Gutenberg / API
    );

    register_post_type( 'testimonial', $args );
}
add_action( 'init', 'create_testimonial_cpt' );
// ===============================
// Register Taxonomy for Testimonials
// ===============================
function testimonial_taxonomy() {

    $args = array(
        'labels' => array(
            'name' => 'Testimonial Categories',
            'singular_name' => 'Testimonial Category'
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'rewrite' => array( 'slug' => 'testimonial-category' ),
        'show_in_rest' => true,
    );

    register_taxonomy( 'testimonial_category', array( 'testimonial' ), $args );
}
add_action( 'init', 'testimonial_taxonomy' );
// ===============================
// Register Indian State Taxonomy for Testimonials
// ===============================
function testimonial_state_taxonomy() {

    $states = array(
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
        'Andaman and Nicobar Islands',
        'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu',
        'Delhi',
        'Jammu and Kashmir',
        'Ladakh',
        'Lakshadweep',
        'Puducherry'
    );

    $labels = array(
        'name'              => 'Testimonial States',
        'singular_name'     => 'Testimonial State',
        'search_items'      => 'Search States',
        'all_items'         => 'All States',
        'edit_item'         => 'Edit State',
        'update_item'       => 'Update State',
        'add_new_item'      => 'Add New State',
        'new_item_name'     => 'New State Name',
        'menu_name'         => 'Testimonial States',
    );

    register_taxonomy(
        'testimonial_state',
        'testimonial',
        array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'testimonial-state' ),
            'show_in_rest'      => true,
        )
    );

    // Auto-create terms if they don't exist
    foreach ( $states as $state ) {
        if ( ! term_exists( $state, 'testimonial_state' ) ) {
            wp_insert_term( $state, 'testimonial_state' );
        }
    }
}
add_action( 'init', 'testimonial_state_taxonomy' );

// ===============================================
// Add Meta Box for Testimonial Custom Fields
// ===============================================
function testimonial_add_custom_metabox() {
    add_meta_box(
        'testimonial_details',
        'Testimonial Details',
        'testimonial_metabox_html',
        'testimonial',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'testimonial_add_custom_metabox' );

function testimonial_metabox_html($post) {
    $client_name = get_post_meta($post->ID, '_client_name', true);
    $client_logo = get_post_meta($post->ID, '_client_logo', true);
    $location = get_post_meta($post->ID, '_client_location', true);

    wp_nonce_field('testimonial_save_meta', 'testimonial_meta_nonce');
    ?>
    
    <p>
        <label><strong>Client Name:</strong></label><br>
        <input type="text" name="client_name" value="<?php echo esc_attr($client_name); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Location:</strong></label><br>
        <input type="text" name="client_location" value="<?php echo esc_attr($location); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Client Logo:</strong></label><br>
        <input type="text" name="client_logo" id="client_logo" value="<?php echo esc_attr($client_logo); ?>" style="width:80%;">
        <button class="button" id="client_logo_button">Upload Logo</button>
    </p>

    <script>
        jQuery(document).ready(function($){
            var mediaUploader;
            $('#client_logo_button').on('click', function(e){
                e.preventDefault();
                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }
                mediaUploader = wp.media.frames.file_frame = wp.media({
                    title: 'Select Client Logo',
                    button: { text: 'Use this logo' },
                    multiple: false
                });
                mediaUploader.on('select', function() {
                    var attachment = mediaUploader.state().get('selection').first().toJSON();
                    $('#client_logo').val(attachment.url);
                });
                mediaUploader.open();
            });
        });
    </script>

    <?php
}
// ===============================================
// Save Meta Box Values
// ===============================================
function testimonial_save_meta($post_id) {

    if (!isset($_POST['testimonial_meta_nonce']) || 
        !wp_verify_nonce($_POST['testimonial_meta_nonce'], 'testimonial_save_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['client_name'])) {
        update_post_meta($post_id, '_client_name', sanitize_text_field($_POST['client_name']));
    }

    if (isset($_POST['client_location'])) {
        update_post_meta($post_id, '_client_location', sanitize_text_field($_POST['client_location']));
    }

    if (isset($_POST['client_logo'])) {
        update_post_meta($post_id, '_client_logo', esc_url($_POST['client_logo']));
    }
}
add_action( 'save_post', 'testimonial_save_meta' );
// Completely disable single testimonial page
add_action('template_redirect', function() {
    if (is_singular('testimonial')) {

        // Send 404 status
        global $wp_query;
        $wp_query->set_404();
        status_header(404);

        // Load 404 template
        include( get_query_template('404') );
        exit;
    }
});

// Yoast SEO: Noindex all taxonomy archives + author archives
add_filter('wpseo_robots', function($robots) {

    // All taxonomies (default + custom)
    if (is_tax() || is_category() || is_tag()) {
        return 'noindex,follow';
    }

    // Author archives
    if (is_author()) {
        return 'noindex,follow';
    }

    return $robots;
});
add_filter('wpseo_robots', function($robots) {
    if (is_singular('event')) {
        return 'noindex,follow';
    }
    return $robots;
});
add_filter( 'wpseo_sitemap_exclude_post_type', function( $value, $post_type ) {
    if ( in_array( $post_type, ['testimonial', 'event'] ) ) {
        return true;
    }
    return $value;
}, 10, 2 );
/* ------------------------------------------
   ADD FAQ META BOX (QUESTION + ANSWER)
-------------------------------------------*/
function faq_meta_box_add() {
    add_meta_box(
        'faq_meta_box',
        'Blog FAQs',
        'faq_meta_box_html',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'faq_meta_box_add');


function faq_meta_box_html($post) {
    $faqs = get_post_meta($post->ID, 'blog_faqs', true);

    wp_nonce_field('save_faq_meta_box', 'faq_meta_box_nonce');
    ?>

    <div id="faq-wrapper">
        <?php if (!empty($faqs)) : 
            foreach ($faqs as $index => $faq) : ?>
                <div class="faq-row" style="margin-bottom:15px; padding:10px; border:1px solid #ddd;">
                    <input type="text" name="faq_question[]" value="<?php echo esc_attr($faq['question']); ?>" placeholder="FAQ Question" style="width:100%; margin-bottom:10px;">
                    <textarea name="faq_answer[]" placeholder="FAQ Answer" style="width:100%; height:80px;"><?php echo esc_textarea($faq['answer']); ?></textarea>
                    <button type="button" class="remove-faq button">Remove FAQ</button>
                </div>
            <?php endforeach;
        endif; ?>
    </div>

    <button type="button" class="button" id="add-faq">+ Add FAQ</button>

    <script>
        document.getElementById('add-faq').addEventListener('click', function(){
            var wrapper = document.getElementById('faq-wrapper');
            var html = `
                <div class="faq-row" style="margin-bottom:15px; padding:10px; border:1px solid #ddd;">
                    <input type="text" name="faq_question[]" placeholder="FAQ Question" style="width:100%; margin-bottom:10px;">
                    <textarea name="faq_answer[]" placeholder="FAQ Answer" style="width:100%; height:80px;"></textarea>
                    <button type="button" class="remove-faq button">Remove FAQ</button>
                </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
        });

        document.addEventListener('click', function(e){
            if (e.target.classList.contains('remove-faq')) {
                e.target.parentElement.remove();
            }
        });
    </script>

    <?php
}


/* ------------------------------------------
   SAVE FAQ DATA
-------------------------------------------*/
function faq_meta_box_save($post_id) {
    if (!isset($_POST['faq_meta_box_nonce']) || !wp_verify_nonce($_POST['faq_meta_box_nonce'], 'save_faq_meta_box')) {
        return;
    }

    $questions = isset($_POST['faq_question']) ? $_POST['faq_question'] : [];
    $answers   = isset($_POST['faq_answer']) ? $_POST['faq_answer'] : [];

    $faqs = [];

    for ($i = 0; $i < count($questions); $i++) {
        if (!empty($questions[$i]) && !empty($answers[$i])) {
            $faqs[] = [
                'question' => sanitize_text_field($questions[$i]),
                'answer'   => sanitize_text_field($answers[$i])
            ];
        }
    }

    update_post_meta($post_id, 'blog_faqs', $faqs);
}
add_action('save_post', 'faq_meta_box_save');
function display_blog_faqs() {
    global $post;
    $faqs = get_post_meta($post->ID, 'blog_faqs', true);

    if (empty($faqs) || !is_array($faqs) || count($faqs) < 1) return '';

    ob_start();
    ?>

    <div class="blog-faq-section">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-list">
            <?php foreach ($faqs as $faq) : ?>
                <div class="faq-item">
                    <h3><?php echo esc_html($faq['question']); ?></h3>
                    <p><?php echo esc_html($faq['answer']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('blog_faqs', 'display_blog_faqs');
/* ------------------------------------------
   ADD FAQ SCHEMA JSON-LD IN HEAD
-------------------------------------------*/
function add_faq_schema_in_head() {
    if (!is_single()) return;

    global $post;
    $faqs = get_post_meta($post->ID, 'blog_faqs', true);

    if (empty($faqs)) return;

    $schema = [
        "@context" => "https://schema.org",
        "@type" => "FAQPage",
        "mainEntity" => []
    ];

    foreach ($faqs as $faq) {
        $schema["mainEntity"][] = [
            "@type" => "Question",
            "name" => $faq['question'],
            "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => $faq['answer']
            ]
        ];
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>';
}
add_action('wp_head', 'add_faq_schema_in_head', 999);
add_action('wp_footer', function() {
    ?>
<a href="/calculators/" class="sticky-roi-btn">
	<svg id="Icons" height="16" viewBox="0 0 60 60" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev/svgjs"><g width="100%" height="100%" transform="matrix(1,0,0,1,0,0)"><path d="m50 60a4 4 0 0 0 4-4v-52a4 4 0 0 0 -4-4h-40a4 4 0 0 0 -4 4v52a4 4 0 0 0 4 4zm-42-4v-52a2 2 0 0 1 2-2h40a2 2 0 0 1 2 2v52a2 2 0 0 1 -2 2h-40a2 2 0 0 1 -2-2z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m13 20h34a3 3 0 0 0 3-3v-10a3 3 0 0 0 -3-3h-34a3 3 0 0 0 -3 3v10a3 3 0 0 0 3 3zm-1-13a1 1 0 0 1 1-1h34a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-34a1 1 0 0 1 -1-1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m13 32h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3zm-1-7a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m33 22h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3zm1 7a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1v-4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m13 44h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3zm-1-7a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m33 34h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3zm1 7a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1v-4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m13 56h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3zm-1-7a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m33 46h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3zm1 7a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1v-4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m47 22h-6a3 3 0 0 0 -3 3v4a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-4a3 3 0 0 0 -3-3zm1 7a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1v-4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m47 34h-6a3 3 0 0 0 -3 3v16a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-16a3 3 0 0 0 -3-3zm1 19a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1-1v-16a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m45 46h-2a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m45 42h-2a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m15 11a1 1 0 0 0 .707-.293l1-1a1 1 0 0 0 -1.414-1.414l-1 1a1 1 0 0 0 .707 1.707z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/><path d="m15.293 15.707a1 1 0 0 0 1.414 0l6-6a1 1 0 0 0 -1.414-1.414l-6 6a1 1 0 0 0 0 1.414z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/></g></svg>
    <span>ROI Calculator</span>
</a>
<div id="customModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <div id="form-container">
      <?php echo do_shortcode('[forminator_form id="11927"]'); ?>
    </div>
  </div>
</div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const faqItems = document.querySelectorAll(".faq-item h3");

            faqItems.forEach(item => {
                item.addEventListener("click", function () {
                    const parent = this.parentElement;

                    // Close all other accordions
                    document.querySelectorAll(".faq-item").forEach(f => {
                        if (f !== parent) {
                            f.classList.remove("active");
                            f.querySelector("p").style.display = "none";
                        }
                    });

                    // Toggle the clicked one
                    const answer = parent.querySelector("p");
                    const isOpen = parent.classList.contains("active");

                    if (isOpen) {
                        answer.style.display = "none";
                        parent.classList.remove("active");
                    } else {
                        answer.style.display = "block";
                        parent.classList.add("active");
                    }
                });
            });
        });
    </script>
    <?php
});
/**
 * Add CRM Widget sitewide except Contact page
 */
function absstem_crm_widget() {

    // Do not load on the Contact page
    if ( is_page( 'psa-plant-maintenance' ) ) {
        return;
    }

    ?>
    <script type="text/javascript" async defer>
        (function (w, d, s, o, f, js, fjs) {
            w[o] =
                w[o] ||
                function () {
                    (w[o].q = w[o].q || []).push(arguments);
                };
            (js = d.createElement(s)), (fjs = d.getElementsByTagName(s)[0]);
            js.id = o;
            js.src = f;
            js.async = 1;
            fjs.parentNode.insertBefore(js, fjs);
        })(window, document, "script", "dt", "https://d3r49s2alut4u1.cloudfront.net/js/widget.js");

        dt("init", {
            crmWidgetId: "a5dc8359-4553-4a90-9ac5-7e61b548cc05",
            companyName: "Absstem",
            companyLogoUrl: "https://absstem.com/wp-content/uploads/2025/06/whatsapp.svg",
            phoneNumber: "919218108185"
        });
    </script>
    <?php
}
add_action( 'wp_footer', 'absstem_crm_widget', 100 );
add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {

    // Apply ONLY on homepage
    if ( ! is_front_page() ) {
        return $attr;
    }

    // Target Astra site logo only
    if ( ! empty( $attr['class'] ) && strpos( $attr['class'], 'custom-logo' ) !== false ) {

        $attr['fetchpriority'] = 'low';
        $attr['loading']       = 'eager';
        $attr['decoding']      = 'async';

    }

    return $attr;
}, 20 );
add_filter( 'wpseo_json_ld_output', '__return_false' );
add_action('init', function () {
    if (isset($_REQUEST['author']) && !is_admin()) {
        wp_redirect(home_url(), 301);
        exit;
    }
});
add_filter('rest_endpoints', function ($endpoints) {
    // Remove all user endpoints
    foreach ($endpoints as $route => $details) {
        if (strpos($route, '/wp/v2/users') !== false) {
            unset($endpoints[$route]);
        }
    }
    return $endpoints;
});
/**
 * Dynamic BreadcrumbList + Article Schema
 * Website: absstem.com
 *
 * - BreadcrumbList: Single Posts + Pages
 * - Article Schema: Single Blog Posts only
 */

add_action('wp_head', 'absstem_dynamic_schema', 20);

function absstem_dynamic_schema() {

    /* ---------------------------------------
     * RUN ONLY ON SINGLE POSTS / PAGES
     * --------------------------------------- */

    if ( ! is_singular( array( 'post', 'page' ) ) ) {
        return;
    }

    global $post;

    $post_id    = $post->ID;
    $post_title = get_the_title( $post_id );
    $post_url   = get_permalink( $post_id );

    $site_url  = home_url('/');
    $site_name = get_bloginfo('name');

    /* ---------------------------------------
     * BLOG URL
     * --------------------------------------- */

    $blog_url = get_permalink( get_option('page_for_posts') );

    if ( ! $blog_url ) {
        $blog_url = trailingslashit( $site_url ) . 'blog/';
    }

    /* ---------------------------------------
     * CATEGORIES
     * Only relevant for blog posts
     * --------------------------------------- */

    $categories = array();
    $primary_category = '';

    if ( get_post_type( $post_id ) === 'post' ) {

        $categories = get_the_category( $post_id );

        if ( ! empty( $categories ) ) {
            $primary_category = $categories[0]->name;
        }
    }

    /* ---------------------------------------
     * BREADCRUMB SCHEMA
     * --------------------------------------- */

    $breadcrumb_items = array();

    // Home
    $breadcrumb_items[] = array(
        '@type'    => 'ListItem',
        'position' => 1,
        'name'     => 'Home',
        'item'     => $site_url
    );

    /*
     * BLOG POST
     * Home > Blog > Category > Post
     */
    if ( get_post_type( $post_id ) === 'post' ) {

        // Blog
        $breadcrumb_items[] = array(
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => 'Blog',
            'item'     => $blog_url
        );

        $breadcrumb_position = 3;

        // Category
        if ( ! empty( $categories ) ) {

            $category = $categories[0];

            $category_url = get_category_link( $category->term_id );

            if ( ! is_wp_error( $category_url ) ) {

                $breadcrumb_items[] = array(
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => $category->name,
                    'item'     => $category_url
                );

                $breadcrumb_position = 4;
            }
        }

    } else {

        /*
         * NORMAL PAGE
         * Home > Page
         */
        $breadcrumb_position = 2;
    }

    // Current page / post
    $breadcrumb_items[] = array(
        '@type'    => 'ListItem',
        'position' => $breadcrumb_position,
        'name'     => $post_title,
        'item'     => $post_url
    );

    $breadcrumb_schema = array(
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',
        'itemListElement' => $breadcrumb_items
    );

    /* ---------------------------------------
     * OUTPUT BREADCRUMB SCHEMA
     * --------------------------------------- */

    echo '<script type="application/ld+json">' . "\n";

    echo wp_json_encode(
        $breadcrumb_schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );

    echo "\n</script>\n";


    /* ---------------------------------------
     * ARTICLE SCHEMA
     * ONLY FOR BLOG POSTS
     * --------------------------------------- */

    if ( get_post_type( $post_id ) !== 'post' ) {
        return;
    }

    /* ---------------------------------------
     * DESCRIPTION
     * --------------------------------------- */

    $description = get_the_excerpt( $post_id );

    if ( empty( $description ) ) {

        $description = wp_trim_words(
            wp_strip_all_tags(
                get_post_field( 'post_content', $post_id )
            ),
            30,
            '...'
        );
    }

    /* ---------------------------------------
     * FEATURED IMAGE
     * --------------------------------------- */

    $image_url = get_the_post_thumbnail_url(
        $post_id,
        'full'
    );

    // Fallback image
    if ( ! $image_url ) {
        $image_url = $site_url . 'wp-content/uploads/default-blog-image.jpg';
    }

    /* ---------------------------------------
     * DATES
     * --------------------------------------- */

    $date_published = get_the_date(
        'c',
        $post_id
    );

    $date_modified = get_the_modified_date(
        'c',
        $post_id
    );

    /* ---------------------------------------
     * AUTHOR
     * --------------------------------------- */

    $author_id = $post->post_author;

    $author_name = get_the_author_meta(
        'display_name',
        $author_id
    );

    $author_url = get_author_posts_url(
        $author_id
    );

    /* ---------------------------------------
     * WORD COUNT
     * --------------------------------------- */

    $content = get_post_field(
        'post_content',
        $post_id
    );

    $word_count = str_word_count(
        wp_strip_all_tags( $content )
    );

    /* ---------------------------------------
     * SITE LOGO
     * --------------------------------------- */

    $logo_url = '';

    $custom_logo_id = get_theme_mod(
        'custom_logo'
    );

    if ( $custom_logo_id ) {

        $logo_url = wp_get_attachment_image_url(
            $custom_logo_id,
            'full'
        );
    }

    // Fallback Absstem logo
    if ( ! $logo_url ) {

        $logo_url = 'https://absstem.com/wp-content/uploads/2025/03/Absstem_logo.svg';
    }

    /* ---------------------------------------
     * ARTICLE SCHEMA
     * --------------------------------------- */

    $article_schema = array(

        '@context' => 'https://schema.org',

        '@type' => 'Article',

        'headline' => $post_title,

        'description' => wp_strip_all_tags(
            $description
        ),

        'image' => array(
            $image_url
        ),

        'datePublished' => $date_published,

        'dateModified' => $date_modified,

        'author' => array(
            '@type' => 'Person',
            'name'  => $author_name,
            'url'   => $author_url
        ),

        'publisher' => array(

            '@type' => 'Organization',

            'name' => 'Absstem Technologies LLP',

            'url' => $site_url,

            'logo' => array(
                '@type' => 'ImageObject',
                'url'   => $logo_url
            )
        ),

        'mainEntityOfPage' => array(

            '@type' => 'WebPage',

            '@id' => $post_url
        ),

        'keywords' => implode(
            ', ',
            wp_get_post_tags(
                $post_id,
                array(
                    'fields' => 'names'
                )
            )
        ),

        'articleSection' => ! empty( $primary_category )
            ? $primary_category
            : 'Blog',

        'wordCount' => $word_count,

        'isPartOf' => array(

            '@type' => 'Blog',

            'name' => 'Absstem Blog',

            'url' => $blog_url
        )
    );

    /* ---------------------------------------
     * OUTPUT ARTICLE SCHEMA
     * --------------------------------------- */

    echo '<script type="application/ld+json">' . "\n";

    echo wp_json_encode(
        $article_schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );

    echo "\n</script>\n";
}


/**
 * Load blog CSS on single posts/pages
 */
function load_blog_style_css() {

    if ( is_single() || is_page() ) {

        wp_enqueue_style(
            'blog-style',
            get_stylesheet_directory_uri() . '/assets/blog-style.css',
            array(),
            '1.0.0'
        );

    }
}

add_action(
    'wp_enqueue_scripts',
    'load_blog_style_css'
);

/**
 * Fix missing listitem roles in Elementor Loop Carousel.
 */
add_filter(
    'elementor/document/wrapper_attributes',
    function ( $attributes, $document ) {
        if ( 'loop-item' === $document::get_type() ) {
            $attributes['role'] = 'listitem';
        }

        return $attributes;
    },
    10,
    2
);

add_action( 'wp_footer', function () {
    ?>
    <script>
    (function () {
        function fixLoopCarouselRoles() {
            document.querySelectorAll(
                '.elementor-widget-loop-carousel .elementor-loop-container[role="list"]'
            ).forEach(function (container) {
                container.setAttribute('role', 'group');
                container.setAttribute('aria-label', 'Latest articles');
            });
        }

        document.addEventListener(
            'DOMContentLoaded',
            fixLoopCarouselRoles
        );

        window.addEventListener('load', fixLoopCarouselRoles);

        if (document.readyState !== 'loading') {
            fixLoopCarouselRoles();
        }
    })();
    </script>
    <?php
}, 99 );
/**
 * Handle 301 redirects from redirects.php
 */
add_action( 'template_redirect', 'custom_301_redirects', 1 );
function custom_301_redirects() {
    if ( is_admin() ) {
        return;
    }

    $redirects = include get_stylesheet_directory() . '/redirects.php';

    // Get the requested path (without query string), normalised with a trailing slash
    $request = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
    $request = trailingslashit( $request );

    if ( isset( $redirects[ $request ] ) ) {
        wp_redirect( home_url( $redirects[ $request ] ), 301 );
        exit;
    }
}
/* ---- CONFIG: form ID => [ clan_param => forminator_field ] ---- */
function abs_clan_forms() {
    return array(
        944 => array(
            'name-1'   => 'name-1',
            'name-2'   => 'name-2',
            'email-1'  => 'email-1',
            'phone-1'  => 'phone-1',
            'text-3'   => 'text-3',
            'text-1'   => 'text-1',
            'text-2'   => 'text-2',
            'hidden-1' => 'hidden-1',
        ),
        11927 => array(
            'name-1'  => 'name-1',
            'name-2'  => 'name-2',
            'email-1' => 'email-1',
            'phone-1' => 'phone-1',
            'text-3'  => 'text-3',
            'text-1'  => 'text-1',
            'text-2'  => 'text-2',
        ),
        17981 => array(
            'name-1'   => 'name-1',
            'name-2'   => 'name-2',
            'email-1'  => 'email-1',
            'phone-1'  => 'phone-1',
            'text-3'   => 'textarea-1',
            'text-1'   => 'text-5',
            'text-4'   => 'text-4',
            'text-5'   => 'text-3',
            'text-6'   => 'text-1',
            'hidden-1' => 'hidden-6',
        ),
    );
}

/* Slug(s) of the page(s) Clan redirects to */
function abs_clan_thankyou_pages() {
    return array( 'thank-you' );
}

function abs_log( $entry ) {
    $u   = wp_upload_dir();
    $dir = $u['basedir'] . '/clan-logs';
    if ( ! file_exists( $dir ) ) {
        wp_mkdir_p( $dir );
        file_put_contents( $dir . '/.htaccess', "Deny from all\n" );
        file_put_contents( $dir . '/index.html', '' );
    }
    file_put_contents( $dir . '/clan-log.json', wp_json_encode( $entry ) . PHP_EOL, FILE_APPEND | LOCK_EX );
}

/* 1. On submit: log "submitted", set a token cookie, schedule a check */
add_action( 'forminator_custom_form_mail_before_send_mail', 'abs_track_submit', 10, 4 );

function abs_track_submit( $custom_form = null ) {
    static $done = false;
    if ( $done ) {
        return;
    }

    $form_id = ( is_object( $custom_form ) && isset( $custom_form->id ) )
        ? (int) $custom_form->id
        : ( isset( $_POST['form_id'] ) ? (int) $_POST['form_id'] : 0 );

    $forms = abs_clan_forms();
    if ( ! isset( $forms[ $form_id ] ) ) {
        return;
    }
    $done = true;

    $data = array();
    foreach ( $forms[ $form_id ] as $clan_param => $field ) {
        $data[ $clan_param ] = isset( $_POST[ $field ] ) && ! is_array( $_POST[ $field ] )
            ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
    }

    $token = wp_generate_password( 20, false );

    set_transient( 'abs_clan_pending_' . $token, array( 'form_id' => $form_id, 'data' => $data ), DAY_IN_SECONDS );
    setcookie( 'abs_clan_t', $token, time() + 3600, '/' );
    wp_schedule_single_event( time() + 600, 'abs_clan_check', array( $token ) );

    abs_log( array(
        'time'    => current_time( 'mysql' ),
        'form_id' => $form_id,
        'token'   => $token,
        'status'  => 'submitted',
        'data'    => $data,
    ) );
}

/* 2. Thank-you page tells the server the visitor came back from Clan */
add_action( 'wp_ajax_abs_clan_done', 'abs_clan_done' );
add_action( 'wp_ajax_nopriv_abs_clan_done', 'abs_clan_done' );

function abs_clan_done() {
    $token = isset( $_POST['t'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', $_POST['t'] ) : '';
    if ( $token ) {
        $pending = get_transient( 'abs_clan_pending_' . $token );
        if ( $pending !== false && ! get_transient( 'abs_clan_done_' . $token ) ) {
            set_transient( 'abs_clan_done_' . $token, 1, DAY_IN_SECONDS );
            abs_log( array(
                'time'    => current_time( 'mysql' ),
                'form_id' => $pending['form_id'],
                'token'   => $token,
                'status'  => 'completed',
            ) );
        }
    }
    wp_die();
}

add_action( 'wp_footer', function () {
    if ( ! is_page( abs_clan_thankyou_pages() ) ) {
        return;
    }
    ?>
    <script>
    (function () {
        var m = document.cookie.match(/(?:^|; )abs_clan_t=([^;]+)/);
        if (!m) return;
        var fd = new FormData();
        fd.append('action', 'abs_clan_done');
        fd.append('t', m[1]);
        navigator.sendBeacon('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', fd);
        document.cookie = 'abs_clan_t=; Max-Age=0; path=/';
    })();
    </script>
    <?php
} );

/* 3. 10 minutes later: if never completed, log "missed" (no email) */
add_action( 'abs_clan_check', function ( $token ) {
    if ( get_transient( 'abs_clan_done_' . $token ) ) {
        return;
    }
    $pending = get_transient( 'abs_clan_pending_' . $token );

    abs_log( array(
        'time'    => current_time( 'mysql' ),
        'form_id' => $pending ? $pending['form_id'] : null,
        'token'   => $token,
        'status'  => 'missed',
        'data'    => $pending ? $pending['data'] : null,
    ) );
} );