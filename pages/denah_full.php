<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denah Lingkungan Kerja | PT Nusantara Sawit Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>

<body>

    <?php include '../Include/navbar.php'; ?>

    <section id="denah">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="spatial-mapping" style="color: var(--accent-color); font-size: 0.8rem; font-weight: 800; letter-spacing: 4px; text-transform: uppercase; display: block; margin-bottom: 15px;">Spatial Mapping</span>
                <h2 class="section-heading">Denah <span style="color:var(--accent-color)">Lingkungan Kerja</span></h2>
                <p class="lead-text mt-3">
                    Area operasional dibagi menjadi beberapa zona risiko untuk pemantauan yang lebih efektif.
                </p>
            </div>
            <div class="row justify-content-center reveal">
                <div class="col-lg-10">
                    <div class="denah-frame">
                        <img src="../Assets/img/content/denah lingkungan kerja.jpeg" alt="Denah K3 PT Nusantara Sawit Lestari">
                    </div>
                    <div class="text-center">
                        <a href="../Assets/img/content/denah lingkungan kerja.jpeg" target="_blank" class="btn-denah">
                            <i class="fas fa-expand-arrows-alt"></i>
                            Lihat Denah Ukuran Penuh
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="detail-area" style="background: var(--bg-cream); padding: 80px 0;">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <p class="section-label">Area Kerja</p>
                <h2 class="section-heading">Detail Fasilitas <span class="hl">&amp; Manajemen Risiko</span></h2>
                <p class="text-muted mt-2" style="font-size:.9rem">Klik pada kategori area untuk melihat detail fungsi dan standar keselamatan.</p>
            </div>
            <div class="row justify-content-center reveal">
                <div class="col-lg-10">
                    <div class="accordion" id="accordionK3">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    <i class="fas fa-industry acc-icon text-success"></i>
                                    <span>Area Proses Produksi</span>
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionK3">
                                <div class="accordion-body p-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item border-0"><strong>Stasiun Grading:</strong> Pemeriksaan & pengelompokan kualitas TBS.</li>
                                                <li class="list-group-item border-0"><strong>Stasiun Sterilizer:</strong> Perebusan uap tekanan tinggi.</li>
                                                <li class="list-group-item border-0"><strong>Thresher:</strong> Mesin pemisah buah dari tandan.</li>
                                                <li class="list-group-item border-0"><strong>Empty Bunch Press:</strong> Pemerasan tandan kosong.</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item border-0"><strong>Stasiun Press:</strong> Pengepresan buah sawit (CPO).</li>
                                                <li class="list-group-item border-0"><strong>Stasiun Klarifikasi:</strong> Pemurnian minyak dari air & kotoran.</li>
                                                <li class="list-group-item border-0"><strong>Sludge Recovery:</strong> Pengolahan limbah lumpur & sisa minyak.</li>
                                                <li class="list-group-item border-0"><strong>Stasiun Kernel:</strong> Pemisahan inti sawit & gudang.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    <i class="fas fa-bolt acc-icon text-primary"></i>
                                    <span>Area Utilitas dan Energi</span>
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionK3">
                                <div class="accordion-body p-4">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item border-0"><strong>Boiler:</strong> Ketel uap panas.</li>
                                        <li class="list-group-item border-0"><strong>Power House:</strong> Pembangkit listrik.</li>
                                        <li class="list-group-item border-0"><strong>Water Treatment:</strong> Pengolahan air bersih.</li>
                                        <li class="list-group-item border-0"><strong>IPAL:</strong> Pengolahan limbah cair.</li>
                                        <li class="list-group-item border-0"><strong>Pump IPAL:</strong> Pompa limbah.</li>
                                        <li class="list-group-item border-0"><strong>Insinerator:</strong> Pembakaran limbah padat.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    <i class="fas fa-truck acc-icon text-secondary"></i> Area Penyimpanan dan Distribusi
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionK3">
                                <div class="accordion-body p-4">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item border-0"><strong>CPO Tank:</strong> Tangki penyimpanan minyak sawit mentah sebelum pengiriman.</li>
                                        <li class="list-group-item border-0"><strong>Timbangan:</strong> Tempat penimbangan bahan baku masuk dan produk keluar.</li>
                                        <li class="list-group-item border-0"><strong>Dispatch:</strong> Area pengaturan dan pengiriman produk ke pelanggan.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    <i class="fas fa-user-shield acc-icon text-secondary"></i> Area Pendukung dan Administrasi
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionK3">
                                <div class="accordion-body p-4">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item border-0"><strong>Workshop & Warehouse:</strong> Tempat perawatan mesin serta penyimpanan suku cadang.</li>
                                        <li class="list-group-item border-0"><strong>Kantor:</strong> Area administrasi dan manajemen operasional perusahaan.</li>
                                        <li class="list-group-item border-0"><strong>Pos Security:</strong> Pengawasan keamanan dan kontrol akses keluar-masuk pabrik.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item risk-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                    <i class="fas fa-exclamation-triangle acc-icon"></i>
                                    <span>Area Risiko Tinggi & Kewajiban APD</span>
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionK3">
                                <div class="accordion-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped mb-0" style="font-size:.85rem">
                                            <thead style="background:#dc2626; color:#fff;">
                                                <tr>
                                                    <th class="py-3 px-4">Stasiun</th>
                                                    <th class="py-3 px-4">Potensi Bahaya</th>
                                                    <th class="py-3 px-4">APD Wajib</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="px-4">Sterilizer</td>
                                                    <td class="px-4">Uap panas, suhu ekstrem, licin</td>
                                                    <td class="px-4">Helm, Sarung tangan panas, Safety shoes, Face shield</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4">Thresher</td>
                                                    <td class="px-4">Mesin berputar, bising, debu</td>
                                                    <td class="px-4">Helm, Earplug, Sarung tangan, Masker</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4">Press/Klarifikasi</td>
                                                    <td class="px-4">Tekanan tinggi, minyak panas, licin</td>
                                                    <td class="px-4">Helm, Sarung tangan, Safety shoes anti-slip</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4">Boiler</td>
                                                    <td class="px-4">Ledakan, suhu ekstrem</td>
                                                    <td class="px-4">Helm, Sarung tangan panas, Pelindung wajah</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4">Power House</td>
                                                    <td class="px-4">Arus listrik, bising, panas</td>
                                                    <td class="px-4">Helm, Sepatu safety, Sarung tangan isolasi</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <p class="mb-0 text-muted" style="font-size:.75rem">*Area Kantor &amp; Pos Security dikategorikan sebagai <strong>Risiko Rendah</strong> (APD lengkap tidak wajib).</p>
                                    </div>
                                </div>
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