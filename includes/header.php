<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AISHA_STORE</title>
<link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header>
  <a href="/index.php" class="logo">
    <img src="/assets/images/logo.png" alt="Logo">
    <span class="logo-name">AISHA_STORE</span>
  </a>
  
  <button class="mobile-menu-toggle" aria-expanded="false" aria-label="Ouvrir le menu mobile">
    <i class="fa-solid fa-bars"></i>
  </button>

  <nav class="main-nav">
    <a href="/index.php">Accueil</a>
    <a href="/client/catalogue.php">Shop</a>
    <a href="/about.php">About</a>
    <a href="/blog.php">Blog</a>
    <a href="/contact.php">Contact</a>
  </nav>

  <?php
    $cart_count = 0;
    if (isset($_SESSION["panier"])) {
        foreach ($_SESSION["panier"] as $item) {
            $cart_count += $item["quantite"];
        }
    }
?>
  <div class="header-left">
    <form action="/client/catalogue.php" method="GET">
      <input type="text" name="q" placeholder="Rechercher..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
      <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    
    <?php if(isset($_SESSION["user_id"])): ?>
        <?php if($_SESSION["is_admin"]): ?>
            <a href="/admin/dashboard.php" title="Dashboard Admin" style="color: var(--gold);"><i class="fa-solid fa-gauge-high"></i></a>
        <?php endif; ?>
        <a href="/client/mes_commandes.php" title="Mon Profil"><i class="fa-regular fa-user"></i></a>
        <a href="/auth/logout.php" title="Déconnexion"><i class="fa-solid fa-right-from-bracket"></i></a>
    <?php else: ?>
        <a href="/auth/connexion.php" title="Se connecter"><i class="fa-regular fa-user"></i></a>
    <?php endif; ?>
    
    <a href="/client/panier.php" style="position: relative;">
        <i class="fa-solid fa-cart-shopping"></i>
        <span id="cart-counter" style="position: absolute; top: -10px; right: -10px; background: var(--gold); color: var(--bg-color); font-size: 12px; font-weight: bold; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;"><?php echo $cart_count; ?></span>
    </a>
  </div>
</header>
<main>