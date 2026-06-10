<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi | PT Nusantara Sawit Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/css/style.css">

    <style>
        :root {
            --forest:    #0d2b1e;
            --green-deep:#1b4332;
            --green-mid: #2d6a4f;
            --green-lite:#52b788;
            --yellow:    #f9c22e;
            --orange:    #f3722c;
            --cream:     #faf7f2;
            --ink:       #1a1a1a;
            --muted:     #6b7280;
            --border:    rgba(0,0,0,0.08);
        }
        
        .page-header {
            background: var(--forest);
            padding: 120px 0 60px;
        }
        .page-header .section-label { color: var(--green-lite); }
        .page-header .section-heading { color: #fff; }
        .page-header .section-heading .hl { color: var(--yellow); }
        .page-header p { color: rgba(255,255,255,.6); }

        .org-section {
            padding: 80px 0;
            background: var(--cream);
        }
        .org-section.alt {
            background: #fff;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            color: var(--forest);
            margin-bottom: 40px;
            text-align: center;
        }

        .role-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 30px;
            height: 100%;
            transition: .3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,.02);
        }
        .org-section.alt .role-card {
            background: var(--cream);
        }
        .role-card:hover {
            transform: translateY(-5px);
            border-color: var(--green-lite);
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }
        .role-icon {
            width: 50px;
            height: 50px;
            background: rgba(82, 183, 136, 0.1);
            color: var(--green-mid);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .role-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--forest);
            margin-bottom: 15px;
        }
        .role-card .badge-dept {
            background: var(--forest);
            color: #fff;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
            display: inline-block;
        }
        .role-card h6 {
            font-size: 0.9rem;
            color: var(--green-mid);
            font-weight: 700;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-card p {
            font-size: 0.9rem;
            color: var(--muted);
            line-height: 1.6;
        }
        .role-card ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        .role-card ul li {
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .hierarchy-line {
            width: 2px;
            height: 40px;
            background: var(--green-lite);
            margin: 0 auto;
        }
        
        .nav-pills-custom .nav-link {
            color: var(--muted);
            background: transparent;
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 600;
            margin: 0 5px;
            border: 1px solid var(--border);
        }
        .nav-pills-custom .nav-link.active {
            background: var(--forest);
            color: #fff;
            border-color: var(--forest);
        }

        .pdf-download {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
            margin-top: 20px;
        }
        .pdf-download:hover {
            background: var(--green-lite);
            color: #fff;
            border-color: var(--green-lite);
        }
    </style>
</head>

<body>

    <?php include '../Include/navbar.php'; ?>

    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container text-center">
            <p class="section-label text-uppercase fw-bold">Profil Perusahaan</p>
            <h1 class="section-heading" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                Struktur <span class="hl">Organisasi</span>
            </h1>
            <p class="mx-auto mt-3" style="font-size: 1rem; max-width: 600px;">
                Mengenal lebih dekat struktur kepemimpinan dan operasional di PT Nusantara Sawit Lestari, dari manajemen puncak hingga operasional lapangan.
            </p>
            <a href="../Assets/pdf/Struktur Organisasi.pdf" target="_blank" class="pdf-download">
                <i class="fas fa-file-pdf"></i> Lihat Dokumen PDF Asli
            </a>
        </div>
    </section>

    <!-- BAGAN STRUKTUR ORGANISASI -->
    <section class="org-section" style="padding-top: 40px; padding-bottom: 0;">
        <div class="container text-center">
            <img src="../Assets/img/Struktur Organisasi/struktur_organisasi.png" alt="Bagan Struktur Organisasi" class="img-fluid rounded shadow" style="max-width: 100%; height: auto; border: 1px solid var(--border);">
        </div>
    </section>

    <!-- MANAJEMEN PUNCAK -->
    <section class="org-section">
        <div class="container">
            <h2 class="section-title">Tingkat Manajemen Puncak</h2>
            
            <div class="row justify-content-center g-4">
                <div class="col-lg-12">
                    <div class="role-card text-center" style="border-top: 4px solid var(--forest);">
                        <div class="role-icon mx-auto" style="background: rgba(13, 43, 30, 0.1); color: var(--forest);">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Dewan Komisaris / Direksi</h3>
                        <p class="mb-4">Pemegang kekuasaan tertinggi. Direksi bertanggung jawab atas operasional perusahaan secara keseluruhan, sementara Dewan Komisaris bertugas mengawasi kebijakan direksi serta memberikan nasihat terkait jalannya perusahaan.</p>
                        
                        <div class="row text-start mt-4">
                            <div class="col-md-6">
                                <h6><i class="fas fa-cog me-2"></i>Fungsi Utama</h6>
                                <ul>
                                    <li>Menentukan kebijakan dan arah perusahaan.</li>
                                    <li>Mengawasi jalannya perusahaan secara keseluruhan.</li>
                                    <li>Menjamin perusahaan mencapai target bisnis dan keuntungan.</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-tasks me-2"></i>Jobdesk</h6>
                                <ul>
                                    <li>Menyusun strategi perusahaan.</li>
                                    <li>Mengambil keputusan penting terkait investasi, produksi, dan pengembangan usaha.</li>
                                    <li>Mengawasi kinerja seluruh unit kerja.</li>
                                    <li>Mengevaluasi laporan operasional dan keuangan perusahaan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-center py-2">
                    <i class="fas fa-arrow-down text-muted fs-4"></i>
                </div>

                <div class="col-lg-8">
                    <div class="role-card text-center" style="border-top: 4px solid var(--green-mid);">
                        <div class="role-icon mx-auto" style="background: rgba(45, 106, 79, 0.1); color: var(--green-mid);">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Kuasa Direksi</h3>
                        <p class="mb-4">Pejabat yang diberikan wewenang khusus oleh Direksi untuk mewakili mereka dalam memimpin unit usaha tertentu (Kebun Sawit). Bertanggung jawab memastikan target produksi dan kebijakan pusat dijalankan.</p>
                        
                        <div class="row text-start mt-4">
                            <div class="col-md-6">
                                <h6><i class="fas fa-cog me-2"></i>Fungsi Utama</h6>
                                <ul>
                                    <li>Mewakili Direksi dalam mengelola unit kebun/pabrik.</li>
                                    <li>Menghubungkan kebijakan pusat dengan operasional lapangan.</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-tasks me-2"></i>Jobdesk</h6>
                                <ul>
                                    <li>Mengawasi seluruh kegiatan kebun dan pabrik.</li>
                                    <li>Memastikan target produksi tercapai.</li>
                                    <li>Mengontrol penggunaan anggaran dan sumber daya.</li>
                                    <li>Membuat laporan kepada Direksi.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-center py-2">
                    <i class="fas fa-arrow-down text-muted fs-4"></i>
                </div>

                <div class="col-lg-6">
                    <div class="role-card text-center" style="border-top: 4px solid var(--green-lite);">
                        <div class="role-icon mx-auto" style="background: rgba(82, 183, 136, 0.1); color: var(--green-lite);">
                            <i class="fas fa-industry"></i>
                        </div>
                        <h3>Manajer Pabrik</h3>
                        <p class="mb-4">Pimpinan tertinggi di unit pabrik. Mengkordinasikan seluruh kegiatan pengolahan hasil perkebunan, mulai dari penerimaan bahan baku hingga produk jadi.</p>
                        
                        <div class="row text-start mt-4">
                            <div class="col-md-6">
                                <h6><i class="fas fa-cog me-2"></i>Fungsi Utama</h6>
                                <ul>
                                    <li>Memimpin seluruh kegiatan operasional pabrik.</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-tasks me-2"></i>Jobdesk</h6>
                                <ul>
                                    <li>Mengatur proses pengolahan hasil sawit.</li>
                                    <li>Mengawasi kualitas produksi & efisiensi biaya.</li>
                                    <li>Mengkoordinasikan bagian teknik, produksi, dan administrasi pabrik.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MANAJEMEN MENENGAH & OPERASIONAL -->
    <section class="org-section alt">
        <div class="container">
            <h2 class="section-title mb-5">Tingkat Manajemen Menengah & Operasional</h2>
            
            <ul class="nav nav-pills nav-pills-custom justify-content-center mb-5" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-kebun-tab" data-bs-toggle="pill" data-bs-target="#pills-kebun" type="button" role="tab">Jalur Operasional Kebun</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button" role="tab">Jalur Administrasi & TU</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-pabrik-tab" data-bs-toggle="pill" data-bs-target="#pills-pabrik" type="button" role="tab">Jalur Produksi & Teknis Pabrik</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <!-- JALUR KEBUN -->
                <div class="tab-pane fade show active" id="pills-kebun" role="tabpanel">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Kebun (Kiri)</span>
                                <h3>ASKEP (Asisten Kepala)</h3>
                                <h6>Fungsi</h6>
                                <p>Mengawasi dan mengoordinasikan beberapa afdeling (wilayah kebun).</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mengatur jadwal panen & pemeliharaan tanaman.</li>
                                    <li>Mengontrol produktivitas kebun.</li>
                                    <li>Membina kinerja mandor dan pekerja.</li>
                                    <li>Membuat laporan hasil kebun.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Kebun (Kiri)</span>
                                <h3>Mandor Kebun</h3>
                                <h6>Fungsi</h6>
                                <p>Pengawas langsung di lapangan untuk pekerja lapangan.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Membagi pekerjaan kepada pekerja.</li>
                                    <li>Mengawasi pemupukan, panen, & perawatan tanaman.</li>
                                    <li>Memastikan pekerjaan sesuai SOP.</li>
                                    <li>Melaporkan hasil kerja ke ASKEP.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Kebun (Kiri)</span>
                                <h3>Kerani Afdeling (AFD)</h3>
                                <h6>Fungsi</h6>
                                <p>Mengelola administrasi afdeling tingkat lapangan.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mencatat hasil panen.</li>
                                    <li>Menginput absensi pekerja.</li>
                                    <li>Membuat laporan penggunaan pupuk & alat.</li>
                                    <li>Mengarsipkan data produksi afdeling.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- JALUR ADMIN -->
                <div class="tab-pane fade" id="pills-admin" role="tabpanel">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Admin & TU (Tengah)</span>
                                <h3>KTU (Kepala Tata Usaha)</h3>
                                <h6>Fungsi</h6>
                                <p>Memimpin bagian administrasi, keuangan, dan personalia.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mengelola penggajian karyawan.</li>
                                    <li>Membuat laporan keuangan.</li>
                                    <li>Mengurus administrasi kepegawaian.</li>
                                    <li>Mengawasi arsip dan surat-menyurat kantor.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Admin & TU (Tengah)</span>
                                <h3>Mandor (TU)</h3>
                                <h6>Fungsi</h6>
                                <p>Mengawasi bagian umum dan logistik kantor.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mengatur distribusi perlengkapan kantor.</li>
                                    <li>Mengawasi kebersihan & keamanan area kantor.</li>
                                    <li>Mengontrol gudang administrasi/logistik.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Admin & TU (Tengah)</span>
                                <h3>Krani TU</h3>
                                <h6>Fungsi</h6>
                                <p>Membantu administrasi kantor KTU.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Menginput data keuangan dan pegawai.</li>
                                    <li>Mengelola surat masuk dan keluar.</li>
                                    <li>Mengarsipkan dokumen perusahaan.</li>
                                    <li>Membantu penyusunan laporan administrasi.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- JALUR PABRIK -->
                <div class="tab-pane fade" id="pills-pabrik" role="tabpanel">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Pabrik (Kanan)</span>
                                <h3>Masinis Kepala</h3>
                                <h6>Fungsi</h6>
                                <p>Mengawasi seluruh aspek teknik, mesin dan peralatan pabrik.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Memastikan mesin beroperasi normal.</li>
                                    <li>Mengatur jadwal perawatan mesin.</li>
                                    <li>Menangani gangguan teknis.</li>
                                    <li>Mengawasi teknisi dan operator mesin.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Pabrik (Kanan)</span>
                                <h3>Mandor Pabrik</h3>
                                <h6>Fungsi</h6>
                                <p>Mengawasi proses produksi dan tenaga kerja di pabrik.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mengatur tenaga kerja produksi.</li>
                                    <li>Mengontrol jalannya proses pengolahan.</li>
                                    <li>Memastikan keselamatan kerja di pabrik.</li>
                                    <li>Melaporkan hasil produksi harian.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="role-card">
                                <span class="badge-dept">Pabrik (Kanan)</span>
                                <h3>Ass Pabrik (Asisten)</h3>
                                <h6>Fungsi</h6>
                                <p>Membantu pengawasan teknis mendetail dan mutu produksi.</p>
                                <h6>Jobdesk</h6>
                                <ul>
                                    <li>Mengontrol kualitas hasil produksi.</li>
                                    <li>Memastikan proses pengolahan sesuai standar.</li>
                                    <li>Membantu evaluasi efisiensi produksi.</li>
                                    <li>Membuat laporan teknis operasional pabrik.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include '../Include/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Assets/js/script.js"></script>
</body>
</html>
