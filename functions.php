<?php
/**
 * Foody Theme Functions
 */

// Theme Setup
function foody_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'foody'),
    ));
}
add_action('after_setup_theme', 'foody_theme_setup');

// Register Product Custom Post Type
function foody_register_product_post_type() {
    $labels = array(
        'name' => 'Products',
        'singular_name' => 'Product',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Product',
        'edit_item' => 'Edit Product',
        'new_item' => 'New Product',
        'view_item' => 'View Product',
        'search_items' => 'Search Products',
        'not_found' => 'No products found',
        'not_found_in_trash' => 'No products found in trash',
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'product'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-cart',
        'show_in_rest' => true,
    );
    
    register_post_type('product', $args);
}
add_action('init', 'foody_register_product_post_type');

// Register Product Category Taxonomy
function foody_register_product_taxonomy() {
    $labels = array(
        'name' => 'Product Categories',
        'singular_name' => 'Product Category',
        'search_items' => 'Search Categories',
        'all_items' => 'All Categories',
        'parent_item' => 'Parent Category',
        'parent_item_colon' => 'Parent Category:',
        'edit_item' => 'Edit Category',
        'update_item' => 'Update Category',
        'add_new_item' => 'Add New Category',
        'new_item_name' => 'New Category Name',
        'menu_name' => 'Categories',
    );
    
    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'product-category'),
        'show_in_rest' => true,
    );
    
    register_taxonomy('product_category', array('product'), $args);
}
add_action('init', 'foody_register_product_taxonomy');

// Add Product Meta Boxes
function foody_add_product_meta_boxes() {
    add_meta_box(
        'product_details',
        'Product Details',
        'foody_product_details_callback',
        'product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'foody_add_product_meta_boxes');

// Product Meta Box Callback
function foody_product_details_callback($post) {
    wp_nonce_field('foody_save_product_details', 'foody_product_details_nonce');
    
    $price = get_post_meta($post->ID, '_product_price', true);
    $old_price = get_post_meta($post->ID, '_product_old_price', true);
    $badge = get_post_meta($post->ID, '_product_badge', true);
    ?>
    <p>
        <label for="product_price">Price:</label><br>
        <input type="text" id="product_price" name="product_price" value="<?php echo esc_attr($price); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="product_old_price">Old Price (optional):</label><br>
        <input type="text" id="product_old_price" name="product_old_price" value="<?php echo esc_attr($old_price); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="product_badge">Badge (e.g., "New", "Sale"):</label><br>
        <input type="text" id="product_badge" name="product_badge" value="<?php echo esc_attr($badge); ?>" style="width: 100%;">
    </p>
    <?php
}

// Save Product Meta
function foody_save_product_details($post_id) {
    if (!isset($_POST['foody_product_details_nonce']) || !wp_verify_nonce($_POST['foody_product_details_nonce'], 'foody_save_product_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['product_price'])) {
        update_post_meta($post_id, '_product_price', sanitize_text_field($_POST['product_price']));
    }
    
    if (isset($_POST['product_old_price'])) {
        update_post_meta($post_id, '_product_old_price', sanitize_text_field($_POST['product_old_price']));
    }
    
    if (isset($_POST['product_badge'])) {
        update_post_meta($post_id, '_product_badge', sanitize_text_field($_POST['product_badge']));
    }
}
add_action('save_post', 'foody_save_product_details');

// Enqueue styles and scripts
function foody_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    
    // Google Fonts
    wp_enqueue_style('foody-google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css', array(), '5.10.0');
    
    // Bootstrap Icons
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css', array(), '1.4.1');
    
    // Libraries
    wp_enqueue_style('animate', $theme_uri . '/lib/animate/animate.min.css', array(), '1.0');
    wp_enqueue_style('owl-carousel', $theme_uri . '/lib/owlcarousel/assets/owl.carousel.min.css', array(), '1.0');
    
    // Bootstrap CSS
    wp_enqueue_style('bootstrap', $theme_uri . '/css/bootstrap.min.css', array(), '5.0');
    
    // Theme Stylesheet
    wp_enqueue_style('foody-style', $theme_uri . '/css/style.css', array(), '1.0');
    
    // Scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('bootstrap-bundle', $theme_uri . '/js/bootstrap.bundle.min.js', array('jquery'), '5.0', true);
    wp_enqueue_script('wow', $theme_uri . '/lib/wow/wow.min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('easing', $theme_uri . '/lib/easing/easing.min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('waypoints', $theme_uri . '/lib/waypoints/waypoints.min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('owl-carousel-js', $theme_uri . '/lib/owlcarousel/owl.carousel.min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('foody-main', $theme_uri . '/js/main.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'foody_enqueue_assets');

// Custom Walker - Outputs exact HTML structure without changing styling
class Foody_Bootstrap_Walker extends Walker_Nav_Menu {
    
    function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<div class="dropdown-menu m-0">';
    }
    
    function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</div>';
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $is_active = in_array('current-menu-item', $classes) || in_array('current-menu-ancestor', $classes);
        
        if ($depth === 0) {
            // Top level
            if ($has_children) {
                $output .= '<div class="nav-item dropdown">';
                $output .= '<a href="' . esc_url($item->url) . '" class="nav-link dropdown-toggle' . ($is_active ? ' active' : '') . '" data-bs-toggle="dropdown">';
                $output .= esc_html($item->title);
                $output .= '</a>';
            } else {
                $output .= '<a href="' . esc_url($item->url) . '" class="nav-item nav-link' . ($is_active ? ' active' : '') . '">';
                $output .= esc_html($item->title);
                $output .= '</a>';
            }
        } else {
            // Dropdown items
            $output .= '<a href="' . esc_url($item->url) . '" class="dropdown-item">';
            $output .= esc_html($item->title);
            $output .= '</a>';
        }
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $classes = empty($item->classes) ? array() : (array) $item->classes;
            if (in_array('menu-item-has-children', $classes)) {
                $output .= '</div>';
            }
        }
    }
}
?>
