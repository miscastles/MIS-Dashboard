<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>eFSR Management System (Castles-PH) - Dashboard</title>
  <link rel="canonical" href="https://getbootstrap.com/docs/5.0/components/modal/">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <style type="text/css">
   
  #wrapperColumn 
  {
    width:900px;
  }

  .split{
    width:50%;
    height:100%;
    position:fixed;
    z-index:1;
    overflow-x:hidden;
    padding-top:20px;
  }
  
  .custom-text-left {
      text-align: left;
   }

  .left {
    left:0;
  }
  .right {
    right:0;
  }

  :root {
    --highlight-text-align-left: left;    /* Left alignment */
    --highlight-text-align-center: center; /* Center alignment */

    --highlight-bg-color-bg: #e6faff; /* Define the background color as a CSS variable */
  }

  .highlight-row {        
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        text-align: var(--highlight-text-align); /* Adjustable alignment */
        background-color: var(--highlight-bg-color-bg); /* Apply background color variable */
        transition: background-color 0.3s ease; /* Optional smooth transition */
  }
  
  #header_content {
    display: none;
  }

  body {
    transform: scale(0.6); /* Scales down to 60% */
    transform-origin: top left; /* Ensures scaling starts from the top-left corner */
    width: 166.67%; /* Compensates for the scale-down */
  }

  h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }

  h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #fff;
    }

    .controls {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-bottom: 40px;
      font-weight: 600;
      color: #444;
      font-size: 24px;
      align-items: center;
    }

    .controls label {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    select {
      padding: 6px 10px;
      border-radius: 6px;
      border: 1.5px solid #ccc;
      font-size: 12px;
      font-weight: 400;
      cursor: pointer;
      transition: border-color 0.3s ease;
    }

    select:hover, select:focus {
      border-color: #007BFF;
      outline: none;
    }

    /* Input field with padding for clear icon */
    .search-input {
      font-size: 18px;
      height: 40px;
      width: 300px;
      padding-right: 30px;
      text-transform: uppercase;
      margin-right: 5px;
      font-weight: bold;
      color: black;
    }

    button#searchBtn {
      padding: 7px 20px;
      border-radius: 6px;
      border: none;
      background-color: #00b33c;
      color: white;
      font-weight: 600;
      font-size: 22px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      user-select: none;
    }

    button#searchBtn:hover,
    button#searchBtn:focus {
      background-color: #0056b3;
      outline: none;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      font-family: Arial, sans-serif;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 6px 10px;
      text-align: left;
      font-size: 18px;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    th {
      background-color: #444; /* Dark gray */
      color: white;           /* White text */
      font-size: 16px;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    #loadingMsg {
    display: none;
    text-align: center;
    font-weight: bold;
    font-size: 18px; /* adjust as needed */
  }

  view-details-btn {
    padding: 4px 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .view-details-btn:hover {
    background-color: #0056b3;
  }

  /* Modal Background */
  #detailModal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.4);
}

.modal-content {
  background-color: #fefefe;
  margin: 5% auto;
  padding: 0;
  border: 1px solid #888;
  width: 100%;          /* Reduced width */
  height: auto;          /* default height based on content */
  max-width: 600px;    /* Limit max width */
  min-width: 300px;    /* Minimum width for usability */
  border-radius: 8px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  position: relative;  /* For close button positioning */
}

.modal-header {
  padding: 10px 16px;
  background-color: #000;
  color: #fff;
  font-weight: bold;
  position: relative;
}

.close {
  position: absolute;
  right: 12px;
  top: 8px;
  font-size: 28px;
  font-weight: bold;
  color: white;
  cursor: pointer;
  user-select: none;
}

.modal-body {
  padding: 10px 16px;
  max-height: 70vh;  /* max height so modal isn’t too tall */
  overflow-y: auto;  /* scroll if content too tall */
  width: 100%;
}

.modal-table {
  width: 100%;
  border-collapse: collapse;
}

.modal-table th,
.modal-table td {
  border: 1px solid #ccc;
  padding: 8px;
  text-align: left;
}

.modal-table th {
  background-color: "black";
}

