<?php
session_start();
require 'config/db.php';

// Kama tayari ameingia, mpeleke moja kwa moja dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'login';

    if ($mode === 'register') {
        $full_name = trim($_POST['full_name'] ?? '');
        $reg_number = strtoupper(trim($_POST['reg_number'] ?? ''));
        $password_raw = $_POST['password'] ?? '';
        $program = trim($_POST['program'] ?? '');
        $selected_interests = $_POST['interests'] ?? [];

        if ($full_name === '' || $reg_number === '' || $password_raw === '' || $program === '' || empty($selected_interests)) {
            $error = "Tafadhali jaza taarifa zote na uchague angalau course/interest moja.";
        } else {
            // Safisha na unganisha interests kuwa string mfano: "Programming,Networking,Systems"
            $clean_interests = array_map(function($item) {
                return trim($item);
            }, $selected_interests);
            $interests_str = implode(',', $clean_interests);

            // Hakiki kama reg_number tayari ipo
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE reg_number = ?");
            $checkStmt->execute([$reg_number]);

            if ($checkStmt->fetch()) {
                $error = "Registration number '$reg_number' tayari imesajiliwa. Tumia Sign In.";
            } else {
                $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);
                $insertStmt = $pdo->prepare("INSERT INTO users (full_name, reg_number, password, program, interests) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->execute([$full_name, $reg_number, $password_hash, $program, $interests_str]);
                $success = "Akaunti imefunguliwa kikamilifu! Sasa unaweza ku-Sign In.";
            }
        }
    } elseif ($mode === 'login') {
        $reg_number = strtoupper(trim($_POST['reg_number'] ?? ''));
        $password_raw = $_POST['password'] ?? '';

        if ($reg_number === '' || $password_raw === '') {
            $error = "Weka Registration Number na Password yako.";
        } else {
            $stmt = $pdo->prepare("SELECT id, full_name, reg_number, password, program, interests FROM users WHERE reg_number = ?");
            $stmt->execute([$reg_number]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password_raw, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['reg_number'] = $user['reg_number'];
                $_SESSION['program'] = $user['program'];
                $_SESSION['interests'] = $user['interests'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Registration Number au Password si sahihi mwanangu.";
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
    <title>SmartLib AI - Sign In & Sign Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .tab-btn {
            flex: 1;
            padding: 0.7rem;
            border: 1px solid var(--glass-border);
            background: rgba(15, 23, 42, 0.6);
            color: var(--text-muted);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        .tab-btn.active {
            background: var(--accent);
            color: #0f172a;
            border-color: var(--accent);
        }
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-top: 0.4rem;
        }
        .checkbox-pill {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid var(--glass-border);
            padding: 0.4rem 0.7rem;
            border-radius: 20px;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: #fca5a5;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--success);
            color: #6ee7b7;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🧠 SmartLib AI</div>
        <span style="color: var(--text-muted); font-size: 0.85rem;">Intelligent Book Recommendation System</span>
    </nav>

    <div class="glass-panel">
        <div class="auth-tabs">
            <button type="button" class="tab-btn active" id="showLoginBtn" onclick="switchAuth('login')">Sign In</button>
            <button type="button" class="tab-btn" id="showRegisterBtn" onclick="switchAuth('register')">Sign Up (New Student)</button>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- SIGN IN FORM -->
        <form method="POST" id="loginForm">
            <input type="hidden" name="mode" value="login">
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg_number" class="form-control" placeholder="Mfano: ATC/ICT/2026/001" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Weka password yako" required>
            </div>
            <button type="submit" class="btn btn-primary">Ingia Kwenye Mfumo 🚀</button>
        </form>

        <!-- SIGN UP FORM -->
        <form method="POST" id="registerForm" style="display: none;">
            <input type="hidden" name="mode" value="register">
            <div class="form-group">
                <label>Jina Kamili (Full Name)</label>
                <input type="text" name="full_name" class="form-control" placeholder="Mfano: Isaac Isack" required>
            </div>
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg_number" class="form-control" placeholder="Mfano: ATC/ICT/2026/001" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Tengeneza password imara" required>
            </div>
            <div class="form-group">
                <label>Program Yako</label>
                <select name="program" id="programSelect" class="form-control" onchange="updateInterestOptions()" required>
                    <option value="ICT">Information Technology (ICT)</option>
                    <option value="Civil">Civil Engineering</option>
                    <option value="Electrical">Electrical Engineering</option>
                    <option value="Business">Business Administration</option>
                </select>
            </div>
            <div class="form-group">
                <label>Chagua Courses / Interests Zako (Mfumo utapendekeza vitabu hivi)</label>
                <div class="checkbox-group" id="interestsContainer">
                    <!-- Hujazwa na JS kulingana na program iliyochaguliwa -->
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Fungua Akaunti ✅</button>
        </form>
    </div>

    <script>
        const programCourses = {
            "ICT": ["Programming", "Networking", "Systems"],
            "Civil": ["Structural Analysis", "Surveying", "Geotechnical"],
            "Electrical": ["Circuit Theory", "Power Systems", "Embedded Systems"],
            "Business": ["Accounting", "Marketing", "Management"]
        };

        function switchAuth(mode) {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const loginBtn = document.getElementById('showLoginBtn');
            const registerBtn = document.getElementById('showRegisterBtn');

            if (mode === 'login') {
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
                loginBtn.classList.add('active');
                registerBtn.classList.remove('active');
            } else {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                registerBtn.classList.add('active');
                loginBtn.classList.remove('active');
                updateInterestOptions();
            }
        }

        function updateInterestOptions() {
            const program = document.getElementById('programSelect').value;
            const container = document.getElementById('interestsContainer');
            const courses = programCourses[program] || ["General"];

            container.innerHTML = '';
            courses.forEach((course, idx) => {
                const label = document.createElement('label');
                label.className = 'checkbox-pill';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'interests[]';
                checkbox.value = course;
                if (idx === 0) checkbox.checked = true;

                label.appendChild(checkbox);
                label.appendChild(document.createTextNode(' ' + course));
                container.appendChild(label);
            });
        }

        // Hakikisha form sahihi inawaka ikiwa kuna ujumbe wa usajili au kosa la register
        <?php if ($success !== '' || (isset($_POST['mode']) && $_POST['mode'] === 'register' && $error !== '')): ?>
            switchAuth('<?= $success !== '' ? 'login' : 'register' ?>');
        <?php endif; ?>
    </script>
</body>
</html>