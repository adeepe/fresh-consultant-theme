<?php
/**
 * Theme helper functions, inline SVG icon library, and pagination renderer.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return crisp inline SVG markup for UI icons.
 *
 * @param string $name  Icon identifier.
 * @param string $class Extra CSS class names.
 * @return string
 */
function fc_icon( $name, $class = '' ) {
	$cls = trim( 'fc-icon ' . $class );

	$icons = array(
		'search'        => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'chevron-down'  => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
		'chevron-up'    => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>',
		'chevron-left'  => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
		'chevron-right' => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>',
		'calendar'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
		'monitor'       => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'map-pin'       => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
		'check-circle'  => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="m8.5 12.2 2.3 2.3 4.7-4.8"/></svg>',
		'phone'         => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'mail'          => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
		'menu'          => '<svg class="' . esc_attr( $cls ) . '" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>',
		'close'         => '<svg class="' . esc_attr( $cls ) . '" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
		'linkedin'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5A1.97 1.97 0 1 0 5.29 7.44 1.97 1.97 0 0 0 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.22 8.22A3.64 3.64 0 0 0 12.92 10V8.5H9.56C9.6 9.46 9.56 19.5 9.56 19.5H12.92V13.36C12.92 13.03 12.95 12.7 13.05 12.46A2.04 2.04 0 0 1 14.96 11.1C16.31 11.1 17.08 12.13 17.08 13.64V19.5H20.44V13.02Z"/></svg>',
		'instagram'     => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
		'facebook'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>',
		'youtube'       => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>',
		'tiktok'        => '<svg class="' . esc_attr( $cls ) . '" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Retrieve the best available image URL for a Pelatihan post.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Registered image size.
 * @return string
 */
function fc_get_pelatihan_image_url( $post_id, $size = 'fc-card-thumb' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, $size );
		if ( $thumb ) {
			return $thumb;
		}
	}

	$fallback_file = get_post_meta( $post_id, '_fc_fallback_image', true );
	$allowed       = array( 'pelatihan-k3-1.jpg', 'pelatihan-k3-2.jpg', 'pelatihan-k3-3.jpg' );

	if ( $fallback_file && in_array( $fallback_file, $allowed, true ) ) {
		return FC_THEME_URI . '/assets/images/' . $fallback_file;
	}

	return FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg';
}

/**
 * Get the first assigned term name for a post in a taxonomy.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @param string $fallback Fallback label if none assigned.
 * @return string
 */
function fc_get_primary_term_name( $post_id, $taxonomy, $fallback = '' ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( is_array( $terms ) && ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return $fallback;
}

/**
 * Short display badge text for training method (e.g. "Online", "Offline", "Hybrid").
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_get_method_badge_label( $post_id ) {
	$name = fc_get_primary_term_name( $post_id, 'metode_pelatihan', 'Online' );
	if ( stripos( $name, 'offline' ) !== false || stripos( $name, 'tatap muka' ) !== false ) {
		return 'Offline';
	}
	if ( stripos( $name, 'hybrid' ) !== false ) {
		return 'Hybrid';
	}
	return 'Online';
}

/**
 * Return URL of the multi-step Registration page.
 *
 * @param string $pelatihan_title Optional training title to pre-fill.
 * @return string
 */
function fc_get_registration_page_url( $pelatihan_title = '' ) {
	$url  = home_url( '/pendaftaran-pelatihan/' );
	$page = get_page_by_path( 'pendaftaran-pelatihan' );

	if ( ! $page ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-pendaftaran.php',
				'number'     => 1,
			)
		);
		if ( ! empty( $pages ) ) {
			$page = $pages[0];
		}
	}

	if ( $page instanceof WP_Post ) {
		$url = get_permalink( $page->ID );
	}

	if ( '' !== $pelatihan_title ) {
		$url = add_query_arg( 'pelatihan', rawurlencode( $pelatihan_title ), $url );
	}

	return $url;
}

/**
 * Return URL of a theme corporate page by slug or template filename.
 *
 * @param string $slug          Page slug (e.g. 'tentang-kami').
 * @param string $template_file Optional page template filename.
 * @return string
 */
