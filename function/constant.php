<?php 

	/*Security*/
	define('SECRETE_KEY', 'test123');
	
	/*Data Type*/
	define('BOOLEAN', 	'1');
	define('INTEGER', 	'2');
	define('STRING', 	'3');

	define('FOUND', 	'1');
	define('NOTFOUND', 	'0');

	/*Error Codes*/
	define('REQUEST_METHOD_NOT_VALID',		        100);
	define('REQUEST_CONTENTTYPE_NOT_VALID',	        101);
	define('REQUEST_NOT_VALID', 			        102);
    define('VALIDATE_PARAMETER_REQUIRED', 			103);
	define('VALIDATE_PARAMETER_DATATYPE', 			104);
	define('API_NAME_REQUIRED', 					105);
	define('API_PARAM_REQUIRED', 					106);
	define('API_DOST_NOT_EXIST', 					107);
	define('INVALID_USER_PASS', 					108);
	define('USER_NOT_ACTIVE', 						109);
	define('NO_RECORD_FOUND', 						110);
	define('RECORD_FOUND', 							111);
	define('API_KEY_REQUIRED', 						112);
	define('INVALID_AUTH_USER_PW', 					113);
	define('INVALID_METHOD', 						114);		
	define('SUCCESS_RESPONSE', 						200);
	define('FAILED_RESPONSE', 						201);

	/*Server Errors*/
	define('JWT_PROCESSING_ERROR',					300);
	define('ATHORIZATION_HEADER_NOT_FOUND',			301);
	define('ACCESS_TOKEN_ERRORS',					302);

	define('AVAILABLE_STATUS',                         1);
	define('ALLOCATED_STATUS',                         2);	
	define('REPAIR_STATUS',                        	   3);
	define('DEFECTIVE_STATUS',                         4);
	define('LOSS_STATUS',                              5);
	define('BORROWED_STATUS',                          6);
	define('INSTALLED_STATUS',                         7);

	define('INSTALLED_SERVICE_STATUS',                 1);
	define('NEGATIVE_SERVICE_STATUS',                  2);
	define('REPROGRAMMED_SERVICE_STATUS',              3);
	define('PULLEDOUT_SERVICE_STATUS',                 4);
	define('DIAGNOSTIC_SERVICE_STATUS',                5);

	define('INSTALLED_SERVICE_STATUS_DESC',            'INSTALLED');
	define('NEGATIVE_SERVICE_STATUS_DESC',             'NEGATIVE');
	define('REPROGRAMMED_SERVICE_STATUS_DESC',         'REPROGRAMMED');
	define('PULLEDOUT_SERVICE_STATUS_DESC',            'PULLED-OUT');
	define('DIAGNOSTIC_SERVICE_STATUS_DESC',           'DIAGNOSTIC');
	
	define('VALID_FSR_STATUS',                         1);
	define('INVALID_FSR_STATUS',                       2);
	
	define('VALID_FSR_STATUS_DESC',                  'VALID FSR');
	define('INVALID_FSR_STATUS_DESC',                'INVALID FSR');

	define('AVAILABLE_STATUS_DESC',                 'AVAILABLE');
	define('ALLOCATED_STATUS_DESC',                 'ALLOCATED');
	define('REPAIR_STATUS_DESC',                    'FOR REPAIR');
	define('DEFECTIVE_STATUS_DESC',                 'DEFECTIVE');	
	define('LOSS_STATUS_DESC',                      'LOSS');
	define('BORROWED_STATUS_DESC',                  'LOAN/BORROWED');
	define('INSTALLED_STATUS_DESC',                 'INSTALLED');

	define('REPROGRAMMING_SERVICE_TYPE',             '3333');
	define('PULLOUT_SERVICE_TYPE',                   '2222');
	define('NEGATIVE_SERVICE_TYPE',                  '4444');
	define('INSTALLATION_SERVICE_TYPE',              '5555');
	define('DIAGNOSTIC_SERVICE_TYPE',                '7777');

	define('RECORD_FOUND_MSG',						'Record found');
	define('NO_RECORD_FOUND_MSG',					'Record not found');
	define('REGION_LIST_MSG',						'List of Region');
	define('CITY_LIST_MSG',							'List of City');
	define('CLIENT_LIST_MSG',						'List of Client');
	define('EQUIPMENT_LIST_MSG',					'List of Equipment');
	define('FE_LIST_MSG',							'List of Field Engineer');
	define('MASTERFILE_LIST_MSG',					'List of Master File');
	define('MERCHANT_LIST_MSG',						'List of Merchant');
	define('PROVINCE_LIST_MSG',						'List of Province');
	define('REASON_LIST_MSG',						'List of Reason');
	define('USER_LIST_MSG',							'List of User');
	define('USER_LOG_LIST_MSG',						'List of User Log');
	define('RECEIVE_FORM_DETAIL_LIST_MSG',			'List of Receive Form Detail');
	define('RECEIVE_FORM_MASTER_LIST_MSG',			'List of Receive Form Master');
	define('REPORT_LIST_MSG',						'List of Report');
	define('REQUEST_FORM_DETAIL_LIST_MSG',			'List of Request Form Detail');
	define('REQUEST_FORM_MASTER_LIST_MSG',			'List of Request Form Master');
	define('SERVICE_PROVIDER_LIST_MSG',				'List of Service Provider');
	define('SERVICE_TYPE_LIST_MSG',					'List of Service Type');
	define('OTHER_SERVICE_TYPE_LIST_MSG',			'List of Other Service Type');
	define('TERMINAL_TYPE_LIST_MSG',				'List of Terminal Type');
	define('TERMINAL_MODEL_LIST_MSG',				'List of Terminal Model');
	define('TERMINAL_BRAND_LIST_MSG',				'List of Terminal Brand');
	define('TERMINAL_STATUS_LIST_MSG',				'List of Terminal Status');
	define('PARTICULAR_LIST_MSG',					'List of Particular');
	define('MAPPING_LIST_MSG',						'List of Mapping');
	define('FSR_LIST_MSG',							'List of FSR');
	define('ERM_LIST_MSG',							'List of ERM');
	define('TERMINAL_LIST_MSG',						'List of Terminal');
	define('IR_LIST_MSG',							'List of IR');
	define('TA_LIST_MSG',							'List of Terminal Allocation');	
	define('HEADER_LIST_MSG',						'List of Header');
	define('SYSTEM_LIST_MSG',						'List of System Setting');
	define('COUNT_LIST_MSG',						'List of Count');
	define('FSR_ATTEMPT_LIST_MSG',				    'List of FSR Attempt');	
	define('REGION_DETAIL_LIST_MSG',				'List of Region Detail');
	define('SERVICE_CALL_DETAIL_LIST_MSG',			'List of Service Call Detail');
	define('SERVICING_DETAIL_LIST_MSG',				'List of Servicing Detail');	
	define('SIM_DETAIL_LIST_MSG',				    'List of SIM Detail');	
	define('TERMINAL_DETAIL_LIST_MSG',				'List of Terminal Detail');	
	define('PARTICULAR_DETAIL_LIST_MSG',			'List of Particular Detail');	
	define('EXPENSES_LIST_MSG',						'List of Expenses');	
	define('ITEM_LIST_MSG',							'List of Item');
	define('TYPE_LIST_MSG',							'List of Type');
	
	define('TABLE_PAGE_MSG',						'Table Page');
	define('SERIALNO_MSG',							'SerialNo');
	define('SAVE_COMPLETE_MSG', 					'Save details complete');
	define('UPDATE_COMPLETE_MSG'	, 				'Update details complete');
	define('DELETE_COMPLETE_MSG', 					'Delete details complete');
	define('BATCH_SAVE_COMPLETE_MSG', 				'Batch save details complete');

	define('EMAIL_SENT_SUCCESS_MSG', 				'Email sent complete');
	define('EMAIL_SENT_FAILED_MSG', 				'Email sent failed');

	define('SMS_SENT_SUCCESS_MSG', 					'SMS sent complete');
	define('SMS_SENT_FAILED_MSG', 					'SMS sent failed');
	define('SMS_OPEN_FAILED_MSG', 					'SMS open failed');
	define('SMS_BAUDRATE_FAILED_MSG', 				'SMS baudrate failed');

	define('UPDATE_FAILED_MSG', 					'Failed to update record');
	define('UPDATE_SUCCESS_MSG', 					'Update record successfully');
	define('SAVE_FAILED_MSG', 						'Save Failed');
	define('SAVE_SUCCESS_MSG', 						'Save Success');
	define('DELETE_FAILED_MSG', 					'Failed to delete record');
	define('DELETE_SUCCESS_MSG', 					'Delete record successfully');
	define('BATCH_SAVE_FAILED_MSG', 				'Failed to batch save record');
	define('BATCH_SAVE_SUCCESS_MSG', 				'Batch save record successfully');
	define('CREATE_FAILED_MSG', 					'Failed to create table');
	define('CREATE_SUCCESS_MSG', 					'Table created successfully');
	define('NOT_REQUIRED_MSG', 						'Not required');
	define('IMPORT_SUCCESS_MSG', 					'Success import file');
	define('IMPORT_FAILED_MSG', 					'Failed import file');
	define('FILE_FOUND_MSG', 						'File found');
	define('FILE_NOT_FOUND_MSG', 					'File not found');
	define('IMPORT_PROCESS_SUCCESS_MSG', 			'Import process success');
	define('IMPORT_PROCESS_FAILED_MSG', 			'Import process failed');
	define('PROCESS_SUCCESS_MSG', 			        'Process success');
	define('PROCESS_FAILED_MSG', 			        'Process failed');

	define('INVALID_API_KEY_MSG', 					'Invalid API Key');
	define('INVALID_USER_AUTH_PW_MSG', 				'Invalid Credentials (UserName/Password)');

	define('INVALID_METHOD_MSG', 					'Invalid Method');

	define('TAG_MSPNo','MSPNo');
	define('TAG_ReferenceNo','ReferenceNo');
	define('TAG_ClientName','ClientName');
	define('TAG_MerchantName','MerchantName');
	define('TAG_RegisteredName','RegisteredName');
	define('TAG_TradeName','TradeName');
	define('TAG_TINNo','TINNo');

	define('TAG_CreatedID','CreatedID');
	define('TAG_CreatedAt','CreatedAt');
	define('TAG_CreatedBy','CreatedBy');

	define('TAG_UpdatedID','UpdatedID');
	define('TAG_UpdatedAt','UpdatedAt');
	define('TAG_UpdatedBy','UpdatedBy');

	define('TAG_SubmitID','SubmitID');
	define('TAG_SubmitAt','SubmitAt');
	define('TAG_SubmitBy','SubmitBy');

	define('TAG_CheckedID','CheckedID');
	define('TAG_CheckedAt','CheckedAt');
	define('TAG_CheckedBy','CheckedBy');

	define('TAG_Category','Category');
	define('TAG_AcquirerType','AcquirerType');
	define('TAG_NoBType','NoBType');
	define('TAG_BusType','BusType');
	define('TAG_SchemeType','SchemeType');
	define('TAG_ReferralType','ReferralType');

	define('TAG_MDRCreditType','MDRCreditType');
	define('TAG_MDRDebitType','MDRDebitType');
	define('TAG_MDRInstType','MDRInstType');

	define('TAG_MSPStatusDesc','MSPStatusDesc');

	define('TAG_NoOfPOS','NoOfPOS');
	define('TAG_NoOfYear','NoOfYear');
	define('TAG_RentalAmt','RentalAmt');
	define('TAG_BankAcntName','BankAcntName');
	define('TAG_BankAcntNo','BankAcntNo');
	define('TAG_BankSettlement','BankSettlement');
	define('TAG_BankReferring','BankReferring');

	define('TAG_Address','Address');
	define('TAG_Province','Province');
	define('TAG_Region','Region');
	define('TAG_TID','TID');
	define('TAG_MID','MID');

	define('TAG_ContactPerson','ContactPerson');
	define('TAG_ContactNumber','ContactNumber');
	define('TAG_ContactPosition','ContactPosition');
	define('TAG_ContactEmail','ContactEmail');
	define('TAG_Mobile','Mobile');
	define('TAG_TelNo','TelNo');

	define('TAG_ResultCreatedAt','ResultCreatedAt');
	define('TAG_ResultSubmitAt','ResultSubmitAt');
	define('TAG_ResultStatusDesc','ResultStatusDesc');
	define('TAG_ResultRemarks','ResultRemarks');

	define('TAG_FormattedDate','FormattedDate');
	define('TAG_DateFrom','DateFrom');
	define('TAG_DateTo','DateTo');
	define('TAG_Report1','Report1');
	define('TAG_Report2','Report2');
	define('TAG_Report3','Report3');
	define('TAG_Report4','Report4');
	define('TAG_Count1','Count1');
	define('TAG_Count2','Count2');
	define('TAG_Count3','Count3');
	define('TAG_Count4','Count4');

	define('TAG_DateRange','DateRange');
	define('TAG_TCount','TCount');
	define('TAG_TAmount','TAmount');
	define('TAG_TRecurring','TRecurring');
	define('TAG_ProcessedDate','ProcessedDate');
	define('TAG_ProcessedTime','ProcessedTime');
	define('TAG_ProcessedBy','ProcessedBy');

?>