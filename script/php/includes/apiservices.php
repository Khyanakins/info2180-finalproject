<?php
// include the dataset library to access the services associative array
include_once './dataset-001.php';
// turn the services associative array in to a JSON string
$retnService = getServiceList();
// send the JSON string back to the client
echo $retnService;
?>