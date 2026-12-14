<?php
/**
 * Layout: GSAP Text Reveal
 *
 * @package DevelopmentTheme
 */

$text = get_sub_field( 'text' );
$code = get_sub_field( 'code' );

?>

<section class="gsap-text-reveal"<?php echo developmenttheme_layout_settings_attrs(); ?>>

		<div class="container gsap-text-reveal__inner">
			<div class="row justify-content-center">
				<div class="col-lg-11 gsap-text-reveal__content">
					<?php if ( $text ) : ?>
						<div class="gsap-text-reveal__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>

				</div>
			</div>
			<?php if ( $code ) : ?>
				<div class="row justify-content-center">
					<div class="col-lg-11 gsap-text-reveal__code">
						<pre><code><?php echo esc_html( $code ); ?></code></pre>
					</div>
				</div>
			<?php endif; ?>
		</div>

</section>
