<?php 

require_once __DIR__ ."/../database/connection.php";

try{
    $users_table = "CREATE TABLE users(
                    id INT(11) AUTO_INCREMENT PRIMARY KEY,
                    full_name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    profile_picture VARCHAR(255) NULL DEFAULT 'http://localhost/server/uploads/anonymousProfilePicture.png',
                    bio TEXT NULL DEFAULT 'Hello everyone, I use this chat app'   
        );   
    ";

    if(!$conn->query($users_table)){
        throw new Exception("FAILED TO EXECUTE CREATION OF USERS TABLE | ". $conn->error);
    }

    $messages_table = "CREATE TABLE messages(
                       id INT(11) AUTO_INCREMENT PRIMARY KEY,
                       sender_user_id INT(11) NOT NULL,
                       receiver_user_id INT(11) NOT NULL,
                       `text` TEXT NOT NULL,
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

                       FOREIGN KEY(sender_user_id) REFERENCES users(id)
                            ON UPDATE CASCADE,
                       FOREIGN KEY(receiver_user_id) REFERENCES users(id)
                            ON UPDATE CASCADE 
    );
    ";

    if(!$conn->query($messages_table)){
        throw new Exception("FAILED TO EXECUTE CREATION OF MESSAGES TABLE | ". $conn->error);
    }
    
}catch(Exception $ex){
    die($ex->getMessage());
};