function fc_get_page_url( $slug, $template_file = '' ) {
	$url  = home_url( '/' . trim( $slug, '/' ) . '/' );
	$page = get_page_by_path( $slug );

	if ( ! $page && '' !== $template_file ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => $template_file,
				'number'     => 1,
			)
		);
		if ( ! empty( $pages ) ) {
			$page = $pages[0];
		}
	}

	if ( $page instanceof WP_Post ) {
		$url = get_permalink( $page->ID );
	}

	return $url;
}

/**
 * Return URL of the main Program Pelatihan listing page.
 *
 * @return string
 */
function fc_get_archive_page_url() {
	$archive = get_post_type_archive_link( 'pelatihan' );
	return $archive ? $archive : home_url( '/' );
}

/**
 * Render circular pagination bar matching Design 1.1.
 *
 * @param int    $current_page Current page number (1-indexed).
 * @param int    $max_pages    Total pages.
 * @param string $section_key  Section identifier ('sertifikasi' or 'non-sertifikasi').
 * @param array  $base_args    Current filter args for progressive enhancement URLs.
 * @return string
 */
function fc_render_pagination( $current_page, $max_pages, $section_key = 'sertifikasi', $base_args = array() ) {
	$current_page = max( 1, (int) $current_page );
	$max_pages    = max( 1, (int) $max_pages );

	if ( $max_pages <= 1 ) {
		return '';
	}

	$page_param = ( 'non-sertifikasi' === $section_key ) ? 'page_non' : 'page_sert';
	$base_url   = fc_get_archive_page_url();

	$build_url = static function ( $page_num ) use ( $base_url, $base_args, $page_param ) {
		$args                = $base_args;
		$args[ $page_param ] = $page_num;
		return add_query_arg( array_filter( $args ), $base_url );
	};

	$prev_disabled = $current_page <= 1;
	$next_disabled = $current_page >= $max_pages;

	ob_start();
	?>
	<nav class="fc-pagination" aria-label="<?php echo esc_attr( sprintf( __( 'Navigasi halaman %s', 'fresh-consultant' ), $section_key ) ); ?>" data-section="<?php echo esc_attr( $section_key ); ?>">
		<button
			type="button"
			class="fc-page-btn fc-page-btn--arrow<?php echo $prev_disabled ? ' is-disabled' : ''; ?>"
			data-page="<?php echo esc_attr( max( 1, $current_page - 1 ) ); ?>"
			data-section="<?php echo esc_attr( $section_key ); ?>"
			aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh-consultant' ); ?>"
			<?php disabled( $prev_disabled ); ?>
		>
			<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>

		<div class="fc-pagination__numbers">
			<?php
			$start = max( 1, $current_page - 2 );
			$end   = min( $max_pages, $start + 4 );
			if ( ( $end - $start ) < 4 ) {
				$start = max( 1, $end - 4 );
			}

			for ( $i = $start; $i <= $end; $i++ ) :
				$is_active = ( $i === $current_page );
				?>
				<a
					href="<?php echo esc_url( $build_url( $i ) ); ?>"
					class="fc-page-btn<?php echo $is_active ? ' is-active' : ''; ?>"
					data-page="<?php echo esc_attr( $i ); ?>"
					data-section="<?php echo esc_attr( $section_key ); ?>"
					<?php echo $is_active ? 'aria-current="page"' : ''; ?>
				>
					<?php echo esc_html( $i ); ?>
				</a>
			<?php endfor; ?>
		</div>

		<button
			type="button"
			class="fc-page-btn fc-page-btn--arrow<?php echo $next_disabled ? ' is-disabled' : ''; ?>"
			data-page="<?php echo esc_attr( min( $max_pages, $current_page + 1 ) ); ?>"
			data-section="<?php echo esc_attr( $section_key ); ?>"
			aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh-consultant' ); ?>"
			<?php disabled( $next_disabled ); ?>
		>
			<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</nav>
	<?php
	return ob_get_clean();
}

/**
 * Determine whether current page uses the transparent hero header variant.
 *
 * @return bool
 */
