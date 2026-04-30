<?php
    class StoredProcCollectionList
    {        
        public $p_StatementType;
        public $p_SearchBy;
        public $p_SearchValue;
        public $p_ReportType;
        public $p_MaintenanceType;
        public $p_SQL;        
        public $p_TableName;
        public $p_outLastInsertedID;
        public $p_RecordCount;
        
        function setStatementType($p_StatementType) {$this->p_StatementType = $p_StatementType; }
        function getStatementType() { return $this->p_StatementType; }
        
        function setMaintenanceType($p_MaintenanceType) {$this->p_MaintenanceType = $p_MaintenanceType; }
        function getMaintenanceType() { return $this->p_MaintenanceType; }

        function setSearchBy($p_SearchBy) {$this->p_SearchBy = $p_SearchBy; }
        function getSearchBy() { return $this->p_SearchBy; }

        function setSearchValue($p_SearchValue) {$this->p_SearchValue = $p_SearchValue; }
        function getSearchValue() { return $this->p_SearchValue; }
        
        function setSQL($p_SQL) {$this->p_SQL = $p_SQL; }
        function getSQL() { return $this->p_SQL; }

        function setTableName($p_TableName) {$this->p_TableName = $p_TableName; }
        function getTableName() { return $this->p_TableName; }

        function setTerminalStatus($p_TerminalStatus) {$this->p_TerminalStatus = $p_TerminalStatus; }
        function getTerminalStatus() { return $this->p_TerminalStatus; }
        
        function setTerminalStatusDescription($p_TerminalStatusDescription) {$this->p_TerminalStatusDescription = $p_TerminalStatusDescription; }
        function getTerminalStatusDescription() { return $this->p_TerminalStatusDescription; }
        
        function setRecordCount($p_RecordCount) {$this->p_RecordCount = $p_RecordCount; }
        function getRecordCount() { return $this->p_RecordCount; }

        // Constructor with DB
        public function __construct($db)
        {
            $this->conn = $db;
        }

        public function spInsertInventoryMaster()
        {                 
            $StatementType = $this->getStatementType();
            $MaintenanceType = $this->getMaintenanceType();
            $SQL = $this->getSQL();            

            $sql = "CALL spInsertInventoryMaster($StatementType, $MaintenanceType, $SQL, @p_outErrorMessage)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spInsertInventoryDetail()
        {    
            $StatementType = $this->getStatementType();
            $MaintenanceType = $this->getMaintenanceType();
            $SQL = $this->getSQL();            
             
            $sql = "CALL spInsertInventoryDetail($StatementType, $MaintenanceType, $SQL, @p_outErrorMessage)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spInsertMaintenanceMaster()
        {               
            //echo '--spInsertMaintenanceMaster--';
            $StatementType = $this->getStatementType();
            $MaintenanceType = $this->getMaintenanceType();
            $SQL = $this->getSQL();  
            
            //echo 'StatementType='.$StatementType."\n";
            //echo 'MaintenanceType='.$MaintenanceType."\n";
            //echo 'SQL='.$SQL."\n";

            $sql = "CALL spInsertMaintenanceMaster($StatementType, $MaintenanceType, $SQL, @p_outErrorMessage, @p_outLastInsertID)";              
            $stmt = $this->conn->prepare($sql);                        
            if($stmt->execute()) 
            {
                // Get Last Inserted ID                
                $sql = "SELECT @p_outLastInsertID;";
                $stmt1 = $this->conn->prepare($sql); 
                $stmt1->execute();            
                $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
                $this->p_outLastInsertedID = $row['@p_outLastInsertID'];                
				return true;
            } 
            else 
            {                
				return false;
            }
        } 
        
        public function spCreateTempTable()
        {
            $StatementType = $this->getStatementType();
            $TableName = $this->getTableName();                        
             
            $sql = "CALL spCreateTempTable($StatementType, $TableName)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spInsertCollectionMaster()
        {                 
            $StatementType = $this->getStatementType();
            $MaintenanceType = $this->getMaintenanceType();
            $SQL = $this->getSQL();
            
            $sql = "CALL spInsertCollectionMaster($StatementType, $MaintenanceType, $SQL, @p_outErrorMessage, @p_outLastInsertID)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
                // Get Last Inserted ID                
                $sql = "SELECT @p_outLastInsertID;";
                $stmt1 = $this->conn->prepare($sql); 
                $stmt1->execute();            
                $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
                $this->p_outLastInsertedID = $row['@p_outLastInsertID'];

				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spInsertCollectionDetail()
        {   
            //echo '--spInsertCollectionDetail--'; 
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            $MaintenanceType = $this->getMaintenanceType();
            $SQL = $this->getSQL();            
            
            $sql = "CALL spInsertCollectionDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType, $SQL, @p_outErrorMessage, @p_outLastInsertID)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
                // Get Last Inserted ID                
                $sql = "SELECT @p_outLastInsertID;";
                $stmt1 = $this->conn->prepare($sql); 
                $stmt1->execute();            
                $row = $stmt1->fetch(PDO::FETCH_ASSOC);            
                $this->p_outLastInsertedID = $row['@p_outLastInsertID'];

				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spInsertSelectIRDetail()
        {    
            $StatementType = $this->getStatementType();
            $MaintenanceType = $this->getMaintenanceType();
            $SearchBy = $this->getSearchBy();            
            $SearchValue = $this->getSearchValue();
             
            $sql = "CALL spInsertSelectIRDetail($StatementType, $MaintenanceType, $SearchBy, $SearchValue)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spImportCSVFile($ImportType, $FileName)
        { 
            //echo '--spImportCSVFile--';
            //echo 'ImportType='.$ImportType."\n";  
            //echo 'FileName='.$FileName."\n";
        
            if (strcmp($ImportType,'Import Terminal Detail') == 0)
            {                       
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblterminaldetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (ClientID, TIID, No, TerminalSN, SerialNo, PartNo, Type, TerminalTypeID, Model, TerminalModelID, Brand, TerminalBrandID, DeliveryDate, ReceiveDate, Location, LocationID, PONo, InvNo, TerminalStatusDescription, TerminalStatus, Allocation, AssetType, Remarks);";

                        $stmt = $this->conn->prepare($sql);           
                        if($stmt->execute())
                            return true;
                        else
                            return false;                         
            }
            elseif (strcmp($ImportType,'Import SIM Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblsimdetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (SIID, BatchNo, SIMSN, SerialNo, Carrier, CarrierID, DeliveryDate, ReceiveDate, Location, LocationID, SIMStatusDescription, SIMStatus, Allocation, Remarks);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }            
            elseif (strcmp($ImportType,'FSR Import Detail Temp Data') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblfsrdetailtempdata
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (FSRID, No, Merchant, MID, TID, TimeArrived, InvoiceNo, TimeStart, BatchNo, FSR, FSRDate, FSRTime, TxnAmt, TimeEnd, TerminalSN, MerchantContactNo, MerchantRepresentative, FEName, SIMSN, PowerSN, DockSN, ClientID, ClientName, ProcessType, ServiceStatus, ServiceStatusDescription);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'FSR Import Detail') == 0)
            {   
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblfsrdetailtemp
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (No, Merchant, MID, TID, InvoiceNo, BatchNo, PAN, Date, Time, Txn_Amt, Auth_Code, Ref_No, Phone_No, Email, NRIC, Additional_Information);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'FSR Import Detail Dummy') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblfsrdetaildummy
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (FSRID, No, Merchant, MID, TID, TimeArrived, InvoiceNo, TimeStart, BatchNo, FSR, FSRDate, FSRTime, TxnAmt, TimeEnd, TerminalSN, MerchantContactNo, MerchantRepresentative, FEName, SIMSN, PowerSN, DockSN, ClientID, ClientName);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'IR Import Master') == 0)
            {   
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblinstallationrequestdetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (Reserved0,Reserved1,Reserved2,Reserved3,Reserved4,Reserved5,Reserved6,Reserved7,Reserved8,Reserved9,
                                        Reserved10,Reserved11,Reserved12,Reserved13,Reserved14,Reserved15,Reserved16,Reserved17,Reserved18,Reserved19,
                                        Reserved20,Reserved21,Reserved22,Reserved23,Reserved24,Reserved25,Reserved26,Reserved27,Reserved28,Reserved29,
                                        Reserved30,Reserved31,Reserved32,Reserved33,Reserved34,Reserved35,Reserved36,Reserved37,Reserved38,Reserved39,
                                        Reserved40,Reserved41,Reserved42,Reserved43,Reserved44,Reserved45,Reserved46,Reserved47,Reserved48,Reserved49,
                                        Reserved50,Reserved51,Reserved52,Reserved53,Reserved54,Reserved55,Reserved56,Reserved57,Reserved58,Reserved59,
                                        Reserved60,Reserved61,Reserved62);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'IR Import Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblirdetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (IRID, ParticularID, MerchantID, IRNo, IRDate, InstallationDate, MerchantName, Name, TID, MID, 
                        IRStatus, IRStatusDescription, ClientID, ClientName, 
                        ProcessType, ProcessedDateTime, ModifiedDateTime, ProcessedBy, ModifiedBy, 
                        TempTerminalSerial, TempBaseSerial, TempSimSerial, TempStatus, TempStatusDate, TempAppVersion, TempAppCRC,
                        SET_UP, REQUEST_FOR, ALIPAY_TID, ALIPAY_MID, WECHAT_TID, WECHAT_MID, DCC_MERCHANT, OTHER_SPECIAL_INSTRUCTION, POS_TYPE, REQUESTOR, RequestTypeID);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'IR Import Detail Repo') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblirdetailrepo
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (IRID, ParticularID, MerchantID, IRNo, IRDate, InstallationDate, MerchantName, Name, TID, MID, IRStatus, IRStatusDescription, ClientID, ClientName, ProcessType, ProcessedDateTime, ModifiedDateTime, ProcessedBy, ModifiedBy, TempTerminalSerial, TempBaseSerial, TempSimSerial, TempStatus, TempStatusDate);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'Region Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblregion
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (Region);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'City Import Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblcity
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (City);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'Province Import Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblprovince
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (Name);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'Region Province Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblregiondetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n' 
                        IGNORE 0 LINES (RegionType, Province);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'Merchant Import Detail') == 0)
            {              
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblparticular
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (Name, Address, Address2, Address3, Address4, ProvinceID, CityID, ParticularTypeID, ParticularDescription, ContactPerson, ContactNumber, TelNo, Mobile, Email, ContractTerms, RegionID, RegionType, Region, Province, AreaCode);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }            
            elseif (strcmp($ImportType,'ERM Import Detail') == 0)
            {                      
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblermdetailtemp
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (No, Merchant, MID, TID, InvoiceNo, BatchNo, PAN, FSRDate, FSRTime, TxnType, TxnAmt, AuthCode, RefNo, PhoneNo, Email, NRIC, AddInfo);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'ERM Import Detail Repo') == 0)
            {                      
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblermdetailrepo
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (No, Merchant, MID, TID, InvoiceNo, BatchNo, PAN, FSRDate, FSRTime, TxnType, TxnAmt, AuthCode, RefNo, PhoneNo, Email, NRIC, AddInfo);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'DTR Import Detail') == 0)
            {                      
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tbldtrdetailtemp
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (No, ParticularID, IDNo, FullName, Date, DTRDate, WeekDay, CheckIn, CheckOut, TCheckInOut, OvertimeIn, OvertimeOut, TOvertime, Remarks);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'DTR Import Detail Repo') == 0)
            {                      
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tbldtrdetailrepo
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (No, ParticularID, IDNo, FullName, Date, DTRDate, WeekDay, CheckIn, CheckOut, TCheckInOut, OvertimeIn, OvertimeOut, TOvertime, Remarks);";

                        $stmt = $this->conn->prepare($sql);             
                        if($stmt->execute())
                        {                           
                            return true;
                        }
                        else
                        {                           
                            return false;
                        }
                            
            }
            elseif (strcmp($ImportType,'Import Stock Detail') == 0)
            {                       
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tblstockdetail
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (ClientID, StockID, No, SerialNo, PartNo, TerminalTypeID, TerminalModelID, TerminalBrandID, DeliveryDate, ReceiveDate, 
                        LocationID, PONo, InvNo, StockStatus, Allocation, AssetType, Remarks);";

                        $stmt = $this->conn->prepare($sql);           
                        if($stmt->execute())
                            return true;
                        else
                            return false;                         
            }
            elseif (strcmp($ImportType,'ERM Settlement Report') == 0)
            {                       
                $sql = "LOAD DATA LOCAL INFILE '$FileName'
                        INTO TABLE tbltempsettlement
                        CHARACTER SET 'utf8'
                        FIELDS TERMINATED BY ',' 
                        LINES TERMINATED BY '\r\n'
                        IGNORE 0 LINES (Field0, Field1, Field2, Field3, Field4, Field5, Field6, Field7, Field8, Field9, Field10, Field11, Field12, Field13, Field14, Field15);";

                        $stmt = $this->conn->prepare($sql);           
                        if($stmt->execute())
                            return true;
                        else
                            return false;                         
            }
                        
        }

        public function spCheckDuplicate($ImportType)
        {   
            //echo '--spCheckDuplicate--';
            //echo 'ImportType='.$ImportType."\n";

            if (strcmp($ImportType,'Import Terminal Detail') == 0)
            {              
                $sql = "CALL spCheckDuplicateTerminal('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;    
                }      
            }
            elseif (strcmp($ImportType,'Import SIM Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateSIM('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'FSR Import Detail Temp Data') == 0)
            {               
                $sql = "CALL spCheckDuplicateFSRTempData('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {                    
                    return true;
                }
                else
                {                    
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'FSR Import Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateFSR('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {                    
                    return true;
                }
                else
                {                    
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'FSR Import Detail Dummy') == 0)
            {               
                $sql = "CALL spCheckDuplicateFSRDummy('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {                    
                    return true;
                }
                else
                {                    
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'IR Import Master') == 0)
            {               
                $sql = "CALL spCheckDuplicateIRMaster('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'IR Import Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateIRDetail('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'City Import Detail') == 0)
            {                    
                $sql = "CALL spCheckDuplicateCity('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'Province Import Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateProvince('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'Merchant Import Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateMerchant('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }           
            elseif (strcmp($ImportType,'ERM Import Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateERM('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }         
            elseif (strcmp($ImportType,'TimeSheet Detail') == 0)
            {               
                $sql = "CALL spCheckDuplicateTimeSheet('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
            elseif (strcmp($ImportType,'Import Stock Detail') == 0)
            {              
                $sql = "CALL spCheckDuplicateStock('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;    
                }      
            }
                        
        }

        public function spCheckVoidSales($ImportType)
        {
            if (strcmp($ImportType,'ERM Import Detail') == 0)
            {               
                $sql = "CALL spCheckVoidSalesERM('Search', 'Duplicate', '')";                             
                $stmt = $this->conn->prepare($sql); 
                if($stmt->execute())
                {
                    return true;
                }
                else
                {
                    return false;  
                }        
            }
        }

        public function spCheckUpdateTerminalStatus($SearchValue, $TerminalStatus, $TerminalStatusDescription)
        {   
            //echo '--spCheckUpdateTerminalStatus--';            
            //echo 'SearchValue='.$SearchValue."\n";
            //echo 'TerminalStatus='.$TerminalStatus."\n";
            //echo 'TerminalStatusDescription='.$TerminalStatusDescription."\n";

            $sql = "CALL spCheckUpdateTerminalStatus('Search', 'Update', $SearchValue, $TerminalStatus, $TerminalStatusDescription)";                             
            $stmt = $this->conn->prepare($sql); 
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;    
            }
                      
        }

        public function spCheckUpdateFSRStatus($SearchValue, $FSRStatus, $FSRStatusDescription)
        {   
            //echo '--spCheckUpdateFSRStatus--';                        
            //echo 'FSRStatus='.$FSRStatus."\n";
            //echo 'FSRStatusDescription='.$FSRStatusDescription."\n";

            $sql = "CALL spCheckUpdateFSRStatus('Search', 'Update', $SearchValue, $FSRStatus, $FSRStatusDescription)";                             
            $stmt = $this->conn->prepare($sql); 
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;    
            }
                      
        }

        public function spCheckUpdateFSRServiceStatus($SearchValue, $FSRStatus, $FSRStatusDescription)
        {   
            //echo '--spCheckUpdateFSRStatus--';                        
            //echo 'FSRStatus='.$FSRStatus."\n";
            //echo 'FSRStatusDescription='.$FSRStatusDescription."\n";

            $sql = "CALL spCheckUpdateFSRServiceStatus('Search', 'Update', $SearchValue, $FSRStatus, $FSRStatusDescription)";                             
            $stmt = $this->conn->prepare($sql); 
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;    
            }
                      
        }

        public function spCheckUpdateFSRDetail()
        {               
            $sql = "CALL spCheckUpdateFSRDetail('Search', 'Update', '')";                             
            $stmt = $this->conn->prepare($sql); 
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;    
            }
                      
        }

        public function spCheckUpdateFSRDetailTempData()
        {               
            $sql = "CALL spCheckUpdateFSRDetailTempData('Search', 'Update', '')";                             
            $stmt = $this->conn->prepare($sql); 
            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;    
            }
                      
        }

        public function spDeleteCollectionDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType)
        {                
            //echo 'StatementType='.$StatementType;
            //echo 'SearchBy='.$SearchBy;
            //echo 'SearchValue='.$SearchValue;
            //echo 'MaintenanceType='.$MaintenanceType;

            $sql = "CALL spDeleteCollectionDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
        
        public function spInsertSelectCollectionDetail()
        {   
            //echo '--spInsertSelectCollectionDetail--';  
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            $MaintenanceType = $this->getMaintenanceType();

            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            //echo 'MaintenanceType='.$MaintenanceType."\n";

            $sql = "CALL spInsertSelectCollectionDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType)";     
            //echo 'sql='.$sql."\n";       
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }

        public function spProcessERMDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType)
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            $MaintenanceType = $this->getMaintenanceType();
            
            //echo 'spProcessERMDetail'."\n";        
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            //echo 'MaintenanceType='.$MaintenanceType."\n";
            
            $sql = "CALL spProcessERMDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
        
        public function spProcessTimeSheet($StatementType, $SearchBy, $SearchValue)
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            $MaintenanceType = $this->getMaintenanceType();
            
            //echo 'spProcessTimeSheet'."\n";        
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            
            $sql = "CALL spProcessTimeSheet($StatementType, $SearchBy, $SearchValue)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
        
        public function spGenerateTerminalSummary($StatementType, $SearchBy, $SearchValue)
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            //echo 'spGenerateTerminalSummary'."\n";        
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            
            $sql = "CALL spGenerateTerminalSummary($StatementType, $SearchBy, $SearchValue)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
        
        public function spGenerateSIMSummary($StatementType, $SearchBy, $SearchValue)
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            //echo 'spGenerateTerminalSummary'."\n";        
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            
            $sql = "CALL spGenerateSIMSummary($StatementType, $SearchBy, $SearchValue)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
        
        public function spGenerateInstallationSummary($StatementType, $SearchBy, $SearchValue)
        {   
            $StatementType = $this->getStatementType();
            $SearchBy = $this->getSearchBy();
            $SearchValue = $this->getSearchValue();
            
            //echo 'spGenerateInstallationSummary'."\n";        
            //echo 'StatementType='.$StatementType."\n";
            //echo 'SearchBy='.$SearchBy."\n";
            //echo 'SearchValue='.$SearchValue."\n";
            
            $sql = "CALL spGenerateInstallationSummary($StatementType, $SearchBy, $SearchValue)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) 
            {
				return true;
            } 
            else 
            {
				return false;
            }
        }
    }
?>