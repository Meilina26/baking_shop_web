<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/produk.css') ?>">
</head>

<section class="produk">
    <form action="<?= base_url('produk/search') ?>" method="get" class="search-container" id="searchForm">
        <input type="text" name="keyword" id="keyword" placeholder="Search" required>
        <button type="submit"><i class="bi bi-search"></i></button>
    </form>
</section>

<section class="recommendation">
  <h2>ALL PRODUCT</h2>

  <div id="produk-list">
  <?php if (!empty($rows)): ?>
      <?php foreach($rows as $row): ?>
          <div class="product-row">
              <?php foreach($row as $p): ?>
                  <?php
                      $img = "";
                      if (!empty($p['img'])) {
                          $parts = explode(',', $p['img']);
                          $img = trim($parts[0]);
                      }
                  ?>
                  <div class="card">
                      <img src="<?= base_url('images/' . $img) ?>" alt="<?= esc($p['nama_barang']) ?>">
                      <h4><?= esc($p['nama_barang']) ?></h4>
                      <a href="<?= base_url('produk/detail/' . $p['ID']) ?>" class="btn btn-dark btn-sm">View</a>
                  </div>
              <?php endforeach; ?>
          </div>
      <?php endforeach; ?>
  <?php else: ?>
      <p class="text-center mt-4">Produk belum tersedia.</p>
  <?php endif; ?>
  </div>
</section>

<script>
document.getElementById("searchForm").addEventListener("submit", function(e){
    e.preventDefault(); 

    let keyword = document.getElementById("keyword").value;

    fetch("<?= base_url('produk/searchAjax') ?>?keyword=" + encodeURIComponent(keyword))
        .then(response => response.text())
        .then(html => {
            document.getElementById("produk-list").innerHTML = html;
        })
        .catch(err => console.error(err));
});
</script>
