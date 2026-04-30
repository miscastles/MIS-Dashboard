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

  /* for graphic */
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

    button#searchBtn,
    button#searchResultBtn,
    button#searchRequestBtn {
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
    button#searchResultBtn:hover,
    button#searchRequestBtn:hover,
    button#searchBtn:focus,
    button#searchResultBtn:focus,
    button#searchRequestBtn:focus {
      background-color: #0056b3;
      outline: none;
    }

    .grid-container {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 20px;
      justify-items: center;
    }

    .chart-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
      padding: 15px;
      width: 360px;
      text-align: center;
    }

    .chart-title {
      font-size: 28px;
      margin-bottom: 10px;
      color: #555;
      font-weight: 600;
    }

    /* Legend below charts */
    .legend-container {
      display: flex;
      justify-content: center;
      margin-top: 35px;
      gap: 30px;
      font-weight: 600;
      color: #555;
      font-size: 26px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: default;
      user-select: none;
    }

    .legend-color {
      width: 20px;
      height: 20px;
      border-radius: 4px;
    }

    .auto-color {
      background-color: orange;
    }

    .manual-color {
      background-color: blue;
    }

    .success-color {
      background-color: green;
    }

    .negative-color {
      background-color: red;
    }

    .new-inst-color {
      background-color: #007bff;
    }

    .add-pos-color {
      background-color: #28a745;
    }

    .ex-pos-color {
      background-color: #fd7e14;
    }

    .pos-swap-color {
      background-color: #6f42c1;
    }

    .reprogramming-color {
      background-color: #dc3545;
    }

    .toggle-btn {
      font-weight: bold;
      font-size: 18px;
      padding: 6px 12px;
      border: 1px solid #ccc;
      background-color: #f8f9fa;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    .toggle-btn:hover {
      background-color: #e2e6ea;
      border-color: #aaa;
    }

    .toggle-btn:focus {
      outline: none;
      box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }

    .chart-total-label {
      margin-top: 5px;
      font-family: Poppins, sans-serif;
    }

    .chart-total-label .total-row {
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      font-size: 22px;
      padding: 0 5px;
    }

    .result-total-label {
      margin-top: 5px;
      font-family: Poppins, sans-serif;
      width: 100%;
    }

    .result-total-label .result-total-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: bold;
      font-size: 18px;
      padding: 0 5px;
    }

    .request-total-label {
      margin-top: 5px;
      font-family: Poppins, sans-serif;
      width: 100%;
    }

    .request-total-label .request-total-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: bold;
      font-size: 18px;
      padding: 0 5px;
    }

  /* for graphic */

   </style>
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="goToLogIn();
              hideHeader();              
              loadMonthlyServiceCount();                      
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

                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1" style="color: black; font-weight: bold;">MONTHLY SERVICE SUMMARY</h4>
                              </td>
                            </tr>    
                          </div>             	
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "generalcount">
                            </tbody>
                          </table>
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

      // Function to return refresh rate in milliseconds
      function getRefreshRate() 
      {      
          let refreshRateInSeconds = 360; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }

      function loadMonthlyServiceCount()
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
        var sSearchBy = "Monthly Service Count List";
        var sSearchValue = "21|[NOT SPECIFIED]|[NOT SPECIFIED]|[NOT SPECIFIED]";
        var jsonData;
        var counter;

        var header;
        var value;
        var arrData = [];

        var fontcolor;
        var colcount;

        var total;
        var fontsize;
        var link;
        var jobtype;
        var service_status // COMPLETED/PROCESSING
        var service_result; // SUCCESS/NEGATIVE
        var filter;
        var monthindex;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //showPopup(); // show pop-up window

        //alert("url="+url);
        //console.log("loadGeneralCount,url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        xhttp.onload = function()
        {
              jsonData = JSON.parse(xhttp.responseText);

              if (this.readyState == 4 && this.status == 200)
              {
                 jsonData = JSON.parse(xhttp.responseText);
                 //console.log("data="+xhttp.responseText);
                 
                // Accessing the "data" array
                var dataArray = jsonData.data;

                //console.log("dataArray=", dataArray);
                
                html += "<table>";
                html += "<thead>";
                
                jobtype = "";
                fontcolor = "#ffffff";
                
                // Main header              
                html += '<tr style="background-color: #808080; color:white;">';
                for (i = 0; i < 7; i++)
                {
                    switch (i)
                    {
                        case 0:
                          jobtype = "MONTH";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;
                        case 1:
                          jobtype = "INSTALLATION";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break; 
                        case 2:
                          jobtype = "REPROGRAMMING";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break; 
                        case 3:
                          jobtype = "SERVICING";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;
                        case 4:
                          jobtype = "REPLACEMENT";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;
                        case 5:
                          jobtype = "PULL-OUT";
                          //fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;
                        case 6:
                          jobtype = "TOTAL"; 
                          //fontcolor = getServiceTypeForeColor(jobtype);                                                   
                        break;
                    } 
                    
                    fontsize = "<h2 style=" + "\"" + " font-size: 22px;" + "\"" + ">" + jobtype + "</h1>";

                    if (i < 5 && i > 0){
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                    }
                    else{                                       
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                    }                      
                }
                
                html += "</tr>";
                
                // Sub header
                header = "";
                value = "";
                counter = 0;  
                total = 0;
                i = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  arrData[i] = detailInfoObject;

                  var pMonth = detailInfoObject.month_name;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;                  
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  var pTPullout = detailInfoObject.TPullout;
                  var pTCount = detailInfoObject.TCount;
                  
                  // Accessing properties from the parsed "detail_info" object
                  //console.log("Accessing properties from the parsed object");
                  //console.log("loadMonthlyServiceCount()");
                  //console.log("pMonth:", pMonth);                  
                  //console.log("pTInstallation:", pTInstallation);
                  //console.log("pTReprogramming:", pTReprogramming);
                  //console.log("pTPullout:", pTPullout);
                  //console.log("pTServicing:", pTServicing);
                  //console.log("pTReplacement:", pTReplacement);
                  //console.log("pTCount:", pTCount);
                  //console.log("---------------------");

                  url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";
                  pSearchBy = "Service Detail List 2";
                  service_status = "COMPLETED";
                  service_result = "SUCCESS,NEGATIVE";
                  filter = "OVERALL";
                  monthindex = getMonthIndex(pMonth);
                  //console.log("pMonth="+pMonth+",index="+monthindex+",month range="+getFormmattedCurrentMonthDateRangeByMonth(monthindex));
                  
                  //MonthName
                  fontcolor = (pMonth=='TOTAL' ? "#000000" : "#006600");
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + pMonth + "</h1>";                  
                  html +="<th id=" + "\"" + "pMonth" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</th>"
                
                  //Installation
                  pSearchValue = service_status + "|"+getJobType("INSTALLATION")+"|"+getFormmattedCurrentMonthDateRangeByMonth(monthindex)+"|"+"INSTALLATION"+"|"+service_result+"|RANGE|21|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]|0|0|0";
                  fontcolor = (pMonth=='TOTAL' ? "#8000ff" : "#006fe6");
                  link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+"&jobtype="+filter + "&category=" + service_status + "&title=" + pMonth + "&tcount=" + pTInstallation + "\"";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pTInstallation + "</u>" + "</a>" + "</h1>";
                  html +="<th id=" + "\"" + "pTInstallation" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize + "</th>"
                  
                  //Reprogramming
                  pSearchValue = service_status + "|"+getJobType("REPROGRAMMING")+"|"+getFormmattedCurrentMonthDateRangeByMonth(monthindex)+"|"+"REPROGRAMMING"+"|"+service_result+"|RANGE|21|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]|0|0|0";
                  link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+"&jobtype="+filter + "&category=" + service_status + "&title=" + pMonth + "&tcount=" + pTReprogramming + "\"";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pTReprogramming + "</u>" + "</a>" + "</h1>";
                  html +="<th id=" + "\"" + "pTReprogramming" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"                  
                  
                  //Servicing
                  pSearchValue = service_status + "|"+getJobType("SERVICING")+"|"+getFormmattedCurrentMonthDateRangeByMonth(monthindex)+"|"+"SERVICING"+"|"+service_result+"|RANGE|21|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]|0|0|0";
                  link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+"&jobtype="+filter + "&category=" + service_status + "&title=" + pMonth + "&tcount=" + pTServicing + "\"";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pTServicing + "</u>" + "</a>" + "</h1>";
                  html +="<th id=" + "\"" + "pTServicing" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                  
                  //Replacement
                  pSearchValue = service_status + "|"+getJobType("REPLACEMENT")+"|"+getFormmattedCurrentMonthDateRangeByMonth(monthindex)+"|"+"REPLACEMENT"+"|"+service_result+"|RANGE|21|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]|0|0|0";
                  link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+"&jobtype="+filter + "&category=" + service_status + "&title=" + pMonth + "&tcount=" + pTReplacement + "\"";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pTReplacement + "</u>" + "</a>" + "</h1>";
                  html +="<th id=" + "\"" + "pTReplacement" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                  
                  //PUllout
                  pSearchValue = service_status + "|"+getJobType("PULL-OUT")+"|"+getFormmattedCurrentMonthDateRangeByMonth(monthindex)+"|"+"PULL-OUT"+"|"+service_result+"|RANGE|21|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]|0|0|0";
                  link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+"&jobtype="+filter + "&category=" + service_status + "&title=" + pMonth + "&tcount=" + pTPullout + "\"";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pTPullout + "</u>" + "</a>" + "</h1>";
                  html +="<th id=" + "\"" + "pTPullout" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                  
                  fontcolor = "#000000";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + pTCount + "</h1>";
                  html +="<th id=" + "\"" + "pTCount" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                  html += "</tr>";

                  i++;
                });

                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("generalcount").innerHTML = html;

                //popupWindow.close(); // close pop-up window
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
        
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
    
    <script type = "text/javascript">
  
        function getServerInfo() {
        let pOutValue = "";
    
        pOutValue = "Server: 18.141.223.103 / miscastlestech@ecodersoftdev.com";
    
        return pOutValue;
        }

    </script>

