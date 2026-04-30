<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>eFSR Management System (Castles-PH) - Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  
  <script src="scripts/apiClient.js"></script>
  <script src="js/datetimeHelper.js"></script>
  <script src="js/utils.js"></script>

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
  
  /* Make sure the parent container is positioned relative */
  .position-relative {
        display: inline-block;
    }

    /* Search input wrapper */
    .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

    /* Input field with padding for clear icon */
    .search-input {
        font-size: 18px;
        height: 40px;
        width: 300px;
        padding-right: 30px; /* Space for clear icon */
        text-transform: uppercase; /* Converts text to uppercase */
        margin-right: 5px; /* Adjust spacing as needed */
    }

    .search-button {
        font-size: 12px;
        height: 40px; /* Adjust as needed */
        width: 100px;
        padding: 5px 15px; /* Adjust padding for better spacing */
        margin-right: 3px; /* Adjust spacing as needed */
    }

    /* Clear icon inside the input field */
    .clear-icon {
        position: absolute;
        right: 10px; /* Adjust to align properly */
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
        cursor: pointer;
        color: gray;
        display: none; /* Initially hidden */
    }

    .clear-icon:hover {
        color: black;
    }
  
   </style>
  
<style>
  /* Process Modal Window */
  #processModal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    z-index: 9999;

    /* hidden by default */
    visibility: hidden;
    opacity: 0;
    transition: opacity 0.2s ease;

    display: flex;
    align-items: flex-start;   /* push content to top */
    justify-content: center;   /* center horizontally */
    padding-top: 40px;         /* add spacing from very top */
  }

  #processModal.show {
    visibility: visible;
    opacity: 1;
  }

  #processModalContent {
    background-color: white;
    padding: 20px 30px;
    border-radius: 8px;
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
  }

  .spinner {
    margin: 0 auto 10px auto;
    border: 6px solid #f3f3f3;
    border-top: 6px solid #3498db;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
</style>

<style>
  /* Top-positioned Record Count Modal */
  #recordCountModal {
    display: none; /* hidden by default */
    display: flex;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.4);
    z-index: 10000;
    align-items: flex-start;       
    justify-content: center;       
    padding-top: 60px;             
  }

  #recordCountModalContent {
    background-color: #fff;
    border-radius: 12px;
    width: 450px;
    max-width: 90%;
    text-align: left;   
    font-size: 18px;
    font-weight: normal;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden; /* keep header rounded */
  }

  /* Header */
  #recordCountModalContent .modal-header {
    background: #000;
    color: #fff;
    padding: 14px 20px;
    font-size: 20px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  #recordCountModalContent .modal-header .close {
    color: #fff;
    font-size: 26px;
    font-weight: bold;
    cursor: pointer;
  }

  #recordCountModalContent .modal-header .close:hover {
    color: #ccc;
  }

  /* Body */
  #recordCountModalContent .modal-body {
    padding: 20px 30px;
  }

  /* Label/value styling inside modal */
  #recordCountMessage p {
    margin: 8px 0;
    line-height: 1.5;
  }

  #recordCountMessage strong {
    display: inline-block;
    width: 130px; /* fixed width for labels */
    color: #222;
  }
</style>

