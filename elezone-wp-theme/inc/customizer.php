<?php
/**
 * Customizer settings for contact info and social links.
 *
 * @package Elezone
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panel, section and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function elezone_customize_register( $wp_customize ) {

	/* Logo section ---------------------------------------------------------- */

	$wp_customize->add_section( 'elezone_logo', array(
		'title'       => __( 'Elezone - Logo', 'elezone' ),
		'description' => __( 'Upload different logos for the header and footer. Leave fields empty to fall back to Site Identity, then to the bundled Logo.png.', 'elezone' ),
		'priority'    => 25,
	) );

	$wp_customize->add_setting( 'elezone_logo_header', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_logo_header',
		array(
			'label'       => __( 'Header Logo', 'elezone' ),
			'description' => __( 'Falls back to Site Identity → Logo, then to Img/Logo.png.', 'elezone' ),
			'section'     => 'elezone_logo',
		)
	) );

	$wp_customize->add_setting( 'elezone_logo_width', array(
		'default'           => 120,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_logo_width', array(
		'label'       => __( 'Header Logo Width (px)', 'elezone' ),
		'section'     => 'elezone_logo',
		'type'        => 'range',
		'input_attrs' => array( 'min' => 40, 'max' => 320, 'step' => 5 ),
	) );

	$wp_customize->add_setting( 'elezone_logo_position', array(
		'default'           => 'start',
		'sanitize_callback' => 'sanitize_key',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_logo_position', array(
		'label'       => __( 'Header Logo Position', 'elezone' ),
		'section'     => 'elezone_logo',
		'type'        => 'radio',
		'choices'     => array(
			'start'  => __( 'Start (right in RTL)', 'elezone' ),
			'center' => __( 'Center', 'elezone' ),
			'end'    => __( 'End (left in RTL)', 'elezone' ),
		),
	) );

	$wp_customize->add_setting( 'elezone_logo_footer', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_logo_footer',
		array(
			'label'       => __( 'Footer Logo', 'elezone' ),
			'description' => __( 'Leave empty to reuse the Header Logo.', 'elezone' ),
			'section'     => 'elezone_logo',
		)
	) );

	$wp_customize->add_setting( 'elezone_logo_width_footer', array(
		'default'           => 150,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_logo_width_footer', array(
		'label'       => __( 'Footer Logo Width (px)', 'elezone' ),
		'section'     => 'elezone_logo',
		'type'        => 'range',
		'input_attrs' => array( 'min' => 40, 'max' => 400, 'step' => 5 ),
	) );

	/* Contact & Social section --------------------------------------------- */

	$wp_customize->add_section( 'elezone_contact', array(
		'title'    => __( 'Elezone - Contact & Social', 'elezone' ),
		'priority' => 30,
	) );

	$fields = array(
		'phone'             => array( 'label' => __( 'Phone number', 'elezone' ), 'type' => 'text' ),
		'mobile'            => array( 'label' => __( 'Mobile number', 'elezone' ), 'type' => 'text' ),
		'email'             => array( 'label' => __( 'Email', 'elezone' ), 'type' => 'text' ),
		'address'           => array( 'label' => __( 'Address', 'elezone' ), 'type' => 'textarea' ),
		'business_hours'    => array( 'label' => __( 'Business hours', 'elezone' ), 'type' => 'textarea' ),
		'map_embed'         => array( 'label' => __( 'Google Maps embed URL', 'elezone' ), 'type' => 'url' ),
		'cta_text'          => array( 'label' => __( 'CTA banner text', 'elezone' ), 'type' => 'textarea' ),
		'cta_phone'         => array( 'label' => __( 'CTA phone', 'elezone' ), 'type' => 'text' ),
		'intro_title'       => array( 'label' => __( 'Intro band title', 'elezone' ), 'type' => 'text' ),
		'intro_text'        => array( 'label' => __( 'Intro band text', 'elezone' ), 'type' => 'textarea' ),
		'social_whatsapp'   => array( 'label' => __( 'WhatsApp URL', 'elezone' ), 'type' => 'url' ),
		'social_telegram'   => array( 'label' => __( 'Telegram URL', 'elezone' ), 'type' => 'url' ),
		'social_instagram'  => array( 'label' => __( 'Instagram URL', 'elezone' ), 'type' => 'url' ),
		'social_facebook'   => array( 'label' => __( 'Facebook URL', 'elezone' ), 'type' => 'url' ),
		'cf7_form_id'       => array( 'label' => __( 'Contact Form 7 — paste Shortcode, Hash, or ID (empty = auto-detect)', 'elezone' ), 'type' => 'text' ),
	);

	foreach ( $fields as $key => $field ) {
		if ( 'url' === $field['type'] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'textarea' === $field['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'email' === $key ) {
			$sanitize = 'sanitize_email';
		} else {
			$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting( 'elezone_' . $key, array(
			'default'           => elezone_defaults()[ $key ] ?? '',
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );

		$wp_customize->add_control( 'elezone_' . $key, array(
			'label'   => $field['label'],
			'section' => 'elezone_contact',
			'type'    => $field['type'],
		) );
	}
	/* About section -------------------------------------------------------- */

	$wp_customize->add_section( 'elezone_about', array(
		'title'    => __( 'Elezone - About', 'elezone' ),
		'priority' => 35,
	) );

	$about_fields = array(
		'about_goals_tagline'      => array( 'label' => __( 'Goals — tagline', 'elezone' ), 'type' => 'text' ),
		'about_goals_title'        => array( 'label' => __( 'Goals — title', 'elezone' ), 'type' => 'text' ),
		'about_goals_items'        => array( 'label' => __( 'Goals — items (one per line)', 'elezone' ), 'type' => 'textarea' ),
		'about_manager_tagline'    => array( 'label' => __( 'Manager — tagline', 'elezone' ), 'type' => 'text' ),
		'about_manager_name'       => array( 'label' => __( 'Manager — full name', 'elezone' ), 'type' => 'text' ),
		'about_manager_position'   => array( 'label' => __( 'Manager — position', 'elezone' ), 'type' => 'text' ),
		'about_manager_experience' => array( 'label' => __( 'Manager — years of experience', 'elezone' ), 'type' => 'text' ),
		'about_manager_education'  => array( 'label' => __( 'Manager — education', 'elezone' ), 'type' => 'text' ),
		'about_stats_items'        => array( 'label' => __( 'Stats — items (format: number|label, one per line)', 'elezone' ), 'type' => 'textarea' ),
		'about_awards_tagline'     => array( 'label' => __( 'Awards — tagline', 'elezone' ), 'type' => 'text' ),
		'about_awards_title'       => array( 'label' => __( 'Awards — title', 'elezone' ), 'type' => 'text' ),
		'about_awards_text'        => array( 'label' => __( 'Awards — text', 'elezone' ), 'type' => 'textarea' ),
	);

	foreach ( $about_fields as $key => $field ) {
		$sanitize = 'textarea' === $field['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field';

		$wp_customize->add_setting( 'elezone_' . $key, array(
			'default'           => elezone_defaults()[ $key ] ?? '',
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );

		$wp_customize->add_control( 'elezone_' . $key, array(
			'label'   => $field['label'],
			'section' => 'elezone_about',
			'type'    => $field['type'],
		) );
	}

	/* Image controls for About -------------------------------------------- */

	$wp_customize->add_setting( 'elezone_about_manager_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_about_manager_image',
		array(
			'label'       => __( 'Manager — photo', 'elezone' ),
			'description' => __( 'Leave empty to use the bundled image12.jpeg.', 'elezone' ),
			'section'     => 'elezone_about',
		)
	) );

	$wp_customize->add_setting( 'elezone_about_awards_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_about_awards_image',
		array(
			'label'       => __( 'Awards — image', 'elezone' ),
			'description' => __( 'Leave empty to use the bundled tandis.png.', 'elezone' ),
			'section'     => 'elezone_about',
		)
	) );

	/* Blog section -------------------------------------------------------- */

	$wp_customize->add_section( 'elezone_blog', array(
		'title'    => __( 'Elezone - Blog', 'elezone' ),
		'priority' => 40,
	) );

	$blog_fields = array(
		'blog_page_banner_title'   => __( 'Blog Grid — banner title', 'elezone' ),
		'blog_page_tagline'        => __( 'Blog Grid — tagline', 'elezone' ),
		'blog_page_title'          => __( 'Blog Grid — section title', 'elezone' ),
		'single_page_banner_title' => __( 'Single Post — banner title', 'elezone' ),
	);

	foreach ( $blog_fields as $key => $label ) {
		$wp_customize->add_setting( 'elezone_' . $key, array(
			'default'           => elezone_defaults()[ $key ] ?? '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );

		$wp_customize->add_control( 'elezone_' . $key, array(
			'label'   => $label,
			'section' => 'elezone_blog',
			'type'    => 'text',
		) );
	}

	$wp_customize->add_setting( 'elezone_blog_sidebar_ad_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_blog_sidebar_ad_image',
		array(
			'label'       => __( 'Sidebar — ad image', 'elezone' ),
			'description' => __( 'Leave empty to use the bundled Ads.gif.', 'elezone' ),
			'section'     => 'elezone_blog',
		)
	) );

	/* Services section ----------------------------------------------------- */

	$wp_customize->add_section( 'elezone_services', array(
		'title'    => __( 'Elezone - Services', 'elezone' ),
		'priority' => 42,
	) );

	$wp_customize->add_setting( 'elezone_home_services_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'elezone_home_services_image',
		array(
			'label'       => __( 'Services — side image', 'elezone' ),
			'description' => __( 'Leave empty to use the bundled service.png.', 'elezone' ),
			'section'     => 'elezone_services',
		)
	) );

	/* Homepage Selected Products layout ------------------------------------ */

	$wp_customize->add_section( 'elezone_home_products_section', array(
		'title'    => __( 'Elezone - Selected Products', 'elezone' ),
		'priority' => 45,
	) );

	$wp_customize->add_setting( 'elezone_home_products_layout', array(
		'default'           => elezone_defaults()['home_products_layout'] ?? 'grid',
		'sanitize_callback' => function ( $val ) {
			return in_array( $val, array( 'grid', 'carousel' ), true ) ? $val : 'grid';
		},
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( 'elezone_home_products_layout', array(
		'label'   => __( 'Homepage Selected Products Layout', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'radio',
		'choices' => array(
			'grid'     => __( 'Grid (Shop Layout)', 'elezone' ),
			'carousel' => __( 'Carousel (Owl Carousel)', 'elezone' ),
		),
	) );

	$wp_customize->add_setting( 'elezone_home_products_autoplay', array(
		'default'           => (bool) ( elezone_defaults()['home_products_autoplay'] ?? 0 ),
		'sanitize_callback' => 'rest_sanitize_boolean',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_autoplay', array(
		'label'   => __( 'Carousel Autoplay', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'elezone_home_products_autoplay_speed', array(
		'default'           => elezone_defaults()['home_products_autoplay_speed'] ?? 4000,
		'sanitize_callback' => function ( $val ) {
			$n = absint( $val );
			return $n >= 1000 ? min( $n, 20000 ) : 4000;
		},
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_autoplay_speed', array(
		'label'       => __( 'Carousel Autoplay Interval (ms)', 'elezone' ),
		'section'     => 'elezone_home_products_section',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 1000, 'max' => 20000, 'step' => 500 ),
	) );

	$wp_customize->add_setting( 'elezone_home_products_cols_desktop', array(
		'default'           => elezone_defaults()['home_products_cols_desktop'] ?? 4,
		'sanitize_callback' => function ( $val ) {
			$n = absint( $val );
			return in_array( $n, array( 2, 3, 4, 5, 6 ), true ) ? $n : 4;
		},
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_cols_desktop', array(
		'label'   => __( 'Items on Desktop (≥ 1200px)', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'select',
		'choices' => array(
			2 => '2',
			3 => '3',
			4 => '4',
			5 => '5',
			6 => '6',
		),
	) );

	$wp_customize->add_setting( 'elezone_home_products_cols_tablet', array(
		'default'           => elezone_defaults()['home_products_cols_tablet'] ?? 2,
		'sanitize_callback' => function ( $val ) {
			$n = absint( $val );
			return in_array( $n, array( 1, 2, 3, 4 ), true ) ? $n : 2;
		},
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_cols_tablet', array(
		'label'   => __( 'Items on Tablet (576px–1199px)', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'select',
		'choices' => array(
			1 => '1',
			2 => '2',
			3 => '3',
			4 => '4',
		),
	) );

	$wp_customize->add_setting( 'elezone_home_products_cols_mobile', array(
		'default'           => elezone_defaults()['home_products_cols_mobile'] ?? 1,
		'sanitize_callback' => function ( $val ) {
			$n = absint( $val );
			return in_array( $n, array( 1, 2 ), true ) ? $n : 1;
		},
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_cols_mobile', array(
		'label'   => __( 'Items on Mobile (< 576px)', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'select',
		'choices' => array(
			1 => '1',
			2 => '2',
		),
	) );

	$wp_customize->add_setting( 'elezone_home_products_nav', array(
		'default'           => (bool) ( elezone_defaults()['home_products_nav'] ?? 1 ),
		'sanitize_callback' => 'rest_sanitize_boolean',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_nav', array(
		'label'   => __( 'Show Carousel Navigation Arrows', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'elezone_home_products_dots', array(
		'default'           => (bool) ( elezone_defaults()['home_products_dots'] ?? 0 ),
		'sanitize_callback' => 'rest_sanitize_boolean',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'elezone_home_products_dots', array(
		'label'   => __( 'Show Carousel Pagination Dots', 'elezone' ),
		'section' => 'elezone_home_products_section',
		'type'    => 'checkbox',
	) );
}
add_action( 'customize_register', 'elezone_customize_register' );
