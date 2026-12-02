
// 1. Data Petunjuk
var daftarPetunjuk = new Array();
daftarPetunjuk[0] = { id: "judul", teks: "Contoh: Lampu ruang TA-201 mati sebagian" };
daftarPetunjuk[1] = { id: "nomor_ruang", teks: "Contoh: TA-201, dekat papan informasi" };

// 2. Pratinjau Foto
function pasangPratinjau() {
    var input = $("#foto");
    var kotak = $("#pratinjau-foto");

    if (input.length === 0 || kotak.length === 0) {
        return;
    }

    input.change(function () {
        var berkas = this.files;

        if (!berkas || !berkas[0]) {
            return;
        }

        var pembaca = new FileReader();

        pembaca.onload = function (peristiwa) {
            kotak.empty().addClass("pratinjau");
            $("<img />").attr({
                src: peristiwa.target.result,
                alt: "Pratinjau gambar yang dipilih"
            }).appendTo(kotak);
        };

        pembaca.readAsDataURL(berkas[0]);
    });
}

// 3. Batas & Penghitung Input
function pasangBatasNomorRuang() {
    $("#nomor_ruang").prop("maxLength", 160);
}

function pasangPenghitung() {
    var kolom = $("#deskripsi");
    var kotak = $("#hitung-deskripsi");
    var batas = 1200;

    if (kolom.length === 0 || kotak.length === 0) {
        return;
    }

    kolom.prop("maxLength", batas);

    kolom.keyup(function () {
        kotak.text(" " + $(this).val().length + " karakter dari " + batas);
    });
}

// 4. Validasi Formulir
function periksaLaporan() {
    var sah = true;

    sigapBersihkanPetunjuk();
    sigapTulisGalat("#galat-fasilitas, #galat-nomor-ruang, #galat-judul, #galat-deskripsi, #galat-prioritas", "");

    if ($("#fasilitas_id").val() === "") {
        sigapTulisGalat("#galat-fasilitas", "Pilih gedung dan lantai terlebih dahulu.");
        sah = false;
    }

    if ($("#nomor_ruang").val().trim().length < 1) {
        sigapTulisGalat("#galat-nomor-ruang", "Nomor ruang wajib diisi.");
        sah = false;
    }

    if ($("#judul").val().trim().length < 8) {
        sigapTulisGalat("#galat-judul", "Judul minimal 8 karakter dan menjelaskan gangguan.");
        sah = false;
    }

    if ($("#deskripsi").val().trim().length < 20) {
        sigapTulisGalat("#galat-deskripsi", "Uraian minimal 20 karakter agar teknisi memahami kondisi.");
        sah = false;
    }

    if ($("#prioritas").val() === "") {
        sigapTulisGalat("#galat-prioritas", "Pilih prioritas terlebih dahulu.");
        sah = false;
    }

    return sah;
}

// 5. Peta & Lokasi
function tampilkanPeta(lat, lng) {
    var kotak = $("#tautan-peta");
    var alamat = "https://www.openstreetmap.org/?mlat=" + lat + "&mlon=" + lng + "#map=19/" + lat + "/" + lng;
    var tautan = $("<a />");

    kotak.empty();

    tautan.attr("href", alamat);
    tautan.attr("id", "peta-lokasi");
    tautan.text("Buka titik lokasi di peta");

    tautan.click(function () {
        var jendela = window.open($(this).attr("href"), "_blank");

        if (jendela) {
            jendela.opener = null;
        }

        return false;
    });

    tautan.appendTo(kotak);
}

function ambilLokasi() {
    var tombol = $("#ambil-lokasi");
    var status = $("#status-lokasi");
    var lat = $("#lat");
    var lng = $("#lng");

    if (!navigator.geolocation) {
        status.removeClass("berhasil").addClass("gagal");
        status.text("Peramban ini tidak mendukung pembacaan lokasi.");
        return;
    }

    status.removeClass("berhasil gagal");
    status.text("Membaca lokasi perangkat...");
    tombol.prop("disabled", true);

    navigator.geolocation.getCurrentPosition(function (posisi) {
        var lintang = posisi.coords.latitude.toFixed(7);
        var bujur = posisi.coords.longitude.toFixed(7);

        lat.val(lintang);
        lng.val(bujur);
        status.removeClass("gagal").addClass("berhasil");
        status.text("Lokasi terbaca: " + lintang + ", " + bujur
            + " (akurasi sekitar " + Math.round(posisi.coords.accuracy) + " meter).");
        tampilkanPeta(lintang, bujur);
        tombol.prop("disabled", false);
    }, function () {
        status.removeClass("berhasil").addClass("gagal");
        status.text("Lokasi tidak dapat dibaca. Isian nomor ruang tetap dapat dipakai.");
        tombol.prop("disabled", false);
    }, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
    });
}

// 6. Inisialisasi
$(document).ready(function () {
    sigapPasangPetunjuk(daftarPetunjuk);
    pasangPratinjau();
    pasangBatasNomorRuang();
    pasangPenghitung();

    $("#form-laporan").submit(function () {
        return periksaLaporan();
    });

    $("#ambil-lokasi").click(ambilLokasi);
});
