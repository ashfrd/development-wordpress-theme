<?php
/**
 * Footer navigation template.
 *
 * @package DevelopmentTheme
 */

?>
<footer class="footer" id="footer-menu" role="contentinfo" aria-label="Footer">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-12 footer__inner">
				<nav class="footer__menu text-center text-md-start" id="main-menu" aria-label="Primary">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_class'     => 'footer__menu-flex reset-list',
							'fallback_cb'    => false,
							'walker'         => new DevelopmentTheme_Footer_Walker(),
						)
					);
					?>
				</nav>
			</div>
		</div>
	</div>
</footer>
