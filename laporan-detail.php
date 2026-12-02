<?php


// 1. Bootstrap & Autentikasi
require_once __DIR__ . "/auth.php";

wajib_masuk();

$pengguna = pengguna_aktif();

// 2. Pemrosesan POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_aksi = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $laporan_aksi = db_one("SELECT * FROM laporan WHERE id = " . $id_aksi . " LIMIT 1");

    if ($laporan_aksi === null) {
        flash("galat", "Tiket tidak ditemukan.");
        alihkan(halaman("laporan"));
    }

    $alamat_kembali = halaman("laporan-detail") . "?id=" . (int) $laporan_aksi["id"];
    csrf_periksa($alamat_kembali);

    $aksi = post_teks("aksi");
    $catatan = post_teks("catatan");
    $prioritas_baru = post_teks("prioritas");
    $waktu = date("Y-m-d H:i:s");

    // 3. Aksi Hapus Tiket
    if ($aksi === "hapus") {
        $pemilik = (int) $laporan_aksi["pelapor_id"] === (int) $pengguna["id"];

        if (!$pemilik) {
            flash("galat", "Hanya pelapor pemilik tiket yang dapat membatalkan laporan.");
            alihkan($alamat_kembali);
        }

        if ($laporan_aksi["status"] !== "baru") {
            flash("galat", "Tiket yang sudah diverifikasi tidak dapat dibatalkan. Hubungi admin.");
            alihkan($alamat_kembali);
        }

        db_query("DELETE FROM riwayat WHERE laporan_id = " . (int) $laporan_aksi["id"]);
        db_query("DELETE FROM laporan WHERE id = " . (int) $laporan_aksi["id"]);

        flash("sukses", "Tiket " . $laporan_aksi["kode"] . " dibatalkan dan dihapus.");
        alihkan(halaman("laporan"));
    }

    // 4. Aksi Verifikasi & Tolak
    if ($aksi === "verifikasi" || $aksi === "tolak") {
        if ($pengguna["role"] !== "admin") {
            flash("galat", "Tindakan ini hanya dapat dilakukan admin fasilitas.");
            alihkan($alamat_kembali);
        }
    }

    if ($aksi === "verifikasi") {
        if ($laporan_aksi["status"] !== "baru") {
            flash("galat", "Hanya tiket baru yang dapat diverifikasi.");
            alihkan($alamat_kembali);
        }

        if (!in_array($prioritas_baru, prioritas_daftar(), true)) {
            flash("galat", "Pilih prioritas tiket: Rendah, Sedang, atau Tinggi.");
            alihkan($alamat_kembali);
        }

        if ($catatan === "") {
            $catatan = "Laporan diverifikasi dan masuk antrian teknisi.";
        }

        db_query("UPDATE laporan SET status = 'diverifikasi',
            prioritas = '" . db_teks($prioritas_baru) . "', diperbarui = '" . $waktu . "'
            WHERE id = " . (int) $laporan_aksi["id"]);

        db_query("INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
            VALUES (" . (int) $laporan_aksi["id"] . ", " . (int) $pengguna["id"] . ",
            'diverifikasi', '" . db_teks($catatan) . "', '" . $waktu . "')");

        flash("sukses", "Tiket " . $laporan_aksi["kode"] . " diverifikasi.");
        alihkan($alamat_kembali);
    }

    // 5. Aksi Tolak
    if ($aksi === "tolak") {
        if ($laporan_aksi["status"] !== "baru" && $laporan_aksi["status"] !== "diverifikasi") {
            flash("galat", "Hanya tiket baru atau terverifikasi yang dapat ditolak.");
            alihkan($alamat_kembali);
        }

        if ($catatan === "") {
            flash("galat", "Alasan penolakan wajib diisi.");
            alihkan($alamat_kembali);
        }

        db_query("UPDATE laporan SET status = 'ditolak', diperbarui = '" . $waktu . "'
            WHERE id = " . (int) $laporan_aksi["id"]);

        db_query("INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
            VALUES (" . (int) $laporan_aksi["id"] . ", " . (int) $pengguna["id"] . ",
            'ditolak', '" . db_teks($catatan) . "', '" . $waktu . "')");

        flash("sukses", "Tiket " . $laporan_aksi["kode"] . " ditolak dengan alasan yang tercatat.");
        alihkan($alamat_kembali);
    }

    // 6. Aksi Mulai Kerjakan
    if ($aksi === "mulai") {
        if ($pengguna["role"] !== "teknisi") {
            flash("galat", "Tindakan ini hanya dapat dilakukan teknisi.");
            alihkan($alamat_kembali);
        }

        if ($laporan_aksi["status"] !== "diverifikasi") {
            flash("galat", "Tiket ini tidak sedang menunggu teknisi.");
            alihkan($alamat_kembali);
        }

        if ($catatan === "") {
            $catatan = "Teknisi mulai memeriksa lokasi.";
        }

        db_query("UPDATE laporan SET status = 'dikerjakan', teknisi_id = "
            . (int) $pengguna["id"] . ", diperbarui = '" . $waktu . "'
            WHERE id = " . (int) $laporan_aksi["id"] . " AND status = 'diverifikasi'");

        if (db_terpengaruh() === 0) {
            flash("galat", "Tiket sudah diambil teknisi lain.");
            alihkan($alamat_kembali);
        }

        db_query("INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
            VALUES (" . (int) $laporan_aksi["id"] . ", " . (int) $pengguna["id"] . ",
            'dikerjakan', '" . db_teks($catatan) . "', '" . $waktu . "')");

        flash("sukses", "Tiket " . $laporan_aksi["kode"] . " sekarang Anda kerjakan.");
        alihkan($alamat_kembali);
    }

    // 7. Aksi Selesai
    if ($aksi === "selesai") {
        $teknisi_saya = (int) $laporan_aksi["teknisi_id"] === (int) $pengguna["id"];

        if ($pengguna["role"] !== "teknisi" || !$teknisi_saya) {
            flash("galat", "Hanya teknisi pemilik tiket yang dapat menandai selesai.");
            alihkan($alamat_kembali);
        }

        if ($laporan_aksi["status"] !== "dikerjakan") {
            flash("galat", "Tiket harus berstatus dikerjakan sebelum ditutup.");
            alihkan($alamat_kembali);
        }

        if (strlen($catatan) < 10) {
            flash("galat", "Catatan pekerjaan wajib diisi minimal 10 karakter.");
            alihkan($alamat_kembali);
        }

        db_query("UPDATE laporan SET status = 'selesai', diperbarui = '" . $waktu . "'
            WHERE id = " . (int) $laporan_aksi["id"]);

        db_query("INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
            VALUES (" . (int) $laporan_aksi["id"] . ", " . (int) $pengguna["id"] . ",
            'selesai', '" . db_teks($catatan) . "', '" . $waktu . "')");

        flash("sukses", "Tiket " . $laporan_aksi["kode"] . " ditutup sebagai selesai.");
        alihkan($alamat_kembali);
    }

    flash("galat", "Tindakan tidak dikenali.");
    alihkan($alamat_kembali);
}

// 8. Ambil Data Tiket
$id = get_int("id");

$laporan = db_one("SELECT l.*, f.gedung, f.lantai,
        p.nama AS nama_pelapor, p.email,
        t.nama AS nama_teknisi
    FROM laporan l
    LEFT JOIN fasilitas f ON f.id = l.fasilitas_id
    LEFT JOIN pengguna p ON p.id = l.pelapor_id
    LEFT JOIN pengguna t ON t.id = l.teknisi_id
    WHERE l.id = " . $id . " LIMIT 1");

if ($laporan === null) {
    flash("galat", "Tiket tidak ditemukan.");
    alihkan(halaman("laporan"));
}

// 9. Hak Akses
$boleh_lihat = false;

if ($pengguna["role"] === "admin") {
    $boleh_lihat = true;
} elseif ($pengguna["role"] === "teknisi") {
    $boleh_lihat = $laporan["status"] === "diverifikasi"
        || (int) $laporan["teknisi_id"] === (int) $pengguna["id"];
} elseif ((int) $laporan["pelapor_id"] === (int) $pengguna["id"]) {
    $boleh_lihat = true;
}

if (!$boleh_lihat) {
    flash("galat", "Anda tidak memiliki akses ke tiket ini.");
    alihkan(halaman("laporan"));
}

// 10. Riwayat Tiket
$riwayat = db_all("SELECT r.*, u.nama, u.role
    FROM riwayat r
    LEFT JOIN pengguna u ON u.id = r.pengguna_id
    WHERE r.laporan_id = " . (int) $laporan["id"] . "
    ORDER BY r.dibuat ASC, r.id ASC");

// 11. Hak & Tombol Aksi
$pemilik = (int) $laporan["pelapor_id"] === (int) $pengguna["id"];
$teknisi_saya = (int) $laporan["teknisi_id"] === (int) $pengguna["id"];
$prioritas_terpilih = in_array($laporan["prioritas"], prioritas_daftar(), true)
    ? $laporan["prioritas"] : "";
$bisa_verifikasi = $pengguna["role"] === "admin" && $laporan["status"] === "baru";
$bisa_tolak = $pengguna["role"] === "admin"
    && ($laporan["status"] === "baru" || $laporan["status"] === "diverifikasi");
$bisa_klaim = $pengguna["role"] === "teknisi" && $laporan["status"] === "diverifikasi";
$bisa_selesai = $pengguna["role"] === "teknisi" && $teknisi_saya
    && $laporan["status"] === "dikerjakan";

// 12. Konfigurasi Halaman
$judul_halaman = $laporan["judul"];
$halaman_ini = "laporan-detail";
$nav_aktif = "laporan";
$keterangan_halaman = $laporan["kode"];

// 13. Render Halaman
require __DIR__ . "/head.php";
require __DIR__ . "/laporan-detail.xhtml";
require __DIR__ . "/foot.php";
