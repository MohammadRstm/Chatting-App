<?php

require_once __DIR__ ."/Model.php";

class Message extends Model
{
    private ?int $id = null;
    private int $senderUserId;
    private int $receiverUserId;
    private string $text;
    private string $createdAt;

    public function __construct($data) {
        $this->senderUserId = $data["senderUserId"] ?? 0;
        $this->receiverUserId = $data["receiverUserId"] ?? 0;
        $this->text = $data["text"] ?? "";
        $this->createdAt = $data["createdAt"] ? "" : date("Y-m-d H:i:s");
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSenderUserId(): int
    {
        return $this->senderUserId;
    }

    public function getReceiverUserId(): int
    {
        return $this->receiverUserId;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setSenderUserId(int $senderUserId): void
    {
        $this->senderUserId = $senderUserId;
    }

    public function setReceiverUserId(int $receiverUserId): void
    {
        $this->receiverUserId = $receiverUserId;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public static function getAllMessages($conn , $userId , $receiverId){
        $sql = "SELECT * FROM messages
                WHERE (
                    sender_user_id = ? and
                    receiver_user_id = ?
                )
                OR
                (
                    sender_user_id = ? and
                    receiver_user_id = ?
                )
                ORDER BY created_at ASC;
                ";
        
        $query = $conn->prepare($sql);
        $query->bind_param("iiii" ,$userId , $receiverId,  $receiverId , $userId);
        $query->execute();

        $results = $query->get_result();

        if($results -> num_rows === 0){
            return [];
        }

        $allMessages = [];
        while($row = $results->fetch_assoc()){
            $allMessages[] = $row;
        }

        return $allMessages;
    }

    public static function getNewMessages($conn , $userId , $receiverId , $lastMessageTime){
        $sql = "SELECT * FROM messages
                WHERE (
                    sender_user_id = ? and
                    receiver_user_id = ?
                )
                OR
                (
                    sender_user_id = ? and
                    receiver_user_id = ?
                )
                and created_at > ?
                ORDER BY  created_at ASC ;";

        $query = $conn->prepare($sql);
        $query->bind_param("iiiis" ,$userId , $receiverId,  $receiverId , $userId , $lastMessageTime);
        $query->execute();

        $results = $query->get_result();

        if($results -> num_rows === 0){
            return [];
        }

        $newMessages = [];
        while($row = $results->fetch_assoc()){
            $newMessages[] = $row;
        }

        return $newMessages;
    }

    public static function getSpecificMessages($conn , $userId , $receiverId , $numberOfMessages){
         $sql = "SELECT * FROM(
                    SELECT * FROM messages
                    WHERE (
                        sender_user_id = ? and
                        receiver_user_id = ?
                    )
                    OR
                    (
                        sender_user_id = ? and
                        receiver_user_id = ?
                    )
                    ORDER BY  created_at DESC ;
                    LIMIT ?
                )      
                ORDER BY created_at ASC;";

        $query = $conn->prepare($sql);
        $query->bind_param("iiiii" ,$userId , $receiverId,  $receiverId , $userId , $numberOfMessages);
        $query->execute();

        $results = $query->get_result();

        if($results -> num_rows === 0){
            return [];
        }

        $latestMessages = [];
        while($row = $results->fetch_assoc()){
            $latestMessages[] = $row;
        }

        return $latestMessages;
        
    }

    public function save(mysqli $connection){
        $objectData = [
            "sender_user_id" => $this->getSenderUserId(),
            "receiver_user_id"  => $this->getReceiverUserId(),
            "text" => $this->getText(),
            "created_at" => $this->getCreatedAt(),
        ];
        $updatedAttr = [];
        foreach($objectData as $key => $value){
            if($key === 'id') continue;// skip id
            $updatedAttr[$key] = $value;
        }
        if($this->getId() !== null || !empty($this->getId())){// update (already in db)
            return static::update($connection , $updatedAttr ,$this->getId());
        }else{// Insert
            $this->setId(static::create($connection , $updatedAttr));
            return $this->getId();
        }
    }



    public function toArray(): array
    {
        return [
            "id" => $this->id,
            "sender_user_id" => $this->senderUserId,
            "receiver_user_id" => $this->receiverUserId,
            "text" => $this->text,
            "created_at" => $this->createdAt
        ];
    }
}
