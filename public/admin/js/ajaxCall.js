//document.addEventListener('DOMContentLoaded', function(){
//})

// -----------------------------------------------------------------------------------------------
// Get Terminal Type      
// -----------------------------------------------------------------------------------------------
function loadTerminalType()
{    
  var xhttp;      
  var url;
  const username = "miscastles@castlestech.com";
  const password = "ktvj8umxm33qgamt9a";
  const apikey = "77b10e301b4b426d17a793edc9894d62";        
  var sTemp;
  var i;
  var data;alert
  var html;

  html = "";
  url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=For Dashboard&p_SearchValue=&action=ViewTerminalTypeForDashboard";  
  xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function()
  {
    
    if (this.readyState == 4 && this.status == 200) 
    {
        data = JSON.parse(xhttp.responseText);                    
        for (i = 0; i < data.length; i++)
        {
            sTemp = data[i].Description;
                                                
            html += "<tr>";                    
            html += "<td>" + sTemp;              
            html += "</td>";
            html += "</tr>";                   
        }           

        //alert("type:html="+html);            
        document.getElementById("terminaltypedata").innerHTML = html;
    }

  };

  xhttp.open("GET", url, true);
  xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
  xhttp.setRequestHeader("Content-type", "application/json");
  xhttp.withCredentials = true;    
  xhttp.send();
}

// -------------------------------------------------------------------------------------------
  // Get Region
  // -------------------------------------------------------------------------------------------
  function loadRegion()
  {
    var xhttp;      
    var url;
    const username = "miscastles@castlestech.com";
    const password = "ktvj8umxm33qgamt9a";
    const apikey = "77b10e301b4b426d17a793edc9894d62";        
    var sTemp;
    var i;
    var data;alert
    var html;

    html = "";
    url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=&p_SearchValue=&action=ViewRegionForDashboard";  
    xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
      
      if (this.readyState == 4 && this.status == 200) 
      {
          data = JSON.parse(xhttp.responseText);            
  
          for (i = 0; i < data.length; i++)
          {
              sTemp = data[i].Region;
  
              // appending at html
              html += "<tr>";                    
              html += "<td>" + sTemp;
              html += "</td>";
              html += "</tr>";
  
          }            
  
          //alert("region:html="+html);
          document.getElementById("regiondata").innerHTML = html;            
      }
  
    };
  
    xhttp.open("GET", url, true);
    xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.withCredentials = true;    
    xhttp.send();
  }

  // -------------------------------------------------------------------------------------------
  // Get Client
  // -------------------------------------------------------------------------------------------
  function loadClient()
  {
    var xhttp;      
    var url;
    const username = "miscastles@castlestech.com";
    const password = "ktvj8umxm33qgamt9a";
    const apikey = "77b10e301b4b426d17a793edc9894d62";        
    var sTemp;
    var i;
    var data;alert
    var html;

    html = "";
    url = "api/api.php?api_key=" + apikey + "&p_StatementType=View&p_SearchBy=Client List&p_SearchValue=&action=ViewClientForDashboard";  
    xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
      
      if (this.readyState == 4 && this.status == 200) 
      {
          data = JSON.parse(xhttp.responseText);            
  
          for (i = 0; i < data.length; i++)
          {
              sTemp = data[i].Name;
  
              // appending at html
              html += "<tr>";                    
              html += "<td>" + sTemp;
              html += "</td>";
              html += "</tr>";
  
          }            
  
          //alert("client:html="+html);
          document.getElementById("clientdata").innerHTML = html;            
      }
  
    };
  
    xhttp.open("GET", url, true);
    xhttp.setRequestHeader("Authorization", "Basic " + btoa(username+":"+password));
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.withCredentials = true;    
    xhttp.send();
  }