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
				<li class="menu__list-item">
					<a href="opencase.php">
						<div class="menu__box">
							<img src="../images/case.svg" alt="">
							<div class="menu__item-name">Кейс</div>
						</div>
					</a>
				</li>
				<li class="menu__list-item active">
					<a href="stock.php">
						<div class="menu__box">
							<img src="../images/stock-active.svg" alt="">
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
	<section class="stockbox">
		<div class="stockbox__container">
			<h2 class="title">Инвентарь</h2>
			<div class="sbox__slider">
				<div class="stockbox__item">
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
					<div class="stockbox__item-ant">
						<img src="../images/niger.png" alt="">
					</div>
				</div>
			</div>
		</div>
	</section>
	<footer class="footer">
		<p class="rules">Изображения принадлежат <a class="rules__link" href="https://ant-photo.eu">Antonio Photography</a></p>
	</footer>
</body>
</html>