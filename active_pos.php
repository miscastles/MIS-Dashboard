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
    transform: scale(0.6); /* Scales down to 60% */
    transform-origin: top left; /* Ensures scaling starts from the top-left corner */
    width: 166.67%; /* Compensates for the scale-down */
  }

  </style>
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="goToLogIn();
              hideHeader();              
              loadActiveTerminalCount();                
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
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1" style="color: black; font-weight: bold;">ACTIVE POS TERMINAL</h4>
                              </td>
                            </tr>    
                          </div>                  	    
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">                          
                    	      <tbody id = "activeterminalcount">
                    	      </tbody>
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
          let refreshRateInSeconds = 30; //seconds
          // Convert to milliseconds and return
        return refreshRateInSeconds * 1000;
      }
  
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
        var sSearchValue = "21|18|7|0|0|0000-00-00|0000-00-00";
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
                html += '<tr style="background-color: #808080; color:white;">';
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
                  console.log("counter="+counter+",pIDs="+pIDs);  
                  console.log("counter="+counter+",pInfo="+pInfo);
                  console.log("--------------------------------");

                  html += "<tr>";
                  fontcolor = "#595959";
                  fontsize = "<h1 style=" + "\"" + " font-size: 22px;" + "\"" + ">" + TerminalType + "</h1>";
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  fontcolor = "#737373";
                  fontsize = "<h1 style=" + "\"" + " font-size: 22px;" + "\"" + ">" + TerminalModel + "</h1>";
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  //fontcolor = "#006fe6";
                  //fontsize = "<h1 style=" + "\"" + " font-size: 22px;" + "\"" + ">" + TCount + "</h1>";
                  //html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + fontsize + "</strong>" + "</b>" + "</td>";
                  
                  pUrl ="/miscastlestech/active_pos_detail.php?username=eFSR Management System(Castles-PH)";
                  pCategory = holdTerminalModel;
                  pFilter = holdTerminalType;
                  pTitle = "ACTIVE POS TEMINAL";
                  pSearchBy = "Active Detail Terminal";
                  pSearchValue = `${getClientID("")}|18|7|${pIDs}|0000-00-00|0000-00-00|0|0|0`;
                  pLink = `${pUrl}&searchby=${pSearchBy}&searchvalue=${pSearchValue}&userkey=ktvj8umxm33qgamt9a&department=[NOT%20SPECIFIED]&client=${loadBankCode()}&jobtype=${pFilter}&category=${TerminalModel}&title=${pTitle}&tcount=${TCount}`;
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