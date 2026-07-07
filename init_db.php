<?php
include 'config/db.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        is_admin TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        description TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS produits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(255) NOT NULL,
        prix DECIMAL(10,2) NOT NULL,
        image VARCHAR(255) NOT NULL,
        description TEXT,
        categorie_id INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (categorie_id) REFERENCES categories(id)
            ON DELETE SET NULL
            ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        adresse VARCHAR(255) NOT NULL,
        statut ENUM('En attente','Validée','Annulée') DEFAULT 'En attente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS commande_details (
        id INT AUTO_INCREMENT PRIMARY KEY,
        commande_id INT NOT NULL,
        produit_id INT NOT NULL,
        prix_unitaire DECIMAL(10,2) NOT NULL,
        quantite INT NOT NULL DEFAULT 1,
        FOREIGN KEY (commande_id) REFERENCES commandes(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE,
        FOREIGN KEY (produit_id) REFERENCES produits(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("ALTER TABLE produits ADD COLUMN IF NOT EXISTS categorie_id INT DEFAULT NULL AFTER image");
    $pdo->exec("ALTER TABLE produits ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER categorie_id");

    $countCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($countCategories == 0) {
        $pdo->exec("INSERT INTO categories (nom, description) VALUES
            ('Vêtements', 'Collection de vêtements élégants'),
            ('Chaussures', 'Chaussures tendance'),
            ('Accessoires', 'Accessoires chic')");
    }

    $countUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($countUsers == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin Test', 'admin@aisha-store.sn', $hash, 1]);
    }

    $countProducts = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
    if ($countProducts == 0) {
        $pdo->exec("INSERT INTO produits (nom, prix, image, description, categorie_id) VALUES
            ('Boubou Premium', 45000, 'grand bubu.jpg', 'Un boubou très élégant pour homme.', 1),
            ('Costume Élégant', 80000, 'veste2.jpg', 'Costume de haute qualité pour les grandes occasions.', 1),
            ('Chaussures Luxe', 35000, 'shoes.jpg', 'Des chaussures très luxueuses et confortables.', 2),
            ('Montre Homme', 25000, 'montre2.jpeg', 'Montre pour homme avec un design moderne.', 3)");
    }

    echo "🎉 Base de données initialisée avec succès.<br>";
    echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
} catch (PDOException $e) {
    die("❌ Erreur : " . $e->getMessage());
}
?>
