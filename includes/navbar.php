<?php
// ============================================================
// Navbar Include – Sticky responsive navigation
// ============================================================

require_once __DIR__ . '/functions.php';

$cartCount     = getCartCount();
$wishlistCount = getWishlistCount();
$currentPage   = basename($_SERVER['PHP_SELF'], '.php');

// Nav links: [label, href, page-key]
$navLinks = [
    ['Home',       SITE_URL . '/index.php',      'index'],
    ['Products',   SITE_URL . '/products.php',   'products'],
    ['Categories', SITE_URL . '/categories.php', 'categories'],
    ['About',      SITE_URL . '/about.php',       'about'],
    ['Contact',    SITE_URL . '/contact.php',     'contact'],
];
?>
<!-- ============================================================
     Sticky Navbar
     ============================================================ -->
<header id="site-header">
  <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Main navigation">
    <div class="container">

      <!-- Brand Logo -->
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= SITE_URL ?>/index.php" aria-label="<?= SITE_NAME ?> Home">
        <div class="brand-icon">
          <i class="bi bi-bag-heart-fill"></i>
        </div>
        <span class="brand-name"><?= SITE_NAME ?></span>
      </a>

      <!-- Mobile Toggle -->
      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse" data-bs-target="#navbarMenu"
              aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Nav Links + Icons -->
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <?php foreach ($navLinks as [$label, $href, $key]): ?>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === $key ? 'active' : '' ?>"
                 href="<?= $href ?>"
                 <?= $currentPage === $key ? 'aria-current="page"' : '' ?>>
                <?= $label ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <!-- Action Icons (Cart + Wishlist) -->
        <div class="nav-actions d-flex align-items-center gap-2">

          <!-- Search (toggle) -->
          <button class="nav-icon-btn" id="searchToggle" aria-label="Search products" title="Search">
            <i class="bi bi-search"></i>
          </button>

          <!-- Wishlist -->
          <a href="<?= SITE_URL ?>/wishlist.php" class="nav-icon-btn position-relative" aria-label="Wishlist">
            <i class="bi bi-heart<?= $wishlistCount > 0 ? '-fill' : '' ?>"></i>
            <?php if ($wishlistCount > 0): ?>
              <span class="badge-count" id="wishlist-count" aria-label="<?= $wishlistCount ?> items in wishlist"><?= $wishlistCount ?></span>
            <?php else: ?>
              <span class="badge-count d-none" id="wishlist-count">0</span>
            <?php endif; ?>
          </a>

          <!-- Cart -->
          <a href="<?= SITE_URL ?>/cart.php" class="nav-icon-btn position-relative" aria-label="Shopping cart">
            <i class="bi bi-bag<?= $cartCount > 0 ? '-fill' : '' ?>"></i>
            <?php if ($cartCount > 0): ?>
              <span class="badge-count" id="cart-count" aria-label="<?= $cartCount ?> items in cart"><?= $cartCount ?></span>
            <?php else: ?>
              <span class="badge-count d-none" id="cart-count">0</span>
            <?php endif; ?>
          </a>

        </div><!-- /nav-actions -->
      </div><!-- /collapse -->
    </div><!-- /container -->
  </nav>

  <!-- Inline Search Bar -->
  <div id="search-bar-wrap" class="search-bar-wrap" aria-hidden="true">
    <div class="container">
      <form class="d-flex gap-2" action="<?= SITE_URL ?>/products.php" method="GET" role="search">
        <input class="form-control search-input" type="search" name="search"
               placeholder="Search products, brands, and more…"
               aria-label="Search products" autocomplete="off">
        <button class="btn btn-primary px-4" type="submit">
          <i class="bi bi-search me-1"></i> Search
        </button>
        <button class="btn btn-ghost" type="button" id="searchClose" aria-label="Close search">
          <i class="bi bi-x-lg"></i>
        </button>
      </form>
    </div>
  </div>

</header>
<!-- /Navbar -->

<!-- Cart Quick-View Sidebar Overlay -->
<div class="cart-overlay" id="cartOverlay" aria-hidden="true"></div>
