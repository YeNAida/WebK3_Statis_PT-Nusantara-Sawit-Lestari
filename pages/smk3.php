<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK3 | PT Nusantara Sawit Lestari</title>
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
        
        /* ═══ PAGE HEADER ═══ */
        .page-header {
            position: relative;
            background: var(--forest);
            padding: 140px 0 80px;
            overflow: hidden;
        }
        .page-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(82,183,136,.04) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(82,183,136,.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .page-header .glow-1 {
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249,194,46,.1) 0%, transparent 70%);
            top: -150px; right: -100px;
            animation: pulse 6s ease-in-out infinite;
        }
        .page-header .glow-2 {
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(82,183,136,.08) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            animation: pulse 8s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(1.15);opacity:.7} }

        .page-header-content { position: relative; z-index: 2; }
        .page-header .section-label { color: var(--green-lite); }
        .page-header .section-heading { color: #fff; }
        .page-header .section-heading .hl { color: var(--yellow); }
        .page-header p { color: rgba(255,255,255,.6); }

        .milestone-strip {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
            padding: 16px 24px;
            background: rgba(249,194,46,.08);
            border: 1px solid rgba(249,194,46,.2);
            border-radius: 10px;
            max-width: 480px;
        }
        .milestone-strip i {
            color: var(--yellow);
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .milestone-strip span {
            font-size: .88rem;
            font-weight: 600;
            color: rgba(255,255,255,.85);
            letter-spacing: .3px;
        }
        .milestone-strip strong {
            color: var(--yellow);
        }

        /* ═══ KPI ROW ═══ */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }
        .kpi-item {
            padding: 32px 24px;
            text-align: center;
            border-right: 1px solid var(--border);
        }
        .kpi-item:last-child { border-right: none; }
        .kpi-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.8rem;
            color: var(--forest);
            line-height: 1;
            margin-bottom: 6px;
        }
        .kpi-num .unit {
            font-size: 1.4rem;
            color: var(--green-lite);
        }
        .kpi-label {
            font-size: .78rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .8px;
        }
        @media (max-width: 768px) {
            .kpi-row { grid-template-columns: repeat(2, 1fr); }
            .kpi-item:nth-child(2) { border-right: none; }
            .kpi-item:nth-child(1),
            .kpi-item:nth-child(2) { border-bottom: 1px solid var(--border); }
        }

        /* ═══ PILAR ═══ */
        .pilar-list {
            counter-reset: pilar;
        }
        .pilar-item {
            display: flex;
            gap: 24px;
            padding: 28px 0;
            border-bottom: 1px solid var(--border);
            align-items: flex-start;
        }
        .pilar-item:last-child { border-bottom: none; }
        .pilar-num {
            counter-increment: pilar;
            flex-shrink: 0;
            width: 44px; height: 44px;
            background: var(--cream);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.4rem;
            color: var(--green-mid);
        }
        .pilar-content h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--forest);
            margin-bottom: 4px;
            letter-spacing: 0;
        }
        .pilar-content p {
            font-size: .88rem;
            color: var(--muted);
            line-height: 1.7;
            margin: 0;
        }

        /* ═══ PELATIHAN GRID ═══ */
        .training-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .training-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            transition: .25s;
        }
        .training-card:hover {
            border-color: var(--green-lite);
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }
        .training-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            margin-bottom: 14px;
        }
        .training-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: .92rem;
            color: var(--forest);
            margin-bottom: 6px;
            letter-spacing: 0;
        }
        .training-card p {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.65;
            margin: 0;
        }
        @media (max-width: 768px) {
            .training-grid { grid-template-columns: 1fr; }
        }

        /* ═══ KOMUNIKASI ═══ */
        .comm-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .comm-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
            font-size: .9rem;
            color: #444;
            line-height: 1.7;
        }
        .comm-list li:last-child { border-bottom: none; }
        .comm-list li i {
            color: var(--green-lite);
            margin-top: 4px;
            flex-shrink: 0;
        }

        /* ═══ DARURAT ═══ */
        .emg-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .emg-card {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px 24px;
            transition: .25s;
        }
        .emg-card:hover {
            border-color: var(--green-lite);
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }
        .emg-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            color: var(--forest);
            margin-bottom: 8px;
            letter-spacing: 0;
        }
        .emg-card p {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.65;
            margin: 0;
        }
        .emg-icon {
            font-size: 1.3rem;
            margin-bottom: 16px;
        }
        @media (max-width: 768px) {
            .emg-cards { grid-template-columns: 1fr; }
        }

        /* ═══ PDF DOWNLOAD ═══ */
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
            margin-top: 24px;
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

    <!-- ══════ PAGE HEADER ══════ -->
    <section class="page-header">
        <div class="glow-1"></div>
        <div class="glow-2"></div>
        <div class="container page-header-content">
            <div class="row">
                <div class="col-lg-7">
                    <p class="section-label">Dokumentasi</p>
                    <h1 class="section-heading" style="font-size: clamp(2.8rem, 6vw, 4.5rem);">
                        Sistem Manajemen<br><span class="hl">K3</span>
                    </h1>
                    <p style="font-size: .95rem; line-height: 1.8; max-width: 520px; margin-top: 16px;">
                        Rangkuman implementasi SMK3 PT Nusantara Sawit Lestari — komitmen, kebijakan, program pelatihan, dan sistem tanggap darurat.
                    </p>
                    <div class="milestone-strip">
                        <i class="fas fa-award"></i>
                        <span><strong>730 hari</strong> berturut-turut tanpa kecelakaan fatal (Zero Fatal Accident)</span>
                    </div>
                    <a href="../Assets/pdf/Dokumentasi SMK3.pdf" target="_blank" class="pdf-download">
                        <i class="fas fa-file-pdf"></i> Lihat Dokumen PDF Asli
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════ KPI ══════ -->
    <section style="background: var(--cream);">
        <div class="container">
            <div class="text-center mb-4 reveal">
                <p class="section-label">Target 2026</p>
                <h2 class="section-heading">Indikator Kinerja <span class="hl">Keselamatan</span></h2>
            </div>
            <div class="kpi-row reveal" style="margin-top: 36px;">
                <div class="kpi-item">
                    <div class="kpi-num">0</div>
                    <div class="kpi-label">Lost Time Injury</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-num">&lt;0.5</div>
                    <div class="kpi-label">LTIFR / 1 Jt Jam</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-num">100<span class="unit">%</span></div>
                    <div class="kpi-label">Kepatuhan APD</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-num">100<span class="unit">%</span></div>
                    <div class="kpi-label">Training K3</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════ 5 PILAR ══════ -->
    <section style="background: #fff;">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 reveal">
                    <p class="section-label">Kebijakan</p>
                    <h2 class="section-heading">Lima Pilar<br><span class="hl">Strategis K3</span></h2>
                    <p style="font-size: .9rem; color: var(--muted); line-height: 1.8; margin-top: 16px;">
                        Fondasi kebijakan K3 perusahaan dibangun di atas lima pilar yang saling terintegrasi, dari pencegahan hingga budaya keselamatan.
                    </p>
                </div>
                <div class="col-lg-8 reveal">
                    <div class="pilar-list">
                        <div class="pilar-item">
                            <div class="pilar-num">01</div>
                            <div class="pilar-content">
                                <h3>Pencegahan Kecelakaan Kerja</h3>
                                <p>Identifikasi proaktif melalui metode HIRARC untuk mendeteksi bahaya sebelum terjadi insiden — dari risiko jatuh di perkebunan hingga tekanan uap boiler di pabrik.</p>
                            </div>
                        </div>
                        <div class="pilar-item">
                            <div class="pilar-num">02</div>
                            <div class="pilar-content">
                                <h3>Pemeliharaan Kesehatan Kerja</h3>
                                <p>Menjaga kesehatan fisik, mental, dan sosial melalui Medical Check-Up tahunan dan program wellness khusus pekerja lapangan.</p>
                            </div>
                        </div>
                        <div class="pilar-item">
                            <div class="pilar-num">03</div>
                            <div class="pilar-content">
                                <h3>Kepatuhan Regulasi</h3>
                                <p>Memenuhi standar ISPO, RSPO, dan peraturan pemerintah (PP No. 50/2012 tentang SMK3) untuk memastikan legalitas dan kredibilitas operasional.</p>
                            </div>
                        </div>
                        <div class="pilar-item">
                            <div class="pilar-num">04</div>
                            <div class="pilar-content">
                                <h3>Peningkatan Berkelanjutan</h3>
                                <p>Siklus PDCA (Plan-Do-Check-Act) dengan audit internal 2x per tahun dan investigasi berbasis Corrective & Preventive Action (CAPA).</p>
                            </div>
                        </div>
                        <div class="pilar-item">
                            <div class="pilar-num">05</div>
                            <div class="pilar-content">
                                <h3>Budaya Keselamatan</h3>
                                <p>Membangun kesadaran "Safety First" dari tingkat manajemen puncak hingga operator lapangan, bukan sekadar aturan tetapi bagian dari identitas kerja.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════ KOMUNIKASI & PELATIHAN ══════ -->
    <section style="background: var(--cream);">
        <div class="container">
            <div class="row g-5">
                <!-- Komunikasi -->
                <div class="col-lg-5 reveal">
                    <p class="section-label">Komunikasi K3</p>
                    <h2 class="section-heading mb-4">Wadah <span class="hl">Diskusi Rutin</span></h2>
                    <p style="font-size: .88rem; color: var(--muted); line-height: 1.75; margin-bottom: 24px;">
                        Panitia Pembina K3 (P2K3) secara aktif memfasilitasi komunikasi dua arah antara manajemen dan pekerja.
                    </p>
                    <ul class="comm-list">
                        <li>
                            <i class="fas fa-circle" style="font-size: .4rem; margin-top: 8px;"></i>
                            <div><strong>Morning Briefing & Safety Talk</strong> — dilakukan setiap hari sebelum shift kerja dimulai.</div>
                        </li>
                        <li>
                            <i class="fas fa-circle" style="font-size: .4rem; margin-top: 8px;"></i>
                            <div><strong>Toolbox Meeting</strong> — rapat mingguan per departemen membahas temuan bahaya terbaru.</div>
                        </li>
                        <li>
                            <i class="fas fa-circle" style="font-size: .4rem; margin-top: 8px;"></i>
                            <div><strong>Safety Board</strong> — papan informasi transparan di setiap stasiun kerja untuk statistik K3.</div>
                        </li>
                    </ul>
                </div>
                <!-- Pelatihan -->
                <div class="col-lg-7 reveal">
                    <p class="section-label">Program Wajib</p>
                    <h2 class="section-heading mb-4">Pelatihan <span class="hl">K3</span></h2>
                    <div class="training-grid">
                        <div class="training-card">
                            <div class="training-icon" style="background: rgba(249,194,46,.12); color: var(--yellow);">
                                <i class="fas fa-id-badge"></i>
                            </div>
                            <h3>Safety Induction</h3>
                            <p>Wajib bagi karyawan baru, kontraktor, dan tamu sebelum memasuki area operasional.</p>
                        </div>
                        <div class="training-card">
                            <div class="training-icon" style="background: rgba(239,68,68,.1); color: #dc2626;">
                                <i class="fas fa-fire-extinguisher"></i>
                            </div>
                            <h3>Pemadaman Kebakaran</h3>
                            <p>Simulasi APAR dengan metode PASS, dilakukan 2x setahun untuk seluruh pekerja.</p>
                        </div>
                        <div class="training-card">
                            <div class="training-icon" style="background: rgba(34,197,94,.1); color: #16a34a;">
                                <i class="fas fa-briefcase-medical"></i>
                            </div>
                            <h3>P3K Terpadu</h3>
                            <p>Penanganan luka, patah tulang, dan gigitan ular berbisa dipandu oleh tim medis/PMI.</p>
                        </div>
                        <div class="training-card">
                            <div class="training-icon" style="background: rgba(59,130,246,.1); color: #2563eb;">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h3>LOTO Procedure</h3>
                            <p>Lock Out Tag Out untuk isolasi energi mesin saat maintenance, wajib bagi operator teknis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════ TANGGAP DARURAT ══════ -->
    <section style="background: #fff;">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5 reveal">
                    <p class="section-label">Manajemen Insiden</p>
                    <h2 class="section-heading">Tanggap Darurat &<br><span class="hl">No Blame Culture</span></h2>
                    <p style="font-size: .9rem; color: var(--muted); line-height: 1.8; margin-top: 16px;">
                        Setiap insiden dan <em>near miss</em> dilaporkan tanpa sanksi. Investigasi menggunakan metode <strong>5 Why</strong> dan <strong>Fishbone Diagram</strong> untuk menemukan akar masalah — bukan mencari kambing hitam.
                    </p>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="emg-cards">
                        <div class="emg-card">
                            <div class="emg-icon" style="color: #ef4444;">
                                <i class="fas fa-ambulance"></i>
                            </div>
                            <h3>Kesiapsiagaan Medis</h3>
                            <p>Klinik 24 jam, fasilitas P3K 4 tingkat, serum anti bisa ular, dan ambulance dengan standar life support.</p>
                        </div>
                        <div class="emg-card">
                            <div class="emg-icon" style="color: var(--yellow);">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h3>Investigasi CAPA</h3>
                            <p>Corrective & Preventive Action yang dikawal ketat pasca setiap insiden hingga tuntas.</p>
                        </div>
                        <div class="emg-card">
                            <div class="emg-icon" style="color: var(--green-lite);">
                                <i class="fas fa-running"></i>
                            </div>
                            <h3>Emergency Drill</h3>
                            <p>Simulasi evakuasi, kebakaran, dan ledakan boiler dilakukan berkala 2x per tahun.</p>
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
