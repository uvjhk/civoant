<?php
  session_start();
  require_once 'connect.php';
  $name = $_POST['name'];
  $password = md5($_POST['pass']);
  $check_user = mysqli_query($connect, "SELECT * FROM `users` WHERE `name` = '$name' AND `password` = '$password'");
  if (mysqli_num_rows($check_user) > 0){
  	$user = mysqli_fetch_assoc($check_user);
    $_SESSION['user'] = [
      "id" => $user['id'],
      "name" => $user['name'],
      "email" => $user['email'],
      "coins" => $user['coins']
    ];
    header('Location: ../case/opencase.php');
  }else{
  	$_SESSION['message'] = '<div class="red">Неверный логин или пароль!</div>';
    header('Location: ../index.php');
  }
?>