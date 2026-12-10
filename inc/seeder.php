<?php
/**
 * Automatic & manual sample data seeder for Fresh Consultant Theme.
 * Seeds taxonomies, Sertifikasi & Non-Sertifikasi trainings, and the Pendaftaran page.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_SEED_VERSION', '1.1.0' );

/**
 * Ensure default taxonomy terms exist.
 */
function fc_seed_taxonomies() {
	$tax_terms = array(
		'kategori_pelatihan' => array(
			'k3-safety'         => 'K3 & Safety',
			'lingkungan-iso'    => 'Lingkungan & ISO',
			'teknik-konstruksi' => 'Teknik & Konstruksi',
			'manajemen-hr'      => 'Manajemen & HR',
		),
		'metode_pelatihan'   => array(
			'online'  => 'Online',
			'offline' => 'Tatap Muka (Offline)',
			'hybrid'  => 'Hybrid',
		),
		'jenis_sertifikasi'  => array(
			'sertifikasi'     => 'Sertifikasi',
			'non-sertifikasi' => 'Non Sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'surabaya'   => 'Surabaya',
			'bandung'    => 'Bandung',
			'semarang'   => 'Semarang',
		),
	);

	foreach ( $tax_terms as $taxonomy => $terms ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}
}

/**
 * Ensure all core theme WordPress pages exist and are assigned their templates.
 */
function fc_seed_theme_pages() {
	$pages = array(
		array(
			'slug'     => 'pendaftaran-pelatihan',
			'title'    => 'Pendaftaran Pelatihan',
			'template' => 'page-pendaftaran.php',
		),
		array(
			'slug'     => 'tentang-kami',
			'title'    => 'Tentang Kami',
			'template' => 'page-tentang-kami.php',
		),
		array(
			'slug'     => 'artikel',
			'title'    => 'Artikel',
			'template' => 'page-artikel.php',
		),
		array(
			'slug'     => 'aktivitas',
			'title'    => 'Aktivitas',
			'template' => 'page-aktivitas.php',
		),
	);

	foreach ( $pages as $item ) {
		$existing = get_page_by_path( $item['slug'] );
		if ( $existing instanceof WP_Post ) {
			update_post_meta( $existing->ID, '_wp_page_template', $item['template'] );
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', $item['template'] );
		}
	}
}

/**
 * Return realistic original sample training programs (Sertifikasi & Non-Sertifikasi).
 *
 * @return array
 */
