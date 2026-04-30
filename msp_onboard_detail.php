<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>eFSR Management System (Castles-PH) - Dashboard</title>
  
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
    }

    .search-button {
      font-size: 12px;
        height: 40px; /* Adjust as needed */
        width: 100px;
        padding: 5px 15px; /* Adjust padding for better spacing */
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

<body onload="goToLogIn();
              hideHeader();
              loadDataDetail();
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
                        <div class="table-responsive">                          
                            <div class="highlight-row d-flex justify-content-between align-items-center">
                                <h4 class="h4 mb-1 text-black"style="color: black; font-weight: bold;">MSP ONBOARD</h4>
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        <!-- Search Input -->
                                        <input type="text" id="searchBox" class="search-input" 
                                            placeholder="Enter keyword" oninput="toggleClearIcon()" onkeydown="handleEnter(event)">

                                        <!-- Clear Icon -->
                                        <i class="bi bi-x-circle-fill clear-icon" id="clearIcon" onclick="clearSearch()"></i>
                                    </div>
                                    <!-- Search Button -->
                                    <button type="button" class="btn btn-primary ms-2 search-button" onclick="loadDataDetail()">Search</button>
                                </div>                              
                            </div>             	
                            <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                                <tbody id="datadetail"></tbody>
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
  
  <script type = "text/javascript">

    // Pagination variable
    let currentPage = 1;
    const recordsPerPage = 5;
    var data = []; // This will hold the table data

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
              "MSPNo": "MSP No",
              "ReferenceNo": "Reference No",
              "CreatedAt": "Created At",
              "CreatedBy": "Created By",
              "SubmitAt": "Submit At",
              "SubmitBy": "Sales/MSE",
              "RegisteredName": "Registered Name",
              "TradeName": "Trade Name",
              "Category": "Category",
              "BusType": "Business Type",
              "NoBType": "Nature of Business",
              "SchemeType": "Scheme Type",
              "ReferralType": "Referral Type",
              "BankAcntName": "Bank Account Name",
              "BankAcntNo": "Bank Account No.",
              "BankSettlement": "Settlemnt Bank",
              "BankReferring": "Referring Bank",
              "MSPStatusDesc": "Status"
              
          };

          // Generate table rows for specific tags only
          let tableRows = "";
          let lineNumber = 1;
          const specificTags = ["MSPNo",
          "ReferenceNo", "CreatedAt", "CreatedBy", "SubmitAt", "SubmitBy",
          "MerchantName", "TID", "MID", "RegisteredName", "TradeName",          
          "Category", "BusType", "NoBType", "SchemeType", "ReferralType",
          "BankAcntName", "BankAcntNo", "BankSettlement", "BankReferring",               
          "MSPStatusDesc"
          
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
                    valueStyle = (value === "SUCCESS" || value === "YES") ? 'color: green; font-weight: bold;' : 'color: red; font-weight: bold;';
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
                  color = getTATStatusForeColor(value);
                  if (tag === "TATStatus") {
                    valueStyle = 'color: '+color+'; font-weight: bold;';
                  }

                  if (tag === "MobileID") {
                    value = getFSRMode(value);
                    valueStyle = "DIGITAL" ? 'color: blue; font-weight: bold;' : 'color: blac; font-weight: bold;';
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
              <html lang="en">
                  <head>
                      <meta charset="UTF-8">
                      <meta name="viewport" content="width=device-width, initial-scale=1.0">                    
                      <div id="selectedLine">
                        <h2>MSP Detail Information</h2>
                        <p><strong>Selected: ${selectedLineNo}</strong></p>
                      </div>
                      <style>
                          body {
                              font-family: Courier New, sans-serif;
                              text-align: center;
                              margin: 0;
                              padding: 20px;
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
                              width: 60px; /* Wider Line # column */
                              text-align: center;
                              font-weight: bold;
                          }
                          /* Make the "Tag" column wider */
                          th:nth-child(2), td:nth-child(2) {
                              width: 260px; /* Adjust as needed */
                              text-align: left; /* Align text to the left in the "Tag" column */
                          }
                      </style>
                  </head>
                  <body>                    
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

      function loadDataDetail()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = "MSP Master List";
        
        var jsonData;
        let counter = 0;
        var header;
        var fontcolor;
        var pLineNo = 0;
        
        let searchValue = document.getElementById("searchBox").value; // Get input value
        console.log("Searching for:", searchValue); // Debugging log

        if (searchValue.length <= 0)
          searchValue = "0";

        var sSearchValue = "0|"+searchValue+"|0|0";
        
        // Call AJAX or process the search value
        //alert("Search initiated for: " + searchValue);

        data = [];
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //showPopup(); // show pop-up window

        //alert("url="+url);
        console.log("loadServiceDetail, url="+ url);
        
        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        var pHoldName ="-";        
        var loop = 0;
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header                
                html += '<tr style="background-color: #808080; color:white;">';
                html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"

                // View details
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">VIEW DETAILS</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGISTERED NAME</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TRADE NAME</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CATEGORY</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">BUSINESS TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">NATURE OF BUSINESS</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CREATED AT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CREATED BY</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SUBMIT AT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SALES/MSE</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SCHEME TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REFERRAL TYPE</th>"

                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REFERENCE NO.</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">STATUS</th>"
                

                // ControlNo
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MSP#<br>MERCH#</th>"
                
                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {

                  //console.log(JSON.stringify(item.detail_info));

                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                 
                  var MSPNo = detailInfoObject.MSPNo;
                  var MerchantID = detailInfoObject.MerchantID;
                  var MerchantName = detailInfoObject.MerchantName;
                  var TID = detailInfoObject.TID;
                  var MID = detailInfoObject.MID;
                  var TINNo = detailInfoObject.TINNo;
                  var BusType = detailInfoObject.BusType;
                  var NoBType = detailInfoObject.NoBType;
                  var Remarks = detailInfoObject.Remarks;
                  var Category = detailInfoObject.Category;
                  var SubmitAt = detailInfoObject.SubmitAt;
                  var SubmitBy = detailInfoObject.SubmitBy;
                  var CheckedAt = detailInfoObject.CheckedAt;
                  var CheckedBy = detailInfoObject.CheckedBy;
                  var CreatedAt = detailInfoObject.CreatedAt;
                  var CreatedBy = detailInfoObject.CreatedBy;                  
                  var UpdatedAt = detailInfoObject.UpdatedAt;
                  var UpdatedBy = detailInfoObject.UpdatedBy;
                  var ClientName = detailInfoObject.MIClientNameD;
                  var SchemeType = detailInfoObject.SchemeType;
                  var ReferralType = detailInfoObject.ReferralType;
                  var ReferenceNo = detailInfoObject.ReferenceNo;
                  var ReferralType = detailInfoObject.ReferralType;
                  var MSPStatusDesc = detailInfoObject.MSPStatusDesc;
                  var RegisteredName = detailInfoObject.RegisteredName;
                  var TradeName = detailInfoObject.TradeName;
                  
                  // ControlNo
                  var ControlNo = detailInfoObject.MSPNo + "<br>" + detailInfoObject.MerchantID;

                  data[counter] = MSPNo;
                
                pLineNo++;
                fontcolor = "#0000cc";
                html += "<tr>";
                html += "<td id='pLineNo' align='center' style='font-size:20px;'>" + "<b><font color='#000000'><strong>" + pLineNo + "</strong></b></font>" + "</td>";

                // Button - View Details
                html += '<td id="ViewDetails" align="center" style="text-align:center;">' + '<button style="padding:5px 10px; cursor:pointer; width:auto; white-space:nowrap;" ' + 'onclick=\'showInfo(' + pLineNo + ', ' + JSON.stringify(item.detail_info) + ')\'>View Details</button>' + '</td>';

                html += "<td id=" + "\"" + "MerchantName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + MerchantName + "</td>";
                html += "<td id=" + "\"" + "TID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TID + "</td>";
                html += "<td id=" + "\"" + "MID" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + MID + "</td>";
                html += "<td id=" + "\"" + "RegisteredName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + RegisteredName + "</td>";
                html += "<td id=" + "\"" + "TradeName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + TradeName + "</td>";
                html += "<td id=" + "\"" + "Category" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + Category + "</td>";
                html += "<td id=" + "\"" + "BusType" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + BusType + "</td>";
                html += "<td id=" + "\"" + "NoBType" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + NoBType + "</td>";
                
                html += "<td id=" + "\"" + "CreatedAt" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + CreatedAt + "</td>";
                html += "<td id=" + "\"" + "CreatedBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + CreatedBy + "</td>";
                
                html += "<td id=" + "\"" + "SubmitAt" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + SubmitAt + "</td>";
                html += "<td id=" + "\"" + "SubmitBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + SubmitBy + "</td>";
                
                html += "<td id=" + "\"" + "SchemeType" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + SchemeType + "</td>";
                html += "<td id=" + "\"" + "ReferralType" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + ReferralType + "</td>";

                html += "<td id=" + "\"" + "ReferenceNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + ReferenceNo + "</td>";
                html += "<td id=" + "\"" + "MSPStatusDesc" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#000000" + ">" + MSPStatusDesc + "</td>";
                
                // ControlNo
                html += "<td id=" + "\"" + "ControlNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#0000cc" + ">" + ControlNo + "</td>";

                html += "</tr>";
                  
                counter++;

                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("datadetail").innerHTML = html;

                 //popupWindow.close(); // close pop-up windw
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();

      }

      setInterval(loadDataDetail, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      
    function clearSearch() {
        let searchBox = document.getElementById("searchBox");
        searchBox.value = ""; // Clear input field
        document.getElementById("clearIcon").style.display = "none"; // Hide clear icon
        loadDataDetail();
    }

    function toggleClearIcon() {
        let searchBox = document.getElementById("searchBox");
        let clearIcon = document.getElementById("clearIcon");
        clearIcon.style.display = searchBox.value.length > 0 ? "block" : "none"; // Show only when input has text
    }

    function handleEnter(event) {
        if (event.key === "Enter") {
            loadDataDetail(); // Call function when Enter is pressed
        }
    }

    // --------------------------------------------------------------------
    // Pagination
    // --------------------------------------------------------------------    
    function displayPage(page) {
      console.log('--displayPage--');
      let tbody = document.getElementById("datadetail");
      tbody.innerHTML = "";

      let start = (page - 1) * recordsPerPage;
      let end = start + recordsPerPage;
      let paginatedItems = data.slice(start, end);

      paginatedItems.forEach(item => {
          let row = `<tr><td>${item.id}</td><td>${item.name}</td></tr>`;
          tbody.innerHTML += row;
      });

      document.getElementById("pageInfo").textContent = `Page ${currentPage} of ${Math.ceil(data.length / recordsPerPage)}`;
    }

    function nextPage() {
      console.log('--nextPage--');
      console.log("data.length="+data.length);
      console.log("data="+data);
        if (currentPage < Math.ceil(data.length / recordsPerPage)) {
            currentPage++;
            displayPage(currentPage);
        }
    }

    function prevPage() {
      console.log('--prevPage--');
      console.log("data.length="+data.length);
      console.log("data="+data);
        if (currentPage > 1) {
            currentPage--;
            displayPage(currentPage);
        }
    }
    // --------------------------------------------------------------------
    // Pagination
    // --------------------------------------------------------------------

    // Load initial data on page load
    //window.onload = loadDataDetail();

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
  
  function getTATStatusForeColor(status) {
  let pOutValue = "";
                
  switch (status)
  {
      case "BEYOND TAT":
        pOutValue = "#ff0000";
      break;
      case "WITHIN TAT":
        pOutValue = "#009933";  
      break;   
      default:
        pOutValue = "#000000";
      break;
  }
  
  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
    }    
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