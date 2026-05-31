<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #191919;
            padding: 0;
            margin: 0;
            color: #fff;
            display: flex;
            height: 100vh;
        }

        .navbar {
            width: 17%;
            background-color: #333;
            padding: 10px;
            height: 100%;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .navbar a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            display: block;
            text-align: center;
            background-color: #333; /* Default background color */
        }

        .navbar a.active {
            background-color: #090909; /* Active button color */
            color: white;
        }

        .navbar a:hover {
            background-color: #000;
         
        }

        .content {
            width: 83%;
            padding: 20px;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        .table1,
        .info-table,
        .customer-table,
        .orders-table,
        .stock-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }

        th,
        td {
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #181818;
            color: #fff;
        }

        .customer-table th,
        .orders-table th,
        .stock-table th {
            background-color: #444;
        }

        .customer-table td,
        .orders-table td,
        .stock-table td {
            background-color: #222;
            color: #ddd;
        }

        .customer-table tr:hover,
        .orders-table tr:hover,
        .stock-table tr:hover {
            background-color: #333;
        }

        .btn,
        .action-btn,
        .delete-btn {
            padding: 10px;
            color: #fff;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            border-radius: 4px;
            background-color: #090909;
        }

        .btn:hover,
        .action-btn:hover,
        .delete-btn:hover {
            background-color: #030303;
        }

        img {
            max-width: 100px;
            height: auto;
            border-radius: 4px;
        }

        .scrollable-table {
            overflow-x: auto;
        }
    </style>
    <script>
        function showSection(sectionId, element) {
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');

            // Remove active class from all nav links
            document.querySelectorAll('.navbar a').forEach(link => {
                link.classList.remove('active');
            });

            // Add active class to the clicked link
            element.classList.add('active');

            // Store the last clicked section in localStorage
            localStorage.setItem('activeSection', sectionId);
        }

        // Set the initial state based on localStorage
        document.addEventListener('DOMContentLoaded', () => {
            const activeSection = localStorage.getItem('activeSection');
            if (activeSection) {
                const activeLink = document.querySelector(`.navbar a[href='#'][onclick*='${activeSection}']`);
                if (activeLink) {
                    showSection(activeSection, activeLink);
                }
            } else {
                // If no active section in localStorage, default to the first section
                const firstLink = document.querySelector('.navbar a');
                if (firstLink) {
                    showSection('categories', firstLink); // Default section ID
                }
            }
        });
    </script>
</head>

<body>
    <div class="navbar">
        <a href="#" onclick="showSection('carousel', this)">Carousel</a>
        <a href="#" onclick="showSection('featured', this)">Featured</a>
        <a href="#" onclick="showSection('categories', this)">Categories</a>
        <a href="#" onclick="showSection('products', this)">Products</a>
        <a href="#" onclick="showSection('stock', this)">Stock</a>
        <a href="#" onclick="showSection('customer', this)">Customer</a>
        <a href="#" onclick="showSection('orders', this)">Orders</a>
        <a href="#" onclick="showSection('Order_Item', this)">Order Item</a>
        <a href="#" onclick="showSection('admin', this)">Admin</a>
    </div>

    <div class="content">


  <!-- Carousel Section -->
