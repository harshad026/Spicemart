document.getElementById("checkout-form").addEventListener("submit", (e) => {
    e.preventDefault();

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let total = cart.reduce((sum, item) => sum + Number(item.price), 0);

    const orderData = {
        name: document.getElementById("cust-name").value,
        address: document.getElementById("cust-address").value,
        phone: document.getElementById("cust-phone").value,
        payment: document.querySelector('input[name="payment"]:checked').value,
        total: total
    };

    // Backend (PHP) ko data bhejna
    fetch('place_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success") {
            alert("🎉 Order Placed & Saved in Database!");
            localStorage.removeItem("cart");
            window.location.href = "index.php";
        } else {
            alert("Database Error: " + data.message);
        }
    });
});