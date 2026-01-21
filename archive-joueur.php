<?php
/**
 * The template for displaying archive for joueur post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package projet_wordpress
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<h1 class="page-title">Joueurs phares à suivre</h1>
			</header>

			<div class="joueurs-grid">

				<?php
				while ( have_posts() ) :
					the_post();
					?>

					<article id="post-<?php the_ID(); ?>" <?php post_class('joueur-card'); ?>>

						<a href="<?php the_permalink(); ?>" class="joueur-card-link">

							<?php
							// Photo du joueur
							$image = get_field('photo');
							if ( !empty($image) ) : ?>
								<div class="joueur-photo">
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								</div>
							<?php endif; ?>

							<div class="joueur-info">
								<h2 class="joueur-nom"><?php the_title(); ?></h2>

								<?php
								// Pays
								$terms = get_the_terms(get_the_ID(), 'pays');
								if ( $terms && !is_wp_error($terms) ) {
									$pays = $terms[0];
									echo '<p class="joueur-pays">' . esc_html($pays->name) . '</p>';
								}
								?>

								<?php
								// Poste
								$poste = get_field('poste');
								if ( $poste ) {
									echo '<p class="joueur-poste">' . esc_html($poste) . '</p>';
								}
								?>
							</div>

						</a>

					</article>

				<?php endwhile; ?>

			</div>

			<?php
			the_posts_navigation();

		else :

			?>
			<p>Aucun joueur trouvé.</p>
			<?php

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
