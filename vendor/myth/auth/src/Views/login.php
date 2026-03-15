<?= $this->extend($config->viewLayout) ?>
<?= $this->section('main') ?>

	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gayathri:wght@100;400;700&family=Mogra&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


	<style>
		body{
			background-color: #F8F4E1;
		}
		.form-control{
			background-color: #FFCFA4;
			filter: drop-shadow(-5px 10px 1px rgba(0,0,0,25%));
			font-family: 'Raleway';
			font-weight: 500;
			border: 1px solid #FFCFA4;
			border-radius: 10px;
			color: #543310;
			height: auto;
		}
		.form-group{
			padding: 10px 0;
		}
		.form-group input::placeholder{
			color: #543310;
		}
		.form-group input{
			padding-left: 45px;
			padding-top: 10px;
			padding-bottom: 10px;
		}
		.form-group img{
			position: absolute;
			z-index: 2;
			width: 2.5rem;
			height: 2.5rem;
			margin: 0 0.25rem;
			transform: translateY(5%);
		}
		@media screen and (max-width:800px) {
			.back1 {
				width: 75% !important;
			}
			input{
				font-size: 1.5rem !important;
			}
			.form-group img{
			margin: 0.5rem 0.25rem;
		}
		}
	</style>

	<img class="back1" src="/images/Ellipse1.png" alt="" style="width:50%; height: 100%; position:absolute; top:0; left:0;">
	<img class="back1" src="/images/Ellipse2.png" alt="" style="width:25%; height: 100%; position:absolute; top:0; left:0;">
<div class="container">
	<div class="row" style="justify-content: flex-end;align-items: center;height: 80vh;">
		<div class="col-sm-6">
			<div>
				<h1 style='font-family: "Mogra"; font-weight: 700; color: #543310; text-align: center;'>Bonjour!</h1>
				<p style='font-family: "Gayathri"; text-align:center;'>Log into your account to continue</p>
				<a href="/admin/login" style="text-align:center;" >an admin?</a>
				<div class="card-body">

					<?= view('Myth\Auth\Views\_message_block') ?>

					<form style='display: flex; flex-direction: column;' action="<?= url_to('login') ?>" method="post">
						<?= csrf_field() ?>

<?php if ($config->validFields === ['email']): ?>
						<div class="form-group">
							<input type="email" class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>"
								   name="login" placeholder="Email or Phone Number">
							<div class="invalid-feedback">
								<?= session('errors.login') ?>
							</div>
						</div>
<?php else: ?>
						<div class="form-group">
							<img class="icon" src="/images/Contacts.svg" alt="">
							<input type="text" class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>"
								   name="login" placeholder="Email or Phone Number">
							<div class="invalid-feedback">
								<?= session('errors.login') ?>
							</div>
						</div>
						<?php endif; ?>
						
						<div class="form-group">
							<img class="icon" src="/images/Icon.svg" >
							<input type="password" name="password" class="form-control  <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" placeholder="Password">
								<div class="invalid-feedback">
									<?= session('errors.password') ?>
								</div>
						</div>

<?php if ($config->allowRemembering): ?>
						<div class="form-check">
							<label class="form-check-label">
								<input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')) : ?> checked <?php endif ?>>
								<?=lang('Auth.rememberMe')?>
							</label>
						</div>
<?php endif; ?>

						<br>

						<button type="submit" style='background-color: #6C1111; border: 1px solid #6C1111; color:white; border-radius: 20px; padding: 5px 50px; font-size: 20px; margin: 0 auto; '>LOG IN</button>
					</form>

					<hr>

<?php if ($config->allowRegistration) : ?>
					<p><a href="<?= url_to('register') ?>"><?=lang('Auth.needAnAccount')?></a></p>
<?php endif; ?>
<?php if ($config->activeResetter): ?>
					<p><a href="<?= url_to('forgot') ?>"><?=lang('Auth.forgotYourPassword')?></a></p>
<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
</div>

<?= $this->endSection() ?>
