<?php
    namespace App\Models;
    use CodeIgniter\Model;

    class AdminModel extends Model {
        protected $table = 'admin';
        protected $primaryKey = 'id_admin';
        protected $allowFields = ['nama_admin', 'password_admin', 'telp_admin'];
    }
?>