<div id="carousel" class="section active">
    <h2>Carousel</h2>
    <div class="scrollable-table">
        <table class="table1">
            <tr>
                <th>Carousel ID</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";
            $sql_category = "SELECT * FROM carousel";
            $result_category = $con->query($sql_category);

            if ($result_category) {
                if ($result_category->num_rows > 0) {
                    while ($row = $result_category->fetch_assoc()) {
                        $imagePath = 'images2/' . htmlspecialchars($row["image"]);
                        echo "<tr>
                                <td>" . htmlspecialchars($row["carousel_id"]) . "</td>
                                <td><img src='" . $imagePath . "' alt='Carousel Image' style='width: 100px; height: auto;'></td>
                                <td><a href='update_carousel.php?id=" . htmlspecialchars($row["carousel_id"]) . "' class='action-btn'>Update</a></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No carousel items found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }

            $con->close();
            ?>
        </table>
    </div>
</div>


 <!-- Featured Section -->
<div id="featured" class="section active">
    <h2>Featured</h2>
    <h4>Add a new Featured Items <button class="btn" onclick="window.location.href='insert_featured.php'">Add New</button></h4>
    <div class="scrollable-table">
        <table class="table1">
            <tr>
                <th>Featured ID</th>
                <th>Product Name</th>
                <th>Last Update</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";

            // Updated SQL query to join featured and Product tables
            $sql = "
                SELECT f.Featured_id, p.product_name, f.last_updated
                FROM featured_items f
                JOIN product p ON f.product_id = p.product_id
            ";
            
            $result = $con->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["Featured_id"]) . "</td>
                                <td>" . htmlspecialchars($row["product_name"]) . "</td>
                                <td>" . htmlspecialchars($row["last_updated"]) . "</td>
                                <td><a href='update_featured.php?id=" . htmlspecialchars($row["Featured_id"]) . "' class='action-btn'>Update</a></td>
                                <td><a href='delete_featured.php?id=" . htmlspecialchars($row["Featured_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a></td>

                                </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No featured items found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }

            $con->close();
            ?>
        </table>
    </div>
