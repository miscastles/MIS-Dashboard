<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="refresh" content="30">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                    <h4 class="h4 mb-2 text-black-800" id = "username"> <?php echo $_GET['username']?> </h4>
                    <h6 class="h6 mb-2 text-gray-800" id = "department"> <?php echo $_GET['department']?> </h6>
                    <h4 class="h4 mb-2 text-gray-800" id = "CurrentDateTime"></h4>
                    <!--<h6 class="h6 mb-2 text-gray-800"> Provider: Skullbucks Software Development & Services </h6> -->
                    <!-- <h6 class="h6 mb-2 text-gray-800"> Developer: Stephen I. Dumili </h6> -->
                  </div>
                  
                  <div class="table-responsive">
                      <table class="table table-sm text-center" width="80%" height="80%" cellspacing="0">
                        <tbody id = "timeloggerdata">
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
        var sUserName = document.getElementById("username").innerHTML.trim();
        var sDepartment = document.getElementById("department").innerHTML.trim();
        var today = new Date();
        var date = today.getFullYear() + "-" + (today.getMonth() + 1) + "-" + today.getDate();
        var limit = 17;
        var SearchValue = "0|0|0|" + date + "|" + date + "|" + "98";
        var pLineNo;
        var fontcolor;
        var fontcolorTimeIn;
        var fontcolorTimeOut;
        var row;
        var col;
        const record = [];
        
        //console.log("Current date="+date);
        //console.log("SearchValue="+SearchValue);
        
        html = "";
        subhtml = "";
        sElementID = "";
        url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=TimeSheet&p_SearchValue=" + SearchValue + "&action=ViewTimeLoggerForDashboard";
        //alert("url="+url);
        //console.log("url="+url);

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
                //console.log("xhttp.responseText="+xhttp.responseText);
                //alert("data="+data);
 
                // init record array
                for (i = 0; i < limit; i++)
                {
                    var pTemp = "0" + "|" + "-" + "|" + "-" + "|" + "-" + "|" + "-" + "|" + "-" + "|" + "none.bmp";
                    record[i] = pTemp;
                }
                // init data
                for (i = 0; i < data.length; i++)
                {
                    var pLineNo = i + 1;
                    var pPhoto = padLeftChar(data[i].ParticularID, "0", 6) + ".bmp";
                    var pParticularID=padLeftChar(data[i].ParticularID,"0",6);
                    var pFullName=data[i].FullName;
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
                    
                    var pTempIn = (pTimeIn != "-" ? pTimeIn + " (TIMEIN)" : pTimeIn);
                    var pTempOut = (pTimeOut != "-" ? pTimeOut + " (TIMEOUT)" : pTimeOut);
                    var pTemp = pParticularID + "|" + pFullName + "|" + pDepartment + "|" + pPosition + "|" + pTempIn + "|" + pTempOut + "|" + pPhoto;
                    console.log("pTemp="+pTemp);
                    record[i] = pTemp;
                }
                
                // plot data
                html += "<table " + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">";
                html += "<tr>";
                
                // post last record (master)
                //console.log("record[i-1]="+record[i-1]);
                
                var xID;
                var xName;
                var xTimeIn;
                var xTimeOut;
                var xPhoto;
                var xDepartment;
                var xPosition;
                
                i = 0; // 1st record
                xID = getDelimitedString(record[i], "|", 0);
                xName = padRightChar(getDelimitedString(record[i], "|", 1), " ", 40);
                xDepartment = getDelimitedString(record[i], "|", 2);
                xPosition = getDelimitedString(record[i], "|", 3);
                xTimeIn = getDelimitedString(record[i], "|", 4);
                xTimeOut = getDelimitedString(record[i], "|", 5);
                xPhoto = getDelimitedString(record[i], "|", 6);
                
                html += "<th>";
                html += "<br></br>";
                html += "<br></br>";
                html += "<br></br>";
                //html += "<br></br>";
                //html += "<br></br>";
                //html += "<br></br>";
                html += "<div class=" + "\"" + "w3-card" + "\"" + " align=" +  "\"" + "vertical-align:middle" + "\"" + "style=" + "width:80%"+ "\"" + ">";
                html += "<br></br>";
                html += "<h3 id=" + "\"" + "pFullName" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + "<b>" + "<font color=" +"#0000cc"+ ">" + xName + "</b>" + "</h3>";
                html += "<p>" + "<font color=" +"#4d9900"+ ">" + xTimeIn  + "</p>";
                html += "<p>" + "<font color=" +"#ff3300"+ ">" + xTimeOut  + "</p>";
                html += "<img src=" + "\"" + getImageUrl("download/", xPhoto) + "\"" + " " + "class=" + "\"" + "w3-circle" + "\"" + " " + "alt=" + "\"" + "\"" + " " + "style=" + "\"" + "width:300px" + "\"" + ";" +"\"" + "height:300px" + "\""  + ">";
                html += "<br></br>";
                html += "<div class=" + "\"" + "w3-container" + "\"" + ">";
                html += "<h4>" + "<p>" + "<font color=" +"#0000cc"+ ">" + xDepartment + "</p>" + "</h4>";
                html += "<p>" + xPosition  + "</p>";
                html += "<h4>" + "<p>" + "<font color=" +"#0000cc"+ ">" + "ID#" + xID + "</p>" + "</h4>";
                html += "</div>";
                html += "</div>";
                html += "</th>";
                
                // post remaining record (detail)
                i = 1;
                html += "<th>";
                html += "<table " + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">";
                for (row = 0; row < 2; row++)
                {
                    html += "<tr>";
                    for (col = 0; col < 8; col++)
                    {
                        xID = getDelimitedString(record[i], "|", 0);
                        xName = padRightChar(getDelimitedString(record[i], "|", 1), " ", 40);
                        xDepartment = getDelimitedString(record[i], "|", 2);
                        xPosition = getDelimitedString(record[i], "|", 3);
                        xTimeIn = getDelimitedString(record[i], "|", 4);
                        xTimeOut = getDelimitedString(record[i], "|", 5);
                        xPhoto = getDelimitedString(record[i], "|", 6);
                        
                        //console.log("xName="+xName);
                        
                        html += "<th>";
                        html += "<div class=" + "\"" + "w3-card" + "\"" + "style=" + "width:200px" + "\"" + ";" +"\"" + "height:100px" + "\"" + ">";
                        html += "<br></br>";
                        html += "<h5 id=" + "\"" + "pFullName" + i + "\"" + " align=" +  "\"" + "center" + "\"" + "style=" + "\"" + "vertical-align:middle" + "\"" + ">" + "<b>" + "<font color=" +"#000000"+ ">" + xName + "</b>" + "</h5>";
                        html += "<p>" + "<font color=" +"#4d9900"+ ">" + xTimeIn  + "</p>";
                        html += "<p>" + "<font color=" +"#ff3300"+ ">" + xTimeOut  + "</p>";
                        html += "<img src=" + "\"" + getImageUrl("download/", xPhoto) + "\"" + " " + "class=" + "\"" + "w3-circle" + "\"" + " " + "alt=" + "\"" + "\"" + " " + "style=" + "\"" + "width:200px" + "\"" + ";" +"\"" + "height:100px" + "\"" + ">";
                        html += "<br></br>";
                        html += "<div class=" + "\"" + "w3-container" + "\"" + ">";
                        html += "<h6>" + "<p>" + "<font color=" +"#000000"+ ">" + xDepartment + "</p>" + "</h6>";
                        html += "<p>" + xPosition  + "</p>";
                        html += "<h6>" + "<p>" + "<font color=" +"#000000"+ ">" + "ID#" + xID + "</p>" + "</h6>";
                        html += "</div>";
                        html += "</div>";
                        html += "</th>";
                        i++;
                    }
                    html += "</tr>";
                }
                html += "</table>";
                html += "</th>";

                html += "</tr>";
                html += "</table>";
                //console.log("Hello="+html);
                document.getElementById("timeloggerdata").innerHTML = html;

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
    function padLeftChar(pStringInput, pStrPadChar, pPadLen) {
        while (pStringInput.length < pPadLen)
            pStringInput = pStrPadChar + pStringInput;
        return pStringInput;
    }
    
    function padRightChar(pStringInput, pStrPadChar, pPadLen) {
        while (pStringInput.length < pPadLen)
            pStringInput = pStringInput + pStrPadChar;
        return pStringInput;
    }
