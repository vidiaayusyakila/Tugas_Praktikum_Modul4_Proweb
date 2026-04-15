<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form Input Data Mahasiswa</title>
</head>
<body>
    <h2> Input Data Mahasiswa</h2>
    <form method="post" action="insert_Data.php">
        <label for="nim">NIM:</label><br>
        <input type="text" id="nim" name="nim" required><br><br>

        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="jurusan">Jurusan:</label><br>
        <input type="text" id="jurusan" name="jurusan" required><br><br>

        <button type="submit">Tambah Data</button>
    
</body>
</html>

<?php
// konfigurasi database
$host = "localhost"; // host tempat lokasi database dapat diganti dengan alamat server yang akan digunakan
$username ="root"; // username dari database
$password =""; // password dari database
$database = "modul_webpro"; // Nama database/schema yang ingin digunakan 

//Membuat koneksi
$conn = new mysqli(hostname: $host, username: $username, password: $password, database: $database);

//Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else  {
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];
        $jurusan = $_POST["jurusan"];
        // Query SQL untuk memasukkan data
        $sql = "INSERT INTO Data_Mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare(query: $sql);
        $stmt->bind_param("sss", $nim, $nama, $jurusan);

        if ($stmt->execute()) {
            header(header: "Location: index.php");
            exit();
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

     $stmt->close();
    }
   
}
$conn->close();
?>