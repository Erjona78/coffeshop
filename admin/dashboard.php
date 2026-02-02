<?php
require_once dirname(__DIR__) . '/init.php';
$auth->requireAdmin();
$pageTitle = 'Dashboard - Lutova Caffe Shop';

$contacts = $contactModel->getAll();
$menuCount = count($menu->getAll());
$productCount = count($product->getAll());
$blogCount = count($blog->getAll());
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: 'Segoe UI', sans-serif; background: #1a1a1a; color: #fff; padding: 2rem; }
a { color: #d3ad7f; text-decoration: none; }
a:hover { text-decoration: underline; }
h1 { margin-bottom: 2rem; color: #d3ad7f; }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
.stat-box { background: #2a2a2a; padding: 1.5rem; border-radius: 8px; text-align: center; }
.stat-box span { font-size: 2rem; color: #d3ad7f; }
table { width: 100%; border-collapse: collapse; background: #2a2a2a; border-radius: 8px; overflow: hidden; }
th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #444; }
th { background: #333; color: #d3ad7f; }
.btn { display: inline-block; padding: 0.5rem 1rem; background: #d3ad7f; color: #000; border-radius: 4px; margin-top: 1rem; }
.btn:hover { background: #c49b6a; }
</style>
</head>
<body>
<h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
<p><a href="../index.php">&larr; Kthehu ne faqen kryesore</a></p>

<div class="stats">
<div class="stat-box"><span><?= $menuCount ?></span><br>Menu Items</div>
<div class="stat-box"><span><?= $productCount ?></span><br>Produkte</div>
<div class="stat-box"><span><?= $blogCount ?></span><br>Blogje</div>
<div class="stat-box"><span><?= count($contacts) ?></span><br>Mesazhe Kontakti</div>
</div>

<h2 style="margin:2rem 0 1rem;">Mesazhet nga forma e kontaktit</h2>
<?php if (empty($contacts)): ?>
<p style="color:#888;">Nuk ka mesazhe.</p>
<?php else: ?>
<table>
<thead>
<tr><th>ID</th><th>Emri</th><th>Email</th><th>Telefoni</th><th>Mesazhi</th><th>Data</th></tr>
</thead>
<tbody>
<?php foreach ($contacts as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= htmlspecialchars($c['name']) ?></td>
<td><?= htmlspecialchars($c['email']) ?></td>
<td><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
<td><?= htmlspecialchars(mb_substr($c['message'] ?? '', 0, 50)) ?>...</td>
<td><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</body>
</html>
