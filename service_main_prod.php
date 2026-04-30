<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Castles - MIS System</title>
  <link rel="canonical" href="https://getbootstrap.com/docs/5.0/components/modal/">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
      padding: 12px 20px;
      border-radius: 6px;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
      text-align: var(--highlight-text-align, left);
      background-color: #e3f2fd; /* Teal background (you can change to e.g., #1565C0 blue) */
      color: #0d47a1; /* White text */
      font-size: 20px; /* Adjust size as needed */
      font-weight: bold;
      transition: background-color 0.3s ease;

      display: flex;
      justify-content: center;
      align-items: center;

      margin-top: 10px;
      margin-bottom: 10px;
  }

  .btn {
        margin-top: 10px; /* Adjust spacing between the button and the table */
        padding: 10px 15px;
        font-size: 30px; /* Set font size */
        background-color: #007bff;
        color: white;
        border: 2px solid #0056b3; /* Add a border */
        border-radius: 5px;
        cursor: pointer;
    }
    .btn:hover {
      background-color: #0056b3;
      color: #ffffff; /* Keep text visible */
    }

    #header_content {
    display: none;
  }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transform: scale(0.6); /* Scales down to 60% */
    transform-origin: top left; /* Ensures scaling starts from the top-left corner */
    width: 166.67%; /* Compensates for the scale-down */
    
  }

</style>

