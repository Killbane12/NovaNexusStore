<?php
global $conn;
session_start();
require_once './php/db_connection.php'; // Assuming you have a file for database connection
require_once './php/functions.php'; // Include the file with our new functions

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
  <title>NovaNexus Computers Sri Lanka | Upgrade Your World</title>

  <!-- CSS LINKS      ------------------------------------------------------>
  <link href="./css/style-boilerplate.css" rel="stylesheet">
  <link href="./css/style.css" rel="stylesheet">
  <link href="./css/header.css" rel="stylesheet">
  <link href="./css/footer.css" rel="stylesheet">
  <link href="./css/main.css" rel="stylesheet">

  <!-- JavaScript Links     ------------------------------------------------>
  <script crossorigin="anonymous" src="./js/http_kit.fontawesome.com_dc6cb5dd0e.js"></script>
  <script src="./js/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
          crossorigin="anonymous"></script>
  <script src="./js/app.js"></script>

  <!-- Boilerplate content  ------------------------------------------------>
  <meta content="" name="description">
  <meta content="" property="og:title">
  <meta content="" property="og:type">
  <meta content="" property="og:url">
  <meta content="" property="og:image">
  <meta content="" property="og:image:alt">

  <link href="./favicon.ico" rel="icon" sizes="any">
  <link href="./icon.png" rel="icon" type="image/svg+xml">
  <link href="./icon.png" rel="apple-touch-icon">

  <link href="./site.webmanifest" rel="manifest">
  <meta content="#000000" name="theme-color">
  <!--End of Boilerplate content  ------------------------------------------>

  <style>
    .header {
      /*padding:0 2%;*/
    }
  </style>
</head>

<body>
<!-- HEADER INCLUSION     ------------------------------------------------>
<?php include './template/header.php'; ?>

<!-- CAROUSEL SECTION     ------------------------------------------------>
<div class="section-carousel">
  <div class="carousel-container">

    <div class="carousel-slide active">
      <img alt="Slide 1" src="./img/slide1.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">RTX 4090 24G</h2>
          <p>GIGABYTE</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 2" src="./img/slide2.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">Slide 2 Title</h2>
          <p>Slide 2 Description</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 3" src="./img/slide3.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">Slide 3 Title</h2>
          <p>Slide 3 Description</p>
        </div>
      </div>
    </div>
    <div class="carousel-slide">
      <img alt="Slide 4" src="./img/slide4.jpg">
      <div class="carousel-slide-content">
        <div class="carousel-slide-content-background"></div>
        <div class="carousel-slide-content-text">
          <h2 class="resize-text">Slide 4 Title</h2>
          <p>Slide 4 Description</p>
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
    <!--    <i class="fa-solid fa-chevron-left arrow-icon arrows-left"></i>-->
    <!--    <i class="fa-solid fa-chevron-right arrow-icon arrows-right"></i>-->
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




//    $width = $_POST['width'];
//    if(!isset($_POST['width'])){
////      $_SESSION['screen_size'] = array();
////      $_SESSION['screen_size']['width'] = intval($width);
//    }
//
//    if(!isset($_POST['width'])){
//      ?>
<!--      <script>-->
<!--        $(document).ready(function () {-->
<!--          getSize();-->
<!--        })-->
<!--        function getSize(){-->
<!--        console.log("test");-->
<!--          // document.getElementById('inp_width').value.clear();-->
<!--          document.getElementById('inp_width').value = window.innerWidth;-->
<!--          document.getElementById('form_size').submit();-->
<!--        }-->
<!--      </script>-->
<!--<!--      <body onload='getSize()'>-->-->
<!--        <form method='post' id='form_size'>-->
<!--          <input type='hidden' name='width' id='inp_width' value="hey"/>-->
<!--        </form>-->
<!--<!--      </body>-->-->
<!--      --><?php
//    }else{
////      var_dump($_SESSION['screen_size']);
//    }





//    $itemsPerRow = $_SESSION['screen_size'];
//    $windowWidth = "<script type='text/javascript'>document.write(window.innerWidth);</script>";
//    echo '<script> console.log("hi"+"'.$GLOBALS ['width'].'")</script>';
//    if ($GLOBALS ['width'] > 1500) {$itemsPerRow = 5;}else{$itemsPerRow = 4;}
    $extraItemsPerSide = 3;
    $rowIncrement = 0;

    for ($i = 0; $i < count($categories); $i += $itemsPerRow) {
      $rowIncrement++;
      echo "<div class='category-list-row row{$rowIncrement}'>";

      // Extra items before
      for ($j = 0; $j < $extraItemsPerSide; $j++) {
        echo "<div class='category-list-item'><div class='category-list-item-background' style='background-color: rgb(50 50 50 / 45%)'></div></div>";
      }

      // Actual category items
      for ($j = 0; $j < $itemsPerRow && ($i + $j) < count($categories); $j++) {
        $category = $categories[$i + $j];
        $categoryName = $category['category_name'];
        $imageName = strtolower(str_replace(' ', '_', $categoryName));
        $imagePath = '/compstore/img/catg_'.$imageName.'.jpg';
        echo "
                    <div class='category-list-item'>
                        <div class='category-list-item-background unskew_background' style='--img_url: url($imagePath)'></div>
                        <span class='category-list-item-label'>{$categoryName}</span>
                    </div>";
      }

      // Extra items after
      for ($j = 0; $j < $extraItemsPerSide; $j++) {
        echo "<div class='category-list-item'><div class='category-list-item-background' style='background-color: rgb(50 50 50 / 45%)'></div></div>";
      }

      echo "</div>";
    }
    ?>
  </div>
</div>

<!-- FEATURED SECTION    ------------------------------------------------>

<!--<div class="section-featured">-->
<!--  <div class="section-featured-title section-title">-->
<!--    <span class="section-featured-title-text">FEATURED</span>-->
<!--  </div>-->

<!--  <div class="featured-list-section">-->
<!--    <div class="featured-list-item">-->
<!--      <div class="featured-item-imageBox">-->
<!--        <div class="featured-item-imageBox-img">-->
<!--          <img src="./img/item-00001.jpg" alt="item000-1">-->
<!--        </div>-->
<!--        <div class="discount_badge">50%</div>-->
<!--      </div>-->
<!--      <div class="featured-item-text">-->
<!--        <span class="featured-item-text-name">Gigabyte Z790 Aorus Elite AX ATX Motherboard</span>-->
<!--        <div class="featured-item-text-price">-->
<!--          <div class="item-amount">-->
<!--            <span class="price_unit">රු. </span>-->
<!--            <span class="featured-item-text-msr_price">159,500.00</span>-->
<!--          </div>-->
<!--          <div class="item-current_amount" id="curentAmount">-->
<!--            <span class="price_unit">රු. </span>-->
<!--            <span class="featured-item-text-msr_price">145,000.00</span>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->

<!--  </div>-->

<!--</div>-->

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
