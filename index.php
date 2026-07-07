<?php
include "config/db.php";
include "includes/header.php";

// Fetch popular products (limit 4)
$stmt = $pdo->query("SELECT * FROM produits ORDER BY id DESC LIMIT 4");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ================= HERO SECTION ================= -->

<section class="hero-split">

    <div class="hero-left">

        <h1>
            Bienvenue chez <br>
            AISHA_STORE
        </h1>

        <h3 class="hero-italic">
            L’élégance masculine moderne.
        </h3>

        <a href="client/catalogue.php" class="btn-outline">
            Découvrir la Collection
        </a>

    </div>

    <div class="hero-right">

        <img src="assets/images/hero2.jpeg" alt="Mode masculine">

    </div>

</section>

<!-- ================= CATEGORIES ================= -->


<section class="categories">

    <h2>Nos Catégories</h2>

    <div class="categories-grid">

        <!-- CARD 1 -->

        <div class="cat-card">

            <img src="assets/images/gbubu.jpg" alt="">

            <h3>Vêtements</h3>

        </div>

        <!-- CARD 2 -->

        <div class="cat-card">

            <img src="assets/images/shoes0.jpeg" alt="Chaussures">

            <h3>Chaussures</h3>

        </div>

        <!-- CARD 3 -->

        <div class="cat-card">

            <img src="assets/images/montre1.jpg" alt="Montres">

            <h3>Montres</h3>

        </div>

        <!-- CARD 4 -->

        <div class="cat-card">

            <img src="assets/images/access.jpeg" alt="Accessoires">

            <h3>Accessoires</h3>

        </div>

    </div>

</section>

<!-- ================= PRODUITS ================= -->

<section class="shop-section">

    <div class="shop-title">

        <h1>Produits Populaires</h1>

        <p>
            Découvrez les articles les plus appréciés.
        </p>

    </div>

    <div class="products-grid">
        <?php if(count($produits) > 0): ?>
            <?php foreach($produits as $produit): ?>
                <div class="product-card">
                    <div class="product-image-container">
                        <span class="product-badge">Top</span>
                        <img src="assets/images/<?php echo htmlspecialchars($produit["image"]); ?>" alt="<?php echo htmlspecialchars($produit["nom"]); ?>">
                        <div class="quick-action">
                            <button class="quick-action-btn" onclick="ajaxAddToCart(<?php echo $produit['id']; ?>, '<?php echo addslashes(htmlspecialchars($produit['nom'], ENT_QUOTES)); ?>', <?php echo $produit['prix']; ?>, '<?php echo $produit['image']; ?>')" title="Ajouter au panier"><i class="fa-solid fa-cart-shopping"></i></button>
                            <a href="client/produit.php?id=<?php echo $produit["id"]; ?>" class="quick-action-btn" title="Voir les détails"><i class="fa-solid fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($produit["nom"]); ?></h3>
                        <p class="prix">
                            <?php echo number_format($produit["prix"], 0, ",", " "); ?> FCFA
                        </p>
                        <a href="client/produit.php?id=<?php echo $produit["id"]; ?>" class="shop-btn">
                            Acheter maintenant
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun produit disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
