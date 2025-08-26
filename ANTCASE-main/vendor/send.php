<?php
  session_start();
  require_once 'connect.php';
  $name = $_POST['name'];
  $check_name = mysqli_query($connect, "SELECT * FROM `users` WHERE `name` = '$name'");
  $user = mysqli_fetch_assoc($check_name);
  if (mysqli_num_rows($check_name) == 0){
    $_SESSION['message'] = '<div class="red">Такого пользователя не существует!</div>';
    header('Location: ../forgot.php');
  }else{
    $expire = time() + TIME_ACTIVE_LINK;
    $hash = md5($name . rand(1000, 9999));
    // mysqli_query($connect, "INSERT INTO `recover` (`id`, `hash`, `expire`, `name`) VALUES (NULL, '$hash', '$expire', '$name')");
    mysqli_query($connect, "UPDATE `users` SET `hash` = '$hash' WHERE `users`.`name` = '$name'");
    $link = "https://localhost/antcase/recover.php?key={$hash}";
    $body = "{$name}, перейдите по ссылке <a href='{$link}'>{$link}</a> чтобы изменить пароль. Ссылка действительна в течение 1 часа. Если вы этого не делали, то проигнорируете данное сообщение.";
    $sql = "SELECT * FROM `users` WHERE `name` = '$name'";
    if($result = $connect->query($sql)){
      foreach($result as $row){
        $usermail = $row["email"];
    }
  }
  mail($usermail, 'Восстановление пароля', $body);
  $_SESSION['message'] = '<div class="green">На почтовый адрес отправлена ссылка изменения пароля!</div>';
  header('Location: /');
  }