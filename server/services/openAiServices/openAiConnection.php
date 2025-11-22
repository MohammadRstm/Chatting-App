<?php
require_once __DIR__ . "/../../config.php";
require_once __DIR__. "/../../logs/logMessage.php";
require_once __DIR__. "/../responseService.php";

function requestOpenAi($instruction){// call the openAI
    // generate request
    $req = json_encode(
        array(
            "model" => GPT_VER,
            "messages" => array(
                array(
                    "role" => "system",
                    "content" => $instruction
                )
                ),
                
                "max_completion_tokens" => MAX_TOKENS,
                "presence_penalty" => 0 
            ),JSON_UNESCAPED_UNICODE
        );

    $authorization = "Authorization: Bearer " . OPENAI_API_KEY;
    $ch = curl_init();
    curl_setopt($ch , CURLOPT_URL , "https://api.openai.com/v1/chat/completions");
    curl_setopt($ch,CURLOPT_POST , true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$req);
    curl_setopt($ch,CURLOPT_SSL_VERIFYHOST , 2);
    curl_setopt($ch,CURLOPT_SSL_VERIFYPEER , 1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch , CURLOPT_HTTPHEADER , [
        'Content-Type: application/json',
        $authorization
    ]);
    $res = curl_exec($ch);
    if(!$res){
        $error = curl_error($ch);
        logMessage("CURL ERROR: $error");
        return ["error" => $error];
    }
    curl_close($ch);
    if($res){
        logMessage("RAW RESPONSE: $res");
        return $res;
    } 
    else{
        return ["error" => "HTTP ERROR"];
    } 
}

