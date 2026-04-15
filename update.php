<?php
// konfigurasi database
$host = "localhost"; // host tempat lokasi database dapat diganti dengan alamat server yang akan digunakan
$username ="root"; // username dari database
$password =""; // password dari database
$database = "modul_webpro"; // Nama database/schema yang ingin digunakan 

//Membuat koneksi
$conn = new mysqli(hostname: $host, username: $username, password: $password, database: $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $jurusan = $_POST["jurusan"];

    // Query SQL untuk memperbarui data
    $sql = "UPDATE Data_Mahasiswa SET NIM=?, Nama=?, Jurusan=? WHERE id=?";
    $stmt = $conn->prepare(query: $sql);
    $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);

    if ($stmt->execute()) {
        header(header: "Location: index.php");
        exit();
    } else {
        echo "Gagal memperbarui data: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>