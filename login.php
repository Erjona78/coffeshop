<?php
require_once 'init.php';
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($result['success']) {
        header('Location: ' . ($result['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
        exit;
    }
    $errors = $result['errors'];
}
$pageTitle = 'Hyr - Lutova Caffe Shop';
require_once 'includes/header.php';
?>
<section class="contact" id="contact" style="min-height:70vh;">
<h1 class="heading"> <span>Hyr</span> </h1>
<div class="row" style="justify-content:center;">
<form action="" method="POST" style="max-width:400px;">
<h3>Identifikohu</h3>
<?php foreach ($errors as $e): ?>
<p style="color:red;"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
<div class="inputBox">
<span class="fas fa-envelope"></span>
<input type="email" name="email" placeholder="Email" required>
</div>
<div class="inputBox">
<span class="fas fa-lock"></span>
<input type="password" name="password" placeholder="Fjalekalimi" required>
</div>
<input type="submit" value="Hyr" class="btn">
<p style="color:#ccc;margin-top:1rem;">Nuk ke llogari? <a href="register.php" style="color:#d3ad7f;">Regjistrohu</a></p>
</form>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>
