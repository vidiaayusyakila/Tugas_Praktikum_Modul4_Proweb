<?php
$conn = new mysqli("localhost", "root", "", "modul_webpro");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$stmt = $conn->prepare("INSERT INTO Data_Mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nim, $nama, $jurusan);

if ($stmt->execute()) {
    echo "Data berhasil ditambahkan!<br>";
    echo "<a href='Read.php'>Lihat Data</a>";
} else {
    echo "Gagal menambahkan data";
}

$stmt->close();
$conn->close();
?>