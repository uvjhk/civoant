<?php
  session_start();
  require_once 'connect.php';
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['pass'];
  $passwordcheck = $_POST['passcheck'];
  $check_name = mysqli_query($connect, "SELECT * FROM `users` WHERE `name` = '$name'");
  if (mysqli_num_rows($check_name) > 0){
    $user = mysqli_fetch_assoc($check_name);
    $_SESSION['message'] = '<div class="red">Такой никнейм уже занаят!</div>';
    header('Location: ../register.php');
  }else{
    if ($name === preg_replace('/^[0-9\b]/i', '', $name)){

      if ($password === $passwordcheck){
      $password = md5($password);
      mysqli_query($connect, "INSERT INTO `users` (`id`, `name`, `email`, `password`, `coins`, `hash`) VALUES (NULL, '$name', ' $email', '$password', '2000', NULL)");
      $_SESSION['message'] = '<div class="green">Регистрация прошла успешно!</div>';
      header('Location: ../index.php');
      }else{
        $_SESSION['message'] = '<div class="red">Пароли не совпадают!</div>';
        header('Location: ../register.php');
      }
    }else{
      $_SESSION['message'] = '<div class="red">Недопустимые символы в никнейме!</div>';
      header('Location: ../register.php');
    }
  }
?>