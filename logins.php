<?php
// admin/login.php
session_start();
require_once __DIR__ . '/../db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $err = 'Please enter email and password.';
    } else {
        $stmt = $mysqli->prepare("SELECT id, name, password FROM admins WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res && password_verify($pass, $res['password'])) {
            $_SESSION['admin_id'] = (int)$res['id'];
            $_SESSION['admin_name'] = $res['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $err = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login — HMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f5f7fb} .card{border-radius:12px}</style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card p-4 shadow-sm" style="width:420px">
    <h4 class="mb-3">HMS Admin Login</h4>
    <?php if($err): ?>
      <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
    <?php endif; ?>
    <form method="post" novalidate>
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="d-flex justify-content-between align-items-center">
        <button class="btn btn-primary">Login</button>
        <a href="../" class="small">Back to site</a>
      </div>
    </form>
    <div class="mt-3 small text-muted">Use admin@example.com / Admin@123 (change in DB for production)</div>
  </div>
</div>
</body>
</html>
