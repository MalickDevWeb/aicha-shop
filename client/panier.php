<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../includes/header.php";

$panier = $_SESSION["panier"] ?? [];
$total = 0;
?>

<section class="panier-section" style="padding: 100px 5%; min-height: 70vh;">
    <div class="shop-title">
        <h1>Votre Panier</h1>
        <p>Finalisez votre commande en toute simplicité.</p>
    </div>

    <div class="panier-container" style="background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
        <div class="table-responsive">
            <table class="panier-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--surface-border); color: var(--gold);">
                        <th style="padding: 15px;">Produit</th>
                        <th style="padding: 15px;">Prix Unitaire</th>
                        <th style="padding: 15px;">Quantité</th>
                        <th style="padding: 15px;">Sous-total</th>
                        <th style="padding: 15px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($panier)): ?>
                        <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-muted);">Votre panier est vide.</td></tr>
                    <?php else: ?>
                        <?php foreach ($panier as $index => $item): 
                            $sousTotal = $item["prix"] * $item["quantite"];
                            $total += $sousTotal;
                        ?>
                            <tr style="border-bottom: 1px solid var(--surface-border);">
                                <td data-label="Produit" style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                    <img src="/assets/images/<?php echo htmlspecialchars($item["image"]); ?>" alt="<?php echo htmlspecialchars($item["nom"]); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                    <span style="font-weight: 500; font-size: 18px;"><?php echo htmlspecialchars($item["nom"]); ?></span>
                                </td>
                                <td data-label="Prix Unitaire" style="padding: 15px; color: var(--text-muted);"><?php echo number_format($item["prix"], 0, ",", " "); ?> FCFA</td>
                                <td data-label="Quantité" style="padding: 15px;">
                                    <span style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 8px;"><?php echo $item["quantite"]; ?></span>
                                </td>
                                <td data-label="Sous-total" style="padding: 15px; color: var(--gold); font-weight: bold;"><?php echo number_format($sousTotal, 0, ",", " "); ?> FCFA</td>
                                <td data-label="Action" style="padding: 15px;">
                                    <button onclick="ajaxRemoveFromCart(<?php echo $index; ?>)" style="background: red; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer;">X</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <h2 style="color: white; font-size: 28px;">Total : <span style="color: var(--gold);"><?php echo number_format($total, 0, ",", " "); ?></span> FCFA</h2>
            
            <?php if (!empty($panier)): ?>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="commande.php" class="buy-btn" style="padding: 15px 40px; font-size: 18px; text-decoration: none; display: inline-block;">
                        Valider la commande
                    </a>
                <?php else: ?>
                    <a href="../auth/connexion.php" class="buy-btn" style="padding: 15px 40px; font-size: 18px; text-decoration: none; display: inline-block; background: var(--text-muted); color: white;">
                        Connectez-vous pour valider
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
