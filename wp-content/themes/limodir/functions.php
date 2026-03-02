<?php
/**
 * LimoDir Theme Functions
 *
 * Black Car & Limousine Directory Platform
 */

// ─── Theme Setup ───────────────────────────────────────────────
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'limodir'),
        'footer'  => __('Footer Navigation', 'limodir'),
    ]);
});

// ─── Enqueue Assets ────────────────────────────────────────────
add_action('wp_enqueue_scripts', function () {
    // Pre-compiled Tailwind CSS
    wp_enqueue_style(
        'limodir-app',
        get_template_directory_uri() . '/app.css',
        [],
        filemtime(get_template_directory() . '/app.css')
    );

    // Alpine.js — local copy
    wp_enqueue_script(
        'alpinejs',
        get_template_directory_uri() . '/js/alpine.min.js',
        [],
        '3.14.8',
        ['strategy' => 'defer']
    );
});

// ─── Register Custom Post Types ────────────────────────────────
add_action('init', function () {
    // Provider CPT
    register_post_type('provider', [
        'labels' => [
            'name'               => 'Providers',
            'singular_name'      => 'Provider',
            'add_new_item'       => 'Add New Provider',
            'edit_item'          => 'Edit Provider',
            'view_item'          => 'View Provider',
            'search_items'       => 'Search Providers',
            'not_found'          => 'No providers found',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'provider'],
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon'    => 'dashicons-car',
        'show_in_rest' => true,
    ]);

    // Vehicle CPT
    register_post_type('vehicle', [
        'labels' => [
            'name'               => 'Vehicles',
            'singular_name'      => 'Vehicle',
            'add_new_item'       => 'Add New Vehicle',
            'edit_item'          => 'Edit Vehicle',
            'view_item'          => 'View Vehicle',
            'search_items'       => 'Search Vehicles',
            'not_found'          => 'No vehicles found',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'vehicle'],
        'supports'     => ['title', 'editor', 'thumbnail'],
        'menu_icon'    => 'dashicons-admin-generic',
        'show_in_rest' => true,
    ]);

    // City Taxonomy (shared)
    register_taxonomy('city', ['provider', 'vehicle'], [
        'labels' => [
            'name'          => 'Cities',
            'singular_name' => 'City',
            'search_items'  => 'Search Cities',
            'all_items'     => 'All Cities',
            'edit_item'     => 'Edit City',
            'add_new_item'  => 'Add New City',
        ],
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'city'],
        'show_in_rest' => true,
    ]);

    // Vehicle Type Taxonomy
    register_taxonomy('vehicle_type', ['provider', 'vehicle'], [
        'labels' => [
            'name'          => 'Vehicle Types',
            'singular_name' => 'Vehicle Type',
            'search_items'  => 'Search Vehicle Types',
            'all_items'     => 'All Vehicle Types',
            'edit_item'     => 'Edit Vehicle Type',
            'add_new_item'  => 'Add New Vehicle Type',
        ],
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'vehicle-type'],
        'show_in_rest' => true,
    ]);
});

// ─── Provider Meta Boxes ───────────────────────────────────────
add_action('add_meta_boxes', function () {
    add_meta_box(
        'provider_details',
        'Provider Details',
        'limodir_provider_meta_box',
        'provider',
        'normal',
        'high'
    );

    add_meta_box(
        'vehicle_details',
        'Vehicle Details',
        'limodir_vehicle_meta_box',
        'vehicle',
        'normal',
        'high'
    );
});

function limodir_provider_meta_box($post) {
    wp_nonce_field('limodir_provider_meta', 'limodir_provider_nonce');
    $fields = [
        '_provider_phone'     => 'Phone',
        '_provider_email'     => 'Email',
        '_provider_website'   => 'Website',
        '_provider_hourly'    => 'Hourly Rate ($)',
        '_provider_airport'   => 'Airport Rate ($)',
        '_provider_rating'    => 'Rating (1-5)',
    ];
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo "<tr><th><label for='{$key}'>{$label}</label></th>";
        echo "<td><input type='text' id='{$key}' name='{$key}' value='" . esc_attr($value) . "' class='regular-text'></td></tr>";
    }
    // Verified checkbox
    $verified = get_post_meta($post->ID, '_provider_verified', true);
    echo "<tr><th><label for='_provider_verified'>Verified</label></th>";
    echo "<td><input type='checkbox' id='_provider_verified' name='_provider_verified' value='1' " . checked($verified, '1', false) . "></td></tr>";
    echo '</table>';
}

function limodir_vehicle_meta_box($post) {
    wp_nonce_field('limodir_vehicle_meta', 'limodir_vehicle_nonce');
    $fields = [
        '_vehicle_provider_id'    => 'Provider ID',
        '_vehicle_year'           => 'Year',
        '_vehicle_passenger_count' => 'Passenger Count',
        '_vehicle_make'           => 'Make',
        '_vehicle_model'          => 'Model',
    ];
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo "<tr><th><label for='{$key}'>{$label}</label></th>";
        echo "<td><input type='text' id='{$key}' name='{$key}' value='" . esc_attr($value) . "' class='regular-text'></td></tr>";
    }
    echo '</table>';
}

