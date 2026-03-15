<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="<?= base_url('css/detail.css') ?>">
</head>

<body>

<header class="detail-header">
    <a href="<?= base_url('home/index'); ?>" class="back-arrow">&larr;</a>
    SHOP
</header>

<div class="product-detail">
<div class="product-gallery">
    <?php 
    // Ambil gambar dari database
    $gambar = explode(',', $barang['img']); 
    $gambarUtama = trim($gambar[0]);
    ?>
    <img id="mainImage" src="<?= base_url('images/' . $gambarUtama) ?>" class="main-image">

    <div class="thumbnail-wrapper">
        <button class="thumb-btn left">❮</button>
        <div class="thumbnail-list" id="thumbContainer">
            <?php foreach($gambar as $g): 
                if(trim($g) == "") continue; ?>
                <img src="<?= base_url('images/' . trim($g)) ?>" class="thumb" onclick="changeImage(this)">
            <?php endforeach; ?>
        </div>
        <button class="thumb-btn right">❯</button>
    </div>

</div>

<!-- DESKRIPSI BARANG -->
<div class="product-info">

    <h1 class="product-title"><?= $barang['nama_barang']; ?></h1>

    <p class="product-price">Rp <?= number_format($barang['harga'],0,',','.'); ?></p>

    <div class="info-box">
        <div class="label">Kategori</div>
        <div class="value"><?= $barang['kategori']; ?></div>
    </div>

    <div class="info-box">
        <div class="label">Deskripsi</div>
        <div class="value"><?= $barang['deskripsi']; ?></div>
    </div>

    <form action="<?= base_url('cart/add') ?>" method="post" id="formCart">
        <?= csrf_field() ?>
        <input type="hidden" name="ID" value="<?= $barang['ID']; ?>">
        <input type="hidden" name="nama_barang" value="<?= $barang['nama_barang']; ?>">
        <input type="hidden" name="harga" value="<?= $barang['harga']; ?>">
        <input type="hidden" name="img" value="<?= $barang['img']; ?>">
        <input type="hidden" name="qty" id="qtySend" value="1">

        <div class="qty-control">
            <button type="button" class="btn-minus">−</button>
            <input type="text" id="qty-input" value="1" readonly>
            <button type="button" class="btn-plus">+</button>
        </div>

        <button type="submit" class="btn-cart">ADD TO CART</button>
    </form>
</div>
</div>

<script>
// js Ganti gambar utama
function changeImage(el){
    document.getElementById("mainImage").src = el.src;
}

// panah kiri/kanan
const mainImg = document.getElementById("mainImage");
const thumbs = document.querySelectorAll(".thumb");
let images = [];
thumbs.forEach(t => images.push(t.src));
let currentIndex = 0;

function updateImage() {
    mainImg.src = images[currentIndex];
    thumbs.forEach(t => t.style.border = "2px solid transparent");
    thumbs[currentIndex].style.border = "2px solid #6C1111";
}

document.querySelector(".thumb-btn.right").addEventListener("click", function () {
    currentIndex = (currentIndex + 1) % images.length;
    updateImage();
});

document.querySelector(".thumb-btn.left").addEventListener("click", function () {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateImage();
});

updateImage();

// Qty control
const qtyInput = document.getElementById('qty-input');
const qtySend = document.getElementById('qtySend');
document.querySelector('.btn-minus').addEventListener('click', function(){
    let val = parseInt(qtyInput.value);
    if(val > 1) qtyInput.value = val - 1;
    qtySend.value = qtyInput.value;
});
document.querySelector('.btn-plus').addEventListener('click', function(){
    let val = parseInt(qtyInput.value);
    qtyInput.value = val + 1;
    qtySend.value = qtyInput.value;
});
</script>

</body>
</html>

<script>
// qty dari input user → dikirim ke hidden
document.querySelector('.qty-box input[type="number"]').addEventListener('input', function() {
    document.getElementById('qtySend').value = this.value;
});
</script>


    </div>

</div>

<script>
function changeImage(el){
    document.getElementById("mainImage").src = el.src;
}
</script>

</body>
</html>
