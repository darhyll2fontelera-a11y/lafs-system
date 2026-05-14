<?php
session_start();
include "db.php";

$message     = "";
$status      = ""; // "success" | "error" | "expired" | "mismatch" | "short"
$show_form   = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $token    = $_POST['token']            ?? '';
    $password = $_POST['password']         ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($token)) {
        $message   = "Invalid or missing reset token. Please start the process again.";
        $status    = "error";
        $show_form = false;

    } elseif ($password !== $confirm) {
        $message = "Your passwords don't match. Please try again.";
        $status  = "mismatch";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
        $status  = "short";

    } else {
        // ✅ PDO — check token validity and expiry
        $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND token_expiry > NOW()");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // ✅ PDO — update password and clear token
            $up = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE reset_token = ?");
            $up->execute([$hashed, $token]);

            unset($_SESSION['reset_sn'], $_SESSION['reset_otp']);

            $status    = "success";
            $message   = "Your password has been updated successfully.";
            $show_form = false;

        } else {
            $message   = "This reset link is invalid or has already expired. Please request a new one.";
            $status    = "expired";
            $show_form = false;
        }
    }
}

// Grab token from GET (link) or POST (re-submission)
$token_val = htmlspecialchars($_POST['token'] ?? $_GET['token'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — PUP LAFS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
        }

        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ══════ LEFT — FORM PANEL ══════ */
        .left-panel {
            width: 48%;
            background: #faf8f5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3.5rem 4rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2.75rem;
        }

        .brand img {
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

        .brand-name span { color: #c8a84b; margin: 0 4px; }

        /* Step badge */
        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff0f1;
            border: 1px solid #f5c5c8;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #8b0e14;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .step-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #c8a84b;
        }

        .panel-heading {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #1a1a1a;
            line-height: 1.2;
            margin-bottom: 0.45rem;
        }

        .panel-sub {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 2rem;
            line-height: 1.65;
        }

        /* Alert banners */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            border-radius: 10px;
            padding: 1rem 1.15rem;
            margin-bottom: 1.75rem;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .alert-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

        .alert.error {
            background: #fff5f5;
            border: 1px solid #f5b8b8;
            border-left: 4px solid #c0392b;
            color: #991b1b;
        }

        .alert.mismatch, .alert.short {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            color: #92400e;
        }

        /* Success state */
        .success-panel {
            text-align: center;
            padding: 0.5rem 0;
        }

        .success-circle {
            width: 72px;
            height: 72px;
            background: #f0fdf4;
            border: 2px solid #bbf7d0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 1.25rem;
        }

        .success-panel h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .success-panel p {
            font-size: 14px;
            color: #888;
            line-height: 1.65;
            margin-bottom: 1.75rem;
        }

        /* Form fields */
        .field-group { margin-bottom: 1.15rem; }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #666;
            margin-bottom: 0.45rem;
        }

        .field-wrap { position: relative; }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #ccc;
            pointer-events: none;
        }

        .field-wrap input {
            width: 100%;
            padding: 0.75rem 2.8rem 0.75rem 2.6rem;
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

        .toggle-pw {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #bbb;
            padding: 0;
            line-height: 1;
        }

        .toggle-pw:hover { color: #8b0e14; }

        /* Strength meter */
        .strength-bar-wrap {
            display: flex;
            gap: 5px;
            margin-top: 7px;
        }

        .strength-seg {
            flex: 1;
            height: 4px;
            border-radius: 2px;
            background: #e5e0d8;
            transition: background 0.25s;
        }

        .strength-label {
            font-size: 11px;
            color: #aaa;
            margin-top: 4px;
        }

        /* Inline field error */
        .inline-err {
            font-size: 12px;
            color: #d97706;
            margin-top: 5px;
            display: none;
        }

        /* Buttons */
        .btn-primary {
            display: block;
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
            text-align: center;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s;
            margin-bottom: 1rem;
        }

        .btn-primary:hover  { background: #a01218; }
        .btn-primary:active { transform: scale(0.985); }

        .btn-secondary {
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

        .btn-secondary:hover { background: #fdf6ea; }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 13px;
            color: #bbb;
        }

        .back-link a {
            color: #8b0e14;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link a:hover { text-decoration: underline; }

        .footer-note {
            margin-top: 2.5rem;
            font-size: 12px;
            color: #ccc;
            text-align: center;
        }

        /* ══════ RIGHT — MAROON PANEL ══════ */
        .right-panel {
            width: 52%;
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
            top: -100px; right: -100px;
            width: 380px; height: 380px;
            border-radius: 50%;
            border: 60px solid rgba(255,255,255,0.05);
        }

        .right-panel::after {
            content: "";
            position: absolute;
            bottom: -80px; left: -80px;
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,0.05);
        }

        .right-content { position: relative; z-index: 1; text-align: center; max-width: 360px; }

        .right-icon   { font-size: 68px; margin-bottom: 1.5rem; line-height: 1; }

        .right-heading {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 0.75rem;
        }

        .gold-rule {
            width: 48px;
            height: 3px;
            background: #c8a84b;
            border-radius: 2px;
            margin: 0 auto 1.25rem;
        }

        .right-desc {
            font-size: 15px;
            color: rgba(255,255,255,0.68);
            line-height: 1.75;
            margin-bottom: 2.5rem;
        }

        .tip-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
            text-align: left;
        }

        .tip-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 14px;
            color: rgba(255,255,255,0.82);
            line-height: 1.5;
        }

        .tip-icon {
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

        /* Responsive */
        @media (max-width: 768px) {
            .wrapper { flex-direction: column; }
            .left-panel  { width: 100%; padding: 2.5rem 1.75rem; }
            .right-panel { width: 100%; padding: 3rem 1.75rem; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <!-- ══════════ LEFT — FORM PANEL ══════════ -->
    <div class="left-panel">

        <div class="brand">
            <img src="images/logo.png" alt="PUP Logo">
            <span class="brand-name">PUP <span>—</span> LAFS</span>
        </div>

        <?php if ($status === 'success'): ?>
        <!-- ── SUCCESS STATE ── -->
        <div class="success-panel">
            <div class="success-circle">✅</div>
            <h3>Password Updated!</h3>
            <p>Your password has been changed successfully.<br>You can now log in with your new credentials.</p>
            <a href="index.php" class="btn-primary">Go to Login →</a>
        </div>

        <?php elseif (in_array($status, ['error', 'expired'])): ?>
        <!-- ── EXPIRED / INVALID TOKEN STATE ── -->
        <div class="step-badge"><span class="step-dot"></span> Reset Password</div>
        <h1 class="panel-heading">Link Expired</h1>
        <p class="panel-sub">This reset link is no longer valid. Please request a new one.</p>

        <div class="alert error">
            <span class="alert-icon">⚠️</span>
            <span><?php echo htmlspecialchars($message); ?></span>
        </div>

        <a href="forgot_password.php" class="btn-primary">Request New Link →</a>
        <a href="index.php" class="btn-secondary">Back to Login</a>

        <?php else: ?>
        <!-- ── FORM STATE ── -->
        <div class="step-badge"><span class="step-dot"></span> Final Step</div>
        <h1 class="panel-heading">Set New Password</h1>
        <p class="panel-sub">Choose a strong password for your PUP LAFS account.</p>

        <?php if (!empty($message) && in_array($status, ['mismatch', 'short'])): ?>
        <div class="alert <?php echo $status; ?>">
            <span class="alert-icon">⚠️</span>
            <span><?php echo htmlspecialchars($message); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="reset_password.php" onsubmit="return validateForm()" novalidate>
            <input type="hidden" name="token" value="<?php echo $token_val; ?>">

            <!-- New Password -->
            <div class="field-group">
                <label class="field-label" for="pw">New Password</label>
                <div class="field-wrap">
                    <span class="field-icon">🔒</span>
                    <input
                        type="password"
                        id="pw"
                        name="password"
                        placeholder="At least 8 characters"
                        class="<?php echo in_array($status, ['short']) ? 'field-error' : ''; ?>"
                        oninput="checkStrength(this.value)"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePw('pw', this)">👁</button>
                </div>
                <div class="strength-bar-wrap">
                    <div class="strength-seg" id="seg1"></div>
                    <div class="strength-seg" id="seg2"></div>
                    <div class="strength-seg" id="seg3"></div>
                    <div class="strength-seg" id="seg4"></div>
                </div>
                <p class="strength-label" id="strength-label">Enter a password to see strength</p>
                <p class="inline-err" id="err-pw">Password must be at least 8 characters.</p>
            </div>

            <!-- Confirm Password -->
            <div class="field-group">
                <label class="field-label" for="cpw">Confirm Password</label>
                <div class="field-wrap">
                    <span class="field-icon">🔑</span>
                    <input
                        type="password"
                        id="cpw"
                        name="confirm_password"
                        placeholder="Repeat your new password"
                        class="<?php echo ($status === 'mismatch') ? 'field-error' : ''; ?>"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePw('cpw', this)">👁</button>
                </div>
                <p class="inline-err" id="err-cpw">Passwords do not match.</p>
            </div>

            <button type="submit" class="btn-primary" style="margin-top:0.5rem;">Update Password →</button>
        </form>

        <div class="back-link">
            <a href="index.php">← Back to Login</a>
        </div>
        <?php endif; ?>

        <p class="footer-note">© <?php echo date('Y'); ?> Polytechnic University of the Philippines</p>
    </div>

    <!-- ══════════ RIGHT — MAROON PANEL ══════════ -->
    <div class="right-panel">
        <div class="right-content">
            <div class="right-icon">🔒</div>
            <h2 class="right-heading">Secure Your<br>Account</h2>
            <div class="gold-rule"></div>
            <p class="right-desc">
                Create a strong password to protect your PUP LAFS account and keep your data safe.
            </p>
            <ul class="tip-list">
                <li>
                    <div class="tip-icon">✏️</div>
                    Use at least 8 characters with letters and numbers
                </li>
                <li>
                    <div class="tip-icon">🚫</div>
                    Avoid using your student number as your password
                </li>
                <li>
                    <div class="tip-icon">🔁</div>
                    Don't reuse passwords from other accounts
                </li>
                <li>
                    <div class="tip-icon">🛡️</div>
                    Mix uppercase, lowercase, and special characters
                </li>
            </ul>
        </div>
    </div>

</div>

<script>
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    inp.type  = inp.type === 'password' ? 'text' : 'password';
    btn.textContent = inp.type === 'password' ? '👁' : '🙈';
}

function checkStrength(val) {
    const segs   = [document.getElementById('seg1'), document.getElementById('seg2'),
                    document.getElementById('seg3'), document.getElementById('seg4')];
    const label  = document.getElementById('strength-label');
    const colors = ['#e74c3c', '#e67e22', '#f1c40f', '#27ae60'];
    const labels = ['Too weak', 'Weak', 'Fair', 'Strong'];

    let score = 0;
    if (val.length >= 8)                    score++;
    if (/[A-Z]/.test(val))                  score++;
    if (/[0-9]/.test(val))                  score++;
    if (/[^A-Za-z0-9]/.test(val))           score++;

    segs.forEach((s, i) => {
        s.style.background = i < score ? colors[score - 1] : '#e5e0d8';
    });

    label.textContent = val.length === 0 ? 'Enter a password to see strength' : labels[score - 1] || 'Too weak';
    label.style.color = val.length === 0 ? '#aaa' : colors[score - 1];
}

function validateForm() {
    const pw    = document.getElementById('pw').value;
    const cpw   = document.getElementById('cpw').value;
    const errPw = document.getElementById('err-pw');
    const errCp = document.getElementById('err-cpw');
    let ok = true;

    errPw.style.display = pw.length < 8     ? 'block' : 'none';
    errCp.style.display = pw !== cpw        ? 'block' : 'none';

    if (pw.length < 8 || pw !== cpw) ok = false;
    return ok;
}
</script>
</body>
</html>