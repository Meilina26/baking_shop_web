<!-- ===== HERO SECTION ===== -->
<section class="home">
    <div class="home-content">
        <h1 class="home-title">Baking Shop</h1>
        <p class="home-subtitle">Quality Ingredients for Perfect Results</p>
        <p class="home-desc">
            We provide a complete range of baking tools and high-quality ingredients to support your perfect creations every day
        </p>
        <a href="<?= base_url('/login') ?>" class="home-btn">Login</a>
    </div>
</section>

<!-- ===== Banner (Carousel) ===== -->
<section class="banner">

  <div class="carousel-container">
    <div class="container"></div>
    <div class="carousel">
      <div class="item" id="slide1">
        <img src="<?= base_url('images/cobaan2.jpg') ?>">
      </div>
      <div class="item" id="slide2">
        <img src="<?= base_url('images/iklan2.jpg') ?>">
      </div>
      <div class="item" id="slide3">
        <img src="<?= base_url('images/iklan3.jpg') ?>">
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
    <h2>RECOMENDATIONS</h2>

    <!-- Row 1 -->
    <div class="product-row">
        <?php foreach($produk_row1 as $p): ?>
            <?php $img = trim(explode(',', $p['img'])[0]); ?>
            <div class="card">
                <img src="<?= base_url('images/' . $img) ?>" alt="<?= esc($p['nama_barang']) ?>">
                <h4><?= esc($p['nama_barang']) ?></h4>
                <a href="<?= base_url('produk/detail/' . $p['ID']) ?>" class="btn btn-dark btn-sm">View</a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Row 2 -->
    <div class="product-row">
        <?php foreach($produk_row2 as $p): ?>
            <?php $img = trim(explode(',', $p['img'])[0]); ?>
            <div class="card">
                <img src="<?= base_url('images/' . $img) ?>" alt="<?= esc($p['nama_barang']) ?>">
                <h4><?= esc($p['nama_barang']) ?></h4>
                <a href="<?= base_url('produk/detail/' . $p['ID']) ?>" class="btn btn-dark btn-sm">View</a>
            </div>
        <?php endforeach; ?>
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
