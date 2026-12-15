<?php
// include the dataset library to access the purchases array of associative arrays
include_once './dataset-001.php';
// turn the purchases associative array in to a JSON string
$retnPurchases = getPurchaseList();
// send the JSON string back to the client
echo $retnPurchases;
?>