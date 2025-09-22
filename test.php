<?php
  include_once('./includes/header.php');
/*
// include your composer dependencies
require_once 'google-api-php-client--PHP7.4/vendor/autoload.php';

$client = new Google\Client();
$client->setApplicationName("Client_Library_Examples");
$client->setDeveloperKey("YOUR_APP_KEY");

$service = new Google\Service\Books($client);
$query = 'Henry David Thoreau';
$optParams = [
  'filter' => 'free-ebooks',
];
$results = $service->volumes->listVolumes($query, $optParams);

foreach ($results->getItems() as $item) {
  echo $item['volumeInfo']['title'], "<br /> \n";
}
*/
echo 'hi';
getLights('T4P3zPS2f4W0wgmpfTNBg8FakhF9FHBLVL2-Qa0B', $conn);

?>

<?php
  include_once('./includes/footer.php');
?>
