<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>UPS Test</title>

    <style>
      body {
        font-family: sans-serif;
      }
    </style>

  </head>
<body>

<?php

$service_array = array(
  array(
    "AlphaCode" => "1DM",
    "NumCode" => "14",
    "Description" => "UPS Next Day Air Early"
  ),
  array(
    "AlphaCode" => "1DMS",
    "NumCode" => "",
    "Description" => "UPS Next Day Air Early - Saturday"
  ),
  array(
    "AlphaCode" => "1DA",
    "NumCode" => "01",
    "Description" => "UPS Next Day Air"
  ),
  array(
    "AlphaCode" => "1DAS",
    "NumCode" => "",
    "Description" => "UPS Next Day Air - Saturday"
  ),
  array(
    "AlphaCode" => "1DP",
    "NumCode" => "13",
    "Description" => "UPS Next Day Air Saver"
  ),
  array(
    "AlphaCode" => "2DM",
    "NumCode" => "59",
    "Description" => "UPS 2nd Day Air A.M."
  ),
  array(
    "AlphaCode" => "2DA",
    "NumCode" => "02",
    "Description" => "UPS 2nd Day Air"
  ),
  array(
    "AlphaCode" => "3DS",
    "NumCode" => "12",
    "Description" => "UPS 3 Day Select"
  ),
  array(
    "AlphaCode" => "GND",
    "NumCode" => "03",
    "Description" => "UPS Ground"
  )
);


$access = "6D34BDB12B1056BC";
$userid = "amyfield";
$passwd = "Wallprotex3750";


$shipper_number = '9E092E';

$shipper_name = 'Eric Field';
$shipper_address = '3750 Ohio Avenue';
$shipper_city = 'St. Charles';
$shipper_state = 'IL';
$shipper_zip = '60174';
$shipper_country = 'US';

$shipto_name = 'Jordan Groth';
$shipto_address = '9565 Normandy Way';
$shipto_city = 'Brentwood';
$shipto_state = 'TN';
$shipto_zip = '37027';
$shipto_country = 'US';

$shipfrom_name = 'Eric Field';
$shipfrom_address = '3750 Ohio Avenue';
$shipfrom_city = 'St Charles';
$shipfrom_state = 'IL';
$shipfrom_zip = '60174';
$shipfrom_country = 'US';

$length = "48";
$width = "5";
$height = "5";

$weight = "12";

$ship_date = "20171110";

?>
<h4>Shipping Details:</h4>
From: <?= $shipper_name; ?>
<br>Address: <?= $shipper_city.', '.$shipper_state .' '.$shipper_zip; ?>

<br><br>To: <?= $shipto_name; ?>
<br>Address: <?= $shipto_city.', '.$shipto_state .' '.$shipto_zip; ?>
<br><br>Weight: <?= $weight; ?> pounds
<br>Shipping Date: <?= date("n/j/Y",strtotime($ship_date)); ?>

<br><br>
<table>
  <tr><th>Method</th><th>Cost</th><th>Delivery</th></tr>
<?php

$ups_array = array(
    'UPSSecurity' => array(
        'UsernameToken' => array(
            'Username' => $userid,
            'Password' => $passwd
        ),
        'ServiceAccessToken' => array(
            'AccessLicenseNumber' => $access
        )
    ),
    "TimeInTransitRequest" => array(
        "Request" => array(
            "RequestOption" => "TNT"
        ),
        "ShipFrom" => array(
            "Address" => array(
                "City" => $shipfrom_city,
                "CountryCode" => $shipfrom_country,
                "PostalCode" => $shipfrom_zip,
                "StateProvinceCode" => $shipfrom_state
            )
        ),
        "ShipTo" => array(
            "Address" => array(
                "City" => $shipto_city,
                "CountryCode" => $shipto_country,
                "PostalCode" => $shipto_zip,
                "StateProvinceCode" => $shipto_state
            )
        ),
        "Pickup" => array(
            "Date" => $ship_date
        ),
        "ShipmentWeight" => array(
            "UnitOfMeasurement" => array(
                "Code" => "Lbs",
                "Description" => "Pounds"
            ),
            "Weight" => $weight
        ),
        "TotalPackagesInShipment" => "1",
        "InvoiceLineTotal" => array(
            "CurrencyCode" => "USD",
            "MonetaryValue" => "100"
        ),
        "MaximumListSize" => "1"
    )
);


$url_prod = "https://onlinetools.ups.com/rest/TimeInTransit";

$url = $url_prod;

$params = json_encode($ups_array);  // TURN THE ARRAY INTO JSON
//print_r($params);

$results_json = scrape_page($url, $params);  // POST TO THE API
$results = json_decode($results_json, true);  // DECODE THE JSON AND TURN IT INTO AN ARRAY


