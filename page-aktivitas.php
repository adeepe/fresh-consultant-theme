<?php
/**
 * Template Name: Aktivitas
 * Template Post Type: page
 *
 * Training Documentation & Activities Gallery with interactive filters and Lightbox Modal.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$archive_url      = fc_get_archive_page_url();
$registration_url = fc_get_registration_page_url();

$activities = array(
	array(
		'category' => 'praktik-lapangan',
		'cat_name' => 'Praktik Lapangan',
		'title'    => 'Praktik Kerja Ketinggian & Evakuasi TKBT Tingkat 2 — Batch VIII',
		'date'     => '18 Agustus 2026',
		'city'     => 'Yogyakarta',
		'pax'      => '24 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg',
		'excerpt'  => 'Sesi praktik pemasangan full-body harness, simulasi pergerakan vertikal-horizontal, serta penanganan darurat korban di ketinggian.',
		'details'  => array(
			'Pelatihan Batch VIII diikuti oleh 24 teknisi konstruksi dan pemeliharaan gedung dari berbagai perusahaan nasional di Training Center Fresh Consultant Yogyakarta.',
			'Seluruh peserta menjalani uji teori regulasi, inspeksi perlengkapan pelindung jatuh, hingga evaluasi praktik penyelamatan langsung bersama instruktur tersertifikasi KEMNAKER RI.',
		),
	),
	array(
		'category' => 'in-house',
		'cat_name' => 'In-House Training',
		'title'    => 'In-House Training Pembinaan Ahli K3 Umum & Inspeksi Lapangan',
		'date'     => '9 Agustus 2026',
		'city'     => 'Jakarta',
		'pax'      => '30 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg',
		'excerpt'  => 'Program pembinaan intensif khusus tim HSE proyek konstruksi gedung bertingkat di kawasan Jakarta Selatan.',
		'details'  => array(
			'Dirancang khusus sesuai karakteristik risiko proyek konstruksi bertingkat, sesi ini menggabungkan pemaparan norma K3 dengan audit lapangan langsung di area proyek.',
			'Peserta menghasilkan laporan rekomendasi perbaikan K3 yang langsung diterapkan oleh manajemen proyek.',
		),
	),
	array(
		'category' => 'seminar-iso',
		'cat_name' => 'Seminar & ISO',
		'title'    => 'Workshop Audit Internal ISO 45001:2018 & Integrasi ISO 9001:2015',
		'date'     => '28 Juli 2026',
		'city'     => 'Surabaya',
		'pax'      => '28 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-3.jpg',
		'excerpt'  => 'Simulasi audit sistem manajemen terintegrasi, latihan wawancara objektif, dan penyusunan laporan ketidaksesuaian (CAR).',
		'details'  => array(
			'Diikuti oleh para manajer mutu, koordinator HSE, dan tim auditor internal dari sektor manufaktur dan logistik Jawa Timur.',
			'Sesi role-play audit membantu peserta menguasai teknik penggalian bukti objektif sekaligus komunikasi audit yang konstruktif.',
		),
	),
	array(
		'category' => 'praktik-lapangan',
		'cat_name' => 'Praktik Lapangan',
		'title'    => 'Simulasi Tanggap Darurat Kebakaran & Pertolongan Pertama (P3K)',
		'date'     => '15 Juli 2026',
		'city'     => 'Bandung',
		'pax'      => '35 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg',
		'excerpt'  => 'Latihan operasional APAR, koordinasi tim tanggap darurat, serta simulasi stabilisasi cedera kerja pada area pabrik.',
		'details'  => array(
			'Kegiatan ini memperkuat kesiapsiagaan regu pemadam internal dan petugas P3K perusahaan dalam menghadapi situasi darurat di 10 menit pertama.',
			'Peserta mempraktikkan teknik pemadaman api awal, evakuasi terstruktur, serta resusitasi jantung paru (RJP) dasar menggunakan manekin standar.',
		),
	),
	array(
		'category' => 'in-house',
		'cat_name' => 'In-House Training',
		'title'    => 'Pelatihan Pengendalian Energi Berbahaya (LOTO) & Operator Forklift',
		'date'     => '3 Juli 2026',
		'city'     => 'Semarang',
		'pax'      => '20 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg',
		'excerpt'  => 'Pembekalan teknis isolasi energi mesin produksi dan uji keterampilan manuver aman operator gudang industri.',
		'details'  => array(
			'Diselenggarakan di kawasan industri Semarang bagi tim teknisi perawatan mesin dan operator gudang logistik.',
			'Melalui praktik pemasangan perangkat lockout-tagout dan pengecekan harian armada forklift, tingkat kepatuhan prosedur kerja aman meningkat signifikan.',
		),
	),
	array(
		'category' => 'seminar-iso',
		'cat_name' => 'Seminar & ISO',
		'title'    => 'Executive Briefing Safety Leadership & Budaya Kerja Nihil Kecelakaan',
		'date'     => '20 Juni 2026',
		'city'     => 'Yogyakarta',
		'pax'      => '42 Peserta',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-3.jpg',
		'excerpt'  => 'Forum diskusi bersama pimpinan unit kerja dan HRD mengenai peran kepemimpinan dalam membangun budaya keselamatan berkelanjutan.',
		'details'  => array(
			'Forum eksekutif ini membahas strategi menyelaraskan target produktivitas bisnis dengan indikator keselamatan proaktif (leading indicators).',
			'Setiap peserta membawa pulang rencana aksi 90 hari untuk diterapkan di divisi masing-masing.',
		),
	),
);
?>

<main id="primary" class="fc-activities-page">
	<!-- Hero -->
	<section class="fc-page-hero" style="background-image: url('<?php echo esc_url( FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg' ); ?>');">
		<div class="fc-container">
			<div class="fc-page-hero__inner">
				<p class="fc-page-hero__eyebrow"><?php esc_html_e( 'Aktivitas & Galeri', 'fresh-consultant' ); ?></p>
				<div class="fc-page-hero__heading-wrap">
					<span class="fc-page-hero__accent" aria-hidden="true"></span>
					<h1 class="fc-page-hero__title">
						<?php esc_html_e( 'Dokumentasi Pelatihan, Praktik Lapangan & In-House Training', 'fresh-consultant' ); ?>
					</h1>
				</div>
				<p class="fc-page-hero__desc">
					<?php esc_html_e( 'Lihat berbagai kegiatan pembinaan K3, workshop sertifikasi, serta sesi in-house training yang telah kami selenggarakan bersama mitra perusahaan di seluruh Indonesia.', 'fresh-consultant' ); ?>
				</p>
			</div>
		</div>
	</section>

	<!-- Activities Grid -->
	<section class="fc-page-section">
		<div class="fc-container">
			<div class="fc-pill-tabs" data-fc-pill-filter role="group" aria-label="<?php esc_attr_e( 'Filter jenis aktivitas', 'fresh-consultant' ); ?>">
				<button type="button" class="fc-pill-tab is-active" data-fc-pill-value="all" aria-pressed="true"><?php esc_html_e( 'Semua Aktivitas', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="praktik-lapangan" aria-pressed="false"><?php esc_html_e( 'Praktik Lapangan', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="in-house" aria-pressed="false"><?php esc_html_e( 'In-House Training', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="seminar-iso" aria-pressed="false"><?php esc_html_e( 'Seminar & ISO', 'fresh-consultant' ); ?></button>
			</div>

			<div class="fc-media-grid">
				<?php foreach ( $activities as $act ) : ?>
					<article
						class="fc-media-card"
						data-fc-filter-card
						data-fc-category="<?php echo esc_attr( $act['category'] ); ?>"
						data-modal-img="<?php echo esc_url( $act['image'] ); ?>"
						data-modal-badge="<?php echo esc_attr( $act['cat_name'] ); ?>"
						data-modal-meta="<?php echo esc_attr( $act['date'] . ' • ' . $act['city'] . ' • ' . $act['pax'] ); ?>"
						data-modal-title="<?php echo esc_attr( $act['title'] ); ?>"
					>
						<div class="fc-media-card__thumb-wrap">
							<img
								src="<?php echo esc_url( $act['image'] ); ?>"
								alt="<?php echo esc_attr( $act['title'] ); ?>"
								class="fc-media-card__thumb"
								width="640"
								height="400"
								loading="lazy"
							>
							<span class="fc-media-card__tag"><?php echo esc_html( $act['cat_name'] ); ?></span>
						</div>

						<div class="fc-media-card__body">
							<div class="fc-media-card__meta">
								<span class="fc-media-card__meta-item">
									<?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $act['date'] ); ?>
								</span>
								<span class="fc-media-card__meta-item">
									<?php echo fc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $act['city'] ); ?>
								</span>
								<span>• <?php echo esc_html( $act['pax'] ); ?></span>
							</div>

							<h2 class="fc-media-card__title"><?php echo esc_html( $act['title'] ); ?></h2>
							<p class="fc-media-card__excerpt"><?php echo esc_html( $act['excerpt'] ); ?></p>

							<button type="button" class="fc-media-card__action" data-fc-open-modal>
								<span><?php esc_html_e( 'Lihat Dokumentasi', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>

							<template class="fc-card-full-content">
								<?php foreach ( $act['details'] as $para ) : ?>
									<p><?php echo esc_html( $para ); ?></p>
								<?php endforeach; ?>
							</template>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- CTA -->
	<section class="fc-page-section fc-page-section--tinted">
		<div class="fc-container">
			<div class="fc-cta-banner">
				<div class="fc-cta-banner__copy">
					<h2 class="fc-cta-banner__title"><?php esc_html_e( 'Ingin Mengadakan In-House Training di Perusahaan Anda?', 'fresh-consultant' ); ?></h2>
					<p class="fc-cta-banner__desc"><?php esc_html_e( 'Jadwal, lokasi, dan studi kasus dapat disesuaikan sepenuhnya dengan kebutuhan operasional perusahaan Anda.', 'fresh-consultant' ); ?></p>
				</div>
				<div class="fc-cta-banner__actions">
					<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--white">
						<?php esc_html_e( 'Ajukan In-House Training', 'fresh-consultant' ); ?>
					</a>
					<a href="<?php echo esc_url( $archive_url ); ?>" class="fc-btn fc-btn--ghost-white">
						<?php esc_html_e( 'Lihat Katalog Program', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<!-- Activity Lightbox Modal -->
<div id="fc-content-modal" class="fc-content-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fc-modal-title">
	<div class="fc-content-modal__dialog">
		<div class="fc-content-modal__hero">
			<img id="fc-modal-img" src="" alt="">
			<button type="button" class="fc-content-modal__close" data-fc-modal-close aria-label="<?php esc_attr_e( 'Tutup dokumentasi', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<div class="fc-content-modal__body">
			<div class="fc-content-modal__meta">
				<span id="fc-modal-badge" class="fc-content-modal__badge"></span>
				<span id="fc-modal-meta"></span>
			</div>
			<h2 id="fc-modal-title" class="fc-content-modal__title"></h2>
			<div id="fc-modal-prose" class="fc-content-modal__prose"></div>
			<div class="fc-content-modal__footer">
				<a href="<?php echo esc_url( $archive_url ); ?>" class="fc-btn fc-btn--outline fc-btn--sm">
					<?php esc_html_e( 'Lihat Program Serupa', 'fresh-consultant' ); ?>
				</a>
				<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--primary fc-btn--sm">
					<?php esc_html_e( 'Jadwalkan Pelatihan', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
