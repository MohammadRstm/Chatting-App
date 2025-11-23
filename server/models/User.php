<?php

require_once __DIR__ ."/Model.php";
require_once __DIR__ ."/../config.php";

class User extends Model {

    private ?int $id = null;
    private string $fullName;
    private ?string $bio = ""; 
    private ?string $pictureUrl = "";
    private string $email;
    private string $password;

    protected static string $table = "users";

    public function __construct(array $data) {
        $this->id = $data["id"] ?? null;
        $this->fullName = $data["full_name"] ?? "";
        $this->pictureUrl = $data["pictureUrl"] ?? "";
        $this->email = $data["email"] ?? "";
        $this->password = $data["password"] ?? "";
    }

    // Getters
    public function getId(): ?int {
        return $this->id;
    }

    public function getFullName(): string {
        return $this->fullName;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function getPictureUrl(){
        return $this->pictureUrl;
    }
    public function getBio(){
        return $this->bio;
    }


    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setFullName(string $fullName): void {
        $this->fullName = $fullName;
    }

    public function setPictureUrl(string $pictureUrl): void {
        $this->pictureUrl = $pictureUrl;
    }

    public function setBio(string $bio): void {
        $this->bio = $bio;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }


    public static function findByEmail($connection , $email){
        $sql = "SELECT * FROM users WHERE email = ?";
        $query = $connection->prepare($sql);
        $query->bind_param("s" , $email);

        $query->execute();

        $result = $query->get_result();
        if($result->num_rows === 1){
            return $result->fetch_assoc();
        }else{
            return null;
        }
    }

   public function save(mysqli $connection){
        $objectData = [
            "full_name"       => $this->getFullName(),
            "email"           => $this->getEmail(),
            "password"        => $this->getPassword(),
            "profile_picture" => $this->getPictureUrl(),
            "bio"             => $this->getBio(),
        ];

        $updatedAttr = [];
        foreach ($objectData as $key => $value) {
            if ($key === 'id') continue; // safety
            $updatedAttr[$key] = $value;
        }

        if ($this->getId() !== null && !empty($this->getId())) {
            return static::update($connection, $updatedAttr, $this->getId());
        }

        $newId = static::create($connection, $updatedAttr);
        $this->setId($newId);
        return $this->getId();
    }


    public function toArray(): array {
        return [
            "id" => $this->id,
            "fullName" => $this->fullName,
            "bio" => $this->bio,
            "pictureUrl" => $this->pictureUrl,
            "email" => $this->email,
            "password" => $this->password,
        ];
    }
}


