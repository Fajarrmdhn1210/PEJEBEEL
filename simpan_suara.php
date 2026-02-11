<?php
include "koneksi.php";

if (isset($_POST['nama'])) {
    
    // 1. Tangkap data dari form
    $id_kandidat = $_POST['id_kandidat'];
    $nama        = $_POST['nama'];
    $kelas       = $_POST['kelas'];
    $no_wa       = $_POST['no_wa'];

    // Bersihkan nomor WA (kalau user nulis 08..., ubah jadi 628...)
    // Fontee butuh format 08 atau 62. Kita biarkan apa adanya biasanya Fontee cukup pintar, 
    // tapi kalau mau aman pastikan user input angka saja.

    // 2. Simpan Data Pemilih (Biar ketahuan siapa yang milih)
    $simpan_pemilih = mysqli_query($koneksi, "INSERT INTO pemilih (nama, kelas, no_wa, id_kandidat_pilihan) VALUES ('$nama', '$kelas', '$no_wa', '$id_kandidat')");

    // 3. Tambah Suara Kandidat
    $tambah_suara = mysqli_query($koneksi, "UPDATE kandidat SET suara = suara + 1 WHERE id = '$id_kandidat'");

    if ($simpan_pemilih && $tambah_suara) {
        
        // --- MULAI KODINGAN FONTEE ---
        $token = '3Jfoi2uZok3wq9JRhT96'; // <--- GANTI INI DENGAN TOKEN KAMU
        
        $pesan = "Halo $nama ($kelas),\n\nTerima kasih sudah menggunakan hak pilihmu dalam Pemilihan Ketua OSIS.\nSuaramu sudah berhasil kami simpan.\n\n_Panitia Pemilihan OSIS_";

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'target' => $no_wa,
            'message' => $pesan,
          ),
          CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
          ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        // --- SELESAI FONTEE ---

        // Tampilkan halaman Terima Kasih (Code yang sebelumnya kita buat di proses_vote.php lama)
        // Kita pakai tampilan sukses
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Berhasil!</title>
            <link rel="stylesheet" href="style.css?v=106">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        </head>
        <body>
            <div class="container thank-you-section">
                <div class="thank-you-card">
                    <div class="icon-wrapper success">
                        <i class="fas fa-check"></i>
                    </div>
                    <h1>Terima Kasih, <?php echo $nama; ?>!</h1>
                    <p class="main-msg">Suaramu berhasil disimpan.</p>
                    <p class="sub-msg">Kami juga telah mengirimkan konfirmasi ke WhatsApp: <?php echo $no_wa; ?></p>
                    <a href="index.php" class="btn-home">Kembali ke Beranda</a>
                </div>
            </div>
        </body>
        </html>
        <?php

    } else {
        echo "<script>alert('Gagal menyimpan data!'); window.location='index.php';</script>";
    }

} else {
    header("Location: index.php");
}
?>