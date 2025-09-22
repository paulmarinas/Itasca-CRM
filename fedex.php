<?php

function getShippingTypes($recip) {
	require_once('./includes/fedex-common.php5');
	$path_to_wsdl = "./includes/RateService_v28.wsdl";

	ini_set("soap.wsdl_cache_enabled", "0");
	 
	$client = new SoapClient($path_to_wsdl, array('trace' => 1)); // Refer to http://us3.php.net/manual/en/ref.soap.php for more information

	$request['WebAuthenticationDetail'] = array(
		'ParentCredential' => array(
			'Key' => getProperty('parentkey'),
			'Password' => getProperty('parentpassword')
		),
		'UserCredential' => array(
			'Key' => getProperty('key'), 
			'Password' => getProperty('password')
		)
	); 
	$request['ClientDetail'] = array(
		'AccountNumber' => getProperty('shipaccount'), 
		'MeterNumber' => getProperty('meter')
	);
	$request['TransactionDetail'] = array('CustomerTransactionId' => ' *** Rate Request using PHP ***');
	$request['Version'] = array(
		'ServiceId' => 'crs', 
		'Major' => '28', 
		'Intermediate' => '0', 
		'Minor' => '0'
	);



	$shipper = array(
		'StreetLines' => array('3750 Ohio Ave'),
		'City' => 'St Charles',
		'StateOrProvinceCode' => 'IL',
		'PostalCode' => '60174',
		'CountryCode' => 'US'		
	);

	$recipient = array(
		'StreetLines' => array('9565 Normandy Way'),
		'City' => 'Brentwood',
		'StateOrProvinceCode' => 'TN',
		'PostalCode' => '37027',
		'CountryCode' => 'US'
	);

	$request['ReturnTransitAndCommit'] = true;
	$request['RequestedShipment']['DropoffType'] = 'REGULAR_PICKUP'; // valid values REGULAR_PICKUP, REQUEST_COURIER, ...
	$request['RequestedShipment']['ShipTimestamp'] = date('c');
	// Service Type and Packaging Type are not passed in the request

	$request['RequestedShipment']['Shipper'] = array(
		'Address'=>$shipper
	);
	$request['RequestedShipment']['Recipient'] = array(
		'Address'=>$recipient
	);
	$request['RequestedShipment']['ShippingChargesPayment'] = array(
		'PaymentType' => 'SENDER',
	   	'Payor' => array(
			'ResponsibleParty' => array(
				'AccountNumber' => getProperty('billaccount'),
				'Contact' => null,
				'Address' => array(
					'CountryCode' => 'US'
				)
			)
		)
	);																
	$request['RequestedShipment']['PackageCount'] = '2';	// CHECK THIS
	$request['RequestedShipment']['RequestedPackageLineItems'] = array(
		'0' => array(
			'SequenceNumber' => 1,
			'GroupPackageCount' => 1,
			'Weight' => array(
				'Value' => 2.0,
		    	'Units' => 'LB'
		    ),
		    'Dimensions' => array(
		    	'Length' => 10,
		       	'Width' => 10,
		       	'Height' => 3,
		       	'Units' => 'IN'
		  	)
		),

		'1' => array(
			'SequenceNumber' => 2,
			'GroupPackageCount' => 1,
		    'Weight' => array(
		    	'Value' => 5.0,
		        'Units' => 'LB'
		   	),
		 	'Dimensions' => array(
		 		'Length' => 20,
		        'Width' => 20,
		        'Height' => 10,
		     	'Units' => 'IN'
		     )
		)
	);

	$request['RequestedShipment']['PackageCount'] = '1';	// CHECK THIS
	$request['RequestedShipment']['RequestedPackageLineItems'] = array(
		'0' => array(
			'SequenceNumber' => 1,
			'GroupPackageCount' => 1,
			'Weight' => array(
				'Value' => 2.0,
		    	'Units' => 'LB'
		    ),
		),
	);

  $ret = array((object) ["name" => "weight", "rate" => 1]);
  $ret[] = (object) ["name" => "destination", "rate" => 37027];






	try {
		if(setEndpoint('changeEndpoint')){
			$newLocation = $client->__setLocation(setEndpoint('endpoint'));
		}
		
		$response = $client ->getRates($request);
	        
	    if ($response->HighestSeverity != 'FAILURE' && $response->HighestSeverity != 'ERROR'){

			if(is_array($response->RateReplyDetails)){
				foreach ($response->RateReplyDetails as $rateReply){
					if($rateReply->RatedShipmentDetails && is_array($rateReply->RatedShipmentDetails)){
						$amount = number_format($rateReply->RatedShipmentDetails[0]->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",");
					}elseif($rateReply->RatedShipmentDetails && ! is_array($rateReply->RatedShipmentDetails)){
						$amount = number_format($rateReply->RatedShipmentDetails->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",");
					}					
          $ret[] = (object) ["name" => $rateReply->ServiceType, "rate" => $amount];
				}
			}
	    }else{
        printError($client, $response); 
	    } 
	    
	    writeToLog($client);    // Write to log file   
	} catch (SoapFault $exception) {
	   printFault($exception, $client);        
	}

print_r($ret);

}


function printRateReplyDetails($rateReply){
	echo '<tr>';
	$serviceType = '<td>'.$rateReply->ServiceType . '</td>';

	if($rateReply->RatedShipmentDetails && is_array($rateReply->RatedShipmentDetails)){
		$amount = '<td>$' . number_format($rateReply->RatedShipmentDetails[0]->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",") . '</td>';
	}elseif($rateReply->RatedShipmentDetails && ! is_array($rateReply->RatedShipmentDetails)){
		$amount = '<td>$' . number_format($rateReply->RatedShipmentDetails->ShipmentRateDetail->TotalNetCharge->Amount,2,".",",") . '</td>';
	}
	if(array_key_exists('DeliveryTimestamp',$rateReply)){
		$deliveryDate= '<td>' . $rateReply->DeliveryTimestamp . '</td>';
	}else{
		$deliveryDate= '<td>' . $rateReply->TransitTime . '</td>';
	}
	echo $serviceType . $amount. $deliveryDate;
	echo '</tr>';
}


getShippingTypes('');

exit;


?>