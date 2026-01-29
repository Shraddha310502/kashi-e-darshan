

document.addEventListener("DOMContentLoaded", function () {

    // User dropdown
    const userToggle = document.getElementById('userToggle');
    const userMenu = document.getElementById('userMenu');

    if (userToggle) {
        userToggle.addEventListener('click', function () {
            userMenu.classList.toggle('show');
        });
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.user-dropdown')) {
            userMenu?.classList.remove('show');
        }
    });

    // Side cart
    const openCartBtn = document.getElementById("open-cart");
    const closeCartBtn = document.getElementById("close-cart");
    const sideCart = document.getElementById("side-cart");

    openCartBtn?.addEventListener("click", () => {
        sideCart.classList.add("open");
    });

    closeCartBtn?.addEventListener("click", () => {
        sideCart.classList.remove("open");
    });

     loadCart();

});

// function loadCart() {
//     console.log("loadCart called");
// }

$(document).ready(function () {
    loadCart();
});


function loadCart() {

    $.get("/cart/list", function (res) {

        let html = '';
        let total = 0;

        if (res.items.length === 0) {
            html = '<p class="empty-cart">Your cart is empty</p>';
        } else {

            res.items.forEach(item => {

                total += item.price * item.qty;

                // 🔽🔽🔽 STEP 9.3 YAHIN ADD HOTA HAI 🔽🔽🔽
                html += `
                <div class="cart-item d-flex align-items-center mb-3">
                    <img src="/chadhava_product_images/${item.image}"
                         width="60" class="me-2">

                    <div class="flex-grow-1">
                        <strong>${item.name}</strong><br>
                        ₹${item.price}

                        <div class="qty-box mt-1">
                            <button class="qty-btn minus" data-id="${item.id}">−</button>
                            <span class="mx-2">${item.qty}</span>
                            <button class="qty-btn plus" data-id="${item.id}">+</button>
                        </div>
                    </div>

                    <button class="remove-btn ms-2" data-id="${item.id}">❌</button>
                </div>`;
                // 🔼🔼🔼 STEP 9.3 END 🔼🔼🔼
            });
        }

        $("#side-cart-body").html(html);
        $("#cart-total").text(total);
        $("#cart-count").text(res.count);
    });
}


// ➕➖ Quantity buttons
$(document).on("click", ".qty-btn", function () {
    let id = $(this).data("id");
    let type = $(this).hasClass("plus") ? "plus" : "minus";

    $.post("/cart/update", {
        _token: $('meta[name="csrf-token"]').attr("content"),
        id: id,
        type: type
    }, function () {
        loadCart();
    });
});


// ❌ Remove button
$(document).on("click", ".remove-btn", function () {
    let id = $(this).data("id");

    $.post("/cart/remove", {
        _token: $('meta[name="csrf-token"]').attr("content"),
        id: id
    }, function () {
        loadCart();
    });
});

document.getElementById('cart-count').innerText = 0;
document.getElementById('side-cart-body').innerHTML =
    '<p class="empty-cart">Your cart is empty</p>';


    