<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Use — PUP LAFS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #7B0D1E;
            --maroon-light: #a01328;
            --gold: #C9A84C;
            --cream: #fdf8f2;
            --text: #1a1a2e;
            --muted: #6b7280;
            --border: #e5e7eb;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── HEADER ── */
        .site-header {
            background: var(--maroon);
            padding: 0 2.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid var(--gold);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .header-brand img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .header-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #fff;
            letter-spacing: 0.04em;
        }

        .header-brand-name span { color: var(--gold); margin: 0 4px; }

        .header-back {
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            transition: color 0.15s;
        }

        .header-back:hover { color: #fff; }

        /* ── HERO BAND ── */
        .doc-hero {
            background: linear-gradient(135deg, var(--maroon) 0%, #5a0916 100%);
            padding: 3.5rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .doc-hero::before {
            content: "";
            position: absolute;
            top: -60px; right: -60px;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,0.05);
        }

        .doc-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 5px 16px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--gold);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .doc-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #fff;
            margin-bottom: 0.75rem;
        }

        .gold-rule {
            width: 48px;
            height: 3px;
            background: var(--gold);
            border-radius: 2px;
            margin: 0 auto 1rem;
        }

        .doc-hero-meta {
            font-size: 13.5px;
            color: rgba(255,255,255,0.6);
        }

        /* ── LAYOUT ── */
        .doc-layout {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 2.5rem;
            padding: 3rem 2rem;
            align-items: start;
        }

        /* ── SIDEBAR TOC ── */
        .toc {
            background: #fff;
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 1.5rem;
            position: sticky;
            top: 80px;
        }

        .toc-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
            margin-bottom: 1rem;
        }

        .toc ol {
            list-style: none;
            counter-reset: toc;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .toc ol li { counter-increment: toc; }

        .toc ol li a {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            text-decoration: none;
            font-size: 13px;
            color: var(--muted);
            padding: 5px 8px;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
            line-height: 1.4;
        }

        .toc ol li a::before {
            content: counter(toc, decimal-leading-zero);
            font-size: 11px;
            font-weight: 700;
            color: var(--gold);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .toc ol li a:hover {
            background: #fff5f5;
            color: var(--maroon);
        }

        /* ── DOCUMENT BODY ── */
        .doc-body {
            background: #fff;
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 2.5rem 3rem;
        }

        .doc-intro {
            font-size: 15px;
            color: var(--muted);
            line-height: 1.8;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
        }

        .doc-section {
            margin-bottom: 2.5rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid #f0ece6;
        }

        .doc-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
        }

        .section-num {
            width: 32px;
            height: 32px;
            background: var(--maroon);
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--text);
        }

        .doc-section p {
            font-size: 14.5px;
            line-height: 1.85;
            color: #444;
            margin-bottom: 0.85rem;
        }

        .doc-section p:last-child { margin-bottom: 0; }

        .doc-section ul {
            list-style: none;
            margin: 0.75rem 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .doc-section ul li {
            font-size: 14.5px;
            color: #444;
            line-height: 1.7;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .doc-section ul li::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
            margin-top: 8px;
        }

        .highlight-box {
            background: #fff9ef;
            border: 1px solid #f0d9a0;
            border-left: 4px solid var(--gold);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            font-size: 14px;
            color: #7a5c00;
            line-height: 1.7;
            margin: 1rem 0;
        }

        /* ── FOOTER ── */
        .doc-footer {
            background: #2c1a1a;
            padding: 1.5rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 4rem;
        }

        .doc-footer-text { font-size: 13px; color: #a08070; }
        .doc-footer-links { display: flex; gap: 1.5rem; }
        .doc-footer-links a {
            font-size: 13px;
            color: #a08070;
            text-decoration: none;
        }
        .doc-footer-links a:hover { color: var(--gold); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .doc-layout { grid-template-columns: 1fr; }
            .toc { position: static; }
            .doc-body { padding: 1.75rem; }
            .doc-hero h1 { font-size: 26px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <a href="index.php" class="header-brand">
        <img src="images/logo.png" alt="PUP Logo">
        <span class="header-brand-name">PUP <span>—</span> LAFS</span>
    </a>
    <a href="signup.php" class="header-back">← Back to Sign Up</a>
</header>

<!-- HERO -->
<div class="doc-hero">
    <div class="doc-hero-badge"> Legal Document</div>
    <h1>Terms of Use</h1>
    <div class="gold-rule"></div>
</div>

<!-- DOCUMENT LAYOUT -->
<div class="doc-layout">

    <!-- SIDEBAR TOC -->
    <aside class="toc">
        <p class="toc-title">Contents</p>
        <ol>
            <li><a href="#s1">Acceptance of Terms</a></li>
            <li><a href="#s2">Eligibility</a></li>
            <li><a href="#s3">User Accounts</a></li>
            <li><a href="#s4">Permitted Use</a></li>
            <li><a href="#s5">Prohibited Conduct</a></li>
            <li><a href="#s6">Intellectual Property</a></li>
            <li><a href="#s7">Disclaimers</a></li>
            <li><a href="#s8">Limitation of Liability</a></li>
            <li><a href="#s9">Termination</a></li>
            <li><a href="#s10">Contact Information</a></li>
        </ol>
    </aside>

    <!-- BODY -->
    <main class="doc-body">

        <p class="doc-intro">
            Welcome to the <strong>PUP Lost and Found System (LAFS)</strong>, an official digital platform operated by the
            Polytechnic University of the Philippines. By creating an account or using this system, you agree to be bound
            by these Terms of Use. Please read them carefully before proceeding.
        </p>

        <div class="doc-section" id="s1">
            <div class="section-header">
                <div class="section-num">01</div>
                <h2 class="section-title">Acceptance of Terms</h2>
            </div>
            <p>By accessing or using the PUP LAFS platform — whether through registration, browsing, or any other interaction — you acknowledge that you have read, understood, and agree to be legally bound by these Terms of Use and all applicable laws and regulations of the Republic of the Philippines.</p>
            <p>If you do not agree with any part of these terms, you must not use this system. Continued use of the platform after any modification to these terms constitutes acceptance of the revised terms.</p>
        </div>

        <div class="doc-section" id="s2">
            <div class="section-header">
                <div class="section-num">02</div>
                <h2 class="section-title">Eligibility</h2>
            </div>
            <p>This system is exclusively available to the following authorized users:</p>
            <ul>
                <li>Currently enrolled students of the Polytechnic University of the Philippines with a valid student number</li>
                <li>Faculty, staff, and personnel of PUP who are authorized by the university administration</li>
                <li>System administrators designated by the PUP library or relevant department</li>
            </ul>
            <div class="highlight-box">
                ⚠️ Use of this system by unauthorized individuals — including former students who are no longer enrolled — is strictly prohibited and may be subject to disciplinary or legal action.
            </div>
        </div>

        <div class="doc-section" id="s3">
            <div class="section-header">
                <div class="section-num">03</div>
                <h2 class="section-title">User Accounts</h2>
            </div>
            <p>You are responsible for maintaining the confidentiality of your account credentials, including your student number and password. You agree to:</p>
            <ul>
                <li>Provide accurate, current, and complete information during registration</li>
                <li>Keep your login credentials secure and not share them with any other person</li>
                <li>Immediately notify the system administrator if you suspect unauthorized access to your account</li>
                <li>Accept responsibility for all activities that occur under your account</li>
            </ul>
            <p>PUP LAFS reserves the right to suspend or terminate accounts that are found to contain false information or are used in violation of these terms.</p>
        </div>

        <div class="doc-section" id="s4">
            <div class="section-header">
                <div class="section-num">04</div>
                <h2 class="section-title">Permitted Use</h2>
            </div>
            <p>You may use PUP LAFS solely for its intended purpose, which includes:</p>
            <ul>
                <li>Reporting items you have lost within PUP premises</li>
                <li>Browsing the gallery of found items submitted by university personnel</li>
                <li>Claiming items that belong to you through the proper verification process</li>
                <li>Receiving notifications relevant to your lost or found item reports</li>
            </ul>
        </div>

        <div class="doc-section" id="s5">
            <div class="section-header">
                <div class="section-num">05</div>
                <h2 class="section-title">Prohibited Conduct</h2>
            </div>
            <p>The following actions are strictly prohibited and may result in account suspension or referral to the university's Student Discipline Office:</p>
            <ul>
                <li>Submitting false, misleading, or fraudulent lost or found item reports</li>
                <li>Claiming items that do not belong to you</li>
                <li>Attempting to access another user's account or personal information</li>
                <li>Uploading offensive, inappropriate, or copyrighted content</li>
                <li>Using the platform for any commercial, political, or non-university purpose</li>
                <li>Attempting to interfere with, disrupt, or exploit the system's infrastructure</li>
                <li>Scraping, copying, or redistributing any data from this platform</li>
            </ul>
        </div>

        <div class="doc-section" id="s6">
            <div class="section-header">
                <div class="section-num">06</div>
                <h2 class="section-title">Intellectual Property</h2>
            </div>
            <p>All content on this platform — including the system design, logos, text, graphics, and software — is the intellectual property of the Polytechnic University of the Philippines and its authorized developers. You may not reproduce, distribute, or create derivative works from any part of this platform without prior written consent from the university.</p>
        </div>

        <div class="doc-section" id="s7">
            <div class="section-header">
                <div class="section-num">07</div>
                <h2 class="section-title">Disclaimers</h2>
            </div>
            <p>PUP LAFS is provided on an "as-is" and "as-available" basis. The university does not guarantee that:</p>
            <ul>
                <li>The system will be uninterrupted, error-free, or completely secure</li>
                <li>All reported lost items will be recovered or returned</li>
                <li>Item descriptions or images submitted by users are accurate or complete</li>
            </ul>
            <p>The university shall not be held liable for any loss or damage arising from reliance on information provided through this platform.</p>
        </div>

        <div class="doc-section" id="s8">
            <div class="section-header">
                <div class="section-num">08</div>
                <h2 class="section-title">Limitation of Liability</h2>
            </div>
            <p>To the fullest extent permitted by Philippine law, the Polytechnic University of the Philippines and its administrators, faculty, staff, and developers shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of, or inability to use, the PUP LAFS platform — including but not limited to loss of data, property, or personal belongings.</p>
        </div>

        <div class="doc-section" id="s9">
            <div class="section-header">
                <div class="section-num">09</div>
                <h2 class="section-title">Termination</h2>
            </div>
            <p>The university reserves the right to suspend or permanently terminate your access to PUP LAFS at any time and for any reason, with or without prior notice, including but not limited to violations of these Terms of Use or university policies. Upon termination, your right to use the platform ceases immediately.</p>
        </div>

        <div class="doc-section" id="s10">
            <div class="section-header">
                <div class="section-num">10</div>
                <h2 class="section-title">Contact Information</h2>
            </div>
            <p>For questions, concerns, or clarifications regarding these Terms of Use, please contact:</p>
            <ul>
                <li><strong>PUP - Mariveles Office of Student Affairs and Services</strong> — Malaya Mariveles, Bataan</li>
                <li>Office Hours: Monday – Saturday, 8:00 AM – 5:00 PM</li>
            </ul>
            <div class="highlight-box">
                These Terms of Use are governed by the laws of the Republic of the Philippines. By using PUP LAFS, you consent to the exclusive jurisdiction of Philippine courts for any dispute arising out of or related to your use of this platform.
            </div>
        </div>

    </main>
</div>

<!-- FOOTER -->
<footer class="doc-footer">
    <span class="doc-footer-text">© <?php echo date('Y'); ?> Polytechnic University of the Philippines · PUP LAFS</span>
    <div class="doc-footer-links">
        <a href="terms.php">Terms of Use</a>
        <a href="privacy.php">Privacy Policy</a>
        <a href="signup.php">Sign Up</a>
        <a href="index.php">Login</a>
    </div>
</footer>

</body>
</html>