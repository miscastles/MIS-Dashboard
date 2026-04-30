function getRefreshTimeout() {
    return 60000; // 60secs
    //return 300000; // 5mins
    //return 180000; // 3mins
}

function getPageSize() {   
    return 15;
}

function getPageMaxButton() {   
    return 10;
}

function encloseWithSingleQuotes(str) {
    return `'${str}'`;
}

function encloseWithParenthesis(str) {
    return `(${str})`;
}

function encloseWithBracket(str) {
    return `[${str}]`;
}

function getCurrentDate() {
    const now = new Date();
    return now.toISOString().slice(0, 10); // YYYY-MM-DD
}

function getCurrentTime() {
    const now = new Date();
    return now.toTimeString().slice(0, 8); // HH:MM:SS
}

function getCurrentDateTime() {
    const now = new Date();
    const date = now.toISOString().slice(0, 10);
    const time = now.toTimeString().slice(0, 8);
    return `${date} ${time}`; // YYYY-MM-DD HH:MM:SS
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Adding 1 because month is zero-based
    const day = String(date.getDate()).padStart(2, '0');

      return `${year}-${month}-${day}`;
  }
  
function getCurrentMonthDateRange() {
    var now = new Date();
    var start = new Date(now.getFullYear(), now.getMonth(), 1);
    var end = new Date(now.getFullYear(), now.getMonth() + 1, 0); // Last day of the current month

    return {
        startDate: start,
        endDate: end
    };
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

function debugSplitString(pString, pDelim) {
    if (!pString || !pDelim) {
        console.warn("Invalid parameters");
        return;
    }

    const parts = pString.split(pDelim);

    console.group("Split String Debug");
    parts.forEach((val, idx) => {
        console.log(`Index ${idx + 1}:`, val.trim());
    });
    console.groupEnd();
}

function getEnvironment() {   
    const env = "PROD";  // UAT or PROD
    return env;
}