<?php

require_once __DIR__ ."/../../utils/validateResponseStructure.php";
require_once __DIR__ ."/../../logs/logMessage.php";
require_once __DIR__ ."/openAiConnection.php";


class MessageAiService{
    private static function validateMessagesSummary($response)
    {
        $decoded = validateResponseStructure($response);

        if (!isset($decoded["summary"])) {
            logMessage("AI RESPONSE VALIDATION FAILED: Missing 'summary' key | Decoded: " . print_r($decoded, true));
            return [
                "error" => "Missing required field: summary"
            ];
        }

        if (!is_string($decoded["summary"])) {
            logMessage("AI RESPONSE VALIDATION FAILED: 'summary' is not a string | Decoded: " . print_r($decoded, true));
            return [
                "error" => "'summary' must be a string"
            ];
        }

        if (trim($decoded["summary"]) === "") {
            logMessage("AI RESPONSE VALIDATION FAILED: 'summary' is empty");
            return [
                "error" => "Summary cannot be empty"
            ];
        }

        return $decoded;
    }


    public static function getAiSummary($messagesInfo){
        $parsedMessage = json_encode($messagesInfo);
        if(!$parsedMessage){
            logMessage("FAILED TO PARSE LATEST MESSAGES INTO JSON" . print_r($messagesInfo , true));
            throw new Exception("Failed to get ai summary");
        }

        $instruction =<<<EOD
        You are a strict message reviewer. Your task is to analyze the provided messages and generate a concise, chronological summary of the events.

        Messages:
        $parsedMessage

        Your response MUST be a valid JSON object in the exact format below, with no additional text, explanations, comments, or formatting:

        {
            "summary": "***insert summary here***"
        }

        Rules:
        - You must return ONLY the JSON object shown above.
        - Do NOT include anything outside the JSON structure.
        - Do NOT add extra explanations, notes, or prefixes.
        - The summary must reflect the events in chronological order.
        - The summary must be brief and factual.
        - You must refer to the users in their full names that are provided
        - You don't need to include the exact time the messages are sent just summarize in chronological order
        EOD;
    
        $response = requestOpenAi($instruction);
        $decodedContent = static::validateMessagesSummary($response);
        if($decodedContent){
            return $decodedContent;
        }else{
            throw new Exception("Failed to get ai summary | ". $decodedContent["error"]);
        }
    }
}