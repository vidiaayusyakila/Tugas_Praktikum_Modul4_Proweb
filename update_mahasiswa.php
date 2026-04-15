<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Mahasiswa</title>
</head>
<body>
    <h2> Update Mahasiswa</h2>
    <form method="post" action="update.php">
        <label for="id">ID Mahasiswa:</label>
        <input type="number" id="id" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>" required><br><br>
        
        <label for="nim">NIM Baru:</label>
        <input type="text" id="nim" name="nim" required><br><br>

        <label for="nama">Nama Baru:</label>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="jurusan">Jurusan Baru:</label>
        <input type="text" id="jurusan" name="jurusan" required><br><br>

        <button type="submit">Update Data</button>
    </form>
</body>
</html>