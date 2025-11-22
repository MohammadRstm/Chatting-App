<?php
require_once __DIR__ . "/routes/apis.php";
require_once __DIR__ . "/logs/logMessage.php";
require_once __DIR__ . "/services/responseService.php";

// objectives 
// achieve long polling ->
// make edit and delete model crud op non static


$base_dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($request, $base_dir) === 0) {
    $request = substr($request, strlen($base_dir));
}

if ($request == '') {
    $request = '/';
}

$routSegments = explode('/' ,trim($request , '/'));
$request = $routSegments[0] ?? '';// get first segment 
$reqMethod = $routSegments[1] ?? '';// what method to call 
$params = array_slice($routSegments,2);// rout parameters in an array


if(!empty($request) && !empty($reqMethod)){
    if(isset($apis[$request])){
        $controller_name = $apis[$request]['controller'];
        $method = $apis[$request]['reqMethod'][$reqMethod];
        require_once "./controllers/". $controller_name .".php";
        if(method_exists($controller_name , $method)){
            $controller_name::$method(...$params);
        }else{
            echo ResponseService::errorResponse( ["message" => "Error: Method {$method} not found in {$controller_name}"]);
        }
    }else{
        echo ResponseService::errorResponse(["message" => "Route Not Found"], 404 );
    }
}
?>




