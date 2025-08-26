<?php
  session_start();
  require_once 'vendor/connect.php';
  $key = $_GET['key'];
  $password = $_GET['pass'];
  $passwordcheck = $_GET['passcheck'];
  if ($_SESSION['user']) header('Location: case/opencase.php');
  if (!$key) header('Location: /');
  $check_hash = mysqli_query($connect, "SELECT * FROM `users` WHERE `hash` = '$key'");
  if(mysqli_num_rows($check_hash) == 0) header('Location: /');
  // if(isset($_GET['change'])){
  // 	$password = md5($password);
  // 	mysqli_query($connect, "UPDATE `users` SET `password` = '$password' WHERE `hash` = '$key'");
  // 	mysqli_query($connect, "UPDATE `users` SET `hash` = 'NULL' WHERE `hash` = '$key'");
  // 	$_SESSION['message'] = '<div class="green">Пароль успешно изменен!</div>';
  // 	header('Location: /index.php');
  // }
  if(isset($_GET['change'])){
  	if ($password === $passwordcheck){
      $password = md5($password);
      mysqli_query($connect, "UPDATE `users` SET `password` = '$password' WHERE `hash` = '$key'");
     	mysqli_query($connect, "UPDATE `users` SET `hash` = 'NULL' WHERE `hash` = '$key'");
     	$_SESSION['message'] = '<div class="green">Пароль успешно изменен!</div>';
    	header('Location: /index.php');
    }else{
      $_SESSION['message'] = '<div class="red">Пароли не совпадают!</div>';
      header('Location: ../recover.php?key='.$key);
    }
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
					<h1 class="signup__title">Изменение пароля</h1>
				  <form class="signup__form" action="/recover.php" method="get" enctype="multipart/from-data">
					  <div class="signup__box">
						  <input class="input signup__input" type="password" name="pass" id="pass" placeholder="Новый пароль" minlength="8" required>
						  <div class="input__box input__box-eye"><img class="input__box-img input__box-img-eye" src="images/eye.svg" id="eye" alt=""></div>
					  </div>
					  <div class="signup__box">
						  <input class="input signup__input" type="password" name="passcheck" id="passcheck" placeholder="Подтвердите пароль" required>
						  <div class="input__box"><img class="input__box-img" src="images/checkpass.svg" alt=""></div>
					  </div>
					  <div id="attention">
					  	<?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
					  </div>
					  <input type="hidden" name="key" value="<?php echo $key; ?>">
					  <button class="btn signup__btn" type="submit" name="change">Изменить</button>
				  </form>
				</div>
			</section>
		</div>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="js/main.js"></script>
	</body>
</html>