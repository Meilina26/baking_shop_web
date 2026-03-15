<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="<?= base_url('css/detail.css') ?>">
</head>
<body>

<header class="detail-header">
    <a href="<?= base_url('admin/daftarBarang'); ?>" class="back-arrow">&larr;</a>
    EDIT BARANG
</header>

<div class="product-detail">

    <!--left img-->
    <div class="product-gallery">

        <?php 
        $gambar = explode(',', $produk['img']); 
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

    <!--right form-->
    <div class="product-info">

        <form action="<?= base_url('admin/updateBarang/' . $produk['ID']) ?>" method="post">

        <?= csrf_field() ?>

            <div class="info-box">
                <label class="label">Nama Barang</label>
                <input type="text" name="nama_barang" value="<?= esc($produk['nama_barang']) ?>" required class="value">
            </div>

            <div class="info-box">
                <label class="label">Harga</label>
                <input type="number" name="harga" value="<?= esc($produk['harga']) ?>" required class="value">
            </div>

            <div class="info-box">
                <label class="label">Gambar (nama file, pisahkan koma)</label>
                <input type="text" name="img" value="<?= esc($produk['img']) ?>" required class="value">
            </div>

            <div class="info-box">
                <label class="label">Kategori</label>
                <input type="text" name="kategori" value="<?= esc($produk['kategori']) ?>" class="value">
            </div>

            <div class="info-box">
                <label class="label">Deskripsi</label>
                <textarea name="deskripsi" class="value" rows="4"><?= esc($produk['deskripsi']) ?></textarea>
            </div>

            <button type="submit" class="btn-cart">SIMPAN PERUBAHAN</button>
        </form>

    </div>

</div>

<script>
function changeImage(el){
    document.getElementById("mainImage").src = el.src;
}

const mainImg = document.getElementById("mainImage");
const thumbs = document.querySelectorAll(".thumb");

if (thumbs.length > 0) {

    let images = [];
    thumbs.forEach(t => images.push(t.src));
    let currentIndex = 0;

    function updateImage() {
        mainImg.src = images[currentIndex];
        thumbs.forEach(t => t.style.border = "2px solid transparent");
        thumbs[currentIndex].style.border = "2px solid #6C1111";
    }

    const rightBtn = document.querySelector(".thumb-btn.right");
    const leftBtn  = document.querySelector(".thumb-btn.left");

    if (rightBtn && leftBtn) {
        rightBtn.addEventListener("click", function (e) {
            e.preventDefault();
            currentIndex = (currentIndex + 1) % images.length;
            updateImage();
        });

        leftBtn.addEventListener("click", function (e) {
            e.preventDefault();
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateImage();
        });
    }

    updateImage();
}
</script>
