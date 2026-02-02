<?php
require_once 'init.php';
$pageTitle = 'Contact - Lutova Caffe Shop';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new Validator();
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'message' => trim($_POST['message'] ?? '')
    ];
    if ($validator->validate(['name' => 'required', 'email' => 'required|email'], $data)) {
        $contactModel->create($data);
        $success = true;
    } else {
        $errors = $validator->getErrors();
    }
}

require_once 'includes/header.php';
?>
<section class="contact" id="contact">
<h1 class="heading"> <span>contact</span> us </h1>
<div class="row">
<div class="map">
<img src="map.png" alt="map">
</div>
<form action="" method="POST">
<h3>get in touch</h3>
<?php if ($success): ?>
<p style="color:green;padding:1rem;">Mesazhi u dergua me sukses!</p>
<?php endif; ?>
<?php foreach ($errors as $e): ?>
<p style="color:red;"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
<div class="inputBox">
<span class="fas fa-user"></span>
<input type="text" name="name" placeholder="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
</div>
<div class="inputBox">
<span class="fas fa-envelope"></span>
<input type="email" name="email" placeholder="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
</div>
<div class="inputBox">
<span class="fas fa-phone"></span>
<input type="text" name="phone" placeholder="number" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
</div>
<div class="inputBox">
<span class="fas fa-comment"></span>
<textarea name="message" placeholder="message" rows="4" style="width:100%;border:none;background:none;"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
</div>
<input type="submit" value="contact now" class="btn">
</form>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>
