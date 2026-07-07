<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php

if(!isset($_GET['id'])){

    header('Location: catalogue.php');

    exit();

}

$id = $_GET['id'];

$sql = "SELECT * FROM produits WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$produit){

    echo "Produit introuvable";

    exit();

}

?>

<section class="single-product">

    <div class="single-product-container">

        <!-- IMAGE PRODUIT -->
        <div class="single-product-image">

            <img src="../assets/images/<?php echo $produit['image']; ?>" alt="">

        </div>

        <!-- INFOS PRODUIT -->
        <div class="single-product-info">

            <h1>
                <?php echo $produit['nom']; ?>
            </h1>

            <p class="single-price">

                <?php echo number_format($produit['prix'], 0, ',', ' '); ?> FCFA

            </p>

            <p class="single-description">

                <?php echo $produit['description']; ?>

            </p>

            <!-- QUANTITÉ -->
            <div class="quantity">

                <button onclick="decreaseQty()">-</button>

                <span id="qty">1</span>

                <button onclick="increaseQty()">+</button>

            </div>

            <!-- BOUTONS -->
            <div class="product-buttons">

                <button onclick="addToCart()" class="add-cart-btn">

                    Ajouter au panier

                </button>

                <button onclick="buyNow()" class="buy-btn">

                    Acheter maintenant

                </button>

            </div>

        </div>

    </div>

</section>

<script>

    let qty = 1;

    const qtyValue = document.getElementById("qty");

    function increaseQty(){

        qty++;

        qtyValue.innerText = qty;

    }

    function decreaseQty(){

        if(qty > 1){

            qty--;

            qtyValue.innerText = qty;

        }

    }

    function addToCart(){
        ajaxAddToCart(
            <?= $produit['id']; ?>, 
            "<?= addslashes($produit['nom']); ?>", 
            <?= $produit['prix']; ?>, 
            "<?= $produit['image']; ?>", 
            qty
        );
    }

    function buyNow(){

        addToCart();

        window.location.href = "panier.php";

    }

</script>

<?php include '../includes/footer.php'; ?>