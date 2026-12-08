<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - WebKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Web<span>Ku</span></div>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="layanan.php">Layanan</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <section class="page-title">
        <h1>Hubungi Kami</h1>
    </section>

    <section class="content">
        <div class="contact-form">
            <form method="POST" action="kontak.php">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $nama    = htmlspecialchars(trim($_POST['nama'] ?? ''));
                    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
                    $pesan   = htmlspecialchars(trim($_POST['pesan'] ?? ''));
                    if ($nama && $email && $pesan) {
                        echo "<p class='success'>Terima kasih, $nama! Pesan Anda sudah kami terima.</p>";
                    } else {
                        echo "<p class='error'>Semua kolom wajib diisi.</p>";
                    }
                }
                ?>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" rows="5" required></textarea>

                <button type="submit" class="btn">Kirim Pesan</button>
            </form>
        </div>

        <div class="contact-info">
            <h3>Info Kontak</h3>
            <p>📧 Email: info@webku.com</p>
            <p>📞 Telepon: 0812-3456-7890</p>
            <p>📍 Alamat: Jl. Merdeka No. 1, Jakarta</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 WebKu. Semua hak dilindungi.</p>
    </footer>
</body>
</html>