function fc_get_sample_trainings() {
	$default_persyaratan = array(
		'Pendidikan minimal sesuai ketentuan regulasi program',
		'Sehat jasmani dan rohani (surat keterangan dokter)',
		'Berkelakuan baik serta mematuhi tata tertib kelas',
		'Bekerja aktif atau mendapat surat tugas dari perusahaan',
	);

	$default_fasilitas = array(
		'Training Kit Eksklusif',
		'Handout & Modul Digital',
		'Sertifikat Pelatihan Resmi',
		'1x Makan Siang & 2x Coffee Break',
		'Souvenir Menarik',
	);

	$default_methods = array(
		'Pre Test',
		'Presentation',
		'Discussion',
		'Case Study',
		'Post Test',
		'Evaluation',
	);

	$tkbt_kurikulum = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Regulasi dan Kebijakan Keselamatan Kerja pada Ketinggian (2JP)',
				'Identifikasi Bahaya dan Penilaian Risiko Area Tinggi (2JP)',
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				'Karakteristik Struktur Kerja Tetap dan Platform Sementara (1JP)',
				'Sistem Penahan Jatuh Kolektif dan Alat Pembatas Gerak (1JP)',
				'Prinsip Perhitungan Faktor Jatuh dan Ruang Bebas (1JP)',
				'Praktik Pergerakan Horizontal dan Vertikal pada Struktur Bangunan (4JP)',
				'Teknik Kerja Aman pada Bidang Miring dan Struktur Rangka (1JP)',
				'Penggunaan Sistem Katrol untuk Pengangkatan Material Kerja (1JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				'Prosedur Tanggap Darurat dan Evakuasi Korban di Ketinggian (2JP)',
			),
		),
	);

	$ak3u_kurikulum = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Kebijakan Nasional Keselamatan dan Kesehatan Kerja (2JP)',
				'Undang-Undang Keselamatan Kerja dan Peraturan Pelaksanaannya (4JP)',
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				'Pengawasan K3 Pesawat Uap, Bejana Tekan, dan Mekanik (6JP)',
				'Pengawasan K3 Listrik dan Penanggulangan Kebakaran (6JP)',
				'Pengawasan K3 Konstruksi Bangunan dan Lingkungan Kerja (6JP)',
				'Sistem Manajemen Keselamatan dan Kesehatan Kerja / SMK3 (4JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				'Praktik Inspeksi Lapangan, Penyusunan Laporan, dan Seminar (8JP)',
			),
		),
	);

	$iso_kurikulum = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Pengenalan Struktur Tingkat Tinggi Standar Manajemen Internasional (2JP)',
				'Konteks Organisasi, Kepemimpinan, dan Komitmen Manajemen (3JP)',
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				'Perencanaan Berbasis Risiko dan Pengendalian Operasional (4JP)',
				'Teknik Audit Internal, Wawancara, dan Verifikasi Bukti Objektif (4JP)',
				'Penyusunan Temuan Ketidaksesuaian dan Tindakan Perbaikan (3JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				'Simulasi Rapat Tinjauan Manajemen dan Evaluasi Akhir (2JP)',
			),
		),
	);

	$sertifikasi = array(
		array(
			'slug'       => 'pembinaan-sertifikasi-tkbt-tingkat-2-kemnaker-ri',
			'title'      => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '2 - 4 September 2026',
			'tgl_mulai'  => '2026-09-02',
			'badge'      => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Aktivitas pekerjaan pada ketinggian menyimpan tingkat risiko kecelakaan yang signifikan, baik di sektor konstruksi, manufaktur, utilitas gedung, maupun pemeliharaan fasilitas industri. Program Pembinaan dan Sertifikasi TKBT Tingkat 2 ini dirancang secara komprehensif untuk membekali tenaga kerja dengan pemahaman regulasi, penguasaan alat pelindung jatuh, serta keterampilan manuver kerja aman di struktur bangunan tinggi. Melalui kombinasi sesi teori, demonstrasi peralatan, dan praktik lapangan bersama instruktur tersertifikasi, peserta diharapkan mampu mengendalikan risiko bahaya secara terukur serta siap menghadapi evaluasi kompetensi resmi.',
			'kurikulum'  => $tkbt_kurikulum,
			'jadwal'     => array(
				array( 'tanggal' => '12 - 16 Agustus 2026', 'tempat' => '-', 'kota' => 'Yogyakarta' ),
				array( 'tanggal' => '2 - 4 September 2026', 'tempat' => 'Training Center Fresh Consultant', 'kota' => 'Yogyakarta' ),
				array( 'tanggal' => '19 - 21 Oktober 2026', 'tempat' => 'Hotel Santika Premiere', 'kota' => 'Jakarta' ),
			),
		),
		array(
			'slug'       => 'pelatihan-ahli-k3-umum-kemnaker-ri',
			'title'      => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '12 September 2026',
			'tgl_mulai'  => '2026-09-12',
			'badge'      => 'Termasuk Sertifikat & SKP Ahli K3 Umum KEMNAKER RI',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Program pembinaan calon Ahli K3 Umum ini membekali peserta dengan penguasaan regulasi keselamatan kerja, inspeksi norma K3 di tempat kerja, serta kemampuan merancang program pencegahan kecelakaan kerja yang selaras dengan kebutuhan industri modern.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-ahli-k3-listrik-kemnaker',
			'title'      => 'Pembinaan dan Sertifikasi Ahli K3 Listrik',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'online',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '15 September 2026',
			'tgl_mulai'  => '2026-09-15',
			'badge'      => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Pelatihan khusus bagi teknisi dan engineer kelistrikan dalam memastikan perencanaan, pemasangan, pengujian, serta pemeliharaan instalasi listrik memenuhi persyaratan keselamatan kerja nasional.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-auditor-smk3-kemnaker',
			'title'      => 'Sertifikasi Auditor Internal SMK3 PP No. 50 Tahun 2012',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '18 September 2026',
			'tgl_mulai'  => '2026-09-18',
			'badge'      => 'Termasuk Sertifikat Auditor Internal SMK3',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Program intensif untuk membentuk auditor internal yang kompeten dalam mengevaluasi penerapan 166 kriteria Sistem Manajemen Keselamatan dan Kesehatan Kerja secara objektif dan sistematis.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-petugas-p3k-di-tempat-kerja',
			'title'      => 'Pembinaan dan Sertifikasi Petugas P3K di Tempat Kerja',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'surabaya',
			'tgl_label'  => '21 September 2026',
			'tgl_mulai'  => '2026-09-21',
			'badge'      => 'Termasuk Lisensi & Buku Kerja Petugas P3K KEMNAKER RI',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Pelatihan praktik pertolongan pertama pada kecelakaan kerja meliputi penanganan cedera akut, resusitasi jantung paru dasar, stabilisasi korban, dan koordinasi rujukan medis darurat.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-k3-penanggulangan-kebakaran-kelas-d',
			'title'      => 'Sertifikasi Petugas Peran Kebakaran Kelas D',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'bandung',
			'tgl_label'  => '24 September 2026',
			'tgl_mulai'  => '2026-09-24',
			'badge'      => 'Termasuk Sertifikat & Lisensi Petugas Kebakaran Kelas D',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Membekali personel tanggap darurat perusahaan dengan pengetahuan teori api, inspeksi APAR dan hidran, serta simulasi pemadaman kebakaran tahap awal secara aman dan efektif.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-operator-forklift-kelas-2',
			'title'      => 'Pembinaan dan Sertifikasi Operator Forklift Kelas 2',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'offline',
			'lokasi'     => 'semarang',
			'tgl_label'  => '28 September 2026',
			'tgl_mulai'  => '2026-09-28',
			'badge'      => 'Termasuk SIO Operator Forklift Resmi KEMNAKER RI',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Program sertifikasi operator pesawat angkat dan angkut guna memastikan pengoperasian forklift di area gudang dan logistik berjalan aman, efisien, dan bebas insiden.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-ahli-k3-kimia-bnsp',
			'title'      => 'Sertifikasi Petugas dan Ahli K3 Kimia Industri',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'hybrid',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '5 Oktober 2026',
			'tgl_mulai'  => '2026-10-05',
			'badge'      => 'Termasuk Sertifikat Kompetensi Resmi KEMNAKER RI',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Fokus pada pengelolaan bahan kimia berbahaya, pembacaan lembar data keselamatan (SDS), pengendalian tumpahan, serta pemenuhan ambang batas paparan di fasilitas industri.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-iso-45001-lead-auditor',
			'title'      => 'Pelatihan Sertifikasi Lead Auditor ISO 45001:2018',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '8 Oktober 2026',
			'tgl_mulai'  => '2026-10-08',
			'badge'      => 'Termasuk Sertifikat Lead Auditor ISO 45001:2018',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Pelatihan mendalam bagi praktisi HSE dan manajer sistem manajemen untuk memimpin audit pihak pertama, kedua, maupun ketiga berdasarkan standar keselamatan kerja ISO 45001:2018.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-k3-ruang-terbatas-confined-space',
			'title'      => 'Pembinaan dan Sertifikasi Petugas K3 Ruang Terbatas',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'surabaya',
			'tgl_label'  => '12 Oktober 2026',
			'tgl_mulai'  => '2026-10-12',
			'badge'      => 'Termasuk Lisensi Petugas Utama Ruang Terbatas KEMNAKER RI',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Mempersiapkan pekerja dan pengawas dalam pengukuran gas atmosfer, sistem izin kerja aman, ventilasi, serta prosedur penyelamatan darurat pada ruang terbatas (confined space).',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-teknisi-perancah-scaffolding',
			'title'      => 'Pembinaan dan Sertifikasi Teknisi Perancah (Scaffolding)',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'offline',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '16 Oktober 2026',
			'tgl_mulai'  => '2026-10-16',
			'badge'      => 'Termasuk Lisensi Teknisi Perancah KEMNAKER RI',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Membekali teknisi konstruksi dengan teknik pemasangan, inspeksi stabilitas, pemberian tag kelayakan, dan pembongkaran perancah sesuai standar keselamatan bangunan.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-pengawas-operasional-pertama-pop',
			'title'      => 'Pelatihan Sertifikasi Pengawas Operasional Pertama (POP)',
			'kategori'   => 'manajemen-hr',
			'metode'     => 'online',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '20 Oktober 2026',
			'tgl_mulai'  => '2026-10-20',
			'badge'      => 'Termasuk Sertifikat Kompetensi BNSP / LSP Pertambangan',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Persiapan menyeluruh uji kompetensi Pengawas Operasional Pertama bagi lini pengawas tambang, meliputi peraturan keselamatan pertambangan, inspeksi, investigasi insiden, dan JSA.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-hiperkes-dan-keselamatan-kerja',
			'title'      => 'Pelatihan Sertifikasi Hiperkes dan Keselamatan Kerja Paramedis',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '24 Oktober 2026',
			'tgl_mulai'  => '2026-10-24',
			'badge'      => 'Termasuk Sertifikat Hiperkes Resmi KEMNAKER RI',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Program pembinaan bagi tenaga medis dan paramedis perusahaan mengenai higiene industri, ergonomi kerja, pencegahan penyakit akibat kerja, serta manajemen klinik perusahaan.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-penanggung-jawab-pengendalian-pencemaran-air',
			'title'      => 'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air (PPPA)',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'hybrid',
			'lokasi'     => 'bandung',
			'tgl_label'  => '28 Oktober 2026',
			'tgl_mulai'  => '2026-10-28',
			'badge'      => 'Termasuk Sertifikat Kompetensi BNSP Bidang Lingkungan',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Pelatihan dan uji kompetensi bagi penanggung jawab pengelolaan limbah cair industri agar operasional IPAL memenuhi baku mutu lingkungan yang berlaku.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-ahli-k3-konstruksi-muda',
			'title'      => 'Pembinaan dan Sertifikasi Ahli K3 Muda Konstruksi',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'online',
			'lokasi'     => 'surabaya',
			'tgl_label'  => '2 November 2026',
			'tgl_mulai'  => '2026-11-02',
			'badge'      => 'Termasuk Sertifikat Ahli K3 Konstruksi KEMNAKER RI',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Meningkatkan kapasitas pengawas proyek dan engineer sipil dalam menyusun Rencana Keselamatan Konstruksi (RKK) dan mengawal penerapan K3 di seluruh tahapan proyek.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'sertifikasi-operator-crane-kelas-3',
			'title'      => 'Pembinaan dan Sertifikasi Operator Overhead Crane Kelas 3',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'offline',
			'lokasi'     => 'semarang',
			'tgl_label'  => '6 November 2026',
			'tgl_mulai'  => '2026-11-06',
			'badge'      => 'Termasuk SIO Operator Crane KEMNAKER RI',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Pelatihan teknis pengoperasian overhead crane, inspeksi sling dan tali kawat baja, kalkulasi kapasitas angkat, serta sinyal komunikasi rigger yang aman.',
			'kurikulum'  => $tkbt_kurikulum,
		),
	);

	$non_sertifikasi = array(
		array(
			'slug'       => 'pelatihan-awareness-k3-umum-perusahaan',
			'title'      => 'Pelatihan Awareness K3 Umum dan Budaya Keselamatan',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '12 September 2026',
			'tgl_mulai'  => '2026-09-12',
			'badge'      => 'Termasuk E-Certificate Keikutsertaan PT Fresh Galang Mandiri',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Workshop aplikatif untuk membangun kesadaran keselamatan kerja di seluruh lini karyawan agar mampu mengenali potensi bahaya harian dan menumbuhkan budaya kerja nihil kecelakaan.',
			'kurikulum'  => $ak3u_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-hiradc-dan-job-safety-analysis',
			'title'      => 'Workshop Penyusunan HIRADC & Job Safety Analysis (JSA)',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '14 September 2026',
			'tgl_mulai'  => '2026-09-14',
			'badge'      => 'Termasuk Template Dokumen HIRADC & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Panduan langkah demi langkah menyusun identifikasi bahaya, penilaian risiko, penentuan hierarki pengendalian, serta lembar Job Safety Analysis yang siap diterapkan di perusahaan.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-investigasi-kecelakaan-kerja-rcfa',
			'title'      => 'Teknik Investigasi Kecelakaan Kerja & Root Cause Analysis',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '17 September 2026',
			'tgl_mulai'  => '2026-09-17',
			'badge'      => 'Termasuk Studi Kasus Nyata & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Membekali tim HSE dan supervisor dengan metode wawancara saksi, pengumpulan bukti lapangan, serta analisis akar masalah agar insiden serupa tidak terulang kembali.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-implementasi-iso-9001-2015',
			'title'      => 'Pelatihan Pemahaman & Implementasi ISO 9001:2015',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '20 September 2026',
			'tgl_mulai'  => '2026-09-20',
			'badge'      => 'Termasuk Modul Klausul ISO 9001:2015 & Sertifikat',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Pelatihan praktis memahami seluruh klausul Sistem Manajemen Mutu ISO 9001:2015, dokumentasi prosedur kerja, pengukuran sasaran mutu, dan persiapan audit eksternal.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-implementasi-iso-14001-2015',
			'title'      => 'Pelatihan Sistem Manajemen Lingkungan ISO 14001:2015',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'hybrid',
			'lokasi'     => 'bandung',
			'tgl_label'  => '23 September 2026',
			'tgl_mulai'  => '2026-09-23',
			'badge'      => 'Termasuk Panduan Aspek Dampak Lingkungan & Sertifikat',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Membantu organisasi merancang sistem pengelolaan lingkungan yang sistematis, mengurangi limbah operasional, dan meningkatkan kepatuhan terhadap regulasi lingkungan hidup.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-manajemen-tanggap-darurat-erp',
			'title'      => 'Pelatihan Emergency Response Plan (ERP) & Simulasi Evakuasi',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'surabaya',
			'tgl_label'  => '26 September 2026',
			'tgl_mulai'  => '2026-09-26',
			'badge'      => 'Termasuk Panduan Skenario Drill & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Merancang struktur komando tanggap darurat, jalur evakuasi, titik kumpul, hingga pelaksanaan simulasi kebakaran dan gempa bumi di gedung perkantoran maupun pabrik.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-loto-lockout-tagout',
			'title'      => 'Pelatihan Pengendalian Energi Berbahaya (Lockout Tagout / LOTO)',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'offline',
			'lokasi'     => 'semarang',
			'tgl_label'  => '30 September 2026',
			'tgl_mulai'  => '2026-09-30',
			'badge'      => 'Termasuk Demonstrasi Perangkat LOTO & Sertifikat',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Pelatihan teknis prosedur isolasi energi mekanik, listrik, hidrolik, dan pneumatik selama pekerjaan perawatan mesin guna mencegah penyalaan tidak terduga.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-behavior-based-safety-bbs',
			'title'      => 'Pelatihan Behavior Based Safety (BBS) untuk Supervisor',
			'kategori'   => 'manajemen-hr',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '4 Oktober 2026',
			'tgl_mulai'  => '2026-10-04',
			'badge'      => 'Termasuk Checklist Observasi BBS & Sertifikat',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Pendekatan komunikasi positif dan observasi perilaku kerja aman bagi lini pengawas untuk menurunkan tindakan tidak aman (unsafe act) di area kerja.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-contractor-safety-management-system',
			'title'      => 'Workshop Contractor Safety Management System (CSMS)',
			'kategori'   => 'manajemen-hr',
			'metode'     => 'online',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '9 Oktober 2026',
			'tgl_mulai'  => '2026-10-09',
			'badge'      => 'Termasuk Template Evaluasi Kontraktor & Sertifikat',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Mengelola keselamatan kerja pihak ketiga mulai dari tahap prakualifikasi kontraktor, penilaian risiko pekerjaan, monitoring lapangan, hingga evaluasi akhir proyek.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-defensive-driving-safety',
			'title'      => 'Pelatihan Defensive Driving & Keselamatan Transportasi',
			'kategori'   => 'k3-safety',
			'metode'     => 'offline',
			'lokasi'     => 'bandung',
			'tgl_label'  => '14 Oktober 2026',
			'tgl_mulai'  => '2026-10-14',
			'badge'      => 'Termasuk Checklist Inspeksi Armada & Sertifikat',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Pelatihan mengemudi antisipatif untuk pengemudi operasional dan armada logistik perusahaan dalam mengenali bahaya jalan raya, manajemen kelelahan, dan kepatuhan lalu lintas.',
			'kurikulum'  => $tkbt_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-ergonomi-perkantoran-dan-industri',
			'title'      => 'Pelatihan Ergonomi Tempat Kerja & Pencegahan Cedera Otot',
			'kategori'   => 'k3-safety',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '18 Oktober 2026',
			'tgl_mulai'  => '2026-10-18',
			'badge'      => 'Termasuk Panduan Penilaian Postur Kerja & Sertifikat',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Evaluasi desain stasiun kerja, teknik angkat beban manual yang benar, dan pencegahan gangguan muskuloskeletal bagi pekerja pabrik maupun karyawan perkantoran.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-pengelolaan-limbah-b3-praktis',
			'title'      => 'Workshop Praktis Pengelolaan Limbah B3 & Pelaporan Festronik',
			'kategori'   => 'lingkungan-iso',
			'metode'     => 'online',
			'lokasi'     => 'surabaya',
			'tgl_label'  => '22 Oktober 2026',
			'tgl_mulai'  => '2026-10-22',
			'badge'      => 'Termasuk Panduan TPS B3 & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Pelatihan teknis pemilahan, pengemasan, pelabelan simbol B3, tata kelola tempat penyimpanan sementara, serta administrasi manifes elektronik.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-5r-kaizen-produktivitas',
			'title'      => 'Pelatihan Implementasi 5R / 5S & Budaya Kaizen Industri',
			'kategori'   => 'manajemen-hr',
			'metode'     => 'hybrid',
			'lokasi'     => 'semarang',
			'tgl_label'  => '26 Oktober 2026',
			'tgl_mulai'  => '2026-10-26',
			'badge'      => 'Termasuk Form Audit 5R & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-2.jpg',
			'overview'   => 'Meningkatkan kerapian area kerja, efisiensi operasional, serta keamanan lantai produksi melalui penerapan prinsip Ringkas, Rapi, Resik, Rawat, dan Rajin.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-safety-leadership-manajer',
			'title'      => 'Pelatihan Safety Leadership bagi Manajer & Pimpinan Proyek',
			'kategori'   => 'manajemen-hr',
			'metode'     => 'online',
			'lokasi'     => 'jakarta',
			'tgl_label'  => '30 Oktober 2026',
			'tgl_mulai'  => '2026-10-30',
			'badge'      => 'Termasuk Toolkit Coaching K3 & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-3.jpg',
			'overview'   => 'Memperkuat peran strategis pimpinan unit kerja dalam mengintegrasikan target keselamatan kerja ke dalam kinerja bisnis dan keterlibatan aktif karyawan.',
			'kurikulum'  => $iso_kurikulum,
		),
		array(
			'slug'       => 'pelatihan-permit-to-work-system',
			'title'      => 'Pelatihan Sistem Izin Kerja Aman (Permit to Work)',
			'kategori'   => 'teknik-konstruksi',
			'metode'     => 'online',
			'lokasi'     => 'yogyakarta',
			'tgl_label'  => '3 November 2026',
			'tgl_mulai'  => '2026-11-03',
			'badge'      => 'Termasuk Contoh Formulir PTW & Sertifikat Pelatihan',
			'image'      => 'pelatihan-k3-1.jpg',
			'overview'   => 'Standardisasi penerbitan izin kerja panas, kerja ketinggian, penggalian, dan pekerjaan kelistrikan guna mengoordinasikan pekerjaan berisiko tinggi secara terkendali.',
			'kurikulum'  => $tkbt_kurikulum,
		),
	);

	$all = array();
	foreach ( $sertifikasi as $item ) {
		$item['jenis']       = 'sertifikasi';
		$item['persyaratan'] = $default_persyaratan;
		$item['fasilitas']   = $default_fasilitas;
		$item['methods']     = $default_methods;
		$all[]               = $item;
	}
	foreach ( $non_sertifikasi as $item ) {
		$item['jenis']       = 'non-sertifikasi';
		$item['persyaratan'] = $default_persyaratan;
		$item['fasilitas']   = $default_fasilitas;
		$item['methods']     = $default_methods;
		$all[]               = $item;
	}

	return $all;
}

