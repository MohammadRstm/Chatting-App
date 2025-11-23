<?php
require_once __DIR__ ."/../services/responseService.php";
function getBodyData(){
    $data = json_decode(file_get_contents("php://input") , true);
    if(!$data){
        ResponseService::errorResponse("Missing body data" , 400);
    }else{
        return $data;
    }
}