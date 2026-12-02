<?php


// 1. Bootstrap
require_once __DIR__ . "/config.php";


// 2. URL & Navigasi
function sigap_base()
{
    $skrip = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
    $folder = str_replace("\\", "/", dirname($skrip));

    if ($folder === "/" || $folder === ".") {
        return "";
    }

    return rtrim($folder, "/");
}


function aset($jalur)
{
    return sigap_base() . "/" . ltrim($jalur, "/");
}


function halaman($nama)
{
    return sigap_base() . "/" . trim($nama, "/") . ".xhtml";
}


function tindakan($nama)
{
    $nama = trim($nama, "/");

    if (substr($nama, -4) === ".php") {
        $nama = substr($nama, 0, -4);
    }

    return sigap_base() . "/" . $nama . ".php";
}


function alihkan($alamat)
{
    header("Location: " . $alamat);
    exit;
}


// 3. Input Request (POST & GET)
function post_teks($kunci, $bawaan = "")
{
    if (!isset($_POST[$kunci]) || !is_string($_POST[$kunci])) {
        return $bawaan;
    }

    return trim($_POST[$kunci]);
}


function post_mentah($kunci, $bawaan = "")
{
    if (!isset($_POST[$kunci]) || !is_string($_POST[$kunci])) {
        return $bawaan;
    }

    return $_POST[$kunci];
}


function get_teks($kunci, $bawaan = "")
{
    if (!isset($_GET[$kunci]) || !is_string($_GET[$kunci])) {
        return $bawaan;
    }

    return trim($_GET[$kunci]);
}


function get_int($kunci, $bawaan = 0)
{
    if (!isset($_GET[$kunci])) {
        return $bawaan;
    }

    return (int) $_GET[$kunci];
}


// 4. Utilitas Teks & Escaping
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}


function ringkas($teks, $panjang = 90)
{
    $teks = trim($teks);

    if (strlen($teks) <= $panjang) {
        return $teks;
    }

    return substr($teks, 0, $panjang - 3) . "...";
}


function inisial($nama)
{
    $bagian = explode(" ", trim($nama));
    $hasil = "";

    if (count($bagian) > 0 && $bagian[0] !== "") {
        $hasil .= strtoupper(substr($bagian[0], 0, 1));
    }

    if (count($bagian) > 1) {
        $terakhir = $bagian[count($bagian) - 1];
        $hasil .= strtoupper(substr($terakhir, 0, 1));
    }

    return $hasil;
}



// 5. Flash Message
function flash($jenis, $pesan)
{
    if (!isset($_SESSION["flash"])) {
        $_SESSION["flash"] = array();
    }

    $_SESSION["flash"][] = array("jenis" => $jenis, "pesan" => $pesan);
}

function ambil_flash()
{
    if (!isset($_SESSION["flash"])) {
        return array();
    }

    $daftar = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $daftar;
}


// 6. Status, Prioritas & Label
function status_daftar()
{
    return array("baru", "diverifikasi", "dikerjakan", "selesai", "ditolak");
}

function prioritas_daftar()
{
    return array("Rendah", "Sedang", "Tinggi");
}

function peran_label($peran)
{
    switch ($peran) {
        case "admin":
            return "Admin Fasilitas";
        case "teknisi":
            return "Teknisi";
        case "pelapor":
            return "Pelapor";
        default:
            return "Pengguna";
    }
}

function status_label($status)
{
    switch ($status) {
        case "baru":
            return "Baru";
        case "diverifikasi":
            return "Diverifikasi";
        case "dikerjakan":
            return "Dikerjakan";
        case "selesai":
            return "Selesai";
        case "ditolak":
            return "Ditolak";
        default:
            return "Tidak diketahui";
    }
}

function status_kelas($status)
{
    return "status-" . $status;
}


