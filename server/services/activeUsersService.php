<?php
require_once __DIR__."/../models/ActiveUser.php";
require_once __DIR__ ."/../logs/logMessage.php";
require_once __DIR__ ."/../database/connection.php";

class ActiveUsersService{

    public static function setUserAsOnline($userId){
        global $conn;
        $newActiveUser = [
            "user_id" => $userId
        ];
        ActiveUser::create($conn , $newActiveUser);
    }

    public static function setUserAsOffline($userId){
        global $conn;
        ActiveUser::deleteByUserId($conn , $userId);
    }

    public static function getUserStatus($userId){
        global $conn;
        $user = ActiveUser::findByUserId($conn ,$userId);
        if($user !== null) return true;
        else return false;
    }
}