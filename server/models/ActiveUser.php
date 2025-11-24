<?php
require_once __DIR__ ."/Model.php";

class ActiveUser extends Model{

    private ?int $id;

    private int $user_id; 
    protected static string $table = "active_users"; 

    public function __construct($data){
        $this->user_id = $data["user_id"];
    }

    public function getUserId(){
        return $this->user_id;
    }
    public function setUserId($user_id){
        $this->user_id = $user_id;
    }

    public static function findByUserId($conn , $userId){
        $sql = "SELECT * FROM active_users WHERE user_id = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $userId);
        $query->execute();

        $results = $query->get_result();
        if($results->num_rows === 1){
            return $results->fetch_assoc();
        }else{
            return null;
        }
    }

    public static function deleteByUserId($conn , $userId){
        $sql = "DELETE FROM active_users WHERE user_id = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $userId);
        $query->execute();
    }
}