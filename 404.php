<?php
/**
 * 404 Not Found Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="fc-404">
	<div class="fc-container">
		<p class="fc-404__code">404</p>
		<h1 class="fc-404__title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'fresh-consultant' ); ?></h1>
		<p class="fc-404__desc">
			<?php esc_html_e( 'Maaf, halaman atau program pelatihan yang Anda cari tidak tersedia atau telah dipindahkan.', 'fresh-consultant' ); ?>
		</p>
		<a href="<?php echo esc_url( fc_get_archive_page_url() ); ?>" class="fc-btn fc-btn--primary">
			<?php esc_html_e( 'Kembali ke Program Pelatihan', 'fresh-consultant' ); ?>
		</a>
	</div>
</main>

<?php
get_footer();
