<?php
define("ROOT",$_SERVER['DOCUMENT_ROOT'].'/compstore');

global $conn;
session_start();
require_once ROOT.'/php/db_connection.php';
require_once ROOT.'/php/functions.php';

if (!isset($_SESSION['customer_id']) || $_SESSION['customer_id'] === '') {
  $_SESSION['customer_id'] = '';
  echo '<script>console.log("Not logged in");</script>';
} else {
  echo "<script>console.log('You are logged in as " . $_SESSION['customer_id'] . "!');</script>";
}
?>

<!DOCTYPE html>
<html class="no-js" lang="">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <title>NovaNexus Technologies Sri Lanka | Upgrade Your World</title>

  <!-- CSS LINKS      ------------------------------------------------------>
  <link href="/compstore/css/style-boilerplate.css" rel="stylesheet">
  <link href="/compstore/css/style.css" rel="stylesheet">
  <link href="/compstore/css/header.css" rel="stylesheet">
  <link href="/compstore/css/footer.css" rel="stylesheet">
  <link href="/compstore/css/storeTest.css" rel="stylesheet">
  <link href="/compstore/css/productItem.css" rel="stylesheet">

  <!-- JavaScript Links     ------------------------------------------------>
  <script crossorigin="anonymous" src="/compstore/js/http_kit.fontawesome.com_dc6cb5dd0e.js"></script>
  <script src="/compstore/js/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
          crossorigin="anonymous"></script>
  <script src="/compstore/js/storeTest.js"></script>
  <script src="/compstore/js/app.js"></script>

  <!-- Boilerplate content  ------------------------------------------------>
  <meta content="" name="description">
  <meta content="" property="og:title">
  <meta content="" property="og:type">
  <meta content="" property="og:url">
  <meta content="" property="og:image">
  <meta content="" property="og:image:alt">

  <link href="/compstore/favicon.ico" rel="icon" sizes="any">
  <link href="/compstore/icon.png" rel="icon" type="image/svg+xml">
  <link href="/compstore/icon.png" rel="apple-touch-icon">

  <link href="/compstore/site.webmanifest" rel="manifest">
  <meta content="#000000" name="theme-color">
  <!--End of Boilerplate content  ------------------------------------------>
</head>

<body>
<!-- HEADER INCLUSION     ------------------------------------------------>
<?php include ROOT.'/template/header.php'; ?>


<!-- STORE PAGE SECTION     ------------------------------------------------>
<div class="section-wrapper" style="padding: 0 calc((100% - 1300px) / 2);">
  <div class="section-store">

    <!-- Sitemap ------------------------>
    <div class="store-sitemap">
      <?php generateSitemap($conn); ?>
    </div>

    <!-- Store section ------------------>
    <div class="store-content">

      <!-- Left side bar genertion -->
      <div class="store-sidebar">
        <?php generateSidebar($conn); ?>
      </div>

      <!-- Product Items section -->
      <div class="store-products">
        <?php
//        if (isset($_GET['stock']) || isset($_GET['brand']) || isset($_GET['min']) || isset($_GET['max']) ) {

//          generateFilteredProducts($conn);
//        }
//        generateProducts($conn, $_GET['search'] ?? '');
        generateFilteredProducts($conn);
//          echo '<h1>'.$_GET['search'].'</h1>'
        ?>
      </div>
    </div>
  </div>
</div>


<!-- FOOTER INCLUSION    ------------------------------------------------>
<?php include ROOT.'/template/footer.html'; ?>


</body>
</html>
