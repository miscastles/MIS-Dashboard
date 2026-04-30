<?php
    class StoredProcInsertUpdateList
    {                        
        private $p_StatementType;
        private $p_MaintenanceType;
        private $p_SearchBy;
        private $p_SearchValue;
        private $p_ReportType;
        private $p_TableName;
        
        // Ids
        private $p_EquipmentID;
        private $p_CityID;
        private $p_ClientID;
        private $p_FEID;
        private $p_ProductID;
        private $p_TypeID;
        private $p_ModelID;
        private $p_BrandID;
        private $p_UoMID;
        private $p_StatusID;
        private $p_MerchantID;      
        private $p_ProvinceID;
        private $p_ReasonID;
        private $p_ServiceTypeID;
        private $p_UserID;
        private $p_ProviderID;
        private $p_TerminalStatusID;
        private $p_ParticularID;
        private $p_ParticularTypeID;
        
        private $p_Code;
        private $p_Description;                        
        private $p_City;
        private $p_Name;
        private $p_Address;        
        private $p_Address2;        
        private $p_Address3;        
        private $p_Address4;        
        private $p_ContactPerson;
        private $p_ContactNo;                
        private $p_TypeDescription;        
        private $p_ModelDescription;                
        private $p_UoMDescription;
        private $p_SerialNo;
        private $p_Barcode;
        private $p_OnHand;        
        private $p_StatusDescription;
        private $p_DateTimeModified;
        private $p_ModifiedBy;        
        private $p_ProvinceName;        
        private $p_UserName;
        private $p_Password;
        private $p_FullName;
        private $p_UserType;                   
        private $p_TelNo;
        private $p_Mobile;
        private $p_Fax;
        private $p_Email;
        private $p_ContractTerms;
        private $p_ParticularDescription;               

        private $p_SMSMobileNo;
        private $p_SMSMessage;        

        // Set Properties Ids    
        function setCityID($p_CityID) {$this->CityID = $p_CityID; }
        function getCityID() { return $this->CityID; }

        function setClientId($p_ClientID) {$this->ClientID = $p_ClientID; }
        function getClientId() { return $this->ClientID; }

        function setEquipmentID($p_EquipmentID) {$this->EquipmentID = $p_EquipmentID; }
        function getEquipmentID() { return $this->EquipmentID; }
        
        function setFEID($p_FEID) {$this->FEID = $p_FEID; }
        function getFEID() { return $this->FEID; }

        function setProductID($p_ProductID) {$this->ProductID = $p_ProductID; }
        function getProductID() { return $this->ProductID; }

        function setTypeID($p_TypeID) {$this->TypeID = $p_TypeID; }
        function getTypeID() { return $this->TypeID; }

        function setModelID($p_ModelID) {$this->ModelID = $p_ModelID; }
        function getModelID() { return $this->ModelID; }
        
        function setBrandID($p_BrandID) {$this->BrandID = $p_BrandID; }
        function getBrandID() { return $this->BrandID; }

        function setUoMID($p_UoMID) {$this->UoMID = $p_UoMID; }
        function getUoMID() { return $this->UoMID; }

        function setStatusID($p_StatusID) {$this->StatusID = $p_StatusID; }
        function getStatusID() { return $this->StatusID; }

        function setStatusDescription($p_StatusDescription) {$this->StatusDescription = $p_StatusDescription; }
         function getStatusDescription() { return $this->StatusDescription; }

        function setMerchantID($p_MerchantID) {$this->MerchantID = $p_MerchantID; }
        function getMerchantID() { return $this->MerchantID; }

        function setProvinceID($p_ProvinceID) {$this->ProvinceID = $p_ProvinceID; }
        function getProvinceID() { return $this->ProvinceID; }

        function setReasonID($p_ReasonID) {$this->ReasonID = $p_ReasonID; }
        function getReasonID() { return $this->ReasonID; }

        function setServiceTypeID($p_ServiceTypeID) {$this->ServiceTypeID = $p_ServiceTypeID; }
        function getServiceTypeID() { return $this->ServiceTypeID; }

        function setUserID($p_UserID) {$this->UserID = $p_UserID; }
        function getUserID() { return $this->UserID; }

        function setProviderID($p_ProviderID) {$this->ProviderID = $p_ProviderID; }
        function getProviderID() { return $this->ProviderID; }

        function setTerminalStatusID($p_TerminalStatusID) {$this->TerminalStatusID = $p_TerminalStatusID; }
        function getTerminalStatusID() { return $this->TerminalStatusID; }

        function setParticularID($p_ParticularID) {$this->ParticularID = $p_ParticularID; }
        function getParticularID() { return $this->ParticularID; }

        function setParticularTypeID($p_ParticularTypeID) {$this->ParticularTypeID = $p_ParticularTypeID; }
        function getParticularTypeID() { return $this->ParticularTypeID; }
        // Set Properties Ids

        function setName($p_Name) {$this->Name = $p_Name; }
        function getName() { return $this->Name; }
        
        function setAddress($p_Address) {$this->Address = $p_Address; }
        function getAddress() { return $this->Address; }
        
        function setAddress2($p_Address2) {$this->Address2 = $p_Address2; }
        function getAddress2() { return $this->Address2; }
         
        function setAddress3($p_Address3) {$this->Address3 = $p_Address3; }
        function getAddress3() { return $this->Address3; }

        function setAddress4($p_Address4) {$this->Address4 = $p_Address4; }
        function getAddress4() { return $this->Address4; }

        function setCity($p_City) {$this->City = $p_City; }
        function getCity() { return $this->City; }
        
        function setCode($p_Code) {$this->Code = $p_Code; }
        function getCode() { return $this->Code; }

        function setDescription($p_Description) {$this->Description = $p_Description; }
        function getDescription() { return $this->Description; }
        
        function setContactPerson($p_ContactPerson) {$this->ContactPerson = $p_ContactPerson; }
        function getContactPerson() { return $this->ContactPerson; }
        
        function setContactNo($p_ContactNo) {$this->ContactNo = $p_ContactNo; }
        function getContactNo() { return $this->ContactNo; }
        
        function setTypeDescription($p_TypeDescription) {$this->TypeDescription = $p_TypeDescription; }
        function getTypeDescription() { return $this->TypeDescription; }

        function setModelDescription($p_ModelDescription) {$this->ModelDescription = $p_ModelDescription; }
        function getModelDescription() { return $this->ModelDescription; }

        function setUoMDescription($p_UoMDescription) {$this->UoMDescription = $p_UoMDescription; }
        function getUoMDescription() { return $this->UoMDescription; }

        function setSerialNo($p_SerialNo) {$this->SerialNo = $p_SerialNo; }
        function getSerialNo() { return $this->SerialNo; }

        function setBarcode($p_Barcode) {$this->Barcode = $p_Barcode; }
        function getBarcode() { return $this->Barcode; }

        function setOnHand($p_OnHand) {$this->OnHand = $p_OnHand; }
        function getOnHand() { return $this->OnHand; }
        
        function setDateTimeModified($p_DateTimeModified) {$this->DateTimeModified = $p_DateTimeModified; }
        function getDateTimeModified() { return $this->DateTimeModified; }

        function setModifiedBy($p_ModifiedBy) {$this->ModifiedBy = $p_ModifiedBy; }
        function getModifiedBy() { return $this->ModifiedBy; }

        function setProvinceName($p_ProvinceName) {$this->ProvinceName = $p_ProvinceName; }
        function getProvinceName() { return $this->ProvinceName; }

        function setUserName($p_UserName) {$this->UserName = $p_UserName; }
        function getUserName() { return $this->UserName; }

        function setPassword($p_Password) {$this->Password = $p_Password; }
        function getPassword() { return $this->Password; }

        function setFullName($p_FullName) {$this->FullName = $p_FullName; }
        function getFullName() { return $this->FullName; }

        function setUserType($p_UserType) {$this->UserType = $p_UserType; }
        function getUserType() { return $this->UserType; }

        function setTelNo($p_TelNo) {$this->TelNo = $p_TelNo; }
        function getTelNo() { return $this->TelNo; }

        function setMobile($p_Mobile) {$this->Mobile = $p_Mobile; }
        function getMobile() { return $this->Mobile; }

        function setFax($p_Fax) {$this->Fax = $p_Fax; }
        function getFax() { return $this->Fax; }

        function setContractTerms($p_ContractTerms) {$this->ContractTerms = $p_ContractTerms; }
        function getContractTerms() { return $this->ContractTerms; }

        function setParticularDescription($p_ParticularDescription) {$this->ParticularDescription = $p_ParticularDescription; }
        function getParticularDescription() { return $this->ParticularDescription; }
        
        function setEmail($p_Email) {$this->Email = $p_Email; }
        function getEmail() { return $this->Email; }

        // SMS
        function setSMSMobileNo($p_SMSMobileNo) {$this->SMSMobileNo = $p_SMSMobileNo; }
        function getSMSMobileNo() { return $this->SMSMobileNo; }

        function setSMSMessage($p_SMSMessage) {$this->SMSMessage = $p_SMSMessage; }
        function getSMSMessage() { return $this->SMSMessage; }

        // Search Properties
        function setStatementType($p_StatementType) {$this->p_StatementType = $p_StatementType; }
        function getStatementType() { return $this->p_StatementType; }
        
        function setMaintenanceType($p_MaintenanceType) {$this->p_MaintenanceType = $p_MaintenanceType; }
        function getMaintenanceType() { return $this->p_MaintenanceType; }

        function setSearchBy($p_SearchBy) {$this->p_SearchBy = $p_SearchBy; }
        function getSearchBy() { return $this->p_SearchBy; }
        
        function setSearchValue($p_SearchValue) {$this->p_SearchValue = $p_SearchValue; }
		  function getSearchValue() { return $this->p_SearchValue; }
                       
        // Constructor with DB
        public function __construct($db)
        {
            $this->conn = $db;
        }

        public function spCityInsertUpdate()
        {     
            $CityID = $this->getCityID();
            $City = $this->getCity();            
            $StatementType = $this->getStatementType();

            $sql = "CALL spCityInsertUpdate($CityID, $City, $StatementType)";                                 
			$stmt = $this->conn->prepare($sql);                        
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }                      
        }
    
        public function spClientInsertUpdate()
        {   
            $ClientID = $this->getClientID();            
            $Name = $this->getName();
            $Address = $this->getAddress();
            $CityID = $this->getCityID();
            $City = $this->getCity();
            $ContactPerson = $this->getContactPerson();
            $ContactNo = $this->getContactNo();
            $StatementType = $this->getStatementType();

            $sql = "CALL spClientInsertUpdate($ClientID, $Name, $Address, $CityID, $City, $ContactPerson, $ContactNo, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }

        public function spEquipmentInsertUpdate()
        {       
            $EquipmentID = $this->getEquipmentID();
            $Description = $this->getDescription();            
            $StatementType = $this->getStatementType();

            $sql = "CALL spEquipmentInsertUpdate($EquipmentID, $Description, $this->p_StatementType)";            
			$stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        } 

        public function spFEInsertUpdate()
        {               
            $FEID = $this->getFEID();
            $Name = $this->getName();            
            $Address = $this->getAddress();
            $ContactNo = $this->getContactNo();            
            $StatementType = $this->getStatementType();

            $sql = "CALL spFEInsertUpdate($FEID, $Name, $Address, $ContactNo, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }
        
        public function spMasterFileInsertUpdate()
        {
            $ProductID = $this->getProductID(); 
            $TypeID = $this->getTypeID(); 
            $TypeDescription = $this->getTypeDescription(); 
            $ModelID = $this->getModelID(); 
            $ModelDescription = $this->getModelDescription(); 
            $Description = $this->getDescription(); 
            $UoMID = $this->getUoMID(); 
            $UoMDescription = $this->getUoMDescription(); 
            $SerialNo = $this->getSerialNo(); 
            $Barcode = $this->getBarcode(); 
            $OnHand = $this->getOnHand(); 
            $StatusID = $this->getStatusID(); 
            $StatusDescription = $this->getStatusDescription();
            $DateTimeModified = $this->getDateTimeModified();
            $ModifiedBy = $this->getModifiedBy();
            $StatementType = $this->getStatementType();
            
            $sql = "CALL spMasterFileInsertUpdate($ProductID, $TypeID, $TypeDescription, $ModelID, $ModelDescription, $Description, $UoMID, $UoMDescription, $SerialNo, $Barcode, $OnHand, $StatusID, $StatusDescription, $DateTimeModified, $ModifiedBy,$StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }

        public function spMerchantInsertUpdate()
        {
            $MerchantID = $this->getMerchantID(); 
            $Name = $this->getName(); 
            $Address = $this->getAddress(); 
            $CityID = $this->getCityID(); 
            $City = $this->getCity(); 
            $ProvinceID = $this->getProvinceID(); 
            $ProvinceName = $this->getProvinceName(); 
            $ContactPerson = $this->getContactPerson(); 
            $ContactNo = $this->getContactNo(); 
            $StatementType = $this->getStatementType(); 

            $sql = "CALL spMerchantInsertUpdate($MerchantID, $Name, $Address, $CityID, $City, $ProvinceID, $ProvinceName, $ContactPerson, $ContactNo, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }

        public function spProvinceInsertUpdate()
        {
            $ProvinceID = $this->getProvinceID();
            $Name = $this->getName();
            $StatementType = $this->getStatementType();

            $sql = "CALL spProvinceInsertUpdate($ProvinceID, $Name, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }

        public function spReasonInsertUpdate()
        {
            $ReasonID = $this->getReasonID();
            $Description = $this->getDescription();
            $StatementType = $this->getStatementType();            

            $sql = "CALL spReasonInsertUpdate($ReasonID, $Description, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            } 
        }

        public function spServiceTypeInsertUpdate()
        {
            $ServiceTypeID = $this->getServiceTypeID();
            $Description = $this->getDescription();
            $Code = $this->getCode();
            $StatementType = $this->getStatementType();                        

            $sql = "CALL spServiceTypeInsertUpdate($ServiceTypeID, $Description, $Code, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spStatusInsertUpdate()
        {
            $StatusID = $this->getStatusID();
            $Description = $this->getDescription();
            $StatementType = $this->getStatementType();                                    

            $sql = "CALL spStatusInsertUpdate($StatusID, $Description, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }
        
        public function spTerminalTypeInsertUpdate()
        {
            $TypeID = $this->getTypeID();
            $Description = $this->getDescription();
            $StatementType = $this->getStatementType();                        

            $sql = "CALL spTerminalTypeInsertUpdate($TypeID, $Description, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spTerminalModelInsertUpdate()
        {
            $ModelID = $this->getModelID();
            $Description = $this->getDescription();
            $StatementType = $this->getStatementType();                        

            $sql = "CALL spTerminalModelInsertUpdate($ModelID, $Description, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spTerminalBrandInsertUpdate()
        {
            $TypeID = $this->getTypeID();
            $Description = $this->getDescription();
            $StatementType = $this->getStatementType();                        

            $sql = "CALL spTerminalBrandInsertUpdate($TypeID, $Description, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spTerminalStatusInsertUpdate()
        {   
            //echo '--spTerminalStatusInsertUpdate--';         
            $StatementType = $this->getStatementType();  
            $TypeID = $this->getTerminalStatusID();                      
            $Description = $this->getDescription();

            //echo 'StatementType='.$StatementType."\n";
            //echo 'TypeID='.$TypeID."\n";
            //echo 'Description='.$Description."\n";

            $sql = "CALL spTerminalStatusInsertUpdate($StatementType, $TypeID, $Description)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spUoMInsertUpdate()
        {
            $UserID = $this->getUserID();
            $UserName = $this->getUserName();
            $Password = $this->getPassword();
            $FullName = $this->getFullName();
            $UserType = $this->getUserType();
            $StatementType = $this->getStatementType();
                    
            $sql = "CALL spUserInsertUpdate($UserID, $UserName, $UserType, $FullName, $UserType ,$StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }
        
        public function spServiceProviderInsertUpdate()
        {
            $ProviderID = $this->getProviderID();
            $Name = $this->getName();
            $Address = $this->getAddress();
            $TelNo = $this->getTelNo();
            $Mobile = $this->getMobile();
            $Fax = $this->getFax();
            $ContractTerms = $this->getContractTerms();
            $StatementType = $this->getStatementType();
                    
            $sql = "CALL spServiceProviderInsertUpdate($ProviderID, $Name, $Address, $TelNo, $Mobile, $Fax, $ContractTerms, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spParticularInsertUpdate()
        {
            $ParticularID = $this->getParticularID();
            $ProvinceID = $this->getProvinceID();
            $CityID = $this->getCityID();
            $ParticularTypeID = $this->getParticularTypeID();
            $ParticularDescription = $this->getParticularDescription();
            $Name = $this->getName();
            $Address = $this->getAddress();
            $Address2 = $this->getAddress2();
            $Address3 = $this->getAddress3();
            $Address4 = $this->getAddress4();
            $ContactPerson = $this->getContactPerson();
            $TelNo = $this->getTelNo();
            $Mobile = $this->getMobile();
            $Fax = $this->getFax();
            $Email = $this->getEmail();
            $ContractTerms = $this->getContractTerms();
            $StatementType = $this->getStatementType();
                    
            $sql = "CALL spParticularInsertUpdate($ParticularID, $ProvinceID, $CityID,  $ParticularTypeID, $ParticularDescription, $Name, $Address, $Address2, $Address3, $Address4, $ContactPerson, $TelNo, $Mobile, $Fax, $Email, $ContractTerms, $StatementType)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spUpdateStatus()
        {
            $StatusID = $this->getStatusID();
            $StatusDescription = $this->getStatusDescription();
            $StatementType = $this->getStatementType();                                    
            $MaitenanceType = $this->getMaintenanceType();                                                
            $SearchBy = $this->getSearchBy();                                    
            $SearchValue = $this->getSearchValue();                                    

            $sql = "CALL spUpdateStatus($StatementType, $MaitenanceType, $SearchBy, $SearchValue, $StatusID, $StatusDescription)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

        public function spUpdateCollectionDetail()
        {   
           //echo '--spUpdateCollectionDetail--';

            $StatementType = $this->getStatementType();                                                            
            $SearchBy = $this->getSearchBy();                                    
            $SearchValue = $this->getSearchValue();
            
            //echo 'StatementType='.$StatementType;
            //echo 'SearchBy='.$SearchBy;
            //echo 'SearchValue='.$SearchValue;            

            $sql = "CALL spUpdateCollectionDetail($StatementType, $SearchBy, $SearchValue)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }
        
        public function spUpdateBulkCollectionDetail()
        {   
           //echo '--spUpdateBulkCollectionDetail--';

            $StatementType = $this->getStatementType();                                                            
            $SearchBy = $this->getSearchBy();                                    
            $SearchValue = $this->getSearchValue();
            
            //echo 'StatementType='.$StatementType;
            //echo 'SearchBy='.$SearchBy;
            //echo 'SearchValue='.$SearchValue;            

            $sql = "CALL spUpdateBulkCollectionDetail($StatementType, $SearchBy, $SearchValue)";             
            $stmt = $this->conn->prepare($sql);            
            if($stmt->execute()) {
				return true;
            } else {
				return false;
            }
        }

    }
?>