<?php
/**
 * Template Name: Artikel
 * Template Post Type: page
 *
 * Articles & HSE Insights page with interactive category filters and Reader Modal.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$archive_url      = fc_get_archive_page_url();
$registration_url = fc_get_registration_page_url();

$articles = array(
	array(
		'category' => 'k3-safety',
		'cat_name' => 'K3 & Safety',
		'title'    => '5 Prinsip Utama Bekerja Aman pada Ketinggian Sesuai Standar TKBT',
		'date'     => '10 Agustus 2026',
		'read'     => '4 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg',
		'excerpt'  => 'Mengenali hierarki pengendalian bahaya jatuh, pemilihan full-body harness yang tepat, serta perhitungan faktor jatuh sebelum memulai pekerjaan konstruksi.',
		'content'  => array(
			'Pekerjaan di ketinggian termasuk salah satu aktivitas dengan tingkat risiko paling tinggi pada sektor konstruksi, pemeliharaan gedung, maupun utilitas industri. Langkah pencegahan paling efektif selalu dimulai dari perencanaan kerja yang matang sebelum personel naik ke struktur bangunan.',
			'Pertama, terapkan hierarki pengendalian risiko dengan memprioritaskan eliminasi pekerjaan di ketinggian apabila memungkinkan, dilanjutkan dengan sistem pelindung kolektif seperti pagar pengaman (guardrail) dan perancah bersertifikat.',
			'Kedua, pastikan setiap tenaga kerja memeriksa kondisi full-body harness, lanyard, absorber, serta titik tambat (anchor point) sebelum digunakan. Sertifikasi TKBT Tingkat 2 membekali pekerja dengan kemampuan inspeksi peralatan dan teknik penyelamatan darurat secara terstruktur.',
		),
	),
	array(
		'category' => 'regulasi',
		'cat_name' => 'Regulasi',
		'title'    => 'Panduan Persiapan Audit SMK3 PP No. 50 Tahun 2012 untuk Perusahaan',
		'date'     => '2 Agustus 2026',
		'read'     => '5 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-3.jpg',
		'excerpt'  => 'Pahami kewajiban penerapan 166 kriteria SMK3, dokumentasi wajib yang diperiksa auditor, serta tips menyusun rencana tindakan perbaikan yang terukur.',
		'content'  => array(
			'Perusahaan yang mempekerjakan minimal 100 orang tenaga kerja atau memiliki tingkat potensi bahaya tinggi diwajibkan menerapkan Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) berdasarkan PP No. 50 Tahun 2012.',
			'Persiapan audit bukan sekadar melengkapi dokumen administratif, melainkan memastikan bukti implementasi di lapangan berjalan konsisten — mulai dari komitmen kebijakan K3, identifikasi bahaya HIRADC, pelatihan personel kompeten, hingga evaluasi kinerja berkala.',
			'Melalui pembekalan Auditor Internal SMK3, tim internal perusahaan dapat melakukan simulasi audit terlebih dahulu untuk menutup celah temuan minor maupun mayor sebelum penilaian eksternal berlangsung.',
		),
	),
	array(
		'category' => 'iso-manajemen',
		'cat_name' => 'ISO & Manajemen',
		'title'    => 'Integrasi ISO 9001:2015 dan ISO 45001:2018 untuk Efisiensi Operasional',
		'date'     => '24 Juli 2026',
		'read'     => '4 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-3.jpg',
		'excerpt'  => 'Struktur Annex SL memungkinkan perusahaan menggabungkan manajemen mutu dan keselamatan kerja dalam satu sistem audit yang lebih hemat waktu dan biaya.',
		'content'  => array(
			'Banyak organisasi kini menerapkan Sistem Manajemen Terintegrasi (Integrated Management System) yang menyatukan ISO 9001:2015 (Mutu) dan ISO 45001:2018 (K3). Kesamaan struktur klausul Annex SL mempermudah penyelarasan dokumen kebijakan, sasaran, hingga tinjauan manajemen.',
			'Keuntungan utama integrasi ini meliputi berkurangnya duplikasi prosedur kerja, jadwal audit internal yang lebih ringkas, serta meningkatnya kepedulian lintas divisi bahwa mutu produk tidak dapat dipisahkan dari keselamatan pekerja.',
			'Langkah awal yang disarankan adalah melakukan pemetaan klausul bersama (gap analysis) dan melibatkan perwakilan tiap departemen dalam pelatihan pemahaman standar terintegrasi.',
		),
	),
	array(
		'category' => 'tips-lapangan',
		'cat_name' => 'Tips Lapangan',
		'title'    => 'Cara Menyusun Job Safety Analysis (JSA) yang Praktis & Mudah Dipahami',
		'date'     => '16 Juli 2026',
		'read'     => '3 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg',
		'excerpt'  => 'Hindari JSA yang hanya menjadi formalitas kertas: pelajari 4 langkah menyusun analisis tahapan kerja bersama operator lapangan agar benar-benar mencegah insiden.',
		'content'  => array(
			'Job Safety Analysis (JSA) yang efektif disusun dengan melibatkan pekerja yang benar-benar menjalankan tugas di lapangan, bukan hanya ditulis di ruang kantor. Libatkan operator untuk memecah aktivitas menjadi urutan langkah kerja yang spesifik dan ringkas.',
			'Pada setiap langkah, identifikasi potensi bahaya seperti titik jepit, paparan listrik, material jatuh, atau postur ergonomi yang tidak aman. Selanjutnya tentukan langkah pengendalian konkret beserta APD spesifik yang wajib dipakai.',
			'Sampaikan poin utama JSA dalam sesi safety briefing harian (toolbox meeting) selama 5 menit sebelum shift dimulai agar seluruh tim memahami peran keselamatan masing-masing.',
		),
	),
	array(
		'category' => 'k3-safety',
		'cat_name' => 'K3 & Safety',
		'title'    => 'Pentingnya Prosedur Lockout Tagout (LOTO) saat Perawatan Mesin Industri',
		'date'     => '7 Juli 2026',
		'read'     => '4 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg',
		'excerpt'  => 'Pelepasan energi tak terduga merupakan penyebab umum kecelakaan fatal saat maintenance. Begini tahapan isolasi energi yang aman di lantai pabrik.',
		'content'  => array(
			'Ketika teknisi melakukan perbaikan atau pembersihan mesin, mematikan tombol stop saja tidak cukup untuk menjamin keselamatan. Energi tersimpan berupa tekanan hidrolik, pneumatik, gravitasi, maupun arus listrik dapat aktif secara tidak sengaja.',
			'Prosedur Lockout Tagout (LOTO) memastikan setiap sumber energi diisolasi, dikunci menggunakan gembok personal, diberi label identitas jelas, serta diverifikasi kondisinya dalam keadaan nol energi (zero energy verification) sebelum pekerjaan dimulai.',
			'Konsistensi pelatihan LOTO bagi tim maintenance dan operator produksi terbukti menekan risiko kecelakaan berat secara drastis.',
		),
	),
	array(
		'category' => 'regulasi',
		'cat_name' => 'Regulasi',
		'title'    => 'Perbedaan Sertifikasi KEMNAKER RI dan BNSP: Mana yang Dibutuhkan Perusahaan?',
		'date'     => '29 Juni 2026',
		'read'     => '5 menit baca',
		'image'    => FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg',
		'excerpt'  => 'Memahami perbedaan landasan hukum, masa berlaku lisensi, serta kriteria pemilihan program sertifikasi yang paling sesuai bagi kebutuhan SDM Anda.',
		'content'  => array(
			'Banyak tim HRD dan HSE masih sering menanyakan perbedaan antara sertifikasi yang diterbitkan Kementerian Ketenagakerjaan (KEMNAKER RI) dan Badan Nasional Sertifikasi Profesi (BNSP). Keduanya diakui secara nasional, namun memiliki fokus penekanan yang berbeda.',
			'Pembinaan KEMNAKER RI berfokus pada pemenuhan kewenangan dan norma hukum keselamatan kerja di tempat kerja (misalnya SKP Ahli K3 Umum, Lisensi TKBT, SIO Operator Forklift/Crane). Sementara itu, sertifikasi BNSP berfokus pada uji pengakuan kompetensi profesi berbasis SKKNI melalui Lembaga Sertifikasi Profesi (LSP).',
			'Fresh Consultant siap membantu perusahaan memetakan matriks pelatihan karyawan agar sesuai regulasi proyek maupun tender industri.',
		),
	),
);
?>

<main id="primary" class="fc-articles-page">
	<!-- Hero -->
	<section class="fc-page-hero" style="background-image: url('<?php echo esc_url( FC_THEME_URI . '/assets/images/pelatihan-k3-3.jpg' ); ?>');">
		<div class="fc-container">
			<div class="fc-page-hero__inner">
				<p class="fc-page-hero__eyebrow"><?php esc_html_e( 'Artikel & Edukasi', 'fresh-consultant' ); ?></p>
				<div class="fc-page-hero__heading-wrap">
					<span class="fc-page-hero__accent" aria-hidden="true"></span>
					<h1 class="fc-page-hero__title">
						<?php esc_html_e( 'Wawasan K3, Regulasi, dan Sistem Manajemen Industri', 'fresh-consultant' ); ?>
					</h1>
				</div>
				<p class="fc-page-hero__desc">
					<?php esc_html_e( 'Kumpulan artikel praktis dari tim instruktur dan konsultan Fresh Consultant untuk membantu perusahaan meningkatkan standar keselamatan dan produktivitas kerja.', 'fresh-consultant' ); ?>
				</p>
			</div>
		</div>
	</section>

	<!-- Articles Grid -->
	<section class="fc-page-section">
		<div class="fc-container">
			<div class="fc-pill-tabs" data-fc-pill-filter role="group" aria-label="<?php esc_attr_e( 'Filter kategori artikel', 'fresh-consultant' ); ?>">
				<button type="button" class="fc-pill-tab is-active" data-fc-pill-value="all" aria-pressed="true"><?php esc_html_e( 'Semua Artikel', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="k3-safety" aria-pressed="false"><?php esc_html_e( 'K3 & Safety', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="regulasi" aria-pressed="false"><?php esc_html_e( 'Regulasi', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="iso-manajemen" aria-pressed="false"><?php esc_html_e( 'ISO & Manajemen', 'fresh-consultant' ); ?></button>
				<button type="button" class="fc-pill-tab" data-fc-pill-value="tips-lapangan" aria-pressed="false"><?php esc_html_e( 'Tips Lapangan', 'fresh-consultant' ); ?></button>
			</div>

			<div class="fc-media-grid">
				<?php foreach ( $articles as $article ) : ?>
					<article
						class="fc-media-card"
						data-fc-filter-card
						data-fc-category="<?php echo esc_attr( $article['category'] ); ?>"
						data-modal-img="<?php echo esc_url( $article['image'] ); ?>"
						data-modal-badge="<?php echo esc_attr( $article['cat_name'] ); ?>"
						data-modal-meta="<?php echo esc_attr( $article['date'] . ' • ' . $article['read'] ); ?>"
						data-modal-title="<?php echo esc_attr( $article['title'] ); ?>"
					>
						<div class="fc-media-card__thumb-wrap">
							<img
								src="<?php echo esc_url( $article['image'] ); ?>"
								alt="<?php echo esc_attr( $article['title'] ); ?>"
								class="fc-media-card__thumb"
								width="640"
								height="400"
								loading="lazy"
							>
							<span class="fc-media-card__tag"><?php echo esc_html( $article['cat_name'] ); ?></span>
						</div>

						<div class="fc-media-card__body">
							<div class="fc-media-card__meta">
								<span class="fc-media-card__meta-item">
									<?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $article['date'] ); ?>
								</span>
								<span>•</span>
								<span><?php echo esc_html( $article['read'] ); ?></span>
							</div>

							<h2 class="fc-media-card__title"><?php echo esc_html( $article['title'] ); ?></h2>
							<p class="fc-media-card__excerpt"><?php echo esc_html( $article['excerpt'] ); ?></p>

							<button type="button" class="fc-media-card__action" data-fc-open-modal>
								<span><?php esc_html_e( 'Baca Selengkapnya', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>

							<template class="fc-card-full-content">
								<?php foreach ( $article['content'] as $para ) : ?>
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
					<h2 class="fc-cta-banner__title"><?php esc_html_e( 'Butuh Pelatihan Terkait Topik Ini?', 'fresh-consultant' ); ?></h2>
					<p class="fc-cta-banner__desc"><?php esc_html_e( 'Konsultasikan kebutuhan pelatihan K3 atau sertifikasi ISO perusahaan Anda bersama tim Fresh Consultant.', 'fresh-consultant' ); ?></p>
				</div>
				<div class="fc-cta-banner__actions">
					<a href="<?php echo esc_url( $archive_url ); ?>" class="fc-btn fc-btn--white">
						<?php esc_html_e( 'Jelajahi Program', 'fresh-consultant' ); ?>
					</a>
					<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--ghost-white">
						<?php esc_html_e( 'Hubungi Konsultan', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<!-- Article Reader Modal -->
<div id="fc-content-modal" class="fc-content-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fc-modal-title">
	<div class="fc-content-modal__dialog">
		<div class="fc-content-modal__hero">
			<img id="fc-modal-img" src="" alt="">
			<button type="button" class="fc-content-modal__close" data-fc-modal-close aria-label="<?php esc_attr_e( 'Tutup artikel', 'fresh-consultant' ); ?>">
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
					<?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?>
				</a>
				<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--primary fc-btn--sm">
					<?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
