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
                          <table class="table table-sm text-center table-striped table-bordered" width="100%" cellspacing="0">
                            <tbody id = "maincount">
                            </tbody>
                          </table>
                        </div>

                        <!-- Process Type Breakdown -->
                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1 d-flex justify-content-between align-items-center" style="color: black; font-weight: bold; display: flex; justify-content: space-between;">PROCESS TYPE BREAKDOWN
                                <button id="toggleChartBtn" class="toggle-btn">−</button>
                                </h4>
                              </td>
                            </tr>    
                          </div> 
                          <br>    
                          <div id="chartSection" style="display: block;">
                              <div class="controls">                              
                                    <label>
                                      Year:
                                      <select id="yearSelect">
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026" selected>2026</option>
                                        <option value="2027">2027</option>
                                        <option value="2028">2028</option>
                                        <option value="2029">2029</option>
                                        <option value="2030">2030</option>
                                      </select>
                                    </label>

                                    <label>
                                      Process Type:
                                      <select id="processTypeSelect" disabled>
                                         <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                         <option value="DIGITAL">DIGITAL</option>
                                         <option value="MANUAL">MANUAL</option>
                                      </select>
                                    </label>

                                    <label>
                                      Region:
                                      <select id="regionSelect">
                                         <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                         <option value="METRO MANILA">METRO MANILA</option>
                                         <option value="PROVINCIAL">PROVINCIAL</option>
                                      </select>
                                    </label>
                                    
                                    <button id="searchBtn" class="searchBtn" type="button">Search</button>
                                  </div>

                                  <div class="grid-container">
                                    <!-- Chart Cards -->
                                    <div class="chart-card">
                                      <div class="chart-title">January</div>
                                      <canvas id="chart-Jan"></canvas>
                                      <div id="total-Jan" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">February</div>
                                      <canvas id="chart-Feb"></canvas>
                                      <div id="total-Feb" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">March</div>
                                      <canvas id="chart-Mar"></canvas>
                                      <div id="total-Mar" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">April</div>
                                      <canvas id="chart-Apr"></canvas>
                                      <div id="total-Apr" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">May</div>
                                      <canvas id="chart-May"></canvas>
                                      <div id="total-May" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">June</div>
                                      <canvas id="chart-Jun"></canvas>
                                      <div id="total-Jun" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">July</div>
                                      <canvas id="chart-Jul"></canvas>
                                      <div id="total-Jul" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">August</div>
                                      <canvas id="chart-Aug"></canvas>
                                      <div id="total-Aug" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">September</div>
                                      <canvas id="chart-Sep"></canvas>
                                      <div id="total-Sep" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">October</div>
                                      <canvas id="chart-Oct"></canvas>
                                      <div id="total-Oct" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">November</div>
                                      <canvas id="chart-Nov"></canvas>
                                      <div id="total-Nov" class="chart-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">December</div>
                                      <canvas id="chart-Dec"></canvas>
                                      <div id="total-Dec" class="chart-total-label"></div>
                                    </div>
                                  </div>

                                  <!-- Total Cards Container -->
                                  <div class="legend-container" style="
                                    display: flex;
                                    justify-content: center;
                                    gap: 40px;
                                    flex-wrap: wrap;
                                    margin-top: 30px;
                                    margin-bottom: 5px;
                                  ">
                                    <!-- DIGITAL Card -->
                                    <div style="
                                      background: #fff;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color manual-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #555;">DIGITAL</span>
                                      </div>
                                      <div id="grandTotalDigital" style="font-size: 2rem; color: #007bff; font-weight: 700;">0</div>
                                    </div>

                                    <!-- MANUAL Card -->
                                    <div style="
                                      background: #fff;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color auto-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #555;">MANUAL</span>
                                      </div>
                                      <div id="grandTotalManual" style="font-size: 2rem; color: #007bff; font-weight: 700;">0</div>
                                    </div>

                                    <!-- GRAND TOTAL Card -->
                                    <div style="
                                      background: #f9f9f9;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color" style="width: 16px; height: 16px; background-color: #28a745; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #444;">GRAND TOTAL</span>
                                      </div>
                                      <div id="grandTotalValue" style="font-size: 2rem; color: #000; font-weight: 700;">0</div>
                                    </div>
                                  </div>

                              </div>
                          </div>       	                                                        
                        </div>

                        <!-- Service Result Breakdown -->                        
                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1 d-flex justify-content-between align-items-center" style="color: black; font-weight: bold; display: flex; justify-content: space-between;">SERVICE RESULT BREAKDOWN
                                <button id="toggleResultBtn" class="toggle-btn">+</button>
                                </h4>
                              </td>
                            </tr>    
                          </div> 
                          <br>     
                          <div id="resultSection" style="display: none;">      	                   
                              <div class="controls">                              
                                    <label>
                                      Year:
                                      <select id="yearResultSelect">
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026" selected>2026</option>
                                        <option value="2027">2027</option>
                                        <option value="2028">2028</option>
                                        <option value="2029">2029</option>
                                        <option value="2030">2030</option>
                                      </select>
                                    </label>

                                    <label>
                                      Job Type:
                                      <select id="jobtypeResultSelect">
                                        <option value="INSTALLATION" selected>INSTALLATION</option>
                                        <option value="REPROGRAMMING">REPROGRAMMING</option>
                                        <option value="SERVICING">SERVICING</option>
                                        <option value="REPLACEMENT">REPLACEMENT</option>
                                        <option value="PULL-OUT">PULL-OUT</option>
                                      </select>
                                    </label>

                                    <label>
                                      Service Result:
                                      <select id="serviceResultSelect" disabled>
                                         <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                         <option value="SUCCESS">SUCCESS</option>
                                         <option value="NEGATIVE">NEGATIVE</option>
                                      </select>
                                    </label>

                                    <label>
                                      Region:
                                      <select id="regionResultSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>  
                                        <option value="METRO MANILA">METRO MANILA</option>
                                        <option value="PROVINCIAL">PROVINCIAL</option>
                                      </select>
                                    </label>

                                    <button id="searchResultBtn" class="searchBtn" type="button">Search</button>
                                  </div>

                                  <div class="grid-container">
                                    <!-- Chart Cards -->
                                    <div class="chart-card">
                                      <div class="chart-title">January</div>
                                      <canvas id="result-Jan"></canvas>
                                      <div id="total-Jan" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">February</div>
                                      <canvas id="result-Feb"></canvas>
                                      <div id="total-Feb" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">March</div>
                                      <canvas id="result-Mar"></canvas>
                                      <div id="total-Mar" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">April</div>
                                      <canvas id="result-Apr"></canvas>
                                      <div id="total-Apr" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">May</div>
                                      <canvas id="result-May"></canvas>
                                      <div id="total-May" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">June</div>
                                      <canvas id="result-Jun"></canvas>
                                      <div id="total-Jun" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">July</div>
                                      <canvas id="result-Jul"></canvas>
                                      <div id="total-Jul" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">August</div>
                                      <canvas id="result-Aug"></canvas>
                                      <div id="total-Aug" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">September</div>
                                      <canvas id="result-Sep"></canvas>
                                      <div id="total-Sep" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">October</div>
                                      <canvas id="result-Oct"></canvas>
                                      <div id="total-Oct" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">November</div>
                                      <canvas id="result-Nov"></canvas>
                                      <div id="total-Nov" class="result-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">December</div>
                                      <canvas id="result-Dec"></canvas>
                                      <div id="total-Dec" class="result-total-label"></div>
                                    </div>
                                  </div>

                                  <!-- Grand Total Section Per Service Result -->
                                  <div class="legend-container" style="
                                    display: flex;
                                    justify-content: center;
                                    gap: 40px;
                                    flex-wrap: wrap;
                                    margin-top: 30px;
                                    margin-bottom: 20px;
                                  ">

                                    <!-- SUCCESS Card -->
                                    <div style="
                                      background: #fff;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color success-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #28a745;">SUCCESS</span>
                                      </div>
                                      <div id="grandTotalSuccess" style="font-size: 2rem; color: #007bff; font-weight: 700;">0</div>
                                    </div>

                                    <!-- NEGATIVE Card -->
                                    <div style="
                                      background: #fff;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color negative-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #dc3545;">NEGATIVE</span>
                                      </div>
                                      <div id="grandTotalNegative" style="font-size: 2rem; color: #007bff; font-weight: 700;">0</div>
                                    </div>

                                    <!-- GRAND TOTAL Card -->
                                    <div style="
                                      background: #f9f9f9;
                                      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                                      border-radius: 12px;
                                      padding: 20px 30px;
                                      text-align: center;
                                      min-width: 180px;
                                    ">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color" style="width: 16px; height: 16px; background-color: #007bff; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #007bff;">GRAND TOTAL</span>
                                      </div>
                                      <div id="resultgrandTotalValue" style="font-size: 2rem; color: #000; font-weight: 700;">0</div>
                                    </div>

                                  </div>

                              </div>
                          </div>              
                        </div>

                        <!-- Request Type Breakdown -->                        
                        <div class="table-responsive">    
                          <div class="highlight-row" style="--highlight-text-align: var(--highlight-text-align-left);">
                            <tr>
                              <td>
                                <h4 class="h4 mb-1 d-flex justify-content-between align-items-center" style="color: black; font-weight: bold; display: flex; justify-content: space-between;">REQUEST TYPE BREAKDOWN
                                <button id="toggleRequestBtn" class="toggle-btn">+</button>
                                </h4>
                              </td>
                            </tr>    
                          </div> 
                          <br>    
                          <div id="requestSection" style="display: none;">
                              <div class="controls">                              
                                    <label>
                                      Year:
                                      <select id="yearRequestSelect">
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026" selected>2026</option>
                                        <option value="2027">2027</option>
                                        <option value="2028">2028</option>
                                        <option value="2029">2029</option>
                                        <option value="2030">2030</option>
                                      </select>
                                    </label>

                                    <label>
                                      Request Type:
                                      <select id="requesttypeRequestSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>
                                        <option value="ADDITIONAL POS">ADDITIONAL POS</option>
                                        <option value="EXHIBIT POS">EXHIBIT POS</option>
                                        <option value="NEW INSTALLATION">NEW INSTALLATION</option>                                        
                                        <option value="POS SWAPPING">POS SWAPPING</option>
                                        <option value="REPROGRAMMING">REPROGRAMMING</option>
                                      </select>
                                    </label>   

                                    <label>
                                      Region:
                                      <select id="regionRequestSelect">
                                        <option value="[NOT SPECIFIED]" selected>[NOT SPECIFIED]</option>  
                                        <option value="METRO MANILA">METRO MANILA</option>
                                        <option value="PROVINCIAL">PROVINCIAL</option>
                                      </select>
                                    </label>   

                                    <button id="searchRequestBtn" class ="searchBtn" type="button">Search</button>
                                  </div>

                                  <div class="grid-container">
                                    <!-- Chart Cards -->
                                    <div class="chart-card">
                                      <div class="chart-title">January</div>
                                      <canvas id="request-Jan"></canvas>
                                      <div id="total-Jan" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">February</div>
                                      <canvas id="request-Feb"></canvas>
                                      <div id="total-Feb" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">March</div>
                                      <canvas id="request-Mar"></canvas>
                                      <div id="total-Mar" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">April</div>
                                      <canvas id="request-Apr"></canvas>
                                      <div id="total-Apr" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">May</div>
                                      <canvas id="request-May"></canvas>
                                      <div id="total-May" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">June</div>
                                      <canvas id="request-Jun"></canvas>
                                      <div id="total-Jun" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">July</div>
                                      <canvas id="request-Jul"></canvas>
                                      <div id="total-Jul" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">August</div>
                                      <canvas id="request-Aug"></canvas>
                                      <div id="total-Aug" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">September</div>
                                      <canvas id="request-Sep"></canvas>
                                      <div id="total-Sep" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">October</div>
                                      <canvas id="request-Oct"></canvas>
                                      <div id="total-Oct" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">November</div>
                                      <canvas id="request-Nov"></canvas>
                                      <div id="total-Nov" class="request-total-label"></div>
                                    </div>
                                    <div class="chart-card">
                                      <div class="chart-title">December</div>
                                      <canvas id="request-Dec"></canvas>
                                      <div id="total-Dec" class="request-total-label"></div>
                                    </div>
                                  </div>

                                 <!-- Grand Total Section Per Request Type -->
                                 <div class="legend-container" style="
                                    display: flex;
                                    flex-wrap: wrap;
                                    justify-content: center;
                                    gap: 30px;
                                    margin-top: 30px;
                                    margin-bottom: 10px;
                                  ">

                                    <!-- NEW INSTALLATION -->
                                    <div style="background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color new-inst-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem;">NEW INSTALLATION</span>
                                      </div>
                                      <div id="grandTotalNewInst" style="font-size: 2rem; font-weight: 700; color: #007bff;">0</div>
                                    </div>

                                    <!-- ADDITIONAL POS -->
                                    <div style="background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color add-pos-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem;">ADDITIONAL POS</span>
                                      </div>
                                      <div id="grandTotalAddPOS" style="font-size: 2rem; font-weight: 700; color: #007bff;">0</div>
                                    </div>

                                    <!-- EXHIBIT POS -->
                                    <div style="background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color ex-pos-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem;">EXHIBIT POS</span>
                                      </div>
                                      <div id="grandTotalExPOS" style="font-size: 2rem; font-weight: 700; color: #007bff;">0</div>
                                    </div>

                                    <!-- POS SWAPPING -->
                                    <div style="background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color pos-swap-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem;">POS SWAPPING</span>
                                      </div>
                                      <div id="grandTotalPOSSwap" style="font-size: 2rem; font-weight: 700; color: #007bff;">0</div>
                                    </div>

                                    <!-- REPROGRAMMING -->
                                    <div style="background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div class="legend-color reprogramming-color" style="width: 16px; height: 16px; border-radius: 3px;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem;">REPROGRAMMING</span>
                                      </div>
                                      <div id="grandTotalReprograming" style="font-size: 2rem; font-weight: 700; color: #007bff;">0</div>
                                    </div>

                                    <!-- GRAND TOTAL -->
                                    <div style="background: #f9f9f9; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px; padding: 20px; text-align: center; min-width: 200px;">
                                      <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <div style="width: 16px; height: 16px; background-color: #007bff; border-radius: 3px; background-color: #000000;"></div>
                                        <span style="font-weight: 600; font-size: 1.3rem; color: #007bff;">GRAND TOTAL</span>
                                      </div>
                                      <div id="requestgrandTotalValue" style="font-size: 2rem; font-weight: 700; color: #000;">0</div>
                                    </div>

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

  function createCharts(data, shapetype) {
  console.log("--createCharts--");

  let grandTotal = 0;
  let grandTotalAuto = 0;
  let grandTotalManual = 0;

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

    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total;

    // Accumulate AUTO and MANUAL separately (only if not empty)
    if (!isEmpty) {
      grandTotalAuto += values[1];   // AUTO is index 0
      grandTotalManual += values[0]; // MANUAL is index 1
    }

    // Display total below each chart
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

    const chartType = shapetype === 'doughnut' ? 'doughnut' : 'pie';
    const commonOptions = {
      responsive: true,
      plugins: {
        legend: { display: false },
        datalabels: {
          color: '#fff',
          font: { weight: 'bold', size: 22, family: 'Roboto' },
          formatter: (value, context) => isEmpty ? '' : value
        }
      }
    };

    if (chartType === 'doughnut') {
      commonOptions.cutout = '40%'; // For doughnut look
    }

    if (charts[key]) {
      charts[key].data.labels = chartLabels;
      charts[key].data.datasets[0].data = chartData;
      charts[key].data.datasets[0].backgroundColor = chartColors;
      charts[key].options = commonOptions;
      charts[key].update();
    } else {
      charts[key] = new Chart(ctx, {
        type: chartType,
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: commonOptions,
        plugins: [ChartDataLabels]
      });
    }
  }

  // Update Grand Totals
  grandTotalElement = document.getElementById("grandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

  grandTotalDigital = document.getElementById("grandTotalDigital");
  if (grandTotalDigital) {
    grandTotalDigital.textContent = grandTotalManual; // MANUAL is labeled as DIGITAL in UI
  }

  grandTotalManual = document.getElementById("grandTotalManual");
  if (grandTotalManual) {
    grandTotalManual.textContent = grandTotalAuto; // AUTO is labeled as MANUAL in UI
  }
}

