<?php
  session_start();
  if (!$_SESSION['user']){
  	header('Location: ../');
  }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" href="../images/icon.svg" type="image/svg+xml">
	<link rel="stylesheet" href="../css/reset.css">
	<link rel="stylesheet" href="../css/main.css">
	<title>ANTCASE</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
	<header class="header">
		<img class="logo" src="../images/logo.svg" alt="">
		<div class="user__nav">
			<img src="../images/avatar.png" alt="">
			<div class="user__nav-info">
				<div class="user__nav-name"><?php echo $_SESSION['user']['name'];?></div>
				<div class="user__nav-count">
					<div class="user__nav-value"><?php echo $_SESSION['user']['coins'];?><img class="user__nav-coin" src="../images/coin.svg" alt=""></div>
				</div>
			</div>
		</div>
		<nav class="menu">
			<ul class="menu__list">
				<li class="menu__list-item active">
					<a href="opencase.php">
						<div class="menu__box">
							<img src="../images/case-active.svg" alt="">
							<div class="menu__item-name">Кейс</div>
						</div>
					</a>
				</li>
				<li class="menu__list-item">
					<a href="stock.php">
						<div class="menu__box">
							<img src="../images/stock.svg" alt="">
							<div class="menu__item-name">Инвентарь</div>
						</div>
					</a>
				</li>
				<li class="menu__list-item">
					<a href="exchange.php">
						<div class="menu__box">
							<img src="../images/exchange.svg" alt="">
							<div class="menu__item-name">Обменять валюту</div>
						</div>
					</a>
				</li>
				<li class="menu__list-item">
					<a href="../vendor/logout.php">
						<div class="menu__box">
							<img src="../images/logout.svg" alt="">
							<div class="menu__item-name">Выход</div>
						</div>
					</a>
				</li>
			</ul>
		</nav>
	</header>
	<section class="roulette">
		<div class="roulette__line">
			<div class="roulette__item">
				<img class="roulette__item-img" src="../images/quest.png" alt="">
				<img class="roulette__item-img" src="../images/quest.png" alt="">
				<img class="roulette__item-img" src="../images/quest.png" alt="">
				<img class="roulette__item-img" src="../images/quest.png" alt="">
				<img class="roulette__item-img" src="../images/quest.png" alt="">
			</div>
		</div>
		<div href="#" class="btn roulette__btn">Поймать матку</div>
	</section>
	<section class="stock">
		<h3 class="stock__title">В КЕЙСЕ:</h3>
		<div class="stock__items">
			<img src="../images/niger.png" alt="">
			<img src="../images/structor.png" alt="">
			<img src="../images/rubra.png" alt="">
			<img src="../images/flavus.png" alt="">
			<img src="../images/fusca.png" alt="">
			<img src="../images/caespitum.png" alt="">
			<img src="../images/nico.png" alt="">
			<img src="../images/brunnea.png" alt="">
			<img src="../images/barbarus.png" alt="">
			<img src="../images/venator.png" alt="">
			<img src="../images/leonardi.png" alt="">
			<img src="../images/rufipes.png" alt="">
			<img src="../images/metallica.png" alt="">
			<img src="../images/barbatus.png" alt="">
			<img src="../images/smaragdina.png" alt="">
			<img src="../images/forficata.png" alt="">
			<img src="../images/destructor.png" alt="">
			<img src="../images/gigas.png" alt="">
		</div>
	</section>
	<footer class="footer">
		<p class="rules">Изображения принадлежат <a class="rules__link" href="https://ant-photo.eu">Antonio Photography</a></p>
	</footer>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>