<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password - PUP LAFS</title>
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
            --error: #dc2626;
            --success: #16a34a;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Background decoration */
        body::before {
            content: '';
            position: fixed;
            top: -100px; left: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(123,13,30,0.06), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -80px; right: -80px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(201,168,76,0.07), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 460px;
            overflow: hidden;
            animation: popIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.92) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* TOP BANNER */
        .card-banner {
            background: var(--maroon);
            padding: 32px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-banner::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 150px; height: 150px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .card-banner::after {
            content: '';
            position: absolute;
            bottom: -30px; left: -30px;
            width: 120px; height: 120px;
            background: rgba(201,168,76,0.1);
            border-radius: 50%;
        }

        .banner-icon {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            margin: 0 auto 16px;
            position: relative; z-index: 1;
        }

        .card-banner h2 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 24px;
            position: relative; z-index: 1;
        }

        .card-banner p {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            margin-top: 6px;
            font-weight: 300;
            position: relative; z-index: 1;
        }

        /* PROGRESS DOTS */
        .progress-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 20px 40px 0;
        }

        .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--border);
            transition: all 0.3s;
        }

        .dot.active {
            background: var(--maroon);
            width: 24px;
            border-radius: 4px;
        }

        .dot.done { background: var(--success); }

        /* BODY */
        .card-body { padding: 30px 40px 36px; }

        /* Step panels */
        .step-panel { display: none; }
        .step-panel.active {
            display: block;
            animation: fadeUp 0.3s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .step-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }

        .step-desc {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 22px;
            line-height: 1.5;
        }

        /* Fields */
        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .input-wrap { position: relative; }

        .input-wrap .icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: #fafafa;
            transition: all 0.25s;
            outline: none;
        }

        .input-wrap input:focus {
            border-color: var(--maroon);
            background: white;
            box-shadow: 0 0 0 3px rgba(123,13,30,0.08);
        }

        .input-wrap input.error {
            border-color: var(--error);
            box-shadow: 0 0 0 3px rgba(220,38,38,0.08);
        }

        .toggle-pw {
            position: absolute;
            right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; font-size: 16px;
            color: var(--muted);
            width: auto; padding: 0; margin: 0; border-radius: 0;
        }

        .field-error {
            font-size: 11px;
            color: var(--error);
            margin-top: 4px;
            display: none;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }

        .alert.error   { background: #fef2f2; color: var(--error); border: 1px solid #fecaca; }
        .alert.success { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; }
        .alert.info    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

        /* OTP Box */
        .otp-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }

        .otp-row input {
            width: 52px; height: 56px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            border: 2px solid var(--border);
            border-radius: 10px;
            outline: none;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            transition: all 0.2s;
        }

        .otp-row input:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(123,13,30,0.1);
        }

        .otp-row input.filled {
            border-color: var(--maroon);
            background: rgba(123,13,30,0.04);
        }

        /* Strength */
        .strength-bar { display: flex; gap: 4px; margin-top: 6px; }
        .strength-seg { flex: 1; height: 3px; background: var(--border); border-radius: 2px; transition: background 0.3s; }
        .strength-label { font-size: 11px; color: var(--muted); margin-top: 3px; }

        /* Buttons */
        .btn-primary {
            width: 100%;
            padding: 13px;
            background: var(--maroon);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            letter-spacing: 0.3px;
        }

        .btn-primary:hover {
            background: var(--maroon-light);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(123,13,30,0.25);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-link-row {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: var(--muted);
        }

        .btn-link-row a {
            color: var(--maroon);
            font-weight: 600;
            text-decoration: none;
        }

        .btn-link-row a:hover { text-decoration: underline; }

        /* Resend timer */
        .resend-row {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: var(--muted);
        }

        #resend-btn {
            color: var(--maroon);
            font-weight: 600;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            display: none;
            width: auto;
            padding: 0; margin: 0; border-radius: 0;
        }

        #resend-btn:hover { text-decoration: underline; }

        /* Success state */
        .success-state {
            text-align: center;
            padding: 10px 0;
        }

        .success-state .check-circle {
            width: 72px; height: 72px;
            background: #f0fdf4;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 36px;
            margin: 0 auto 18px;
            border: 2px solid #bbf7d0;
        }

        .success-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .success-state p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>

<div class="card">

    <!-- Banner -->
    <div class="card-banner">
        <div class="banner-icon" id="bannerIcon">🔑</div>
        <h2 id="bannerTitle">Forgot Password</h2>
        <p id="bannerDesc">Reset your PUP LAFS account password</p>
    </div>

    <!-- Progress dots -->
    <div class="progress-dots">
        <div class="dot active" id="dot1"></div>
        <div class="dot" id="dot2"></div>
        <div class="dot" id="dot3"></div>
    </div>

    <div class="card-body">

        <!-- STEP 1: Enter Student Number -->
        <div class="step-panel active" id="panel1">
            <p class="step-title">Find Your Account</p>
            <p class="step-desc">Enter your student number and we'll generate a reset code for you.</p>

            <?php
include "db.php";


