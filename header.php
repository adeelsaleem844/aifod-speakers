<?php
/**
 * Site header.
 *
 * @package AIFOD_Speakers
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="site-header__inner">
		<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="site-header__logo-mark" aria-hidden="true">A</span>
			<span class="site-header__brand-text">
				<span class="site-header__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				<span class="site-header__tagline"><?php esc_html_e( 'AI for Developing Countries Forum', 'aifod-speakers' ); ?></span>
			</span>
		</a>
	</div>
</header>
