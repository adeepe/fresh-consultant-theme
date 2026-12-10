<?php
/**
 * Fresh Consultant Theme bootstrap and setup.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, nav menus, image sizes.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'fresh-consultant' ),
			'footer'  => esc_html__( 'Footer Navigation', 'fresh-consultant' ),
		)
	);

	add_image_size( 'fc-card-thumb', 320, 260, true );
	add_image_size( 'fc-detail-hero', 840, 560, true );
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Enqueue Google Fonts, modular CSS, and vanilla JS assets.
 */
function fc_enqueue_assets() {
	// Typography: Inter (crisp neutral sans-serif matching design mockups).
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Base tokens & layout CSS (loaded site-wide).
	wp_enqueue_style(
		'fc-tokens',
		FC_THEME_URI . '/assets/css/tokens.css',
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-layout',
		FC_THEME_URI . '/assets/css/layout.css',
		array( 'fc-tokens' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-animations',
		FC_THEME_URI . '/assets/css/animations.css',
		array( 'fc-layout' ),
		FC_THEME_VERSION
	);

	// Main layout & navigation script.
	wp_enqueue_script(
		'fc-main',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	// Archive / Front Page / Taxonomy Program Pelatihan styles & AJAX filter.
	$is_pelatihan_listing = is_front_page()
		|| is_home()
		|| is_post_type_archive( 'pelatihan' )
		|| is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) );

	if ( $is_pelatihan_listing ) {
		wp_enqueue_style(
			'fc-archive',
			FC_THEME_URI . '/assets/css/archive.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-archive-filter',
			FC_THEME_URI . '/assets/js/archive-filter.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);

		wp_localize_script(
			'fc-archive-filter',
			'fcArchiveConfig',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'fc_archive_filter_nonce' ),
			)
		);
	}

	// Single Pelatihan styles & interactions.
	if ( is_singular( 'pelatihan' ) ) {
		wp_enqueue_style(
			'fc-archive',
			FC_THEME_URI . '/assets/css/archive.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);

		wp_enqueue_style(
			'fc-single',
			FC_THEME_URI . '/assets/css/single.css',
			array( 'fc-layout', 'fc-archive' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-single-pelatihan',
			FC_THEME_URI . '/assets/js/single-pelatihan.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);

		wp_localize_script(
			'fc-single-pelatihan',
			'fcFormConfig',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'fc_registration_nonce' ),
			)
		);
	}

	// Multi-step Registration Page styles & wizard script.
	if ( is_page_template( 'page-pendaftaran.php' ) || is_page( 'pendaftaran-pelatihan' ) ) {
		wp_enqueue_style(
			'fc-registration',
			FC_THEME_URI . '/assets/css/registration.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-registration-wizard',
			FC_THEME_URI . '/assets/js/registration-wizard.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);

		wp_localize_script(
			'fc-registration-wizard',
			'fcFormConfig',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'fc_registration_nonce' ),
			)
		);
	}

	// Secondary corporate pages (Tentang Kami, Artikel, Aktivitas).
	$is_corporate_page = is_page_template( array( 'page-tentang-kami.php', 'page-artikel.php', 'page-aktivitas.php' ) )
		|| is_page( array( 'tentang-kami', 'artikel', 'aktivitas' ) );

	if ( $is_corporate_page ) {
		wp_enqueue_style(
			'fc-pages',
			FC_THEME_URI . '/assets/css/pages.css',
			array( 'fc-layout', 'fc-animations' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-pages-script',
			FC_THEME_URI . '/assets/js/pages.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);
	}

	// Liquid Glass visual polish layer (loaded last for clean cascade without modifying behavior).
	wp_enqueue_style(
		'fc-glass',
		FC_THEME_URI . '/assets/css/glass.css',
		array( 'fc-animations' ),
		FC_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Load modular theme includes cleanly if present.
 */
$fc_includes = array(
	'/inc/helpers.php',
	'/inc/custom-post-types.php',
	'/inc/meta-boxes.php',
	'/inc/ajax-handlers.php',
	'/inc/seeder.php',
);

foreach ( $fc_includes as $fc_file ) {
	$fc_path = FC_THEME_DIR . $fc_file;
	if ( file_exists( $fc_path ) ) {
		require_once $fc_path;
	}
}
