<head>
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>

<h2>Dashboard Admin</h2>
<div class="welcome-card">
    <div class="welcome-text">
        <h2>Hi, Admin</h2>
        <p>Selamat Datang di Baking Shop</p>
    </div>
</div>

<div class="dashboard-cards">

   <!-- CARD 1 -->
<div class="card revenue-card">
    <div class="card-icon">
        <i class="fas fa-users"></i>
    </div>
    <div class="card-info">
        <h3>Users</h3>
        <small><?= esc($totalUsers) ?></small>
    </div>
</div>

<!-- CARD 2 -->
<div class="card revenue-card">
    <div class="card-icon">
        <i class="fas fa-box-open"></i>
    </div>
    <div class="card-info">
        <h3>Product</h3>
        <small><?= esc($totalProduk) ?></small>
    </div>
</div>

<!-- CARD 3 -->
<div class="card revenue-card">
    <div class="card-icon">
        <i class="fas fa-shopping-cart"></i>
    </div>
    <div class="card-info">
        <h3>Orders</h3>
        <small><?= esc($totalOrder) ?></small>
    </div>
</div>

<!-- CARD 4 -->
<div class="card revenue-card">
    <div class="card-icon">
        <i class="fas fa-wallet"></i>
    </div>
    <div class="card-info">
        <h3>Payment</h3>
        <small><?= esc($totalPayment) ?></small>
    </div>
</div>


</div>

<div class="dashboard-charts">
    <div class="chart-box">
        <h4>Selamat Datang Di Dashboard Admin</h4>
        <p>Haiiiiiii</p>
        <div class="chart-placeholder">
            <div class="chart-bar-example"></div>
        </div>
    </div>
</div>