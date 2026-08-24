<?php
require './controllers/Jurusan.php';
require './controllers/Mahasiswa.php';

$jurusan = new Jurusan();
$mahasiswa = new Mahasiswa();

if (isset($_POST['tambah'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $kode_jurusan = $_POST['kode_jurusan'];
    $gender = $_POST['gender'];
    $tempat = $_POST['tempat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mahasiswa->tambahMahasiswa($nim, $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp)) {
        echo "<p>Data berhasil ditambahkan!</p>";
    } else {
        echo "<p>Gagal menambahkan data.</p>";
    }
}

if (isset($_POST['ubah'])){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $kode_jurusan = $_POST['kode_jurusan'];
    $gender = $_POST['gender'];
    $tempat = $_POST['tempat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mahasiswa->ubahMahasiswa($nim, $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp)) {
        echo "<p>Data berhasil diubah!</p>";
    } else {
        echo "<p>Gagal mengubah data.</p>";
    }

    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $nim = $_GET['hapus'];

    if ($mahasiswa->hapusMahasiswa($nim)) {
        echo "<p>Data berhasil dihapus!</p>";
    } else {
        echo "<p>Gagal menghapus data.</p>";
    }
    
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Backend - Form Mahasiswa</title>
</head>
<body>
    <h1>Form Daftar Mahasiswa</h1>
    <h2>Tambah Mahasiswa</h2>
    <form method="POST" action="">
        <input type="number" name="nim" placeholder="NIM" required><br><br>
        <input type="text" name="nama" placeholder="Nama" required><br><br>
        <?php
        $dataJurusan = $jurusan->tampilJurusan();
        foreach ($dataJurusan as $jurus): ?>
        <label>
            <input type="radio" name=kode_jurusan value="<?php echo htmlspecialchars($jurus['kode_jurusan']); ?>"
            >
            <?php echo htmlspecialchars($jurus['nama_jurusan']); ?>
        </label><br>
        <?php endforeach; ?>
        <br>
        <input type="radio" id="laki-laki" name="gender" value="laki-laki">
        <label for="laki-laki">Laki-laki</label>
        <input type="radio" id="perempuan" name="gender" value="perempuan">
        <label for="perempuan">Perempuan</label><br>
        <input type="text" name="tempat" placeholder="Tempat" required>
        <input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir" required><br><br>
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" cols="50">Alamat rumah</textarea><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="text" name="no_hp" placeholder="Nomor HP" required><br><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Gender</th>
            <th>Tempat</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = $mahasiswa->tampilMahasiswa();
        if ($data->num_rows > 0) {
            while ($row = $data->fetch_assoc()) {
                echo "
                <tr>
                    <td>{$row['nim']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['nama_jurusan']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['tempat']}</td>
                    <td>{$row['tanggal_lahir']}</td>
                    <td>{$row['alamat']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['no_hp']}</td>
                    <td>
                        <a href='?edit={$row['nim']}'>Edit</a>
                        <a href='?hapus={$row['nim']}'>Hapus</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Belum ada data</td></tr>";
        }
        ?>
    </table>

        <!-- agak error -->
    <?php
    
    if (isset($_GET['edit'])){
        $nim = $_GET['edit'];
        $editMaha = $mahasiswa->deteksiId($nim);

    ?>
    <h2>Edit Mahasiswa</h2>
                <form method='POST'>
                    <input type='hidden' name='nim' value='<?php echo $editMaha['nim']; ?>'><br><br>
                    <input type='text' name='nama' value='<?php echo $editMaha['nama']; ?>' placeholder='Nama' required><br><br>
                    <?php
                    $dataJurusan = $jurusan->tampilJurusan();
                    foreach ($dataJurusan as $jurus): ?>
                    <label>
                        <input type='radio' name='kode_jurusan' value='<?php echo htmlspecialchars($jurus['kode_jurusan']); ?>' <?php echo ($editMaha['kode_jurusan'] == $jurus['kode_jurusan']) ? 'checked' : ''; ?>>
                        <?php echo htmlspecialchars($jurus['nama_jurusan']); ?>
                    </label><br>
                    <?php endforeach; ?>
                    <br>
                    <input type='radio' id='laki-laki' name='gender' value='laki-laki' <?php echo ($editMaha['gender'] == 'laki-laki') ? 'checked' : ''; ?>>
                    <label for='laki-laki'>Laki-laki</label>
                    <input type='radio' id='perempuan' name='gender' value='perempuan' <?php echo ($editMaha['gender'] == 'perempuan') ? 'checked' : ''; ?>>
                    <label for='perempuan'>Perempuan</label><br>
                    <input type='text' name='tempat' value='<?php echo $editMaha['tempat']; ?>' placeholder='Tempat' required><br><br>
                    <input type='date' name='tanggal_lahir' value='<?php echo $editMaha['tanggal_lahir']; ?>' placeholder='Tanggal Lahir' required><br><br>
                    <label for='alamat'>Alamat</label>
                    <textarea id='alamat' name='alamat' rows='4' cols='50'><?php echo $editMaha['alamat']; ?></textarea><br>
                    <input type='email' name='email' value='<?php echo $editMaha['email']; ?>' placeholder='Email' required><br><br>
                    <input type='text' name='no_hp' value='<?php echo $editMaha['no_hp']; ?>' placeholder='Nomor HP' required><br><br>
                    <button type='submit' name='ubah'>Simpan</button>
                </form>
    <?php
    }
    ?>
</body>
</html>