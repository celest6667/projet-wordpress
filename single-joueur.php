<?php
/**
 * The template for displaying single joueur
 *
 * @package projet_wordpress
 */

get_header();
?>

<main id="primary" class="site-main single-joueur-page">
    <?php
    while ( have_posts() ) :
        the_post();

        $photo = get_field('photo');
        $poste = get_field('poste');
        $equipe = get_field('equipe');
        $age = get_field('age');
        $selections = get_field('selections');
        $buts = get_field('buts');
        $passes_decisives = get_field('passes_d');
        $categorie = get_field('categorie');

        if (is_array($poste)) {
            $poste = !empty($poste) ? $poste[0] : '';
        }

        if (is_array($categorie)) {
            $categorie = !empty($categorie) ? $categorie[0] : '';
        }

        $pays_terms = get_the_terms(get_the_ID(), 'pays');
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('joueur-detail'); ?>>

            <div class="joueur-hero">
                <div class="joueur-hero-content">
                    <?php if ($photo) : ?>
                        <div class="joueur-hero-image">
                            <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="joueur-hero-info">
                        <?php if ($pays_terms && !is_wp_error($pays_terms)) :
                            $drapeau = get_field('drapeau', 'pays_' . $pays_terms[0]->term_id);
                            if ($drapeau) : ?>
                                <div class="joueur-flag"><?php echo esc_html($drapeau); ?></div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <h1 class="joueur-title"><?php the_title(); ?></h1>

                        <div class="joueur-quick-stats">
                            <?php if ($age) : ?>
                                <span class="stat-item"><?php echo esc_html($age); ?> ans</span>
                            <?php endif; ?>
                            <?php if ($categorie) : ?>
                                <span class="stat-item"><?php echo esc_html(ucfirst($categorie)); ?></span>
                            <?php endif; ?>
                            <?php
                            if ($equipe) :
                                if (is_array($equipe)) {
                                    $equipe_obj = $equipe[0];
                                } else {
                                    $equipe_obj = $equipe;
                                }
                            ?>
                                <span class="stat-item"><?php echo esc_html(get_the_title($equipe_obj)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="joueur-content-wrapper">
                <div class="joueur-main-content">
                    <section class="joueur-stats-section">
                        <h2>Statistiques</h2>
                        <div class="stats-grid">
                            <?php if ($selections) : ?>
                                <div class="stat-box">
                                    <span class="stat-label">Sélections</span>
                                    <span class="stat-value"><?php echo esc_html($selections); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($buts) : ?>
                                <div class="stat-box">
                                    <span class="stat-label">Buts</span>
                                    <span class="stat-value"><?php echo esc_html($buts); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($passes_decisives) : ?>
                                <div class="stat-box">
                                    <span class="stat-label">Passes décisives</span>
                                    <span class="stat-value"><?php echo esc_html($passes_decisives); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
            </div>

            <div class="back-link-wrapper">
                <a href="<?php echo home_url('/'); ?>" class="back-link">← Retour à l'accueil</a>
            </div>

        </article>

    <?php endwhile; ?>
</main>

<?php
get_footer();
