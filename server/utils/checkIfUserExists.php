<?php

require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/User.php";
function checkIfUserExists($userId){
    global $conn;

    if(!ctype_digit(strval($userId)))
        throw new Exception("User id : Invalid type");

    $user = User::findById($conn,$userId);

    if(!$user) throw new Exception("User not found");
    else return $user;
}