</style>
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="goToLogIn();
              hideHeader();    
              fetchAndLoad();                                            
              GetCurrentDateTime();" id="page-top" >

    <!-- Bootstrap-->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <!-- Main Content -->
        <div id="content">

                <!-- Table with two logos and labels -->
                <table id="header_content" style="width:100%; table-layout: fixed;">
                      <tr>
                          <!-- Left logo with label and username on the right side (Client logo) -->
                          <th style="width:50%; text-align:left; padding-left:10px;">
                              <div style="display: flex; align-items: center;">
                                  <!-- Client Logo -->
                                  <img src="/miscastlestech/images/logo.png" style="width:140px; margin-right: 20px;">
                                  
                                  <!-- Text content next to the logo (Management Info & Username) -->
                                  <div>
                                      <h4 class="h5 mb-1 text-gray-800" style="font-size:36px; font-weight:bold; color:black;">eFSR MANAGEMENT SOLUTION</h4>
                                      <h4 class="h5 mb-1 text-gray-800" style="font-size:20px; font-weight:bold; color:black;">v1.0.0.1</h4>                                      
                                      <h4 class="h5 mb-1 text-gray-800" id="searchby" style="font-size:20px; font-weight:bold; color:black;"><?php echo $_GET['searchby']; ?></h4>
                                      <h4 class="h5 mb-1 text-gray-800" id="CurrentDateTime" style="font-size:20px; font-weight:bold; color:black;"></h4>
                                  </div>
                              </div>
                          </th>
                          
                          <!-- Right logo with label beneath it (Provider logo) -->
                          <th style="width:50%; text-align:center;">
                              <img src="/miscastlestech/images/provider.png" style="width:180px; float:right;padding-right:20px;">
                          </th>
                      </tr>
                  </table>
                  <!-- Table with two logos and labels -->
                  
                  <!--
                  <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ ---SERVICE SUMMARY--- ]</h4></td></tr>
                          
                        </div>
                  </div>
                  -->
                  
                  <div class="card-body">
                       <div class="table-responsive">                    	
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "maincount">
                            </tbody>
                          </table>
                        </div>

                        <!-- Main List -->
                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1 d-flex justify-content-between align-items-center" style="color: black; font-weight: bold; display: flex; justify-content: space-between;">INVENTORY DETAIL
                                
                                </h4>
                              </td>
                            </tr>    
                          </div> 
                              
                          <div id="chartSection" style="display: block;">
                              <br>
                              <div class="controls">                              
                                    <label>
                                      Type:
                                      <select id="typeSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                        <option value="ANDROID">ANDROID</option>                                 
                                        <option value="V3000">V3000</option>
                                        <option value="MP200">MP200</option>
                                      
                                      </select>
                                    </label>

                                    <label>
                                      Model:
                                      <select id="modelSelect">
                                         <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                         <option value="S1F1">S1F1</option>
                                         <option value="S1F2">S1F2</option>
                                         <option value="S1F2-A">S1F2-A</option>
                                         <option value="V3000 MOBILE NON TOUCH">V3000 MOBILE NON TOUCH</option>
                                         <option value="V3000 COUNTERTOP NON-TOUCH CL">V3000 COUNTERTOP NON-TOUCH CL</option>
                                         <option value="V3000 MOBILE TOUCH CL - WIFI">V3000 MOBILE TOUCH CL - WIFI</option>
                                         <option value="V3000 COUNTERTOP TOUCH CL">V3000 COUNTERTOP TOUCH CL</option>
                                         <option value="V3000 MOBILE TOUCH CL">V3000 MOBILE TOUCH CL</option>
                                         <option value="MP200">MP200</option>
                                      </select>
                                    </label>

                                   <!-- 
                                    <label>
                                      Brand:
                                      <select id="brandSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                        <option value="CASTLES">CASTLES</option>                                                                  
                                      </select>
                                    </label>
                                     -->

                                    <label>
                                      Location:
                                      <select id="locationSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                        <option value="PRODUCTION">PRODUCTION</option>
                                        <option value="CITAS F.E">CITAS F.E</option>   
                                        <option value="STOCK ROOM">STOCK ROOM</option>                                                                  
                                      </select>
                                    </label>

                                    <label>
                                      Status:
                                      <select id="statusSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                        <option value="INSTALLED">INSTALLED</option>
                                        <option value="AVAILABLE">AVAILABLE</option>   
                                        <option value="DEFECTIVE">DEFECTIVE</option>
                                        <option value="LOST">LOST</option>       
                                        <option value="LOAN/BORROW">LOAN/BORROW</option>   
                                        <option value="DISPATCH">DISPATCH</option>                                                       
                                      </select>
                                    </label>
                                    
                                    <label>
                                      Terminal SN:
                                      <input type="text" id="searchBox" class="search-input" 
                                              placeholder="Enter keyword"
                                      >
                                    </label>
                                    
                                    <button id="searchBtn" class="searchBtn" type="button">Search</button>
                                    
                                  </div>

                                  <!-- Loading indicator -->
                                  <div id="loadingMsg">Loading data, please wait...</div>

                                  <!-- Table to render results -->
                                  <table class="table table-sm text-center table-striped table-bordered" width="100%" height = "auto" cellspacing="0">
                                      <tbody id="inventorydetail"></tbody>
                                  </table>
                      
                              </div>
                          </div>       	                                                        
                        </div>
                        
          </div>
      <!-- End of Main Content -->

    </div>
      
    <!-- End of Content Wrapper -->
   
  <!-- Bootstrap core JavaScript-->
  <script src="public/admin/vendor/jquery/jquery.min.js"></script>
  <script src="public/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="public/admin/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="public/admin/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <!-- <script src="public/admin/vendor/chart.js/Chart.min.js"></script>-->

  <!-- Page level custom scripts -->

  <!--
  <script src="public/admin/js/demo/chart-area-demo.js"></script>
  <script src="public/admin/js/demo/chart-pie-demo.js"></script>
  -->
  
  <script type = "text/javascript">

      // Function to get query parameter values
      function getQueryParam(param) {
          const urlParams = new URLSearchParams(window.location.search);
          return urlParams.get(param);
      }

      function hideHeader() {
          const headerElement = document.getElementById("header_content");
          const hideHeaderParam = getQueryParam("hide_header");

          if (hideHeaderParam !== null && hideHeaderParam === "1") {
              headerElement.style.display = "none";
          } else {
              headerElement.style.display = ""; // Use empty string to reset to default CSS behavior
          }
      }

      // Function to return refresh rate in milliseconds
      function getRefreshRate() 
      {      
          let refreshRateInSeconds = 360; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }

      // Set an interval to call fuunction at the specified refresh rate
      //setInterval(loadMonthlyServiceCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      
