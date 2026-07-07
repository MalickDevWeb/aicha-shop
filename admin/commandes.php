<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET["action"]) && isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $statut = "";
    if ($_GET["action"] == "valider") $statut = "Validée";
    if ($_GET["action"] == "annuler") $statut = "Annulée";
    
    if ($statut) {
        $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
        $stmt->execute([$statut, $id]);
    } elseif ($_GET["action"] == "delete") {
        $pdo->prepare("DELETE FROM commande_details WHERE commande_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM commandes WHERE id = ?")->execute([$id]);
    }
    header("Location: commandes.php");
    exit;
}

$stmt = $pdo->query("SELECT c.*, u.nom as client_nom FROM commandes c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
$commandes = $stmt->fetchAll();

include "../includes/header.php";
?>

<section style="padding: 100px 5%; min-height: 70vh;">
    <h1 style="color: var(--gold); margin-bottom: 30px;">Gestion des Commandes</h1>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td>#<?php echo $c["id"]; ?></td>
                    <td><?php echo htmlspecialchars($c["client_nom"]); ?></td>
                    <td><?php echo date("d/m/Y H:i", strtotime($c["created_at"])); ?></td>
                    <td>
                        <?php 
                            $color = $c["statut"] == 'Validée' ? '#10b981' : ($c["statut"] == 'Annulée' ? 'red' : 'var(--gold)');
                        ?>
                        <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo $c["statut"]; ?></span>
                    </td>
                    <td>
                        <a href="?action=valider&id=<?php echo $c["id"]; ?>" class="add-cart-btn" style="padding: 5px 10px; font-size: 12px; color: #10b981; border-color: #10b981;">Valider</a>
                        <a href="?action=annuler&id=<?php echo $c["id"]; ?>" class="add-cart-btn" style="padding: 5px 10px; font-size: 12px; color: var(--gold); border-color: var(--gold);">Annuler</a>
                        <button class="buy-btn" style="padding: 5px 10px; font-size: 12px; background: red;" onclick="deleteOrder(<?php echo $c["id"]; ?>)">Supprimer</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<script>
function deleteOrder(id) {
    showConfirmModal("Êtes-vous sûr de vouloir supprimer cette commande ?", function() {
        window.location.href = "commandes.php?action=delete&id=" + id;
    });
}
</script>

<?php include "../includes/footer.php"; ?>
