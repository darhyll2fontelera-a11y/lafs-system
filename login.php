<?php
session_start();
require_once "db.php";

$error        = "";
$error_field  = ""; // "student_number" | "password"

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $password       = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE student_number = ?");
    $stmt->execute([$student_number]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_number'] = $user['student_number'];
            $_SESSION['fullname']       = $user['fullname'];
            $_SESSION['role']           = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error       = "The password you entered is incorrect. Please try again.";
            $error_field = "password";
        }
    } else {
        $error       = "No account found for that student number.";
        $error_field = "student_number";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PUP LAFS — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ══════════ LEFT — MAROON HERO PANEL ══════════ */
        .left-panel {
            width: 52%;
            background: #8b0e14;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem 4rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .left-panel::before {
            content: "";
            position: absolute;
            top: -100px; right: -100px;
            width: 380px; height: 380px;
            border-radius: 50%;
            border: 60px solid rgba(255,255,255,0.05);
        }
        .left-panel::after {
            content: "";
            position: absolute;
            bottom: -80px; left: -80px;
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,0.05);
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .left-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        .left-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #fff;
            letter-spacing: 0.04em;
        }

        .left-brand-name span { color: #c8a84b; margin: 0 4px; }

        .left-hero {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 0;
        }

        .left-hero-icon {
            font-size: 72px;
            margin-bottom: 1.5rem;
            line-height: 1;
        }

        .left-hero-heading {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 0.6rem;
        }

        .gold-rule {
            width: 48px;
            height: 3px;
            background: #c8a84b;
            border-radius: 2px;
            margin-bottom: 1.25rem;
        }

        .left-hero-desc {
            font-size: 15px;
            color: rgba(255,255,255,0.68);
            line-height: 1.75;
            max-width: 340px;
            margin-bottom: 2.5rem;
        }

        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: rgba(255,255,255,0.85);
        }

        .feat-icon {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.10);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .left-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: rgba(255,255,255,0.35);
        }

        /* ══════════ RIGHT — FORM PANEL ══════════ */
        .right-panel {
            width: 48%;
            background: #faf8f5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3.5rem 4rem;
        }

        .form-eyebrow {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #c8a84b;
            font-weight: 600;
            margin-bottom: 0.6rem;
        }

        .form-heading {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 0.4rem;
        }

        .form-sub {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 2.25rem;
            line-height: 1.6;
        }

        /* Error banner */
        .error-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff5f5;
            border: 1px solid #f5b8b8;
            border-left: 4px solid #c0392b;
            border-radius: 8px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 13.5px;
            color: #991b1b;
        }

        .error-banner .err-icon {
            font-size: 17px;
            flex-shrink: 0;
        }

        /* Fields */
        .field-group {
            margin-bottom: 1.1rem;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #666;
            margin-bottom: 0.45rem;
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #bbb;
            pointer-events: none;
            line-height: 1;
        }

        .field-wrap input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            border: 1.5px solid #e2ddd5;
            border-radius: 9px;
            font-size: 14.5px;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: #1a1a1a;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .field-wrap input:focus {
            border-color: #8b0e14;
            box-shadow: 0 0 0 3px rgba(139,14,20,0.08);
        }

        .field-wrap input.field-error {
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231,76,60,0.08);
        }

        /* Password toggle */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #aaa;
            padding: 0;
            line-height: 1;
        }

        .toggle-pw:hover { color: #8b0e14; }

        /* Forgot password */
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 0.3rem;
            margin-bottom: 1.6rem;
        }

        .forgot-link {
            font-size: 13px;
            color: #8b0e14;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover { text-decoration: underline; }

        /* Submit button */
        .btn-signin {
            width: 100%;
            padding: 0.85rem;
            background: #8b0e14;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 15.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.15s, transform 0.1s;
            margin-bottom: 1.25rem;
        }

        .btn-signin:hover  { background: #a01218; }
        .btn-signin:active { transform: scale(0.985); }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.25rem;
        }

        .divider hr {
            flex: 1;
            border: none;
            border-top: 1px solid #e5e0d8;
        }

        .divider span {
            font-size: 12px;
            color: #bbb;
            white-space: nowrap;
        }

        .btn-signup {
            display: block;
            width: 100%;
            padding: 0.8rem;
            background: transparent;
            color: #8b0e14;
            border: 1.5px solid #c8a84b;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-signup:hover { background: #fdf6ea; }

        .form-footer-note {
            margin-top: 2rem;
            font-size: 12.5px;
            color: #ccc;
            text-align: center;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .login-wrapper { flex-direction: column-reverse; }
            .left-panel  { width: 100%; padding: 2.5rem 1.75rem; }
            .right-panel { width: 100%; padding: 2.5rem 1.75rem; }
            .left-hero-heading { font-size: 26px; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">

    <!-- ══════════ LEFT — MAROON PANEL ══════════ -->
    <div class="left-panel">
        <div class="left-brand">
            <img src="images/logo.png" alt="PUP Logo">
            <span class="left-brand-name">PUP <span>—</span> LAFS</span>
        </div>

        <div class="left-hero">
            <div class="left-hero-icon">🔍</div>
            <h2 class="left-hero-heading">Lost Something?<br>We'll Help You<br>Find It.</h2>
            <div class="gold-rule"></div>
            <p class="left-hero-desc">
                PUP's Lost &amp; Found System connects students with their missing belongings quickly and securely.
            </p>
            <ul class="feature-list">
                <li><div class="feat-icon">🖼️</div> Browse photo gallery of found items</li>
                <li><div class="feat-icon">📋</div> Report and track lost items easily</li>
                <li><div class="feat-icon">🔔</div> Get notified when your item is found</li>
                <li><div class="feat-icon">🔒</div> Secure &amp; exclusive for PUP students</li>
            </ul>
        </div>

        <p class="left-footer">© <?php echo date('Y'); ?> Polytechnic University of the Philippines</p>
    </div>

    <!-- ══════════ RIGHT — FORM PANEL ══════════ -->
    <div class="right-panel">

        <p class="form-eyebrow">Student Portal</p>
        <h1 class="form-heading">Welcome back</h1>
        <p class="form-sub">Sign in with your student number and password to continue.</p>

        <?php if (!empty($error)): ?>
        <div class="error-banner">
            <span class="err-icon">⚠️</span>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>

            <div class="field-group">
                <label class="field-label" for="student_number">Student Number</label>
                <div class="field-wrap">
                    <span class="field-icon">🎓</span>
                    <input
                        type="text"
                        id="student_number"
                        name="student_number"
                        placeholder="e.g. 2023-00001-BT-0"
                        value="<?php echo htmlspecialchars($_POST['student_number'] ?? ''); ?>"
                        class="<?php echo ($error_field === 'student_number') ? 'field-error' : ''; ?>"
                        required
                        autocomplete="username"
                    >
                </div>
            </div>

            <div class="field-group">
                <label class="field-label" for="password">Password</label>
                <div class="field-wrap">
                    <span class="field-icon">🔑</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        class="<?php echo ($error_field === 'password') ? 'field-error' : ''; ?>"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword()" title="Show / hide password">👁️</button>
                </div>
            </div>

            <div class="forgot-row">
                <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" class="btn-signin">Sign In →</button>
        </form>

        <div class="divider">
            <hr><span>don't have an account?</span><hr>
        </div>

        <a href="signup.php" class="btn-signup">Sign Up as Student</a>

        <p class="form-footer-note">For account issues, contact the PUP Library helpdesk.</p>
    </div>

</div>

<script>
function togglePassword() {
    const pw  = document.getElementById('password');
    const btn = document.querySelector('.toggle-pw');
    if (pw.type === 'password') {
        pw.type = 'text';
        btn.textContent = '🙈';
    } else {
        pw.type = 'password';
        btn.textContent = '👁️';
    }
}
</script>
</body>
</html>