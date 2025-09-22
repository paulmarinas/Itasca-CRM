<?php
	file_put_contents(__DIR__ . '/hug_log.txt', date('r') . print_r($_REQUEST, true) . print_r($_SERVER, true) . "\n", FILE_APPEND);


	require_once("includes/mysql_connect.php");

	if(isset($_GET['code'])) {
		$url = 'https://api.meethue.com/oauth2/token?code='.$_GET['code'].'&grant_type=authorization_code';

		$post_data = array(
			"code" => $_GET['code'],
			"grant_type" => 'authorization_code'
		);

		$data_json = json_encode($post_data);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
		    'Authorization: Basic '.base64_encode('OecbCrsv5sU9AL5bSq8JIIYAmFfLv1Sl:BdvEKIcK8Pg5Qb4z')
		));
		$response  = curl_exec($ch);
		curl_close($ch);
		$ret = json_decode($response);

		file_put_contents(__DIR__ . '/hug_log.txt', date('r') . $response . "\n", FILE_APPEND);

//print_r($ret);
		if($ret->refresh_token!='') {
			$q = "UPDATE tokens SET access = '".$ret->access_token."', refresh = '".$ret->refresh_token."'";
			$r = mysqli_query($conn, $q);
			if($r===true) {
				echo "You're all set!";
			}	else {
				echo 'eh oh.  send these to jordan: ';
				print_r($ret);
			}
		}	else {
			print_r($ret);
		}
	}


	function getTokens($conn) {
		$q = "SELECT * FROM tokens";
		$r = mysqli_query($conn, $q);

		echo mysqli_num_rows($r) . ' tokens exist.';

		if(mysqli_num_rows($r)>0) {
			$tokens = mysqli_fetch_assoc($r);
		}
		return $tokens;
	}

	function getAccess($conn) {
		$tokens = getTokens($conn);
		echo 'getting access';

		$url = 'https://api.meethue.com/v2/oauth2/token';

		$post_data = array(
			'grant_type' => 'refresh_token',
			"refresh_token" => trim($tokens['refresh'])
		);
		$data_query = http_build_query($post_data);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$data_query);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	    'Authorization: Basic '.base64_encode('OecbCrsv5sU9AL5bSq8JIIYAmFfLv1Sl:BdvEKIcK8Pg5Qb4z'),
	    'Content-Type: application/x-www-form-urlencoded'
		));				
		$response  = curl_exec($ch);
		curl_close($ch);
		$ret = json_decode($response);
echo "response";
print_r($ret);
		if($ret->error) {
			echo $ret->error;
			die('error');
		}	else {
			if ($ret->refresh_token != ''){
				$q = "UPDATE tokens SET access = '" . $ret->access_token . "', refresh = '".$ret->refresh_token."'";
				$r = mysqli_query($conn, $q);
				die('made change');
			}else {
				die('empty refresh token');
			}
		}
	}





	function getLights($username, $conn) {
		$tokens = getTokens($conn);
		$url = 'https://api.meethue.com/bridge/'.$username.'/lights/';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	    'Authorization: Bearer '.$tokens['access'],
	    'Content-Type: application/x-www-form-urlencoded'
		));				
		$response  = curl_exec($ch);
		curl_close($ch);
		$ret = json_decode($response);

		print_r($ret);

		if($ret->error == 'invalid_token') {
			getAccess($conn);
			getLights($username, $conn);
		}	else {
			return $ret;
		}
	}

	function getLight($username, $light, $conn) {
		$tokens = getTokens($conn);
		$url = 'https://api.meethue.com/bridge/'.$username.'/lights/'.$light;

		$data_json = json_encode($post_data);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	    'Authorization: Bearer '.$tokens['access'],
	    'Content-Type: application/x-www-form-urlencoded'
		));				
		$response  = curl_exec($ch);
		curl_close($ch);
		$ret = json_decode($response);
		if($ret->fault->faultstring == 'Access Token expired') {
			getAccess($conn);
			getLights($token,$username, $conn);
		}	else {

		}
		return $ret;
	}

    function convertXYtoRGB($x,$y,$bri) {
      $z = 1.0 - $x - $y;
      $Y = $bri / 255.0;
      $X = ($Y / $y) * $x;
      $Z = ($Y / $y) * $z;

      $r = $X * 1.612 - $Y * 0.203 - $Z * 0.302;
      $g = ($X * -1) * 0.509 + $Y * 1.412 + $Z * 0.066;
      $b = $X * 0.026 - $Y * 0.072 + $Z * 0.962;

      $r = $r <= 0.0031308 ? 12.92 * $r : (1.0 + 0.055) * pow($r, (1.0 / 2.4)) - 0.055;
      $g = $g <= 0.0031308 ? 12.92 * $g : (1.0 + 0.055) * pow($g, (1.0 / 2.4)) - 0.055;
      $b = $b <= 0.0031308 ? 12.92 * $b : (1.0 + 0.055) * pow($b, (1.0 / 2.4)) - 0.055;

      $maxValue = max( $r , $g, $b );

      $r = $r / $maxValue;
      $g = $g / $maxValue;
      $b = $b / $maxValue;

      $r = $r * 255; if ($r < 0) $r = 255;
      $g = $g * 255; if ($g < 0) $g = 255;
      $b = $b * 255; if ($b < 0) $b = 255;

      $r = dechex(round($r));
      $g = dechex(round($g));
      $b = dechex(round($b));

      if (strlen($r) < 2)     $r = "0" + $r;
      if (strlen($g) < 2)     $g = "0" + $g;
      if (strlen($b) < 2)     $b = "0" + $b;

      return "#".$r.$g.$b;
    }


	function controlLights($username,$light,$state,$hue,$brightness, $conn) {
		$tokens = getTokens($conn);
		$url = 'https://api.meethue.com/bridge/'.$username.'/lights/'.$light.'/state';
//echo $url;
		$post_data = array(
			"on" => $state,
			"xy" => $hue,
			"bri" => $brightness
		);
		$data_json = json_encode($post_data);
//print_r($data_json);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	    'Authorization: Bearer '.$tokens['access'],
	    'Content-Type: application/json'
		));

		$response  = curl_exec($ch);
		if(curl_errno($ch))
		   echo 'Curl error: '.curl_error($ch);
		curl_close($ch);
		$ret = json_decode($response);
