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
    .container{
        width: 80%;
        margin: 0 auto;
    }
    header {
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #7E5B37;
    }
    header h3{
        font-size: 50px;
    }
    .desc-profile{
        display: flex;
        margin: 50px 0;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .text-profile{
        margin: 5px 0;
        width: 80%;
        font-size: 20px;
    }
    .text-profile input{
        width: 100%;
        font-size: 20px;
        padding: 5px 15px;
    }
    .text-profile textarea{
        width: 100%;
        font-size: 20px;
    }
    .footer-profile button{
        padding: 20px 20px;
        font-size: 20px;
        background-color: #7E5B37;
        color: white;
        border: 0;
    }
</style>
<div class="container">
    <form action="/profile/upload/<?= $users['id']; ?>" method="post" enctype="multipart/form-data">
        <header>
            <h3>Profile</h3>
            <img src="<?= base_url('uploads/profile/' . ($users['images'] ?? 'default.jpg')) ?>" style="border-radius:50%; width:200px; height: 200px; object-fit:cover; margin: auto;" >
                <?= csrf_field() ?>
                <input type="hidden" name="ImagesLama" value="<?= $users['images'] ?>">
                <input type="file" name="Images" accept="image/*" required style="margin: 10px 0;" >
            </header>
            <div class="desc-profile">
                <div class="text-profile">
                <h2>Username</h2>
                <div class="bio">
                    <input type="text" value="<?= $users['username']?>" disabled >
                </div>
            </div>
            <div class="text-profile">
                <h2>Email</h2>
                <div class="bio">
                    <input type="text" value="<?= $users['email']?>" disabled>
                </div>
            </div>
            <div class="text-profile">
                <h2>Phone Number</h2>
                <div class="bio">
                    <input type="text" name="noHP" value="<?= $users['noHP']?>" >
                </div>
            </div>
            <div class="text-profile">
                <h2>Bio</h2>
                <div class="bio">
                    <textarea name="bio" id=""><?= $users['bio']?></textarea>
                </div>
            </div>
        </div>
        <div class="footer-profile" style="display: flex; justify-content: center ;align-items: center;" >
            <button type="submit">Save Profile</button>
        </div>
    </form>
</div>