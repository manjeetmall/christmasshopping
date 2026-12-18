<?php require_once __DIR__.'/config.php'; $base = $base ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title ?? $site['domain'].' | Christmas Decor, Lights & Gifts in the USA') ?></title>
<meta name="description" content="<?= htmlspecialchars($desc ?? 'Shop Christmas trees, lights, ornaments and gifts. Transparent prices in USD, clear shipping and a 30-day return policy.') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="shortcut icon" href="/assets/img/img1.png" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="topbar">🎄 Free shipping on US orders over $75 &nbsp;•&nbsp; 30-day easy returns &nbsp;•&nbsp; Secure checkout</div>
<header class="nav">
  <div class="wrap nav-in">
    <a class="logo" href="index.php">🎅 Christmas<span>Shopping</span></a>
    <button class="burger" id="burger" aria-label="Menu">☰</button>
    <nav id="menu">
      <a href="index.php#home">Home</a>
      <a href="index.php#about">About</a>
      <a href="index.php#products">Shop &amp; Pricing</a>
      <a href="index.php#faq">FAQ</a>
      <a href="index.php#contact">Contact</a>
    </nav>
    <button class="cart-btn" id="cartBtn">🛒 Cart <b id="cartCount">0</b></button>
  </div>
</header>
