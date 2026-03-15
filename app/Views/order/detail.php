<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order</title>

    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<style>
    .main-header .container { justify-content: left; }
    .nav-menu { margin: 0 auto; }
    .detail-right .credit {
        display: flex;
        justify-content: space-between;
        margin: 10px auto;
    }
    
    .detail-img {
        width: 100px;
        height: 100px;
        max-width: 30vw;
        max-height: 30vw;
        object-fit: cover;
        border-radius: 10px;
    }

</style>

<header class="main-header">
    <div class="container">
        <div class="logo">
            <a href="<?= base_url('order'); ?>" class="back-arrow">&larr;</a>
        </div>
        <nav class="nav-menu">
            <p class="nav-link">Detail Order</p>
        </nav>
    </div>
</header>

<div class="container">

    <?php foreach ($items as $item): ?>
        <div class="order-card" style="width:auto; margin: 20px;">
            <div class="order-left">
                <img src="<?= base_url('images/' . $item['gambar']) ?>"
                     style="width:90px; height:90px;" alt="Produk">
                <div class="order-text">
                    <p><strong><?= esc($item['nama_barang']) ?></strong></p>
                    <p>Jumlah : <?= $item['qty'] ?></p>
                </div>
            </div>
            <div class="order-right">
                <h4>Rp. <?= $item['harga'] * $item['qty'] ?></h4>
            </div>
        </div>
    <?php endforeach; ?>

    <hr>

    <div class="orderDetail" style="display:flex; justify-content: space-around;">
        <div class="detail-left" style="width:40%;">
            <h3>DATA ORDER</h3><br>

            <h2><?= esc($order['username'] ?? '-') ?></h2>
            <h4><?= esc($order['no_hp'] ?? '-') ?></h4><br>

            <p><?= esc($order['alamat'] ?? '-') ?></p>
        </div>

        <div class="detail-right" style="width:40%;">
            <div class="credit">
                <h3>Subtotal</h3>
                <h3>Rp. <?= $subtotal ?></h3>
            </div>
            <hr>

            <div class="credit">
                <h3>Ongkir</h3>
                <h3>Rp. <?= $ongkir ?></h3>
            </div>
            <hr>

            <div class="credit">
                <h3>Diskon</h3>
                <h3>Rp. <?= $diskon ?></h3>
            </div>
            <hr>

            <div class="credit">
                <h3>Total</h3>
                <h3>Rp. <?= $total ?></h3>
            </div>
        </div>
    </div>

    <hr>

    <div class="live-progres" style="display:flex; margin: 10px;">
        <div class="progres-chart" style="display:flex;flex-direction: column;align-items: center;">
            <div class="circle" style="width:25px;height:25px;border-radius:50%;background-color:red;"></div>
            <div class="block" style="width:3px;height:50px;background:black;"></div>
        </div>
        <div class="teks-progres-intinya" style="margin-left:10px;">
            <h3>Status Pesanan</h3>
            <h4><?= esc($order['status']) ?></h4>
        </div>
    </div>

</div>

</body>
</html>
