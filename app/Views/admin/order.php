<head>
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<div class="orders-container">
    <div class="orders-header">
        <h2>Orders</h2>

        <div class="user-search" id="userTable">
        <input type="text" id="searchInput" placeholder="Search Order">
        <i class="fa fa-search search-icon"></i>
        </div>
    </div>

    <table class="orders-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>ID Order</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
       
<tbody>
<?php if (!empty($orders)) : ?>
    <?php $no = 1; foreach ($orders as $o) : ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= esc($o['first_name']) ?></td>
        <td>Order #<?= $o['id'] ?></td>
        <td
      <form action="<?= base_url('admin/updateStatus') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

    <select name="status">
        <option value="pending"  <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
        <option value="process"  <?= $o['status']=='process'?'selected':'' ?>>Process</option>
        <option value="shipping" <?= $o['status']=='shipping'?'selected':'' ?>>Shipping</option>
        <option value="success"  <?= $o['status']=='success'?'selected':'' ?>>Success</option>
    </select>

    <button type="submit" class="btn-action btn-detail">
        Update
    </button>
</form>

</td>
   
       <td class="aksi-col">
    <div class="aksi-wrap">

        <a href="<?= base_url('order/detail/'.$o['id']) ?>"
           class="btn-action btn-detail">
           Detail
        </a>

        <a href="<?= base_url('admin/hapusOrder/'.$o['id']) ?>"
           class="btn-action btn-hapus"
           onclick="return confirm('Yakin ingin menghapus order ini?')">
           Hapus
        </a>

    </div>
</td>

</td>

</td>

    </tr>
    <?php endforeach ?>
<?php else : ?>
    <tr>
        <td colspan="5" style="text-align:center;">Belum ada order</td>
    </tr>
<?php endif ?>

</tbody>

    </table>
</div>
<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll(".orders-table tbody tr");

    rows.forEach(function (row) {
        let text = row.textContent.toLowerCase();

        if (text.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>