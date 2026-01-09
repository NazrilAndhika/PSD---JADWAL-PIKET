<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Piket Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
// Function: membuat circular linked list dari array nama
function createNode($daftarNama) {
    $head = null;      // Head dari linked list
    $current = null;   // Pointer untuk node saat ini

    foreach ($daftarNama as $nama) {
        // Buat node baru
        $node = new stdClass();
        $node->nama = $nama;
        $node->next = null;

        if ($head === null) {
            // Jika linked list masih kosong
            $head = $node;
            $current = $head;
        } else {
            // Tambah node ke linked list
            if ($current !== null) {
                $current->next = $node;
                $current = $node;
            }
        }
    }

    // Sambungkan node terakhir ke head agar circular
    if ($current !== null) {
        $current->next = $head;
    }

    return $head;
}

// Function: memutar head sebanyak jumlah rotasi
function rotasiHead($head, $jumlah) {
    for ($i = 0; $i < $jumlah; $i++) {
        $head = $head->next; // Pindah ke node berikutnya
    }
    return $head;
}

// Function: ambil daftar nama dari linked list sebanyak $jumlah
function ambilNama($head, $jumlah) {
    $hasil = [];
    $current = $head;
    for ($i = 0; $i < $jumlah; $i++) {
        $hasil[] = $current->nama;
        $current = $current->next;
    }
    return $hasil;
}

// Function: daftar nama hari
function getHari() {
    return ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
}

// Function: tampilkan jadwal piket
function tampilkanJadwal($hari, $mahasiswa, $mingguKe) {
    echo "<h2>Jadwal Piket Mahasiswa - Minggu ke-$mingguKe</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; text-align: center;'>";
    echo "<tr><th>No</th><th>Hari</th><th>Nama Mahasiswa</th></tr>";
    for ($i = 0; $i < count($hari); $i++) {
        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>{$hari[$i]}</td>";
        echo "<td>{$mahasiswa[$i]}</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Function: tampilkan link navigasi antar minggu
function tampilkanNavigasi($mingguKe) {
    echo "<br><a href='?minggu=" . ($mingguKe + 1) . "' style='margin-right: 20px;'>Lihat Minggu Berikutnya</a>";
    echo "<a href='?minggu=1'>Kembali ke Minggu Pertama</a>";
}

// ====== Proses Utama ======

// Ambil minggu dari query string (default 1 jika tidak ada)
$mingguKe = isset($_GET['minggu']) ? (int)$_GET['minggu'] : 1;
if ($mingguKe < 1) $mingguKe = 1;

$hari = getHari(); // Daftar hari
$daftarMahasiswa = ["Budi", "Cici", "Dina", "Eka", "Fajar", "Bima", "Saiful"]; // Nama mahasiswa

// Buat circular linked list dari nama mahasiswa
$head = createNode($daftarMahasiswa);

// Hitung berapa kali rotasi sesuai minggu
$jumlahRotasi = ($mingguKe - 1) % count($daftarMahasiswa);

// Putar linked list agar sesuai dengan minggu yang diinginkan
$head = rotasiHead($head, $jumlahRotasi);

// Ambil nama untuk satu minggu
$daftarNamaMingguIni = ambilNama($head, count($hari));

// Tampilkan jadwal dan navigasi
tampilkanJadwal($hari, $daftarNamaMingguIni, $mingguKe);
tampilkanNavigasi($mingguKe);
?>

</body>
</html>