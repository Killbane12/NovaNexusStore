<?php
if (isset($_SESSION['customer_id']) && $_SESSION['customer_id'] == !'') {
  $userLoginLabel = 'MY ACCOUNT';
//  include './php/fetch_customer_cart_item_count.php';
//  echo $count;
  $customerID = $_SESSION['customer_id'];
  $customerEmail = $_SESSION['customer_email'];
  $customerName = $_SESSION['customer_name'];
  $customerPhone = $_SESSION['customer_phone'];
  $customerAddress = $_SESSION['customer_address'];
  $cartItemCount = $_SESSION['cart_item_count'];
  echo $customerID . " " . $customerEmail . " " . $customerName . " " . $customerPhone;
  echo "<br>";
  echo $customerAddress;

} else {
  $userLoginLabel = 'LOGIN / REGISTER';
  $cartItemCount = 0;
}


?>

<header class="header" id="headerMain">
  <div class="header-logo" id="headerLogoBox">
    <img alt="logo" class="header-logo-img" src="/compstore/img/placeholder-logo.png">
  </div>
  <nav class="header-nav">
    <ul>
      <li><a href="/compStore">HOME</a></li>
      <li><a href="#">STORE</a></li>
      <li><a href="#">CONTACT US</a></li>
    </ul>
  </nav>
  <div class="header-search" id="searchBox">
    <input class="header-search-textbox" id="searchInput" name="search" placeholder="Search for products" type="text">
    <button class="header-search-button">
      <span class="fa-solid fa-magnifying-glass search-icon"></span>
    </button>
  </div>
  <div class="user-section" id="userSection">
    <div class="user-section-background"></div>
    <div class="user-section-content">

      <?php
      if ($userLoginLabel == 'LOGIN / REGISTER') {
        echo '<a class="user-section-item" href="login">
        <span>' . $userLoginLabel . '</span>
      </a>';
      } else {
        echo '<a class="user-section-item" href="logout">
        <span>' . $userLoginLabel . '</span>
        </a>';
      }
      ?>

      <a class="user-section-item wishlist-widget" href="#">
        <span class="fa-solid fa-heart tool-icon">
          <span class="badge">0</span>
        </span>
        <!--<img alt="Wishlist" src="./img/icons/wishlist-icon.svg">-->
      </a>

      <a class="user-section-item cart-widget" href="#">
        <span class="fa-solid fa-cart-shopping tool-icon">
          <span class="badge"><?php echo $cartItemCount; ?></span>
        </span>
        <!--<img alt="Cart" src="./img/icons/cart-icon.svg">-->
        <div class="cart-info">
          <span class="cart-subtotal">
            <span class="currency-symbol">රු.</span>
            <span class="amount">0.00</span>
          </span>
        </div>
      </a>
      <!--      <a class="user-section-item" href="#">-->
      <!--        <img alt="Cart" src="./img/icons/cart-icon.svg">-->
      <!--        <span class="badge">0</span>-->
      <!--      </a>-->
    </div>
  </div>
</header>

