<?php

require_once __DIR__ ."./../logs/logMessage.php";

$db_user = "root";
$db_pass = "";
$db_server = "localhost";
$db_name = "Chatting-App";
$db_port = 3307;

$conn = new mysqli($db_server , $db_user , $db_pass , $db_name , $db_port);

if(!$conn || $conn->connect_error){
    logMessage("DATABASE CONNECTION FAILED | ". $conn?->connect_error);
    throw new Exception("Failed to connect to db");
}