</script>
  
  <script type = "text/javascript">
    function GetCurrentDateTime()
    {
      var dayArray = new Array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
      var monthArray = new Array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
      var today = new Date();
      var date = monthArray[today.getMonth()] + " " + today.getDate() + ", " + today.getFullYear();
      var hour = today.getHours();
      var minute = today.getMinutes();
      var second = today.getSeconds()
      var ampm = hour >= 12 ? 'PM' : 'AM';
      hour = hour % 12;
      hour = hour ? hour : 12;
      minute = minute < 10 ? '0'+minute : minute;

	  // Pad 0 to leftmost
	  hour = hour.toString().length < 2 ? '0' + hour : hour;
	  minute = minute.toString().length < 2 ? '0' + minute : minute;
	  second = second.toString().length < 2 ? '0' + second : second;

	  var time = hour + ':' + minute + ':' + second + ' ' + ampm;
	  var dateTime = date + ' @ ' + time;
	  document.getElementById("CurrentDateTime").innerHTML = dateTime;
	  setTimeout("GetCurrentDateTime()", 1000);

    }
  </script>
    
    
<script type = "text/javascript">

    function getFormattedDate() {
    const date = new Date();
    
    // Get year, month, and day
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Adding 1 because month is zero-based
    const day = String(date.getDate()).padStart(2, '0');

    // Format the date as "yyyy-MM-dd"
    return `${year}-${month}-${day}`;
  }

</script>

<script type="text/javascript">
    function getCurrentMonthDateRange() {
        var now = new Date();
        var start = new Date(now.getFullYear(), now.getMonth(), 1);
        var end = new Date(now.getFullYear(), now.getMonth() + 1, 0); // Last day of the current month

        return {
            startDate: start,
            endDate: end
        };
    }

    function getCurrentMonthDateRangeByMonth(pMonth) {
      var now = new Date();
      var year = now.getFullYear();

      // If pMonth is provided and is valid (0-11), use it; otherwise, default to the current month
      var month = (pMonth >= 0 && pMonth <= 11) ? pMonth : now.getMonth();

      var start = new Date(year, month, 1);  // First day of the provided month
      var end = new Date(year, month + 1, 0);  // Last day of the provided month

      return {
        startDate: start,
        endDate: end
      };
    }

    function getMonthIndex(pMonth)
    {
      const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];
    return months.indexOf(pMonth);

        return index;
    }

    function formatDate(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0'); // Adding 1 because month is zero-based
      const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function getFormmattedCurrentMonthDateRange() {
        var dateRange = getCurrentMonthDateRange();
        var startDateStr = formatDate(dateRange.startDate);
        var endDateStr = formatDate(dateRange.endDate);

        return startDateStr + "|" + endDateStr;

    }

    function getFormmattedCurrentMonthDateRangeByMonth(pMonth) {
        var dateRange = getCurrentMonthDateRangeByMonth(pMonth);
        var startDateStr = formatDate(dateRange.startDate);
        var endDateStr = formatDate(dateRange.endDate);

        return startDateStr + "|" + endDateStr;

    }

</script>

<script type = "text/javascript">
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
    }    
  }

