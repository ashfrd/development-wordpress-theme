<?php
/**
 * Layout: Card Grid
 *
 * @package DevelopmentTheme
 */

$text    = get_sub_field( 'text' );
$colours = developmenttheme_layout_colour_settings( 'technologies', 'cerulean', 'black' );
$classes = array_merge( array( 'technologies' ), $colours['classes'] );
$styles  = $colours['styles'];
?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo developmenttheme_layout_settings_attrs( $styles ); ?>>
	<div class="container technologies__inner" data-reveal>
		<div class="row justify-content-center">
			<div class="col-12 technologies__content">
				<?php if ( $text ) : ?>
					<div class="technologies__text"><?php echo wp_kses_post( $text ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<div class="row justify-content-center">
			<div class="col-12 technologies__cards">
					<div class="technologies__cards-grid">

					<?php
					while ( have_rows( 'technology' ) ) :
						the_row();
						?>
						<?php
							$text = get_sub_field( 'name' );
						?>
						<div class="technologies__pill">
							<?php if ( $text ) : ?>
								<div class="technologies__pill-text"><?php echo wp_kses_post( $text ); ?></div>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
					</div>
			</div>
		</div>
	</div>
</section>
