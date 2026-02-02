<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Validator.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/Content.php';
require_once __DIR__ . '/classes/Menu.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Review.php';
require_once __DIR__ . '/classes/Blog.php';
require_once __DIR__ . '/classes/Contact.php';

$auth = new Auth();
$content = new Content();
$menu = new Menu();
$product = new Product();
$review = new Review();
$blog = new Blog();
$contactModel = new Contact();
