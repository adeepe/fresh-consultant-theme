<?php
/**
 * Theme Footer Template
 * Matches Design 1.1, 1.2, and 1.3 dark navy footer specification.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$registration_url = fc_get_registration_page_url();
$tentang_url      = fc_get_page_url( 'tentang-kami', 'page-tentang-kami.php' );
$artikel_url      = fc_get_page_url( 'artikel', 'page-artikel.php' );
$aktivitas_url    = fc_get_page_url( 'aktivitas', 'page-aktivitas.php' );
?>
<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__top">
			<!-- Column 1: Company Info & Certifications -->
			<div class="fc-footer__col fc-footer__col--brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Fresh Consultant', 'fresh-consultant' ); ?>">
					<img
						src="<?php echo esc_url( FC_THEME_URI . '/assets/images/logo_white.svg' ); ?>"
						alt="Fresh Consultant"
						class="fc-footer__logo"
						width="106"
						height="54"
					>
				</a>

				<p class="fc-footer__company">PT FRESH GALANG MANDIRI</p>

				<p class="fc-footer__address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>

				<div class="fc-footer__credentials">
					<div class="fc-footer__cred-group">
						<span class="fc-footer__cred-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<div class="fc-footer__cred-badges">
							<img
								src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-alpk3.svg' ); ?>"
								alt="ALPK3 Indonesia"
								width="132"
								height="40"
								loading="lazy"
							>
						</div>
					</div>

					<div class="fc-footer__cred-group">
						<span class="fc-footer__cred-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<div class="fc-footer__cred-badges">
							<img
								src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-9001.svg' ); ?>"
								alt="ISO 9001:2015 Certified"
								width="40"
								height="40"
								loading="lazy"
							>
							<img
								src="<?php echo esc_url( FC_THEME_URI . '/assets/images/badge-iso-45001.svg' ); ?>"
								alt="ISO 45001:2018 Certified"
								width="40"
								height="40"
								loading="lazy"
							>
						</div>
					</div>
				</div>
			</div>

			<!-- Column 2: Navigation -->
			<div class="fc-footer__col">
				<h2 class="fc-footer__col-title"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'fc-footer__nav',
						)
					);
				} else {
					?>
					<ul class="fc-footer__nav">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $tentang_url ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $registration_url ); ?>"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $artikel_url ); ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $aktivitas_url ); ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Column 3: Contact Info -->
			<div class="fc-footer__col">
				<h2 class="fc-footer__col-title"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
				<div class="fc-footer__contacts">
					<div class="fc-footer__contact-item">
						<span class="fc-footer__contact-icon">
							<?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<div>
							<div class="fc-footer__contact-label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></div>
							<a class="fc-footer__contact-value" href="tel:+622744221986">(0274) 422-1986</a>
						</div>
					</div>

					<div class="fc-footer__contact-item">
						<span class="fc-footer__contact-icon">
							<?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<div>
							<div class="fc-footer__contact-label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></div>
							<a class="fc-footer__contact-value" href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Bottom Copyright & Socials -->
		<div class="fc-footer__bottom">
			<p class="fc-footer__copyright">
				Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI
			</p>
			<div class="fc-footer__socials" aria-label="<?php esc_attr_e( 'Media Sosial', 'fresh-consultant' ); ?>">
				<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="fc-social-btn" aria-label="LinkedIn">
					<?php echo fc_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="fc-social-btn" aria-label="Instagram">
					<?php echo fc_icon( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="fc-social-btn" aria-label="Facebook">
					<?php echo fc_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="fc-social-btn" aria-label="YouTube">
					<?php echo fc_icon( 'youtube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="fc-social-btn" aria-label="TikTok">
					<?php echo fc_icon( 'tiktok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
	</div>
</footer>

<!-- Floating Toast Notifications Stack -->
<div id="fc-toast-stack" class="fc-toast-stack" aria-live="polite" aria-atomic="true"></div>

<!-- Back to Top Button -->
<button type="button" id="fc-back-to-top" class="fc-back-to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'fresh-consultant' ); ?>">
	<?php echo fc_icon( 'chevron-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