/**
 * Execute full seeding safely (idempotent — skips existing slugs).
 *
 * @return array Summary counts.
 */
function fc_run_seeder() {
	fc_seed_taxonomies();
	fc_seed_theme_pages();

	$created   = 0;
	$skipped   = 0;
	$trainings = fc_get_sample_trainings();
	$base_time = current_time( 'timestamp' );

	foreach ( $trainings as $index => $data ) {
		$existing = get_page_by_path( $data['slug'], OBJECT, 'pelatihan' );
		if ( $existing instanceof WP_Post ) {
			++$skipped;
			continue;
		}

		// Ensure deterministic ordering so flagship TKBT appears first on default "Terbaru" sort.
		$post_date = gmdate( 'Y-m-d H:i:s', $base_time - ( $index * 3600 ) );

		$post_id = wp_insert_post(
			array(
				'post_title'   => $data['title'],
				'post_name'    => $data['slug'],
				'post_content' => $data['overview'],
				'post_excerpt' => wp_trim_words( $data['overview'], 24 ),
				'post_status'  => 'publish',
				'post_type'    => 'pelatihan',
				'post_date'    => $post_date,
			)
		);

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		wp_set_object_terms( $post_id, $data['kategori'], 'kategori_pelatihan' );
		wp_set_object_terms( $post_id, $data['metode'], 'metode_pelatihan' );
		wp_set_object_terms( $post_id, $data['jenis'], 'jenis_sertifikasi' );
		wp_set_object_terms( $post_id, $data['lokasi'], 'lokasi_pelatihan' );

		update_post_meta( $post_id, '_fc_tanggal_label', $data['tgl_label'] );
		update_post_meta( $post_id, '_fc_tanggal_mulai', $data['tgl_mulai'] );
		update_post_meta( $post_id, '_fc_sertifikat_badge', $data['badge'] );
		update_post_meta( $post_id, '_fc_fallback_image', $data['image'] );
		update_post_meta( $post_id, '_fc_kurikulum', $data['kurikulum'] );
		update_post_meta( $post_id, '_fc_persyaratan', $data['persyaratan'] );
		update_post_meta( $post_id, '_fc_fasilitas', $data['fasilitas'] );
		update_post_meta( $post_id, '_fc_training_method', $data['methods'] );

		$kota_term = get_term_by( 'slug', $data['lokasi'], 'lokasi_pelatihan' );
		$kota_name = $kota_term ? $kota_term->name : 'Yogyakarta';

		$jadwal = isset( $data['jadwal'] ) ? $data['jadwal'] : array(
			array(
				'tanggal' => $data['tgl_label'],
				'tempat'  => 'online' === $data['metode'] ? 'Zoom Meeting / LMS' : 'Training Center Fresh Consultant',
				'kota'    => $kota_name,
			),
		);
		update_post_meta( $post_id, '_fc_jadwal_list', $jadwal );

		++$created;
	}

	update_option( 'fc_seed_version', FC_SEED_VERSION );

	return array(
		'created' => $created,
		'skipped' => $skipped,
	);
}

