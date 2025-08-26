<?php
  session_start();
  if ($_SESSION['user']){
  	header('Location: case/opencase.php');
  }
?>
<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="icon" href="images/icon.svg" type="image/svg+xml">
		<link rel="stylesheet" href="css/reset.css">
		<link rel="stylesheet" href="css/style.css">
		<title>ANTCASE</title>
		<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
	</head>
	<body>
		<div class="container">
			<img class="logo" src="images/logo.svg" alt="">
			<section class="signup">
				<div class="signup__container">
					<h1 class="signup__title">Войти в аккаунт</h1>
				  <form class="signup__form" action="vendor/signin.php" method="post">
					  <div class="signup__box">
						  <input class="input signup__input" type="text" name="name" placeholder="Никнейм" required><div class="input__box"><img class="input__box-img" src="images/user.svg" alt=""></div>
					  </div>
					  <div class="signup__box">
						  <input class="input signup__input" type="password" name="pass" placeholder="Пароль" id="pass" required><div class="input__box input__box-eye"><img class="input__box-img" src="images/eye.svg" id="eye" alt=""></div>
					  </div>
					  <button class="btn signup__btn" type="submit">Войти</button>
				  </form>
				  <div id="attention">
					  <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
					</div>
				  <div class="signin__nav">
		        <a class="signin__link-pass" href="forgot.php">Забыл пароль?</a>
		        <a class="signin__link-signin" href="register.php">Регистрация</a>
		      </div>
				</div>
			</section>
		</div>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="js/main.js"></script>
	</body>
</html>