<script type = "text/javascript">
  
  function getSubTotal(arrValue) {
  let pOutValue = 0;
  let total = 0;

  //console.log("--getSubTotal--");
  //console.log("arrValue=", arrValue);

  // Check if arrValue is actually an array
  if (!Array.isArray(arrValue)) {
        console.error("Expected an array but got:", arrValue);
        return 0;
      }

  arrValue.forEach((item, index) => {
      //console.log(`Index ${index}: ${item}`);
      total += item;
    });
    
  pOutValue = total;

  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function getArrayValue(arrIndex, arrValue) {
  let pOutValue = "";
  
  // Check if arrValue is actually an array
  if (!Array.isArray(arrValue)) {
        console.error("Expected an array but got:", arrValue);
        return 0;
      }

  arrValue.forEach((item, index) => {
      //console.log(`Index ${index}: ${item}`);
      if (arrIndex == index)
      {
        pOutValue = item;
      }
    });
  
  return pOutValue;
  }

</script>

<script type = "text/javascript">
  
  function getJobType(jobType) {
  let pOutValue = 0;
  
  switch (jobType)
  {
    case "INSTALLATION":
    pOutValue = 1;
    break;
    case "REPROGRAMMING":
    pOutValue = 3;
    break;
    case "PULL-OUT":
    pOutValue = 4;
    break;
    case "SERVICING":
    pOutValue = 6;
    break;
    case "REPLACEMENT":
    pOutValue = 7;
    break;    
    default:
    pOutValue = 0;
    break;
  }
  
  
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

        //console.log("Current Month Date Range:");
        //console.log("Start Date: " + startDateStr);
        //console.log("End Date: " + endDateStr);

        return startDateStr + "|" + endDateStr;

    }

    function getFormmattedCurrentMonthDateRangeByMonth(pMonth) {
        var dateRange = getCurrentMonthDateRangeByMonth(pMonth);
        var startDateStr = formatDate(dateRange.startDate);
        var endDateStr = formatDate(dateRange.endDate);

        //console.log("Current Month Date Range:");
        //console.log("Start Date: " + startDateStr);
        //console.log("End Date: " + endDateStr);

        return startDateStr + "|" + endDateStr;

    }

</script>

<script type = "text/javascript">
  
  function getCategory(index) {
  let pOutValue = "";
  
  switch (index)
  {
      case 0:
        pOutValue = "IMPORT";
      break;
      case 1:
        pOutValue = "PENDING";
      break;
      case 2:
        pOutValue = "PROCESSING";
      break;
      case 3:
        pOutValue = "COMPLETED";
      break;
      case 4: // NEGATIVE
        pOutValue = "COMPLETED";
      break;
      default:
        pOutValue = "[NOT SPECIFIED]";
      break;
  }
  
  return pOutValue;
  }

  function getSubCategory(index) {
  let pOutValue = "";
  
  switch (index)
  {
      case 0:
        pOutValue = "IMPORT";
      break;
      case 1:
        pOutValue = "TERMINAL PREPARATION";
      break;
      case 2:
        pOutValue = "DISPATCH";
      break;
      case 3:
        pOutValue = "COMPLETED";
      break;
      case 4:
        pOutValue = "NEGATIVE";
      break;
      default:
        pOutValue = "[NOT SPECIFIED]";
      break;
  }
  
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
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
    }    
  }

