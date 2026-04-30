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
  
   </style>
  
  <!-- Custom styles for this template-->
  <link href="public/admin/css/sb-admin-2.css" rel="stylesheet">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="loadGeneralCount();
                loadServiceCount();
                loadIncomingVendorTodayCount();
                loadIncomingVendorTodayList();
                loadIncomingRegionCount();
                loadIncomingHelpDeskCount();
                loadIncomingVendorPendingDispatchCount();
                loadIncomingVendorCount();
                loadIncomingVendorPendingCount();
                GetCurrentDateTime();" id="page-top" >

    <!-- Bootstrap-->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <!-- Main Content -->
        <div id="content">

                <!-- Table logo, header -->
                  <table style="width:52%">
                    <tr>
                      <th rowspan="4"><img src="/miscastlestech/images/logo.png"></th>
                      <td><h1 class="h5 mb-2 text-black-100" id = "dashboardusername"> <?php echo $_GET['username']?> </h1></td>
                    </tr>
                    <tr>
    		        <td><h1 class="h5 mb-2 text-black-100" id = "searchby"> <?php echo $_GET['searchby']?> </h1></td>
    		        </tr>
                    <tr>
                      <td><h1 class="h5 mb-2 text-black-100" id = "CurrentDateTime"></h5></td>
                    </tr>
                    <tr>
                        <th>Server: 18.141.223.103 / miscastlestech@ecodersoftdev.com</th>
                    </tr>
                  </table>
                  <!-- Table logo, header -->
                  
                  <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ GENERAL SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "generalcount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ PENDING SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "servicecount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ DISPATCHER TODAY'S SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "vendortodaycount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ DISPATCHER TODAY'S SERVICE DETAIL ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "vendortodaylist">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ REGION PENDING SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "regioncount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ VENDOR PENDING DISPATCH SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "helpdeskcount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <tr><td><h4 class="h4 mb-1 text-blue-100">[ VENDOR PENDING DISPATCH SERVICE DETAIL ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "vendorpendingdispatchcount">
                            </tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ VENDOR PENDING SERVICE SUMMARY ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    	<tbody id = "vendorcount">
                    	</tbody>
                          </table>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                    	<tr><td><h4 class="h4 mb-1 text-blue-100">[ VENDOR PENDING SERVICE DETAIL ]</h4></td></tr>
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                    
                    	 <tbody id = "vendorpendingcount">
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
      function loadGeneralCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Completed Job Order Count List";
        var sSearchValue = "0";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
            
             
                // Main header              
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">INSTALLATION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">REPROGRAMMING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">PULL-OUT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">SERVICING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "2" + "\"" + ">REPLACEMENT</th>"
                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<tr>";
                for (i = 0; i < 10; i++)
                {
                    
                    switch (counter)
                    {
                        case 0:
                            header = "SUCCESS COUNT";
                            fontcolor = "#009933";
                        break;
                        case 1:
                            header = "NEGATIVE COUNT";
                            fontcolor = "#ff3300";
                            counter = -1;
                        break;
                    }
                    
                    html += "<th id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + header + "</th>";
                    
                    counter++;
                    
                }
                html += "</tr>";
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var TCount1 = detailInfoObject.TCount1;
                  var TCount2 = detailInfoObject.TCount2;
                  //var TCount3 = detailInfoObject.TCount3;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("TCount1:", TCount1);
                  console.log("TCount2:", TCount2);
                  //console.log("TCount3:", TCount3);
                  console.log("---------------------");
                  
                counter = 0;
                for (i = 0; i < 2; i++)
                {
                    
                    switch (counter)
                    {
                        case 0: // success count
                            header = TCount1;
                            fontcolor = "#000000";
                        break;
                        case 1: //negative count
                            header = TCount2;
                            fontcolor = "#000000";
                            counter = -1;
                        break;
                    }
                    
                    html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + header + "</strong>" + "</b>" + "</td>";
                    
                    counter++;
                    
                }
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("generalcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadGeneralCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadServiceCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Completed Job Order Count List";
        var sSearchValue = "0";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        var TSubTotal = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
            
             
                // Main header
                html += "</tr>";
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLATION SERVICE PENDING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPROGRAMMING SERVICE PENDING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PULL-OUT SERVICE PENDING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICING SERVICE PENDING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPLACEMENT SERVICE PENDING</th>"
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TOTAL SERVICE PENDING</th>"
                html += "</tr>";
                
                // Sub header
                
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var TCount1 = detailInfoObject.TCount1;
                  var TCount2 = detailInfoObject.TCount2;
                  var TCount3 = detailInfoObject.TCount3;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("TCount1:", TCount1);
                  console.log("TCount2:", TCount2);
                  console.log("TCount3:", TCount3);
                  console.log("---------------------");
                  
                  TSubTotal = 0;
                  TSubTotal+=TCount1+TCount2+TCount3;
                  
                  header = TCount3;
                  fontcolor = "#000000";
                  html += "<td id=" + "\"" + "header" + i + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + fontcolor + ">" + "<strong>" + header + "</strong>" + "</b>" + "</td>";
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("servicecount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadServiceCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingVendorTodayCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = "Incoming Job Order Count Per FE List";
        var sSearchValue = "0" + "|" + date + "|" + date;
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        var TSubTotal = 0;
        var TGrandTotal = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DISPACHERS</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLATION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPROGRAMMING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PULL-OUT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPLACEMENT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TOTAL</th>"
                html += "</tr>";
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pFEName = detailInfoObject.FEName;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullout = detailInfoObject.TPullout;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("pFEName:", pFEName);
                  console.log("pTInstallation:", pTInstallation);
                  console.log("pTReprogramming:", pTReprogramming);
                  console.log("pTPullout:", pTPullout);
                  console.log("pTServicing:", pTServicing);
                  console.log("pTReplacement:", pTReplacement);
                  console.log("---------------------");
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                TSubTotal = 0;
                 
                TInstallation+=Number(pTInstallation);
                TReprogramming+=Number(pTReprogramming);
                TPullout+=Number(pTPullout);
                TServicing+=Number(pTServicing);
                TReplacement+=Number(pTReplacement);
               
                TSubTotal+=TInstallation+TReprogramming+TPullout+TServicing+TReplacement;
                TGrandTotal+=TSubTotal;
                
                fontcolor = "#000000";
                html += "<tr>";
                html += "<td id=" + "\"" + "pFEName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pFEName + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pTInstallation" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTInstallation + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReprogramming" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReprogramming + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTPullout" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTPullout + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTServicing" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTServicing + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReplacement" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReplacement + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "TSubTotal" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#00b3b3" + ">" + "<strong>" + TSubTotal + "</strong>" + "</td>";
                html += "</tr>";
                  
                });
                
                
                // Total
                html += "<tr>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + ">" + "-GRAND TOTAL-" + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TInstallation" + "\"" + ">" + TInstallation + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReprogramming" + "\"" + ">" + TReprogramming + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TPullout" + "\"" + ">" + TPullout + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TServicing" + "\"" + ">" + TServicing + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReplacement" + "\"" + ">" + TReplacement + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TGrandTotal" + "\"" + ">" + TGrandTotal + "</td>";
                html += "</tr>";
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("vendortodaycount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingVendorTodayCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingVendorTodayList()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = "Incoming Job Order Count Per FE/Merchant List";
        var sSearchValue = "0" + "|" + getFormattedDate() + "|" + "0";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        var pLineNo = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        console.log("loadIncomingVendorTodayList,url="+url);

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
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"
                html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DISPATCHER</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SCHEDULE DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST ID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT NAME</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID | MID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CONTACT PERSON | NO.</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED AT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED BY</th>"
                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pFEName = detailInfoObject.FEName;
                  var pMerhantName = detailInfoObject.MerhantName;
                  var pProcessedAt = detailInfoObject.ProcessedAt;
                  var pProcessedBy = detailInfoObject.ProcessedBy;
                  var pIRNo = detailInfoObject.IRNo;
                  var pTID = detailInfoObject.TID;
                  var pMID = detailInfoObject.MID;
                  var pAddress = detailInfoObject.Address;
                  var pContactPerson = detailInfoObject.ContactPerson;
                  var pContactNumber = detailInfoObject.ContactNumber;
                  var pRegion = detailInfoObject.Region;
                  var pEmail = detailInfoObject.Email;
                  var pReqInstallationDate = detailInfoObject.ReqInstallationDate;
                  var pServiceReqDate = detailInfoObject.ServiceReqDate;
                  var pTDateDiff = detailInfoObject.TDateDiff;
                  
                  // Accessing properties from the parsed "detail_info" object
                  //console.log("JobType:", pJobType);
                  //console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pFEName:", pFEName);
                  //console.log("pMerhantName:", pMerhantName);
                  //console.log("pAddress:", pAddress);
                  //console.log("pContactPerson:", pContactPerson);
                  //console.log("pContactNumber:", pContactNumber);
                  //console.log("pRegion:", pRegion);
                  //console.log("pEmail:", pEmail);
                  //console.log("pReqInstallationDate:", pReqInstallationDate);
                  //console.log("pServiceReqDate:", pServiceReqDate);
                  //console.log("pTDateDiff:", pTDateDiff);
                  
                  var pJobOrderFontColor = "#000000";
    
                  switch (Number(pJobType))
                  {
                        case 1: // INSTALLATION_JOB_TYPE
                        pJobOrderFontColor = "#006600";
                        break;
                        case 4: // PULLOUT_JOB_TYPE
                        pJobOrderFontColor = "#ff3300";
                        break;
                        case 7: // REPLACEMENT_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 3: // REPROGRAMMING_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 6: // SERVICING_JOB_TYPE
                        pJobOrderFontColor = "#ff9900";
                        break;
                        default:
                        pJobOrderFontColor = "#000000";
                        break;
                  }
                 
                 /*
                 console.log("counter=", counter, ",loop=", loop);
                 console.log("pHoldName=", pHoldName, ",pFEName=", pFEName);
                 
                  if (counter > 0)
                  {
                      //pHoldName = "-";
                      counter = 0;
                      
                  }
                  else
                  {
                      pHoldName = pFEName;
                      counter = 1;
                  }
                  
                  pFEName = (pFEName != pHoldName ? pHoldName : "-");
                  */
                  
                  pLineNo++;
                  console.log("---------------------");
                  
                fontcolor = "#0000cc";
                html += "<tr>";
                html += "<td id=" + "\"" + "pLineNo" + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#737373" + ">" + "<strong>" + pLineNo + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pFEName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pFEName + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pServiceJobTypeDescription" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + pJobOrderFontColor + ">" + "<strong>" + pServiceJobTypeDescription + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pReqInstallationDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#ff3300" + ">" + pReqInstallationDate + "</td>";
                html += "<td id=" + "\"" + "pServiceReqDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#ff3300" + ">" + pServiceReqDate + "</td>";
                html += "<td id=" + "\"" + "pIRNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pIRNo + "</td>";
                html += "<td id=" + "\"" + "pMerhantName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + pMerhantName + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pTID + " | " + pMID + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pContactPerson + " | " + pContactNumber + "</td>";
                html += "<td id=" + "\"" + "pRegion" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pRegion + "</td>";
                html += "<td id=" + "\"" + "pProcessedAt" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pProcessedAt + "</td>";
                html += "<td id=" + "\"" + "pProcessedBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pProcessedBy + "</td>";
                html += "</tr>";
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("vendortodaylist").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingVendorTodayList, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingVendorCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Incoming Job Order Count Per FE List";
        var sSearchValue = "0" + "|" + "0000-00-00" + "|" + "0000-00-00";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        var TInstallation = 0;
        var TReprogramming = 0;
        var TPullout = 0;
        var TServicing = 0;
        var TReplacement = 0;
        
        var TSubTotal = 0;
        var TGrandTotal = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DISPATCHERS</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLATION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPROGRAMMING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PULL-OUT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPLACEMENT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TOTAL</th>"
                html += "</tr>";
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                
                TSubTotal = 0;
                TGrandTotal = 0;
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pFEName = detailInfoObject.FEName;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullout = detailInfoObject.TPullout;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("pFEName:", pFEName);
                  console.log("pTInstallation:", pTInstallation);
                  console.log("pTReprogramming:", pTReprogramming);
                  console.log("pTPullout:", pTPullout);
                  console.log("pTServicing:", pTServicing);
                  console.log("pTReplacement:", pTReplacement);
                  console.log("---------------------");
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                TSubTotal = 0;
                
                TInstallation+=Number(pTInstallation);
                TReprogramming+=Number(pTReprogramming);
                TPullout+=Number(pTPullout);
                TServicing+=Number(pTServicing);
                TReplacement+=Number(pTReplacement);
                
                TSubTotal+=TInstallation+TReprogramming+TPullout+TServicing+TReplacement;
                TGrandTotal+=TSubTotal;
                  
                fontcolor = "#000000";
                html += "<tr>";
                html += "<td id=" + "\"" + "pFEName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pFEName + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pTInstallation" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTInstallation + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReprogramming" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReprogramming + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTPullout" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTPullout + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTServicing" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTServicing + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReplacement" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReplacement + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "TSubTotal" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#00b3b3" + ">" + "<strong>" + TSubTotal + "</strong>" + "</td>";
                html += "</tr>";
                  
                });
                
                // Total
                html += "<tr>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + ">" + "-GRAND TOTAL-" + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TInstallation" + "\"" + ">" + TInstallation + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReprogramming" + "\"" + ">" + TReprogramming + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TPullout" + "\"" + ">" + TPullout + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TServicing" + "\"" + ">" + TServicing + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReplacement" + "\"" + ">" + TReplacement + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TGrandTotal" + "\"" + ">" + TGrandTotal + "</td>";
                html += "</tr>";
              
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("vendorcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingVendorCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingRegionCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Incoming Job Order Count Per Region List";
        var sSearchValue = "0";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        var TSubTotal=0;
        var TGrandTotal=0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGION</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLATION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPROGRAMMING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PULL-OUT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPLACEMENT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TOTAL</th>"
                html += "</tr>";
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pRegion = detailInfoObject.Region;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullout = detailInfoObject.TPullout;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("pFEName:", pFEName);
                  console.log("pTInstallation:", pTInstallation);
                  console.log("pTReprogramming:", pTReprogramming);
                  console.log("pTPullout:", pTPullout);
                  console.log("pTServicing:", pTServicing);
                  console.log("pTReplacement:", pTReplacement);
                  console.log("---------------------");
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                TSubTotal = 0;
                
                TInstallation+=Number(pTInstallation);
                TReprogramming+=Number(pTReprogramming);
                TPullout+=Number(pTPullout);
                TServicing+=Number(pTServicing);
                TReplacement+=Number(pTReplacement);
             
                TSubTotal+=TInstallation+TReprogramming+TPullout+TServicing+TReplacement;
                TGrandTotal+=TSubTotal;
                
                fontcolor = "#000000";
                html += "<tr>";
                html += "<td id=" + "\"" + "pRegion" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pRegion + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pTInstallation" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTInstallation + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReprogramming" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReprogramming + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTPullout" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTPullout + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTServicing" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTServicing + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReplacement" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReplacement + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "TSubTotal" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#00b3b3" + ">" + "<strong>" + TSubTotal + "</strong>" + "</td>";
                html += "</tr>";
                  
                });
               
                // Total
                html += "<tr>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + ">" + "-GRAND TOTAL-" + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TInstallation" + "\"" + ">" + TInstallation + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReprogramming" + "\"" + ">" + TReprogramming + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TPullout" + "\"" + ">" + TPullout + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TServicing" + "\"" + ">" + TServicing + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReplacement" + "\"" + ">" + TReplacement + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TGrandTotal" + "\"" + ">" + TGrandTotal + "</td>";
                html += "</tr>";
                
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("regioncount").innerHTML = html;
                
              }
              else
              // Total
                html += "<tr>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + ">" + "-GRAND TOTAL-" + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TInstallation" + "\"" + ">" + TInstallation + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReprogramming" + "\"" + ">" + TReprogramming + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TPullout" + "\"" + ">" + TPullout + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TServicing" + "\"" + ">" + TServicing + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReplacement" + "\"" + ">" + TReplacement + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TGrandTotal" + "\"" + ">" + TGrandTotal + "</td>";
                html += "</tr>";
                
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingRegionCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingHelpDeskCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var sSearchBy = "Incoming Job Order Count Per HelpDesk List";
        var sSearchValue = "0";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        
        var TInstallation = 0;
        var TReprogramming = 0;
        var TPullout = 0;
        var TServicing = 0;
        var TReplacement = 0;
        
        var TSubTotal=0;
        var TGrandTotal=0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED BY</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">INSTALLATION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPROGRAMMING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PULL-OUT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REPLACEMENT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TOTAL</th>"
                html += "</tr>";
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  //var pFEName = detailInfoObject.FEName;
                  var pProcessedBy = detailInfoObject.ProcessedBy;
                  var pTInstallation = detailInfoObject.TInstallation;
                  var pTReprogramming = detailInfoObject.TReprogramming;
                  var pTPullout = detailInfoObject.TPullout;
                  var pTServicing = detailInfoObject.TServicing;
                  var pTReplacement = detailInfoObject.TReplacement;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  //console.log("pFEName:", pFEName);
                  console.log("pProcessedBy:", pProcessedBy);
                  console.log("pTInstallation:", pTInstallation);
                  console.log("pTReprogramming:", pTReprogramming);
                  console.log("pTPullout:", pTPullout);
                  console.log("pTServicing:", pTServicing);
                  console.log("pTReplacement:", pTReplacement);
                  console.log("---------------------");
                
                TInstallation=0;
                TReprogramming=0;
                TPullout=0;
                TServicing=0;
                TReplacement=0;
                TSubTotal = 0;
                
                TInstallation+=Number(pTInstallation);
                TReprogramming+=Number(pTReprogramming);
                TPullout+=Number(pTPullout);
                TServicing+=Number(pTServicing);
                TReplacement+=Number(pTReplacement);
                
                TSubTotal+=TInstallation+TReprogramming+TPullout+TServicing+TReplacement;
                TGrandTotal+=TSubTotal;
                  
                fontcolor = "#000000";
                html += "<tr>";
                html += "<td id=" + "\"" + "pProcessedBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pProcessedBy + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pTInstallation" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTInstallation + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReprogramming" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReprogramming + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTPullout" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTPullout + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTServicing" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTServicing + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pTReplacement" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTReplacement + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "TSubTotal" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#00b3b3" + ">" + "<strong>" + TSubTotal + "</strong>" + "</td>";
                html += "</tr>";
                  
                });
                
                // Total
                html += "<tr>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + ">" + "-GRAND TOTAL-" + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TInstallation" + "\"" + ">" + TInstallation + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReprogramming" + "\"" + ">" + TReprogramming + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TPullout" + "\"" + ">" + TPullout + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TServicing" + "\"" + ">" + TServicing + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TReplacement" + "\"" + ">" + TReplacement + "</td>";
                html += "<td class=" + "\""+ "m-0 font-weight-bold text" + "\"" + " " +"id=" + "\"" + "TGrandTotal" + "\"" + ">" + TGrandTotal + "</td>";
                html += "</tr>";
              
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("helpdeskcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingHelpDeskCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  
  <script type = "text/javascript">
      function loadIncomingVendorPendingCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = "Incoming Job Order Count Per FE/Merchant List";
        var sSearchValue = "0" + "|" + getFormattedDate() + "|" + "1";
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        var pLineNo = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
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
                
                html += "<table>";
                html += "<thead>";
                
                // Main header
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">DISPATCHERS</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SCHEDULE DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST ID</th>"
                html +="<th style="+ "\"" + "width:5.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + "># OF DAY(S) PENDING</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT NAME</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID | MID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CONTACT PERSON | NO.</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED AT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED BY</th>"
                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pFEName = detailInfoObject.FEName;
                  var pMerhantName = detailInfoObject.MerhantName;
                  var pProcessedAt = detailInfoObject.ProcessedAt;
                  var pProcessedBy = detailInfoObject.ProcessedBy;
                  var pIRNo = detailInfoObject.IRNo;
                  var pTID = detailInfoObject.TID;
                  var pMID = detailInfoObject.MID;
                  var pAddress = detailInfoObject.Address;
                  var pContactPerson = detailInfoObject.ContactPerson;
                  var pContactNumber = detailInfoObject.ContactNumber;
                  var pRegion = detailInfoObject.Region;
                  var pEmail = detailInfoObject.Email;
                  var pReqInstallationDate = detailInfoObject.ReqInstallationDate;
                  var pServiceReqDate = detailInfoObject.ServiceReqDate;
                  var pTDateDiff = detailInfoObject.TDateDiff;
                  
                  // Accessing properties from the parsed "detail_info" object
                  console.log("JobType:", pJobType);
                  console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("pFEName:", pFEName);
                  console.log("pMerhantName:", pMerhantName);
                  console.log("pProcessedBy:", pProcessedBy);
                  console.log("pAddress:", pAddress);
                  console.log("pContactPerson:", pContactPerson);
                  console.log("pContactNumber:", pContactNumber);
                  console.log("pRegion:", pRegion);
                  console.log("pEmail:", pEmail);
                  console.log("pReqInstallationDate:", pReqInstallationDate);
                  console.log("pServiceReqDate:", pServiceReqDate);
                  console.log("pTDateDiff:", pTDateDiff);
                  
                  var pJobOrderFontColor = "#000000";
    
                  switch (Number(pJobType))
                  {
                        case 1: // INSTALLATION_JOB_TYPE
                        pJobOrderFontColor = "#006600";
                        break;
                        case 4: // PULLOUT_JOB_TYPE
                        pJobOrderFontColor = "#ff3300";
                        break;
                        case 7: // REPLACEMENT_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 3: // REPROGRAMMING_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 6: // SERVICING_JOB_TYPE
                        pJobOrderFontColor = "#ff9900";
                        break;
                        default:
                        pJobOrderFontColor = "#000000";
                        break;
                  }
                  
                  pLineNo++;
                  //var pFEName = pLineNo + " > " + pFEName;
                  console.log("---------------------");
                  
                fontcolor = "#0000cc";
                html += "<tr>";
                html += "<td id=" + "\"" + "pLineNo" + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#737373" + ">" + "<strong>" + pLineNo + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pFEName" + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pFEName + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pServiceJobTypeDescription" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + pJobOrderFontColor + ">" + "<strong>" + pServiceJobTypeDescription + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pReqInstallationDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#ff3300" + ">" + pReqInstallationDate + "</td>";
                html += "<td id=" + "\"" + "pServiceReqDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#59b300" + ">" + pServiceReqDate + "</td>";
                html += "<td id=" + "\"" + "pIRNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pIRNo + "</td>";
                html += "<td id=" + "\"" + "pTDateDiff" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTDateDiff + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pMerhantName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + pMerhantName + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pTID + " | " + pMID + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pContactPerson + " | " + pContactNumber + "</td>";
                html += "<td id=" + "\"" + "pRegion" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pRegion + "</td>";
                html += "<td id=" + "\"" + "pProcessedAt" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + pProcessedAt + "</td>"; 
                html += "<td id=" + "\"" + "pProcessedBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + pProcessedBy + "</td>";            
                html += "</tr>";
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("vendorpendingcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingVendorPendingCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
  </script>
  
  <script type = "text/javascript">
      function loadIncomingVendorPendingDispatchCount()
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
        var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var sSearchBy = "Incoming Job Order Count Per HelpDesk/Merchant List";
        var sSearchValue = "0" + "|" + date;
        var jsonData;
        var counter;
        var header;
        var fontcolor;
        var pLineNo = 0;
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy="+sSearchBy+"&p_SearchValue="+sSearchValue+"&action=ViewAdvanceDetail";
      
        //alert("url="+url);
        //console.log("loadGeneralCount,url="+url);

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
                //html += "<tr>";
                //html +="<th style="+ "\"" + "width:6.25%" + "\"" + "\"" + ">-- INCOMING SERVICE --</th>"            
                //html += "</tr>";
                
                // Main header
                html += "<tr>";
                html +="<th style="+ "\"" + "width:1.50%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">LINE#</th>"
                html +="<th style="+ "\"" + "width:8.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TEMPORARY DISPATCHER</th>"            
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SERVICE TYPE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">SCHEDULE DATE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REQUEST ID</th>"
                html +="<th style="+ "\"" + "width:5.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + "># OF DAY(S) SCHEDULE</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">MERCHANT NAME</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">TID | MID</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">CONTACT PERSON | NO.</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">REGION</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED AT</th>"
                html +="<th style="+ "\"" + "width:6.25%" + "\"" + " colspan=" + "\"" + "1" + "\"" + ">PROCESSED BY</th>"
                html += "</tr>";
                
                // Sub header
                counter = 0;
                html += "<thead>";
                
                // Data
                html += "<tbody style=" + "\"" + "font-size: 30px"+ "\"" + ";>";
                html += "<tr>";
                  
                 // Looping through the array and parsing the "detail_info" property
                 dataArray.forEach(function(item) {
                  // Parse the "detail_info" property as JSON
                  var detailInfoObject = JSON.parse(item.detail_info);
                
                  var pJobType = detailInfoObject.JobType;
                  var pServiceJobTypeDescription = detailInfoObject.ServiceJobTypeDescription;
                  var pFEName = detailInfoObject.FEName;
                  var pMerhantName = detailInfoObject.MerhantName;
                  var pProcessedAt = detailInfoObject.ProcessedAt;
                  var pProcessedBy = detailInfoObject.ProcessedBy;
                  var pIRNo = detailInfoObject.IRNo;
                  var pTID = detailInfoObject.TID;
                  var pMID = detailInfoObject.MID;
                  var pAddress = detailInfoObject.Address;
                  var pContactPerson = detailInfoObject.ContactPerson;
                  var pContactNumber = detailInfoObject.ContactNumber;
                  var pRegion = detailInfoObject.Region;
                  var pEmail = detailInfoObject.Email;
                  var pReqInstallationDate = detailInfoObject.ReqInstallationDate;
                  var pServiceReqDate = detailInfoObject.ServiceReqDate;
                  var pTDateDiff = detailInfoObject.TDateDiff;
                  
                  // Accessing properties from the parsed "detail_info" object
                  //console.log("JobType:", pJobType);
                  //console.log("ServiceJobTypeDescription:", pServiceJobTypeDescription);
                  console.log("pFEName:", pFEName);
                  //console.log("pMerhantName:", pMerhantName);
                  //console.log("pAddress:", pAddress);
                  //console.log("pContactPerson:", pContactPerson);
                  //console.log("pContactNumber:", pContactNumber);
                  //console.log("pRegion:", pRegion);
                  //console.log("pEmail:", pEmail);
                  //console.log("pReqInstallationDate:", pReqInstallationDate);
                  //console.log("pServiceReqDate:", pServiceReqDate);
                  //console.log("pTDateDiff:", pTDateDiff);
                  
                  var pJobOrderFontColor = "#000000";
    
                  switch (Number(pJobType))
                  {
                        case 1: // INSTALLATION_JOB_TYPE
                        pJobOrderFontColor = "#006600";
                        break;
                        case 4: // PULLOUT_JOB_TYPE
                        pJobOrderFontColor = "#ff3300";
                        break;
                        case 7: // REPLACEMENT_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 3: // REPROGRAMMING_JOB_TYPE
                        pJobOrderFontColor = "#9900cc";
                        break;
                        case 6: // SERVICING_JOB_TYPE
                        pJobOrderFontColor = "#ff9900";
                        break;
                        default:
                        pJobOrderFontColor = "#000000";
                        break;
                  }
                 
                 /*
                 console.log("counter=", counter, ",loop=", loop);
                 console.log("pHoldName=", pHoldName, ",pFEName=", pFEName);
                 
                  if (counter > 0)
                  {
                      //pHoldName = "-";
                      counter = 0;
                      
                  }
                  else
                  {
                      pHoldName = pFEName;
                      counter = 1;
                  }
                  
                  pFEName = (pFEName != pHoldName ? pHoldName : "-");
                  */
                  
                  pLineNo++;
                  console.log("---------------------");
                  
                fontcolor = "#0000cc";
                html += "<tr>";
                html += "<td id=" + "\"" + "pLineNo" + "\"" + " align=" +  "\"" + "text-align:left" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#737373" + ">" + "<strong>" + pLineNo + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pFEName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<b>" + "<font color=" + "#000000" + ">" + "<strong>" + pFEName + "</strong>" + "</b>" + "</td>";
                html += "<td id=" + "\"" + "pServiceJobTypeDescription" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + pJobOrderFontColor + ">" + "<strong>" + pServiceJobTypeDescription + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pReqInstallationDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#ff3300" + ">" + pReqInstallationDate + "</td>";
                html += "<td id=" + "\"" + "pServiceReqDate" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#59b300" + ">" + pServiceReqDate + "</td>";
                html += "<td id=" + "\"" + "pIRNo" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pIRNo + "</td>";
                html += "<td id=" + "\"" + "pTDateDiff" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + "<strong>" + pTDateDiff + "</strong>" + "</td>";
                html += "<td id=" + "\"" + "pMerhantName" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + "#9900cc" + ">" + pMerhantName + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pTID + " | " + pMID + "</td>";
                html += "<td id=" + "\"" + "pContactPerson" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pContactPerson + " | " + pContactNumber + "</td>";
                html += "<td id=" + "\"" + "pRegion" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pRegion + "</td>";
                html += "<td id=" + "\"" + "pProcessedAt" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pProcessedAt + "</td>";
                html += "<td id=" + "\"" + "pProcessedBy" + "\"" + " align=" +  "\"" + "text-align:center" + "\"" + "style=" + "\"" + "" + "\"" + ">" + "<font color=" + fontcolor + ">" + pProcessedBy + "</td>";
                html += "</tr>";
                  
                });
               
                html += "</tr>";
                html += "</tbody>";
                html += "</table>";
                 
                 document.getElementById("vendorpendingdispatchcount").innerHTML = html;
                
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
      
      setInterval(loadIncomingVendorPendingDispatchCount, 180000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
      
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
    
    function gerRefreshRate() {
    let pOutValue = "";

    pOutValue = 180000;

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
    
    

</script>

<!-- Footer -->
<footer class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
    <span>Copyright &copy; Castles Technology-PH. All Rights Reserved Jan 2024</span>
    <br></br>
    <span>Develop By: Stephen Dumili, (+63)9278644531</span>
  </div>
</div>
</footer>
<!-- End of Footer -->
      
</body>

</html>