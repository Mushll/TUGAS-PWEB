<?php
include("config.php");

if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
    exit;
}

$id = (int) $_GET['id'];
$query = mysqli_query($db, "SELECT * FROM calon_siswa WHERE id=$id");
$siswa = mysqli_fetch_assoc($query);

if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa | SMK Coding</title>
</head>
<body>
    <header>
        <h3>Formulir Edit Siswa</h3>
    </header>

    <form action="proses-edit.php" method="POST">
        <fieldset>
            <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>" />
            <p>
                <label for="nama">Nama: </label>
                <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required />
            </p>
            <p>
                <label for="alamat">Alamat: </label>
                <textarea name="alamat" id="alamat" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
            </p>
            <p>
                <label for="jenis_kelamin">Jenis Kelamin: </label>
                <?php $jk = $siswa['jenis_kelamin']; ?>
                <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? "checked" : ""; ?>> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? "checked" : ""; ?>> Perempuan</label>
            </p>
            <p>
                <label for="agama">Agama: </label>
                <?php $agama = $siswa['agama']; ?>
                <select name="agama" id="agama">
                    <?php foreach (['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'] as $a): ?>
                        <option <?php echo ($agama == $a) ? "selected" : ""; ?>><?php echo $a; ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="sekolah_asal">Sekolah Asal: </label>
                <input type="text" name="sekolah_asal" id="sekolah_asal" value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required />
            </p>
            <p>
                <input type="submit" value="Simpan" name="simpan" />
            </p>
        </fieldset>
    </form>
</body>
</html>
