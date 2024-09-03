<?php
define("ROOT",$_SERVER['DOCUMENT_ROOT'].'/compstore');

global $conn;
session_start();
require_once './php/db_connection.php';
require_once './php/functions.php';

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
  <link href="/compstore/css/main.css" rel="stylesheet">
  <link href="/compstore/css/productItem.css" rel="stylesheet">

  <!-- JavaScript Links     ------------------------------------------------>
  <script crossorigin="anonymous" src="/compstore/js/http_kit.fontawesome.com_dc6cb5dd0e.js"></script>
  <script src="/compstore/js/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
          crossorigin="anonymous"></script>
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

  <style>.featured-list-item {
      /* DO NOT DELETE THIS STYLE */
      width: calc(25% - 20px) !important;
    }
  </style>

</head>

<body>
<!-- HEADER INCLUSION     ------------------------------------------------>
<?php include ROOT.'/template/header.php'; ?>

<!-- CAROUSEL SECTION     ------------------------------------------------>
<div class="section-carousel">
  <div class="carousel-container">

    <div class="carousel-slide active">
      <img alt="Slide 1" src="./img/slide1.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background active" id="carouselContentBG"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">GEFORCE RTX 4090 24G</h2>
          <p>ZOTAC GAMING AMP EXTREME AIRO</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 2" src="./img/slide2.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">LOGITECH G305 LIGHTSPEED</h2>
          <p>Wireless Gaming Mouse</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 3" src="./img/slide3.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">RAZER KRAKEN V3 PRO</h2>
          <p>THE DEEPEST IMMERSION. UNLEASHED.</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 4" src="./img/slide4.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">DELL G7 15 GAMING LAPTOP</h2>
          <p>DELL GAMING. UNLEASH YOUR POWER</p>
        </div>
      </div>
    </div>
  </div>

  <div class="carousel-indicators">
    <span class="indicator active"></span>
    <span class="indicator"></span>
    <span class="indicator"></span>
    <span class="indicator"></span>
  </div>

  <div class="carousel-arrows">
    <div class="arrow-icon arrows-left">
      <i class="fa-solid fa-chevron-left"></i>
    </div>
    <div class="arrow-icon arrows-right">
      <i class="fa-solid fa-chevron-right"></i>
    </div>
  </div>
</div>

<!-- CATEGORY SECTION     ------------------------------------------------>

<div class="section-category">
  <div class="section-category-title section-title">
    <span class="section-category-title-text">CATEGORY</span>
  </div>
  <div class="category-list-section">

    <?php
    $categories = fetchCategories($conn);
    $itemsPerRow = 5;
    $extraItemsPerSide = 3;
    $rowIncrement = 0;

    for ($i = 0; $i < count($categories); $i += $itemsPerRow) {
      $rowIncrement++;
      echo "<div class='category-list-row row{$rowIncrement}'>";

      // Extra items before
      for ($j = 0; $j < $extraItemsPerSide; $j++) {
        echo "<div class='category-list-item'><div class='category-list-item-background' style='background-color: rgb(0 120 255 / 15%)'></div></div>";
      }

      // Actual category items
      for ($j = 0; $j < $itemsPerRow && ($i + $j) < count($categories); $j++) {
        $category = $categories[$i + $j];
        $categoryName = $category['category_name'];
        $imageName = strtolower(str_replace(' ', '_', $categoryName));
        $imagePath = '/compstore/img/catg_' . $imageName . '.jpg';
        echo "
                    <div class='category-list-item' id='catListItem' value='$categoryName' onclick='window.location.href=\"./storeTesting?search=$categoryName\"'>
                        <div class='category-list-item-background unskew_background' style='--img_url: url($imagePath)'></div>
                        <span class='category-list-item-label'>{$categoryName}</span>
                    </div>";
      }

      // Extra items after
      for ($j = 0; $j < $extraItemsPerSide; $j++) {
        echo "<div class='category-list-item'><div class='category-list-item-background' style='background-color: rgb(0 120 255 / 15%)'></div></div>";
      }

      echo "</div>";
    }
    ?>
  </div>
</div>

<!-- FEATURED SECTION    ------------------------------------------------>

<div class="section-featured">
  <div class="section-featured-title section-title">
    <span class="section-featured-title-text">FEATURED PRODUCTS</span>
  </div>
  <div class="featured-list-section">
    <?php
    $featuredProducts = fetchFeaturedProducts($conn);
    foreach ($featuredProducts as $product) {
      echo generateProductItemHTML($product);
    }
    ?>
  </div>
</div>

<!-- FOOTER INCLUSION    ------------------------------------------------>
<?php include './template/footer.html'; ?>


</body>

</html>