</script>

<!-- for graphics -->
<script>
  const pClientID = 21;
 
  // --------------------------------------------------------------------
  // (button search clicked)
  // --------------------------------------------------------------------
  document.getElementById('searchBtn').addEventListener('click', async () => {
  const type = document.getElementById('typeSelect').value;
  const model = document.getElementById('modelSelect').value;
  const location = document.getElementById('locationSelect').value;
  const status = document.getElementById('statusSelect').value;
  var searchBox = document.getElementById("searchBox").value; // Get input value
  var pSearchValue ='21|0|0|0|0|0000-00-00|0000-00-00|0|0|0';

  console.log("Searching filter....."); 
  console.log("type", type);
  console.log("model", model);
  console.log("location", location);
  console.log("status", status);
  console.log("searchBox", searchBox);
  console.log("pSearchValue", pSearchValue);
  
  if (searchBox.length <=0)
  {
    pSearchValue = `${getDefaultInventory()}|0000-00-00|0000-00-00|0|0|0`;
  }
  else
  {
    pSearchValue = modifyDelimitedString(pSearchValue, 7, searchBox, "|"); // Search String
  }
    
  console.log("New search value parameter="+pSearchValue);

  const loadingMsg = document.getElementById("loadingMsg");
  loadingMsg.style.display = "block";

  try {
      
      const data = await fetchData("View", "Active Detail Terminal", pSearchValue);
      renderInventoryDetail(data);
    } catch (error) {
      console.error("Error during fetch:", error);
      alert("Failed to fetch data.");
    } finally {
      loadingMsg.style.display = "none";
  }

});

</script>

<script>
  async function fetchData(pStatementType, pSearchBy, pSearchValue) {
    console.log("-- fetchData called --");

    console.log("pStatementType="+pStatementType);
    console.log("pSearchBy="+pSearchBy);
    console.log("pSearchValue="+pSearchValue);

    const username = "miscastles@castech.asia";
    const password = "ktvj8umxm33qgamt9a";
    const apikey = "77b10e301b4b426d17a793edc9894d62";
    
    const apiUrl = `api/api.php?api_key=${apikey}&bank=${loadBankCode()}&p_StatementType=${pStatementType}&p_SearchBy=${pSearchBy}&p_SearchValue=${pSearchValue}&action=ViewAdvanceDetail`;

    console.log("apiUrl=" + apiUrl);

    return fetch(apiUrl, {
      method: "GET",
      headers: {
        "Authorization": "Basic " + btoa(username + ":" + password),
        "Content-type": "application/json",
      },
      credentials: 'include',
    })
      .then((res) => {
        if (!res.ok) throw new Error(`HTTP error: ${res.statusText}`);
        return res.json();
      })
      .then((data) => {
        if (data.resp_code === "200") {
          return data.data;
        } else {
          console.log("API error:", data.message);
          return [];
        }
      })
      .catch((err) => {
        console.error("Fetch error:", err);
        alert("Failed to load data. Try again later.");
        return [];
      });
}
</script>

