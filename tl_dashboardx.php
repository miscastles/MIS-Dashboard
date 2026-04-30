<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <!--<meta http-equiv="refresh" content="1800">-->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Time Logger (Castles-PH) - Dashboard</title>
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
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  
  <!-- Bootstrap-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
</head>

<body onload="loadTimeLogger();GetCurrentDateTime();" id="page-top" >

    <!-- Bootstrap-->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <!-- Main Content -->
        <div id="content">

                <!-- DataTales -->
                <div class="card shadow mb-4">
                  <div class="card-header py-3">                
                  
                  <!-- Table logo, header -->
                  <table style="width:24%">
                    <tr>
                      <th rowspan="2"><img src="/miscastlestech/images/logo.png"></th>
                      <td><h5 class="h4 mb-2 text-gray-800" id = "dashboardusername"> <?php echo $_GET['username']?> </h4></td>
                    </tr>
                    <tr>
                      <td><h1 class="h5 mb-2 text-gray-800" id = "CurrentDateTime"></h5></td>
                    </tr>
                  </table>
                  <!-- Table logo, header -->

                  </div>
                  
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                        <thead class="thead-dark">
                          <tr>
                            <th style="width: 2.25%">Line#</th>
                            <th style="width: 3.25%">Photo</th>
                            <th style="width: 5.25%">Name</th>
                            <th style="width: 4.25%">Department</th>
                            <th style="width: 4.25%">Position</th>
                            <th style="width: 4.25%">Employment</th>
                            <th style="width: 3.85%">Time In -:- Device Use</th>
                            <th style="width: 3.85%">Time Out -:- Device Use</th>
                            <th style="width: 3.85%">Total Time</th>
                            <th style="width: 3.85%">Time Status</th>
                            <th style="width: 4.25%">Remarks</th>
                            <th style="width: 4.25%">Processed Date</th>
                            <th style="width: 4.25%">Processed By</th>
                          </tr>
                        </thead>
                        <tbody id = "timeloggerdata">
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
      function loadTimeLogger()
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
        var SearchValue = "0|0|0|" + date + "|" + date + "|" + "0";
        var pLineNo;
        var fontcolor;
        
        //console.log("Current date="+date);
        //console.log("SearchValue="+SearchValue);
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key="+apikey+"&bank="+loadBankCode()+"&p_StatementType=View&p_SearchBy=TimeSheet&p_SearchValue="+SearchValue+"&action=ViewTimeLoggerForDashboard";
        //alert("url="+url);
        console.log("url="+url);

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
                //alert("data="+data);
                //console.log("xhttp.responseText="+xhttp.responseText);
                
                //alert("data="+data);
                //alert("data length="+data.length);

                for (i = 0; i < data.length; i++)
                {
                    var pLineNo = i + 1;
                    var pPhoto = padLeftChar(data[i].ParticularID, "0", 6) + ".bmp";
                    var pParticularID=padLeftChar(data[i].ParticularID,"0",6);
                    var pFullName=data[i].FullName;
                    var pCode=data[i].Code;
                    var pDepartment=data[i].Department;
                    var pPosition=data[i].Position;
                    var pEmploymentStatus=data[i].EmploymentStatus;
                    var pTimeIn=data[i].TimeIn;
                    var pTimeOut=data[i].TimeOut;
                    var pTTime=data[i].TTime;
                    var pTimeStatus=data[i].TimeStatus;
                    var pRemarks=data[i].Remarks;
                    var pProcessedDate=data[i].ProcessedDateTime;
                    var pProcessedBy=data[i].ProcessedBy;
                    
                    var pDeviceIn=data[i].DeviceIn;
                    var pDeviceOut=data[i].DeviceOut;
                    
                    //console.log("pDeviceIn="+pDeviceIn+",pDeviceOut="+pDeviceOut);
                    //console.log(i+">"+"pFullName="+pFullName+",pDeviceIn="+pDeviceIn+",pDeviceOut="+pDeviceOut+",pProcessedDate="+pProcessedDate+",pProcessedBy="+pProcessedBy);
                    
                    if (pTimeIn != "-")
                    {
                       switch (pDeviceIn)
                       {
                           case "MOBILE":
                               pDeviceIn = "MB";
                           break;
                           case "ENTRY":
                                pDeviceIn = "ET";
                           break;
                           case "PC":
                                pDeviceIn = "PC";
                           break;
                           default:
                                pDeviceIn = "NA";
                           break;
                       }
                       
                        pTimeIn = pTimeIn + " -:- " + pDeviceIn;
                    }
                    
                    if (pTimeOut != "-")
                    {
                        switch (pDeviceOut)
                        {
                           case "MOBILE":
                               pDeviceOut = "MB";
                           break;
                           case "ENTRY":
                        	pDeviceOut = "ET";
                           break;
                           case "PC":
                        	pDeviceOut = "PC";
                           break;
                           default:
                        	pDeviceOut = "NA";
                           break;
                        }

                        pTimeOut = pTimeOut + " -:- " + pDeviceOut;
                    }
                    
                    if (pRemarks == "VACATION LEAVE")
                    {
                        fontcolor = "\"" +"#0000ff"+ "\"";
                    }
                    else if (pRemarks == "SICK LEAVE")
                    {
                        fontcolor = "\"" +"#ff0000"+ "\"";
                    }
                    else if (pRemarks == "DIRECT TO CLIENT")
                    {
                        fontcolor = "\"" +"#009900"+ "\"";
                    }
                    else if (pRemarks == "WORK FROM HOME")
                    {
                        fontcolor = "\"" +"#008000"+ "\"";
                    }
                    else
                    {
                        fontcolor = "\"" +"#000000"+ "\"";
                    }

                    html += "<tr>";
                    html += "<td id=" + "\"" + "pLineNo" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pLineNo + "</td>";
                    html += "<td id=" + "\"" + "pPhoto" + i + "\"" + ">" + "<img src=" + "\"" + getImageUrl("download/", pPhoto) + "\"" + " " + "class=" + "\"" + "w3-circle" + "\"" + " " + "alt=" + "\"" + "\"" + " " + "style=" + "\"" + "width:35%" + "\"" + "</td>";
                    html += "<td id=" + "\"" + "pFullName" + i + "\"" + " align=" +  "\"" + "left" + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + "<font color=" +fontcolor + ">" + "<b>" + pFullName + "<br>" + "> EMP#"+pCode + "<br>" + "> ID#"+pParticularID + "</b>" + "</td>";
                    html += "<td id=" + "\"" + "pDepartment" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pDepartment + "</td>";
                    html += "<td id=" + "\"" + "pPosition" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pPosition + "</td>";
                    html += "<td id=" + "\"" + "pEmploymentStatus" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pEmploymentStatus + "</td>";
                    html += "<td id=" + "\"" + "pTimeIn" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pTimeIn + "</td>";
                    html += "<td id=" + "\"" + "pTimeOut" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\""+  ">" + pTimeOut + "</td>";
                    html += "<td id=" + "\"" + "pTTime" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + "<b>" + pTTime + "</b>" +"</td>";
                    html += "<td id=" + "\"" + "pTimeStatus" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pTimeStatus + "</td>";
                    html += "<td id=" + "\"" + "pRemarks" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + "<font color=" +fontcolor+">"+ pRemarks + "</td>";
                    html += "<td id=" + "\"" + "pProcessedDate" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pProcessedDate + "</td>";
                    html += "<td id=" + "\"" + "pProcessedBy" + i + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + pProcessedBy + "</td>";
                    html += "</tr>";

                }

                //console.log("html="+html);
                document.getElementById("timeloggerdata").innerHTML = html;

              }
              else
              {
              console.log('Error!!!');
              }
        }

        xhttp.send();
      }

    setInterval(loadTimeLogger, 30000); // Update every 5 seconds (adjust as needed), 5000 (5secs)
  </script>

  <script type = "text/javascript">
    function GetCurrentDateTime()
    {
      var dayArray = new Array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
      var monthArray = new Array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
      var today = new Date();
      var date = dayArray[today.getDay()] + ", " + monthArray[today.getMonth()] + " " + today.getDate() + ", " + today.getFullYear();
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
	  setTimeout("GetCurrentDateTime()", 180);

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
        function padLeftChar(pStringInput, pStrPadChar, pPadLen) {
            while (pStringInput.length < pPadLen)
                pStringInput = pStrPadChar + pStringInput;
            return pStringInput;
        }
    </script>
    
    <script type = "text/javascript">
        function getImageUrl(pPath, pPhoto) {
            var imgObj = new Image();
            var isFound = true;
            //var baseURL = document.URL;
            var url = "http://18.141.223.103/miscastlestech/";
            var source = url + pPath + pPhoto;
            var xhr = new XMLHttpRequest();
            
            xhr.open('HEAD', source, false);
            xhr.send();

            if (xhr.status == "404") {
                //console.log("File doesn't exist.!" +"->url="+url);
                isFound = false;
                pPhoto = "none.bmp";
                
            } else {
                //console.log("File exists.!"+"->url="+url);
                isFound = true;
                
            }
          
            url = url + pPath + pPhoto
            
            return url;
            
        }

    </script>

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

<!-- Footer -->
<footer class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
    <span>Copyright &copy; Skullbucks Software Development. All Rights Reserved 2021</span>
    <br></br>
    <span>Develop By: Stephen I. Dumili - TaGoK (+63)9278644531</span>
  </div>
</div>
</footer>
<!-- End of Footer -->
      
</body>

</html>