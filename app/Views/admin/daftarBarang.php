<section class="page-barang">
   <h2>ALL PRODUCT</h2>

<div class="product-topbar">

    <div class="select-kategori">
        <select id="filterKategori">
            <option value="semua">Semua Produk</option>
            <option value="alat">Alat</option>
            <option value="bahan">Bahan</option>
        </select>

        <a href="<?= base_url('admin/tambahBarang') ?>" class="btn-tambah">+Tambah Produk</a>    </div>

    <div class="user-search" id="userTable">
        <input type="text" id="searchInput" placeholder="Search Product">
        <i class="fa fa-search search-icon"></i>
    </div>

</div>


   <?php if(! empty($produk) && is_array($produk)): ?>
    <?php
        
        $perRow = 6;
        $rows = array_chunk($produk, $perRow);
    ?>
    <?php foreach($rows as $row): ?>
        <div class="product-row">
            <?php foreach($row as $p):
                $img = isset($p['img']) && $p['img'] !== '' ? trim(explode(',', $p['img'])[0]) : 'placeholder.jpg';
                $kategori = isset($p['kategori']) ? strtolower($p['kategori']) : '';
                $id = isset($p['ID']) ? $p['ID'] : (isset($p['id']) ? $p['id'] : '');
            ?>
                <div class="card" data-kategori="<?= esc($kategori) ?>">
                    <img src="<?= base_url('images/' . $img) ?>" alt="<?= esc($p['nama_barang'] ?? '') ?>">
                    <h4><?= esc($p['nama_barang'] ?? 'Unnamed') ?></h4>

                    <div class="card-actions">
                        <a href="<?= base_url('admin/editBarang/' . $id) ?>" class="btn-edit">Edit</a>
                        <a href="<?= base_url('admin/hapusBarang/' . $id) ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-center mt-4">Produk belum tersedia.</p>
<?php endif; ?>
</section>

<script>
let searchInput = document.getElementById('searchInput');
let filterKategori = document.getElementById('filterKategori');
let cards = document.querySelectorAll('.card');


function filterProducts() {
    let keyword = searchInput.value.toLowerCase();
    let kategori = filterKategori.value.toLowerCase();

    cards.forEach(card => {
        let nama = card.querySelector('h4').innerText.toLowerCase();
        let cardKategori = card.getAttribute('data-kategori').toLowerCase();

        let cocokSearch = nama.includes(keyword);
        let cocokKategori = (kategori === "semua" || cardKategori.includes(kategori));

        card.style.display = (cocokSearch && cocokKategori) ? '' : 'none';
    });

    hideEmptyRows(); 
}



searchInput.addEventListener('keyup', filterProducts);
filterKategori.addEventListener('change', filterProducts);

function hideEmptyRows() {
    document.querySelectorAll('.product-row').forEach(row => {

        let visible = 0;
        row.querySelectorAll('.card').forEach(card => {
            if (card.style.display !== "none") visible++;
        });

        row.classList.toggle('hidden', visible === 0);
    });
}


</script>