/**
 * Auto-seed once on theme activation or first boot if empty.
 */
function fc_maybe_auto_seed() {
	if ( get_option( 'fc_seed_version' ) === FC_SEED_VERSION ) {
		return;
	}

	if ( ! post_type_exists( 'pelatihan' ) ) {
		return;
	}

	fc_run_seeder();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'fc_run_seeder', 20 );
add_action( 'init', 'fc_maybe_auto_seed', 30 );

/**
 * Add WP Admin submenu under Pelatihan to manually re-sync demo data anytime.
 */
function fc_add_seeder_admin_page() {
	add_submenu_page(
		'edit.php?post_type=pelatihan',
		__( 'Sinkronkan Data Demo', 'fresh-consultant' ),
		__( 'Data Demo', 'fresh-consultant' ),
		'manage_options',
		'fc-demo-seeder',
		'fc_render_seeder_admin_page'
	);
}
add_action( 'admin_menu', 'fc_add_seeder_admin_page' );

/**
 * Render admin page for manual demo seeding.
 */
function fc_render_seeder_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['fc_run_seeder_btn'] ) && check_admin_referer( 'fc_manual_seed_action', 'fc_manual_seed_nonce' ) ) {
		$result = fc_run_seeder();
		flush_rewrite_rules();
		$notice = sprintf(
			/* translators: 1: created count, 2: skipped count */
			__( 'Sinkronisasi selesai: %1$d program baru ditambahkan, %2$d program sudah tersedia.', 'fresh-consultant' ),
			$result['created'],
			$result['skipped']
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sinkronkan Data Demo Fresh Consultant', 'fresh-consultant' ); ?></h1>
		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Klik tombol di bawah untuk memastikan seluruh taksonomi, 31 contoh Program Pelatihan (Sertifikasi & Non Sertifikasi), serta halaman Pendaftaran Pelatihan tersedia lengkap.', 'fresh-consultant' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'fc_manual_seed_action', 'fc_manual_seed_nonce' ); ?>
			<button type="submit" name="fc_run_seeder_btn" class="button button-primary">
				<?php esc_html_e( 'Sinkronkan Data Demo & Flush Permalinks', 'fresh-consultant' ); ?>
			</button>
		</form>
	</div>
	<?php
}
