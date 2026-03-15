
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?= base_url('css/cart.css') ?>">
    </head>

<script>
    function fillOrderData() {
        const checked = [...document.querySelectorAll(".product-check:checked")];

        let items = [];
        checked.forEach(c => {
            let card = c.closest(".product-card");

            let id = c.value;
            let qty = card.querySelector("input[name='qty']").value;
            let price = parseInt(card.querySelector(".price").innerText.replace(/\D/g, ''));

            items.push({
                id: id,
                qty: qty,
                price: price
            });
        });

        // Ambil angka dr kelas summary
        let subtotal = parseInt(document.getElementById("sum-subtotal").innerText.replace(/\D/g, "")) || 0;
        let diskon   = parseInt(document.getElementById("sum-diskon").innerText.replace(/\D/g, "")) || 0;
        let ongkir   = parseInt(document.getElementById("sum-ongkir").innerText.replace(/\D/g, "")) || 0;
        let total    = parseInt(document.getElementById("sum-total").innerText.replace(/\D/g, "")) || 0;

        // MASUKKAN KE INPUT HIDDEN
        document.getElementById("orderItems").value     = JSON.stringify(items);
        document.getElementById("orderSubtotal").value  = subtotal;
        document.getElementById("orderDiskon").value    = diskon;
        document.getElementById("orderOngkir").value    = ongkir;
        document.getElementById("orderTotal").value     = total;
    }

</script>

<body>

<div id="pageWrapper">

<h2>YOUR CART</h2>
<div class="cart-container">

    <!-- Header kolom -->
    <div class="cart-header">
        <div class="col-produk">PRODUK</div>
        <div class="col-produk">PRICE</div>
        <div class="col-qty">QUANTITY</div>
        <div class="col-4">ACTION</div>
    </div>

    <?php if(!empty($cart)): ?>
        <?php foreach($cart as $item): ?>
            <?php $gambar = explode(',', $item['img']); $gambarUtama = trim($gambar[0]); ?>
            <div class="product-card">

                <div class="col-1">
                    <input type="checkbox" class="product-check" value="<?= $item['ID'] ?>">
                    <img src="<?= base_url('images/' . $gambarUtama) ?>" alt="">
                    <div class="product-info">
                        <div class="product-name"><?= $item['nama_barang'] ?></div>
                    </div>
                </div>

                <div class="col-2 price">Rp <?= number_format($item['harga'],0,',','.') ?></div>

                <div class="col-3">
                    <form action="<?= base_url('cart/updateQty') ?>" method="post" class="qty-box">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ID" value="<?= $item['ID'] ?>">

                        <button type="submit" name="qty_action" value="minus" class="qty-btn">−</button>
                        <input type="text" name="qty" value="<?= $item['qty'] ?>" readonly class="qty-input">
                        <button type="submit" name="qty_action" value="plus" class="qty-btn">+</button>

                    </form>
                </div>


                <div class="col-4">
                    <form action="<?= base_url('cart/remove/' . $item['ID']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="delete-btn">Hapus</button>
                    </form>
                </div>

            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px;">Cart kosong</p>
    <?php endif; ?>

</div>

<div class="checkout-bar">
    <div class="summary-details">
        <div class="row">
            <span>SUBTOTAL</span>
            <span id="subtotal-text">Rp <?= number_format($subtotal,0,',','.') ?></span>
        </div>
       
        <div class="row">
            <span>DISKON</span>
            <span id="diskon-text">Rp <?= number_format($diskon,0,',','.') ?></span>
        </div>
        <hr>
        <div class="row total">
            <span>TOTAL</span>
            <span id="total-text">Rp <?= number_format($total,0,',','.') ?></span>
        </div>
    </div>

    <button class="place-order" id="placeOrder" <?= $subtotal == 0 ? 'disabled' : '' ?>>PLACE ORDER</button>
</div>

</div>

<!--Checkout-->
<div id="checkoutModal" class="checkout-modal">

<form id="checkoutForm"
      action="<?= base_url('order/saveOrder') ?>"
      method="post"
      enctype="multipart/form-data">

<?= csrf_field() ?>

