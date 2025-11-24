<?php

require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../logs/logMessage.php";
require_once __DIR__. "/../utils/getBodyData.php";
require_once __DIR__ ."/../services/userService.php";
require_once __DIR__ ."/../services/activeUsersService.php";


class UserController{

    public static function login(){
        $data = getBodyData();

        if(!isset($data["loginInfo"])){
            ResponseService::errorResponse("Missing login info" , 400);
        }
        $loginInfo = $data["loginInfo"];

        if(!isset($logindnfo["email"]) && !isset($loginInfo["password"])){
            ResponseService::errorResponse("Missing email or password" , 400);
        }
        
        try{
            $userInfo = UserService::login($loginInfo);
            $token = [
                "fullName" => $userInfo["full_name"],
                "id"=> $userInfo["id"],
                "email" => $userInfo["email"]
            ];
            ActiveUsersService::setUserAsOnline($userInfo["id"]);
            ResponseService::okResponse($token);
        }catch(Exception $ex){
            logMessage("USER CONTROLLER | LOGIN | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to login user, " .$ex->getMessage());
        }

    }

    public static function signUp(){
        $data = getBodyData();

        if(!isset($data["signupInfo"])){
            ResponseService::errorResponse("Missing signup info" , 400);
        }
        $signupInfo = $data["signupInfo"];

        if(!isset($signupInfo["email"]) || !isset($signupInfo["password"]) ||
        !isset($signupInfo["fullName"])){
            ResponseService::errorResponse("Missing required feilds" , 400);
        }
        
        try{
            $inserted_id = UserService::signup($signupInfo);
            ResponseService::okResponse($inserted_id);
        }catch(Exception $ex){
            logMessage("USER CONTROLLER | REGISTER USER | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to signup user". $ex->getMessage());
        }        
    }

    public static function setAsOffline($userId){
        if(!$userId){
            ResponseService::errorResponse("user id not provided" , 400);
        }

        try{
            UserService::setUserAsOffline($userId);
            ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("USER CONTROLLER |   SET USER AS OFFLINE | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to set user as offline");
        }
    }

    public static function editProfile($userId){
        if(!$userId){
            ResponseService::errorResponse("user id not provided" , 400);
        }

        $data = getBodyData();

        if(!isset($data["bio"]) || !isset($data["fullName"]) || !isset($data["email"])){
            ResponseService::errorResponse("Missing data arguments : Bio" , 400);
        }

        if(!isset($_FILES["profile_pic"])){
            ResponseService::errorResponse("Profile picture file not provided" , 400);
        }

        try{
            UserService::editProfile($userId , $_FILES["profile_pic"] , $data);
            ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("USER CONTROLLER | EDIT PROFILE | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to edit user's profile");
        }
    }
    
    public static function getUserData($userId){
        if(!$userId){
            ResponseService::errorResponse("user id not provided" , 400);
        } 
        try{
            $user = UserService::getUserData($userId);
            ResponseService::okResponse($user);
        }catch(Exception $ex){
            logMessage("USER CONTROLLER | GET USER DATA | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to get user's data");
        }

    }




}