// 7. Lokasi Laporan
function lokasi_laporan($laporan)
{
    $bagian = array();

    if (isset($laporan["gedung"]) && $laporan["gedung"] !== "") {
        $bagian[] = $laporan["gedung"];
    }

    if (isset($laporan["lantai"]) && $laporan["lantai"] !== "") {
        $bagian[] = "lantai " . $laporan["lantai"];
    }

    if (isset($laporan["nomor_ruang"]) && $laporan["nomor_ruang"] !== "") {
        $bagian[] = "ruang " . $laporan["nomor_ruang"];
    }

    return implode(", ", $bagian);
}



// 8. Tanggal & Waktu
function bulan_indo($nomor)
{
    $bulan = array(
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember"
    );

    if (isset($bulan[(int) $nomor])) {
        return $bulan[(int) $nomor];
    }

    return "";
}

function tanggal_indo($waktu, $dengan_jam = true)
{
    if ($waktu === null || $waktu === "") {
        return "-";
    }

    $stempel = strtotime($waktu);

    if ($stempel === false) {
        return "-";
    }

    $teks = date("j", $stempel) . " " . bulan_indo(date("n", $stempel)) . " " . date("Y", $stempel);

    if ($dengan_jam) {
        $teks .= ", " . date("H:i", $stempel);
    }

    return $teks;
}

function waktu_lalu($waktu)
{
    $selisih = time() - strtotime($waktu);

    if ($selisih < 60) {
        return "Baru saja";
    }

    if ($selisih < 3600) {
        return (int) round($selisih / 60) . " menit lalu";
    }

    if ($selisih < 86400) {
        return (int) round($selisih / 3600) . " jam lalu";
    }

    if ($selisih < 172800) {
        return "Kemarin";
    }

    return (int) round($selisih / 86400) . " hari lalu";
}



// 9. Keamanan CSRF
function csrf_token()
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(16));
    }

    return $_SESSION["csrf"];
}

function csrf_field()
{
    static $nomor = 0;
    $nomor++;

    return "<input type=\"hidden\" name=\"csrf\" id=\"csrf-" . $nomor
        . "\" value=\"" . e(csrf_token()) . "\" />";
}


function csrf_periksa($kembali)
{
    $kirim = "";

    if (isset($_POST["csrf"]) && is_string($_POST["csrf"])) {
        $kirim = $_POST["csrf"];
    }

    if (!isset($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $kirim)) {
        flash("galat", "Sesi formulir tidak valid. Silakan ulangi pengiriman.");
        alihkan($kembali);
    }
}


// 10. Upload Berkas
function berkas_unggahan($kunci)
{
    if (isset($_FILES[$kunci]) && is_array($_FILES[$kunci])) {
        return $_FILES[$kunci];
    }

    return array("error" => UPLOAD_ERR_NO_FILE);
}


function simpan_unggahan($berkas, $awalan, &$galat)
{
    $galat = "";

    if (!isset($berkas["error"]) || $berkas["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($berkas["error"] !== UPLOAD_ERR_OK) {
        $galat = "Berkas gagal diunggah. Coba pilih berkas lain.";
        return "";
    }

    if ($berkas["size"] > MAX_UPLOAD) {
        $galat = "Ukuran gambar melebihi 2 MB.";
        return "";
    }

    $info = @getimagesize($berkas["tmp_name"]);

    if ($info === false) {
        $galat = "Berkas yang dipilih bukan gambar yang sah.";
        return "";
    }

    $jenis = array(
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_GIF => "gif",
        IMAGETYPE_WEBP => "webp"
    );

    if (!isset($jenis[$info[2]])) {
        $galat = "Gunakan gambar JPG, PNG, GIF, atau WEBP.";
        return "";
    }

    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0777, true);
    }

    $nama = $awalan . "-" . date("YmdHis") . "-" . bin2hex(random_bytes(4))
        . "." . $jenis[$info[2]];
    $tujuan = UPLOAD_DIR . "/" . $nama;

    if (!move_uploaded_file($berkas["tmp_name"], $tujuan)) {
        $galat = "Gambar tidak dapat disimpan. Periksa izin folder unggahan.";
        return "";
    }

    return $nama;
}


// 11. Foto URL
function foto_url($nama)
{
    if ($nama === null || $nama === "") {
        return "";
    }

    return aset(UPLOAD_URL . "/" . $nama);
}
