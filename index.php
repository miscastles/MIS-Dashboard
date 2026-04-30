<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="refresh" content="360">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Castles - MIS System</title>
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

<body onload="loadTerminalType();loadRegion();loadClient();GetCurrentDateTime();" id="page-top" >

    <!-- Bootstrap-->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <!-- Main Content -->
        <div id="content">

                <!-- DataTales -->
                <div class="card shadow mb-4">
                  <div class="card-header py-3">
                    <h5 class="h5 mb-2 text-gray-800" id = "dashboardusername"> <?php echo $_GET['username']?> </h5>
                    <!-- <h5 class="h5 mb-2 text-gray-800" id = "dashboarduserkey"> <?php echo $_GET['userkey']?> </h5> -->
                    <h1 class="h5 mb-2 text-gray-800" id = "CurrentDateTime"></h1>
                  </div>
                  
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                        <thead class="thead-dark">
                          <tr>
                            <th style="width: 6.25%">Terminal Type</th>
                            <th style="width: 6.25%">Terminal Model</th>
                            <th style="width: 6.25%">Begining Stock</th>
                            <th style="width: 6.25%">Available Stock</th>
                            <!--<th style="width: 6.25%">Installation Request</th> -->
                            <th style="width: 6.25%">Total Installed</th>
                            <th style="width: 6.25%">Total Allocated</th>
                            <th style="width: 6.25%">Total Dispatch</th>
                            <th style="width: 6.25%">Total Within TAT</th>
							 <th style="width: 6.25%">Total Beyond TAT</th>
                            <th style="width: 6.25%">Negative Installation</th>
                            <th style="width: 6.25%">Total For Repair</th>
                            <th style="width: 6.25%">Total Loan/ Borrow</th>
                            <th style="width: 6.25%">Defective Units</th>
                            <th style="width: 6.25%">Last Month Installed</th>
                        	<th style="width: 6.25%">This Month Installed</th>
                          </tr>
                        </thead>
                        <tbody id = "terminaltypedata">
                        </tbody>
                      </table>
                    </div>
                </div>
          </div>

        <div class="split left">
          <div class="leftColumn">
              <div class="card shadow mb-4">
              <div class="card-header py-3">
                <h5 class="m-0 font-weight-bold text-primary">Record per - REGION</h5>
              </div>
              <div class="card-body" height="100%">
                <div class="table-responsive">
                  <table class="table text-center table-sm table-striped table-bordered" height="100%" cellspacing="0">
                  <thead class="thead-dark">
                      <tr>
                        <th style="width: 10%">Region List</th>
                        <th style="width: 10%">Installation Request</th>
                        <th style="width: 10%">Total Allocated</th>
                        <th style="width: 10%">Total Dispatch</th>
                        <th style="width: 10%">Total Installed</th>
                        <th style="width: 10%">Within TAT</th>
						<th style="width: 10%">Beyond TAT</th>
                        <th style="width: 10%">Negative Installation</th>
                        <th style="width: 10%">Last Month Installed</th>
                        <th style="width: 10%">This Month Installed</th>
                      </tr>
                    </thead>
                    <tbody id = "regiondata">
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="split right">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h5 class="m-0 font-weight-bold text-primary">Record per - CLIENT</h5>
                </div>
                <div class="card-body" height="100%">
                  <div class="table-responsive">
                    <table class="table table-sm text-center table-striped table-bordered" height="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                          <th style="width: 10%">Client Listing</th>
                          <th style="width: 10%">Installation Request</th>
                          <th style="width: 10%">Total Allocated</th>
                          <th style="width: 10%">Total Dispatch</th>
                          <th style="width: 10%">Total Installed</th>
                          <th style="width: 10%">Within TAT</th>
                          <th style="width: 10%">Beyond TAT</th>
                          <th style="width: 10%">Negative Installation</th>
                          <th style="width: 10%">Last Month Installed</th>
                          <th style="width: 10%">This Month Installed</th>
                        </tr>
                      </thead>
                      <tbody id = "clientdata">
                      </tbody>
                    </table>
                  </div>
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
      function loadTerminalType()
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
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=ForDashboard&p_SearchValue=" + sUserName + "&action=ViewTerminalTypeForDashboard";

        //alert("url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;

        xhttp.onload = function()
        {
              data = JSON.parse(xhttp.responseText);

              if (this.readyState == 4 && this.status == 200)
              {
                data = JSON.parse(xhttp.responseText);
                console.log("xhttp.responseText="+xhttp.responseText);

                for (i = 0; i < data.length; i++)
                {
                    var sTypeDescription = data[i].TypeDescription;
                    var sModelDescription = data[i].ModelDescription;
                    var sTOriginalStock = data[i].TOriginalStock;
                    //var sTAvailableStock = data[i].TAvailableStock;
                    var sTAvailableStock = 0;
                    var sTInstalled = data[i].TInstalled;
                    var sTAllocated = data[i].TAllocated;
                    var sTDispatch = data[i].TDispatch;
                    var sTWithinTAT = 0;
                    var sTBeyondTAT = 0;
                    var sTNegative = data[i].TNegative;
                    var sTRepair = data[i].TRepair;
                    var sTLoanBorrow = data[i].TLoanBorrow;
                    var sTDefective = data[i].TDefective;
                    var sTLastMonthInstalled = data[i].TLastMonthInstalled;
                    var sTThisMonthInstalled = data[i].TThisMonthInstalled;

                    sTAvailableStock = sTOriginalStock - sTInstalled;

                    html += "<tr>";
                    html += "<td id=" + "\"" + "TypeDescription" + i + "\"" + ">" + sTypeDescription + "</td>";
                    html += "<td id=" + "\"" + "ModelDescription" + i + "\"" + ">" + sModelDescription + "</td>";
                    html += "<td id=" + "\"" + "TOriginalStock" + i + "\"" + ">" + sTOriginalStock + "</td>";
                    html += "<td id=" + "\"" + "TAvailableStock" + i + "\"" + ">" + sTAvailableStock + "</td>";
                    //html += "<td id=" + "\"" + "TAvailable" + i + "\"" + ">" + sTAvailable + "</td>";
                    html += "<td id=" + "\"" + "TInstalled" + i + "\"" + ">" + sTInstalled + "</td>";
                    html += "<td id=" + "\"" + "TAllocated" + i + "\"" + ">" + sTAllocated + "</td>";
                    html += "<td id=" + "\"" + "TDispatch" + i + "\"" + ">" + sTDispatch + "</td>";
                    html += "<td id=" + "\"" + "TWithinTAT" + i + "\"" + ">" + sTWithinTAT + "</td>";
                    html += "<td id=" + "\"" + "TBeyondTAT" + i + "\"" + ">" + sTBeyondTAT + "</td>";
                    html += "<td id=" + "\"" + "TNegative" + i + "\"" + ">" + sTNegative + "</td>";
                    html += "<td id=" + "\"" + "TRepair" + i + "\"" + ">" + sTRepair + "</td>";
                    html += "<td id=" + "\"" + "TLoanBorrow" + i + "\"" + ">" + sTLoanBorrow + "</td>";
                    html += "<td id=" + "\"" + "TDefective" + i + "\"" + ">" + sTDefective + "</td>";
                    html += "<td id=" + "\"" + "TLastMonthInstalled" + i + "\"" + ">" + sTLastMonthInstalled + "</td>";
                    html += "<td id=" + "\"" + "TThisMonthInstalled" + i + "\"" + ">" + sTThisMonthInstalled + "</td>";
                    html += "</tr>";

                }

                //console.log("Hello="+html);
                document.getElementById("terminaltypedata").innerHTML = html;

                  var iTOriginalStock = 0;
                  var iTAvailableStock = 0;
                  //var iTAvailable = 0;
                  var iTInstalled = 0;
                  var iTAllocated = 0;
                  var iTDispatch = 0;
                  var iTWithinTAT = 0;
                  var iTBeyondTAT = 0;
                  var iTNegative = 0;
                  var iTRepair = 0;
                  var iTLoanBorrow = 0;
                  var iTDefective = 0;
                  var iTLastMonthInstalled = 0;
                  var iTThisMonthInstalled = 0;
                  for (i = 0; i < data.length; i++)
                  {
                    iTOriginalStock+= Number(document.getElementById("TOriginalStock" + i).innerHTML);
                    iTAvailableStock+= Number(document.getElementById("TAvailableStock" + i).innerHTML);
                    //iTAvailable+= Number(document.getElementById("TAvailable" + i).innerHTML);
                    iTInstalled+= Number(document.getElementById("TInstalled" + i).innerHTML);
                    iTAllocated+= Number(document.getElementById("TAllocated" + i).innerHTML);
                    iTDispatch+= Number(document.getElementById("TDispatch" + i).innerHTML);
                    iTWithinTAT+= Number(document.getElementById("TWithinTAT" + i).innerHTML);
                    iTBeyondTAT+= Number(document.getElementById("TBeyondTAT" + i).innerHTML);
                    iTNegative+= Number(document.getElementById("TNegative" + i).innerHTML);
                    iTRepair+= Number(document.getElementById("TRepair" + i).innerHTML);
                    iTLoanBorrow+= Number(document.getElementById("TLoanBorrow" + i).innerHTML);
                    iTDefective+= Number(document.getElementById("TDefective" + i).innerHTML);
                    iTLastMonthInstalled+= Number(document.getElementById("TLastMonthInstalled" + i).innerHTML);
                    iTThisMonthInstalled+= Number(document.getElementById("TThisMonthInstalled" + i).innerHTML);
                  }
    
    		      iTAvailable = iTOriginalStock - iTInstalled;
    		      
                  // Total
                  html += "<tr>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "TOTAL" + "</td>";
                  html += "<td>" + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TOriginalStock" + "\"" + ">" + iTOriginalStock + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TAvailableStock" + "\"" + ">" + iTAvailableStock + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "iTInstalled" + "\"" + ">" + iTInstalled + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TAllocated" + "\"" + ">" + iTAllocated + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TDispatch" + "\"" + ">" + iTDispatch + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TWithinTAT" + "\"" + ">" + iTWithinTAT + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TBeyondTAT" + "\"" + ">" + iTBeyondTAT + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TNegative" + "\"" + ">" + iTNegative + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TRepair" + "\"" + ">" + iTRepair + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TLoanBorrow" + "\"" + ">" + iTLoanBorrow + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TDefective" + "\"" + ">" + iTDefective + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TLastMonthInstalled" + "\"" + ">" + iTLastMonthInstalled + "</td>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "\"" + "TThisMonthInstalled" + "\"" + ">" + iTThisMonthInstalled + "</td>";
                  html += "</tr>";
                  
                  // Button (View Detail)
                  html += "<tr>";
                  html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "" + "</td>";
                  html += "<td>" + "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTOriginalStock" + "\""+ " onclick=" + "\""+ "ShowDetail('ORIGINALSTOCK')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTAvailableStock" + "\""+ " onclick=" + "\""+ "ShowDetail('AVAILABLESTOCK')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTInstalled" + "\""+ " onclick=" + "\""+ "ShowDetail('INSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTAllocated" + "\""+ " onclick=" + "\""+ "ShowDetail('ALLOCATED')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTDispatch" + "\""+ " onclick=" + "\""+ "ShowDetail('DISPATCH')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTWithinTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('WITHINTAT')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTBeyondTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('BEYONDTAT')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTNegative" + "\""+ " onclick=" + "\""+ "ShowDetail('NEGATIVE')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTRepair" + "\""+ " onclick=" + "\""+ "ShowDetail('REPAIR')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTLoanBorrow" + "\""+ " onclick=" + "\""+ "ShowDetail('LOANBORROW')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTDefective" + "\""+ " onclick=" + "\""+ "ShowDetail('DEFECTIVE')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTLastMonthInstalled" + "\""+ " onclick=" + "\""+ "ShowDetail('LASTMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";
                  
                  html += "<td>";
                  html += "<button id=" + "\""+ "iTThisMonthInstalled" + "\""+ " onclick=" + "\""+ "ShowDetail('THISMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
                  html += "</td>";

                  html += "</tr>";
                            
                //alert("region:html="+html);
                console.log("loadTerminalType, html="+html);
                document.getElementById("terminaltypedata").innerHTML = html;
              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }
  </script>

  <script type = "text/javascript">
    function loadClient()
    {
      var xhttp;
      var url;
      const username = "miscastlestech@ecodersoftdev.com";
      const password = "ktvj8umxm33qgamt9a";
      const apikey = "77b10e301b4b426d17a793edc9894d62";
      var sCount;
      var i;
      var x;
      var data;
      var html;

      var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
      //var sUserKey = document.getElementById("dashboarduserkey").innerHTML.trim();

      html = "";
      url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=ForDashboard&p_SearchValue=" + sUserName + "&action=ViewClientForDashboard";

      //alert("url="+url);

      xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function()
      {

        if (this.readyState == 4 && this.status == 200)
        {
            data = JSON.parse(xhttp.responseText);

            for (i = 0; i < data.length; i++)
            {
                var sID = data[i].ParticularID;
                var sClientName = data[i].Name;
                var sTAvailable = data[i].TAvailable;
                var sTAllocated = data[i].TAllocated;
                var sTDispatch = data[i].TDispatch;
                var sTInstalled = data[i].TInstalled;
                var sTWithinTAT = 0;
                var sTBeyondTAT = 0;
                var sTNegative = data[i].TNegative;
                var sTInstalledLastMonth = data[i].TInstalledLastMonth;
                var sTInstalledThisMonth = data[i].TInstalledThisMonth;

                html += "<tr>";
                html += "<td id=" + "\"" + "ClientName" + i + "\"" + ">" + sClientName + "</td>";
                html += "<td id=" + "\"" + "ClientCountAvailable" + i + "\"" + ">" + sTAvailable + "</td>";
                html += "<td id=" + "\"" + "ClientCountAllocation" + i + "\"" + ">" + sTAllocated + "</td>";
                html += "<td id=" + "\"" + "ClientCountDispatch" + i + "\"" + ">" + sTDispatch + "</td>";
                html += "<td id=" + "\"" + "ClientCountInstalled" + i + "\"" + ">" + sTInstalled + "</td>";
                html += "<td id=" + "\"" + "ClientCountWithinTAT" + i + "\"" + ">" + sTWithinTAT + "</td>";
                html += "<td id=" + "\"" + "ClientCountBeyondTAT" + i + "\"" + ">" + sTBeyondTAT + "</td>";
                html += "<td id=" + "\"" + "ClientCountNegative" + i + "\"" + ">" + sTNegative + "</td>";
                html += "<td id=" + "\"" + "ClientCountInstalledLastMonth" + i + "\"" + ">" + sTInstalledLastMonth + "</td>";
                html += "<td id=" + "\"" + "ClientCountInstalledThisMonth" + i + "\"" + ">" + sTInstalledThisMonth + "</td>";
                html += "</tr>";

            }

            //console.log("Hello="+html);

            document.getElementById("clientdata").innerHTML = html;

              var iTAvailable = 0;
              var iTAllocated = 0;
              var iTDispatch = 0;
              var iTInstalled = 0;
              var iTWithinTAT = 0;
              var iTBeyondTAT = 0;
              var iTNegative = 0;
              var iTInstalledLastMonth = 0;
              var iTInstalledThisMonth = 0;
              for (i = 0; i < data.length; i++)
              {
                iTAvailable+= Number(document.getElementById("ClientCountAvailable" + i).innerHTML);
                iTAllocated+= Number(document.getElementById("ClientCountAllocation" + i).innerHTML);
                iTDispatch+= Number(document.getElementById("ClientCountDispatch" + i).innerHTML);
                iTInstalled+= Number(document.getElementById("ClientCountInstalled" + i).innerHTML);
                iTWithinTAT+= Number(document.getElementById("ClientCountWithinTAT" + i).innerHTML);
                iTBeyondTAT+= Number(document.getElementById("ClientCountBeyondTAT" + i).innerHTML);
                iTNegative+= Number(document.getElementById("ClientCountNegative" + i).innerHTML);
                iTInstalledLastMonth+= Number(document.getElementById("ClientCountInstalledLastMonth" + i).innerHTML);
                iTInstalledThisMonth+= Number(document.getElementById("ClientCountInstalledThisMonth" + i).innerHTML);
              }

              // Total
              html += "<tr>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "TOTAL" + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountAvailable" + "\"" + ">" + iTAvailable + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountAllocation" + "\"" + ">" + iTAllocated + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountDispatch" + "\"" + ">" + iTDispatch + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountInstalled" + "\"" + ">" + iTInstalled + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountWithinTAT" + "\"" + ">" + iTWithinTAT + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountBeyondTAT" + "\"" + ">" + iTBeyondTAT + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountNegative" + "\"" + ">" + iTNegative + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountInstalledLastMonth" + "\"" + ">" + iTInstalledLastMonth + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TClientCountInstalledThisMonth" + "\"" + ">" + iTInstalledThisMonth + "</td>";
              html += "</tr>";
              
              // Button (View Detail)
              html += "<tr>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "" + "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTAvailable" + "\""+ " onclick=" + "\""+ "ShowDetail('AVAILABLE')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTAllocated" + "\""+ " onclick=" + "\""+ "ShowDetail('ALLOCATED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTDispatch" + "\""+ " onclick=" + "\""+ "ShowDetail('DISPATCH')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalled" + "\""+ " onclick=" + "\""+ "ShowDetail('INSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTWithinTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('WITHINTAT')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTBeyondTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('BEYONDTAT')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTNegative" + "\""+ " onclick=" + "\""+ "ShowDetail('NEGATIVE')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalledLastMonth" + "\""+ " onclick=" + "\""+ "ShowDetail('LASTMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalledLastMonth" + "\""+ " onclick=" + "\""+ "ShowDetail('THISMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "</tr>";

              //alert("region:html="+html);
              document.getElementById("clientdata").innerHTML = html;
        }

      };

      xhttp.open("GET", url, true);
      xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
      xhttp.setRequestHeader("Content-type", "application/json");
      xhttp.withCredentials = true;
      xhttp.send();
    }
  </script>

  <script type = "text/javascript">
    function loadRegion()
    {
      var xhttp;
      var url;
      var i;
      var data;
      var html;
      const username = "miscastlestech@ecodersoftdev.com";
      const password = "ktvj8umxm33qgamt9a";
      const apikey = "77b10e301b4b426d17a793edc9894d62";

      var sUserName = document.getElementById("dashboardusername").innerHTML.trim();
      //var sUserKey = document.getElementById("dashboarduserkey").innerHTML.trim();

      html = "";
      url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=ForDashboard&p_SearchValue=" + sUserName + "&action=ViewRegionForDashboard";

      xhttp = new XMLHttpRequest();
      xhttp.open("GET", url, true);
      xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
      xhttp.setRequestHeader("Content-type", "application/json");
      xhttp.withCredentials = true;

      xhttp.onload = function()
      {
            data = JSON.parse(xhttp.responseText);

            if (this.readyState == 4 && this.status == 200)
            {
              for (i = 0; i < data.length; i++)
              {
                  var sID = data[i].RegionID;
                  var sRegionName = data[i].Region;
                  var sTAvailable = data[i].TAvailable;
                  var sTAllocated = data[i].TAllocated;
                  var sTDispatch = data[i].TDispatch;
                  var sTInstalled = data[i].TInstalled;
                  var sTWithinTAT = 0;
                  var sTBeyondTAT = 0;
                  var sTNegative = data[i].TNegative;
                  var sTInstalledLastMonth = data[i].TInstalledLastMonth;
                  var sTInstalledThisMonth = data[i].TInstalledThisMonth;

                  // appending at html
                  html += "<tr>";
                  html += "<td id=" + "\"" + "RegionName" + i + "\"" + ">" + sRegionName + "</td>";
                  html += "<td id=" + "\"" + "RegionCountAvailable" + i + "\"" + ">" + sTAvailable + "</td>";
                  html += "<td id=" + "\"" + "RegionCountAllocation" + i + "\"" + ">" + sTAllocated + "</td>";
                  html += "<td id=" + "\"" + "RegionCountDispatch" + i + "\"" + ">" + sTDispatch+ "</td>";
                  html += "<td id=" + "\"" + "RegionCountInstalled" + i + "\"" + ">" + sTInstalled + "</td>";
                  html += "<td id=" + "\"" + "RegionCountWithinTAT" + i + "\"" + ">" + sTWithinTAT + "</td>";
                  html += "<td id=" + "\"" + "RegionCountBeyondTAT" + i + "\"" + ">" + sTBeyondTAT + "</td>";
                  html += "<td id=" + "\"" + "RegionCountNegative" + i + "\"" + ">" + sTNegative + "</td>";
                  html += "<td id=" + "\"" + "RegionCountInstalledLastMonth" + i + "\"" + ">" + sTInstalledLastMonth + "</td>";
                  html += "<td id=" + "\"" + "RegionCountInstalledThisMonth" + i + "\"" + ">" + sTInstalledThisMonth + "</td>";
                  html += "</tr>";
              }

              //console.log("Hello="+html);

              document.getElementById("regiondata").innerHTML = html;

              var iTAvailable = 0;
              var iTAllocated = 0;
              var iTDispatch = 0;
              var iTInstalled = 0;
              var iTWithinTAT = 0;
              var iTBeyondTAT = 0;
              var iTNegative = 0;
              var iTInstalledLastMonth = 0;
              var iTInstalledThisMonth = 0;
              for (i = 0; i < data.length; i++)
              {
                iTAvailable+= Number(document.getElementById("RegionCountAvailable" + i).innerHTML);
                iTAllocated+= Number(document.getElementById("RegionCountAllocation" + i).innerHTML);
                iTDispatch+= Number(document.getElementById("RegionCountDispatch" + i).innerHTML);
                iTInstalled+= Number(document.getElementById("RegionCountInstalled" + i).innerHTML);
                iTWithinTAT+= Number(document.getElementById("RegionCountWithinTAT" + i).innerHTML);
                iTBeyondTAT+= Number(document.getElementById("RegionCountBeyondTAT" + i).innerHTML);
                iTNegative+= Number(document.getElementById("RegionCountNegative" + i).innerHTML);
                iTInstalledLastMonth+= Number(document.getElementById("RegionCountInstalledLastMonth" + i).innerHTML);
                iTInstalledThisMonth+= Number(document.getElementById("RegionCountInstalledThisMonth" + i).innerHTML);
              }

              // Total
              html += "<tr>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "TOTAL" + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountAvailable" + "\"" + ">" + iTAvailable + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountAllocation" + "\"" + ">" + iTAllocated + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountDispatch" + "\"" + ">" + iTDispatch + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountInstalled" + "\"" + ">" + iTInstalled + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountWithinTAT" + "\"" + ">" + iTWithinTAT + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountBeyondTAT" + "\"" + ">" + iTBeyondTAT + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountNegative" + "\"" + ">" + iTNegative + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountInstalledLastMonth" + "\"" + ">" + iTInstalledLastMonth + "</td>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + " " +"id=" + "\"" + "TRegionCountInstalledThisMonth" + "\"" + ">" + iTInstalledThisMonth + "</td>";
              html += "</tr>";
              
              // Button (View Detail)
              html += "<tr>";
              html += "<td class=" + "\""+ "m-0 font-weight-bold text-danger" + "\"" + ">" + "" + "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTAvailable" + "\""+ " onclick=" + "\""+ "ShowDetail('AVAILABLE')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTAllocated" + "\""+ " onclick=" + "\""+ "ShowDetail('ALLOCATED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTDispatch" + "\""+ " onclick=" + "\""+ "ShowDetail('DISPATCH')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalled" + "\""+ " onclick=" + "\""+ "ShowDetail('INSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTWithinTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('WITHINTAT')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTBeyondTAT" + "\""+ " onclick=" + "\""+ "ShowDetail('BEYONDTAT')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTNegative" + "\""+ " onclick=" + "\""+ "ShowDetail('NEGATIVE')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalledLastMonth" + "\""+ " onclick=" + "\""+ "ShowDetail('LASTMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "<td>";
              html += "<button id=" + "\""+ "iTInstalledThisMonth" + "\""+ " onclick=" + "\""+ "ShowDetail('THISMONTHINSTALLED')" + "\""+ ">" + "View Detail" + "</button>";
              html += "</td>";
              
              html += "</tr>";

              //alert("region:html="+html);
              document.getElementById("regiondata").innerHTML = html;
            }
            else
            {
            console.log('Error!!!');
            }
      }

      xhttp.send();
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
        function popupWindow(url, windowName, win, w, h) 
        {
            const y = win.top.outerHeight / 2 + win.top.screenY - ( h / 2);
            const x = win.top.outerWidth / 2 + win.top.screenX - ( w / 2);
            
            var btn1 = document.getElementById("myBtn1");
            var btn2 = document.getElementById("myBtn2");
            var btn3 = document.getElementById("myBtn3");
            
            console.log("--popupWindow--");
            
            return win.open(url, 'null', `toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=${w}, height=${h}, top=${y}, left=${x}`);
        }
    </script>
    
    <script type = "text/javascript">
    function ShowDetail(serviceStatus)
    {
        console.log("--ShowDetail--");
        console.log("serviceStatus="+serviceStatus);
        
        var xhttp;
        var url;
        const username = "miscastlestech@ecodersoftdev.com";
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
        
        data = "";
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=ServiceStatus&p_SearchValue=" + sUserName + "|" + serviceStatus + "&action=ViewTerminalTypeForDashboard";

        //alert("url="+url);

        xhttp = new XMLHttpRequest();
        xhttp.open("GET", url, true);
        xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
        xhttp.setRequestHeader("Content-type", "application/json");
        xhttp.withCredentials = true;
        
        xhttp.onload = function(){
            data = JSON.parse(xhttp.responseText);
            
            if (this.readyState == 4 && this.status == 200)
            {
                data = JSON.parse(xhttp.responseText);
                console.log("ShowDetail, xhttp.responseText="+xhttp.responseText);
                
                html += "<div class=" + "\""+ "filter" + "\""+ ">";
                html += "<table>";
                html += "<tr>";
                html += "<th>Line#</th>";
                html += "<th>IRNo</th>";
                html += "<th>Merchant</th>";
                html += "<th>TID </th>";
                html += "<th>MID</th>";
                html += "<th>Region</th>";
                html += "<th>Province</th>";
                html += "<th>Terminal SN</th>";
                html += "<th>Type</th>";
                html += "<th>Model</th>";
                html += "<th>SIM SN</th>";
                html += "<th>Carrier</th>";
                html += "</tr>";
                
                for (i = 0; i < data.length; i++)
                {
                    var sLineNo = i + 1 + "> ";
                    var sIRNo = data[i].IRNo;
                    var sMerchant = data[i].Merchant;
                    var sTID = data[i].TID;
                    var sMID = data[i].MID;
                    var sRegion = data[i].Region;
                    var sProvince = data[i].Province;
                    var sTerminalSN = data[i].TerminalSN;
                    //var sType = data[i].TypeDescription;
                    //var sModel = data[i].ModelDescription;
                    var sType = "-";
                    var sModel = "-";
                    var sSIMSN = data[i].SIMSN;
                    var sCarrier = data[i].Carrier;
                    
                    console.log("i="+i+",sIRNo="+sIRNo+",sMerchant="+sMerchant+",sTID="+sTID+",sMID="+sMID);
                    
                    html += "<tr>";
                    
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sLineNo + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sIRNo + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sMerchant + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sTID + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sMID + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sRegion + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sProvince + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sTerminalSN + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sType + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sModel + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sSIMSN + "</td>";
                    html += "<td style=" + "\""+ "height:100px;width:100px" + "\""+ ">" + sCarrier + "</td>";
                    html += "</tr>";
                    
                    //alert("data->html="+html);
                }
                
                html += "</table>";
                html += "</div>";
                
                //alert("html="+html);
                
                // And now assign this HTML layout in pop-up body
                $("#modal-body").html(html);
             
                // And finally you can this function to show the pop-up/dialog
                $("#detailForm").modal();
            }
            else
            {
                console.log('Error!!!');
            }
        }
        
        xhttp.send();

        //alert("html="+html);
        
    }
    </script>
}


</script>

<!-- Footer -->
<footer class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
    <span>Copyright &copy; Castles Technology-PH. All Rights Reserved 2021</span>
    <br></br>
    <span>Develop By: Stephen Dumili, (+63)9278644531</span>
  </div>
</div>
</footer>
<!-- End of Footer -->
      
</body>

</html>