<div class="checkout-container">

    <!-- LEFT -->
    <div class="left-section">
        <h3>Customer Details</h3>

        <div class="form-row">
            <div class="field">
                <input id="firstName" name="first_name" type="text" placeholder="First Name" required>
            </div>
            <div class="field">
                <input id="lastName" name="last_name" type="text" placeholder="Last Name" required>
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <input id="email" name="email" type="email" placeholder="Email" required>
            </div>
            <div class="field">
                <input id="phone" name="phone" type="text" placeholder="Phone Number" required>
            </div>
        </div>

        <h3>Shipping Details</h3>
        <input type="text" name="alamat" placeholder="Alamat Lengkap" required>

        <div class="form-row">
            <input type="text" name="kode_pos" placeholder="Kode Pos" required>
            <input type="text" name="kota" placeholder="Kota" required>

            <select name="province" id="provinceSelect" required>
                <option disabled selected hidden>Province</option>
                <option value="jawa_barat">Jawa Barat</option>
                <option value="jawa_tengah">Jawa Tengah</option>
                <option value="jawa_timur">Jawa Timur</option>
                <option value="diluar_jawa">Diluar Jawa</option>
            </select>
        </div>

        <h3>Payment Method</h3>

        <select id="bankSelect" name="metode_pembayaran" required>
            <option value="">Pilih Bank</option>
            <option value="BCA">BCA</option>
            <option value="BRI">BRI</option>
            <option value="BNI">BNI</option>
            <option value="MANDIRI">MANDIRI</option>
        </select>

        <div id="bankInfo" class="bank-box" style="display:none;">
            <strong>Transfer ke:</strong><br>
            <span id="bankName"></span><br>
            No. Rek: <span id="bankNumber"></span><br>
            A/N: <span id="bankOwner"></span>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right-section">
        <button class="close-btn" onclick="closeCheckout()">&times;</button>

        <h3>Order Summary</h3>

        <div id="checkoutItems"></div>

        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="sum-subtotal">Rp <?= number_format($subtotal,0,',','.') ?></span>
            </div>

            <div class="summary-row">
                <span>Diskon</span>
                <span id="sum-diskon">Rp <?= number_format($diskon,0,',','.') ?></span>
            </div>

            <div class="summary-row">
                <span>Ongkir</span>
                <span id="sum-ongkir">Rp 0</span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="sum-total">Rp 0</span>
            </div>
        </div>

        <!-- HIDDEN DATA -->
        <input type="hidden" name="items" id="orderItems">
        <input type="hidden" name="subtotal" id="orderSubtotal">
        <input type="hidden" name="diskon" id="orderDiskon">
        <input type="hidden" name="ongkir" id="orderOngkir">
        <input type="hidden" name="total" id="orderTotal">

        <input type="file" name="bukti" id="buktiTransfer" accept="image/*" required>

        <!-- Preview -->
        <div id="previewPopup"
            style="
                display:none;
                position:fixed;
                top:50%;
                left:50%;
                transform:translate(-50%,-50%);
                background:white;
                padding:15px;
                border-radius:10px;
                box-shadow:0 5px 20px rgba(0,0,0,0.3);
                z-index:9999;
            ">
            <img id="previewImage" style="max-width:250px; border-radius:8px;">
        </div>

        <br><br>
        <button type="submit" class="pay-btn" onclick="fillOrderData()">Confirm Payment</button>
    </div>

</div>
</form>
</div>


<script>
window.addEventListener("load", function() {
    document.getElementById("subtotal-text").innerText = "Rp 0";
    document.getElementById("diskon-text").innerText = "Rp 0";
    document.getElementById("total-text").innerText   = "Rp 0";
});

function updateSummary() {
    let checkboxes = document.querySelectorAll(".product-check");
    let subtotal = 0;

    checkboxes.forEach(cb => {
        if (cb.checked) {
            let card = cb.closest(".product-card");
            let harga = card.querySelector(".price").innerText.replace(/\D/g,'');
            let qty = card.querySelector("input[name='qty']").value;

            subtotal += (parseInt(harga) * parseInt(qty));
        }
    });

    let diskon = 0;
    if (subtotal >= 300000) diskon = 10000;
    else if (subtotal >= 200000) diskon = 4000;
    else if (subtotal >= 50000) diskon = 2000;

    let ongkir = parseInt(document.getElementById("sum-ongkir")?.innerText.replace(/\D/g, "")) || 0;
    let total = subtotal - diskon + ongkir;
    
    document.getElementById("subtotal-text").innerText = "Rp " + subtotal.toLocaleString();
    document.getElementById("diskon-text").innerText = "Rp " + diskon.toLocaleString();
    document.getElementById("sum-ongkir").innerText   = "Rp " + ongkir.toLocaleString();
    document.getElementById("total-text").innerText   = "Rp " + total.toLocaleString();
}

