<?php
include_once '../config/database.php';
include_once '../models/spviewlist.php';
include_once '../function/function.php';
include_once '../function/constant.php';    

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

$spListObj = new StoredProcViewList($db); // Initialize object        
$funcListObj  = new FunctionList(); // Initialize object

$spListObj->setStatementType($funcListObj->AddQuote("View"));
$spListObj->setSearchBy($funcListObj->AddQuote(""));
$spListObj->setSearchValue($funcListObj->AddQuote(""));

$result = $spListObj->spViewTerminalType();
$num = $result->rowCount();            
if($num > 0)
{
    $res = array();

    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
    extract($row);                
    $post_item = array(
        'Description' => $Description        
    );

    array_push($res, $post_item);
    }
    
    // OutPut to JSON Format
    echo json_encode($res);               

} 
else 
{
    // OutPut to JSON Format
    $funcListObj->returnResponse(NO_RECORD_FOUND, NO_RECORD_FOUND_MSG, $res);
}

?>