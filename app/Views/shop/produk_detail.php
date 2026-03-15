<?= $this->extend('layout/master'); ?>
<?= $this->section('content'); ?>

<section class="detail-produk">
  <div class="container">
    
    <?php if ($barang): ?>
      <div class="detail-wrapper">
        <img src="<?= base_url('uploads/' . $barang['gambar']) ?>" class="detail-img">

        <div class="detail-info">
          <h2><?= $barang['nama_barang']; ?></h2>
          <p><?= $barang['deskripsi']; ?></p>

          <h3>Harga : Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></h3>

          <a href="<?= base_url('/cart/add/' . $barang['id']); ?>" class="btn-add-cart">
            Tambah ke Keranjang
          </a>
        </div>
      </div>

    <?php else: ?>
      <p>Produk tidak ditemukan.</p>
    <?php endif; ?>

  </div>
</section>

<?= $this->endSection(); ?>
