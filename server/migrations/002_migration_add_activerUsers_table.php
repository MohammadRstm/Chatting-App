<?php

require_once __DIR__ ."/../database/connection.php";

try{
    $activeUsersTable = "CREATE TABLE active_users(
                        id INT(11) AUTO_INCREMENT PRIMARY KEY,
                        user_id INT(11) NOT NULL,

                        FOREIGN KEY (user_id) REFERENCES users(id)
                            ON UPDATE CASCADE
                            ON DELETE CASCADE
    );";
    if(!$conn->query($activeUsersTable)){
        throw new Exception("FAILED TO CREATE ACTIVE USERS TABLE". $conn->error);
    }
}catch(Exception $err){
    die($err);
}