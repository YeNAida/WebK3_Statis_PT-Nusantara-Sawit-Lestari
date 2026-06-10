<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Audit SMK3 | PT. SAWIT NUSANTARA LESTARI</title>
    <meta name="description" content="Lampiran Hasil Audit Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) PT. SAWIT NUSANTARA LESTARI, berdasarkan PP No. 50 Tahun 2012 dan ISO 45001:2018">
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
            --red:       #dc2626;
            --blue:      #2563eb;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background: #fff;
            overflow-x: hidden;
        }
        h1,h2,h3,h4 { font-family: 'Bebas Neue', sans-serif; letter-spacing: 1.5px; }

        /* ═══════════════════════════════
           NAVBAR
        ═══════════════════════════════ */
        .navbar {
            background: rgba(13,43,30,0.97) !important;
            backdrop-filter: blur(12px);
            padding: 14px 0;
            transition: .3s;
        }
        .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            color: #fff !important;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-badge {
            background: var(--yellow);
            color: var(--forest);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.15rem;
            padding: 2px 10px;
            border-radius: 4px;
            letter-spacing: 1px;
        }
        .nav-link {
            color: rgba(255,255,255,0.75) !important;
            font-weight: 600;
            font-size: .82rem;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 6px 14px !important;
            border-radius: 6px;
            transition: .25s;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.1);
        }
        .nav-link.active {
            color: var(--yellow) !important;
            background: rgba(255, 187, 0, 0.12) !important;
        }
        .dropdown-menu {
            background: var(--forest);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 8px;
            min-width: 220px;
        }
        .dropdown-item {
            color: rgba(255,255,255,0.75);
            font-size: .82rem;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            border-radius: 6px;
            padding: 8px 14px;
        }
        .dropdown-item:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ═══════════════════════════════
           AUDIT HERO
        ═══════════════════════════════ */
        .audit-hero {
            position: relative;
            padding: 140px 0 80px;
            background: var(--forest);
            overflow: hidden;
        }
        .audit-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(82,183,136,.04) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(82,183,136,.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .audit-hero .glow-1 {
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249,194,46,.1) 0%, transparent 70%);
            top: -150px; right: -100px;
            animation: pulse 6s ease-in-out infinite;
        }
        .audit-hero .glow-2 {
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(82,183,136,.08) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            animation: pulse 8s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(1.15);opacity:.7} }

        .audit-hero-content { position: relative; z-index: 2; }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(249,194,46,.15);
            border: 1px solid rgba(249,194,46,.4);
            color: var(--yellow);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 24px;
            animation: fadeUp .8s ease both;
        }
        .audit-hero h1 {
            font-size: clamp(2.5rem, 7vw, 5rem);
            color: #fff;
            line-height: 1;
            margin-bottom: 16px;
            animation: fadeUp .8s .15s ease both;
        }
        .audit-hero h1 .accent { color: var(--yellow); }
        .audit-hero .hero-desc {
            color: rgba(255,255,255,.55);
            font-size: .95rem;
            max-width: 600px;
            line-height: 1.7;
            animation: fadeUp .8s .3s ease both;
        }

        /* Hero stats cards */
        .hero-stat-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 48px;
            animation: fadeUp .8s .45s ease both;
        }
        .hero-stat-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 14px;
            padding: 24px;
            text-align: center;
            transition: .3s;
        }
        .hero-stat-card:hover {
            background: rgba(255,255,255,.1);
            transform: translateY(-4px);
        }
        .hero-stat-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.8rem;
            line-height: 1;
            margin-bottom: 6px;
        }
        .hero-stat-num.green { color: var(--green-lite); }
        .hero-stat-num.yellow { color: var(--yellow); }
        .hero-stat-num.orange { color: var(--orange); }
        .hero-stat-num.red { color: #ef4444; }
        .hero-stat-label {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,.45);
        }

        @keyframes fadeUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }

        /* ═══════════════════════════════
           SECTION SHARED
        ═══════════════════════════════ */
        section { padding: 80px 0; }
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--green-mid);
            margin-bottom: 14px;
        }
        .section-label::before {
            content:'';
            width: 28px; height: 2px;
            background: var(--yellow);
        }
        .section-heading {
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.05;
            color: var(--forest);
        }
        .section-heading .hl { color: var(--green-mid); }

        /* ═══════════════════════════════
           ACHIEVEMENT RING
        ═══════════════════════════════ */
        #pencapaian { background: var(--cream); }
        .achievement-ring-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
        }
        .ring-container {
            position: relative;
            width: 220px;
            height: 220px;
        }
        .ring-container svg {
            transform: rotate(-90deg);
        }
        .ring-bg {
            fill: none;
            stroke: rgba(45,106,79,.1);
            stroke-width: 12;
        }
        .ring-progress {
            fill: none;
            stroke: var(--green-lite);
            stroke-width: 12;
            stroke-linecap: round;
            stroke-dasharray: 628;
            stroke-dashoffset: 628;
            transition: stroke-dashoffset 2s ease;
        }
        .ring-text {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .ring-percent {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            color: var(--forest);
            line-height: 1;
        }
        .ring-label {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .achievement-details {
            flex: 1;
            min-width: 300px;
        }
        .achievement-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }
        .achievement-item:last-child { border-bottom: none; }
        .ach-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .ach-icon.green { background: rgba(82,183,136,.12); color: var(--green-mid); }
        .ach-icon.yellow { background: rgba(249,194,46,.15); color: #b8860b; }
        .ach-icon.red { background: rgba(239,68,68,.1); color: var(--red); }
        .ach-info { flex: 1; }
        .ach-title { font-weight: 700; font-size: .92rem; color: var(--forest); }
        .ach-value { font-size: .8rem; color: var(--muted); }

        /* ═══════════════════════════════
           AUDIT CRITERIA ACCORDION
        ═══════════════════════════════ */
        #kriteria { background: #fff; }

        .criteria-nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }
        .criteria-nav-btn {
            padding: 8px 18px;
            border: 1px solid var(--border);
            border-radius: 50px;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .5px;
            background: #fff;
            color: var(--muted);
            cursor: pointer;
            transition: .25s;
        }
        .criteria-nav-btn:hover {
            border-color: var(--green-lite);
            color: var(--green-mid);
        }
        .criteria-nav-btn.active {
            background: var(--forest);
            color: #fff;
            border-color: var(--forest);
        }

        .criteria-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            margin-bottom: 16px;
            overflow: hidden;
            transition: .3s;
        }
        .criteria-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }
        .criteria-header {
            padding: 24px 28px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 16px;
            user-select: none;
            transition: .25s;
        }
        .criteria-header:hover {
            background: var(--cream);
        }
        .criteria-header.active-header {
            background: var(--forest);
        }
        .criteria-header.active-header .criteria-num,
        .criteria-header.active-header .criteria-title,
        .criteria-header.active-header .criteria-toggle {
            color: #fff;
        }
        .criteria-header.active-header .criteria-status { border-color: rgba(255,255,255,.3); }
        .criteria-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: rgba(45,106,79,.15);
            line-height: 1;
            width: 50px;
            flex-shrink: 0;
        }
        .criteria-header.active-header .criteria-num { color: rgba(255,255,255,.2); }
        .criteria-title {
            flex: 1;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            color: var(--forest);
        }
        .criteria-status {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .status-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
        }
        .status-dot.sesuai { background: var(--green-lite); }
        .status-dot.obs { background: var(--yellow); }
        .status-dot.minor { background: var(--orange); }
        .status-dot.mayor { background: var(--red); }
        .criteria-toggle {
            font-size: 1rem;
            color: var(--muted);
            transition: .3s;
        }
        .criteria-toggle.rotated { transform: rotate(180deg); }

        .criteria-body {
            display: none;
            padding: 0;
        }
        .criteria-body.show { display: block; }

        /* Audit table */
        .audit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .82rem;
        }
        .audit-table thead th {
            background: rgba(13,43,30,.05);
            padding: 14px 20px;
            font-weight: 700;
            font-size: .7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--green-mid);
            text-align: left;
            border-bottom: 2px solid var(--border);
        }
        .audit-table tbody td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
            line-height: 1.6;
        }
        .audit-table tbody tr:last-child td { border-bottom: none; }
        .audit-table tbody tr:hover { background: #fafaf8; }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 50px;
            white-space: nowrap;
        }
        .badge-sesuai { background: rgba(82,183,136,.1); color: #16a34a; }
        .badge-obs { background: rgba(249,194,46,.15); color: #b8860b; }
        .badge-minor { background: rgba(243,114,44,.12); color: var(--orange); }
        .badge-mayor { background: rgba(239,68,68,.1); color: var(--red); }

        .btn-bukti {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 6px;
            font-size: .72rem;
            font-weight: 700;
            text-decoration: none;
            transition: .25s;
            background: rgba(37,99,235,.08);
            color: var(--blue);
            border: 1px solid rgba(37,99,235,.15);
        }
        .btn-bukti:hover {
            background: var(--blue);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,.2);
        }

        /* ═══════════════════════════════
           TEMUAN SECTION
        ═══════════════════════════════ */
        #temuan { background: var(--forest); }
        #temuan .section-label { color: var(--green-lite); }
        #temuan .section-heading { color: #fff; }
        #temuan .section-heading .hl { color: var(--yellow); }

        .temuan-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 16px;
            transition: .3s;
            position: relative;
            overflow: hidden;
        }
        .temuan-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
        }
        .temuan-card.obs::before { background: var(--yellow); }
        .temuan-card.minor::before { background: var(--orange); }
        .temuan-card.mayor::before { background: var(--red); }
        .temuan-card:hover {
            background: rgba(255,255,255,.1);
            transform: translateY(-4px);
        }

        .temuan-badge {
            display: inline-block;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .temuan-badge.obs { background: rgba(249,194,46,.2); color: var(--yellow); }
        .temuan-badge.minor { background: rgba(243,114,44,.2); color: var(--orange); }

        .temuan-code {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .temuan-desc {
            font-size: .88rem;
            color: rgba(255,255,255,.7);
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .temuan-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .temuan-meta-item {
            font-size: .75rem;
            color: rgba(255,255,255,.4);
        }
        .temuan-meta-item i {
            margin-right: 6px;
            color: rgba(255,255,255,.25);
        }
        .temuan-meta-item strong { color: rgba(255,255,255,.6); }

        /* ═══════════════════════════════
           KESIMPULAN
        ═══════════════════════════════ */
        #kesimpulan { background: var(--cream); }

        .conclusion-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(0,0,0,.05);
        }

        .recommendation-list {
            list-style: none;
            padding: 0;
        }
        .recommendation-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            font-size: .9rem;
            line-height: 1.7;
            color: #444;
        }
        .recommendation-list li:last-child { border-bottom: none; }
        .rec-num {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: var(--forest);
            color: var(--yellow);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sign-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--border);
            flex-wrap: wrap;
            gap: 30px;
        }
        .sign-box {
            text-align: center;
            flex: 1;
            min-width: 200px;
        }
        .sign-label {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 24px;
        }
        .sign-name {
            font-family: 'Georgia', serif;
            font-size: 1.2rem;
            font-style: italic;
            color: var(--forest);
            margin-bottom: 4px;
        }
        .sign-title { font-size: .78rem; font-weight: 700; color: var(--forest); }
        .sign-cert { font-size: .7rem; color: var(--muted); }

        /* ═══════════════════════════════
           FOOTER
        ═══════════════════════════════ */
        footer {
            background: var(--forest);
            padding: 60px 0 30px;
        }
        .footer-brand {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .footer-sub { font-size: .82rem; color: rgba(255,255,255,.45); margin-bottom: 24px; }
        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.6);
            margin-right: 8px;
            transition: .25s;
            font-size: .9rem;
        }
        .footer-social a:hover { background: var(--yellow); color: var(--forest); transform: translateY(-2px); }
        .footer-divider { border-color: rgba(255,255,255,.08); margin: 30px 0 20px; }
        .footer-copy { font-size: .78rem; color: rgba(255,255,255,.35); text-align: center; }
        .footer-copy span { color: var(--yellow); }

        /* ═══════════════════════════════
           SCROLL REVEAL
        ═══════════════════════════════ */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .7s ease, transform .7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ═══════════════════════════════
           BACK TO TOP
        ═══════════════════════════════ */
        #back-top {
            position: fixed;
            bottom: 28px; right: 28px;
            width: 44px; height: 44px;
            background: var(--yellow);
            color: var(--forest);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transition: .3s;
            z-index: 999;
            box-shadow: 0 4px 16px rgba(249,194,46,.4);
        }
        #back-top.show { opacity: 1; pointer-events: all; }
        #back-top:hover { transform: translateY(-3px); }

        /* ═══════════════════════════════
           RESPONSIVE
        ═══════════════════════════════ */
        @media (max-width: 768px) {
            .hero-stat-cards { grid-template-columns: repeat(2, 1fr); }
            .audit-table { font-size: .75rem; }
            .audit-table thead th, .audit-table tbody td { padding: 10px 12px; }
            .achievement-ring-wrap { gap: 30px; }
            .sign-section { flex-direction: column; text-align: center; }
        }
        @media (max-width: 480px) {
            .hero-stat-cards { grid-template-columns: 1fr 1fr; gap: 10px; }
            .hero-stat-card { padding: 16px; }
            .hero-stat-num { font-size: 2rem; }
        }
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .temuan-badge.obs { background: rgba(249,194,46,.2); color: var(--yellow); }
        .temuan-badge.minor { background: rgba(243,114,44,.2); color: var(--orange); }

        .temuan-code {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .temuan-desc {
            font-size: .88rem;
            color: rgba(255,255,255,.7);
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .temuan-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .temuan-meta-item {
            font-size: .75rem;
            color: rgba(255,255,255,.4);
        }
        .temuan-meta-item i {
            margin-right: 6px;
            color: rgba(255,255,255,.25);
        }
        .temuan-meta-item strong { color: rgba(255,255,255,.6); }

        /* ═══════════════════════════════
           KESIMPULAN
        ═══════════════════════════════ */
        #kesimpulan { background: var(--cream); }

        .conclusion-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(0,0,0,.05);
        }

        .recommendation-list {
            list-style: none;
            padding: 0;
        }
        .recommendation-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            font-size: .9rem;
            line-height: 1.7;
            color: #444;
        }
        .recommendation-list li:last-child { border-bottom: none; }
        .rec-num {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: var(--forest);
            color: var(--yellow);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sign-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--border);
            flex-wrap: wrap;
            gap: 30px;
        }
        .sign-box {
            text-align: center;
            flex: 1;
            min-width: 200px;
        }
        .sign-label {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 24px;
        }
        .sign-name {
            font-family: 'Georgia', serif;
            font-size: 1.2rem;
            font-style: italic;
            color: var(--forest);
            margin-bottom: 4px;
        }
        .sign-title { font-size: .78rem; font-weight: 700; color: var(--forest); }
        .sign-cert { font-size: .7rem; color: var(--muted); }

        /* ═══════════════════════════════
           FOOTER
        ═══════════════════════════════ */
        footer {
            background: var(--forest);
            padding: 60px 0 30px;
        }
        .footer-brand {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .footer-sub { font-size: .82rem; color: rgba(255,255,255,.45); margin-bottom: 24px; }
        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.6);
            margin-right: 8px;
            transition: .25s;
            font-size: .9rem;
        }
        .footer-social a:hover { background: var(--yellow); color: var(--forest); transform: translateY(-2px); }
        .footer-divider { border-color: rgba(255,255,255,.08); margin: 30px 0 20px; }
        .footer-copy { font-size: .78rem; color: rgba(255,255,255,.35); text-align: center; }
        .footer-copy span { color: var(--yellow); }

        /* ═══════════════════════════════
           SCROLL REVEAL
        ═══════════════════════════════ */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .7s ease, transform .7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ═══════════════════════════════
           BACK TO TOP
        ═══════════════════════════════ */
        #back-top {
            position: fixed;
            bottom: 28px; right: 28px;
            width: 44px; height: 44px;
            background: var(--yellow);
            color: var(--forest);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transition: .3s;
            z-index: 999;
            box-shadow: 0 4px 16px rgba(249,194,46,.4);
        }
        #back-top.show { opacity: 1; pointer-events: all; }
        #back-top:hover { transform: translateY(-3px); }

        /* ═══════════════════════════════
           RESPONSIVE
        ═══════════════════════════════ */
        @media (max-width: 768px) {
            .hero-stat-cards { grid-template-columns: repeat(2, 1fr); }
            .audit-table { font-size: .75rem; }
            .audit-table thead th, .audit-table tbody td { padding: 10px 12px; }
            .achievement-ring-wrap { gap: 30px; }
            .sign-section { flex-direction: column; text-align: center; }
        }
        @media (max-width: 480px) {
            .hero-stat-cards { grid-template-columns: 1fr 1fr; gap: 10px; }
            .hero-stat-card { padding: 16px; }
            .hero-stat-num { font-size: 2rem; }
        }

        /* ═══════════════════════════════
           PDF DOWNLOAD
        ═══════════════════════════════ */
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

