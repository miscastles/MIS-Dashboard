<?php
    include_once '../function/function.php';
    class StoredProcViewList
    {                        
        public $p_StatementType;
        public $p_SearchBy;
        public $p_SearchValue;
        public $p_ReportType;
        public $p_TableName;
        public $p_OffSet;
        public $p_LIMIT = 10;
        public $p_MAX_LIMIT = 2;
        public $p_OutPage;
        public $p_RecordCount;
        public $p_outParamValue;
        public $p_outDescription;
        public $p_ServiceTypeID;
        public $p_ServiceTypeCode;
        public $p_ServiceTypeDescription;
        public $p_MerchantName;
        public $p_TID;
        public $p_MID;
        public $p_TerminalSN;
        public $p_TerminalType;
        public $p_TerminalModel;
        public $p_TerminalBrand;
        public $p_TerminalStatus;
        public $p_ParticularName;
        public $p_Name;
        public $p_IRNo;
        public $p_City;
        public $p_Province;  
        public $p_IRStatus;
        public $p_IRDateFrom;
        public $p_IRDateTo;      

        function setStatementType($p_StatementType) {$this->p_StatementType = $p_StatementType; }
        function getStatementType() { return $this->p_StatementType; }
        
        function setSearchBy($p_SearchBy) {$this->p_SearchBy = $p_SearchBy; }
        function getSearchBy() { return $this->p_SearchBy; }
        
        function setSearchValue($p_SearchValue) {$this->p_SearchValue = $p_SearchValue; }
		function getSearchValue() { return $this->p_SearchValue; }
       
        function setServiceTypeID($p_ServiceTypeID) {$this->p_ServiceTypeID = $p_ServiceTypeID; }
        function getServiceTypeID() { return $this->p_ServiceTypeID; }

        function setServiceTypeCode($p_ServiceTypeCode) {$this->p_ServiceTypeCode = $p_ServiceTypeCode; }
        function getServiceTypeCode() { return $this->p_ServiceTypeCode; }

        function setServiceTypeDescription($p_ServiceTypeDescription) {$this->p_ServiceTypeDescription = $p_ServiceTypeDescription; }
        function getServiceTypeDescription() { return $this->p_ServiceTypeDescription; }

        function setMerchantName($p_MerchantName) {$this->p_MerchantName = $p_MerchantName; }
        function getMerchantName() { return $this->p_MerchantName; }

        function setTID($p_TID) {$this->p_TID = $p_TID; }
        function getTID() { return $this->p_TID; }

        function setMID($p_MID) {$this->p_MID = $p_MID; }
        function getMID() { return $this->p_MID; }

        function setTerminalSN($p_TerminalSN) {$this->p_TerminalSN = $p_TerminalSN; }
        function getTerminalSN() { return $this->p_TerminalSN; }

        function setTerminalType($p_TerminalType) {$this->p_TerminalType = $p_TerminalType; }
        function getTerminalType() { return $this->p_TerminalType; }

        function setTerminalModel($p_TerminalModel) {$this->p_TerminalModel = $p_TerminalModel; }
        function getTerminalModel() { return $this->p_TerminalModel; }

        function setTerminalBrand($p_TerminalBrand) {$this->p_TerminalBrand = $p_TerminalBrand; }
        function getTerminalBrand() { return $this->p_TerminalBrand; }

        function setTerminalStatus($p_TerminalStatus) {$this->p_TerminalStatus = $p_TerminalStatus; }
        function getTerminalStatus() { return $this->p_TerminalStatus; }

        function setIRStatus($p_IRStatus) {$this->p_IRStatus = $p_IRStatus; }
        function getIRStatus() { return $this->p_IRStatus; }
        
        function setIRDateFrom($p_IRDateFrom) {$this->p_IRDateFrom = $p_IRDateFrom; }
        function getIRDateFrom() { return $this->p_IRDateFrom; }

        function setIRDateTo($p_IRDateTo) {$this->p_IRDateTo = $p_IRDateTo; }
        function getIRDateTo() { return $this->p_IRDateTo; }

        function setParticularName($p_ParticularName) {$this->p_ParticularName = $p_ParticularName; }
        function getParticularName() { return $this->p_ParticularName; }

        function setName($p_Name) {$this->p_Name = $p_Name; }
        function getName() { return $this->p_Name; }

        function setIRNo($p_IRNo) {$this->p_IRNo = $p_IRNo; }
        function getIRNo() { return $this->p_IRNo; }

        function setCity($p_City) {$this->p_City = $p_City; }
        function getCity() { return $this->p_City; }

        function setProvince($p_Province) {$this->p_Province = $p_Province; }
        function getProvince() { return $this->p_Province; }

        function setRegion($p_Region) {$this->p_Region = $p_Region; }
        function getRegion() { return $this->p_Region; }

        function setReportType($p_ReportType) {$this->p_ReportType = $p_ReportType; }
        function getReportType() { return $this->p_ReportType; }
    
        // Constructor with DB
        public function __construct($db)
        {
            $this->conn = $db;
        }

        public function spViewCity()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewCity($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewClient()
        {                              
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            $sql = "CALL spViewClient($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewEquipment()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewEquipment($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        public function spViewFE()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewFE($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }        

        public function spViewMasterFile()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewMasterFile($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewMasterFileWithOffSet()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewMasterFileWithOffSet($StatementType, $SearchBy, $SearchValue, $this->p_OffSet)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewMerchant()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewMerchant($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewProvince()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewProvince($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewReason()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewReason($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewUser()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewUser($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewReceiveFormDetail()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewReceiveFormDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewReceiveFormMaster()
        {       
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewReceiveFormMaster($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
    
        public function spViewRequestFormDetail()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            $sql = "CALL spViewRequestFormDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewRequestFormMaster()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewRequestFormMaster($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spGetTableTotalPage()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spGetTableTotalPage($this->p_StatementType, $this->p_TableName, $this->p_LIMIT)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();                        
            return $stmt;
        }

        public function spCheckSerialNo()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spCheckSerialNo($StatementType, $SearchBy, $SearchValue, @p_outCount)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();
            
            // Get OUT Field Value
            $sql = "SELECT @p_outCount;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outCount'];
            return $stmt;
        }

        public function spGetDescription()
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "call spGetDescription($StatementType, $SearchBy, $SearchValue, @p_outDescription);";             
            $stmt = $this->conn->prepare($sql);                        
            $stmt->execute();                                        

            // Get OUT Field Value
            $sql = "SELECT @p_outDescription;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);
            $this->p_outParamValue = $row['@p_outDescription']; 
            return $stmt;
        } 

        public function spViewServiceProvider()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewServiceProvider($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewServiceType()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewServiceType($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewOtherServiceType()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewOtherServiceType($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewTerminalType()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTerminalType($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewTerminalModel()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTerminalModel($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewTerminalBrand()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTerminalBrand($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewTerminalStatus()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTerminalStatus($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewMapping()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewMapping($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewParticular()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewParticular($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spGetLastInsertID()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            $sql = "CALL spGetLastInsertID($StatementType, $SearchBy, $SearchValue, @p_outLastInsertID)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            
            // Get OUT Field Value
            $sql = "SELECT @p_outLastInsertID;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outLastInsertID'];                        
            return $stmt;
        }

        public function spViewAdvanceFSR()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            $sql = "CALL spViewAdvanceFSR($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewAdvanceTerminal()
        {     
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            $sql = "CALL spViewAdvanceTerminal($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewAdvanceParticular()
        {
            //echo '--spViewAdvanceParticular--';
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            //$ParticularName = $this->getParticularName();

            //echo 'StatementType='.$StatementType;
            //echo 'SearchBy='.$SearchBy;
            //echo 'SearchValue='.$SearchValue;
            //echo 'ParticularName='.$ParticularName;

            $sql = "CALL spViewAdvanceParticular($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spCheckRecordExist()
        {
            //echo '--spCheckRecordExist--';
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            //echo 'StatementType='.$StatementType;
            //echo 'SearchBy='.$SearchBy;
            //echo 'SearchValue='.$SearchValue;            

            $sql = "CALL spCheckRecordExist($StatementType, $SearchBy, $SearchValue, @p_outCount)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();

            // Get OUT Field Value
            $this->p_outParamValue = 0;
            $sql = "SELECT @p_outCount;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outCount'];
            //echo 'p_outParamValue='.$this->p_outParamValue;
            return $stmt;
        }

        public function spViewAdvanceIR()
        {
            //echo '--spViewAdvanceIR--';
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            
            $sql = "CALL spViewAdvanceIR($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewAdvanceTA()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();           
                      
            $sql = "CALL spViewAdvanceTA($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewReport()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();                    
                      
            $sql = "CALL spViewReport($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewHeader()
        {               
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewHeader($StatementType, $SearchBy, $SearchValue)";          
            $stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewRegion()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            //echo '--spViewRegion--'."\n";
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";

            $sql = "CALL spViewRegion($StatementType, $SearchBy, $SearchValue)";             
                $stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        public function spViewSystem()
        {      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewSystem($StatementType, $SearchBy, $SearchValue)";             
                $stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewCount()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewCount($StatementType, $SearchBy, $SearchValue, @p_outCount)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();

            // Get OUT Field Value
            $this->p_outParamValue = 0;
            $sql = "SELECT @p_outCount;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outCount'];
            //echo 'p_outParamValue='.$this->p_outParamValue;
            return $stmt;
        }
        
        public function spViewTotal()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTotal($StatementType, $SearchBy, $SearchValue, @p_outTotal)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();

            // Get OUT Field Value
            $this->p_outParamValue = 0;
            $sql = "SELECT @p_outTotal;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outTotal'];
            //echo 'p_outParamValue='.$this->p_outParamValue;
            return $stmt;
        }

        public function spViewFSRAttempt()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewFSRAttempt($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spCheckControlID()
        {
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spCheckControlID($StatementType, $SearchBy, $SearchValue, @p_outID)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();
            
            // Get OUT Field Value
            $this->p_outParamValue = 0;
            $sql = "SELECT @p_outID;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
            $this->p_outParamValue = $row['@p_outID'];
            return $stmt;
        }

        public function spViewRegionDetail()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewRegionDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spDashboardRegion($StatementType, $SearchBy, $SearchValue)
        {                
            $sql = "CALL spDashboardRegion($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spDashboardClient($StatementType, $SearchBy, $SearchValue)
        {              
            $sql = "CALL spDashboardClient($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spDashboardTerminal($StatementType, $SearchBy, $SearchValue)
        {                
            $sql = "CALL spDashboardTerminal($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewServiceCall()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewServiceCall($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewServicingDetail()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewServicingDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewSIMDetail()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewSIMDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewTerminalDetail()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTerminalDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewParticularDetail()
        {            
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewParticularDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewExpenses()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewExpenses($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewFSR()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewFSR($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewERM()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewERM($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewNotification()
        {    
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewNotification($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }

        public function spViewItem()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewItem($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewType()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewType($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewHoliday()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewHoliday($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewLeaveType()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewLeaveType($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewDepartment()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewDepartment($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewPosition()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewPosition($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spGetInfoDetail()
        {      
            //echo '--spGetInfoDetail--';      
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spGetInfoDetail($StatementType, $SearchBy, $SearchValue, @p_outResult)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();            
            $stmt->closeCursor();

            // Get OUT Field Value
            $this->p_outParamValue = 0;
            $sql = "SELECT @p_outResult;";
            $stmt1 = $this->conn->prepare($sql); 
            $stmt1->execute();            
            $row = $stmt1->fetch(PDO::FETCH_ASSOC);
            //echo 'p_outResult='.$row['@p_outResult'];           
            $this->p_outParamValue = $row['@p_outResult'];
            //echo 'p_outParamValue='.$this->p_outParamValue;
            return $stmt;
        }
        
        public function spViewTimeSheet()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewTimeSheet($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewWorkArrangement()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewWorkArrangement($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewLeaveDetail()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewLeaveDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewPrivacy()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewPrivacy($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
        
        public function spViewAdvanceDetail()
        {        
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();

            $sql = "CALL spViewAdvanceDetail($StatementType, $SearchBy, $SearchValue)";             
			$stmt = $this->conn->prepare($sql);            
            $stmt->execute();
            return $stmt;
        }
    }
?>