</script>

<!-- for graphics -->
<script>
  const pClientID = 21;
  const toggleChartBtn = document.getElementById('toggleChartBtn');
  const chartSection = document.getElementById('chartSection');

  const toggleResultBtn = document.getElementById('toggleResultBtn');
  const resultSection = document.getElementById('resultSection');

  const toggleRequestBtn = document.getElementById('toggleRequestBtn');
  const requestSection = document.getElementById('requestSection');

  // Use separate visibility states
  let isChartVisible = true;
  let isResultVisible = false;
  let isRequestVisible = false;

  chartSection.style.display = isChartVisible ? 'block' : 'none';
  resultSection.style.display = isResultVisible ? 'block' : 'none';
  requestSection.style.display = isRequestVisible ? 'block' : 'none';

  toggleChartBtn.textContent = isChartVisible ? '−' : '+';
  toggleResultBtn.textContent = isResultVisible ? '−' : '+';
  toggleRequestBtn.textContent = isRequestVisible ? '−' : '+';


  toggleChartBtn.addEventListener('click', () => {
    isChartVisible = !isChartVisible;
    chartSection.style.display = isChartVisible ? 'block' : 'none';
    toggleChartBtn.textContent = isChartVisible ? '−' : '+';
  });

  toggleResultBtn.addEventListener('click', () => {
    isResultVisible = !isResultVisible;
    resultSection.style.display = isResultVisible ? 'block' : 'none';
    toggleResultBtn.textContent = isResultVisible ? '−' : '+';
  });

  toggleRequestBtn.addEventListener('click', () => {
    isRequestVisible = !isRequestVisible;
    requestSection.style.display = isRequestVisible ? 'block' : 'none';
    toggleRequestBtn.textContent = isRequestVisible ? '−' : '+';
  });

  const monthData = {
    Jan: [1, 1],
    Feb: [1, 1],
    Mar: [1, 1],
    Apr: [1, 1],
    May: [1, 1],
    Jun: [1, 1],
    Jul: [1, 1],
    Aug: [1, 1],
    Sep: [1, 1],
    Oct: [1, 1],
    Nov: [1, 1],
    Dec: [1, 1],
    Total: [1, 1]
  };

  const resultData = {
    Jan: [1, 1],
    Feb: [1, 1],
    Mar: [1, 1],
    Apr: [1, 1],
    May: [1, 1],
    Jun: [1, 1],
    Jul: [1, 1],
    Aug: [1, 1],
    Sep: [1, 1],
    Oct: [1, 1],
    Nov: [1, 1],
    Dec: [1, 1],
    Total: [1, 1]
  };

  const requestData = {
    Jan: [1, 1, 1, 1, 1],
    Feb: [1, 1, 1, 1, 1],
    Mar: [1, 1, 1, 1, 1],
    Apr: [1, 1, 1, 1, 1],
    May: [1, 1, 1, 1, 1],
    Jun: [1, 1, 1, 1, 1],
    Jul: [1, 1, 1, 1, 1],
    Aug: [1, 1, 1, 1, 1],
    Sep: [1, 1, 1, 1, 1],
    Oct: [1, 1, 1, 1, 1],
    Nov: [1, 1, 1, 1, 1],
    Dec: [1, 1, 1, 1, 1],
    Total: [1, 1, 1, 1, 1]
  };

  const colors = ['#007BFF', '#FF9800'];           // AUTO / MANUAL
  const resultColors = ['#00cc44', '#ff3300'];     // SUCCESS / NEGATIVE
  const requestColors = ['#007bff', '#28a745', '#fd7e14', '#6f42c1', '#dc3545'];     // New Installation / Additional POS / Exhibit POS / POS Swapping / Reprogramming
  const charts = {};                               // For monthData
  const resultCharts = {};                         // For resultData
  const requestCharts = {};                         // For requestData

  function createCharts(data) {
  console.log("--createCharts--");

  let grandTotal = 0; // 👈 Accumulator for Grand Total

  for (const [key, values] of Object.entries(data)) {
    const canvas = document.getElementById(`chart-${key}`);
    if (!canvas) {
      console.warn(`Canvas not found: chart-${key}`);
      continue;
    }

    const ctx = canvas.getContext('2d');
    const isEmpty = values[0] === 0 && values[1] === 0;

    const chartData = isEmpty ? [1] : values;
    const chartLabels = isEmpty ? ['No Data'] : ['AUTO', 'MANUAL'];
    const chartColors = isEmpty ? ['#cccccc'] : colors;

    // 👉 Calculate total
    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total; // 👈 Add to grand total

    // 👉 Display total below chart
    const totalElementId = `total-${key}`;
    let totalElement = document.getElementById(totalElementId);
    if (!totalElement) {
      totalElement = document.createElement("div");
      totalElement.id = totalElementId;
      totalElement.className = "chart-total-label";
      canvas.insertAdjacentElement("afterend", totalElement);
    }
    
    totalElement.innerHTML = `
      <div class="total-row">
        <span>Total</span>
        <span>${total}</span>
      </div>
    `;

    if (charts[key]) {
      charts[key].data.labels = chartLabels;
      charts[key].data.datasets[0].data = chartData;
      charts[key].data.datasets[0].backgroundColor = chartColors;
      charts[key].update();
    } else {
      charts[key] = new Chart(ctx, {
        type: 'pie',
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            datalabels: {
              color: '#fff',
              font: { weight: 'bold', size: 18, family: 'Poppins' },
              formatter: (value, context) => isEmpty ? '' : value
            }
          }
        },
        plugins: [ChartDataLabels]
      });
    }
  }

  // 👉 Update Grand Total display
  const grandTotalElement = document.getElementById("grandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

}