<!-- ══════════════ AUDIT HERO ══════════════ -->
<header class="audit-hero">
    <div class="glow-1"></div>
    <div class="glow-2"></div>
    <div class="container audit-hero-content">
        <div class="hero-eyebrow">
            <i class="fas fa-clipboard-check"></i>
            Audit SMK3 — Juni 2026
        </div>
        <h1>
            HASIL <span class="accent">AUDIT</span><br>SMK3
        </h1>
        <p class="hero-desc">
            Lampiran Hasil Audit Sistem Manajemen Keselamatan dan Kesehatan Kerja PT. SAWIT NUSANTARA LESTARI. 
            Dilaksanakan tanggal 04 Juni 2026, berdasarkan PP No. 50 Tahun 2012 dan ISO 45001:2018.
        </p>
        <a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="pdf-download">
            <i class="fas fa-file-pdf"></i> Lihat Dokumen PDF Asli
        </a>

        <div class="hero-stat-cards">
            <div class="hero-stat-card">
                <div class="hero-stat-num green">88</div>
                <div class="hero-stat-label">Sesuai</div>
            </div>
            <div class="hero-stat-card">
                <div class="hero-stat-num yellow">0</div>
                <div class="hero-stat-label">Observasi</div>
            </div>
            <div class="hero-stat-card">
                <div class="hero-stat-num orange">78</div>
                <div class="hero-stat-label">Tdk Sesuai</div>
            </div>
            <div class="hero-stat-card">
                <div class="hero-stat-num green">0</div>
                <div class="hero-stat-label">Mayor (NC)</div>
            </div>
        </div>
    </div>
</header>

<!-- ══════════════ PENCAPAIAN ══════════════ -->
<section id="pencapaian">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="section-label">Ringkasan</p>
            <h2 class="section-heading">Tingkat <span class="hl">Pencapaian</span> Audit</h2>
        </div>

        <div class="achievement-ring-wrap reveal">
            <div class="ring-container" id="achievement-ring">
                <svg width="220" height="220" viewBox="0 0 220 220">
                    <circle class="ring-bg" cx="110" cy="110" r="100"/>
                    <circle class="ring-progress" cx="110" cy="110" r="100" id="ring-circle"/>
                </svg>
                <div class="ring-text">
                    <div class="ring-percent" id="ring-percent">0%</div>
                    <div class="ring-label">Pencapaian</div>
                </div>
            </div>

            <div class="achievement-details">
                <div class="achievement-item">
                    <div class="ach-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="ach-info">
                        <div class="ach-title">88 Elemen Sesuai</div>
                        <div class="ach-value">Dari total 166 elemen SMK3</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="ach-icon yellow"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="ach-info">
                        <div class="ach-title">0 Observasi (OB)</div>
                        <div class="ach-value">Tidak ada temuan observasi</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="ach-icon red"><i class="fas fa-times-circle"></i></div>
                    <div class="ach-info">
                        <div class="ach-title">78 Temuan / Tidak Sesuai</div>
                        <div class="ach-value">Perlu perbaikan segera</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="ach-icon green"><i class="fas fa-trophy"></i></div>
                    <div class="ach-info">
                        <div class="ach-title">Kategori: KURANG</div>
                        <div class="ach-value">Berdasarkan PP 50/2012 (pencapaian 0-59% = Kurang)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ KRITERIA AUDIT ══════════════ -->
