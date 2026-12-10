<?php
/**
 * Layout: Card Grid
 *
 * @package DevelopmentTheme
 */

$text    = get_sub_field( 'text' );
$colours = developmenttheme_layout_colour_settings( 'card-grid', 'cerulean', 'black' );
$classes = array_merge( array( 'card-grid' ), $colours['classes'] );
$styles  = $colours['styles'];
?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo developmenttheme_layout_settings_attrs( $styles ); ?>>
	<div class="container card-grid__inner" data-reveal>
		<div class="row justify-content-center">
			<div class="col-lg-9 card-grid__content">
				<?php if ( $text ) : ?>
					<div class="card-grid__text"><?php echo wp_kses_post( $text ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<div class="row justify-content-center">
			<div class="col-12 card-grid__cards">
					<div class="cards-grid">

					<?php
					while ( have_rows( 'card' ) ) :
						the_row();
						?>
						<?php
							$icon       = get_sub_field( 'image' );
							$text       = get_sub_field( 'text' );
							$button     = get_sub_field( 'button' );
							$card_style = get_sub_field( 'card_style' );

							$link_label = '';
						if ( $button ) {
							$link_label = ! empty( $button['title'] ) ? $button['title'] : trim( wp_strip_all_tags( (string) $text ) );
						}
						?>
						<article class="card <?php echo esc_attr( $card_style ); ?>
						<?php
						if ( $button ) :
							?>
							card--tilt<?php endif; ?>">
							<?php if ( $button ) : ?>
								<a href="<?php echo esc_url( $button['url'] ); ?>" class="card__link"<?php echo $link_label ? ' aria-label="' . esc_attr( $link_label ) . '"' : ''; ?>></a>
							<?php endif; ?>
							<?php if ( $icon['url'] ) : ?>
							<div class="card__icon">
								<?php if ( $icon['mime_type'] === 'image/svg+xml' ) : ?>
									<?php echo file_get_contents( $icon['url'] ); ?>
								<?php else : ?>
									<?php
									echo wp_get_attachment_image(
										$icon['ID'],
										'full',
										false,
										array(
											'class'   => 'card__icon-image',
											'loading' => 'lazy',
										)
									);
									?>
								<?php endif; ?>
							</div>
							<?php endif; ?>
							<div class="card__content">
								<?php if ( $text ) : ?>
									<?php echo wp_kses_post( $text ); ?>
								<?php endif; ?>
							</div>
							<div class="card__button">
								<?php if ( $button ) : ?>
									<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
					</div>
			</div>
		</div>
	</div>
</section>