//print_r($ret);

		if($ret->fault->faultstring == 'Access Token expired') {
			getAccess($conn);
			getLights($token,$username, $conn);
		}	else {

		}

	}


	if(isset($_GET['light'])) {
		$hue = explode(",", $_GET['hue']);
		$state = $_GET['state']=="false"?false:true;

		controlLights($_GET['username'],$_GET['light'],$state,array((float)$hue[0],(float)$hue[1]),(float)$hue[2], $conn);
	}
	
//controlLights('B17WmkUPRzMDB7BnKZ6EggpPvQGu','T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B',3,false,'',2004);


// JG vNFpMT67KUB3rxqwLfZS3hltkEFPWKDx9EJl2cE4
// IP T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B

function convertRGBToXY($red, $green, $blue) {
  // Normalize the values to 1
  $normalizedToOne['red'] = $red / 255;
  $normalizedToOne['green'] = $green / 255;
  $normalizedToOne['blue'] = $blue / 255;

  // Make colors more vivid
  foreach ($normalizedToOne as $key => $normalized) {
    if ($normalized > 0.04045) {
        $color[$key] = pow(($normalized + 0.055) / (1.0 + 0.055), 2.4);
    } else {
        $color[$key] = $normalized / 12.92;
    }
  }

  // Convert to XYZ using the Wide RGB D65 formula
  $xyz['x'] = $color['red'] * 0.664511 + $color['green'] * 0.154324 + $color['blue'] * 0.162028;
  $xyz['y'] = $color['red'] * 0.283881 + $color['green'] * 0.668433 + $color['blue'] * 0.047685;
  $xyz['z'] = $color['red'] * 0.000000 + $color['green'] * 0.072310 + $color['blue'] * 0.986039;

  // Calculate the x/y values
  if (array_sum($xyz) == 0) {
      $x = 0;
      $y = 0;
  } else {
      $x = $xyz['x'] / array_sum($xyz);
      $y = $xyz['y'] / array_sum($xyz);
  }

  return array(
      'x'   => $x,
      'y'   => $y,
      'bri' => round($xyz['y'] * 255)
  );
}

