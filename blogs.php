<?php
require_once 'init.php';
$pageTitle = 'Blogs - Lutova Caffe Shop';
$blogs = $blog->getAll();
require_once 'includes/header.php';
?>
<section class="blogs" id="blogs">
<h1 class="heading"> our <span>blogs</span> </h1>
<div class="box-container">
<?php foreach ($blogs as $b): ?>
<div class="box">
<div class="image">
<img src="<?= htmlspecialchars($b['image'] ?? 'coffe1.jpg') ?>" alt="">
</div>
<div class="content">
<a href="#" class="title"><?= htmlspecialchars($b['title']) ?></a>
<span> by <?= htmlspecialchars($b['author'] ?? 'admin') ?> / <?= date('d M, Y', strtotime($b['created_at'])) ?> </span>
<p><?= htmlspecialchars($b['excerpt'] ?? '') ?></p>
<a href="#" class="btn">read more</a>
</div>
</div>
<?php endforeach; ?>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>
