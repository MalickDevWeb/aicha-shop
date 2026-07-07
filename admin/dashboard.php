<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
    header("Location: ../index.php");
    exit;
}

// Stats
$nb_produits = $pdo->query("SELECT count(*) FROM produits")->fetchColumn();
$nb_commandes = $pdo->query("SELECT count(*) FROM commandes")->fetchColumn();
$nb_clients = $pdo->query("SELECT count(*) FROM users WHERE is_admin = 0")->fetchColumn();

include "../includes/header.php";
?>

<section style="padding: 100px 5%; min-height: 70vh;">
    <h1 style="color: var(--gold); margin-bottom: 30px;">Tableau de Bord Administrateur</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 50px;">
        <div style="background: var(--surface-color); padding: 30px; border-radius: 15px; border: 1px solid var(--surface-border); text-align: center;">
            <h2 style="font-size: 40px; color: white;"><?php echo $nb_produits; ?></h2>
            <p style="color: var(--gold); font-size: 18px;">Produits en catalogue</p>
            <a href="produits.php" class="btn-outline" style="margin-top: 15px; padding: 10px 20px; font-size: 14px;">Gérer les produits</a>
        </div>
        
        <div style="background: var(--surface-color); padding: 30px; border-radius: 15px; border: 1px solid var(--surface-border); text-align: center;">
            <h2 style="font-size: 40px; color: white;"><?php echo $nb_commandes; ?></h2>
            <p style="color: var(--gold); font-size: 18px;">Commandes totales</p>
            <a href="commandes.php" class="btn-outline" style="margin-top: 15px; padding: 10px 20px; font-size: 14px;">Gérer les commandes</a>
        </div>
        
        <div style="background: var(--surface-color); padding: 30px; border-radius: 15px; border: 1px solid var(--surface-border); text-align: center;">
            <h2 style="font-size: 40px; color: white;"><?php echo $nb_clients; ?></h2>
            <p style="color: var(--gold); font-size: 18px;">Clients inscrits</p>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
