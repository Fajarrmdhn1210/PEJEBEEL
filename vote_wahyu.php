<?php
include "koneksi.php";

// Cek apakah ada ID kandidat yang dikirim dari halaman depan
if (!isset($_POST['id_kandidat'])) {
    header("Location: index.php");
    exit();
}

$id_kandidat = $_POST['id_kandidat'];

// Ambil info kandidat biar user tau dia milih siapa
$query = mysqli_query($koneksi, "SELECT * FROM kandidat WHERE id = '$id_kandidat'");
$kandidat = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Diri</title>
    <!-- Kita pakai CSS yang sama biar temanya konsisten -->
    <link rel="stylesheet" href="style.css?v=105">
</head>
<body>

    <nav class="navbar">
        <div class="logo">VOTE ONLINE</div>
    </nav>

    <div class="container" style="max-width: 600px;">
        <div class="card" style="width: 100%; padding: 40px;">
            
            <h2 style="color: #1565C0; margin-bottom: 20px; text-align: center;">Konfirmasi Pilihan</h2>
            
            <p style="text-align: center; margin-bottom: 30px;">
                Kamu akan memilih: <br>
                <strong style="font-size: 20px; color: #333;"><?php echo $kandidat['nama']; ?></strong>
            </p>

            <!-- Form Data Diri -->
            <!-- Form ini akan dikirim ke simpan_suara.php untuk diproses -->
            <form action="simpan_suara.php" method="POST">
                
                <!-- ID Kandidat kita sembunyikan (hidden) biar ikut terkirim -->
                <input type="hidden" name="id_kandidat" value="<?php echo $id_kandidat; ?>">

                <!-- Input Nama -->
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Lengkap:</label>
                    <input type="text" name="nama" required placeholder="Masukkan nama lengkapmu" 
                           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>

                <!-- Input Kelas (Bergulir / Dropdown) -->
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Kelas:</label>
                    <select name="kelas" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; background: white;">
                        <option value="">-- Pilih Kelas --</option>
                        <!-- Kelas X -->
                        <option value="X RPL 1">X RPL 1</option>
                        <option value="X RPL 2">X RPL 2</option>
                        <option value="X TKJ 1">X TKJ 1</option>
                        <option value="X TKJ 2">X TKJ 2</option>
                        <option value="X BC 1">X BC 1</option>
                        <option value="X BC 2">X BC 2</option>
                        <!-- Kelas XI -->
                        <option value="XI RPL 1">XI RPL 1</option>
                        <option value="XI RPL 2">XI RPL 2</option>
                        <option value="XI TKJ 1">XI TKJ 1</option>
                        <option value="XI TKJ 2">XI TKJ 2</option>
                        <option value="XI BC 1">XI BC 1</option>
                        <option value="XI BC 2">XI BC 2</option>
                        <!-- Kelas XII -->
                        <option value="XII RPL 1">XII RPL 1</option>
                        <option value="XII RPL 2">XII RPL 2</option>
                        <option value="XII TKJ 1">XII TKJ 1</option>
                        <option value="XII TKJ 2">XII TKJ 2</option>
                        <option value="XII BC 1">XII BC 1</option>
                        <option value="XII BC 2">XII BC 2</option>
                    </select>
                </div>

                <!-- Input WhatsApp -->
                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nomor WhatsApp:</label>
                    <input type="number" name="no_wa" required placeholder="Contoh: 08123456789" 
                           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <small style="color: #666;">*Nomor ini akan menerima pesan konfirmasi otomatis.</small>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn-pilih">KIRIM SUARA</button>
                <a href="index.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #666;">Batal</a>

            </form>
        </div>
    </div>

</body>
</html>