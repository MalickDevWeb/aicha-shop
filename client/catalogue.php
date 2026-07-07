<?php
include "../config/db.php";
$search_query = trim($_GET['q'] ?? "");
include "../includes/header.php";

if ($search_query !== "") {
    $term = "%{$search_query}%";
    $stmt = $pdo->prepare("SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.nom LIKE ? OR p.description LIKE ? OR c.nom LIKE ? ORDER BY p.id DESC");
    $stmt->execute([$term, $term, $term]);
} else {
    $stmt = $pdo->query("SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");
}
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="shop-section">

  <div class="shop-title">
    <h1>Notre Collection</h1>

    <p>
      Découvrez nos vêtements, chaussures et accessoires pour homme.
    </p>
  </div>

  <div class="shop-controls">
      <div class="filter-group">
          <label for="catalogue-search">Recherche en direct</label>
          <input type="text" id="catalogue-search" placeholder="Rechercher un produit...">
      </div>
      <div class="filter-group">
          <label for="catalogue-category">Catégorie</label>
          <select id="catalogue-category">
              <option value="toutes">Toutes les catégories</option>
              <?php foreach ($categories as $categorie): ?>
                  <option value="<?php echo htmlspecialchars(strtolower($categorie['nom'])); ?>"><?php echo htmlspecialchars($categorie['nom']); ?></option>
              <?php endforeach; ?>
          </select>
      </div>
      <div class="filter-group">
          <label for="catalogue-price">Fourchette de prix</label>
          <select id="catalogue-price">
              <option value="all">Tous les prix</option>
              <option value="0-10000">0 - 10 000 FCFA</option>
              <option value="10001-30000">10 001 - 30 000 FCFA</option>
              <option value="30001-999999">30 001+ FCFA</option>
          </select>
      </div>
  </div>

  <div class="products-grid">
    <?php if (count($produits) > 0): ?>
      <?php foreach ($produits as $produit): ?>
        <div class="product-card" data-name="<?php echo strtolower(htmlspecialchars($produit["nom"])); ?>" data-category="<?php echo htmlspecialchars(strtolower($produit["categorie"] ?? 'toutes')); ?>" data-price="<?php echo htmlspecialchars($produit["prix"]); ?>">
          <div class="product-image-container">
            <span class="product-badge">Top</span>
            <img src="../assets/images/<?php echo htmlspecialchars($produit["image"]); ?>"
              alt="<?php echo htmlspecialchars($produit["nom"]); ?>">
            <div class="quick-action">
              <button class="quick-action-btn" onclick="ajaxAddToCart(<?php echo $produit['id']; ?>, '<?php echo addslashes(htmlspecialchars($produit['nom'], ENT_QUOTES)); ?>', <?php echo $produit['prix']; ?>, '<?php echo $produit['image']; ?>')" title="Ajouter au panier"><i class="fa-solid fa-cart-shopping"></i></button>
              <a href="produit.php?id=<?php echo $produit["id"]; ?>" class="quick-action-btn" title="Voir les détails"><i class="fa-solid fa-eye"></i></a>
            </div>
          </div>
          <div class="product-info">
            <p class="product-category"><?php echo htmlspecialchars($produit["categorie"] ?? 'Autre'); ?></p>
            <h3><?php echo htmlspecialchars($produit["nom"]); ?></h3>
            <p class="prix">
              <?php echo number_format($produit["prix"], 0, ",", " "); ?> FCFA
            </p>
            <a href="produit.php?id=<?php echo $produit["id"]; ?>" class="shop-btn">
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

<?php include '../includes/footer.php'; ?>
