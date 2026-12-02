<?php
/**
 * Layout: CTA Banner
 *
 * @package DevelopmentTheme
 */

$image    = get_sub_field( 'image' );
$text     = get_sub_field( 'text' );
$button   = get_sub_field( 'button' );
$image_id = is_array( $image ) ? (int) $image['ID'] : 0;

$colours = developmenttheme_layout_colour_settings( 'cta-banner', 'cerulean', 'black' );
$classes = array_merge( array( 'cta-banner' ), $colours['classes'] );
$styles  = $colours['styles'];
?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo developmenttheme_layout_settings_attrs( $styles ); ?>>
	<div class="container cta-banner__inner">
		<div class="row justify-content-center">
			<div class="col-12 cta-banner__content" data-reveal>
				<div class="cta-banner__box">
					<?php if ( $image_id ) : ?>
						<div class="cta-banner__icon">
							<?php
							echo wp_get_attachment_image(
								$image_id,
								'full',
								false,
								array(
									'class'   => 'cta-banner__image',
									'loading' => 'lazy',
								)
							);
							?>
						</div>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<div class="cta-banner__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $button['url'] ) ) : ?>
						<div class="cta-banner__button">
							<a class="button button--accent" href="<?php echo esc_url( $button['url'] ); ?>"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $button['title'] ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
