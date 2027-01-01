<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];  
$scriptPath = $_SERVER['SCRIPT_NAME'];  
$fileName = basename($scriptPath);  
$directoryPath = str_replace($fileName, "", $scriptPath);  
$baseUrl = $protocol . $host . $directoryPath;  

define('BASE_URL', $baseUrl);

?>