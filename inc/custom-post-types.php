<?php
/**
 * Register Custom Post Types and Taxonomies for Fresh Consultant.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register 'pelatihan' and 'pendaftaran' Custom Post Types.
 */
function fc_register_post_types() {
	// 1. Program Pelatihan CPT.
	$pelatihan_labels = array(
		'name'                  => _x( 'Program Pelatihan', 'Post type general name', 'fresh-consultant' ),
		'singular_name'         => _x( 'Pelatihan', 'Post type singular name', 'fresh-consultant' ),
		'menu_name'             => _x( 'Pelatihan', 'Admin Menu text', 'fresh-consultant' ),
		'add_new'               => __( 'Tambah Pelatihan', 'fresh-consultant' ),
		'add_new_item'          => __( 'Tambah Program Pelatihan Baru', 'fresh-consultant' ),
		'edit_item'             => __( 'Edit Program Pelatihan', 'fresh-consultant' ),
		'new_item'              => __( 'Pelatihan Baru', 'fresh-consultant' ),
		'view_item'             => __( 'Lihat Pelatihan', 'fresh-consultant' ),
		'search_items'          => __( 'Cari Pelatihan', 'fresh-consultant' ),
		'not_found'             => __( 'Tidak ada program pelatihan ditemukan.', 'fresh-consultant' ),
		'not_found_in_trash'    => __( 'Tidak ada program pelatihan di tempat sampah.', 'fresh-consultant' ),
		'all_items'             => __( 'Semua Pelatihan', 'fresh-consultant' ),
		'featured_image'        => __( 'Gambar Utama Pelatihan', 'fresh-consultant' ),
		'set_featured_image'    => __( 'Atur Gambar Pelatihan', 'fresh-consultant' ),
		'remove_featured_image' => __( 'Hapus Gambar Pelatihan', 'fresh-consultant' ),
	);

	register_post_type(
		'pelatihan',
		array(
			'labels'             => $pelatihan_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'pelatihan', 'with_front' => false ),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	// 2. Pendaftaran Pelatihan CPT (admin inbox for form submissions).
	$pendaftaran_labels = array(
		'name'               => _x( 'Pendaftaran Pelatihan', 'Post type general name', 'fresh-consultant' ),
		'singular_name'      => _x( 'Pendaftaran', 'Post type singular name', 'fresh-consultant' ),
		'menu_name'          => _x( 'Pendaftaran', 'Admin Menu text', 'fresh-consultant' ),
		'all_items'          => __( 'Semua Pendaftaran', 'fresh-consultant' ),
		'edit_item'          => __( 'Detail Pendaftaran', 'fresh-consultant' ),
		'search_items'       => __( 'Cari Pendaftaran', 'fresh-consultant' ),
		'not_found'          => __( 'Belum ada data pendaftaran.', 'fresh-consultant' ),
		'not_found_in_trash' => __( 'Tidak ada pendaftaran di tempat sampah.', 'fresh-consultant' ),
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'          => $pendaftaran_labels,
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'menu_position'   => 6,
			'menu_icon'       => 'dashicons-clipboard',
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'fc_register_post_types' );

/**
 * Register Taxonomies for filtering Program Pelatihan.
 */
function fc_register_taxonomies() {
	$taxonomies = array(
		'kategori_pelatihan' => array(
			'singular' => 'Kategori Pelatihan',
			'plural'   => 'Kategori Pelatihan',
			'slug'     => 'kategori-pelatihan',
		),
		'metode_pelatihan'   => array(
			'singular' => 'Metode Pelatihan',
			'plural'   => 'Metode Pelatihan',
			'slug'     => 'metode-pelatihan',
		),
		'jenis_sertifikasi'  => array(
			'singular' => 'Jenis Sertifikasi',
			'plural'   => 'Jenis Sertifikasi',
			'slug'     => 'jenis-sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'singular' => 'Lokasi Pelatihan',
			'plural'   => 'Lokasi Pelatihan',
			'slug'     => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $tax_key => $config ) {
		register_taxonomy(
			$tax_key,
			array( 'pelatihan' ),
			array(
				'labels'            => array(
					'name'          => $config['plural'],
					'singular_name' => $config['singular'],
					'search_items'  => 'Cari ' . $config['plural'],
					'all_items'     => 'Semua ' . $config['plural'],
					'edit_item'     => 'Edit ' . $config['singular'],
					'add_new_item'  => 'Tambah ' . $config['singular'],
					'menu_name'     => $config['singular'],
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => $config['slug'], 'with_front' => false ),
			)
		);
	}
}
add_action( 'init', 'fc_register_taxonomies' );

/**
 * Flush rewrite rules cleanly on theme switch.
 */
function fc_flush_rewrites_on_activate() {
	fc_register_post_types();
	fc_register_taxonomies();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_flush_rewrites_on_activate' );