// Save Meta
add_action('save_post_provider', function ($post_id) {
    if (!isset($_POST['limodir_provider_nonce']) || !wp_verify_nonce($_POST['limodir_provider_nonce'], 'limodir_provider_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    $fields = ['_provider_phone', '_provider_email', '_provider_website', '_provider_hourly', '_provider_airport', '_provider_rating'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    update_post_meta($post_id, '_provider_verified', isset($_POST['_provider_verified']) ? '1' : '0');
});

add_action('save_post_vehicle', function ($post_id) {
    if (!isset($_POST['limodir_vehicle_nonce']) || !wp_verify_nonce($_POST['limodir_vehicle_nonce'], 'limodir_vehicle_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    $fields = ['_vehicle_provider_id', '_vehicle_year', '_vehicle_passenger_count', '_vehicle_make', '_vehicle_model'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
});

// ─── Helper Functions ──────────────────────────────────────────

/**
 * Get provider vehicle count
 */
function limodir_get_vehicle_count($provider_id) {
    return count(get_posts([
        'post_type'      => 'vehicle',
        'posts_per_page' => -1,
        'meta_query'     => [
            ['key' => '_vehicle_provider_id', 'value' => $provider_id],
        ],
    ]));
}

/**
 * Get provider vehicles
 */
function limodir_get_vehicles($provider_id) {
    return get_posts([
        'post_type'      => 'vehicle',
        'posts_per_page' => -1,
        'meta_query'     => [
            ['key' => '_vehicle_provider_id', 'value' => $provider_id],
        ],
    ]);
}

/**
 * Render star rating
 */
function limodir_stars($rating) {
    $rating = floatval($rating);
    $output = '<span class="inline-flex items-center gap-0.5">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $output .= '<svg class="w-4 h-4 text-primary fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
        } else {
            $output .= '<svg class="w-4 h-4 text-muted fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
        }
    }
    $output .= '</span>';
    return $output;
}

/**
 * Get the verified badge HTML
 */
function limodir_verified_badge() {
    return '<span class="inline-flex items-center gap-1 text-xs font-semibold text-primary bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Verified</span>';
}

/**
 * Get city icon SVG
 */
function limodir_city_icon($slug) {
    $icons = [
        'new-york'    => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>',
        'los-angeles' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>',
        'miami'       => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.893 13.393l-1.135-1.135a2.252 2.252 0 01-.421-.585l-1.08-2.16a.414.414 0 00-.663-.107.827.827 0 01-.812.21l-1.273-.363a.89.89 0 00-.738 1.595l.587.39c.59.395.674 1.23.172 1.732l-.2.2c-.212.212-.33.498-.33.796v.41c0 .409-.11.809-.32 1.158l-1.315 2.191a2.11 2.11 0 01-1.81 1.025 1.055 1.055 0 01-1.055-1.055v-1.172c0-.92-.56-1.747-1.414-2.089l-.655-.261a2.25 2.25 0 01-1.383-2.46l.007-.042a2.25 2.25 0 01.29-.787l.09-.15a2.25 2.25 0 012.37-1.048l1.178.236a1.125 1.125 0 001.302-.795l.208-.73a1.125 1.125 0 00-.578-1.315l-.665-.332-.091.091a2.25 2.25 0 01-1.591.659h-.18a.94.94 0 00-.662.274.931.931 0 01-1.458-1.137l1.411-2.353a2.25 2.25 0 00.286-.76M11.25 2.25L12 2.25"/></svg>',
        'chicago'     => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21"/></svg>',
        'dallas'      => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>',
    ];
    return $icons[$slug] ?? $icons['new-york'];
}

/**
 * Get vehicle type icon SVG
 */
function limodir_vehicle_type_icon($slug) {
    $icons = [
        'sedan'       => '<svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>',
        'suv'         => '<svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>',
        'sprinter'    => '<svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>',
        'stretch-limo'=> '<svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>',
    ];
    return $icons[$slug] ?? $icons['sedan'];
}

// ─── Theme Switcher Support ────────────────────────────────────
add_action('wp_footer', function () {
    ?>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                dark: localStorage.getItem('limodir-theme') !== 'light',
                toggle() {
                    this.dark = !this.dark;
                    localStorage.setItem('limodir-theme', this.dark ? 'dark' : 'light');
                    document.documentElement.classList.toggle('light-mode', !this.dark);
                }
            });
        });
        // Apply theme before paint
        if (localStorage.getItem('limodir-theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
    <?php
});

// ─── Disable default WP styles we don't need ──────────────────
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-blocks-style');
    wp_dequeue_style('global-styles');
}, 100);

// ─── Custom excerpt length ─────────────────────────────────────
add_filter('excerpt_length', function () { return 25; });
add_filter('excerpt_more', function () { return '&hellip;'; });
