<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Order_History</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
  <link href="OrderHistorystyles.css" rel="stylesheet"/>
  <link href="../css/header.css" rel="stylesheet">
  <link href="../css/footer.css" rel="stylesheet">
  <script src="OrderHistoryscript.js"></script>
</head>
<body>
<!-- HEADER INCLUSION     ------------------------------------------------>
<?php require __DIR__ . '/../template/header.php'; ?>

<div class="my-body">
  <header class="Header">
    <div class="search-container">
      <input aria-label="Search" class="search-input" id="search-input" placeholder="Search..." type="search"/>
    </div>
  </header>
  <div class="div-table">
    <table class="data-table w3-mobile" id="myTable"></table>
  </div>
  <div data-empty-placeholder></div>
  <div class="">
    <section class="">
      <table class="order-historytable"></table>
    </section>
  </div>
<!--  <script src="pgia/lib/pgia.js"></script>-->
</div>

<!-- FOOTER INCLUSION    ------------------------------------------------>
<?php require __DIR__ . '/../template/footer.html'; ?>
<?php //include '..\..\template\script.php'; ?>
</body>
</html>
