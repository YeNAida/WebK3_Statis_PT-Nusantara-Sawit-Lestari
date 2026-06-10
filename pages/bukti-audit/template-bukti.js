// This file provides a shared styling template for all evidence documents
// It's loaded by each evidence HTML file

function applyDocumentStyle() {
    const style = document.createElement('style');
    style.textContent = `
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f2f5;
            padding: 40px 20px;
            color: #1a1a1a;
        }
        
        .doc-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .doc-header {
            background: linear-gradient(135deg, #0d2b1e 0%, #1b4332 100%);
            color: #fff;
            padding: 32px 40px;
            position: relative;
            overflow: hidden;
        }
        
        .doc-header::after {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(249,194,46,0.1);
        }
        
        .doc-badge {
            display: inline-block;
            background: rgba(249,194,46,0.2);
            border: 1px solid rgba(249,194,46,0.4);
            color: #f9c22e;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 50px;
            margin-bottom: 16px;
        }
        
        .doc-title {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        
        .doc-subtitle {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
        }
        
        .doc-body {
            padding: 32px 40px;
        }
        
        .doc-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }
        
        .doc-info-item {
            background: #faf7f2;
            border-radius: 10px;
            padding: 14px 18px;
        }
        
        .doc-info-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }
        
        .doc-info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: #0d2b1e;
        }
        
        .doc-section {
            margin-bottom: 24px;
        }
        
        .doc-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1b4332;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f9c22e;
            display: inline-block;
        }
        
        .doc-content {
            font-size: 0.88rem;
            line-height: 1.8;
            color: #444;
        }
        
        .doc-content p {
            margin-bottom: 12px;
        }
        
        .doc-table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            font-size: 0.82rem;
        }
        
        .doc-table thead th {
            background: #0d2b1e;
            color: #fff;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.72rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        .doc-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        
        .doc-table tbody tr:hover {
            background: #faf7f2;
        }
        
        .doc-stamp {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px solid #eee;
        }
        
        .stamp-box {
            text-align: center;
            flex: 1;
        }
        
        .stamp-sign {
            font-family: 'Georgia', serif;
            font-size: 1.3rem;
            font-style: italic;
            color: #1b4332;
            margin-bottom: 4px;
        }
        
        .stamp-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0d2b1e;
        }
        
        .stamp-title {
            font-size: 0.72rem;
            color: #6b7280;
        }
        
        .doc-watermark {
            text-align: center;
            padding: 16px;
            background: #faf7f2;
            font-size: 0.7rem;
            color: #9ca3af;
            letter-spacing: 1px;
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f9c22e;
            color: #0d2b1e;
            font-weight: 700;
            font-size: 0.82rem;
            padding: 10px 22px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.25s;
            margin-bottom: 20px;
        }
        
        .btn-back:hover {
            background: #ffd156;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(249,194,46,0.3);
            color: #0d2b1e;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .status-valid {
            background: rgba(34,197,94,0.1);
            color: #16a34a;
        }
        
        .status-expired {
            background: rgba(239,68,68,0.1);
            color: #dc2626;
        }
        
        .status-active {
            background: rgba(59,130,246,0.1);
            color: #2563eb;
        }
        
        @media (max-width: 600px) {
            body { padding: 16px 10px; }
            .doc-header, .doc-body { padding: 24px 20px; }
            .doc-info-grid { grid-template-columns: 1fr; }
        }
    `;
    document.head.appendChild(style);
}

document.addEventListener('DOMContentLoaded', applyDocumentStyle);
