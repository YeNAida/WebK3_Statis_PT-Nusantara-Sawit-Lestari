<?php
    $is_pages = strpos($_SERVER['SCRIPT_NAME'], '/pages/') !== false;
    $base_url = $is_pages ? '../' : './';
?>
<footer>
    <div class="container">
        <div class="row align-items-start g-4 mb-4">
            <div class="col-lg-5">
                <p class="footer-brand">PT Nusantara Sawit Lestari</p>
                <p class="footer-sub">Sistem Informasi Keselamatan &amp; Kesehatan Kerja</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            <div class="col-lg-3 offset-lg-1">
                <p class="footer-label-nav">Navigasi</p>
                <ul class="footer-links">
                    <li><a href="<?php echo $base_url; ?>index.php">Profil Perusahaan</a></li>
                    <li><a href="<?php echo $base_url; ?>pages/smk3.php">SMK3</a></li>
                    <li><a href="<?php echo $base_url; ?>index.php#hukum">Landasan Hukum</a></li>
                    <li><a href="<?php echo $base_url; ?>pages/denah_full.php">Denah Lingkungan Kerja</a></li>
                    <li><a href="<?php echo $base_url; ?>pages/keselamatan.php">Manajemen Risiko</a></li>
                    <li><a href="<?php echo $base_url; ?>pages/apd.php">Standard APD</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <p class="footer-label-nav">Dibuat Oleh</p>
                <p class="footer-info">
                    Kelompok 3 - SIB 2B<br>
                    Anandya Almas Febyantoro<br>
                    Naufal Alif Adjani<br>
                    Syafrida Ade Aulia Hakim<br>
                    Yola Nur Aida<br>
                    Politeknik Negeri Malang
                </p>
            </div>
        </div>
        <hr class="footer-divider">
        <p class="footer-copy">&copy; 2026 PT Nusantara Sawit Lestari — <span>Safety First, Work Better.</span></p>
    </div>
</footer>