$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['find_account'])) {
    $sn = trim($_POST['student_number']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE student_number = ?");
    $stmt->execute([$sn]);
    $res = $stmt->fetch();

    if ($res) {
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

        $up = $pdo->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE student_number=?");
        $up->execute([$otp, $expiry, $sn]);

        $_SESSION['reset_sn'] = $sn;
        $_SESSION['reset_otp'] = $otp;

        $msg = "found";
    } else {
        $msg = "Student number not found. Please check and try again.";
        $msgType = "error";
    }
}
?>

            <?php if (!empty($msg) && $msg !== 'found'): ?>
            <div class="alert error">⚠️ <?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Student Number</label>
                    <div class="input-wrap">
                        <span class="icon"></span>
                        <input type="text" name="student_number" id="sn_input"
                               placeholder="e.g. 2023-00001-MN-0" required
                               value="<?php echo isset($_POST['student_number']) ? htmlspecialchars($_POST['student_number']) : ''; ?>">
                    </div>
                    <span class="field-error" id="err-sn1">Please enter your student number.</span>
                </div>

                <div class="alert info" style="margin-bottom:18px;">
                    ℹ️ A 6-digit reset code will be shown to you on the next screen. <strong>For this demo, no email is sent.</strong>
                </div>

                <button type="submit" name="find_account" class="btn-primary">Find My Account →</button>
            </form>

            <div class="btn-link-row">
                Remember your password? <a href="index.php">Sign In</a>
            </div>
        </div>

        <!-- STEP 2: Enter OTP -->
        <div class="step-panel" id="panel2">
            <p class="step-title">Enter Reset Code</p>
            <p class="step-desc">Enter the 6-digit code generated for your account. It expires in <strong>15 minutes</strong>.</p>

            <?php if ($msg === 'found'): ?>
            <div class="alert success">
                ✅ Account found! Your reset code is: <strong id="showOtp"><?php echo $otp; ?></strong><br>
                <small style="opacity:0.8;">(In a real system this would be emailed to you.)</small>
            </div>
            <?php endif; ?>

            <div class="otp-row">
                <input type="text" maxlength="1" class="otp-digit" id="o1" inputmode="numeric">
                <input type="text" maxlength="1" class="otp-digit" id="o2" inputmode="numeric">
                <input type="text" maxlength="1" class="otp-digit" id="o3" inputmode="numeric">
                <input type="text" maxlength="1" class="otp-digit" id="o4" inputmode="numeric">
                <input type="text" maxlength="1" class="otp-digit" id="o5" inputmode="numeric">
                <input type="text" maxlength="1" class="otp-digit" id="o6" inputmode="numeric">
            </div>

            <span class="field-error" id="err-otp" style="text-align:center;display:block;">Incorrect code. Please try again.</span>

            <button type="button" class="btn-primary" onclick="verifyOTP()">Verify Code →</button>

            <div class="resend-row">
                Didn't get a code?
                <span id="resend-timer">Resend in <strong id="countdown">60</strong>s</span>
                <button id="resend-btn" onclick="resendCode()">Resend Code</button>
            </div>
        </div>

        <!-- STEP 3: New Password -->
        <div class="step-panel" id="panel3">
            <p class="step-title">Set New Password</p>
            <p class="step-desc">Choose a strong password you haven't used before.</p>

            <form method="POST" action="reset_password.php" id="resetForm">
                <input type="hidden" name="token" id="resetToken">

                <div class="field">
                    <label>New Password</label>
                    <div class="input-wrap">
                        <span class="icon"></span>
                        <input type="password" name="password" id="new_pw"
                               placeholder="New password" required oninput="checkStrength2()">
                        <button type="button" class="toggle-pw" onclick="togglePw('new_pw',this)">👁</button>
                    </div>
                    <div class="strength-bar">
                        <div class="strength-seg" id="r1"></div>
                        <div class="strength-seg" id="r2"></div>
                        <div class="strength-seg" id="r3"></div>
                        <div class="strength-seg" id="r4"></div>
                    </div>
                    <div class="strength-label" id="r-label">Enter a password</div>
                    <span class="field-error" id="err-npw">Password must be at least 8 characters.</span>
                </div>

                <div class="field">
                    <label>Confirm New Password</label>
                    <div class="input-wrap">
                        <span class="icon"></span>
                        <input type="password" name="confirm_password" id="confirm_new_pw"
                               placeholder="Repeat password" required oninput="checkMatch2()">
                        <button type="button" class="toggle-pw" onclick="togglePw('confirm_new_pw',this)">👁</button>
                    </div>
                    <span class="field-error" id="err-cnpw">Passwords do not match.</span>
                    <span style="font-size:11px;color:var(--success);display:none;" id="match2-ok">✅ Passwords match!</span>
                </div>

                <button type="submit" class="btn-primary" onclick="return validateReset()">Update Password ✓</button>
            </form>
        </div>

    </div><!-- card-body -->
</div><!-- card -->

<script>
    // ---- AUTO-ADVANCE TO STEP 2 IF ACCOUNT FOUND ----
    <?php if ($msg === 'found'): ?>
    window.onload = function() {
        setTimeout(() => goToStep(2), 300);
        startCountdown();
    };
    const correctOTP = "<?php echo $otp; ?>";
    <?php else: ?>
    const correctOTP = "";
    <?php endif; ?>

    // ---- STEP NAVIGATION ----
    function goToStep(n) {
        document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel' + n).classList.add('active');

        document.querySelectorAll('.dot').forEach((d, i) => {
            d.classList.remove('active','done');
            if (i + 1 < n)  d.classList.add('done');
            if (i + 1 === n) d.classList.add('active');
        });

        const icons  = ['🔑','📱','🔒'];
        const titles = ['Forgot Password','Enter Reset Code','New Password'];
        const descs  = ['Reset your PUP LAFS account password','Verify your identity','Almost there — set your new password'];

        document.getElementById('bannerIcon').textContent  = icons[n-1];
        document.getElementById('bannerTitle').textContent = titles[n-1];
        document.getElementById('bannerDesc').textContent  = descs[n-1];

        if (n === 2) {
            setTimeout(() => document.getElementById('o1').focus(), 100);
        }
    }

    // ---- OTP DIGIT AUTO-ADVANCE ----
    const digits = document.querySelectorAll('.otp-digit');
    digits.forEach((inp, i) => {
        inp.addEventListener('input', () => {
            inp.value = inp.value.replace(/\D/g,'');
            if (inp.value && i < digits.length - 1) digits[i+1].focus();
            inp.classList.toggle('filled', inp.value.length > 0);
        });
        inp.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !inp.value && i > 0) digits[i-1].focus();
        });
    });

    function getOTPValue() {
        return Array.from(digits).map(d => d.value).join('');
    }

    function verifyOTP() {
        const entered = getOTPValue();
        const err = document.getElementById('err-otp');

        if (entered.length < 6) {
            err.textContent = 'Please enter all 6 digits.';
            err.style.display = 'block'; return;
        }

        if (entered === correctOTP) {
            err.style.display = 'none';
            document.getElementById('resetToken').value = correctOTP;
            goToStep(3);
        } else {
            err.textContent = 'Incorrect code. Please try again.';
            err.style.display = 'block';
            digits.forEach(d => { d.value = ''; d.classList.remove('filled'); });
            digits[0].focus();
        }
    }

    // ---- COUNTDOWN ----
    let timer;
    function startCountdown() {
        let secs = 60;
        const el  = document.getElementById('countdown');
        const row = document.getElementById('resend-timer');
        const btn = document.getElementById('resend-btn');

        timer = setInterval(() => {
            secs--;
            el.textContent = secs;
            if (secs <= 0) {
                clearInterval(timer);
                row.style.display = 'none';
                btn.style.display = 'inline';
            }
        }, 1000);
    }

    function resendCode() {
        alert('In a real system, the code would be re-sent. Please go back and try again.');
    }

    // ---- TOGGLE PASSWORD ----
    function togglePw(id, btn) {
        const inp = document.getElementById(id);
        inp.type  = inp.type === 'password' ? 'text' : 'password';
        btn.textContent = inp.type === 'password' ? '👁' : '🙈';
    }

    // ---- STRENGTH ----
    function checkStrength2() {
        const pw    = document.getElementById('new_pw').value;
        const segs  = ['r1','r2','r3','r4'].map(id => document.getElementById(id));
        const label = document.getElementById('r-label');
        let score   = 0;

        if (pw.length >= 8)           score++;
        if (/[A-Z]/.test(pw))         score++;
        if (/[0-9]/.test(pw))         score++;
        if (/[^A-Za-z0-9]/.test(pw)) score++;

        const colors = ['#ef4444','#f97316','#eab308','#16a34a'];
        const labels = ['Weak','Fair','Good','Strong'];

        segs.forEach((s, i) => s.style.background = i < score ? colors[score-1] : 'var(--border)');
        label.textContent = pw.length === 0 ? 'Enter a password' : (labels[score-1] || 'Weak');
        label.style.color = pw.length === 0 ? 'var(--muted)' : colors[score-1];
    }

    function checkMatch2() {
        const pw  = document.getElementById('new_pw').value;
        const cp  = document.getElementById('confirm_new_pw').value;
        const ok  = document.getElementById('match2-ok');
        const err = document.getElementById('err-cnpw');
        if (!cp) { ok.style.display='none'; err.style.display='none'; return; }
        if (pw === cp) { ok.style.display='block'; err.style.display='none'; }
        else           { ok.style.display='none';  err.style.display='block'; }
    }

    function validateReset() {
        const pw  = document.getElementById('new_pw').value;
        const cp  = document.getElementById('confirm_new_pw').value;
        let ok    = true;
        if (pw.length < 8) { document.getElementById('err-npw').style.display='block';  ok=false; }
        else                { document.getElementById('err-npw').style.display='none'; }
        if (pw !== cp)      { document.getElementById('err-cnpw').style.display='block'; ok=false; }
        else                { document.getElementById('err-cnpw').style.display='none'; }
        return ok;
    }
</script>

</body>
</html>
