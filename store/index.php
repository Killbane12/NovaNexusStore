<?php
include "conn.php";

// Initialize categories array
$categories = array();

// Query to fetch all categories
$query = "SELECT category_id, category_name FROM category";
$result = $con->query($query);

// Check if the query was successful
if ($result === false) {
    echo "Error in query: " . $con->error;
} else {
    if ($result->num_rows > 0) {
        // Fetch all categories
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}

// Ensure $categories is an array
if (!is_array($categories)) {
    $categories = array();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Navigation</title>
    <link href="../css/header.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    
    <script crossorigin="anonymous" src="https://kit.fontawesome.com/dc6cb5dd0e.js"></script>
    <style>
        body {
            display: flex;
            flex-direction: column;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            color: #E9E9EB;
            background-color: #0F141C;
        }

        body.popup-open {
            overflow: hidden;
        }

        .container-navbar {
            display: flex;
            flex-direction: row;
            height: auto;
            overflow: hidden;
            padding-top: 0; /* Add this line to account for the fixed header */
        }

        .navbar {
            width: 17%;
            background-color: #040404;
            padding: 10px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            color: white;
            overflow-y: auto;
            position: fixed;
            top: 100px;
            left: 0;
            bottom: 0;
            overflow-y: scroll;
        }

        .navbar a {
            display: block;
            padding: 10px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 5px;
            
        }

        .navbar a:hover {
            background-color: #161616;
        }

        .navbar .active {
            background-color: #262626;
        }

        .content {
            width: 83%; /* Increase this to fill the remaining space */
            padding: 0 4%;
            color: #fff;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            overflow-y: auto;
            margin-left: 17%; /* This should match the width of your navbar */
            height: 100%;
        }

        .product-box {
        background: #2c2c2c;
        border: 1px solid #444;
        padding: 10px;
        border-radius: 15px;
        width: 22%;
        height: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
        margin: 10px;
        margin-bottom: 15px;
        position: relative;
        transition: transform 0.3s ease;
        }

        

        .product-box:hover {
        box-shadow: 0 5px 8px rgba(236, 234, 234, 0.2);
        transform: scale(1.02); /* Slight zoom effect on hover */
        }
        .product-box img {
            width: 200px;
            height: 220px;
            object-fit: cover;
            border-radius: 5px;
            transition: width 0.5s ease;
            padding-bottom: 20px;
        }

        .product-box img:hover {
            width: 225px;
            height: 220px;
            object-fit: cover;
            border-radius: 5px;
        }

        .product-details {
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        .filter_textbox {
            margin: 10px;
            padding: 10px;
            background-color: #000;
            width: 70%;
            height: 30px;
            color: #FFFFFF;
        }

        .filter_btn {
            padding: 10px;
            width: 76%;
            color: #fff;
            margin: 10px;
            border-radius: 5px;
            background: #161616;
        }

        .filter_btn:hover {
            background: #262626;
            box-shadow: 0 5px 8px rgba(236, 234, 234, 0.1);
        }

        .icon_box {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            padding: 10px;
            position: absolute;
            top: 10px; 
            right: 10px; 
            opacity: 0; 
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease; 
        }

        .product-box:hover .icon_box {
            opacity: 1; 
            visibility: visible; 
        }

        .icon_box i {
            font-size: 20px;
            color: #fff;
            cursor: pointer;
            transition: color 0.3s ease; 
        }

        .icon_box i:hover {
            color: #000; 
        }

        .icon_box .fa-heart:hover {
            color: #FF0000;
        }

       

        /* Make the button visible when hovering over the product box */
        .product-box:hover .add-to-cart-btn {
        visibility: visible;
        opacity: 1;
        }


        .popup {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
        }

        .popup-content {
            display: flex;
            width: 600px; 
            max-width: 90%;
            background-color: #2c2c2c;
            padding: 20px;
            border: 1px solid #444;
            border-radius: 15px;
            color: #E9E9EB;
            position: relative;
        }

        .close {
            color: #aaa;
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: #E9E9EB;
            text-decoration: none;
            cursor: pointer;
        }

        .popup-image {
            flex: 1;
            max-width: 50%;
            padding-right: 20px;
        }

        .popup-details {
            flex: 1;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        #popupProductImage {
            max-width: 100%;
            height: 100%;
            border-radius: 5px;
            margin-bottom: 10px;
        }


        #popupProductImage {
            max-width: 100%;
            height: 100%;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .add-to-cart-btn {
            background-color: #262626;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 4px;
            visibility: hidden;
        }

        .add-to-cart-btn:hover {
            background-color: #444;
            visibility: visible;
            opacity: 1;
        }

        .product-box .add-to-cart-btn {
        position: relative;
        bottom: 0;
        left: 0;
}
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <header class="header" id="headerMain">
        <div class="header-logo" id="headerLogoBox">
            <img alt="logo" class="header-logo-img" src="../img/placeholder-logo.png">
        </div>
        <nav class="header-nav">
            <ul>
                <li><a href="../">HOME</a></li>
                <li><a href="./">STORE</a></li>
                <li><a href="#">CONTACT US</a></li>
            </ul>
        </nav>
        <div class="header-search" id="searchBox">
            <input class="header-search-textbox" id="searchInput" name="search" placeholder="Search for products" type="text">
            <button class="header-search-button">
                <span class="fa-solid fa-magnifying-glass search-icon animate__animated animate__lightSpeedInLeft"></span>
            </button>
        </div>
        <div class="user-section" id="userSection">
            <div class="user-section-background"></div>
            <div class="user-section-content">
                <a class="user-section-item" href="#">
                    <span>LOGIN / REGISTER</span>
                </a>
                <a class="user-section-item" href="#">
                    <span class="fa-solid fa-heart tool-icon">
                        <span class="badge">0</span>
                    </span>
                </a>
                <a class="user-section-item cart-widget" href="#">
                    <span class="fa-solid fa-cart-shopping tool-icon">
                        <span class="badge">0</span>
                    </span>
                    <div class="cart-info">
                        <span class="cart-subtotal">
                            <span class="currency-symbol">රු.</span>
                            <span class="amount">0.00</span>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </header>

    <div class="container-navbar">
        <div class="navbar">
            <input type="text" placeholder="Product name" class="filter_textbox">
            <input type="text" placeholder="Expected price" class="filter_textbox"><br>
            <button type="button" class="filter_btn">Filter</button>

            <a href="#" class="category-link active" data-name="All">All</a>

            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="#" class="category-link" data-name="<?php echo htmlspecialchars($category['category_name']); ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No categories found.</p>
            <?php endif; ?>
        </div>

        <div class="content" id="category-info">
            <!-- Product details will be displayed here -->
        </div>
    </div>

    <div id="productPopup" class="popup">
        <div class="popup-content">
            <span class="close">&times;</span>
            <div class="popup-image">
                <img id="popupProductImage" src="" alt="Product Image">
            </div>
            <div class="popup-details">
                <h2 id="popupProductName"></h2>
                <p id="popupProductModel"></p>
                <p id="popupProductPrice"></p>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Function to fetch and display products
            function fetchProducts(categoryName) {
                $.ajax({
                    url: 'fetch_products.php',
                    method: 'GET',
                    data: {
                        category_name: categoryName
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#category-info').empty(); // Clear previous content
                        if (response.error) {
                            $('#category-info').text(response.error);
                        } else {
                            response.forEach(product => {
                                const productBox = `
                                    <div class="product-box">
                                        <div class="icon_box">
                                            <i class="fa-solid fa-cart-shopping"></i>
                                            <i class="fa-solid fa-heart" id="clor"></i>
                                            <i class="fa-solid fa-magnifying-glass search-icon" data-product='${JSON.stringify(product)}'></i>
                                        </div>
                                        <img src="images2/${product.image}" alt="${product.product_name}">
                                        <h3>${product.product_name}</h3>
                                        <p>Model: ${product.model}</p>
                                        <p>RS ${product.price}/=</p>
                                        
                                        <div class="product-details">
                                        </div>
                                    </div>
                                `;
                                $('#category-info').append(productBox);
                            });

                            // Add click event to each product box
                    $('.product-box').click(function() {
                        const productId = $(this).data('product-id');
                        window.location.href = `product_details.php?product_id=${productId}`;
                    });

                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                    }
                });
            }

            // Fetch and display all products by default
            fetchProducts('All');

            // Add click event to category links
            $('.category-link').click(function(e) {
                e.preventDefault();
                $('.category-link').removeClass('active');
                $(this).addClass('active');
                const categoryName = $(this).data('name');
                fetchProducts(categoryName);
            });

            // Pop-up functionality
            const productPopup = document.getElementById('productPopup');
            const closeButton = document.getElementsByClassName('close')[0];
            const body = document.body;

            $(document).on('click', '.search-icon', function() {
                const product = JSON.parse($(this).attr('data-product'));
                $('#popupProductName').text(product.product_name);
                $('#popupProductImage').attr('src', `images2/${product.image}`);
                $('#popupProductModel').text(`Model: ${product.model}`);
                $('#popupProductPrice').text(`Price: RS${product.price}`);
                productPopup.style.display = 'flex';
                body.classList.add('popup-open');
            });

            // Close pop-up when close button is clicked
            closeButton.onclick = function() {
                closePopup();
            }

            // Close pop-up when clicking outside the pop-up
            window.onclick = function(event) {
                if (event.target == productPopup) {
                    closePopup();
                }
            }

            // Function to close popup
            function closePopup() {
                productPopup.style.display = 'none';
                body.classList.remove('popup-open');
            }
        });
    </script>

    <script>
        let cart = [];

        function addToCart(productId) {
        // Assuming product details are available in the product object
        const product = products.find(p => p.id === productId);
        cart.push(product);
        updateCartCount();
        }

        function updateCartCount() {
        // Update the cart count badge in the header
        $('.cart-badge').text(cart.length);

        <button class="add-to-cart">Add to Cart</button>

        // In the JavaScript
        $('.add-to-cart').click(function() {
        const productId = $(this).data('product-id'); // Assuming you add this attribute to the button
        addToCart(productId);
        // You might want to display a success message or close the popup here
});
}
    </script>
</body>

</html>