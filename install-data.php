<?php

// ---------------------------------------------------------------------------
// Data contoh untuk pemasangan awal.
// Dipisahkan dari install-inti.php agar isi demo mudah diperiksa dan diubah
// tanpa menyentuh logika pembuatan tabel atau pemasangan basis data.
// ---------------------------------------------------------------------------


function inti_data_pengguna()
{
    return array(
        array("Rina Kusumastuti", "admin", "admin@uajy.ac.id", "admin123", "admin"),
        array("Yohanes Bagas Pratama", "teknisi", "teknisi@uajy.ac.id", "teknisi123", "teknisi"),
        array("Maria Elisabeth Sari", "teknisi2", "teknisi2@uajy.ac.id", "teknisi123", "teknisi"),
        array("Aditya Nurwibowo", "mahasiswa", "mahasiswa@uajy.ac.id", "mahasiswa123", "pelapor"),
        array("Lucia Widyastuti", "dosen", "dosen@uajy.ac.id", "dosen123", "pelapor")
    );
}


function inti_data_fasilitas()
{
    return array(
        array("Gedung Thomas Aquinas", "1"),
        array("Gedung Thomas Aquinas", "2"),
        array("Gedung Thomas Aquinas", "3"),
        array("Gedung Bonaventura", "1"),
        array("Gedung Bonaventura", "2"),
        array("Gedung Franciskus", "1"),
        array("Gedung Ignatius Loyola", "2"),
        array("Perpustakaan Pusat", "1"),
        array("Area Luar", "0")
    );
}


