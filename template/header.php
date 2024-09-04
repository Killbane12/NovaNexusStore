<?php

if (isset($_SESSION['customer_id']) && $_SESSION['customer_id'] == !'') {
  $userLoginLabel = 'MY ACCOUNT';

  $customerID = $_SESSION['customer_id'];
  $customerEmail = $_SESSION['customer_email'];
  $customerName = $_SESSION['customer_name'];
  $customerPhone = $_SESSION['customer_phone'];
  $customerAddress = $_SESSION['customer_address'];
  $cartItemCount = $_SESSION['cart_item_count'];

  //mewa damme for testing only
//  echo $customerID . " " . $customerEmail . " " . $customerName . " " . $customerPhone;
//  echo "<br>";
//  echo $customerAddress;

} else {
  $userLoginLabel = 'LOGIN / REGISTER';
  $cartItemCount = 0;
}

$userOptions2 = '';

if ($userLoginLabel === 'LOGIN / REGISTER') {
  $userOptions = '<div class="user-section-item-wrapper">
                    <a class="user-section-item" href="/compstore/login">
                        <span>' . $userLoginLabel . '</span>
                    </a>
                  </div>';
} else {
  $userOptions = '<div class="user-section-item-wrapper user-dropdown-menu" id="userNameLabelWrapper">
                    <a class="user-section-item" id="userNameLabel">
                        <span>' . $userLoginLabel . '</span>
                    </a>
                  </div>';

  $userOptions2 = '<div class="user-dropdown-menu-options" id="userOptionsDiv">
                        <div class="dropdown-option option-profile">
                            <a class="user-dropdown-item" href="/compstore/profile">
                                <i class="fa-solid fa-user"></i><span>Profile</span>
                            </a>
                        </div>
                        <div class="dropdown-option option-profile">
                            <a class="user-dropdown-item" href="/compstore/orders">
                                <i class="fa-solid fa-basket-shopping"></i><span>Orders</span>
                            </a>
                        </div>
                        <div class="dropdown-option option-profile">
                            <a class="user-dropdown-item" href="/compstore/cart">
                                <i class="fa-solid fa-cart-shopping"></i><span>View Cart</span>
                            </a>
                        </div>
                        <div class="dropdown-option option-profile">
                            <a class="user-dropdown-item" href="/compstore/wishlist">
                                <i class="fa-solid fa-heart"></i><span>Wishlist</span>
                            </a>
                        </div>
                        <div class="dropdown-option option-profile">
                            <a class="user-dropdown-item" href="/compstore/logout">
                                <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
                            </a>
                        </div>
                    </div>';
}

if (isset($_GET['search'])) {
  $searchParam = $_GET['search'];
} else {
  $searchParam = '';
}
?>

<header class="header-main" id="headerMain">
  <div class="header" id="headerInner">
    <div class="header-logo" id="headerLogoBox">
      <a href="/compstore" class="header-logo-anchor">
        <img class="header-logo-img" src="/compstore/img/novanexus-logo-no-bg.png" alt="NovaNexus Technologies Logo">
      </a>
    </div>
    <nav class="header-nav">
      <ul>
        <li><a href="/compStore">HOME</a></li>
        <li><a href="/compStore/storeTesting">STORE</a></li>
        <li><a href="#">CONTACT US</a></li>
      </ul>
    </nav>
    <div class="header-search" id="searchBox">
      <form method="get" action="/compstore/storeTesting">
        <input class="header-search-textbox" id="searchInput" name="search" placeholder="Search for products" type="text" value="<?php echo $searchParam; ?>">
        <button class="header-search-button">
          <span class="fa-solid fa-magnifying-glass search-icon"></span>
        </button>
    </div>
    <div class="user-section" id="userSection">
      <div class="user-section-background"></div>
      <div class="user-section-content">

        <?php
        echo $userOptions;
        //      if ($userLoginLabel == 'LOGIN / REGISTER') {
        //        echo '<a class="user-section-item" href="login">
        //        <span>' . $userLoginLabel . '</span>
        //      </a>';
        //      } else {
        //        echo '<a class="user-section-item" href="logout">
        //        <span>' . $userLoginLabel . '</span>
        //        </a>';
        //      }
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
  </div>
  <?php echo $userOptions2 ?>
</header>

