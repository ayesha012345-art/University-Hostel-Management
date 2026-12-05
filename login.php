<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/layout.php';

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Invalid form session. Please try again.';
    } else {
        $user = post('username');
        $pass = $_POST['password'] ?? '';
        try {
            $st = db()->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
            $st->execute([$user]);
            $row = $st->fetch();
            if ($row && password_verify($pass, $row['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$row['id'];
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Wrong username or password.';
        } catch (PDOException $ex) {
            $error = 'Database error. Please try again later.';
        }
    }
}
page_top('Admin Login', 'Admin Login', 'Warden access only', '../');
?>
    <section class="container" style="max-width:500px;">
<?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>
      <form method="post" action="login.php">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <br><br><button type="submit" class="btn">Login</button>
      </form>
    </section>
<?php page_bottom(); ?>