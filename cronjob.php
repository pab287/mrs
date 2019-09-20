<?php
$url = "http://devserver1/gcctimeV2/curl_request/syncdata";
/* $url = "http://devserver1/gcctimeV2/attendance/cron_syncdata"; */
$timeout = 30;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);  
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout); 
 
$output = curl_exec($ch); 
$info = curl_getinfo($ch);
echo "<pre>";
echo $output;
echo "<br>";
var_dump($info);
echo "</pre>";
curl_close($ch); 
?>