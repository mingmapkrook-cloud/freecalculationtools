<?php
/**
 * Functions and definitions
 *
 * @package Free_Calculators_Online
 */

// Theme setup
function fco_theme_setup() {

    // Make theme translatable
    load_theme_textdomain('fco', get_template_directory() . '/languages');

    // Core supports
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails'); // Featured images
    add_theme_support('automatic-feed-links');

    // Modern HTML5 markup
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ]);

    // Block editor & modern UI
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css'); // create this file if not exists
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('appearance-tools'); // spacing, typography presets, etc.
    add_theme_support('customize-selective-refresh-widgets');

    // Custom logo
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
        'unlink-homepage-logo' => true,
    ]);

    // Post formats (optional)
    add_theme_support('post-formats', ['aside', 'gallery', 'link', 'image', 'quote', 'video', 'audio']);

    // Register navigation menus
    register_nav_menus([
        'primary-menu'       => __('Primary Menu', 'fco'),
        'mobile-menu'        => __('Mobile Menu', 'fco'),
        'footer_it_services' => __('Footer – IT Services', 'fco'),
        'footer_quick_links' => __('Footer – Quick Links', 'fco'),
        'footer_support'     => __('Footer – Support', 'fco'),
    ]);

    // Image sizes
    add_image_size('fco-large', 1200, 800, true);
    add_image_size('fco-medium', 600, 400, true);
    add_image_size('fco-small', 300, 200, true);
}
add_action('after_setup_theme', 'fco_theme_setup');
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    $footer_locations = ['footer_it_services','footer_quick_links','footer_support'];
    if (!empty($args->theme_location) && in_array($args->theme_location, $footer_locations, true)) {
        $atts['class'] = isset($atts['class']) ? $atts['class'] . ' hover-style-link' : 'hover-style-link';
    }
    return $atts;
}, 10, 3);


// Custom menu walker to maintain exact classes
class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        if ($depth == 0) {
            $output .= "\n$indent<ul class=\"submenu\">\n";
        } else {
            $output .= "\n$indent<ul class=\"submenu\">\n";
        }
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        
        // Add custom classes based on your HTML structure
        $custom_class = '';
        if (in_array('menu-item-has-children', $classes)) {
            $custom_class = 'has-children has-children--multilevel-submenu';
        }
        
        $output .= $indent . '<li class="' . esc_attr($custom_class) . '">';

        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= '<span>' . $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after . '</span>';
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

// Remove WordPress menu classes to keep clean output
function fco_clean_menu_classes($classes, $item, $args) {
    if ($args->theme_location == 'primary-menu') {
        $classes = array_filter($classes, function($class) {
            return !in_array($class, [
                'menu-item', 
                'current-menu-item', 
                'current_page_item',
                'current-page-ancestor',
                'current-menu-ancestor',
                'current-menu-parent',
                'menu-item-has-children',
                'page_item',
                'page_item_has_children'
            ]);
        });
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'fco_clean_menu_classes', 10, 3);

// Remove WordPress admin bar CSS
function fco_remove_admin_bar_css() {
    remove_action('wp_head', '_admin_bar_bump_cb');
}
add_action('get_header', 'fco_remove_admin_bar_css');

// Remove emoji scripts
function fco_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'fco_disable_emojis');

// Remove WP version from head
function fco_remove_version() {
    return '';
}
add_filter('the_generator', 'fco_remove_version');

// Add widget areas
function fco_widgets_init() {
    register_sidebar(array(
        'name' => 'Sidebar',
        'id' => 'sidebar-1',
        'description' => 'Add widgets here.',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => 'Footer Widget 1',
        'id' => 'footer-1',
        'description' => 'Add widgets for first footer column.',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="footer-widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'fco_widgets_init');

// Set content width
if (!isset($content_width)) {
    $content_width = 1200;
}

// Add theme options page
function fco_theme_options() {
    add_theme_page(
        'Theme Options',
        'Theme Options',
        'manage_options',
        'fco-theme-options',
        'fco_theme_options_page'
    );
}
add_action('admin_menu', 'fco_theme_options');

function fco_theme_options_page() {
    ?>
    <div class="wrap">
        <h1>Free Calculators Online Theme Options</h1>
        <p>Configure your theme settings here.</p>
    </div>
    <?php
}

add_action('wp_enqueue_scripts', function () {
  // Make sure jQuery is available (most themes already enqueue it)
  wp_enqueue_script('jquery');

  // If you keep the inline <script> from the snippet, you can skip enqueuing a file.
  // But we need to pass ajax_url + nonce to the page:
  wp_add_inline_script(
    'jquery',
    'window.fcoLiveSearch = ' . wp_json_encode([
      'ajax_url' => admin_url('admin-ajax.php'),
      'nonce'    => wp_create_nonce('fco_live_search'),
    ]) . ';',
    'after'
  );
});

add_action('wp_ajax_fco_live_search', 'fco_live_search');
add_action('wp_ajax_nopriv_fco_live_search', 'fco_live_search');

function fco_live_search() {
  check_ajax_referer('fco_live_search');

  $q = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
  if (strlen($q) < 2) {
    wp_send_json_success([]);
  }

  // Get IDs of pages to exclude by title
  $excluded_titles = ['Home', 'About Us', 'Contact Us'];
  $excluded_ids = [];

  foreach ($excluded_titles as $title) {
    $page = get_page_by_title($title);
    if ($page) {
      $excluded_ids[] = $page->ID;
    }
  }

  $args = [
    'post_type'      => ['page'], // only pages
    'post_status'    => 'publish',
    's'              => $q,
    'posts_per_page' => 8,
    'orderby'        => 'relevance',
    'fields'         => 'ids',
    'post__not_in'   => $excluded_ids, // exclude Home, About Us, Contact Us
  ];

  $query = new WP_Query($args);
  $hits  = [];

  if ($query->have_posts()) {
    foreach ($query->posts as $post_id) {
      $title = get_the_title($post_id);
      $compressed_title = preg_split('/[—|]/', $title)[0];
      $compressed_title = trim($compressed_title);

      $hits[] = [
        'title' => html_entity_decode($compressed_title, ENT_QUOTES, 'UTF-8'),
        'url'   => get_permalink($post_id),
      ];
    }
  }

  wp_send_json_success($hits);
}


?>