function createResultCharts(data) {
  console.log("--createResultCharts--");

  let grandTotal = 0; // 👈 Accumulator for Grand Total

  for (const [key, values] of Object.entries(data)) {
    const canvas = document.getElementById(`result-${key}`);
    if (!canvas) {
      console.warn(`Canvas not found: result-${key}`);
      continue;
    }

    const ctx = canvas.getContext('2d');
    const isEmpty = values[0] === 0 && values[1] === 0;

    const chartData = isEmpty ? [1] : values;
    const chartLabels = isEmpty ? ['No Data'] : ['SUCCESS', 'NEGATIVE'];
    const chartColors = isEmpty ? ['#cccccc'] : resultColors;

    // 👉 Calculate total
    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total;

    // 👉 Display total below chart
    const totalElementId = `result-total-${key}`;
    let totalElement = document.getElementById(totalElementId);
    if (!totalElement) {
      totalElement = document.createElement("div");
      totalElement.id = totalElementId;
      totalElement.className = "result-total-label";
      canvas.insertAdjacentElement("afterend", totalElement);
    }
    
    totalElement.innerHTML = `
      <div class="result-total-row">
        <span>Total</span>
        <span>${total}</span>
      </div>
    `;

    if (resultCharts[key]) {
      resultCharts[key].data.labels = chartLabels;
      resultCharts[key].data.datasets[0].data = chartData;
      resultCharts[key].data.datasets[0].backgroundColor = chartColors;
      resultCharts[key].update();
    } else {
      resultCharts[key] = new Chart(ctx, {
        type: 'pie',
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            datalabels: {
              color: '#fff',
              font: { weight: 'bold', size: 18, family: 'Poppins' },
              formatter: (value, context) => isEmpty ? '' : value
            }
          }
        },
        plugins: [ChartDataLabels]
      });
    }
  }

  // 👉 Update Grand Total display
  const grandTotalElement = document.getElementById("resultgrandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

}

