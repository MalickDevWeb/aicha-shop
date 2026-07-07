<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/connexion.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM commandes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
$commandes = $stmt->fetchAll();

include "../includes/header.php";
?>

<section style="padding: 100px 5%; min-height: 70vh;">
    <h1 style="color: var(--gold); margin-bottom: 30px;">Mes Commandes</h1>
    
    <?php if (isset($_GET["success"])): ?>
        <script>window.onload = function() { showToast("Votre commande a été enregistrée avec succès !"); }</script>
    <?php endif; ?>

    <?php if (empty($commandes)): ?>
        <p>Vous n'avez passé aucune commande pour le moment.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Date</th>
                    <th>Adresse</th>
                    <th>Statut</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td>#<?php echo $cmd["id"]; ?></td>
                        <td><?php echo date("d/m/Y H:i", strtotime($cmd["created_at"])); ?></td>
                        <td><?php echo htmlspecialchars($cmd["adresse"]); ?></td>
                        <td>
                            <?php 
                                $color = $cmd["statut"] == 'Validée' ? '#10b981' : ($cmd["statut"] == 'Annulée' ? 'red' : 'var(--gold)');
                            ?>
                            <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo $cmd["statut"]; ?></span>
                        </td>
                        <td>
                            <?php
                                $dstmt = $pdo->prepare("SELECT cd.*, p.nom FROM commande_details cd JOIN produits p ON cd.produit_id = p.id WHERE cd.commande_id = ?");
                                $dstmt->execute([$cmd["id"]]);
                                $details = $dstmt->fetchAll();
                                foreach($details as $d) {
                                    echo $d["quantite"] . "x " . htmlspecialchars($d["nom"]) . " (" . number_format($d["prix_unitaire"], 0, ",", " ") . " F)<br>";
                                }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php include "../includes/footer.php"; ?>
