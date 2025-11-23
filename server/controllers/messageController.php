<?php

require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../logs/logMessage.php";
require_once __DIR__ ."/../utils/getBodyData.php";
require_once __DIR__ ."/../services/MessageService.php";
require_once __DIR__ ."/../services/activeUsersService.php";

class MessageController{

    public static function saveMessage($userId){
        if(!$userId) ResponseService::errorResponse("MISSING ARGUMENTS : userId");
    
        $data = getBodyData();

        if(!isset($data["message"])) ResponseService::errorResponse("MISSING DATA : Message content");
        if(!isset($data["message"]["receiverId"]) || !isset($data["message"]["text"])){
            ResponseService::errorResponse("MISSING MESSAGE DATA");
        }
        try{
            MessageService::saveMessage($userId , $data["message"]["receiverId"] , $data["message"]["text"]);
            ResponseService::okResponse("Message saved successfully");
        }catch(Exception $ex){
            logMessage("FAILED TO SAVE MESSAGE | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to save message");
        }
    }

    public static function fetchMessages($userId , $receiverId){
        if(!$userId || !$receiverId) ResponseService::errorResponse("MISSING ARGUMENTS : userId , receiverId");

        try{
            $allMessages = MessageService::getAllMessages($userId , $receiverId);
            $receiverActive = ActiveUsersService::getUserStatus($receiverId);
            ResponseService::okResponse([
                "allMessages" => $allMessages,
                "receiverStatus" => $receiverActive
            ]);
        }catch(Exception $ex){
            logMessage("FAILED TO GET ALL MESSAGES | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to get all messages");
        }
    }

    public static function getMessagesAiSummary($userId , $receiverId , $numberOfMessages){
        if(!$userId || !$receiverId || !$numberOfMessages) ResponseService::errorResponse("MISSING ARGUMENTS : userId , receiverId");

        try{
            $aiSummary = MessageService::getMessageAiSummary($userId , $receiverId , $numberOfMessages);
            ResponseService::okResponse($aiSummary);
        }catch(Exception $ex){
            logMessage("FAILED TO GET AI SUMMARY | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to get AI summary");
        }
    }

    public static function getNewMessages($userId , $receiverId){
        if(!$userId || !$receiverId){
            ResponseService::errorResponse("MISSING ARGUMENTS : userId/receiverId" , 400);
        }

        $data = getBodyData();
        
        if(!isset($data["lastMessageTime"])){
            ResponseService::errorResponse("MISSING DATA ARGUMENTS : last message's time");
        }
        
        try{
            $newMessages = MessageService::getNewMessages($userId , $receiverId , $data["lastMessageTime"]);
            $receiverActive = ActiveUsersService::getUserStatus($receiverId);
            ResponseService::okResponse([
                "newMessages" => $newMessages,
                "receiverActive" => $receiverActive
            ]);
        }catch(Exception $ex){
            logMessage("MESSAGE CONTROLLER : FAILED TO GET NEW MESSAGES | ". $ex->getMessage());
            ResponseService::errorResponse("FAILED TO GET NEW MESSAGES");
        }
    }

}