</script>

<script type = "text/javascript">
    function getImageUrl(pPath, pPhoto) {
      var imgObj = new Image();
      var isFound = true;
      //var baseURL = document.URL;
      var url = "http://18.136.200.128/miscastlestech/";
      var source = url + pPath + pPhoto;
      var xhr = new XMLHttpRequest();
      
      console.log("--getImageUrl--");
      //console.log("baseURL="+baseURL);
      console.log("pPath="+pPath);
      console.log("pPhoto="+pPhoto);
      //console.log("source="+source);

      
      xhr.open('HEAD', source, false);
      xhr.send();

      if (xhr.status == "404") {
          console.log("File doesn't exist.!" +"->url="+url);
          isFound = false;
          pPhoto = "none.bmp";
          
      } else {
          console.log("File exists.!"+"->url="+url);
          isFound = true;
          
      }
      
      //console.log("isFound="+isFound);
      url = url + pPath + pPhoto
      //console.log("isFound="+isFound+",url="+url);
      
      return url;
    }
</script>

<script type = "text/javascript">
    function getDelimitedString(pString, pDelimeter, pIndex) {
        //console.log("--getDelimitedString--");
        //console.log("pString="+pString);
        //console.log("pDelimeter="+pDelimeter);
        //console.log("pIndex="+pIndex);
        
        var pTemp = pString.split(pDelimeter);
        var pOutput = pTemp[pIndex];

        return pOutput;
    }
</script>

</script>

<!-- Footer -->
<footer class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
    <span>Copyright &copy; Skullbucks Software Development. All Rights Reserved 2021</span>
    <br></br>
    <span>Develop By: Stephen Dumili, (+63)9278644531</span>
  </div>
</div>
</footer>
<!-- End of Footer -->
      
</body>

</html>