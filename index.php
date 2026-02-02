<?php
require_once 'init.php';
$pageTitle = 'Lutova Caffe Shop - Home';

$homeTitle = $content->get('home', 'title') ?: 'Online Coffeshop Website';
$homeSubtitle = $content->get('home', 'subtitle') ?: 'Lutova Caffe Shop provides you with the best coffe with cheap prices in town.';
$menuItems = $menu->getAll();
$products = $product->getAll();
$reviews = $review->getAll();
$blogs = array_slice($blog->getAll(), 0, 3);

require_once 'includes/header.php';
?>

<section class="home" id="home" style="background: url('coffewbackground.jpg') no-repeat center center; background-size: cover;">
<div class="content">
<h3><?= htmlspecialchars($homeTitle) ?></h3>
<p><?= htmlspecialchars($homeSubtitle) ?></p>
<a href="#menu" class="btn">Order now</a>
</div>
</section>

<section class="about" id="about">
<h1 class="heading"> <span>about</span> us </h1>
<div class="row">
<div class="image">
<img src="aboutus.webp" alt="About us">
</div>
<div class="content">
<h3><?= htmlspecialchars($content->get('about', 'heading') ?: 'What makes our coffe special?') ?></h3>
<p><?= nl2br(htmlspecialchars($content->get('about', 'content1') ?: 'A cup of Chance Brew is special...')) ?></p>
<p><?= nl2br(htmlspecialchars($content->get('about', 'content2') ?: 'And what makes it even better...')) ?></p>
<a href="#menu" class="btn">learn more</a>
</div>
</div>
</section>

<section class="menu" id="menu">
<h1 class="heading"> our <span>menu</span> </h1>
<div class="box-container">
<?php foreach ($menuItems as $item): ?>
<div class="box">
<img src="<?= htmlspecialchars($item['image'] ?? 'coffe.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>">
<h3><?= htmlspecialchars($item['name']) ?></h3>
<p class="desc"><?= htmlspecialchars($item['description'] ?? '') ?></p>
<div class="price">$<?= number_format($item['price'], 2) ?> <?php if ($item['old_price']): ?><span>$<?= number_format($item['old_price'], 2) ?></span><?php endif; ?></div>
<a href="#" class="btn">add to cart</a>
</div>
<?php endforeach; ?>
</div>
</section>

<section class="products" id="products">
<h1 class="heading"> our <span>products</span> </h1>
<div class="box-container">
<?php foreach ($products as $item): ?>
<div class="box">
<div class="icons">
<a href="#" class="fas fa-shopping-cart"></a>
<a href="#" class="fas fa-heart"></a>
<a href="#" class="fas fa-eye"></a>
</div>
<div class="image">
<img src="<?= htmlspecialchars($item['image'] ?? 'product1.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>">
</div>
<div class="content">
<h3><?= htmlspecialchars($item['name']) ?></h3>
<div class="stars">
<?php for ($i = 0; $i < 5; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
</div>
<div class="price">$<?= number_format($item['price'], 2) ?> <span>$<?= number_format($item['old_price'] ?? $item['price'], 2) ?></span></div>
</div>
</div>
<?php endforeach; ?>
</div>
</section>

<section class="review" id="review">
<h1 class="heading"> customer's <span>review</span> </h1>
<div class="box-container">
<?php foreach ($reviews as $r): ?>
<div class="box">
<img src="quote.jpg" alt="" class="quote">
<p><?= htmlspecialchars($r['review_text']) ?></p>
<img src="<?= htmlspecialchars($r['image'] ?? 'person1.jpg') ?>" class="user" alt="">
<h3><?= htmlspecialchars($r['customer_name']) ?></h3>
<div class="stars">
<?php for ($i = 0; $i < min($r['stars'], 5); $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
</div>
</div>
<?php endforeach; ?>
</div>
</section>

<section class="blogs" id="blogs">
<h1 class="heading"> our <span>blogs</span> </h1>
<div class="box-container">
<?php foreach ($blogs as $b): ?>
<div class="box">
<div class="image">
<img src="<?= htmlspecialchars($b['image'] ?? 'coffe1.jpg') ?>" alt="">
</div>
<div class="content">
<a href="blogs.php" class="title"><?= htmlspecialchars($b['title']) ?></a>
<span> by <?= htmlspecialchars($b['author'] ?? 'admin') ?> / <?= date('d M, Y', strtotime($b['created_at'])) ?> </span>
<p><?= htmlspecialchars($b['excerpt'] ?? '') ?></p>
<a href="blogs.php" class="btn">read more</a>
</div>
</div>
<?php endforeach; ?>
</div>
</section>

<?php require_once 'includes/footer.php'; ?>
