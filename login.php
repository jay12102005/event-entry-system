<?php
<<<<<<< HEAD
require_once 'config.php'; // config.php already starts the session

// If already logged in, redirect to entry page
// Removed auto-redirect; always show login form

// Process form submission
=======
require_once 'config.php';

>>>>>>> Side
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
<<<<<<< HEAD
            // Authentication successful
            $_SESSION['user_id'] = $user['id'];
=======
            $_SESSION['user_id']  = $user['id'];
>>>>>>> Side
            $_SESSION['username'] = $username;
            header('Location: entry.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <title>Login – Sant Entry</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="glass-card" style="max-width:400px;margin:auto;margin-top:5rem;">
        <h2 style="text-align:center;">Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= sanitize($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Log In</button>
        </form>
    </div>
=======
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Sant Seva Report</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">

<!-- Background Image: Desktop = MH 039 B, Mobile = MH 041 -->
<style>
.login-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    filter: brightness(0.38) saturate(0.8);
    background: url('MH%20039%20B%20(12%20X%2018)%20Landscape.webp') center center / cover no-repeat;
}
@media (max-width: 600px) {
    .login-bg {
        filter: brightness(0.38) saturate(0.8);
        background: url('MH%20041%20(12%20X%2018)%202.webp') center center / cover no-repeat;
    }
    .login-card {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-color: rgba(255,255,255,0.15) !important;
        box-shadow: none !important;
    }
    .login-logo h1 {
        color: #fff;
        -webkit-text-fill-color: #fff;
    }
    .login-logo p {
        color: rgba(255,255,255,0.7);
    }
}
.login-wrapper {
    position: relative;
    z-index: 2;
}
</style>
<div class="login-bg"></div>

<div class="login-wrapper">
    <!-- Logo -->
    <div class="login-logo">
        <div class="logo-icon">
            <i class="fa-solid fa-database"></i>
        </div>
        <h1>Sant Seva Report</h1>
        <p> Daily Seva Entry System</p>
    </div>

    <!-- Card -->
    <div class="login-card">
        <h2 style="
            font-size:1.05rem; font-weight:700;
            color:var(--text-primary); margin-bottom:1.5rem;
            text-align:center; letter-spacing:-0.01em;
        ">
            <i class="fa-solid fa-lock" style="color:var(--primary-light); margin-right:0.4rem;"></i>
            Sign in to your account
        </h2>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?= sanitize($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <div class="form-group">
                <label class="form-label" for="username">
                    <i class="fa-solid fa-user" style="margin-right:0.3rem;"></i>Username
                </label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Enter your username"
                    required
                    autocomplete="username"
                    value="<?= isset($_POST['username']) ? sanitize($_POST['username']) : '' ?>"
                >
            </div>

            <div class="form-group" style="margin-bottom:1.5rem;">
                <label class="form-label" for="password">
                    <i class="fa-solid fa-key" style="margin-right:0.3rem;"></i>Password
                </label>
                <div style="position:relative;">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                        style="padding-right:3rem;"
                    >
                    <button
                        type="button"
                        onclick="togglePwd()"
                        style="
                            position:absolute; right:0.75rem; top:50%;
                            transform:translateY(-50%);
                            background:none; border:none; cursor:pointer;
                            color:var(--text-muted); font-size:0.9rem;
                            transition:color 0.2s;
                            padding:0.25rem;
                        "
                        onmouseover="this.style.color='var(--primary-light)'"
                        onmouseout="this.style.color='var(--text-muted)'"
                        tabindex="-1"
                        title="Show/Hide password"
                    >
                        <i class="fa-solid fa-eye" id="pwdToggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:0.75rem;">
                <i class="fa-solid fa-right-to-bracket"></i>
                Sign In
            </button>
        </form>

        <p style="
            text-align:center; margin-top:1.25rem;
            font-size:0.8rem; color:var(--text-muted);
        ">
            <i class="fa-solid fa-shield-halved" style="margin-right:0.3rem;"></i>
            Secured access — authorised users only
        </p>
    </div>
</div>

<script>
function togglePwd() {
    const inp  = document.getElementById('password');
    const icon = document.getElementById('pwdToggleIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'fa-solid fa-eye';
    }
}
</script>

>>>>>>> Side
</body>
</html>
