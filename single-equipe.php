<?php
/**
 * The template for displaying single equipe
 *
 * @package projet_wordpress
 */

get_header();
?>

<main id="primary" class="site-main single-equipe-page">
    <?php
    while ( have_posts() ) :
        the_post();

        $drapeau = get_field('drapeau');
        $groupe = get_field('groupe');
        $description = get_field('description');

        if (is_array($groupe)) {
            $groupe = !empty($groupe) ? $groupe[0] : '';
        }
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('equipe-detail'); ?>>

            <div class="equipe-hero">
                <div class="equipe-hero-content">
                    <?php if ($drapeau) : ?>
                        <div class="equipe-hero-image">
                            <img src="<?php echo esc_url($drapeau['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="equipe-hero-info">
                        <?php if ($groupe) : ?>
                            <span class="equipe-groupe-badge">Groupe <?php echo esc_html($groupe); ?></span>
                        <?php endif; ?>

                        <h1 class="equipe-title"><?php the_title(); ?></h1>
                    </div>
                </div>
            </div>

            <div class="equipe-content-wrapper">
                <div class="equipe-main-content">
                    <?php if ($description) : ?>
                        <section class="equipe-description">
                            <h2>Présentation</h2>
                            <div class="description-text">
                                <?php echo wp_kses_post($description); ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php
                    $equipe_id = get_the_ID();
                    $joueurs_query = new WP_Query(array(
                        'post_type' => 'joueur',
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'equipe',
                                'value' => $equipe_id,
                                'compare' => '='
                            )
                        )
                    ));

                    if ($joueurs_query->have_posts()) : ?>
                        <section class="equipe-joueurs-section">
                            <h2>Joueurs de l'équipe</h2>
                            <div class="joueurs-grid">
                                <?php while ($joueurs_query->have_posts()) : $joueurs_query->the_post();
                                    $photo = get_field('photo');
                                    $poste = get_field('poste');
                                    $numero = get_field('numero_maillot');
                                    ?>
                                    <a href="<?php the_permalink(); ?>" class="joueur-card">
                                        <?php if ($photo) : ?>
                                            <div class="joueur-card-image">
                                                <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                            </div>
                                        <?php endif; ?>
                                        <div class="joueur-card-info">
                                            <?php if ($numero) : ?>
                                                <span class="joueur-numero">#<?php echo esc_html($numero); ?></span>
                                            <?php endif; ?>
                                            <h3 class="joueur-nom"><?php the_title(); ?></h3>
                                            <?php if ($poste) : ?>
                                                <p class="joueur-poste"><?php echo esc_html($poste); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                <?php endwhile; ?>
                            </div>
                        </section>
                    <?php
                    wp_reset_postdata();
                    endif;
                    ?>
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
