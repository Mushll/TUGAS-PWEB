<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak & Lokasi | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar('kontak') ?>

    <main class="isi">
        <h1>Kontak & Lokasi</h1>
        <p class="redup">Panitia PPDB siap membantu jika ada pertanyaan seputar pendaftaran.</p>

        <div class="grid-2">
            <div class="kartu">
                <h3>Informasi Sekolah</h3>
                <dl class="info-list">
                    <dt>Alamat</dt>
                    <dd>Jl. Raya Darmo No. 100, Wonokromo, Surabaya, Jawa Timur</dd>
                    <dt>Telepon</dt>
                    <dd>(031) 555-0100</dd>
                    <dt>Email</dt>
                    <dd>ppdb@smkcoding.sch.id</dd>
                    <dt>Jam Layanan</dt>
                    <dd>Senin - Jumat, 08.00 - 15.00 WIB</dd>
                </dl>
            </div>
            <div class="kartu peta">
                <iframe
                    title="Lokasi SMK Coding"
                    src="https://maps.google.com/maps?q=Jl.+Raya+Darmo,+Surabaya&amp;output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </main>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
