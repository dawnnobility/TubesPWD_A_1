<?php

// ---------------------------------------------------------------------------
define("APP_NAME", "SIGAP");
define("APP_LONG", "Sistem Informasi Gangguan dan Perbaikan Fasilitas");
define("APP_CAMPUS", "Universitas Atma Jaya Yogyakarta");
define("APP_PENGELOLA", "Biro Sarana dan Prasarana");

// ---------------------------------------------------------------------------
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "SIGAP_DATABASE");

// ---------------------------------------------------------------------------
define("UPLOAD_DIR", __DIR__ . "/images");
define("UPLOAD_URL", "images");
define("MAX_UPLOAD", 2097152); // 2 MB

// ---------------------------------------------------------------------------
date_default_timezone_set("Asia/Jakarta");

if (session_id() === "") {
    session_start();
}

// ---------------------------------------------------------------------------
define("PESAN_DB", "Basis data belum siap. Jalankan pemasangan di install.xhtml.");
