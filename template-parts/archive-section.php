<?php
/**
 * Reusable Archive Section Grid + Pagination Component
 * Rendered on initial PHP load and refreshed dynamically via AJAX.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$query       = isset( $args['query'] ) ? $args['query'] : null;
$section_key = isset( $args['section_key'] ) ? $args['section_key'] : 'sertifikasi';
$paged       = isset( $args['paged'] ) ? (int) $args['paged'] : 1;
$filters     = isset( $args['filters'] ) ? (array) $args['filters'] : array();

if ( ! $query instanceof WP_Query ) {
	return;
}
?>

<?php if ( $query->have_posts() ) : ?>
	<div class="fc-cards-grid">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			get_template_part( 'template-parts/card-pelatihan' );
		endwhile;
		?>
	</div>

	<?php
	echo fc_render_pagination( $paged, (int) $query->max_num_pages, $section_key, $filters ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
<?php else : ?>
	<div class="fc-empty-state">
		<p class="fc-empty-state__title"><?php esc_html_e( 'Belum ada program pelatihan yang sesuai filter.', 'fresh-consultant' ); ?></p>
		<p class="fc-empty-state__desc"><?php esc_html_e( 'Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh program tersedia.', 'fresh-consultant' ); ?></p>
		<button type="button" class="fc-btn fc-btn--outline fc-btn--sm" data-fc-reset-filters>
			<?php esc_html_e( 'Reset Filter', 'fresh-consultant' ); ?>
		</button>
	</div>
<?php endif; ?>
