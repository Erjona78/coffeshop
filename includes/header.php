<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Lutova Caffe Shop') ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="style.css">
<?= $extraHead ?? '' ?>
</head>
<body>

<header class="header">
<a href="index.php" class="logo">
<img src="coffeshoplogo.jpg" alt="Lutova Caffe Shop"/>
</a>
<nav class="navbar">
<a href="index.php#home">home</a>
<a href="about.php#about">about</a>
<a href="index.php#menu">menu</a>
<a href="index.php#products">products</a>
<a href="index.php#review">review</a>
<a href="contact.php#contact">contact</a>
<a href="blogs.php#blogs">blogs</a>
<?php if ($auth->isAdmin()): ?>
<a href="admin/dashboard.php">dashboard</a>
<?php endif; ?>
</nav>
<div class="icons">
<div class="fas fa-bars" id="menu-btn"></div>
<?php if ($auth->isLoggedIn()): ?>
<span class="fas fa-user" style="font-size:2rem;color:#fff;margin-left:2rem;"></span>
<span style="color:#fff;font-size:1.4rem;"><?= htmlspecialchars($_SESSION['username']) ?></span>
<a href="logout.php" style="color:#d3ad7f;margin-left:1rem;">Dil</a>
<?php else: ?>
<a href="login.php" style="color:#fff;margin-left:2rem;">Hyr</a>
<a href="register.php" style="color:#fff;margin-left:1rem;">Regjistrohu</a>
<?php endif; ?>
</div>
</header>
