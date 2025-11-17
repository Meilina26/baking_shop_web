<section class="order">
  <h1>Your Orders</h1>

  <!-- Tabs -->
  <div class="order-tabs">
    <button class="tab active">Orders</button>
    <button class="tab">Not Yet Shipped</button>
    <button class="tab">Cancelled Orders</button>
  </div>

  <!-- Order Cards -->
  <div class="order-list">
    <?php for ($i = 0; $i < 4; $i++): ?>
      <div class="order-card">
        <div class="order-left">
          <img src="<?= base_url('images/tools.jpg') ?>" alt="Produk">
          <div class="order-text">
            <h4>Data Order</h4>
            <p><strong>Nama Produk</strong></p>
            <p>Category : Alat</p>
            <p>$<?= number_format(4.8 + $i, 1) ?></p>
          </div>
        </div>
        <div class="order-right">
          <button>Details</button>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</section>
