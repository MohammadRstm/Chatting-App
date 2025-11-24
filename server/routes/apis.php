<?php

$apis = [
    "user" => ["controller" => "userController" , "reqMethod" =>[
        "login"=>"login",
        "signup" => "signup",
        "editProfile"=>"editProfile",
        "getUserInfo" => "getUserData",
        "setAsOffline" => "setAsOffline"
    ]],
    "message" => ["controller" => "messageController" , "reqMethod" =>[
        "saveMessage" => "saveMessage",
        "getMessages" => "fetchMessages",// fetch all messages on load
        "getNewMessages" => "getNewMessages",// get new messages being sent (long polling)
        "getMessagesSummary" => "getMessagesAiSummary"
    ]],    
];