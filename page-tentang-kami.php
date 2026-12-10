<?php
/**
 * Template Name: Tentang Kami
 * Template Post Type: page
 *
 * Corporate profile page for PT Fresh Galang Mandiri (Fresh Consultant).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$archive_url      = fc_get_archive_page_url();
$registration_url = fc_get_registration_page_url();
?>

<main id="primary" class="fc-about-page">
	<!-- Hero -->
	<section class="fc-page-hero" style="background-image: url('<?php echo esc_url( FC_THEME_URI . '/assets/images/pelatihan-k3-1.jpg' ); ?>');">
		<div class="fc-container">
			<div class="fc-page-hero__inner">
				<p class="fc-page-hero__eyebrow"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></p>
				<div class="fc-page-hero__heading-wrap">
					<span class="fc-page-hero__accent" aria-hidden="true"></span>
					<h1 class="fc-page-hero__title">
						<?php echo wp_kses( __( 'Mitra Pembinaan K3 &<br>Kompetensi Profesional', 'fresh-consultant' ), array( 'br' => array() ) ); ?>
					</h1>
				</div>
				<p class="fc-page-hero__desc">
					<?php esc_html_e( 'PT Fresh Galang Mandiri (Fresh Consultant) menghadirkan program pelatihan sertifikasi resmi, workshop teknis, dan pendampingan sistem manajemen ISO bagi perusahaan di seluruh Indonesia.', 'fresh-consultant' ); ?>
				</p>
			</div>
		</div>
	</section>

	<!-- Impact Stats Strip (Consistent hero height + clean liquid glass cards, zero seam) -->
	<section class="fc-stats-strip" aria-label="<?php esc_attr_e( 'Statistik Fresh Consultant', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<div class="fc-stats-grid">
				<div class="fc-stat-card">
					<div class="fc-stat-card__value">10+</div>
					<div class="fc-stat-card__label"><?php esc_html_e( 'Tahun Pengalaman Industri', 'fresh-consultant' ); ?></div>
				</div>
				<div class="fc-stat-card">
					<div class="fc-stat-card__value">30+</div>
					<div class="fc-stat-card__label"><?php esc_html_e( 'Program Pelatihan Aktif', 'fresh-consultant' ); ?></div>
				</div>
				<div class="fc-stat-card">
					<div class="fc-stat-card__value">500+</div>
					<div class="fc-stat-card__label"><?php esc_html_e( 'Perusahaan & Instansi Mitra', 'fresh-consultant' ); ?></div>
				</div>
				<div class="fc-stat-card">
					<div class="fc-stat-card__value">15.000+</div>
					<div class="fc-stat-card__label"><?php esc_html_e( 'Peserta Tersertifikasi', 'fresh-consultant' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Company Overview -->
	<section class="fc-page-section">
		<div class="fc-container">
			<div class="fc-about-split">
				<div class="fc-about-split__text">
					<p class="fc-page-section__eyebrow"><?php esc_html_e( 'Profil Perusahaan', 'fresh-consultant' ); ?></p>
					<h2 class="fc-page-section__title"><?php esc_html_e( 'PT Fresh Galang Mandiri', 'fresh-consultant' ); ?></h2>
					<p class="fc-detail-prose">
						<?php esc_html_e( 'Berbasis di Daerah Istimewa Yogyakarta, PT Fresh Galang Mandiri (Fresh Consultant) adalah lembaga pelatihan, pembinaan Keselamatan dan Kesehatan Kerja (K3), serta konsultansi manajemen mutu dan lingkungan yang berkomitmen mencetak tenaga kerja unggul, patuh regulasi, dan siap menghadapi tantangan operasional modern.', 'fresh-consultant' ); ?>
					</p>
					<p class="fc-detail-prose">
						<?php esc_html_e( 'Kami melayani berbagai sektor mulai dari konstruksi, manufaktur, pertambangan, migas, logistik, hingga layanan kesehatan dengan metode belajar interaktif — baik secara tatap muka (offline), online live webinar, hybrid, maupun in-house training yang disesuaikan dengan kebutuhan spesifik perusahaan.', 'fresh-consultant' ); ?>
					</p>
				</div>

				<div class="fc-about-split__media">
					<img
						src="<?php echo esc_url( FC_THEME_URI . '/assets/images/pelatihan-k3-2.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Pelatihan Praktik K3 Fresh Consultant', 'fresh-consultant' ); ?>"
						width="800"
						height="600"
						loading="lazy"
					>
				</div>
			</div>
		</div>
	</section>

	<!-- Visi & Misi -->
	<section class="fc-page-section fc-page-section--tinted">
		<div class="fc-container">
			<div class="fc-page-section__head">
				<p class="fc-page-section__eyebrow"><?php esc_html_e( 'Arah & Komitmen', 'fresh-consultant' ); ?></p>
				<h2 class="fc-page-section__title"><?php esc_html_e( 'Visi & Misi Kami', 'fresh-consultant' ); ?></h2>
			</div>

			<div class="fc-vm-grid">
				<div class="fc-vm-card">
					<h3 class="fc-vm-card__title"><?php esc_html_e( 'Visi', 'fresh-consultant' ); ?></h3>
					<p class="fc-detail-prose">
						<?php esc_html_e( 'Menjadi perusahaan jasa pembinaan K3, pelatihan kompetensi, dan konsultansi sistem manajemen terdepan di Indonesia yang terpercaya, adaptif, dan berkontribusi nyata dalam membangun budaya kerja nihil kecelakaan.', 'fresh-consultant' ); ?>
					</p>
				</div>

				<div class="fc-vm-card">
					<h3 class="fc-vm-card__title"><?php esc_html_e( 'Misi', 'fresh-consultant' ); ?></h3>
					<ul class="fc-vm-list">
						<li>
							<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Menyelenggarakan pelatihan berbasis standar regulasi KEMNAKER RI, BNSP, dan praktik terbaik industri.', 'fresh-consultant' ); ?></span>
						</li>
						<li>
							<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Menghadirkan instruktur praktisi berpengalaman dengan metode belajar aplikatif dan studi kasus nyata.', 'fresh-consultant' ); ?></span>
						</li>
						<li>
							<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Memberikan layanan konsultasi dan pendampingan pasca-pelatihan yang responsif bagi setiap mitra perusahaan.', 'fresh-consultant' ); ?></span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Keunggulan -->
	<section class="fc-page-section">
		<div class="fc-container">
			<div class="fc-page-section__head">
				<p class="fc-page-section__eyebrow"><?php esc_html_e( 'Mengapa Fresh Consultant', 'fresh-consultant' ); ?></p>
				<h2 class="fc-page-section__title"><?php esc_html_e( 'Keunggulan Layanan Kami', 'fresh-consultant' ); ?></h2>
			</div>

			<div class="fc-feature-grid">
				<article class="fc-feature-card">
					<span class="fc-feature-card__num">01</span>
					<h3 class="fc-feature-card__title"><?php esc_html_e( 'Instruktur Praktisi Ahli', 'fresh-consultant' ); ?></h3>
					<p class="fc-feature-card__desc"><?php esc_html_e( 'Dipandu langsung oleh praktisi HSE, auditor senior, dan tenaga pengajar tersertifikasi nasional.', 'fresh-consultant' ); ?></p>
				</article>

				<article class="fc-feature-card">
					<span class="fc-feature-card__num">02</span>
					<h3 class="fc-feature-card__title"><?php esc_html_e( 'Kurikulum Terbarui', 'fresh-consultant' ); ?></h3>
					<p class="fc-feature-card__desc"><?php esc_html_e( 'Materi selalu diselaraskan dengan peraturan perundang-undangan K3 dan standar ISO terkini.', 'fresh-consultant' ); ?></p>
				</article>

				<article class="fc-feature-card">
					<span class="fc-feature-card__num">03</span>
					<h3 class="fc-feature-card__title"><?php esc_html_e( 'Metode Fleksibel', 'fresh-consultant' ); ?></h3>
					<p class="fc-feature-card__desc"><?php esc_html_e( 'Tersedia kelas reguler Online, Tatap Muka di berbagai kota besar, hingga In-House Training.', 'fresh-consultant' ); ?></p>
				</article>

				<article class="fc-feature-card">
					<span class="fc-feature-card__num">04</span>
					<h3 class="fc-feature-card__title"><?php esc_html_e( 'Layanan Terintegrasi', 'fresh-consultant' ); ?></h3>
					<p class="fc-feature-card__desc"><?php esc_html_e( 'Pendampingan penuh dari pendaftaran, pemberkasan sertifikat, hingga evaluasi kompetensi.', 'fresh-consultant' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<!-- Legalitas & Sertifikasi -->
	<section class="fc-page-section fc-page-section--tinted">
		<div class="fc-container">
			<div class="fc-page-section__head">
				<p class="fc-page-section__eyebrow"><?php esc_html_e( 'Kredibilitas & Akreditasi', 'fresh-consultant' ); ?></p>
				<h2 class="fc-page-section__title"><?php esc_html_e( 'Terdaftar & Tersertifikasi Resmi', 'fresh-consultant' ); ?></h2>
			</div>

			<div class="fc-cred-row">
				<div class="fc-cred-card">
					<div class="fc-cred-card__top">
						<div class="fc-cred-card__badge">
							<img src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-alpk3.svg' ); ?>" alt="ALPK3 Indonesia" width="144" height="44">
						</div>
						<span class="fc-cred-card__pill"><?php esc_html_e( 'Terdaftar Resmi', 'fresh-consultant' ); ?></span>
					</div>
					<div>
						<h3 class="fc-cred-card__title">ALPK3 Indonesia</h3>
						<p class="fc-cred-card__desc"><?php esc_html_e( 'Anggota resmi Asosiasi Lembaga Pelatihan K3 Indonesia.', 'fresh-consultant' ); ?></p>
					</div>
				</div>

				<div class="fc-cred-card">
					<div class="fc-cred-card__top">
						<div class="fc-cred-card__badge">
							<img src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-9001.svg' ); ?>" alt="ISO 9001:2015" width="44" height="44">
						</div>
						<span class="fc-cred-card__pill"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
					</div>
					<div>
						<h3 class="fc-cred-card__title">ISO 9001:2015</h3>
						<p class="fc-cred-card__desc"><?php esc_html_e( 'Tersertifikasi Sistem Manajemen Mutu layanan pelatihan.', 'fresh-consultant' ); ?></p>
					</div>
				</div>

				<div class="fc-cred-card">
					<div class="fc-cred-card__top">
						<div class="fc-cred-card__badge">
							<img src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-45001.svg' ); ?>" alt="ISO 45001:2018" width="44" height="44">
						</div>
						<span class="fc-cred-card__pill"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
					</div>
					<div>
						<h3 class="fc-cred-card__title">ISO 45001:2018</h3>
						<p class="fc-cred-card__desc"><?php esc_html_e( 'Tersertifikasi Sistem Manajemen Keselamatan & Kesehatan Kerja.', 'fresh-consultant' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA -->
	<section class="fc-page-section">
		<div class="fc-container">
			<div class="fc-cta-banner">
				<div class="fc-cta-banner__copy">
					<h2 class="fc-cta-banner__title"><?php esc_html_e( 'Siap Meningkatkan Kompetensi Tim Anda?', 'fresh-consultant' ); ?></h2>
					<p class="fc-cta-banner__desc"><?php esc_html_e( 'Jelajahi katalog program sertifikasi & non-sertifikasi kami atau jadwalkan konsultasi pelatihan in-house bersama tim Fresh Consultant.', 'fresh-consultant' ); ?></p>
				</div>
				<div class="fc-cta-banner__actions">
					<a href="<?php echo esc_url( $archive_url ); ?>" class="fc-btn fc-btn--white">
						<?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?>
					</a>
					<a href="<?php echo esc_url( $registration_url ); ?>" class="fc-btn fc-btn--ghost-white">
						<?php esc_html_e( 'Daftar Sekarang', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
