function renderCart() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const container = document.getElementById("cart-items-container");
    const summaryBox = document.getElementById("cart-summary-box");
    const emptyMsg = document.getElementById("cart-empty");
    const totalText = document.getElementById("cart-total");
    const subtotalText = document.getElementById("cart-subtotal");
    const counter = document.getElementById("cart-counter");

    if(counter) counter.innerText = cart.length;

    container.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        emptyMsg.style.display = "block";
        summaryBox.style.display = "none";
    } else {
        emptyMsg.style.display = "none";
        summaryBox.style.display = "block";

        cart.forEach((item, index) => {
            total += Number(item.price);
            const itemDiv = document.createElement("div");
            itemDiv.className = "cart-item";
            
            // Is structure mein button details ke neeche aayega
            itemDiv.innerHTML = `
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>Price: ₹${item.price}</p>
                    <button class="remove-item-btn" onclick="removeItem(${index})" style="margin-top: 15px;">
                        <i class="fas fa-trash"></i> Remove Item
                    </button>
                </div>
            `;
            container.appendChild(itemDiv);
        });

        totalText.innerText = "Total: ₹" + total;
        subtotalText.innerText = "₹" + total;
    }
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    renderCart();
}

window.onload = renderCart;

document.getElementById('buy-btn').addEventListener('click', function() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        alert("Aapka cart khali hai! Pehle kuch products add kijiye.");
    } else {
        // Agar cart mein items hain, toh checkout page par bhej do
        window.location.href = 'checkout.html';
    }
});