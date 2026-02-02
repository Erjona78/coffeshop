<?php
require_once 'init.php';
$pageTitle = 'About Us - Lutova Caffe Shop';
$heading = $content->get('about', 'heading') ?: 'What makes our coffe special?';
$content1 = $content->get('about', 'content1') ?: 'A cup of Chance Brew is special because it feels like a tiny adventure in your day.';
$content2 = $content->get('about', 'content2') ?: 'And what makes it even better is how it lingers with you afterward.';
require_once 'includes/header.php';
?>
<section class="about" id="about">
<h1 class="heading"> <span>about</span> us </h1>
<div class="row">
<div class="image">
<img src="aboutus.webp" alt="About us">
</div>
<div class="content">
<h3><?= htmlspecialchars($heading) ?></h3>
<p><?= nl2br(htmlspecialchars($content1)) ?></p>
<p><?= nl2br(htmlspecialchars($content2)) ?></p>
<a href="index.php#menu" class="btn">learn more</a>
</div>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>
