
// AJAX Add to cart
function ajaxAddToCart(id, nom, prix, image, quantite = 1) {
    const formData = new FormData();
    formData.append("action", "add");
    formData.append("id", id);
    formData.append("nom", nom);
    formData.append("prix", prix);
    formData.append("image", image);
    formData.append("quantite", quantite);

    fetch("/client/ajax_cart.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success") {
            document.getElementById("cart-counter").innerText = data.total_items;
            showToast("Produit ajouté au panier !");
        }
    })
    .catch(error => console.error("Erreur:", error));
}

// AJAX Remove from cart
function ajaxRemoveFromCart(index) {
    const formData = new FormData();
    formData.append("action", "remove");
    formData.append("index", index);

    fetch("/client/ajax_cart.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success") {
            window.location.reload(); // Reload panier page to reflect PHP session change
        }
    });
}

let confirmAction = null;
function showConfirmModal(message, callback) {
    let overlay = document.getElementById("confirm-modal-overlay");
    if (!overlay) {
        overlay = document.createElement("div");
        overlay.id = "confirm-modal-overlay";
        overlay.className = "custom-modal-overlay";
        overlay.innerHTML = `
            <div class="custom-modal">
                <p id="confirm-modal-msg"></p>
                <div class="btn-group">
                    <button id="confirm-yes" class="buy-btn" style="background: red;">Confirmer</button>
                    <button id="confirm-no" class="add-cart-btn">Annuler</button>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        
        document.getElementById("confirm-no").addEventListener("click", () => {
            overlay.classList.remove("active");
        });
        document.getElementById("confirm-yes").addEventListener("click", () => {
            overlay.classList.remove("active");
            if (confirmAction) confirmAction();
        });
    }
    
    document.getElementById("confirm-modal-msg").innerText = message;
    confirmAction = callback;
    overlay.classList.add("active");
}

document.addEventListener("DOMContentLoaded", () => {
    const menuToggle = document.querySelector(".mobile-menu-toggle");
    const mainNav = document.querySelector(".main-nav");
    if (menuToggle && mainNav) {
        menuToggle.addEventListener("click", () => {
            mainNav.classList.toggle("active");
            const expanded = mainNav.classList.contains("active");
            menuToggle.setAttribute("aria-expanded", expanded);
        });
    }

    document.querySelectorAll(".main-nav a").forEach(link => {
        link.addEventListener("click", () => {
            if (mainNav && mainNav.classList.contains("active")) {
                mainNav.classList.remove("active");
                if (menuToggle) menuToggle.setAttribute("aria-expanded", "false");
            }
        });
    });

    const searchInput = document.getElementById("catalogue-search");
    const categorySelect = document.getElementById("catalogue-category");
    const priceSelect = document.getElementById("catalogue-price");
    const productCards = Array.from(document.querySelectorAll(".product-card"));

    const filterProducts = () => {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : "";
        const selectedCategory = categorySelect ? categorySelect.value : "toutes";
        const selectedPrice = priceSelect ? priceSelect.value : "all";

        productCards.forEach(card => {
            const name = card.dataset.name || "";
            const category = card.dataset.category || "toutes";
            const price = parseFloat(card.dataset.price) || 0;

            const matchesName = query === "" || name.includes(query);
            const matchesCategory = selectedCategory === "toutes" || category === selectedCategory;
            let matchesPrice = true;

            if (selectedPrice === "0-10000") matchesPrice = price <= 10000;
            else if (selectedPrice === "10001-30000") matchesPrice = price >= 10001 && price <= 30000;
            else if (selectedPrice === "30001-999999") matchesPrice = price >= 30001;

            card.style.display = matchesName && matchesCategory && matchesPrice ? "flex" : "none";
        });
    };

    if (searchInput) {
        searchInput.addEventListener("input", filterProducts);
    }
    if (categorySelect) {
        categorySelect.addEventListener("change", filterProducts);
    }
    if (priceSelect) {
        priceSelect.addEventListener("change", filterProducts);
    }

    if (productCards.length) {
        filterProducts();
    }
});