//$colors = convertRGBToXY(255, 255, 255);
//print_r($colors);






	function refreshAccess($conn) {
		$tokens = getTokens($conn);

		$url = 'https://api.meethue.com/v2/oauth2/token';

		$post_data = array(
			"refresh_token" => trim($tokens['refresh']),
			"grant_type" => 'refresh_token'
		);
		//$data_json = json_encode($post_data);
		$data_query = http_build_query($post_data);
		echo 'here is data_query';
print_r($data_query);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$data_query);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Basic '.base64_encode('OecbCrsv5sU9AL5bSq8JIIYAmFfLv1Sl:BdvEKIcK8Pg5Qb4z'),
        'Content-Type: application/x-www-form-urlencoded'
      ));  			

		$response  = curl_exec($ch);

		echo "\nhere is the response\n";
		print_r($response);

		curl_close($ch);
		$ret = json_decode($response);
print_r($ret);

		if($ret->ErrorCode) {
			echo $ret->Error;
		}	else {
			$q = "UPDATE tokens SET access = '".$ret->access_token."', refresh = '".$ret->refresh_token."'";
			$r = mysqli_query($conn, $q);
		}
	}




if(@$_GET['refresh']) {
	refreshAccess($conn);
exit;
}













?>
<html>

<head>
  <title>Hue Test</title>

  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

  <meta name="HandheldFriendly" content="True">
  <meta name="MobileOptimized" content="320">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.2.6.min.js"></script>
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.14.0/css/all.css" integrity="sha384-VhBcF/php0Z/P5ZxlxaEx1GwqTQVIBu4G4giRWxTKOCjTxsPFETUDdVL5B6vYvOt" crossorigin="anonymous">
</head>

<body>
	
	<a href="https://api.meethue.com/v2/oauth2/authorize?clientid=OecbCrsv5sU9AL5bSq8JIIYAmFfLv1Sl&appid=itascaplasticsandon&deviceid=001788fffead60da&state=x2SfD59&hw&response_type=code" style="margin: 1rem 0;font-weight: bold;padding:.5rem 1rem;border:1px solid #333;background:#ddd;color:#000;text-decoration: none;display: inline-block;">Refresh Tokens</a>

	<?php 
    //$light = getLight('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B', 3, $conn);
//print_r($light->state->xy[0]);
	$username = 'T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B';
	$lights = getLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B', $conn);
	$lights = (array)$lights;
print_r((array)$lights);

	$q = "SELECT * FROM extrusionlines WHERE line_hue IS NOT NULL ORDER BY line_id";
	$r = mysqli_query($conn,$q);

	if(mysqli_num_rows($r) > 0) {
		while($row = mysqli_fetch_assoc($r)) {
		?>
			<form action="" method="GET">
				<input type="hidden" name="light" value="<?php echo $row['line_hue'];?>">
				<input type="hidden" name="username" value="<?php echo $username;?>">
				<h5>Line <?php echo $row['line_name'];?></h5>
				<label><input type="radio" name="state" value="true" <?php echo $lights[$row['line_hue']]->state->on==1?'checked':'';?>> On</label>
				<label><input type="radio" name="state" value="false" <?php echo $lights[$row['line_hue']]->state->on==0?'checked':'';?>> Off</label>
				<select name="hue">
					<option value="0.6920,0.3066,125">Red</option>
					<option value="0.6162,0.3708,247">Orange</option>
					<option value="0.4748,0.4906,207">Yellow</option>
					<option value="0.1724,0.7467,170">Green</option>
					<option value="0.1384,0.0956,200">Blue</option>
					<option value="0.2042,0.0714,200">Purple</option>
					<option value="0.5877,0.2474,75">Pink</option>
					<option value="0.3227,0.3290,250">White</option>
				</select>
<?php
	//print_r($lights[$row['line_hue']]->state);
?>

				<!-- <div style="display:inline-block;vertical-align:middle;height: 20px;width: 20px;border-radius: 50%;border: 1px solid #ddd;background-color: <?php  echo $lights->$n->state->on==1?convertXYtoRGB($lights->$n->state->xy[0],$lights->$n->state->xy[1],$lights->$n->state->bri):'#333';?>;"></div> -->
				<style>#line_<?php echo $row['line_id'];?>:after {opacity:1;color: <?php echo $lights[$row['line_hue']]->state->on==1?convertXYtoRGB($lights[$row['line_hue']]->state->xy[0],$lights[$row['line_hue']]->state->xy[1], $lights[$row['line_hue']]->state->bri):'#ddd';?>}</style>
				<i class="fad fa-lightbulb fa-2x" id="line_<?php echo $row['line_id'];?>"></i>
				<button type="submit">Update</button>
			</form>

		<?php
		}
	}

//getAccess($conn);

	?>

</body>
</html>