$(document).ready(function () {
  let originalData = [];

  $("#search-input").on("keyup", function () {
    var value = $(this).val().toLowerCase();
    console.log("Search input value: ", value); // Debug log
    if (value) {
      const filteredData = searchTable(value, originalData);
      buildTable(filteredData);
    } else {
      buildTable(originalData);
    }
  });

  function searchTable(value, data) {
    var filteredData = [];
    for (var i = 0; i < data.length; i++) {

      var order_id = data[i].order_id;
      var customer_id = data[i].customer_id;
      var order_date = data[i].order_date;
      var total_amount = data[i].total_amount;
      var Payment_status = data[i].Payment_status.toLowerCase();
      var shipping_address = data[i].shipping_address.toLowerCase();
      var order_status = data[i].order_status.toLowerCase();
      // join the data to search for the value how? @pasan
      if (
        product_name.includes(value) ||
        total_amount.includes(value) ||
        order_date.includes(value)
      ) {
        filteredData.push(data[i]);
      }
    }
    console.log("Filtered Data: ", filteredData); // Debug log
    return filteredData;
  }

  function buildTable(data) {
    var table = document.getElementById("myTable");
    table.innerHTML = `
            <tr class="table-row">
                <th class="table-cell">orderId</th>
                <th class="table-cell">ProductName</th>
                <th class="table-cell">orderDate</th>
                <th class="table-cell">totalAmount</th>
                <th class="table-cell">paymentStatus</th>
                <th class="table-cell">shipping add</th>
                <th class="table-cell">orderStatus</th>
            </tr>`;
    for (var i = 0; i < data.length; i++) {
      var row = `
                <tr class="table-row">
                    <td class="table-cell">${data[i].order_id}</td>
                    <td class="table-cell">${data[i].product_name}</td>
                    <td class="table-cell">${data[i].order_date}</td>
                    <td class="table-cell">${data[i].total_amount}</td>
                    <td class="table-cell">${data[i].Payment_status}</td>
                    <td class="table-cell">${data[i].shipping_address}</td>
                    <td class="table-cell">${data[i].order_status}</td>
                </tr>`;
      table.innerHTML += row;
    }
    console.log("Table built with data: ", data); // Debug log
  }

  function fetchNewData() {
    var myReq = new XMLHttpRequest();
    myReq.open("GET", "OrderHistoryconnection.php", true);
    myReq.onload = function () {
      if (myReq.status === 200) {
        console.log("Data fetched from server: ", myReq.responseText); // Debug log
        originalData = JSON.parse(myReq.responseText);
        buildTable(originalData);
      } else {
        console.error("Error fetching data: ", myReq.status); // Debug log
      }
    };
    myReq.onerror = function () {
      console.error("Request error"); // Debug log
    };
    myReq.send();
  }

  fetchNewData(); // Initial data fetch

  setInterval(() => {
    if (!$("#search-input").val()) {
      fetchNewData();
    }
  }, 5000); // Adjust interval as needed
});
