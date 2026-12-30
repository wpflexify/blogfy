<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package lesson-one
 * @since 0.0.1
 */

/**
 * Enqueue the style.css file.
 * 
 * @since 0.0.1
 */
defined( 'BLOGGIFY_VERSION' ) || define( 'BLOGGIFY_VERSION', '1.3' );
defined( 'BLOGGIFY_DIR' ) || define( 'BLOGGIFY_DIR', trailingslashit( get_template_directory() ) );
defined( 'BLOGGIFY_URI' ) || define( 'BLOGGIFY_URI', trailingslashit( get_template_directory_uri() ) );

require get_parent_theme_file_path( 'inc/autoload.php' );
require get_parent_theme_file_path( 'inc/wptt-webfont-loader.php' );
require get_parent_theme_file_path( 'inc/notice.php' );
require get_parent_theme_file_path( 'inc/admin/admin.php' );

Bloggify\Init::instance();