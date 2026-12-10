<?php
/**
 * Native WordPress Meta Boxes & Admin List Columns for Pelatihan and Pendaftaran CPTs.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes for 'pelatihan' and 'pendaftaran'.
 */
function fc_add_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail Program Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);

	add_meta_box(
		'fc_pendaftaran_details',
		__( 'Detail Pendaftaran Peserta', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_meta_boxes' );

/**
 * Convert structured kurikulum array to editable text format (## Group / - Item).
 *
 * @param array $kurikulum Array of groups.
 * @return string
 */
function fc_kurikulum_to_text( $kurikulum ) {
	if ( ! is_array( $kurikulum ) || empty( $kurikulum ) ) {
		return '';
	}

	$chunks = array();
	foreach ( $kurikulum as $group ) {
		$title = isset( $group['title'] ) ? trim( (string) $group['title'] ) : '';
		$items = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
		if ( '' === $title && empty( $items ) ) {
			continue;
		}
		$lines = array( '## ' . $title );
		foreach ( $items as $item ) {
			$lines[] = '- ' . trim( (string) $item );
		}
		$chunks[] = implode( "\n", $lines );
	}

	return implode( "\n\n", $chunks );
}

/**
 * Parse editable kurikulum text back into structured array.
 *
 * @param string $raw Raw textarea value.
 * @return array
 */
function fc_parse_kurikulum_text( $raw ) {
	$lines   = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$groups  = array();
	$current = null;

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' === $trimmed ) {
			continue;
		}

		if ( 0 === strpos( $trimmed, '##' ) ) {
			if ( null !== $current ) {
				$groups[] = $current;
			}
			$current = array(
				'title' => sanitize_text_field( trim( substr( $trimmed, 2 ) ) ),
				'items' => array(),
			);
			continue;
		}

		$item_text = ltrim( $trimmed, "-•* \t" );
		if ( '' === $item_text ) {
			continue;
		}

		if ( null === $current ) {
			$current = array(
				'title' => __( 'Kelompok Dasar', 'fresh-consultant' ),
				'items' => array(),
			);
		}

		$current['items'][] = sanitize_text_field( $item_text );
	}

	if ( null !== $current ) {
		$groups[] = $current;
	}

	return $groups;
}

/**
 * Convert structured schedule rows to editable pipe-delimited text.
 *
 * @param array $rows Schedule rows.
 * @return string
 */
function fc_jadwal_to_text( $rows ) {
	if ( ! is_array( $rows ) || empty( $rows ) ) {
		return '';
	}
	$lines = array();
	foreach ( $rows as $row ) {
		$tanggal = isset( $row['tanggal'] ) ? $row['tanggal'] : '';
		$tempat  = isset( $row['tempat'] ) ? $row['tempat'] : '-';
		$kota    = isset( $row['kota'] ) ? $row['kota'] : '';
		$lines[] = implode( ' | ', array( $tanggal, $tempat, $kota ) );
	}
	return implode( "\n", $lines );
}

/**
 * Parse pipe-delimited schedule text into structured array.
 *
 * @param string $raw Raw textarea value.
 * @return array
 */
function fc_parse_jadwal_text( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$rows  = array();

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' === $trimmed ) {
			continue;
		}
		$parts  = array_map( 'trim', explode( '|', $trimmed ) );
		$rows[] = array(
			'tanggal' => sanitize_text_field( isset( $parts[0] ) ? $parts[0] : '' ),
			'tempat'  => sanitize_text_field( isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : '-' ),
			'kota'    => sanitize_text_field( isset( $parts[2] ) ? $parts[2] : '' ),
		);
	}

	return $rows;
}

/**
 * Parse newline-separated items into clean string array.
 *
 * @param string $raw Raw textarea value.
 * @return array
 */
function fc_parse_line_list( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$items = array();
	foreach ( $lines as $line ) {
		$clean = sanitize_text_field( ltrim( trim( $line ), "-•* \t" ) );
		if ( '' !== $clean ) {
			$items[] = $clean;
		}
	}
	return $items;
}

