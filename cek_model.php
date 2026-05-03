<?php
$api_key = 'AIzaSyDQpATb2eWp4tv-bmwYI_Oml2s15iHAWWQ';
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $api_key;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$data = json_decode($response, true);

echo "<h3>Model yang tersedia untuk API Key Anda:</h3>";
if(isset($data['models'])) {
    foreach($data['models'] as $m) {
        echo $m['name'] . " (Support: " . implode(', ', $m['supportedGenerationMethods']) . ")<br>";
    }
} else {
    echo "Gagal mengambil data. Error: " . $response;
}
?>