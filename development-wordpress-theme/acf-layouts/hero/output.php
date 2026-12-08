<?php
/**
 * Layout: Hero
 *
 * @package DevelopmentTheme
 */

$layout          = get_sub_field( 'layout' );
$layout          = $layout ? $layout : 'centered_image';
$text            = get_sub_field( 'text' );
$background_type = get_sub_field( 'background_type' );
$image           = get_sub_field( 'image' );
$video           = get_sub_field( 'video' );
$buttons         = get_sub_field( 'buttons' );

$modifier  = 'hero--' . sanitize_html_class( str_replace( '_', '-', $layout ) );
$image_id  = is_array( $image ) ? (int) $image['ID'] : 0;
$video_url = is_array( $video ) ? $video['url'] : '';

$colours = developmenttheme_layout_colour_settings( 'hero', 'cerulean', 'black' );
$classes = array_merge( array( 'hero' ), $colours['classes'] );
$styles  = $colours['styles'];

?>

<section class="<?php echo esc_attr( $modifier ); ?> <?php echo esc_attr( implode( ' ', $classes ) ); ?>
<?php
if ( $video_url ) :
	?>
	hero--has-video<?php endif; ?>"<?php echo developmenttheme_layout_settings_attrs(); ?><?php echo developmenttheme_layout_settings_attrs( $styles ); ?>>

	<?php
	if ( 'centered_bg' === $layout ) :
		?>

		<?php if ( 'particles' === $background_type ) : ?>
			<?php $particles_config = get_theme_file_path( 'acf-layouts/hero/particles.json' ); ?>
			<div class="hero__bg-particles" id="particles-js" data-config="<?php echo esc_url( add_query_arg( 'ver', file_exists( $particles_config ) ? filemtime( $particles_config ) : '1', get_theme_file_uri( 'acf-layouts/hero/particles.json' ) ) ); ?>"></div>
		<?php elseif ( 'video' === $background_type && $video_url ) : ?>
			<div class="hero__bg-video-overlay"></div>
			<video class="hero__bg-video" src="<?php echo esc_url( $video_url ); ?>" autoplay muted loop playsinline></video>
		<?php elseif ( 'image' === $background_type && $image_id ) : ?>
			<?php
			echo wp_get_attachment_image(
				$image_id,
				'full',
				false,
				array(
					'class'   => 'hero__bg',
					'loading' => 'eager',
					'alt'     => '',
				)
			);
			?>
		<?php endif; ?>

		<div class="container hero__inner" data-reveal>
			<div class="row justify-content-center">
				<div class="col-lg-11 hero__content">
					<?php if ( $text ) : ?>
						<div class="hero__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( $buttons ) : ?>
						<div class="hero__buttons d-flex justify-content-center">
							<?php
							while ( have_rows( 'buttons' ) ) :
								the_row();
								?>
								<?php $button = get_sub_field( 'button' ); ?>
								<a href="<?php echo esc_url( $button['url'] ); ?>"
								<?php
								if ( $button['target'] ) :
									?>
									target="<?php echo esc_attr( $button['target'] ); ?>"<?php endif; ?> class="button"><?php echo esc_html( $button['title'] ); ?>
										<?php
										if ( '_blank' === $button['target'] ) :
											?>
									<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><?php endif; ?>
									</a>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

	<?php elseif ( 'text_image' === $layout ) : ?>

		<div class="container hero__inner">
			<div class="row align-items-center">
				<div class="col-lg-6 hero__content">
					<?php if ( $text ) : ?>
						<div class="hero__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( $buttons ) : ?>
					<div class="hero__buttons d-flex justify-content-start">
						<?php
						while ( have_rows( 'buttons' ) ) :
							the_row();
							?>
							<?php $button = get_sub_field( 'button' ); ?>
							<a href="<?php echo esc_url( $button['url'] ); ?>"
							<?php
							if ( $button['target'] ) :
								?>
								target="<?php echo esc_attr( $button['target'] ); ?>"<?php endif; ?> class="button"><?php echo esc_html( $button['title'] ); ?>
									<?php
									if ( '_blank' === $button['target'] ) :
										?>
								<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><?php endif; ?>
								</a>
						<?php endwhile; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="col-lg-6 hero__media-col">
					<div class="hero__media">
					<?php if ( $image_id ) : ?>
						<?php
						echo wp_get_attachment_image(
							$image_id,
							'full',
							false,
							array(
								'class'   => 'hero__image',
								'loading' => 'eager',
							)
						);
						?>
					<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

	<?php else : ?>

		<div class="container hero__inner">
			<div class="row justify-content-center">
				<div class="col-lg-11 hero__content">
					<?php if ( $text ) : ?>
						<div class="hero__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( $buttons ) : ?>
						<div class="hero__buttons">
							<?php foreach ( $buttons as $button ) : ?>
								<a href="<?php echo esc_url( $button['url'] ); ?>" class="btn"><?php echo esc_html( $button['title'] ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( $image_id ) : ?>
				<div class="row justify-content-center">
					<div class="col-lg-10 hero__media">
						<?php
						echo wp_get_attachment_image(
							$image_id,
							'full',
							false,
							array(
								'class'   => 'hero__image',
								'loading' => 'eager',
							)
						);
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>

	<?php endif; ?>

</section>
