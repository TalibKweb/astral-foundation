<?php

// >>>>>>>>>>>>>>>>>>>>> Added Excerpt to Default WP Post
function add_excerpt_to_default_post() {
    add_post_type_support('post', 'excerpt');
}
add_action('init', 'add_excerpt_to_default_post');



// >>>>>>>>>>>>>>>>>>>>> Embed the SVG type media in the backend
function cc_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');



// >>>>>>>>>>>>>>>>>>>>> Register Menus
function aevier_register_menus() {
    register_nav_menu('primary', 'Primary Menu');
}
add_action('after_setup_theme', 'aevier_register_menus');



// >>>>>>>>>>>>>>>>>>>>> Enable support for featured images
add_theme_support('post-thumbnails');



// >>>>>>>>>>>>>>>>> Register What We Do Custom Post Type
function register_what_we_do_custom_post_type() {
    $labels = [
        'name'                  => 'What We Do',
        'singular_name'         => 'What We Do',
        'menu_name'             => 'What We Do',
        'name_admin_bar'        => 'What We Do',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Post',
        'new_item'              => 'New Post',
        'edit_item'             => 'Edit Post',
        'view_item'             => 'View Post',
        'all_items'             => 'All Post',
        'search_items'          => 'Search Post',
        'not_found'             => 'No Posts found!',
        'not_found_in_trash'    => 'No Posts found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        // 'has_archive'        => 'all-collections', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'what-we-do'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-archive',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];
    register_post_type('what_we_do', $args);
}
add_action('init', 'register_what_we_do_custom_post_type');



// >>>>>>>>>>>>>>>>> Register Impact Stories Custom Post Type
function register_impact_stories_custom_post_type() {
    $labels = [
        'name'                  => 'Impact Stories',
        'singular_name'         => 'Impact Story',
        'menu_name'             => 'Impact Stories',
        'name_admin_bar'        => 'Impact Story',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Impact Story',
        'new_item'              => 'New Impact Story',
        'edit_item'             => 'Edit Impact Story',
        'view_item'             => 'View Impact Story',
        'all_items'             => 'All Impact Stories',
        'search_items'          => 'Search Impact Story',
        'not_found'             => 'No Impact Stories found!',
        'not_found_in_trash'    => 'No Impact Stories found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        // 'has_archive'        => 'all-collections', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'impact-stories'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-open-folder',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];
    register_post_type('impact_stories', $args);
}
add_action('init', 'register_impact_stories_custom_post_type');



// >>>>>>>>>>>>>>>>> Register Press Release Custom Post Type
function register_press_release_custom_post_type() {
    $labels = [
        'name'                  => 'Press Release',
        'singular_name'         => 'Press Release',
        'menu_name'             => 'Press Release',
        'name_admin_bar'        => 'Press Release',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Press Release',
        'new_item'              => 'New Press Release',
        'edit_item'             => 'Edit Press Release',
        'view_item'             => 'View Press Release',
        'all_items'             => 'All Press Release',
        'search_items'          => 'Search Press Release',
        'not_found'             => 'No Press Release found!',
        'not_found_in_trash'    => 'No Press Release found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        // 'has_archive'        => 'all-collections', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'press-release'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-book',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];
    register_post_type('press_release', $args);
}
add_action('init', 'register_press_release_custom_post_type');



// >>>>>>>>>>>>>>>>> Register Gallery Custom Post Type
function register_gallery_custom_post_type() {
    $labels = [
        'name'                  => 'Galleries',
        'singular_name'         => 'Gallery',
        'menu_name'             => 'Galleries',
        'name_admin_bar'        => 'Gallery',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Gallery',
        'new_item'              => 'New Gallery',
        'edit_item'             => 'Edit Gallery',
        'view_item'             => 'View Gallery',
        'all_items'             => 'All Galleries',
        'search_items'          => 'Search Galleries',
        'not_found'             => 'No Gallery found!',
        'not_found_in_trash'    => 'No Gallery found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        // 'has_archive'        => 'all-collections', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'gallery'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-cover-image',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];
    register_post_type('gallery', $args);
}
add_action('init', 'register_gallery_custom_post_type');



// >>>>>>>>>>>>>>>>> Register Gallery Categories Taxonomy
// function register_gallery_taxonomy() {
//     $labels = [
//         'name'              => 'Gallery Categories',
//         'singular_name'     => 'Gallery Category',
//         'search_items'      => 'Search Gallery Categories',
//         'all_items'         => 'All Gallery Categories',
//         'parent_item'       => 'Parent Gallery Category',
//         'parent_item_colon' => 'Parent Gallery Category:',
//         'edit_item'         => 'Edit Gallery Category',
//         'update_item'       => 'Update Gallery Category',
//         'add_new_item'      => 'Add New Gallery Category',
//         'new_item_name'     => 'New Gallery Category Name',
//         'menu_name'         => 'Gallery Categories',
//     ];

//     $args = [
//         'hierarchical'      => true, // true = behaves like categories, false = like tags
//         'labels'            => $labels,
//         'show_ui'           => true,
//         'show_admin_column' => true,
//         'query_var'         => true,
//         'rewrite'           => ['slug' => 'gallery-category'],
//         'show_in_rest'      => true, // enable for Gutenberg & REST API
//     ];

//     register_taxonomy('gallery_category', ['gallery'], $args);
// }
// add_action('init', 'register_gallery_taxonomy');





// >>>>>>>>>>>>>>>>> Lightbox Test
function wrap_images_with_fancybox($content) {
    global $post;
    // Match <img ... >
    $pattern = '/<img[^>]+src="([^">]+)".*?>/i';
    // Replace with <a><img></a>
    $replacement = '<a href="$1" data-fancybox="gallery-' . $post->ID . '">$0</a>';
    return preg_replace($pattern, $replacement, $content);
}
add_filter('the_content', 'wrap_images_with_fancybox');







// >>>>>>>>>>>>>>>>>>> Showing All Post Types
// add_action('init', function () {
//     $post_types = get_post_types([], 'objects');
//     echo '<pre>';
//     print_r(array_keys($post_types));
//     echo '</pre>';
//     exit;
// });

?>

