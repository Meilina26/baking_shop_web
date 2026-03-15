
<head>
    <?= csrf_meta() ?>
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<main class="admin-main <?= $activeMenu ?>">


    <div class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-title">Baking Shop</span>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item <?= ($activeMenu == 'dashboard') ? 'active' : '' ?>">
                <a href="<?= base_url('admin/dashboard') ?>" class="menu-link">
                    <i class="fas fa-home menu-icon"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-item <?= ($activeMenu == 'daftarUser') ? 'active' : '' ?>">
                <a href="<?= base_url('admin/daftarUser') ?>" class="menu-link">
                    <i class="fas fa-users menu-icon"></i>
                    <span>Users</span>
                </a>
            </li>

            <li class="menu-item <?= ($activeMenu == 'daftarBarang') ? 'active' : '' ?>">
                <a href="<?= base_url('admin/daftarBarang') ?>" class="menu-link">
                    <i class="fas fa-box-open menu-icon"></i>
                    <span>Product</span>
                </a>
            </li>

            <li class="menu-item <?= ($activeMenu == 'order') ? 'active' : '' ?>">
                <a href="<?= base_url('admin/order') ?>" class="menu-link">
                    <i class="fas fa-shopping-cart menu-icon"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li class="menu-item <?= ($activeMenu == 'transaksi') ? 'active' : '' ?>">
                <a href="<?= base_url('admin/transaksi') ?>" class="menu-link">
                    <i class="fas fa-wallet menu-icon"></i>
                    <span>Payment</span>
                </a>
            </li>
        </ul>

        <div class="upgrade-btn-container">
            <button class="upgrade-btn">Log Out</button>
        </div>
    </div>

    
<div class="main-content">
    <?= $content ?? '' ?>
</div>


</main>
