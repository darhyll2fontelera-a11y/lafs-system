<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy — PUP LAFS</title>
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

        /* ── HERO BAND (blue-toned for visual distinction from Terms) ── */
        .doc-hero {
            background: linear-gradient(135deg, #1a3a5c 0%, #0f2440 100%);
            padding: 3.5rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .doc-hero::before {
            content: "";
            position: absolute;
            top: -60px; left: -60px;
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
            color: #1a3a5c;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .toc ol li a:hover {
            background: #eef4fb;
            color: #1a3a5c;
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
            background: #1a3a5c;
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
            background: #1a3a5c;
            flex-shrink: 0;
            margin-top: 8px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin: 1rem 0;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .data-table thead {
            background: #1a3a5c;
            color: #fff;
        }

        .data-table th {
            padding: 10px 14px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .data-table td {
            padding: 10px 14px;
            color: #444;
            border-bottom: 1px solid #f0ece6;
            line-height: 1.6;
            vertical-align: top;
        }

        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:nth-child(even) td { background: #fafaf8; }

        .highlight-box {
            background: #eef4fb;
            border: 1px solid #b3cfe8;
            border-left: 4px solid #1a3a5c;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            font-size: 14px;
            color: #1a3a5c;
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
            .data-table { font-size: 13px; }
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
    <h1>Privacy Policy</h1>
    <div class="gold-rule"></div>
</div>

<!-- DOCUMENT LAYOUT -->
<div class="doc-layout">

    <!-- SIDEBAR TOC -->
    <aside class="toc">
        <p class="toc-title">Contents</p>
        <ol>
            <li><a href="#s1">Overview</a></li>
            <li><a href="#s2">Information We Collect</a></li>
            <li><a href="#s3">How We Use Your Data</a></li>
            <li><a href="#s4">Data Sharing</a></li>
            <li><a href="#s5">Data Retention</a></li>
            <li><a href="#s6">Your Rights</a></li>
            <li><a href="#s7">Cookies & Sessions</a></li>
            <li><a href="#s8">Security Measures</a></li>
            <li><a href="#s9">Children's Privacy</a></li>
            <li><a href="#s10">Contact Us</a></li>
        </ol>
    </aside>

    <!-- BODY -->
    <main class="doc-body">

        <p class="doc-intro">
            The Polytechnic University of the Philippines is committed to protecting the privacy and personal information
            of all users of the <strong>PUP Lost and Found System (LAFS)</strong>. This Privacy Policy explains what data
            we collect, how it is used, and the rights you have over your information — in accordance with the
            <strong>Data Privacy Act of 2012 (Republic Act No. 10173)</strong> and its implementing rules.
        </p>

        <div class="doc-section" id="s1">
            <div class="section-header">
                <div class="section-num">01</div>
                <h2 class="section-title">Overview</h2>
            </div>
            <p>PUP LAFS is an internal university system designed to assist students and personnel in recovering lost belongings within PUP premises. As your personal controller, the Polytechnic University of the Philippines collects and processes your personal data only to the extent necessary to provide this service and to fulfill its obligations as an educational institution.</p>
            <div class="highlight-box">
                🔒 Your data is never sold, rented, or shared with third parties for commercial purposes.
            </div>
        </div>

        <div class="doc-section" id="s2">
            <div class="section-header">
                <div class="section-num">02</div>
                <h2 class="section-title">Information We Collect</h2>
            </div>
            <p>When you register and use PUP LAFS, we collect the following categories of information:</p>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Data Type</th>
                        <th>Examples</th>
                        <th>Purpose</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Identity Data</strong></td>
                        <td>Full name, student number</td>
                        <td>Account creation and verification</td>
                    </tr>
                    <tr>
                        <td><strong>Contact Data</strong></td>
                        <td>Email address</td>
                        <td>Notifications and password recovery</td>
                    </tr>
                    <tr>
                        <td><strong>Authentication Data</strong></td>
                        <td>Hashed password, reset tokens</td>
                        <td>Secure login and account recovery</td>
                    </tr>
                    <tr>
                        <td><strong>Usage Data</strong></td>
                        <td>Item reports, claims, notifications</td>
                        <td>System functionality and history</td>
                    </tr>
                    <tr>
                        <td><strong>Uploaded Content</strong></td>
                        <td>Item photos</td>
                        <td>Item identification in the gallery</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="doc-section" id="s3">
            <div class="section-header">
                <div class="section-num">03</div>
                <h2 class="section-title">How We Use Your Data</h2>
            </div>
            <p>We process your personal information only for legitimate, specified, and explicit purposes, including:</p>
            <ul>
                <li>Creating and managing your PUP LAFS user account</li>
                <li>Authenticating your identity when you log in</li>
                <li>Sending email notifications related to your lost or found item reports</li>
                <li>Facilitating the password recovery process through secure reset tokens</li>
                <li>Displaying your reports and claim history within the system</li>
                <li>Generating anonymized usage statistics to improve the platform</li>
            </ul>
        </div>

        <div class="doc-section" id="s4">
            <div class="section-header">
                <div class="section-num">04</div>
                <h2 class="section-title">Data Sharing</h2>
            </div>
            <p>Your personal information is not shared with external parties except in the following circumstances:</p>
            <ul>
                <li><strong>University Administration</strong> — when required to resolve disputes, investigate policy violations, or comply with disciplinary proceedings</li>
                <li><strong>Legal Compliance</strong> — when required by Philippine law, court order, or governmental authority</li>
                <li><strong>System Maintenance</strong> — authorized technical staff who assist in maintaining and securing the platform, subject to confidentiality obligations</li>
            </ul>
            <p>In all cases, data sharing is limited to what is strictly necessary and is conducted in accordance with RA 10173.</p>
        </div>

        <div class="doc-section" id="s5">
            <div class="section-header">
                <div class="section-num">05</div>
                <h2 class="section-title">Data Retention</h2>
            </div>
            <p>We retain your personal data only for as long as necessary to fulfill the purposes outlined in this policy:</p>
            <ul>
                <li>Active student accounts are retained for the duration of your enrollment at PUP</li>
                <li>Inactive accounts may be archived or deleted after one academic year of inactivity</li>
                <li>Item records and notifications are retained for one academic year after resolution</li>
                <li>Expired password reset tokens are automatically cleared from the system</li>
            </ul>
            <p>Upon account deletion, your personal data is permanently removed from our active database. Anonymized usage logs may be retained for system audit purposes.</p>
        </div>

        <div class="doc-section" id="s6">
            <div class="section-header">
                <div class="section-num">06</div>
                <h2 class="section-title">Your Rights</h2>
            </div>
            <p>Under the Data Privacy Act of 2012, you have the following rights with respect to your personal data:</p>
            <ul>
                <li><strong>Right to be informed</strong> — to know how your data is collected and processed</li>
                <li><strong>Right to access</strong> — to request a copy of your personal data we hold</li>
                <li><strong>Right to rectification</strong> — to correct inaccurate or incomplete data</li>
                <li><strong>Right to erasure</strong> — to request deletion of your data, subject to legal retention requirements</li>
                <li><strong>Right to object</strong> — to object to processing of your data under certain conditions</li>
                <li><strong>Right to data portability</strong> — to receive your data in a structured, commonly used format</li>
            </ul>
            <p>To exercise any of these rights, please contact the PUP Data Protection Officer using the information in Section 10.</p>
        </div>

        <div class="doc-section" id="s7">
            <div class="section-header">
                <div class="section-num">07</div>
                <h2 class="section-title">Cookies &amp; Sessions</h2>
            </div>
            <p>PUP LAFS uses PHP session cookies to maintain your login state across pages. These cookies are:</p>
            <ul>
                <li>Session-based — they expire automatically when you close your browser</li>
                <li>Essential — required for the system to function; they cannot be disabled</li>
                <li>Non-tracking — we do not use advertising or third-party analytics cookies</li>
            </ul>
            <p>No personal data is stored in browser cookies. Session data is handled server-side and is cleared upon logout.</p>
        </div>

        <div class="doc-section" id="s8">
            <div class="section-header">
                <div class="section-num">08</div>
                <h2 class="section-title">Security Measures</h2>
            </div>
            <p>We implement appropriate technical and organizational measures to protect your personal data, including:</p>
            <ul>
                <li>Passwords are hashed using PHP's <code>password_hash()</code> with the bcrypt algorithm — they are never stored in plain text</li>
                <li>Password reset tokens are time-limited and invalidated after use</li>
                <li>Database access is restricted to authorized university systems only</li>
                <li>User inputs are sanitized to prevent SQL injection and cross-site scripting (XSS)</li>
            </ul>
            <div class="highlight-box">
                ℹ️ While we take reasonable precautions to protect your data, no system is 100% secure. Please use a strong, unique password and never share your credentials.
            </div>
        </div>

        <div class="doc-section" id="s9">
            <div class="section-header">
                <div class="section-num">09</div>
                <h2 class="section-title">Children's Privacy</h2>
            </div>
            <p>PUP LAFS is intended exclusively for enrolled PUP students and university personnel. It is not designed for or directed at individuals under 18 years of age outside of the university context. If you believe a minor's data has been inadvertently collected, please contact us immediately so we can take appropriate action.</p>
        </div>

        <div class="doc-section" id="s10">
            <div class="section-header">
                <div class="section-num">10</div>
                <h2 class="section-title">Contact Us</h2>
            </div>
            <p>For any privacy-related concerns, requests to exercise your rights, or questions about this policy, please reach out to:</p>
            <ul>
                <li><strong>PUP Mariveles - Office of Student Affairs And Services</strong></li>
                <li>Malaya Mariveles, Bataan 2105</li>
                <li>Office Hours: Monday – Saturday, 8:00 AM – 5:00 PM</li>
            </ul>
            <div class="highlight-box">
                This Privacy Policy is subject to change. Any significant updates will be communicated to registered users via email or an in-system notice. Your continued use of PUP LAFS after such updates constitutes acceptance of the revised policy.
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