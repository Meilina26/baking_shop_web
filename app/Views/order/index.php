<div class="order-page">

    <h1 class="judul-order">Your Orders</h1>

    <input type="radio" name="orderTab" id="tabOrders" checked hidden>
    <input type="radio" name="orderTab" id="tabCancelled" hidden>

    <div class="order-tabs">
        <label for="tabOrders" class="tab">Orders</label>
        <label for="tabCancelled" class="tab">Completed</label>
    </div>

    <div class="order-wrapper">
        <!-- Pending orders -->
        <div class="order-list" id="ordersList">
            <?php if(!empty($orders)): ?>
                <?php foreach ($orders as $o): ?>

                    <div class="order-card">
                        <div class="order-left">
                            <?php if (!empty($o['items']) && !empty($o['items'][0]['gambar'])): ?>
                                <img src="<?= base_url('images/'.$o['items'][0]['gambar']) ?>" alt="Thumbnail">
                            <?php else: ?>
                                <img src="<?= base_url('images/no-image.png') ?>" alt="No Image">
                            <?php endif; ?>

                            <div class="order-text">
                                <h4>Order #<?= $o['id'] ?></h4>
                                <p><strong>Tanggal: <?= $o['tanggal'] ?></strong></p>
                                <p><strong>Total Item: <?= count($o['items']) ?></strong></p>
                            </div>
                        </div>

                        <div class="order-right">
                            <button class="btn-cancel"><a href="/order/detail/<?= $o['id']?>">View Detail</a></button>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-msg">Anda belum memiliki Order barang!</p>
            <?php endif; ?>
        </div>

        <!-- Completed orders -->
        <div class="order-list" id="cancelledList" style="display:none;">
            <?php if(!empty($completed)): ?>
                <?php foreach ($completed as $c): ?>

                    <div class="order-card cancelled">
                        <div class="order-left">
                            <?php if (!empty($c['items'])): ?>
                                <img src="<?= base_url('images/'.$c['items'][0]['gambar']) ?>" alt="Thumbnail">
                            <?php else: ?>
                                <img src="<?= base_url('images/no-image.png') ?>" alt="No Image">
                            <?php endif; ?>

                            <div class="order-text">
                                <h4>Order #<?= $c['id'] ?></h4>
                                <p><strong>Tanggal: <?= $c['tanggal'] ?></strong></p>
                                <p><strong>Total Item: <?= count($c['items']) ?></strong></p>

                                <div style="margin-top:10px;">
                                    <?php foreach ($c['items'] as $item): ?>
                                        <p>- <?= $item['nama_barang'] ?> (x<?= $item['qty'] ?>)</p>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="order-right">
                            <button class="btn-cancel">Completed</button>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-msg">Anda belum memiliki orderan selesai!</p>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
    document.getElementById("tabOrders").addEventListener("change", () => {
        document.getElementById("ordersList").style.display = "flex";
        document.getElementById("cancelledList").style.display = "none";
    });

    document.getElementById("tabCancelled").addEventListener("change", () => {
        document.getElementById("ordersList").style.display = "none";
        document.getElementById("cancelledList").style.display = "flex";
    });
</script>