function inti_data_laporan()
{
    return array(
        array(
            "judul" => "Lampu ruang kuliah TA-204 mati sebagian",
            "fasilitas" => "Gedung Thomas Aquinas|2", "nomor_ruang" => "TA-204",
            "prioritas" => "Tinggi",
            "jam" => 5,
            "deskripsi" => "Empat lampu di baris belakang ruang TA-204 tidak menyala sejak kuliah pagi. Ruangan menjadi gelap saat proyektor digunakan dan mahasiswa kesulitan membaca catatan.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Empat lampu baris belakang mati; ruang gelap saat proyektor dipakai."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 35,
                    "catatan" => "Foto dan lokasi sesuai. Diteruskan ke tim listrik dengan prioritas tinggi."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 95,
                    "catatan" => "Panel lampu diperiksa; dua ballast dicurigai rusak dan penggantian dijadwalkan besok pagi.")
            )
        ),
        array(
            "judul" => "AC ruang dosen Bonaventura menetes ke meja kerja",
            "fasilitas" => "Gedung Bonaventura|1", "nomor_ruang" => "BO-101",
            "prioritas" => "Sedang",
            "jam" => 20,
            "deskripsi" => "AC di sudut timur ruang dosen meneteskan air ke meja kerja. Dokumen sudah dipindahkan dan ember kecil dipasang untuk menampung tetesan.",
            "lat" => "-7.7825000", "lng" => "110.4091000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "AC menetes ke meja kerja; dokumen dipindahkan dan ember dipasang."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 55,
                    "catatan" => "Diverifikasi. Unit AC berada di area kerja dosen, mohon ditangani hari ini."),
                array("status" => "dikerjakan", "oleh" => "teknisi2", "tunda" => 240,
                    "catatan" => "Selang drainase dibongkar dan dibersihkan; baki penampung ditutup sementara.")
            )
        ),
        array(
            "judul" => "Proyektor ruang TA-201 tidak menyala",
            "fasilitas" => "Gedung Thomas Aquinas|2", "nomor_ruang" => "TA-201",
            "prioritas" => "Tinggi",
            "jam" => 30,
            "deskripsi" => "Proyektor tidak menyala saat mata kuliah dimulai. Indikator lampu standby berkedip merah dan remote tidak merespons.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Proyektor tidak menyala; indikator standby berkedip merah."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 20,
                    "catatan" => "Laporan lengkap, diteruskan ke teknisi audio visual."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 50,
                    "catatan" => "Kabel HDMI dan lampu proyektor diperiksa; lampu proyektor diganti."),
                array("status" => "selesai", "oleh" => "teknisi", "tunda" => 480,
                    "catatan" => "Lampu proyektor diganti dan gambar diuji bersama mahasiswa. Perangkat kembali normal.")
            )
        ),
        array(
            "judul" => "Kran wastafel toilet Bonaventura 2 bocor terus",
            "fasilitas" => "Gedung Bonaventura|2", "nomor_ruang" => "Toilet Lantai 2",
            "prioritas" => "Rendah",
            "jam" => 72,
            "deskripsi" => "Kran wastafel kedua tidak dapat ditutup rapat sehingga air terus mengalir. Lantai di sekitar wastafel menjadi licin.",
            "lat" => "-7.7825000", "lng" => "110.4091000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Kran wastafel kedua tidak bisa ditutup rapat, air terus mengalir."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 90,
                    "catatan" => "Diverifikasi sebagai perbaikan ringan, masuk antrian teknisi."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 180,
                    "catatan" => "Karet kran diganti dan sambungan dirapatkan."),
                array("status" => "selesai", "oleh" => "teknisi", "tunda" => 360,
                    "catatan" => "Kran sudah tidak menetes setelah uji aliran 15 menit. Wastafel dibersihkan.")
            )
        ),
        array(
            "judul" => "Kursi peserta seminar di IG-202 patah",
            "fasilitas" => "Gedung Ignatius Loyola|2", "nomor_ruang" => "IG-202",
            "prioritas" => "Sedang",
            "jam" => 25,
            "deskripsi" => "Satu kursi di baris ketiga patah pada bagian rangka bawah. Kursi sudah dipindahkan ke gudang agar tidak dipakai peserta lain.",
            "lat" => "-7.7832000", "lng" => "110.4088000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Rangka kursi baris ketiga patah; kursi dipindahkan ke gudang."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 130,
                    "catatan" => "Diverifikasi. Kursi diganti sementara, perbaikan rangka menunggu vendor mebel.")
            )
        ),
        array(
            "judul" => "Wi-Fi Lab Komputer FTI lambat saat praktikum",
            "fasilitas" => "Gedung Thomas Aquinas|3", "nomor_ruang" => "Lab Komputer FTI",
            "prioritas" => "Tinggi",
            "jam" => 1,
            "deskripsi" => "Akses Wi-Fi di Lab Komputer FTI sangat lambat saat 36 komputer dipakai bersamaan. Mahasiswa tidak dapat membuka materi praktikum dan sering terputus.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Wi-Fi lambat saat 36 komputer dipakai; mahasiswa tidak dapat membuka materi.")
            )
        ),
        array(
            "judul" => "Sampah koridor Thomas Aquinas menumpuk",
            "fasilitas" => "Gedung Thomas Aquinas|1", "nomor_ruang" => "Lobi Utama",
            "prioritas" => "Rendah",
            "jam" => 2,
            "deskripsi" => "Tempat sampah di koridor menuju tangga utama sudah penuh sejak pagi dan ada tumpahan di lantai. Bau mulai tercium sampai lobi.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Tempat sampah koridor penuh dan ada tumpahan di lantai.")
            )
        ),
        array(
            "judul" => "Pintu aula Franciskus macet saat dibuka",
            "fasilitas" => "Gedung Franciskus|1", "nomor_ruang" => "Aula Franciskus",
            "prioritas" => "Sedang",
            "jam" => 96,
            "deskripsi" => "Daun pintu sisi kanan aula sulit dibuka. Kerusakan sudah dilaporkan juga melalui petugas resepsionis saat acara berlangsung.",
            "lat" => "-7.7830000", "lng" => "110.4093000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Daun pintu sisi kanan aula sulit dibuka; sudah dilaporkan ke resepsionis."),
                array("status" => "ditolak", "oleh" => "admin", "tunda" => 120,
                    "catatan" => "Laporan duplikat dengan tiket lain yang sudah ditangani teknisi. Silakan pantau tiket tersebut.")
            )
        ),
        array(
            "judul" => "Stop kontak dekat meja server terasa panas",
            "fasilitas" => "Gedung Thomas Aquinas|3", "nomor_ruang" => "TA-305",
            "prioritas" => "Tinggi",
            "jam" => 2,
            "deskripsi" => "Stop kontak di dekat meja server terasa panas dan mengeluarkan bau gosong. Mahasiswa diminta menjauh dari area tersebut sampai pemeriksaan selesai.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Stop kontak dekat meja server panas dan berbau gosong."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 15,
                    "catatan" => "Darurat listrik, area sudah dikosongkan. Diteruskan segera ke teknisi."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 40,
                    "catatan" => "Aliran listrik ke stop kontak diputus; kabel dan terminal diperiksa.")
            )
        ),
        array(
            "judul" => "Lampu area parkir timur padam",
            "fasilitas" => "Area Luar|0", "nomor_ruang" => "Area Parkir Timur",
            "prioritas" => "Tinggi",
            "jam" => 144,
            "deskripsi" => "Dua dari lima lampu taman di area parkir timur padam. Area menjadi gelap setelah pukul 18.00 dan rawan bagi mahasiswa yang pulang malam.",
            "lat" => "-7.7822000", "lng" => "110.4103000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Dua dari lima lampu taman parkir timur padam."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 60,
                    "catatan" => "Diverifikasi, lokasi masuk area luar gedung. Diteruskan ke tim kelistrikan."),
                array("status" => "dikerjakan", "oleh" => "teknisi2", "tunda" => 180,
                    "catatan" => "Ballast dan kabel lampu taman diperiksa; dua lampu diganti."),
                array("status" => "selesai", "oleh" => "teknisi2", "tunda" => 360,
                    "catatan" => "Dua lampu taman diganti dan dinyalakan saat pengujian malam. Area parkir kembali terang.")
            )
        ),
        array(
            "judul" => "Dispenser ruang baca perpustakaan kosong",
            "fasilitas" => "Perpustakaan Pusat|1", "nomor_ruang" => "Ruang Baca",
            "prioritas" => "Rendah",
            "jam" => 120,
            "deskripsi" => "Galon dispenser di ruang baca sudah kosong dan tidak ada cadangan di gudang lantai satu. Pengunjung perpustakaan tidak mendapat air minum.",
            "lat" => "-7.7827000", "lng" => "110.4099000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Galon dispenser kosong dan tidak ada cadangan."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 30,
                    "catatan" => "Diverifikasi, kebutuhan rumah tangga. Diteruskan ke petugas perpustakaan."),
                array("status" => "dikerjakan", "oleh" => "teknisi2", "tunda" => 60,
                    "catatan" => "Galon baru dipasang dan dispenser dibersihkan."),
                array("status" => "selesai", "oleh" => "teknisi2", "tunda" => 120,
                    "catatan" => "Dispenser sudah berfungsi dan galon cadangan disimpan di gudang lantai satu.")
            )
        ),
        array(
            "judul" => "Kunci duplikat ruang dosen hilang",
            "fasilitas" => "Gedung Bonaventura|1", "nomor_ruang" => "BO-101",
            "prioritas" => "Tinggi",
            "jam" => 8,
            "deskripsi" => "Satu kunci duplikat ruang dosen tidak ditemukan setelah rapat program studi. Pintu tetap dapat dikunci, tetapi silinder perlu diganti agar keamanan ruang terjaga.",
            "lat" => "-7.7825000", "lng" => "110.4091000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Kunci duplikat ruang dosen hilang; perlu penggantian silinder."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 25,
                    "catatan" => "Diverifikasi bersama kepala ruang. Penggantian silinder disetujui."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 55,
                    "catatan" => "Silinder lama dibongkar dan kunci baru dipesan sesuai nomor seri.")
            )
        ),
        array(
            "judul" => "Lift Thomas Aquinas berbunyi kasar",
            "fasilitas" => "Gedung Thomas Aquinas|1", "nomor_ruang" => "Lobi Utama",
            "prioritas" => "Tinggi",
            "jam" => 3,
            "deskripsi" => "Lift naik dari lantai 1 ke lantai 3 dengan bunyi kasar dan bergetar. Penumpang diminta menggunakan tangga sementara sampai pemeriksaan selesai.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Lift berbunyi kasar dan bergetar saat naik dari lantai 1 ke 3."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 45,
                    "catatan" => "Diverifikasi. Lift dibatasi satu penumpang sampai teknisi datang.")
            )
        ),
        array(
            "judul" => "Toilet lantai 2 Bonaventura tersumbat",
            "fasilitas" => "Gedung Bonaventura|2", "nomor_ruang" => "Toilet Lantai 2",
            "prioritas" => "Tinggi",
            "jam" => 1,
            "deskripsi" => "Air di kloset ketiga tidak turun dan mulai meluap ke lantai. Toilet sudah ditutup sementara dengan penanda agar tidak digunakan.",
            "lat" => "-7.7825000", "lng" => "110.4091000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Kloset ketiga meluap; toilet ditutup sementara dengan penanda.")
            )
        ),
        array(
            "judul" => "Tata suara aula Franciskus mendesis",
            "fasilitas" => "Gedung Franciskus|1", "nomor_ruang" => "Aula Franciskus",
            "prioritas" => "Sedang",
            "jam" => 50,
            "deskripsi" => "Speaker kanan mengeluarkan suara mendesis ketika volume dinaikkan untuk acara fakultas. Panitia terpaksa memakai satu speaker selama acara.",
            "lat" => "-7.7830000", "lng" => "110.4093000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Speaker kanan mendesis saat volume dinaikkan untuk acara fakultas."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 120,
                    "catatan" => "Diverifikasi, acara dimulai besok. Diteruskan ke teknisi audio."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 240,
                    "catatan" => "Kabel speaker kanan dirapikan dan konektor XLR diganti."),
                array("status" => "selesai", "oleh" => "teknisi", "tunda" => 360,
                    "catatan" => "Speaker diuji dengan volume acara selama 30 menit tanpa desis. Konektor lama disimpan.")
            )
        ),
        array(
            "judul" => "Lampu koridor Bonaventura 2 berkedip",
            "fasilitas" => "Gedung Bonaventura|2", "nomor_ruang" => "Koridor BO-208",
            "prioritas" => "Rendah",
            "jam" => 6,
            "deskripsi" => "Lampu koridor lantai 2 berkedip dan kadang mati beberapa detik. Gangguan terjadi sejak sore dan cukup mengganggu saat kelas malam bubar.",
            "lat" => "-7.7825000", "lng" => "110.4091000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Lampu koridor lantai 2 berkedip dan kadang mati.")
            )
        ),
        array(
            "judul" => "Keran air minum kantin Franciskus tidak mengalir",
            "fasilitas" => "Gedung Franciskus|1", "nomor_ruang" => "Area Kantin",
            "prioritas" => "Sedang",
            "jam" => 28,
            "deskripsi" => "Keran air minum di area kantin tidak mengalir sejak pagi. Pedagang dan pengunjung tidak dapat mengisi ulang botol minum.",
            "lat" => "-7.7830000", "lng" => "110.4093000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Keran air minum di kantin tidak mengalir sejak pagi."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 300,
                    "catatan" => "Diverifikasi, kemungkinan pompa atau keran tersumbat. Diteruskan ke tim plumbing.")
            )
        ),
        array(
            "judul" => "Jendela ruang IG-205 tidak dapat dikunci",
            "fasilitas" => "Gedung Ignatius Loyola|2", "nomor_ruang" => "IG-205",
            "prioritas" => "Sedang",
            "jam" => 7,
            "deskripsi" => "Jendela ruang IG-205 tidak dapat dikunci setelah dibuka untuk ventilasi. Ruangan digunakan untuk menyimpan perangkat praktikum.",
            "lat" => "-7.7832000", "lng" => "110.4088000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Jendela ruang IG-205 tidak dapat dikunci setelah dibuka."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 40,
                    "catatan" => "Diverifikasi, keamanan ruang perlu ditangani. Diteruskan ke teknisi."),
                array("status" => "dikerjakan", "oleh" => "teknisi2", "tunda" => 150,
                    "catatan" => "Mekanisme kunci jendela diperiksa; pegangan kunci longgar dan akan diganti.")
            )
        ),
        array(
            "judul" => "Papan tulis ruang TA-302 lepas dari dinding",
            "fasilitas" => "Gedung Thomas Aquinas|3", "nomor_ruang" => "TA-302",
            "prioritas" => "Sedang",
            "jam" => 10,
            "deskripsi" => "Papan tulis lepas dari dinding dan miring ke depan. Papan sudah dibongkar sementara agar tidak jatuh menimpa mahasiswa.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Papan tulis TA-302 lepas dari dinding dan miring ke depan."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 60,
                    "catatan" => "Diverifikasi, papan tulis dibongkar sementara agar tidak jatuh. Perbaikan dijadwalkan.")
            )
        ),
        array(
            "judul" => "Lampu huruf timbul gedung Franciskus mati",
            "fasilitas" => "Area Luar|0", "nomor_ruang" => "Fasad Gedung Franciskus",
            "prioritas" => "Rendah",
            "jam" => 168,
            "deskripsi" => "Lampu huruf timbul pada fasad gedung Franciskus mati total sejak akhir pekan. Nama gedung tidak terlihat saat malam.",
            "lat" => "-7.7830000", "lng" => "110.4093000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Lampu huruf timbul pada fasad gedung Franciskus mati total."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 240,
                    "catatan" => "Diverifikasi, pekerjaan memerlukan tangga dan izin area fasad. Diteruskan ke tim luar."),
                array("status" => "dikerjakan", "oleh" => "teknisi2", "tunda" => 480,
                    "catatan" => "Adaptor dan jalur kabel fasad diperiksa; dua adaptor diganti."),
                array("status" => "selesai", "oleh" => "teknisi2", "tunda" => 1440,
                    "catatan" => "Huruf timbul menyala kembali dan timer diuji. Pekerjaan selesai tanpa kerusakan fasad.")
            )
        ),
        array(
            "judul" => "Mesin fotokopi perpustakaan sering macet",
            "fasilitas" => "Perpustakaan Pusat|1", "nomor_ruang" => "Ruang Layanan",
            "prioritas" => "Sedang",
            "jam" => 120,
            "deskripsi" => "Mesin fotokopi di ruang layanan sering macet dan menelan kertas. Mahasiswa yang membutuhkan salinan referensi harus menunggu petugas membuka panel mesin.",
            "lat" => "-7.7827000", "lng" => "110.4099000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Mesin fotokopi di ruang layanan sering macet dan menelan kertas."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 60,
                    "catatan" => "Diverifikasi. Diteruskan untuk pengecekan apakah mesin termasuk aset kampus."),
                array("status" => "ditolak", "oleh" => "admin", "tunda" => 300,
                    "catatan" => "Mesin fotokopi milik vendor mitra perpustakaan, bukan aset fasilitas kampus. Laporan dialihkan ke layanan vendor.")
            )
        ),
        array(
            "judul" => "Air wastafel toilet Thomas Aquinas 1 keruh",
            "fasilitas" => "Gedung Thomas Aquinas|1", "nomor_ruang" => "Toilet Lantai 1",
            "prioritas" => "Tinggi",
            "jam" => 200,
            "deskripsi" => "Air wastafel di toilet lantai 1 keruh dan berbau sejak pagi. Petugas kebersihan menutup sementara wastafel yang terdampak.",
            "lat" => "-7.7829100", "lng" => "110.4096100",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Air wastafel toilet lantai 1 keruh dan berbau sejak pagi."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 45,
                    "catatan" => "Diverifikasi, keluhan menyangkut kualitas air. Diteruskan ke teknisi dan bagian kebersihan."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 120,
                    "catatan" => "Pipa dan tangki penampung diperiksa; endapan dibersihkan."),
                array("status" => "selesai", "oleh" => "teknisi", "tunda" => 600,
                    "catatan" => "Air sudah jernih setelah pembilasan dan pengecekan pH. Hasil diuji bersama petugas kebersihan.")
            )
        ),
        array(
            "judul" => "Kabel proyektor aula Franciskus terkelupas",
            "fasilitas" => "Gedung Franciskus|1", "nomor_ruang" => "Aula Franciskus",
            "prioritas" => "Tinggi",
            "jam" => 0.5,
            "deskripsi" => "Kabel proyektor di dekat panggung terkelupas dan kawat tembaga terlihat. Kabel sudah dilepas dari aliran listrik agar tidak membahayakan.",
            "lat" => "-7.7830000", "lng" => "110.4093000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "mahasiswa", "tunda" => 0,
                    "catatan" => "Kabel proyektor di aula terkelupas dan terlihat kawat tembaga.")
            )
        ),
        array(
            "judul" => "Pintu otomatis perpustakaan lambat menutup",
            "fasilitas" => "Perpustakaan Pusat|1", "nomor_ruang" => "Pintu Masuk",
            "prioritas" => "Sedang",
            "jam" => 26,
            "deskripsi" => "Pintu otomatis perpustakaan lambat menutup dan kadang berhenti di tengah. Petugas jaga harus menutup manual agar ruangan tetap aman.",
            "lat" => "-7.7827000", "lng" => "110.4099000",
            "riwayat" => array(
                array("status" => "baru", "oleh" => "dosen", "tunda" => 0,
                    "catatan" => "Pintu otomatis perpustakaan lambat menutup dan kadang berhenti di tengah."),
                array("status" => "diverifikasi", "oleh" => "admin", "tunda" => 180,
                    "catatan" => "Diverifikasi, sensor pintu perlu diperiksa agar tidak menutup saat ada pengunjung."),
                array("status" => "dikerjakan", "oleh" => "teknisi", "tunda" => 420,
                    "catatan" => "Sensor dan rel pintu dibersihkan; kecepatan penutupan disetel ulang.")
            )
        )
    );
}


function inti_hitung_riwayat($daftar_laporan)
{
    $jumlah = 0;

    foreach ($daftar_laporan as $laporan) {
        if (isset($laporan["riwayat"])) {
            $jumlah += count($laporan["riwayat"]);
        }
    }

    return $jumlah;
}
