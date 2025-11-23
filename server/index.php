<?php
require_once __DIR__ . "/routes/apis.php";
require_once __DIR__ . "/logs/logMessage.php";
require_once __DIR__ . "/services/responseService.php";

// TESTING :
//  USER CONTROLLER => SIGNUP -> PASSED
//                     LOGIN -> PASSED
//                     GETUSERDATA -> PASSED
//                     EDITPROFILE -> PENDING
// MESSAGE CONTROLLER => SAVE MESSAGE -> PASSED
//                       GETMESSAGES -> PASSED
//                       GETAISUMMARY -> PASSED
//                       GETNEWMESSAGES -> PASSED                                                                                                                                                                      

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
            echo ResponseService::errorResponse ("Error: Method {$method} not found in {$controller_name}");
        }
    }else{
        echo ResponseService::errorResponse("Route Not Found", 404 );
    }
}
?>




