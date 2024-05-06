<?php
class Complaint
{
    private string $id;
    private string $userId;
    private string $subject;
    private string $description;
    private string $status;
    private string $date;

    public function __construct(string $id, string $userId, string $subject, string $description, string $status, string $date)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->subject = $subject;
        $this->description = $description;
        $this->status = $status;
        $this->date = $date ?? date('Y-m-d H:i:s');
    }

    // Setter and Getter for $id
    public function setIdRec(string $id): void
    {
        $this->id = $id;
    }

    public function getIdRec(): string
    {
        return $this->id;
    }

    // Setter and Getter for $userId
    public function setUserId(string $userId): void
    {
        $this->userId = $userId;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    // Setter and Getter for $subject
    public function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    // Setter and Getter for $description
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    // Setter and Getter for $status
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    public function setDate(string $date): void
    {
        $this->date = $date;
    }

    public function getDate(): string
    {
        return $this->date;
    }
}
?>