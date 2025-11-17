<!-- ===== HERO SECTION ===== -->
<section class="hero-box">
    <div class="hero-content">
        <h1 class="hero-title">Baking Shop</h1>
        <p class="hero-subtitle">Premium Bakery</p>
        <p class="hero-desc">
            We bake & provide all kinds of fresh bakery products made from
            high-quality ingredients every single day.
        </p>
        <a href="<?= base_url('/product') ?>" class="hero-btn">Login</a>
    </div>
</section>

<!-- ===== Banner (Carousel) ===== -->
<section class="banner">

  <div class="carousel-container">
    <div class="container"></div>
    <div class="carousel">
      <div class="item" id="slide1">
        <img src="<?= base_url('images/banner-bakery.jpg') ?>">
      </div>
      <div class="item" id="slide2">
        <img src="<?= base_url('images/hero-bg.jpg') ?>">
      </div>
      <div class="item" id="slide3">
        <img src="<?= base_url('images/banner-bakery.jpg') ?>">
      </div>
    </div>

    <!-- TITIK -->
    <div class="dots">
  <span class="dot"></span>
  <span class="dot"></span>
  <span class="dot"></span>
</div>

  </div>
  </div>
</section>

<!-- ===== Recommendation ===== -->
<section class="recommendation">
  <h2>Recommendation</h2>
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

<script>
const carousel = document.querySelector('.carousel');
const dots = document.querySelectorAll('.dot');

carousel.addEventListener('scroll', () => {
    const index = Math.round(carousel.scrollLeft / carousel.clientWidth);
    dots.forEach((d,i) => d.classList.toggle('active', i === index));
});
</script>
