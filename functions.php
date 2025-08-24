<?php
if (! defined('WP_DEBUG')) {
	die( 'Direct access forbidden.' );
}

// ACF JSON Configuration - Organized by Type
function acf_json_save_point_field_groups( $path ) {
    return get_stylesheet_directory() . '/includes/acf-json/fields';
}
add_filter( 'acf/settings/save_json/type=acf-field-group', 'acf_json_save_point_field_groups' );

function acf_json_save_point_post_types( $path ) {
    return get_stylesheet_directory() . '/includes/acf-json/post-types';
}
add_filter( 'acf/settings/save_json/type=acf-post-type', 'acf_json_save_point_post_types' );

function acf_json_save_point_taxonomies( $path ) {
    return get_stylesheet_directory() . '/includes/acf-json/taxonomies';
}
add_filter( 'acf/settings/save_json/type=acf-taxonomy', 'acf_json_save_point_taxonomies' );

function acf_json_save_point_blocks( $path ) {
    return get_stylesheet_directory() . '/includes/acf-json/blocks';
}
add_filter( 'acf/settings/save_json/type=acf-block', 'acf_json_save_point_blocks' );

function acf_json_save_point_option_pages( $path ) {
    return get_stylesheet_directory() . '/includes/acf-json/option-pages';
}
add_filter( 'acf/settings/save_json/type=acf-options-page', 'acf_json_save_point_option_pages' );

function acf_json_load_point( $paths ) {
    $acf_paths = [
        get_stylesheet_directory() . '/includes/acf-json/fields',
        get_stylesheet_directory() . '/includes/acf-json/post-types',
        get_stylesheet_directory() . '/includes/acf-json/taxonomies',
        get_stylesheet_directory() . '/includes/acf-json/blocks',
        get_stylesheet_directory() . '/includes/acf-json/option-pages'
    ];
    
    return array_merge( $paths, $acf_paths );
}
add_filter( 'acf/settings/load_json', 'acf_json_load_point' );

// Automatic Block Registration System
function register_theme_block_categories() {
    $blocks_dir = get_stylesheet_directory() . '/blocks';
    
    if ( ! is_dir( $blocks_dir ) ) {
        return;
    }
    
    $categories = array_filter( scandir( $blocks_dir ), function( $item ) use ( $blocks_dir ) {
        return $item !== '.' && $item !== '..' && is_dir( $blocks_dir . '/' . $item );
    });
    
    foreach ( $categories as $category ) {
        $category_slug = sanitize_title( $category );
        $category_title = ucwords( str_replace( ['-', '_'], ' ', $category ) );
        
        add_filter( 'block_categories_all', function( $block_categories ) use ( $category_slug, $category_title ) {
            $theme_categories = array_filter( $block_categories, function( $cat ) use ( $category_slug ) {
                return $cat['slug'] === $category_slug;
            });
            
            if ( empty( $theme_categories ) ) {
                $block_categories[] = array(
                    'slug'  => $category_slug,
                    'title' => $category_title,
                );
            }
            
            return $block_categories;
        });
    }
}

function register_theme_blocks() {
    $blocks_dir = get_stylesheet_directory() . '/blocks';
    
    if ( ! is_dir( $blocks_dir ) ) {
        return;
    }
    
    $categories = array_filter( scandir( $blocks_dir ), function( $item ) use ( $blocks_dir ) {
        return $item !== '.' && $item !== '..' && is_dir( $blocks_dir . '/' . $item );
    });
    
    foreach ( $categories as $category ) {
        $category_path = $blocks_dir . '/' . $category;
        
        $blocks = array_filter( scandir( $category_path ), function( $item ) use ( $category_path ) {
            return $item !== '.' && $item !== '..' && is_dir( $category_path . '/' . $item );
        });
        
        foreach ( $blocks as $block ) {
            $block_path = $category_path . '/' . $block;
            $block_json_path = $block_path . '/block.json';
            
            if ( file_exists( $block_json_path ) ) {
                register_block_type( $block_path );
            }
        }
    }
}

add_action( 'init', 'register_theme_block_categories', 5 );
add_action( 'init', 'register_theme_blocks', 10 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'remix-icons', 'https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css' );
});
