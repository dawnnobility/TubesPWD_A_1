<?php


require_once __DIR__ . "/auth.php";

wajib_masuk();

$pengguna = pengguna_aktif();
$peran = $pengguna["role"];

// ------------------------------------------------------------- Batas peran
if ($peran === "admin") {
    $batas = "1 = 1";
} elseif ($peran === "teknisi") {
    $batas = "(l.status = 'diverifikasi' OR l.teknisi_id = " . (int) $pengguna["id"] . ")";
} else {
    $batas = "l.pelapor_id = " . (int) $pengguna["id"];
}

// --------------------------------------------------------------- Penyaring
$status = get_teks("status", "semua");
$status_sah = array("semua", "aktif", "selesai", "ditolak");

if (!in_array($status, $status_sah)) {
    $status = "semua";
}

if ($peran === "teknisi" && $status === "ditolak") {
    $status = "semua";
}

$kunci = get_teks("q");
$syarat = $batas;

if ($status === "aktif") {
    $syarat .= " AND l.status IN ('baru','diverifikasi','dikerjakan')";
} elseif ($status === "selesai") {
    $syarat .= " AND l.status = 'selesai'";
} elseif ($status === "ditolak") {
    $syarat .= " AND l.status = 'ditolak'";
}

if ($kunci !== "") {
    $kunci_db = db_teks(strtolower($kunci));
    $syarat .= " AND (LOWER(l.judul) LIKE '%" . $kunci_db . "%'
        OR LOWER(l.kode) LIKE '%" . $kunci_db . "%'
        OR LOWER(p.nama) LIKE '%" . $kunci_db . "%'
        OR LOWER(l.deskripsi) LIKE '%" . $kunci_db . "%'
        OR LOWER(f.gedung) LIKE '%" . $kunci_db . "%'
        OR LOWER(f.lantai) LIKE '%" . $kunci_db . "%'
        OR LOWER(l.nomor_ruang) LIKE '%" . $kunci_db . "%'
        OR LOWER(l.prioritas) LIKE '%" . $kunci_db . "%')";
}

// ------------------------------------------------------------------ Query
$daftar = db_all("SELECT l.*, f.gedung, f.lantai,
        p.nama AS nama_pelapor, t.nama AS nama_teknisi
    FROM laporan l
    LEFT JOIN fasilitas f ON f.id = l.fasilitas_id
    LEFT JOIN pengguna p ON p.id = l.pelapor_id
    LEFT JOIN pengguna t ON t.id = l.teknisi_id
    WHERE " . $syarat . "
    ORDER BY l.dibuat DESC");

$jumlah = count($daftar);

// -------------------------------------------------------------- Statistik
$statistik = array();

if ($peran === "teknisi") {
    $statistik["antrian"] = (int) db_value("SELECT COUNT(*) FROM laporan l
        WHERE " . $batas . " AND l.status = 'diverifikasi'");
    $statistik["dikerjakan"] = (int) db_value("SELECT COUNT(*) FROM laporan l
        WHERE l.teknisi_id = " . (int) $pengguna["id"] . " AND l.status = 'dikerjakan'");
    $statistik["selesai"] = (int) db_value("SELECT COUNT(*) FROM laporan l
        WHERE l.teknisi_id = " . (int) $pengguna["id"] . " AND l.status = 'selesai'");
} else {
    foreach (array("baru", "diverifikasi", "dikerjakan", "selesai") as $nama_status) {
        $statistik[$nama_status] = (int) db_value("SELECT COUNT(*) FROM laporan l
            WHERE " . $batas . " AND l.status = '" . $nama_status . "'");
    }
}

// Jumlah untuk tab.
$hitung_tab = array();
$hitung_tab["semua"] = (int) db_value("SELECT COUNT(*) FROM laporan l WHERE " . $batas);
$hitung_tab["aktif"] = (int) db_value("SELECT COUNT(*) FROM laporan l
    WHERE " . $batas . " AND l.status IN ('baru','diverifikasi','dikerjakan')");
$hitung_tab["selesai"] = (int) db_value("SELECT COUNT(*) FROM laporan l
    WHERE " . $batas . " AND l.status = 'selesai'");
$hitung_tab["ditolak"] = 0;

if ($peran !== "teknisi") {
    $hitung_tab["ditolak"] = (int) db_value("SELECT COUNT(*) FROM laporan l
        WHERE " . $batas . " AND l.status = 'ditolak'");
}

$parameter_cari = $kunci !== "" ? "&amp;q=" . urlencode($kunci) : "";
$bisa_buat = $peran !== "admin";

$judul_halaman = "Laporan";
$halaman_ini = "laporan";
$nav_aktif = "laporan";

if ($peran === "admin") {
    $keterangan_halaman = "Seluruh tiket gangguan fasilitas kampus.";
} elseif ($peran === "teknisi") {
    $keterangan_halaman = "Antrian terbuka dan tiket yang Anda kerjakan.";
} else {
    $keterangan_halaman = "Tiket yang Anda laporkan beserta statusnya.";
}

require __DIR__ . "/head.php";
require __DIR__ . "/laporan.xhtml";
require __DIR__ . "/foot.php";