<script>
  const inventoryData = [/* your sample data as before */];

  const fieldMapping = {
    "MerchantName":   { header: "Merchant Name", color: "#000080" },
    "TID":            { header: "Terminal ID", color: "#8B0000" },
    "MID":            { header: "Merchant ID", color: "#006400" },    
    "Region":         { header: "Region", color: "#000" },
    "Province":       { header: "Province", color: "#000" },
    "IRNo":           { header: "Request ID(M)", color: "#cc3399" },
    "RequestDate":    { header: "Request Date(M)", color: "#000" },
    "TargetInstallationDate": { header: "Target Inst(M)", color: "#000" },
    "TerminalSN":     { header: "Terminal<br>Serial No.", color: "#0066ff" },
    "TerminalType":   { header: "Terminal<br>Type", color: "#000" },
    "TerminalModel":  { header: "Terminal<br>Model", color: "#000" },
    "TerminalLocation":  { header: "Terminal<br>Location", color: "#000" },
    "SIMSN":          { header: "SIM<br>Serial No.", color: "#ff8000" },
    "SIMCarrier":     { header: "SIM<br>Telco", color: "#000" }, 
    "TerminalDeliveryDate": { header: "Delivery Date(T)", color: "#000" },   
    "TerminalReceiveDate": { header: "Received Date(T)", color: "#000" },   
    "InventoryAging": { header: "Received<br>Aging in Days(T)", color: "#000" },   
    "InstalledDate":  { header: "Installed Date(M)", color: "#000" },
    "OperationalAging": { header: "Operational<br>Aging in Days(M)", color: "#000" },   
    "StorageDurationAging": { header: "1st used<br>from storage<br>duration in Days(T)", color: "#000" },   
    "OperationalPeriod": { header: "Operational<br>Period(M)", color: "#000" },   
    "TerminalUsedCount": { header: "Used count(T)", color: "#000" },   
    "OperationalStatus": { header: "Lifecyle<br>Status(T)", color: "#000" },   
    "TerminalStatus": { header: "Status", color: "#000" },
    "TerminalID": { header: "Terminal#", color: "#008060" }
  };

  function renderInventoryDetail(data) {
  const renderContent = document.getElementById("inventorydetail");
  if (!renderContent) {
    console.warn("Missing #inventorydetail element");
    return;
  }

  renderContent.innerHTML = ""; // Clear previous content

  if (data.length === 0) {
    renderContent.innerHTML = "<tr><td>No data found</td></tr>";
    return;
  }

  const mappedKeys = Object.keys(fieldMapping);

  // Create table header
  const thead = document.createElement("thead");
  const headerRow = document.createElement("tr");

  // Line # header
  const lineTh = document.createElement("th");
  lineTh.textContent = "Line #";
  lineTh.style.backgroundColor = "black";
  lineTh.style.color = "#fff";
  lineTh.style.textAlign = "center";
  lineTh.style.verticalAlign = "middle";
  headerRow.appendChild(lineTh);

  // Action header
  const actionTh = document.createElement("th");
  actionTh.textContent = "Action";
  actionTh.style.backgroundColor = "black";
  actionTh.style.color = "#fff";
  actionTh.style.textAlign = "center";
  actionTh.style.verticalAlign = "middle";
  headerRow.appendChild(actionTh);

  // Other headers
  mappedKeys.forEach(key => {
    const th = document.createElement("th");
    th.innerHTML = fieldMapping[key].header;
    th.style.backgroundColor = "black";
    th.style.color = "#fff";
    th.style.textAlign = "center";
    th.style.verticalAlign = "middle";
    headerRow.appendChild(th);
  });

  thead.appendChild(headerRow);
  renderContent.appendChild(thead);

  // Create table body
  const tbody = document.createElement("tbody");

  data.forEach((item, index) => {
    const info = JSON.parse(item.detail_info);
    const row = document.createElement("tr");

    // Line #
    const lineTd = document.createElement("td");
    lineTd.textContent = index + 1;
    row.appendChild(lineTd);

    // View Details button
    const viewTd = document.createElement("td");
    const button = document.createElement("button");
    button.textContent = "View Details";
    button.className = "view-details-btn";
    button.onclick = () => showDetailModal(info); // pass full JSON
    viewTd.appendChild(button);
    row.appendChild(viewTd);

    // Field values
    mappedKeys.forEach(key => {
      const td = document.createElement("td");
      td.textContent = info[key] !== undefined ? info[key] : "";
      td.style.color = fieldMapping[key].color || "#000";
      row.appendChild(td);
    });

    tbody.appendChild(row);
  });

  renderContent.appendChild(tbody);
}

</script>


<script>
async function fetchAndLoad()
{
    const loadingMsg = document.getElementById("loadingMsg");
    loadingMsg.style.display = "block";

    try {
        const pSearchValue = `${getDefaultInventory()}|0000-00-00|0000-00-00|0|0|0`; // Adjust as needed
        const data = await fetchData("View", "Active Detail Terminal", pSearchValue);
        renderInventoryDetail(data);
      } catch (error) {
        console.error("Error during fetch:", error);
        alert("Failed to fetch data.");
      } finally {
        loadingMsg.style.display = "none";
    }

}
</script>

