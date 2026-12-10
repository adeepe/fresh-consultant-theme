<?php
/**
 * Single Program Pelatihan Template
 * Matches Design 1.2: Framed Hero, Meta Bar, Sticky Tabs, Curriculum Accordion,
 * Checklists, Schedule Table, Sticky Registration Sidebar, and Related Programs.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id          = get_the_ID();
	$title            = get_the_title();
	$hero_image       = fc_get_pelatihan_image_url( $post_id, 'fc-detail-hero' );
	$sertifikat_badge = get_post_meta( $post_id, '_fc_sertifikat_badge', true );
	$tanggal_label    = get_post_meta( $post_id, '_fc_tanggal_label', true ) ?: '2 - 4 September 2026';
	$metode_name      = fc_get_primary_term_name( $post_id, 'metode_pelatihan', 'Tatap Muka (Offline)' );
	$lokasi_name      = fc_get_primary_term_name( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );
	$kurikulum        = get_post_meta( $post_id, '_fc_kurikulum', true );
	$persyaratan      = get_post_meta( $post_id, '_fc_persyaratan', true );
	$fasilitas        = get_post_meta( $post_id, '_fc_fasilitas', true );
	$training_method  = get_post_meta( $post_id, '_fc_training_method', true );
	$jadwal_list      = get_post_meta( $post_id, '_fc_jadwal_list', true );
	$registration_url = fc_get_registration_page_url( $title );

	// Graceful defaults if an admin publishes a post before filling optional meta fields.
	if ( ! is_array( $kurikulum ) || empty( $kurikulum ) ) {
		$kurikulum = array(
			array(
				'title' => 'Kelompok Dasar',
				'items' => array(
					'Regulasi dan Standar Keselamatan Kerja Nasional (2JP)',
				),
			),
			array(
				'title' => 'Kelompok Inti',
				'items' => array(
					'Materi Teknis Operasional dan Studi Kasus Lapangan (6JP)',
				),
			),
			array(
				'title' => 'Kelompok Penunjang',
				'items' => array(
					'Evaluasi Kompetensi dan Penanganan Keadaan Darurat (2JP)',
				),
			),
		);
	}

	if ( ! is_array( $persyaratan ) || empty( $persyaratan ) ) {
		$persyaratan = array(
			'Sehat jasmani dan rohani',
			'Berkelakuan baik',
			'Bekerja penuh di instansi yang bersangkutan',
		);
	}

	if ( ! is_array( $fasilitas ) || empty( $fasilitas ) ) {
		$fasilitas = array( 'Training Kit', 'Handout', 'Sertifikat', '1x Makan Siang & 2x Coffee Break', 'Souvenir' );
	}

	if ( ! is_array( $training_method ) || empty( $training_method ) ) {
		$training_method = array( 'Pre Test', 'Presentation', 'Discussion', 'Case Study', 'Post Test', 'Evaluation' );
	}

	if ( ! is_array( $jadwal_list ) || empty( $jadwal_list ) ) {
		$jadwal_list = array(
			array(
				'tanggal' => $tanggal_label,
				'tempat'  => '-',
				'kota'    => $lokasi_name,
			),
		);
	}
	?>

<main id="primary" class="fc-single-main">
	<div class="fc-reading-progress" aria-hidden="true">
		<div class="fc-reading-progress__bar" id="fc-reading-progress-bar"></div>
	</div>

	<!-- Detail Hero -->
	<section class="fc-detail-hero">
		<div class="fc-container">
			<div class="fc-detail-hero__grid">
				<div class="fc-detail-hero__info">
					<h1 class="fc-detail-hero__title"><?php echo esc_html( $title ); ?></h1>

					<?php if ( $sertifikat_badge ) : ?>
						<div class="fc-detail-hero__cert-badge">
							<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $sertifikat_badge ); ?></span>
						</div>
					<?php endif; ?>

					<div class="fc-detail-hero__actions">
						<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--primary">
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
						</a>
					</div>
				</div>

				<div class="fc-detail-hero__visual">
					<svg class="fc-detail-hero__dots" viewBox="0 0 148 148" fill="none" aria-hidden="true">
						<defs>
							<pattern id="fc-dot-grid" x="0" y="0" width="16" height="16" patternUnits="userSpaceOnUse">
								<circle cx="3" cy="3" r="2.2" fill="currentColor" opacity="0.65" />
							</pattern>
						</defs>
						<rect width="148" height="148" fill="url(#fc-dot-grid)" />
					</svg>
					<div class="fc-detail-hero__accent-box" aria-hidden="true"></div>
					<div class="fc-detail-hero__img-wrap">
						<img
							src="<?php echo esc_url( $hero_image ); ?>"
							alt="<?php echo esc_attr( $title ); ?>"
							width="840"
							height="525"
						>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Quick Meta Info Strip -->
	<section class="fc-detail-meta-strip" aria-label="<?php esc_attr_e( 'Informasi Singkat Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<div class="fc-detail-meta-strip__list">
				<div class="fc-detail-meta-item">
					<?php echo fc_icon( 'calendar', 'fc-detail-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="fc-detail-meta-item__text"><?php echo esc_html( $tanggal_label ); ?></span>
				</div>

				<div class="fc-detail-meta-item">
					<?php echo fc_icon( 'monitor', 'fc-detail-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="fc-detail-meta-item__text"><?php echo esc_html( $metode_name ); ?></span>
				</div>

				<div class="fc-detail-meta-item">
					<?php echo fc_icon( 'map-pin', 'fc-detail-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="fc-detail-meta-item__text"><?php echo esc_html( $lokasi_name ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Sticky Anchor Tabs -->
	<div class="fc-detail-tabs">
		<div class="fc-container">
			<nav class="fc-detail-tabs__nav" aria-label="<?php esc_attr_e( 'Bagian Detail Pelatihan', 'fresh-consultant' ); ?>">
				<a href="#overview" class="fc-detail-tab is-active" aria-current="true"><?php esc_html_e( 'Overview', 'fresh-consultant' ); ?></a>
				<a href="#kurikulum" class="fc-detail-tab"><?php esc_html_e( 'Kurikulum', 'fresh-consultant' ); ?></a>
				<a href="#persyaratan" class="fc-detail-tab"><?php esc_html_e( 'Persyaratan', 'fresh-consultant' ); ?></a>
				<a href="#fasilitas" class="fc-detail-tab"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></a>
				<a href="#training-method" class="fc-detail-tab"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></a>
				<a href="#jadwal" class="fc-detail-tab"><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></a>
			</nav>
		</div>
	</div>

	<!-- Two-Column Detail Body -->
	<section class="fc-detail-body">
		<div class="fc-container">
			<div class="fc-detail-body__grid">
				<!-- Left Content Column -->
				<div class="fc-detail-content">
					<!-- 1. Overview -->
					<article id="overview" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
						<div class="fc-detail-prose">
							<?php the_content(); ?>
						</div>
					</article>

					<!-- 2. Modul yang Dipelajari (Accordion) -->
					<section id="kurikulum" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<div class="fc-accordion-stack">
							<?php foreach ( $kurikulum as $idx => $group ) : ?>
								<?php
								$group_title = isset( $group['title'] ) ? $group['title'] : '';
								$group_items = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
								$panel_id    = 'fc-kurikulum-panel-' . $idx;
								?>
								<div class="fc-accordion is-open">
									<button
										type="button"
										class="fc-accordion__trigger"
										data-fc-accordion-trigger
										aria-expanded="true"
										aria-controls="<?php echo esc_attr( $panel_id ); ?>"
									>
										<span><?php echo esc_html( $group_title ); ?></span>
										<?php echo fc_icon( 'chevron-down', 'fc-accordion__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</button>
									<div id="<?php echo esc_attr( $panel_id ); ?>" class="fc-accordion__panel">
										<div class="fc-accordion__panel-inner">
											<ul>
												<?php foreach ( $group_items as $module_item ) : ?>
													<li class="fc-checklist__item">
														<?php echo fc_icon( 'check-circle', 'fc-checklist__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
														<span><?php echo esc_html( $module_item ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</section>

					<!-- 3. Persyaratan Peserta -->
					<section id="persyaratan" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-card">
							<?php foreach ( $persyaratan as $req_item ) : ?>
								<li class="fc-checklist__item">
									<?php echo fc_icon( 'check-circle', 'fc-checklist__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $req_item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>

					<!-- 4. Fasilitas -->
					<section id="fasilitas" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-card">
							<?php foreach ( $fasilitas as $fac_item ) : ?>
								<li class="fc-checklist__item">
									<?php echo fc_icon( 'check-circle', 'fc-checklist__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $fac_item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>

					<!-- 5. Training Method -->
					<section id="training-method" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-card">
							<?php foreach ( $training_method as $method_item ) : ?>
								<li class="fc-checklist__item">
									<?php echo fc_icon( 'check-circle', 'fc-checklist__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $method_item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>

					<!-- 6. Jadwal Pelatihan Tersedia -->
					<section id="jadwal" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<div class="fc-schedule-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $jadwal_list as $row ) : ?>
										<tr>
											<td><?php echo esc_html( isset( $row['tanggal'] ) ? $row['tanggal'] : '-' ); ?></td>
											<td><?php echo esc_html( isset( $row['tempat'] ) && '' !== $row['tempat'] ? $row['tempat'] : '-' ); ?></td>
											<td><?php echo esc_html( isset( $row['kota'] ) ? $row['kota'] : '-' ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</section>
				</div>

				<!-- Right Sticky Registration Form -->
				<aside class="fc-sidebar-form-card" id="form-daftar-cepat" aria-label="<?php esc_attr_e( 'Formulir Pendaftaran Pelatihan', 'fresh-consultant' ); ?>">
					<div id="fc-sidebar-form-alert" class="fc-alert" role="status" aria-live="polite"></div>

					<form id="fc-sidebar-registration-form" class="fc-sidebar-form" novalidate>
						<div class="fc-field">
							<label for="fc-sb-nama" class="fc-label">
								<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-nama" type="text" name="nama" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc-sb-perusahaan" class="fc-label">
								<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-perusahaan" type="text" name="perusahaan" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc-sb-email" class="fc-label">
								<?php esc_html_e( 'Email', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-email" type="email" name="email" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc-sb-hp" class="fc-label">
								<?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-hp" type="tel" name="hp" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc-sb-pelatihan" class="fc-label">
								<?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-pelatihan" type="text" name="pelatihan" class="fc-input" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc-sb-pesan" class="fc-label">
								<?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
							</label>
							<input id="fc-sb-pesan" type="text" name="pesan" class="fc-input" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<button type="submit" class="fc-btn fc-btn--primary fc-btn--full">
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
						</button>
					</form>

					<p class="fc-sidebar-form__footer-note">
						<?php esc_html_e( 'Mendaftarkan rombongan/in-house?', 'fresh-consultant' ); ?>
						<a href="<?php echo esc_url( $registration_url ); ?>"><?php esc_html_e( 'Gunakan Form Bertahap →', 'fresh-consultant' ); ?></a>
					</p>
				</aside>
			</div>
		</div>
	</section>

	<?php
	// Related Trainings Query (3 cards matching Design 1.2).
	$related_terms = wp_get_post_terms( $post_id, 'kategori_pelatihan', array( 'fields' => 'ids' ) );
	$related_args  = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( is_array( $related_terms ) && ! empty( $related_terms ) ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'term_id',
				'terms'    => $related_terms,
			),
		);
	}

	$related_query = new WP_Query( $related_args );
	if ( ! $related_query->have_posts() ) {
		unset( $related_args['tax_query'] );
		$related_query = new WP_Query( $related_args );
	}
	?>

	<?php if ( $related_query->have_posts() ) : ?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-related-section__title">
					<?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?>
				</h2>
				<div class="fc-cards-grid">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
endwhile;

get_footer();
