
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
            background-color: #000;
        }

        .container-navbar {
            display: flex;
            flex-direction: row;
            height: auto;
            overflow: hidden;
            padding-top: 0;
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

        .navbar a:hover,
        .navbar .active {
            background-color: #262626;
        }

        .content {
            margin-left: 20%;
            padding: 30px;
            color: #fff;
            display: flex;
            flex-wrap: wrap;
            gap: 85px;
        }

        .featured-list-item {
            position: relative;
            width: 270px;
            transition: box-shadow 0.25s ease, border 0.25s ease;
            background-color: #000;
            padding: 0;
            border: 1px solid transparent; 
        }

        .featured-item-imageBox {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 1/1;
        }

        .featured-list-item:hover {
            border-color: #fff; 
            box-shadow: 0 0 1px rgba(255, 255, 255, 0.1); 
        }


        .featured-item-imageBox-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.25s ease;
        }

        .featured-list-item:hover .featured-item-imageBox-img {
            transform: scale(1.08);
        }

        .featured-list-item:hover .icon_box {
            opacity: 1;
            visibility: visible;
        }

        .featured-list-item:hover .hover-options {
            opacity: 1; /* Display the hover options when hovering */
        }

        .featured-list-item .hover-options {
            opacity: 0;
            transition: opacity 0.3s ease;
        }


        .icon_box {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            background-color: rgba(17, 23, 33, 0.9);
            gap: 20px;
            padding: 10px;
            position: absolute;
            top: 0px;
            right: 0px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }


        .icon_box i {
            font-size: 20px;
            color: #fff;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .icon_box i:hover {
            color: #aaa;
            
        }

        .product-details {
            text-align: center;
            margin-top: 10px;
        }

        .filter_textbox {
            margin: 10px 0;
            padding: 10px;
            background-color: #000;
            width: 100%;
            height: 30px;
            color: #FFFFFF;
        }

        .filter_btn {
            padding: 10px;
            width: 100%;
            color: #fff;
            border-radius: 5px;
            background: #161616;
            cursor: pointer;
        }

        .filter_btn:hover {
            background: #262626;
            box-shadow: 0 5px 8px rgba(236, 234, 234, 0.1);
        }
/* Existing styles from your code */

        .hover-options {
            font-size: x-large;
            position: absolute;
            align-items: center;
            flex-direction: column;
            transition: opacity 0.3s ease;
            opacity: 1;
            background-color: rgba(0, 0, 0, 0.7);
            width: 100%; /* Make sure it fits the container */
            bottom: 0; /* Position it at the bottom of the product box */
        }

        .hover-options .add-to-cart {
            overflow: hidden;
            width: 100%;
            height: 10px;
            padding: 15px;
            cursor: pointer;
            color: white;
            border: none;
            background-color: rgba(107, 158, 255, 0.69);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        
        .hover-options .add-to-cart .add-to-cart-text span {
            font-size: large;
            width: inherit;
            height: inherit;
            padding: 15px;
            text-align: center;
        }

        
        .hover-options .add-to-cart .cart-icon {
            display: none;
            margin-left: -140px;
        }

        .hover-options .add-to-cart:hover .add-to-cart-text {
            transform: translateY(-100%);
        }   

        .hover-options .add-to-cart:hover .cart-icon {
            display: block;
            transform: translateY(0%);
        }   


        .popup {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            align-items: center;
            justify-content: center;
        }
        .popup-content {
            display: flex;
    width: 600px;
    max-width: 90%;
    max-height: 80%; /* Set a maximum height */
    background-color: #2c2c2c;
    padding: 20px;
    border: 1px solid #444;
    border-radius: 15px;
    color: #E9E9EB;
    position: relative;
    overflow: hidden; /* Hide overflow if content exceeds the box */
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
        }
        
        .popup-image {
            flex: 1;
            max-width: 50%;
            max-height: 100%; /* Ensures image container does not exceed the popup content height */
            padding-right: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        

        .popup-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        #popupProductImage {
    max-width: 100%;
    max-height: 100%; /* Ensures the image does not exceed the container dimensions */
    width: auto;
    height: auto;
    border-radius: 5px;
    margin-bottom: 10px;
    object-fit: cover; /* Ensures the image covers the container area */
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
        <li><a href="../index.php">HOME</a></li>
        <li><a href="./index.php">STORE</a></li>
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

    <div class="navbar">
    <form action="filter_results.php" method="GET">
        <input type="text" name="product_name" placeholder="Product name" class="filter_textbox">
        <input type="number" name="expected_price" placeholder="Expected price" class="filter_textbox"><br>
        <button type="submit" class="filter_btn">Filter</button>
    </form>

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
                               // Updated productBox structure in the AJAX success callback
                               // Updated productBox structure in the AJAX success callback
                            const productBox = `
                                <div class="featured-list-item">
                                    <div class="featured-item-imageBox">
                                            <img src="images2/${product.image}" alt="${product.product_name}" class="featured-item-imageBox-img">
                                        <div class="hover-options">
                                            <div class="add-to-cart">
                                                <div class="add-to-cart-text">
                                                <span>Add to Cart</span>
                                            </div>
                                        <div class="cart-icon">
                                        <i class="fa fa-shopping-cart"></i>
                                    </div>
                                </div>
                        </div>
                    </div>

                            <div class="icon_box">
                                <i class="fa-solid fa-heart" id="clor"></i>
                                <i class="fa-solid fa-magnifying-glass search-icon" data-product='${JSON.stringify(product)}'></i>
                            </div>
                            
                            <div class="product-details">
                            <h3>${product.product_name}</h3>
                            <p>Model: ${product.model}</p>
                            <p>RS ${product.price}/=</p>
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
     $(document).on('click', '.add-to-cart', function() {
    const productId = $(this).closest('.featured-list-item').find('.search-icon').data('product').id;
    addToCart(productId);
    alert('Product added to cart!'); // Optional: feedback to the user
});



    </script>
    
</body>

</html>