/**
 * Render meta box fields for 'pelatihan'.
 *
 * @param WP_Post $post Current post object.
 */
function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$tanggal_label    = get_post_meta( $post->ID, '_fc_tanggal_label', true );
	$tanggal_mulai    = get_post_meta( $post->ID, '_fc_tanggal_mulai', true );
	$sertifikat_badge = get_post_meta( $post->ID, '_fc_sertifikat_badge', true );
	$fallback_image   = get_post_meta( $post->ID, '_fc_fallback_image', true );
	$kurikulum        = get_post_meta( $post->ID, '_fc_kurikulum', true );
	$persyaratan      = get_post_meta( $post->ID, '_fc_persyaratan', true );
	$fasilitas        = get_post_meta( $post->ID, '_fc_fasilitas', true );
	$training_method  = get_post_meta( $post->ID, '_fc_training_method', true );
	$jadwal_list      = get_post_meta( $post->ID, '_fc_jadwal_list', true );

	$kurikulum_text   = fc_kurikulum_to_text( $kurikulum );
	$persyaratan_text = is_array( $persyaratan ) ? implode( "\n", $persyaratan ) : '';
	$fasilitas_text   = is_array( $fasilitas ) ? implode( "\n", $fasilitas ) : '';
	$method_text      = is_array( $training_method ) ? implode( "\n", $training_method ) : '';
	$jadwal_text      = fc_jadwal_to_text( $jadwal_list );
	?>
	<style>
		.fc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
		.fc-meta-field { margin-bottom: 16px; }
		.fc-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; }
		.fc-meta-field input[type="text"],
		.fc-meta-field input[type="date"],
		.fc-meta-field select,
		.fc-meta-field textarea { width: 100%; }
		.fc-meta-hint { color: #64748b; font-size: 12px; margin-top: 4px; }
	</style>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_tanggal_label"><?php esc_html_e( 'Label Tanggal Pelatihan', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_tanggal_label" name="fc_tanggal_label" value="<?php echo esc_attr( $tanggal_label ); ?>" placeholder="Contoh: 2 - 4 September 2026">
			<p class="fc-meta-hint"><?php esc_html_e( 'Ditampilkan di kartu katalog dan info bar halaman detail.', 'fresh-consultant' ); ?></p>
		</div>

		<div class="fc-meta-field">
			<label for="fc_tanggal_mulai"><?php esc_html_e( 'Tanggal Mulai (Untuk Sorting)', 'fresh-consultant' ); ?></label>
			<input type="date" id="fc_tanggal_mulai" name="fc_tanggal_mulai" value="<?php echo esc_attr( $tanggal_mulai ); ?>">
			<p class="fc-meta-hint"><?php esc_html_e( 'Digunakan oleh filter Urutkan -> Jadwal Terdekat.', 'fresh-consultant' ); ?></p>
		</div>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_sertifikat_badge"><?php esc_html_e( 'Highlight Sertifikat (Hero Banner)', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_sertifikat_badge" name="fc_sertifikat_badge" value="<?php echo esc_attr( $sertifikat_badge ); ?>" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
		</div>

		<div class="fc-meta-field">
			<label for="fc_fallback_image"><?php esc_html_e( 'Gambar Default (Jika Featured Image Kosong)', 'fresh-consultant' ); ?></label>
			<select id="fc_fallback_image" name="fc_fallback_image">
				<option value="pelatihan-k3-1.jpg" <?php selected( $fallback_image, 'pelatihan-k3-1.jpg' ); ?>>K3 Lapangan / Konstruksi (pelatihan-k3-1.jpg)</option>
				<option value="pelatihan-k3-2.jpg" <?php selected( $fallback_image, 'pelatihan-k3-2.jpg' ); ?>>Workshop Praktik Safety Harness (pelatihan-k3-2.jpg)</option>
				<option value="pelatihan-k3-3.jpg" <?php selected( $fallback_image, 'pelatihan-k3-3.jpg' ); ?>>Seminar ISO & HSE Corporate (pelatihan-k3-3.jpg)</option>
			</select>
		</div>
	</div>

	<div class="fc-meta-field">
		<label for="fc_kurikulum"><?php esc_html_e( 'Modul yang Dipelajari (Accordion Kurikulum)', 'fresh-consultant' ); ?></label>
		<textarea id="fc_kurikulum" name="fc_kurikulum" rows="10" placeholder="## Kelompok Dasar&#10;- Peraturan Perundang-Undangan K3 (2JP)&#10;&#10;## Kelompok Inti&#10;- Teori dan Praktek Teknis (4JP)"><?php echo esc_textarea( $kurikulum_text ); ?></textarea>
		<p class="fc-meta-hint"><?php esc_html_e( 'Awali judul kelompok dengan "## " dan tiap modul dengan "- " pada baris baru.', 'fresh-consultant' ); ?></p>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_persyaratan"><?php esc_html_e( 'Persyaratan Peserta (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_persyaratan" name="fc_persyaratan" rows="6"><?php echo esc_textarea( $persyaratan_text ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_fasilitas"><?php esc_html_e( 'Fasilitas (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_fasilitas" name="fc_fasilitas" rows="6"><?php echo esc_textarea( $fasilitas_text ); ?></textarea>
		</div>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_training_method"><?php esc_html_e( 'Training Method (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_training_method" name="fc_training_method" rows="6"><?php echo esc_textarea( $method_text ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_jadwal_list"><?php esc_html_e( 'Jadwal Pelatihan Tersedia (Tanggal | Tempat | Kota)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_jadwal_list" name="fc_jadwal_list" rows="6" placeholder="12 - 16 Agustus 2026 | - | Yogyakarta"><?php echo esc_textarea( $jadwal_text ); ?></textarea>
			<p class="fc-meta-hint"><?php esc_html_e( 'Satu jadwal per baris, dipisahkan tanda "|".', 'fresh-consultant' ); ?></p>
		</div>
	</div>
	<?php
}

/**
 * Save 'pelatihan' custom meta box data securely.
 *
 * @param int $post_id Post ID.
 */
function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['fc_tanggal_label'] ) ) {
		update_post_meta( $post_id, '_fc_tanggal_label', sanitize_text_field( wp_unslash( $_POST['fc_tanggal_label'] ) ) );
	}

	if ( isset( $_POST['fc_tanggal_mulai'] ) ) {
		update_post_meta( $post_id, '_fc_tanggal_mulai', sanitize_text_field( wp_unslash( $_POST['fc_tanggal_mulai'] ) ) );
	}

	if ( isset( $_POST['fc_sertifikat_badge'] ) ) {
		update_post_meta( $post_id, '_fc_sertifikat_badge', sanitize_text_field( wp_unslash( $_POST['fc_sertifikat_badge'] ) ) );
	}

	if ( isset( $_POST['fc_fallback_image'] ) ) {
		$allowed = array( 'pelatihan-k3-1.jpg', 'pelatihan-k3-2.jpg', 'pelatihan-k3-3.jpg' );
		$img     = sanitize_file_name( wp_unslash( $_POST['fc_fallback_image'] ) );
		if ( in_array( $img, $allowed, true ) ) {
			update_post_meta( $post_id, '_fc_fallback_image', $img );
		}
	}

	if ( isset( $_POST['fc_kurikulum'] ) ) {
		update_post_meta( $post_id, '_fc_kurikulum', fc_parse_kurikulum_text( wp_unslash( $_POST['fc_kurikulum'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	if ( isset( $_POST['fc_persyaratan'] ) ) {
		update_post_meta( $post_id, '_fc_persyaratan', fc_parse_line_list( wp_unslash( $_POST['fc_persyaratan'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	if ( isset( $_POST['fc_fasilitas'] ) ) {
		update_post_meta( $post_id, '_fc_fasilitas', fc_parse_line_list( wp_unslash( $_POST['fc_fasilitas'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	if ( isset( $_POST['fc_training_method'] ) ) {
		update_post_meta( $post_id, '_fc_training_method', fc_parse_line_list( wp_unslash( $_POST['fc_training_method'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	if ( isset( $_POST['fc_jadwal_list'] ) ) {
		update_post_meta( $post_id, '_fc_jadwal_list', fc_parse_jadwal_text( wp_unslash( $_POST['fc_jadwal_list'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/**
 * Render detail table for 'pendaftaran' CPT in WP Admin.
 *
 * @param WP_Post $post Current registration post.
 */
function fc_render_pendaftaran_meta_box( $post ) {
	$fields = array(
		'Kode Registrasi'        => get_post_meta( $post->ID, '_fc_reg_code', true ),
		'Sumber Formulir'        => get_post_meta( $post->ID, '_fc_reg_source', true ),
		'Judul Pelatihan'        => get_post_meta( $post->ID, '_fc_reg_pelatihan', true ),
		'Jumlah Peserta'         => get_post_meta( $post->ID, '_fc_reg_peserta', true ),
		'Nama Perusahaan'        => get_post_meta( $post->ID, '_fc_reg_perusahaan', true ),
		'Nama Lengkap / PIC'     => get_post_meta( $post->ID, '_fc_reg_nama', true ),
		'Jabatan / Divisi'       => get_post_meta( $post->ID, '_fc_reg_jabatan', true ),
		'Email'                  => get_post_meta( $post->ID, '_fc_reg_email', true ),
		'No. HP / WhatsApp'      => get_post_meta( $post->ID, '_fc_reg_hp', true ),
		'Metode Pelatihan'       => get_post_meta( $post->ID, '_fc_reg_metode', true ),
		'Rencana Lokasi / Kota'  => get_post_meta( $post->ID, '_fc_reg_lokasi', true ),
		'Rencana Tanggal'        => get_post_meta( $post->ID, '_fc_reg_tanggal', true ),
		'Pesan / Catatan'        => get_post_meta( $post->ID, '_fc_reg_pesan', true ),
	);
	?>
	<table class="widefat striped">
		<tbody>
			<?php foreach ( $fields as $label => $value ) : ?>
				<tr>
					<th style="width: 220px;"><?php echo esc_html( $label ); ?></th>
					<td><?php echo '' !== (string) $value ? nl2br( esc_html( $value ) ) : '<span style="color:#94a3b8;">—</span>'; ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Customize WP Admin columns for 'pendaftaran' post list.
 *
 * @param array $columns Default columns.
 * @return array
 */
function fc_pendaftaran_admin_columns( $columns ) {
	return array(
		'cb'            => $columns['cb'],
		'title'         => __( 'Pendaftaran', 'fresh-consultant' ),
		'fc_code'       => __( 'Kode', 'fresh-consultant' ),
		'fc_perusahaan' => __( 'Perusahaan', 'fresh-consultant' ),
		'fc_pelatihan'  => __( 'Program Pelatihan', 'fresh-consultant' ),
		'fc_kontak'     => __( 'Kontak PIC', 'fresh-consultant' ),
		'fc_source'     => __( 'Sumber', 'fresh-consultant' ),
		'date'          => __( 'Tanggal Masuk', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_admin_columns' );

/**
 * Render custom admin column values for 'pendaftaran'.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function fc_pendaftaran_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'fc_code':
			echo '<code>' . esc_html( get_post_meta( $post_id, '_fc_reg_code', true ) ?: '-' ) . '</code>';
			break;
		case 'fc_perusahaan':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_perusahaan', true ) ?: '-' );
			break;
		case 'fc_pelatihan':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_pelatihan', true ) ?: '-' );
			break;
		case 'fc_kontak':
			$nama  = get_post_meta( $post_id, '_fc_reg_nama', true );
			$email = get_post_meta( $post_id, '_fc_reg_email', true );
			$hp    = get_post_meta( $post_id, '_fc_reg_hp', true );
			echo esc_html( $nama ) . '<br><small>' . esc_html( trim( $email . ' / ' . $hp, ' /' ) ) . '</small>';
			break;
		case 'fc_source':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_source', true ) ?: '-' );
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_admin_column_content', 10, 2 );
