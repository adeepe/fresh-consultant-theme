<?php
/**
 * Program Pelatihan Listing Template (Archive & Taxonomy)
 * Matches Design 1.1: Hero Banner, Search + 5 Filters, Sertifikasi & Non-Sertifikasi sections.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$filters = fc_extract_archive_filters( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// Pre-apply taxonomy archive term if visiting a taxonomy archive directly.
if ( is_tax( 'kategori_pelatihan' ) && '' === $filters['kategori'] ) {
	$filters['kategori'] = get_queried_object()->slug;
} elseif ( is_tax( 'metode_pelatihan' ) && '' === $filters['metode'] ) {
	$filters['metode'] = get_queried_object()->slug;
} elseif ( is_tax( 'jenis_sertifikasi' ) && '' === $filters['sertifikasi'] ) {
	$filters['sertifikasi'] = get_queried_object()->slug;
} elseif ( is_tax( 'lokasi_pelatihan' ) && '' === $filters['lokasi'] ) {
	$filters['lokasi'] = get_queried_object()->slug;
}

$kategori_terms    = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$metode_terms      = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$sertifikasi_terms = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$lokasi_terms      = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$show_sert = ( '' === $filters['sertifikasi'] || 'sertifikasi' === $filters['sertifikasi'] );
$show_non  = ( '' === $filters['sertifikasi'] || 'non-sertifikasi' === $filters['sertifikasi'] );

$sert_query = fc_query_pelatihan_section( $filters, 'sertifikasi', $filters['page_sert'] );
$non_query  = fc_query_pelatihan_section( $filters, 'non-sertifikasi', $filters['page_non'] );

$hero_bg = FC_THEME_URI . '/assets/images/hero-pelatihan.jpg';
?>

<main id="primary" class="fc-archive-main">
	<!-- Hero Section -->
	<section class="fc-archive-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');">
		<div class="fc-container">
			<div class="fc-archive-hero__inner">
				<p class="fc-archive-hero__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
				<div class="fc-archive-hero__heading-wrap">
					<span class="fc-archive-hero__accent" aria-hidden="true"></span>
					<h1 class="fc-archive-hero__title">
						<?php echo wp_kses( __( 'Kembangkan Kompetensi, Siapkan<br>Diri untuk Tantangan Profesional', 'fresh-consultant' ), array( 'br' => array() ) ); ?>
					</h1>
				</div>
			</div>
		</div>
	</section>

	<!-- Search & Filter Controls -->
	<section class="fc-filter-bar" aria-label="<?php esc_attr_e( 'Pencarian dan Filter Program Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<form id="fc-archive-filter-form" method="get" action="<?php echo esc_url( fc_get_archive_page_url() ); ?>">
				<div class="fc-search-row">
					<div class="fc-search-input-wrap">
						<?php echo fc_icon( 'search', 'fc-search-input-wrap__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<label for="fc-archive-search-input" class="sr-only"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></label>
						<input
							id="fc-archive-search-input"
							type="search"
							name="q"
							class="fc-input"
							value="<?php echo esc_attr( $filters['q'] ); ?>"
							placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
						>
					</div>
					<button type="submit" class="fc-btn fc-btn--primary">
						<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
					</button>
				</div>

				<div class="fc-filter-pills">
					<!-- Kategori -->
					<div class="fc-select-pill<?php echo '' !== $filters['kategori'] ? ' is-active' : ''; ?>">
						<label for="fc-filter-kategori" class="sr-only"><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></label>
						<select id="fc-filter-kategori" name="kategori" data-fc-filter>
							<option value=""><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></option>
							<?php if ( is_array( $kategori_terms ) ) : ?>
								<?php foreach ( $kategori_terms as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters['kategori'], $term->slug ); ?>>
										<?php echo esc_html( $term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<!-- Metode -->
					<div class="fc-select-pill<?php echo '' !== $filters['metode'] ? ' is-active' : ''; ?>">
						<label for="fc-filter-metode" class="sr-only"><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></label>
						<select id="fc-filter-metode" name="metode" data-fc-filter>
							<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
							<?php if ( is_array( $metode_terms ) ) : ?>
								<?php foreach ( $metode_terms as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters['metode'], $term->slug ); ?>>
										<?php echo esc_html( $term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<!-- Sertifikasi -->
					<div class="fc-select-pill<?php echo '' !== $filters['sertifikasi'] ? ' is-active' : ''; ?>">
						<label for="fc-filter-sertifikasi" class="sr-only"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></label>
						<select id="fc-filter-sertifikasi" name="sertifikasi" data-fc-filter>
							<option value=""><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></option>
							<?php if ( is_array( $sertifikasi_terms ) ) : ?>
								<?php foreach ( $sertifikasi_terms as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters['sertifikasi'], $term->slug ); ?>>
										<?php echo esc_html( $term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<!-- Lokasi -->
					<div class="fc-select-pill<?php echo '' !== $filters['lokasi'] ? ' is-active' : ''; ?>">
						<label for="fc-filter-lokasi" class="sr-only"><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></label>
						<select id="fc-filter-lokasi" name="lokasi" data-fc-filter>
							<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
							<?php if ( is_array( $lokasi_terms ) ) : ?>
								<?php foreach ( $lokasi_terms as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters['lokasi'], $term->slug ); ?>>
										<?php echo esc_html( $term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<!-- Urutkan -->
					<div class="fc-select-pill<?php echo ( '' !== $filters['sort'] && 'terbaru' !== $filters['sort'] ) ? ' is-active' : ''; ?>">
						<label for="fc-filter-sort" class="sr-only"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></label>
						<select id="fc-filter-sort" name="sort" data-fc-filter>
							<option value="terbaru" <?php selected( $filters['sort'], 'terbaru' ); ?>><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
							<option value="jadwal_terdekat" <?php selected( $filters['sort'], 'jadwal_terdekat' ); ?>><?php esc_html_e( 'Jadwal Terdekat', 'fresh-consultant' ); ?></option>
							<option value="judul_asc" <?php selected( $filters['sort'], 'judul_asc' ); ?>><?php esc_html_e( 'Judul A - Z', 'fresh-consultant' ); ?></option>
							<option value="judul_desc" <?php selected( $filters['sort'], 'judul_desc' ); ?>><?php esc_html_e( 'Judul Z - A', 'fresh-consultant' ); ?></option>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<button type="button" id="fc-filter-reset-btn" class="fc-filter-reset" data-fc-reset-filters>
						<?php esc_html_e( 'Reset Filter', 'fresh-consultant' ); ?>
					</button>
				</div>
				<div id="fc-filter-loading-bar" class="fc-filter-loading-bar" aria-hidden="true"></div>
			</form>
		</div>
	</section>

	<!-- Section 1: Sertifikasi -->
	<section id="fc-section-sertifikasi" class="fc-catalog-section<?php echo ! $show_sert ? ' is-hidden' : ''; ?>">
		<div class="fc-container">
			<div class="fc-section-header">
				<h2 class="fc-section-heading"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>
				<span id="fc-count-sertifikasi" class="fc-section-count">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of programs */
							__( '%d Program', 'fresh-consultant' ),
							(int) $sert_query->found_posts
						)
					);
					?>
				</span>
			</div>
			<div id="fc-content-sertifikasi">
				<?php
				echo fc_render_archive_section_inner( $sert_query, 'sertifikasi', $filters['page_sert'], $filters ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>

	<!-- Section 2: Non Sertifikasi -->
	<section id="fc-section-non-sertifikasi" class="fc-catalog-section fc-catalog-section--tinted<?php echo ! $show_non ? ' is-hidden' : ''; ?>">
		<svg class="fc-catalog-section__watermark" viewBox="0 0 420 320" fill="none" aria-hidden="true">
			<circle cx="310" cy="270" r="170" stroke="#D5E3F7" stroke-width="18" />
			<circle cx="240" cy="310" r="145" stroke="#D5E3F7" stroke-width="14" />
		</svg>

		<div class="fc-container">
			<div class="fc-section-header">
				<h2 class="fc-section-heading"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>
				<span id="fc-count-non-sertifikasi" class="fc-section-count">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of programs */
							__( '%d Program', 'fresh-consultant' ),
							(int) $non_query->found_posts
						)
					);
					?>
				</span>
			</div>
			<div id="fc-content-non-sertifikasi">
				<?php
				echo fc_render_archive_section_inner( $non_query, 'non-sertifikasi', $filters['page_non'], $filters ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
