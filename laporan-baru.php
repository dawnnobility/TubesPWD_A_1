<?php


// 1. Bootstrap & Autentikasi
require_once __DIR__ . "/auth.php";

wajib_peran(array("teknisi", "pelapor"));

$kembali = halaman("laporan-baru");
$pengguna = pengguna_aktif();

// 2. Pemrosesan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $fasilitas_id = isset($_POST["fasilitas_id"]) ? (int) $_POST["fasilitas_id"] : 0;
    $nomor_ruang = post_teks("nomor_ruang");
    $judul = post_teks("judul");
    $deskripsi = post_teks("deskripsi");
    $prioritas = post_teks("prioritas");
    $lat = post_teks("lat");
    $lng = post_teks("lng");

    // 3. Validasi Input
    $fasilitas = db_one("SELECT * FROM fasilitas
                         WHERE id = " . $fasilitas_id . " AND aktif = 1 LIMIT 1");

    if ($fasilitas === null) {
        flash("galat", "Fasilitas yang dipilih tidak ditemukan atau sudah nonaktif.");
        alihkan($kembali);
    }

    if ($nomor_ruang === "" || strlen($nomor_ruang) > 160) {
        flash("galat", "Nomor ruang wajib diisi dan maksimal 160 karakter.");
        alihkan($kembali);
    }

    if (strlen($judul) < 8 || strlen($judul) > 140) {
        flash("galat", "Judul laporan harus 8 sampai 140 karakter.");
        alihkan($kembali);
    }

    if (strlen($deskripsi) < 20 || strlen($deskripsi) > 1200) {
        flash("galat", "Uraian kondisi harus 20 sampai 1200 karakter.");
        alihkan($kembali);
    }

    if (!in_array($prioritas, prioritas_daftar(), true)) {
        flash("galat", "Prioritas wajib dipilih: Rendah, Sedang, atau Tinggi.");
        alihkan($kembali);
    }

    // 4. Data Lokasi
    $lat_db = "NULL";
    $lng_db = "NULL";

    if ($lat !== "" && $lng !== "" && is_numeric($lat) && is_numeric($lng)) {
        $lat_db = "'" . db_teks($lat) . "'";
        $lng_db = "'" . db_teks($lng) . "'";
    }

    // 5. Upload Foto
    $galat_unggah = "";
    $berkas_foto = berkas_unggahan("foto");
    $foto = simpan_unggahan($berkas_foto, "laporan", $galat_unggah);

    if ($galat_unggah !== "") {
        flash("galat", $galat_unggah);
        alihkan($kembali);
    }

    $foto_db = "NULL";

    if ($foto !== "") {
        $foto_db = "'" . db_teks($foto) . "'";
    }

    // 6. Simpan Laporan
    $waktu = date("Y-m-d H:i:s");

    $sql = "INSERT INTO laporan
        (kode, pelapor_id, fasilitas_id, nomor_ruang, judul, deskripsi, prioritas, status,
         teknisi_id, lat, lng, foto, dibuat, diperbarui)
        VALUES
        ('TMP-" . time() . "-" . rand(100, 999) . "',
         " . (int) $pengguna["id"] . ",
         " . (int) $fasilitas_id . ",
         '" . db_teks($nomor_ruang) . "',
         '" . db_teks($judul) . "',
         '" . db_teks($deskripsi) . "',
         '" . db_teks($prioritas) . "',
         'baru',
         NULL,
         " . $lat_db . ",
         " . $lng_db . ",
         " . $foto_db . ",
         '" . $waktu . "', '" . $waktu . "')";

    $id_laporan = db_insert($sql);

    $kode = "SGP-" . date("Y") . "-" . str_pad($id_laporan, 4, "0", STR_PAD_LEFT);
    db_query("UPDATE laporan SET kode = '" . $kode . "' WHERE id = " . (int) $id_laporan);

    db_query("INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
        VALUES (" . (int) $id_laporan . ", " . (int) $pengguna["id"] . ", 'baru',
        '" . db_teks("Laporan diterima sistem dan menunggu verifikasi admin.") . "',
        '" . $waktu . "')");

    flash("sukses", "Laporan " . $kode . " berhasil dikirim. Pantau statusnya pada halaman tiket.");
    alihkan(halaman("laporan-detail") . "?id=" . (int) $id_laporan);
}

// 7. Data Fasilitas
$daftar_fasilitas = db_all("SELECT * FROM fasilitas WHERE aktif = 1
    ORDER BY gedung ASC, lantai ASC");

$kelompok = array();

foreach ($daftar_fasilitas as $fasilitas) {
    $kelompok[$fasilitas["gedung"]][] = $fasilitas;
}

$pilih_fasilitas = get_int("fasilitas");

// 8. Konfigurasi Halaman
$judul_halaman = "Laporan baru";
$halaman_ini = "laporan-baru";
$nav_aktif = "laporan-baru";
$keterangan_halaman = "Satu tiket untuk satu gangguan. Isi gedung, lantai, dan nomor ruang agar teknisi cepat menemukan.";

// 9. Render Halaman
require __DIR__ . "/head.php";
require __DIR__ . "/laporan-baru.xhtml";
require __DIR__ . "/foot.php";
