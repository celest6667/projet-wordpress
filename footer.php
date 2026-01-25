<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package projet_wordpress
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="footer-content">
			<div class="footer-wrapper">
				<!-- Section Logo et Description -->
				<div class="footer-section footer-brand">
					<div class="footer-logo">
						<img src="<?php echo get_template_directory_uri(); ?>/images/Capture%20d%E2%80%99%C3%A9cran%202026-01-25%20%C3%A0%2011.59.57.png" alt="InstantFoot Logo" class="footer-logo-img">
					</div>
					<p class="footer-description">
						La plus grande compétition de football au monde se déroule aux États-Unis, au Canada et au Mexique.
					</p>
					<div class="footer-countries">
						<span class="footer-flag">🇺🇸</span>
						<span class="footer-flag">🇨🇦</span>
						<span class="footer-flag">🇲🇽</span>
					</div>
				</div>

				<!-- Section Navigation -->
				<div class="footer-section footer-nav">
					<h4 class="footer-section-title">Navigation</h4>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#equipes' ) ); ?>">Équipes</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#joueurs' ) ); ?>">Joueurs</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#stades' ) ); ?>">Stades</a></li>
					</ul>
				</div>

				<!-- Section Dates Importantes -->
				<div class="footer-section footer-dates">
					<h4 class="footer-section-title">Dates Importantes</h4>
					<div class="footer-event">
						<span class="event-label">Coup d'envoi</span>
						<span class="event-date">11 Juin 2026</span>
					</div>
					<div class="footer-event">
						<span class="event-label">Finale</span>
						<span class="event-date">19 Juillet 2026</span>
					</div>
					<div class="footer-event">
						<span class="event-label">Équipes</span>
						<span class="event-date">48 Nations</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Bottom Bar -->
		<div class="footer-bottom">
			<div class="footer-bottom-wrapper">
				<p class="footer-copyright">
					© <?php echo date('Y'); ?> FIFA World Cup 2026. Tous droits réservés.
				</p>
				<div class="footer-bottom-links">
					<a href="#">Mentions légales</a>
					<span class="separator">•</span>
					<a href="#">Politique de confidentialité</a>
					<span class="separator">•</span>
					<a href="#">Conditions d'utilisation</a>
				</div>
			</div>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
