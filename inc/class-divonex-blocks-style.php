<?php
/**
 * Register Blocks Styles
 *
 * @package Divonex
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Divonex_Blocks_Style
 */
final class Divonex_Blocks_Style {

	/**
	 * Single shared instance of this class.
	 *
	 * @var Divonex_Blocks_Style|null
	 */
	private static $instance = null;

	/**
	 * Private constructor — obtain the instance via get_instance().
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'register_block_styles' ) );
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
	 * Register all theme block styles.
	 *
	 * @return void
	 */
	public function register_block_styles(): void {
		
        // Paragraph: Custom Text
		register_block_style( 
            'core/paragraph', 
            array(
                'name' => 'custom-text',
                'label' => esc_html__( 'Custom Text', 'divonex' )
            ) 
        );

		// Button: Linked
		register_block_style( 
            'core/button', 
            array(
                'name'         => 'linked',
                'label'        => esc_html__( 'Linked', 'divonex' ),
            ) 
        );

        // List: Checkmark
        register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => esc_html__( 'Checkmark', 'divonex' ),
			)
		);


        // Group: Dotted Pattern
        register_block_style(
            'core/group',
            array(
                'name'  => 'dotted-pattern',
                'label' => esc_html__( 'Dotted Pattern', 'divonex' ),
            )
        );


        // Image: Rounded
        register_block_style(
            'core/image',
            array(
                'name'  => 'divonex-rounded',
                'label' => esc_html__( 'Rounded corners', 'divonex' ),
            )
        );
	}
}

// Initialize the class
Divonex_Blocks_Style::get_instance();
