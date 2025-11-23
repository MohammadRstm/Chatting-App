<?php

require_once __DIR__ ."/../models/User.php";
require_once __DIR__ ."/../database/connection.php";
require_once __DIR__ ."/../utils/checkIfUserExists.php";
require_once __DIR__ ."/activeUsersService.php";

class UserService{

    public static function login($loginInfo){
        global $conn;

        $email = $loginInfo["email"];
        $password = $loginInfo["password"];

        // check if user exists by email
        $user = User::findByEmail($conn , $email);
        if(!$user){
            throw new Exception("User not found");
        }
        
        // check password
        $hashedPassword = hash("sha256" , $password);
        if($hashedPassword === $user["password"]){
            return $user;
        }else{
            throw new Exception("Wrong credentials");
        }
    }

    public static function signup($signupInfo){
        global $conn;

        $fullName = trim($signupInfo["fullName"]);
        $email = trim($signupInfo["email"]);
        $password = $signupInfo["password"];


        // name check
        if(empty($fullName)){
            throw new Exception("Full name can't be empty");
        }

        if(empty($email)){
            throw new Exception("Email can't be empty");
        }

        // check if email already used
        $user = User::findByEmail($conn,$email);
        if($user){
            throw new Exception("Email already used");
        }

        // hash password
        $hashedPassword = hash("sha256" , $password);

        $newUserData = [
            "password" => $hashedPassword,
            "email" => $email,
            "full_name" => $fullName,
        ];

        // register user
        $newUser = new User($newUserData);
        $inserted_id = $newUser->save($conn);
        return $inserted_id;
    }

    public static function getUserData($userId){
        $user = checkIfUserExists($userId);
        return $user->toArray();
    }

    public static function editProfile($userId , $profilePic , $data){
        global $conn;

        $user = checkIfUserExists($userId);
        $profilePicName = static::uploadPrfoilePic($profilePic , $user);
        static::saveChanges($conn , $user , $data , $profilePicName);
    }

    private static function saveChanges($conn , $user , $data , $profileUrl){

        if(trim($data["fullName"]) === "" || trim($data["email"]) === "" || trim($data["bio"]) === ""){
            throw new Exception("None of the fields can be empty");
        }

        // check if email already exists
        $email_exists = User::findByEmail($conn , $data["email"]);
        if($email_exists) throw new Exception("Email already exists");

        $user->setBio($data["bio"]);
        $user->setEmail($data["email"]);
        $user->setFullName($data["fullName"]);
        $user->setPictureUrl($profileUrl);

        $user->save($conn);

        return $user;
    }

    private static function uploadPrfoilePic($profilePic , $user){
        $uploadDir = __DIR__ ."/../uploads";
        
        if($profilePic['error'] !== UPLOAD_ERR_OK){
            throw new Exception("Upload failed with error code " . $profilePic['error']);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if(!in_array($profilePic['type'], $allowedTypes)){
            throw new Exception("File not an image " . $profilePic['error']);
        }

        if($profilePic['size'] > 5 * 1024 * 1024){// 5MB
            throw new Exception("File too large " . $profilePic['size']);
        }

        // create uploads if not created
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $extension = pathinfo($profilePic['name'], PATHINFO_EXTENSION);
        $uniqueName = uniqid("pfp_", true) . "." . strtolower($extension);

        $destination = $uploadDir . $uniqueName;

        if(!move_uploaded_file($profilePic['tmp_name'], $destination)){
            throw new Exception("Failed to move file into uploads dir");
        }

        // delete old profile pic
        if ($user->getPictureUrl()) {
            $oldPath = $uploadDir . basename($user->getPictureUrl());
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        return $uniqueName;
    }

    public static function setUserAsOffline($userId){
        checkIfUserExists($userId);
        ActiveUsersService::setUserAsOffline($userId);
    }


}