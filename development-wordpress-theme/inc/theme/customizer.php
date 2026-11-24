<?php
/**
 * Customizer: social links section.
 * The site logo uses core's Site Identity control (custom-logo theme support).
 */
function developmenttheme_social_networks() {
	return array(
		'linkedin' => __( 'LinkedIn', 'developmenttheme' ),
		'github'   => __( 'GitHub', 'developmenttheme' ),
		'email'    => __( 'Email', 'developmenttheme' ),
	);
}

/**
 * Saved social URLs keyed by network slug; unset networks are omitted.
 */
function developmenttheme_get_social_links() {
	$links = array();

	foreach ( developmenttheme_social_networks() as $slug => $label ) {
		$url = get_theme_mod( 'social_' . $slug );

		if ( $url ) {
			$links[ $slug ] = array(
				'label' => $label,
				'url'   => esc_url( $url ),
			);
		}
	}

	return $links;
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'developmenttheme_socials',
			array(
				'title'    => __( 'Socials', 'developmenttheme' ),
				'priority' => 30,
			)
		);

		foreach ( developmenttheme_social_networks() as $slug => $label ) {
			$wp_customize->add_setting(
				'social_' . $slug,
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				'social_' . $slug,
				array(
					'label'       => $label,
					'section'     => 'developmenttheme_socials',
					'type'        => 'url',
					'input_attrs' => array( 'placeholder' => 'https://' ),
				)
			);
		}
	}
);
