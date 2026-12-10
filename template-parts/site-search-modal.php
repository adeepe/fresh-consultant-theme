<?php
/**
 * Site Search Modal triggered by header search icon.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="fc-search-modal" data-fc-search-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fc-search-modal-title">
	<div class="fc-search-modal__dialog">
		<div class="fc-search-modal__head">
			<h2 id="fc-search-modal-title" class="fc-search-modal__title">
				<?php esc_html_e( 'Cari Program Pelatihan', 'fresh-consultant' ); ?>
			</h2>
			<button type="button" class="fc-search-modal__close" data-fc-search-close aria-label="<?php esc_attr_e( 'Tutup pencarian', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<form class="fc-search-modal__form" method="get" action="<?php echo esc_url( fc_get_archive_page_url() ); ?>">
			<label for="fc-modal-search-field" class="sr-only"><?php esc_html_e( 'Kata kunci pelatihan', 'fresh-consultant' ); ?></label>
			<input
				id="fc-modal-search-field"
				type="search"
				name="q"
				class="fc-input"
				placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
				required
			>
			<button type="submit" class="fc-btn fc-btn--primary">
				<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
			</button>
		</form>
	</div>
</div>
