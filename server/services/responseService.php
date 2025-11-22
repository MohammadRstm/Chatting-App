<?php
class ResponseService{
    private static function sendHeaders() {
        // CORS 
        header("Access-Control-Allow-Origin: *"); 
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

        // JSON
        header("Content-Type: application/json; charset=UTF-8");
    }

    private static function prepareResponse($code , $payload, $status){
        static::sendHeaders();

        http_response_code($code);

        if($status === "error"){
            return ["error" => $payload];
        }

        return $payload;
    }
    
    public static function errorResponse($payload = ["message" => "Server error"], $code = 500){
        echo json_encode(static::prepareResponse($code , $payload, "error"));
        exit;
    }
    public static function okResponse($payload = ["message" => "Operation successful"] ,$code = 200){
        echo json_encode(static::prepareResponse($code , $payload, "success"));
        exit;
    }
}

?>