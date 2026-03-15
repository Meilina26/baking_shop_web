<div class="orders-container">
    <div class="orders-header">
        <h2>Payment</h2>

        <div class="search-box">
            <input type="text" placeholder="Search">
            <i class="fas fa-search"></i>
        </div>
    </div>

    <table class="orders-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>ID Order</th>
                <th>Total</th>
                <th>Bukti</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($orders)): ?>
                <?php $no = 1; ?>
                <?php foreach ($orders as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= esc($row['first_name']); ?></td>
                    <td>Order #<?= $row['id']; ?></td>
                    <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                    <td class="aksi-col">
                        <?php if (!empty($row['bukti_pembayaran'])): ?>
                            <a href="<?= base_url('uploads/uploads' . $row['bukti_pembayaran']); ?>" target="_blank">
                                <button class="btn-detail">Lihat</button>
                            </a>
                        <?php else: ?>
                            <button class="btn-detail" disabled>Belum Ada</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Data transaksi belum ada</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
