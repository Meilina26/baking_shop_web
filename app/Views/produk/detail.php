<div class="container my-5">
    <div class="row">
        <div class="col-md-6 text-center">
            <img src="<?= base_url('images/' . $produk['img']) ?>" alt="<?= esc($produk['nama']) ?>" class="img-fluid rounded shadow-sm">
        </div>
        <div class="col-md-6">
            <h2><?= esc($produk['nama']) ?></h2>
            <h4 class="text-muted">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></h4>
            <p class="mt-3"><?= esc($produk['deskripsi']) ?></p>
            <a href="<?= base_url('/produk') ?>" class="btn btn-secondary mt-3">Kembali</a>
            <a href="<?= base_url('/cart/add/' . $produk['id']) ?>" class="btn btn-dark mt-3">Add to Cart</a>
        </div>
    </div>
</div>
