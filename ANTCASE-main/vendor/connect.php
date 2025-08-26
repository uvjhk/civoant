<?php
  $connect = mysqli_connect('localhost', 'root', 'root', 'antcase');
  if (!$connect){
  	die('Error connect to DataBase');
  }
  define("TIME_ACTIVE_LINK", 60);
?>