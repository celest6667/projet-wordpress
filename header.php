<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package projet_wordpress
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<?php wp_head(); ?>
	<style>
		body { font-family: 'Inter', sans-serif !important; -webkit-font-smoothing: antialiased !important; -moz-osx-font-smoothing: grayscale !important; }
		h1, h2, h3, h4, h5, h6, .hero-title, .site-title { font-family: 'Bebas Neue', sans-serif !important; -webkit-font-smoothing: antialiased !important; -moz-osx-font-smoothing: grayscale !important; }
	</style>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'projet-wordpress' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="header-container">
			<div class="site-branding">
				<img src="<?php echo get_template_directory_uri(); ?>/images/Capture%20d%E2%80%99%C3%A9cran%202026-01-25%20%C3%A0%2011.59.57.png" alt="InstantFoot Logo" class="site-logo">
			</div>

			<nav id="site-navigation" class="main-navigation">
				<ul class="nav-menu">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#equipes' ) ); ?>">Équipes</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#joueurs' ) ); ?>">Joueurs</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#stades' ) ); ?>">Stades</a></li>
				</ul>
			</nav>
		</div>
	</header>
