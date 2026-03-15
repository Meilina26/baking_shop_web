<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baking Shop</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">


</head>
<body>
   <header class="main-header">
    <div class="container">

        <!-- Logo -->
        <div class="logo">BAKING SHOP</div>

        <!-- Menu kanan -->
        <nav class="nav-menu">

            <a href="<?= base_url('/') ?>" 
               class="nav-link <?= service('uri')->getSegment(1)=='' ? 'active':'' ?>">Home</a>

            <a href="<?= base_url('/produk') ?>" 
               class="nav-link <?= service('uri')->getSegment(1)=='produk' ? 'active':'' ?>">Products</a>

            <a href="<?= base_url('/order') ?>" 
               class="nav-link <?= service('uri')->getSegment(1)=='order' ? 'active':'' ?>">Orders</a>

            <a href="<?= base_url('/cart') ?>" 
               class="nav-link <?= service('uri')->getSegment(1)=='cart' ? 'active':'' ?>">Cart</a>

            <!-- Ikon profil -->
            <a href="<?= base_url('/profile') ?>" 
               class="nav-link profile <?= service('uri')->getSegment(1)=='profile' ? 'active':'' ?>">
                <i class="fa fa-user-circle"></i>
            </a>

        </nav>

    </div>
</header>
</body>
</html>