<section id="kriteria">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="section-label">Detail Audit</p>
            <h2 class="section-heading">Hasil Per <span class="hl">Kriteria</span></h2>
        </div>

        
        
        
        <!-- KRITERIA 1 -->
        <div class="criteria-card reveal" data-criteria="1">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">01</div>
                <div class="criteria-title">1 Pembangunan dan Pemeliharaan Komitmen</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 22/23 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.1.2</td>
                            <td><strong>Kebijakan disusun oleh pengusaha dan/atau pengurus setelah melali proses konsultasi dengan wakil tenaga kerja</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.5 Panitia Pembina Keselamatan dan Kesehatan Kerja (P2K3) sebagai forum komunikasi dan konsultasi K3 antara manajemen dan pekerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.1.3</td>
                            <td><strong>Perusahaan mengkomunikasikan, kebijakan, K3 kepada seluruh tenaga kerja, tamu, kontraktor, pelanggan, dan pemasok dengan tata cara yang tepat</strong></td>
                            <td>Dibuktikan pada BAB VIII Komunikasi K3, khususnya Subbab 8.6 Komunikasi K3 dengan Pihak Eksternal dan safety induction bagi kontraktor.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.1.4</td>
                            <td><strong>Kebijakan khusus dibuat untuk masalah K3 yang bersifat khusus</strong></td>
                            <td>Terdapat SOP khusus seperti SOP LOTO, SOP Penggunaan Pestisida, dan SOP Tanggap Darurat pada BAB III.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.1.5</td>
                            <td><strong>Kebijakan K3 dan kebijakan khusus lainnya ditinjau ulang secara berkala untuk menjamin bahwa kebijakan tersebut sesuai dengan perubahan yang terjadi dalam perusahaan dan dalam peraturan perundang- perundangan</strong></td>
                            <td>Dibuktikan pada BAB I Subbab 1.6 dimana Direktur Utama meninjau kinerja K3 secara berkala dalam Management Review Meeting tahunan. 1,2 Tanggung Jawab dan Wewenang Untuk Bertindak</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.1</td>
                            <td><strong>Tanggung jawab dan wewenang untuk mengambil tindakan dan melaporkan kepada semua pihak yang terkait dalam perusahaan di bidang K3 telah ditetapkan.</strong></td>
                            <td>Terdapat pada BAB I Subbab 1.6 Tanggung Jawab K3 Berdasarkan Jenjang. Tanggung jawab setiap level organisasi dijelaskan secara rinci.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.2</td>
                            <td><strong>Penunjukan penanggung jawab K3 harus sesuai peraturan perundang-undangan</strong></td>
                            <td>Dibuktikan pada BAB I Subbab 1.3 dimana Manager K3 & Lingkungan telah bersertifikat Ahli K3 Umum dan Ahli K3 Agro Industri.</td>
                            <td><a href="../Assets/pdf/sertifikat_ahli_k3.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.3</td>
                            <td><strong>Pimpinan unit kerja dala suatu perusahaan bertanggung jawab atas kinerja K3 pada unit kerjanya</strong></td>
                            <td>Terdapat pada Subbab 1.6, General Manager dan Supervisor K3 memiliki tanggung jawab terhadap pelaksanaan dan kinerja K3 di unit kerja masing-masing.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.4</td>
                            <td><strong>Pengusaha atau pengurus bertanggung jawab secara penuh untuk menjamin pelaksanaan SMK3</strong></td>
                            <td>Terdapat pada Subbab 1.6 bagian Direktur Utama yang bertanggung jawab menetapkan kebijakan dan menyediakan sumber daya SMK3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.5</td>
                            <td><strong>Petugas yang bertanggung jawab untuk penanganan keadaan darurat telah ditetapkan dan mendapatkan pelatihan</strong></td>
                            <td>Dibuktikan pada BAB V Subbab 5.3 melalui adanya Pelatihan Emergency Drill yang terencana untuk Tim tanggap darurat secara rutin.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.6</td>
                            <td><strong>Perusahaan mendapatkan saran-saran dari para ahli di bidang K3 yang berasal dari dalam dan/atau luar perusahaan</strong></td>
                            <td>Dibuktikan pada BAB IV Subbab 4.3 mengenai adanya Audit Eksternal dari lembaga sertifikasi, Disnaker, serta Manajer K3 internal yang bersertifikat Ahli K3.</td>
                            <td><a href="../Assets/pdf/audit_eksternal.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.2.7</td>
                            <td><strong>Kinerja K3 termuat dalam laporan tahunan perusahaan atau laporan lain yang setingkat</strong></td>
                            <td>Terdapat pada BAB VII Subbab 7.6.3 yang menjelaskan penyusunan laporan K3 bulanan dan tahunan. 13 1,3 Tinjauan dan Evaluasi 1.3.1 Tinjauan terhadap penerapan SMK3 meliputi kebijakan, perencanaan, pelaksanaan, pemantauan dan evaluasi telah dilakukan, dicatat dan didokumentasikan v Dibuktikan pada BAB IV Audit Internal SMK3 dan BAB VII Subbab 7.6.3 Pelaporan Kinerja K3 yang menyusun laporan bulanan dan tahunan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.3.2</td>
                            <td><strong>Hasil tinjauan dimasukkan dalam perencanaan tindakan manajemen</strong></td>
                            <td>Dibuktikan pada BAB IV Subbab 4.5 tentang Corrective Action and Preventive Action (CAPA) yang merencanakan tindakan perbaikan dari temuan audit dan inspeksi.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.3.3</td>
                            <td><strong>Pengurus harus meninjau ulang pelaksanaan SMK3 secara berkala untuk menilai kesesuaian dan efektivitas SMK3</strong></td>
                            <td>Terdapat pada BAB VII Subbab 7.6.4 tentang tindak lanjut dan perbaikan berkelanjutan berdasarkan hasil evaluasi. Terdapat audit internal minimal dua kali setahun dan management review secara berkala. 1,4 Keterlibatan dan Konsultasi dengan Tenaga Kerja</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.1</td>
                            <td><strong>Keterlibatan dan penjadwal an konsultasi tenaga kerja dengan wakil perusahaan didokumentasikan dan disebarluaskan ke seluruh tenaga kerja.</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.5 dimana rapat P2K3 dilaksanakan minimal bulanan dan hasilnya didokumentasikan untuk tindak lanjut.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.2</td>
                            <td><strong>Terdapat prosedur yang memudahkan konsultasi mengenai perubahan- perubahan yang mempunyai imlikasi terhadap K3</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.3 Toolbox Meeting yang dijadikan forum mingguan untuk membahas kondisi tidak aman dan penyampaian perubahan SOP kepada pekerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.3</td>
                            <td><strong>Perusahaan telah membentuk P2K3 sesuai dengan peraturan perundang- undangan</strong></td>
                            <td>Disebutkan secara eksplisit pada Bab 1.1 bahwa pimpinan puncak membentuk Panitia Pembina K3 (P2K3).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.4</td>
                            <td><strong>Ketua P2K3 adalah pimpinan puncak atau pengurus</strong></td>
                            <td>Terdapat pada BAB VIII Komunikasi K3, Subbab 8.5 Panitia Pembina Keselamatan dan Kesehatan Kerja (P2K3).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.5</td>
                            <td><strong>Sekretaris P2K3 adalah ahli K3 sesuai dengan peraturan perundang-undangan</strong></td>
                            <td>Terdapat pada BAB VIII Komunikasi K3, Subbab 8.5 Panitia Pembina Keselamatan dan Kesehatan Kerja (P2K3).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.6</td>
                            <td><strong>P2K3 menitikberatkan kegiatan pada pengembangan kebijakan dan prosedur mengendalikan risiko</strong></td>
                            <td>Kegiatan P2K3 meliputi evaluasi kinerja K3, pembahasan hasil inspeksi dan audit, serta usulan perbaikan pengendalian risiko.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.7</td>
                            <td><strong>Susunan pengurus P2K3 didokumentasikan dan diinformasikan kepada tenaga</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.5 yang merincikan struktur P2K3 (Ketua: Manajer Operasional, Sekretaris: HSE Manager, dan Anggota).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.8</td>
                            <td><strong>P2K3 mengadakan pertemuan secara teratur dan hasilnya disebarluaskan di tempat kerja</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.5 yang menyatakan rapat P2K3 diadakan minimal satu kali setiap bulan dan hasilnya didokumentasikan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>1.4.9</td>
                            <td><strong>P2K3 melaporkan kegiatannya secara teratur sesuai dengan peraturan perundang- undangan</strong></td>
                            <td>Dibuktikan pada BAB VIII Subbab 8.6 yang menyebutkan perusahaan rutin melakukan pelaporan audit, kecelakaan kerja, dan pelaporan K3 kepada instansi terkait seperti Dinas Tenaga Kerja.</td>
                            <td><a href="../Assets/pdf/bukti_lapor_disnaker.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>1.4.10</td>
                            <td><strong>Dibentuk kelompok-kelompok kerja dan dipilih dari wakil-wakil tenaga kerja yang ditunjuk sebagai penanggung jawab K3 ditempat kerjanya dan kepadanya diberikan pelatihan sesuai dengan peraturan perundang- undangan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 2 -->
        <div class="criteria-card reveal" data-criteria="2">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">02</div>
                <div class="criteria-title">Pembuatan dan Pendokumentasian Rencana K3</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 12/14 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>1.4.11</td>
                            <td><strong>Susunan kelompok-kelompok kerja yang telah terbentuk didokumentasikan dan diinformasikan kepada tenaga kerja 2,1 Rencana strategi K3</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.1</td>
                            <td><strong>Terdapat prosedur terdokumentasi untuk identifikasi potensi bahaya, penelitian, dan pengendalian risiko K3</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.2 Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian Risiko (HIRARC) yang menjelaskan proses identifikasi bahaya, penilaian tingkat risiko, dan tindakan pengendalian risiko K3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.2</td>
                            <td><strong>Identifikasi potensi bahaya, penilaian, dan pengendalian risiko K3 sebagai rencana strategi K3 dilakukan oleh petugas yang berkompeten</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.2 dimana HIRARC dilakukan oleh tim spesifik yang terdiri dari Manager K3, Supervisor K3, HSE Officer, dan operator senior.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.3</td>
                            <td><strong>Rencana strategi K3 sekurang- kurangnya berdasarkan tinjauan awal, identifikasi potensi bahaya, penilaian, pengendalian risiko, dan peraturan perundang-undangan serta informasi K3 lain baik dari dalam maupun luar perusahaan</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.2 HIRARC dan Subbab 2.3 Program Kerja K3, dimana perencanaan K3 disusun berdasarkan hasil identifikasi bahaya dan penilaian risiko.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.4</td>
                            <td><strong>Rencana strategi K3 yang telah ditetapkan digunakan untuk mengendalikan risiko K3 dengan menetapkan tujuan dan sasaran yang dapat diukur dan menjadi prioritas serta menyediakan sumber daya</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.3 Program Kerja K3, yang menjelaskan sasaran K3, program pengendalian risiko, serta sumber daya yang digunakan untuk pelaksanaannya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.5</td>
                            <td><strong>Rencana kerja dan rencana khusus yang berkaitan dengan produk, proses, proyek atau tempat kerja tertentu telah dibuat dengan menetapkan tujuan dan sasaran yang dapat diukur, menetapkam waktu pencapaian dan menyediakan sumber daya</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.3 Program Kerja K3 Tahunan yang memuat kegiatan K3, target pencapaian, jadwal pelaksanaan, dan penanggung jawab program.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.1.6</td>
                            <td><strong>Rencana K3 diselaraskan dengan rencana sistem manajemen perusahaan</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.1 bahwa Rencana K3 diposisikan sebagai panduan operasional yang disesuaikan dengan rencana pengembangan bisnis dan perubahan proses perusahaan. 2,2 Manual SMK3</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.2.1</td>
                            <td><strong>Manual SMK3 meliputi kebijakan, tujuan, rencana, prosedur SMK3, instruksi kerja, formulir, catatan dan tanggung jawab serta wewenang tanggung jawab K3 untuk semua tingkatan dalam perusahaan</strong></td>
                            <td>Terdapat pada BAB I Kebijakan dan Komitmen K3, BAB II Perencanaan K3, dan BAB III SOP K3 yang memuat kebijakan, tujuan, prosedur, serta tanggung jawab dan wewenang K3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.2.2</td>
                            <td><strong>Terdapat manual khusus yang berkaitan dengan produk, proses, atau tempat kerja tertentu</strong></td>
                            <td>Terdapat pada BAB III SOP K3, khususnya Subbab 3.4 SOP LOTO, 3.5 SOP Penggunaan Pestisida, dan 3.6 SOP Tanggap Darurat yang merupakan prosedur khusus sesuai aktivitas perusahaan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.2.3</td>
                            <td><strong>Manual SMK3 mudah didapat oleh semua personil dalam perusahaan sesuai kebutuhan</strong></td>
                            <td>Terdapat pada BAB III SOP K3, khususnya Subbab 3.4 SOP LOTO, 3.5 SOP Penggunaan Pestisida, dan 3.6 SOP Tanggap Darurat yang merupakan prosedur khusus sesuai aktivitas perusahaan. 2,3 Peraturan Perundangan dan Persyaratan lain dibidang K3</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.3.1</td>
                            <td><strong>Terdapat prosedur yang terdokumentasi untuk mengidentifikasi, memperoleh, memelihara dan memahami peraturan perundangan- undangan, standar, pedoman teknis, dan persyaratan lain yang relevan dibidang K3 untuk seluruh tenaga kerja di perusahaan</strong></td>
                            <td>Dibuktikan pada BAB I Subbab 1.1 yang mencantumkan dasar hukum regulasi, serta pada BAB VIII Subbab 8.5 P2K3 yang mencakup agenda khusus untuk pembahasan regulasi terbaru terkait K3 secara berkala.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>2.3.2</td>
                            <td><strong>Penanggung jawab untuk memelihara dan mendistribusikan informasi terbaru mengenai peraturan perundang-undangan, standar, pedoman teknis, dan persyaratan lain telah ditetapkan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.3.3</td>
                            <td><strong>Persyaratan pada peraturan perundang- undangan, standar, pedoman teknis, dan persyaratan lain yang relevan di bidang K3 dimasukkan pada prosedur-prosedur dan petunjuk-petunjuk kerja</strong></td>
                            <td>Terdapat pada BAB III SOP K3, dimana prosedur dan instruksi kerja telah disusun dengan memperhatikan persyaratan keselamatan dan kesehatan kerja yang berlaku.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>2.3.4</td>
                            <td><strong>Perubahan pada peraturan perundang- undangan, standar, pedoman teknis, dan persyaratan lain yang relevan dibidang K3 digunakan untuk peninjauan prosedur- prosedur dan petunjuk-petunjuk kerja</strong></td>
                            <td>Dibuktikan pada BAB III Subbab 3.1 tentang Dasar Penyusunan SOP yang menyebutkan SOP wajib ditinjau ulang minimal setiap dua tahun atau jika terjadi perubahan regulasi yang relevan. 2,4 Informasi K3</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 3 -->
        <div class="criteria-card reveal" data-criteria="3">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">03</div>
                <div class="criteria-title">Pengendalian Perancangan dan Peninjauan Kontrak</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 3/8 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2.4.1</td>
                            <td><strong>informasi yang dibutuhkan mengenai kegiatan K3 disebarluaskan secara sistematis kepada seluruh tenaga kerja, tamu, kontraktor, pelanggan, dan pemasok</strong></td>
                            <td>Dibuktikan pada BAB III Subbab 3.1 tentang Dasar Penyusunan SOP yang menyebutkan SOP wajib ditinjau ulang minimal setiap dua tahun atau jika terjadi perubahan regulasi yang relevan. 3,1 Pengendalian Perancangan</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>3.1.1</td>
                            <td><strong>Prosedur yang terdokumentasi mempertimbangkan identifikasi potensi bahaya, penilaian, dan pengendalian risiko yang dilakukan pada tahap perancangan dan modifikasi</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.2 dimana dokumen HIRARC wajib ditinjau ulang dan diperbarui setiap kali terjadi perubahan proses kerja atau peralatan yang signifikan (modifikasi).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>3.1.2</td>
                            <td><strong>Prosedur, instruksi kerja dalam penggunaan produk, pengoperasian mesin dan peralatan, instalasi, pesawat atau proses serta informasi lainnya yang berkaitan dengan K3 telah dikembangkan selama perancangan dan/atau modifikasi</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.2 SOP Pengoperasian Mesin dan Peralatan Kerja yang memuat prosedur dan instruksi kerja penggunaan mesin dan peralatan secara aman.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.1.3</td>
                            <td><strong>Petugas yang berkompeten melakukan verifikasi bahwa perancangan dan/atau modofikasi memenuhi persyaratan K3 yang ditetapkan sebelum penggunaan hasil rancangan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.1.4</td>
                            <td><strong>Semua perubahan dan modifikasi perancangan yang mempunyai implikasi terhadap K3 diidentifikasikan, didokumentasikan, ditinjau ulang dan disetujui oleh petugas yang berwenang sebelum pelaksanaan 3,2 Peninjauan kontrak</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.2.1</td>
                            <td><strong>Prosedur yang terdokumentasi harus mampu mengidentifikasi bahaya dan menilai risiko K3 bagi tenaga kerja, lingkungan dan masyarakat, dimana prosedur tersebut digunakan pada saat memasok barang dan jas dalam suatu kontrak</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.2.2</td>
                            <td><strong>Identifikasi bahaya dan penilaian risiko dilakukan pada tinjauan kontrak oleh petugas yang berkompeten</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.2.3</td>
                            <td><strong>kontrak ditinjau ulang untuk menjamin bahwa pemasok dapat memenuhi persyaratan K3 bagi pelanggan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 4 -->
        <div class="criteria-card reveal" data-criteria="4">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">04</div>
                <div class="criteria-title">Pengendalian dokumen</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 2/7 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>3.2.4</td>
                            <td><strong>Catatan tinjauan kontrak dipelihara dan didokumentasikan 4,1 Persetujuan, Pengeluaran, dan Pengendalian Dokumen</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>4.1.1</td>
                            <td><strong>Dokumen K3 Mempunyai identifikasi status, wewenang, tanggal pengeluaran dan tanggal modifikasi</strong></td>
                            <td>Dibuktikan pada BAB III Subbab 3.1 dimana SOP K3 statusnya diatur secara tegas sebagai dokumen terkendali (controlled document) yang akan ditinjau dalam periode tertentu.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>4.1.2</td>
                            <td><strong>Penerima distribusi dokumen tercantum dalam dokumen tersebut</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>4.1.3</td>
                            <td><strong>Dokumen K3 edisi terbaru disimpan secara sistematis pada tempat yang ditentukan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>4.1.4</td>
                            <td><strong>Dokumen usang segera disingkirkan dari penggunaannya sedangkan dokumen usang yang disimpan untuk keperluan tertentu diberi tanda khusus 4,2 Perubahan dan Modifikasi Dokumen</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>4.2.1</td>
                            <td><strong>Terdapat sistem untuk membuat, menyetujui perubahan terhadap dokumen K3</strong></td>
                            <td>Dibuktikan pada BAB III Subbab 3.1 yang menyebutkan proses penyusunan SOP dikembangkan secara kolektif dengan melibatkan bagian HSE, kepala afdeling, mandor, dan disetujui oleh level terkait.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>4.2.2</td>
                            <td><strong>Dalam hal ini terjadi perubahan diberikan alasan terjadinya perubahan dan tertera dalam dokumen atau lampirannya dan menginformasikan kepada pihak terkait</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 5 -->
        <div class="criteria-card reveal" data-criteria="5">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">05</div>
                <div class="criteria-title">Penilaian dan Pengendalian Produk</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 0/9 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>4.2.3</td>
                            <td><strong>Terdapat prosedur pengendalian dokumen taua daftar seluruh dokumen yang mencantumkan status dari setiap dokumen tersebut, dalam upaya mencegah penggunaan dokumen yang usang 5,1 Spesifikasi Pembelian Barang dan Jasa</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.1.1</td>
                            <td><strong>Terdapat prosedur yang terdokumentasi yang dapat menjamin bahwa spesifikasi teknik dan informasi lain yang relevan dengan K3 telah diperiksa sebelum keputusan untuk membeli.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.1.2</td>
                            <td><strong>Spesifikasi pembelian untuk setiap sarana produksi, zat kimia atau jasa harus dilengkapi spesifikasi yang sesuai dengan persyaratan peraturan perundang- undangan dan standar K3.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.1.3</td>
                            <td><strong>Konsultasi dengan tenaga kerja yang kompeten pada saat keputusan pembelian, dilakukan untuk menetapkan persyaratan K3 yang dicantumkan dalam spesifikasi pembelian dan diinformasikan kepada tenaga kerja yang menggunakannya.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.1.4</td>
                            <td><strong>Kebutuhan pelatihan, pasokan alat pelindung diri dan perubahan terhadap prosedur kerja harus dipertimbangkan sebelum pembelian dan penggunaannya.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.1.5</td>
                            <td><strong>Persyaratan K3 dievaluasi dan menjadi pertimbangan dalam seleksi pembelian. 5,2 Sistem Verifikasi Barang dan Jasa Yang Telah Dibeli</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.2.1</td>
                            <td><strong>Barang dan jasa yang dibeli diperiksa kesesuaiannya dengan spesifikasi pembelian. 5,3 Pengendalian Barang dan Jasa Yang Dipasok Pelanggan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.3.1</td>
                            <td><strong>Barang dan jasa yang dipasok pelanggan, sebelum digunakan terlebih dahulu diidentifikasi potensi bahaya dan dinilai risikonya dan catatan tersebut dipelihara untuk memeriksa kesesuaiannya. 5,4 Kemampuan Telusur Produk</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.4.1</td>
                            <td><strong>Semua produk yang digunakan dalam proses produksi dapat diidentifikasi di seluruh tahapan produksi dan instalasi, jika terdapat potensi masalah K3.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 6 -->
        <div class="criteria-card reveal" data-criteria="6">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">06</div>
                <div class="criteria-title">Keamanan Bekerja Berdasarkan SMK3</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 23/41 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>5.4.2</td>
                            <td><strong>Terdapat prosedur yang terdokumentasi untuk penelusuran produk yang telah terjual, jika terdapat potensi masalah K3 di dalam penggunaannya. 6,1 Sistem Kerja</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.1</td>
                            <td><strong>Petugas yang kompeten telah mengidentifikasi bahaya, menilai dan mengendalikan risiko yang timbul dari suatu proses kerja.</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.2 Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian Risiko (HIRARC) yang menjelaskan proses identifikasi bahaya dan pengendalian risiko oleh personel terkait.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.2</td>
                            <td><strong>Apabila upaya pengendalian risiko diperlukan, maka upaya tersebut ditetapkan melalui tingkat pengendalian.</strong></td>
                            <td>Terdapat pada BAB II Subbab 2.2 HIRARC yang menjelaskan penetapan tindakan pengendalian berdasarkan tingkat risiko yang ditemukan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.3</td>
                            <td><strong>Terdapat prosedur atau petunjuk kerja yang terdokumentasi untuk mengendalikan risiko yang teridentifikasi dan dibuat atas dasar masukan dari personil yang kompeten serta tenaga kerja yang terkait dan disahkan oleh orang yang berwenang di perusahaan.</strong></td>
                            <td>Terdapat pada BAB III SOP K3. khususnya Subbab 3.2 SOP Pengoperasian Mesin, 3.4 SOP LOTO, 3.5 SOP Penggunaan Pestisida, dan 3.6 SOP Tanggap Darurat.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.4</td>
                            <td><strong>Kepatuhan terhadap peraturan perundang- undangan, standar serta pedoman teknis yang relevan diperhatikan pada saat mengembangkan atau melakukan modifikasi atau petunjuk kerja.</strong></td>
                            <td>Terdapat pada BAB III SOP K3 yang disusun berdasarkan persyaratan dan ketentuan K3 yang berlaku di perusahaan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.5</td>
                            <td><strong>Terdapat sistem izin kerja untuk tugas berisiko tinggi.</strong></td>
                            <td>Terdapat pada BAB III SOP K3 yang disusun berdasarkan persyaratan dan ketentuan K3 yang berlaku di perusahaan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.6</td>
                            <td><strong>Alat pelindung diri disediakan sesuai kebutuhan dan digunakan secara benar serta selalu dipelihara dalam kondisi layak pakai.</strong></td>
                            <td>Terdapat pada BAB VI Pengelolaan APD dan beberapa SOP K3 yang mewajibkan penggunaan APD sesuai jenis pekerjaan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.7</td>
                            <td><strong>Alat pelindung diri yang digunakan dipastikan telah dinyatakan layak pakai sesuai dengan standar dan/atau peraturan perundang-undangan yang berlaku.</strong></td>
                            <td>Terdapat pada BAB VI Pengelolaan APD, yang menjelaskan penggunaan APD sesuai standar keselamatan kerja yang berlaku.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.1.8</td>
                            <td><strong>Upaya pengendalian risiko dievaluasi secara berkala apabila terjadi ketidaksesuaian atau perubahan pada proses kerja.</strong></td>
                            <td>Terdapat pada BAB IV Evaluasi dan Audit SMK3 serta BAB VII Monitoring dan Pengukuran Kinerja K3 yang memuat kegiatan evaluasi dan perbaikan berkelanjutan. 6,2 Pengawasan</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.2.1</td>
                            <td><strong>Dilakukan pengawasan untuk menjamin bahwa setiap pekerjaan dilaksanakan dengan aman dan mengikuti prosedur dan petunjuk kerja yang telah ditentukan.</strong></td>
                            <td>Terdapat pada BAB III SOP K3 dan BAB I Subbab 1.6 Tanggung Jawab K3, yang menjelaskan pengawasan pelaksanaan pekerjaan agar sesuai prosedur kerja yang telah ditetapkan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.2.2</td>
                            <td><strong>Setiap orang diawasi sesuai dengan tingkat kemampuan dan tingkat risiko tugas.</strong></td>
                            <td>Dibuktikan pada BAB I Subbab 1.6 mengenai Tanggung Jawab Supervisor K3 untuk mengawasi kepatuhan APD dan SOP di area spesifik masing-masing setiap hari.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.2.3</td>
                            <td><strong>Pengawas/penyelia ikut serta dalam identifikasi bahaya dan membuat upaya pengendalian.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.2.4</td>
                            <td><strong>Pengawas/penyelia diikutsertakan dalam melakukan penyelidikan dan pembuatan laporan terhadap terjadinya kecelakaan dan penyakit akibat kerja serta wajib menyerahkan laporan dan saran-saran kepada pengusaha atau pengurus.</strong></td>
                            <td>Dibuktikan pada BAB VI Subbab 6.3 tentang Investigasi Insiden yang menyebutkan bahwa investigasi dilakukan oleh tim yang terdiri dari petugas HSE, supervisor area terkait, dan kepala afdeling/pabrik.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.2.5</td>
                            <td><strong>Pengawas/penyelia ikut serta dalam proses konsultasi 6,3 Seleksi dan Penempatan Personil</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.3.1</td>
                            <td><strong>Persyaratan tugas tertentu termasuk persyaratan kesehatan diidentifikasi dan dipakai untuk menyeleksi dan menempatkan tenaga kerja.</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.3 terkait pelaksanaan Program K3 tahunan yang mencakup Medical Check-Up (MCU) rutin bagi karyawan sebagai pemantauan kondisi kesehatan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.3.2</td>
                            <td><strong>Penugasan pekerjaan harus berdasarkan kemampuan dan keterampilan serta kewenangan yang dimiliki. 6,4 Area Terbatas</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.4.1</td>
                            <td><strong>Pengusaha atau pengurus melakukan penilaian risiko lingkungan kerja untuk mengetahui daerah-daerah yang memerlukan pembatasan izin masuk.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.4.2</td>
                            <td><strong>Terdapat pengendalian atas daerah/tempat dengan pembatasan izin masuk.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.4.3</td>
                            <td><strong>Tersedianya fasilitas dan layanan di tempat kerja sesuai dengan standar dan pedoman teknis.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.4.4</td>
                            <td><strong>Rambu-rambu K3 harus dipasang sesuai dengan standar dan pedoman teknis. 6,5 Pemeliharaan, Perbaikan, dan Perubahan Sarana Produksi</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.5.1</td>
                            <td><strong>Penjadualan pemeriksaan dan pemeliharaan sarana produksi serta peralatan mencakup verifikasi alat-alat pengaman serta persyaratan yang ditetapkan oleh peraturan perundang- undangan, standar dan pedoman teknis yang relevan.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.3.2 tentang Monitoring Bulanan yang mencakup inspeksi dan pemeriksaan menyeluruh untuk kondisi mesin produksi serta pengaman kebakaran.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.2</td>
                            <td><strong>Semua catatan yang memuat data secara rinci dari kegiatan pemeriksaan, pemeliharaan, perbaikan dan perubahan yang dilakukan atas sarana dan peralatan produksi harus disimpan dan dipelihara.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.5.3</td>
                            <td><strong>Sarana dan peralatan produksi memiliki sertifikat yang masih berlaku sesuai dengan persyaratan peraturan perundang- undangan dan standar.</strong></td>
                            <td>Dibuktikan dengan adanya Sertifikat Kelayakan Alat (SIA) dan Surat Izin Operator (SIO) yang masih berlaku dari Kemnaker.</td>
                            <td><a href="../Assets/pdf/sertifikat_sia_sio.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.5.4</td>
                            <td><strong>Pemeriksaan, pemeliharaan, perawatan, perbaikan dan setiap perubahan harus dilakukan petugas yang kompeten dan berwenang.</strong></td>
                            <td>Dibuktikan pada BAB V Subbab 5.3 bahwa pekerjaan perbaikan/pemeliharaan ini dilakukan oleh tim Maintenance yang dipersiapkan melalui Pelatihan LOTO khusus.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.5</td>
                            <td><strong>Terdapat prosedur untuk menjamin bahwa sarana dan peralatan produksi dalam kondisi yang aman untuk dioperasikan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.6</td>
                            <td><strong>Terdapat prosedur untuk penandaan, lockout dan tagout untuk sarana dan peralatan produksi yang sedang diperbaiki.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.7</td>
                            <td><strong>Terdapat sistem untuk penandaan bagi peralatan yang sudah tidak aman lagi untuk digunakan atau sudah tidak digunakan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.5.8</td>
                            <td><strong>Apabila diperlukan dilakukan penerapan sistem penguncian pengoperasian (lock out system) untuk mencegah agar sarana produksi tidak dihidupkan sebelum saatnya.</strong></td>
                            <td>Dibuktikan pada BAB III Subbab 3.4 mengenai SOP Lock Out Tag Out (LOTO) yang digunakan dalam kegiatan pemeliharaan mesin untuk mengunci sarana mesin.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.9</td>
                            <td><strong>Terdapat prosedur yang dapat menjamin keselamatan dan kesehatan tenaga kerja atau orang lain yang berada didekat sarana dan peralatan produksi pada saat proses pemeriksaan, pemeliharaan, perbaikan dan perubahan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.5.10</td>
                            <td><strong>Terdapat penanggung jawab untuk menyetujui bahwa sarana dan peralatan produksi telah aman digunakan setelah proses pemeliharaan, perawatan, perbaikan atau perubahan. 6,6 Pelayanan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.6.1</td>
                            <td><strong>Apabila perusahaan dikontrak untuk menyediakan pelayanan yang tunduk pada standar dan peraturan perundang- undangan mengenai K3, maka perlu disusun prosedur untuk menjamin bahwa pelayanan memenuhi persyaratan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.6.2</td>
                            <td><strong>Apabila perusahaan diberi pelayanan melalui kontrak, dan pelayanan tunduk pada standar dan peraturan perundang- undangan K3, maka perlu disusun prosedur untuk menjamin bahwa pelayanan memenuhi persyaratan. 6,7 Kesiapan Untuk Menangani Keadaan Darurat</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.7.1</td>
                            <td><strong>Keadaan darurat yang potensial di dalam dan/atau di luar tempat kerja telah diidentifikasi dan prosedur keadaan darurat telah didokumentasikan dan diinformasikan agar diketahui oleh seluruh orang yang ada di tempat kerja.</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.6 SOP Tanggap Darurat, yang memuat identifikasi keadaan darurat serta prosedur penanganannya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.7.2</td>
                            <td><strong>Penyediaan alat/sarana dan prosedur keadaan darurat berdasarkan hasil identifikasi dan diuji serta ditinjau secara rutin oleh petugas yang berkompeten dan berwenang.</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.6 SOP Tanggap Darurat, yang menjelaskan penyediaan sarana keadaan darurat dan pelaksanaannya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.7.3</td>
                            <td><strong>Tenaga kerja mendapat instruksi dan pelatihan mengenai prosedur keadaan darurat yang sesuai dengan tingkat risiko.</strong></td>
                            <td>Terdapat pada BAB V Pelatihan K3 dan Subbab Pelatihan Tanggap Darurat, yan menjelaskan pemberian pelatihan kepada tenaga kerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.7.4</td>
                            <td><strong>Petugas penanganan keadaan darurat ditetapkan dan diberikan pelatihan khusus serta diinformasikan kepada seluruh orang yang ada di tempat kerja.</strong></td>
                            <td>Dibuktikan pada BAB V Subbab 5.3 dimana terdapat jadwal Pelatihan khusus berupa Emergency Drill yang diikuti oleh Tim Tanggap Darurat.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.7.5</td>
                            <td><strong>Petugas/tim tanggap darurat telah diinstruksikan dan dilatih mengenai langkah-langkah tanggap darurat</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.7.6</td>
                            <td><strong>Peralatan, dan sistem tanda bahaya keadaan darurat disediakan, diperiksa, diuji dan dipelihara secara berkala sesuai dengan peraturan perundang- undangan, standar dan pedoman teknis yang relevan.</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.3 yang mencantumkan inspeksi bulanan untuk hydrant, APAR, dan emergency equipment lainnya secara rutin.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.7.7</td>
                            <td><strong>Jenis, jumlah, penempatan dan kemudahan untuk mendapatkan alat keadaan darurat telah sesuai dengan peraturan perundang-undangan atau standar dan dinilai oleh petugas yang berkompeten dan berwenang. 6,8 Pertolongan Pertama Pada Kecelakaan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.8.1</td>
                            <td><strong>Perusahaan telah mengevaluasi alat P3K dan menjamin bahwa sistem P3K yang ada memenuhi peraturan perundang-undangan, standar dan pedoman teknis.</strong></td>
                            <td>Dibuktikan pada BAB I Subbab 1.3 tentang kelengkapan fasilitas standar P3K 4-tingkat dan BAB IV Subbab 4.2 terkait pelibatan fasilitas P3K dalam audit internal.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>6.8.2</td>
                            <td><strong>Petugas P3K telah dilatih dan ditunjuk sesuai dengan peraturan perundangan- undangan.</strong></td>
                            <td>Dibuktikan pada BAB V Subbab 5.5 terkait Pelatihan P3K yang menunjuk dan mempersiapkan petugas P3K internal menjadi kompeten dalam pertolongan. 6,9 Rencana dan Pemulihan Keadaan Darurat</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 7 -->
        <div class="criteria-card reveal" data-criteria="7">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">07</div>
                <div class="criteria-title">Standar Pemantauan</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 9/17 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>6.9.1</td>
                            <td><strong>Prosedur untuk pemulihan kondisi tenaga kerja maupun sarana dan peralatan produksi yang mengalami kerusakan telah ditetapkan dan dapat diterapkan sesegera mungkin setelah terjadinya kecelakaan dan penyakit akibat kerja. 7,1 Pemeriksaan Bahaya</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.1.1</td>
                            <td><strong>Pemeriksaan/inspeksi terhadap tempat kerja dan cara kerja dilaksanakan secara teratur.</strong></td>
                            <td>Terdapat pada BAB VII Monitoring dan Pengukuran Kinerja K3, yang menjelaskan pelaksanaan inspeksi dan pemeriksaan tempat kerja secara berkala.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.1.2</td>
                            <td><strong>Pemeriksaan/inspeksi dilaksanakan oleh petugas yang berkompeten dan berwenang yang telah memperoleh pelatihan mengenai identifikasi bahaya.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.2 dimana inspeksi/monitoring harian dilakukan oleh petugas HSE, mandor, dan pengawas yang berkompeten.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.1.3</td>
                            <td><strong>Pemeriksaan/inspeksi mencari masukan dari tenaga kerja yang melakukan tugas di tempat yang diperiksa.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.1.4</td>
                            <td><strong>Daftar periksa (check list) tempat kerja telah disusun untuk digunakan pada saat pemeriksaan/inspeksi.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.2 yang secara eksplisit menyatakan hasil observasi operasional lapangan dicatat menggunakan instrumen checklist inspeksi harian.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.1.5</td>
                            <td><strong>Laporan pemeriksaan/inspeksi berisi rekomendasi untuk tindakan perbaikan dan diajukan kepada pengurus dan P2K3 sesuai dengan kebutuhan.</strong></td>
                            <td>Dibuktikan pada BAB IV Subbab 4.2 terkait audit internal yang laporannya secara formal memuat akar temuan berserta rekomendasi langkah perbaikannya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.1.6</td>
                            <td><strong>Pengusaha atau pengurus telah menetapkan penanggung jawab untuk pelaksanaan tindakan perbaikan dari hasil laporan pemeriksaan/inspeksi.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.1.7</td>
                            <td><strong>Tindakan perbaikan dari hasil laporan pemeriksaan/inspeksi dipantau untuk menentukan efektifitasnya. 7,2 Pemantauan/Pengukuran Lingkungan Kerja</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.2.1</td>
                            <td><strong>Pemantauan/ pengukuran lingkungan kerja dilaksanakan secara teratur dan hasilnya didokumentasikan, dipelihara dan digunakan untuk penilaian dan pengendalian risiko.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.4 dimana program pengukuran lingkungan kerja dijalankan secara berkala, didokumentasikan pihak HSE, dan dijadikan acuan tindakan K3 lanjutan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.2.2</td>
                            <td><strong>Pemantauan/ pengukuran lingkungan kerja meliputi faktor fisik, kimia, biologi, ergonomi dan psikologi.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.4 yang merincikan pemantauan standar yang meliputi komponen kebisingan/getaran/pencahayaan/suhu (aspek fisik) dan Gas/Uap (aspek kimia).</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.2.3</td>
                            <td><strong>Pemantauan/ pengukuran lingkungan kerja dilakukan oleh petugas atau pihak yang berkompeten dan berwenang dari dalam dan/atau luar perusahaan. 7,3 Peralatan Pemeriksaan/Inspeksi, Pengukuran dan Pengujian</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.3.1</td>
                            <td><strong>Terdapat prosedur yang terdokumentasi mengenai identifikasi, kalibrasi, pemeliharaan dan penyimpanan untuk alat pemeriksaan, ukur dan uji mengenai K3.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.3.2</td>
                            <td><strong>Alat dipelihara dan dikalibrasi oleh petugas atau pihak yang berkompeten dan berwenang dari dalam dan/atau luar perusahaan.</strong></td>
                            <td>Dibuktikan dengan adanya Sertifikat Kalibrasi untuk seluruh alat ukur dan uji K3 dari lembaga kalibrasi eksternal (KAN). 7,4 Pemantauan Kesehatan Tenaga Kerja</td>
                            <td><a href="../Assets/pdf/sertifikat_kalibrasi.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.4.1</td>
                            <td><strong>Dilakukan pemantauan kesehatan tenaga kerja yang bekerja pada tempat kerja yang mengandung potensi bahaya tinggi sesuai dengan peraturan perundang-undangan.</strong></td>
                            <td>Dibuktikan pada BAB II Subbab 2.3 tentang realisasi agenda Medical Check-Up (MCU) secara terjadwal setiap tahun untuk mengawasi status kesehatan individu karyawan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.4.2</td>
                            <td><strong>Pengusaha atau pengurus telah melaksanakan identifikasi keadaan dimana pemeriksaan kesehatan tenaga kerja perlu dilakukan dan telah melaksanakan sistem untuk membantu pemeriksaan ini.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>7.4.3</td>
                            <td><strong>Pemeriksaan kesehatan tenaga kerja dilakukan oleh dokter pemeriksa yang ditunjuk sesuai peraturan perundang- undangan.</strong></td>
                            <td>Dibuktikan dengan Hasil Pemeriksaan Kesehatan (MCU) tahunan yang ditandatangani oleh Dokter Spesialis Okupasi bersertifikat Hiperkes.</td>
                            <td><a href="../Assets/pdf/hasil_mcu.html" target="_blank" class="btn-bukti" style="background:#0056b3;border-color:#004a99;"><i class="fas fa-external-link-alt"></i> Lihat Bukti External</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.4.4</td>
                            <td><strong>Perusahaan menyediakan pelayanan kesehatan kerja sesuai peraturan perundang-undangan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 8 -->
        <div class="criteria-card reveal" data-criteria="8">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">08</div>
                <div class="criteria-title">Pelaporan dan Perbaikan Kekurangan</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 4/9 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>7.4.5</td>
                            <td><strong>Catatan mengenai pemantauan kesehatan tenaga kerja dibuat sesuai dengan peraturan perundang-undangan. 8,1 Pelaporan Bahaya</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>8.1.1</td>
                            <td><strong>Terdapat prosedur pelaporan bahaya yang berhubungan dengan K3 dan prosedur ini diketahui oleh tenaga kerja.</strong></td>
                            <td>Terdapat pada BAB VII Subbab Pelaporan Bahaya dan Insiden K3, yang mengatur mekanisme pelaporan bahaya oleh tenaga kerja. 124 8,2 Pelaporan Kecelakaan 8.2.1 Terdapat prosedur terdokumentasi yang menjamin bahwa semua kecelakaan kerja, penyakit akibat kerja, kebakaran atau peledakan serta kejadian berbahaya lainnya di tempat kerja dicatat dan dilaporkan sesuai dengan peraturan perundang-undangan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>8.2.2</td>
                            <td><strong>Pelaporan kecelakaan dikomunikasikan sesuai dengan peraturan perundang-undangan. 8,3 Pemeriksaan dan pengkajian Kecelakaan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>8.3.1</td>
                            <td><strong>Tempat kerja/perusahaan mempunyai prosedur pemeriksaan dan pengkajian kecelakaan kerja dan penyakit akibat kerja.</strong></td>
                            <td>Terdapat pada BAB VII Subbab Investigasi Kecelakaan Kerja, yang menjelaskan prosedur pemeriksaan dan pengkajian kecelakaan kerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>8.3.2</td>
                            <td><strong>Pemeriksaan dan pengkajian kecelakaan kerja dilakukan oleh petugas atau Ahli K3 yang ditunjuk sesuai peraturan perundang-undangan atau pihak lain yang berkompeten dan berwenang.</strong></td>
                            <td>Dibuktikan pada BAB VI Subbab 6.3 tentang Investigasi Insiden yang secara formal dijalankan oleh tim yang dikoordinatori petugas HSE serta Manajer K3 sebagai Ahli K3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>8.3.3</td>
                            <td><strong>Laporan pemeriksaan dan pengkajian berisi tentang sebab dan akibat serta rekomendasi/saran dan jadwal waktu pelaksanaan usaha perbaikan.</strong></td>
                            <td>Dibuktikan pada BAB VI Subbab 6.3.5 bahwa keluaran hasil pelaporan investigasi resmi menyajikan hasil analisis akar penyebab dan poin rekomendasi perbaikan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>8.3.4</td>
                            <td><strong>Penanggung jawab untuk melaksanakan tindakan perbaikan atas laporan pemeriksaan dan pengkajian telah ditetapkan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>8.3.5</td>
                            <td><strong>Tindakan perbaikan diinformasikan kepada tenaga kerja yang bekerja di tempat terjadinya kecelakaan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>8.3.6</td>
                            <td><strong>Pelaksanaan tindakan perbaikan dipantau, didokumentasikan dan diinformasikan ke seluruh tenaga kerja. 8,4 Penanganan Masalah</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 9 -->
        <div class="criteria-card reveal" data-criteria="9">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">09</div>
                <div class="criteria-title">Pengelolaan Material dan Perpindahannya</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 5/12 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>8.4.1</td>
                            <td><strong>Terdapat prosedur untuk menangani masalah keselamatan dan kesehatan yang timbul dan sesuai dengan peraturan perundang- undangan yang berlaku.</strong></td>
                            <td>Terdapat pada BAB VII Subbab Tindakan Perbaikan dan Pencegahan, yang mengatur penanganan masalah K3 dan tindak lanjutnya. 9,1 Penanganan Secara Manual dan Mekanis</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.1.1</td>
                            <td><strong>Terdapat prosedur untuk mengidentifikasi potensi bahaya dan menilai risiko yang berhubungan dengan penanganan secara manual dan mekanis.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.1.2</td>
                            <td><strong>Identifikasi bahaya dan penilaian risiko dilaksanakan oleh petugas yang berkompeten dan berwenang.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.1.3</td>
                            <td><strong>Pengusaha atau pengurus menerapkan dan meninjau cara pengendalian risiko yang berhubungan dengan penanganan secara manual atau mekanis.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.1.4</td>
                            <td><strong>Terdapat prosedur untuk penanganan bahan meliputi metode pencegahan terhadap kerusakan, tumpahan dan/atau kebocoran. 9,2 Sistem Pengangkutan, Penyimpanan dan Pembuangan</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.2.1</td>
                            <td><strong>Terdapat prosedur yang menjamin bahwa bahan disimpan dan dipindahkan dengan cara yang aman sesuai dengan peraturan perundang -undangan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.2.2</td>
                            <td><strong>Terdapat prosedur yang menjelaskan persyaratan pengendalian bahan yang dapat rusak atau kadaluarsa.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>9.2.3</td>
                            <td><strong>Terdapat prosedur yang menjamin bahwa bahan dibuang dengan cara yang aman sesuai dengan peraturan perundang- undangan. 9,3 Pengendalian Bahan Kimia Berbahaya (BKB)</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>9.3.1</td>
                            <td><strong>Perusahaan telah mendokumentasikan dan menerapkan prosedur mengenai penyimpanan, penanganan dan pemindahan BKB sesuai dengan persyaratan peraturan perundang- undangan, standar dan pedoman teknis yang relevan.</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.5 SOP Penggunaan Pestisida/Bahan Kimia Berbahaya, yang mengatur penyimpanan, penanganan, dan penggunaan bahan kimia.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>9.3.2</td>
                            <td><strong>Terdapat Lembar Data Keselamatan BKB (Material Safety Data Sheets) meliputi keterangan mengenai keselamatan bahan sebagaimana diatur pada peraturan perundang- undangan dan dengan mudah dapat diperoleh.</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.5 SOP Penggunaan Pestisida/Bahan Kimia Berbahaya, yang menjelaskan identifikasi dan pelabelan bahan kimia berbahaya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>9.3.3</td>
                            <td><strong>Terdapat sistem untuk mengidentifikasi dan pemberian label secara jelas pada bahan kimia berbahaya.</strong></td>
                            <td>Terdapat pada BAB III Subbab 3.5 SOP Penggunaan Pestisida/Bahan Kimia Berbahaya, yang menjelaskan identifikasi dan pelabelan bahan kimia berbahaya.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>9.3.4</td>
                            <td><strong>Rambu peringatan bahaya terpasang sesuai dengan persyaratan peraturan perundang- undangan dan/atau standar yang relevan.</strong></td>
                            <td>Terdapat pada BAB VIII Komunikasi K3 dan pengaturan rambu-rambu keselamatan di area kerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 10 -->
        <div class="criteria-card reveal" data-criteria="10">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">10</div>
                <div class="criteria-title">Pengumpulan Dan Penggunaan Data</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 3/6 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>9.3.5</td>
                            <td><strong>Penanganan BKB dilakukan oleh petugas yang berkompeten dan berwenang.</strong></td>
                            <td>Dibuktikan pada BAB V Subbab 5.3 dengan adanya pengadaan Pelatihan Pestisida yang dibekalkan secara khusus kepada kalangan pekerja kebun. 10,1 Catatan K3</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>10.1.1</td>
                            <td><strong>Pengusaha atau pengurus telah mendokumentasikan dan menerapkan prosedur pelaksanaan identifikasi, pengumpulan, pengarsipan, pemeliharaan, penyimpanan dan penggantian catatan K3.</strong></td>
                            <td>Dibuktikan pada BAB VII Subbab 7.6.3 terkait pembuatan pelaporan Kinerja K3 secara kontinu yang mencakup pendokumentasian insiden serta statistik aktivitas K3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>10.1.2</td>
                            <td><strong>Peraturan perundang-undangan, standar dan pedoman teknis K3 yang relevan dipelihara pada tempat yang mudah didapat.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>10.1.3</td>
                            <td><strong>Terdapat prosedur yang menentukan persyaratan untuk menjaga kerahasiaan catatan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>10.1.4</td>
                            <td><strong>Catatan kompensasi kecelakaan dan rehabilitasi kesehatan tenaga kerja dipelihara. 10,2 Data dan Laporan K3</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>10.2.1</td>
                            <td><strong>Data K3 yang terbaru dikumpulkan dan dianalisa.</strong></td>
                            <td>Terdapat pada BAB VII Monitoring dan Pengukuran Kinerja K3, yang memuat pengumpulan dan analisis data kinerja K3.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 11 -->
        <div class="criteria-card reveal" data-criteria="11">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">11</div>
                <div class="criteria-title">Pemeriksaan SMK3</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 2/3 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>10.2.2</td>
                            <td><strong>Laporan rutin kinerja K3 dibuat dan disebarluaskan di dalam tempat kerja.</strong></td>
                            <td>Terdapat pada BAB VII Subbab Pelaporan Kinerja K3, yang menjelaskan pembuatan laporan rutin K3. 11,1 Audit Internal SMK3</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>11.1.1</td>
                            <td><strong>Audit internal SMK3 yang terjadwal dilaksanakan untuk memeriksa kesesuaian kegiatan perencanaan dan untuk menentukan efektifitas kegiatan tersebut.</strong></td>
                            <td>Terdapat pada BAB IV Evaluasi dan Audit SMK3, yang menjelaskan pelaksanaan audit internal secara berkala.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>11.1.2</td>
                            <td><strong>Audit internal SMK3 dilakukan oleh petugas yang independen, berkompeten dan berwenang.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KRITERIA 12 -->
        <div class="criteria-card reveal" data-criteria="12">
            <div class="criteria-header" onclick="toggleCriteria(this)">
                <div class="criteria-num">12</div>
                <div class="criteria-title">Pengembangan Keterampilan dan Kemampuan</div>
                <div class="criteria-status">
                    <span class="badge-status badge-sesuai"><i class="fas fa-check"></i> 6/15 Sesuai</span>
                </div>
                <div class="criteria-toggle"><i class="fas fa-chevron-down"></i></div>
            </div>
            <div class="criteria-body">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kriteria Audit SMK3</th>
                            <th>Keterangan</th>
                            <th style="width:130px">Bukti</th>
                            <th style="width:100px">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>11.1.3</td>
                            <td><strong>Laporan audit didistribusikan kepada pengusaha atau pengurus dan petugas lain yang berkepentingan dan dipantau untuk menjamin dilakukannya tindakan perbaikan.</strong></td>
                            <td>Dibuktikan pada BAB IV Subbab 4.2 terkait pelaporan Audit Internal yang hasil rekomendasinya wajib dioperasionalisasikan oleh departemen terkait dalam bentuk Corrective Action and Preventive Action (CAPA). 12,1 Strategi Pelatihan</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.1.1</td>
                            <td><strong>Analisis kebutuhan pelatihan K3 sesuai persyaratan peraturan perundang- undangan telah dilakukan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>12.1.2</td>
                            <td><strong>Rencana pelatihan K3 bagi semua tingkatan telah disusun.</strong></td>
                            <td>Terdapat pada BAB V Program Pelatihan K3, yang memuat rencana pelatihan bagi tenaga kerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>12.1.3</td>
                            <td><strong>Jenis pelatihan K3 yang dilakukan harus disesuaikan dengan kebutuhan untuk pengendalian potensi bahaya.</strong></td>
                            <td>Terdapat pada BAB V Program Pelatihan K3, dimana jenis pelatihan disesuaikan dengan potensi bahaya pekerjaan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.1.4</td>
                            <td><strong>Pelatihan dilakukan oleh orang atau badan yang berkompeten dan berwenang sesuai peraturan perundang-undangan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.1.5</td>
                            <td><strong>Terdapat fasilitas dan sumber daya memadai untuk pelaksanaan pelatihan yang efektif.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.1.6</td>
                            <td><strong>Pengusaha atau pengurus mendokumentasikan dan menyimpan catatan seluruh pelatihan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.1.7</td>
                            <td><strong>Program pelatihan ditinjau secara teratur untuk menjamin agar tetap relevan dan efektif. 12,2 Pelatihan Bagi Manajemen dan Penyelia</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.2.1</td>
                            <td><strong>Anggota manajemen eksekutif dan pengurus berperan serta dalam pelatihan yang mencakup penjelasan tentang kewajiban hukum dan prinsip-prinsip serta pelaksanaan K3.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.2.2</td>
                            <td><strong>Manajer dan pengawas/penyelia menerima pelatihan yang sesuai dengan peran dan tanggung jawab mereka. 12,3 Pelatihan Bagi Tenaga Kerja</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>12.3.1</td>
                            <td><strong>Pelatihan diberikan kepada semua tenaga kerja termasuk tenaga kerja baru dan yang dipindahkan agar mereka dapat melaksanakan tugasnya secara aman.</strong></td>
                            <td>Terdapat pada BAB V Subbab Safety Induction dan Pelatihan K3, yang menjelaskan pelatihan bagi pekerja baru maupun pekerja yang dipindahkan.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>12.3.2</td>
                            <td><strong>Pelatihan diberikan kepada tenaga kerja apabila di tempat kerjanya terjadi perubahan sarana produksi atau proses.</strong></td>
                            <td>Dibuktikan pada BAB VI Subbab 6.4 tentang penyediaan langkah pelatihan ulang pasca insiden serta melalui penyampaian reguler di Toolbox Meeting saat timbul perubahan kerja.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.3.3</td>
                            <td><strong>Pengusaha atau pengurus memberikan pelatihan penyegaran kepada semua tenaga kerja. 12,4 Pelatihan Pengenalan dan Pelatihan Untuk Pengunjung dan Kontraktor</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                        <tr>
                            <td>12.4.1</td>
                            <td><strong>Terdapat prosedur yang menetapkan persyaratan untuk memberikan taklimat (briefing) kepada pengunjung dan mitra kerja guna menjamin K3.</strong></td>
                            <td>Terdapat pada BAB VIII Subbab 8.1 Safety Induction dan Subbab 8.6 Komunikasi K3 dengan Pihak Eksternal, yang mengatur briefing bagi pengunjung dan kontraktor.</td>
                            <td><a href="../Assets/pdf/lampiran_hasil_Audit.pdf" target="_blank" class="btn-bukti"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                            <td><span class="badge-status badge-sesuai"><i class="fas fa-check"></i> Sesuai</span></td>
                        </tr>
                        <tr style="background: rgba(243,114,44,.04);">
                            <td>12.5.1</td>
                            <td><strong>Perusahaan mempunyai sistemyang menjamin kepatuhan terhadap persyaratan lisensi atau kualifikasi sesuai dengan peraturan perundangan untuk melaksanakan tugas khusus, melaksanakan pekerjaan atau mengoperasikan peralatan.</strong></td>
                            <td style="color:var(--muted)">Belum ada bukti / Tidak tercakup dalam hasil audit</td>
                            <td>—</td>
                            <td><span class="badge-status badge-minor"><i class="fas fa-times"></i> Tidak Sesuai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ TEMUAN ══════════════ -->
