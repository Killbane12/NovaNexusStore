<?php
define("ROOT",$_SERVER['DOCUMENT_ROOT'].'/compstore');

global $conn;
require_once ROOT.'/php/db_connection.php';
require_once ROOT.'/php/functions.php';

$searchParam = $_GET['search'] ?? '';

$minPriceParam = $_GET['min'] ?? '';
$minPriceParam = intval($minPriceParam);
$maxPriceParam = $_GET['max'] ?? '';
$maxPriceParam = intval($maxPriceParam);

$inStockParam = $_GET['in_stock'] ?? '';
$inStockParam = intval($inStockParam);
$onSaleParam = $_GET['on_sale'] ?? '';
$onSaleParam = intval($onSaleParam);
$stockParam = '';

$brandParam = $_GET['brand'] ?? '';
$finalBrandParam = '';

echo '<body style="background-color: #020e1a;color: #aaaaaa;font-family: Poppins;/* display: flex; */padding: 100px;flex-direction: column;"></body>';
echo '<u><b>Originally fetched data</b></u><br>';
echo 'searched input: <b><i>' . $searchParam . '</i></b><br>';
echo 'onSale value: ' . $onSaleParam . '<br>';
echo 'inStock value: ' . $inStockParam . '<br>';
echo 'stockParam value: ' . $stockParam . '<br>';
echo 'minPrice value: ' . $minPriceParam . '<br>';
echo 'maxPrice value: ' . $maxPriceParam . '<br><br>';
echo 'brand value: ' . print_r($brandParam, true) . '<br>';
//echo 'brand value (single): ' . $brandParam[0] . '<br>';
echo 'final brand value: ' . $finalBrandParam . '<br>';


//foreach($brandParam as $result) {
//  echo $result , '<br>';
//}

// Processing search parameter to support LIKE operator
$searchParam = "%" . $searchParam . "%";

// Processing in stock and on sale
if ($inStockParam == 0 || $inStockParam == 1 || $onSaleParam == 0) {
  $stockParam = '%';
}
if ($onSaleParam == 1) {
  $stockParam = '%sale%';
}

// processing brand
if (!isset($brandParam[0])) {
  $finalBrandParam = '%';
} else {
$finalBrandParam = $brandParam[0];
}

// Processing Prices
if ($minPriceParam == 0) {
  $minPriceParam = 1000;
}
if ($maxPriceParam == 0) {
  $maxPriceParam = 450000;
}

// Building the query
$sqlOriginal = "SELECT * FROM Product p INNER JOIN Category c
        ON p.category_id = c.category_id
        WHERE (p.product_name LIKE '$searchParam' OR p.brand LIKE '$searchParam' OR p.model LIKE '$searchParam' OR p.keywords LIKE '$searchParam' OR c.category_name LIKE '$searchParam') AND (price BETWEEN $minPriceParam AND $maxPriceParam) AND brand LIKE '$finalBrandParam' AND stock_status LIKE '$stockParam'
        ORDER BY
        CASE WHEN stock_status = 'On Sale' THEN 1
              WHEN stock_status = 'In Stock' THEN 2
              ELSE 3 END,
        date_added DESC";

echo '<br><u><b>MODIFIED fetched data</b></u><br>';
echo 'NEW search input: <b>' . $searchParam . '</b><br>';
echo 'NEW onSale value: <b>' . $onSaleParam . '</b><br>';
echo 'NEW inStock value: <b>' . $inStockParam . '</b><br>';
echo 'NEW stockParam value: <b>' . $stockParam . '</b><br>';
echo 'NEW final Brand value: <b>' . $finalBrandParam . '</b><br>';
echo 'NEW min price value: <b>' . $minPriceParam . '</b><br>';
echo 'NEW max price value: <b>' . $maxPriceParam . '</b><br><br>';

echo '<p style="font-family: Consolas;">';
echo 'NEW query: <br><b>' . $sqlOriginal . '</b><br>';
echo '</p>';


// Final Query
$sql = "SELECT * FROM Product p INNER JOIN Category c
        ON p.category_id = c.category_id
        WHERE (p.product_name LIKE ? OR p.brand LIKE ? OR p.model LIKE ? OR p.keywords LIKE ? OR c.category_name LIKE ?) AND (price BETWEEN ? AND ?) AND brand LIKE ? AND stock_status LIKE ?
        ORDER BY
        CASE WHEN stock_status = 'On Sale' THEN 1
              WHEN stock_status = 'In Stock' THEN 2
              ELSE 3 END,
        date_added DESC";

$params = [$searchParam, $searchParam, $searchParam, $searchParam, $searchParam, $minPriceParam, $maxPriceParam, $finalBrandParam, $stockParam];
$paramTypes = 'sssssiiss';

//$whereClause = "WHERE (p.product_name LIKE ? OR p.brand LIKE ? OR p.model LIKE ? OR p.keywords LIKE ? OR c.category_name LIKE ?)AND (price BETWEEN ? AND ?) ".$brandParamQuery." AND stock_status LIKE ?";

//$sql = "SELECT * FROM Product p
//            INNER JOIN Category c
//              ON p.category_id = c.category_id
//              $whereClause
//            ORDER BY
//            CASE WHEN stock_status = 'On Sale' THEN 1
//                 WHEN stock_status = 'In Stock' THEN 2
//                 ELSE 3 END,
//            date_added DESC";


$stmt = $conn->prepare($sql);
if (!empty($params)) {
  $stmt->bind_param($paramTypes, ...$params);
}
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
  while ($product = $result->fetch_assoc()) {
// CALLING generateProductItemHTML TO GENERATE THE HTML FOR EACH PRODUCT ITEM
    echo generateProductItemHTML($product);
    echo '<h1>'.$product['price'].'</h1>';
  }
} else {
  echo "<div class='no-results'>No products found matching your search criteria.</div>";
}
?>
