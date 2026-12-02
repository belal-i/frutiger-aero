<?php
/**
 * Frutiger Aero Theme Customizer
 *
 * @package Frutiger_Aero
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function frutiger_aero_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'frutiger_aero_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'frutiger_aero_customize_partial_blogdescription',
			)
		);
	}

	$wp_customize->add_section(
		'frutiger_aero_footer',
		array(
			'title'    => __( 'Footer Settings', 'frutiger-aero' ),
			'priority' => 160,
		)
	);

	$wp_customize->add_setting(
		'frutiger_aero_show_footer_credit',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);

	$wp_customize->add_control(
		'frutiger_aero_show_footer_credit',
		array(
			'label'   => __( 'Show theme credits in footer', 'frutiger-aero' ),
			'section' => 'frutiger_aero_footer',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'frutiger_aero_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function frutiger_aero_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function frutiger_aero_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function frutiger_aero_customize_preview_js() {
	wp_enqueue_script( 'frutiger-aero-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), FRUTIGER_AERO_VERSION, true );
}
add_action( 'customize_preview_init', 'frutiger_aero_customize_preview_js' );