$time_results = $results['TimeInTransitResponse']['TransitResponse']['ServiceSummary']; 



$url_prod = "https://onlinetools.ups.com/rest/Rate";
$url_test = "https://wwwcie.ups.com/rest/Rate";

$url = $url_prod;


foreach ($service_array as $k => $v) {
    if($v['NumCode'] != '') {
        $ship_code = $v['NumCode'];
        $ship_description = $v['Description'];

        $ups_array = array(
            'UPSSecurity' => array(
                'UsernameToken' => array(
                    'Username' => $userid,
                    'Password' => $passwd
                ),
                'ServiceAccessToken' => array(
                    'AccessLicenseNumber' => $access
                )
            ),
            "RateRequest" => array(
            	"Request" => array(
            		"RequestOption" => "Rate", 
            		"TransactionReference" => array(
            			"CustomerContext" => "Your Customer Context"
            		)
            	),
            	"Shipment" => array(
            		"Shipper" => array( 
            			"Name" => $shipper_name, 
            			"ShipperNumber" => $shipper_number, 
            			"Address" => array( 
            				"AddressLine" => [ $shipper_address ], 
            				"City" => $shipper_city, 
            				"StateProvinceCode" => $shipper_state, 
            				"PostalCode" => $shipper_zip, 
            				"CountryCode" => $shipper_country
            			)
            		), 
            		"ShipTo" => array(
            			"Name" => $shipto_name, 
            			"Address" => array(
            				"AddressLine" => [ $shipto_address ], 
            				"City" => $shipto_city, 
            				"StateProvinceCode" => $shipto_state, 
            				"PostalCode" => $shipto_zip, 
            				"CountryCode" => $shipto_country
            			)
            		),
            		"ShipFrom" => array(
            			"Name" => $shipfrom_name, 
            			"Address" => array(
            				"AddressLine" => [ $shipfrom_address ], 
            				"City" => $shipfrom_city, 
            				"StateProvinceCode" => $shipfrom_state, 
            				"PostalCode" => $shipfrom_zip, 
            				"CountryCode" => $shipfrom_country
            			)
            		),
            		"Service" => array(
            			"Code" => $ship_code, 
            			"Description" => $ship_description
            		),
            		"Package" => array( 
            			"PackagingType" => array(
            				"Code" => "02", 
            				"Description" => "Rate"
            			), 
            			"Dimensions" => array( 
            				"UnitOfMeasurement" => array( 
            					"Code" => "IN", 
            					"Description" => "inches"
            				),
            				"Length" => $length, 
            				"Width" => $width, 
            				"Height" => $height
            			),
            			"PackageWeight" => array(
            				"UnitOfMeasurement" => array(
            					"Code" => "Lbs", 
            					"Description" => "pounds"
            				),
            				"Weight" => $weight
            			)
            		),
            		"ShipmentRatingOptions" => array(
            			"NegotiatedRatesIndicator" => ""
            		)
            	)
            )
        );

        $params = json_encode($ups_array);  // TURN THE ARRAY INTO JSON

        $results_json = scrape_page($url, $params);  // POST TO THE API
        $results = json_decode($results_json, true);  // DECODE THE JSON AND TURN IT INTO AN ARRAY

    
        $delivery;
        foreach ($time_results as $key => $value) {
            if($value['Service']['Code'] == $v['AlphaCode']) {
                $delivery = date('n/j/Y',strtotime($value['EstimatedArrival']['Arrival']['Date']));
                break;
            }
        }
        $rate = $results['RateResponse']['RatedShipment']['NegotiatedRateCharges']['TotalCharge']['MonetaryValue'];
    
        //echo $ship_description.': $' . $rate .', Delivery: '.$delivery.'<br>';
        echo '<tr><td>'.$ship_description.'</td><td>$' . $rate .'</td><td>'.$delivery.'</td></tr>';
    }
}
echo '</table>';



function scrape_page($url, $params) {
    $headers = array();
    $headers[] = 'Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept';
    $headers[] = 'Access-Control-Allow-Methods: POST';
    $headers[] = 'Access-Control-Allow-Origin: *';
    $headers[] = 'Content-Type: application/json';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT,5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 45);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
    $response = curl_exec($ch);
//print_r($response);
    // CHECK TO SEE IF WE GOT AN ERROR  
    // IF SO, FORMAT IT LIKE THIS   ::28::Operation timed out afterseconds  
    if ((curl_errno($ch)) && (curl_errno($ch) != 0)) {
        $response = "::".curl_errno($ch)."::".curl_error($ch);
    }

    // SEND THE RESPONSE BACK TO THE SCRIPT
    return $response;
}


?>
</body>
</html>