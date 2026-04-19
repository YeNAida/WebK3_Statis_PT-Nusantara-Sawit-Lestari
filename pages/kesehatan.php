<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesehatan Kerja | PT Nusantara Sawit Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>

<body>

    <?php include '../Include/navbar.php'; ?>
    <section id="health-video" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <p class="section-label">Media Edukasi</p>
                <h2 class="section-heading">Panduan Visual <span class="hl">Kesehatan Kerja</span></h2>
            </div>

            <div class="carousel-container position-relative reveal">

                <div id="videoCarousel" class="carousel slide" data-bs-ride="false" data-bs-wrap="false">
                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <div class="video-info-card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-lg-7">
                                        <div class="ratio ratio-16x9">
                                            <iframe src="https://www.youtube.com/embed/VIDEO_ID_1" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="video-caption-pnl">
                                            <span class="badge bg-danger mb-2">Ergonomi</span>
                                            <h4>Manajemen Kelelahan (Fatigue)</h4>
                                            <p>Upaya pemeliharaan kesehatan fisik agar pekerja tetap optimal dalam bekerja.</p>
                                            <hr>
                                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Fokus: Pencegahan penyakit akibat kerja.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="video-info-card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-lg-7">
                                        <div class="ratio ratio-16x9">
                                            <iframe src="https://www.youtube.com/embed/VIDEO_ID_2" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="video-caption-pnl">
                                            <span class="badge bg-primary mb-2">Psikososial</span>
                                            <h4>Kesehatan Mental</h4>
                                            <p>Menjaga kondisi mental dan sosial pekerja agar tetap optimal.</p>
                                            <hr>
                                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Fokus: Produktivitas dan keselamatan.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <button class="carousel-control-prev custom-nav-btn" type="button" data-bs-target="#videoCarousel" data-bs-slide="prev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-control-next custom-nav-btn" type="button" data-bs-target="#videoCarousel" data-bs-slide="next">
                    <i class="fas fa-chevron-right"></i>
                </button>

            </div>
        </div>
    </section>

    <section id="health-hero" class="bg-cream py-5">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <p class="section-label">Wellness & Safety</p>
                <h2 class="section-heading">Program <span class="hl">Kesehatan Kerja</span></h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">
                    Upaya memelihara dan meningkatkan derajat kesehatan fisik, mental, dan sosial pekerja agar tetap optimal dalam produktivitas.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="health-card">
                        <div class="health-icon bg-primary-soft">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="health-body">
                            <h4 class="health-title">1. Tahap Pra-Kerja</h4>
                            <p class="health-subtitle">Pemeriksaan Awal (MCU)</p>
                            <ul class="health-list">
                                <li>Pemeriksaan fisik & laboratorium</li>
                                <li>Rontgen paru & EKG</li>
                                <li>Penentuan status: Fit / Unfit</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="health-card featured">
                        <div class="health-icon bg-accent-soft">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div class="health-body">
                            <h4 class="health-title">2. Saat Bekerja</h4>
                            <p class="health-subtitle">Pemantauan Berkala</p>
                            <ul class="health-list">
                                <li>Check-up rutin (min. 1 tahun)</li>
                                <li>Pemeriksaan risiko tinggi</li>
                                <li>Pengendalian lingkungan kerja</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="health-card">
                        <div class="health-icon bg-success-soft">
                            <i class="fas fa-walking"></i>
                        </div>
                        <div class="health-body">
                            <h4 class="health-title">3. Purna Kerja</h4>
                            <p class="health-subtitle">Evaluasi Akhir</p>
                            <ul class="health-list">
                                <li>Pemeriksaan kesehatan akhir</li>
                                <li>Monitoring dampak jangka panjang</li>
                                <li>Dokumentasi riwayat kesehatan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="info-pill-custom pill-prosedur reveal">
                <i class="fas fa-shield-alt fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">Tujuan Utama</h5>
                    <p class="mb-0 small">Mencegah penyakit akibat kerja (PAK) dan menjaga kondisi fisik serta mental pekerja agar tetap optimal selama masa bakti.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include '../Include/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Assets/js/script.js"></script>
</body>

</html>