<!-- Style for cardView -->
<style>
    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .table-responsive .dashboard .card {
      border-radius: 16px;
      padding: 24px 16px 16px 16px;
      margin-bottom: 16px; /* Adds space below each card */
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 4px 8px rgb(0 0 0 / 0.1);
  }
  
    .card:hover {
      transform: translateY(-5px);
    }

    /* Summary */
    .card.TInstalled { background-color: #28a745; }
    .card.TForCreation { background-color: #F44336; }
    .card.TPendingHD { background-color: #ff8533; }
    .card.TGPendingHD { background-color: #5353c6; }
    .card.TResolvedHD { background-color: #0099ff; }
    .card.TGResolvedHD { background-color: #00b33c; }
    .card.THoldService { background-color: #e67e22; }
    .card.TCancelService { background-color: #e74c3c; }
    .card.TPendingFSR { background-color: #0066ff; }
   
    /* Service summary */
    .card.installation { background-color: #007bff; }
    .card.reprogramming { background-color: #e67e22; }
    .card.servicing { background-color: #77773c; }
    .card.replacement { background-color: #9b59b6; }
    .card.pullout { background-color: #e74c3c; }

    /* Job Order Summary Overview, Count */
    .card .sum-count {
      font-size: 4.0rem; /* approx 40px */
      font-weight: bold;
      color: #ffffff;
    }

    .card .sum-count-type {
      font-size: 2.0rem; /* approx 19px */
      margin-top: 0.5rem;
      font-weight: bold;
      color: #e6e6e6;
    }
    
    .card .count {
      font-size: 3.5rem; /* approx 40px */
      font-weight: bold;
      color: #ffffff;
    }

    .card .job-type {
      font-size: 1.6rem; /* approx 19px */
      margin-top: 0.5rem;
      font-weight: bold;
      color: #e6e6e6;
    }

    .region {
      display: flex;
      flex-wrap: wrap;
      gap: 8px; /* space between badges */
      justify-content: center; /* center horizontally */
    }

    .region-tag {
      background-color: rgba(255, 255, 0, 0.15);
      color: #ffffcc;
      font-weight: bold;
      font-size: 1.2rem;
      padding: 6px 12px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(255, 255, 0, 0.3);
      user-select: none;
      white-space: nowrap; /* prevent line breaks inside */
    }

  </style>

  <!-- Custom styles for checkbox (year)-->
  <style>
    .highlight-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
    }

    .year-heading {
      color: black;
      font-size: 32px;
      margin: 0;
    }

    .year-controls {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .year-label {
      font-size: 32px;
      padding: 5px 10px;
    }

    .year-label input[type="checkbox"] {
      width: 32px;
      height: 32px;
      margin-right: 5px;
      vertical-align: middle;
    }

    .apply-button {
      font-size: 24px;
      padding: 8px 24px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .apply-button:hover {
      background-color: #0056b3;
    }
    
  </style>

<style>
#exportModal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}
#exportModalContent {
  background-color: white;
  padding: 30px 50px;
  border-radius: 8px;
  font-size: 18px;
  font-weight: bold;
  text-align: center;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>

  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="goToLogIn();
              //hideHeader();
              //loadInstalledCount();
              //loadMainCount();
              loadSummaryCount();
              loadHelpDeskSummaryCount();
              loadGeneralCount();
              loadDailyCount();
              loadMonthlyCount();
              loadYearlyCount();
              //loadRegionCount();
              //loadPendingRegionCount();
              loadTATSummaryCount();
              loadActiveTerminalCount();   
              //loadTerminalSummaryInventory();
              //loadSIMSummaryInventory();                                                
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
                                  <div style="padding-top:20px;">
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
                  
                  <div class="card-body">  
                        <!--
                        <div class="table-responsive">  
                          <div class="highlight-row">
                          <tr><td><h2 class="h2 mb-1">
                          <i class="fa-solid fa-filter fa-2x"></i>
                            FILTER FISCAL YEAR
                          </h2></td></tr> 
                            <div class="year-controls">
                              <label class="year-label"><input type="checkbox" name="year[]" value="2022" checked> 2022</label>
                              <label class="year-label"><input type="checkbox" name="year[]" value="2023" checked> 2023</label>
                              <label class="year-label"><input type="checkbox" name="year[]" value="2024" checked> 2024</label>
                              <label class="year-label"><input type="checkbox" name="year[]" value="2025" checked> 2025</label>
                              <label class="year-label"><input type="checkbox" name="year[]" value="2026"> 2026</label>                             
                              <button class="apply-button">Apply</button>
                            </div>
                          </div>                                        	
                        </div>
                        -->

                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-clipboard-list fa-2x"></i>
                              JOB ORDER SUMMARY OVERVIEW
                            </h3></td></tr>    
                          </div>                  	
                          <div class="dashboard" id="mainsummary"></div>       
                        </div>

                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-headset fa-2x"></i>
                              HELPDESK SUMMARY OVERVIEW
                            </h3></td></tr>    
                          </div>                  	
                          <div class="dashboard" id="helpdesksummary"></div>       
                        </div>

                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-tools fa-2x"></i>
                              SERVICE SUMMARY OVERVIEW
                            </h3></td></tr>    
                          </div>                  	
                          <div class="dashboard" id="servicesummary"></div>       
                        </div>
                      
                        <div class="table-responsive">     
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-calendar fa-2x"></i>
                              THIS DAY
                            </h3></td></tr>    
                          </div>                                   
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                            <tbody id = "dailycount">                            
                            </tbody>
                          </table>
                        </div>

                        <div class="table-responsive">   
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-calendar fa-2x"></i>
                              THIS MONTH
                            </h3></td></tr>    
                          </div>                    	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                            <tbody id = "monthlycount">
                            </tbody>
                          </table>
                        </div>

                        <div class="table-responsive">   
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-calendar fa-2x"></i>
                              THIS YEAR
                            </h3></td></tr>    
                          </div>                    	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                            <tbody id = "yearlycount">
                            </tbody>
                          </table>
                        </div>

                        <!--
                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-check-circle fa-2x"></i>
                              REGION/COMPLETED
                            </h3></td></tr>    
                          </div>                     	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "regioncount">
                    	      </tbody>
                          </table>
                        </div>
                        -->

                        <!-- 
                        <div class="table-responsive">   
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1" style="color: red;">PENDING</h3></td></tr>    
                          </div>                 	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "pendingcount">
                    	      </tbody>
                          </table>
                        </div>
                        -->
                        
                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-stopwatch fa-2x"></i>
                              TURN-AROUND-TIME SUMMARY
                            </h3></td></tr>    
                          </div>                  	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "tatsummarycount">
                    	      </tbody>
                          </table>
                        </div>

                        <!-- 
                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1" style="color: black;">ACTIVE POS TERMINAL</h3></td></tr>    
                          </div>                  	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "activeterminalcount">
                    	      </tbody>
                          </table>
                        </div>
                        -->

                        <!--
                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-credit-card fa-2x"></i>
                              TERMINAL INVENTORY OVERVIEW
                            </h3></td></tr>    
                          </div>                  	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "terminalsummaryinventory">
                    	      </tbody>
                          </table>
                        </div>
                        -->

                        <!--
                        <div class="table-responsive">  
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr><td><h3 class="h3 mb-1">
                            <i class="fa-solid fa-sim-card fa-2x"></i>
                              SIM INVENTORY OVERVIEW
                            </h3></td></tr>    
                          </div>                  	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                          <tbody id = "simsummaryinventory">
                    	      </tbody>
                          </table>
                        </div>
                        -->

                   </div>

                  <!--
                  <div class="card-body">
                        <div class="table-responsive">
                    	    <tr><td><h3 class="h3 mb-1 text-blue-100">[ DAILY ]</h3></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "dailycount">
                            </tbody>
                          </table>
                        </div>
                  </div>

                  
                  <div class="card-body">
                        <div class="table-responsive">
                    	    <tr><td><h3 class="h3 mb-1 text-blue-100">[ MONTHLY ] </h3></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "monthlycount">
                            </tbody>
                          </table>
                        </div>
                  </div>

                  <div class="card-body">
                        <div class="table-responsive">
                    	    <tr><td><h3 class="h3 mb-1 text-blue-100">[ REGION ] </h3></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	      <tbody id = "regioncount">
                    	      </tbody>
                          </table>
                        </div>
                  </div>
                   -->
                  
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

      // Function to return refresh rate in milliseconds
      function getRefreshRate() 
      {      
          let refreshRateInSeconds = 360; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }

      function loadInstalledCount()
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
        var sSearchBy = "Total Terminal Installed";
        var sSearchValue = getClientID("");
        var jsonData;
        var counter;

        var header;
        var value;
        var arrData = [];

        var fontcolor;
        var backcolor;
        var button;
        var colcount;

        var total;
        var fontsize;
        var link;
        var jobtype;

        var totalinstallation;
        var totalpullout;
        var nettotal;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadMainCount,url="+url);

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
                
                // Main header              
                //html += "<tr>";
                //jobtype = "ACTIVE POS TERMINAL TOTAL INSTALLED";
                //fontcolor = "#000000";   
                //fontsize = "<h1 style=" + "\"" + " font-size: 32px;" + "\"" + ">" + jobtype + "</h1>";
                //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>";                       
                //html += "</tr>";
                
                // net total
                totalinstallation=0;
                totalpullout=0;
                nettotal=0;

                // Sub header
                header = "";
                value = "";
                counter = 0;  
                total = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 32px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  arrData[counter] = detailInfoObject;
                  nettotal = detailInfoObject.TCount;
            
                  counter++;
                });

                // Total
                fontcolor = "#000000";
                backcolor = "#ffffff";
                button = "<button class=" + "\"" + "btn" + "\"" + " style=\"margin-top: 10px; border: 0px solid #ffffff; padding: 10px 15px; width: auto; font-size: 26px; color: #ffffff;text-decoration: underline;\" onclick=\"alert('Opps...its under development.');\"></button>";
                fontsize = "<h1 style=" + "\"" + " font-size: 120px;" + "\"" + ">" + nettotal + "</h1>";
                
                // uncomment to display count
                html += "<td id=\"" + "header" + i + "\" align=\"center\" style=\"background-color: "+backcolor+";\">" + 
                        "<b>" + 
                        "<font color=\"" + fontcolor + "\">" + 
                        "<strong>" + fontsize + "</strong>" + 
                        "</font>" + 
                        "</b>" + 
                        button +
                        "</td>";
                
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("installedcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadInstalledCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      function loadMainCount()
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
        var sSearchBy = "General Service Summary";
        var sSearchValue = "";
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

        var totalinstallation;
        var totalpullout;
        var nettotal;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadMainCount,url="+url);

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
                fontcolor = "#cc2900";
                
                // Main header              
                html += "<tr>";
                for (i = 0; i < 3; i++)
                {
                  switch (i)
                    {
                        case 0:
                          jobtype = "INSTALLATION";
                          fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;                         
                        case 1:
                          jobtype = "PULL-OUT";
                          fontcolor = getServiceTypeForeColor(jobtype);                          
                        break;
                        case 2:
                          jobtype = "NET INSTALLATION"; 
                          fontcolor = getServiceTypeForeColor(jobtype);                                                   
                        break;
                    }

                    fontcolor = "#000000";
                    fontsize = "<h1 style=" + "\"" + " font-size: 32px;" + "\"" + ">" + jobtype + "</h1>";

                    html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                      
                }
                
                html += "</tr>";
                
                // net total
                totalinstallation=0;
                totalpullout=0;
                nettotal=0;

                // Sub header
                header = "";
                value = "";
                counter = 0;  
                total = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 32px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  arrData[counter] = detailInfoObject;

                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;                  
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullOut = detailInfoObject.TPullOut;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  
                  // Accessing properties from the parsed "detail_info" object
                  //console.log("Accessing properties from the parsed object");
                  //console.log("loadGeneralCount()");
                  //console.log("JobType:", pJobType);
                  //console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pTInstallation:", pTInstallation);
                  //console.log("pTReprogramming:", pTReprogramming);
                  //console.log("pTPullOut:", pTPullOut);
                  //console.log("pTServicing:", pTServicing);
                  //console.log("pTReplacement:", pTReplacement);
                  //console.log("---------------------");
                  
                  counter++;
                });

                //console.log("arrData=", arrData);

                // posted data with value
                counter = 0;
                arrData.forEach((item, index) => {
                switch (index)
                {
                    case 0:                      
                      value = `${item.TInstallation}`;
                      totalinstallation = value;
                    break;
                    case 1:
                      value = 0;
                    break;
                    case 2:
                      value = 0;
                    break;
                    case 3:
                      value = 0;
                    break;
                    case 4:
                      value = `${item.TPullOut}`;
                      totalpullout = value;
                    break;
                }

                total+=Number(value);
                fontcolor = "#8000ff";

                fontsize = "<h1 style=" + "\"" + " font-size: 52px;" + "\"" + ">" + (value == 0 ? "" : value)  + "</h1>";
                
                if (value > 0)
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>"; 
                
              }
            );

                nettotal = totalinstallation - totalpullout;

                // Total
                fontcolor = "#000000";
                fontsize = "<h1 style=" + "\"" + " font-size: 52px;" + "\"" + ">" + nettotal + "</h1>";
                
                // uncomment to display count
                html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("maincount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadMainCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      async function loadGeneralCount()
      {
        try {
          //const pSearchValue = `${pClientID}|${year}|${region}`;
          const pSearchValue = "21";
          const response = await fetchData("View", "General Service Summary", pSearchValue);
          console.log("Fetched data:", response);
          
          renderGeneralCount(response);

        } catch (error) {
          console.error("Error during fetch or chart update:", error);
        }
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadGeneralCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      async function loadSummaryCount()
      {
        try {
          //const pSearchValue = `${pClientID}|${year}|${region}`;
          const pSearchValue = "21";
          const response = await fetchData("View", "Dashboard-Summary", pSearchValue);
          console.log("Fetched data:", response);

          renderSummaryCount(response);

        } catch (error) {
          console.error("Error during fetch or chart update:", error);
        }
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadSummaryCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      async function loadHelpDeskSummaryCount()
      {
        try {
          //const pSearchValue = `${pClientID}|${year}|${region}`;
          const pSearchValue = "21";
          const response = await fetchData("View", "Dashboard-HelpDesk-Summary", pSearchValue);
          console.log("Fetched data:", response);

          renderHelpDeskSummaryCount(response);

        } catch (error) {
          console.error("Error during fetch or chart update:", error);
        }
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadHelpDeskSummaryCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      async function loadTerminalSummaryInventory()
      {
        try {
          //const pSearchValue = `${pClientID}|${year}|${region}`;
          const pSearchValue = "21";
          const response = await fetchData("View", "Dashboard Terminal Summary Inventory", pSearchValue);
          console.log("Fetched data:", response);

          renderTerminalSummaryInventory(response);

        } catch (error) {
          console.error("Error during fetch:", error);
        }
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadTerminalSummaryInventory, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      async function loadSIMSummaryInventory()
      {
        try {
          //const pSearchValue = `${pClientID}|${year}|${region}`;
          const pSearchValue = "21";
          const response = await fetchData("View", "Dashboard SIM Summary Inventory", pSearchValue);
          console.log("Fetched data:", response);

          renderSIMSummaryInventory(response);

        } catch (error) {
          console.error("Error during fetch:", error);
        }
      }

      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadSIMSummaryInventory, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      function loadDailyCount()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var row;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Service Summary";
        var sSearchValue = getFormattedDate() + "|" + getFormattedDate();
        //var sSearchValue = "2024-06-10" + "|" + "2024-06-10";
        var jsonData;
        var counter;
        var header;
        var fontcolor;

        var pHeader;
        var pHeaderValue;

        var pSubHeader;
        var pSubHeaderFontColor;
        var pSubHeaderValue;

        var arrIndex =  [];
        var arrJobType =  [];
        var arrServiceJobTypeDescription =  [];
        var arrCompleted = [];
        var arrPending = [];
        var arrDispatch = [];
        var arrNegative = [];
        var arrImport = [];

        var subtotal;
        var total;

        var fontsize;
        var link;
        var service_result;
        
        // Initialize the matrix (5 rows, columns will be added dynamically)
        var matrix = [[], [], [], [], [], [], []];
        var index = 0;
        var fntsize;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadDailyCount,url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        xhttp.onload = function()
        {
              jsonData = JSON.parse(xhttp.responseText);

              console.log("loadDailyCount: Full API response:", jsonData); // <-- log full API response

              if (this.readyState == 4 && this.status == 200)
              {
                console.log("--loadDailyCount--");
                console.log("Data array length:", jsonData.data.length);
                console.log("First data element:", jsonData.data[0]);
                console.log("Stringified response JSON:", JSON.stringify(jsonData, null, 2));

                 jsonData = JSON.parse(xhttp.responseText);
                 //console.log("data="+xhttp.responseText);
                 
                // Accessing the "data" array
                var dataArray = jsonData.data;
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 i = 0;
                 subtotal = 0;
                 total = 0;
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pCompleted = detailInfoObject.Completed;
                  var pPending = detailInfoObject.Pending;
                  var pDispatch = detailInfoObject.Dispatch;
                  var pNegative = detailInfoObject.Negative;
                  var pImport = detailInfoObject.Import;
                  
                  arrIndex[i] =  i;
                  arrJobType[i] =  pJobType;
                  arrServiceJobTypeDescription[i] =  pServiceJobTypeDescription;
                  arrCompleted[i] =  pCompleted;
                  arrPending[i] =  pPending;
                  arrDispatch[i] =  pDispatch;
                  arrNegative[i] =  pNegative;
                  arrImport[i] =  pImport;
                  
                  matrix[0][i] = pServiceJobTypeDescription;
                  matrix[1][i] = pCompleted;
                  matrix[2][i] = pPending;
                  matrix[3][i] = pDispatch;
                  matrix[4][i] = pNegative;
                  matrix[5][i] = pImport;

                  i++;
                  // Accessing properties from the parsed "detail_info" object
                  //console.log('Accessing properties from the parsed "detail_info" object');
                  //console.log("pServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pCompleted:", pCompleted);
                  //console.log("pPending:", pPending);
                  //console.log("pDispatch:", pDispatch);
                  //console.log("pNegative:", pNegative);
                  //console.log("-----------------------------------"); 
                 
                }
              );
                
                html += "<table>";
                html += "<thead>";
             
                // Main header value
                total = 0;
                html += "<tr>";
                for (i = 0; i < 6; i++)
                {
                   fontcolor = "#000000";
                    switch (i)
                    {
                      case 0:                        
                        pHeaderValue = "-";
                        break;
                      case 1: 
                        pHeaderValue = "-";
                        break;
                      case 2: 
                        pHeaderValue = "-";
                        break;
                      case 3: 
                        pHeaderValue = "-";
                        break;
                      case 4: 
                        pHeaderValue = "-";
                        break;
                      case 5: 
                        pHeaderValue = "-";
                        fontcolor = "#6600cc";
                      break;
                    }
                    
                    if (i > 5)
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    else
                      html +="";
                      //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    
                }
                html += "</tr>";

                // Output the arrays and matrix to verify
                //console.log('Output the arrays and matrix to verify');
                //console.log('arrIndex:', arrIndex);
                //console.log('arrJobType:', arrJobType);
                //console.log('arrServiceJobTypeDescription:', arrServiceJobTypeDescription);
                //console.log('arrCompleted:', arrCompleted);
                //console.log('arrPending:', arrPending);
                //console.log('arrDispatch:', arrDispatch);
                //console.log('arrNegative:', arrNegative);

                /*
                console.log('Matrix:');
                for (let i = 0; i < matrix.length; i++) {
                    console.log("matrix[i]",matrix[i]);
                }
                console.log("matrix[1][3]",matrix[1][3]);
                console.log("getFormmattedCurrentMonthDateRange=", getFormmattedCurrentMonthDateRange());
                */

                /*
                console.log('Array console log:');
                for (i = 0; i < arrImport.length; i++) {
                    console.log("i=",i,",arrImport[i]",arrImport[i]);
                }
                */                

                html += "<tr>";                 
                for (x = 0; x < 5; x++)
                {   
                    pSubHeader = "";
                    pSubHeaderValue = "0";
                    switch (x)
                    {
                      case 0:
                      pSubHeader = "Import";
                      pSubHeaderFontColor = "#007bff";
                      subtotal = getSubTotal(arrImport);
                      break;
                      case 1:
                      pSubHeader = "Terminal Prep";
                      pSubHeaderFontColor = "#fd7e14";
                      subtotal = getSubTotal(arrPending);                      
                      break;
                      case 2:
                      pSubHeader = "Dispatch";
                      pSubHeaderFontColor = "#6f42c1";
                      subtotal = getSubTotal(arrDispatch);                      
                      break;
                      case 3:
                      pSubHeader = "Completed";
                      pSubHeaderFontColor = "#28a745";     
                      subtotal = getSubTotal(arrCompleted);                                                                                        
                      break;
                      case 4:
                      pSubHeader = "Negative";
                      pSubHeaderFontColor = "#ff3300";   
                      subtotal = getSubTotal(arrNegative);                       
                      break;                      
                    }
                    
                    html += "<tr>"; 
                    
                    for (row = 0; row < 5; row++)
                    {
                      total = 0;
                      //console.log("x=",x, ",row=",row,",matrix[1][3]",matrix[1][row]);

                      pSubHeaderValue = "0";
                      service_result = "[NOT SPECIFIED]";
                      switch (x)
                      {
                        case 0: // Import                          
                          pSubHeaderValue = matrix[5][row];
                        break; 
                        case 1: // Terminal Preparation
                          pSubHeaderValue = matrix[2][row];
                        break;
                        case 2: // Dispatch
                          pSubHeaderValue = matrix[3][row];
                        break;
                        case 3: // Completed
                          pSubHeaderValue = matrix[1][row];
                          service_result = "SUCCESS";
                        break;
                        case 4: // Negative
                          pSubHeaderValue = matrix[4][row];
                          service_result = "NEGATIVE";
                        break;
                        default:
                          pSubHeaderValue = "0";
                        break;
                      }
                      
                      total+=Number(pSubHeaderValue);
                      matrix[5][x] += Number(total);

                      fntsize = "26px;";
                      fontcolor = "#595959";
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeader + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeader" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + pSubHeaderFontColor + ">" +fontsize+"</th>"
                      
                      fontcolor = "#6600ff";                      
                      //console.log("pSearchValue="+pSearchValue);                      
                      if (pSubHeader == 'Import')
                      {
                        url ="/miscastlestech/installation_detail.php?username=eFSR Management System(Castles-PH)"; 
                        pSearchBy = "Installation Detail List";
                        pSearchValue = "0|0|"+getFormattedDate() + "|" + getFormattedDate() + "|" + "0" + "|" + "0" + "|" + "0";
                        
                      }
                      else
                      {
                        url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";
                        pSearchBy = "Service Detail List";                        
                        pSearchValue = getCategory(x) + "|"+getJobType(matrix[0][row])+"|"+getFormattedDate() + "|" + getFormattedDate()+"|"+matrix[0][row]+"|"+service_result+"|DAILY|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";                                           
                      }

                      link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+matrix[0][row] + "&category=" + getSubCategory(x) + "&title=DAILY" + "&tcount=" + pSubHeaderValue + "\"";

                        //console.log("link="+link);                                                                        
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pSubHeaderValue + "</u>" + "</a>" + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeaderValue" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                      
                    }
                    
                    // Total per subHeader
                    fontcolor = "#6600ff";                            
                    pSubHeaderValue = subtotal;
                    pSearchValue = getCategory(x) + "|"+"0"+"|"+getFormattedDate() + "|" + getFormattedDate()+"|"+"[NOT SPECIFIED]"+"|"+service_result+"|DAILY|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";  
                    //console.log("Total->pSearchValue="+pSearchValue); 
                    link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+ "OVERALL" + "&category=" + getSubCategory(x) + "&title=DAILY" + "&tcount=" + pSubHeaderValue + "\"";                 
                    //console.log("Total->link="+link);
                    fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + pSubHeaderValue + "</a>" + "</h1>";
                    
                    // uncomment to display total
                    //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"

                    html += "</tr>"; 
                    
                }
                
                html += "</tr>";
                html += "<thead>";
                
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("dailycount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadDailyCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      function loadMonthlyCount()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var row;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Service Summary";
        var sSearchValue = getFormmattedCurrentMonthDateRange();
        var jsonData;
        var counter;
        var header;
        var fontcolor;

        var pHeader;
        var pHeaderValue;

        var pSubHeader;
        var pSubHeaderFontColor;
        var pSubHeaderValue;

        var arrIndex =  [];
        var arrJobType =  [];
        var arrServiceJobTypeDescription =  [];
        var arrCompleted = [];
        var arrPending = [];
        var arrDispatch = [];
        var arrNegative = [];
        var arrImport = [];
        
        var subtotal;
        var total;

        var fontsize;
        var link;
        var service_result;

        // Initialize the matrix (5 rows, columns will be added dynamically)
        var matrix = [[], [], [], [], [], [], []];
        var index = 0;
        var fntsize;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadMonthlyCount,url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        xhttp.onload = function()
        {
              jsonData = JSON.parse(xhttp.responseText);

              console.log("loadMonthlyCount: Full API response:", jsonData); // <-- log full API response

              if (this.readyState == 4 && this.status == 200)
              {
                console.log("--loadDailyCount--");
                console.log("Data array length:", jsonData.data.length);
                console.log("First data element:", jsonData.data[0]);
                console.log("Stringified response JSON:", JSON.stringify(jsonData, null, 2));

                 jsonData = JSON.parse(xhttp.responseText);
                 //console.log("data="+xhttp.responseText);
                 
                // Accessing the "data" array
                var dataArray = jsonData.data;
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 i = 0;
                 subtotal = 0;
                 total = 0;
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pCompleted = detailInfoObject.Completed;
                  var pPending = detailInfoObject.Pending;
                  var pDispatch = detailInfoObject.Dispatch;
                  var pNegative = detailInfoObject.Negative;
                  var pImport = detailInfoObject.Import;

                  arrIndex[i] =  i;
                  arrJobType[i] =  pJobType;
                  arrServiceJobTypeDescription[i] =  pServiceJobTypeDescription;
                  arrCompleted[i] =  pCompleted;
                  arrPending[i] =  pPending;
                  arrDispatch[i] =  pDispatch;
                  arrNegative[i] =  pNegative;
                  arrImport[i] =  pImport;
                  
                  matrix[0][i] = pServiceJobTypeDescription;
                  matrix[1][i] = pCompleted;
                  matrix[2][i] = pPending;
                  matrix[3][i] = pDispatch;
                  matrix[4][i] = pNegative;
                  matrix[5][i] = pImport;
                 
                  i++;
                  // Accessing properties from the parsed "detail_info" object
                  //console.log('Accessing properties from the parsed "detail_info" object');
                  //console.log("pServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pCompleted:", pCompleted);
                  //console.log("pPending:", pPending);
                  //console.log("pDispatch:", pDispatch);
                  //console.log("pNegative:", pNegative);
                  //console.log("-----------------------------------"); 
                 
                }
              );
                
                html += "<table>";
                html += "<thead>";
             
                // Main header value
                total = 0;
                html += "<tr>";
                for (i = 0; i < 6; i++)
                {
                   fontcolor = "#000000";
                    switch (i)
                    {
                      case 0:                        
                        pHeaderValue = "-";
                        break;
                      case 1: 
                        pHeaderValue = "-";
                        break;
                      case 2: 
                        pHeaderValue = "-";
                        break;
                      case 3: 
                        pHeaderValue = "-";
                        break;
                      case 4: 
                        pHeaderValue = "-";
                        break;
                      case 5: 
                        pHeaderValue = "-";
                        fontcolor = "#6600cc";
                        break;  
                    }
                    
                    
                    if (i > 5)
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    else
                      html +="";
                      //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    
                }
                html += "</tr>";

                // Output the arrays and matrix to verify
                //console.log('Output the arrays and matrix to verify');
                //console.log('arrIndex:', arrIndex);
                //console.log('arrJobType:', arrJobType);
                //console.log('arrServiceJobTypeDescription:', arrServiceJobTypeDescription);
                //console.log('arrCompleted:', arrCompleted);
                //console.log('arrPending:', arrPending);
                //console.log('arrDispatch:', arrDispatch);
                //console.log('arrNegative:', arrNegative);

                /*
                console.log('Matrix:');
                for (let i = 0; i < matrix.length; i++) {
                    console.log("matrix[i]",matrix[i]);
                }
                console.log("matrix[1][3]",matrix[1][3]);
                console.log("getFormmattedCurrentMonthDateRange=", getFormmattedCurrentMonthDateRange());
                */
                
                html += "<tr>";                 
                for (x = 0; x < 5; x++)
                {                    
                    pSubHeader = "";
                    pSubHeaderValue = "0";
                    switch (x)
                    {
                      case 0:
                      pSubHeader = "Import";
                      pSubHeaderFontColor = "#007bff";
                      subtotal = getSubTotal(arrImport);
                      break;
                      case 1:
                      pSubHeader = "Terminal Prep";
                      pSubHeaderFontColor = "#fd7e14";
                      subtotal = getSubTotal(arrPending);
                      break;
                      case 2:
                      pSubHeader = "Dispatch";
                      pSubHeaderFontColor = "#6f42c1";
                      subtotal = getSubTotal(arrDispatch);
                      break;
                      case 3:
                      pSubHeader = "Completed"; 
                      pSubHeaderFontColor = "#28a745"; 
                      subtotal = getSubTotal(arrCompleted);                                                                         
                      break;
                      case 4:
                      pSubHeader = "Negative";
                      pSubHeaderFontColor = "#ff3300";   
                      subtotal = getSubTotal(arrNegative);
                      break;
                    }
                    
                    html += "<tr>"; 
                    
                    for (row = 0; row < 5; row++)
                    {
                      total = 0; 
                      //console.log("x=",x, ",row=",row,",matrix[1][3]",matrix[0][row]);

                      pSubHeaderValue = "0";
                      service_result = "[NOT SPECIFIED]";
                      switch (x)
                      {
                        case 0: // Import
                          pSubHeaderValue = matrix[5][row];
                        break; 
                        case 1: // Terminal Preparation
                          pSubHeaderValue = matrix[2][row];                          
                        break;
                        case 2: // Dispatch
                          pSubHeaderValue = matrix[3][row];
                        break;
                        case 3: // Completed
                          pSubHeaderValue = matrix[1][row]; 
                          service_result = "SUCCESS";         
                        break;
                        case 4: // Negative
                          pSubHeaderValue = matrix[4][row];
                          service_result = "NEGATIVE";
                        break;
                        default:
                        pSubHeaderValue = "0";
                          break;
                      }
                      
                      total+=Number(pSubHeaderValue);
                      matrix[5][x] += Number(total);    

                      fntsize = "26px;";
                      fontcolor = "#595959";
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeader + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeader" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + pSubHeaderFontColor + ">" +fontsize+"</th>"
                      
                      fontcolor = "#6600ff";                                                                 
                    
                      if (pSubHeader == 'Import')
                      {
                        url ="/miscastlestech/installation_detail.php?username=eFSR Management System(Castles-PH)"; 
                        pSearchBy = "Installation Detail List";
                        pSearchValue = "0|0|"+getFormmattedCurrentMonthDateRange() + "|" + "0" + "|" + "0" + "|" + "0";
                        
                      }
                      else
                      {
                        url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";
                        pSearchBy = "Service Detail List";                        
                        pSearchValue = getCategory(x) + "|"+getJobType(matrix[0][row])+"|"+getFormmattedCurrentMonthDateRange()+"|"+matrix[0][row]+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";                                            
                      }

                      //console.log("pSearchValue="+pSearchValue);
                      link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+matrix[0][row] + "&category=" + getSubCategory(x) + "&title=MONTHLY" + "&tcount=" + pSubHeaderValue + "\"";   
                      //console.log("link="+link);                                       
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pSubHeaderValue + "</u>" + "</a>" + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeaderValue" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"

                    }

                    // Total per subHeader
                    fontcolor = "#ff0066";                    
                    pSubHeaderValue = subtotal;   
                    pSearchValue = getCategory(x) + "|"+"0"+"|"+getFormmattedCurrentMonthDateRange()+"|"+"[NOT SPECIFIED]"+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";  
                    //console.log("Total->pSearchValue="+pSearchValue); 
                    link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+ "OVERALL" + "&category=" + getSubCategory(x) + "&title=MONTHLY" + "&tcount=" + pSubHeaderValue + "\"";                 
                    //console.log("Total->link="+link);
                    fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + pSubHeaderValue + "</a>" + "</h1>";
                    
                    // uncomment to display total
                    //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"                  
                    
                    html += "</tr>"; 
                    
                }
                
                html += "</tr>";
                html += "<thead>";
                
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("monthlycount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadMonthlyCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)

      function loadYearlyCount()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var row;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Service Summary";
        var sSearchValue = getFormmattedCurrentYearDateRange();
        var jsonData;
        var counter;
        var header;
        var fontcolor;

        var pHeader;
        var pHeaderValue;

        var pSubHeader;
        var pSubHeaderFontColor;
        var pSubHeaderValue;

        var arrIndex =  [];
        var arrJobType =  [];
        var arrServiceJobTypeDescription =  [];
        var arrCompleted = [];
        var arrPending = [];
        var arrDispatch = [];
        var arrNegative = [];
        var arrImport = [];
        
        var subtotal;
        var total;

        var fontsize;
        var link;
        var service_result;

        // Initialize the matrix (5 rows, columns will be added dynamically)
        var matrix = [[], [], [], [], [], [], []];
        var index = 0;
        var fntsize;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        console.log("loadYearlyCount,url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        xhttp.onload = function()
        {
              jsonData = JSON.parse(xhttp.responseText);

              console.log("loadMonthlyCount: Full API response:", jsonData); // <-- log full API response

              if (this.readyState == 4 && this.status == 200)
              {
                console.log("--loadDailyCount--");
                console.log("Data array length:", jsonData.data.length);
                console.log("First data element:", jsonData.data[0]);
                console.log("Stringified response JSON:", JSON.stringify(jsonData, null, 2));

                 jsonData = JSON.parse(xhttp.responseText);
                 //console.log("data="+xhttp.responseText);
                 
                // Accessing the "data" array
                var dataArray = jsonData.data;
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 i = 0;
                 subtotal = 0;
                 total = 0;
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pCompleted = detailInfoObject.Completed;
                  var pPending = detailInfoObject.Pending;
                  var pDispatch = detailInfoObject.Dispatch;
                  var pNegative = detailInfoObject.Negative;
                  var pImport = detailInfoObject.Import;

                  arrIndex[i] =  i;
                  arrJobType[i] =  pJobType;
                  arrServiceJobTypeDescription[i] =  pServiceJobTypeDescription;
                  arrCompleted[i] =  pCompleted;
                  arrPending[i] =  pPending;
                  arrDispatch[i] =  pDispatch;
                  arrNegative[i] =  pNegative;
                  arrImport[i] =  pImport;
                  
                  matrix[0][i] = pServiceJobTypeDescription;
                  matrix[1][i] = pCompleted;
                  matrix[2][i] = pPending;
                  matrix[3][i] = pDispatch;
                  matrix[4][i] = pNegative;
                  matrix[5][i] = pImport;
                 
                  i++;
                  // Accessing properties from the parsed "detail_info" object
                  //console.log('Accessing properties from the parsed "detail_info" object');
                  //console.log("pServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pCompleted:", pCompleted);
                  //console.log("pPending:", pPending);
                  //console.log("pDispatch:", pDispatch);
                  //console.log("pNegative:", pNegative);
                  //console.log("-----------------------------------"); 
                 
                }
              );
                
                html += "<table>";
                html += "<thead>";
             
                // Main header value
                total = 0;
                html += "<tr>";
                for (i = 0; i < 6; i++)
                {
                   fontcolor = "#000000";
                    switch (i)
                    {
                      case 0:                        
                        pHeaderValue = "-";
                        break;
                      case 1: 
                        pHeaderValue = "-";
                        break;
                      case 2: 
                        pHeaderValue = "-";
                        break;
                      case 3: 
                        pHeaderValue = "-";
                        break;
                      case 4: 
                        pHeaderValue = "-";
                        break;
                      case 5: 
                        pHeaderValue = "-";
                        fontcolor = "#6600cc";
                        break;  
                    }
                    
                    
                    if (i > 5)
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    else
                      html +="";
                      //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    
                }
                html += "</tr>";

                // Output the arrays and matrix to verify
                //console.log('Output the arrays and matrix to verify');
                //console.log('arrIndex:', arrIndex);
                //console.log('arrJobType:', arrJobType);
                //console.log('arrServiceJobTypeDescription:', arrServiceJobTypeDescription);
                //console.log('arrCompleted:', arrCompleted);
                //console.log('arrPending:', arrPending);
                //console.log('arrDispatch:', arrDispatch);
                //console.log('arrNegative:', arrNegative);

                /*
                console.log('Matrix:');
                for (let i = 0; i < matrix.length; i++) {
                    console.log("matrix[i]",matrix[i]);
                }
                console.log("matrix[1][3]",matrix[1][3]);
                console.log("getFormmattedCurrentMonthDateRange=", getFormmattedCurrentMonthDateRange());
                */
                
                html += "<tr>";                 
                for (x = 0; x < 5; x++)
                {                    
                    pSubHeader = "";
                    pSubHeaderValue = "0";
                    switch (x)
                    {
                      case 0:
                      pSubHeader = "Import";
                      pSubHeaderFontColor = "#007bff";
                      subtotal = getSubTotal(arrImport);
                      break;
                      case 1:
                      pSubHeader = "Terminal Prep";
                      pSubHeaderFontColor = "#fd7e14";
                      subtotal = getSubTotal(arrPending);
                      break;
                      case 2:
                      pSubHeader = "Dispatch";
                      pSubHeaderFontColor = "#6f42c1";
                      subtotal = getSubTotal(arrDispatch);
                      break;
                      case 3:
                      pSubHeader = "Completed"; 
                      pSubHeaderFontColor = "#28a745"; 
                      subtotal = getSubTotal(arrCompleted);                                                                         
                      break;
                      case 4:
                      pSubHeader = "Negative";
                      pSubHeaderFontColor = "#ff3300";   
                      subtotal = getSubTotal(arrNegative);
                      break;
                    }
                    
                    html += "<tr>"; 
                    
                    for (row = 0; row < 5; row++)
                    {
                      total = 0; 
                      //console.log("x=",x, ",row=",row,",matrix[1][3]",matrix[0][row]);

                      pSubHeaderValue = "0";
                      service_result = "[NOT SPECIFIED]";
                      switch (x)
                      {
                        case 0: // Import
                          pSubHeaderValue = matrix[5][row];
                        break; 
                        case 1: // Terminal Preparation
                          pSubHeaderValue = matrix[2][row];                          
                        break;
                        case 2: // Dispatch
                          pSubHeaderValue = matrix[3][row];
                        break;
                        case 3: // Completed
                          pSubHeaderValue = matrix[1][row]; 
                          service_result = "SUCCESS";         
                        break;
                        case 4: // Negative
                          pSubHeaderValue = matrix[4][row];
                          service_result = "NEGATIVE";
                        break;
                        default:
                        pSubHeaderValue = "0";
                          break;
                      }
                      
                      total+=Number(pSubHeaderValue);
                      matrix[5][x] += Number(total);    

                      fntsize = "26px;";
                      fontcolor = "#595959";
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeader + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeader" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + pSubHeaderFontColor + ">" +fontsize+"</th>"
                      
                      fontcolor = "#6600ff";                                                                 
                    
                      if (pSubHeader == 'Import')
                      {
                        url ="/miscastlestech/installation_detail.php?username=eFSR Management System(Castles-PH)"; 
                        pSearchBy = "Installation Detail List";
                        pSearchValue = "0|0|"+getFormmattedCurrentYearDateRange() + "|" + "0" + "|" + "0" + "|" + "0";
                        
                      }
                      else
                      {
                        url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";
                        pSearchBy = "Service Detail List";                        
                        pSearchValue = getCategory(x) + "|"+getJobType(matrix[0][row])+"|"+getFormmattedCurrentYearDateRange()+"|"+matrix[0][row]+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";                                            
                      }

                      //console.log("pSearchValue="+pSearchValue);
                      link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+matrix[0][row] + "&category=" + getSubCategory(x) + "&title=MONTHLY" + "&tcount=" + pSubHeaderValue + "\"";   
                      //console.log("link="+link);                                       
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pSubHeaderValue + "</u>" + "</a>" + "</h1>";
                      html +="<th id=" + "\"" + "pSubHeaderValue" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"

                    }

                    // Total per subHeader
                    fontcolor = "#ff0066";                    
                    pSubHeaderValue = subtotal;   
                    pSearchValue = getCategory(x) + "|"+"0"+"|"+getFormmattedCurrentYearDateRange()+"|"+"[NOT SPECIFIED]"+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|[NOT SPECIFIED]";  
                    //console.log("Total->pSearchValue="+pSearchValue); 
                    link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+ "OVERALL" + "&category=" + getSubCategory(x) + "&title=MONTHLY" + "&tcount=" + pSubHeaderValue + "\"";                 
                    //console.log("Total->link="+link);
                    fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + pSubHeaderValue + "</a>" + "</h1>";
                    
                    // uncomment to display total
                    //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"                  
                    
                    html += "</tr>"; 
                    
                }
                
                html += "</tr>";
                html += "<thead>";
                
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("yearlycount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadYearlyCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      function loadRegionCount()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var row;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Region Service Summary";
        var sSearchValue = "COMPLETED" + "|" + getFormmattedCurrentMonthDateRange();
        var jsonData;
        var counter;
        var header;
        var fontcolor;

        var pHeader;
        var pHeaderValue;

        var pSubHeader;
        var pSubHeaderValue;

        var arrIndex =  [];
        var arrJobType =  [];
        var arrServiceJobTypeDescription =  [];
        var arrCompleted = [];
        var arrPending = [];
        var arrDispatch = [];
        var arrNegative = [];
        var arrRegion = [];
        
        var total;
        var subtotal;

        
        var arrRegionType = [];
        var arrTInstallation = [];
        var arrTReprogramming = [];
        var arrTPullOut = [];
        var arrTServicing = [];
        var arrTReplacement = [];
        var arrTotal = [];

        // Initialize the matrix (5 rows, columns will be added dynamically)
        var matrix = [[], [], [], [], [], [], [], []];
        var index = 0;

        var arrDetailInfoObject = [];
        var temp;

        var fontsize;
        var link;
        var service_result;
        var fntsize;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" +apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadRegionCount,url="+url);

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
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 26px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 i = 0;
                 pSubHeaderValue = "0";
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pRegionType = detailInfoObject.RegionType;
                  var pRegion = detailInfoObject.Region;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullOut = detailInfoObject.TPullOut;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;

                  arrRegionType[i] = pRegionType;
                  arrRegion[i] = pRegion;
                  arrTInstallation[i] = pTInstallation;
                  arrTReprogramming[i] = pTReprogramming;
                  arrTPullOut[i] = pTPullOut;
                  arrTServicing[i] = pTServicing;
                  arrTReplacement[i] = pTReplacement;
                  arrTotal[i] = Number(pTInstallation) + Number(pTReprogramming) + Number(pTPullOut) + Number(pTServicing) + Number(pTReplacement);
                  
                  matrix[0][i] = pServiceJobTypeDescription;
                  matrix[1][i] = pRegionType;
                  matrix[2][i] = pRegion;
                  matrix[3][i] = pTInstallation;
                  matrix[4][i] = pTReprogramming;
                  matrix[5][i] = pTPullOut;
                  matrix[6][i] = pTServicing;
                  matrix[7][i] = pTReplacement;

                  i++;
                  // Accessing properties from the parsed "detail_info" object
                  //console.log('Accessing properties from the parsed "detail_info" object');
                  //console.log("pServiceJobTypeDescription:", pServiceJobTypeDescription);                  
                  //console.log("pRegion:", pRegion);
                  //console.log("pTInstallation:", pTInstallation);
                  //console.log("pTReprogramming:", pTReprogramming);
                  //console.log("pTPullOut:", pTPullOut);    
                  //console.log("pTServicing:", pTServicing);    
                  //console.log("pTReplacement:", pTReplacement);                 
                  //console.log("-----------------------------------"); 
                 
                }
              );
                
                html += "<table>";
                html += "<thead>";

                // Main header value
                total = 0;
                html += "<tr>";
                for (i = 0; i < 6; i++)
                {
                   fontcolor = "#000000";
                    switch (i)
                    {
                      case 0:                        
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "INSTALLATION";
                        break;
                      case 1: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "REPROGRAMMING";
                        break;
                      case 2: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "SERVICING";
                        break;
                      case 3: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "REPLACEMENT";
                        break;
                      case 4: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "PULL-OUT";
                        break;
                      case 5: 
                        pHeaderValue = "-";
                        fontcolor = "#6600cc";
                        break;  
                    }
                    
                    if (i > 5)
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    else
                      html +="";
                      //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    
                }
                html += "</tr>";
             
                // Output the arrays and matrix to verify
                //console.log('Output the arrays and matrix to verify');
                //console.log('arrServiceJobTypeDescription:', arrServiceJobTypeDescription);  
                //console.log('arrRegionType:', arrRegionType);             
                //console.log('arrRegion:', arrRegion);
                //console.log('arrTInstallation:', arrTInstallation);
                //console.log('arrTReprogramming:', arrTReprogramming);
                //console.log('arrTPullOut:', arrTPullOut);
                //console.log('arrTServicing:', arrTServicing);
                //console.log('arrTReplacement:', arrTReplacement);
                //console.log('arrTotal:', arrTotal);
                
                pSearchBy = "Service Detail List";
                url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";

                total = 0;
                subtotal = 0; 
                html += "<tr>";                 
                for (x = 0; x < arrRegion.length + 1; x++)
                {    
                    total = 0; 
                                                                       
                    pSubHeader = arrRegion[x];
                    
                    html += "<tr>";                 
                    for (row = 0; row < 5; row++)
                    {
                      subtotal = 0;                             
                      pSubHeaderValue = "0";
                      switch (row)
                      {
                          case 0:
                            pSubHeaderValue = arrTInstallation[x];                            
                          break;
                          case 1:
                            pSubHeaderValue = arrTReprogramming[x];                            
                          break;
                          case 2:
                            pSubHeaderValue = arrTServicing[x];                            
                          break;
                          case 3:
                            pSubHeaderValue = arrTReplacement[x];                            
                          break;
                          case 4:
                            pSubHeaderValue = arrTPullOut[x];                            
                          break;
                                                 
                      }
                      
                      total+=Number(pSubHeaderValue);
                      
                      fntsize = "26px;";
                      if (x < arrRegion.length)
                      {
                        fontcolor = "#595959";
                        fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeader + "</h1>";
                        html +="<th id=" + "\"" + "pSubHeader" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                        
                        fontcolor = "#0000ff";                        
                        service_result = "[NOT SPECIFIED]";
                        pSearchValue = "COMPLETED" + "|"+getJobType(getArrayValue(row, arrServiceJobTypeDescription))+"|"+getFormmattedCurrentMonthDateRange()+"|"+getArrayValue(row, arrServiceJobTypeDescription)+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + matrix[2][x];                      
                        //console.log("matrix[0][row]="+matrix[0][row]);
                        //console.log("pSearchValue="+pSearchValue);                                      
                        link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+getArrayValue(row, arrServiceJobTypeDescription) + "&category=" + matrix[2][x] + "&title=REGION/COMPLETED" + "&tcount=" + pSubHeaderValue + "\"";   
                        //console.log("link="+link);                                       
                      
                        fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pSubHeaderValue + "</u>" + "</a>" + "</h1>";                      
                        html +="<th id=" + "\"" + "pSubHeaderValue" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"                        
                        subtotal = 0;
                      }
                      else
                      {   
                          // SubTotal
                          fontcolor = "#262626";                          
                          html +="<th id=" + "\"" + "pSubHeader" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +"-"+"</th>"
                          
                          // getSubTotal
                          switch (row)
                          {
                              case 0:                              
                                subtotal = getSubTotal(arrTInstallation);
                              break;
                              case 1:                                
                                subtotal = getSubTotal(arrTReprogramming);
                              break;
                              case 2:                                
                                subtotal = getSubTotal(arrTServicing);
                              break;
                              case 3:                              
                                subtotal = getSubTotal(arrTReplacement);
                              break;
                              case 4:                              
                                subtotal = getSubTotal(arrTPullOut);
                              break;
                                                    
                          }
                          
                          fontcolor = "#000000";                           
                          pSubHeaderValue = subtotal; 
                          fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeaderValue + "</h1>";
                          html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                          
                      }
                      
                    }

                    // Total per subHeader
                    fontcolor = "#ff0066";                    
                    if (x < arrRegion.length)
                    {    
                      service_result = "[NOT SPECIFIED]";                  
                      pSubHeaderValue = total;  
                      pSearchValue = "COMPLETED" + "|"+"0"+"|"+getFormmattedCurrentMonthDateRange()+"|"+"[NOT SPECIFIED]"+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|"+ matrix[2][x];  
                      //console.log("Total->pSearchValue="+pSearchValue); 
                      link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+ "OVERALL" + "&category=COMPLETED" + "&title=REGION/COMPLETED" + "&tcount=" + pSubHeaderValue + "\"";                 
                      //console.log("Total->link="+link);
                      fontsize = "<h1 style=" + "\"" + " font-size: 30px;" + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + pSubHeaderValue + "</a>" + "</h1>";

                      // uncomment to display total
                      //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                    
                    }
                    else
                    {
                      fontcolor = "#000000";
                      subtotal = getSubTotal(arrTInstallation) + getSubTotal(arrTReprogramming) + getSubTotal(arrTServicing) + getSubTotal(arrTReplacement) + getSubTotal(arrTPullOut);
                      pSubHeaderValue = subtotal; 
                      fontsize = "<h1 style=" + "\"" + " font-size: 30px;" + "\"" + ">" + pSubHeaderValue + "</h1>";                                        
                      
                      // uncomment to display total
                      //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                    }
                    
                    html += "</tr>"; 
                    
                }

                html += "</tr>";
                html += "<thead>";
                
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("regioncount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadRegionCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
      function loadPendingRegionCount()
      {
        var xhttp;
        var url;
        const username = "miscastles@castech.asia";
        const password = "ktvj8umxm33qgamt9a";
        const apikey = "77b10e301b4b426d17a793edc9894d62";
        var sTemp;
        var i;
        var x;
        var row;
        var data;
        var html;
        var subhtml;
        var sElementID;
        //var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Region Service Summary";
        var sSearchValue = "PENDING" + "|" + getFormmattedCurrentMonthDateRange();
        var jsonData;
        var counter;
        var header;
        var fontcolor;

        var pHeader;
        var pHeaderValue;

        var pSubHeader;
        var pSubHeaderValue;

        var arrIndex =  [];
        var arrJobType =  [];
        var arrServiceJobTypeDescription =  [];
        var arrCompleted = [];
        var arrPending = [];
        var arrDispatch = [];
        var arrNegative = [];
        var arrRegion = [];
        
        var total;
        var subtotal;

        
        var arrRegionType = [];
        var arrTInstallation = [];
        var arrTReprogramming = [];
        var arrTPullOut = [];
        var arrTServicing = [];
        var arrTReplacement = [];
        var arrTotal = [];

        // Initialize the matrix (5 rows, columns will be added dynamically)
        var matrix = [[], [], [], [], [], [], [], []];
        var index = 0;

        var arrDetailInfoObject = [];
        var temp;

        var fontsize;
        var link;
        var service_result;
        var fntsize;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadPendingRegionCount,url="+url);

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
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 i = 0;
                 pSubHeaderValue = "0";
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pRegionType = detailInfoObject.RegionType;
                  var pRegion = detailInfoObject.Region;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullOut = detailInfoObject.TPullOut;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;

                  arrRegionType[i] = pRegionType;
                  arrRegion[i] = pRegion;
                  arrTInstallation[i] = pTInstallation;
                  arrTReprogramming[i] = pTReprogramming;
                  arrTPullOut[i] = pTPullOut;
                  arrTServicing[i] = pTServicing;
                  arrTReplacement[i] = pTReplacement;
                  arrTotal[i] = Number(pTInstallation) + Number(pTReprogramming) + Number(pTPullOut) + Number(pTServicing) + Number(pTReplacement);
                  
                  matrix[0][i] = pServiceJobTypeDescription;
                  matrix[1][i] = pRegionType;
                  matrix[2][i] = pRegion;
                  matrix[3][i] = pTInstallation;
                  matrix[4][i] = pTReprogramming;
                  matrix[5][i] = pTPullOut;
                  matrix[6][i] = pTServicing;
                  matrix[7][i] = pTReplacement;

                  i++;
                  // Accessing properties from the parsed "detail_info" object
                  //console.log('Accessing properties from the parsed "detail_info" object');
                  //console.log("pServiceJobTypeDescription:", pServiceJobTypeDescription);                  
                  //console.log("pRegion:", pRegion);
                  //console.log("pTInstallation:", pTInstallation);
                  //console.log("pTReprogramming:", pTReprogramming);
                  //console.log("pTPullOut:", pTPullOut);    
                  //console.log("pTServicing:", pTServicing);    
                  //console.log("pTReplacement:", pTReplacement);                 
                  //console.log("-----------------------------------"); 
                 
                }
              );
                
                html += "<table>";
                html += "<thead>";

                // Main header value
                total = 0;
                html += "<tr>";
                for (i = 0; i < 6; i++)
                {
                   fontcolor = "#000000";
                    switch (i)
                    {
                      case 0:                        
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "INSTALLATION";
                        break;
                      case 1: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "REPROGRAMMING";
                        break;
                      case 2: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "SERVICING";
                        break;
                      case 3: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "REPLACEMENT";
                        break;
                      case 4: 
                        pHeaderValue = "-";
                        arrServiceJobTypeDescription[i] = "PULL-OUT";
                        break;
                      case 5: 
                        pHeaderValue = "-";
                        fontcolor = "#6600cc";
                        break;  
                    }
                    
                    if (i > 5)
                      html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    else
                      html +="";
                      //html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">" + "<font color=" + fontcolor + ">" +pHeaderValue+"</th>"
                    
                }
                html += "</tr>";
             
                // Output the arrays and matrix to verify
                //console.log('Output the arrays and matrix to verify');
                //console.log('arrServiceJobTypeDescription:', arrServiceJobTypeDescription);  
                //console.log('arrRegionType:', arrRegionType);             
                //console.log('arrRegion:', arrRegion);
                //console.log('arrTInstallation:', arrTInstallation);
                //console.log('arrTReprogramming:', arrTReprogramming);
                //console.log('arrTPullOut:', arrTPullOut);
                //console.log('arrTServicing:', arrTServicing);
                //console.log('arrTReplacement:', arrTReplacement);
                //console.log('arrTotal:', arrTotal);
                
                pSearchBy = "Service Detail List";
                url ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";

                total = 0;
                subtotal = 0; 
                html += "<tr>";                 
                for (x = 0; x < arrRegion.length + 1; x++)
                {    
                    total = 0; 
                                                                       
                    pSubHeader = arrRegion[x];
                    
                    html += "<tr>";                 
                    for (row = 0; row < 5; row++)
                    {
                      subtotal = 0;                             
                      pSubHeaderValue = "0";
                      switch (row)
                      {
                          case 0:
                            pSubHeaderValue = arrTInstallation[x];                            
                          break;
                          case 1:
                            pSubHeaderValue = arrTReprogramming[x];                            
                          break;
                          case 2:
                            pSubHeaderValue = arrTServicing[x];                            
                          break;
                          case 3:
                            pSubHeaderValue = arrTReplacement[x];                            
                          break;
                          case 4:
                            pSubHeaderValue = arrTPullOut[x];                            
                          break;
                                                 
                      }
                      
                      total+=Number(pSubHeaderValue);
                      
                      fntsize = "26px;";
                      if (x < arrRegion.length)
                      {
                        fontcolor = "#595959";
                        fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeader + "</h1>";
                        html +="<th id=" + "\"" + "pSubHeader" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                        
                        fontcolor = "#0000ff";                        
                        service_result = "WAITING";
                        pSearchValue = "PENDING AND PROCESSING" + "|"+getJobType(getArrayValue(row, arrServiceJobTypeDescription))+"|"+getFormmattedCurrentMonthDateRange()+"|"+getArrayValue(row, arrServiceJobTypeDescription)+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + matrix[2][x];                      
                        //console.log("matrix[0][row]="+matrix[0][row]);
                        //console.log("pSearchValue="+pSearchValue);                                      
                        link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+getArrayValue(row, arrServiceJobTypeDescription) + "&category=" + matrix[2][x] + "&title=PENDING" + "&tcount=" + pSubHeaderValue + "\"";   
                        //console.log("link="+link);                                       
                      
                        fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + "<u>" + pSubHeaderValue + "</u>" + "</a>" + "</h1>";                      
                        html +="<th id=" + "\"" + "pSubHeaderValue" + row + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"                        
                        subtotal = 0;
                      }
                      else
                      {   
                          // SubTotal
                          fontcolor = "#262626";                          
                          html +="<th id=" + "\"" + "pSubHeader" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +"-"+"</th>"
                          
                          // getSubTotal
                          switch (row)
                          {
                              case 0:                              
                                subtotal = getSubTotal(arrTInstallation);
                              break;
                              case 1:                                
                                subtotal = getSubTotal(arrTReprogramming);
                              break;
                              case 2:                                
                                subtotal = getSubTotal(arrTServicing);
                              break;
                              case 3:                              
                                subtotal = getSubTotal(arrTReplacement);
                              break;
                              case 4:                              
                                subtotal = getSubTotal(arrTPullOut);
                              break;
                                                    
                          }
                          
                          fontcolor = "#000000";                           
                          pSubHeaderValue = subtotal; 
                          fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeaderValue + "</h1>";
                          html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                          
                      }
                      
                    }

                    // Total per subHeader
                    fontcolor = "#ff0066";                    
                    if (x < arrRegion.length)
                    {    
                      service_result = "WAITING";                  
                      pSubHeaderValue = total;  
                      pSearchValue = "PENDING AND PROCESSING" + "|"+"0"+"|"+getFormmattedCurrentMonthDateRange()+"|"+"[NOT SPECIFIED]"+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|0|"+ matrix[2][x];  
                      //console.log("Total->pSearchValue="+pSearchValue); 
                      link = "\"" + url + "&searchby=" + pSearchBy + "&searchvalue=" + pSearchValue +"&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]" + "&client="+loadBankCode()+ "&jobtype="+ "OVERALL" + "&category=PENDING" + "&title=PENDING" + "&tcount=" + pSubHeaderValue + "\"";                 
                      //console.log("Total->link="+link);
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + "<a href=" + link + "target="+ "\"" +"_blank" + "\"" + ">" + pSubHeaderValue + "</a>" + "</h1>";

                      // uncomment to display total
                      //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                    
                    }
                    else
                    {
                      fontcolor = "#000000";
                      subtotal = getSubTotal(arrTInstallation) + getSubTotal(arrTReprogramming) + getSubTotal(arrTServicing) + getSubTotal(arrTReplacement) + getSubTotal(arrTPullOut);
                      pSubHeaderValue = subtotal; 
                      fontsize = "<h1 style=" + "\"" + " font-size: " + fntsize + "\"" + ">" + pSubHeaderValue + "</h1>";                                        
                      
                      // uncomment to display total
                      //html +="<th id=" + "\"" + "pSubHeaderValue" + x + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:4.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" +fontsize+"</th>"
                    }
                    
                    html += "</tr>"; 
                    
                }

                html += "</tr>";
                html += "<thead>";
                
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("pendingcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadPendingRegionCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
</script>

<script type = "text/javascript">
      function loadActiveTerminalCount()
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
        var sSearchBy = "Active Terminal";
        var sSearchValue = getClientID("")+"|18|7|0|0|0000-00-00|0000-00-00";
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
        var display;
        
        var holdTerminalType;
        var holdTerminalTypeID;
        var holdTerminalModel;
        var holdTerminalModelID;

        var pTitle;
        var pSearchBy;
        var pSearchValue;
        var pLink;
        var pText;
        var pCategory;
        var pFilter;
        var pUrl;

        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                html += '<tr style="background-color: #4d4dff; color:white;">';
                for (i = 0; i < 3; i++)
                {
                    switch (i)
                    {
                        case 0:
                          jobtype = "TERMINAL TYPE";                                                 
                        break; 
                        case 1:
                          jobtype = "TERMINAL MODEL";                                                 
                        break; 
                        case 2:
                          jobtype = "COUNT";                                                 
                        break;
                        
                    } 
                    
                    fontsize = "<h1 style=" + "\"" + " font-size: 24px;" + "\"" + ">" + jobtype + "</h1>";
                    html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                    
                }
                
                html += "</tr>";
                
                // Sub header
                header = "";
                value = "";
                counter = 0;  
                total = 0;
                display = 0;
                
                holdTerminalType = "";
                holdTerminalModel = "";

                // Data
                html += "<thead>";                            
                html += "<tbody style=" + "\"" + "font-size: 26px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var TerminalTypeID = detailInfoObject.TerminalTypeID;
                  var TerminalModelID = detailInfoObject.TerminalModelID;                  
                  var TerminalType = detailInfoObject.TerminalType;
                  var TerminalModel = detailInfoObject.TerminalModel;
                  var TCount = detailInfoObject.TCount;
                  var pIDs = `${TerminalModelID}|${TerminalTypeID}`;
                  var pInfo = `${TerminalType}|${TerminalModel}`;
                 
                  holdTerminalType = TerminalType;

                  if (holdTerminalModelID > 0)
                  {
                    if (holdTerminalModelID != TerminalModelID)
                    {   
                      holdTerminalModelID = TerminalModelID;
                        holdTerminalModel = TerminalModel;
                    }  
                    else
                    {
                      TerminalType = "-";                      
                    }                  
                  }                    
                  else
                  {
                    holdTerminalModelID = TerminalModelID;                  
                    holdTerminalModel = TerminalModel;
                  } 
                  
                  //console.log("counter="+counter+",holdTerminalModelID="+holdTerminalModelID+",TerminalModelID="+TerminalModelID);  
                  //console.log("counter="+counter+",pIDs="+pIDs);  
                  //console.log("counter="+counter+",pInfo="+pInfo);
                  //console.log("--------------------------------");

                  html += "<tr>";
                  fontcolor = "#595959";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + TerminalType + "</h1>";
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  fontcolor = "#737373";
                  fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + TerminalModel + "</h1>";
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  //fontcolor = "#006fe6";
                  //fontsize = "<h1 style=" + "\"" + " font-size: 26px;" + "\"" + ">" + TCount + "</h1>";
                  //html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  pUrl ="/miscastlestech/active_pos_detail.php?username=eFSR Management System(Castles-PH)";
                  pCategory = holdTerminalModel;
                  pFilter = holdTerminalType;
                  pTitle = "ACTIVE POS TEMINAL";
                  pSearchBy = "Active Detail Terminal";
                  pSearchValue = `${getClientID("")}|18|7|${pIDs}|0000-00-00|0000-00-00|0|0|0`;
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}}&jobtype=${pFilter}&category=${pCategory}&title=${pTitle}&tcount=${TCount}`;
                  pText = `<h1 style="font-size: 26px;">
                  <a href="${pLink}" target="_blank" style="text-decoration: underline; color:#0066ff;">
                  ${TCount}
                  </a>
                  </h1>`;
                  html += `<td style='text-align:center; font-size:26px; color:#0066ff;'>${pText}</td>`;

                  html += "</tr>";

                  total += Number(TCount);
                  counter++;
                });

                // Total
                fontcolor = "#000000";
                fontsize = "<h1 style=" + "\"" + " font-size: 30px;" + "\"" + ">" + "TOTAL" + "</h1>";    
                html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";  
                
                fontsize = "<h1 style=" + "\"" + " font-size: 30px;" + "\"" + ">" + "" + "</h1>"; 
                html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";        
                
                fontsize = "<h1 style=" + "\"" + " font-size: 30px;" + "\"" + ">" + total + "</h1>"; 
                html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("activeterminalcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadActiveTerminalCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>

<script type = "text/javascript">
      function loadTATSummaryCount()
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
        var sSearchBy = "TAT Summary List";
        var sSearchValue = "";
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
        var display;
        var hold;
        var searchmode = "STATIC";
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadTATSummaryCount,url="+url);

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
                html += '<tr style="background-color: #4d4dff; color:white;">';
                for (i = 0; i < 6; i++)
                {
                    switch (i)
                    {
                        case 0:
                          jobtype = "JOB TYPE";                                                 
                        break; 
                        case 1:
                          jobtype = "METRO MANILA";                                                 
                        break; 
                        case 2:
                          jobtype = "PROVINCIAL";                                                 
                        break;
                        case 3:
                          jobtype = "WITHIN TAT";                                                 
                        break;
                        case 4:
                          jobtype = "BEYOND TAT";                                                 
                        break;
                        case 5:
                          jobtype = "TOTAL";                                                 
                        break;
                        
                    } 
                    
                    fontsize = "<h1 style=" + "\"" + " font-size: 24px;" + "\"" + ">" + jobtype + "</h1>";
                    html +="<th id=" + "\"" + "pHeaderValue" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "width:10.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">" + "<font color=" + fontcolor + ">" + fontsize +"</th>"
                    
                }
                
                html += "</tr>";
                
                // Sub header
                header = "";
                value = "";
                counter = 0;  
                total = 0;
                display = 0;
                hold = 0;

                let totalMetroManila = 0;
                let totalProvincial = 0;
                let totalTWithinTAT = 0;
                let totalTBeyondTAT = 0;
                let totalTCount = 0;

                let pUrl ="/miscastlestech/service_detail.php?username=eFSR Management System(Castles-PH)";
                let pSearchBy = "Service Detail List 2";
                let service_status = "OVERALL PENDING";
                let service_result = "0";
                let filter = "OVERALL";
                let pTitle  = "None";
                let pTCount = 0;
                let pLink;

                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 26px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  let JobTypeDescription = detailInfoObject.JobTypeDescription;
                  let MetroManila = Number(detailInfoObject.MetroManila) || 0;
                  let Provincial = Number(detailInfoObject.Provincial) || 0;
                  let TWithinTAT = Number(detailInfoObject.TWithinTAT) || 0;
                  let TBeyondTAT = Number(detailInfoObject.TBeyondTAT) || 0;
                  let TCount = Number(detailInfoObject.TCount) || 0;

                  // Add values to totals
                  totalMetroManila += MetroManila;
                  totalProvincial += Provincial;
                  totalTWithinTAT += TWithinTAT;
                  totalTBeyondTAT += TBeyondTAT;
                  totalTCount += TCount;
                  
                  // Accessing properties from the parsed "detail_info" object
                  //console.log("Accessing properties from the parsed object");                  
                  //console.log("JobTypeDescription:", JobTypeDescription);                  
                  //console.log("---------------------");                  

                  // Generate table row
                  html += "<tr>";
                  html += `<td style="text-align:left; font-size:26px; font-weight:bold; color:${getServiceTypeForeColor(JobTypeDescription)};">${JobTypeDescription}</td>`;

                  pTitle = "METRO MANILA";
                  pSearchValue = service_status + "|" + getJobType(JobTypeDescription) + "|" + "0000-00-00|0000-00-00" + "|" + JobTypeDescription + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + pTitle + "|0|0|0|0";
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${MetroManila}&searchmode=${searchmode}`;
                  pText = `<h1 style="font-size: 26px;">
                              <a href="${pLink}" target="_blank" style="text-decoration: underline; color:#0066ff;">
                                  ${MetroManila}
                              </a>
                          </h1>`;
                  html += `<td style='text-align:center; font-size:26px; color:#0066ff;'>${pText}</td>`;

                  pTitle = "PROVINCIAL";
                  pSearchValue = service_status + "|" + getJobType(JobTypeDescription) + "|" + "0000-00-00|0000-00-00" + "|" + JobTypeDescription + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + pTitle + "|0|0|0|0";
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${Provincial}&searchmode=${searchmode}`;
                  pText = `<h1 style="font-size: 26px;">
                              <a href="${pLink}" target="_blank" style="text-decoration: underline; color:#0066ff;">
                                  ${Provincial}
                              </a>
                          </h1>`;
                  html += `<td style='text-align:center; font-size:26px; color:#0066ff;'>${pText}</td>`;

                  pTitle = "WITHIN TAT";
                  pSearchValue = service_status + "|" + getJobType(JobTypeDescription) + "|" + "0000-00-00|0000-00-00" + "|" + JobTypeDescription + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|1";
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${TWithinTAT}&searchmode=${searchmode}`;
                  pText = `<h1 style="font-size: 26px;">
                              <a href="${pLink}" target="_blank" style="text-decoration: underline; color:#0066ff;">
                                  ${TWithinTAT}
                              </a>
                          </h1>`;
                  html += `<td style='text-align:center; font-size:26px; color:#0066ff;'>${pText}</td>`; 
                 
                  pTitle = "BEYOND TAT";
                  pSearchValue = service_status + "|" + getJobType(JobTypeDescription) + "|" + "0000-00-00|0000-00-00" + "|" + JobTypeDescription + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|2";
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${TBeyondTAT}&searchmode=${searchmode}`;
                  pText = `<h1 style="font-size: 26px;">
                              <a href="${pLink}" target="_blank" style="text-decoration: underline; color:#ff0000;">
                                  ${TBeyondTAT}
                              </a>
                          </h1>`;
                  html += `<td style='text-align:center; font-size:26px; color:#ff0000;'>${pText}</td>`; 

                  pTitle = "TOTAL";
                  pSearchValue = service_status + "|" + getJobType(JobTypeDescription) + "|" + "0000-00-00|0000-00-00" + "|" + JobTypeDescription + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|0";
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${TCount}&searchmode=${searchmode}`;
                  pText = `<h1 style="font-size: 30px;">
                              <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                  ${TCount}
                              </a>
                          </h1>`;
                  html += `<td style='text-align:center; font-size:30px; color:black;'>${pText}</td>`; 

                  html += "</tr>";
                });

                //pSearchValue = service_status + "|"+getJobType("INSTALLATION")+"|"+"0000-00-00|0000-00-00"+"|"+"INSTALLATION"+"|"+service_result+"|RANGE|"+getClientID("")+"|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|"+getRegionType("METRO MANILA")+"|[NOT SPECIFIED]|0|0|0";
                //console.log("TAT Summary->pSearchValue="+pSearchValue);

                // Add total row
                html += "<tr style='background-color: #f2f2f2; font-weight: bold;'>";
                html += "<td style='text-align:left; font-size:26px; color:black;'>TOTAL</td>";
               
                pTitle = "METRO MANILA";
                pSearchValue = service_status + "|" + getJobType("N/A") + "|" + "0000-00-00|0000-00-00" + "|" + "[NOT SPECIFIED]" + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + pTitle + "|0|0|0|0";
                pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${totalMetroManila}&searchmode=${searchmode}`;
                pText = `<h1 style="font-size: 26px;">
                            <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                ${totalMetroManila}
                            </a>
                        </h1>`;
                html += `<td style='text-align:center; font-size:26px; color:black;'>${pText}</td>`;

                pTitle = "PROVINCIAL";
                pSearchValue = service_status + "|" + getJobType("N/A") + "|" + "0000-00-00|0000-00-00" + "|" + "[NOT SPECIFIED]" + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + "0" + "|" + pTitle + "|0|0|0|0";
                pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}NK&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${totalProvincial}&searchmode=${searchmode}`;
                pText = `<h1 style="font-size: 26px;">
                            <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                ${totalProvincial}
                            </a>
                        </h1>`;
                html += `<td style='text-align:center; font-size:26px; color:black;'>${pText}</td>`;

                pTitle = "WITHIN TAT";
                pSearchValue = service_status + "|" + getJobType("N/A") + "|" + "0000-00-00|0000-00-00" + "|" + "[NOT SPECIFIED]" + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|1";
                pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${totalTWithinTAT}&searchmode=${searchmode}`;
                pText = `<h1 style="font-size: 26px;">
                            <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                ${totalTWithinTAT}
                            </a>
                        </h1>`;
                html += `<td style='text-align:center; font-size:26px; color:black;'>${pText}</td>`;

                pTitle = "BEYOND TAT";
                pSearchValue = service_status + "|" + getJobType("N/A") + "|" + "0000-00-00|0000-00-00" + "|" + "[NOT SPECIFIED]" + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|2";
                pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${totalTBeyondTAT}&searchmode=${searchmode}`;
                pText = `<h1 style="font-size: 26px;">
                            <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                ${totalTBeyondTAT}
                            </a>
                        </h1>`;
                html += `<td style='text-align:center; font-size:26px; color:black;'>${pText}</td>`;

                pTitle = "TOTAL";
                pSearchValue = service_status + "|" + getJobType("N/A") + "|" + "0000-00-00|0000-00-00" + "|" + "[NOT SPECIFIED]" + "|" + service_result + "|RANGE|" + getClientID("") + "|0|0|0|[NOT SPECIFIED]|[NOT SPECIFIED]|" + getRegionType("N/A") + "|[NOT SPECIFIED]|0|0|0|0";
                pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${filter}&category=${service_status}&title=${pTitle}&tcount=${totalTCount}&searchmode=${searchmode}`;
                pText = `<h1 style="font-size: 30px;">
                            <a href="${pLink}" target="_blank" style="text-decoration: underline; color:black;">
                                ${totalTCount}
                            </a>
                        </h1>`;
                html += `<td style='text-align:center; font-size:30px; color:black;'>${pText}</td>`;

                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                document.getElementById("tatsummarycount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      // Set an interval to call fuunction at the specified refresh rate
      setInterval(loadTATSummaryCount, getRefreshRate()); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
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

    function getFormmattedCurrentYearDateRange() {
    var now = new Date();

    // Start of the current year (January 1)
    var startDate = new Date(now.getFullYear(), 0, 1);

    // End of the current year (December 31)
    var endDate = new Date(now.getFullYear(), 11, 31);

    // Helper function to format date as YYYY-MM-DD
    function formatDate(date) {
        var year = date.getFullYear();
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    var startDateStr = formatDate(startDate);
    var endDateStr = formatDate(endDate);

    //console.log("Current Year Date Range:");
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
        pOutValue = "#0066ff";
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
  
  function getClientID(pClientName) {
  let pOutValue = "";
                
  switch (pClientName)
  {
      case "METROBANK":
        pOutValue = "21";
      break;      
      default:
        pOutValue = "21";
      break;
  }
  
  return pOutValue;
  }

  function getRegionType(pRegion) {
  let pOutValue = "";
                
  switch (pRegion)
  {
      case "METRO MANILA":
        pOutValue = "4";
      break;   
      case "PROVINCIAL":
        pOutValue = "5";
      break;      
      default:
        pOutValue = "0";
      break;
  }
  
  return pOutValue;
  }
  
  function goToLogIn() {
    if (!localStorage.getItem("loggedIn")){
      window.location.href = "/miscastlestech/login.html";
    }    
  }
    
</script>

<script>
   function fetchData(pStatementType, pSearchBy, pSearchValue) {
  console.log("-- fetchData called --");

  const username = "miscastles@castech.asia";
  const password = "ktvj8umxm33qgamt9a";
  const apikey = "77b10e301b4b426d17a793edc9894d62";

  const apiUrl = `api/api.php?api_key=${apikey}&bank=${loadBankCode()}&p_StatementType=${pStatementType}&p_SearchBy=${pSearchBy}&p_SearchValue=${pSearchValue}&action=ViewAdvanceDetail`;

  //console.log("apiUrl=" + apiUrl);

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
      return data.data;  // returning just the data array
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

<!-- 
<script>
    function renderGeneralCount(data) {
    console.log("renderGeneralCount received data:", data);

    const jobTypeMap = {
      TInstallation: { label: "Installation", className: "installation" },
      TReprogramming: { label: "Reprogramming", className: "reprogramming" },
      TServicing: { label: "Servicing", className: "servicing" },
      TReplacement: { label: "Replacement", className: "replacement" },
      TPullOut: { label: "Pullout", className: "pullout" }
    };

    const container = document.getElementById("servicesummary");
    container.innerHTML = "";

    if (Array.isArray(data) && data.length > 0) {
      data.forEach(entry => {
        try {
          const detail = JSON.parse(entry.detail_info);
          console.log("Parsed detail for entry:", detail);

          // Loop by jobTypeMap key order
          Object.keys(jobTypeMap).forEach(key => {
            if (key in detail) {
              const { label, className } = jobTypeMap[key];
              const card = document.createElement("div");
              card.className = `card ${className}`;
              card.innerHTML = `
                <div class="count">${detail[key]}</div>
                <div class="job-type">${label.toUpperCase()}</div>
              `;
              container.appendChild(card);
            }
          });

        } catch (err) {
          console.error("JSON parsing failed for entry:", err);
          container.innerHTML += "<p>Error parsing entry data</p>";
        }
      });
    } else {
      container.innerHTML = "<p>No data available</p>";
    }
  }
</script>
-->
<script>
 function renderGeneralCount(dataArray) {
  console.log("renderGeneralCount received data array:", dataArray);

  const jobTypeMap = {
    TInstallation: { label: "Installation", className: "installation" },
    TReprogramming: { label: "Reprogramming", className: "reprogramming" },
    TServicing: { label: "Servicing", className: "servicing" },
    TReplacement: { label: "Replacement", className: "replacement" },
    TPullOut: { label: "Pullout", className: "pullout" }
  };

  const container = document.getElementById("servicesummary");
  container.innerHTML = "";

  if (Array.isArray(dataArray) && dataArray.length > 0) {

    // Sum counts per job type over all regions
    const combinedSummary = {};

    dataArray.forEach(entry => {
      try {
        const detail = JSON.parse(entry.detail_info);

        Object.keys(jobTypeMap).forEach(key => {
          const valueStr = detail[key] || "0";
          const valueNum = parseInt(valueStr.replace(/,/g, ""), 10) || 0;
          combinedSummary[key] = (combinedSummary[key] || 0) + valueNum;
        });
      } catch (e) {
        console.error("Error parsing detail_info JSON:", e);
      }
    });

    // Create cards for combined summary counts per job type
    Object.keys(jobTypeMap).forEach(key => {
      const { label, className } = jobTypeMap[key];
      const count = combinedSummary[key] || 0;
      const formattedCount = count.toLocaleString();

      // Build region summary elements (each region separately styled)
      const regionElements = dataArray.map(entry => {
        try {
          const detail = JSON.parse(entry.detail_info);
          const regionText = `${detail.Region.toUpperCase()}: ${detail[key]}`;
          // Create a span with class region-tag for individual styling
          return `<span class="region-tag" style="font-size: 1.60rem;">${regionText}</span>`;
        } catch {
          return "";
        }
      }).filter(Boolean).join(" ");

      const card = document.createElement("div");
      card.className = `card ${className}`;
      card.innerHTML = `
        <div class="count">${formattedCount}</div>
        <div class="region">${regionElements}</div>
        <div class="job-type">${label.toUpperCase()}</div>
      `;
      container.appendChild(card);
    });

  } else {
    container.innerHTML = "<p>No data available</p>";
  }
}
</script>

<script>
  function renderSummaryCount(dataArray) {
  console.log("renderSummaryCount received data array:", dataArray);

  const typeMap = {
    TInstalled: { label: "Active Terminal", className: "TInstalled" }, 
    THoldService: { label: "On-Hold Job Order", className: "THoldService" },
    TCancelService: { label: "Cancelled Job Order", className: "TCancelService" },
    TPendingFSR: { label: "Pending FSR", className: "TPendingFSR" }
  };

  const container = document.getElementById("mainsummary");
  container.innerHTML = "";

  if (Array.isArray(dataArray) && dataArray.length > 0) {
    const combinedSummary = {};

    // Aggregate data
    dataArray.forEach(entry => {
      try {
        const detail = JSON.parse(entry.detail_info);
        Object.keys(typeMap).forEach(key => {
          const valueStr = detail[key] || "0";
          const valueNum = parseInt(valueStr.replace(/,/g, ""), 10) || 0;
          combinedSummary[key] = (combinedSummary[key] || 0) + valueNum;
        });
      } catch (e) {
        console.error("Error parsing detail_info JSON:", e);
      }
    });

    // Render cards per type
    Object.keys(typeMap).forEach(key => {
      const { label, className } = typeMap[key];
      const count = combinedSummary[key] || 0;
      const formattedCount = count.toLocaleString();

      // Build region summaries for this type
      const regionSummaries = dataArray.map(entry => {
        try {
          const detail = JSON.parse(entry.detail_info);
          const regionValue = detail[key] || "0";
          return `<div class="region-tag" style="font-size: 2.0rem;">${detail.Region.toUpperCase()}: ${regionValue}</div>`;

        } catch {
          return "";
        }
      }).join("");

      // Card layout
      const card = document.createElement("div");
      card.className = `card ${className}`;
      card.innerHTML = `
        <div class="sum-count-type">${label.toUpperCase()}</div>
        <div class="sum-count">${formattedCount}</div>
        <div class="region">${regionSummaries}</div>
      `;
      container.appendChild(card);
    });

  } else {
    container.innerHTML = "<p>No data available</p>";
  }
}
</script>

<script>
  function renderHelpDeskSummaryCount(dataArray) {
  console.log("renderHelpDeskSummaryCount received data array:", dataArray);

  const typeMap = {   
    TForCreation: { label: "Callout for Dispatch", className: "TForCreation" },
    TPendingHD: { label: "Pending (This Day)", className: "TPendingHD" },
    TResolvedHD: { label: "Resolved (This Day)", className: "TResolvedHD" },
    TGPendingHD: { label: "Total Callout", className: "TGPendingHD" },
    TGResolvedHD: { label: "Total Resolved", className: "TGResolvedHD" }
  };

  const container = document.getElementById("helpdesksummary");
  container.innerHTML = "";

  if (Array.isArray(dataArray) && dataArray.length > 0) {
    const combinedSummary = {};

    // Aggregate data
    dataArray.forEach(entry => {
      try {
        const detail = JSON.parse(entry.detail_info);
        Object.keys(typeMap).forEach(key => {
          const valueStr = detail[key] || "0";
          const valueNum = parseInt(valueStr.replace(/,/g, ""), 10) || 0;
          combinedSummary[key] = (combinedSummary[key] || 0) + valueNum;
        });
      } catch (e) {
        console.error("Error parsing detail_info JSON:", e);
      }
    });

    // Render cards per type
    Object.keys(typeMap).forEach(key => {
      const { label, className } = typeMap[key];
      const count = combinedSummary[key] || 0;
      const formattedCount = count.toLocaleString();

      // Build region summaries for this type
      const regionSummaries = dataArray.map(entry => {
        try {
          const detail = JSON.parse(entry.detail_info);
          const regionValue = detail[key] || "0";
          return `<div class="region-tag" style="font-size: 1.6rem;">${detail.Region.toUpperCase()}: ${regionValue}</div>`;

        } catch {
          return "";
        }
      }).join("");

      // Card layout
      const card = document.createElement("div");
      card.className = `card ${className}`;
      card.innerHTML = `
        <div class="sum-count-type">${label.toUpperCase()}</div>
        <div class="sum-count">${formattedCount}</div>
        <div class="region">${regionSummaries}</div>
      `;
      container.appendChild(card);
    });

  } else {
    container.innerHTML = "<p>No data available</p>";
  }
}
</script>

<script>
function renderTerminalSummaryInventory(dataArray) {
  const tbody = document.getElementById('terminalsummaryinventory');
  const table = tbody.closest('table');

  // Clear tbody
  tbody.innerHTML = '';

  // Remove any existing thead
  const oldThead = table.querySelector('thead');
  if (oldThead) {
    table.removeChild(oldThead);
  }

  // Remove any previous summary containers
  document.querySelectorAll('.summary-cards-container').forEach(el => el.remove());

  let pClientID = 0;
  let pSearchValue = '';
  const statusIdMap = {};

  // Initialize grand totals
  let sumInstalled = 0;
  let sumAvailable = 0;
  let sumDefective = 0;
  let sumAllocated = 0;
  let sumDispatch = 0;
  let sumBorrowed = 0;
  let sumLost = 0;
  let grandTotal = 0;

  // Group data by TerminalType
  const grouped = {};
  dataArray.forEach(item => {
    const detail = JSON.parse(item.detail_info);
    if (!grouped[detail.TerminalType]) {
      grouped[detail.TerminalType] = [];
    }
    grouped[detail.TerminalType].push(detail);
  });

  // Build rows and collect per-terminal-type totals
  const perTypeTotals = {};
  Object.keys(grouped).forEach(type => {
    const models = grouped[type];
    perTypeTotals[type] = 0;

    // Initialize subtotals per type
    let subtotalInstalled = 0;
    let subtotalAvailable = 0;
    let subtotalDefective = 0;
    let subtotalAllocated = 0;
    let subtotalDispatch = 0;
    let subtotalBorrowed = 0;
    let subtotalLost = 0;
    let subtotalTotal = 0;

    models.forEach((detail, index) => {
      if (Array.isArray(detail.Statuses)) {
        detail.Statuses.forEach(s => {
          const statusLabel = s.Status.toUpperCase();
          if (!statusIdMap[statusLabel]) {
            statusIdMap[statusLabel] = new Set();
          }
          statusIdMap[statusLabel].add(s.StatusID);
        });
      }

      subtotalInstalled += detail.TInstalled;
      subtotalAvailable += detail.TAvailable;
      subtotalDefective += detail.TDefective;
      subtotalAllocated += detail.TAllocated;
      subtotalDispatch += detail.TDispatch;
      subtotalBorrowed += detail.TBorrowed;
      subtotalLost += detail.TLost;
      subtotalTotal += detail.Total;

      sumInstalled += detail.TInstalled;
      sumAvailable += detail.TAvailable;
      sumDefective += detail.TDefective;
      sumAllocated += detail.TAllocated;
      sumDispatch += detail.TDispatch;
      sumBorrowed += detail.TBorrowed;
      sumLost += detail.TLost;
      grandTotal += detail.Total;

      perTypeTotals[type] += detail.Total;

      const FONT_SIZE = "26px";
      const tr = document.createElement('tr');
      tr.innerHTML = `
          ${index === 0 ? `<td rowspan="${models.length + 1}" class="text-start fw-bold" style="font-size:${FONT_SIZE}; background-color:#e6e6e6;">${detail.TerminalType}</td>` : ''}
          <td class="text-start" style="font-size:${FONT_SIZE};">${detail.TerminalModel}</td>
          <td class="text-primary fw-semibold" style="font-size:${FONT_SIZE};">${detail.TInstalled}</td>
          <td class="text-success fw-semibold" style="font-size:${FONT_SIZE};">${detail.TAvailable}</td>
          <td class="text-warning fw-semibold" style="font-size:${FONT_SIZE};">${detail.TDefective}</td>
          <td style="font-size:${FONT_SIZE};">${detail.TAllocated}</td>
          <td style="font-size:${FONT_SIZE};">${detail.TDispatch}</td>
          <td class="${detail.TBorrowed > 0 ? 'text-info' : ''}" style="font-size:${FONT_SIZE};">${detail.TBorrowed}</td>
          <td class="${detail.TLost > 0 ? 'text-danger fw-bold' : ''}" style="font-size:${FONT_SIZE};">${detail.TLost}</td>
          <td class="fw-bold" style="font-size:${FONT_SIZE};">${detail.Total}</td>
        `;
        tbody.appendChild(tr);
    });

    // Subtotal row
    const FONT_SIZE_TOTAL = "24px";
    const trTotal = document.createElement('tr');
    trTotal.style.backgroundColor = "#d9edf7";
    trTotal.innerHTML = `
        <td class="text-end fw-bold" colspan="1" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">TOTAL</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalInstalled}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalAvailable}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalDefective}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalAllocated}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalDispatch}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalBorrowed}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalLost}</td>
        <td class="fw-bold" style="font-size:${FONT_SIZE_TOTAL}; font-weight:bold">${subtotalTotal}</td>
      `;
      tbody.appendChild(trTotal);
  });

  // === STATUS CARDS CONTAINER ===
  const statusContainer = document.createElement('div');
  statusContainer.className = 'summary-cards-container';
  statusContainer.style.display = 'flex';
  statusContainer.style.flexWrap = 'wrap';
  statusContainer.style.gap = '15px';
  statusContainer.style.marginBottom = '15px';

  const statusCards = [
    { label: 'INSTALLED', value: sumInstalled, color: '#4caf50' },
    { label: 'AVAILABLE', value: sumAvailable, color: '#2196f3' },
    { label: 'DEFECTIVE', value: sumDefective, color: '#ff9800' },
    { label: 'ALLOCATED', value: sumAllocated, color: '#9c27b0' },
    { label: 'DISPATCH', value: sumDispatch, color: '#3f51b5' },
    { label: 'LOAN/BORROW', value: sumBorrowed, color: '#009688' },
    { label: 'LOST', value: sumLost, color: '#f44336' },
    { label: 'TOTAL', value: grandTotal, color: '#262626' },
  ];

  statusCards.forEach(card => {
    const cardDiv = document.createElement('div');
    cardDiv.style.position = 'relative';
    cardDiv.style.flex = '1 1 150px';
    cardDiv.style.backgroundColor = card.color;
    cardDiv.style.color = 'white';
    cardDiv.style.borderRadius = '8px';
    cardDiv.style.padding = '15px';
    cardDiv.style.textAlign = 'center';
    cardDiv.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
    cardDiv.style.transition = 'transform 0.2s ease, filter 0.2s ease';
    cardDiv.style.cursor = 'pointer';

    const exportBtn = document.createElement('button');
    exportBtn.title = `Export ${card.label}`;
    exportBtn.dataset.status = card.label;
    exportBtn.style.position = 'absolute';
    exportBtn.style.top = '8px';
    exportBtn.style.right = '8px';
    exportBtn.style.background = 'none';
    exportBtn.style.border = 'none';
    exportBtn.style.cursor = 'pointer';
    exportBtn.style.color = '#ffffff';
    exportBtn.style.fontSize = '26px';
    exportBtn.style.opacity = '0.9';

    if (card.label != 'TOTAL')
      exportBtn.innerHTML = `<i class="fa-solid fa-file-export"></i>`;

    exportBtn.addEventListener('click', (e) => {
      e.stopPropagation();

      const modal = document.getElementById("exportModal");
      if (modal) modal.style.display = "flex";

      const relatedStatuses = statusIdMap[card.label] || new Set();
      const statusIdString = Array.from(relatedStatuses).join(",");
      console.log(`Selected to export ${card.label} with StatusID(s): ${statusIdString}`);

      switch (statusIdString) {
        case '7': // installed
        case '2': // allocated
        case '8': // dispatch
          pClientID = getClientID();
          break;
        default:
          pClientID = 0;
          break;
      }

      pSearchValue = `${pClientID}|0|${statusIdString}|0|0|0000-00-00|0000-00-00|0|0|0`;

      setTimeout(() => {
        fetchData("View", "Active Detail Terminal", pSearchValue)
          .then(response => {
            exportResponse(response, "terminal", "Terminal Inventory Export", card.label);
          })
          .catch(error => {
            console.error("Fetch error:", error);
            alert("Failed to fetch data.");
          })
          .finally(() => {
            if (modal) modal.style.display = "none";
          });
      }, 100);
    });

    cardDiv.appendChild(exportBtn);

    const labelDiv = document.createElement('div');
    labelDiv.style.fontSize = '32px';
    labelDiv.style.fontWeight = 'bold';
    labelDiv.textContent = card.label;

    const valueDiv = document.createElement('div');
    valueDiv.style.fontSize = '52px';
    valueDiv.style.fontWeight = 'bold';
    valueDiv.textContent = card.value;

    cardDiv.appendChild(labelDiv);
    cardDiv.appendChild(valueDiv);

    statusContainer.appendChild(cardDiv);
  });

  // === TYPE CARDS CONTAINER ===
const typeContainer = document.createElement('div');
typeContainer.className = 'summary-cards-container';
typeContainer.style.display = 'flex';
typeContainer.style.flexWrap = 'wrap';
typeContainer.style.gap = '15px';
typeContainer.style.marginBottom = '25px';

Object.keys(perTypeTotals).forEach(type => {
  const cardDiv = document.createElement('div');
  cardDiv.style.position = 'relative';
  cardDiv.style.flex = '1 1 150px';
  cardDiv.style.backgroundColor = '#37474f';
  cardDiv.style.color = 'white';
  cardDiv.style.borderRadius = '8px';
  cardDiv.style.padding = '15px';
  cardDiv.style.textAlign = 'center';
  cardDiv.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
  cardDiv.style.transition = 'transform 0.2s ease, filter 0.2s ease';
  cardDiv.style.cursor = 'pointer';

  // Export Button
  const exportBtn = document.createElement('button');
  exportBtn.title = `Export ${type}`;
  exportBtn.dataset.type = type;
  exportBtn.style.position = 'absolute';
  exportBtn.style.top = '8px';
  exportBtn.style.right = '8px';
  exportBtn.style.background = 'none';
  exportBtn.style.border = 'none';
  exportBtn.style.cursor = 'pointer';
  exportBtn.style.color = '#ffffff';
  exportBtn.style.fontSize = '26px';
  exportBtn.style.opacity = '0.9';
  //exportBtn.innerHTML = `<i class="fa-solid fa-file-export"></i>`;

  exportBtn.addEventListener('click', (e) => {
    e.stopPropagation();

    const modal = document.getElementById("exportModal");
    if (modal) modal.style.display = "flex";

    // Build search string (update if needed)
    const searchValue = `0|0|0|0|0|0000-00-00|0000-00-00|0|0|0|${type}`;

    setTimeout(() => {
      fetchData("View", "Active Detail Terminal", searchValue)
        .then(response => {
          exportResponse(response, "terminal", "Terminal Inventory Export", `TYPE-${type}`);
        })
        .catch(error => {
          console.error("Fetch error:", error);
          alert("Failed to fetch data.");
        })
        .finally(() => {
          if (modal) modal.style.display = "none";
        });
    }, 100);
  });

  cardDiv.appendChild(exportBtn);

  const labelDiv = document.createElement('div');
  labelDiv.style.fontSize = '28px';
  labelDiv.style.fontWeight = 'bold';
  labelDiv.textContent = `TOTAL ${type}`;

  const valueDiv = document.createElement('div');
  valueDiv.style.fontSize = '48px';
  valueDiv.style.fontWeight = 'bold';
  valueDiv.textContent = perTypeTotals[type];

  cardDiv.appendChild(labelDiv);
  cardDiv.appendChild(valueDiv);

  typeContainer.appendChild(cardDiv);
});

table.parentNode.insertBefore(statusContainer, table);
table.parentNode.insertBefore(typeContainer, table);

  const thead = document.createElement('thead');
  thead.innerHTML = `
    <tr style="background-color:#4d4dff; color:white; font-size:24px;">
      <th>TERMINAL TYPE</th>
      <th>TERMINAL MODEL</th>
      <th>INSTALLED</th>
      <th>AVAILABLE</th>
      <th>DEFECTIVE</th>
      <th>ALLOCATED</th>
      <th>DISPATCH</th>
      <th>LOAN/BORROW</th>
      <th>LOST</th>
      <th>TOTAL</th>
    </tr>
  `;
  table.insertBefore(thead, tbody);
}

</script>

</script>

<script>
function renderSIMSummaryInventory(dataArray) {
  const tbody = document.getElementById('simsummaryinventory');
  const table = tbody.closest('table');

  // Clear tbody
  tbody.innerHTML = '';

  // Remove any existing thead
  const oldThead = table.querySelector('thead');
  if (oldThead) {
    table.removeChild(oldThead);
  }

  // Remove any previous summary container
  const existingSummary = document.querySelector('.summary-cards-container-sim');
  if (existingSummary) {
    existingSummary.remove();
  }

  // ID's
  const statusIdMap = {};
  const carrierIdMap = {};

  // Initialize totals
  let sumInstalled = 0;
  let sumAvailable = 0;
  let sumDefective = 0;
  let sumAllocated = 0;
  let sumDispatch = 0;
  let sumBorrowed = 0;
  let sumLost = 0;
  let grandTotal = 0;

  // Process rows and calculate totals
  dataArray.forEach(item => {
    const detail = JSON.parse(item.detail_info);
    sumInstalled += detail.TInstalled;
    sumAvailable += detail.TAvailable;
    sumDefective += detail.TDefective;
    sumAllocated += detail.TAllocated;
    sumDispatch += detail.TDispatch;
    sumBorrowed += detail.TBorrowed;
    sumLost += detail.TLost;
    grandTotal += detail.Total;

    const FONT_SIZE = "26px";
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="text-start fw-bold" style="font-size:${FONT_SIZE};">${detail.Carrier}</td>
      <td class="text-primary fw-semibold" style="font-size:${FONT_SIZE};">${detail.TInstalled}</td>
      <td class="text-success fw-semibold" style="font-size:${FONT_SIZE};">${detail.TAvailable}</td>
      <td class="text-warning fw-semibold" style="font-size:${FONT_SIZE};">${detail.TDefective}</td>
      <td style="font-size:${FONT_SIZE};">${detail.TAllocated}</td>
      <td style="font-size:${FONT_SIZE};">${detail.TDispatch}</td>
      <td class="${detail.TBorrowed > 0 ? 'text-info' : ''}" style="font-size:${FONT_SIZE};">${detail.TBorrowed}</td>
      <td class="${detail.TLost > 0 ? 'text-danger fw-bold' : ''}" style="font-size:${FONT_SIZE};">${detail.TLost}</td>
      <td class="fw-bold" style="font-size:${FONT_SIZE};">${detail.Total}</td>
    `;
    tbody.appendChild(tr);
  });

  // Build status cards summary
  const summaryContainer = document.createElement('div');
  summaryContainer.className = 'summary-cards-container-sim';
  summaryContainer.style.display = 'flex';
  summaryContainer.style.flexWrap = 'wrap';
  summaryContainer.style.gap = '15px';
  summaryContainer.style.marginBottom = '20px';

  const cards = [
    { label: 'INSTALLED', value: sumInstalled, color: '#4caf50' },
    { label: 'AVAILABLE', value: sumAvailable, color: '#2196f3' },
    { label: 'DEFECTIVE', value: sumDefective, color: '#ff9800' },
    { label: 'ALLOCATED', value: sumAllocated, color: '#9c27b0' },
    { label: 'DISPATCH', value: sumDispatch, color: '#3f51b5' },
    { label: 'LOAN/BORROW', value: sumBorrowed, color: '#009688' },
    { label: 'LOST', value: sumLost, color: '#f44336' },
    { label: 'TOTAL', value: grandTotal, color: '#262626' },
  ];

  cards.forEach(card => {
    const cardDiv = document.createElement('div');
    cardDiv.style.position = 'relative';
    cardDiv.style.flex = '1 1 150px';
    cardDiv.style.backgroundColor = card.color;
    cardDiv.style.color = 'white';
    cardDiv.style.borderRadius = '8px';
    cardDiv.style.padding = '15px';
    cardDiv.style.textAlign = 'center';
    cardDiv.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
    cardDiv.style.transition = 'transform 0.2s ease, filter 0.2s ease';
    cardDiv.style.cursor = 'pointer';

    // Export button
    const exportBtn = document.createElement('button');
    exportBtn.title = `Export ${card.label}`;
    exportBtn.dataset.status = card.label;
    exportBtn.style.position = 'absolute';
    exportBtn.style.top = '8px';
    exportBtn.style.right = '8px';
    exportBtn.style.background = 'none';
    exportBtn.style.border = 'none';
    exportBtn.style.cursor = 'pointer';
    exportBtn.style.color = '#ffffff';
    exportBtn.style.fontSize = '26px';
    exportBtn.style.opacity = '0.9';

    if (card.label != 'TOTAL')
      exportBtn.innerHTML = `<i class="fa-solid fa-file-export"></i>`;

    exportBtn.addEventListener('click', (e) => {
      e.stopPropagation();     
      alert("Oops... its under development.!");
      // exportResponse(dataArray, type);
    });

    cardDiv.appendChild(exportBtn);

    // Label
    const labelDiv = document.createElement('div');
    labelDiv.style.fontSize = '32px';
    labelDiv.style.fontWeight = 'bold';
    labelDiv.textContent = card.label;

    // Value
    const valueDiv = document.createElement('div');
    valueDiv.style.fontSize = '52px';
    valueDiv.style.fontWeight = 'bold';
    valueDiv.textContent = card.value;

    cardDiv.appendChild(labelDiv);
    cardDiv.appendChild(valueDiv);

    summaryContainer.appendChild(cardDiv);
  });

  // Insert cards before the table
  table.parentNode.insertBefore(summaryContainer, table);

  // Recreate thead
  const thead = document.createElement('thead');
  thead.innerHTML = `
    <tr style="background-color: #4d4dff; color:white; font-size:22px;">
      <th>CARRIER</th>
      <th>INSTALLED</th>
      <th>AVAILABLE</th>
      <th>DEFECTIVE</th>
      <th>ALLOCATED</th>
      <th>DISPATCH</th>
      <th>LOAN/BORROW</th>
      <th>LOST</th>
      <th>TOTAL</th>
    </tr>
  `;
  table.insertBefore(thead, tbody);
}

</script>

<script>
function exportResponse(dataArray, type, title, subtitle) {
  if (!Array.isArray(dataArray) || dataArray.length === 0) {
    console.error("Invalid Data Format (data missing or not array)");
    alert("No data to export.");
    return;
  }

  const rows = dataArray.map(entry => JSON.parse(entry.detail_info));
  if (rows.length === 0) {
    console.error("No rows after parsing detail_info");
    alert("No data rows to export.");
    return;
  }

  // Mappings
  const terminalHeaderMapping = {
    "TerminalSN": "SN",
    "TerminalType": "Type",
    "TerminalModel": "Model",
    "TerminalLocation": "Location",
    "Allocation": "Allocated",
    "Asset": "Asset Type",
    "PONo": "PO No.",
    "InvNo": "Invoice No.",
    "PartNo": "Part No.",
    "TerminalDeliveryDate": "Delivery Date",
    "TerminalReceiveDate": "Received Date",
    "TerminalReleasedDate": "Release Date",
    "InventoryAging": "Storage Aging(Days)",
    "StorageDurationAging": "Storage Duration Aging(Days)",
    "OperationalAging": "Operational Aging(Days)",
    "TerminalFirstInstalledDate": "1st Installed Date",
    "InstalledDate": "Merch Installed Date",
    "MerchantName": "Merchant Name",
    "MID": "MID",
    "TID": "TID",
    "Address": "Address",
    "Province": "Province",
    "Region": "Region",
    "ContactPerson": "Contact Person",
    "ContactNumber": "Contact No.",
    "OperationalStatus": "Lifecycle Status"
  };

  const simHeaderMapping = {
    "SIMNo": "SIM No.",
    "Telco": "Telco",
    "NetworkType": "Network Type",
    "PONo": "PO No.",
    "InvNo": "Invoice No.",
    "Status": "SIM Status",
    "ActivationDate": "Activation Date",
    "DeactivationDate": "Deactivation Date",
    "Allocation": "Allocated",
    "TerminalSN": "Linked Terminal SN",
    "MerchantName": "Merchant Name",
    "MID": "MID",
    "TID": "TID",
    "Province": "Province",
    "Region": "Region",
    "ContactPerson": "Contact Person",
    "ContactNumber": "Contact No."
  };

  // Select mapping
  let headerMapping;
  if (type.toLowerCase() === "terminal") {
    headerMapping = terminalHeaderMapping;
  } else if (type.toLowerCase() === "sim") {
    headerMapping = simHeaderMapping;
  } else {
    console.warn("Unknown type; defaulting to Terminal mapping.");
    headerMapping = terminalHeaderMapping;
  }

  // Build headers
  const headers = Object.keys(headerMapping)
    .filter(k => k in rows[0])
    .map(k => [k, headerMapping[k]]);

  if (headers.length === 0) {
    console.warn("No matching headers found in mapping; nothing to export.");
    alert("No fields available for export (check your mapping).");
    return;
  }

  const wb = XLSX.utils.book_new();
  const wsData = [];

  // Row 1: Title
  wsData.push([title]);
  // Row 2: Subtitle
  wsData.push([subtitle]);
  // Row 3: Empty spacer
  wsData.push([]);
  // Row 4: Headers
  wsData.push(["LINE#", ...headers.map(h => h[1].toUpperCase())]);

  // Data rows
  rows.forEach((obj, idx) => {
    wsData.push([
      idx + 1,
      ...headers.map(h => obj[h[0]])
    ]);
  });

  const ws = XLSX.utils.aoa_to_sheet(wsData);

  // Auto column widths
  ws["!cols"] = headers.map(h => ({ wch: Math.max(h[1].length, 20) }));
  ws["!cols"].unshift({ wch: 8 }); // LINE#

  // Style LINE# header
  const lineHeaderCell = ws["A4"];
  if (lineHeaderCell) {
    lineHeaderCell.s = {
      font: { bold: true },
      alignment: { horizontal: "center", vertical: "center" },
      fill: {
        patternType: "solid",
        fgColor: { rgb: "D9D9D9" }
      },
      border: {
        top: { style: "thin", color: { rgb: "000000" } },
        bottom: { style: "thin", color: { rgb: "000000" } },
        left: { style: "thin", color: { rgb: "000000" } },
        right: { style: "thin", color: { rgb: "000000" } }
      }
    };
  }

  // Style the other headers
  headers.forEach((h, idx) => {
    const colLetter = XLSX.utils.encode_col(idx + 1); // +1 because LINE# is column A
    const cellAddr = `${colLetter}4`;
    if (ws[cellAddr]) {
      ws[cellAddr].s = {
        font: { bold: true },
        alignment: { horizontal: "center", vertical: "center" },
        fill: {
          patternType: "solid",
          fgColor: { rgb: "D9D9D9" }
        },
        border: {
          top: { style: "thin", color: { rgb: "000000" } },
          bottom: { style: "thin", color: { rgb: "000000" } },
          left: { style: "thin", color: { rgb: "000000" } },
          right: { style: "thin", color: { rgb: "000000" } }
        }
      };
    }
  });

  XLSX.utils.book_append_sheet(wb, ws, "Export");

  const filename = `${loadBankCode()}_export_${type}_${subtitle}_${new Date().toISOString().slice(0,10)}.xlsx`;
  XLSX.writeFile(wb, filename);
}

</script>

<script>
  function loadBankCode()
  {
    //console.log("--loadBankCode--");
    const selectedCode = localStorage.getItem('selectedBankCode');
    //console.log("selectedCode="+selectedCode);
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

<!-- Export modal window display -->
<div id="exportModal" style="
  display:none;
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.5);
  z-index:9999;
">
  <div style="
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%, -50%);
    background:white;
    padding:30px 50px;
    border-radius:8px;
    font-size:22px;
    font-weight:bold;
    text-align:center;
  ">
    <div class="spinner" style="
      margin:0 auto 15px auto;
      border:6px solid #f3f3f3;
      border-top:6px solid #3498db;
      border-radius:50%;
      width:40px;
      height:40px;
      animation:spin 1s linear infinite;
    "></div>
    Exporting to Excel...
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