function createResultCharts(data, shapeType) {
  console.log("--createResultCharts--");

  let grandTotal = 0;
  let grandTotalSuccess = 0;  // Total for SUCCESS (values[0])
  let grandTotalNegative = 0; // Total for NEGATIVE (values[1])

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

    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total;
    grandTotalSuccess += values[0];
    grandTotalNegative += values[1];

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

    const chartType = shapeType === 'doughnut' ? 'doughnut' : 'pie';

    const commonOptions = {
      responsive: true,
      plugins: {
        legend: { display: false },
        datalabels: {
          color: '#fff',
          font: { weight: 'bold', size: 22, family: 'Roboto' },
          formatter: (value, context) => isEmpty ? '' : value
        }
      }
    };

    if (chartType === 'doughnut') {
      commonOptions.cutout = '40%'; // Enable donut style
    }

    if (resultCharts[key]) {
      resultCharts[key].data.labels = chartLabels;
      resultCharts[key].data.datasets[0].data = chartData;
      resultCharts[key].data.datasets[0].backgroundColor = chartColors;
      resultCharts[key].options = commonOptions;
      resultCharts[key].update();
    } else {
      resultCharts[key] = new Chart(ctx, {
        type: chartType,
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: commonOptions,
        plugins: [ChartDataLabels]
      });
    }
  }

  // Update grand total display
  const grandTotalElement = document.getElementById("resultgrandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

  // Update grand total for SUCCESS
  const grandTotalSuccessElement = document.getElementById("grandTotalSuccess");
  if (grandTotalSuccessElement) {
    grandTotalSuccessElement.textContent = grandTotalSuccess;
  }

  // Update grand total for NEGATIVE
  const grandTotalNegativeElement = document.getElementById("grandTotalNegative");
  if (grandTotalNegativeElement) {
    grandTotalNegativeElement.textContent = grandTotalNegative;
  }
}

