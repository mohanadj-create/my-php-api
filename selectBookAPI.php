<?php
// Allow external apps to access this API
header("Access-Control-Allow-Origin: *");
// Tell the browser/client to expect XML
header("Content-Type: application/xml; charset=UTF-8");

// Sample API data
$data = [
    "status" => "success",
    "message" => "Hello from your PHP XML API!",
    "timestamp" => time()
];

// Create the root XML element
$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><response/>');

// Convert the array into XML tags
foreach ($data as $key => $value) {
    $xml->addChild($key, htmlspecialchars($value));
}

// Output the formatted XML
echo $xml->asXML();
?>
