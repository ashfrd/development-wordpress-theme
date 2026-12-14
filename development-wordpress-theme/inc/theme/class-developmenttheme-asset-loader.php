<?php
/**
 * Front-end asset loading for the theme.
 *
 * @package DevelopmentTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads front-end stylesheets and scripts for the theme.
 */
class DevelopmentTheme_Asset_Loader {

	/**
	 * Registers front-end asset loading hooks.
	 */
	public function __construct() {
		add_action(
			'wp_enqueue_scripts',
			array( $this, 'enqueue_assets' )
		);
		add_filter(
			'wp_resource_hints',
			array( $this, 'add_font_preconnects' ),
			10,
			2
		);
		add_filter(
			'style_loader_tag',
			array( $this, 'defer_fontawesome_styles' ),
			10,
			2
		);
	}

	/**
	 * Load Font Awesome stylesheets without blocking the initial render.
	 *
	 * @param string $tag    The link tag HTML.
	 * @param string $handle The stylesheet handle.
	 * @return string
	 */
	public function defer_fontawesome_styles( $tag, $handle ) {
		if ( 0 !== strpos( $handle, 'developmenttheme-fa-' ) || is_admin() ) {
			return $tag;
		}

		$deferred = preg_replace(
			"/media=(['\"])all\\1/",
			"media=\"print\" onload=\"this.media='all'\"",
			$tag,
			1,
			$count
		);

		if ( ! $count ) {
			return $tag;
		}

		return $deferred . '<noscript>' . $tag . '</noscript>';
	}

	/**
	 * Preconnect to the Google Fonts origins.
	 *
	 * @param array  $urls          URLs for the resource hint type.
	 * @param string $relation_type Hint type (e.g. preconnect).
	 * @return array
	 */
	public function add_font_preconnects( $urls, $relation_type ) {
		if ( 'preconnect' === $relation_type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}

		return $urls;
	}

	/**
	 * Enqueue Font Awesome styles.
	 *
	 * @return array Enqueued stylesheet handles.
	 */
	private function enqueue_fontawesome() {
		$styles = array(
			'fontawesome',
			'solid',
			'brands',
		);

		$dependencies = array();
		$base_path    = 'assets/build/vendor/fontawesome/css/';

		// Core stylesheet is required by the icon styles.
		$core_file = $base_path . 'fontawesome.min.css';

		if ( ! file_exists( get_theme_file_path( $core_file ) ) ) {
			return $dependencies;
		}

		foreach ( $styles as $style ) {
			$file = $base_path . $style . '.min.css';
			$path = get_theme_file_path( $file );

			if ( ! file_exists( $path ) ) {
				continue;
			}

			$handle = 'developmenttheme-fa-' . $style;

			$style_dependencies = 'fontawesome' === $style
				? array()
				: array( 'developmenttheme-fa-fontawesome' );

			wp_enqueue_style(
				$handle,
				get_theme_file_uri( $file ),
				$style_dependencies,
				(string) filemtime( $path )
			);

			$dependencies[] = $handle;
		}

		return $dependencies;
	}

	/**
	 * Enqueues front-end stylesheets and scripts.
	 */
	public function enqueue_assets() {

		wp_enqueue_style(
			'developmenttheme-google-fonts',
			'https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap',
			array(),
			null
		);

		$css_dependencies = $this->enqueue_fontawesome();

		$css_file = 'assets/build/css/theme.min.css';
		$css_path = get_theme_file_path( $css_file );

		if ( file_exists( $css_path ) ) {
			wp_enqueue_style(
				'developmenttheme-style',
				get_theme_file_uri( $css_file ),
				$css_dependencies,
				(string) filemtime( $css_path )
			);
		}

		$js_dependencies = array();
		$particles_file  = 'assets/build/vendor/particles/particles.min.js';
		$particles_path  = get_theme_file_path( $particles_file );

		if ( file_exists( $particles_path ) ) {
			wp_register_script(
				'developmenttheme-particles',
				get_theme_file_uri( $particles_file ),
				array(),
				(string) filemtime( $particles_path ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);

			$js_dependencies[] = 'developmenttheme-particles';
		}

		// GSAP is only needed by the Code Experiment GSAP template.
		if ( is_page_template( 'template-code-exp-gsap.php' ) ) {
			$gsap_file = 'assets/build/vendor/gsap/gsap.min.js';
			$gsap_path = get_theme_file_path( $gsap_file );

			$scrolltrigger_file = 'assets/build/vendor/gsap/ScrollTrigger.min.js';
			$scrolltrigger_path = get_theme_file_path( $scrolltrigger_file );

			$splittext_file = 'assets/build/vendor/gsap/SplitText.min.js';
			$splittext_path = get_theme_file_path( $splittext_file );

			if ( file_exists( $gsap_path ) && file_exists( $scrolltrigger_path ) && file_exists( $splittext_path ) ) {
				wp_register_script(
					'developmenttheme-gsap',
					get_theme_file_uri( $gsap_file ),
					array(),
					(string) filemtime( $gsap_path ),
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);

				wp_register_script(
					'developmenttheme-scrolltrigger',
					get_theme_file_uri( $scrolltrigger_file ),
					array( 'developmenttheme-gsap' ),
					(string) filemtime( $scrolltrigger_path ),
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);

				wp_register_script(
					'developmenttheme-splittext',
					get_theme_file_uri( $splittext_file ),
					array( 'developmenttheme-gsap' ),
					(string) filemtime( $splittext_path ),
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);

				// Registered scripts only load when something depends on them.
				$js_dependencies[] = 'developmenttheme-scrolltrigger';
				$js_dependencies[] = 'developmenttheme-splittext';
			}
		}

		$js_file = 'assets/build/js/theme.min.js';
		$js_path = get_theme_file_path( $js_file );

		if ( file_exists( $js_path ) ) {
			wp_enqueue_script(
				'developmenttheme-script',
				get_theme_file_uri( $js_file ),
				$js_dependencies,
				(string) filemtime( $js_path ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
}

new DevelopmentTheme_Asset_Loader();
