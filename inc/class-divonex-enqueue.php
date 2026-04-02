<?php
/**
 * Asset Enqueueing Class
 *
 * @package Divonex
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Divonex_Enqueue
 */
final class Divonex_Enqueue {

	/**
	 * Single shared instance of this class.
	 *
	 * @var Divonex_Enqueue|null
	 */
	private static $instance = null;

	/**
	 * Private constructor — obtain the instance via get_instance().
	 */
	private function __construct() {
		add_action( 'after_setup_theme', array( $this, 'theme_setup' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_block_assets' ) );
	}

	/**
	 * Return (or lazily create) the single shared instance.
	 *
	 * @return static
	 */
	public static function get_instance() {
		if ( null === static::$instance ) {
			static::$instance = new static();
		}

		return static::$instance;
	}

	/** Cloning is forbidden on a singleton. */
	private function __clone() {}

	/**
	 * Theme setup for editor styles.
	 */
	public function theme_setup(): void {
		// Enable editor-styles support.
		add_theme_support( 'editor-styles' );

		// Enqueue the block styles into the editor iframe.
		add_editor_style( 'assets/css/blocks.css' );
	}

	/**
	 * Enqueue front-end styles.
	 */
	public function enqueue_styles(): void {
		wp_enqueue_style(
			'divonex-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}

	/**
	 * Enqueue block assets for both editor and front end.
	 */
	public function enqueue_block_assets(): void {
		if ( file_exists( get_template_directory() . '/assets/css/blocks.css' ) ) {
			wp_enqueue_style(
				'divonex-blocks',
				get_template_directory_uri() . '/assets/css/blocks.css',
				array(),
				wp_get_theme()->get( 'Version' )
			);
		}
	}
}

// Initialize the class
Divonex_Enqueue::get_instance();
