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

    .MIS .system-header { background-color: #2196F3; color : #fff}
    .FSR .system-header { background-color: #4CAF50; color : #fff}
    .Dashboard .system-header { background-color: #FF9800; color : #fff}

    #systemTables {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .system-header {
      margin-bottom: 8px;
      font-size: 22px;
      font-weight: bold;
      text-align: left;
      height: 30px;           /* Set the fixed height */
      line-height: 30px;      /* Vertically center the text */
      padding: 0 5px;         /* Optional: horizontal spacing */
    }

    .system-table table {
      border-collapse: collapse;
      width: 100%;
      table-layout: fixed; /* Ensures consistent column width */
    }

    .system-table th, .system-table td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
      font-size: 1.4rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .system-table th.line-number,
    .system-table td.line-number {
      width: 10%;
      max-width: 10%;
    }

    .system-table th.name,
    .system-table td.name {
      width: 45%;
      max-width: 45%;
    }

    .system-table th.datetime,
    .system-table td.datetime {
      width: 45%;
      max-width: 45%;
    }

    .system-table th.version,
    .system-table td.version {
      width: 45%;
      max-width: 45%;
    }

</style>
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="//goToLogIn();
              //hideHeader();  
              loadBankCode();  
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
                  
                  <div class="card-body">
                       
                        <!-- Main List -->
                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1 d-flex justify-content-between align-items-center" style="color: black; font-weight: bold; display: flex; justify-content: space-between;">USER ACCESS LOG</h4>
                              </td>
                            </tr>   
                            
                        </div>

                        <div>
                            <!-- Loading indicator -->
                           <div id="loadingMsg">Loading data, please wait...</div>

                           <!-- Table to render results -->
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" height = "auto" cellspacing="0">
                              <tbody id="useraccesslogdetail"></tbody>
                          </table>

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
  function fetchData(pStatementType, pSearchBy, pSearchValue) {
    console.log("-- fetchData called --");

    console.log("pStatementType="+pStatementType);
    console.log("pSearchBy="+pSearchBy);
    console.log("pSearchValue="+pSearchValue);

    const username = "miscastles@castech.asia";
    const password = "ktvj8umxm33qgamt9a";
    const apikey = "77b10e301b4b426d17a793edc9894d62";
    
    const apiEndPoint = `api/api.php?api_key=${apikey}&bank=${loadBankCode()}`;
    console.log("apiEndPoint="+apiEndPoint);
    const apiUrl = `${apiEndPoint}&p_StatementType=${pStatementType}&p_SearchBy=${pSearchBy}&p_SearchValue=${pSearchValue}&action=ViewAdvanceDetail`;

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
        console.log("Full API response:", data); // <-- log full API response
        if (data.resp_code === "200") {
          console.log("Data array length:", data.data.length);
          console.log("First data element:", data.data[0]);
          console.log("Stringified response JSON:", JSON.stringify(data, null, 2));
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
  
  function renderUserAccessLogDetail(dataArray) {
  if (!dataArray || dataArray.length === 0 || !dataArray[0].detail_info) {
    console.warn("No user access log data available.");
    return;
  }

  function parseDetailField(field) {
    if (!field) return [];

    // Detect base64-type251 encoded string and decode
    const prefix = "base64:type251:";
    if (field.startsWith(prefix)) {
      try {
        // Extract base64 portion after prefix
        const base64Str = field.slice(prefix.length);
        // Decode base64 to UTF-8 string
        const jsonStr = atob(base64Str);
        // Parse JSON
        return JSON.parse(jsonStr);
      } catch (e) {
        console.warn("Failed to decode base64 detail field:", e);
        return [];
      }
    }

    // If normal JSON string
    try {
      return JSON.parse(field);
    } catch (e) {
      console.warn("Failed to parse JSON detail field:", e);
      return [];
    }
  }

  // Parse the main detail_info JSON string
  let rawDetail;
  try {
    rawDetail = JSON.parse(dataArray[0].detail_info);
  } catch (e) {
    console.warn("Failed to parse detail_info JSON:", e);
    return;
  }

  const systems = {
    MIS: parseDetailField(rawDetail.eMIS),
    FSR: parseDetailField(rawDetail.eFSR),
    Dashboard: parseDetailField(rawDetail.eDashboard)
  };

  const systemTablesContainer = document.getElementById("useraccesslogdetail");
  systemTablesContainer.innerHTML = ''; // Clear previous data

  Object.entries(systems).forEach(([system, entries]) => {
    const wrapper = document.createElement("div");
    wrapper.className = `system-table ${system}`;

    // Header Title aligned left
    const header = document.createElement("h3");
    header.className = `system-header`;
    header.textContent = system;
    wrapper.appendChild(header);

    if (!entries || entries.length === 0) {
      // Show "No data" message if empty
      const noDataMsg = document.createElement("p");
      noDataMsg.className = "no-data";
      noDataMsg.textContent = `No data available for ${system}.`;
      noDataMsg.style.fontSize = "20px"; // Adjust this value as needed
      wrapper.appendChild(noDataMsg);
    } else {
      // Create table
      const table = document.createElement("table");
      table.className = "access-log-table";

      // Table head with desired column order
      const thead = document.createElement("thead");
      thead.innerHTML = `
        <tr>
          <th class="line-number">Line #</th>
          <th class="datetime">Date / Time</th>
          <th class="name">Name</th>
          <th class="version">Publish Version</th>
        </tr>
      `;
      table.appendChild(thead);

      // Table body
      const tbody = document.createElement("tbody");
      entries.forEach((entry, index) => {
        const tr = document.createElement("tr");

        const dt = new Date(entry.DateTime);
        const formattedTime = isNaN(dt)
          ? entry.DateTime // fallback to original string if invalid date
          : dt.toLocaleString('en-US', {
              year: 'numeric', month: '2-digit', day: '2-digit',
              hour: '2-digit', minute: '2-digit', hour12: true
            });

        tr.innerHTML = `
          <td class="line-number"><strong>${index + 1}</strong></td>
          <td class="datetime">${formattedTime}</td>
          <td class="name">${entry.FullName || ''}</td>
          <td class="version">${entry.PublishVersion || ''}</td>
        `;

        tbody.appendChild(tr);
      });

      table.appendChild(tbody);
      wrapper.appendChild(table);
    }

    systemTablesContainer.appendChild(wrapper);
  });
}

</script>


<script>
async function fetchAndLoad() {
  const loadingMsg = document.getElementById("loadingMsg");
  loadingMsg.style.display = "block";

  try {
    const pSearchValue = ''; // Adjust as needed
    const response = await fetchData("View", "Dashboard-User Access Log", pSearchValue);
    console.log("Fetched response:", response); // Optional for debugging
    renderUserAccessLogDetail(response);
  } catch (error) {
    console.error("Error during fetch:", error);
    alert("Failed to fetch data.");
  } finally {
    loadingMsg.style.display = "none";
  }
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
  function loadBankCode()
  {
    console.log("--loadBankCode--");

    let selectedCode = localStorage.getItem('selectedBankCode');
    
    console.log("selectedCode="+selectedCode);

    return selectedCode;
  }
</script>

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