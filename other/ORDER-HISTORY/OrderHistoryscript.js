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


  /**
   * Filter the data based on the search value.
   * @param {string} value - The search value.
   * @param {Array} data - The data to be filtered.
   * @returns {Array} - The filtered data.
   */
  function searchTable(value, data) {
    // Filter the data based on the search value
    const filteredData = data.filter(item => {
      const {order_id, customer_id, order_date, total_amount, Payment_status, shipping_address, order_status} = item;
      const lowerCaseValue = value.toLowerCase();

      // Check if any property includes the search value
      return (
        order_id?.toString().includes(lowerCaseValue) ||
        customer_id?.toString().includes(lowerCaseValue) ||
        order_date?.toString().includes(lowerCaseValue) ||
        total_amount?.toString().includes(lowerCaseValue) ||
        Payment_status?.toLowerCase().includes(lowerCaseValue) ||
        shipping_address?.toLowerCase().includes(lowerCaseValue) ||
        order_status?.toLowerCase().includes(lowerCaseValue)
      );
    });

    // Log the filtered data for debugging purposes
    console.log("Filtered Data: ", filteredData);

    // Return the filtered data
    return filteredData;
  }


  /**
   * Builds a table with the given data.
   *
   * @param {Array} data - The data to populate the table with.
   */
  function buildTable(data) {

    // Get the table element
    const table = document.getElementById("myTable");

    // Check if the table element exists
    if (!table) {
      console.error("Table element not found");
      return;
    }

    // Create the header row
    const headerRow = `
    <tr class="table-row">
      <th class="table-cell">orderId</th>
      <th class="table-cell">ProductName</th>
      <th class="table-cell">orderDate</th>
      <th class="table-cell">totalAmount</th>
      <th class="table-cell">paymentStatus</th>
      <th class="table-cell">shipping add</th>
      <th class="table-cell">orderStatus</th>
    </tr>`;

    // Set the innerHTML of the table to the header row
    table.innerHTML = headerRow;

    // Iterate over each item in the data array
    for (const item of data) {
      // Create a row for each item
      const row = `
      <tr class="table-row">
        <td class="table-cell">${item.order_id}</td>
        <td class="table-cell">${item.product_name}</td>
        <td class="table-cell">${item.order_date}</td>
        <td class="table-cell">${item.total_amount}</td>
        <td class="table-cell">${item.Payment_status}</td>
        <td class="table-cell">${item.shipping_address}</td>
        <td class="table-cell">${item.order_status}</td>
      </tr>`;

      // Insert the row before the last child of the table
      table.insertAdjacentHTML("beforeend", row);
    }

    // Log the data used to build the table
    console.log("Table built with data:", data);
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
