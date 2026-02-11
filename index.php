<?php
include "koneksi.php"; 

// Mengambil data kandidat dari database
$query = mysqli_query($koneksi, "SELECT * FROM kandidat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Online OSIS</title>
    <!-- Update v=105 biar CSS baru langsung jalan -->
    <link rel="stylesheet" href="style.css?v=105">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <!-- INI BAGIAN LOGO BARU -->
            <!-- Pastikan kamu punya file 'logo.png' di folder 'img' -->
            <!-- Kalau gak ada logo, dia bakal pake gambar placeholder -->
            <img src="img/logo-smkn-6.png" 
                 alt="Logo OSIS" 
                 onerror="this.src='https://placehold.co/50x50?text=LOGO'">
            
            <span>VOTE ONLINE</span>
        </div>
        
        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">Bantuan</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="card-container">
            <?php while($data = mysqli_fetch_array($query)) { ?>
                <div class="card">
                    <div class="card-content">
                        <!-- Foto Kandidat -->
                       <img src="img/<?php echo $data['foto']; ?>" 
                            alt="Foto <?php echo $data['nama']; ?>" 
                            class="foto-kandidat"
                            onerror="this.src='https://placehold.co/130x160?text=No+Image'">
                        
                        <!-- Info Kandidat -->
                        <div class="info-kandidat">
                            <h2><?php echo $data['nama']; ?></h2>       
                            
                            <!-- Visi Misi Hover -->
                            <div class="deskripsi-bio">
                                <?php echo $data['deskripsi']; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Vote -->
                    <form action="vote_wahyu.php" method="POST">
                        <input type="hidden" name="id_kandidat" value="<?php echo $data['id']; ?>">
                        <button type="submit" class="btn-pilih">PILIH</button>
                    </form>
                </div>
            <?php } ?>
        </div>

    </div>

    <footer>
        <span>Privacy Policy</span>
        <span>Terms</span>
    </footer>

</body>
</html>