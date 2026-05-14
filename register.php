<?php
require_once "db.php";

$message = "";
$status  = ""; // "success" | "duplicate" | "mismatch" | "error"

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number   = trim($_POST['student_number']);
    $fullname         = trim($_POST['fullname']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Your passwords don't match. Please try again.";
        $status  = "mismatch";
    } else {
        $check = $pdo->prepare("SELECT * FROM users WHERE student_number = ?");
        $check->execute([$student_number]);
        $user = $check->fetch();

        if ($user) {
            $message = "This student number is already registered. Please log in instead.";
            $status  = "duplicate";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (student_number, fullname, email, password, role) VALUES (?, ?, ?, ?, 'student')");

            if ($stmt->execute([$student_number, $fullname, $email, $hashed_password])) {
                $message = "Account created successfully! You can now log in.";
                $status  = "success";
            } else {
                $message = "Something went wrong during registration. Please try again.";
                $status  = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PUP LAFS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f5f2;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Two-column layout ── */
        .register-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 45%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3.5rem 4rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2.5rem;
        }

        .brand img.logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #8b0e14;
            letter-spacing: 0.04em;
        }

        .brand-name span {
            color: #c8a84b;
            margin: 0 4px;
        }

        .panel-heading {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #1a1a1a;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }

        .panel-sub {
            font-size: 14.5px;
            color: #888;
            margin-bottom: 2.25rem;
            line-height: 1.6;
        }

        /* ── STATUS CARD ── */
        .status-card {
            border-radius: 12px;
            padding: 1.4rem 1.5rem;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .status-card.success {
            background: #f0faf4;
            border: 1px solid #a3d9b5;
            border-left: 4px solid #28a062;
        }

        .status-card.error {
            background: #fff5f5;
            border: 1px solid #f5b8b8;
            border-left: 4px solid #c0392b;
        }

        .status-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .success .status-icon { background: #d1f5e2; }
        .error   .status-icon { background: #fee2e2; }

        .status-body .status-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .success .status-title { color: #166534; }
        .error   .status-title { color: #7f1d1d; }

        .status-body .status-text {
            font-size: 13.5px;
            line-height: 1.55;
        }

        .success .status-text { color: #15803d; }
        .error   .status-text { color: #991b1b; }

        /* ── HINT ── */
        .hint-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #999;
            margin-bottom: 0.55rem;
        }

        .hint-row .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #c8a84b;
            flex-shrink: 0;
        }

        .hints { margin-bottom: 2rem; }

        /* ── ACTION BUTTONS ── */
        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            width: 100%;
            padding: 0.8rem 1.25rem;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: opacity 0.15s, transform 0.1s;
        }

        .btn:hover  { opacity: 0.88; }
        .btn:active { transform: scale(0.98); }

        .btn-primary {
            background: #8b0e14;
            color: #ffffff;
            border: none;
        }

        .btn-secondary {
            background: transparent;
            color: #8b0e14;
            border: 1.5px solid #c8a84b;
        }

        .footer-note {
            margin-top: 2rem;
            font-size: 13px;
            color: #bbb;
            text-align: center;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 55%;
            background: #8b0e14;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4rem 3.5rem;
            position: relative;
            overflow: hidden;
        }

        .right-panel::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        .right-panel::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        .right-hero-icon {
            font-size: 68px;
            margin-bottom: 1.5rem;
            line-height: 1;
        }

        .right-heading {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #ffffff;
            text-align: center;
            line-height: 1.25;
            margin-bottom: 0.75rem;
        }

        .right-rule {
            width: 48px;
            height: 3px;
            background: #c8a84b;
            border-radius: 2px;
            margin: 0 auto 1.25rem;
        }

        .right-desc {
            font-size: 15px;
            color: rgba(255,255,255,0.72);
            text-align: center;
            line-height: 1.7;
            max-width: 360px;
            margin-bottom: 2.5rem;
        }

        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
            max-width: 340px;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 14.5px;
            color: rgba(255,255,255,0.88);
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.1);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .register-wrapper { flex-direction: column; }
            .left-panel  { width: 100%; padding: 2.5rem 1.75rem; }
            .right-panel { width: 100%; padding: 3rem 1.75rem; }
        }
    </style>
</head>
<body>
<div class="register-wrapper">

    <!-- ══════════ LEFT PANEL ══════════ -->
    <div class="left-panel">

        <div class="brand">
            <img src="images/logo.png" alt="PUP Logo" class="logo">
            <span class="brand-name">PUP <span>—</span> LAFS</span>
        </div>

        <h1 class="panel-heading">Registration Status</h1>
        <p class="panel-sub">Here's the result of your sign-up attempt.</p>

        <?php if (!empty($message)):
            $isSuccess = ($status === 'success');
            $cardClass  = $isSuccess ? 'success' : 'error';
            $icon       = $isSuccess ? '✓' : '✕';
            $title      = $isSuccess ? 'Account Created!' : 'Registration Failed';
        ?>
        <div class="status-card <?php echo $cardClass; ?>">
            <div class="status-icon"><?php echo $icon; ?></div>
            <div class="status-body">
                <p class="status-title"><?php echo $title; ?></p>
                <p class="status-text"><?php echo htmlspecialchars($message); ?></p>
            </div>
        </div>

        <?php if (!$isSuccess): ?>
        <div class="hints">
            <?php if ($status === 'duplicate'): ?>
            <div class="hint-row"><span class="dot"></span> Use a different student number to register a new account.</div>
            <div class="hint-row"><span class="dot"></span> If this is your account, go to Login and sign in.</div>
            <div class="hint-row"><span class="dot"></span> Forgot your password? Contact the library helpdesk.</div>
            <?php elseif ($status === 'mismatch'): ?>
            <div class="hint-row"><span class="dot"></span> Make sure both password fields contain the same text.</div>
            <div class="hint-row"><span class="dot"></span> Password is case-sensitive — check Caps Lock.</div>
            <?php else: ?>
            <div class="hint-row"><span class="dot"></span> Please try again or contact the library helpdesk.</div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="actions">
            <?php if ($isSuccess): ?>
                <a href="index.php" class="btn btn-primary">Go to Login →</a>
                <a href="signup.php" class="btn btn-secondary">Register Another Account</a>
            <?php else: ?>
                <a href="signup.php" class="btn btn-primary">Back to Sign Up →</a>
                <a href="index.php" class="btn btn-secondary">Go to Login</a>
            <?php endif; ?>
        </div>

        <?php endif; ?>

        <p class="footer-note">© <?php echo date('Y'); ?> Polytechnic University of the Philippines</p>
    </div>

    <!-- ══════════ RIGHT PANEL ══════════ -->
    <div class="right-panel">
        <div class="right-hero-icon">🔍</div>
        <h2 class="right-heading">Lost Something?<br>We'll Help You Find It.</h2>
        <div class="right-rule"></div>
        <p class="right-desc">
            PUP's Lost &amp; Found System connects students with their missing belongings quickly and securely.
        </p>
        <ul class="feature-list">
            <li>
                <div class="feature-icon">🖼️</div>
                Browse photo gallery of found items
            </li>
            <li>
                <div class="feature-icon">📋</div>
                Report and track lost items easily
            </li>
            <li>
                <div class="feature-icon">🔔</div>
                Get notified when your item is found
            </li>
            <li>
                <div class="feature-icon">🔒</div>
                Secure &amp; exclusive for PUP students
            </li>
        </ul>
    </div>

</div>
</body>
</html>