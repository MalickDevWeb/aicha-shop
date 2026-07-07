<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
    header("Location: ../index.php");
    exit;
}

$errors = [];
$product = [
    'id' => 0,
    'nom' => '',
    'prix' => '',
    'description' => '',
    'image' => '',
    'categorie_id' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $productId = (int)($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);
    $existingImage = trim($_POST['existing_image'] ?? '');
    $imageName = $existingImage;

    if ($nom === '' || $prix === '' || !is_numeric($prix)) {
        $errors[] = 'Le nom et le prix sont obligatoires, et le prix doit être un nombre valide.';
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($_FILES['image']['type'], $allowedTypes, true)) {
            $errors[] = 'Le format de l’image doit être JPG, PNG ou WEBP.';
        } else {
            $destination = __DIR__ . '/../assets/images/';
            $imageName = time() . '_' . basename($_FILES['image']['name']);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination . $imageName)) {
                $errors[] = 'Impossible de téléverser l’image.';
            }
        }
    }

    if ($imageName === '') {
        $errors[] = 'Une image de produit est requise.';
    }

    if (empty($errors)) {
        if ($productId > 0) {
            $stmt = $pdo->prepare("UPDATE produits SET nom = ?, prix = ?, description = ?, image = ?, categorie_id = ? WHERE id = ?");
            $stmt->execute([$nom, $prix, $description, $imageName, $categorie_id ?: null, $productId]);
            header('Location: produits.php?success=' . urlencode('Produit modifié avec succès.'));
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO produits (nom, prix, description, image, categorie_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prix, $description, $imageName, $categorie_id ?: null]);
        header('Location: produits.php?success=' . urlencode('Produit ajouté avec succès.'));
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: produits.php');
    exit;
}

if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$editId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC) ?: $product;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$produits = $pdo->query("SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
?>

<section style="padding: 80px 5%; min-height: 70vh;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 30px;">
        <div>
            <h1 style="color: var(--gold); margin-bottom: 10px;">Gestion des Produits</h1>
            <p style="color: var(--text-muted);">Ajoutez, modifiez ou supprimez des produits du catalogue.</p>
        </div>
        <a href="produits.php" class="btn-outline" style="padding: 14px 24px;">Réinitialiser le formulaire</a>
    </div>

    <?php if (!empty($_GET['success'])): ?>
        <div style="background: rgba(16, 185, 129, 0.15); border-left: 4px solid #10b981; color: white; padding: 16px; margin-bottom: 25px; border-radius: 12px;">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div style="background: rgba(220, 38, 38, 0.12); border-left: 4px solid #dc2626; color: white; padding: 16px; margin-bottom: 25px; border-radius: 12px;">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div style="background: var(--surface-color); backdrop-filter: var(--glass-blur); border: 1px solid var(--surface-border); border-radius: 25px; padding: 30px; margin-bottom: 40px;">
        <h2 style="color: var(--text-main); margin-bottom: 20px;"><?php echo $product['id'] ? 'Modifier un produit' : 'Ajouter un produit'; ?></h2>
        <form method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <label>Nom du produit</label>
                <input type="text" name="nom" value="<?php echo htmlspecialchars($product['nom']); ?>" required style="padding: 15px; border-radius: 14px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white;">

                <label>Prix (FCFA)</label>
                <input type="number" step="0.01" name="prix" value="<?php echo htmlspecialchars($product['prix']); ?>" required style="padding: 15px; border-radius: 14px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white;">

                <label>Catégorie</label>
                <select name="categorie_id" style="padding: 15px; border-radius: 14px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white;">
                    <option value="">Aucune</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['categorie_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['nom']); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Description</label>
                <textarea name="description" rows="8" style="padding: 15px; border-radius: 14px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: white; resize: vertical;"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <label>Image du produit</label>
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp" style="color: white;">
                <?php if ($product['image']): ?>
                    <div style="display: flex; align-items: center; gap: 15px; color: var(--text-muted);">
                        <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Aperçu" style="width: 90px; height: 90px; object-fit: cover; border-radius: 12px; border: 1px solid var(--surface-border);">
                        <span>Image actuelle: <?php echo htmlspecialchars($product['image']); ?></span>
                    </div>
                <?php endif; ?>
                <button type="submit" name="save_product" class="buy-btn" style="width: fit-content; padding: 14px 30px;"><?php echo $product['id'] ? 'Enregistrer les modifications' : 'Ajouter le produit'; ?></button>
            </div>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>
                <tr>
                    <td>#<?php echo $p['id']; ?></td>
                    <td><img src="/assets/images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['nom']); ?>" style="width:60px; border-radius:8px;"></td>
                    <td><?php echo htmlspecialchars($p['nom']); ?></td>
                    <td><?php echo htmlspecialchars($p['categorie'] ?? '—'); ?></td>
                    <td><?php echo number_format($p['prix'], 0, ',', ' '); ?> FCFA</td>
                    <td style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="produits.php?edit=<?php echo $p['id']; ?>" class="add-cart-btn" style="padding: 8px 12px; font-size: 13px;">Éditer</a>
                        <button class="buy-btn" style="padding: 8px 12px; font-size: 13px; background: red;" onclick="deleteProduct(<?php echo $p['id']; ?>)">Supprimer</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<script>
function deleteProduct(id) {
    showConfirmModal("Êtes-vous sûr de vouloir supprimer ce produit ?", function() {
        window.location.href = "produits.php?delete=" + id;
    });
}
</script>

<?php include "../includes/footer.php"; ?>