document.querySelectorAll(".product-check").forEach(cb => {
    cb.addEventListener("change", updateSummary);
});

window.addEventListener("load", updateSummary);
</script>

<script>
document.querySelector(".place-order").onclick = function () {
    const checked = [...document.querySelectorAll(".product-check:checked")];
    if (!checked.length) return alert("Pilih produk dahulu!");

    document.getElementById("checkoutModal").style.display = "flex";

    let subtotal = 0;
    let diskon = 0;

    let container = document.getElementById("checkoutItems");
    container.innerHTML = "";

    checked.forEach(c => {
        let card = c.closest(".product-card");

        let img = card.querySelector("img").src;
        let name = card.querySelector(".product-name").innerText;
        let qty = card.querySelector("input[name='qty']").value;
        let price = parseInt(card.querySelector(".price").innerText.replace(/\D/g,''));
        let total = qty * price;

        subtotal += total;

        container.innerHTML += `
            <div class="item">
                <img src="${img}">
                <div class="info">
                    <div><b>${name}</b></div>
                    <div>${qty} × Rp ${price.toLocaleString()}</div>
                </div>
            </div>
        `;
    });

    document.getElementById("sum-subtotal").innerText = "Rp " + subtotal.toLocaleString();
    document.getElementById("sum-total").innerText = "Rp " + (subtotal + ongkir).toLocaleString();
};

document.getElementById("bankSelect").onchange = function(){
    let bank = this.value;

    const dataBank = {
        BCA: { no: "1234567890", owner: "PT Toko Baking" },
        BRI: { no: "9876543211", owner: "PT Toko Baking" },
        BNI: { no: "1122334455", owner: "PT Toko Baking" },
        MANDIRI: { no: "5566778899", owner: "PT Toko Baking" }
    };

    if(bank === ""){
        document.getElementById("bankInfo").style.display = "none";
        return;
    }

    document.getElementById("bankInfo").style.display = "block";
    document.getElementById("bankName").innerText = bank;
    document.getElementById("bankNumber").innerText = dataBank[bank].no;
    document.getElementById("bankOwner").innerText = dataBank[bank].owner;
    
};

function closeCheckout(){
    document.getElementById("checkoutModal").style.display = "none";
}

const productCheckboxes = document.querySelectorAll('.product-check');
const placeOrderBtn = document.getElementById('placeOrder');

function updateButtonState() {
    const anyChecked = Array.from(productCheckboxes).some(chk => chk.checked);
    placeOrderBtn.disabled = !anyChecked;
}

updateButtonState();

productCheckboxes.forEach(chk => {
    chk.addEventListener('change', updateButtonState);
});

const ongkirProvinsi = {
    jawa_barat: 8000,
    jawa_tengah: 5000,
    jawa_timur: 11000,
    diluar_jawa: 13000
};

document.getElementById("provinceSelect").addEventListener("change", function() {
    updateOngkir();
});

function updateOngkir() {
    const prov = document.getElementById("provinceSelect").value;
    const ongkir = ongkirProvinsi[prov] ?? 0;

    const subtotal = parseInt(
        document.getElementById("sum-subtotal").innerText.replace(/\D/g, "")
    ) || 0;

    const diskon = parseInt(
        document.getElementById("sum-diskon").innerText.replace(/\D/g, "")
    ) || 0;

    const total = subtotal - diskon + ongkir;

    document.getElementById("sum-ongkir").innerText = "Rp " + ongkir.toLocaleString();
    document.getElementById("sum-total").innerText = "Rp " + total.toLocaleString();
}

//file disimpan saat dipilih
document.getElementById("buktiTransfer").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById("previewImage").src = ev.target.result;
    };
    reader.readAsDataURL(file);
});

//gambar akan tampil saat di klik
document.getElementById("buktiTransfer").addEventListener("click", function() {
    const imgSrc = document.getElementById("previewImage").src;
    if (imgSrc) {
        document.getElementById("previewPopup").style.display = "block";
    }
});

document.addEventListener("click", function(e) {
    const popup = document.getElementById("previewPopup");
    const fileInput = document.getElementById("buktiTransfer");

    if (!popup.contains(e.target) && e.target !== fileInput) {
        popup.style.display = "none";
    }
});

 document.getElementById("checkoutForm").addEventListener("submit", function() {
        fillOrderData();
    });

</script>



</body>
</html> 