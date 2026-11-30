<?php
require __DIR__ . '/config/db.php';
session_start();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password'])) {
        // set session (remove password)
        unset($u['password']);
        $_SESSION['user'] = $u;
        header('Location: /dprd-portal/admin/dashboard.php');
        exit;
    } else {
        $err = "Username atau password salah.";
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="row" style="margin-top:30px;">
    <div class="col s12 m6 offset-m3">
        <div class="card">
            <div class="card-content">
                <h5>Login Admin / Petugas</h5>
                <?php if ($err): ?>
                    <div class="card-panel red lighten-5" style="color:#c62828;"><?php echo $err; ?></div>
                <?php endif; ?>
                
                <form method="POST" autocomplete="off">
                    <div class="input-field">
                        <input id="username" name="username" type="text" required>
                        <label for="username">Username</label>
                    </div>
                    <div class="input-field">
                        <input id="password" name="password" type="password" required>
                        <label for="password">Password</label>
                    </div>
                    <button class="btn" type="submit">Login</button>
                    <a href="/dprd-portal/index.php" class="btn-flat">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof M !== 'undefined') {
            M.updateTextFields();
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>