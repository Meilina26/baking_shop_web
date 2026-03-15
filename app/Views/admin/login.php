<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <style>
        body{
            background-color: #F8F4E1;
        }
        .container{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 80vh;
        }
        .container form{
            display: flex;
            flex-direction: column;
        }
        .container form button{
            background-color: #6C1111;
            border: 0;
            color: white;
            padding: 15px 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Login Admin</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form action="/admin/dologin" method="post">
        <?= csrf_field() ?>

        <label>Nama Admin</label>
        <input type="text" name="nama_admin" required><br>

        <label>Password</label>
        <input type="password" name="password_admin" required><br>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
