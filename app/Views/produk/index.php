<!-- ===== Hero Section ===== -->
<section class="hero-box">
  <form class="search-bar" action="<?= base_url('produk/search') ?>" method="get">
    <input type="text" name="keyword" placeholder="Search" required>
    <button type="submit">🔍</button>
  </form>
</section>

</section>

<!-- ===== Recommendation ===== -->
<section class="recommendation">
  <h2>ALL PRODUCT</h2>
  <div class="product-grid">
    <?php if (!empty($produk)): ?>
  <?php foreach ($produk as $p): ?>
    <div class="card">
      <img src="<?= base_url('images/' . $p['img']) ?>" alt="<?= esc($p['nama']) ?>">
      <h4><?= esc($p['nama']) ?></h4>
      <a href="<?= base_url('produk/detail/' . $p['id']) ?>" class="btn btn-dark btn-sm">View</a>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>Tidak ada produk tersedia.</p>
<?php endif; ?>
  </div>
</section>

