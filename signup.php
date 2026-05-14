<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up - PUP LAFS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #7B0D1E;
            --maroon-dark: #5a0916;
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
        }

        /* LEFT PANEL */
        .left {
            width: 45%;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 60px;
            position: relative;
            overflow: hidden;
        }

        .left::before {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(123,13,30,0.08), transparent 70%);
            border-radius: 50%;
        }

        .left::after {
            content: '';
            position: absolute;
            bottom: -60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(201,168,76,0.1), transparent 70%);
            border-radius: 50%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .brand-text {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--maroon);
            letter-spacing: 1px;
        }

        .form-heading {
            margin-bottom: 8px;
        }

        .form-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--text);
            line-height: 1.2;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 6px;
            font-weight: 300;
        }

        /* STEPS INDICATOR */
        .steps {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 24px 0;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--muted);
        }

        .step-num {
            width: 24px; height: 24px;
            border-radius: 50%;
            border: 2px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .step.active .step-num {
            background: var(--maroon);
            border-color: var(--maroon);
            color: white;
        }

        .step.done .step-num {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: var(--border);
            border-radius: 2px;
            transition: background 0.3s;
        }
        .step-line.done { background: var(--success); }

        /* FORM */
        .form-step { display: none; }
        .form-step.active { display: block; }

        .field-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field-group .full { grid-column: 1 / -1; }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 40px;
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

        .input-wrap input.valid {
            border-color: var(--success);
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
            font-size: 16px;
            color: var(--muted);
            width: auto;
            padding: 0;
            margin: 0;
            border-radius: 0;
        }

        /* Strength bar */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 6px;
        }

        .strength-seg {
            flex: 1;
            height: 3px;
            background: var(--border);
            border-radius: 2px;
            transition: background 0.3s;
        }

        .strength-label {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* Field hint/error */
        .field-hint {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        .field-error {
            font-size: 11px;
            color: var(--error);
            margin-top: 4px;
            display: none;
        }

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
            margin-top: 8px;
            letter-spacing: 0.3px;
        }

        .btn-primary:hover {
            background: var(--maroon-light);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(123,13,30,0.25);
        }

        .btn-primary:active { transform: translateY(0); }

        .btn-secondary {
            width: 100%;
            padding: 13px;
            background: transparent;
            color: var(--maroon);
            border: 1.5px solid var(--maroon);
            border-radius: 10px;
            font-size: 15px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            margin-top: 8px;
        }

        .btn-secondary:hover { background: rgba(123,13,30,0.05); }

        .btn-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* Divider */
        .divider {
            text-align: center;
            margin: 18px 0;
            position: relative;
            color: var(--muted);
            font-size: 12px;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: var(--border);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        .login-link {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin-top: 14px;
        }

        .login-link a {
            color: var(--maroon);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover { text-decoration: underline; }

        /* Alert box */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert.error   { background: #fef2f2; color: var(--error); border: 1px solid #fecaca; }
        .alert.success { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; }

        /* Checkbox */
        .check-field {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 8px;
        }

        .check-field input[type="checkbox"] {
            width: 16px; height: 16px;
            margin-top: 2px;
            accent-color: var(--maroon);
            flex-shrink: 0;
        }

        .check-field label {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
            text-transform: none;
            letter-spacing: 0;
            font-weight: 400;
        }

        .check-field label a { color: var(--maroon); }

        /* RIGHT PANEL */
        .right {
            width: 55%;
            background: var(--maroon);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        .right-bg {
            position: absolute;
            inset: 0;
            background: url('images/pup.jpg') center/cover no-repeat;
            opacity: 0.15;
        }

        .right-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(123,13,30,0.95) 0%, rgba(90,9,22,0.85) 100%);
        }

        .right-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .right-content .big-icon {
            font-size: 64px;
            margin-bottom: 24px;
            display: block;
        }

        .right-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .right-content p {
            font-size: 15px;
            opacity: 0.8;
            line-height: 1.7;
            max-width: 340px;
            margin: 0 auto 36px;
            font-weight: 300;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 14px;
            text-align: left;
            max-width: 300px;
            margin: 0 auto;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 14px;
        }

        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .gold-bar {
            width: 50px;
            height: 3px;
            background: var(--gold);
            border-radius: 2px;
            margin: 16px auto 24px;
        }

        /* Animations */
        .left { animation: slideIn 0.5s ease; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .form-step.active {
            animation: fadeUp 0.35s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .left  { width: 100%; padding: 40px 30px; }
            .right { width: 100%; min-height: 220px; padding: 40px 30px; }
            .right-content h2 { font-size: 26px; }
        }
    </style>
</head>
<body>

<div class="left">
    <div class="brand">
        <img src="images/logo.png" alt="PUP Logo">
        <span class="brand-text">PUP — LAFS</span>
    </div>

    <div class="form-heading">
        <h1>Create Account</h1>
        <p>Join the Lost & Found System — it only takes a minute.</p>
    </div>

    <!-- Steps -->
    <div class="steps">
        <div class="step active" id="step1-ind">
            <div class="step-num">1</div>
            <span>Account</span>
        </div>
        <div class="step-line" id="line1"></div>
        <div class="step" id="step2-ind">
            <div class="step-num">2</div>
            <span>Security</span>
        </div>
        <div class="step-line" id="line2"></div>
        <div class="step" id="step3-ind">
            <div class="step-num">3</div>
            <span>Done</span>
        </div>
    </div>

    <!-- PHP Alert -->
    <?php if (!empty($message)): ?>
    <div class="alert <?php echo strpos($message,'success') !== false ? 'success' : 'error'; ?>">
        <?php echo strpos($message,'success') !== false ? '✅' : '⚠️'; ?>
        <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>

    <form action="register.php" method="POST" id="signupForm" novalidate>

        <!-- STEP 1: Basic Info -->
        <div class="form-step active" id="step1">
            <div class="field-group">
                <div class="field full">
                    <label>Student Number</label>
                    <div class="input-wrap">
                        <span class="icon"></span>
                        <input type="text" name="student_number" id="student_number"
                               placeholder="e.g. 2023-00001-BT-0" required>
                    </div>
                    <span class="field-error" id="err-sn">Please enter your student number.</span>
                </div>

                <div class="field full">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <span class="icon"></span>
                        <input type="text" name="fullname" id="fullname"
                               placeholder="Last Name, First Name M.I." required>
                    </div>
                    <span class="field-error" id="err-fn">Please enter your full name.</span>
                </div>

                <div class="field full">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <span class="icon">✉️</span>
                        <input type="email" name="email" id="email"
                               placeholder="yourname@iskolarngbayan.pup.edu.ph" required>
                    </div>
                    <span class="field-hint">Use your PUP institutional email if possible.</span>
                    <span class="field-error" id="err-em">Please enter a valid email.</span>
                </div>
            </div>

            <button type="button" class="btn-primary" onclick="goStep2()">Continue →</button>
        </div>

        <!-- STEP 2: Password -->
        <div class="form-step" id="step2">
            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="icon"></span>
                    <input type="password" name="password" id="password"
                           placeholder="Create a strong password" required oninput="checkStrength()">
                    <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁</button>
                </div>
                <div class="strength-bar">
                    <div class="strength-seg" id="s1"></div>
                    <div class="strength-seg" id="s2"></div>
                    <div class="strength-seg" id="s3"></div>
                    <div class="strength-seg" id="s4"></div>
                </div>
                <div class="strength-label" id="strength-label">Enter a password</div>
                <span class="field-error" id="err-pw">Password must be at least 8 characters.</span>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <span class="icon"></span>
                    <input type="password" name="confirm_password" id="confirm_password"
                           placeholder="Re-enter your password" required oninput="checkMatch()">
                    <button type="button" class="toggle-pw" onclick="togglePw('confirm_password', this)">👁</button>
                </div>
                <span class="field-error" id="err-cp">Passwords do not match.</span>
                <span class="field-hint" id="match-ok" style="color:var(--success);display:none;">✅ Passwords match!</span>
            </div>

            <div class="check-field">
                <input type="checkbox" id="terms" required>
                <label for="terms">
                    I agree to the <a href="terms.php">Terms of Use</a> and <a href="privacy.php">Privacy Policy</a> of PUP LAFS.
                </label>
            </div>
            <span class="field-error" id="err-terms">You must agree to the terms.</span>

            <div class="btn-row" style="margin-top:16px;">
                <button type="button" class="btn-secondary" onclick="goStep1()">← Back</button>
                <button type="submit" class="btn-primary" onclick="return validateStep2()">Create Account</button>
            </div>
        </div>

    </form>

    <div class="login-link">
        Already have an account? <a href="index.php">Sign In</a>
    </div>
</div>

<!-- RIGHT PANEL -->
<div class="right">
    <div class="right-bg"></div>
    <div class="right-overlay"></div>
    <div class="right-content">
        <span class="big-icon">🔍</span>
        <h2>Lost Something?<br>We'll Help You Find It.</h2>
        <div class="gold-bar"></div>
        <p>PUP's Lost & Found System connects students with their missing belongings quickly and securely.</p>

        <div class="features">
            <div class="feature">
                <div class="feature-icon">📸</div>
                <span>Browse photo gallery of found items</span>
            </div>
            <div class="feature">
                <div class="feature-icon">🏷️</div>
                <span>Report and track lost items easily</span>
            </div>
            <div class="feature">
                <div class="feature-icon">🔔</div>
                <span>Get notified when your item is found</span>
            </div>
            <div class="feature">
                <div class="feature-icon">🔐</div>
                <span>Secure & exclusive for PUP students</span>
            </div>
        </div>
    </div>
</div>

<script>
    // ----- STEP NAVIGATION -----
    function goStep2() {
        const sn   = document.getElementById('student_number');
        const fn   = document.getElementById('fullname');
        const em   = document.getElementById('email');
        let valid  = true;

        if (!sn.value.trim()) { showErr('err-sn', sn); valid = false; } else hideErr('err-sn', sn);
        if (!fn.value.trim()) { showErr('err-fn', fn); valid = false; } else hideErr('err-fn', fn);
        if (!em.value.trim() || !em.validity.valid) { showErr('err-em', em); valid = false; } else hideErr('err-em', em);

        if (!valid) return;

        document.getElementById('step1').classList.remove('active');
        document.getElementById('step2').classList.add('active');

        // Update indicators
        document.getElementById('step1-ind').classList.remove('active');
        document.getElementById('step1-ind').classList.add('done');
        document.getElementById('step1-ind').querySelector('.step-num').textContent = '✓';
        document.getElementById('line1').classList.add('done');
        document.getElementById('step2-ind').classList.add('active');
    }

    function goStep1() {
        document.getElementById('step2').classList.remove('active');
        document.getElementById('step1').classList.add('active');

        document.getElementById('step2-ind').classList.remove('active');
        document.getElementById('step1-ind').classList.add('active');
        document.getElementById('step1-ind').classList.remove('done');
        document.getElementById('step1-ind').querySelector('.step-num').textContent = '1';
        document.getElementById('line1').classList.remove('done');
    }

    function validateStep2() {
        const pw  = document.getElementById('password');
        const cp  = document.getElementById('confirm_password');
        const trm = document.getElementById('terms');
        let valid = true;

        if (pw.value.length < 8) { showErr('err-pw', pw); valid = false; } else hideErr('err-pw', pw);
        if (pw.value !== cp.value) { showErr('err-cp', cp); valid = false; } else hideErr('err-cp', cp);
        if (!trm.checked) { document.getElementById('err-terms').style.display = 'block'; valid = false; }
        else { document.getElementById('err-terms').style.display = 'none'; }

        return valid;
    }

    // ----- HELPERS -----
    function showErr(id, input) {
        document.getElementById(id).style.display = 'block';
        if (input) input.classList.add('error');
    }

    function hideErr(id, input) {
        document.getElementById(id).style.display = 'none';
        if (input) { input.classList.remove('error'); input.classList.add('valid'); }
    }

    function togglePw(id, btn) {
        const inp = document.getElementById(id);
        if (inp.type === 'password') { inp.type = 'text';     btn.textContent = '🙈'; }
        else                          { inp.type = 'password'; btn.textContent = '👁'; }
    }

    // ----- PASSWORD STRENGTH -----
    function checkStrength() {
        const pw  = document.getElementById('password').value;
        const segs = [document.getElementById('s1'), document.getElementById('s2'),
                      document.getElementById('s3'), document.getElementById('s4')];
        const label = document.getElementById('strength-label');

        let score = 0;
        if (pw.length >= 8)             score++;
        if (/[A-Z]/.test(pw))           score++;
        if (/[0-9]/.test(pw))           score++;
        if (/[^A-Za-z0-9]/.test(pw))   score++;

        const colors = ['#ef4444','#f97316','#eab308','#16a34a'];
        const labels = ['Weak','Fair','Good','Strong'];

        segs.forEach((s, i) => {
            s.style.background = i < score ? colors[score - 1] : 'var(--border)';
        });

        label.textContent = pw.length === 0 ? 'Enter a password' : labels[score - 1] || 'Weak';
        label.style.color = pw.length === 0 ? 'var(--muted)' : colors[score - 1];
    }

    function checkMatch() {
        const pw = document.getElementById('password').value;
        const cp = document.getElementById('confirm_password').value;
        const ok = document.getElementById('match-ok');
        const er = document.getElementById('err-cp');

        if (cp.length === 0) { ok.style.display = 'none'; er.style.display = 'none'; return; }

        if (pw === cp) {
            ok.style.display = 'block';
            er.style.display = 'none';
            document.getElementById('confirm_password').classList.remove('error');
            document.getElementById('confirm_password').classList.add('valid');
        } else {
            ok.style.display = 'none';
            er.style.display = 'block';
            document.getElementById('confirm_password').classList.add('error');
            document.getElementById('confirm_password').classList.remove('valid');
        }
    }
</script>

</body>
</html>
