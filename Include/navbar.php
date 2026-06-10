<?php
    $is_pages = strpos($_SERVER['SCRIPT_NAME'], '/pages/') !== false;
    $base_url = $is_pages ? '../' : './';
    $current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_url; ?>index.php">
            <img src="<?php echo $base_url; ?>Assets/img/logo/logo.png" style="height: 40px; width: auto; object-fit: contain;">
            PT Nusantara Sawit Lestari
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                
                <!-- Tentang Kami Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['index.php', 'struktur_organisasi.php']) ? 'active' : ''; ?>" href="#" data-bs-toggle="dropdown">
                        Tentang Kami
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>index.php">
                                <i class="fas fa-building me-2 opacity-50"></i>Profil Perusahaan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'struktur_organisasi.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/struktur_organisasi.php">
                                <i class="fas fa-sitemap me-2 opacity-50"></i>Struktur Organisasi
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo $base_url; ?>index.php#hukum">
                                <i class="fas fa-balance-scale me-2 opacity-50"></i>Landasan Hukum
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Lingkungan Kerja Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['kesehatan.php', 'keselamatan.php', 'apd.php', 'denah_full.php']) ? 'active' : ''; ?>" href="#" data-bs-toggle="dropdown">
                        Lingkungan Kerja
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'denah_full.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/denah_full.php">
                                <i class="fas fa-map me-2 opacity-50"></i>Denah Lingkungan Kerja
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'kesehatan.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/kesehatan.php">
                                <i class="fas fa-heartbeat me-2 opacity-50"></i>Kesehatan Kerja
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'keselamatan.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/keselamatan.php">
                                <i class="fas fa-shield-alt me-2 opacity-50"></i>Keselamatan Kerja
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'apd.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/apd.php">
                                <i class="fas fa-hard-hat me-2 opacity-50"></i>Standard APD
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Sistem & Audit K3 Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['smk3.php', 'audit.php']) ? 'active' : ''; ?>" href="#" data-bs-toggle="dropdown">
                        Sistem & Audit K3
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'smk3.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/smk3.php">
                                <i class="fas fa-file-alt me-2 opacity-50"></i>Dokumentasi SMK3
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $current_page == 'audit.php' ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/audit.php">
                                <i class="fas fa-clipboard-check me-2 opacity-50"></i>Hasil Audit
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>