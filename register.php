<?php
require_once 'init.php';
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->register($_POST);
    if ($result['success']) {
        header('Location: login.php?registered=1');
        exit;
    }
    $errors = $result['errors'];
}
$pageTitle = 'Regjistrohu - Lutova Caffe Shop';
require_once 'includes/header.php';
?>
<section class="contact" id="contact" style="min-height:70vh;">
<h1 class="heading"> <span>Regjistrohu</span> </h1>
<div class="row" style="justify-content:center;">
<form action="" method="POST" style="max-width:400px;">
<h3>Krijo llogari</h3>
<?php foreach ($errors as $e): ?>
<p style="color:red;"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
<div class="inputBox">
<span class="fas fa-user"></span>
<input type="text" name="full_name" placeholder="Emri i plote" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
</div>
<div class="inputBox">
<span class="fas fa-user"></span>
<input type="text" name="username" placeholder="Emri perdoruesit" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
</div>
<div class="inputBox">
<span class="fas fa-envelope"></span>
<input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
</div>
<div class="inputBox">
<span class="fas fa-lock"></span>
<input type="password" name="password" placeholder="Fjalekalimi" required>
</div>
<div class="inputBox">
<span class="fas fa-lock"></span>
<input type="password" name="password_confirmation" placeholder="Konfirmo fjalekalimin" required>
</div>
<input type="submit" value="Regjistrohu" class="btn">
<p style="color:#ccc;margin-top:1rem;">Ke llogari? <a href="login.php" style="color:#d3ad7f;">Hyr</a></p>
</form>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>
