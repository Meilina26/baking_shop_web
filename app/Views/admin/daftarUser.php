<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<h3 class="users-title">Users</h3>
<div class="user-search">
    <input type="text" id="searchInput" placeholder="Search Users">
    <i class="fa fa-search search-icon"></i>
</div>
<div class="users-wrapper">
<table class="user-table" id="userTable">
    <thead>
        <tr>
            <th>No</th>
            <th>Password</th>
            <th>Username</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach($users as $u): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($u['password_hash']) ?></td>
            <td><?= esc($u['username']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['noHP']) ?></td>
            <td><?= esc($u['status']) ?></td>

            <td>
    <div style="display: flex; gap: 8px;">

        <a href="#" 
   class="btn-edit"
   onclick="openEditModal(
       '<?= $u['id'] ?>',
       '<?= esc($u['username']) ?>',
       '<?= esc($u['email']) ?>',
       '<?= esc($u['noHP']) ?>',
       '<?= esc($u['status']) ?>',
   )">
    <i class="fa fa-edit"></i>
</a>


        <a href="<?= base_url('admin/daftarUser/delete/'.$u['id']) ?>" 
            class="btn-delete"
            onclick="return confirm('Yakin ingin menghapus data?')"
            title="Hapus">
                <i class="fa fa-trash"></i>
        </a>

    </div>
</td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Edit User</h3>

        <form id="editForm" method="POST">
            <?= csrf_field() ?>

            <label>Username</label>
            <input type="text" name="username" id="edit_username" required>

            <label>Email</label>
            <input type="email" name="email" id="edit_email" required>

            <label>No HP</label>
            <input type="text" name="no_hp" id="edit_no_hp" required>

            <label>Status</label>
            <select name="user_status" id="edit_status">
                <option value="active">Active</option>
                <option value="nonactive">Non Active</option>
            </select>

            <button type="submit" class="btn-save-user">
                Simpan
            </button>

            <button type="button" class="btn-cancel-user" onclick="closeModal()">
                Batal
            </button>
        </form>
    </div>
</div>
<script>
function openEditModal(id, username, email, no_hp, status, bio) {

    document.getElementById("edit_username").value = username;
    document.getElementById("edit_email").value = email;
    document.getElementById("edit_no_hp").value = no_hp;
    document.getElementById("edit_status").value = status;

    document.getElementById("editForm").action = "<?= base_url('admin/users/update/') ?>" + id;

   
    document.getElementById("editModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("editModal").style.display = "none";
}
</script>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll('#userTable tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
});
</script>

