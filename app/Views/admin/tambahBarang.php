<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="<?= base_url('css/tambahBarang.css') ?>">
    <style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(180deg, #f3eadb, #f6f6f6);
    margin: 0;
}

/* HEADER */
.detail-header {
    background: linear-gradient(90deg, #6f4a28, #8a5a30);
    color: white;
    padding: 18px;
    font-size: 20px;
    font-weight: 700;
    text-align: center;
    position: sticky;
    top: 0;
    z-index: 10;
}

.back-arrow {
    position: absolute;
    left: 20px;
    top: 18px;
    color: white;
    text-decoration: none;
    font-size: 22px;
}

/* CONTAINER */
.add-container {
    max-width: 680px;
    margin: 40px auto;
    background: #6f4a28;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border: 1px solid #eadcc5;
}

/* FORM */
.add-form .form-row {
    margin-bottom: 20px;
}

label {
    font-size: 14px;
    font-weight: 600;
    color: #e7ddd5ff;
    margin-bottom: 6px;
}

input,
select,
textarea {
    width: 100%;
    padding: 12px 2px;
    border-radius: 10px;
    border: 1.5px solid #d1bfa3;
    font-size: 15px;
    background: white;
    transition: 0.2s ease;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #8a5a30;
    box-shadow: 0 0 0 3px rgba(138, 90, 48, 0.15);
    outline: none;
}

/* ACTION BUTTON */
.btn-save {
    width: 100%;
    background: #c59e5fff;
    color: white;
    padding: 14px;
    font-size: 16px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 700;
    margin-top: 10px;
    transition: 0.2s;
}

.btn-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.25);
}

/* CANCEL */
.btn-cancel {
    display: block;
    background: #c59e5fff;
    text-align: center;
    margin-top: 14px;
    padding: 12px;
    color: #000;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.2s;
}

.btn-cancel:hover {
    background: #fa2d26ff;
    color: white;
}
</style>

</head>
<body>
<header class="detail-header">
    <a href="<?= base_url('admin/daftarBarang'); ?>" class="back-arrow">&larr;</a>
    TAMBAH BARANG
</header>

<div class="add-container">

    <form action="<?= base_url('admin/simpanBarang') ?>" method="post" class="add-form">
        <?= csrf_field() ?>

        <div class="form-row">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>
        </div>

        <div class="form-row">
            <label>Harga</label>
            <input type="number" name="harga" placeholder="Masukkan harga" required>
        </div>

        <div class="form-row">
            <label>Gambar (nama file, pisahkan koma)</label>
            <input type="text" name="img" placeholder="Contoh: Tepung1.jpg,Tepung2.jpg" required>
        </div>

        <div class="form-row">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Alat">Alat</option>
                <option value="Bahan">Bahan</option>
            </select>
        </div>

        <div class="form-row">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi barang"></textarea>
        </div>

        <button type="submit" class="btn-save">SIMPAN</button>
        <a href="<?= base_url('admin/daftarBarang') ?>" class="btn-cancel">BATAL</a>

    </form>

</div>

</body>
</html>
