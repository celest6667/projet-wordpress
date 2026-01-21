<?php get_header(); ?>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">WORLD CUP 2026</h1>
            <p class="hero-subtitle">USA • CANADA • MEXICO</p>
            <p class="hero-dates">11 Juin - 19 Juillet 2026</p>

            <div class="countdown-container">
                <div class="countdown-item">
                    <div class="countdown-number" id="days">0</div>
                    <div class="countdown-label">Jours</div>
                </div>
                <span class="countdown-separator">:</span>
                <div class="countdown-item">
                    <div class="countdown-number" id="hours">0</div>
                    <div class="countdown-label">Heures</div>
                </div>
                <span class="countdown-separator">:</span>
                <div class="countdown-item">
                    <div class="countdown-number" id="minutes">0</div>
                    <div class="countdown-label">Minutes</div>
                </div>
                <span class="countdown-separator">:</span>
                <div class="countdown-item">
                    <div class="countdown-number" id="seconds">0</div>
                    <div class="countdown-label">Secondes</div>
                </div>
            </div>

            <script>
                const countdownDate = new Date("June 11, 2026 00:00:00").getTime();

                const updateCountdown = () => {
                    const now = new Date().getTime();
                    const distance = countdownDate - now;

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById("days").innerText = days;
                    document.getElementById("hours").innerText = String(hours).padStart(2, '0');
                    document.getElementById("minutes").innerText = String(minutes).padStart(2, '0');
                    document.getElementById("seconds").innerText = String(seconds).padStart(2, '0');

                    if (distance < 0) {
                        clearInterval(countdownInterval);
                        document.querySelector(".countdown-container").innerHTML = "<p>La Coupe du Monde a commencé !</p>";
                    }
                };

                updateCountdown();
                const countdownInterval = setInterval(updateCountdown, 1000);
            </script>
        </div>
    </section>

    <!-- Section Équipes Participantes -->
    <section id="equipes" class="participating-teams">
        <div class="teams-wrapper">
            <div class="section-header">
                <span class="section-label">World Cup 2026</span>
                <h2 class="section-title">Équipes Participantes</h2>
                <p class="section-description">Les nations d'élite qui s'affronteront pour la gloire mondiale</p>
            </div>

            <div class="teams-showcase">
                <?php
                $equipes_query = new WP_Query(array(
                    'post_type' => 'equipe',
                    'posts_per_page' => 8,
                    'orderby' => 'date',
                    'order' => 'DESC',
                ));

                if ($equipes_query->have_posts()) :
                    $index = 0;
                    while ($equipes_query->have_posts()) : $equipes_query->the_post();
                        $drapeau = get_field('drapeau');
                        $rang_fifa = get_field('rang_fifa');
                        $titres_mondiaux = get_field('titres_mondiaux');
                        $description_courte = get_field('description_courte');
                        $nom_equipe = get_the_title();
                        $is_featured = (strtolower($nom_equipe) === 'argentine' || strtolower($nom_equipe) === 'argentina');
                        ?>
                        <a href="<?php the_permalink(); ?>" class="team-item <?php echo $is_featured ? 'featured' : ''; ?>">
                            <div class="team-badge">
                                <div class="badge-circle">
                                    <?php if ($drapeau) : ?>
                                        <img src="<?php echo esc_url($drapeau['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                    <?php else : ?>
                                        🌍
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="team-title"><?php the_title(); ?></h3>
                                <p class="team-subtitle">
                                    <?php echo $description_courte ? esc_html($description_courte) : get_the_excerpt(); ?>
                                </p>
                                <div class="team-stats">
                                    <?php if ($rang_fifa) : ?>
                                    <div class="stat">
                                        <span class="stat-label">Rang FIFA</span>
                                        <span class="stat-value">#<?php echo esc_html($rang_fifa); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($titres_mondiaux) : ?>
                                    <div class="stat">
                                        <span class="stat-label">Titres</span>
                                        <span class="stat-value"><?php echo esc_html($titres_mondiaux); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php
                    $index++;
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p style="text-align: center; width: 100%;">Aucune équipe trouvée. Ajoutez des équipes dans WordPress.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Section Joueurs Vedettes -->
    <section id="joueurs" class="star-players">
        <div class="players-wrapper">
            <div class="section-header">
                <h2 class="section-title">Joueurs Vedettes</h2>
                <p class="section-description">Les stars qui illumineront la compétition</p>
            </div>

            <div class="players-grid">
                <?php
                $all_joueurs = new WP_Query(array('post_type' => 'joueur', 'posts_per_page' => -1));
                if ($all_joueurs->have_posts()) {
                    echo '<!-- DEBUG: Joueurs trouvés -->';
                    while ($all_joueurs->have_posts()) {
                        $all_joueurs->the_post();
                        $cat = get_field('categorie');
                        echo '<!-- Joueur: ' . get_the_title() . ' | Categorie: ' . var_export($cat, true) . ' -->';
                    }
                    wp_reset_postdata();
                }

                $args_vedettes = array(
                    'post_type' => 'joueur',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'meta_query' => array(
                        array(
                            'key' => 'categorie',
                            'value' => '"vedette"',
                            'compare' => 'LIKE'
                        )
                    )
                );

                $vedettes_query = new WP_Query($args_vedettes);

                if ($vedettes_query->have_posts()) :
                    $count = 0;
                    while ($vedettes_query->have_posts()) : $vedettes_query->the_post();
                        $count++;
                        $photo = get_field('photo');
                        $poste = get_field('poste');
                        $age = get_field('age');
                        $pays_terms = get_the_terms(get_the_ID(), 'pays');
                        $drapeau = '';
                        if ($pays_terms && !is_wp_error($pays_terms)) {
                            $drapeau = get_field('drapeau', 'pays_' . $pays_terms[0]->term_id);
                        }

                        if (is_array($poste)) {
                            $poste = !empty($poste) ? $poste[0] : '';
                        }

                        $is_featured = ($count === 2); 
                        ?>
                        <a href="<?php the_permalink(); ?>" class="player-card <?php echo $is_featured ? 'featured-player' : ''; ?>">
                            <div class="player-image">
                                <?php if ($photo) : ?>
                                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/placeholder-player.jpg" alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="player-info">
                                <?php if ($drapeau) : ?>
                                    <div class="player-flag"><?php echo esc_html($drapeau); ?></div>
                                <?php endif; ?>
                                <h3 class="player-name"><?php the_title(); ?></h3>
                                <p class="player-position">
                                    <?php
                                    echo $poste ? esc_html($poste) : 'Joueur';
                                    if ($age) echo ' • ' . esc_html($age) . ' ans';
                                    ?>
                                </p>
                            </div>
                        </a>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p style="color: #fff; text-align: center; width: 100%;">Aucun joueur vedette trouvé. Ajoutez des joueurs dans WordPress.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Section Joueurs Prometteurs -->
    <section class="promising-players">
        <div class="players-wrapper">
            <div class="section-header">
                <h2 class="section-title">Joueurs Prometteurs</h2>
                <p class="section-description">Les futures stars de demain</p>
            </div>

            <div class="players-grid">
                <?php
                // Récupérer les joueurs prometteurs
                $args_prometteurs = array(
                    'post_type' => 'joueur',
                    'posts_per_page' => -1,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'meta_query' => array(
                        array(
                            'key' => 'categorie',
                            'value' => '"prometteur"',
                            'compare' => 'LIKE'
                        )
                    )
                );

                $prometteurs_query = new WP_Query($args_prometteurs);

                if ($prometteurs_query->have_posts()) :
                    while ($prometteurs_query->have_posts()) : $prometteurs_query->the_post();
                        $photo = get_field('photo');
                        $poste = get_field('poste');
                        $age = get_field('age');
                        $pays_terms = get_the_terms(get_the_ID(), 'pays');
                        $drapeau = '';
                        if ($pays_terms && !is_wp_error($pays_terms)) {
                            $drapeau = get_field('drapeau', 'pays_' . $pays_terms[0]->term_id);
                        }

                        if (is_array($poste)) {
                            $poste = !empty($poste) ? $poste[0] : '';
                        }
                        ?>
                        <a href="<?php the_permalink(); ?>" class="player-card">
                            <div class="player-image">
                                <?php if ($photo) : ?>
                                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/placeholder-player.jpg" alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="player-info">
                                <?php if ($drapeau) : ?>
                                    <div class="player-flag"><?php echo esc_html($drapeau); ?></div>
                                <?php endif; ?>
                                <h3 class="player-name"><?php the_title(); ?></h3>
                                <p class="player-position">
                                    <?php
                                    echo $poste ? esc_html($poste) : 'Joueur';
                                    if ($age) echo ' • ' . esc_html($age) . ' ans';
                                    ?>
                                </p>
                            </div>
                        </a>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p style="text-align: center; width: 100%;">Aucun joueur prometteur trouvé. Ajoutez des joueurs dans WordPress.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Section Stades Hôtes -->
    <section id="stades" class="host-stadiums">
        <div class="stadiums-wrapper">
            <div class="section-header">
                <h2 class="section-title">Stades Hôtes</h2>
                <p class="section-description">16 stades légendaires à travers 3 pays</p>
            </div>

            <div class="stadiums-grid">
                <?php
                $stadiums = array(
                    array(
                        'name' => 'MetLife Stadium',
                        'location' => 'New Jersey, USA',
                        'capacity' => '82,500',
                        'badge' => 'FINALE',
                        'image' => get_template_directory_uri() . '/images/metlife-stadium.jpg'
                    ),
                    array(
                        'name' => 'SoFi Stadium',
                        'location' => 'Los Angeles, USA',
                        'capacity' => '70,240',
                        'badge' => 'DEMI-FINALE',
                        'image' => get_template_directory_uri() . '/images/caption.jpg'
                    ),
                    array(
                        'name' => 'Estadio Azteca',
                        'location' => 'Mexico City, MEX',
                        'capacity' => '87,523',
                        'badge' => 'HISTORIQUE',
                        'image' => get_template_directory_uri() . '/images/ecde111c-64ec-445d-b7a6-aaea17515bcd-929.jpg'
                    ),
                    array(
                        'name' => 'BMO Field',
                        'location' => 'Toronto, CAN',
                        'capacity' => '45,500',
                        'badge' => 'GROUPE',
                        'image' => get_template_directory_uri() . '/images/toronto-x-atlanta-mls.jpg'
                    ),
                    array(
                        'name' => 'AT&T Stadium',
                        'location' => 'Dallas, USA',
                        'capacity' => '80,000',
                        'badge' => 'DEMI-FINALE',
                        'image' => get_template_directory_uri() . '/images/feature-field4.jpg'
                    ),
                    array(
                        'name' => 'BC Place',
                        'location' => 'Vancouver, CAN',
                        'capacity' => '54,500',
                        'badge' => 'GROUPE',
                        'image' => get_template_directory_uri() . '/images/BC_Place_2015_Women\'s_FIFA_World_Cup.jpg'
                    )
                );

                foreach ($stadiums as $stadium) :
                    $badge_class = strtolower(str_replace('-', '', $stadium['badge']));
                ?>
                    <div class="stadium-card">
                        <div class="stadium-image">
                            <img src="<?php echo esc_url($stadium['image']); ?>" alt="<?php echo esc_attr($stadium['name']); ?>">
                        </div>
                        <div class="stadium-content">
                            <div class="stadium-location">
                                <span class="location-icon">📍</span>
                                <?php echo esc_html($stadium['location']); ?>
                            </div>
                            <h3 class="stadium-name"><?php echo esc_html($stadium['name']); ?></h3>
                            <div class="stadium-info">
                                <div class="stadium-capacity">
                                    <span class="capacity-label">Capacité</span>
                                    <span class="capacity-value"><?php echo esc_html($stadium['capacity']); ?></span>
                                </div>
                                <span class="stadium-badge badge-<?php echo $badge_class; ?>">
                                    <?php echo esc_html($stadium['badge']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section Pays Hôtes -->
    <section class="host-countries">
        <div class="countries-wrapper">
            <div class="section-header">
                <h2 class="section-title">Pays Hôtes</h2>
            </div>

            <div class="countries-grid">
                <div class="country-card">
                    <div class="country-flag">🇺🇸</div>
                    <h3 class="country-name">États-Unis</h3>
                    <p class="country-stadiums">11 Stades</p>
                    <p class="country-cities">Kansas City • Los Angeles • Miami • New York/New Jersey •</p>
                </div>

                <div class="country-card">
                    <div class="country-flag">🇨🇦</div>
                    <h3 class="country-name">Canada</h3>
                    <p class="country-stadiums">2 Stades</p>
                    <p class="country-cities">Toronto • Vancouver</p>
                </div>

                <div class="country-card">
                    <div class="country-flag">🇲🇽</div>
                    <h3 class="country-name">Mexique</h3>
                    <p class="country-stadiums">3 Stades</p>
                    <p class="country-cities">Guadalajara • Mexico City •</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
