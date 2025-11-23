<?php
function validateResponseStructure($response){
    $responseData = json_decode($response, true);
    if (!$responseData || !isset($responseData["choices"][0]["message"]["content"])) {
        logMessage("INVALID API RESPONSE FORMAT | $response");
        return null;
    }

    $content = trim($responseData["choices"][0]["message"]["content"]);
    logMessage("RAW CONTENT | $content");

    $decodedContent = json_decode($content, true);
    if (!is_array($decodedContent)) {
        logMessage("AI RESPONSE IS NOT VALID JSON | $content");
        return null;
    }
    return $decodedContent;
}