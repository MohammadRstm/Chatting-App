<?php
require_once __DIR__ ."/../utils/checkIfUserExists.php";
require_once __DIR__ ."/../models/Message.php";
require_once __DIR__ ."/../models/User.php";
require_once __DIR__ ."/../database/connection.php";
require_once __DIR__ ."/openAiServices/MessageAiServices.php";


class MessageService{

    public static function getNewMessages($userId , $receiverId , $lastMessageTime){
        global $conn;

        // check if both users exist
        checkIfUserExists($userId);// sender
        checkIfUserExists($receiverId);

        $newMessages = Message::getNewMessages($conn,$userId , $receiverId , $lastMessageTime);
        if($newMessages === null) throw new Exception("Failed to get new messages");

        return $newMessages;
    }

    public static function getAllMessages($userId , $receiverId){
        global $conn;

        checkIfUserExists($userId);
        checkIfUserExists($receiverId);

        $allMessages = Message::getAllMessages($conn , $userId , $receiverId);
        if($allMessages === null) throw new Exception("Failed to get all messages");
        
        return $allMessages;
    }

    public static function saveMessage($userId, $receiverId , $text){
        global $conn;

        checkIfUserExists($userId);
        checkIfUserExists($receiverId);

        if(trim($text) === "") throw new Exception("Text can't be empty");

        $newMessageData = [
            "senderId" => $userId,
            "receiverId" => $receiverId,
            "text" => $text
        ];

        $newMessage = new Message($newMessageData);
        $newMessage->save($conn);
    }

    public static function getMessageAiSummary($userId , $receiverId , $numberOfMessages){
        global $conn;

        $sender = checkIfUserExists($userId);
        $receiver = checkIfUserExists($receiverId);

        if($numberOfMessages <= 0) throw new Exception("Number of messages must be greater than 0");

        $aiSummary = static::getAiSummary($conn , $sender , $receiver , $numberOfMessages);
        
        return $aiSummary;
    }

    private static function getAiSummary($conn , $sender , $receiver , $numberOfMessages){
        $messagesInfo = static::getLatestMessages($conn , $sender, $receiver , $numberOfMessages);
        $aiSummary = MessageAiService::getAiSummary($messagesInfo);
        return $aiSummary;
    }

    private static function getLatestMessages($conn ,$sender , $receiver , $numberOfMessages){
        $latestMessages = Message::getSpecificMessages($conn , $sender->getId()  , $receiver->getId() , $numberOfMessages);
        if($latestMessages === null) throw new Exception("Failed to get latest messages");

        $messagesInfo = [
            "latestMessages" => $latestMessages,
            "senderFullName" => $sender->getFullName(),
            "receiverFullName" => $receiver->getFullName()
        ];

        return $messagesInfo;
    }

}