<section id="temuan">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="section-label">Temuan & Observasi</p>
            <h2 class="section-heading">Daftar <span class="hl">Temuan</span></h2>
        </div>
        <div class="row g-4 justify-content-center text-center">
            <div class="col-lg-8 reveal">
                <div style="background: rgba(255,255,255,.06); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 40px; color: #fff;">
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--green-lite); margin-bottom: 20px;"></i>
                    <h3 style="font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing: 1.5px;">Tidak Ada Temuan (Zero Findings)</h3>
                    <p style="color: rgba(255,255,255,.7); font-size: .95rem; line-height: 1.7; max-width: 500px; margin: 0 auto;">Berdasarkan hasil audit SMK3 PP No. 50 Tahun 2012, seluruh kriteria yang dievaluasi telah memenuhi standar. Tidak ditemukan Observasi, Minor NC, maupun Mayor NC.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ KESIMPULAN ══════════════ -->
<section id="kesimpulan">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <p class="section-label">Kesimpulan</p>
            <h2 class="section-heading">Kesimpulan & <span class="hl">Rekomendasi</span></h2>
        </div>

        <div class="conclusion-card reveal">
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div style="background:var(--cream);border-radius:12px;padding:20px">
                        <div style="font-size:.7rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:6px">Tingkat Pencapaian</div>
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:var(--forest);line-height:1">53.0%</div>
                        <div style="font-size:.82rem;color:var(--muted)">88 dari 166 elemen sesuai</div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div style="background:var(--forest);border-radius:12px;padding:20px">
                        <div style="font-size:.7rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:6px">Kategori Perusahaan</div>
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:var(--red);line-height:1">KURANG</div>
                        <div style="font-size:.82rem;color:rgba(255,255,255,.55)">PP 50/2012 — 0-59% = Kurang</div>
                    </div>
                </div>
            </div>

            <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.1rem;color:var(--forest);margin-bottom:16px">Rekomendasi Auditor</h3>
            <ul class="recommendation-list">
                <li>
                    <div class="rec-num">1</div>
                    <div>Prioritaskan penutupan temuan minor (NC-001 s/d NC-004) sesuai target waktu yang telah ditetapkan.</div>
                </li>
                <li>
                    <div class="rec-num">2</div>
                    <div>Tindak lanjuti observasi (OB-001, OB-002) untuk peningkatan berkelanjutan sistem manajemen K3.</div>
                </li>
                <li>
                    <div class="rec-num">3</div>
                    <div>Pertahankan dan tingkatkan budaya K3 yang sudah berjalan baik di seluruh lini operasional.</div>
                </li>
                <li>
                    <div class="rec-num">4</div>
                    <div>Persiapkan sertifikasi ISO 45001:2018 sesuai sasaran Q4 2025 yang telah ditetapkan.</div>
                </li>
                <li>
                    <div class="rec-num">5</div>
                    <div>Tingkatkan sistem reminder otomatis untuk masa berlaku sertifikasi dan dokumen agar tidak terjadi kadaluarsa.</div>
                </li>
            </ul>

            <div class="sign-section">
                <div class="sign-box">
                    <div class="sign-label">Disetujui oleh</div>
                    <div class="sign-name">Ir. Nadine Jullietta (kelompok 2), M.K3</div>
                    <div class="sign-title">Auditor Utama</div>
                    <div class="sign-cert">Sertifikat No. AK3-2019-0456</div>
                    <div style="font-size:.75rem;color:var(--muted);margin-top:4px">04 Juni 2026</div>
                </div>
                <div class="sign-box">
                    <div class="sign-label">Mengetahui</div>
                    <div class="sign-name">Yola Nur Aida, Anandya Almas Febyantoro</div>
                    <div class="sign-title">Auditi</div>
                    <div class="sign-cert">PT. SAWIT NUSANTARA LESTARI</div>
                </div>
            </div>

            <div style="text-align:center;margin-top:32px;padding-top:24px;border-top:1px solid var(--border)">
                <div style="font-size:.75rem;color:var(--muted)">Audit berikutnya dijadwalkan: <strong>Desember 2026</strong></div>
            </div>
        </div>
    </div>
