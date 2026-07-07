# Architecture du Projet - AISHA_STORE

Ce document décrit en détail l'arborescence et le rôle de chaque fichier de la plateforme e-commerce AISHA_STORE, conformément aux exigences du cahier des charges (Section 7 : Architecture du projet).

## 📂 Racine du projet

* **`index.php`** : Page d'accueil principale. Contient la section "Héro" (bannière), les catégories principales, et affiche dynamiquement les 4 derniers produits ajoutés à la base de données.
* **`about.php`** : Page "À propos" présentant l'histoire et les valeurs de la boutique avec un design moderne (Glassmorphism).
* **`contact.php`** : Page de contact contenant un formulaire de messagerie et les coordonnées physiques/téléphoniques de la boutique.
* **`blog.php`** : Page simulant un blog de mode masculine avec des articles statiques illustrés.
* **`docker-compose.yml`** : Fichier de configuration Docker permettant de déployer l'environnement complet (Serveur Web PHP/Apache, Base de données MySQL, et interface PhpMyAdmin) en une seule commande (`docker compose up -d`).
* **`init_db.php`** : Script d'amorçage rapide permettant de créer les tables et d'insérer des données de test si besoin (obsolète depuis la création du fichier officiel eshop.sql).

---

## 📂 /config

* **`db.php`** : Gère la connexion sécurisée à la base de données MySQL via l'extension **PDO**. Il configure les attributs d'erreur en mode "Exception" et force l'encodage en UTF-8.

---

## 📂 /database

* **`eshop.sql`** : Script SQL officiel issu de la modélisation MERISE. Contient les requêtes `CREATE TABLE` pour les tables `users`, `categories`, `produits`, `commandes`, et `commande_details`, avec toutes les clés étrangères (FOREIGN KEYS) et contraintes nécessaires.

---

## 📂 /auth (Authentification et Sécurité)

* **`inscription.php`** : Formulaire d'inscription client. Valide les données (longueur du mot de passe), vérifie les doublons d'email, et sécurise le mot de passe en base de données avec `password_hash()`.
* **`connexion.php`** : Formulaire de connexion. Utilise `password_verify()` pour contrôler le mot de passe. Initialise les variables de session (`$_SESSION['user_id']`, `$_SESSION['is_admin']`) et redirige selon le rôle (Client ou Administrateur).
* **`logout.php`** : Script métier permettant de détruire la session active (`session_destroy()`) et de déconnecter l'utilisateur.

---

## 📂 /client (Interface Client / Front-Office)

* **`catalogue.php`** : Page listant l'ensemble des produits disponibles extraits de la base de données. Permet l'ajout rapide au panier via des boutons d'action flottants (AJAX).
* **`produit.php`** : Page de détail affichant les informations complètes d'un produit ciblé via son ID (`$_GET['id']`).
* **`panier.php`** : Affiche le contenu du panier stocké en session (`$_SESSION['panier']`), calcule le sous-total et le total, et propose le bouton de validation de commande.
* **`ajax_cart.php`** : Endpoint invisible (Backend) recevant les requêtes AJAX POST en Javascript pour ajouter ou supprimer un article du panier sans recharger la page.
* **`commande.php`** : Formulaire de validation demandant l'adresse de livraison. Enregistre la commande via une **Transaction SQL** (pour garantir l'intégrité entre la table `commandes` et `commande_details`) et vide le panier.
* **`mes_commandes.php`** : Espace privé du client affichant l'historique de ses commandes, leur statut (Validée, Annulée, En attente), et les détails des articles achetés.

---

## 📂 /admin (Interface Administrateur / Back-Office)

* **`dashboard.php`** : Tableau de bord centralisé réservé aux administrateurs. Affiche les statistiques globales (nombre de clients, nombre de produits, nombre de commandes).
* **`produits.php`** : Interface CRUD pour gérer le catalogue. Permet de visualiser la liste des produits et de les supprimer via une modale personnalisée JS.
* **`commandes.php`** : Interface de traitement des commandes. Permet de changer le statut d'une commande ("Validée" ou "Annulée") ou de la supprimer définitivement.

