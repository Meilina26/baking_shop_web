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
    <p class="text-center mt-4">Produk tidak ditemukan.</p>
<?php endif; ?>
