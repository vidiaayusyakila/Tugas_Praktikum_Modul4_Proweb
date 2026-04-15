<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    <!-- Menampilkan data mahasiswa dalam tabel -->
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php include 'Read.php'; ?>
        </tbody>
    </table>

    <!-- Tombol aksi -->
     <br>
     <button onclick="location.href='form_input.php'">Tambah Data</button>
     <button onclick="location.href='update_mahasiswa.php'">Update Data</button>
     <button onclick="location.href='hapus_mahasiswa.php'">Hapus Data</button>
</body>
</html>
