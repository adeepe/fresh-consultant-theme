<?php
/**
 * Reusable Pelatihan Card Component
 * Used in Archive Sertifikasi, Archive Non-Sertifikasi, and Single Related section.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id      = get_the_ID();
$permalink    = get_permalink( $post_id );
$title        = get_the_title( $post_id );
$image_url    = fc_get_pelatihan_image_url( $post_id, 'fc-card-thumb' );
$method_badge = fc_get_method_badge_label( $post_id );
$kategori     = fc_get_primary_term_name( $post_id, 'kategori_pelatihan', 'K3 & Safety' );
$lokasi       = fc_get_primary_term_name( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );
$tanggal      = get_post_meta( $post_id, '_fc_tanggal_label', true );
$tanggal      = $tanggal ? $tanggal : '12 September 2026';
?>
<article class="fc-card">
	<a href="<?php echo esc_url( $permalink ); ?>" class="fc-card__link" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="fc-card__media">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
				class="fc-card__thumb"
				width="224"
				height="184"
				loading="lazy"
			>
			<span class="fc-card__badge"><?php echo esc_html( $method_badge ); ?></span>
		</div>

		<div class="fc-card__body">
			<h3 class="fc-card__title"><?php echo esc_html( $title ); ?></h3>

			<div class="fc-card__meta">
				<span><?php echo esc_html( $kategori ); ?></span>
				<span class="fc-card__sep" aria-hidden="true">|</span>
				<span><?php echo esc_html( $lokasi ); ?></span>
			</div>

			<div class="fc-card__date">
				<?php echo fc_icon( 'calendar', 'fc-card__date-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $tanggal ); ?></span>
			</div>
		</div>
	</a>
</article>
