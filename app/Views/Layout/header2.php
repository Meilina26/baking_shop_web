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

</head>
<style>
    .profile-navbar{
        position: fixed;
        right: 0;
        z-index: 2;
        width: 0;
        background-color: #F8F4E1;
        height: 100%;
        overflow-y: auto;
        transition: 0.3s;
    }
    .profile-navbar header{
        background-color: #7E5B37;
        border-radius: 0px 0px 50% 0px;
        display: flex;
        flex-direction: column;
        padding: 20px;
    }
    .profile-navbar header a{
        font-size: 30px;
        padding: 20px 10px;
        color: white;
    }
    .profile-navbar .container{
        margin: 0;
    }
    .profile-navbar .text-profile{
        margin: 30px 20px;
    }
    .profile-navbar .text-profile h3{
        margin: 0 20px;
    }
    .profile-navbar .bio{
        background-color: grey;
        margin: 0;
        padding: 10px 10px;
        border-radius: 50px;
        color: white;
        text-align: center;
    }
    @media screen and (max-width:700px){
        .logo{
            font-size: 20px;
        }
        .nav-menu .nav-link{
            margin: 0 8px;
        }
    }
</style>
<body>
    <div id="Sidenav" class="profile-navbar">
        <div class="container">
            <header>
                <a href="#" onclick="closeNav()">
                    <h3>Profile</h3>
                </a>
                <img src="<?= base_url('uploads/profile/' . ($users['images'] ?? 'default.jpg')) ?>" style="border-radius:50%; width:100px; height: 100px; object-fit:cover; margin: auto;" >
                <form action="/profile/upload/<?= $users['id']; ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="ImagesLama" value="<?= $users['images'] ?>">
            </form>
            </header>
            <div class="desc-profile">
                <div class="text-profile">
                    <h2>Username</h2>
                    <div class="bio">
                        <h3><?= $users['username']?></h3>
                    </div>
                </div>
                <div class="text-profile">
                    <h2>Email</h2>
                    <div class="bio">
                        <h3><?= $users['email']?></h3>
                    </div>
                </div>
                <div class="text-profile">
                    <h2>Phone Number</h2>
                    <div class="bio">
                        <h3><?= $users['noHP']?></h3>
                    </div>
                </div>
                <div class="text-profile">
                    <h2>Bio</h2>
                    <div class="bio">
                        <h4><?= $users['bio']?></h4>
                    </div>
                </div>
            </div>
            <div class="footer-profile" style="display: flex; justify-content: space-between ;align-items: center;" >
                <a href="/settings" style="font-size: 20px; " >
                    <p>Settings</p>
                </a>
                <a href="/logout" style="font-size: 20px; display: flex;" >
                    <img src="./images/logout.svg" style="width: 30px;" />
                    <p style="color: #F62F2F; margin: 0 10px;" >LOGOUT</p>
                </a>
            </div>
        </div>
    </div>
   <header class="main-header">
    <div class="container">

        <!-- Logo Kiri -->
        <div class="logo">BAKING SHOP</div>

        <!-- Menu Tengah (digeser ke kanan melalui CSS) -->
        <nav class="nav-menu">
            <a href="#" class="nav-link <?= service('uri')->getSegment(1)=='home' ? 'active':'' ?>">Home</a>
            <a href="<?= base_url('/produk') ?>" class="nav-link <?= service('uri')->getSegment(1)=='product' ? 'active':'' ?>">Products</a>
            <a href="<?= base_url('/order') ?>" class="nav-link <?= service('uri')->getSegment(1)=='order' ? 'active':'' ?>">Orders</a>
            <a href="<?= base_url('/cart') ?>" class="nav-link <?= service('uri')->getSegment(1)=='cart' ? 'active':'' ?>">Cart</a>

            <!-- Ikon Profil Baru -->
           <a href="#" 
           class="profile-icon <?= service('uri')->getSegment(1)=='profile' ? 'active':'' ?>" onclick="openNav()" >
            <i class="fa fa-user-circle"></i>
        </a>

    </div>
    <script>
        function openNav() {
        document.getElementById("Sidenav").style.width = "300px";
        }

        function closeNav() {
        document.getElementById("Sidenav").style.width = "0";
        }
    </script>
</header>
</body>
</html>