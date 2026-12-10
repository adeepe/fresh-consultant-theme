<?php
/**
 * Theme Header Template
 * Supports transparent overlay hero header (Design 1.1) and solid light header (Design 1.2 & 1.3).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_transparent   = fc_is_transparent_header();
$header_variant   = $is_transparent ? 'fc-header--transparent' : 'fc-header--light';
$logo_src         = $is_transparent
	? FC_THEME_URI . '/assets/images/logo_white.svg'
	: FC_THEME_URI . '/assets/images/logo_color.svg';
$registration_url = fc_get_registration_page_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only fc-skip-link" href="#primary">
	<?php esc_html_e( 'Langsung ke konten utama', 'fresh-consultant' ); ?>
</a>

<header class="fc-header <?php echo esc_attr( $header_variant ); ?>">
	<div class="fc-container fc-header__inner">
		<div class="fc-header__left">
			<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Beranda Fresh Consultant', 'fresh-consultant' ); ?>">
				<img
					src="<?php echo esc_url( $logo_src ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Fresh Consultant' ); ?>"
					class="fc-brand__logo"
					width="102"
					height="52"
				>
			</a>

			<nav class="fc-header__nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh-consultant' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'fc-nav__list',
							'fallback_cb'    => 'fc_fallback_primary_menu',
						)
					);
				} else {
					fc_fallback_primary_menu();
				}
				?>
			</nav>
		</div>

		<div class="fc-header__actions">
			<button
				type="button"
				class="fc-search-trigger"
				data-fc-search-open
				aria-label="<?php esc_attr_e( 'Buka pencarian pelatihan', 'fresh-consultant' ); ?>"
			>
				<?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--primary fc-btn--sm fc-header__cta">
				<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
			</a>

			<button
				type="button"
				class="fc-mobile-toggle"
				data-fc-mobile-toggle
				aria-expanded="false"
				aria-controls="fc-mobile-drawer"
				aria-label="<?php esc_attr_e( 'Buka menu navigasi', 'fresh-consultant' ); ?>"
			>
				<?php echo fc_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>

	<div id="fc-mobile-drawer" class="fc-mobile-menu" data-fc-mobile-menu>
		<?php fc_fallback_primary_menu(); ?>
		<div class="fc-mobile-menu__cta">
			<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--primary fc-btn--full">
				<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
			</a>
		</div>
	</div>

	<div id="fc-route-progress" class="fc-route-progress" aria-hidden="true">
		<div class="fc-route-progress__bar"></div>
	</div>
</header>

<?php get_template_part( 'template-parts/site-search-modal' ); ?>
