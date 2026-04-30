<?php
    include_once '../function/constant.php';
    include_once '../function/ArrayToXML.php';

    class FunctionList
    {
       private $_content_type = "text/plain; charset=utf-8";
       private $_content_length = "0";
       private $_connection_type = "Keep-Alive";
       private $_server_type = "Apache/2.4.34(Win32)";

       public $request;
       public $serviceName;
       public $param;       
       public $userId;

       public function isValidRequestParameterValue($p_StatementType)
       {
            switch ($p_StatementType)
            {
                case 'View':
                case 'Search':
                case 'Update':
                case 'Delete':
                case 'Insert':
                case 'Insert-Select':
                case 'Notify':
                break;
                default:
                   $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Parameter value " . $p_StatementType . " is not valid");
                break;
            }
       }

       public function ValidateRequestMethod($method)
       {
           switch ($method)
           {
               case 'POST':
               case 'GET':
               case 'PUT':
               case 'DELETE':
                $valid = true;
               break;
               default:
                $valid = false;
               break;
           }

           return $valid;

       }

       public function ValidateAuthentication($username, $password)
       {           
           $serverUserName = "miscastles@castech.asia";
           $serverPassword = "ktvj8umxm33qgamt9a";

           if ($username != $serverUserName)
           {
               return false;
           }

           if ($password != $serverPassword)
           {
                return false;
           }

           return true;
       }       

       public function GetAPI_Key()
       {
           $Key = "77b10e301b4b426d17a793edc9894d62";

           return $Key;
       }

       public function GetRandStrGen($length)
       {
            $result = "";
            $rand_string = "";
            //$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+-=<>,.?/1234567890";
            $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
            $charArray = str_split($chars);
            for ($i = 0; $i < $length; $i++)
            {
                $randItem = array_rand($charArray);
                $rand_string .= "".$charArray[$randItem];
            }           

            //echo "rand_string=" . $rand_string;
                
            return($rand_string);
       }

       public function GetRandToken($stringkey)
       {
           //echo "stringkey=" . $stringkey;
           $rand_token = md5($stringkey);
           //echo "rand_token=" . $rand_token;

           return($rand_token);
       }   
       
       public function validateRequest() 
        {
            $contenttype = $_SERVER['CONTENT_TYPE'];

            // allow json, xml, and multipart (uploads)
            if (
                strpos($contenttype, 'application/json') === false &&
                strpos($contenttype, 'application/xml') === false &&
                strpos($contenttype, 'multipart/form-data') === false
            ) {
                $this->throwError(REQUEST_CONTENTTYPE_NOT_VALID, 'Request content type is not valid');
            }

            $apikey = $_GET['api_key'];            
            if(!isset($apikey) || $apikey == "") {
                $this->throwError(API_KEY_REQUIRED, "API Key is required.");
            }

            $action = $_GET['action'];            
            if(!isset($action) || $action == "") {
                $this->throwError(API_NAME_REQUIRED, "Action is required.");
            }            
        }

        public function isValidContentParameter($fieldName, $value, $dataType, $required = true)
        {     
            //echo 'fieldName=' . $fieldName . "\n";
            //echo 'value=' . $value . "\n";
            //echo 'dataType=' . $dataType . "\n";
            //echo 'required=' . $required . "\n";

            if($required == true && empty($value) == true) 
            {
                $this->throwError(VALIDATE_PARAMETER_REQUIRED, $fieldName . " parameter is required.");
            }

            if ($fieldName == 'p_StatementType')
            {
                switch ($value)
                {
                    case "Insert":
                    case "Update":
                    case "Delete":
                    case "Search":
                    case "View":
                    case "Notify":
                    case "Create":
                    case "Insert-Select":
                    case "Import":
                    case 'Process':
                    case 'Generate':
                    case 'Upload':
                    break;
                    default:
                    $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Value " . $value . " is not valid for " . $fieldName);
                    break;
                }
            }            
            switch ($dataType) 
            {
                case BOOLEAN:
                    if(!is_bool($value)) {
                        $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Datatype is not valid for " . $fieldName . '. It should be boolean.');
                    }
                    break;
                case INTEGER:
                    if(!is_numeric($value)) {
                        $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Datatype is not valid for " . $fieldName . '. It should be numeric.');
                    }
                    break;

                case STRING:
                    if(!is_string($value)) {
                        $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Datatype is not valid for " . $fieldName . '. It should be string.');
                    }
                    break;
                
                default:
                    $this->throwError(VALIDATE_PARAMETER_DATATYPE, "Datatype is not valid for " . $fieldName);
                    break;
            }

            return $value;
        }

        public function throwError($code, $message, $action = "Error")
        {
                //header("content-type: application/json");
                $res = array();
                //$errorMsg = json_encode(['error' => ['status'=>$code, 'message'=>$message]]);

                $this->returnResponse($code, $message, $res, $action);

                //echo $errorMsg; 
                exit;
        }

        public function returnResponse($recordcount, $code, $message, $data)
        {                       
                //$this->_code = $code;		
                //$this->set_headers();              

                if (empty($data)|| $data == null) $data = "None";
                
                $response = array('resp_code' => (string)$code, 'message' => $message, 'recordcount' => (string)$recordcount,'data' => $data);

                echo json_encode($response);

                exit;
        }
        
        public function returnResponse2($code, $message, $data)
        {                       
                $this->_code = $code;		
                //$this->set_headers();              

                if (empty($data)|| $data == null) $data = "None";
                
                $response = array('resp_code' => (string)$code, 'message' => $message, 'data' => $data);

                echo json_encode($response);               

                exit;
        }

        public function returnXMLFormatResponse($code, $message, $data)
        {                       
                //$this->_code = $code;		               
                                  
                // This function create a xml object with element root. 
                $xml = new SimpleXMLElement('<xml/>'); 

                // This function resursively added element of array to xml document 
                array_walk_recursive($data, array ($xml, 'addChild')); 

                // This function prints xml document. 
                print $xml->asXML(); 

                exit;
        }

        private function set_headers() {	
            header("HTTP/1.1 " . $this->_code . " " . $this->get_status_message() . "\n");
            header("Server " . $this->_server_type . "\n");
            header('Date: '.gmdate('D, d M Y H:i:s \G\M\T', time()) . "\n");
            header('Access-Control-Allow-Origin: *'); 				
            header("Connection:" . $this->_connection_type . "\n");
            header("Content-Type:" . $this->_content_type . "\n");
            header("Content-Length:" . $this->_content_length . "\n");
            
            foreach (getallheaders() as $name => $value) 				
                echo "$name: $value\n";
                    
        }

        private function get_status_message() {		
            $status = array(
                100 => 'Continue',
                101 => 'Switching Protocols',
                200 => 'OK',
                201 => 'Created',
                202 => 'Accepted',
                203 => 'Non-Authoritative Information',
                204 => 'No Content',
                205 => 'Reset Content',
                206 => 'Partial Content',
                300 => 'Multiple Choices',
                301 => 'Moved Permanently',
                302 => 'Found',
                303 => 'See Other',
                304 => 'Not Modified',
                305 => 'Use Proxy',
                306 => '(Unused)',
                307 => 'Temporary Redirect',
                400 => 'Bad Request',
                401 => 'Unauthorized',
                402 => 'Payment Required',
                403 => 'Forbidden',
                404 => 'Not Found',
                405 => 'Method Not Allowed',
                406 => 'Not Acceptable',
                407 => 'Proxy Authentication Required',
                408 => 'Request Timeout',
                409 => 'Conflict',
                410 => 'Gone',
                411 => 'Length Required',
                412 => 'Precondition Failed',
                413 => 'Request Entity Too Large',
                414 => 'Request-URI Too Long',
                415 => 'Unsupported Media Type',
                416 => 'Requested Range Not Satisfiable',
                417 => 'Expectation Failed',
                500 => 'Internal Server Error',
                501 => 'Not Implemented',
                502 => 'Bad Gateway',
                503 => 'Service Unavailable',
                504 => 'Gateway Timeout',
                505 => 'HTTP Version Not Supported');
            return ($status[$this->_code]) ? $status[$this->_code] : $status[500];
        }

        public function DebugMode($data)
        {
            //echo json_encode($data);  
            print_r($data);
        } 

        public function ConvertDateTimeToString($date)
        {
            $date = '"' . $date . '"';
            //$converteddate = date("M j, Y g:ia", strtotime($date));
            return 'xxxx';
        }   
        
        public function AddQuote($data)
        {
            $string = "'" . $data . "'";
            return $string;
        }
        public function AddDoubleQuote($data)
        {
            $string = '"' . $data . '"';
            return $string;
        }

        public function ReadCSV()
        {            
        //Open the file.
        $handle = fopen("../csv/merchant.csv", "r");
        
        //Loop through the CSV rows.
        while (($row = fgetcsv($handle, 0, ",")) !== FALSE) 
        {
            //Print out my column data.
            echo 'Particular Name: ' . $row[0] . "\n";
            echo 'Address1: ' . $row[1] . "\n";
            echo 'Address2: ' . $row[2] . "\n";
            echo 'Address3: ' . $row[3] . "\n";
        }

        fclose($handle);
            
        }
        
        public function CheckFileExist($FileName)
        {
            //echo '--CheckFileExist--'."\n";
            //echo 'FileName='.$FileName."\n";

            if (file_exists($FileName)) 
            {
                //echo "The file $FileName exists\n";
                return true;
            } 
            else 
            {
                //echo "The file $FileName does not exist\n";
                return false;            
            }
        }

        // Define a function that converts array to xml. 
       public function arrayToXml($array, $rootElement = null, $xml = null) 
       { 
           $_xml = $xml; 

           // If there is no Root Element then insert root 
           if ($_xml === null) { 
           $_xml = new SimpleXMLElement($rootElement !== null ? $rootElement : '<root/>'); 
           } 

           // Visit all key value pair 
           foreach ($array as $k => $v) { 
               
           // If there is nested array then 
           if (is_array($v)) {  
                   
               // Call function for nested array 
               arrayToXml($v, $k, $_xml->addChild($k)); 
               } 
                   
           else { 
                   
               // Simply add child element.  
               $_xml->addChild($k, $v); 
           } 
           } 

           return $_xml->asXML(); 
       }

       private function array_to_xml( $data, &$xml_data ) 
       {
        foreach( $data as $key => $value ) {
            if( is_array($value) ) {
                if( is_numeric($key) ){
                    $key = 'item'.$key; //dealing with <0/>..<n/> issues
                }
                $subnode = $xml_data->addChild($key);
                array_to_xml($value, $subnode);
            } else {
                $xml_data->addChild("$key",htmlspecialchars("$value"));
            }
         }
       }

       public function formatCDATA($data)
       {
            $formattedData = '';
            $formattedData = "{![CDATA[".$data."]]}";
            
            return $formattedData;
       }

       public function RemoveCharFromString($string,$charToRemove)
        {
            $string = str_replace($charToRemove, "", $string);

            return $string;
        }

        public function getJSONValueByTag($jsonString, $tag)
        {
            //echo '--getJSONValueByTag--'.'\n';
            //echo "jsonString=".$jsonString.'\n';
            //echo "tag=".$tag.'\n';

            // Decode the JSON string into an associative array
            $tagValueMap = json_decode($jsonString, true);

            // Check if decoding was successful
            if ($tagValueMap === null && json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid JSON string provided");
            }

            // Check if the tag exists and return the value
            if (array_key_exists($tag, $tagValueMap)) {
                return $tagValueMap[$tag];
            }

            // Return null if the tag doesn't exist
            return null;

        }

        public function beautifyJSONString($jsonString)
        {
            // Decode the JSON string to an array or object
            $data = json_decode($jsonString, true);

            // Check if decoding was successful
            if (json_last_error() === JSON_ERROR_NONE) {
                // Re-encode with JSON_PRETTY_PRINT for beautification
                return json_encode($data, JSON_PRETTY_PRINT);
            } else {
                // Return an error message if JSON is invalid
                return "Invalid JSON string: " . json_last_error_msg();
            }
        }

        public function countFilesByPrefix($path, $prefix, $ext) {
            // sanitize extension (remove dot if may dot)
            $ext = ltrim(strtolower($ext), '.');
        
            // ensure path has trailing slash
            if (substr($path, -1) !== "/") {
                $path .= "/";
            }
        
            //echo "path: $path\n";
            //echo "prefix: $prefix\n";
            //echo "ext: $ext\n";
        
            // glob search (case-insensitive by adding [jJ][pP][gG] if needed)
            return count(glob($path . $prefix . "_*." . $ext));
        }

        public function log_msg($message, $logFile) {
            date_default_timezone_set('Asia/Manila'); // set to your local timezone
            $timestamp = date("[Y-m-d H:i:s] ");       // example: [2025-10-24 13:45:12]
            error_log($timestamp . $message . PHP_EOL, 3, $logFile);
        }
        
    }
    
?>