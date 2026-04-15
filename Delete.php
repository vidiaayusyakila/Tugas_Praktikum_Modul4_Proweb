<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

    $sql = "DELETE FROM Data_Mahasiswa WHERE id=?";
    $stmt = $conn->prepare($sql);

    // hanya 1 parameter
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: Read.php"); // arahkan ke halaman data
        exit();
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>