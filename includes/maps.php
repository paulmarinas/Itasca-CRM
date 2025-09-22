<?php
	include("functions.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
    <meta charset="utf-8">
    <title>Simple markers</title>

    <!-- <script src="<?=$GLOBALS['base_url'];?>js/jquery-1.11.1.min.js"></script> -->
	<?php
	    echo '<script type="text/javascript">var base_url="' . $GLOBALS["base_url"] . '", global_id=' . $GLOBALS["id"] . ', session_id="' . session_id() . '";</script>';
	?>
    <style>
      html, body {
        height: 100%;
        margin: 0;
        padding: 0;
      }
      #map {
        height: 100%;
      }
    </style>
  </head>
  <body>
    <div id="map"></div>
    <?php
    	if(isset($_POST['locations'])) {
    		$locations = json_decode($_POST['locations']);

    		$array = array();
    		foreach ($locations as $k => $v) {
    			if($v->client_lat!='') {
	    			$add = $v->client_addressline1 . '<br>' . $v->client_city . ', ' . $v->client_state . ' ' . $v->client_zipcode;
	    			$array[] = [$v->client_customername,$v->client_lat,$v->client_lng,$add,$v->client_tier,$v->client_id];
    			}
    		}
    	}
    ?>
    <script>

	    function initMap() {
	        var myLatLng = {lat: 37.09024, lng: -95.712891};

	        var map = new google.maps.Map(document.getElementById('map'), {
	          zoom: 5,
	          center: myLatLng
	        });

		    var addresses = <?php echo json_encode($array);?>;

	        setMarkers(map, addresses);

			google.maps.event.addListenerOnce(map, 'bounds_changed', function(event) {
			  if (this.getZoom() > 14) {
			    this.setZoom(14);
			  }
			});
		}

	    function setMarkers(map, markers) {
			var infowindow = new google.maps.InfoWindow();
			var bounds = new google.maps.LatLngBounds();
	        for (var x = 0; x < markers.length; x++) {
		        var latlng = new google.maps.LatLng(markers[x][1], markers[x][2]);

		        var marker = new google.maps.Marker({
		          position: latlng,
		          map: map,
		          title: markers[x][0]
		        });

		        map.setCenter(marker.getPosition());

				var contentString = '<div id="content">'+
					'<h4><a href="'+base_url+'customers/view/'+markers[x][5]+'" target="_blank">'+markers[x][0]+'</a></h4>'+
					''+markers[x][3]+''+
					'<br><br>Tier '+markers[x][4]+
					'</div>';


				google.maps.event.addListener(marker,'click', (function(marker,contentString,infowindow){ 
    				infowindow.close();
					return function() {
						infowindow.setContent(contentString);
						infowindow.open(map,marker);
					};
				})(marker,contentString,infowindow)); 

				bounds.extend(latlng);
	        }

			map.fitBounds(bounds);
	    }
    </script>

    <script async defer src="https://maps.googleapis.com/maps/api/js?key=<?=$api_key;?>&callback=initMap"></script>
  </body>
</html>