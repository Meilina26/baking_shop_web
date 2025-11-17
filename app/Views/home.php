<?= $this->include('layout/header1'); ?>

<!-- ===== Hero Section ===== -->
<section class="hero">
  <div class="hero-text">
    <h1>BAKING SHOP</h1>
    <p>We bake & provide all kinds of baking supplies</p>
    <button class="btn-login">Login</button>
  </div>
</section>

<!-- ===== Banner ===== -->
<section class="banner">
  <img src="<?= base_url('images/banner-bakery.jpg') ?>" alt="Bakery Banner">
</section>

<!-- ===== Recommendation ===== -->
<section class="recommendation">
  <h2>RECOMMENDATION</h2>
  <div class="product-grid">
    <?php for ($i=0; $i<6; $i++): ?>
      <div class="card">
        <img src="<?= base_url('images/tools.jpg') ?>" alt="Product">
        <button>View</button>
      </div>
    <?php endfor; ?>
  </div>
</section>

<?= $this->include('layout/footer1'); ?>