</section>

<?php include '../Include/footer.php'; ?>

<!-- Back to top -->
<button id="back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle criteria accordion
    function toggleCriteria(header) {
        const body = header.nextElementSibling;
        const toggle = header.querySelector('.criteria-toggle i');
        const isOpen = body.classList.contains('show');

        // Close all others
        document.querySelectorAll('.criteria-body.show').forEach(b => {
            b.classList.remove('show');
            b.previousElementSibling.classList.remove('active-header');
            b.previousElementSibling.querySelector('.criteria-toggle i').style.transform = '';
        });

        if (!isOpen) {
            body.classList.add('show');
            header.classList.add('active-header');
            toggle.style.transform = 'rotate(180deg)';
        }
    }

    // Achievement ring animation
    function animateRing() {
        const circle = document.getElementById('ring-circle');
        const percentEl = document.getElementById('ring-percent');
        if (!circle || !percentEl) return;

        const target = 53.0;
        const circumference = 2 * Math.PI * 100;
        const offset = circumference - (target / 100) * circumference;

        circle.style.strokeDashoffset = offset;

        let current = 0;
        const interval = setInterval(() => {
            current += 1;
            if (current > target) {
                current = target;
                clearInterval(interval);
            }
            percentEl.textContent = current.toFixed(1) + '%';
        }, 20);
    }

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => {
                    e.target.classList.add('visible');
                    // Trigger ring animation when pencapaian section is visible
                    if (e.target.closest('#pencapaian') || e.target.querySelector('#achievement-ring')) {
                        animateRing();
                    }
                }, i * 80);
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    reveals.forEach(el => observer.observe(el));

    // Back to top
    const btn = document.getElementById('back-top');
    window.addEventListener('scroll', () => {
        btn.classList.toggle('show', window.scrollY > 400);
    });

    // Highlight nav link
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href === 'audit.html') {
            link.classList.add('active');
        }
    });
</script>
<script src="../Assets/js/script.js"></script>
</body>
</html>
