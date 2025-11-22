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
