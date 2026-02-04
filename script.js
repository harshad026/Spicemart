function updateCartCounter() {
    const cartCounter = document.getElementById("cart-counter");
    if (!cartCounter) return;
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    cartCounter.textContent = cart.length;
}

document.addEventListener("click", (e) => {
    // ADD BUTTON LOGIC
    if (e.target.classList.contains("add-btn")) {
        const isLoggedIn = localStorage.getItem("isLoggedIn");
        if (isLoggedIn !== "true") {
            window.location.href = "login.html";
            return;
        }

        const card = e.target.closest(".card");
        const name = card.dataset.name;
        const price = card.dataset.price;

        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        cart.push({ name, price });
        localStorage.setItem("cart", JSON.stringify(cart));

        updateCartCounter();
        
        // Button par feedback dena (Optional: color change)
        e.target.innerText = "Added! ✅";
        setTimeout(() => { e.target.innerText = "Add to Cart"; }, 1000);
    }

    // REMOVE BUTTON LOGIC
    if (e.target.classList.contains("remove-btn")) {
        const card = e.target.closest(".card");
        const nameToRemove = card.dataset.name;

        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        const index = cart.findIndex(item => item.name === nameToRemove);

        if (index > -1) {
            cart.splice(index, 1);
            localStorage.setItem("cart", JSON.stringify(cart));
            updateCartCounter();
            
            // UI feedback
            e.target.innerText = "Removed!";
            setTimeout(() => { e.target.innerText = "Remove"; }, 1000);
        }
    }
});

window.addEventListener("DOMContentLoaded", updateCartCounter);


