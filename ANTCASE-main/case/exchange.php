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
				<li class="menu__list-item">
					<a href="stock.php">
						<div class="menu__box">
							<img src="../images/stock.svg" alt="">
							<div class="menu__item-name">Инвентарь</div>
						</div>
					</a>
				</li>
				<li class="menu__list-item active">
					<a href="exchange.php">
						<div class="menu__box">
							<img src="../images/exchange-active.svg" alt="">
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
	<section class="exchange">
		<div class="exchange__container">
			<h2 class="title">Обменять койны на скидку</h2>
			<form class="form" action="exchangego.php" method="post">
				<div class="exchange__box">
					<div class="exchange__box-item">
						<div class="label__inner"><label class="label" for="value">Количество</label><img class="coin" src="../images/coin.svg" alt=""></div>
						<input class="exchange__item" type="text" name="value" placeholder="0" required>
					</div>
					<div class="exchange__box-item">
						<img class="equals" src="../images/equals.svg" alt="">
					</div>
					<div class="exchange__box-item">
						<label class="label" for="result">Скидка</label>
						<input class="exchange__item exchange__discount" value="0%" readonly>
					</div>
				</div>
				<button class="btn signup__btn" type="submit">Обменять</button>
			</form>
		</div>
	</section>
	<footer class="footer">
		<p class="rules">Изображения принадлежат <a class="rules__link" href="https://ant-photo.eu">Antonio Photography</a></p>
	</footer>
</body>
</html>