function createRequestCharts(data) {
  console.log("--createRequestCharts--");

  let grandTotal = 0; // 👈 Accumulator for Grand Total

  for (const [key, values] of Object.entries(data)) {
    const canvas = document.getElementById(`request-${key}`);
    if (!canvas) {
      console.warn(`Canvas not found: request-${key}`);
      continue;
    }

    const ctx = canvas.getContext('2d');
    const isEmpty = values[0] === 0 && values[1] === 0 && values[2] === 0 && values[3] === 0 && values[4] === 0;

    const chartData = isEmpty ? [1] : values;
    const chartLabels = isEmpty ? ['No Data'] : ['NEW INSTALLATION', 'ADDITIONAL POS', 'EXHIBIT POS', 'POS SWAPPING', 'REPROGRAMMING'];
    const chartColors = isEmpty ? ['#cccccc'] : requestColors;

    // 👉 Calculate total
    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total;

    // 👉 Display total below chart
    const totalElementId = `request-total-${key}`;
    let totalElement = document.getElementById(totalElementId);
    if (!totalElement) {
      totalElement = document.createElement("div");
      totalElement.id = totalElementId;
      totalElement.className = "request-total-label";
      canvas.insertAdjacentElement("afterend", totalElement);
    }
    
    totalElement.innerHTML = `
      <div class="request-total-row">
        <span>Total</span>
        <span>${total}</span>
      </div>
    `;

    if (requestCharts[key]) {
      requestCharts[key].data.labels = chartLabels;
      requestCharts[key].data.datasets[0].data = chartData;
      requestCharts[key].data.datasets[0].backgroundColor = chartColors;
      requestCharts[key].update();
    } else {
      requestCharts[key] = new Chart(ctx, {
        type: 'pie',
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            datalabels: {
              color: '#fff',
              font: { weight: 'bold', size: 18, family: 'Poppins' },
              formatter: (value, context) => isEmpty ? '' : value
            }
          }
        },
        plugins: [ChartDataLabels]
      });
    }
  }

  // 👉 Update Grand Total display
  const grandTotalElement = document.getElementById("requestgrandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

}

  // Load charts after DOM is ready
  document.addEventListener("DOMContentLoaded", () => {
    console.log('Creating month charts...');
    createCharts(monthData);

    console.log('Creating result charts...');
    createResultCharts(resultData);

    console.log('Creating request charts...');
    createRequestCharts(requestData);
  });

  // Filters
  document.getElementById('yearSelect').addEventListener('change', (e) => {
    console.log('Year selected:', e.target.value);
  });

  document.getElementById('regionSelect').addEventListener('change', (e) => {
    console.log('Region selected:', e.target.value);
  });

  // --------------------------------------------------------------------
  // Process Type Breakdown (button search clicked)
  // --------------------------------------------------------------------
  document.getElementById('searchBtn').addEventListener('click', async () => {
  const year = document.getElementById('yearSelect').value;
  const region = document.getElementById('regionSelect').value;
  console.log('[Process Type Breakdown]->Search clicked with:', { year, region });

  
  try {
    const pSearchValue = `${pClientID}|${year}|${region}`;
    const data = await fetchData(1, "View", "Process Type Breakdown", pSearchValue);
    console.log("Fetched data:", data);

    // Convert data to chart format and render
    const monthData = convertToMonthData(data);
    createCharts(monthData);
  } catch (error) {
    console.error("Error during fetch or chart update:", error);
  }
});