<script>
  function showDetailModal(info) {
  const width = 600;
  const height = 400;

  const left = window.screenX + (window.outerWidth - width) / 2;
  const top = window.screenY + (window.outerHeight - height) / 2;

  const features = `width=${width},height=${height},left=${left},top=${top},resizable,scrollbars`;

  const newWindow = window.open("", "_blank", features);

  if (!newWindow) {
    alert("Please allow popups for this site.");
    return;
  }

  let html = `
    <html>
    <head>
      <title>Detail Info</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          font-size: 10px;
        }
        h2 {
          margin-bottom: 10px;
        }
        table {
          border-collapse: collapse;
          width: 100%;
          font-size: 12px; /* Smaller font size for table */
        }
        td, th {
          border: 1px solid #ccc;
          padding: 8px;
        }
        td {
          text-align: left;
        }
        th {
          background-color: #f2f2f2;
        }
        .center {
          text-align: center;
        }
      </style>
    </head>
    <body>
      <h2>Detail Information</h2>
      <table>
        <thead>
          <tr>
            <th class="center">#</th>
            <th>Description</th>
            <th>Value</th>
          </tr>
        </thead>
        <tbody>
  `;

  let lineNum = 1;
  const mappedKeys = Object.keys(fieldMapping);

  mappedKeys.forEach(key => {
    const desc = fieldMapping[key]?.header?.replace(/<br>/g, ' ') || key;
    const val = info[key] !== undefined ? info[key] : "";

    html += `
      <tr>
        <td class="center">${lineNum++}</td>
        <td>${desc}</td>
        <td>${val}</td>
      </tr>
    `;
  });

  html += `
        </tbody>
      </table>
    </body>
    </html>
  `;

  newWindow.document.write(html);
  newWindow.document.close();
}


function closeModal() {
    document.getElementById("detailModal").style.display = "none";
}

</script>

<script>
  function modifyDelimitedString(inputString, index, newString, delimiter) {
    let parts = inputString.split(delimiter);
    
    if (index < 0 || index >= parts.length) {
        throw new Error("Index out of range");
    }
    
    parts[index] = newString;
    return parts.join(delimiter);
}
</script>

<script>
  function clearSearch() {
        let searchBox = document.getElementById("searchBox");
        searchBox.value = ""; // Clear input field
        document.getElementById("clearIcon").style.display = "none"; // Hide clear icon
        
      }

      function toggleClearIcon() {
          let searchBox = document.getElementById("searchBox");
          let clearIcon = document.getElementById("clearIcon");
          clearIcon.style.display = searchBox.value.length > 0 ? "block" : "none"; // Show only when input has text
      }

      function handleEnter(event) {
          if (event.key === "Enter") {
            
          }
      }
</script>

<script>
  function loadBankCode()
  {
    console.log("--loadBankCode--");
    const selectedCode = localStorage.getItem('selectedBankCode');
    console.log("selectedCode="+selectedCode);
    return selectedCode;
  }
</script>

<script>
  function loadBankInfo()
  {
    console.log("--loadBankInfo--");
    console.log("localStorage.getItem('selectedBank)="+localStorage.getItem('selectedBank'));
    console.log("localStorage.getItem('selectedBankCode)="+localStorage.getItem('selectedBankCode'));
  }
</script>

<script>
   function getDefaultInventory() {
      var selectedBankCode = localStorage.getItem('selectedBankCode');
      var temp = "";

      switch (selectedBankCode) {
         case 'mcc':
            temp = '21|18|7|2|5';
            break;
         case 'msp':
            temp = '21|18|7|3|7';
            break;
         case 'bdo':
         case 'gpap':
         case 'bpi':
            temp = '21|18|7|0|0';
            break;
         default:
            temp = '21|18|7|0|0';
            break;
      }

      return temp;
   }
</script>


<!-- Modal for Viewing JSON Details -->
<div id="detailModal">
  <div class="modal-content">
    <div class="modal-header">
      <span class="close" onclick="document.getElementById('detailModal').style.display='none'">&times;</span>
      Terminal Details
    </div>
    <div class="modal-body">
      <table class="modal-table">
        <thead>
          <tr>
            <th>Line #</th>
            <th>Description</th>
            <th>Value</th>
          </tr>
        </thead>
        <tbody id="modalContent"></tbody>
      </table>
    </div>
  </div>
</div>
<!-- for graphics -->

<!-- Footer -->
<footer id="header_content" class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
    <span>&copy; June 2024 Castles Technology-PH. All Rights Reserved.</span>
    <br></br>
    <span>Develop By: Stephen Dumili, (+63)9278644531</span>
  </div>
</div>
</footer>
<!-- End of Footer -->

</body>

</html>