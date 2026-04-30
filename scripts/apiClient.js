// =====================
// API Environment Config
// =====================
const ApiEnv = {
    local: {
        proxyUrl: "http://localhost/miscastlestech/api/proxy.php"
    },
    prod: {
        proxyUrl: "https://citas.com.ph/miscastlestech/api/proxy.php"
    }
};

// Set current environment: "local" or "prod"
const CURRENT_ENV = "prod";  // change when deploying

// =====================
// Helper Function
// =====================
function loadBankCode() {
    //console.log("[DBUG] --loadBankCode--");
    const selected = localStorage.getItem("selectedBankCode");
    //console.log("[DBUG] selected =", selected);
    return selected || "DEFAULT_BANK"; // fallback if not found
}

function loadBankName() {
    //console.log("[DBUG] --loadBankName--");
    const selected = localStorage.getItem("selectedBankDisplay");
    //console.log("[DBUG] selected =", selected);
    return selected || "DEFAULT_BANK_NAME"; // fallback if not found
}

function loadSelectedMenuUrl() {
    //console.log("[DBUG] --loadSelectedMenuUrl--");
    const selected = localStorage.getItem("selectedMenuUrl");
    //console.log("[DBUG] selected =", selected);
    return selected || "DEFAULT_MENU_URL"; // fallback if not found
}

function getParamFromStoredUrl(paramName) {
    const url = localStorage.getItem('selectedMenuUrl');

    if (!url) return null;

    const queryString = url.split("?")[1];
    if (!queryString) return null;

    const params = new URLSearchParams(queryString);
    return params.get(paramName);
}

function loadBankInfo()
{
    console.log("--loadBankInfo--");
    console.log("localStorage.getItem('selectedBank)="+localStorage.getItem('selectedBank'));
    console.log("localStorage.getItem('selectedBankCode)="+localStorage.getItem('selectedBankCode'));
}

// =====================
// API Client Wrapper
// =====================
const ApiClient = {
    async request(params = {}, method = "GET", body = null) {
        console.log("===== ApiClient.request called =====");

        const baseUrl = ApiEnv[CURRENT_ENV].proxyUrl;
        const urlParams = new URLSearchParams(params).toString();
        const url = `${baseUrl}${urlParams ? "?" + urlParams : ""}`;
        console.log("[DBUG] Final Request URL:", url);

        const options = {
            method,
            headers: { "Content-Type": "application/json" }
        };

        if (body) {
            options.body = JSON.stringify(body);
            console.log("[DBUG] Request body:", options.body);
        }

        try {
            console.log("[DBUG] Fetch start...");
            const response = await fetch(url, options);
            console.log("[DBUG] Fetch complete, status:", response.status);

            if (!response.ok) throw new Error(`HTTP error: ${response.status}`);

            const json = await response.json();
            console.log("[DBUG] Parsed JSON response:", json);
            return json;

        } catch (err) {
            console.error("[DBUG] Fetch error:", err);
            return { resp_code: "500", message: "Network error", data: [] };
        }
    },

    // =====================
    // API Methods
    // =====================
    async viewAdvanceDetail(pStatementType, pSearchBy, pSearchValue) {
        console.log("===== ApiClient.viewAdvanceDetail called =====");

        const params = {
            bank: loadBankCode(),
            p_StatementType: pStatementType,
            p_SearchBy: pSearchBy,
            p_SearchValue: pSearchValue,
            action: "ViewAdvanceDetail"
        };

        console.log("[DBUG] Request params:", params);

        try {
            const data = await this.request(params, "GET");
            console.log("[DBUG] Response received:", data);

            if (data.resp_code === "200") {
                console.log("[DBUG] Successful data:", data.data);
                return data.data;
            } else {
                console.warn("[DBUG] Non-200 response:", data.resp_code, data.message);
                return [];
            }
        } catch (error) {
            console.error("[DBUG] Error in viewAdvanceDetail:", error);
            return [];
        }
    },

    async getUserInfo(userId) {
        console.log("===== ApiClient.getUserInfo called =====");
        const params = { action: "GetUserInfo", userId };
        console.log("[DBUG] Request params:", params);

        const data = await this.request(params, "GET");
        console.log("[DBUG] Response received:", data);

        return data.resp_code === "200" ? data.data : null;
    },

    async saveTransaction(payload) {
        console.log("===== ApiClient.saveTransaction called =====");
        const params = { action: "SaveTransaction" };
        console.log("[DBUG] Request payload:", payload);

        const data = await this.request(params, "POST", payload);
        console.log("[DBUG] Response received:", data);

        return data.resp_code === "200";
    }
};
