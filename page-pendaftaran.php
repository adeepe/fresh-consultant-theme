<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Template Post Type: page
 *
 * 3-Step Registration Wizard Page (Matches Design 1.3).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Pre-fill training title when navigated from a Single Pelatihan CTA.
$prefill_pelatihan = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// Fetch active trainings for datalist autocomplete.
$pelatihan_options = get_posts(
	array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 60,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'fields'         => 'ids',
	)
);
?>

<main id="primary" class="fc-registration-page">
	<div class="fc-container">
		<div class="fc-wizard-card">
			<!-- Left Dark Navy Panel -->
			<aside class="fc-wizard__aside">
				<div class="fc-wizard__aside-content">
					<h1 class="fc-wizard__aside-title">
						<?php echo wp_kses( __( 'Pendaftaran<br>Pelatihan', 'fresh-consultant' ), array( 'br' => array() ) ); ?>
					</h1>
					<p class="fc-wizard__aside-subtitle">
						<?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?>
					</p>
				</div>

				<div class="fc-wizard__aside-media">
					<img
						src="<?php echo esc_url( FC_THEME_URI . '/assets/images/form-engineer.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Instruktur K3 Fresh Consultant', 'fresh-consultant' ); ?>"
						width="742"
						height="710"
					>
				</div>
			</aside>

			<!-- Right 3-Step Form Panel -->
			<section class="fc-wizard__main" aria-labelledby="fc-wizard-title">
				<div id="fc-wizard-header-block">
					<h2 id="fc-wizard-title" class="fc-wizard__heading">
						<?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?>
					</h2>

					<div class="fc-wizard__progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1">
						<span class="fc-wizard__progress-bar is-active" data-fc-progress-bar="1"></span>
						<span class="fc-wizard__progress-bar" data-fc-progress-bar="2"></span>
						<span class="fc-wizard__progress-bar" data-fc-progress-bar="3"></span>
					</div>

					<div class="fc-wizard__step-meta">
						<span id="fc-wizard-step-counter"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
						<span id="fc-wizard-step-label"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
					</div>
				</div>

				<div id="fc-wizard-alert" class="fc-alert" role="alert" aria-live="polite" style="margin-bottom: 16px;"></div>

				<form id="fc-registration-wizard-form" class="fc-wizard__form" novalidate>
					<!-- STEP 1: Informasi Pelatihan (Exact Design 1.3 Fields) -->
					<div class="fc-wizard__step is-active" data-fc-step="1">
						<h3 class="fc-wizard__step-title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

						<div class="fc-wizard__row">
							<div class="fc-field">
								<label for="fc-wiz-pelatihan" class="fc-label">
									<?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?>
								</label>
								<input
									id="fc-wiz-pelatihan"
									type="text"
									name="pelatihan"
									list="fc-pelatihan-datalist"
									class="fc-input"
									value="<?php echo esc_attr( $prefill_pelatihan ); ?>"
									placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>"
								>
								<datalist id="fc-pelatihan-datalist">
									<?php foreach ( $pelatihan_options as $opt_id ) : ?>
										<option value="<?php echo esc_attr( get_the_title( $opt_id ) ); ?>"></option>
									<?php endforeach; ?>
								</datalist>
								<span class="fc-field__error"></span>
							</div>

							<div class="fc-field">
								<label for="fc-wiz-peserta" class="fc-label">
									<?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?>
								</label>
								<input
									id="fc-wiz-peserta"
									type="text"
									name="peserta"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>"
								>
								<span class="fc-field__error"></span>
							</div>
						</div>

						<div class="fc-wizard__row fc-wizard__row--single">
							<div class="fc-field">
								<label for="fc-wiz-perusahaan" class="fc-label">
									<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
								</label>
								<input
									id="fc-wiz-perusahaan"
									type="text"
									name="perusahaan"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>"
									data-error-msg="<?php esc_attr_e( 'Nama perusahaan wajib diisi.', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field__error"></span>
							</div>
						</div>

						<div class="fc-wizard__actions fc-wizard__actions--end">
							<button type="button" class="fc-btn fc-btn--primary" data-fc-next>
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</div>

					<!-- STEP 2: Data Kontak & PIC -->
					<div class="fc-wizard__step" data-fc-step="2">
						<h3 class="fc-wizard__step-title"><?php esc_html_e( 'Data Kontak & Penanggung Jawab', 'fresh-consultant' ); ?></h3>

						<div class="fc-wizard__row">
							<div class="fc-field">
								<label for="fc-wiz-nama" class="fc-label">
									<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
								</label>
								<input
									id="fc-wiz-nama"
									type="text"
									name="nama"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>"
									data-error-msg="<?php esc_attr_e( 'Nama lengkap wajib diisi.', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field__error"></span>
							</div>

							<div class="fc-field">
								<label for="fc-wiz-jabatan" class="fc-label">
									<?php esc_html_e( 'Jabatan / Divisi', 'fresh-consultant' ); ?>
								</label>
								<input
									id="fc-wiz-jabatan"
									type="text"
									name="jabatan"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Contoh : HRD / HSE Manager', 'fresh-consultant' ); ?>"
								>
								<span class="fc-field__error"></span>
							</div>
						</div>

						<div class="fc-wizard__row">
							<div class="fc-field">
								<label for="fc-wiz-email" class="fc-label">
									<?php esc_html_e( 'Email', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
								</label>
								<input
									id="fc-wiz-email"
									type="email"
									name="email"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Masukkan alamat email aktif', 'fresh-consultant' ); ?>"
									data-error-msg="<?php esc_attr_e( 'Alamat email wajib diisi.', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field__error"></span>
							</div>

							<div class="fc-field">
								<label for="fc-wiz-hp" class="fc-label">
									<?php esc_html_e( 'No. HP / WhatsApp', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
								</label>
								<input
									id="fc-wiz-hp"
									type="tel"
									name="hp"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Contoh : 0812-3456-7890', 'fresh-consultant' ); ?>"
									data-error-msg="<?php esc_attr_e( 'Nomor HP / WhatsApp wajib diisi.', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field__error"></span>
							</div>
						</div>

						<div class="fc-wizard__actions">
							<button type="button" class="fc-btn fc-btn--outline" data-fc-prev>
								<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
							</button>
							<button type="button" class="fc-btn fc-btn--primary" data-fc-next>
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</div>

					<!-- STEP 3: Preferensi Jadwal & Konfirmasi -->
					<div class="fc-wizard__step" data-fc-step="3">
						<h3 class="fc-wizard__step-title"><?php esc_html_e( 'Detail Pelaksanaan & Konfirmasi', 'fresh-consultant' ); ?></h3>

						<div class="fc-wizard__row">
							<div class="fc-field">
								<label for="fc-wiz-metode" class="fc-label">
									<?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?><span class="fc-label__req">*</span>
								</label>
								<div class="fc-wizard__select-wrap">
									<select
										id="fc-wiz-metode"
										name="metode"
										class="fc-select"
										data-error-msg="<?php esc_attr_e( 'Pilih metode pelatihan.', 'fresh-consultant' ); ?>"
										required
									>
										<option value=""><?php esc_html_e( 'Pilih metode pelaksanaan', 'fresh-consultant' ); ?></option>
										<option value="Online"><?php esc_html_e( 'Online (Live Webinar / LMS)', 'fresh-consultant' ); ?></option>
										<option value="Tatap Muka (Offline)"><?php esc_html_e( 'Tatap Muka (Offline)', 'fresh-consultant' ); ?></option>
										<option value="In-House Training"><?php esc_html_e( 'In-House Training di Perusahaan', 'fresh-consultant' ); ?></option>
										<option value="Hybrid"><?php esc_html_e( 'Hybrid (Online & Praktik)', 'fresh-consultant' ); ?></option>
									</select>
									<?php echo fc_icon( 'chevron-down', 'fc-wizard__select-chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
								<span class="fc-field__error"></span>
							</div>

							<div class="fc-field">
								<label for="fc-wiz-lokasi" class="fc-label">
									<?php esc_html_e( 'Rencana Lokasi / Kota', 'fresh-consultant' ); ?>
								</label>
								<input
									id="fc-wiz-lokasi"
									type="text"
									name="lokasi"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Contoh : Yogyakarta / Jakarta', 'fresh-consultant' ); ?>"
								>
							</div>
						</div>

						<div class="fc-wizard__row fc-wizard__row--single">
							<div class="fc-field">
								<label for="fc-wiz-tanggal" class="fc-label">
									<?php esc_html_e( 'Rencana Tanggal / Bulan Pelaksanaan', 'fresh-consultant' ); ?>
								</label>
								<input
									id="fc-wiz-tanggal"
									type="text"
									name="tanggal"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Contoh : Minggu ke-2 September 2026', 'fresh-consultant' ); ?>"
								>
							</div>
						</div>

						<div class="fc-wizard__row fc-wizard__row--single">
							<div class="fc-field">
								<label for="fc-wiz-pesan" class="fc-label">
									<?php esc_html_e( 'Catatan Tambahan', 'fresh-consultant' ); ?>
								</label>
								<textarea
									id="fc-wiz-pesan"
									name="pesan"
									class="fc-textarea"
									rows="2"
									placeholder="<?php esc_attr_e( 'Tuliskan kebutuhan khusus atau pertanyaan Anda (opsional)', 'fresh-consultant' ); ?>"
								></textarea>
							</div>
						</div>

						<div class="fc-wizard__summary">
							<p class="fc-wizard__summary-title"><?php esc_html_e( 'Ringkasan Pendaftaran', 'fresh-consultant' ); ?></p>
							<div class="fc-wizard__summary-grid">
								<div>
									<span class="fc-wizard__summary-label"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></span>
									<span class="fc-wizard__summary-val" data-fc-summary="pelatihan">-</span>
								</div>
								<div>
									<span class="fc-wizard__summary-label"><?php esc_html_e( 'Perusahaan', 'fresh-consultant' ); ?></span>
									<span class="fc-wizard__summary-val" data-fc-summary="perusahaan">-</span>
								</div>
								<div>
									<span class="fc-wizard__summary-label"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></span>
									<span class="fc-wizard__summary-val" data-fc-summary="peserta">-</span>
								</div>
								<div>
									<span class="fc-wizard__summary-label"><?php esc_html_e( 'Penanggung Jawab (PIC)', 'fresh-consultant' ); ?></span>
									<span class="fc-wizard__summary-val" data-fc-summary="pic">-</span>
								</div>
							</div>
						</div>

						<div class="fc-wizard__actions">
							<button type="button" class="fc-btn fc-btn--outline" data-fc-prev>
								<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
							</button>
							<button type="submit" id="fc-wizard-submit-btn" class="fc-btn fc-btn--primary">
								<span><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</div>
				</form>

				<!-- Success State -->
				<div id="fc-wizard-success" class="fc-wizard__success" role="status" aria-live="polite">
					<span class="fc-wizard__success-icon">
						<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<h3 class="fc-wizard__success-title"><?php esc_html_e( 'Pendaftaran Berhasil Dikirim!', 'fresh-consultant' ); ?></h3>
					<span id="fc-wizard-success-code" class="fc-wizard__success-code"></span>
					<p id="fc-wizard-success-desc" class="fc-wizard__success-desc"></p>
					<div class="fc-wizard__success-actions">
						<button type="button" id="fc-wizard-reset-btn" class="fc-btn fc-btn--outline">
							<?php esc_html_e( 'Daftarkan Program Lainnya', 'fresh-consultant' ); ?>
						</button>
						<a href="<?php echo esc_url( fc_get_archive_page_url() ); ?>" class="fc-btn fc-btn--primary">
							<?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?>
						</a>
					</div>
				</div>
			</section>
		</div>
	</div>
</main>

<?php
get_footer();
