<?php

	function createToken() {
		$curl = curl_init();
		$clientid = 'SKU6Tto3UIplGFv18mzbZKVRYEbVJjncGjWB1fEVT7QtyAVr';
		$clientsecret = 'bYsvzPWJL10EdH47I8DDoCKhha8TFzn7znmo80Iwlkxc11ys0VmNIMeXYWooXQDx';

		$payload = "grant_type=client_credentials";

		curl_setopt_array($curl, [
		  CURLOPT_HTTPHEADER => [
		    "Content-Type: application/x-www-form-urlencoded",
		    "x-merchant-id: $clientid",
		    "Authorization: Basic " . base64_encode("$clientid:$clientsecret")
		  ],
		  CURLOPT_POSTFIELDS => $payload,
		  CURLOPT_URL => "https://wwwcie.ups.com/security/v1/oauth/token",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_CUSTOMREQUEST => "POST",
		]);

		$response = curl_exec($curl);
		$error = curl_error($curl);

		curl_close($curl);

		if ($error) {
		  //echo "cURL Error #:" . $error;
		  return false;
		} else {
			$json = json_decode($response);
		  return $json->access_token;
		}
	}



	function getRates($weight, $zip, $id) {
  	require "mysql_connect.php";
		$token = createToken();
		if($token) {
			$version = 'v2205';
			$requestoption = 'Shop';
			$accountno = 'B791V5';
			$query = array(
			  "additionalinfo" => ""
			);

			$curl = curl_init();

			$payload = array(
			  "RateRequest" => array(
			    "Request" => array(
			      "TransactionReference" => array(
			        "CustomerContext" => "CustomerContext",
			        "TransactionIdentifier" => "TransactionIdentifier"
			      )
			    ),
			    "Shipment" => array(
			      "Shipper" => array(
			        "Name" => "ShipperName",
			        "ShipperNumber" => $accountno,
			        "Address" => array(
			          "AddressLine" => array(
			            "3750 Ohio Avenue",
			            "",
			            ""
			          ),
			          "City" => "St. Charles",
			          "StateProvinceCode" => "IL",
			          "PostalCode" => "60174",
			          "CountryCode" => "US"
			        )
			      ),
			      "ShipTo" => array(
			        "Name" => "ShipToName",
			        "Address" => array(
			          "AddressLine" => array(
			            "",
			            "",
			            ""
			          ),
			          "City" => "",
			          "StateProvinceCode" => "",
			          "PostalCode" => "$zip",
			          "CountryCode" => "US"
			        )
			      ),
			      "ShipFrom" => array(
			        "Name" => "ShipFromName",
			        "Address" => array(
			          "AddressLine" => array(
			            "3750 Ohio Avenue",
			            "",
			            ""
			          ),
			          "City" => "St. Charles",
			          "StateProvinceCode" => "IL",
			          "PostalCode" => "60174",
			          "CountryCode" => "US"
			        )
			      ),
			      "PaymentDetails" => array(
			        "ShipmentCharge" => array(
			          "Type" => "01",
			          "BillShipper" => array(
			            "AccountNumber" => $accountno
			          )
			        )
			      ),
			      "Service" => array(
			        "Code" => "03",
			        "Description" => "Ground"
			      ),
			      "NumOfPieces" => "1",
			      "Package" => array(
			        "SimpleRate" => array(
			          "Description" => "SimpleRateDescription",
			          "Code" => "XS"
			        ),
			        "PackagingType" => array(
			          "Code" => "02",
			          "Description" => "Packaging"
			        ),
			        "Dimensions" => array(
			          "UnitOfMeasurement" => array(
			            "Code" => "IN",
			            "Description" => "Inches"
			          ),
			          "Length" => "1",
			          "Width" => "1",
			          "Height" => "1"
			        ),
			        "PackageWeight" => array(
			          "UnitOfMeasurement" => array(
			            "Code" => "LBS",
			            "Description" => "Pounds"
			          ),
			          "Weight" => "$weight"
			        )
			      )
			    )
			  )
			);

			curl_setopt_array($curl, [
			  CURLOPT_HTTPHEADER => [
			    "Authorization: Bearer $token",
			    "Content-Type: application/json",
			    "transId: $id",
			    "transactionSrc: testing2"
			  ],
			  CURLOPT_POSTFIELDS => json_encode($payload),
			  CURLOPT_URL => "https://wwwcie.ups.com/api/rating/$version/$requestoption?" . http_build_query($query),
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_CUSTOMREQUEST => "POST",
			]);

			$response = curl_exec($curl);
			$error = curl_error($curl);
			curl_close($curl);

      $service_array = array(
      	"14" => "UPS Next Day Air Early",
      	"01" => "UPS Next Day Air",
      	"13" => "UPS Next Day Air Saver",
      	"02" => "UPS 2nd Day Air",
      	"12" => "UPS 3 Day Select",
      	"03" => "UPS Ground"
      );

      $ret = array((object) ["name" => "weight", "rate" => $weight]);
      $ret[] = (object) ["name" => "destination", "rate" => $zip];

			if ($error) {
			  echo $error;
			} else {
				$json = json_decode($response);

				foreach ($json->RateResponse->RatedShipment as $k => $v) {
          $ret[] = (object) ["name" => $service_array[$v->Service->Code], "rate" => $v->TotalCharges->MonetaryValue];
				}

	      $s = json_encode($ret);
	      $q = "UPDATE wp_quotes SET wpq_shippingarray = '$s' WHERE wpq_id = $id";
	      $r = mysqli_query($conn,$q);

	      $return = '<tr><td><b>Destination:</b></td><td><b>'.$shipto_zip.'</b></td><td></td></tr>';
	      foreach ($ret as $key => $value) {
	        $sel = '';
	        if($value->name == $row['wpq_shippingtype']) {
	          $sel = 'checked';
	        }
	        if($value->name=="weight") {
	          $return .= '<tr><td><b>Shipping Weight:</b></td><td><b>'.$value->rate.' lbs</b></td><td></td></tr>';
	        } elseif($value->name!="destination") {
	          $return .= '<tr><td>'.$value->name. '</td><td>$'.$value->rate.'</td><td><input type="radio" name="ship" value="'.$value->name. '" class="form-check-input" '.$sel.'></td></tr>';
	        }
	      }
	      echo $return;

			}
		}
	}


	if($_POST['weight'] && $_POST['id'] && $_POST['zip']) {
		getRates($_POST['weight'], $_POST['zip'], $_POST['id']);
	}

?>