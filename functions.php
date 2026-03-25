<?php
/**
 * Cutler & Winston Premium Theme Functions
 * Built by YouMaximize (Folagbade Daniel)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if (!function_exists('cw_theme_setup')):
	/**
	 * Theme setup
	 */
	function cw_theme_setup()
	{

		// Enable block styles
		add_theme_support('wp-block-styles');

		// Enable responsive embeds
		add_theme_support('responsive-embeds');

		// Enable post thumbnails
		add_theme_support('post-thumbnails');

		// Let WordPress manage title
		add_theme_support('title-tag');

		// HTML5 support
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}
endif;
add_action('after_setup_theme', 'cw_theme_setup');


/**
 * Enqueue frontend styles & fonts
 */
function cw_theme_scripts()
{

	// Main stylesheet
	wp_enqueue_style(
		'cw-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get('Version')
	);

	// Google Fonts (Playfair + Inter)
	wp_enqueue_style(
		'cw-theme-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);
}
add_action('wp_enqueue_scripts', 'cw_theme_scripts');


/**
 * Enqueue editor styles (block editor)
 */
function cw_theme_editor_assets()
{
	wp_enqueue_style(
		'cw-theme-editor-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get('Version')
	);
}
add_action('enqueue_block_editor_assets', 'cw_theme_editor_assets');


/**
 * Register custom block styles
 */
function cw_theme_register_block_styles()
{

	register_block_style(
		'core/group',
		array(
			'name' => 'glassmorphism',
			'label' => __('Glassmorphism', 'cw-theme'),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name' => 'gold-outline',
			'label' => __('Gold Outline', 'cw-theme'),
		)
	);

}
add_action('init', 'cw_theme_register_block_styles');


/**
 * Add custom body classes
 */
function cw_theme_body_classes($classes)
{
	$classes[] = 'cw-premium-theme';
	return $classes;
}
add_filter('body_class', 'cw_theme_body_classes');


/**
 * Performance: Remove unnecessary WordPress head clutter
 */
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');