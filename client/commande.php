<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/connexion.php");
    exit;
}

if (empty($_SESSION["panier"])) {
    header("Location: panier.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adresse = trim($_POST["adresse"] ?? "");
    
    if (empty($adresse)) {
        $error = "Veuillez fournir une adresse de livraison.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // 1. Insert into commandes
            $stmt = $pdo->prepare("INSERT INTO commandes (user_id, adresse, statut) VALUES (?, ?, 'En attente')");
            $stmt->execute([$_SESSION["user_id"], $adresse]);
            $commande_id = $pdo->lastInsertId();
            
            // 2. Insert into commande_details
            $stmt_detail = $pdo->prepare("INSERT INTO commande_details (commande_id, produit_id, prix_unitaire, quantite) VALUES (?, ?, ?, ?)");
            foreach ($_SESSION["panier"] as $item) {
                $stmt_detail->execute([$commande_id, $item["id"], $item["prix"], $item["quantite"]]);
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION["panier"] = [];
            
            header("Location: mes_commandes.php?success=1");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de la validation de la commande : " . $e->getMessage();
        }
    }
}
include "../includes/header.php";
?>

<section style="padding: 120px 5%; min-height: 80vh; display: flex; justify-content: center;">
    <div style="background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 20px; padding: 50px; width: 100%; max-width: 600px;">
        <h1 style="color: var(--gold); margin-bottom: 30px;">Validation de la Commande</h1>
        
        <?php if ($error): ?>
            <div style="background: rgba(255,0,0,0.1); border-left: 4px solid red; color: white; padding: 15px; margin-bottom: 20px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;" onsubmit="return validateAddress()">
            <div>
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted);">Adresse complète de livraison</label>
                <textarea name="adresse" id="adresse" rows="4" required style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; font-size: 16px; outline: none;" placeholder="Numéro, Rue, Quartier, Ville..."></textarea>
            </div>
            <button type="submit" class="buy-btn">Confirmer la commande</button>
        </form>
    </div>
</section>

<script>
function validateAddress() {
    if (document.getElementById("adresse").value.trim().length < 5) {
        showToast("L'adresse est trop courte.");
        return false;
    }
    return true;
}
</script>

<?php include "../includes/footer.php"; ?>
