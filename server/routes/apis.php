<?php

$apis = [
    "user" => ["controller" => "userController" , "reqMethod" =>[
        "login"=>"login",
        "signup" => "signup",
        "editProfile"=>"editProfile",
    ]],
    "message" => ["controller" => "messageController" , "reqMethod" =>[
        "sendMessage" => "sendMessage",
        "getMessages" => "fetchMessages",// fetch all messages on load
        "getNewMessages" => "getNewMessages",// get new messages being sent (long polling)
        "getMessagesSummary" => "getMessagesAiSummary"
    ]],    
];