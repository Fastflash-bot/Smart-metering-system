<?php
$consumerKey = 'zU3ZqapemdBI8ZAcD36k2X6yFfVsVFyi4eYAuq9oLNSfxlQk'; 
$consumerSecret = 'xzfl4v4H0hndJDATze2ChyqwDRgQryKsF7DxWIGCrnMbk4QBE0txIzHtcAZI8f8f';

$credentials = base64_encode("$consumerKey:$consumerSecret");

$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Authorization: Basic $credentials"
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("cURL Error: " . $err);
}

// Decode the response
$result = json_decode($response);

if (!isset($result->access_token)) {
    die("Failed to get access token!");
}

// 🎯 Return the access token value
$access_token = $result->access_token;
?>
