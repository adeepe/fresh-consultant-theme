<?php
/**
 * Shared Pelatihan Query Builder and WordPress AJAX Handlers.
 *
 * Handles:
 * 1. Live search, filtering, sorting, and pagination for Program Pelatihan catalog.
 * 2. Training registration submissions (Sidebar form & 3-Step Multi-Step Wizard).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a WP_Query for a specific certification group ('sertifikasi' or 'non-sertifikasi').
 *
 * @param array  $filters     Sanitized filter parameters.
 * @param string $section_key Certification term slug ('sertifikasi' or 'non-sertifikasi').
 * @param int    $paged       Page number.
 * @return WP_Query
 */
function fc_query_pelatihan_section( $filters, $section_key, $paged = 1 ) {
	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'slug',
			'terms'    => $section_key,
		),
	);

	if ( ! empty( $filters['kategori'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $filters['kategori'],
		);
	}

	if ( ! empty( $filters['metode'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => $filters['metode'],
		);
	}

	if ( ! empty( $filters['lokasi'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $filters['lokasi'],
		);
	}

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => max( 1, (int) $paged ),
		'tax_query'      => $tax_query,
	);

	if ( ! empty( $filters['q'] ) ) {
		$args['s'] = $filters['q'];
	}

	$sort = isset( $filters['sort'] ) ? $filters['sort'] : 'terbaru';
	switch ( $sort ) {
		case 'jadwal_terdekat':
			$args['meta_key'] = '_fc_tanggal_mulai';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
		case 'judul_asc':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'judul_desc':
			$args['orderby'] = 'title';
			$args['order']   = 'DESC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
	}

	return new WP_Query( $args );
}

/**
 * Render the grid and pagination HTML for a single archive section.
 *
 * @param WP_Query $query       Executed WP_Query.
 * @param string   $section_key 'sertifikasi' or 'non-sertifikasi'.
 * @param int      $paged       Current page.
 * @param array    $filters     Active filters.
 * @return string
 */
function fc_render_archive_section_inner( $query, $section_key, $paged, $filters ) {
	ob_start();
	get_template_part(
		'template-parts/archive-section',
		null,
		array(
			'query'       => $query,
			'section_key' => $section_key,
			'paged'       => $paged,
			'filters'     => $filters,
		)
	);
	return ob_get_clean();
}

/**
 * Extract sanitized filter parameters from an input array ($_GET or $_POST).
 *
 * @param array $source Request source array.
 * @return array
 */
function fc_extract_archive_filters( $source ) {
	return array(
		'q'           => isset( $source['q'] ) ? sanitize_text_field( wp_unslash( $source['q'] ) ) : '',
		'kategori'    => isset( $source['kategori'] ) ? sanitize_title( wp_unslash( $source['kategori'] ) ) : '',
		'metode'      => isset( $source['metode'] ) ? sanitize_title( wp_unslash( $source['metode'] ) ) : '',
		'sertifikasi' => isset( $source['sertifikasi'] ) ? sanitize_title( wp_unslash( $source['sertifikasi'] ) ) : '',
		'lokasi'      => isset( $source['lokasi'] ) ? sanitize_title( wp_unslash( $source['lokasi'] ) ) : '',
		'sort'        => isset( $source['sort'] ) ? sanitize_key( wp_unslash( $source['sort'] ) ) : 'terbaru',
		'page_sert'   => isset( $source['page_sert'] ) ? max( 1, absint( $source['page_sert'] ) ) : 1,
		'page_non'    => isset( $source['page_non'] ) ? max( 1, absint( $source['page_non'] ) ) : 1,
	);
}

/**
 * AJAX endpoint: Filter & paginate Sertifikasi and Non-Sertifikasi grids.
 */
function fc_ajax_filter_pelatihan() {
	check_ajax_referer( 'fc_archive_filter_nonce', 'nonce' );

	$filters = fc_extract_archive_filters( $_POST );

	$show_sert = ( '' === $filters['sertifikasi'] || 'sertifikasi' === $filters['sertifikasi'] );
	$show_non  = ( '' === $filters['sertifikasi'] || 'non-sertifikasi' === $filters['sertifikasi'] );

	$sert_html  = '';
	$sert_total = 0;
	if ( $show_sert ) {
		$sert_query = fc_query_pelatihan_section( $filters, 'sertifikasi', $filters['page_sert'] );
		$sert_total = (int) $sert_query->found_posts;
		$sert_html  = fc_render_archive_section_inner( $sert_query, 'sertifikasi', $filters['page_sert'], $filters );
		wp_reset_postdata();
	}

	$non_html  = '';
	$non_total = 0;
	if ( $show_non ) {
		$non_query = fc_query_pelatihan_section( $filters, 'non-sertifikasi', $filters['page_non'] );
		$non_total = (int) $non_query->found_posts;
		$non_html  = fc_render_archive_section_inner( $non_query, 'non-sertifikasi', $filters['page_non'], $filters );
		wp_reset_postdata();
	}

	wp_send_json_success(
		array(
			'show_sertifikasi'     => $show_sert,
			'show_non_sertifikasi' => $show_non,
			'sertifikasi_html'     => $sert_html,
			'non_sertifikasi_html' => $non_html,
			'sertifikasi_total'    => $sert_total,
			'non_sertifikasi_total' => $non_total,
		)
	);
}
add_action( 'wp_ajax_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );
add_action( 'wp_ajax_nopriv_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );

/**
 * AJAX endpoint: Submit training registration (Detail sidebar form & 3-Step wizard).
 */
function fc_ajax_submit_registration() {
	check_ajax_referer( 'fc_registration_nonce', 'nonce' );

	$source      = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'sidebar';
	$nama        = isset( $_POST['nama'] ) ? sanitize_text_field( wp_unslash( $_POST['nama'] ) ) : '';
	$perusahaan  = isset( $_POST['perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['perusahaan'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$hp          = isset( $_POST['hp'] ) ? sanitize_text_field( wp_unslash( $_POST['hp'] ) ) : '';
	$pelatihan   = isset( $_POST['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['pelatihan'] ) ) : '';
	$peserta     = isset( $_POST['peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['peserta'] ) ) : '';
	$jabatan     = isset( $_POST['jabatan'] ) ? sanitize_text_field( wp_unslash( $_POST['jabatan'] ) ) : '';
	$metode      = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$lokasi      = isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '';
	$tanggal     = isset( $_POST['tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['tanggal'] ) ) : '';
	$pesan       = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

	$errors = array();

	if ( '' === $nama ) {
		$errors['nama'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $perusahaan ) {
		$errors['perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Masukkan alamat email yang valid.', 'fresh-consultant' );
	}
	if ( '' === $hp || strlen( preg_replace( '/\D+/', '', $hp ) ) < 8 ) {
		$errors['hp'] = __( 'Masukkan nomor HP / WhatsApp yang valid.', 'fresh-consultant' );
	}
	if ( 'sidebar' === $source && '' === $pelatihan ) {
		$errors['pelatihan'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
	}
	if ( 'sidebar' === $source && '' === $pesan ) {
		$errors['pesan'] = __( 'Pesan wajib diisi.', 'fresh-consultant' );
	}
	if ( 'wizard' === $source && '' === $metode ) {
		$errors['metode'] = __( 'Metode pelatihan wajib dipilih.', 'fresh-consultant' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Mohon lengkapi seluruh kolom wajib dengan benar.', 'fresh-consultant' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$reg_code     = sprintf( 'FC-%s-%04d', gmdate( 'Y' ), wp_rand( 1000, 9999 ) );
	$source_label = ( 'wizard' === $source )
		? __( 'Form Pendaftaran 3 Langkah', 'fresh-consultant' )
		: __( 'Halaman Detail (Sidebar)', 'fresh-consultant' );

	$post_title = sprintf(
		'%s — %s (%s)',
		$reg_code,
		$perusahaan,
		'' !== $pelatihan ? $pelatihan : __( 'Permintaan Pelatihan', 'fresh-consultant' )
	);

	$reg_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'publish',
			'post_title'  => $post_title,
		)
	);

	if ( ! $reg_id || is_wp_error( $reg_id ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Terjadi kendala saat menyimpan pendaftaran. Silakan coba lagi.', 'fresh-consultant' ),
			),
			500
		);
	}

	$meta_map = array(
		'_fc_reg_code'       => $reg_code,
		'_fc_reg_source'     => $source_label,
		'_fc_reg_nama'       => $nama,
		'_fc_reg_perusahaan' => $perusahaan,
		'_fc_reg_email'      => $email,
		'_fc_reg_hp'         => $hp,
		'_fc_reg_pelatihan'  => $pelatihan,
		'_fc_reg_peserta'    => $peserta,
		'_fc_reg_jabatan'    => $jabatan,
		'_fc_reg_metode'     => $metode,
		'_fc_reg_lokasi'     => $lokasi,
		'_fc_reg_tanggal'    => $tanggal,
		'_fc_reg_pesan'      => $pesan,
	);

	foreach ( $meta_map as $key => $value ) {
		update_post_meta( $reg_id, $key, $value );
	}

	wp_send_json_success(
		array(
			'code'    => $reg_code,
			'message' => sprintf(
				/* translators: %s: registration reference code */
				__( 'Terima kasih! Pendaftaran Anda berhasil dikirim dengan kode referensi %s. Tim konsultan kami akan segera menghubungi Anda.', 'fresh-consultant' ),
				$reg_code
			),
			'summary' => array(
				'pelatihan'  => $pelatihan ?: __( 'Konsultasi Program Pelatihan', 'fresh-consultant' ),
				'perusahaan' => $perusahaan,
				'nama'       => $nama,
				'peserta'    => $peserta ?: '1 Peserta',
				'email'      => $email,
			),
		)
	);
}
add_action( 'wp_ajax_fc_submit_registration', 'fc_ajax_submit_registration' );
add_action( 'wp_ajax_nopriv_fc_submit_registration', 'fc_ajax_submit_registration' );
