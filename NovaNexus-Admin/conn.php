<?php
require_once __DIR__ . '/../php/config.php';

$con = mysqli_connect($db_host, $db_user, $db_password, $db_name);

if (!$con) {
  die('Connection failed: ' . mysqli_connect_error());
}
