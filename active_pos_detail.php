<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>eFSR Management System (Castles-PH) - Dashboard</title>
  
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
        width: 250px;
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
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

</head>

<body onload="//goToLogIn();
              hideHeader();
              loadActivePOSDetail();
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
                                    <th>Terminal Type</th>
                                    <th>Terminal Model</th>
                                    <th>Group By</th>
                                    <th>Total Count</th>
                                </tr>
                                <tr style="font-size: 18px;">
                                  <td id="client"><?php echo htmlspecialchars($_GET['client']); ?></td>
                                  <td id="jobtype"><?php echo htmlspecialchars($_GET['jobtype']); ?></td>
                                  <td id="category"><?php echo htmlspecialchars($_GET['category']); ?></td>
                                  <td id="title"><?php echo htmlspecialchars($_GET['title']); ?></td>
                                  <td id="tcount"><?php echo htmlspecialchars($_GET['tcount']); ?></td>
                                </tr>

                                <!-- Parameters -->
                                <tr style="background-color: #FAFAFA; color:#212121; font-size: 20px;">
                                    <th>Statement Type</th>
                                    <th>Search By</th>
                                    <th>Search Value</th>   
                                    <th></th>
                                    <th></th>                                 
                                </tr>
                                <tr style="font-size: 18px;">
                                    <td>View</td>
                                    <td><?php echo htmlspecialchars($_GET['searchby']); ?></td>
                                    <td><?php echo htmlspecialchars($_GET['searchvalue']); ?></td>       
                                    <td></td>
                                    <td></td>                             
                                </tr>
                                
                            </table>

                            <br>

                            <div class="highlight-row d-flex justify-content-between align-items-center">
                                <h4 class="h4 mb-1 text-black" style="font-weight: bold;">ACTIVE POS TERMINAL</h4>
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        <!-- Search Input -->
                                        <input type="text" id="searchBox" class="search-input" 
                                            placeholder="Enter keyword" oninput="toggleClearIcon()" onkeydown="handleEnter(event)">

                                        <!-- Clear Icon -->
                                        <i class="bi bi-x-circle-fill clear-icon" id="clearIcon" onclick="clearSearch()"></i>
                                    </div>
                                    <!-- Search Button -->
                                    <button type="button" class="btn btn-primary ms-2 search-button" onclick="loadActivePOSDetail()">Search</button>
                                    <button type="button" class="btn btn-primary ms-2 search-button" style="background-color: #28a745; color: white;"onclick="ExportTableToExcel()">Export</button>
                                </div>                              
                            </div>             	
                            <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                                <tbody id="installationdetail"></tbody>
                            </table>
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
  
  <script>
    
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
          // Add content to the pop-up window
    popupWindow.document.write(`
      <html lang="en">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Hello World</title>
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
              "IRIDNo": "IRID No",              
              "Request_No": "Request ID",     
              "Status": "Request Status",         
              "Merchant_Name": "Merchant Name",                                    
              "Request_Date": "Request Date(M)",
              "Installation_Date": "Target Date(M)",  
              "REQUEST_FOR": "Request For",
              "POS_TYPE": "POS Type",
              "OTHER_SPECIAL_INSTRUCTION": "Other Special Instruction",
              "DCC_":"DCC Enabled", 
              "Installment_":"Installment Enabled", 
              "MKE_":"MKE Enabled", 
              "Preauth_":"Preauth Enabled", 
              "Offline_Sale_":"Offline Sale Enabled", 
              "Offline_Sale_Limit_":"Offline Sale Limiet", 
              "Tip_Adjust_":"Tip Adjust Enabled", 
              "Tip_Adjust_Limit_":"Tip Adjust Limit", 
              "ECR_Integration_":"ECR Integration", 
              "ECR_Cable_Type_":"ECR Cable Type",
              "ProcessedDateTime":"Processed Date",
              "ProcessedBy":"Processed By",
              "Requestor":"Requestor(C)",
              "ContactPerson":"Contact Person(M)",
              "ContactNumber":"Contact Number(M)",
              "profile_info_status":"Profile Info Status",
              "rawdata_info_status":"Raw Data Info Status",
              "ActionMade":"Service Result",
              "FSRDate":"Service Date"
          };

          // Generate table rows for specific tags only
          let tableRows = "";
          let lineNumber = 1;
          let pMerchantName = jsonData["Merchant_Name"];
          let pTID = jsonData["TID"];
          let pMID = jsonData["MID"];

          const specificTags = ["IRIDNo", "Request_Date", "Installation_Date",
          "Request_No", "Status", 
          "FSRDate", "ActionMade",
          "Merchant_Name", "TID", "MID", 
          "Requestor", "ContactPerson", "ContactNumber",
          "Region", "Province", "Address",    
          "REQUEST_FOR", "POS_TYPE", "OTHER_SPECIAL_INSTRUCTION",            
          "DCC_", "Installment_", "MKE_", "Preauth_", "Offline_Sale_", "Offline_Sale_Limit_", "Tip_Adjust_", "Tip_Adjust_Limit_", "ECR_Integration_", "ECR_Cable_Type_",
          "profile_info_status", "rawdata_info_status",
          "ProcessedDateTime" , "ProcessedBy"
          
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
                  if (tag === "IRIDNo") {
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }

                  if (tag === "Merchant_Name") {
                    valueStyle = 'color: '+ '#000000'+'; font-weight: bold;';
                  }

                  if (tag === "Status" || tag === "ActionMade") {
                    valueStyle = 'color: '+ getStatusForeColor(value)+'; font-weight: bold;';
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
              <title>Merchant Installation Request Detail Information</title>
              <style>
                body {
                  font-family: 'Courier New', Courier, monospace;
                  text-align: center;
                  margin: 0;
                  padding: 20px;
                }
                .popup-header {
                  position: -webkit-sticky; /* For Safari */
                  position: sticky;
                  top: 0;
                  background-color: #fff;
                  padding: 0px 0;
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
                  text-align: left;
                  font-weight: bold;
                }
                th:nth-child(2), td:nth-child(2) {
                  width: 240px;
                  text-align: left;
                }
              </style>
            </head>
            <body>
              <div class="popup-header">
                <h2>Merchant Installation Request Detail</h2>
                <div id="selectedLine">
                  <p><strong>Merchant:</strong> ${pMerchantName}</p>
                  <p><strong>TID:</strong> ${pTID} | <strong>MID:</strong> ${pMID}</p>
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
            </body>
          </html>
        `);

          popupWindow.document.close(); // Ensure the document renders properly
      }

      // Function to return refresh rate in milliseconds
      function getRefreshRate() 
      {      
          let refreshRateInSeconds = 60; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }

      function loadActivePOSDetail()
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
        var sSearchBy = "Active Detail Terminal";
        var sSearchValue = document.getElementById("searchvalue").innerHTML.trim();
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        var pLineNo = 0;
        
        let searchValue = document.getElementById("searchBox").value; // Get input value
        console.log("Search value parameter:", sSearchValue); // Debugging log
        console.log("Searching for:", searchValue); // Debugging log

        if (searchValue.length <= 0)
          searchValue = "0";

        //sSearchValue = modifyDelimitedString(sSearchValue, 4, searchValue, "|"); // Search String
        //sSearchValue = "21|18|7|1|1|0000-00-00|0000-00-00|0|0|0";
        //sSearchValue = searchValue;
        console.log("New search value parameter="+sSearchValue);

        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
            
        console.log("url="+url);
        
        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        var pHoldName ="-";
        var counter = 1;
        var loop = 0;
        xhttp.onload = function()
        {
              document.getElementById("searchBox").focus(); // auto focus on search input when page is loaded

              //jsonData = JSON.parse(xhttp.responseText);

              if (this.readyState == 4 && this.status == 200)
              {
                 jsonData = JSON.parse(xhttp.responseText);
                 
                 // Accessing the "data" array
                 var dataArray = jsonData.data;
                 console.log("dataArray="+dataArray);
                 

                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += '<tr style="background-color: #33ccff; color:#212121;">';
                html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"             
                
                // View details
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">VIEW DETAILS</th>"

                html +="<th style="+ "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT NAME</th>"
                html +="<th style="+ "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID</th>"
                html +="<th style="+ "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MID</th>"

                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CONTACT PERSON(M)</th>"
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CONTACT NUMBER(M)</th>"
               
                html +="<th style="+ "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGION</th>"
                html +="<th style="+ "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROVINCE</th>" 
                
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST ID(M)</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST DATE(M)</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TARGET INST DATE(M)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TERMINAL SN</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TERMINAL TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TERMINAL MODEL</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SIM SN</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SIM CARRIER</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">RECEIVED DATE(T)</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">RECEIVED AGING(T)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLED DATE(M)</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">OPERATIONAL AGING(M)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">1st INSTALLED DATE(T)</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">1st USED FROM STORAGE DURATION(T)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">OPERATIONAL PERIOD(M)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">USED COUNT(T)</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">OPERATIONAL STATUS(M)</th>"

                // ControlNo
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TERMINAL#</th>"

                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  //console.log(item.detail_info);
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var MerchantName = detailInfoObject.MerchantName;
                  var TID = detailInfoObject.TID;
                  var MID = detailInfoObject.MID;
                  var ContactPerson = detailInfoObject.ContactPerson;
                  var ContactNumber = detailInfoObject.ContactNumber;

                  var Region = detailInfoObject.Region;
                  var Province = detailInfoObject.Province;

                  var IRNo = detailInfoObject.IRNo;
                  var RequestDate = detailInfoObject.RequestDate;
                  var TargetInstallationDate = detailInfoObject.TargetInstallationDate;

                  var TerminalSN = detailInfoObject.TerminalSN;
                  var TerminalType = detailInfoObject.TerminalType;
                  var TerminalModel = detailInfoObject.TerminalModel;
                  var TerminalUsedCount = detailInfoObject.TerminalUsedCount;
                  var TerminalFirstInstalledDate = detailInfoObject.TerminalFirstInstalledDate;
                  //var pTerminal = `${TerminalSN}<br>${TerminalType}<br>${TerminalModel}`;

                  var SIMSN = detailInfoObject.SIMSN;
                  var SIMCarrier = detailInfoObject.SIMCarrier;
                  //var pSIM = `${SIMSN}<br>${SIMCarrier}`;

                  var TerminalReceiveDate = detailInfoObject.TerminalReceiveDate;
                  var InventoryAging = detailInfoObject.InventoryAging + " day(s)";

                  var InstalledDate = detailInfoObject.InstalledDate;
                  var OperationalAging = detailInfoObject.OperationalAging + " day(s)";
                  var OperationalPeriod = detailInfoObject.OperationalPeriod;
                  var OperationalStatus = detailInfoObject.OperationalStatus;
                  var StorageDurationAging = detailInfoObject.StorageDurationAging + " day(s)";
                  
                  var ControlNo = detailInfoObject.TerminalID;
                  
                  
                  /*
                  console.log("Merchant_Name:", Merchant_Name);
                  console.log("TID:", TID);
                  console.log("MID:", MID);
                
                  console.log("---------------------");
                  */

                  
                  
                pLineNo++;
                fontcolor = "#0000cc";
                html += "<tr>";
                html += "<td id='pLineNo' align='center' style='font-size:20px;'>" + "<b><font color='#000000'><strong>" + pLineNo + "</strong></b></font>" + "</td>";
                
                // button - view details
                html += '<td id="ViewDetails" align="center" style="text-align:center;">' + '<button style="padding:5px 10px; cursor:pointer; width:auto; white-space:nowrap;" ' + 'onclick=\'showInfo(' + pLineNo + ', ' + JSON.stringify(item.detail_info) + ')\'>View Details</button>' + '</td>';

                html += "<td id=" + "\"" + "MerchantName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + MerchantName + "</td>";
               
                html += "<td id=" + "\"" + "TID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + TID + "</td>";
                html += "<td id=" + "\"" + "MID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + MID + "</td>";

                //html += "<td id=" + "\"" + "ContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + ContactPerson + "</td>";
                //html += "<td id=" + "\"" + "ContactNumber" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + ContactNumber + "</td>";
                
                html += "<td id=" + "\"" + "Region" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + Region + "</td>";
                html += "<td id=" + "\"" + "Province" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + Province + "</td>";
               
                html += "<td id=" + "\"" + "IRNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + IRNo + "</td>";
                html += "<td id=" + "\"" + "RequestDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + RequestDate + "</td>";
                html += "<td id=" + "\"" + "TargetInstallationDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TargetInstallationDate + "</td>";
               
                html += "<td id=" + "\"" + "TerminalSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0066ff" + ">" + TerminalSN + "</td>";
                html += "<td id=" + "\"" + "TerminalType" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TerminalType + "</td>";
                html += "<td id=" + "\"" + "TerminalModel" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TerminalModel + "</td>";
                
                html += "<td id=" + "\"" + "SIMSN" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#6600cc" + ">" + SIMSN + "</td>";
                html += "<td id=" + "\"" + "SIMCarrier" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + SIMCarrier + "</td>";
               
                html += "<td id=" + "\"" + "TerminalReceiveDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TerminalReceiveDate + "</td>";
                html += "<td id=" + "\"" + "InventoryAging" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000ff" + ">" + InventoryAging + "</td>";

                html += "<td id=" + "\"" + "InstalledDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#009900" + ">" + InstalledDate + "</td>";
                html += "<td id=" + "\"" + "OperationalAging" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000ff" + ">" + OperationalAging + "</td>";

                html += "<td id=" + "\"" + "TerminalFirstInstalledDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0099cc" + ">" + TerminalFirstInstalledDate + "</td>";
                html += "<td id=" + "\"" + "StorageDurationAging" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000ff" + ">" + StorageDurationAging + "</td>";

                html += "<td id=" + "\"" + "OperationalPeriod" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + OperationalPeriod + "</td>";

                html += "<td id=" + "\"" + "TerminalUsedCount" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TerminalUsedCount + "</td>";

                html += "<td id=" + "\"" + "OperationalStatus" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + getStatusForeColor(OperationalStatus) + ">" + OperationalStatus + "</td>";
               
                fontcolor = "#000000";
                
                // ControlNo
                html += "<td id=" + "\"" + "ControlNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000cc" + ">" + ControlNo + "</td>";
                
                html += "</tr>";
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("installationdetail").innerHTML = html;

                 //popupWindow.close(); // close pop-up window
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      //setInterval(loadActivePOSDetail, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      function clearSearch() {
        let searchBox = document.getElementById("searchBox");
        searchBox.value = ""; // Clear input field
        document.getElementById("clearIcon").style.display = "none"; // Hide clear icon
        loadActivePOSDetail();
      }

      function toggleClearIcon() {
          let searchBox = document.getElementById("searchBox");
          let clearIcon = document.getElementById("clearIcon");
          clearIcon.style.display = searchBox.value.length > 0 ? "block" : "none"; // Show only when input has text
      }

      function handleEnter(event) {
          if (event.key === "Enter") {
            loadActivePOSDetail(); // Call function when Enter is pressed
          }
      }

  </script>

  <script>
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
  
  <script>

      function getValueFromJSONString(pJSONString, pFieldTag) {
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
    
  <script>

      function getServerInfo() {
      let pOutValue = "";
  
      pOutValue = "Server: 18.141.223.103 / miscastlestech@ecodersoftdev.com";
  
      return pOutValue;
      }

  </script>
    
  <script>
    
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

<script>
  
  function getServiceTypeForeColor(jobtype) {
  let pOutValue = "";
                
  switch (jobtype)
  {
      case "INSTALLATION":
        pOutValue = "#006600";
      break;
      case "REPROGRAMMING":
        pOutValue = "#9900cc";
      break;
      case "SERVICING":
        pOutValue = "#ff9900";
      break;
      case "REPLACEMENT":
        pOutValue = "#9900cc";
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

  function getStatusForeColor(status) {
  let pOutValue = "";
                
  switch (status)
  {
      case "INSTALLED":
      case "HAS DATA":
      case "SUCCESS":
      case "NEW":
        pOutValue = "green";
      break;
      case "AVAILABLE":
      case "NO DATA":
        pOutValue = "blue";
      break;  
      case "NEGATIVE":
      case "OLD":
        pOutValue = "red";
        break; 
      case "MID-LIFE":
        pOutValue = "orange";
        break; 
      default:
        pOutValue = "black";
      break;
  }
  
  return pOutValue;
  }

</script>

<script>
  
  function getFSRMode(mobileid) {
  let pOutValue = "";
                
  if (Number(mobileid) > 0)
    pOutValue = "D-FSR";
  else
    pOutValue = "M-FSR";
  
  return pOutValue;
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

function ExportTableToExcel() {
    // Grab values from your table cells
    const client   = document.getElementById("client")?.textContent.trim() || "Client";
    const jobtype  = document.getElementById("jobtype")?.textContent.trim() || "JobType";
    const category = document.getElementById("category")?.textContent.trim() || "Category";
    const title    = document.getElementById("title")?.textContent.trim() || "Title";

    // Clean up filename (remove/replace illegal characters)
    const clean = str => str.replace(/[\\\/:*?"<>|]/g, "_");

    const filename = `${clean(client)}_${clean(title)}_${clean(jobtype)}_${clean(category)}.xlsx`;

    // Call your existing export function with dynamic filename
    exportToExcel('installationdetail', filename);
}


function exportToExcel(pElementID, filename = "ExportedData.xlsx")  {
    const excludedHeaders = ["View Details", "SVC#/IRID#", "IRID#", "TERMINAL#"];
    const table = document.getElementById(pElementID);
    if (!table) return alert("Table not found: " + pElementID);

    const clonedTable = table.cloneNode(true);
    const headerRow = clonedTable.rows[0];
    const excludeIndexes = [];

    // Determine indexes of excluded headers
    for (let i = 0; i < headerRow.cells.length; i++) {
        const text = headerRow.cells[i].textContent.trim().toLowerCase();
        if (excludedHeaders.map(h => h.toLowerCase()).includes(text)) {
            excludeIndexes.push(i);
        }
    }

    // Remove excluded columns safely
    for (let row of clonedTable.rows) {
        for (let i = excludeIndexes.length - 1; i >= 0; i--) {
            const colIndex = excludeIndexes[i];
            if (colIndex < row.cells.length) {
                row.deleteCell(colIndex);
            }
        }
    }

    // Remove empty rows (skip header)
    for (let i = clonedTable.rows.length - 1; i >= 1; i--) {
        const row = clonedTable.rows[i];
        if ([...row.cells].every(cell => !cell.textContent.trim())) {
            clonedTable.deleteRow(i);
        }
    }

    // Convert table to worksheet
    const ws = XLSX.utils.table_to_sheet(clonedTable, { raw: true, origin: "A1" });

    const textStyle = {
        alignment: { horizontal: "left", vertical: "center" },
        font: { name: "Courier New", sz: 12 },
        numFmt: "@"
    };

    const headerStyle = {
        alignment: { horizontal: "center", vertical: "center" },
        font: { name: "Courier New", sz: 12, bold: true },
        fill: { fgColor: { rgb: "D9D9D9" } }
    };

    const range = XLSX.utils.decode_range(ws['!ref']);
    const wscols = [];

    // Loop through columns
    for (let C = range.s.c; C <= range.e.c; ++C) {
        let maxLen = 0;

        for (let R = range.s.r; R <= range.e.r; ++R) {
            const addr = XLSX.utils.encode_cell({ c: C, r: R });
            const cell = ws[addr];
            if (!cell) continue;

            const value = cell.v != null ? String(cell.v) : "";

            maxLen = Math.max(maxLen, value.length);

            // Header row styling
            if (R === 0) {
                cell.t = 's';
                cell.v = value;
                cell.s = headerStyle;
            } else {
                cell.t = 's';
                cell.v = value;
                cell.s = textStyle;
            }
        }

        // Add extra padding (+10) and cap max width
        wscols.push({ width: Math.min(maxLen + 10, 80) });
    }

    ws['!cols'] = wscols;

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
    XLSX.writeFile(wb, filename);
}
</script>

<script>
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
    }    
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

</body>

</html>