</div>

    
    <!-- Categories Section -->
        <div id="categories" class="section active">
            <h2>Categories</h2>
            <h4>Add a new category <button class="btn" onclick="window.location.href='category.php'">Add New</button></h4>
            <div class="scrollable-table">
                <table class="table1">
                    <tr>
                        <th>Category Name</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    include "conn.php";
                    $sql_category = "SELECT * FROM category";
                    $result_category = $con->query($sql_category);
                    if ($result_category) {
                        if ($result_category->num_rows > 0) {
                            while ($row = $result_category->fetch_assoc()) {
                                echo "<tr>

                                        <td>" . htmlspecialchars($row["category_name"]) . "</td>
                                        <td>
                                            <a href='update_category.php?id=" . htmlspecialchars($row["category_id"]) . "' class='action-btn'>Update</a>
                                            <a href='delete_category.php?id=" . htmlspecialchars($row["category_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No categories found</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
                    }
                    $con->close();
                    ?>
                </table>
            </div>
        </div>

        <!-- Products Section -->
        <div id="products" class="section">
            <h2>Products</h2>
            <h4>Add a new product <button class="btn" onclick="window.location.href='image_test.php'">Add New</button></h4>
            <div class="scrollable-table">
                <table class="table1" border="1">
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Model</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Origin</th>
                        <th>Category Name</th>
                        <th>Other Details</th>
                        <th>Stock Status</th>
                        <th>Date Added</th>
                        <th>Discount</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    include "conn.php";
                    $sql_product = "SELECT p.product_id, p.product_name, p.model, p.brand, p.price, p.origin, p.other_details, p.stock_status, p.date_added, p.discount, p.image, c.category_name 
                                    FROM product p 
                                    JOIN category c ON p.category_id = c.category_id";
                    $result_product = $con->query($sql_product);
                    if ($result_product) {
                        if ($result_product->num_rows > 0) {
                            while ($row = $result_product->fetch_assoc()) {
                                $imagePath = 'images2/' . htmlspecialchars($row["image"]);
                                echo "<tr>
                                        <td>" . htmlspecialchars($row["product_id"]) . "</td>
                                        <td>" . htmlspecialchars($row["product_name"]) . "</td>
                                        <td>" . htmlspecialchars($row["model"]) . "</td>
                                        <td>" . htmlspecialchars($row["brand"]) . "</td>
                                        <td>" . htmlspecialchars($row["price"]) . "</td>
                                        <td>" . htmlspecialchars($row["origin"]) . "</td>
                                        <td>" . htmlspecialchars($row["category_name"]) . "</td>
                                        <td>" . htmlspecialchars($row["other_details"]) . "</td>
                                        <td>" . htmlspecialchars($row["stock_status"]) . "</td>
                                        <td>" . htmlspecialchars($row["date_added"]) . "</td>
                                        <td>" . htmlspecialchars($row["discount"]) . "</td>
                                        <td><img src='" . $imagePath . "' alt='Product Image'></td>
                                        <td>
                                            <a href='update_product.php?id=" . htmlspecialchars($row["product_id"]) . "' class='action-btn'>Update</a>
                                            <a href='delete_product.php?id=" . htmlspecialchars($row["product_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='13'>No products found</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='13'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
                    }
                    $con->close();
                    ?>
                </table>
            </div>
        </div>

        <!-- Stock Section -->
<div id="stock" class="section">
    <h2>Stock</h2>
    <h4>Add a new Stock <button class="btn" onclick="window.location.href='stock_insert.php'">Add New</button></h4>
    <div class="scrollable-table">
        <table class="stock-table">
            <tr>
                <th>Stock ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Last Update</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";
            $sql_stock = "SELECT s.stock_record_id, p.product_name, s.quantity, s.last_updated 
                          FROM stock s 
                          JOIN product p ON s.product_id = p.product_id";
            $result_stock = $con->query($sql_stock);
            if ($result_stock) {
                if ($result_stock->num_rows > 0) {
                    while ($row = $result_stock->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["stock_record_id"]) . "</td>
                                <td>" . htmlspecialchars($row["product_name"]) . "</td>
                                <td>" . htmlspecialchars($row["quantity"]) . "</td>
                                <td>" . htmlspecialchars($row["last_updated"]) . "</td>
                                <td>
                                    <a href='stock_update.php?id=" . htmlspecialchars($row["stock_record_id"]) . "' class='action-btn'>Update</a>
                                    <a href='delete_stock.php?id=" . htmlspecialchars($row["stock_record_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No stock records found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }
            $con->close();
            ?>
        </table>
    </div>
</div>
       <!-- Customer Section -->
<div id="customer" class="section">
    <h2>Customer</h2>
    <div class="scrollable-table">
        <table class="customer-table" border="1">
            <tr>
                <th>Customer ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Password</th> <!-- Change this if necessary -->
                <th>Phone No</th>
                <th>Address</th>
                <th>Registration Date</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";
            // Use the correct column name for the password field
            $sql_customer = "SELECT customer_id, first_name, last_name, email, password_hash AS password, phone, address, registration_date FROM Customer";
            $result_customer = $con->query($sql_customer);
            if ($result_customer) {
                if ($result_customer->num_rows > 0) {
                    while ($row = $result_customer->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["customer_id"]) . "</td>
                                <td>" . htmlspecialchars($row["first_name"]) . "</td>
                                <td>" . htmlspecialchars($row["last_name"]) . "</td>
                                <td>" . htmlspecialchars($row["email"]) . "</td>
                                <td>" . htmlspecialchars($row["password"]) . "</td>
                                <td>" . htmlspecialchars($row["phone"]) . "</td>
                                <td>" . htmlspecialchars($row["address"]) . "</td>
                                <td>" . htmlspecialchars($row["registration_date"]) . "</td>
                                <td>
                                    <a href='customer_update.php?id=" . htmlspecialchars($row["customer_id"]) . "' class='action-btn'>Update</a>
                                    <a href='customer_delete.php?id=" . htmlspecialchars($row["customer_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No customers found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='9'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }
            $con->close();
            ?>
        </table>
    </div>
</div>

 <!-- Orders Section -->
<div id="orders" class="section">
    <h2>Orders</h2>

    <div class="scrollable-table">
        <table class="orders-table">
            <tr>
                <th>Order ID</th>
                <th>Product Name</th>
                <th>Customer Name</th>
                <th>Phone No</th>
                <th>Email</th>
                <th>Shipping Address</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Payment Status</th>
                <th>Order Status</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";

            // SQL query to retrieve order information along with the associated product and customer details
            $sql_orders = "SELECT 
                                o.order_id, 
                                p.product_name, 
                                CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
                                c.phone, 
                                c.email, 
                                o.shipping_address, 
                                o.order_date, 
                                o.total_amount,  
                                o.payment_status,  
                                o.order_status
                            FROM 
                                orders o
                            JOIN 
                                Customer c ON o.customer_id = c.customer_id
                            JOIN 
                                order_item oi ON o.order_id = oi.order_id
                            JOIN 
                                Product p ON oi.product_id = p.product_id";

            $result_orders = $con->query($sql_orders);

            if ($result_orders) {
                if ($result_orders->num_rows > 0) {
                    while ($row = $result_orders->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["order_id"]) . "</td>
                                <td>" . htmlspecialchars($row["product_name"]) . "</td>
                                <td>" . htmlspecialchars($row["customer_name"]) . "</td>
                                <td>" . htmlspecialchars($row["phone"]) . "</td>
                                <td>" . htmlspecialchars($row["email"]) . "</td>
                                <td>" . htmlspecialchars($row["shipping_address"]) . "</td>
                                <td>" . htmlspecialchars($row["order_date"]) . "</td>
                                <td>" . htmlspecialchars($row["total_amount"]) . "</td>
                                <td>" . htmlspecialchars($row["payment_status"]) . "</td>
                                <td>" . htmlspecialchars($row["order_status"]) . "</td>
                                <td>
                                    <a href='order_delete.php?id=" . htmlspecialchars($row["order_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='11'>No orders found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='11'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }

            $con->close();
            ?>
        </table>
    </div>
</div>

<!-- Order item Section -->
<div id="Order_Item" class="section">
    <h2>Order Item</h2>
    <h4>Add a new Order Item <button class="btn" onclick="window.location.href='insert_order_item.php'">Add New</button></h4>

    <div class="scrollable-table">
        <table class="orders-table">
            <tr>
                <th>order_item_id</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>price</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";

            // Corrected SQL query to retrieve order information
            $sql_orders = "SELECT DISTINCT o.order_item_id, p.product_name, o.quantity, o.price 
                           FROM order_item o 
                           JOIN product p ON o.product_id = p.product_id";

            $result_orders = $con->query($sql_orders);

            if ($result_orders) {
                if ($result_orders->num_rows > 0) {
                    while ($row = $result_orders->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["order_item_id"]) . "</td>
                                <td>" . htmlspecialchars($row["product_name"]) . "</td>
                                <td>" . htmlspecialchars($row["quantity"]) . "</td>
                                <td>" . htmlspecialchars($row["price"]) . "</td>
                                <td>
                                    <a href='order_delete.php?id=" . htmlspecialchars($row["order_item_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='11'>No orders found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='11'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }

            $con->close();
            ?>
        </table>
    </div>
</div>

<!-- Admin Section -->
<div id="admin" class="section">
    <h2>Admin Management</h2>
    <h4>Add a new admin <button class="btn" onclick="window.location.href='insert_admin.php'">Add New</button></h4>
    <div class="scrollable-table">
        <table class="admin-table">
            <tr>
                <th>Admin ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>
            <?php
            include "conn.php";
            $sql_admin = "SELECT admin_id, username, password_hash FROM admin";
            $result_admin = $con->query($sql_admin);
            if ($result_admin) {
                if ($result_admin->num_rows > 0) {
                    while ($row = $result_admin->fetch_assoc()) {
                        $masked_password = str_repeat('*', 8); // Display 8 asterisks
                        $password_id = "password_" . $row["admin_id"]; // Unique ID for each password field
                        echo "<tr>
                                <td>" . htmlspecialchars($row["admin_id"]) . "</td>
                                <td>" . htmlspecialchars($row["username"]) . "</td>
                                <td>
                                    <span id='$password_id'>$masked_password</span>
                                    <button class='show-hide-btn' onclick='togglePassword(\"$password_id\", \"" . htmlspecialchars($row["password_hash"]) . "\")'>Show</button>
                                </td>
                                <td>
                                    <a href='update_admin.php?id=" . htmlspecialchars($row["admin_id"]) . "' class='action-btn'>Update</a>
                                    <a href='delete_admin.php?id=" . htmlspecialchars($row["admin_id"]) . "' class='delete-btn' onclick='confirmDelete(event)'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No admin records found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Query error: " . htmlspecialchars($con->error) . "</td></tr>";
            }
            $con->close();
            ?>
        </table>
    </div>
</div>

<script>
function togglePassword(passwordId, realPassword) {
    const passwordElement = document.getElementById(passwordId);
    const button = passwordElement.nextElementSibling;
    if (passwordElement.innerText === "****" || passwordElement.innerText === "********") {
        passwordElement.innerText = realPassword; // Show the actual plain text password
        button.innerText = "Hide";
    } else {
        passwordElement.innerText = "********";
        button.innerText = "Show";
    }
}
</script>

</body>

</html>