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
 * Sanitize the email social field; accepts a plain address or a mailto: link.
 *
 * @param string $value Raw field value.
 * @return string Sanitized email address, or empty string if invalid.
 */
function developmenttheme_sanitize_email_field( $value ) {
	$value = preg_replace( '/^mailto:/i', '', trim( (string) $value ) );

	return sanitize_email( $value );
}

/**
 * Saved social URLs keyed by network slug; unset networks are omitted.
 * The email network is returned as a mailto: link.
 */
function developmenttheme_get_social_links() {
	$links = array();

	foreach ( developmenttheme_social_networks() as $slug => $label ) {
		$value = get_theme_mod( 'social_' . $slug );

		if ( ! $value ) {
			continue;
		}

		if ( 'email' === $slug ) {
			$email = developmenttheme_sanitize_email_field( $value );

			if ( ! $email ) {
				continue;
			}

			$url = 'mailto:' . $email;
		} else {
			$url = esc_url( $value );
		}

		$links[ $slug ] = array(
			'label' => $label,
			'url'   => $url,
		);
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
			$is_email = 'email' === $slug;

			$wp_customize->add_setting(
				'social_' . $slug,
				array(
					'default'           => '',
					'sanitize_callback' => $is_email ? 'developmenttheme_sanitize_email_field' : 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				'social_' . $slug,
				array(
					'label'       => $label,
					'section'     => 'developmenttheme_socials',
					'type'        => $is_email ? 'email' : 'url',
					'input_attrs' => array( 'placeholder' => $is_email ? 'name@example.com' : 'https://' ),
				)
			);
		}
	}
);
