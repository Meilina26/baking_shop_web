<div class="detail-container">
  <img src="<?= base_url('images/' . $produk['img']) ?>" alt="<?= esc($produk['nama']) ?>">
  <div class="detail-info">
    <h2><?= esc($produk['nama']) ?></h2>
    <p>Harga: Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
    <p>Deskripsi: <?= esc($produk['deskripsi'] ?? 'Belum ada deskripsi.') ?></p>
    <a href="<?= base_url('/cart/add/' . $produk['id']) ?>" class="btn btn-dark">Tambah ke Keranjang</a>
  </div>
</div>
