/*
 * Gestion simple du panier statique - Cüppers Store
 */

const cart = [];

// Éléments de la page
const cartCount = document.getElementById("cartCount");
const cartOverlay = document.getElementById("cartOverlay");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const orderForm = document.getElementById("orderForm");
const orderBtn = document.getElementById("orderBtn");
const orderSuccess = document.getElementById("orderSuccess");
const orderSuccessText = document.getElementById("orderSuccessText");

// Formate un prix en euros (ex: €3,200,000)
function formatPrice(price) {
    return "€" + price.toLocaleString("en-US");
}

// Ouvre le panier
function openCart() {
    cartItems.hidden = false;
    orderForm.hidden = false;
    orderSuccess.hidden = true;
    cartOverlay.classList.add("is-open");
}

// Ferme le panier
function closeCart() {
    cartOverlay.classList.remove("is-open");
}

// Ajoute une voiture au panier
function addToCart(name, price) {
    cart.push({ name: name, price: price });
    renderCart();
}

// Retire une voiture du panier
function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

// Met à jour l'affichage du panier
function renderCart() {
    cartCount.textContent = cart.length;
    cartItems.innerHTML = "";

    // Si le panier est vide
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="store-cart-empty">Your cart is currently empty.</p>';
        cartTotal.textContent = "€0";
        orderBtn.disabled = true;
        return;
    }

    // Affiche chaque voiture du panier
    let total = 0;

    cart.forEach(function (car, index) {
        total += car.price;

        const row = document.createElement("div");
        row.className = "store-cart-item";

        const info = document.createElement("div");
        const title = document.createElement("strong");
        title.textContent = car.name;
        const price = document.createElement("span");
        price.textContent = formatPrice(car.price);
        info.appendChild(title);
        info.appendChild(price);

        const removeBtn = document.createElement("button");
        removeBtn.type = "button";
        removeBtn.className = "store-remove-btn";
        removeBtn.textContent = "Remove";
        removeBtn.addEventListener("click", function () {
            removeFromCart(index);
        });

        row.appendChild(info);
        row.appendChild(removeBtn);
        cartItems.appendChild(row);
    });

    cartTotal.textContent = formatPrice(total);
    orderBtn.disabled = false;
}

// Boutons "Buy" sur chaque carte voiture
document.querySelectorAll(".store-buy-btn").forEach(function (button) {
    button.addEventListener("click", function () {
        const name = button.dataset.name;
        const price = Number(button.dataset.price);

        addToCart(name, price);

        // Retour visuel rapide sur le bouton
        button.textContent = "Added";
        button.classList.add("is-added");
        setTimeout(function () {
            button.textContent = "Buy";
            button.classList.remove("is-added");
        }, 1000);
    });
});

// Ouverture et fermeture du panier
document.getElementById("openCartBtn").addEventListener("click", openCart);
document.getElementById("closeCartBtn").addEventListener("click", closeCart);

cartOverlay.addEventListener("click", function (event) {
    if (event.target === cartOverlay) {
        closeCart();
    }
});

// Validation du formulaire de commande statique
orderForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const buyerName = document.getElementById("buyerName").value;
    const showroom = document.getElementById("buyerShowroom").value;
    const totalText = cartTotal.textContent;

    orderSuccessText.textContent =
        "Thank you " + buyerName + "! Your order of " + totalText +
        " is reserved for " + showroom + " (static demo).";

    cart.length = 0;
    renderCart();

    cartItems.hidden = true;
    orderForm.hidden = true;
    orderSuccess.hidden = false;
});

// Retour à la boutique après confirmation
document.getElementById("newOrderBtn").addEventListener("click", function () {
    orderForm.reset();
    cartItems.hidden = false;
    orderForm.hidden = false;
    orderSuccess.hidden = true;
    closeCart();
});

// Affichage initial
renderCart();