function createRequestCharts(data, shapeType) {
  console.log("--createRequestCharts--");

  let grandTotal = 0;

  // Accumulators for each request type across all keys (e.g., months)
  let totalNewInst = 0;
  let totalAddPOS = 0;
  let totalExPOS = 0;
  let totalPOSSwap = 0;
  let totalReprogramming = 0;

  for (const [key, values] of Object.entries(data)) {
    const canvas = document.getElementById(`request-${key}`);
    if (!canvas) {
      console.warn(`Canvas not found: request-${key}`);
      continue;
    }

    const ctx = canvas.getContext('2d');
    const isEmpty = values.every(v => v === 0);

    const chartData = isEmpty ? [1] : values;
    const chartLabels = isEmpty
      ? ['No Data']
      : ['NEW INSTALLATION', 'ADDITIONAL POS', 'EXHIBIT POS', 'POS SWAPPING', 'REPROGRAMMING'];
    const chartColors = isEmpty ? ['#cccccc'] : requestColors;

    const total = isEmpty ? 0 : values.reduce((sum, v) => sum + v, 0);
    grandTotal += total;

    // Display total below chart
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

    const chartType = shapeType === 'doughnut' ? 'doughnut' : 'pie';

    const chartOptions = {
      responsive: true,
      plugins: {
        legend: { display: false },
        datalabels: {
          color: '#fff',
          font: { weight: 'bold', size: 22, family: 'Roboto' },
          formatter: (value, context) => isEmpty ? '' : value
        }
      }
    };

    if (chartType === 'doughnut') {
      chartOptions.cutout = '40%'; // Donut effect
    }

    if (requestCharts[key]) {
      requestCharts[key].data.labels = chartLabels;
      requestCharts[key].data.datasets[0].data = chartData;
      requestCharts[key].data.datasets[0].backgroundColor = chartColors;
      requestCharts[key].options = chartOptions;
      requestCharts[key].update();
    } else {
      requestCharts[key] = new Chart(ctx, {
        type: chartType,
        data: {
          labels: chartLabels,
          datasets: [{
            data: chartData,
            backgroundColor: chartColors,
            borderColor: '#fff',
            borderWidth: 1.5,
          }]
        },
        options: chartOptions,
        plugins: [ChartDataLabels]
      });
    }

    // Accumulate totals if not empty
    if (!isEmpty && values.length >= 5) {
      totalNewInst += values[0];
      totalAddPOS += values[1];
      totalExPOS += values[2];
      totalPOSSwap += values[3];
      totalReprogramming += values[4];
    }
  }

  // Update grand total display
  const grandTotalElement = document.getElementById("requestgrandTotalValue");
  if (grandTotalElement) {
    grandTotalElement.textContent = grandTotal;
  }

  // Update each individual total
  const updateIfExists = (id, value) => {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  };

  updateIfExists('grandTotalNewInst', totalNewInst);
  updateIfExists('grandTotalAddPOS', totalAddPOS);
  updateIfExists('grandTotalExPOS', totalExPOS);
  updateIfExists('grandTotalPOSSwap', totalPOSSwap);
  updateIfExists('grandTotalReprograming', totalReprogramming);
}

// Load charts after DOM is ready
document.addEventListener("DOMContentLoaded", () => {

  // Process Type Breakdown (button search clicked)
  console.log('Creating month charts...');
  createCharts(monthData,'doughnut');

  // Service Result Breakdown (button search clicked)
  console.log('Creating result charts...');
  createResultCharts(resultData,'doughnut');

  // Request Type Breakdown (button search clicked)
  console.log('Creating request charts...');
  createRequestCharts(requestData,'doughnut');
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
    createCharts(monthData,'doughnut');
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
    createResultCharts(monthData,'doughnut');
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
    createRequestCharts(monthData,'doughnut');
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
        console.log("Full API response:", data); // <-- log full API response
        if (data.resp_code === "200") {
          console.log("Data array length:", data.data.length);
          console.log("First data element:", data.data[0]);
          console.log("Stringified response JSON:", JSON.stringify(data, null, 2));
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

<!-- for graphics -->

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