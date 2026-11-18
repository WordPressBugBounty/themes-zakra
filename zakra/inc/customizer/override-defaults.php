<?php
/**
 * Override default customizer options.
 *
 * @package zakra
 */

/**
 * Override controls.
 */

// Settings.
foreach ( array( 'blogname', 'blogdescription' ) as $zakra_setting_id ) {
	$zakra_setting = $wp_customize->get_setting( $zakra_setting_id );

	if ( $zakra_setting ) {
		$zakra_setting->transport = 'postMessage';
	}
}

if ( get_theme_mod( 'zakra_enable_builder', false ) || zakra_maybe_enable_builder() ) {
	$zakra_control_overrides = array(
		'blogname'        => array(
			'section'  => 'zakra_header_builder_logo',
			'priority' => 4,
		),
		'blogdescription' => array(
			'section'  => 'zakra_header_builder_logo',
			'priority' => 5,
		),
		'site_icon'       => array( 'priority' => 6 ),
	);
} else {
	$zakra_control_overrides = array(
		'site_icon'       => array( 'priority' => 5 ),
		'blogname'        => array( 'priority' => 6 ),
		'blogdescription' => array( 'priority' => 7 ),
	);
}


$wp_customize->remove_control( 'display_header_text' );
$wp_customize->remove_control( 'display_header_text' );
$wp_customize->remove_control( 'header_textcolor' );
$wp_customize->remove_control( 'background_attachment' );
$wp_customize->remove_control( 'background_repeat' );
$wp_customize->remove_control( 'background_size' );
$wp_customize->remove_control( 'background_position' );
$wp_customize->remove_control( 'background_preset' );
$wp_customize->remove_control( 'background_image' );
$wp_customize->remove_control( 'background_color' );

if ( isset( $wp_customize->selective_refresh ) ) {
	$wp_customize->selective_refresh->add_partial(
		'blogname',
		array(
			'selector'        => '.site-title a',
			'render_callback' => 'Zakra_Customizer_Partials::customize_partial_blogname',
		)
	);

	$wp_customize->selective_refresh->add_partial(
		'blogdescription',
		array(
			'selector'        => '.site-description',
			'render_callback' => 'Zakra_Customizer_Partials::customize_partial_blogdescription',
		)
	);

	$wp_customize->selective_refresh->add_partial(
		'document_title',
		array(
			'selector'        => 'head > title',
			'settings'        => array( 'blogname', 'blogdescription' ),
			'render_callback' => 'wp_get_document_title',
		)
	);
}

// Header Media.
$zakra_control_overrides['header_image']          = array( 'priority' => 6 );
$zakra_control_overrides['header_video']          = array( 'priority' => 7 );
$zakra_control_overrides['external_header_video'] = array( 'label' => esc_html__( 'Header Video URL', 'zakra' ) );

foreach ( $zakra_control_overrides as $zakra_control_id => $zakra_control_props ) {
	$zakra_control = $wp_customize->get_control( $zakra_control_id );

	if ( ! $zakra_control ) {
		continue;
	}

	foreach ( $zakra_control_props as $zakra_prop => $zakra_value ) {
		$zakra_control->$zakra_prop = $zakra_value;
	}
}

// Modify WooCommerce default section priorities.
if ( class_exists( 'WooCommerce' ) ) {
	$woocommerce_panel = $wp_customize->get_panel( 'woocommerce' );

	// Absent during Live Preview of an inactive theme — WooCommerce's own
	// customize_register callback hasn't registered it in that context yet.
	if ( $woocommerce_panel ) {
		$woocommerce_panel->priority = 36;
	}
}