// --------------------------------------------------------------------
// Service Result Breakdown (button search clicked)
// --------------------------------------------------------------------
document.getElementById('searchResultBtn').addEventListener('click', async () => {
  const year = document.getElementById('yearResultSelect').value;
  const region = document.getElementById('regionResultSelect').value;
  const jobtypedescription = document.getElementById('jobtypeResultSelect').value;
  console.log('[Service Result Breakdown]->Search clicked with:', { year, region, jobtypedescription });

  
  try {
    const pSearchValue = `${pClientID}|${year}|${region}|${jobtypedescription}`;
    const data = await fetchData(1, "View", "Service Result Breakdown", pSearchValue);
    console.log("Fetched data:", data);

    // Convert data to chart format and render
    const monthData = convertToResultData(data);
    createResultCharts(monthData);
  } catch (error) {
    console.error("Error during fetch or chart update:", error);
  }
});

// --------------------------------------------------------------------
// Request Type Breakdown (button search clicked)
// --------------------------------------------------------------------
document.getElementById('searchRequestBtn').addEventListener('click', async () => {
  const year = document.getElementById('yearRequestSelect').value;
  const region = document.getElementById('regionRequestSelect').value;
  const requesttype = document.getElementById('requesttypeRequestSelect').value;
  console.log('[Request Type Breakdown]->Search clicked with:', { year, region, requesttype });

  
  try {
    const pSearchValue = `${pClientID}|${year}|${region}|${requesttype}`;
    const data = await fetchData(1, "View", "Request Type Breakdown", pSearchValue);
    console.log("Fetched data:", data);

    // Convert data to chart format and render
    const monthData = convertToRequestData(data);
    createRequestCharts(monthData);
  } catch (error) {
    console.error("Error during fetch or chart update:", error);
  }
});

