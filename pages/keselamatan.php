<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Risiko | PT Nusantara Sawit Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>

<body>

    <?php include '../Include/navbar.php'; ?>

    <section id="bahaya">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <p class="section-label">Manajemen Risiko</p>
                <h2 class="section-heading">Identifikasi <span class="hl">&amp; Pencegahan</span></h2>
            </div>

            <div class="risk-table-wrap reveal">
                <table class="table risk-table mb-0">
                    <thead>
                        <tr>
                            <th style="width:20%">Stasiun / Unit Kerja</th>
                            <th style="width:30%">Identifikasi Potensi Bahaya</th>
                            <th>Faktor Pencegahan &amp; Kendali Teknis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="station-name">Stasiun Sterilizer</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <p class="risk-desc">Uap panas tekanan tinggi, suhu ekstrem, permukaan licin, risiko luka bakar.</p>
                            </td>
                            <td class="control-text">Sensor tekanan otomatis, <em>safety relief valve</em>, prosedur <em>hot work permit</em>, inspeksi pipa berkala, matras anti-slip, dan penggunaan APD termal lengkap.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Thresher</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <div class="text-muted small">Mesin berputar (risiko terjepit), bising >85 dB, debu serabut buah.</div>
                            </td>
                            <td class="small">Pemasangan machine guard, penerapan LOTO (Lockout-Tagout), instalasi dust collector, rotasi kerja, dan pemeriksaan audiometri berkala.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Stasiun Press</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <div class="text-muted small">Tekanan tinggi, percikan minyak panas, lantai licin berminyak.</div>
                            </td>
                            <td class="small">Pemasangan guard pada titik jepit, sistem drainase minyak, prosedur LOTO, dan SOP penanganan tumpahan segera.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Stasiun Klarifikasi</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <span class="badge-risk badge-kimia ms-1">Kimia</span>
                                <div class="text-muted small">Paparan uap minyak panas, lantai sangat licin, risiko gangguan pernapasan.</div>
                            </td>
                            <td class="small">Optimalisasi ventilasi lokal pengisap uap, jadwal pembersihan lantai rutin, pemantauan kualitas udara, dan penggunaan sepatu anti-slip.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Sludge Recovery</span></td>
                            <td>
                                <span class="badge-risk badge-kimia">Kimia</span>
                                <span class="badge-risk badge-bio ms-1">Biologi</span>
                                <div class="text-muted small">Limbah B3, gas H₂S beracun, bakteri patogen.</div>
                            </td>
                            <td class="small">Detektor gas H₂S dengan alarm, ventilasi paksa, confined space entry procedure, dan prosedur penanganan B3 sesuai regulasi.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Stasiun Kernel</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <div class="text-muted small">Debu cangkang intens (risiko ISPA), kebisingan tinggi, partikel terbang.</div>
                            </td>
                            <td class="small">Instalasi dust collector dan ventilasi lokal, acoustic enclosure, prosedur LOTO, serta pemeriksaan spirometri dan audiometri berkala.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Boiler</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <div class="text-muted small">Tekanan uap kritis, potensi ledakan masif, suhu ekstrem.</div>
                            </td>
                            <td class="small">Inspeksi teknisi bersertifikat, sistem alarm tekanan berlebih, insulasi termal pipa, dan wajib dioperasikan oleh Operator Boiler Kelas I.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Power House</span></td>
                            <td>
                                <span class="badge-risk badge-fisik">Fisik</span>
                                <div class="text-muted small">Elektrokusi fatal, hubungan arus pendek, kebisingan generator.</div>
                            </td>
                            <td class="small">Sistem interlock pada panel, grounding teruji, electrical work permit, serta peredam kebisingan pada unit generator.</td>
                        </tr>
                        <tr>
                            <td><span class="station-name">Workshop &amp; Warehouse</span></td>
                            <td>
                                <span class="badge-risk badge-kimia">Kimia &amp; Mekanik</span>
                                <div class="text-muted small">Percikan api las, asap toksik, benda tajam, tertimpa benda.</div>
                            </td>
                            <td class="small">Penyediaan welding curtain, implementasi Standar 5R, dan kewajiban Hot Work Permit.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="info-container reveal mb-5">
                <div class="info-pill-custom pill-klasifikasi">
                    <i class="fas fa-tags fa-lg"></i>
                    <div>
                        <strong>Klasifikasi Bahaya</strong><br>
                        <small>Fisik: Bising, Suhu, Tekanan | Kimia: Gas Beracun, B3 | Biologi: Bakteri, Virus</small>
                    </div>
                </div>
                <div class="info-pill-custom pill-prosedur">
                    <i class="fas fa-info-circle fa-lg"></i>
                    <p class="mb-0">Prosedur di atas adalah standar teknis utama. Kepatuhan pada APD tetap menjadi kewajiban mutlak bagi setiap personil di area kerja.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include '../Include/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Assets/js/script.js"></script>
</body>

</html>