function fc_is_transparent_header() {
	return is_front_page()
		|| is_home()
		|| is_post_type_archive( 'pelatihan' )
		|| is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) );
}

/**
 * Fallback Primary Navigation menu matching the Figma design when no WP menu is assigned.
 */
function fc_fallback_primary_menu() {
	$archive_url      = fc_get_archive_page_url();
	$registration_url = fc_get_registration_page_url();
	$tentang_url      = fc_get_page_url( 'tentang-kami', 'page-tentang-kami.php' );
	$artikel_url      = fc_get_page_url( 'artikel', 'page-artikel.php' );
	$aktivitas_url    = fc_get_page_url( 'aktivitas', 'page-aktivitas.php' );
	$sertifikasi_url  = add_query_arg( 'sertifikasi', 'sertifikasi', $archive_url );
	$non_sert_url     = add_query_arg( 'sertifikasi', 'non-sertifikasi', $archive_url );

	$is_home         = is_front_page() || is_home();
	$is_tentang      = is_page_template( 'page-tentang-kami.php' ) || is_page( 'tentang-kami' );
	$is_pelatihan    = is_post_type_archive( 'pelatihan' ) || is_singular( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) );
	$is_artikel      = is_page_template( 'page-artikel.php' ) || is_page( 'artikel' );
	$is_aktivitas    = is_page_template( 'page-aktivitas.php' ) || is_page( 'aktivitas' );
	$is_registration = is_page_template( 'page-pendaftaran.php' ) || is_page( 'pendaftaran-pelatihan' );
	?>
	<ul class="fc-nav__list">
		<li class="fc-nav__item">
			<a class="fc-nav__link<?php echo $is_home ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $is_home ? ' aria-current="page"' : ''; ?>>
				<?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?>
			</a>
		</li>
		<li class="fc-nav__item">
			<a class="fc-nav__link<?php echo $is_tentang ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tentang_url ); ?>"<?php echo $is_tentang ? ' aria-current="page"' : ''; ?>>
				<?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?>
			</a>
		</li>
		<li class="fc-nav__item fc-nav__item--has-dropdown">
			<button type="button" class="fc-nav__link fc-nav__dropdown-toggle<?php echo ( $is_pelatihan || $is_home ) ? ' is-active' : ''; ?>" aria-expanded="false">
				<span><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></span>
				<?php echo fc_icon( 'chevron-down', 'fc-nav__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<ul class="fc-nav__dropdown">
				<li>
					<a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Semua Program Pelatihan', 'fresh-consultant' ); ?></a>
				</li>
				<li>
					<a href="<?php echo esc_url( $sertifikasi_url ); ?>"><?php esc_html_e( 'Program Sertifikasi', 'fresh-consultant' ); ?></a>
				</li>
				<li>
					<a href="<?php echo esc_url( $non_sert_url ); ?>"><?php esc_html_e( 'Program Non Sertifikasi', 'fresh-consultant' ); ?></a>
				</li>
				<li>
					<a href="<?php echo esc_url( $registration_url ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></a>
				</li>
			</ul>
		</li>
		<li class="fc-nav__item">
			<a class="fc-nav__link<?php echo $is_artikel ? ' is-active' : ''; ?>" href="<?php echo esc_url( $artikel_url ); ?>"<?php echo $is_artikel ? ' aria-current="page"' : ''; ?>>
				<?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?>
			</a>
		</li>
		<li class="fc-nav__item">
			<a class="fc-nav__link<?php echo $is_aktivitas ? ' is-active' : ''; ?>" href="<?php echo esc_url( $aktivitas_url ); ?>"<?php echo $is_aktivitas ? ' aria-current="page"' : ''; ?>>
				<?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?>
			</a>
		</li>
		<li class="fc-nav__item">
			<a class="fc-nav__link<?php echo $is_registration ? ' is-active' : ''; ?>" href="<?php echo esc_url( $registration_url ); ?>"<?php echo $is_registration ? ' aria-current="page"' : ''; ?>>
				<?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?>
			</a>
		</li>
	</ul>
	<?php
}