</script>

<script>
  function fetchData(pDataIndex, pStatementType, pSearchBy, pSearchValue) {
    console.log("-- fetchData called --");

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
  function convertToMonthData(apiData) {
  // Prepare month names and initialize the final structure
  const months = ["January", "February", "March", "April", "May", "June", 
                  "July", "August", "September", "October", "November", "December"];

  const shortMonths = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                       "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

  const monthData = {};

  // Initialize monthData with [0, 0]
  shortMonths.forEach((m) => {
    monthData[m] = [0, 0]; // [AUTO, MANUAL]
  });

  // Fill data from API
  apiData.forEach(entry => {
    const info = JSON.parse(entry.detail_info);
    const typeIndex = info.ProcessType === "AUTO" ? 0 : 1;

    months.forEach((month, i) => {
      if (info[month] !== undefined) {
        const shortMonth = shortMonths[i];
        monthData[shortMonth][typeIndex] = info[month];
      }
    });
  });

  return monthData;
}
</script>

<script>
  function convertToResultData(apiData) {
  // Prepare month names and initialize the final structure
  const months = ["January", "February", "March", "April", "May", "June", 
                  "July", "August", "September", "October", "November", "December"];

  const shortMonths = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                       "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

  const monthData = {};

  // Initialize monthData with [0, 0]
  shortMonths.forEach((m) => {
    monthData[m] = [0, 0]; // [SUCESS, NEGATIVE]
  });

  // Fill data from API
  apiData.forEach(entry => {
    const info = JSON.parse(entry.detail_info);
    const typeIndex = info.ActionMade === "SUCCESS" ? 0 : 1;

    months.forEach((month, i) => {
      if (info[month] !== undefined) {
        const shortMonth = shortMonths[i];
        monthData[shortMonth][typeIndex] = info[month];
      }
    });
  });

  return monthData;
}
</script>

<script>
  function convertToRequestData(apiData) {
  // Prepare month names and initialize the final structure
  const months = ["January", "February", "March", "April", "May", "June", 
                  "July", "August", "September", "October", "November", "December"];

  const shortMonths = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                       "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

  const monthData = {};

  // Initialize monthData with [0, 0]
  shortMonths.forEach((m) => {
    monthData[m] = [0, 0, 0, 0, 0];
  });

  // Fill data from API
  apiData.forEach(entry => {
    const info = JSON.parse(entry.detail_info);
    const typeIndex = info.TypeID;

    months.forEach((month, i) => {
      if (info[month] !== undefined) {
        const shortMonth = shortMonths[i];
        monthData[shortMonth][typeIndex] = info[month];
      }
    });
  });

  return monthData;
}
</script>
<!-- for graphics -->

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