---

## 📂 /includes (Composants Partagés)

* **`header.php`** : En-tête inclus sur toutes les pages. Contient la balise `<head>`, l'intégration de la typographie et des icônes FontAwesome, la barre de navigation, ainsi que la logique PHP lisant la session pour afficher dynamiquement le compteur d'articles du panier et l'état de connexion.
* **`footer.php`** : Pied de page inclus sur toutes les pages. Contient le formulaire d'abonnement à la newsletter, les liens de contact, et la fermeture du DOM avec l'inclusion du fichier JavaScript principal.

---

## 📂 /assets (Ressources Statiques)

### 📁 /css
* **`style.css`** : Fichier centralisant l'intégralité de la charte graphique. Utilise le design pattern "Glassmorphism" (effets de verre/flou avec `backdrop-filter`), des variables CSS natives pour les couleurs thématiques (Bleu nuit, Or, Blanc), et assure le design responsif (Media Queries) de l'application.

### 📁 /js
* **`main.js`** : Fichier JavaScript contenant les comportements dynamiques :
  1. Fonction `ajaxAddToCart()` utilisant l'API Fetch pour interagir avec le panier PHP silencieusement.
  2. Fonction `showToast()` gérant l'affichage temporaire et fluide des notifications (pop-ups).
  3. Fonction `showConfirmModal()` générant une fenêtre modale personnalisée sécurisant les actions destructrices (interdiction stricte du `alert()` natif).

### 📁 /images
* Dossier stockant toutes les ressources visuelles de la boutique (Logo, Bannières, Photos de mode masculine, Accessoires, etc.).

---

## 🚀 Fonctionnalités de la plateforme

* Authentification client et administrateur avec `password_hash()` et `password_verify()`.
* Navigation produit avec catalogue, recherche et filtres par catégorie et prix.
* Ajout, modification et suppression de produits côté administrateur.
* Panier stocké en session (`$_SESSION['panier']`) avec validation et suppression d’articles.
* Commande sauvegardée en base dans `commandes` et `commande_details`.
* Gestion des commandes en back-office : validation, annulation et suppression.
* Interface responsive avec menu mobile et notifications toast.
* Connexion au MySQL local ou via Docker selon les variables d’environnement.

## 🔐 Comptes et accès

* **Administrateur**
  * Email : `admin@aisha-store.sn`
  * Mot de passe : `admin123`
  * Accès : `/admin/dashboard.php`

* **Utilisateur client**
  * Inscription possible via `/auth/inscription.php`
  * Connexion via `/auth/connexion.php`

> Remarque : le compte admin est créé automatiquement par `init_db.php` et dans le script SQL `database/eshop.sql`.

## 🛠️ Exécution locale

1. Installer MySQL localement.
2. Créer la base `aishastore_db`.
3. Importer `database/eshop.sql` ou exécuter `init_db.php` dans le navigateur.
4. Lancer l’application PHP localement ou avec Docker.

> Si vous obtenez l'erreur `Connection refused`, cela signifie que le service MySQL n'est pas disponible sur l'hôte/port configuré.
> 
> - Assurez-vous que MySQL est démarré localement.
> - Utilisez `DB_HOST=localhost` et `DB_PORT=3306` pour une connexion TCP locale.
> - Si MySQL utilise uniquement un socket UNIX, ajoutez `DB_SOCKET=/var/run/mysqld/mysqld.sock`.

## 🌐 Docker Compose

Le fichier `docker-compose.yml` contient :
* un service MySQL (`db`),
* un service PhpMyAdmin (`phpmyadmin`),
* un service Web PHP/Apache (`web`).

La configuration est compatible avec une connexion locale grâce à l’utilisation des variables d’environnement dans `config/db.php`.

## 📌 Notes importantes

* `config/db.php` lit maintenant `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` et bascule sur `127.0.0.1:3306` si ces variables ne sont pas définies.
* Pour arrêter Docker Compose : `docker compose down`.
* Pour relancer l’application sans Docker, il suffit d’utiliser un serveur PHP/Apache local et de pointer vers la base MySQL locale.

