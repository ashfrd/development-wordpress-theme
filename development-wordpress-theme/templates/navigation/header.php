<header class="mainHeader" id="header-menu" role="banner">
	<div class="container-fluid">
	<div class="row align-items-center">
		<div class="col-12 mainHeader__inner">
		<nav class="mainHeader__menu text-center text-md-start" id="main-menu" aria-label="Primary">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'mainHeader__menu-flex reset-list',
					'fallback_cb'    => false,
					'walker'         => new DevelopmentTheme_Header_Walker(),
				)
			);
			?>
		</nav>
		<?php $social_links = developmenttheme_get_social_links(); ?>
		<?php if ( $social_links ) : ?>
		<ul class="mainHeader__socials reset-list">
			<?php foreach ( $social_links as $slug => $social ) : ?>
				<?php $icon = get_template_directory() . '/assets/build/vectors/' . $slug . '.svg'; ?>
			<li class="mainHeader__socials-item mainHeader__socials-item--<?php echo esc_attr( $slug ); ?>">
				<a class="mainHeader__socials-link" href="<?php echo esc_url( $social['url'] ); ?>"<?php echo 'email' === $slug ? '' : ' target="_blank" rel="noopener noreferrer"'; ?> aria-label="<?php echo esc_attr( $social['label'] ); ?>">
				<?php if ( file_exists( $icon ) ) : ?>
					<span class="mainHeader__socials-icon" aria-hidden="true"><?php echo file_get_contents( $icon ); // Theme-bundled SVG, not user input. ?></span>
				<?php else : ?>
					<?php echo esc_html( $social['label'] ); ?>
				<?php endif; ?>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
		<button class="mobileHeader__trigger" type="button" aria-controls="main-menu" aria-expanded="false" aria-label="Open menu">
			<span class="mobileHeader__trigger-line"></span>
			<span class="mobileHeader__trigger-line"></span>
			<span class="mobileHeader__trigger-line"></span>
		</button>
		<div class="mobileHeader__overlay" aria-hidden="true"></div>
		</div>
	</div>
	</div>
</header>
