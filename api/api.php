<?php
    // Headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');

    include_once '../config/database.php';
    include_once '../config/config.php';
    include_once '../models/spviewlist.php';
    include_once '../models/spinsertupdatelist.php';
    include_once '../models/spcollectionlist.php';
    include_once '../function/function.php';
    include_once '../function/constant.php';
    //include_once '../sms/sms.php';

    // SMTP Server
    include_once '../source/PHPMailer/src/PHPMailer.php';
    include_once '../source/PHPMailer/src/SMTP.php';
    include_once '../source/PHPMailer/src/Exception.php';
    
    // Constant
    $UploadPath = '../upload/';
    $DownloadPath = '../download/';
    $FSRPath = '../fsr/';
    $UploadImagesPath = '../upload/images/';
    $ReportPath = '../report/';
    $UploadERMPath = '../upload/erm/';

    // Instantiate DB & connect
    //$database = new Database();
    //$db = $database->connect();

    // check bank
    $client = $_GET['bank'] ?? $_SERVER['HTTP_X_CLIENT_ID'] ?? null;
    if (!$client) {
        $client = "mcc";
    }

    // database connection per bank
    try {
        $db = getDatabaseConnection($client);
        // Use $conn for DB operations
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
        exit;
    }

    // For spLIst
    $spListObj = new StoredProcViewList($db); // Initialize object
    $spListObj->Method = strtoupper($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : die(); // Get Request Method
    $spListObj->AUTH_USER = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : die();  // Get PHP_AUTH_USER
    $spListObj->AUTH_PW = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : die(); // Get PHP_AUTH_PW
    $spListObj->APIKey = isset($_GET['api_key']) ? $_GET['api_key'] : die(); // Get API Key
    $spListObj->Action = isset($_GET['action']) ? $_GET['action'] : die(); // Get Action

    /*
    echo 'spListObj->Method=' . $spListObj->Method  . "\n";
    echo 'spListObj->AUTH_USER=' . $spListObj->AUTH_USER . "\n";
    echo 'spListObj->AUTH_PW=' . $spListObj->AUTH_PW  . "\n";
    echo 'spListObj->APIKey=' . $spListObj->APIKey  . "\n";
    echo 'spListObj->p_StatementType=' . $spListObj->StatementType  . "\n";
    echo 'spListObj->p_SearchBy=' . $spListObj->SearchBy  . "\n";
    echo 'spListObj->p_SearchValue=' . $spListObj->SearchValue  . "\n";
    echo 'spListObj->Action=' . $spListObj->Action  . "\n";
    */
    
    // For spUpdateList
    $spInsertUpdateListObj = new StoredProcInsertUpdateList($db); // Initialize object
    $spInsertUpdateListObj->Action = isset($_GET['action']) ? $_GET['action'] : die(); // Get Action

    // For spCollectionList
    $spCollectionListObj = new StoredProcCollectionList($db); // Initialize object
    $spCollectionListObj->Action = isset($_GET['action']) ? $_GET['action'] : die(); // Get Action

    // For FunctioList
    $funcListObj  = new FunctionList(); // Initialize object

    // Validate Method
    $fValid = $funcListObj->ValidateRequestMethod($spListObj->Method);
    if (!$fValid)
    {
        // OutPut to JSON Format
        $funcListObj->returnResponse(0, INVALID_METHOD, INVALID_METHOD_MSG, 'Nonex');
        exit();
    }

    // Validate Authentication
    $fValid = $funcListObj->ValidateAuthentication($spListObj->AUTH_USER, $spListObj->AUTH_PW);
    if (!$fValid)
    {
        // OutPut to JSON Format
        $funcListObj->returnResponse(0, INVALID_AUTH_USER_PW, INVALID_USER_AUTH_PW_MSG, 'None');
        exit();
    }

    // Check API Key
    $APIKey = $funcListObj->GetAPI_Key();
    if ($APIKey != $spListObj->APIKey)
    {
         // OutPut to JSON Format
         $funcListObj->returnResponse($num, SUCCESS_RESPONSE, INVALID_API_KEY_MSG, 'None');
         exit();
    }

    //$rand_string = $funcListObj->GetRandStrGen(16);
    //echo "rand_string=" . $rand_string . "\n";
    //$rand_token = $funcListObj->GetRandToken($rand_string);
    //echo "rand_token=" . $rand_token  . "\n";

    $data = json_decode(file_get_contents("php://input")); // Get JSON Parameter

    $funcListObj->validateRequest();  // Validate Request API (action)

    $res = array();
    $num = 0;

    //echo 'spListObj->Method=' . $spListObj->Method . "\n";
    //echo 'spListObj->Action=' . $spListObj->Action . "\n";

    switch ($spListObj->Method)
    {        
        case 'GET':

            //echo '--GET METHOD--';
            //echo 'Action='.$spListObj->Action."\n";

            $spListObj->StatementType = isset($_GET['p_StatementType']) ? $_GET['p_StatementType'] : die(); // Get p_StatementType
            $spListObj->SearchBy = isset($_GET['p_SearchBy']) ? $_GET['p_SearchBy'] : die();   // Get p_SearchBy
            $spListObj->SearchValue = isset($_GET['p_SearchValue']) ? $_GET['p_SearchValue'] : die(); // Get p_SearchValue

            //echo 'spListObj->p_StatementType=' . $spListObj->StatementType  . "\n";
            //echo 'spListObj->p_SearchBy=' . $spListObj->SearchBy  . "\n";
            //echo 'spListObj->p_SearchValue=' . $spListObj->SearchValue  . "\n";

            // Set Properties
            $spListObj->setStatementType($funcListObj->AddQuote($spListObj->StatementType));
            $spListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
            $spListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));

            if (strcmp($spListObj->Action,'DeleteFileInfo') == 0 ||
                strcmp($spListObj->Action,'CheckFileInfo') == 0)
            {
                if (strcmp($spListObj->StatementType,'FSR') == 0)
                    $path = $FSRPath.$client;
                else if (strcmp($spListObj->StatementType,'Report') == 0)
                    $path = $ReportPath.$client;
                else
                    $path = $UploadImagesPath.$client;
            }

            switch ($spListObj->Action)
            {
                case "DeleteFileInfo":
                    $res = array();

                    $file   = $spListObj->FileName ?? "";   // param from request
                    $prefix = $spListObj->Prefix   ?? "";   // optional param

                    if (!empty($file)) {
                        $targetFile = $path . "/" . $file;

                        if (file_exists($targetFile)) {
                            if (unlink($targetFile)) {
                                $post_item = array(
                                    "outParamValue" => array(
                                        "FileName" => $file,
                                        "Prefix"   => $prefix,
                                        "Deleted"  => true,
                                        "Message"  => "File successfully deleted"
                                    )
                                );

                                array_push($res, $post_item);
                                $funcListObj->returnResponse(1, SUCCESS_RESPONSE, "File deleted successfully", $res);
                            } else {
                                $post_item = array(
                                    "FileName" => $file,
                                    "Deleted"  => false,
                                    "Message"  => "Unable to delete file"
                                );

                                array_push($res, $post_item);
                                $funcListObj->returnResponse(0, ERROR_RESPONSE, "Delete failed", $res);
                            }
                        } else {
                            $post_item = array(
                                "FileName" => $file,
                                "Deleted"  => false,
                                "Message"  => "File not found"
                            );

                            array_push($res, $post_item);
                            $funcListObj->returnResponse(0, NO_RECORD_FOUND, "File does not exist", $res);
                        }
                    } else {
                        $post_item = array(
                            "Deleted"  => false,
                            "Message"  => "No file specified"
                        );

                        array_push($res, $post_item);
                        $funcListObj->returnResponse(0, ERROR_RESPONSE, "Missing filename", $res);
                    }

                break;
                case "CheckFileInfo":                    
                    $res = array();

                    if (strcmp($spListObj->SearchBy,'File Info') == 0)
                    {
                        $FileName = $spListObj->SearchValue;                        
                        $file = $path."/".$FileName;
                        $fileInfo = array();
                        if (file_exists($file)) {
                            $fileInfo = array(
                                //"Path"         => $path,
                                //"Path"         => realpath($file),
                                "FileName"     => basename($file),                                
                                "Size"         => filesize($file),
                                "LastModified" => date("Y-m-d H:i:s", filemtime($file))
                            );
    
                            $post_item = array(                           
                                'outParamValue'      => json_encode($fileInfo)
                            );
        
                            array_push($res, $post_item);
        
                            $funcListObj->returnResponse(1, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                        }
                        else
                        {
                            $post_item = array(
                                'Count' => 0
                            );
    
                            array_push($res, $post_item);
    
                            $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                        }
                    }
                    else if (strcmp($spListObj->SearchBy,'File Count') == 0)
                    {
                        $prefix = $spListObj->SearchValue;
                        $jpgFiles = glob($path . "/" . $prefix . "_*.jpg");
                        $pngFiles = glob($path . "/" . $prefix . "_*.png");

                        $jpgCount = $jpgFiles ? count($jpgFiles) : 0;
                        $pngCount = $pngFiles ? count($pngFiles) : 0;

                        $res = array();

                        // summary item
                        $fileInfo = array(
                            //"Path"         => $path,
                            "Prefix"       => $prefix,
                            "JpgCount"     => $jpgCount,
                            "PngCount"     => $pngCount,
                            "TCount" => $jpgCount + $pngCount
                        );

                        $post_item = array(
                            "outParamValue" => json_encode($fileInfo)
                        );

                        array_push($res, $post_item);

                        // response
                        if (!empty($res)) {
                            $funcListObj->returnResponse(1, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                        } else {
                            $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, array());
                        }
                    }
                    
                break;
                case 'CheckFileExist':                    
                    if (strcmp($spListObj->SearchBy,'Check Upload File') == 0)
                        $path = $UploadImagesPath;
                    else
                        $path = $FSRPath;

                    $path = $path.$client.'/';

                    $FileName = $funcListObj->RemoveCharFromString($path.$spListObj->getSearchValue(), "'");                  
                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $res = array();
                        $post_item = array(
                            'Count' => 1
                        );

                        array_push($res, $post_item);
                        
                        // OutPut to JSON Format                        
                        $funcListObj->returnResponse(1, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        $res = array();
                        $post_item = array(
                            'Count' => 0
                        );

                        array_push($res, $post_item);

                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewParticularDetail':
                    $res = array();                    
                    $result = $spListObj->spViewParticularDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'Client Dashboard Detail') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'ParticularName' => $ParticularName,
                                'ParticularUserName' => $ParticularUserName,
                                'ParticularUserKey' => $ParticularUserKey
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Get ClientID') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'ParticularName' => $ParticularName
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Particular Leave Assignment') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'LeaveNo' => $LeaveNo,
                                'ParticularID' => $ParticularID,
                                'LeaveTypeID' => $LeaveTypeID,
                                'CreditLimit' => $CreditLimit,
                                'LeaveCredit' => $LeaveCredit,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Particular Leave Movement') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'LeaveNo' => $LeaveNo,
                                'ParticularID' => $ParticularID,
                                'LeaveTypeID' => $LeaveTypeID,
                                'DateFrom' => $DateFrom,
                                'DateTo' => $DateTo,
                                'Duration' => $Duration,
                                'ProcessedBy' => $ProcessedBy,
                                'ProcessedDateTime' => $ProcessedDateTime,
                                'ModifiedBy' => $ModifiedBy,
                                'ModifiedDateTime' => $ModifiedDateTime,
                                'DateType' => $DateType,
                                'Remarks' => $Remarks,
                                'isActive' => $isActive,
                                'LeaveCode' => $LeaveCode,
                                'LeaveDesc' => $LeaveDesc,
                                'ReasonID' => $ReasonID,
                                'ReasonCode' => $ReasonCode,
                                'ReasonDesc' => $ReasonDesc
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Particular Work Arrangement') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'WorkArrangementID' => $WorkArrangementID,
                                'WorkTypeID' => $WorkTypeID,
                                'WorkTypeCode' => $WorkTypeCode,
                                'WorkTypeDesc' => $WorkTypeDesc,
                                'DateFrom' => $DateFrom,
                                'DateTo' => $DateTo,
                                'Duration' => $Duration,
                                'DateType' => $DateType,
                                'Remarks' => $Remarks
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'ParticularTypeID' => $ParticularTypeID,
                                'ParticularDescription' => $ParticularDescription,
                                'Name' => $Name,
                                'Code' => $Code,
                                'Address' => $Address,
                                'Address2' => $Address2,
                                'Address3' => $Address3,
                                'Address4' => $Address4,
                                'ContactPerson' => $ContactPerson,
                                'TelNo' => $TelNo,
                                'Mobile' => $Mobile,
                                'Fax' => $Fax,
                                'Email' => $Email,
                                'ContractTerms' => $ContractTerms,
                                'RegionID' => $RegionID,
                                'RegionType' => $RegionType,
                                'Region' => $Region,
                                'Province' => $Province,
                                'EmploymentStatus' => $EmploymentStatus,
                                'DepartmentID' => $DepartmentID,
                                'Department' => $Department,
                                'PositionID' => $PositionID,
                                'Position' => $Position,
                                'ComputerName' => $ComputerName,
                                'isActive' => $isActive,
                                'isWorkArrangement' => $isWorkArrangement,
                                'isTimeSheet' => $isTimeSheet,
                                'isAppVersion' => $isAppVersion,
                                'RentalType' => $RentalType,
                                'RentalTerms' => $RentalTerms,
                                'AccountNo' => $AccountNo,
                                'CustomerNo' => $CustomerNo
                            );

                            array_push($res, $post_item);
                            }
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, PARTICULAR_DETAIL_LIST_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewTerminalDetail':
                    $res = array();                    
                    $result = $spListObj->spViewTerminalDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);

                    switch ($spListObj->SearchBy)
                    {
                        case 'Service History':
                            $post_item = array(
                                'TerminalID' => $TerminalID,
                                'ServiceStatusDescription' => $ServiceStatusDescription,
                                'OperationDescription' => $OperationDescription,
                                'ParticularName' => $ParticularName,
                                'Remarks' => $Remarks,
                                'Date' => $Date,
                                'Time' => $Time,
                                'ProcessedBy' => $ProcessedBy,
                                'ProcessedDateTime' => $ProcessedDateTime,
                                'IRNo' => $IRNo,
                                'TID' => $TID,
                                'MID' => $MID
        
                            );
                        break;
                        case 'Release Movement Master':
                            $post_item = array(
                                'TransNo' => $TransNo,
                                'TransDate' => $TransDate,
                                'TransTime' => $TransTime,
                                'ReleaseDate' => $ReleaseDate,
                                'RequestNo' => $RequestNo,
                                'ReferenceNo' => $ReferenceNo,
                                'Remarks' => $Remarks,
                                'ProcessedBy' => $ProcessedBy,
                                'ProcessedDateTime' => $ProcessedDateTime,
                                'ModifiedBy' => $ModifiedBy,
                                'ModifiedDateTime' => $ModifiedDateTime,
                                'UserID' => $UserID,
                                'FromLocationID' => $FromLocationID,
                                'FromLocation' => $FromLocation,
                                'ToLocationID' => $ToLocationID,
                                'ToLocation' => $ToLocation
        
                            );
                            break;
                        default:
                            $post_item = array(
                                'TerminalID' => $TerminalID,
                                'SerialNo' => $SerialNo,
                                'TerminalTypeID' => $TerminalTypeID,
                                'TerminalModelID' => $TerminalModelID,
                                'TerminalBrandID' => $TerminalBrandID,
                                'TerminalType' => $TerminalType,
                                'TerminalModel' => $TerminalModel,
                                'TerminalBrand' => $TerminalBrand,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription
        
                            );
                        break;
                    }

                    array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewSIMDetail':
                    $res = array();                    
                    $result = $spListObj->spViewSIMDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    
                    switch ($spListObj->SearchBy)
                    {
                        case 'Service History':
                            $post_item = array(
                                'SIMID' => $SIMID,
                                'ServiceStatusDescription' => $ServiceStatusDescription,
                                'OperationDescription' => $OperationDescription,
                                'ParticularName' => $ParticularName,
                                'Remarks' => $Remarks,
                                'Date' => $Date,
                                'Time' => $Time,
                                'ProcessedBy' => $ProcessedBy,
                                'ProcessedDateTime' => $ProcessedDateTime,
                                'IRNo' => $IRNo,
                                'TID' => $TID,
                                'MID' => $MID
        
                            );
                        break;
                        case 'Release Movement Master':
                            $post_item = array(
                                'TransNo' => $TransNo,
                                'TransDate' => $TransDate,
                                'TransTime' => $TransTime,
                                'ReleaseDate' => $ReleaseDate,
                                'RequestNo' => $RequestNo,
                                'ReferenceNo' => $ReferenceNo,
                                'Remarks' => $Remarks,
                                'ProcessedBy' => $ProcessedBy,
                                'ProcessedDateTime' => $ProcessedDateTime,
                                'ModifiedBy' => $ModifiedBy,
                                'ModifiedDateTime' => $ModifiedDateTime,
                                'UserID' => $UserID,
                                'FromLocationID' => $FromLocationID,
                                'FromLocation' => $FromLocation,
                                'ToLocationID' => $ToLocationID,
                                'ToLocation' => $ToLocation
        
                            );
                            break;
                        default:
                             $post_item = array(
                                'SIMID' => $SIMID,
                                'SIMSerialNo' => $SIMSerialNo,
                                'SIMCarrier' => $SIMCarrier,
                                'SIMStatus' => $SIMStatus,
                                'SIMStatusDescription' => $SIMStatusDescription
        
                            );
                        break;
                    }

                    array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SIM_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewServicingDetail':
                    $res = array();                    
                    $result = $spListObj->spViewServicingDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                            switch ($spListObj->SearchBy)
                            {
                                case 'Servicing Current Terminal':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'TerminalID' => $TerminalID,
                                        'SIMID' => $SIMID,
                                        'DockID' => $DockID,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'DockSN' => $DockSN,
                                        'CurTerminalSNStatus' => $CurTerminalSNStatus,
                                        'CurSIMSNStatus' => $CurSIMSNStatus,
                                        'CurDockSNStatus' => $CurDockSNStatus,
                                        'CurTerminalSNStatusDescription' => $CurTerminalSNStatusDescription,
                                        'CurSIMSNStatusDescription' => $CurSIMSNStatusDescription,
                                        'CurDockSNStatusDescription' => $CurDockSNStatusDescription
                                    );
                                break;
                                case 'Servicing Replace Terminal':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'TerminalID' => $TerminalID,
                                        'SIMID' => $SIMID,
                                        'DockID' => $DockID,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'DockSN' => $DockSN,
                                        'RepTerminalSNStatus' => $RepTerminalSNStatus,
                                        'RepSIMSNStatus' => $RepSIMSNStatus,
                                        'RepDockSNStatus' => $RepDockSNStatus
                                    );
                                break;
                                case 'Download Service':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'TAIDNo' => $TAIDNo,
                                        'IRIDNo' => $IRIDNo,
                                        'IRNo' => $IRNo,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'DockSN' => $DockSN,
                                        'ServiceCode' => $ServiceCode,
                                        'ServiceDate' => $ServiceDate,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                        'RequestNo' => $RequestNo
                                    );
                                break;
                                case 'Service TerminalSN List':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'TAIDNo' => $TAIDNo,
                                        'IRIDNo' => $IRIDNo,
                                        'IRNo' => $IRNo,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'TerminalID' => $TerminalID,
                                        'TerminalSN' => $TerminalSN,
                                        'TerminalStatusDescription' => $TerminalStatusDescription,
                                        'Type' => $Type,
                                        'Model' => $Model,
                                        'Brand' => $Brand
                                    );
                                break;
                                case 'Service IRNo List':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'IRIDNo' => $IRIDNo,
                                        'IRNo' => $IRNo,
                                        'IRDate' => $IRDate,
                                        'InstallationDate' => $InstallationDate,
                                        'MerchantName' => $MerchantName,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'Region' => $Region,
                                        'Province' => $Province,
                                        'IRStatusDescription' => $IRStatusDescription
                                    );
                                break;
                                case 'Service ServiceNo List':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'IRIDNo' => $IRIDNo,
                                        'IRNo' => $IRNo,
                                        'ServiceDateTime' => $ServiceDateTime,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'ServiceReqTime' => $ServiceReqTime,
                                        'RequestNo' => $RequestNo,
                                        'ReferenceNo' => $ReferenceNo,
                                        'CustomerName' => $CustomerName,
                                        'CustomerContactNo' => $CustomerContactNo,
                                        'ClientName' => $ClientName,
                                        'FEName' => $FEName,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'SIMCarrier' => $SIMCarrier,
                                        'DockSN' => $DockSN,
                                        'ReplaceTerminalSN' => $ReplaceTerminalSN,
                                        'ReplaceSIMSN' => $ReplaceSIMSN,
                                        'ReplaceDockSN' => $ReplaceDockSN,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                        'ActionMade' => $ActionMade,
                                        'TimeArrived' => $TimeArrived,
                                        'TimeStart' => $TimeStart,
                                        'FSRDate' => $FSRDate,
                                        'FSRTime' => $FSRTime,
                                        'TimeEnd' => $TimeEnd,
                                        'Remarks' => $Remarks,
                                        'ProblemReported' => $ProblemReported,
                                        'ActualProblemReported' => $ActualProblemReported,
                                        'ActionTaken' => $ActionTaken,
                                        'AnyComments' => $AnyComments,
                                        'MerchantRepresentative' => $MerchantRepresentative,
                                        'MerchantContactNo' => $MerchantContactNo
                                    );
                                break;
                                case 'Service TerminalID List':
                                    $post_item = array(
                                        'TerminalID' => $TerminalID
                                    );
                                break;
                                case 'Servicing List':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'IRIDNo' => $IRIDNo,
                                        'TAIDNo' => $TAIDNo,
                                        'ClientID' => $ClientID,
                                        'FEID' => $FEID,
                                        'MerchantID' => $MerchantID,
                                        'RegionID' => $RegionID,
                                        'RegionType' => $RegionType,
                                        'RequestNo' => $RequestNo,
                                        'ReferenceNo' => $ReferenceNo,
                                        'ServiceDateTime' => $ServiceDateTime,
                                        'ServiceDate' => $ServiceDate,
                                        'ServiceTime' => $ServiceTime,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'ServiceReqTime' => $ServiceReqTime,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'ServiceJobTypeDescription' => $ServiceJobTypeDescription,
                                        'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                        'ServiceStatus' => $ServiceStatus,
                                        'ServiceStatusDescription' => $ServiceStatusDescription,
                                        'IRNo' => $IRNo,
                                        'MerchantName' => $MerchantName,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'ReplaceTerminalSN' => $ReplaceTerminalSN,
                                        'ReplaceSIMSN' => $ReplaceSIMSN,
                                        'FSRNo' => $FSRNo,
                                        'ActionMade' => $ActionMade,
                                        'PrimaryNum' => $PrimaryNum,
                                        'SecondaryNum' => $SecondaryNum,
                                        'ProcessedBy' => $ProcessedBy,
                                        'ProcessedDateTime' => $ProcessedDateTime,
                                        'ModifiedBy' => $ModifiedBy,
                                        'ModifiedDateTime' => $ModifiedDateTime,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'ReplaceTerminalSN' => $ReplaceTerminalSN,
                                        'ReplaceSIMSN' => $ReplaceSIMSN
                                    );
                                    
                                break;
                                case 'ServiceNo':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'IRIDNo' => $IRIDNo,
                                        'TAIDNo' => $TAIDNo,
                                        'ClientID' => $ClientID,
                                        'MerchantID' => $MerchantID,
                                        'RequestNo' => $RequestNo,
                                        'IRNo' => $IRNo,
                                        'ServiceDateTime' => $ServiceDateTime,
                                        'ServiceDate' => $ServiceDate,
                                        'ServiceTime' => $ServiceTime,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'ServiceReqTime' => $ServiceReqTime,
                                        'ReferenceNo' => $ReferenceNo,
                                        'CustomerName' => $CustomerName,
                                        'CustomerContactNo' => $CustomerContactNo,
                                        'Remarks' => $Remarks,
                                        'AppVersion' => $AppVersion,
                                        'AppCRC' => $AppCRC
                                    );
                                    
                                break;
                                 case 'Last Servicing Requested By':
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'CustomerName' => $CustomerName,
                                        'CustomerContactNo' => $CustomerContactNo,
                                        'Remarks' => $Remarks
                                    );
                                    
                                break;
                                default:
                                    $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'CounterNo' => $CounterNo,
                                        'IRNo' => $IRNo,
                                        'RequestNo' => $RequestNo,
                                        'ServiceDateTime' => $ServiceDateTime,
                                        'ServiceDate' => $ServiceDate,
                                        'ServiceTime' => $ServiceTime,
                                        'CustomerName' => $CustomerName,
                                        'CustomerContactNo' => $CustomerContactNo,
                                        'Remarks' => $Remarks,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'ServiceReqTime' => $ServiceReqTime,
                                        'LastServiceRequest' => $LastServiceRequest,
                                        'NewServiceRequest' => $NewServiceRequest,
                                        'ReplaceTerminalSN' => $ReplaceTerminalSN,
                                        'ReplaceSIMSN' => $ReplaceSIMSN,
                                        'ReplaceDockSN' => $ReplaceDockSN,
                                        'JobType' => $JobType,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'JobTypeSubDescription' => $JobTypeSubDescription,
                                        'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                        'ServiceStatus' => $ServiceStatus,
                                        'ServiceStatusDescription' => $ServiceStatusDescription,
                                        'ReasonID' => $ReasonID,
                                        'ReasonCode' => $ReasonCode,
                                        'ReasonDescription' => $ReasonDescription,
                                        'ServiceStatus' => $ServiceStatus,
                                        'ServiceStatusDescription' => $ServiceStatusDescription,
                                        'ExpensesID' => $ExpensesID,
                                        'TExpenses' => $TExpenses,
                                        'ReferenceNo' => $ReferenceNo

                                    );
                                break;
                            }

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SERVICING_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewServiceCall':
                    $res = array();                    
                    $result = $spListObj->spViewServiceCall();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);

                    $post_item = array(
                        'SCNo' => $SCNo,
                        'SCDateTime' => $SCDateTime,
                        'ReferralID' => $ReferralID,
                        'CustomerName' => $CustomerName,
                        'CustomerContactNo' => $CustomerContactNo,
                        'ReportedProblem' => $ReportedProblem,
                        'ArrangementMade' => $ArrangementMade,
                        'SCReqDate' => $SCReqDate,
                        'SCReqTime' => $SCReqTime,
                        'SCShipDate' => $SCShipDate,
                        'SCShipTime' => $SCShipTime,
                        'TrackingNo' => $TrackingNo,
                        'SCStatus' => $SCStatus
                    );

                    array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SERVICE_CALL_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewCount':
                    //echo "--ViewCount--;
                    $result = $spListObj->spViewCount();
                    $num = $spListObj->p_outParamValue;
                    //echo 'num' . $num ."\n";
                    if (!empty($num))
                    {
                        $res = array();

                        $post_item = array(
                            'TerminalCount' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewTotal':
                    //echo "--ViewTotal--;
                    $result = $spListObj->spViewTotal();
                    $num = $spListObj->p_outParamValue;
                    //echo 'num' . $num ."\n";
                    if (!empty($num))
                    {
                        $res = array();

                        $post_item = array(
                            'TerminalCount' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewRegion':
                    $res = array();                    
                    $result = $spListObj->spViewRegion();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);

                    if (strcmp($spListObj->SearchBy,'RegionDetail') == 0)
                    {
                            $post_item = array(
                            'RegionID' => $RegionID,
                            'Province' => $Province
                        );
                    }
                    else
                    {
                            $post_item = array(
                                'RegionID' => $RegionID,
                                'Region' => $Region
                        );    
                    }
                    
                    array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REGION_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewCity':
                    $res = array();
                    $num = 0;
                    $result = $spListObj->spViewCity();
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'CityID' => $CityID,
                            'City' => $City
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, CITY_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewClient':
                    $result = $spListObj->spViewClient();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ClientID' => $ClientID,
                            'CityID' => $CityID,
                            'Name' => $Name,
                            'Address' => $Address,
                            'City' => $City,
                            'ContactPerson' => $ContactPerson,
                            'ContactNo' => $ContactNo
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, CLIENT_LIST_MSG, $res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewEquipment':
                    $result = $spListObj->spViewEquipment();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'EquipmentID' => $EquipmentID,
                            'Description' => $Description
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, EQUIPMENT_LIST_MSG, $res);

                    }
                    else
                    {
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewFE':
                    $result = $spListObj->spViewFE();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0) {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'FEID' => $FEID,
                            'Name' => $Name,
                            'Address' => $Address,
                            'ContactNo' => $ContactNo
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, FE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewMasterFile':
                    $result = $spListObj->spViewMasterFile();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $res[] = array(
                            'ProductID' => $ProductID,
                            'TypeID' => $TypeID,
                            'ModelID' => $ModelID,
                            'UoMID' => $UoMID,
                            'StatusID' => $StatusID,
                            'SerialNo' => $SerialNo,
                            'Barcode' => $Barcode,
                            'TypeDescription' => $TypeDescription,
                            'ModelDescription' => $ModelDescription,
                            'ProcessedBy' => $ProcessedBy,
                            'ModifiedBy' => $ModifiedBy,
                            'StatusDescription' => $StatusDescription,
                            'DateTimeProcessed' => $DateTimeProcessed,
                            'DateTimeModified' => $DateTimeModified
                        );

                        //array_push($res, $post_item);

                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, MASTERFILE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewMerchant':
                    $result = $spListObj->spViewMerchant();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'MerchantID' => $MerchantID,
                            'CityID' => $CityID,
                            'ProvinceID' => $ProvinceID,
                            'MerchantName' => $MerchantName,
                            'Address' => $Address,
                            'City' => $City,
                            'Province' => $ProvinceName,
                            'ContactPerson' => $ContactPerson,
                            'ContactNo' => $ContactNo

                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, MERCHANT_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewProvince':
                    $result = $spListObj->spViewProvince();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ProvinceID' => $ProvinceID,
                            'Name' => $Name
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, PROVINCE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewReason':
                    $result = $spListObj->spViewReason();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ReasonID' => $ReasonID,
                            'Code' => $Code,
                            'Description' => $Description,
                            'Type' => $Type,
                            'isInput' => $isInput
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REASON_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewUser':
                    $result = $spListObj->spViewUser();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'User Log') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'UserID' => $UserID,
                                'UserName' => $UserName,
                                'FullName' => $FullName,
                                'UserType' => $UserType,
                                'LogID' => $LogID,
                                'ComputerIP' => $ComputerIP,
                                'ComputerName' => $ComputerName,
                                'SessionStatus' => $SessionStatus,
                                'SessionStatusDescription' => $SessionStatusDescription,
                                'LogInDate' => $LogInDate,
                                'LogInTime' => $LogInTime,
                                'LogOutDate' => $LogOutDate,
                                'LogOutTime' => $LogOutTime,
                                'PublishVersion' => $PublishVersion
                            );

                            array_push($res, $post_item);
                            }

                            // OutPut to JSON Format
                            $funcListObj->returnResponse($num, SUCCESS_RESPONSE, USER_LOG_LIST_MSG, $res);
                        }
                        else if (strcmp($spListObj->SearchBy,'Who Is Online') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'UserID' => $UserID,
                                'UserName' => $UserName,
                                'FullName' => $FullName,
                                'UserType' => $UserType,
                                'LogID' => $LogID,
                                'ComputerIP' => $ComputerIP,
                                'ComputerName' => $ComputerName,
                                'LogInTime' => $LogInTime
                            );

                            array_push($res, $post_item);
                            }

                            // OutPut to JSON Format
                            $funcListObj->returnResponse($num, SUCCESS_RESPONSE, USER_LOG_LIST_MSG, $res);
                        }
                        else if (strcmp($spListObj->SearchBy,'User Time Logger') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'UserID' => $UserID,
                                'ParticularID' => $ParticularID,
                                'UserName' => $UserName,
                                'FullName' => $FullName,
                                'Password' => $Password,
                                'UserType' => $UserType,
                                'ParticularID' => $ParticularID,
                                'isTimeSheet' => $isTimeSheet,
                                'isWorkArrangement' => $isWorkArrangement,
                                'TimeZone' => $TimeZone
                            );

                            array_push($res, $post_item);
                            }

                            // OutPut to JSON Format
                            $funcListObj->returnResponse($num, SUCCESS_RESPONSE, USER_LIST_MSG, $res);
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'UserID' => $UserID,
                                'ParticularID' => $ParticularID,
                                'UserName' => $UserName,
                                'FullName' => $FullName,
                                'Password' => $Password,
                                'MD5Password' => $MD5Password,
                                'UserType' => $UserType,
                                'isActive' => $isActive,
                                'isAppVersion' => $isAppVersion,
                                'MobileID' => $MobileID,
                                'MobileTerminalID' => $MobileTerminalID,
                                'MobileTerminalName' => $MobileTerminalName
                            );

                            array_push($res, $post_item);
                            }

                            // OutPut to JSON Format
                            $funcListObj->returnResponse($num, SUCCESS_RESPONSE, USER_LIST_MSG, $res);
                        }

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewReceiveFormDetail':
                    $result = $spListObj->spViewReceiveFormDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ReceiveID' => $RequestID,
                            'ProductID' => $ProductID,
                            'TerminalType' => $TerminalType,
                            'TerminalModel' => $TerminalModel,
                            'SerialNo' => $SerialNo,
                            'TID' => $TID,
                            'MID' => $MID,
                            'AdapterSerialNo' => $AdapterSerialNo,
                            'SIMCardNo' => $SIMCardNo
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECEIVE_FORM_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewReceiveFormMaster':
                    $result = $spListObj->spViewReceiveFormMaster();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ReceiveID' => $ReceiveID,
                            'RequestID' => $RequestID,
                            'ClientID' => $ClientID,
                            'MerchantID' => $MerchantID,
                            'FEID' => $FEID,
                            'ReceiveStatus' => $ReceiveStatus,
                            'ReqStatus' => $ReqStatus,
                            'ReceiveDate' => date("mdy, His", $ReceiveDate),
                            'ReceivePreparedBy' => $ReceivePreparedBy,
                            'ReceiveDateModified' => date("mdy, His", $ReceiveDateModified),
                            'ReceiveModifiedBy' => $ReceiveModifiedBy,
                            'ClientName' => $ClientName,
                            'MerchantName' => $MerchantName,
                            'FEName' => $FEName,
                            'ProblemReported' => $ProblemReported,
                            'ActualProblemFound' => $ActualProblemFound,
                            'ActionTaken' => $ActionTaken,
                            'AnyComments' => $AnyComments,
                            'ReceiveStatusDesc' => $ReceiveStatusDesc,
                            'DateArrived' => $DateArrived,
                            'TimeArrived' => $TimeArrived,
                            'StartTime' => $StartTime,
                            'EndTime' => $EndTime,
                            'RequestDate' => $RequestDate,
                            'Remarks' => $Remarks,
                            'ReqStatusDesc' => $ReqStatusDesc,
                            'RequestDateModified' => date("mdy, His", $RequestDateModified),
                            'ModifiedBy' => $ModifiedBy

                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECEIVE_FORM_MASTER_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewReport':
                    $result = $spListObj->spViewReport();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ReportID' => $ReportID,
                            'ReportDesc' => $ReportDesc,
                            'ReportType' => $ReportType,
                            'ReportOrderDisplay' => $ReportOrderDisplay
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REPORT_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewRequestFormDetail':
                    $result = $spListObj->spViewRequestFormDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'RequestID' => $RequestID,
                            'ProductID' => $ProductID,
                            'TerminalType' => $TerminalType,
                            'TerminalModel' => $TerminalModel,
                            'SerialNo' => $SerialNo,
                            'TID' => $TID,
                            'MID' => $MID,
                            'AdapterSerialNo' => $AdapterSerialNo,
                            'SIMCardNo' => $SIMCardNo
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REQUEST_FORM_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewRequestFormMaster':
                    $result = $spListObj->spViewRequestFormMaster();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'RequestID' => $RequestID,
                            'ClientID' => $ClientID,
                            'MerchantID' => $MerchantID,
                            'FEID' => $FEID,
                            'ReqStatus' => $ReqStatus,
                            'ReqStatusDesc' => $ReqStatusDesc,
                            'RequestNo' => $RequestNo,
                            'RequestDate' => $RequestDate,
                            'PreparedBy' => $PreparedBy,
                            'ClientName' => $ClientName,
                            'MerchantName' => $MerchantName,
                            'FEName' => $FEName,
                            'Remarks' => $Remarks,
                            'RequestDateModified' => $RequestDateModified,
                            'ModifiedBy' => $ModifiedBy
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REQUEST_FORM_MASTER_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'GetTableTotalPage':
                    $spListObj->p_OutPage = 0;
                    $spListObj->p_RecordCount = 0;
                    $spListObj->p_StatementType = "'" . $data->p_StatementType . "'";
                    $spListObj->p_TableName =  "'" . $data->p_TableName . "'";
                    $spListObj->p_LIMIT =  "'" . $data->p_LIMIT. "'";
                    $result = $spListObj->spGetTableTotalPage();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $row = $result->fetch(PDO::FETCH_ASSOC);
                        extract($row);

                        // Set properties
                        $spListObj->p_OutPage = $row['p_outTPage'];
                        $spListObj->p_RecordCount = $row['p_TRecordCount'];

                        $res = array('table' => $data->p_TableName, 'Trecordcount' => $spListObj->p_RecordCount, 'limit' => $data->p_LIMIT, 'Tpage' => $spListObj->p_OutPage);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TABLE_PAGE_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, TABLE_PAGE_MSG, $res);
                    }
                break;
                case 'CheckSerialNo':
                    $result = $spListObj->spCheckSerialNo();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                        // OutPut to JSON Format
                        $res = array($spListObj->p_outParamValue);
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'GetDescription':
                    $result = $spListObj->spGetDescription();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                    // OutPut to JSON Format
                    $res = array($spListObj->p_outParamValue);
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewServiceProvider':
                    $result = $spListObj->spViewServiceProvider();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'ProviderID' => $ProviderID,
                            'Name' => $Name,
                            'Address' => $Address,
                            'TelNo' => $TelNo,
                            'Mobile' => $Mobile,
                            'Fax' => $Fax,
                            'Email' => $Email,
                            'ContractTerms' => $ContractTerms
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SERVICE_PROVIDER_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewServiceType":
                    $result = $spListObj->spViewServiceType();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'JobTypeDescription') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'ServiceStatus' => $ServiceStatus
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'ServiceTypeID' => $ServiceTypeID,
                                'Description' => $Description,
                                'Code' => $Code,
                                'ServiceStatus' => $ServiceStatus,
                                'ServiceStatusDescription' => $ServiceStatusDescription,
                                'JobType' => $JobType,
                                'JobTypeDescription' => $JobTypeDescription,
                                'ServiceJobTypeDescription' => $ServiceJobTypeDescription
                            );

                            array_push($res, $post_item);
                            }
                        }


                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SERVICE_TYPE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewOtherServiceType":
                    $result = $spListObj->spViewOtherServiceType();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'OtherServiceTypeID' => $OtherServiceTypeID,
                            'Description' => $Description
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, OTHER_SERVICE_TYPE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewTerminalType":
                    $result = $spListObj->spViewTerminalType();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'TerminalTypeID' => $TerminalTypeID,
                            'Description' => $Description
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_TYPE_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewTerminalModel":
                    $result = $spListObj->spViewTerminalModel();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'TerminalModelID' => $TerminalModelID,
                            'Description' => $Description,
                            'TerminalTypeID' => $TerminalTypeID,
                            'TerminalTypeDescription' => $TerminalTypeDescription
                            
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_MODEL_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewTerminalBrand":
                    $result = $spListObj->spViewTerminalBrand();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'TerminalBrandID' => $TerminalBrandID,
                            'Description' => $Description
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_BRAND_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewTerminalStatus":
                    $result = $spListObj->spViewTerminalStatus();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'TerminalStatusID' => $TerminalStatusID,
                            'Description' => $Description,
                            'TerminalStatusType' => $TerminalStatusType
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_STATUS_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewTerminalModelForDashboard":
                    $res = array();
                    $num = 0;
                    $result = $spListObj->spViewTerminalModel();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'TerminalModelID' => $TerminalModelID,
                            'Description' => $Description,
                            'TOriginalStock' => $TOriginalStock
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        echo json_encode($res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $post_item = array(
                            'TerminalModelID' => 0,
                            'Description' => 0,
                            'TOriginalStock' => 0
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        echo json_encode($res);
                    }
                break;
                case "ViewTerminalTypeForDashboard":

                    $StatementType = $funcListObj->AddQuote($spListObj->StatementType);
                    $SearchBy = $funcListObj->AddQuote($spListObj->SearchBy);
                    $SearchValue = $funcListObj->AddQuote($spListObj->SearchValue);

                   //echo 'ViewClientForDashboard';
                   //echo 'StatementType='.$StatementType;
                   //echo 'SearchBy='.$SearchBy;
                   //echo 'SearchValue='.$SearchValue;
                   
                   if (strcmp($spListObj->SearchBy,'ServiceStatus') == 0)
                   {
                       $result = $spListObj->spDashboardTerminal($StatementType, $SearchBy, $SearchValue);
                       $num = 0;
                       $num = $result->rowCount();
                       if($num > 0)
                       {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                            'IRNo' => $IRNo,
                            'Merchant' => $Merchant,
                            'TID' => $TID,
                            'MID' => $MID,
                            'Region' => $Region,
                            'Province' => $Province,
                            'TerminalSN' => $TerminalSN,
                            'TypeDescription' => $TypeDescription,
                            'ModelDescription' => $ModelDescription,
                            'SIMSN' => $SIMSN,
                            'Carrier' => $Carrier
                            );

                            array_push($res, $post_item);
                            }
                            
                            echo json_encode($res);
                       }
                       else
                       {
                           $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                       }
                   }
                   else
                   {
                       $result = $spListObj->spDashboardTerminal("'Search'", "''", $SearchValue);
                       $result = $spListObj->spViewTerminalType();
                       $num = 0;
                       $num = $result->rowCount();
                       if($num > 0)
                       {
                           $res = array();
                           while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                            'TypeDescription' => $TypeDescription,
                            'ModelDescription' => $ModelDescription,
                            'TOriginalStock' => $TOriginalStock,
                            'TAvailableStock' => $TAvailableStock,
                            'TInstalled' => $TInstalled,
                            'TAllocated' => $TAllocated,
                            'TDispatch' => $TDispatch,
                            'TRepair' => $TRepair,
                            'TLoanBorrow' => $TLoanBorrow,
                            'TDefective' => $TDefective,
                            'TNegative' => $TNegative,
                            'TLastMonthInstalled' => $TLastMonthInstalled,
                            'TThisMonthInstalled' => $TThisMonthInstalled
                            );

                            array_push($res, $post_item);
                            }
                            
                            echo json_encode($res);
                       }
                       else
                       {
                           $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                       }
                   }

                break;
                case 'ViewRegionForDashboard':

                    $StatementType = $funcListObj->AddQuote($spListObj->StatementType);
                    $SearchBy = $funcListObj->AddQuote($spListObj->SearchBy);
                    $SearchValue = $funcListObj->AddQuote($spListObj->SearchValue);

                   //echo 'ViewClientForDashboard'."\n";
                   //echo 'StatementType='.$StatementType."\n";
                   //echo 'SearchBy='.$SearchBy."\n";
                   //echo 'SearchValue='.$SearchValue."\n";

                    $res = array();
                    $num = 0;
                    $result = $spListObj->spDashboardRegion("'Search'", "''", $SearchValue);
                    $result = $spListObj->spViewRegion();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
    
                        $post_item = array(
                            'RegionID' => $RegionID,
                            'Region' => $Region,
                            'TAvailable' => $TAvailable,
                            'TAllocated' => $TAllocated,
                            'TDispatch' => $TDispatch,
                            'TInstalled' => $TInstalled,
                            'TNegative' => $TNegative,
                            'TInstalledLastMonth' => $TInstalledLastMonth,
                            'TInstalledThisMonth' => $TInstalledThisMonth
                        );
    
                        array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    echo json_encode($res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewClientForDashboard':

                    $StatementType = $funcListObj->AddQuote($spListObj->StatementType);
                    $SearchBy = $funcListObj->AddQuote($spListObj->SearchBy);
                    $SearchValue = $funcListObj->AddQuote($spListObj->SearchValue);

                   //echo 'ViewClientForDashboard';
                   //echo 'StatementType='.$StatementType;
                   //echo 'SearchBy='.$SearchBy;
                   //echo 'SearchValue='.$SearchValue;

                    $res = array();
                    $num = 0;
                    $result = $spListObj->spDashboardClient("'Search'", "''", $SearchValue);
                    $result = $spListObj->spViewClient();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'ParticularID' => $ParticularID,
                            'Name' => $Name,
                            'TAvailable' => $TAvailable,
                            'TAllocated' => $TAllocated,
                            'TDispatch' => $TDispatch,
                            'TInstalled' => $TInstalled,
                            'TNegative' => $TNegative,
                            'TInstalledLastMonth' => $TInstalledLastMonth,
                            'TInstalledThisMonth' => $TInstalledThisMonth
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        echo json_encode($res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewCountForDashboard':
                    $res = array();
                    $result = $spListObj->spViewCount();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                        $post_item = array(
                            'TerminalCount' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                         // OutPut to JSON Format
                         echo json_encode($res);
                    }
                    else
                    {
                        $post_item = array(
                            'TerminalCount' => 0
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        echo json_encode($res);
                    }
                    break;
                case "ViewParticular":
                    $result = $spListObj->spViewParticular();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'ParticularID' => $ParticularID,
                            'ProvinceID' => $ProvinceID,
                            'CityID' => $CityID,
                            'ParticularTypeID' => $ParticularTypeID,
                            'ParticularDescription' => $ParticularDescription,
                            'Name' => $Name,
                            'Address' => $Address,
                            'Address2' => $Address2,
                            'Address3' => $Address3,
                            'Address4' => $Address4,
                            'ContactPerson' => $ContactPerson,
                            'TelNo' => $TelNo,
                            'Mobile' => $Mobile,
                            'Fax' => $Fax,
                            'Email' => $Email,
                            'ContractTerms' => $ContractTerms,
                            'Province' => $Province,
                            'City' => $City
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, PARTICULAR_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewTimeLoggerForDashboard':
                    
                    //echo "--ViewTimeLoggerForDashboard--";
                    
                    // Set Properties
                    $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote("Process"));
                    $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
                    $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));
                    
                    $spCollectionListObj->spProcessTimeSheet("'Process'", $SearchBy, $SearchValue); // Process
                    
                    $res = array();
                    $num = 0;
                    $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote("View"));
                    $result = $spListObj->spViewTimeSheet();
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
    
                        $post_item = array(
                            'TimeSheetID' => $TimeSheetID,
                            'ParticularID' => $ParticularID,
                            'FullName' => $FullName,
                            'Code' => $Code,
                            'Department' => $Department,
                            'Position' => $Position,
                            'EmploymentStatus' => $EmploymentStatus,
                            'TimeIn' => $TimeIn,
                            'TimeOut' => $TimeOut,
                            'TTime' => $THours,
                            'TimeStatus' => $TimeStatus,
                            'DeviceIn' => $DeviceIn,
                            'DeviceOut' => $DeviceOut,
                            'Remarks' => $WorkType,
                            'ProcessedDateTime' => $ProcessedDateTime,
                            'ProcessedBy' => $ProcessedBy
                        );
    
                        array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    echo json_encode($res);

                    }
                    else
                    {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewMapping":
                    $result = $spListObj->spViewMapping();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'MapID' => $MapID,
                            'MapFrom' => $MapFrom,
                            'MapTo' => $MapTo,
                            'Delimeter' => $Delimeter,
                            'ColumnIndex' => $ColumnIndex,
                            'isMust' => $isMust,
                            'Format' => $Format
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, MAPPING_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'GetLastInsertID':
                    $result = $spListObj->spGetLastInsertID();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                    // OutPut to JSON Format
                    $res = array($spListObj->p_outParamValue);
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewAdvanceFSR":
                    //echo '--ViewAdvanceFSR--';
                    $spListObj->StatementType = isset($_GET['p_StatementType']) ? $_GET['p_StatementType'] : die(); // Get p_StatementType
                    $spListObj->SearchBy = isset($_GET['p_SearchBy']) ? $_GET['p_SearchBy'] : die();   // Get p_SearchBy
                    $spListObj->SearchValue = isset($_GET['p_SearchValue']) ? $_GET['p_SearchValue'] : die(); // Get p_SearchValue

                    //echo 'spListObj->StatementType='.$spListObj->StatementType."\n";
                    //echo 'spListObj->SearchBy='.$spListObj->SearchBy."\n";
                    //echo 'spListObj->SearchValue='.$spListObj->SearchValue."\n";

                    // Set Properties
                    $spListObj->setStatementType($funcListObj->AddQuote($spListObj->StatementType));
                    $spListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
                    $spListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));

                    $result = $spListObj->spViewAdvanceFSR();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'FSRID' => $FSRID,
                            'No' => $No,
                            'Merchant' => $Merchant,
                            'MID' => $MID,
                            'TID' => $TID,
                            'InvoiceNo' => $InvoiceNo,
                            'BatchNo' => $BatchNo,
                            'TimeArrived' => $TimeArrived,
                            'TimeStart' => $TimeStart,
                            'FSR' => $FSR,
                            'ServiceTypeDescription' => $ServiceTypeDescription,
                            'ServiceStatusDescription' => $ServiceStatusDescription,
                            'FSRDate' => $FSRDate,
                            'FSRTime' => $FSRTime,
                            'TxnAmt' => $TxnAmt,
                            'TimeEnd' => $TimeEnd,
                            'TerminalSN' => $TerminalSN,
                            'MerchantContactNo' => $MerchantContactNo,
                            'MerchantRepresentative' => $MerchantRepresentative,
                            'FEName' => $FEName,
                            'SerialNo' => $SerialNo,
                            'FSRStatusDescription' => $FSRStatusDescription,
                            'ProcessType' => $ProcessType,
                            'IRNo' => $IRNo,
                            'ClientName' => $ClientName,
                            'SIMSN' => $SIMSN,
                            'PowerSN' => $PowerSN,
                            'DockSN' => $DockSN,
                            'TypeDescription' => $TypeDescription,
                            'ModelDescription' => $ModelDescription,
                            'ServiceNo' => $ServiceNo,
                            'RequestNo' => $RequestNo,
                            'JobTypeDescription' => $JobTypeDescription,
                            'ServiceJobTypeDescription' => $ServiceJobTypeDescription
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, FSR_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case "ViewAdvanceTerminal":
                    $result = $spListObj->spViewAdvanceTerminal();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'TerminalSN List') == 0 ||
                            strcmp($spListObj->SearchBy,'Stock Detail List') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'TerminalID' => $TerminalID,
                                'SerialNo' => $SerialNo,
                                'TerminalType' => $Type,
                                'TerminalModel' => $Model,
                                'TerminalBrand' => $Brand,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription,
                                'MerchantName' => $MerchantName,
                                'TID' => $TID,
                                'MID' => $MID,
                                'IRNo' => $IRNo,
                                'ClientName' => $ClientName,
                                'Location' => $Location,
                                'Allocation' => $Allocation,
                                'AssetType' => $AssetType,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'ReleaseDate' => $ReleaseDate
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'SIMSN List') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SIMID' => $SIMID,
                                'SerialNo' => $SerialNo,
                                'Carrier' => $Carrier,
                                'SIMStatus' => $SIMStatus,
                                'SIMStatusDescription' => $SIMStatusDescription,
                                'MerchantName' => $MerchantName,
                                'TID' => $TID,
                                'MID' => $MID,
                                'IRNo' => $IRNo,
                                'ClientName' => $ClientName,
                                'Location' => $Location,
                                'Allocation' => $Allocation,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'ReleaseDate' => $ReleaseDate
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'Advance SIM') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SIMID' => $SIMID,
                                'SerialNo' => $SerialNo,
                                'Carrier' => $Carrier,
                                'SIMStatus' => $SIMStatus,
                                'SIMStatusDescription' => $SIMStatusDescription
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'Terminal Status Description') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'TerminalID' => $TerminalID,
                                'TerminalStatusDescription' => $TerminalStatusDescription
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'SIM Status Description') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SIMID' => $SIMID,
                                'SIMStatusDescription' => $SIMStatusDescription
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'TerminalID' => $TerminalID,
                                'TIID' => $TIID,
                                'TerminalTypeID' => $TerminalTypeID,
                                'TerminalModelID' => $TerminalModelID,
                                'TerminalBrandID' => $TerminalBrandID,
                                'No' => $No,
                                'SerialNo' => $SerialNo,
                                'TerminalType' => $Type,
                                'TerminalModel' => $Model,
                                'TerminalBrand' => $Brand,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription,
                                'PartNo' => $PartNo,
                                'PONo' => $PONo,
                                'InvNo' => $InvNo,
                                'Remarks' => $Remarks
                            );

                            array_push($res, $post_item);
                            }
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TERMINAL_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }

                break;
                case 'ViewAdvanceParticular':
                    //echo '--ViewAdvanceParticular--';

                    $spListObj->StatementType = isset($_GET['p_StatementType']) ? $_GET['p_StatementType'] : die(); // Get p_StatementType
                    $spListObj->SearchBy = isset($_GET['p_SearchBy']) ? $_GET['p_SearchBy'] : die();   // Get p_SearchBy
                    $spListObj->SearchValue = isset($_GET['p_SearchValue']) ? $_GET['p_SearchValue'] : die(); // Get p_SearchValue

                    //echo 'StatementType='.$spListObj->StatementType;
                    //echo 'SearchBy='.$spListObj->SearchBy;
                    //echo 'SearchValue='.$spListObj->SearchValue;

                    // Set Properties
                    $spListObj->setStatementType($funcListObj->AddQuote($spListObj->StatementType));
                    $spListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
                    $spListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));

                    $result = $spListObj->spViewAdvanceParticular();
                    $num = 0;
                    $num = $result->rowCount();

                    if ($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'Particular List') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'Name' => $Name,
                                'Address' => $Address,
                                'Mobile' => $Mobile,
                                'ContactPerson' => $ContactPerson,
                                'TelNo' => $TelNo,
                                'Email' => $Email,
                                'Department' => $Department,
                                'Position' => $Position,
                                'EmploymentStatus' => $EmploymentStatus,
                                'IRIDNo' => $IRIDNo,
                                'IRNo' => $IRNo,
                                'TID' => $TID,
                                'MID' => $MID,
                                'IRStatus' => $IRStatus,
                                'IRStatusDescription' => $IRStatusDescription,
                                'ClientID' => $ClientID,
                                'Region' => $Region,
                                'Province' => $Province
                                
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if ((strcmp($spListObj->SearchBy,'Merchant List') == 0) ||
                           (strcmp($spListObj->SearchBy,'Client List') == 0) ||
                           (strcmp($spListObj->SearchBy,'Field Engineer List') == 0) ||
                           (strcmp($spListObj->SearchBy,'Supplier List') == 0) ||
                           (strcmp($spListObj->SearchBy,'Service Provider List') == 0))
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'Name' => $Name
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'Employee List') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                            'StudentID' => $StudentID,
                            'FullName' => $FullName,
                            'LRN' => $LRN,
                            'ImageFileName' => $ImageFileName,
                            'SectionDesc' => $SectionDesc,
                            'GradeLevelDesc' => $GradeLevelDesc,
                            'StrandDesc' => $StrandDesc,
                            'StudentMobileNo' => $StudentMobileNo,
                            'SMSParentNotif' => $SMSParentNotif,
                            'SMSStudentNotif' => $SMSStudentNotif,
                            'ParentName' => $ParentName,
                            'Gender' => $Gender,
                            'BirthDate' => $BirthDate,
                            'TypeID' => $TypeID,
                            'TypeDescription' => $TypeDescription,
                            'PositionID' => $PositionID,
                            'Position' => $Position,
                            'DepartmentID' => $DepartmentID,
                            'Department' => $Department,
                            'EmploymentStatus' => $EmploymentStatus
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'Particular List Email') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                            'ParticularID' => $ParticularID,
                            'Name' => $Name,
                            'Email' => $Email
                            );

                            array_push($res, $post_item);
                            }
                        }
                        else if (strcmp($spListObj->SearchBy,'Particular List 2') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ID' => $ID,
                                'detail_info' => $detail_info
                            );

                            array_push($res, $post_item);
                            }                            
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            $post_item = array(
                                'ParticularID' => $ParticularID,
                                'ProvinceID' => $ProvinceID,
                                'CityID' => $CityID,
                                'City' => $City,
                                'Province' => $Province,
                                'ParticularTypeID' => $ParticularTypeID,
                                'ParticularDescription' => $ParticularDescription,
                                'Name' => $Name,
                                'Address' => $Address,
                                'Address2' => $Address2,
                                'Address3' => $Address3,
                                'Address4' => $Address4,
                                'ContactPerson' => $ContactPerson,
                                'TelNo' => $TelNo,
                                'Mobile' => $Mobile,
                                'Fax' => $Fax,
                                'Email' => $Email,
                                'ContractTerms' => $ContractTerms,
                                'RegionID' => $RegionID,
                                'RegionType' => $RegionType,
                                'Region' => $Region,
                                'Province' => $Province,
                                'PositionID' => $PositionID,
                                'Position' => $Position,
                                'DepartmentID' => $DepartmentID,
                                'Department' => $Department,
                                'EmploymentStatus' => $EmploymentStatus
                            );

                            array_push($res, $post_item);
                            }
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, PARTICULAR_LIST_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'CheckRecordExist':
                    $result = $spListObj->spCheckRecordExist();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                        $res = array();

                        $post_item = array(
                            'Count' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewAdvanceIR':
                    //echo '--ViewAdvanceIR--';
                    $spListObj->StatementType = isset($_GET['p_StatementType']) ? $_GET['p_StatementType'] : die(); // Get p_StatementType
                    $spListObj->SearchBy = isset($_GET['p_SearchBy']) ? $_GET['p_SearchBy'] : die();   // Get p_SearchBy
                    $spListObj->SearchValue = isset($_GET['p_SearchValue']) ? $_GET['p_SearchValue'] : die(); // Get p_SearchValue

                    //echo 'spListObj->StatementType='.$spListObj->StatementType."\n";
                    //echo 'spListObj->SearchBy='.$spListObj->SearchBy."\n";
                    //echo 'spListObj->SearchValue='.$spListObj->SearchValue."\n";

                    // Set Properties
                    $spListObj->setStatementType($funcListObj->AddQuote($spListObj->StatementType));
                    $spListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
                    $spListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));

                    $result = $spListObj->spViewAdvanceIR();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        switch ($spListObj->SearchBy)
                        {
                            case 'Dispatch Servicing 2':
                                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                    extract($row);
                                        $post_item = array(
                                        'ServiceNo' => $ServiceNo,
                                        'RequestNo' => $RequestNo,
                                        'IRIDNo' => $IRIDNo,
                                        'IRNo' => $IRNo,
                                        'ServiceDate' => $ServiceDate,
                                        'ServiceReqDate' => $ServiceReqDate,
                                        'IRDate' => $IRDate,
                                        'InstallationDate' => $InstallationDate,
                                        'FSRDate' => $FSRDate,
                                        'FEID' => $FEID,
                                        'FEName' => $FEName,
                                        'ClientID' => $ClientID,
                                        'ClientName' => $ClientName,
                                        'MerchantID' => $MerchantID,
                                        'MerchantName' => $MerchantName,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'JobType' => $JobType,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'ServiceJobTypeDescription' => $ServiceJobTypeDescription,                                        
                                        'ActionMade' => $ActionMade,
                                        'ReferenceNo' => $ReferenceNo,
                                        'ServiceStatus' => $ServiceStatus,
                                        'ServiceStatusDescription' => $ServiceStatusDescription,
                                        'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                        'FSRNo' => $FSRNo,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSerialNo' => $SIMSerialNo,
                                        'ReplaceTerminalSN' => $ReplaceTerminalSN,
                                        'ReplaceSIMSN' => $ReplaceSIMSN
                                        
                                        );
                                        
                                     array_push($res, $post_item);
                                    }
                                break;
                            case 'Advance IR':
                            case 'Advance Servicing':
                            case 'Negative Servicing':
                            case 'Dispatch Servicing':
                            case 'Allocated Servicing':
                            case 'IR Detail':
                                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                $post_item = array(
                                    'TAIDNo' => $TAIDNo,
                                    'IRIDNo' => $IRIDNo,
                                    'IRID' => $IRID,
                                    'IRNo' => $IRNo,
                                    'IRDate' => $IRDate,
                                    'InstallationDate' => $InstallationDate,
                                    'MerchantID' => $MerchantID,
                                    'ParticularName' => $ParticularName,
                                    'Address' => $Address,
                                    'Address2' => $Address2,
                                    'Address3' => $Address3,
                                    'Address4' => $Address4,
                                    'ContactPerson' => $ContactPerson,
                                    'TelNo' => $TelNo,
                                    'Mobile' => $Mobile,
                                    'Email' => $Email,
                                    'City' => $City,
                                    'Province' => $Province,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'IRStatus' => $IRStatus,
                                    'IRStatusDescription' => $IRStatusDescription,
                                    'ServiceTypeDescription' => $ServiceTypeDescription,
                                    'ImportDateTime' => $ImportDateTime,
                                    'RegionID' => $RegionID,
                                    'TerminalID' => $TerminalID,
                                    'TerminalSN' => $TerminalSN,
                                    'SIMID' => $SIMID,
                                    'SIMSerialNo' => $SIMSerialNo,
                                    'DockID' => $DockID,
                                    'DockSN' => $DockSN,
                                    'ClientID' => $ClientID,
                                    'ClientName' => $ClientName,
                                    'ServiceProviderID' => $ServiceProviderID,
                                    'ServiceProviderName' => $ServiceProviderName,
                                    'FEID' => $FEID,
                                    'FEName' => $FEName,
                                    'ProcessedDateTime' => $ProcessedDateTime,
                                    'ProcessedBy' => $ProcessedBy,
                                    'ProcessType' => $ProcessType,
                                    'ServiceStatus' => $ServiceStatus,
                                    'ServiceStatusDescription' => $ServiceStatusDescription,
                                    'ServiceNo' => $ServiceNo,
                                    'RequestNo' => $RequestNo,
                                    'JobTypeDescription' => $JobTypeDescription,
                                    'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                    'ServiceDateTime' => $ServiceDateTime,
                                    'ReasonID' => $ReasonID,
                                    'ReasonCode' => $ReasonCode,
                                    'ReasonDescription' => $ReasonDescription,
                                    'FSRNo' => $FSRNo,
                                    'TimeArrived' => $TimeArrived,
                                    'TimeStart' => $TimeStart,
                                    'FSRDate' => $FSRDate,
                                    'FSRTime' => $FSRTime,
                                    'TimeEnd' => $TimeEnd,
                                    'MerchantContactNo' => $MerchantContactNo,
                                    'MerchantRepresentative' => $MerchantRepresentative,
                                    'SerialNoList' => $SerialNoList,
                                    'ServiceCode' => $ServiceCode,
                                    'PrimaryNum' => $PrimaryNum,
                                    'SecondaryNum' => $SecondaryNum,
                                    'AppVersion' => $AppVersion,
                                    'AppCRC' => $AppCRC
                                );
                                    array_push($res, $post_item);
                                }
                            break;
                            case 'IRNo List':
                            case 'IRNo List2':
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                $post_item = array(
                                    'IRIDNo' => $IRIDNo,
                                    'IRNo' => $IRNo,
                                    'MerchantName' => $MerchantName
                                );
                                array_push($res, $post_item);
                                }
                            break;
                            case 'Multi-Merchant Info':
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                $post_item = array(
                                    'MerchantID' => $MerchantID,
                                    'IRIDNo' => $IRIDNo,
                                    'IRNo' => $IRNo,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'IRStatus' => $IRStatus,
                                    'IRStatusDescription' => $IRStatusDescription                            
                                );
                                array_push($res, $post_item);
                                }
                            break;
                            case 'POS Rental IR List':
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                $post_item = array(
                                    'IRIDNo' => $IRIDNo,
                                    'IRNo' => $IRNo,
                                    'MerchantID' => $MerchantID,
                                    'ParticularID' => $ParticularID,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'Description' => $Description,
                                    'RentalFee' => $RentalFee
                                );
                                array_push($res, $post_item);
                                }
                            break;
                        }




                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, IR_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewAdvanceTA':
                    //echo '--ViewAdvanceTA--';
                    $spListObj->StatementType = isset($_GET['p_StatementType']) ? $_GET['p_StatementType'] : die(); // Get p_StatementType
                    $spListObj->SearchBy = isset($_GET['p_SearchBy']) ? $_GET['p_SearchBy'] : die();   // Get p_SearchBy
                    $spListObj->SearchValue = isset($_GET['p_SearchValue']) ? $_GET['p_SearchValue'] : die(); // Get p_SearchValue

                    //echo 'spListObj->StatementType='.$spListObj->StatementType."\n";
                    //echo 'spListObj->SearchBy='.$spListObj->SearchBy."\n";
                    //echo 'spListObj->SearchValue='.$spListObj->SearchValue."\n";

                    // Set Properties
                    $spListObj->setStatementType($funcListObj->AddQuote($spListObj->StatementType));
                    $spListObj->setSearchBy($funcListObj->AddQuote($spListObj->SearchBy));
                    $spListObj->setSearchValue($funcListObj->AddQuote($spListObj->SearchValue));

                    $result = $spListObj->spViewAdvanceTA();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'Advance SIM') == 0 ||
                            strcmp($spListObj->SearchBy,'SIM') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SIMID' => $SIMID,
                                'BatchNo' => $BatchNo,
                                'SerialNo' => $SerialNo,
                                'Carrier' => $Carrier,
                                'FEID' => $FEID,
                                'AssignedTo' => $AssignedTo,
                                'Remarks' => $Remarks,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'SIMStatus' => $SIMStatus,
                                'SIMStatusDescription' => $SIMStatusDescription,
                                'TerminalSN' => $TerminalSN,
                                'IRNo' => $IRNo,
                                'IRDate' => $IRDate,
                                'InstallationDate' => $InstallationDate,
                                'ClientName' => $ClientName,
                                'MerchantName' => $MerchantName,
                                'ServiceProviderName' => $ServiceProviderName,
                                'FEName' => $FEName,
                                'TADateTime' => $TADateTime

                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Advance Terminal') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SerialNo' => $SerialNo,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription,
                                'TAIDNo' => $TAIDNo,
                                'TAID' => $TAID,
                                'ClientID' => $ClientID,
                                'ServiceProviderID' => $ServiceProviderID,
                                'IRID' => $IRID,
                                'MerchantID' => $MerchantID,
                                'FEID' => $FEID,
                                'TerminalID' => $TerminalID,
                                'TerminalTypeID' => $TerminalTypeID,
                                'TerminalModelID' => $TerminalModelID,
                                'TerminalBrandID' => $TerminalBrandID,
                                'ServiceTypeID' => $ServiceTypeID,
                                'OtherServiceTypeID' => $OtherServiceTypeID,
                                'IRNo' => $IRNo,
                                'TerminalSN' => $TerminalSN,
                                'MerchantName' => $MerchantName,
                                'IRIDNo' => $IRIDNo,
                                'TID' => $TID,
                                'MID' => $MID,
                                'ClientName' => $ClientName,
                                'ServiceProviderName' => $ServiceProviderName,
                                'FEName' => $FEName,
                                'TypeDescription' => $TypeDescription,
                                'ModelDescription' => $ModelDescription,
                                'BrandDescription' => $BrandDescription,
                                'IRDate' => $IRDate,
                                'TADateTime' => $TADateTime,
                                'TAProcessedBy' => $TAProcessedBy,
                                'TAModifiedBy' => $TAModifiedBy,
                                'TAProcessedDateTime' => $TAProcessedDateTime,
                                'TAModifiedDateTime' => $TAModifiedDateTime,
                                'TARemarks' => $TARemarks,
                                'TAComments' => $TAComments,
                                'InstallationDate' => $InstallationDate,
                                'FSRDate' => $FSRDate,
                                'ServiceTypeDescription' => $ServiceTypeDescription,
                                'OtherServiceTypeDescription' => $OtherServiceTypeDescription,
                                'SIMID' => $SIMID,
                                'SIMSerialNo' => $SIMSerialNo,
                                'SIMCarrier' => $SIMCarrier,
                                'IRImportDateTime' => $IRImportDateTime,
                                'RegionID' => $RegionID,
                                'Region' => $Region,
                                'ServiceTypeStatus' => $ServiceTypeStatus,
                                'ServiceTypeStatusDescription' => $ServiceTypeStatusDescription,
                                'DockID' => $DockID,
                                'DockSN' => $DockSN
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'Advance Servicing') == 0 ||
                                strcmp($spListObj->SearchBy,'TA Detail') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SerialNo' => $SerialNo,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription,
                                'TAIDNo' => $TAIDNo,
                                'TAID' => $TAID,
                                'ClientID' => $ClientID,
                                'ServiceProviderID' => $ServiceProviderID,
                                'IRID' => $IRID,
                                'MerchantID' => $MerchantID,
                                'FEID' => $FEID,
                                'TerminalID' => $TerminalID,
                                'TerminalTypeID' => $TerminalTypeID,
                                'TerminalModelID' => $TerminalModelID,
                                'TerminalBrandID' => $TerminalBrandID,
                                'ServiceTypeID' => $ServiceTypeID,
                                'OtherServiceTypeID' => $OtherServiceTypeID,
                                'IRNo' => $IRNo,
                                'TerminalSN' => $TerminalSN,
                                'MerchantName' => $MerchantName,
                                'IRIDNo' => $IRIDNo,
                                'TID' => $TID,
                                'MID' => $MID,
                                'ClientName' => $ClientName,
                                'ServiceProviderName' => $ServiceProviderName,
                                'FEName' => $FEName,
                                'TypeDescription' => $TypeDescription,
                                'ModelDescription' => $ModelDescription,
                                'BrandDescription' => $BrandDescription,
                                'IRDate' => $IRDate,
                                'TADateTime' => $TADateTime,
                                'TAProcessedBy' => $TAProcessedBy,
                                'TAModifiedBy' => $TAModifiedBy,
                                'TAProcessedDateTime' => $TAProcessedDateTime,
                                'TAModifiedDateTime' => $TAModifiedDateTime,
                                'TARemarks' => $TARemarks,
                                'TAComments' => $TAComments,
                                'InstallationDate' => $InstallationDate,
                                'FSRDate' => $FSRDate,
                                'ServiceTypeDescription' => $ServiceTypeDescription,
                                'OtherServiceTypeDescription' => $OtherServiceTypeDescription,
                                'SIMID' => $SIMID,
                                'SIMSerialNo' => $SIMSerialNo,
                                'SIMCarrier' => $SIMCarrier,
                                'IRImportDateTime' => $IRImportDateTime,
                                'RegionID' => $RegionID,
                                'Region' => $Region,
                                'ServiceTypeStatus' => $ServiceTypeStatus,
                                'ServiceTypeStatusDescription' => $ServiceTypeStatusDescription,
                                'DockID' => $DockID,
                                'DockSN' => $DockSN,
                                'JobType' => $JobType,
                                'JobTypeDescription' => $JobTypeDescription,
                                'JobTypeSubDescription' => $JobTypeSubDescription,
                                'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                'ServiceDateTime' => $ServiceDateTime,
                                'ServiceNo' => $ServiceNo
                            );

                            array_push($res, $post_item);
                            }
                        }
                        elseif (strcmp($spListObj->SearchBy,'TA List') == 0)
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'ServiceNo' => $ServiceNo,
                                'IRIDNo' => $IRIDNo,
                                'TAIDNo' => $TAIDNo,
                                'ClientID' => $ClientID,
                                'FEID' => $FEID,
                                'ServiceProviderID' => $ServiceProviderID,
                                'MerchantID' => $MerchantID,
                                'RegionID' => $RegionID,
                                'RegionType' => $RegionType,
                                'RequestNo' => $RequestNo,
                                'ReferenceNo' => $ReferenceNo,
                                'ServiceDateTime' => $ServiceDateTime,
                                'ServiceDate' => $ServiceDate,
                                'ServiceTime' => $ServiceTime,
                                'ServiceReqDate' => $ServiceReqDate,
                                'ServiceReqTime' => $ServiceReqTime,
                                'JobTypeDescription' => $JobTypeDescription,
                                'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                'ServiceStatus' => $ServiceStatus,
                                'ServiceStatusDescription' => $ServiceStatusDescription,
                                'IRNo' => $IRNo,
                                'MerchantName' => $MerchantName,
                                'TID' => $TID,
                                'MID' => $MID,
                                'TerminalID' => $TerminalID,
                                'TerminalSN' => $TerminalSN,
                                'SIMID' => $SIMID,
                                'SIMSerialNo' => $SIMSerialNo,
                                'DockID' => $DockID,
                                'DockSN' => $DockSN,
                                'PrimaryNum' => $PrimaryNum,
                                'SecondaryNum' => $SecondaryNum

                            );

                            array_push($res, $post_item);
                            }
                        }
                        else
                        {
                            $res = array();
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            $post_item = array(
                                'SerialNo' => $SerialNo,
                                'DeliveryDate' => $DeliveryDate,
                                'ReceiveDate' => $ReceiveDate,
                                'TerminalStatus' => $TerminalStatus,
                                'TerminalStatusDescription' => $TerminalStatusDescription,
                                'TAIDNo' => $TAIDNo,
                                'TAID' => $TAID,
                                'ClientID' => $ClientID,
                                'ServiceProviderID' => $ServiceProviderID,
                                'IRID' => $IRID,
                                'MerchantID' => $MerchantID,
                                'FEID' => $FEID,
                                'TerminalID' => $TerminalID,
                                'TerminalTypeID' => $TerminalTypeID,
                                'TerminalModelID' => $TerminalModelID,
                                'TerminalBrandID' => $TerminalBrandID,
                                'ServiceTypeID' => $ServiceTypeID,
                                'OtherServiceTypeID' => $OtherServiceTypeID,
                                'IRNo' => $IRNo,
                                'TerminalSN' => $TerminalSN,
                                'MerchantName' => $MerchantName,
                                'IRIDNo' => $IRIDNo,
                                'TID' => $TID,
                                'MID' => $MID,
                                'ClientName' => $ClientName,
                                'ServiceProviderName' => $ServiceProviderName,
                                'FEName' => $FEName,
                                'TypeDescription' => $TypeDescription,
                                'ModelDescription' => $ModelDescription,
                                'BrandDescription' => $BrandDescription,
                                'IRDate' => $IRDate,
                                'TADateTime' => $TADateTime,
                                'TAProcessedBy' => $TAProcessedBy,
                                'TAModifiedBy' => $TAModifiedBy,
                                'TAProcessedDateTime' => $TAProcessedDateTime,
                                'TAModifiedDateTime' => $TAModifiedDateTime,
                                'TARemarks' => $TARemarks,
                                'TAComments' => $TAComments,
                                'InstallationDate' => $InstallationDate,
                                'FSRDate' => $FSRDate,
                                'ServiceTypeDescription' => $ServiceTypeDescription,
                                'OtherServiceTypeDescription' => $OtherServiceTypeDescription,
                                'SIMID' => $SIMID,
                                'SIMSerialNo' => $SIMSerialNo,
                                'SIMCarrier' => $SIMCarrier,
                                'IRImportDateTime' => $IRImportDateTime,
                                'RegionID' => $RegionID,
                                'RegionType' => $RegionType,
                                'Region' => $Region,
                                'ServiceTypeStatus' => $ServiceTypeStatus,
                                'ServiceTypeStatusDescription' => $ServiceTypeStatusDescription,
                                'DockID' => $DockID,
                                'DockSN' => $DockSN,
                                'JobType' => $JobType,
                                'JobTypeDescription' => $JobTypeDescription,
                                'JobTypeSubDescription' => $JobTypeSubDescription,
                                'JobTypeStatusDescription' => $JobTypeStatusDescription,
                                'ServiceDateTime' => $ServiceDateTime,
                                'ServiceNo' => $ServiceNo,
                                'RequestNo' => $RequestNo,
                                'AppVersion' => $AppVersion,
                                'AppCRC' => $AppCRC
                            );

                            array_push($res, $post_item);
                            }
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, TA_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }

                break;
                case 'ViewReport':
                    $result = $spListObj->spViewReport();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'ReportID' => $ReportID,
                            'ReportDesc' => $ReportDesc,
                            'ReportType' => $ReportType,
                            'ReportOrderDisplay' => $ReportOrderDisplay
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REPORT_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewHeader':
                    $result = $spListObj->spViewHeader();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'HeaderID' => $HeaderID,
                            'Name' => $Name,
                            'Header1' => $Header1,
                            'Header2' => $Header2,
                            'Header3' => $Header3,
                            'Header4' => $Header4,
                            'Header5' => $Header5
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, HEADER_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewSystem':
                    $result = $spListObj->spViewSystem();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'SysID' => $SysID,
                            'PublishDate' => $PublishDate,
                            'PublishVersion' => $PublishVersion
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, SYSTEM_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewFSRAttempt':
                    $result = $spListObj->spViewFSRAttempt();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        $res = array();

                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'FSRNo' => $FSRNo,
                            'FSRDate' => $FSRDate,
                            'FSRTime' => $FSRTime,
                            'ServiceStatus' => $ServiceStatus,
                            'ServiceStatusDescription' => $ServiceStatusDescription,
                            'Remarks' => $Remarks
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, FSR_ATTEMPT_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'CheckControlID':
                    $result = $spListObj->spCheckControlID();
                    $num = $spListObj->p_outParamValue;
                    if (!empty($num))
                    {
                        $res = array();

                        $post_item = array(
                            'ControlID' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                case 'ViewRegionDetail':
                    $res = array();                    
                    $result = $spListObj->spViewRegionDetail();
                    $num = 0;
                    $num = $result->rowCount();
                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);

                        $post_item = array(
                            'RegionID' => $RegionID,
                            'RegionType' => $RegionType,
                            'Province' => $Province,
                            'Region' => $Region
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, REGION_DETAIL_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;

                case 'ViewExpenses':
                $result = $spListObj->spViewExpenses();
                $num = 0;
                $num = $result->rowCount();
                if($num > 0)
                {
                    if (strcmp($spListObj->SearchBy,'Service Expenses') == 0)
                    {
                        $res = array();
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'ExpensesID' => $ExpensesID,
                            'Description' => $Description,
                            'TAIDNo' => $TAIDNo,
                            'ServiceNo' => $ServiceNo,
                            'RequestNo' => $RequestNo,
                            'FEID' => $FEID,
                            'FEName' => $FEName,
                            'ClientID' => $ClientID,
                            'ClientName' => $ClientName,
                            'MerchantID' => $MerchantID,
                            'MerchantName' => $MerchantName,
                            'ServiceDate' => $ServiceDate,
                            'ServiceTime' => $ServiceTime,
                            'TExpenses' => $TExpenses
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, EXPENSES_LIST_MSG, $res);
                    }
                    else
                    {
                        $res = array();
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $post_item = array(
                            'ExpensesID' => $ExpensesID,
                            'Description' => $Description
                        );

                        array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, EXPENSES_LIST_MSG, $res);
                    }

                }
                else
                {
                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                }
                break;
                case "ViewFSR":
                    $res = array();                    
                    $result = $spListObj->spViewFSR();
                    $num = 0;
                    $num = $result->rowCount();

                    if($num > 0)
                    {
                        if (strcmp($spListObj->SearchBy,'FSR Temp Detail') == 0)
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'No' => $No,
                                    'Merchant' => $Merchant,
                                    'MID' => $MID,
                                    'TID' => $TID,
                                    'InvoiceNo' => $InvoiceNo,
                                    'BatchNo' => $BatchNo,
                                    'FSR' => $FSR,
                                    'FSRDate' => $FSRDate,
                                    'FSRTime' => $FSRTime,
                                    'Txn_Amt' => $Txn_Amt,
                                    'TimeEnd' => $TimeEnd,
                                    'TerminalSN' => $TerminalSN,
                                    'MerchantContactNo' => $MerchantContactNo,
                                    'MerchantRepresentative' => $MerchantRepresentative,
                                    'FEName' => $FEName,
                                    'SerialNo' => $SerialNo
                                );

                                array_push($res, $post_item);
                                }
                        }
                        elseif (strcmp($spListObj->SearchBy,'FSR Temp Detail Date Filter') == 0)
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'DateFrom' => $DateFrom,
                                    'DateTo' => $DateTo
                                );

                                array_push($res, $post_item);
                                }
                        }
                        elseif (strcmp($spListObj->SearchBy,'FSR FillUp') == 0)
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'ServiceNo' => $ServiceNo,
                                    'ProblemReported' => $ProblemReported,
                                    'ActualProblemReported' => $ActualProblemReported,
                                    'ActionTaken' => $ActionTaken,
                                    'AnyComments' => $AnyComments,
                                    'ReasonID' => $ReasonID,
                                    'ReasonCode' => $ReasonCode,
                                    'ReasonDescription' => $ReasonDescription,
                                    'MerchantRepresentative' => $MerchantRepresentative,
                                    'MerchantContactNo' => $MerchantContactNo
                                );

                                array_push($res, $post_item);
                                }
                        }
                        elseif (strcmp($spListObj->SearchBy,'FSR') == 0)
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'ServiceNo' => $ServiceNo,
                                    'IRIDNo' => $IRIDNo,
                                    'TAIDNo' => $TAIDNo,
                                    'ClientID' => $ClientID,
                                    'FSRDate' => $FSRDate,
                                    'IRNo' => $IRNo,
                                    'Merchant' => $Merchant,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'TerminalSN' => $TerminalSN,
                                    'SIMSN' => $SIMSN,
                                    'PrimaryNum' => $PrimaryNum,
                                    'SecondaryNum' => $SecondaryNum,
                                    'AppVersion' => $AppVersion,
                                    'AppCRC' => $AppCRC,
                                    'RequestNo' => $RequestNo,
                                    'JobTypeDescription' => $JobTypeDescription,
                                    'FEName' => $FEName,
                                    'ServiceDateTime' => $ServiceDateTime,
                                    'ServiceDate' => $ServiceDate,
                                    'ServiceTime' => $ServiceTime,
                                    'ServiceReqDate' => $ServiceReqDate,
                                    'ServiceReqTime' => $ServiceReqTime
                                );

                                array_push($res, $post_item);
                                }
                        }
                        elseif (strcmp($spListObj->SearchBy,'FSRNo') == 0)
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'FSRID' => $FSRID,
                                    'ServiceNo' => $ServiceNo,
                                    'IRIDNo' => $IRIDNo,
                                    'TAIDNo' => $TAIDNo,
                                    'IRNo' => $IRNo,
                                    'Merchant' => $Merchant,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'TerminalSN' => $TerminalSN,
                                    'SIMSN' => $SIMSN,
                                    'PowerSN' => $PowerSN,
                                    'DockSN' => $DockSN,
                                    'TimeArrived' => $TimeArrived,
                                    'TimeStart' => $TimeStart,
                                    'FSR' => $FSR,
                                    'FSRDate' => $FSRDate,
                                    'FSRTime' => $FSRTime,
                                    'TimeEnd' => $TimeEnd,
                                    'MerchantContactNo' => $MerchantContactNo,
                                    'MerchantRepresentative' => $MerchantRepresentative,
                                    'FEName' => $FEName,
                                    'SerialNo' => $SerialNo,
                                    'ActionMade' => $ActionMade,
                                    'ProblemReported' => $ProblemReported,
                                    'ActualProblemReported' => $ActualProblemReported,
                                    'ActionTaken' => $ActionTaken,
                                    'ServiceStatusDescription' => $ServiceStatusDescription
                                );

                                array_push($res, $post_item);
                                }
                        }
                        else
                        {
                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);

                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'Merchant' => $Merchant,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'TimeArrived' => $TimeArrived,
                                    'TimeStart' => $TimeStart,
                                    'FSR' => $FSR,
                                    'FSRDate' => $FSRDate,
                                    'FSRTime' => $FSRTime,
                                    'TimeEnd' => $TimeEnd,
                                    'MerchantContactNo' => $MerchantContactNo,
                                    'MerchantRepresentative' => $MerchantRepresentative
                                );

                                array_push($res, $post_item);
                                }
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, FSR_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;

                case 'ViewERM':
                    $res = array();
                    $post_item = array();                    
                    $result = $spListObj->spViewERM();
                    $num = 0;
                    $num = $result->rowCount();

                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            switch ($spListObj->SearchBy)
                            {
                                case 'ERM Temp Detail':
                                    $post_item = array(
                                        'FSRNo' => $FSRNo,
                                        'No' => $No,
                                        'Merchant' => $Merchant,
                                        'MID' => $MID,
                                        'TID' => $TID,
                                        'InvoiceNo' => $InvoiceNo,
                                        'BatchNo' => $BatchNo,
                                        'FSR' => $FSR,
                                        'FSRDate' => $FSRDate,
                                        'FSRTime' => $FSRTime,
                                        'TxnAmt' => $TxnAmt,
                                        'AuthCode' => $AuthCode,
                                        'RefNo' => $RefNo,
                                        'MerchantContactNo' => $MerchantContactNo,
                                        'NRIC' => $NRIC,
                                        'AddInfo' => $AddInfo
                                    );
                                break;
                                case 'ERM Temp Detail Date Filter':
                                    $post_item = array(
                                        'DateFrom' => $DateFrom,
                                        'DateTo' => $DateTo
                                    );
                                break;
                                default:
                                // Do nothing...
                                break;
                            }
                                array_push($res, $post_item);
                            }

                            // OutPut to JSON Format
                            $funcListObj->returnResponse($num, SUCCESS_RESPONSE, ERM_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;

                case 'ViewNotification':
                    $res = array();
                    $post_item = array();                    
                    $result = $spListObj->spViewNotification();
                    $num = 0;
                    $num = $result->rowCount();

                    if($num > 0)
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);

                            switch ($spListObj->SearchBy)
                            {
                                case 'Email Notif':
                                    $post_item = array(
                                        'NotifID' => $NotifID,
                                        'NotifDateTime' => $NotifDateTime,
                                        'UserID' => $UserID,
                                        'ServiceNo' => $ServiceNo,
                                        'TAIDNo' => $TAIDNo,
                                        'IRIDNo' => $IRIDNo,
                                        'ClientID' => $ClientID,
                                        'MerchantID' => $MerchantID,
                                        'FEID' => $FEID,
                                        'FullName' => $FullName,
                                        'ClientName' => $ClientName,
                                        'MerchantName' => $MerchantName,
                                        'FEName' => $FEName,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'IRNo' => $IRNo,
                                        'RequestNo' => $RequestNo,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'DockSN' => $DockSN,
                                        'Email' => $Email,
                                        'Mobile' => $Mobile,
                                        'Mobile' => $Mobile,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'ReportType' => $ReportType,
                                        'ReportTypeDescription' => $ReportTypeDescription,
                                        'NotifType' => $NotifType,
                                        'NotifDescription' => $NotifDescription                                        
                                    );
                                break;
                                case 'SMS Notif':
                                    $post_item = array(
                                        'NotifID' => $NotifID,
                                        'NotifDateTime' => $NotifDateTime,
                                        'UserID' => $UserID,
                                        'ServiceNo' => $ServiceNo,
                                        'TAIDNo' => $TAIDNo,
                                        'IRIDNo' => $IRIDNo,
                                        'ClientID' => $ClientID,
                                        'MerchantID' => $MerchantID,
                                        'FEID' => $FEID,
                                        'FullName' => $FullName,
                                        'ClientName' => $ClientName,
                                        'MerchantName' => $MerchantName,
                                        'FEName' => $FEName,
                                        'TID' => $TID,
                                        'MID' => $MID,
                                        'IRNo' => $IRNo,
                                        'RequestNo' => $RequestNo,
                                        'TerminalSN' => $TerminalSN,
                                        'SIMSN' => $SIMSN,
                                        'DockSN' => $DockSN,
                                        'Email' => $Email,
                                        'Mobile' => $Mobile,
                                        'Mobile' => $Mobile,
                                        'JobTypeDescription' => $JobTypeDescription,
                                        'ReportType' => $ReportType,
                                        'ReportTypeDescription' => $ReportTypeDescription,
                                        'NotifType' => $NotifType,
                                        'NotifDescription' => $NotifDescription                                       
                                    );
                                break;
                                default:
                                // Do nothing...
                                break;
                            }
                                array_push($res, $post_item);
                        }

                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, ERM_LIST_MSG, $res);

                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewType':
                    $result = $spListObj->spViewType();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                        $post_item = array(); 
                    
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row); 
                    	
                    	switch ($spListObj->SearchBy)
                    	{
                    	    case 'WorkType':
                                $post_item = array(
                                'WorkTypeID' => $WorkTypeID,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks,
                                'QueryString' => $QueryString,
                                'TypeValue' => $TypeValue
                                );
                    	    break;
                    	   case 'Type':
                                $post_item = array(
                                'TypeID' => $TypeID,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks,
                                'QueryString' => $QueryString,
                                'TypeValue' => $TypeValue
                                );
                    	    break;
                    	    case 'Type List':
                                $post_item = array(
                                'TypeID' => $TypeID,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks,
                                'QueryString' => $QueryString,
                                'TypeValue' => $TypeValue
                                );
                    	    break;
                    	    case 'Rental Fee List':
                                $post_item = array(
                                'TypeID' => $TypeID,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks,
                                'QueryString' => $QueryString,
                                'TypeValue' => $TypeValue
                                );
                    	    break;
                    	   default:
                                $post_item = array(
                                'TypeID' => $TypeID,
                                'Code' => $Code,
                                'Description' => $Description,
                                'Remarks' => $Remarks,
                                'QueryString' => $QueryString,
                                'TypeValue' => $TypeValue
                                );
                    	    break;
                    	}
                    	
                        array_push($res, $post_item);
                    }
                
                	// OutPut to JSON Format
                	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, $spListObj->SearchBy . " list", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewHoliday':
                    $result = $spListObj->spViewHoliday();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row);                
                    	$post_item = array(
                    	    'HolidayID' => $HolidayID,
                    	    'HolidayDate' => $HolidayDate,
                    	    'Description' => $Description,
                    	    'isActive' => $isActive
                    	);
                    
                    array_push($res, $post_item);
                    }
                
                	// OutPut to JSON Format
                	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Holiday", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewLeaveType':
                    $result = $spListObj->spViewLeaveType();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row);                
                    	$post_item = array(
                    	    'LeaveTypeID' => $LeaveTypeID,
                    	    'Code' => $Code,
                    	    'Description' => $Description,
                    	    'CreditLimit' => $CreditLimit,
                    	    'isActive' => $isActive
                    	);
                    
                    array_push($res, $post_item);
                    }
                
                	// OutPut to JSON Format
                	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Leave Type", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewDepartment':
                    $result = $spListObj->spViewDepartment();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row);                
                    	$post_item = array(
                    	    'DepartmentID' => $DepartmentID,
                    	    'Description' => $Description,
                    	    'isActive' => $isActive
                    	);
                    
                    array_push($res, $post_item);
                    }
                
                	// OutPut to JSON Format
                	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Department", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewPosition':
                    $result = $spListObj->spViewPosition();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    	
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);                
                            $post_item = array(
                            'PositionID' => $PositionID,
                            'Description' => $Description,
                            'isActive' => $isActive
                            );
                            
                            array_push($res, $post_item);
                        }
                    
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Position", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewUserLocation':
                    
                    // IP address 
                    $userIP = $_SERVER['REMOTE_ADDR'];
                     
                    // API end URL 
                    $apiURL = 'https://freegeoip.app/json/'.$userIP; 
                     
                    // Create a new cURL resource with URL 
                    $ch = curl_init($apiURL); 
                     
                    // Return response instead of outputting 
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                     
                    // Execute API request 
                    $apiResponse = curl_exec($ch); 
                     
                    // Close cURL resource 
                    curl_close($ch); 
                     
                    // Retrieve IP data from API response 
                    $ipData = json_decode($apiResponse, true); 
                     
                    if(!empty($ipData)){ 
                        $country_code = $ipData['country_code']; 
                        $country_name = $ipData['country_name']; 
                        $region_code = $ipData['region_code']; 
                        $region_name = $ipData['region_name']; 
                        $city = $ipData['city']; 
                        $zip_code = $ipData['zip_code']; 
                        $latitude = $ipData['latitude']; 
                        $longitude = $ipData['longitude']; 
                        $time_zone = $ipData['time_zone']; 
                        $address = $ipData['address']; 
                        
                        
                        
                        #$prepAddr = str_replace(' ','+',$userIP);
                        #$geocode=file_get_contents('http://www.geoplugin.net/php.gp?ip='.$prepAddr);
                        #$output= json_decode($geocode);
                        #$latitude = $output->results[0]->geometry->location->lat;
                        #$longitude = $output->results[0]->geometry->location->lng;
                    	
                        #echo "latitude - ".$latitude;
                        #echo "longitude - ".$longitude;
  
                        #$url  = "https://www.google.com/maps/@14.6099227,121.0890991,16z";
                        #$json = @file_get_contents($url);
                        #$data = json_decode($output);
                        #echo json_encode($data);
                        
                        #echo var_export(unserialize(file_get_contents('http://www.geoplugin.net/php.gp?ip='.$_SERVER['REMOTE_ADDR'])));
  
                        $post_item = array(
                    	    'CountryName' => $country_name,
                    	    'CountryCode' => $country_code,
                    	    'RegionCode' => $region_code,
                    	    'RegionName' => $region_name,
                    	    'City' => $city,
                    	    'ZipCode' => $zip_code,
                    	    'Latitude' => $latitude,
                    	    'Longitude' => $longitude,
                    	    'TimeZone' => $time_zone,
                    	    'Address' => $address
                    	);
                    
                        array_push($res, $post_item);
                        
                        // OutPut to JSON Format
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, "User Current Location", $res);
                        
                        
                    }else{ 
                        // OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, "User Location Not Found", $res);
                    } 

                    
                        
                break;
                
                case 'GetInfoDetail':
                    //echo "--GetInfoDetail--;
                    $result = $spListObj->spGetInfoDetail();
                    //$num = $spListObj->p_outParamValue;
                    //echo 'num' . $num ."\n";
                    if (!empty($result))
                    {
                        $res = array();

                        $post_item = array(
                            'outParamValue' => $spListObj->p_outParamValue
                        );

                        array_push($res, $post_item);

                        // OutPut to JSON Format
                        $funcListObj->returnResponse(1, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewTimeSheet':
                    $result = $spListObj->spViewTimeSheet();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row); 
                    	
                    	switch ($spListObj->SearchBy)
                    	{
                    	    case 'TimeSheet':
                    	        $post_item = array(
                    	            'TimeSheetID' => $TimeSheetID,
                            	    'ParticularID' => $ParticularID,
                            	    'TSDate' => $TSDate,
                            	    'TimeIn' => $TimeIn,
                            	    'TimeOut' => $TimeOut,
                            	    'THours' => $THours,
                            	    'TTime' => $TTime,
                            	    'TimeStatus' => $TimeStatus,
                            	    'Holiday' => $Holiday,
                            	    'PositionID' => $PositionID,
                            	    'Position' => $Position,
                            	    'DepartmentID' => $DepartmentID,
                            	    'Department' => $Department,
                            	    'WorkTypeID' => $WorkTypeID,
                            	    'WorkType' => $WorkType,
                            	    'EmploymentStatus' => $EmploymentStatus,
                            	    'DeviceIn' => $DeviceIn,
                            	    'DeviceOut' => $DeviceOut
                            	);
                            	
                    	        break;
                    	    default:
                    	        $post_item = array(
                            	    'TimeSheetID' => $TimeSheetID,
                            	    'ParticularID' => $ParticularID,
                            	    'TimeSheetDate' => $TimeSheetDate,
                            	    'TimeIn' => $TimeIn,
                            	    'TimeOut' => $TimeOut,
                            	    'ComputerName' => $ComputerName,
                            	    'LocalIP' => $LocalIP,
                            	    'TerminalID' => $TerminalID,
                            	    'TerminalName' => $TerminalName,
                            	    'ProcessedDateTime' => $ProcessedDateTime,
                            	    'ProcessedBy' => $ProcessedBy
                            	);
                    	
                    	        break;
                    	}
                    	
                        array_push($res, $post_item);
                    }
                
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "TimeSheet", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'GetSystemDateTime':
                    
                    date_default_timezone_set('Asia/Taipei'); 
                    
                    $num = 0;
                    $spListObj->p_outParamValue  = date("Y-m-d|H:i:s");
                    
                    $res = array();
                    $post_item = array(
                        'outParamValue' => $spListObj->p_outParamValue
                    );
                    
                    array_push($res, $post_item);
                    
                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, RECORD_FOUND_MSG, $res);
                        
                break;
                
                case 'ViewWorkArrangement':
                    $result = $spListObj->spViewWorkArrangement();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row); 
                    	
                    	$post_item = array(
                    	            'WorkArrangementID' => $WorkArrangementID,
                            	    'ParticularID' => $ParticularID,
                            	    'FullName' => $FullName,
                            	    'DateFromTo' => $DateFromTo,
                            	    'DateType' => $DateType,
                            	    'Duration' => $Duration,
                            	    'Remarks' => $Remarks,
                            	    'ProcessedBy' => $ProcessedBy,
                            	    'ProcessedDateTime' => $ProcessedDateTime,
                            	    'ModifiedBy' => $ModifiedBy,
                            	    'ModifiedDateTime' => $ModifiedDateTime,
                            	    'PositionID' => $PositionID,
                            	    'Position' => $Position,
                            	    'DepartmentID' => $DepartmentID,
                            	    'Department' => $Department,
                            	    'WorkTypeID' => $WorkTypeID,
                            	    'WorkTypeCode' => $WorkTypeCode,
                            	    'WorkTypeDesc' => $WorkTypeDesc,
                            	    'EmploymentStatus' => $EmploymentStatus
                            	);
                    	
                        array_push($res, $post_item);
                    }
                
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Work Arrangement", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                    
                break;
                    
                case 'ViewLeaveDetail':
                $result = $spListObj->spViewLeaveDetail();  
                $num = 0;
                $num = $result->rowCount();            
                if($num > 0)
                {
                	$res = array();
                	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                	extract($row); 
                	
                	$post_item = array(
                	            'LeaveNo' => $LeaveNo,
                        	    'ParticularID' => $ParticularID,
                        	    'FullName' => $FullName,
                        	    'DateFromTo' => $DateFromTo,
                        	    'DateFrom' => $DateFrom,
                        	    'DateTo' => $DateTo,
                        	    'DateType' => $DateType,
                        	    'Duration' => $Duration,
                        	    'Remarks' => $Remarks,
                        	    'ProcessedBy' => $ProcessedBy,
                        	    'ProcessedDateTime' => $ProcessedDateTime,
                        	    'ModifiedBy' => $ModifiedBy,
                        	    'ModifiedDateTime' => $ModifiedDateTime,
                        	    'LeaveTypeID' => $LeaveTypeID,
                        	    'LeaveCode' => $LeaveCode,
                        	    'LeaveDesc' => $LeaveDesc,
                        	    'PositionID' => $PositionID,
                        	    'Position' => $Position,
                        	    'DepartmentID' => $DepartmentID,
                        	    'Department' => $Department,
                        	    'EmploymentStatus' => $EmploymentStatus,
                        	    'LeaveRemarks' => $LeaveRemarks,
                        	    'CreditLimit' => $CreditLimit,
                        	    'LeaveCredit' => $LeaveCredit,
                        	    'TLeaveTaken' => $TLeaveTaken
                        	);
                	
                    array_push($res, $post_item);
                }
            
                	// OutPut to JSON Format
                	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Leave Detail", $res);
            
                } 
                else 
                {
                	// OutPut to JSON Format
                	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                }
                
                break;
                
                case 'ViewPrivacy':
                    $result = $spListObj->spViewPrivacy();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row);                
                    	$post_item = array(
                    	    'PrivacyID' => $PrivacyID,
                    	    'Form' => $Form,
                    	    'Description' => $Description,
                    	    'isAdd' => $isAdd,
                    	    'isDelete' => $isDelete,
                    	    'isUpdate' => $isUpdate,
                    	    'isView' => $isView,
                    	    'isPrint' => $isPrint,
                    	    'isChecked' => $isChecked
                    	);
                    
                        array_push($res, $post_item);
                    }
                
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, "List of Privacy", $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
                
                case 'ViewAdvanceDetail':
                    $result = $spListObj->spViewAdvanceDetail();  
                    $num = 0;
                    $num = $result->rowCount();            
                    if($num > 0)
                    {
                    	$res = array();
                    	while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    	extract($row); 
                    	
                    	switch ($spListObj->SearchBy)
                    	{
                    	    case 'TimeSheet Terminal':
                    	        $post_item = array(
                    	            'ID' => $ID,
                            	    'TerminalID' => $TerminalID,
                            	    'TerminalName' => $TerminalName
                            	);
                            	
                    	        break;
                    	   case 'Country':
                    	        $post_item = array(
                    	            'ID' => $ID,
                            	    'Country' => $Country
                            	);
                            	
                    	        break;
                            case 'Location':
                            case 'Asset Type':
                            case 'Carrier':
                            case 'Setup':
                            case 'Service Result Location':
                	        $post_item = array(
                	            'ID' => $ID,
                        	    'Description' => $Description
                        	);
                        	
                	        break;
                	        case 'Particular':
                	        $post_item = array(
                	            'ID' => $ID,
                        	    'ParticularName' => $ParticularName
                        	);
                        	
                	        break;
                	        case 'Invoice Master':
                	        case 'Invoice Master Range':
                	        $post_item = array(
                	            'InvoiceID' => $InvoiceID,
                	            'ParticularID' => $ParticularID,
                	            'MerchantID' => $MerchantID,
                	            'InvoiceNo' => $InvoiceNo,
                	            'AccountNo' => $AccountNo,
                	            'CustomerNo' => $CustomerNo,
                        	    'ParticularName' => $ParticularName,
                        	    'InvoiceDate' => $InvoiceDate,
                        	    'ReferenceNo' => $ReferenceNo,
                        	    'DateCoveredFrom' => $DateCoveredFrom,
                        	    'DateCoveredTo' => $DateCoveredTo,
                        	    'DateDue' => $DateDue,
                        	    'TAmtDue' => $TAmtDue,
                        	    'ProcessedBy' => $ProcessedBy,
                        	    'ProcessedDateTime' => $ProcessedDateTime,
                        	    'ModifiedBy' => $ModifiedBy,
                        	    'ModifiedDateTime' => $ModifiedDateTime,
                        	    'ModeOfPayment' => $ModeOfPayment,
                        	    'NoteToCustomer' => $NoteToCustomer,
                        	    'NoteToSelf' => $NoteToSelf
                        	);
                        	
                	        break;
                            case 'Completed Job Order List':
                            case 'Incoming Job Order List':
                            case 'Incoming Job Order List 2': 
                            case 'Completed Job Order List 2':       
                            case 'Done Job Order List':
                                $post_item = array(
                                    'ServiceNo' => $ServiceNo,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Particular List':
                                $post_item = array(
                                    'ParticularID' => $ParticularID,   
                                    'Name' => $Name,                               
                                    'detail_info' => $detail_info
                                );
                            break;
    
                            case 'Generate FSR List':
                                $post_item = array(
                                    'FSRNo' => $FSRNo,
                                    'ServiceNo' => $ServiceNo,
                                    'IRIDNo' => $IRIDNo,
                                    'IRNo' => $IRNo,
                                    'MerchantID' => $MerchantID,
                                    'MerchantName' => $MerchantName,
                                    'TID' => $TID,
                                    'MID' => $MID,
                                    'FEName' => $FEName,
                                    'Dispatcher' => $Dispatcher,                             
                                    'MerchantEmail' => $MerchantEmail,
                                    'ServiceJobTypeDescription' => $ServiceJobTypeDescription,
                                    'RequestDate' => $RequestDate,
                                    'ScheduleDate' => $ScheduleDate,
                                    'DispatchDate' => $DispatchDate,
                                    'FSRDate' => $FSRDate,
                                    'FEEmail' => $FEEmail,
                                    'isDiagnostic' => $isDiagnostic,
                                    'isSign' => ($funcListObj->CheckFileExist($UploadImagesPath.$ServiceNo.'_05.png') ? "YES" : "NO")
                                );
                            break;
                            
                            case 'Location List':
                                $post_item = array(
                                    'LocationID' => $LocationID,
                                    'Description' => $Description,
                                    'detail_info' => $detail_info
                                );
                            break;
                            case 'Terminal Status List':
                                $post_item = array(
                                    'TerminalStatusID' => $TerminalStatusID,
                                    'Description' => $Description,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Service Type List':
                                $post_item = array(
                                    'ServiceTypeID' => $ServiceTypeID,
                                    'Description' => $Description,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Incoming Job Order Count List':
                            case 'Completed Job Order Count List': 
                            case 'Done Job Order Count List':   
                                $post_item = array(
                                    'JobType' => $JobType,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Incoming Job Order Count Per FE List':
                            case 'Incoming Job Order Count Per FE/Merchant List':
                            case 'Incoming Job Order Count Per HelpDesk/Merchant List':
                                $post_item = array(
                                    'FEID' => $FEID,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Incoming Job Order Count Per Region List':    
                                $post_item = array(
                                    'RegionID' => $RegionID,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Selection List':    
                                $post_item = array(
                                    'SelectionID' => $SelectionID,
                                    'detail_info' => $detail_info
                                );
                            break;
                            
                            case 'Incoming Job Order Count Per HelpDesk List':
                                $post_item = array(
                                    'ServiceNo' => $ServiceNo,
                                    'detail_info' => $detail_info
                                );
                            break;

                            case 'Profile Mapping':
                            case 'eFSR Changes Mapping':
                            case 'eFSR Changes Service':
                                $post_item = array(
                                    'MapID' => $MapID,
                                    'detail_info' => $detail_info
                                );
                            break;

                            case 'Mobile List':
                                $post_item = array(
                                    'MobileID' => $MobileID,
                                    'MobileTerminalID' => $MobileTerminalID,
                                    'detail_info' => $detail_info
                                );
                            break;

                            case 'Completed Diagnostic List':
                                $post_item = array(
                                    'DiagnosticID' => $DiagnosticID,
                                    'SelectionID' => $SelectionID,
                                    'detail_info' => $detail_info
                                );
                            break;

                            case 'Service TerminalSN History List':
                            case 'Service SIMSN History List':
                                $post_item = array(
                                    'ServiceNo' => $ServiceNo,
                                    'detail_info' => $detail_info
                                );
                            break;

                            case 'Application Info List':
                            case 'Diagnostic Master List':
                            case 'Diagnostic Detail List':
                            case 'Merchant Service Status List':
                            case 'Particular By Position Type List':
                            case 'Service Summary': 
                            case 'Region Service Summary':
                            case 'General Service Summary':
                            case 'Service Detail List':
                            case 'Installation Detail List':
                            case 'Active Terminal':
                            case 'Whos Online':
                            case 'Whos eFSR Online':
                            case 'User List':
                            case 'Duplicate SN Merchant List':
                            case 'Monthly Service Count List':
                            case 'Stock Movement Detail List':
                            case 'Failed Service List':
                            case 'Type List':
                            case 'Reason List':
                            case 'Import Master List':
                            case 'MSP Master List':
                            case 'Total Terminal Installed':
                            case 'MSP Detail List':
                            case 'Unclosed Ticket List':
                            case 'Service Detail List 2':
                            case 'TAT Summary List':
                            case 'Helpdesk-Details':
                            case 'Helpdesk-Master':
                            case 'Helpdesk-JobType':
                            case 'Mobile Terminal List':
                            case 'Whos Dashboard Online':
                            case 'FSR-Field Engineer List':
                            case 'FSR-Field Engineer Activity List':
                            case 'FSR-Field Engineer Activity List-Remaining':
                            case 'FSR-Field Engineer Current Location':
                            case 'FSR-Field Engineer Previous Location':
                            case 'Active Detail Terminal':
                            case 'Process Type Breakdown':
                            case 'Service Result Breakdown':
                            case 'Request Type Breakdown':
                            case 'Dashboard-Summary':
                            case 'Dashboard-HelpDesk-Summary':
                            case 'Dashboard-User Access Log':
                            case 'Helpdesk Problem List':
                            case 'Dashboard Terminal Summary Inventory':
                            case 'Dashboard SIM Summary Inventory':
                            case 'Report Group':
                            case 'Service Reversal-JobType':
                            case 'ERM Settlement Report-Per Month':
                            case 'ERM Settlement Report-Per Trans Type':
                            case 'ERM Settlement Report-Per Top Sales':
                            case 'ERM Settlement Report-Per Qtr':
                            case 'ERM Settlement Report-Summary':
                            case 'Helpdesk-Callout For Dispatch':
                            case 'Inventory Bulk Cross-Check List':
                            case 'Service Bulk Cross-Check List':
                            case 'Expenses Type List':
                            case 'Billing-Type':
                                $post_item = array(
                                    'ID' => $ID,
                                    'detail_info' => $detail_info
                                );
                            break;

                        default:
                            $post_item = array(
                                'ID' => $ID,
                                'TerminalID' => $TerminalID,
                                'TerminalName' => $TerminalName
                            );
                    
                            break;
                    	}
                    	
                        array_push($res, $post_item);
                    }
                
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse($num, SUCCESS_RESPONSE, $spListObj->SearchBy, $res);
                
                    } 
                    else 
                    {
                    	// OutPut to JSON Format
                    	$funcListObj->returnResponse(0, NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
                    }
                break;
            }
        break;
        case 'POST':

            //echo '--POST METHOD--';
            //echo 'Action='.$spListObj->Action."\n";

            switch ($spListObj->Action)
            {
                case 'UploadFile':
                    if(isset($_FILES['image']))
                    {
                        $file_name = $_FILES['image']['name'];
                        $file_tmp  = $_FILES['image']['tmp_name'];
                        
                        $targetPath = "../upload/images/mcc/" . $file_name;
                        if (move_uploaded_file($file_tmp, $targetPath)) {
                            $funcListObj->returnResponse(1, "Upload successful", $file_name, $spListObj->Action);
                        } else {
                            $funcListObj->returnResponse(0, "Failed to move uploaded file", "", $spListObj->Action);
                        }
                    } 
                    else 
                    {                        
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, 'No file to upload', $spListObj->Action);
                    }
                break;
                case 'UploadMultipleFiles':
                    if(isset($_FILES['files'])) {
                        $uploaded = [];
                        for ($i = 0; $i < count($_FILES['files']['name']); $i++) {
                            $file_name = $_FILES['files']['name'][$i];
                            $file_tmp  = $_FILES['files']['tmp_name'][$i];
                
                            $targetPath = $UploadImagesPath . $client . "/" . $file_name;
                            if(move_uploaded_file($file_tmp, $targetPath)) {
                                $uploaded[] = $file_name;
                            }
                        }
                
                        if (!empty($uploaded)) {
                            $funcListObj->returnResponse(1, "Upload successful", $file_name, $spListObj->Action);
                        } else {
                            $funcListObj->returnResponse(0, "Upload failed", $file_name, $spListObj->Action);
                        }
                    } else {
                        $funcListObj->returnResponse(0, NO_RECORD_FOUND, 'No file to upload', $spListObj->Action);
                    }
                break;
                case 'InsertMaintenanceMaster':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SQL = $funcListObj->isValidContentParameter('p_SQL', $data->p_SQL, STRING, true); // Validate parameter value

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSQL($funcListObj->AddDoubleQuote($SQL));

                    if (!$spCollectionListObj->spInsertMaintenanceMaster())
                    {
                        $message = SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $LastInsertID = $spCollectionListObj->p_outLastInsertedID;

                        $post_item = array(
                            'LastTableName' => $MaintenanceType,
                            'LastInsertID' => $LastInsertID
                        );

                        array_push($res, $post_item);

                        $message = SAVE_SUCCESS_MSG;
                    }
                    
                    // Check duplicate
                    //$ImportType = 'TimeSheet Detail';
                    //$spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, SUCCESS_RESPONSE, $message, $res);
                    
                break;
                case 'InsertSelectCollectionDetail':
                    //echo '--InsertSelectCollectionDetail--';

                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false);
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false);
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false);
                    $SQL = $funcListObj->isValidContentParameter('p_SQL', $data->p_SQL, STRING, false);

                    //echo 'StatementType='.$StatementType;
                    //echo 'SearchBy='.$SearchBy;
                    //echo 'SearchValue='.$SearchValue;
                    //echo 'MaintenanceType='.$MaintenanceType;

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSQL($funcListObj->AddDoubleQuote($SQL));
                    
                    if (!$spCollectionListObj->spInsertSelectCollectionDetail())
                    {
                        $message = SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $message = SAVE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse(0, SUCCESS_RESPONSE, $message, $MaintenanceType . ' Table');
                break;
                case 'InsertInventoryDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, true); // Validate parameter value
                    $SQL = $funcListObj->isValidContentParameter('p_SQL', $data->p_SQL, STRING, true); // Validate parameter value

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSQL($funcListObj->AddDoubleQuote($SQL));

                    if (!$spCollectionListObj->spInsertInventoryDetail())
                    {
                        $message = BATCH_SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $message = BATCH_SAVE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $MaintenanceType . ' Table');
                break;
                case 'CurlCommand1':
                    $curl = curl_init();
                    $search_post = "4";
                    $url = "http://jsonplaceholder.typicode.com/posts/$search_post";

                    curl_setopt($curl, CURLOPT_URL, $url);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                    $result = curl_exec($curl);

                    echo json_encode($result);

                    curl_close($curl);

                    exit();
                break;
                case 'CreateTempTable':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $TableName = $funcListObj->isValidContentParameter('p_TableName', $data->p_TableName, STRING, true);

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setTableName($funcListObj->AddQuote($TableName));

                    if (!$spCollectionListObj->spCreateTempTable())
                    {
                        $message = CREATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = CREATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $TableName . ' Table Created');
                break;
                case 'InsertCollectionMaster':

                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, true); // Validate parameter value
                    $SQL = $funcListObj->isValidContentParameter('p_SQL', $data->p_SQL, STRING, true); // Validate parameter value

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSQL($funcListObj->AddDoubleQuote($SQL));

                    if (!$spCollectionListObj->spInsertCollectionMaster())
                    {
                        $message = SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $LastInsertID = $spCollectionListObj->p_outLastInsertedID;

                        $post_item = array(
                            'LastTableName' => $MaintenanceType,
                            'LastInsertID' => $LastInsertID
                        );

                        array_push($res, $post_item);

                        $message = SAVE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $res);
                break;
                case 'InsertCollectionDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, true); // Validate parameter value
                    $SQL = $funcListObj->isValidContentParameter('p_SQL', $data->p_SQL, STRING, true); // Validate parameter value

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSQL($funcListObj->AddDoubleQuote($SQL));

                    if (!$spCollectionListObj->spInsertCollectionDetail())
                    {
                        $message = SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $LastInsertID = $spCollectionListObj->p_outLastInsertedID;

                        $post_item = array(
                            'LastTableName' => $MaintenanceType,
                            'LastInsertID' => $LastInsertID
                        );

                        array_push($res, $post_item);

                        $message = SAVE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $res);

                break;
                case 'InsertSelectIRDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    // Set Properties
                    $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                    if (!$spCollectionListObj->spInsertSelectIRDetail())
                    {
                        $message = BATCH_SAVE_FAILED_MSG;
                    }
                    else
                    {
                        $message = BATCH_SAVE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $MaintenanceType . ' Table');
                break;
                case 'ReadCSVFile':
                    //echo "--ReadCSVFile--";
                    $funcListObj->ReadCSV();
                break;
                case 'ImportMerchantDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType = 'Merchant Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Merchant Import Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Merchant Import Detail CSV File');
                    }

                break;
                case 'ImportFSRDetail':
                    //echo '--ImportFSRDetail--';
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType = 'FSR Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {                       
                        $spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'Dummy Filter Date'"); // Delete tbldummy

                        $spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'FSR Temp Detail'"); // Delete tblfsrdetailtemp

                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'FSR Temp Detail Header'"); // Delete tblfsrdetailtemp

                        $spCollectionListObj->spInsertSelectCollectionDetail("'Insert'", "''", "''", "'FSR Dummy Filter Date'"); // Insert to tbldummy from Select tblfsrdetailtemp, save datefrom and dateto

                        $spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'FSR Temp Detail CleanUp'"); // Delete tblfsrdetailtemp

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'FSR Import Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'FSR Import Detail CSV File');
                    }

                break;
                case 'ImportFSRDetailDummy':
                    //echo '--ImportFSRDetailDummy--';
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType = 'FSR Import Detail Dummy';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile('FSR Import Detail Dummy', $FileName); // Import CSV File // Save to tblfsrdetaildummy

                        $spCollectionListObj->spCheckDuplicate('FSR Import Detail Dummy'); // Delete Duplicate for tblfsrdetaildummy

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'FSR Import Detail Dummy CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'FSR Import Detail Dummy CSV File');
                    }

                break;
                case 'ImportIRMaster':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType = 'IR Import Master';
                    $FileName = $UploadPath.$SearchValue;
                    
                    //echo "StatementType=".$StatementType."\n";
                    //echo "MaintenanceType=".$MaintenanceType."\n";
                    //echo "SearchBy=".$SearchBy."\n";
                    //echo "SearchValue=".$SearchValue."\n";
                    //echo "FileName=".$FileName."\n";

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        //$ImportType = 'IR Import Master';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File
                        
                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'IR Import Master CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'IR Import Master CSV File');
                    }

                break;
                case 'ImportIRDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType = 'IR Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        //$ImportType = 'IR Import Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File
                        
                        //$ImportType = 'IR Import Detail Repo';
                        //$spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File (Saves to tblirdetailrepo)

                        //$ImportType = 'IR Import Detail';
                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'IR Import Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'IR Import Detail CSV File');
                    }

                break;
                case 'ImportERMDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value
                    
                    $ImportType = 'ERM Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        //$ImportType = 'ERM Import Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File (Saves to tblermdetailtemp)

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'ERM Import Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'ERM Import Detail CSV File');
                    }
                break;
                case 'ProcessERMDetail':
                        //echo "1111";
                        $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                        $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                        $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                        $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value
                        
                        $ImportType = 'ERM Import Detail';

                        //echo "2222";
                        // Set Properties
                        $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                        $MaintenanceType = $spCollectionListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                        $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                        $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                        //echo "3333";
                        
                        $spCollectionListObj->spProcessERMDetail("'Process'", $SearchBy, $SearchValue, $MaintenanceType); // Process

                        //echo "4444";
                        //$spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'Dummy Filter Date'"); // Create tbldummy table

                        //$spCollectionListObj->spInsertSelectCollectionDetail("'Insert'", "''", "''", "'ERM Dummy Filter Date'"); // Insert to tbldummy from Select tblfsrdetailtemp, save datefrom and dateto

                        //$spCollectionListObj->spDeleteCollectionDetail("'Delete'", "''", "''", "'ERM Temp Detail CleanUp'"); // Delete TEST

                        //$spCollectionListObj->spCheckVoidSales($ImportType); // Delete Void Sales

                        //$spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate (AuthCode, RefNo)

                        $message = IMPORT_PROCESS_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Process ERM Detail');
                break;
                case 'ImportTerminalDetail':
                    //echo '--ImportTerminalDetail--';
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Import Terminal Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        //$ImportType ='Import Terminal Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File
                        
                        //$ImportType ='Import Terminal Detail';
                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Detail CSV File');
                    }

                break;
                case 'ImportRegionDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Region Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Region CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Region CSV File');
                    }

                break;
                case 'ImportCityDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='City Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'City CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'City CSV File');
                    }

                break;
                case 'ImportProvinceDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Province Import Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Province CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Province CSV File');
                    }

                break;
                case 'ImportRegionProvinceDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Region Province Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File

                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Region Province CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Region Province CSV File');
                    }

                break;
                case 'ImportSIMDetail':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Import SIM Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        //$ImportType ='Import SIM Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File
                        
                        //$ImportType ='Import SIM Detail';
                        $spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'SIM CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'SIM CSV File');
                    }

                break;
                case 'EmailNotification':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    //echo "--EmailNotification--"."\n";
                    //echo "StatementType=".$StatementType."\n";   
                    //echo "MaintenanceType=".$MaintenanceType."\n";
                    //echo "SearchBy=".$SearchBy."\n";
                    //echo "SearchValue=".$SearchValue."\n";
                    
                    // Email Setting
                    $mail = new PHPMailer\PHPMailer\PHPMailer(); 
                    $mail->IsSMTP(); // telling the class to use SMTP
                    $mail->SMTPKeepAlive = true; // prevent the SMTP session from being closed after each message
                    //$mail->SMTPDebug  = 1; // debugging: 1 = errors and messages, 2 = messages only
                
                    // gmail account (smtp)     
                    // username (miscastles@gmail.com) , password(jpwrrnoqxmdgnjzx)
                    // username (misefsrcastles@gmail.com) , password(jbkqcazpegsengca)          
                    $mail->Host = "smtp.gmail.com";
                    $mail->SMTPAuth = true;
                    $mail->Username = "misefsrcastles@gmail.com";
                    $mail->Password = "jbkqcazpegsengca";
                    $mail->SMTPSecure = "ssl";               
                    $mail->Port = 465;

                    // castles account (smtp)
                    //$mail->Host = "smtp.office365.com";
                    //$mail->SMTPAuth = true;
                    //$mail->Username = "email-EFSR@castech.asia";
                    //$mail->Password = "Castles123#";
                    //$mail->SMTPSecure = "tls";           
                    //$mail->Port = 587;

                    if (strcmp($SearchBy,'Email Test') == 0)
                    {
                        // Data
                        $Data = explode('^', $SearchValue);
                        $FSRNo = $Data[0];
                        $ServiceNo = $Data[1];
                        $MerchantName = $Data[2];
                        $FEName = $Data[3];
                        $FEEmail = $Data[4];
                        $RepName = $Data[5];
                        $RepEmail = $Data[6];
                        $JobType = $Data[7];
                        $ActionMade = $Data[8];
                        $TID = $Data[9];
                        $MID = $Data[10];
                        $ClientName = $Data[11];
                        $Reason = $Data[12];
                        $Dispatcher = $Data[13];
                        $ServiceDate = $Data[14];

                        /*
                        echo "Data=".$Data."\n";
                        echo "FSRNo=".$FSRNo."\n";
                        echo "ServiceNo=".$ServiceNo."\n";
                        echo "MerchantName=".$MerchantName."\n";
                        echo "FEName=".$FEName."\n";
                        echo "FEEmail=".$FEEmail."\n";
                        echo "RepName=".$RepName."\n";
                        echo "RepEmail=".$RepEmail."\n";
                        */
                        
                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eFSR-Castles Ph";
                        
                        $mail_subject = "{ ".strtoupper($client)." }"." ".$ServiceNo." | ".$FSRNo." - ".$MerchantName." (".$JobType." | ".$ActionMade.")";
                        
                        $path = $FSRPath.$client.'/';

                        //$attachments = [$path.$ServiceNo."_fsr.pdf", $path.$ServiceNo."_diag.pdf"];
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$RepName.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Service Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Date</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ServiceDate."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Job Type</td><td style='padding: 8px; border: 1px solid #ccc;'>".$JobType."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Result</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ActionMade."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Reason</td><td style='padding: 8px; border: 1px solid #ccc;'>".$Reason."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service No.</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ServiceNo."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>FSR No.</td><td style='padding: 8px; border: 1px solid #ccc;'>".$FSRNo."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Merchant Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Name</td><td style='padding: 8px; border: 1px solid #ccc;'>".$MerchantName."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>TID</td><td style='padding: 8px; border: 1px solid #ccc;'>".$TID."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>MID</td><td style='padding: 8px; border: 1px solid #ccc;'>".$MID."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Representative</td><td style='padding: 8px; border: 1px solid #ccc;'>".$RepName."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Vendor Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Representative</td><td style='padding: 8px; border: 1px solid #ccc;'>".$FEName."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Dispatcher</td><td style='padding: 8px; border: 1px solid #ccc;'>".$Dispatcher."</td></tr>";

                        $mailbody1 .= "</table>";

                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 = $mailbody1. "<p>"."Please find attached a detailed copy of your field service report."."</p>";
                       
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Best regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";                       
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $RepEmail;
                        $arraynameto =  $RepName;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        // attachment                       
                        $attachments = [
                            $path.$ServiceNo."_fsr.pdf",
                            $path.$ServiceNo."_diag.pdf"
                        ];
                        
                        foreach ($attachments as $attachment) {
                            $maxTries = 5; // wait up to 5 seconds
                            while (!file_exists($attachment) && $maxTries > 0) {
                                sleep(1); // wait 1 second
                                $maxTries--;
                            }
                        
                            if (file_exists($attachment) && is_readable($attachment)) {
                                if (!$mail->addAttachment($attachment)) {
                                    error_log("Failed to attach: " . $attachment);
                                }
                            } else {
                                error_log("File missing or unreadable after wait: " . $attachment);
                            }
                        }                        
    
                        $mail->AddCC($FEEmail,$FEName);
                        //$mail->AddCC('tagok0911@gmail.com','Stephen I. Dumili');                                          
                        $mail->AddCC('StephenDumili@castech.asia','Stephen Dumili');
                        
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => $MaintenanceType,        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                    }
                    else if (strcmp($SearchBy,'Leave Application') == 0)
                    {
                        $Status = 1;
                        
                        $emailtype = "RESPONSE";
                        $processtype = "REJECT";
                        switch ($emailtype)
                        {
                            case "REQUEST":
                                    switch ($processtype)
                                    {
                                        case "NEW":
                                            $mail_subject = "Pending Approval";
                                            $mail_body = "Stephen Dumili has submitted a new leave application request.\nGo to Leave->My Approval to approve the request.".
                                                          "\n\n".
                                                          "Leave Information".
                                                          "\n".
                                                          " Date: ". "Oct. 10, 2021 - Oct. 11, 2021"."\n".
                                                          " Day Type: "."Wholeday"."\n".
                                                          " Duration: "."2day(s)"."\n".
                                                          " Reason: "."Will be going london to visit the queen.";
                                            break;
                                        case "REMINDER":
                                            $mail_subject = "Request Reminder";
                                            $mail_body = "Stephen Dumili's leave application request require yout approval.";
                                            break;
                                        case "CANCELLED":
                                            $mail_subject = "Request Withdraw";
                                            $mail_body = "Stephen Dumili's leave application request has been withdrawn.";
                                            break;
                                        default:
                                            $Status = -1;
                                            break;
                                    }
                                break;
                            case "RESPONSE":
                                    switch ($processtype)
                                    {
                                        case "APPROVE":
                                            $mail_subject = "Request Status Update";
                                            $mail_body = "Lea Jean Ong has approved your request. Request has fully approved.";
                                            break;
                                        case "REJECT":
                                            $mail_subject = "Request Status Update";
                                            $mail_body = "Lea Jean Ong as rejected your request";
                                            break;
                                        default:
                                            $Status = -2;
                                            break;
                                    }
                                break;
                            default:
                                $Status = -3;
                                break;
                        }
                        
                        if ($Status > 0)
                        {
                            // Profile
                            $email_from = "tagok0911@gmail.com";
                            $name_from = "administrator-time logger system";
                            
                            // for clear last recipients
                            $mail->ClearAllRecipients();
                            $mail->SetFrom($email_from, $name_from);
                            
                             $recipients_to = array(
                                'stephendumili@castech.asia' => 'ToPerson One',
                                'tagok0911@yahoo.com.ph' => 'ToPerson Two'
                            );
                            foreach($recipients_to as $email_to => $name_to)
                            {
                               $mail->AddAddress($email_to, $name_to);
                            }
                            
                            $mail->isHTML(false);
                            $mail->Subject = $mail_subject;                    
                            $mail->Body = $mail_body;
                            
                            $recipients_cc = array(
                                'miscastles@gmail.com' => 'CcPerson One',
                                'tagok0911@gmail.com' => 'CcPerson Two'
                            );
                            foreach($recipients_cc as $email_cc => $name_cc)
                            {
                               $mail->AddCC($email_cc, $name_cc);
                            }
                           
                            if ($mail->Send())
                            {
                                $message = EMAIL_SENT_SUCCESS_MSG;
        
                                $LastInsertID = 0;
        
                                $post_item = array(         
                                    'LastTableName' => $MaintenanceType,                   
                                    'LastInsertID' => $LastInsertID
                                );
        
                                array_push($res, $post_item);
                            }
                            else
                            {
                                $message = EMAIL_SENT_FAILED_MSG;
                                
                                $LastInsertID = 1;
        
                                $post_item = array(                    
                                    'LastTableName' => $MaintenanceType,        
                                    'LastInsertID' => $LastInsertID
                                );
        
                                array_push($res, $post_item);                        
                            }    
                        }
                        else
                        {
                            switch ($Status)
                            {
                                case -1:
                                    $message = "REQUEST: Undefined process type";
                                    break;
                                case -2:
                                    $message = "RESPONSE: Undefined process type";
                                    break;
                                case -3:
                                    $message = "Undefined mail type";
                                    break;
                                default:
                                    break;
                            }
                            
                            $LastInsertID = 1;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        
                    }
                    else if (strcmp($SearchBy,'Job Order') == 0)
                    {
                        // Data
                        $Data = explode('^', $SearchValue);
                        $JobTypeDescription = $Data[0];
                        $ScheduleDate = $Data[1];
                        $ServiceNo = $Data[2];
                        $RequestNo = $Data[3];
                        $ReferenceNo = $Data[4];
                        $Remarks = $Data[5];
                        $Instruction = $Data[6];
                        
                        $AppVer = $Data[7];
                        $AppCRC = $Data[8];
                        
                        $ClientName = $Data[9];
                        $ClientAddress = $Data[10];
                        $ClientContactPerson = $Data[11];
                        $ClientContactNo = $Data[12];
                       
                        $MerchantName = $Data[13];
                        $MerchantAddress = $Data[14];
                        $TID = $Data[15];
                        $MID = $Data[16];
                        $MerchantContactPerson = $Data[17];
                        $MerchantContactNo = $Data[18];
                    
                        $FEName = $Data[19];
                        $FEContactNo = $Data[20];
                        $FEEmail = $Data[21];
                        
                        $TerminalSN = $Data[22];
                        $TerminalType = $Data[23];
                        $TerminalModel = $Data[24];
                        $TerminalBrand = $Data[25];
                        $RepTerminalSN = $Data[26];
                        $RepTerminalType = $Data[27];
                        $RepTerminalModel = $Data[28];
                        $RepTerminalBrand = $Data[29];
                        
                        $SIMSN = $Data[30];
                        $SIMCarrier = $Data[31];
                        $RepSIMSN = $Data[32];;
                        $RepSIMCarrier = $Data[33];;
                        
                        $ProcessedBy = $Data[34];
                        $ProcessDateTime = $Data[35];
                        $ProcessContactNo = $Data[36];
                        $ProcessEmail = $Data[37];
                        
                        $SubjectPrefix =$Data[38];
                        
                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "MIS-Castles-PH";
                        
                        $mail_subject = "*" . $SubjectPrefix . "J.O. (" . $JobTypeDescription . ") " . $RequestNo . " > " . $MerchantName;
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$FEName.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        $mailbody1 = $mailbody1. "<p>"."This is to notify that you have a service to merchant."."</p>";
                        $mailbody1 = $mailbody1. "<p>"."Please see the details below for your reference."."</p>";
    
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please do not hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Thanks."."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p>"."MIS Castles Support Team"."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $emailtable = "";
                        
                        // Table
                        $header = "";
                        $header = "<h3>JOB ORDER INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Job Type</th>
                                            <th>Schedule Date</th>
                                            <th>Service No.</th>
                                            <th>Request ID</th>
                                            <th>Reference No.</th>
                                            <th>Application Version</th>
                                            <th>Application CRC</th>
                                          </tr>";
                                     
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$JobTypeDescription."</td>";
                        $data = $data."<td>".$ScheduleDate."</td>";
                        $data = $data."<td>".$ServiceNo."</td>";
                        $data = $data."<td>".$RequestNo."</td>";
                        $data = $data."<td>".$ReferenceNo."</td>";
                        $data = $data."<td>".$AppVer."</td>";
                        $data = $data."<td>".$AppCRC."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";

                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table
                        $header = "";
                        $header = "<h3>REMARKS/INSTRUCTIONS:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Remarks</th>
                                            <th>Instructions</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$Remarks."</td>";
                        $data = $data."<td>".$Instruction."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                

                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table      
                        $header = "";
                        $header = "<h3>MERCHANT INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Request ID</th>
                                            <th>Name</th>
                                            <th>TID</th>
                                            <th>MID</th>
                                            <th>Address</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$RequestNo."</td>";
                        $data = $data."<td>".$MerchantName."</td>";
                        $data = $data."<td>".$TID."</td>";
                        $data = $data."<td>".$MID."</td>";
                        $data = $data."<td>".$MerchantAddress."</td>";
                        $data = $data."<td>".$MerchantContactPerson."</td>";
                        $data = $data."<td>".$MerchantContactNo."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table      
                        $header = "";
                        $header = "<h3>CLIENT INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Name</th>
                                            <th>Address</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$ClientName."</td>";
                        $data = $data."<td>".$ClientAddress."</td>";
                        $data = $data."<td>".$ClientContactPerson."</td>";
                        $data = $data."<td>".$ClientContactNo."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table     
                        $header = "";
                        $header = "<h3>TERMINAL INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Current SN</th>
                                            <th>Current Type</th>
                                            <th>Current Model</th>
                                            <th>Current Brand</th>
                                            <th>Replace SN</th>
                                            <th>Replace Type</th>
                                            <th>Replace Model</th>
                                            <th>Replace Brand</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$TerminalSN."</td>";
                        $data = $data."<td>".$TerminalType."</td>";
                        $data = $data."<td>".$TerminalModel."</td>";
                        $data = $data."<td>".$TerminalBrand."</td>";
                        $data = $data."<td>".$RepTerminalSN."</td>";
                        $data = $data."<td>".$RepTerminalType."</td>";
                        $data = $data."<td>".$RepTerminalModel."</td>";
                        $data = $data."<td>".$RepTerminalBrand."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>SIM INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Current SN</th>
                                            <th>Current Carrier</th>
                                            <th>Replace SN</th>
                                            <th>Replace Carrier</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$SIMSN."</td>";
                        $data = $data."<td>".$SIMCarrier."</td>";
                        $data = $data."<td>".$RepSIMSN."</td>";
                        $data = $data."<td>".$RepSIMCarrier."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>VENDOR REPRESENTATIVE INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Name</th>
                                            <th>Contact No.</th>
                                            <th>Email</th>
                                          </tr>";
                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$FEName."</td>";
                        $data = $data."<td>".$FEContactNo."</td>";
                        $data = $data."<td>".$FEEmail."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>PROCESSED BY:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Contact No.</th>
                                            <th>Email</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$ProcessDateTime."</td>";
                        $data = $data."<td>".$ProcessedBy."</td>";
                        $data = $data."<td>".$ProcessContactNo."</td>";
                        $data = $data."<td>".$ProcessEmail."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        $mail_body = $mailhead . $mailbody1 . $emailtable . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $FEEmail;
                        $arraynameto =  $FEName;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        //$arrayemailcc = 'admin@ecodersoftdev.com';
                        //$arraynamecc =  'mis-admin';     
                                        
                        $mail->AddCC('miscastles@gmail.com','mis-admin');

                        //$mail->AddCC('doncruz@castech.asia','Donato Cruz Jr.');
                        //$mail->AddCC('gladycitra@castech.asia','Glady Citra');
                        //$mail->AddCC('ronico@castech.asia','Ronico Villamea');
                        //$mail->AddCC('stephenlouie@castech.asia','Stephen Louie Maramag');
                        //$mail->AddCC('lorenamatic@castech.asia','Lorena Matic');
                        //$mail->AddCC('louiemaramot@castech.asia','Louie Maramot');
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => $MaintenanceType,        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                    }
                    else if (strcmp($SearchBy,'FSR') == 0)
                    {
                        // Data
                        $Data = explode('^', $SearchValue);
                        $JobTypeDescription = $Data[0];
                        $ScheduleDate = $Data[1];
                        $ServiceNo = $Data[2];
                        $RequestNo = $Data[3];
                        $ReferenceNo = $Data[4];
                        $Remarks = $Data[5];
                        $Instruction = $Data[6];
                        
                        $AppVer = $Data[7];
                        $AppCRC = $Data[8];
                        
                        $ClientName = $Data[9];
                        $ClientAddress = $Data[10];
                        $ClientContactPerson = $Data[11];
                        $ClientContactNo = $Data[12];
                       
                        $MerchantName = $Data[13];
                        $MerchantAddress = $Data[14];
                        $TID = $Data[15];
                        $MID = $Data[16];
                        $MerchantContactPerson = $Data[17];
                        $MerchantContactNo = $Data[18];
                    
                        $FEName = $Data[19];
                        $FEContactNo = $Data[20];
                        $FEEmail = $Data[21];
                        
                        $TerminalSN = $Data[22];
                        $TerminalType = $Data[23];
                        $TerminalModel = $Data[24];
                        $TerminalBrand = $Data[25];
                        $RepTerminalSN = $Data[26];
                        $RepTerminalType = $Data[27];
                        $RepTerminalModel = $Data[28];
                        $RepTerminalBrand = $Data[29];
                        
                        $SIMSN = $Data[30];
                        $SIMCarrier = $Data[31];
                        $RepSIMSN = $Data[32];
                        $RepSIMCarrier = $Data[33];
                        
                        $ProcessedBy = $Data[34];
                        $ProcessDateTime = $Data[35];
                        $ProcessContactNo = $Data[36];
                        $ProcessEmail = $Data[37];
                        
                        $ServiceResult = $Data[38];
                        $FSRRequestNo = $Data[39];
                        $FSRDate = $Data[40];
                        $TimeArrived = $Data[41];
                        $ReceiptTime = $Data[42];
                        $TimeStart = $Data[43];
                        $TimeEnd = $Data[44];
                        
                        $ProblemReported = $Data[45];
                        $ActionTaken = $Data[46];
                        $ActualProblemReported = $Data[47];
                        $AnyComments = $Data[48];
                        
                        $MerchRep = $Data[49];
                        $MerchPosition = $Data[50];
                        $MerchContactNo = $Data[51];
                        
                        $Reason = $Data[52];
                        
                        $SubjectPrefix =$Data[53];
                        
                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "MIS-Castles-PH";
                        
                        $mail_subject = "*" . $SubjectPrefix . "F.S.R. (" . $ServiceResult . " ". $JobTypeDescription . ") " . $RequestNo . " > " . $MerchantName;
                        
                        $exportpath = $UploadPath.$ServiceNo.".pdf";
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$FEName.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        $mailbody1 = $mailbody1. "<p>"."This is to notify that your service to merchant has been incoded."."</p>";
                        $mailbody1 = $mailbody1. "<p>"."Please see the details below for your reference."."</p>";
    
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please do not hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $emailtable = "";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>FIELD SERVICE REPORT INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                        		  <tr>
                        		    <th>Service Result</th>
                        		    <th>FSR No.</th>
                        		    <th>Completion Date</th>
                        		    <th>Time Arrived</th>
                        		    <th>Receipt Time</th>
                        		    <th>Time Start</th>
                        		    <th>Time End</th>
                        		  </tr>";
                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$ServiceResult."</td>";
                        $data = $data."<td>".$FSRRequestNo."</td>";
                        $data = $data."<td>".$FSRDate."</td>";
                        $data = $data."<td>".$TimeArrived."</td>";
                        $data = $data."<td>".$ReceiptTime."</td>";
                        $data = $data."<td>".$TimeStart."</td>";
                        $data = $data."<td>".$TimeEnd."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>MERCHANT REPRESENTATIVE INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                        		  <tr>
                        		    <th>Name</th>
                        		    <th>Position</th>
                        		    <th>Contact No.</th>
                        		  </tr>";
                        		
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$MerchRep."</td>";
                        $data = $data."<td>".$MerchPosition."</td>";
                        $data = $data."<td>".$MerchContactNo."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";		
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>REASON / PROBLEM REPORTED / ACTUAL PROBLEM / ACTION MADE / ANY COMMENTS INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                        		  <tr>
                        		    <th>Reason</th>
                        		    <th>Problem Reported</th>
                        		    <th>Actual Problem</th>
                        		    <th>Action Made</th>
                        		    <th>Any Comments</th>
                        		  </tr>";
                        		
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$Reason."</td>";
                        $data = $data."<td>".$ProblemReported."</td>";
                        $data = $data."<td>".$ActualProblemReported."</td>";
                        $data = $data."<td>".$ActionTaken."</td>";
                        $data = $data."<td>".$AnyComments."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";		
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";

                        // Table
                        $header = "";
                        $header = "<h3>JOB ORDER INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Job Type</th>
                                            <th>Schedule Date</th>
                                            <th>Service No.</th>
                                            <th>Request ID</th>
                                            <th>Reference No.</th>
                                            <th>Application Version</th>
                                            <th>Application CRC</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$JobTypeDescription."</td>";
                        $data = $data."<td>".$ScheduleDate."</td>";
                        $data = $data."<td>".$ServiceNo."</td>";
                        $data = $data."<td>".$RequestNo."</td>";
                        $data = $data."<td>".$ReferenceNo."</td>";
                        $data = $data."<td>".$AppVer."</td>";
                        $data = $data."<td>".$AppCRC."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                

                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table
                        $header = "";
                        $header = "<h3>REMARKS/INSTRUCTIONS:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Remarks</th>
                                            <th>Instructions</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$Remarks."</td>";
                        $data = $data."<td>".$Instruction."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                      

                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table      
                        $header = "";
                        $header = "<h3>MERCHANT INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Request ID</th>
                                            <th>Name</th>
                                            <th>TID</th>
                                            <th>MID</th>
                                            <th>Address</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$RequestNo."</td>";
                        $data = $data."<td>".$MerchantName."</td>";
                        $data = $data."<td>".$TID."</td>";
                        $data = $data."<td>".$MID."</td>";
                        $data = $data."<td>".$MerchantAddress."</td>";
                        $data = $data."<td>".$MerchantContactPerson."</td>";
                        $data = $data."<td>".$MerchantContactNo."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table      
                        $header = "";
                        $header = "<h3>CLIENT INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Name</th>
                                            <th>Address</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                          </tr>";
                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$ClientName."</td>";
                        $data = $data."<td>".$ClientAddress."</td>";
                        $data = $data."<td>".$ClientContactPerson."</td>";
                        $data = $data."<td>".$ClientContactNo."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table     
                        $header = "";
                        $header = "<h3>TERMINAL INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Current SN</th>
                                            <th>Current Type</th>
                                            <th>Current Model</th>
                                            <th>Current Brand</th>
                                            <th>Replace SN</th>
                                            <th>Replace Type</th>
                                            <th>Replace Model</th>
                                            <th>Replace Brand</th>
                                          </tr>";
                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$TerminalSN."</td>";
                        $data = $data."<td>".$TerminalType."</td>";
                        $data = $data."<td>".$TerminalModel."</td>";
                        $data = $data."<td>".$TerminalBrand."</td>";
                        $data = $data."<td>".$RepTerminalSN."</td>";
                        $data = $data."<td>".$RepTerminalType."</td>";
                        $data = $data."<td>".$RepTerminalModel."</td>";
                        $data = $data."<td>".$RepTerminalBrand."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>SIM INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Current SN</th>
                                            <th>Current Carrier</th>
                                            <th>Replace SN</th>
                                            <th>Replace Carrier</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$SIMSN."</td>";
                        $data = $data."<td>".$SIMCarrier."</td>";
                        $data = $data."<td>".$RepSIMSN."</td>";
                        $data = $data."<td>".$RepSIMCarrier."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>VENDOR REPRESENTATIVE INFORMATION:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Name</th>
                                            <th>Contact No.</th>
                                            <th>Email</th>
                                          </tr>";
                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$FEName."</td>";
                        $data = $data."<td>".$FEContactNo."</td>";
                        $data = $data."<td>".$FEEmail."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        // Table    
                        $header = "";
                        $header = "<h3>PROCESSED BY:</h3>";
                        $temp = "";
                        $temp = $header."<table>
                                          <tr>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Contact No.</th>
                                            <th>Email</th>
                                          </tr>";
                                        
                        $data = "";                    
                        $data = $data."<tr>".
                        $data = $data."<td>".$ProcessDateTime."</td>";
                        $data = $data."<td>".$ProcessedBy."</td>";
                        $data = $data."<td>".$ProcessContactNo."</td>";
                        $data = $data."<td>".$ProcessEmail."</td>";
                        $data = $data."</tr>";
                        $data = $data."</table>";                 
                                        
                        $emailtable = $emailtable.$temp.$data."<hr>";
                        
                        $mail_body = $mailhead . $mailbody1 . $emailtable . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $FEEmail;
                        $arraynameto =  $FEName;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        $mail->addAttachment($exportpath);
                        
                        //$arrayemailcc = 'admin@ecodersoftdev.com';
                        //$arraynamecc =  'mis-admin';    

                        $mail->AddCC('miscastles@gmail.com','mis-admin');

                        //$mail->AddCC('doncruz@castech.asia','Donato Cruz Jr.');
                        //$mail->AddCC('gladycitra@castech.asia','Glady Citra');
                        //$mail->AddCC('learodriguez@castech.asia','Lea Rodriquez');
                        //$mail->AddCC('geraldlexmendoza@castech.asia','Gerald Lex Mendoza');
                        //$mail->AddCC('francisfelqely@castech.asia','Francis Fel Q. Ely');
                        //$mail->AddCC('ronico@castech.asia','Ronico Villamea');
                        //$mail->AddCC('stephenlouie@castech.asia','Stephen Louie Maramag');
                        //$mail->AddCC('lorenamatic@castech.asia','Lorena Matic');
                        //$mail->AddCC('louiemaramot@castech.asia','Louie Maramot');
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => $MaintenanceType,        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                    }
                    else if (strcmp($SearchBy,'POS Rental') == 0)
                    {
                        // Data
                        $Data = explode('^', $SearchValue);
                        $InvoiceNo = $Data[0];
                        $MerchantName = $Data[1];
                        $ContactPerson = $Data[2];
                        $Email = $Data[3];
                        
                        //echo "Data=".$Data."\n";
                        //echo "InvoiceNo=".$InvoiceNo."\n";
                        //echo "MerchantName=".$MerchantName."\n";
                        //echo "ContactPerson=".$ContactPerson."\n";
                        //echo "Email=".$Email."\n";
                        
                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "POS Rental Invoicing";
                        
                        $mail_subject = $InvoiceNo . " - " . $MerchantName;
                        
                        $exportpath = $UploadPath.$InvoiceNo.".pdf";
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$ContactPerson.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        $mailbody1 = $mailbody1. "<p>"."Please find attached a detailed"."</p>";
                        $mailbody1 = $mailbody1. "<p>"."copy of you invoice."."</p>";
    
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Thanks."."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p>"."POS Rental Invoicing Support Team"."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $Email;
                        $arraynameto =  $ContactPerson;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        $mail->addAttachment($exportpath);
                        
                        //$arrayemailcc = 'admin@ecodersoftdev.com';
                        //$arraynamecc =  'mis-admin';
                        
                        $mail->AddCC('miscastles@gmail.com','mis-admin');
                        
                        //$mail->AddCC('doncruz@castech.asia','Donato Cruz Jr.');
                        //$mail->AddCC('gladycitra@castech.asia','Glady Citra');
                        //$mail->AddCC('geraldlexmendoza@castech.asia','Gerald Lex Mendoza');
                        //$mail->AddCC('francisfelqely@castech.asia','Francis Fel Q. Ely');
                        //$mail->AddCC('ronico@castech.asia','Ronico Villamea');
                        //$mail->AddCC('stephenlouie@castech.asia','Stephen Louie Maramag');
                        //$mail->AddCC('lorenamatic@castech.asia','Lorena Matic');
                        //$mail->AddCC('louiemaramot@castech.asia','Louie Maramot');
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => $MaintenanceType,        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                    }
                    else if (strcmp($SearchBy,'Mobile eFSR') == 0)
                    {
                        // Data
                        $Data = explode('^', $SearchValue);
                        $FSRNo = $Data[0];
                        $ServiceNo = $Data[1];
                        $MerchantName = $Data[2];
                        $FEName = $Data[3];
                        $FEEmail = $Data[4];
                        $RepName = $Data[5];
                        $RepEmail = $Data[6];
                        $JobType = $Data[7];
                        $ActionMade = $Data[8];
                        $TID = $Data[9];
                        $MID = $Data[10];
                        $ClientName = $Data[11];
                        $Reason = $Data[12];
                        $Dispatcher = $Data[13];
                        $ServiceDate = $Data[14];

                        /*
                        echo "Data=".$Data."\n";
                        echo "FSRNo=".$FSRNo."\n";
                        echo "ServiceNo=".$ServiceNo."\n";
                        echo "MerchantName=".$MerchantName."\n";
                        echo "FEName=".$FEName."\n";
                        echo "FEEmail=".$FEEmail."\n";
                        echo "RepName=".$RepName."\n";
                        echo "RepEmail=".$RepEmail."\n";
                        */
                        
                        switch ($client)
                        {
                            case 'tbg':
                            $clientname = 'CBG-AB';
                            break;
                            case 'clg':
                            $clientname = 'CBG-MP';
                            break;
                            default:
                            $clientname = $client;
                            break;
                        }

                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eFSR-Castles Ph";
                        
                        //$mail_subject = "{ ".strtoupper($client)." }"." ".$ServiceNo." | ".$FSRNo." - ".$MerchantName." (".$JobType." | ".$ActionMade.")";
                        $mail_subject = "{ ".strtoupper($clientname)." }"." ".$ServiceNo." | ".$TID." - ".$MerchantName." (".$JobType." | ".$ActionMade.")";
                        
                        $path = $FSRPath.$client.'/';

                        //$attachments = [$path.$ServiceNo."_fsr.pdf", $path.$ServiceNo."_diag.pdf"];
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$RepName.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Service Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Bank</td><td style='padding: 8px; border: 1px solid #ccc;'>".strtoupper($clientname)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Date</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ServiceDate."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Job Type</td><td style='padding: 8px; border: 1px solid #ccc;'>".$JobType."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Result</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ActionMade."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service Reason</td><td style='padding: 8px; border: 1px solid #ccc;'>".$Reason."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Service No.</td><td style='padding: 8px; border: 1px solid #ccc;'>".$ServiceNo."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>FSR No.</td><td style='padding: 8px; border: 1px solid #ccc;'>".$FSRNo."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Merchant Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Name</td><td style='padding: 8px; border: 1px solid #ccc;'>".$MerchantName."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>TID</td><td style='padding: 8px; border: 1px solid #ccc;'>".$TID."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>MID</td><td style='padding: 8px; border: 1px solid #ccc;'>".$MID."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Representative</td><td style='padding: 8px; border: 1px solid #ccc;'>".$RepName."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Vendor Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Representative</td><td style='padding: 8px; border: 1px solid #ccc;'>".$FEName."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Dispatcher</td><td style='padding: 8px; border: 1px solid #ccc;'>".$Dispatcher."</td></tr>";

                        $mailbody1 .= "</table>";

                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 = $mailbody1. "<br><br><p>"."Please find attached a detailed copy of your field service report."."</p>";
                       
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";                       
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $RepEmail;
                        $arraynameto =  $RepName;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;

                        $logFile = dirname(__DIR__) . "/logs/mail_error.log";

                        // Attachments
                        $attachments = [
                            $path . $ServiceNo . "_fsr.pdf",
                            $path . $ServiceNo . "_diag.pdf"
                        ];

                        $validAttachments = [];
                        $allAttachmentsReady = true;

                        foreach ($attachments as $attachment) {
                            $maxTries = 60; // wait up to 5 seconds
                            while (!file_exists($attachment) && $maxTries > 0) {
                                sleep(1); // wait 1 second
                                $maxTries--;
                            }

                            if (file_exists($attachment) && is_readable($attachment)) {
                                $validAttachments[] = $attachment;
                            } else {                                
                                $funcListObj->log_msg(
                                    "File missing or unreadable after wait — Client: {$client}, ServiceNo: {$ServiceNo}, TID: {$TID}, File: {$attachment}",
                                    $logFile
                                );
                                
                                $allAttachmentsReady = false;
                            }
                        }

                        // Proceed only if all attachments are valid
                        if ($allAttachmentsReady && count($validAttachments) === count($attachments)) {

                            // Add attachments
                            foreach ($validAttachments as $file) {
                                if (!$mail->addAttachment($file)) {                                    
                                    $funcListObj->log_msg(
                                        "Failed to attach file — Client: {$client}, ServiceNo: {$ServiceNo}, TID: {$TID}, File: {$attachment}",
                                        $logFile
                                    );
                                    
                                }
                            }

                            // Cc's
                            $mail->AddCC($FEEmail, $FEName);
                            switch ($client) {
                                case 'mcc':
                                    $mail->AddCC('mis.efsr.mcc@castech.asia', 'MIS-MCC Support');
                                    break;
                                case 'msp':
                                    $mail->AddCC('mis.efsr.msp@castech.asia', 'MIS-MSP Support');
                                    break;
                                case 'bpi':
                                    $mail->AddCC('mis.efsr.bpi@castech.asia', 'MIS-BPI Support');
                                    break;
                            }

                            $mail->addBCC('tagok0911@gmail.com', 'Stephen I. Dumili');
                            $mail->addBCC('jomariyvesmostaza@gmail.com', 'Jomari Yves Mostaza');
                            $mail->addBCC('ljean.ong@gmail.com','Lea Jean Rodriguez-Ong');
                            $mail->addBCC('tsareports2026@gmail.com','Dianne Cecille H. Corpuz');

                            if ($mail->Send()) {
                                $message = EMAIL_SENT_SUCCESS_MSG;
                                $LastInsertID = 0;                                
                                $funcListObj->log_msg(
                                    "Email sent successfully — Client: {$client}, ServiceNo: {$ServiceNo}, TID: {$TID}",
                                    $logFile
                                );
                                
                            } else {
                                $message = EMAIL_SENT_FAILED_MSG;
                                $LastInsertID = 1;                                
                                $funcListObj->log_msg(
                                    "Mail send failed — Client: {$client}, ServiceNo: {$ServiceNo}, TID: {$TID}",
                                    $logFile
                                );
                                
                            }

                        } else {
                            // Do not send the email if incomplete attachments
                            $message = "Email not sent: missing or unreadable attachments.";
                            $LastInsertID = 0;                            
                            $funcListObj->log_msg(
                                "Email not sent due to incomplete attachments — Client: {$client}, ServiceNo: {$ServiceNo}, TID: {$TID}",
                                $logFile
                            );
                            
                        }

                        // Response
                        $post_item = array(                    
                            'LastTableName' => $MaintenanceType,        
                            'LastInsertID' => $LastInsertID
                        );
                        
                        array_push($res, $post_item);

                    }                    
                    else if (strcmp($SearchBy,'MSP Onboarding') == 0)
                    {
                        // Data
                        //$Data = explode('^', $SearchValue);
                        $mailto = "stephendumili@castech.asia";
                        $mailname = "Stephen I. Dumili";
                       
                        $jsonString = $SearchValue;
                        //$jsonString = str_replace('\\"', '"', $jsonString);
                        //$prettyJson = $funcListObj->beautifyJSONString($jsonString);
                        //echo "prettyJson=".$prettyJson."\n"; // Display the beautified JSON

                        //$tag = "key1";
                        //$value = $funcListObj->getJSONValueByTag($jsonString, $tag);
                        //echo "tag=".$tag."\n";
                        //echo "value=".$value."\n";

                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eMSP-Castles Ph";
                        
                        $MerchantName = $funcListObj->getJSONValueByTag($jsonString, TAG_MerchantName);
                        $ReferenceNo = $funcListObj->getJSONValueByTag($jsonString, TAG_ReferenceNo);

                        $mail_subject = $ReferenceNo." - ".$MerchantName."(MERCHANT ONBOARDING)";
                        
                        //$attachments = [$FSRPath.$ServiceNo."_fsr.pdf", $FSRPath.$ServiceNo."_diag.pdf"];
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$mailname.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";

                        //$mailbody1 = $mailbody1."<p><strong>"."[MSP Information]"."</strong></p>";
                        //$mailbody1 = $mailbody1."<p>".">Created Date: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedAt)."</p>";
                        //$mailbody1 = $mailbody1."<p>".">Created By: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedBy)."</p>";

                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>MSP Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Created Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Created By:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedBy)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Submit Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SubmitAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Reference No.:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ReferenceNo)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>MSE/Sales Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SubmitBy)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Status:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MSPStatusDesc)."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Merchant Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MerchantName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Address:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Address)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Region/Province:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Region)."/".$funcListObj->getJSONValueByTag($jsonString, TAG_Province)."</td></tr>";
                       
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Business Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Registered Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_RegisteredName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Trade Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TradeName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>TIN#:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TINNo)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Category Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Category)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Nature of Business Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoBType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Business Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BusType)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Contact Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Person:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactPerson)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Position Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactPosition)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Contact No.:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactNumber)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>General Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Acquirer:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_AcquirerType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Referral Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ReferralType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Scheme:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SchemeType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>No. of Years:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoOfYear)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>No. of POS Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoOfPOS)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Rental Amount:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_RentalAmt)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>MDR Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Credit:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRCreditType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Debit:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRDebitType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Installament:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRInstType)."</td></tr>";

                        $mailbody1 .= "</table>";
                       
                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 = $mailbody1. "<br><br><p>"."Please find attached a detailed copy of your field service report."."</p>";
                       
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $mailto;
                        $arraynameto =  $mailname;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        // attachment
                        //foreach ($attachments as $attachment) {
                        //    $mail->addAttachment($attachment);
                        //}
    
                        //$mail->AddCC($FEEmail,$FEName);
                        $mail->AddCC('tagok0911@gmail.com','Stephen I. Dumili');
                        //$mail->AddCC('jomariyvesmostaza@gmail.com','Jomari Yves Mostaza');
                        //$mail->AddCC('maelizaflores@castech.asia','Ma. Eliza Flores');                                     
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => "MSPMaster",                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => "MSPMaster",        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                        
                    }
                    else if (strcmp($SearchBy,'MSP Validation') == 0)
                    {
                        // Data
                        //$Data = explode('^', $SearchValue);
                        $mailto = "stephendumili@castech.asia";
                        $mailname = "Stephen I. Dumili";
                       
                        $jsonString = $SearchValue;
                        //$jsonString = str_replace('\\"', '"', $jsonString);
                        //$prettyJson = $funcListObj->beautifyJSONString($jsonString);
                        //echo "prettyJson=".$prettyJson."\n"; // Display the beautified JSON

                        //$tag = "key1";
                        //$value = $funcListObj->getJSONValueByTag($jsonString, $tag);
                        //echo "tag=".$tag."\n";
                        //echo "value=".$value."\n";

                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eMSP-Castles Ph";
                        
                        $MerchantName = $funcListObj->getJSONValueByTag($jsonString, TAG_MerchantName);
                        $ReferenceNo = $funcListObj->getJSONValueByTag($jsonString, TAG_ReferenceNo);

                        $mail_subject = $ReferenceNo." - ".$MerchantName."(MERCHANT VALIDATION)";
                        
                        //$attachments = [$FSRPath.$ServiceNo."_fsr.pdf", $FSRPath.$ServiceNo."_diag.pdf"];
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi ".$mailname.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";

                        //$mailbody1 = $mailbody1."<p><strong>"."[MSP Information]"."</strong></p>";
                        //$mailbody1 = $mailbody1."<p>".">Created Date: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedAt)."</p>";
                        //$mailbody1 = $mailbody1."<p>".">Created By: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedBy)."</p>";

                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>MSP Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Created Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Created By:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedBy)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Submit Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SubmitAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Reference No.:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ReferenceNo)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>MSE/Sales Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SubmitBy)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Status:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MSPStatusDesc)."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Merchant Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MerchantName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Address:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Address)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Region/Province:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Region)."/".$funcListObj->getJSONValueByTag($jsonString, TAG_Province)."</td></tr>";
                       
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Business Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Registered Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_RegisteredName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Trade Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TradeName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>TIN#:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TINNo)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Category Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Category)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Nature of Business Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoBType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Business Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BusType)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Contact Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Person:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactPerson)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Position Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactPosition)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Contact No.:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ContactNumber)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>General Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Acquirer:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_AcquirerType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Referral Type:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ReferralType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Scheme:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_SchemeType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>No. of Years:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoOfYear)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>No. of POS Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_NoOfPOS)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Rental Amount:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_RentalAmt)."</td></tr>";
                        
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>MDR Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Credit:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRCreditType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Debit:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRDebitType)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Installament:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_MDRInstType)."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Bank Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Account Name:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BankAcntName)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Account No.:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BankAcntNo)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Settlement Bank:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BankSettlement)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Referring Bank:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_BankReferring)."</td></tr>";

                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Result Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Created Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ResultCreatedAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Submit Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ResultSubmitAt)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Status:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ResultStatusDesc)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Remarks:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ResultRemarks)."</td></tr>";

                        $mailbody1 .= "</table>";
                       
                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 = $mailbody1. "<br><br><p>"."Please find attached a detailed copy of your field service report."."</p>";
                       
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $mailto;
                        $arraynameto =  $mailname;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        // attachment
                        //foreach ($attachments as $attachment) {
                        //    $mail->addAttachment($attachment);
                        //}
    
                        //$mail->AddCC($FEEmail,$FEName);
                        $mail->AddCC('tagok0911@gmail.com','Stephen I. Dumili');
                        //$mail->AddCC('jomariyvesmostaza@gmail.com','Jomari Yves Mostaza');
                        //$mail->AddCC('maelizaflores@castech.asia','Ma. Eliza Flores');                                     
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => "MSPMaster",                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => "MSPMaster",        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                        
                    }
                    else if (strcmp($SearchBy,'Daily Report') == 0)
                    {
                        $mail->SMTPDebug  = 1; // debugging: 1 = errors and messages, 2 = messages only
                        
                        // Data
                        //$Data = explode('^', $SearchValue);
                        $mailto = "stephendumili@castech.asia";
                        $mailname = "Stephen I. Dumili";
                       
                        $jsonString = $SearchValue;
                        //$jsonString = str_replace('\\"', '"', $jsonString);
                        //$prettyJson = $funcListObj->beautifyJSONString($jsonString);
                        //echo "prettyJson=".$prettyJson."\n"; // Display the beautified JSON

                        //$tag = "key1";
                        //$value = $funcListObj->getJSONValueByTag($jsonString, $tag);
                        //echo "tag=".$tag."\n";
                        //echo "value=".$value."\n";

                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eEMS-Castles Ph";
                       
                        $ClientName = $funcListObj->getJSONValueByTag($jsonString, TAG_ClientName);
                        $DateFrom = $funcListObj->getJSONValueByTag($jsonString, TAG_DateFrom);
                        $DateTo = $funcListObj->getJSONValueByTag($jsonString, TAG_DateTo);
                        $FormattedDate = $funcListObj->getJSONValueByTag($jsonString, TAG_FormattedDate);

                        $mail_subject = "{ ".strtoupper($client)." } Service Daily Report as of ".$FormattedDate;

                        $Report1 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report1);
                        $Report2 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report2);
                        $Report3 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report3);
                        $Report4 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report4);

                        $path = $ReportPath.$client.'/';

                        $attachments = [
                            $path . $Report1,
                            $path . $Report2,
                            $path . $Report3,
                            $path . $Report4
                        ];
                        
                        //Debugging...
                        //echo "<pre>";
                        //print_r($attachments);
                        //echo "</pre>";

                        foreach ($attachments as $attachment) {
                            $maxTries = 5; // wait up to 5 seconds
                            while (!file_exists($attachment) && $maxTries > 0) {
                                sleep(1); // wait 1 second
                                $maxTries--;
                            }
                        
                            if (file_exists($attachment) && is_readable($attachment)) {
                                if (!$mail->addAttachment($attachment)) {
                                    error_log("Failed to attach: " . $attachment);
                                }
                            } else {
                                error_log("File missing or unreadable after wait: " . $attachment);
                            }
                        }
                        
                        // Debugging
                        //echo "Report1=".$Report1."\n";
                        //echo "Report2=".$Report2."\n";
                        //echo "Report3=".$Report3."\n";
                        //echo "Report4=".$Report4."\n";
                        //echo "path=".$path."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hi All".","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        $mailbody1 = $mailbody1."Please see attach files."."\r\n";
                        
                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>Summary Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Installation & Reprogramming Report</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Count1)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Maintenance Report</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Count2)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>PullOut Report</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Count3)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Active POS</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_Count4)."</td></tr>";                       
                        $mailbody1 .= "</table>";

                        $mailbody1 = $mailbody1."\r\n";
                        
                        $mailbody1 = $mailbody1. "<br><br><p>"."Please find the attached detailed copy of your field service report."."</p>";
                       
                        $mailbody2 = "\r\r\n\n";
                        
                        $mailbody2 = $mailbody2."<p>"."If you have any concerns, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS related concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);

                        // production emails
                        /*                      
                        switch ($client)
                        {
                            case 'mcc':

                                // To's
                                $mail->AddAddress('marvin.bulan@metrobank.com.ph', 'Marvin Bulan');
                                $mail->AddAddress('mvdgallardo@metrobankcard.com', 'Vincent Gallardo');
                                $mail->AddAddress('terminalmanagement@metrobankcard.com', 'Terminal Management');
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                // CC's
                                $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');
                                $mail->AddCC('MelySSantiago@castech.asia', 'Mely S. Santiago');
                                $mail->AddCC('maryannbesirasampoton@gmail.com', 'Mary Ann Sampoton');

                            break;

                            case 'msp':

                                // To's                               
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');
                                 $mail->AddCC('MelySSantiago@castech.asia', 'Mely S. Santiago');
                                 $mail->AddCC('maryannbesirasampoton@gmail.com', 'Mary Ann Sampoton');
                                 $mail->AddCC('suarnidelossantos@castech.asia', 'Suarni De Los Santos');
                            break;

                            case 'bpi':

                                // To's
                                $mail->AddAddress('mapfigueroa@bpi.com.ph','Maria Alicia P. Figueroa');      
                                $mail->AddAddress('bjpbalagtas@bpi.com.ph','Brian James P. Balagtas');     
                                $mail->AddAddress('ajadiaz@bpi.com.ph','Angelo Joseph A. Diaz');   
                                $mail->AddAddress('lrnabaza@bpi.com.ph','Lexter R. Nabaza');            
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');
                                 $mail->AddCC('MelySSantiago@castech.asia', 'Mely S. Santiago');
                                 $mail->AddCC('maryannbesirasampoton@gmail.com', 'Mary Ann Sampoton');
                            break;
                            
                            default:
                            
                                // To's                               
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');
                                 $mail->AddCC('MelySSantiago@castech.asia', 'Mely S. Santiago');
                                 $mail->AddCC('maryannbesirasampoton@gmail.com', 'Mary Ann Sampoton');
                            
                            break;
                        }                        
                        */

                        // development emails
                        // To's
                        
                        $mail->AddAddress('stephendumili@castech.asia', 'Stephen I. Dumili');
                                
                        // CC's
                        $mail->AddCC('tagok0911@gmail.com', 'Stephen I. Dumili');
                        //$mail->AddCC('jomariyvesmostaza@gmail.com','Jomari Yves Mostaza');   
                        

                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        // attachment
                        foreach ($attachments as $attachment) {
                            $mail->addAttachment($attachment);
                        }
    
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;    
                            $LastInsertID = 0;                              
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;                            
                            $LastInsertID = 1;                                              
                        }

                        $post_item = array(         
                            'LastTableName' => "DailyReport",                   
                            'LastInsertID' => $LastInsertID
                        );

                        array_push($res, $post_item);
                        
                    }
                    else if (strcmp($SearchBy, 'Daily Report-Links') == 0) 
                    {
                        $mail->SMTPDebug  = 0; // 0 = off, 1 = errors+messages, 2 = messages only
                        
                        // Data
                        $mailto   = "stephendumili@castech.asia";
                        $mailname = "Stephen I. Dumili";

                        $jsonString = $SearchValue;

                        // Profile
                        $email_from = $mail->Username;
                        $name_from  = "eEMS-Castles Ph";

                        $ClientName    = $funcListObj->getJSONValueByTag($jsonString, TAG_ClientName);
                        $DateFrom      = $funcListObj->getJSONValueByTag($jsonString, TAG_DateFrom);
                        $DateTo        = $funcListObj->getJSONValueByTag($jsonString, TAG_DateTo);
                        $FormattedDate = $funcListObj->getJSONValueByTag($jsonString, TAG_FormattedDate);

                        $mail_subject = "{ " . strtoupper($ClientName) . " } Service Daily Report as of " . $FormattedDate;

                        $Report1 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report1);
                        $Report2 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report2);
                        $Report3 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report3);
                        $Report4 = $funcListObj->getJSONValueByTag($jsonString, TAG_Report4);

                        // -----------------------------------------------------------------
                        // Build attachment
                        // -----------------------------------------------------------------
                        $path = $ReportPath.$client.'/';

                        $attachments = [
                            $path . $Report1,
                            $path . $Report2,
                            $path . $Report3,
                            $path . $Report4
                        ];

                        foreach ($attachments as $attachment) {
                            $maxTries = 5; // wait up to 5 seconds
                            while (!file_exists($attachment) && $maxTries > 0) {
                                sleep(1); // wait 1 second
                                $maxTries--;
                            }
                        
                            if (file_exists($attachment) && is_readable($attachment)) {
                                if (!$mail->addAttachment($attachment)) {
                                    error_log("Failed to attach: " . $attachment);
                                }
                            } else {
                                error_log("File missing or unreadable after wait: " . $attachment);
                            }
                        }

                        // -----------------------------------------------------------------
                        // Build view URLs
                        // -----------------------------------------------------------------
                        $baseUrl = "https://citas.com.ph/miscastlestech/report/" . $client . "/";
                        $links = [
                            "Installation & Reprogramming Report" => $baseUrl . $Report1,
                            "Maintenance Report" => $baseUrl . $Report2,
                            "PullOut Report" => $baseUrl . $Report3,
                            "Active POS Report" => $baseUrl . $Report4
                        ];

                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailhead = "<head>
                                        <style>
                                            table { font-family: courier new, sans-serif; border-collapse: collapse; width: 100%; }
                                            th { border: 1px solid black; text-align: left; padding: 5px; background-color:#d9d9d9; color:black; }
                                            td { border: 1px solid black; text-align: left; padding: 5px; }
                                        </style>
                                    </head>";

                        $mailbody1 = "<p>Hi All,</p>";
                        $mailbody1 .= "<p>Please see below the summary information and download links for your reports. The reports are also attached to this email for your reference.</p>";

                        // Summary table
                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
                        $mailbody1 .= "<tr><th colspan='2'>Summary Information</th></tr>";
                        $mailbody1 .= "<tr><td>Installation & Reprogramming Report</td><td>" . $funcListObj->getJSONValueByTag($jsonString, TAG_Count1) . "</td></tr>";
                        $mailbody1 .= "<tr><td>Maintenance Report</td><td>" . $funcListObj->getJSONValueByTag($jsonString, TAG_Count2) . "</td></tr>";
                        $mailbody1 .= "<tr><td>PullOut Report</td><td>" . $funcListObj->getJSONValueByTag($jsonString, TAG_Count3) . "</td></tr>";
                        $mailbody1 .= "<tr><td>Active POS</td><td>" . $funcListObj->getJSONValueByTag($jsonString, TAG_Count4) . "</td></tr>";
                        $mailbody1 .= "</table>";

                        // Download links
                        $mailbody1 .= "<br><p><strong>Open / Download Reports::</strong></p><ul>";
                        foreach ($links as $label => $url) {
                            $mailbody1 .= "<li><a href='" . $url . "' target='_blank'>" . $label . "</a></li>";
                        }
                        $mailbody1 .= "</ul>";

                        $mailbody2 = "\r\n";
                        $mailbody2 .= "<p><em>*All items above are clickable report links.</em></p>";

                        $mailbody2 .= "<p>If you have any concerns, please don't hesitate to contact us.</p>";
                        $mailbody2 .= "<br><p>Regards,</p>";
                        $mailbody2 .= "<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 .= "<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 .= "<p>*This is an automated message and was sent from a notification-only email address.</p>";

                        $mail_body = $mailhead . $mailbody1 . $mailbody2;

                        // -------------------------------------------------------------------------------
                        // Send
                        // -------------------------------------------------------------------------------
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);

                        // ------------------------------------------------------------------------
                        // To's / Cc's production emails
                        // ------------------------------------------------------------------------  
                                                                          
                        switch ($client)
                        {
                            case 'mcc':

                                // To's
                                //$mail->AddAddress('marvin.bulan@metrobank.com.ph', 'Marvin Bulan');
                                //$mail->AddAddress('mvdgallardo@metrobankcard.com', 'Vincent Gallardo');
                                //$mail->AddAddress('terminalmanagement@metrobankcard.com', 'Terminal Management');
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                // CC's
                                $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');                                
                                $mail->AddCC('MaryAnnBSampoton@castech.asia', 'Mary Ann Sampoton');
                                $mail->AddCC('MarkBalines@castech.asia', 'Mark Balines');
                                $mail->AddCC('AllanKennethMatira@castech.asia', 'Allan Kenneth Matira');
                                $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');
                                $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');

                            break;

                            case 'msp':

                                // To's                               
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');
                                $mail->AddAddress('suarnidelossantos@castech.asia', 'Suarni De Los Santos');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');
                                $mail->AddAddress('MARKANTHONYMONG@castech.asia', 'Mark Anthony M. Ong');
                                $mail->AddAddress('ronico@castech.asia', 'Ronico Villamea');
                                $mail->AddAddress('KatreenJoyOAlvez@castech.asia', 'Katreen Joy O. Alvez');
                                $mail->AddAddress('GailMCredo@castech.asia', 'Gail M. Credo');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');                                 
                                 $mail->AddCC('MaryAnnBSampoton@castech.asia', 'Mary Ann Sampoton');
                                 $mail->AddCC('MarkBalines@castech.asia', 'Mark Balines');
                                 $mail->AddCC('AllanKennethMatira@castech.asia', 'Allan Kenneth Matira');
                                 $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');    
                                 $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                 $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');                             
                                
                            break;

                            case 'bpi':

                                // To's
                                $mail->AddAddress('mapfigueroa@bpi.com.ph','Maria Alicia P. Figueroa');      
                                $mail->AddAddress('bjpbalagtas@bpi.com.ph','Brian James P. Balagtas');     
                                $mail->AddAddress('ajadiaz@bpi.com.ph','Angelo Joseph A. Diaz');   
                                $mail->AddAddress('lrnabaza@bpi.com.ph','Lexter R. Nabaza');
                                $mail->AddAddress('macqsales@bpi.com.ph','macqsales');         
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');                                
                                 $mail->AddCC('MaryAnnBSampoton@castech.asia', 'Mary Ann Sampoton');
                                 $mail->AddCC('MarkBalines@castech.asia', 'Mark Balines');
                                 $mail->AddCC('AllanKennethMatira@castech.asia', 'Allan Kenneth Matira');
                                 $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');
                                 $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                 $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');
                                 
                            break;

                            case 'tbg':

                                // To's
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');
                                $mail->AddAddress('yvesmostaza@castech.asia', 'Yves Mostaza');
                                $mail->AddAddress('ELLONAHJANELNOGOY@castech.asia', 'Ellonah Jane Nogoy');
                                $mail->AddAddress('FrancisIIEspineli@castech.asia', 'Francis II Espineli');                                

                                // CC's
                                $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                $mail->AddCC('learodriguez@castech.asia','Lea Rodriguez');
                                $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');
                                $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');

                            break;

                            case 'clg':

                                // To's
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');
                                $mail->AddAddress('yvesmostaza@castech.asia', 'Yves Mostaza');
                                $mail->AddAddress('ELLONAHJANELNOGOY@castech.asia', 'Ellonah Jane Nogoy');
                                $mail->AddAddress('FrancisIIEspineli@castech.asia', 'Francis II Espineli');                                

                                // CC's
                                $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                $mail->AddCC('learodriguez@castech.asia','Lea Rodriguez');
                                $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');
                                $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');
                                
                            break;
                            
                            default:
                            
                                // To's                               
                                $mail->AddAddress('doncruz@castech.asia','Don Cruz');
                                $mail->AddAddress('louiemaramot@castech.asia', 'Louie Maramot');

                                 // CC's
                                 $mail->AddCC('stephendumili@castech.asia', 'Stephen I. Dumili');
                                 $mail->AddCC('mylenefalonzo@castech.asia', 'Mylene F. Alonzo');
                                 $mail->AddCC('vincentjairomoncada@castech.asia', 'Vincent Jairo Moncada');
                                 $mail->AddCC('ReggieCaldito@castech.asia', 'Reggie Caldito');
                                 $mail->AddCC('yvesmostaza@castech.asia', 'Yves Mostaza');
                                 $mail->AddCC('reyrendeguzman@castech.asia', 'Reyren De Guzman');
                                 $mail->AddCC('alzedricklamatao@castech.asia', 'Al Zedrick Lamatao');
                                 $mail->AddCC('jonharneltautis@castech.asia', 'Jonh Arnel Tautis');                                
                                 $mail->AddCC('MaryAnnBSampoton@castech.asia', 'Mary Ann Sampoton');
                                 $mail->AddCC('MarkBalines@castech.asia', 'Mark Balines');
                                 $mail->AddCC('AllanKennethMatira@castech.asia', 'Allan Kenneth Matira');
                                 $mail->AddCC('DianneCecilleH@castech.asia', 'Dianne Cecille H. Corpuz');
                                 $mail->AddCC('RaidenKFernando@castech.asia', 'Raiden K. Fernando');
                                 $mail->AddCC('CarlosDominicLCruz@castech.asia', 'Carlos Dominic L. Cruz');
                            
                            break;
                        }  
                        
                        // ------------------------------------------------------------------------
                        // To's / Cc's development emails
                        // ------------------------------------------------------------------------
                        
                        //$mail->AddAddress('stephendumili@castech.asia', 'Stephen I. Dumili');
                       
                        //$mail->AddCC('tagok0911@gmail.com', 'Stephen I. Dumili');
                        //$mail->AddCC('jomariyvesmostaza@gmail.com','Jomari Yves Mostaza');   
                        

                        // Optional: add BCCs if required
                        $mail->addBCC('tagok0911@gmail.com','Stephen I. Dumili'); 
                        $mail->addBCC('jomariyvesmostaza@gmail.com','Jomari Yves Mostaza');
                        $mail->addBCC('ljean.ong@gmail.com','Lea Jean Rodriguez-Ong');
                        $mail->addBCC('tsareports2026@gmail.com','Dianne Cecille H. Corpuz');

                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;
                        $mail->Body    = $mail_body;

                        // -----------------------------------------------
                        // attachment
                        // -----------------------------------------------
                        if (!empty($attachments)) {
                            foreach ($attachments as $attachment) {
                                $mail->addAttachment($attachment);
                            }
                        }
                        
                        $LastInsertID = -1; // default unknown

                        // Send email
                        if ($mail->Send()) {
                            $message = EMAIL_SENT_SUCCESS_MSG;
                            $LastInsertID = 0;
                        } else {
                            $message = EMAIL_SENT_FAILED_MSG . " - " . $mail->ErrorInfo;
                            $LastInsertID = 1;
                            error_log("Mailer Error: " . $mail->ErrorInfo);
                        }

                        $post_item = [
                            'LastTableName' => "DailyReport",
                            'LastInsertID'  => (int)$LastInsertID
                        ];

                        array_push($res, $post_item);
                    }   
                    else if (strcmp($SearchBy,'BDO ERM Billing') == 0)
                    {
                        // Data
                        //$Data = explode('^', $SearchValue);
                        $mailto = "stephendumili@castech.asia";
                        $mailname = "Stephen I. Dumili";
                       
                        $jsonString = $SearchValue;
                        //$jsonString = str_replace('\\"', '"', $jsonString);
                        //$prettyJson = $funcListObj->beautifyJSONString($jsonString);
                        //echo "prettyJson=".$prettyJson."\n"; // Display the beautified JSON

                        //$tag = "key1";
                        //$value = $funcListObj->getJSONValueByTag($jsonString, $tag);
                        //echo "tag=".$tag."\n";
                        //echo "value=".$value."\n";

                        // Profile
                        $email_from = $mail->Username;
                        $name_from = "eERM-Castles Ph";
                        
                        $DateRange = $funcListObj->getJSONValueByTag($jsonString, TAG_DateRange);
                        
                        $mail_subject = $DateRange."(BDO ERM BILLING)";
                        
                        //$attachments = [$FSRPath.$ServiceNo."_fsr.pdf", $FSRPath.$ServiceNo."_diag.pdf"];
                        //echo "exportpath=".$exportpath."\n";
                        
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                        $mailbody1 = "<p>"."Hello".","."</p>";
                        $mailbody1 = $mailbody1."\r\n";

                        //$mailbody1 = $mailbody1."<p><strong>"."[MSP Information]"."</strong></p>";
                        //$mailbody1 = $mailbody1."<p>".">Created Date: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedAt)."</p>";
                        //$mailbody1 = $mailbody1."<p>".">Created By: ".$funcListObj->getJSONValueByTag($jsonString, TAG_CreatedBy)."</p>";

                        $mailbody1 .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";                       
                        $mailbody1 .= "<tr><th colspan='2' style='background-color: #f2f2f2; color: black; padding: 10px; text-align: left;'>BDO-ERM Billing Information</th></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Date Range:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_DateRange)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Count:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TCount)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Amount:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TAmount)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Recurring:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_TRecurring)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Processed By:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ProcessedBy)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Date:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ProcessedDate)."</td></tr>";
                        $mailbody1 .= "<tr><td style='padding: 8px; border: 1px solid #ccc;'>Time:</td><td style='padding: 8px; border: 1px solid #ccc;'>".$funcListObj->getJSONValueByTag($jsonString, TAG_ProcessedTime)."</td></tr>";

                        $mailbody1 .= "</table>";
                       
                        $mailbody1 = $mailbody1."\r\n";
                       
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please don't hesitate to contact us."."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\r\r\n\n\n";
                        $mailbody2 = $mailbody2."<p>".""."</p>";
                        $mailbody2 = $mailbody2."\r\r\r\n";
                        $mailbody2 = $mailbody2."<br><p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p><strong><em>MIS Support Team</em></strong></p>";
                        $mailbody2 = $mailbody2."<p><strong><em>Castles Int'l Technology<br>And Services, Phils Inc.</em></strong></p>";
                        $mailbody2 = $mailbody2."\r\r\r\r\n";
                        
                        $mailbody2 = $mailbody2."*This is an automated message and was sent from a notification-only email address.";
                        $mailbody2 = $mailbody2."If you have any MIS concern, you may email or contact us.";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                        table {
                                          font-family: courier new, sans-serif;
                                          border-collapse: collapse;
                                          width: 100%;
                                        }
                                        
                                        th {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                          background-color:#d9d9d9;
                                          color:black;
                                        }
                                        
                                        td {
                                          border: 1px solid black;
                                          text-align: left;
                                          padding: 5px;
                                        }
                                        
                                        tr:nth-child(even) {
                                          background-color: ;
                                        }
                                    </style>
                                    </head>";
                        
                        $mail_body = $mailhead . $mailbody1 . $mailbody2;
                    
                        // -------------------------------------------------------------------------------
                        // Body
                        // -------------------------------------------------------------------------------
                    
                        // for clear last recipients
                        $mail->ClearAllRecipients();
                        $mail->SetFrom($email_from, $name_from);
                        
                        $arrayemailto = $mailto;
                        $arraynameto =  $mailname;
                        
                         $recipients_to = array(
                            $arrayemailto => $arraynameto
                        );
                        
                        foreach($recipients_to as $email_to => $name_to)
                        {
                           $mail->AddAddress($email_to, $name_to);
                        }
                        
                        $mail->isHTML(true);
                        $mail->Subject = $mail_subject;                    
                        $mail->Body = $mail_body;
                        
                        // attachment
                        //foreach ($attachments as $attachment) {
                        //    $mail->addAttachment($attachment);
                        //}
    
                        //$mail->AddCC($FEEmail,$FEName);
                        $mail->AddCC('tagok0911@gmail.com','Stephen I. Dumili');
                        $mail->AddCC('ljean.ong@gmail.com','Lea Jean Rodriguez-Ong');
                        
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => "ERMBilling",                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => "ERMBilling",        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }
                        
                    }
                    else
                    {
                        $TempData = explode('^', $SearchValue);

                        // SMTP Detail
                        $Temp = $TempData[0];
                        $Data = explode('|', $Temp);                    
                        $SMTPServer = $Data[0];
                        $SMTPPort = $Data[1];
                        $SMTPSupport = $Data[2];                    
                        $SMTPAuthUserName = $Data[3];
                        $SMTPAuthPassword = $Data[4];
                        $SMTPMailFrom = $Data[5];
                        $SMTPMailPath = $Data[6];
    
                        echo "--SMTP Details--"."\n";    
                        echo "SMTPServer=".$SMTPServer."\n";
                        echo "SMTPPort=".$SMTPPort."\n";
                        echo "SMTPSupport=".$SMTPSupport."\n";
                        echo "SMTPMailFrom=".$SMTPMailFrom."\n";
                        echo "SMTPAuthUserName=".$SMTPAuthUserName."\n";
                        echo "SMTPAuthPassword=".$SMTPAuthPassword."\n";
                        echo "SMTPMailPath=".$SMTPMailPath."\n";
    
                        $EmailCC1 = "tagok0911@yahoo.com.ph";
                        //$EmailCC2 = "learodriguez@castech.asia";
                        //$EmailCC3 = "tagok0911@yahoo.com.ph";
                        
                        +
                        // Email Detail                    
                        $Temp = $TempData[1];
                        $Data = explode('|', $Temp);                    
                        $NotifID = $Data[0];
                        $NotifDateTime = $Data[1];
                        $UserID = $Data[2];
                        $ServiceNo = $Data[3];
                        $ClientName = $Data[4];
                        $MerchantName = $Data[5];
                        $FEName = $Data[6];
                        $TID = $Data[7];
                        $MID = $Data[8];
                        $IRNo = $Data[9];
                        $RequestNo = $Data[10];
                        $Email = $Data[11];
                        $Mobile = $Data[12];
                        $TerminalSN = $Data[13];
                        $SIMSerialNo = $Data[14];
                        $DockSN = $Data[15];
                        $JobTypeDescription = $Data[16];
                        $ReportType = $Data[17];
                        $ReportTypeDescription = $Data[18];
                        $NotifType = $Data[19];
                        $NotifDescription = $Data[20];
    
                        echo "--Email Details--"."\n";    
                        echo "NotifID=".$NotifID."\n";
                        echo "NotifDateTime=".$NotifDateTime."\n";
                        echo "ClientName=".$ClientName."\n";
                        echo "MerchantName=".$MerchantName."\n";
                        echo "Email=".$Email."\n";
                        echo "Mobile=".$Mobile."\n";
                        echo "IRNo=".$IRNo."\n";
                        echo "RequestNo=".$RequestNo."\n";
                        echo "JobTypeDescription=".$JobTypeDescription."\n";
                        echo "NotifDescription=".$NotifDescription."\n";
    
                        $mail = new PHPMailer\PHPMailer\PHPMailer();                    
                        $emailsubject = "MIS Castles Notification(FSR) " . $RequestNo;
    
                        $mailbody1 = "<p>"."Dear ".$FEName.","."</p>";
                        $mailbody1 = $mailbody1."\r\n";
                        $mailbody1 = $mailbody1. "<p>"."This is to notify that you have a service to merchant."."</p>";
                        $mailbody1 = $mailbody1. "<p>"."Please see the details below for your reference."."</p>";
    
                        $mailbody2 = "\r\r\n\n";
                        $mailbody2 = $mailbody2."<p>"."If you have any further question, please do not hesitate to contact us"."</p>";                    
                        $mailbody2 = $mailbody2."\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Thanks."."</p>";
                        $mailbody2 = $mailbody2."\r\r\n";
                        $mailbody2 = $mailbody2."<p>"."Regards,"."</p>";
                        $mailbody2 = $mailbody2."<p>"."MIS Castles Support Team"."</p>";
                        $mailbody2 = $mailbody2."\r\r\n";
    
                        // Create Head
                        $mailhead = "<head>
                                    <style>
                                    table, th, td {
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    }
                                    th, td {
                                    padding: 5px;
                                    }
                                    th {
                                    text-align: left;
                                    }
                                    </style>
                                    </head>";
    
                        $mailtableheader = "<p><h4>INSTALLATION/SERVICE REQUEST DETAILS</h4></p>";
                        $mailwidth = "width:80%";                                
                        // Create Table
                        $emailtable = "<table style=" . "\"" . $mailwidth . "\"" . ">";
                        
                        $emailtable = $emailtable."<td>"."Job Type"."</td>"."<td>".$JobTypeDescription."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."IR No."."</td>"."<td>".$IRNo."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."Request No."."</td>"."<td>".$RequestNo."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."Client Name"."</td>"."<td>".$ClientName."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."Merchant Name"."</td>"."<td>".$MerchantName."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";            
                        $emailtable = $emailtable."<td>"."MID"."</td>"."<td>".$MID."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."TID"."</td>"."<td>".$TID."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."Terminal SN"."</td>"."<td>".$TerminalSN."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."SIM SN"."</td>"."<td>".$SIMSerialNo."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."<tr>";
                        $emailtable = $emailtable."<td>"."Dock SN"."</td>"."<td>".$DockSN."</td>";
                        $emailtable = $emailtable."</tr>";
                        $emailtable = $emailtable."</table>";     
                        
                        $mailbody = $mailhead . $mailbody1 . $mailtableheader . $emailtable . $mailbody2;
                                            
                        //Send mail using gmail                                        
                        $mail->IsSMTP(); // telling the class to use SMTP
                        //$mail->SMTPDebug  = 1; // debugging: 1 = errors and messages, 2 = messages only
                        $mail->Host = $SMTPServer; // sets GMAIL as the SMTP server
                        $mail->SMTPAuth = true; // enable SMTP authentication
                        $mail->Username = $SMTPAuthUserName; // GMAIL username
                        $mail->Password = $SMTPAuthPassword; // GMAIL password
                        $mail->SMTPSecure = $SMTPSupport; // sets the prefix to the server                    
                        $mail->Port = $SMTPPort; // set the SMTP port for the GMAIL server
                        
                        //Typical mail data
                        $email_to = $Email;
                        $name_to = $FEName;
                        $email_from = $SMTPMailFrom;
                        $name_from = "MIS Castles Service Notification";
                        //$exportpath = "C:\\CASTLESTECH_MIS\\EXPORT\\" . $RequestNo . ".pdf";
                        //echo "exportpath=". $exportpath ."\n";
                        
                        echo "email_to=".$email_to."\n";
                        echo "name_to=".$name_to."\n";
                        echo "email_from=".$email_from."\n";
                        echo "name_from=".$name_from."\n";
                        echo "emailsubject=".$emailsubject."\n";
                        //echo "mailbody=".$mailbody."\n";
                        echo "EmailCC1=".$EmailCC1."\n";
                        
                        $mail->SetFrom($email_from, $name_from);
                        $mail->AddAddress($email_to, $name_to);                    
                        //$mail->addAttachment($exportpath);                    
                        $mail->isHTML(true);
                        $mail->Subject = $emailsubject;                    
                        $mail->Body = $mailbody;
                        $mail->AddCC($EmailCC1);                    
    
                        if ($mail->Send())
                        {
                            $message = EMAIL_SENT_SUCCESS_MSG;
    
                            $LastInsertID = 0;
    
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = EMAIL_SENT_FAILED_MSG;
                            
                            $LastInsertID = 1;
    
                            $post_item = array(                    
                                'LastTableName' => $MaintenanceType,        
                                'LastInsertID' => $LastInsertID
                            );
    
                            array_push($res, $post_item);                        
                        }    
                    }
                    
                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $res);
                    
                break;
                case 'SMSNotification':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    //echo "--SMSNotification--"."\n";
                    //echo "StatementType=".$StatementType."\n";   
                    //echo "MaintenanceType=".$MaintenanceType."\n";
                    //echo "SearchBy=".$SearchBy."\n";
                    //echo "SearchValue=".$SearchValue."\n";

                    $TempData = explode('^', $SearchValue);

                    // SMS Detail
                    $Temp = $TempData[0];
                    $Data = explode('|', $Temp);                    
                    $SMSPort = "COM".$Data[0];
                    $SMSBaudrate = $Data[1];
                    $SMSCarrier = $Data[2];                    
                    
                    //echo "--SMS Details--"."\n";    
                    //echo "SMSPort=".$SMSPort."\n";
                    //echo "SMSBaudrate=".$SMSBaudrate."\n";
                    //echo "SMSCarrier=".$SMSCarrier."\n";  
                    
                    // Email Detail                    
                    $Temp = $TempData[1];
                    $Data = explode('|', $Temp);                    
                    $NotifID = $Data[0];
                    $NotifDateTime = $Data[1];
                    $UserID = $Data[2];
                    $ServiceNo = $Data[3];
                    $ClientName = $Data[4];
                    $MerchantName = $Data[5];
                    $FEName = $Data[6];
                    $TID = $Data[7];
                    $MID = $Data[8];
                    $IRNo = $Data[9];
                    $RequestNo = $Data[10];
                    $Email = $Data[11];
                    $Mobile = $Data[12];
                    $TerminalSN = $Data[13];
                    $SIMSerialNo = $Data[14];
                    $DockSN = $Data[15];
                    $JobTypeDescription = $Data[16];
                    $ReportType = $Data[17];
                    $ReportTypeDescription = $Data[18];
                    $NotifType = $Data[19];
                    $NotifDescription = $Data[20];

                    //echo "--SMS Details--"."\n";    
                    //echo "NotifID=".$NotifID."\n";
                    //echo "NotifDateTime=".$NotifDateTime."\n";
                    //echo "ClientName=".$ClientName."\n";
                    //echo "MerchantName=".$MerchantName."\n";                    
                    //echo "Mobile=".$Mobile."\n";
                    //echo "IRNo=".$IRNo."\n";
                    //echo "RequestNo=".$RequestNo."\n";
                    //echo "JobTypeDescription=".$JobTypeDescription."\n";
                    //echo "NotifDescription=".$NotifDescription."\n";

                    $SMSMessage = "Dear ".$FEName."\n";
                    $SMSMessage = $SMSMessage."Job Type: ".$JobTypeDescription."\n";
                    //$SMSMessage = $SMSMessage."IR No: ".$IRNo."\n";
                    $SMSMessage = $SMSMessage."Request No: ".$RequestNo."\n";
                    //$SMSMessage = $SMSMessage."Client Name: ".$ClientName."\n";
                    $SMSMessage = $SMSMessage."Merchant Name: ".$MerchantName."\n";
                    $SMSMessage = $SMSMessage."TID: ".$TID."\n";
                    $SMSMessage = $SMSMessage."MID: ".$MID."\n";
                    //$SMSMessage = $SMSMessage."Terminal SN: ".$TerminalSN."\n";

                    //echo "Len=".strlen($SMSMessage).","."SMSMessage=".$SMSMessage."\n";
                    
                    //echo "SMSMessage=".$SMSMessage."\n";

                    $serial = new PhpSerial;
                    $isSet = $serial->deviceSet($SMSPort);
                    $isOpen = $serial->deviceOpen('w+');

                    if ($isOpen > 0)
                    {
                        stream_set_timeout($serial->_dHandle, 10);
                        $isBaud = $serial->confBaudRate($SMSBaudrate);
                        if ($isBaud > 0)
                        {
                            $serial->sendMessage("AT\r",1);
                            $serial->sendMessage("AT+CMGF=1\r",1);    
                            $serial->sendMessage("AT+CMGS=\"" . "+" . $Mobile . "\"\r\n",2);        
                            $serial->sendMessage($SMSMessage . "\x1A",2);    
                            $isClose = $serial->deviceClose();                    
        
                            $message = SMS_SENT_SUCCESS_MSG;
                            $LastInsertID = 0;
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
                            array_push($res, $post_item);
                        }
                        else
                        {
                            $message = SMS_BAUDRATE_FAILED_MSG;
                            $LastInsertID = 1;
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
                            array_push($res, $post_item);
                        }                        
                    }
                    else
                    {
                        $message = SMS_OPEN_FAILED_MSG;
                            $LastInsertID = 1;
                            $post_item = array(         
                                'LastTableName' => $MaintenanceType,                   
                                'LastInsertID' => $LastInsertID
                            );
                            array_push($res, $post_item);
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $res);

                break;                  
                case 'ImportDTRDetail':
                    //echo "--ImportDTRDetail--"."\n";
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value
                    
                    $FileName = $UploadPath.$SearchValue;
                    //echo "FileName=".$FileName."\n";

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $ImportType = 'DTR Import Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File (Saves to tbldtrdetailtemp)

                        //$ImportType = 'DTR Import Detail Repo';
                        //$spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File (Saves to tbldtrdetailrepo)
                        
                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'DTR Import Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'DTR Import Detail CSV File');
                    }
                break;                
                case 'ProcessTimeSheet':
                        $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                        $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                        $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                        // Set Properties
                        $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                        $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                        $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                        $spCollectionListObj->spProcessTimeSheet("'Process'", $SearchBy, $SearchValue); // Process

                        $message = PROCESS_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Process TimeSheet');
                break;                
                case 'GenerateTerminalSummary':
                        $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                        $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                        $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                        // Set Properties
                        $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                        $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                        $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                        $spCollectionListObj->spGenerateTerminalSummary("'Generate'", $SearchBy, $SearchValue); // Process

                        $message = PROCESS_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Process Terminal Summary');
                break;               
                case 'GenerateSIMSummary':
                        $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                        $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                        $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                        // Set Properties
                        $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                        $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                        $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                        $spCollectionListObj->spGenerateSIMSummary("'Generate'", $SearchBy, $SearchValue); // Process

                        $message = PROCESS_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Process SIM Summary');
                break;                
                case 'GenerateInstallationSummary':
                        $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                        $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                        $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                        // Set Properties
                        $StatementType =  $spCollectionListObj->setStatementType($funcListObj->AddQuote($StatementType));
                        $SearchBy = $spCollectionListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                        $SearchValue = $spCollectionListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                        $spCollectionListObj->spGenerateInstallationSummary("'Generate'", $SearchBy, $SearchValue); // Process

                        $message = PROCESS_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Process Installation Request Summary');
                break;
                case 'ImportStockDetail':
                    //echo '--ImportStockDetail--';
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value

                    $ImportType ='Import Stock Detail';
                    $FileName = $UploadPath.$SearchValue;

                    if ($funcListObj->CheckFileExist($FileName) == true)
                    {
                        $spCollectionListObj->spImportCSVFile($ImportType, $FileName); // Import CSV File
                       
                        //$spCollectionListObj->spCheckDuplicate($ImportType); // Delete Duplicate

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Stock Detail CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Stock Detail CSV File');
                    }

                break;
                case 'ImportERMSettlementReport':
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true); // Validate parameter value
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false); // Validate parameter value
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false); // Validate parameter value
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false); // Validate parameter value
                    
                    $ImportType = 'ERM Settlement Report';
                    $filename = $SearchValue;
                    $path = $UploadERMPath.$client;
                    $file = $path."/".$filename;
                    

                    if ($funcListObj->CheckFileExist($file) == true)
                    {
                        //$ImportType = 'ERM Import Detail';
                        $spCollectionListObj->spImportCSVFile($ImportType, $file); // Import CSV File (Saves to tblermdetailtemp)

                        // OutPut to JSON Format
                        $message = IMPORT_SUCCESS_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'ERM Import Settlement Report CSV File');
                    }
                    else
                    {
                        // OutPut to JSON Format
                        $message = FILE_NOT_FOUND_MSG;
                        $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'ERM Import Settlement Report CSV File');
                    }
                break;               
            }
        break;
        case 'DELETE':

            switch ($spListObj->Action)
            {
                case 'DeleteCollectionDetail':
                    //echo '--DeleteCollectionDetail--';
                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, false);
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, false);
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, false);

                    $StatementType = $funcListObj->AddQuote($StatementType);
                    $SearchBy = $funcListObj->AddQuote($SearchBy);
                    $SearchValue = $funcListObj->AddQuote($SearchValue);
                    $MaintenanceType = $funcListObj->AddQuote($MaintenanceType);

                    //echo 'StatementType='.$StatementType . "\n";
                    //echo 'SearchBy='.$SearchBy . "\n";
                    //echo 'SearchValue='.$SearchValue . "\n";
                    //echo 'MaintenanceType='.$MaintenanceType . "\n";

                    if (!$spCollectionListObj->spDeleteCollectionDetail($StatementType, $SearchBy, $SearchValue, $MaintenanceType))
                    {
                        $message = DELETE_FAILED_MSG;
                    }
                    else
                    {
                        $message = DELETE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $MaintenanceType.' Table');
                break;
            }

        break;
        case 'PUT':

            //echo '--PUT METHOD--';
            //echo 'Action='.$spListObj->Action."\n";

            $num = 1;
            switch ($spListObj->Action)
            {                
                case 'UpdateCollectionDetail':
                    //echo '--UpdateCollectionDetail--';
                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, true);
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, true);

                    //echo 'StatementType='.$StatementType;
                    //echo 'SearchBy='.$SearchBy;
                    //echo 'SearchValue='.$SearchValue;

                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spInsertUpdateListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spInsertUpdateListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                    if (!$spInsertUpdateListObj->spUpdateCollectionDetail())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $SearchBy.' Table');
                break;
                case 'UpdateBulkCollectionDetail':
                    //echo '--UpdateBulkCollectionDetail--';
                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, true);
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, true);

                    //echo 'StatementType='.$StatementType;
                    //echo 'SearchBy='.$SearchBy;
                    //echo 'SearchValue='.$SearchValue;

                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spInsertUpdateListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spInsertUpdateListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                    if (!$spInsertUpdateListObj->spUpdateBulkCollectionDetail())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, $SearchBy.' Table');
                break;
                case 'UpdateEquipment':
                    // Check Parameter
                    $EquipmetID = $funcListObj->isValidContentParameter('p_EquipmentID', (int)$data->p_EquipmetID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    $spInsertUpdateListObj->setEquipmentID($EquipmentID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spEquipmentInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Equipment Table');
                break;
                case 'UpdateCity':
                    // Check Parameter
                    $CityID = $funcListObj->isValidContentParameter('p_CityID', (int)$data->p_CityID, INTEGER, true);
                    $City = $funcListObj->isValidContentParameter('p_City', $data->p_City, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setCityID($CityID);
                    $spInsertUpdateListObj->setCity($funcListObj->AddQuote($City));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spCityInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'City Table');
                break;
                case 'UpdateClient':
                    // Check Parameter
                    $ClientID = $funcListObj->isValidContentParameter('p_ClientID', (int)$data->p_ClientID, INTEGER, true);
                    $Name = $funcListObj->isValidContentParameter('p_Name', $data->p_Name, STRING, true);
                    $Address = $funcListObj->isValidContentParameter('p_Address', $data->p_Address, STRING, true);
                    $CityID = $funcListObj->isValidContentParameter('p_CityID', (int)$data->p_CityID, INTEGER, true);
                    $City = $funcListObj->isValidContentParameter('p_City', $data->p_City, STRING, true);
                    $ContactPerson = $funcListObj->isValidContentParameter('p_ContactPerson', $data->p_ContactPerson, STRING, true);
                    $ContactNo = $funcListObj->isValidContentParameter('p_ContactNo', $data->p_ContactNo, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setClientID($ClientID);
                    $spInsertUpdateListObj->setName($funcListObj->AddQuote($Name));
                    $spInsertUpdateListObj->setAddress($funcListObj->AddQuote($Address));
                    $spInsertUpdateListObj->setCityID($CityID);
                    $spInsertUpdateListObj->setCity($funcListObj->AddQuote($City));
                    $spInsertUpdateListObj->setContactPerson($funcListObj->AddQuote($ContactPerson));
                    $spInsertUpdateListObj->setContactNo($funcListObj->AddQuote($ContactNo));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spClientInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Client Table');
                break;
                case 'UpdateFE':
                    // Check Parameter
                    $FEID = $funcListObj->isValidContentParameter('p_FEID', (int)$data->p_FEID, INTEGER, true);
                    $Name = $funcListObj->isValidContentParameter('p_Name', $data->p_Name, STRING, true);
                    $Address = $funcListObj->isValidContentParameter('p_Address', $data->p_Address, STRING, true);
                    $ContactNo = $funcListObj->isValidContentParameter('p_ContactNo', $data->p_ContactNo, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setFEID($FEID);
                    $spInsertUpdateListObj->setName($funcListObj->AddQuote($Name));
                    $spInsertUpdateListObj->setAddress($funcListObj->AddQuote($Address));
                    $spInsertUpdateListObj->setContactNo($funcListObj->AddQuote($ContactNo));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spFEInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'FE Table');
                break;
                case 'UpdateMasterFile':
                    // Check Parameter
                    $ProductID = $funcListObj->isValidContentParameter('p_ProductID', (int)$data->p_ProductID, INTEGER, true);
                    $TypeID = $funcListObj->isValidContentParameter('p_TypeID', (int)$data->p_TypeID, INTEGER, true);
                    $ModelID = $funcListObj->isValidContentParameter('p_ModelID', (int)$data->p_ModelID, INTEGER, true);
                    $UoMID = $funcListObj->isValidContentParameter('p_UoMID', (int)$data->p_UoMID, INTEGER, true);
                    $TerminalStatusID = $funcListObj->isValidContentParameter('p_TerminalStatusID', (int)$data->p_TerminalStatusID, INTEGER, true);
                    $OnHand = $funcListObj->isValidContentParameter('p_OnHand', (int)$data->p_OnHand, INTEGER, true);
                    $TypeDescription = $funcListObj->isValidContentParameter('p_TypeDescription', $data->p_TypeDescription, STRING, true);
                    $ModelDescription = $funcListObj->isValidContentParameter('p_ModelDescription', $data->p_ModelDescription, STRING, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $UoMDescription = $funcListObj->isValidContentParameter('p_UoMDescription', $data->p_UoMDescription, STRING, true);
                    $SerialNo = $funcListObj->isValidContentParameter('p_SerialNo', $data->p_SerialNo, STRING, true);
                    $Barcode = $funcListObj->isValidContentParameter('p_Barcode', $data->p_Barcode, STRING, true);
                    $StatusDescription = $funcListObj->isValidContentParameter('p_StatusDescription', $data->p_StatusDescription, STRING, true);
                    $DateTimeModified = $funcListObj->isValidContentParameter('p_DateTimeModified', $data->p_DateTimeModified, STRING, true);
                    $ModifiedBy = $funcListObj->isValidContentParameter('p_ModifiedBy', $data->p_ModifiedBy, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setProductID($ProductID);
                    $spInsertUpdateListObj->setTypeID($TypeID);
                    $spInsertUpdateListObj->setTypeDescription($funcListObj->AddQuote($TypeDescription));
                    $spInsertUpdateListObj->setModelID($ModelID);
                    $spInsertUpdateListObj->setModelDescription($funcListObj->AddQuote($ModelDescription));
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setUoMID($UoMID);
                    $spInsertUpdateListObj->setUoMDescription($funcListObj->AddQuote($UoMDescription));
                    $spInsertUpdateListObj->setSerialNo($funcListObj->AddQuote($SerialNo));
                    $spInsertUpdateListObj->setBarcode($funcListObj->AddQuote($Barcode));
                    $spInsertUpdateListObj->setOnHand($OnHand);
                    $spInsertUpdateListObj->setStatusID($StatusID);
                    $spInsertUpdateListObj->setStatusDescription($funcListObj->AddQuote($StatusDescription));
                    $spInsertUpdateListObj->setDateTimeModified($funcListObj->AddQuote($DateTimeModified));
                    $spInsertUpdateListObj->setModifiedBy($funcListObj->AddQuote($ModifiedBy));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spMasterFileInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Master File Table');
                break;
                case 'UpdateMerchant':
                    $MerchantID = $funcListObj->isValidContentParameter('p_MerchantID', (int)$data->p_MerchantID, INTEGER, true);
                    $Name = $funcListObj->isValidContentParameter('p_Name', $data->p_Name, STRING, true);
                    $Address = $funcListObj->isValidContentParameter('p_Address', $data->p_Address, STRING, true);
                    $CityID = $funcListObj->isValidContentParameter('CityID', (int)$data->p_CityID, INTEGER, true);
                    $City = $funcListObj->isValidContentParameter('p_City', $data->p_City, STRING, true);
                    $ProvinceID = $funcListObj->isValidContentParameter('p_ProvinceID', (int)$data->p_ProvinceID, INTEGER, true);
                    $ProvinceName = $funcListObj->isValidContentParameter('p_ProvinceName', $data->p_ProvinceName, STRING, true);
                    $ContactPerson = $funcListObj->isValidContentParameter('p_ContactPerson', $data->p_ContactPerson, STRING, true);
                    $ContactNo = $funcListObj->isValidContentParameter('p_ContactNo', $data->p_ContactNo, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setMerchantID($MerchantID);
                    $spInsertUpdateListObj->setName($funcListObj->AddQuote($Name));
                    $spInsertUpdateListObj->setAddress($funcListObj->AddQuote($Address));
                    $spInsertUpdateListObj->setCityID($CityID);
                    $spInsertUpdateListObj->setCity($funcListObj->AddQuote($City));
                    $spInsertUpdateListObj->setProvinceID($ProvinceID);
                    $spInsertUpdateListObj->setProvinceName($funcListObj->AddQuote($ProvinceName));
                    $spInsertUpdateListObj->setContactNo($funcListObj->AddQuote($ContactPerson));
                    $spInsertUpdateListObj->setContactPerson($funcListObj->AddQuote($ContactNo));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spMerchantInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Merchant Table');
                break;
                case 'UpdateProvince':
                    // Check Parameter
                    $ProvinceID = $funcListObj->isValidContentParameter('p_ProvinceID', (int)$data->p_ProvinceID, INTEGER, true);
                    $Name = $funcListObj->isValidContentParameter('p_Name', $data->p_Name, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setProvinceID($ProvinceID);
                    $spInsertUpdateListObj->setName($funcListObj->AddQuote($Name));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spProvinceInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Province Table');
                break;
                case 'UpdateReason':
                    // Check Parameter
                    $ReasonID = $funcListObj->isValidContentParameter('p_ReasonID', (int)$data->p_ReasonID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setReasonID($ReasonID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spReasonInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Reason Table');
                break;
                case 'UpdateServiceType':
                    // Check Parameter
                    $ServiceTypeID = $funcListObj->isValidContentParameter('p_ServiceTypeID', (int)$data->p_ServiceTypeID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $Code = $funcListObj->isValidContentParameter('p_Code', $data->p_Code, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setServiceTypeID($ServiceTypeID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setCode($funcListObj->AddQuote($Code));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spServiceTypeInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'ServiceType Table');
                break;
                case 'UpdateStatus':
                    // Check Parameter
                    $StatusID = $funcListObj->isValidContentParameter('p_StatusID', (int)$data->p_StatusID, INTEGER, true);
                    $StatusDescription = $funcListObj->isValidContentParameter('p_StatusDescription', $data->p_StatusDescription, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $MaintenanceType = $funcListObj->isValidContentParameter('p_MaintenanceType', $data->p_MaintenanceType, STRING, true);
                    $SearchBy = $funcListObj->isValidContentParameter('p_SearchBy', $data->p_SearchBy, STRING, true);
                    $SearchValue = $funcListObj->isValidContentParameter('p_SearchValue', $data->p_SearchValue, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setStatusID($StatusID);
                    $spInsertUpdateListObj->setStatusDescription($funcListObj->AddQuote($StatusDescription));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spInsertUpdateListObj->setMaintenanceType($funcListObj->AddQuote($MaintenanceType));
                    $spInsertUpdateListObj->setSearchBy($funcListObj->AddQuote($SearchBy));
                    $spInsertUpdateListObj->setSearchValue($funcListObj->AddQuote($SearchValue));

                    if (!$spInsertUpdateListObj->spUpdateStatus())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'MaintenanceType: ' . $MaintenanceType . '|SearchBy: ' . $SearchBy . '|SearchValue: ' . $SearchValue);
                break;
                case 'UpdateTerminalType':
                    // Check Parameter
                    $TypeID = $funcListObj->isValidContentParameter('p_TypeID', (int)$data->p_TypeID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setTypeID($TypeID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spTerminalTypeInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Type Table');
                break;
                case 'UpdateTerminalModel':
                    // Check Parameter
                    $ModelID = $funcListObj->isValidContentParameter('p_ModelID', (int)$data->p_ModelID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setModelID($ModelID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spTerminalModelInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Model Table');
                break;
                case 'UpdateTerminalBrand':
                    // Check Parameter
                    $BrandID = $funcListObj->isValidContentParameter('p_BrandID', (int)$data->p_BrandID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setBrandID($BrandID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spTerminalBrandInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Brand Table');
                break;
                case "UpdateTerminalStatus":
                    //echo '--UpdateTerminalStatus--';
                    // Check Parameter
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);
                    $TerminalStatusID = $funcListObj->isValidContentParameter('p_TerminalStatusID', (int)$data->p_TerminalStatusID, INTEGER, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);

                    //echo 'StatementType='.$StatementType."\n";
                    //echo 'TerminalStatusID='.$TerminalStatusID."\n";
                    //echo 'Description='.$Description."\n";

                    // Set Properties
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));
                    $spInsertUpdateListObj->setTerminalStatusID($TerminalStatusID);
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));

                    if (!$spInsertUpdateListObj->spTerminalStatusInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Terminal Status Table');
                case 'UpdateUoM':
                    // Check Parameter
                    $UoMID = $funcListObj->isValidContentParameter('p_UoMID', (int)$data->p_UoMID, INTEGER, true);
                    $Code = $funcListObj->isValidContentParameter('p_Code', $data->p_Code, STRING, true);
                    $Description = $funcListObj->isValidContentParameter('p_Description', $data->p_Description, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setUoMID($UoMID);
                    $spInsertUpdateListObj->setCode($funcListObj->AddQuote($Code));
                    $spInsertUpdateListObj->setDescription($funcListObj->AddQuote($Description));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spUoMInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'UoM Table');
                break;
                case 'UpdateUser':
                    // Check Parameter
                    $UserID = $funcListObj->isValidContentParameter('p_UserID', (int)$data->p_UserID, INTEGER, true);
                    $UserName = $funcListObj->isValidContentParameter('p_UserName', $data->p_UserName, STRING, true);
                    $Password = $funcListObj->isValidContentParameter('p_Password', $data->p_Password, STRING, true);
                    $FullName = $funcListObj->isValidContentParameter('p_FullName', $data->p_FullName, STRING, true);
                    $UserType = $funcListObj->isValidContentParameter('p_UserType', $data->p_UserType, STRING, true);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, true);

                    // Set Properties
                    $spInsertUpdateListObj->setUserID($UserID);
                    $spInsertUpdateListObj->setUserName($funcListObj->AddQuote($UserName));
                    $spInsertUpdateListObj->setPassword($funcListObj->AddQuote($Password));
                    $spInsertUpdateListObj->setFullName($funcListObj->AddQuote($FullName));
                    $spInsertUpdateListObj->setUserType($funcListObj->AddQuote($UserType));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spUoMInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'User Table');
                break;
                case 'UpdateParticular':
                    // Check Parameter
                    $ParticularID = $funcListObj->isValidContentParameter('p_ParticularID', (int)$data->p_ParticularID, INTEGER, true);
                    $ProvinceID = $funcListObj->isValidContentParameter('p_ProvinceID', (int)$data->p_ProvinceID, INTEGER, true);
                    $CityID = $funcListObj->isValidContentParameter('p_CityID', (int)$data->p_CityID, INTEGER, true);
                    $ParticularTypeID = $funcListObj->isValidContentParameter('p_ParticularTypeID', (int)$data->p_ParticularTypeID, INTEGER, true);
                    $ParticularDescription = $funcListObj->isValidContentParameter('p_ParticularDescription', $data->p_ParticularDescription, STRING, true);
                    $Name = $funcListObj->isValidContentParameter('p_Name', $data->p_Name, STRING, true);
                    $Address = $funcListObj->isValidContentParameter('p_Address', $data->p_Address, STRING, false);
                    $Address2 = $funcListObj->isValidContentParameter('p_Address2', $data->p_Address2, STRING, false);
                    $Address3 = $funcListObj->isValidContentParameter('p_Address3', $data->p_Address3, STRING, false);
                    $Address4 = $funcListObj->isValidContentParameter('p_Address4', $data->p_Address4, STRING, false);
                    $ContactPerson = $funcListObj->isValidContentParameter('p_ContactPerson', $data->p_ContactPerson, STRING, false);
                    $TelNo = $funcListObj->isValidContentParameter('p_TelNo', $data->p_TelNo, STRING, false);
                    $Mobile = $funcListObj->isValidContentParameter('p_Mobile', $data->p_Mobile, STRING, false);
                    $Fax = $funcListObj->isValidContentParameter('p_Fax', $data->p_Fax, STRING, false);
                    $Email = $funcListObj->isValidContentParameter('p_Email', $data->p_Email, STRING, false);
                    $ContractTerms = $funcListObj->isValidContentParameter('p_ContractTerms', $data->p_ContractTerms, STRING, false);
                    $StatementType = $funcListObj->isValidContentParameter('p_StatementType', $data->p_StatementType, STRING, false);

                    // Set Properties
                    $spInsertUpdateListObj->setParticularID($ParticularID);
                    $spInsertUpdateListObj->setProvinceID($ProvinceID);
                    $spInsertUpdateListObj->setCityID($CityID);
                    $spInsertUpdateListObj->setParticularTypeID($ParticularTypeID);
                    $spInsertUpdateListObj->setParticularDescription($funcListObj->AddQuote($ParticularDescription));
                    $spInsertUpdateListObj->setName($funcListObj->AddQuote($Name));
                    $spInsertUpdateListObj->setAddress($funcListObj->AddQuote($Address));
                    $spInsertUpdateListObj->setAddress2($funcListObj->AddQuote($Address2));
                    $spInsertUpdateListObj->setAddress3($funcListObj->AddQuote($Address3));
                    $spInsertUpdateListObj->setAddress4($funcListObj->AddQuote($Address4));
                    $spInsertUpdateListObj->setContactPerson($funcListObj->AddQuote($ContactPerson));
                    $spInsertUpdateListObj->setTelNo($funcListObj->AddQuote($TelNo));
                    $spInsertUpdateListObj->setMobile($funcListObj->AddQuote($Mobile));
                    $spInsertUpdateListObj->setFax($funcListObj->AddQuote($Fax));
                    $spInsertUpdateListObj->setEmail($funcListObj->AddQuote($Email));
                    $spInsertUpdateListObj->setContractTerms($funcListObj->AddQuote($ContractTerms));
                    $spInsertUpdateListObj->setStatementType($funcListObj->AddQuote($StatementType));

                    if (!$spInsertUpdateListObj->spParticularInsertUpdate())
                    {
                        $message = UPDATE_FAILED_MSG;
                    }
                    else
                    {
                        $message = UPDATE_SUCCESS_MSG;
                    }

                    // OutPut to JSON Format
                    $funcListObj->returnResponse($num, SUCCESS_RESPONSE, $message, 'Particular Table');
                break;
            }
        break;
        default:
        break;      
    }

  ?>