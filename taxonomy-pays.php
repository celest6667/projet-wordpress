<?php
/**
 * The template for displaying taxonomy pays
 *
 * @package projet_wordpress
 */

get_header();

$term = get_queried_object();
$drapeau = get_field('drapeau', 'pays_' . $term->term_id);
$rang_fifa = get_field('rang_fifa', 'pays_' . $term->term_id);
$titres_mondiaux = get_field('titres_mondiaux', 'pays_' . $term->term_id);
$confederation = get_field('confederation', 'pays_' . $term->term_id);
$entraineur = get_field('entraineur', 'pays_' . $term->term_id);
$stade_principal = get_field('stade_principal', 'pays_' . $term->term_id);
$histoire = get_field('histoire', 'pays_' . $term->term_id);
?>

<main id="primary" class="site-main single-pays-page">

    <article class="pays-detail">

        <div class="pays-hero">
            <div class="pays-hero-content">
                <?php if ($drapeau) : ?>
                    <div class="pays-flag-large"><?php echo esc_html($drapeau); ?></div>
                <?php endif; ?>

                <div class="pays-hero-info">
                    <h1 class="pays-title"><?php echo esc_html($term->name); ?></h1>

                    <div class="pays-quick-stats">
                        <?php if ($rang_fifa) : ?>
                            <span class="stat-item">Rang FIFA: #<?php echo esc_html($rang_fifa); ?></span>
                        <?php endif; ?>
                        <?php if ($titres_mondiaux) : ?>
                            <span class="stat-item">🏆 <?php echo esc_html($titres_mondiaux); ?> titre(s)</span>
                        <?php endif; ?>
                        <?php if ($confederation) : ?>
                            <span class="stat-item"><?php echo esc_html($confederation); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="pays-content-wrapper">
            <div class="pays-main-content">
                <?php if ($term->description) : ?>
                    <section class="pays-description">
                        <p><?php echo esc_html($term->description); ?></p>
                    </section>
                <?php endif; ?>

                <?php if ($histoire) : ?>
                    <section class="pays-history">
                        <h2>Histoire</h2>
                        <div class="history-text">
                            <?php echo wp_kses_post($histoire); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <section class="pays-info-section">
                    <h2>Informations</h2>
                    <div class="info-grid">
                        <?php if ($entraineur) : ?>
                            <div class="info-box">
                                <span class="info-label">Entraîneur</span>
                                <span class="info-value"><?php echo esc_html($entraineur); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($stade_principal) : ?>
                            <div class="info-box">
                                <span class="info-label">Stade principal</span>
                                <span class="info-value"><?php echo esc_html($stade_principal); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Section des joueurs de ce pays -->
                <section class="pays-players">
                    <h2>Joueurs</h2>
                    <div class="players-list">
                        <?php
                        $args = array(
                            'post_type' => 'joueur',
                            'posts_per_page' => -1,
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'pays',
                                    'field' => 'term_id',
                                    'terms' => $term->term_id,
                                ),
                            ),
                        );
                        $joueurs_query = new WP_Query($args);

                        if ($joueurs_query->have_posts()) :
                            echo '<div class="joueurs-grid-small">';
                            while ($joueurs_query->have_posts()) : $joueurs_query->the_post();
                                $photo = get_field('photo');
                                $poste = get_field('poste');
                                ?>
                                <a href="<?php the_permalink(); ?>" class="joueur-card-small">
                                    <?php if ($photo) : ?>
                                        <div class="joueur-thumb">
                                            <img src="<?php echo esc_url($photo['sizes']['medium']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                        </div>
                                    <?php endif; ?>
                                    <div class="joueur-info-small">
                                        <h3><?php the_title(); ?></h3>
                                        <?php if ($poste) : ?>
                                            <p><?php echo esc_html($poste); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php
                            endwhile;
                            echo '</div>';
                            wp_reset_postdata();
                        else :
                            echo '<p>Aucun joueur pour ce pays.</p>';
                        endif;
                        ?>
                    </div>
                </section>
            </div>
        </div>

        <div class="back-link-wrapper">
            <a href="<?php echo home_url('/'); ?>" class="back-link">← Retour à l'accueil</a>
        </div>

    </article>

</main>

<?php
get_footer();