<style>

  .table-responsive {
      max-width: 100%;
      overflow-x: auto;
  }
  table {
      table-layout: auto;
      width: 100%;
  }

  td, th {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  th {
      font-size: 16px;
      font-weight: 600;
  }

  td {
      font-size: 14px;
  }

  td {
    line-height: 1.4;
  }

</style>

  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

</head>

<body onload="//goToLogIn();
              hideHeader();
              fetchServiceType();
              fetchFieldEngineer();
              fetchDispatcher();
              loadServiceDetail();
              GetCurrentDateTime();" id="page-top" >

    <!-- Bootstrap-->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
 
    <script src="public/admin/js/xlxs/xlsx.bundle.js"></script>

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
                                      <h4 class="h5 mb-1 text-gray-800" id="searchvalue" style="font-size:14px; font-weight:bold; color:black;"><?php echo $_GET['searchvalue']; ?></h4>
                                      <h4 class="h5 mb-1 text-gray-800" id="searchmode" style="font-size:14px; font-weight:bold; color:black;"><?php echo $_GET['searchmode']; ?></h4>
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
                        <div class="table-responsive">

                            <table class="table table-sm text-left table-striped table-bordered" width="100%" cellspacing="0">

                                <div class="highlight-row d-flex justify-content-between align-items-center">
                                  <h4 class="h4 mb-1 text-black" style="font-weight: bold;">FILTER OPTIONS</h4>
                                </div>
                                
                                <tr style="background-color: #FAFAFA; color:#212121; font-size: 20px;">
                                    <th>Client Name</th>
                                    <th>Service Type</th>
                                    <th>Category</th>
                                    <th>Group By</th>
                                    <th>Total Count</th>
                                </tr>
                                <tr style="font-size: 18px;">
                                    <td id="client"><?php echo htmlspecialchars($_GET['client'] ?? ''); ?></td>
                                    <td id="serviceType"><?php echo htmlspecialchars($_GET['jobtype'] ?? ''); ?></td>
                                    <td id="category"><?php echo htmlspecialchars($_GET['category'] ?? ''); ?></td>
                                    <td id="title"><?php echo htmlspecialchars($_GET['title'] ?? ''); ?></td>
                                    <td id="totalCount"><?php echo htmlspecialchars($_GET['tcount'] ?? '0'); ?></td>
                                </tr>

                                <!-- Parameters -->
                                <tr style="background-color: #FAFAFA; color:#212121; font-size: 20px;">
                                    <th>Statement Type</th>
                                    <th>Search By</th>
                                    <th>Search Value</th>   
                                    <th>Search Mode</th>
                                    <th></th>                                 
                                </tr>
                                <tr style="font-size: 18px;">
                                    <td>View</td>
                                    <td><?php echo htmlspecialchars($_GET['searchby']); ?></td>
                                    <td><?php echo htmlspecialchars($_GET['searchvalue']); ?></td>  
                                    <td><?php echo htmlspecialchars($_GET['searchmode']); ?></td>
                                    <td></td>                                  
                                </tr>

                            </table>

                            <br>

                            <div class="highlight-row d-flex justify-content-between align-items-center">
                                <h4 class="h4 mb-1 text-black" style="font-weight: bold;">SERVICE DETAIL</h4>
                                
                                <div class="d-flex align-items-center flex-wrap">

                                    <!-- Service Type -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="servicetypeFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            Service Type:
                                        </label>
                                        <select id="servicetypeFilter" class="form-select form-select-sm" style="width: 200px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>
                                        </select>
                                    </div>

                                    <!-- REGION -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="regionFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            Region:
                                        </label>
                                        <select id="regionFilter" class="form-select form-select-sm" style="width: 200px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>
                                            <option value="METRO MANILA">METRO MANILA</option>
                                            <option value="PROVINCIAL">PROVINCIAL</option>                                            
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="statusFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            Status:
                                        </label>
                                        <select id="statusFilter" class="form-select form-select-sm" style="width: 250px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>
                                            <option value="PENDING">PENDING</option>
                                            <option value="PROCESSING">PROCESSING</option>
                                            <!--<option value="PENDING AND PROCESSING">PENDING AND PROCESSING</option>-->    
                                            <option value="OVERALL PENDING">OVERALL PENDING</option>                                        
                                            <option value="COMPLETED">COMPLETED</option>
                                        </select>
                                    </div>

                                    <!-- SLA -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="slaFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            SLA:
                                        </label>
                                        <select id="slaFilter" class="form-select form-select-sm" style="width: 200px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>
                                            <option value="WITHIN TAT">WITHIN TAT</option>
                                            <option value="BEYOND TAT">BEYOND TAT</option>                                            
                                        </select>
                                    </div>

                                    <!-- Field Engineer -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="engineerFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            Field Engineer:
                                        </label>
                                        <select id="engineerFilter" class="form-select form-select-sm" style="width: 300px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>                                            
                                        </select>
                                    </div>

                                    <!-- Dispatcher -->
                                    <div class="d-flex align-items-center p-2">
                                        <label for="dispatcherFilter" class="me-3 mb-0 align-self-center" style="font-size: 20px; font-weight: 600;">
                                            Dispatcher:
                                        </label>
                                        <select id="dispatcherFilter" class="form-select form-select-sm" style="width: 300px; height: 38px;">
                                            <option value="">[NOT SPECIFIED]</option>                                           
                                        </select>
                                    </div>

                                    <!-- Search Box -->
                                    <div class="position-relative p-2">
                                    <input type="text" id="searchBox" class="form-control form-control-sm" 
                                          placeholder="Enter keyword" 
                                          oninput="handleInput(this)"                                           
                                          style="height: 38px; width: 220px;">
                                    <i class="bi bi-x-circle-fill clear-icon" id="clearIcon" onclick="clearSearch()"></i>
                                  </div>

                                    <!-- Buttons -->
                                    <div class="p-2">
                                        <button type="button" class="btn btn-primary search-button" 
                                                style="background-color: #007bff; color: white; height: 38px; min-width: 90px;" 
                                                onclick="searchServiceService()">Search</button>
                                    </div>

                                    <div class="p-2">
                                        <button type="button" class="btn btn-primary search-button" 
                                                style="background-color: #ff0000; color: white; height: 38px; min-width: 90px;" 
                                                onclick="resetFilterOption()">Reset</button>
                                    </div>

                                    <div class="p-2">
                                        <button type="button" class="btn btn-primary search-button" 
                                                style="background-color: #009933; color: white; height: 38px; min-width: 90px;"  
                                                onclick="exportToExcel('servicedetail')">Export</button>
                                    </div>
                                </div>

                            </div>    

                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-sm text-center table-striped table-bordered" style="min-width: 1800px;">
                                    <tbody id="servicedetail"></tbody>
                                </table>
                            </div>
                        </div>
                  </div>
                
          </div>


      <!-- End of Main Content -->

    </div>
      
    <!-- End of Content Wrapper -->
    
    <!-- PopUp -->
    <div id="detailForm" class="modal fade" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">
                Modal Header
            </h4>
          </div>
          
          <div id="modal-body">
            
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
        </div>
        </div>
    </div>
    <!-- PopUp -->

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

      let popupWindow;
      function showPopup() {
          const width = 300;
          const height = 350;

          // Calculate the center position
          const left = (screen.width / 2) - (width / 2);
          const top = (screen.height / 2) - (height / 2);

          // Open a new window centered on the screen
          popupWindow = window.open(
              "", 
              "LoadingPopup", 
              `width=${width},height=${height},top=${top},left=${left}`
          );

          // Add content to the pop-up window
          popupWindow.document.write(`
            <html lang="en">
              <head>
              <meta charset="UTF-8">
              <meta name="viewport" content="width=device-width, initial-scale=1.0">
              <title>Loading</title>
              <style>
                /* Style for the loader */
                .loader {
                border: 5px solid #f3f3f3;
                border-radius: 50%;
                border-top: 5px solid #3498db;
                width: 60px;
                height: 60px;
                animation: spin 1s linear infinite;
                margin: 100px auto;
                }

                /* Keyframes for the spinning animation */
                @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
                }

                /* Hide the loader after content is loaded */
                #content {
                display: none;
                text-align: center;
                }

                /* Remove margins for headings */
                h2, h3 {
                  margin: 0;
                }

              </style>


              </head>
                <body style="text-align:center;">

                <div class="loader" id="loader"></div>

                <h2>Loading data</h2>
                <h3>Please wait...</h3>

                </body>
            </html>
          `);
      }

      function showInfo(selectedLineNo, jsonString) {
          const width = 900;
          const height = 600;

          // Calculate center position
          const left = window.screenX + (window.outerWidth - width) / 2;
          const top = window.screenY + (window.outerHeight - height) / 2;

          // Open a centered pop-up window
          let popupWindow = window.open(
              "", 
              "demoPopup", 
              `width=${width},height=${height},top=${top},left=${left},resizable=yes,scrollbars=yes`
          );

          if (!popupWindow) {
              alert("Pop-up blocked! Please allow pop-ups for this site.");
              return;
          }

          // Parse JSON string
          let jsonData;
          try {
              jsonData = JSON.parse(jsonString);
          } catch (error) {
              alert("Invalid JSON format");
              return;
          }

          // Title mapping for specific tags
          const titleMapping = {
              "Job_ID": "Service No",
              "ServiceJobTypeDescription": "Service Type",
              "Service_Result": "Service Result",
              "fsrReason": "Service Reason",
              "Request_No": "Request ID",
              "FEName": "Field Engineer",
              "Merchant_Name": "Merchant Name",
              "MerchantRepresentative": "Merchant Representative",
              "Old_TSN": "Terminal SN(C)",
              "Old_SSN": "SIM SN(C)",
              "New_TSN": "Terminal SN(N)",
              "New_SSN": "SIM SN(N)",
              "Service_Date": "Region",
              "Region": "Request Date(M)",
              "Target_Date": "Target Date(M)",
              "Schedule_Date": "Schedule Date(V)",
              "FSRDate": "Serviced Date(V)",
              "ProblemReported": "Problem Reported",
              "ActualProblemReported": "Actual Problem Reported",
              "ActionTaken": "Action Made/Taken",
              "DCC_": "DCC?",
              "Installment_": "Installment?",
              "Preauth_": "Preauth?",
              "Offline_Sale_": "Offline_Sale?",
              "Offline_Sale_Limit_": "Offline_Sale_Limit?",
              "Tip_Adjust_": "Tip_Adjust?",
              "Tip_Adjust_Limit_": "Tip_Adjust_Limit?",
              "ECR_Integration_": "ECR_Integration?",
              "ECR_Cable_Type_": "ECR_Cable_Type?",             
              "TATStatus": "TAT Status",
              "MobileID": "FSR Mode",
              "AppVersion": "Application Version",
              "AppCRC": "Application CRC",
              "isBillable": "Billable?",
              "isClosedTicket": "Closed Ticket?",
              "Request_For": "Request Type",
              "POS_Type": "POS Type"
          };

          // Generate table rows for specific tags only
          let tableRows = "";
          let lineNumber = 1;
          let pMerchantName = jsonData["Merchant_Name"];
          let pTID = jsonData["TID"];
          let pMID = jsonData["MID"];
          let pInstalledDate = jsonData["InstalledDate"];

          let pTemp = jsonData["PulloutDate"];
          let pPulledOutDate = (pTemp === '-' ? "Active" : pTemp);

          let pOperationalPeriod = jsonData["OperationalPeriod"];

          const specificTags = ["Job_ID", "ServiceJobTypeDescription", "Service_Result", "MobileID", "fsrReason",
          "Request_No", "Region", "Target_Date", "Schedule_Date", "FSRDate",
          "Requestor", "Request_For", "POS_Type", "Merchant_Name", "TID", "MID", "MerchantRepresentative",          
          "Service_Date", "Province", "Address",                  
          "TATStatus", "SLA", "NetworkDays", "DaysOverDue", 
          "Old_TSN", "Old_SSN", "New_TSN", "New_SSN",
          "AppVersion", "AppCRC",
          "ProblemReported", "ActualProblemReported", "ActionTaken",
          "DCC_","Installment_","Preauth_","Offline_Sale_","Offline_Sale_Limit_","Tip_Adjust_","Tip_Adjust_Limit_","ECR_Integration_","ECR_Cable_Type_",
          "FEName", "Dispatcher",
          "isBillable", "isClosedTicket"
          
          ];  // Tags you want to display

          // Loop through only the specific tags
          for (const tag of specificTags) {
              if (jsonData[tag] !== undefined) {  // Check if tag exists in the data
                  // Use title from titleMapping if exists, otherwise use the tag itself
                  const displayTitle = titleMapping[tag] || tag;  

                  // Handle Service_Result specific color
                  let value = jsonData[tag];
                  let valueStyle = '';
                  let color = '';

                  // Handle Job_ID specific colors
                  color = '#000000';                  
                  if (tag === "Job_ID") {
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }

                  if (tag === "Service_Result" || tag === "isBillable" || tag === "isClosedTicket") {
                    color = getStatusForeColor(value);                    
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }

                  if (tag === "Merchant_Name") {
                    valueStyle = 'color: '+ '#000000'+'; font-weight: bold;';
                  }

                  // Handle ServiceJobTypeDescription specific colors
                  color = getServiceTypeForeColor(value);
                  if (tag === "ServiceJobTypeDescription") {
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }
                  
                  // Handle TATStatus specific colors
                  color = getStatusForeColor(value);
                  if (tag === "TATStatus") {
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }

                  if (tag === "MobileID") {
                    value = getFSRMode(value);
                    color = getStatusForeColor(value);                    
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }
                 
                  tableRows += `<tr>
                      <td>${lineNumber}</td>
                      <td>${displayTitle}</td>
                      <td style="${valueStyle}">${value}</td>
                  </tr>`;
                  lineNumber++;
              }
          }

          // Write the content to the pop-up window
          popupWindow.document.write(`
        <!DOCTYPE html>
        <html lang="en">
          <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Merchant Service Detail Information</title>
            <style>
              body {
                font-family: 'Courier New', Courier, monospace;
                text-align: center;
                margin: 0;
                padding: 20px;
                padding-top: 150px; /* Adjust based on header height */
              }
              .popup-header {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                background-color: #fff;
                padding: 0px;
                z-index: 1000;
                border-bottom: 0px solid #ddd;
              }
              .popup-header h2 {
                margin-bottom: 0;
              }
              .popup-header p {
                margin-top: 0;
              }
              #selectedLine {
                margin: 0;
                padding: 0;
              }
              #selectedLine p {
                margin: 5px 0;
              }
              table {
                width: 90%;
                margin: 20px auto;
                border-collapse: collapse;
              }
              th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
              }
              th {
                background-color: #3498db;
                color: white;
              }
              th:first-child, td:first-child {
                width: 60px;
                text-align: center;
                font-weight: bold;
              }
              th:nth-child(2), td:nth-child(2) {
                width: 260px;
                text-align: left;
              }
              .secondary-table {
                width: 90%;
                margin: 10px auto;
                border-collapse: collapse;
                border: none;
              }
              .secondary-table td {
                text-align: center;
                padding: 10px;
                width: 50%;
                border: none;
              }
              .email-btn {
                background-color: #28a745;
                color: white;
                border: none;
                padding: 10px;
                cursor: pointer;
                font-size: 12px;
                width: 100%;
                max-width: 250px;
                display: block;
                margin: 0 auto;
                transition: background-color 0.3s;
              }

              .email-btn:hover {
                background-color: #218838;
              }

              /* Disabled state */
              .email-btn:disabled {
                background-color: #b5b5b5;
                color: #f0f0f0;
                cursor: not-allowed;
              }

            </style>
          </head>
          <body>
            <div class="popup-header">
              <h2>Merchant Services Detail</h2>
              <div id="selectedLine">
                <p><strong>Merchant:</strong> ${pMerchantName}</p>
                <p><strong>TID:</strong> ${pTID} | <strong>MID:</strong> ${pMID}</p>
                <p><strong>Installed Date:</strong> ${pInstalledDate} | <strong>Pullout Date:</strong> ${pPulledOutDate}</p>
                <p><strong>Operational Period:</strong> ${pOperationalPeriod}</p>
                <p><strong>Selected#:</strong> ${selectedLineNo}</p>
              </div>
            </div>
            <table>
              <thead>
                <tr>
                  <th>Line#</th>
                  <th>Description</th>
                  <th>Value</th>
                </tr>
              </thead>
              <tbody>
                ${tableRows}
              </tbody>
            </table>
            <table class="secondary-table">
              <tr>
                <td>
                  <button class="email-btn" disabled>EMAIL FSR</button>
                </td>
                <td>
                  <button class="email-btn" disabled>EMAIL FSR & DIAGNOSTIC</button>
                </td>
              </tr>
            </table>
          </body>
        </html>
      `);

         popupWindow.document.close(); // Ensure the document renders properly
      }

      // Function to return refresh rate in milliseconds
      function getRefreshRate() 
      {      
          let refreshRateInSeconds = 360; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }

      function loadServiceDetail()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = document.getElementById("searchby").innerHTML.trim();
        var sSearchValue = document.getElementById("searchvalue").innerHTML.trim();
        var sSearchMode = document.getElementById("searchmode").innerHTML.trim();
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        var pLineNo = 0;
        var pHoldSearchValue = sSearchValue;
        
        const processBtn = document.createElement('button');
        let searchValue = document.getElementById("searchBox").value; // Get input value

        // service type
        let servicetypeElement = document.getElementById("servicetypeFilter");
        var servicetypeID = servicetypeElement.options[servicetypeElement.selectedIndex].value;
        var servicetype = servicetypeElement.options[servicetypeElement.selectedIndex].text;

        // region
        let regionElement = document.getElementById("regionFilter");
        var region = regionElement.options[regionElement.selectedIndex].text;

        // status
        let statusElement = document.getElementById("statusFilter");
        var status = statusElement.options[statusElement.selectedIndex].text;

        // sla
        let slaElement = document.getElementById("slaFilter");
        var sla = slaElement.options[slaElement.selectedIndex].text;
        var slastatus = slaElement.options[slaElement.selectedIndex].text;

        // field engineer
        let fieldengineerElement = document.getElementById("engineerFilter");
        var fieldengineerID = fieldengineerElement.options[fieldengineerElement.selectedIndex].value;
        var fieldengineer = fieldengineerElement.options[fieldengineerElement.selectedIndex].text;

        // dispatcher
        let dispatcherElement = document.getElementById("dispatcherFilter");
        var dispatcherID = dispatcherElement.options[dispatcherElement.selectedIndex].value;
        var dispatcher = dispatcherElement.options[dispatcherElement.selectedIndex].text;

        // Elements
        console.log("Elements values checking...");
        console.log("Search By:", sSearchBy);
        console.log("Search Value:", sSearchValue);
        console.log("Search Mode:", sSearchMode);

        console.log("Search value parameter:", searchValue); 
        console.log("Selected service type option text:", servicetype, ",ID:", servicetypeID);
        console.log("Selected region option text:", region);
        console.log("Selected status option text:", status);
        console.log("Selected SLA option text:", sla);
        console.log("Selected field engineer option text:", fieldengineer, ",ID: ", fieldengineerID);
        console.log("Selected dispatcher option text:", dispatcher, ",ID: ", dispatcherID);

        // debug
        console.log("Debugging.. #1");
        debugSplitString(sSearchValue, "|");

        if (searchValue.length <= 0)
        searchValue = "0";

        if (sla == "[NOT SPECIFIED]" || sla == "0")
        slastatus = "0";
        else if (sla == "WITHIN TAT")
        slastatus = "1";
        else if (sla == "BEYOND TAT")
        slastatus = "2";
        
        if (servicetype == "[NOT SPECIFIED]")
        servicetypeID = "0";

        if (fieldengineer == "[NOT SPECIFIED]")
        fieldengineerID = "0";

        if (dispatcher == "[NOT SPECIFIED]")
        dispatcherID = "0";

        if (sSearchBy == "Service Detail List")
        {
          sSearchValue = sSearchValue + "|" + searchValue;
        }
        else if (sSearchBy == "Service Detail List 2")
        {
          if (sSearchMode == "STATIC")
          {
            sSearchValue = pHoldSearchValue;
          }
          else
          {
            if (status != "COMPLETED" && status != "[NOT SPECIFIED]")
          {
            sSearchValue = modifyDelimitedString(sSearchValue, 16, "0", "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 17, "0", "|");
          }

          sSearchValue = modifyDelimitedString(sSearchValue, 0, status, "|");
          sSearchValue = modifyDelimitedString(sSearchValue, 1, servicetypeID, "|");
          sSearchValue = modifyDelimitedString(sSearchValue, 9, fieldengineerID, "|");
          sSearchValue = modifyDelimitedString(sSearchValue, 10, dispatcherID, "|");
          sSearchValue = modifyDelimitedString(sSearchValue, 14, region, "|");
          sSearchValue = modifyDelimitedString(sSearchValue, 15, searchValue, "|"); // Search String
          sSearchValue = modifyDelimitedString(sSearchValue, 18, slastatus, "|");
          }
          
        }
        else
        {
          sSearchValue = modifyDelimitedString(sSearchValue, 2, (searchValue == "0" ? getCurrentMonthDateFrom(): "0000-00-00"), "|"); // Start Date of current month
          sSearchValue = modifyDelimitedString(sSearchValue, 3, (searchValue == "0" ? getCurrentMonthDateTo(): "0000-00-00"), "|"); // End Date of current month
          sSearchValue = modifyDelimitedString(sSearchValue, 15, searchValue, "|"); // Search String
        }
        
        console.log("New search value parameter="+sSearchValue);

        // debug
        console.log("Debugging.. #2");
        debugSplitString(sSearchValue, "|");


        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //showPopup(); // show pop-up window

        //alert("url="+url);
        console.log("loadServiceDetail, url="+ url);
        
        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        var pHoldName ="-";
        var counter = 1;
        var loop = 0;

        showProcessModal(); // show process modal

        try
        {
            xhttp.onload = function()
            {
                  document.getElementById("searchBox").focus(); // auto focus on search input when page is loaded

                  jsonData = JSON.parse(xhttp.responseText);

                  if (this.readyState == 4 && this.status == 200)
                  {
                    jsonData = JSON.parse(xhttp.responseText);
                    //console.log("data="+xhttp.responseText);
                    // Accessing the "data" array
                    var dataArray = jsonData.data;
                    
                    html += '<table style="table-layout: fixed; width: 100%;">';
                    html += '<thead>';
                    
                    // Main header
                    html += '<tr style="background-color: #33ccff; color:#212121;">';
                    html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"

                    // View details
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">VIEW DETAILS</th>"

                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE TYPE</th>"
                    
                    html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DISPATCHER</th>"
                    html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">FIELD ENGINEER</th>"  
                    html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUESTOR</th>"               
                  
                    html +="<th style="+ "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MID</th>"
                    html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPRESENTATIVE</th>"

                    //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT REPRESENTATIVE</th>"
                    html +="<th style="+ "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROVINCE/<br>REGION</th>"
                    //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROVINCE</th>"

                    html +="<th style="+ "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST ID</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST TYPE</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">POS TYPE</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST DATE(M)</th>"    
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TARGET INST DATE(M)</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SCHEDULE DATE(V)</th>"              
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE DATE(V)</th>" 
                    //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE STATUS</th>" 
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE RESULT</th>"

                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SLA</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">NETWORK DAYS</th>"                
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DAYS OVERDUE</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TAT STATUS</th>"

                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">(C) TERMINAL SN/TYPE</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">(C) SIM SN/TELCO</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">(N) TERMINAL SN/TYPE</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">(N) SIM SN/TELCO</th>"

                    html +="<th style="+ "\"" + "width:30.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">APP VER/CRC</th>"

                    html +="<th style="+ "\"" + "width:30.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">RM INSTRUCTION</th>"

                    html +="<th style="+ "\"" + "width:30.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROBLEM REPORTED</th>"
                    html +="<th style="+ "\"" + "width:30.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">ACTUAL PROBLEM REPORTED</th>"
                    html +="<th style="+ "\"" + "width:30.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">ACTION MADE/TAKEN</th>"
                
                    // ---------------------------------------------
                    // Tenure          
                    // ---------------------------------------------  
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DCC?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLMENT?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MKE?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PREAUTH?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">OFF-SALE?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">OFF-SALE LIMIT?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TIP ADJ?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TIP ADJ LIMIT?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">ECR INTEGRATION?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">ECR TYPE?</th>"  
                    // ---------------------------------------------
                    // Tenure          
                    // ---------------------------------------------    

                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REASON</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">FSR MODE</th>"

                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">BILLABLE?</th>"
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CLOSED TICKET?</th>"

                    // ControlNo
                    html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SVC#/<br>IRID#</th>"
                    
                    html += "</tr>";
                    
                    // Sub header
                    counter = 0;
                    html += "<thead>";
                    
                    // Data
                    html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                    html += "<tr>";
                    
                    // ✅ check if array
                    if (!Array.isArray(dataArray) || dataArray.length === 0) {
                        document.getElementById("servicedetail").innerHTML = `
                            <tr>
                                <td colspan="20">
                                    <div style="
                                        display:flex;
                                        flex-direction:column;
                                        align-items:center;
                                        justify-content:center;
                                        padding:40px 0;
                                        color:#888;
                                    ">
                                        <i class="bi bi-search" style="font-size:40px; margin-bottom:10px;"></i>
                                        <div style="font-size:18px; font-weight:500;">
                                            No records found
                                        </div>
                                        <div style="font-size:14px;">
                                            Try adjusting your search criteria
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    // Looping through the array and parsing the "detail_info" property
                    dataArray.forEach(function(item) {

                      //console.log(JSON.stringify(item.detail_info));

                      // Parse the "detail_info" property as JSON
                      var detailInfoObject = JSON.parse(item.detail_info);
                    
                      var Merchant_Name = detailInfoObject.Merchant_Name;
                      var TID = detailInfoObject.TID;
                      var MID = detailInfoObject.MID;
                      var Dispatcher = detailInfoObject.Dispatcher;
                      var FEName = detailInfoObject.FEName
                      var Requestor = detailInfoObject.Requestor
                      var MerchantRepresentative = detailInfoObject.MerchantRepresentative;
                      var ServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                      var Request_No = detailInfoObject.Request_No;

                      var Request_Date = detailInfoObject.Request_Date;
                      var Installation_Date = detailInfoObject.Installation_Date;
                      var Schedule_Date = detailInfoObject.Schedule_Date;
                      var Service_Date = detailInfoObject.Service_Date;
                      var FSRDate = detailInfoObject.FSRDate;
                      var Province = detailInfoObject.Province;

                      var Old_TSN = detailInfoObject.Old_TSN;
                      var Old_SSN = detailInfoObject.Old_SSN;

                      var New_TSN = detailInfoObject.New_TSN;
                      var New_SSN = detailInfoObject.New_SSN;

                      var AppVersion = detailInfoObject.AppVersion;
                      var AppCRC = detailInfoObject.AppCRC;

                      var RMInstruction = detailInfoObject.RMInstruction;
                      //RMInstruction = RMInstruction.substring(0, 30) + "...";

                      var ProblemReported = detailInfoObject.ProblemReported;
                      //ProblemReported = ProblemReported.substring(0, 30) + "...";

                      var ActualProblemReported = detailInfoObject.ActualProblemReported;
                      //ActualProblemReported = ActualProblemReported.substring(0, 30) + "...";

                      var ActionTaken = detailInfoObject.ActionTaken;
                      //ActionTaken = ActionTaken.substring(0, 30) + "...";

                      var Service_Result = detailInfoObject.Service_Result;
                      var Service_Status = detailInfoObject.Service_Status;
                      var fsrReason = detailInfoObject.fsrReason;
                      var MobileID = detailInfoObject.MobileID;

                      var SLA = detailInfoObject.SLA;
                      var NetworkDays = detailInfoObject.NetworkDays;
                      var DaysOverDue = detailInfoObject.DaysOverDue;
                      var TATStatus = detailInfoObject.TATStatus;

                      // Tenure
                      var DCC_ = detailInfoObject.DCC_;
                      var Installment_ = detailInfoObject.Installment_;
                      var MKE_ = detailInfoObject.MKE_;
                      var Preauth_ = detailInfoObject.Preauth_;
                      var Offline_Sale_ = detailInfoObject.Offline_Sale_;
                      var Offline_Sale_Limit_ = detailInfoObject.Offline_Sale_Limit_;
                      var Tip_Adjust_ = detailInfoObject.Tip_Adjust_;
                      var Tip_Adjust_Limit_ = detailInfoObject.Tip_Adjust_Limit_;
                      var ECR_Integration_ = detailInfoObject.ECR_Integration_;
                      var ECR_Cable_Type_ = detailInfoObject.ECR_Cable_Type_;

                      var TerminalType = detailInfoObject.TerminalType;
                      var TerminalModel = detailInfoObject.TerminalModel;
                      var RepTerminalType = detailInfoObject.RepTerminalType;
                      var RepTerminalModel = detailInfoObject.RepTerminalModel;
                      var SIMSNCarrier = detailInfoObject.SIMSNCarrier;
                      var RepSIMSNCarrier = detailInfoObject.RepSIMSNCarrier;

                      var isBillable = detailInfoObject.isBillable;                  
                      var isClosedTicket = detailInfoObject.isClosedTicket;

                      var Request_For = detailInfoObject.Request_For;
                      var POS_Type = detailInfoObject.POS_Type;

                      // ControlNo
                      var ControlNo = detailInfoObject.Job_ID + "/" + "\n" + detailInfoObject.IRIDNo;
                      
                      /*
                      console.log("Merchant_Name:", Merchant_Name);
                      console.log("TID:", TID);
                      console.log("MID:", MID);
                      console.log("FEName:", FEName);
                      console.log("ServiceJobTypeDescription:", ServiceJobTypeDescription);
                      console.log("Request_No:", Request_No);
                      console.log("Request_Date:", Request_Date);
                      console.log("Installation_Date:", Installation_Date);
                      console.log("Schedule_Date:", Schedule_Date);
                      console.log("Service_Date:", Service_Date);                  
                      console.log("---------------------");
                      */                  
        
                    if (Service_Result == 'WAITING' || Service_Result == 'PENDING FSR'){
                      MobileID = "-1";
                      //TATStatus = "-";
                      //SLA = "-";
                    }

                    var pJobOrderFontColor = getServiceTypeForeColor(ServiceJobTypeDescription);  
                    
                    pLineNo++;
                    fontcolor = "#0000cc";
                    html += "<tr>";
                    html += "<td align='center' style='font-size:20px;'>" + "<b><font color='#000000'><strong>" + pLineNo + "</strong></b></font>" + "</td>";

                    // Button - View Details
                    html += '<td id="ViewDetails" align="center" style="text-align:center;">' + '<button style="padding:5px 10px; cursor:pointer; width:auto; white-space:nowrap;" ' + 'onclick=\'showInfo(' + pLineNo + ', ' + JSON.stringify(item.detail_info) + ')\'>View Details</button>' + '</td>';

                    html += "<td id=" + "\"" + "ServiceJobTypeDescription" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + pJobOrderFontColor + ">" + "<strong>" + ServiceJobTypeDescription + "</strong>" + "</b>" + "</td>"; 
                    
                    html += "<td id=" + "\"" + "Dispatcher" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + Dispatcher + "</td>";
                    html += "<td id=" + "\"" + "FEName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + FEName + "</td>";
                    html += "<td id=" + "\"" + "Requestor" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + Requestor + "</td>";
                
                    html += "<td id=" + "\"" + "Merchant_Name" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + Merchant_Name + "</td>";
                    html += "<td id=" + "\"" + "TID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + TID + "</td>";
                    html += "<td id=" + "\"" + "MID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + MID + "</td>";
                    html += "<td id=" + "\"" + "Merchant_Rep" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000cc" + ">" + MerchantRepresentative + "</td>";

                    html += "<td id=" + "\"" + "Service_Date" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Province + "/" + "\n" + Service_Date + "</td>";
                    
                    html += "<td id=" + "\"" + "Request_No" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Request_No + "</td>";
                    html += "<td id=" + "\"" + "Request_For" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Request_For + "</td>";
                    html += "<td id=" + "\"" + "POS_Type" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + POS_Type + "</td>";
                    html += "<td id=" + "\"" + "Request_Date" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000cc" + ">" + Request_Date + "</td>";
                    html += "<td id=" + "\"" + "Installation_Date" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#ff3300" + ">" + Installation_Date + "</td>";
                    html += "<td id=" + "\"" + "Schedule_Date" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#cc00cc" + ">" + Schedule_Date + "</td>";              
                    html += "<td id=" + "\"" + "FSRDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#009933" + ">" + FSRDate + "</td>";
                    
                    if (Service_Result == 'SUCCESS')
                      fontcolor = "#00802b"
                    else
                      fontcolor = "#ff0000"
                    html += "<td id=" + "\"" + "Service_Result" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Service_Result + "</td>";                
                    
                    fontcolor = "#0000cc";
                    html += "<td id=" + "\"" + "SLA" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + SLA + "</td>";
                    html += "<td id=" + "\"" + "NetworkDays" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + NetworkDays + "</td>";
                    html += "<td id=" + "\"" + "DaysOverDue" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + DaysOverDue + "</td>";
                    
                    fontcolor = getStatusForeColor(TATStatus);
                    html += "<td id=" + "\"" + "TATStatus" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + TATStatus + "</td>";

                    fontcolor = "#0000cc";
                    html += "<td id=" + "\"" + "Old_TSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Old_TSN + "/" + "\n" + TerminalModel + "</td>";
                    html += "<td id=" + "\"" + "Old_SSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Old_SSN + "/" + "\n" + SIMSNCarrier + "</td>";
                    html += "<td id=" + "\"" + "New_TSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + New_TSN + "/" + "\n" + RepTerminalModel + "</td>";
                    html += "<td id=" + "\"" + "New_SSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + New_SSN + "/" + "\n" + RepSIMSNCarrier + "</td>";

                    html += "<td id=" + "\"" + "AppVersion" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + AppVersion + "/" + "\n" + AppCRC + "</td>";

                    html += "<td id=\"RMInstruction\" align=\"center\" title=\"" + RMInstruction + "\" " +
                            "style=\"min-width:250px; max-width:300px; text-align:left; font-size:14px; color:" + fontcolor + "; " +
                            "overflow:hidden; text-overflow:ellipsis; line-height:1.2em; max-height:6em;\">" +
                            "<font>" + RMInstruction + "</font></td>";

                    html += "<td id=\"ProblemReported\" align=\"center\" title=\"" + ProblemReported + "\" " +
                            "style=\"min-width:250px; max-width:300px; text-align:left; font-size:14px; color:" + fontcolor + "; " +
                            "overflow:hidden; text-overflow:ellipsis; line-height:1.2em; max-height:6em;\">" +
                            "<font>" + ProblemReported + "</font></td>";

                    html += "<td id=\"ActualProblemReported\" align=\"center\" title=\"" + ActualProblemReported + "\" " +
                            "style=\"min-width:250px; max-width:300px; text-align:left; font-size:14px; color:" + fontcolor + "; " +
                            "overflow:hidden; text-overflow:ellipsis; line-height:1.2em; max-height:6em;\">" +
                            "<font>" + ActualProblemReported + "</font></td>";

                    html += "<td id=\"ActionTaken\" align=\"center\" title=\"" + ActionTaken + "\" " +
                            "style=\"min-width:250px; max-width:300px; text-align:left; font-size:14px; color:" + fontcolor + "; " +
                            "overflow:hidden; text-overflow:ellipsis; line-height:1.2em; max-height:6em;\">" +
                            "<font>" + ActionTaken + "</font></td>";

                    // ---------------------------------------------
                    // Tenure          
                    // ---------------------------------------------    
                    html += "<td id=" + "\"" + "DCC_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + DCC_ + "</td>";
                    html += "<td id=" + "\"" + "Installment_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Installment_ + "</td>";
                    html += "<td id=" + "\"" + "MKE_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + MKE_ + "</td>";
                    html += "<td id=" + "\"" + "Preauth_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Preauth_ + "</td>";
                    html += "<td id=" + "\"" + "Offline_Sale_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Offline_Sale_ + "</td>";
                    html += "<td id=" + "\"" + "Offline_Sale_Limit_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Offline_Sale_Limit_ + "</td>";
                    html += "<td id=" + "\"" + "Tip_Adjust_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Tip_Adjust_ + "</td>";
                    html += "<td id=" + "\"" + "Tip_Adjust_Limit_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + Tip_Adjust_Limit_ + "</td>";
                    html += "<td id=" + "\"" + "ECR_Integration_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + ECR_Integration_ + "</td>";
                    html += "<td id=" + "\"" + "ECR_Cable_Type_" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + ECR_Cable_Type_ + "</td>";
                    // ---------------------------------------------
                    // Tenure          
                    // ---------------------------------------------    

                    html += "<td id=" + "\"" + "fsrReason" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + fsrReason + "</td>"; 
                    html += "<td id=" + "\"" + "FSRMode" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + getStatusForeColor(getFSRMode(MobileID)) + ">" + getFSRMode(MobileID) + "</td>";

                    fontcolor = "#000000";
                    
                    html += "<td id=" + "\"" + "isBillable" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + getStatusForeColor(isBillable) + ">" + isBillable + "</td>";
                    html += "<td id=" + "\"" + "isClosedTicket" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + getStatusForeColor(isClosedTicket) + ">" + isClosedTicket + "</td>";

                    // ControlNo
                    html += "<td id=" + "\"" + "ControlNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000cc" + ">" + ControlNo + "</td>";

                    html += "</tr>";
                    
                    counter++;
                    });
                  
                    html += "</tr>";
                    html += "</tbody>";
                    html += "</table>";
                    
                    document.getElementById("servicedetail").innerHTML = html;

                    // update
                    updateFilterOption(counter, servicetype, status, sla, fieldengineer, dispatcher, region);

                    hideProcessModal(); // hide process modal
                    
                  }
                  else
                  {
                      console.log('Error!!!');
                      hideProcessModal(); 
                  }
            }

            xhttp.send();
        }
        catch (error)
        {
          console.error("Error loading service detail:", error);
          alert("Failed to fetch service details. Check console for details.");
          updateFilterOption(0);
          hideProcessModal(); // Hide loading modal
        }
        finally
        {
          hideProcessModal(); // Hide loading modal
        }      
      }

      setInterval(loadServiceDetail, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      function handleInput(input) {
        // convert to uppercase as user types
        input.value = input.value.toUpperCase();
        toggleClearIcon(); // keep your clear icon logic
      }

      function clearSearch() {
        let searchBox = document.getElementById("searchBox");
        searchBox.value = ""; // Clear input field
        document.getElementById("clearIcon").style.display = "none"; // Hide clear icon
        loadServiceDetail();
      }

      function toggleClearIcon() {
          let searchBox = document.getElementById("searchBox");
          let clearIcon = document.getElementById("clearIcon");
          clearIcon.style.display = searchBox.value.length > 0 ? "block" : "none"; // Show only when input has text
      }

      function handleEnter(event) {
          if (event.key === "Enter") {
            loadServiceDetail(); // Call function when Enter is pressed
          }
      }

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
  
    function myFunction() {
      
        console.log("--myFunction--");
      
        // Get the modal
        var modal = document.getElementById("myModal");
        
        console.log("--myFunction--modal");
        
        // Get the button that opens the modal
        var btn1 = document.getElementById("myBtn1");
        var btn2 = document.getElementById("myBtn2");
        var btn3 = document.getElementById("myBtn3");
        
        console.log("--myFunction--myBtn");
        
        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];
        
        console.log("--myFunction--span");
        
        // When the user clicks the button, open the modal 
        btn1.onclick = function() {
          modal.style.display = "block";
          console.log("--myFunction--btn1");
          
        }
        
        btn2.onclick = function() {
          modal.style.display = "block";
          console.log("--myFunction--btn2");
        }
        
        btn3.onclick = function() {
          modal.style.display = "block";
          console.log("--myFunction--btn3");
        }
        
        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
          modal.style.display = "none";
        }
        
        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
          if (event.target == modal) {
            modal.style.display = "none";
          }
        }
        
    }
    </script>
    
    <script type = "text/javascript">
  
        function getValueFromJSONString(pJSONString, pFieldTag) 
        {
        let pOutValue = "";
    
        try {
            // Parse the JSON string
            const jsonObject = JSON.parse(pJSONString);
    
            // Get the value of the "pFieldTag" property
            pOutValue = jsonObject[pFieldTag];
    
        } 
        catch (error) 
        {
            console.error('Error parsing JSON:', error);
        }
    
        return pOutValue;
        }

    </script>
    
    <script type = "text/javascript">
  
        function getServerInfo() {
        let pOutValue = "";
    
        pOutValue = "Server: 18.141.223.103 / miscastlestech@ecodersoftdev.com";
    
        return pOutValue;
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

<script type = "text/javascript">
  
  function getDelimtedString(index, stringtoparse) {
  let pOutValue = "";

  pOutValue = "Server: 18.141.223.103 / miscastlestech@ecodersoftdev.com";

  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function getServiceTypeForeColor(jobtype) {
  let pOutValue = "";
                
  switch (jobtype)
  {
      case "INSTALLATION":
        pOutValue = "#00802b";
      break;
      case "REPROGRAMMING":
        pOutValue = "#00b3b3";
      break;
      case "SERVICING":
        pOutValue = "#ff9900";
      break;
      case "REPLACEMENT":
        pOutValue = "#b300b3";
      break;
      case "PULL-OUT":
        pOutValue = "#ff3300";
      break;
      default:
        pOutValue = "#000000";
      break;
  }
  
  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function getFSRMode(mobileid) {
  let pOutValue = "";
  
  switch (Number(mobileid))
  {
      case -1:
      pOutValue = "-";
      break;
      case 0:
      pOutValue = "MANUAL";
      break;
      default:
      pOutValue = "DIGITAL";
      break;
  }
  
  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function getStatusForeColor(status) {
  let pOutValue = "";
                
  switch (status)
  {
      case "BEYOND TAT":
      case "AVAILABLE":
      case "NO DATA":
      case "NEGATIVE":
      case "NO":
      case "MANUAL":
        pOutValue = "red";
      break;
      case "WITHIN TAT":
      case "INSTALLED":
      case "HAS DATA":
      case "SUCCESS":
      case "YES":
      case "DIGITAL":
        pOutValue = "green";   
      break;  
      default:
        pOutValue = "black";
      break;
  }
  
  return pOutValue;
  }

</script>

<script>
  function modifyDelimitedString(inputString, index, newString, delimiter) {
      let parts = inputString.split(delimiter);

      console.log("Original string:", inputString);
      console.log("Delimiter used:", delimiter);
      console.log("Split parts:");

      // debugging
      /*
      parts.forEach((part, i) => {
          console.log("Index", i, "=>", part);
      });
      */

      if (index < 0 || index >= parts.length) {
          throw new Error("Index out of range");
      }

      console.log("Replacing index", index, "value:", parts[index], "with:", newString);

      parts[index] = newString;
      let result = parts.join(delimiter);

      console.log("Modified string:", result);

      return result;
  }
</script>

<script>
  function getCurrentMonthDateFrom() {
    var now = new Date();
    var start = new Date(now.getFullYear(), now.getMonth(), 1);

    // Format as "YYYY-MM-DD"
    var year = start.getFullYear();
    var month = String(start.getMonth() + 1).padStart(2, '0'); // Ensure two digits
    var day = String(start.getDate()).padStart(2, '0'); // Ensure two digits

    return `${year}-${month}-${day}`;
  }

  function getCurrentMonthDateTo() {
    var now = new Date();
    var end = new Date(now.getFullYear(), now.getMonth() + 1, 0); // Last day of the current month

    // Format as "YYYY-MM-DD"
    var year = end.getFullYear();
    var month = String(end.getMonth() + 1).padStart(2, '0'); // Ensure two digits
    var day = String(end.getDate()).padStart(2, '0'); // Ensure two digits

    return `${year}-${month}-${day}`;
  }
</script>

<script>
function searchServiceService() {
  console.log('Searching service detail...');

  loadServiceDetail2();

}
</script>

<script>
function resetFilterOption() {
  console.log('Resetting filter option...');

  const servicetypeFilter = document.getElementById("servicetypeFilter");
  const regionFilter = document.getElementById("regionFilter");
  const statusFilter = document.getElementById("statusFilter");
  const slaFilter = document.getElementById("slaFilter");
  const engineerFilter = document.getElementById("engineerFilter");
  const dispatcherFilter = document.getElementById("dispatcherFilter");

  const searchBox = document.getElementById("searchBox");
  const clearIcon = document.getElementById("clearIcon");
  
  servicetypeFilter.selectedIndex = 0;
  regionFilter.selectedIndex = 0;
  statusFilter.selectedIndex = 0;
  slaFilter.selectedIndex = 0;
  engineerFilter.selectedIndex = 0;
  dispatcherFilter.selectedIndex = 0; 

  searchBox.value = "";
  if (clearIcon) clearIcon.style.display = "none";

}
</script>

<script>
function exportToExcel(pElementID) {
  console.log('Export service detail...');

    const excludedHeaders = ["View Details", "Request ID", "SVC#/IRID#", "IRID#"];
    const table = document.getElementById(pElementID);
    const clonedTable = table.cloneNode(true);

    // Get header row
    const headerRow = clonedTable.rows[0];
    const excludeIndexes = [];

    // Determine excluded column indexes
    for (let i = 0; i < headerRow.cells.length; i++) {
        const headerText = headerRow.cells[i].textContent.replace(/\s+/g, " ").trim().toLowerCase();
        if (excludedHeaders.map(h => h.toLowerCase()).includes(headerText)) {
            excludeIndexes.push(i);
        }
    }

    // Remove excluded columns
    for (let row of clonedTable.rows) {
        for (let i = excludeIndexes.length - 1; i >= 0; i--) {
            if (row.cells[excludeIndexes[i]]) {
                row.deleteCell(excludeIndexes[i]);
            }
        }
    }

    // Remove empty rows
    for (let i = clonedTable.rows.length - 1; i >= 1; i--) {
        const row = clonedTable.rows[i];
        const isEmpty = [...row.cells].every(cell => !cell.textContent.trim());
        if (isEmpty) clonedTable.deleteRow(i);
    }

    // Convert to sheet
    const ws = XLSX.utils.table_to_sheet(clonedTable, { raw: false, origin: "A1" });

    // Define styles
    const textStyle = {
        alignment: { horizontal: "left", vertical: "center" },
        font: { name: "Courier New", sz: 12 },
        numberFormat: "@"
    };

    const dateStyle = {
        alignment: { horizontal: "center", vertical: "center" },
        font: { name: "Courier New", sz: 12 },
        numberFormat: "yyyy-mm-dd"
    };

    const headerStyle = {
        alignment: { horizontal: "center", vertical: "center" },
        font: { name: "Courier New", sz: 12, bold: true },
        fill: { fgColor: { rgb: "D9D9D9" } },
        border: {
            top: { style: "thin", color: { rgb: "000000" } },
            bottom: { style: "thin", color: { rgb: "000000" } },
            left: { style: "thin", color: { rgb: "000000" } },
            right: { style: "thin", color: { rgb: "000000" } }
        }
    };

    const range = XLSX.utils.decode_range(ws['!ref']);
    const wscols = [];

    for (let C = range.s.c; C <= range.e.c; ++C) {
        let maxLength = 10;
        const headerText = headerRow.cells[C]?.textContent.trim().toUpperCase() || "";

        // Include header length
        if (headerRow.cells[C]) {
            const headerText = headerRow.cells[C].textContent.trim();
            maxLength = headerText.length;
        }
        
        for (let R = range.s.r; R <= range.e.r; ++R) {
            const cell_address = XLSX.utils.encode_cell({ c: C, r: R });
            const cell = ws[cell_address];
            if (!cell) continue;

            const cellValue = cell.v?.toString() ?? "";
            maxLength = Math.max(maxLength, cellValue.length);

            if (R === 0) {
                cell.s = headerStyle;
                continue;
            }

            // Detect and fix DATE columns
            if (/DATE/.test(headerText)) {
                let date;
                if (!isNaN(Number(cell.v))) {
                    date = new Date((Number(cell.v) - 25569) * 86400 * 1000);
                } else {
                    const tryDate = new Date(cell.v);
                    if (!isNaN(tryDate)) date = tryDate;
                }

                if (date instanceof Date && !isNaN(date)) {
                    const yyyy = date.getFullYear();
                    const mm = String(date.getMonth() + 1).padStart(2, '0');
                    const dd = String(date.getDate()).padStart(2, '0');
                    cell.t = 's';
                    cell.v = `${mm}-${dd}-${yyyy}`;
                    cell.s = dateStyle;
                    continue;
                }
            }

            // Default style
            cell.t = 's';
            cell.v = cellValue;
            cell.s = textStyle;
        }

        wscols.push({ width: maxLength + 2 });
    }

    ws['!cols'] = wscols;

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
    XLSX.writeFile(wb, "ExportedData.xlsx");
}
</script>

<script type = "text/javascript">
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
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
  let processModalTimer = null;
  let modalShownAt = 0;
  const MIN_VISIBLE_MS = 300; // minimum time spinner stays visible

  function showProcessModal(delay = 150) { // delay before showing modal
    if (processModalTimer) clearTimeout(processModalTimer);

    processModalTimer = setTimeout(() => {
      document.getElementById("processModal").classList.add("show");
      modalShownAt = Date.now(); // record when modal is shown
      processModalTimer = null;
    }, delay);
  }

  function hideProcessModal() {
    if (processModalTimer) {
      // If modal hasn't shown yet, cancel showing
      clearTimeout(processModalTimer);
      processModalTimer = null;
    }

    const modal = document.getElementById("processModal");
    if (!modal.classList.contains("show")) return; // nothing to hide

    const elapsed = Date.now() - modalShownAt;
    const remaining = MIN_VISIBLE_MS - elapsed;

    if (remaining > 0) {
      // Ensure minimum visible time
      setTimeout(() => {
        modal.classList.remove("show");
      }, remaining);
    } else {
      modal.classList.remove("show");
    }
  }
</script>

<script>
  async function fetchServiceType() {
      try {
          const data = await ApiClient.viewAdvanceDetail("View", "Service Type List", "");
          console.log("fetchServiceType got data:", data);
          renderServiceType(data);
      } catch (error) {
          console.error("Error during fetch:", error);
          alert("Failed to fetch service types.");
      }
  }

  function renderServiceType(data) {
      const select = document.getElementById("servicetypeFilter");

      // clear existing except default
      select.innerHTML = "";
      const defaultOption = document.createElement("option");
      defaultOption.value = "0";
      defaultOption.textContent = "[NOT SPECIFIED]";
      select.appendChild(defaultOption);

      if (!data || !Array.isArray(data)) {
          console.warn("No data for Service Types");
          return;
      }

      data.forEach(item => {
          try {
              const detail = JSON.parse(item.detail_info);

              const option = document.createElement("option");
              option.value = detail.JobType;  // ID
              option.textContent = detail.ServiceJobTypeDescription; // Display

              select.appendChild(option);
          } catch (err) {
              console.error("Failed to parse detail_info:", item.detail_info, err);
          }
      });

      console.log("Service types rendered.");
  }

  // run it after page load
  document.addEventListener("DOMContentLoaded", fetchServiceType);

</script>

<script>
  async function fetchFieldEngineer() {
      try {
          const data = await ApiClient.viewAdvanceDetail("View", "Particular List", "3");
          console.log("fetchFieldEngineer got data:", data);
          renderFieldEngineer(data);
      } catch (error) {
          console.error("Error during fetch:", error);
          alert("Failed to fetch field engineer.");
      }
  }

  function renderFieldEngineer(data) {
      const select = document.getElementById("engineerFilter");

      // clear existing except default
      select.innerHTML = "";
      const defaultOption = document.createElement("option");
      defaultOption.value = "0";
      defaultOption.textContent = "[NOT SPECIFIED]";
      select.appendChild(defaultOption);

      if (!data || !Array.isArray(data)) {
          console.warn("No data for Field Engineer");
          return;
      }

      data.forEach(item => {
          try {
              const detail = JSON.parse(item.detail_info);

              const option = document.createElement("option");
              option.value = detail.ParticularID;  // ID
              option.textContent = detail.Name; // Display

              select.appendChild(option);
          } catch (err) {
              console.error("Failed to parse detail_info:", item.detail_info, err);
          }
      });

      console.log("Field Engineer rendered.");
  }

  // run it after page load
  document.addEventListener("DOMContentLoaded", fetchFieldEngineer);

</script>

<script>
  async function fetchDispatcher() {
      try {
          const data = await ApiClient.viewAdvanceDetail("View", "Particular By Position Type List", "2");
          console.log("fetchDispatcher got data:", data);
          renderDispatcher(data);
      } catch (error) {
          console.error("Error during fetch:", error);
          alert("Failed to fetch dispatcer.");
      }
  }

  function renderDispatcher(data) {
      const select = document.getElementById("dispatcherFilter");

      // clear existing except default
      select.innerHTML = "";
      const defaultOption = document.createElement("option");
      defaultOption.value = "0";
      defaultOption.textContent = "[NOT SPECIFIED]";
      select.appendChild(defaultOption);

      if (!data || !Array.isArray(data)) {
          console.warn("No data for Dispatcher");
          return;
      }

      data.forEach(item => {
          try {
              const detail = JSON.parse(item.detail_info);

              const option = document.createElement("option");
              option.value = detail.ParticularID;  // ID
              option.textContent = detail.FullName; // Display

              select.appendChild(option);
          } catch (err) {
              console.error("Failed to parse detail_info:", item.detail_info, err);
          }
      });

      console.log("Dispatcher rendered.");
  }

  // run it after page load
  document.addEventListener("DOMContentLoaded", fetchDispatcher);

</script>

<script>
  function updateFilterOption(counter, servicetype='', status='', sla='', fieldengineer='', dispatcher='', region='') {
    
    const client = document.getElementById('client').innerText;

    // Update total count display in your page (if needed)
    document.getElementById('totalCount').innerText = counter;

    let content = '';

    if (counter === 0) {
        // No records found
        content = `<div style="text-align: center; font-size: 24px; font-weight: bold; color: #e74c3c; padding: 20px;">
                     No records found.
                   </div>`;
    } else {
        // Show filter details and count
        content = `
          <div style="display: flex; flex-direction: column; gap: 12px; font-size: 18px; color: #333;">
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Client:</span>
              <span style="font-size: 18px;">${client.toUpperCase() || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Service Type:</span>
              <span style="font-size: 18px;">${formatValue(servicetype) || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Status:</span>
              <span style="font-size: 18px;">${formatValue(status) || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">SLA:</span>
              <span style="font-size: 18px;">${formatValue(sla) || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Region:</span>
              <span style="font-size: 18px;">${formatValue(region) || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Field Engineer:</span>
              <span style="font-size: 18px;">${formatValue(fieldengineer) || '-'}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #eee;">
              <span style="font-weight: bold; font-size: 18px;">Dispatcher:</span>
              <span style="font-size: 18px;">${formatValue(dispatcher) || '-'}</span>
            </div>

            <div style="text-align: center; margin-top: 20px; font-size: 28px; font-weight: bold; color: #3498db; border-top: 2px solid #eee; padding-top: 10px;">
              Total Count: ${counter}
            </div>
          </div>
        `;
    }

    document.getElementById('recordCountMessage').innerHTML = content;

    // Show modal
    const modal = document.getElementById('recordCountModal');
    modal.style.display = 'flex';

    // Close button
    const closeBtn = modal.querySelector('.close');
    closeBtn.onclick = () => modal.style.display = 'none';

    // Close modal when clicking outside content
    window.onclick = (event) => {
        if (event.target == modal) modal.style.display = 'none';
    }
}
</script>

<script>
  function formatValue(value) {
    if (!value || value.trim() === '' || value === '[NOT SPECIFIED]') {
        return '-';
    }
    return value;
}
</script>

<script>
async function loadServiceDetail2() {
    const username = "miscastles@castech.asia";
    const password = "ktvj8umxm33qgamt9a";
    const apikey = "77b10e301b4b426d17a793edc9894d62";

    showProcessModal(); // Show loading modal

    try {
        // Gather filters
        const searchValue = document.getElementById("searchBox").value || "0";

        const servicetypeElement = document.getElementById("servicetypeFilter");
        let servicetypeID = servicetypeElement.value;
        const servicetypeText = servicetypeElement.options[servicetypeElement.selectedIndex].text;
        if (servicetypeText === "[NOT SPECIFIED]") servicetypeID = "0";

        const statusElement = document.getElementById("statusFilter");
        const statusText = statusElement.options[statusElement.selectedIndex].text;

        const regionElement = document.getElementById("regionFilter");
        const regionText = regionElement.options[regionElement.selectedIndex].text;

        const slaElement = document.getElementById("slaFilter");
        let slastatus = slaElement.options[slaElement.selectedIndex].text;
        if (slastatus === "[NOT SPECIFIED]") slastatus = "0";
        else if (slastatus === "WITHIN TAT") slastatus = "1";
        else if (slastatus === "BEYOND TAT") slastatus = "2";

        const fieldengineerElement = document.getElementById("engineerFilter");
        let fieldengineerID = fieldengineerElement.value;
        if (fieldengineerElement.options[fieldengineerElement.selectedIndex].text === "[NOT SPECIFIED]") fieldengineerID = "0";

        const dispatcherElement = document.getElementById("dispatcherFilter");
        let dispatcherID = dispatcherElement.value;
        if (dispatcherElement.options[dispatcherElement.selectedIndex].text === "[NOT SPECIFIED]") dispatcherID = "0";

        const sSearchBy = document.getElementById("searchby").innerText.trim();
        let sSearchValue = document.getElementById("searchvalue").innerText.trim();

        // Modify delimited string based on filters
        if (sSearchBy === "Service Detail List") {
            sSearchValue += "|" + searchValue;
        } else if (sSearchBy === "Service Detail List 2") {
            if (statusText !== "COMPLETED" && statusText !== "[NOT SPECIFIED]") {
                sSearchValue = modifyDelimitedString(sSearchValue, 16, "0", "|");
                sSearchValue = modifyDelimitedString(sSearchValue, 17, "0", "|");
            }
            sSearchValue = modifyDelimitedString(sSearchValue, 0, statusText, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 1, servicetypeID, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 9, fieldengineerID, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 10, dispatcherID, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 14, regionText, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 15, searchValue, "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 18, slastatus, "|");
        } else {
            sSearchValue = modifyDelimitedString(sSearchValue, 2, getCurrentMonthDateFrom(), "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 3, getCurrentMonthDateTo(), "|");
            sSearchValue = modifyDelimitedString(sSearchValue, 15, searchValue, "|");
        }

        const url = `api/api.php?api_key=${apikey}&bank=${loadBankCode()}&p_StatementType=View&p_SearchBy=${sSearchBy}&p_SearchValue=${sSearchValue}&action=ViewAdvanceDetail`;

        // Fetch data using modern fetch API
        const response = await fetch(url, {
            method: "GET",
            headers: {
                "Authorization": "Basic " + btoa(username + ":" + password),
                "Content-Type": "application/json"
            },
            credentials: "include"
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        const jsonData = await response.json();
        const dataArray = jsonData.data || [];

        // Build HTML table
        const tableHtml = buildServiceDetailTable(dataArray);
        document.getElementById("servicedetail").innerHTML = tableHtml;

        // Update filters if needed
        updateFilterOption(dataArray.length, servicetypeText, statusText, slaElement.options[slaElement.selectedIndex].text, fieldengineerElement.options[fieldengineerElement.selectedIndex].text, dispatcherElement.options[dispatcherElement.selectedIndex].text, regionText);

    } catch (error) {
        console.error("Error loading service detail:", error);
        //alert("Failed to fetch service details. Check console for details.");
        updateFilterOption(0);
        hideProcessModal();
    } finally {
        hideProcessModal(); // Hide loading modal
    }
}

// Helper function to build HTML table
function buildServiceDetailTable(dataArray) {
    let html = `<table style="table-layout: fixed; width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #33ccff; color:#212121;">
                <th>LINE#</th>
                <th>VIEW DETAILS</th>
                <th>SERVICE TYPE</th>
                <th>DISPATCHER</th>
                <th>FIELD ENGINEER</th>
                <th>REQUESTOR</th>
                <th>MERCHANT</th>
                <th>TID</th>
                <th>MID</th>
                <th>REPRESENTATIVE</th>
                <th>PROVINCE/REGION</th>
                <th>REQUEST ID</th>
                <th>REQUEST TYPE</th>
                <th>POS TYPE</th>
                <th>REQUEST DATE(M)</th>
                <th>TARGET INST DATE(M)</th>
                <th>SCHEDULE DATE(V)</th>
                <th>SERVICE DATE(V)</th>
                <th>SERVICE RESULT</th>
                <th>SLA</th>
                <th>NETWORK DAYS</th>
                <th>DAYS OVERDUE</th>
                <th>TAT STATUS</th>
                <th>(C) TERMINAL SN/TYPE</th>
                <th>(C) SIM SN/TELCO</th>
                <th>(N) TERMINAL SN/TYPE</th>
                <th>(N) SIM SN/TELCO</th>
                <th>APP VER/CRC</th>
                <th>RM INSTRUCTION</th>
                <th>PROBLEM REPORTED</th>
                <th>ACTUAL PROBLEM REPORTED</th>
                <th>ACTION MADE/TAKEN</th>
                <th>DCC?</th>
                <th>INSTALLMENT?</th>
                <th>MKE?</th>
                <th>PREAUTH?</th>
                <th>OFF-SALE?</th>
                <th>OFF-SALE LIMIT?</th>
                <th>TIP ADJ?</th>
                <th>TIP ADJ LIMIT?</th>
                <th>ECR INTEGRATION?</th>
                <th>ECR TYPE?</th>
                <th>REASON</th>
                <th>FSR MODE</th>
                <th>BILLABLE?</th>
                <th>CLOSED TICKET?</th>
                <th>SVC#/<br>IRID#</th>
            </tr>
        </thead>
        <tbody>`;

    dataArray.forEach((item, index) => {
        const detail = JSON.parse(item.detail_info);
        let fontcolor = "#000000"; // default font color

        // Helper: simple colored cell
        function formatCell(id, value, color = "#000000") {
            return `<td id="${id}" align="center"><font color="${color}">${value || '-'}</font></td>`;
        }

        // Helper: ellipsis long text
        function formatEllipsisCell(id, content) {
            return `<td id="${id}" align="left" style="min-width:250px; max-width:300px;">
                        <div title="${content || '-'}"
                            style="font-size:14px; color:${fontcolor};
                                    overflow:hidden; text-overflow:ellipsis; display:-webkit-box; 
                                    -webkit-line-clamp:5; -webkit-box-orient:vertical; line-height:1.2em;">
                            ${content || '-'}
                        </div>
                    </td>`;
        }

        // Determine colors for Service Result and TAT Status
        const serviceTypeColor = getServiceTypeForeColor(detail.ServiceJobTypeDescription);
        const serviceResultColor = (detail.Service_Result === 'SUCCESS') ? "#00802b" : "#ff0000";
        const tatStatusColor = getStatusForeColor(detail.TATStatus);

        html += `<tr>`;
        html += `<td align="center" style="font-size:20px;"><b><font color='#000000'>${index + 1}</font></b></td>`;
        html += `<td align="center"><button style="padding:5px 10px; cursor:pointer; white-space:nowrap;" onclick='showInfo(${index + 1}, ${JSON.stringify(item.detail_info)})'>View Details</button></td>`;

        // Main columns
        html += formatCell("ServiceJobTypeDescription", detail.ServiceJobTypeDescription, serviceTypeColor);
        html += formatCell("Dispatcher", detail.Dispatcher);
        html += formatCell("FEName", detail.FEName);
        html += formatCell("Requestor", detail.Requestor);
        html += formatCell("Merchant_Name", detail.Merchant_Name, "#9900cc");
        html += formatCell("TID", detail.TID, "#000000");
        html += formatCell("MID", detail.MID, "#000000");
        html += formatCell("Merchant_Rep", detail.MerchantRepresentative, "#0000cc");
        html += formatCell("Service_Date", `${detail.Province || '-'} / ${detail.Service_Date || '-'}`, "#000000");
        html += formatCell("Request_No", detail.Request_No);
        html += formatCell("Request_For", detail.Request_For);
        html += formatCell("POS_Type", detail.POS_Type);
        html += formatCell("Request_Date", detail.Request_Date, "#0000cc");
        html += formatCell("Installation_Date", detail.Installation_Date, "#ff3300");
        html += formatCell("Schedule_Date", detail.Schedule_Date, "#cc00cc");
        html += formatCell("FSRDate", detail.FSRDate, "#009933");
        html += formatCell("Service_Result", detail.Service_Result, serviceResultColor);
        html += formatCell("SLA", detail.SLA, "#0000cc");
        html += formatCell("NetworkDays", detail.NetworkDays, "#0000cc");
        html += formatCell("DaysOverDue", detail.DaysOverDue, "#0000cc");
        html += formatCell("TATStatus", detail.TATStatus, tatStatusColor);

        // Terminal info
        html += formatCell("Old_TSN", `${detail.Old_TSN || '-'} / ${detail.TerminalModel || '-'}`, "#0000cc");
        html += formatCell("Old_SSN", `${detail.Old_SSN || '-'} / ${detail.SIMSNCarrier || '-'}`, "#0000cc");
        html += formatCell("New_TSN", `${detail.New_TSN || '-'} / ${detail.RepTerminalModel || '-'}`, "#0000cc");
        html += formatCell("New_SSN", `${detail.New_SSN || '-'} / ${detail.RepSIMSNCarrier || '-'}`, "#0000cc");

        // App version
        html += formatCell("AppVersion", `${detail.AppVersion || '-'} / ${detail.AppCRC || '-'}`, "#0000cc");

        // Long text fields
        html += formatEllipsisCell("RMInstruction", detail.RMInstruction);
        html += formatEllipsisCell("ProblemReported", detail.ProblemReported);
        html += formatEllipsisCell("ActualProblemReported", detail.ActualProblemReported);
        html += formatEllipsisCell("ActionTaken", detail.ActionTaken);

        // Tenure / other info
        html += formatCell("DCC_", detail.DCC_);
        html += formatCell("Installment_", detail.Installment_);
        html += formatCell("MKE_", detail.MKE_);
        html += formatCell("Preauth_", detail.Preauth_);
        html += formatCell("Offline_Sale_", detail.Offline_Sale_);
        html += formatCell("Offline_Sale_Limit_", detail.Offline_Sale_Limit_);
        html += formatCell("Tip_Adjust_", detail.Tip_Adjust_);
        html += formatCell("Tip_Adjust_Limit_", detail.Tip_Adjust_Limit_);
        html += formatCell("ECR_Integration_", detail.ECR_Integration_);
        html += formatCell("ECR_Cable_Type_", detail.ECR_Cable_Type_);
        html += formatCell("fsrReason", detail.fsrReason);
        html += formatCell("FSRMode", getFSRMode(detail.MobileID), getStatusForeColor(getFSRMode(detail.MobileID)));
        html += formatCell("isBillable", detail.isBillable, getStatusForeColor(detail.isBillable));
        html += formatCell("isClosedTicket", detail.isClosedTicket, getStatusForeColor(detail.isClosedTicket));

        // ControlNo
        html += formatCell("ControlNo", detail.Job_ID + " / " + detail.IRIDNo, "#0000cc");

        html += `</tr>`;
    });

    html += `</tbody></table>`;
    return html;
}

</script>

<script>
function loadBankNameToTd() {
    const bankName = getParamFromStoredUrl("bankname");
    const el = document.getElementById("client");

    if (el) {
        el.textContent = bankName ?? "";
    }
}

document.addEventListener("DOMContentLoaded", loadBankNameToTd);
</script>

<!-- Process modal window display -->
<div id="processModal">
  <div id="processModalContent">
    <div class="spinner"></div>
    Checking data. Please wait...
  </div>
</div>

<!-- Record Count Modal -->
<div id="recordCountModal">
  <div id="recordCountModalContent">
    <div class="modal-header">
      <span>Record Search</span>
      <span class="close">&times;</span>
    </div>
    <div class="modal-body">
      <div id="recordCountMessage"></div>
    </div>
  </div>
</div>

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