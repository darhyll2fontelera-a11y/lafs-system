<!DOCTYPE html>
<html lang="en">
<head>
    <title>PUP - LAFS | Student Portal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600&family=Libre+Franklin:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --crimson:       #8B0000;
            --crimson-dark:  #6B0000;
            --crimson-btn:   #9B1B1B;
            --crimson-hover: #7A0000;
            --cream:         #F5F0E8;
            --text-dark:     #1a1a1a;
            --text-muted:    #555;
            --border:        #ccc;
        }

        html, body {
            height: 100%;
            font-family: 'Libre Franklin', sans-serif;
        }

        /* ── LAYOUT ─────────────────────────────────── */
        .container {
            display: flex;
            height: 100vh;
            min-height: 500px;
        }

        /* ── LEFT PANEL ─────────────────────────────── */
        .left {
            width: 42%;
            min-width: 320px;
            background-color: var(--cream);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 52px;
            position: relative;
            z-index: 1;
            box-shadow: 4px 0 20px rgba(0,0,0,0.12);
        }

        /* subtle paper grain */
        .left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        .left > * { position: relative; z-index: 1; }

        /* logo */
        .logo {
            width: 88px;
            height: 88px;
            object-fit: contain;
            margin-bottom: 18px;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.18));
        }

        /* fallback seal if image missing */
        .logo-fallback {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: radial-gradient(circle at 40% 40%, #c0392b, var(--crimson-dark));
            border: 3px solid #c8a84b;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.25);
        }
        .logo-fallback span {
            color: #FFD700;
            font-size: 38px;
        }

        h2 {
            font-family: 'EB Garamond', serif;
            font-size: 1.65rem;
            font-weight: 600;
            color: var(--text-dark);
            letter-spacing: 0.03em;
            margin-bottom: 6px;
            text-align: center;
        }

        .subtitle {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 300;
            margin-bottom: 28px;
            text-align: center;
            letter-spacing: 0.02em;
        }

        /* ── FORM ───────────────────────────────────── */
        form {
            width: 100%;
        }

        .field-group {
            margin-bottom: 14px;
        }

        .field-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 5px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .field-group input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid var(--border);
            padding: 8px 2px;
            font-family: 'Libre Franklin', sans-serif;
            font-size: 0.9rem;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.25s;
        }

        .field-group input::placeholder {
            color: #aaa;
            font-weight: 300;
        }

        .field-group input:focus {
            border-bottom-color: var(--crimson);
        }

        /* ── BUTTONS ────────────────────────────────── */
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 28px;
            width: 100%;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px 16px;
            border-radius: 4px;
            font-family: 'Libre Franklin', sans-serif;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s, transform 0.12s, box-shadow 0.2s;
            text-decoration: none;
            border: none;
        }

        .btn:active { transform: translateY(1px); }

        .btn-primary {
            background-color: var(--crimson-btn);
            color: #fff;
            box-shadow: 0 3px 10px rgba(139,0,0,0.30);
        }
        .btn-primary:hover {
            background-color: var(--crimson-hover);
            box-shadow: 0 5px 16px rgba(139,0,0,0.38);
        }

        .btn-secondary {
            background-color: #a52020;
            color: #fff;
            box-shadow: 0 2px 8px rgba(139,0,0,0.22);
        }
        .btn-secondary:hover {
            background-color: #8c1a1a;
        }

        .btn-outline {
            background-color: #b22222;
            color: #fff;
            box-shadow: 0 2px 8px rgba(139,0,0,0.18);
        }
        .btn-outline:hover {
            background-color: #8B0000;
        }

        /* ── RIGHT PANEL ─────────────────────────────── */
        .right {
            flex: 1;
            background-image: url('images/pup.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        /* overlay for depth */
        .right::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to right,
                rgba(0,0,0,0.08) 0%,
                rgba(0,0,0,0.02) 40%,
                transparent 100%
            );
        }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 680px) {
            .container { flex-direction: column; }
            .left { width: 100%; min-width: unset; padding: 40px 28px; }
            .right { display: none; }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- LEFT: LOGIN PANEL -->
    <div class="left">

        <!-- Logo: uses images/logo.png; fallback seal shown if missing -->
        <img src="images/logo.png" class="logo" alt="PUP Logo"
             onerror="this.style.display='none'; document.getElementById('seal').style.display='flex';">
        <div class="logo-fallback" id="seal" style="display:none;">
            <span>★</span>
        </div>

        <h2>Student Portal</h2>
        <p class="subtitle">Enter Student number and Password</p>

        <form action="login.php" method="POST">
            <div class="field-group">
                <label for="student_number">Student Number</label>
                <input type="text" id="student_number" name="student_number"
                       placeholder="e.g. 2020-00001-BT-0" required>
            </div>
            <div class="field-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Sign In </button>
                <a href="signup.php"           class="btn btn-secondary">Sign Up as Student</a>
                <a href="forgot_password.php"  class="btn btn-outline">Forgot Password</a>
            </div>
        </form>

    </div>

    <!-- RIGHT: CAMPUS PHOTO -->
    <div class="right"></div>

</div>

</body>
</html>